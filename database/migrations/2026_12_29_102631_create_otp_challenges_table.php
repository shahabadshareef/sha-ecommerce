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
        Schema::create('otp_challenges', function (Blueprint $table) {

            $table->uuid('id')->primary();

            // Existing user, if available
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->cascadeOnDelete();

            // OTP identity and purpose
            $table->string('phone', 16);
            $table->string('purpose', 50);

            // Secure OTP verification value
            $table->char('code_hash', 64);

            // Verification attempt management
            $table->unsignedSmallInteger('attempt_count')
                ->default(0);

            $table->unsignedSmallInteger('max_attempts')
                ->default(5);

            // OTP lifecycle
            $table->timestamp('expires_at');
            $table->timestamp('consumed_at')->nullable();
            $table->timestamp('invalidated_at')->nullable();

            $table->timestamps();

            // Optimize challenge lookups and expiry cleanup
            $table->index(['phone', 'purpose', 'created_at']);
            $table->index('expires_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('otp_challenges');
    }
};