<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kliens', function (Blueprint $table) {
            $table->string('jenis_layanan')->nullable()->after('email');
        });
    }

    public function down(): void
    {
        Schema::table('kliens', function (Blueprint $table) {
            $table->dropColumn('jenis_layanan');
        });
    }
};