@extends('admin.layouts.app', ['currentRoute' => 'content.create'])
@section('content')
<!-- Top Header -->
<header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-30">
    <!-- Desktop Header -->
    <div class="hidden lg:flex items-center justify-between px-6 py-4">
        <div class="flex items-center space-x-4 space-x-reverse">
            <h1 class="text-2xl font-bold text-gray-800 saudi-bold">إضافة محتوى جديد</h1>
            <span class="text-sm text-gray-500 saudi-regular">إنشاء محتوى جديد</span>
        </div>
        
        <div class="flex items-center space-x-4 space-x-reverse">
            <!-- Back Button -->
            <a href="{{ route('content.index') }}" 
               class="bg-gray-600 text-white px-4 py-2 rounded-lg saudi-bold hover:bg-gray-700 transition-colors duration-200 flex items-center space-x-2 space-x-reverse">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>العودة</span>
            </a>
            
            <!-- User Avatar -->
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center">
                <span class="text-white font-bold text-sm">
                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                    </svg>
                </span>
            </div>
        </div>
    </div>
    
    <!-- Mobile Header -->
    <div class="lg:hidden">
        <div class="flex items-center justify-between px-4 py-3">
            <div class="flex-1 text-center">
                <h2 class="saudi-bold text-lg text-gray-800">إضافة محتوى جديد</h2>
            </div>
            <a href="{{ route('content.index') }}" 
               class="bg-gray-600 text-white px-3 py-2 rounded-lg saudi-bold hover:bg-gray-700 transition-colors duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
        </div>
    </div>
</header>

<!-- Content Area -->
<main class="flex-1 overflow-y-auto p-6">
    <div class="max-w-4xl mx-auto">
        <!-- Form Container -->
        <div class="fifa-form-container">
            <h1 class="fifa-form-title">إضافة محتوى جديد</h1>
            <p class="fifa-form-subtitle">املأ البيانات المطلوبة لإضافة محتوى جديد</p>
            
            <form method="POST" action="{{ route('content.store') }}" enctype="multipart/form-data">
                @csrf
                
                <!-- Title -->
                <div class="fifa-form-group">
                    <label for="title" class="fifa-form-label required">العنوان</label>
                    <input type="text" 
                           id="title" 
                           name="title" 
                           value="{{ old('title') }}"
                           class="fifa-form-input"
                           placeholder="أدخل عنوان المحتوى"
                           required>
                    @error('title')
                        <p class="fifa-form-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div class="fifa-form-group">
                    <label for="description" class="fifa-form-label required">الوصف</label>
                    <textarea id="description" 
                              name="description" 
                              rows="4"
                              class="fifa-form-textarea"
                              placeholder="أدخل وصف المحتوى"
                              required>{{ old('description') }}</textarea>
                    @error('description')
                        <p class="fifa-form-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Image -->
                <div class="fifa-form-group">
                    <label for="image" class="fifa-form-label required">الصورة</label>
                    <div class="fifa-file-upload">
                        <svg class="fifa-file-upload-icon" fill="none" stroke="currentColor" viewBox="0 0 48 48">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <div class="fifa-file-upload-text">
                            <label for="image" class="cursor-pointer">
                                <span class="text-[#a4a46b] hover:text-[#64564a]">اختر صورة</span>
                                <input id="image" name="image" type="file" class="sr-only" accept="image/*" required>
                            </label>
                            <span class="mr-2">أو اسحب وأفلت</span>
                        </div>
                        <p class="fifa-file-upload-hint">PNG, JPG, GIF حتى 10MB</p>
                    </div>
                    @error('image')
                        <p class="fifa-form-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Services -->
                <div class="fifa-form-grid fifa-form-grid-2">
                    <div class="fifa-form-group">
                        <label for="service1" class="fifa-form-label">الخدمة الأولى</label>
                        <input type="text" 
                               id="service1" 
                               name="service1" 
                               value="{{ old('service1') }}"
                               class="fifa-form-input"
                               placeholder="أدخل الخدمة الأولى">
                        @error('service1')
                            <p class="fifa-form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="fifa-form-group">
                        <label for="service2" class="fifa-form-label">الخدمة الثانية</label>
                        <input type="text" 
                               id="service2" 
                               name="service2" 
                               value="{{ old('service2') }}"
                               class="fifa-form-input"
                               placeholder="أدخل الخدمة الثانية">
                        @error('service2')
                            <p class="fifa-form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="fifa-form-group">
                        <label for="service3" class="fifa-form-label">الخدمة الثالثة</label>
                        <input type="text" 
                               id="service3" 
                               name="service3" 
                               value="{{ old('service3') }}"
                               class="fifa-form-input"
                               placeholder="أدخل الخدمة الثالثة">
                        @error('service3')
                            <p class="fifa-form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="fifa-form-group">
                        <label for="service4" class="fifa-form-label">الخدمة الرابعة</label>
                        <input type="text" 
                               id="service4" 
                               name="service4" 
                               value="{{ old('service4') }}"
                               class="fifa-form-input"
                               placeholder="أدخل الخدمة الرابعة">
                        @error('service4')
                            <p class="fifa-form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Status -->
                <div class="fifa-form-group">
                    <label for="status" class="fifa-form-label">الحالة</label>
                    <select id="status" 
                            name="status"
                            class="fifa-form-select">
                        <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>مسودة</option>
                        <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>نشط</option>
                    </select>
                    @error('status')
                        <p class="fifa-form-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Form Actions -->
                <div class="fifa-form-actions">
                    <a href="{{ route('content.index') }}" class="fifa-btn fifa-btn-secondary">
                        إلغاء
                    </a>
                    <button type="submit" class="fifa-btn fifa-btn-primary">
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        حفظ المحتوى
                    </button>
                </div>
            </form>
        </div>
    </div>
</main>
@endsection
