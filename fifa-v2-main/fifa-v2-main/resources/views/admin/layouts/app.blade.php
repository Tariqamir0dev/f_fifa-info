<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>لوحة تحكم عطارة فيفا</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/jpeg" href="../assest/logo.jpeg">
    <link rel="shortcut icon" type="image/jpeg" href="../assest/logo.jpeg">
    <link rel="apple-touch-icon" href="../assest/logo.jpeg">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Custom Saudi Font -->
    <style>
        @font-face {
            font-family: 'Saudi';
            src: url('{{ asset('assest/font/Saudi-Regular.ttf') }}') format('truetype');
            font-weight: 400;
            font-style: normal;
            font-display: swap;
        }
        
        @font-face {
            font-family: 'Saudi';
            src: url('../assest/font/Saudi-Bold.ttf') format('truetype');
            font-weight: 700;
            font-style: normal;
            font-display: swap;
        }
    </style>
    
    <!-- Custom Tailwind Config -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'saudi': ['Saudi', 'Tajawal', 'sans-serif'],
                        'tajawal': ['Tajawal', 'sans-serif'],
                    },
                    colors: {
                        'primary': 'hsl(35, 25%, 28%)',
                        'secondary': 'hsl(50, 25%, 55%)',
                        'luxury-gold': 'hsl(45, 45%, 65%)',
                        'admin-primary': 'hsl(220, 70%, 50%)',
                        'admin-secondary': 'hsl(220, 60%, 60%)',
                        'admin-accent': 'hsl(220, 80%, 40%)',
                    }
                }
            }
        }
    </script>
    
    <!-- Admin Panel Styles -->
    <link rel="stylesheet" href="{{ asset('admin/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/user-management.css') }}">
    <link rel="stylesheet" href="{{ asset('css/social-media-dropdown.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-forms.css') }}">
</head>
<body class="bg-gray-100 font-saudi min-h-screen" data-current-route="{{ $currentRoute ?? 'dashboard' }}">
    
    <!-- Developer Credit Bar -->
    <div class="fixed bottom-0 left-0 right-0 z-30 bg-white text-gray-800 py-2 px-4 shadow-lg developer-credit-bar border-t border-gray-200">
        <div class="max-w-7xl mx-auto flex justify-center items-center">
            <span class="text-sm font-medium text-gray-600">تصميم وبرمجة</span>
            <a href="https://wa.me/96538848789" target="_blank" class="mr-2 text-amber-800 hover:text-amber-900 font-bold text-base transition-all duration-200 hover:underline">
               فريق عطارة فيفا 
            </a>
        </div>
    </div>
    
    <!-- Loading Screen -->
    {{-- <div id="loading-screen" class="fixed inset-0 bg-gradient-to-br from-gray-50 to-gray-100 z-50 flex items-center justify-center">
        <div class="text-center">
            <!-- Logo -->
            <div class="w-20 h-20 bg-gradient-to-br from-primary to-secondary rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            
            <!-- Loading Spinner -->
            <div class="animate-spin rounded-full h-16 w-16 border-b-2 border-primary mx-auto mb-6"></div>
            
            <!-- Loading Text -->
            <p class="text-primary saudi-bold text-xl mb-2">جاري تحميل لوحة التحكم...</p>
            <p class="text-gray-500 saudi-regular text-sm mb-8">عطارة فيفا</p>
            
            <!-- Developer Info -->
            <div class="mt-8 pt-6 border-t border-gray-200">
                <p class="text-xs text-gray-400 saudi-regular">تطوير وبرمجة</p>
                <p class="text-sm text-primary saudi-bold">فريق عطارة فيفا</p>
            </div>
        </div>
    </div> --}}

    <!-- Main Admin Container -->
    <div class="flex h-screen overflow-hidden">
        <!-- Admin Sidebar -->
        <x-admin-sidebar :current-route="$currentRoute ?? 'dashboard'" />
        
        <!-- Mobile Menu Button -->
        <x-mobile-menu-button />
        
        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col overflow-hidden lg:mr-64">
            <div class="flex-1 overflow-y-auto pb-16">
                @yield('content')
            </div>
        </div>
    </div>

    <!-- Toast Notifications -->
    <div id="toast-container" class="fixed top-4 right-4 z-50 space-y-2">
        <!-- Toast notifications will be added here -->
    </div>

    <!-- Modal for Adding/Editing Items -->
    <div id="modal-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div id="modal-content" class="bg-white rounded-xl shadow-xl max-w-md w-full max-h-screen overflow-y-auto">
                <!-- Modal content will be loaded here -->
            </div>
        </div>
    </div>

    <!-- JavaScript الموحد -->
    <script src="admin-unified.js"></script>
    <script src="{{ asset('js/admin-sidebar.js') }}"></script>
    <script src="{{ asset('js/admin-forms.js') }}"></script>
    <script src="{{ asset('js/social-media-dropdown.js') }}"></script>
</body>
</html>
