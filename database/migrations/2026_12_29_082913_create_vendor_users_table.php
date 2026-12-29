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
        Schema::create('vendor_users', function (Blueprint $table) {
            $table->id();

            // Vendor relationship
            $table->foreignId('vendor_id')
                ->constrained('vendors')
                ->restrictOnDelete();

            // Central user identity
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Vendor-specific role
            $table->foreignId('role_id')
                ->constrained('roles')
                ->restrictOnDelete();

            // Membership status
            $table->string('status', 20)->default('pending');

            // Membership creation and approval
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

            // Prevent duplicate vendor memberships
            $table->unique(['vendor_id', 'user_id']);

            // Optimize user membership lookups
            $table->index(['user_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendor_users');
    }
};