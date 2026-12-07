<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\Cabang;
use App\Models\Coa;
use App\Services\LaporanKeuanganService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class LaporanKeuanganController extends Controller
{
    public function __construct(
        protected LaporanKeuanganService $service
    ) {}

    public function index(): View
    {
        $cabangs = $this->service->getAllCabang();
        $banks = $this->service->getAllBank();
        $coas = $this->service->getAllCoa();

        return view('keuangan.laporan.index', compact('cabangs', 'banks', 'coas'));
    }

    public function cetakKasKecil(Request $request): View|Response
    {
        $data = $this->validatedRange($request);
        $cabang = $this->findCabang($this->scopedCabang($request->input('kode_cabang')));
        $coa = $request->filled('kode_akun') ? Coa::where('kode_akun', $request->input('kode_akun'))->first() : null;
        $formatlaporan = $request->input('formatlaporan', '1');
        $kaskecil = $this->service->getKasKecil(
            $data['dari'],
            $data['sampai'],
            $this->scopedCabang($request->input('kode_cabang')),
            $request->input('kode_akun'),
            $request->input('kode_akun_dari'),
            $request->input('kode_akun_sampai')
        );

        return $this->renderReport('keuangan.laporan.kaskecil_cetak', 'laporan_kaskecil', $request, compact('kaskecil', 'cabang', 'coa', 'formatlaporan') + $data);
    }

    public function cetakLedger(Request $request): View|Response
    {
        $data = $this->validatedRange($request);
        $bank = $request->filled('kode_bank') ? Bank::where('kode_bank', $request->input('kode_bank'))->first() : null;
        $coa = $request->filled('kode_akun') ? Coa::where('kode_akun', $request->input('kode_akun'))->first() : null;
        $formatlaporan = $request->input('formatlaporan', '1');

        if ($formatlaporan === '2') {
            $rekap = $this->service->getRekapLedger($data['dari'], $data['sampai'], $request->input('kode_bank'));

            return $this->renderReport('keuangan.laporan.rekapledger_cetak', 'laporan_rekap_ledger', $request, compact('rekap', 'bank') + $data);
        }

        $ledger = $this->service->getLedger(
            $data['dari'],
            $data['sampai'],
            $request->input('kode_bank'),
            $request->input('kode_akun'),
            $request->input('kode_akun_dari'),
            $request->input('kode_akun_sampai')
        );

        return $this->renderReport('keuangan.laporan.ledger_cetak', 'laporan_mutasibank', $request, compact('ledger', 'bank', 'coa', 'formatlaporan') + $data);
    }

    public function cetakRekapLedger(Request $request): View|Response
    {
        $data = $this->validatedRange($request);
        $bank = $request->filled('kode_bank') ? Bank::where('kode_bank', $request->input('kode_bank'))->first() : null;
        $rekap = $this->service->getRekapLedger($data['dari'], $data['sampai'], $request->input('kode_bank'));

        return $this->renderReport('keuangan.laporan.rekapledger_cetak', 'laporan_rekap_ledger', $request, compact('rekap', 'bank') + $data);
    }

    public function cetakSaldoKasBesar(Request $request): View|Response
    {
        $data = $this->resolveRangeOrMonth($request);
        $cabang = $this->findCabang($this->scopedCabang($request->input('kode_cabang')));
        $res = $this->service->getSaldoKasBesar($data['dari'], $data['sampai'], $this->scopedCabang($request->input('kode_cabang')));

        return $this->renderReport('keuangan.laporan.saldokasbesar_cetak', 'laporan_saldo_kasbesar', $request, $res + compact('cabang') + $data);
    }

    public function cetakRekapBg(Request $request): View|Response
    {
        $data = $this->resolveRangeOrMonth($request);
        $cabang = $this->findCabang($this->scopedCabang($request->input('kode_cabang')));
        $rekapbg = $this->service->getRekapBg($data['dari'], $data['sampai'], $this->scopedCabang($request->input('kode_cabang')));

        return $this->renderReport('keuangan.laporan.rekapbg_cetak', 'laporan_rekap_bg', $request, compact('rekapbg', 'cabang') + $data);
    }

    /**
     * @return array{dari: string, sampai: string}
     */
    protected function resolveRangeOrMonth(Request $request): array
    {
        if ($request->filled('bulan') && $request->filled('tahun')) {
            $bulan = (int) $request->input('bulan');
            $tahun = (int) $request->input('tahun');
            $dari = sprintf('%04d-%02d-01', $tahun, $bulan);
            $sampai = date('Y-m-t', strtotime($dari));

            return ['dari' => $dari, 'sampai' => $sampai];
        }

        return $this->validatedRange($request);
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
