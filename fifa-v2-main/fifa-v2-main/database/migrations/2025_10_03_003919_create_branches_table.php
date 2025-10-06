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
        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // اسم الفرع
            $table->string('branch_number')->unique(); // رقم الفرع
            $table->text('location'); // موقع الفرع
            $table->string('phone')->nullable(); // رقم الهاتف
            $table->string('email')->nullable(); // البريد الإلكتروني
            $table->text('address')->nullable(); // العنوان التفصيلي
            $table->string('manager_name')->nullable(); // اسم المدير
            $table->string('manager_phone')->nullable(); // هاتف المدير
            $table->boolean('is_active')->default(true); // حالة الفرع (نشط/غير نشط)
            $table->integer('order')->default(0); // ترتيب الفرع
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('branches');
    }
};
