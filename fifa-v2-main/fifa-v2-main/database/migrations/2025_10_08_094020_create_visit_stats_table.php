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
        Schema::create('visit_stats', function (Blueprint $table) {
            $table->id();
            $table->date('stat_date')->index();
            $table->integer('stat_hour')->nullable(); // NULL = daily, 0-23 = hourly
            $table->string('metric_type', 50)->index(); // device, os, browser, page
            $table->string('metric_value', 100); // Chrome, iOS, /home, etc
            $table->integer('visits_count')->default(0);
            $table->integer('unique_visitors')->default(0);
            $table->timestamps();
            
            // Unique constraint للتجميع
            $table->unique(['stat_date', 'stat_hour', 'metric_type', 'metric_value'], 'unique_stat');
            
            // Indexes للأداء
            $table->index(['stat_date', 'metric_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visit_stats');
    }
};
