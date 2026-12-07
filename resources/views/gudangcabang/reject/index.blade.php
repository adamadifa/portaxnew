@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#2563eb';
    $themeColor2 = $general_setting->theme_color_2 ?? '#1d4ed8';
@endphp

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endpush

<x-app-layout>
    <x-slot:title>Reject Gudang Cabang</x-slot:title>

    <div x-data="rejectManagement()"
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
                    <span class="font-bold" style="color: {{ $themeColor1 }};">Reject</span>
                </div>
                <h1 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">Reject Gudang Cabang</h1>
                <p class="text-xs text-slate-500">Kelola mutasi barang reject gudang (RG), reject mobil (RM), dan reject pasar (RP).</p>
            </div>

            <div class="shrink-0">
                <button type="button"
                        @click="openCreateModal()"
                        style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                        class="inline-flex items-center justify-center gap-1.5 h-[34px] px-4 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer whitespace-nowrap">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Tambah Reject</span>
                </button>
            </div>
        </div>

        <!-- 2. STATISTIC CARDS STRIP -->
        <div class="relative overflow-hidden rounded-xl text-white shadow-xs hover:shadow-md transition duration-200"
             style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});">
            <div class="grid grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-white/15 relative z-10">
                <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Total Reject</span>
                        <span class="text-lg sm:text-xl font-black text-white font-mono-num block leading-tight">{{ number_format($stats['total']) }}</span>
                        <span class="text-[10px] text-white/55 block">Dokumen tercatat</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                        <i data-lucide="package-x" class="w-9 h-9"></i>
                    </div>
                </div>

                <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Bulan Ini</span>
                        <span class="text-lg sm:text-xl font-black text-white font-mono-num block leading-tight">{{ number_format($stats['bulan_ini']) }}</span>
                        <span class="text-[10px] text-white/55 block">Transaksi berjalan</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                        <i data-lucide="calendar-check" class="w-9 h-9"></i>
                    </div>
                </div>

                <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Total Qty (Pcs)</span>
                        <span class="text-lg sm:text-xl font-black text-white font-mono-num block leading-tight">{{ number_format($stats['total_qty']) }}</span>
                        <span class="text-[10px] text-white/55 block">Akumulasi reject</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                        <i data-lucide="boxes" class="w-9 h-9"></i>
                    </div>
                </div>

                <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Cabang Terlibat</span>
                        <span class="text-lg sm:text-xl font-black text-white font-mono-num block leading-tight">{{ number_format($stats['cabang']) }}</span>
                        <span class="text-[10px] text-white/55 block">Cabang pelapor</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                        <i data-lucide="building-2" class="w-9 h-9"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. FILTER TOOLBAR (NO-LABEL) -->
        <div class="rounded-xl bg-white border border-slate-200/80 p-3 shadow-2xs">
            <form method="GET" action="{{ route('reject.index') }}">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2 items-center">
                    <div class="lg:col-span-3 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="search" class="w-3.5 h-3.5"></i>
                        </div>
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Cari no mutasi atau keterangan..."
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
                        <select name="jenis_mutasi"
                                class="w-full h-[34px] pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-700 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                            <option value="">Semua Jenis</option>
                            @foreach ($jenisMutasis as $jm)
                                <option value="{{ $jm->kode_jenis_mutasi }}" {{ request('jenis_mutasi') === $jm->kode_jenis_mutasi ? 'selected' : '' }}>
                                    {{ $jm->kode_jenis_mutasi }} - {{ $jm->jenis_mutasi }}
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

                        @if(request('search') || request('kode_cabang') || request('jenis_mutasi') || request('dari') || request('sampai'))
                            <a href="{{ route('reject.index') }}"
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
                                        <i data-lucide="package-x" class="w-3.5 h-3.5 text-white/80"></i>
                                        <span class="text-xs font-bold">Daftar Reject Gudang Cabang</span>
                                    </div>
                                    <span class="text-[11px] font-semibold text-white/80 font-mono-num">
                                        Total: {{ method_exists($reject, 'total') ? $reject->total() : $reject->count() }} Data
                                    </span>
                                </div>
                            </th>
                        </tr>
                        <tr class="text-[11px] font-bold uppercase tracking-wider text-white/90" style="background-color: {{ $themeColor2 }};">
                            <th class="py-2 px-3">No</th>
                            <th class="py-2 px-3">No. Mutasi</th>
                            <th class="py-2 px-3">Tanggal</th>
                            <th class="py-2 px-3">Cabang</th>
                            <th class="py-2 px-3">Jenis Reject</th>
                            <th class="py-2 px-3 min-w-[160px]">Keterangan</th>
                            <th class="py-2 px-3 text-right">Item</th>
                            <th class="py-2 px-3 text-right">Total Qty (Pcs)</th>
                            <th class="py-2 px-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($reject as $d)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-1.5 px-3 font-mono-num text-slate-500">
                                    {{ $loop->iteration + ($reject->firstItem() ?? 1) - 1 }}
                                </td>
                                <td class="py-1.5 px-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold font-mono-num bg-slate-100 text-slate-800">
                                        {{ $d->no_mutasi }}
                                    </span>
                                </td>
                                <td class="py-1.5 px-3 font-mono-num text-slate-600">
                                    {{ $d->tanggal }}
                                </td>
                                <td class="py-1.5 px-3 font-semibold text-slate-800">
                                    {{ $d->cabang->nama_cabang ?? $d->kode_cabang }}
                                </td>
                                <td class="py-1.5 px-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-rose-50 text-rose-700">
                                        {{ $d->jenisMutasi->jenis_mutasi ?? $d->jenis_mutasi }}
                                    </span>
                                </td>
                                <td class="py-1.5 px-3 text-slate-600">
                                    {{ $d->keterangan ?: '-' }}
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
                                                    'no_mutasi' => $d->no_mutasi,
                                                    'tanggal' => $d->tanggal,
                                                    'kode_cabang' => $d->kode_cabang,
                                                    'jenis_mutasi' => $d->jenis_mutasi,
                                                    'keterangan' => $d->keterangan ?? '',
                                                    'details' => $d->details->map(fn($dt) => ['kode_produk' => $dt->kode_produk, 'jumlah' => $dt->jumlah])->values(),
                                                ]) }})"
                                                title="Edit Reject"
                                                class="w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 flex items-center justify-center transition cursor-pointer">
                                            <i data-lucide="pencil" class="w-3 h-3"></i>
                                        </button>

                                        <form method="POST"
                                              action="{{ route('reject.destroy', $d->no_mutasi) }}"
                                              class="inline-flex m-0 p-0 deleteform">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    onclick="confirmDeleteReject(this.closest('form'), @js($d->no_mutasi))"
                                                    title="Hapus Reject"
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
                                        <i data-lucide="package-x" class="w-8 h-8 text-slate-300"></i>
                                        <p class="font-bold text-slate-700 text-xs">Belum ada data reject</p>
                                        <p class="text-[11px] text-slate-400">Klik tombol "Tambah Reject" untuk mencatat barang reject.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($reject->hasPages())
                <div class="px-3.5 py-2.5 border-t border-slate-100 bg-slate-50/50">
                    {{ $reject->links('vendor.pagination.v2') }}
                </div>
            @endif
        </div>

        @include('gudangcabang.partials.mutasi-modal', [
            'modalIcon' => 'package-x',
            'createTitle' => 'Tambah Data Reject',
            'editTitle' => 'Edit Data Reject',
            'modalSubtitle' => 'Catat mutasi barang reject gudang, mobil, atau pasar.',
            'storeUrl' => route('reject.store'),
            'baseUrl' => url('reject'),
            'showNoSuratJalan' => false,
            'showJenisMutasi' => true,
        ])
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (window.flatpickr) {
                flatpickr('.flatpickr-date', { dateFormat: 'Y-m-d', allowInput: false });
            }
        });

        function confirmDeleteReject(form, noMutasi) {
            Swal.fire({
                title: 'Hapus Data Reject?',
                text: `Dokumen ${noMutasi} beserta seluruh detail item akan dihapus permanen.`,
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

        function rejectManagement() {
            const produkList = {!! json_encode($produks->map(fn($p) => [
                'kode_produk' => $p->kode_produk,
                'isi_pcs_dus' => (int) $p->isi_pcs_dus,
                'isi_pcs_pack' => (int) $p->isi_pcs_pack,
            ])->values()) !!};

            const emptyItems = () => {
                const map = {};
                produkList.forEach(p => { map[p.kode_produk] = { dus: '', pack: '', pcs: '' }; });
                return map;
            };

            return {
                isModalOpen: false,
                isBouncing: false,
                isSubmitting: false,
                mode: 'create',
                form: {
                    no_mutasi: '',
                    tanggal: '{{ now()->toDateString() }}',
                    kode_cabang: '{{ in_array(auth()->user()->kode_cabang ?? "PST", ["PST", ""], true) ? "" : auth()->user()->kode_cabang }}',
                    jenis_mutasi: '',
                    keterangan: '',
                    items: emptyItems(),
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
                        no_mutasi: '',
                        tanggal: '{{ now()->toDateString() }}',
                        kode_cabang: '{{ in_array(auth()->user()->kode_cabang ?? "PST", ["PST", ""], true) ? "" : auth()->user()->kode_cabang }}',
                        jenis_mutasi: '',
                        keterangan: '',
                        items: emptyItems(),
                        touched: {},
                        errors: {},
                    };
                    this.isModalOpen = true;
                    this.$nextTick(() => {
                        if (window.lucide) window.lucide.createIcons();
                        document.getElementById('kode_cabang_mutasi')?.focus();
                    });
                },

                openEditModal(item) {
                    this.mode = 'edit';
                    this.isSubmitting = false;
                    const itemsMap = emptyItems();
                    (item.details || []).forEach(dt => {
                        const prod = produkList.find(p => p.kode_produk === dt.kode_produk);
                        if (!prod) return;
                        let rem = parseInt(dt.jumlah, 10) || 0;
                        const dus = prod.isi_pcs_dus > 0 ? Math.floor(rem / prod.isi_pcs_dus) : 0;
                        rem = prod.isi_pcs_dus > 0 ? rem % prod.isi_pcs_dus : rem;
                        const pack = prod.isi_pcs_pack > 0 ? Math.floor(rem / prod.isi_pcs_pack) : 0;
                        const pcs = prod.isi_pcs_pack > 0 ? rem % prod.isi_pcs_pack : rem;
                        itemsMap[dt.kode_produk] = { dus: dus || '', pack: pack || '', pcs: pcs || '' };
                    });
                    this.form = {
                        no_mutasi: item.no_mutasi,
                        tanggal: item.tanggal,
                        kode_cabang: item.kode_cabang,
                        jenis_mutasi: item.jenis_mutasi,
                        keterangan: item.keterangan ?? '',
                        items: itemsMap,
                        touched: {},
                        errors: {},
                    };
                    this.isModalOpen = true;
                    this.$nextTick(() => {
                        if (window.lucide) window.lucide.createIcons();
                        document.getElementById('kode_cabang_mutasi')?.focus();
                    });
                },

                closeModal() {
                    this.isModalOpen = false;
                },

                validate(field) {
                    this.form.touched[field] = true;
                    const val = this.form[field] !== null && this.form[field] !== undefined ? String(this.form[field]).trim() : '';
                    if (field === 'tanggal') this.form.errors.tanggal = !val ? 'Tanggal reject wajib diisi.' : '';
                    if (field === 'kode_cabang') this.form.errors.kode_cabang = !val ? 'Silahkan pilih cabang.' : '';
                    if (field === 'jenis_mutasi') this.form.errors.jenis_mutasi = !val ? 'Jenis reject wajib dipilih.' : '';
                },

                handleSubmit(event) {
                    ['tanggal', 'kode_cabang', 'jenis_mutasi'].forEach(f => this.validate(f));
                    const firstError = ['tanggal', 'kode_cabang', 'jenis_mutasi'].find(f => !!this.form.errors[f]);
                    if (firstError) {
                        event.preventDefault();
                        const idMap = { tanggal: 'tanggal_mutasi', kode_cabang: 'kode_cabang_mutasi', jenis_mutasi: 'jenis_mutasi_mutasi' };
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
