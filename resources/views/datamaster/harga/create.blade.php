<!-- ================= MODAL TAMBAH HARGA BARU ================= -->
<div x-show="isCreateModalOpen"
     x-cloak
     style="display: none;"
     class="fixed inset-0 z-50 overflow-y-auto"
     aria-labelledby="modal-create-harga-title"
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
                        <i data-lucide="tag" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h3 id="modal-create-harga-title" class="text-sm font-bold text-slate-900 tracking-tight">Tambah Harga Produk</h3>
                        <p class="text-[11px] text-slate-400">Tetapkan daftar harga jual &amp; retur produk per cabang dan kategori salesman.</p>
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
            <form id="formCreateHarga"
                  method="POST"
                  action="{{ route('harga.store') }}"
                  @submit="handleCreateSubmit($event)"
                  novalidate
                  class="p-4 sm:p-5 space-y-3 bg-white max-h-[78vh] overflow-y-auto">
                @csrf
                <input type="hidden" name="_modal" value="create">

                <!-- Seksi 1: Informasi Produk & Penempatan -->
                <div>
                    <div class="flex items-center gap-1.5 mb-2.5">
                        <i data-lucide="package" class="w-3.5 h-3.5" style="color: var(--theme-color-1, #2563eb);"></i>
                        <h4 class="text-xs font-bold text-slate-700">Informasi Produk &amp; Penempatan</h4>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 items-start">
                        <!-- Kode Harga -->
                        <div>
                            <label for="kode_harga_create" class="block text-xs font-bold text-slate-700 mb-1">
                                Kode Harga <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                     :class="(createForm.touched.kode_harga && createForm.errors.kode_harga) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="hash" class="w-4 h-4"></i>
                                </div>
                                <input type="text"
                                       id="kode_harga_create"
                                       name="kode_harga"
                                       x-model="createForm.kode_harga"
                                       @input="createForm.kode_harga = createForm.kode_harga.toUpperCase(); validateCreate('kode_harga')"
                                       maxlength="7"
                                       placeholder="Contoh: H000001"
                                       :class="(createForm.touched.kode_harga && createForm.errors.kode_harga)
                                           ? 'border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20'
                                           : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="w-full h-[36px] pl-9 pr-3 text-xs font-bold uppercase tracking-wider rounded-lg border bg-white text-slate-800 placeholder:text-slate-400 placeholder:font-medium placeholder:normal-case placeholder:tracking-normal focus:outline-hidden focus:ring-2 transition">
                            </div>
                            <template x-if="createForm.touched.kode_harga && createForm.errors.kode_harga">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    <span x-text="createForm.errors.kode_harga"></span>
                                </p>
                            </template>
                        </div>

                        <!-- Produk -->
                        <div>
                            <label for="kode_produk_create" class="block text-xs font-bold text-slate-700 mb-1">
                                Produk <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                     :class="(createForm.touched.kode_produk && createForm.errors.kode_produk) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="box" class="w-4 h-4"></i>
                                </div>
                                <select id="kode_produk_create"
                                        name="kode_produk"
                                        x-model="createForm.kode_produk"
                                        @change="validateCreate('kode_produk')"
                                        :class="(createForm.touched.kode_produk && createForm.errors.kode_produk)
                                            ? 'border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20'
                                            : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                        class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 transition">
                                    <option value="">Pilih Produk</option>
                                    @foreach ($produks as $p)
                                        <option value="{{ $p->kode_produk }}">{{ $p->kode_produk }} - {{ $p->nama_produk }}</option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                    <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                </div>
                            </div>
                            <template x-if="createForm.touched.kode_produk && createForm.errors.kode_produk">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    <span x-text="createForm.errors.kode_produk"></span>
                                </p>
                            </template>
                        </div>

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
                                    <i data-lucide="users" class="w-4 h-4"></i>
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
                    </div>
                </div>

                <!-- Seksi 2: Nominal Harga Jual -->
                <div class="pt-2 border-t border-slate-100">
                    <div class="flex items-center gap-1.5 mb-2.5">
                        <i data-lucide="banknote" class="w-3.5 h-3.5" style="color: var(--theme-color-1, #2563eb);"></i>
                        <h4 class="text-xs font-bold text-slate-700">Nominal Harga Jual</h4>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 items-start">
                        <!-- Harga Dus -->
                        <div>
                            <label for="harga_dus_create" class="block text-xs font-bold text-slate-700 mb-1">
                                Harga Dus <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                     :class="(createForm.touched.harga_dus && createForm.errors.harga_dus) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="coins" class="w-4 h-4"></i>
                                </div>
                                <input type="number"
                                       id="harga_dus_create"
                                       name="harga_dus"
                                       x-model="createForm.harga_dus"
                                       @input="validateCreate('harga_dus')"
                                       min="0"
                                       placeholder="0"
                                       :class="(createForm.touched.harga_dus && createForm.errors.harga_dus)
                                           ? 'border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20'
                                           : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 transition">
                            </div>
                            <template x-if="createForm.touched.harga_dus && createForm.errors.harga_dus">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    <span x-text="createForm.errors.harga_dus"></span>
                                </p>
                            </template>
                        </div>

                        <!-- Harga Pack -->
                        <div>
                            <label for="harga_pack_create" class="block text-xs font-bold text-slate-700 mb-1">
                                Harga Pack <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                     :class="(createForm.touched.harga_pack && createForm.errors.harga_pack) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="coins" class="w-4 h-4"></i>
                                </div>
                                <input type="number"
                                       id="harga_pack_create"
                                       name="harga_pack"
                                       x-model="createForm.harga_pack"
                                       @input="validateCreate('harga_pack')"
                                       min="0"
                                       placeholder="0"
                                       :class="(createForm.touched.harga_pack && createForm.errors.harga_pack)
                                           ? 'border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20'
                                           : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 transition">
                            </div>
                            <template x-if="createForm.touched.harga_pack && createForm.errors.harga_pack">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    <span x-text="createForm.errors.harga_pack"></span>
                                </p>
                            </template>
                        </div>

                        <!-- Harga Pcs -->
                        <div>
                            <label for="harga_pcs_create" class="block text-xs font-bold text-slate-700 mb-1">
                                Harga Pcs <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                     :class="(createForm.touched.harga_pcs && createForm.errors.harga_pcs) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="coins" class="w-4 h-4"></i>
                                </div>
                                <input type="number"
                                       id="harga_pcs_create"
                                       name="harga_pcs"
                                       x-model="createForm.harga_pcs"
                                       @input="validateCreate('harga_pcs')"
                                       min="0"
                                       placeholder="0"
                                       :class="(createForm.touched.harga_pcs && createForm.errors.harga_pcs)
                                           ? 'border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20'
                                           : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 transition">
                            </div>
                            <template x-if="createForm.touched.harga_pcs && createForm.errors.harga_pcs">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    <span x-text="createForm.errors.harga_pcs"></span>
                                </p>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Seksi 3: Nominal Harga Retur -->
                <div class="pt-2 border-t border-slate-100">
                    <div class="flex items-center gap-1.5 mb-2.5">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5" style="color: var(--theme-color-1, #2563eb);"></i>
                        <h4 class="text-xs font-bold text-slate-700">Nominal Harga Retur</h4>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 items-start">
                        <!-- Harga Retur Dus -->
                        <div>
                            <label for="harga_retur_dus_create" class="block text-xs font-bold text-slate-700 mb-1">
                                Retur Dus <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                     :class="(createForm.touched.harga_retur_dus && createForm.errors.harga_retur_dus) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="coins" class="w-4 h-4"></i>
                                </div>
                                <input type="number"
                                       id="harga_retur_dus_create"
                                       name="harga_retur_dus"
                                       x-model="createForm.harga_retur_dus"
                                       @input="validateCreate('harga_retur_dus')"
                                       min="0"
                                       placeholder="0"
                                       :class="(createForm.touched.harga_retur_dus && createForm.errors.harga_retur_dus)
                                           ? 'border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20'
                                           : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 transition">
                            </div>
                            <template x-if="createForm.touched.harga_retur_dus && createForm.errors.harga_retur_dus">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    <span x-text="createForm.errors.harga_retur_dus"></span>
                                </p>
                            </template>
                        </div>

                        <!-- Harga Retur Pack -->
                        <div>
                            <label for="harga_retur_pack_create" class="block text-xs font-bold text-slate-700 mb-1">
                                Retur Pack <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                     :class="(createForm.touched.harga_retur_pack && createForm.errors.harga_retur_pack) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="coins" class="w-4 h-4"></i>
                                </div>
                                <input type="number"
                                       id="harga_retur_pack_create"
                                       name="harga_retur_pack"
                                       x-model="createForm.harga_retur_pack"
                                       @input="validateCreate('harga_retur_pack')"
                                       min="0"
                                       placeholder="0"
                                       :class="(createForm.touched.harga_retur_pack && createForm.errors.harga_retur_pack)
                                           ? 'border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20'
                                           : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 transition">
                            </div>
                            <template x-if="createForm.touched.harga_retur_pack && createForm.errors.harga_retur_pack">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    <span x-text="createForm.errors.harga_retur_pack"></span>
                                </p>
                            </template>
                        </div>

                        <!-- Harga Retur Pcs -->
                        <div>
                            <label for="harga_retur_pcs_create" class="block text-xs font-bold text-slate-700 mb-1">
                                Retur Pcs <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                     :class="(createForm.touched.harga_retur_pcs && createForm.errors.harga_retur_pcs) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="coins" class="w-4 h-4"></i>
                                </div>
                                <input type="number"
                                       id="harga_retur_pcs_create"
                                       name="harga_retur_pcs"
                                       x-model="createForm.harga_retur_pcs"
                                       @input="validateCreate('harga_retur_pcs')"
                                       min="0"
                                       placeholder="0"
                                       :class="(createForm.touched.harga_retur_pcs && createForm.errors.harga_retur_pcs)
                                           ? 'border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20'
                                           : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 transition">
                            </div>
                            <template x-if="createForm.touched.harga_retur_pcs && createForm.errors.harga_retur_pcs">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    <span x-text="createForm.errors.harga_retur_pcs"></span>
                                </p>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Seksi 4: Status & Pajak -->
                <div class="pt-2 border-t border-slate-100">
                    <div class="flex items-center gap-1.5 mb-2.5">
                        <i data-lucide="sliders-horizontal" class="w-3.5 h-3.5" style="color: var(--theme-color-1, #2563eb);"></i>
                        <h4 class="text-xs font-bold text-slate-700">Status &amp; Pajak</h4>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 items-start">
                        <!-- Status PPN -->
                        <div>
                            <label for="status_ppn_create" class="block text-xs font-bold text-slate-700 mb-1">
                                Status PPN
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                    <i data-lucide="percent" class="w-4 h-4"></i>
                                </div>
                                <select id="status_ppn_create"
                                        name="status_ppn"
                                        x-model="createForm.status_ppn"
                                        class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                                    <option value="">Tanpa Keterangan</option>
                                    <option value="IN">Include PPN (IN)</option>
                                    <option value="EX">Exclude PPN (EX)</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                    <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Status Promo -->
                        <div>
                            <label for="status_promo_create" class="block text-xs font-bold text-slate-700 mb-1">
                                Status Promo <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                     :class="(createForm.touched.status_promo && createForm.errors.status_promo) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="sparkles" class="w-4 h-4"></i>
                                </div>
                                <select id="status_promo_create"
                                        name="status_promo"
                                        x-model="createForm.status_promo"
                                        @change="validateCreate('status_promo')"
                                        :class="(createForm.touched.status_promo && createForm.errors.status_promo)
                                            ? 'border-rose-500 ring-1 ring-rose-500 focus:border-rose-500 focus:ring-rose-500/20'
                                            : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                        class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 transition">
                                    <option value="">Status Promo</option>
                                    <option value="0">Normal (Non Promo)</option>
                                    <option value="1">Harga Promo</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                    <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                </div>
                            </div>
                            <template x-if="createForm.touched.status_promo && createForm.errors.status_promo">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    <span x-text="createForm.errors.status_promo"></span>
                                </p>
                            </template>
                        </div>

                        <!-- Status Aktif -->
                        <div>
                            <label for="status_aktif_harga_create" class="block text-xs font-bold text-slate-700 mb-1">
                                Status Aktif <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 transition-colors"
                                     :class="(createForm.touched.status_aktif_harga && createForm.errors.status_aktif_harga) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                                </div>
                                <select id="status_aktif_harga_create"
                                        name="status_aktif_harga"
                                        x-model="createForm.status_aktif_harga"
                                        @change="validateCreate('status_aktif_harga')"
                                        :class="(createForm.touched.status_aktif_harga && createForm.errors.status_aktif_harga)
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
                            <template x-if="createForm.touched.status_aktif_harga && createForm.errors.status_aktif_harga">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    <span x-text="createForm.errors.status_aktif_harga"></span>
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
