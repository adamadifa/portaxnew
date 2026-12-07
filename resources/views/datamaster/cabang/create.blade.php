<!-- ================= MODAL TAMBAH CABANG BARU ================= -->
<div x-show="isCreateModalOpen" 
     x-cloak
     style="display: none;"
     class="fixed inset-0 z-50 overflow-y-auto" 
     aria-labelledby="modal-create-cabang-title" 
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
                            <path d="M3 21l18 0" />
                            <path d="M5 21v-14l8 -4v18" />
                            <path d="M19 21v-10l-6 -4" />
                            <path d="M9 9l0 .01" />
                            <path d="M9 12l0 .01" />
                            <path d="M9 15l0 .01" />
                            <path d="M9 18l0 .01" />
                        </svg>
                    </div>
                    <div>
                        <h3 id="modal-create-cabang-title" class="text-base sm:text-lg font-bold text-slate-900 tracking-tight">Tambah Cabang Baru</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Daftarkan cabang kantor operasional baru ke dalam sistem.</p>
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
            <form method="POST" action="{{ route('cabang.store') }}" @submit="handleCreateSubmit($event)" novalidate class="px-6 pt-4 pb-6 sm:px-7 sm:pt-4.5 sm:pb-7 space-y-4 bg-white max-h-[75vh] overflow-y-auto">
                @csrf
                <input type="hidden" name="_modal" value="create">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <!-- 1. Kode Cabang -->
                    <div>
                        <fieldset class="group border rounded-xl px-3.5 pb-2 pt-0.5 transition-all bg-white"
                                  :class="(createForm.touched.kode_cabang && createForm.errors.kode_cabang) ? 'border-rose-500 focus-within:border-rose-600' : 'border-slate-200 focus-within:border-blue-600'">
                            <legend class="text-xs font-semibold px-1.5 transition-colors"
                                    :class="(createForm.touched.kode_cabang && createForm.errors.kode_cabang) ? 'text-rose-500' : 'text-slate-600 group-focus-within:text-blue-600'">
                                Kode Cabang <span class="text-rose-500">*</span>
                            </legend>
                            <input type="text" 
                                   id="create_kode_cabang" 
                                   name="kode_cabang" 
                                   x-model="createForm.kode_cabang"
                                   @input="createForm.kode_cabang = createForm.kode_cabang.toUpperCase(); validateCreate('kode_cabang')"
                                   @blur="validateCreate('kode_cabang')"
                                   maxlength="3"
                                   placeholder="Contoh: TSM / BDG"
                                   class="w-full text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 bg-transparent border-0 p-0 focus:outline-none focus:ring-0 font-bold uppercase tracking-wider">
                        </fieldset>
                        <template x-if="createForm.touched.kode_cabang && createForm.errors.kode_cabang">
                            <p class="text-xs text-rose-500 font-medium mt-1" x-text="createForm.errors.kode_cabang"></p>
                        </template>
                    </div>

                    <!-- 2. Nama Cabang -->
                    <div>
                        <fieldset class="group border rounded-xl px-3.5 pb-2 pt-0.5 transition-all bg-white"
                                  :class="(createForm.touched.nama_cabang && createForm.errors.nama_cabang) ? 'border-rose-500 focus-within:border-rose-600' : 'border-slate-200 focus-within:border-blue-600'">
                            <legend class="text-xs font-semibold px-1.5 transition-colors"
                                    :class="(createForm.touched.nama_cabang && createForm.errors.nama_cabang) ? 'text-rose-500' : 'text-slate-600 group-focus-within:text-blue-600'">
                                Nama Cabang <span class="text-rose-500">*</span>
                            </legend>
                            <input type="text" 
                                   name="nama_cabang" 
                                   x-model="createForm.nama_cabang"
                                   @input="validateCreate('nama_cabang')"
                                   @blur="validateCreate('nama_cabang')"
                                   placeholder="Contoh: Tasikmalaya"
                                   class="w-full text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 bg-transparent border-0 p-0 focus:outline-none focus:ring-0 font-medium">
                        </fieldset>
                        <template x-if="createForm.touched.nama_cabang && createForm.errors.nama_cabang">
                            <p class="text-xs text-rose-500 font-medium mt-1" x-text="createForm.errors.nama_cabang"></p>
                        </template>
                    </div>

                    <!-- 3. Alamat Cabang (Full Width) -->
                    <div class="sm:col-span-2">
                        <fieldset class="group border rounded-xl px-3.5 pb-2 pt-0.5 transition-all bg-white"
                                  :class="(createForm.touched.alamat_cabang && createForm.errors.alamat_cabang) ? 'border-rose-500 focus-within:border-rose-600' : 'border-slate-200 focus-within:border-blue-600'">
                            <legend class="text-xs font-semibold px-1.5 transition-colors"
                                    :class="(createForm.touched.alamat_cabang && createForm.errors.alamat_cabang) ? 'text-rose-500' : 'text-slate-600 group-focus-within:text-blue-600'">
                                Alamat Cabang <span class="text-rose-500">*</span>
                            </legend>
                            <textarea name="alamat_cabang" 
                                      rows="2"
                                      x-model="createForm.alamat_cabang"
                                      @input="validateCreate('alamat_cabang')"
                                      @blur="validateCreate('alamat_cabang')"
                                      placeholder="Alamat lengkap operasional kantor cabang..."
                                      class="w-full text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 bg-transparent border-0 p-0 focus:outline-none focus:ring-0 font-medium resize-none"></textarea>
                        </fieldset>
                        <template x-if="createForm.touched.alamat_cabang && createForm.errors.alamat_cabang">
                            <p class="text-xs text-rose-500 font-medium mt-1" x-text="createForm.errors.alamat_cabang"></p>
                        </template>
                    </div>

                    <!-- 4. Telepon Cabang -->
                    <div>
                        <fieldset class="group border rounded-xl px-3.5 pb-2 pt-0.5 transition-all bg-white"
                                  :class="(createForm.touched.telepon_cabang && createForm.errors.telepon_cabang) ? 'border-rose-500 focus-within:border-rose-600' : 'border-slate-200 focus-within:border-blue-600'">
                            <legend class="text-xs font-semibold px-1.5 transition-colors"
                                    :class="(createForm.touched.telepon_cabang && createForm.errors.telepon_cabang) ? 'text-rose-500' : 'text-slate-600 group-focus-within:text-blue-600'">
                                Telepon <span class="text-rose-500">*</span>
                            </legend>
                            <input type="text" 
                                   name="telepon_cabang" 
                                   x-model="createForm.telepon_cabang"
                                   @input="validateCreate('telepon_cabang')"
                                   @blur="validateCreate('telepon_cabang')"
                                   placeholder="08xxxxxxxxxx atau 0"
                                   class="w-full text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 bg-transparent border-0 p-0 focus:outline-none focus:ring-0 font-medium">
                        </fieldset>
                        <template x-if="createForm.touched.telepon_cabang && createForm.errors.telepon_cabang">
                            <p class="text-xs text-rose-500 font-medium mt-1" x-text="createForm.errors.telepon_cabang"></p>
                        </template>
                    </div>

                    <!-- 5. Regional (Dropdown) -->
                    <div>
                        <fieldset class="group border rounded-xl px-3.5 pb-2 pt-0.5 transition-all bg-white relative"
                                  :class="(createForm.touched.kode_regional && createForm.errors.kode_regional) ? 'border-rose-500 focus-within:border-rose-600' : 'border-slate-200 focus-within:border-blue-600'">
                            <legend class="text-xs font-semibold px-1.5 transition-colors"
                                    :class="(createForm.touched.kode_regional && createForm.errors.kode_regional) ? 'text-rose-500' : 'text-slate-600 group-focus-within:text-blue-600'">
                                Regional <span class="text-rose-500">*</span>
                            </legend>
                            <div class="relative flex items-center">
                                <select name="kode_regional" 
                                        x-model="createForm.kode_regional"
                                        @change="validateCreate('kode_regional')"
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
                        <template x-if="createForm.touched.kode_regional && createForm.errors.kode_regional">
                            <p class="text-xs text-rose-500 font-medium mt-1" x-text="createForm.errors.kode_regional"></p>
                        </template>
                    </div>

                    <!-- 6. Lokasi (Lat, Long Koordinat) -->
                    <div>
                        <fieldset class="group border rounded-xl px-3.5 pb-2 pt-0.5 transition-all bg-white"
                                  :class="(createForm.touched.lokasi_cabang && createForm.errors.lokasi_cabang) ? 'border-rose-500 focus-within:border-rose-600' : 'border-slate-200 focus-within:border-blue-600'">
                            <legend class="text-xs font-semibold px-1.5 transition-colors"
                                    :class="(createForm.touched.lokasi_cabang && createForm.errors.lokasi_cabang) ? 'text-rose-500' : 'text-slate-600 group-focus-within:text-blue-600'">
                                Lokasi (Lat, Long) <span class="text-rose-500">*</span>
                            </legend>
                            <input type="text" 
                                   name="lokasi_cabang" 
                                   x-model="createForm.lokasi_cabang"
                                   @input="validateCreate('lokasi_cabang')"
                                   @blur="validateCreate('lokasi_cabang')"
                                   placeholder="-7.3664, 108.2145"
                                   class="w-full text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 bg-transparent border-0 p-0 focus:outline-none focus:ring-0 font-medium">
                        </fieldset>
                        <template x-if="createForm.touched.lokasi_cabang && createForm.errors.lokasi_cabang">
                            <p class="text-xs text-rose-500 font-medium mt-1" x-text="createForm.errors.lokasi_cabang"></p>
                        </template>
                    </div>

                    <!-- 7. Radius Cabang (Meter) -->
                    <div>
                        <fieldset class="group border rounded-xl px-3.5 pb-2 pt-0.5 transition-all bg-white"
                                  :class="(createForm.touched.radius_cabang && createForm.errors.radius_cabang) ? 'border-rose-500 focus-within:border-rose-600' : 'border-slate-200 focus-within:border-blue-600'">
                            <legend class="text-xs font-semibold px-1.5 transition-colors"
                                    :class="(createForm.touched.radius_cabang && createForm.errors.radius_cabang) ? 'text-rose-500' : 'text-slate-600 group-focus-within:text-blue-600'">
                                Radius (Meter) <span class="text-rose-500">*</span>
                            </legend>
                            <input type="number" 
                                   name="radius_cabang" 
                                   x-model="createForm.radius_cabang"
                                   @input="validateCreate('radius_cabang')"
                                   @blur="validateCreate('radius_cabang')"
                                   placeholder="Contoh: 100 atau 200"
                                   class="w-full text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 bg-transparent border-0 p-0 focus:outline-none focus:ring-0 font-medium">
                        </fieldset>
                        <template x-if="createForm.touched.radius_cabang && createForm.errors.radius_cabang">
                            <p class="text-xs text-rose-500 font-medium mt-1" x-text="createForm.errors.radius_cabang"></p>
                        </template>
                    </div>

                    <!-- 8. Kode PT -->
                    <div>
                        <fieldset class="group border rounded-xl px-3.5 pb-2 pt-0.5 transition-all bg-white"
                                  :class="(createForm.touched.kode_pt && createForm.errors.kode_pt) ? 'border-rose-500 focus-within:border-rose-600' : 'border-slate-200 focus-within:border-blue-600'">
                            <legend class="text-xs font-semibold px-1.5 transition-colors"
                                    :class="(createForm.touched.kode_pt && createForm.errors.kode_pt) ? 'text-rose-500' : 'text-slate-600 group-focus-within:text-blue-600'">
                                Kode PT <span class="text-rose-500">*</span>
                            </legend>
                            <input type="text" 
                                   name="kode_pt" 
                                   x-model="createForm.kode_pt"
                                   @input="createForm.kode_pt = createForm.kode_pt.toUpperCase(); validateCreate('kode_pt')"
                                   @blur="validateCreate('kode_pt')"
                                   maxlength="3"
                                   placeholder="Contoh: CRG"
                                   class="w-full text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 bg-transparent border-0 p-0 focus:outline-none focus:ring-0 font-bold uppercase tracking-wider">
                        </fieldset>
                        <template x-if="createForm.touched.kode_pt && createForm.errors.kode_pt">
                            <p class="text-xs text-rose-500 font-medium mt-1" x-text="createForm.errors.kode_pt"></p>
                        </template>
                    </div>

                    <!-- 9. Nama PT -->
                    <div>
                        <fieldset class="group border rounded-xl px-3.5 pb-2 pt-0.5 transition-all bg-white"
                                  :class="(createForm.touched.nama_pt && createForm.errors.nama_pt) ? 'border-rose-500 focus-within:border-rose-600' : 'border-slate-200 focus-within:border-blue-600'">
                            <legend class="text-xs font-semibold px-1.5 transition-colors"
                                    :class="(createForm.touched.nama_pt && createForm.errors.nama_pt) ? 'text-rose-500' : 'text-slate-600 group-focus-within:text-blue-600'">
                                Nama PT <span class="text-rose-500">*</span>
                            </legend>
                            <input type="text" 
                                   name="nama_pt" 
                                   x-model="createForm.nama_pt"
                                   @input="validateCreate('nama_pt')"
                                   @blur="validateCreate('nama_pt')"
                                   placeholder="PT. CAHAYA RIANG GALUNGGUNG"
                                   class="w-full text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 bg-transparent border-0 p-0 focus:outline-none focus:ring-0 font-medium">
                        </fieldset>
                        <template x-if="createForm.touched.nama_pt && createForm.errors.nama_pt">
                            <p class="text-xs text-rose-500 font-medium mt-1" x-text="createForm.errors.nama_pt"></p>
                        </template>
                    </div>

                    <!-- 10. Domain -->
                    <div>
                        <fieldset class="group border border-slate-200 focus-within:border-blue-600 rounded-xl px-3.5 pb-2 pt-0.5 transition-all bg-white">
                            <legend class="text-xs font-semibold px-1.5 text-slate-600 group-focus-within:text-blue-600 transition-colors">Domain</legend>
                            <input type="text" 
                                   name="domain" 
                                   x-model="createForm.domain"
                                   placeholder="domain.portax.site"
                                   class="w-full text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 bg-transparent border-0 p-0 focus:outline-none focus:ring-0 font-medium">
                        </fieldset>
                    </div>

                    <!-- 11. Urutan -->
                    <div>
                        <fieldset class="group border rounded-xl px-3.5 pb-2 pt-0.5 transition-all bg-white"
                                  :class="(createForm.touched.urutan && createForm.errors.urutan) ? 'border-rose-500 focus-within:border-rose-600' : 'border-slate-200 focus-within:border-blue-600'">
                            <legend class="text-xs font-semibold px-1.5 transition-colors"
                                    :class="(createForm.touched.urutan && createForm.errors.urutan) ? 'text-rose-500' : 'text-slate-600 group-focus-within:text-blue-600'">
                                Urutan Tampilan <span class="text-rose-500">*</span>
                            </legend>
                            <input type="number" 
                                   name="urutan" 
                                   x-model="createForm.urutan"
                                   @input="validateCreate('urutan')"
                                   @blur="validateCreate('urutan')"
                                   placeholder="1"
                                   class="w-full text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 bg-transparent border-0 p-0 focus:outline-none focus:ring-0 font-medium">
                        </fieldset>
                        <template x-if="createForm.touched.urutan && createForm.errors.urutan">
                            <p class="text-xs text-rose-500 font-medium mt-1" x-text="createForm.errors.urutan"></p>
                        </template>
                    </div>

                    <!-- 12. Warna Marker (Peta) -->
                    <div class="sm:col-span-2">
                        <fieldset class="group border border-slate-200 focus-within:border-blue-600 rounded-xl px-3.5 pb-2 pt-0.5 transition-all bg-white">
                            <legend class="text-xs font-semibold px-1.5 text-slate-600 group-focus-within:text-blue-600 transition-colors">Warna Marker Peta</legend>
                            <div class="flex items-center gap-3 mt-1">
                                <input type="color" 
                                       name="color_marker" 
                                       x-model="createForm.color_marker"
                                       class="h-8 w-14 p-0.5 bg-white border border-slate-200 rounded-lg cursor-pointer">
                                <span class="text-xs text-slate-500 font-mono" x-text="createForm.color_marker"></span>
                                <span class="text-xs text-slate-400">Pilih aksen warna cabang untuk visualisasi peta.</span>
                            </div>
                        </fieldset>
                    </div>
                </div>

                <!-- Modal Actions Footer -->
                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3 sticky bottom-0 bg-white">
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
                        <span>Simpan Cabang</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
