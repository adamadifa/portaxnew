<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supplier_marketing', function (Blueprint $table) {
            $table->char('kode_supplier', 6)->primary();
            $table->string('nama_supplier', 100);
            $table->string('contact_person', 100)->nullable();
            $table->string('no_hp_supplier', 100)->nullable();
            $table->string('alamat_supplier', 255)->nullable();
            $table->string('email_supplier', 255)->nullable();
            $table->string('no_rekening_supplier', 30)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supplier_marketing');
    }
};
