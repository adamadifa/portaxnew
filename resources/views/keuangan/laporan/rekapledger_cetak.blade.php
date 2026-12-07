<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekap Ledger</title>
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
        <h4>LAPORAN REKAP LEDGER</h4>
        <h4>PERIODE : {{ \Carbon\Carbon::parse($dari)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->translatedFormat('d F Y') }}</h4>
        @if ($bank)<h4>BANK : {{ $bank->kode_bank }} - {{ strtoupper($bank->nama_bank) }}</h4>@endif
    </div>

    @php $totalDebet = 0; $totalKredit = 0; @endphp
    <table class="datatable3">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Akun</th>
                <th>Nama Akun</th>
                <th>Debet</th>
                <th>Kredit</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rekap as $d)
                @php
                    $totalDebet += (int) $d->total_debet;
                    $totalKredit += (int) $d->total_kredit;
                @endphp
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td class="center">{{ $d->kode_akun ?: '-' }}</td>
                    <td>{{ $d->nama_akun ?? '-' }}</td>
                    <td class="right">{{ number_format((int) $d->total_debet, 0, ',', '.') }}</td>
                    <td class="right">{{ number_format((int) $d->total_kredit, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="center">Tidak ada data rekap ledger pada periode ini.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="right">TOTAL</td>
                <td class="right">{{ number_format($totalDebet, 0, ',', '.') }}</td>
                <td class="right">{{ number_format($totalKredit, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
