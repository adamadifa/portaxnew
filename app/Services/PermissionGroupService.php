<?php

namespace App\Services;

use App\Models\PermissionGroup;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class PermissionGroupService
{
    /**
     * Get paginated permission groups with permissions count.
     *
     * @param  array<string, mixed>  $filters
     */
    public function getPaginatedList(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = PermissionGroup::query()->withCount('permissions')->latest('id');

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where('name', 'like', "%{$search}%");
        }

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Get all permission groups ordered by name.
     */
    public function getAllGroups(): Collection
    {
        return PermissionGroup::orderBy('name')->get();
    }

    /**
     * Create a new permission group inside a database transaction.
     *
     * @param  array<string, mixed>  $data
     */
    public function createGroup(array $data): PermissionGroup
    {
        return DB::transaction(function () use ($data) {
            return PermissionGroup::create([
                'name' => trim($data['name']),
            ]);
        });
    }

    /**
     * Update an existing permission group inside a database transaction.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateGroup(PermissionGroup $group, array $data): PermissionGroup
    {
        return DB::transaction(function () use ($group, $data) {
            $group->update([
                'name' => trim($data['name']),
            ]);

            return $group;
        });
    }

    /**
     * Delete a permission group inside a database transaction.
     */
    public function deleteGroup(PermissionGroup $group): bool
    {
        return DB::transaction(function () use ($group) {
            return (bool) $group->delete();
        });
    }
}
