<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('perawatan', function (Blueprint $table) {
            $table->string('kategori', 50)->default('Lainnya')->after('nama');
            $table->unique('nama');
        });
    }

    public function down(): void
    {
        Schema::table('perawatan', function (Blueprint $table) {
            $table->dropUnique(['nama']);
            $table->dropColumn('kategori');
        });
    }
};