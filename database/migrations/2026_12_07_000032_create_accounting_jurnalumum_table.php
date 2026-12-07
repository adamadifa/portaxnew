<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('accounting_jurnalumum')) {
            Schema::create('accounting_jurnalumum', function (Blueprint $table) {
                $table->char('kode_ju', 9)->primary();
                $table->date('tanggal')->nullable()->index();
                $table->string('keterangan', 255)->nullable();
                $table->double('jumlah', 18, 2)->nullable();
                $table->char('debet_kredit', 1)->nullable();
                $table->char('kode_akun', 6)->nullable()->index();
                $table->string('kode_akun_portax', 20)->nullable()->index();
                $table->char('kode_dept', 3)->nullable()->index();
                $table->char('kode_peruntukan', 2)->nullable();
                $table->char('kode_cabang', 3)->nullable()->index();
                $table->unsignedBigInteger('id_user')->nullable();
                $table->tinyInteger('is_sync')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('accounting_jurnalumum');
    }
};
