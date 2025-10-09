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
    <div class="bg-white rounded-lg shadow p-6 form-container">
        <form action="{{ route('company-sections.update', $companySection) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 saudi-regular mb-2">
                        اسم القسم <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           value="{{ old('name', $companySection->name) }}"
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 saudi-regular @error('name') border-red-500 @enderror"
                           placeholder="مثال: قسم المبيعات"
                           required>
                    @error('name')
                        <p class="mt-1 text-sm text-red-600 saudi-regular">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Contact Number -->
                <div>
                    <label for="contact_number" class="block text-sm font-medium text-gray-700 saudi-regular mb-2">
                        رقم التواصل (اختياري)
                    </label>
                    <input type="tel" 
                           id="contact_number" 
                           name="contact_number" 
                           value="{{ old('contact_number', $companySection->contact_number) }}"
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 saudi-regular @error('contact_number') border-red-500 @enderror"
                           placeholder="مثال: 0501234567">
                    @error('contact_number')
                        <p class="mt-1 text-sm text-red-600 saudi-regular">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- WhatsApp Number -->
                <div>
                    <label for="whatsapp_phone" class="block text-sm font-medium text-gray-700 saudi-regular mb-2">
                        رقم الواتساب (اختياري)
                    </label>
                    <input type="tel" 
                           id="whatsapp_phone" 
                           name="whatsapp_phone" 
                           value="{{ old('whatsapp_phone', $companySection->whatsapp_phone) }}"
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 saudi-regular @error('whatsapp_phone') border-red-500 @enderror"
                           placeholder="مثال: 0501234567">
                    @error('whatsapp_phone')
                        <p class="mt-1 text-sm text-red-600 saudi-regular">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- URL -->
                <div>
                    <label for="url" class="block text-sm font-medium text-gray-700 saudi-regular mb-2">
                        رابط الموقع (اختياري)
                    </label>
                    <input type="url" 
                           id="url" 
                           name="url" 
                           value="{{ old('url', $companySection->url) }}"
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 saudi-regular @error('url') border-red-500 @enderror"
                           placeholder="مثال: https://example.com">
                    @error('url')
                        <p class="mt-1 text-sm text-red-600 saudi-regular">{{ $message }}</p>
                    @enderror
                </div>

                <!-- URL Button Text -->
                <div>
                    <label for="url_button_text" class="block text-sm font-medium text-gray-700 saudi-regular mb-2">
                        نص زر الموقع (اختياري)
                    </label>
                    <input type="text" 
                           id="url_button_text" 
                           name="url_button_text" 
                           value="{{ old('url_button_text', $companySection->url_button_text) }}"
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 saudi-regular @error('url_button_text') border-red-500 @enderror"
                           placeholder="مثال: زيارة الموقع، اكتشف المزيد">
                    <p class="mt-1 text-xs text-gray-500 saudi-regular">سيظهر هذا النص على زر الموقع. إذا تركته فارغاً، سيظهر 'الموقع' افتراضياً.</p>
                    @error('url_button_text')
                        <p class="mt-1 text-sm text-red-600 saudi-regular">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 saudi-regular mb-2">
                    وصف القسم <span class="text-red-500">*</span>
                </label>
                <textarea id="description" 
                          name="description" 
                          rows="4"
                          class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 saudi-regular @error('description') border-red-500 @enderror"
                          placeholder="وصف مختصر عن القسم ومسؤولياته..."
                          required>{{ old('description', $companySection->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600 saudi-regular">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Icon -->
                <div>
                    <label for="icon" class="block text-sm font-medium text-gray-700 saudi-regular mb-2">
                        الأيقونة <span class="text-red-500">*</span>
                    </label>
                    <select id="icon" 
                            name="icon" 
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 saudi-regular @error('icon') border-red-500 @enderror"
                            required>
                        <option value="">اختر أيقونة</option>
                        <option value="sales" {{ old('icon', $companySection->icon) == 'sales' ? 'selected' : '' }}>المبيعات</option>
                        <option value="support" {{ old('icon', $companySection->icon) == 'support' ? 'selected' : '' }}>الدعم الفني</option>
                        <option value="technical" {{ old('icon', $companySection->icon) == 'technical' ? 'selected' : '' }}>التقني</option>
                        <option value="marketing" {{ old('icon', $companySection->icon) == 'marketing' ? 'selected' : '' }}>التسويق</option>
                        <option value="hr" {{ old('icon', $companySection->icon) == 'hr' ? 'selected' : '' }}>الموارد البشرية</option>
                        <option value="finance" {{ old('icon', $companySection->icon) == 'finance' ? 'selected' : '' }}>المالية</option>
                        <option value="operations" {{ old('icon', $companySection->icon) == 'operations' ? 'selected' : '' }}>العمليات</option>
                        <option value="quality" {{ old('icon', $companySection->icon) == 'quality' ? 'selected' : '' }}>الجودة</option>
                    </select>
                    @error('icon')
                        <p class="mt-1 text-sm text-red-600 saudi-regular">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Color -->
                <div>
                    <label for="color" class="block text-sm font-medium text-gray-700 saudi-regular mb-2">
                        لون القسم <span class="text-red-500">*</span>
                    </label>
                    <div class="flex items-center space-x-3 space-x-reverse">
                        <input type="color" 
                               id="color" 
                               name="color" 
                               value="{{ old('color', $companySection->color) }}"
                               class="h-10 w-20 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('color') border-red-500 @enderror">
                        <input type="text" 
                               id="color_text" 
                               value="{{ old('color', $companySection->color) }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 saudi-regular @error('color') border-red-500 @enderror"
                               placeholder="#3b82f6"
                               readonly>
                    </div>
                    @error('color')
                        <p class="mt-1 text-sm text-red-600 saudi-regular">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Order -->
                <div>
                    <label for="order" class="block text-sm font-medium text-gray-700 saudi-regular mb-2">
                        ترتيب العرض
                    </label>
                    <input type="number" 
                           id="order" 
                           name="order" 
                           value="{{ old('order', $companySection->order) }}"
                           min="0"
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 saudi-regular @error('order') border-red-500 @enderror"
                           placeholder="0">
                    @error('order')
                        <p class="mt-1 text-sm text-red-600 saudi-regular">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Is Active -->
                <div class="flex items-center">
                    <input type="checkbox" 
                           id="is_active" 
                           name="is_active" 
                           value="1"
                           {{ old('is_active', $companySection->is_active) ? 'checked' : '' }}
                           class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                    <label for="is_active" class="mr-2 block text-sm text-gray-900 saudi-regular">
                        <span class="mr-2 text-sm text-gray-700 saudi-regular">قسم نشط</span>
                    </label>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="form-actions">
                <div class="flex justify-end space-x-3 space-x-reverse">
                    <a href="{{ route('company-sections.index') }}" 
                       class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 saudi-regular">
                        إلغاء
                    </a>
                    <button type="submit" 
                            class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 saudi-regular btn-primary">
                        تحديث القسم
                    </button>
                </div>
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
