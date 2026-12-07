<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistoriBayarPembelian extends Model
{
    protected $table = 'marketing_pembelian_historibayar';

    protected $primaryKey = 'no_bukti';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'no_bukti',
        'no_bukti_pembelian',
        'tanggal',
        'jenis_bayar',
        'jumlah',
        'voucher',
        'jenis_voucher',
        'kode_akun',
        'id_user',
    ];

    public function pembelian(): BelongsTo
    {
        return $this->belongsTo(PembelianMarketing::class, 'no_bukti_pembelian', 'no_bukti');
    }
}
