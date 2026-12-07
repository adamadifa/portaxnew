<?php

namespace Database\Seeders;

use App\Models\KategoriSalesman;
use Illuminate\Database\Seeder;

class KategoriSalesmanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            ['kode_kategori_salesman' => 'CV', 'nama_kategori_salesman' => 'Canvaser'],
            ['kode_kategori_salesman' => 'MT', 'nama_kategori_salesman' => 'Motoris'],
            ['kode_kategori_salesman' => 'NM', 'nama_kategori_salesman' => 'Normal'],
            ['kode_kategori_salesman' => 'RT', 'nama_kategori_salesman' => 'Retail'],
            ['kode_kategori_salesman' => 'TC', 'nama_kategori_salesman' => 'TO Canvaser'],
            ['kode_kategori_salesman' => 'TO', 'nama_kategori_salesman' => 'Taking Order'],
        ];

        foreach ($items as $item) {
            KategoriSalesman::firstOrCreate(
                ['kode_kategori_salesman' => $item['kode_kategori_salesman']],
                ['nama_kategori_salesman' => $item['nama_kategori_salesman']]
            );
        }
    }
}
