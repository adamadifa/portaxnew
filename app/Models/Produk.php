<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';

    protected $primaryKey = 'kode_produk';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = [];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriProduk::class, 'kode_kategori_produk', 'kode_kategori_produk');
    }

    public function jenis(): BelongsTo
    {
        return $this->belongsTo(JenisProduk::class, 'kode_jenis_produk', 'kode_jenis_produk');
    }
}
