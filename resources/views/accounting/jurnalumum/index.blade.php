@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#2563eb';
    $themeColor2 = $general_setting->theme_color_2 ?? '#1d4ed8';
    $userBranch = auth()->user()->kode_cabang ?? '';
    $isPusat = ($userBranch === 'PST' || $userBranch === '');

    $coaList = $coas->map(function ($c) {
        return [
            'kode_akun' => $c->kode_akun,
            'nama_akun' => $c->nama_akun,
        ];
    })->values()->all();

    $cabangList = $cabangs->map(function ($c) {
        return [
            'kode_cabang' => $c->kode_cabang,
            'nama_cabang' => $c->nama_cabang,
        ];
    })->values()->all();
@endphp

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endpush

<x-app-layout>
    <x-slot:title>Jurnal Umum</x-slot:title>

    <div x-data="jurnalUmumManagement()"
         class="w-full space-y-3.5"
         style="--theme-color-1: {{ $themeColor1 }}; --theme-color-2: {{ $themeColor2 }};">

        <!-- 1. PAGE TITLE BAR -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-1.5 text-[11px] font-semibold text-slate-400 mb-0.5">
                    <a href="{{ route('dashboard') }}" class="hover:text-slate-600 transition-colors">Home</a>
                    <span>/</span>
                    <span>Accounting</span>
                    <span>/</span>
                    <span class="font-bold" style="color: {{ $themeColor1 }};">Jurnal Umum</span>
                </div>
                <h1 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">Jurnal Umum</h1>
                <p class="text-xs text-slate-500">Kelola data pencatatan jurnal umum perusahaan.</p>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <form action="{{ route('jurnalumum.synccoaportax') }}" method="POST" class="inline-flex m-0 p-0">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-1.5 h-[34px] px-3.5 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold shadow-xs transition cursor-pointer whitespace-nowrap">
                        <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
                        <span>Sync Akun Portax</span>
                    </button>
                </form>

                <button type="button"
                        @click="openCreateModal()"
                        style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                        class="inline-flex items-center justify-center gap-1.5 h-[34px] px-4 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer whitespace-nowrap">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Input Jurnal Umum</span>
                </button>
            </div>
        </div>

        <!-- 2. FILTER TOOLBAR (NO-LABEL) -->
        <div class="rounded-xl bg-white border border-slate-200/80 p-3 shadow-2xs">
            <form method="GET" action="{{ route('jurnalumum.index') }}">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2 items-center">
                    <div class="{{ $isPusat ? 'lg:col-span-3' : 'lg:col-span-5' }} relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="search" class="w-3.5 h-3.5"></i>
                        </div>
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Cari kode JU, keterangan, atau akun..."
                               class="w-full h-[34px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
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
                               class="flatpickr-filter w-full h-[34px] pl-8 pr-3 text-xs font-semibold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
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
                               class="flatpickr-filter w-full h-[34px] pl-8 pr-3 text-xs font-semibold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                    </div>

                    @if($isPusat)
                        <div class="lg:col-span-3 relative">
                            <select name="kode_cabang_search"
                                    class="w-full h-[34px] px-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-700 cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                <option value="">Semua Cabang</option>
                                @foreach($cabangs as $cabang)
                                    <option value="{{ $cabang->kode_cabang }}" {{ request('kode_cabang_search') === $cabang->kode_cabang ? 'selected' : '' }}>
                                        {{ $cabang->kode_cabang }} - {{ $cabang->nama_cabang }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="{{ $isPusat ? 'lg:col-span-2' : 'lg:col-span-3' }} flex items-center gap-1.5">
                        <button type="submit"
                                style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                                class="flex-1 inline-flex items-center justify-center gap-1.5 h-[34px] px-3.5 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer">
                            <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                            <span>Cari</span>
                        </button>

                        @if(request('search') || request('dari') || request('sampai') || request('kode_cabang_search'))
                            <a href="{{ route('jurnalumum.index') }}"
                               title="Reset Filter"
                               class="inline-flex items-center justify-center h-[34px] px-3 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-xs font-bold transition">
                                <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <!-- 3. DATA TABLE -->
        <div class="rounded-xl bg-white border border-slate-200/80 shadow-2xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                            <th colspan="10" class="px-3.5 py-2">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5 text-white/80"></i>
                                        <span class="text-xs font-bold">Daftar Jurnal Umum</span>
                                    </div>
                                    <span class="text-[11px] font-semibold text-white/80 font-mono-num">
                                        Total: {{ $jurnalumum->total() }} Data
                                    </span>
                                </div>
                            </th>
                        </tr>
                        <tr class="text-[11px] font-bold uppercase tracking-wider text-white/90" style="background-color: {{ $themeColor2 }};">
                            <th class="py-2 px-3 w-10 text-center">No</th>
                            <th class="py-2 px-3">Kode JU</th>
                            <th class="py-2 px-3">Tanggal</th>
                            <th class="py-2 px-3">Keterangan</th>
                            <th class="py-2 px-3">Akun</th>
                            <th class="py-2 px-3 text-right">Debet</th>
                            <th class="py-2 px-3 text-right">Kredit</th>
                            <th class="py-2 px-3 text-center">Dept</th>
                            <th class="py-2 px-3">Cabang</th>
                            <th class="py-2 px-3 text-center w-20">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($jurnalumum as $idx => $d)
                            @php
                                $debet = $d->debet_kredit === 'D' ? (float) $d->jumlah : 0;
                                $kredit = $d->debet_kredit === 'K' ? (float) $d->jumlah : 0;
                                $akunPortax = $d->kode_akun_portax ?: $d->resolved_kode_akun_portax;
                                $editPayload = [
                                    'kode_ju' => $d->kode_ju,
                                    'tanggal' => optional($d->tanggal)->format('Y-m-d') ?? (string) $d->tanggal,
                                    'kode_akun' => (string) ($akunPortax ?? ''),
                                    'keterangan' => (string) $d->keterangan,
                                    'jumlah' => (int) round((float) $d->jumlah),
                                    'debet_kredit' => (string) $d->debet_kredit,
                                    'kode_cabang' => (string) ($d->kode_cabang ?? ''),
                                    'kode_peruntukan' => (string) ($d->kode_peruntukan ?? 'PC'),
                                ];
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-1.5 px-3 text-center font-mono-num text-slate-500">
                                    {{ $jurnalumum->firstItem() + $idx }}
                                </td>
                                <td class="py-1.5 px-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold font-mono-num bg-slate-100 text-slate-800">
                                        {{ $d->kode_ju }}
                                    </span>
                                </td>
                                <td class="py-1.5 px-3 font-mono-num text-slate-600">
                                    {{ optional($d->tanggal)->format('Y-m-d') ?? $d->tanggal }}
                                </td>
                                <td class="py-1.5 px-3 max-w-[260px] truncate text-slate-800 font-medium" title="{{ $d->keterangan }}">
                                    {{ $d->keterangan }}
                                </td>
                                <td class="py-1.5 px-3">
                                    @if(!empty($akunPortax))
                                        <span class="font-semibold text-slate-700">
                                            <span class="font-mono-num text-slate-900">{{ $akunPortax }}</span> - {{ $d->nama_akun ?? '-' }}
                                        </span>
                                    @else
                                        <div class="flex flex-col gap-0.5">
                                            <span class="text-rose-600 bg-rose-50 px-2 py-0.5 rounded border border-rose-200 text-[11px] font-semibold inline-flex items-center gap-1 w-max">
                                                Belum Dihubungkan ({{ $d->kode_akun }})
                                            </span>
                                            <span class="text-slate-400 text-[11px]">
                                                {{ $d->nama_akun_portal ?? 'Nama Akun Portal Tidak Ditemukan' }}
                                            </span>
                                        </div>
                                    @endif
                                </td>
                                <td class="py-1.5 px-3 text-right font-mono-num font-bold text-emerald-600">
                                    {{ $debet > 0 ? number_format($debet, 0, ',', '.') : '-' }}
                                </td>
                                <td class="py-1.5 px-3 text-right font-mono-num font-bold text-rose-600">
                                    {{ $kredit > 0 ? number_format($kredit, 0, ',', '.') : '-' }}
                                </td>
                                <td class="py-1.5 px-3 text-center">
                                    <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 text-[11px] font-bold">
                                        {{ $d->kode_dept ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-1.5 px-3 text-slate-600">
                                    {{ $d->kode_cabang ? $d->kode_cabang . ($d->nama_cabang ? ' - ' . $d->nama_cabang : '') : '-' }}
                                </td>
                                <td class="py-1.5 px-3">
                                    <div class="flex items-center justify-center gap-1">
                                        <button type="button"
                                                @click='openEditModal(@json($editPayload))'
                                                title="Edit Jurnal"
                                                class="w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 flex items-center justify-center transition cursor-pointer">
                                            <i data-lucide="pencil" class="w-3 h-3"></i>
                                        </button>

                                        <form method="POST"
                                              action="{{ route('jurnalumum.destroy', $d->kode_ju) }}"
                                              class="inline-flex m-0 p-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    onclick="confirmDeleteJurnal(this.closest('form'), @js($d->kode_ju))"
                                                    title="Hapus Jurnal"
                                                    class="w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition cursor-pointer">
                                                <i data-lucide="trash-2" class="w-3 h-3"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="py-10 text-center text-slate-400 text-xs">
                                    Belum ada data jurnal umum.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if($jurnalumum->total() > 0)
                        <tfoot>
                            <tr class="bg-slate-50 border-t border-slate-200 text-xs font-bold">
                                <td colspan="5" class="px-3.5 py-2.5 text-right uppercase tracking-wider text-[11px] text-slate-500">
                                    Total (Sesuai Filter)
                                </td>
                                <td class="px-3.5 py-2.5 text-right font-mono-num text-emerald-700 font-black">
                                    Rp {{ number_format($totals['total_debet'] ?? 0, 0, ',', '.') }}
                                </td>
                                <td class="px-3.5 py-2.5 text-right font-mono-num text-rose-700 font-black">
                                    Rp {{ number_format($totals['total_kredit'] ?? 0, 0, ',', '.') }}
                                </td>
                                <td colspan="3"></td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>

            @if($jurnalumum->hasPages())
                <div class="px-3.5 py-2.5 border-t border-slate-100 bg-slate-50/50">
                    {{ $jurnalumum->links('vendor.pagination.v2') }}
                </div>
            @endif
        </div>

        <!-- 4. MODAL CREATE (ITEM BUILDER) -->
        <div x-show="isCreateOpen"
             x-cloak
             style="display: none;"
             class="fixed inset-0 z-50 overflow-y-auto"
             role="dialog"
             aria-modal="true">
            <div @click="bounceCreateModal()" class="fixed inset-0 bg-slate-900/55 backdrop-blur-xs"></div>
            <div class="flex min-h-full items-center justify-center p-4" @click.self="bounceCreateModal()">
                <div :class="{ 'scale-[1.015] shadow-2xl': isCreateBouncing }"
                     class="relative w-full max-w-4xl rounded-xl bg-white shadow-xl border border-slate-200/80 overflow-hidden transition-all duration-150">
                    <div class="px-5 py-3.5 border-b border-slate-200/80 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <i data-lucide="file-plus" class="w-4 h-4" style="color: {{ $themeColor1 }};"></i>
                            <h3 class="text-sm font-bold text-slate-900">Input Jurnal Umum</h3>
                        </div>
                        <button type="button" @click="closeCreateModal()" class="text-slate-400 hover:text-slate-600 cursor-pointer">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>

                    <form method="POST"
                          action="{{ route('jurnalumum.store') }}"
                          @submit="handleCreateSubmit($event)"
                          class="p-5 space-y-4">
                        @csrf

                        <!-- Item Input Form -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
                            <div class="lg:col-span-3">
                                <label for="ju_c_tanggal" class="block text-xs font-bold text-slate-700 mb-1">
                                    Tanggal <span class="text-rose-500">*</span>
                                </label>
                                <input type="text"
                                       id="ju_c_tanggal"
                                       x-model="draft.tanggal"
                                       readonly
                                       placeholder="YYYY-MM-DD"
                                       :class="draftErrors.tanggal ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="flatpickr-create w-full h-[36px] px-3 text-xs font-semibold font-mono-num rounded-lg border bg-white text-slate-800 cursor-pointer focus:outline-hidden focus:ring-2">
                                <template x-if="draftErrors.tanggal">
                                    <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="draftErrors.tanggal"></p>
                                </template>
                            </div>

                            <div class="lg:col-span-5">
                                <label for="ju_c_akun" class="block text-xs font-bold text-slate-700 mb-1">
                                    Kode Akun COA <span class="text-rose-500">*</span>
                                </label>
                                <select id="ju_c_akun"
                                        x-model="draft.kode_akun"
                                        :class="draftErrors.kode_akun ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                        class="w-full h-[36px] px-3 text-xs font-semibold rounded-lg border bg-white text-slate-800 cursor-pointer focus:outline-hidden focus:ring-2">
                                    <option value="">-- Pilih Kode Akun --</option>
                                    <template x-for="coa in coas" :key="coa.kode_akun">
                                        <option :value="coa.kode_akun" x-text="coa.kode_akun + ' - ' + coa.nama_akun"></option>
                                    </template>
                                </select>
                                <template x-if="draftErrors.kode_akun">
                                    <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="draftErrors.kode_akun"></p>
                                </template>
                            </div>

                            <div class="lg:col-span-4">
                                <label for="ju_c_jumlah" class="block text-xs font-bold text-slate-700 mb-1">
                                    Jumlah (Rp) <span class="text-rose-500">*</span>
                                </label>
                                <input type="text"
                                       id="ju_c_jumlah"
                                       inputmode="numeric"
                                       :value="formatRibuan(draft.jumlah)"
                                       @input="onDraftJumlahInput($event)"
                                       placeholder="0"
                                       :class="draftErrors.jumlah ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="w-full h-[36px] px-3 text-right text-xs font-bold font-mono-num rounded-lg border bg-white text-slate-900 focus:outline-hidden focus:ring-2">
                                <template x-if="draftErrors.jumlah">
                                    <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="draftErrors.jumlah"></p>
                                </template>
                            </div>

                            <div class="lg:col-span-6">
                                <label for="ju_c_keterangan" class="block text-xs font-bold text-slate-700 mb-1">
                                    Keterangan <span class="text-rose-500">*</span>
                                </label>
                                <input type="text"
                                       id="ju_c_keterangan"
                                       x-model="draft.keterangan"
                                       placeholder="Keterangan transaksi jurnal..."
                                       :class="draftErrors.keterangan ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="w-full h-[36px] px-3 text-xs font-semibold rounded-lg border bg-white text-slate-800 focus:outline-hidden focus:ring-2">
                                <template x-if="draftErrors.keterangan">
                                    <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="draftErrors.keterangan"></p>
                                </template>
                            </div>

                            <div class="lg:col-span-3">
                                <label for="ju_c_dk" class="block text-xs font-bold text-slate-700 mb-1">
                                    Debet / Kredit <span class="text-rose-500">*</span>
                                </label>
                                <select id="ju_c_dk"
                                        x-model="draft.debet_kredit"
                                        :class="draftErrors.debet_kredit ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                        class="w-full h-[36px] px-3 text-xs font-semibold rounded-lg border bg-white text-slate-800 cursor-pointer focus:outline-hidden focus:ring-2">
                                    <option value="">Debet / Kredit</option>
                                    <option value="D">Debet</option>
                                    <option value="K">Kredit</option>
                                </select>
                                <template x-if="draftErrors.debet_kredit">
                                    <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="draftErrors.debet_kredit"></p>
                                </template>
                            </div>

                            @if($isPusat)
                                <div class="lg:col-span-3">
                                    <label for="ju_c_cabang" class="block text-xs font-bold text-slate-700 mb-1">
                                        Cabang <span class="text-rose-500">*</span>
                                    </label>
                                    <select id="ju_c_cabang"
                                            x-model="draft.kode_cabang"
                                            :class="draftErrors.kode_cabang ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                            class="w-full h-[36px] px-3 text-xs font-semibold rounded-lg border bg-white text-slate-800 cursor-pointer focus:outline-hidden focus:ring-2">
                                        <option value="">Pilih Cabang</option>
                                        <template x-for="c in cabangs" :key="c.kode_cabang">
                                            <option :value="c.kode_cabang" x-text="c.kode_cabang + ' - ' + c.nama_cabang"></option>
                                        </template>
                                    </select>
                                    <template x-if="draftErrors.kode_cabang">
                                        <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="draftErrors.kode_cabang"></p>
                                    </template>
                                </div>
                            @endif

                            <div class="lg:col-span-12">
                                <button type="button"
                                        @click="addOrUpdateDraftItem()"
                                        style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                                        class="w-full inline-flex items-center justify-center gap-1.5 h-[36px] px-4 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer">
                                    <i data-lucide="plus" class="w-3.5 h-3.5" x-show="editingIndex === null"></i>
                                    <i data-lucide="check" class="w-3.5 h-3.5" x-show="editingIndex !== null"></i>
                                    <span x-text="editingIndex === null ? 'Tambah Item' : 'Update Item'"></span>
                                </button>
                            </div>
                        </div>

                        <!-- Item List Table -->
                        <div class="rounded-xl border border-slate-200 overflow-hidden">
                            <div class="px-3.5 py-2 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-700">Daftar Item Jurnal</span>
                                <span class="text-[11px] font-bold"
                                      :class="isBalanced() && items.length > 0 ? 'text-emerald-600' : 'text-rose-600'"
                                      x-text="items.length === 0 ? 'Belum ada item' : (isBalanced() ? 'Seimbang (Debet = Kredit)' : 'Belum Seimbang')"></span>
                            </div>

                            <div class="overflow-x-auto max-h-60">
                                <table class="w-full text-left border-collapse text-xs">
                                    <thead>
                                        <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase text-slate-500">
                                            <th class="px-3 py-2">Tanggal</th>
                                            <th class="px-3 py-2">Akun</th>
                                            <th class="px-3 py-2">Keterangan</th>
                                            <th class="px-3 py-2">Cabang</th>
                                            <th class="px-3 py-2 text-right">Debet</th>
                                            <th class="px-3 py-2 text-right">Kredit</th>
                                            <th class="px-3 py-2 text-center w-20">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        <template x-if="items.length === 0">
                                            <tr>
                                                <td colspan="7" class="py-6 text-center text-slate-400">Tambahkan minimal 2 item (Debet & Kredit seimbang).</td>
                                            </tr>
                                        </template>
                                        <template x-for="(item, idx) in items" :key="idx">
                                            <tr class="hover:bg-slate-50/70">
                                                <td class="px-3 py-2 font-mono-num text-slate-600">
                                                    <input type="hidden" name="tanggal_item[]" :value="item.tanggal">
                                                    <input type="hidden" name="kode_akun_item[]" :value="item.kode_akun">
                                                    <input type="hidden" name="keterangan_item[]" :value="item.keterangan">
                                                    <input type="hidden" name="jumlah_item[]" :value="item.jumlah">
                                                    <input type="hidden" name="debet_kredit_item[]" :value="item.debet_kredit">
                                                    <input type="hidden" name="kode_peruntukan_item[]" value="PC">
                                                    <input type="hidden" name="kode_cabang_item[]" :value="item.kode_cabang">
                                                    <span x-text="item.tanggal"></span>
                                                </td>
                                                <td class="px-3 py-2 font-semibold text-slate-700" x-text="item.nama_akun"></td>
                                                <td class="px-3 py-2 text-slate-700" x-text="item.keterangan"></td>
                                                <td class="px-3 py-2 font-mono-num text-slate-600" x-text="item.kode_cabang || '-'"></td>
                                                <td class="px-3 py-2 text-right font-mono-num font-bold text-emerald-600"
                                                    x-text="item.debet_kredit === 'D' ? formatRibuan(item.jumlah) : '-'"></td>
                                                <td class="px-3 py-2 text-right font-mono-num font-bold text-rose-600"
                                                    x-text="item.debet_kredit === 'K' ? formatRibuan(item.jumlah) : '-'"></td>
                                                <td class="px-3 py-2">
                                                    <div class="flex items-center justify-center gap-1">
                                                        <button type="button" @click="editDraftItem(idx)" title="Edit"
                                                                class="w-6 h-6 rounded bg-amber-50 hover:bg-amber-100 text-amber-600 flex items-center justify-center cursor-pointer">
                                                            <i data-lucide="pencil" class="w-3 h-3"></i>
                                                        </button>
                                                        <button type="button" @click="removeDraftItem(idx)" title="Hapus"
                                                                class="w-6 h-6 rounded bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center cursor-pointer">
                                                            <i data-lucide="trash-2" class="w-3 h-3"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                    <tfoot>
                                        <tr class="bg-slate-50 border-t border-slate-200 font-bold">
                                            <td colspan="4" class="px-3 py-2 text-right text-slate-500 uppercase text-[11px]">TOTAL</td>
                                            <td class="px-3 py-2 text-right font-mono-num text-emerald-700" x-text="formatRibuan(totalDebet())"></td>
                                            <td class="px-3 py-2 text-right font-mono-num text-rose-700" x-text="formatRibuan(totalKredit())"></td>
                                            <td></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                        <template x-if="submitError">
                            <p class="field-error-msg text-xs font-semibold text-rose-600" x-text="submitError"></p>
                        </template>

                        <!-- Agreement & Submit -->
                        <div class="pt-3 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                                <input type="checkbox"
                                       id="ju_c_agreement"
                                       x-model="agreed"
                                       class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                <span>Yakin Akan Disimpan ? <span class="text-rose-500">*</span></span>
                            </label>

                            <div class="flex items-center gap-2">
                                <button type="button" @click="closeCreateModal()"
                                        class="h-[34px] px-4 rounded-lg border border-slate-200 bg-white text-slate-700 text-xs font-bold hover:bg-slate-50 cursor-pointer">
                                    Batal
                                </button>
                                <button type="submit"
                                        :disabled="isSubmitting"
                                        style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                                        class="h-[34px] px-5 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 disabled:opacity-60 cursor-pointer">
                                    <span x-show="!isSubmitting">Submit Jurnal</span>
                                    <span x-show="isSubmitting">Menyimpan...</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- 5. MODAL EDIT SINGLE -->
        <div x-show="isEditOpen"
             x-cloak
             style="display: none;"
             class="fixed inset-0 z-50 overflow-y-auto"
             role="dialog"
             aria-modal="true">
            <div @click="bounceEditModal()" class="fixed inset-0 bg-slate-900/55 backdrop-blur-xs"></div>
            <div class="flex min-h-full items-center justify-center p-4" @click.self="bounceEditModal()">
                <div :class="{ 'scale-[1.015] shadow-2xl': isEditBouncing }"
                     class="relative w-full max-w-lg rounded-xl bg-white shadow-xl border border-slate-200/80 overflow-hidden transition-all duration-150">
                    <div class="px-5 py-3.5 border-b border-slate-200/80 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <i data-lucide="pencil" class="w-4 h-4" style="color: {{ $themeColor1 }};"></i>
                            <h3 class="text-sm font-bold text-slate-900" x-text="'Edit Jurnal Umum (' + editForm.kode_ju + ')'"></h3>
                        </div>
                        <button type="button" @click="closeEditModal()" class="text-slate-400 hover:text-slate-600 cursor-pointer">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>

                    <form method="POST"
                          :action="`{{ url('/jurnalumum') }}/${editForm.kode_ju}`"
                          @submit="handleEditSubmit($event)"
                          class="p-5 space-y-3.5">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="kode_peruntukan" value="PC">
                        @if(!$isPusat)
                            <input type="hidden" name="kode_cabang" :value="editForm.kode_cabang">
                        @endif

                        <div>
                            <label for="ju_e_tanggal" class="block text-xs font-bold text-slate-700 mb-1">
                                Tanggal <span class="text-rose-500">*</span>
                            </label>
                            <input type="text"
                                   id="ju_e_tanggal"
                                   name="tanggal"
                                   x-model="editForm.tanggal"
                                   readonly
                                   :class="editErrors.tanggal ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                   class="flatpickr-edit w-full h-[36px] px-3 text-xs font-semibold font-mono-num rounded-lg border bg-white text-slate-800 cursor-pointer focus:outline-hidden focus:ring-2">
                            <template x-if="editErrors.tanggal">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="editErrors.tanggal"></p>
                            </template>
                        </div>

                        <div>
                            <label for="ju_e_akun" class="block text-xs font-bold text-slate-700 mb-1">
                                Kode Akun COA <span class="text-rose-500">*</span>
                            </label>
                            <select id="ju_e_akun"
                                    name="kode_akun"
                                    x-model="editForm.kode_akun"
                                    :class="editErrors.kode_akun ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                    class="w-full h-[36px] px-3 text-xs font-semibold rounded-lg border bg-white text-slate-800 cursor-pointer focus:outline-hidden focus:ring-2">
                                <option value="">-- Pilih Kode Akun --</option>
                                <template x-for="coa in coas" :key="coa.kode_akun">
                                    <option :value="coa.kode_akun" x-text="coa.kode_akun + ' - ' + coa.nama_akun"></option>
                                </template>
                            </select>
                            <template x-if="editErrors.kode_akun">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="editErrors.kode_akun"></p>
                            </template>
                        </div>

                        <div>
                            <label for="ju_e_keterangan" class="block text-xs font-bold text-slate-700 mb-1">
                                Keterangan <span class="text-rose-500">*</span>
                            </label>
                            <input type="text"
                                   id="ju_e_keterangan"
                                   name="keterangan"
                                   x-model="editForm.keterangan"
                                   :class="editErrors.keterangan ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                   class="w-full h-[36px] px-3 text-xs font-semibold rounded-lg border bg-white text-slate-800 focus:outline-hidden focus:ring-2">
                            <template x-if="editErrors.keterangan">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="editErrors.keterangan"></p>
                            </template>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="ju_e_jumlah" class="block text-xs font-bold text-slate-700 mb-1">
                                    Jumlah (Rp) <span class="text-rose-500">*</span>
                                </label>
                                <input type="hidden" name="jumlah" :value="editForm.jumlah">
                                <input type="text"
                                       id="ju_e_jumlah"
                                       inputmode="numeric"
                                       :value="formatRibuan(editForm.jumlah)"
                                       @input="onEditJumlahInput($event)"
                                       :class="editErrors.jumlah ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="w-full h-[36px] px-3 text-right text-xs font-bold font-mono-num rounded-lg border bg-white text-slate-900 focus:outline-hidden focus:ring-2">
                                <template x-if="editErrors.jumlah">
                                    <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="editErrors.jumlah"></p>
                                </template>
                            </div>

                            <div>
                                <label for="ju_e_dk" class="block text-xs font-bold text-slate-700 mb-1">
                                    Debet / Kredit <span class="text-rose-500">*</span>
                                </label>
                                <select id="ju_e_dk"
                                        name="debet_kredit"
                                        x-model="editForm.debet_kredit"
                                        :class="editErrors.debet_kredit ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                        class="w-full h-[36px] px-3 text-xs font-semibold rounded-lg border bg-white text-slate-800 cursor-pointer focus:outline-hidden focus:ring-2">
                                    <option value="">Debet / Kredit</option>
                                    <option value="D">Debet</option>
                                    <option value="K">Kredit</option>
                                </select>
                                <template x-if="editErrors.debet_kredit">
                                    <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="editErrors.debet_kredit"></p>
                                </template>
                            </div>
                        </div>

                        @if($isPusat)
                            <div>
                                <label for="ju_e_cabang" class="block text-xs font-bold text-slate-700 mb-1">
                                    Cabang <span class="text-rose-500">*</span>
                                </label>
                                <select id="ju_e_cabang"
                                        name="kode_cabang"
                                        x-model="editForm.kode_cabang"
                                        :class="editErrors.kode_cabang ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                        class="w-full h-[36px] px-3 text-xs font-semibold rounded-lg border bg-white text-slate-800 cursor-pointer focus:outline-hidden focus:ring-2">
                                    <option value="">Pilih Cabang</option>
                                    <template x-for="c in cabangs" :key="c.kode_cabang">
                                        <option :value="c.kode_cabang" x-text="c.kode_cabang + ' - ' + c.nama_cabang"></option>
                                    </template>
                                </select>
                                <template x-if="editErrors.kode_cabang">
                                    <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="editErrors.kode_cabang"></p>
                                </template>
                            </div>
                        @endif

                        <div class="pt-3 border-t border-slate-200 flex items-center justify-end gap-2">
                            <button type="button" @click="closeEditModal()"
                                    class="h-[34px] px-4 rounded-lg border border-slate-200 bg-white text-slate-700 text-xs font-bold hover:bg-slate-50 cursor-pointer">
                                Batal
                            </button>
                            <button type="submit"
                                    :disabled="isEditSubmitting"
                                    style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                                    class="h-[34px] px-5 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 disabled:opacity-60 cursor-pointer">
                                <span x-show="!isEditSubmitting">Update Jurnal</span>
                                <span x-show="isEditSubmitting">Menyimpan...</span>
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
                flatpickr('.flatpickr-filter', { dateFormat: 'Y-m-d', allowInput: false });
            }
        });

        function confirmDeleteJurnal(form, kode) {
            Swal.fire({
                title: 'Hapus Jurnal Umum?',
                text: `Data jurnal ${kode} akan dihapus permanen.`,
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

        function jurnalUmumManagement() {
            const isPusat = {!! json_encode($isPusat) !!};
            const defaultBranch = {!! json_encode($userBranch) !!};

            return {
                coas: {!! json_encode($coaList) !!},
                cabangs: {!! json_encode($cabangList) !!},

                isCreateOpen: false,
                isCreateBouncing: false,
                isSubmitting: false,
                agreed: false,
                submitError: '',
                editingIndex: null,
                items: [],
                draft: {
                    tanggal: {!! json_encode(date('Y-m-d')) !!},
                    kode_akun: '',
                    keterangan: '',
                    jumlah: 0,
                    debet_kredit: '',
                    kode_cabang: isPusat ? '' : defaultBranch,
                },
                draftErrors: {},

                isEditOpen: false,
                isEditBouncing: false,
                isEditSubmitting: false,
                editForm: {
                    kode_ju: '',
                    tanggal: '',
                    kode_akun: '',
                    keterangan: '',
                    jumlah: 0,
                    debet_kredit: '',
                    kode_cabang: '',
                },
                editErrors: {},

                formatRibuan(val) {
                    const num = parseInt(val, 10);
                    if (isNaN(num) || num === 0) return '';
                    return Math.abs(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                },

                onDraftJumlahInput(event) {
                    const digits = String(event.target.value || '').replace(/\D/g, '');
                    const num = digits ? parseInt(digits, 10) : 0;
                    this.draft.jumlah = num;
                    event.target.value = this.formatRibuan(num);
                },

                onEditJumlahInput(event) {
                    const digits = String(event.target.value || '').replace(/\D/g, '');
                    const num = digits ? parseInt(digits, 10) : 0;
                    this.editForm.jumlah = num;
                    event.target.value = this.formatRibuan(num);
                },

                bounceCreateModal() {
                    this.isCreateBouncing = true;
                    setTimeout(() => { this.isCreateBouncing = false; }, 150);
                },

                bounceEditModal() {
                    this.isEditBouncing = true;
                    setTimeout(() => { this.isEditBouncing = false; }, 150);
                },

                openCreateModal() {
                    this.isCreateOpen = true;
                    this.isSubmitting = false;
                    this.submitError = '';
                    this.draftErrors = {};
                    this.editingIndex = null;
                    this.$nextTick(() => {
                        if (window.flatpickr) {
                            flatpickr('#ju_c_tanggal', {
                                dateFormat: 'Y-m-d',
                                allowInput: false,
                                defaultDate: this.draft.tanggal,
                                onChange: (d, str) => { this.draft.tanggal = str; }
                            });
                        }
                        if (window.lucide) window.lucide.createIcons();
                        document.getElementById('ju_c_akun')?.focus();
                    });
                },

                closeCreateModal() {
                    this.isCreateOpen = false;
                },

                addOrUpdateDraftItem() {
                    this.draftErrors = {};
                    this.submitError = '';
                    let firstId = null;

                    if (!String(this.draft.tanggal || '').trim()) {
                        this.draftErrors.tanggal = 'Tanggal wajib diisi.';
                        firstId = firstId || 'ju_c_tanggal';
                    }
                    if (!String(this.draft.kode_akun || '').trim()) {
                        this.draftErrors.kode_akun = 'Kode akun wajib dipilih.';
                        firstId = firstId || 'ju_c_akun';
                    }
                    if (!this.draft.jumlah || this.draft.jumlah <= 0) {
                        this.draftErrors.jumlah = 'Jumlah harus lebih dari 0.';
                        firstId = firstId || 'ju_c_jumlah';
                    }
                    if (!String(this.draft.keterangan || '').trim()) {
                        this.draftErrors.keterangan = 'Keterangan wajib diisi.';
                        firstId = firstId || 'ju_c_keterangan';
                    }
                    if (!String(this.draft.debet_kredit || '').trim()) {
                        this.draftErrors.debet_kredit = 'Pilih Debet atau Kredit.';
                        firstId = firstId || 'ju_c_dk';
                    }
                    if (isPusat && !String(this.draft.kode_cabang || '').trim()) {
                        this.draftErrors.kode_cabang = 'Cabang wajib dipilih.';
                        firstId = firstId || 'ju_c_cabang';
                    }

                    if (Object.keys(this.draftErrors).length > 0) {
                        this.$nextTick(() => document.getElementById(firstId)?.focus());
                        return;
                    }

                    const coaObj = this.coas.find(c => c.kode_akun === this.draft.kode_akun);
                    const row = {
                        tanggal: this.draft.tanggal,
                        kode_akun: this.draft.kode_akun,
                        nama_akun: coaObj ? (coaObj.kode_akun + ' - ' + coaObj.nama_akun) : this.draft.kode_akun,
                        keterangan: this.draft.keterangan,
                        jumlah: parseInt(this.draft.jumlah, 10),
                        debet_kredit: this.draft.debet_kredit,
                        kode_cabang: isPusat ? this.draft.kode_cabang : defaultBranch,
                    };

                    if (this.editingIndex !== null) {
                        this.items.splice(this.editingIndex, 1, row);
                        this.editingIndex = null;
                    } else {
                        this.items.push(row);
                    }

                    this.draft.kode_akun = '';
                    this.draft.jumlah = 0;
                    this.draft.debet_kredit = '';
                    if (isPusat) this.draft.kode_cabang = '';
                    this.$nextTick(() => {
                        if (window.lucide) window.lucide.createIcons();
                        document.getElementById('ju_c_akun')?.focus();
                    });
                },

                editDraftItem(idx) {
                    const row = this.items[idx];
                    this.editingIndex = idx;
                    this.draft = {
                        tanggal: row.tanggal,
                        kode_akun: row.kode_akun,
                        keterangan: row.keterangan,
                        jumlah: row.jumlah,
                        debet_kredit: row.debet_kredit,
                        kode_cabang: row.kode_cabang,
                    };
                    this.draftErrors = {};
                    this.$nextTick(() => {
                        if (window.lucide) window.lucide.createIcons();
                        document.getElementById('ju_c_akun')?.focus();
                    });
                },

                removeDraftItem(idx) {
                    if (this.editingIndex === idx) this.editingIndex = null;
                    this.items.splice(idx, 1);
                },

                totalDebet() {
                    return this.items.reduce((sum, it) => sum + (it.debet_kredit === 'D' ? it.jumlah : 0), 0);
                },

                totalKredit() {
                    return this.items.reduce((sum, it) => sum + (it.debet_kredit === 'K' ? it.jumlah : 0), 0);
                },

                isBalanced() {
                    return this.items.length > 0 && this.totalDebet() === this.totalKredit();
                },

                handleCreateSubmit(event) {
                    this.submitError = '';
                    if (this.items.length === 0) {
                        event.preventDefault();
                        this.submitError = 'Daftar item jurnal tidak boleh kosong.';
                        document.getElementById('ju_c_akun')?.focus();
                        return;
                    }
                    if (!this.isBalanced()) {
                        event.preventDefault();
                        this.submitError = 'Total Debet harus sama dengan Total Kredit.';
                        return;
                    }
                    if (!this.agreed) {
                        event.preventDefault();
                        this.submitError = 'Centang konfirmasi "Yakin Akan Disimpan ?" terlebih dahulu.';
                        document.getElementById('ju_c_agreement')?.focus();
                        return;
                    }
                    this.isSubmitting = true;
                },

                openEditModal(item) {
                    this.editForm = { ...item };
                    this.editErrors = {};
                    this.isEditSubmitting = false;
                    this.isEditOpen = true;
                    this.$nextTick(() => {
                        if (window.flatpickr) {
                            flatpickr('#ju_e_tanggal', {
                                dateFormat: 'Y-m-d',
                                allowInput: false,
                                defaultDate: this.editForm.tanggal,
                                onChange: (d, str) => { this.editForm.tanggal = str; }
                            });
                        }
                        if (window.lucide) window.lucide.createIcons();
                        document.getElementById('ju_e_akun')?.focus();
                    });
                },

                closeEditModal() {
                    this.isEditOpen = false;
                },

                handleEditSubmit(event) {
                    this.editErrors = {};
                    let firstId = null;

                    if (!String(this.editForm.tanggal || '').trim()) {
                        this.editErrors.tanggal = 'Tanggal wajib diisi.';
                        firstId = firstId || 'ju_e_tanggal';
                    }
                    if (!String(this.editForm.kode_akun || '').trim()) {
                        this.editErrors.kode_akun = 'Kode akun wajib dipilih.';
                        firstId = firstId || 'ju_e_akun';
                    }
                    if (!String(this.editForm.keterangan || '').trim()) {
                        this.editErrors.keterangan = 'Keterangan wajib diisi.';
                        firstId = firstId || 'ju_e_keterangan';
                    }
                    if (!this.editForm.jumlah || this.editForm.jumlah <= 0) {
                        this.editErrors.jumlah = 'Jumlah harus lebih dari 0.';
                        firstId = firstId || 'ju_e_jumlah';
                    }
                    if (!String(this.editForm.debet_kredit || '').trim()) {
                        this.editErrors.debet_kredit = 'Pilih Debet atau Kredit.';
                        firstId = firstId || 'ju_e_dk';
                    }
                    if (isPusat && !String(this.editForm.kode_cabang || '').trim()) {
                        this.editErrors.kode_cabang = 'Cabang wajib dipilih.';
                        firstId = firstId || 'ju_e_cabang';
                    }

                    if (Object.keys(this.editErrors).length > 0) {
                        event.preventDefault();
                        this.$nextTick(() => document.getElementById(firstId)?.focus());
                        return;
                    }
                    this.isEditSubmitting = true;
                }
            };
        }
    </script>
    @endpush
</x-app-layout>
