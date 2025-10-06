@extends('admin.layouts.app')

@section('title', 'تعديل المستخدم')

@section('content')
<div class="p-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 saudi-bold">تعديل المستخدم</h1>
            <p class="text-gray-600 mt-1 saudi-regular">تعديل بيانات المستخدم</p>
        </div>
        <a href="{{ route('admin.users.index') }}" 
           class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg flex items-center space-x-2 space-x-reverse transition-colors duration-200">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span class="saudi-regular">العودة</span>
        </a>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-lg shadow p-6 form-container">
        <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 saudi-regular mb-2">
                        الاسم الكامل <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           value="{{ old('name', $user->name) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 saudi-regular"
                           placeholder="أدخل الاسم الكامل"
                           required>
                    @error('name')
                        <p class="mt-1 text-sm text-red-600 saudi-regular">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 saudi-regular mb-2">
                        البريد الإلكتروني <span class="text-red-500">*</span>
                    </label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           value="{{ old('email', $user->email) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 saudi-regular"
                           placeholder="example@domain.com"
                           required>
                    @error('email')
                        <p class="mt-1 text-sm text-red-600 saudi-regular">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 saudi-regular mb-2">
                        كلمة المرور الجديدة
                    </label>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 saudi-regular"
                           placeholder="اتركها فارغة إذا لم ترد تغيير كلمة المرور">
                    @error('password')
                        <p class="mt-1 text-sm text-red-600 saudi-regular">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password Confirmation -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 saudi-regular mb-2">
                        تأكيد كلمة المرور الجديدة
                    </label>
                    <input type="password" 
                           id="password_confirmation" 
                           name="password_confirmation" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 saudi-regular"
                           placeholder="أعد إدخال كلمة المرور الجديدة">
                </div>

                <!-- Role -->
                <div>
                    <label for="role" class="block text-sm font-medium text-gray-700 saudi-regular mb-2">
                        الصلاحية <span class="text-red-500">*</span>
                    </label>
                    <select id="role" 
                            name="role" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 saudi-regular"
                            required>
                        <option value="">اختر الصلاحية</option>
                        <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>مستخدم عادي</option>
                        <option value="editor" {{ old('role', $user->role) == 'editor' ? 'selected' : '' }}>محرر</option>
                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>مدير</option>
                    </select>
                    @error('role')
                        <p class="mt-1 text-sm text-red-600 saudi-regular">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label class="flex items-center">
                        <input type="checkbox" 
                               name="is_active" 
                               value="1" 
                               {{ old('is_active', $user->is_active) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        <span class="mr-2 text-sm text-gray-700 saudi-regular">حساب نشط</span>
                    </label>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="form-actions">
                <div class="flex justify-end space-x-3 space-x-reverse">
                    <a href="{{ route('admin.users.index') }}" 
                       class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 saudi-regular">
                        إلغاء
                    </a>
                    <button type="submit" 
                            class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 saudi-regular btn-primary">
                        تحديث المستخدم
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
