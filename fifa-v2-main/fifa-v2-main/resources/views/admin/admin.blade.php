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
                <span class="text-white font-bold text-sm">
                    {{ substr(auth()->user()->name ?? 'مستخدم', 0, 1) }}
                </span>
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
