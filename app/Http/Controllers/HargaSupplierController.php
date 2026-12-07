<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreHargaSupplierRequest;
use App\Http\Requests\UpdateHargaSupplierRequest;
use App\Models\HargaSupplier;
use App\Services\HargaSupplierService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HargaSupplierController extends Controller
{
    public function __construct(
        protected HargaSupplierService $hargaSupplierService
    ) {}

    public function index(Request $request): View
    {
        $hargasupplier = $this->hargaSupplierService->getPaginatedList([
            'search' => $request->query('search'),
        ]);

        $produks = $this->hargaSupplierService->getAvailableProduk();
        $stats = $this->hargaSupplierService->getStats();

        return view('datamaster.hargasupplier.index', compact('hargasupplier', 'produks', 'stats'));
    }

    public function store(StoreHargaSupplierRequest $request): RedirectResponse
    {
        $this->hargaSupplierService->createHargaSupplier($request->validated());

        return redirect()
            ->route('hargasupplier.index')
            ->with('success', 'Harga supplier berhasil ditambahkan.');
    }

    public function update(UpdateHargaSupplierRequest $request, HargaSupplier $hargasupplier): RedirectResponse
    {
        $this->hargaSupplierService->updateHargaSupplier($hargasupplier, $request->validated());

        return redirect()
            ->route('hargasupplier.index')
            ->with('success', 'Harga supplier berhasil diperbarui.');
    }

    public function destroy(HargaSupplier $hargasupplier): RedirectResponse
    {
        $this->hargaSupplierService->deleteHargaSupplier($hargasupplier);

        return redirect()
            ->route('hargasupplier.index')
            ->with('success', 'Harga supplier berhasil dihapus.');
    }
}
