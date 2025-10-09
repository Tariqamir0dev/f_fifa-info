@extends('admin.layouts.app', ['currentRoute' => 'dashboard'])
@section('content')
<!-- Top Header -->
<header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-30">
    <!-- Desktop Header -->
    <div class="hidden lg:flex items-center justify-between px-6 py-4">
        <div class="flex items-center space-x-4 space-x-reverse">
            <h1 class="text-2xl font-bold text-gray-800 saudi-bold">لوحة التحكم</h1>
            <span class="text-sm text-gray-500 saudi-regular">مرحباً، {{ auth()->user()->name ?? 'مستخدم' }}</span>
        </div>
        
        <div class="flex items-center space-x-4 space-x-reverse">
            <!-- Notifications -->
            <button class="p-2 rounded-lg text-gray-600 hover:bg-gray-100 transition-colors duration-200 relative">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full"></span>
            </button>
            
            <!-- User Avatar -->
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                </svg>
            </div>
        </div>
    </div>
    
    <!-- Mobile Header -->
    <div class="lg:hidden">
        <div class="flex items-center justify-between px-4 py-3">
            <div class="flex-1 text-center">
                <h2 class="saudi-bold text-lg text-gray-800">لوحة التحكم</h2>
            </div>
        </div>
    </div>
</header>

<!-- Content Area -->
<main class="flex-1 overflow-y-auto p-6">
    <!-- Welcome Section -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 saudi-bold mb-2">مرحباً، {{ auth()->user()->name ?? 'مستخدم' }}</h1>
        <p class="text-gray-600 saudi-regular">مرحباً بك في لوحة تحكم عطارة فيفا</p>
    </div>

    <!-- Visit Statistics Widget -->
    <div class="bg-gradient-to-br from-white to-gray-50 rounded-xl shadow-sm border-2 border-[#a4a46b] p-6 mb-8">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6 pb-4 border-b-2 border-[#a4a46b]/20">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-[#a4a46b] to-[#64564a] rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-[#64564a] saudi-bold">إحصائيات الموقع اليوم</h2>
                    <p class="text-sm text-gray-600 saudi-regular">بيانات حقيقية ومباشرة</p>
                </div>
            </div>
            <a href="{{ route('admin.analytics.index') }}" class="text-[#a4a46b] hover:text-[#64564a] text-sm font-medium saudi-bold transition-colors duration-200 flex items-center gap-1">
                عرض التفاصيل
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-4">
            <!-- Total Visitors -->
            <div class="bg-white rounded-lg border border-gray-200 p-4 hover:border-[#a4a46b] hover:shadow-md transition-all duration-200 group">
                <div class="flex items-center gap-2 mb-2">
                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center group-hover:bg-blue-200 transition-colors duration-200">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </div>
                    <p class="text-xs text-gray-600 saudi-regular">الزوار الكلي</p>
                </div>
                <p class="text-2xl font-bold text-[#64564a] saudi-bold">{{ number_format($visitStats['today_total']) }}</p>
                <p class="text-xs text-gray-500 saudi-regular mt-1">{{ number_format($visitStats['today_unique']) }} فريد</p>
            </div>

            <!-- Mobile Visitors -->
            <div class="bg-white rounded-lg border border-gray-200 p-4 hover:border-[#a4a46b] hover:shadow-md transition-all duration-200 group">
                <div class="flex items-center gap-2 mb-2">
                    <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center group-hover:bg-green-200 transition-colors duration-200">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <p class="text-xs text-gray-600 saudi-regular">من الهواتف</p>
                </div>
                <p class="text-2xl font-bold text-[#64564a] saudi-bold">{{ number_format($visitStats['mobile_visits']) }}</p>
                <p class="text-xs text-gray-500 saudi-regular mt-1">Mobile</p>
            </div>

            <!-- Desktop Visitors -->
            <div class="bg-white rounded-lg border border-gray-200 p-4 hover:border-[#a4a46b] hover:shadow-md transition-all duration-200 group">
                <div class="flex items-center gap-2 mb-2">
                    <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center group-hover:bg-purple-200 transition-colors duration-200">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <p class="text-xs text-gray-600 saudi-regular">من المكتبي</p>
                </div>
                <p class="text-2xl font-bold text-[#64564a] saudi-bold">{{ number_format($visitStats['desktop_visits']) }}</p>
                <p class="text-xs text-gray-500 saudi-regular mt-1">Desktop</p>
            </div>

            <!-- Top OS -->
            <div class="bg-white rounded-lg border border-gray-200 p-4 hover:border-[#a4a46b] hover:shadow-md transition-all duration-200 group">
                <div class="flex items-center gap-2 mb-2">
                    <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center group-hover:bg-orange-200 transition-colors duration-200">
                        <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                        </svg>
                    </div>
                    <p class="text-xs text-gray-600 saudi-regular">أكثر نظام</p>
                </div>
                <p class="text-lg font-bold text-[#64564a] saudi-bold truncate">{{ $visitStats['top_os'] }}</p>
                <p class="text-xs text-gray-500 saudi-regular mt-1">{{ number_format($visitStats['top_os_count']) }} زيارة</p>
            </div>

            <!-- Top Page -->
            <div class="bg-white rounded-lg border border-gray-200 p-4 hover:border-[#a4a46b] hover:shadow-md transition-all duration-200 group">
                <div class="flex items-center gap-2 mb-2">
                    <div class="w-8 h-8 bg-pink-100 rounded-lg flex items-center justify-center group-hover:bg-pink-200 transition-colors duration-200">
                        <svg class="w-5 h-5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <p class="text-xs text-gray-600 saudi-regular">أكثر صفحة</p>
                </div>
                <p class="text-sm font-bold text-[#64564a] saudi-bold truncate" title="{{ $visitStats['top_page'] }}">{{ Str::limit($visitStats['top_page'], 15) }}</p>
                <p class="text-xs text-gray-500 saudi-regular mt-1">{{ number_format($visitStats['top_page_visits']) }} زيارة</p>
            </div>
        </div>

        <!-- View Details Button -->
        <div class="mt-6 text-center">
            <a href="{{ route('admin.analytics.index') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-[#a4a46b] text-white rounded-lg hover:bg-[#64564a] transition-colors duration-200 saudi-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                عرض الإحصائيات الكاملة
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Branches -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 saudi-regular mb-1">إجمالي الفروع</p>
                    <p class="text-2xl saudi-bold text-blue-600">{{ $stats['branches']['total'] }}</p>
                    <p class="text-xs {{ $stats['branches']['growth'] >= 0 ? 'text-green-600' : 'text-red-600' }} saudi-regular">
                        {{ $stats['branches']['growth'] >= 0 ? '+' : '' }}{{ $stats['branches']['growth'] }}% من الشهر الماضي
                    </p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Content -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 saudi-regular mb-1">إجمالي المحتوى</p>
                    <p class="text-2xl saudi-bold text-green-600">{{ $stats['content']['total'] }}</p>
                    <p class="text-xs {{ $stats['content']['growth'] >= 0 ? 'text-green-600' : 'text-red-600' }} saudi-regular">
                        {{ $stats['content']['growth'] >= 0 ? '+' : '' }}{{ $stats['content']['growth'] }}% من الشهر الماضي
                    </p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Sections -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 saudi-regular mb-1">أقسام الشركة</p>
                    <p class="text-2xl saudi-bold text-purple-600">{{ $stats['sections']['total'] }}</p>
                    <p class="text-xs {{ $stats['sections']['growth'] >= 0 ? 'text-green-600' : 'text-red-600' }} saudi-regular">
                        {{ $stats['sections']['growth'] >= 0 ? '+' : '' }}{{ $stats['sections']['growth'] }}% من الشهر الماضي
                    </p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Users -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 saudi-regular mb-1">إجمالي المستخدمين</p>
                    <p class="text-2xl saudi-bold text-orange-600">{{ $stats['users']['total'] }}</p>
                    <p class="text-xs {{ $stats['users']['growth'] >= 0 ? 'text-green-600' : 'text-red-600' }} saudi-regular">
                        {{ $stats['users']['growth'] >= 0 ? '+' : '' }}{{ $stats['users']['growth'] }}% من الشهر الماضي
                    </p>
                </div>
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <!-- Add New Branch -->
        <a href="{{ route('branches.create') }}" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow duration-200 block">
            <div class="flex items-center space-x-4 space-x-reverse">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 saudi-bold">إضافة فرع جديد</h3>
                    <p class="text-sm text-gray-500 saudi-regular">إضافة فرع جديد للشركة</p>
                </div>
            </div>
        </a>

        <!-- Manage Content -->
        <a href="{{ route('content.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow duration-200 block">
            <div class="flex items-center space-x-4 space-x-reverse">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 saudi-bold">إدارة المحتوى</h3>
                    <p class="text-sm text-gray-500 saudi-regular">عرض وإدارة محتوى الموقع</p>
                </div>
            </div>
        </a>

        <!-- Manage Company Sections -->
        <a href="{{ route('company-sections.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow duration-200 block">
            <div class="flex items-center space-x-4 space-x-reverse">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 saudi-bold">أقسام الشركة</h3>
                    <p class="text-sm text-gray-500 saudi-regular">إدارة أقسام الشركة</p>
                </div>
            </div>
        </a>
    </div>

    <!-- Recent Activity -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h2 class="text-xl font-bold text-gray-800 saudi-bold mb-6">النشاط الأخير</h2>
        <div class="space-y-4">
            @forelse($recentActivity as $activity)
                <div class="flex items-center space-x-4 space-x-reverse">
                    <div class="w-10 h-10 bg-{{ $activity['color'] }}-100 rounded-full flex items-center justify-center">
                        @if($activity['icon'] === 'branch')
                            <svg class="w-5 h-5 text-{{ $activity['color'] }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        @elseif($activity['icon'] === 'content')
                            <svg class="w-5 h-5 text-{{ $activity['color'] }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        @elseif($activity['icon'] === 'section')
                            <svg class="w-5 h-5 text-{{ $activity['color'] }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                            </svg>
                        @elseif($activity['icon'] === 'user')
                            <svg class="w-5 h-5 text-{{ $activity['color'] }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                            </svg>
                        @endif
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-800 saudi-bold">{{ $activity['title'] }}</p>
                        <p class="text-xs text-gray-500 saudi-regular">{{ $activity['time']->diffForHumans() }}</p>
                    </div>
                </div>
            @empty
                <div class="text-center py-8">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    <p class="text-gray-500 saudi-regular">لا يوجد نشاط حديث</p>
                </div>
            @endforelse
        </div>
    </div>
</main>
@endsection
