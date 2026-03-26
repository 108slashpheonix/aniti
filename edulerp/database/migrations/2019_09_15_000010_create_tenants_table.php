<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTenantsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->string('id')->primary(); // school slug: 'greenwood'
            $table->string('name'); // 'Greenwood High School'
            $table->string('plan')->default('starter');
            $table->string('status')->default('active'); // active/suspended/trial
            $table->timestamp('trial_ends_at')->nullable();
            $table->json('data')->nullable(); // Important for Stancl/Tenancy
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
}
