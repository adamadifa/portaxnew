@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#2563eb';
    $themeColor2 = $general_setting->theme_color_2 ?? '#1d4ed8';
@endphp

<x-app-layout>
    <x-slot:title>Data Cabang</x-slot:title>

    <div x-data="cabangManagement()"
         class="w-full space-y-3.5"
         style="--theme-color-1: {{ $themeColor1 }}; --theme-color-2: {{ $themeColor2 }};">

        <!-- ================= 1. PAGE TITLE BAR ================= -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-1.5 text-[11px] font-semibold text-slate-400 mb-0.5">
                    <a href="{{ route('dashboard') }}" class="hover:text-slate-600 dark:hover:text-slate-300 transition-colors">Home</a>
                    <span>/</span>
                    <span>Data Master</span>
                    <span>/</span>
                    <span class="font-bold" style="color: {{ $themeColor1 }};">Cabang</span>
                </div>
                <h1 class="text-lg sm:text-xl font-black text-slate-900 dark:text-white tracking-tight">Data Cabang Operasional</h1>
                <p class="text-xs text-slate-500 dark:text-slate-400">Kelola data kantor cabang, legalitas PT, titik koordinat, dan wilayah regional.</p>
            </div>

            <div class="shrink-0">
                <button type="button"
                        @click="openCreateModal()"
                        style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                        class="inline-flex items-center justify-center gap-1.5 h-[34px] px-4 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer whitespace-nowrap">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Tambah Cabang</span>
                </button>
            </div>
        </div>

        <!-- ================= 2. STATISTIC CARDS STRIP ================= -->
        <div class="relative overflow-hidden rounded-xl text-white shadow-xs hover:shadow-md transition duration-200"
             style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});">
            <div class="grid grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-white/15 relative z-10">
                <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Total Cabang</span>
                        <span class="text-lg sm:text-xl font-black text-white font-mono-num block leading-tight">{{ number_format($stats['total']) }}</span>
                        <span class="text-[10px] text-white/55 block">Terdaftar di sistem</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                        <i data-lucide="building-2" class="w-9 h-9"></i>
                    </div>
                </div>

                <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Cabang Aktif</span>
                        <span class="text-lg sm:text-xl font-black text-white font-mono-num block leading-tight">{{ number_format($stats['aktif']) }}</span>
                        <span class="text-[10px] text-white/55 block">Beroperasi normal</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                        <i data-lucide="check-circle-2" class="w-9 h-9"></i>
                    </div>
                </div>

                <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Wilayah Regional</span>
                        <span class="text-lg sm:text-xl font-black text-white font-mono-num block leading-tight">{{ number_format($stats['total_regional']) }}</span>
                        <span class="text-[10px] text-white/55 block">Area cakupan</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                        <i data-lucide="map" class="w-9 h-9"></i>
                    </div>
                </div>

                <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Rata-Rata Radius</span>
                        <span class="text-lg sm:text-xl font-black text-white font-mono-num block leading-tight">{{ number_format($stats['avg_radius']) }} m</span>
                        <span class="text-[10px] text-white/55 block">Batas area presensi</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                        <i data-lucide="radar" class="w-9 h-9"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= 3. FILTER TOOLBAR (NO-LABEL) ================= -->
        <div class="rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 p-3 shadow-2xs">
            <form method="GET" action="{{ route('cabang.index') }}">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2 items-center">
                    <!-- Search Input -->
                    <div class="lg:col-span-6 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="search" class="w-3.5 h-3.5"></i>
                        </div>
                        <input type="text"
                               id="search_search"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Cari kode cabang, nama cabang, nama PT, atau domain..."
                               class="w-full h-[34px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                    </div>

                    <!-- Filter Regional -->
                    <div class="lg:col-span-4 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                        </div>
                        <select id="regional_search"
                                name="regional"
                                class="w-full h-[34px] pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                            <option value="">Semua Regional</option>
                            @foreach ($regionals as $r)
                                <option value="{{ $r->kode_regional }}" {{ request('regional') === $r->kode_regional ? 'selected' : '' }}>
                                    {{ $r->kode_regional }} - {{ $r->nama_regional }}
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

                        @if(request('search') || request('regional'))
                            <a href="{{ route('cabang.index') }}"
                               title="Reset Filter"
                               class="inline-flex items-center justify-center h-[34px] px-3 rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 text-xs font-bold transition">
                                <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <!-- ================= 4. DATA TABLE (KOMPAK ~36px) ================= -->
        <div class="rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-2xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <!-- Baris 1: Strip Judul Tabel -->
                        <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                            <th colspan="12" class="px-3.5 py-2">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="building-2" class="w-3.5 h-3.5 text-white/80"></i>
                                        <span class="text-xs font-bold">Daftar Cabang Perusahaan</span>
                                    </div>
                                    <span class="text-[11px] font-semibold text-white/80 font-mono-num">
                                        Total: {{ method_exists($cabang, 'total') ? $cabang->total() : $cabang->count() }} Data
                                    </span>
                                </div>
                            </th>
                        </tr>
                        <!-- Baris 2: Header Kolom -->
                        <tr class="text-[11px] font-bold uppercase tracking-wider text-white/90" style="background-color: {{ $themeColor2 }};">
                            <th class="py-2 px-3">No</th>
                            <th class="py-2 px-3">Kode</th>
                            <th class="py-2 px-3 min-w-[140px]">Nama Cabang</th>
                            <th class="py-2 px-3">Regional</th>
                            <th class="py-2 px-3">Kode PT</th>
                            <th class="py-2 px-3 min-w-[180px]">Nama PT</th>
                            <th class="py-2 px-3">Telepon</th>
                            <th class="py-2 px-3">Domain</th>
                            <th class="py-2 px-3">Koordinat</th>
                            <th class="py-2 px-3">Radius</th>
                            <th class="py-2 px-3 text-center">Urutan</th>
                            <th class="py-2 px-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80 text-xs">
                        @forelse ($cabang as $d)
                            <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                                <td class="py-1.5 px-3 font-mono-num text-slate-500 dark:text-slate-400">
                                    {{ $loop->iteration + ($cabang->firstItem() ?? 1) - 1 }}
                                </td>
                                <td class="py-1.5 px-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold font-mono-num bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-200">
                                        {{ $d->kode_cabang }}
                                    </span>
                                </td>
                                <td class="py-1.5 px-3 font-bold text-slate-800 dark:text-slate-100">
                                    {{ strtoupper($d->nama_cabang) }}
                                </td>
                                <td class="py-1.5 px-3 text-slate-600 dark:text-slate-300">
                                    {{ $d->regional->nama_regional ?? $d->kode_regional }}
                                </td>
                                <td class="py-1.5 px-3 font-mono-num font-semibold text-slate-700 dark:text-slate-300">
                                    {{ $d->kode_pt ?: '-' }}
                                </td>
                                <td class="py-1.5 px-3 text-slate-700 dark:text-slate-300">
                                    {{ $d->nama_pt ?: '-' }}
                                </td>
                                <td class="py-1.5 px-3 font-mono-num text-slate-600 dark:text-slate-400">
                                    {{ $d->telepon_cabang ?: '-' }}
                                </td>
                                <td class="py-1.5 px-3 text-slate-600 dark:text-slate-400">
                                    {{ $d->domain ?: '-' }}
                                </td>
                                <td class="py-1.5 px-3 font-mono-num text-slate-600 dark:text-slate-400">
                                    {{ $d->lokasi_cabang ?: '-' }}
                                </td>
                                <td class="py-1.5 px-3 font-mono-num text-slate-600 dark:text-slate-400">
                                    {{ $d->radius_cabang ? $d->radius_cabang . ' m' : '-' }}
                                </td>
                                <td class="py-1.5 px-3 text-center font-mono-num font-semibold text-slate-600 dark:text-slate-300">
                                    #{{ $d->urutan }}
                                </td>
                                <td class="py-1.5 px-3">
                                    <div class="flex items-center justify-center gap-1">
                                        <button type="button"
                                                @click="openEditModal({{ json_encode([
                                                    'kode_cabang' => $d->kode_cabang,
                                                    'nama_cabang' => $d->nama_cabang,
                                                    'alamat_cabang' => $d->alamat_cabang,
                                                    'telepon_cabang' => $d->telepon_cabang,
                                                    'lokasi_cabang' => $d->lokasi_cabang,
                                                    'radius_cabang' => $d->radius_cabang,
                                                    'kode_regional' => $d->kode_regional,
                                                    'kode_pt' => $d->kode_pt,
                                                    'nama_pt' => $d->nama_pt,
                                                    'domain' => $d->domain,
                                                    'urutan' => $d->urutan,
                                                    'color_marker' => $d->color_marker ?? '#3b82f6',
                                                ]) }})"
                                                title="Edit Cabang"
                                                class="w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 flex items-center justify-center transition cursor-pointer">
                                            <i data-lucide="pencil" class="w-3 h-3"></i>
                                        </button>

                                        <form method="POST"
                                              action="{{ route('cabang.destroy', $d->kode_cabang) }}"
                                              class="inline-flex m-0 p-0 deleteform">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    onclick="confirmDeleteCabang(this.closest('form'), @js($d->nama_cabang), @js($d->kode_cabang))"
                                                    title="Hapus Cabang"
                                                    class="btn-delete w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition cursor-pointer">
                                                <i data-lucide="trash-2" class="w-3 h-3"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="py-10 text-center text-slate-400">
                                    <div class="flex flex-col items-center justify-center gap-1.5">
                                        <i data-lucide="building-2" class="w-8 h-8 text-slate-300 dark:text-slate-600"></i>
                                        <p class="font-bold text-slate-700 dark:text-slate-300 text-xs">Tidak ada data cabang ditemukan</p>
                                        <p class="text-[11px] text-slate-400">Coba sesuaikan kata kunci pencarian atau filter regional Anda.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($cabang->hasPages())
                <div class="px-3.5 py-2.5 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50">
                    {{ $cabang->links('vendor.pagination.v2') }}
                </div>
            @endif
        </div>

        <!-- ================= 5. MODAL INCLUDES ================= -->
        @include('datamaster.cabang.create')
        @include('datamaster.cabang.edit')

    </div>

    @push('scripts')
    <script>
        function confirmDeleteCabang(form, namaCabang, kodeCabang) {
            Swal.fire({
                title: 'Hapus Data Cabang?',
                text: `Cabang ${namaCabang} (${kodeCabang}) akan dihapus permanen dan tidak dapat dipulihkan kembali.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                buttonsStyling: false,
                customClass: {
                    popup: 'v2-delete-modal rounded-xl',
                    confirmButton: 'inline-flex items-center justify-center h-[34px] px-4 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition shadow-xs cursor-pointer',
                    cancelButton: 'inline-flex items-center justify-center h-[34px] px-4 rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 text-xs font-bold hover:bg-slate-50 transition shadow-2xs cursor-pointer mr-2'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }

        function cabangManagement() {
            const createFieldOrder = [
                'kode_cabang', 'nama_cabang', 'kode_regional', 'telepon_cabang',
                'alamat_cabang', 'lokasi_cabang', 'radius_cabang',
                'kode_pt', 'nama_pt', 'urutan'
            ];

            const editFieldOrder = [
                'nama_cabang', 'kode_regional', 'telepon_cabang',
                'alamat_cabang', 'lokasi_cabang', 'radius_cabang',
                'kode_pt', 'nama_pt', 'urutan'
            ];

            return {
                isCreateModalOpen: {{ ($errors->any() && old('_modal') === 'create') ? 'true' : 'false' }},
                isEditModalOpen: {{ ($errors->any() && old('_modal') === 'edit') ? 'true' : 'false' }},
                createBouncing: false,
                editBouncing: false,
                isSubmittingCreate: false,
                isSubmittingEdit: false,

                createForm: {
                    kode_cabang: @json(old('_modal') === 'create' ? old('kode_cabang', '') : ''),
                    nama_cabang: @json(old('_modal') === 'create' ? old('nama_cabang', '') : ''),
                    alamat_cabang: @json(old('_modal') === 'create' ? old('alamat_cabang', '') : ''),
                    telepon_cabang: @json(old('_modal') === 'create' ? old('telepon_cabang', '') : ''),
                    lokasi_cabang: @json(old('_modal') === 'create' ? old('lokasi_cabang', '') : ''),
                    radius_cabang: @json(old('_modal') === 'create' ? old('radius_cabang', '') : ''),
                    kode_regional: @json(old('_modal') === 'create' ? old('kode_regional', '') : ''),
                    kode_pt: @json(old('_modal') === 'create' ? old('kode_pt', '') : ''),
                    nama_pt: @json(old('_modal') === 'create' ? old('nama_pt', '') : ''),
                    domain: @json(old('_modal') === 'create' ? old('domain', '') : ''),
                    urutan: @json(old('_modal') === 'create' ? old('urutan', '') : ''),
                    color_marker: @json(old('_modal') === 'create' ? old('color_marker', '#3b82f6') : '#3b82f6'),
                    touched: {
                        kode_cabang: {{ old('_modal') === 'create' && $errors->has('kode_cabang') ? 'true' : 'false' }},
                        nama_cabang: {{ old('_modal') === 'create' && $errors->has('nama_cabang') ? 'true' : 'false' }},
                        alamat_cabang: {{ old('_modal') === 'create' && $errors->has('alamat_cabang') ? 'true' : 'false' }},
                        telepon_cabang: {{ old('_modal') === 'create' && $errors->has('telepon_cabang') ? 'true' : 'false' }},
                        lokasi_cabang: {{ old('_modal') === 'create' && $errors->has('lokasi_cabang') ? 'true' : 'false' }},
                        radius_cabang: {{ old('_modal') === 'create' && $errors->has('radius_cabang') ? 'true' : 'false' }},
                        kode_regional: {{ old('_modal') === 'create' && $errors->has('kode_regional') ? 'true' : 'false' }},
                        kode_pt: {{ old('_modal') === 'create' && $errors->has('kode_pt') ? 'true' : 'false' }},
                        nama_pt: {{ old('_modal') === 'create' && $errors->has('nama_pt') ? 'true' : 'false' }},
                        urutan: {{ old('_modal') === 'create' && $errors->has('urutan') ? 'true' : 'false' }},
                    },
                    errors: {
                        kode_cabang: @json(old('_modal') === 'create' ? ($errors->first('kode_cabang') ?? '') : ''),
                        nama_cabang: @json(old('_modal') === 'create' ? ($errors->first('nama_cabang') ?? '') : ''),
                        alamat_cabang: @json(old('_modal') === 'create' ? ($errors->first('alamat_cabang') ?? '') : ''),
                        telepon_cabang: @json(old('_modal') === 'create' ? ($errors->first('telepon_cabang') ?? '') : ''),
                        lokasi_cabang: @json(old('_modal') === 'create' ? ($errors->first('lokasi_cabang') ?? '') : ''),
                        radius_cabang: @json(old('_modal') === 'create' ? ($errors->first('radius_cabang') ?? '') : ''),
                        kode_regional: @json(old('_modal') === 'create' ? ($errors->first('kode_regional') ?? '') : ''),
                        kode_pt: @json(old('_modal') === 'create' ? ($errors->first('kode_pt') ?? '') : ''),
                        nama_pt: @json(old('_modal') === 'create' ? ($errors->first('nama_pt') ?? '') : ''),
                        urutan: @json(old('_modal') === 'create' ? ($errors->first('urutan') ?? '') : ''),
                    }
                },

                editForm: {
                    kode_cabang: @json(old('_modal') === 'edit' ? old('kode_cabang', '') : ''),
                    nama_cabang: @json(old('_modal') === 'edit' ? old('nama_cabang', '') : ''),
                    alamat_cabang: @json(old('_modal') === 'edit' ? old('alamat_cabang', '') : ''),
                    telepon_cabang: @json(old('_modal') === 'edit' ? old('telepon_cabang', '') : ''),
                    lokasi_cabang: @json(old('_modal') === 'edit' ? old('lokasi_cabang', '') : ''),
                    radius_cabang: @json(old('_modal') === 'edit' ? old('radius_cabang', '') : ''),
                    kode_regional: @json(old('_modal') === 'edit' ? old('kode_regional', '') : ''),
                    kode_pt: @json(old('_modal') === 'edit' ? old('kode_pt', '') : ''),
                    nama_pt: @json(old('_modal') === 'edit' ? old('nama_pt', '') : ''),
                    domain: @json(old('_modal') === 'edit' ? old('domain', '') : ''),
                    urutan: @json(old('_modal') === 'edit' ? old('urutan', '') : ''),
                    color_marker: @json(old('_modal') === 'edit' ? old('color_marker', '#3b82f6') : '#3b82f6'),
                    touched: {
                        nama_cabang: {{ old('_modal') === 'edit' && $errors->has('nama_cabang') ? 'true' : 'false' }},
                        alamat_cabang: {{ old('_modal') === 'edit' && $errors->has('alamat_cabang') ? 'true' : 'false' }},
                        telepon_cabang: {{ old('_modal') === 'edit' && $errors->has('telepon_cabang') ? 'true' : 'false' }},
                        lokasi_cabang: {{ old('_modal') === 'edit' && $errors->has('lokasi_cabang') ? 'true' : 'false' }},
                        radius_cabang: {{ old('_modal') === 'edit' && $errors->has('radius_cabang') ? 'true' : 'false' }},
                        kode_regional: {{ old('_modal') === 'edit' && $errors->has('kode_regional') ? 'true' : 'false' }},
                        kode_pt: {{ old('_modal') === 'edit' && $errors->has('kode_pt') ? 'true' : 'false' }},
                        nama_pt: {{ old('_modal') === 'edit' && $errors->has('nama_pt') ? 'true' : 'false' }},
                        urutan: {{ old('_modal') === 'edit' && $errors->has('urutan') ? 'true' : 'false' }},
                    },
                    errors: {
                        nama_cabang: @json(old('_modal') === 'edit' ? ($errors->first('nama_cabang') ?? '') : ''),
                        alamat_cabang: @json(old('_modal') === 'edit' ? ($errors->first('alamat_cabang') ?? '') : ''),
                        telepon_cabang: @json(old('_modal') === 'edit' ? ($errors->first('telepon_cabang') ?? '') : ''),
                        lokasi_cabang: @json(old('_modal') === 'edit' ? ($errors->first('lokasi_cabang') ?? '') : ''),
                        radius_cabang: @json(old('_modal') === 'edit' ? ($errors->first('radius_cabang') ?? '') : ''),
                        kode_regional: @json(old('_modal') === 'edit' ? ($errors->first('kode_regional') ?? '') : ''),
                        kode_pt: @json(old('_modal') === 'edit' ? ($errors->first('kode_pt') ?? '') : ''),
                        nama_pt: @json(old('_modal') === 'edit' ? ($errors->first('nama_pt') ?? '') : ''),
                        urutan: @json(old('_modal') === 'edit' ? ($errors->first('urutan') ?? '') : ''),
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
                        kode_cabang: '',
                        nama_cabang: '',
                        alamat_cabang: '',
                        telepon_cabang: '',
                        lokasi_cabang: '',
                        radius_cabang: 100,
                        kode_regional: '',
                        kode_pt: '',
                        nama_pt: '',
                        domain: '',
                        urutan: '',
                        color_marker: '#3b82f6',
                        touched: {},
                        errors: {}
                    };
                    this.isCreateModalOpen = true;
                    this.$nextTick(() => {
                        if (window.lucide) window.lucide.createIcons();
                        document.getElementById('kode_cabang_create')?.focus();
                    });
                },

                closeCreateModal() {
                    this.isCreateModalOpen = false;
                },

                openEditModal(item) {
                    this.isSubmittingEdit = false;
                    this.editForm = {
                        kode_cabang: item.kode_cabang,
                        nama_cabang: item.nama_cabang,
                        alamat_cabang: item.alamat_cabang,
                        telepon_cabang: item.telepon_cabang,
                        lokasi_cabang: item.lokasi_cabang,
                        radius_cabang: item.radius_cabang,
                        kode_regional: item.kode_regional,
                        kode_pt: item.kode_pt,
                        nama_pt: item.nama_pt,
                        domain: item.domain ?? '',
                        urutan: item.urutan,
                        color_marker: item.color_marker ?? '#3b82f6',
                        touched: {},
                        errors: {}
                    };
                    this.isEditModalOpen = true;
                    this.$nextTick(() => {
                        if (window.lucide) window.lucide.createIcons();
                        document.getElementById('nama_cabang_edit')?.focus();
                    });
                },

                closeEditModal() {
                    this.isEditModalOpen = false;
                },

                validateField(form, field) {
                    form.touched[field] = true;
                    const val = form[field] !== null && form[field] !== undefined ? String(form[field]).trim() : '';

                    switch (field) {
                        case 'kode_cabang':
                            if (!val) form.errors.kode_cabang = 'Kode cabang wajib diisi.';
                            else if (val.length !== 3) form.errors.kode_cabang = 'Kode cabang harus tepat 3 karakter.';
                            else form.errors.kode_cabang = '';
                            break;
                        case 'nama_cabang':
                            form.errors.nama_cabang = !val ? 'Nama cabang wajib diisi.' : '';
                            break;
                        case 'alamat_cabang':
                            form.errors.alamat_cabang = !val ? 'Alamat cabang wajib diisi.' : '';
                            break;
                        case 'telepon_cabang':
                            form.errors.telepon_cabang = !val ? 'Nomor telepon cabang wajib diisi.' : '';
                            break;
                        case 'lokasi_cabang':
                            form.errors.lokasi_cabang = !val ? 'Titik lokasi koordinat cabang wajib diisi.' : '';
                            break;
                        case 'radius_cabang':
                            form.errors.radius_cabang = (!val || Number(val) < 1) ? 'Radius cabang wajib diisi (minimal 1 m).' : '';
                            break;
                        case 'kode_regional':
                            form.errors.kode_regional = !val ? 'Silahkan pilih regional cabang.' : '';
                            break;
                        case 'kode_pt':
                            if (!val) form.errors.kode_pt = 'Kode PT wajib diisi.';
                            else if (val.length !== 3) form.errors.kode_pt = 'Kode PT harus 3 karakter.';
                            else form.errors.kode_pt = '';
                            break;
                        case 'nama_pt':
                            form.errors.nama_pt = !val ? 'Nama PT wajib diisi.' : '';
                            break;
                        case 'urutan':
                            form.errors.urutan = (!val || Number(val) < 1) ? 'Urutan wajib diisi (minimal 1).' : '';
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
