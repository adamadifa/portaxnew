<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gudang_cabang_saldoawal_detail', function (Blueprint $table) {
            $table->char('kode_saldo_awal', 9)->index();
            $table->char('kode_produk', 6)->index();
            $table->integer('jumlah');
            $table->timestamps();

            $table->foreign('kode_saldo_awal')
                ->references('kode_saldo_awal')
                ->on('gudang_cabang_saldoawal')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreign('kode_produk')
                ->references('kode_produk')
                ->on('produk')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gudang_cabang_saldoawal_detail');
    }
};
