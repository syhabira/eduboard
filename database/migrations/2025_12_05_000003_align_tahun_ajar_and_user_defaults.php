<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Pastikan seluruh user memiliki role dan default ke admin sesuai brief
        DB::table('users')
            ->where(function ($query) {
                $query->whereNull('role')
                    ->orWhere('role', '')
                    ->orWhere('role', '!=', 'admin');
            })
            ->update(['role' => 'admin']);
    }

    public function down(): void
    {
    }
};
