@extends('admin.layouts.app')

@section('title', 'إضافة مستخدم جديد')

@section('content')
<div class="p-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 saudi-bold">إضافة مستخدم جديد</h1>
            <p class="text-gray-600 mt-1 saudi-regular">إضافة مستخدم جديد إلى النظام</p>
        </div>
        <a href="{{ route('admin.users.index') }}" 
           class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg flex items-center space-x-2 space-x-reverse transition-colors duration-200">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span class="saudi-regular">العودة</span>
        </a>
    </div>

    <!-- Form -->
    <div class="fifa-form-container">
        <h1 class="fifa-form-title">إضافة مستخدم جديد</h1>
        <p class="fifa-form-subtitle">إضافة مستخدم جديد إلى النظام</p>
        
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            
            <div class="fifa-form-grid fifa-form-grid-2">
                <!-- Name -->
                <div class="fifa-form-group">
                    <label for="name" class="fifa-form-label required">الاسم الكامل</label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           value="{{ old('name') }}"
                           class="fifa-form-input"
                           placeholder="أدخل الاسم الكامل"
                           required>
                    @error('name')
                        <p class="fifa-form-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div class="fifa-form-group">
                    <label for="email" class="fifa-form-label required">البريد الإلكتروني</label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           value="{{ old('email') }}"
                           class="fifa-form-input"
                           placeholder="example@domain.com"
                           required>
                    @error('email')
                        <p class="fifa-form-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="fifa-form-group">
                    <label for="password" class="fifa-form-label required">كلمة المرور</label>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           class="fifa-form-input"
                           placeholder="كلمة مرور قوية"
                           required>
                    @error('password')
                        <p class="fifa-form-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password Confirmation -->
                <div class="fifa-form-group">
                    <label for="password_confirmation" class="fifa-form-label required">تأكيد كلمة المرور</label>
                    <input type="password" 
                           id="password_confirmation" 
                           name="password_confirmation" 
                           class="fifa-form-input"
                           placeholder="أعد إدخال كلمة المرور"
                           required>
                </div>

                <!-- Role -->
                <div class="fifa-form-group">
                    <label for="role" class="fifa-form-label required">الصلاحية</label>
                    <select id="role" 
                            name="role" 
                            class="fifa-form-select"
                            required>
                        <option value="">اختر الصلاحية</option>
                        <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>مستخدم عادي</option>
                        <option value="editor" {{ old('role') == 'editor' ? 'selected' : '' }}>محرر</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>مدير</option>
                    </select>
                    @error('role')
                        <p class="fifa-form-error">{{ $message }}</p>
                    @enderror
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
                        <label for="is_active" class="fifa-checkbox-label">حساب نشط</label>
                    </div>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="fifa-form-actions">
                <a href="{{ route('admin.users.index') }}" class="fifa-btn fifa-btn-secondary">
                    إلغاء
                </a>
                <button type="submit" class="fifa-btn fifa-btn-primary">
                    إضافة المستخدم
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
