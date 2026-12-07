<!-- ================= MODAL EDIT DATA CABANG ================= -->
<div x-show="isEditModalOpen"
     x-cloak
     style="display: none;"
     class="fixed inset-0 z-50 overflow-y-auto"
     aria-labelledby="modal-edit-cabang-title"
     role="dialog"
     aria-modal="true">

    <!-- Static Backdrop (Klik luar hanya memantulkan modal, tidak menutup) -->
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
             class="relative transform overflow-hidden rounded-xl bg-white dark:bg-slate-900 text-left shadow-xl transition-all duration-150 sm:my-6 w-full max-w-2xl border border-slate-200/80 dark:border-slate-800">

            <!-- Clean Modal Header -->
            <div class="px-5 py-3.5 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 border border-slate-200/80 dark:border-slate-800 bg-slate-50 dark:bg-slate-800"
                         style="color: {{ $themeColor1 }};">
                        <i data-lucide="pencil" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h3 id="modal-edit-cabang-title" class="text-sm font-bold text-slate-900 dark:text-white tracking-tight">Edit Data Cabang</h3>
                        <p class="text-[11px] text-slate-400">
                            Perbarui konfigurasi data operasional cabang
                            <span class="font-bold font-mono-num" style="color: {{ $themeColor1 }};" x-text="editForm.kode_cabang"></span>.
                        </p>
                    </div>
                </div>

                <button type="button"
                        @click="closeEditModal()"
                        title="Tutup"
                        class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 flex items-center justify-center transition-colors cursor-pointer shrink-0">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <!-- Modal Form Body -->
            <form id="formEditCabang"
                  method="POST"
                  :action="`{{ url('cabang') }}/${editForm.kode_cabang}`"
                  @submit="handleEditSubmit($event)"
                  novalidate
                  class="p-4 sm:p-5 space-y-3 bg-white dark:bg-slate-900 max-h-[78vh] overflow-y-auto">
                @csrf
                @method('PUT')
                <input type="hidden" name="_modal" value="edit">

                <!-- Seksi 1: Informasi Umum Cabang -->
                <div>
                    <div class="flex items-center gap-1.5 mb-2.5">
                        <i data-lucide="building-2" class="w-3.5 h-3.5" style="color: var(--theme-color-1, #2563eb);"></i>
                        <h4 class="text-xs font-bold text-slate-700 dark:text-slate-200">Informasi Umum Cabang</h4>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 items-start">
                        <!-- Kode Cabang (Readonly) -->
                        <div>
                            <label for="kode_cabang_edit" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                                Kode Cabang (Kunci)
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                    <i data-lucide="lock" class="w-4 h-4"></i>
                                </div>
                                <input type="text"
                                       id="kode_cabang_edit"
                                       name="kode_cabang"
                                       :value="editForm.kode_cabang"
                                       readonly
                                       class="w-full h-[36px] pl-9 pr-3 text-xs font-bold uppercase tracking-wider rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/70 text-slate-500 dark:text-slate-400 cursor-not-allowed focus:outline-hidden">
                            </div>
                        </div>

                        <!-- Nama Cabang -->
                        <div>
                            <label for="nama_cabang_edit" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                                Nama Cabang <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                     :class="(editForm.touched.nama_cabang && editForm.errors.nama_cabang) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="store" class="w-4 h-4"></i>
                                </div>
                                <input type="text"
                                       id="nama_cabang_edit"
                                       name="nama_cabang"
                                       x-model="editForm.nama_cabang"
                                       @input="validateEdit('nama_cabang')"
                                       placeholder="Contoh: Tasikmalaya"
                                       :class="(editForm.touched.nama_cabang && editForm.errors.nama_cabang)
                                           ? 'border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20'
                                           : 'border-slate-200 dark:border-slate-700 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold rounded-lg border bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 transition">
                            </div>
                            <template x-if="editForm.touched.nama_cabang && editForm.errors.nama_cabang">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 dark:text-rose-400 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    <span x-text="editForm.errors.nama_cabang"></span>
                                </p>
                            </template>
                        </div>

                        <!-- Regional -->
                        <div>
                            <label for="kode_regional_edit" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                                Regional <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                     :class="(editForm.touched.kode_regional && editForm.errors.kode_regional) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="map" class="w-4 h-4"></i>
                                </div>
                                <select id="kode_regional_edit"
                                        name="kode_regional"
                                        x-model="editForm.kode_regional"
                                        @change="validateEdit('kode_regional')"
                                        :class="(editForm.touched.kode_regional && editForm.errors.kode_regional)
                                            ? 'border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20'
                                            : 'border-slate-200 dark:border-slate-700 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                        class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 transition">
                                    <option value="">Pilih Regional</option>
                                    @foreach ($regionals as $r)
                                        <option value="{{ $r->kode_regional }}">{{ $r->kode_regional }} - {{ $r->nama_regional }}</option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                    <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                </div>
                            </div>
                            <template x-if="editForm.touched.kode_regional && editForm.errors.kode_regional">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 dark:text-rose-400 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    <span x-text="editForm.errors.kode_regional"></span>
                                </p>
                            </template>
                        </div>

                        <!-- Telepon -->
                        <div>
                            <label for="telepon_cabang_edit" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                                Telepon Cabang <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                     :class="(editForm.touched.telepon_cabang && editForm.errors.telepon_cabang) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="phone" class="w-4 h-4"></i>
                                </div>
                                <input type="text"
                                       id="telepon_cabang_edit"
                                       name="telepon_cabang"
                                       x-model="editForm.telepon_cabang"
                                       @input="validateEdit('telepon_cabang')"
                                       placeholder="08xxxxxxxxxx / 0265xxxx"
                                       :class="(editForm.touched.telepon_cabang && editForm.errors.telepon_cabang)
                                           ? 'border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20'
                                           : 'border-slate-200 dark:border-slate-700 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold rounded-lg border bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 transition">
                            </div>
                            <template x-if="editForm.touched.telepon_cabang && editForm.errors.telepon_cabang">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 dark:text-rose-400 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    <span x-text="editForm.errors.telepon_cabang"></span>
                                </p>
                            </template>
                        </div>

                        <!-- Alamat Cabang -->
                        <div class="sm:col-span-2">
                            <label for="alamat_cabang_edit" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                                Alamat Cabang <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute top-2.5 left-0 pl-2.5 flex items-start pointer-events-none z-10 transition-colors"
                                     :class="(editForm.touched.alamat_cabang && editForm.errors.alamat_cabang) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="map-pinned" class="w-4 h-4"></i>
                                </div>
                                <textarea id="alamat_cabang_edit"
                                          name="alamat_cabang"
                                          rows="2"
                                          x-model="editForm.alamat_cabang"
                                          @input="validateEdit('alamat_cabang')"
                                          placeholder="Alamat lengkap operasional kantor cabang..."
                                          :class="(editForm.touched.alamat_cabang && editForm.errors.alamat_cabang)
                                              ? 'border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20'
                                              : 'border-slate-200 dark:border-slate-700 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                          class="w-full pl-9 pr-3 py-2 text-xs font-semibold rounded-lg border bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 transition resize-none"></textarea>
                            </div>
                            <template x-if="editForm.touched.alamat_cabang && editForm.errors.alamat_cabang">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 dark:text-rose-400 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    <span x-text="editForm.errors.alamat_cabang"></span>
                                </p>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Seksi 2: Lokasi & Operasional -->
                <div class="pt-2 border-t border-slate-100 dark:border-slate-800">
                    <div class="flex items-center gap-1.5 mb-2.5">
                        <i data-lucide="map-pin" class="w-3.5 h-3.5" style="color: var(--theme-color-1, #2563eb);"></i>
                        <h4 class="text-xs font-bold text-slate-700 dark:text-slate-200">Lokasi &amp; Operasional</h4>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 items-start">
                        <!-- Lokasi Koordinat -->
                        <div>
                            <label for="lokasi_cabang_edit" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                                Lokasi (Lat, Long) <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                     :class="(editForm.touched.lokasi_cabang && editForm.errors.lokasi_cabang) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="crosshair" class="w-4 h-4"></i>
                                </div>
                                <input type="text"
                                       id="lokasi_cabang_edit"
                                       name="lokasi_cabang"
                                       x-model="editForm.lokasi_cabang"
                                       @input="validateEdit('lokasi_cabang')"
                                       placeholder="-7.3664, 108.2145"
                                       :class="(editForm.touched.lokasi_cabang && editForm.errors.lokasi_cabang)
                                           ? 'border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20'
                                           : 'border-slate-200 dark:border-slate-700 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 transition">
                            </div>
                            <template x-if="editForm.touched.lokasi_cabang && editForm.errors.lokasi_cabang">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 dark:text-rose-400 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    <span x-text="editForm.errors.lokasi_cabang"></span>
                                </p>
                            </template>
                        </div>

                        <!-- Radius Cabang -->
                        <div>
                            <label for="radius_cabang_edit" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                                Radius Presensi (Meter) <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                     :class="(editForm.touched.radius_cabang && editForm.errors.radius_cabang) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="radar" class="w-4 h-4"></i>
                                </div>
                                <input type="number"
                                       id="radius_cabang_edit"
                                       name="radius_cabang"
                                       x-model="editForm.radius_cabang"
                                       @input="validateEdit('radius_cabang')"
                                       min="1"
                                       placeholder="Contoh: 100"
                                       :class="(editForm.touched.radius_cabang && editForm.errors.radius_cabang)
                                           ? 'border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20'
                                           : 'border-slate-200 dark:border-slate-700 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 transition">
                            </div>
                            <template x-if="editForm.touched.radius_cabang && editForm.errors.radius_cabang">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 dark:text-rose-400 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    <span x-text="editForm.errors.radius_cabang"></span>
                                </p>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Seksi 3: Legalitas & Pengaturan -->
                <div class="pt-2 border-t border-slate-100 dark:border-slate-800">
                    <div class="flex items-center gap-1.5 mb-2.5">
                        <i data-lucide="shield-check" class="w-3.5 h-3.5" style="color: var(--theme-color-1, #2563eb);"></i>
                        <h4 class="text-xs font-bold text-slate-700 dark:text-slate-200">Legalitas &amp; Pengaturan</h4>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 items-start">
                        <!-- Kode PT -->
                        <div>
                            <label for="kode_pt_edit" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                                Kode PT <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                     :class="(editForm.touched.kode_pt && editForm.errors.kode_pt) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="badge-check" class="w-4 h-4"></i>
                                </div>
                                <input type="text"
                                       id="kode_pt_edit"
                                       name="kode_pt"
                                       x-model="editForm.kode_pt"
                                       @input="editForm.kode_pt = editForm.kode_pt.toUpperCase(); validateEdit('kode_pt')"
                                       maxlength="3"
                                       placeholder="Contoh: CRG"
                                       :class="(editForm.touched.kode_pt && editForm.errors.kode_pt)
                                           ? 'border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20'
                                           : 'border-slate-200 dark:border-slate-700 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="w-full h-[36px] pl-9 pr-3 text-xs font-bold uppercase tracking-wider rounded-lg border bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 placeholder:text-slate-400 placeholder:font-medium placeholder:normal-case placeholder:tracking-normal focus:outline-hidden focus:ring-2 transition">
                            </div>
                            <template x-if="editForm.touched.kode_pt && editForm.errors.kode_pt">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 dark:text-rose-400 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    <span x-text="editForm.errors.kode_pt"></span>
                                </p>
                            </template>
                        </div>

                        <!-- Nama PT -->
                        <div>
                            <label for="nama_pt_edit" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                                Nama PT <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                     :class="(editForm.touched.nama_pt && editForm.errors.nama_pt) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="landmark" class="w-4 h-4"></i>
                                </div>
                                <input type="text"
                                       id="nama_pt_edit"
                                       name="nama_pt"
                                       x-model="editForm.nama_pt"
                                       @input="validateEdit('nama_pt')"
                                       placeholder="PT. CAHAYA RIANG GALUNGGUNG"
                                       :class="(editForm.touched.nama_pt && editForm.errors.nama_pt)
                                           ? 'border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20'
                                           : 'border-slate-200 dark:border-slate-700 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold rounded-lg border bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 transition">
                            </div>
                            <template x-if="editForm.touched.nama_pt && editForm.errors.nama_pt">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 dark:text-rose-400 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    <span x-text="editForm.errors.nama_pt"></span>
                                </p>
                            </template>
                        </div>

                        <!-- Domain -->
                        <div>
                            <label for="domain_edit" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                                Domain
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                    <i data-lucide="globe" class="w-4 h-4"></i>
                                </div>
                                <input type="text"
                                       id="domain_edit"
                                       name="domain"
                                       x-model="editForm.domain"
                                       placeholder="domain.portax.site"
                                       class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                            </div>
                        </div>

                        <!-- Urutan -->
                        <div>
                            <label for="urutan_edit" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                                Urutan Tampilan <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                     :class="(editForm.touched.urutan && editForm.errors.urutan) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="list-ordered" class="w-4 h-4"></i>
                                </div>
                                <input type="number"
                                       id="urutan_edit"
                                       name="urutan"
                                       x-model="editForm.urutan"
                                       @input="validateEdit('urutan')"
                                       min="1"
                                       placeholder="1"
                                       :class="(editForm.touched.urutan && editForm.errors.urutan)
                                           ? 'border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20'
                                           : 'border-slate-200 dark:border-slate-700 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 transition">
                            </div>
                            <template x-if="editForm.touched.urutan && editForm.errors.urutan">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 dark:text-rose-400 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    <span x-text="editForm.errors.urutan"></span>
                                </p>
                            </template>
                        </div>

                        <!-- Warna Marker -->
                        <div class="sm:col-span-2">
                            <label for="color_marker_edit" class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1">
                                Warna Marker Peta
                            </label>
                            <div class="relative flex items-center gap-2.5 h-[36px] pl-9 pr-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400">
                                    <i data-lucide="palette" class="w-4 h-4"></i>
                                </div>
                                <input type="color"
                                       id="color_marker_edit"
                                       name="color_marker"
                                       x-model="editForm.color_marker"
                                       class="h-6 w-10 p-0.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-md cursor-pointer shrink-0">
                                <span class="text-xs font-mono-num font-bold text-slate-600 dark:text-slate-300" x-text="editForm.color_marker"></span>
                                <span class="text-[11px] text-slate-400 truncate">Aksen warna cabang pada visualisasi peta.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Actions Footer (Right-Aligned) -->
                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100 dark:border-slate-800">
                    <button type="button"
                            @click="closeEditModal()"
                            class="btnCancelModal h-[34px] px-4 rounded-lg border border-slate-200 dark:border-slate-800 text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition cursor-pointer">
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
