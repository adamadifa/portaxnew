<?php

namespace App\Services;

use App\Models\Cabang;
use App\Models\Coa;
use App\Models\DetailSaldoAwalBukuBesar;
use App\Models\SaldoAwalBukuBesar;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class SaldoAwalBukuBesarService
{
    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginatedList(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = SaldoAwalBukuBesar::query()->with(['cabang', 'details']);

        if (! empty($filters['kode_cabang'])) {
            $query->where('kode_cabang', $filters['kode_cabang']);
        }

        if (! empty($filters['bulan'])) {
            $query->where('bulan', (int) $filters['bulan']);
        }

        if (! empty($filters['tahun'])) {
            $query->where('tahun', $filters['tahun']);
        }

        return $query->orderBy('tahun', 'desc')
            ->orderBy('bulan', 'desc')
            ->orderBy('kode_cabang')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * @return Collection<int, Cabang>
     */
    public function getAllCabang(): Collection
    {
        return Cabang::orderBy('urutan')->orderBy('kode_cabang')->get();
    }

    /**
     * @return Collection<int, Coa>
     */
    public function getAllCoa(): Collection
    {
        return Coa::whereNotIn('kode_akun', ['1', '2', '0-0000'])->orderBy('kode_akun')->get();
    }

    public function getDetail(SaldoAwalBukuBesar $saldo): SaldoAwalBukuBesar
    {
        return $saldo->load(['cabang', 'details.coa']);
    }

    public function generateKode(?string $kodeCabang, int $bulan, string $tahun): string
    {
        $cab = $kodeCabang ? strtoupper($kodeCabang) : 'PST';
        $mm = str_pad((string) $bulan, 2, '0', STR_PAD_LEFT);
        $base = 'BB'.$cab.$tahun.$mm;
        $exists = SaldoAwalBukuBesar::where('kode_saldo_awal', $base)->exists();

        return $exists ? substr($base.'_'.date('His'), 0, 20) : substr($base, 0, 20);
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, array<string, mixed>>  $items
     */
    public function create(array $data, array $items): SaldoAwalBukuBesar
    {
        return DB::transaction(function () use ($data, $items) {
            $kode = ! empty($data['kode_saldo_awal'])
                ? strtoupper($data['kode_saldo_awal'])
                : $this->generateKode($data['kode_cabang'] ?? null, (int) $data['bulan'], (string) $data['tahun']);

            $saldo = SaldoAwalBukuBesar::create([
                'kode_saldo_awal' => $kode,
                'kode_cabang' => $data['kode_cabang'] ?: null,
                'tanggal' => $data['tanggal'],
                'bulan' => (int) $data['bulan'],
                'tahun' => (string) $data['tahun'],
            ]);

            $this->syncDetails($kode, $items);

            return $saldo;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, array<string, mixed>>  $items
     */
    public function update(SaldoAwalBukuBesar $saldo, array $data, array $items): SaldoAwalBukuBesar
    {
        return DB::transaction(function () use ($saldo, $data, $items) {
            $saldo->update([
                'kode_cabang' => $data['kode_cabang'] ?: null,
                'tanggal' => $data['tanggal'],
                'bulan' => (int) $data['bulan'],
                'tahun' => (string) $data['tahun'],
            ]);

            $this->syncDetails($saldo->kode_saldo_awal, $items);

            return $saldo;
        });
    }

    public function delete(SaldoAwalBukuBesar $saldo): void
    {
        DB::transaction(function () use ($saldo) {
            $saldo->delete();
        });
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     */
    protected function syncDetails(string $kodeSaldoAwal, array $items): void
    {
        DetailSaldoAwalBukuBesar::where('kode_saldo_awal', $kodeSaldoAwal)->delete();

        $now = now();
        $rows = [];
        foreach ($items as $item) {
            $kodeAkun = $item['kode_akun'] ?? null;
            $jumlah = (int) ($item['jumlah'] ?? 0);
            if ($kodeAkun && $jumlah !== 0) {
                $rows[] = [
                    'kode_saldo_awal' => $kodeSaldoAwal,
                    'kode_akun' => $kodeAkun,
                    'jumlah' => $jumlah,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        if (! empty($rows)) {
            DetailSaldoAwalBukuBesar::insert($rows);
        }
    }
}
