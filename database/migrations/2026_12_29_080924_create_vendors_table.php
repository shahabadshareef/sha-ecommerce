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
        Schema::create('vendors', function (Blueprint $table) {
            $table->id();

            // Business identity
            $table->string('vendor_code', 30)->unique();
            $table->string('business_name', 150);
            $table->string('legal_name', 255)->nullable();

            // Business contact information
            $table->string('business_email', 255)->nullable();
            $table->string('business_phone', 16)->nullable();

            // Registration and operational status
            $table->string('registration_status', 20)
                ->default('pending');

            $table->string('status', 20)
                ->default('inactive');

            // Registration audit
            $table->foreignId('created_by_user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('reviewed_by_user_id')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('reviewed_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('activated_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendors');
    }
};