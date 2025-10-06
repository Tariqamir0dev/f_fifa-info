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
        Schema::table('company_sections', function (Blueprint $table) {
            // Add whatsapp_phone field
            $table->string('whatsapp_phone')->nullable()->after('contact_number');
            
            // Make contact_number nullable
            $table->string('contact_number')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('company_sections', function (Blueprint $table) {
            // Remove whatsapp_phone field
            $table->dropColumn('whatsapp_phone');
            
            // Make contact_number required again
            $table->string('contact_number')->nullable(false)->change();
        });
    }
};
