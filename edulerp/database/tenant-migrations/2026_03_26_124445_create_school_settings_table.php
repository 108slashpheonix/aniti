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
        Schema::create('school_settings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('school_name');
            $table->string('affiliation_board')->nullable(); // 'CBSE','ICSE','State'
            $table->string('address');
            $table->string('city');
            $table->string('country')->default('IN');
            $table->string('phone');
            $table->string('email');
            $table->string('logo_path')->nullable();
            $table->string('timezone')->default('Asia/Kolkata');
            $table->string('currency')->default('INR');
            $table->string('language')->default('en');
            $table->json('working_days'); // ["Mon","Tue","Wed","Thu","Fri"]
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('school_settings');
    }
};
