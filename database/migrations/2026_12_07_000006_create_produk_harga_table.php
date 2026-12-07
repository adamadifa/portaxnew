<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk_harga', function (Blueprint $table) {
            $table->char('kode_harga', 7)->primary();
            $table->char('kode_produk', 6);
            $table->integer('harga_dus');
            $table->integer('harga_pack');
            $table->integer('harga_pcs');
            $table->integer('harga_retur_dus');
            $table->integer('harga_retur_pack');
            $table->integer('harga_retur_pcs');
            $table->char('status_aktif_harga', 1)->default('1');
            $table->char('status_ppn', 2)->nullable();
            $table->char('status_promo', 1)->default('0');
            $table->char('kode_kategori_salesman', 2);
            $table->char('kode_cabang', 3);
            $table->char('kode_pelanggan', 13)->nullable();
            $table->timestamps();

            $table->foreign('kode_produk')
                ->references('kode_produk')
                ->on('produk')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreign('kode_kategori_salesman')
                ->references('kode_kategori_salesman')
                ->on('salesman_kategori')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreign('kode_cabang')
                ->references('kode_cabang')
                ->on('cabang')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->index('kode_produk');
            $table->index('kode_kategori_salesman');
            $table->index('kode_cabang');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk_harga');
    }
};
