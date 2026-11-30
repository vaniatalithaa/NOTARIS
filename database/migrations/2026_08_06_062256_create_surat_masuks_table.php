<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surat_masuks', function (Blueprint $table) {

            // Data surat masuk baru
            $table->date('tanggal_berkas')->nullable();
            $table->string('nama_pemohon')->nullable();
            $table->string('data_berkas')->nullable();
            $table->string('diperoleh_dari')->nullable();
            $table->string('proses')->nullable();

            // Data keuangan
            $table->decimal('dana_masuk', 15, 2)->nullable();
            $table->decimal('dana_keluar', 15, 2)->nullable();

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
                'keterangan',
            ]);
        });
    }
};