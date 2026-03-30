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
        if (!Schema::hasColumn('graduates', 'college_institution')) {
            $table->string('college_institution', 100)->nullable()->after('college_units');
        }
        if (!Schema::hasColumn('graduates', 'masteral_institution')) {
            $table->string('masteral_institution', 100)->nullable()->after('masteral_units');
        }
        if (!Schema::hasColumn('graduates', 'doctoral_institution')) {
            // Use TEXT so it doesn't count against the 65,535‑byte row-size limit
            $table->text('doctoral_institution')->nullable()->after('doctoral_units');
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
                'college_institution',
                'masteral_institution',
                'doctoral_institution',
            ]);
        });
    }
};

