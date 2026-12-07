<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Mutasi Bank (Ledger)</title>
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
        <h4>LAPORAN MUTASI BANK / LEDGER</h4>
        <h4>PERIODE : {{ \Carbon\Carbon::parse($dari)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->translatedFormat('d F Y') }}</h4>
        @if ($bank)<h4>BANK : {{ $bank->kode_bank }} - {{ strtoupper($bank->nama_bank) }}</h4>@endif
        @if ($coa)<h4>AKUN : {{ $coa->kode_akun }} - {{ strtoupper($coa->nama_akun) }}</h4>@endif
    </div>

    @php $saldo = 0; $totalDebet = 0; $totalKredit = 0; @endphp
    <table class="datatable3">
        <thead>
            <tr>
                <th>No</th>
                <th>TGL</th>
                <th>No Bukti</th>
                <th>Bank</th>
                <th>Keterangan</th>
                <th>Kode Akun</th>
                <th>Akun</th>
                <th>Debet</th>
                <th>Kredit</th>
                <th>Saldo</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($ledger as $d)
                @php
                    $debet = $d->debet_kredit === 'D' ? (int) $d->jumlah : 0;
                    $kredit = $d->debet_kredit === 'K' ? (int) $d->jumlah : 0;
                    $saldo += ($debet - $kredit);
                    $totalDebet += $debet;
                    $totalKredit += $kredit;
                @endphp
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ date('d-m-Y', strtotime($d->tanggal)) }}</td>
                    <td>{{ $d->no_bukti }}</td>
                    <td>{{ $d->nama_bank ?? $d->kode_bank }}</td>
                    <td>{{ $d->keterangan ?: '-' }}</td>
                    <td class="center">{{ $d->kode_akun ?: '-' }}</td>
                    <td>{{ $d->nama_akun ?? '-' }}</td>
                    <td class="right">{{ $debet > 0 ? number_format($debet, 0, ',', '.') : '' }}</td>
                    <td class="right">{{ $kredit > 0 ? number_format($kredit, 0, ',', '.') : '' }}</td>
                    <td class="right"><strong>{{ number_format($saldo, 0, ',', '.') }}</strong></td>
                </tr>
            @empty
                <tr><td colspan="10" class="center">Tidak ada data mutasi bank pada periode ini.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="7" class="right">TOTAL</td>
                <td class="right">{{ number_format($totalDebet, 0, ',', '.') }}</td>
                <td class="right">{{ number_format($totalKredit, 0, ',', '.') }}</td>
                <td class="right">{{ number_format($saldo, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
