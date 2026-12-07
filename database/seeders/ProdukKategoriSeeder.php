<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdukKategoriSeeder extends Seeder
{
    public function run(): void
    {
        $items = array (
  0 => 
  array (
    'kode_kategori_produk' => 'P01',
    'nama_kategori_produk' => 'AIDA',
  ),
  1 => 
  array (
    'kode_kategori_produk' => 'P02',
    'nama_kategori_produk' => 'SWAN',
  ),
);

        foreach ($items as $item) {
            DB::table('produk_kategori')->updateOrInsert(
                ['kode_kategori_produk' => $item['kode_kategori_produk']],
                array_merge($item, ['created_at' => now(), 'updated_at' => now()])
            );
        }
    }
}
