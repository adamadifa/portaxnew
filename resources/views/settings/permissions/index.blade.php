@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#2563eb';
    $themeColor2 = $general_setting->theme_color_2 ?? '#1d4ed8';
@endphp

<x-app-layout>
    <x-slot:title>Daftar Hak Akses</x-slot:title>

    <div x-data="permissionManagement()"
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
                    <span class="font-bold" style="color: {{ $themeColor1 }};">Daftar Hak Akses</span>
                </div>
                <h1 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">Daftar Hak Akses (Permissions)</h1>
                <p class="text-xs text-slate-500">Kelola seluruh rincian hak akses izin per modul aplikasi.</p>
            </div>

            <div class="shrink-0">
                <button type="button"
                        @click="openCreateModal()"
                        style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                        class="inline-flex items-center justify-center gap-1.5 h-[34px] px-4 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer whitespace-nowrap">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Tambah Hak Akses</span>
                </button>
            </div>
        </div>

        <!-- 2. FILTER TOOLBAR (NO-LABEL) -->
        <div class="rounded-xl bg-white border border-slate-200/80 p-3 shadow-2xs">
            <form method="GET" action="{{ route('permissions.index') }}">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2 items-center">
                    <div class="lg:col-span-6 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="search" class="w-3.5 h-3.5"></i>
                        </div>
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Cari nama izin (contoh: users.index)..."
                               class="w-full h-[34px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                    </div>

                    <div class="lg:col-span-4 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="folder" class="w-3.5 h-3.5"></i>
                        </div>
                        <select name="id_permission_group"
                                class="w-full h-[34px] pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-700 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                            <option value="">Semua Kelompok</option>
                            @foreach($groups as $group)
                                <option value="{{ $group->id }}" {{ (string) request('id_permission_group') === (string) $group->id ? 'selected' : '' }}>
                                    {{ $group->name }}
                                </option>
                            @endforeach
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

                        @if(request('search') || request('id_permission_group'))
                            <a href="{{ route('permissions.index') }}"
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
                            <th colspan="5" class="px-3.5 py-2">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="key-round" class="w-3.5 h-3.5 text-white/80"></i>
                                        <span class="text-xs font-bold">Daftar Hak Akses (Permissions)</span>
                                    </div>
                                    <span class="text-[11px] font-semibold text-white/80 font-mono-num">
                                        Total: {{ $permissions->total() }} Hak Akses
                                    </span>
                                </div>
                            </th>
                        </tr>
                        <tr class="text-[11px] font-bold uppercase tracking-wider text-white/90" style="background-color: {{ $themeColor2 }};">
                            <th class="py-2 px-3 w-10 text-center">No</th>
                            <th class="py-2 px-3">Nama Hak Akses</th>
                            <th class="py-2 px-3">Kelompok Izin</th>
                            <th class="py-2 px-3 text-center">Guard</th>
                            <th class="py-2 px-3 text-center w-20">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($permissions as $idx => $perm)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-1.5 px-3 text-center font-mono-num text-slate-500">
                                    {{ $permissions->firstItem() + $idx }}
                                </td>
                                <td class="py-1.5 px-3">
                                    <span class="font-bold font-mono text-slate-900">{{ $perm->name }}</span>
                                    <span class="ml-1.5 text-[10px] font-mono-num text-slate-400">#PERM-{{ str_pad($perm->id, 4, '0', STR_PAD_LEFT) }}</span>
                                </td>
                                <td class="py-1.5 px-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                        {{ $perm->group?->name ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-1.5 px-3 text-center">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold bg-slate-100 text-slate-700">
                                        {{ $perm->guard_name }}
                                    </span>
                                </td>
                                <td class="py-1.5 px-3">
                                    @php
                                        $editPayload = [
                                            'id' => $perm->id,
                                            'name' => $perm->name,
                                            'id_permission_group' => $perm->id_permission_group,
                                        ];
                                    @endphp
                                    <div class="flex items-center justify-center gap-1">
                                        <button type="button"
                                                @click='openEditModal(@json($editPayload))'
                                                title="Edit Hak Akses"
                                                class="w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 flex items-center justify-center transition cursor-pointer">
                                            <i data-lucide="pencil" class="w-3 h-3"></i>
                                        </button>
                                        <form method="POST"
                                              action="{{ route('permissions.destroy', $perm) }}"
                                              class="inline-flex m-0 p-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    onclick="confirmDeletePermission(this.closest('form'), @js($perm->name))"
                                                    title="Hapus Hak Akses"
                                                    class="w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition cursor-pointer">
                                                <i data-lucide="trash-2" class="w-3 h-3"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-slate-400 text-xs">
                                    Tidak ada data hak akses ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($permissions->hasPages())
                <div class="px-3.5 py-2.5 border-t border-slate-100 bg-slate-50/50">
                    {{ $permissions->links('vendor.pagination.v2') }}
                </div>
            @endif
        </div>

        <!-- 4. MODAL CREATE & EDIT -->
        @include('settings.permissions.create')
        @include('settings.permissions.edit')
    </div>

    @push('scripts')
    <script>
        function confirmDeletePermission(form, name) {
            Swal.fire({
                title: 'Hapus Hak Akses?',
                text: `Hak akses "${name}" akan dihapus permanen.`,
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

        function permissionManagement() {
            return {
                isCreateModalOpen: {{ ($errors->any() && old('_modal') === 'create') ? 'true' : 'false' }},
                isCreateBouncing: false,
                isCreateSubmitting: false,

                isEditModalOpen: {{ ($errors->any() && old('_modal') === 'edit') ? 'true' : 'false' }},
                isEditBouncing: false,
                isEditSubmitting: false,

                createForm: {
                    name: @json(old('_modal') === 'create' ? old('name', '') : ''),
                    id_permission_group: @json(old('_modal') === 'create' ? old('id_permission_group', '') : ''),
                    touched: {
                        name: {{ old('_modal') === 'create' && $errors->has('name') ? 'true' : 'false' }},
                        id_permission_group: {{ old('_modal') === 'create' && $errors->has('id_permission_group') ? 'true' : 'false' }},
                    },
                    errors: {
                        name: @json(old('_modal') === 'create' ? ($errors->first('name') ?? '') : ''),
                        id_permission_group: @json(old('_modal') === 'create' ? ($errors->first('id_permission_group') ?? '') : ''),
                    }
                },

                editForm: {
                    id: @json(old('_modal') === 'edit' ? old('id', '') : ''),
                    name: @json(old('_modal') === 'edit' ? old('name', '') : ''),
                    id_permission_group: @json(old('_modal') === 'edit' ? old('id_permission_group', '') : ''),
                    touched: {
                        name: {{ old('_modal') === 'edit' && $errors->has('name') ? 'true' : 'false' }},
                        id_permission_group: {{ old('_modal') === 'edit' && $errors->has('id_permission_group') ? 'true' : 'false' }},
                    },
                    errors: {
                        name: @json(old('_modal') === 'edit' ? ($errors->first('name') ?? '') : ''),
                        id_permission_group: @json(old('_modal') === 'edit' ? ($errors->first('id_permission_group') ?? '') : ''),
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
                    this.createForm.id_permission_group = '';
                    this.createForm.touched = { name: false, id_permission_group: false };
                    this.createForm.errors = { name: '', id_permission_group: '' };
                    this.isCreateSubmitting = false;
                    this.isCreateModalOpen = true;
                    this.$nextTick(() => {
                        if (window.lucide) window.lucide.createIcons();
                        document.getElementById('create_perm_name')?.focus();
                    });
                },

                closeCreateModal() {
                    this.isCreateModalOpen = false;
                },

                openEditModal(perm) {
                    this.editForm.id = perm.id;
                    this.editForm.name = perm.name;
                    this.editForm.id_permission_group = String(perm.id_permission_group ?? '');
                    this.editForm.touched = { name: false, id_permission_group: false };
                    this.editForm.errors = { name: '', id_permission_group: '' };
                    this.isEditSubmitting = false;
                    this.isEditModalOpen = true;
                    this.$nextTick(() => {
                        if (window.lucide) window.lucide.createIcons();
                        document.getElementById('edit_perm_name')?.focus();
                    });
                },

                closeEditModal() {
                    this.isEditModalOpen = false;
                },

                validateCreate(field) {
                    this.createForm.touched[field] = true;
                    if (field === 'name') {
                        this.createForm.errors.name = (!this.createForm.name || !this.createForm.name.trim()) ? 'Nama hak akses wajib diisi.' : '';
                    }
                    if (field === 'id_permission_group') {
                        this.createForm.errors.id_permission_group = !this.createForm.id_permission_group ? 'Kelompok izin wajib dipilih.' : '';
                    }
                },

                handleCreateSubmit(event) {
                    this.validateCreate('name');
                    this.validateCreate('id_permission_group');
                    const err = this.createForm.errors;
                    if (err.name || err.id_permission_group) {
                        event.preventDefault();
                        this.$nextTick(() => {
                            if (err.name) document.getElementById('create_perm_name')?.focus();
                            else if (err.id_permission_group) document.getElementById('create_perm_group')?.focus();
                        });
                        return;
                    }
                    this.isCreateSubmitting = true;
                },

                validateEdit(field) {
                    this.editForm.touched[field] = true;
                    if (field === 'name') {
                        this.editForm.errors.name = (!this.editForm.name || !this.editForm.name.trim()) ? 'Nama hak akses wajib diisi.' : '';
                    }
                    if (field === 'id_permission_group') {
                        this.editForm.errors.id_permission_group = !this.editForm.id_permission_group ? 'Kelompok izin wajib dipilih.' : '';
                    }
                },

                handleEditSubmit(event) {
                    this.validateEdit('name');
                    this.validateEdit('id_permission_group');
                    const err = this.editForm.errors;
                    if (err.name || err.id_permission_group) {
                        event.preventDefault();
                        this.$nextTick(() => {
                            if (err.name) document.getElementById('edit_perm_name')?.focus();
                            else if (err.id_permission_group) document.getElementById('edit_perm_group')?.focus();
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
