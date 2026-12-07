<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistoriBayarPenjualan extends Model
{
    protected $table = 'marketing_penjualan_historibayar';

    protected $primaryKey = 'no_bukti';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'no_bukti',
        'no_faktur',
        'tanggal',
        'jenis_bayar',
        'jumlah',
        'voucher',
        'jenis_voucher',
        'kode_salesman',
        'kode_lhp',
        'print_tagihan',
        'id_user',
        'keterangan',
        'voucher_reward',
        'kode_akun',
    ];

    public function penjualan(): BelongsTo
    {
        return $this->belongsTo(Penjualan::class, 'no_faktur', 'no_faktur');
    }

    public function salesman(): BelongsTo
    {
        return $this->belongsTo(Salesman::class, 'kode_salesman', 'kode_salesman');
    }

    public function voucherInfo(): BelongsTo
    {
        return $this->belongsTo(JenisVoucher::class, 'jenis_voucher', 'id');
    }
}
