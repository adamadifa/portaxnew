<?php

namespace App\Http\Controllers;

use App\Models\CoaPortax;
use App\Services\CoaPortaxService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CoaPortaxController extends Controller
{
    public function __construct(
        protected CoaPortaxService $service
    ) {}

    public function index(Request $request): View
    {
        $coas = $this->service->getPaginatedList([
            'search' => $request->query('search'),
            'level' => $request->query('level'),
        ]);
        $parentCoas = $this->service->getAllCoaPortax();

        return view('accounting.coa_portax.index', compact('coas', 'parentCoas'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_akun' => ['required', 'string', 'max:6', 'unique:coa_portax,kode_akun'],
            'nama_akun' => ['required', 'string', 'max:255'],
            'sub_akun' => ['nullable', 'string', 'max:6'],
            'level' => ['nullable', 'integer', 'between:0,5'],
            'jenis_akun' => ['nullable', 'string', 'max:1'],
            'kode_kategori' => ['nullable', 'string', 'max:3'],
        ]);

        $this->service->create($validated);

        return redirect()
            ->route('coaportax.index')
            ->with('success', 'Data COA Portax berhasil ditambahkan.');
    }

    public function update(Request $request, CoaPortax $coaPortax): RedirectResponse
    {
        $validated = $request->validate([
            'nama_akun' => ['required', 'string', 'max:255'],
            'sub_akun' => ['nullable', 'string', 'max:6'],
            'level' => ['nullable', 'integer', 'between:0,5'],
            'jenis_akun' => ['nullable', 'string', 'max:1'],
            'kode_kategori' => ['nullable', 'string', 'max:3'],
        ]);

        $this->service->update($coaPortax, $validated);

        return redirect()
            ->route('coaportax.index')
            ->with('success', 'Data COA Portax berhasil diperbarui.');
    }

    public function destroy(CoaPortax $coaPortax): RedirectResponse
    {
        $this->service->delete($coaPortax);

        return redirect()
            ->route('coaportax.index')
            ->with('success', 'Data COA Portax berhasil dihapus.');
    }
}
