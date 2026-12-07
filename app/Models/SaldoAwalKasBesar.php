<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaldoAwalKasBesar extends Model
{
    protected $table = 'keuangan_kasbesar_saldoawal';

    protected $primaryKey = 'kode_saldo_awal';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = [];

    public function cabang(): BelongsTo
    {
        return $this->belongsTo(Cabang::class, 'kode_cabang', 'kode_cabang');
    }
}
