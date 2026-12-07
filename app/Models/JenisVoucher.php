<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisVoucher extends Model
{
    protected $table = 'jenis_voucher';

    protected $fillable = ['nama_voucher'];
}
