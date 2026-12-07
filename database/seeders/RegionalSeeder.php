<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RegionalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $regionals = [
            ['kode_regional' => 'R00', 'nama_regional' => 'UNREGIONAL'],
            ['kode_regional' => 'R01', 'nama_regional' => 'JAWA BARAT'],
            ['kode_regional' => 'R02', 'nama_regional' => 'JABODETABEK'],
            ['kode_regional' => 'R03', 'nama_regional' => 'JATENG & JATIM'],
        ];

        foreach ($regionals as $r) {
            DB::table('regional')->updateOrInsert(
                ['kode_regional' => $r['kode_regional']],
                ['nama_regional' => $r['nama_regional'], 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}
