<?php

namespace App\Services;

use App\Models\Cabang;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\Salesman;
use App\Models\SupplierMarketing;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class LaporanMarketingService
{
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
        $query = Pelanggan::where('status_aktif_pelanggan', '1');
        $userBranch = auth()->user()->kode_cabang ?? 'PST';
        if ($userBranch !== 'PST' && $userBranch !== '') {
            $query->where('kode_cabang', $userBranch);
        }

        return $query->orderBy('nama_pelanggan')
            ->limit(200)
            ->get();
    }

    /**
     * @return Collection<int, SupplierMarketing>
     */
    public function getAllSupplier(): Collection
    {
        return SupplierMarketing::orderBy('nama_supplier')->get();
    }

    /**
     * @return Collection<int, Produk>
     */
    public function getActiveProduk(): Collection
    {
        return Produk::where('status_aktif_produk', '1')->orderBy('kode_produk')->get();
    }

    /**
     * @return \Illuminate\Support\Collection<int, object>
     */
    public function getPenjualan(string $dari, string $sampai, ?string $kodeCabang = null, ?string $kodeSalesman = null, ?string $kodePelanggan = null, ?string $jenisTransaksi = null, ?string $statusPenjualan = null): \Illuminate\Support\Collection
    {
        return DB::table('marketing_penjualan_detail as d')
            ->select(
                'p.tanggal',
                'p.no_faktur',
                'p.kode_pelanggan',
                'pl.nama_pelanggan',
                'pl.hari',
                'pl.alamat_pelanggan',
                's.nama_salesman',
                's.kode_cabang',
                'p.jenis_transaksi',
                'p.jenis_bayar',
                'p.status_batal',
                'p.potongan',
                'p.potongan_istimewa',
                'p.penyesuaian',
                'p.ppn',
                'h.kode_produk',
                'pr.nama_produk',
                'pr.isi_pcs_dus',
                'pr.isi_pcs_pack',
                'd.harga_dus',
                'd.harga_pack',
                'd.harga_pcs',
                'd.jumlah',
                'd.subtotal',
                'd.status_promosi'
            )
            ->join('marketing_penjualan as p', 'd.no_faktur', '=', 'p.no_faktur')
            ->join('pelanggan as pl', 'p.kode_pelanggan', '=', 'pl.kode_pelanggan')
            ->join('salesman as s', 'p.kode_salesman', '=', 's.kode_salesman')
            ->join('produk_harga as h', 'd.kode_harga', '=', 'h.kode_harga')
            ->join('produk as pr', 'h.kode_produk', '=', 'pr.kode_produk')
            ->whereBetween('p.tanggal', [$dari, $sampai])
            ->when($kodeCabang, fn ($q) => $q->where('s.kode_cabang', $kodeCabang))
            ->when($kodeSalesman, fn ($q) => $q->where('p.kode_salesman', $kodeSalesman))
            ->when($kodePelanggan, fn ($q) => $q->where('p.kode_pelanggan', $kodePelanggan))
            ->when($jenisTransaksi, fn ($q) => $q->where('p.jenis_transaksi', $jenisTransaksi))
            ->when($statusPenjualan === '1', fn ($q) => $q->where('p.status_batal', 1))
            ->when($statusPenjualan === '2', fn ($q) => $q->where('p.status_batal', 0))
            ->orderBy('p.tanggal')
            ->orderBy('p.no_faktur')
            ->get();
    }

    /**
     * @return \Illuminate\Support\Collection<int, object>
     */
    public function getRekapPenjualan(string $dari, string $sampai, ?string $kodeCabang = null, ?string $kodeSalesman = null): \Illuminate\Support\Collection
    {
        $bayarSub = DB::table('marketing_penjualan_historibayar as hb')
            ->join('marketing_penjualan as pj', 'hb.no_faktur', '=', 'pj.no_faktur')
            ->select('pj.kode_salesman', DB::raw('SUM(hb.jumlah) as penerimaan_uang'))
            ->whereBetween('hb.tanggal', [$dari, $sampai])
            ->groupBy('pj.kode_salesman');

        $returSub = DB::table('marketing_retur_detail as rd')
            ->join('marketing_retur as r', 'rd.no_retur', '=', 'r.no_retur')
            ->join('marketing_penjualan as pj', 'r.no_faktur', '=', 'pj.no_faktur')
            ->select('pj.kode_salesman', DB::raw('SUM(rd.subtotal) as total_retur'))
            ->whereBetween('r.tanggal', [$dari, $sampai])
            ->where('r.jenis_retur', 'PF')
            ->groupBy('pj.kode_salesman');

        return DB::table('marketing_penjualan as p')
            ->join('salesman as s', 'p.kode_salesman', '=', 's.kode_salesman')
            ->leftJoin('marketing_penjualan_detail as d', 'p.no_faktur', '=', 'd.no_faktur')
            ->leftJoinSub($bayarSub, 'byr', 's.kode_salesman', '=', 'byr.kode_salesman')
            ->leftJoinSub($returSub, 'rtr', 's.kode_salesman', '=', 'rtr.kode_salesman')
            ->select(
                's.kode_salesman',
                's.nama_salesman',
                's.kode_cabang',
                DB::raw('COALESCE(SUM(d.subtotal), 0) as bruto'),
                DB::raw('COALESCE(SUM(DISTINCT p.potongan), 0) as potongan'),
                DB::raw('COALESCE(SUM(DISTINCT p.potongan_istimewa), 0) as potongan_istimewa'),
                DB::raw('COALESCE(SUM(DISTINCT p.penyesuaian), 0) as penyesuaian'),
                DB::raw('COALESCE(MAX(byr.penerimaan_uang), 0) as penerimaan_uang'),
                DB::raw('COALESCE(MAX(rtr.total_retur), 0) as total_retur')
            )
            ->where('p.status_batal', '0')
            ->whereBetween('p.tanggal', [$dari, $sampai])
            ->when($kodeCabang, fn ($q) => $q->where('s.kode_cabang', $kodeCabang))
            ->when($kodeSalesman, fn ($q) => $q->where('s.kode_salesman', $kodeSalesman))
            ->groupBy('s.kode_salesman', 's.nama_salesman', 's.kode_cabang')
            ->orderBy('s.kode_cabang')
            ->orderBy('s.nama_salesman')
            ->get();
    }

    /**
     * @return \Illuminate\Support\Collection<int, object>
     */
    public function getKasBesar(string $dari, string $sampai, ?string $kodeCabang = null, ?string $kodeSalesman = null): \Illuminate\Support\Collection
    {
        return DB::table('marketing_penjualan_historibayar as hb')
            ->select(
                'hb.tanggal',
                'hb.no_bukti',
                'hb.no_faktur',
                'hb.jenis_bayar',
                'hb.jumlah',
                'hb.voucher',
                'hb.keterangan',
                'p.tanggal as tgl_faktur',
                'p.jatuh_tempo',
                'p.jenis_transaksi',
                'p.kode_pelanggan',
                'pl.nama_pelanggan',
                's.nama_salesman',
                's.kode_cabang'
            )
            ->join('marketing_penjualan as p', 'hb.no_faktur', '=', 'p.no_faktur')
            ->join('pelanggan as pl', 'p.kode_pelanggan', '=', 'pl.kode_pelanggan')
            ->join('salesman as s', 'hb.kode_salesman', '=', 's.kode_salesman')
            ->whereBetween('hb.tanggal', [$dari, $sampai])
            ->when($kodeCabang, fn ($q) => $q->where('s.kode_cabang', $kodeCabang))
            ->when($kodeSalesman, fn ($q) => $q->where('hb.kode_salesman', $kodeSalesman))
            ->orderBy('hb.tanggal')
            ->orderBy('hb.no_bukti')
            ->get();
    }

    /**
     * @return \Illuminate\Support\Collection<int, object>
     */
    public function getRetur(string $dari, string $sampai, ?string $kodeCabang = null, ?string $kodeSalesman = null, ?string $jenisRetur = null): \Illuminate\Support\Collection
    {
        return DB::table('marketing_retur_detail as d')
            ->select(
                'r.tanggal',
                'r.no_retur',
                'r.no_ref',
                'r.no_faktur',
                'r.jenis_retur',
                'p.kode_pelanggan',
                'p.jenis_transaksi',
                'pl.nama_pelanggan',
                'pl.hari',
                's.nama_salesman',
                's.kode_cabang',
                'h.kode_produk',
                'pr.nama_produk',
                'pr.isi_pcs_dus',
                'pr.isi_pcs_pack',
                'd.harga_dus',
                'd.harga_pack',
                'd.harga_pcs',
                'd.jumlah',
                'd.subtotal'
            )
            ->join('marketing_retur as r', 'd.no_retur', '=', 'r.no_retur')
            ->join('marketing_penjualan as p', 'r.no_faktur', '=', 'p.no_faktur')
            ->join('pelanggan as pl', 'p.kode_pelanggan', '=', 'pl.kode_pelanggan')
            ->join('salesman as s', 'p.kode_salesman', '=', 's.kode_salesman')
            ->join('produk_harga as h', 'd.kode_harga', '=', 'h.kode_harga')
            ->join('produk as pr', 'h.kode_produk', '=', 'pr.kode_produk')
            ->whereBetween('r.tanggal', [$dari, $sampai])
            ->when($kodeCabang, fn ($q) => $q->where('s.kode_cabang', $kodeCabang))
            ->when($kodeSalesman, fn ($q) => $q->where('p.kode_salesman', $kodeSalesman))
            ->when($jenisRetur, fn ($q) => $q->where('r.jenis_retur', $jenisRetur))
            ->orderBy('r.tanggal')
            ->orderBy('r.no_retur')
            ->get();
    }

    /**
     * @return array<string, mixed>
     */
    public function getTunaiKredit(string $dari, string $sampai, ?string $kodeCabang = null, ?string $kodeSalesman = null): array
    {
        $rows = DB::table('marketing_penjualan_detail as d')
            ->join('marketing_penjualan as p', 'd.no_faktur', '=', 'p.no_faktur')
            ->join('salesman as s', 'p.kode_salesman', '=', 's.kode_salesman')
            ->join('produk_harga as h', 'd.kode_harga', '=', 'h.kode_harga')
            ->join('produk as pr', 'h.kode_produk', '=', 'pr.kode_produk')
            ->select(
                'pr.kode_produk',
                'pr.nama_produk',
                'pr.isi_pcs_dus',
                'pr.isi_pcs_pack',
                DB::raw("SUM(CASE WHEN p.jenis_transaksi = 'T' THEN d.jumlah ELSE 0 END) as jml_tunai"),
                DB::raw("SUM(CASE WHEN p.jenis_transaksi = 'T' THEN d.subtotal ELSE 0 END) as total_tunai"),
                DB::raw("SUM(CASE WHEN p.jenis_transaksi = 'K' THEN d.jumlah ELSE 0 END) as jml_kredit"),
                DB::raw("SUM(CASE WHEN p.jenis_transaksi = 'K' THEN d.subtotal ELSE 0 END) as total_kredit")
            )
            ->where('p.status_batal', '0')
            ->whereBetween('p.tanggal', [$dari, $sampai])
            ->when($kodeCabang, fn ($q) => $q->where('s.kode_cabang', $kodeCabang))
            ->when($kodeSalesman, fn ($q) => $q->where('p.kode_salesman', $kodeSalesman))
            ->groupBy('pr.kode_produk', 'pr.nama_produk', 'pr.isi_pcs_dus', 'pr.isi_pcs_pack')
            ->orderBy('pr.kode_produk')
            ->get();

        $potongan = DB::table('marketing_penjualan as p')
            ->join('salesman as s', 'p.kode_salesman', '=', 's.kode_salesman')
            ->selectRaw("
                COALESCE(SUM(CASE WHEN p.jenis_transaksi = 'T' THEN p.potongan ELSE 0 END), 0) as potongan_tunai,
                COALESCE(SUM(CASE WHEN p.jenis_transaksi = 'K' THEN p.potongan ELSE 0 END), 0) as potongan_kredit,
                COALESCE(SUM(CASE WHEN p.jenis_transaksi = 'T' THEN p.potongan_istimewa ELSE 0 END), 0) as potis_tunai,
                COALESCE(SUM(CASE WHEN p.jenis_transaksi = 'K' THEN p.potongan_istimewa ELSE 0 END), 0) as potis_kredit,
                COALESCE(SUM(CASE WHEN p.jenis_transaksi = 'T' THEN p.penyesuaian ELSE 0 END), 0) as peny_tunai,
                COALESCE(SUM(CASE WHEN p.jenis_transaksi = 'K' THEN p.penyesuaian ELSE 0 END), 0) as peny_kredit
            ")
            ->where('p.status_batal', '0')
            ->whereBetween('p.tanggal', [$dari, $sampai])
            ->when($kodeCabang, fn ($q) => $q->where('s.kode_cabang', $kodeCabang))
            ->when($kodeSalesman, fn ($q) => $q->where('p.kode_salesman', $kodeSalesman))
            ->first();

        $retur = DB::table('marketing_retur_detail as d')
            ->join('marketing_retur as r', 'd.no_retur', '=', 'r.no_retur')
            ->join('marketing_penjualan as p', 'r.no_faktur', '=', 'p.no_faktur')
            ->join('salesman as s', 'p.kode_salesman', '=', 's.kode_salesman')
            ->selectRaw("
                COALESCE(SUM(CASE WHEN p.jenis_transaksi = 'T' THEN d.subtotal ELSE 0 END), 0) as retur_tunai,
                COALESCE(SUM(CASE WHEN p.jenis_transaksi = 'K' THEN d.subtotal ELSE 0 END), 0) as retur_kredit
            ")
            ->where('r.jenis_retur', 'PF')
            ->whereBetween('r.tanggal', [$dari, $sampai])
            ->when($kodeCabang, fn ($q) => $q->where('s.kode_cabang', $kodeCabang))
            ->when($kodeSalesman, fn ($q) => $q->where('p.kode_salesman', $kodeSalesman))
            ->first();

        return compact('rows', 'potongan', 'retur');
    }

    /**
     * @return \Illuminate\Support\Collection<int, object>
     */
    public function getKartuPiutang(string $dari, string $sampai, ?string $kodeCabang = null, ?string $kodeSalesman = null, ?string $kodePelanggan = null): \Illuminate\Support\Collection
    {
        $detailSub = DB::table('marketing_penjualan_detail')
            ->select('no_faktur', DB::raw('SUM(subtotal) as bruto'))
            ->groupBy('no_faktur');

        $bayarSub = DB::table('marketing_penjualan_historibayar')
            ->select('no_faktur', DB::raw('SUM(jumlah) as jml_bayar'), DB::raw('MAX(tanggal) as last_payment'))
            ->where('tanggal', '<=', $sampai)
            ->groupBy('no_faktur');

        $returSub = DB::table('marketing_retur_detail as rd')
            ->join('marketing_retur as r', 'rd.no_retur', '=', 'r.no_retur')
            ->select('r.no_faktur', DB::raw('SUM(rd.subtotal) as total_retur'))
            ->where('r.jenis_retur', 'PF')
            ->where('r.tanggal', '<=', $sampai)
            ->groupBy('r.no_faktur');

        return DB::table('marketing_penjualan as p')
            ->join('pelanggan as pl', 'p.kode_pelanggan', '=', 'pl.kode_pelanggan')
            ->join('salesman as s', 'p.kode_salesman', '=', 's.kode_salesman')
            ->leftJoinSub($detailSub, 'dtl', 'p.no_faktur', '=', 'dtl.no_faktur')
            ->leftJoinSub($bayarSub, 'byr', 'p.no_faktur', '=', 'byr.no_faktur')
            ->leftJoinSub($returSub, 'rtr', 'p.no_faktur', '=', 'rtr.no_faktur')
            ->select(
                'p.no_faktur',
                'p.tanggal',
                'p.jatuh_tempo',
                'p.kode_pelanggan',
                'pl.nama_pelanggan',
                'pl.hari',
                's.nama_salesman',
                's.kode_cabang',
                'p.potongan',
                'p.potongan_istimewa',
                'p.penyesuaian',
                'p.ppn',
                DB::raw('COALESCE(dtl.bruto, 0) as bruto'),
                DB::raw('COALESCE(rtr.total_retur, 0) as total_retur'),
                DB::raw('COALESCE(byr.jml_bayar, 0) as jml_bayar'),
                'byr.last_payment'
            )
            ->where('p.status_batal', '0')
            ->whereBetween('p.tanggal', [$dari, $sampai])
            ->when($kodeCabang, fn ($q) => $q->where('s.kode_cabang', $kodeCabang))
            ->when($kodeSalesman, fn ($q) => $q->where('p.kode_salesman', $kodeSalesman))
            ->when($kodePelanggan, fn ($q) => $q->where('p.kode_pelanggan', $kodePelanggan))
            ->orderBy('p.tanggal')
            ->orderBy('p.no_faktur')
            ->get();
    }

    /**
     * @return \Illuminate\Support\Collection<int, object>
     */
    public function getPembelian(string $dari, string $sampai, ?string $kodeCabang = null, ?string $kodeSupplier = null): \Illuminate\Support\Collection
    {
        return DB::table('marketing_pembelian_detail as d')
            ->select(
                'b.tanggal',
                'b.no_bukti',
                'b.kode_supplier',
                'sup.nama_supplier',
                'b.kode_cabang',
                'b.jenis_transaksi',
                'b.status',
                'd.kode_produk',
                'pr.nama_produk',
                'pr.isi_pcs_dus',
                'd.harga_dus',
                'd.jumlah',
                'd.subtotal'
            )
            ->join('marketing_pembelian as b', 'd.no_bukti', '=', 'b.no_bukti')
            ->join('supplier_marketing as sup', 'b.kode_supplier', '=', 'sup.kode_supplier')
            ->join('produk as pr', 'd.kode_produk', '=', 'pr.kode_produk')
            ->whereBetween('b.tanggal', [$dari, $sampai])
            ->when($kodeCabang, fn ($q) => $q->where('b.kode_cabang', $kodeCabang))
            ->when($kodeSupplier, fn ($q) => $q->where('b.kode_supplier', $kodeSupplier))
            ->orderBy('b.tanggal')
            ->orderBy('b.no_bukti')
            ->get();
    }

    /**
     * @return \Illuminate\Support\Collection<int, object>
     */
    public function getKartuHutang(string $dari, string $sampai, ?string $kodeCabang = null, ?string $kodeSupplier = null): \Illuminate\Support\Collection
    {
        $detailSub = DB::table('marketing_pembelian_detail')
            ->select('no_bukti', DB::raw('SUM(subtotal) as total_dpp'))
            ->groupBy('no_bukti');

        $bayarSub = DB::table('marketing_pembelian_historibayar')
            ->select('no_bukti_pembelian', DB::raw('SUM(jumlah) as jml_bayar'))
            ->where('tanggal', '<=', $sampai)
            ->groupBy('no_bukti_pembelian');

        return DB::table('marketing_pembelian as b')
            ->join('supplier_marketing as sup', 'b.kode_supplier', '=', 'sup.kode_supplier')
            ->leftJoinSub($detailSub, 'dtl', 'b.no_bukti', '=', 'dtl.no_bukti')
            ->leftJoinSub($bayarSub, 'byr', 'b.no_bukti', '=', 'byr.no_bukti_pembelian')
            ->select(
                'b.no_bukti',
                'b.tanggal',
                'b.kode_cabang',
                'sup.nama_supplier',
                DB::raw('COALESCE(dtl.total_dpp, 0) as total_dpp'),
                DB::raw('COALESCE(byr.jml_bayar, 0) as jml_bayar')
            )
            ->whereBetween('b.tanggal', [$dari, $sampai])
            ->when($kodeCabang, fn ($q) => $q->where('b.kode_cabang', $kodeCabang))
            ->when($kodeSupplier, fn ($q) => $q->where('b.kode_supplier', $kodeSupplier))
            ->orderBy('b.tanggal')
            ->orderBy('b.no_bukti')
            ->get();
    }
}
