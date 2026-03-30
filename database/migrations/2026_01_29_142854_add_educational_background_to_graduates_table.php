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
            $table->string('elementary_school')->nullable()->after('education_level');
            $table->string('elementary_year')->nullable()->after('elementary_school');
            $table->string('highschool_school')->nullable()->after('elementary_year');
            $table->string('highschool_year')->nullable()->after('highschool_school');
            $table->string('seniorhigh_school')->nullable()->after('highschool_year');
            $table->string('seniorhigh_year')->nullable()->after('seniorhigh_school');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('graduates', function (Blueprint $table) {
            $table->dropColumn([
                'elementary_school',
                'elementary_year',
                'highschool_school',
                'highschool_year',
                'seniorhigh_school',
                'seniorhigh_year'
            ]);
        });
    }
};
