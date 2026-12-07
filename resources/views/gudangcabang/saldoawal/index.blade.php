@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#2563eb';
    $themeColor2 = $general_setting->theme_color_2 ?? '#1d4ed8';
    $bulanList = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
@endphp

<x-app-layout>
    <x-slot:title>Saldo Awal Gudang Cabang</x-slot:title>

    <div x-data="saldoAwalManagement()"
         class="w-full space-y-3.5"
         style="--theme-color-1: {{ $themeColor1 }}; --theme-color-2: {{ $themeColor2 }};">

        <!-- 1. PAGE TITLE BAR -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-1.5 text-[11px] font-semibold text-slate-400 mb-0.5">
                    <a href="{{ route('dashboard') }}" class="hover:text-slate-600 transition-colors">Home</a>
                    <span>/</span>
                    <span>Gudang</span>
                    <span>/</span>
                    <span class="font-bold" style="color: {{ $themeColor1 }};">Saldo Awal Gudang Cabang</span>
                </div>
                <h1 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">Saldo Awal Gudang Cabang</h1>
                <p class="text-xs text-slate-500">Kelola saldo awal stok Good &amp; Bad per cabang, bulan, dan tahun.</p>
            </div>

            <div class="shrink-0">
                <button type="button"
                        @click="openCreateModal()"
                        style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                        class="inline-flex items-center justify-center gap-1.5 h-[34px] px-4 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer whitespace-nowrap">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Tambah Saldo Awal</span>
                </button>
            </div>
        </div>

        <!-- 2. STATISTIC CARDS STRIP -->
        <div class="relative overflow-hidden rounded-xl text-white shadow-xs hover:shadow-md transition duration-200"
             style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});">
            <div class="grid grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-white/15 relative z-10">
                <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Total Dokumen</span>
                        <span class="text-lg sm:text-xl font-black text-white font-mono-num block leading-tight">{{ number_format($stats['total']) }}</span>
                        <span class="text-[10px] text-white/55 block">Saldo awal tercatat</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                        <i data-lucide="clipboard-list" class="w-9 h-9"></i>
                    </div>
                </div>

                <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Kondisi Good</span>
                        <span class="text-lg sm:text-xl font-black text-white font-mono-num block leading-tight">{{ number_format($stats['good']) }}</span>
                        <span class="text-[10px] text-white/55 block">Stok baik</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                        <i data-lucide="package-check" class="w-9 h-9"></i>
                    </div>
                </div>

                <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Kondisi Bad</span>
                        <span class="text-lg sm:text-xl font-black text-white font-mono-num block leading-tight">{{ number_format($stats['bad']) }}</span>
                        <span class="text-[10px] text-white/55 block">Stok rusak / bad</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                        <i data-lucide="package-x" class="w-9 h-9"></i>
                    </div>
                </div>

                <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Total Qty (Pcs)</span>
                        <span class="text-lg sm:text-xl font-black text-white font-mono-num block leading-tight">{{ number_format($stats['total_qty']) }}</span>
                        <span class="text-[10px] text-white/55 block">Akumulasi seluruh item</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                        <i data-lucide="boxes" class="w-9 h-9"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. FILTER TOOLBAR (NO-LABEL) -->
        <div class="rounded-xl bg-white border border-slate-200/80 p-3 shadow-2xs">
            <form method="GET" action="{{ route('sagudangcabang.index') }}">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2 items-center">
                    @if(in_array(auth()->user()->kode_cabang ?? 'PST', ['PST', ''], true))
<div class="lg:col-span-3 relative">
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

                    <div class="lg:col-span-3 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                        </div>
                        <select name="bulan"
                                class="w-full h-[34px] pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-700 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                            <option value="">Semua Bulan</option>
                            @foreach ($bulanList as $num => $nama)
                                <option value="{{ $num }}" {{ (string) request('bulan') === (string) $num ? 'selected' : '' }}>{{ $nama }}</option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                        </div>
                    </div>

                    <div class="lg:col-span-2 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="calendar-range" class="w-3.5 h-3.5"></i>
                        </div>
                        <input type="number"
                               name="tahun"
                               value="{{ request('tahun') }}"
                               placeholder="Tahun (mis. {{ date('Y') }})"
                               class="w-full h-[34px] pl-8 pr-3 text-xs font-semibold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                    </div>

                    <div class="lg:col-span-2 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="layers" class="w-3.5 h-3.5"></i>
                        </div>
                        <select name="kondisi"
                                class="w-full h-[34px] pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-700 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                            <option value="">Semua Kondisi</option>
                            <option value="GS" {{ request('kondisi') === 'GS' ? 'selected' : '' }}>Good Stok (GS)</option>
                            <option value="BS" {{ request('kondisi') === 'BS' ? 'selected' : '' }}>Bad Stok (BS)</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                        </div>
                    </div>

                    <div class="lg:col-span-2 flex items-center gap-1.5">
                        <button type="submit"
                                style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                                class="flex-1 inline-flex items-center justify-center gap-1.5 h-[34px] px-3.5 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer">
                            <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                            <span>Cari</span>
                        </button>

                        @if(request('kode_cabang') || request('bulan') || request('tahun') || request('kondisi'))
                            <a href="{{ route('sagudangcabang.index') }}"
                               title="Reset Filter"
                               class="inline-flex items-center justify-center h-[34px] px-3 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-xs font-bold transition">
                                <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <!-- 4. DATA TABLE (KOMPAK ~36px) -->
        <div class="rounded-xl bg-white border border-slate-200/80 shadow-2xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                            <th colspan="9" class="px-3.5 py-2">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="clipboard-list" class="w-3.5 h-3.5 text-white/80"></i>
                                        <span class="text-xs font-bold">Daftar Saldo Awal Gudang Cabang</span>
                                    </div>
                                    <span class="text-[11px] font-semibold text-white/80 font-mono-num">
                                        Total: {{ method_exists($saldoAwal, 'total') ? $saldoAwal->total() : $saldoAwal->count() }} Data
                                    </span>
                                </div>
                            </th>
                        </tr>
                        <tr class="text-[11px] font-bold uppercase tracking-wider text-white/90" style="background-color: {{ $themeColor2 }};">
                            <th class="py-2 px-3">No</th>
                            <th class="py-2 px-3">Kode Saldo Awal</th>
                            <th class="py-2 px-3">Cabang</th>
                            <th class="py-2 px-3">Bulan</th>
                            <th class="py-2 px-3">Tahun</th>
                            <th class="py-2 px-3 text-center">Kondisi</th>
                            <th class="py-2 px-3 text-right">Item Produk</th>
                            <th class="py-2 px-3 text-right">Total Qty (Pcs)</th>
                            <th class="py-2 px-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($saldoAwal as $d)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-1.5 px-3 font-mono-num text-slate-500">
                                    {{ $loop->iteration + ($saldoAwal->firstItem() ?? 1) - 1 }}
                                </td>
                                <td class="py-1.5 px-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold font-mono-num bg-slate-100 text-slate-800">
                                        {{ $d->kode_saldo_awal }}
                                    </span>
                                </td>
                                <td class="py-1.5 px-3 font-bold text-slate-800">
                                    {{ $d->cabang->nama_cabang ?? $d->kode_cabang }}
                                </td>
                                <td class="py-1.5 px-3 text-slate-700">
                                    {{ $bulanList[(int) $d->bulan] ?? $d->bulan }}
                                </td>
                                <td class="py-1.5 px-3 font-mono-num text-slate-700">
                                    {{ $d->tahun }}
                                </td>
                                <td class="py-1.5 px-3 text-center">
                                    @if (in_array($d->kondisi, ['GS', 'G'], true))
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700">Good Stok ({{ $d->kondisi }})</span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-rose-50 text-rose-700">Bad Stok ({{ $d->kondisi }})</span>
                                    @endif
                                </td>
                                <td class="py-1.5 px-3 text-right font-mono-num text-slate-700">
                                    {{ $d->details->count() }}
                                </td>
                                <td class="py-1.5 px-3 text-right font-mono-num font-bold text-slate-800">
                                    {{ number_format($d->details->sum('jumlah'), 0, ',', '.') }}
                                </td>
                                <td class="py-1.5 px-3">
                                    <div class="flex items-center justify-center gap-1">
                                        <button type="button"
                                                @click="openEditModal({{ json_encode([
                                                    'kode_saldo_awal' => $d->kode_saldo_awal,
                                                    'bulan' => $d->bulan,
                                                    'tahun' => $d->tahun,
                                                    'kondisi' => $d->kondisi,
                                                    'kode_cabang' => $d->kode_cabang,
                                                    'details' => $d->details->map(fn($dt) => ['kode_produk' => $dt->kode_produk, 'jumlah' => $dt->jumlah])->values(),
                                                ]) }})"
                                                title="Edit Saldo Awal"
                                                class="w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 flex items-center justify-center transition cursor-pointer">
                                            <i data-lucide="pencil" class="w-3 h-3"></i>
                                        </button>

                                        <form method="POST"
                                              action="{{ route('sagudangcabang.destroy', $d->kode_saldo_awal) }}"
                                              class="inline-flex m-0 p-0 deleteform">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    onclick="confirmDeleteSaldoAwal(this.closest('form'), @js($d->kode_saldo_awal))"
                                                    title="Hapus Saldo Awal"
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
                                        <i data-lucide="clipboard-list" class="w-8 h-8 text-slate-300"></i>
                                        <p class="font-bold text-slate-700 text-xs">Belum ada data saldo awal gudang cabang</p>
                                        <p class="text-[11px] text-slate-400">Klik tombol "Tambah Saldo Awal" untuk mulai menginput data.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($saldoAwal->hasPages())
                <div class="px-3.5 py-2.5 border-t border-slate-100 bg-slate-50/50">
                    {{ $saldoAwal->links('vendor.pagination.v2') }}
                </div>
            @endif
        </div>

        <!-- 5. MODAL CREATE / EDIT SALDO AWAL (STATIC BACKDROP) -->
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
                                <i data-lucide="clipboard-list" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-slate-900 tracking-tight" x-text="mode === 'create' ? 'Tambah Saldo Awal Gudang Cabang' : 'Edit Saldo Awal Gudang Cabang'"></h3>
                                <p class="text-[11px] text-slate-400">Input jumlah saldo awal per produk (dalam satuan Pcs).</p>
                            </div>
                        </div>

                        <button type="button"
                                @click="closeModal()"
                                title="Tutup"
                                class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-400 hover:text-slate-600 flex items-center justify-center transition-colors cursor-pointer shrink-0">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>

                    <form id="formSaldoAwal"
                          method="POST"
                          :action="mode === 'create' ? '{{ route('sagudangcabang.store') }}' : `{{ url('sagudangcabang') }}/${form.kode_saldo_awal}`"
                          @submit="handleSubmit($event)"
                          novalidate
                          class="p-4 sm:p-5 space-y-3 bg-white max-h-[80vh] overflow-y-auto">
                        @csrf
                        <template x-if="mode === 'edit'">
                            <input type="hidden" name="_method" value="PUT">
                        </template>

                        <!-- Header Periode & Cabang -->
                        <div>
                            <div class="flex items-center gap-1.5 mb-2.5">
                                <i data-lucide="calendar" class="w-3.5 h-3.5" style="color: var(--theme-color-1, #2563eb);"></i>
                                <h4 class="text-xs font-bold text-slate-700">Periode &amp; Cabang</h4>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-4 gap-2.5 items-start">
                                @if(in_array(auth()->user()->kode_cabang ?? 'PST', ['PST', ''], true))
<div>
                                    <label for="kode_cabang_sa" class="block text-xs font-bold text-slate-700 mb-1">
                                        Cabang <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10"
                                             :class="(form.touched.kode_cabang && form.errors.kode_cabang) ? 'text-rose-500' : 'text-slate-400'">
                                            <i data-lucide="building-2" class="w-4 h-4"></i>
                                        </div>
                                        <select id="kode_cabang_sa"
                                                name="kode_cabang"
                                                x-model="form.kode_cabang"
                                                @change="validate('kode_cabang')"
                                                :class="(form.touched.kode_cabang && form.errors.kode_cabang) ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                                class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 transition">
                                            <option value="">Pilih Cabang</option>
                                            @foreach ($cabangs as $c)
                                                <option value="{{ $c->kode_cabang }}">{{ $c->kode_cabang }} - {{ $c->nama_cabang }}</option>
                                            @endforeach
                                        </select>
                                        <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                            <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                        </div>
                                    </div>
                                    <template x-if="form.touched.kode_cabang && form.errors.kode_cabang">
                                        <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                            <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                            <span x-text="form.errors.kode_cabang"></span>
                                        </p>
                                    </template>
                                </div>
@else
<input type="hidden" name="kode_cabang" value="{{ auth()->user()->kode_cabang }}">
@endif

                                <div>
                                    <label for="bulan_sa" class="block text-xs font-bold text-slate-700 mb-1">
                                        Bulan <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10"
                                             :class="(form.touched.bulan && form.errors.bulan) ? 'text-rose-500' : 'text-slate-400'">
                                            <i data-lucide="calendar" class="w-4 h-4"></i>
                                        </div>
                                        <select id="bulan_sa"
                                                name="bulan"
                                                x-model="form.bulan"
                                                @change="validate('bulan')"
                                                :class="(form.touched.bulan && form.errors.bulan) ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                                class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 transition">
                                            <option value="">Pilih Bulan</option>
                                            @foreach ($bulanList as $num => $nama)
                                                <option value="{{ $num }}">{{ $nama }}</option>
                                            @endforeach
                                        </select>
                                        <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                            <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                        </div>
                                    </div>
                                    <template x-if="form.touched.bulan && form.errors.bulan">
                                        <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                            <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                            <span x-text="form.errors.bulan"></span>
                                        </p>
                                    </template>
                                </div>

                                <div>
                                    <label for="tahun_sa" class="block text-xs font-bold text-slate-700 mb-1">
                                        Tahun <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10"
                                             :class="(form.touched.tahun && form.errors.tahun) ? 'text-rose-500' : 'text-slate-400'">
                                            <i data-lucide="calendar-range" class="w-4 h-4"></i>
                                        </div>
                                        <input type="number"
                                               id="tahun_sa"
                                               name="tahun"
                                               x-model="form.tahun"
                                               @input="validate('tahun')"
                                               placeholder="{{ date('Y') }}"
                                               :class="(form.touched.tahun && form.errors.tahun) ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                               class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border bg-white text-slate-800 focus:outline-hidden focus:ring-2 transition">
                                    </div>
                                    <template x-if="form.touched.tahun && form.errors.tahun">
                                        <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                            <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                            <span x-text="form.errors.tahun"></span>
                                        </p>
                                    </template>
                                </div>

                                <div>
                                    <label for="kondisi_sa" class="block text-xs font-bold text-slate-700 mb-1">
                                        Kondisi <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10"
                                             :class="(form.touched.kondisi && form.errors.kondisi) ? 'text-rose-500' : 'text-slate-400'">
                                            <i data-lucide="layers" class="w-4 h-4"></i>
                                        </div>
                                        <select id="kondisi_sa"
                                                name="kondisi"
                                                x-model="form.kondisi"
                                                @change="validate('kondisi')"
                                                :class="(form.touched.kondisi && form.errors.kondisi) ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                                class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 transition">
                                            <option value="GS">Good Stok (GS)</option>
                                            <option value="BS">Bad Stok (BS)</option>
                                        </select>
                                        <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                            <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Detail Produk -->
                        <div class="pt-2 border-t border-slate-100">
                            <div class="flex items-center gap-1.5 mb-2.5">
                                <i data-lucide="package" class="w-3.5 h-3.5" style="color: var(--theme-color-1, #2563eb);"></i>
                                <h4 class="text-xs font-bold text-slate-700">Detail Stok Produk (Pcs)</h4>
                            </div>

                            <div class="rounded-lg border border-slate-200 overflow-hidden max-h-[300px] overflow-y-auto">
                                <table class="w-full text-left border-collapse">
                                    <thead class="sticky top-0 text-[11px] font-bold uppercase tracking-wider text-white/90" style="background-color: {{ $themeColor2 }};">
                                        <tr>
                                            <th class="py-1.5 px-3">Kode</th>
                                            <th class="py-1.5 px-3">Nama Produk</th>
                                            <th class="py-1.5 px-3 w-36 text-right">Jumlah (Pcs)</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 text-xs">
                                        @foreach ($produks as $idx => $p)
                                            <tr class="hover:bg-slate-50/80">
                                                <td class="py-1 px-3 font-mono-num font-semibold text-slate-700">{{ $p->kode_produk }}</td>
                                                <td class="py-1 px-3 font-medium text-slate-800">{{ $p->nama_produk }}</td>
                                                <td class="py-1 px-3">
                                                    <input type="hidden" name="items[{{ $idx }}][kode_produk]" value="{{ $p->kode_produk }}">
                                                    <input type="number"
                                                           name="items[{{ $idx }}][jumlah]"
                                                           x-model="form.quantities['{{ $p->kode_produk }}']"
                                                           min="0"
                                                           placeholder="0"
                                                           class="w-full h-[30px] px-2.5 text-right text-xs font-semibold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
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
    </div>

    @push('scripts')
    <script>
        function confirmDeleteSaldoAwal(form, kode) {
            Swal.fire({
                title: 'Hapus Saldo Awal?',
                text: `Saldo awal ${kode} beserta seluruh detail item akan dihapus permanen.`,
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

        function saldoAwalManagement() {
            return {
                isModalOpen: false,
                isBouncing: false,
                isSubmitting: false,
                mode: 'create',
                form: {
                    kode_saldo_awal: '',
                    kode_cabang: '{{ in_array(auth()->user()->kode_cabang ?? "PST", ["PST", ""], true) ? "" : auth()->user()->kode_cabang }}',
                    bulan: '{{ date('n') }}',
                    tahun: '{{ date('Y') }}',
                    kondisi: 'GS',
                    quantities: {},
                    touched: {},
                    errors: {},
                },

                bounceModal() {
                    this.isBouncing = true;
                    setTimeout(() => { this.isBouncing = false; }, 150);
                },

                openCreateModal() {
                    this.mode = 'create';
                    this.isSubmitting = false;
                    this.form = {
                        kode_saldo_awal: '',
                        kode_cabang: '{{ in_array(auth()->user()->kode_cabang ?? "PST", ["PST", ""], true) ? "" : auth()->user()->kode_cabang }}',
                        bulan: '{{ date('n') }}',
                        tahun: '{{ date('Y') }}',
                        kondisi: 'GS',
                        quantities: {},
                        touched: {},
                        errors: {},
                    };
                    this.isModalOpen = true;
                    this.$nextTick(() => {
                        if (window.lucide) window.lucide.createIcons();
                        document.getElementById('kode_cabang_sa')?.focus();
                    });
                },

                openEditModal(item) {
                    this.mode = 'edit';
                    this.isSubmitting = false;
                    const qtyMap = {};
                    (item.details || []).forEach(d => { qtyMap[d.kode_produk] = d.jumlah; });
                    this.form = {
                        kode_saldo_awal: item.kode_saldo_awal,
                        kode_cabang: item.kode_cabang,
                        bulan: String(item.bulan),
                        tahun: String(item.tahun),
                        kondisi: item.kondisi,
                        quantities: qtyMap,
                        touched: {},
                        errors: {},
                    };
                    this.isModalOpen = true;
                    this.$nextTick(() => {
                        if (window.lucide) window.lucide.createIcons();
                        document.getElementById('kode_cabang_sa')?.focus();
                    });
                },

                closeModal() {
                    this.isModalOpen = false;
                },

                validate(field) {
                    this.form.touched[field] = true;
                    const val = this.form[field] !== null && this.form[field] !== undefined ? String(this.form[field]).trim() : '';
                    if (field === 'kode_cabang') this.form.errors.kode_cabang = !val ? 'Silahkan pilih cabang.' : '';
                    if (field === 'bulan') this.form.errors.bulan = !val ? 'Bulan wajib dipilih.' : '';
                    if (field === 'tahun') this.form.errors.tahun = !val ? 'Tahun wajib diisi.' : '';
                    if (field === 'kondisi') this.form.errors.kondisi = !val ? 'Kondisi wajib dipilih.' : '';
                },

                handleSubmit(event) {
                    ['kode_cabang', 'bulan', 'tahun', 'kondisi'].forEach(f => this.validate(f));
                    const firstError = ['kode_cabang', 'bulan', 'tahun', 'kondisi'].find(f => !!this.form.errors[f]);
                    if (firstError) {
                        event.preventDefault();
                        this.$nextTick(() => document.getElementById(`${firstError}_sa`)?.focus());
                        return;
                    }
                    this.isSubmitting = true;
                }
            };
        }
    </script>
    @endpush
</x-app-layout>
