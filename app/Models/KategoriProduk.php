<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriProduk extends Model
{
    use HasFactory;

    protected $table = 'produk_kategori';

    protected $primaryKey = 'kode_kategori_produk';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = [];
}
