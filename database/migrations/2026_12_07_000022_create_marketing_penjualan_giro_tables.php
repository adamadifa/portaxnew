<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('marketing_penjualan_giro', function (Blueprint $table) {
            $table->char('kode_giro', 10)->primary();
            $table->date('tanggal');
            $table->string('no_giro');
            $table->char('kode_pelanggan', 13)->index();
            $table->char('kode_salesman', 7)->index();
            $table->string('bank_pengirim');
            $table->date('jatuh_tempo');
            $table->char('status', 1)->default('0');
            $table->date('tanggal_ditolak')->nullable();
            $table->string('keterangan')->nullable();
            $table->char('penggantian', 1)->nullable();
            $table->smallInteger('omset_bulan')->nullable();
            $table->char('omset_tahun', 4)->nullable();
            $table->timestamps();
        });

        Schema::create('marketing_penjualan_giro_detail', function (Blueprint $table) {
            $table->char('kode_giro', 10)->index();
            $table->char('no_faktur', 13)->index();
            $table->integer('jumlah');
            $table->smallInteger('print_giro')->default(0);
            $table->timestamps();

            $table->foreign('kode_giro')
                ->references('kode_giro')
                ->on('marketing_penjualan_giro')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreign('no_faktur')
                ->references('no_faktur')
                ->on('marketing_penjualan')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });

        Schema::create('marketing_penjualan_historibayar_giro', function (Blueprint $table) {
            $table->char('no_bukti', 14)->primary();
            $table->char('kode_giro', 10)->index();
            $table->char('giro_to_cash', 1)->default('0');
            $table->timestamps();

            $table->foreign('no_bukti')
                ->references('no_bukti')
                ->on('marketing_penjualan_historibayar')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreign('kode_giro')
                ->references('kode_giro')
                ->on('marketing_penjualan_giro')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('marketing_penjualan_historibayar_giro');
        Schema::dropIfExists('marketing_penjualan_giro_detail');
        Schema::dropIfExists('marketing_penjualan_giro');
    }
};
