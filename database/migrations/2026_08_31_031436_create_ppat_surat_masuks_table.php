<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ppat_surat_masuks', function (Blueprint $table) {
            $table->id();

            $table->date('tanggal_berkas')->nullable();

            $table->string('nama_pemohon')->nullable();

            $table->text('data_berkas')->nullable();

            $table->string('diperoleh_dari')->nullable();

            $table->string('proses')->nullable();

            $table->decimal('dana_masuk', 15, 2)->default(0);

            $table->decimal('dana_keluar', 15, 2)->default(0);

            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ppat_surat_masuks');
    }
};