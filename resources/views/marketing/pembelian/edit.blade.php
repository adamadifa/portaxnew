@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#2563eb';
    $themeColor2 = $general_setting->theme_color_2 ?? '#1d4ed8';

    $supplierData = $suppliers->map(function ($s) {
        return [
            'kode_supplier' => $s->kode_supplier,
            'nama_supplier' => $s->nama_supplier,
        ];
    })->values()->all();

    $produkData = $produks->map(function ($p) use ($hargaMap) {
        return [
            'kode_produk' => $p->kode_produk,
            'nama_produk' => $p->nama_produk,
            'harga_dus' => (int) ($hargaMap[$p->kode_produk] ?? 0),
        ];
    })->values()->all();

    $initialSupplier = [
        'kode_supplier' => $pembelianmarketing->kode_supplier,
        'nama_supplier' => $pembelianmarketing->supplier->nama_supplier ?? $pembelianmarketing->kode_supplier,
    ];

    $initialItems = $pembelianmarketing->details->map(function ($d) {
        $isiDus = max(1, (int) ($d->produk->isi_pcs_dus ?? 1));
        $qtyDus = intdiv((int) $d->jumlah, $isiDus);

        return [
            'kode_produk' => $d->kode_produk,
            'nama_produk' => $d->kode_produk.' - '.($d->produk->nama_produk ?? $d->kode_produk),
            'jumlah' => $qtyDus,
            'harga_dus' => (int) $d->harga_dus,
            'subtotal' => (int) $d->subtotal,
        ];
    })->values()->all();
@endphp

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endpush

<x-app-layout>
    <x-slot:title>Edit Pembelian Marketing - {{ $pembelianmarketing->no_bukti }}</x-slot:title>

    <div x-data="pembelianEdit()"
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
                    <a href="{{ route('pembelianmarketing.index') }}" class="hover:text-slate-600 transition-colors">Pembelian Marketing</a>
                    <span>/</span>
                    <span class="font-bold" style="color: {{ $themeColor1 }};">Edit {{ $pembelianmarketing->no_bukti }}</span>
                </div>
                <h1 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">Edit Pembelian {{ $pembelianmarketing->no_bukti }}</h1>
                <p class="text-xs text-slate-500">Perbarui data pembelian barang dari supplier beserta detail item dan pembayaran.</p>
            </div>

            <div class="shrink-0">
                <a href="{{ route('pembelianmarketing.index') }}"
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

        <form action="{{ route('pembelianmarketing.update', $pembelianmarketing->no_bukti) }}"
              method="POST"
              id="formPembelianEdit"
              @submit="handleSubmit($event)"
              novalidate>
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-3.5">

                <!-- LEFT COLUMN (9 Cols) -->
                <div class="lg:col-span-9 space-y-3.5">

                    <div class="rounded-xl shadow-xs p-5 relative overflow-hidden text-center flex flex-col justify-center text-white"
                         style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});">
                        <div class="absolute -right-6 -top-6 text-white/[0.12] rotate-12 pointer-events-none">
                            <i data-lucide="shopping-bag" class="w-36 h-36"></i>
                        </div>
                        <p class="text-white/75 text-[11px] font-bold uppercase tracking-wider mb-1 relative z-10">Grand Total</p>
                        <h2 class="text-4xl font-black text-white tracking-tight font-mono-num relative z-10"
                            x-text="'Rp ' + formatNumber(grandTotal)">Rp 0</h2>
                        <div class="mt-2 flex items-center justify-center gap-4 text-[11px] font-semibold text-white/80 relative z-10 font-mono-num">
                            <span>DPP: <strong x-text="'Rp ' + formatNumber(subtotal)">Rp 0</strong></span>
                            <span>•</span>
                            <span>PPN (11%): <strong x-text="'Rp ' + formatNumber(totalPpn)">Rp 0</strong></span>
                        </div>
                    </div>

                    <!-- Input Produk (No-Label) -->
                    <div class="bg-white rounded-xl shadow-2xs border border-slate-200/80 p-3.5 space-y-2">
                        <div class="flex flex-col lg:flex-row gap-2.5 items-stretch lg:items-center">
                            <div class="flex-1 relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                    <i data-lucide="package" class="w-4 h-4"></i>
                                </div>
                                <input type="text"
                                       id="nama_produk_display"
                                       x-model="draft.nama_produk"
                                       @click="openProdukModal()"
                                       placeholder="Klik untuk pilih produk..."
                                       readonly
                                       class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border border-slate-200 bg-slate-50/70 hover:bg-slate-100/70 text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition cursor-pointer">
                                <button type="button"
                                        @click="openProdukModal()"
                                        title="Cari Produk"
                                        class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer">
                                    <i data-lucide="search" class="w-3.5 h-3.5"></i>
                                </button>
                            </div>

                            <div class="w-full lg:w-[130px] relative">
                                <span class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-[10px] font-bold text-slate-400">Dus</span>
                                <input type="number"
                                       min="1"
                                       x-model.number="draft.jumlah"
                                       placeholder="0"
                                       class="w-full h-[36px] pl-10 pr-2.5 text-right text-xs font-bold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-300 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                            </div>

                            <div class="w-full lg:w-[170px] relative">
                                <span class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-[10px] font-bold text-slate-400">Rp/Dus</span>
                                <input type="text"
                                       inputmode="numeric"
                                       :value="draft.harga_dus > 0 ? formatNumber(draft.harga_dus) : ''"
                                       @input="onHargaInput($event)"
                                       placeholder="0"
                                       class="w-full h-[36px] pl-14 pr-2.5 text-right text-xs font-bold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-300 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                            </div>

                            <div class="shrink-0">
                                <button type="button"
                                        @click="addDraftProduct()"
                                        style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                                        class="w-full lg:w-auto inline-flex items-center justify-center gap-1.5 h-[36px] px-4 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer whitespace-nowrap">
                                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                                    <span>Tambah</span>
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
                                    <tr class="text-[11px] font-bold uppercase tracking-wider text-white" style="background-color: {{ $themeColor1 }};">
                                        <th class="py-2.5 px-3 border-r border-white/15">Kode</th>
                                        <th class="py-2.5 px-3 border-r border-white/15 min-w-[220px]">Nama Barang</th>
                                        <th class="py-2.5 px-3 text-center border-r border-white/15">Dus</th>
                                        <th class="py-2.5 px-3 text-right border-r border-white/15">Harga / Dus</th>
                                        <th class="py-2.5 px-3 text-right border-r border-white/15">Subtotal</th>
                                        <th class="py-2.5 px-3 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-xs">
                                    <template x-if="items.length === 0">
                                        <tr>
                                            <td colspan="6" class="py-8 text-center text-slate-400">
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
                                                <input type="hidden" :name="`items[${idx}][kode_produk]`" :value="item.kode_produk">
                                                <input type="hidden" :name="`items[${idx}][jumlah]`" :value="item.jumlah">
                                                <input type="hidden" :name="`items[${idx}][harga_dus]`" :value="item.harga_dus">
                                            </td>
                                            <td class="py-1.5 px-3 font-bold text-slate-800" x-text="item.nama_produk"></td>
                                            <td class="py-1.5 px-3 text-center font-mono-num font-bold text-slate-700" x-text="item.jumlah"></td>
                                            <td class="py-1.5 px-3 text-right font-mono-num text-slate-600" x-text="formatNumber(item.harga_dus)"></td>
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
                                        <td colspan="4" class="py-2.5 px-3 text-right font-bold uppercase text-slate-600">Subtotal</td>
                                        <td class="py-2.5 px-3 text-right font-mono-num font-black text-slate-900" x-text="'Rp ' + formatNumber(subtotal)">Rp 0</td>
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

                <!-- RIGHT COLUMN (3 Cols) -->
                <div class="lg:col-span-3 space-y-3.5">

                    @if(in_array(auth()->user()->kode_cabang ?? 'PST', ['PST', ''], true))
<div class="bg-white rounded-xl shadow-2xs border border-slate-200/80 p-4 space-y-2.5">
                        <div class="flex items-center gap-1.5 pb-2 border-b border-slate-100">
                            <i data-lucide="file-text" class="w-3.5 h-3.5" style="color: {{ $themeColor1 }};"></i>
                            <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Informasi Pembelian</h2>
                        </div>

                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                <i data-lucide="hash" class="w-4 h-4"></i>
                            </div>
                            <input type="text"
                                   value="{{ $pembelianmarketing->no_bukti }}"
                                   readonly
                                   class="w-full h-[36px] pl-9 pr-3 text-xs font-bold font-mono-num uppercase rounded-lg border border-slate-200 bg-slate-50 text-slate-600 cursor-not-allowed">
                        </div>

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
                                       placeholder="Tanggal Pembelian *"
                                       readonly
                                       :class="(touched.tanggal && errors.tanggal) ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="flatpickr-date w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border bg-white text-slate-800 focus:outline-hidden focus:ring-2 transition cursor-pointer">
                            </div>
                            <template x-if="touched.tanggal && errors.tanggal">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="errors.tanggal"></p>
                            </template>
                        </div>

                        <div>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10"
                                     :class="(touched.kode_supplier && errors.kode_supplier) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="factory" class="w-4 h-4"></i>
                                </div>
                                <input type="text"
                                       id="nama_supplier_display"
                                       x-model="selectedSupplier.nama_supplier"
                                       @click="openSupplierModal()"
                                       placeholder="Pilih Supplier *"
                                       readonly
                                       :class="(touched.kode_supplier && errors.kode_supplier) ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border bg-slate-50/70 hover:bg-slate-100/70 text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 transition cursor-pointer">
                                <button type="button"
                                        @click="openSupplierModal()"
                                        title="Cari Supplier"
                                        class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer">
                                    <i data-lucide="search" class="w-3.5 h-3.5"></i>
                                </button>
                                <input type="hidden" name="kode_supplier" id="kode_supplier" x-model="form.kode_supplier">
                            </div>
                            <template x-if="touched.kode_supplier && errors.kode_supplier">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="errors.kode_supplier"></p>
                            </template>
                        </div>

                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                <i data-lucide="building-2" class="w-4 h-4"></i>
                            </div>
                            <select name="kode_cabang"
                                    id="kode_cabang"
                                    x-model="form.kode_cabang"
                                    class="w-full h-[36px] pl-9 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                <option value="">-- Cabang (Pusat / Opsional) --</option>
                                @foreach ($cabangs as $c)
                                    <option value="{{ $c->kode_cabang }}">{{ $c->kode_cabang }} - {{ $c->nama_cabang }}</option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                            </div>
                        </div>
                    </div>
@else
<input type="hidden" name="kode_cabang" value="{{ auth()->user()->kode_cabang }}">
@endif

                    <div class="bg-white rounded-xl border border-slate-200/80 shadow-2xs p-4 space-y-2.5">
                        <div class="flex items-center gap-1.5 pb-2 border-b border-slate-100">
                            <i data-lucide="wallet" class="w-3.5 h-3.5" style="color: {{ $themeColor1 }};"></i>
                            <h3 class="text-xs font-bold uppercase text-slate-700">Pembayaran</h3>
                        </div>

                        <select name="jenis_transaksi"
                                id="jenis_transaksi"
                                x-model="form.jenis_transaksi"
                                @change="onJenisTransaksiChange()"
                                class="w-full h-[36px] px-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                            <option value="T">TUNAI (T)</option>
                            <option value="K">KREDIT (K)</option>
                        </select>

                        <select name="jenis_bayar"
                                id="jenis_bayar"
                                x-model="form.jenis_bayar"
                                class="w-full h-[36px] px-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                            <option value="TN">CASH (TN)</option>
                            <option value="TR">TRANSFER (TR)</option>
                            <option value="KR">KREDIT (KR)</option>
                        </select>

                        <button type="submit"
                                :disabled="isSubmitting"
                                :class="{ 'opacity-75 cursor-not-allowed pointer-events-none': isSubmitting }"
                                style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                                class="w-full h-[38px] px-4 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition flex items-center justify-center gap-1.5 cursor-pointer mt-2">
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
            </div>
        </form>

        <!-- MODAL PILIH SUPPLIER -->
        <div x-show="supplierModalOpen"
             x-cloak
             style="display: none;"
             class="fixed inset-0 z-50 overflow-y-auto"
             role="dialog"
             aria-modal="true">
            <div @click="supplierModalOpen = false" class="fixed inset-0 bg-slate-900/55 backdrop-blur-xs"></div>
            <div class="flex min-h-full items-center justify-center p-4" @click.self="supplierModalOpen = false">
                <div class="relative w-full max-w-2xl rounded-xl bg-white shadow-xl border border-slate-200/80 overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-slate-200/80 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2">
                            <i data-lucide="factory" class="w-4 h-4" style="color: {{ $themeColor1 }};"></i>
                            <h3 class="text-sm font-bold text-slate-900">Pilih Supplier</h3>
                        </div>
                        <button type="button" @click="supplierModalOpen = false" class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center cursor-pointer">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>
                    <div class="p-4 space-y-3">
                        <input type="text"
                               id="searchSupplierInput"
                               x-model="supplierSearch"
                               placeholder="Cari kode atau nama supplier..."
                               class="w-full h-[36px] px-3 text-xs font-semibold rounded-lg border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                        <div class="max-h-[55vh] overflow-y-auto border border-slate-200 rounded-lg">
                            <table class="w-full text-left border-collapse text-xs">
                                <thead class="bg-slate-50 text-[11px] font-bold uppercase text-slate-600 sticky top-0 border-b border-slate-200">
                                    <tr>
                                        <th class="py-2 px-3">Kode</th>
                                        <th class="py-2 px-3">Nama Supplier</th>
                                        <th class="py-2 px-3 text-center">Pilih</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <template x-for="s in filteredSuppliers" :key="s.kode_supplier">
                                        <tr class="hover:bg-blue-50/50 cursor-pointer" @click="selectSupplier(s)">
                                            <td class="py-1.5 px-3 font-mono-num font-bold text-slate-700" x-text="s.kode_supplier"></td>
                                            <td class="py-1.5 px-3 font-bold text-slate-800" x-text="s.nama_supplier"></td>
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
                <div class="relative w-full max-w-3xl rounded-xl bg-white shadow-xl border border-slate-200/80 overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-slate-200/80 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2">
                            <i data-lucide="package" class="w-4 h-4" style="color: {{ $themeColor1 }};"></i>
                            <h3 class="text-sm font-bold text-slate-900">Pilih Produk</h3>
                        </div>
                        <button type="button" @click="produkModalOpen = false" class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center cursor-pointer">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>
                    <div class="p-4 space-y-3">
                        <input type="text"
                               id="searchProdukInput"
                               x-model="produkSearch"
                               placeholder="Cari kode atau nama produk..."
                               class="w-full h-[36px] px-3 text-xs font-semibold rounded-lg border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                        <div class="max-h-[55vh] overflow-y-auto border border-slate-200 rounded-lg">
                            <table class="w-full text-left border-collapse text-xs">
                                <thead class="bg-slate-50 text-[11px] font-bold uppercase text-slate-600 sticky top-0 border-b border-slate-200">
                                    <tr>
                                        <th class="py-2 px-3">Kode</th>
                                        <th class="py-2 px-3">Nama Produk</th>
                                        <th class="py-2 px-3 text-right">Harga Supplier</th>
                                        <th class="py-2 px-3 text-center">Pilih</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <template x-for="p in filteredProduks" :key="p.kode_produk">
                                        <tr class="hover:bg-blue-50/50 cursor-pointer" @click="selectProduk(p)">
                                            <td class="py-1.5 px-3 font-mono-num font-bold text-slate-700" x-text="p.kode_produk"></td>
                                            <td class="py-1.5 px-3 font-bold text-slate-800" x-text="p.nama_produk"></td>
                                            <td class="py-1.5 px-3 text-right font-mono-num text-slate-700" x-text="formatNumber(p.harga_dus)"></td>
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

        function pembelianEdit() {
            const allSuppliers = {!! json_encode($supplierData) !!};
            const allProduks = {!! json_encode($produkData) !!};

            return {
                supplierModalOpen: false,
                produkModalOpen: false,
                supplierSearch: '',
                produkSearch: '',
                isSubmitting: false,
                draftError: '',
                selectedSupplier: {!! json_encode($initialSupplier) !!},
                form: {
                    tanggal: @json(old('tanggal', $pembelianmarketing->tanggal)),
                    kode_supplier: @json(old('kode_supplier', $pembelianmarketing->kode_supplier)),
                    kode_cabang: @json(old('kode_cabang', $pembelianmarketing->kode_cabang ?? '')),
                    jenis_transaksi: @json(old('jenis_transaksi', $pembelianmarketing->jenis_transaksi)),
                    jenis_bayar: @json(old('jenis_bayar', $pembelianmarketing->jenis_bayar)),
                },
                draft: { kode_produk: '', nama_produk: '', jumlah: 1, harga_dus: 0 },
                items: {!! json_encode($initialItems) !!},
                touched: {},
                errors: {},

                get filteredSuppliers() {
                    const q = this.supplierSearch.trim().toLowerCase();
                    if (!q) return allSuppliers.slice(0, 60);
                    return allSuppliers.filter(s =>
                        (s.kode_supplier || '').toLowerCase().includes(q) ||
                        (s.nama_supplier || '').toLowerCase().includes(q)
                    ).slice(0, 60);
                },

                get filteredProduks() {
                    const q = this.produkSearch.trim().toLowerCase();
                    if (!q) return allProduks.slice(0, 80);
                    return allProduks.filter(p =>
                        (p.kode_produk || '').toLowerCase().includes(q) ||
                        (p.nama_produk || '').toLowerCase().includes(q)
                    ).slice(0, 80);
                },

                get subtotal() {
                    return this.items.reduce((sum, i) => sum + (Number(i.subtotal) || 0), 0);
                },

                get totalPpn() {
                    return Math.round(this.subtotal * (11 / 12) * 0.12);
                },

                get grandTotal() {
                    return Math.round(this.subtotal + (this.subtotal * (11 / 12) * 0.12));
                },

                formatNumber(val) {
                    return new Intl.NumberFormat('id-ID').format(Number(val) || 0);
                },

                onHargaInput(e) {
                    const raw = String(e.target.value || '').replace(/\D/g, '');
                    const num = raw ? parseInt(raw, 10) : 0;
                    this.draft.harga_dus = num;
                    e.target.value = num > 0 ? this.formatNumber(num) : '';
                },

                openSupplierModal() {
                    this.supplierSearch = '';
                    this.supplierModalOpen = true;
                    this.$nextTick(() => document.getElementById('searchSupplierInput')?.focus());
                },

                selectSupplier(s) {
                    this.selectedSupplier = { ...s };
                    this.form.kode_supplier = s.kode_supplier;
                    this.validateField('kode_supplier');
                    this.supplierModalOpen = false;
                },

                openProdukModal() {
                    this.produkSearch = '';
                    this.produkModalOpen = true;
                    this.$nextTick(() => document.getElementById('searchProdukInput')?.focus());
                },

                selectProduk(p) {
                    this.draft.kode_produk = p.kode_produk;
                    this.draft.nama_produk = p.kode_produk + ' - ' + p.nama_produk;
                    this.draft.harga_dus = Number(p.harga_dus) || 0;
                    this.draft.jumlah = 1;
                    this.draftError = '';
                    this.produkModalOpen = false;
                },

                addDraftProduct() {
                    if (!this.draft.kode_produk) {
                        this.draftError = 'Silahkan pilih produk terlebih dahulu.';
                        return;
                    }
                    const jml = Math.max(0, Number(this.draft.jumlah) || 0);
                    const harga = Math.max(0, Number(this.draft.harga_dus) || 0);
                    if (jml <= 0) {
                        this.draftError = 'Qty (Dus) minimal harus lebih dari 0.';
                        return;
                    }
                    this.draftError = '';
                    this.items.push({
                        kode_produk: this.draft.kode_produk,
                        nama_produk: this.draft.nama_produk,
                        jumlah: jml,
                        harga_dus: harga,
                        subtotal: jml * harga,
                    });
                    this.draft = { kode_produk: '', nama_produk: '', jumlah: 1, harga_dus: 0 };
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
                    if (field === 'tanggal') this.errors.tanggal = !val ? 'Tanggal pembelian wajib diisi.' : '';
                    if (field === 'kode_supplier') this.errors.kode_supplier = !val ? 'Silahkan pilih supplier.' : '';
                },

                handleSubmit(event) {
                    ['tanggal', 'kode_supplier'].forEach(f => this.validateField(f));
                    this.touched.items = true;
                    this.errors.items = this.items.length === 0 ? 'Tambahkan minimal 1 item produk sebelum menyimpan.' : '';

                    const firstError = ['tanggal', 'kode_supplier', 'items'].find(f => !!this.errors[f]);
                    if (firstError) {
                        event.preventDefault();
                        const map = { tanggal: 'tanggal', kode_supplier: 'nama_supplier_display', items: 'nama_produk_display' };
                        this.$nextTick(() => document.getElementById(map[firstError])?.focus());
                        return;
                    }
                    this.isSubmitting = true;
                }
            };
        }
    </script>
    @endpush
</x-app-layout>
