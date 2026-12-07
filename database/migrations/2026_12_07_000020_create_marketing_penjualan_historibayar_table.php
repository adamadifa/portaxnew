<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('marketing_penjualan_historibayar', function (Blueprint $table) {
            $table->char('no_bukti', 14)->primary();
            $table->char('no_faktur', 13)->index();
            $table->date('tanggal')->index();
            $table->char('jenis_bayar', 2);
            $table->integer('jumlah');
            $table->char('voucher', 1)->default('0');
            $table->char('jenis_voucher', 1)->default('0');
            $table->char('kode_salesman', 7)->index();
            $table->char('kode_lhp', 12)->nullable();
            $table->char('print_tagihan', 1)->default('0');
            $table->unsignedBigInteger('id_user');
            $table->text('keterangan')->nullable();
            $table->smallInteger('voucher_reward')->default(0);
            $table->char('kode_akun', 6)->default('1-1401');
            $table->timestamps();

            $table->foreign('no_faktur')
                ->references('no_faktur')
                ->on('marketing_penjualan')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('marketing_penjualan_historibayar');
    }
};
