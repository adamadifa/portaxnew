<?php

namespace App\Http\Controllers;

use App\Models\HistoriBayarPembelian;
use App\Models\PembelianMarketing;
use App\Services\PembelianMarketingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PembelianMarketingController extends Controller
{
    public function __construct(
        protected PembelianMarketingService $service
    ) {}

    public function index(Request $request): View
    {
        $pembelian = $this->service->getPaginatedList([
            'search' => $request->query('search'),
            'kode_supplier' => $request->query('kode_supplier'),
            'jenis_transaksi' => $request->query('jenis_transaksi'),
            'dari' => $request->query('dari'),
            'sampai' => $request->query('sampai'),
        ]);

        $suppliers = $this->service->getAllSupplier();
        $cabangs = $this->service->getAllCabang();
        $produks = $this->service->getActiveProduk();
        $stats = $this->service->getStats();

        return view('marketing.pembelian.index', compact('pembelian', 'suppliers', 'cabangs', 'produks', 'stats'));
    }

    public function create(): View
    {
        $suppliers = $this->service->getAllSupplier();
        $cabangs = $this->service->getAllCabang();
        $produks = $this->service->getActiveProduk();
        $hargaMap = $this->service->getHargaSupplierMap();

        return view('marketing.pembelian.create', compact('suppliers', 'cabangs', 'produks', 'hargaMap'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'no_bukti' => ['nullable', 'string', 'max:13', 'unique:marketing_pembelian,no_bukti'],
            'tanggal' => ['required', 'date'],
            'kode_supplier' => ['required', 'string', 'exists:supplier_marketing,kode_supplier'],
            'jenis_transaksi' => ['required', 'in:T,K'],
            'jenis_bayar' => ['required', 'string', 'max:2'],
            'kode_cabang' => ['nullable', 'string', 'exists:cabang,kode_cabang'],
            'items' => ['required', 'array', 'min:1'],
        ]);

        $this->service->createPembelian($validated, $request->input('items', []));

        return redirect()
            ->route('pembelianmarketing.index')
            ->with('success', 'Data pembelian marketing berhasil ditambahkan.');
    }

    public function edit(PembelianMarketing $pembelianmarketing): View
    {
        $pembelianmarketing = $this->service->getPembelianDetail($pembelianmarketing);
        $suppliers = $this->service->getAllSupplier();
        $cabangs = $this->service->getAllCabang();
        $produks = $this->service->getActiveProduk();
        $hargaMap = $this->service->getHargaSupplierMap();

        return view('marketing.pembelian.edit', compact('pembelianmarketing', 'suppliers', 'cabangs', 'produks', 'hargaMap'));
    }

    public function update(Request $request, PembelianMarketing $pembelianmarketing): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'kode_supplier' => ['required', 'string', 'exists:supplier_marketing,kode_supplier'],
            'jenis_transaksi' => ['required', 'in:T,K'],
            'jenis_bayar' => ['required', 'string', 'max:2'],
            'kode_cabang' => ['nullable', 'string', 'exists:cabang,kode_cabang'],
            'items' => ['required', 'array', 'min:1'],
        ]);

        $this->service->updatePembelian($pembelianmarketing, $validated, $request->input('items', []));

        return redirect()
            ->route('pembelianmarketing.index')
            ->with('success', 'Data pembelian marketing berhasil diperbarui.');
    }

    public function show(PembelianMarketing $pembelianmarketing): View
    {
        $pembelianmarketing = $this->service->getPembelianDetail($pembelianmarketing);

        return view('marketing.pembelian.show', compact('pembelianmarketing'));
    }

    public function storePembayaran(Request $request, PembelianMarketing $pembelianmarketing): RedirectResponse
    {
        $totalDpp = (int) $pembelianmarketing->details()->sum('subtotal');
        $grandTotal = (int) round($totalDpp + ($totalDpp * (11 / 12) * 0.12));
        $totalBayar = (int) $pembelianmarketing->historiBayar()->sum('jumlah');
        $sisaBayar = max(0, $grandTotal - $totalBayar);

        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:'.$sisaBayar],
            'jenis_bayar' => ['required', 'string', 'max:2'],
        ], [
            'jumlah.max' => 'Jumlah bayar tidak boleh melebihi sisa bayar (Rp '.number_format($sisaBayar, 0, ',', '.').').',
        ]);

        $this->service->storePembayaran($pembelianmarketing, $validated);

        return redirect()
            ->route('pembelianmarketing.show', $pembelianmarketing->no_bukti)
            ->with('success', 'Pembayaran pembelian berhasil ditambahkan.');
    }

    public function destroyPembayaran(HistoriBayarPembelian $pembayaran): RedirectResponse
    {
        $noBukti = $pembayaran->no_bukti_pembelian;
        $this->service->deletePembayaran($pembayaran);

        return redirect()
            ->route('pembelianmarketing.show', $noBukti)
            ->with('success', 'Pembayaran pembelian berhasil dihapus.');
    }

    public function destroy(PembelianMarketing $pembelianmarketing): RedirectResponse
    {
        $this->service->deletePembelian($pembelianmarketing);

        return redirect()
            ->route('pembelianmarketing.index')
            ->with('success', 'Data pembelian marketing berhasil dihapus.');
    }
}
