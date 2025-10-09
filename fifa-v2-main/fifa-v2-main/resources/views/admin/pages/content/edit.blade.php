@extends('admin.layouts.app', ['currentRoute' => 'content.edit'])
@section('content')
<!-- Top Header -->
<header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-30">
    <!-- Desktop Header -->
    <div class="hidden lg:flex items-center justify-between px-6 py-4">
        <div class="flex items-center space-x-4 space-x-reverse">
            <h1 class="text-2xl font-bold text-gray-800 saudi-bold">تعديل المحتوى</h1>
            <span class="text-sm text-gray-500 saudi-regular">{{ $content->title ?? 'بدون عنوان' }}</span>
        </div>
        
        <div class="flex items-center space-x-4 space-x-reverse">
            <!-- Back Button -->
            <a href="{{ route('content.show', $content->id) }}" 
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
                <h2 class="saudi-bold text-lg text-gray-800">تعديل المحتوى</h2>
            </div>
            <a href="{{ route('content.show', $content->id) }}" 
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
        <!-- Form Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-xl font-bold text-gray-800 saudi-bold">تعديل معلومات المحتوى</h2>
                <p class="text-sm text-gray-500 saudi-regular mt-1">قم بتعديل البيانات المطلوبة</p>
            </div>
            
            <form method="POST" action="{{ route('content.update', $content->id) }}" enctype="multipart/form-data" class="p-6 space-y-6">
                @csrf
                @method('PUT')
                
                <!-- Title -->
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 saudi-bold mb-2">العنوان *</label>
                    <input type="text" 
                           id="title" 
                           name="title" 
                           value="{{ old('title', $content->title) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 saudi-regular"
                           placeholder="أدخل عنوان المحتوى"
                           required>
                    @error('title')
                        <p class="mt-1 text-sm text-red-600 saudi-regular">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 saudi-bold mb-2">الوصف *</label>
                    <textarea id="description" 
                              name="description" 
                              rows="4"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 saudi-regular"
                              placeholder="أدخل وصف المحتوى"
                              required>{{ old('description', $content->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600 saudi-regular">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Current Image -->
                @if($content->hasImage())
                <div>
                    <label class="block text-sm font-medium text-gray-700 saudi-bold mb-2">الصورة الحالية</label>
                    <div class="max-w-md">
                        <img src="{{ $content->image_url }}" 
                             alt="{{ $content->title }}" 
                             class="w-full h-48 object-cover rounded-lg shadow-md"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                        <div style="display: none;" class="w-full h-48 bg-gray-200 rounded-lg flex items-center justify-center">
                            <div class="text-center">
                                <svg class="w-12 h-12 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <p class="text-gray-500 saudi-regular">الصورة غير متاحة</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- New Image -->
                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700 saudi-bold mb-2">صورة جديدة (اختياري)</label>
                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-indigo-400 transition-colors duration-200">
                        <div class="space-y-1 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <div class="flex text-sm text-gray-600">
                                <label for="image" class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">
                                    <span>اختر صورة جديدة</span>
                                    <input id="image" name="image" type="file" class="sr-only" accept="image/*">
                                </label>
                                <p class="pr-1 saudi-regular">أو اسحب وأفلت</p>
                            </div>
                            <p class="text-xs text-gray-500 saudi-regular">PNG, JPG, GIF حتى 10MB</p>
                        </div>
                    </div>
                    @error('image')
                        <p class="mt-1 text-sm text-red-600 saudi-regular">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Services -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="service1" class="block text-sm font-medium text-gray-700 saudi-bold mb-2">الخدمة الأولى</label>
                        <input type="text" 
                               id="service1" 
                               name="service1" 
                               value="{{ old('service1', $content->service1) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 saudi-regular"
                               placeholder="أدخل الخدمة الأولى">
                        @error('service1')
                            <p class="mt-1 text-sm text-red-600 saudi-regular">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="service2" class="block text-sm font-medium text-gray-700 saudi-bold mb-2">الخدمة الثانية</label>
                        <input type="text" 
                               id="service2" 
                               name="service2" 
                               value="{{ old('service2', $content->service2) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 saudi-regular"
                               placeholder="أدخل الخدمة الثانية">
                        @error('service2')
                            <p class="mt-1 text-sm text-red-600 saudi-regular">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="service3" class="block text-sm font-medium text-gray-700 saudi-bold mb-2">الخدمة الثالثة</label>
                        <input type="text" 
                               id="service3" 
                               name="service3" 
                               value="{{ old('service3', $content->service3) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 saudi-regular"
                               placeholder="أدخل الخدمة الثالثة">
                        @error('service3')
                            <p class="mt-1 text-sm text-red-600 saudi-regular">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="service4" class="block text-sm font-medium text-gray-700 saudi-bold mb-2">الخدمة الرابعة</label>
                        <input type="text" 
                               id="service4" 
                               name="service4" 
                               value="{{ old('service4', $content->service4) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 saudi-regular"
                               placeholder="أدخل الخدمة الرابعة">
                        @error('service4')
                            <p class="mt-1 text-sm text-red-600 saudi-regular">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 saudi-bold mb-2">الحالة</label>
                    <select id="status" 
                            name="status"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200 saudi-regular">
                        <option value="draft" {{ old('status', $content->status) === 'draft' ? 'selected' : '' }}>مسودة</option>
                        <option value="active" {{ old('status', $content->status) === 'active' ? 'selected' : '' }}>نشط</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-sm text-red-600 saudi-regular">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Form Actions -->
                <div class="flex items-center justify-end space-x-4 space-x-reverse pt-6 border-t border-gray-200">
                    <a href="{{ route('content.show', $content->id) }}" 
                       class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 saudi-bold hover:bg-gray-50 transition-colors duration-200">
                        إلغاء
                    </a>
                    <button type="submit" 
                            class="px-6 py-3 bg-indigo-600 text-white rounded-lg saudi-bold hover:bg-indigo-700 transition-colors duration-200 flex items-center space-x-2 space-x-reverse">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>حفظ التعديلات</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</main>
@endsection
