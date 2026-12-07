@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#2563eb';
    $themeColor2 = $general_setting->theme_color_2 ?? '#1d4ed8';
    $totalRetur = (int) $retur->details->sum('subtotal');
@endphp

<x-app-layout>
    <x-slot:title>Detail Retur - {{ $retur->no_retur }}</x-slot:title>

    <div class="w-full space-y-3.5"
         style="--theme-color-1: {{ $themeColor1 }}; --theme-color-2: {{ $themeColor2 }};">

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-1.5 text-[11px] font-semibold text-slate-400 mb-0.5">
                    <a href="{{ route('dashboard') }}" class="hover:text-slate-600 transition-colors">Home</a>
                    <span>/</span>
                    <span>Marketing</span>
                    <span>/</span>
                    <a href="{{ route('retur.index') }}" class="hover:text-slate-600 transition-colors">Retur</a>
                    <span>/</span>
                    <span class="font-bold" style="color: {{ $themeColor1 }};">{{ $retur->no_retur }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <h1 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">Detail Retur {{ $retur->no_retur }}</h1>
                    @if ($retur->jenis_retur === 'GB')
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">GANTI BARANG</span>
                    @else
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">POTONG FAKTUR</span>
                    @endif
                </div>
            </div>

            <div class="shrink-0">
                <a href="{{ route('retur.index') }}"
                   class="inline-flex items-center gap-1.5 h-[34px] px-3.5 rounded-lg border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 text-xs font-bold shadow-2xs transition whitespace-nowrap">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                    <span>Kembali</span>
                </a>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200/80 shadow-2xs p-4">
            <dl class="grid grid-cols-2 sm:grid-cols-6 gap-4 text-xs">
                <div>
                    <dt class="text-[10px] font-bold uppercase text-slate-400">No. Retur</dt>
                    <dd class="font-bold font-mono-num text-slate-900 mt-0.5">{{ $retur->no_retur }}</dd>
                </div>
                <div>
                    <dt class="text-[10px] font-bold uppercase text-slate-400">Tanggal</dt>
                    <dd class="font-bold font-mono-num text-slate-800 mt-0.5">{{ $retur->tanggal }}</dd>
                </div>
                <div>
                    <dt class="text-[10px] font-bold uppercase text-slate-400">No. Faktur</dt>
                    <dd class="font-bold font-mono-num text-blue-600 mt-0.5">
                        <a href="{{ route('penjualan.show', $retur->no_faktur) }}" class="hover:underline">{{ $retur->no_faktur }}</a>
                    </dd>
                </div>
                <div>
                    <dt class="text-[10px] font-bold uppercase text-slate-400">Pelanggan</dt>
                    <dd class="font-bold text-slate-900 mt-0.5">{{ $retur->penjualan->pelanggan->nama_pelanggan ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-[10px] font-bold uppercase text-slate-400">Cabang</dt>
                    <dd class="font-semibold text-slate-800 mt-0.5">{{ $retur->penjualan->salesman->kode_cabang ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-[10px] font-bold uppercase text-slate-400">Total Retur</dt>
                    <dd class="font-black font-mono-num text-slate-900 mt-0.5">Rp {{ number_format($totalRetur, 0, ',', '.') }}</dd>
                </div>
            </dl>
        </div>

        <div class="rounded-xl bg-white border border-slate-200/80 shadow-2xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="text-white" style="background-color: {{ $themeColor1 }};">
                            <th colspan="10" class="px-3.5 py-2">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="package" class="w-3.5 h-3.5 text-white/80"></i>
                                        <span class="text-xs font-bold">Detail Produk Retur</span>
                                    </div>
                                    <span class="text-[11px] font-semibold text-white/80 font-mono-num">{{ $retur->details->count() }} Item</span>
                                </div>
                            </th>
                        </tr>
                        <tr class="text-[11px] font-bold uppercase tracking-wider text-white/90" style="background-color: {{ $themeColor2 }};">
                            <th class="py-2 px-3">No</th>
                            <th class="py-2 px-3">Kode</th>
                            <th class="py-2 px-3 min-w-[200px]">Nama Produk</th>
                            <th class="py-2 px-3 text-center">Dus</th>
                            <th class="py-2 px-3 text-right">Harga Dus</th>
                            <th class="py-2 px-3 text-center">Pack</th>
                            <th class="py-2 px-3 text-right">Harga Pack</th>
                            <th class="py-2 px-3 text-center">Pcs</th>
                            <th class="py-2 px-3 text-right">Harga Pcs</th>
                            <th class="py-2 px-3 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($retur->details as $d)
                            @php
                                $isiDus = max(1, (int) ($d->harga->produk->isi_pcs_dus ?? 1));
                                $isiPack = (int) ($d->harga->produk->isi_pcs_pack ?? 0);
                                $sisa = (int) $d->jumlah;
                                $dus = intdiv($sisa, $isiDus);
                                $sisa = $sisa % $isiDus;
                                $pack = $isiPack > 0 ? intdiv($sisa, $isiPack) : 0;
                                $pcs = $isiPack > 0 ? ($sisa % $isiPack) : $sisa;
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-1.5 px-3 font-mono-num text-slate-500">{{ $loop->iteration }}</td>
                                <td class="py-1.5 px-3 font-mono-num font-bold text-slate-700">{{ $d->harga->kode_produk ?? $d->kode_harga }}</td>
                                <td class="py-1.5 px-3 font-bold text-slate-800">{{ $d->harga->produk->nama_produk ?? $d->kode_harga }}</td>
                                <td class="py-1.5 px-3 text-center font-mono-num font-bold text-slate-700">{{ $dus }}</td>
                                <td class="py-1.5 px-3 text-right font-mono-num text-slate-600">{{ number_format((int) $d->harga_dus, 0, ',', '.') }}</td>
                                <td class="py-1.5 px-3 text-center font-mono-num font-bold text-slate-700">{{ $pack }}</td>
                                <td class="py-1.5 px-3 text-right font-mono-num text-slate-600">{{ number_format((int) $d->harga_pack, 0, ',', '.') }}</td>
                                <td class="py-1.5 px-3 text-center font-mono-num font-bold text-slate-700">{{ $pcs }}</td>
                                <td class="py-1.5 px-3 text-right font-mono-num text-slate-600">{{ number_format((int) $d->harga_pcs, 0, ',', '.') }}</td>
                                <td class="py-1.5 px-3 text-right font-mono-num font-bold text-slate-900">{{ number_format((int) $d->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="py-8 text-center text-slate-400 text-xs">Tidak ada item produk retur.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="bg-slate-50 border-t border-slate-200 text-xs">
                        <tr>
                            <td colspan="9" class="py-2.5 px-3 text-right font-black text-slate-800">TOTAL RETUR</td>
                            <td class="py-2.5 px-3 text-right font-mono-num font-black text-slate-900">Rp {{ number_format($totalRetur, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
