<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surat_masuks', function (Blueprint $table) {

            // Tanggal berkas
            $table->date('tanggal_berkas')->nullable();

            // Nama pemohon
            $table->string('nama_pemohon')->nullable();

            // Data berkas
            $table->text('data_berkas')->nullable();

            // Diperoleh dari
            $table->string('diperoleh_dari')->nullable();

            // Proses
            $table->string('proses')->nullable();

            // Dana masuk
            $table->decimal('dana_masuk', 15, 2)
                  ->default(0);

            // Dana keluar
            $table->decimal('dana_keluar', 15, 2)
                  ->default(0);

            // Keterangan
            $table->text('keterangan')->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('surat_masuks', function (Blueprint $table) {

            $table->dropColumn([
                'tanggal_berkas',
                'nama_pemohon',
                'data_berkas',
                'diperoleh_dari',
                'proses',
                'dana_masuk',
                'dana_keluar',
                'keterangan'
            ]);

        });
    }
};