<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Tunai Kredit</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; font-size: 11px; color: #000; margin: 12px; }
        .header { margin-bottom: 12px; }
        .header h4 { margin: 2px 0; font-size: 13px; text-transform: uppercase; }
        table.datatable3 { border-collapse: collapse; width: 100%; font-size: 11px; }
        table.datatable3 th, table.datatable3 td { border: 1px solid #000; padding: 4px 6px; }
        table.datatable3 thead th { background-color: #024a75; color: #fff; text-align: center; font-weight: bold; }
        table.datatable3 tfoot td { background-color: #f1f5f9; font-weight: bold; }
        .green { background-color: #16a34a !important; color: #fff !important; }
        .right { text-align: right; }
        .center { text-align: center; }
        .no-print { margin-bottom: 10px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print"><button onclick="window.print()" style="padding:5px 12px;font-weight:bold;cursor:pointer;">Cetak</button></div>
    <div class="header">
        <h4>LAPORAN PENJUALAN TUNAI &amp; KREDIT</h4>
        <h4>PERIODE : {{ \Carbon\Carbon::parse($dari)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->translatedFormat('d F Y') }}</h4>
        @if ($cabang)<h4>CABANG : {{ strtoupper($cabang->nama_cabang) }}</h4>@endif
        @if ($salesman)<h4>SALESMAN : {{ strtoupper($salesman->nama_salesman) }}</h4>@endif
    </div>

    @php $gtTunai = 0; $gtKredit = 0; $gtAll = 0; @endphp
    <table class="datatable3">
        <thead>
            <tr>
                <th rowspan="3">Kode</th>
                <th rowspan="3">Nama Barang</th>
                <th colspan="4">Penjualan Tunai</th>
                <th colspan="4">Penjualan Kredit</th>
                <th colspan="4">Total Penjualan Tunai Kredit</th>
            </tr>
            <tr>
                <th colspan="3">Qty</th>
                <th rowspan="2">Total</th>
                <th colspan="3">Qty</th>
                <th rowspan="2">Total</th>
                <th colspan="3">Total Qty</th>
                <th rowspan="2">Total Penjualan</th>
            </tr>
            <tr>
                <th>Dus</th><th>Pack</th><th>Pcs</th>
                <th>Dus</th><th>Pack</th><th>Pcs</th>
                <th>Dus</th><th>Pack</th><th>Pcs</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $r)
                @php
                    $isiDus = max(1, (int) ($r->isi_pcs_dus ?? 1));
                    $isiPack = (int) ($r->isi_pcs_pack ?? 0);
                    $calc = function (int $jml) use ($isiDus, $isiPack) {
                        $d = intdiv($jml, $isiDus); $s = $jml % $isiDus;
                        $p = $isiPack > 0 ? intdiv($s, $isiPack) : 0;
                        $c = $isiPack > 0 ? ($s % $isiPack) : $s;
                        return [$d, $p, $c];
                    };
                    [$dt, $pt, $ct] = $calc((int) $r->jml_tunai);
                    [$dk, $pk, $ck] = $calc((int) $r->jml_kredit);
                    [$da, $pa, $ca] = $calc((int) $r->jml_tunai + (int) $r->jml_kredit);
                    $rowTotal = (int) $r->total_tunai + (int) $r->total_kredit;
                    $gtTunai += (int) $r->total_tunai;
                    $gtKredit += (int) $r->total_kredit;
                    $gtAll += $rowTotal;
                @endphp
                <tr>
                    <td class="center">{{ $r->kode_produk }}</td>
                    <td>{{ $r->nama_produk }}</td>
                    <td class="center">{{ $dt }}</td><td class="center">{{ $pt }}</td><td class="center">{{ $ct }}</td>
                    <td class="right">{{ number_format((int) $r->total_tunai, 0, ',', '.') }}</td>
                    <td class="center">{{ $dk }}</td><td class="center">{{ $pk }}</td><td class="center">{{ $ck }}</td>
                    <td class="right">{{ number_format((int) $r->total_kredit, 0, ',', '.') }}</td>
                    <td class="center">{{ $da }}</td><td class="center">{{ $pa }}</td><td class="center">{{ $ca }}</td>
                    <td class="right"><strong>{{ number_format($rowTotal, 0, ',', '.') }}</strong></td>
                </tr>
            @empty
                <tr><td colspan="14" class="center">Tidak ada data penjualan pada periode ini.</td></tr>
            @endforelse
        </tbody>
        @php
            $retT = (int) ($retur->retur_tunai ?? 0); $retK = (int) ($retur->retur_kredit ?? 0);
            $potT = (int) ($potongan->potongan_tunai ?? 0); $potK = (int) ($potongan->potongan_kredit ?? 0);
            $penyT = (int) ($potongan->peny_tunai ?? 0); $penyK = (int) ($potongan->peny_kredit ?? 0);
            $potisT = (int) ($potongan->potis_tunai ?? 0); $potisK = (int) ($potongan->potis_kredit ?? 0);
            $netT = $gtTunai - $retT - $potT - $penyT - $potisT;
            $netK = $gtKredit - $retK - $potK - $penyK - $potisK;
        @endphp
        <tfoot>
            <tr>
                <td colspan="5" class="green">TOTAL</td>
                <td class="right green">{{ number_format($gtTunai, 0, ',', '.') }}</td>
                <td colspan="3" class="green"></td>
                <td class="right green">{{ number_format($gtKredit, 0, ',', '.') }}</td>
                <td colspan="3" class="green"></td>
                <td class="right green">{{ number_format($gtAll, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td colspan="5">Retur Penjualan</td>
                <td class="right">{{ number_format($retT, 0, ',', '.') }}</td>
                <td colspan="3"></td>
                <td class="right">{{ number_format($retK, 0, ',', '.') }}</td>
                <td colspan="3"></td>
                <td class="right">{{ number_format($retT + $retK, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td colspan="5">Potongan</td>
                <td class="right">{{ number_format($potT, 0, ',', '.') }}</td>
                <td colspan="3"></td>
                <td class="right">{{ number_format($potK, 0, ',', '.') }}</td>
                <td colspan="3"></td>
                <td class="right">{{ number_format($potT + $potK, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td colspan="5">Penyesuaian</td>
                <td class="right">{{ number_format($penyT, 0, ',', '.') }}</td>
                <td colspan="3"></td>
                <td class="right">{{ number_format($penyK, 0, ',', '.') }}</td>
                <td colspan="3"></td>
                <td class="right">{{ number_format($penyT + $penyK, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td colspan="5">Potongan Istimewa</td>
                <td class="right">{{ number_format($potisT, 0, ',', '.') }}</td>
                <td colspan="3"></td>
                <td class="right">{{ number_format($potisK, 0, ',', '.') }}</td>
                <td colspan="3"></td>
                <td class="right">{{ number_format($potisT + $potisK, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td colspan="5" class="green">NETTO</td>
                <td class="right green">{{ number_format($netT, 0, ',', '.') }}</td>
                <td colspan="3" class="green"></td>
                <td class="right green">{{ number_format($netK, 0, ',', '.') }}</td>
                <td colspan="3" class="green"></td>
                <td class="right green">{{ number_format($netT + $netK, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
