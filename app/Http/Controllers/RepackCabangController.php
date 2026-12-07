<?php

namespace App\Http\Controllers;

use App\Models\MutasiGudangCabang;
use App\Services\MutasiGudangCabangService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RepackCabangController extends Controller
{
    public function __construct(
        protected MutasiGudangCabangService $service
    ) {}

    public function index(Request $request): View
    {
        $repack = $this->service->getPaginatedList(['RK'], [
            'search' => $request->query('search'),
            'kode_cabang' => $this->scopedCabang($request->query('kode_cabang')),
            'dari' => $request->query('dari'),
            'sampai' => $request->query('sampai'),
        ]);

        $cabangs = $this->service->getAllCabang();
        $produks = $this->service->getActiveProduk();
        $stats = $this->service->getStats(['RK']);

        return view('gudangcabang.repack.index', compact('repack', 'cabangs', 'produks', 'stats'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'kode_cabang' => ['required', 'string', 'exists:cabang,kode_cabang'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
        ], [
            'tanggal.required' => 'Tanggal repack wajib diisi.',
            'kode_cabang.required' => 'Silahkan pilih cabang.',
        ]);

        $validated['jenis_mutasi'] = 'RK';
        $validated['kondisi'] = 'B';
        $validated['in_out_good'] = 'I';
        $validated['in_out_bad'] = 'O';

        $this->service->createMutasi($validated, $request->input('items', []));

        return redirect()
            ->route('repackcbg.index')
            ->with('success', 'Data repack cabang berhasil ditambahkan.');
    }

    public function update(Request $request, MutasiGudangCabang $repackcbg): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'kode_cabang' => ['required', 'string', 'exists:cabang,kode_cabang'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
        ], [
            'tanggal.required' => 'Tanggal repack wajib diisi.',
            'kode_cabang.required' => 'Silahkan pilih cabang.',
        ]);

        $validated['jenis_mutasi'] = 'RK';

        $this->service->updateMutasi($repackcbg, $validated, $request->input('items', []));

        return redirect()
            ->route('repackcbg.index')
            ->with('success', 'Data repack cabang berhasil diperbarui.');
    }

    public function destroy(MutasiGudangCabang $repackcbg): RedirectResponse
    {
        $this->service->deleteMutasi($repackcbg);

        return redirect()
            ->route('repackcbg.index')
            ->with('success', 'Data repack cabang berhasil dihapus.');
    }
}
