@extends('admin.layouts.app')

@section('title', 'إضافة منصة تواصل جديدة')

@section('content')
<div class="p-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 saudi-bold">إضافة منصة تواصل جديدة</h1>
            <p class="text-gray-600 mt-1 saudi-regular">أضف منصة تواصل اجتماعي جديدة</p>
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
    <div class="fifa-form-container">
        <h1 class="fifa-form-title">إضافة منصة تواصل جديدة</h1>
        <p class="fifa-form-subtitle">أضف منصة تواصل اجتماعي جديدة</p>
        
        <form action="{{ route('social-media.store') }}" method="POST">
            @csrf
            
            <div class="fifa-form-grid fifa-form-grid-2">
                <!-- Name -->
                <div class="fifa-form-group">
                    <label for="name" class="fifa-form-label required">اسم المنصة</label>
                    <select id="name" 
                            name="name" 
                            class="fifa-form-select"
                            required>
                        <option value="">اختر المنصة</option>
                        <option value="Facebook" {{ old('name') == 'Facebook' ? 'selected' : '' }}>Facebook</option>
                        <option value="Instagram" {{ old('name') == 'Instagram' ? 'selected' : '' }}>Instagram</option>
                        <option value="Twitter" {{ old('name') == 'Twitter' ? 'selected' : '' }}>Twitter</option>
                        <option value="LinkedIn" {{ old('name') == 'LinkedIn' ? 'selected' : '' }}>LinkedIn</option>
                        <option value="Snapchat" {{ old('name') == 'Snapchat' ? 'selected' : '' }}>Snapchat</option>
                        <option value="TikTok" {{ old('name') == 'TikTok' ? 'selected' : '' }}>TikTok</option>
                        <option value="YouTube" {{ old('name') == 'YouTube' ? 'selected' : '' }}>YouTube</option>
                        <option value="Pinterest" {{ old('name') == 'Pinterest' ? 'selected' : '' }}>Pinterest</option>
                        <option value="WhatsApp" {{ old('name') == 'WhatsApp' ? 'selected' : '' }}>WhatsApp</option>
                        <option value="Telegram" {{ old('name') == 'Telegram' ? 'selected' : '' }}>Telegram</option>
                        <option value="Threads" {{ old('name') == 'Threads' ? 'selected' : '' }}>Threads</option>
                        <option value="Reddit" {{ old('name') == 'Reddit' ? 'selected' : '' }}>Reddit</option>
                    </select>
                    @error('name')
                        <p class="fifa-form-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- URL -->
                <div class="fifa-form-group">
                    <label for="url" class="fifa-form-label required">رابط المنصة</label>
                    <input type="url" 
                           id="url" 
                           name="url" 
                           value="{{ old('url') }}"
                           class="fifa-form-input"
                           placeholder="https://facebook.com/yourpage"
                           required>
                    @error('url')
                        <p class="fifa-form-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Color -->
                <div class="fifa-form-group">
                    <label for="color" class="fifa-form-label required">لون المنصة</label>
                    <div class="fifa-color-group">
                        <input type="color" 
                               id="color" 
                               name="color" 
                               value="{{ old('color', '#3b82f6') }}"
                               class="fifa-color-picker">
                        <input type="text" 
                               id="color-text" 
                               value="{{ old('color', '#3b82f6') }}"
                               class="fifa-color-text fifa-form-input"
                               placeholder="#3b82f6">
                    </div>
                    @error('color')
                        <p class="fifa-form-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Order -->
                <div class="fifa-form-group">
                    <label for="order" class="fifa-form-label">ترتيب المنصة</label>
                    <input type="number" 
                           id="order" 
                           name="order" 
                           value="{{ old('order', 0) }}"
                           min="0"
                           class="fifa-form-input"
                           placeholder="0">
                    @error('order')
                        <p class="fifa-form-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Status -->
            <div class="fifa-form-group">
                <div class="fifa-checkbox-group">
                    <input type="checkbox" 
                           id="is_active" 
                           name="is_active" 
                           value="1" 
                           {{ old('is_active', true) ? 'checked' : '' }}
                           class="fifa-checkbox">
                    <label for="is_active" class="fifa-checkbox-label">منصة نشطة</label>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="fifa-form-actions">
                <a href="{{ route('social-media.index') }}" class="fifa-btn fifa-btn-secondary">
                    إلغاء
                </a>
                <button type="submit" class="fifa-btn fifa-btn-primary">
                    إضافة المنصة
                </button>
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
