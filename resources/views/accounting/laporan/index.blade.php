@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#2563eb';
    $themeColor2 = $general_setting->theme_color_2 ?? '#1d4ed8';
    $userBranch = auth()->user()->kode_cabang ?? '';
    $isPusat = ($userBranch === 'PST' || $userBranch === '');

    $reports = [
        [
            'id' => 'bukubesar',
            'label' => 'Laporan Keuangan',
            'desc' => 'Cetak Buku Besar, Neraca, dan Laba Rugi perusahaan.',
            'icon' => 'book-open',
            'route' => route('laporanaccounting.cetakbukubesar'),
        ],
        [
            'id' => 'jurnalumum',
            'label' => 'Jurnal Umum',
            'desc' => 'Rekap transaksi jurnal umum berdasarkan periode tanggal.',
            'icon' => 'file-spreadsheet',
            'route' => route('laporanaccounting.cetakjurnalumum'),
        ],
        [
            'id' => 'biaya',
            'label' => 'Laporan Biaya',
            'desc' => 'Rincian dan rekapitulasi beban biaya (akun 6xxx) per cabang.',
            'icon' => 'calculator',
            'route' => route('laporanaccounting.cetakbiaya'),
        ],
    ];
@endphp

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endpush

<x-app-layout>
    <x-slot:title>Laporan Accounting</x-slot:title>

    <div x-data="laporanAccounting()"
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
                    <span class="font-bold" style="color: {{ $themeColor1 }};">Laporan</span>
                </div>
                <h1 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">Laporan Accounting</h1>
                <p class="text-xs text-slate-500">Cetak dan export Buku Besar, Neraca, Laba Rugi, Jurnal Umum, dan Laporan Biaya.</p>
            </div>
        </div>

        <!-- 2. LAYOUT -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">

            <!-- Sidebar Tabs -->
            <div class="lg:col-span-3">
                <div class="rounded-xl bg-white border border-slate-200/80 shadow-2xs overflow-hidden sticky top-20">
                    <div class="px-3.5 py-2.5 border-b border-slate-100 bg-slate-50/70">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Jenis Laporan</span>
                    </div>
                    <nav class="p-1.5 space-y-0.5">
                        @foreach($reports as $rep)
                            <button type="button"
                                    @click="selectTab('{{ $rep['id'] }}', @js($rep['label']), @js($rep['desc']))"
                                    :class="activeTab === '{{ $rep['id'] }}'
                                        ? 'bg-blue-50/90 text-blue-700 font-bold border-l-[3px] border-blue-600'
                                        : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium border-l-[3px] border-transparent'"
                                    class="w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs transition-all text-left cursor-pointer">
                                <i data-lucide="{{ $rep['icon'] }}" class="w-4 h-4 shrink-0"
                                   :class="activeTab === '{{ $rep['id'] }}' ? 'text-blue-600' : 'text-slate-400'"></i>
                                <span>{{ $rep['label'] }}</span>
                            </button>
                        @endforeach
                    </nav>
                </div>
            </div>

            <!-- Parameter Card -->
            <div class="lg:col-span-9">
                <div class="max-w-3xl rounded-xl bg-white border border-slate-200/80 shadow-2xs overflow-hidden">
                    <div class="px-5 py-3.5 bg-white border-b border-slate-200/80 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 border border-slate-200/80 bg-slate-50"
                                 style="color: {{ $themeColor1 }};">
                                <i data-lucide="file-bar-chart-2" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <h2 class="text-sm font-bold text-slate-900 tracking-tight" x-text="activeLabel">Laporan Keuangan</h2>
                                <p class="text-[11px] text-slate-400" x-text="activeDesc"></p>
                            </div>
                        </div>
                    </div>

                    <!-- FORM 1: LAPORAN KEUANGAN (BUKU BESAR / NERACA / LABA RUGI) -->
                    <form x-show="activeTab === 'bukubesar'"
                          x-cloak
                          method="POST"
                          action="{{ route('laporanaccounting.cetakbukubesar') }}"
                          target="_blank"
                          @submit="validateBukuBesar($event)"
                          novalidate
                          class="p-5 space-y-3.5">
                        @csrf
                        <input type="hidden" name="export_excel" :value="isExcel ? '1' : '0'">

                        <div class="space-y-1.5">
                            <div>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                         :class="errors.formatlaporan ? 'text-rose-500' : 'text-slate-400'">
                                        <i data-lucide="layout-grid" class="w-4 h-4"></i>
                                    </div>
                                    <select id="bb_format"
                                            name="formatlaporan"
                                            x-model="bb.formatlaporan"
                                            @change="delete errors.formatlaporan"
                                            :class="errors.formatlaporan ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                            class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 transition">
                                        <option value="">Pilih Format Laporan</option>
                                        <option value="1">Buku Besar</option>
                                        <option value="2">Neraca</option>
                                        <option value="3">Laba Rugi</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                        <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                    </div>
                                </div>
                                <template x-if="errors.formatlaporan">
                                    <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                        <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                        <span x-text="errors.formatlaporan"></span>
                                    </p>
                                </template>
                            </div>

                            @if($isPusat)
                                <div>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                            <i data-lucide="building-2" class="w-4 h-4"></i>
                                        </div>
                                        <select id="bb_cabang"
                                                name="kode_cabang"
                                                class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                                            <option value="">Semua Cabang</option>
                                            @foreach($cabangs as $c)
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

                            <template x-if="bb.formatlaporan === '1'">
                                <div>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                            <i data-lucide="git-branch" class="w-4 h-4"></i>
                                        </div>
                                        <select id="bb_akun_dari"
                                                name="kode_akun_dari"
                                                class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                                            <option value="">Dari Akun COA (Semua)</option>
                                            @foreach($coas as $coa)
                                                <option value="{{ $coa->kode_akun }}">{{ $coa->kode_akun }} - {{ $coa->nama_akun }}</option>
                                            @endforeach
                                        </select>
                                        <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                            <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                        </div>
                                    </div>
                                </div>
                            </template>

                            <template x-if="bb.formatlaporan === '1'">
                                <div>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                            <i data-lucide="git-branch" class="w-4 h-4"></i>
                                        </div>
                                        <select id="bb_akun_sampai"
                                                name="kode_akun_sampai"
                                                class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                                            <option value="">Sampai Akun COA (Semua)</option>
                                            @foreach($coas as $coa)
                                                <option value="{{ $coa->kode_akun }}">{{ $coa->kode_akun }} - {{ $coa->nama_akun }}</option>
                                            @endforeach
                                        </select>
                                        <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                            <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                        </div>
                                    </div>
                                </div>
                            </template>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                <div>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                             :class="errors.bb_dari ? 'text-rose-500' : 'text-slate-400'">
                                            <i data-lucide="calendar" class="w-4 h-4"></i>
                                        </div>
                                        <input type="text"
                                               id="bb_dari"
                                               name="dari"
                                               x-model="bb.dari"
                                               @change="delete errors.bb_dari"
                                               readonly
                                               placeholder="Dari Tanggal"
                                               :class="errors.bb_dari ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                               class="flatpickr-date w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border bg-white text-slate-800 placeholder:text-slate-400 cursor-pointer focus:outline-hidden focus:ring-2 transition">
                                    </div>
                                    <template x-if="errors.bb_dari">
                                        <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                            <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                            <span x-text="errors.bb_dari"></span>
                                        </p>
                                    </template>
                                </div>

                                <div>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                             :class="errors.bb_sampai ? 'text-rose-500' : 'text-slate-400'">
                                            <i data-lucide="calendar" class="w-4 h-4"></i>
                                        </div>
                                        <input type="text"
                                               id="bb_sampai"
                                               name="sampai"
                                               x-model="bb.sampai"
                                               @change="delete errors.bb_sampai"
                                               readonly
                                               placeholder="Sampai Tanggal"
                                               :class="errors.bb_sampai ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                               class="flatpickr-date w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border bg-white text-slate-800 placeholder:text-slate-400 cursor-pointer focus:outline-hidden focus:ring-2 transition">
                                    </div>
                                    <template x-if="errors.bb_sampai">
                                        <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                            <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                            <span x-text="errors.bb_sampai"></span>
                                        </p>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                            <button type="submit"
                                    @click="isExcel = true"
                                    class="inline-flex items-center justify-center gap-1.5 h-[36px] px-4 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs transition cursor-pointer">
                                <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5"></i>
                                <span>Export Excel</span>
                            </button>
                            <button type="submit"
                                    @click="isExcel = false"
                                    style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                                    class="inline-flex items-center justify-center gap-1.5 h-[36px] px-5 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer">
                                <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                                <span>Cetak Laporan</span>
                            </button>
                        </div>
                    </form>

                    <!-- FORM 2: JURNAL UMUM -->
                    <form x-show="activeTab === 'jurnalumum'"
                          x-cloak
                          method="POST"
                          action="{{ route('laporanaccounting.cetakjurnalumum') }}"
                          target="_blank"
                          @submit="validateRange($event, 'ju')"
                          novalidate
                          class="p-5 space-y-3.5">
                        @csrf
                        <input type="hidden" name="export_excel" :value="isExcel ? '1' : '0'">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <div>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                         :class="errors.ju_dari ? 'text-rose-500' : 'text-slate-400'">
                                        <i data-lucide="calendar" class="w-4 h-4"></i>
                                    </div>
                                    <input type="text"
                                           id="ju_dari"
                                           name="dari"
                                           x-model="ju.dari"
                                           @change="delete errors.ju_dari"
                                           readonly
                                           placeholder="Dari Tanggal"
                                           :class="errors.ju_dari ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                           class="flatpickr-date w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border bg-white text-slate-800 placeholder:text-slate-400 cursor-pointer focus:outline-hidden focus:ring-2 transition">
                                </div>
                                <template x-if="errors.ju_dari">
                                    <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                        <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                        <span x-text="errors.ju_dari"></span>
                                    </p>
                                </template>
                            </div>

                            <div>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                         :class="errors.ju_sampai ? 'text-rose-500' : 'text-slate-400'">
                                        <i data-lucide="calendar" class="w-4 h-4"></i>
                                    </div>
                                    <input type="text"
                                           id="ju_sampai"
                                           name="sampai"
                                           x-model="ju.sampai"
                                           @change="delete errors.ju_sampai"
                                           readonly
                                           placeholder="Sampai Tanggal"
                                           :class="errors.ju_sampai ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                           class="flatpickr-date w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border bg-white text-slate-800 placeholder:text-slate-400 cursor-pointer focus:outline-hidden focus:ring-2 transition">
                                </div>
                                <template x-if="errors.ju_sampai">
                                    <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                        <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                        <span x-text="errors.ju_sampai"></span>
                                    </p>
                                </template>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                            <button type="submit"
                                    @click="isExcel = true"
                                    class="inline-flex items-center justify-center gap-1.5 h-[36px] px-4 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs transition cursor-pointer">
                                <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5"></i>
                                <span>Export Excel</span>
                            </button>
                            <button type="submit"
                                    @click="isExcel = false"
                                    style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                                    class="inline-flex items-center justify-center gap-1.5 h-[36px] px-5 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer">
                                <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                                <span>Cetak Laporan</span>
                            </button>
                        </div>
                    </form>

                    <!-- FORM 3: LAPORAN BIAYA -->
                    <form x-show="activeTab === 'biaya'"
                          x-cloak
                          method="POST"
                          action="{{ route('laporanaccounting.cetakbiaya') }}"
                          target="_blank"
                          @submit="validateRange($event, 'biaya')"
                          novalidate
                          class="p-5 space-y-3.5">
                        @csrf
                        <input type="hidden" name="export_excel" :value="isExcel ? '1' : '0'">

                        <div class="space-y-1.5">
                            @if($isPusat)
                                <div>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                            <i data-lucide="building-2" class="w-4 h-4"></i>
                                        </div>
                                        <select id="biaya_cabang"
                                                name="kode_cabang"
                                                class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                                            <option value="">Semua Cabang</option>
                                            @foreach($cabangs as $c)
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

                            <div>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                        <i data-lucide="layout-grid" class="w-4 h-4"></i>
                                    </div>
                                    <select id="biaya_format"
                                            name="formatlaporan"
                                            class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                                        <option value="1">Format: Detail</option>
                                        <option value="2">Format: Rekap</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                        <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                <div>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                             :class="errors.biaya_dari ? 'text-rose-500' : 'text-slate-400'">
                                            <i data-lucide="calendar" class="w-4 h-4"></i>
                                        </div>
                                        <input type="text"
                                               id="biaya_dari"
                                               name="dari"
                                               x-model="biaya.dari"
                                               @change="delete errors.biaya_dari"
                                               readonly
                                               placeholder="Dari Tanggal"
                                               :class="errors.biaya_dari ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                               class="flatpickr-date w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border bg-white text-slate-800 placeholder:text-slate-400 cursor-pointer focus:outline-hidden focus:ring-2 transition">
                                    </div>
                                    <template x-if="errors.biaya_dari">
                                        <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                            <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                            <span x-text="errors.biaya_dari"></span>
                                        </p>
                                    </template>
                                </div>

                                <div>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                             :class="errors.biaya_sampai ? 'text-rose-500' : 'text-slate-400'">
                                            <i data-lucide="calendar" class="w-4 h-4"></i>
                                        </div>
                                        <input type="text"
                                               id="biaya_sampai"
                                               name="sampai"
                                               x-model="biaya.sampai"
                                               @change="delete errors.biaya_sampai"
                                               readonly
                                               placeholder="Sampai Tanggal"
                                               :class="errors.biaya_sampai ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                               class="flatpickr-date w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border bg-white text-slate-800 placeholder:text-slate-400 cursor-pointer focus:outline-hidden focus:ring-2 transition">
                                    </div>
                                    <template x-if="errors.biaya_sampai">
                                        <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                            <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                            <span x-text="errors.biaya_sampai"></span>
                                        </p>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                            <button type="submit"
                                    @click="isExcel = true"
                                    class="inline-flex items-center justify-center gap-1.5 h-[36px] px-4 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs transition cursor-pointer">
                                <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5"></i>
                                <span>Export Excel</span>
                            </button>
                            <button type="submit"
                                    @click="isExcel = false"
                                    style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                                    class="inline-flex items-center justify-center gap-1.5 h-[36px] px-5 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer">
                                <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                                <span>Cetak Laporan</span>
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
        function laporanAccounting() {
            const today = {!! json_encode(date('Y-m-d')) !!};
            const firstDay = {!! json_encode(date('Y-m-01')) !!};

            return {
                activeTab: 'bukubesar',
                activeLabel: 'Laporan Keuangan',
                activeDesc: 'Cetak Buku Besar, Neraca, dan Laba Rugi perusahaan.',
                isExcel: false,
                errors: {},
                bb: { formatlaporan: '1', dari: firstDay, sampai: today },
                ju: { dari: firstDay, sampai: today },
                biaya: { dari: firstDay, sampai: today },

                init() {
                    this.$watch('bb.formatlaporan', () => {
                        this.$nextTick(() => { if (window.lucide) window.lucide.createIcons(); });
                    });
                    this.$nextTick(() => {
                        if (window.lucide) window.lucide.createIcons();
                        if (window.flatpickr) {
                            flatpickr('#bb_dari', { dateFormat: 'Y-m-d', allowInput: false, defaultDate: this.bb.dari, onChange: (d, s) => { this.bb.dari = s; delete this.errors.bb_dari; } });
                            flatpickr('#bb_sampai', { dateFormat: 'Y-m-d', allowInput: false, defaultDate: this.bb.sampai, onChange: (d, s) => { this.bb.sampai = s; delete this.errors.bb_sampai; } });
                            flatpickr('#ju_dari', { dateFormat: 'Y-m-d', allowInput: false, defaultDate: this.ju.dari, onChange: (d, s) => { this.ju.dari = s; delete this.errors.ju_dari; } });
                            flatpickr('#ju_sampai', { dateFormat: 'Y-m-d', allowInput: false, defaultDate: this.ju.sampai, onChange: (d, s) => { this.ju.sampai = s; delete this.errors.ju_sampai; } });
                            flatpickr('#biaya_dari', { dateFormat: 'Y-m-d', allowInput: false, defaultDate: this.biaya.dari, onChange: (d, s) => { this.biaya.dari = s; delete this.errors.biaya_dari; } });
                            flatpickr('#biaya_sampai', { dateFormat: 'Y-m-d', allowInput: false, defaultDate: this.biaya.sampai, onChange: (d, s) => { this.biaya.sampai = s; delete this.errors.biaya_sampai; } });
                        }
                    });
                },

                selectTab(id, label, desc) {
                    this.activeTab = id;
                    this.activeLabel = label;
                    this.activeDesc = desc;
                    this.errors = {};
                },

                validateBukuBesar(event) {
                    this.errors = {};
                    let firstId = null;

                    if (!this.bb.formatlaporan) {
                        this.errors.formatlaporan = 'Format laporan wajib dipilih.';
                        firstId = firstId || 'bb_format';
                    }
                    if (!this.bb.dari) {
                        this.errors.bb_dari = 'Dari tanggal wajib diisi.';
                        firstId = firstId || 'bb_dari';
                    }
                    if (!this.bb.sampai) {
                        this.errors.bb_sampai = 'Sampai tanggal wajib diisi.';
                        firstId = firstId || 'bb_sampai';
                    } else if (this.bb.dari && this.bb.sampai < this.bb.dari) {
                        this.errors.bb_sampai = 'Sampai tanggal harus >= Dari tanggal.';
                        firstId = firstId || 'bb_sampai';
                    }

                    if (Object.keys(this.errors).length > 0) {
                        event.preventDefault();
                        this.$nextTick(() => document.getElementById(firstId)?.focus());
                    }
                },

                validateRange(event, prefix) {
                    this.errors = {};
                    const state = this[prefix];
                    let firstId = null;

                    if (!state.dari) {
                        this.errors[prefix + '_dari'] = 'Dari tanggal wajib diisi.';
                        firstId = firstId || (prefix + '_dari');
                    }
                    if (!state.sampai) {
                        this.errors[prefix + '_sampai'] = 'Sampai tanggal wajib diisi.';
                        firstId = firstId || (prefix + '_sampai');
                    } else if (state.dari && state.sampai < state.dari) {
                        this.errors[prefix + '_sampai'] = 'Sampai tanggal harus >= Dari tanggal.';
                        firstId = firstId || (prefix + '_sampai');
                    }

                    if (Object.keys(this.errors).length > 0) {
                        event.preventDefault();
                        this.$nextTick(() => document.getElementById(firstId)?.focus());
                    }
                }
            };
        }
    </script>
    @endpush
</x-app-layout>
