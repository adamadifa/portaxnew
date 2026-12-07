<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jurnal Umum {{ date('Y-m-d H:i:s') }}</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; font-size: 11px; color: #000; margin: 12px; }
        .header { margin-bottom: 12px; }
        .header h4 { margin: 2px 0; font-size: 13px; text-transform: uppercase; }
        table.datatable3 { border-collapse: collapse; width: 100%; font-size: 11px; }
        table.datatable3 th, table.datatable3 td { border: 1px solid #000; padding: 4px 6px; }
        table.datatable3 thead th { background-color: #024a75; color: #fff; text-align: center; font-weight: bold; font-size: 11px; }
        table.datatable3 tfoot th { background-color: #024a75; color: #fff; font-weight: bold; }
        .right { text-align: right; }
        .no-print { margin-bottom: 10px; }
        @media print { .no-print { display: none; } }
    </style>
</head>

<body>
    @if(empty($isExcel))
        <div class="no-print"><button onclick="window.print()" style="padding:5px 12px;font-weight:bold;cursor:pointer;">Cetak</button></div>
    @endif

    <div class="header">
        <h4 class="title">JURNAL UMUM</h4>
        <h4>PERIODE {{ \Carbon\Carbon::parse($dari)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->translatedFormat('d F Y') }}</h4>
    </div>

    <div class="content">
        <table class="datatable3">
            <thead>
                <tr>
                    <th style="width: 10%;">TGL</th>
                    <th>NO BUKTI</th>
                    <th>KETERANGAN</th>
                    <th>PERUNTUKAN</th>
                    <th>KODE AKUN</th>
                    <th>NAMA AKUN</th>
                    <th>DEBET</th>
                    <th>KREDIT</th>
                    <th>#</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $totalDebet = 0;
                    $totalKredit = 0;
                @endphp
                @forelse($jurnalumum as $d)
                    @php
                        $debet = $d->debet_kredit === 'D' ? (float) $d->jumlah : 0;
                        $kredit = $d->debet_kredit === 'K' ? (float) $d->jumlah : 0;
                        $totalDebet += $debet;
                        $totalKredit += $kredit;
                    @endphp
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($d->tanggal)->translatedFormat('d F Y') }}</td>
                        <td>{{ $d->kode_ju }}</td>
                        <td>{{ $d->keterangan }}</td>
                        <td>{{ $d->kode_peruntukan === 'PC' ? $d->kode_cabang : $d->kode_peruntukan }}</td>
                        <td>'{{ $d->resolved_kode_akun }}</td>
                        <td>{{ $d->nama_akun }}</td>
                        <td class="right">{{ number_format($debet, 0, ',', '.') }}</td>
                        <td class="right">{{ number_format($kredit, 0, ',', '.') }}</td>
                        <td></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align: center;">Tidak ada data jurnal umum pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="6">TOTAL</th>
                    <th class="right">{{ number_format($totalDebet, 0, ',', '.') }}</th>
                    <th class="right">{{ number_format($totalKredit, 0, ',', '.') }}</th>
                    <th></th>
                </tr>
            </tfoot>
        </table>
    </div>
</body>

</html>
