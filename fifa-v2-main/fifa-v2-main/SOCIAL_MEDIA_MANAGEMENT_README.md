# نظام إدارة وسائل التواصل الاجتماعي

## نظرة عامة
نظام شامل لإدارة منصات التواصل الاجتماعي في Laravel مع واجهة إدارية متقدمة وعرض ديناميكي للمستخدمين.

## الميزات الرئيسية

### 🎯 إدارة المنصات
- **إضافة منصات جديدة**: فيسبوك، تويتر، إنستغرام، يوتيوب، لينكد إن، واتساب
- **أيقونات مخصصة**: دعم SVG مخصص أو أيقونات جاهزة
- **ألوان مخصصة**: اختيار لون لكل منصة
- **ترتيب المنصات**: إمكانية ترتيب المنصات حسب الأولوية
- **حالة المنصات**: تفعيل/إلغاء تفعيل المنصات

### 🎨 واجهة المستخدم
- **تصميم متجاوب**: يعمل على جميع الأجهزة
- **تأثيرات تفاعلية**: Hover effects وانتقالات سلسة
- **ألوان ديناميكية**: كل منصة بلونها المميز
- **أيقونات SVG**: أيقونات عالية الجودة

### 🔧 المكونات المتاحة

#### 1. Social Media Links (أيقونات صغيرة)
```blade
<x-social-media-links />
```
- عرض أيقونات صغيرة في صف واحد
- مناسبة للهيدر أو الفوتر

#### 2. Social Media List (قائمة)
```blade
<x-social-media-list />
```
- عرض المنصات في شكل قائمة
- مناسبة للشريط الجانبي

#### 3. Social Media Grid (شبكة)
```blade
<x-social-media-grid />
```
- عرض المنصات في شكل شبكة
- مناسبة للصفحات الرئيسية

## هيكل قاعدة البيانات

### جدول social_media
```sql
- id (Primary Key)
- name (اسم المنصة)
- icon (الأيقونة - نص أو SVG)
- url (رابط المنصة)
- color (لون المنصة)
- is_active (حالة التفعيل)
- order (ترتيب المنصة)
- created_at
- updated_at
```

## الملفات المهمة

### Models
- `app/Models/SocialMedia.php` - نموذج إدارة المنصات

### Controllers
- `app/Http/Controllers/SocialMediaController.php` - تحكم في العمليات

### Views
- `resources/views/admin/pages/social-media/index.blade.php` - قائمة المنصات
- `resources/views/admin/pages/social-media/create.blade.php` - إضافة منصة
- `resources/views/admin/pages/social-media/edit.blade.php` - تعديل منصة
- `resources/views/admin/pages/social-media/show.blade.php` - عرض المنصة

### Components
- `resources/views/components/social-media-links.blade.php` - أيقونات صغيرة
- `resources/views/components/social-media-list.blade.php` - قائمة المنصات
- `resources/views/components/social-media-grid.blade.php` - شبكة المنصات

## Routes

### إدارة المنصات
```php
Route::prefix('admin/social-media')->name('social-media.')->group(function () {
    Route::get('/', [SocialMediaController::class, 'index'])->name('index');
    Route::get('/create', [SocialMediaController::class, 'create'])->name('create');
    Route::post('/', [SocialMediaController::class, 'store'])->name('store');
    Route::get('/{socialMedia}', [SocialMediaController::class, 'show'])->name('show');
    Route::get('/{socialMedia}/edit', [SocialMediaController::class, 'edit'])->name('edit');
    Route::put('/{socialMedia}', [SocialMediaController::class, 'update'])->name('update');
    Route::delete('/{socialMedia}', [SocialMediaController::class, 'destroy'])->name('destroy');
    Route::patch('/{socialMedia}/toggle-status', [SocialMediaController::class, 'toggleStatus'])->name('toggle-status');
});
```

## الاستخدام

### 1. إضافة منصة جديدة
1. انتقل إلى `/admin/social-media/create`
2. اختر اسم المنصة
3. أدخل الرابط
4. اختر اللون
5. اختر الأيقونة (جاهزة أو مخصصة)
6. حدد الترتيب
7. فعّل/ألغ تفعيل المنصة

### 2. عرض المنصات في الموقع
```blade
<!-- في أي صفحة -->
<x-social-media-links />
<x-social-media-list />
<x-social-media-grid />
```

### 3. تخصيص العرض
```blade
@php
    $socialMedia = \App\Models\SocialMedia::active()->ordered()->get();
@endphp

@foreach($socialMedia as $media)
    <a href="{{ $media->formatted_url }}" 
       style="color: {{ $media->color }}">
        {!! $media->icon_html !!}
        {{ $media->name }}
    </a>
@endforeach
```

## الميزات المتقدمة

### 1. Scopes
```php
// المنصات النشطة فقط
$activeMedia = SocialMedia::active()->get();

// المنصات مرتبة
$orderedMedia = SocialMedia::ordered()->get();

// الجمع بين الاثنين
$media = SocialMedia::active()->ordered()->get();
```

### 2. Accessors
```php
// URL منسق
$media->formatted_url; // يضيف https:// تلقائياً

// HTML للأيقونة
$media->icon_html; // أيقونة SVG جاهزة للعرض
```

### 3. Toggle Status
```javascript
// تبديل حالة المنصة عبر AJAX
fetch(`/admin/social-media/${id}/toggle-status`, {
    method: 'PATCH',
    headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        'Content-Type': 'application/json',
    },
});
```

## التخصيص

### 1. إضافة منصات جديدة
```php
// في SocialMedia Model
$defaultIcons = [
    'facebook' => '<svg>...</svg>',
    'twitter' => '<svg>...</svg>',
    'tiktok' => '<svg>...</svg>', // إضافة جديدة
];
```

### 2. تخصيص الألوان
```css
/* في CSS مخصص */
.social-media-facebook { color: #1877f2; }
.social-media-twitter { color: #1da1f2; }
.social-media-instagram { color: #e4405f; }
```

### 3. إضافة حقول جديدة
```php
// في Migration
$table->string('description')->nullable();
$table->string('category')->default('social');

// في Model
protected $fillable = [
    'name', 'icon', 'url', 'color', 'is_active', 'order',
    'description', 'category' // إضافة جديدة
];
```

## الأمان

### 1. CSRF Protection
- جميع النماذج محمية بـ CSRF tokens
- AJAX requests تتطلب CSRF token

### 2. Validation
```php
$request->validate([
    'name' => 'required|string|max:255',
    'icon' => 'required|string',
    'url' => 'required|url',
    'color' => 'required|string',
    'is_active' => 'boolean',
    'order' => 'integer|min:0',
]);
```

### 3. Authorization
- جميع routes محمية بـ `auth` middleware
- يمكن إضافة صلاحيات إضافية حسب الحاجة

## الأداء

### 1. Caching
```php
// في Controller
$socialMedia = Cache::remember('social_media_active', 3600, function () {
    return SocialMedia::active()->ordered()->get();
});
```

### 2. Eager Loading
```php
// إذا كانت هناك علاقات
$socialMedia = SocialMedia::with('category')->active()->get();
```

## الاختبار

### 1. Unit Tests
```php
// tests/Unit/SocialMediaTest.php
public function test_can_create_social_media()
{
    $media = SocialMedia::factory()->create();
    $this->assertDatabaseHas('social_media', ['name' => $media->name]);
}
```

### 2. Feature Tests
```php
// tests/Feature/SocialMediaManagementTest.php
public function test_admin_can_create_social_media()
{
    $admin = User::factory()->create();
    $response = $this->actingAs($admin)
        ->post('/admin/social-media', [
            'name' => 'Facebook',
            'icon' => 'facebook',
            'url' => 'https://facebook.com/test',
            'color' => '#1877f2',
            'is_active' => true,
            'order' => 1
        ]);
    
    $response->assertRedirect('/admin/social-media');
    $this->assertDatabaseHas('social_media', ['name' => 'Facebook']);
}
```

## الدعم والمساعدة

### 1. المشاكل الشائعة
- **الأيقونات لا تظهر**: تأكد من صحة كود SVG
- **الألوان لا تعمل**: تأكد من صيغة اللون (hex)
- **الروابط لا تعمل**: تأكد من إضافة https://

### 2. التطوير المستقبلي
- إضافة إحصائيات النقرات
- دعم المزيد من المنصات
- إضافة تقارير مفصلة
- دعم الصور المخصصة

## الترخيص
هذا المشروع مرخص تحت رخصة MIT.

---

**تم تطويره بـ ❤️ باستخدام Laravel و Tailwind CSS**
