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
            $table->enum('status', ['draft', 'active'])->default('draft')->after('service4');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('content_mangments', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
