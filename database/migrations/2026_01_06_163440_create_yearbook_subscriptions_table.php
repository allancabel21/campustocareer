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
        Schema::create('yearbook_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('graduate_id')->constrained()->onDelete('cascade');
            $table->decimal('amount', 10, 2);
            $table->enum('payment_method', ['gcash', 'paymaya', 'bank_transfer', 'cash', 'other'])->nullable();
            $table->string('payment_reference')->nullable();
            $table->string('payment_proof')->nullable();
            $table->enum('status', ['pending', 'paid', 'verified', 'cancelled'])->default('pending');
            $table->date('subscription_date');
            $table->integer('yearbook_year')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('payment_date')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->onDelete('set null');
            
            // Personal Information
            $table->string('full_name')->nullable();
            $table->string('student_id', 50)->nullable();
            $table->string('course_degree')->nullable();
            $table->integer('batch_year')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->string('contact_number', 20)->nullable();
            $table->string('email_address')->nullable();
            $table->text('address')->nullable();
            
            // Professional Information
            $table->string('current_occupation')->nullable();
            $table->string('company_organization')->nullable();
            $table->string('position_job_title')->nullable();
            $table->string('industry')->nullable();
            $table->text('work_address')->nullable();
            $table->string('years_experience', 20)->nullable();
            
            // Additional Details
            $table->text('skills_expertise')->nullable();
            $table->text('achievements_awards')->nullable();
            $table->text('subscription_reason')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('yearbook_subscriptions');
    }
};
