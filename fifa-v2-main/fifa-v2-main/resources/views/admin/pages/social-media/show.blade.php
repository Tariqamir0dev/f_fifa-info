@extends('admin.layouts.app')

@section('title', 'عرض منصة التواصل')

@section('content')
<div class="p-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 saudi-bold">عرض منصة التواصل</h1>
            <p class="text-gray-600 mt-1 saudi-regular">تفاصيل منصة التواصل الاجتماعي</p>
        </div>
        <div class="flex space-x-3 space-x-reverse">
            <a href="{{ route('social-media.edit', $socialMedia) }}" 
               class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg flex items-center space-x-2 space-x-reverse transition-colors duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                <span class="saudi-regular">تعديل</span>
            </a>
            <a href="{{ route('social-media.index') }}" 
               class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg flex items-center space-x-2 space-x-reverse transition-colors duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span class="saudi-regular">العودة</span>
            </a>
        </div>
    </div>

    <!-- Social Media Details -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center">
                <div class="flex-shrink-0 h-16 w-16">
                    <div class="h-16 w-16 rounded-full flex items-center justify-center" style="background-color: {{ $socialMedia->color }}20; color: {{ $socialMedia->color }}">
                        <span class="text-2xl font-bold">{{ strtoupper(substr($socialMedia->name, 0, 1)) }}</span>
                    </div>
                </div>
                <div class="mr-4">
                    <h3 class="text-lg font-medium text-gray-900 saudi-bold">{{ $socialMedia->name }}</h3>
                    <p class="text-sm text-gray-500 saudi-regular">منصة تواصل اجتماعي</p>
                </div>
                <div class="mr-auto">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $socialMedia->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $socialMedia->is_active ? 'نشط' : 'غير نشط' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="px-6 py-4">
            <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                <div>
                    <dt class="text-sm font-medium text-gray-500 saudi-regular">اسم المنصة</dt>
                    <dd class="mt-1 text-sm text-gray-900 saudi-regular">{{ $socialMedia->name }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500 saudi-regular">الرابط</dt>
                    <dd class="mt-1 text-sm text-gray-900 saudi-regular">
                        <a href="{{ $socialMedia->formatted_url }}" target="_blank" 
                           class="text-indigo-600 hover:text-indigo-900 saudi-regular">
                            {{ $socialMedia->url }}
                            <svg class="inline w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                        </a>
                    </dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500 saudi-regular">اللون</dt>
                    <dd class="mt-1 flex items-center">
                        <div class="h-6 w-6 rounded-full border border-gray-300" style="background-color: {{ $socialMedia->color }}"></div>
                        <span class="mr-2 text-sm text-gray-900 saudi-regular">{{ $socialMedia->color }}</span>
                    </dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500 saudi-regular">الترتيب</dt>
                    <dd class="mt-1 text-sm text-gray-900 saudi-regular">{{ $socialMedia->order }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500 saudi-regular">تاريخ الإنشاء</dt>
                    <dd class="mt-1 text-sm text-gray-900 saudi-regular">{{ $socialMedia->created_at->format('Y-m-d H:i') }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500 saudi-regular">آخر تحديث</dt>
                    <dd class="mt-1 text-sm text-gray-900 saudi-regular">{{ $socialMedia->updated_at->format('Y-m-d H:i') }}</dd>
                </div>
            </dl>
        </div>

        <!-- Icon Preview -->
        <div class="px-6 py-4 border-t border-gray-200">
            <h4 class="text-sm font-medium text-gray-500 saudi-regular mb-3">معاينة الأيقونة</h4>
            <div class="flex items-center space-x-4 space-x-reverse">
                <div class="h-12 w-12 rounded-full flex items-center justify-center" style="background-color: {{ $socialMedia->color }}20; color: {{ $socialMedia->color }}">
                    {!! $socialMedia->icon_html !!}
                </div>
                <div class="h-8 w-8 rounded flex items-center justify-center" style="background-color: {{ $socialMedia->color }}20; color: {{ $socialMedia->color }}">
                    {!! $socialMedia->icon_html !!}
                </div>
                <div class="h-6 w-6 rounded flex items-center justify-center" style="background-color: {{ $socialMedia->color }}20; color: {{ $socialMedia->color }}">
                    {!! $socialMedia->icon_html !!}
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
            <div class="flex justify-between items-center">
                <div class="flex space-x-3 space-x-reverse">
                    <button onclick="toggleStatus({{ $socialMedia->id }})" 
                            class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white {{ $socialMedia->is_active ? 'bg-red-600 hover:bg-red-700' : 'bg-green-600 hover:bg-green-700' }} focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors duration-200">
                        {{ $socialMedia->is_active ? 'إلغاء تفعيل' : 'تفعيل' }}
                    </button>
                </div>
                <div class="flex space-x-3 space-x-reverse">
                    <a href="{{ route('social-media.edit', $socialMedia) }}" 
                       class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors duration-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        تعديل
                    </a>
                    <button onclick="deleteMedia({{ $socialMedia->id }})" 
                            class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors duration-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        حذف
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                </svg>
            </div>
            <h3 class="text-lg leading-6 font-medium text-gray-900 saudi-regular mt-4">تأكيد الحذف</h3>
            <div class="mt-2 px-7 py-3">
                <p class="text-sm text-gray-500 saudi-regular">هل أنت متأكد من حذف هذه المنصة؟ لا يمكن التراجع عن هذا الإجراء.</p>
            </div>
            <div class="items-center px-4 py-3">
                <button id="confirmDelete" class="px-4 py-2 bg-red-500 text-white text-base font-medium rounded-md w-24 mr-2 shadow-sm hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-300">
                    حذف
                </button>
                <button onclick="closeDeleteModal()" class="px-4 py-2 bg-gray-500 text-white text-base font-medium rounded-md w-24 shadow-sm hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-300">
                    إلغاء
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let mediaToDelete = null;

function toggleStatus(mediaId) {
    fetch(`/admin/social-media/${mediaId}/toggle-status`, {
        method: 'PATCH',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        },
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}

function deleteMedia(mediaId) {
    mediaToDelete = mediaId;
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
    mediaToDelete = null;
}

document.getElementById('confirmDelete').addEventListener('click', function() {
    if (mediaToDelete) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/social-media/${mediaToDelete}`;
        
        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        
        const tokenField = document.createElement('input');
        tokenField.type = 'hidden';
        tokenField.name = '_token';
        tokenField.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        form.appendChild(methodField);
        form.appendChild(tokenField);
        document.body.appendChild(form);
        form.submit();
    }
});
</script>
@endsection
