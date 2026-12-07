@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#2563eb';
    $themeColor2 = $general_setting->theme_color_2 ?? '#1d4ed8';
@endphp

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endpush

<x-app-layout>
    <x-slot:title>Data Penjualan</x-slot:title>

    <div x-data="penjualanManagement()"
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
                    <span class="font-bold" style="color: {{ $themeColor1 }};">Penjualan</span>
                </div>
                <h1 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">Data Penjualan</h1>
                <p class="text-xs text-slate-500">Kelola faktur penjualan, pelanggan, salesman, potongan, dan status pembayaran.</p>
            </div>

            <div class="shrink-0">
                <a href="{{ route('penjualan.create') }}"
                   style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                   class="inline-flex items-center justify-center gap-1.5 h-[34px] px-4 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer whitespace-nowrap">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Tambah Penjualan</span>
                </a>
            </div>
        </div>

        <!-- 2. FILTER TOOLBAR (NO-LABEL) -->
        <div class="rounded-xl bg-white border border-slate-200/80 p-3 shadow-2xs">
            <form method="GET" action="{{ route('penjualan.index') }}">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2 items-center">
                    <div class="lg:col-span-3 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="search" class="w-3.5 h-3.5"></i>
                        </div>
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Cari no faktur atau nama pelanggan..."
                               class="w-full h-[34px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                    </div>

                    @if(in_array(auth()->user()->kode_cabang ?? 'PST', ['PST', ''], true))
<div class="lg:col-span-2 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                        </div>
                        <select name="kode_cabang"
                                class="w-full h-[34px] pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-700 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                            <option value="">Semua Cabang</option>
                            @foreach ($cabangs as $c)
                                <option value="{{ $c->kode_cabang }}" {{ request('kode_cabang') === $c->kode_cabang ? 'selected' : '' }}>
                                    {{ $c->kode_cabang }} - {{ $c->nama_cabang }}
                                </option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                        </div>
                    </div>
@endif

                    <div class="lg:col-span-2 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="tag" class="w-3.5 h-3.5"></i>
                        </div>
                        <select name="jenis_transaksi"
                                class="w-full h-[34px] pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-700 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                            <option value="">Semua Jenis</option>
                            <option value="T" {{ request('jenis_transaksi') === 'T' ? 'selected' : '' }}>Tunai (T)</option>
                            <option value="K" {{ request('jenis_transaksi') === 'K' ? 'selected' : '' }}>Kredit (K)</option>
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

                    <div class="lg:col-span-1 relative">
                        <input type="text"
                               name="sampai"
                               value="{{ request('sampai') }}"
                               placeholder="Sampai"
                               readonly
                               class="flatpickr-date w-full h-[34px] px-2.5 text-xs font-semibold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition cursor-pointer">
                    </div>

                    <div class="lg:col-span-2 flex items-center gap-1.5">
                        <button type="submit"
                                style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                                class="flex-1 inline-flex items-center justify-center gap-1.5 h-[34px] px-3.5 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer">
                            <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                            <span>Cari</span>
                        </button>

                        @if(request('search') || request('kode_cabang') || request('jenis_transaksi') || request('dari') || request('sampai'))
                            <a href="{{ route('penjualan.index') }}"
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
                            <th colspan="12" class="px-3.5 py-2">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="shopping-cart" class="w-3.5 h-3.5 text-white/80"></i>
                                        <span class="text-xs font-bold">Daftar Faktur Penjualan</span>
                                    </div>
                                    <span class="text-[11px] font-semibold text-white/80 font-mono-num">
                                        Total: {{ method_exists($penjualan, 'total') ? $penjualan->total() : $penjualan->count() }} Data
                                    </span>
                                </div>
                            </th>
                        </tr>
                        <tr class="text-[11px] font-bold uppercase tracking-wider text-white/90" style="background-color: {{ $themeColor2 }};">
                            <th class="py-2 px-3">No</th>
                            <th class="py-2 px-3">No. Faktur</th>
                            <th class="py-2 px-3">Tanggal</th>
                            <th class="py-2 px-3 min-w-[160px]">Pelanggan</th>
                            <th class="py-2 px-3">Salesman</th>
                            <th class="py-2 px-3">Cabang</th>
                            <th class="py-2 px-3 text-center">Jenis</th>
                            <th class="py-2 px-3 text-right">Bruto</th>
                            <th class="py-2 px-3 text-right">Potongan</th>
                            <th class="py-2 px-3 text-right">Netto</th>
                            <th class="py-2 px-3 text-center">Status</th>
                            <th class="py-2 px-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($penjualan as $d)
                            @php
                                $bruto = $d->details->sum('subtotal');
                                $pot = (int) $d->potongan + (int) $d->potongan_istimewa + (int) $d->penyesuaian;
                                $netto = $bruto - $pot + (int) $d->ppn;
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-1.5 px-3 font-mono-num text-slate-500">
                                    {{ $loop->iteration + ($penjualan->firstItem() ?? 1) - 1 }}
                                </td>
                                <td class="py-1.5 px-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold font-mono-num bg-slate-100 text-slate-800">
                                        {{ $d->no_faktur }}
                                    </span>
                                </td>
                                <td class="py-1.5 px-3 font-mono-num text-slate-600">
                                    {{ $d->tanggal }}
                                </td>
                                <td class="py-1.5 px-3 font-bold text-slate-800">
                                    {{ $d->pelanggan->nama_pelanggan ?? $d->kode_pelanggan }}
                                </td>
                                <td class="py-1.5 px-3 text-slate-700">
                                    {{ $d->salesman->nama_salesman ?? $d->kode_salesman }}
                                </td>
                                <td class="py-1.5 px-3 font-semibold text-slate-700">
                                    {{ $d->salesman->kode_cabang ?? '-' }}
                                </td>
                                <td class="py-1.5 px-3 text-center">
                                    @if ($d->jenis_transaksi === 'T')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700">Tunai</span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-50 text-amber-700">Kredit</span>
                                    @endif
                                </td>
                                <td class="py-1.5 px-3 text-right font-mono-num text-slate-700">
                                    {{ number_format($bruto, 0, ',', '.') }}
                                </td>
                                <td class="py-1.5 px-3 text-right font-mono-num text-rose-600">
                                    {{ $pot > 0 ? number_format($pot, 0, ',', '.') : '-' }}
                                </td>
                                <td class="py-1.5 px-3 text-right font-mono-num font-bold text-slate-800">
                                    {{ number_format($netto, 0, ',', '.') }}
                                </td>
                                <td class="py-1.5 px-3 text-center">
                                    @if ($d->status_batal === '1')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-rose-50 text-rose-700">Batal</span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-blue-50 text-blue-700">Aktif</span>
                                    @endif
                                </td>
                                <td class="py-1.5 px-3">
                                    <div class="flex items-center justify-center gap-1">
                                        <a href="{{ route('penjualan.show', $d->no_faktur) }}"
                                           title="Detail Faktur"
                                           class="w-6 h-6 rounded-md bg-blue-50 hover:bg-blue-100 text-blue-600 flex items-center justify-center transition">
                                            <i data-lucide="file-text" class="w-3 h-3"></i>
                                        </a>

                                        <div class="relative" x-data="{ printMenu: false }" @click.outside="printMenu = false">
                                            <button type="button"
                                                    @click="printMenu = !printMenu"
                                                    title="Cetak Dokumen"
                                                    class="w-6 h-6 rounded-md bg-emerald-50 hover:bg-emerald-100 text-emerald-600 flex items-center justify-center transition cursor-pointer">
                                                <i data-lucide="printer" class="w-3 h-3"></i>
                                            </button>
                                            <div x-show="printMenu"
                                                 x-cloak
                                                 style="display: none;"
                                                 class="absolute right-0 mt-1 w-40 rounded-lg bg-white shadow-lg border border-slate-200 py-1 z-30 text-left">
                                                <a href="{{ route('penjualan.cetakfaktur', $d->no_faktur) }}"
                                                   target="_blank"
                                                   class="flex items-center gap-2 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-blue-600">
                                                    <i data-lucide="receipt" class="w-3.5 h-3.5"></i>
                                                    <span>Cetak Faktur</span>
                                                </a>
                                                <a href="{{ route('penjualan.cetaksuratjalan', [$d->no_faktur, 1]) }}"
                                                   target="_blank"
                                                   class="flex items-center gap-2 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-blue-600">
                                                    <i data-lucide="truck" class="w-3.5 h-3.5"></i>
                                                    <span>Surat Jalan 1</span>
                                                </a>
                                                <a href="{{ route('penjualan.cetaksuratjalan', [$d->no_faktur, 2]) }}"
                                                   target="_blank"
                                                   class="flex items-center gap-2 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-blue-600">
                                                    <i data-lucide="truck" class="w-3.5 h-3.5"></i>
                                                    <span>Surat Jalan 2</span>
                                                </a>
                                            </div>
                                        </div>

                                        @if ($d->status_batal !== '1')
                                            <button type="button"
                                                    @click="openBatalModal(@js($d->no_faktur), @js($d->pelanggan->nama_pelanggan ?? $d->kode_pelanggan), @js($d->keterangan ?? ''))"
                                                    title="Batalkan Faktur"
                                                    class="w-6 h-6 rounded-md bg-slate-100 hover:bg-rose-100 text-slate-600 hover:text-rose-600 flex items-center justify-center transition cursor-pointer">
                                                <i data-lucide="ban" class="w-3 h-3"></i>
                                            </button>
                                        @endif

                                        <a href="{{ route('penjualan.edit', $d->no_faktur) }}"
                                           title="Edit Penjualan"
                                           class="w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 flex items-center justify-center transition">
                                            <i data-lucide="pencil" class="w-3 h-3"></i>
                                        </a>

                                        <form method="POST"
                                              action="{{ route('penjualan.destroy', $d->no_faktur) }}"
                                              class="inline-flex m-0 p-0 deleteform">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    onclick="confirmDeletePenjualan(this.closest('form'), @js($d->no_faktur))"
                                                    title="Hapus Faktur"
                                                    class="btn-delete w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition cursor-pointer">
                                                <i data-lucide="trash-2" class="w-3 h-3"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="py-10 text-center text-slate-400">
                                    <div class="flex flex-col items-center justify-center gap-1.5">
                                        <i data-lucide="shopping-cart" class="w-8 h-8 text-slate-300"></i>
                                        <p class="font-bold text-slate-700 text-xs">Tidak ada data penjualan ditemukan</p>
                                        <p class="text-[11px] text-slate-400">Klik "Tambah Penjualan" atau sesuaikan filter pencarian.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($penjualan->hasPages())
                <div class="px-3.5 py-2.5 border-t border-slate-100 bg-slate-50/50">
                    {{ $penjualan->links('vendor.pagination.v2') }}
                </div>
            @endif
        </div>

        <!-- 5. MODAL CREATE / EDIT PENJUALAN -->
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
                                <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-slate-900 tracking-tight" x-text="mode === 'create' ? 'Tambah Faktur Penjualan' : 'Edit Faktur Penjualan'"></h3>
                                <p class="text-[11px] text-slate-400">Lengkapi informasi faktur, pelanggan, salesman, dan item produk.</p>
                            </div>
                        </div>

                        <button type="button"
                                @click="closeModal()"
                                title="Tutup"
                                class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-400 hover:text-slate-600 flex items-center justify-center transition-colors cursor-pointer shrink-0">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>

                    <form id="formPenjualan"
                          method="POST"
                          :action="mode === 'create' ? '{{ route('penjualan.store') }}' : `{{ url('penjualan') }}/${form.no_faktur}`"
                          @submit="handleSubmit($event)"
                          novalidate
                          class="p-4 sm:p-5 space-y-3 bg-white max-h-[80vh] overflow-y-auto">
                        @csrf
                        <template x-if="mode === 'edit'">
                            <input type="hidden" name="_method" value="PUT">
                        </template>

                        <!-- Seksi 1: Header Faktur -->
                        <div>
                            <div class="flex items-center gap-1.5 mb-2.5">
                                <i data-lucide="file-text" class="w-3.5 h-3.5" style="color: var(--theme-color-1, #2563eb);"></i>
                                <h4 class="text-xs font-bold text-slate-700">Informasi Faktur</h4>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 items-start">
                                <div>
                                    <label for="tanggal_penj" class="block text-xs font-bold text-slate-700 mb-1">
                                        Tanggal Faktur <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10"
                                             :class="(form.touched.tanggal && form.errors.tanggal) ? 'text-rose-500' : 'text-slate-400'">
                                            <i data-lucide="calendar" class="w-4 h-4"></i>
                                        </div>
                                        <input type="text"
                                               id="tanggal_penj"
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
                                    <label for="kode_salesman_penj" class="block text-xs font-bold text-slate-700 mb-1">
                                        Salesman <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10"
                                             :class="(form.touched.kode_salesman && form.errors.kode_salesman) ? 'text-rose-500' : 'text-slate-400'">
                                            <i data-lucide="user-check" class="w-4 h-4"></i>
                                        </div>
                                        <select id="kode_salesman_penj"
                                                name="kode_salesman"
                                                x-model="form.kode_salesman"
                                                @change="validate('kode_salesman')"
                                                :class="(form.touched.kode_salesman && form.errors.kode_salesman) ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                                class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 transition">
                                            <option value="">Pilih Salesman</option>
                                            @foreach ($salesmen as $s)
                                                <option value="{{ $s->kode_salesman }}">{{ $s->kode_cabang }} - {{ $s->nama_salesman }}</option>
                                            @endforeach
                                        </select>
                                        <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                            <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                        </div>
                                    </div>
                                    <template x-if="form.touched.kode_salesman && form.errors.kode_salesman">
                                        <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                            <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                            <span x-text="form.errors.kode_salesman"></span>
                                        </p>
                                    </template>
                                </div>

                                <div class="sm:col-span-2">
                                    <label for="kode_pelanggan_penj" class="block text-xs font-bold text-slate-700 mb-1">
                                        Pelanggan <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10"
                                             :class="(form.touched.kode_pelanggan && form.errors.kode_pelanggan) ? 'text-rose-500' : 'text-slate-400'">
                                            <i data-lucide="store" class="w-4 h-4"></i>
                                        </div>
                                        <select id="kode_pelanggan_penj"
                                                name="kode_pelanggan"
                                                x-model="form.kode_pelanggan"
                                                @change="validate('kode_pelanggan')"
                                                :class="(form.touched.kode_pelanggan && form.errors.kode_pelanggan) ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                                class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 transition">
                                            <option value="">Pilih Pelanggan</option>
                                            @foreach ($pelanggans as $plg)
                                                <option value="{{ $plg->kode_pelanggan }}">{{ $plg->kode_pelanggan }} - {{ $plg->nama_pelanggan }}</option>
                                            @endforeach
                                        </select>
                                        <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                            <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                        </div>
                                    </div>
                                    <template x-if="form.touched.kode_pelanggan && form.errors.kode_pelanggan">
                                        <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                            <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                            <span x-text="form.errors.kode_pelanggan"></span>
                                        </p>
                                    </template>
                                </div>

                                <div>
                                    <label for="jenis_transaksi_penj" class="block text-xs font-bold text-slate-700 mb-1">
                                        Jenis Transaksi <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                            <i data-lucide="wallet" class="w-4 h-4"></i>
                                        </div>
                                        <select id="jenis_transaksi_penj"
                                                name="jenis_transaksi"
                                                x-model="form.jenis_transaksi"
                                                class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                                            <option value="T">Tunai (T)</option>
                                            <option value="K">Kredit (K)</option>
                                        </select>
                                        <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                            <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label for="jenis_bayar_penj" class="block text-xs font-bold text-slate-700 mb-1">
                                        Metode Bayar <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                            <i data-lucide="credit-card" class="w-4 h-4"></i>
                                        </div>
                                        <select id="jenis_bayar_penj"
                                                name="jenis_bayar"
                                                x-model="form.jenis_bayar"
                                                class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                                            <option value="TN">Tunai (TN)</option>
                                            <option value="TP">Titipan (TP)</option>
                                            <option value="TR">Transfer (TR)</option>
                                            <option value="GR">Giro (GR)</option>
                                        </select>
                                        <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                            <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Seksi 2: Item Produk (Create Mode) -->
                        <template x-if="mode === 'create'">
                            <div class="pt-2 border-t border-slate-100">
                                <div class="flex items-center justify-between mb-2">
                                    <div class="flex items-center gap-1.5">
                                        <i data-lucide="package" class="w-3.5 h-3.5" style="color: var(--theme-color-1, #2563eb);"></i>
                                        <h4 class="text-xs font-bold text-slate-700">Detail Item Produk</h4>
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
                                            <div class="col-span-6">
                                                <select :name="`items[${idx}][kode_harga]`"
                                                        x-model="row.kode_harga"
                                                        class="w-full h-[34px] px-2.5 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-hidden focus:border-[var(--theme-color-1)]">
                                                    <option value="">Pilih Harga Produk</option>
                                                    @foreach ($hargas as $h)
                                                        <option value="{{ $h->kode_harga }}">{{ $h->kode_cabang }} | {{ $h->produk->nama_produk ?? $h->kode_produk }} (Rp {{ number_format($h->harga_dus, 0, ',', '.') }}/dus)</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-span-2">
                                                <input type="number" :name="`items[${idx}][dus]`" x-model="row.dus" min="0" placeholder="Dus"
                                                       class="w-full h-[34px] px-2 text-right text-xs font-semibold font-mono-num rounded-lg border border-slate-200 bg-white">
                                            </div>
                                            <div class="col-span-2">
                                                <input type="number" :name="`items[${idx}][pack]`" x-model="row.pack" min="0" placeholder="Pack"
                                                       class="w-full h-[34px] px-2 text-right text-xs font-semibold font-mono-num rounded-lg border border-slate-200 bg-white">
                                            </div>
                                            <div class="col-span-1">
                                                <input type="number" :name="`items[${idx}][pcs]`" x-model="row.pcs" min="0" placeholder="Pcs"
                                                       class="w-full h-[34px] px-1.5 text-right text-xs font-semibold font-mono-num rounded-lg border border-slate-200 bg-white">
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

                        <!-- Seksi 3: Potongan & Keterangan -->
                        <div class="pt-2 border-t border-slate-100">
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 items-start">
                                <div>
                                    <label for="potongan_penj" class="block text-xs font-bold text-slate-700 mb-1">Potongan (Rp)</label>
                                    <input type="number" id="potongan_penj" name="potongan" x-model="form.potongan" min="0"
                                           class="w-full h-[36px] px-3 text-xs font-semibold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                </div>
                                <div>
                                    <label for="ppn_penj" class="block text-xs font-bold text-slate-700 mb-1">PPN (Rp)</label>
                                    <input type="number" id="ppn_penj" name="ppn" x-model="form.ppn" min="0"
                                           class="w-full h-[36px] px-3 text-xs font-semibold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                </div>
                                <div>
                                    <label for="keterangan_penj" class="block text-xs font-bold text-slate-700 mb-1">Keterangan</label>
                                    <input type="text" id="keterangan_penj" name="keterangan" x-model="form.keterangan" placeholder="Opsional"
                                           class="w-full h-[36px] px-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                </div>
                            </div>
                        </div>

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

        <!-- 6. MODAL BATAL FAKTUR -->
        <div x-show="batalModalOpen"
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
                            <i data-lucide="ban" class="w-4 h-4 text-rose-600"></i>
                            <h3 class="text-sm font-bold text-slate-900">Batalkan Faktur <span class="font-mono-num" x-text="batalForm.no_faktur"></span></h3>
                        </div>
                        <button type="button" @click="batalModalOpen = false" class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center cursor-pointer">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>
                    <form method="POST"
                          :action="`{{ url('penjualan') }}/${batalForm.no_faktur}/batalfaktur`"
                          @submit="handleBatalSubmit($event)"
                          novalidate
                          class="p-5 space-y-3">
                        @csrf
                        @method('PUT')
                        <div class="text-xs text-slate-600 bg-rose-50/70 border border-rose-200/70 rounded-lg p-3">
                            Faktur <strong class="font-mono-num" x-text="batalForm.no_faktur"></strong> (<span x-text="batalForm.nama_pelanggan"></span>) akan diubah menjadi <strong>Faktur Batal</strong>.
                        </div>
                        <div>
                            <textarea name="keterangan"
                                      id="batal_keterangan"
                                      x-model="batalForm.keterangan"
                                      rows="3"
                                      placeholder="Alasan faktur dibatalkan *"
                                      :class="batalForm.error ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-rose-500 focus:ring-rose-500/20'"
                                      class="w-full px-3 py-2 text-xs font-semibold rounded-lg border focus:outline-hidden focus:ring-2"></textarea>
                            <template x-if="batalForm.error">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                    <span x-text="batalForm.error"></span>
                                </p>
                            </template>
                        </div>
                        <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                            <button type="button" @click="batalModalOpen = false" class="h-[34px] px-4 rounded-lg border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 cursor-pointer">Batal</button>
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

        function confirmDeletePenjualan(form, noFaktur) {
            Swal.fire({
                title: 'Hapus Faktur Penjualan?',
                text: `Faktur ${noFaktur} beserta seluruh detail item akan dihapus permanen.`,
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

        function penjualanManagement() {
            return {
                isModalOpen: false,
                batalModalOpen: false,
                isBouncing: false,
                isSubmitting: false,
                mode: 'create',
                batalForm: {
                    no_faktur: '',
                    nama_pelanggan: '',
                    keterangan: '',
                    error: '',
                },
                form: {
                    no_faktur: '',
                    tanggal: '{{ now()->toDateString() }}',
                    kode_pelanggan: '',
                    kode_salesman: '',
                    jenis_transaksi: 'T',
                    jenis_bayar: 'TN',
                    potongan: 0,
                    ppn: 0,
                    keterangan: '',
                    rows: [{ kode_harga: '', dus: 1, pack: 0, pcs: 0 }],
                    touched: {},
                    errors: {},
                },

                bounceModal() {
                    this.isBouncing = true;
                    setTimeout(() => { this.isBouncing = false; }, 150);
                },

                addRow() {
                    this.form.rows.push({ kode_harga: '', dus: 0, pack: 0, pcs: 0 });
                    this.$nextTick(() => { if (window.lucide) window.lucide.createIcons(); });
                },

                removeRow(idx) {
                    if (this.form.rows.length > 1) this.form.rows.splice(idx, 1);
                },

                openCreateModal() {
                    this.mode = 'create';
                    this.isSubmitting = false;
                    this.form = {
                        no_faktur: '',
                        tanggal: '{{ now()->toDateString() }}',
                        kode_pelanggan: '',
                        kode_salesman: '',
                        jenis_transaksi: 'T',
                        jenis_bayar: 'TN',
                        potongan: 0,
                        ppn: 0,
                        keterangan: '',
                        rows: [{ kode_harga: '', dus: 1, pack: 0, pcs: 0 }],
                        touched: {},
                        errors: {},
                    };
                    this.isModalOpen = true;
                    this.$nextTick(() => {
                        if (window.lucide) window.lucide.createIcons();
                        document.getElementById('kode_salesman_penj')?.focus();
                    });
                },

                openEditModal(item) {
                    this.mode = 'edit';
                    this.isSubmitting = false;
                    this.form = {
                        no_faktur: item.no_faktur,
                        tanggal: item.tanggal,
                        kode_pelanggan: item.kode_pelanggan,
                        kode_salesman: item.kode_salesman,
                        jenis_transaksi: item.jenis_transaksi,
                        jenis_bayar: item.jenis_bayar,
                        potongan: item.potongan ?? 0,
                        ppn: item.ppn ?? 0,
                        keterangan: item.keterangan ?? '',
                        rows: [{ kode_harga: '', dus: 0, pack: 0, pcs: 0 }],
                        touched: {},
                        errors: {},
                    };
                    this.isModalOpen = true;
                    this.$nextTick(() => {
                        if (window.lucide) window.lucide.createIcons();
                        document.getElementById('kode_salesman_penj')?.focus();
                    });
                },

                closeModal() {
                    this.isModalOpen = false;
                },

                openBatalModal(noFaktur, namaPelanggan, keterangan) {
                    this.isSubmitting = false;
                    this.batalForm = {
                        no_faktur: noFaktur,
                        nama_pelanggan: namaPelanggan,
                        keterangan: keterangan || '',
                        error: '',
                    };
                    this.batalModalOpen = true;
                    this.$nextTick(() => {
                        if (window.lucide) window.lucide.createIcons();
                        document.getElementById('batal_keterangan')?.focus();
                    });
                },

                handleBatalSubmit(event) {
                    if (!String(this.batalForm.keterangan || '').trim()) {
                        event.preventDefault();
                        this.batalForm.error = 'Alasan faktur dibatalkan wajib diisi.';
                        this.$nextTick(() => document.getElementById('batal_keterangan')?.focus());
                        return;
                    }
                    this.batalForm.error = '';
                    this.isSubmitting = true;
                },

                validate(field) {
                    this.form.touched[field] = true;
                    const val = this.form[field] !== null && this.form[field] !== undefined ? String(this.form[field]).trim() : '';
                    if (field === 'tanggal') this.form.errors.tanggal = !val ? 'Tanggal faktur wajib diisi.' : '';
                    if (field === 'kode_salesman') this.form.errors.kode_salesman = !val ? 'Silahkan pilih salesman.' : '';
                    if (field === 'kode_pelanggan') this.form.errors.kode_pelanggan = !val ? 'Silahkan pilih pelanggan.' : '';
                },

                handleSubmit(event) {
                    ['tanggal', 'kode_salesman', 'kode_pelanggan'].forEach(f => this.validate(f));
                    const firstError = ['tanggal', 'kode_salesman', 'kode_pelanggan'].find(f => !!this.form.errors[f]);
                    if (firstError) {
                        event.preventDefault();
                        const idMap = { tanggal: 'tanggal_penj', kode_salesman: 'kode_salesman_penj', kode_pelanggan: 'kode_pelanggan_penj' };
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
