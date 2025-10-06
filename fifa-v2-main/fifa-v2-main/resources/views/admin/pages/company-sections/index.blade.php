@extends('admin.layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 saudi-bold">إدارة أقسام الشركة</h1>
            <p class="text-gray-600 mt-1 saudi-regular">إدارة أقسام الشركة والاتصال</p>
        </div>
        <div class="flex space-x-3 space-x-reverse">
            <a href="{{ route('company-sections.create') }}"
               class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg flex items-center space-x-2 space-x-reverse transition-colors duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                <span class="saudi-regular">إضافة قسم جديد</span>
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center space-x-4 space-x-reverse">
                <div class="flex-shrink-0 bg-indigo-100 text-indigo-600 rounded-full p-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <div>
                    <p class="text-gray-500 saudi-regular">إجمالي الأقسام</p>
                    <p class="text-2xl font-bold text-gray-900 saudi-bold">{{ $companySections->count() }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center space-x-4 space-x-reverse">
                <div class="flex-shrink-0 bg-green-100 text-green-600 rounded-full p-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-gray-500 saudi-regular">أقسام نشطة</p>
                    <p class="text-2xl font-bold text-gray-900 saudi-bold">{{ $companySections->where('is_active', true)->count() }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center space-x-4 space-x-reverse">
                <div class="flex-shrink-0 bg-red-100 text-red-600 rounded-full p-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-gray-500 saudi-regular">أقسام غير نشطة</p>
                    <p class="text-2xl font-bold text-gray-900 saudi-bold">{{ $companySections->where('is_active', false)->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Company Sections Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider saudi-regular">
                        الاسم
                    </th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider saudi-regular">
                        الوصف
                    </th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider saudi-regular">
                        الأيقونة
                    </th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider saudi-regular">
                        رقم التواصل
                    </th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider saudi-regular">
                        اللون
                    </th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider saudi-regular">
                        الترتيب
                    </th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider saudi-regular">
                        الحالة
                    </th>
                    <th scope="col" class="relative px-6 py-3">
                        <span class="sr-only">الإجراءات</span>
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($companySections as $section)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 saudi-regular">
                            {{ $section->name }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 saudi-regular">
                            {{ $section->short_description }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <div class="flex items-center justify-end" style="color: {{ $section->color }};">
                                {!! $section->icon_html !!}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 saudi-regular">
                            <a href="tel:{{ $section->formatted_contact_number }}" class="text-indigo-600 hover:text-indigo-900">
                                {{ $section->contact_number }}
                            </a>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 saudi-regular">
                            <div class="w-6 h-6 rounded-full" style="background-color: {{ $section->color }};"></div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 saudi-regular">
                            {{ $section->order }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 saudi-regular">
                            <button
                                data-id="{{ $section->id }}"
                                data-is-active="{{ $section->is_active ? 'true' : 'false' }}"
                                class="toggle-status-btn px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $section->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $section->is_active ? 'نشط' : 'غير نشط' }}
                            </button>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <a href="{{ route('company-sections.show', $section->id) }}" class="text-blue-600 hover:text-blue-900 mx-2 saudi-regular">عرض</a>
                            <a href="{{ route('company-sections.edit', $section->id) }}" class="text-indigo-600 hover:text-indigo-900 mx-2 saudi-regular">تعديل</a>
                            <form action="{{ route('company-sections.destroy', $section->id) }}" method="POST" class="inline-block" onsubmit="return confirm('هل أنت متأكد من حذف هذا القسم؟');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 mx-2 saudi-regular">حذف</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center saudi-regular">
                            لا توجد أقسام شركة متاحة.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.toggle-status-btn').forEach(button => {
            button.addEventListener('click', function() {
                const sectionId = this.dataset.id;
                const isActive = this.dataset.isActive === 'true';
                const buttonElement = this;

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
                        buttonElement.dataset.isActive = data.is_active ? 'true' : 'false';
                        if (data.is_active) {
                            buttonElement.classList.remove('bg-red-100', 'text-red-800');
                            buttonElement.classList.add('bg-green-100', 'text-green-800');
                            buttonElement.textContent = 'نشط';
                        } else {
                            buttonElement.classList.remove('bg-green-100', 'text-green-800');
                            buttonElement.classList.add('bg-red-100', 'text-red-800');
                            buttonElement.textContent = 'غير نشط';
                        }
                        showNotification('تم تحديث حالة القسم بنجاح!', 'success');
                    } else {
                        showNotification('حدث خطأ أثناء تحديث الحالة.', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('حدث خطأ في الاتصال بالخادم.', 'error');
                });
            });
        });
    });
</script>
@endpush
@endsection
