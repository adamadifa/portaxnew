<?php

namespace App\Services;

use App\Models\Cabang;
use App\Models\DetailPembelianMarketing;
use App\Models\HargaSupplier;
use App\Models\HistoriBayarPembelian;
use App\Models\PembelianMarketing;
use App\Models\Produk;
use App\Models\SupplierMarketing;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PembelianMarketingService
{
    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginatedList(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = PembelianMarketing::query()->with(['supplier', 'cabang', 'details.produk']);

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('no_bukti', 'like', "%{$search}%")
                    ->orWhereHas('supplier', function ($sq) use ($search) {
                        $sq->where('nama_supplier', 'like', "%{$search}%");
                    });
            });
        }

        if (! empty($filters['kode_supplier'])) {
            $query->where('kode_supplier', $filters['kode_supplier']);
        }

        if (! empty($filters['jenis_transaksi'])) {
            $query->where('jenis_transaksi', $filters['jenis_transaksi']);
        }

        if (! empty($filters['dari']) && ! empty($filters['sampai'])) {
            $query->whereBetween('tanggal', [$filters['dari'], $filters['sampai']]);
        }

        return $query->orderBy('tanggal', 'desc')
            ->orderBy('no_bukti', 'desc')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * @return array<string, int>
     */
    public function getStats(): array
    {
        return [
            'total' => PembelianMarketing::count(),
            'tunai' => PembelianMarketing::where('jenis_transaksi', 'T')->count(),
            'kredit' => PembelianMarketing::where('jenis_transaksi', 'K')->count(),
            'total_nilai' => (int) DetailPembelianMarketing::sum('subtotal'),
        ];
    }

    /**
     * @return Collection<int, SupplierMarketing>
     */
    public function getAllSupplier(): Collection
    {
        return SupplierMarketing::orderBy('nama_supplier')->get();
    }

    /**
     * @return Collection<int, Cabang>
     */
    public function getAllCabang(): Collection
    {
        return Cabang::orderBy('urutan')->orderBy('kode_cabang')->get();
    }

    /**
     * @return Collection<int, Produk>
     */
    public function getActiveProduk(): Collection
    {
        return Produk::where('status_aktif_produk', '1')
            ->orderBy('urutan')
            ->orderBy('kode_produk')
            ->get();
    }

    public function generateNoBukti(string $tanggal): string
    {
        $ym = date('ym', strtotime($tanggal));
        $prefix = 'PM'.$ym;
        $last = PembelianMarketing::where('no_bukti', 'like', $prefix.'%')
            ->orderBy('no_bukti', 'desc')
            ->first();

        $next = 1;
        if ($last) {
            $suffix = substr($last->no_bukti, strlen($prefix));
            $next = ((int) preg_replace('/\D/', '', $suffix)) + 1;
        }

        return $prefix.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, array<string, mixed>>  $items
     */
    public function createPembelian(array $data, array $items): PembelianMarketing
    {
        return DB::transaction(function () use ($data, $items) {
            $noBukti = ! empty($data['no_bukti'])
                ? strtoupper($data['no_bukti'])
                : $this->generateNoBukti($data['tanggal']);

            $pembelian = PembelianMarketing::create([
                'no_bukti' => $noBukti,
                'tanggal' => $data['tanggal'],
                'kode_supplier' => $data['kode_supplier'],
                'jenis_transaksi' => $data['jenis_transaksi'],
                'jenis_bayar' => $data['jenis_bayar'],
                'status' => $data['jenis_transaksi'] === 'T' ? '1' : '0',
                'kode_cabang' => $data['kode_cabang'] ?: null,
                'id_user' => Auth::id() ?? 1,
            ]);

            $this->syncDetails($noBukti, $items);

            if ($data['jenis_transaksi'] === 'T') {
                $totalDpp = (int) DetailPembelianMarketing::where('no_bukti', $noBukti)->sum('subtotal');
                $grandTotal = (int) round($totalDpp + ($totalDpp * (11 / 12) * 0.12));

                if ($grandTotal > 0) {
                    $ym = date('ym', strtotime($data['tanggal']));
                    $prefix = 'PB'.$ym;
                    $last = HistoriBayarPembelian::where('no_bukti', 'like', $prefix.'%')
                        ->orderBy('no_bukti', 'desc')
                        ->first();
                    $next = $last ? ((int) preg_replace('/\D/', '', substr($last->no_bukti, strlen($prefix)))) + 1 : 1;
                    $noBuktiBayar = substr($prefix.str_pad((string) $next, 8, '0', STR_PAD_LEFT), 0, 14);

                    HistoriBayarPembelian::create([
                        'no_bukti' => $noBuktiBayar,
                        'no_bukti_pembelian' => $noBukti,
                        'tanggal' => $data['tanggal'],
                        'jenis_bayar' => $data['jenis_bayar'],
                        'jumlah' => $grandTotal,
                        'id_user' => Auth::id() ?? 1,
                    ]);
                }
            }

            return $pembelian;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, array<string, mixed>>  $items
     */
    public function updatePembelian(PembelianMarketing $pembelian, array $data, array $items): PembelianMarketing
    {
        return DB::transaction(function () use ($pembelian, $data, $items) {
            $pembelian->update([
                'tanggal' => $data['tanggal'],
                'kode_supplier' => $data['kode_supplier'],
                'jenis_transaksi' => $data['jenis_transaksi'],
                'jenis_bayar' => $data['jenis_bayar'],
                'kode_cabang' => $data['kode_cabang'] ?: null,
            ]);

            if (! empty($items)) {
                $this->syncDetails($pembelian->no_bukti, $items);
            }

            return $pembelian;
        });
    }

    public function getPembelianDetail(PembelianMarketing $pembelian): PembelianMarketing
    {
        return $pembelian->load(['supplier', 'cabang', 'details.produk', 'historiBayar']);
    }

    /**
     * @return \Illuminate\Support\Collection<string, int>
     */
    public function getHargaSupplierMap(): \Illuminate\Support\Collection
    {
        return HargaSupplier::pluck('harga', 'kode_produk');
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function storePembayaran(PembelianMarketing $pembelian, array $data): HistoriBayarPembelian
    {
        return DB::transaction(function () use ($pembelian, $data) {
            $ym = date('ym', strtotime($data['tanggal']));
            $prefix = 'PB'.$ym;
            $last = HistoriBayarPembelian::where('no_bukti', 'like', $prefix.'%')
                ->orderBy('no_bukti', 'desc')
                ->first();
            $next = $last ? ((int) preg_replace('/\D/', '', substr($last->no_bukti, strlen($prefix)))) + 1 : 1;
            $noBukti = substr($prefix.str_pad((string) $next, 8, '0', STR_PAD_LEFT), 0, 14);

            $bayar = HistoriBayarPembelian::create([
                'no_bukti' => $noBukti,
                'no_bukti_pembelian' => $pembelian->no_bukti,
                'tanggal' => $data['tanggal'],
                'jenis_bayar' => $data['jenis_bayar'],
                'jumlah' => (int) $data['jumlah'],
                'id_user' => Auth::id() ?? 1,
            ]);

            $this->refreshStatusLunas($pembelian);

            return $bayar;
        });
    }

    public function deletePembayaran(HistoriBayarPembelian $bayar): void
    {
        DB::transaction(function () use ($bayar) {
            $pembelian = $bayar->pembelian;
            $bayar->delete();
            if ($pembelian) {
                $this->refreshStatusLunas($pembelian);
            }
        });
    }

    protected function refreshStatusLunas(PembelianMarketing $pembelian): void
    {
        $totalDpp = (int) $pembelian->details()->sum('subtotal');
        $grandTotal = (int) round($totalDpp + ($totalDpp * (11 / 12) * 0.12));
        $totalBayar = (int) $pembelian->historiBayar()->sum('jumlah');
        $pembelian->update([
            'status' => $totalBayar >= $grandTotal ? '1' : '0',
        ]);
    }

    public function deletePembelian(PembelianMarketing $pembelian): void
    {
        DB::transaction(function () use ($pembelian) {
            $pembelian->delete();
        });
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     */
    protected function syncDetails(string $noBukti, array $items): void
    {
        DetailPembelianMarketing::where('no_bukti', $noBukti)->delete();

        $produkMap = Produk::whereIn('kode_produk', collect($items)->pluck('kode_produk')->filter()->unique())
            ->get()
            ->keyBy('kode_produk');

        $now = now();
        $details = [];
        foreach ($items as $item) {
            $kodeProduk = $item['kode_produk'] ?? null;
            $dus = (int) ($item['jumlah'] ?? 0);
            $hargaDus = (int) ($item['harga_dus'] ?? 0);

            if ($kodeProduk && $dus > 0) {
                $isiDus = max(1, (int) ($produkMap[$kodeProduk]->isi_pcs_dus ?? 1));
                $details[] = [
                    'no_bukti' => $noBukti,
                    'kode_produk' => $kodeProduk,
                    'harga_dus' => $hargaDus,
                    'jumlah' => $dus * $isiDus,
                    'subtotal' => $dus * $hargaDus,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        if (! empty($details)) {
            DetailPembelianMarketing::insert($details);
        }
    }
}
