<?php

namespace App\Http\Controllers;

use App\Models\Retur;
use App\Services\ReturService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReturController extends Controller
{
    public function __construct(
        protected ReturService $service
    ) {}

    public function index(Request $request): View
    {
        $retur = $this->service->getPaginatedList([
            'search' => $request->query('search'),
            'kode_cabang' => $this->scopedCabang($request->query('kode_cabang')),
            'jenis_retur' => $request->query('jenis_retur'),
            'dari' => $request->query('dari'),
            'sampai' => $request->query('sampai'),
        ]);

        $cabangs = $this->service->getAllCabang();

        return view('marketing.retur.index', compact('retur', 'cabangs'));
    }

    public function create(): View
    {
        $fakturs = $this->service->getFakturOptions();
        $hargas = $this->service->getActiveHarga();

        return view('marketing.retur.create', compact('fakturs', 'hargas'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'no_retur' => ['nullable', 'string', 'max:13', 'unique:marketing_retur,no_retur'],
            'tanggal' => ['required', 'date'],
            'no_faktur' => ['required', 'string', 'exists:marketing_penjualan,no_faktur'],
            'no_ref' => ['nullable', 'string', 'max:13'],
            'jenis_retur' => ['required', 'in:GB,PF'],
            'items' => ['required', 'array', 'min:1'],
        ]);

        $this->service->createRetur($validated, $request->input('items', []));

        return redirect()
            ->route('retur.index')
            ->with('success', 'Data retur penjualan berhasil ditambahkan.');
    }

    public function show(Retur $retur): View
    {
        $retur = $this->service->getReturDetail($retur);

        return view('marketing.retur.show', compact('retur'));
    }

    public function destroy(Retur $retur): RedirectResponse
    {
        $this->service->deleteRetur($retur);

        return redirect()
            ->route('retur.index')
            ->with('success', 'Data retur penjualan berhasil dihapus.');
    }
}
