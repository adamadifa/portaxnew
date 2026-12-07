@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#2563eb';
    $themeColor2 = $general_setting->theme_color_2 ?? '#1d4ed8';
@endphp

<x-app-layout>
    <x-slot:title>Data Harga</x-slot:title>

    <div x-data="hargaManagement()"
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
                    <span class="font-bold" style="color: {{ $themeColor1 }};">Harga</span>
                </div>
                <h1 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">Data Harga Produk</h1>
                <p class="text-xs text-slate-500">Kelola daftar harga jual dus, pack, pcs, harga retur, status promo, dan PPN per cabang.</p>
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
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Total Harga</span>
                        <span class="text-lg sm:text-xl font-black text-white font-mono-num block leading-tight">{{ number_format($stats['total']) }}</span>
                        <span class="text-[10px] text-white/55 block">Terdaftar di sistem</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                        <i data-lucide="tags" class="w-9 h-9"></i>
                    </div>
                </div>

                <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Harga Aktif</span>
                        <span class="text-lg sm:text-xl font-black text-white font-mono-num block leading-tight">{{ number_format($stats['aktif']) }}</span>
                        <span class="text-[10px] text-white/55 block">Berlaku saat ini</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                        <i data-lucide="check-circle-2" class="w-9 h-9"></i>
                    </div>
                </div>

                <div class="p-3 sm:p-3.5 flex items-center justify-between group">
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Harga Promo</span>
                        <span class="text-lg sm:text-xl font-black text-white font-mono-num block leading-tight">{{ number_format($stats['promo']) }}</span>
                        <span class="text-[10px] text-white/55 block">Item promo aktif</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.14] group-hover:text-white/[0.22] transition">
                        <i data-lucide="sparkles" class="w-9 h-9"></i>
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
            <form method="GET" action="{{ route('harga.index') }}">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2 items-center">
                    <!-- Search Input -->
                    <div class="lg:col-span-4 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="search" class="w-3.5 h-3.5"></i>
                        </div>
                        <input type="text"
                               id="search_search"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Cari kode harga, kode produk, atau nama produk..."
                               class="w-full h-[34px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                    </div>

                    <!-- Filter Cabang -->
                    @if(in_array(auth()->user()->kode_cabang ?? 'PST', ['PST', ''], true))
<div class="lg:col-span-3 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                        </div>
                        <select id="kode_cabang_search"
                                name="kode_cabang"
                                class="w-full h-[34px] pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-700 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                            <option value="">Semua Cabang</option>
                            @foreach ($cabangs as $c)
                                <option value="{{ $c->kode_cabang }}" {{ request('kode_cabang') === $c->kode_cabang ? 'selected' : '' }}>
                                    {{ $c->kode_cabang }} - {{ $c->nama_cabang }}
                                </option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                        </div>
                    </div>
@endif

                    <!-- Filter Kategori Salesman -->
                    <div class="lg:col-span-3 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="users" class="w-3.5 h-3.5"></i>
                        </div>
                        <select id="kode_kategori_salesman_search"
                                name="kode_kategori_salesman"
                                class="w-full h-[34px] pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-700 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                            <option value="">Semua Kategori Salesman</option>
                            @foreach ($kategoris as $k)
                                <option value="{{ $k->kode_kategori_salesman }}" {{ request('kode_kategori_salesman') === $k->kode_kategori_salesman ? 'selected' : '' }}>
                                    {{ $k->kode_kategori_salesman }} - {{ $k->nama_kategori_salesman }}
                                </option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                        </div>
                    </div>

                    <!-- Filter Actions -->
                    <div class="lg:col-span-2 flex items-center gap-1.5">
                        <button type="submit"
                                style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                                class="flex-1 inline-flex items-center justify-center gap-1.5 h-[34px] px-3.5 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer">
                            <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                            <span>Cari</span>
                        </button>

                        @if(request('search') || request('kode_cabang') || request('kode_kategori_salesman'))
                            <a href="{{ route('harga.index') }}"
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
                        <!-- Baris 1: Strip Judul Tabel -->
                        <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                            <th colspan="15" class="px-3.5 py-2">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="tags" class="w-3.5 h-3.5 text-white/80"></i>
                                        <span class="text-xs font-bold">Daftar Harga Produk</span>
                                    </div>
                                    <span class="text-[11px] font-semibold text-white/80 font-mono-num">
                                        Total: {{ method_exists($harga, 'total') ? $harga->total() : $harga->count() }} Data
                                    </span>
                                </div>
                            </th>
                        </tr>
                        <!-- Baris 2: Header Kolom -->
                        <tr class="text-[11px] font-bold uppercase tracking-wider text-white/90" style="background-color: {{ $themeColor2 }};">
                            <th class="py-2 px-3">No</th>
                            <th class="py-2 px-3">Kode</th>
                            <th class="py-2 px-3">Kode Produk</th>
                            <th class="py-2 px-3 min-w-[160px]">Nama Produk</th>
                            <th class="py-2 px-3 text-right">Dus</th>
                            <th class="py-2 px-3 text-right">Pack</th>
                            <th class="py-2 px-3 text-right">Pcs</th>
                            <th class="py-2 px-3 text-right">Retur Dus</th>
                            <th class="py-2 px-3 text-right">Retur Pack</th>
                            <th class="py-2 px-3 text-right">Retur Pcs</th>
                            <th class="py-2 px-3">Kategori</th>
                            <th class="py-2 px-3">Cabang</th>
                            <th class="py-2 px-3 text-center">PPN</th>
                            <th class="py-2 px-3 text-center">Status</th>
                            <th class="py-2 px-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($harga as $d)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-1.5 px-3 font-mono-num text-slate-500">
                                    {{ $loop->iteration + ($harga->firstItem() ?? 1) - 1 }}
                                </td>
                                <td class="py-1.5 px-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold font-mono-num bg-slate-100 text-slate-800">
                                        {{ $d->kode_harga }}
                                    </span>
                                </td>
                                <td class="py-1.5 px-3 font-mono-num font-semibold text-slate-700">
                                    {{ $d->kode_produk }}
                                </td>
                                <td class="py-1.5 px-3 font-bold text-slate-800">
                                    {{ $d->produk->nama_produk ?? '-' }}
                                </td>
                                <td class="py-1.5 px-3 text-right font-mono-num font-semibold text-slate-800">
                                    {{ number_format($d->harga_dus, 0, ',', '.') }}
                                </td>
                                <td class="py-1.5 px-3 text-right font-mono-num text-slate-700">
                                    {{ number_format($d->harga_pack, 0, ',', '.') }}
                                </td>
                                <td class="py-1.5 px-3 text-right font-mono-num text-slate-700">
                                    {{ number_format($d->harga_pcs, 0, ',', '.') }}
                                </td>
                                <td class="py-1.5 px-3 text-right font-mono-num text-slate-600">
                                    {{ number_format($d->harga_retur_dus, 0, ',', '.') }}
                                </td>
                                <td class="py-1.5 px-3 text-right font-mono-num text-slate-600">
                                    {{ number_format($d->harga_retur_pack, 0, ',', '.') }}
                                </td>
                                <td class="py-1.5 px-3 text-right font-mono-num text-slate-600">
                                    {{ number_format($d->harga_retur_pcs, 0, ',', '.') }}
                                </td>
                                <td class="py-1.5 px-3 text-slate-700">
                                    {{ $d->kategoriSalesman->nama_kategori_salesman ?? $d->kode_kategori_salesman }}
                                </td>
                                <td class="py-1.5 px-3 font-semibold text-slate-700">
                                    {{ $d->cabang->kode_cabang ?? $d->kode_cabang }}
                                </td>
                                <td class="py-1.5 px-3 text-center">
                                    @if ($d->status_ppn)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-blue-50 text-blue-700">{{ $d->status_ppn }}</span>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="py-1.5 px-3 text-center">
                                    @if ($d->status_aktif_harga == '1')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700">Aktif</span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-rose-50 text-rose-700">Non Aktif</span>
                                    @endif
                                </td>
                                <td class="py-1.5 px-3">
                                    <div class="flex items-center justify-center gap-1">
                                        <button type="button"
                                                @click="openEditModal({{ json_encode([
                                                    'kode_harga' => $d->kode_harga,
                                                    'kode_produk' => $d->kode_produk,
                                                    'harga_dus' => $d->harga_dus,
                                                    'harga_pack' => $d->harga_pack,
                                                    'harga_pcs' => $d->harga_pcs,
                                                    'harga_retur_dus' => $d->harga_retur_dus,
                                                    'harga_retur_pack' => $d->harga_retur_pack,
                                                    'harga_retur_pcs' => $d->harga_retur_pcs,
                                                    'status_aktif_harga' => $d->status_aktif_harga,
                                                    'status_ppn' => $d->status_ppn ?? '',
                                                    'status_promo' => $d->status_promo,
                                                    'kode_kategori_salesman' => $d->kode_kategori_salesman,
                                                    'kode_cabang' => $d->kode_cabang,
                                                ]) }})"
                                                title="Edit Harga"
                                                class="w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 flex items-center justify-center transition cursor-pointer">
                                            <i data-lucide="pencil" class="w-3 h-3"></i>
                                        </button>

                                        <form method="POST"
                                              action="{{ route('harga.destroy', $d->kode_harga) }}"
                                              class="inline-flex m-0 p-0 deleteform">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    onclick="confirmDeleteHarga(this.closest('form'), @js($d->kode_harga), @js($d->produk->nama_produk ?? $d->kode_produk))"
                                                    title="Hapus Harga"
                                                    class="btn-delete w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition cursor-pointer">
                                                <i data-lucide="trash-2" class="w-3 h-3"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="15" class="py-10 text-center text-slate-400">
                                    <div class="flex flex-col items-center justify-center gap-1.5">
                                        <i data-lucide="tags" class="w-8 h-8 text-slate-300"></i>
                                        <p class="font-bold text-slate-700 text-xs">Tidak ada data harga ditemukan</p>
                                        <p class="text-[11px] text-slate-400">Coba sesuaikan kata kunci pencarian atau filter cabang/kategori Anda.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($harga->hasPages())
                <div class="px-3.5 py-2.5 border-t border-slate-100 bg-slate-50/50">
                    {{ $harga->links('vendor.pagination.v2') }}
                </div>
            @endif
        </div>

        <!-- ================= 5. MODAL INCLUDES ================= -->
        @include('datamaster.harga.create')
        @include('datamaster.harga.edit')

    </div>

    @push('scripts')
    <script>
        function confirmDeleteHarga(form, kodeHarga, namaProduk) {
            Swal.fire({
                title: 'Hapus Data Harga?',
                text: `Harga ${kodeHarga} (${namaProduk}) akan dihapus permanen dan tidak dapat dipulihkan kembali.`,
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

        function hargaManagement() {
            const createFieldOrder = [
                'kode_harga', 'kode_produk', 'kode_cabang', 'kode_kategori_salesman',
                'harga_dus', 'harga_pack', 'harga_pcs',
                'harga_retur_dus', 'harga_retur_pack', 'harga_retur_pcs',
                'status_promo', 'status_aktif_harga'
            ];

            const editFieldOrder = [
                'kode_produk', 'kode_cabang', 'kode_kategori_salesman',
                'harga_dus', 'harga_pack', 'harga_pcs',
                'harga_retur_dus', 'harga_retur_pack', 'harga_retur_pcs',
                'status_promo', 'status_aktif_harga'
            ];

            return {
                isCreateModalOpen: {{ ($errors->any() && old('_modal') === 'create') ? 'true' : 'false' }},
                isEditModalOpen: {{ ($errors->any() && old('_modal') === 'edit') ? 'true' : 'false' }},
                createBouncing: false,
                editBouncing: false,
                isSubmittingCreate: false,
                isSubmittingEdit: false,

                createForm: {
                    kode_harga: @json(old('_modal') === 'create' ? old('kode_harga', '') : ''),
                    kode_produk: @json(old('_modal') === 'create' ? old('kode_produk', '') : ''),
                    kode_cabang: @json(old('_modal') === 'create' ? old('kode_cabang', '') : ''),
                    kode_kategori_salesman: @json(old('_modal') === 'create' ? old('kode_kategori_salesman', '') : ''),
                    harga_dus: @json(old('_modal') === 'create' ? old('harga_dus', '') : ''),
                    harga_pack: @json(old('_modal') === 'create' ? old('harga_pack', '') : ''),
                    harga_pcs: @json(old('_modal') === 'create' ? old('harga_pcs', '') : ''),
                    harga_retur_dus: @json(old('_modal') === 'create' ? old('harga_retur_dus', '') : ''),
                    harga_retur_pack: @json(old('_modal') === 'create' ? old('harga_retur_pack', '') : ''),
                    harga_retur_pcs: @json(old('_modal') === 'create' ? old('harga_retur_pcs', '') : ''),
                    status_ppn: @json(old('_modal') === 'create' ? old('status_ppn', '') : ''),
                    status_promo: @json(old('_modal') === 'create' ? old('status_promo', '') : ''),
                    status_aktif_harga: @json(old('_modal') === 'create' ? old('status_aktif_harga', '') : ''),
                    touched: {
                        kode_harga: {{ old('_modal') === 'create' && $errors->has('kode_harga') ? 'true' : 'false' }},
                        kode_produk: {{ old('_modal') === 'create' && $errors->has('kode_produk') ? 'true' : 'false' }},
                        kode_cabang: {{ old('_modal') === 'create' && $errors->has('kode_cabang') ? 'true' : 'false' }},
                        kode_kategori_salesman: {{ old('_modal') === 'create' && $errors->has('kode_kategori_salesman') ? 'true' : 'false' }},
                        harga_dus: {{ old('_modal') === 'create' && $errors->has('harga_dus') ? 'true' : 'false' }},
                        harga_pack: {{ old('_modal') === 'create' && $errors->has('harga_pack') ? 'true' : 'false' }},
                        harga_pcs: {{ old('_modal') === 'create' && $errors->has('harga_pcs') ? 'true' : 'false' }},
                        harga_retur_dus: {{ old('_modal') === 'create' && $errors->has('harga_retur_dus') ? 'true' : 'false' }},
                        harga_retur_pack: {{ old('_modal') === 'create' && $errors->has('harga_retur_pack') ? 'true' : 'false' }},
                        harga_retur_pcs: {{ old('_modal') === 'create' && $errors->has('harga_retur_pcs') ? 'true' : 'false' }},
                        status_promo: {{ old('_modal') === 'create' && $errors->has('status_promo') ? 'true' : 'false' }},
                        status_aktif_harga: {{ old('_modal') === 'create' && $errors->has('status_aktif_harga') ? 'true' : 'false' }},
                    },
                    errors: {
                        kode_harga: @json(old('_modal') === 'create' ? ($errors->first('kode_harga') ?? '') : ''),
                        kode_produk: @json(old('_modal') === 'create' ? ($errors->first('kode_produk') ?? '') : ''),
                        kode_cabang: @json(old('_modal') === 'create' ? ($errors->first('kode_cabang') ?? '') : ''),
                        kode_kategori_salesman: @json(old('_modal') === 'create' ? ($errors->first('kode_kategori_salesman') ?? '') : ''),
                        harga_dus: @json(old('_modal') === 'create' ? ($errors->first('harga_dus') ?? '') : ''),
                        harga_pack: @json(old('_modal') === 'create' ? ($errors->first('harga_pack') ?? '') : ''),
                        harga_pcs: @json(old('_modal') === 'create' ? ($errors->first('harga_pcs') ?? '') : ''),
                        harga_retur_dus: @json(old('_modal') === 'create' ? ($errors->first('harga_retur_dus') ?? '') : ''),
                        harga_retur_pack: @json(old('_modal') === 'create' ? ($errors->first('harga_retur_pack') ?? '') : ''),
                        harga_retur_pcs: @json(old('_modal') === 'create' ? ($errors->first('harga_retur_pcs') ?? '') : ''),
                        status_promo: @json(old('_modal') === 'create' ? ($errors->first('status_promo') ?? '') : ''),
                        status_aktif_harga: @json(old('_modal') === 'create' ? ($errors->first('status_aktif_harga') ?? '') : ''),
                    }
                },

                editForm: {
                    kode_harga: @json(old('_modal') === 'edit' ? old('kode_harga', '') : ''),
                    kode_produk: @json(old('_modal') === 'edit' ? old('kode_produk', '') : ''),
                    kode_cabang: @json(old('_modal') === 'edit' ? old('kode_cabang', '') : ''),
                    kode_kategori_salesman: @json(old('_modal') === 'edit' ? old('kode_kategori_salesman', '') : ''),
                    harga_dus: @json(old('_modal') === 'edit' ? old('harga_dus', '') : ''),
                    harga_pack: @json(old('_modal') === 'edit' ? old('harga_pack', '') : ''),
                    harga_pcs: @json(old('_modal') === 'edit' ? old('harga_pcs', '') : ''),
                    harga_retur_dus: @json(old('_modal') === 'edit' ? old('harga_retur_dus', '') : ''),
                    harga_retur_pack: @json(old('_modal') === 'edit' ? old('harga_retur_pack', '') : ''),
                    harga_retur_pcs: @json(old('_modal') === 'edit' ? old('harga_retur_pcs', '') : ''),
                    status_ppn: @json(old('_modal') === 'edit' ? old('status_ppn', '') : ''),
                    status_promo: @json(old('_modal') === 'edit' ? old('status_promo', '') : ''),
                    status_aktif_harga: @json(old('_modal') === 'edit' ? old('status_aktif_harga', '') : ''),
                    touched: {
                        kode_produk: {{ old('_modal') === 'edit' && $errors->has('kode_produk') ? 'true' : 'false' }},
                        kode_cabang: {{ old('_modal') === 'edit' && $errors->has('kode_cabang') ? 'true' : 'false' }},
                        kode_kategori_salesman: {{ old('_modal') === 'edit' && $errors->has('kode_kategori_salesman') ? 'true' : 'false' }},
                        harga_dus: {{ old('_modal') === 'edit' && $errors->has('harga_dus') ? 'true' : 'false' }},
                        harga_pack: {{ old('_modal') === 'edit' && $errors->has('harga_pack') ? 'true' : 'false' }},
                        harga_pcs: {{ old('_modal') === 'edit' && $errors->has('harga_pcs') ? 'true' : 'false' }},
                        harga_retur_dus: {{ old('_modal') === 'edit' && $errors->has('harga_retur_dus') ? 'true' : 'false' }},
                        harga_retur_pack: {{ old('_modal') === 'edit' && $errors->has('harga_retur_pack') ? 'true' : 'false' }},
                        harga_retur_pcs: {{ old('_modal') === 'edit' && $errors->has('harga_retur_pcs') ? 'true' : 'false' }},
                        status_promo: {{ old('_modal') === 'edit' && $errors->has('status_promo') ? 'true' : 'false' }},
                        status_aktif_harga: {{ old('_modal') === 'edit' && $errors->has('status_aktif_harga') ? 'true' : 'false' }},
                    },
                    errors: {
                        kode_produk: @json(old('_modal') === 'edit' ? ($errors->first('kode_produk') ?? '') : ''),
                        kode_cabang: @json(old('_modal') === 'edit' ? ($errors->first('kode_cabang') ?? '') : ''),
                        kode_kategori_salesman: @json(old('_modal') === 'edit' ? ($errors->first('kode_kategori_salesman') ?? '') : ''),
                        harga_dus: @json(old('_modal') === 'edit' ? ($errors->first('harga_dus') ?? '') : ''),
                        harga_pack: @json(old('_modal') === 'edit' ? ($errors->first('harga_pack') ?? '') : ''),
                        harga_pcs: @json(old('_modal') === 'edit' ? ($errors->first('harga_pcs') ?? '') : ''),
                        harga_retur_dus: @json(old('_modal') === 'edit' ? ($errors->first('harga_retur_dus') ?? '') : ''),
                        harga_retur_pack: @json(old('_modal') === 'edit' ? ($errors->first('harga_retur_pack') ?? '') : ''),
                        harga_retur_pcs: @json(old('_modal') === 'edit' ? ($errors->first('harga_retur_pcs') ?? '') : ''),
                        status_promo: @json(old('_modal') === 'edit' ? ($errors->first('status_promo') ?? '') : ''),
                        status_aktif_harga: @json(old('_modal') === 'edit' ? ($errors->first('status_aktif_harga') ?? '') : ''),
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
                    this.createForm = {
                        kode_harga: '',
                        kode_produk: '',
                        kode_cabang: '{{ in_array(auth()->user()->kode_cabang ?? "PST", ["PST", ""], true) ? "" : auth()->user()->kode_cabang }}',
                        kode_kategori_salesman: '',
                        harga_dus: '',
                        harga_pack: '',
                        harga_pcs: '',
                        harga_retur_dus: '',
                        harga_retur_pack: '',
                        harga_retur_pcs: '',
                        status_ppn: 'IN',
                        status_promo: '0',
                        status_aktif_harga: '1',
                        touched: {},
                        errors: {}
                    };
                    this.isCreateModalOpen = true;
                    this.$nextTick(() => {
                        if (window.lucide) window.lucide.createIcons();
                        document.getElementById('kode_harga_create')?.focus();
                    });
                },

                closeCreateModal() {
                    this.isCreateModalOpen = false;
                },

                openEditModal(item) {
                    this.isSubmittingEdit = false;
                    this.editForm = {
                        kode_harga: item.kode_harga,
                        kode_produk: item.kode_produk,
                        kode_cabang: item.kode_cabang,
                        kode_kategori_salesman: item.kode_kategori_salesman,
                        harga_dus: item.harga_dus,
                        harga_pack: item.harga_pack,
                        harga_pcs: item.harga_pcs,
                        harga_retur_dus: item.harga_retur_dus,
                        harga_retur_pack: item.harga_retur_pack,
                        harga_retur_pcs: item.harga_retur_pcs,
                        status_ppn: item.status_ppn ?? '',
                        status_promo: String(item.status_promo ?? '0'),
                        status_aktif_harga: String(item.status_aktif_harga ?? '1'),
                        touched: {},
                        errors: {}
                    };
                    this.isEditModalOpen = true;
                    this.$nextTick(() => {
                        if (window.lucide) window.lucide.createIcons();
                        document.getElementById('kode_produk_edit')?.focus();
                    });
                },

                closeEditModal() {
                    this.isEditModalOpen = false;
                },

                validateField(form, field) {
                    form.touched[field] = true;
                    const raw = form[field];
                    const val = raw !== null && raw !== undefined ? String(raw).trim() : '';

                    switch (field) {
                        case 'kode_harga':
                            if (!val) form.errors.kode_harga = 'Kode harga wajib diisi.';
                            else if (val.length > 7) form.errors.kode_harga = 'Kode harga maksimal 7 karakter.';
                            else form.errors.kode_harga = '';
                            break;
                        case 'kode_produk':
                            form.errors.kode_produk = !val ? 'Silahkan pilih produk.' : '';
                            break;
                        case 'kode_cabang':
                            form.errors.kode_cabang = !val ? 'Silahkan pilih cabang.' : '';
                            break;
                        case 'kode_kategori_salesman':
                            form.errors.kode_kategori_salesman = !val ? 'Silahkan pilih kategori salesman.' : '';
                            break;
                        case 'harga_dus':
                        case 'harga_pack':
                        case 'harga_pcs':
                        case 'harga_retur_dus':
                        case 'harga_retur_pack':
                        case 'harga_retur_pcs':
                            if (val === '') form.errors[field] = 'Nominal wajib diisi.';
                            else if (Number(val) < 0) form.errors[field] = 'Nominal tidak boleh negatif.';
                            else form.errors[field] = '';
                            break;
                        case 'status_promo':
                            form.errors.status_promo = !val ? 'Status promo wajib dipilih.' : '';
                            break;
                        case 'status_aktif_harga':
                            form.errors.status_aktif_harga = !val ? 'Status aktif wajib dipilih.' : '';
                            break;
                    }
                },

                validateCreate(field) {
                    this.validateField(this.createForm, field);
                },

                validateEdit(field) {
                    this.validateField(this.editForm, field);
                },

                handleCreateSubmit(event) {
                    createFieldOrder.forEach(f => this.validateCreate(f));
                    const firstError = createFieldOrder.find(f => !!this.createForm.errors[f]);

                    if (firstError) {
                        event.preventDefault();
                        this.$nextTick(() => {
                            document.getElementById(`${firstError}_create`)?.focus();
                        });
                        return;
                    }

                    this.isSubmittingCreate = true;
                },

                handleEditSubmit(event) {
                    editFieldOrder.forEach(f => this.validateEdit(f));
                    const firstError = editFieldOrder.find(f => !!this.editForm.errors[f]);

                    if (firstError) {
                        event.preventDefault();
                        this.$nextTick(() => {
                            document.getElementById(`${firstError}_edit`)?.focus();
                        });
                        return;
                    }

                    this.isSubmittingEdit = true;
                }
            };
        }
    </script>
    @endpush
</x-app-layout>
