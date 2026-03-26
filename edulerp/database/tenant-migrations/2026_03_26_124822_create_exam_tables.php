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
        Schema::create('question_banks', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->text('question_text');
            $table->string('question_type');
            $table->foreignId('subject_id')->constrained();
            $table->string('chapter')->nullable();
            $table->string('difficulty'); // 'easy','medium','hard'
            $table->integer('marks')->default(1);
            $table->json('options')->nullable();
            $table->text('correct_answer')->nullable();
            $table->timestamps();
        });

        Schema::create('exam_attempts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('online_exam_id')->constrained('exams'); // Explicit table name
            $table->uuid('student_id');
            $table->timestamp('started_at');
            $table->timestamp('submitted_at')->nullable();
            $table->integer('score')->nullable();
            $table->integer('tab_switch_count')->default(0);
            $table->string('status')->default('in_progress');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_tables');
    }
};
