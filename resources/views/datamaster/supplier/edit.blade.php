<!-- ================= MODAL EDIT SUPPLIER MARKETING ================= -->
<div x-show="isEditModalOpen"
     x-cloak
     style="display: none;"
     class="fixed inset-0 z-50 overflow-y-auto"
     aria-labelledby="modal-edit-supplier-title"
     role="dialog"
     aria-modal="true">

    <!-- Static Backdrop -->
    <div x-show="isEditModalOpen"
         x-transition:enter="ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="bounceEditModal()"
         class="fixed inset-0 bg-slate-900/55 backdrop-blur-xs transition-opacity"></div>

    <div class="flex min-h-full items-center justify-center p-4" @click.self="bounceEditModal()">
        <div x-show="isEditModalOpen"
             x-transition:enter="ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-3 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-3 sm:scale-95"
             :class="{ 'scale-[1.015] shadow-2xl': editBouncing }"
             class="relative transform overflow-hidden rounded-xl bg-white text-left shadow-xl transition-all duration-150 sm:my-6 w-full max-w-xl border border-slate-200/80">

            <!-- Clean Modal Header -->
            <div class="px-5 py-3.5 bg-white border-b border-slate-200/80 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 border border-slate-200/80 bg-slate-50"
                         style="color: {{ $themeColor1 }};">
                        <i data-lucide="pencil" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h3 id="modal-edit-supplier-title" class="text-sm font-bold text-slate-900 tracking-tight">Edit Supplier Marketing</h3>
                        <p class="text-[11px] text-slate-400">
                            Perbarui data supplier
                            <span class="font-bold font-mono-num" style="color: {{ $themeColor1 }};" x-text="editForm.kode_supplier"></span>.
                        </p>
                    </div>
                </div>

                <button type="button"
                        @click="closeEditModal()"
                        title="Tutup"
                        class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-400 hover:text-slate-600 flex items-center justify-center transition-colors cursor-pointer shrink-0">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <!-- Modal Form Body -->
            <form id="formEditSupplier"
                  method="POST"
                  :action="`{{ url('supplier') }}/${editForm.kode_supplier}`"
                  @submit="handleEditSubmit($event)"
                  novalidate
                  class="p-4 sm:p-5 space-y-3 bg-white max-h-[78vh] overflow-y-auto">
                @csrf
                @method('PUT')
                <input type="hidden" name="_modal" value="edit">

                <div>
                    <div class="flex items-center gap-1.5 mb-2.5">
                        <i data-lucide="building-2" class="w-3.5 h-3.5" style="color: var(--theme-color-1, #2563eb);"></i>
                        <h4 class="text-xs font-bold text-slate-700">Informasi Supplier</h4>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 items-start">
                        <!-- Kode Supplier (Readonly) -->
                        <div>
                            <label for="kode_supplier_edit" class="block text-xs font-bold text-slate-700 mb-1">
                                Kode Supplier
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                    <i data-lucide="lock" class="w-4 h-4"></i>
                                </div>
                                <input type="text"
                                       id="kode_supplier_edit"
                                       name="kode_supplier"
                                       :value="editForm.kode_supplier"
                                       readonly
                                       class="w-full h-[36px] pl-9 pr-3 text-xs font-bold uppercase tracking-wider rounded-lg border border-slate-200 bg-slate-50 text-slate-500 cursor-not-allowed focus:outline-hidden">
                            </div>
                        </div>

                        <!-- Nama Supplier -->
                        <div>
                            <label for="nama_supplier_edit" class="block text-xs font-bold text-slate-700 mb-1">
                                Nama Supplier <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                     :class="(editForm.touched.nama_supplier && editForm.errors.nama_supplier) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="store" class="w-4 h-4"></i>
                                </div>
                                <input type="text"
                                       id="nama_supplier_edit"
                                       name="nama_supplier"
                                       x-model="editForm.nama_supplier"
                                       @input="validateEdit('nama_supplier')"
                                       maxlength="100"
                                       placeholder="Nama supplier"
                                       :class="(editForm.touched.nama_supplier && editForm.errors.nama_supplier)
                                           ? 'border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20'
                                           : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold rounded-lg border bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 transition">
                            </div>
                            <template x-if="editForm.touched.nama_supplier && editForm.errors.nama_supplier">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    <span x-text="editForm.errors.nama_supplier"></span>
                                </p>
                            </template>
                        </div>

                        <!-- Contact Person -->
                        <div>
                            <label for="contact_person_edit" class="block text-xs font-bold text-slate-700 mb-1">
                                Contact Person
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                    <i data-lucide="user" class="w-4 h-4"></i>
                                </div>
                                <input type="text"
                                       id="contact_person_edit"
                                       name="contact_person"
                                       x-model="editForm.contact_person"
                                       maxlength="100"
                                       placeholder="Nama PIC"
                                       class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                            </div>
                        </div>

                        <!-- No HP -->
                        <div>
                            <label for="no_hp_supplier_edit" class="block text-xs font-bold text-slate-700 mb-1">
                                No. HP / Telepon
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                    <i data-lucide="phone" class="w-4 h-4"></i>
                                </div>
                                <input type="text"
                                       id="no_hp_supplier_edit"
                                       name="no_hp_supplier"
                                       x-model="editForm.no_hp_supplier"
                                       maxlength="100"
                                       placeholder="08xxxxxxxxxx"
                                       class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                            </div>
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email_supplier_edit" class="block text-xs font-bold text-slate-700 mb-1">
                                Email Supplier
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                     :class="(editForm.touched.email_supplier && editForm.errors.email_supplier) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="mail" class="w-4 h-4"></i>
                                </div>
                                <input type="email"
                                       id="email_supplier_edit"
                                       name="email_supplier"
                                       x-model="editForm.email_supplier"
                                       @input="validateEdit('email_supplier')"
                                       placeholder="email@supplier.com"
                                       :class="(editForm.touched.email_supplier && editForm.errors.email_supplier)
                                           ? 'border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20'
                                           : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold rounded-lg border bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 transition">
                            </div>
                            <template x-if="editForm.touched.email_supplier && editForm.errors.email_supplier">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    <span x-text="editForm.errors.email_supplier"></span>
                                </p>
                            </template>
                        </div>

                        <!-- No Rekening -->
                        <div>
                            <label for="no_rekening_supplier_edit" class="block text-xs font-bold text-slate-700 mb-1">
                                No. Rekening
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                    <i data-lucide="credit-card" class="w-4 h-4"></i>
                                </div>
                                <input type="text"
                                       id="no_rekening_supplier_edit"
                                       name="no_rekening_supplier"
                                       x-model="editForm.no_rekening_supplier"
                                       maxlength="30"
                                       placeholder="Nomor rekening bank"
                                       class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                            </div>
                        </div>

                        <!-- Alamat -->
                        <div class="sm:col-span-2">
                            <label for="alamat_supplier_edit" class="block text-xs font-bold text-slate-700 mb-1">
                                Alamat Supplier
                            </label>
                            <div class="relative">
                                <div class="absolute top-2.5 left-0 pl-2.5 flex items-start pointer-events-none text-slate-400 z-10">
                                    <i data-lucide="map-pinned" class="w-4 h-4"></i>
                                </div>
                                <textarea id="alamat_supplier_edit"
                                          name="alamat_supplier"
                                          rows="2"
                                          x-model="editForm.alamat_supplier"
                                          placeholder="Alamat lengkap supplier..."
                                          class="w-full pl-9 pr-3 py-2 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition resize-none"></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Actions Footer (Right-Aligned) -->
                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button"
                            @click="closeEditModal()"
                            class="btnCancelModal h-[34px] px-4 rounded-lg border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            :disabled="isSubmittingEdit"
                            :class="{ 'opacity-75 cursor-not-allowed pointer-events-none': isSubmittingEdit }"
                            style="background: linear-gradient(135deg, var(--theme-color-1, #2563eb), var(--theme-color-2, #1d4ed8));"
                            class="h-[34px] px-4 rounded-lg text-white text-xs font-bold transition shadow-xs hover:opacity-90 flex items-center gap-1.5 cursor-pointer">
                        <template x-if="!isSubmittingEdit">
                            <span class="inline-flex items-center gap-1.5">
                                <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                <span>Simpan Perubahan</span>
                            </span>
                        </template>
                        <template x-if="isSubmittingEdit">
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="animate-spin h-3.5 w-3.5 text-white shrink-0 inline-block" viewBox="0 0 24 24" fill="none">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                </svg>
                                <span>Menyimpan...</span>
                            </span>
                        </template>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
