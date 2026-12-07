<?php

namespace App\Http\Controllers;

use App\Models\KasKecil;
use App\Services\KasKecilService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KasKecilController extends Controller
{
    public function __construct(
        protected KasKecilService $service
    ) {}

    public function index(Request $request): View
    {
        $kaskecil = $this->service->getPaginatedList([
            'search' => $request->query('search'),
            'kode_cabang' => $this->scopedCabang($request->query('kode_cabang')),
            'debet_kredit' => $request->query('debet_kredit'),
            'dari' => $request->query('dari'),
            'sampai' => $request->query('sampai'),
        ]);
        $cabangs = $this->service->getAllCabang();
        $coas = $this->service->getAllCoa();

        return view('keuangan.kaskecil.index', compact('kaskecil', 'cabangs', 'coas'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'no_bukti' => ['required', 'string', 'max:12'],
            'tanggal' => ['required', 'date'],
            'kode_cabang' => ['required', 'string', 'exists:cabang,kode_cabang'],
            'kode_akun' => ['required', 'string', 'max:6', 'exists:coa,kode_akun'],
            'debet_kredit' => ['required', 'in:D,K'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'kode_peruntukan' => ['nullable', 'string', 'max:3'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        $this->service->create($validated);

        return redirect()
            ->route('kaskecil.index')
            ->with('success', 'Data kas kecil berhasil ditambahkan.');
    }

    public function update(Request $request, KasKecil $kaskecil): RedirectResponse
    {
        $validated = $request->validate([
            'no_bukti' => ['required', 'string', 'max:12'],
            'tanggal' => ['required', 'date'],
            'kode_cabang' => ['required', 'string', 'exists:cabang,kode_cabang'],
            'kode_akun' => ['required', 'string', 'max:6', 'exists:coa,kode_akun'],
            'debet_kredit' => ['required', 'in:D,K'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'kode_peruntukan' => ['nullable', 'string', 'max:3'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        $this->service->update($kaskecil, $validated);

        return redirect()
            ->route('kaskecil.index')
            ->with('success', 'Data kas kecil berhasil diperbarui.');
    }

    public function destroy(KasKecil $kaskecil): RedirectResponse
    {
        $this->service->delete($kaskecil);

        return redirect()
            ->route('kaskecil.index')
            ->with('success', 'Data kas kecil berhasil dihapus.');
    }
}
