<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('marketing_penjualan', function (Blueprint $table) {
            $table->char('no_faktur', 13)->primary();
            $table->string('no_fak_new', 20)->nullable();
            $table->date('tanggal')->index();
            $table->char('kode_pelanggan', 13)->index();
            $table->char('kode_salesman', 7)->index();
            $table->char('kode_akun', 6)->default('1-1401');
            $table->char('kode_akun_potongan', 6)->default('4-2201');
            $table->char('kode_akun_penyesuaian', 6)->default('4-2202');
            $table->integer('potongan_aida')->default(0);
            $table->integer('potongan_swan')->default(0);
            $table->integer('potongan_stick')->default(0);
            $table->integer('potongan_sp')->default(0);
            $table->integer('potongan_sambal')->default(0);
            $table->integer('potongan')->default(0);
            $table->integer('potis_aida')->default(0);
            $table->integer('potis_swan')->default(0);
            $table->integer('potis_stick')->default(0);
            $table->integer('potongan_istimewa')->default(0);
            $table->integer('peny_aida')->default(0);
            $table->integer('peny_swan')->default(0);
            $table->integer('peny_stick')->default(0);
            $table->integer('penyesuaian')->default(0);
            $table->integer('ppn')->default(0);
            $table->char('jenis_transaksi', 1);
            $table->char('jenis_bayar', 2);
            $table->date('jatuh_tempo')->nullable();
            $table->char('status', 1)->default('0');
            $table->tinyInteger('status_pajak')->default(0);
            $table->string('routing', 255)->nullable();
            $table->string('signature', 255)->nullable();
            $table->date('tanggal_pelunasan')->nullable()->index();
            $table->integer('print')->default(0);
            $table->unsignedBigInteger('id_user');
            $table->string('keterangan', 255)->nullable();
            $table->char('status_batal', 1)->default('0');
            $table->char('lock_print', 1)->default('0');
            $table->char('kode_akun_ppn', 6)->default('24001');
            $table->timestamps();

            $table->foreign('kode_pelanggan')
                ->references('kode_pelanggan')
                ->on('pelanggan')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreign('kode_salesman')
                ->references('kode_salesman')
                ->on('salesman')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('marketing_penjualan');
    }
};
