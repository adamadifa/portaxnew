<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Biaya {{ date('Y-m-d H:i:s') }}</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; font-size: 11px; color: #000; margin: 12px; }
        .header { margin-bottom: 12px; }
        .header h4 { margin: 2px 0; font-size: 13px; text-transform: uppercase; }
        table.datatable3 { border-collapse: collapse; width: 100%; font-size: 11px; }
        table.datatable3 th, table.datatable3 td { border: 1px solid #000; padding: 4px 6px; }
        table.datatable3 thead th { background-color: #024a75; color: #fff; text-align: center; font-weight: bold; font-size: 11px; }
        .right { text-align: right; }
        .center { text-align: center; }
        .no-print { margin-bottom: 10px; }
        @media print { .no-print { display: none; } }
    </style>
</head>

<body>
    @if(empty($isExcel))
        <div class="no-print"><button onclick="window.print()" style="padding:5px 12px;font-weight:bold;cursor:pointer;">Cetak</button></div>
    @endif

    <div class="header">
        <h4 class="title">LAPORAN BIAYA</h4>
        <h4>PERIODE {{ \Carbon\Carbon::parse($dari)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->translatedFormat('d F Y') }}</h4>
        @if($cabang !== 'Semua Cabang')
            <h4>CABANG: {{ strtoupper($cabang) }}</h4>
        @endif
    </div>

    <div class="content">
        <table class="datatable3">
            <thead>
                <tr>
                    <th>TANGGAL</th>
                    <th>KODE AKUN</th>
                    <th>NAMA AKUN</th>
                    <th>KETERANGAN</th>
                    <th>JUMLAH</th>
                </tr>
            </thead>
            <tbody>
                @php $grandTotal = 0; @endphp
                @forelse($biaya as $d)
                    @php
                        $jumlah = (float) $d->jml_debet;
                        $grandTotal += $jumlah;
                    @endphp
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($d->tanggal)->translatedFormat('d F Y') }}</td>
                        <td>{{ $d->kode_akun }}</td>
                        <td>{{ $d->nama_akun }}</td>
                        <td>{{ $d->keterangan }}</td>
                        <td class="right">{{ number_format($jumlah, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="center">Tidak ada data biaya pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr style="background-color: #333; color: white; font-weight: bold;">
                    <td colspan="4" class="center">TOTAL</td>
                    <td class="right">{{ number_format($grandTotal, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</body>

</html>
