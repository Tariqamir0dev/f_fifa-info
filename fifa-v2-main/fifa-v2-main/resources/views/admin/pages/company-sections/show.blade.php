@extends('admin.layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center space-x-3 space-x-reverse">
            <a href="{{ route('company-sections.index') }}" 
               class="text-gray-600 hover:text-gray-900 flex items-center space-x-2 space-x-reverse">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                <span class="saudi-regular">العودة</span>
            </a>
        </div>
        <div class="flex space-x-3 space-x-reverse">
            <a href="{{ route('company-sections.edit', $companySection) }}" 
               class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg flex items-center space-x-2 space-x-reverse transition-colors duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                <span class="saudi-regular">تعديل</span>
            </a>
        </div>
    </div>

    <!-- Company Section Details -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <!-- Header -->
        <div class="px-6 py-4 border-b border-gray-200" style="background: linear-gradient(135deg, {{ $companySection->color }}20 0%, {{ $companySection->color }}10 100%);">
            <div class="flex items-center space-x-4 space-x-reverse">
                <div class="flex-shrink-0" style="color: {{ $companySection->color }};">
                    {!! $companySection->icon_html !!}
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 saudi-bold">{{ $companySection->name }}</h1>
                    <p class="text-gray-600 saudi-regular">قسم الشركة</p>
                </div>
                <div class="mr-auto">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $companySection->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} saudi-regular">
                        {{ $companySection->is_active ? 'نشط' : 'غير نشط' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="px-6 py-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Basic Information -->
                <div class="space-y-6">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 saudi-bold mb-4">المعلومات الأساسية</h3>
                        
                        <dl class="space-y-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500 saudi-regular">اسم القسم</dt>
                                <dd class="mt-1 text-sm text-gray-900 saudi-regular">{{ $companySection->name }}</dd>
                            </div>
                            
                            <div>
                                <dt class="text-sm font-medium text-gray-500 saudi-regular">وصف القسم</dt>
                                <dd class="mt-1 text-sm text-gray-900 saudi-regular leading-relaxed">{{ $companySection->description }}</dd>
                            </div>
                            
                            <div>
                                <dt class="text-sm font-medium text-gray-500 saudi-regular">رقم التواصل</dt>
                                <dd class="mt-1 text-sm text-gray-900 saudi-regular">
                                    <a href="tel:{{ $companySection->formatted_contact_number }}" 
                                       class="text-indigo-600 hover:text-indigo-900 flex items-center space-x-2 space-x-reverse">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                        </svg>
                                        <span>{{ $companySection->contact_number }}</span>
                                    </a>
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <!-- Visual Information -->
                <div class="space-y-6">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 saudi-bold mb-4">المعلومات البصرية</h3>
                        
                        <dl class="space-y-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500 saudi-regular">الأيقونة</dt>
                                <dd class="mt-1">
                                    <div class="flex items-center space-x-3 space-x-reverse">
                                        <div class="p-3 rounded-lg" style="background-color: {{ $companySection->color }}20; color: {{ $companySection->color }};">
                                            {!! $companySection->icon_html !!}
                                        </div>
                                        <span class="text-sm text-gray-900 saudi-regular">{{ $companySection->icon }}</span>
                                    </div>
                                </dd>
                            </div>
                            
                            <div>
                                <dt class="text-sm font-medium text-gray-500 saudi-regular">لون القسم</dt>
                                <dd class="mt-1">
                                    <div class="flex items-center space-x-3 space-x-reverse">
                                        <div class="w-8 h-8 rounded-full border-2 border-gray-300" style="background-color: {{ $companySection->color }};"></div>
                                        <span class="text-sm text-gray-900 saudi-regular font-mono">{{ $companySection->color }}</span>
                                    </div>
                                </dd>
                            </div>
                            
                            <div>
                                <dt class="text-sm font-medium text-gray-500 saudi-regular">ترتيب العرض</dt>
                                <dd class="mt-1 text-sm text-gray-900 saudi-regular">{{ $companySection->order }}</dd>
                            </div>
                            
                            <div>
                                <dt class="text-sm font-medium text-gray-500 saudi-regular">تاريخ الإنشاء</dt>
                                <dd class="mt-1 text-sm text-gray-900 saudi-regular">{{ $companySection->created_at->format('Y/m/d H:i') }}</dd>
                            </div>
                            
                            <div>
                                <dt class="text-sm font-medium text-gray-500 saudi-regular">آخر تحديث</dt>
                                <dd class="mt-1 text-sm text-gray-900 saudi-regular">{{ $companySection->updated_at->format('Y/m/d H:i') }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
            <div class="flex justify-between items-center">
                <div class="flex space-x-3 space-x-reverse">
                    <button onclick="toggleStatus({{ $companySection->id }}, {{ $companySection->is_active ? 'true' : 'false' }})"
                            class="px-4 py-2 text-sm font-medium rounded-md {{ $companySection->is_active ? 'bg-red-100 text-red-800 hover:bg-red-200' : 'bg-green-100 text-green-800 hover:bg-green-200' }} transition-colors duration-200 saudi-regular">
                        {{ $companySection->is_active ? 'إلغاء التفعيل' : 'تفعيل' }}
                    </button>
                </div>
                <div class="flex space-x-3 space-x-reverse">
                    <a href="{{ route('company-sections.edit', $companySection) }}" 
                       class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 saudi-regular">
                        تعديل
                    </a>
                    <form action="{{ route('company-sections.destroy', $companySection) }}" method="POST" class="inline-block" onsubmit="return confirm('هل أنت متأكد من حذف هذا القسم؟');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 saudi-regular">
                            حذف
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleStatus(sectionId, isActive) {
    fetch(`/admin/company-sections/${sectionId}/toggle-status`, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ is_active: !isActive })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('حدث خطأ أثناء تحديث الحالة.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('حدث خطأ في الاتصال بالخادم.');
    });
}
</script>
@endsection
