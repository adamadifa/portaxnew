<?php

namespace App\Services;

use App\Models\SupplierMarketing;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class SupplierMarketingService
{
    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginatedList(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = SupplierMarketing::query();

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('kode_supplier', 'like', "%{$search}%")
                    ->orWhere('nama_supplier', 'like', "%{$search}%")
                    ->orWhere('contact_person', 'like', "%{$search}%")
                    ->orWhere('no_hp_supplier', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('kode_supplier', 'desc')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * @return array<string, int>
     */
    public function getStats(): array
    {
        return [
            'total' => SupplierMarketing::count(),
            'with_email' => SupplierMarketing::whereNotNull('email_supplier')->where('email_supplier', '!=', '')->count(),
            'with_rekening' => SupplierMarketing::whereNotNull('no_rekening_supplier')->where('no_rekening_supplier', '!=', '')->count(),
            'with_contact' => SupplierMarketing::whereNotNull('contact_person')->where('contact_person', '!=', '')->count(),
        ];
    }

    public function generateKodeSupplier(): string
    {
        $last = SupplierMarketing::orderBy('kode_supplier', 'desc')->first();
        if (! $last) {
            return 'SM0001';
        }

        $num = (int) preg_replace('/\D/', '', $last->kode_supplier);

        return 'SM'.str_pad((string) ($num + 1), 4, '0', STR_PAD_LEFT);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createSupplier(array $data): SupplierMarketing
    {
        return DB::transaction(function () use ($data) {
            return SupplierMarketing::create([
                'kode_supplier' => $this->generateKodeSupplier(),
                'nama_supplier' => $data['nama_supplier'],
                'contact_person' => $data['contact_person'] ?? null,
                'no_hp_supplier' => $data['no_hp_supplier'] ?? null,
                'alamat_supplier' => $data['alamat_supplier'] ?? null,
                'email_supplier' => $data['email_supplier'] ?? null,
                'no_rekening_supplier' => $data['no_rekening_supplier'] ?? null,
            ]);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateSupplier(SupplierMarketing $supplier, array $data): SupplierMarketing
    {
        return DB::transaction(function () use ($supplier, $data) {
            $supplier->update([
                'nama_supplier' => $data['nama_supplier'],
                'contact_person' => $data['contact_person'] ?? null,
                'no_hp_supplier' => $data['no_hp_supplier'] ?? null,
                'alamat_supplier' => $data['alamat_supplier'] ?? null,
                'email_supplier' => $data['email_supplier'] ?? null,
                'no_rekening_supplier' => $data['no_rekening_supplier'] ?? null,
            ]);

            return $supplier;
        });
    }

    public function deleteSupplier(SupplierMarketing $supplier): void
    {
        DB::transaction(function () use ($supplier) {
            $supplier->delete();
        });
    }
}
