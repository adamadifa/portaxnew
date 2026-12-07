@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#2563eb';
    $themeColor2 = $general_setting->theme_color_2 ?? '#1d4ed8';
@endphp

<x-app-layout>
    <x-slot:title>COA Portax</x-slot:title>

    <div x-data="coaPortaxManagement()"
         class="w-full space-y-3.5"
         style="--theme-color-1: {{ $themeColor1 }}; --theme-color-2: {{ $themeColor2 }};">

        <!-- 1. PAGE TITLE BAR -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-1.5 text-[11px] font-semibold text-slate-400 mb-0.5">
                    <a href="{{ route('dashboard') }}" class="hover:text-slate-600 transition-colors">Home</a>
                    <span>/</span>
                    <span>Accounting</span>
                    <span>/</span>
                    <span class="font-bold" style="color: {{ $themeColor1 }};">COA Portax</span>
                </div>
                <h1 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">Chart of Accounts Portax</h1>
                <p class="text-xs text-slate-500">Kelola daftar kode akun Portax untuk jurnal umum dan pemetaan akun.</p>
            </div>

            <div class="shrink-0">
                <button type="button"
                        @click="openCreateModal()"
                        style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                        class="inline-flex items-center justify-center gap-1.5 h-[34px] px-4 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer whitespace-nowrap">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Tambah COA Portax</span>
                </button>
            </div>
        </div>

        <!-- 2. FILTER TOOLBAR (NO-LABEL) -->
        <div class="rounded-xl bg-white border border-slate-200/80 p-3 shadow-2xs">
            <form method="GET" action="{{ route('coaportax.index') }}">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2 items-center">
                    <div class="lg:col-span-7 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="search" class="w-3.5 h-3.5"></i>
                        </div>
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Cari kode akun, nama akun, atau sub akun..."
                               class="w-full h-[34px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                    </div>

                    <div class="lg:col-span-3 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="layers" class="w-3.5 h-3.5"></i>
                        </div>
                        <select name="level"
                                class="w-full h-[34px] pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-700 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                            <option value="">Semua Level</option>
                            @for ($lvl = 0; $lvl <= 4; $lvl++)
                                <option value="{{ $lvl }}" {{ (string) request('level') === (string) $lvl ? 'selected' : '' }}>Level {{ $lvl }}</option>
                            @endfor
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                        </div>
                    </div>

                    <div class="lg:col-span-2 flex items-center gap-1.5">
                        <button type="submit"
                                style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                                class="flex-1 inline-flex items-center justify-center gap-1.5 h-[34px] px-3.5 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer">
                            <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                            <span>Cari</span>
                        </button>

                        @if(request('search') || (request('level') !== null && request('level') !== ''))
                            <a href="{{ route('coaportax.index') }}"
                               title="Reset Filter"
                               class="inline-flex items-center justify-center h-[34px] px-3 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-xs font-bold transition">
                                <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <!-- 3. DATA TABLE -->
        <div class="rounded-xl bg-white border border-slate-200/80 shadow-2xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                            <th colspan="8" class="px-3.5 py-2">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="git-branch" class="w-3.5 h-3.5 text-white/80"></i>
                                        <span class="text-xs font-bold">Daftar COA Portax</span>
                                    </div>
                                    <span class="text-[11px] font-semibold text-white/80 font-mono-num">
                                        Total: {{ $coas->total() }} Akun
                                    </span>
                                </div>
                            </th>
                        </tr>
                        <tr class="text-[11px] font-bold uppercase tracking-wider text-white/90" style="background-color: {{ $themeColor2 }};">
                            <th class="py-2 px-3">No</th>
                            <th class="py-2 px-3">Kode Akun</th>
                            <th class="py-2 px-3 min-w-[240px]">Nama Akun</th>
                            <th class="py-2 px-3">Sub Akun</th>
                            <th class="py-2 px-3 text-center">Level</th>
                            <th class="py-2 px-3 text-center">Jenis</th>
                            <th class="py-2 px-3 text-center">Kategori</th>
                            <th class="py-2 px-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($coas as $d)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-1.5 px-3 font-mono-num text-slate-500">
                                    {{ $loop->iteration + ($coas->firstItem() ?? 1) - 1 }}
                                </td>
                                <td class="py-1.5 px-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold font-mono-num bg-slate-100 text-slate-800">
                                        {{ $d->kode_akun }}
                                    </span>
                                </td>
                                <td class="py-1.5 px-3 font-bold text-slate-800">{{ $d->nama_akun }}</td>
                                <td class="py-1.5 px-3 font-mono-num text-slate-600">{{ $d->sub_akun ?: '-' }}</td>
                                <td class="py-1.5 px-3 text-center font-mono-num text-slate-700">{{ $d->level ?? '-' }}</td>
                                <td class="py-1.5 px-3 text-center font-mono-num text-slate-600">{{ $d->jenis_akun ?: '-' }}</td>
                                <td class="py-1.5 px-3 text-center font-mono-num text-slate-600">{{ $d->kode_kategori ?: '-' }}</td>
                                <td class="py-1.5 px-3">
                                    <div class="flex items-center justify-center gap-1">
                                        <button type="button"
                                                @click="openEditModal(@js($d))"
                                                title="Edit"
                                                class="w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 flex items-center justify-center transition cursor-pointer">
                                            <i data-lucide="pencil" class="w-3 h-3"></i>
                                        </button>
                                        <form method="POST" action="{{ route('coaportax.destroy', $d->kode_akun) }}" class="inline-flex m-0 p-0 deleteform">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    onclick="confirmDeleteCoaPortax(this.closest('form'), '{{ $d->kode_akun }}')"
                                                    title="Hapus"
                                                    class="w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition cursor-pointer">
                                                <i data-lucide="trash-2" class="w-3 h-3"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-10 text-center text-slate-400 text-xs">Tidak ada data COA Portax ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($coas->hasPages())
                <div class="px-3.5 py-2.5 border-t border-slate-100 bg-slate-50/50">
                    {{ $coas->links('vendor.pagination.v2') }}
                </div>
            @endif
        </div>

        <!-- 4. MODAL CREATE / EDIT -->
        <div x-show="isModalOpen"
             x-cloak
             style="display: none;"
             class="fixed inset-0 z-50 overflow-y-auto"
             role="dialog"
             aria-modal="true">
            <div @click="bounceModal()" class="fixed inset-0 bg-slate-900/55 backdrop-blur-xs"></div>
            <div class="flex min-h-full items-center justify-center p-4" @click.self="bounceModal()">
                <div :class="{ 'scale-[1.015] shadow-2xl': isBouncing }"
                     class="relative w-full max-w-md rounded-xl bg-white shadow-xl border border-slate-200/80 overflow-hidden transition-all duration-150">
                    <div class="px-5 py-3.5 border-b border-slate-200/80 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <i data-lucide="git-branch" class="w-4 h-4" style="color: {{ $themeColor1 }};"></i>
                            <h3 class="text-sm font-bold text-slate-900" x-text="mode === 'create' ? 'Tambah COA Portax' : 'Edit COA Portax'"></h3>
                        </div>
                        <button type="button" @click="closeModal()" class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center cursor-pointer">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>

                    <form method="POST"
                          :action="mode === 'create' ? '{{ route('coaportax.store') }}' : `{{ url('coaportax') }}/${form.kode_akun}`"
                          @submit="handleSubmit($event)"
                          novalidate
                          class="p-5 space-y-2.5">
                        @csrf
                        <template x-if="mode === 'edit'">
                            <input type="hidden" name="_method" value="PUT">
                        </template>

                        <div>
                            <label for="coaportax_kode" class="block text-xs font-bold text-slate-700 mb-1">
                                Kode Akun <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10"
                                     :class="errors.kode_akun ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="hash" class="w-4 h-4"></i>
                                </div>
                                <input type="text"
                                       id="coaportax_kode"
                                       name="kode_akun"
                                       x-model="form.kode_akun"
                                       @input="delete errors.kode_akun"
                                       :readonly="mode === 'edit'"
                                       maxlength="6"
                                       placeholder="11101"
                                       :class="[mode === 'edit' ? 'bg-slate-50 text-slate-500 cursor-not-allowed' : 'bg-white text-slate-800', errors.kode_akun ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20']"
                                       class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border focus:outline-hidden focus:ring-2">
                            </div>
                            <template x-if="errors.kode_akun">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                    <span x-text="errors.kode_akun"></span>
                                </p>
                            </template>
                        </div>

                        <div>
                            <label for="coaportax_nama" class="block text-xs font-bold text-slate-700 mb-1">
                                Nama Akun <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10"
                                     :class="errors.nama_akun ? 'text-rose-500' : 'text-slate-400'">
                                    <i data-lucide="file-text" class="w-4 h-4"></i>
                                </div>
                                <input type="text"
                                       id="coaportax_nama"
                                       name="nama_akun"
                                       x-model="form.nama_akun"
                                       @input="delete errors.nama_akun"
                                       placeholder="Nama Akun"
                                       :class="errors.nama_akun ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-200 focus:border-[var(--theme-color-1)] focus:ring-[var(--theme-color-1)]/20'"
                                       class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold rounded-lg border bg-white text-slate-800 focus:outline-hidden focus:ring-2">
                            </div>
                            <template x-if="errors.nama_akun">
                                <p class="field-error-msg text-[11px] font-semibold text-rose-600 mt-1 pl-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                    <span x-text="errors.nama_akun"></span>
                                </p>
                            </template>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            <div>
                                <label for="coaportax_sub" class="block text-xs font-bold text-slate-700 mb-1">Sub Akun</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                        <i data-lucide="git-branch" class="w-4 h-4"></i>
                                    </div>
                                    <select id="coaportax_sub"
                                            name="sub_akun"
                                            x-model="form.sub_akun"
                                            class="select2 w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 appearance-none focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                        <option value="">-- Tidak Ada --</option>
                                        @foreach ($parentCoas as $p)
                                            <option value="{{ $p->kode_akun }}">{{ $p->kode_akun }} - {{ $p->nama_akun }}</option>
                                        @endforeach
                                    </select>
                                    <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                        <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label for="coaportax_level" class="block text-xs font-bold text-slate-700 mb-1">Level</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                        <i data-lucide="layers" class="w-4 h-4"></i>
                                    </div>
                                    <select id="coaportax_level"
                                            name="level"
                                            x-model="form.level"
                                            class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 appearance-none focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                        @for ($lvl = 0; $lvl <= 4; $lvl++)
                                            <option value="{{ $lvl }}">Level {{ $lvl }}</option>
                                        @endfor
                                    </select>
                                    <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                        <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            <div>
                                <label for="coaportax_jenis" class="block text-xs font-bold text-slate-700 mb-1">Jenis Akun</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                        <i data-lucide="tag" class="w-4 h-4"></i>
                                    </div>
                                    <select id="coaportax_jenis"
                                            name="jenis_akun"
                                            x-model="form.jenis_akun"
                                            class="w-full h-[36px] pl-9 pr-8 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 appearance-none focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                        <option value="">-- Pilih Jenis --</option>
                                        <option value="1">1 - Neraca</option>
                                        <option value="2">2 - Laba Rugi</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                        <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label for="coaportax_kategori" class="block text-xs font-bold text-slate-700 mb-1">Kode Kategori</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                        <i data-lucide="folder" class="w-4 h-4"></i>
                                    </div>
                                    <input type="text"
                                           id="coaportax_kategori"
                                           name="kode_kategori"
                                           x-model="form.kode_kategori"
                                           maxlength="3"
                                           placeholder="C00"
                                           class="w-full h-[36px] pl-9 pr-3 text-xs font-semibold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                            <button type="button" @click="closeModal()" class="h-[34px] px-4 rounded-lg border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 cursor-pointer">Batal</button>
                            <button type="submit"
                                    :disabled="isSubmitting"
                                    :class="{ 'opacity-75 cursor-not-allowed pointer-events-none': isSubmitting }"
                                    style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                                    class="h-[34px] px-4 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 cursor-pointer inline-flex items-center gap-1.5">
                                <span x-show="!isSubmitting">Simpan Data</span>
                                <span x-show="isSubmitting">Menyimpan...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function confirmDeleteCoaPortax(form, kode) {
            Swal.fire({
                title: 'Hapus Akun COA Portax?',
                text: `Akun ${kode} akan dihapus permanen.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                buttonsStyling: false,
                customClass: {
                    popup: 'v2-delete-modal rounded-xl',
                    confirmButton: 'inline-flex items-center justify-center h-[34px] px-4 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition shadow-xs cursor-pointer',
                    cancelButton: 'inline-flex items-center justify-center h-[34px] px-4 rounded-lg border border-slate-200 bg-white text-slate-700 text-xs font-bold hover:bg-slate-50 transition shadow-2xs cursor-pointer mr-2'
                }
            }).then((result) => {
                if (result.isConfirmed) form.submit();
            });
        }

        function coaPortaxManagement() {
            return {
                isModalOpen: false,
                isBouncing: false,
                isSubmitting: false,
                mode: 'create',
                form: { kode_akun: '', nama_akun: '', sub_akun: '', level: 1, jenis_akun: '', kode_kategori: 'C00' },
                errors: {},

                syncSelect2SubAkun() {
                    this.$nextTick(() => {
                        if (window.jQuery && window.jQuery('#coaportax_sub').length) {
                            window.jQuery('#coaportax_sub').val(this.form.sub_akun || '').trigger('change.select2');
                        }
                        if (window.lucide) window.lucide.createIcons();
                    });
                },

                openCreateModal() {
                    this.mode = 'create';
                    this.form = { kode_akun: '', nama_akun: '', sub_akun: '', level: 1, jenis_akun: '', kode_kategori: 'C00' };
                    this.errors = {};
                    this.isModalOpen = true;
                    this.syncSelect2SubAkun();
                },

                openEditModal(item) {
                    this.mode = 'edit';
                    this.form = {
                        kode_akun: item.kode_akun ?? '',
                        nama_akun: item.nama_akun ?? '',
                        sub_akun: item.sub_akun ?? '',
                        level: item.level ?? 1,
                        jenis_akun: item.jenis_akun ?? '',
                        kode_kategori: item.kode_kategori ?? 'C00',
                    };
                    this.errors = {};
                    this.isModalOpen = true;
                    this.syncSelect2SubAkun();
                },

                closeModal() {
                    this.isModalOpen = false;
                },

                bounceModal() {
                    this.isBouncing = true;
                    setTimeout(() => { this.isBouncing = false; }, 150);
                },

                handleSubmit(event) {
                    this.errors = {};
                    if (!this.form.kode_akun.trim()) this.errors.kode_akun = 'Kode akun wajib diisi.';
                    if (!this.form.nama_akun.trim()) this.errors.nama_akun = 'Nama akun wajib diisi.';
                    if (Object.keys(this.errors).length > 0) {
                        event.preventDefault();
                        const firstId = this.errors.kode_akun ? 'coaportax_kode' : 'coaportax_nama';
                        this.$nextTick(() => document.getElementById(firstId)?.focus());
                        return;
                    }
                    this.isSubmitting = true;
                }
            };
        }
    </script>
    @endpush
</x-app-layout>
