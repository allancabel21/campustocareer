<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alumni_activity_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumni_activity_id')->constrained('alumni_activities')->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamp('registered_at')->useCurrent();
            $table->boolean('attended')->nullable()->comment('null = not yet checked, true = attended, false = did not attend');
            $table->timestamps();
            $table->unique(['alumni_activity_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alumni_activity_registrations');
    }
};
