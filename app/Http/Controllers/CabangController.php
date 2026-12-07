<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCabangRequest;
use App\Http\Requests\UpdateCabangRequest;
use App\Models\Cabang;
use App\Services\CabangService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CabangController extends Controller
{
    public function __construct(
        protected CabangService $cabangService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $cabang = $this->cabangService->getPaginatedList([
            'search' => $request->query('search'),
            'regional' => $request->query('regional'),
        ]);

        $regionals = $this->cabangService->getAllRegional();
        $stats = $this->cabangService->getStats();

        return view('datamaster.cabang.index', compact('cabang', 'regionals', 'stats'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCabangRequest $request): RedirectResponse
    {
        $this->cabangService->createCabang($request->validated());

        return redirect()
            ->route('cabang.index')
            ->with('success', 'Cabang baru berhasil ditambahkan.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCabangRequest $request, Cabang $cabang): RedirectResponse
    {
        $this->cabangService->updateCabang($cabang, $request->validated());

        return redirect()
            ->route('cabang.index')
            ->with('success', 'Data cabang berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cabang $cabang): RedirectResponse
    {
        $this->cabangService->deleteCabang($cabang);

        return redirect()
            ->route('cabang.index')
            ->with('success', 'Data cabang berhasil dihapus.');
    }
}
