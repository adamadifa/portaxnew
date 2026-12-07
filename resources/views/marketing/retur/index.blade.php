@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#2563eb';
    $themeColor2 = $general_setting->theme_color_2 ?? '#1d4ed8';
@endphp

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endpush

<x-app-layout>
    <x-slot:title>Data Retur Penjualan</x-slot:title>

    <div class="w-full space-y-3.5"
         style="--theme-color-1: {{ $themeColor1 }}; --theme-color-2: {{ $themeColor2 }};">

        <!-- 1. PAGE TITLE BAR -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-1.5 text-[11px] font-semibold text-slate-400 mb-0.5">
                    <a href="{{ route('dashboard') }}" class="hover:text-slate-600 transition-colors">Home</a>
                    <span>/</span>
                    <span>Marketing</span>
                    <span>/</span>
                    <span class="font-bold" style="color: {{ $themeColor1 }};">Retur</span>
                </div>
                <h1 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">Data Retur Penjualan</h1>
                <p class="text-xs text-slate-500">Kelola retur ganti barang dan potong faktur dari pelanggan.</p>
            </div>

            <div class="shrink-0">
                <a href="{{ route('retur.create') }}"
                   style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                   class="inline-flex items-center justify-center gap-1.5 h-[34px] px-4 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer whitespace-nowrap">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Tambah Retur</span>
                </a>
            </div>
        </div>

        <!-- 2. FILTER TOOLBAR (NO-LABEL) -->
        <div class="rounded-xl bg-white border border-slate-200/80 p-3 shadow-2xs">
            <form method="GET" action="{{ route('retur.index') }}">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2 items-center">
                    <div class="lg:col-span-3 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="search" class="w-3.5 h-3.5"></i>
                        </div>
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Cari no retur, no faktur, atau pelanggan..."
                               class="w-full h-[34px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                    </div>

                    @if(in_array(auth()->user()->kode_cabang ?? 'PST', ['PST', ''], true))
<div class="lg:col-span-2 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                        </div>
                        <select name="kode_cabang"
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

                    <div class="lg:col-span-2 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="tag" class="w-3.5 h-3.5"></i>
                        </div>
                        <select name="jenis_retur"
                                class="w-full h-[34px] pl-8 pr-7 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-700 appearance-none cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition">
                            <option value="">Semua Jenis</option>
                            <option value="GB" {{ request('jenis_retur') === 'GB' ? 'selected' : '' }}>Ganti Barang (GB)</option>
                            <option value="PF" {{ request('jenis_retur') === 'PF' ? 'selected' : '' }}>Potong Faktur (PF)</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                        </div>
                    </div>

                    <div class="lg:col-span-2 relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                        </div>
                        <input type="text"
                               name="dari"
                               value="{{ request('dari') }}"
                               placeholder="Dari Tanggal"
                               readonly
                               class="flatpickr-date w-full h-[34px] pl-8 pr-3 text-xs font-semibold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition cursor-pointer">
                    </div>

                    <div class="lg:col-span-1 relative">
                        <input type="text"
                               name="sampai"
                               value="{{ request('sampai') }}"
                               placeholder="Sampai"
                               readonly
                               class="flatpickr-date w-full h-[34px] px-2.5 text-xs font-semibold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)] transition cursor-pointer">
                    </div>

                    <div class="lg:col-span-2 flex items-center gap-1.5">
                        <button type="submit"
                                style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                                class="flex-1 inline-flex items-center justify-center gap-1.5 h-[34px] px-3.5 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer">
                            <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                            <span>Cari</span>
                        </button>

                        @if(request('search') || request('kode_cabang') || request('jenis_retur') || request('dari') || request('sampai'))
                            <a href="{{ route('retur.index') }}"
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
                            <th colspan="9" class="px-3.5 py-2">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5 text-white/80"></i>
                                        <span class="text-xs font-bold">Daftar Retur Penjualan</span>
                                    </div>
                                    <span class="text-[11px] font-semibold text-white/80 font-mono-num">
                                        Total: {{ method_exists($retur, 'total') ? $retur->total() : $retur->count() }} Data
                                    </span>
                                </div>
                            </th>
                        </tr>
                        <tr class="text-[11px] font-bold uppercase tracking-wider text-white/90" style="background-color: {{ $themeColor2 }};">
                            <th class="py-2 px-3">No</th>
                            <th class="py-2 px-3">No. Retur</th>
                            <th class="py-2 px-3">Tanggal</th>
                            <th class="py-2 px-3">No. Faktur</th>
                            <th class="py-2 px-3 min-w-[160px]">Pelanggan</th>
                            <th class="py-2 px-3">Cabang</th>
                            <th class="py-2 px-3 text-center">Jenis Retur</th>
                            <th class="py-2 px-3 text-right">Total Retur</th>
                            <th class="py-2 px-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($retur as $d)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-1.5 px-3 font-mono-num text-slate-500">
                                    {{ $loop->iteration + ($retur->firstItem() ?? 1) - 1 }}
                                </td>
                                <td class="py-1.5 px-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold font-mono-num bg-slate-100 text-slate-800">
                                        {{ $d->no_retur }}
                                    </span>
                                </td>
                                <td class="py-1.5 px-3 font-mono-num text-slate-600">{{ $d->tanggal }}</td>
                                <td class="py-1.5 px-3 font-mono-num font-bold text-blue-600">
                                    <a href="{{ route('penjualan.show', $d->no_faktur) }}" class="hover:underline">{{ $d->no_faktur }}</a>
                                </td>
                                <td class="py-1.5 px-3 font-bold text-slate-800">
                                    {{ $d->penjualan->pelanggan->nama_pelanggan ?? ($d->penjualan->kode_pelanggan ?? '-') }}
                                </td>
                                <td class="py-1.5 px-3 font-semibold text-slate-700">
                                    {{ $d->penjualan->salesman->kode_cabang ?? '-' }}
                                </td>
                                <td class="py-1.5 px-3 text-center">
                                    @if ($d->jenis_retur === 'GB')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-50 text-amber-700">Ganti Barang</span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-blue-50 text-blue-700">Potong Faktur</span>
                                    @endif
                                </td>
                                <td class="py-1.5 px-3 text-right font-mono-num font-bold text-slate-800">
                                    Rp {{ number_format($d->details->sum('subtotal'), 0, ',', '.') }}
                                </td>
                                <td class="py-1.5 px-3">
                                    <div class="flex items-center justify-center gap-1">
                                        <a href="{{ route('retur.show', $d->no_retur) }}"
                                           title="Detail Retur"
                                           class="w-6 h-6 rounded-md bg-blue-50 hover:bg-blue-100 text-blue-600 flex items-center justify-center transition">
                                            <i data-lucide="file-text" class="w-3 h-3"></i>
                                        </a>

                                        <form method="POST"
                                              action="{{ route('retur.destroy', $d->no_retur) }}"
                                              class="inline-flex m-0 p-0 deleteform">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    onclick="confirmDeleteRetur(this.closest('form'), @js($d->no_retur))"
                                                    title="Hapus Retur"
                                                    class="btn-delete w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition cursor-pointer">
                                                <i data-lucide="trash-2" class="w-3 h-3"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="py-10 text-center text-slate-400">
                                    <div class="flex flex-col items-center justify-center gap-1.5">
                                        <i data-lucide="rotate-ccw" class="w-8 h-8 text-slate-300"></i>
                                        <p class="font-bold text-slate-700 text-xs">Tidak ada data retur ditemukan</p>
                                        <p class="text-[11px] text-slate-400">Klik "Tambah Retur" untuk membuat retur penjualan baru.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($retur->hasPages())
                <div class="px-3.5 py-2.5 border-t border-slate-100 bg-slate-50/50">
                    {{ $retur->links('vendor.pagination.v2') }}
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (window.flatpickr) {
                flatpickr('.flatpickr-date', { dateFormat: 'Y-m-d', allowInput: false });
            }
        });

        function confirmDeleteRetur(form, noRetur) {
            Swal.fire({
                title: 'Hapus Data Retur?',
                text: `Retur ${noRetur} beserta detail item akan dihapus permanen.`,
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
    </script>
    @endpush
</x-app-layout>
