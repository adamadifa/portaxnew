<div x-show="isEditModalOpen"
     x-cloak
     style="display: none;"
     class="fixed inset-0 z-50 overflow-y-auto"
     aria-labelledby="modal-edit-perm-title"
     role="dialog"
     aria-modal="true">
    <div @click="bounceEditModal()" class="fixed inset-0 bg-slate-900/55 backdrop-blur-xs"></div>

    <div class="flex min-h-full items-center justify-center p-4" @click.self="bounceEditModal()">
        <div :class="{ 'scale-[1.015] shadow-2xl': isEditBouncing }"
             class="relative w-full max-w-md rounded-xl bg-white shadow-xl border border-slate-200/80 overflow-hidden transition-all duration-150">

            <div class="px-5 py-3.5 border-b border-slate-200/80 flex items-center justify-between bg-white">
                <div class="flex items-center gap-2">
                    <i data-lucide="key-round" class="w-4 h-4" style="color: {{ $themeColor1 }};"></i>
                    <h3 id="modal-edit-perm-title" class="text-sm font-bold text-slate-900">Edit Hak Akses</h3>
                </div>
                <button type="button" @click="closeEditModal()" class="text-slate-400 hover:text-slate-600 cursor-pointer">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <form method="POST" :action="'{{ url('permissions') }}/' + editForm.id" @submit="handleEditSubmit($event)" novalidate class="p-5 space-y-3">
                @csrf
                @method('PUT')
                <input type="hidden" name="_modal" value="edit">
                <input type="hidden" name="id" :value="editForm.id">

                <div>
                    <label for="edit_perm_name" class="block text-xs font-bold text-slate-700 mb-1">
                        Nama Hak Akses <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="key-round" class="w-4 h-4"></i>
                        </div>
                        <input type="text"
                               id="edit_perm_name"
                               name="name"
                               x-model="editForm.name"
                               @input="validateEdit('name')"
                               placeholder="Contoh: users.index"
                               :class="(editForm.touched.name && editForm.errors.name) ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                               class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono rounded-lg border bg-white text-slate-800 focus:outline-hidden focus:ring-2">
                    </div>
                    <template x-if="editForm.touched.name && editForm.errors.name">
                        <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="editForm.errors.name"></p>
                    </template>
                </div>

                <div>
                    <label for="edit_perm_group" class="block text-xs font-bold text-slate-700 mb-1">
                        Kelompok Izin <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="folder" class="w-4 h-4"></i>
                        </div>
                        <select id="edit_perm_group"
                                name="id_permission_group"
                                x-model="editForm.id_permission_group"
                                @change="validateEdit('id_permission_group')"
                                :class="(editForm.touched.id_permission_group && editForm.errors.id_permission_group) ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2">
                            <option value="">-- Pilih Kelompok Izin --</option>
                            @foreach($groups as $group)
                                <option value="{{ $group->id }}">{{ $group->name }}</option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="chevron-down" class="w-4 h-4"></i>
                        </div>
                    </div>
                    <template x-if="editForm.touched.id_permission_group && editForm.errors.id_permission_group">
                        <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1" x-text="editForm.errors.id_permission_group"></p>
                    </template>
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                    <button type="button" @click="closeEditModal()"
                            class="h-[34px] px-4 rounded-lg border border-slate-200 bg-white text-slate-600 text-xs font-bold hover:bg-slate-50 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            :disabled="isEditSubmitting"
                            style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                            class="h-[34px] px-4 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 disabled:opacity-60 cursor-pointer">
                        <span x-show="!isEditSubmitting">Update Hak Akses</span>
                        <span x-show="isEditSubmitting">Menyimpan...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
