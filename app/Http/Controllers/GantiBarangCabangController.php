<?php

namespace App\Http\Controllers;

use App\Models\MutasiGudangCabang;
use App\Services\MutasiGudangCabangService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GantiBarangCabangController extends Controller
{
    public function __construct(
        protected MutasiGudangCabangService $service
    ) {}

    public function index(Request $request): View
    {
        $gantibarang = $this->service->getPaginatedList(['GB'], [
            'search' => $request->query('search'),
            'kode_cabang' => $this->scopedCabang($request->query('kode_cabang')),
            'dari' => $request->query('dari'),
            'sampai' => $request->query('sampai'),
        ]);

        $cabangs = $this->service->getAllCabang();
        $produks = $this->service->getActiveProduk();
        $stats = $this->service->getStats(['GB']);

        return view('gudangcabang.gantibarang.index', compact('gantibarang', 'cabangs', 'produks', 'stats'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'kode_cabang' => ['required', 'string', 'exists:cabang,kode_cabang'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
        ], [
            'tanggal.required' => 'Tanggal ganti barang wajib diisi.',
            'kode_cabang.required' => 'Silahkan pilih cabang.',
        ]);

        $validated['jenis_mutasi'] = 'GB';
        $validated['kondisi'] = 'G';
        $validated['in_out_good'] = 'O';
        $validated['in_out_bad'] = null;

        $this->service->createMutasi($validated, $request->input('items', []));

        return redirect()
            ->route('gantibarangcbg.index')
            ->with('success', 'Data ganti barang cabang berhasil ditambahkan.');
    }

    public function update(Request $request, MutasiGudangCabang $gantibarangcbg): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'kode_cabang' => ['required', 'string', 'exists:cabang,kode_cabang'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
        ], [
            'tanggal.required' => 'Tanggal ganti barang wajib diisi.',
            'kode_cabang.required' => 'Silahkan pilih cabang.',
        ]);

        $validated['jenis_mutasi'] = 'GB';

        $this->service->updateMutasi($gantibarangcbg, $validated, $request->input('items', []));

        return redirect()
            ->route('gantibarangcbg.index')
            ->with('success', 'Data ganti barang cabang berhasil diperbarui.');
    }

    public function destroy(MutasiGudangCabang $gantibarangcbg): RedirectResponse
    {
        $this->service->deleteMutasi($gantibarangcbg);

        return redirect()
            ->route('gantibarangcbg.index')
            ->with('success', 'Data ganti barang cabang berhasil dihapus.');
    }
}
