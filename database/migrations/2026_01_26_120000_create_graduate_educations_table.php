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
        Schema::create('graduate_educations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('graduate_id')->constrained('graduates')->cascadeOnDelete();
            $table->string('level'); // Elementary, High School, Senior High School, Vocational, College, Master's, Ph.D., etc.
            $table->string('school_name');
            $table->string('degree_course')->nullable();
            $table->string('units_earned')->nullable();
            $table->string('year_from')->nullable();
            $table->string('year_to')->nullable();
            $table->text('honors_received')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('graduate_educations');
    }
};
