@extends('admin.layouts.app')

@section('title', 'تفاصيل المستخدم')

@section('content')
<div class="p-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 saudi-bold">تفاصيل المستخدم</h1>
            <p class="text-gray-600 mt-1 saudi-regular">عرض تفاصيل المستخدم</p>
        </div>
        <div class="flex space-x-3 space-x-reverse">
            <a href="{{ route('admin.users.edit', $user) }}" 
               class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg flex items-center space-x-2 space-x-reverse transition-colors duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                <span class="saudi-regular">تعديل</span>
            </a>
            <a href="{{ route('admin.users.index') }}" 
               class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg flex items-center space-x-2 space-x-reverse transition-colors duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span class="saudi-regular">العودة</span>
            </a>
        </div>
    </div>

    <!-- User Details -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center">
                <div class="flex-shrink-0 h-16 w-16">
                    <div class="h-16 w-16 rounded-full bg-indigo-100 flex items-center justify-center">
                        <span class="text-2xl font-bold text-indigo-600 saudi-bold">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </span>
                    </div>
                </div>
                <div class="mr-4">
                    <h3 class="text-lg font-medium text-gray-900 saudi-bold">{{ $user->name }}</h3>
                    <p class="text-sm text-gray-500 saudi-regular">{{ $user->email }}</p>
                </div>
                <div class="mr-auto">
                    <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full
                        {{ $user->role === 'admin' ? 'bg-red-100 text-red-800' : 
                           ($user->role === 'editor' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800') }}">
                        {{ $user->role_name }}
                    </span>
                </div>
                <div class="ml-4">
                    <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full
                        {{ $user->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $user->status_name }}
                    </span>
                </div>
            </div>
        </div>

        <div class="px-6 py-4">
            <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                <div>
                    <dt class="text-sm font-medium text-gray-500 saudi-regular">الاسم الكامل</dt>
                    <dd class="mt-1 text-sm text-gray-900 saudi-regular">{{ $user->name }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500 saudi-regular">البريد الإلكتروني</dt>
                    <dd class="mt-1 text-sm text-gray-900 saudi-regular">{{ $user->email }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500 saudi-regular">الصلاحية</dt>
                    <dd class="mt-1 text-sm text-gray-900 saudi-regular">{{ $user->role_name }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500 saudi-regular">حالة الحساب</dt>
                    <dd class="mt-1 text-sm text-gray-900 saudi-regular">{{ $user->status_name }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500 saudi-regular">تاريخ الإنشاء</dt>
                    <dd class="mt-1 text-sm text-gray-900 saudi-regular">{{ $user->created_at->format('Y-m-d H:i') }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500 saudi-regular">آخر تحديث</dt>
                    <dd class="mt-1 text-sm text-gray-900 saudi-regular">{{ $user->updated_at->format('Y-m-d H:i') }}</dd>
                </div>
            </dl>
        </div>
    </div>

    <!-- Actions -->
    <div class="mt-6 flex justify-end space-x-3 space-x-reverse">
        @if($user->id !== auth()->id())
        <button onclick="toggleUserStatus({{ $user->id }})" 
                class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 saudi-regular">
            {{ $user->is_active ? 'تعطيل الحساب' : 'تفعيل الحساب' }}
        </button>
        <button onclick="deleteUser({{ $user->id }})" 
                class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 saudi-regular">
            حذف المستخدم
        </button>
        @endif
    </div>
</div>

<!-- Toast Container -->
<div id="toastContainer" class="fixed top-4 right-4 z-50"></div>

<script>
// Delete user
function deleteUser(userId) {
    if (confirm('هل أنت متأكد من حذف هذا المستخدم؟')) {
        fetch(`/admin/users/${userId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast(data.success, 'success');
                setTimeout(() => {
                    window.location.href = '/admin/users';
                }, 1500);
            } else {
                showToast(data.error, 'error');
            }
        })
        .catch(error => {
            showToast('خطأ في حذف المستخدم', 'error');
        });
    }
}

// Toggle user status
function toggleUserStatus(userId) {
    fetch(`/admin/users/${userId}/toggle-status`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            showToast(data.error, 'error');
        }
    })
    .catch(error => {
        showToast('خطأ في تغيير حالة المستخدم', 'error');
    });
}

// Show toast notification
function showToast(message, type = 'info') {
    const container = document.getElementById('toastContainer');
    const toast = document.createElement('div');
    
    const bgColor = type === 'success' ? 'bg-green-500' : 
                   type === 'error' ? 'bg-red-500' : 'bg-blue-500';
    
    toast.className = `${bgColor} text-white px-6 py-3 rounded-lg shadow-lg mb-2 saudi-regular`;
    toast.textContent = message;
    
    container.appendChild(toast);
    
    setTimeout(() => {
        toast.remove();
    }, 3000);
}
</script>
@endsection
