<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\PermissionGroup;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Define Groups & Permissions
        $structure = [
            'Pengaturan' => [
                'users.index',
                'users.create',
                'users.edit',
                'users.delete',
                'roles.index',
                'roles.create',
                'roles.edit',
                'roles.delete',
                'roles.permissions',
                'permission-groups.index',
                'permission-groups.create',
                'permission-groups.edit',
                'permission-groups.delete',
                'permissions.index',
                'permissions.create',
                'permissions.edit',
                'permissions.delete',
            ],
            'Data Master' => [
                'cabang.index',
                'cabang.create',
                'cabang.edit',
                'cabang.delete',
                'salesman.index',
                'salesman.create',
                'salesman.edit',
                'salesman.delete',
                'harga.index',
                'harga.create',
                'harga.edit',
                'harga.delete',
                'harga-supplier.index',
                'harga-supplier.create',
                'harga-supplier.edit',
                'harga-supplier.delete',
                'pelanggan.index',
                'pelanggan.create',
                'pelanggan.edit',
                'pelanggan.delete',
                'supplier-marketing.index',
                'supplier-marketing.create',
                'supplier-marketing.edit',
                'supplier-marketing.delete',
            ],
            'Gudang' => [
                'saldo-awal-gudang.index',
                'saldo-awal-gudang.create',
                'surat-jalan.index',
                'surat-jalan.create',
                'surat-jalan.edit',
                'surat-jalan.delete',
                'reject.index',
                'reject.create',
                'reject.edit',
                'reject.delete',
                'repack.index',
                'repack.create',
                'repack.edit',
                'repack.delete',
                'ganti-barang.index',
                'ganti-barang.create',
                'laporan-gudang.index',
            ],
            'Marketing' => [
                'penjualan.index',
                'penjualan.create',
                'penjualan.edit',
                'penjualan.delete',
                'pembelian.index',
                'pembelian.create',
                'pembelian.edit',
                'pembelian.delete',
                'retur.index',
                'retur.create',
                'retur.edit',
                'retur.delete',
                'laporan-marketing.index',
            ],
            'Keuangan' => [
                'kas-besar.index',
                'kas-besar.create',
                'kas-besar.edit',
                'kas-besar.delete',
                'kas-kecil.index',
                'kas-kecil.create',
                'kas-kecil.edit',
                'kas-kecil.delete',
                'mutasi-bank.index',
                'mutasi-bank.create',
                'mutasi-bank.edit',
                'mutasi-bank.delete',
                'laporan-keuangan.index',
            ],
            'Accounting' => [
                'coa.index',
                'coa.create',
                'coa.edit',
                'coa.delete',
                'saldo-awal-buku-besar.index',
                'saldo-awal-buku-besar.create',
                'jurnal-umum.index',
                'jurnal-umum.create',
                'jurnal-umum.edit',
                'jurnal-umum.delete',
                'laporan-accounting.index',
            ],
        ];

        $allPermissions = [];

        foreach ($structure as $groupName => $permissionNames) {
            $group = PermissionGroup::firstOrCreate(['name' => $groupName]);

            foreach ($permissionNames as $permName) {
                $permission = Permission::firstOrCreate(
                    ['name' => $permName, 'guard_name' => 'web'],
                    ['id_permission_group' => $group->id]
                );

                if ($permission->id_permission_group !== $group->id) {
                    $permission->update(['id_permission_group' => $group->id]);
                }

                $allPermissions[] = $permission;
            }
        }

        // 2. Create Default Roles
        $adminRole = Role::firstOrCreate(['name' => 'administrator', 'guard_name' => 'web']);
        $managerRole = Role::firstOrCreate(['name' => 'manager', 'guard_name' => 'web']);
        $staffRole = Role::firstOrCreate(['name' => 'staff', 'guard_name' => 'web']);

        // Give all permissions to administrator
        $adminRole->syncPermissions(collect($allPermissions)->pluck('name')->toArray());

        // Assign administrator role to existing users without roles
        $users = User::all();
        foreach ($users as $user) {
            if ($user->roles->isEmpty()) {
                $user->assignRole($adminRole);
            }
        }
    }
}
