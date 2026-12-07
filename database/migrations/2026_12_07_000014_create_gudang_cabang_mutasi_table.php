<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gudang_cabang_mutasi', function (Blueprint $table) {
            $table->char('no_mutasi', 18)->primary();
            $table->date('tanggal');
            $table->date('tanggal_kirim')->nullable();
            $table->char('no_dpb', 10)->nullable();
            $table->char('no_surat_jalan', 25)->nullable()->index();
            $table->char('kode_cabang', 3)->index();
            $table->char('kondisi', 1);
            $table->char('in_out_good', 1)->nullable();
            $table->char('in_out_bad', 1)->nullable();
            $table->char('jenis_mutasi', 2)->index();
            $table->string('keterangan', 255)->nullable();
            $table->unsignedBigInteger('id_user');
            $table->timestamps();

            $table->foreign('kode_cabang')
                ->references('kode_cabang')
                ->on('cabang')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreign('jenis_mutasi')
                ->references('kode_jenis_mutasi')
                ->on('gudang_cabang_jenis_mutasi')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gudang_cabang_mutasi');
    }
};
