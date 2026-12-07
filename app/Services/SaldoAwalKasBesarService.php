<?php

namespace App\Services;

use App\Models\Cabang;
use App\Models\SaldoAwalKasBesar;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class SaldoAwalKasBesarService
{
    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginatedList(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = SaldoAwalKasBesar::query()->with('cabang');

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

    public function generateKode(string $kodeCabang, int $bulan, string $tahun): string
    {
        $prefix = 'KB'.strtoupper($kodeCabang).substr($tahun, -2).str_pad((string) $bulan, 2, '0', STR_PAD_LEFT);

        return substr($prefix, 0, 9);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): SaldoAwalKasBesar
    {
        return DB::transaction(function () use ($data) {
            $kode = ! empty($data['kode_saldo_awal'])
                ? strtoupper($data['kode_saldo_awal'])
                : $this->generateKode($data['kode_cabang'], (int) $data['bulan'], (string) $data['tahun']);

            return SaldoAwalKasBesar::create([
                'kode_saldo_awal' => $kode,
                'tanggal' => $data['tanggal'],
                'bulan' => (int) $data['bulan'],
                'tahun' => (string) $data['tahun'],
                'kode_cabang' => $data['kode_cabang'],
                'jumlah_saldo' => (int) $data['jumlah_saldo'],
            ]);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(SaldoAwalKasBesar $saldo, array $data): SaldoAwalKasBesar
    {
        return DB::transaction(function () use ($saldo, $data) {
            $saldo->update([
                'tanggal' => $data['tanggal'],
                'bulan' => (int) $data['bulan'],
                'tahun' => (string) $data['tahun'],
                'kode_cabang' => $data['kode_cabang'],
                'jumlah_saldo' => (int) $data['jumlah_saldo'],
            ]);

            return $saldo;
        });
    }

    public function delete(SaldoAwalKasBesar $saldo): void
    {
        DB::transaction(function () use ($saldo) {
            $saldo->delete();
        });
    }
}
