<?php

namespace App\Http\Controllers;

use App\Models\JurnalUmum;
use App\Services\JurnalUmumService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JurnalUmumController extends Controller
{
    public function __construct(
        private readonly JurnalUmumService $service
    ) {}

    public function index(Request $request): View
    {
        $user = auth()->user();
        $userBranch = $user->kode_cabang ?? null;
        $kodeCabang = ($userBranch !== 'PST' && ! empty($userBranch))
            ? $userBranch
            : $request->input('kode_cabang_search');

        $kodeDept = null;
        if ($user && method_exists($user, 'hasRole')) {
            if ($user->hasRole(['manager general affair', 'general affair'])) {
                $kodeDept = 'GAF';
            } elseif ($user->hasRole(['asst. manager hrd'])) {
                $kodeDept = 'HRD';
            }
        }

        $filters = [
            'dari' => $request->input('dari'),
            'sampai' => $request->input('sampai'),
            'kode_cabang' => $kodeCabang,
            'kode_dept' => $kodeDept,
            'search' => $request->input('search'),
        ];

        $jurnalumum = $this->service->getPaginatedList($filters);
        $totals = $this->service->getTotals($filters);
        $cabangs = $this->service->getCabangs();
        $coas = $this->service->getCoas();

        return view('accounting.jurnalumum.index', compact(
            'jurnalumum',
            'totals',
            'cabangs',
            'coas'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal_item' => ['required', 'array', 'min:1'],
            'tanggal_item.*' => ['required', 'date'],
            'kode_akun_item' => ['required', 'array', 'min:1'],
            'kode_akun_item.*' => ['required', 'string'],
            'keterangan_item' => ['required', 'array', 'min:1'],
            'keterangan_item.*' => ['required', 'string', 'max:255'],
            'jumlah_item' => ['required', 'array', 'min:1'],
            'jumlah_item.*' => ['required', 'numeric', 'min:1'],
            'debet_kredit_item' => ['required', 'array', 'min:1'],
            'debet_kredit_item.*' => ['required', 'in:D,K'],
            'kode_peruntukan_item' => ['nullable', 'array'],
            'kode_cabang_item' => ['nullable', 'array'],
        ]);

        $items = [];
        $totalDebet = 0.0;
        $totalKredit = 0.0;
        $count = count($validated['kode_akun_item']);

        for ($i = 0; $i < $count; $i++) {
            $jumlah = (float) $validated['jumlah_item'][$i];
            $dk = $validated['debet_kredit_item'][$i];
            if ($dk === 'D') {
                $totalDebet += $jumlah;
            } else {
                $totalKredit += $jumlah;
            }

            $items[] = [
                'tanggal' => $validated['tanggal_item'][$i],
                'kode_akun' => $validated['kode_akun_item'][$i],
                'keterangan' => $validated['keterangan_item'][$i],
                'jumlah' => $jumlah,
                'debet_kredit' => $dk,
                'kode_peruntukan' => $validated['kode_peruntukan_item'][$i] ?? 'PC',
                'kode_cabang' => $validated['kode_cabang_item'][$i] ?? null,
            ];
        }

        if (abs($totalDebet - $totalKredit) > 0.01) {
            return back()->with('error', 'Total Debet harus sama dengan Total Kredit.')->withInput();
        }

        $userDept = auth()->user()->kode_dept ?? 'AKT';
        $kodeDept = in_array($userDept, ['GAF', 'AKT'], true) ? $userDept : 'AKT';

        $saved = $this->service->storeItems($items, $kodeDept, auth()->id());

        return redirect()
            ->route('jurnalumum.index')
            ->with('success', "{$saved} item jurnal umum berhasil disimpan.");
    }

    public function update(Request $request, JurnalUmum $jurnalumum): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'kode_akun' => ['required', 'string'],
            'keterangan' => ['required', 'string', 'max:255'],
            'jumlah' => ['required', 'numeric', 'min:1'],
            'debet_kredit' => ['required', 'in:D,K'],
            'kode_peruntukan' => ['nullable', 'string', 'max:2'],
            'kode_cabang' => ['nullable', 'string', 'max:3'],
        ]);

        $this->service->updateItem($jurnalumum, $validated);

        return redirect()
            ->route('jurnalumum.index')
            ->with('success', "Jurnal {$jurnalumum->kode_ju} berhasil diperbarui.");
    }

    public function destroy(JurnalUmum $jurnalumum): RedirectResponse
    {
        $kode = $jurnalumum->kode_ju;
        $this->service->deleteItem($jurnalumum);

        return redirect()
            ->route('jurnalumum.index')
            ->with('success', "Jurnal {$kode} berhasil dihapus.");
    }

    public function syncCoaPortax(): RedirectResponse
    {
        $updatedCount = $this->service->syncCoaPortax();

        return redirect()
            ->route('jurnalumum.index')
            ->with('success', "Berhasil menyinkronkan {$updatedCount} data akun Portax.");
    }
}
