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
        Schema::create('roles', function (Blueprint $table) {
            $table->id();

            // Role identity
            $table->string('scope', 20);
            $table->string('code', 50);
            $table->string('name', 100);
            $table->text('description')->nullable();

            // Role availability
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            // Prevent duplicate role codes within the same scope
            $table->unique(['scope', 'code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};