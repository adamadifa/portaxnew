<?php

namespace App\Services;

use App\Models\Cabang;
use App\Models\Coa;
use App\Models\KasKecil;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class KasKecilService
{
    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginatedList(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = KasKecil::query()->with(['cabang', 'coa']);

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('no_bukti', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%")
                    ->orWhere('kode_akun', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['kode_cabang'])) {
            $query->where('kode_cabang', $filters['kode_cabang']);
        }

        if (! empty($filters['debet_kredit'])) {
            $query->where('debet_kredit', $filters['debet_kredit']);
        }

        if (! empty($filters['dari']) && ! empty($filters['sampai'])) {
            $query->whereBetween('tanggal', [$filters['dari'], $filters['sampai']]);
        }

        return $query->orderBy('tanggal', 'desc')
            ->orderBy('id', 'desc')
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
        return Coa::orderBy('kode_akun')->get();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): KasKecil
    {
        return DB::transaction(function () use ($data) {
            return KasKecil::create([
                'no_bukti' => strtoupper($data['no_bukti']),
                'tanggal' => $data['tanggal'],
                'keterangan' => $data['keterangan'] ?? null,
                'jumlah' => (int) $data['jumlah'],
                'debet_kredit' => $data['debet_kredit'],
                'kode_akun' => $data['kode_akun'],
                'kode_cabang' => $data['kode_cabang'],
                'kode_peruntukan' => $data['kode_peruntukan'] ?? null,
            ]);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(KasKecil $kaskecil, array $data): KasKecil
    {
        return DB::transaction(function () use ($kaskecil, $data) {
            $kaskecil->update([
                'no_bukti' => strtoupper($data['no_bukti']),
                'tanggal' => $data['tanggal'],
                'keterangan' => $data['keterangan'] ?? null,
                'jumlah' => (int) $data['jumlah'],
                'debet_kredit' => $data['debet_kredit'],
                'kode_akun' => $data['kode_akun'],
                'kode_cabang' => $data['kode_cabang'],
                'kode_peruntukan' => $data['kode_peruntukan'] ?? null,
            ]);

            return $kaskecil;
        });
    }

    public function delete(KasKecil $kaskecil): void
    {
        DB::transaction(function () use ($kaskecil) {
            $kaskecil->delete();
        });
    }
}
