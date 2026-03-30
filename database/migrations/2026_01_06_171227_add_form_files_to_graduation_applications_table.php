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
        Schema::table('graduation_applications', function (Blueprint $table) {
            $table->string('form_template_path')->nullable()->after('notes');
            $table->string('filled_form_path')->nullable()->after('form_template_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('graduation_applications', function (Blueprint $table) {
            $table->dropColumn(['form_template_path', 'filled_form_path']);
        });
    }
};
