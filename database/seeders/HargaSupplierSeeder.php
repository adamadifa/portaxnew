<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HargaSupplierSeeder extends Seeder
{
    public function run(): void
    {
        $items = array (
  0 => 
  array (
    'kode_produk' => 'AB',
    'harga' => 724200,
  ),
  1 => 
  array (
    'kode_produk' => 'AR',
    'harga' => 358700,
  ),
  2 => 
  array (
    'kode_produk' => 'AS',
    'harga' => 482800,
  ),
  3 => 
  array (
    'kode_produk' => 'BB',
    'harga' => 33150,
  ),
  4 => 
  array (
    'kode_produk' => 'BP500',
    'harga' => 45946,
  ),
  5 => 
  array (
    'kode_produk' => 'BR20',
    'harga' => 110500,
  ),
  6 => 
  array (
    'kode_produk' => 'CBR',
    'harga' => 482433,
  ),
  7 => 
  array (
    'kode_produk' => 'DEP',
    'harga' => 40375,
  ),
  8 => 
  array (
    'kode_produk' => 'P1000',
    'harga' => 91892,
  ),
  9 => 
  array (
    'kode_produk' => 'PP500',
    'harga' => 55135,
  ),
  10 => 
  array (
    'kode_produk' => 'SC',
    'harga' => 129200,
  ),
  11 => 
  array (
    'kode_produk' => 'SP',
    'harga' => 68919,
  ),
  12 => 
  array (
    'kode_produk' => 'SP500',
    'harga' => 36757,
  ),
  13 => 
  array (
    'kode_produk' => 'SP8',
    'harga' => 52275,
  ),
  14 => 
  array (
    'kode_produk' => 'SS500',
    'harga' => 28333,
  ),
);
        $validProduks = DB::table('produk')->pluck('kode_produk')->flip();

        foreach ($items as $item) {
            if (! isset($validProduks[$item['kode_produk']])) {
                continue;
            }
            DB::table('harga_supplier')->updateOrInsert(
                ['kode_produk' => $item['kode_produk']],
                array_merge($item, ['created_at' => now(), 'updated_at' => now()])
            );
        }
    }
}
