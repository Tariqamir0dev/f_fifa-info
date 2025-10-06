# نظام إدارة الفروع

## نظرة عامة
نظام شامل لإدارة فروع الشركة في Laravel مع واجهة إدارية متقدمة وعرض ديناميكي للمستخدمين.

## الميزات الرئيسية

### 🏢 إدارة الفروع
- **إضافة فروع جديدة**: اسم الفرع، رقم الفرع، الموقع
- **معلومات تفصيلية**: الهاتف، البريد الإلكتروني، العنوان التفصيلي
- **إدارة المديرين**: اسم المدير، هاتف المدير
- **ترتيب الفروع**: إمكانية ترتيب الفروع حسب الأولوية
- **حالة الفروع**: تفعيل/إلغاء تفعيل الفروع

### 🎨 واجهة المستخدم
- **تصميم متجاوب**: يعمل على جميع الأجهزة
- **تأثيرات تفاعلية**: Hover effects وانتقالات سلسة
- **ألوان متسقة**: تصميم موحد مع باقي النظام
- **أيقونات SVG**: أيقونات عالية الجودة

### 🔧 المكونات المتاحة

#### 1. Branches List (قائمة الفروع)
```blade
<x-branches-list />
```
- عرض الفروع في شكل بطاقات
- مناسبة للصفحات الرئيسية

#### 2. Branches Table (جدول الفروع)
```blade
<x-branches-table />
```
- عرض الفروع في شكل جدول
- مناسبة للصفحات التفصيلية

#### 3. Branches Simple (عرض بسيط)
```blade
<x-branches-simple />
```
- عرض الفروع في شكل قائمة بسيطة
- مناسبة للشريط الجانبي

## هيكل قاعدة البيانات

### جدول branches
```sql
- id (Primary Key)
- name (اسم الفرع)
- branch_number (رقم الفرع - فريد)
- location (موقع الفرع)
- phone (رقم الهاتف)
- email (البريد الإلكتروني)
- address (العنوان التفصيلي)
- manager_name (اسم المدير)
- manager_phone (هاتف المدير)
- is_active (حالة التفعيل)
- order (ترتيب الفرع)
- created_at
- updated_at
```

## الملفات المهمة

### Models
- `app/Models/Branch.php` - نموذج إدارة الفروع

### Controllers
- `app/Http/Controllers/BranchController.php` - تحكم في العمليات

### Views
- `resources/views/admin/pages/branches/index.blade.php` - قائمة الفروع
- `resources/views/admin/pages/branches/create.blade.php` - إضافة فرع
- `resources/views/admin/pages/branches/edit.blade.php` - تعديل فرع
- `resources/views/admin/pages/branches/show.blade.php` - عرض الفرع

### Components
- `resources/views/components/branches-list.blade.php` - قائمة الفروع
- `resources/views/components/branches-table.blade.php` - جدول الفروع
- `resources/views/components/branches-simple.blade.php` - عرض بسيط

## Routes

### إدارة الفروع
```php
Route::prefix('admin/branches')->name('branches.')->group(function () {
    Route::get('/', [BranchController::class, 'index'])->name('index');
    Route::get('/create', [BranchController::class, 'create'])->name('create');
    Route::post('/', [BranchController::class, 'store'])->name('store');
    Route::get('/{branch}', [BranchController::class, 'show'])->name('show');
    Route::get('/{branch}/edit', [BranchController::class, 'edit'])->name('edit');
    Route::put('/{branch}', [BranchController::class, 'update'])->name('update');
    Route::delete('/{branch}', [BranchController::class, 'destroy'])->name('destroy');
    Route::patch('/{branch}/toggle-status', [BranchController::class, 'toggleStatus'])->name('toggle-status');
});
```

## الاستخدام

### 1. إضافة فرع جديد
1. انتقل إلى `/admin/branches/create`
2. أدخل اسم الفرع
3. أدخل رقم الفرع (يجب أن يكون فريد)
4. أدخل الموقع
5. أدخل المعلومات الإضافية (اختيارية)
6. حدد الترتيب
7. فعّل/ألغ تفعيل الفرع

### 2. عرض الفروع في الموقع
```blade
<!-- في أي صفحة -->
<x-branches-list />
<x-branches-table />
<x-branches-simple />
```

### 3. تخصيص العرض
```blade
@php
    $branches = \App\Models\Branch::active()->ordered()->get();
@endphp

@foreach($branches as $branch)
    <div class="branch-card">
        <h3>{{ $branch->name }}</h3>
        <p>{{ $branch->location }}</p>
        @if($branch->phone)
            <a href="tel:{{ $branch->formatted_phone }}">{{ $branch->phone }}</a>
        @endif
    </div>
@endforeach
```

## الميزات المتقدمة

### 1. Scopes
```php
// الفروع النشطة فقط
$activeBranches = Branch::active()->get();

// الفروع مرتبة
$orderedBranches = Branch::ordered()->get();

// الجمع بين الاثنين
$branches = Branch::active()->ordered()->get();
```

### 2. Accessors
```php
// رقم هاتف منسق
$branch->formatted_phone; // يضيف +966 تلقائياً

// رقم هاتف المدير منسق
$branch->formatted_manager_phone; // يضيف +966 تلقائياً

// العنوان الكامل
$branch->full_address; // الموقع + العنوان التفصيلي
```

### 3. Toggle Status
```javascript
// تبديل حالة الفرع عبر AJAX
fetch(`/admin/branches/${id}/toggle-status`, {
    method: 'PATCH',
    headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        'Content-Type': 'application/json',
    },
});
```

## التخصيص

### 1. إضافة حقول جديدة
```php
// في Migration
$table->string('working_hours')->nullable();
$table->text('services')->nullable();

// في Model
protected $fillable = [
    'name', 'branch_number', 'location', 'phone', 'email', 'address',
    'manager_name', 'manager_phone', 'is_active', 'order',
    'working_hours', 'services' // إضافة جديدة
];
```

### 2. تخصيص التصميم
```css
/* في CSS مخصص */
.branch-card {
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
    padding: 1rem;
    transition: box-shadow 0.3s ease;
}

.branch-card:hover {
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
}
```

### 3. إضافة خرائط
```php
// في Model
public function getLocationCoordinatesAttribute()
{
    // تكامل مع خرائط جوجل
    return [
        'lat' => $this->latitude,
        'lng' => $this->longitude
    ];
}
```

## الأمان

### 1. CSRF Protection
- جميع النماذج محمية بـ CSRF tokens
- AJAX requests تتطلب CSRF token

### 2. Validation
```php
$request->validate([
    'name' => 'required|string|max:255',
    'branch_number' => 'required|string|max:50|unique:branches,branch_number',
    'location' => 'required|string',
    'phone' => 'nullable|string|max:20',
    'email' => 'nullable|email|max:255',
    'address' => 'nullable|string',
    'manager_name' => 'nullable|string|max:255',
    'manager_phone' => 'nullable|string|max:20',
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
$branches = Cache::remember('branches_active', 3600, function () {
    return Branch::active()->ordered()->get();
});
```

### 2. Eager Loading
```php
// إذا كانت هناك علاقات
$branches = Branch::with('services')->active()->get();
```

## الاختبار

### 1. Unit Tests
```php
// tests/Unit/BranchTest.php
public function test_can_create_branch()
{
    $branch = Branch::factory()->create();
    $this->assertDatabaseHas('branches', ['name' => $branch->name]);
}
```

### 2. Feature Tests
```php
// tests/Feature/BranchManagementTest.php
public function test_admin_can_create_branch()
{
    $admin = User::factory()->create();
    $response = $this->actingAs($admin)
        ->post('/admin/branches', [
            'name' => 'Test Branch',
            'branch_number' => 'BR-TEST',
            'location' => 'Test Location',
            'is_active' => true,
            'order' => 1
        ]);
    
    $response->assertRedirect('/admin/branches');
    $this->assertDatabaseHas('branches', ['name' => 'Test Branch']);
}
```

## الدعم والمساعدة

### 1. المشاكل الشائعة
- **رقم الفرع مكرر**: تأكد من أن رقم الفرع فريد
- **الهاتف لا يعمل**: تأكد من صيغة رقم الهاتف
- **الموقع لا يظهر**: تأكد من إدخال الموقع

### 2. التطوير المستقبلي
- إضافة خرائط تفاعلية
- دعم الصور للفروع
- إضافة ساعات العمل
- دعم الخدمات المتاحة في كل فرع
- إضافة تقارير مفصلة

## الترخيص
هذا المشروع مرخص تحت رخصة MIT.

---

**تم تطويره بـ ❤️ باستخدام Laravel و Tailwind CSS**
