<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('marketing_pembelian_historibayar', function (Blueprint $table) {
            $table->char('no_bukti', 14)->primary();
            $table->char('no_bukti_pembelian', 13)->index();
            $table->date('tanggal')->index();
            $table->char('jenis_bayar', 2);
            $table->integer('jumlah');
            $table->char('voucher', 1)->default('0');
            $table->string('jenis_voucher', 1)->default('0');
            $table->char('kode_akun', 6)->default('2-1200');
            $table->unsignedBigInteger('id_user');
            $table->timestamps();

            $table->foreign('no_bukti_pembelian')
                ->references('no_bukti')
                ->on('marketing_pembelian')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('marketing_pembelian_historibayar');
    }
};
