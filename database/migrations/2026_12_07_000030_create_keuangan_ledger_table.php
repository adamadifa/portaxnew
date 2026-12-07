<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keuangan_ledger', function (Blueprint $table) {
            $table->char('no_bukti', 12)->primary();
            $table->date('tanggal');
            $table->string('pelanggan')->nullable();
            $table->char('kode_bank', 5)->index();
            $table->char('kode_akun', 6)->nullable()->index();
            $table->text('keterangan')->nullable();
            $table->bigInteger('jumlah');
            $table->string('debet_kredit');
            $table->char('kode_peruntukan', 2)->nullable();
            $table->string('keterangan_peruntukan')->nullable();
            $table->tinyInteger('is_sync')->default(0);
            $table->timestamps();

            $table->foreign('kode_bank')
                ->references('kode_bank')
                ->on('bank')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keuangan_ledger');
    }
};
