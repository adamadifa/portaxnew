<?php

namespace App\Http\Controllers;

use App\Models\SaldoAwalKasBesar;
use App\Services\SaldoAwalKasBesarService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SaldoAwalKasBesarController extends Controller
{
    public function __construct(
        protected SaldoAwalKasBesarService $service
    ) {}

    public function index(Request $request): View
    {
        $saldoawal = $this->service->getPaginatedList([
            'kode_cabang' => $this->scopedCabang($request->query('kode_cabang')),
            'bulan' => $request->query('bulan'),
            'tahun' => $request->query('tahun'),
        ]);
        $cabangs = $this->service->getAllCabang();

        return view('keuangan.sakasbesar.index', compact('saldoawal', 'cabangs'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_saldo_awal' => ['nullable', 'string', 'max:9', 'unique:keuangan_kasbesar_saldoawal,kode_saldo_awal'],
            'tanggal' => ['required', 'date'],
            'bulan' => ['required', 'integer', 'between:1,12'],
            'tahun' => ['required', 'digits:4'],
            'kode_cabang' => ['required', 'string', 'exists:cabang,kode_cabang'],
            'jumlah_saldo' => ['required', 'integer', 'min:0'],
        ]);

        $this->service->create($validated);

        return redirect()
            ->route('sakasbesar.index')
            ->with('success', 'Saldo awal kas besar berhasil ditambahkan.');
    }

    public function update(Request $request, SaldoAwalKasBesar $sakasbesar): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'bulan' => ['required', 'integer', 'between:1,12'],
            'tahun' => ['required', 'digits:4'],
            'kode_cabang' => ['required', 'string', 'exists:cabang,kode_cabang'],
            'jumlah_saldo' => ['required', 'integer', 'min:0'],
        ]);

        $this->service->update($sakasbesar, $validated);

        return redirect()
            ->route('sakasbesar.index')
            ->with('success', 'Saldo awal kas besar berhasil diperbarui.');
    }

    public function destroy(SaldoAwalKasBesar $sakasbesar): RedirectResponse
    {
        $this->service->delete($sakasbesar);

        return redirect()
            ->route('sakasbesar.index')
            ->with('success', 'Saldo awal kas besar berhasil dihapus.');
    }
}
