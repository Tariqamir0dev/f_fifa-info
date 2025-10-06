@extends('admin.layouts.app')

@section('title', 'تعديل الفرع')

@section('content')
<div class="p-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 saudi-bold">تعديل الفرع</h1>
            <p class="text-gray-600 mt-1 saudi-regular">تعديل بيانات الفرع</p>
        </div>
        <a href="{{ route('branches.index') }}" 
           class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg flex items-center space-x-2 space-x-reverse transition-colors duration-200">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span class="saudi-regular">العودة</span>
        </a>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-lg shadow p-6 form-container">
        <form action="{{ route('branches.update', $branch) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 saudi-regular mb-2">
                        اسم الفرع <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           value="{{ old('name', $branch->name) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 saudi-regular"
                           placeholder="مثل: فرع الرياض الرئيسي"
                           required>
                    @error('name')
                        <p class="mt-1 text-sm text-red-600 saudi-regular">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Branch Number -->
                <div>
                    <label for="branch_number" class="block text-sm font-medium text-gray-700 saudi-regular mb-2">
                        رقم الفرع <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="branch_number" 
                           name="branch_number" 
                           value="{{ old('branch_number', $branch->branch_number) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 saudi-regular"
                           placeholder="مثل: BR-001"
                           required>
                    @error('branch_number')
                        <p class="mt-1 text-sm text-red-600 saudi-regular">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Location -->
                <div class="md:col-span-2">
                    <label for="location" class="block text-sm font-medium text-gray-700 saudi-regular mb-2">
                        الموقع <span class="text-gray-400 text-xs">(اختياري)</span>
                    </label>
                    <input type="text" 
                           id="location" 
                           name="location" 
                           value="{{ old('location', $branch->location) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 saudi-regular"
                           placeholder="مثل: الرياض، المملكة العربية السعودية (اختياري)">
                    @error('location')
                        <p class="mt-1 text-sm text-red-600 saudi-regular">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Address -->
                <div class="md:col-span-2">
                    <label for="address" class="block text-sm font-medium text-gray-700 saudi-regular mb-2">
                        العنوان التفصيلي <span class="text-gray-400 text-xs">(اختياري)</span>
                    </label>
                    <textarea id="address" 
                              name="address" 
                              rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 saudi-regular"
                              placeholder="العنوان التفصيلي للفرع">{{ old('address', $branch->address) }}</textarea>
                    @error('address')
                        <p class="mt-1 text-sm text-red-600 saudi-regular">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Phone -->
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 saudi-regular mb-2">
                        رقم الهاتف <span class="text-gray-400 text-xs">(اختياري)</span>
                    </label>
                    <input type="tel" 
                           id="phone" 
                           name="phone" 
                           value="{{ old('phone', $branch->phone) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 saudi-regular"
                           placeholder="مثل: 0112345678">
                    @error('phone')
                        <p class="mt-1 text-sm text-red-600 saudi-regular">{{ $message }}</p>
                    @enderror
                </div>

                <!-- WhatsApp Phone -->
                <div>
                    <label for="whatsapp_phone" class="block text-sm font-medium text-gray-700 saudi-regular mb-2">
                        رقم الواتساب <span class="text-gray-400 text-xs">(اختياري)</span>
                    </label>
                    <input type="tel" 
                           id="whatsapp_phone" 
                           name="whatsapp_phone" 
                           value="{{ old('whatsapp_phone', $branch->whatsapp_phone) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 saudi-regular"
                           placeholder="مثل: 0501234567">
                    @error('whatsapp_phone')
                        <p class="mt-1 text-sm text-red-600 saudi-regular">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 saudi-regular mb-2">
                        البريد الإلكتروني <span class="text-gray-400 text-xs">(اختياري)</span>
                    </label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           value="{{ old('email', $branch->email) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 saudi-regular"
                           placeholder="مثل: riyadh@company.com">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600 saudi-regular">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Manager Name -->
                <div>
                    <label for="manager_name" class="block text-sm font-medium text-gray-700 saudi-regular mb-2">
                        اسم المدير <span class="text-gray-400 text-xs">(اختياري)</span>
                    </label>
                    <input type="text" 
                           id="manager_name" 
                           name="manager_name" 
                           value="{{ old('manager_name', $branch->manager_name) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 saudi-regular"
                           placeholder="اسم مدير الفرع">
                    @error('manager_name')
                        <p class="mt-1 text-sm text-red-600 saudi-regular">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Manager Phone -->
                <div>
                    <label for="manager_phone" class="block text-sm font-medium text-gray-700 saudi-regular mb-2">
                        هاتف المدير <span class="text-gray-400 text-xs">(اختياري)</span>
                    </label>
                    <input type="tel" 
                           id="manager_phone" 
                           name="manager_phone" 
                           value="{{ old('manager_phone', $branch->manager_phone) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 saudi-regular"
                           placeholder="مثل: 0501234567">
                    @error('manager_phone')
                        <p class="mt-1 text-sm text-red-600 saudi-regular">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Order -->
                <div>
                    <label for="order" class="block text-sm font-medium text-gray-700 saudi-regular mb-2">
                        ترتيب الفرع
                    </label>
                    <input type="number" 
                           id="order" 
                           name="order" 
                           value="{{ old('order', $branch->order) }}"
                           min="0"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 saudi-regular"
                           placeholder="0">
                    @error('order')
                        <p class="mt-1 text-sm text-red-600 saudi-regular">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Status -->
            <div>
                <label class="flex items-center">
                    <input type="checkbox" 
                           name="is_active" 
                           value="1" 
                           {{ old('is_active', $branch->is_active) ? 'checked' : '' }}
                           class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                    <span class="mr-2 text-sm text-gray-700 saudi-regular">فرع نشط</span>
                </label>
            </div>

            <!-- Submit Buttons -->
            <div class="form-actions">
                <div class="flex justify-end space-x-3 space-x-reverse">
                    <a href="{{ route('branches.index') }}" 
                       class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 saudi-regular">
                        إلغاء
                    </a>
                    <button type="submit" 
                            class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 saudi-regular btn-primary">
                        تحديث الفرع
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
