<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GiroPenjualan extends Model
{
    protected $table = 'marketing_penjualan_giro';

    protected $primaryKey = 'kode_giro';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = [];

    public function salesman(): BelongsTo
    {
        return $this->belongsTo(Salesman::class, 'kode_salesman', 'kode_salesman');
    }
}
