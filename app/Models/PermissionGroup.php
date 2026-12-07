<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PermissionGroup extends Model
{
    use HasFactory;

    protected $table = 'permission_groups';

    protected $fillable = [
        'name',
    ];

    /**
     * Get the permissions associated with this permission group.
     */
    public function permissions(): HasMany
    {
        return $this->hasMany(Permission::class, 'id_permission_group');
    }
}
