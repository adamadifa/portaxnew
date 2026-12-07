<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Harga extends Model
{
    use HasFactory;

    protected $table = 'produk_harga';

    protected $primaryKey = 'kode_harga';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = [];

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'kode_produk', 'kode_produk');
    }

    public function cabang(): BelongsTo
    {
        return $this->belongsTo(Cabang::class, 'kode_cabang', 'kode_cabang');
    }

    public function kategoriSalesman(): BelongsTo
    {
        return $this->belongsTo(KategoriSalesman::class, 'kode_kategori_salesman', 'kode_kategori_salesman');
    }
}
