@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#2563eb';
    $themeColor2 = $general_setting->theme_color_2 ?? '#1d4ed8';
    $namaBulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    $totalNominal = $saldoawalbukubesar->details->sum('jumlah');
@endphp

<x-app-layout>
    <x-slot:title>Detail Saldo Awal Buku Besar</x-slot:title>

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
                    <a href="{{ route('saldoawalbukubesar.index') }}" class="hover:text-slate-600 transition-colors">Saldo Awal Buku Besar</a>
                    <span>/</span>
                    <span class="font-bold" style="color: {{ $themeColor1 }};">{{ $saldoawalbukubesar->kode_saldo_awal }}</span>
                </div>
                <h1 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">
                    Detail Saldo Awal ({{ $saldoawalbukubesar->kode_saldo_awal }})
                </h1>
                <p class="text-xs text-slate-500">Rincian saldo awal akun buku besar per periode dan cabang.</p>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('saldoawalbukubesar.edit', $saldoawalbukubesar->kode_saldo_awal) }}"
                   style="background: linear-gradient(135deg, {{ $themeColor1 }}, {{ $themeColor2 }});"
                   class="inline-flex items-center justify-center gap-1.5 h-[34px] px-3.5 rounded-lg text-white text-xs font-bold shadow-xs hover:opacity-90 transition">
                    <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                    <span>Edit</span>
                </a>
                <a href="{{ route('saldoawalbukubesar.index') }}"
                   class="inline-flex items-center justify-center gap-1.5 h-[34px] px-3.5 rounded-lg border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 text-xs font-bold transition shadow-2xs">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                    <span>Kembali</span>
                </a>
            </div>
        </div>

        <!-- 2. HEADER INFO -->
        <div class="rounded-xl bg-white border border-slate-200/80 p-4 shadow-2xs">
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Kode Saldo Awal</p>
                    <p class="mt-0.5 font-bold font-mono-num text-slate-900">{{ $saldoawalbukubesar->kode_saldo_awal }}</p>
                </div>
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Tanggal</p>
                    <p class="mt-0.5 font-bold font-mono-num text-slate-900">
                        {{ optional($saldoawalbukubesar->tanggal)->format('Y-m-d') ?? $saldoawalbukubesar->tanggal }}
                    </p>
                </div>
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Periode</p>
                    <p class="mt-0.5 font-bold text-slate-900">
                        {{ $namaBulan[(int) $saldoawalbukubesar->bulan] ?? $saldoawalbukubesar->bulan }} {{ $saldoawalbukubesar->tahun }}
                    </p>
                </div>
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Cabang</p>
                    <p class="mt-0.5 font-bold text-slate-900">
                        @if($saldoawalbukubesar->cabang)
                            {{ $saldoawalbukubesar->kode_cabang }} - {{ $saldoawalbukubesar->cabang->nama_cabang }}
                        @else
                            Semua / Pusat
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <!-- 3. DETAIL TABLE -->
        <div class="rounded-xl bg-white border border-slate-200/80 shadow-2xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                            <th colspan="4" class="px-3.5 py-2">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="list" class="w-3.5 h-3.5 text-white/80"></i>
                                        <span class="text-xs font-bold">Rincian Akun Buku Besar</span>
                                    </div>
                                    <span class="text-[11px] font-semibold text-white/80 font-mono-num">
                                        Total: {{ $saldoawalbukubesar->details->count() }} Akun
                                    </span>
                                </div>
                            </th>
                        </tr>
                        <tr class="text-[11px] font-bold uppercase tracking-wider text-white/90" style="background-color: {{ $themeColor2 }};">
                            <th class="py-2 px-3 w-12 text-center">No</th>
                            <th class="py-2 px-3 w-32">Kode Akun</th>
                            <th class="py-2 px-3">Nama Akun</th>
                            <th class="py-2 px-3 text-right">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($saldoawalbukubesar->details as $idx => $detail)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-1.5 px-3 text-center font-mono-num text-slate-500">{{ $idx + 1 }}</td>
                                <td class="py-1.5 px-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold font-mono-num bg-slate-100 text-slate-800">
                                        {{ $detail->kode_akun }}
                                    </span>
                                </td>
                                <td class="py-1.5 px-3 font-bold text-slate-800">{{ $detail->coa->nama_akun ?? '-' }}</td>
                                <td class="py-1.5 px-3 text-right font-mono-num font-bold text-slate-900">
                                    Rp {{ number_format($detail->jumlah, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-10 text-center text-slate-400 text-xs">Tidak ada rincian akun.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="bg-slate-50 border-t border-slate-200 text-xs font-bold text-slate-800">
                            <td colspan="3" class="px-3.5 py-2.5 text-right uppercase tracking-wider text-[11px] text-slate-500">
                                Total Nominal
                            </td>
                            <td class="px-3.5 py-2.5 text-right font-mono-num text-sm font-black text-slate-900">
                                Rp {{ number_format($totalNominal, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
