<?php

namespace App\Services;

use App\Models\Cabang;
use App\Models\DetailMutasiGudangCabang;
use App\Models\DetailSaldoAwalGudangCabang;
use App\Models\MutasiGudangCabang;
use App\Models\Produk;
use App\Models\SaldoAwalGudangCabang;
use App\Models\Salesman;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class LaporanGudangCabangService
{
    /**
     * @return array<string, int>
     */
    public function getStats(): array
    {
        return [
            'mutasi' => MutasiGudangCabang::count(),
            'saldo_awal' => SaldoAwalGudangCabang::count(),
            'produk' => Produk::where('status_aktif_produk', '1')->count(),
            'cabang' => Cabang::count(),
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
     * @return Collection<int, Produk>
     */
    public function getActiveProduk(): Collection
    {
        return Produk::where('status_aktif_produk', '1')
            ->orderBy('urutan')
            ->orderBy('kode_produk')
            ->get();
    }

    /**
     * @return Collection<int, Salesman>
     */
    public function getAllSalesman(): Collection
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
     * @return array{0: int, 1: int, 2: int}
     */
    public static function convertToDusPackPcs(int $isiPcsDus, int $isiPcsPack, int $jumlah): array
    {
        if ($isiPcsDus <= 0) {
            return [0, 0, 0];
        }
        $jumlah = abs($jumlah);
        $dus = (int) floor($jumlah / $isiPcsDus);
        $sisaDus = $jumlah % $isiPcsDus;
        if ($isiPcsPack > 0) {
            $pack = (int) floor($sisaDus / $isiPcsPack);
            $pcs = $sisaDus % $isiPcsPack;
        } else {
            $pack = 0;
            $pcs = $sisaDus;
        }

        return [$dus, $pack, $pcs];
    }

    public static function dateToIndo(string $date): string
    {
        $bulanIndo = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];
        $ts = strtotime($date);
        $tgl = date('d', $ts);
        $bln = $bulanIndo[(int) date('m', $ts)] ?? date('m', $ts);
        $thn = date('Y', $ts);

        return "{$tgl} {$bln} {$thn}";
    }

    /**
     * Get Good Stok / Bad Stok ledger matching portax cetak format.
     *
     * @return array<string, mixed>
     */
    public function getPersediaanKartu(string $kodeCabang, string $kodeProduk, string $dari, string $sampai, string $kondisi): array
    {
        $cabang = Cabang::where('kode_cabang', $kodeCabang)->first();
        $produk = Produk::where('kode_produk', $kodeProduk)->first();

        $bulan = (int) date('m', strtotime($dari));
        $tahun = date('Y', strtotime($dari));
        $awalBulan = sprintf('%04d-%02d-01', (int) $tahun, $bulan);

        $saKondisiValues = $kondisi === 'G' ? ['GS', 'G'] : ['BS', 'B'];

        $ceksaldo = SaldoAwalGudangCabang::where('kode_cabang', $kodeCabang)
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->whereIn('kondisi', $saKondisiValues)
            ->first();

        $saldoAwalBulan = (int) DetailSaldoAwalGudangCabang::query()
            ->join('gudang_cabang_saldoawal', 'gudang_cabang_saldoawal_detail.kode_saldo_awal', '=', 'gudang_cabang_saldoawal.kode_saldo_awal')
            ->where('gudang_cabang_saldoawal.kode_cabang', $kodeCabang)
            ->where('gudang_cabang_saldoawal.bulan', $bulan)
            ->where('gudang_cabang_saldoawal.tahun', $tahun)
            ->whereIn('gudang_cabang_saldoawal.kondisi', $saKondisiValues)
            ->where('gudang_cabang_saldoawal_detail.kode_produk', $kodeProduk)
            ->sum('gudang_cabang_saldoawal_detail.jumlah');

        $inOutCol = $kondisi === 'G' ? 'in_out_good' : 'in_out_bad';

        $mutasiSebelum = (int) (DetailMutasiGudangCabang::query()
            ->selectRaw("SUM(CASE WHEN gudang_cabang_mutasi.{$inOutCol} = 'I' THEN gudang_cabang_mutasi_detail.jumlah ELSE -gudang_cabang_mutasi_detail.jumlah END) as net")
            ->join('gudang_cabang_mutasi', 'gudang_cabang_mutasi_detail.no_mutasi', '=', 'gudang_cabang_mutasi.no_mutasi')
            ->where('gudang_cabang_mutasi.kode_cabang', $kodeCabang)
            ->where('gudang_cabang_mutasi_detail.kode_produk', $kodeProduk)
            ->whereNotNull("gudang_cabang_mutasi.{$inOutCol}")
            ->where('gudang_cabang_mutasi.tanggal', '>=', $awalBulan)
            ->where('gudang_cabang_mutasi.tanggal', '<', $dari)
            ->value('net') ?? 0);

        $saldoAwalJumlah = $saldoAwalBulan + $mutasiSebelum;
        $isiPcsDus = (int) ($produk->isi_pcs_dus ?? 1);
        $saldoAwal = $isiPcsDus > 0 ? ($saldoAwalJumlah / $isiPcsDus) : 0;

        $mutasi = DetailMutasiGudangCabang::query()
            ->select(
                'gudang_cabang_mutasi.no_mutasi',
                'gudang_cabang_mutasi.tanggal',
                'gudang_cabang_mutasi.jenis_mutasi',
                'gudang_cabang_mutasi.no_surat_jalan',
                'gudang_cabang_mutasi.keterangan',
                'gudang_cabang_jenis_mutasi.jenis_mutasi as nama_jenis_mutasi',
                'gudang_cabang_mutasi.in_out_good',
                'gudang_cabang_mutasi.in_out_bad',
                'gudang_cabang_mutasi.created_at',
                'gudang_cabang_mutasi.updated_at',
                'produk.isi_pcs_dus',
                'produk.isi_pcs_pack',
                DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='SJ', gudang_cabang_mutasi_detail.jumlah, 0)) as pusat"),
                DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='TI', gudang_cabang_mutasi_detail.jumlah, 0)) as transit_in"),
                DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='RT', gudang_cabang_mutasi_detail.jumlah, 0)) as retur"),
                DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='HK', gudang_cabang_mutasi_detail.jumlah, 0)) as hutang_kirim"),
                DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='PT', gudang_cabang_mutasi_detail.jumlah, 0)) as pelunasan_ttr"),
                DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='PB', gudang_cabang_mutasi_detail.jumlah, 0)) as penyesuaian_bad"),
                DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='RK', gudang_cabang_mutasi_detail.jumlah, 0)) as repack"),
                DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='PY' AND in_out_good='I', gudang_cabang_mutasi_detail.jumlah, 0)) as penyesuaian_in"),
                DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='PJ', gudang_cabang_mutasi_detail.jumlah, 0)) as penjualan"),
                DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='PR', gudang_cabang_mutasi_detail.jumlah, 0)) as promosi"),
                DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='RP', gudang_cabang_mutasi_detail.jumlah, 0)) as reject_pasar"),
                DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='RM', gudang_cabang_mutasi_detail.jumlah, 0)) as reject_mobil"),
                DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='RG', gudang_cabang_mutasi_detail.jumlah, 0)) as reject_gudang"),
                DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='TO', gudang_cabang_mutasi_detail.jumlah, 0)) as transit_out"),
                DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='TR', gudang_cabang_mutasi_detail.jumlah, 0)) as ttr"),
                DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='GB', gudang_cabang_mutasi_detail.jumlah, 0)) as ganti_barang"),
                DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='PH', gudang_cabang_mutasi_detail.jumlah, 0)) as pelunasan_hutangkirim"),
                DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='PY' AND in_out_good='O', gudang_cabang_mutasi_detail.jumlah, 0)) as penyesuaian_out"),
                DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='KP', gudang_cabang_mutasi_detail.jumlah, 0)) as kirim_pusat"),
                DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='PB' AND in_out_bad='I', gudang_cabang_mutasi_detail.jumlah, 0)) as penyesuaian_bad_in"),
                DB::raw("SUM(IF(gudang_cabang_mutasi.jenis_mutasi='PB' AND in_out_bad='O', gudang_cabang_mutasi_detail.jumlah, 0)) as penyesuaian_bad_out")
            )
            ->join('produk', 'gudang_cabang_mutasi_detail.kode_produk', '=', 'produk.kode_produk')
            ->join('gudang_cabang_mutasi', 'gudang_cabang_mutasi_detail.no_mutasi', '=', 'gudang_cabang_mutasi.no_mutasi')
            ->join('gudang_cabang_jenis_mutasi', 'gudang_cabang_mutasi.jenis_mutasi', '=', 'gudang_cabang_jenis_mutasi.kode_jenis_mutasi')
            ->where('gudang_cabang_mutasi.kode_cabang', $kodeCabang)
            ->where('gudang_cabang_mutasi_detail.kode_produk', $kodeProduk)
            ->whereNotNull("gudang_cabang_mutasi.{$inOutCol}")
            ->whereBetween('gudang_cabang_mutasi.tanggal', [$dari, $sampai])
            ->groupBy(
                'gudang_cabang_mutasi.no_mutasi',
                'gudang_cabang_mutasi.tanggal',
                'gudang_cabang_mutasi.jenis_mutasi',
                'gudang_cabang_mutasi.no_surat_jalan',
                'gudang_cabang_mutasi.keterangan',
                'gudang_cabang_jenis_mutasi.jenis_mutasi',
                'gudang_cabang_mutasi.in_out_good',
                'gudang_cabang_mutasi.in_out_bad',
                'gudang_cabang_mutasi.created_at',
                'gudang_cabang_mutasi.updated_at',
                'produk.isi_pcs_dus',
                'produk.isi_pcs_pack'
            )
            ->orderBy('gudang_cabang_mutasi.tanggal')
            ->orderBy('gudang_cabang_jenis_mutasi.order')
            ->orderBy('gudang_cabang_mutasi.created_at')
            ->get();

        return compact('cabang', 'produk', 'ceksaldo', 'saldoAwal', 'saldoAwalJumlah', 'mutasi', 'dari', 'sampai', 'kondisi');
    }

    /**
     * Get Rekap Persediaan matching portax rekappersediaan_cetak format.
     *
     * @return array<string, mixed>
     */
    public function getRekapPersediaan(string $kodeCabang, string $dari, string $sampai): array
    {
        $cabang = Cabang::where('kode_cabang', $kodeCabang)->first();
        $produks = $this->getActiveProduk();
        $bulan = (int) date('m', strtotime($dari));
        $tahun = date('Y', strtotime($dari));

        $saldoMap = DetailSaldoAwalGudangCabang::query()
            ->select('gudang_cabang_saldoawal_detail.kode_produk', 'gudang_cabang_saldoawal.kondisi', DB::raw('SUM(jumlah) as total'))
            ->join('gudang_cabang_saldoawal', 'gudang_cabang_saldoawal_detail.kode_saldo_awal', '=', 'gudang_cabang_saldoawal.kode_saldo_awal')
            ->where('gudang_cabang_saldoawal.kode_cabang', $kodeCabang)
            ->where('gudang_cabang_saldoawal.bulan', $bulan)
            ->where('gudang_cabang_saldoawal.tahun', $tahun)
            ->groupBy('gudang_cabang_saldoawal_detail.kode_produk', 'gudang_cabang_saldoawal.kondisi')
            ->get()
            ->groupBy('kode_produk');

        $mutasiMap = DetailMutasiGudangCabang::query()
            ->select(
                'gudang_cabang_mutasi_detail.kode_produk',
                DB::raw("SUM(IF(jenis_mutasi='SJ', jumlah, 0)) as pusat"),
                DB::raw("SUM(IF(jenis_mutasi='TI', jumlah, 0)) as transit_in"),
                DB::raw("SUM(IF(jenis_mutasi='RT', jumlah, 0)) as retur"),
                DB::raw("SUM(IF(jenis_mutasi='HK', jumlah, 0)) as hutang_kirim"),
                DB::raw("SUM(IF(jenis_mutasi='PT', jumlah, 0)) as pelunasan_ttr"),
                DB::raw("SUM(IF(jenis_mutasi='PB', jumlah, 0)) as penyesuaian_bad"),
                DB::raw("SUM(IF(jenis_mutasi='RK', jumlah, 0)) as repack"),
                DB::raw("SUM(IF(jenis_mutasi='PY' AND in_out_good='I', jumlah, 0)) as penyesuaian_in"),
                DB::raw("SUM(IF(jenis_mutasi='PJ', jumlah, 0)) as penjualan"),
                DB::raw("SUM(IF(jenis_mutasi='PR', jumlah, 0)) as promosi"),
                DB::raw("SUM(IF(jenis_mutasi='RP', jumlah, 0)) as reject_pasar"),
                DB::raw("SUM(IF(jenis_mutasi='RM', jumlah, 0)) as reject_mobil"),
                DB::raw("SUM(IF(jenis_mutasi='RG', jumlah, 0)) as reject_gudang"),
                DB::raw("SUM(IF(jenis_mutasi='TO', jumlah, 0)) as transit_out"),
                DB::raw("SUM(IF(jenis_mutasi='TR', jumlah, 0)) as ttr"),
                DB::raw("SUM(IF(jenis_mutasi='GB', jumlah, 0)) as ganti_barang"),
                DB::raw("SUM(IF(jenis_mutasi='PH', jumlah, 0)) as pelunasan_hutangkirim"),
                DB::raw("SUM(IF(jenis_mutasi='PY' AND in_out_good='O', jumlah, 0)) as penyesuaian_out"),
                DB::raw("SUM(IF(jenis_mutasi='KP', jumlah, 0)) as kirim_pusat"),
                DB::raw("SUM(IF(jenis_mutasi='PB' AND in_out_bad='I', jumlah, 0)) as penyesuaian_bad_in"),
                DB::raw("SUM(IF(jenis_mutasi='PB' AND in_out_bad='O', jumlah, 0)) as penyesuaian_bad_out")
            )
            ->join('gudang_cabang_mutasi', 'gudang_cabang_mutasi_detail.no_mutasi', '=', 'gudang_cabang_mutasi.no_mutasi')
            ->where('gudang_cabang_mutasi.kode_cabang', $kodeCabang)
            ->whereBetween('gudang_cabang_mutasi.tanggal', [$dari, $sampai])
            ->groupBy('gudang_cabang_mutasi_detail.kode_produk')
            ->get()
            ->keyBy('kode_produk');

        $rows = $produks->map(function ($p) use ($saldoMap, $mutasiMap) {
            $saGroup = $saldoMap->get($p->kode_produk, collect());
            $saGood = (int) (optional($saGroup->firstWhere('kondisi', 'GS'))->total ?? optional($saGroup->firstWhere('kondisi', 'G'))->total);
            $saBad = (int) (optional($saGroup->firstWhere('kondisi', 'BS'))->total ?? optional($saGroup->firstWhere('kondisi', 'B'))->total);
            $m = $mutasiMap->get($p->kode_produk);

            return (object) [
                'kode_produk' => $p->kode_produk,
                'nama_produk' => $p->nama_produk,
                'isi_pcs_dus' => (int) ($p->isi_pcs_dus ?: 1),
                'isi_pcs_pack' => (int) ($p->isi_pcs_pack ?: 0),
                'sa_good' => $saGood,
                'sa_bad' => $saBad,
                'pusat' => (int) ($m->pusat ?? 0),
                'transit_in' => (int) ($m->transit_in ?? 0),
                'retur' => (int) ($m->retur ?? 0),
                'hutang_kirim' => (int) ($m->hutang_kirim ?? 0),
                'pelunasan_ttr' => (int) ($m->pelunasan_ttr ?? 0),
                'penyesuaian_bad' => (int) ($m->penyesuaian_bad ?? 0),
                'repack' => (int) ($m->repack ?? 0),
                'penyesuaian_in' => (int) ($m->penyesuaian_in ?? 0),
                'penjualan' => (int) ($m->penjualan ?? 0),
                'promosi' => (int) ($m->promosi ?? 0),
                'reject_pasar' => (int) ($m->reject_pasar ?? 0),
                'reject_mobil' => (int) ($m->reject_mobil ?? 0),
                'reject_gudang' => (int) ($m->reject_gudang ?? 0),
                'transit_out' => (int) ($m->transit_out ?? 0),
                'ttr' => (int) ($m->ttr ?? 0),
                'ganti_barang' => (int) ($m->ganti_barang ?? 0),
                'pelunasan_hutangkirim' => (int) ($m->pelunasan_hutangkirim ?? 0),
                'penyesuaian_out' => (int) ($m->penyesuaian_out ?? 0),
                'kirim_pusat' => (int) ($m->kirim_pusat ?? 0),
                'penyesuaian_bad_in' => (int) ($m->penyesuaian_bad_in ?? 0),
                'penyesuaian_bad_out' => (int) ($m->penyesuaian_bad_out ?? 0),
            ];
        });

        return compact('cabang', 'rows', 'dari', 'sampai');
    }
}
