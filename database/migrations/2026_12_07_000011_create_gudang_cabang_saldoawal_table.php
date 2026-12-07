<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gudang_cabang_saldoawal', function (Blueprint $table) {
            $table->char('kode_saldo_awal', 9)->primary();
            $table->smallInteger('bulan');
            $table->char('tahun', 4);
            $table->char('kondisi', 2);
            $table->char('kode_cabang', 3)->index();
            $table->date('tanggal');
            $table->timestamps();

            $table->foreign('kode_cabang')
                ->references('kode_cabang')
                ->on('cabang')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gudang_cabang_saldoawal');
    }
};
