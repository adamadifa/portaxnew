@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#2563eb';
    $themeColor2 = $general_setting->theme_color_2 ?? '#1d4ed8';

    $reports = [
        ['id' => 'penjualan', 'label' => 'Penjualan', 'desc' => 'Rincian transaksi faktur penjualan per item, DPP, PPN, potongan, dan netto.', 'icon' => 'shopping-cart', 'route' => route('laporanmarketing.cetakpenjualan')],
        ['id' => 'rekappenjualan', 'label' => 'Rekap Penjualan', 'desc' => 'Rekapitulasi penjualan per salesman: bruto, potongan, retur, netto, dan penerimaan.', 'icon' => 'bar-chart-3', 'route' => route('laporanmarketing.cetakrekappenjualan')],
        ['id' => 'kasbesar', 'label' => 'Kas Besar', 'desc' => 'Laporan penerimaan pembayaran tunai, transfer, titipan, dan tagihan faktur.', 'icon' => 'wallet', 'route' => route('laporanmarketing.cetakkasbesar')],
        ['id' => 'retur', 'label' => 'Retur', 'desc' => 'Rincian retur penjualan ganti barang (GB) dan potong faktur (PF) per item.', 'icon' => 'rotate-ccw', 'route' => route('laporanmarketing.cetakretur')],
        ['id' => 'tunaikredit', 'label' => 'Tunai Kredit', 'desc' => 'Perbandingan penjualan tunai dan kredit per produk beserta potongan & retur.', 'icon' => 'arrow-left-right', 'route' => route('laporanmarketing.cetaktunaikredit')],
        ['id' => 'kartupiutang', 'label' => 'Kartu Piutang', 'desc' => 'Monitoring piutang faktur pelanggan: bruto, potongan, retur, netto, bayar, dan saldo.', 'icon' => 'credit-card', 'route' => route('laporanmarketing.cetakkartupiutang')],
        ['id' => 'pembelian', 'label' => 'Pembelian', 'desc' => 'Rincian pembelian barang marketing dari supplier beserta DPP & PPN 11%.', 'icon' => 'shopping-bag', 'route' => route('laporanmarketing.cetakpembelian')],
        ['id' => 'kartuhutang', 'label' => 'Kartu Hutang', 'desc' => 'Kartu hutang pembelian supplier: total pembelian (DPP+PPN), pembayaran, dan saldo.', 'icon' => 'file-spreadsheet', 'route' => route('laporanmarketing.cetakkartuhutang')],
    ];
@endphp

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endpush

<x-app-layout>
    <x-slot:title>Laporan Marketing</x-slot:title>

    <div x-data="laporanMarketing()"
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
                    <span class="font-bold" style="color: {{ $themeColor1 }};">Laporan</span>
                </div>
                <h1 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">Laporan Marketing</h1>
                <p class="text-xs text-slate-500">Cetak dan export laporan penjualan, kas besar, retur, piutang, pembelian, dan hutang supplier.</p>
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

            <!-- Parameter Card (Compact max-w-3xl, White Professional Header) -->
            <div class="lg:col-span-9">
                <div class="max-w-3xl rounded-xl bg-white border border-slate-200/80 shadow-2xs overflow-hidden">
                    <div class="px-5 py-3.5 bg-white border-b border-slate-200/80 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 border border-slate-200/80 bg-slate-50"
                                 style="color: {{ $themeColor1 }};">
                                <i data-lucide="file-bar-chart-2" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <h2 class="text-sm font-bold text-slate-900 tracking-tight" x-text="'Laporan ' + activeLabel">Laporan Penjualan</h2>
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
                              @submit="validateForm($event, '{{ $rep['id'] }}')"
                              novalidate
                              class="p-5 space-y-3.5">
                            @csrf
                            <input type="hidden" name="export_excel" :value="isExcel ? '1' : '0'">

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <!-- Cabang -->
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Cabang</label>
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
                                </div>

                                @if (in_array($rep['id'], ['penjualan', 'rekappenjualan', 'kasbesar', 'retur', 'tunaikredit', 'kartupiutang']))
                                    <!-- Salesman -->
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1">Salesman</label>
                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                                <i data-lucide="user-check" class="w-4 h-4"></i>
                                            </div>
                                            <select name="kode_salesman"
                                                    class="w-full h-[36px] pl-9 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                                <option value="">Semua Salesman</option>
                                                @foreach ($salesmen as $s)
                                                    <option value="{{ $s->kode_salesman }}">{{ $s->nama_salesman }} ({{ $s->kode_cabang }})</option>
                                                @endforeach
                                            </select>
                                            <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                                <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                @if (in_array($rep['id'], ['penjualan', 'kartupiutang']))
                                    <!-- Pelanggan -->
                                    <div class="{{ $rep['id'] === 'kartupiutang' ? 'sm:col-span-2' : '' }}">
                                        <label class="block text-xs font-bold text-slate-700 mb-1">Pelanggan</label>
                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                                <i data-lucide="user" class="w-4 h-4"></i>
                                            </div>
                                            <select name="kode_pelanggan"
                                                    class="w-full h-[36px] pl-9 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                                <option value="">Semua Pelanggan</option>
                                                @foreach ($pelanggans as $pl)
                                                    <option value="{{ $pl->kode_pelanggan }}">{{ $pl->kode_pelanggan }} - {{ $pl->nama_pelanggan }}</option>
                                                @endforeach
                                            </select>
                                            <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                                <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                @if ($rep['id'] === 'penjualan')
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Transaksi</label>
                                        <select name="jenis_transaksi"
                                                class="w-full h-[36px] px-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                            <option value="">Semua Jenis</option>
                                            <option value="T">Tunai (T)</option>
                                            <option value="K">Kredit (K)</option>
                                        </select>
                                    </div>
                                @endif

                                @if ($rep['id'] === 'retur')
                                    <div class="sm:col-span-2">
                                        <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Retur</label>
                                        <select name="jenis_retur"
                                                class="w-full h-[36px] px-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                            <option value="">Semua Jenis</option>
                                            <option value="GB">Ganti Barang (GB)</option>
                                            <option value="PF">Potong Faktur (PF)</option>
                                        </select>
                                    </div>
                                @endif

                                @if (in_array($rep['id'], ['pembelian', 'kartuhutang']))
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1">Supplier</label>
                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                                <i data-lucide="factory" class="w-4 h-4"></i>
                                            </div>
                                            <select name="kode_supplier"
                                                    class="w-full h-[36px] pl-9 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                                <option value="">Semua Supplier</option>
                                                @foreach ($suppliers as $sup)
                                                    <option value="{{ $sup->kode_supplier }}">{{ $sup->kode_supplier }} - {{ $sup->nama_supplier }}</option>
                                                @endforeach
                                            </select>
                                            <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                                <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <!-- Periode Tanggal (Selalu Sejajar) -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <!-- Dari Tanggal -->
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">
                                        Dari Tanggal <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                            <i data-lucide="calendar" class="w-4 h-4"></i>
                                        </div>
                                        <input type="text"
                                               name="dari"
                                               x-model="dari"
                                               readonly
                                               placeholder="YYYY-MM-DD"
                                               class="flatpickr-date w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                    </div>
                                </div>

                                <!-- Sampai Tanggal -->
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">
                                        Sampai Tanggal <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                            <i data-lucide="calendar" class="w-4 h-4"></i>
                                        </div>
                                        <input type="text"
                                               name="sampai"
                                               x-model="sampai"
                                               readonly
                                               placeholder="YYYY-MM-DD"
                                               class="flatpickr-date w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                    </div>
                                </div>
                            </div>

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

        function laporanMarketing() {
            return {
                activeTab: 'penjualan',
                activeLabel: 'Penjualan',
                activeDesc: 'Rincian transaksi faktur penjualan per item, DPP, PPN, potongan, dan netto.',
                dari: '{{ now()->startOfMonth()->toDateString() }}',
                sampai: '{{ now()->toDateString() }}',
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
