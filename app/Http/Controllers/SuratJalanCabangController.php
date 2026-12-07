<?php

namespace App\Http\Controllers;

use App\Models\MutasiGudangCabang;
use App\Services\MutasiGudangCabangService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SuratJalanCabangController extends Controller
{
    public function __construct(
        protected MutasiGudangCabangService $service
    ) {}

    public function index(Request $request): View
    {
        $suratjalan = $this->service->getPaginatedList(['SJ'], [
            'search' => $request->query('search'),
            'kode_cabang' => $this->scopedCabang($request->query('kode_cabang')),
            'dari' => $request->query('dari'),
            'sampai' => $request->query('sampai'),
        ]);

        $cabangs = $this->service->getAllCabang();
        $produks = $this->service->getActiveProduk();
        $stats = $this->service->getStats(['SJ']);

        return view('gudangcabang.suratjalan.index', compact('suratjalan', 'cabangs', 'produks', 'stats'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'kode_cabang' => ['required', 'string', 'exists:cabang,kode_cabang'],
            'no_surat_jalan' => ['nullable', 'string', 'max:25'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
        ], [
            'tanggal.required' => 'Tanggal surat jalan wajib diisi.',
            'kode_cabang.required' => 'Silahkan pilih cabang.',
        ]);

        $validated['jenis_mutasi'] = 'SJ';
        $validated['kondisi'] = 'G';
        $validated['in_out_good'] = 'I';

        $this->service->createMutasi($validated, $request->input('items', []));

        return redirect()
            ->route('suratjalancbg.index')
            ->with('success', 'Surat jalan cabang berhasil ditambahkan.');
    }

    public function update(Request $request, MutasiGudangCabang $suratjalancbg): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'kode_cabang' => ['required', 'string', 'exists:cabang,kode_cabang'],
            'no_surat_jalan' => ['nullable', 'string', 'max:25'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
        ], [
            'tanggal.required' => 'Tanggal surat jalan wajib diisi.',
            'kode_cabang.required' => 'Silahkan pilih cabang.',
        ]);

        $validated['jenis_mutasi'] = 'SJ';

        $this->service->updateMutasi($suratjalancbg, $validated, $request->input('items', []));

        return redirect()
            ->route('suratjalancbg.index')
            ->with('success', 'Surat jalan cabang berhasil diperbarui.');
    }

    public function destroy(MutasiGudangCabang $suratjalancbg): RedirectResponse
    {
        $this->service->deleteMutasi($suratjalancbg);

        return redirect()
            ->route('suratjalancbg.index')
            ->with('success', 'Surat jalan cabang berhasil dihapus.');
    }
}
