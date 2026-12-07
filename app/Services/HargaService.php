<?php

namespace App\Services;

use App\Models\Cabang;
use App\Models\Harga;
use App\Models\KategoriSalesman;
use App\Models\Produk;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class HargaService
{
    /**
     * Get paginated harga with optional search and filters.
     *
     * @param  array<string, mixed>  $filters
     */
    public function getPaginatedList(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = Harga::query()->with(['produk', 'cabang', 'kategoriSalesman']);

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('kode_harga', 'like', "%{$search}%")
                    ->orWhere('kode_produk', 'like', "%{$search}%")
                    ->orWhereHas('produk', function ($pq) use ($search) {
                        $pq->where('nama_produk', 'like', "%{$search}%");
                    });
            });
        }

        if (! empty($filters['kode_cabang'])) {
            $query->where('kode_cabang', $filters['kode_cabang']);
        }

        if (! empty($filters['kode_kategori_salesman'])) {
            $query->where('kode_kategori_salesman', $filters['kode_kategori_salesman']);
        }

        if (isset($filters['status_aktif_harga']) && $filters['status_aktif_harga'] !== '') {
            $query->where('status_aktif_harga', $filters['status_aktif_harga']);
        }

        return $query->orderBy('kode_cabang', 'asc')
            ->orderBy('kode_produk', 'asc')
            ->orderBy('kode_kategori_salesman', 'asc')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Get summary statistics for harga.
     *
     * @return array<string, int>
     */
    public function getStats(): array
    {
        return [
            'total' => Harga::count(),
            'aktif' => Harga::where('status_aktif_harga', '1')->count(),
            'promo' => Harga::where('status_promo', '1')->count(),
            'produk' => Produk::where('status_aktif_produk', '1')->count(),
        ];
    }

    /**
     * @return Collection<int, Produk>
     */
    public function getActiveProduk(): Collection
    {
        return Produk::where('status_aktif_produk', '1')
            ->orderBy('kode_produk')
            ->get();
    }

    /**
     * @return Collection<int, Cabang>
     */
    public function getAllCabang(): Collection
    {
        return Cabang::orderBy('urutan')->orderBy('kode_cabang')->get();
    }

    /**
     * @return Collection<int, KategoriSalesman>
     */
    public function getAllKategoriSalesman(): Collection
    {
        return KategoriSalesman::orderBy('kode_kategori_salesman')->get();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createHarga(array $data): Harga
    {
        return DB::transaction(function () use ($data) {
            return Harga::create([
                'kode_harga' => strtoupper($data['kode_harga']),
                'kode_produk' => $data['kode_produk'],
                'harga_dus' => (int) $data['harga_dus'],
                'harga_pack' => (int) $data['harga_pack'],
                'harga_pcs' => (int) $data['harga_pcs'],
                'harga_retur_dus' => (int) $data['harga_retur_dus'],
                'harga_retur_pack' => (int) $data['harga_retur_pack'],
                'harga_retur_pcs' => (int) $data['harga_retur_pcs'],
                'status_aktif_harga' => $data['status_aktif_harga'],
                'status_ppn' => $data['status_ppn'] ?: null,
                'status_promo' => $data['status_promo'],
                'kode_kategori_salesman' => $data['kode_kategori_salesman'],
                'kode_cabang' => $data['kode_cabang'],
            ]);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateHarga(Harga $harga, array $data): Harga
    {
        return DB::transaction(function () use ($harga, $data) {
            $harga->update([
                'kode_produk' => $data['kode_produk'],
                'harga_dus' => (int) $data['harga_dus'],
                'harga_pack' => (int) $data['harga_pack'],
                'harga_pcs' => (int) $data['harga_pcs'],
                'harga_retur_dus' => (int) $data['harga_retur_dus'],
                'harga_retur_pack' => (int) $data['harga_retur_pack'],
                'harga_retur_pcs' => (int) $data['harga_retur_pcs'],
                'status_aktif_harga' => $data['status_aktif_harga'],
                'status_ppn' => $data['status_ppn'] ?: null,
                'status_promo' => $data['status_promo'],
                'kode_kategori_salesman' => $data['kode_kategori_salesman'],
                'kode_cabang' => $data['kode_cabang'],
            ]);

            return $harga;
        });
    }

    public function deleteHarga(Harga $harga): void
    {
        DB::transaction(function () use ($harga) {
            $harga->delete();
        });
    }
}
