@extends('admin.layouts.app', ['currentRoute' => 'content.show'])
@section('content')
<!-- Top Header -->
<header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-30">
    <!-- Desktop Header -->
    <div class="hidden lg:flex items-center justify-between px-6 py-4">
        <div class="flex items-center space-x-4 space-x-reverse">
            <h1 class="text-2xl font-bold text-gray-800 saudi-bold">عرض المحتوى</h1>
            <span class="text-sm text-gray-500 saudi-regular">{{ $content->title ?? 'بدون عنوان' }}</span>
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
            
            <!-- Edit Button -->
            <a href="{{ route('content.edit', $content->id) }}" 
               class="bg-indigo-600 text-white px-4 py-2 rounded-lg saudi-bold hover:bg-indigo-700 transition-colors duration-200 flex items-center space-x-2 space-x-reverse">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                <span>تعديل</span>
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
                <h2 class="saudi-bold text-lg text-gray-800">عرض المحتوى</h2>
            </div>
            <div class="flex items-center space-x-2 space-x-reverse">
                <a href="{{ route('content.edit', $content->id) }}" 
                   class="bg-indigo-600 text-white px-3 py-2 rounded-lg saudi-bold hover:bg-indigo-700 transition-colors duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </a>
                <a href="{{ route('content.index') }}" 
                   class="bg-gray-600 text-white px-3 py-2 rounded-lg saudi-bold hover:bg-gray-700 transition-colors duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</header>

<!-- Content Area -->
<main class="flex-1 overflow-y-auto p-6">
    <div class="max-w-4xl mx-auto">
        <!-- Content Details Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-bold text-gray-800 saudi-bold">تفاصيل المحتوى</h2>
                    <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full {{ $content->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                        {{ $content->status === 'active' ? 'نشط' : 'مسودة' }}
                    </span>
                </div>
            </div>
            
            <div class="p-6 space-y-6">
                <!-- Title -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 saudi-bold mb-2">العنوان</h3>
                    <p class="text-gray-700 saudi-regular">{{ $content->title ?? 'بدون عنوان' }}</p>
                </div>

                <!-- Description -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 saudi-bold mb-2">الوصف</h3>
                    <p class="text-gray-700 saudi-regular leading-relaxed">{{ $content->description ?? 'بدون وصف' }}</p>
                </div>

                <!-- Image -->
                @if($content->hasImage())
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 saudi-bold mb-2">الصورة</h3>
                    <div class="max-w-md">
                        <img src="{{ $content->image_url }}" 
                             alt="{{ $content->title }}" 
                             class="w-full h-64 object-cover rounded-lg shadow-md"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                        <div style="display: none;" class="w-full h-64 bg-gray-200 rounded-lg flex items-center justify-center">
                            <div class="text-center">
                                <svg class="w-12 h-12 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <p class="text-gray-500 saudi-regular">الصورة غير متاحة</p>
                            </div>
                        </div>
                    </div>
                </div>
                @else
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 saudi-bold mb-2">الصورة</h3>
                    <div class="max-w-md">
                        <div class="w-full h-64 bg-gray-200 rounded-lg flex items-center justify-center">
                            <div class="text-center">
                                <svg class="w-12 h-12 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <p class="text-gray-500 saudi-regular">لا توجد صورة</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Services -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 saudi-bold mb-4">الخدمات</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @if($content->service1)
                        <div class="flex items-center space-x-3 space-x-reverse p-4 bg-blue-50 rounded-lg">
                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <span class="text-gray-700 saudi-regular">{{ $content->service1 }}</span>
                        </div>
                        @endif

                        @if($content->service2)
                        <div class="flex items-center space-x-3 space-x-reverse p-4 bg-green-50 rounded-lg">
                            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <span class="text-gray-700 saudi-regular">{{ $content->service2 }}</span>
                        </div>
                        @endif

                        @if($content->service3)
                        <div class="flex items-center space-x-3 space-x-reverse p-4 bg-purple-50 rounded-lg">
                            <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <span class="text-gray-700 saudi-regular">{{ $content->service3 }}</span>
                        </div>
                        @endif

                        @if($content->service4)
                        <div class="flex items-center space-x-3 space-x-reverse p-4 bg-orange-50 rounded-lg">
                            <div class="w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <span class="text-gray-700 saudi-regular">{{ $content->service4 }}</span>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Meta Information -->
                <div class="pt-6 border-t border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800 saudi-bold mb-4">معلومات إضافية</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500 saudi-regular">تاريخ الإنشاء</p>
                            <p class="text-gray-700 saudi-bold">{{ $content->created_at ? $content->created_at->format('Y-m-d H:i') : 'غير محدد' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 saudi-regular">آخر تحديث</p>
                            <p class="text-gray-700 saudi-bold">{{ $content->updated_at ? $content->updated_at->format('Y-m-d H:i') : 'غير محدد' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions Card -->
        <div class="mt-6 bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-800 saudi-bold mb-4">الإجراءات</h3>
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4 space-x-reverse">
                    <a href="{{ route('content.edit', $content->id) }}" 
                       class="bg-indigo-600 text-white px-6 py-3 rounded-lg saudi-bold hover:bg-indigo-700 transition-colors duration-200 flex items-center space-x-2 space-x-reverse">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        <span>تعديل المحتوى</span>
                    </a>
                    
                    <a href="{{ route('content.index') }}" 
                       class="bg-gray-600 text-white px-6 py-3 rounded-lg saudi-bold hover:bg-gray-700 transition-colors duration-200 flex items-center space-x-2 space-x-reverse">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        <span>العودة للقائمة</span>
                    </a>
                </div>
                
                <form method="POST" action="{{ route('content.destroy', $content->id) }}" class="inline" onsubmit="return confirm('هل أنت متأكد من حذف هذا المحتوى؟')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="bg-red-600 text-white px-6 py-3 rounded-lg saudi-bold hover:bg-red-700 transition-colors duration-200 flex items-center space-x-2 space-x-reverse">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        <span>حذف المحتوى</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</main>
@endsection
