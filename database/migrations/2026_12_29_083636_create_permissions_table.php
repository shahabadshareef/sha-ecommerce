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
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();

            // Permission identity
            $table->string('scope', 20);
            $table->string('code', 100);
            $table->string('name', 150);
            $table->text('description')->nullable();

            // Permission availability
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            // Unique permission code within each scope
            $table->unique(['scope', 'code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permissions');
    }
};