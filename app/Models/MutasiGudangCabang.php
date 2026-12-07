<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MutasiGudangCabang extends Model
{
    use HasFactory;

    protected $table = 'gudang_cabang_mutasi';

    protected $primaryKey = 'no_mutasi';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = [];

    public function cabang(): BelongsTo
    {
        return $this->belongsTo(Cabang::class, 'kode_cabang', 'kode_cabang');
    }

    public function jenisMutasi(): BelongsTo
    {
        return $this->belongsTo(JenisMutasiGudangCabang::class, 'jenis_mutasi', 'kode_jenis_mutasi');
    }

    public function details(): HasMany
    {
        return $this->hasMany(DetailMutasiGudangCabang::class, 'no_mutasi', 'no_mutasi');
    }
}
