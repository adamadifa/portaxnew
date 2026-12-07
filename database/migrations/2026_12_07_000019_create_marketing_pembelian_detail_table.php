<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('marketing_pembelian_detail', function (Blueprint $table) {
            $table->char('no_bukti', 13)->index();
            $table->char('kode_produk', 6)->index();
            $table->integer('harga_dus');
            $table->integer('jumlah');
            $table->bigInteger('subtotal');
            $table->timestamps();

            $table->foreign('no_bukti')
                ->references('no_bukti')
                ->on('marketing_pembelian')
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
        Schema::dropIfExists('marketing_pembelian_detail');
    }
};
