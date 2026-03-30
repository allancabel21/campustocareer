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
            // Use very small columns to avoid hitting MySQL row-size limits.
            // Also guard with hasColumn so the migration is idempotent even if some columns already exist.
            if (!Schema::hasColumn('graduates', 'elementary_year_start')) {
                $table->string('elementary_year_start', 4)->nullable()->after('elementary_year');
            }
            if (!Schema::hasColumn('graduates', 'highschool_year_start')) {
                $table->string('highschool_year_start', 4)->nullable()->after('highschool_year');
            }
            if (!Schema::hasColumn('graduates', 'seniorhigh_year_start')) {
                $table->string('seniorhigh_year_start', 4)->nullable()->after('seniorhigh_year');
            }
            if (!Schema::hasColumn('graduates', 'college_year_start')) {
                $table->string('college_year_start', 4)->nullable()->after('college_year');
            }
            if (!Schema::hasColumn('graduates', 'masteral_year_start')) {
                $table->string('masteral_year_start', 4)->nullable()->after('masteral_year');
            }
            if (!Schema::hasColumn('graduates', 'doctoral_year_start')) {
                $table->string('doctoral_year_start', 4)->nullable()->after('doctoral_year');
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
                'elementary_year_start',
                'highschool_year_start',
                'seniorhigh_year_start',
                'college_year_start',
                'masteral_year_start',
                'doctoral_year_start',
            ]);
        });
    }
};

