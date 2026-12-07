<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSalesmanRequest;
use App\Http\Requests\UpdateSalesmanRequest;
use App\Models\Salesman;
use App\Services\SalesmanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SalesmanController extends Controller
{
    public function __construct(
        protected SalesmanService $salesmanService
    ) {}

    public function index(Request $request): View
    {
        $salesman = $this->salesmanService->getPaginatedList([
            'search' => $request->query('search'),
            'kode_cabang' => $this->scopedCabang($request->query('kode_cabang')),
            'kode_kategori_salesman' => $request->query('kode_kategori_salesman'),
            'status_aktif_salesman' => $request->query('status_aktif_salesman'),
        ]);

        $cabangs = $this->salesmanService->getAllCabang();
        $kategoris = $this->salesmanService->getAllKategori();
        $stats = $this->salesmanService->getStats();

        return view('datamaster.salesman.index', compact('salesman', 'cabangs', 'kategoris', 'stats'));
    }

    public function store(StoreSalesmanRequest $request): RedirectResponse
    {
        $this->salesmanService->createSalesman(
            $request->validated(),
            $request->file('marker')
        );

        return redirect()
            ->route('salesman.index')
            ->with('success', 'Data salesman baru berhasil ditambahkan.');
    }

    public function update(UpdateSalesmanRequest $request, Salesman $salesman): RedirectResponse
    {
        $this->salesmanService->updateSalesman(
            $salesman,
            $request->validated(),
            $request->file('marker')
        );

        return redirect()
            ->route('salesman.index')
            ->with('success', 'Data salesman berhasil diperbarui.');
    }

    public function destroy(Salesman $salesman): RedirectResponse
    {
        $this->salesmanService->deleteSalesman($salesman);

        return redirect()
            ->route('salesman.index')
            ->with('success', 'Data salesman berhasil dihapus.');
    }
}
