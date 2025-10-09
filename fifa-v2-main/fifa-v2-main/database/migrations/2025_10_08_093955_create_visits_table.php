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
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->string('visitor_hash', 64)->index(); // Anonymous visitor identifier
            $table->string('session_id', 100)->nullable()->index();
            $table->string('path', 500)->index();
            $table->string('method', 10)->default('GET');
            $table->string('device_type', 20)->nullable()->index(); // mobile, desktop, tablet
            $table->string('os', 50)->nullable()->index();
            $table->string('browser', 50)->nullable()->index();
            $table->string('referrer', 500)->nullable();
            $table->string('country_code', 10)->nullable();
            $table->string('ip_hash', 64)->nullable()->index(); // Hashed IP for privacy
            $table->text('user_agent')->nullable();
            $table->boolean('is_bot')->default(false)->index();
            $table->integer('duration')->nullable(); // Session duration in seconds
            $table->timestamp('visited_at')->index();
            $table->timestamps();
            
            // Indexes for performance
            $table->index(['visited_at', 'device_type']);
            $table->index(['visited_at', 'os']);
            $table->index(['visited_at', 'browser']);
            $table->index(['visited_at', 'is_bot']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};
