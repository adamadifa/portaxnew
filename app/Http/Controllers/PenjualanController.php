<?php

namespace App\Http\Controllers;

use App\Models\GiroPenjualan;
use App\Models\HistoriBayarPenjualan;
use App\Models\Penjualan;
use App\Models\TransferPenjualan;
use App\Services\PenjualanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenjualanController extends Controller
{
    public function __construct(
        protected PenjualanService $service
    ) {}

    public function index(Request $request): View
    {
        $penjualan = $this->service->getPaginatedList([
            'search' => $request->query('search'),
            'kode_cabang' => $this->scopedCabang($request->query('kode_cabang')),
            'kode_salesman' => $request->query('kode_salesman'),
            'jenis_transaksi' => $request->query('jenis_transaksi'),
            'dari' => $request->query('dari'),
            'sampai' => $request->query('sampai'),
        ]);

        $cabangs = $this->service->getAllCabang();
        $salesmen = $this->service->getActiveSalesman();
        $pelanggans = $this->service->getSamplePelanggan();
        $hargas = $this->service->getActiveHarga();
        $stats = $this->service->getStats();

        return view('marketing.penjualan.index', compact('penjualan', 'cabangs', 'salesmen', 'pelanggans', 'hargas', 'stats'));
    }

    public function create(): View
    {
        $cabangs = $this->service->getAllCabang();
        $salesmen = $this->service->getActiveSalesman();
        $pelanggans = $this->service->getSamplePelanggan();
        $hargas = $this->service->getActiveHarga();

        return view('marketing.penjualan.create', compact('cabangs', 'salesmen', 'pelanggans', 'hargas'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'no_faktur' => ['nullable', 'string', 'max:13', 'unique:marketing_penjualan,no_faktur'],
            'tanggal' => ['required', 'date'],
            'kode_pelanggan' => ['required', 'string', 'exists:pelanggan,kode_pelanggan'],
            'kode_salesman' => ['required', 'string', 'exists:salesman,kode_salesman'],
            'jenis_transaksi' => ['required', 'in:T,K'],
            'jenis_bayar' => ['required', 'string', 'max:2'],
            'jatuh_tempo' => ['nullable', 'date'],
            'potongan' => ['nullable', 'integer', 'min:0'],
            'potongan_aida' => ['nullable', 'integer', 'min:0'],
            'potongan_swan' => ['nullable', 'integer', 'min:0'],
            'potongan_stick' => ['nullable', 'integer', 'min:0'],
            'potongan_sambal' => ['nullable', 'integer', 'min:0'],
            'potongan_istimewa' => ['nullable', 'integer', 'min:0'],
            'potis_aida' => ['nullable', 'integer', 'min:0'],
            'potis_swan' => ['nullable', 'integer', 'min:0'],
            'potis_stick' => ['nullable', 'integer', 'min:0'],
            'penyesuaian' => ['nullable', 'integer', 'min:0'],
            'peny_aida' => ['nullable', 'integer', 'min:0'],
            'peny_swan' => ['nullable', 'integer', 'min:0'],
            'peny_stick' => ['nullable', 'integer', 'min:0'],
            'ppn' => ['nullable', 'integer', 'min:0'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
        ]);

        if (! isset($validated['potongan'])) {
            $validated['potongan'] = (int) ($validated['potongan_aida'] ?? 0)
                + (int) ($validated['potongan_swan'] ?? 0)
                + (int) ($validated['potongan_stick'] ?? 0)
                + (int) ($validated['potongan_sambal'] ?? 0);
        }
        if (! isset($validated['potongan_istimewa'])) {
            $validated['potongan_istimewa'] = (int) ($validated['potis_aida'] ?? 0)
                + (int) ($validated['potis_swan'] ?? 0)
                + (int) ($validated['potis_stick'] ?? 0);
        }
        if (! isset($validated['penyesuaian'])) {
            $validated['penyesuaian'] = (int) ($validated['peny_aida'] ?? 0)
                + (int) ($validated['peny_swan'] ?? 0)
                + (int) ($validated['peny_stick'] ?? 0);
        }

        $this->service->createPenjualan($validated, $request->input('items', []));

        return redirect()
            ->route('penjualan.index')
            ->with('success', 'Faktur penjualan berhasil ditambahkan.');
    }

    public function edit(Penjualan $penjualan): View
    {
        $penjualan = $this->service->getFakturDetail($penjualan);
        $cabangs = $this->service->getAllCabang();
        $salesmen = $this->service->getActiveSalesman();
        $pelanggans = $this->service->getSamplePelanggan();
        $hargas = $this->service->getActiveHarga();

        return view('marketing.penjualan.edit', compact('penjualan', 'cabangs', 'salesmen', 'pelanggans', 'hargas'));
    }

    public function update(Request $request, Penjualan $penjualan): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'kode_pelanggan' => ['required', 'string', 'exists:pelanggan,kode_pelanggan'],
            'kode_salesman' => ['required', 'string', 'exists:salesman,kode_salesman'],
            'jenis_transaksi' => ['required', 'in:T,K'],
            'jenis_bayar' => ['required', 'string', 'max:2'],
            'jatuh_tempo' => ['nullable', 'date'],
            'potongan' => ['nullable', 'integer', 'min:0'],
            'potongan_aida' => ['nullable', 'integer', 'min:0'],
            'potongan_swan' => ['nullable', 'integer', 'min:0'],
            'potongan_stick' => ['nullable', 'integer', 'min:0'],
            'potongan_sambal' => ['nullable', 'integer', 'min:0'],
            'potongan_istimewa' => ['nullable', 'integer', 'min:0'],
            'potis_aida' => ['nullable', 'integer', 'min:0'],
            'potis_swan' => ['nullable', 'integer', 'min:0'],
            'potis_stick' => ['nullable', 'integer', 'min:0'],
            'penyesuaian' => ['nullable', 'integer', 'min:0'],
            'peny_aida' => ['nullable', 'integer', 'min:0'],
            'peny_swan' => ['nullable', 'integer', 'min:0'],
            'peny_stick' => ['nullable', 'integer', 'min:0'],
            'ppn' => ['nullable', 'integer', 'min:0'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'status_batal' => ['nullable', 'in:0,1'],
            'items' => ['required', 'array', 'min:1'],
        ]);

        if (! isset($validated['potongan'])) {
            $validated['potongan'] = (int) ($validated['potongan_aida'] ?? 0)
                + (int) ($validated['potongan_swan'] ?? 0)
                + (int) ($validated['potongan_stick'] ?? 0)
                + (int) ($validated['potongan_sambal'] ?? 0);
        }
        if (! isset($validated['potongan_istimewa'])) {
            $validated['potongan_istimewa'] = (int) ($validated['potis_aida'] ?? 0)
                + (int) ($validated['potis_swan'] ?? 0)
                + (int) ($validated['potis_stick'] ?? 0);
        }
        if (! isset($validated['penyesuaian'])) {
            $validated['penyesuaian'] = (int) ($validated['peny_aida'] ?? 0)
                + (int) ($validated['peny_swan'] ?? 0)
                + (int) ($validated['peny_stick'] ?? 0);
        }

        $this->service->updatePenjualan($penjualan, $validated, $request->input('items', []));

        return redirect()
            ->route('penjualan.index')
            ->with('success', 'Faktur penjualan berhasil diperbarui.');
    }

    public function show(Penjualan $penjualan): View
    {
        $penjualan = $this->service->getFakturDetail($penjualan);
        $salesmen = $this->service->getActiveSalesman();
        $jenisVouchers = $this->service->getActiveVouchers();
        $historiBayar = $this->service->getHistoriBayarByFaktur($penjualan->no_faktur);
        $returs = $this->service->getReturByFaktur($penjualan->no_faktur);
        $giros = $this->service->getGiroByFaktur($penjualan->no_faktur);
        $giroDitolak = $giros->where('status', '2')->values();
        $transfers = $this->service->getTransferByFaktur($penjualan->no_faktur);

        return view('marketing.penjualan.show', compact(
            'penjualan',
            'salesmen',
            'jenisVouchers',
            'historiBayar',
            'returs',
            'giros',
            'giroDitolak',
            'transfers'
        ));
    }

    public function storePembayaran(Request $request, Penjualan $penjualan): RedirectResponse
    {
        $bruto = (int) $penjualan->details()->sum('subtotal');
        $pot = (int) $penjualan->potongan + (int) $penjualan->potongan_istimewa + (int) $penjualan->penyesuaian;
        $netto = max(0, $bruto - $pot + (int) $penjualan->ppn);
        $totalBayar = (int) $penjualan->historiBayar()->sum('jumlah');
        $sisaBayar = max(0, $netto - $totalBayar);

        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:'.$sisaBayar],
            'jenis_bayar' => ['required', 'string', 'max:2'],
            'kode_salesman' => ['required', 'string', 'exists:salesman,kode_salesman'],
            'agreementvoucher' => ['nullable', 'in:0,1'],
            'jenis_voucher' => ['required_if:agreementvoucher,1', 'nullable', 'integer'],
            'agreementgiro' => ['nullable', 'in:0,1'],
            'kode_giro' => ['required_if:agreementgiro,1', 'nullable', 'string'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ], [
            'jumlah.max' => 'Jumlah bayar tidak boleh melebihi sisa bayar (Rp '.number_format($sisaBayar, 0, ',', '.').').',
        ]);

        $this->service->storePembayaran($penjualan, $validated);

        return redirect()
            ->route('penjualan.show', $penjualan->no_faktur)
            ->with('success', 'Pembayaran berhasil ditambahkan.');
    }

    public function destroyPembayaran(HistoriBayarPenjualan $pembayaran): RedirectResponse
    {
        $noFaktur = $pembayaran->no_faktur;
        $this->service->deletePembayaran($pembayaran);

        return redirect()
            ->route('penjualan.show', $noFaktur)
            ->with('success', 'Pembayaran berhasil dihapus.');
    }

    public function storeGiro(Request $request, Penjualan $penjualan): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'no_giro' => ['required', 'string', 'max:100'],
            'bank_pengirim' => ['required', 'string', 'max:100'],
            'jatuh_tempo' => ['required', 'date'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'kode_salesman' => ['required', 'string', 'exists:salesman,kode_salesman'],
            'status' => ['nullable', 'in:0,1,2'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        $this->service->storeGiro($penjualan, $validated);

        return redirect()
            ->route('penjualan.show', $penjualan->no_faktur)
            ->with('success', 'Data giro berhasil ditambahkan.');
    }

    public function destroyGiro(GiroPenjualan $giro): RedirectResponse
    {
        $this->service->deleteGiro($giro);

        return redirect()->back()->with('success', 'Data giro berhasil dihapus.');
    }

    public function storeTransfer(Request $request, Penjualan $penjualan): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'bank_pengirim' => ['required', 'string', 'max:100'],
            'jatuh_tempo' => ['required', 'date'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'kode_salesman' => ['required', 'string', 'exists:salesman,kode_salesman'],
            'status' => ['nullable', 'in:0,1,2'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        $this->service->storeTransfer($penjualan, $validated);

        return redirect()
            ->route('penjualan.show', $penjualan->no_faktur)
            ->with('success', 'Data transfer berhasil ditambahkan.');
    }

    public function destroyTransfer(TransferPenjualan $transfer): RedirectResponse
    {
        $this->service->deleteTransfer($transfer);

        return redirect()->back()->with('success', 'Data transfer berhasil dihapus.');
    }

    public function cetakFaktur(Penjualan $penjualan): View
    {
        $penjualan = $this->service->getFakturDetail($penjualan);

        return view('marketing.penjualan.cetakfaktur', compact('penjualan'));
    }

    public function cetakSuratJalan(Penjualan $penjualan, int $type): View
    {
        $penjualan = $this->service->getFakturDetail($penjualan);
        $view = $type === 2 ? 'marketing.penjualan.cetaksuratjalan2' : 'marketing.penjualan.cetaksuratjalan1';

        return view($view, compact('penjualan'));
    }

    public function batalFaktur(Request $request, Penjualan $penjualan): RedirectResponse
    {
        $validated = $request->validate([
            'keterangan' => ['required', 'string', 'max:255'],
        ]);

        $this->service->batalFaktur($penjualan, $validated['keterangan']);

        return redirect()
            ->route('penjualan.index')
            ->with('success', 'Faktur penjualan berhasil dibatalkan.');
    }

    public function destroy(Penjualan $penjualan): RedirectResponse
    {
        $this->service->deletePenjualan($penjualan);

        return redirect()
            ->route('penjualan.index')
            ->with('success', 'Faktur penjualan berhasil dihapus.');
    }
}
