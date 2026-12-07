<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Faktur {{ $penjualan->no_faktur }}</title>
    <style>
        body {
            letter-spacing: 0px;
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
        .no-print {
            margin-bottom: 12px;
        }
        @media print {
            .no-print { display: none; }
            body { margin: 6px; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()" style="padding:6px 14px; font-weight:bold; cursor:pointer;">Cetak Faktur</button>
    </div>

    @php
        $cabang = $penjualan->salesman->cabang ?? $penjualan->pelanggan->cabang ?? null;
    @endphp

    <table border="0" width="100%">
        <tr>
            <td style="width:22%; vertical-align:top;">
                <table class="garis5">
                    <tr>
                        <td><strong>FAKTUR</strong></td>
                    </tr>
                    <tr>
                        <td><strong>NOMOR {{ $penjualan->no_faktur }}</strong></td>
                    </tr>
                </table>
            </td>
            <td align="left" style="vertical-align:top;">
                <b>{{ strtoupper($cabang->nama_pt ?? 'CV PACIFIC') }}</b><br>
                {{ $cabang->alamat_cabang ?? '-' }}
            </td>
        </tr>
        <tr>
            <td colspan="2"><hr></td>
        </tr>
    </table>

    <table style="width: 100%; margin-bottom: 12px;">
        <tr>
            <td style="width:14%;">Tanggal</td>
            <td style="width:2%;">:</td>
            <td style="width:30%;">{{ \Carbon\Carbon::parse($penjualan->tanggal)->translatedFormat('d F Y') }}</td>
            <td style="width:8%;"></td>
            <td style="width:14%;">Nama Customer</td>
            <td style="width:2%;">:</td>
            <td>{{ $penjualan->pelanggan->nama_pelanggan ?? $penjualan->kode_pelanggan }}</td>
        </tr>
        <tr>
            <td>Jenis Transaksi</td>
            <td>:</td>
            <td>{{ $penjualan->jenis_transaksi === 'T' ? 'TUNAI' : 'KREDIT' }}</td>
            <td></td>
            <td>Alamat</td>
            <td>:</td>
            <td>{{ $penjualan->pelanggan->alamat_toko ?? ($penjualan->pelanggan->alamat_pelanggan ?? '-') }}</td>
        </tr>
        <tr>
            <td>Salesman</td>
            <td>:</td>
            <td>{{ $penjualan->salesman->nama_salesman ?? $penjualan->kode_salesman }}</td>
            <td></td>
            <td>Status</td>
            <td>:</td>
            <td>{{ $penjualan->status_batal === '1' ? 'BATAL' : 'AKTIF' }}</td>
        </tr>
    </table>

    <table class="garis5" width="100%">
        <thead>
            <tr>
                <th rowspan="2">NO</th>
                <th rowspan="2">KODE BARANG</th>
                <th rowspan="2">NAMA BARANG</th>
                <th rowspan="2">HARGA</th>
                <th colspan="3">JUMLAH</th>
                <th rowspan="2">TOTAL</th>
            </tr>
            <tr>
                <th>DUS</th>
                <th>PACK</th>
                <th>PCS</th>
            </tr>
        </thead>
        <tbody>
            @php $subtotal = 0; @endphp
            @foreach ($penjualan->details as $d)
                @php
                    $isiDus = max(1, (int) ($d->harga->produk->isi_pcs_dus ?? 1));
                    $isiPack = (int) ($d->harga->produk->isi_pcs_pack ?? 0);
                    $sisa = (int) $d->jumlah;
                    $dus = intdiv($sisa, $isiDus);
                    $sisa = $sisa % $isiDus;
                    $pack = $isiPack > 0 ? intdiv($sisa, $isiPack) : 0;
                    $pcs = $isiPack > 0 ? ($sisa % $isiPack) : $sisa;
                    $subtotal += (int) $d->subtotal;
                @endphp
                <tr>
                    <td align="center">{{ $loop->iteration }}</td>
                    <td align="left">{{ $d->harga->kode_produk ?? $d->kode_harga }}</td>
                    <td align="left">{{ $d->harga->produk->nama_produk ?? $d->kode_harga }}</td>
                    <td align="right">{{ number_format((int) $d->harga_dus, 0, ',', '.') }}</td>
                    <td align="center">{{ $dus }}</td>
                    <td align="center">{{ $pack }}</td>
                    <td align="center">{{ $pcs }}</td>
                    <td align="right">{{ number_format((int) $d->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            @php
                $totalPotongan = (int) $penjualan->potongan + (int) $penjualan->potongan_istimewa + (int) $penjualan->penyesuaian;
                $grandTotal = max(0, $subtotal - $totalPotongan + (int) $penjualan->ppn);
            @endphp
            <tr>
                <td colspan="7" align="right"><strong>SUBTOTAL</strong></td>
                <td align="right"><strong>{{ number_format($subtotal, 0, ',', '.') }}</strong></td>
            </tr>
            <tr>
                <td colspan="7" align="right">Potongan</td>
                <td align="right">{{ number_format((int) $penjualan->potongan, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td colspan="7" align="right">Potongan Istimewa</td>
                <td align="right">{{ number_format((int) $penjualan->potongan_istimewa, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td colspan="7" align="right">Penyesuaian</td>
                <td align="right">{{ number_format((int) $penjualan->penyesuaian, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td colspan="7" align="right"><strong>TOTAL BAYAR</strong></td>
                <td align="right"><strong>{{ number_format($grandTotal, 0, ',', '.') }}</strong></td>
            </tr>
        </tbody>
    </table>

    <table width="100%" style="margin-top:28px; text-align:center;">
        <tr>
            <td width="33%">Diterima Oleh,<br><br><br>( .............................. )</td>
            <td width="33%">Salesman,<br><br><br>( {{ $penjualan->salesman->nama_salesman ?? '..............................' }} )</td>
            <td width="33%">Hormat Kami,<br><br><br>( .............................. )</td>
        </tr>
    </table>
</body>
</html>
