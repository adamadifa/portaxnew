<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keuangan_kasbesar_saldoawal', function (Blueprint $table) {
            $table->char('kode_saldo_awal', 9)->primary();
            $table->date('tanggal');
            $table->smallInteger('bulan');
            $table->char('tahun', 4);
            $table->char('kode_cabang', 3)->index();
            $table->bigInteger('jumlah_saldo')->default(0);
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
        Schema::dropIfExists('keuangan_kasbesar_saldoawal');
    }
};
