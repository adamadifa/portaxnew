<?php

namespace App\Http\Controllers;

use App\Models\MutasiGudangCabang;
use App\Services\MutasiGudangCabangService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RejectController extends Controller
{
    public function __construct(
        protected MutasiGudangCabangService $service
    ) {}

    public function index(Request $request): View
    {
        $reject = $this->service->getPaginatedList(['RG', 'RM', 'RP'], [
            'search' => $request->query('search'),
            'kode_cabang' => $this->scopedCabang($request->query('kode_cabang')),
            'jenis_mutasi' => $request->query('jenis_mutasi'),
            'dari' => $request->query('dari'),
            'sampai' => $request->query('sampai'),
        ]);

        $cabangs = $this->service->getAllCabang();
        $produks = $this->service->getActiveProduk();
        $jenisMutasis = $this->service->getJenisMutasiByCodes(['RG', 'RM', 'RP']);
        $stats = $this->service->getStats(['RG', 'RM', 'RP']);

        return view('gudangcabang.reject.index', compact('reject', 'cabangs', 'produks', 'jenisMutasis', 'stats'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'kode_cabang' => ['required', 'string', 'exists:cabang,kode_cabang'],
            'jenis_mutasi' => ['required', 'in:RG,RM,RP'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
        ], [
            'tanggal.required' => 'Tanggal reject wajib diisi.',
            'kode_cabang.required' => 'Silahkan pilih cabang.',
            'jenis_mutasi.required' => 'Jenis reject wajib dipilih.',
        ]);

        $validated['kondisi'] = 'B';
        $validated['in_out_good'] = 'O';
        $validated['in_out_bad'] = 'I';

        $this->service->createMutasi($validated, $request->input('items', []));

        return redirect()
            ->route('reject.index')
            ->with('success', 'Data reject berhasil ditambahkan.');
    }

    public function update(Request $request, MutasiGudangCabang $reject): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'kode_cabang' => ['required', 'string', 'exists:cabang,kode_cabang'],
            'jenis_mutasi' => ['required', 'in:RG,RM,RP'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
        ], [
            'tanggal.required' => 'Tanggal reject wajib diisi.',
            'kode_cabang.required' => 'Silahkan pilih cabang.',
            'jenis_mutasi.required' => 'Jenis reject wajib dipilih.',
        ]);

        $this->service->updateMutasi($reject, $validated, $request->input('items', []));

        return redirect()
            ->route('reject.index')
            ->with('success', 'Data reject berhasil diperbarui.');
    }

    public function destroy(MutasiGudangCabang $reject): RedirectResponse
    {
        $this->service->deleteMutasi($reject);

        return redirect()
            ->route('reject.index')
            ->with('success', 'Data reject berhasil dihapus.');
    }
}
