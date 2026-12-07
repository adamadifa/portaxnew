<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Retur extends Model
{
    protected $table = 'marketing_retur';

    protected $primaryKey = 'no_retur';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = [];

    public function penjualan(): BelongsTo
    {
        return $this->belongsTo(Penjualan::class, 'no_faktur', 'no_faktur');
    }

    public function details(): HasMany
    {
        return $this->hasMany(DetailRetur::class, 'no_retur', 'no_retur');
    }
}
