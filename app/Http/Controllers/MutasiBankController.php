<?php

namespace App\Http\Controllers;

use App\Models\Ledger;
use App\Services\MutasiBankService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MutasiBankController extends Controller
{
    public function __construct(
        protected MutasiBankService $service
    ) {}

    public function index(Request $request): View
    {
        $mutasibank = $this->service->getPaginatedList([
            'search' => $request->query('search'),
            'kode_bank' => $request->query('kode_bank'),
            'debet_kredit' => $request->query('debet_kredit'),
            'dari' => $request->query('dari'),
            'sampai' => $request->query('sampai'),
        ]);
        $banks = $this->service->getAllBank();
        $coas = $this->service->getAllCoa();

        return view('keuangan.mutasibank.index', compact('mutasibank', 'banks', 'coas'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'no_bukti' => ['nullable', 'string', 'max:12', 'unique:keuangan_ledger,no_bukti'],
            'tanggal' => ['required', 'date'],
            'kode_bank' => ['required', 'string', 'exists:bank,kode_bank'],
            'kode_akun' => ['required', 'string', 'exists:coa,kode_akun'],
            'debet_kredit' => ['required', 'in:D,K'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'keterangan' => ['required', 'string', 'max:255'],
        ]);

        $this->service->create($validated);

        return redirect()
            ->route('mutasibank.index')
            ->with('success', 'Data mutasi bank berhasil ditambahkan.');
    }

    public function update(Request $request, Ledger $mutasibank): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'kode_bank' => ['required', 'string', 'exists:bank,kode_bank'],
            'kode_akun' => ['required', 'string', 'exists:coa,kode_akun'],
            'debet_kredit' => ['required', 'in:D,K'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'keterangan' => ['required', 'string', 'max:255'],
        ]);

        $this->service->update($mutasibank, $validated);

        return redirect()
            ->route('mutasibank.index')
            ->with('success', 'Data mutasi bank berhasil diperbarui.');
    }

    public function destroy(Ledger $mutasibank): RedirectResponse
    {
        $this->service->delete($mutasibank);

        return redirect()
            ->route('mutasibank.index')
            ->with('success', 'Data mutasi bank berhasil dihapus.');
    }
}
