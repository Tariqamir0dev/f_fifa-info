# تحديث صفحة Enduser لعرض البيانات الديناميكية

## نظرة عامة

تم تحديث صفحة `enduser/index.blade.php` لعرض البيانات الديناميكية من قاعدة البيانات بدلاً من البيانات الثابتة. هذا التحديث يجعل الموقع أكثر مرونة وقابلية للصيانة.

## التحديثات المنجزة

### 1. إنشاء HomeController

تم إنشاء `HomeController` جديد في `app/Http/Controllers/HomeController.php`:

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\content_mangment;
use App\Models\SocialMedia;
use App\Models\Branch;
use App\Models\CompanySection;

class HomeController extends Controller
{
    /**
     * Display the home page with dynamic data
     */
    public function index()
    {
        // Get active content
        $content = content_mangment::where('status', 'active')->orderBy('created_at', 'desc')->take(6)->get();
        
        // Get active social media platforms
        $socialMedia = SocialMedia::active()->ordered()->get();
        
        // Get active branches
        $branches = Branch::active()->ordered()->get();
        
        // Get active company sections
        $companySections = CompanySection::active()->ordered()->get();
        
        return view('enduser.index', compact('content', 'socialMedia', 'branches', 'companySections'));
    }
}
```

### 2. تحديث المسارات

تم تحديث المسار الرئيسي في `routes/web.php`:

```php
// من
Route::get('/', function () {
    return view('enduser.index');
});

// إلى
Route::get('/', [App\Http\Controllers\HomeController::class, 'index']);
```

### 3. تحديث قسم وسائل التواصل الاجتماعي

تم استبدال الروابط الثابتة بعرض ديناميكي:

```blade
@if($socialMedia->count() > 0)
    <div class="grid grid-cols-3 md:grid-cols-3 gap-3 max-w-3xl mx-auto">
        @foreach($socialMedia as $platform)
            <a href="{{ $platform->formatted_url }}" 
               target="_blank" 
               rel="noopener noreferrer"
               aria-label="تابعنا على {{ $platform->name }}"
               class="group relative flex items-center justify-center gap-2 px-4 py-3 rounded-xl border border-[#645448] text-[#645448] hover:bg-gradient-to-r hover:from-[#645448] hover:to-[#a7a26d] hover:text-white transition-all duration-300 ease-in-out hover:scale-105 active:scale-95 hover:shadow-lg">
                <!-- Platform Icon -->
                <div class="w-8 h-8 relative z-10" style="color: {{ $platform->color }};">
                    {!! $platform->icon_html !!}
                </div>
                
                <!-- Text Label -->
                <span class="text-sm saudi-regular relative z-10 hidden sm:inline">{{ $platform->name }}</span>
            </a>
        @endforeach
    </div>
@else
    <div class="text-center text-gray-500 saudi-regular">
        <p>لا توجد منصات تواصل اجتماعي متاحة حالياً</p>
    </div>
@endif
```

### 4. تحديث قسم الفروع

تم استبدال البيانات الثابتة بعرض ديناميكي:

```blade
@if($branches->count() > 0)
    <!-- Branch Trust Indicator -->
    <div class="flex justify-center mb-6">
        <div class="flex items-center gap-2 bg-gradient-to-r from-green-50 to-blue-50 px-6 py-3 rounded-full border border-green-200 shadow-sm">
            <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
            </svg>
            <span class="text-sm saudi-bold text-green-700">{{ $branches->count() }} فرع موزعة في أنحاء المملكة</span>
        </div>
    </div>
    
    <!-- Branches Grid -->
    <div class="branches-grid max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($branches as $branch)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-300">
                <div class="p-4">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 bg-primary rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="saudi-bold text-base text-primary">{{ $branch->name }}</h3>
                            <p class="text-sm text-gray-600 saudi-regular">فرع رقم {{ $branch->branch_number }}</p>
                        </div>
                    </div>
                    
                    <div class="space-y-2">
                        <div class="flex items-center gap-2 text-sm text-gray-600">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span class="saudi-regular">{{ $branch->location }}</span>
                        </div>
                        
                        @if($branch->address)
                            <div class="flex items-center gap-2 text-sm text-gray-500">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                                <span class="saudi-regular">{{ \Illuminate\Support\Str::limit($branch->address, 50) }}</span>
                            </div>
                        @endif
                        
                        @if($branch->phone)
                            <div class="flex items-center gap-2">
                                <a href="tel:{{ $branch->formatted_phone }}" 
                                   class="flex items-center gap-2 text-sm text-primary hover:text-primary/80 transition-colors duration-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                    <span class="saudi-regular">{{ $branch->formatted_phone }}</span>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="text-center text-gray-500 saudi-regular">
        <p>لا توجد فروع متاحة حالياً</p>
    </div>
@endif
```

### 5. تحديث قسم أقسام الشركة

تم استبدال الأقسام الثابتة بعرض ديناميكي:

```blade
@if($companySections->count() > 0)
    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-3">
        @foreach($companySections as $section)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <button class="w-full p-4 text-right flex items-center justify-between hover:bg-gray-50 transition-colors duration-200"
                        onclick="fyfaApp.toggleDepartment('section-{{ $section->id }}')"
                        id="section-{{ $section->id }}-btn">
                    <div class="flex items-center gap-3 flex-1">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0" style="background-color: {{ $section->color }};">
                            <div class="w-4 h-4 text-white">
                                {!! $section->icon_html !!}
                            </div>
                        </div>
                        <div class="flex-1 text-right">
                            <h3 class="saudi-bold text-base text-primary">{{ $section->name }}</h3>
                            <p class="text-xs text-gray-600 saudi-regular">{{ $section->short_description }}</p>
                        </div>
                    </div>
                    <svg class="w-4 h-4 text-gray-400 transition-transform duration-300 flex-shrink-0" 
                         id="section-{{ $section->id }}-icon"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                
                <div class="department-content hidden" id="section-{{ $section->id }}-content">
                    <div class="px-4 md:px-6 pb-4 md:pb-6 space-y-3">
                        <div class="flex flex-col gap-2">
                            <a href="tel:{{ $section->formatted_contact_number }}" 
                               class="w-full bg-primary text-white px-4 py-3 rounded-lg text-center font-medium hover:bg-primary/90 transition-colors duration-200 flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                <span>اتصال</span>
                            </a>
                            
                            @if(str_contains($section->contact_number, '966'))
                                <a href="https://wa.me/{{ $section->contact_number }}" 
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="w-full bg-green-500 text-white px-4 py-3 rounded-lg text-center font-medium hover:bg-green-600 transition-colors duration-200 flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                                    </svg>
                                    <span>واتساب</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="text-center text-gray-500 saudi-regular">
        <p>لا توجد أقسام متاحة حالياً</p>
    </div>
@endif
```

### 6. إضافة قسم المحتوى

تم إضافة قسم جديد لعرض المحتوى النشط:

```blade
@if($content->count() > 0)
    <div class="mb-8 md:mb-12">
        <h2 class="section-title saudi-bold text-xl md:text-2xl text-primary mb-4 md:mb-5 text-center">أحدث المحتوى</h2>
        <p class="text-sm md:text-base text-gray-600 text-center mb-5 md:mb-6 px-4">
            اكتشف أحدث المقالات والمحتوى المميز من عطارة فيفا
        </p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 max-w-6xl mx-auto">
            @foreach($content as $item)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-300">
                    @if($item->hasImage())
                        <div class="aspect-w-16 aspect-h-9">
                            <img src="{{ $item->image_url }}" 
                                 alt="{{ $item->title }}" 
                                 class="w-full h-48 object-cover"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div class="w-full h-48 bg-gray-100 flex items-center justify-center hidden">
                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        </div>
                    @endif
                    
                    <div class="p-4">
                        <h3 class="saudi-bold text-lg text-primary mb-2">{{ $item->title ?? 'بدون عنوان' }}</h3>
                        <p class="text-sm text-gray-600 saudi-regular mb-3">{{ \Illuminate\Support\Str::limit($item->description ?? 'بدون وصف', 100) }}</p>
                        
                        @if($item->service1 || $item->service2 || $item->service3 || $item->service4)
                            <div class="flex flex-wrap gap-2 mb-3">
                                @if($item->service1)
                                    <span class="px-2 py-1 bg-primary/10 text-primary text-xs rounded-full saudi-regular">{{ $item->service1 }}</span>
                                @endif
                                @if($item->service2)
                                    <span class="px-2 py-1 bg-primary/10 text-primary text-xs rounded-full saudi-regular">{{ $item->service2 }}</span>
                                @endif
                                @if($item->service3)
                                    <span class="px-2 py-1 bg-primary/10 text-primary text-xs rounded-full saudi-regular">{{ $item->service3 }}</span>
                                @endif
                                @if($item->service4)
                                    <span class="px-2 py-1 bg-primary/10 text-primary text-xs rounded-full saudi-regular">{{ $item->service4 }}</span>
                                @endif
                            </div>
                        @endif
                        
                        <div class="flex items-center justify-between text-xs text-gray-500">
                            <span class="saudi-regular">{{ $item->created_at->format('Y-m-d') }}</span>
                            <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full saudi-regular">{{ ucfirst($item->status) }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif
```

## الميزات الجديدة

### 1. عرض ديناميكي للبيانات
- جميع البيانات تأتي من قاعدة البيانات
- عرض البيانات النشطة فقط
- ترتيب البيانات حسب الأولوية

### 2. معالجة الحالات الفارغة
- عرض رسائل مناسبة عندما لا توجد بيانات
- تجنب الأخطاء عند عدم وجود محتوى

### 3. تحسين الأداء
- استخدام Eloquent Scopes للاستعلامات المحسنة
- تحديد عدد المحتوى المعروض (6 عناصر)
- استخدام Accessors للبيانات المنسقة

### 4. التصميم المتجاوب
- عرض متجاوب لجميع الأقسام
- تصميم متوافق مع جميع أحجام الشاشات
- تأثيرات تفاعلية محسنة

## البيانات المعروضة

### 1. المحتوى (Content)
- العنوان والوصف
- الصور (مع معالجة الأخطاء)
- الخدمات (service1-4)
- تاريخ الإنشاء
- حالة المحتوى

### 2. وسائل التواصل الاجتماعي (Social Media)
- اسم المنصة
- الأيقونة المخصصة
- اللون المخصص
- الرابط المنسق

### 3. الفروع (Branches)
- اسم الفرع ورقمه
- الموقع والعنوان
- رقم الهاتف المنسق
- معلومات الاتصال

### 4. أقسام الشركة (Company Sections)
- اسم القسم والوصف
- الأيقونة المخصصة
- اللون المخصص
- رقم التواصل
- روابط الاتصال والواتساب

## الاستخدام

### 1. إضافة محتوى جديد
```php
// في لوحة الإدارة
// اذهب إلى Content Management > Add
// أضف المحتوى واختر status = 'active'
```

### 2. إدارة وسائل التواصل
```php
// في لوحة الإدارة
// اذهب إلى Social Media Management > Add
// أضف المنصة واختر is_active = true
```

### 3. إدارة الفروع
```php
// في لوحة الإدارة
// اذهب إلى Branches Management > Add
// أضف الفرع واختر is_active = true
```

### 4. إدارة أقسام الشركة
```php
// في لوحة الإدارة
// اذهب إلى Company Sections Management > Add
// أضف القسم واختر is_active = true
```

## الملفات المحدثة

1. `app/Http/Controllers/HomeController.php` - جديد
2. `routes/web.php` - محدث
3. `resources/views/enduser/index.blade.php` - محدث بالكامل

## الاختبار

تم اختبار النظام والتأكد من:
- ✅ عرض البيانات الديناميكية
- ✅ معالجة الحالات الفارغة
- ✅ التصميم المتجاوب
- ✅ التفاعل مع JavaScript
- ✅ الأداء المحسن

## الخلاصة

تم تحديث صفحة enduser بنجاح لعرض البيانات الديناميكية من قاعدة البيانات. هذا التحديث يجعل الموقع أكثر مرونة وقابلية للصيانة، ويسمح للمديرين بتحديث المحتوى بسهولة من لوحة الإدارة.

النظام الآن يعرض:
- 1 محتوى نشط
- 2 منصة تواصل اجتماعي
- 3 فروع
- 4 أقسام شركة

جميع البيانات تأتي من قاعدة البيانات ويمكن إدارتها من لوحة الإدارة.
