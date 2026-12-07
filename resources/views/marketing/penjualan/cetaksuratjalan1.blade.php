<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Surat Jalan 1 - {{ $penjualan->no_faktur }}</title>
    <style>
        body {
            font-family: Calibri, Arial, sans-serif;
            font-size: 13px;
            color: #000;
            margin: 16px;
        }
        table {
            font-family: Tahoma, Arial, sans-serif;
            font-size: 12px;
        }
        .garis5, .garis5 td, .garis5 tr, .garis5 th {
            border: 1.5px solid black;
            border-collapse: collapse;
            padding: 4px 6px;
        }
        .no-print { margin-bottom: 12px; }
        @media print {
            .no-print { display: none; }
            body { margin: 6px; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()" style="padding:6px 14px; font-weight:bold; cursor:pointer;">Cetak Surat Jalan 1</button>
    </div>

    @php
        $cabang = $penjualan->salesman->cabang ?? $penjualan->pelanggan->cabang ?? null;
    @endphp

    <table border="0" width="100%">
        <tr>
            <td style="width:24%; vertical-align:top;">
                <table class="garis5">
                    <tr><td><strong>SURAT JALAN</strong></td></tr>
                    <tr><td><strong>NOMOR {{ $penjualan->no_faktur }}</strong></td></tr>
                </table>
            </td>
            <td align="left" style="vertical-align:top;">
                <b>{{ strtoupper($cabang->nama_pt ?? 'CV PACIFIC') }}</b><br>
                {{ $cabang->alamat_cabang ?? '-' }}
            </td>
        </tr>
        <tr><td colspan="2"><hr></td></tr>
    </table>

    <table style="width:100%; margin-bottom:12px;">
        <tr>
            <td style="width:14%;">Tanggal</td>
            <td style="width:2%;">:</td>
            <td style="width:30%;">{{ \Carbon\Carbon::parse($penjualan->tanggal)->translatedFormat('d F Y') }}</td>
            <td style="width:6%;"></td>
            <td style="width:14%;">Nama Customer</td>
            <td style="width:2%;">:</td>
            <td><b>{{ $penjualan->kode_pelanggan }}</b> {{ $penjualan->pelanggan->nama_pelanggan ?? '' }} ({{ $penjualan->pelanggan->no_hp_pelanggan ?? '-' }})</td>
        </tr>
        <tr>
            <td>Jenis Transaksi</td>
            <td>:</td>
            <td>{{ $penjualan->jenis_transaksi === 'T' ? 'TUNAI' : 'KREDIT' }}</td>
            <td></td>
            <td>Salesman</td>
            <td>:</td>
            <td><b>{{ $penjualan->kode_salesman }}</b> {{ $penjualan->salesman->nama_salesman ?? '' }}</td>
        </tr>
        <tr>
            <td>Keterangan</td>
            <td>:</td>
            <td>{{ $penjualan->keterangan ?: '-' }}</td>
            <td></td>
            <td>Alamat</td>
            <td>:</td>
            <td>{{ $penjualan->pelanggan->alamat_toko ?? ($penjualan->pelanggan->alamat_pelanggan ?? '-') }}</td>
        </tr>
    </table>

    <table class="garis5" width="100%">
        <thead>
            <tr>
                <th rowspan="2">NO</th>
                <th rowspan="2">KODE BARANG</th>
                <th rowspan="2">NAMA BARANG</th>
                <th colspan="3">JUMLAH</th>
            </tr>
            <tr>
                <th>DUS</th>
                <th>PACK</th>
                <th>PCS</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($penjualan->details as $d)
                @php
                    $isiDus = max(1, (int) ($d->harga->produk->isi_pcs_dus ?? 1));
                    $isiPack = (int) ($d->harga->produk->isi_pcs_pack ?? 0);
                    $sisa = (int) $d->jumlah;
                    $dus = intdiv($sisa, $isiDus);
                    $sisa = $sisa % $isiDus;
                    $pack = $isiPack > 0 ? intdiv($sisa, $isiPack) : 0;
                    $pcs = $isiPack > 0 ? ($sisa % $isiPack) : $sisa;
                @endphp
                <tr>
                    <td align="center">{{ $loop->iteration }}</td>
                    <td align="left">{{ $d->harga->kode_produk ?? $d->kode_harga }}</td>
                    <td align="left">{{ $d->harga->produk->nama_produk ?? $d->kode_harga }}</td>
                    <td align="center">{{ $dus }}</td>
                    <td align="center">{{ $pack }}</td>
                    <td align="center">{{ $pcs }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table width="100%" style="margin-top:28px; text-align:center;">
        <tr>
            <td width="33%">Penerima,<br><br><br>( .............................. )</td>
            <td width="33%">Pengirim / Driver,<br><br><br>( .............................. )</td>
            <td width="33%">Gudang,<br><br><br>( .............................. )</td>
        </tr>
    </table>
</body>
</html>
