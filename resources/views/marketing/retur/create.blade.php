@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#2563eb';
    $themeColor2 = $general_setting->theme_color_2 ?? '#1d4ed8';

    $fakturData = $fakturs->map(function ($f) {
        return [
            'no_faktur' => $f->no_faktur,
            'tanggal' => $f->tanggal,
            'kode_pelanggan' => $f->kode_pelanggan,
            'nama_pelanggan' => $f->pelanggan->nama_pelanggan ?? $f->kode_pelanggan,
            'alamat_pelanggan' => $f->pelanggan->alamat_toko ?? ($f->pelanggan->alamat_pelanggan ?? '-'),
            'kode_cabang' => $f->salesman->kode_cabang ?? ($f->pelanggan->kode_cabang ?? ''),
            'nama_salesman' => $f->salesman->nama_salesman ?? $f->kode_salesman,
        ];
    })->values()->all();

    $hargaData = $hargas->map(function ($h) {
        return [
            'kode_harga' => $h->kode_harga,
            'kode_produk' => $h->kode_produk,
            'nama_produk' => $h->produk->nama_produk ?? $h->kode_produk,
            'kode_cabang' => $h->kode_cabang,
            'harga_dus' => (int) $h->harga_dus,
            'harga_pack' => (int) $h->harga_pack,
            'harga_pcs' => (int) $h->harga_pcs,
        ];
    })->values()->all();
@endphp

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endpush

<x-app-layout>
    <x-slot:title>Input Retur Penjualan</x-slot:title>

    <div x-data="returCreate()"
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
                    <a href="{{ route('retur.index') }}" class="hover:text-slate-600 transition-colors">Retur</a>
                    <span>/</span>
                    <span class="font-bold" style="color: {{ $themeColor1 }};">Input Retur</span>
                </div>
                <h1 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">Input Retur Penjualan</h1>
                <p class="text-xs text-slate-500">Pilih faktur penjualan, item produk retur, dan jenis retur (Ganti Barang / Potong Faktur).</p>
            </div>

            <div class="shrink-0">
                <a href="{{ route('retur.index') }}"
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

        <form action="{{ route('retur.store') }}"
              method="POST"
              @submit="handleSubmit($event)"
              novalidate
              class="space-y-3.5">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-3.5">

                <!-- LEFT: Informasi Retur (No-Label) -->
                <div class="lg:col-span-4 bg-white rounded-xl shadow-2xs border border-slate-200/80 p-4 space-y-2.5">
                    <div class="flex items-center gap-1.5 pb-2 border-b border-slate-100">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5" style="color: {{ $themeColor1 }};"></i>
                        <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Informasi Retur</h2>
                    </div>

                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="hash" class="w-4 h-4"></i>
                        </div>
                        <input type="text"
                               name="no_retur"
                               x-model="form.no_retur"
                               placeholder="No. Retur (Auto jika kosong)"
                               maxlength="13"
                               class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num uppercase rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                    </div>

                    <div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10"
                                 :class="(touched.tanggal && errors.tanggal) ? 'text-rose-500' : 'text-slate-400'">
                                <i data-lucide="calendar" class="w-4 h-4"></i>
                            </div>
                            <input type="text"
                                   id="tanggal"
                                   name="tanggal"
                                   x-model="form.tanggal"
                                   @change="validateField('tanggal')"
                                   placeholder="Tanggal Retur *"
                                   readonly
                                   :class="(touched.tanggal && errors.tanggal) ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                   class="flatpickr-date w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border bg-white text-slate-800 cursor-pointer focus:outline-hidden focus:ring-2">
                        </div>
                        <template x-if="touched.tanggal && errors.tanggal">
                            <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="errors.tanggal"></p>
                        </template>
                    </div>

                    <div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10"
                                 :class="(touched.no_faktur && errors.no_faktur) ? 'text-rose-500' : 'text-slate-400'">
                                <i data-lucide="receipt" class="w-4 h-4"></i>
                            </div>
                            <input type="text"
                                   id="no_faktur_display"
                                   :value="selectedFaktur.no_faktur ? (selectedFaktur.no_faktur + ' - ' + selectedFaktur.nama_pelanggan) : ''"
                                   @click="openFakturModal()"
                                   placeholder="Pilih Faktur Penjualan *"
                                   readonly
                                   :class="(touched.no_faktur && errors.no_faktur) ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                   class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border bg-slate-50/70 hover:bg-slate-100/70 text-slate-800 placeholder:text-slate-400 cursor-pointer focus:outline-hidden focus:ring-2">
                            <button type="button" @click="openFakturModal()" class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer">
                                <i data-lucide="search" class="w-3.5 h-3.5"></i>
                            </button>
                            <input type="hidden" name="no_faktur" x-model="form.no_faktur">
                        </div>
                        <template x-if="touched.no_faktur && errors.no_faktur">
                            <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="errors.no_faktur"></p>
                        </template>
                    </div>

                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="tag" class="w-4 h-4"></i>
                        </div>
                        <select name="jenis_retur"
                                x-model="form.jenis_retur"
                                class="w-full h-[36px] pl-9 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                            <option value="GB">Ganti Barang (GB)</option>
                            <option value="PF">Potong Faktur (PF)</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                        </div>
                    </div>

                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="file-check" class="w-4 h-4"></i>
                        </div>
                        <input type="text"
                               name="no_ref"
                               x-model="form.no_ref"
                               placeholder="No. Referensi (opsional)"
                               maxlength="13"
                               class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                    </div>
                </div>

                <!-- RIGHT: Grand Total + Detail Faktur -->
                <div class="lg:col-span-8 flex flex-col gap-3.5">
                    <div class="rounded-xl shadow-xs p-5 relative overflow-hidden text-center flex-1 flex flex-col justify-center text-white"
                         style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});">
                        <div class="absolute -right-6 -top-6 text-white/[0.12] rotate-12 pointer-events-none">
                            <i data-lucide="rotate-ccw" class="w-36 h-36"></i>
                        </div>
                        <p class="text-white/75 text-[11px] font-bold uppercase tracking-wider mb-1 relative z-10">Total Retur</p>
                        <h2 class="text-4xl font-black text-white tracking-tight font-mono-num relative z-10"
                            x-text="'Rp ' + formatNumber(subtotal)">Rp 0</h2>
                    </div>

                    <div class="bg-white rounded-xl shadow-2xs border border-slate-200/80 p-4 flex-1 flex flex-col justify-center">
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                            <div>
                                <p class="text-[10px] font-bold uppercase text-slate-400">No. Faktur</p>
                                <p class="font-bold font-mono-num text-slate-800 mt-0.5" x-text="selectedFaktur.no_faktur || '-'"></p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold uppercase text-slate-400">Cabang</p>
                                <p class="font-bold text-slate-800 mt-0.5" x-text="selectedFaktur.kode_cabang || '-'"></p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold uppercase text-slate-400">Salesman</p>
                                <p class="font-bold text-slate-800 mt-0.5" x-text="selectedFaktur.nama_salesman || '-'"></p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold uppercase text-slate-400">Total Item</p>
                                <p class="font-bold font-mono-num text-slate-800 mt-0.5"><span x-text="items.length">0</span> Produk</p>
                            </div>
                            <div class="col-span-2 sm:col-span-4">
                                <p class="text-[10px] font-bold uppercase text-slate-400">Pelanggan &amp; Alamat</p>
                                <p class="font-medium text-slate-600 mt-0.5 truncate"
                                   x-text="selectedFaktur.nama_pelanggan ? (selectedFaktur.nama_pelanggan + ' — ' + selectedFaktur.alamat_pelanggan) : 'Belum ada faktur dipilih'"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- INPUT PRODUK -->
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
                               placeholder="Klik untuk pilih produk retur..."
                               readonly
                               class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border border-slate-200 bg-slate-50/70 hover:bg-slate-100/70 text-slate-800 placeholder:text-slate-400 cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                        <button type="button" @click="openProdukModal()" class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer">
                            <i data-lucide="search" class="w-3.5 h-3.5"></i>
                        </button>
                    </div>

                    <div class="w-full lg:w-[130px] relative">
                        <span class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-[10px] font-bold text-slate-400">Dus</span>
                        <input type="number" min="0" x-model.number="draft.dus" placeholder="0"
                               class="w-full h-[36px] pl-10 pr-2.5 text-right text-xs font-bold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                    </div>

                    <div class="w-full lg:w-[130px] relative">
                        <span class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-[10px] font-bold text-slate-400">Pack</span>
                        <input type="number" min="0" x-model.number="draft.pack" placeholder="0"
                               class="w-full h-[36px] pl-11 pr-2.5 text-right text-xs font-bold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                    </div>

                    <div class="w-full lg:w-[130px] relative">
                        <span class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-[10px] font-bold text-slate-400">Pcs</span>
                        <input type="number" min="0" x-model.number="draft.pcs" placeholder="0"
                               class="w-full h-[36px] pl-10 pr-2.5 text-right text-xs font-bold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                    </div>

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
                    <p class="field-error-msg text-[11px] font-semibold text-rose-600" x-text="draftError"></p>
                </template>
            </div>

            <!-- TABLE DETAIL -->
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
                                    <td colspan="10" class="py-8 text-center text-slate-400 text-xs">Belum ada produk retur ditambahkan</td>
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
                                    </td>
                                    <td class="py-1.5 px-3 font-bold text-slate-800" x-text="item.nama_produk"></td>
                                    <td class="py-1.5 px-2.5 text-center font-mono-num font-bold text-slate-700" x-text="item.dus"></td>
                                    <td class="py-1.5 px-2.5 text-right font-mono-num text-slate-600" x-text="formatNumber(item.harga_dus)"></td>
                                    <td class="py-1.5 px-2.5 text-center font-mono-num font-bold text-slate-700" x-text="item.pack"></td>
                                    <td class="py-1.5 px-2.5 text-right font-mono-num text-slate-600" x-text="formatNumber(item.harga_pack)"></td>
                                    <td class="py-1.5 px-2.5 text-center font-mono-num font-bold text-slate-700" x-text="item.pcs"></td>
                                    <td class="py-1.5 px-2.5 text-right font-mono-num text-slate-600" x-text="formatNumber(item.harga_pcs)"></td>
                                    <td class="py-1.5 px-3 text-right font-mono-num font-bold text-slate-900" x-text="formatNumber(item.subtotal)"></td>
                                    <td class="py-1.5 px-3 text-center">
                                        <button type="button" @click="removeItem(idx)" class="w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 inline-flex items-center justify-center cursor-pointer">
                                            <i data-lucide="trash-2" class="w-3 h-3"></i>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                        <tfoot class="bg-slate-50 border-t border-slate-200 text-xs">
                            <tr>
                                <td colspan="8" class="py-2.5 px-3 text-right font-bold uppercase text-slate-600">Total Retur</td>
                                <td class="py-2.5 px-3 text-right font-mono-num font-black text-slate-900" x-text="'Rp ' + formatNumber(subtotal)">Rp 0</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <template x-if="touched.items && errors.items">
                    <div class="px-3.5 py-2 bg-rose-50 border-t border-rose-200">
                        <p class="field-error-msg text-[11px] font-semibold text-rose-600" x-text="errors.items"></p>
                    </div>
                </template>
            </div>

            <div class="flex justify-end">
                <button type="submit"
                        :disabled="isSubmitting"
                        :class="{ 'opacity-75 cursor-not-allowed pointer-events-none': isSubmitting }"
                        style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                        class="h-[38px] px-6 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition flex items-center gap-1.5 cursor-pointer">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span x-text="isSubmitting ? 'Menyimpan...' : 'Simpan Retur'"></span>
                </button>
            </div>
        </form>

        <!-- MODAL PILIH FAKTUR -->
        <div x-show="fakturModalOpen" x-cloak style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
            <div @click="fakturModalOpen = false" class="fixed inset-0 bg-slate-900/55 backdrop-blur-xs"></div>
            <div class="flex min-h-full items-center justify-center p-4" @click.self="fakturModalOpen = false">
                <div class="relative w-full max-w-3xl rounded-xl bg-white shadow-xl border border-slate-200/80 overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-slate-200/80 flex items-center justify-between">
                        <h3 class="text-sm font-bold text-slate-900">Pilih Faktur Penjualan</h3>
                        <button type="button" @click="fakturModalOpen = false" class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center cursor-pointer">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>
                    <div class="p-4 space-y-3">
                        <input type="text" id="searchFakturInput" x-model="fakturSearch" placeholder="Cari no faktur atau nama pelanggan..."
                               class="w-full h-[36px] px-3 text-xs font-semibold rounded-lg border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                        <div class="max-h-[55vh] overflow-y-auto border border-slate-200 rounded-lg">
                            <table class="w-full text-left border-collapse text-xs">
                                <thead class="bg-slate-50 text-[11px] font-bold uppercase text-slate-600 sticky top-0 border-b border-slate-200">
                                    <tr>
                                        <th class="py-2 px-3">No. Faktur</th>
                                        <th class="py-2 px-3">Tanggal</th>
                                        <th class="py-2 px-3">Pelanggan</th>
                                        <th class="py-2 px-3">Cabang</th>
                                        <th class="py-2 px-3 text-center">Pilih</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <template x-for="f in filteredFakturs" :key="f.no_faktur">
                                        <tr class="hover:bg-blue-50/50 cursor-pointer" @click="selectFaktur(f)">
                                            <td class="py-1.5 px-3 font-mono-num font-bold text-slate-800" x-text="f.no_faktur"></td>
                                            <td class="py-1.5 px-3 font-mono-num text-slate-600" x-text="f.tanggal"></td>
                                            <td class="py-1.5 px-3 font-bold text-slate-800" x-text="f.nama_pelanggan"></td>
                                            <td class="py-1.5 px-3 text-slate-600" x-text="f.kode_cabang || '-'"></td>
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
        <div x-show="produkModalOpen" x-cloak style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
            <div @click="produkModalOpen = false" class="fixed inset-0 bg-slate-900/55 backdrop-blur-xs"></div>
            <div class="flex min-h-full items-center justify-center p-4" @click.self="produkModalOpen = false">
                <div class="relative w-full max-w-4xl rounded-xl bg-white shadow-xl border border-slate-200/80 overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-slate-200/80 flex items-center justify-between">
                        <h3 class="text-sm font-bold text-slate-900">Pilih Produk &amp; Harga</h3>
                        <button type="button" @click="produkModalOpen = false" class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center cursor-pointer">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>
                    <div class="p-4 space-y-3">
                        <input type="text" id="searchProdukInput" x-model="produkSearch" placeholder="Cari kode atau nama produk..."
                               class="w-full h-[36px] px-3 text-xs font-semibold rounded-lg border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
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
                                            <td class="py-1.5 px-3 text-slate-600" x-text="h.kode_cabang"></td>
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

        function returCreate() {
            const allFakturs = {!! json_encode($fakturData) !!};
            const allHargas = {!! json_encode($hargaData) !!};

            return {
                fakturModalOpen: false,
                produkModalOpen: false,
                fakturSearch: '',
                produkSearch: '',
                isSubmitting: false,
                draftError: '',
                selectedFaktur: { no_faktur: '', nama_pelanggan: '', alamat_pelanggan: '', kode_cabang: '', nama_salesman: '' },
                form: {
                    no_retur: @json(old('no_retur', '')),
                    tanggal: @json(old('tanggal', now()->toDateString())),
                    no_faktur: @json(old('no_faktur', '')),
                    no_ref: @json(old('no_ref', '')),
                    jenis_retur: @json(old('jenis_retur', 'GB')),
                },
                draft: { kode_harga: '', kode_produk: '', nama_produk: '', harga_dus: 0, harga_pack: 0, harga_pcs: 0, dus: 0, pack: 0, pcs: 0 },
                items: [],
                touched: {},
                errors: {},

                get filteredFakturs() {
                    const q = this.fakturSearch.trim().toLowerCase();
                    if (!q) return allFakturs.slice(0, 60);
                    return allFakturs.filter(f =>
                        (f.no_faktur || '').toLowerCase().includes(q) ||
                        (f.nama_pelanggan || '').toLowerCase().includes(q)
                    ).slice(0, 60);
                },

                get filteredHargas() {
                    const q = this.produkSearch.trim().toLowerCase();
                    const cab = this.selectedFaktur.kode_cabang || '';
                    let list = allHargas;
                    if (cab) {
                        const cabList = list.filter(h => h.kode_cabang === cab);
                        if (cabList.length > 0) list = cabList;
                    }
                    if (!q) return list.slice(0, 80);
                    return list.filter(h =>
                        (h.kode_produk || '').toLowerCase().includes(q) ||
                        (h.nama_produk || '').toLowerCase().includes(q)
                    ).slice(0, 80);
                },

                get subtotal() {
                    return this.items.reduce((sum, i) => sum + (Number(i.subtotal) || 0), 0);
                },

                formatNumber(val) {
                    return new Intl.NumberFormat('id-ID').format(Number(val) || 0);
                },

                openFakturModal() {
                    this.fakturSearch = '';
                    this.fakturModalOpen = true;
                    this.$nextTick(() => document.getElementById('searchFakturInput')?.focus());
                },

                selectFaktur(f) {
                    this.selectedFaktur = { ...f };
                    this.form.no_faktur = f.no_faktur;
                    this.validateField('no_faktur');
                    this.fakturModalOpen = false;
                },

                openProdukModal() {
                    this.produkSearch = '';
                    this.produkModalOpen = true;
                    this.$nextTick(() => document.getElementById('searchProdukInput')?.focus());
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
                        this.draftError = 'Qty (Dus/Pack/Pcs) minimal harus lebih dari 0.';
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
                    });
                    this.draft = { kode_harga: '', kode_produk: '', nama_produk: '', harga_dus: 0, harga_pack: 0, harga_pcs: 0, dus: 0, pack: 0, pcs: 0 };
                    this.errors.items = '';
                    this.$nextTick(() => { if (window.lucide) window.lucide.createIcons(); });
                },

                removeItem(idx) {
                    this.items.splice(idx, 1);
                },

                validateField(field) {
                    this.touched[field] = true;
                    const val = this.form[field] !== null && this.form[field] !== undefined ? String(this.form[field]).trim() : '';
                    if (field === 'tanggal') this.errors.tanggal = !val ? 'Tanggal retur wajib diisi.' : '';
                    if (field === 'no_faktur') this.errors.no_faktur = !val ? 'Silahkan pilih faktur penjualan.' : '';
                },

                handleSubmit(event) {
                    ['tanggal', 'no_faktur'].forEach(f => this.validateField(f));
                    this.touched.items = true;
                    this.errors.items = this.items.length === 0 ? 'Tambahkan minimal 1 item produk sebelum menyimpan.' : '';

                    const firstError = ['tanggal', 'no_faktur', 'items'].find(f => !!this.errors[f]);
                    if (firstError) {
                        event.preventDefault();
                        const map = { tanggal: 'tanggal', no_faktur: 'no_faktur_display', items: 'nama_produk_display' };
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
