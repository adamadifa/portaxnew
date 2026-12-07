<!-- ================= MODAL TAMBAH PELANGGAN BARU ================= -->
<div x-show="isCreateModalOpen"
     x-cloak
     style="display: none;"
     class="fixed inset-0 z-50 overflow-y-auto"
     aria-labelledby="modal-create-pelanggan-title"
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
                        <h3 id="modal-create-pelanggan-title" class="text-sm font-bold text-slate-900 tracking-tight">Tambah Pelanggan Baru</h3>
                        <p class="text-[11px] text-slate-400">Daftarkan data pelanggan / outlet baru ke dalam sistem.</p>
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
            <form id="formCreatePelanggan"
                  method="POST"
                  action="{{ route('pelanggan.store') }}"
                  @submit="handleCreateSubmit($event)"
                  novalidate
                  class="p-4 sm:p-5 space-y-3 bg-white max-h-[78vh] overflow-y-auto">
                @csrf
                <input type="hidden" name="_modal" value="create">

                <!-- Seksi 1: Identitas Pelanggan -->
                <div>
                    <div class="flex items-center gap-1.5 mb-2.5">
                        <i data-lucide="user" class="w-3.5 h-3.5" style="color: var(--theme-color-1, #2563eb);"></i>
                        <h4 class="text-xs font-bold text-slate-700">Identitas Pelanggan</h4>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 items-start">
                        <!-- Kode Pelanggan -->
                        <div>
                            <label for="kode_pelanggan_create" class="block text-xs font-bold text-slate-700 mb-1">
                                Kode Pelanggan <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                     :class="(createForm.touched.kode_pelanggan && createForm.errors.kode_pelanggan) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="hash" class="w-4 h-4"></i>
                                </div>
                                <input type="text"
                                       id="kode_pelanggan_create"
                                       name="kode_pelanggan"
                                       x-model="createForm.kode_pelanggan"
                                       @input="createForm.kode_pelanggan = createForm.kode_pelanggan.toUpperCase(); validateCreate('kode_pelanggan')"
                                       maxlength="13"
                                       placeholder="Contoh: BDG00001"
                                       :class="(createForm.touched.kode_pelanggan && createForm.errors.kode_pelanggan)
                                           ? 'border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20'
                                           : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="w-full h-[36px] pl-9 pr-3 text-xs font-bold uppercase tracking-wider rounded-lg border bg-white text-slate-800 placeholder:text-slate-400 placeholder:font-medium placeholder:normal-case placeholder:tracking-normal focus:outline-hidden focus:ring-2 transition">
                            </div>
                            <template x-if="createForm.touched.kode_pelanggan && createForm.errors.kode_pelanggan">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    <span x-text="createForm.errors.kode_pelanggan"></span>
                                </p>
                            </template>
                        </div>

                        <!-- Tanggal Register (Flatpickr) -->
                        <div>
                            <label for="tanggal_register_create" class="block text-xs font-bold text-slate-700 mb-1">
                                Tanggal Register <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                     :class="(createForm.touched.tanggal_register && createForm.errors.tanggal_register) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="calendar" class="w-4 h-4"></i>
                                </div>
                                <input type="text"
                                       id="tanggal_register_create"
                                       name="tanggal_register"
                                       x-model="createForm.tanggal_register"
                                       @change="validateCreate('tanggal_register')"
                                       placeholder="Pilih Tanggal"
                                       readonly
                                       :class="(createForm.touched.tanggal_register && createForm.errors.tanggal_register)
                                           ? 'border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20'
                                           : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="flatpickr-date w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 transition cursor-pointer">
                            </div>
                            <template x-if="createForm.touched.tanggal_register && createForm.errors.tanggal_register">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    <span x-text="createForm.errors.tanggal_register"></span>
                                </p>
                            </template>
                        </div>

                        <!-- Nama Pelanggan -->
                        <div>
                            <label for="nama_pelanggan_create" class="block text-xs font-bold text-slate-700 mb-1">
                                Nama Pelanggan / Outlet <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                     :class="(createForm.touched.nama_pelanggan && createForm.errors.nama_pelanggan) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="store" class="w-4 h-4"></i>
                                </div>
                                <input type="text"
                                       id="nama_pelanggan_create"
                                       name="nama_pelanggan"
                                       x-model="createForm.nama_pelanggan"
                                       @input="validateCreate('nama_pelanggan')"
                                       maxlength="100"
                                       placeholder="Nama pelanggan atau toko"
                                       :class="(createForm.touched.nama_pelanggan && createForm.errors.nama_pelanggan)
                                           ? 'border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20'
                                           : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold rounded-lg border bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 transition">
                            </div>
                            <template x-if="createForm.touched.nama_pelanggan && createForm.errors.nama_pelanggan">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    <span x-text="createForm.errors.nama_pelanggan"></span>
                                </p>
                            </template>
                        </div>

                        <!-- No HP -->
                        <div>
                            <label for="no_hp_pelanggan_create" class="block text-xs font-bold text-slate-700 mb-1">
                                No. HP / Telepon <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                     :class="(createForm.touched.no_hp_pelanggan && createForm.errors.no_hp_pelanggan) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="phone" class="w-4 h-4"></i>
                                </div>
                                <input type="text"
                                       id="no_hp_pelanggan_create"
                                       name="no_hp_pelanggan"
                                       x-model="createForm.no_hp_pelanggan"
                                       @input="validateCreate('no_hp_pelanggan')"
                                       placeholder="08xxxxxxxxxx"
                                       :class="(createForm.touched.no_hp_pelanggan && createForm.errors.no_hp_pelanggan)
                                           ? 'border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20'
                                           : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 transition">
                            </div>
                            <template x-if="createForm.touched.no_hp_pelanggan && createForm.errors.no_hp_pelanggan">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    <span x-text="createForm.errors.no_hp_pelanggan"></span>
                                </p>
                            </template>
                        </div>

                        <!-- Alamat Toko -->
                        <div class="sm:col-span-2">
                            <label for="alamat_toko_create" class="block text-xs font-bold text-slate-700 mb-1">
                                Alamat Toko
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                    <i data-lucide="map-pinned" class="w-4 h-4"></i>
                                </div>
                                <input type="text"
                                       id="alamat_toko_create"
                                       name="alamat_toko"
                                       x-model="createForm.alamat_toko"
                                       placeholder="Alamat lengkap outlet / toko..."
                                       class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Seksi 2: Penempatan & Kredit -->
                <div class="pt-2 border-t border-slate-100">
                    <div class="flex items-center gap-1.5 mb-2.5">
                        <i data-lucide="briefcase" class="w-3.5 h-3.5" style="color: var(--theme-color-1, #2563eb);"></i>
                        <h4 class="text-xs font-bold text-slate-700">Penempatan &amp; Kredit</h4>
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

                        <!-- Salesman -->
                        <div>
                            <label for="kode_salesman_create" class="block text-xs font-bold text-slate-700 mb-1">
                                Salesman <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                     :class="(createForm.touched.kode_salesman && createForm.errors.kode_salesman) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="user-check" class="w-4 h-4"></i>
                                </div>
                                <select id="kode_salesman_create"
                                        name="kode_salesman"
                                        x-model="createForm.kode_salesman"
                                        @change="validateCreate('kode_salesman')"
                                        :class="(createForm.touched.kode_salesman && createForm.errors.kode_salesman)
                                            ? 'border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20'
                                            : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                        class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 transition">
                                    <option value="">Pilih Salesman</option>
                                    @foreach ($salesmen as $s)
                                        <option value="{{ $s->kode_salesman }}">{{ $s->kode_salesman }} - {{ $s->nama_salesman }}</option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                    <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                </div>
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

                        <!-- Limit Kredit -->
                        <div>
                            <label for="limit_pelanggan_create" class="block text-xs font-bold text-slate-700 mb-1">
                                Limit Kredit (Rp)
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                    <i data-lucide="wallet" class="w-4 h-4"></i>
                                </div>
                                <input type="number"
                                       id="limit_pelanggan_create"
                                       name="limit_pelanggan"
                                       x-model="createForm.limit_pelanggan"
                                       min="0"
                                       placeholder="0"
                                       class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                            </div>
                        </div>

                        <!-- Status Aktif -->
                        <div>
                            <label for="status_aktif_pelanggan_create" class="block text-xs font-bold text-slate-700 mb-1">
                                Status Aktif <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                     :class="(createForm.touched.status_aktif_pelanggan && createForm.errors.status_aktif_pelanggan) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                                </div>
                                <select id="status_aktif_pelanggan_create"
                                        name="status_aktif_pelanggan"
                                        x-model="createForm.status_aktif_pelanggan"
                                        @change="validateCreate('status_aktif_pelanggan')"
                                        :class="(createForm.touched.status_aktif_pelanggan && createForm.errors.status_aktif_pelanggan)
                                            ? 'border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20'
                                            : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                        class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 transition">
                                    <option value="">Pilih Status</option>
                                    <option value="1">Aktif</option>
                                    <option value="0">Non Aktif</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                    <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                </div>
                            </div>
                            <template x-if="createForm.touched.status_aktif_pelanggan && createForm.errors.status_aktif_pelanggan">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    <span x-text="createForm.errors.status_aktif_pelanggan"></span>
                                </p>
                            </template>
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
