<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_voucher', function (Blueprint $table) {
            $table->id();
            $table->string('nama_voucher');
            $table->timestamps();
        });

        DB::table('jenis_voucher')->insert([
            ['id' => 1, 'nama_voucher' => 'Voucher Diskon', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'nama_voucher' => 'Voucher Cashback', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'nama_voucher' => 'Voucher Reward', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_voucher');
    }
};
