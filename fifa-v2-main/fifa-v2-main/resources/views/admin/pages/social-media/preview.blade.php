@extends('admin.layouts.app')

@section('title', 'معاينة وسائل التواصل')

@section('content')
<div class="p-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 saudi-bold">معاينة وسائل التواصل</h1>
            <p class="text-gray-600 mt-1 saudi-regular">معاينة كيفية ظهور وسائل التواصل في الموقع</p>
        </div>
        <a href="{{ route('social-media.index') }}" 
           class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg flex items-center space-x-2 space-x-reverse transition-colors duration-200">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span class="saudi-regular">العودة</span>
        </a>
    </div>

    <!-- Preview Sections -->
    <div class="space-y-8">
        <!-- Social Media Links (Small Icons) -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold text-gray-900 saudi-bold mb-4">أيقونات صغيرة (للرأس أو التذييل)</h2>
            <div class="bg-gray-50 p-6 rounded-lg">
                <div class="flex justify-center">
                    <x-social-media-links />
                </div>
            </div>
            <div class="mt-4">
                <h3 class="text-sm font-medium text-gray-700 saudi-regular mb-2">كود الاستخدام:</h3>
                <pre class="bg-gray-100 p-3 rounded text-sm saudi-regular"><code>&lt;x-social-media-links /&gt;</code></pre>
            </div>
        </div>

        <!-- Social Media List -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold text-gray-900 saudi-bold mb-4">قائمة المنصات (للشريط الجانبي)</h2>
            <div class="bg-gray-50 p-6 rounded-lg">
                <x-social-media-list />
            </div>
            <div class="mt-4">
                <h3 class="text-sm font-medium text-gray-700 saudi-regular mb-2">كود الاستخدام:</h3>
                <pre class="bg-gray-100 p-3 rounded text-sm saudi-regular"><code>&lt;x-social-media-list /&gt;</code></pre>
            </div>
        </div>

        <!-- Social Media Grid -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold text-gray-900 saudi-bold mb-4">شبكة المنصات (للصفحات الرئيسية)</h2>
            <div class="bg-gray-50 p-6 rounded-lg">
                <x-social-media-grid />
            </div>
            <div class="mt-4">
                <h3 class="text-sm font-medium text-gray-700 saudi-regular mb-2">كود الاستخدام:</h3>
                <pre class="bg-gray-100 p-3 rounded text-sm saudi-regular"><code>&lt;x-social-media-grid /&gt;</code></pre>
            </div>
        </div>

        <!-- Custom Implementation Example -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold text-gray-900 saudi-bold mb-4">تطبيق مخصص</h2>
            <div class="bg-gray-50 p-6 rounded-lg">
                @php
                    $socialMedia = \App\Models\SocialMedia::active()->ordered()->get();
                @endphp
                
                @if($socialMedia->count() > 0)
                    <div class="text-center">
                        <h3 class="text-xl font-bold text-gray-900 saudi-bold mb-6">تواصل معنا</h3>
                        <div class="flex flex-wrap justify-center gap-4">
                            @foreach($socialMedia as $media)
                                <a href="{{ $media->formatted_url }}" 
                                   target="_blank" 
                                   rel="noopener noreferrer"
                                   class="group flex items-center space-x-3 space-x-reverse px-6 py-3 rounded-full transition-all duration-300 hover:scale-105 hover:shadow-lg"
                                   style="background: linear-gradient(135deg, {{ $media->color }} 0%, {{ $media->color }}dd 100%); color: white;">
                                    <div class="w-6 h-6">
                                        {!! $media->icon_html !!}
                                    </div>
                                    <span class="font-medium saudi-regular">{{ $media->name }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
            <div class="mt-4">
                <h3 class="text-sm font-medium text-gray-700 saudi-regular mb-2">كود التطبيق المخصص:</h3>
                <pre class="bg-gray-100 p-3 rounded text-sm saudi-regular overflow-x-auto"><code>@php
    $socialMedia = \App\Models\SocialMedia::active()->ordered()->get();
@endphp

@if($socialMedia->count() > 0)
    &lt;div class="text-center"&gt;
        &lt;h3 class="text-xl font-bold text-gray-900 saudi-bold mb-6"&gt;تواصل معنا&lt;/h3&gt;
        &lt;div class="flex flex-wrap justify-center gap-4"&gt;
            @foreach($socialMedia as $media)
                &lt;a href="{{ $media->formatted_url }}" 
                   target="_blank" 
                   rel="noopener noreferrer"
                   class="group flex items-center space-x-3 space-x-reverse px-6 py-3 rounded-full transition-all duration-300 hover:scale-105 hover:shadow-lg"
                   style="background: linear-gradient(135deg, {{ $media->color }} 0%, {{ $media->color }}dd 100%); color: white;"&gt;
                    &lt;div class="w-6 h-6"&gt;
                        {!! $media->icon_html !!}
                    &lt;/div&gt;
                    &lt;span class="font-medium saudi-regular"&gt;{{ $media->name }}&lt;/span&gt;
                &lt;/a&gt;
            @endforeach
        &lt;/div&gt;
    &lt;/div&gt;
@endif</code></pre>
            </div>
        </div>

        <!-- API Usage -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold text-gray-900 saudi-bold mb-4">استخدام API</h2>
            <div class="space-y-4">
                <div>
                    <h3 class="text-sm font-medium text-gray-700 saudi-regular mb-2">الحصول على جميع المنصات النشطة:</h3>
                    <pre class="bg-gray-100 p-3 rounded text-sm saudi-regular"><code>$socialMedia = \App\Models\SocialMedia::active()->ordered()->get();</code></pre>
                </div>
                
                <div>
                    <h3 class="text-sm font-medium text-gray-700 saudi-regular mb-2">الحصول على منصة محددة:</h3>
                    <pre class="bg-gray-100 p-3 rounded text-sm saudi-regular"><code>$facebook = \App\Models\SocialMedia::where('name', 'فيسبوك')->first();
$url = $facebook->formatted_url;
$icon = $facebook->icon_html;</code></pre>
                </div>
                
                <div>
                    <h3 class="text-sm font-medium text-gray-700 saudi-regular mb-2">تحديث حالة المنصة:</h3>
                    <pre class="bg-gray-100 p-3 rounded text-sm saudi-regular"><code>// عبر AJAX
fetch('/admin/social-media/1/toggle-status', {
    method: 'PATCH',
    headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        'Content-Type': 'application/json',
    },
});</code></pre>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
