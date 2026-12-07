<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('marketing_pembelian', function (Blueprint $table) {
            $table->char('no_bukti', 13)->primary();
            $table->date('tanggal')->index();
            $table->char('kode_supplier', 13)->index();
            $table->char('kode_akun', 6)->default('1-1401');
            $table->char('jenis_transaksi', 1);
            $table->char('jenis_bayar', 2);
            $table->char('status', 1)->default('0');
            $table->string('kode_cabang', 3)->nullable();
            $table->unsignedBigInteger('id_user');
            $table->char('kode_akun_portax', 6)->default('51001');
            $table->char('kode_akun_ppn', 6)->default('11601');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('marketing_pembelian');
    }
};
