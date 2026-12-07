<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPenjualan extends Model
{
    use HasFactory;

    protected $table = 'marketing_penjualan_detail';

    protected $guarded = [];

    public function harga(): BelongsTo
    {
        return $this->belongsTo(Harga::class, 'kode_harga', 'kode_harga');
    }
}
