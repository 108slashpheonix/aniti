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
        Schema::create('students', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('admission_number')->unique();
            $table->string('roll_number')->nullable();
            $table->string('first_name');
            $table->string('last_name');
            $table->date('date_of_birth');
            $table->string('gender'); // 'male','female','other'
            $table->string('blood_group')->nullable();
            $table->string('nationality')->default('Indian');
            $table->string('category')->nullable(); // 'general','OBC','SC','ST'
            $table->string('photo_path')->nullable();
            $table->string('status')->default('active');
            $table->foreignId('current_section_id')->nullable()->constrained('sections');
            $table->foreignId('academic_year_id')->constrained();
            $table->date('admission_date');
            $table->json('custom_fields')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('student_parents', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('student_id');
            $table->string('relation'); // 'father','mother','guardian'
            $table->string('name');
            $table->string('phone')->unique();
            $table->string('email')->nullable();
            $table->string('occupation')->nullable();
            $table->uuid('user_id')->nullable(); // parent's login account
            $table->timestamps();
        });

        Schema::create('admission_applications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('application_number')->unique();
            $table->string('applicant_name');
            $table->date('date_of_birth');
            $table->string('gender');
            $table->foreignId('grade_id')->constrained();
            $table->foreignId('academic_year_id')->constrained();
            $table->string('status')->default('pending');
            $table->string('parent_name');
            $table->string('parent_phone');
            $table->string('parent_email');
            $table->json('documents')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admission_applications');
        Schema::dropIfExists('student_parents');
        Schema::dropIfExists('students');
    }
};
