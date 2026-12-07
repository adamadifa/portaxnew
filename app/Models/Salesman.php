<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Salesman extends Model
{
    use HasFactory;

    protected $table = 'salesman';

    protected $primaryKey = 'kode_salesman';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = [];

    public function cabang(): BelongsTo
    {
        return $this->belongsTo(Cabang::class, 'kode_cabang', 'kode_cabang');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriSalesman::class, 'kode_kategori_salesman', 'kode_kategori_salesman');
    }
}
