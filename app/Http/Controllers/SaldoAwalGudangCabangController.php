<?php

namespace App\Http\Controllers;

use App\Models\SaldoAwalGudangCabang;
use App\Services\SaldoAwalGudangCabangService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SaldoAwalGudangCabangController extends Controller
{
    public function __construct(
        protected SaldoAwalGudangCabangService $service
    ) {}

    public function index(Request $request): View
    {
        $saldoAwal = $this->service->getPaginatedList([
            'bulan' => $request->query('bulan'),
            'tahun' => $request->query('tahun'),
            'kondisi' => $request->query('kondisi'),
            'kode_cabang' => $this->scopedCabang($request->query('kode_cabang')),
        ]);

        $cabangs = $this->service->getAllCabang();
        $produks = $this->service->getActiveProduk();
        $stats = $this->service->getStats();

        return view('gudangcabang.saldoawal.index', compact('saldoAwal', 'cabangs', 'produks', 'stats'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'bulan' => ['required', 'integer', 'between:1,12'],
            'tahun' => ['required', 'integer', 'min:2020', 'max:2099'],
            'kondisi' => ['required', 'in:GS,BS'],
            'kode_cabang' => ['required', 'string', 'exists:cabang,kode_cabang'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.kode_produk' => ['required', 'string', 'exists:produk,kode_produk'],
            'items.*.jumlah' => ['nullable', 'integer', 'min:0'],
        ], [
            'bulan.required' => 'Bulan wajib dipilih.',
            'tahun.required' => 'Tahun wajib diisi.',
            'kondisi.required' => 'Kondisi stok wajib dipilih.',
            'kode_cabang.required' => 'Silahkan pilih cabang.',
        ]);

        $this->service->createSaldoAwal($validated, $request->input('items', []));

        return redirect()
            ->route('sagudangcabang.index')
            ->with('success', 'Saldo awal gudang cabang berhasil disimpan.');
    }

    public function update(Request $request, SaldoAwalGudangCabang $sagudangcabang): RedirectResponse
    {
        $validated = $request->validate([
            'bulan' => ['required', 'integer', 'between:1,12'],
            'tahun' => ['required', 'integer', 'min:2020', 'max:2099'],
            'kondisi' => ['required', 'in:GS,BS'],
            'kode_cabang' => ['required', 'string', 'exists:cabang,kode_cabang'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.kode_produk' => ['required', 'string', 'exists:produk,kode_produk'],
            'items.*.jumlah' => ['nullable', 'integer', 'min:0'],
        ], [
            'bulan.required' => 'Bulan wajib dipilih.',
            'tahun.required' => 'Tahun wajib diisi.',
            'kondisi.required' => 'Kondisi stok wajib dipilih.',
            'kode_cabang.required' => 'Silahkan pilih cabang.',
        ]);

        $this->service->updateSaldoAwal($sagudangcabang, $validated, $request->input('items', []));

        return redirect()
            ->route('sagudangcabang.index')
            ->with('success', 'Saldo awal gudang cabang berhasil diperbarui.');
    }

    public function destroy(SaldoAwalGudangCabang $sagudangcabang): RedirectResponse
    {
        $this->service->deleteSaldoAwal($sagudangcabang);

        return redirect()
            ->route('sagudangcabang.index')
            ->with('success', 'Saldo awal gudang cabang berhasil dihapus.');
    }
}
