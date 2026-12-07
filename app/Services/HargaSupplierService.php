<?php

namespace App\Services;

use App\Models\HargaSupplier;
use App\Models\Produk;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class HargaSupplierService
{
    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginatedList(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = HargaSupplier::query()->with('produk');

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('kode_produk', 'like', "%{$search}%")
                    ->orWhereHas('produk', function ($pq) use ($search) {
                        $pq->where('nama_produk', 'like', "%{$search}%");
                    });
            });
        }

        return $query->orderBy('kode_produk', 'asc')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * @return array<string, int>
     */
    public function getStats(): array
    {
        return [
            'total' => HargaSupplier::count(),
            'avg_harga' => (int) round(HargaSupplier::avg('harga') ?? 0),
            'max_harga' => (int) (HargaSupplier::max('harga') ?? 0),
            'produk' => Produk::where('status_aktif_produk', '1')->count(),
        ];
    }

    /**
     * @return Collection<int, Produk>
     */
    public function getAvailableProduk(): Collection
    {
        return Produk::orderBy('nama_produk')->get();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createHargaSupplier(array $data): HargaSupplier
    {
        return DB::transaction(function () use ($data) {
            return HargaSupplier::create([
                'kode_produk' => $data['kode_produk'],
                'harga' => (int) $data['harga'],
            ]);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateHargaSupplier(HargaSupplier $hargaSupplier, array $data): HargaSupplier
    {
        return DB::transaction(function () use ($hargaSupplier, $data) {
            $hargaSupplier->update([
                'harga' => (int) $data['harga'],
            ]);

            return $hargaSupplier;
        });
    }

    public function deleteHargaSupplier(HargaSupplier $hargaSupplier): void
    {
        DB::transaction(function () use ($hargaSupplier) {
            $hargaSupplier->delete();
        });
    }
}
