@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#2563eb';
    $themeColor2 = $general_setting->theme_color_2 ?? '#1d4ed8';
    $bulanNames = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
@endphp

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endpush

<x-app-layout>
    <x-slot:title>Saldo Awal Kas Besar</x-slot:title>

    <div x-data="saldoKasBesarManagement()"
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
                    <span class="font-bold" style="color: {{ $themeColor1 }};">Saldo Awal Kas Besar</span>
                </div>
                <h1 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">Saldo Awal Kas Besar</h1>
                <p class="text-xs text-slate-500">Kelola saldo awal kas besar per cabang, bulan, dan tahun.</p>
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

        <!-- 2. FILTER TOOLBAR (NO-LABEL) -->
        <div class="rounded-xl bg-white border border-slate-200/80 p-3 shadow-2xs">
            <form method="GET" action="{{ route('sakasbesar.index') }}">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2 items-center">
                    @if(in_array(auth()->user()->kode_cabang ?? 'PST', ['PST', ''], true))
<div class="lg:col-span-4 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                        </div>
                        <select name="kode_cabang"
                                class="w-full h-[34px] pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-700 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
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
                                class="w-full h-[34px] pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-700 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                            <option value="">Semua Bulan</option>
                            @foreach ($bulanNames as $num => $name)
                                <option value="{{ $num }}" {{ (string) request('bulan') === (string) $num ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                        </div>
                    </div>

                    <div class="lg:col-span-3 relative">
                        <input type="number"
                               name="tahun"
                               value="{{ request('tahun') }}"
                               placeholder="Tahun (mis. 2026)"
                               class="w-full h-[34px] px-3 text-xs font-semibold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                    </div>

                    <div class="lg:col-span-2 flex items-center gap-1.5">
                        <button type="submit"
                                style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                                class="flex-1 inline-flex items-center justify-center gap-1.5 h-[34px] px-3.5 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer">
                            <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                            <span>Cari</span>
                        </button>

                        @if(request('kode_cabang') || request('bulan') || request('tahun'))
                            <a href="{{ route('sakasbesar.index') }}"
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
                            <th colspan="7" class="px-3.5 py-2">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="landmark" class="w-3.5 h-3.5 text-white/80"></i>
                                        <span class="text-xs font-bold">Daftar Saldo Awal Kas Besar</span>
                                    </div>
                                    <span class="text-[11px] font-semibold text-white/80 font-mono-num">
                                        Total: {{ $saldoawal->total() }} Data
                                    </span>
                                </div>
                            </th>
                        </tr>
                        <tr class="text-[11px] font-bold uppercase tracking-wider text-white/90" style="background-color: {{ $themeColor2 }};">
                            <th class="py-2 px-3">No</th>
                            <th class="py-2 px-3">Kode</th>
                            <th class="py-2 px-3">Tanggal</th>
                            <th class="py-2 px-3">Periode</th>
                            <th class="py-2 px-3">Cabang</th>
                            <th class="py-2 px-3 text-right">Jumlah Saldo</th>
                            <th class="py-2 px-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($saldoawal as $d)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-1.5 px-3 font-mono-num text-slate-500">
                                    {{ $loop->iteration + ($saldoawal->firstItem() ?? 1) - 1 }}
                                </td>
                                <td class="py-1.5 px-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold font-mono-num bg-slate-100 text-slate-800">
                                        {{ $d->kode_saldo_awal }}
                                    </span>
                                </td>
                                <td class="py-1.5 px-3 font-mono-num text-slate-600">{{ $d->tanggal }}</td>
                                <td class="py-1.5 px-3 font-semibold text-slate-700">{{ $bulanNames[$d->bulan] ?? $d->bulan }} {{ $d->tahun }}</td>
                                <td class="py-1.5 px-3 font-bold text-slate-800">{{ $d->cabang->nama_cabang ?? $d->kode_cabang }}</td>
                                <td class="py-1.5 px-3 text-right font-mono-num font-bold text-slate-900">
                                    Rp {{ number_format((int) $d->jumlah_saldo, 0, ',', '.') }}
                                </td>
                                <td class="py-1.5 px-3">
                                    <div class="flex items-center justify-center gap-1">
                                        <button type="button"
                                                @click="openEditModal({{ json_encode([
                                                    'kode_saldo_awal' => $d->kode_saldo_awal,
                                                    'tanggal' => $d->tanggal,
                                                    'bulan' => $d->bulan,
                                                    'tahun' => $d->tahun,
                                                    'kode_cabang' => $d->kode_cabang,
                                                    'jumlah_saldo' => (int) $d->jumlah_saldo,
                                                ]) }})"
                                                title="Edit Saldo Awal"
                                                class="w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 flex items-center justify-center transition cursor-pointer">
                                            <i data-lucide="pencil" class="w-3 h-3"></i>
                                        </button>

                                        <form method="POST"
                                              action="{{ route('sakasbesar.destroy', $d->kode_saldo_awal) }}"
                                              class="inline-flex m-0 p-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    onclick="confirmDeleteSaldo(this.closest('form'), @js($d->kode_saldo_awal))"
                                                    title="Hapus Saldo Awal"
                                                    class="w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition cursor-pointer">
                                                <i data-lucide="trash-2" class="w-3 h-3"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-10 text-center text-slate-400">
                                    <div class="flex flex-col items-center justify-center gap-1.5">
                                        <i data-lucide="landmark" class="w-8 h-8 text-slate-300"></i>
                                        <p class="font-bold text-slate-700 text-xs">Tidak ada data saldo awal kas besar</p>
                                        <p class="text-[11px] text-slate-400">Klik "Tambah Saldo Awal" untuk mencatat saldo awal kas besar.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($saldoawal->hasPages())
                <div class="px-3.5 py-2.5 border-t border-slate-100 bg-slate-50/50">
                    {{ $saldoawal->links('vendor.pagination.v2') }}
                </div>
            @endif
        </div>

        <!-- 4. MODAL CREATE / EDIT -->
        <div x-show="isModalOpen"
             x-cloak
             style="display: none;"
             class="fixed inset-0 z-50 overflow-y-auto"
             role="dialog"
             aria-modal="true">
            <div @click="bounceModal()" class="fixed inset-0 bg-slate-900/55 backdrop-blur-xs"></div>
            <div class="flex min-h-full items-center justify-center p-4" @click.self="bounceModal()">
                <div :class="{ 'scale-[1.015] shadow-2xl': isBouncing }"
                     class="relative w-full max-w-md rounded-xl bg-white shadow-xl border border-slate-200/80 overflow-hidden transition-all duration-150">
                    <div class="px-5 py-3.5 border-b border-slate-200/80 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <i data-lucide="landmark" class="w-4 h-4" style="color: {{ $themeColor1 }};"></i>
                            <h3 class="text-sm font-bold text-slate-900" x-text="mode === 'create' ? 'Tambah Saldo Awal Kas Besar' : 'Edit Saldo Awal Kas Besar'"></h3>
                        </div>
                        <button type="button" @click="closeModal()" class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center cursor-pointer">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>

                    <form method="POST"
                          :action="mode === 'create' ? '{{ route('sakasbesar.store') }}' : `{{ url('sakasbesar') }}/${form.kode_saldo_awal}`"
                          @submit="handleSubmit($event)"
                          novalidate
                          class="p-5 space-y-3">
                        @csrf
                        <template x-if="mode === 'edit'">
                            <input type="hidden" name="_method" value="PUT">
                        </template>

                        <div>
                            <label for="sa_tanggal" class="block text-xs font-bold text-slate-700 mb-1">
                                Tanggal <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                    <i data-lucide="calendar" class="w-4 h-4"></i>
                                </div>
                                <input type="text"
                                       id="sa_tanggal"
                                       name="tanggal"
                                       x-model="form.tanggal"
                                       placeholder="Pilih Tanggal"
                                       readonly
                                       :class="errors.tanggal ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="flatpickr-date w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border bg-white text-slate-800 cursor-pointer focus:outline-hidden focus:ring-2">
                            </div>
                            <template x-if="errors.tanggal">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="errors.tanggal"></p>
                            </template>
                        </div>

                        <div class="grid grid-cols-2 gap-2.5">
                            <div>
                                <label for="sa_bulan" class="block text-xs font-bold text-slate-700 mb-1">
                                    Bulan <span class="text-rose-500">*</span>
                                </label>
                                <select id="sa_bulan"
                                        name="bulan"
                                        x-model="form.bulan"
                                        class="w-full h-[36px] px-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                    @foreach ($bulanNames as $num => $name)
                                        <option value="{{ $num }}">{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="sa_tahun" class="block text-xs font-bold text-slate-700 mb-1">
                                    Tahun <span class="text-rose-500">*</span>
                                </label>
                                <input type="number"
                                       id="sa_tahun"
                                       name="tahun"
                                       x-model="form.tahun"
                                       placeholder="2026"
                                       :class="errors.tahun ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="w-full h-[36px] px-3 text-xs font-semibold font-mono-num rounded-lg border bg-white text-slate-800 focus:outline-hidden focus:ring-2">
                                <template x-if="errors.tahun">
                                    <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="errors.tahun"></p>
                                </template>
                            </div>
                        </div>

                        @if(in_array(auth()->user()->kode_cabang ?? 'PST', ['PST', ''], true))
<div>
                            <label for="sa_cabang" class="block text-xs font-bold text-slate-700 mb-1">
                                Cabang <span class="text-rose-500">*</span>
                            </label>
                            <select id="sa_cabang"
                                    name="kode_cabang"
                                    x-model="form.kode_cabang"
                                    :class="errors.kode_cabang ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                    class="w-full h-[36px] px-3 text-xs font-semibold rounded-lg border bg-white text-slate-800 focus:outline-hidden focus:ring-2">
                                <option value="">-- Pilih Cabang --</option>
                                @foreach ($cabangs as $c)
                                    <option value="{{ $c->kode_cabang }}">{{ $c->kode_cabang }} - {{ $c->nama_cabang }}</option>
                                @endforeach
                            </select>
                            <template x-if="errors.kode_cabang">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="errors.kode_cabang"></p>
                            </template>
                        </div>
@else
<input type="hidden" name="kode_cabang" value="{{ auth()->user()->kode_cabang }}">
@endif

                        <div>
                            <label for="sa_jumlah" class="block text-xs font-bold text-slate-700 mb-1">
                                Jumlah Saldo <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-xs font-bold text-slate-400">Rp</span>
                                <input type="text"
                                       inputmode="numeric"
                                       id="sa_jumlah"
                                       :value="form.jumlahDisplay"
                                       @input="onSaldoInput($event)"
                                       placeholder="0"
                                       :class="errors.jumlah_saldo ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="w-full h-[36px] pl-9 pr-3 text-right text-xs font-bold font-mono-num rounded-lg border bg-white text-slate-800 focus:outline-hidden focus:ring-2">
                                <input type="hidden" name="jumlah_saldo" :value="form.jumlah_saldo">
                            </div>
                            <template x-if="errors.jumlah_saldo">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="errors.jumlah_saldo"></p>
                            </template>
                        </div>

                        <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                            <button type="button" @click="closeModal()" class="h-[34px] px-4 rounded-lg border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 cursor-pointer">Batal</button>
                            <button type="submit"
                                    :disabled="isSubmitting"
                                    style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                                    class="h-[34px] px-4 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 cursor-pointer">
                                <span x-show="!isSubmitting">Simpan</span>
                                <span x-show="isSubmitting">Menyimpan...</span>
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

        function confirmDeleteSaldo(form, kode) {
            Swal.fire({
                title: 'Hapus Saldo Awal?',
                text: `Data saldo awal ${kode} akan dihapus permanen.`,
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

        function saldoKasBesarManagement() {
            return {
                isModalOpen: false,
                isBouncing: false,
                isSubmitting: false,
                mode: 'create',
                form: {
                    kode_saldo_awal: '',
                    tanggal: '{{ now()->toDateString() }}',
                    bulan: {{ (int) now()->format('n') }},
                    tahun: '{{ now()->format('Y') }}',
                    kode_cabang: '{{ in_array(auth()->user()->kode_cabang ?? "PST", ["PST", ""], true) ? "" : auth()->user()->kode_cabang }}',
                    jumlah_saldo: 0,
                    jumlahDisplay: '',
                },
                errors: {},

                bounceModal() {
                    this.isBouncing = true;
                    setTimeout(() => { this.isBouncing = false; }, 150);
                },

                onSaldoInput(e) {
                    const raw = String(e.target.value || '').replace(/\D/g, '');
                    const num = raw ? parseInt(raw, 10) : 0;
                    this.form.jumlah_saldo = num;
                    this.form.jumlahDisplay = num > 0 ? new Intl.NumberFormat('id-ID').format(num) : '';
                    e.target.value = this.form.jumlahDisplay;
                },

                openCreateModal() {
                    this.mode = 'create';
                    this.isSubmitting = false;
                    this.errors = {};
                    this.form = {
                        kode_saldo_awal: '',
                        tanggal: '{{ now()->toDateString() }}',
                        bulan: {{ (int) now()->format('n') }},
                        tahun: '{{ now()->format('Y') }}',
                        kode_cabang: '{{ in_array(auth()->user()->kode_cabang ?? "PST", ["PST", ""], true) ? "" : auth()->user()->kode_cabang }}',
                        jumlah_saldo: 0,
                        jumlahDisplay: '',
                    };
                    this.isModalOpen = true;
                    this.$nextTick(() => document.getElementById('sa_cabang')?.focus());
                },

                openEditModal(item) {
                    this.mode = 'edit';
                    this.isSubmitting = false;
                    this.errors = {};
                    const num = Number(item.jumlah_saldo) || 0;
                    this.form = {
                        kode_saldo_awal: item.kode_saldo_awal,
                        tanggal: item.tanggal,
                        bulan: item.bulan,
                        tahun: item.tahun,
                        kode_cabang: item.kode_cabang,
                        jumlah_saldo: num,
                        jumlahDisplay: num > 0 ? new Intl.NumberFormat('id-ID').format(num) : '0',
                    };
                    this.isModalOpen = true;
                    this.$nextTick(() => document.getElementById('sa_jumlah')?.focus());
                },

                closeModal() {
                    this.isModalOpen = false;
                },

                handleSubmit(event) {
                    this.errors = {};
                    if (!this.form.tanggal) this.errors.tanggal = 'Tanggal wajib diisi.';
                    if (!this.form.tahun || String(this.form.tahun).length !== 4) this.errors.tahun = 'Tahun harus 4 digit.';
                    if (!this.form.kode_cabang) this.errors.kode_cabang = 'Silahkan pilih cabang.';
                    if (this.form.jumlah_saldo === '' || Number(this.form.jumlah_saldo) < 0) this.errors.jumlah_saldo = 'Jumlah saldo wajib diisi.';

                    if (Object.keys(this.errors).length > 0) {
                        event.preventDefault();
                        const first = Object.keys(this.errors)[0];
                        const map = { tanggal: 'sa_tanggal', tahun: 'sa_tahun', kode_cabang: 'sa_cabang', jumlah_saldo: 'sa_jumlah' };
                        this.$nextTick(() => document.getElementById(map[first])?.focus());
                        return;
                    }
                    this.isSubmitting = true;
                }
            };
        }
    </script>
    @endpush
</x-app-layout>
