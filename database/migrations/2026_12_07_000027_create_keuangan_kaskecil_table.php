<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keuangan_kaskecil', function (Blueprint $table) {
            $table->id();
            $table->char('no_bukti', 12);
            $table->date('tanggal');
            $table->string('keterangan', 255)->nullable();
            $table->integer('jumlah');
            $table->char('debet_kredit', 1);
            $table->tinyInteger('status_pajak')->default(0);
            $table->tinyInteger('is_sync')->default(0);
            $table->char('kode_akun', 6)->index();
            $table->char('kode_cabang', 3)->index();
            $table->char('kode_peruntukan', 3)->nullable();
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
        Schema::dropIfExists('keuangan_kaskecil');
    }
};
