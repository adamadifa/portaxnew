@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#2563eb';
    $themeColor2 = $general_setting->theme_color_2 ?? '#1d4ed8';
@endphp

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endpush

<x-app-layout>
    <x-slot:title>Data Pelanggan</x-slot:title>

    <div x-data="pelangganManagement()"
         class="w-full space-y-3.5"
         style="--theme-color-1: {{ $themeColor1 }}; --theme-color-2: {{ $themeColor2 }};">

        <!-- ================= 1. PAGE TITLE BAR ================= -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-1.5 text-[11px] font-semibold text-slate-400 mb-0.5">
                    <a href="{{ route('dashboard') }}" class="hover:text-slate-600 transition-colors">Home</a>
                    <span>/</span>
                    <span>Data Master</span>
                    <span>/</span>
                    <span class="font-bold" style="color: {{ $themeColor1 }};">Pelanggan</span>
                </div>
                <h1 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">Data Pelanggan</h1>
                <p class="text-xs text-slate-500">Kelola data outlet pelanggan, penempatan salesman, limit kredit, dan status aktif.</p>
            </div>

            <div class="shrink-0">
                <button type="button"
                        @click="openCreateModal()"
                        style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                        class="inline-flex items-center justify-center gap-1.5 h-[34px] px-4 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer whitespace-nowrap">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Tambah Pelanggan</span>
                </button>
            </div>
        </div>

        <!-- ================= 2. STATISTIC CARDS STRIP ================= -->
        <div class="relative overflow-hidden rounded-xl text-white shadow-xs hover:shadow-md transition duration-200"
             style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});">
            <div class="grid grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-white/15 relative z-10">
                <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Total Pelanggan</span>
                        <span class="text-lg sm:text-xl font-black text-white font-mono-num block leading-tight">{{ number_format($stats['total']) }}</span>
                        <span class="text-[10px] text-white/55 block">Terdaftar di sistem</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                        <i data-lucide="users" class="w-9 h-9"></i>
                    </div>
                </div>

                <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Pelanggan Aktif</span>
                        <span class="text-lg sm:text-xl font-black text-white font-mono-num block leading-tight">{{ number_format($stats['aktif']) }}</span>
                        <span class="text-[10px] text-white/55 block">Outlet aktif</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                        <i data-lucide="user-check" class="w-9 h-9"></i>
                    </div>
                </div>

                <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Non Aktif</span>
                        <span class="text-lg sm:text-xl font-black text-white font-mono-num block leading-tight">{{ number_format($stats['nonaktif']) }}</span>
                        <span class="text-[10px] text-white/55 block">Outlet non aktif</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                        <i data-lucide="user-x" class="w-9 h-9"></i>
                    </div>
                </div>

                <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Wilayah Rute</span>
                        <span class="text-lg sm:text-xl font-black text-white font-mono-num block leading-tight">{{ number_format($stats['wilayah']) }}</span>
                        <span class="text-[10px] text-white/55 block">Area distribusi</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                        <i data-lucide="map-pinned" class="w-9 h-9"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= 3. FILTER TOOLBAR (NO-LABEL) ================= -->
        <div class="rounded-xl bg-white border border-slate-200/80 p-3 shadow-2xs">
            <form method="GET" action="{{ route('pelanggan.index') }}">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2 items-center">
                    <!-- Search -->
                    <div class="lg:col-span-4 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="search" class="w-3.5 h-3.5"></i>
                        </div>
                        <input type="text"
                               id="search_search"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Cari kode, nama pelanggan, no HP, atau alamat..."
                               class="w-full h-[34px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                    </div>

                    <!-- Cabang -->
                    @if(in_array(auth()->user()->kode_cabang ?? 'PST', ['PST', ''], true))
<div class="lg:col-span-3 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                        </div>
                        <select id="kode_cabang_search"
                                name="kode_cabang"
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

                    <!-- Status -->
                    <div class="lg:col-span-3 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                        </div>
                        <select id="status_aktif_pelanggan_search"
                                name="status_aktif_pelanggan"
                                class="w-full h-[34px] pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-700 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                            <option value="">Semua Status</option>
                            <option value="1" {{ request('status_aktif_pelanggan') === '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ request('status_aktif_pelanggan') === '0' ? 'selected' : '' }}>Non Aktif</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="lg:col-span-2 flex items-center gap-1.5">
                        <button type="submit"
                                style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                                class="flex-1 inline-flex items-center justify-center gap-1.5 h-[34px] px-3.5 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer">
                            <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                            <span>Cari</span>
                        </button>

                        @if(request('search') || request('kode_cabang') || request('status_aktif_pelanggan') !== null && request('status_aktif_pelanggan') !== '')
                            <a href="{{ route('pelanggan.index') }}"
                               title="Reset Filter"
                               class="inline-flex items-center justify-center h-[34px] px-3 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-xs font-bold transition">
                                <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <!-- ================= 4. DATA TABLE (KOMPAK ~36px) ================= -->
        <div class="rounded-xl bg-white border border-slate-200/80 shadow-2xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                            <th colspan="11" class="px-3.5 py-2">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="users" class="w-3.5 h-3.5 text-white/80"></i>
                                        <span class="text-xs font-bold">Daftar Pelanggan</span>
                                    </div>
                                    <span class="text-[11px] font-semibold text-white/80 font-mono-num">
                                        Total: {{ number_format(method_exists($pelanggan, 'total') ? $pelanggan->total() : $pelanggan->count()) }} Data
                                    </span>
                                </div>
                            </th>
                        </tr>
                        <tr class="text-[11px] font-bold uppercase tracking-wider text-white/90" style="background-color: {{ $themeColor2 }};">
                            <th class="py-2 px-3">No</th>
                            <th class="py-2 px-3">Kode</th>
                            <th class="py-2 px-3">Tgl Register</th>
                            <th class="py-2 px-3 min-w-[180px]">Nama Pelanggan</th>
                            <th class="py-2 px-3">No. HP</th>
                            <th class="py-2 px-3">Cabang</th>
                            <th class="py-2 px-3">Salesman</th>
                            <th class="py-2 px-3">Wilayah</th>
                            <th class="py-2 px-3 text-right">Limit</th>
                            <th class="py-2 px-3 text-center">Status</th>
                            <th class="py-2 px-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($pelanggan as $d)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-1.5 px-3 font-mono-num text-slate-500">
                                    {{ $loop->iteration + ($pelanggan->firstItem() ?? 1) - 1 }}
                                </td>
                                <td class="py-1.5 px-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold font-mono-num bg-slate-100 text-slate-800">
                                        {{ $d->kode_pelanggan }}
                                    </span>
                                </td>
                                <td class="py-1.5 px-3 font-mono-num text-slate-600">
                                    {{ $d->tanggal_register }}
                                </td>
                                <td class="py-1.5 px-3 font-bold text-slate-800">
                                    {{ $d->nama_pelanggan }}
                                </td>
                                <td class="py-1.5 px-3 font-mono-num text-slate-600">
                                    {{ $d->no_hp_pelanggan ?: '-' }}
                                </td>
                                <td class="py-1.5 px-3 font-semibold text-slate-700">
                                    {{ $d->cabang->kode_cabang ?? $d->kode_cabang }}
                                </td>
                                <td class="py-1.5 px-3 text-slate-700">
                                    {{ $d->salesman->nama_salesman ?? $d->kode_salesman }}
                                </td>
                                <td class="py-1.5 px-3 text-slate-600">
                                    {{ $d->wilayah->nama_wilayah ?? ($d->kode_wilayah ?: '-') }}
                                </td>
                                <td class="py-1.5 px-3 text-right font-mono-num text-slate-700">
                                    {{ $d->limit_pelanggan !== null ? number_format($d->limit_pelanggan, 0, ',', '.') : '-' }}
                                </td>
                                <td class="py-1.5 px-3 text-center">
                                    @if ($d->status_aktif_pelanggan == '1')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700">Aktif</span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-rose-50 text-rose-700">Non Aktif</span>
                                    @endif
                                </td>
                                <td class="py-1.5 px-3">
                                    <div class="flex items-center justify-center gap-1">
                                        <button type="button"
                                                @click="openEditModal({{ json_encode([
                                                    'kode_pelanggan' => $d->kode_pelanggan,
                                                    'tanggal_register' => $d->tanggal_register,
                                                    'nama_pelanggan' => $d->nama_pelanggan,
                                                    'no_hp_pelanggan' => $d->no_hp_pelanggan,
                                                    'alamat_toko' => $d->alamat_toko ?? '',
                                                    'kode_cabang' => $d->kode_cabang,
                                                    'kode_salesman' => $d->kode_salesman,
                                                    'limit_pelanggan' => $d->limit_pelanggan ?? '',
                                                    'status_aktif_pelanggan' => $d->status_aktif_pelanggan,
                                                ]) }})"
                                                title="Edit Pelanggan"
                                                class="w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 flex items-center justify-center transition cursor-pointer">
                                            <i data-lucide="pencil" class="w-3 h-3"></i>
                                        </button>

                                        <form method="POST"
                                              action="{{ route('pelanggan.destroy', $d->kode_pelanggan) }}"
                                              class="inline-flex m-0 p-0 deleteform">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    onclick="confirmDeletePelanggan(this.closest('form'), @js($d->nama_pelanggan), @js($d->kode_pelanggan))"
                                                    title="Hapus Pelanggan"
                                                    class="btn-delete w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition cursor-pointer">
                                                <i data-lucide="trash-2" class="w-3 h-3"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="py-10 text-center text-slate-400">
                                    <div class="flex flex-col items-center justify-center gap-1.5">
                                        <i data-lucide="users" class="w-8 h-8 text-slate-300"></i>
                                        <p class="font-bold text-slate-700 text-xs">Tidak ada data pelanggan ditemukan</p>
                                        <p class="text-[11px] text-slate-400">Coba sesuaikan kata kunci pencarian atau filter Anda.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($pelanggan->hasPages())
                <div class="px-3.5 py-2.5 border-t border-slate-100 bg-slate-50/50">
                    {{ $pelanggan->links('vendor.pagination.v2') }}
                </div>
            @endif
        </div>

        @include('datamaster.pelanggan.create')
        @include('datamaster.pelanggan.edit')

    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (window.flatpickr) {
                flatpickr('.flatpickr-date', {
                    dateFormat: 'Y-m-d',
                    allowInput: false,
                });
            }
        });

        function confirmDeletePelanggan(form, namaPelanggan, kodePelanggan) {
            Swal.fire({
                title: 'Hapus Data Pelanggan?',
                text: `Pelanggan ${namaPelanggan} (${kodePelanggan}) akan dihapus permanen.`,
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
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }

        function pelangganManagement() {
            const createFieldOrder = [
                'kode_pelanggan', 'tanggal_register', 'nama_pelanggan', 'no_hp_pelanggan',
                'kode_cabang', 'kode_salesman', 'status_aktif_pelanggan'
            ];

            const editFieldOrder = [
                'tanggal_register', 'nama_pelanggan', 'no_hp_pelanggan',
                'kode_cabang', 'kode_salesman', 'status_aktif_pelanggan'
            ];

            return {
                isCreateModalOpen: {{ ($errors->any() && old('_modal') === 'create') ? 'true' : 'false' }},
                isEditModalOpen: {{ ($errors->any() && old('_modal') === 'edit') ? 'true' : 'false' }},
                createBouncing: false,
                editBouncing: false,
                isSubmittingCreate: false,
                isSubmittingEdit: false,

                createForm: {
                    kode_pelanggan: @json(old('_modal') === 'create' ? old('kode_pelanggan', '') : ''),
                    tanggal_register: @json(old('_modal') === 'create' ? old('tanggal_register', now()->toDateString()) : now()->toDateString()),
                    nama_pelanggan: @json(old('_modal') === 'create' ? old('nama_pelanggan', '') : ''),
                    no_hp_pelanggan: @json(old('_modal') === 'create' ? old('no_hp_pelanggan', '') : ''),
                    alamat_toko: @json(old('_modal') === 'create' ? old('alamat_toko', '') : ''),
                    kode_cabang: @json(old('_modal') === 'create' ? old('kode_cabang', '') : ''),
                    kode_salesman: @json(old('_modal') === 'create' ? old('kode_salesman', '') : ''),
                    limit_pelanggan: @json(old('_modal') === 'create' ? old('limit_pelanggan', '') : ''),
                    status_aktif_pelanggan: @json(old('_modal') === 'create' ? old('status_aktif_pelanggan', '1') : '1'),
                    touched: {
                        kode_pelanggan: {{ old('_modal') === 'create' && $errors->has('kode_pelanggan') ? 'true' : 'false' }},
                        tanggal_register: {{ old('_modal') === 'create' && $errors->has('tanggal_register') ? 'true' : 'false' }},
                        nama_pelanggan: {{ old('_modal') === 'create' && $errors->has('nama_pelanggan') ? 'true' : 'false' }},
                        no_hp_pelanggan: {{ old('_modal') === 'create' && $errors->has('no_hp_pelanggan') ? 'true' : 'false' }},
                        kode_cabang: {{ old('_modal') === 'create' && $errors->has('kode_cabang') ? 'true' : 'false' }},
                        kode_salesman: {{ old('_modal') === 'create' && $errors->has('kode_salesman') ? 'true' : 'false' }},
                        status_aktif_pelanggan: {{ old('_modal') === 'create' && $errors->has('status_aktif_pelanggan') ? 'true' : 'false' }},
                    },
                    errors: {
                        kode_pelanggan: @json(old('_modal') === 'create' ? ($errors->first('kode_pelanggan') ?? '') : ''),
                        tanggal_register: @json(old('_modal') === 'create' ? ($errors->first('tanggal_register') ?? '') : ''),
                        nama_pelanggan: @json(old('_modal') === 'create' ? ($errors->first('nama_pelanggan') ?? '') : ''),
                        no_hp_pelanggan: @json(old('_modal') === 'create' ? ($errors->first('no_hp_pelanggan') ?? '') : ''),
                        kode_cabang: @json(old('_modal') === 'create' ? ($errors->first('kode_cabang') ?? '') : ''),
                        kode_salesman: @json(old('_modal') === 'create' ? ($errors->first('kode_salesman') ?? '') : ''),
                        status_aktif_pelanggan: @json(old('_modal') === 'create' ? ($errors->first('status_aktif_pelanggan') ?? '') : ''),
                    }
                },

                editForm: {
                    kode_pelanggan: @json(old('_modal') === 'edit' ? old('kode_pelanggan', '') : ''),
                    tanggal_register: @json(old('_modal') === 'edit' ? old('tanggal_register', '') : ''),
                    nama_pelanggan: @json(old('_modal') === 'edit' ? old('nama_pelanggan', '') : ''),
                    no_hp_pelanggan: @json(old('_modal') === 'edit' ? old('no_hp_pelanggan', '') : ''),
                    alamat_toko: @json(old('_modal') === 'edit' ? old('alamat_toko', '') : ''),
                    kode_cabang: @json(old('_modal') === 'edit' ? old('kode_cabang', '') : ''),
                    kode_salesman: @json(old('_modal') === 'edit' ? old('kode_salesman', '') : ''),
                    limit_pelanggan: @json(old('_modal') === 'edit' ? old('limit_pelanggan', '') : ''),
                    status_aktif_pelanggan: @json(old('_modal') === 'edit' ? old('status_aktif_pelanggan', '1') : '1'),
                    touched: {
                        tanggal_register: {{ old('_modal') === 'edit' && $errors->has('tanggal_register') ? 'true' : 'false' }},
                        nama_pelanggan: {{ old('_modal') === 'edit' && $errors->has('nama_pelanggan') ? 'true' : 'false' }},
                        no_hp_pelanggan: {{ old('_modal') === 'edit' && $errors->has('no_hp_pelanggan') ? 'true' : 'false' }},
                        kode_cabang: {{ old('_modal') === 'edit' && $errors->has('kode_cabang') ? 'true' : 'false' }},
                        kode_salesman: {{ old('_modal') === 'edit' && $errors->has('kode_salesman') ? 'true' : 'false' }},
                        status_aktif_pelanggan: {{ old('_modal') === 'edit' && $errors->has('status_aktif_pelanggan') ? 'true' : 'false' }},
                    },
                    errors: {
                        tanggal_register: @json(old('_modal') === 'edit' ? ($errors->first('tanggal_register') ?? '') : ''),
                        nama_pelanggan: @json(old('_modal') === 'edit' ? ($errors->first('nama_pelanggan') ?? '') : ''),
                        no_hp_pelanggan: @json(old('_modal') === 'edit' ? ($errors->first('no_hp_pelanggan') ?? '') : ''),
                        kode_cabang: @json(old('_modal') === 'edit' ? ($errors->first('kode_cabang') ?? '') : ''),
                        kode_salesman: @json(old('_modal') === 'edit' ? ($errors->first('kode_salesman') ?? '') : ''),
                        status_aktif_pelanggan: @json(old('_modal') === 'edit' ? ($errors->first('status_aktif_pelanggan') ?? '') : ''),
                    }
                },

                bounceCreateModal() {
                    this.createBouncing = true;
                    setTimeout(() => { this.createBouncing = false; }, 150);
                },

                bounceEditModal() {
                    this.editBouncing = true;
                    setTimeout(() => { this.editBouncing = false; }, 150);
                },

                openCreateModal() {
                    this.isSubmittingCreate = false;
                    this.createForm = {
                        kode_pelanggan: '',
                        tanggal_register: '{{ now()->toDateString() }}',
                        nama_pelanggan: '',
                        no_hp_pelanggan: '',
                        alamat_toko: '',
                        kode_cabang: '{{ in_array(auth()->user()->kode_cabang ?? "PST", ["PST", ""], true) ? "" : auth()->user()->kode_cabang }}',
                        kode_salesman: '',
                        limit_pelanggan: '',
                        status_aktif_pelanggan: '1',
                        touched: {},
                        errors: {}
                    };
                    this.isCreateModalOpen = true;
                    this.$nextTick(() => {
                        if (window.lucide) window.lucide.createIcons();
                        document.getElementById('kode_pelanggan_create')?.focus();
                    });
                },

                closeCreateModal() {
                    this.isCreateModalOpen = false;
                },

                openEditModal(item) {
                    this.isSubmittingEdit = false;
                    this.editForm = {
                        kode_pelanggan: item.kode_pelanggan,
                        tanggal_register: item.tanggal_register,
                        nama_pelanggan: item.nama_pelanggan,
                        no_hp_pelanggan: item.no_hp_pelanggan,
                        alamat_toko: item.alamat_toko ?? '',
                        kode_cabang: item.kode_cabang,
                        kode_salesman: item.kode_salesman,
                        limit_pelanggan: item.limit_pelanggan ?? '',
                        status_aktif_pelanggan: String(item.status_aktif_pelanggan ?? '1'),
                        touched: {},
                        errors: {}
                    };
                    this.isEditModalOpen = true;
                    this.$nextTick(() => {
                        if (window.lucide) window.lucide.createIcons();
                        document.getElementById('nama_pelanggan_edit')?.focus();
                    });
                },

                closeEditModal() {
                    this.isEditModalOpen = false;
                },

                validateField(form, field) {
                    form.touched[field] = true;
                    const raw = form[field];
                    const val = raw !== null && raw !== undefined ? String(raw).trim() : '';

                    switch (field) {
                        case 'kode_pelanggan':
                            if (!val) form.errors.kode_pelanggan = 'Kode pelanggan wajib diisi.';
                            else if (val.length > 13) form.errors.kode_pelanggan = 'Kode pelanggan maksimal 13 karakter.';
                            else form.errors.kode_pelanggan = '';
                            break;
                        case 'tanggal_register':
                            form.errors.tanggal_register = !val ? 'Tanggal register wajib diisi.' : '';
                            break;
                        case 'nama_pelanggan':
                            form.errors.nama_pelanggan = !val ? 'Nama pelanggan wajib diisi.' : '';
                            break;
                        case 'no_hp_pelanggan':
                            form.errors.no_hp_pelanggan = !val ? 'Nomor HP pelanggan wajib diisi.' : '';
                            break;
                        case 'kode_cabang':
                            form.errors.kode_cabang = !val ? 'Silahkan pilih cabang.' : '';
                            break;
                        case 'kode_salesman':
                            form.errors.kode_salesman = !val ? 'Silahkan pilih salesman.' : '';
                            break;
                        case 'status_aktif_pelanggan':
                            form.errors.status_aktif_pelanggan = !val ? 'Status aktif wajib dipilih.' : '';
                            break;
                    }
                },

                validateCreate(field) {
                    this.validateField(this.createForm, field);
                },

                validateEdit(field) {
                    this.validateField(this.editForm, field);
                },

                handleCreateSubmit(event) {
                    createFieldOrder.forEach(f => this.validateCreate(f));
                    const firstError = createFieldOrder.find(f => !!this.createForm.errors[f]);
                    if (firstError) {
                        event.preventDefault();
                        this.$nextTick(() => document.getElementById(`${firstError}_create`)?.focus());
                        return;
                    }
                    this.isSubmittingCreate = true;
                },

                handleEditSubmit(event) {
                    editFieldOrder.forEach(f => this.validateEdit(f));
                    const firstError = editFieldOrder.find(f => !!this.editForm.errors[f]);
                    if (firstError) {
                        event.preventDefault();
                        this.$nextTick(() => document.getElementById(`${firstError}_edit`)?.focus());
                        return;
                    }
                    this.isSubmittingEdit = true;
                }
            };
        }
    </script>
    @endpush
</x-app-layout>
