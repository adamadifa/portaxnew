@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#2563eb';
    $themeColor2 = $general_setting->theme_color_2 ?? '#1d4ed8';

    $reports = [
        ['id' => 'kaskecil', 'label' => 'Kas Kecil', 'desc' => 'Laporan mutasi penerimaan, pengeluaran, dan saldo akhir kas kecil.', 'icon' => 'wallet', 'route' => route('laporankeuangan.cetakkaskecil')],
        ['id' => 'ledger', 'label' => 'Mutasi Bank / Ledger', 'desc' => 'Rincian transaksi debet, kredit, dan saldo berjalan rekening bank.', 'icon' => 'book-open', 'route' => route('laporankeuangan.cetakledger')],
        ['id' => 'rekapledger', 'label' => 'Rekap Ledger', 'desc' => 'Rekapitulasi total debet dan kredit mutasi bank per kode akun COA.', 'icon' => 'file-spreadsheet', 'route' => route('laporankeuangan.cetakrekapledger')],
        ['id' => 'saldokasbesar', 'label' => 'Saldo Kas Besar', 'desc' => 'Rekap saldo awal kas besar dan penerimaan tunai, giro, dan transfer.', 'icon' => 'landmark', 'route' => route('laporankeuangan.cetaksaldokasbesar')],
        ['id' => 'rekapbg', 'label' => 'Rekap BG / Giro', 'desc' => 'Monitoring penerimaan giro pelanggan, jatuh tempo, dan status cair.', 'icon' => 'receipt', 'route' => route('laporankeuangan.cetakrekapbg')],
    ];
@endphp

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endpush

<x-app-layout>
    <x-slot:title>Laporan Keuangan</x-slot:title>

    <div x-data="laporanKeuangan()"
         class="w-full space-y-3.5"
         style="--theme-color-1: {{ $themeColor1 }}; --theme-color-2: {{ $themeColor2 }};">

        <!-- 1. PAGE TITLE BAR -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-1.5 text-[11px] font-semibold text-slate-400 mb-0.5">
                    <a href="{{ route('dashboard') }}" class="hover:text-slate-600 transition-colors">Home</a>
                    <span>/</span>
                    <span>Keuangan</span>
                    <span>/</span>
                    <span class="font-bold" style="color: {{ $themeColor1 }};">Laporan</span>
                </div>
                <h1 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">Laporan Keuangan</h1>
                <p class="text-xs text-slate-500">Cetak dan export laporan kas kecil, mutasi bank (ledger), saldo kas besar, dan rekap giro.</p>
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
                        @foreach ($reports as $rep)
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
                                <h2 class="text-sm font-bold text-slate-900 tracking-tight" x-text="'Laporan ' + activeLabel">Laporan Kas Kecil</h2>
                                <p class="text-[11px] text-slate-400" x-text="activeDesc"></p>
                            </div>
                        </div>
                    </div>

                    @foreach ($reports as $rep)
                        <form x-show="activeTab === '{{ $rep['id'] }}'"
                              x-cloak
                              method="POST"
                              action="{{ $rep['route'] }}"
                              target="_blank"
                              @submit="validateForm($event)"
                              novalidate
                              class="p-5 space-y-3.5">
                            @csrf
                            <input type="hidden" name="export_excel" :value="isExcel ? '1' : '0'">

                            <div class="space-y-1.5">
                                @if (in_array($rep['id'], ['kaskecil', 'saldokasbesar', 'rekapbg']))
                                    @if(in_array(auth()->user()->kode_cabang ?? 'PST', ['PST', ''], true))
                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                                <i data-lucide="building-2" class="w-4 h-4"></i>
                                            </div>
                                            <select name="kode_cabang"
                                                    class="w-full h-[36px] pl-9 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                                <option value="">Semua Cabang</option>
                                                @foreach ($cabangs as $c)
                                                    <option value="{{ $c->kode_cabang }}">{{ $c->kode_cabang }} - {{ $c->nama_cabang }}</option>
                                                @endforeach
                                            </select>
                                            <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                                <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                            </div>
                                        </div>
                                    @else
                                        <input type="hidden" name="kode_cabang" value="{{ auth()->user()->kode_cabang }}">
                                    @endif
                                @endif

                                @if (in_array($rep['id'], ['ledger']))
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                            <i data-lucide="landmark" class="w-4 h-4"></i>
                                        </div>
                                        <select name="kode_bank"
                                                class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                            <option value="">Semua Bank / Ledger</option>
                                            @foreach ($banks as $b)
                                                <option value="{{ $b->kode_bank }}">{{ $b->kode_bank }} - {{ $b->nama_bank }} ({{ $b->kode_cabang }})</option>
                                            @endforeach
                                        </select>
                                        <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                            <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                        </div>
                                    </div>
                                @endif

                                @if (in_array($rep['id'], ['kaskecil', 'ledger']))
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                            <i data-lucide="layout-grid" class="w-4 h-4"></i>
                                        </div>
                                        <select name="formatlaporan"
                                                class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                            <option value="1">Format: Detail</option>
                                            <option value="2">Format: Rekap</option>
                                        </select>
                                        <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                            <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                                <i data-lucide="git-branch" class="w-4 h-4"></i>
                                            </div>
                                            <select name="kode_akun_dari"
                                                    class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                                <option value="">Dari Akun (Semua)</option>
                                                @foreach ($coas as $coa)
                                                    <option value="{{ $coa->kode_akun }}">{{ $coa->kode_akun }} - {{ $coa->nama_akun }}</option>
                                                @endforeach
                                            </select>
                                            <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                                <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                            </div>
                                        </div>

                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                                <i data-lucide="git-branch" class="w-4 h-4"></i>
                                            </div>
                                            <select name="kode_akun_sampai"
                                                    class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                                <option value="">Sampai Akun (Semua)</option>
                                                @foreach ($coas as $coa)
                                                    <option value="{{ $coa->kode_akun }}">{{ $coa->kode_akun }} - {{ $coa->nama_akun }}</option>
                                                @endforeach
                                            </select>
                                            <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                                <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                @if (in_array($rep['id'], ['saldokasbesar', 'rekapbg']))
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                            <i data-lucide="calendar" class="w-4 h-4"></i>
                                        </div>
                                        <select name="bulan"
                                                x-model="bulan"
                                                class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                            @foreach ([1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'] as $m => $mName)
                                                <option value="{{ $m }}">{{ $mName }}</option>
                                            @endforeach
                                        </select>
                                        <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                            <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                        </div>
                                    </div>

                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                            <i data-lucide="calendar" class="w-4 h-4"></i>
                                        </div>
                                        <select name="tahun"
                                                x-model="tahun"
                                                class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                            @for ($t = 2020; $t <= (int) date('Y'); $t++)
                                                <option value="{{ $t }}">{{ $t }}</option>
                                            @endfor
                                        </select>
                                        <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                            <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            @if (in_array($rep['id'], ['kaskecil', 'ledger', 'rekapledger']))
                            <!-- Periode Tanggal (Selalu Sejajar) -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                         :class="dateError ? 'text-rose-500' : 'text-slate-400'">
                                        <i data-lucide="calendar" class="w-4 h-4"></i>
                                    </div>
                                    <input type="text"
                                           name="dari"
                                           x-model="dari"
                                           @change="dateError = ''"
                                           readonly
                                           placeholder="Dari Tanggal"
                                           :class="dateError ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                           class="flatpickr-date w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border bg-white text-slate-800 cursor-pointer focus:outline-hidden focus:ring-2 transition">
                                </div>

                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                         :class="dateError ? 'text-rose-500' : 'text-slate-400'">
                                        <i data-lucide="calendar" class="w-4 h-4"></i>
                                    </div>
                                    <input type="text"
                                           name="sampai"
                                           x-model="sampai"
                                           @change="dateError = ''"
                                           readonly
                                           placeholder="Sampai Tanggal"
                                           :class="dateError ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                           class="flatpickr-date w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border bg-white text-slate-800 cursor-pointer focus:outline-hidden focus:ring-2 transition">
                                </div>
                            </div>
                            @endif

                            <template x-if="dateError">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                    <span x-text="dateError"></span>
                                </p>
                            </template>

                            <div class="flex flex-wrap items-center justify-end gap-2 pt-3 border-t border-slate-100">
                                <button type="submit"
                                        @click="isExcel = true"
                                        class="inline-flex items-center gap-1.5 h-[36px] px-4 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs transition cursor-pointer">
                                    <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5"></i>
                                    <span>Export Excel</span>
                                </button>
                                <button type="submit"
                                        @click="isExcel = false"
                                        style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                                        class="inline-flex items-center gap-1.5 h-[36px] px-4 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer">
                                    <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                                    <span>Cetak Laporan</span>
                                </button>
                            </div>
                        </form>
                    @endforeach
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

        function laporanKeuangan() {
            return {
                activeTab: 'kaskecil',
                activeLabel: 'Kas Kecil',
                activeDesc: 'Laporan mutasi penerimaan, pengeluaran, dan saldo akhir kas kecil.',
                dari: '{{ now()->startOfMonth()->toDateString() }}',
                sampai: '{{ now()->toDateString() }}',
                bulan: '{{ (int) date('n') }}',
                tahun: '{{ date('Y') }}',
                isExcel: false,
                dateError: '',

                selectTab(id, label, desc) {
                    this.activeTab = id;
                    this.activeLabel = label;
                    this.activeDesc = desc;
                    this.dateError = '';
                    this.$nextTick(() => {
                        if (window.lucide) window.lucide.createIcons();
                    });
                },

                validateForm(event) {
                    if (['saldokasbesar', 'rekapbg'].includes(this.activeTab)) {
                        if (!this.bulan || !this.tahun) {
                            event.preventDefault();
                            this.dateError = 'Bulan dan Tahun wajib dipilih.';
                            return;
                        }
                        this.dateError = '';
                        return;
                    }
                    if (!this.dari || !this.sampai) {
                        event.preventDefault();
                        this.dateError = 'Dari Tanggal dan Sampai Tanggal wajib diisi.';
                        return;
                    }
                    if (this.sampai < this.dari) {
                        event.preventDefault();
                        this.dateError = 'Sampai Tanggal tidak boleh lebih kecil dari Dari Tanggal.';
                        return;
                    }
                    this.dateError = '';
                }
            };
        }
    </script>
    @endpush
</x-app-layout>
