@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#2563eb';
    $themeColor2 = $general_setting->theme_color_2 ?? '#1d4ed8';
    $reports = [
        ['id' => 'goodstok', 'label' => 'Lap. Persediaan GS', 'desc' => 'Kartu persediaan dan mutasi stok barang baik (Good Stok) per produk.', 'icon' => 'package-check', 'action' => route('laporangudangcabang.cetakpersediaangs'), 'needsProduk' => true, 'needsSalesman' => false, 'needsJenis' => false],
        ['id' => 'badstok', 'label' => 'Lap. Persediaan BS', 'desc' => 'Kartu persediaan dan mutasi stok barang rusak (Bad Stok) per produk.', 'icon' => 'package-x', 'action' => route('laporangudangcabang.cetakpersediaanbs'), 'needsProduk' => true, 'needsSalesman' => false, 'needsJenis' => false],
        ['id' => 'rekappersediaan', 'label' => 'Rekap Persediaan', 'desc' => 'Ringkasan saldo awal, mutasi masuk/keluar, dan saldo akhir seluruh produk.', 'icon' => 'boxes', 'action' => route('laporangudangcabang.cetakrekappersediaan'), 'needsProduk' => false, 'needsSalesman' => false, 'needsJenis' => false],
        ['id' => 'mutasidpb', 'label' => 'Mutasi DPB', 'desc' => 'Rincian mutasi barang terkait Daftar Pengiriman Barang (DPB) cabang.', 'icon' => 'truck', 'action' => route('laporangudangcabang.cetakmutasidpb'), 'needsProduk' => true, 'needsSalesman' => false, 'needsJenis' => false],
        ['id' => 'rekonsiliasibj', 'label' => 'Rekonsiliasi BJ', 'desc' => 'Rekonsiliasi barang jadi gudang cabang dengan transaksi penjualan, retur, dan promosi.', 'icon' => 'refresh-cw', 'action' => route('laporangudangcabang.cetakrekonsiliasibj'), 'needsProduk' => false, 'needsSalesman' => true, 'needsJenis' => true],
    ];
@endphp

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endpush

<x-app-layout>
    <x-slot:title>Laporan Gudang Cabang</x-slot:title>

    <div x-data="laporanGudangCabang()"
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
                    <span class="font-bold" style="color: {{ $themeColor1 }};">Laporan Gudang Cabang</span>
                </div>
                <h1 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">Laporan Gudang Cabang</h1>
                <p class="text-xs text-slate-500">Monitoring stok Good &amp; Bad, rekap persediaan, mutasi DPB, dan rekonsiliasi barang jadi.</p>
            </div>
        </div>

        <!-- 2. STATISTIC CARDS STRIP -->
        <div class="relative overflow-hidden rounded-xl text-white shadow-xs hover:shadow-md transition duration-200"
             style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});">
            <div class="grid grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-white/15 relative z-10">
                <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Total Mutasi</span>
                        <span class="text-lg sm:text-xl font-black text-white font-mono-num block leading-tight">{{ number_format($stats['mutasi']) }}</span>
                        <span class="text-[10px] text-white/55 block">Transaksi gudang</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                        <i data-lucide="arrow-left-right" class="w-9 h-9"></i>
                    </div>
                </div>

                <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Saldo Awal</span>
                        <span class="text-lg sm:text-xl font-black text-white font-mono-num block leading-tight">{{ number_format($stats['saldo_awal']) }}</span>
                        <span class="text-[10px] text-white/55 block">Dokumen periode</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                        <i data-lucide="clipboard-list" class="w-9 h-9"></i>
                    </div>
                </div>

                <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Produk Aktif</span>
                        <span class="text-lg sm:text-xl font-black text-white font-mono-num block leading-tight">{{ number_format($stats['produk']) }}</span>
                        <span class="text-[10px] text-white/55 block">SKU termonitor</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                        <i data-lucide="package" class="w-9 h-9"></i>
                    </div>
                </div>

                <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Cabang Terdaftar</span>
                        <span class="text-lg sm:text-xl font-black text-white font-mono-num block leading-tight">{{ number_format($stats['cabang']) }}</span>
                        <span class="text-[10px] text-white/55 block">Lokasi gudang</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                        <i data-lucide="building-2" class="w-9 h-9"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. REPORT NAVIGATION + PARAMETER FORM -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-3.5 items-start">
            <!-- Left Menu Card -->
            <div class="lg:col-span-3 rounded-xl bg-white border border-slate-200/80 shadow-2xs overflow-hidden">
                <div class="px-3.5 py-2.5 border-b border-slate-100 flex items-center gap-2">
                    <i data-lucide="file-bar-chart-2" class="w-3.5 h-3.5" style="color: {{ $themeColor1 }};"></i>
                    <span class="text-xs font-bold text-slate-700">Jenis Laporan</span>
                </div>
                <div class="divide-y divide-slate-100">
                    @foreach ($reports as $rep)
                        <button type="button"
                                @click="switchTab('{{ $rep['id'] }}', '{{ $rep['label'] }}', '{{ $rep['desc'] }}', '{{ $rep['icon'] }}')"
                                :class="activeTab === '{{ $rep['id'] }}'
                                    ? 'bg-blue-50/80 font-bold text-blue-700 border-l-4 border-[var(--theme-color-1)]'
                                    : 'text-slate-600 hover:bg-slate-50 font-medium border-l-4 border-transparent'"
                                class="w-full flex items-center gap-2.5 py-2 px-3 text-xs text-left transition cursor-pointer">
                            <i data-lucide="{{ $rep['icon'] }}" class="w-3.5 h-3.5 shrink-0"></i>
                            <span class="truncate">{{ $rep['label'] }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Right Parameter Card (Compact Width, Clean White Header) -->
            <div class="lg:col-span-9">
                <div class="w-full max-w-xl rounded-xl bg-white border border-slate-200/80 shadow-2xs overflow-hidden">
                    <!-- Clean White Header -->
                    <div class="px-4 py-3 bg-white border-b border-slate-200/80 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 border border-slate-200/80 bg-slate-50"
                             style="color: {{ $themeColor1 }};">
                            <i data-lucide="file-bar-chart-2" class="w-4 h-4"></i>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-sm font-bold text-slate-900 tracking-tight" x-text="activeTitle"></h3>
                            <p class="text-[11px] text-slate-500 truncate" x-text="activeDescription"></p>
                        </div>
                    </div>

                    <div class="p-4">
                    @foreach ($reports as $rep)
                        <form x-show="activeTab === '{{ $rep['id'] }}'"
                              x-cloak
                              id="form_{{ $rep['id'] }}"
                              method="POST"
                              action="{{ $rep['action'] }}"
                              target="_blank"
                              @submit="handleReportSubmit($event, '{{ $rep['id'] }}', {{ $rep['needsProduk'] ? 'true' : 'false' }}, {{ $rep['needsJenis'] ? 'true' : 'false' }})"
                              novalidate
                              class="space-y-3">
                            @csrf

                            <div class="flex items-center gap-1.5 pb-2 border-b border-slate-100">
                                <i data-lucide="sliders-horizontal" class="w-3.5 h-3.5" style="color: {{ $themeColor1 }};"></i>
                                <h4 class="text-xs font-bold text-slate-700">Filter Parameter Laporan</h4>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 items-start">
                                <!-- Cabang -->
                                <div class="sm:col-span-2">
                                    <label for="kode_cabang_{{ $rep['id'] }}" class="block text-xs font-bold text-slate-700 mb-1">
                                        Cabang <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                             :class="hasErr('{{ $rep['id'] }}', 'kode_cabang') ? 'text-rose-500' : 'text-slate-400'">
                                            <i data-lucide="building-2" class="w-4 h-4"></i>
                                        </div>
                                        <select id="kode_cabang_{{ $rep['id'] }}"
                                                name="kode_cabang"
                                                x-model="forms['{{ $rep['id'] }}'].kode_cabang"
                                                @change="clearErr('{{ $rep['id'] }}', 'kode_cabang')"
                                                :class="hasErr('{{ $rep['id'] }}', 'kode_cabang') ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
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
                                    <template x-if="hasErr('{{ $rep['id'] }}', 'kode_cabang')">
                                        <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                            <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                            <span x-text="getErr('{{ $rep['id'] }}', 'kode_cabang')"></span>
                                        </p>
                                    </template>
                                </div>

                                @if ($rep['needsProduk'])
                                    <!-- Produk -->
                                    <div class="sm:col-span-2">
                                        <label for="kode_produk_{{ $rep['id'] }}" class="block text-xs font-bold text-slate-700 mb-1">
                                            Produk <span class="text-rose-500">*</span>
                                        </label>
                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                                 :class="hasErr('{{ $rep['id'] }}', 'kode_produk') ? 'text-rose-500' : 'text-slate-400'">
                                                <i data-lucide="box" class="w-4 h-4"></i>
                                            </div>
                                            <select id="kode_produk_{{ $rep['id'] }}"
                                                    name="kode_produk"
                                                    x-model="forms['{{ $rep['id'] }}'].kode_produk"
                                                    @change="clearErr('{{ $rep['id'] }}', 'kode_produk')"
                                                    :class="hasErr('{{ $rep['id'] }}', 'kode_produk') ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                                    class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 transition">
                                                <option value="">Pilih Produk</option>
                                                @foreach ($produks as $p)
                                                    <option value="{{ $p->kode_produk }}">{{ $p->kode_produk }} - {{ $p->nama_produk }}</option>
                                                @endforeach
                                            </select>
                                            <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                                <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                            </div>
                                        </div>
                                        <template x-if="hasErr('{{ $rep['id'] }}', 'kode_produk')">
                                            <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                                <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                                <span x-text="getErr('{{ $rep['id'] }}', 'kode_produk')"></span>
                                            </p>
                                        </template>
                                    </div>
                                @endif

                                @if ($rep['needsSalesman'])
                                    <!-- Salesman -->
                                    <div class="sm:col-span-2">
                                        <label for="kode_salesman_{{ $rep['id'] }}" class="block text-xs font-bold text-slate-700 mb-1">
                                            Salesman
                                        </label>
                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                                <i data-lucide="user-check" class="w-4 h-4"></i>
                                            </div>
                                            <select id="kode_salesman_{{ $rep['id'] }}"
                                                    name="kode_salesman"
                                                    x-model="forms['{{ $rep['id'] }}'].kode_salesman"
                                                    class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                                                <option value="">Semua Salesman</option>
                                                @foreach ($salesmen as $s)
                                                    <option value="{{ $s->kode_salesman }}">{{ $s->kode_salesman }} - {{ $s->nama_salesman }}</option>
                                                @endforeach
                                            </select>
                                            <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                                <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <!-- Dari Tanggal -->
                                <div>
                                    <label for="dari_{{ $rep['id'] }}" class="block text-xs font-bold text-slate-700 mb-1">
                                        Dari Tanggal <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                             :class="hasErr('{{ $rep['id'] }}', 'dari') ? 'text-rose-500' : 'text-slate-400'">
                                            <i data-lucide="calendar" class="w-4 h-4"></i>
                                        </div>
                                        <input type="text"
                                               id="dari_{{ $rep['id'] }}"
                                               name="dari"
                                               x-model="forms['{{ $rep['id'] }}'].dari"
                                               @change="clearErr('{{ $rep['id'] }}', 'dari')"
                                               placeholder="Pilih Tanggal"
                                               readonly
                                               :class="hasErr('{{ $rep['id'] }}', 'dari') ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                               class="flatpickr-date w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 transition cursor-pointer">
                                    </div>
                                    <template x-if="hasErr('{{ $rep['id'] }}', 'dari')">
                                        <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                            <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                            <span x-text="getErr('{{ $rep['id'] }}', 'dari')"></span>
                                        </p>
                                    </template>
                                </div>

                                <!-- Sampai Tanggal -->
                                <div>
                                    <label for="sampai_{{ $rep['id'] }}" class="block text-xs font-bold text-slate-700 mb-1">
                                        Sampai Tanggal <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                             :class="hasErr('{{ $rep['id'] }}', 'sampai') ? 'text-rose-500' : 'text-slate-400'">
                                            <i data-lucide="calendar" class="w-4 h-4"></i>
                                        </div>
                                        <input type="text"
                                               id="sampai_{{ $rep['id'] }}"
                                               name="sampai"
                                               x-model="forms['{{ $rep['id'] }}'].sampai"
                                               @change="clearErr('{{ $rep['id'] }}', 'sampai')"
                                               placeholder="Pilih Tanggal"
                                               readonly
                                               :class="hasErr('{{ $rep['id'] }}', 'sampai') ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                               class="flatpickr-date w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 transition cursor-pointer">
                                    </div>
                                    <template x-if="hasErr('{{ $rep['id'] }}', 'sampai')">
                                        <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                            <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                            <span x-text="getErr('{{ $rep['id'] }}', 'sampai')"></span>
                                        </p>
                                    </template>
                                </div>

                                @if ($rep['needsJenis'])
                                    <!-- Jenis Rekonsiliasi -->
                                    <div class="sm:col-span-2">
                                        <label for="jenis_rekonsiliasi_{{ $rep['id'] }}" class="block text-xs font-bold text-slate-700 mb-1">
                                            Jenis Rekonsiliasi <span class="text-rose-500">*</span>
                                        </label>
                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                                 :class="hasErr('{{ $rep['id'] }}', 'jenis_rekonsiliasi') ? 'text-rose-500' : 'text-slate-400'">
                                                <i data-lucide="tag" class="w-4 h-4"></i>
                                            </div>
                                            <select id="jenis_rekonsiliasi_{{ $rep['id'] }}"
                                                    name="jenis_rekonsiliasi"
                                                    x-model="forms['{{ $rep['id'] }}'].jenis_rekonsiliasi"
                                                    @change="clearErr('{{ $rep['id'] }}', 'jenis_rekonsiliasi')"
                                                    :class="hasErr('{{ $rep['id'] }}', 'jenis_rekonsiliasi') ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                                    class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 transition">
                                                <option value="">Pilih Jenis Rekonsiliasi</option>
                                                <option value="1">Penjualan</option>
                                                <option value="2">Retur</option>
                                                <option value="3">Promosi</option>
                                            </select>
                                            <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                                <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                            </div>
                                        </div>
                                        <template x-if="hasErr('{{ $rep['id'] }}', 'jenis_rekonsiliasi')">
                                            <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                                <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                                <span x-text="getErr('{{ $rep['id'] }}', 'jenis_rekonsiliasi')"></span>
                                            </p>
                                        </template>
                                    </div>
                                @endif
                            </div>

                            <!-- Action Buttons (Right-Aligned) -->
                            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                                <button type="submit"
                                        name="exportButton"
                                        value="1"
                                        :disabled="submittingTab === '{{ $rep['id'] }}'"
                                        :class="{ 'opacity-75 cursor-not-allowed pointer-events-none': submittingTab === '{{ $rep['id'] }}' }"
                                        class="h-[34px] px-4 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-xs inline-flex items-center gap-1.5 cursor-pointer">
                                    <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5"></i>
                                    <span>Export Excel</span>
                                </button>

                                <button type="submit"
                                        name="submitButton"
                                        value="1"
                                        :disabled="submittingTab === '{{ $rep['id'] }}'"
                                        :class="{ 'opacity-75 cursor-not-allowed pointer-events-none': submittingTab === '{{ $rep['id'] }}' }"
                                        style="background: linear-gradient(135deg, var(--theme-color-1, #2563eb), var(--theme-color-2, #1d4ed8));"
                                        class="h-[34px] px-4 rounded-lg text-white text-xs font-bold transition shadow-xs hover:opacity-90 inline-flex items-center gap-1.5 cursor-pointer">
                                    <template x-if="submittingTab !== '{{ $rep['id'] }}'">
                                        <span class="inline-flex items-center gap-1.5">
                                            <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                                            <span>Cetak Laporan</span>
                                        </span>
                                    </template>
                                    <template x-if="submittingTab === '{{ $rep['id'] }}'">
                                        <span class="inline-flex items-center gap-1.5">
                                            <svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" viewBox="0 0 24 24" fill="none">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                            </svg>
                                            <span>Menyiapkan...</span>
                                        </span>
                                    </template>
                                </button>
                            </div>
                        </form>
                    @endforeach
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

        function laporanGudangCabang() {
            const makeState = () => ({
                kode_cabang: '',
                kode_produk: '',
                kode_salesman: '',
                dari: '{{ now()->startOfMonth()->toDateString() }}',
                sampai: '{{ now()->toDateString() }}',
                jenis_rekonsiliasi: '',
                errors: {},
            });

            return {
                activeTab: 'goodstok',
                activeTitle: 'Lap. Persediaan GS',
                activeDescription: 'Kartu persediaan dan mutasi stok barang baik (Good Stok) per produk.',
                submittingTab: null,
                forms: {
                    goodstok: makeState(),
                    badstok: makeState(),
                    rekappersediaan: makeState(),
                    mutasidpb: makeState(),
                    rekonsiliasibj: makeState(),
                },

                switchTab(id, title, description) {
                    this.activeTab = id;
                    this.activeTitle = title;
                    this.activeDescription = description;
                    this.$nextTick(() => {
                        if (window.lucide) window.lucide.createIcons();
                    });
                },

                hasErr(tab, field) {
                    return !!this.forms[tab].errors[field];
                },

                getErr(tab, field) {
                    return this.forms[tab].errors[field] || '';
                },

                clearErr(tab, field) {
                    this.forms[tab].errors[field] = '';
                },

                handleReportSubmit(event, tab, needsProduk, needsJenis) {
                    const f = this.forms[tab];
                    f.errors = {};

                    if (!f.kode_cabang) f.errors.kode_cabang = 'Silahkan pilih cabang.';
                    if (needsProduk && !f.kode_produk) f.errors.kode_produk = 'Silahkan pilih produk.';
                    if (!f.dari) f.errors.dari = 'Tanggal awal wajib diisi.';
                    if (!f.sampai) f.errors.sampai = 'Tanggal akhir wajib diisi.';
                    else if (f.dari && f.sampai < f.dari) f.errors.sampai = 'Tanggal akhir harus >= tanggal awal.';
                    if (needsJenis && !f.jenis_rekonsiliasi) f.errors.jenis_rekonsiliasi = 'Jenis rekonsiliasi wajib dipilih.';

                    const order = ['kode_cabang', 'kode_produk', 'dari', 'sampai', 'jenis_rekonsiliasi'];
                    const firstErr = order.find(k => !!f.errors[k]);

                    if (firstErr) {
                        event.preventDefault();
                        this.$nextTick(() => document.getElementById(`${firstErr}_${tab}`)?.focus());
                        return;
                    }

                    // Temporary spinner for _blank target
                    this.submittingTab = tab;
                    setTimeout(() => { this.submittingTab = null; }, 2500);
                }
            };
        }
    </script>
    @endpush
</x-app-layout>
