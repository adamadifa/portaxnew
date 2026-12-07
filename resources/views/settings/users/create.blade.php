<div x-show="isCreateModalOpen"
     x-cloak
     style="display: none;"
     class="fixed inset-0 z-50 overflow-y-auto"
     aria-labelledby="modal-create-title"
     role="dialog"
     aria-modal="true">
    <div @click="bounceCreateModal()" class="fixed inset-0 bg-slate-900/55 backdrop-blur-xs"></div>

    <div class="flex min-h-full items-center justify-center p-4" @click.self="bounceCreateModal()">
        <div :class="{ 'scale-[1.015] shadow-2xl': isCreateBouncing }"
             class="relative w-full max-w-2xl rounded-xl bg-white shadow-xl border border-slate-200/80 overflow-hidden transition-all duration-150">

            <div class="px-5 py-3.5 border-b border-slate-200/80 flex items-center justify-between bg-white">
                <div class="flex items-center gap-2">
                    <i data-lucide="user-plus" class="w-4 h-4" style="color: {{ $themeColor1 }};"></i>
                    <div>
                        <h3 id="modal-create-title" class="text-sm font-bold text-slate-900">Tambah User Baru</h3>
                        <p class="text-[11px] text-slate-400">Lengkapi data akun, cabang, departemen, dan role pengguna.</p>
                    </div>
                </div>
                <button type="button" @click="closeCreateModal()" class="text-slate-400 hover:text-slate-600 cursor-pointer">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <form method="POST" action="{{ route('users.store') }}" @submit="handleCreateSubmit($event)" novalidate class="p-5 space-y-3">
                @csrf
                <input type="hidden" name="_modal" value="create">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="create_name" class="block text-xs font-bold text-slate-700 mb-1">
                            Nama Lengkap <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                <i data-lucide="user" class="w-4 h-4"></i>
                            </div>
                            <input type="text"
                                   id="create_name"
                                   name="name"
                                   x-model="createForm.name"
                                   @input="validateCreate('name')"
                                   placeholder="Contoh: Ahmad Fauzi"
                                   :class="(createForm.touched.name && createForm.errors.name) ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                   class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold rounded-lg border bg-white text-slate-800 focus:outline-hidden focus:ring-2">
                        </div>
                        <template x-if="createForm.touched.name && createForm.errors.name">
                            <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="createForm.errors.name"></p>
                        </template>
                    </div>

                    <div>
                        <label for="create_username" class="block text-xs font-bold text-slate-700 mb-1">
                            Username <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                <i data-lucide="at-sign" class="w-4 h-4"></i>
                            </div>
                            <input type="text"
                                   id="create_username"
                                   name="username"
                                   x-model="createForm.username"
                                   @input="validateCreate('username')"
                                   placeholder="Contoh: ahmadfauzi"
                                   :class="(createForm.touched.username && createForm.errors.username) ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                   class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold rounded-lg border bg-white text-slate-800 focus:outline-hidden focus:ring-2">
                        </div>
                        <template x-if="createForm.touched.username && createForm.errors.username">
                            <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="createForm.errors.username"></p>
                        </template>
                    </div>

                    <div>
                        <label for="create_email" class="block text-xs font-bold text-slate-700 mb-1">
                            Email <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                <i data-lucide="mail" class="w-4 h-4"></i>
                            </div>
                            <input type="email"
                                   id="create_email"
                                   name="email"
                                   x-model="createForm.email"
                                   @input="validateCreate('email')"
                                   placeholder="user@pedasalami.com"
                                   :class="(createForm.touched.email && createForm.errors.email) ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                   class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold rounded-lg border bg-white text-slate-800 focus:outline-hidden focus:ring-2">
                        </div>
                        <template x-if="createForm.touched.email && createForm.errors.email">
                            <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="createForm.errors.email"></p>
                        </template>
                    </div>

                    <div>
                        <label for="create_role" class="block text-xs font-bold text-slate-700 mb-1">
                            Role <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                <i data-lucide="shield" class="w-4 h-4"></i>
                            </div>
                            <select id="create_role"
                                    name="role"
                                    x-model="createForm.role"
                                    class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] capitalize">
                                @foreach($roles as $role)
                                    <option value="{{ $role->name }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="chevron-down" class="w-4 h-4"></i>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="create_cabang" class="block text-xs font-bold text-slate-700 mb-1">
                            Cabang <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                <i data-lucide="building-2" class="w-4 h-4"></i>
                            </div>
                            <select id="create_cabang"
                                    name="kode_cabang"
                                    x-model="createForm.kode_cabang"
                                    class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                @foreach($cabangs as $cab)
                                    <option value="{{ $cab->kode_cabang }}">{{ $cab->kode_cabang }} - {{ $cab->nama_cabang }}</option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="chevron-down" class="w-4 h-4"></i>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="create_dept" class="block text-xs font-bold text-slate-700 mb-1">
                            Departemen <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                <i data-lucide="briefcase" class="w-4 h-4"></i>
                            </div>
                            <select id="create_dept"
                                    name="kode_dept"
                                    x-model="createForm.kode_dept"
                                    class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                <option value="AKT">AKT - Accounting</option>
                                <option value="MKT">MKT - Marketing</option>
                                <option value="KEU">KEU - Keuangan</option>
                                <option value="GDG">GDG - Gudang</option>
                                <option value="GAF">GAF - General Affair</option>
                                <option value="HRD">HRD - HRD</option>
                                <option value="PRD">PRD - Produksi</option>
                                <option value="UND">UND - Administrator</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="chevron-down" class="w-4 h-4"></i>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="create_regional" class="block text-xs font-bold text-slate-700 mb-1">
                            Regional
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                <i data-lucide="map-pin" class="w-4 h-4"></i>
                            </div>
                            <select id="create_regional"
                                    name="kode_regional"
                                    x-model="createForm.kode_regional"
                                    class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                <option value="">-- Pilih Regional --</option>
                                @foreach($regionals as $reg)
                                    <option value="{{ $reg->kode_regional }}">{{ $reg->kode_regional }} - {{ $reg->nama_regional }}</option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="chevron-down" class="w-4 h-4"></i>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="create_status" class="block text-xs font-bold text-slate-700 mb-1">
                            Status <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                            </div>
                            <select id="create_status"
                                    name="status"
                                    x-model="createForm.status"
                                    class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                <option value="1">Aktif</option>
                                <option value="0">Non-Aktif</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="chevron-down" class="w-4 h-4"></i>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="create_password" class="block text-xs font-bold text-slate-700 mb-1">
                            Password <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                <i data-lucide="lock" class="w-4 h-4"></i>
                            </div>
                            <input type="password"
                                   id="create_password"
                                   name="password"
                                   x-model="createForm.password"
                                   @input="validateCreate('password')"
                                   placeholder="Minimal 8 karakter"
                                   :class="(createForm.touched.password && createForm.errors.password) ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                   class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold rounded-lg border bg-white text-slate-800 focus:outline-hidden focus:ring-2">
                        </div>
                        <template x-if="createForm.touched.password && createForm.errors.password">
                            <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="createForm.errors.password"></p>
                        </template>
                    </div>

                    <div>
                        <label for="create_password_confirmation" class="block text-xs font-bold text-slate-700 mb-1">
                            Konfirmasi Password <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                <i data-lucide="lock" class="w-4 h-4"></i>
                            </div>
                            <input type="password"
                                   id="create_password_confirmation"
                                   name="password_confirmation"
                                   x-model="createForm.password_confirmation"
                                   @input="validateCreate('password_confirmation')"
                                   placeholder="Ulangi password"
                                   :class="(createForm.touched.password_confirmation && createForm.errors.password_confirmation) ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                   class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold rounded-lg border bg-white text-slate-800 focus:outline-hidden focus:ring-2">
                        </div>
                        <template x-if="createForm.touched.password_confirmation && createForm.errors.password_confirmation">
                            <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="createForm.errors.password_confirmation"></p>
                        </template>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                    <button type="button" @click="closeCreateModal()"
                            class="h-[34px] px-4 rounded-lg border border-slate-200 bg-white text-slate-600 text-xs font-bold hover:bg-slate-50 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            :disabled="isCreateSubmitting"
                            style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                            class="h-[34px] px-4 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 disabled:opacity-60 cursor-pointer">
                        <span x-show="!isCreateSubmitting">Simpan User</span>
                        <span x-show="isCreateSubmitting">Menyimpan...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
