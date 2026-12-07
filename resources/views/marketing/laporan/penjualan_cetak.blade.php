<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; font-size: 11px; color: #000; margin: 12px; }
        .header { margin-bottom: 12px; }
        .header h4 { margin: 2px 0; font-size: 13px; text-transform: uppercase; }
        table.datatable3 { border-collapse: collapse; width: 100%; font-size: 11px; }
        table.datatable3 th, table.datatable3 td { border: 1px solid #000; padding: 4px 6px; }
        table.datatable3 thead th { background-color: #024a75; color: #fff; text-align: center; font-weight: bold; }
        table.datatable3 tfoot td, table.datatable3 tfoot th { background-color: #024a75; color: #fff; font-weight: bold; }
        .right { text-align: right; }
        .center { text-align: center; }
        .batal { background-color: #fee2e2; color: #991b1b; }
        .no-print { margin-bottom: 10px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print"><button onclick="window.print()" style="padding:5px 12px;font-weight:bold;cursor:pointer;">Cetak</button></div>
    <div class="header">
        <h4>LAPORAN PENJUALAN</h4>
        <h4>PERIODE : {{ \Carbon\Carbon::parse($dari)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->translatedFormat('d F Y') }}</h4>
        @if ($cabang)<h4>CABANG : {{ strtoupper($cabang->nama_cabang) }}</h4>@endif
        @if ($salesman)<h4>SALESMAN : {{ strtoupper($salesman->nama_salesman) }}</h4>@endif
    </div>

    @php
        $grouped = $penjualan->groupBy('no_faktur');
        $gtBruto = 0; $gtPot = 0; $gtPotis = 0; $gtPeny = 0; $gtNetto = 0;
    @endphp
    <table class="datatable3">
        <thead>
            <tr>
                <th rowspan="2">Tanggal</th>
                <th rowspan="2">No. Faktur</th>
                <th rowspan="2">Kode</th>
                <th rowspan="2">Nama Pelanggan</th>
                <th rowspan="2">Nama Salesman</th>
                <th rowspan="2">Nama Produk</th>
                <th colspan="7">Qty &amp; Subtotal</th>
                <th rowspan="2">Potongan</th>
                <th rowspan="2">Pot. Istimewa</th>
                <th rowspan="2">Penyesuaian</th>
                <th rowspan="2">Netto</th>
                <th rowspan="2">T/K</th>
                <th rowspan="2">Bayar</th>
            </tr>
            <tr>
                <th>Dus</th>
                <th>Harga</th>
                <th>Pack</th>
                <th>Harga</th>
                <th>Pcs</th>
                <th>Harga</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($grouped as $noFaktur => $rows)
                @php
                    $first = $rows->first();
                    $fBruto = $rows->sum('subtotal');
                    $fPot = (int) $first->potongan;
                    $fPotis = (int) $first->potongan_istimewa;
                    $fPeny = (int) $first->penyesuaian;
                    $fNetto = $first->status_batal === '1' ? 0 : ($fBruto - $fPot - $fPotis - $fPeny);
                    if ($first->status_batal !== '1') {
                        $gtBruto += $fBruto; $gtPot += $fPot; $gtPotis += $fPotis; $gtPeny += $fPeny; $gtNetto += $fNetto;
                    }
                    $cnt = $rows->count();
                @endphp
                @foreach ($rows as $idx => $d)
                    @php
                        $isiDus = max(1, (int) ($d->isi_pcs_dus ?? 1));
                        $isiPack = (int) ($d->isi_pcs_pack ?? 0);
                        $sisa = (int) $d->jumlah;
                        $dus = intdiv($sisa, $isiDus); $sisa = $sisa % $isiDus;
                        $pack = $isiPack > 0 ? intdiv($sisa, $isiPack) : 0;
                        $pcs = $isiPack > 0 ? ($sisa % $isiPack) : $sisa;
                    @endphp
                    <tr class="{{ $first->status_batal === '1' ? 'batal' : '' }}">
                        @if ($idx === 0)
                            <td rowspan="{{ $cnt }}">{{ date('d-m-Y', strtotime($first->tanggal)) }}</td>
                            <td rowspan="{{ $cnt }}">{{ $first->no_faktur }}</td>
                            <td rowspan="{{ $cnt }}">{{ $first->kode_pelanggan }}</td>
                            <td rowspan="{{ $cnt }}">{{ $first->nama_pelanggan }}</td>
                            <td rowspan="{{ $cnt }}">{{ $first->nama_salesman }}</td>
                        @endif
                        <td>{{ $d->nama_produk }}</td>
                        <td class="center">{{ $dus }}</td>
                        <td class="right">{{ number_format((int) $d->harga_dus, 0, ',', '.') }}</td>
                        <td class="center">{{ $pack }}</td>
                        <td class="right">{{ number_format((int) $d->harga_pack, 0, ',', '.') }}</td>
                        <td class="center">{{ $pcs }}</td>
                        <td class="right">{{ number_format((int) $d->harga_pcs, 0, ',', '.') }}</td>
                        <td class="right">{{ number_format((int) $d->subtotal, 0, ',', '.') }}</td>
                        @if ($idx === 0)
                            <td rowspan="{{ $cnt }}" class="right">{{ number_format($fPot, 0, ',', '.') }}</td>
                            <td rowspan="{{ $cnt }}" class="right">{{ number_format($fPotis, 0, ',', '.') }}</td>
                            <td rowspan="{{ $cnt }}" class="right">{{ number_format($fPeny, 0, ',', '.') }}</td>
                            <td rowspan="{{ $cnt }}" class="right"><strong>{{ number_format($fNetto, 0, ',', '.') }}</strong></td>
                            <td rowspan="{{ $cnt }}" class="center">{{ $first->jenis_transaksi }}</td>
                            <td rowspan="{{ $cnt }}" class="center">{{ $first->jenis_bayar }}</td>
                        @endif
                    </tr>
                @endforeach
            @empty
                <tr><td colspan="19" class="center">Tidak ada data penjualan pada periode ini.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="12" class="right">TOTAL</td>
                <td class="right">{{ number_format($gtBruto, 0, ',', '.') }}</td>
                <td class="right">{{ number_format($gtPot, 0, ',', '.') }}</td>
                <td class="right">{{ number_format($gtPotis, 0, ',', '.') }}</td>
                <td class="right">{{ number_format($gtPeny, 0, ',', '.') }}</td>
                <td class="right">{{ number_format($gtNetto, 0, ',', '.') }}</td>
                <td colspan="2"></td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
