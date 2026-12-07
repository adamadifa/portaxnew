<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdukJenisSeeder extends Seeder
{
    public function run(): void
    {
        $items = array (
  0 => 
  array (
    'kode_jenis_produk' => 'J01',
    'nama_jenis_produk' => 'SAOS BAWANG',
  ),
  1 => 
  array (
    'kode_jenis_produk' => 'J02',
    'nama_jenis_produk' => 'SAUS PREMIUM',
  ),
  2 => 
  array (
    'kode_jenis_produk' => 'J03',
    'nama_jenis_produk' => 'SAMBAL CABE',
  ),
  3 => 
  array (
    'kode_jenis_produk' => 'J04',
    'nama_jenis_produk' => 'CABE GILING',
  ),
  4 => 
  array (
    'kode_jenis_produk' => 'J05',
    'nama_jenis_produk' => 'KECAP',
  ),
);

        foreach ($items as $item) {
            DB::table('produk_jenis')->updateOrInsert(
                ['kode_jenis_produk' => $item['kode_jenis_produk']],
                array_merge($item, ['created_at' => now(), 'updated_at' => now()])
            );
        }
    }
}
