@extends('admin.layouts.app')

@section('title', 'إضافة فرع جديد')

@section('content')
<div class="p-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 saudi-bold">إضافة فرع جديد</h1>
            <p class="text-gray-600 mt-1 saudi-regular">أضف فرع جديد للشركة</p>
        </div>
        <a href="{{ route('branches.index') }}" 
           class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg flex items-center space-x-2 space-x-reverse transition-colors duration-200">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span class="saudi-regular">العودة</span>
        </a>
    </div>

    <!-- Form -->
    <div class="fifa-form-container">
        <h1 class="fifa-form-title">إضافة فرع جديد</h1>
        <p class="fifa-form-subtitle">أضف فرع جديد للشركة</p>
        
        <form action="{{ route('branches.store') }}" method="POST">
            @csrf
            
            <div class="fifa-form-grid fifa-form-grid-2">
                <!-- Name -->
                <div class="fifa-form-group">
                    <label for="name" class="fifa-form-label required">اسم الفرع</label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           value="{{ old('name') }}"
                           class="fifa-form-input"
                           placeholder="مثل: فرع الرياض الرئيسي"
                           required>
                    @error('name')
                        <p class="fifa-form-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Branch Number -->
                <div class="fifa-form-group">
                    <label for="branch_number" class="fifa-form-label required">رقم الفرع</label>
                    <input type="text" 
                           id="branch_number" 
                           name="branch_number" 
                           value="{{ old('branch_number') }}"
                           class="fifa-form-input"
                           placeholder="مثل: BR-001"
                           required>
                    @error('branch_number')
                        <p class="fifa-form-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Location -->
                <div class="fifa-form-group fifa-form-grid-2">
                    <label for="location" class="fifa-form-label">الموقع</label>
                    <input type="text" 
                           id="location" 
                           name="location" 
                           value="{{ old('location') }}"
                           class="fifa-form-input"
                           placeholder="مثل: الرياض، المملكة العربية السعودية">
                    @error('location')
                        <p class="fifa-form-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Address -->
                <div class="fifa-form-group fifa-form-grid-2">
                    <label for="address" class="fifa-form-label">العنوان التفصيلي</label>
                    <textarea id="address" 
                              name="address" 
                              rows="3"
                              class="fifa-form-textarea"
                              placeholder="العنوان التفصيلي للفرع">{{ old('address') }}</textarea>
                    @error('address')
                        <p class="fifa-form-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Phone -->
                <div class="fifa-form-group">
                    <label for="phone" class="fifa-form-label">رقم الهاتف</label>
                    <input type="tel" 
                           id="phone" 
                           name="phone" 
                           value="{{ old('phone') }}"
                           class="fifa-form-input"
                           placeholder="مثل: 0112345678">
                    @error('phone')
                        <p class="fifa-form-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- WhatsApp Phone -->
                <div class="fifa-form-group">
                    <label for="whatsapp_phone" class="fifa-form-label">رقم الواتساب</label>
                    <input type="tel" 
                           id="whatsapp_phone" 
                           name="whatsapp_phone" 
                           value="{{ old('whatsapp_phone') }}"
                           class="fifa-form-input"
                           placeholder="مثل: 0501234567">
                    @error('whatsapp_phone')
                        <p class="fifa-form-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div class="fifa-form-group">
                    <label for="email" class="fifa-form-label">البريد الإلكتروني</label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           value="{{ old('email') }}"
                           class="fifa-form-input"
                           placeholder="مثل: riyadh@company.com">
                    @error('email')
                        <p class="fifa-form-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Manager Name -->
                <div class="fifa-form-group">
                    <label for="manager_name" class="fifa-form-label">اسم المدير</label>
                    <input type="text" 
                           id="manager_name" 
                           name="manager_name" 
                           value="{{ old('manager_name') }}"
                           class="fifa-form-input"
                           placeholder="اسم مدير الفرع">
                    @error('manager_name')
                        <p class="fifa-form-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Manager Phone -->
                <div class="fifa-form-group">
                    <label for="manager_phone" class="fifa-form-label">هاتف المدير</label>
                    <input type="tel" 
                           id="manager_phone" 
                           name="manager_phone" 
                           value="{{ old('manager_phone') }}"
                           class="fifa-form-input"
                           placeholder="مثل: 0501234567">
                    @error('manager_phone')
                        <p class="fifa-form-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Order -->
                <div class="fifa-form-group">
                    <label for="order" class="fifa-form-label">ترتيب الفرع</label>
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
            </div>

            <!-- Status -->
            <div class="fifa-form-group">
                <div class="fifa-checkbox-group">
                    <input type="checkbox" 
                           id="is_active" 
                           name="is_active" 
                           value="1" 
                           {{ old('is_active', true) ? 'checked' : '' }}
                           class="fifa-checkbox">
                    <label for="is_active" class="fifa-checkbox-label">فرع نشط</label>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="fifa-form-actions">
                <a href="{{ route('branches.index') }}" class="fifa-btn fifa-btn-secondary">
                    إلغاء
                </a>
                <button type="submit" class="fifa-btn fifa-btn-primary">
                    إضافة الفرع
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
