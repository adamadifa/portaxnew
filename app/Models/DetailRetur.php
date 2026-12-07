<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailRetur extends Model
{
    protected $table = 'marketing_retur_detail';

    public $incrementing = false;

    protected $guarded = [];

    public function retur(): BelongsTo
    {
        return $this->belongsTo(Retur::class, 'no_retur', 'no_retur');
    }

    public function harga(): BelongsTo
    {
        return $this->belongsTo(Harga::class, 'kode_harga', 'kode_harga');
    }
}
