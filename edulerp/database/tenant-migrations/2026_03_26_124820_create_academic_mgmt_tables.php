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
        Schema::create('timetables', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('section_id')->constrained();
            $table->foreignId('academic_year_id')->constrained();
            $table->string('day_of_week'); // 'Monday','Tuesday'...
            $table->tinyInteger('period_number');
            $table->time('start_time');
            $table->time('end_time');
            $table->foreignId('subject_id')->nullable()->constrained();
            $table->uuid('teacher_id')->nullable();
            $table->string('room')->nullable();
            $table->string('type')->default('regular');
            $table->timestamps();
        });

        Schema::create('exams', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name'); // 'Unit Test 1','Mid-Term','Annual'
            $table->string('type'); // 'internal','board','online'
            $table->foreignId('academic_year_id')->constrained();
            $table->foreignId('grade_id')->constrained();
            $table->date('start_date');
            $table->date('end_date');
            $table->string('status')->default('upcoming');
            $table->timestamps();
        });

        Schema::create('exam_marks', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('exam_id')->constrained(); // Guide had exam_schedule_id, but exams table exists
            $table->uuid('student_id');
            $table->decimal('marks_obtained', 5, 2)->nullable();
            $table->boolean('is_absent')->default(false);
            $table->string('grade_letter')->nullable(); // 'A+','A','B+'
            $table->uuid('entered_by');
            $table->unique(['exam_id','student_id']);
            $table->timestamps();
        });

        Schema::create('homeworks', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title');
            $table->text('description');
            $table->foreignId('subject_id')->constrained();
            $table->foreignId('section_id')->constrained();
            $table->uuid('teacher_id');
            $table->date('due_date');
            $table->integer('max_marks')->nullable();
            $table->json('attachments')->nullable();
            $table->timestamps();
        });

        Schema::create('homework_submissions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('homework_id')->constrained();
            $table->uuid('student_id');
            $table->text('submission_text')->nullable();
            $table->json('submitted_files')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->string('status')->default('pending');
            $table->decimal('marks_obtained', 5, 2)->nullable();
            $table->text('teacher_feedback')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('academic_mgmt_tables');
    }
};
