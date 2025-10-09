@extends('admin.layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex items-center space-x-3 space-x-reverse mb-6">
        <a href="{{ route('company-sections.index') }}" 
           class="text-gray-600 hover:text-gray-900 flex items-center space-x-2 space-x-reverse">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            <span class="saudi-regular">العودة</span>
        </a>
    </div>

    <!-- Form -->
    <div class="fifa-form-container">
        <h1 class="fifa-form-title">إضافة قسم جديد</h1>
        <p class="fifa-form-subtitle">أضف قسم جديد للشركة</p>
        
        <form action="{{ route('company-sections.store') }}" method="POST">
            @csrf
            
            <div class="fifa-form-grid fifa-form-grid-2">
                <!-- Name -->
                <div class="fifa-form-group">
                    <label for="name" class="fifa-form-label required">اسم القسم</label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           value="{{ old('name') }}"
                           class="fifa-form-input"
                           placeholder="مثال: قسم المبيعات"
                           required>
                    @error('name')
                        <p class="fifa-form-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Contact Number -->
                <div class="fifa-form-group">
                    <label for="contact_number" class="fifa-form-label">رقم التواصل</label>
                    <input type="tel" 
                           id="contact_number" 
                           name="contact_number" 
                           value="{{ old('contact_number') }}"
                           class="fifa-form-input"
                           placeholder="مثال: 0501234567">
                    @error('contact_number')
                        <p class="fifa-form-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- WhatsApp Number -->
                <div class="fifa-form-group">
                    <label for="whatsapp_phone" class="fifa-form-label">رقم الواتساب</label>
                    <input type="tel" 
                           id="whatsapp_phone" 
                           name="whatsapp_phone" 
                           value="{{ old('whatsapp_phone') }}"
                           class="fifa-form-input"
                           placeholder="مثال: 0501234567">
                    @error('whatsapp_phone')
                        <p class="fifa-form-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- URL -->
                <div class="fifa-form-group">
                    <label for="url" class="fifa-form-label">رابط الموقع</label>
                    <input type="url" 
                           id="url" 
                           name="url" 
                           value="{{ old('url') }}"
                           class="fifa-form-input"
                           placeholder="مثال: https://example.com">
                    @error('url')
                        <p class="fifa-form-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- URL Button Text -->
                <div class="fifa-form-group">
                    <label for="url_button_text" class="fifa-form-label">نص زر الموقع</label>
                    <input type="text" 
                           id="url_button_text" 
                           name="url_button_text" 
                           value="{{ old('url_button_text') }}"
                           class="fifa-form-input"
                           placeholder="مثال: زيارة الموقع، اكتشف المزيد (اتركه فارغاً لعرض 'الموقع')">
                    <p class="text-sm text-gray-500 mt-1">سيظهر هذا النص على زر الموقع. إذا تركته فارغاً، سيظهر 'الموقع' افتراضياً.</p>
                    @error('url_button_text')
                        <p class="fifa-form-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Description -->
            <div class="fifa-form-group">
                <label for="description" class="fifa-form-label required">وصف القسم</label>
                <textarea id="description" 
                          name="description" 
                          rows="4"
                          class="fifa-form-textarea"
                          placeholder="وصف مختصر عن القسم ومسؤولياته..."
                          required>{{ old('description') }}</textarea>
                @error('description')
                    <p class="fifa-form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="fifa-form-grid fifa-form-grid-2">
                <!-- Icon -->
                <div class="fifa-form-group">
                    <label for="icon" class="fifa-form-label required">الأيقونة</label>
                    <select id="icon" 
                            name="icon" 
                            class="fifa-form-select"
                            required>
                        <option value="">اختر أيقونة</option>
                        <option value="sales" {{ old('icon') == 'sales' ? 'selected' : '' }}>المبيعات</option>
                        <option value="support" {{ old('icon') == 'support' ? 'selected' : '' }}>الدعم الفني</option>
                        <option value="technical" {{ old('icon') == 'technical' ? 'selected' : '' }}>التقني</option>
                        <option value="marketing" {{ old('icon') == 'marketing' ? 'selected' : '' }}>التسويق</option>
                        <option value="hr" {{ old('icon') == 'hr' ? 'selected' : '' }}>الموارد البشرية</option>
                        <option value="finance" {{ old('icon') == 'finance' ? 'selected' : '' }}>المالية</option>
                        <option value="operations" {{ old('icon') == 'operations' ? 'selected' : '' }}>العمليات</option>
                        <option value="quality" {{ old('icon') == 'quality' ? 'selected' : '' }}>الجودة</option>
                    </select>
                    @error('icon')
                        <p class="fifa-form-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Color -->
                <div class="fifa-form-group">
                    <label for="color" class="fifa-form-label required">لون القسم</label>
                    <div class="fifa-color-group">
                        <input type="color" 
                               id="color" 
                               name="color" 
                               value="{{ old('color', '#3b82f6') }}"
                               class="fifa-color-picker">
                        <input type="text" 
                               id="color_text" 
                               value="{{ old('color', '#3b82f6') }}"
                               class="fifa-color-text fifa-form-input"
                               placeholder="#3b82f6"
                               readonly>
                    </div>
                    @error('color')
                        <p class="fifa-form-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Order -->
                <div class="fifa-form-group">
                    <label for="order" class="fifa-form-label">ترتيب العرض</label>
                    <input type="number" 
                           id="order" 
                           name="order" 
                           value="{{ old('order', 0) }}"
                           min="0"
                           class="fifa-form-input"
                           placeholder="0">
                    @error('order')
                        <p class="fifa-form-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Is Active -->
                <div class="fifa-form-group">
                    <div class="fifa-checkbox-group">
                        <input type="checkbox" 
                               id="is_active" 
                               name="is_active" 
                               value="1"
                               {{ old('is_active', true) ? 'checked' : '' }}
                               class="fifa-checkbox">
                        <label for="is_active" class="fifa-checkbox-label">قسم نشط</label>
                    </div>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="fifa-form-actions">
                <a href="{{ route('company-sections.index') }}" class="fifa-btn fifa-btn-secondary">
                    إلغاء
                </a>
                <button type="submit" class="fifa-btn fifa-btn-primary">
                    إضافة القسم
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Color picker synchronization
    const colorPicker = document.getElementById('color');
    const colorText = document.getElementById('color_text');
    
    colorPicker.addEventListener('input', function() {
        colorText.value = this.value;
    });
    
    colorText.addEventListener('input', function() {
        if (/^#[0-9A-F]{6}$/i.test(this.value)) {
            colorPicker.value = this.value;
        }
    });
});
</script>
@endsection
