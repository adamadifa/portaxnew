<x-app-layout>
    <x-slot:title>Data Cabang</x-slot:title>

    <div x-data="cabangManagement()" class="space-y-6">
        
        <!-- ================= 1. PAGE HEADER (BREADCRUMB DI ATAS KANAN, JUDUL & TAMBAH DATA SEJAJAR DI BAWAHNYA) ================= -->
        <div class="space-y-2.5 pb-1">
            <!-- Row Atas: Breadcrumb Rata Kanan -->
            <div class="flex justify-end">
                <nav class="inline-flex items-center gap-2 px-3.5 py-1.5 bg-white border border-slate-200/90 rounded-xl text-xs font-semibold text-slate-600 shadow-2xs">
                    <a href="{{ route('dashboard') }}" class="hover:text-blue-600 transition-colors flex items-center gap-1.5 text-slate-500">
                        <svg class="w-4 h-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M5 12l-2 0l9 -9l9 9l-2 0" />
                            <path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7" />
                            <path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6" />
                        </svg>
                        <span>Home</span>
                    </a>
                    <span class="text-slate-300">›</span>
                    <span class="text-slate-500">Data Master</span>
                    <span class="text-slate-300">›</span>
                    <span class="text-blue-600 font-bold">Cabang</span>
                </nav>
            </div>

            <!-- Row Bawah: Judul & Tombol Tambah Data Sejajar -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <!-- Left: Judul & Subtitle -->
                <div>
                    <h1 class="text-2xl sm:text-[25px] font-black text-slate-900 tracking-tight">Data Cabang Operasional</h1>
                    <p class="text-xs text-slate-500 mt-0.5">Kelola data kantor cabang, legalitas PT, titik koordinat, dan wilayah regional.</p>
                </div>

                <!-- Right: Tombol Tambah Cabang -->
                <div class="self-start sm:self-center shrink-0">
                    <button type="button" 
                            @click="openCreateModal()"
                            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-xs sm:text-sm font-bold rounded-xl shadow-md shadow-blue-500/20 transition-all cursor-pointer whitespace-nowrap">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M12 5l0 14" />
                            <path d="M5 12l14 0" />
                        </svg>
                        <span>Tambah Cabang</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- ================= 2. FILTER ROW ================= -->
        <form method="GET" action="{{ route('cabang.index') }}" class="flex flex-col sm:flex-row sm:items-center gap-3 w-full">
            
            <!-- 1. Search Fieldset Input -->
            <fieldset class="flex-1 min-w-[240px] border border-slate-200 focus-within:border-blue-600 rounded-xl px-3.5 pb-2 pt-0.5 transition-all bg-white shadow-2xs">
                <legend class="text-xs font-semibold text-slate-500 group-focus-within:text-blue-600 px-1.5 transition-colors">Cari Kode / Nama Cabang / PT</legend>
                <div class="flex items-center gap-2.5 mt-0.5">
                    <svg class="w-4 h-4 text-slate-400 group-focus-within:text-blue-500 shrink-0 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" />
                        <path d="M21 21l-6 -6" />
                    </svg>
                    <input type="text" 
                           name="search" 
                           value="{{ request('search') }}"
                           placeholder="Ketik kata kunci pencarian..." 
                           class="w-full text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 bg-transparent border-0 p-0 focus:outline-none focus:ring-0 font-medium leading-relaxed">
                </div>
            </fieldset>

            <!-- Tombol Submit Cari & Reset -->
            <div class="flex items-center gap-2">
                <button type="submit" 
                        title="Terapkan Filter"
                        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-slate-800 hover:bg-slate-900 active:bg-slate-950 text-white text-xs sm:text-sm font-bold rounded-xl shadow-xs transition-all cursor-pointer h-[46px] shrink-0">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" />
                        <path d="M21 21l-6 -6" />
                    </svg>
                    <span>Cari</span>
                </button>

                @if(request('search'))
                    <a href="{{ route('cabang.index') }}" 
                       title="Reset Pencarian"
                       class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 hover:text-slate-800 text-xs sm:text-sm font-bold rounded-xl transition-all cursor-pointer h-[46px] shrink-0">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -4v4h4" />
                            <path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 4v-4h-4" />
                        </svg>
                        <span class="hidden sm:inline">Reset</span>
                    </a>
                @endif
            </div>

        </form>

        <!-- ================= 3. TABLE DATA WITH UNIFIED BLUE HEADER ================= -->
        <div class="bg-white border border-slate-200/80 rounded-2xl shadow-xs overflow-hidden">
            
            <!-- Table Container -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <!-- Unified Blue Table Header -->
                    <thead>
                        <!-- Row 1: Title Banner Section -->
                        <tr class="bg-blue-600 text-white">
                            <th colspan="7" class="px-5 sm:px-6 py-4 border-0">
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-5 h-5 text-white/90 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M3 21l18 0" />
                                        <path d="M5 21v-14l8 -4v18" />
                                        <path d="M19 21v-10l-6 -4" />
                                        <path d="M9 9l0 .01" />
                                        <path d="M9 12l0 .01" />
                                        <path d="M9 15l0 .01" />
                                        <path d="M9 18l0 .01" />
                                    </svg>
                                    <span class="font-bold text-sm text-white tracking-wide">Daftar Cabang Perusahaan</span>
                                    <span class="ml-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-white/20 text-white backdrop-blur-xs">
                                        {{ $cabang->total() }} Cabang
                                    </span>
                                </div>
                            </th>
                        </tr>
                        <!-- Row 2: Column Headers -->
                        <tr class="bg-blue-600 text-white/95 text-xs font-semibold">
                            <th class="pb-3.5 pt-1 px-4 sm:px-6 w-14 border-0">No.</th>
                            <th class="pb-3.5 pt-1 px-4 sm:px-6 w-24 border-0">Kode</th>
                            <th class="pb-3.5 pt-1 px-4 sm:px-6 border-0">Nama Cabang & Regional</th>
                            <th class="pb-3.5 pt-1 px-4 sm:px-6 border-0">Badan Usaha / PT</th>
                            <th class="pb-3.5 pt-1 px-4 sm:px-6 border-0">Domain & Kontak</th>
                            <th class="pb-3.5 pt-1 px-4 sm:px-6 border-0">Koordinat & Radius</th>
                            <th class="pb-3.5 pt-1 px-4 sm:px-6 text-right w-28 border-0">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($cabang as $d)
                            <tr class="hover:bg-slate-50/70 transition-colors group">
                                <td class="py-4 px-4 sm:px-6 text-xs text-blue-600 font-bold">
                                    {{ $loop->iteration + $cabang->firstItem() - 1 }}
                                </td>
                                <td class="py-4 px-4 sm:px-6">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-black font-mono bg-blue-50 text-blue-700 border border-blue-100">
                                        {{ $d->kode_cabang }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 sm:px-6">
                                    <div class="flex flex-col">
                                        <span class="font-bold text-slate-900 text-sm group-hover:text-blue-600 transition-colors">
                                            {{ strtoupper($d->nama_cabang) }}
                                        </span>
                                        <div class="flex items-center gap-1.5 mt-0.5">
                                            <span class="text-[11px] font-semibold text-slate-500">
                                                {{ $d->regional->nama_regional ?? $d->kode_regional }}
                                            </span>
                                            <span class="text-slate-300">•</span>
                                            <span class="text-[11px] text-slate-400">Urutan: #{{ $d->urutan }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4 sm:px-6">
                                    <div class="flex flex-col">
                                        <span class="font-semibold text-slate-800 text-xs">
                                            {{ $d->nama_pt ?: '-' }}
                                        </span>
                                        @if($d->kode_pt)
                                            <span class="text-[11px] text-slate-400 font-medium">
                                                Kode PT: {{ $d->kode_pt }}
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-4 px-4 sm:px-6">
                                    <div class="flex flex-col gap-0.5">
                                        <span class="text-xs text-slate-700 font-medium">
                                            {{ $d->domain ?: '-' }}
                                        </span>
                                        <span class="text-[11px] text-slate-400">
                                            Telp: {{ $d->telepon_cabang ?: '-' }}
                                        </span>
                                    </div>
                                </td>
                                <td class="py-4 px-4 sm:px-6">
                                    <div class="flex flex-col gap-0.5">
                                        <span class="text-xs font-mono text-slate-600 truncate max-w-[170px]" title="{{ $d->lokasi_cabang }}">
                                            {{ $d->lokasi_cabang ?: '-' }}
                                        </span>
                                        <span class="text-[11px] text-slate-400">
                                            Radius: {{ $d->radius_cabang }} meter
                                        </span>
                                    </div>
                                </td>
                                <td class="py-4 px-4 sm:px-6 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <!-- Edit Action Button (Triggers Edit Modal) -->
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
                                                class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors cursor-pointer">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M4 20h4l10.5 -10.5a2.828 2.828 0 1 0 -4 -4l-10.5 10.5v4" />
                                                <path d="M13.5 6.5l4 4" />
                                            </svg>
                                        </button>
                                        
                                        <!-- Delete Action Button -->
                                        <form method="POST" action="{{ route('cabang.destroy', $d->kode_cabang) }}" 
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus cabang {{ $d->nama_cabang }} ({{ $d->kode_cabang }})?');" 
                                              class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    title="Hapus Cabang"
                                                    class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors cursor-pointer">
                                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <path d="M4 7l16 0" />
                                                    <path d="M10 11l0 6" />
                                                    <path d="M14 11l0 6" />
                                                    <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                                    <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 text-center text-slate-400">
                                    <div class="flex flex-col items-center justify-center">
                                        <svg class="w-12 h-12 text-slate-300 mb-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M3 21l18 0" />
                                            <path d="M5 21v-14l8 -4v18" />
                                            <path d="M19 21v-10l-6 -4" />
                                        </svg>
                                        <p class="font-bold text-slate-700 text-sm">Tidak ada data cabang ditemukan</p>
                                        <p class="text-xs text-slate-400 mt-1">Coba sesuaikan kata kunci pencarian atau filter regional Anda.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($cabang->hasPages())
                <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $cabang->links() }}
                </div>
            @endif
        </div>

        <!-- ================= 4. MODAL INCLUDES ================= -->
        <!-- Modal Tambah Cabang Baru -->
        @include('datamaster.cabang.create')

        <!-- Modal Edit Data Cabang -->
        @include('datamaster.cabang.edit')

    </div>

    <!-- ================= 5. ALPINE.JS REALTIME VALIDATION & STATE LOGIC ================= -->
    <script>
        function cabangManagement() {
            return {
                isCreateModalOpen: {{ ($errors->any() && old('_modal') === 'create') ? 'true' : 'false' }},
                isEditModalOpen: {{ ($errors->any() && old('_modal') === 'edit') ? 'true' : 'false' }},

                // Form State: Create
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

                // Form State: Edit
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

                // Open & Close: Create Modal
                openCreateModal() {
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
                        document.getElementById('create_kode_cabang')?.focus();
                    });
                },

                closeCreateModal() {
                    this.isCreateModalOpen = false;
                },

                // Open & Close: Edit Modal
                openEditModal(item) {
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
                        document.getElementById('edit_nama_cabang')?.focus();
                    });
                },

                closeEditModal() {
                    this.isEditModalOpen = false;
                },

                // Real-time Validation: Create
                validateCreate(field) {
                    this.createForm.touched[field] = true;

                    if (field === 'kode_cabang') {
                        if (!this.createForm.kode_cabang || !this.createForm.kode_cabang.trim()) {
                            this.createForm.errors.kode_cabang = 'Kode cabang wajib diisi.';
                        } else if (this.createForm.kode_cabang.trim().length !== 3) {
                            this.createForm.errors.kode_cabang = 'Kode cabang harus tepat 3 karakter.';
                        } else {
                            this.createForm.errors.kode_cabang = '';
                        }
                    }

                    if (field === 'nama_cabang') {
                        this.createForm.errors.nama_cabang = (!this.createForm.nama_cabang || !this.createForm.nama_cabang.trim()) 
                            ? 'Nama cabang wajib diisi.' : '';
                    }

                    if (field === 'alamat_cabang') {
                        this.createForm.errors.alamat_cabang = (!this.createForm.alamat_cabang || !this.createForm.alamat_cabang.trim()) 
                            ? 'Alamat cabang wajib diisi.' : '';
                    }

                    if (field === 'telepon_cabang') {
                        this.createForm.errors.telepon_cabang = (!this.createForm.telepon_cabang || !this.createForm.telepon_cabang.trim()) 
                            ? 'Nomor telepon cabang wajib diisi.' : '';
                    }

                    if (field === 'lokasi_cabang') {
                        this.createForm.errors.lokasi_cabang = (!this.createForm.lokasi_cabang || !this.createForm.lokasi_cabang.trim()) 
                            ? 'Titik lokasi koordinat cabang wajib diisi.' : '';
                    }

                    if (field === 'radius_cabang') {
                        this.createForm.errors.radius_cabang = (!this.createForm.radius_cabang) 
                            ? 'Radius cabang wajib diisi.' : '';
                    }

                    if (field === 'kode_regional') {
                        this.createForm.errors.kode_regional = (!this.createForm.kode_regional) 
                            ? 'Silahkan pilih regional cabang.' : '';
                    }

                    if (field === 'kode_pt') {
                        if (!this.createForm.kode_pt || !this.createForm.kode_pt.trim()) {
                            this.createForm.errors.kode_pt = 'Kode PT wajib diisi.';
                        } else if (this.createForm.kode_pt.trim().length !== 3) {
                            this.createForm.errors.kode_pt = 'Kode PT harus 3 karakter.';
                        } else {
                            this.createForm.errors.kode_pt = '';
                        }
                    }

                    if (field === 'nama_pt') {
                        this.createForm.errors.nama_pt = (!this.createForm.nama_pt || !this.createForm.nama_pt.trim()) 
                            ? 'Nama PT wajib diisi.' : '';
                    }

                    if (field === 'urutan') {
                        this.createForm.errors.urutan = (!this.createForm.urutan) 
                            ? 'Urutan wajib diisi.' : '';
                    }
                },

                handleCreateSubmit(event) {
                    ['kode_cabang', 'nama_cabang', 'alamat_cabang', 'telepon_cabang', 'lokasi_cabang', 'radius_cabang', 'kode_regional', 'kode_pt', 'nama_pt', 'urutan'].forEach(f => {
                        this.validateCreate(f);
                    });

                    const hasErrors = Object.values(this.createForm.errors).some(err => !!err);
                    if (hasErrors) {
                        event.preventDefault();
                    }
                },

                // Real-time Validation: Edit
                validateEdit(field) {
                    this.editForm.touched[field] = true;

                    if (field === 'nama_cabang') {
                        this.editForm.errors.nama_cabang = (!this.editForm.nama_cabang || !this.editForm.nama_cabang.trim()) 
                            ? 'Nama cabang wajib diisi.' : '';
                    }

                    if (field === 'alamat_cabang') {
                        this.editForm.errors.alamat_cabang = (!this.editForm.alamat_cabang || !this.editForm.alamat_cabang.trim()) 
                            ? 'Alamat cabang wajib diisi.' : '';
                    }

                    if (field === 'telepon_cabang') {
                        this.editForm.errors.telepon_cabang = (!this.editForm.telepon_cabang || !this.editForm.telepon_cabang.trim()) 
                            ? 'Nomor telepon cabang wajib diisi.' : '';
                    }

                    if (field === 'lokasi_cabang') {
                        this.editForm.errors.lokasi_cabang = (!this.editForm.lokasi_cabang || !this.editForm.lokasi_cabang.trim()) 
                            ? 'Titik lokasi koordinat cabang wajib diisi.' : '';
                    }

                    if (field === 'radius_cabang') {
                        this.editForm.errors.radius_cabang = (!this.editForm.radius_cabang) 
                            ? 'Radius cabang wajib diisi.' : '';
                    }

                    if (field === 'kode_regional') {
                        this.editForm.errors.kode_regional = (!this.editForm.kode_regional) 
                            ? 'Silahkan pilih regional cabang.' : '';
                    }

                    if (field === 'kode_pt') {
                        if (!this.editForm.kode_pt || !this.editForm.kode_pt.trim()) {
                            this.editForm.errors.kode_pt = 'Kode PT wajib diisi.';
                        } else if (this.editForm.kode_pt.trim().length !== 3) {
                            this.editForm.errors.kode_pt = 'Kode PT harus 3 karakter.';
                        } else {
                            this.editForm.errors.kode_pt = '';
                        }
                    }

                    if (field === 'nama_pt') {
                        this.editForm.errors.nama_pt = (!this.editForm.nama_pt || !this.editForm.nama_pt.trim()) 
                            ? 'Nama PT wajib diisi.' : '';
                    }

                    if (field === 'urutan') {
                        this.editForm.errors.urutan = (!this.editForm.urutan) 
                            ? 'Urutan wajib diisi.' : '';
                    }
                },

                handleEditSubmit(event) {
                    ['nama_cabang', 'alamat_cabang', 'telepon_cabang', 'lokasi_cabang', 'radius_cabang', 'kode_regional', 'kode_pt', 'nama_pt', 'urutan'].forEach(f => {
                        this.validateEdit(f);
                    });

                    const hasErrors = Object.values(this.editForm.errors).some(err => !!err);
                    if (hasErrors) {
                        event.preventDefault();
                    }
                }
            };
        }
    </script>
</x-app-layout>
