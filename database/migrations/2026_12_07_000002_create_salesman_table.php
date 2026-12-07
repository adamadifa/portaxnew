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
        Schema::create('salesman', function (Blueprint $table) {
            $table->char('kode_salesman', 7)->primary();
            $table->string('nama_salesman', 50);
            $table->string('alamat_salesman', 255);
            $table->string('no_hp_salesman', 13)->nullable();
            $table->char('kode_kategori_salesman', 2);
            $table->char('status_komisi_salesman', 1)->default('1');
            $table->char('status_aktif_salesman', 1)->default('1');
            $table->char('kode_cabang', 3);
            $table->string('marker', 20)->nullable();
            $table->string('kode_sales', 20)->nullable();
            $table->char('nik', 9)->nullable();
            $table->timestamps();

            $table->foreign('kode_cabang')
                ->references('kode_cabang')
                ->on('cabang')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('kode_kategori_salesman')
                ->references('kode_kategori_salesman')
                ->on('salesman_kategori')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salesman');
    }
};
