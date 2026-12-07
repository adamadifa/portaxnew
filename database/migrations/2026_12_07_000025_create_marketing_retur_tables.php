<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('marketing_retur', function (Blueprint $table) {
            $table->char('no_retur', 13)->primary();
            $table->date('tanggal');
            $table->char('no_faktur', 13)->index();
            $table->char('no_ref', 13)->nullable();
            $table->char('jenis_retur', 2);
            $table->tinyInteger('status_pajak')->default(0);
            $table->char('kode_akun', 6)->default('4-2101');
            $table->char('kode_akun_piutang_dagang', 6)->default('1-1401');
            $table->unsignedBigInteger('id_user');
            $table->timestamps();

            $table->foreign('no_faktur')
                ->references('no_faktur')
                ->on('marketing_penjualan')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });

        Schema::create('marketing_retur_detail', function (Blueprint $table) {
            $table->char('no_retur', 13)->index();
            $table->char('kode_harga', 7)->index();
            $table->integer('harga_dus');
            $table->integer('harga_pack');
            $table->integer('harga_pcs');
            $table->integer('jumlah');
            $table->integer('subtotal');
            $table->timestamps();

            $table->foreign('no_retur')
                ->references('no_retur')
                ->on('marketing_retur')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreign('kode_harga')
                ->references('kode_harga')
                ->on('produk_harga')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('marketing_retur_detail');
        Schema::dropIfExists('marketing_retur');
    }
};
