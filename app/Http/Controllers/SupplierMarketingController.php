<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSupplierMarketingRequest;
use App\Http\Requests\UpdateSupplierMarketingRequest;
use App\Models\SupplierMarketing;
use App\Services\SupplierMarketingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupplierMarketingController extends Controller
{
    public function __construct(
        protected SupplierMarketingService $supplierMarketingService
    ) {}

    public function index(Request $request): View
    {
        $supplier = $this->supplierMarketingService->getPaginatedList([
            'search' => $request->query('search'),
        ]);

        $stats = $this->supplierMarketingService->getStats();

        return view('datamaster.supplier.index', compact('supplier', 'stats'));
    }

    public function store(StoreSupplierMarketingRequest $request): RedirectResponse
    {
        $this->supplierMarketingService->createSupplier($request->validated());

        return redirect()
            ->route('supplier.index')
            ->with('success', 'Data supplier berhasil ditambahkan.');
    }

    public function update(UpdateSupplierMarketingRequest $request, SupplierMarketing $supplier): RedirectResponse
    {
        $this->supplierMarketingService->updateSupplier($supplier, $request->validated());

        return redirect()
            ->route('supplier.index')
            ->with('success', 'Data supplier berhasil diperbarui.');
    }

    public function destroy(SupplierMarketing $supplier): RedirectResponse
    {
        $this->supplierMarketingService->deleteSupplier($supplier);

        return redirect()
            ->route('supplier.index')
            ->with('success', 'Data supplier berhasil dihapus.');
    }
}
