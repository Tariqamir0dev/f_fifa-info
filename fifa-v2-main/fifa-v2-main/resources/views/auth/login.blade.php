<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - لوحة تحكم عطارة فيفا</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Custom Saudi Font -->
    <link rel="stylesheet" href="{{ asset('assest/login/login.css') }}">

    
    <!-- Custom Tailwind Config -->
 <script src="{{ asset('assest/login/login.js') }}"></script>
    
   
</head>
<body class="login-bg">
    
    <!-- Container الرئيسي -->
    <div class="min-h-screen flex items-center justify-center px-4 py-12">
        
        <!-- بطاقة تسجيل الدخول -->
        <div class="login-card w-full max-w-md rounded-2xl p-8">
            
            <!-- الشعار والعنوان -->
            <div class="text-center mb-8">
                <!-- شعار الشركة -->
                <div class="logo-container w-24 h-24 rounded-2xl flex items-center justify-center mx-auto mb-6 overflow-hidden">
                    <img src="../assest/logo.jpeg" alt="عطارة فيفا" class="w-full h-full object-cover">
                </div>
                
                <!-- العنوان -->
                <h1 class="text-2xl saudi-bold text-gradient mb-2">مرحباً بك</h1>
                <p class="text-gray-600 saudi-regular text-sm">سجل دخولك للوصول إلى لوحة التحكم</p>
            </div>
            
            <!-- نموذج تسجيل الدخول -->
            <form id="loginForm" method="POST" class="space-y-6" action="{{ route('login') }}">
                @csrf
                
                <!-- البريد الإلكتروني -->
                <div class="input-group">
                    <label for="email" class="field-label saudi-bold">
                        البريد الإلكتروني
                    </label>
                    <div class="input-container">
                        <div class="input-icon-container">
                            <div class="input-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        </div>
                        <input type="email"
                               id="email"
                               name="email"
                               required
                               class="form-input saudi-regular"
                               placeholder="أدخل البريد الإلكتروني"
                               value="{{ old('email') }}">
                        <div class="input-underline"></div>
                    </div>
                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- كلمة المرور -->
                <div class="input-group">
                    <label for="password" class="field-label saudi-bold">
                        كلمة المرور
                    </label>
                    <div class="input-container">
                        <div class="input-icon-container">
                            <div class="input-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                        </div>
                        <input type="password" 
                               id="password" 
                               name="password"
                               required
                               class="form-input saudi-regular"
                               placeholder="أدخل كلمة المرور">
                        <button type="button" 
                                id="showPasswordToggle"
                                class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors duration-200 z-10">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                        <div class="input-underline"></div>
                    </div>
                </div>
                
                <!-- خيارات إضافية -->
                <div class="flex items-center justify-between">
                    <label class="flex items-center">
                        <input type="checkbox" 
                               id="rememberMe"
                               class="w-4 h-4 text-primary bg-gray-100 border-gray-300 rounded focus:ring-primary focus:ring-2">
                        <span class="mr-2 text-sm saudi-regular text-gray-600">تذكرني</span>
                    </label>
                </div>
                
                <!-- زر تسجيل الدخول -->
                <button type="submit" 
                        id="loginButton"
                        class="btn-login w-full py-3 px-4 rounded-xl text-white saudi-bold text-lg focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2">
                    <span id="loginButtonText">تسجيل الدخول</span>
                    <div id="loginSpinner" class="loading-spinner hidden w-5 h-5 border-2 border-white border-t-transparent rounded-full mx-auto"></div>
                </button>
                
                <!-- رسالة الخطأ -->
                <div id="errorMessage" class="hidden bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm saudi-regular"></div>
            </form>
            
            <!-- معلومات إضافية -->
            <div class="mt-8 pt-6 border-t border-gray-200">
                <div class="text-center">
                    <p class="text-xs text-gray-500 saudi-regular">
                        جميع الحقوق محفوظة<br>
                        <span class="saudi-bold text-primary">شركة عطارة فيفا 2025</span>
                    </p>
                    <p class="text-xs text-gray-400 saudi-regular mt-2">
تصميم وبرمجة <span class="saudi-bold text-primary">فريق عطارة فيفا</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- حاوية الإشعارات -->
    <div id="toast-container" class="fixed top-4 right-4 z-50 space-y-2"></div>
    
 <script>
    document.addEventListener('DOMContentLoaded', () => {
        const loginForm = document.getElementById('loginForm');
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const rememberMeCheckbox = document.getElementById('rememberMe');
        const errorMessage = document.getElementById('errorMessage');
        const showPasswordToggle = document.getElementById('showPasswordToggle');
        const loginButton = document.getElementById('loginButton');
        const loginButtonText = document.getElementById('loginButtonText');
        const loginSpinner = document.getElementById('loginSpinner');

        // تم إيقاف استخدام validCredentials القديم
        // const validCredentials = [
        //     { username: 'admin', password: 'admin123' },
        //     { username: 'fyfa', password: 'fyfa2025' },
        //     { username: 'manager', password: 'manager123' }
        // ];

        // تبديل إظهار/إخفاء كلمة المرور
        showPasswordToggle.addEventListener('click', () => {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            const icon = showPasswordToggle.querySelector('svg');
            if (type === 'text') {
                icon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"/>
                `;
            } else {
                icon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                `;
            }
        });






        // دالة عرض الإشعارات
        function showToast(message, type = 'info') {
            const toast = document.createElement('div');
            toast.className = `toast bg-white border-l-4 p-4 rounded-lg shadow-lg max-w-sm`;
            
            const colors = {
                success: 'border-green-500',
                error: 'border-red-500',
                warning: 'border-yellow-500',
                info: 'border-blue-500'
            };
            
            toast.classList.add(colors[type] || colors.info);
            
            toast.innerHTML = `
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        ${type === 'success' ? 
                            '<svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>' :
                            '<svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>'
                        }
                    </div>
                    <div class="mr-3">
                        <p class="text-sm saudi-regular text-gray-800">${message}</p>
                    </div>
                </div>
            `;
            
            document.getElementById('toast-container').appendChild(toast);
            
            // إزالة الإشعار بعد 4 ثوان
            setTimeout(() => {
                toast.style.animation = 'slideOutRight 0.3s ease-in-out';
                setTimeout(() => {
                    if (toast.parentNode) {
                        toast.parentNode.removeChild(toast);
                    }
                }, 300);
            }, 4000);
        }

        // إضافة تأثيرات تفاعلية للحقول
        [usernameInput, passwordInput].forEach(input => {
            input.addEventListener('focus', () => {
                input.parentElement.classList.add('focused');
            });
            
            input.addEventListener('blur', () => {
                input.parentElement.classList.remove('focused');
            });
        });
    });
</script>

    
    <style>
        @keyframes slideOutRight {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }
    </style>
</body>
</html>