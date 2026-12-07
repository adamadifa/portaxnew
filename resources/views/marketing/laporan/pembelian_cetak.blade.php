<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pembelian Marketing</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; font-size: 11px; color: #000; margin: 12px; }
        .header { margin-bottom: 12px; }
        .header h4 { margin: 2px 0; font-size: 13px; text-transform: uppercase; }
        table.datatable3 { border-collapse: collapse; width: 100%; font-size: 11px; }
        table.datatable3 th, table.datatable3 td { border: 1px solid #000; padding: 4px 6px; }
        table.datatable3 thead th { background-color: #024a75; color: #fff; text-align: center; font-weight: bold; }
        table.datatable3 tfoot td { background-color: #024a75; color: #fff; font-weight: bold; }
        .right { text-align: right; }
        .center { text-align: center; }
        .no-print { margin-bottom: 10px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print"><button onclick="window.print()" style="padding:5px 12px;font-weight:bold;cursor:pointer;">Cetak</button></div>
    <div class="header">
        <h4>LAPORAN PEMBELIAN MARKETING</h4>
        <h4>PERIODE : {{ \Carbon\Carbon::parse($dari)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->translatedFormat('d F Y') }}</h4>
        @if ($cabang)<h4>CABANG : {{ strtoupper($cabang->nama_cabang) }}</h4>@endif
        @if ($supplier)<h4>SUPPLIER : {{ strtoupper($supplier->nama_supplier) }}</h4>@endif
    </div>

    @php $grouped = $pembelian->groupBy('no_bukti'); $gtDpp=0; $gtDppLain=0; $gtPpn=0; $gtJml=0; @endphp
    <table class="datatable3">
        <thead>
            <tr>
                <th rowspan="2">Tanggal</th>
                <th rowspan="2">No. Bukti</th>
                <th rowspan="2">Cabang</th>
                <th rowspan="2">Supplier</th>
                <th rowspan="2">Nama Produk</th>
                <th colspan="6">Subtotal</th>
                <th rowspan="2">Total</th>
                <th rowspan="2">Jenis</th>
                <th rowspan="2">Status</th>
            </tr>
            <tr>
                <th>DUS</th>
                <th>HARGA / DUS</th>
                <th>DPP</th>
                <th>DPP LAIN</th>
                <th>PPN</th>
                <th>JUMLAH</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($grouped as $noBukti => $rows)
                @php
                    $first = $rows->first();
                    $cnt = $rows->count();
                    $bDpp = $rows->sum('subtotal');
                    $bTotal = round($bDpp + ($bDpp * (11 / 12) * 0.12));
                @endphp
                @foreach ($rows as $idx => $d)
                    @php
                        $isiDus = max(1, (int) ($d->isi_pcs_dus ?? 1));
                        $dus = intdiv((int) $d->jumlah, $isiDus);
                        $dpp = (int) $d->subtotal;
                        $dppLain = $dpp * (11 / 12);
                        $ppn = $dppLain * 0.12;
                        $jml = $dpp + $ppn;
                        $gtDpp += $dpp; $gtDppLain += $dppLain; $gtPpn += $ppn; $gtJml += $jml;
                    @endphp
                    <tr>
                        @if ($idx === 0)
                            <td rowspan="{{ $cnt }}">{{ date('d-m-Y', strtotime($first->tanggal)) }}</td>
                            <td rowspan="{{ $cnt }}">{{ $first->no_bukti }}</td>
                            <td rowspan="{{ $cnt }}" class="center">{{ $first->kode_cabang ?: 'PST' }}</td>
                            <td rowspan="{{ $cnt }}">{{ $first->nama_supplier }}</td>
                        @endif
                        <td>{{ $d->nama_produk }}</td>
                        <td class="center">{{ number_format($dus, 0, ',', '.') }}</td>
                        <td class="right">{{ number_format((int) $d->harga_dus, 0, ',', '.') }}</td>
                        <td class="right">{{ number_format($dpp, 0, ',', '.') }}</td>
                        <td class="right">{{ number_format(round($dppLain), 0, ',', '.') }}</td>
                        <td class="right">{{ number_format(round($ppn), 0, ',', '.') }}</td>
                        <td class="right">{{ number_format(round($jml), 0, ',', '.') }}</td>
                        @if ($idx === 0)
                            <td rowspan="{{ $cnt }}" class="right"><strong>{{ number_format($bTotal, 0, ',', '.') }}</strong></td>
                            <td rowspan="{{ $cnt }}" class="center">{{ $first->jenis_transaksi === 'T' ? 'TUNAI' : 'KREDIT' }}</td>
                            <td rowspan="{{ $cnt }}" class="center">{{ $first->status === '1' ? 'LUNAS' : 'BELUM LUNAS' }}</td>
                        @endif
                    </tr>
                @endforeach
            @empty
                <tr><td colspan="14" class="center">Tidak ada data pembelian pada periode ini.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="7" class="center">TOTAL</td>
                <td class="right">{{ number_format(round($gtDpp), 0, ',', '.') }}</td>
                <td class="right">{{ number_format(round($gtDppLain), 0, ',', '.') }}</td>
                <td class="right">{{ number_format(round($gtPpn), 0, ',', '.') }}</td>
                <td class="right">{{ number_format(round($gtJml), 0, ',', '.') }}</td>
                <td class="right">{{ number_format(round($gtJml), 0, ',', '.') }}</td>
                <td colspan="2"></td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
