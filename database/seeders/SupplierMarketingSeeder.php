<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SupplierMarketingSeeder extends Seeder
{
    public function run(): void
    {
        $items = array (
  0 => 
  array (
    'kode_supplier' => 'SM0001',
    'nama_supplier' => 'CV MAKMUR PERMATA',
    'contact_person' => 'Jazmanudin',
    'no_hp_supplier' => '089670444321',
    'alamat_supplier' => 'Jln. Perintis Kemerdekaan',
    'email_supplier' => 'cvmakmurpermata@gmail.com',
    'no_rekening_supplier' => '08978891911',
  ),
);

        foreach ($items as $item) {
            DB::table('supplier_marketing')->updateOrInsert(
                ['kode_supplier' => $item['kode_supplier']],
                array_merge($item, ['created_at' => now(), 'updated_at' => now()])
            );
        }
    }
}
