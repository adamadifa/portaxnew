@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#2563eb';
    $themeColor2 = $general_setting->theme_color_2 ?? '#1d4ed8';
    $bruto = $penjualan->details->sum('subtotal');
    $totalPotongan = (int) $penjualan->potongan + (int) $penjualan->potongan_istimewa + (int) $penjualan->penyesuaian;
    $totalDpp = $bruto - $totalPotongan;
    $totalRetur = (int) $returs->sum('subtotal');
    $totalReturGb = (int) $returs->where('jenis_retur', 'GB')->sum('subtotal');
    $returPotongFaktur = $totalRetur - $totalReturGb;
    $netto = max(0, $totalDpp + (int) $penjualan->ppn - $returPotongFaktur);
    $totalBayar = (int) $penjualan->historiBayar->sum('jumlah');
    $sisaTagihan = max(0, $netto - $totalBayar);
    $jenisBayarMap = [
        'TN' => 'Cash / Tunai',
        'TR' => 'Transfer',
        'TT' => 'Titipan',
        'VC' => 'Voucher',
        'GR' => 'Giro',
        'KR' => 'Kredit',
    ];
@endphp

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endpush

<x-app-layout>
    <x-slot:title>Detail Penjualan - {{ $penjualan->no_faktur }}</x-slot:title>

    <div x-data="penjualanShow({{ $sisaTagihan }}, @js($penjualan->kode_salesman), @js($penjualan->keterangan ?? ''))"
         class="w-full space-y-3.5"
         style="--theme-color-1: {{ $themeColor1 }}; --theme-color-2: {{ $themeColor2 }};">

        <!-- 1. PAGE TITLE BAR -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-1.5 text-[11px] font-semibold text-slate-400 mb-0.5">
                    <a href="{{ route('dashboard') }}" class="hover:text-slate-600 transition-colors">Home</a>
                    <span>/</span>
                    <span>Marketing</span>
                    <span>/</span>
                    <a href="{{ route('penjualan.index') }}" class="hover:text-slate-600 transition-colors">Penjualan</a>
                    <span>/</span>
                    <span class="font-bold" style="color: {{ $themeColor1 }};">{{ $penjualan->no_faktur }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <h1 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">Detail Faktur {{ $penjualan->no_faktur }}</h1>
                    @if ($penjualan->status_batal === '1')
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">BATAL</span>
                    @else
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">AKTIF</span>
                    @endif
                </div>
                <p class="text-xs text-slate-500">Informasi lengkap pelanggan, detail item produk, potongan, dan cetak dokumen faktur.</p>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <a href="{{ route('penjualan.cetakfaktur', $penjualan->no_faktur) }}"
                   target="_blank"
                   style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                   class="inline-flex items-center gap-1.5 h-[34px] px-3.5 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition whitespace-nowrap">
                    <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                    <span>Cetak Faktur</span>
                </a>

                <a href="{{ route('penjualan.cetaksuratjalan', [$penjualan->no_faktur, 1]) }}"
                   target="_blank"
                   class="inline-flex items-center gap-1.5 h-[34px] px-3.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs transition whitespace-nowrap">
                    <i data-lucide="truck" class="w-3.5 h-3.5"></i>
                    <span>Surat Jalan 1</span>
                </a>

                <a href="{{ route('penjualan.cetaksuratjalan', [$penjualan->no_faktur, 2]) }}"
                   target="_blank"
                   class="inline-flex items-center gap-1.5 h-[34px] px-3.5 rounded-lg bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold shadow-xs transition whitespace-nowrap">
                    <i data-lucide="truck" class="w-3.5 h-3.5"></i>
                    <span>Surat Jalan 2</span>
                </a>

                @if ($penjualan->status_batal !== '1')
                    <button type="button"
                            @click="batalOpen = true"
                            class="inline-flex items-center gap-1.5 h-[34px] px-3.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-xs transition cursor-pointer whitespace-nowrap">
                        <i data-lucide="ban" class="w-3.5 h-3.5"></i>
                        <span>Batalkan Faktur</span>
                    </button>
                @endif

                <a href="{{ route('penjualan.index') }}"
                   class="inline-flex items-center gap-1.5 h-[34px] px-3.5 rounded-lg border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 text-xs font-bold shadow-2xs transition whitespace-nowrap">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                    <span>Kembali</span>
                </a>
            </div>
        </div>

        <!-- 2. SUMMARY STRIP -->
        <div class="relative overflow-hidden rounded-xl text-white shadow-xs"
             style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});">
            <div class="grid grid-cols-2 lg:grid-cols-5 divide-y sm:divide-y-0 sm:divide-x divide-white/15">
                <div class="p-3.5">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Total Bruto</span>
                    <span class="text-lg font-black font-mono-num block mt-0.5">Rp {{ number_format($bruto, 0, ',', '.') }}</span>
                </div>
                <div class="p-3.5">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Total Potongan</span>
                    <span class="text-lg font-black font-mono-num block mt-0.5">Rp {{ number_format($totalPotongan, 0, ',', '.') }}</span>
                </div>
                <div class="p-3.5">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Total Netto</span>
                    <span class="text-lg font-black font-mono-num block mt-0.5">Rp {{ number_format($netto, 0, ',', '.') }}</span>
                </div>
                <div class="p-3.5">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Total Bayar</span>
                    <span class="text-lg font-black font-mono-num block mt-0.5">Rp {{ number_format($totalBayar, 0, ',', '.') }}</span>
                </div>
                <div class="p-3.5">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Sisa Tagihan</span>
                    <span class="text-lg font-black font-mono-num block mt-0.5">Rp {{ number_format($sisaTagihan, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- 3. INFO PELANGGAN & FAKTUR -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-3.5">
            <!-- Data Pelanggan -->
            <div class="lg:col-span-5 bg-white rounded-xl border border-slate-200/80 shadow-2xs p-4 space-y-3">
                <div class="flex items-center gap-1.5 pb-2 border-b border-slate-100">
                    <i data-lucide="store" class="w-4 h-4" style="color: {{ $themeColor1 }};"></i>
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-800">Data Pelanggan</h2>
                </div>
                <dl class="grid grid-cols-2 gap-x-4 gap-y-2.5 text-xs">
                    <div>
                        <dt class="text-[10px] font-bold uppercase text-slate-400">Kode Pelanggan</dt>
                        <dd class="font-bold font-mono-num text-slate-800 mt-0.5">{{ $penjualan->kode_pelanggan }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-bold uppercase text-slate-400">Cabang</dt>
                        <dd class="font-bold text-slate-800 mt-0.5">{{ $penjualan->salesman->cabang->nama_cabang ?? ($penjualan->salesman->kode_cabang ?? '-') }}</dd>
                    </div>
                    <div class="col-span-2">
                        <dt class="text-[10px] font-bold uppercase text-slate-400">Nama Pelanggan</dt>
                        <dd class="font-bold text-slate-900 mt-0.5">{{ $penjualan->pelanggan->nama_pelanggan ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-bold uppercase text-slate-400">Salesman</dt>
                        <dd class="font-semibold text-slate-800 mt-0.5">{{ $penjualan->salesman->nama_salesman ?? $penjualan->kode_salesman }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-bold uppercase text-slate-400">No. HP</dt>
                        <dd class="font-mono-num font-semibold text-slate-800 mt-0.5">{{ $penjualan->pelanggan->no_hp_pelanggan ?? '-' }}</dd>
                    </div>
                    <div class="col-span-2">
                        <dt class="text-[10px] font-bold uppercase text-slate-400">Alamat</dt>
                        <dd class="text-slate-600 mt-0.5">{{ $penjualan->pelanggan->alamat_toko ?? ($penjualan->pelanggan->alamat_pelanggan ?? '-') }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Info Faktur -->
            <div class="lg:col-span-7 bg-white rounded-xl border border-slate-200/80 shadow-2xs p-4 space-y-3">
                <div class="flex items-center gap-1.5 pb-2 border-b border-slate-100">
                    <i data-lucide="file-text" class="w-4 h-4" style="color: {{ $themeColor1 }};"></i>
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-800">Informasi Faktur</h2>
                </div>
                <dl class="grid grid-cols-2 sm:grid-cols-3 gap-x-4 gap-y-2.5 text-xs">
                    <div>
                        <dt class="text-[10px] font-bold uppercase text-slate-400">No. Faktur</dt>
                        <dd class="font-bold font-mono-num text-slate-900 mt-0.5">{{ $penjualan->no_faktur }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-bold uppercase text-slate-400">Tanggal</dt>
                        <dd class="font-bold font-mono-num text-slate-800 mt-0.5">{{ $penjualan->tanggal }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-bold uppercase text-slate-400">Jatuh Tempo</dt>
                        <dd class="font-bold font-mono-num text-slate-800 mt-0.5">{{ $penjualan->jatuh_tempo ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-bold uppercase text-slate-400">Potongan</dt>
                        <dd class="font-bold font-mono-num text-slate-800 mt-0.5">Rp {{ number_format((int) $penjualan->potongan, 0, ',', '.') }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-bold uppercase text-slate-400">Potongan Istimewa</dt>
                        <dd class="font-bold font-mono-num text-slate-800 mt-0.5">Rp {{ number_format((int) $penjualan->potongan_istimewa, 0, ',', '.') }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-bold uppercase text-slate-400">Penyesuaian</dt>
                        <dd class="font-bold font-mono-num text-slate-800 mt-0.5">Rp {{ number_format((int) $penjualan->penyesuaian, 0, ',', '.') }}</dd>
                    </div>
                    <div class="col-span-2 sm:col-span-3">
                        <dt class="text-[10px] font-bold uppercase text-slate-400">Keterangan</dt>
                        <dd class="text-slate-700 mt-0.5">{{ $penjualan->keterangan ?: '-' }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        <!-- 4. TABEL DETAIL PRODUK -->
        <div class="rounded-xl bg-white border border-slate-200/80 shadow-2xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                            <th colspan="10" class="px-3.5 py-2">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="package" class="w-3.5 h-3.5 text-white/80"></i>
                                        <span class="text-xs font-bold">Detail Produk Penjualan</span>
                                    </div>
                                    <span class="text-[11px] font-semibold text-white/80 font-mono-num">{{ $penjualan->details->count() }} Item</span>
                                </div>
                            </th>
                        </tr>
                        <tr class="text-[11px] font-bold uppercase tracking-wider text-white/90" style="background-color: {{ $themeColor2 }};">
                            <th class="py-2 px-3">No</th>
                            <th class="py-2 px-3">Kode</th>
                            <th class="py-2 px-3 min-w-[200px]">Nama Produk</th>
                            <th class="py-2 px-3 text-center">Dus</th>
                            <th class="py-2 px-3 text-right">Harga Dus</th>
                            <th class="py-2 px-3 text-center">Pack</th>
                            <th class="py-2 px-3 text-right">Harga Pack</th>
                            <th class="py-2 px-3 text-center">Pcs</th>
                            <th class="py-2 px-3 text-right">Harga Pcs</th>
                            <th class="py-2 px-3 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($penjualan->details as $d)
                            @php
                                $isiDus = max(1, (int) ($d->harga->produk->isi_pcs_dus ?? 1));
                                $isiPack = (int) ($d->harga->produk->isi_pcs_pack ?? 0);
                                $sisa = (int) $d->jumlah;
                                $dus = intdiv($sisa, $isiDus);
                                $sisa = $sisa % $isiDus;
                                $pack = $isiPack > 0 ? intdiv($sisa, $isiPack) : 0;
                                $pcs = $isiPack > 0 ? ($sisa % $isiPack) : $sisa;
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-1.5 px-3 font-mono-num text-slate-500">{{ $loop->iteration }}</td>
                                <td class="py-1.5 px-3 font-mono-num font-bold text-slate-700">{{ $d->harga->kode_produk ?? $d->kode_harga }}</td>
                                <td class="py-1.5 px-3 font-bold text-slate-800">
                                    {{ $d->harga->produk->nama_produk ?? $d->kode_harga }}
                                    @if ($d->status_promosi === '1')
                                        <span class="ml-1.5 inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-700">Promosi</span>
                                    @endif
                                </td>
                                <td class="py-1.5 px-3 text-center font-mono-num font-bold text-slate-700">{{ $dus }}</td>
                                <td class="py-1.5 px-3 text-right font-mono-num text-slate-600">{{ number_format((int) $d->harga_dus, 0, ',', '.') }}</td>
                                <td class="py-1.5 px-3 text-center font-mono-num font-bold text-slate-700">{{ $pack }}</td>
                                <td class="py-1.5 px-3 text-right font-mono-num text-slate-600">{{ number_format((int) $d->harga_pack, 0, ',', '.') }}</td>
                                <td class="py-1.5 px-3 text-center font-mono-num font-bold text-slate-700">{{ $pcs }}</td>
                                <td class="py-1.5 px-3 text-right font-mono-num text-slate-600">{{ number_format((int) $d->harga_pcs, 0, ',', '.') }}</td>
                                <td class="py-1.5 px-3 text-right font-mono-num font-bold text-slate-900">{{ number_format((int) $d->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="py-8 text-center text-slate-400 text-xs">Tidak ada item produk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="bg-slate-50 border-t border-slate-200 text-xs">
                        <tr>
                            <td colspan="9" class="py-1.5 px-3 text-right font-bold text-slate-600">SUBTOTAL</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-bold text-slate-900">{{ number_format($bruto, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td colspan="9" class="py-1.5 px-3 text-right font-bold text-rose-600">POTONGAN</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-bold text-rose-600">- {{ number_format((int) $penjualan->potongan, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td colspan="9" class="py-1.5 px-3 text-right font-bold text-rose-600">POTONGAN ISTIMEWA</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-bold text-rose-600">- {{ number_format((int) $penjualan->potongan_istimewa, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td colspan="9" class="py-1.5 px-3 text-right font-bold text-rose-600">PENYESUAIAN</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-bold text-rose-600">- {{ number_format((int) $penjualan->penyesuaian, 0, ',', '.') }}</td>
                        </tr>
                        <tr class="border-t border-slate-200/80">
                            <td colspan="9" class="py-1.5 px-3 text-right font-bold text-slate-700">TOTAL</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-bold text-slate-900">{{ number_format($totalDpp, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td colspan="9" class="py-1.5 px-3 text-right font-bold text-slate-600">PPN</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-bold text-slate-800">{{ number_format((int) $penjualan->ppn, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td colspan="9" class="py-1.5 px-3 text-right font-bold text-amber-600">RETUR</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-bold text-amber-600">- {{ number_format($returPotongFaktur, 0, ',', '.') }}</td>
                        </tr>
                        <tr class="border-t border-slate-200">
                            <td colspan="9" class="py-2 px-3 text-right font-black text-slate-800">GRAND TOTAL</td>
                            <td class="py-2 px-3 text-right font-mono-num font-black text-slate-900">Rp {{ number_format($netto, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td colspan="9" class="py-1.5 px-3 text-right font-bold text-emerald-700">JUMLAH BAYAR</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-bold text-emerald-700">Rp {{ number_format($totalBayar, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td colspan="9" class="py-1.5 px-3 text-right font-bold text-slate-700">SISA BAYAR</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-bold {{ $sisaTagihan > 0 ? 'text-rose-600' : 'text-emerald-600' }}">Rp {{ number_format($netto - $totalBayar, 0, ',', '.') }}</td>
                        </tr>
                        @php
                            if ($penjualan->status_batal === '1') {
                                $statusBg = 'bg-rose-600 text-white';
                                $statusKet = 'FAKTUR BATAL';
                            } elseif ($totalBayar == $netto) {
                                $statusBg = 'bg-emerald-600 text-white';
                                $statusKet = 'LUNAS';
                            } elseif ($totalBayar > $netto) {
                                $statusBg = 'bg-sky-600 text-white';
                                $statusKet = 'LEBIH BAYAR';
                            } else {
                                $statusBg = 'bg-rose-600 text-white';
                                $statusKet = 'BELUM LUNAS';
                            }
                        @endphp
                        <tr>
                            <td colspan="10" class="py-2 px-3 text-center font-black tracking-wider text-xs {{ $statusBg }}">
                                {{ $statusKet }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- 4B. DATA RETUR -->
        <div class="rounded-xl bg-white border border-slate-200/80 shadow-2xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                            <th colspan="11" class="px-3.5 py-2">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5 text-white/80"></i>
                                        <span class="text-xs font-bold">Data Retur</span>
                                    </div>
                                    <span class="text-[11px] font-semibold text-white/80 font-mono-num">{{ $returs->count() }} Item</span>
                                </div>
                            </th>
                        </tr>
                        <tr class="text-[11px] font-bold uppercase tracking-wider text-white/95" style="background-color: {{ $themeColor2 }};">
                            <th class="py-2 px-3">Tanggal</th>
                            <th class="py-2 px-3">Kode</th>
                            <th class="py-2 px-3">Nama Produk</th>
                            <th class="py-2 px-3 text-center">Jenis</th>
                            <th class="py-2 px-3 text-center">Dus</th>
                            <th class="py-2 px-3 text-right">Harga</th>
                            <th class="py-2 px-3 text-center">Pack</th>
                            <th class="py-2 px-3 text-right">Harga</th>
                            <th class="py-2 px-3 text-center">Pcs</th>
                            <th class="py-2 px-3 text-right">Harga</th>
                            <th class="py-2 px-3 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($returs as $r)
                            @php
                                $rIsiDus = max(1, (int) ($r->isi_pcs_dus ?? 1));
                                $rIsiPack = (int) ($r->isi_pcs_pack ?? 0);
                                $rSisa = (int) $r->jumlah;
                                $rDus = intdiv($rSisa, $rIsiDus);
                                $rSisa = $rSisa % $rIsiDus;
                                $rPack = $rIsiPack > 0 ? intdiv($rSisa, $rIsiPack) : 0;
                                $rPcs = $rIsiPack > 0 ? ($rSisa % $rIsiPack) : $rSisa;
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-1.5 px-3 font-mono-num text-slate-600">{{ date('d-m-y', strtotime($r->tanggal)) }}</td>
                                <td class="py-1.5 px-3 font-mono-num font-bold text-slate-700">{{ $r->kode_produk }}</td>
                                <td class="py-1.5 px-3 font-bold text-slate-800">{{ $r->nama_produk }}</td>
                                <td class="py-1.5 px-3 text-center">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold {{ $r->jenis_retur === 'GB' ? 'bg-amber-50 text-amber-700' : 'bg-rose-50 text-rose-700' }}">
                                        {{ $r->jenis_retur }}
                                    </span>
                                </td>
                                <td class="py-1.5 px-3 text-center font-mono-num font-bold text-slate-700">{{ $rDus }}</td>
                                <td class="py-1.5 px-3 text-right font-mono-num text-slate-600">{{ number_format((int) $r->harga_dus, 0, ',', '.') }}</td>
                                <td class="py-1.5 px-3 text-center font-mono-num font-bold text-slate-700">{{ $rPack }}</td>
                                <td class="py-1.5 px-3 text-right font-mono-num text-slate-600">{{ number_format((int) $r->harga_pack, 0, ',', '.') }}</td>
                                <td class="py-1.5 px-3 text-center font-mono-num font-bold text-slate-700">{{ $rPcs }}</td>
                                <td class="py-1.5 px-3 text-right font-mono-num text-slate-600">{{ number_format((int) $r->harga_pcs, 0, ',', '.') }}</td>
                                <td class="py-1.5 px-3 text-right font-mono-num font-bold text-slate-900">{{ number_format((int) $r->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="py-6 text-center text-slate-400 text-xs">Tidak ada data retur.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="bg-slate-50 border-t border-slate-200 text-xs">
                        <tr>
                            <td colspan="10" class="py-1.5 px-3 text-right font-bold text-slate-600">TOTAL</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-bold text-slate-900">{{ number_format($totalRetur, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td colspan="10" class="py-1.5 px-3 text-right font-bold text-amber-600">GANTI BARANG</td>
                            <td class="py-1.5 px-3 text-right font-mono-num font-bold text-amber-600">{{ number_format($totalReturGb, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td colspan="10" class="py-2 px-3 text-right font-black text-rose-600">POTONG FAKTUR</td>
                            <td class="py-2 px-3 text-right font-mono-num font-black text-rose-600">{{ number_format($returPotongFaktur, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- 5. HISTORI PEMBAYARAN -->
        <div class="rounded-xl bg-white border border-slate-200/80 shadow-2xs overflow-hidden">
            <div class="px-3.5 py-2.5 flex items-center justify-between border-b border-slate-200/80 bg-slate-50/70">
                <div class="flex items-center gap-2">
                    <i data-lucide="wallet" class="w-4 h-4" style="color: {{ $themeColor1 }};"></i>
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-800">Histori Pembayaran</h2>
                </div>
                @if ($penjualan->status_batal !== '1')
                    <button type="button"
                            @click="openBayarModal()"
                            style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                            class="inline-flex items-center gap-1.5 h-[32px] px-3.5 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        <span>Input Pembayaran</span>
                    </button>
                @endif
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="text-[11px] font-bold uppercase tracking-wider text-white/95" style="background-color: {{ $themeColor2 }};">
                            <th class="py-2 px-3">No. Bukti</th>
                            <th class="py-2 px-3">Tanggal</th>
                            <th class="py-2 px-3">Jenis Bayar</th>
                            <th class="py-2 px-3 text-right">Jumlah</th>
                            <th class="py-2 px-3">Keterangan</th>
                            <th class="py-2 px-3">Salesman</th>
                            <th class="py-2 px-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($historiBayar as $hb)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-1.5 px-3 font-mono-num font-bold text-slate-800">{{ $hb->no_bukti }}</td>
                                <td class="py-1.5 px-3 font-mono-num text-slate-600">{{ $hb->tanggal }}</td>
                                <td class="py-1.5 px-3 font-semibold text-slate-700">{{ $jenisBayarMap[$hb->jenis_bayar] ?? $hb->jenis_bayar }}</td>
                                <td class="py-1.5 px-3 text-right font-mono-num font-bold text-emerald-700">Rp {{ number_format((int) $hb->jumlah, 0, ',', '.') }}</td>
                                <td class="py-1.5 px-3 text-slate-600">{{ $hb->keterangan ?: '-' }}</td>
                                <td class="py-1.5 px-3 text-slate-700">{{ $hb->nama_salesman ?? $hb->kode_salesman }}</td>
                                <td class="py-1.5 px-3 text-center">
                                    <form method="POST"
                                          action="{{ route('penjualan.pembayaran.destroy', $hb->no_bukti) }}"
                                          class="inline-flex m-0 p-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                                onclick="confirmDeleteBayar(this.closest('form'), @js($hb->no_bukti))"
                                                title="Hapus Pembayaran"
                                                class="w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 inline-flex items-center justify-center transition cursor-pointer">
                                            <i data-lucide="trash-2" class="w-3 h-3"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-6 text-center text-slate-400 text-xs">Belum ada histori pembayaran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="bg-slate-50 border-t border-slate-200 text-xs">
                        <tr>
                            <td colspan="3" class="py-2 px-3 text-right font-bold uppercase text-slate-600">Total Pembayaran</td>
                            <td class="py-2 px-3 text-right font-mono-num font-black text-emerald-700">Rp {{ number_format($totalBayar, 0, ',', '.') }}</td>
                            <td colspan="3"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- MODAL INPUT PEMBAYARAN -->
        <div x-show="bayarOpen"
             x-cloak
             style="display: none;"
             class="fixed inset-0 z-50 overflow-y-auto"
             role="dialog"
             aria-modal="true">
            <div @click="bounceModal()" class="fixed inset-0 bg-slate-900/55 backdrop-blur-xs"></div>
            <div class="flex min-h-full items-center justify-center p-4" @click.self="bounceModal()">
                <div :class="{ 'scale-[1.015] shadow-2xl': isBouncing }"
                     class="relative w-full max-w-md rounded-xl bg-white shadow-xl border border-slate-200/80 overflow-hidden transition-all duration-150">
                    <div class="px-5 py-3.5 border-b border-slate-200/80 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2">
                            <i data-lucide="wallet" class="w-4 h-4" style="color: {{ $themeColor1 }};"></i>
                            <h3 class="text-sm font-bold text-slate-900">Input Pembayaran</h3>
                        </div>
                        <button type="button" @click="bayarOpen = false" class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center cursor-pointer">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>
                    <form method="POST"
                          action="{{ route('penjualan.pembayaran.store', $penjualan->no_faktur) }}"
                          @submit="handleBayarSubmit($event)"
                          novalidate
                          class="p-5 space-y-3">
                        @csrf

                        <div class="rounded-lg bg-blue-50 border border-blue-200/80 px-3.5 py-2.5 flex items-center justify-between">
                            <div class="flex items-center gap-2 text-blue-700">
                                <i data-lucide="info" class="w-4 h-4 shrink-0"></i>
                                <span class="text-xs font-bold uppercase tracking-wider">Sisa Bayar</span>
                            </div>
                            <span class="text-sm font-black font-mono-num text-blue-800">Rp {{ number_format($sisaTagihan, 0, ',', '.') }}</span>
                        </div>

                        <div>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                    <i data-lucide="calendar" class="w-4 h-4"></i>
                                </div>
                                <input type="text"
                                       id="bayar_tanggal"
                                       name="tanggal"
                                       x-model="bayar.tanggal"
                                       placeholder="Tanggal Pembayaran *"
                                       readonly
                                       :class="bayarErrors.tanggal ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="flatpickr-date w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border bg-white text-slate-800 cursor-pointer focus:outline-hidden focus:ring-2">
                            </div>
                            <template x-if="bayarErrors.tanggal">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="bayarErrors.tanggal"></p>
                            </template>
                        </div>

                        <div>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-xs font-bold text-slate-400">Rp</span>
                                <input type="text"
                                       inputmode="numeric"
                                       id="bayar_jumlah"
                                       :value="bayar.jumlahDisplay"
                                       @input="onBayarJumlahInput($event)"
                                       placeholder="Jumlah Bayar *"
                                       :class="bayarErrors.jumlah ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="w-full h-[36px] pl-9 pr-3 text-right text-xs font-bold font-mono-num rounded-lg border bg-white text-slate-800 focus:outline-hidden focus:ring-2">
                                <input type="hidden" name="jumlah" :value="bayar.jumlah">
                            </div>
                            <template x-if="bayarErrors.jumlah">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="bayarErrors.jumlah"></p>
                            </template>
                        </div>

                        <div>
                            <select id="bayar_jenis"
                                    name="jenis_bayar"
                                    x-model="bayar.jenis_bayar"
                                    :class="bayarErrors.jenis_bayar ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                    class="w-full h-[36px] px-3 text-xs font-semibold rounded-lg border bg-white text-slate-800 focus:outline-hidden focus:ring-2">
                                <option value="TN">CASH / TUNAI (TN)</option>
                                <option value="TR">TRANSFER (TR)</option>
                                <option value="TT">TITIPAN (TT)</option>
                                <option value="VC">VOUCHER (VC)</option>
                            </select>
                        </div>

                        <div>
                            <select id="bayar_salesman"
                                    name="kode_salesman"
                                    x-model="bayar.kode_salesman"
                                    :class="bayarErrors.kode_salesman ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                    class="w-full h-[36px] px-3 text-xs font-semibold rounded-lg border bg-white text-slate-800 focus:outline-hidden focus:ring-2">
                                <option value="">-- Salesman Penagih * --</option>
                                @foreach ($salesmen as $s)
                                    <option value="{{ $s->kode_salesman }}">{{ $s->nama_salesman }} ({{ $s->kode_cabang }})</option>
                                @endforeach
                            </select>
                            <template x-if="bayarErrors.kode_salesman">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="bayarErrors.kode_salesman"></p>
                            </template>
                        </div>

                        <div>
                            <textarea name="keterangan"
                                      rows="2"
                                      x-model="bayar.keterangan"
                                      placeholder="Keterangan pembayaran (opsional)"
                                      class="w-full px-3 py-2 text-xs font-semibold rounded-lg border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]"></textarea>
                        </div>

                        <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                            <button type="button" @click="bayarOpen = false" class="h-[34px] px-4 rounded-lg border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 cursor-pointer">Batal</button>
                            <button type="submit"
                                    :disabled="isSubmitting"
                                    style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                                    class="h-[34px] px-4 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 cursor-pointer">
                                <span x-show="!isSubmitting">Simpan Pembayaran</span>
                                <span x-show="isSubmitting">Menyimpan...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- MODAL BATAL FAKTUR -->
        <div x-show="batalOpen"
             x-cloak
             style="display: none;"
             class="fixed inset-0 z-50 overflow-y-auto"
             role="dialog"
             aria-modal="true">
            <div class="fixed inset-0 bg-slate-900/55 backdrop-blur-xs"></div>
            <div class="flex min-h-full items-center justify-center p-4">
                <div class="relative w-full max-w-md rounded-xl bg-white shadow-xl border border-slate-200/80 overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-slate-200/80 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2">
                            <i data-lucide="ban" class="w-4 h-4 text-rose-600"></i>
                            <h3 class="text-sm font-bold text-slate-900">Batalkan Faktur {{ $penjualan->no_faktur }}</h3>
                        </div>
                        <button type="button" @click="batalOpen = false" class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center cursor-pointer">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>
                    <form method="POST"
                          action="{{ route('penjualan.batalfaktur', $penjualan->no_faktur) }}"
                          @submit="if (!keterangan.trim()) { $event.preventDefault(); batalError = 'Alasan faktur dibatalkan wajib diisi.'; $nextTick(() => $refs.ketInput.focus()); } else { isSubmitting = true; }"
                          novalidate
                          class="p-5 space-y-3">
                        @csrf
                        @method('PUT')
                        <div class="text-xs text-slate-600 bg-rose-50/70 border border-rose-200/70 rounded-lg p-3">
                            Faktur <strong class="font-mono-num">{{ $penjualan->no_faktur }}</strong> ({{ $penjualan->pelanggan->nama_pelanggan ?? $penjualan->kode_pelanggan }}) akan ditandai sebagai <strong>Faktur Batal</strong>.
                        </div>
                        <div>
                            <textarea name="keterangan"
                                      x-ref="ketInput"
                                      x-model="keterangan"
                                      rows="3"
                                      placeholder="Alasan faktur dibatalkan *"
                                      class="w-full px-3 py-2 text-xs font-semibold rounded-lg border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500"></textarea>
                            <template x-if="batalError">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                    <span x-text="batalError"></span>
                                </p>
                            </template>
                        </div>
                        <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                            <button type="button" @click="batalOpen = false" class="h-[34px] px-4 rounded-lg border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 cursor-pointer">Batal</button>
                            <button type="submit" :disabled="isSubmitting" class="h-[34px] px-4 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold cursor-pointer">
                                <span x-show="!isSubmitting">Ubah Ke Faktur Batal</span>
                                <span x-show="isSubmitting">Memproses...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (window.flatpickr) {
                flatpickr('.flatpickr-date', { dateFormat: 'Y-m-d', allowInput: false });
            }
        });

        function confirmDeleteBayar(form, noBukti) {
            Swal.fire({
                title: 'Hapus Pembayaran?',
                text: `Bukti pembayaran ${noBukti} akan dihapus permanen.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                buttonsStyling: false,
                customClass: {
                    popup: 'v2-delete-modal rounded-xl',
                    confirmButton: 'inline-flex items-center justify-center h-[34px] px-4 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition shadow-xs cursor-pointer',
                    cancelButton: 'inline-flex items-center justify-center h-[34px] px-4 rounded-lg border border-slate-200 bg-white text-slate-700 text-xs font-bold hover:bg-slate-50 transition shadow-2xs cursor-pointer mr-2'
                }
            }).then((result) => {
                if (result.isConfirmed) form.submit();
            });
        }

        function penjualanShow(sisaTagihan, defaultSalesman, defaultKet) {
            return {
                batalOpen: false,
                bayarOpen: false,
                isBouncing: false,
                isSubmitting: false,
                keterangan: defaultKet || '',
                batalError: '',
                bayar: {
                    tanggal: '{{ now()->toDateString() }}',
                    jumlah: sisaTagihan > 0 ? sisaTagihan : 0,
                    jumlahDisplay: sisaTagihan > 0 ? new Intl.NumberFormat('id-ID').format(sisaTagihan) : '',
                    jenis_bayar: 'TN',
                    kode_salesman: defaultSalesman || '',
                    keterangan: '',
                },
                bayarErrors: {},

                onBayarJumlahInput(e) {
                    const raw = String(e.target.value || '').replace(/\D/g, '');
                    const num = raw ? parseInt(raw, 10) : 0;
                    this.bayar.jumlah = num;
                    this.bayar.jumlahDisplay = num > 0 ? new Intl.NumberFormat('id-ID').format(num) : '';
                    e.target.value = this.bayar.jumlahDisplay;
                    if (num > sisaTagihan) {
                        this.bayarErrors.jumlah = 'Jumlah bayar tidak boleh melebihi sisa bayar (Rp ' + new Intl.NumberFormat('id-ID').format(sisaTagihan) + ').';
                    } else {
                        delete this.bayarErrors.jumlah;
                    }
                },

                bounceModal() {
                    this.isBouncing = true;
                    setTimeout(() => { this.isBouncing = false; }, 150);
                },

                openBayarModal() {
                    this.isSubmitting = false;
                    this.bayarErrors = {};
                    this.bayarOpen = true;
                    this.$nextTick(() => {
                        if (window.lucide) window.lucide.createIcons();
                        document.getElementById('bayar_jumlah')?.focus();
                    });
                },

                handleBayarSubmit(event) {
                    this.bayarErrors = {};
                    if (!this.bayar.tanggal) this.bayarErrors.tanggal = 'Tanggal pembayaran wajib diisi.';
                    if (!this.bayar.jumlah || Number(this.bayar.jumlah) < 1) {
                        this.bayarErrors.jumlah = 'Jumlah pembayaran minimal 1.';
                    } else if (Number(this.bayar.jumlah) > sisaTagihan) {
                        this.bayarErrors.jumlah = 'Jumlah bayar tidak boleh melebihi sisa bayar (Rp ' + new Intl.NumberFormat('id-ID').format(sisaTagihan) + ').';
                    }
                    if (!this.bayar.kode_salesman) this.bayarErrors.kode_salesman = 'Silahkan pilih salesman penagih.';

                    if (Object.keys(this.bayarErrors).length > 0) {
                        event.preventDefault();
                        const first = Object.keys(this.bayarErrors)[0];
                        const map = { tanggal: 'bayar_tanggal', jumlah: 'bayar_jumlah', kode_salesman: 'bayar_salesman' };
                        this.$nextTick(() => document.getElementById(map[first])?.focus());
                        return;
                    }
                    this.isSubmitting = true;
                }
            };
        }
    </script>
    @endpush
</x-app-layout>
