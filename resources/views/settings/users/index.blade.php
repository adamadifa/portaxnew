@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#2563eb';
    $themeColor2 = $general_setting->theme_color_2 ?? '#1d4ed8';
@endphp

<x-app-layout>
    <x-slot:title>Data Users</x-slot:title>

    <div x-data="userManagement()"
         class="w-full space-y-3.5"
         style="--theme-color-1: {{ $themeColor1 }}; --theme-color-2: {{ $themeColor2 }};">

        <!-- 1. PAGE TITLE BAR -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-1.5 text-[11px] font-semibold text-slate-400 mb-0.5">
                    <a href="{{ route('dashboard') }}" class="hover:text-slate-600 transition-colors">Home</a>
                    <span>/</span>
                    <span>Pengaturan</span>
                    <span>/</span>
                    <span class="font-bold" style="color: {{ $themeColor1 }};">Data Users</span>
                </div>
                <h1 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">Data Users</h1>
                <p class="text-xs text-slate-500">Kelola data pengguna, cabang, departemen, role, dan status akun.</p>
            </div>

            <div class="shrink-0">
                <button type="button"
                        @click="openCreateModal()"
                        style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                        class="inline-flex items-center justify-center gap-1.5 h-[34px] px-4 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer whitespace-nowrap">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Tambah User</span>
                </button>
            </div>
        </div>

        <!-- 2. FILTER TOOLBAR (NO-LABEL) -->
        <div class="rounded-xl bg-white border border-slate-200/80 p-3 shadow-2xs">
            <form method="GET" action="{{ route('users.index') }}">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2 items-center">
                    <div class="lg:col-span-4 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="search" class="w-3.5 h-3.5"></i>
                        </div>
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Cari nama, username, atau email..."
                               class="w-full h-[34px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                    </div>

                    <div class="lg:col-span-2 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                        </div>
                        <select name="kode_cabang"
                                class="w-full h-[34px] pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-700 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                            <option value="">Semua Cabang</option>
                            @foreach($cabangs as $cab)
                                <option value="{{ $cab->kode_cabang }}" {{ request('kode_cabang') === $cab->kode_cabang ? 'selected' : '' }}>
                                    {{ $cab->kode_cabang }} - {{ $cab->nama_cabang }}
                                </option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-2 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                        </div>
                    </div>

                    <div class="lg:col-span-2 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="shield" class="w-3.5 h-3.5"></i>
                        </div>
                        <select name="role"
                                class="w-full h-[34px] pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-700 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] capitalize">
                            <option value="">Semua Role</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}" {{ request('role') === $role->name ? 'selected' : '' }}>
                                    {{ $role->name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-2 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                        </div>
                    </div>

                    <div class="lg:col-span-2 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                        </div>
                        <select name="status"
                                class="w-full h-[34px] pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-700 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                            <option value="">Semua Status</option>
                            <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Non-Aktif</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-2 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                        </div>
                    </div>

                    <div class="lg:col-span-2 flex items-center gap-1.5">
                        <button type="submit"
                                style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                                class="flex-1 inline-flex items-center justify-center gap-1.5 h-[34px] px-3.5 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer">
                            <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                            <span>Cari</span>
                        </button>

                        @if(request('search') || request('kode_cabang') || request('role') || (request('status') !== null && request('status') !== ''))
                            <a href="{{ route('users.index') }}"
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
                            <th colspan="8" class="px-3.5 py-2">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="users" class="w-3.5 h-3.5 text-white/80"></i>
                                        <span class="text-xs font-bold">Daftar Pengguna (Users)</span>
                                    </div>
                                    <span class="text-[11px] font-semibold text-white/80 font-mono-num">
                                        Total: {{ $users->total() }} Pengguna
                                    </span>
                                </div>
                            </th>
                        </tr>
                        <tr class="text-[11px] font-bold uppercase tracking-wider text-white/90" style="background-color: {{ $themeColor2 }};">
                            <th class="py-2 px-3 w-10 text-center">No</th>
                            <th class="py-2 px-3">Nama / Username</th>
                            <th class="py-2 px-3">Email</th>
                            <th class="py-2 px-3">Cabang</th>
                            <th class="py-2 px-3 text-center">Dept</th>
                            <th class="py-2 px-3">Role</th>
                            <th class="py-2 px-3 text-center">Status</th>
                            <th class="py-2 px-3 text-center w-20">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($users as $idx => $user)
                            @php
                                $userRole = $user->roles->first();
                                $editPayload = [
                                    'id' => $user->id,
                                    'name' => $user->name,
                                    'username' => $user->username ?? '',
                                    'email' => $user->email,
                                    'role' => $userRole?->name ?? '',
                                    'kode_cabang' => $user->kode_cabang ?? 'PST',
                                    'kode_dept' => $user->kode_dept ?? 'AKT',
                                    'kode_regional' => $user->kode_regional ?? '',
                                    'status' => (string) ($user->status ?? '1'),
                                ];
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-1.5 px-3 text-center font-mono-num text-slate-500">
                                    {{ $users->firstItem() + $idx }}
                                </td>
                                <td class="py-1.5 px-3">
                                    <div class="font-bold text-slate-900">{{ $user->name }}</div>
                                    <div class="text-[11px] font-mono-num text-slate-400">
                                        {{ $user->username ?: ('#USR-' . str_pad($user->id, 4, '0', STR_PAD_LEFT)) }}
                                    </div>
                                </td>
                                <td class="py-1.5 px-3 text-slate-600 font-medium">
                                    {{ $user->email }}
                                </td>
                                <td class="py-1.5 px-3 font-semibold text-slate-700">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold font-mono-num bg-slate-100 text-slate-800">
                                        {{ $user->kode_cabang ?? 'PST' }}
                                    </span>
                                    @if($user->cabang)
                                        <span class="ml-1 text-slate-600">{{ $user->cabang->nama_cabang }}</span>
                                    @endif
                                </td>
                                <td class="py-1.5 px-3 text-center">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold bg-slate-100 text-slate-700">
                                        {{ $user->kode_dept ?? 'AKT' }}
                                    </span>
                                </td>
                                <td class="py-1.5 px-3">
                                    @if($userRole)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200 capitalize">
                                            {{ $userRole->name }}
                                        </span>
                                    @else
                                        <span class="text-slate-400 italic">-</span>
                                    @endif
                                </td>
                                <td class="py-1.5 px-3 text-center">
                                    @if((string) ($user->status ?? '1') === '1')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700">Aktif</span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-rose-50 text-rose-700">Non-Aktif</span>
                                    @endif
                                </td>
                                <td class="py-1.5 px-3">
                                    <div class="flex items-center justify-center gap-1">
                                        <button type="button"
                                                @click='openEditModal(@json($editPayload))'
                                                title="Edit User"
                                                class="w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 flex items-center justify-center transition cursor-pointer">
                                            <i data-lucide="pencil" class="w-3 h-3"></i>
                                        </button>

                                        @if(auth()->id() !== $user->id)
                                            <form method="POST"
                                                  action="{{ route('users.destroy', $user) }}"
                                                  class="inline-flex m-0 p-0">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button"
                                                        onclick="confirmDeleteUser(this.closest('form'), @js($user->name))"
                                                        title="Hapus User"
                                                        class="w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition cursor-pointer">
                                                    <i data-lucide="trash-2" class="w-3 h-3"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-10 text-center text-slate-400 text-xs">
                                    Tidak ada data pengguna ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($users->hasPages())
                <div class="px-3.5 py-2.5 border-t border-slate-100 bg-slate-50/50">
                    {{ $users->links('vendor.pagination.v2') }}
                </div>
            @endif
        </div>

        <!-- 4. MODAL CREATE & EDIT -->
        @include('settings.users.create')
        @include('settings.users.edit')
    </div>

    @push('scripts')
    <script>
        function confirmDeleteUser(form, nama) {
            Swal.fire({
                title: 'Hapus User?',
                text: `Akun ${nama} akan dihapus permanen.`,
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

        function userManagement() {
            const defaultRole = @json($roles->first()?->name ?? '');

            return {
                isCreateModalOpen: {{ ($errors->any() && old('_modal') === 'create') ? 'true' : 'false' }},
                isCreateBouncing: false,
                isCreateSubmitting: false,

                isEditModalOpen: {{ ($errors->any() && old('_modal') === 'edit') ? 'true' : 'false' }},
                isEditBouncing: false,
                isEditSubmitting: false,

                createForm: {
                    name: @json(old('_modal') === 'create' ? old('name', '') : ''),
                    username: @json(old('_modal') === 'create' ? old('username', '') : ''),
                    email: @json(old('_modal') === 'create' ? old('email', '') : ''),
                    password: '',
                    password_confirmation: '',
                    role: @json(old('_modal') === 'create' ? old('role', ($roles->first()?->name ?? '')) : ($roles->first()?->name ?? '')),
                    kode_cabang: @json(old('_modal') === 'create' ? old('kode_cabang', 'PST') : 'PST'),
                    kode_dept: @json(old('_modal') === 'create' ? old('kode_dept', 'AKT') : 'AKT'),
                    kode_regional: @json(old('_modal') === 'create' ? old('kode_regional', '') : ''),
                    status: @json(old('_modal') === 'create' ? old('status', '1') : '1'),
                    touched: {
                        name: {{ old('_modal') === 'create' && $errors->has('name') ? 'true' : 'false' }},
                        username: {{ old('_modal') === 'create' && $errors->has('username') ? 'true' : 'false' }},
                        email: {{ old('_modal') === 'create' && $errors->has('email') ? 'true' : 'false' }},
                        password: {{ old('_modal') === 'create' && $errors->has('password') ? 'true' : 'false' }},
                        password_confirmation: {{ old('_modal') === 'create' && $errors->has('password_confirmation') ? 'true' : 'false' }},
                    },
                    errors: {
                        name: @json(old('_modal') === 'create' ? ($errors->first('name') ?? '') : ''),
                        username: @json(old('_modal') === 'create' ? ($errors->first('username') ?? '') : ''),
                        email: @json(old('_modal') === 'create' ? ($errors->first('email') ?? '') : ''),
                        password: @json(old('_modal') === 'create' ? ($errors->first('password') ?? '') : ''),
                        password_confirmation: @json(old('_modal') === 'create' ? ($errors->first('password_confirmation') ?? '') : ''),
                    }
                },

                editForm: {
                    id: @json(old('_modal') === 'edit' ? old('id', '') : ''),
                    name: @json(old('_modal') === 'edit' ? old('name', '') : ''),
                    username: @json(old('_modal') === 'edit' ? old('username', '') : ''),
                    email: @json(old('_modal') === 'edit' ? old('email', '') : ''),
                    password: '',
                    password_confirmation: '',
                    role: @json(old('_modal') === 'edit' ? old('role', '') : ''),
                    kode_cabang: @json(old('_modal') === 'edit' ? old('kode_cabang', 'PST') : 'PST'),
                    kode_dept: @json(old('_modal') === 'edit' ? old('kode_dept', 'AKT') : 'AKT'),
                    kode_regional: @json(old('_modal') === 'edit' ? old('kode_regional', '') : ''),
                    status: @json(old('_modal') === 'edit' ? old('status', '1') : '1'),
                    touched: {
                        name: {{ old('_modal') === 'edit' && $errors->has('name') ? 'true' : 'false' }},
                        username: {{ old('_modal') === 'edit' && $errors->has('username') ? 'true' : 'false' }},
                        email: {{ old('_modal') === 'edit' && $errors->has('email') ? 'true' : 'false' }},
                        password: {{ old('_modal') === 'edit' && $errors->has('password') ? 'true' : 'false' }},
                        password_confirmation: {{ old('_modal') === 'edit' && $errors->has('password_confirmation') ? 'true' : 'false' }},
                    },
                    errors: {
                        name: @json(old('_modal') === 'edit' ? ($errors->first('name') ?? '') : ''),
                        username: @json(old('_modal') === 'edit' ? ($errors->first('username') ?? '') : ''),
                        email: @json(old('_modal') === 'edit' ? ($errors->first('email') ?? '') : ''),
                        password: @json(old('_modal') === 'edit' ? ($errors->first('password') ?? '') : ''),
                        password_confirmation: @json(old('_modal') === 'edit' ? ($errors->first('password_confirmation') ?? '') : ''),
                    }
                },

                bounceCreateModal() {
                    this.isCreateBouncing = true;
                    setTimeout(() => { this.isCreateBouncing = false; }, 150);
                },

                bounceEditModal() {
                    this.isEditBouncing = true;
                    setTimeout(() => { this.isEditBouncing = false; }, 150);
                },

                openCreateModal() {
                    this.createForm.name = '';
                    this.createForm.username = '';
                    this.createForm.email = '';
                    this.createForm.password = '';
                    this.createForm.password_confirmation = '';
                    this.createForm.role = defaultRole;
                    this.createForm.kode_cabang = 'PST';
                    this.createForm.kode_dept = 'AKT';
                    this.createForm.kode_regional = '';
                    this.createForm.status = '1';
                    this.createForm.touched = { name: false, username: false, email: false, password: false, password_confirmation: false };
                    this.createForm.errors = { name: '', username: '', email: '', password: '', password_confirmation: '' };
                    this.isCreateSubmitting = false;
                    this.isCreateModalOpen = true;
                    this.$nextTick(() => {
                        if (window.lucide) window.lucide.createIcons();
                        document.getElementById('create_name')?.focus();
                    });
                },

                closeCreateModal() {
                    this.isCreateModalOpen = false;
                },

                openEditModal(user) {
                    this.editForm.id = user.id;
                    this.editForm.name = user.name;
                    this.editForm.username = user.username || '';
                    this.editForm.email = user.email;
                    this.editForm.password = '';
                    this.editForm.password_confirmation = '';
                    this.editForm.role = user.role || defaultRole;
                    this.editForm.kode_cabang = user.kode_cabang || 'PST';
                    this.editForm.kode_dept = user.kode_dept || 'AKT';
                    this.editForm.kode_regional = user.kode_regional || '';
                    this.editForm.status = String(user.status ?? '1');
                    this.editForm.touched = { name: false, username: false, email: false, password: false, password_confirmation: false };
                    this.editForm.errors = { name: '', username: '', email: '', password: '', password_confirmation: '' };
                    this.isEditSubmitting = false;
                    this.isEditModalOpen = true;
                    this.$nextTick(() => {
                        if (window.lucide) window.lucide.createIcons();
                        document.getElementById('edit_name')?.focus();
                    });
                },

                closeEditModal() {
                    this.isEditModalOpen = false;
                },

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

                    if (field === 'username') {
                        if (!this.createForm.username || !this.createForm.username.trim()) {
                            this.createForm.errors.username = 'Username wajib diisi.';
                        } else {
                            this.createForm.errors.username = '';
                        }
                    }

                    if (field === 'email') {
                        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                        if (!this.createForm.email || !this.createForm.email.trim()) {
                            this.createForm.errors.email = 'Alamat email wajib diisi.';
                        } else if (!emailRegex.test(this.createForm.email.trim())) {
                            this.createForm.errors.email = 'Format email tidak valid.';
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
                    ['name', 'username', 'email', 'password', 'password_confirmation'].forEach(f => this.validateCreate(f));
                    const err = this.createForm.errors;
                    if (err.name || err.username || err.email || err.password || err.password_confirmation) {
                        event.preventDefault();
                        this.$nextTick(() => {
                            if (err.name) document.getElementById('create_name')?.focus();
                            else if (err.username) document.getElementById('create_username')?.focus();
                            else if (err.email) document.getElementById('create_email')?.focus();
                            else if (err.password) document.getElementById('create_password')?.focus();
                            else if (err.password_confirmation) document.getElementById('create_password_confirmation')?.focus();
                        });
                        return;
                    }
                    this.isCreateSubmitting = true;
                },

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

                    if (field === 'username') {
                        if (!this.editForm.username || !this.editForm.username.trim()) {
                            this.editForm.errors.username = 'Username wajib diisi.';
                        } else {
                            this.editForm.errors.username = '';
                        }
                    }

                    if (field === 'email') {
                        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                        if (!this.editForm.email || !this.editForm.email.trim()) {
                            this.editForm.errors.email = 'Alamat email wajib diisi.';
                        } else if (!emailRegex.test(this.editForm.email.trim())) {
                            this.editForm.errors.email = 'Format email tidak valid.';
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
                    ['name', 'username', 'email', 'password', 'password_confirmation'].forEach(f => this.validateEdit(f));
                    const err = this.editForm.errors;
                    if (err.name || err.username || err.email || err.password || err.password_confirmation) {
                        event.preventDefault();
                        this.$nextTick(() => {
                            if (err.name) document.getElementById('edit_name')?.focus();
                            else if (err.username) document.getElementById('edit_username')?.focus();
                            else if (err.email) document.getElementById('edit_email')?.focus();
                            else if (err.password) document.getElementById('edit_password')?.focus();
                            else if (err.password_confirmation) document.getElementById('edit_password_confirmation')?.focus();
                        });
                        return;
                    }
                    this.isEditSubmitting = true;
                }
            };
        }
    </script>
    @endpush
</x-app-layout>
