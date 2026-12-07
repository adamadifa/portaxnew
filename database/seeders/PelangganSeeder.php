<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('seeders/data/pelanggan.json.gz');
        if (! file_exists($path)) {
            return;
        }

        $items = json_decode(gzdecode(file_get_contents($path)), true);
        if (! is_array($items)) {
            return;
        }

        $validCabangs = DB::table('cabang')->pluck('kode_cabang')->flip();
        $validSalesmen = DB::table('salesman')->pluck('kode_salesman')->flip();
        $validWilayah = DB::table('wilayah')->pluck('kode_wilayah')->flip();

        $now = now()->toDateTimeString();
        $batch = [];

        foreach ($items as $item) {
            if (
                ! isset($validCabangs[$item['kode_cabang']]) ||
                ! isset($validSalesmen[$item['kode_salesman']])
            ) {
                continue;
            }

            if ($item['kode_wilayah'] !== null && ! isset($validWilayah[$item['kode_wilayah']])) {
                $item['kode_wilayah'] = null;
            }

            $item['created_at'] = $now;
            $item['updated_at'] = $now;
            $batch[] = $item;

            if (count($batch) >= 500) {
                DB::table('pelanggan')->upsert($batch, ['kode_pelanggan'], [
                    'nama_pelanggan', 'alamat_pelanggan', 'alamat_toko', 'no_hp_pelanggan',
                    'kode_wilayah', 'status_aktif_pelanggan', 'kode_salesman', 'kode_cabang', 'updated_at',
                ]);
                $batch = [];
            }
        }

        if (! empty($batch)) {
            DB::table('pelanggan')->upsert($batch, ['kode_pelanggan'], [
                'nama_pelanggan', 'alamat_pelanggan', 'alamat_toko', 'no_hp_pelanggan',
                'kode_wilayah', 'status_aktif_pelanggan', 'kode_salesman', 'kode_cabang', 'updated_at',
            ]);
        }
    }
}
