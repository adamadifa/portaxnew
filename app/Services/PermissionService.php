<?php

namespace App\Services;

use App\Models\Permission;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class PermissionService
{
    /**
     * Get paginated permissions with group eager loaded.
     *
     * @param  array<string, mixed>  $filters
     */
    public function getPaginatedList(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = Permission::query()->with('group')->latest('id');

        if (! empty($filters['search'])) {
            $search = strtolower($filters['search']);
            $query->where('name', 'like', "%{$search}%");
        }

        if (! empty($filters['id_permission_group'])) {
            $query->where('id_permission_group', $filters['id_permission_group']);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Create a new permission inside a database transaction.
     *
     * @param  array<string, mixed>  $data
     */
    public function createPermission(array $data): Permission
    {
        return DB::transaction(function () use ($data) {
            return Permission::create([
                'name' => strtolower(trim($data['name'])),
                'guard_name' => 'web',
                'id_permission_group' => $data['id_permission_group'],
            ]);
        });
    }

    /**
     * Update an existing permission inside a database transaction.
     *
     * @param  array<string, mixed>  $data
     */
    public function updatePermission(Permission $permission, array $data): Permission
    {
        return DB::transaction(function () use ($permission, $data) {
            $permission->update([
                'name' => strtolower(trim($data['name'])),
                'id_permission_group' => $data['id_permission_group'],
            ]);

            return $permission;
        });
    }

    /**
     * Delete a permission inside a database transaction.
     */
    public function deletePermission(Permission $permission): bool
    {
        return DB::transaction(function () use ($permission) {
            return (bool) $permission->delete();
        });
    }
}
