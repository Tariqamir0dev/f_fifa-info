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
        Schema::create('social_media', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // اسم المنصة (مثل: فيسبوك، تويتر، إنستغرام)
            $table->string('icon'); // أيقونة المنصة (SVG أو class name)
            $table->string('url'); // رابط المنصة
            $table->string('color')->default('#3b82f6'); // لون المنصة
            $table->boolean('is_active')->default(true); // حالة المنصة (نشط/غير نشط)
            $table->integer('order')->default(0); // ترتيب المنصة
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('social_media');
    }
};
