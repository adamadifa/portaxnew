<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gudang_cabang_jenis_mutasi', function (Blueprint $table) {
            $table->char('kode_jenis_mutasi', 2)->primary();
            $table->string('jenis_mutasi', 255);
            $table->char('kategori', 3);
            $table->smallInteger('order');
            $table->timestamps();
        });

        DB::table('gudang_cabang_jenis_mutasi')->insert([
            ['kode_jenis_mutasi' => 'TO', 'jenis_mutasi' => 'TRANSIT OUT', 'kategori' => 'CBG', 'order' => 1],
            ['kode_jenis_mutasi' => 'SJ', 'jenis_mutasi' => 'SURAT JALAN', 'kategori' => 'CBG', 'order' => 2],
            ['kode_jenis_mutasi' => 'RG', 'jenis_mutasi' => 'REJECT GUDANG', 'kategori' => 'CBG', 'order' => 3],
            ['kode_jenis_mutasi' => 'TI', 'jenis_mutasi' => 'TRANSIT IN', 'kategori' => 'CBG', 'order' => 4],
            ['kode_jenis_mutasi' => 'PJ', 'jenis_mutasi' => 'PENJUALAN', 'kategori' => 'DPB', 'order' => 5],
            ['kode_jenis_mutasi' => 'HK', 'jenis_mutasi' => 'HUTANG KIRIM', 'kategori' => 'DPB', 'order' => 6],
            ['kode_jenis_mutasi' => 'GB', 'jenis_mutasi' => 'GANTI BARANG', 'kategori' => 'DPB', 'order' => 7],
            ['kode_jenis_mutasi' => 'PT', 'jenis_mutasi' => 'PELUNASAN TTR', 'kategori' => 'DPB', 'order' => 7],
            ['kode_jenis_mutasi' => 'TR', 'jenis_mutasi' => 'TTR', 'kategori' => 'DPB', 'order' => 8],
            ['kode_jenis_mutasi' => 'KP', 'jenis_mutasi' => 'KIRIM PUSAT', 'kategori' => 'CBG', 'order' => 9],
            ['kode_jenis_mutasi' => 'PH', 'jenis_mutasi' => 'PELUNASAN HUTANG KIRIM', 'kategori' => 'DPB', 'order' => 10],
            ['kode_jenis_mutasi' => 'RT', 'jenis_mutasi' => 'RETUR', 'kategori' => 'DPB', 'order' => 11],
            ['kode_jenis_mutasi' => 'RM', 'jenis_mutasi' => 'REJECT MOBIL', 'kategori' => 'CBG', 'order' => 12],
            ['kode_jenis_mutasi' => 'RP', 'jenis_mutasi' => 'REJECT PASAR', 'kategori' => 'CBG', 'order' => 13],
            ['kode_jenis_mutasi' => 'PR', 'jenis_mutasi' => 'PROMOSI', 'kategori' => 'DPB', 'order' => 14],
            ['kode_jenis_mutasi' => 'PB', 'jenis_mutasi' => 'PENYESUAIAN BAD', 'kategori' => 'CBG', 'order' => 15],
            ['kode_jenis_mutasi' => 'PY', 'jenis_mutasi' => 'PENYESUAIAN GOOD', 'kategori' => 'CBG', 'order' => 16],
            ['kode_jenis_mutasi' => 'RK', 'jenis_mutasi' => 'REPACK', 'kategori' => 'CBG', 'order' => 17],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('gudang_cabang_jenis_mutasi');
    }
};
