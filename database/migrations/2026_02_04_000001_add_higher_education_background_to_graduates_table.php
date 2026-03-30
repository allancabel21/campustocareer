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
            $table->string('college_school')->nullable()->after('seniorhigh_year');
            $table->string('college_year')->nullable()->after('college_school');
            $table->string('masteral_school')->nullable()->after('college_year');
            $table->string('masteral_year')->nullable()->after('masteral_school');
            $table->string('doctoral_school')->nullable()->after('masteral_year');
            $table->string('doctoral_year')->nullable()->after('doctoral_school');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('graduates', function (Blueprint $table) {
            $table->dropColumn([
                'college_school',
                'college_year',
                'masteral_school',
                'masteral_year',
                'doctoral_school',
                'doctoral_year',
            ]);
        });
    }
};

