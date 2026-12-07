<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CoaPortax extends Model
{
    protected $table = 'coa_portax';

    protected $primaryKey = 'kode_akun';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = [];
}
