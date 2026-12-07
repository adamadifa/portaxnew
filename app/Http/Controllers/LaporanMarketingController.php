<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use App\Models\Salesman;
use App\Models\SupplierMarketing;
use App\Services\LaporanMarketingService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class LaporanMarketingController extends Controller
{
    public function __construct(
        protected LaporanMarketingService $service
    ) {}

    public function index(): View
    {
        $cabangs = $this->service->getAllCabang();
        $salesmen = $this->service->getActiveSalesman();
        $pelanggans = $this->service->getSamplePelanggan();
        $suppliers = $this->service->getAllSupplier();

        return view('marketing.laporan.index', compact('cabangs', 'salesmen', 'pelanggans', 'suppliers'));
    }

    public function cetakPenjualan(Request $request): View|Response
    {
        $data = $this->validatedRange($request);
        $cabang = $this->findCabang($this->scopedCabang($request->input('kode_cabang')));
        $salesman = $this->findSalesman($request->input('kode_salesman'));
        $formatlaporan = $request->input('formatlaporan', '1');
        $statusPenjualan = $request->input('status_penjualan', '2');

        $penjualan = $this->service->getPenjualan(
            $data['dari'],
            $data['sampai'],
            $this->scopedCabang($request->input('kode_cabang')),
            $request->input('kode_salesman'),
            $request->input('kode_pelanggan'),
            $request->input('jenis_transaksi'),
            $statusPenjualan
        );

        return $this->renderReport('marketing.laporan.penjualan_cetak', 'laporan_penjualan', $request, compact('penjualan', 'cabang', 'salesman', 'formatlaporan', 'statusPenjualan') + $data);
    }

    public function cetakRekapPenjualan(Request $request): View|Response
    {
        $data = $this->validatedRange($request);
        $cabang = $this->findCabang($this->scopedCabang($request->input('kode_cabang')));
        $salesman = $this->findSalesman($request->input('kode_salesman'));
        $rekap = $this->service->getRekapPenjualan(
            $data['dari'],
            $data['sampai'],
            $this->scopedCabang($request->input('kode_cabang')),
            $request->input('kode_salesman')
        );

        return $this->renderReport('marketing.laporan.rekappenjualan_cetak', 'laporan_rekap_penjualan', $request, compact('rekap', 'cabang', 'salesman') + $data);
    }

    public function cetakKasBesar(Request $request): View|Response
    {
        $data = $this->validatedRange($request);
        $cabang = $this->findCabang($this->scopedCabang($request->input('kode_cabang')));
        $salesman = $this->findSalesman($request->input('kode_salesman'));
        $kasbesar = $this->service->getKasBesar(
            $data['dari'],
            $data['sampai'],
            $this->scopedCabang($request->input('kode_cabang')),
            $request->input('kode_salesman')
        );

        return $this->renderReport('marketing.laporan.kasbesar_cetak', 'laporan_kas_besar', $request, compact('kasbesar', 'cabang', 'salesman') + $data);
    }

    public function cetakRetur(Request $request): View|Response
    {
        $data = $this->validatedRange($request);
        $cabang = $this->findCabang($this->scopedCabang($request->input('kode_cabang')));
        $salesman = $this->findSalesman($request->input('kode_salesman'));
        $retur = $this->service->getRetur(
            $data['dari'],
            $data['sampai'],
            $this->scopedCabang($request->input('kode_cabang')),
            $request->input('kode_salesman'),
            $request->input('jenis_retur')
        );

        return $this->renderReport('marketing.laporan.retur_cetak', 'laporan_retur', $request, compact('retur', 'cabang', 'salesman') + $data);
    }

    public function cetakTunaiKredit(Request $request): View|Response
    {
        $data = $this->validatedRange($request);
        $cabang = $this->findCabang($this->scopedCabang($request->input('kode_cabang')));
        $salesman = $this->findSalesman($request->input('kode_salesman'));
        $tk = $this->service->getTunaiKredit(
            $data['dari'],
            $data['sampai'],
            $this->scopedCabang($request->input('kode_cabang')),
            $request->input('kode_salesman')
        );

        return $this->renderReport('marketing.laporan.tunaikredit_cetak', 'laporan_tunai_kredit', $request, $tk + compact('cabang', 'salesman') + $data);
    }

    public function cetakKartuPiutang(Request $request): View|Response
    {
        $data = $this->validatedRange($request);
        $cabang = $this->findCabang($this->scopedCabang($request->input('kode_cabang')));
        $salesman = $this->findSalesman($request->input('kode_salesman'));
        $kartupiutang = $this->service->getKartuPiutang(
            $data['dari'],
            $data['sampai'],
            $this->scopedCabang($request->input('kode_cabang')),
            $request->input('kode_salesman'),
            $request->input('kode_pelanggan')
        );

        return $this->renderReport('marketing.laporan.kartupiutang_cetak', 'laporan_kartu_piutang', $request, compact('kartupiutang', 'cabang', 'salesman') + $data);
    }

    public function cetakPembelian(Request $request): View|Response
    {
        $data = $this->validatedRange($request);
        $cabang = $this->findCabang($this->scopedCabang($request->input('kode_cabang')));
        $supplier = $request->filled('kode_supplier')
            ? SupplierMarketing::where('kode_supplier', $request->input('kode_supplier'))->first()
            : null;
        $pembelian = $this->service->getPembelian(
            $data['dari'],
            $data['sampai'],
            $this->scopedCabang($request->input('kode_cabang')),
            $request->input('kode_supplier')
        );

        return $this->renderReport('marketing.laporan.pembelian_cetak', 'laporan_pembelian', $request, compact('pembelian', 'cabang', 'supplier') + $data);
    }

    public function cetakKartuHutang(Request $request): View|Response
    {
        $data = $this->validatedRange($request);
        $cabang = $this->findCabang($this->scopedCabang($request->input('kode_cabang')));
        $supplier = $request->filled('kode_supplier')
            ? SupplierMarketing::where('kode_supplier', $request->input('kode_supplier'))->first()
            : null;
        $kartuhutang = $this->service->getKartuHutang(
            $data['dari'],
            $data['sampai'],
            $this->scopedCabang($request->input('kode_cabang')),
            $request->input('kode_supplier')
        );

        return $this->renderReport('marketing.laporan.kartuhutang_cetak', 'laporan_kartu_hutang', $request, compact('kartuhutang', 'cabang', 'supplier') + $data);
    }

    /**
     * @return array{dari: string, sampai: string}
     */
    protected function validatedRange(Request $request): array
    {
        return $request->validate([
            'dari' => ['required', 'date'],
            'sampai' => ['required', 'date', 'after_or_equal:dari'],
        ]);
    }

    protected function findCabang(?string $kodeCabang): ?Cabang
    {
        return $kodeCabang ? Cabang::where('kode_cabang', $kodeCabang)->first() : null;
    }

    protected function findSalesman(?string $kodeSalesman): ?Salesman
    {
        return $kodeSalesman ? Salesman::where('kode_salesman', $kodeSalesman)->first() : null;
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    protected function renderReport(string $view, string $filenamePrefix, Request $request, array $payload): View|Response
    {
        if ($request->boolean('export_excel')) {
            $html = view($view, $payload)->render();

            return response($html, 200, [
                'Content-Type' => 'application/vnd.ms-excel; charset=utf-8',
                'Content-Disposition' => 'attachment; filename="'.$filenamePrefix.'_'.$payload['dari'].'_'.$payload['sampai'].'.xls"',
            ]);
        }

        return view($view, $payload);
    }
}
