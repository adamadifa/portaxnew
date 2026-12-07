<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\PermissionGroup;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

class CoaPortaxPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $group = PermissionGroup::firstOrCreate([
            'name' => 'Chart of Account Portax',
        ]);

        $permissions = [
            'coa_portax.index',
            'coa_portax.create',
            'coa_portax.edit',
            'coa_portax.store',
            'coa_portax.update',
            'coa_portax.delete',
        ];

        $created = [];
        foreach ($permissions as $permName) {
            $perm = Permission::firstOrCreate(
                ['name' => $permName, 'guard_name' => 'web'],
                ['id_permission_group' => $group->id]
            );
            if ($perm->id_permission_group !== $group->id) {
                $perm->update(['id_permission_group' => $group->id]);
            }
            $created[] = $perm;
        }

        $roles = Role::whereIn('name', ['administrator', 'super admin', 'operation manager'])->get();
        foreach ($roles as $role) {
            $role->givePermissionTo($created);
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
