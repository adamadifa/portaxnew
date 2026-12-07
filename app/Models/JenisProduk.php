<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisProduk extends Model
{
    use HasFactory;

    protected $table = 'produk_jenis';

    protected $primaryKey = 'kode_jenis_produk';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = [];
}
