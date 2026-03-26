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
        Schema::create('staff', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('employee_id')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('designation');
            $table->string('department')->nullable();
            $table->date('date_of_joining');
            $table->date('date_of_birth');
            $table->string('gender');
            $table->string('phone');
            $table->string('email')->unique();
            $table->string('employment_type')->default('permanent');
            $table->string('status')->default('active');
            $table->uuid('user_id')->nullable();
            $table->json('bank_details')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('leave_types', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->integer('days_per_year');
            $table->boolean('carry_forward')->default(false);
            $table->timestamps();
        });

        Schema::create('staff_leave_applications', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('staff_id');
            $table->foreignId('leave_type_id')->constrained();
            $table->date('from_date');
            $table->date('to_date');
            $table->decimal('number_of_days', 4, 1);
            $table->text('reason');
            $table->string('status')->default('pending');
            $table->uuid('approved_by')->nullable();
            $table->timestamps();
        });

        Schema::create('payslips', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('staff_id');
            $table->decimal('gross_salary', 10, 2);
            $table->decimal('total_deductions', 10, 2);
            $table->decimal('net_salary', 10, 2);
            $table->json('earnings_breakdown');
            $table->json('deductions_breakdown');
            $table->decimal('days_worked', 5, 1);
            $table->string('payment_status')->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff_hr_tables');
    }
};
