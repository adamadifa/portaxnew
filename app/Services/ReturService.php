<?php

namespace App\Services;

use App\Models\Cabang;
use App\Models\DetailRetur;
use App\Models\Harga;
use App\Models\Penjualan;
use App\Models\Retur;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReturService
{
    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginatedList(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Retur::query()
            ->with(['penjualan.pelanggan.cabang', 'penjualan.salesman', 'details.harga.produk']);

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('no_retur', 'like', "%{$search}%")
                    ->orWhere('no_faktur', 'like', "%{$search}%")
                    ->orWhereHas('penjualan.pelanggan', function ($pq) use ($search) {
                        $pq->where('nama_pelanggan', 'like', "%{$search}%")
                            ->orWhere('kode_pelanggan', 'like', "%{$search}%");
                    });
            });
        }

        if (! empty($filters['kode_cabang'])) {
            $kodeCabang = $filters['kode_cabang'];
            $query->whereHas('penjualan.salesman', function ($sq) use ($kodeCabang) {
                $sq->where('kode_cabang', $kodeCabang);
            });
        }

        if (! empty($filters['jenis_retur'])) {
            $query->where('jenis_retur', $filters['jenis_retur']);
        }

        if (! empty($filters['dari']) && ! empty($filters['sampai'])) {
            $query->whereBetween('tanggal', [$filters['dari'], $filters['sampai']]);
        }

        return $query->orderBy('tanggal', 'desc')
            ->orderBy('no_retur', 'desc')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * @return Collection<int, Cabang>
     */
    public function getAllCabang(): Collection
    {
        return Cabang::orderBy('urutan')->orderBy('kode_cabang')->get();
    }

    /**
     * @return Collection<int, Penjualan>
     */
    public function getFakturOptions(): Collection
    {
        return Penjualan::with(['pelanggan.cabang', 'salesman'])
            ->where('status_batal', '0')
            ->orderBy('tanggal', 'desc')
            ->limit(200)
            ->get();
    }

    /**
     * @return Collection<int, Harga>
     */
    public function getActiveHarga(): Collection
    {
        return Harga::with('produk')
            ->where('status_aktif_harga', '1')
            ->orderBy('kode_cabang')
            ->orderBy('kode_produk')
            ->limit(300)
            ->get();
    }

    public function getReturDetail(Retur $retur): Retur
    {
        return $retur->load(['penjualan.pelanggan.cabang', 'penjualan.salesman.cabang', 'details.harga.produk']);
    }

    public function generateNoRetur(string $kodeCabang, string $tanggal): string
    {
        $yy = substr(date('Y', strtotime($tanggal)), -2);
        $prefix = 'R'.strtoupper($kodeCabang).$yy;
        $last = Retur::where('no_retur', 'like', $prefix.'%')
            ->orderBy('no_retur', 'desc')
            ->first();

        $next = 1;
        if ($last) {
            $suffix = substr($last->no_retur, strlen($prefix));
            $next = ((int) preg_replace('/\D/', '', $suffix)) + 1;
        }

        return substr($prefix.str_pad((string) $next, 6, '0', STR_PAD_LEFT), 0, 13);
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, array<string, mixed>>  $items
     */
    public function createRetur(array $data, array $items): Retur
    {
        return DB::transaction(function () use ($data, $items) {
            $penjualan = Penjualan::with('salesman')->where('no_faktur', $data['no_faktur'])->first();
            $kodeCabang = $penjualan?->salesman?->kode_cabang ?? 'PST';
            $noRetur = ! empty($data['no_retur'])
                ? strtoupper($data['no_retur'])
                : $this->generateNoRetur($kodeCabang, $data['tanggal']);

            $retur = Retur::create([
                'no_retur' => $noRetur,
                'tanggal' => $data['tanggal'],
                'no_faktur' => $data['no_faktur'],
                'no_ref' => $data['no_ref'] ?? null,
                'jenis_retur' => $data['jenis_retur'],
                'id_user' => Auth::id() ?? 1,
            ]);

            $hargaMap = Harga::with('produk')
                ->whereIn('kode_harga', collect($items)->pluck('kode_harga')->filter()->unique())
                ->get()
                ->keyBy('kode_harga');

            $now = now();
            $details = [];
            foreach ($items as $item) {
                $kodeHarga = $item['kode_harga'] ?? null;
                if (! $kodeHarga || ! isset($hargaMap[$kodeHarga])) {
                    continue;
                }
                $h = $hargaMap[$kodeHarga];
                $dus = (int) ($item['dus'] ?? 0);
                $pack = (int) ($item['pack'] ?? 0);
                $pcs = (int) ($item['pcs'] ?? 0);
                $isiDus = max(1, (int) ($h->produk->isi_pcs_dus ?? 1));
                $isiPack = (int) ($h->produk->isi_pcs_pack ?? 0);
                $jumlah = ($dus * $isiDus) + ($pack * $isiPack) + $pcs;

                if ($jumlah > 0) {
                    $subtotal = ($dus * (int) $h->harga_dus) + ($pack * (int) $h->harga_pack) + ($pcs * (int) $h->harga_pcs);
                    $details[] = [
                        'no_retur' => $noRetur,
                        'kode_harga' => $kodeHarga,
                        'harga_dus' => (int) $h->harga_dus,
                        'harga_pack' => (int) $h->harga_pack,
                        'harga_pcs' => (int) $h->harga_pcs,
                        'jumlah' => $jumlah,
                        'subtotal' => $subtotal,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }

            if (! empty($details)) {
                DetailRetur::insert($details);
            }

            return $retur;
        });
    }

    public function deleteRetur(Retur $retur): void
    {
        DB::transaction(function () use ($retur) {
            $retur->delete();
        });
    }
}
