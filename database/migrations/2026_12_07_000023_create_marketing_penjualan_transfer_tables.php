<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('marketing_penjualan_transfer', function (Blueprint $table) {
            $table->char('kode_transfer', 10)->primary();
            $table->date('tanggal');
            $table->char('kode_pelanggan', 13)->index();
            $table->string('bank_pengirim');
            $table->date('jatuh_tempo');
            $table->char('status', 1)->default('0');
            $table->date('tanggal_ditolak')->nullable();
            $table->char('kode_salesman', 7)->index();
            $table->string('keterangan')->nullable();
            $table->smallInteger('omset_bulan')->nullable();
            $table->char('omset_tahun', 4)->nullable();
            $table->timestamps();
        });

        Schema::create('marketing_penjualan_transfer_detail', function (Blueprint $table) {
            $table->char('kode_transfer', 10)->index();
            $table->char('no_faktur', 13)->index();
            $table->integer('jumlah');
            $table->integer('print_transfer')->default(0);
            $table->timestamps();

            $table->foreign('kode_transfer')
                ->references('kode_transfer')
                ->on('marketing_penjualan_transfer')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreign('no_faktur')
                ->references('no_faktur')
                ->on('marketing_penjualan')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });

        Schema::create('marketing_penjualan_historibayar_transfer', function (Blueprint $table) {
            $table->char('no_bukti', 14)->primary();
            $table->char('kode_transfer', 10)->index();
            $table->timestamps();

            $table->foreign('no_bukti')
                ->references('no_bukti')
                ->on('marketing_penjualan_historibayar')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreign('kode_transfer')
                ->references('kode_transfer')
                ->on('marketing_penjualan_transfer')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('marketing_penjualan_historibayar_transfer');
        Schema::dropIfExists('marketing_penjualan_transfer_detail');
        Schema::dropIfExists('marketing_penjualan_transfer');
    }
};
