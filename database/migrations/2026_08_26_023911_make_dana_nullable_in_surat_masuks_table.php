<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surat_masuks', function (Blueprint $table) {

            $table->decimal('dana_masuk', 15, 2)
                ->nullable()
                ->change();

            $table->decimal('dana_keluar', 15, 2)
                ->nullable()
                ->change();

        });
    }

    public function down(): void
    {
        Schema::table('surat_masuks', function (Blueprint $table) {

            $table->decimal('dana_masuk', 15, 2)
                ->nullable(false)
                ->change();

            $table->decimal('dana_keluar', 15, 2)
                ->nullable(false)
                ->change();

        });
    }
};