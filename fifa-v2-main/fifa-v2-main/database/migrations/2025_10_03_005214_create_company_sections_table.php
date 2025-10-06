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
        Schema::create('company_sections', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // اسم القسم
            $table->text('description'); // وصف القسم
            $table->string('icon'); // أيقونة القسم (SVG أو class name)
            $table->string('contact_number'); // رقم التواصل
            $table->string('color')->default('#3b82f6'); // لون القسم
            $table->boolean('is_active')->default(true); // حالة القسم (نشط/غير نشط)
            $table->integer('order')->default(0); // ترتيب القسم
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_sections');
    }
};
