<x-app-layout>
    <x-slot:title>Roles & Hak Akses</x-slot:title>

    <div x-data="roleManagement()" class="space-y-6">
        
        <!-- ================= 1. PAGE HEADER (TITLE & TAMBAH DATA SEJAJAR) ================= -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-1">
            <!-- Left: Breadcrumb, Page Title & Subtitle -->
            <div class="space-y-2">
                <!-- Breadcrumb (Original Pill Style) -->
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
                    <span class="text-slate-500">Pengaturan</span>
                    <span class="text-slate-300">›</span>
                    <span class="text-blue-600 font-bold">Roles & Hak Akses</span>
                </nav>

                <!-- Page Title -->
                <div>
                    <h1 class="text-2xl sm:text-[25px] font-black text-slate-900 tracking-tight">Roles & Hak Akses</h1>
                    <p class="text-xs text-slate-500 mt-0.5">Kelola tingkat peran pengguna dan konfigurasi matriks izin akses aplikasi.</p>
                </div>
            </div>

            <!-- Right: Tombol Tambah Role Baru (Sejajar Judul Halaman) -->
            <div class="self-start sm:self-center shrink-0">
                <button type="button" 
                        @click="openCreateModal()"
                        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-xs sm:text-sm font-bold rounded-xl shadow-md shadow-blue-500/20 transition-all cursor-pointer">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M12 5l0 14" />
                        <path d="M5 12l14 0" />
                    </svg>
                    <span>Tambah Role Baru</span>
                </button>
            </div>
        </div>

        <!-- ================= 2. FILTER ROW ================= -->
        <form method="GET" action="{{ route('roles.index') }}" class="flex flex-col sm:flex-row sm:items-center gap-3 w-full">
            
            <!-- 1. Search Fieldset Input -->
            <fieldset class="flex-1 min-w-[240px] border border-slate-200 focus-within:border-blue-600 rounded-xl px-3.5 pb-2 pt-0.5 transition-all bg-white shadow-2xs">
                <legend class="text-xs font-semibold text-slate-500 group-focus-within:text-blue-600 px-1.5 transition-colors">Cari Nama Role</legend>
                <div class="flex items-center gap-2.5 mt-0.5">
                    <svg class="w-4 h-4 text-slate-400 group-focus-within:text-blue-500 shrink-0 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" />
                        <path d="M21 21l-6 -6" />
                    </svg>
                    <input type="text" 
                           name="search" 
                           value="{{ request('search') }}"
                           placeholder="Ketik nama role..." 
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
                    <a href="{{ route('roles.index') }}" 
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
                            <th colspan="6" class="px-5 sm:px-6 py-4 border-0">
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-5 h-5 text-white/90 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3" />
                                        <path d="M12 11m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                        <path d="M12 12l0 2.5" />
                                    </svg>
                                    <span class="font-bold text-sm text-white tracking-wide">Daftar Role Pengguna</span>
                                    <span class="ml-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-white/20 text-white backdrop-blur-xs">
                                        {{ $roles->total() }} Role
                                    </span>
                                </div>
                            </th>
                        </tr>
                        <!-- Row 2: Column Headers -->
                        <tr class="bg-blue-600 text-white/95 text-xs font-semibold">
                            <th class="pb-3.5 pt-1 px-4 sm:px-6 w-16 border-0">No.</th>
                            <th class="pb-3.5 pt-1 px-4 sm:px-6 border-0">Nama Role</th>
                            <th class="pb-3.5 pt-1 px-4 sm:px-6 border-0">Guard</th>
                            <th class="pb-3.5 pt-1 px-4 sm:px-6 border-0">Jumlah Hak Akses</th>
                            <th class="pb-3.5 pt-1 px-4 sm:px-6 border-0">Pengguna Terkait</th>
                            <th class="pb-3.5 pt-1 px-4 sm:px-6 text-right w-36 border-0">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($roles as $index => $role)
                            <tr class="hover:bg-slate-50/70 transition-colors group">
                                <td class="py-4 px-4 sm:px-6 text-xs text-blue-600 font-bold">
                                    {{ $loop->iteration + $roles->firstItem() - 1 }}
                                </td>
                                <td class="py-4 px-4 sm:px-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs shrink-0 border border-blue-100">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3" />
                                            </svg>
                                        </div>
                                        <div>
                                            <div class="font-bold text-slate-900 text-sm group-hover:text-blue-600 transition-colors capitalize">{{ $role->name }}</div>
                                            <div class="text-[11px] text-slate-400 font-medium">ID: #ROL-{{ str_pad($role->id, 4, '0', STR_PAD_LEFT) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4 sm:px-6">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                        {{ $role->guard_name }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 sm:px-6">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                                        {{ $role->permissions_count }} Hak Akses
                                    </span>
                                </td>
                                <td class="py-4 px-4 sm:px-6">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-slate-50 text-slate-700 border border-slate-200">
                                        <svg class="w-3.5 h-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                            <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                        </svg>
                                        {{ $role->users_count }} Pengguna
                                    </span>
                                </td>
                                <td class="py-4 px-4 sm:px-6 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <!-- Set Permissions Action Button -->
                                        <a href="{{ route('roles.create-permission', $role) }}" 
                                           title="Set Permissions"
                                           class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors cursor-pointer">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3" />
                                                <path d="M12 11m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                                <path d="M12 12l0 2.5" />
                                            </svg>
                                        </a>

                                        <!-- Edit Action Button (Triggers Edit Modal) -->
                                        <button type="button"
                                                @click="openEditModal({{ json_encode([
                                                    'id' => $role->id,
                                                    'name' => $role->name,
                                                ]) }})"
                                                title="Edit Role"
                                                class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors cursor-pointer">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M4 20h4l10.5 -10.5a2.828 2.828 0 1 0 -4 -4l-10.5 10.5v4" />
                                                <path d="M13.5 6.5l4 4" />
                                            </svg>
                                        </button>
                                        
                                        <!-- Delete Action Button -->
                                        <form method="POST" action="{{ route('roles.destroy', $role) }}" 
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus role ini? Semua asosiasi hak akses role akan dihapus.');" 
                                              class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    title="Hapus Role"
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
                                <td colspan="6" class="py-12 text-center text-slate-400">
                                    <div class="flex flex-col items-center justify-center">
                                        <svg class="w-12 h-12 text-slate-300 mb-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3" />
                                            <path d="M9 12l6 0" />
                                        </svg>
                                        <p class="font-bold text-slate-700 text-sm">Tidak ada data role ditemukan</p>
                                        <p class="text-xs text-slate-400 mt-1">Coba sesuaikan kata kunci pencarian Anda.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($roles->hasPages())
                <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $roles->links() }}
                </div>
            @endif
        </div>

        <!-- ================= 4. MODAL INCLUDES ================= -->
        <!-- Modal Tambah Role Baru -->
        @include('settings.roles.create')

        <!-- Modal Edit Data Role -->
        @include('settings.roles.edit')

    </div>

    <!-- ================= 5. ALPINE.JS REALTIME VALIDATION & STATE LOGIC ================= -->
    <script>
        function roleManagement() {
            return {
                isCreateModalOpen: {{ ($errors->any() && old('_modal') === 'create') ? 'true' : 'false' }},
                isEditModalOpen: {{ ($errors->any() && old('_modal') === 'edit') ? 'true' : 'false' }},

                // Form State: Create
                createForm: {
                    name: @json(old('_modal') === 'create' ? old('name', '') : ''),
                    touched: {
                        name: {{ old('_modal') === 'create' && $errors->has('name') ? 'true' : 'false' }},
                    },
                    errors: {
                        name: @json(old('_modal') === 'create' ? ($errors->first('name') ?? '') : ''),
                    }
                },

                // Form State: Edit
                editForm: {
                    id: @json(old('_modal') === 'edit' ? old('id', '') : ''),
                    name: @json(old('_modal') === 'edit' ? old('name', '') : ''),
                    touched: {
                        name: {{ old('_modal') === 'edit' && $errors->has('name') ? 'true' : 'false' }},
                    },
                    errors: {
                        name: @json(old('_modal') === 'edit' ? ($errors->first('name') ?? '') : ''),
                    }
                },

                // Open & Close: Create Modal
                openCreateModal() {
                    this.createForm.name = '';
                    this.createForm.touched = { name: false };
                    this.createForm.errors = { name: '' };
                    this.isCreateModalOpen = true;
                },

                closeCreateModal() {
                    this.isCreateModalOpen = false;
                },

                // Open & Close: Edit Modal
                openEditModal(role) {
                    this.editForm.id = role.id;
                    this.editForm.name = role.name;
                    this.editForm.touched = { name: false };
                    this.editForm.errors = { name: '' };
                    this.isEditModalOpen = true;
                },

                closeEditModal() {
                    this.isEditModalOpen = false;
                },

                // Real-time Validation: Create
                validateCreate(field) {
                    this.createForm.touched[field] = true;

                    if (field === 'name') {
                        if (!this.createForm.name || !this.createForm.name.trim()) {
                            this.createForm.errors.name = 'Nama role wajib diisi.';
                        } else if (this.createForm.name.trim().length < 2) {
                            this.createForm.errors.name = 'Nama role minimal 2 karakter.';
                        } else {
                            this.createForm.errors.name = '';
                        }
                    }
                },

                handleCreateSubmit(event) {
                    this.createForm.touched.name = true;
                    this.validateCreate('name');

                    if (this.createForm.errors.name) {
                        event.preventDefault();
                        this.$nextTick(() => {
                            document.getElementById('create_role_name')?.focus();
                        });
                    }
                },

                // Real-time Validation: Edit
                validateEdit(field) {
                    this.editForm.touched[field] = true;

                    if (field === 'name') {
                        if (!this.editForm.name || !this.editForm.name.trim()) {
                            this.editForm.errors.name = 'Nama role wajib diisi.';
                        } else if (this.editForm.name.trim().length < 2) {
                            this.editForm.errors.name = 'Nama role minimal 2 karakter.';
                        } else {
                            this.editForm.errors.name = '';
                        }
                    }
                },

                handleEditSubmit(event) {
                    this.editForm.touched.name = true;
                    this.validateEdit('name');

                    if (this.editForm.errors.name) {
                        event.preventDefault();
                        this.$nextTick(() => {
                            document.getElementById('edit_role_name')?.focus();
                        });
                    }
                }
            };
        }
    </script>
</x-app-layout>
