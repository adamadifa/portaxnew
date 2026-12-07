<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreHargaRequest;
use App\Http\Requests\UpdateHargaRequest;
use App\Models\Harga;
use App\Services\HargaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HargaController extends Controller
{
    public function __construct(
        protected HargaService $hargaService
    ) {}

    public function index(Request $request): View
    {
        $harga = $this->hargaService->getPaginatedList([
            'search' => $request->query('search'),
            'kode_cabang' => $this->scopedCabang($request->query('kode_cabang')),
            'kode_kategori_salesman' => $request->query('kode_kategori_salesman'),
            'status_aktif_harga' => $request->query('status_aktif_harga'),
        ]);

        $produks = $this->hargaService->getActiveProduk();
        $cabangs = $this->hargaService->getAllCabang();
        $kategoris = $this->hargaService->getAllKategoriSalesman();
        $stats = $this->hargaService->getStats();

        return view('datamaster.harga.index', compact('harga', 'produks', 'cabangs', 'kategoris', 'stats'));
    }

    public function store(StoreHargaRequest $request): RedirectResponse
    {
        $this->hargaService->createHarga($request->validated());

        return redirect()
            ->route('harga.index')
            ->with('success', 'Data harga berhasil ditambahkan.');
    }

    public function update(UpdateHargaRequest $request, Harga $harga): RedirectResponse
    {
        $this->hargaService->updateHarga($harga, $request->validated());

        return redirect()
            ->route('harga.index')
            ->with('success', 'Data harga berhasil diperbarui.');
    }

    public function destroy(Harga $harga): RedirectResponse
    {
        $this->hargaService->deleteHarga($harga);

        return redirect()
            ->route('harga.index')
            ->with('success', 'Data harga berhasil dihapus.');
    }
}
