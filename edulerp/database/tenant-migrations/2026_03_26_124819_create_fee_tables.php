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
        Schema::create('fee_heads', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name'); // 'Tuition Fee','Transport Fee','Lab Fee'
            $table->string('type')->default('regular');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('fee_structures', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('grade_id')->constrained();
            $table->foreignId('fee_head_id')->constrained();
            $table->foreignId('academic_year_id')->constrained();
            $table->string('term'); // 'annual','term1','term2','monthly'
            $table->decimal('amount', 10, 2);
            $table->date('due_date')->nullable();
            $table->decimal('late_fine_per_day', 8, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('fee_concessions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name'); // 'Sibling Discount','Merit Scholarship'
            $table->string('type'); // 'percentage','fixed'
            $table->decimal('value', 8, 2);
            $table->timestamps();
        });

        Schema::create('fee_invoices', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('invoice_number')->unique();
            $table->uuid('student_id');
            $table->foreignId('academic_year_id')->constrained();
            $table->decimal('total_amount', 10, 2);
            $table->decimal('paid_amount', 10, 2)->default(0);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('fine_amount', 10, 2)->default(0);
            $table->decimal('balance_amount', 10, 2);
            $table->string('status')->default('unpaid');
            $table->date('due_date');
            $table->timestamps();
        });

        Schema::create('fee_payments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('receipt_number')->unique();
            $table->uuid('invoice_id');
            $table->uuid('student_id');
            $table->decimal('amount', 10, 2);
            $table->string('payment_mode');
            $table->string('gateway_payment_id')->nullable();
            $table->string('status')->default('success');
            $table->uuid('collected_by');
            $table->date('payment_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fee_tables');
    }
};
