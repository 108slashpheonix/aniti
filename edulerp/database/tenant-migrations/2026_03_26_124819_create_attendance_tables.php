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
        Schema::create('attendances', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('student_id');
            $table->foreignId('section_id')->constrained();
            $table->date('date');
            $table->string('status');
            $table->string('method')->default('manual');
            $table->uuid('marked_by');
            $table->text('remarks')->nullable();
            $table->unique(['student_id','date']);
            $table->timestamps();
        });

        Schema::create('leave_applications', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('student_id');
            $table->date('from_date');
            $table->date('to_date');
            $table->string('reason');
            $table->string('status')->default('pending');
            $table->uuid('approved_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_tables');
    }
};
