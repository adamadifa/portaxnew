<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kartu Piutang</title>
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
        <h4>LAPORAN KARTU PIUTANG</h4>
        <h4>PERIODE : {{ \Carbon\Carbon::parse($dari)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->translatedFormat('d F Y') }}</h4>
        @if ($cabang)<h4>CABANG : {{ strtoupper($cabang->nama_cabang) }}</h4>@endif
        @if ($salesman)<h4>SALESMAN : {{ strtoupper($salesman->nama_salesman) }}</h4>@endif
    </div>

    @php $gtBruto=0; $gtPeny=0; $gtPot=0; $gtPotis=0; $gtRet=0; $gtNetto=0; $gtBayar=0; $gtSaldo=0; @endphp
    <table class="datatable3">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Last Payment</th>
                <th>No Faktur</th>
                <th>Kode Pel.</th>
                <th>Nama Pelanggan</th>
                <th>Nama Sales</th>
                <th>Cabang</th>
                <th>Jatuh Tempo</th>
                <th>Penjualan Bruto</th>
                <th>Penyesuaian</th>
                <th>Potongan</th>
                <th>Pot. Istimewa</th>
                <th>Retur</th>
                <th>Penjualan Netto</th>
                <th>Pembayaran</th>
                <th>Saldo Akhir</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kartupiutang as $d)
                @php
                    $netto = (int) $d->bruto - (int) $d->penyesuaian - (int) $d->potongan - (int) $d->potongan_istimewa - (int) $d->total_retur;
                    $saldoAkhir = $netto - (int) $d->jml_bayar;
                    $gtBruto += (int) $d->bruto; $gtPeny += (int) $d->penyesuaian;
                    $gtPot += (int) $d->potongan; $gtPotis += (int) $d->potongan_istimewa;
                    $gtRet += (int) $d->total_retur; $gtNetto += $netto;
                    $gtBayar += (int) $d->jml_bayar; $gtSaldo += $saldoAkhir;
                @endphp
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ date('d-m-Y', strtotime($d->tanggal)) }}</td>
                    <td class="center">{{ $d->last_payment ? date('d-m-Y', strtotime($d->last_payment)) : '-' }}</td>
                    <td>{{ $d->no_faktur }}</td>
                    <td>{{ $d->kode_pelanggan }}</td>
                    <td>{{ $d->nama_pelanggan }}</td>
                    <td>{{ $d->nama_salesman }}</td>
                    <td class="center">{{ $d->kode_cabang }}</td>
                    <td class="center">{{ $d->jatuh_tempo ? date('d-m-Y', strtotime($d->jatuh_tempo)) : '-' }}</td>
                    <td class="right">{{ number_format((int) $d->bruto, 0, ',', '.') }}</td>
                    <td class="right">{{ number_format((int) $d->penyesuaian, 0, ',', '.') }}</td>
                    <td class="right">{{ number_format((int) $d->potongan, 0, ',', '.') }}</td>
                    <td class="right">{{ number_format((int) $d->potongan_istimewa, 0, ',', '.') }}</td>
                    <td class="right">{{ number_format((int) $d->total_retur, 0, ',', '.') }}</td>
                    <td class="right"><strong>{{ number_format($netto, 0, ',', '.') }}</strong></td>
                    <td class="right">{{ number_format((int) $d->jml_bayar, 0, ',', '.') }}</td>
                    <td class="right"><strong>{{ number_format($saldoAkhir, 0, ',', '.') }}</strong></td>
                </tr>
            @empty
                <tr><td colspan="17" class="center">Tidak ada data kartu piutang pada periode ini.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="9" class="right">TOTAL</td>
                <td class="right">{{ number_format($gtBruto, 0, ',', '.') }}</td>
                <td class="right">{{ number_format($gtPeny, 0, ',', '.') }}</td>
                <td class="right">{{ number_format($gtPot, 0, ',', '.') }}</td>
                <td class="right">{{ number_format($gtPotis, 0, ',', '.') }}</td>
                <td class="right">{{ number_format($gtRet, 0, ',', '.') }}</td>
                <td class="right">{{ number_format($gtNetto, 0, ',', '.') }}</td>
                <td class="right">{{ number_format($gtBayar, 0, ',', '.') }}</td>
                <td class="right">{{ number_format($gtSaldo, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
