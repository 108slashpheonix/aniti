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
        Schema::create('notifications_log', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('type'); // 'sms','email','push','whatsapp'
            $table->string('recipient_phone')->nullable();
            $table->string('recipient_email')->nullable();
            $table->uuid('recipient_user_id')->nullable();
            $table->string('subject')->nullable();
            $table->text('message');
            $table->string('status')->default('queued');
            $table->string('provider')->nullable();
            $table->text('failure_reason')->nullable();
            $table->timestamps();
        });

        Schema::create('circulars', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title');
            $table->text('content');
            $table->json('attachments')->nullable();
            $table->string('target_audience');
            $table->boolean('requires_acknowledgement')->default(false);
            $table->uuid('created_by');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comm_hub_tables');
    }
};
