<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ppat_kliens', function (Blueprint $table) {

            $table->id();

            $table->date('tanggal')->nullable();

            $table->string('nama');

            $table->string('nik')->nullable();

            $table->string('alamat')->nullable();

            $table->string('telepon')->nullable();

            $table->string('email')->nullable();

            $table->string('jenis_layanan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ppat_kliens');
    }
};