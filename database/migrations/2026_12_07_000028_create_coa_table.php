<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coa', function (Blueprint $table) {
            $table->char('kode_akun', 6)->primary();
            $table->string('nama_akun');
            $table->char('kode_akun_portax', 6)->nullable()->index();
            $table->char('sub_akun', 6)->nullable()->index();
            $table->smallInteger('level')->nullable();
            $table->char('jenis_akun', 1)->nullable();
            $table->char('kode_kategori', 3)->nullable();
            $table->char('kode_transaksi', 6)->nullable();
            $table->char('kode_cabang_coa', 6)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coa');
    }
};
