<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekap BG / Giro</title>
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
        <h4>LAPORAN REKAP BG / GIRO</h4>
        <h4>PERIODE : {{ \Carbon\Carbon::parse($dari)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->translatedFormat('d F Y') }}</h4>
        @if ($cabang)<h4>CABANG : {{ strtoupper($cabang->nama_cabang) }}</h4>@endif
    </div>

    @php $gt = 0; $gtBelum = 0; @endphp
    <table class="datatable3">
        <thead>
            <tr>
                <th>TGL PENERIMAAN</th>
                <th>SALES</th>
                <th>NO FAKTUR</th>
                <th>NAMA PELANGGAN</th>
                <th>NAMA BANK</th>
                <th>NO CHEQUE / GIRO</th>
                <th>TGL JATUH TEMPO</th>
                <th>JUMLAH PENERIMAAN</th>
                <th>STATUS</th>
                <th>SALDO GIRO BELUM CAIR</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rekapbg as $d)
                @php
                    $belum = $d->status === '0' ? (int) $d->jumlah : 0;
                    $gt += (int) $d->jumlah;
                    $gtBelum += $belum;
                @endphp
                <tr>
                    <td class="center">{{ date('d-m-Y', strtotime($d->tanggal)) }}</td>
                    <td>{{ $d->nama_salesman }}</td>
                    <td>{{ $d->no_faktur }}</td>
                    <td>{{ $d->nama_pelanggan }}</td>
                    <td>{{ $d->bank_pengirim }}</td>
                    <td>{{ $d->no_giro }}</td>
                    <td class="center">{{ date('d-m-Y', strtotime($d->jatuh_tempo)) }}</td>
                    <td class="right">{{ number_format((int) $d->jumlah, 0, ',', '.') }}</td>
                    <td class="center">{{ $d->status === '1' ? 'CAIR' : ($d->status === '2' ? 'DITOLAK' : 'PENDING') }}</td>
                    <td class="right">{{ $belum > 0 ? number_format($belum, 0, ',', '.') : '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="10" class="center">Tidak ada data rekap BG/Giro pada periode ini.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="7" class="right">TOTAL</td>
                <td class="right">{{ number_format($gt, 0, ',', '.') }}</td>
                <td></td>
                <td class="right">{{ number_format($gtBelum, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
