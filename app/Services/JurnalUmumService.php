<?php

namespace App\Services;

use App\Models\Cabang;
use App\Models\Coa;
use App\Models\CoaPortax;
use App\Models\JurnalUmum;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class JurnalUmumService
{
    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginatedList(array $filters = [], int $perPage = 25): LengthAwarePaginator
    {
        $query = JurnalUmum::query()
            ->leftJoin('coa as coa_portal', 'accounting_jurnalumum.kode_akun', '=', 'coa_portal.kode_akun')
            ->leftJoin('coa_portax as coa_portax', function ($join) {
                $join->on('coa_portal.kode_akun_portax', '=', 'coa_portax.kode_akun')
                    ->orOn('accounting_jurnalumum.kode_akun_portax', '=', 'coa_portax.kode_akun')
                    ->orOn('accounting_jurnalumum.kode_akun', '=', 'coa_portax.kode_akun');
            })
            ->leftJoin('cabang', 'accounting_jurnalumum.kode_cabang', '=', 'cabang.kode_cabang')
            ->select(
                'accounting_jurnalumum.*',
                'coa_portal.nama_akun as nama_akun_portal',
                'coa_portax.kode_akun as resolved_kode_akun_portax',
                'coa_portax.nama_akun as nama_akun',
                'cabang.nama_cabang'
            );

        if (! empty($filters['dari']) && ! empty($filters['sampai'])) {
            $query->whereBetween('accounting_jurnalumum.tanggal', [$filters['dari'], $filters['sampai']]);
        }

        if (! empty($filters['kode_cabang'])) {
            $query->where('accounting_jurnalumum.kode_cabang', $filters['kode_cabang']);
        }

        if (! empty($filters['kode_dept'])) {
            $query->where('accounting_jurnalumum.kode_dept', $filters['kode_dept']);
        }

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('accounting_jurnalumum.kode_ju', 'like', "%{$search}%")
                    ->orWhere('accounting_jurnalumum.keterangan', 'like', "%{$search}%")
                    ->orWhere('accounting_jurnalumum.kode_akun_portax', 'like', "%{$search}%")
                    ->orWhere('coa_portax.nama_akun', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('accounting_jurnalumum.tanggal', 'desc')
            ->orderBy('accounting_jurnalumum.kode_ju', 'desc')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array{total_debet: float, total_kredit: float}
     */
    public function getTotals(array $filters = []): array
    {
        $query = JurnalUmum::query();

        if (! empty($filters['dari']) && ! empty($filters['sampai'])) {
            $query->whereBetween('tanggal', [$filters['dari'], $filters['sampai']]);
        }
        if (! empty($filters['kode_cabang'])) {
            $query->where('kode_cabang', $filters['kode_cabang']);
        }
        if (! empty($filters['kode_dept'])) {
            $query->where('kode_dept', $filters['kode_dept']);
        }
        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('kode_ju', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%")
                    ->orWhere('kode_akun_portax', 'like', "%{$search}%");
            });
        }

        $row = $query->selectRaw("
            COALESCE(SUM(CASE WHEN debet_kredit = 'D' THEN jumlah ELSE 0 END), 0) as total_debet,
            COALESCE(SUM(CASE WHEN debet_kredit = 'K' THEN jumlah ELSE 0 END), 0) as total_kredit
        ")->first();

        return [
            'total_debet' => (float) ($row->total_debet ?? 0),
            'total_kredit' => (float) ($row->total_kredit ?? 0),
        ];
    }

    /**
     * @return Collection<int, Cabang>
     */
    public function getCabangs(): Collection
    {
        return Cabang::query()->orderBy('kode_cabang')->get();
    }

    /**
     * @return Collection<int, CoaPortax>
     */
    public function getCoas(): Collection
    {
        return CoaPortax::query()
            ->whereNotIn('kode_akun', ['1', '2'])
            ->orderBy('kode_akun')
            ->get();
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     */
    public function storeItems(array $items, string $kodeDept, ?int $userId): int
    {
        return DB::transaction(function () use ($items, $kodeDept, $userId) {
            $saved = 0;
            foreach ($items as $item) {
                $tanggal = (string) $item['tanggal'];
                $prefix = 'JL' . date('ym', strtotime($tanggal));

                $last = JurnalUmum::query()
                    ->whereRaw('LEFT(kode_ju, 6) = ?', [$prefix])
                    ->orderBy('kode_ju', 'desc')
                    ->lockForUpdate()
                    ->first();

                $nextSeq = 1;
                if ($last && preg_match('/(\d{3})$/', $last->kode_ju, $m)) {
                    $nextSeq = ((int) $m[1]) + 1;
                }
                $kodeJu = $prefix . str_pad((string) $nextSeq, 3, '0', STR_PAD_LEFT);

                JurnalUmum::create([
                    'kode_ju' => $kodeJu,
                    'tanggal' => $tanggal,
                    'kode_akun' => null,
                    'kode_akun_portax' => (string) $item['kode_akun'],
                    'keterangan' => (string) $item['keterangan'],
                    'debet_kredit' => (string) $item['debet_kredit'],
                    'kode_peruntukan' => (string) ($item['kode_peruntukan'] ?? 'PC'),
                    'kode_cabang' => $item['kode_cabang'] ?: null,
                    'kode_dept' => $kodeDept,
                    'jumlah' => (float) $item['jumlah'],
                    'id_user' => $userId,
                ]);
                $saved++;
            }

            return $saved;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateItem(JurnalUmum $jurnalUmum, array $data): JurnalUmum
    {
        $jurnalUmum->update([
            'tanggal' => $data['tanggal'],
            'kode_akun' => null,
            'kode_akun_portax' => $data['kode_akun'],
            'keterangan' => $data['keterangan'],
            'jumlah' => (float) $data['jumlah'],
            'debet_kredit' => $data['debet_kredit'],
            'kode_peruntukan' => $data['kode_peruntukan'] ?? 'PC',
            'kode_cabang' => $data['kode_cabang'] ?: null,
        ]);

        return $jurnalUmum;
    }

    public function deleteItem(JurnalUmum $jurnalUmum): void
    {
        $jurnalUmum->delete();
    }

    public function syncCoaPortax(): int
    {
        return DB::transaction(function () {
            $records = JurnalUmum::query()
                ->whereNull('kode_akun_portax')
                ->whereNotNull('kode_akun')
                ->get();

            $updatedCount = 0;
            foreach ($records as $record) {
                $coa = Coa::query()->where('kode_akun', $record->kode_akun)->first();
                $targetKode = $coa?->kode_akun_portax ?: $coa?->kode_akun;
                if (! empty($targetKode)) {
                    $record->update(['kode_akun_portax' => $targetKode]);
                    $updatedCount++;
                }
            }

            return $updatedCount;
        });
    }
}
