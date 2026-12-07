<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kas Besar</title>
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
        <h4>LAPORAN KAS BESAR</h4>
        <h4>PERIODE : {{ \Carbon\Carbon::parse($dari)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->translatedFormat('d F Y') }}</h4>
        @if ($cabang)<h4>CABANG : {{ strtoupper($cabang->nama_cabang) }}</h4>@endif
        @if ($salesman)<h4>SALESMAN : {{ strtoupper($salesman->nama_salesman) }}</h4>@endif
    </div>

    @php $gtTunai=0; $gtTitip=0; $gtTagihan=0; $gtTotal=0; @endphp
    <table class="datatable3">
        <thead>
            <tr>
                <th>Tgl</th>
                <th>No. Bukti</th>
                <th>No. Faktur</th>
                <th>Tgl Faktur</th>
                <th>Salesman</th>
                <th>Cabang</th>
                <th>Kode Pel.</th>
                <th>Nama Pelanggan</th>
                <th>TUNAI</th>
                <th>TITIP BAYAR</th>
                <th>TAGIHAN</th>
                <th>Total</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kasbesar as $d)
                @php
                    $tunai = $d->jenis_transaksi === 'T' ? (int) $d->jumlah : 0;
                    $titip = $d->jenis_bayar === 'TT' ? (int) $d->jumlah : 0;
                    $tagihan = ($d->jenis_transaksi === 'K' && $d->jenis_bayar !== 'TT') ? (int) $d->jumlah : 0;
                    $gtTunai += $tunai; $gtTitip += $titip; $gtTagihan += $tagihan; $gtTotal += (int) $d->jumlah;
                @endphp
                <tr>
                    <td>{{ date('d-m-Y', strtotime($d->tanggal)) }}</td>
                    <td>{{ $d->no_bukti }}</td>
                    <td>{{ $d->no_faktur }}</td>
                    <td>{{ date('d-m-Y', strtotime($d->tgl_faktur)) }}</td>
                    <td>{{ $d->nama_salesman }}</td>
                    <td class="center">{{ $d->kode_cabang }}</td>
                    <td>{{ $d->kode_pelanggan }}</td>
                    <td>{{ $d->nama_pelanggan }}</td>
                    <td class="right">{{ $tunai > 0 ? number_format($tunai, 0, ',', '.') : '-' }}</td>
                    <td class="right">{{ $titip > 0 ? number_format($titip, 0, ',', '.') : '-' }}</td>
                    <td class="right">{{ $tagihan > 0 ? number_format($tagihan, 0, ',', '.') : '-' }}</td>
                    <td class="right"><strong>{{ number_format((int) $d->jumlah, 0, ',', '.') }}</strong></td>
                    <td>{{ $d->keterangan ?: '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="13" class="center">Tidak ada data kas besar pada periode ini.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="8" class="right">TOTAL</td>
                <td class="right">{{ number_format($gtTunai, 0, ',', '.') }}</td>
                <td class="right">{{ number_format($gtTitip, 0, ',', '.') }}</td>
                <td class="right">{{ number_format($gtTagihan, 0, ',', '.') }}</td>
                <td class="right">{{ number_format($gtTotal, 0, ',', '.') }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
