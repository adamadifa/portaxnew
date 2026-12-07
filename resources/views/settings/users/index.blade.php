<x-app-layout>
    <x-slot:title>Data Users</x-slot:title>

    <div x-data="userManagement()" class="space-y-6">
        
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
                    <span class="text-slate-500">Pengaturan</span>
                    <span class="text-slate-300">›</span>
                    <span class="text-blue-600 font-bold">Data Users</span>
                </nav>
            </div>

            <!-- Row Bawah: Judul & Tombol Tambah Data Sejajar -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <!-- Left: Page Title & Subtitle -->
                <div>
                    <h1 class="text-2xl sm:text-[25px] font-black text-slate-900 tracking-tight">Data Users (Pengguna Sistem)</h1>
                    <p class="text-xs text-slate-500 mt-0.5">Kelola data pengguna, hak akses akun, status otorisasi, dan peranan dalam aplikasi.</p>
                </div>

                <!-- Right: Tombol Tambah User Baru -->
                <div class="self-start sm:self-center shrink-0">
                    <button type="button" 
                            @click="openCreateModal()"
                            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-xs sm:text-sm font-bold rounded-xl shadow-md shadow-blue-500/20 transition-all cursor-pointer whitespace-nowrap">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M12 5l0 14" />
                            <path d="M5 12l14 0" />
                        </svg>
                        <span>Tambah User Baru</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- ================= 2. FILTER ROW ================= -->
        <form method="GET" action="{{ route('users.index') }}" class="flex flex-col sm:flex-row sm:items-center gap-3 w-full">
            
            <!-- 1. Search Fieldset Input -->
            <fieldset class="flex-1 min-w-[240px] border border-slate-200 focus-within:border-blue-600 rounded-xl px-3.5 pb-2 pt-0.5 transition-all bg-white shadow-2xs">
                <legend class="text-xs font-semibold text-slate-500 group-focus-within:text-blue-600 px-1.5 transition-colors">Cari Nama / Email</legend>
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

            <!-- 2. Role Fieldset Select -->
            <fieldset class="w-full sm:w-48 border border-slate-200 focus-within:border-blue-600 rounded-xl px-3.5 pb-2 pt-0.5 transition-all bg-white shadow-2xs relative">
                <legend class="text-xs font-semibold text-slate-500 group-focus-within:text-blue-600 px-1.5 transition-colors">Role / Hak Akses</legend>
                <div class="relative mt-0.5 flex items-center">
                    <select name="role" onchange="this.form.submit()" class="w-full text-xs sm:text-sm font-semibold text-slate-700 bg-transparent bg-none border-0 p-0 pr-6 focus:outline-none focus:ring-0 appearance-none cursor-pointer [background-image:none]">
                        <option value="">Semua Role</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->name }}" {{ request('role') === $role->name ? 'selected' : '' }}>
                                {{ ucwords(str_replace('-', ' ', $role->name)) }}
                            </option>
                        @endforeach
                    </select>
                    <span class="absolute inset-y-0 right-0 flex items-center pointer-events-none text-slate-400 group-focus-within:text-blue-500 transition-colors">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M6 9l6 6l6 -6" />
                        </svg>
                    </span>
                </div>
            </fieldset>

            <!-- 3. Status Fieldset Select -->
            <fieldset class="w-full sm:w-44 border border-slate-200 focus-within:border-blue-600 rounded-xl px-3.5 pb-2 pt-0.5 transition-all bg-white shadow-2xs relative">
                <legend class="text-xs font-semibold text-slate-500 group-focus-within:text-blue-600 px-1.5 transition-colors">Status Akun</legend>
                <div class="relative mt-0.5 flex items-center">
                    <select name="status" onchange="this.form.submit()" class="w-full text-xs sm:text-sm font-semibold text-slate-700 bg-transparent bg-none border-0 p-0 pr-6 focus:outline-none focus:ring-0 appearance-none cursor-pointer [background-image:none]">
                        <option value="">Semua Status</option>
                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Non-Aktif</option>
                    </select>
                    <span class="absolute inset-y-0 right-0 flex items-center pointer-events-none text-slate-400 group-focus-within:text-blue-500 transition-colors">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M6 9l6 6l6 -6" />
                        </svg>
                    </span>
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

                @if(request('search') || request('role') || request('status'))
                    <a href="{{ route('users.index') }}" 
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
                                        <path d="M9 5h10a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2z" />
                                        <path d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                                        <path d="M9 12h6" />
                                        <path d="M9 16h6" />
                                    </svg>
                                    <span class="font-bold text-sm text-white tracking-wide">Daftar Pengguna (Users)</span>
                                    <span class="ml-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-white/20 text-white backdrop-blur-xs">
                                        {{ $users->total() }} Pengguna
                                    </span>
                                </div>
                            </th>
                        </tr>
                        <!-- Row 2: Column Headers (Menyatu tanpa garis batas, Title Case) -->
                        <tr class="bg-blue-600 text-white/95 text-xs font-semibold">
                            <th class="pb-3.5 pt-1 px-4 sm:px-6 w-16 border-0">No.</th>
                            <th class="pb-3.5 pt-1 px-4 sm:px-6 border-0">Nama Pengguna</th>
                            <th class="pb-3.5 pt-1 px-4 sm:px-6 border-0">Alamat Email</th>
                            <th class="pb-3.5 pt-1 px-4 sm:px-6 border-0">Role / Hak Akses</th>
                            <th class="pb-3.5 pt-1 px-4 sm:px-6 border-0">Tanggal Bergabung</th>
                            <th class="pb-3.5 pt-1 px-4 sm:px-6 text-center border-0">Status</th>
                            <th class="pb-3.5 pt-1 px-4 sm:px-6 text-right w-28 border-0">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($users as $index => $user)
                            <tr class="hover:bg-slate-50/70 transition-colors group">
                                <td class="py-4 px-4 sm:px-6 text-xs text-blue-600 font-bold">
                                    {{ $loop->iteration + $users->firstItem() - 1 }}
                                </td>
                                <td class="py-4 px-4 sm:px-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs shrink-0 border border-blue-100">
                                            {{ strtoupper(substr($user->name, 0, 2)) }}
                                        </div>
                                        <div>
                                            <div class="font-bold text-slate-900 text-sm group-hover:text-blue-600 transition-colors">{{ $user->name }}</div>
                                            <div class="text-[11px] text-slate-400 font-medium">ID: #USR-{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4 sm:px-6 text-slate-600 font-medium text-xs sm:text-sm">
                                    {{ $user->email }}
                                </td>
                                <td class="py-4 px-4 sm:px-6">
                                    @php
                                        $userRole = $user->roles->first();
                                    @endphp
                                    @if($userRole)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-100 capitalize">
                                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                                            {{ str_replace('-', ' ', $userRole->name) }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-500">
                                            Belum Ada Role
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 sm:px-6 text-xs text-slate-500 font-medium">
                                    {{ $user->created_at ? $user->created_at->translatedFormat('d/m/Y') : '-' }}
                                    <div class="text-[10px] text-slate-400">{{ $user->created_at ? $user->created_at->diffForHumans() : '' }}</div>
                                </td>
                                <td class="py-4 px-4 sm:px-6 text-center">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Aktif
                                    </span>
                                </td>
                                <td class="py-4 px-4 sm:px-6 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <!-- Edit Action Button (Triggers Edit Modal) -->
                                        <button type="button"
                                                @click="openEditModal({{ json_encode([
                                                    'id' => $user->id,
                                                    'name' => $user->name,
                                                    'email' => $user->email,
                                                    'role' => $user->roles->first()?->name ?? '',
                                                    'status' => true
                                                ]) }})"
                                                title="Edit User"
                                                class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors cursor-pointer">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M4 20h4l10.5 -10.5a2.828 2.828 0 1 0 -4 -4l-10.5 10.5v4" />
                                                <path d="M13.5 6.5l4 4" />
                                            </svg>
                                        </button>
                                        
                                        <!-- Delete Action Button -->
                                        @if(auth()->id() !== $user->id)
                                             <form method="POST" action="{{ route('users.destroy', $user) }}" 
                                                   onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?');" 
                                                   class="inline">
                                                 @csrf
                                                 @method('DELETE')
                                                 <button type="submit" 
                                                         title="Hapus User"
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
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 text-center text-slate-400">
                                    <div class="flex flex-col items-center justify-center">
                                        <svg class="w-12 h-12 text-slate-300 mb-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                            <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                            <path d="M17 9l4 4m0 -4l-4 4" />
                                        </svg>
                                        <p class="font-bold text-slate-700 text-sm">Tidak ada data pengguna ditemukan</p>
                                        <p class="text-xs text-slate-400 mt-1">Coba sesuaikan kata kunci pencarian atau filter Anda.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($users->hasPages())
                <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $users->links() }}
                </div>
            @endif
        </div>

        <!-- ================= 4. MODAL INCLUDES ================= -->
        <!-- Modal Tambah User Baru -->
        @include('settings.users.create')

        <!-- Modal Edit Data User -->
        @include('settings.users.edit')

    </div>

    <!-- ================= 5. ALPINE.JS REALTIME VALIDATION & STATE LOGIC ================= -->
    <script>
        function userManagement() {
            return {
                isCreateModalOpen: {{ ($errors->any() && old('_modal') === 'create') ? 'true' : 'false' }},
                isEditModalOpen: {{ ($errors->any() && old('_modal') === 'edit') ? 'true' : 'false' }},

                // Form State: Create
                createForm: {
                    name: @json(old('_modal') === 'create' ? old('name', '') : ''),
                    email: @json(old('_modal') === 'create' ? old('email', '') : ''),
                    password: '',
                    password_confirmation: '',
                    role: @json(old('_modal') === 'create' ? old('role', ($roles->first()?->name ?? '')) : ($roles->first()?->name ?? '')),
                    status: {{ old('_modal') === 'create' ? (old('status', '1') == '1' ? 'true' : 'false') : 'true' }},
                    showPassword: false,
                    showPasswordConfirmation: false,
                    touched: {
                        name: {{ old('_modal') === 'create' && $errors->has('name') ? 'true' : 'false' }},
                        email: {{ old('_modal') === 'create' && $errors->has('email') ? 'true' : 'false' }},
                        password: {{ old('_modal') === 'create' && $errors->has('password') ? 'true' : 'false' }},
                        password_confirmation: {{ old('_modal') === 'create' && $errors->has('password_confirmation') ? 'true' : 'false' }},
                    },
                    errors: {
                        name: @json(old('_modal') === 'create' ? ($errors->first('name') ?? '') : ''),
                        email: @json(old('_modal') === 'create' ? ($errors->first('email') ?? '') : ''),
                        password: @json(old('_modal') === 'create' ? ($errors->first('password') ?? '') : ''),
                        password_confirmation: @json(old('_modal') === 'create' ? ($errors->first('password_confirmation') ?? '') : ''),
                    }
                },

                // Form State: Edit
                editForm: {
                    id: @json(old('_modal') === 'edit' ? old('id', '') : ''),
                    name: @json(old('_modal') === 'edit' ? old('name', '') : ''),
                    email: @json(old('_modal') === 'edit' ? old('email', '') : ''),
                    password: '',
                    password_confirmation: '',
                    role: @json(old('_modal') === 'edit' ? old('role', 'admin') : 'admin'),
                    status: {{ old('_modal') === 'edit' ? (old('status', '1') == '1' ? 'true' : 'false') : 'true' }},
                    showPassword: false,
                    showPasswordConfirmation: false,
                    touched: {
                        name: {{ old('_modal') === 'edit' && $errors->has('name') ? 'true' : 'false' }},
                        email: {{ old('_modal') === 'edit' && $errors->has('email') ? 'true' : 'false' }},
                        password: {{ old('_modal') === 'edit' && $errors->has('password') ? 'true' : 'false' }},
                        password_confirmation: {{ old('_modal') === 'edit' && $errors->has('password_confirmation') ? 'true' : 'false' }},
                    },
                    errors: {
                        name: @json(old('_modal') === 'edit' ? ($errors->first('name') ?? '') : ''),
                        email: @json(old('_modal') === 'edit' ? ($errors->first('email') ?? '') : ''),
                        password: @json(old('_modal') === 'edit' ? ($errors->first('password') ?? '') : ''),
                        password_confirmation: @json(old('_modal') === 'edit' ? ($errors->first('password_confirmation') ?? '') : ''),
                    }
                },

                // Open & Close: Create Modal
                openCreateModal() {
                    this.createForm.name = '';
                    this.createForm.email = '';
                    this.createForm.password = '';
                    this.createForm.password_confirmation = '';
                    this.createForm.role = @json($roles->first()?->name ?? '');
                    this.createForm.status = true;
                    this.createForm.showPassword = false;
                    this.createForm.showPasswordConfirmation = false;
                    this.createForm.touched = { name: false, email: false, password: false, password_confirmation: false };
                    this.createForm.errors = { name: '', email: '', password: '', password_confirmation: '' };
                    this.isCreateModalOpen = true;
                },

                closeCreateModal() {
                    this.isCreateModalOpen = false;
                },

                // Open & Close: Edit Modal
                openEditModal(user) {
                    this.editForm.id = user.id;
                    this.editForm.name = user.name;
                    this.editForm.email = user.email;
                    this.editForm.password = '';
                    this.editForm.password_confirmation = '';
                    this.editForm.role = user.role || 'admin';
                    this.editForm.status = user.status ?? true;
                    this.editForm.showPassword = false;
                    this.editForm.showPasswordConfirmation = false;
                    this.editForm.touched = { name: false, email: false, password: false, password_confirmation: false };
                    this.editForm.errors = { name: '', email: '', password: '', password_confirmation: '' };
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
                            this.createForm.errors.name = 'Nama lengkap wajib diisi.';
                        } else if (this.createForm.name.trim().length < 3) {
                            this.createForm.errors.name = 'Nama minimal 3 karakter.';
                        } else {
                            this.createForm.errors.name = '';
                        }
                    }

                    if (field === 'email') {
                        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                        if (!this.createForm.email || !this.createForm.email.trim()) {
                            this.createForm.errors.email = 'Alamat email wajib diisi.';
                        } else if (!emailRegex.test(this.createForm.email.trim())) {
                            this.createForm.errors.email = 'Format email tidak valid (contoh: user@pacific.id).';
                        } else {
                            this.createForm.errors.email = '';
                        }
                    }

                    if (field === 'password') {
                        if (!this.createForm.password) {
                            this.createForm.errors.password = 'Password wajib diisi.';
                        } else if (this.createForm.password.length < 8) {
                            this.createForm.errors.password = 'Password minimal 8 karakter.';
                        } else {
                            this.createForm.errors.password = '';
                        }

                        if (this.createForm.touched.password_confirmation && this.createForm.password_confirmation) {
                            this.validateCreate('password_confirmation');
                        }
                    }

                    if (field === 'password_confirmation') {
                        if (!this.createForm.password_confirmation) {
                            this.createForm.errors.password_confirmation = 'Konfirmasi password wajib diisi.';
                        } else if (this.createForm.password_confirmation !== this.createForm.password) {
                            this.createForm.errors.password_confirmation = 'Konfirmasi password tidak cocok.';
                        } else {
                            this.createForm.errors.password_confirmation = '';
                        }
                    }
                },

                handleCreateSubmit(event) {
                    this.createForm.touched.name = true;
                    this.createForm.touched.email = true;
                    this.createForm.touched.password = true;
                    this.createForm.touched.password_confirmation = true;

                    this.validateCreate('name');
                    this.validateCreate('email');
                    this.validateCreate('password');
                    this.validateCreate('password_confirmation');

                    if (this.createForm.errors.name || this.createForm.errors.email || this.createForm.errors.password || this.createForm.errors.password_confirmation) {
                        event.preventDefault();
                        
                        this.$nextTick(() => {
                            if (this.createForm.errors.name) {
                                document.getElementById('create_name')?.focus();
                            } else if (this.createForm.errors.email) {
                                document.getElementById('create_email')?.focus();
                            } else if (this.createForm.errors.password) {
                                document.getElementById('create_password')?.focus();
                            } else if (this.createForm.errors.password_confirmation) {
                                document.getElementById('create_password_confirmation')?.focus();
                            }
                        });
                    }
                },

                // Real-time Validation: Edit
                validateEdit(field) {
                    this.editForm.touched[field] = true;

                    if (field === 'name') {
                        if (!this.editForm.name || !this.editForm.name.trim()) {
                            this.editForm.errors.name = 'Nama lengkap wajib diisi.';
                        } else if (this.editForm.name.trim().length < 3) {
                            this.editForm.errors.name = 'Nama minimal 3 karakter.';
                        } else {
                            this.editForm.errors.name = '';
                        }
                    }

                    if (field === 'email') {
                        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                        if (!this.editForm.email || !this.editForm.email.trim()) {
                            this.editForm.errors.email = 'Alamat email wajib diisi.';
                        } else if (!emailRegex.test(this.editForm.email.trim())) {
                            this.editForm.errors.email = 'Format email tidak valid (contoh: user@pacific.id).';
                        } else {
                            this.editForm.errors.email = '';
                        }
                    }

                    if (field === 'password') {
                        if (this.editForm.password && this.editForm.password.length < 8) {
                            this.editForm.errors.password = 'Password minimal 8 karakter.';
                        } else {
                            this.editForm.errors.password = '';
                        }

                        if (this.editForm.touched.password_confirmation && this.editForm.password_confirmation) {
                            this.validateEdit('password_confirmation');
                        }
                    }

                    if (field === 'password_confirmation') {
                        if (this.editForm.password && !this.editForm.password_confirmation) {
                            this.editForm.errors.password_confirmation = 'Konfirmasi password baru wajib diisi.';
                        } else if (this.editForm.password && this.editForm.password_confirmation !== this.editForm.password) {
                            this.editForm.errors.password_confirmation = 'Konfirmasi password tidak cocok.';
                        } else {
                            this.editForm.errors.password_confirmation = '';
                        }
                    }
                },

                handleEditSubmit(event) {
                    this.editForm.touched.name = true;
                    this.editForm.touched.email = true;
                    this.editForm.touched.password = true;
                    this.editForm.touched.password_confirmation = true;

                    this.validateEdit('name');
                    this.validateEdit('email');
                    this.validateEdit('password');
                    this.validateEdit('password_confirmation');

                    if (this.editForm.errors.name || this.editForm.errors.email || this.editForm.errors.password || this.editForm.errors.password_confirmation) {
                        event.preventDefault();
                        
                        this.$nextTick(() => {
                            if (this.editForm.errors.name) {
                                document.getElementById('edit_name')?.focus();
                            } else if (this.editForm.errors.email) {
                                document.getElementById('edit_email')?.focus();
                            } else if (this.editForm.errors.password) {
                                document.getElementById('edit_password')?.focus();
                            } else if (this.editForm.errors.password_confirmation) {
                                document.getElementById('edit_password_confirmation')?.focus();
                            }
                        });
                    }
                }
            };
        }
    </script>
</x-app-layout>
