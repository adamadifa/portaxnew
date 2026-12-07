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
</head>
<body>
    <div class="header">
        <h4 class="title">LAPORAN BARANG PERSEDIAAN BAD STOK</h4>
        <h4>CABANG {{ strtoupper($cabang->nama_cabang ?? '-') }}</h4>
        <h4>{{ strtoupper($produk->nama_produk ?? '-') }}</h4>
        <h4>PERIODE {{ LaporanGudangCabangService::dateToIndo($dari) }} s/d {{ LaporanGudangCabangService::dateToIndo($sampai) }}</h4>
    </div>
    <div class="content">
        <div class="freeze-table">
            <table class="datatable3">
                <thead>
                    <tr>
                        <th rowspan="2">TANGGAL</th>
                        <th rowspan="2">JENIS MUTASI</th>
                        <th rowspan="2">KETERANGAN</th>
                        <th colspan="1" class="green">PENERIMAAN</th>
                        <th colspan="2" class="red">PENGELUARAN</th>
                        <th rowspan="2">SALDO AKHIR</th>
                        <th colspan="3" rowspan="2">SALDO AKHIR</th>
                        <th rowspan="3">TANGGAL INPUT</th>
                        <th rowspan="3">TANGGAL UPDATE</th>
                    </tr>
                    <tr>
                        <th class="green">REJECT</th>
                        <th class="red">PEMBELIAN</th>
                        <th class="red">REPACK</th>
                    </tr>
                    <tr>
                        <th colspan="2"></th>
                        <th>SALDO AWAL</th>
                        <th colspan="3"></th>
                        <th style="text-align: right">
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
                        $total_reject = 0;
                        $total_kirim_pusat = 0;
                        $total_repack = 0;
                        $saldo_akhir_real = $saldoAwalJumlah;
                        $isiDus = (int) ($produk->isi_pcs_dus ?? 1);
                        $isiPack = (int) ($produk->isi_pcs_pack ?? 0);
                    @endphp
                    @foreach ($mutasi as $d)
                        @php
                            $jml_penerimaan = $d->reject_pasar + $d->reject_mobil + $d->reject_gudang + $d->penyesuaian_bad_in;
                            $jml_repack = $d->repack + $d->penyesuaian_bad_out;
                            $jml_pengeluaran = $d->kirim_pusat + $jml_repack;

                            $saldo_akhir_real += ($jml_penerimaan - $jml_pengeluaran);
                            $saldo_akhir_jumlah = abs($saldo_akhir_real);
                            $saldo_akhir_desimal = $saldo_akhir_real / $isiDus;
                            [$sdus, $spack, $spcs] = LaporanGudangCabangService::convertToDusPackPcs($isiDus, $isiPack, $saldo_akhir_jumlah);
                            $color_sa = $d->in_out_bad === 'I' ? 'green' : 'red';

                            $total_reject += $jml_penerimaan;
                            $total_kirim_pusat += $d->kirim_pusat;
                            $total_repack += $jml_repack;
                        @endphp
                        <tr>
                            <td>{{ LaporanGudangCabangService::dateToIndo($d->tanggal) }}</td>
                            <td>{{ $d->jenis_mutasi === 'SJ' ? 'PENERIMAAN SJ' : $d->nama_jenis_mutasi }}</td>
                            <td>{{ $d->keterangan }}</td>
                            <td class="right">{{ $fmtDec($jml_penerimaan / $isiDus) }}</td>
                            <td class="right">{{ $fmtDec($d->kirim_pusat / $isiDus) }}</td>
                            <td class="right">{{ $fmtDec($jml_repack / $isiDus) }}</td>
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
                        <th colspan="3">TOTAL</th>
                        <th class="right">{{ $fmtDec($total_reject / $isiDus) }}</th>
                        <th class="right">{{ $fmtDec($total_kirim_pusat / $isiDus) }}</th>
                        <th class="right">{{ $fmtDec($total_repack / $isiDus) }}</th>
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
