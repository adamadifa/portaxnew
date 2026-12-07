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
        .freeze-table { height: auto; max-height: 795px; overflow: auto; }
    </style>
</head>
<body>
    <div class="header">
        <h4 class="title">LAPORAN BARANG PERSEDIAAN GOOD STOK</h4>
        <h4>CABANG {{ strtoupper($cabang->nama_cabang ?? '-') }}</h4>
        <h4>{{ strtoupper($produk->nama_produk ?? '-') }}</h4>
        <h4>PERIODE {{ LaporanGudangCabangService::dateToIndo($dari) }} s/d {{ LaporanGudangCabangService::dateToIndo($sampai) }}</h4>
    </div>
    <div class="content">
        <div class="freeze-table">
            <table class="datatable3" style="width: 180%">
                <thead>
                    <tr>
                        <th rowspan="2">TANGGAL</th>
                        <th rowspan="2">SURAT JALAN / NO FAKTUR</th>
                        <th rowspan="2">JENIS MUTASI</th>
                        <th rowspan="2" style="width:5%">KETERANGAN</th>
                        <th colspan="4" class="green">PENERIMAAN</th>
                        <th colspan="4" class="red">PENGELUARAN</th>
                        <th rowspan="2">SALDO AKHIR</th>
                        <th colspan="3" rowspan="2">SALDO AKHIR</th>
                        <th rowspan="3">TANGGAL INPUT</th>
                        <th rowspan="3">TANGGAL UPDATE</th>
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
                    </tr>
                    <tr>
                        <th colspan="3"></th>
                        <th>SALDO AWAL</th>
                        <th colspan="8"></th>
                        <th class="right">
                            @if ($ceksaldo !== null)
                                {{ $fmtDec($saldoAwal) }}
                            @else
                                <span class="red">Belum Di Set</span>
                            @endif
                        </th>
                        <th>DUS</th>
                        <th>PACK</th>
                        <th>PCS</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $total_pusat = 0;
                        $total_retur = 0;
                        $total_repack = 0;
                        $total_lainlain_in = 0;
                        $total_penjualan = 0;
                        $total_promosi = 0;
                        $total_reject = 0;
                        $total_lainlain_out = 0;
                        $saldo_akhir_jumlah = $saldoAwalJumlah;
                        $saldo_akhir_real = $saldoAwalJumlah;
                        $isiDus = (int) ($produk->isi_pcs_dus ?? 1);
                        $isiPack = (int) ($produk->isi_pcs_pack ?? 0);
                    @endphp
                    @foreach ($mutasi as $d)
                        @php
                            $pusat = $d->pusat / $isiDus;
                            $retur = $d->retur / $isiDus;
                            $jml_lainlain_in = $d->hutang_kirim + $d->pelunasan_ttr + $d->penyesuaian_bad + $d->transit_in + $d->penyesuaian_in;
                            $lainlain_in = $jml_lainlain_in / $isiDus;
                            $repack = $d->repack / $isiDus;
                            $jml_penerimaan = $d->pusat + $d->retur + $jml_lainlain_in + $d->repack;

                            $penjualan = $d->penjualan / $isiDus;
                            $promosi = $d->promosi / $isiDus;
                            $jml_reject = $d->reject_pasar + $d->reject_mobil + $d->reject_gudang;
                            $reject = $jml_reject / $isiDus;
                            $jml_lainlain_out = $d->ttr + $d->ganti_barang + $d->pelunasan_hutangkirim + $d->transit_out + $d->penyesuaian_out;
                            $lainlain_out = $jml_lainlain_out / $isiDus;
                            $jml_pengeluaran = $d->penjualan + $d->promosi + $jml_reject + $jml_lainlain_out;

                            $saldo_akhir_real += ($jml_penerimaan - $jml_pengeluaran);
                            $saldo_akhir_jumlah = abs($saldo_akhir_real);
                            $saldo_akhir_desimal = $saldo_akhir_real / $isiDus;
                            [$sdus, $spack, $spcs] = LaporanGudangCabangService::convertToDusPackPcs($isiDus, $isiPack, $saldo_akhir_jumlah);
                            $color_sa = $d->in_out_good === 'I' ? 'green' : 'red';

                            $total_pusat += $d->pusat;
                            $total_retur += $d->retur;
                            $total_repack += $d->repack;
                            $total_lainlain_in += $jml_lainlain_in;
                            $total_penjualan += $d->penjualan;
                            $total_promosi += $d->promosi;
                            $total_reject += $jml_reject;
                            $total_lainlain_out += $jml_lainlain_out;
                        @endphp
                        <tr>
                            <td>{{ LaporanGudangCabangService::dateToIndo($d->tanggal) }}</td>
                            <td>{{ $d->no_surat_jalan ?: $d->no_mutasi }}</td>
                            <td>{{ $d->jenis_mutasi === 'SJ' ? 'PENERIMAAN SJ' : $d->nama_jenis_mutasi }}</td>
                            <td>{{ $d->keterangan }}</td>
                            <td class="right">{{ $fmtDec($pusat) }}</td>
                            <td class="right">{{ $fmtDec($retur) }}</td>
                            <td class="right">{{ $fmtDec($repack) }}</td>
                            <td class="right">{{ $fmtDec($lainlain_in) }}</td>
                            <td class="right">{{ $fmtDec($penjualan) }}</td>
                            <td class="right">{{ $fmtDec($promosi) }}</td>
                            <td class="right">{{ $fmtDec($reject) }}</td>
                            <td class="right">{{ $fmtDec($lainlain_out) }}</td>
                            <td class="right {{ $color_sa }}">{{ $saldo_akhir_real !== 0 ? $fmtDec($saldo_akhir_desimal) : '' }}</td>
                            <td class="right">{{ $fmtInt($sdus) }}</td>
                            <td class="right">{{ $fmtInt($spack) }}</td>
                            <td class="right">{{ $fmtInt($spcs) }}</td>
                            <td>{{ $d->created_at ? date('d-m-Y H:i:s', strtotime($d->created_at)) : '' }}</td>
                            <td>{{ $d->updated_at ? date('d-m-Y H:i:s', strtotime($d->updated_at)) : '' }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    @php
                        [$tDus, $tPack, $tPcs] = LaporanGudangCabangService::convertToDusPackPcs($isiDus, $isiPack, abs($saldo_akhir_real));
                    @endphp
                    <tr>
                        <th colspan="4">TOTAL</th>
                        <th class="right">{{ $fmtDec($total_pusat / $isiDus) }}</th>
                        <th class="right">{{ $fmtDec($total_retur / $isiDus) }}</th>
                        <th class="right">{{ $fmtDec($total_repack / $isiDus) }}</th>
                        <th class="right">{{ $fmtDec($total_lainlain_in / $isiDus) }}</th>
                        <th class="right">{{ $fmtDec($total_penjualan / $isiDus) }}</th>
                        <th class="right">{{ $fmtDec($total_promosi / $isiDus) }}</th>
                        <th class="right">{{ $fmtDec($total_reject / $isiDus) }}</th>
                        <th class="right">{{ $fmtDec($total_lainlain_out / $isiDus) }}</th>
                        <th class="right">{{ $fmtDec($saldo_akhir_real / $isiDus) }}</th>
                        <th class="right">{{ $fmtInt($tDus) }}</th>
                        <th class="right">{{ $fmtInt($tPack) }}</th>
                        <th class="right">{{ $fmtInt($tPcs) }}</th>
                        <th colspan="2"></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</body>
</html>
