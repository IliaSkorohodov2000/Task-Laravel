<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('action_logs', function (Blueprint $table) {
            $table->id();
            $table->integer('account_id')->nullable();
            $table->integer('service_id')->nullable();
            $table->string('action');
            $table->string('service');
            $table->string('service_name');
            $table->string('host')->nullable();
            $table->text('message');
            $table->string('result')->nullable();
            $table->string('level')->default('info');
            $table->enum('type', ['log', 'store', 'change', 'delete'])->default('log');
            $table->json('logs')->nullable();
            $table->json('data')->nullable();
            $table->integer('user_id')->nullable();
            $table->string('ip_address')->nullable();
            $table->integer('duration')->default(0);
            $table->timestamps();

            $table->index(['service', 'service_name']);
            $table->index('type');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('action_logs');
    }
};
