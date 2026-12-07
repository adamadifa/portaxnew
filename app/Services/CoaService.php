<?php

namespace App\Services;

use App\Models\Coa;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class CoaService
{
    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginatedList(array $filters = [], int $perPage = 25): LengthAwarePaginator
    {
        $query = Coa::query()->whereNotIn('kode_akun', ['1', '2', '0-0000']);

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('kode_akun', 'like', "%{$search}%")
                    ->orWhere('nama_akun', 'like', "%{$search}%")
                    ->orWhere('sub_akun', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['level'])) {
            $query->where('level', (int) $filters['level']);
        }

        return $query->orderBy('kode_akun')->paginate($perPage)->withQueryString();
    }

    /**
     * @return Collection<int, Coa>
     */
    public function getAllCoa(): Collection
    {
        return Coa::whereNotIn('kode_akun', ['1', '2', '0-0000'])->orderBy('kode_akun')->get();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Coa
    {
        return DB::transaction(function () use ($data) {
            return Coa::create([
                'kode_akun' => $data['kode_akun'],
                'nama_akun' => $data['nama_akun'],
                'sub_akun' => $data['sub_akun'] ?: null,
                'level' => $data['level'] ?? 1,
                'jenis_akun' => $data['jenis_akun'] ?: null,
                'kode_kategori' => $data['kode_kategori'] ?: null,
            ]);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Coa $coa, array $data): Coa
    {
        return DB::transaction(function () use ($coa, $data) {
            $coa->update([
                'nama_akun' => $data['nama_akun'],
                'sub_akun' => $data['sub_akun'] ?: null,
                'level' => $data['level'] ?? $coa->level,
                'jenis_akun' => $data['jenis_akun'] ?: null,
                'kode_kategori' => $data['kode_kategori'] ?: null,
            ]);

            return $coa;
        });
    }

    public function delete(Coa $coa): void
    {
        DB::transaction(function () use ($coa) {
            $coa->delete();
        });
    }
}
