# نظام إدارة أقسام الشركة

## نظرة عامة
نظام إدارة أقسام الشركة يسمح بإدارة أقسام الشركة المختلفة مع إمكانية إضافة اسم ووصف وأيقونة ورقم تواصل لكل قسم.

## الميزات

### 1. إدارة الأقسام
- ✅ إضافة قسم جديد
- ✅ تعديل قسم موجود
- ✅ حذف قسم
- ✅ عرض تفاصيل القسم
- ✅ تفعيل/إلغاء تفعيل القسم
- ✅ ترتيب الأقسام

### 2. معلومات القسم
- **اسم القسم**: اسم واضح ومميز للقسم
- **وصف القسم**: وصف تفصيلي لمسؤوليات القسم
- **الأيقونة**: أيقونة مميزة للقسم (SVG أو اسم)
- **رقم التواصل**: رقم هاتف للتواصل مع القسم
- **اللون**: لون مميز للقسم
- **الحالة**: نشط/غير نشط
- **الترتيب**: ترتيب عرض القسم

### 3. الأيقونات المتاحة
- `sales` - المبيعات
- `support` - الدعم الفني
- `technical` - التقني
- `marketing` - التسويق
- `hr` - الموارد البشرية
- `finance` - المالية
- `operations` - العمليات
- `quality` - الجودة

## الملفات المطلوبة

### 1. Migration
```bash
database/migrations/2025_10_03_005214_create_company_sections_table.php
```

### 2. Model
```bash
app/Models/CompanySection.php
```

### 3. Controller
```bash
app/Http/Controllers/CompanySectionController.php
```

### 4. Routes
```php
// Company Sections Management Routes
Route::prefix('admin/company-sections')->name('company-sections.')->group(function () {
    Route::get('/', [CompanySectionController::class, 'index'])->name('index');
    Route::get('/create', [CompanySectionController::class, 'create'])->name('create');
    Route::post('/', [CompanySectionController::class, 'store'])->name('store');
    Route::get('/{companySection}', [CompanySectionController::class, 'show'])->name('show');
    Route::get('/{companySection}/edit', [CompanySectionController::class, 'edit'])->name('edit');
    Route::put('/{companySection}', [CompanySectionController::class, 'update'])->name('update');
    Route::delete('/{companySection}', [CompanySectionController::class, 'destroy'])->name('destroy');
    Route::patch('/{companySection}/toggle-status', [CompanySectionController::class, 'toggleStatus'])->name('toggle-status');
});
```

### 5. Views
```bash
resources/views/admin/pages/company-sections/
├── index.blade.php      # قائمة الأقسام
├── create.blade.php     # إضافة قسم جديد
├── edit.blade.php       # تعديل قسم
└── show.blade.php       # عرض تفاصيل القسم
```

### 6. Components
```bash
resources/views/components/
├── company-sections-list.blade.php    # قائمة الأقسام
├── company-sections-grid.blade.php    # شبكة الأقسام
└── company-sections-simple.blade.php  # عرض مبسط
```

## الاستخدام

### 1. إضافة قسم جديد
```php
CompanySection::create([
    'name' => 'قسم المبيعات',
    'description' => 'قسم متخصص في إدارة المبيعات وتطوير الأعمال',
    'icon' => 'sales',
    'contact_number' => '0501234567',
    'color' => '#10b981',
    'is_active' => true,
    'order' => 1
]);
```

### 2. الحصول على الأقسام النشطة
```php
$activeSections = CompanySection::active()->ordered()->get();
```

### 3. استخدام المكونات في Blade
```blade
<!-- قائمة الأقسام -->
<x-company-sections-list />

<!-- شبكة الأقسام -->
<x-company-sections-grid />

<!-- عرض مبسط -->
<x-company-sections-simple />
```

## قاعدة البيانات

### جدول company_sections
```sql
CREATE TABLE company_sections (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    icon VARCHAR(255) NOT NULL,
    contact_number VARCHAR(20) NOT NULL,
    color VARCHAR(255) DEFAULT '#3b82f6',
    is_active BOOLEAN DEFAULT TRUE,
    order INTEGER DEFAULT 0,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
```

## Model Methods

### Scopes
```php
// الأقسام النشطة فقط
CompanySection::active()->get();

// الأقسام مرتبة
CompanySection::ordered()->get();

// الأقسام النشطة والمرتبة
CompanySection::active()->ordered()->get();
```

### Accessors
```php
// رقم التواصل المنسق
$section->formatted_contact_number;

// HTML الأيقونة
$section->icon_html;

// الوصف المختصر
$section->short_description;
```

## API Endpoints

### GET /admin/company-sections
عرض قائمة الأقسام

### GET /admin/company-sections/create
عرض نموذج إضافة قسم جديد

### POST /admin/company-sections
حفظ قسم جديد

### GET /admin/company-sections/{id}
عرض تفاصيل قسم

### GET /admin/company-sections/{id}/edit
عرض نموذج تعديل قسم

### PUT /admin/company-sections/{id}
تحديث قسم

### DELETE /admin/company-sections/{id}
حذف قسم

### PATCH /admin/company-sections/{id}/toggle-status
تفعيل/إلغاء تفعيل قسم

## التخصيص

### 1. إضافة أيقونات جديدة
```php
// في CompanySection Model
$defaultIcons = [
    'new-icon' => '<svg>...</svg>',
    // أيقونات أخرى...
];
```

### 2. تخصيص الألوان
```php
// ألوان مخصصة للشركة
$customColors = [
    'primary' => '#3b82f6',
    'secondary' => '#10b981',
    'accent' => '#f59e0b',
];
```

### 3. إضافة حقول جديدة
```php
// في Migration
$table->string('email')->nullable();
$table->string('manager_name')->nullable();

// في Model
protected $fillable = [
    'name', 'description', 'icon', 'contact_number',
    'color', 'is_active', 'order', 'email', 'manager_name'
];
```

## الأمان

### 1. التحقق من البيانات
```php
$request->validate([
    'name' => 'required|string|max:255',
    'description' => 'required|string',
    'icon' => 'required|string',
    'contact_number' => 'required|string|max:20',
    'color' => 'required|string',
    'is_active' => 'boolean',
    'order' => 'integer|min:0',
]);
```

### 2. CSRF Protection
جميع النماذج محمية بـ CSRF token

### 3. Authorization
يمكن إضافة صلاحيات للتحكم في الوصول

## الأداء

### 1. Caching
```php
// تخزين مؤقت للأقسام النشطة
Cache::remember('active_company_sections', 3600, function () {
    return CompanySection::active()->ordered()->get();
});
```

### 2. Pagination
```php
// للقوائم الطويلة
$sections = CompanySection::paginate(10);
```

## الاختبار

### 1. Unit Tests
```php
// اختبار إنشاء قسم
public function test_can_create_company_section()
{
    $section = CompanySection::create([
        'name' => 'Test Section',
        'description' => 'Test Description',
        'icon' => 'sales',
        'contact_number' => '0501234567',
        'color' => '#3b82f6',
        'is_active' => true,
        'order' => 1
    ]);
    
    $this->assertDatabaseHas('company_sections', [
        'name' => 'Test Section'
    ]);
}
```

### 2. Feature Tests
```php
// اختبار API endpoints
public function test_can_view_company_sections()
{
    $response = $this->get('/admin/company-sections');
    $response->assertStatus(200);
}
```

## الصيانة

### 1. Backup
```bash
# نسخ احتياطي للجدول
mysqldump -u username -p database_name company_sections > company_sections_backup.sql
```

### 2. Cleanup
```php
// حذف الأقسام غير النشطة القديمة
CompanySection::where('is_active', false)
    ->where('updated_at', '<', now()->subMonths(6))
    ->delete();
```

## الدعم

للدعم التقني أو الاستفسارات:
- البريد الإلكتروني: support@company.com
- الهاتف: +966 50 123 4567

---

**ملاحظة**: هذا النظام قابل للتوسع والتخصيص حسب احتياجات الشركة.
