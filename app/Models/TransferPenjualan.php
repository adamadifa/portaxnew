<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransferPenjualan extends Model
{
    protected $table = 'marketing_penjualan_transfer';

    protected $primaryKey = 'kode_transfer';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = [];

    public function salesman(): BelongsTo
    {
        return $this->belongsTo(Salesman::class, 'kode_salesman', 'kode_salesman');
    }
}
