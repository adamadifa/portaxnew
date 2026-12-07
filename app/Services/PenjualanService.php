<?php

namespace App\Services;

use App\Models\Cabang;
use App\Models\DetailPenjualan;
use App\Models\GiroPenjualan;
use App\Models\Harga;
use App\Models\HistoriBayarPenjualan;
use App\Models\JenisVoucher;
use App\Models\Pelanggan;
use App\Models\Penjualan;
use App\Models\Salesman;
use App\Models\TransferPenjualan;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenjualanService
{
    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginatedList(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Penjualan::query()
            ->with(['pelanggan.cabang', 'salesman', 'details.harga.produk']);

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('no_faktur', 'like', "%{$search}%")
                    ->orWhereHas('pelanggan', function ($pq) use ($search) {
                        $pq->where('nama_pelanggan', 'like', "%{$search}%")
                            ->orWhere('kode_pelanggan', 'like', "%{$search}%");
                    });
            });
        }

        if (! empty($filters['kode_cabang'])) {
            $kodeCabang = $filters['kode_cabang'];
            $query->whereHas('salesman', function ($sq) use ($kodeCabang) {
                $sq->where('kode_cabang', $kodeCabang);
            });
        }

        if (! empty($filters['kode_salesman'])) {
            $query->where('kode_salesman', $filters['kode_salesman']);
        }

        if (! empty($filters['jenis_transaksi'])) {
            $query->where('jenis_transaksi', $filters['jenis_transaksi']);
        }

        if (! empty($filters['dari']) && ! empty($filters['sampai'])) {
            $query->whereBetween('tanggal', [$filters['dari'], $filters['sampai']]);
        }

        return $query->orderBy('tanggal', 'desc')
            ->orderBy('no_faktur', 'desc')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * @return array<string, int>
     */
    public function getStats(): array
    {
        $totalFaktur = Penjualan::count();
        $aktif = Penjualan::where('status_batal', '0')->count();
        $totalBruto = (int) DetailPenjualan::sum('subtotal');
        $totalPotongan = (int) Penjualan::selectRaw('SUM(potongan + potongan_istimewa + penyesuaian) as tot')->value('tot');

        return [
            'total' => $totalFaktur,
            'aktif' => $aktif,
            'tunai' => Penjualan::where('jenis_transaksi', 'T')->count(),
            'netto' => max(0, $totalBruto - $totalPotongan),
        ];
    }

    /**
     * @return Collection<int, Cabang>
     */
    public function getAllCabang(): Collection
    {
        return Cabang::orderBy('urutan')->orderBy('kode_cabang')->get();
    }

    /**
     * @return Collection<int, Salesman>
     */
    public function getActiveSalesman(): Collection
    {
        $query = Salesman::where('status_aktif_salesman', '1');
        $userBranch = auth()->user()->kode_cabang ?? 'PST';
        if ($userBranch !== 'PST' && $userBranch !== '') {
            $query->where('kode_cabang', $userBranch);
        }

        return $query->orderBy('kode_cabang')
            ->orderBy('nama_salesman')
            ->get();
    }

    /**
     * @return Collection<int, Pelanggan>
     */
    public function getSamplePelanggan(): Collection
    {
        $query = Pelanggan::with(['salesman', 'cabang'])
            ->where('status_aktif_pelanggan', '1');
        $userBranch = auth()->user()->kode_cabang ?? 'PST';
        if ($userBranch !== 'PST' && $userBranch !== '') {
            $query->where('kode_cabang', $userBranch);
        }

        return $query->orderBy('nama_pelanggan')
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

    public function generateNoFaktur(string $kodeCabang, string $tanggal): string
    {
        $yy = substr(date('Y', strtotime($tanggal)), -2);
        $prefix = strtoupper($kodeCabang).$yy;
        $last = Penjualan::where('no_faktur', 'like', $prefix.'%')
            ->orderBy('no_faktur', 'desc')
            ->first();

        $next = 1;
        if ($last) {
            $suffix = substr($last->no_faktur, strlen($prefix));
            $next = ((int) preg_replace('/\D/', '', $suffix)) + 1;
        }

        return $prefix.str_pad((string) $next, 6, '0', STR_PAD_LEFT);
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, array<string, mixed>>  $items
     */
    public function createPenjualan(array $data, array $items): Penjualan
    {
        return DB::transaction(function () use ($data, $items) {
            $salesman = Salesman::where('kode_salesman', $data['kode_salesman'])->first();
            $kodeCabang = $salesman ? $salesman->kode_cabang : 'PST';
            $noFaktur = ! empty($data['no_faktur'])
                ? strtoupper($data['no_faktur'])
                : $this->generateNoFaktur($kodeCabang, $data['tanggal']);

            $penjualan = Penjualan::create([
                'no_faktur' => $noFaktur,
                'tanggal' => $data['tanggal'],
                'kode_pelanggan' => $data['kode_pelanggan'],
                'kode_salesman' => $data['kode_salesman'],
                'potongan' => (int) ($data['potongan'] ?? 0),
                'potongan_istimewa' => (int) ($data['potongan_istimewa'] ?? 0),
                'penyesuaian' => (int) ($data['penyesuaian'] ?? 0),
                'ppn' => (int) ($data['ppn'] ?? 0),
                'jenis_transaksi' => $data['jenis_transaksi'],
                'jenis_bayar' => $data['jenis_bayar'],
                'jatuh_tempo' => $data['jenis_transaksi'] === 'K' ? ($data['jatuh_tempo'] ?? null) : null,
                'status' => $data['jenis_transaksi'] === 'T' ? '1' : '0',
                'keterangan' => $data['keterangan'] ?? null,
                'status_batal' => '0',
                'id_user' => Auth::id() ?? 1,
            ]);

            $this->syncDetails($noFaktur, $items);

            return $penjualan;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, array<string, mixed>>  $items
     */
    public function updatePenjualan(Penjualan $penjualan, array $data, array $items): Penjualan
    {
        return DB::transaction(function () use ($penjualan, $data, $items) {
            $penjualan->update([
                'tanggal' => $data['tanggal'],
                'kode_pelanggan' => $data['kode_pelanggan'],
                'kode_salesman' => $data['kode_salesman'],
                'potongan' => (int) ($data['potongan'] ?? 0),
                'potongan_istimewa' => (int) ($data['potongan_istimewa'] ?? 0),
                'penyesuaian' => (int) ($data['penyesuaian'] ?? 0),
                'ppn' => (int) ($data['ppn'] ?? 0),
                'jenis_transaksi' => $data['jenis_transaksi'],
                'jenis_bayar' => $data['jenis_bayar'],
                'jatuh_tempo' => $data['jenis_transaksi'] === 'K' ? ($data['jatuh_tempo'] ?? null) : null,
                'keterangan' => $data['keterangan'] ?? null,
                'status_batal' => $data['status_batal'] ?? $penjualan->status_batal,
            ]);

            if (! empty($items)) {
                $this->syncDetails($penjualan->no_faktur, $items);
            }

            return $penjualan;
        });
    }

    public function getFakturDetail(Penjualan $penjualan): Penjualan
    {
        return $penjualan->load([
            'pelanggan.cabang',
            'salesman.cabang',
            'details.harga.produk',
            'historiBayar.salesman',
        ]);
    }

    /**
     * @return Collection<int, JenisVoucher>
     */
    public function getActiveVouchers(): Collection
    {
        return JenisVoucher::orderBy('id')->get();
    }

    /**
     * @return \Illuminate\Support\Collection<int, object>
     */
    public function getReturByFaktur(string $noFaktur): \Illuminate\Support\Collection
    {
        return DB::table('marketing_retur_detail as rd')
            ->select(
                'r.tanggal',
                'r.jenis_retur',
                'rd.*',
                'ph.kode_produk',
                'p.nama_produk',
                'p.isi_pcs_dus',
                'p.isi_pcs_pack'
            )
            ->join('marketing_retur as r', 'rd.no_retur', '=', 'r.no_retur')
            ->join('produk_harga as ph', 'rd.kode_harga', '=', 'ph.kode_harga')
            ->join('produk as p', 'ph.kode_produk', '=', 'p.kode_produk')
            ->where('r.no_faktur', $noFaktur)
            ->orderBy('r.tanggal', 'desc')
            ->get();
    }

    /**
     * @return \Illuminate\Support\Collection<int, object>
     */
    public function getHistoriBayarByFaktur(string $noFaktur): \Illuminate\Support\Collection
    {
        return DB::table('marketing_penjualan_historibayar as hb')
            ->select(
                'hb.*',
                's.nama_salesman',
                'jv.nama_voucher',
                'hbg.kode_giro',
                'hbg.giro_to_cash',
                'g.no_giro'
            )
            ->join('salesman as s', 'hb.kode_salesman', '=', 's.kode_salesman')
            ->leftJoin('jenis_voucher as jv', 'hb.jenis_voucher', '=', 'jv.id')
            ->leftJoin('marketing_penjualan_historibayar_giro as hbg', 'hb.no_bukti', '=', 'hbg.no_bukti')
            ->leftJoin('marketing_penjualan_giro as g', 'hbg.kode_giro', '=', 'g.kode_giro')
            ->where('hb.no_faktur', $noFaktur)
            ->orderBy('hb.tanggal', 'desc')
            ->orderBy('hb.created_at', 'desc')
            ->get();
    }

    /**
     * @return \Illuminate\Support\Collection<int, object>
     */
    public function getGiroByFaktur(string $noFaktur): \Illuminate\Support\Collection
    {
        return DB::table('marketing_penjualan_giro_detail as gd')
            ->select('g.*', 'gd.jumlah', 's.nama_salesman')
            ->join('marketing_penjualan_giro as g', 'gd.kode_giro', '=', 'g.kode_giro')
            ->join('salesman as s', 'g.kode_salesman', '=', 's.kode_salesman')
            ->where('gd.no_faktur', $noFaktur)
            ->orderBy('g.tanggal', 'desc')
            ->get();
    }

    /**
     * @return \Illuminate\Support\Collection<int, object>
     */
    public function getTransferByFaktur(string $noFaktur): \Illuminate\Support\Collection
    {
        return DB::table('marketing_penjualan_transfer_detail as td')
            ->select('t.*', 'td.jumlah', 's.nama_salesman')
            ->join('marketing_penjualan_transfer as t', 'td.kode_transfer', '=', 't.kode_transfer')
            ->join('salesman as s', 't.kode_salesman', '=', 's.kode_salesman')
            ->where('td.no_faktur', $noFaktur)
            ->orderBy('t.tanggal', 'desc')
            ->get();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function storePembayaran(Penjualan $penjualan, array $data): HistoriBayarPenjualan
    {
        return DB::transaction(function () use ($penjualan, $data) {
            $salesman = Salesman::where('kode_salesman', $data['kode_salesman'])->first();
            $kodeCabang = $salesman ? strtoupper($salesman->kode_cabang) : 'PST';
            $ym = date('ym', strtotime($data['tanggal']));
            $prefix = $kodeCabang.$ym;

            $last = HistoriBayarPenjualan::where('no_bukti', 'like', $prefix.'%')
                ->orderBy('no_bukti', 'desc')
                ->first();

            $next = 1;
            if ($last) {
                $suffix = substr($last->no_bukti, strlen($prefix));
                $next = ((int) preg_replace('/\D/', '', $suffix)) + 1;
            }
            $noBukti = substr($prefix.str_pad((string) $next, 7, '0', STR_PAD_LEFT), 0, 14);

            $isVoucher = ! empty($data['agreementvoucher']);
            $bayar = HistoriBayarPenjualan::create([
                'no_bukti' => $noBukti,
                'no_faktur' => $penjualan->no_faktur,
                'tanggal' => $data['tanggal'],
                'jenis_bayar' => $data['jenis_bayar'],
                'jumlah' => (int) $data['jumlah'],
                'voucher' => $isVoucher ? '1' : '0',
                'jenis_voucher' => $isVoucher ? (string) ($data['jenis_voucher'] ?? '0') : '0',
                'kode_salesman' => $data['kode_salesman'],
                'id_user' => Auth::id() ?? 1,
                'keterangan' => $data['keterangan'] ?? null,
            ]);

            if (! empty($data['agreementgiro']) && ! empty($data['kode_giro'])) {
                DB::table('marketing_penjualan_historibayar_giro')->insert([
                    'no_bukti' => $noBukti,
                    'kode_giro' => $data['kode_giro'],
                    'giro_to_cash' => '1',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $this->refreshStatusLunas($penjualan);

            return $bayar;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function storeGiro(Penjualan $penjualan, array $data): GiroPenjualan
    {
        return DB::transaction(function () use ($penjualan, $data) {
            $prefix = 'GR'.date('ym', strtotime($data['tanggal']));
            $last = GiroPenjualan::where('kode_giro', 'like', $prefix.'%')->orderBy('kode_giro', 'desc')->first();
            $next = $last ? ((int) substr($last->kode_giro, strlen($prefix))) + 1 : 1;
            $kodeGiro = substr($prefix.str_pad((string) $next, 4, '0', STR_PAD_LEFT), 0, 10);

            $giro = GiroPenjualan::create([
                'kode_giro' => $kodeGiro,
                'tanggal' => $data['tanggal'],
                'no_giro' => $data['no_giro'],
                'kode_pelanggan' => $penjualan->kode_pelanggan,
                'kode_salesman' => $data['kode_salesman'],
                'bank_pengirim' => $data['bank_pengirim'],
                'jatuh_tempo' => $data['jatuh_tempo'],
                'status' => $data['status'] ?? '0',
                'tanggal_ditolak' => ($data['status'] ?? '0') === '2' ? $data['tanggal'] : null,
                'keterangan' => $data['keterangan'] ?? null,
            ]);

            DB::table('marketing_penjualan_giro_detail')->insert([
                'kode_giro' => $kodeGiro,
                'no_faktur' => $penjualan->no_faktur,
                'jumlah' => (int) $data['jumlah'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return $giro;
        });
    }

    public function deleteGiro(GiroPenjualan $giro): void
    {
        DB::transaction(function () use ($giro) {
            $giro->delete();
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function storeTransfer(Penjualan $penjualan, array $data): TransferPenjualan
    {
        return DB::transaction(function () use ($penjualan, $data) {
            $prefix = 'TR'.date('ym', strtotime($data['tanggal']));
            $last = TransferPenjualan::where('kode_transfer', 'like', $prefix.'%')->orderBy('kode_transfer', 'desc')->first();
            $next = $last ? ((int) substr($last->kode_transfer, strlen($prefix))) + 1 : 1;
            $kodeTransfer = substr($prefix.str_pad((string) $next, 4, '0', STR_PAD_LEFT), 0, 10);

            $transfer = TransferPenjualan::create([
                'kode_transfer' => $kodeTransfer,
                'tanggal' => $data['tanggal'],
                'kode_pelanggan' => $penjualan->kode_pelanggan,
                'bank_pengirim' => $data['bank_pengirim'],
                'jatuh_tempo' => $data['jatuh_tempo'],
                'status' => $data['status'] ?? '0',
                'kode_salesman' => $data['kode_salesman'],
                'keterangan' => $data['keterangan'] ?? null,
            ]);

            DB::table('marketing_penjualan_transfer_detail')->insert([
                'kode_transfer' => $kodeTransfer,
                'no_faktur' => $penjualan->no_faktur,
                'jumlah' => (int) $data['jumlah'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return $transfer;
        });
    }

    public function deleteTransfer(TransferPenjualan $transfer): void
    {
        DB::transaction(function () use ($transfer) {
            $transfer->delete();
        });
    }

    public function deletePembayaran(HistoriBayarPenjualan $bayar): void
    {
        DB::transaction(function () use ($bayar) {
            $penjualan = $bayar->penjualan;
            $bayar->delete();
            if ($penjualan) {
                $this->refreshStatusLunas($penjualan);
            }
        });
    }

    protected function refreshStatusLunas(Penjualan $penjualan): void
    {
        $bruto = (int) $penjualan->details()->sum('subtotal');
        $pot = (int) $penjualan->potongan + (int) $penjualan->potongan_istimewa + (int) $penjualan->penyesuaian;
        $netto = max(0, $bruto - $pot + (int) $penjualan->ppn);
        $totalBayar = (int) $penjualan->historiBayar()->sum('jumlah');

        $penjualan->update([
            'status' => $totalBayar >= $netto ? '1' : '0',
        ]);
    }

    public function batalFaktur(Penjualan $penjualan, string $keterangan): Penjualan
    {
        return DB::transaction(function () use ($penjualan, $keterangan) {
            $penjualan->update([
                'status_batal' => '1',
                'keterangan' => $keterangan,
            ]);

            return $penjualan;
        });
    }

    public function deletePenjualan(Penjualan $penjualan): void
    {
        DB::transaction(function () use ($penjualan) {
            $penjualan->delete();
        });
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     */
    protected function syncDetails(string $noFaktur, array $items): void
    {
        DetailPenjualan::where('no_faktur', $noFaktur)->delete();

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
            $isiDus = (int) ($h->produk->isi_pcs_dus ?? 1);
            $isiPack = (int) ($h->produk->isi_pcs_pack ?? 0);
            $jumlah = ($dus * $isiDus) + ($pack * $isiPack) + $pcs;

            if ($jumlah > 0) {
                $subtotal = ($dus * (int) $h->harga_dus) + ($pack * (int) $h->harga_pack) + ($pcs * (int) $h->harga_pcs);
                $details[] = [
                    'no_faktur' => $noFaktur,
                    'kode_harga' => $kodeHarga,
                    'harga_dus' => (int) $h->harga_dus,
                    'harga_pack' => (int) $h->harga_pack,
                    'harga_pcs' => (int) $h->harga_pcs,
                    'jumlah' => $jumlah,
                    'subtotal' => $subtotal,
                    'status_promosi' => $item['status_promosi'] ?? '0',
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        if (! empty($details)) {
            DetailPenjualan::insert($details);
        }
    }
}
