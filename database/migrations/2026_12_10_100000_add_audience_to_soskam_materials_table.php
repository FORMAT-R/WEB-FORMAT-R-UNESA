<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tab Info Kampus tempat materi tampil: 'kampus' atau 'soskam'.
        Schema::table('soskam_materials', function (Blueprint $table) {
            $table->string('audience', 20)->default('kampus')->after('category');
        });

        // Materi utama (slide TOT) yang sudah ada milik tab Soskam.
        DB::table('soskam_materials')->where('is_main', true)->update(['audience' => 'soskam']);
    }

    public function down(): void
    {
        Schema::table('soskam_materials', function (Blueprint $table) {
            $table->dropColumn('audience');
        });
    }
};
