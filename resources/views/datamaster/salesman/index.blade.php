@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#2563eb';
    $themeColor2 = $general_setting->theme_color_2 ?? '#1d4ed8';
@endphp

<x-app-layout>
    <x-slot:title>Data Salesman</x-slot:title>

    <div x-data="salesmanManagement()"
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
                    <span class="font-bold" style="color: {{ $themeColor1 }};">Salesman</span>
                </div>
                <h1 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">Data Salesman</h1>
                <p class="text-xs text-slate-500">Kelola data tenaga penjual, penempatan cabang, kategori, dan status komisi.</p>
            </div>

            <div class="shrink-0">
                <button type="button"
                        @click="openCreateModal()"
                        style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                        class="inline-flex items-center justify-center gap-1.5 h-[34px] px-4 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer whitespace-nowrap">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Tambah Salesman</span>
                </button>
            </div>
        </div>

        <!-- ================= 2. STATISTIC CARDS STRIP ================= -->
        <div class="relative overflow-hidden rounded-xl text-white shadow-xs hover:shadow-md transition duration-200"
             style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});">
            <div class="grid grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-white/15 relative z-10">
                <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Total Salesman</span>
                        <span class="text-lg sm:text-xl font-black text-white font-mono-num block leading-tight">{{ number_format($stats['total']) }}</span>
                        <span class="text-[10px] text-white/55 block">Terdaftar di sistem</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                        <i data-lucide="users" class="w-9 h-9"></i>
                    </div>
                </div>

                <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Salesman Aktif</span>
                        <span class="text-lg sm:text-xl font-black text-white font-mono-num block leading-tight">{{ number_format($stats['aktif']) }}</span>
                        <span class="text-[10px] text-white/55 block">Beroperasi aktif</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                        <i data-lucide="user-check" class="w-9 h-9"></i>
                    </div>
                </div>

                <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Penerima Komisi</span>
                        <span class="text-lg sm:text-xl font-black text-white font-mono-num block leading-tight">{{ number_format($stats['komisi']) }}</span>
                        <span class="text-[10px] text-white/55 block">Status komisi aktif</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                        <i data-lucide="badge-percent" class="w-9 h-9"></i>
                    </div>
                </div>

                <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Kategori Salesman</span>
                        <span class="text-lg sm:text-xl font-black text-white font-mono-num block leading-tight">{{ number_format($stats['kategori']) }}</span>
                        <span class="text-[10px] text-white/55 block">Klasifikasi peran</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                        <i data-lucide="tags" class="w-9 h-9"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= 3. FILTER TOOLBAR (NO-LABEL) ================= -->
        <div class="rounded-xl bg-white border border-slate-200/80 p-3 shadow-2xs">
            <form method="GET" action="{{ route('salesman.index') }}">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2 items-center">
                    <!-- Search Input -->
                    <div class="lg:col-span-4 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="search" class="w-3.5 h-3.5"></i>
                        </div>
                        <input type="text"
                               id="search_search"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Cari kode, nama salesman, no HP, atau NIK..."
                               class="w-full h-[34px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                    </div>

                    <!-- Filter Cabang -->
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

                    <!-- Filter Kategori -->
                    <div class="lg:col-span-3 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="tag" class="w-3.5 h-3.5"></i>
                        </div>
                        <select id="kode_kategori_salesman_search"
                                name="kode_kategori_salesman"
                                class="w-full h-[34px] pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-700 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                            <option value="">Semua Kategori</option>
                            @foreach ($kategoris as $k)
                                <option value="{{ $k->kode_kategori_salesman }}" {{ request('kode_kategori_salesman') === $k->kode_kategori_salesman ? 'selected' : '' }}>
                                    {{ $k->kode_kategori_salesman }} - {{ $k->nama_kategori_salesman }}
                                </option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                        </div>
                    </div>

                    <!-- Filter Actions -->
                    <div class="lg:col-span-2 flex items-center gap-1.5">
                        <button type="submit"
                                style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                                class="flex-1 inline-flex items-center justify-center gap-1.5 h-[34px] px-3.5 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer">
                            <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                            <span>Cari</span>
                        </button>

                        @if(request('search') || request('kode_cabang') || request('kode_kategori_salesman'))
                            <a href="{{ route('salesman.index') }}"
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
                        <!-- Baris 1: Strip Judul Tabel -->
                        <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                            <th colspan="10" class="px-3.5 py-2">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="users" class="w-3.5 h-3.5 text-white/80"></i>
                                        <span class="text-xs font-bold">Daftar Salesman</span>
                                    </div>
                                    <span class="text-[11px] font-semibold text-white/80 font-mono-num">
                                        Total: {{ method_exists($salesman, 'total') ? $salesman->total() : $salesman->count() }} Data
                                    </span>
                                </div>
                            </th>
                        </tr>
                        <!-- Baris 2: Header Kolom -->
                        <tr class="text-[11px] font-bold uppercase tracking-wider text-white/90" style="background-color: {{ $themeColor2 }};">
                            <th class="py-2 px-3">No</th>
                            <th class="py-2 px-3">Kode</th>
                            <th class="py-2 px-3">NIK</th>
                            <th class="py-2 px-3 min-w-[160px]">Nama Salesman</th>
                            <th class="py-2 px-3">Cabang</th>
                            <th class="py-2 px-3">Kategori</th>
                            <th class="py-2 px-3">No. HP</th>
                            <th class="py-2 px-3 text-center">Komisi</th>
                            <th class="py-2 px-3 text-center">Status</th>
                            <th class="py-2 px-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($salesman as $d)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-1.5 px-3 font-mono-num text-slate-500">
                                    {{ $loop->iteration + ($salesman->firstItem() ?? 1) - 1 }}
                                </td>
                                <td class="py-1.5 px-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold font-mono-num bg-slate-100 text-slate-800">
                                        {{ $d->kode_salesman }}
                                    </span>
                                </td>
                                <td class="py-1.5 px-3 font-mono-num text-slate-600">
                                    {{ $d->nik ?: '-' }}
                                </td>
                                <td class="py-1.5 px-3 font-bold text-slate-800">
                                    {{ strtoupper($d->nama_salesman) }}
                                </td>
                                <td class="py-1.5 px-3 text-slate-700">
                                    {{ $d->cabang->nama_cabang ?? $d->kode_cabang }}
                                </td>
                                <td class="py-1.5 px-3 text-slate-600">
                                    {{ $d->kategori->nama_kategori_salesman ?? $d->kode_kategori_salesman }}
                                </td>
                                <td class="py-1.5 px-3 font-mono-num text-slate-600">
                                    {{ $d->no_hp_salesman ?: '-' }}
                                </td>
                                <td class="py-1.5 px-3 text-center">
                                    @if ($d->status_komisi_salesman == '1')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-blue-50 text-blue-700">Komisi</span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-600">Non Komisi</span>
                                    @endif
                                </td>
                                <td class="py-1.5 px-3 text-center">
                                    @if ($d->status_aktif_salesman == '1')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700">Aktif</span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-rose-50 text-rose-700">Non Aktif</span>
                                    @endif
                                </td>
                                <td class="py-1.5 px-3">
                                    <div class="flex items-center justify-center gap-1">
                                        <button type="button"
                                                @click="openEditModal({{ json_encode([
                                                    'kode_salesman' => $d->kode_salesman,
                                                    'nama_salesman' => $d->nama_salesman,
                                                    'alamat_salesman' => $d->alamat_salesman,
                                                    'no_hp_salesman' => $d->no_hp_salesman,
                                                    'kode_kategori_salesman' => $d->kode_kategori_salesman,
                                                    'status_komisi_salesman' => $d->status_komisi_salesman,
                                                    'status_aktif_salesman' => $d->status_aktif_salesman,
                                                    'kode_cabang' => $d->kode_cabang,
                                                    'kode_sales' => $d->kode_sales,
                                                    'nik' => $d->nik,
                                                ]) }})"
                                                title="Edit Salesman"
                                                class="w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 flex items-center justify-center transition cursor-pointer">
                                            <i data-lucide="pencil" class="w-3 h-3"></i>
                                        </button>

                                        <form method="POST"
                                              action="{{ route('salesman.destroy', $d->kode_salesman) }}"
                                              class="inline-flex m-0 p-0 deleteform">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    onclick="confirmDeleteSalesman(this.closest('form'), @js($d->nama_salesman), @js($d->kode_salesman))"
                                                    title="Hapus Salesman"
                                                    class="btn-delete w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition cursor-pointer">
                                                <i data-lucide="trash-2" class="w-3 h-3"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="py-10 text-center text-slate-400">
                                    <div class="flex flex-col items-center justify-center gap-1.5">
                                        <i data-lucide="users" class="w-8 h-8 text-slate-300"></i>
                                        <p class="font-bold text-slate-700 text-xs">Tidak ada data salesman ditemukan</p>
                                        <p class="text-[11px] text-slate-400">Coba sesuaikan kata kunci pencarian atau filter cabang/kategori Anda.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($salesman->hasPages())
                <div class="px-3.5 py-2.5 border-t border-slate-100 bg-slate-50/50">
                    {{ $salesman->links('vendor.pagination.v2') }}
                </div>
            @endif
        </div>

        <!-- ================= 5. MODAL INCLUDES ================= -->
        @include('datamaster.salesman.create')
        @include('datamaster.salesman.edit')

    </div>

    @push('scripts')
    <script>
        function confirmDeleteSalesman(form, namaSalesman, kodeSalesman) {
            Swal.fire({
                title: 'Hapus Data Salesman?',
                text: `Salesman ${namaSalesman} (${kodeSalesman}) akan dihapus permanen dan tidak dapat dipulihkan kembali.`,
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

        function salesmanManagement() {
            const createFieldOrder = [
                'kode_salesman', 'nama_salesman', 'no_hp_salesman', 'alamat_salesman',
                'kode_cabang', 'kode_kategori_salesman', 'status_komisi_salesman', 'status_aktif_salesman'
            ];

            const editFieldOrder = [
                'nama_salesman', 'no_hp_salesman', 'alamat_salesman',
                'kode_cabang', 'kode_kategori_salesman', 'status_komisi_salesman', 'status_aktif_salesman'
            ];

            return {
                isCreateModalOpen: {{ ($errors->any() && old('_modal') === 'create') ? 'true' : 'false' }},
                isEditModalOpen: {{ ($errors->any() && old('_modal') === 'edit') ? 'true' : 'false' }},
                createBouncing: false,
                editBouncing: false,
                isSubmittingCreate: false,
                isSubmittingEdit: false,

                createForm: {
                    kode_salesman: @json(old('_modal') === 'create' ? old('kode_salesman', '') : ''),
                    nama_salesman: @json(old('_modal') === 'create' ? old('nama_salesman', '') : ''),
                    alamat_salesman: @json(old('_modal') === 'create' ? old('alamat_salesman', '') : ''),
                    no_hp_salesman: @json(old('_modal') === 'create' ? old('no_hp_salesman', '') : ''),
                    kode_kategori_salesman: @json(old('_modal') === 'create' ? old('kode_kategori_salesman', '') : ''),
                    status_komisi_salesman: @json(old('_modal') === 'create' ? old('status_komisi_salesman', '') : ''),
                    status_aktif_salesman: @json(old('_modal') === 'create' ? old('status_aktif_salesman', '') : ''),
                    kode_cabang: @json(old('_modal') === 'create' ? old('kode_cabang', '') : ''),
                    kode_sales: @json(old('_modal') === 'create' ? old('kode_sales', '') : ''),
                    nik: @json(old('_modal') === 'create' ? old('nik', '') : ''),
                    touched: {
                        kode_salesman: {{ old('_modal') === 'create' && $errors->has('kode_salesman') ? 'true' : 'false' }},
                        nama_salesman: {{ old('_modal') === 'create' && $errors->has('nama_salesman') ? 'true' : 'false' }},
                        alamat_salesman: {{ old('_modal') === 'create' && $errors->has('alamat_salesman') ? 'true' : 'false' }},
                        no_hp_salesman: {{ old('_modal') === 'create' && $errors->has('no_hp_salesman') ? 'true' : 'false' }},
                        kode_kategori_salesman: {{ old('_modal') === 'create' && $errors->has('kode_kategori_salesman') ? 'true' : 'false' }},
                        status_komisi_salesman: {{ old('_modal') === 'create' && $errors->has('status_komisi_salesman') ? 'true' : 'false' }},
                        status_aktif_salesman: {{ old('_modal') === 'create' && $errors->has('status_aktif_salesman') ? 'true' : 'false' }},
                        kode_cabang: {{ old('_modal') === 'create' && $errors->has('kode_cabang') ? 'true' : 'false' }},
                    },
                    errors: {
                        kode_salesman: @json(old('_modal') === 'create' ? ($errors->first('kode_salesman') ?? '') : ''),
                        nama_salesman: @json(old('_modal') === 'create' ? ($errors->first('nama_salesman') ?? '') : ''),
                        alamat_salesman: @json(old('_modal') === 'create' ? ($errors->first('alamat_salesman') ?? '') : ''),
                        no_hp_salesman: @json(old('_modal') === 'create' ? ($errors->first('no_hp_salesman') ?? '') : ''),
                        kode_kategori_salesman: @json(old('_modal') === 'create' ? ($errors->first('kode_kategori_salesman') ?? '') : ''),
                        status_komisi_salesman: @json(old('_modal') === 'create' ? ($errors->first('status_komisi_salesman') ?? '') : ''),
                        status_aktif_salesman: @json(old('_modal') === 'create' ? ($errors->first('status_aktif_salesman') ?? '') : ''),
                        kode_cabang: @json(old('_modal') === 'create' ? ($errors->first('kode_cabang') ?? '') : ''),
                    }
                },

                editForm: {
                    kode_salesman: @json(old('_modal') === 'edit' ? old('kode_salesman', '') : ''),
                    nama_salesman: @json(old('_modal') === 'edit' ? old('nama_salesman', '') : ''),
                    alamat_salesman: @json(old('_modal') === 'edit' ? old('alamat_salesman', '') : ''),
                    no_hp_salesman: @json(old('_modal') === 'edit' ? old('no_hp_salesman', '') : ''),
                    kode_kategori_salesman: @json(old('_modal') === 'edit' ? old('kode_kategori_salesman', '') : ''),
                    status_komisi_salesman: @json(old('_modal') === 'edit' ? old('status_komisi_salesman', '') : ''),
                    status_aktif_salesman: @json(old('_modal') === 'edit' ? old('status_aktif_salesman', '') : ''),
                    kode_cabang: @json(old('_modal') === 'edit' ? old('kode_cabang', '') : ''),
                    kode_sales: @json(old('_modal') === 'edit' ? old('kode_sales', '') : ''),
                    nik: @json(old('_modal') === 'edit' ? old('nik', '') : ''),
                    touched: {
                        nama_salesman: {{ old('_modal') === 'edit' && $errors->has('nama_salesman') ? 'true' : 'false' }},
                        alamat_salesman: {{ old('_modal') === 'edit' && $errors->has('alamat_salesman') ? 'true' : 'false' }},
                        no_hp_salesman: {{ old('_modal') === 'edit' && $errors->has('no_hp_salesman') ? 'true' : 'false' }},
                        kode_kategori_salesman: {{ old('_modal') === 'edit' && $errors->has('kode_kategori_salesman') ? 'true' : 'false' }},
                        status_komisi_salesman: {{ old('_modal') === 'edit' && $errors->has('status_komisi_salesman') ? 'true' : 'false' }},
                        status_aktif_salesman: {{ old('_modal') === 'edit' && $errors->has('status_aktif_salesman') ? 'true' : 'false' }},
                        kode_cabang: {{ old('_modal') === 'edit' && $errors->has('kode_cabang') ? 'true' : 'false' }},
                    },
                    errors: {
                        nama_salesman: @json(old('_modal') === 'edit' ? ($errors->first('nama_salesman') ?? '') : ''),
                        alamat_salesman: @json(old('_modal') === 'edit' ? ($errors->first('alamat_salesman') ?? '') : ''),
                        no_hp_salesman: @json(old('_modal') === 'edit' ? ($errors->first('no_hp_salesman') ?? '') : ''),
                        kode_kategori_salesman: @json(old('_modal') === 'edit' ? ($errors->first('kode_kategori_salesman') ?? '') : ''),
                        status_komisi_salesman: @json(old('_modal') === 'edit' ? ($errors->first('status_komisi_salesman') ?? '') : ''),
                        status_aktif_salesman: @json(old('_modal') === 'edit' ? ($errors->first('status_aktif_salesman') ?? '') : ''),
                        kode_cabang: @json(old('_modal') === 'edit' ? ($errors->first('kode_cabang') ?? '') : ''),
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
                        kode_salesman: '',
                        nama_salesman: '',
                        alamat_salesman: '',
                        no_hp_salesman: '',
                        kode_kategori_salesman: '',
                        status_komisi_salesman: '1',
                        status_aktif_salesman: '1',
                        kode_cabang: '{{ in_array(auth()->user()->kode_cabang ?? "PST", ["PST", ""], true) ? "" : auth()->user()->kode_cabang }}',
                        kode_sales: '',
                        nik: '',
                        touched: {},
                        errors: {}
                    };
                    this.isCreateModalOpen = true;
                    this.$nextTick(() => {
                        if (window.lucide) window.lucide.createIcons();
                        document.getElementById('kode_salesman_create')?.focus();
                    });
                },

                closeCreateModal() {
                    this.isCreateModalOpen = false;
                },

                openEditModal(item) {
                    this.isSubmittingEdit = false;
                    this.editForm = {
                        kode_salesman: item.kode_salesman,
                        nama_salesman: item.nama_salesman,
                        alamat_salesman: item.alamat_salesman,
                        no_hp_salesman: item.no_hp_salesman,
                        kode_kategori_salesman: item.kode_kategori_salesman,
                        status_komisi_salesman: String(item.status_komisi_salesman ?? '1'),
                        status_aktif_salesman: String(item.status_aktif_salesman ?? '1'),
                        kode_cabang: item.kode_cabang,
                        kode_sales: item.kode_sales ?? '',
                        nik: item.nik ?? '',
                        touched: {},
                        errors: {}
                    };
                    this.isEditModalOpen = true;
                    this.$nextTick(() => {
                        if (window.lucide) window.lucide.createIcons();
                        document.getElementById('nama_salesman_edit')?.focus();
                    });
                },

                closeEditModal() {
                    this.isEditModalOpen = false;
                },

                validateField(form, field) {
                    form.touched[field] = true;
                    const val = form[field] !== null && form[field] !== undefined ? String(form[field]).trim() : '';

                    switch (field) {
                        case 'kode_salesman':
                            if (!val) form.errors.kode_salesman = 'Kode salesman wajib diisi.';
                            else if (val.length > 7) form.errors.kode_salesman = 'Kode salesman maksimal 7 karakter.';
                            else form.errors.kode_salesman = '';
                            break;
                        case 'nama_salesman':
                            form.errors.nama_salesman = !val ? 'Nama salesman wajib diisi.' : '';
                            break;
                        case 'no_hp_salesman':
                            form.errors.no_hp_salesman = !val ? 'Nomor HP salesman wajib diisi.' : '';
                            break;
                        case 'alamat_salesman':
                            form.errors.alamat_salesman = !val ? 'Alamat salesman wajib diisi.' : '';
                            break;
                        case 'kode_cabang':
                            form.errors.kode_cabang = !val ? 'Silahkan pilih cabang.' : '';
                            break;
                        case 'kode_kategori_salesman':
                            form.errors.kode_kategori_salesman = !val ? 'Silahkan pilih kategori salesman.' : '';
                            break;
                        case 'status_komisi_salesman':
                            form.errors.status_komisi_salesman = !val ? 'Status komisi wajib dipilih.' : '';
                            break;
                        case 'status_aktif_salesman':
                            form.errors.status_aktif_salesman = !val ? 'Status aktif wajib dipilih.' : '';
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
                        this.$nextTick(() => {
                            document.getElementById(`${firstError}_create`)?.focus();
                        });
                        return;
                    }

                    this.isSubmittingCreate = true;
                },

                handleEditSubmit(event) {
                    editFieldOrder.forEach(f => this.validateEdit(f));
                    const firstError = editFieldOrder.find(f => !!this.editForm.errors[f]);

                    if (firstError) {
                        event.preventDefault();
                        this.$nextTick(() => {
                            document.getElementById(`${firstError}_edit`)?.focus();
                        });
                        return;
                    }

                    this.isSubmittingEdit = true;
                }
            };
        }
    </script>
    @endpush
</x-app-layout>
