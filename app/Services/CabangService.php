<?php

namespace App\Services;

use App\Models\Cabang;
use App\Models\Regional;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class CabangService
{
    /**
     * Get paginated cabang with optional search and filters.
     *
     * @param  array<string, mixed>  $filters
     */
    public function getPaginatedList(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = Cabang::query()->with('regional');

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('nama_cabang', 'like', "%{$search}%")
                    ->orWhere('kode_cabang', 'like', "%{$search}%")
                    ->orWhere('nama_pt', 'like', "%{$search}%")
                    ->orWhere('domain', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['regional'])) {
            $query->where('kode_regional', $filters['regional']);
        }

        return $query->orderBy('urutan', 'asc')
            ->orderBy('kode_cabang', 'asc')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Get summary statistics for cabang.
     *
     * @return array<string, int|float>
     */
    public function getStats(): array
    {
        return [
            'total' => Cabang::count(),
            'aktif' => Cabang::where('status_aktif_cabang', '1')->count(),
            'total_regional' => Regional::count(),
            'avg_radius' => (int) round(Cabang::avg('radius_cabang') ?? 0),
        ];
    }

    /**
     * Get all regional options for dropdowns.
     *
     * @return Collection<int, Regional>
     */
    public function getAllRegional(): Collection
    {
        return Regional::orderBy('kode_regional')->get();
    }

    /**
     * Create a new cabang in database transaction.
     *
     * @param  array<string, mixed>  $data
     */
    public function createCabang(array $data): Cabang
    {
        return DB::transaction(function () use ($data) {
            return Cabang::create([
                'kode_cabang' => strtoupper($data['kode_cabang']),
                'nama_cabang' => $data['nama_cabang'],
                'alamat_cabang' => $data['alamat_cabang'],
                'telepon_cabang' => $data['telepon_cabang'],
                'lokasi_cabang' => $data['lokasi_cabang'],
                'radius_cabang' => $data['radius_cabang'],
                'kode_regional' => $data['kode_regional'],
                'kode_pt' => strtoupper($data['kode_pt']),
                'nama_pt' => $data['nama_pt'],
                'domain' => $data['domain'] ?? null,
                'urutan' => $data['urutan'],
                'color_marker' => $data['color_marker'] ?? '#3b82f6',
                'status_aktif_cabang' => '1',
            ]);
        });
    }

    /**
     * Update an existing cabang in database transaction.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateCabang(Cabang $cabang, array $data): Cabang
    {
        return DB::transaction(function () use ($cabang, $data) {
            $cabang->update([
                'nama_cabang' => $data['nama_cabang'],
                'alamat_cabang' => $data['alamat_cabang'],
                'telepon_cabang' => $data['telepon_cabang'],
                'lokasi_cabang' => $data['lokasi_cabang'],
                'radius_cabang' => $data['radius_cabang'],
                'kode_regional' => $data['kode_regional'],
                'kode_pt' => strtoupper($data['kode_pt']),
                'nama_pt' => $data['nama_pt'],
                'domain' => $data['domain'] ?? null,
                'urutan' => $data['urutan'],
                'color_marker' => $data['color_marker'] ?? '#3b82f6',
            ]);

            return $cabang;
        });
    }

    /**
     * Delete a cabang in database transaction.
     */
    public function deleteCabang(Cabang $cabang): bool
    {
        return DB::transaction(function () use ($cabang) {
            return (bool) $cabang->delete();
        });
    }
}
