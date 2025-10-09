@props(['currentRoute' => ''])

<div id="admin-sidebar" class="fixed inset-y-0 right-0 z-50 w-64 bg-white shadow-xl transform translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">
    <!-- Sidebar Header -->
    <div class="flex items-center justify-between p-6 border-b border-gray-200">
        <div class="flex items-center space-x-3 space-x-reverse">
            <div class="w-10 h-10 rounded-lg overflow-hidden shadow-md bg-gradient-to-br from-blue-500 to-blue-600">
                <img src="{{ asset('assest/logo.jpeg') }}" alt="لوحة التحكم" class="w-full h-full object-cover">
            </div>
            <div>
                <h1 class="text-lg font-bold text-gray-800 saudi-bold">لوحة التحكم</h1>
                <p class="text-xs text-gray-500 saudi-regular">عطارة فيفا</p>
            </div>
        </div>
        
        <!-- Mobile Close Button -->
        <button onclick="toggleSidebar()" 
                class="lg:hidden p-2 rounded-lg text-gray-500 hover:text-gray-700 hover:bg-gray-100 transition-colors duration-200">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <!-- User Info -->
    <div class="p-6 border-b border-gray-200">
        <div class="flex items-center space-x-3 space-x-reverse">
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-800 saudi-bold">{{ auth()->user()->name ?? 'مستخدم' }}</p>
                <p class="text-xs text-gray-500 saudi-regular">مدير النظام</p>
            </div>
        </div>
    </div>

    <!-- Navigation Menu -->
    <nav class="flex-1 px-4 py-6 space-y-2">
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}" 
           class="nav-item flex items-center space-x-3 space-x-reverse px-4 py-3 rounded-lg text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-all duration-200 group {{ $currentRoute === 'dashboard' ? 'bg-blue-100 text-blue-700 border-r-4 border-blue-500' : '' }}">
            <svg class="w-5 h-5 transition-colors duration-200 {{ $currentRoute === 'dashboard' ? 'text-blue-600' : 'text-gray-500 group-hover:text-blue-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v6H8V5z"/>
            </svg>
            <span class="saudi-regular font-medium">لوحة التحكم</span>
        </a>

        <!-- Content Management -->
        <div class="space-y-1">
            <button onclick="toggleSubmenu('content-management')" 
                    class="nav-item w-full flex items-center justify-between space-x-3 space-x-reverse px-4 py-3 rounded-lg text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 transition-all duration-200 group {{ in_array($currentRoute, ['content.index', 'content.create', 'content.edit', 'content.show']) ? 'bg-indigo-100 text-indigo-700 border-r-4 border-indigo-500' : '' }}">
                <div class="flex items-center space-x-3 space-x-reverse">
                    <svg class="w-5 h-5 transition-colors duration-200 {{ in_array($currentRoute, ['content.index', 'content.create', 'content.edit', 'content.show']) ? 'text-indigo-600' : 'text-gray-500 group-hover:text-indigo-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    <span class="saudi-regular font-medium">إدارة المحتوى</span>
                </div>
                <svg id="content-management-arrow" class="w-4 h-4 transition-transform duration-200 {{ in_array($currentRoute, ['content.index', 'content.create', 'content.edit', 'content.show']) ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            
            <!-- Content Management Submenu -->
            <div id="content-management-submenu" class="space-y-1 mr-4 {{ in_array($currentRoute, ['content.index', 'content.create', 'content.edit', 'content.show']) ? 'block' : 'hidden' }}">
                <!-- Add Content -->
                <a href="{{ route('content.create') }}" 
                   class="nav-item flex items-center space-x-3 space-x-reverse px-4 py-2 rounded-lg text-gray-600 hover:bg-indigo-50 hover:text-indigo-700 transition-all duration-200 group {{ $currentRoute === 'content.create' ? 'bg-indigo-100 text-indigo-700' : '' }}">
                    <svg class="w-4 h-4 transition-colors duration-200 {{ $currentRoute === 'content.create' ? 'text-indigo-600' : 'text-gray-400 group-hover:text-indigo-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    <span class="saudi-regular text-sm">إضافة محتوى</span>
                </a>
                
                <!-- View Content -->
                <a href="{{ route('content.index') }}" 
                   class="nav-item flex items-center space-x-3 space-x-reverse px-4 py-2 rounded-lg text-gray-600 hover:bg-indigo-50 hover:text-indigo-700 transition-all duration-200 group {{ $currentRoute === 'content.index' ? 'bg-indigo-100 text-indigo-700' : '' }}">
                    <svg class="w-4 h-4 transition-colors duration-200 {{ $currentRoute === 'content.index' ? 'text-indigo-600' : 'text-gray-400 group-hover:text-indigo-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <span class="saudi-regular text-sm">عرض المحتوى</span>
                </a>
            </div>
        </div>


        <!-- Social Media Management -->
        <div class="space-y-1">
            <button onclick="toggleSubmenu('social-media')"
                    class="nav-item w-full flex items-center justify-between space-x-3 space-x-reverse px-4 py-3 rounded-lg text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-all duration-200 group {{ in_array($currentRoute, ['social-media.index', 'social-media.create', 'social-media.edit', 'social-media.show']) ? 'bg-blue-100 text-blue-700 border-r-4 border-blue-500' : '' }}">
                <div class="flex items-center space-x-3 space-x-reverse">
                    <svg class="w-5 h-5 transition-colors duration-200 {{ in_array($currentRoute, ['social-media.index', 'social-media.create', 'social-media.edit', 'social-media.show']) ? 'text-blue-600' : 'text-gray-500 group-hover:text-blue-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span class="saudi-regular font-medium">وسائل التواصل</span>
                </div>
                <svg id="social-media-arrow" class="w-4 h-4 transition-transform duration-200 {{ in_array($currentRoute, ['social-media.index', 'social-media.create', 'social-media.edit', 'social-media.show']) ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            <!-- Social Media Submenu -->
            <div id="social-media-submenu" class="space-y-1 mr-4 {{ in_array($currentRoute, ['social-media.index', 'social-media.create', 'social-media.edit', 'social-media.show']) ? 'block' : 'hidden' }}">
                <!-- Add Social Media -->
                <a href="{{ route('social-media.create') }}"
                   class="nav-item flex items-center space-x-3 space-x-reverse px-4 py-2 rounded-lg text-gray-600 hover:bg-blue-50 hover:text-blue-700 transition-all duration-200 group {{ $currentRoute === 'social-media.create' ? 'bg-blue-100 text-blue-700' : '' }}">
                    <svg class="w-4 h-4 transition-colors duration-200 {{ $currentRoute === 'social-media.create' ? 'text-blue-600' : 'text-gray-400 group-hover:text-blue-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    <span class="saudi-regular text-sm">إضافة منصة</span>
                </a>

                <!-- View Social Media -->
                <a href="{{ route('social-media.index') }}"
                   class="nav-item flex items-center space-x-3 space-x-reverse px-4 py-2 rounded-lg text-gray-600 hover:bg-blue-50 hover:text-blue-700 transition-all duration-200 group {{ $currentRoute === 'social-media.index' ? 'bg-blue-100 text-blue-700' : '' }}">
                    <svg class="w-4 h-4 transition-colors duration-200 {{ $currentRoute === 'social-media.index' ? 'text-blue-600' : 'text-gray-400 group-hover:text-blue-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <span class="saudi-regular text-sm">عرض المنصات</span>
                </a>

                <!-- Preview Social Media -->
                <a href="{{ route('social-media.preview') }}"
                   class="nav-item flex items-center space-x-3 space-x-reverse px-4 py-2 rounded-lg text-gray-600 hover:bg-blue-50 hover:text-blue-700 transition-all duration-200 group {{ $currentRoute === 'social-media.preview' ? 'bg-blue-100 text-blue-700' : '' }}">
                    <svg class="w-4 h-4 transition-colors duration-200 {{ $currentRoute === 'social-media.preview' ? 'text-blue-600' : 'text-gray-400 group-hover:text-blue-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <span class="saudi-regular text-sm">معاينة</span>
                </a>
            </div>
        </div>

        <!-- Branches Management -->
        <div class="space-y-1">
            <button onclick="toggleSubmenu('branches')"
                    class="nav-item w-full flex items-center justify-between space-x-3 space-x-reverse px-4 py-3 rounded-lg text-gray-700 hover:bg-green-50 hover:text-green-700 transition-all duration-200 group {{ in_array($currentRoute, ['branches.index', 'branches.create', 'branches.edit', 'branches.show']) ? 'bg-green-100 text-green-700 border-r-4 border-green-500' : '' }}">
                <div class="flex items-center space-x-3 space-x-reverse">
                    <svg class="w-5 h-5 transition-colors duration-200 {{ in_array($currentRoute, ['branches.index', 'branches.create', 'branches.edit', 'branches.show']) ? 'text-green-600' : 'text-gray-500 group-hover:text-green-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span class="saudi-regular font-medium">الفروع</span>
                </div>
                <svg id="branches-arrow" class="w-4 h-4 transition-transform duration-200 {{ in_array($currentRoute, ['branches.index', 'branches.create', 'branches.edit', 'branches.show']) ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            <!-- Branches Submenu -->
            <div id="branches-submenu" class="space-y-1 mr-4 {{ in_array($currentRoute, ['branches.index', 'branches.create', 'branches.edit', 'branches.show']) ? 'block' : 'hidden' }}">
                <!-- Add Branch -->
                <a href="{{ route('branches.create') }}"
                   class="nav-item flex items-center space-x-3 space-x-reverse px-4 py-2 rounded-lg text-gray-600 hover:bg-green-50 hover:text-green-700 transition-all duration-200 group {{ $currentRoute === 'branches.create' ? 'bg-green-100 text-green-700' : '' }}">
                    <svg class="w-4 h-4 transition-colors duration-200 {{ $currentRoute === 'branches.create' ? 'text-green-600' : 'text-gray-400 group-hover:text-green-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    <span class="saudi-regular text-sm">إضافة فرع</span>
                </a>

                <!-- View Branches -->
                <a href="{{ route('branches.index') }}"
                   class="nav-item flex items-center space-x-3 space-x-reverse px-4 py-2 rounded-lg text-gray-600 hover:bg-green-50 hover:text-green-700 transition-all duration-200 group {{ $currentRoute === 'branches.index' ? 'bg-green-100 text-green-700' : '' }}">
                    <svg class="w-4 h-4 transition-colors duration-200 {{ $currentRoute === 'branches.index' ? 'text-green-600' : 'text-gray-400 group-hover:text-green-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <span class="saudi-regular text-sm">عرض الفروع</span>
                </a>
            </div>
        </div>

        <!-- Company Sections Management -->
        <div class="space-y-1">
            <button onclick="toggleSubmenu('company-sections')"
                    class="nav-item w-full flex items-center justify-between space-x-3 space-x-reverse px-4 py-3 rounded-lg text-gray-700 hover:bg-purple-50 hover:text-purple-700 transition-all duration-200 group {{ in_array($currentRoute, ['company-sections.index', 'company-sections.create', 'company-sections.edit', 'company-sections.show']) ? 'bg-purple-100 text-purple-700 border-r-4 border-purple-500' : '' }}">
                <div class="flex items-center space-x-3 space-x-reverse">
                    <svg class="w-5 h-5 transition-colors duration-200 {{ in_array($currentRoute, ['company-sections.index', 'company-sections.create', 'company-sections.edit', 'company-sections.show']) ? 'text-purple-600' : 'text-gray-500 group-hover:text-purple-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                    <span class="saudi-regular font-medium">أقسام الشركة</span>
                </div>
                <svg id="company-sections-arrow" class="w-4 h-4 transition-transform duration-200 {{ in_array($currentRoute, ['company-sections.index', 'company-sections.create', 'company-sections.edit', 'company-sections.show']) ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            <!-- Company Sections Submenu -->
            <div id="company-sections-submenu" class="space-y-1 mr-4 {{ in_array($currentRoute, ['company-sections.index', 'company-sections.create', 'company-sections.edit', 'company-sections.show']) ? 'block' : 'hidden' }}">
                <!-- Add Company Section -->
                <a href="{{ route('company-sections.create') }}"
                   class="nav-item flex items-center space-x-3 space-x-reverse px-4 py-2 rounded-lg text-gray-600 hover:bg-purple-50 hover:text-purple-700 transition-all duration-200 group {{ $currentRoute === 'company-sections.create' ? 'bg-purple-100 text-purple-700' : '' }}">
                    <svg class="w-4 h-4 transition-colors duration-200 {{ $currentRoute === 'company-sections.create' ? 'text-purple-600' : 'text-gray-400 group-hover:text-purple-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    <span class="saudi-regular text-sm">إضافة قسم</span>
                </a>

                <!-- View Company Sections -->
                <a href="{{ route('company-sections.index') }}"
                   class="nav-item flex items-center space-x-3 space-x-reverse px-4 py-2 rounded-lg text-gray-600 hover:bg-purple-50 hover:text-purple-700 transition-all duration-200 group {{ $currentRoute === 'company-sections.index' ? 'bg-purple-100 text-purple-700' : '' }}">
                    <svg class="w-4 h-4 transition-colors duration-200 {{ $currentRoute === 'company-sections.index' ? 'text-purple-600' : 'text-gray-400 group-hover:text-purple-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <span class="saudi-regular text-sm">عرض الأقسام</span>
                </a>
            </div>
        </div>

        <!-- User Management -->
        <div class="space-y-1">
            <button onclick="toggleSubmenu('user-management')"
                    class="nav-item w-full flex items-center justify-between space-x-3 space-x-reverse px-4 py-3 rounded-lg text-gray-700 hover:bg-red-50 hover:text-red-700 transition-all duration-200 group {{ in_array($currentRoute, ['admin.users.index', 'admin.users.create', 'admin.users.edit', 'admin.users.show']) ? 'bg-red-100 text-red-700 border-r-4 border-red-500' : '' }}">
                <div class="flex items-center space-x-3 space-x-reverse">
                    <svg class="w-5 h-5 transition-colors duration-200 {{ in_array($currentRoute, ['admin.users.index', 'admin.users.create', 'admin.users.edit', 'admin.users.show']) ? 'text-red-600' : 'text-gray-500 group-hover:text-red-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                    </svg>
                    <span class="saudi-regular font-medium">إدارة المستخدمين</span>
                </div>
                <svg id="user-management-arrow" class="w-4 h-4 transition-transform duration-200 {{ in_array($currentRoute, ['admin.users.index', 'admin.users.create', 'admin.users.edit', 'admin.users.show']) ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            <!-- User Management Submenu -->
            <div id="user-management-submenu" class="space-y-1 mr-4 {{ in_array($currentRoute, ['admin.users.index', 'admin.users.create', 'admin.users.edit', 'admin.users.show']) ? 'block' : 'hidden' }}">
                <!-- Add User -->
                <a href="{{ route('admin.users.create') }}"
                   class="nav-item flex items-center space-x-3 space-x-reverse px-4 py-2 rounded-lg text-gray-600 hover:bg-red-50 hover:text-red-700 transition-all duration-200 group {{ $currentRoute === 'admin.users.create' ? 'bg-red-100 text-red-700' : '' }}">
                    <svg class="w-4 h-4 transition-colors duration-200 {{ $currentRoute === 'admin.users.create' ? 'text-red-600' : 'text-gray-400 group-hover:text-red-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    <span class="saudi-regular text-sm">إضافة مستخدم</span>
                </a>

                <!-- View Users -->
                <a href="{{ route('admin.users.index') }}"
                   class="nav-item flex items-center space-x-3 space-x-reverse px-4 py-2 rounded-lg text-gray-600 hover:bg-red-50 hover:text-red-700 transition-all duration-200 group {{ $currentRoute === 'admin.users.index' ? 'bg-red-100 text-red-700' : '' }}">
                    <svg class="w-4 h-4 transition-colors duration-200 {{ $currentRoute === 'admin.users.index' ? 'text-red-600' : 'text-gray-400 group-hover:text-red-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <span class="saudi-regular text-sm">عرض المستخدمين</span>
                </a>
            </div>
        </div>

        <!-- Analytics -->
        <a href="{{ route('admin.analytics.index') }}" 
           class="nav-item flex items-center space-x-3 space-x-reverse px-4 py-3 rounded-lg text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 transition-all duration-200 group {{ str_starts_with($currentRoute, 'admin.analytics') ? 'bg-indigo-100 text-indigo-700 border-r-4 border-indigo-500' : '' }}">
            <svg class="w-5 h-5 transition-colors duration-200 {{ str_starts_with($currentRoute, 'admin.analytics') ? 'text-indigo-600' : 'text-gray-500 group-hover:text-indigo-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
            <span class="saudi-regular font-medium">الإحصائيات والتحليلات</span>
        </a>
      
        <!-- Settings -->
        {{-- <a href="#" 
           class="nav-item flex items-center space-x-3 space-x-reverse px-4 py-3 rounded-lg text-gray-700 hover:bg-orange-50 hover:text-orange-700 transition-all duration-200 group {{ $currentRoute === 'settings' ? 'bg-orange-100 text-orange-700 border-r-4 border-orange-500' : '' }}">
            <svg class="w-5 h-5 transition-colors duration-200 {{ $currentRoute === 'settings' ? 'text-orange-600' : 'text-gray-500 group-hover:text-orange-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span class="saudi-regular font-medium">الإعدادات</span>
        </a> --}}
    </nav>

    <!-- Logout Button -->
    <div class="p-4 border-t border-gray-200">
        <form method="POST" action="{{ route('logout') }}" class="w-full">
            @csrf
            <button type="submit" 
                    class="w-full flex items-center space-x-3 space-x-reverse px-4 py-3 rounded-lg text-red-600 hover:bg-red-50 hover:text-red-700 transition-all duration-200 group">
                <svg class="w-5 h-5 transition-colors duration-200 text-red-500 group-hover:text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                <span class="saudi-regular font-medium">تسجيل الخروج</span>
            </button>
        </form>
    </div>
</div>

<!-- Mobile Overlay -->
<div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden hidden" onclick="toggleSidebar()"></div>

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('admin-sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    
    if (sidebar.classList.contains('translate-x-full')) {
        sidebar.classList.remove('translate-x-full');
        overlay.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    } else {
        sidebar.classList.add('translate-x-full');
        overlay.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }
}

// Close sidebar on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const sidebar = document.getElementById('admin-sidebar');
        if (!sidebar.classList.contains('translate-x-full')) {
            toggleSidebar();
        }
    }
});

// Auto-close sidebar on window resize to desktop
window.addEventListener('resize', function() {
    if (window.innerWidth >= 1024) {
        const sidebar = document.getElementById('admin-sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        sidebar.classList.remove('translate-x-full');
        overlay.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }
});

// Toggle submenu function
function toggleSubmenu(submenuId) {
    const submenu = document.getElementById(submenuId + '-submenu');
    const arrow = document.getElementById(submenuId + '-arrow');
    
    if (submenu.classList.contains('hidden')) {
        submenu.classList.remove('hidden');
        arrow.classList.add('rotate-180');
    } else {
        submenu.classList.add('hidden');
        arrow.classList.remove('rotate-180');
    }
}

        // Initialize submenu state based on current route
        document.addEventListener('DOMContentLoaded', function() {
            const currentRoute = '{{ $currentRoute }}';
            const contentRoutes = ['content.index', 'content.create', 'content.edit', 'content.show'];
            const socialMediaRoutes = ['social-media.index', 'social-media.create', 'social-media.edit', 'social-media.show', 'social-media.preview'];
            const branchesRoutes = ['branches.index', 'branches.create', 'branches.edit', 'branches.show'];
            const companySectionsRoutes = ['company-sections.index', 'company-sections.create', 'company-sections.edit', 'company-sections.show'];

            // Remove active class from all nav items first
            const allNavItems = document.querySelectorAll('.nav-item');
            allNavItems.forEach(item => {
                item.classList.remove('active');
            });

            if (contentRoutes.includes(currentRoute)) {
                const submenu = document.getElementById('content-management-submenu');
                const arrow = document.getElementById('content-management-arrow');
                const button = document.querySelector('button[onclick="toggleSubmenu(\'content-management\')"]');
                if (submenu && arrow) {
                    submenu.classList.remove('hidden');
                    arrow.classList.add('rotate-180');
                    if (button) {
                        button.classList.add('active');
                    }
                }
            }

            if (socialMediaRoutes.includes(currentRoute)) {
                const submenu = document.getElementById('social-media-submenu');
                const arrow = document.getElementById('social-media-arrow');
                const button = document.querySelector('button[onclick="toggleSubmenu(\'social-media\')"]');
                if (submenu && arrow) {
                    submenu.classList.remove('hidden');
                    arrow.classList.add('rotate-180');
                    if (button) {
                        button.classList.add('active');
                    }
                }
            }

            if (branchesRoutes.includes(currentRoute)) {
                const submenu = document.getElementById('branches-submenu');
                const arrow = document.getElementById('branches-arrow');
                const button = document.querySelector('button[onclick="toggleSubmenu(\'branches\')"]');
                if (submenu && arrow) {
                    submenu.classList.remove('hidden');
                    arrow.classList.add('rotate-180');
                    if (button) {
                        button.classList.add('active');
                    }
                }
            }

            if (companySectionsRoutes.includes(currentRoute)) {
                const submenu = document.getElementById('company-sections-submenu');
                const arrow = document.getElementById('company-sections-arrow');
                const button = document.querySelector('button[onclick="toggleSubmenu(\'company-sections\')"]');
                if (submenu && arrow) {
                    submenu.classList.remove('hidden');
                    arrow.classList.add('rotate-180');
                    if (button) {
                        button.classList.add('active');
                    }
                }
            }
        });
</script>
