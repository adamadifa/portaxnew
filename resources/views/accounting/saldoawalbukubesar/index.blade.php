@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#2563eb';
    $themeColor2 = $general_setting->theme_color_2 ?? '#1d4ed8';
    $namaBulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
@endphp

<x-app-layout>
    <x-slot:title>Saldo Awal Buku Besar</x-slot:title>

    <div class="w-full space-y-3.5"
         style="--theme-color-1: {{ $themeColor1 }}; --theme-color-2: {{ $themeColor2 }};">

        <!-- 1. PAGE TITLE BAR -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-1.5 text-[11px] font-semibold text-slate-400 mb-0.5">
                    <a href="{{ route('dashboard') }}" class="hover:text-slate-600 transition-colors">Home</a>
                    <span>/</span>
                    <span>Accounting</span>
                    <span>/</span>
                    <span class="font-bold" style="color: {{ $themeColor1 }};">Saldo Awal Buku Besar</span>
                </div>
                <h1 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">Saldo Awal Buku Besar</h1>
                <p class="text-xs text-slate-500">Kelola saldo awal akun buku besar per periode dan cabang.</p>
            </div>

            <div class="shrink-0">
                <a href="{{ route('saldoawalbukubesar.create') }}"
                   style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                   class="inline-flex items-center justify-center gap-1.5 h-[34px] px-4 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition whitespace-nowrap">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Tambah Saldo Awal</span>
                </a>
            </div>
        </div>

        <!-- 2. FILTER TOOLBAR (NO-LABEL) -->
        <div class="rounded-xl bg-white border border-slate-200/80 p-3 shadow-2xs">
            <form method="GET" action="{{ route('saldoawalbukubesar.index') }}">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2 items-center">
                    @if(in_array(auth()->user()->kode_cabang ?? 'PST', ['PST', ''], true))
<div class="lg:col-span-4 relative">
                        <select name="kode_cabang"
                                class="w-full h-[34px] px-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-700 cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                            <option value="">Semua Cabang</option>
                            @foreach($cabangs as $cabang)
                                <option value="{{ $cabang->kode_cabang }}" {{ request('kode_cabang') === $cabang->kode_cabang ? 'selected' : '' }}>
                                    {{ $cabang->kode_cabang }} - {{ $cabang->nama_cabang }}
                                </option>
                            @endforeach
                        </select>
                    </div>
@endif

                    <div class="lg:col-span-3 relative">
                        <select name="bulan"
                                class="w-full h-[34px] px-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-700 cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                            <option value="">Semua Bulan</option>
                            @foreach($namaBulan as $num => $label)
                                <option value="{{ $num }}" {{ (string) request('bulan') === (string) $num ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="lg:col-span-3 relative">
                        <select name="tahun"
                                class="w-full h-[34px] px-3 text-xs font-semibold font-mono-num rounded-lg border border-slate-200 bg-white text-slate-700 cursor-pointer focus:outline-hidden focus:ring-2 focus:ring-[var(--theme-color-1)]/20 focus:border-[var(--theme-color-1)]">
                            <option value="">Semua Tahun</option>
                            @for($y = date('Y') + 1; $y >= date('Y') - 6; $y--)
                                <option value="{{ $y }}" {{ (string) request('tahun') === (string) $y ? 'selected' : '' }}>
                                    {{ $y }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div class="lg:col-span-2 flex items-center gap-1.5">
                        <button type="submit"
                                style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                                class="flex-1 inline-flex items-center justify-center gap-1.5 h-[34px] px-3.5 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition cursor-pointer">
                            <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                            <span>Cari</span>
                        </button>

                        @if(request('kode_cabang') || request('bulan') || request('tahun'))
                            <a href="{{ route('saldoawalbukubesar.index') }}"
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
                                        <i data-lucide="book-open" class="w-3.5 h-3.5 text-white/80"></i>
                                        <span class="text-xs font-bold">Daftar Saldo Awal Buku Besar</span>
                                    </div>
                                    <span class="text-[11px] font-semibold text-white/80 font-mono-num">
                                        Total: {{ $saldoawal->total() }} Data
                                    </span>
                                </div>
                            </th>
                        </tr>
                        <tr class="text-[11px] font-bold uppercase tracking-wider text-white/90" style="background-color: {{ $themeColor2 }};">
                            <th class="py-2 px-3 w-10 text-center">No</th>
                            <th class="py-2 px-3">Kode Saldo Awal</th>
                            <th class="py-2 px-3">Tanggal</th>
                            <th class="py-2 px-3">Periode</th>
                            <th class="py-2 px-3">Cabang</th>
                            <th class="py-2 px-3 text-center">Jml Akun</th>
                            <th class="py-2 px-3 text-right">Total Nominal</th>
                            <th class="py-2 px-3 text-center w-28">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($saldoawal as $idx => $d)
                            @php
                                $totalNominal = $d->details->sum('jumlah');
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-1.5 px-3 text-center font-mono-num text-slate-500">
                                    {{ $saldoawal->firstItem() + $idx }}
                                </td>
                                <td class="py-1.5 px-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold font-mono-num bg-slate-100 text-slate-800">
                                        {{ $d->kode_saldo_awal }}
                                    </span>
                                </td>
                                <td class="py-1.5 px-3 font-mono-num text-slate-600">
                                    {{ optional($d->tanggal)->format('Y-m-d') ?? $d->tanggal }}
                                </td>
                                <td class="py-1.5 px-3 font-semibold text-slate-700">
                                    {{ $namaBulan[(int) $d->bulan] ?? $d->bulan }} {{ $d->tahun }}
                                </td>
                                <td class="py-1.5 px-3 font-bold text-slate-800">
                                    @if($d->cabang)
                                        {{ $d->kode_cabang }} - {{ $d->cabang->nama_cabang }}
                                    @else
                                        <span class="font-normal text-slate-400 italic">Semua / Pusat</span>
                                    @endif
                                </td>
                                <td class="py-1.5 px-3 text-center font-mono-num font-semibold text-slate-700">
                                    {{ $d->details->count() }}
                                </td>
                                <td class="py-1.5 px-3 text-right font-mono-num font-bold text-slate-900">
                                    Rp {{ number_format($totalNominal, 0, ',', '.') }}
                                </td>
                                <td class="py-1.5 px-3">
                                    <div class="flex items-center justify-center gap-1">
                                        <a href="{{ route('saldoawalbukubesar.show', $d->kode_saldo_awal) }}"
                                           title="Detail"
                                           class="w-6 h-6 rounded-md bg-sky-50 hover:bg-sky-100 text-sky-600 flex items-center justify-center transition">
                                            <i data-lucide="eye" class="w-3 h-3"></i>
                                        </a>
                                        <a href="{{ route('saldoawalbukubesar.edit', $d->kode_saldo_awal) }}"
                                           title="Edit"
                                           class="w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 flex items-center justify-center transition">
                                            <i data-lucide="pencil" class="w-3 h-3"></i>
                                        </a>
                                        <form method="POST"
                                              action="{{ route('saldoawalbukubesar.destroy', $d->kode_saldo_awal) }}"
                                              class="inline-flex m-0 p-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    onclick="confirmDeleteSaldoAwal(this.closest('form'), @js($d->kode_saldo_awal))"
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
                                <td colspan="8" class="py-10 text-center text-slate-400 text-xs">
                                    Belum ada data saldo awal buku besar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($saldoawal->hasPages())
                <div class="px-3.5 py-2.5 border-t border-slate-100 bg-slate-50/50">
                    {{ $saldoawal->links('vendor.pagination.v2') }}
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
        function confirmDeleteSaldoAwal(form, kode) {
            Swal.fire({
                title: 'Hapus Saldo Awal?',
                text: `Data saldo awal ${kode} beserta seluruh detail akunnya akan dihapus permanen.`,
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
