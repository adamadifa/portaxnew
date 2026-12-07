<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriSalesman extends Model
{
    use HasFactory;

    protected $table = 'salesman_kategori';

    protected $primaryKey = 'kode_kategori_salesman';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = [];
}
