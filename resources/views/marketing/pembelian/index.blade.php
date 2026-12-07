@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#2563eb';
    $themeColor2 = $general_setting->theme_color_2 ?? '#1d4ed8';
@endphp

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endpush

<x-app-layout>
    <x-slot:title>Data Pembelian Marketing</x-slot:title>

    <div x-data="pembelianManagement()"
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
                    <span class="font-bold" style="color: {{ $themeColor1 }};">Pembelian Marketing</span>
                </div>
                <h1 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">Data Pembelian Marketing</h1>
                <p class="text-xs text-slate-500">Kelola transaksi pembelian barang marketing dari supplier beserta detail produk.</p>
            </div>

            <div class="shrink-0">
                <a href="{{ route('pembelianmarketing.create') }}"
                   style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                   class="inline-flex items-center justify-center gap-1.5 h-[34px] px-4 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer whitespace-nowrap">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Tambah Pembelian</span>
                </a>
            </div>
        </div>

        <!-- 2. FILTER TOOLBAR (NO-LABEL) -->
        <div class="rounded-xl bg-white border border-slate-200/80 p-3 shadow-2xs">
            <form method="GET" action="{{ route('pembelianmarketing.index') }}">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2 items-center">
                    <div class="lg:col-span-3 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="search" class="w-3.5 h-3.5"></i>
                        </div>
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Cari no bukti atau nama supplier..."
                               class="w-full h-[34px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                    </div>

                    <div class="lg:col-span-3 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="truck" class="w-3.5 h-3.5"></i>
                        </div>
                        <select name="kode_supplier"
                                class="w-full h-[34px] pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-700 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                            <option value="">Semua Supplier</option>
                            @foreach ($suppliers as $sup)
                                <option value="{{ $sup->kode_supplier }}" {{ request('kode_supplier') === $sup->kode_supplier ? 'selected' : '' }}>
                                    {{ $sup->kode_supplier }} - {{ $sup->nama_supplier }}
                                </option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                        </div>
                    </div>

                    <div class="lg:col-span-2 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                        </div>
                        <input type="text"
                               name="dari"
                               value="{{ request('dari') }}"
                               placeholder="Dari Tanggal"
                               readonly
                               class="flatpickr-date w-full h-[34px] pl-8 pr-3 text-xs font-semibold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition cursor-pointer">
                    </div>

                    <div class="lg:col-span-2 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                        </div>
                        <input type="text"
                               name="sampai"
                               value="{{ request('sampai') }}"
                               placeholder="Sampai Tanggal"
                               readonly
                               class="flatpickr-date w-full h-[34px] pl-8 pr-3 text-xs font-semibold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition cursor-pointer">
                    </div>

                    <div class="lg:col-span-2 flex items-center gap-1.5">
                        <button type="submit"
                                style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                                class="flex-1 inline-flex items-center justify-center gap-1.5 h-[34px] px-3.5 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer">
                            <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                            <span>Cari</span>
                        </button>

                        @if(request('search') || request('kode_supplier') || request('dari') || request('sampai'))
                            <a href="{{ route('pembelianmarketing.index') }}"
                               title="Reset Filter"
                               class="inline-flex items-center justify-center h-[34px] px-3 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-xs font-bold transition">
                                <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <!-- 4. DATA TABLE -->
        <div class="rounded-xl bg-white border border-slate-200/80 shadow-2xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                            <th colspan="9" class="px-3.5 py-2">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="shopping-bag" class="w-3.5 h-3.5 text-white/80"></i>
                                        <span class="text-xs font-bold">Daftar Pembelian Marketing</span>
                                    </div>
                                    <span class="text-[11px] font-semibold text-white/80 font-mono-num">
                                        Total: {{ method_exists($pembelian, 'total') ? $pembelian->total() : $pembelian->count() }} Data
                                    </span>
                                </div>
                            </th>
                        </tr>
                        <tr class="text-[11px] font-bold uppercase tracking-wider text-white/90" style="background-color: {{ $themeColor2 }};">
                            <th class="py-2 px-3">No</th>
                            <th class="py-2 px-3">No. Bukti</th>
                            <th class="py-2 px-3">Tanggal</th>
                            <th class="py-2 px-3 min-w-[180px]">Supplier</th>
                            <th class="py-2 px-3">Cabang</th>
                            <th class="py-2 px-3 text-center">Jenis</th>
                            <th class="py-2 px-3 text-right">Item</th>
                            <th class="py-2 px-3 text-right">Total Pembelian</th>
                            <th class="py-2 px-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($pembelian as $d)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-1.5 px-3 font-mono-num text-slate-500">
                                    {{ $loop->iteration + ($pembelian->firstItem() ?? 1) - 1 }}
                                </td>
                                <td class="py-1.5 px-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold font-mono-num bg-slate-100 text-slate-800">
                                        {{ $d->no_bukti }}
                                    </span>
                                </td>
                                <td class="py-1.5 px-3 font-mono-num text-slate-600">
                                    {{ $d->tanggal }}
                                </td>
                                <td class="py-1.5 px-3 font-bold text-slate-800">
                                    {{ $d->supplier->nama_supplier ?? $d->kode_supplier }}
                                </td>
                                <td class="py-1.5 px-3 font-semibold text-slate-700">
                                    {{ $d->kode_cabang ?: 'PST' }}
                                </td>
                                <td class="py-1.5 px-3 text-center">
                                    @if ($d->jenis_transaksi === 'T')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700">Tunai</span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-50 text-amber-700">Kredit</span>
                                    @endif
                                </td>
                                <td class="py-1.5 px-3 text-right font-mono-num text-slate-700">
                                    {{ $d->details->count() }}
                                </td>
                                @php
                                    $dpp = (int) $d->details->sum('subtotal');
                                    $totalDenganPpn = (int) round($dpp + ($dpp * (11 / 12) * 0.12));
                                @endphp
                                <td class="py-1.5 px-3 text-right font-mono-num font-bold text-slate-800">
                                    Rp {{ number_format($totalDenganPpn, 0, ',', '.') }}
                                </td>
                                <td class="py-1.5 px-3">
                                    <div class="flex items-center justify-center gap-1">
                                        <a href="{{ route('pembelianmarketing.show', $d->no_bukti) }}"
                                           title="Detail Pembelian"
                                           class="w-6 h-6 rounded-md bg-blue-50 hover:bg-blue-100 text-blue-600 flex items-center justify-center transition">
                                            <i data-lucide="file-text" class="w-3 h-3"></i>
                                        </a>

                                        <a href="{{ route('pembelianmarketing.edit', $d->no_bukti) }}"
                                           title="Edit Pembelian"
                                           class="w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 flex items-center justify-center transition">
                                            <i data-lucide="pencil" class="w-3 h-3"></i>
                                        </a>

                                        <form method="POST"
                                              action="{{ route('pembelianmarketing.destroy', $d->no_bukti) }}"
                                              class="inline-flex m-0 p-0 deleteform">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    onclick="confirmDeletePembelian(this.closest('form'), @js($d->no_bukti))"
                                                    title="Hapus Pembelian"
                                                    class="btn-delete w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition cursor-pointer">
                                                <i data-lucide="trash-2" class="w-3 h-3"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="py-10 text-center text-slate-400">
                                    <div class="flex flex-col items-center justify-center gap-1.5">
                                        <i data-lucide="shopping-bag" class="w-8 h-8 text-slate-300"></i>
                                        <p class="font-bold text-slate-700 text-xs">Tidak ada data pembelian ditemukan</p>
                                        <p class="text-[11px] text-slate-400">Klik "Tambah Pembelian" atau sesuaikan filter pencarian.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($pembelian->hasPages())
                <div class="px-3.5 py-2.5 border-t border-slate-100 bg-slate-50/50">
                    {{ $pembelian->links('vendor.pagination.v2') }}
                </div>
            @endif
        </div>

        <!-- 5. MODAL CREATE / EDIT PEMBELIAN MARKETING -->
        <div x-show="isModalOpen"
             x-cloak
             style="display: none;"
             class="fixed inset-0 z-50 overflow-y-auto"
             role="dialog"
             aria-modal="true">

            <div x-show="isModalOpen"
                 @click="bounceModal()"
                 class="fixed inset-0 bg-slate-900/55 backdrop-blur-xs transition-opacity"></div>

            <div class="flex min-h-full items-center justify-center p-4" @click.self="bounceModal()">
                <div x-show="isModalOpen"
                     :class="{ 'scale-[1.015] shadow-2xl': isBouncing }"
                     class="relative transform overflow-hidden rounded-xl bg-white text-left shadow-xl transition-all duration-150 sm:my-6 w-full max-w-3xl border border-slate-200/80">

                    <div class="px-5 py-3.5 bg-white border-b border-slate-200/80 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 border border-slate-200/80 bg-slate-50"
                                 style="color: {{ $themeColor1 }};">
                                <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-slate-900 tracking-tight" x-text="mode === 'create' ? 'Tambah Pembelian Marketing' : 'Edit Pembelian Marketing'"></h3>
                                <p class="text-[11px] text-slate-400">Lengkapi data bukti pembelian, supplier, dan item produk.</p>
                            </div>
                        </div>

                        <button type="button"
                                @click="closeModal()"
                                title="Tutup"
                                class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-400 hover:text-slate-600 flex items-center justify-center transition-colors cursor-pointer shrink-0">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>

                    <form id="formPembelian"
                          method="POST"
                          :action="mode === 'create' ? '{{ route('pembelianmarketing.store') }}' : `{{ url('pembelianmarketing') }}/${form.no_bukti}`"
                          @submit="handleSubmit($event)"
                          novalidate
                          class="p-4 sm:p-5 space-y-3 bg-white max-h-[80vh] overflow-y-auto">
                        @csrf
                        <template x-if="mode === 'edit'">
                            <input type="hidden" name="_method" value="PUT">
                        </template>

                        <div>
                            <div class="flex items-center gap-1.5 mb-2.5">
                                <i data-lucide="file-text" class="w-3.5 h-3.5" style="color: var(--theme-color-1, #2563eb);"></i>
                                <h4 class="text-xs font-bold text-slate-700">Informasi Pembelian</h4>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 items-start">
                                <div>
                                    <label for="tanggal_pemb" class="block text-xs font-bold text-slate-700 mb-1">
                                        Tanggal <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10"
                                             :class="(form.touched.tanggal && form.errors.tanggal) ? 'text-rose-500' : 'text-slate-400'">
                                            <i data-lucide="calendar" class="w-4 h-4"></i>
                                        </div>
                                        <input type="text"
                                               id="tanggal_pemb"
                                               name="tanggal"
                                               x-model="form.tanggal"
                                               @change="validate('tanggal')"
                                               placeholder="Pilih Tanggal"
                                               readonly
                                               :class="(form.touched.tanggal && form.errors.tanggal) ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                               class="flatpickr-date w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border bg-white text-slate-800 focus:outline-hidden focus:ring-2 transition cursor-pointer">
                                    </div>
                                    <template x-if="form.touched.tanggal && form.errors.tanggal">
                                        <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                            <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                            <span x-text="form.errors.tanggal"></span>
                                        </p>
                                    </template>
                                </div>

                                <div>
                                    <label for="kode_supplier_pemb" class="block text-xs font-bold text-slate-700 mb-1">
                                        Supplier <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10"
                                             :class="(form.touched.kode_supplier && form.errors.kode_supplier) ? 'text-rose-500' : 'text-slate-400'">
                                            <i data-lucide="truck" class="w-4 h-4"></i>
                                        </div>
                                        <select id="kode_supplier_pemb"
                                                name="kode_supplier"
                                                x-model="form.kode_supplier"
                                                @change="validate('kode_supplier')"
                                                :class="(form.touched.kode_supplier && form.errors.kode_supplier) ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                                class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 transition">
                                            <option value="">Pilih Supplier</option>
                                            @foreach ($suppliers as $sup)
                                                <option value="{{ $sup->kode_supplier }}">{{ $sup->kode_supplier }} - {{ $sup->nama_supplier }}</option>
                                            @endforeach
                                        </select>
                                        <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                            <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                        </div>
                                    </div>
                                    <template x-if="form.touched.kode_supplier && form.errors.kode_supplier">
                                        <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                            <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                            <span x-text="form.errors.kode_supplier"></span>
                                        </p>
                                    </template>
                                </div>

                                @if(in_array(auth()->user()->kode_cabang ?? 'PST', ['PST', ''], true))
<div>
                                    <label for="kode_cabang_pemb" class="block text-xs font-bold text-slate-700 mb-1">
                                        Cabang
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                            <i data-lucide="building-2" class="w-4 h-4"></i>
                                        </div>
                                        <select id="kode_cabang_pemb"
                                                name="kode_cabang"
                                                x-model="form.kode_cabang"
                                                class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                                            <option value="">Pusat (Default)</option>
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

                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <label for="jenis_transaksi_pemb" class="block text-xs font-bold text-slate-700 mb-1">
                                            Jenis <span class="text-rose-500">*</span>
                                        </label>
                                        <select id="jenis_transaksi_pemb"
                                                name="jenis_transaksi"
                                                x-model="form.jenis_transaksi"
                                                class="w-full h-[36px] px-2.5 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-hidden focus:border-[var(--theme-color-1)]">
                                            <option value="T">Tunai (T)</option>
                                            <option value="K">Kredit (K)</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="jenis_bayar_pemb" class="block text-xs font-bold text-slate-700 mb-1">
                                            Bayar <span class="text-rose-500">*</span>
                                        </label>
                                        <select id="jenis_bayar_pemb"
                                                name="jenis_bayar"
                                                x-model="form.jenis_bayar"
                                                class="w-full h-[36px] px-2.5 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-hidden focus:border-[var(--theme-color-1)]">
                                            <option value="TN">Tunai</option>
                                            <option value="TR">Transfer</option>
                                            <option value="TP">Titipan</option>
                                            <option value="GR">Giro</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <template x-if="mode === 'create'">
                            <div class="pt-2 border-t border-slate-100">
                                <div class="flex items-center justify-between mb-2">
                                    <div class="flex items-center gap-1.5">
                                        <i data-lucide="package" class="w-3.5 h-3.5" style="color: var(--theme-color-1, #2563eb);"></i>
                                        <h4 class="text-xs font-bold text-slate-700">Detail Produk</h4>
                                    </div>
                                    <button type="button"
                                            @click="addRow()"
                                            class="h-[28px] px-2.5 rounded-lg border border-slate-200 text-[11px] font-bold text-slate-700 hover:bg-slate-50 transition inline-flex items-center gap-1 cursor-pointer">
                                        <i data-lucide="plus" class="w-3 h-3"></i>
                                        <span>Tambah Baris</span>
                                    </button>
                                </div>

                                <div class="space-y-2">
                                    <template x-for="(row, idx) in form.rows" :key="idx">
                                        <div class="grid grid-cols-12 gap-1.5 items-center">
                                            <div class="col-span-5">
                                                <select :name="`items[${idx}][kode_produk]`"
                                                        x-model="row.kode_produk"
                                                        class="w-full h-[34px] px-2.5 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-hidden focus:border-[var(--theme-color-1)]">
                                                    <option value="">Pilih Produk</option>
                                                    @foreach ($produks as $p)
                                                        <option value="{{ $p->kode_produk }}">{{ $p->kode_produk }} - {{ $p->nama_produk }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-span-3">
                                                <input type="number" :name="`items[${idx}][harga_dus]`" x-model="row.harga_dus" min="0" placeholder="Harga Dus"
                                                       class="w-full h-[34px] px-2 text-right text-xs font-semibold font-mono-num rounded-lg border border-slate-200 bg-white">
                                            </div>
                                            <div class="col-span-3">
                                                <input type="number" :name="`items[${idx}][jumlah]`" x-model="row.jumlah" min="1" placeholder="Qty (Dus)"
                                                       class="w-full h-[34px] px-2 text-right text-xs font-semibold font-mono-num rounded-lg border border-slate-200 bg-white">
                                            </div>
                                            <div class="col-span-1 flex justify-center">
                                                <button type="button" @click="removeRow(idx)" class="w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center cursor-pointer" title="Hapus baris">
                                                    <i data-lucide="trash-2" class="w-3 h-3"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>

                        <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                            <button type="button"
                                    @click="closeModal()"
                                    class="btnCancelModal h-[34px] px-4 rounded-lg border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition cursor-pointer">
                                Batal
                            </button>
                            <button type="submit"
                                    :disabled="isSubmitting"
                                    :class="{ 'opacity-75 cursor-not-allowed pointer-events-none': isSubmitting }"
                                    style="background: linear-gradient(135deg, var(--theme-color-1, #2563eb), var(--theme-color-2, #1d4ed8));"
                                    class="h-[34px] px-4 rounded-lg text-white text-xs font-bold transition shadow-xs hover:opacity-90 flex items-center gap-1.5 cursor-pointer">
                                <template x-if="!isSubmitting">
                                    <span class="inline-flex items-center gap-1.5">
                                        <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                        <span>Simpan Data</span>
                                    </span>
                                </template>
                                <template x-if="isSubmitting">
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" viewBox="0 0 24 24" fill="none">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                        </svg>
                                        <span>Menyimpan...</span>
                                    </span>
                                </template>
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

        function confirmDeletePembelian(form, noBukti) {
            Swal.fire({
                title: 'Hapus Pembelian Marketing?',
                text: `Bukti ${noBukti} beserta seluruh detail produk akan dihapus permanen.`,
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

        function pembelianManagement() {
            return {
                isModalOpen: false,
                isBouncing: false,
                isSubmitting: false,
                mode: 'create',
                form: {
                    no_bukti: '',
                    tanggal: '{{ now()->toDateString() }}',
                    kode_supplier: '',
                    kode_cabang: '{{ in_array(auth()->user()->kode_cabang ?? "PST", ["PST", ""], true) ? "" : auth()->user()->kode_cabang }}',
                    jenis_transaksi: 'T',
                    jenis_bayar: 'TN',
                    rows: [{ kode_produk: '', harga_dus: 0, jumlah: 1 }],
                    touched: {},
                    errors: {},
                },

                bounceModal() {
                    this.isBouncing = true;
                    setTimeout(() => { this.isBouncing = false; }, 150);
                },

                addRow() {
                    this.form.rows.push({ kode_produk: '', harga_dus: 0, jumlah: 1 });
                    this.$nextTick(() => { if (window.lucide) window.lucide.createIcons(); });
                },

                removeRow(idx) {
                    if (this.form.rows.length > 1) this.form.rows.splice(idx, 1);
                },

                openCreateModal() {
                    this.mode = 'create';
                    this.isSubmitting = false;
                    this.form = {
                        no_bukti: '',
                        tanggal: '{{ now()->toDateString() }}',
                        kode_supplier: '',
                        kode_cabang: '{{ in_array(auth()->user()->kode_cabang ?? "PST", ["PST", ""], true) ? "" : auth()->user()->kode_cabang }}',
                        jenis_transaksi: 'T',
                        jenis_bayar: 'TN',
                        rows: [{ kode_produk: '', harga_dus: 0, jumlah: 1 }],
                        touched: {},
                        errors: {},
                    };
                    this.isModalOpen = true;
                    this.$nextTick(() => {
                        if (window.lucide) window.lucide.createIcons();
                        document.getElementById('kode_supplier_pemb')?.focus();
                    });
                },

                openEditModal(item) {
                    this.mode = 'edit';
                    this.isSubmitting = false;
                    this.form = {
                        no_bukti: item.no_bukti,
                        tanggal: item.tanggal,
                        kode_supplier: item.kode_supplier,
                        kode_cabang: item.kode_cabang ?? '',
                        jenis_transaksi: item.jenis_transaksi,
                        jenis_bayar: item.jenis_bayar,
                        rows: [{ kode_produk: '', harga_dus: 0, jumlah: 1 }],
                        touched: {},
                        errors: {},
                    };
                    this.isModalOpen = true;
                    this.$nextTick(() => {
                        if (window.lucide) window.lucide.createIcons();
                        document.getElementById('kode_supplier_pemb')?.focus();
                    });
                },

                closeModal() {
                    this.isModalOpen = false;
                },

                validate(field) {
                    this.form.touched[field] = true;
                    const val = this.form[field] !== null && this.form[field] !== undefined ? String(this.form[field]).trim() : '';
                    if (field === 'tanggal') this.form.errors.tanggal = !val ? 'Tanggal wajib diisi.' : '';
                    if (field === 'kode_supplier') this.form.errors.kode_supplier = !val ? 'Silahkan pilih supplier.' : '';
                },

                handleSubmit(event) {
                    ['tanggal', 'kode_supplier'].forEach(f => this.validate(f));
                    const firstError = ['tanggal', 'kode_supplier'].find(f => !!this.form.errors[f]);
                    if (firstError) {
                        event.preventDefault();
                        const idMap = { tanggal: 'tanggal_pemb', kode_supplier: 'kode_supplier_pemb' };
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
