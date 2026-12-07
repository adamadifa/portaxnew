<?php

namespace App\Services;

use App\Models\Cabang;
use App\Models\KategoriSalesman;
use App\Models\Salesman;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SalesmanService
{
    /**
     * Get paginated salesman with optional search and filters.
     *
     * @param  array<string, mixed>  $filters
     */
    public function getPaginatedList(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = Salesman::query()->with(['cabang', 'kategori']);

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('nama_salesman', 'like', "%{$search}%")
                    ->orWhere('kode_salesman', 'like', "%{$search}%")
                    ->orWhere('no_hp_salesman', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['kode_cabang'])) {
            $query->where('kode_cabang', $filters['kode_cabang']);
        }

        if (! empty($filters['kode_kategori_salesman'])) {
            $query->where('kode_kategori_salesman', $filters['kode_kategori_salesman']);
        }

        if (isset($filters['status_aktif_salesman']) && $filters['status_aktif_salesman'] !== '') {
            $query->where('status_aktif_salesman', $filters['status_aktif_salesman']);
        }

        return $query->orderBy('kode_cabang', 'asc')
            ->orderBy('nama_salesman', 'asc')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Get summary statistics for salesman.
     *
     * @return array<string, int>
     */
    public function getStats(): array
    {
        return [
            'total' => Salesman::count(),
            'aktif' => Salesman::where('status_aktif_salesman', '1')->count(),
            'komisi' => Salesman::where('status_komisi_salesman', '1')->count(),
            'kategori' => KategoriSalesman::count(),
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
     * @return Collection<int, KategoriSalesman>
     */
    public function getAllKategori(): Collection
    {
        return KategoriSalesman::orderBy('kode_kategori_salesman')->get();
    }

    /**
     * Create a new salesman in database transaction.
     *
     * @param  array<string, mixed>  $data
     */
    public function createSalesman(array $data, ?UploadedFile $markerFile = null): Salesman
    {
        return DB::transaction(function () use ($data, $markerFile) {
            $kodeSalesman = strtoupper($data['kode_salesman']);
            $markerName = null;

            if ($markerFile) {
                $markerName = $kodeSalesman.'.'.$markerFile->getClientOriginalExtension();
                $markerFile->storeAs('marker', $markerName, 'public');
            }

            return Salesman::create([
                'kode_salesman' => $kodeSalesman,
                'nama_salesman' => $data['nama_salesman'],
                'alamat_salesman' => $data['alamat_salesman'],
                'no_hp_salesman' => $data['no_hp_salesman'],
                'kode_kategori_salesman' => $data['kode_kategori_salesman'],
                'status_komisi_salesman' => $data['status_komisi_salesman'],
                'status_aktif_salesman' => $data['status_aktif_salesman'],
                'kode_cabang' => $data['kode_cabang'],
                'marker' => $markerName,
                'kode_sales' => $data['kode_sales'] ?? null,
                'nik' => $data['nik'] ?? null,
            ]);
        });
    }

    /**
     * Update an existing salesman in database transaction.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateSalesman(Salesman $salesman, array $data, ?UploadedFile $markerFile = null): Salesman
    {
        return DB::transaction(function () use ($salesman, $data, $markerFile) {
            $markerName = $salesman->marker;

            if ($markerFile) {
                if ($salesman->marker) {
                    Storage::disk('public')->delete('marker/'.$salesman->marker);
                }
                $markerName = $salesman->kode_salesman.'.'.$markerFile->getClientOriginalExtension();
                $markerFile->storeAs('marker', $markerName, 'public');
            }

            $salesman->update([
                'nama_salesman' => $data['nama_salesman'],
                'alamat_salesman' => $data['alamat_salesman'],
                'no_hp_salesman' => $data['no_hp_salesman'],
                'kode_kategori_salesman' => $data['kode_kategori_salesman'],
                'status_komisi_salesman' => $data['status_komisi_salesman'],
                'status_aktif_salesman' => $data['status_aktif_salesman'],
                'kode_cabang' => $data['kode_cabang'],
                'marker' => $markerName,
                'kode_sales' => $data['kode_sales'] ?? null,
                'nik' => $data['nik'] ?? null,
            ]);

            return $salesman;
        });
    }

    /**
     * Delete salesman and associated marker file.
     */
    public function deleteSalesman(Salesman $salesman): void
    {
        DB::transaction(function () use ($salesman) {
            $marker = $salesman->marker;
            $salesman->delete();

            if ($marker) {
                Storage::disk('public')->delete('marker/'.$marker);
            }
        });
    }
}
