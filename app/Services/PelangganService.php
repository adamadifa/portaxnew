<?php

namespace App\Services;

use App\Models\Cabang;
use App\Models\Pelanggan;
use App\Models\Salesman;
use App\Models\Wilayah;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class PelangganService
{
    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginatedList(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Pelanggan::query()->with(['cabang', 'salesman', 'wilayah']);

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('kode_pelanggan', 'like', "%{$search}%")
                    ->orWhere('nama_pelanggan', 'like', "%{$search}%")
                    ->orWhere('no_hp_pelanggan', 'like', "%{$search}%")
                    ->orWhere('alamat_toko', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['kode_cabang'])) {
            $query->where('kode_cabang', $filters['kode_cabang']);
        }

        if (! empty($filters['kode_salesman'])) {
            $query->where('kode_salesman', $filters['kode_salesman']);
        }

        if (isset($filters['status_aktif_pelanggan']) && $filters['status_aktif_pelanggan'] !== '') {
            $query->where('status_aktif_pelanggan', $filters['status_aktif_pelanggan']);
        }

        return $query->orderBy('tanggal_register', 'desc')
            ->orderBy('kode_pelanggan', 'desc')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * @return array<string, int>
     */
    public function getStats(): array
    {
        $total = Pelanggan::count();
        $aktif = Pelanggan::where('status_aktif_pelanggan', '1')->count();

        return [
            'total' => $total,
            'aktif' => $aktif,
            'nonaktif' => max(0, $total - $aktif),
            'wilayah' => Wilayah::count(),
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
     * @return Collection<int, Salesman>
     */
    public function getAllSalesman(): Collection
    {
        $query = Salesman::where('status_aktif_salesman', '1');
        $userBranch = auth()->user()->kode_cabang ?? 'PST';
        if ($userBranch !== 'PST' && $userBranch !== '') {
            $query->where('kode_cabang', $userBranch);
        }

        return $query->orderBy('kode_cabang')
            ->orderBy('nama_salesman')
            ->get();
    }

    /**
     * @return Collection<int, Wilayah>
     */
    public function getAllWilayah(): Collection
    {
        return Wilayah::orderBy('nama_wilayah')->limit(200)->get();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createPelanggan(array $data): Pelanggan
    {
        return DB::transaction(function () use ($data) {
            return Pelanggan::create([
                'kode_pelanggan' => strtoupper($data['kode_pelanggan']),
                'tanggal_register' => $data['tanggal_register'] ?? now()->toDateString(),
                'nama_pelanggan' => $data['nama_pelanggan'],
                'nik' => $data['nik'] ?? null,
                'no_hp_pelanggan' => $data['no_hp_pelanggan'],
                'alamat_pelanggan' => $data['alamat_pelanggan'] ?? null,
                'alamat_toko' => $data['alamat_toko'] ?? null,
                'kode_cabang' => $data['kode_cabang'],
                'kode_salesman' => $data['kode_salesman'],
                'kode_wilayah' => $data['kode_wilayah'] ?: null,
                'limit_pelanggan' => isset($data['limit_pelanggan']) && $data['limit_pelanggan'] !== '' ? (int) $data['limit_pelanggan'] : null,
                'ljt' => isset($data['ljt']) && $data['ljt'] !== '' ? (int) $data['ljt'] : null,
                'status_aktif_pelanggan' => $data['status_aktif_pelanggan'],
            ]);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updatePelanggan(Pelanggan $pelanggan, array $data): Pelanggan
    {
        return DB::transaction(function () use ($pelanggan, $data) {
            $pelanggan->update([
                'tanggal_register' => $data['tanggal_register'] ?? $pelanggan->tanggal_register,
                'nama_pelanggan' => $data['nama_pelanggan'],
                'nik' => $data['nik'] ?? null,
                'no_hp_pelanggan' => $data['no_hp_pelanggan'],
                'alamat_pelanggan' => $data['alamat_pelanggan'] ?? null,
                'alamat_toko' => $data['alamat_toko'] ?? null,
                'kode_cabang' => $data['kode_cabang'],
                'kode_salesman' => $data['kode_salesman'],
                'kode_wilayah' => $data['kode_wilayah'] ?: null,
                'limit_pelanggan' => isset($data['limit_pelanggan']) && $data['limit_pelanggan'] !== '' ? (int) $data['limit_pelanggan'] : null,
                'ljt' => isset($data['ljt']) && $data['ljt'] !== '' ? (int) $data['ljt'] : null,
                'status_aktif_pelanggan' => $data['status_aktif_pelanggan'],
            ]);

            return $pelanggan;
        });
    }

    public function deletePelanggan(Pelanggan $pelanggan): void
    {
        DB::transaction(function () use ($pelanggan) {
            $pelanggan->delete();
        });
    }
}
