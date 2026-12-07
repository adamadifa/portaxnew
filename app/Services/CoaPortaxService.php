<?php

namespace App\Services;

use App\Models\CoaPortax;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class CoaPortaxService
{
    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginatedList(array $filters = [], int $perPage = 25): LengthAwarePaginator
    {
        $query = CoaPortax::query();

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('kode_akun', 'like', "%{$search}%")
                    ->orWhere('nama_akun', 'like', "%{$search}%")
                    ->orWhere('sub_akun', 'like', "%{$search}%");
            });
        }

        if (isset($filters['level']) && $filters['level'] !== '' && $filters['level'] !== null) {
            $query->where('level', (int) $filters['level']);
        }

        return $query->orderBy('kode_akun')->paginate($perPage)->withQueryString();
    }

    /**
     * @return Collection<int, CoaPortax>
     */
    public function getAllCoaPortax(): Collection
    {
        return CoaPortax::orderBy('kode_akun')->get();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): CoaPortax
    {
        return DB::transaction(function () use ($data) {
            return CoaPortax::create([
                'kode_akun' => $data['kode_akun'],
                'nama_akun' => $data['nama_akun'],
                'sub_akun' => ! empty($data['sub_akun']) ? $data['sub_akun'] : null,
                'level' => $data['level'] ?? 1,
                'jenis_akun' => ! empty($data['jenis_akun']) ? $data['jenis_akun'] : null,
                'kode_kategori' => ! empty($data['kode_kategori']) ? $data['kode_kategori'] : 'C00',
            ]);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(CoaPortax $coaPortax, array $data): CoaPortax
    {
        return DB::transaction(function () use ($coaPortax, $data) {
            $coaPortax->update([
                'nama_akun' => $data['nama_akun'],
                'sub_akun' => ! empty($data['sub_akun']) ? $data['sub_akun'] : null,
                'level' => $data['level'] ?? $coaPortax->level,
                'jenis_akun' => ! empty($data['jenis_akun']) ? $data['jenis_akun'] : null,
                'kode_kategori' => ! empty($data['kode_kategori']) ? $data['kode_kategori'] : $coaPortax->kode_kategori,
            ]);

            return $coaPortax;
        });
    }

    public function delete(CoaPortax $coaPortax): void
    {
        DB::transaction(function () use ($coaPortax) {
            $coaPortax->delete();
        });
    }
}
