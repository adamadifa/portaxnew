<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Regional extends Model
{
    use HasFactory;

    protected $table = 'regional';

    protected $primaryKey = 'kode_regional';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = [];

    public function cabang(): HasMany
    {
        return $this->hasMany(Cabang::class, 'kode_regional', 'kode_regional');
    }
}
