<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->enum('level', ['Pemula', 'Menengah', 'Lanjut'])->default('Pemula');
        });

        DB::table('courses')->whereIn('slug', [
            'pengembangan-web-laravel-fullstack',
            'frontend-tailwind-alpine',
            'pengujian-aplikasi-quality-assurance',
        ])->update(['level' => 'Menengah']);

        DB::table('courses')->where('slug', 'basis-data-mysql-optimasi-query')
            ->update(['level' => 'Lanjut']);
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn('level');
        });
    }
};
