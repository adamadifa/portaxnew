@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#2563eb';
    $themeColor2 = $general_setting->theme_color_2 ?? '#1d4ed8';
@endphp

<x-app-layout>
    <x-slot:title>Data Harga Supplier</x-slot:title>

    <div x-data="hargaSupplierManagement()"
         class="w-full space-y-3.5"
         style="--theme-color-1: {{ $themeColor1 }}; --theme-color-2: {{ $themeColor2 }};">

        <!-- ================= 1. PAGE TITLE BAR ================= -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-1.5 text-[11px] font-semibold text-slate-400 mb-0.5">
                    <a href="{{ route('dashboard') }}" class="hover:text-slate-600 transition-colors">Home</a>
                    <span>/</span>
                    <span>Data Master</span>
                    <span>/</span>
                    <span class="font-bold" style="color: {{ $themeColor1 }};">Harga Supplier</span>
                </div>
                <h1 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">Data Harga Supplier</h1>
                <p class="text-xs text-slate-500">Kelola daftar harga pembelian supplier per produk.</p>
            </div>

            <div class="shrink-0">
                <button type="button"
                        @click="openCreateModal()"
                        style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                        class="inline-flex items-center justify-center gap-1.5 h-[34px] px-4 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer whitespace-nowrap">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Tambah Harga</span>
                </button>
            </div>
        </div>

        <!-- ================= 2. STATISTIC CARDS STRIP ================= -->
        <div class="relative overflow-hidden rounded-xl text-white shadow-xs hover:shadow-md transition duration-200"
             style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});">
            <div class="grid grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-white/15 relative z-10">
                <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Total Item</span>
                        <span class="text-lg sm:text-xl font-black text-white font-mono-num block leading-tight">{{ number_format($stats['total']) }}</span>
                        <span class="text-[10px] text-white/55 block">Produk terdata</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                        <i data-lucide="tags" class="w-9 h-9"></i>
                    </div>
                </div>

                <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Rata-Rata Harga</span>
                        <span class="text-lg sm:text-xl font-black text-white font-mono-num block leading-tight">Rp {{ number_format($stats['avg_harga'], 0, ',', '.') }}</span>
                        <span class="text-[10px] text-white/55 block">Per unit produk</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                        <i data-lucide="banknote" class="w-9 h-9"></i>
                    </div>
                </div>

                <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Harga Tertinggi</span>
                        <span class="text-lg sm:text-xl font-black text-white font-mono-num block leading-tight">Rp {{ number_format($stats['max_harga'], 0, ',', '.') }}</span>
                        <span class="text-[10px] text-white/55 block">Nominal maksimal</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                        <i data-lucide="trending-up" class="w-9 h-9"></i>
                    </div>
                </div>

                <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Produk Aktif</span>
                        <span class="text-lg sm:text-xl font-black text-white font-mono-num block leading-tight">{{ number_format($stats['produk']) }}</span>
                        <span class="text-[10px] text-white/55 block">SKU terdaftar</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                        <i data-lucide="package" class="w-9 h-9"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= 3. FILTER TOOLBAR (NO-LABEL) ================= -->
        <div class="rounded-xl bg-white border border-slate-200/80 p-3 shadow-2xs">
            <form method="GET" action="{{ route('hargasupplier.index') }}">
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                    <div class="relative flex-1 min-w-0">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="search" class="w-3.5 h-3.5"></i>
                        </div>
                        <input type="text"
                               id="search_search"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Cari kode produk atau nama produk..."
                               class="w-full h-[34px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                    </div>

                    <div class="flex items-center gap-1.5 shrink-0">
                        <button type="submit"
                                style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 h-[34px] px-5 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer">
                            <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                            <span>Cari</span>
                        </button>

                        @if(request('search'))
                            <a href="{{ route('hargasupplier.index') }}"
                               title="Reset Filter"
                               class="inline-flex items-center justify-center h-[34px] px-3 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-xs font-bold transition">
                                <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <!-- ================= 4. DATA TABLE (KOMPAK ~36px) ================= -->
        <div class="rounded-xl bg-white border border-slate-200/80 shadow-2xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                            <th colspan="6" class="px-3.5 py-2">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="tags" class="w-3.5 h-3.5 text-white/80"></i>
                                        <span class="text-xs font-bold">Daftar Harga Supplier</span>
                                    </div>
                                    <span class="text-[11px] font-semibold text-white/80 font-mono-num">
                                        Total: {{ method_exists($hargasupplier, 'total') ? $hargasupplier->total() : $hargasupplier->count() }} Data
                                    </span>
                                </div>
                            </th>
                        </tr>
                        <tr class="text-[11px] font-bold uppercase tracking-wider text-white/90" style="background-color: {{ $themeColor2 }};">
                            <th class="py-2 px-3">No</th>
                            <th class="py-2 px-3">Kode Produk</th>
                            <th class="py-2 px-3 min-w-[200px]">Nama Produk</th>
                            <th class="py-2 px-3">Satuan</th>
                            <th class="py-2 px-3 text-right">Harga Supplier</th>
                            <th class="py-2 px-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($hargasupplier as $d)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-1.5 px-3 font-mono-num text-slate-500">
                                    {{ $loop->iteration + ($hargasupplier->firstItem() ?? 1) - 1 }}
                                </td>
                                <td class="py-1.5 px-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold font-mono-num bg-slate-100 text-slate-800">
                                        {{ $d->kode_produk }}
                                    </span>
                                </td>
                                <td class="py-1.5 px-3 font-bold text-slate-800">
                                    {{ $d->produk->nama_produk ?? '-' }}
                                </td>
                                <td class="py-1.5 px-3 text-slate-600">
                                    {{ $d->produk->satuan ?? '-' }}
                                </td>
                                <td class="py-1.5 px-3 text-right font-mono-num font-bold text-slate-800">
                                    Rp {{ number_format($d->harga, 0, ',', '.') }}
                                </td>
                                <td class="py-1.5 px-3">
                                    <div class="flex items-center justify-center gap-1">
                                        <button type="button"
                                                @click="openEditModal({{ json_encode([
                                                    'kode_produk' => $d->kode_produk,
                                                    'nama_produk' => $d->produk->nama_produk ?? '',
                                                    'harga' => $d->harga,
                                                ]) }})"
                                                title="Edit Harga Supplier"
                                                class="w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 flex items-center justify-center transition cursor-pointer">
                                            <i data-lucide="pencil" class="w-3 h-3"></i>
                                        </button>

                                        <form method="POST"
                                              action="{{ route('hargasupplier.destroy', $d->kode_produk) }}"
                                              class="inline-flex m-0 p-0 deleteform">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    onclick="confirmDeleteHargaSupplier(this.closest('form'), @js($d->kode_produk), @js($d->produk->nama_produk ?? $d->kode_produk))"
                                                    title="Hapus Harga Supplier"
                                                    class="btn-delete w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition cursor-pointer">
                                                <i data-lucide="trash-2" class="w-3 h-3"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-10 text-center text-slate-400">
                                    <div class="flex flex-col items-center justify-center gap-1.5">
                                        <i data-lucide="tags" class="w-8 h-8 text-slate-300"></i>
                                        <p class="font-bold text-slate-700 text-xs">Tidak ada data harga supplier</p>
                                        <p class="text-[11px] text-slate-400">Silakan tambah data atau sesuaikan pencarian Anda.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($hargasupplier->hasPages())
                <div class="px-3.5 py-2.5 border-t border-slate-100 bg-slate-50/50">
                    {{ $hargasupplier->links('vendor.pagination.v2') }}
                </div>
            @endif
        </div>

        @include('datamaster.hargasupplier.create')
        @include('datamaster.hargasupplier.edit')

    </div>

    @push('scripts')
    <script>
        function confirmDeleteHargaSupplier(form, kodeProduk, namaProduk) {
            Swal.fire({
                title: 'Hapus Harga Supplier?',
                text: `Harga supplier ${kodeProduk} (${namaProduk}) akan dihapus permanen.`,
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
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }

        function hargaSupplierManagement() {
            return {
                isCreateModalOpen: {{ ($errors->any() && old('_modal') === 'create') ? 'true' : 'false' }},
                isEditModalOpen: {{ ($errors->any() && old('_modal') === 'edit') ? 'true' : 'false' }},
                createBouncing: false,
                editBouncing: false,
                isSubmittingCreate: false,
                isSubmittingEdit: false,

                createForm: {
                    kode_produk: @json(old('_modal') === 'create' ? old('kode_produk', '') : ''),
                    harga: @json(old('_modal') === 'create' ? old('harga', '') : ''),
                    touched: {
                        kode_produk: {{ old('_modal') === 'create' && $errors->has('kode_produk') ? 'true' : 'false' }},
                        harga: {{ old('_modal') === 'create' && $errors->has('harga') ? 'true' : 'false' }},
                    },
                    errors: {
                        kode_produk: @json(old('_modal') === 'create' ? ($errors->first('kode_produk') ?? '') : ''),
                        harga: @json(old('_modal') === 'create' ? ($errors->first('harga') ?? '') : ''),
                    }
                },

                editForm: {
                    kode_produk: @json(old('_modal') === 'edit' ? old('kode_produk', '') : ''),
                    nama_produk: '',
                    harga: @json(old('_modal') === 'edit' ? old('harga', '') : ''),
                    touched: {
                        harga: {{ old('_modal') === 'edit' && $errors->has('harga') ? 'true' : 'false' }},
                    },
                    errors: {
                        harga: @json(old('_modal') === 'edit' ? ($errors->first('harga') ?? '') : ''),
                    }
                },

                bounceCreateModal() {
                    this.createBouncing = true;
                    setTimeout(() => { this.createBouncing = false; }, 150);
                },

                bounceEditModal() {
                    this.editBouncing = true;
                    setTimeout(() => { this.editBouncing = false; }, 150);
                },

                openCreateModal() {
                    this.isSubmittingCreate = false;
                    this.createForm = { kode_produk: '', harga: '', touched: {}, errors: {} };
                    this.isCreateModalOpen = true;
                    this.$nextTick(() => {
                        if (window.lucide) window.lucide.createIcons();
                        document.getElementById('kode_produk_create')?.focus();
                    });
                },

                closeCreateModal() {
                    this.isCreateModalOpen = false;
                },

                openEditModal(item) {
                    this.isSubmittingEdit = false;
                    this.editForm = {
                        kode_produk: item.kode_produk,
                        nama_produk: item.nama_produk,
                        harga: item.harga,
                        touched: {},
                        errors: {}
                    };
                    this.isEditModalOpen = true;
                    this.$nextTick(() => {
                        if (window.lucide) window.lucide.createIcons();
                        document.getElementById('harga_edit')?.focus();
                    });
                },

                closeEditModal() {
                    this.isEditModalOpen = false;
                },

                validateField(form, field) {
                    form.touched[field] = true;
                    const raw = form[field];
                    const val = raw !== null && raw !== undefined ? String(raw).trim() : '';

                    if (field === 'kode_produk') {
                        form.errors.kode_produk = !val ? 'Silahkan pilih produk.' : '';
                    }
                    if (field === 'harga') {
                        if (val === '') form.errors.harga = 'Nominal harga supplier wajib diisi.';
                        else if (Number(val) < 0) form.errors.harga = 'Nominal tidak boleh negatif.';
                        else form.errors.harga = '';
                    }
                },

                validateCreate(field) {
                    this.validateField(this.createForm, field);
                },

                validateEdit(field) {
                    this.validateField(this.editForm, field);
                },

                handleCreateSubmit(event) {
                    ['kode_produk', 'harga'].forEach(f => this.validateCreate(f));
                    const firstError = ['kode_produk', 'harga'].find(f => !!this.createForm.errors[f]);
                    if (firstError) {
                        event.preventDefault();
                        this.$nextTick(() => document.getElementById(`${firstError}_create`)?.focus());
                        return;
                    }
                    this.isSubmittingCreate = true;
                },

                handleEditSubmit(event) {
                    this.validateEdit('harga');
                    if (this.editForm.errors.harga) {
                        event.preventDefault();
                        this.$nextTick(() => document.getElementById('harga_edit')?.focus());
                        return;
                    }
                    this.isSubmittingEdit = true;
                }
            };
        }
    </script>
    @endpush
</x-app-layout>
