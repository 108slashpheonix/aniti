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
        Schema::create('grades', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name'); // 'Grade 1', 'Class 10'
            $table->integer('order_sequence');
            $table->timestamps();
        });

        Schema::create('sections', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name'); // 'A', 'B', 'C'
            $table->foreignId('grade_id')->constrained();
            $table->integer('capacity')->default(40);
            $table->uuid('class_teacher_id')->nullable();
            $table->timestamps();
        });

        Schema::create('subjects', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name'); // 'Mathematics', 'English'
            $table->string('code')->nullable();
            $table->string('type')->default('theory'); // 'theory','practical'
            $table->integer('max_marks')->default(100);
            $table->integer('pass_marks')->default(35);
            $table->timestamps();
        });

        Schema::create('grade_subjects', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('grade_id')->constrained();
            $table->foreignId('subject_id')->constrained();
            $table->uuid('teacher_id')->nullable();
            $table->foreignId('academic_year_id')->constrained();
            $table->unique(['grade_id','subject_id','academic_year_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grade_subjects');
        Schema::dropIfExists('subjects');
        Schema::dropIfExists('sections');
        Schema::dropIfExists('grades');
    }
};
