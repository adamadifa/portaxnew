<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePelangganRequest;
use App\Http\Requests\UpdatePelangganRequest;
use App\Models\Pelanggan;
use App\Services\PelangganService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PelangganController extends Controller
{
    public function __construct(
        protected PelangganService $pelangganService
    ) {}

    public function index(Request $request): View
    {
        $pelanggan = $this->pelangganService->getPaginatedList([
            'search' => $request->query('search'),
            'kode_cabang' => $this->scopedCabang($request->query('kode_cabang')),
            'kode_salesman' => $request->query('kode_salesman'),
            'status_aktif_pelanggan' => $request->query('status_aktif_pelanggan'),
        ]);

        $cabangs = $this->pelangganService->getAllCabang();
        $salesmen = $this->pelangganService->getAllSalesman();
        $wilayahs = $this->pelangganService->getAllWilayah();
        $stats = $this->pelangganService->getStats();

        return view('datamaster.pelanggan.index', compact('pelanggan', 'cabangs', 'salesmen', 'wilayahs', 'stats'));
    }

    public function store(StorePelangganRequest $request): RedirectResponse
    {
        $this->pelangganService->createPelanggan($request->validated());

        return redirect()
            ->route('pelanggan.index')
            ->with('success', 'Data pelanggan baru berhasil ditambahkan.');
    }

    public function update(UpdatePelangganRequest $request, Pelanggan $pelanggan): RedirectResponse
    {
        $this->pelangganService->updatePelanggan($pelanggan, $request->validated());

        return redirect()
            ->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan): RedirectResponse
    {
        $this->pelangganService->deletePelanggan($pelanggan);

        return redirect()
            ->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil dihapus.');
    }
}
