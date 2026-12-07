<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cabang', function (Blueprint $table) {
            $table->char('kode_cabang', 3)->primary();
            $table->string('nama_cabang', 50);
            $table->string('alamat_cabang', 255);
            $table->string('telepon_cabang', 13);
            $table->string('lokasi_cabang', 255);
            $table->smallInteger('radius_cabang');
            $table->char('kode_regional', 3);
            $table->smallInteger('urutan');
            $table->string('color_marker', 20)->nullable();
            $table->char('kode_pt', 3);
            $table->string('nama_pt', 255);
            $table->string('domain', 255)->nullable();
            $table->string('status_aktif_cabang', 255)->default('1');
            $table->string('email', 255)->nullable();
            $table->timestamps();

            $table->foreign('kode_regional')->references('kode_regional')->on('regional')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cabang');
    }
};
