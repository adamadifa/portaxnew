<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cabang extends Model
{
    use HasFactory;

    protected $table = 'cabang';

    protected $primaryKey = 'kode_cabang';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = [];

    public function regional(): BelongsTo
    {
        return $this->belongsTo(Regional::class, 'kode_regional', 'kode_regional');
    }
}
