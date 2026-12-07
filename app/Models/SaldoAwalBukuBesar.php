<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SaldoAwalBukuBesar extends Model
{
    protected $table = 'bukubesar_saldoawal';

    protected $primaryKey = 'kode_saldo_awal';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = [];

    public function cabang(): BelongsTo
    {
        return $this->belongsTo(Cabang::class, 'kode_cabang', 'kode_cabang');
    }

    public function details(): HasMany
    {
        return $this->hasMany(DetailSaldoAwalBukuBesar::class, 'kode_saldo_awal', 'kode_saldo_awal');
    }
}
