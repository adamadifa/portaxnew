<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Costratio extends Model
{
    protected $table = 'accounting_costratio';

    protected $primaryKey = 'kode_cr';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = [];
}
