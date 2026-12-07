<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailSaldoAwalBukuBesar extends Model
{
    protected $table = 'bukubesar_saldoawal_detail';

    public $incrementing = false;

    protected $guarded = [];

    public function saldoAwal(): BelongsTo
    {
        return $this->belongsTo(SaldoAwalBukuBesar::class, 'kode_saldo_awal', 'kode_saldo_awal');
    }

    public function coa(): BelongsTo
    {
        return $this->belongsTo(Coa::class, 'kode_akun', 'kode_akun');
    }
}
