<!-- ================= MODAL TAMBAH SALESMAN BARU ================= -->
<div x-show="isCreateModalOpen"
     x-cloak
     style="display: none;"
     class="fixed inset-0 z-50 overflow-y-auto"
     aria-labelledby="modal-create-salesman-title"
     role="dialog"
     aria-modal="true">

    <!-- Static Backdrop -->
    <div x-show="isCreateModalOpen"
         x-transition:enter="ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="bounceCreateModal()"
         class="fixed inset-0 bg-slate-900/55 backdrop-blur-xs transition-opacity"></div>

    <div class="flex min-h-full items-center justify-center p-4" @click.self="bounceCreateModal()">
        <div x-show="isCreateModalOpen"
             x-transition:enter="ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-3 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-3 sm:scale-95"
             :class="{ 'scale-[1.015] shadow-2xl': createBouncing }"
             class="relative transform overflow-hidden rounded-xl bg-white text-left shadow-xl transition-all duration-150 sm:my-6 w-full max-w-2xl border border-slate-200/80">

            <!-- Clean Modal Header -->
            <div class="px-5 py-3.5 bg-white border-b border-slate-200/80 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 border border-slate-200/80 bg-slate-50"
                         style="color: {{ $themeColor1 }};">
                        <i data-lucide="user-plus" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h3 id="modal-create-salesman-title" class="text-sm font-bold text-slate-900 tracking-tight">Tambah Salesman Baru</h3>
                        <p class="text-[11px] text-slate-400">Daftarkan data salesman operasional baru ke dalam sistem.</p>
                    </div>
                </div>

                <button type="button"
                        @click="closeCreateModal()"
                        title="Tutup"
                        class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-400 hover:text-slate-600 flex items-center justify-center transition-colors cursor-pointer shrink-0">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <!-- Modal Form Body -->
            <form id="formCreateSalesman"
                  method="POST"
                  action="{{ route('salesman.store') }}"
                  enctype="multipart/form-data"
                  @submit="handleCreateSubmit($event)"
                  novalidate
                  class="p-4 sm:p-5 space-y-3 bg-white max-h-[78vh] overflow-y-auto">
                @csrf
                <input type="hidden" name="_modal" value="create">

                <!-- Seksi 1: Identitas Salesman -->
                <div>
                    <div class="flex items-center gap-1.5 mb-2.5">
                        <i data-lucide="user" class="w-3.5 h-3.5" style="color: var(--theme-color-1, #2563eb);"></i>
                        <h4 class="text-xs font-bold text-slate-700">Identitas Salesman</h4>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 items-start">
                        <!-- Kode Salesman -->
                        <div>
                            <label for="kode_salesman_create" class="block text-xs font-bold text-slate-700 mb-1">
                                Kode Salesman <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                     :class="(createForm.touched.kode_salesman && createForm.errors.kode_salesman) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="hash" class="w-4 h-4"></i>
                                </div>
                                <input type="text"
                                       id="kode_salesman_create"
                                       name="kode_salesman"
                                       x-model="createForm.kode_salesman"
                                       @input="createForm.kode_salesman = createForm.kode_salesman.toUpperCase(); validateCreate('kode_salesman')"
                                       maxlength="7"
                                       placeholder="Contoh: SL00001"
                                       :class="(createForm.touched.kode_salesman && createForm.errors.kode_salesman)
                                           ? 'border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20'
                                           : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="w-full h-[36px] pl-9 pr-3 text-xs font-bold uppercase tracking-wider rounded-lg border bg-white text-slate-800 placeholder:text-slate-400 placeholder:font-medium placeholder:normal-case placeholder:tracking-normal focus:outline-hidden focus:ring-2 transition">
                            </div>
                            <template x-if="createForm.touched.kode_salesman && createForm.errors.kode_salesman">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    <span x-text="createForm.errors.kode_salesman"></span>
                                </p>
                            </template>
                        </div>

                        <!-- Nama Salesman -->
                        <div>
                            <label for="nama_salesman_create" class="block text-xs font-bold text-slate-700 mb-1">
                                Nama Salesman <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                     :class="(createForm.touched.nama_salesman && createForm.errors.nama_salesman) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="user-round" class="w-4 h-4"></i>
                                </div>
                                <input type="text"
                                       id="nama_salesman_create"
                                       name="nama_salesman"
                                       x-model="createForm.nama_salesman"
                                       @input="validateCreate('nama_salesman')"
                                       maxlength="50"
                                       placeholder="Masukkan nama lengkap salesman"
                                       :class="(createForm.touched.nama_salesman && createForm.errors.nama_salesman)
                                           ? 'border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20'
                                           : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold rounded-lg border bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 transition">
                            </div>
                            <template x-if="createForm.touched.nama_salesman && createForm.errors.nama_salesman">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    <span x-text="createForm.errors.nama_salesman"></span>
                                </p>
                            </template>
                        </div>

                        <!-- No HP -->
                        <div>
                            <label for="no_hp_salesman_create" class="block text-xs font-bold text-slate-700 mb-1">
                                No. HP Salesman <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                     :class="(createForm.touched.no_hp_salesman && createForm.errors.no_hp_salesman) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="phone" class="w-4 h-4"></i>
                                </div>
                                <input type="text"
                                       id="no_hp_salesman_create"
                                       name="no_hp_salesman"
                                       x-model="createForm.no_hp_salesman"
                                       @input="validateCreate('no_hp_salesman')"
                                       maxlength="13"
                                       placeholder="08xxxxxxxxxx"
                                       :class="(createForm.touched.no_hp_salesman && createForm.errors.no_hp_salesman)
                                           ? 'border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20'
                                           : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 transition">
                            </div>
                            <template x-if="createForm.touched.no_hp_salesman && createForm.errors.no_hp_salesman">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    <span x-text="createForm.errors.no_hp_salesman"></span>
                                </p>
                            </template>
                        </div>

                        <!-- NIK -->
                        <div>
                            <label for="nik_create" class="block text-xs font-bold text-slate-700 mb-1">
                                NIK Karyawan
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                    <i data-lucide="id-card" class="w-4 h-4"></i>
                                </div>
                                <input type="text"
                                       id="nik_create"
                                       name="nik"
                                       x-model="createForm.nik"
                                       maxlength="9"
                                       placeholder="Opsional (maks. 9 karakter)"
                                       class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                            </div>
                        </div>

                        <!-- Alamat -->
                        <div class="sm:col-span-2">
                            <label for="alamat_salesman_create" class="block text-xs font-bold text-slate-700 mb-1">
                                Alamat Salesman <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute top-2.5 left-0 pl-2.5 flex items-start pointer-events-none z-10 transition-colors"
                                     :class="(createForm.touched.alamat_salesman && createForm.errors.alamat_salesman) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="map-pinned" class="w-4 h-4"></i>
                                </div>
                                <textarea id="alamat_salesman_create"
                                          name="alamat_salesman"
                                          rows="2"
                                          x-model="createForm.alamat_salesman"
                                          @input="validateCreate('alamat_salesman')"
                                          placeholder="Alamat lengkap domisili salesman..."
                                          :class="(createForm.touched.alamat_salesman && createForm.errors.alamat_salesman)
                                              ? 'border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20'
                                              : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                          class="w-full pl-9 pr-3 py-2 text-xs font-semibold rounded-lg border bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 transition resize-none"></textarea>
                            </div>
                            <template x-if="createForm.touched.alamat_salesman && createForm.errors.alamat_salesman">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    <span x-text="createForm.errors.alamat_salesman"></span>
                                </p>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Seksi 2: Penempatan & Kategori -->
                <div class="pt-2 border-t border-slate-100">
                    <div class="flex items-center gap-1.5 mb-2.5">
                        <i data-lucide="briefcase" class="w-3.5 h-3.5" style="color: var(--theme-color-1, #2563eb);"></i>
                        <h4 class="text-xs font-bold text-slate-700">Penempatan &amp; Kategori</h4>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 items-start">
                        <!-- Cabang -->
                        @if(in_array(auth()->user()->kode_cabang ?? 'PST', ['PST', ''], true))
<div>
                            <label for="kode_cabang_create" class="block text-xs font-bold text-slate-700 mb-1">
                                Cabang <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                     :class="(createForm.touched.kode_cabang && createForm.errors.kode_cabang) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="building-2" class="w-4 h-4"></i>
                                </div>
                                <select id="kode_cabang_create"
                                        name="kode_cabang"
                                        x-model="createForm.kode_cabang"
                                        @change="validateCreate('kode_cabang')"
                                        :class="(createForm.touched.kode_cabang && createForm.errors.kode_cabang)
                                            ? 'border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20'
                                            : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                        class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 transition">
                                    <option value="">Pilih Cabang</option>
                                    @foreach ($cabangs as $c)
                                        <option value="{{ $c->kode_cabang }}">{{ $c->kode_cabang }} - {{ $c->nama_cabang }}</option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                    <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                </div>
                            </div>
                            <template x-if="createForm.touched.kode_cabang && createForm.errors.kode_cabang">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    <span x-text="createForm.errors.kode_cabang"></span>
                                </p>
                            </template>
                        </div>
@else
<input type="hidden" name="kode_cabang" value="{{ auth()->user()->kode_cabang }}">
@endif

                        <!-- Kategori Salesman -->
                        <div>
                            <label for="kode_kategori_salesman_create" class="block text-xs font-bold text-slate-700 mb-1">
                                Kategori Salesman <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                     :class="(createForm.touched.kode_kategori_salesman && createForm.errors.kode_kategori_salesman) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="tag" class="w-4 h-4"></i>
                                </div>
                                <select id="kode_kategori_salesman_create"
                                        name="kode_kategori_salesman"
                                        x-model="createForm.kode_kategori_salesman"
                                        @change="validateCreate('kode_kategori_salesman')"
                                        :class="(createForm.touched.kode_kategori_salesman && createForm.errors.kode_kategori_salesman)
                                            ? 'border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20'
                                            : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                        class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 transition">
                                    <option value="">Pilih Kategori</option>
                                    @foreach ($kategoris as $k)
                                        <option value="{{ $k->kode_kategori_salesman }}">{{ $k->kode_kategori_salesman }} - {{ $k->nama_kategori_salesman }}</option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                    <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                </div>
                            </div>
                            <template x-if="createForm.touched.kode_kategori_salesman && createForm.errors.kode_kategori_salesman">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    <span x-text="createForm.errors.kode_kategori_salesman"></span>
                                </p>
                            </template>
                        </div>

                        <!-- Status Komisi -->
                        <div>
                            <label for="status_komisi_salesman_create" class="block text-xs font-bold text-slate-700 mb-1">
                                Status Komisi <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                     :class="(createForm.touched.status_komisi_salesman && createForm.errors.status_komisi_salesman) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="percent" class="w-4 h-4"></i>
                                </div>
                                <select id="status_komisi_salesman_create"
                                        name="status_komisi_salesman"
                                        x-model="createForm.status_komisi_salesman"
                                        @change="validateCreate('status_komisi_salesman')"
                                        :class="(createForm.touched.status_komisi_salesman && createForm.errors.status_komisi_salesman)
                                            ? 'border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20'
                                            : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                        class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 transition">
                                    <option value="">Status Komisi</option>
                                    <option value="1">Aktif (Dapat Komisi)</option>
                                    <option value="0">Non Komisi</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                    <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                </div>
                            </div>
                            <template x-if="createForm.touched.status_komisi_salesman && createForm.errors.status_komisi_salesman">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    <span x-text="createForm.errors.status_komisi_salesman"></span>
                                </p>
                            </template>
                        </div>

                        <!-- Status Aktif -->
                        <div>
                            <label for="status_aktif_salesman_create" class="block text-xs font-bold text-slate-700 mb-1">
                                Status Aktif <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                     :class="(createForm.touched.status_aktif_salesman && createForm.errors.status_aktif_salesman) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                                </div>
                                <select id="status_aktif_salesman_create"
                                        name="status_aktif_salesman"
                                        x-model="createForm.status_aktif_salesman"
                                        @change="validateCreate('status_aktif_salesman')"
                                        :class="(createForm.touched.status_aktif_salesman && createForm.errors.status_aktif_salesman)
                                            ? 'border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20'
                                            : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                        class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 transition">
                                    <option value="">Status Aktif</option>
                                    <option value="1">Aktif</option>
                                    <option value="0">Non Aktif</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                    <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                </div>
                            </div>
                            <template x-if="createForm.touched.status_aktif_salesman && createForm.errors.status_aktif_salesman">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    <span x-text="createForm.errors.status_aktif_salesman"></span>
                                </p>
                            </template>
                        </div>

                        <!-- Kode Sales (Optional) -->
                        <div>
                            <label for="kode_sales_create" class="block text-xs font-bold text-slate-700 mb-1">
                                Kode Sales (Alias)
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                    <i data-lucide="key-round" class="w-4 h-4"></i>
                                </div>
                                <input type="text"
                                       id="kode_sales_create"
                                       name="kode_sales"
                                       x-model="createForm.kode_sales"
                                       maxlength="20"
                                       placeholder="Opsional"
                                       class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                            </div>
                        </div>

                        <!-- Marker File -->
                        <div>
                            <label for="marker_create" class="block text-xs font-bold text-slate-700 mb-1">
                                Marker Peta (Gambar)
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                    <i data-lucide="image" class="w-4 h-4"></i>
                                </div>
                                <input type="file"
                                       id="marker_create"
                                       name="marker"
                                       accept="image/*"
                                       class="w-full h-[36px] pl-9 pr-2 py-1.5 text-xs font-medium rounded-lg border border-slate-200 bg-white text-slate-600 file:mr-2 file:py-0.5 file:px-2 file:rounded-md file:border-0 file:text-[11px] file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Actions Footer (Right-Aligned) -->
                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button"
                            @click="closeCreateModal()"
                            class="btnCancelModal h-[34px] px-4 rounded-lg border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            :disabled="isSubmittingCreate"
                            :class="{ 'opacity-75 cursor-not-allowed pointer-events-none': isSubmittingCreate }"
                            style="background: linear-gradient(135deg, var(--theme-color-1, #2563eb), var(--theme-color-2, #1d4ed8));"
                            class="h-[34px] px-4 rounded-lg text-white text-xs font-bold transition shadow-xs hover:opacity-90 flex items-center gap-1.5 cursor-pointer">
                        <template x-if="!isSubmittingCreate">
                            <span class="inline-flex items-center gap-1.5">
                                <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                <span>Simpan Data</span>
                            </span>
                        </template>
                        <template x-if="isSubmittingCreate">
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
