<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tahun_ajars', function (Blueprint $table) {
            if (! Schema::hasColumn('tahun_ajars', 'is_active')) {
                $table->boolean('is_active')->default(false)->after('nama_tahun');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tahun_ajars', function (Blueprint $table) {
            if (Schema::hasColumn('tahun_ajars', 'is_active')) {
                $table->dropColumn('is_active');
            }
        });
    }
};
