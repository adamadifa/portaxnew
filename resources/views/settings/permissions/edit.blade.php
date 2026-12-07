<!-- ================= MODAL EDIT DATA HAK AKSES (REAL-TIME VALIDATION) ================= -->
<div x-show="isEditModalOpen" 
     x-cloak
     style="display: none;"
     class="fixed inset-0 z-50 overflow-y-auto" 
     aria-labelledby="modal-edit-perm-title" 
     role="dialog" 
     aria-modal="true">
    
    <!-- Backdrop Blur Overlay -->
    <div x-show="isEditModalOpen"
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="closeEditModal()"
         class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"></div>

    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
        <div x-show="isEditModalOpen"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             @click.away="closeEditModal()"
             @keydown.escape.window="closeEditModal()"
             class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-slate-100">
            
            <!-- Modal Header -->
            <div class="px-6 py-4 sm:px-7 sm:py-4.5 border-b border-slate-100 flex items-start justify-between gap-4 bg-white">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-100/80 shadow-2xs">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M4 20h4l10.5 -10.5a2.828 2.828 0 1 0 -4 -4l-10.5 10.5v4" />
                            <path d="M13.5 6.5l4 4" />
                        </svg>
                    </div>
                    <div>
                        <h3 id="modal-edit-perm-title" class="text-base sm:text-lg font-bold text-slate-900 tracking-tight">Edit Hak Akses</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Perbarui nama izin akses atau ubah kelompok kategorinya.</p>
                    </div>
                </div>

                <!-- Close Button X -->
                <button type="button" 
                        @click="closeEditModal()"
                        class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-400 hover:text-slate-600 flex items-center justify-center transition-colors cursor-pointer shrink-0">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M18 6l-12 12" />
                        <path d="M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Modal Form Body -->
            <form method="POST" :action="'{{ url('permissions') }}/' + editForm.id" @submit="handleEditSubmit($event)" novalidate class="px-6 pt-4 pb-6 sm:px-7 sm:pt-4.5 sm:pb-7 space-y-4 bg-white">
                @csrf
                @method('PUT')
                <input type="hidden" name="_modal" value="edit">

                <!-- 1. Nama Hak Akses (Permission Name) -->
                <div>
                    <fieldset class="group border rounded-xl px-3.5 pb-2 pt-0.5 transition-all bg-white"
                              :class="(editForm.touched.name && editForm.errors.name) ? 'border-rose-500 focus-within:border-rose-600' : 'border-slate-200 focus-within:border-blue-600'">
                        <legend class="text-xs font-semibold px-1.5 transition-colors"
                                :class="(editForm.touched.name && editForm.errors.name) ? 'text-rose-500' : 'text-slate-600 group-focus-within:text-blue-600'">
                            Nama Hak Akses <span class="text-rose-500">*</span>
                        </legend>
                        <div class="flex items-center gap-2.5 mt-0.5">
                            <svg class="w-4 h-4 shrink-0 transition-colors"
                                 :class="(editForm.touched.name && editForm.errors.name) ? 'text-rose-500' : 'text-slate-400 group-focus-within:text-blue-500'"
                                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3" />
                            </svg>
                            <input type="text" 
                                   id="edit_perm_name" 
                                   name="name" 
                                   x-model="editForm.name"
                                   @input="validateEdit('name')"
                                   @blur="validateEdit('name')"
                                   required 
                                   placeholder="Contoh: users.index / salesman.create"
                                   class="w-full text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 bg-transparent border-0 p-0 focus:outline-none focus:ring-0 font-medium leading-relaxed">
                        </div>
                    </fieldset>

                    <!-- Real-time Error Message -->
                    <template x-if="editForm.touched.name && editForm.errors.name">
                        <p class="text-xs text-rose-500 font-medium mt-1.5 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 shrink-0 text-rose-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M12 9v2m0 4v.01" />
                                <path d="M12 3c7.2 0 9 1.8 9 9s-1.8 9 -9 9s-9 -1.8 -9 -9s1.8 -9 9 -9z" />
                            </svg>
                            <span x-text="editForm.errors.name"></span>
                        </p>
                    </template>
                </div>

                <!-- 2. Kelompok Izin (Permission Group Dropdown) -->
                <div>
                    <fieldset class="group border rounded-xl px-3.5 pb-2 pt-0.5 transition-all bg-white relative"
                              :class="(editForm.touched.id_permission_group && editForm.errors.id_permission_group) ? 'border-rose-500 focus-within:border-rose-600' : 'border-slate-200 focus-within:border-blue-600'">
                        <legend class="text-xs font-semibold px-1.5 transition-colors"
                                :class="(editForm.touched.id_permission_group && editForm.errors.id_permission_group) ? 'text-rose-500' : 'text-slate-600 group-focus-within:text-blue-600'">
                            Kelompok Izin <span class="text-rose-500">*</span>
                        </legend>
                        <div class="flex items-center gap-2.5 mt-0.5">
                            <svg class="w-4 h-4 shrink-0 transition-colors"
                                 :class="(editForm.touched.id_permission_group && editForm.errors.id_permission_group) ? 'text-rose-500' : 'text-slate-400 group-focus-within:text-blue-500'"
                                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M5 4h4l3 3h7a2 2 0 0 1 2 2v8a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-11a2 2 0 0 1 2 -2" />
                            </svg>
                            <div class="relative w-full flex items-center">
                                <select id="edit_perm_group"
                                        name="id_permission_group" 
                                        x-model="editForm.id_permission_group"
                                        @change="validateEdit('id_permission_group')"
                                        class="w-full text-xs sm:text-sm font-semibold text-slate-700 bg-transparent bg-none border-0 p-0 pr-6 focus:outline-none focus:ring-0 appearance-none cursor-pointer [background-image:none]">
                                    <option value="">-- Pilih Kelompok Izin --</option>
                                    @foreach($groups as $group)
                                        <option value="{{ $group->id }}">{{ $group->name }}</option>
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

                    <!-- Real-time Error Message -->
                    <template x-if="editForm.touched.id_permission_group && editForm.errors.id_permission_group">
                        <p class="text-xs text-rose-500 font-medium mt-1.5 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 shrink-0 text-rose-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M12 9v2m0 4v.01" />
                                <path d="M12 3c7.2 0 9 1.8 9 9s-1.8 9 -9 9s-9 -1.8 -9 -9s1.8 -9 9 -9z" />
                            </svg>
                            <span x-text="editForm.errors.id_permission_group"></span>
                        </p>
                    </template>
                </div>

                <!-- Modal Actions Footer -->
                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" 
                            @click="closeEditModal()"
                            class="px-5 py-2.5 text-xs sm:text-sm font-bold text-slate-600 hover:text-slate-800 hover:bg-slate-100 rounded-xl transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" 
                            class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-xs sm:text-sm font-bold rounded-xl shadow-md shadow-blue-500/20 transition-all cursor-pointer flex items-center gap-2">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M5 12l5 5l10 -10" />
                        </svg>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
