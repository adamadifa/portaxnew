<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Saldo Kas Besar</title>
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
        <h4>LAPORAN SALDO KAS BESAR</h4>
        <h4>PERIODE : {{ \Carbon\Carbon::parse($dari)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->translatedFormat('d F Y') }}</h4>
        @if ($cabang)<h4>CABANG : {{ strtoupper($cabang->nama_cabang) }}</h4>@endif
    </div>

    @php $saldo = $saldoAwal; $gtTunai = 0; $gtGiro = 0; $gtTransfer = 0; $gtTotal = 0; @endphp
    <table class="datatable3">
        <thead>
            <tr>
                <th rowspan="2">TGL</th>
                <th colspan="4">PENERIMAAN</th>
                <th rowspan="2">SALDO KAS BESAR</th>
            </tr>
            <tr>
                <th>TUNAI</th>
                <th>GIRO</th>
                <th>TRANSFER</th>
                <th>TOTAL</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="5"><strong>SALDO AWAL</strong></td>
                <td class="right"><strong>{{ number_format($saldoAwal, 0, ',', '.') }}</strong></td>
            </tr>
            @forelse ($penerimaan as $d)
                @php
                    $saldo += (int) $d->total;
                    $gtTunai += (int) $d->tunai;
                    $gtGiro += (int) $d->giro;
                    $gtTransfer += (int) $d->transfer;
                    $gtTotal += (int) $d->total;
                @endphp
                <tr>
                    <td class="center">{{ date('d-m-Y', strtotime($d->tanggal)) }}</td>
                    <td class="right">{{ number_format((int) $d->tunai, 0, ',', '.') }}</td>
                    <td class="right">{{ number_format((int) $d->giro, 0, ',', '.') }}</td>
                    <td class="right">{{ number_format((int) $d->transfer, 0, ',', '.') }}</td>
                    <td class="right"><strong>{{ number_format((int) $d->total, 0, ',', '.') }}</strong></td>
                    <td class="right"><strong>{{ number_format($saldo, 0, ',', '.') }}</strong></td>
                </tr>
            @empty
                <tr><td colspan="6" class="center">Tidak ada data penerimaan pada periode ini.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td class="center">TOTAL</td>
                <td class="right">{{ number_format($gtTunai, 0, ',', '.') }}</td>
                <td class="right">{{ number_format($gtGiro, 0, ',', '.') }}</td>
                <td class="right">{{ number_format($gtTransfer, 0, ',', '.') }}</td>
                <td class="right">{{ number_format($gtTotal, 0, ',', '.') }}</td>
                <td class="right">{{ number_format($saldo, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
