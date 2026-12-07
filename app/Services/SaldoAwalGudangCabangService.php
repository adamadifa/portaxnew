<?php

namespace App\Services;

use App\Models\Cabang;
use App\Models\DetailSaldoAwalGudangCabang;
use App\Models\Produk;
use App\Models\SaldoAwalGudangCabang;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class SaldoAwalGudangCabangService
{
    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginatedList(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = SaldoAwalGudangCabang::query()->with(['cabang', 'details.produk']);

        if (! empty($filters['bulan'])) {
            $query->where('bulan', (int) $filters['bulan']);
        }

        if (! empty($filters['tahun'])) {
            $query->where('tahun', $filters['tahun']);
        }

        if (! empty($filters['kondisi'])) {
            $query->where('kondisi', $filters['kondisi']);
        }

        if (! empty($filters['kode_cabang'])) {
            $query->where('kode_cabang', $filters['kode_cabang']);
        }

        return $query->orderBy('tahun', 'desc')
            ->orderBy('bulan', 'desc')
            ->orderBy('kode_cabang', 'asc')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * @return array<string, int>
     */
    public function getStats(): array
    {
        return [
            'total' => SaldoAwalGudangCabang::count(),
            'good' => SaldoAwalGudangCabang::whereIn('kondisi', ['GS', 'G'])->count(),
            'bad' => SaldoAwalGudangCabang::whereIn('kondisi', ['BS', 'B'])->count(),
            'total_qty' => (int) DetailSaldoAwalGudangCabang::sum('jumlah'),
        ];
    }

    /**
     * @return Collection<int, Cabang>
     */
    public function getAllCabang(): Collection
    {
        return Cabang::orderBy('urutan')->orderBy('kode_cabang')->get();
    }

    /**
     * @return Collection<int, Produk>
     */
    public function getActiveProduk(): Collection
    {
        return Produk::where('status_aktif_produk', '1')
            ->orderBy('urutan')
            ->orderBy('kode_produk')
            ->get();
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, array<string, mixed>>  $items
     */
    public function createSaldoAwal(array $data, array $items): SaldoAwalGudangCabang
    {
        return DB::transaction(function () use ($data, $items) {
            $yy = substr((string) $data['tahun'], -2);
            $mm = str_pad((string) $data['bulan'], 2, '0', STR_PAD_LEFT);
            $kodeSaldoAwal = strtoupper($data['kondisi'].$yy.$mm.$data['kode_cabang']);

            $header = SaldoAwalGudangCabang::updateOrCreate(
                ['kode_saldo_awal' => $kodeSaldoAwal],
                [
                    'bulan' => (int) $data['bulan'],
                    'tahun' => (string) $data['tahun'],
                    'kondisi' => $data['kondisi'],
                    'kode_cabang' => $data['kode_cabang'],
                    'tanggal' => sprintf('%04d-%02d-01', (int) $data['tahun'], (int) $data['bulan']),
                ]
            );

            DetailSaldoAwalGudangCabang::where('kode_saldo_awal', $kodeSaldoAwal)->delete();

            $now = now();
            $details = [];
            foreach ($items as $item) {
                $qty = (int) ($item['jumlah'] ?? 0);
                if ($qty > 0) {
                    $details[] = [
                        'kode_saldo_awal' => $kodeSaldoAwal,
                        'kode_produk' => $item['kode_produk'],
                        'jumlah' => $qty,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }

            if (! empty($details)) {
                DetailSaldoAwalGudangCabang::insert($details);
            }

            return $header;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, array<string, mixed>>  $items
     */
    public function updateSaldoAwal(SaldoAwalGudangCabang $saldoAwal, array $data, array $items): SaldoAwalGudangCabang
    {
        return DB::transaction(function () use ($saldoAwal, $data, $items) {
            $saldoAwal->update([
                'bulan' => (int) $data['bulan'],
                'tahun' => (string) $data['tahun'],
                'kondisi' => $data['kondisi'],
                'kode_cabang' => $data['kode_cabang'],
                'tanggal' => sprintf('%04d-%02d-01', (int) $data['tahun'], (int) $data['bulan']),
            ]);

            DetailSaldoAwalGudangCabang::where('kode_saldo_awal', $saldoAwal->kode_saldo_awal)->delete();

            $now = now();
            $details = [];
            foreach ($items as $item) {
                $qty = (int) ($item['jumlah'] ?? 0);
                if ($qty > 0) {
                    $details[] = [
                        'kode_saldo_awal' => $saldoAwal->kode_saldo_awal,
                        'kode_produk' => $item['kode_produk'],
                        'jumlah' => $qty,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }

            if (! empty($details)) {
                DetailSaldoAwalGudangCabang::insert($details);
            }

            return $saldoAwal;
        });
    }

    public function deleteSaldoAwal(SaldoAwalGudangCabang $saldoAwal): void
    {
        DB::transaction(function () use ($saldoAwal) {
            $saldoAwal->delete();
        });
    }
}
