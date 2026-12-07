@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#2563eb';
    $themeColor2 = $general_setting->theme_color_2 ?? '#1d4ed8';

    $pelangganData = $pelanggans->map(function ($p) {
        return [
            'kode_pelanggan' => $p->kode_pelanggan,
            'nama_pelanggan' => $p->nama_pelanggan,
            'alamat_pelanggan' => $p->alamat_pelanggan ?? '-',
            'no_hp_pelanggan' => $p->no_hp_pelanggan ?? '-',
            'kode_cabang' => $p->kode_cabang ?? ($p->salesman->kode_cabang ?? ''),
            'nama_cabang' => $p->cabang->nama_cabang ?? '',
            'kode_salesman' => $p->kode_salesman ?? '',
            'nama_salesman' => $p->salesman->nama_salesman ?? '',
            'limit_pelanggan' => (int) ($p->limit_pelanggan ?? 0),
        ];
    })->values()->all();

    $hargaData = $hargas->map(function ($h) {
        return [
            'kode_harga' => $h->kode_harga,
            'kode_produk' => $h->kode_produk,
            'nama_produk' => $h->produk->nama_produk ?? $h->kode_produk,
            'kode_cabang' => $h->kode_cabang,
            'kode_kategori_salesman' => $h->kode_kategori_salesman ?? '',
            'harga_dus' => (int) $h->harga_dus,
            'harga_pack' => (int) $h->harga_pack,
            'harga_pcs' => (int) $h->harga_pcs,
            'isi_pcs_dus' => (int) ($h->produk->isi_pcs_dus ?? 1),
            'isi_pcs_pack' => (int) ($h->produk->isi_pcs_pack ?? 0),
        ];
    })->values()->all();

    $initialPelanggan = [
        'kode_pelanggan' => $penjualan->kode_pelanggan,
        'nama_pelanggan' => $penjualan->pelanggan->nama_pelanggan ?? $penjualan->kode_pelanggan,
        'alamat_pelanggan' => $penjualan->pelanggan->alamat_toko ?? ($penjualan->pelanggan->alamat_pelanggan ?? '-'),
        'no_hp_pelanggan' => $penjualan->pelanggan->no_hp_pelanggan ?? '-',
        'kode_cabang' => $penjualan->salesman->kode_cabang ?? ($penjualan->pelanggan->kode_cabang ?? ''),
        'nama_cabang' => $penjualan->salesman->cabang->nama_cabang ?? ($penjualan->pelanggan->cabang->nama_cabang ?? ''),
        'limit_pelanggan' => (int) ($penjualan->pelanggan->limit_pelanggan ?? 0),
    ];

    $initialItems = $penjualan->details->map(function ($d) {
        $isiDus = max(1, (int) ($d->harga->produk->isi_pcs_dus ?? 1));
        $isiPack = (int) ($d->harga->produk->isi_pcs_pack ?? 0);
        $sisa = (int) $d->jumlah;
        $dus = intdiv($sisa, $isiDus);
        $sisa = $sisa % $isiDus;
        $pack = $isiPack > 0 ? intdiv($sisa, $isiPack) : 0;
        $pcs = $isiPack > 0 ? ($sisa % $isiPack) : $sisa;
        $kodeProduk = $d->harga->kode_produk ?? $d->kode_harga;
        $namaProduk = $d->harga->produk->nama_produk ?? $d->kode_harga;

        return [
            'kode_harga' => $d->kode_harga,
            'kode_produk' => $kodeProduk,
            'nama_produk' => $kodeProduk.' - '.$namaProduk,
            'dus' => $dus,
            'pack' => $pack,
            'pcs' => $pcs,
            'harga_dus' => (int) $d->harga_dus,
            'harga_pack' => (int) $d->harga_pack,
            'harga_pcs' => (int) $d->harga_pcs,
            'subtotal' => (int) $d->subtotal,
            'status_promosi' => $d->status_promosi === '1',
        ];
    })->values()->all();
@endphp

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endpush

<x-app-layout>
    <x-slot:title>Edit Penjualan - {{ $penjualan->no_faktur }}</x-slot:title>

    <div x-data="penjualanEdit()"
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
                    <span class="font-bold" style="color: {{ $themeColor1 }};">Edit {{ $penjualan->no_faktur }}</span>
                </div>
                <h1 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">Edit Penjualan {{ $penjualan->no_faktur }}</h1>
                <p class="text-xs text-slate-500">Perbarui data faktur penjualan, pelanggan, item produk, potongan, dan metode pembayaran.</p>
            </div>

            <div class="shrink-0">
                <a href="{{ route('penjualan.index') }}"
                   class="inline-flex items-center justify-center gap-1.5 h-[34px] px-4 rounded-lg border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 text-xs font-bold shadow-2xs transition whitespace-nowrap">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                    <span>Kembali</span>
                </a>
            </div>
        </div>

        @if ($errors->any())
            <div class="rounded-xl bg-rose-50 border border-rose-200 p-3 text-xs text-rose-700 space-y-1">
                <div class="font-bold flex items-center gap-1.5">
                    <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                    <span>Periksa kembali isian form:</span>
                </div>
                <ul class="list-disc pl-5 space-y-0.5">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('penjualan.update', $penjualan->no_faktur) }}"
              method="POST"
              id="formPenjualanEdit"
              @submit="handleSubmit($event)"
              novalidate
              class="space-y-3.5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-3.5">

                <!-- BLOCK 1: Header Info (Top Left - 4 Cols) -->
                <div class="lg:col-span-4">
                    <div class="bg-white rounded-xl shadow-2xs border border-slate-200/80 p-4 h-full space-y-3">
                        <div class="flex items-center gap-1.5 pb-2 border-b border-slate-100">
                            <i data-lucide="file-text" class="w-3.5 h-3.5" style="color: {{ $themeColor1 }};"></i>
                            <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Informasi Faktur</h2>
                        </div>

                        <!-- No Faktur (Readonly) -->
                        <div>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                    <i data-lucide="hash" class="w-4 h-4"></i>
                                </div>
                                <input type="text"
                                       id="no_faktur"
                                       value="{{ $penjualan->no_faktur }}"
                                       readonly
                                       class="w-full h-[36px] pl-9 pr-3 text-xs font-bold font-mono-num uppercase rounded-lg border border-slate-200 bg-slate-50 text-slate-600 cursor-not-allowed">
                            </div>
                        </div>

                        <!-- Tanggal -->
                        <div>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10"
                                     :class="(touched.tanggal && errors.tanggal) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="calendar" class="w-4 h-4"></i>
                                </div>
                                <input type="text"
                                       name="tanggal"
                                       id="tanggal"
                                       x-model="form.tanggal"
                                       @change="validateField('tanggal')"
                                       placeholder="Tanggal Faktur *"
                                       readonly
                                       :class="(touched.tanggal && errors.tanggal) ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="flatpickr-date w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border bg-white text-slate-800 focus:outline-hidden focus:ring-2 transition cursor-pointer">
                            </div>
                            <template x-if="touched.tanggal && errors.tanggal">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                    <span x-text="errors.tanggal"></span>
                                </p>
                            </template>
                        </div>

                        <!-- Pelanggan -->
                        <div>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10"
                                     :class="(touched.kode_pelanggan && errors.kode_pelanggan) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="user" class="w-4 h-4"></i>
                                </div>
                                <input type="text"
                                       id="nama_pelanggan_display"
                                       x-model="selectedPelanggan.nama_pelanggan"
                                       @click="openPelangganModal()"
                                       placeholder="Pilih Pelanggan *"
                                       readonly
                                       :class="(touched.kode_pelanggan && errors.kode_pelanggan) ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border bg-slate-50/70 hover:bg-slate-100/70 text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 transition cursor-pointer">
                                <button type="button"
                                        @click="openPelangganModal()"
                                        title="Cari Pelanggan"
                                        class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer">
                                    <i data-lucide="search" class="w-3.5 h-3.5"></i>
                                </button>
                                <input type="hidden" name="kode_pelanggan" id="kode_pelanggan" x-model="form.kode_pelanggan">
                            </div>
                            <template x-if="touched.kode_pelanggan && errors.kode_pelanggan">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                    <span x-text="errors.kode_pelanggan"></span>
                                </p>
                            </template>
                        </div>

                        <!-- Salesman -->
                        <div>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10"
                                     :class="(touched.kode_salesman && errors.kode_salesman) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="user-check" class="w-4 h-4"></i>
                                </div>
                                <select name="kode_salesman"
                                        id="kode_salesman"
                                        x-model="form.kode_salesman"
                                        @change="validateField('kode_salesman')"
                                        :class="(touched.kode_salesman && errors.kode_salesman) ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                        class="w-full h-[36px] pl-9 pr-7 text-xs font-semibold rounded-lg border bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 transition">
                                    <option value="">-- Pilih Salesman * --</option>
                                    @foreach ($salesmen as $s)
                                        <option value="{{ $s->kode_salesman }}">{{ $s->nama_salesman }} ({{ $s->kode_cabang }})</option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                    <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                </div>
                            </div>
                            <template x-if="touched.kode_salesman && errors.kode_salesman">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                    <span x-text="errors.kode_salesman"></span>
                                </p>
                            </template>
                        </div>

                        <!-- Keterangan -->
                        <div>
                            <textarea name="keterangan"
                                      id="keterangan"
                                      rows="2"
                                      x-model="form.keterangan"
                                      placeholder="Keterangan transaksi (opsional)"
                                      class="w-full px-3 py-2 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition resize-none"></textarea>
                        </div>
                    </div>
                </div>

                <!-- BLOCK 2: Grand Total & Status Pelanggan (Top Right - 8 Cols) -->
                <div class="lg:col-span-8 flex flex-col gap-3.5">
                    <!-- Top Half: Grand Total -->
                    <div class="rounded-xl shadow-xs p-5 relative overflow-hidden text-center flex-1 flex flex-col justify-center text-white"
                         style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});">
                        <div class="absolute -right-6 -top-6 text-white/[0.12] rotate-12 pointer-events-none">
                            <i data-lucide="shopping-cart" class="w-40 h-40"></i>
                        </div>
                        <p class="text-white/75 text-[11px] font-bold uppercase tracking-wider mb-1 relative z-10">Total Bayar</p>
                        <h2 class="text-4xl md:text-5xl font-black text-white tracking-tight font-mono-num relative z-10"
                            x-text="'Rp ' + formatNumber(grandTotal)">Rp 0</h2>
                        <div class="mt-2 flex items-center justify-center gap-4 text-[11px] font-semibold text-white/80 relative z-10 font-mono-num">
                            <span>Subtotal: <strong x-text="'Rp ' + formatNumber(subtotal)">Rp 0</strong></span>
                            <span>•</span>
                            <span>Potongan: <strong x-text="'Rp ' + formatNumber(totalPotongan)">Rp 0</strong></span>
                        </div>
                    </div>

                    <!-- Bottom Half: Info Pelanggan -->
                    <div class="bg-white rounded-xl shadow-2xs border border-slate-200/80 p-4 flex-1 flex flex-col justify-center">
                        <div class="flex items-center justify-between pb-2 mb-3 border-b border-slate-100">
                            <div class="flex items-center gap-1.5">
                                <i data-lucide="store" class="w-3.5 h-3.5" style="color: {{ $themeColor1 }};"></i>
                                <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Detail Pelanggan</h3>
                            </div>
                            <span x-show="selectedPelanggan.kode_pelanggan"
                                  class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold font-mono-num bg-blue-50 text-blue-700"
                                  x-text="selectedPelanggan.kode_pelanggan"></span>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                            <div>
                                <p class="text-[10px] font-bold uppercase text-slate-400">Cabang</p>
                                <p class="text-xs font-bold text-slate-800 mt-0.5"
                                   x-text="selectedPelanggan.kode_cabang ? (selectedPelanggan.kode_cabang + (selectedPelanggan.nama_cabang ? ' - ' + selectedPelanggan.nama_cabang : '')) : '-'"></p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold uppercase text-slate-400">No. HP</p>
                                <p class="text-xs font-bold text-slate-800 font-mono-num mt-0.5"
                                   x-text="selectedPelanggan.no_hp_pelanggan || '-'"></p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold uppercase text-slate-400">Limit Kredit</p>
                                <p class="text-xs font-bold text-slate-800 font-mono-num mt-0.5"
                                   x-text="selectedPelanggan.limit_pelanggan ? ('Rp ' + formatNumber(selectedPelanggan.limit_pelanggan)) : '-'"></p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold uppercase text-slate-400">Total Item</p>
                                <p class="text-xs font-bold text-slate-800 font-mono-num mt-0.5">
                                    <span x-text="items.length">0</span> Produk
                                </p>
                            </div>
                            <div class="col-span-2 sm:col-span-4">
                                <p class="text-[10px] font-bold uppercase text-slate-400">Alamat</p>
                                <p class="text-xs font-medium text-slate-600 mt-0.5 truncate"
                                   x-text="selectedPelanggan.alamat_pelanggan || '-'"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- BLOCK 3: Workspace Produk & Tabel Item -->
            <div class="space-y-3.5">

                <!-- Input Produk -->
                <div class="bg-white rounded-xl shadow-2xs border border-slate-200/80 p-3.5 space-y-2.5">
                    <div class="flex flex-col lg:flex-row gap-2.5 items-stretch lg:items-center">
                        <!-- Product Selector -->
                        <div class="flex-1">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                    <i data-lucide="package" class="w-4 h-4"></i>
                                </div>
                                <input type="text"
                                       id="nama_produk_display"
                                       x-model="draft.nama_produk"
                                       @click="openProdukModal()"
                                       placeholder="Klik untuk pilih produk & harga..."
                                       readonly
                                       class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border border-slate-200 bg-slate-50/70 hover:bg-slate-100/70 text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition cursor-pointer">
                                <button type="button"
                                        @click="openProdukModal()"
                                        title="Cari Produk"
                                        class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer">
                                    <i data-lucide="search" class="w-3.5 h-3.5"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Dus -->
                        <div class="w-full lg:w-[130px] relative">
                            <span class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-[10px] font-bold text-slate-400">Dus</span>
                            <input type="number"
                                   min="0"
                                   x-model.number="draft.dus"
                                   placeholder="0"
                                   :title="draft.kode_harga ? ('Harga Dus: Rp ' + formatNumber(draft.harga_dus)) : 'Qty Dus'"
                                   class="w-full h-[36px] pl-10 pr-2.5 text-right text-xs font-bold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-300 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                        </div>

                        <!-- Pack -->
                        <div class="w-full lg:w-[130px] relative">
                            <span class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-[10px] font-bold text-slate-400">Pack</span>
                            <input type="number"
                                   min="0"
                                   x-model.number="draft.pack"
                                   placeholder="0"
                                   :title="draft.kode_harga ? ('Harga Pack: Rp ' + formatNumber(draft.harga_pack)) : 'Qty Pack'"
                                   class="w-full h-[36px] pl-11 pr-2.5 text-right text-xs font-bold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-300 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                        </div>

                        <!-- Pcs -->
                        <div class="w-full lg:w-[130px] relative">
                            <span class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-[10px] font-bold text-slate-400">Pcs</span>
                            <input type="number"
                                   min="0"
                                   x-model.number="draft.pcs"
                                   placeholder="0"
                                   :title="draft.kode_harga ? ('Harga Pcs: Rp ' + formatNumber(draft.harga_pcs)) : 'Qty Pcs'"
                                   class="w-full h-[36px] pl-10 pr-2.5 text-right text-xs font-bold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-300 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                        </div>

                        <!-- Promosi -->
                        <div class="flex items-center px-1">
                            <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                                <input type="checkbox"
                                       x-model="draft.status_promosi"
                                       class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                <span class="text-xs font-bold text-slate-700">Promosi</span>
                            </label>
                        </div>

                        <!-- Tambah Button -->
                        <div class="shrink-0">
                            <button type="button"
                                    @click="addDraftProduct()"
                                    style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                                    class="w-full lg:w-auto inline-flex items-center justify-center gap-1.5 h-[36px] px-4 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer whitespace-nowrap">
                                <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                                <span>Tambah Produk</span>
                            </button>
                        </div>
                    </div>

                    <template x-if="draftError">
                        <p class="field-error-msg text-[11px] font-semibold text-rose-600 flex items-center gap-1">
                            <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            <span x-text="draftError"></span>
                        </p>
                    </template>
                </div>

                <!-- Table -->
                <div class="rounded-xl bg-white border border-slate-200/80 shadow-2xs overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse whitespace-nowrap">
                            <thead>
                                <tr class="text-white text-[11px] font-bold uppercase tracking-wider" style="background-color: {{ $themeColor1 }};">
                                    <th rowspan="2" class="py-2 px-3 border-r border-white/15">Kode</th>
                                    <th rowspan="2" class="py-2 px-3 border-r border-white/15 min-w-[200px]">Nama Barang</th>
                                    <th colspan="6" class="py-1.5 px-3 text-center border-b border-r border-white/15">Qty &amp; Harga</th>
                                    <th rowspan="2" class="py-2 px-3 text-right border-r border-white/15">Subtotal</th>
                                    <th rowspan="2" class="py-2 px-3 text-center">Aksi</th>
                                </tr>
                                <tr class="text-[10px] font-bold uppercase tracking-wider text-white/90" style="background-color: {{ $themeColor2 }};">
                                    <th class="py-1.5 px-2.5 text-center border-r border-white/15">Dus</th>
                                    <th class="py-1.5 px-2.5 text-right border-r border-white/15">Harga</th>
                                    <th class="py-1.5 px-2.5 text-center border-r border-white/15">Pack</th>
                                    <th class="py-1.5 px-2.5 text-right border-r border-white/15">Harga</th>
                                    <th class="py-1.5 px-2.5 text-center border-r border-white/15">Pcs</th>
                                    <th class="py-1.5 px-2.5 text-right border-r border-white/15">Harga</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs">
                                <template x-if="items.length === 0">
                                    <tr>
                                        <td colspan="10" class="py-8 text-center text-slate-400">
                                            <div class="flex flex-col items-center justify-center gap-1">
                                                <i data-lucide="package-open" class="w-7 h-7 text-slate-300"></i>
                                                <span class="text-xs font-semibold text-slate-500">Belum ada produk ditambahkan</span>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                                <template x-for="(item, idx) in items" :key="idx">
                                    <tr class="hover:bg-slate-50/80 transition-colors">
                                        <td class="py-1.5 px-3 font-mono-num font-bold text-slate-700">
                                            <span x-text="item.kode_produk"></span>
                                            <input type="hidden" :name="`items[${idx}][kode_harga]`" :value="item.kode_harga">
                                            <input type="hidden" :name="`items[${idx}][dus]`" :value="item.dus">
                                            <input type="hidden" :name="`items[${idx}][pack]`" :value="item.pack">
                                            <input type="hidden" :name="`items[${idx}][pcs]`" :value="item.pcs">
                                            <input type="hidden" :name="`items[${idx}][status_promosi]`" :value="item.status_promosi ? '1' : '0'">
                                        </td>
                                        <td class="py-1.5 px-3 font-bold text-slate-800">
                                            <span x-text="item.nama_produk"></span>
                                            <span x-show="item.status_promosi"
                                                  class="ml-1.5 inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-700">Promosi</span>
                                        </td>
                                        <td class="py-1.5 px-2.5 text-center font-mono-num font-bold text-slate-700" x-text="item.dus"></td>
                                        <td class="py-1.5 px-2.5 text-right font-mono-num text-slate-600" x-text="formatNumber(item.harga_dus)"></td>
                                        <td class="py-1.5 px-2.5 text-center font-mono-num font-bold text-slate-700" x-text="item.pack"></td>
                                        <td class="py-1.5 px-2.5 text-right font-mono-num text-slate-600" x-text="formatNumber(item.harga_pack)"></td>
                                        <td class="py-1.5 px-2.5 text-center font-mono-num font-bold text-slate-700" x-text="item.pcs"></td>
                                        <td class="py-1.5 px-2.5 text-right font-mono-num text-slate-600" x-text="formatNumber(item.harga_pcs)"></td>
                                        <td class="py-1.5 px-3 text-right font-mono-num font-bold text-slate-900" x-text="formatNumber(item.subtotal)"></td>
                                        <td class="py-1.5 px-3 text-center">
                                            <button type="button"
                                                    @click="removeItem(idx)"
                                                    title="Hapus Item"
                                                    class="w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 inline-flex items-center justify-center transition cursor-pointer">
                                                <i data-lucide="trash-2" class="w-3 h-3"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                            <tfoot class="bg-slate-50 border-t border-slate-200 text-xs">
                                <tr>
                                    <td colspan="8" class="py-2.5 px-3 text-right font-bold uppercase text-slate-600">Subtotal</td>
                                    <td class="py-2.5 px-3 text-right font-mono-num font-black text-slate-900" x-text="formatNumber(subtotal)">0</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <template x-if="touched.items && errors.items">
                        <div class="px-3.5 py-2 bg-rose-50 border-t border-rose-200">
                            <p class="field-error-msg text-[11px] font-semibold text-rose-600 flex items-center gap-1">
                                <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                <span x-text="errors.items"></span>
                            </p>
                        </div>
                    </template>
                </div>
            </div>

            <!-- BLOCK 4: Financial Summary (Bottom - 4 Cols) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3.5">
                <!-- Col 1: Potongan -->
                <div class="bg-white border border-slate-200/80 rounded-xl shadow-2xs overflow-hidden flex flex-col">
                    <div class="px-3.5 py-2.5 bg-slate-50 border-b border-slate-100 flex items-center gap-1.5">
                        <i data-lucide="percent" class="w-3.5 h-3.5 text-slate-500"></i>
                        <h3 class="text-xs font-bold uppercase text-slate-600">Potongan</h3>
                    </div>
                    <div class="p-3.5 space-y-2">
                        @foreach(['aida' => 'AIDA', 'swan' => 'SWAN', 'stick' => 'STICK', 'sambal' => 'SAMBAL'] as $key => $label)
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[10px] font-bold text-slate-400">{{ $label }}</span>
                                <input type="text"
                                       inputmode="numeric"
                                       id="potongan_{{ $key }}"
                                       placeholder="0"
                                       :value="form.potongan_{{ $key }} ? formatNumber(form.potongan_{{ $key }}) : ''"
                                       @input="onMoneyInput('potongan_{{ $key }}', $event)"
                                       class="w-full h-[34px] pl-16 pr-3 text-right text-xs font-bold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-300 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                <input type="hidden" name="potongan_{{ $key }}" :value="Number(form.potongan_{{ $key }}) || 0">
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Col 2: Potongan Istimewa -->
                <div class="bg-white border border-slate-200/80 rounded-xl shadow-2xs overflow-hidden flex flex-col">
                    <div class="px-3.5 py-2.5 bg-slate-50 border-b border-slate-100 flex items-center gap-1.5">
                        <i data-lucide="tag" class="w-3.5 h-3.5 text-slate-500"></i>
                        <h3 class="text-xs font-bold uppercase text-slate-600">Potongan Istimewa</h3>
                    </div>
                    <div class="p-3.5 space-y-2">
                        @foreach(['aida' => 'AIDA', 'swan' => 'SWAN', 'stick' => 'STICK'] as $key => $label)
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[10px] font-bold text-slate-400">{{ $label }}</span>
                                <input type="text"
                                       inputmode="numeric"
                                       id="potis_{{ $key }}"
                                       placeholder="0"
                                       :value="form.potis_{{ $key }} ? formatNumber(form.potis_{{ $key }}) : ''"
                                       @input="onMoneyInput('potis_{{ $key }}', $event)"
                                       class="w-full h-[34px] pl-16 pr-3 text-right text-xs font-bold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-300 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                <input type="hidden" name="potis_{{ $key }}" :value="Number(form.potis_{{ $key }}) || 0">
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Col 3: Penyesuaian -->
                <div class="bg-white border border-slate-200/80 rounded-xl shadow-2xs overflow-hidden flex flex-col">
                    <div class="px-3.5 py-2.5 bg-slate-50 border-b border-slate-100 flex items-center gap-1.5">
                        <i data-lucide="sliders-horizontal" class="w-3.5 h-3.5 text-slate-500"></i>
                        <h3 class="text-xs font-bold uppercase text-slate-600">Penyesuaian</h3>
                    </div>
                    <div class="p-3.5 space-y-2">
                        @foreach(['aida' => 'AIDA', 'swan' => 'SWAN', 'stick' => 'STICK'] as $key => $label)
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[10px] font-bold text-slate-400">{{ $label }}</span>
                                <input type="text"
                                       inputmode="numeric"
                                       id="peny_{{ $key }}"
                                       placeholder="0"
                                       :value="form.peny_{{ $key }} ? formatNumber(form.peny_{{ $key }}) : ''"
                                       @input="onMoneyInput('peny_{{ $key }}', $event)"
                                       class="w-full h-[34px] pl-16 pr-3 text-right text-xs font-bold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-300 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                <input type="hidden" name="peny_{{ $key }}" :value="Number(form.peny_{{ $key }}) || 0">
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Col 4: Pembayaran & Simpan -->
                <div class="bg-white rounded-xl border border-slate-200/80 shadow-2xs p-3.5 flex flex-col justify-between space-y-3">
                    <div class="space-y-2.5">
                        <div class="flex items-center gap-1.5 pb-2 border-b border-slate-100">
                            <i data-lucide="wallet" class="w-3.5 h-3.5" style="color: {{ $themeColor1 }};"></i>
                            <h3 class="text-xs font-bold uppercase text-slate-700">Pembayaran</h3>
                        </div>

                        <div class="relative">
                            <select name="jenis_transaksi"
                                    id="jenis_transaksi"
                                    x-model="form.jenis_transaksi"
                                    @change="onJenisTransaksiChange()"
                                    class="w-full h-[36px] px-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                <option value="T">TUNAI (T)</option>
                                <option value="K">KREDIT (K)</option>
                            </select>
                        </div>

                        <div class="relative">
                            <select name="jenis_bayar"
                                    id="jenis_bayar"
                                    x-model="form.jenis_bayar"
                                    class="w-full h-[36px] px-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                <option value="TN">CASH (TN)</option>
                                <option value="TR">TRANSFER (TR)</option>
                                <option value="KR">KREDIT (KR)</option>
                            </select>
                        </div>

                        <div x-show="form.jenis_transaksi === 'K'" x-cloak>
                            <input type="text"
                                   name="jatuh_tempo"
                                   id="jatuh_tempo"
                                   x-model="form.jatuh_tempo"
                                   placeholder="Jatuh Tempo"
                                   readonly
                                   class="flatpickr-date w-full h-[36px] px-3 text-xs font-semibold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                        </div>
                    </div>

                    <button type="submit"
                            :disabled="isSubmitting"
                            :class="{ 'opacity-75 cursor-not-allowed pointer-events-none': isSubmitting }"
                            style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                            class="w-full h-[38px] px-4 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition flex items-center justify-center gap-1.5 cursor-pointer">
                        <template x-if="!isSubmitting">
                            <span class="inline-flex items-center gap-1.5">
                                <i data-lucide="check" class="w-4 h-4"></i>
                                <span>Simpan Perubahan</span>
                            </span>
                        </template>
                        <template x-if="isSubmitting">
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="animate-spin h-4 w-4 text-white shrink-0 inline-block" viewBox="0 0 24 24" fill="none">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                </svg>
                                <span>Menyimpan...</span>
                            </span>
                        </template>
                    </button>
                </div>
            </div>
        </form>

        <!-- MODAL PILIH PELANGGAN -->
        <div x-show="pelangganModalOpen"
             x-cloak
             style="display: none;"
             class="fixed inset-0 z-50 overflow-y-auto"
             role="dialog"
             aria-modal="true">
            <div @click="pelangganModalOpen = false" class="fixed inset-0 bg-slate-900/55 backdrop-blur-xs"></div>
            <div class="flex min-h-full items-center justify-center p-4" @click.self="pelangganModalOpen = false">
                <div class="relative w-full max-w-3xl rounded-xl bg-white shadow-xl border border-slate-200/80 overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-slate-200/80 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2">
                            <i data-lucide="users" class="w-4 h-4" style="color: {{ $themeColor1 }};"></i>
                            <h3 class="text-sm font-bold text-slate-900">Pilih Pelanggan</h3>
                        </div>
                        <button type="button" @click="pelangganModalOpen = false" class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center cursor-pointer">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>
                    <div class="p-4 space-y-3">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="search" class="w-3.5 h-3.5"></i>
                            </div>
                            <input type="text"
                                   id="searchPelangganInput"
                                   x-model="pelangganSearch"
                                   placeholder="Cari kode, nama pelanggan, salesman, atau cabang..."
                                   class="w-full h-[36px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                        </div>
                        <div class="max-h-[55vh] overflow-y-auto border border-slate-200 rounded-lg">
                            <table class="w-full text-left border-collapse text-xs">
                                <thead class="bg-slate-50 text-[11px] font-bold uppercase text-slate-600 sticky top-0 border-b border-slate-200">
                                    <tr>
                                        <th class="py-2 px-3">Kode</th>
                                        <th class="py-2 px-3">Nama Pelanggan</th>
                                        <th class="py-2 px-3">Salesman</th>
                                        <th class="py-2 px-3">Cabang</th>
                                        <th class="py-2 px-3 text-center">Pilih</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <template x-for="p in filteredPelanggans" :key="p.kode_pelanggan">
                                        <tr class="hover:bg-blue-50/50 cursor-pointer" @click="selectPelanggan(p)">
                                            <td class="py-1.5 px-3 font-mono-num font-bold text-slate-700" x-text="p.kode_pelanggan"></td>
                                            <td class="py-1.5 px-3 font-bold text-slate-800" x-text="p.nama_pelanggan"></td>
                                            <td class="py-1.5 px-3 text-slate-600" x-text="p.nama_salesman || '-'"></td>
                                            <td class="py-1.5 px-3 font-semibold text-slate-600" x-text="p.kode_cabang || '-'"></td>
                                            <td class="py-1.5 px-3 text-center">
                                                <button type="button" class="px-2.5 py-1 rounded-md text-[11px] font-bold text-white cursor-pointer" style="background-color: {{ $themeColor1 }};">Pilih</button>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL PILIH PRODUK -->
        <div x-show="produkModalOpen"
             x-cloak
             style="display: none;"
             class="fixed inset-0 z-50 overflow-y-auto"
             role="dialog"
             aria-modal="true">
            <div @click="produkModalOpen = false" class="fixed inset-0 bg-slate-900/55 backdrop-blur-xs"></div>
            <div class="flex min-h-full items-center justify-center p-4" @click.self="produkModalOpen = false">
                <div class="relative w-full max-w-4xl rounded-xl bg-white shadow-xl border border-slate-200/80 overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-slate-200/80 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2">
                            <i data-lucide="package" class="w-4 h-4" style="color: {{ $themeColor1 }};"></i>
                            <h3 class="text-sm font-bold text-slate-900">Pilih Produk &amp; Harga</h3>
                        </div>
                        <button type="button" @click="produkModalOpen = false" class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center cursor-pointer">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>
                    <div class="p-4 space-y-3">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="search" class="w-3.5 h-3.5"></i>
                            </div>
                            <input type="text"
                                   id="searchProdukInput"
                                   x-model="produkSearch"
                                   placeholder="Cari kode produk, nama produk, atau cabang..."
                                   class="w-full h-[36px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                        </div>
                        <div class="max-h-[55vh] overflow-y-auto border border-slate-200 rounded-lg">
                            <table class="w-full text-left border-collapse text-xs">
                                <thead class="bg-slate-50 text-[11px] font-bold uppercase text-slate-600 sticky top-0 border-b border-slate-200">
                                    <tr>
                                        <th class="py-2 px-3">Kode</th>
                                        <th class="py-2 px-3">Nama Produk</th>
                                        <th class="py-2 px-3">Cabang</th>
                                        <th class="py-2 px-3 text-right">Harga Dus</th>
                                        <th class="py-2 px-3 text-right">Harga Pack</th>
                                        <th class="py-2 px-3 text-right">Harga Pcs</th>
                                        <th class="py-2 px-3 text-center">Pilih</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <template x-for="h in filteredHargas" :key="h.kode_harga">
                                        <tr class="hover:bg-blue-50/50 cursor-pointer" @click="selectProduk(h)">
                                            <td class="py-1.5 px-3 font-mono-num font-bold text-slate-700" x-text="h.kode_produk"></td>
                                            <td class="py-1.5 px-3 font-bold text-slate-800" x-text="h.nama_produk"></td>
                                            <td class="py-1.5 px-3 font-semibold text-slate-600" x-text="h.kode_cabang"></td>
                                            <td class="py-1.5 px-3 text-right font-mono-num text-slate-700" x-text="formatNumber(h.harga_dus)"></td>
                                            <td class="py-1.5 px-3 text-right font-mono-num text-slate-700" x-text="formatNumber(h.harga_pack)"></td>
                                            <td class="py-1.5 px-3 text-right font-mono-num text-slate-700" x-text="formatNumber(h.harga_pcs)"></td>
                                            <td class="py-1.5 px-3 text-center">
                                                <button type="button" class="px-2.5 py-1 rounded-md text-[11px] font-bold text-white cursor-pointer" style="background-color: {{ $themeColor1 }};">Pilih</button>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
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

        function penjualanEdit() {
            const allPelanggans = {!! json_encode($pelangganData) !!};
            const allHargas = {!! json_encode($hargaData) !!};

            return {
                pelangganModalOpen: false,
                produkModalOpen: false,
                pelangganSearch: '',
                produkSearch: '',
                isSubmitting: false,
                draftError: '',
                selectedPelanggan: {!! json_encode($initialPelanggan) !!},
                form: {
                    tanggal: @json(old('tanggal', $penjualan->tanggal)),
                    kode_pelanggan: @json(old('kode_pelanggan', $penjualan->kode_pelanggan)),
                    kode_salesman: @json(old('kode_salesman', $penjualan->kode_salesman)),
                    keterangan: @json(old('keterangan', $penjualan->keterangan ?? '')),
                    potongan_aida: @json(old('potongan_aida', (int) $penjualan->potongan ?: '')),
                    potongan_swan: @json(old('potongan_swan', '')),
                    potongan_stick: @json(old('potongan_stick', '')),
                    potongan_sambal: @json(old('potongan_sambal', '')),
                    potis_aida: @json(old('potis_aida', (int) $penjualan->potongan_istimewa ?: '')),
                    potis_swan: @json(old('potis_swan', '')),
                    potis_stick: @json(old('potis_stick', '')),
                    peny_aida: @json(old('peny_aida', (int) $penjualan->penyesuaian ?: '')),
                    peny_swan: @json(old('peny_swan', '')),
                    peny_stick: @json(old('peny_stick', '')),
                    jenis_transaksi: @json(old('jenis_transaksi', $penjualan->jenis_transaksi)),
                    jenis_bayar: @json(old('jenis_bayar', $penjualan->jenis_bayar)),
                    jatuh_tempo: @json(old('jatuh_tempo', $penjualan->jatuh_tempo ?? '')),
                },
                draft: {
                    kode_harga: '',
                    kode_produk: '',
                    nama_produk: '',
                    harga_dus: 0,
                    harga_pack: 0,
                    harga_pcs: 0,
                    dus: 0,
                    pack: 0,
                    pcs: 0,
                    status_promosi: false,
                },
                items: {!! json_encode($initialItems) !!},
                touched: {},
                errors: {},

                get filteredPelanggans() {
                    const q = this.pelangganSearch.trim().toLowerCase();
                    if (!q) return allPelanggans.slice(0, 60);
                    return allPelanggans.filter(p =>
                        (p.kode_pelanggan || '').toLowerCase().includes(q) ||
                        (p.nama_pelanggan || '').toLowerCase().includes(q) ||
                        (p.nama_salesman || '').toLowerCase().includes(q) ||
                        (p.kode_cabang || '').toLowerCase().includes(q)
                    ).slice(0, 60);
                },

                get filteredHargas() {
                    const q = this.produkSearch.trim().toLowerCase();
                    const cab = this.selectedPelanggan.kode_cabang || '';
                    let list = allHargas;
                    if (cab) {
                        const cabList = list.filter(h => h.kode_cabang === cab);
                        if (cabList.length > 0) list = cabList;
                    }
                    if (!q) return list.slice(0, 80);
                    return list.filter(h =>
                        (h.kode_produk || '').toLowerCase().includes(q) ||
                        (h.nama_produk || '').toLowerCase().includes(q) ||
                        (h.kode_cabang || '').toLowerCase().includes(q)
                    ).slice(0, 80);
                },

                get subtotal() {
                    return this.items.reduce((sum, i) => sum + (Number(i.subtotal) || 0), 0);
                },

                get totalPotongan() {
                    return (Number(this.form.potongan_aida) || 0) +
                        (Number(this.form.potongan_swan) || 0) +
                        (Number(this.form.potongan_stick) || 0) +
                        (Number(this.form.potongan_sambal) || 0) +
                        (Number(this.form.potis_aida) || 0) +
                        (Number(this.form.potis_swan) || 0) +
                        (Number(this.form.potis_stick) || 0) +
                        (Number(this.form.peny_aida) || 0) +
                        (Number(this.form.peny_swan) || 0) +
                        (Number(this.form.peny_stick) || 0);
                },

                get grandTotal() {
                    return Math.max(0, this.subtotal - this.totalPotongan);
                },

                formatNumber(val) {
                    return new Intl.NumberFormat('id-ID').format(Number(val) || 0);
                },

                onMoneyInput(field, e) {
                    const raw = String(e.target.value || '').replace(/\D/g, '');
                    const num = raw ? parseInt(raw, 10) : 0;
                    this.form[field] = num || '';
                    e.target.value = num > 0 ? this.formatNumber(num) : '';
                },

                openPelangganModal() {
                    this.pelangganSearch = '';
                    this.pelangganModalOpen = true;
                    this.$nextTick(() => {
                        if (window.lucide) window.lucide.createIcons();
                        document.getElementById('searchPelangganInput')?.focus();
                    });
                },

                selectPelanggan(p) {
                    this.selectedPelanggan = { ...p };
                    this.form.kode_pelanggan = p.kode_pelanggan;
                    if (p.kode_salesman) {
                        this.form.kode_salesman = p.kode_salesman;
                        this.validateField('kode_salesman');
                    }
                    this.validateField('kode_pelanggan');
                    this.pelangganModalOpen = false;
                },

                openProdukModal() {
                    this.produkSearch = '';
                    this.produkModalOpen = true;
                    this.$nextTick(() => {
                        if (window.lucide) window.lucide.createIcons();
                        document.getElementById('searchProdukInput')?.focus();
                    });
                },

                selectProduk(h) {
                    this.draft.kode_harga = h.kode_harga;
                    this.draft.kode_produk = h.kode_produk;
                    this.draft.nama_produk = h.kode_produk + ' - ' + h.nama_produk;
                    this.draft.harga_dus = Number(h.harga_dus) || 0;
                    this.draft.harga_pack = Number(h.harga_pack) || 0;
                    this.draft.harga_pcs = Number(h.harga_pcs) || 0;
                    this.draft.dus = 1;
                    this.draft.pack = 0;
                    this.draft.pcs = 0;
                    this.draftError = '';
                    this.produkModalOpen = false;
                },

                addDraftProduct() {
                    if (!this.draft.kode_harga) {
                        this.draftError = 'Silahkan pilih produk terlebih dahulu.';
                        return;
                    }
                    const dus = Math.max(0, Number(this.draft.dus) || 0);
                    const pack = Math.max(0, Number(this.draft.pack) || 0);
                    const pcs = Math.max(0, Number(this.draft.pcs) || 0);
                    if (dus + pack + pcs <= 0) {
                        this.draftError = 'Qty produk (Dus/Pack/Pcs) minimal harus lebih dari 0.';
                        return;
                    }
                    this.draftError = '';
                    const sub = (dus * this.draft.harga_dus) + (pack * this.draft.harga_pack) + (pcs * this.draft.harga_pcs);
                    this.items.push({
                        kode_harga: this.draft.kode_harga,
                        kode_produk: this.draft.kode_produk,
                        nama_produk: this.draft.nama_produk,
                        dus: dus,
                        pack: pack,
                        pcs: pcs,
                        harga_dus: this.draft.harga_dus,
                        harga_pack: this.draft.harga_pack,
                        harga_pcs: this.draft.harga_pcs,
                        subtotal: sub,
                        status_promosi: !!this.draft.status_promosi,
                    });
                    this.draft = {
                        kode_harga: '',
                        kode_produk: '',
                        nama_produk: '',
                        harga_dus: 0,
                        harga_pack: 0,
                        harga_pcs: 0,
                        dus: 0,
                        pack: 0,
                        pcs: 0,
                        status_promosi: false,
                    };
                    this.errors.items = '';
                    this.$nextTick(() => { if (window.lucide) window.lucide.createIcons(); });
                },

                removeItem(idx) {
                    this.items.splice(idx, 1);
                },

                onJenisTransaksiChange() {
                    if (this.form.jenis_transaksi === 'K') {
                        this.form.jenis_bayar = 'KR';
                    } else if (this.form.jenis_bayar === 'KR') {
                        this.form.jenis_bayar = 'TN';
                    }
                },

                validateField(field) {
                    this.touched[field] = true;
                    const val = this.form[field] !== null && this.form[field] !== undefined ? String(this.form[field]).trim() : '';
                    if (field === 'tanggal') this.errors.tanggal = !val ? 'Tanggal faktur wajib diisi.' : '';
                    if (field === 'kode_pelanggan') this.errors.kode_pelanggan = !val ? 'Silahkan pilih pelanggan.' : '';
                    if (field === 'kode_salesman') this.errors.kode_salesman = !val ? 'Silahkan pilih salesman.' : '';
                },

                handleSubmit(event) {
                    ['tanggal', 'kode_pelanggan', 'kode_salesman'].forEach(f => this.validateField(f));
                    this.touched.items = true;
                    this.errors.items = this.items.length === 0 ? 'Tambahkan minimal 1 item produk sebelum menyimpan.' : '';

                    const firstError = ['tanggal', 'kode_pelanggan', 'kode_salesman', 'items'].find(f => !!this.errors[f]);
                    if (firstError) {
                        event.preventDefault();
                        const idMap = {
                            tanggal: 'tanggal',
                            kode_pelanggan: 'nama_pelanggan_display',
                            kode_salesman: 'kode_salesman',
                            items: 'nama_produk_display',
                        };
                        this.$nextTick(() => document.getElementById(idMap[firstError])?.focus());
                        return;
                    }
                    this.isSubmitting = true;
                }
            };
        }
    </script>
    @endpush
</x-app-layout>
