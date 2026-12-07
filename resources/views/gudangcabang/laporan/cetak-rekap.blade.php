@php
    use App\Services\LaporanGudangCabangService;
    $fmtDec = fn ($v) => !empty($v) ? number_format((float) $v, 2, ',', '.') : '';
    $fmtInt = fn ($v) => !empty($v) ? number_format((float) $v, 0, ',', '.') : '';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} {{ date('Y-m-d H:i:s') }}</title>
    <link rel="stylesheet" href="{{ asset('assets/css/report.css') }}">
    <style>
        .datatable3 th { font-size: 11px !important; }
    </style>
</head>
<body>
    <div class="header">
        <h4 class="title">REKAPITULASI PERSEDIAAN GOOD STOK</h4>
        <h4>CABANG {{ strtoupper($cabang->nama_cabang ?? '-') }}</h4>
        <h4>PERIODE {{ LaporanGudangCabangService::dateToIndo($dari) }} s/d {{ LaporanGudangCabangService::dateToIndo($sampai) }}</h4>
    </div>
    <div class="content">
        <div class="freeze-table">
            <table class="datatable3">
                <thead>
                    <tr>
                        <th rowspan="2">KODE</th>
                        <th rowspan="2">PRODUK</th>
                        <th rowspan="2">SALDO AWAL</th>
                        <th colspan="4" class="green">PENERIMAAN</th>
                        <th colspan="4" class="red">PENGELUARAN</th>
                        <th rowspan="2">SALDO AKHIR</th>
                        <th colspan="3">SALDO AKHIR</th>
                    </tr>
                    <tr>
                        <th class="green">PEMBELIAN</th>
                        <th class="green">RETUR</th>
                        <th class="green">REPACK</th>
                        <th class="green">LAIN-LAIN</th>
                        <th class="red">PENJUALAN</th>
                        <th class="red">PROMOSI</th>
                        <th class="red">REJECT</th>
                        <th class="red">LAIN-LAIN</th>
                        <th>DUS</th>
                        <th>PACK</th>
                        <th>PCS</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rows as $d)
                        @php
                            $isiDus = $d->isi_pcs_dus;
                            $isiPack = $d->isi_pcs_pack;
                            $jml_lainlain_in = $d->hutang_kirim + $d->pelunasan_ttr + $d->penyesuaian_bad + $d->transit_in + $d->penyesuaian_in;
                            $jml_penerimaan = $d->pusat + $d->retur + $jml_lainlain_in + $d->repack;
                            $jml_reject = $d->reject_pasar + $d->reject_mobil + $d->reject_gudang;
                            $jml_lainlain_out = $d->pelunasan_hutangkirim + $d->ganti_barang + $d->ttr + $d->transit_out + $d->penyesuaian_out;
                            $jml_pengeluaran = $d->penjualan + $d->promosi + $jml_reject + $jml_lainlain_out;
                            $saldo_akhir_real = $d->sa_good + $jml_penerimaan - $jml_pengeluaran;
                            [$sdus, $spack, $spcs] = LaporanGudangCabangService::convertToDusPackPcs($isiDus, $isiPack, abs($saldo_akhir_real));
                        @endphp
                        <tr>
                            <td>{{ $d->kode_produk }}</td>
                            <td>{{ strtoupper($d->nama_produk) }}</td>
                            <td class="right">{{ $fmtDec($d->sa_good / $isiDus) }}</td>
                            <td class="right">{{ $fmtDec($d->pusat / $isiDus) }}</td>
                            <td class="right">{{ $fmtDec($d->retur / $isiDus) }}</td>
                            <td class="right">{{ $fmtDec($d->repack / $isiDus) }}</td>
                            <td class="right">{{ $fmtDec($jml_lainlain_in / $isiDus) }}</td>
                            <td class="right">{{ $fmtDec($d->penjualan / $isiDus) }}</td>
                            <td class="right">{{ $fmtDec($d->promosi / $isiDus) }}</td>
                            <td class="right">{{ $fmtDec($jml_reject / $isiDus) }}</td>
                            <td class="right">{{ $fmtDec($jml_lainlain_out / $isiDus) }}</td>
                            <td class="right">{{ $fmtDec($saldo_akhir_real / $isiDus) }}</td>
                            <td class="right">{{ $fmtInt($sdus) }}</td>
                            <td class="right">{{ $fmtInt($spack) }}</td>
                            <td class="right">{{ $fmtInt($spcs) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="header" style="margin-top: 24px;">
        <h4 class="title">REKAPITULASI PERSEDIAAN BAD STOK</h4>
        <h4>CABANG {{ strtoupper($cabang->nama_cabang ?? '-') }}</h4>
        <h4>PERIODE {{ LaporanGudangCabangService::dateToIndo($dari) }} s/d {{ LaporanGudangCabangService::dateToIndo($sampai) }}</h4>
    </div>
    <div class="content">
        <div class="freeze-table">
            <table class="datatable3">
                <thead>
                    <tr>
                        <th rowspan="2">KODE</th>
                        <th rowspan="2">PRODUK</th>
                        <th rowspan="2">SALDO AWAL</th>
                        <th colspan="1" class="green">PENERIMAAN</th>
                        <th colspan="2" class="red">PENGELUARAN</th>
                        <th rowspan="2">SALDO AKHIR</th>
                        <th colspan="3">SALDO AKHIR</th>
                    </tr>
                    <tr>
                        <th class="green">REJECT</th>
                        <th class="red">PEMBELIAN</th>
                        <th class="red">REPACK</th>
                        <th>DUS</th>
                        <th>PACK</th>
                        <th>PCS</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rows as $d)
                        @php
                            $isiDus = $d->isi_pcs_dus;
                            $isiPack = $d->isi_pcs_pack;
                            $jml_terima_bad = $d->reject_pasar + $d->reject_mobil + $d->reject_gudang + $d->penyesuaian_bad_in;
                            $jml_repack_bad = $d->repack + $d->penyesuaian_bad_out;
                            $jml_keluar_bad = $d->kirim_pusat + $jml_repack_bad;
                            $saldo_akhir_bad = $d->sa_bad + $jml_terima_bad - $jml_keluar_bad;
                            [$bdus, $bpack, $bpcs] = LaporanGudangCabangService::convertToDusPackPcs($isiDus, $isiPack, abs($saldo_akhir_bad));
                        @endphp
                        <tr>
                            <td>{{ $d->kode_produk }}</td>
                            <td>{{ strtoupper($d->nama_produk) }}</td>
                            <td class="right">{{ $fmtDec($d->sa_bad / $isiDus) }}</td>
                            <td class="right">{{ $fmtDec($jml_terima_bad / $isiDus) }}</td>
                            <td class="right">{{ $fmtDec($d->kirim_pusat / $isiDus) }}</td>
                            <td class="right">{{ $fmtDec($jml_repack_bad / $isiDus) }}</td>
                            <td class="right">{{ $fmtDec($saldo_akhir_bad / $isiDus) }}</td>
                            <td class="right">{{ $fmtInt($bdus) }}</td>
                            <td class="right">{{ $fmtInt($bpack) }}</td>
                            <td class="right">{{ $fmtInt($bpcs) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
