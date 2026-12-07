<?php

namespace App\Http\Controllers;

use App\Services\LaporanGudangCabangService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class LaporanGudangCabangController extends Controller
{
    public function __construct(
        protected LaporanGudangCabangService $service
    ) {}

    public function index(): View
    {
        $cabangs = $this->service->getAllCabang();
        $produks = $this->service->getActiveProduk();
        $salesmen = $this->service->getAllSalesman();
        $stats = $this->service->getStats();

        return view('gudangcabang.laporan.index', compact('cabangs', 'produks', 'salesmen', 'stats'));
    }

    public function cetakPersediaanGs(Request $request): View|Response
    {
        $request->validate([
            'kode_cabang' => ['required', 'string', 'exists:cabang,kode_cabang'],
            'kode_produk' => ['required', 'string', 'exists:produk,kode_produk'],
            'dari' => ['required', 'date'],
            'sampai' => ['required', 'date', 'after_or_equal:dari'],
        ]);

        $data = $this->service->getPersediaanKartu(
            $this->scopedCabang($request->input('kode_cabang')),
            $request->input('kode_produk'),
            $request->input('dari'),
            $request->input('sampai'),
            'G'
        );
        $data['title'] = 'Laporan Persediaan Good Stok (GS)';

        if ($request->has('exportButton')) {
            return $this->exportExcelView('gudangcabang.laporan.cetak-kartu', $data, 'laporan_persediaan_gs');
        }

        return view('gudangcabang.laporan.cetak-kartu', $data);
    }

    public function cetakPersediaanBs(Request $request): View|Response
    {
        $request->validate([
            'kode_cabang' => ['required', 'string', 'exists:cabang,kode_cabang'],
            'kode_produk' => ['required', 'string', 'exists:produk,kode_produk'],
            'dari' => ['required', 'date'],
            'sampai' => ['required', 'date', 'after_or_equal:dari'],
        ]);

        $data = $this->service->getPersediaanKartu(
            $this->scopedCabang($request->input('kode_cabang')),
            $request->input('kode_produk'),
            $request->input('dari'),
            $request->input('sampai'),
            'B'
        );
        $data['title'] = 'Laporan Persediaan Bad Stok (BS)';

        if ($request->has('exportButton')) {
            return $this->exportExcelView('gudangcabang.laporan.cetak-badstok', $data, 'laporan_persediaan_bs');
        }

        return view('gudangcabang.laporan.cetak-badstok', $data);
    }

    public function cetakRekapPersediaan(Request $request): View|Response
    {
        $request->validate([
            'kode_cabang' => ['required', 'string', 'exists:cabang,kode_cabang'],
            'dari' => ['required', 'date'],
            'sampai' => ['required', 'date', 'after_or_equal:dari'],
        ]);

        $data = $this->service->getRekapPersediaan(
            $this->scopedCabang($request->input('kode_cabang')),
            $request->input('dari'),
            $request->input('sampai')
        );
        $data['title'] = 'Rekap Persediaan Gudang Cabang';

        if ($request->has('exportButton')) {
            return $this->exportExcelView('gudangcabang.laporan.cetak-rekap', $data, 'rekap_persediaan_gudang_cabang');
        }

        return view('gudangcabang.laporan.cetak-rekap', $data);
    }

    public function cetakMutasiDpb(Request $request): View|Response
    {
        $request->validate([
            'kode_cabang' => ['required', 'string', 'exists:cabang,kode_cabang'],
            'kode_produk' => ['required', 'string', 'exists:produk,kode_produk'],
            'dari' => ['required', 'date'],
            'sampai' => ['required', 'date', 'after_or_equal:dari'],
        ]);

        $data = $this->service->getPersediaanKartu(
            $this->scopedCabang($request->input('kode_cabang')),
            $request->input('kode_produk'),
            $request->input('dari'),
            $request->input('sampai'),
            'G'
        );
        $data['title'] = 'Laporan Mutasi DPB';

        if ($request->has('exportButton')) {
            return $this->exportExcelView('gudangcabang.laporan.cetak-kartu', $data, 'laporan_mutasi_dpb');
        }

        return view('gudangcabang.laporan.cetak-kartu', $data);
    }

    public function cetakRekonsiliasiBj(Request $request): View|Response
    {
        $request->validate([
            'kode_cabang' => ['required', 'string', 'exists:cabang,kode_cabang'],
            'dari' => ['required', 'date'],
            'sampai' => ['required', 'date', 'after_or_equal:dari'],
            'jenis_rekonsiliasi' => ['required', 'in:1,2,3'],
        ]);

        $data = $this->service->getRekapPersediaan(
            $this->scopedCabang($request->input('kode_cabang')),
            $request->input('dari'),
            $request->input('sampai')
        );
        $jenisMap = ['1' => 'Penjualan', '2' => 'Retur', '3' => 'Promosi'];
        $data['title'] = 'Rekonsiliasi BJ - '.($jenisMap[$request->input('jenis_rekonsiliasi')] ?? '');

        if ($request->has('exportButton')) {
            return $this->exportExcelView('gudangcabang.laporan.cetak-rekap', $data, 'rekonsiliasi_bj');
        }

        return view('gudangcabang.laporan.cetak-rekap', $data);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function exportExcelView(string $view, array $data, string $filename): Response
    {
        $html = view($view, $data)->render();

        return response($html, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}.xls\"",
        ]);
    }
}
