<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelanggan', function (Blueprint $table) {
            $table->char('kode_pelanggan', 13)->primary();
            $table->date('tanggal_register');
            $table->string('nik', 255)->nullable();
            $table->string('no_kk', 255)->nullable();
            $table->string('nama_pelanggan', 100)->index();
            $table->date('tanggal_lahir')->nullable();
            $table->string('alamat_pelanggan', 255)->nullable();
            $table->string('alamat_toko', 255)->nullable();
            $table->string('no_hp_pelanggan', 255);
            $table->char('kode_wilayah', 10)->nullable()->index();
            $table->string('hari', 100)->nullable();
            $table->string('latitude', 30)->nullable();
            $table->string('longitude', 30)->nullable();
            $table->char('status_lokasi', 1)->nullable();
            $table->smallInteger('ljt')->nullable();
            $table->char('kepemilikan', 2)->nullable();
            $table->char('lama_berjualan', 4)->nullable();
            $table->char('status_outlet', 2)->nullable();
            $table->char('type_outlet', 2)->nullable();
            $table->char('kode_klasifikasi', 3)->nullable();
            $table->char('cara_pembayaran', 2)->nullable();
            $table->char('lama_langganan', 4)->nullable();
            $table->char('jaminan', 1)->nullable();
            $table->bigInteger('omset_toko')->nullable();
            $table->string('foto', 20)->nullable();
            $table->bigInteger('limit_pelanggan')->nullable();
            $table->char('status_aktif_pelanggan', 1)->default('1');
            $table->char('kode_salesman', 7)->index();
            $table->char('kode_cabang', 3)->index();
            $table->char('kode_cabang_pkp', 3)->nullable();
            $table->string('signature_pemilik', 255)->nullable();
            $table->string('signature_karyawan', 255)->nullable();
            $table->char('kode_harga', 2)->nullable();
            $table->string('no_rekening', 255)->nullable();
            $table->string('bank', 30)->nullable();
            $table->string('pemilik_rekening', 255)->nullable();
            $table->char('metode_bayar', 2)->nullable();
            $table->string('foto_owner', 255)->nullable();
            $table->timestamps();

            $table->foreign('kode_cabang')
                ->references('kode_cabang')
                ->on('cabang')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreign('kode_salesman')
                ->references('kode_salesman')
                ->on('salesman')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreign('kode_wilayah')
                ->references('kode_wilayah')
                ->on('wilayah')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelanggan');
    }
};
