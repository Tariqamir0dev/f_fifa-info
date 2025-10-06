@extends('admin.layouts.app')

@section('title', 'تعديل منصة التواصل')

@section('content')
<div class="p-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 saudi-bold">تعديل منصة التواصل</h1>
            <p class="text-gray-600 mt-1 saudi-regular">تعديل بيانات منصة التواصل الاجتماعي</p>
        </div>
        <a href="{{ route('social-media.index') }}" 
           class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg flex items-center space-x-2 space-x-reverse transition-colors duration-200">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span class="saudi-regular">العودة</span>
        </a>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-lg shadow p-6 form-container">
        <form action="{{ route('social-media.update', $socialMedia) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div class="social-platform-select">
                    <label for="name" class="block text-sm font-medium text-gray-700 saudi-regular mb-2">
                        اسم المنصة <span class="text-red-500">*</span>
                    </label>
                    <select id="name" 
                            name="name" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 saudi-regular"
                            required>
                        <option value="">اختر المنصة</option>
                        <option value="Facebook" {{ old('name', $socialMedia->name) == 'Facebook' ? 'selected' : '' }}>Facebook</option>
                        <option value="Instagram" {{ old('name', $socialMedia->name) == 'Instagram' ? 'selected' : '' }}>Instagram</option>
                        <option value="Twitter" {{ old('name', $socialMedia->name) == 'Twitter' ? 'selected' : '' }}>Twitter</option>
                        <option value="LinkedIn" {{ old('name', $socialMedia->name) == 'LinkedIn' ? 'selected' : '' }}>LinkedIn</option>
                        <option value="Snapchat" {{ old('name', $socialMedia->name) == 'Snapchat' ? 'selected' : '' }}>Snapchat</option>
                        <option value="TikTok" {{ old('name', $socialMedia->name) == 'TikTok' ? 'selected' : '' }}>TikTok</option>
                        <option value="YouTube" {{ old('name', $socialMedia->name) == 'YouTube' ? 'selected' : '' }}>YouTube</option>
                        <option value="Pinterest" {{ old('name', $socialMedia->name) == 'Pinterest' ? 'selected' : '' }}>Pinterest</option>
                        <option value="WhatsApp" {{ old('name', $socialMedia->name) == 'WhatsApp' ? 'selected' : '' }}>WhatsApp</option>
                        <option value="Telegram" {{ old('name', $socialMedia->name) == 'Telegram' ? 'selected' : '' }}>Telegram</option>
                        <option value="Threads" {{ old('name', $socialMedia->name) == 'Threads' ? 'selected' : '' }}>Threads</option>
                        <option value="Reddit" {{ old('name', $socialMedia->name) == 'Reddit' ? 'selected' : '' }}>Reddit</option>
                    </select>
                    @error('name')
                        <p class="mt-1 text-sm text-red-600 saudi-regular">{{ $message }}</p>
                    @enderror
                </div>

                <!-- URL -->
                <div>
                    <label for="url" class="block text-sm font-medium text-gray-700 saudi-regular mb-2">
                        رابط المنصة <span class="text-red-500">*</span>
                    </label>
                    <input type="url" 
                           id="url" 
                           name="url" 
                           value="{{ old('url', $socialMedia->url) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 saudi-regular"
                           placeholder="https://facebook.com/yourpage"
                           required>
                    @error('url')
                        <p class="mt-1 text-sm text-red-600 saudi-regular">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Color -->
                <div>
                    <label for="color" class="block text-sm font-medium text-gray-700 saudi-regular mb-2">
                        لون المنصة <span class="text-red-500">*</span>
                    </label>
                    <div class="flex items-center space-x-3 space-x-reverse">
                        <input type="color" 
                               id="color" 
                               name="color" 
                               value="{{ old('color', $socialMedia->color) }}"
                               class="h-10 w-16 border border-gray-300 rounded-md cursor-pointer">
                        <input type="text" 
                               id="color-text" 
                               value="{{ old('color', $socialMedia->color) }}"
                               class="flex-1 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 saudi-regular"
                               placeholder="#3b82f6">
                    </div>
                    @error('color')
                        <p class="mt-1 text-sm text-red-600 saudi-regular">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Order -->
                <div>
                    <label for="order" class="block text-sm font-medium text-gray-700 saudi-regular mb-2">
                        ترتيب المنصة
                    </label>
                    <input type="number" 
                           id="order" 
                           name="order" 
                           value="{{ old('order', $socialMedia->order) }}"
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
                           {{ old('is_active', $socialMedia->is_active) ? 'checked' : '' }}
                           class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                    <span class="mr-2 text-sm text-gray-700 saudi-regular">منصة نشطة</span>
                </label>
            </div>

            <!-- Submit Buttons -->
            <div class="form-actions">
                <div class="flex justify-end space-x-3 space-x-reverse">
                    <a href="{{ route('social-media.index') }}" 
                       class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 saudi-regular">
                        إلغاء
                    </a>
                    <button type="submit" 
                            class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 saudi-regular btn-primary">
                        تحديث المنصة
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
// Sync color inputs
document.getElementById('color').addEventListener('input', function() {
    document.getElementById('color-text').value = this.value;
});

document.getElementById('color-text').addEventListener('input', function() {
    document.getElementById('color').value = this.value;
});
</script>
@endsection
