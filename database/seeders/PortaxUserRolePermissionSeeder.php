<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\PermissionRegistrar;

class PortaxUserRolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('seeders/data/portax_acl.json');
        if (! file_exists($path)) {
            $this->command?->error("File not found: {$path}");

            return;
        }

        $data = json_decode(file_get_contents($path), true);
        if (! is_array($data)) {
            $this->command?->error('Invalid JSON in portax_acl.json');

            return;
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        DB::transaction(function () use ($data) {
            // 1. Permission Groups
            $groupMap = [];
            foreach ($data['permission_groups'] ?? [] as $pg) {
                $existing = DB::table('permission_groups')->where('name', $pg['name'])->first();
                if ($existing) {
                    $groupMap[$pg['name']] = $existing->id;
                } else {
                    $id = DB::table('permission_groups')->insertGetId([
                        'name' => $pg['name'],
                        'created_at' => $pg['created_at'] ?? now(),
                        'updated_at' => $pg['updated_at'] ?? now(),
                    ]);
                    $groupMap[$pg['name']] = $id;
                }
            }

            // 2. Permissions
            $permMap = [];
            foreach ($data['permissions'] ?? [] as $perm) {
                $groupId = $groupMap[$perm['group_name'] ?? ''] ?? null;
                $existing = DB::table('permissions')
                    ->where('name', $perm['name'])
                    ->where('guard_name', $perm['guard_name'] ?? 'web')
                    ->first();

                if ($existing) {
                    if ($groupId && ! $existing->id_permission_group) {
                        DB::table('permissions')->where('id', $existing->id)->update(['id_permission_group' => $groupId]);
                    }
                    $permMap[$perm['name']] = $existing->id;
                } else {
                    $id = DB::table('permissions')->insertGetId([
                        'name' => $perm['name'],
                        'guard_name' => $perm['guard_name'] ?? 'web',
                        'id_permission_group' => $groupId,
                        'created_at' => $perm['created_at'] ?? now(),
                        'updated_at' => $perm['updated_at'] ?? now(),
                    ]);
                    $permMap[$perm['name']] = $id;
                }
            }

            // 3. Roles
            $roleMap = [];
            foreach ($data['roles'] ?? [] as $role) {
                $existing = DB::table('roles')
                    ->where('name', $role['name'])
                    ->where('guard_name', $role['guard_name'] ?? 'web')
                    ->first();

                if ($existing) {
                    $roleMap[$role['name']] = $existing->id;
                } else {
                    $id = DB::table('roles')->insertGetId([
                        'name' => $role['name'],
                        'guard_name' => $role['guard_name'] ?? 'web',
                        'created_at' => $role['created_at'] ?? now(),
                        'updated_at' => $role['updated_at'] ?? now(),
                    ]);
                    $roleMap[$role['name']] = $id;
                }
            }

            // 4. Role Has Permissions
            foreach ($data['role_has_permissions'] ?? [] as $rhp) {
                $roleId = $roleMap[$rhp['role_name']] ?? null;
                $permId = $permMap[$rhp['permission_name']] ?? null;
                if ($roleId && $permId) {
                    DB::table('role_has_permissions')->updateOrInsert([
                        'permission_id' => $permId,
                        'role_id' => $roleId,
                    ], []);
                }
            }

            // 5. Users
            $userMap = [];
            foreach ($data['users'] ?? [] as $u) {
                $payload = [
                    'name' => $u['name'],
                    'username' => $u['username'] ?? null,
                    'email' => $u['email'],
                    'email_verified_at' => $u['email_verified_at'] ?? null,
                    'password' => $u['password'],
                    'remember_token' => $u['remember_token'] ?? null,
                    'kode_cabang' => $u['kode_cabang'] ?? 'PST',
                    'kode_dept' => $u['kode_dept'] ?? 'AKT',
                    'kode_salesman' => $u['kode_salesman'] ?? null,
                    'dept_access' => $u['dept_access'] ?? json_encode([$u['kode_dept'] ?? 'AKT']),
                    'kode_regional' => $u['kode_regional'] ?? null,
                    'status' => (string) ($u['status'] ?? '1'),
                    'last_seen' => $u['last_seen'] ?? null,
                    'force_logout' => (bool) ($u['force_logout'] ?? false),
                    'id_group_wa' => $u['id_group_wa'] ?? null,
                    'created_at' => $u['created_at'] ?? now(),
                    'updated_at' => $u['updated_at'] ?? now(),
                ];

                $existing = DB::table('users')->where('email', $u['email'])->first();
                if ($existing) {
                    DB::table('users')->where('id', $existing->id)->update($payload);
                    $userMap[$u['email']] = $existing->id;
                } else {
                    $id = DB::table('users')->insertGetId($payload);
                    $userMap[$u['email']] = $id;
                }
            }

            // 6. Model Has Roles
            foreach ($data['model_has_roles'] ?? [] as $mhr) {
                $userId = $userMap[$mhr['user_email']] ?? null;
                $roleId = $roleMap[$mhr['role_name']] ?? null;
                if ($userId && $roleId) {
                    DB::table('model_has_roles')->updateOrInsert([
                        'role_id' => $roleId,
                        'model_type' => 'App\\Models\\User',
                        'model_id' => $userId,
                    ], []);
                }
            }
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->command?->info('Portax users, roles, permissions, and permission_groups seeded successfully.');
    }
}
