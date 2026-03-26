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
        Schema::create('certificate_templates', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('type'); // 'bonafide','tc','character','migration'
            $table->text('html_template'); // HTML with {{student_name}} merge tags
            $table->timestamps();
        });

        Schema::create('certificate_requests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('certificate_number')->unique();
            $table->uuid('student_id');
            $table->foreignId('template_id')->constrained('certificate_templates');
            $table->string('status')->default('pending');
            $table->string('qr_verification_code')->unique();
            $table->string('generated_file_path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificate_tables');
    }
};
