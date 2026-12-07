<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use App\Models\Coa;
use App\Models\DetailSaldoAwalBukuBesar;
use App\Models\JurnalUmum;
use App\Models\KasKecil;
use App\Models\Ledger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LaporanAccountingController extends Controller
{
    public function index(): View
    {
        $cabangs = Cabang::query()->orderBy('kode_cabang')->get();
        $coas = Coa::query()
            ->whereNotIn('kode_akun', ['0-0000', '1'])
            ->orderBy('kode_akun')
            ->get();

        return view('accounting.laporan.index', compact('cabangs', 'coas'));
    }

    public function cetakJurnalUmum(Request $request): View
    {
        $request->validate([
            'dari' => ['required', 'date'],
            'sampai' => ['required', 'date', 'after_or_equal:dari'],
        ]);

        $user = auth()->user();
        $query = JurnalUmum::query()
            ->join('coa', function ($join) {
                $join->on('accounting_jurnalumum.kode_akun_portax', '=', 'coa.kode_akun')
                    ->orOn('accounting_jurnalumum.kode_akun', '=', 'coa.kode_akun');
            })
            ->select(
                'accounting_jurnalumum.*',
                'coa.kode_akun as resolved_kode_akun',
                'coa.nama_akun'
            )
            ->whereBetween('accounting_jurnalumum.tanggal', [$request->dari, $request->sampai]);

        if ($user && method_exists($user, 'hasRole') && ($user->hasRole('general affair') || $user->hasRole('manager general affair'))) {
            $query->where('accounting_jurnalumum.kode_dept', 'GAF');
        }

        $jurnalumum = $query->orderBy('accounting_jurnalumum.tanggal')
            ->orderBy('accounting_jurnalumum.kode_ju')
            ->get();

        $dari = $request->dari;
        $sampai = $request->sampai;
        $isExcel = $request->boolean('export_excel');

        if ($isExcel) {
            header('Content-type: application/vnd-ms-excel');
            header("Content-Disposition: attachment; filename=Jurnal Umum {$dari}-{$sampai}.xls");
        }

        return view('accounting.laporan.jurnalumum_cetak', compact('jurnalumum', 'dari', 'sampai', 'isExcel'));
    }

    public function cetakBukuBesar(Request $request): View
    {
        $request->validate([
            'formatlaporan' => ['required', 'in:1,2,3'],
            'dari' => ['required', 'date'],
            'sampai' => ['required', 'date', 'after_or_equal:dari'],
        ]);

        $userBranch = auth()->user()->kode_cabang ?? '';
        $kodeCabang = ($userBranch !== 'PST' && ! empty($userBranch))
            ? $userBranch
            : $request->input('kode_cabang');

        if (! empty($kodeCabang)) {
            $cabang = Cabang::query()->where('kode_cabang', $kodeCabang)->first();
            $namaPt = $cabang && ! empty($cabang->nama_pt) ? $cabang->nama_pt : 'PT INTIRASA PANGANDARAN';
            $namaCabang = $cabang ? $cabang->nama_cabang : 'Semua Cabang';
        } else {
            $namaPt = 'PT INTIRASA PANGANDARAN';
            $namaCabang = 'Semua Cabang';
        }

        $dari = $request->dari;
        $sampai = $request->sampai;
        $bulan = date('m', strtotime($dari));
        $tahun = date('Y', strtotime($dari));
        $startDate = $tahun . '-' . $bulan . '-01';
        $kodeAkunDari = $request->input('kode_akun_dari');
        $kodeAkunSampai = $request->input('kode_akun_sampai');
        $isExcel = $request->boolean('export_excel');

        // 1. Saldo Awal Buku Besar
        $saldoawal = DetailSaldoAwalBukuBesar::query()
            ->join('bukubesar_saldoawal', 'bukubesar_saldoawal.kode_saldo_awal', '=', 'bukubesar_saldoawal_detail.kode_saldo_awal')
            ->join('coa', 'bukubesar_saldoawal_detail.kode_akun', '=', 'coa.kode_akun')
            ->select(
                'bukubesar_saldoawal_detail.kode_akun',
                'coa.jenis_akun',
                'coa.nama_akun',
                DB::raw("CONCAT('{$tahun}-{$bulan}-01') as tanggal"),
                'bukubesar_saldoawal_detail.kode_saldo_awal as no_bukti',
                DB::raw("'SALDO AWAL' AS sumber"),
                DB::raw("'Saldo Awal' as keterangan"),
                DB::raw('IF(coa.jenis_akun = "1", bukubesar_saldoawal_detail.jumlah, 0) as jml_kredit'),
                DB::raw('IF(coa.jenis_akun != "1" OR coa.jenis_akun IS NULL, bukubesar_saldoawal_detail.jumlah, 0) as jml_debet'),
                DB::raw('0 as urutan')
            )
            ->where('bukubesar_saldoawal.bulan', (int) $bulan)
            ->where('bukubesar_saldoawal.tahun', $tahun);

        if (! empty($kodeCabang)) {
            $saldoawal->where('bukubesar_saldoawal.kode_cabang', $kodeCabang);
        }
        if (! empty($kodeAkunDari) && ! empty($kodeAkunSampai)) {
            $saldoawal->whereBetween('bukubesar_saldoawal_detail.kode_akun', [$kodeAkunDari, $kodeAkunSampai]);
        }

        // 2. Ledger Bank (akun bank sendiri)
        $ledger = Ledger::query()
            ->join('bank', 'keuangan_ledger.kode_bank', '=', 'bank.kode_bank')
            ->join('coa', 'bank.kode_akun', '=', 'coa.kode_akun')
            ->leftJoin('coa as coa_p', 'coa.kode_akun_portax', '=', 'coa_p.kode_akun')
            ->select(
                DB::raw('COALESCE(coa_p.kode_akun, coa.kode_akun) as kode_akun'),
                DB::raw('COALESCE(coa_p.jenis_akun, coa.jenis_akun) as jenis_akun'),
                DB::raw('COALESCE(coa_p.nama_akun, coa.nama_akun) as nama_akun'),
                'keuangan_ledger.tanggal',
                'keuangan_ledger.no_bukti',
                DB::raw('CONCAT_WS(" - ", bank.nama_bank, bank.no_rekening) AS sumber'),
                'keuangan_ledger.keterangan',
                DB::raw('IF(keuangan_ledger.debet_kredit = "D", keuangan_ledger.jumlah, 0) as jml_kredit'),
                DB::raw('IF(keuangan_ledger.debet_kredit = "K", keuangan_ledger.jumlah, 0) as jml_debet'),
                DB::raw('IF(COALESCE(coa_p.jenis_akun, coa.jenis_akun) = "1" AND keuangan_ledger.debet_kredit = "D", 1, 2) as urutan')
            )
            ->whereBetween('keuangan_ledger.tanggal', [$startDate, $sampai]);

        if (! empty($kodeAkunDari) && ! empty($kodeAkunSampai)) {
            $ledger->whereBetween(DB::raw('COALESCE(coa.kode_akun_portax, coa.kode_akun)'), [$kodeAkunDari, $kodeAkunSampai]);
        }
        if (! empty($kodeCabang)) {
            $ledger->where('bank.kode_cabang', $kodeCabang);
        }

        // 3. Ledger Transaksi (akun lawan)
        $ledgerTransaksi = Ledger::query()
            ->join('coa', 'keuangan_ledger.kode_akun', '=', 'coa.kode_akun')
            ->leftJoin('coa as coa_p', 'coa.kode_akun_portax', '=', 'coa_p.kode_akun')
            ->join('bank', 'keuangan_ledger.kode_bank', '=', 'bank.kode_bank')
            ->select(
                DB::raw('COALESCE(coa_p.kode_akun, coa.kode_akun) as kode_akun'),
                DB::raw('COALESCE(coa_p.jenis_akun, coa.jenis_akun) as jenis_akun'),
                DB::raw('COALESCE(coa_p.nama_akun, coa.nama_akun) as nama_akun'),
                'keuangan_ledger.tanggal',
                'keuangan_ledger.no_bukti',
                DB::raw('CONCAT_WS(" - ", bank.nama_bank, bank.no_rekening) AS sumber'),
                'keuangan_ledger.keterangan',
                DB::raw('IF(keuangan_ledger.debet_kredit = "K", keuangan_ledger.jumlah, 0) as jml_kredit'),
                DB::raw('IF(keuangan_ledger.debet_kredit = "D", keuangan_ledger.jumlah, 0) as jml_debet'),
                DB::raw('IF(keuangan_ledger.debet_kredit = "D", 1, 2) as urutan')
            )
            ->whereBetween('keuangan_ledger.tanggal', [$startDate, $sampai]);

        if (! empty($kodeAkunDari) && ! empty($kodeAkunSampai)) {
            $ledgerTransaksi->whereBetween(DB::raw('COALESCE(coa.kode_akun_portax, coa.kode_akun)'), [$kodeAkunDari, $kodeAkunSampai]);
        }
        if (! empty($kodeCabang)) {
            $ledgerTransaksi->where(function ($q) use ($kodeCabang) {
                $q->where('bank.kode_cabang', $kodeCabang)
                    ->orWhere('keuangan_ledger.keterangan_peruntukan', $kodeCabang);
            });
        }

        // 4. Kas Kecil (akun kas kecil cabang)
        $coaKasKecil = Coa::query()
            ->leftJoin('coa as coa_p', 'coa.kode_akun_portax', '=', 'coa_p.kode_akun')
            ->where('coa.kode_transaksi', 'KKL')
            ->select(
                DB::raw('COALESCE(coa_p.kode_akun, coa.kode_akun) as kode_akun'),
                'coa.kode_akun as kode_akun_portal',
                DB::raw('COALESCE(coa_p.jenis_akun, coa.jenis_akun) as jenis_akun'),
                DB::raw('COALESCE(coa_p.nama_akun, coa.nama_akun) as nama_akun'),
                'coa.kode_cabang_coa'
            );

        $kaskecil = KasKecil::query()
            ->leftJoinSub($coaKasKecil, 'coa_kas_kecil', function ($join) {
                $join->on('keuangan_kaskecil.kode_cabang', '=', 'coa_kas_kecil.kode_cabang_coa');
            })
            ->select(
                'coa_kas_kecil.kode_akun',
                'coa_kas_kecil.jenis_akun',
                'coa_kas_kecil.nama_akun',
                'keuangan_kaskecil.tanggal',
                'keuangan_kaskecil.no_bukti',
                DB::raw("CONCAT('KAS KECIL ', keuangan_kaskecil.kode_cabang) AS sumber"),
                'keuangan_kaskecil.keterangan',
                DB::raw('IF(keuangan_kaskecil.debet_kredit = "D", keuangan_kaskecil.jumlah, 0) as jml_kredit'),
                DB::raw('IF(keuangan_kaskecil.debet_kredit = "K", keuangan_kaskecil.jumlah, 0) as jml_debet'),
                DB::raw('IF(keuangan_kaskecil.debet_kredit = "D", 2, 1) as urutan')
            )
            ->whereBetween('keuangan_kaskecil.tanggal', [$startDate, $sampai]);

        if (! empty($kodeCabang)) {
            $kaskecil->where('keuangan_kaskecil.kode_cabang', $kodeCabang);
        }
        if (! empty($kodeAkunDari) && ! empty($kodeAkunSampai)) {
            $kaskecil->whereBetween('coa_kas_kecil.kode_akun', [$kodeAkunDari, $kodeAkunSampai]);
        }

        // 5. Kas Kecil Transaksi
        $kaskecilTransaksi = KasKecil::query()
            ->join('coa', 'keuangan_kaskecil.kode_akun', '=', 'coa.kode_akun')
            ->leftJoin('coa as coa_p', 'coa.kode_akun_portax', '=', 'coa_p.kode_akun')
            ->select(
                DB::raw('COALESCE(coa_p.kode_akun, coa.kode_akun) as kode_akun'),
                DB::raw('COALESCE(coa_p.jenis_akun, coa.jenis_akun) as jenis_akun'),
                DB::raw('COALESCE(coa_p.nama_akun, coa.nama_akun) as nama_akun'),
                'keuangan_kaskecil.tanggal',
                'keuangan_kaskecil.no_bukti',
                DB::raw("CONCAT('KAS KECIL ', keuangan_kaskecil.kode_cabang) AS sumber"),
                'keuangan_kaskecil.keterangan',
                DB::raw('IF(keuangan_kaskecil.debet_kredit = "K", keuangan_kaskecil.jumlah, 0) as jml_kredit'),
                DB::raw('IF(keuangan_kaskecil.debet_kredit = "D", keuangan_kaskecil.jumlah, 0) as jml_debet'),
                DB::raw('IF(keuangan_kaskecil.debet_kredit = "D", 1, 2) as urutan')
            )
            ->whereBetween('keuangan_kaskecil.tanggal', [$startDate, $sampai]);

        if (! empty($kodeCabang)) {
            $kaskecilTransaksi->where('keuangan_kaskecil.kode_cabang', $kodeCabang);
        }
        if (! empty($kodeAkunDari) && ! empty($kodeAkunSampai)) {
            $kaskecilTransaksi->whereBetween(DB::raw('COALESCE(coa.kode_akun_portax, coa.kode_akun)'), [$kodeAkunDari, $kodeAkunSampai]);
        }

        // 6. Jurnal Umum
        $jurnalumum = JurnalUmum::query()
            ->join('coa', function ($join) {
                $join->on('accounting_jurnalumum.kode_akun_portax', '=', 'coa.kode_akun')
                    ->orOn('accounting_jurnalumum.kode_akun', '=', 'coa.kode_akun');
            })
            ->select(
                'coa.kode_akun as kode_akun',
                'coa.jenis_akun',
                'coa.nama_akun',
                'accounting_jurnalumum.tanggal',
                'accounting_jurnalumum.kode_ju as no_bukti',
                DB::raw("'JURNAL UMUM' AS sumber"),
                'accounting_jurnalumum.keterangan',
                DB::raw('IF(accounting_jurnalumum.debet_kredit = "K", accounting_jurnalumum.jumlah, 0) as jml_kredit'),
                DB::raw('IF(accounting_jurnalumum.debet_kredit = "D", accounting_jurnalumum.jumlah, 0) as jml_debet'),
                DB::raw('IF(accounting_jurnalumum.debet_kredit = "D", 2, 1) as urutan')
            )
            ->whereBetween('accounting_jurnalumum.tanggal', [$startDate, $sampai]);

        if (! empty($kodeCabang)) {
            $jurnalumum->where('accounting_jurnalumum.kode_cabang', $kodeCabang);
        }
        if (! empty($kodeAkunDari) && ! empty($kodeAkunSampai)) {
            $jurnalumum->whereBetween('coa.kode_akun', [$kodeAkunDari, $kodeAkunSampai]);
        }

        // 7. Penjualan Netto & PPN Keluaran
        $detailPenjualan = DB::table('marketing_penjualan_detail')
            ->join('marketing_penjualan', 'marketing_penjualan_detail.no_faktur', '=', 'marketing_penjualan.no_faktur')
            ->select('marketing_penjualan.no_faktur', DB::raw('SUM(marketing_penjualan_detail.subtotal) as jml_bruto_penjualan'))
            ->where('marketing_penjualan.status_batal', 0)
            ->whereBetween('marketing_penjualan.tanggal', [$startDate, $sampai])
            ->groupBy('marketing_penjualan.no_faktur');

        $penjualanNetto = DB::table('marketing_penjualan')
            ->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('coa', 'marketing_penjualan.kode_akun', '=', 'coa.kode_akun')
            ->leftJoin('coa as coa_p', 'coa.kode_akun_portax', '=', 'coa_p.kode_akun')
            ->leftJoinSub($detailPenjualan, 'detailpenjualan', function ($join) {
                $join->on('marketing_penjualan.no_faktur', '=', 'detailpenjualan.no_faktur');
            })
            ->select(
                DB::raw('COALESCE(coa_p.kode_akun, coa.kode_akun) as kode_akun'),
                DB::raw('COALESCE(coa_p.jenis_akun, coa.jenis_akun) as jenis_akun'),
                DB::raw('COALESCE(coa_p.nama_akun, coa.nama_akun) as nama_akun'),
                'marketing_penjualan.tanggal',
                'marketing_penjualan.no_faktur as no_bukti',
                DB::raw("'PENJUALAN' AS sumber"),
                DB::raw("CONCAT('Penjualan ', pelanggan.nama_pelanggan) as keterangan"),
                DB::raw('((IFNULL(jml_bruto_penjualan,0) - IFNULL(potongan,0) - IFNULL(potongan_istimewa,0) - IFNULL(penyesuaian,0)) * 100 / 111) as jml_kredit'),
                DB::raw('0 as jml_debet'),
                DB::raw('1 as urutan')
            )
            ->where('marketing_penjualan.status_batal', 0)
            ->whereBetween('marketing_penjualan.tanggal', [$startDate, $sampai]);

        if (! empty($kodeCabang)) {
            $penjualanNetto->where('salesman.kode_cabang', $kodeCabang);
        }
        if (! empty($kodeAkunDari) && ! empty($kodeAkunSampai)) {
            $penjualanNetto->whereBetween(DB::raw('COALESCE(coa.kode_akun_portax, coa.kode_akun)'), [$kodeAkunDari, $kodeAkunSampai]);
        }

        $ppnKeluaran = DB::table('marketing_penjualan')
            ->join('pelanggan', 'marketing_penjualan.kode_pelanggan', '=', 'pelanggan.kode_pelanggan')
            ->join('salesman', 'marketing_penjualan.kode_salesman', '=', 'salesman.kode_salesman')
            ->join('coa', 'marketing_penjualan.kode_akun_ppn', '=', 'coa.kode_akun')
            ->leftJoinSub($detailPenjualan, 'detailpenjualan', function ($join) {
                $join->on('marketing_penjualan.no_faktur', '=', 'detailpenjualan.no_faktur');
            })
            ->select(
                'marketing_penjualan.kode_akun_ppn as kode_akun',
                'coa.jenis_akun',
                'coa.nama_akun',
                'marketing_penjualan.tanggal',
                'marketing_penjualan.no_faktur as no_bukti',
                DB::raw("'PENJUALAN' AS sumber"),
                DB::raw("CONCAT('PPN Keluar ', pelanggan.nama_pelanggan) as keterangan"),
                DB::raw('(((IFNULL(jml_bruto_penjualan,0) - IFNULL(potongan,0) - IFNULL(potongan_istimewa,0) - IFNULL(penyesuaian,0)) * 100 / 111) * (11/12) * 0.12) as jml_kredit'),
                DB::raw('0 as jml_debet'),
                DB::raw('1 as urutan')
            )
            ->where('marketing_penjualan.status_batal', 0)
            ->whereBetween('marketing_penjualan.tanggal', [$startDate, $sampai]);

        if (! empty($kodeCabang)) {
            $ppnKeluaran->where('salesman.kode_cabang', $kodeCabang);
        }
        if (! empty($kodeAkunDari) && ! empty($kodeAkunSampai)) {
            $ppnKeluaran->whereBetween('marketing_penjualan.kode_akun_ppn', [$kodeAkunDari, $kodeAkunSampai]);
        }

        // 8. Pembelian Marketing Netto & PPN Masukan
        $detailPembelian = DB::table('marketing_pembelian_detail')
            ->join('marketing_pembelian', 'marketing_pembelian_detail.no_bukti', '=', 'marketing_pembelian.no_bukti')
            ->select(
                'marketing_pembelian.no_bukti',
                DB::raw('SUM(subtotal + (subtotal * (11/12) * 0.12)) as jml_bruto_pembelian'),
                DB::raw('SUM(subtotal) as subtotal_dpp')
            )
            ->whereBetween('marketing_pembelian.tanggal', [$startDate, $sampai])
            ->groupBy('marketing_pembelian.no_bukti');

        $pembelianNetto = DB::table('marketing_pembelian')
            ->join('supplier_marketing', 'marketing_pembelian.kode_supplier', '=', 'supplier_marketing.kode_supplier')
            ->join('coa', 'marketing_pembelian.kode_akun_portax', '=', 'coa.kode_akun')
            ->leftJoinSub($detailPembelian, 'detailpembelianmarketing', function ($join) {
                $join->on('marketing_pembelian.no_bukti', '=', 'detailpembelianmarketing.no_bukti');
            })
            ->select(
                'marketing_pembelian.kode_akun_portax as kode_akun',
                'coa.jenis_akun',
                'coa.nama_akun',
                'marketing_pembelian.tanggal',
                'marketing_pembelian.no_bukti as no_bukti',
                DB::raw("'PEMBELIAN' AS sumber"),
                DB::raw("CONCAT('Pembelian ', supplier_marketing.nama_supplier) as keterangan"),
                DB::raw('0 as jml_kredit'),
                DB::raw('(IFNULL(jml_bruto_pembelian,0) * 100 / 111) as jml_debet'),
                DB::raw('1 as urutan')
            )
            ->whereBetween('marketing_pembelian.tanggal', [$startDate, $sampai]);

        if (! empty($kodeCabang)) {
            $pembelianNetto->where('marketing_pembelian.kode_cabang', $kodeCabang);
        }
        if (! empty($kodeAkunDari) && ! empty($kodeAkunSampai)) {
            $pembelianNetto->whereBetween('marketing_pembelian.kode_akun_portax', [$kodeAkunDari, $kodeAkunSampai]);
        }

        $ppnMasukan = DB::table('marketing_pembelian')
            ->join('supplier_marketing', 'marketing_pembelian.kode_supplier', '=', 'supplier_marketing.kode_supplier')
            ->join('coa', 'marketing_pembelian.kode_akun_ppn', '=', 'coa.kode_akun')
            ->leftJoinSub($detailPembelian, 'detailpembelianmarketing', function ($join) {
                $join->on('marketing_pembelian.no_bukti', '=', 'detailpembelianmarketing.no_bukti');
            })
            ->select(
                'marketing_pembelian.kode_akun_ppn as kode_akun',
                'coa.jenis_akun',
                'coa.nama_akun',
                'marketing_pembelian.tanggal',
                'marketing_pembelian.no_bukti as no_bukti',
                DB::raw("'PEMBELIAN' AS sumber"),
                DB::raw("CONCAT('PPN Masukan ', supplier_marketing.nama_supplier) as keterangan"),
                DB::raw('0 as jml_kredit'),
                DB::raw('(IFNULL(subtotal_dpp,0) * (11/12) * 0.12) as jml_debet'),
                DB::raw('1 as urutan')
            )
            ->whereBetween('marketing_pembelian.tanggal', [$startDate, $sampai]);

        if (! empty($kodeCabang)) {
            $ppnMasukan->where('marketing_pembelian.kode_cabang', $kodeCabang);
        }
        if (! empty($kodeAkunDari) && ! empty($kodeAkunSampai)) {
            $ppnMasukan->whereBetween('marketing_pembelian.kode_akun_ppn', [$kodeAkunDari, $kodeAkunSampai]);
        }

        $unionData = $ledger
            ->unionAll($saldoawal)
            ->unionAll($penjualanNetto)
            ->unionAll($ppnKeluaran)
            ->unionAll($pembelianNetto)
            ->unionAll($ppnMasukan)
            ->unionAll($kaskecil)
            ->unionAll($kaskecilTransaksi)
            ->unionAll($ledgerTransaksi)
            ->unionAll($jurnalumum);

        $format = $request->input('formatlaporan');

        if ($format === '1') {
            $mutasiakunCollection = DB::query()->fromSub($unionData, 'mutasi')
                ->where('tanggal', '>=', $startDate)
                ->where('tanggal', '<', $dari)
                ->selectRaw('kode_akun, SUM(jml_debet) as total_debet, SUM(jml_kredit) as total_kredit')
                ->groupBy('kode_akun')
                ->get();

            $bukubesar = DB::query()->fromSub($unionData, 'bukubesar')
                ->whereBetween('tanggal', [$dari, $sampai])
                ->orderBy('kode_akun')
                ->orderBy('tanggal')
                ->orderBy('urutan')
                ->orderBy('no_bukti')
                ->get();

            if ($isExcel) {
                header('Content-type: application/vnd-ms-excel');
                header("Content-Disposition: attachment; filename=Buku Besar {$dari}-{$sampai}.xls");
            }

            return view('accounting.laporan.lk.bukubesar_cetak', [
                'nama_pt' => $namaPt,
                'nama_cabang' => $namaCabang,
                'dari' => $dari,
                'sampai' => $sampai,
                'mutasiakunCollection' => $mutasiakunCollection,
                'bukubesar' => $bukubesar,
            ]);
        }

        if ($format === '2') {
            $rekapakun = DB::query()->fromSub($unionData, 'rekap')
                ->selectRaw('kode_akun, SUM(jml_debet - jml_kredit) as saldo_akhir')
                ->groupBy('kode_akun')
                ->get();

            $saldoMap = [];
            foreach ($rekapakun as $r) {
                $saldoMap[$r->kode_akun] = (float) $r->saldo_akhir;
            }

            $netProfitLoss = 0.0;
            foreach ($saldoMap as $kode => $saldo) {
                if (in_array(substr((string) $kode, 0, 1), ['4', '5', '6', '7', '8', '9'], true)) {
                    $netProfitLoss -= $saldo;
                }
            }

            $saldo33001 = ($saldoMap['33001'] ?? 0) + $netProfitLoss;

            $neraca = Coa::query()
                ->whereRaw('LEFT(kode_akun, 1) IN (1,2,3)')
                ->orderBy('kode_akun')
                ->get()
                ->map(function ($item) use ($saldoMap, $saldo33001) {
                    $item->saldo_akhir = $item->kode_akun === '33001'
                        ? $saldo33001
                        : ($saldoMap[$item->kode_akun] ?? 0);

                    return $item;
                });

            if ($isExcel) {
                header('Content-type: application/vnd-ms-excel');
                header("Content-Disposition: attachment; filename=Neraca {$dari}-{$sampai}.xls");
            }

            return view('accounting.laporan.lk.neraca_cetak', [
                'nama_pt' => $namaPt,
                'nama_cabang' => $namaCabang,
                'dari' => $dari,
                'sampai' => $sampai,
                'neraca' => $neraca,
                'net_profit_loss' => $netProfitLoss,
                'isExcel' => $isExcel,
            ]);
        }

        // Format 3: Laba Rugi
        $rekapLabaRugi = DB::query()->fromSub($unionData, 'rekap')
            ->selectRaw('kode_akun, nama_akun, SUM(IF(jenis_akun = 1, jml_kredit - jml_debet, jml_debet - jml_kredit)) as saldo_akhir')
            ->whereRaw('LEFT(kode_akun, 1) IN (4,5,6,7,8,9)')
            ->groupBy('kode_akun', 'nama_akun');

        $labarugi = Coa::query()
            ->leftJoinSub($rekapLabaRugi, 'rekapakun', function ($join) {
                $join->on('coa.kode_akun', '=', 'rekapakun.kode_akun');
            })
            ->select('coa.kode_akun', 'coa.nama_akun', 'coa.level', 'coa.sub_akun', 'rekapakun.saldo_akhir')
            ->whereRaw('LEFT(coa.kode_akun, 1) IN (4,5,6,7,8,9)')
            ->whereNotIn('coa.kode_akun', ['0-0000', '1', '2'])
            ->orderBy('coa.kode_akun')
            ->get();

        if ($isExcel) {
            header('Content-type: application/vnd-ms-excel');
            header("Content-Disposition: attachment; filename=Laba Rugi {$dari}-{$sampai}.xls");
        }

        return view('accounting.laporan.lk.labarugi_cetak', [
            'nama_pt' => $namaPt,
            'nama_cabang' => $namaCabang,
            'dari' => $dari,
            'sampai' => $sampai,
            'labarugi' => $labarugi,
            'isExcel' => $isExcel,
        ]);
    }

    public function cetakBiaya(Request $request): View
    {
        $request->validate([
            'dari' => ['required', 'date'],
            'sampai' => ['required', 'date', 'after_or_equal:dari'],
            'formatlaporan' => ['required', 'in:1,2'],
        ]);

        $dari = $request->dari;
        $sampai = $request->sampai;
        $userBranch = auth()->user()->kode_cabang ?? '';
        $kodeCabang = ($userBranch !== 'PST' && ! empty($userBranch))
            ? $userBranch
            : $request->input('kode_cabang');

        $cabangLabel = 'Semua Cabang';
        if (! empty($kodeCabang)) {
            $cab = Cabang::query()->where('kode_cabang', $kodeCabang)->first();
            $cabangLabel = $cab ? $cab->nama_cabang : $kodeCabang;
        }

        $ledgerTransaksi = Ledger::query()
            ->join('coa', 'keuangan_ledger.kode_akun', '=', 'coa.kode_akun')
            ->leftJoin('coa as coa_p', 'coa.kode_akun_portax', '=', 'coa_p.kode_akun')
            ->join('bank', 'keuangan_ledger.kode_bank', '=', 'bank.kode_bank')
            ->select(
                DB::raw('COALESCE(coa_p.kode_akun, coa.kode_akun) as kode_akun'),
                'coa.kode_akun as kode_akun_portal',
                DB::raw('COALESCE(coa_p.jenis_akun, coa.jenis_akun) as jenis_akun'),
                DB::raw('COALESCE(coa_p.nama_akun, coa.nama_akun) as nama_akun'),
                'keuangan_ledger.tanggal',
                'keuangan_ledger.no_bukti',
                DB::raw('CONCAT_WS(" - ", bank.nama_bank, bank.no_rekening) AS sumber'),
                'keuangan_ledger.keterangan',
                DB::raw('IF(keuangan_ledger.debet_kredit = "K", keuangan_ledger.jumlah, 0) as jml_kredit'),
                DB::raw('IF(keuangan_ledger.debet_kredit = "D", keuangan_ledger.jumlah, 0) as jml_debet')
            )
            ->whereBetween('keuangan_ledger.tanggal', [$dari, $sampai]);

        if (! empty($kodeCabang)) {
            $ledgerTransaksi->where(function ($q) use ($kodeCabang) {
                $q->where('bank.kode_cabang', $kodeCabang)
                    ->orWhere('keuangan_ledger.keterangan_peruntukan', $kodeCabang);
            });
        }

        $kaskecilTransaksi = KasKecil::query()
            ->join('coa', 'keuangan_kaskecil.kode_akun', '=', 'coa.kode_akun')
            ->leftJoin('coa as coa_p', 'coa.kode_akun_portax', '=', 'coa_p.kode_akun')
            ->select(
                DB::raw('COALESCE(coa_p.kode_akun, coa.kode_akun) as kode_akun'),
                'coa.kode_akun as kode_akun_portal',
                DB::raw('COALESCE(coa_p.jenis_akun, coa.jenis_akun) as jenis_akun'),
                DB::raw('COALESCE(coa_p.nama_akun, coa.nama_akun) as nama_akun'),
                'keuangan_kaskecil.tanggal',
                'keuangan_kaskecil.no_bukti',
                DB::raw("CONCAT('KAS KECIL ', keuangan_kaskecil.kode_cabang) AS sumber"),
                'keuangan_kaskecil.keterangan',
                DB::raw('IF(keuangan_kaskecil.debet_kredit = "K", keuangan_kaskecil.jumlah, 0) as jml_kredit'),
                DB::raw('IF(keuangan_kaskecil.debet_kredit = "D", keuangan_kaskecil.jumlah, 0) as jml_debet')
            )
            ->whereBetween('keuangan_kaskecil.tanggal', [$dari, $sampai]);

        if (! empty($kodeCabang)) {
            $kaskecilTransaksi->where('keuangan_kaskecil.kode_cabang', $kodeCabang);
        }

        $jurnalumum = JurnalUmum::query()
            ->join('coa', function ($join) {
                $join->on('accounting_jurnalumum.kode_akun_portax', '=', 'coa.kode_akun')
                    ->orOn('accounting_jurnalumum.kode_akun', '=', 'coa.kode_akun');
            })
            ->select(
                'coa.kode_akun as kode_akun',
                'coa.kode_akun as kode_akun_portal',
                'coa.jenis_akun',
                'coa.nama_akun',
                'accounting_jurnalumum.tanggal',
                'accounting_jurnalumum.kode_ju as no_bukti',
                DB::raw("'JURNAL UMUM' AS sumber"),
                'accounting_jurnalumum.keterangan',
                DB::raw('IF(accounting_jurnalumum.debet_kredit = "K", accounting_jurnalumum.jumlah, 0) as jml_kredit'),
                DB::raw('IF(accounting_jurnalumum.debet_kredit = "D", accounting_jurnalumum.jumlah, 0) as jml_debet')
            )
            ->whereBetween('accounting_jurnalumum.tanggal', [$dari, $sampai]);

        if (! empty($kodeCabang)) {
            $jurnalumum->where('accounting_jurnalumum.kode_cabang', $kodeCabang);
        }

        $unionData = $ledgerTransaksi
            ->unionAll($kaskecilTransaksi)
            ->unionAll($jurnalumum);

        $biaya = DB::query()->fromSub($unionData, 'transaksi_biaya')
            ->where('kode_akun', 'like', '6%')
            ->orderBy('tanggal')
            ->orderBy('kode_akun')
            ->get();

        $isExcel = $request->boolean('export_excel');
        if ($isExcel) {
            header('Content-type: application/vnd-ms-excel');
            header("Content-Disposition: attachment; filename=Laporan Biaya {$cabangLabel} {$dari}-{$sampai}.xls");
        }

        if ($request->input('formatlaporan') === '2') {
            $biayaRekap = $biaya->groupBy('kode_akun')->map(function ($row) {
                return [
                    'kode_akun' => $row->first()->kode_akun,
                    'nama_akun' => $row->first()->nama_akun,
                    'total' => $row->sum('jml_debet'),
                ];
            });

            return view('accounting.laporan.cetak_biaya_rekap', [
                'dari' => $dari,
                'sampai' => $sampai,
                'cabang' => $cabangLabel,
                'biaya' => $biayaRekap,
                'isExcel' => $isExcel,
            ]);
        }

        return view('accounting.laporan.cetak_biaya', [
            'dari' => $dari,
            'sampai' => $sampai,
            'cabang' => $cabangLabel,
            'biaya' => $biaya,
            'isExcel' => $isExcel,
        ]);
    }
}
