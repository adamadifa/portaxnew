<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penjualan extends Model
{
    use HasFactory;

    protected $table = 'marketing_penjualan';

    protected $primaryKey = 'no_faktur';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = [];

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'kode_pelanggan', 'kode_pelanggan');
    }

    public function salesman(): BelongsTo
    {
        return $this->belongsTo(Salesman::class, 'kode_salesman', 'kode_salesman');
    }

    public function details(): HasMany
    {
        return $this->hasMany(DetailPenjualan::class, 'no_faktur', 'no_faktur');
    }

    public function historiBayar(): HasMany
    {
        return $this->hasMany(HistoriBayarPenjualan::class, 'no_faktur', 'no_faktur');
    }

    public function returs(): HasMany
    {
        return $this->hasMany(Retur::class, 'no_faktur', 'no_faktur');
    }
}
