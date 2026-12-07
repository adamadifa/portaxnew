<!-- ================= MODAL TAMBAH USER BARU (REAL-TIME VALIDATION) ================= -->
<div x-show="isCreateModalOpen" 
     x-cloak
     style="display: none;"
     class="fixed inset-0 z-50 overflow-y-auto" 
     aria-labelledby="modal-create-title" 
     role="dialog" 
     aria-modal="true">
    
    <!-- Backdrop Blur Overlay -->
    <div x-show="isCreateModalOpen"
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="closeCreateModal()"
         class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"></div>

    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
        <div x-show="isCreateModalOpen"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             @click.away="closeCreateModal()"
             @keydown.escape.window="closeCreateModal()"
             class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl border border-slate-100">
            
            <!-- Modal Header -->
            <div class="px-6 py-4 sm:px-7 sm:py-4.5 border-b border-slate-100 flex items-start justify-between gap-4 bg-white">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-100/80 shadow-2xs">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                            <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                            <path d="M16 11h6m-3 -3v6" />
                        </svg>
                    </div>
                    <div>
                        <h3 id="modal-create-title" class="text-base sm:text-lg font-bold text-slate-900 tracking-tight">Tambah User Baru</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Lengkapi data kredensial, email, hak akses, dan kata sandi pengguna.</p>
                    </div>
                </div>

                <!-- Close Button X -->
                <button type="button" 
                        @click="closeCreateModal()"
                        class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-400 hover:text-slate-600 flex items-center justify-center transition-colors cursor-pointer shrink-0">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M18 6l-12 12" />
                        <path d="M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Modal Form Body -->
            <form method="POST" action="{{ route('users.store') }}" @submit="handleCreateSubmit($event)" novalidate class="px-6 pt-4 pb-6 sm:px-7 sm:pt-4.5 sm:pb-7 space-y-4 bg-white">
                @csrf
                <input type="hidden" name="_modal" value="create">

                <!-- 1. Nama Lengkap -->
                <div>
                    <fieldset class="group border rounded-xl px-3.5 pb-2 pt-0.5 transition-all bg-white"
                              :class="(createForm.touched.name && createForm.errors.name) ? 'border-rose-500 focus-within:border-rose-600' : 'border-slate-200 focus-within:border-blue-600'">
                        <legend class="text-xs font-semibold px-1.5 transition-colors"
                                :class="(createForm.touched.name && createForm.errors.name) ? 'text-rose-500' : 'text-slate-600 group-focus-within:text-blue-600'">
                            Nama Lengkap <span class="text-rose-500">*</span>
                        </legend>
                        <div class="flex items-center gap-2.5 mt-0.5">
                            <svg class="w-4 h-4 shrink-0 transition-colors"
                                 :class="(createForm.touched.name && createForm.errors.name) ? 'text-rose-500' : 'text-slate-400 group-focus-within:text-blue-500'"
                                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                            </svg>
                            <input type="text" 
                                   id="create_name" 
                                   name="name" 
                                   x-model="createForm.name"
                                   @input="validateCreate('name')"
                                   @blur="validateCreate('name')"
                                   required 
                                   placeholder="Contoh: Ahmad Fauzi"
                                   class="w-full text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 bg-transparent border-0 p-0 focus:outline-none focus:ring-0 font-medium leading-relaxed">
                        </div>
                    </fieldset>

                    <!-- Real-time Error Message -->
                    <template x-if="createForm.touched.name && createForm.errors.name">
                        <p class="text-xs text-rose-500 font-medium mt-1.5 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 shrink-0 text-rose-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M12 9v2m0 4v.01" />
                                <path d="M12 3c7.2 0 9 1.8 9 9s-1.8 9 -9 9s-9 -1.8 -9 -9s1.8 -9 9 -9z" />
                            </svg>
                            <span x-text="createForm.errors.name"></span>
                        </p>
                    </template>
                </div>

                <!-- 2. Alamat Email -->
                <div>
                    <fieldset class="group border rounded-xl px-3.5 pb-2 pt-0.5 transition-all bg-white"
                              :class="(createForm.touched.email && createForm.errors.email) ? 'border-rose-500 focus-within:border-rose-600' : 'border-slate-200 focus-within:border-blue-600'">
                        <legend class="text-xs font-semibold px-1.5 transition-colors"
                                :class="(createForm.touched.email && createForm.errors.email) ? 'text-rose-500' : 'text-slate-600 group-focus-within:text-blue-600'">
                            Alamat Email <span class="text-rose-500">*</span>
                        </legend>
                        <div class="flex items-center gap-2.5 mt-0.5">
                            <svg class="w-4 h-4 shrink-0 transition-colors"
                                 :class="(createForm.touched.email && createForm.errors.email) ? 'text-rose-500' : 'text-slate-400 group-focus-within:text-blue-500'"
                                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z" />
                                <path d="M3 7l9 6l9 -6" />
                            </svg>
                            <input type="email" 
                                   id="create_email" 
                                   name="email" 
                                   x-model="createForm.email"
                                   @input="validateCreate('email')"
                                   @blur="validateCreate('email')"
                                   required 
                                   placeholder="Contoh: fauzi@pacific.id"
                                   class="w-full text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 bg-transparent border-0 p-0 focus:outline-none focus:ring-0 font-medium leading-relaxed">
                        </div>
                    </fieldset>

                    <!-- Real-time Error Message -->
                    <template x-if="createForm.touched.email && createForm.errors.email">
                        <p class="text-xs text-rose-500 font-medium mt-1.5 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 shrink-0 text-rose-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M12 9v2m0 4v.01" />
                                <path d="M12 3c7.2 0 9 1.8 9 9s-1.8 9 -9 9s-9 -1.8 -9 -9s1.8 -9 9 -9z" />
                            </svg>
                            <span x-text="createForm.errors.email"></span>
                        </p>
                    </template>
                    <p x-show="!(createForm.touched.email && createForm.errors.email)" class="text-[11px] text-slate-400 mt-1">Gunakan alamat email aktif yang akan digunakan sebagai akun login</p>
                </div>

                <!-- 3. Password & Konfirmasi Password (Grid 2 Cols) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Password -->
                    <div>
                        <fieldset class="group border rounded-xl px-3.5 pb-2 pt-0.5 transition-all bg-white"
                                  :class="(createForm.touched.password && createForm.errors.password) ? 'border-rose-500 focus-within:border-rose-600' : 'border-slate-200 focus-within:border-blue-600'">
                            <legend class="text-xs font-semibold px-1.5 transition-colors"
                                    :class="(createForm.touched.password && createForm.errors.password) ? 'text-rose-500' : 'text-slate-600 group-focus-within:text-blue-600'">
                                Password <span class="text-rose-500">*</span>
                            </legend>
                            <div class="flex items-center gap-2.5 mt-0.5">
                                <svg class="w-4 h-4 shrink-0 transition-colors"
                                     :class="(createForm.touched.password && createForm.errors.password) ? 'text-rose-500' : 'text-slate-400 group-focus-within:text-blue-500'"
                                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M5 13a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2v-6z" />
                                    <path d="M11 16a1 1 0 1 0 2 0a1 1 0 0 0 -2 0" />
                                    <path d="M8 11v-4a4 4 0 1 1 8 0v4" />
                                </svg>
                                <input :type="createForm.showPassword ? 'text' : 'password'" 
                                       id="create_password" 
                                       name="password" 
                                       x-model="createForm.password"
                                       @input="validateCreate('password')"
                                       @blur="validateCreate('password')"
                                       required 
                                       placeholder="Min. 8 karakter"
                                       class="w-full text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 bg-transparent border-0 p-0 focus:outline-none focus:ring-0 font-medium leading-relaxed">
                                <button type="button" 
                                        @click="createForm.showPassword = !createForm.showPassword"
                                        class="text-slate-400 hover:text-slate-600 transition-colors focus:outline-none cursor-pointer">
                                    <svg x-show="!createForm.showPassword" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                        <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                                    </svg>
                                    <svg x-show="createForm.showPassword" x-cloak class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M10.585 10.587a2 2 0 0 0 2.829 2.828" />
                                        <path d="M16.681 16.673a8.717 8.717 0 0 1 -4.681 1.327c-3.6 0 -6.6 -2 -9 -6c1.272 -2.12 2.712 -3.678 4.32 -4.674m2.86 -1.146a9.055 9.055 0 0 1 1.82 -.18c3.6 0 6.6 2 9 6c-.666 1.11 -1.379 2.067 -2.138 2.87" />
                                        <path d="M3 3l18 18" />
                                    </svg>
                                </button>
                            </div>
                        </fieldset>

                        <!-- Real-time Error Message -->
                        <template x-if="createForm.touched.password && createForm.errors.password">
                            <p class="text-xs text-rose-500 font-medium mt-1.5 flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 shrink-0 text-rose-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M12 9v2m0 4v.01" />
                                    <path d="M12 3c7.2 0 9 1.8 9 9s-1.8 9 -9 9s-9 -1.8 -9 -9s1.8 -9 9 -9z" />
                                </svg>
                                <span x-text="createForm.errors.password"></span>
                            </p>
                        </template>
                    </div>

                    <!-- Konfirmasi Password -->
                    <div>
                        <fieldset class="group border rounded-xl px-3.5 pb-2 pt-0.5 transition-all bg-white"
                                  :class="(createForm.touched.password_confirmation && createForm.errors.password_confirmation) ? 'border-rose-500 focus-within:border-rose-600' : 'border-slate-200 focus-within:border-blue-600'">
                            <legend class="text-xs font-semibold px-1.5 transition-colors"
                                    :class="(createForm.touched.password_confirmation && createForm.errors.password_confirmation) ? 'text-rose-500' : 'text-slate-600 group-focus-within:text-blue-600'">
                                Konfirmasi Password <span class="text-rose-500">*</span>
                            </legend>
                            <div class="flex items-center gap-2.5 mt-0.5">
                                <svg class="w-4 h-4 shrink-0 transition-colors"
                                     :class="(createForm.touched.password_confirmation && createForm.errors.password_confirmation) ? 'text-rose-500' : 'text-slate-400 group-focus-within:text-blue-500'"
                                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M5 13a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2v-6z" />
                                    <path d="M9 16l2 2l4 -4" />
                                    <path d="M8 11v-4a4 4 0 1 1 8 0v4" />
                                </svg>
                                <input :type="createForm.showPasswordConfirmation ? 'text' : 'password'" 
                                       id="create_password_confirmation" 
                                       name="password_confirmation" 
                                       x-model="createForm.password_confirmation"
                                       @input="validateCreate('password_confirmation')"
                                       @blur="validateCreate('password_confirmation')"
                                       required 
                                       placeholder="Ulangi password"
                                       class="w-full text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 bg-transparent border-0 p-0 focus:outline-none focus:ring-0 font-medium leading-relaxed">
                                <button type="button" 
                                        @click="createForm.showPasswordConfirmation = !createForm.showPasswordConfirmation"
                                        class="text-slate-400 hover:text-slate-600 transition-colors focus:outline-none cursor-pointer">
                                    <svg x-show="!createForm.showPasswordConfirmation" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                        <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                                    </svg>
                                    <svg x-show="createForm.showPasswordConfirmation" x-cloak class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M10.585 10.587a2 2 0 0 0 2.829 2.828" />
                                        <path d="M16.681 16.673a8.717 8.717 0 0 1 -4.681 1.327c-3.6 0 -6.6 -2 -9 -6c1.272 -2.12 2.712 -3.678 4.32 -4.674m2.86 -1.146a9.055 9.055 0 0 1 1.82 -.18c3.6 0 6.6 2 9 6c-.666 1.11 -1.379 2.067 -2.138 2.87" />
                                        <path d="M3 3l18 18" />
                                    </svg>
                                </button>
                            </div>
                        </fieldset>

                        <!-- Real-time Error Message -->
                        <template x-if="createForm.touched.password_confirmation && createForm.errors.password_confirmation">
                            <p class="text-xs text-rose-500 font-medium mt-1.5 flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 shrink-0 text-rose-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M12 9v2m0 4v.01" />
                                    <path d="M12 3c7.2 0 9 1.8 9 9s-1.8 9 -9 9s-9 -1.8 -9 -9s1.8 -9 9 -9z" />
                                </svg>
                                <span x-text="createForm.errors.password_confirmation"></span>
                            </p>
                        </template>
                    </div>
                </div>

                <!-- 4. Role / Hak Akses -->
                <div>
                    <fieldset class="group border border-slate-200 focus-within:border-blue-600 rounded-xl px-3.5 pb-2 pt-0.5 transition-all bg-white relative">
                        <legend class="text-xs font-semibold text-slate-600 group-focus-within:text-blue-600 px-1.5 transition-colors">Role / Hak Akses <span class="text-rose-500">*</span></legend>
                        <div class="flex items-center gap-2.5 mt-0.5">
                            <svg class="w-4 h-4 text-slate-400 group-focus-within:text-blue-500 shrink-0 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3" />
                            </svg>
                            <div class="relative w-full flex items-center">
                                <select name="role" x-model="createForm.role" class="w-full text-xs sm:text-sm font-semibold text-slate-700 bg-transparent bg-none border-0 p-0 pr-6 focus:outline-none focus:ring-0 appearance-none cursor-pointer [background-image:none]">
                                    @foreach($roles as $role)
                                        <option value="{{ $role->name }}">{{ ucwords(str_replace('-', ' ', $role->name)) }}</option>
                                    @endforeach
                                </select>
                                <span class="absolute inset-y-0 right-0 flex items-center pointer-events-none text-slate-400 group-focus-within:text-blue-500 transition-colors">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M6 9l6 6l6 -6" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </fieldset>
                    <p class="text-[11px] text-slate-400 mt-1">Tingkat hak akses otorisasi menu dan modul dalam aplikasi</p>
                </div>

                <!-- 5. Status Akun Aktif (Toggle Card) -->
                <div class="border border-slate-200/90 rounded-2xl p-4 flex items-center justify-between hover:bg-slate-50/50 transition-colors">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 border border-emerald-100">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M9 12l2 2l4 -4" />
                                <path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3" />
                            </svg>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-slate-800">Status Akun Aktif</div>
                            <p class="text-[11px] text-slate-400 mt-0.5">Pengguna dapat langsung login dan beraktivitas di sistem</p>
                        </div>
                    </div>

                    <!-- Alpine Toggle Switch -->
                    <button type="button" 
                            @click="createForm.status = !createForm.status"
                            :class="createForm.status ? 'bg-blue-600' : 'bg-slate-200'"
                            class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none">
                        <span :class="createForm.status ? 'translate-x-5' : 'translate-x-0'"
                              class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-md ring-0 transition duration-200 ease-in-out"></span>
                    </button>
                    <input type="hidden" name="status" :value="createForm.status ? '1' : '0'">
                </div>

                <!-- Modal Actions Footer -->
                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" 
                            @click="closeCreateModal()"
                            class="px-5 py-2.5 text-xs sm:text-sm font-bold text-slate-600 hover:text-slate-800 hover:bg-slate-100 rounded-xl transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" 
                            class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-xs sm:text-sm font-bold rounded-xl shadow-md shadow-blue-500/20 transition-all cursor-pointer flex items-center gap-2">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M5 12l5 5l10 -10" />
                        </svg>
                        <span>Simpan User</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
