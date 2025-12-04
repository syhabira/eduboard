<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('siswas', function (Blueprint $table) {
            if (!Schema::hasColumn('siswas', 'foto_path')) {
                $table->string('foto_path')->nullable()->after('tahun_ajar_id');
            }
        });

        Schema::table('jurusans', function (Blueprint $table) {
            if (! $this->hasIndex('jurusans', 'jurusans_kode_jurusan_unique')) {
                $table->unique('kode_jurusan', 'jurusans_kode_jurusan_unique');
            }
        });

        Schema::table('tahun_ajars', function (Blueprint $table) {
            if (! $this->hasIndex('tahun_ajars', 'tahun_ajars_kode_tahun_unique')) {
                $table->unique('kode_tahun', 'tahun_ajars_kode_tahun_unique');
            }
        });
    }

    public function down(): void
    {
        Schema::table('siswas', function (Blueprint $table) {
            if (Schema::hasColumn('siswas', 'foto_path')) {
                $table->dropColumn('foto_path');
            }
        });

        Schema::table('jurusans', function (Blueprint $table) {
            if ($this->hasIndex('jurusans', 'jurusans_kode_jurusan_unique')) {
                $table->dropUnique('jurusans_kode_jurusan_unique');
            }
        });

        Schema::table('tahun_ajars', function (Blueprint $table) {
            if ($this->hasIndex('tahun_ajars', 'tahun_ajars_kode_tahun_unique')) {
                $table->dropUnique('tahun_ajars_kode_tahun_unique');
            }
        });
    }

    private function hasIndex(string $table, string $index): bool
    {
        $driver = DB::getDriverName();

        if ($driver === 'sqlite') {
            return collect(DB::select("PRAGMA index_list('$table')"))
                ->pluck('name')
                ->contains($index);
        }

        if ($driver === 'mysql') {
            $database = DB::getDatabaseName();
            return ! empty(DB::select(
                'SELECT 1 FROM information_schema.statistics WHERE table_schema = ? AND table_name = ? AND index_name = ? LIMIT 1',
                [$database, $table, $index]
            ));
        }

        if ($driver === 'pgsql') {
            return ! empty(DB::select(
                "SELECT 1 FROM pg_indexes WHERE tablename = ? AND indexname = ? LIMIT 1",
                [$table, $index]
            ));
        }

        return false;
    }
};
