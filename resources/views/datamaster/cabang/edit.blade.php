<!-- ================= MODAL EDIT DATA CABANG ================= -->
<div x-show="isEditModalOpen" 
     x-cloak
     style="display: none;"
     class="fixed inset-0 z-50 overflow-y-auto" 
     aria-labelledby="modal-edit-cabang-title" 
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
             class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl border border-slate-100">
            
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
                        <h3 id="modal-edit-cabang-title" class="text-base sm:text-lg font-bold text-slate-900 tracking-tight">Edit Data Cabang</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Perbarui konfigurasi data operasional cabang <span class="font-bold text-blue-600" x-text="editForm.kode_cabang"></span>.</p>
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
            <form method="POST" :action="`{{ url('cabang') }}/${editForm.kode_cabang}`" @submit="handleEditSubmit($event)" novalidate class="px-6 pt-4 pb-6 sm:px-7 sm:pt-4.5 sm:pb-7 space-y-4 bg-white max-h-[75vh] overflow-y-auto">
                @csrf
                @method('PUT')
                <input type="hidden" name="_modal" value="edit">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <!-- 1. Kode Cabang (Readonly) -->
                    <div>
                        <fieldset class="group border border-slate-200 rounded-xl px-3.5 pb-2 pt-0.5 transition-all bg-slate-50/80">
                            <legend class="text-xs font-semibold px-1.5 text-slate-500">Kode Cabang (Kunci)</legend>
                            <input type="text" 
                                   name="kode_cabang" 
                                   :value="editForm.kode_cabang"
                                   readonly
                                   class="w-full text-xs sm:text-sm text-slate-500 bg-transparent border-0 p-0 focus:outline-none focus:ring-0 font-bold uppercase tracking-wider cursor-not-allowed">
                        </fieldset>
                    </div>

                    <!-- 2. Nama Cabang -->
                    <div>
                        <fieldset class="group border rounded-xl px-3.5 pb-2 pt-0.5 transition-all bg-white"
                                  :class="(editForm.touched.nama_cabang && editForm.errors.nama_cabang) ? 'border-rose-500 focus-within:border-rose-600' : 'border-slate-200 focus-within:border-blue-600'">
                            <legend class="text-xs font-semibold px-1.5 transition-colors"
                                    :class="(editForm.touched.nama_cabang && editForm.errors.nama_cabang) ? 'text-rose-500' : 'text-slate-600 group-focus-within:text-blue-600'">
                                Nama Cabang <span class="text-rose-500">*</span>
                            </legend>
                            <input type="text" 
                                   id="edit_nama_cabang"
                                   name="nama_cabang" 
                                   x-model="editForm.nama_cabang"
                                   @input="validateEdit('nama_cabang')"
                                   @blur="validateEdit('nama_cabang')"
                                   placeholder="Contoh: Tasikmalaya"
                                   class="w-full text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 bg-transparent border-0 p-0 focus:outline-none focus:ring-0 font-medium">
                        </fieldset>
                        <template x-if="editForm.touched.nama_cabang && editForm.errors.nama_cabang">
                            <p class="text-xs text-rose-500 font-medium mt-1" x-text="editForm.errors.nama_cabang"></p>
                        </template>
                    </div>

                    <!-- 3. Alamat Cabang (Full Width) -->
                    <div class="sm:col-span-2">
                        <fieldset class="group border rounded-xl px-3.5 pb-2 pt-0.5 transition-all bg-white"
                                  :class="(editForm.touched.alamat_cabang && editForm.errors.alamat_cabang) ? 'border-rose-500 focus-within:border-rose-600' : 'border-slate-200 focus-within:border-blue-600'">
                            <legend class="text-xs font-semibold px-1.5 transition-colors"
                                    :class="(editForm.touched.alamat_cabang && editForm.errors.alamat_cabang) ? 'text-rose-500' : 'text-slate-600 group-focus-within:text-blue-600'">
                                Alamat Cabang <span class="text-rose-500">*</span>
                            </legend>
                            <textarea name="alamat_cabang" 
                                      rows="2"
                                      x-model="editForm.alamat_cabang"
                                      @input="validateEdit('alamat_cabang')"
                                      @blur="validateEdit('alamat_cabang')"
                                      placeholder="Alamat lengkap operasional kantor cabang..."
                                      class="w-full text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 bg-transparent border-0 p-0 focus:outline-none focus:ring-0 font-medium resize-none"></textarea>
                        </fieldset>
                        <template x-if="editForm.touched.alamat_cabang && editForm.errors.alamat_cabang">
                            <p class="text-xs text-rose-500 font-medium mt-1" x-text="editForm.errors.alamat_cabang"></p>
                        </template>
                    </div>

                    <!-- 4. Telepon Cabang -->
                    <div>
                        <fieldset class="group border rounded-xl px-3.5 pb-2 pt-0.5 transition-all bg-white"
                                  :class="(editForm.touched.telepon_cabang && editForm.errors.telepon_cabang) ? 'border-rose-500 focus-within:border-rose-600' : 'border-slate-200 focus-within:border-blue-600'">
                            <legend class="text-xs font-semibold px-1.5 transition-colors"
                                    :class="(editForm.touched.telepon_cabang && editForm.errors.telepon_cabang) ? 'text-rose-500' : 'text-slate-600 group-focus-within:text-blue-600'">
                                Telepon <span class="text-rose-500">*</span>
                            </legend>
                            <input type="text" 
                                   name="telepon_cabang" 
                                   x-model="editForm.telepon_cabang"
                                   @input="validateEdit('telepon_cabang')"
                                   @blur="validateEdit('telepon_cabang')"
                                   placeholder="08xxxxxxxxxx atau 0"
                                   class="w-full text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 bg-transparent border-0 p-0 focus:outline-none focus:ring-0 font-medium">
                        </fieldset>
                        <template x-if="editForm.touched.telepon_cabang && editForm.errors.telepon_cabang">
                            <p class="text-xs text-rose-500 font-medium mt-1" x-text="editForm.errors.telepon_cabang"></p>
                        </template>
                    </div>

                    <!-- 5. Regional (Dropdown) -->
                    <div>
                        <fieldset class="group border rounded-xl px-3.5 pb-2 pt-0.5 transition-all bg-white relative"
                                  :class="(editForm.touched.kode_regional && editForm.errors.kode_regional) ? 'border-rose-500 focus-within:border-rose-600' : 'border-slate-200 focus-within:border-blue-600'">
                            <legend class="text-xs font-semibold px-1.5 transition-colors"
                                    :class="(editForm.touched.kode_regional && editForm.errors.kode_regional) ? 'text-rose-500' : 'text-slate-600 group-focus-within:text-blue-600'">
                                Regional <span class="text-rose-500">*</span>
                            </legend>
                            <div class="relative flex items-center">
                                <select name="kode_regional" 
                                        x-model="editForm.kode_regional"
                                        @change="validateEdit('kode_regional')"
                                        class="w-full text-xs sm:text-sm font-semibold text-slate-700 bg-transparent border-0 p-0 pr-6 focus:outline-none focus:ring-0 appearance-none cursor-pointer">
                                    <option value="">Pilih Regional</option>
                                    @foreach ($regionals as $r)
                                        <option value="{{ $r->kode_regional }}">{{ $r->kode_regional }} - {{ $r->nama_regional }}</option>
                                    @endforeach
                                </select>
                                <span class="absolute inset-y-0 right-0 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M6 9l6 6l6 -6" />
                                    </svg>
                                </span>
                            </div>
                        </fieldset>
                        <template x-if="editForm.touched.kode_regional && editForm.errors.kode_regional">
                            <p class="text-xs text-rose-500 font-medium mt-1" x-text="editForm.errors.kode_regional"></p>
                        </template>
                    </div>

                    <!-- 6. Lokasi (Lat, Long Koordinat) -->
                    <div>
                        <fieldset class="group border rounded-xl px-3.5 pb-2 pt-0.5 transition-all bg-white"
                                  :class="(editForm.touched.lokasi_cabang && editForm.errors.lokasi_cabang) ? 'border-rose-500 focus-within:border-rose-600' : 'border-slate-200 focus-within:border-blue-600'">
                            <legend class="text-xs font-semibold px-1.5 transition-colors"
                                    :class="(editForm.touched.lokasi_cabang && editForm.errors.lokasi_cabang) ? 'text-rose-500' : 'text-slate-600 group-focus-within:text-blue-600'">
                                Lokasi (Lat, Long) <span class="text-rose-500">*</span>
                            </legend>
                            <input type="text" 
                                   name="lokasi_cabang" 
                                   x-model="editForm.lokasi_cabang"
                                   @input="validateEdit('lokasi_cabang')"
                                   @blur="validateEdit('lokasi_cabang')"
                                   placeholder="-7.3664, 108.2145"
                                   class="w-full text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 bg-transparent border-0 p-0 focus:outline-none focus:ring-0 font-medium">
                        </fieldset>
                        <template x-if="editForm.touched.lokasi_cabang && editForm.errors.lokasi_cabang">
                            <p class="text-xs text-rose-500 font-medium mt-1" x-text="editForm.errors.lokasi_cabang"></p>
                        </template>
                    </div>

                    <!-- 7. Radius Cabang (Meter) -->
                    <div>
                        <fieldset class="group border rounded-xl px-3.5 pb-2 pt-0.5 transition-all bg-white"
                                  :class="(editForm.touched.radius_cabang && editForm.errors.radius_cabang) ? 'border-rose-500 focus-within:border-rose-600' : 'border-slate-200 focus-within:border-blue-600'">
                            <legend class="text-xs font-semibold px-1.5 transition-colors"
                                    :class="(editForm.touched.radius_cabang && editForm.errors.radius_cabang) ? 'text-rose-500' : 'text-slate-600 group-focus-within:text-blue-600'">
                                Radius (Meter) <span class="text-rose-500">*</span>
                            </legend>
                            <input type="number" 
                                   name="radius_cabang" 
                                   x-model="editForm.radius_cabang"
                                   @input="validateEdit('radius_cabang')"
                                   @blur="validateEdit('radius_cabang')"
                                   placeholder="Contoh: 100 atau 200"
                                   class="w-full text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 bg-transparent border-0 p-0 focus:outline-none focus:ring-0 font-medium">
                        </fieldset>
                        <template x-if="editForm.touched.radius_cabang && editForm.errors.radius_cabang">
                            <p class="text-xs text-rose-500 font-medium mt-1" x-text="editForm.errors.radius_cabang"></p>
                        </template>
                    </div>

                    <!-- 8. Kode PT -->
                    <div>
                        <fieldset class="group border rounded-xl px-3.5 pb-2 pt-0.5 transition-all bg-white"
                                  :class="(editForm.touched.kode_pt && editForm.errors.kode_pt) ? 'border-rose-500 focus-within:border-rose-600' : 'border-slate-200 focus-within:border-blue-600'">
                            <legend class="text-xs font-semibold px-1.5 transition-colors"
                                    :class="(editForm.touched.kode_pt && editForm.errors.kode_pt) ? 'text-rose-500' : 'text-slate-600 group-focus-within:text-blue-600'">
                                Kode PT <span class="text-rose-500">*</span>
                            </legend>
                            <input type="text" 
                                   name="kode_pt" 
                                   x-model="editForm.kode_pt"
                                   @input="editForm.kode_pt = editForm.kode_pt.toUpperCase(); validateEdit('kode_pt')"
                                   @blur="validateEdit('kode_pt')"
                                   maxlength="3"
                                   placeholder="Contoh: CRG"
                                   class="w-full text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 bg-transparent border-0 p-0 focus:outline-none focus:ring-0 font-bold uppercase tracking-wider">
                        </fieldset>
                        <template x-if="editForm.touched.kode_pt && editForm.errors.kode_pt">
                            <p class="text-xs text-rose-500 font-medium mt-1" x-text="editForm.errors.kode_pt"></p>
                        </template>
                    </div>

                    <!-- 9. Nama PT -->
                    <div>
                        <fieldset class="group border rounded-xl px-3.5 pb-2 pt-0.5 transition-all bg-white"
                                  :class="(editForm.touched.nama_pt && editForm.errors.nama_pt) ? 'border-rose-500 focus-within:border-rose-600' : 'border-slate-200 focus-within:border-blue-600'">
                            <legend class="text-xs font-semibold px-1.5 transition-colors"
                                    :class="(editForm.touched.nama_pt && editForm.errors.nama_pt) ? 'text-rose-500' : 'text-slate-600 group-focus-within:text-blue-600'">
                                Nama PT <span class="text-rose-500">*</span>
                            </legend>
                            <input type="text" 
                                   name="nama_pt" 
                                   x-model="editForm.nama_pt"
                                   @input="validateEdit('nama_pt')"
                                   @blur="validateEdit('nama_pt')"
                                   placeholder="PT. CAHAYA RIANG GALUNGGUNG"
                                   class="w-full text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 bg-transparent border-0 p-0 focus:outline-none focus:ring-0 font-medium">
                        </fieldset>
                        <template x-if="editForm.touched.nama_pt && editForm.errors.nama_pt">
                            <p class="text-xs text-rose-500 font-medium mt-1" x-text="editForm.errors.nama_pt"></p>
                        </template>
                    </div>

                    <!-- 10. Domain -->
                    <div>
                        <fieldset class="group border border-slate-200 focus-within:border-blue-600 rounded-xl px-3.5 pb-2 pt-0.5 transition-all bg-white">
                            <legend class="text-xs font-semibold px-1.5 text-slate-600 group-focus-within:text-blue-600 transition-colors">Domain</legend>
                            <input type="text" 
                                   name="domain" 
                                   x-model="editForm.domain"
                                   placeholder="domain.portax.site"
                                   class="w-full text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 bg-transparent border-0 p-0 focus:outline-none focus:ring-0 font-medium">
                        </fieldset>
                    </div>

                    <!-- 11. Urutan -->
                    <div>
                        <fieldset class="group border rounded-xl px-3.5 pb-2 pt-0.5 transition-all bg-white"
                                  :class="(editForm.touched.urutan && editForm.errors.urutan) ? 'border-rose-500 focus-within:border-rose-600' : 'border-slate-200 focus-within:border-blue-600'">
                            <legend class="text-xs font-semibold px-1.5 transition-colors"
                                    :class="(editForm.touched.urutan && editForm.errors.urutan) ? 'text-rose-500' : 'text-slate-600 group-focus-within:text-blue-600'">
                                Urutan Tampilan <span class="text-rose-500">*</span>
                            </legend>
                            <input type="number" 
                                   name="urutan" 
                                   x-model="editForm.urutan"
                                   @input="validateEdit('urutan')"
                                   @blur="validateEdit('urutan')"
                                   placeholder="1"
                                   class="w-full text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 bg-transparent border-0 p-0 focus:outline-none focus:ring-0 font-medium">
                        </fieldset>
                        <template x-if="editForm.touched.urutan && editForm.errors.urutan">
                            <p class="text-xs text-rose-500 font-medium mt-1" x-text="editForm.errors.urutan"></p>
                        </template>
                    </div>

                    <!-- 12. Warna Marker (Peta) -->
                    <div class="sm:col-span-2">
                        <fieldset class="group border border-slate-200 focus-within:border-blue-600 rounded-xl px-3.5 pb-2 pt-0.5 transition-all bg-white">
                            <legend class="text-xs font-semibold px-1.5 text-slate-600 group-focus-within:text-blue-600 transition-colors">Warna Marker Peta</legend>
                            <div class="flex items-center gap-3 mt-1">
                                <input type="color" 
                                       name="color_marker" 
                                       x-model="editForm.color_marker"
                                       class="h-8 w-14 p-0.5 bg-white border border-slate-200 rounded-lg cursor-pointer">
                                <span class="text-xs text-slate-500 font-mono" x-text="editForm.color_marker"></span>
                                <span class="text-xs text-slate-400">Pilih aksen warna cabang untuk visualisasi peta.</span>
                            </div>
                        </fieldset>
                    </div>
                </div>

                <!-- Modal Actions Footer -->
                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3 sticky bottom-0 bg-white">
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
