<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PembelianMarketing extends Model
{
    use HasFactory;

    protected $table = 'marketing_pembelian';

    protected $primaryKey = 'no_bukti';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = [];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(SupplierMarketing::class, 'kode_supplier', 'kode_supplier');
    }

    public function cabang(): BelongsTo
    {
        return $this->belongsTo(Cabang::class, 'kode_cabang', 'kode_cabang');
    }

    public function details(): HasMany
    {
        return $this->hasMany(DetailPembelianMarketing::class, 'no_bukti', 'no_bukti');
    }

    public function historiBayar(): HasMany
    {
        return $this->hasMany(HistoriBayarPembelian::class, 'no_bukti_pembelian', 'no_bukti');
    }
}
