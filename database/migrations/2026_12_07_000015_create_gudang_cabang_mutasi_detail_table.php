<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gudang_cabang_mutasi_detail', function (Blueprint $table) {
            $table->char('no_mutasi', 18)->index();
            $table->char('kode_produk', 6)->index();
            $table->integer('jumlah');
            $table->timestamps();

            $table->foreign('no_mutasi')
                ->references('no_mutasi')
                ->on('gudang_cabang_mutasi')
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
        Schema::dropIfExists('gudang_cabang_mutasi_detail');
    }
};
