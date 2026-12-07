<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bukubesar_saldoawal', function (Blueprint $table) {
            $table->string('kode_saldo_awal', 20)->primary();
            $table->char('kode_cabang', 3)->nullable()->index();
            $table->date('tanggal');
            $table->smallInteger('bulan');
            $table->char('tahun', 4);
            $table->timestamps();

            $table->foreign('kode_cabang')
                ->references('kode_cabang')
                ->on('cabang')
                ->cascadeOnUpdate()
                ->nullOnDelete();
        });

        Schema::create('bukubesar_saldoawal_detail', function (Blueprint $table) {
            $table->string('kode_saldo_awal', 20)->index();
            $table->char('kode_akun', 6)->index();
            $table->bigInteger('jumlah');
            $table->timestamps();

            $table->foreign('kode_saldo_awal')
                ->references('kode_saldo_awal')
                ->on('bukubesar_saldoawal')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreign('kode_akun')
                ->references('kode_akun')
                ->on('coa')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bukubesar_saldoawal_detail');
        Schema::dropIfExists('bukubesar_saldoawal');
    }
};
