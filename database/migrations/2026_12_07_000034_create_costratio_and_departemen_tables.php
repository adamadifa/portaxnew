<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('hrd_departemen')) {
            Schema::create('hrd_departemen', function (Blueprint $table) {
                $table->char('kode_dept', 3)->primary();
                $table->string('nama_dept', 30);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('accounting_costratio')) {
            Schema::create('accounting_costratio', function (Blueprint $table) {
                $table->char('kode_cr', 10)->primary();
                $table->date('tanggal');
                $table->char('kode_akun', 6)->index();
                $table->string('keterangan', 255);
                $table->char('kode_cabang', 3)->index();
                $table->smallInteger('kode_sumber')->index();
                $table->integer('jumlah');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('keuangan_kaskecil_costratio')) {
            Schema::create('keuangan_kaskecil_costratio', function (Blueprint $table) {
                $table->char('kode_cr', 10)->index();
                $table->unsignedBigInteger('id')->index();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('keuangan_ledger_costratio')) {
            Schema::create('keuangan_ledger_costratio', function (Blueprint $table) {
                $table->char('no_bukti', 12)->index();
                $table->char('kode_cr', 10)->index();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('accounting_jurnalumum_costratio')) {
            Schema::create('accounting_jurnalumum_costratio', function (Blueprint $table) {
                $table->char('kode_ju', 9)->index();
                $table->char('kode_cr', 10)->index();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('accounting_jurnalumum_costratio');
        Schema::dropIfExists('keuangan_ledger_costratio');
        Schema::dropIfExists('keuangan_kaskecil_costratio');
        Schema::dropIfExists('accounting_costratio');
        Schema::dropIfExists('hrd_departemen');
    }
};
