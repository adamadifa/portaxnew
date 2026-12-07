<?php

namespace App\Services;

use App\Models\PermissionGroup;
use App\Models\Role;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class RoleService
{
    /**
     * Get paginated roles with user count and permission count.
     *
     * @param  array<string, mixed>  $filters
     */
    public function getPaginatedList(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = Role::query()->withCount(['permissions', 'users'])->latest('id');

        if (! empty($filters['search'])) {
            $search = strtolower($filters['search']);
            $query->where('name', 'like', "%{$search}%");
        }

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Get all roles for select dropdowns.
     */
    public function getAllRoles(): Collection
    {
        return Role::orderBy('name')->get();
    }

    /**
     * Create a new role inside a database transaction.
     *
     * @param  array<string, mixed>  $data
     */
    public function createRole(array $data): Role
    {
        return DB::transaction(function () use ($data) {
            return Role::create([
                'name' => strtolower(trim($data['name'])),
                'guard_name' => 'web',
            ]);
        });
    }

    /**
     * Update an existing role inside a database transaction.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateRole(Role $role, array $data): Role
    {
        return DB::transaction(function () use ($role, $data) {
            $role->update([
                'name' => strtolower(trim($data['name'])),
            ]);

            return $role;
        });
    }

    /**
     * Delete a role inside a database transaction.
     */
    public function deleteRole(Role $role): bool
    {
        return DB::transaction(function () use ($role) {
            return (bool) $role->delete();
        });
    }

    /**
     * Get grouped permissions matrix for a role.
     *
     * @return array{groups: Collection, rolePermissions: array<string>}
     */
    public function getRolePermissionsMatrix(Role $role): array
    {
        $groups = PermissionGroup::with(['permissions' => function ($query) {
            $query->orderBy('name');
        }])->orderBy('name')->get();

        $rolePermissions = $role->permissions->pluck('name')->toArray();

        return [
            'groups' => $groups,
            'rolePermissions' => $rolePermissions,
        ];
    }

    /**
     * Sync permissions for a role inside a database transaction.
     *
     * @param  array<string>  $permissions
     */
    public function syncRolePermissions(Role $role, array $permissions): Role
    {
        return DB::transaction(function () use ($role, $permissions) {
            $role->syncPermissions($permissions);

            return $role;
        });
    }
}
