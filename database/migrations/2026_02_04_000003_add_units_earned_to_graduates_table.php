<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('graduates', function (Blueprint $table) {
            // Very small columns; we only expect a small number like "120"
            if (!Schema::hasColumn('graduates', 'college_units')) {
                $table->string('college_units', 6)->nullable()->after('college_year_start');
            }
            if (!Schema::hasColumn('graduates', 'masteral_units')) {
                $table->string('masteral_units', 6)->nullable()->after('masteral_year_start');
            }
            if (!Schema::hasColumn('graduates', 'doctoral_units')) {
                $table->string('doctoral_units', 6)->nullable()->after('doctoral_year_start');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('graduates', function (Blueprint $table) {
            $table->dropColumn([
                'college_units',
                'masteral_units',
                'doctoral_units',
            ]);
        });
    }
};

