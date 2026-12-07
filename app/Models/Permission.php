<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Permission\Models\Permission as SpatiePermission;

class Permission extends SpatiePermission
{
    /**
     * Get the group that owns the permission.
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(PermissionGroup::class, 'id_permission_group');
    }
}
