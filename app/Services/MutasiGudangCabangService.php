<?php

namespace App\Services;

use App\Models\Cabang;
use App\Models\DetailMutasiGudangCabang;
use App\Models\JenisMutasiGudangCabang;
use App\Models\MutasiGudangCabang;
use App\Models\Produk;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MutasiGudangCabangService
{
    /**
     * @param  array<int, string>  $jenisCodes
     * @param  array<string, mixed>  $filters
     */
    public function getPaginatedList(array $jenisCodes, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = MutasiGudangCabang::query()
            ->with(['cabang', 'jenisMutasi', 'details.produk'])
            ->whereIn('jenis_mutasi', $jenisCodes);

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('no_mutasi', 'like', "%{$search}%")
                    ->orWhere('no_surat_jalan', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['kode_cabang'])) {
            $query->where('kode_cabang', $filters['kode_cabang']);
        }

        if (! empty($filters['jenis_mutasi'])) {
            $query->where('jenis_mutasi', $filters['jenis_mutasi']);
        }

        if (! empty($filters['dari']) && ! empty($filters['sampai'])) {
            $query->whereBetween('tanggal', [$filters['dari'], $filters['sampai']]);
        }

        return $query->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * @param  array<int, string>  $jenisCodes
     * @return array<string, int>
     */
    public function getStats(array $jenisCodes): array
    {
        $total = MutasiGudangCabang::whereIn('jenis_mutasi', $jenisCodes)->count();
        $bulanIni = MutasiGudangCabang::whereIn('jenis_mutasi', $jenisCodes)
            ->whereYear('tanggal', now()->year)
            ->whereMonth('tanggal', now()->month)
            ->count();
        $totalQty = (int) DetailMutasiGudangCabang::whereHas('produk')
            ->whereIn('no_mutasi', MutasiGudangCabang::whereIn('jenis_mutasi', $jenisCodes)->select('no_mutasi'))
            ->sum('jumlah');
        $cabangAktif = MutasiGudangCabang::whereIn('jenis_mutasi', $jenisCodes)
            ->distinct('kode_cabang')
            ->count('kode_cabang');

        return [
            'total' => $total,
            'bulan_ini' => $bulanIni,
            'total_qty' => $totalQty,
            'cabang' => $cabangAktif,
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
     * @return Collection<int, Produk>
     */
    public function getActiveProduk(): Collection
    {
        return Produk::where('status_aktif_produk', '1')
            ->orderBy('urutan')
            ->orderBy('kode_produk')
            ->get();
    }

    /**
     * @param  array<int, string>  $codes
     * @return Collection<int, JenisMutasiGudangCabang>
     */
    public function getJenisMutasiByCodes(array $codes): Collection
    {
        return JenisMutasiGudangCabang::whereIn('kode_jenis_mutasi', $codes)
            ->orderBy('order')
            ->get();
    }

    public function generateNoMutasi(string $prefix, string $jenisMutasi, string $tanggal): string
    {
        $tahun = date('Y', strtotime($tanggal));
        $yy = substr($tahun, -2);
        $fullPrefix = $prefix.$yy;

        $last = MutasiGudangCabang::where('jenis_mutasi', $jenisMutasi)
            ->where('no_mutasi', 'like', $fullPrefix.'%')
            ->orderBy('no_mutasi', 'desc')
            ->first();

        $nextNum = 1;
        if ($last) {
            $suffix = substr($last->no_mutasi, strlen($fullPrefix));
            $nextNum = ((int) preg_replace('/\D/', '', $suffix)) + 1;
        }

        return $fullPrefix.str_pad((string) $nextNum, 5, '0', STR_PAD_LEFT);
    }

    public function generateNoSuratJalan(string $kodeCabang, string $tanggal): string
    {
        $cabang = Cabang::where('kode_cabang', $kodeCabang)->first();
        $kodePt = $cabang ? $cabang->kode_pt : 'GCP';
        $yy = substr(date('Y', strtotime($tanggal)), -2);
        $prefix = 'SJ'.$kodePt.$yy;

        $last = MutasiGudangCabang::where('no_surat_jalan', 'like', $prefix.'%')
            ->orderBy('no_surat_jalan', 'desc')
            ->first();

        $nextNum = 1;
        if ($last && $last->no_surat_jalan) {
            $suffix = substr($last->no_surat_jalan, strlen($prefix));
            $nextNum = ((int) preg_replace('/\D/', '', $suffix)) + 1;
        }

        return $prefix.str_pad((string) $nextNum, 4, '0', STR_PAD_LEFT);
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, array<string, mixed>>  $items
     */
    public function createMutasi(array $data, array $items): MutasiGudangCabang
    {
        return DB::transaction(function () use ($data, $items) {
            $jenis = $data['jenis_mutasi'];
            $prefixMap = [
                'SJ' => 'SJC',
                'RG' => 'RJG',
                'RM' => 'RJM',
                'RP' => 'RJP',
                'RK' => 'RPC',
                'GB' => 'GBC',
            ];
            $prefix = $prefixMap[$jenis] ?? 'MGC';
            $noMutasi = $this->generateNoMutasi($prefix, $jenis, $data['tanggal']);

            $noSuratJalan = $data['no_surat_jalan'] ?? null;
            if ($jenis === 'SJ' && empty($noSuratJalan)) {
                $noSuratJalan = $this->generateNoSuratJalan($data['kode_cabang'], $data['tanggal']);
            }

            $mutasi = MutasiGudangCabang::create([
                'no_mutasi' => $noMutasi,
                'tanggal' => $data['tanggal'],
                'tanggal_kirim' => $data['tanggal_kirim'] ?? null,
                'no_surat_jalan' => $noSuratJalan,
                'kode_cabang' => $data['kode_cabang'],
                'kondisi' => $data['kondisi'],
                'in_out_good' => $data['in_out_good'] ?? null,
                'in_out_bad' => $data['in_out_bad'] ?? null,
                'jenis_mutasi' => $jenis,
                'keterangan' => $data['keterangan'] ?? null,
                'id_user' => Auth::id() ?? 1,
            ]);

            $this->syncDetails($noMutasi, $items);

            return $mutasi;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, array<string, mixed>>  $items
     */
    public function updateMutasi(MutasiGudangCabang $mutasi, array $data, array $items): MutasiGudangCabang
    {
        return DB::transaction(function () use ($mutasi, $data, $items) {
            $mutasi->update([
                'tanggal' => $data['tanggal'],
                'tanggal_kirim' => $data['tanggal_kirim'] ?? $mutasi->tanggal_kirim,
                'no_surat_jalan' => $data['no_surat_jalan'] ?? $mutasi->no_surat_jalan,
                'kode_cabang' => $data['kode_cabang'],
                'jenis_mutasi' => $data['jenis_mutasi'] ?? $mutasi->jenis_mutasi,
                'keterangan' => $data['keterangan'] ?? null,
                'id_user' => Auth::id() ?? $mutasi->id_user,
            ]);

            $this->syncDetails($mutasi->no_mutasi, $items);

            return $mutasi;
        });
    }

    public function deleteMutasi(MutasiGudangCabang $mutasi): void
    {
        DB::transaction(function () use ($mutasi) {
            $mutasi->delete();
        });
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     */
    protected function syncDetails(string $noMutasi, array $items): void
    {
        DetailMutasiGudangCabang::where('no_mutasi', $noMutasi)->delete();

        $produkMap = Produk::whereIn('kode_produk', collect($items)->pluck('kode_produk')->filter()->unique())
            ->get()
            ->keyBy('kode_produk');

        $now = now();
        $details = [];
        foreach ($items as $item) {
            $kodeProduk = $item['kode_produk'] ?? null;
            if (! $kodeProduk || ! isset($produkMap[$kodeProduk])) {
                continue;
            }
            $p = $produkMap[$kodeProduk];
            $dus = (int) ($item['dus'] ?? 0);
            $pack = (int) ($item['pack'] ?? 0);
            $pcs = (int) ($item['pcs'] ?? 0);
            $jumlah = ($dus * (int) $p->isi_pcs_dus) + ($pack * (int) $p->isi_pcs_pack) + $pcs;

            if ($jumlah > 0) {
                $details[] = [
                    'no_mutasi' => $noMutasi,
                    'kode_produk' => $kodeProduk,
                    'jumlah' => $jumlah,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        if (! empty($details)) {
            DetailMutasiGudangCabang::insert($details);
        }
    }
}
