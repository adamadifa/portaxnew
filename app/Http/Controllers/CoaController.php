<?php

namespace App\Http\Controllers;

use App\Models\Coa;
use App\Services\CoaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CoaController extends Controller
{
    public function __construct(
        protected CoaService $service
    ) {}

    public function index(Request $request): View
    {
        $coas = $this->service->getPaginatedList([
            'search' => $request->query('search'),
            'level' => $request->query('level'),
        ]);
        $parentCoas = $this->service->getAllCoa();

        return view('accounting.coa.index', compact('coas', 'parentCoas'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_akun' => ['required', 'string', 'max:6', 'unique:coa,kode_akun'],
            'nama_akun' => ['required', 'string', 'max:255'],
            'sub_akun' => ['nullable', 'string', 'max:6'],
            'level' => ['nullable', 'integer', 'between:0,5'],
            'jenis_akun' => ['nullable', 'string', 'max:1'],
            'kode_kategori' => ['nullable', 'string', 'max:3'],
        ]);

        $this->service->create($validated);

        return redirect()
            ->route('coa.index')
            ->with('success', 'Data COA berhasil ditambahkan.');
    }

    public function update(Request $request, Coa $coa): RedirectResponse
    {
        $validated = $request->validate([
            'nama_akun' => ['required', 'string', 'max:255'],
            'sub_akun' => ['nullable', 'string', 'max:6'],
            'level' => ['nullable', 'integer', 'between:0,5'],
            'jenis_akun' => ['nullable', 'string', 'max:1'],
            'kode_kategori' => ['nullable', 'string', 'max:3'],
        ]);

        $this->service->update($coa, $validated);

        return redirect()
            ->route('coa.index')
            ->with('success', 'Data COA berhasil diperbarui.');
    }

    public function destroy(Coa $coa): RedirectResponse
    {
        $this->service->delete($coa);

        return redirect()
            ->route('coa.index')
            ->with('success', 'Data COA berhasil dihapus.');
    }
}
