<?php

namespace App\Services;

use App\Models\Bank;
use App\Models\Cabang;
use App\Models\Coa;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class LaporanKeuanganService
{
    /**
     * @return Collection<int, Cabang>
     */
    public function getAllCabang(): Collection
    {
        return Cabang::orderBy('urutan')->orderBy('kode_cabang')->get();
    }

    /**
     * @return Collection<int, Bank>
     */
    public function getAllBank(): Collection
    {
        $query = Bank::query();
        $userBranch = auth()->user()->kode_cabang ?? 'PST';
        if ($userBranch !== 'PST' && $userBranch !== '') {
            $query->where('kode_cabang', $userBranch);
        }

        return $query->orderBy('kode_cabang')->orderBy('nama_bank')->get();
    }

    /**
     * @return Collection<int, Coa>
     */
    public function getAllCoa(): Collection
    {
        return Coa::whereNotIn('kode_akun', ['1', '2', '0-0000'])->orderBy('kode_akun')->get();
    }

    /**
     * @return \Illuminate\Support\Collection<int, object>
     */
    public function getKasKecil(string $dari, string $sampai, ?string $kodeCabang = null, ?string $kodeAkun = null, ?string $kodeAkunDari = null, ?string $kodeAkunSampai = null): \Illuminate\Support\Collection
    {
        return DB::table('keuangan_kaskecil as kk')
            ->leftJoin('coa as c', 'kk.kode_akun', '=', 'c.kode_akun')
            ->select('kk.*', 'c.nama_akun')
            ->whereBetween('kk.tanggal', [$dari, $sampai])
            ->when($kodeCabang, fn ($q) => $q->where('kk.kode_cabang', $kodeCabang))
            ->when($kodeAkun, fn ($q) => $q->where('kk.kode_akun', $kodeAkun))
            ->when($kodeAkunDari, fn ($q) => $q->where('kk.kode_akun', '>=', $kodeAkunDari))
            ->when($kodeAkunSampai, fn ($q) => $q->where('kk.kode_akun', '<=', $kodeAkunSampai))
            ->orderBy('kk.tanggal')
            ->orderBy('kk.id')
            ->get();
    }

    /**
     * @return \Illuminate\Support\Collection<int, object>
     */
    public function getLedger(string $dari, string $sampai, ?string $kodeBank = null, ?string $kodeAkun = null, ?string $kodeAkunDari = null, ?string $kodeAkunSampai = null): \Illuminate\Support\Collection
    {
        return DB::table('keuangan_ledger as l')
            ->leftJoin('bank as b', 'l.kode_bank', '=', 'b.kode_bank')
            ->leftJoin('coa as c', 'l.kode_akun', '=', 'c.kode_akun')
            ->select('l.*', 'b.nama_bank', 'c.nama_akun')
            ->whereBetween('l.tanggal', [$dari, $sampai])
            ->when($kodeBank, fn ($q) => $q->where('l.kode_bank', $kodeBank))
            ->when($kodeAkun, fn ($q) => $q->where('l.kode_akun', $kodeAkun))
            ->when($kodeAkunDari, fn ($q) => $q->where('l.kode_akun', '>=', $kodeAkunDari))
            ->when($kodeAkunSampai, fn ($q) => $q->where('l.kode_akun', '<=', $kodeAkunSampai))
            ->orderBy('l.tanggal')
            ->orderBy('l.no_bukti')
            ->get();
    }

    /**
     * @return \Illuminate\Support\Collection<int, object>
     */
    public function getRekapLedger(string $dari, string $sampai, ?string $kodeBank = null): \Illuminate\Support\Collection
    {
        return DB::table('keuangan_ledger as l')
            ->leftJoin('coa as c', 'l.kode_akun', '=', 'c.kode_akun')
            ->select(
                'l.kode_akun',
                'c.nama_akun',
                DB::raw("SUM(CASE WHEN l.debet_kredit = 'D' THEN l.jumlah ELSE 0 END) as total_debet"),
                DB::raw("SUM(CASE WHEN l.debet_kredit = 'K' THEN l.jumlah ELSE 0 END) as total_kredit")
            )
            ->whereBetween('l.tanggal', [$dari, $sampai])
            ->when($kodeBank, fn ($q) => $q->where('l.kode_bank', $kodeBank))
            ->groupBy('l.kode_akun', 'c.nama_akun')
            ->orderBy('l.kode_akun')
            ->get();
    }

    /**
     * @return array<string, mixed>
     */
    public function getSaldoKasBesar(string $dari, string $sampai, ?string $kodeCabang = null): array
    {
        $bulan = (int) date('n', strtotime($dari));
        $tahun = date('Y', strtotime($dari));

        $saldoAwal = (int) DB::table('keuangan_kasbesar_saldoawal')
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->when($kodeCabang, fn ($q) => $q->where('kode_cabang', $kodeCabang))
            ->sum('jumlah_saldo');

        $penerimaan = DB::table('marketing_penjualan_historibayar as hb')
            ->join('salesman as s', 'hb.kode_salesman', '=', 's.kode_salesman')
            ->select(
                'hb.tanggal',
                DB::raw("SUM(CASE WHEN hb.jenis_bayar = 'TN' THEN hb.jumlah ELSE 0 END) as tunai"),
                DB::raw("SUM(CASE WHEN hb.jenis_bayar = 'GR' THEN hb.jumlah ELSE 0 END) as giro"),
                DB::raw("SUM(CASE WHEN hb.jenis_bayar = 'TR' THEN hb.jumlah ELSE 0 END) as transfer"),
                DB::raw('SUM(hb.jumlah) as total')
            )
            ->whereBetween('hb.tanggal', [$dari, $sampai])
            ->when($kodeCabang, fn ($q) => $q->where('s.kode_cabang', $kodeCabang))
            ->groupBy('hb.tanggal')
            ->orderBy('hb.tanggal')
            ->get();

        return compact('saldoAwal', 'penerimaan');
    }

    /**
     * @return \Illuminate\Support\Collection<int, object>
     */
    public function getRekapBg(string $dari, string $sampai, ?string $kodeCabang = null): \Illuminate\Support\Collection
    {
        return DB::table('marketing_penjualan_giro as g')
            ->join('marketing_penjualan_giro_detail as gd', 'g.kode_giro', '=', 'gd.kode_giro')
            ->join('pelanggan as pl', 'g.kode_pelanggan', '=', 'pl.kode_pelanggan')
            ->join('salesman as s', 'g.kode_salesman', '=', 's.kode_salesman')
            ->select(
                'g.tanggal',
                'g.no_giro',
                'g.bank_pengirim',
                'g.jatuh_tempo',
                'g.status',
                'gd.no_faktur',
                'gd.jumlah',
                'pl.nama_pelanggan',
                's.nama_salesman',
                's.kode_cabang'
            )
            ->whereBetween('g.tanggal', [$dari, $sampai])
            ->when($kodeCabang, fn ($q) => $q->where('s.kode_cabang', $kodeCabang))
            ->orderBy('g.tanggal')
            ->orderBy('g.no_giro')
            ->get();
    }
}
