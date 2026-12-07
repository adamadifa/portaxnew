<!-- ================= SHARED MODAL CREATE / EDIT MUTASI GUDANG CABANG ================= -->
<div x-show="isModalOpen"
     x-cloak
     style="display: none;"
     class="fixed inset-0 z-50 overflow-y-auto"
     role="dialog"
     aria-modal="true">

    <!-- Static Backdrop -->
    <div x-show="isModalOpen"
         @click="bounceModal()"
         class="fixed inset-0 bg-slate-900/55 backdrop-blur-xs transition-opacity"></div>

    <div class="flex min-h-full items-center justify-center p-4" @click.self="bounceModal()">
        <div x-show="isModalOpen"
             :class="{ 'scale-[1.015] shadow-2xl': isBouncing }"
             class="relative transform overflow-hidden rounded-xl bg-white text-left shadow-xl transition-all duration-150 sm:my-6 w-full max-w-3xl border border-slate-200/80">

            <div class="px-5 py-3.5 bg-white border-b border-slate-200/80 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 border border-slate-200/80 bg-slate-50"
                         style="color: {{ $themeColor1 }};">
                        <i data-lucide="{{ $modalIcon }}" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 tracking-tight"
                            x-text="mode === 'create' ? '{{ $createTitle }}' : '{{ $editTitle }}'"></h3>
                        <p class="text-[11px] text-slate-400">{{ $modalSubtitle }}</p>
                    </div>
                </div>

                <button type="button"
                        @click="closeModal()"
                        title="Tutup"
                        class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-400 hover:text-slate-600 flex items-center justify-center transition-colors cursor-pointer shrink-0">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <form id="formMutasi"
                  method="POST"
                  :action="mode === 'create' ? '{{ $storeUrl }}' : `{{ $baseUrl }}/${form.no_mutasi}`"
                  @submit="handleSubmit($event)"
                  novalidate
                  class="p-4 sm:p-5 space-y-3 bg-white max-h-[80vh] overflow-y-auto">
                @csrf
                <template x-if="mode === 'edit'">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <!-- Seksi 1: Informasi Transaksi -->
                <div>
                    <div class="flex items-center gap-1.5 mb-2.5">
                        <i data-lucide="file-text" class="w-3.5 h-3.5" style="color: var(--theme-color-1, #2563eb);"></i>
                        <h4 class="text-xs font-bold text-slate-700">Informasi Transaksi</h4>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 items-start">
                        <!-- Tanggal (Flatpickr) -->
                        <div>
                            <label for="tanggal_mutasi" class="block text-xs font-bold text-slate-700 mb-1">
                                Tanggal <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10"
                                     :class="(form.touched.tanggal && form.errors.tanggal) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="calendar" class="w-4 h-4"></i>
                                </div>
                                <input type="text"
                                       id="tanggal_mutasi"
                                       name="tanggal"
                                       x-model="form.tanggal"
                                       @change="validate('tanggal')"
                                       placeholder="Pilih Tanggal"
                                       readonly
                                       :class="(form.touched.tanggal && form.errors.tanggal) ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="flatpickr-date w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 transition cursor-pointer">
                            </div>
                            <template x-if="form.touched.tanggal && form.errors.tanggal">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                    <span x-text="form.errors.tanggal"></span>
                                </p>
                            </template>
                        </div>

                        <!-- Cabang -->
                        @if(in_array(auth()->user()->kode_cabang ?? 'PST', ['PST', ''], true))
<div>
                            <label for="kode_cabang_mutasi" class="block text-xs font-bold text-slate-700 mb-1">
                                Cabang <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10"
                                     :class="(form.touched.kode_cabang && form.errors.kode_cabang) ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="building-2" class="w-4 h-4"></i>
                                </div>
                                <select id="kode_cabang_mutasi"
                                        name="kode_cabang"
                                        x-model="form.kode_cabang"
                                        @change="validate('kode_cabang')"
                                        :class="(form.touched.kode_cabang && form.errors.kode_cabang) ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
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
                            <template x-if="form.touched.kode_cabang && form.errors.kode_cabang">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                    <span x-text="form.errors.kode_cabang"></span>
                                </p>
                            </template>
                        </div>
@else
<input type="hidden" name="kode_cabang" value="{{ auth()->user()->kode_cabang }}">
@endif

                        @if (!empty($showNoSuratJalan))
                            <div>
                                <label for="no_surat_jalan_mutasi" class="block text-xs font-bold text-slate-700 mb-1">
                                    No. Surat Jalan
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                        <i data-lucide="hash" class="w-4 h-4"></i>
                                    </div>
                                    <input type="text"
                                           id="no_surat_jalan_mutasi"
                                           name="no_surat_jalan"
                                           x-model="form.no_surat_jalan"
                                           maxlength="25"
                                           placeholder="Kosongkan untuk auto-generate"
                                           class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                                </div>
                            </div>
                        @endif

                        @if (!empty($showJenisMutasi))
                            <div>
                                <label for="jenis_mutasi_mutasi" class="block text-xs font-bold text-slate-700 mb-1">
                                    Jenis Reject <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10"
                                         :class="(form.touched.jenis_mutasi && form.errors.jenis_mutasi) ? 'text-rose-500' : 'text-slate-400'">
                                        <i data-lucide="tag" class="w-4 h-4"></i>
                                    </div>
                                    <select id="jenis_mutasi_mutasi"
                                            name="jenis_mutasi"
                                            x-model="form.jenis_mutasi"
                                            @change="validate('jenis_mutasi')"
                                            :class="(form.touched.jenis_mutasi && form.errors.jenis_mutasi) ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                            class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border bg-white text-slate-800 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 transition">
                                        <option value="">Pilih Jenis Reject</option>
                                        @foreach ($jenisMutasis as $jm)
                                            <option value="{{ $jm->kode_jenis_mutasi }}">{{ $jm->kode_jenis_mutasi }} - {{ $jm->jenis_mutasi }}</option>
                                        @endforeach
                                    </select>
                                    <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                        <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                    </div>
                                </div>
                                <template x-if="form.touched.jenis_mutasi && form.errors.jenis_mutasi">
                                    <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                        <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                        <span x-text="form.errors.jenis_mutasi"></span>
                                    </p>
                                </template>
                            </div>
                        @endif
                    </div>

                    <!-- Keterangan -->
                    <div class="mt-2.5">
                            <label for="keterangan_mutasi" class="block text-xs font-bold text-slate-700 mb-1">
                                Keterangan
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                    <i data-lucide="message-square" class="w-4 h-4"></i>
                                </div>
                                <input type="text"
                                       id="keterangan_mutasi"
                                       name="keterangan"
                                       x-model="form.keterangan"
                                       maxlength="255"
                                       placeholder="Catatan tambahan (opsional)"
                                       class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                            </div>
                        </div>
                </div>

                <!-- Seksi 2: Detail Produk -->
                <div class="pt-2 border-t border-slate-100">
                    <div class="flex items-center gap-1.5 mb-2.5">
                        <i data-lucide="package" class="w-3.5 h-3.5" style="color: var(--theme-color-1, #2563eb);"></i>
                        <h4 class="text-xs font-bold text-slate-700">Detail Item Produk (Dus / Pack / Pcs)</h4>
                    </div>

                    <div class="rounded-lg border border-slate-200 overflow-hidden max-h-[280px] overflow-y-auto">
                        <table class="w-full text-left border-collapse">
                            <thead class="sticky top-0 text-[11px] font-bold uppercase tracking-wider text-white/90" style="background-color: {{ $themeColor2 }};">
                                <tr>
                                    <th class="py-1.5 px-3">Kode</th>
                                    <th class="py-1.5 px-3">Nama Produk</th>
                                    <th class="py-1.5 px-2 w-24 text-right">Dus</th>
                                    <th class="py-1.5 px-2 w-24 text-right">Pack</th>
                                    <th class="py-1.5 px-2 w-24 text-right">Pcs</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs">
                                @foreach ($produks as $idx => $p)
                                    <tr class="hover:bg-slate-50/80">
                                        <td class="py-1 px-3 font-mono-num font-semibold text-slate-700">{{ $p->kode_produk }}</td>
                                        <td class="py-1 px-3 font-medium text-slate-800">{{ $p->nama_produk }}</td>
                                        <td class="py-1 px-2">
                                            <input type="hidden" name="items[{{ $idx }}][kode_produk]" value="{{ $p->kode_produk }}">
                                            <input type="number"
                                                   name="items[{{ $idx }}][dus]"
                                                   x-model="form.items['{{ $p->kode_produk }}'].dus"
                                                   min="0"
                                                   placeholder="0"
                                                   class="w-full h-[28px] px-2 text-right text-xs font-semibold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                        </td>
                                        <td class="py-1 px-2">
                                            <input type="number"
                                                   name="items[{{ $idx }}][pack]"
                                                   x-model="form.items['{{ $p->kode_produk }}'].pack"
                                                   min="0"
                                                   placeholder="0"
                                                   class="w-full h-[28px] px-2 text-right text-xs font-semibold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                        </td>
                                        <td class="py-1 px-2">
                                            <input type="number"
                                                   name="items[{{ $idx }}][pcs]"
                                                   x-model="form.items['{{ $p->kode_produk }}'].pcs"
                                                   min="0"
                                                   placeholder="0"
                                                   class="w-full h-[28px] px-2 text-right text-xs font-semibold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Modal Actions Footer -->
                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button"
                            @click="closeModal()"
                            class="btnCancelModal h-[34px] px-4 rounded-lg border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            :disabled="isSubmitting"
                            :class="{ 'opacity-75 cursor-not-allowed pointer-events-none': isSubmitting }"
                            style="background: linear-gradient(135deg, var(--theme-color-1, #2563eb), var(--theme-color-2, #1d4ed8));"
                            class="h-[34px] px-4 rounded-lg text-white text-xs font-bold transition shadow-xs hover:opacity-90 flex items-center gap-1.5 cursor-pointer">
                        <template x-if="!isSubmitting">
                            <span class="inline-flex items-center gap-1.5">
                                <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                <span>Simpan Data</span>
                            </span>
                        </template>
                        <template x-if="isSubmitting">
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
