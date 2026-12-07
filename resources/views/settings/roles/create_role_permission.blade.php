<x-app-layout>
    <x-slot:title>Set Permissions: {{ ucwords($role->name) }}</x-slot:title>

    <div x-data="rolePermissionsSetup({{ json_encode($groups) }}, {{ json_encode($rolePermissions) }})" class="space-y-6">
        
        <!-- ================= 1. PAGE HEADER (TITLE & KEMBALI SEJAJAR) ================= -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-1">
            <!-- Left: Breadcrumb, Page Title & Subtitle -->
            <div class="space-y-2">
                <!-- Breadcrumb (Pill Style) -->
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
                    <a href="{{ route('roles.index') }}" class="hover:text-blue-600 transition-colors text-slate-500">Roles</a>
                    <span class="text-slate-300">›</span>
                    <span class="text-blue-600 font-bold">Set Permissions</span>
                </nav>

                <!-- Page Title -->
                <div>
                    <div class="flex items-center gap-3">
                        <h1 class="text-2xl sm:text-[25px] font-black text-slate-900 tracking-tight">Set Hak Akses: <span class="text-blue-600 capitalize">{{ $role->name }}</span></h1>
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-100 uppercase tracking-wider">
                            {{ $role->guard_name }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Konfigurasi izin dan otorisasi menu / fitur yang dapat diakses oleh peran ini.</p>
                </div>
            </div>

            <!-- Right: Tombol Kembali -->
            <div class="self-start sm:self-center shrink-0">
                <a href="{{ route('roles.index') }}" 
                   class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-white hover:bg-slate-50 active:bg-slate-100 text-slate-700 hover:text-slate-900 text-xs sm:text-sm font-bold rounded-xl border border-slate-200 shadow-2xs transition-all cursor-pointer">
                    <svg class="w-4 h-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M5 12l14 0" />
                        <path d="M5 12l6 6" />
                        <path d="M5 12l6 -6" />
                    </svg>
                    <span>Kembali ke Daftar Role</span>
                </a>
            </div>
        </div>

        <!-- ================= 2. SET ROLE PERMISSION FORM ================= -->
        <form method="POST" action="{{ route('roles.store-permission', $role) }}">
            @csrf

            <!-- Hidden Inputs for Checked Permissions -->
            <template x-for="permName in selectedPermissions" :key="permName">
                <input type="hidden" name="permission[]" :value="permName">
            </template>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                
                <!-- ================= LEFT: GRUP HAK AKSES SIDEBAR (4 Cols) ================= -->
                <div class="lg:col-span-4 bg-white border border-slate-200/80 rounded-2xl shadow-xs overflow-hidden sticky top-6">
                    <!-- Header -->
                    <div class="px-5 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M4 4h6v6h-6z" />
                                <path d="M14 4h6v6h-6z" />
                                <path d="M4 14h6v6h-6z" />
                                <path d="M14 14h6v6h-6z" />
                            </svg>
                            <h2 class="font-bold text-sm text-slate-800 tracking-tight">Kelompok Izin</h2>
                        </div>
                        <span class="text-xs font-bold text-slate-500 bg-slate-200/60 px-2 py-0.5 rounded-lg" x-text="groups.length + ' Kelompok'"></span>
                    </div>

                    <!-- Groups List -->
                    <div class="p-3 space-y-1.5 max-h-[calc(100vh-280px)] overflow-y-auto">
                        <template x-for="group in groups" :key="group.id">
                            <button type="button"
                                    @click="selectGroup(group.id)"
                                    class="w-full flex items-center justify-between px-3.5 py-3 rounded-xl text-left transition-all cursor-pointer group"
                                    :class="activeGroupId === group.id 
                                        ? 'bg-blue-50/80 text-blue-700 font-bold border border-blue-200/80 shadow-2xs' 
                                        : 'text-slate-700 hover:bg-slate-50 font-medium border border-transparent'">
                                
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 transition-colors"
                                         :class="activeGroupId === group.id ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-500 group-hover:bg-slate-200'">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M5 4h4l3 3h7a2 2 0 0 1 2 2v8a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-11a2 2 0 0 1 2 -2" />
                                        </svg>
                                    </div>
                                    <span class="text-xs sm:text-sm truncate" x-text="group.name"></span>
                                </div>

                                <!-- Count Indicator Badge -->
                                <div class="shrink-0 ml-2">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold transition-colors"
                                          :class="{
                                              'bg-blue-600 text-white': isGroupFullySelected(group.id) && getTotalCount(group.id) > 0,
                                              'bg-blue-100 text-blue-700': !isGroupFullySelected(group.id) && getActiveCount(group.id) > 0,
                                              'bg-slate-100 text-slate-500': getActiveCount(group.id) === 0
                                          }">
                                        <span x-text="getActiveCount(group.id)"></span>/<span x-text="getTotalCount(group.id)"></span>
                                    </span>
                                </div>
                            </button>
                        </template>

                        <div x-show="groups.length === 0" class="py-8 text-center text-slate-400 text-xs">
                            Belum ada kelompok hak akses.
                        </div>
                    </div>
                </div>

                <!-- ================= RIGHT: PERMISSIONS SELECTION MATRIX (8 Cols) ================= -->
                <div class="lg:col-span-8 bg-white border border-slate-200/80 rounded-2xl shadow-xs overflow-hidden flex flex-col min-h-[500px]">
                    
                    <!-- Matrix Header -->
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-blue-600 text-white flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="font-bold text-sm text-slate-900" x-text="activeGroup ? activeGroup.name : 'Pilih Kelompok Izin'"></h2>
                                <p class="text-[11px] text-slate-400">Aktifkan atau non-aktifkan hak akses untuk kelompok ini</p>
                            </div>
                        </div>

                        <!-- Search within Group & Toggle All -->
                        <div class="flex items-center gap-2">
                            <div class="relative flex-1 sm:w-48">
                                <input type="text" 
                                       x-model="permissionSearch" 
                                       placeholder="Cari izin..."
                                       class="w-full pl-8 pr-3 py-1.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 transition-all font-medium">
                                <span class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" />
                                        <path d="M21 21l-6 -6" />
                                    </svg>
                                </span>
                            </div>

                            <button type="button" 
                                    @click="toggleAllInActiveGroup()"
                                    class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 active:bg-slate-300 text-slate-700 text-xs font-bold rounded-xl transition-all cursor-pointer whitespace-nowrap">
                                <span x-text="isGroupFullySelected(activeGroupId) ? 'Batal Semua' : 'Pilih Semua'"></span>
                            </button>
                        </div>
                    </div>

                    <!-- Permissions Cards Grid -->
                    <div class="p-6 flex-1 bg-white">
                        <template x-if="activeGroup && filteredPermissions.length > 0">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                                <template x-for="perm in filteredPermissions" :key="perm.id">
                                    <div @click="togglePermission(perm.name)"
                                         class="p-3.5 rounded-xl border transition-all cursor-pointer flex items-center justify-between gap-3 group"
                                         :class="isPermissionSelected(perm.name) 
                                             ? 'bg-blue-50/40 border-blue-200/90 shadow-2xs' 
                                             : 'bg-white border-slate-200/70 hover:bg-slate-50/80 hover:border-slate-300'">
                                        
                                        <!-- Left Icon & Permission Label -->
                                        <div class="flex items-center gap-3 min-w-0">
                                            <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 transition-colors"
                                                 :class="isPermissionSelected(perm.name) ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-400 group-hover:text-slate-600'">
                                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3" />
                                                </svg>
                                            </div>
                                            <div class="min-w-0">
                                                <div class="text-xs font-bold text-slate-800 truncate" x-text="perm.name"></div>
                                                <div class="text-[10px] text-slate-400 font-medium">Permit ID: #<span x-text="perm.id"></span></div>
                                            </div>
                                        </div>

                                        <!-- Custom Alpine Switch -->
                                        <div class="relative inline-flex h-5 w-9 shrink-0 items-center rounded-full transition-colors duration-200 ease-in-out"
                                             :class="isPermissionSelected(perm.name) ? 'bg-blue-600' : 'bg-slate-200'">
                                            <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow-xs transition duration-200 ease-in-out"
                                                  :class="isPermissionSelected(perm.name) ? 'translate-x-4.5' : 'translate-x-0.5'"></span>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </template>

                        <!-- Empty State: When no permissions match filter -->
                        <template x-if="activeGroup && filteredPermissions.length === 0">
                            <div class="py-16 text-center text-slate-400">
                                <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" />
                                    <path d="M21 21l-6 -6" />
                                </svg>
                                <p class="font-bold text-slate-700 text-sm">Tidak ada hak akses yang cocok</p>
                                <p class="text-xs text-slate-400 mt-1">Coba sesuaikan kata kunci pencarian izin Anda.</p>
                            </div>
                        </template>

                        <!-- Empty State: No Group Selected -->
                        <template x-if="!activeGroup">
                            <div class="py-16 text-center text-slate-400">
                                <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M5 4h4l3 3h7a2 2 0 0 1 2 2v8a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-11a2 2 0 0 1 2 -2" />
                                </svg>
                                <p class="font-bold text-slate-700 text-sm">Pilih Kelompok Hak Akses</p>
                                <p class="text-xs text-slate-400 mt-1">Klik kelompok pada sisi kiri untuk mengelola daftar hak akses.</p>
                            </div>
                        </template>
                    </div>

                    <!-- Sticky Actions Footer -->
                    <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/80 backdrop-blur-xs flex items-center justify-between gap-4 mt-auto">
                        <div class="text-xs font-semibold text-slate-500 hidden sm:block">
                            Total Hak Akses Dipilih: <span class="font-bold text-blue-600" x-text="selectedPermissions.length"></span> Izin
                        </div>
                        <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
                            <a href="{{ route('roles.index') }}" 
                               class="px-5 py-2.5 text-xs sm:text-sm font-bold text-slate-600 hover:text-slate-800 hover:bg-slate-200/60 rounded-xl transition-colors cursor-pointer">
                                Batal
                            </a>
                            <button type="submit" 
                                    class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-xs sm:text-sm font-bold rounded-xl shadow-md shadow-blue-500/20 transition-all cursor-pointer flex items-center gap-2">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M5 12l5 5l10 -10" />
                                </svg>
                                <span>Simpan Hak Akses</span>
                            </button>
                        </div>
                    </div>

                </div>

            </div>
        </form>

    </div>

    <!-- ================= 3. ALPINE.JS SETUP MATRIX LOGIC ================= -->
    <script>
        function rolePermissionsSetup(groupsData, initialPermissions) {
            return {
                groups: groupsData || [],
                selectedPermissions: initialPermissions ? [...initialPermissions] : [],
                activeGroupId: groupsData && groupsData.length > 0 ? groupsData[0].id : null,
                permissionSearch: '',

                get activeGroup() {
                    return this.groups.find(g => g.id === this.activeGroupId) || null;
                },

                get filteredPermissions() {
                    if (!this.activeGroup || !this.activeGroup.permissions) return [];
                    const q = this.permissionSearch.toLowerCase().trim();
                    if (!q) return this.activeGroup.permissions;
                    return this.activeGroup.permissions.filter(p => p.name.toLowerCase().includes(q));
                },

                selectGroup(groupId) {
                    this.activeGroupId = groupId;
                    this.permissionSearch = '';
                },

                isPermissionSelected(name) {
                    return this.selectedPermissions.includes(name);
                },

                togglePermission(name) {
                    const idx = this.selectedPermissions.indexOf(name);
                    if (idx > -1) {
                        this.selectedPermissions.splice(idx, 1);
                    } else {
                        this.selectedPermissions.push(name);
                    }
                },

                getActiveCount(groupId) {
                    const group = this.groups.find(g => g.id === groupId);
                    if (!group || !group.permissions) return 0;
                    return group.permissions.filter(p => this.selectedPermissions.includes(p.name)).length;
                },

                getTotalCount(groupId) {
                    const group = this.groups.find(g => g.id === groupId);
                    if (!group || !group.permissions) return 0;
                    return group.permissions.length;
                },

                isGroupFullySelected(groupId) {
                    const total = this.getTotalCount(groupId);
                    if (total === 0) return false;
                    return this.getActiveCount(groupId) === total;
                },

                toggleAllInActiveGroup() {
                    if (!this.activeGroup || !this.activeGroup.permissions) return;
                    const groupPermNames = this.activeGroup.permissions.map(p => p.name);
                    const isFullySelected = this.isGroupFullySelected(this.activeGroupId);

                    if (isFullySelected) {
                        // Deselect all in this group
                        this.selectedPermissions = this.selectedPermissions.filter(name => !groupPermNames.includes(name));
                    } else {
                        // Select all in this group
                        groupPermNames.forEach(name => {
                            if (!this.selectedPermissions.includes(name)) {
                                this.selectedPermissions.push(name);
                            }
                        });
                    }
                }
            };
        }
    </script>
</x-app-layout>
