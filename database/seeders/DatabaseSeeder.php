<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $this->call([
            RoleAndPermissionSeeder::class,
            UserSeeder::class,
            RegionalSeeder::class,
            CabangSeeder::class,
            KategoriSalesmanSeeder::class,
            SalesmanSeeder::class,
            ProdukKategoriSeeder::class,
            ProdukJenisSeeder::class,
            ProdukSeeder::class,
            HargaSeeder::class,
            HargaSupplierSeeder::class,
            WilayahSeeder::class,
            PelangganSeeder::class,
            SupplierMarketingSeeder::class,
            PenjualanSeeder::class,
            PembelianMarketingSeeder::class,
            CoaSeeder::class,
            BankSeeder::class,
        ]);
    }
}
