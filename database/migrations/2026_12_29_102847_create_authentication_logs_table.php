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
        Schema::create('authentication_logs', function (Blueprint $table) {

            $table->id();

            // Associated user, when identified
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Authentication event
            $table->string('guard', 20);
            $table->string('event', 50);
            $table->string('outcome', 20);
            $table->string('reason_code', 100)->nullable();

            // Protected login identifier
            $table->string('identifier_type', 20)->nullable();
            $table->char('identifier_hash', 64)->nullable();

            // Request information
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 512)->nullable();
            $table->uuid('request_id')->nullable();

            // Event timestamp
            $table->timestamp('created_at')->useCurrent();

            // Security monitoring and historical lookups
            $table->index(['user_id', 'created_at']);
            $table->index(['identifier_hash', 'created_at']);
            $table->index(['event', 'outcome', 'created_at']);
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('authentication_logs');
    }
};