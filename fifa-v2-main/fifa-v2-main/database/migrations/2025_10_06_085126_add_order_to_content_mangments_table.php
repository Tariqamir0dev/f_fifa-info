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
        Schema::table('content_mangments', function (Blueprint $table) {
            $table->integer('order')->default(0)->after('status');
            $table->string('type')->default('content')->after('order');
            $table->boolean('is_active')->default(true)->after('type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('content_mangments', function (Blueprint $table) {
            $table->dropColumn(['order', 'type', 'is_active']);
        });
    }
};
