<?php

namespace App\Services;

use App\Models\Bank;
use App\Models\Coa;
use App\Models\Ledger;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class MutasiBankService
{
    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginatedList(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Ledger::query()->with(['bank', 'coa']);

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('no_bukti', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%")
                    ->orWhere('kode_akun', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['kode_bank'])) {
            $query->where('kode_bank', $filters['kode_bank']);
        }

        if (! empty($filters['debet_kredit'])) {
            $query->where('debet_kredit', $filters['debet_kredit']);
        }

        if (! empty($filters['dari']) && ! empty($filters['sampai'])) {
            $query->whereBetween('tanggal', [$filters['dari'], $filters['sampai']]);
        }

        return $query->orderBy('tanggal', 'desc')
            ->orderBy('no_bukti', 'desc')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * @return Collection<int, Bank>
     */
    public function getAllBank(): Collection
    {
        $query = Bank::query();
        $userBranch = auth()->user()->kode_cabang ?? 'PST';
        if ($userBranch !== 'PST' && $userBranch !== '') {
            $query->where('kode_cabang', $userBranch);
        }

        return $query->orderBy('kode_cabang')->orderBy('nama_bank')->get();
    }

    /**
     * @return Collection<int, Coa>
     */
    public function getAllCoa(): Collection
    {
        return Coa::whereNotIn('kode_akun', ['1', '2', '0-0000'])->orderBy('kode_akun')->get();
    }

    public function generateNoBukti(string $kodeBank, string $tanggal): string
    {
        $bank = Bank::where('kode_bank', $kodeBank)->first();
        $kodeCabang = $bank ? strtoupper($bank->kode_cabang) : 'PST';
        $yy = substr(date('Y', strtotime($tanggal)), -2);
        $prefix = 'LR'.$kodeCabang.$yy;

        $last = Ledger::where('no_bukti', 'like', $prefix.'%')
            ->orderBy('no_bukti', 'desc')
            ->first();

        $next = 1;
        if ($last) {
            $suffix = substr($last->no_bukti, strlen($prefix));
            $next = ((int) preg_replace('/\D/', '', $suffix)) + 1;
        }

        return substr($prefix.str_pad((string) $next, 5, '0', STR_PAD_LEFT), 0, 12);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Ledger
    {
        return DB::transaction(function () use ($data) {
            $noBukti = ! empty($data['no_bukti'])
                ? strtoupper($data['no_bukti'])
                : $this->generateNoBukti($data['kode_bank'], $data['tanggal']);

            return Ledger::create([
                'no_bukti' => $noBukti,
                'tanggal' => $data['tanggal'],
                'kode_bank' => $data['kode_bank'],
                'kode_akun' => $data['kode_akun'],
                'keterangan' => $data['keterangan'],
                'jumlah' => (int) $data['jumlah'],
                'debet_kredit' => $data['debet_kredit'],
            ]);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Ledger $ledger, array $data): Ledger
    {
        return DB::transaction(function () use ($ledger, $data) {
            $ledger->update([
                'tanggal' => $data['tanggal'],
                'kode_bank' => $data['kode_bank'],
                'kode_akun' => $data['kode_akun'],
                'keterangan' => $data['keterangan'],
                'jumlah' => (int) $data['jumlah'],
                'debet_kredit' => $data['debet_kredit'],
            ]);

            return $ledger;
        });
    }

    public function delete(Ledger $ledger): void
    {
        DB::transaction(function () use ($ledger) {
            $ledger->delete();
        });
    }
}
