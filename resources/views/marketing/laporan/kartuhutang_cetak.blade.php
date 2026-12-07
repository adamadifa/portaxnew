<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kartu Hutang</title>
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
        <h4>LAPORAN KARTU HUTANG</h4>
        <h4>PERIODE : {{ \Carbon\Carbon::parse($dari)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->translatedFormat('d F Y') }}</h4>
        @if ($cabang)<h4>CABANG : {{ strtoupper($cabang->nama_cabang) }}</h4>@endif
        @if ($supplier)<h4>SUPPLIER : {{ strtoupper($supplier->nama_supplier) }}</h4>@endif
    </div>

    @php $gtPembelian = 0; $gtBayar = 0; $gtSaldo = 0; @endphp
    <table class="datatable3">
        <thead>
            <tr>
                <th>NO</th>
                <th>TGL</th>
                <th>NO BUKTI</th>
                <th>CABANG</th>
                <th>SUPPLIER</th>
                <th>PEMBELIAN (DPP + PPN)</th>
                <th>PEMBAYARAN</th>
                <th>SALDO AKHIR</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kartuhutang as $d)
                @php
                    $dpp = (int) $d->total_dpp;
                    $pembelian = (int) round($dpp + ($dpp * (11 / 12) * 0.12));
                    $bayar = (int) $d->jml_bayar;
                    $saldoAkhir = $pembelian - $bayar;
                    $gtPembelian += $pembelian; $gtBayar += $bayar; $gtSaldo += $saldoAkhir;
                @endphp
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ date('d-m-Y', strtotime($d->tanggal)) }}</td>
                    <td>{{ $d->no_bukti }}</td>
                    <td class="center">{{ $d->kode_cabang ?: 'PST' }}</td>
                    <td>{{ $d->nama_supplier }}</td>
                    <td class="right">{{ number_format($pembelian, 0, ',', '.') }}</td>
                    <td class="right">{{ number_format($bayar, 0, ',', '.') }}</td>
                    <td class="right"><strong>{{ number_format($saldoAkhir, 0, ',', '.') }}</strong></td>
                </tr>
            @empty
                <tr><td colspan="8" class="center">Tidak ada data kartu hutang pada periode ini.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" class="right">TOTAL</td>
                <td class="right">{{ number_format($gtPembelian, 0, ',', '.') }}</td>
                <td class="right">{{ number_format($gtBayar, 0, ',', '.') }}</td>
                <td class="right">{{ number_format($gtSaldo, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
