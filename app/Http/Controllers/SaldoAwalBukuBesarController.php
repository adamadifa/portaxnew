<?php

namespace App\Http\Controllers;

use App\Models\SaldoAwalBukuBesar;
use App\Services\SaldoAwalBukuBesarService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SaldoAwalBukuBesarController extends Controller
{
    public function __construct(
        protected SaldoAwalBukuBesarService $service
    ) {}

    public function index(Request $request): View
    {
        $saldoawal = $this->service->getPaginatedList([
            'kode_cabang' => $this->scopedCabang($request->query('kode_cabang')),
            'bulan' => $request->query('bulan'),
            'tahun' => $request->query('tahun'),
        ]);
        $cabangs = $this->service->getAllCabang();

        return view('accounting.saldoawalbukubesar.index', compact('saldoawal', 'cabangs'));
    }

    public function create(): View
    {
        $cabangs = $this->service->getAllCabang();
        $coas = $this->service->getAllCoa();

        return view('accounting.saldoawalbukubesar.create', compact('cabangs', 'coas'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_saldo_awal' => ['nullable', 'string', 'max:20', 'unique:bukubesar_saldoawal,kode_saldo_awal'],
            'tanggal' => ['required', 'date'],
            'bulan' => ['required', 'integer', 'between:1,12'],
            'tahun' => ['required', 'digits:4'],
            'kode_cabang' => ['nullable', 'string', 'exists:cabang,kode_cabang'],
            'items' => ['required', 'array', 'min:1'],
        ]);

        $this->service->create($validated, $request->input('items', []));

        return redirect()
            ->route('saldoawalbukubesar.index')
            ->with('success', 'Saldo awal buku besar berhasil ditambahkan.');
    }

    public function show(SaldoAwalBukuBesar $saldoawalbukubesar): View
    {
        $saldoawalbukubesar = $this->service->getDetail($saldoawalbukubesar);

        return view('accounting.saldoawalbukubesar.show', compact('saldoawalbukubesar'));
    }

    public function edit(SaldoAwalBukuBesar $saldoawalbukubesar): View
    {
        $saldoawalbukubesar = $this->service->getDetail($saldoawalbukubesar);
        $cabangs = $this->service->getAllCabang();
        $coas = $this->service->getAllCoa();

        return view('accounting.saldoawalbukubesar.edit', compact('saldoawalbukubesar', 'cabangs', 'coas'));
    }

    public function update(Request $request, SaldoAwalBukuBesar $saldoawalbukubesar): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'bulan' => ['required', 'integer', 'between:1,12'],
            'tahun' => ['required', 'digits:4'],
            'kode_cabang' => ['nullable', 'string', 'exists:cabang,kode_cabang'],
            'items' => ['required', 'array', 'min:1'],
        ]);

        $this->service->update($saldoawalbukubesar, $validated, $request->input('items', []));

        return redirect()
            ->route('saldoawalbukubesar.index')
            ->with('success', 'Saldo awal buku besar berhasil diperbarui.');
    }

    public function destroy(SaldoAwalBukuBesar $saldoawalbukubesar): RedirectResponse
    {
        $this->service->delete($saldoawalbukubesar);

        return redirect()
            ->route('saldoawalbukubesar.index')
            ->with('success', 'Saldo awal buku besar berhasil dihapus.');
    }
}
