// Admin Sidebar JavaScript

// Toggle sidebar function
function toggleSidebar() {
    const sidebar = document.getElementById('admin-sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    
    if (sidebar.classList.contains('translate-x-full')) {
        sidebar.classList.remove('translate-x-full');
        overlay.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        
        // Restore active state when sidebar opens
        setTimeout(() => {
            loadActiveState();
        }, 100);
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

// Active state management for sidebar items
function initializeSidebarItems() {
    const sidebarItems = document.querySelectorAll('.nav-item');
    const submenuItems = document.querySelectorAll('.nav-item[href]');

    // Load saved active state from localStorage
    loadActiveState();

    // Handle main navigation items
    sidebarItems.forEach(item => {
        item.addEventListener('click', (e) => {
            // منع التنقل إذا كان العنصر يحتوي على onclick (مثل toggleSubmenu)
            if (item.hasAttribute('onclick')) {
                return;
            }
            
            // إزالة التأثير عن جميع الأزرار
            clearAllActiveStates();
            
            // تفعيل التأثير على الزر الحالي فقط
            setActiveState(item);
            
            // حفظ الحالة في localStorage
            saveActiveState(item);
        });
    });

    // Handle submenu items
    submenuItems.forEach(item => {
        item.addEventListener('click', (e) => {
            // إزالة التأثير عن جميع الأزرار
            clearAllActiveStates();
            
            // تفعيل التأثير على الزر الحالي
            setActiveState(item);
            
            // حفظ الحالة في localStorage
            saveActiveState(item);
        });
    });
}

// Clear all active states
function clearAllActiveStates() {
    const allItems = document.querySelectorAll('.nav-item');
    allItems.forEach(item => {
        item.classList.remove('active', 'bg-brand-gold');
        
        // Reset icon colors
        const icon = item.querySelector('svg');
        if (icon) {
            icon.classList.remove('text-brand-brown');
            icon.classList.add('text-gray-500');
        }
    });
}

// Set active state for a specific item
function setActiveState(item) {
    item.classList.add('active', 'bg-brand-gold');
    
    // Update icon color
    const icon = item.querySelector('svg');
    if (icon) {
        icon.classList.remove('text-gray-500');
        icon.classList.add('text-brand-brown');
    }
}

// Save active state to localStorage
function saveActiveState(item) {
    const href = item.getAttribute('href');
    const text = item.querySelector('span')?.textContent?.trim();
    
    if (href && text) {
        localStorage.setItem('activeSidebarItem', JSON.stringify({
            href: href,
            text: text,
            timestamp: Date.now()
        }));
    }
}

// Load active state from localStorage
function loadActiveState() {
    try {
        const savedState = localStorage.getItem('activeSidebarItem');
        if (savedState) {
            const state = JSON.parse(savedState);
            
            // Check if the saved state is recent (within 24 hours)
            const isRecent = (Date.now() - state.timestamp) < (24 * 60 * 60 * 1000);
            
            if (isRecent) {
                // Find the item by href or text
                const item = document.querySelector(`.nav-item[href="${state.href}"]`) || 
                           Array.from(document.querySelectorAll('.nav-item')).find(i => 
                               i.querySelector('span')?.textContent?.trim() === state.text
                           );
                
                if (item) {
                    setActiveState(item);
                }
            }
        }
    } catch (error) {
        console.warn('Error loading active state:', error);
    }
}

// Handle page navigation and set active state based on current URL
function setActiveStateFromURL() {
    const currentPath = window.location.pathname;
    const currentRoute = window.location.pathname.split('/').pop() || 'dashboard';
    
    // Clear all active states first
    clearAllActiveStates();
    
    // Find matching navigation item
    const navItems = document.querySelectorAll('.nav-item[href]');
    let activeItem = null;
    
    navItems.forEach(item => {
        const href = item.getAttribute('href');
        if (href && (currentPath === href || currentPath.includes(href.replace('/admin/', '')))) {
            activeItem = item;
        }
    });
    
    // If no exact match found, try to match by route name
    if (!activeItem) {
        const routeMap = {
            'dashboard': 'dashboard',
            'content': 'content.index',
            'social-media': 'social-media.index',
            'branches': 'branches.index',
            'company-sections': 'company-sections.index',
            'users': 'admin.users.index'
        };
        
        Object.keys(routeMap).forEach(key => {
            if (currentPath.includes(key)) {
                const matchingItem = document.querySelector(`.nav-item[href*="${key}"]`);
                if (matchingItem) {
                    activeItem = matchingItem;
                }
            }
        });
    }
    
    // Set active state
    if (activeItem) {
        setActiveState(activeItem);
        saveActiveState(activeItem);
    }
}

// Initialize sidebar items when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    initializeSidebarItems();
    
    // Set active state based on current URL
    setTimeout(() => {
        setActiveStateFromURL();
    }, 100);
});

// Add hover effects to cards
document.querySelectorAll('.hover-lift').forEach(card => {
    card.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-2px)';
    });
    
    card.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0)';
    });
});

// Notification system
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg transition-all duration-300 transform translate-x-full`;
    
    const colors = {
        success: 'bg-green-500 text-white',
        error: 'bg-red-500 text-white',
        warning: 'bg-yellow-500 text-white',
        info: 'bg-blue-500 text-white'
    };
    
    notification.className += ` ${colors[type] || colors.info}`;
    notification.innerHTML = `
        <div class="flex items-center space-x-2 space-x-reverse">
            <span>${message}</span>
            <button onclick="this.parentElement.parentElement.remove()" class="text-white hover:text-gray-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Animate in
    setTimeout(() => {
        notification.classList.remove('translate-x-full');
    }, 100);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        notification.classList.add('translate-x-full');
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 5000);
}

// Logout confirmation
function confirmLogout() {
    if (confirm('هل أنت متأكد من أنك تريد تسجيل الخروج؟')) {
        showNotification('جاري تسجيل الخروج...', 'info');
        return true;
    }
    return false;
}

// Add logout confirmation to logout button
document.addEventListener('DOMContentLoaded', function() {
    const logoutButton = document.querySelector('button[type="submit"]');
    if (logoutButton && logoutButton.closest('form[action*="logout"]')) {
        logoutButton.addEventListener('click', function(e) {
            if (!confirmLogout()) {
                e.preventDefault();
            }
        });
    }
});

// Initialize tooltips
function initTooltips() {
    const tooltipElements = document.querySelectorAll('[data-tooltip]');
    
    tooltipElements.forEach(element => {
        element.addEventListener('mouseenter', function() {
            const tooltip = document.createElement('div');
            tooltip.className = 'absolute z-50 px-2 py-1 text-xs text-white bg-gray-800 rounded shadow-lg';
            tooltip.textContent = this.getAttribute('data-tooltip');
            tooltip.style.top = this.offsetTop - 30 + 'px';
            tooltip.style.left = this.offsetLeft + 'px';
            
            this.style.position = 'relative';
            this.appendChild(tooltip);
        });
        
        element.addEventListener('mouseleave', function() {
            const tooltip = this.querySelector('.absolute');
            if (tooltip) {
                tooltip.remove();
            }
        });
    });
}

// Toggle submenu function - Enhanced with smooth animations
function toggleSubmenu(submenuId) {
    const submenu = document.getElementById(submenuId + '-submenu');
    const arrow = document.getElementById(submenuId + '-arrow');
    const button = document.querySelector(`button[onclick="toggleSubmenu('${submenuId}')"]`);
    
    if (submenu && arrow && button) {
        const isCurrentlyOpen = !submenu.classList.contains('hidden');
        
        // Close all other submenus first (except the current one if it's open)
        if (!isCurrentlyOpen) {
            closeAllSubmenus();
        }
        
        if (submenu.classList.contains('hidden')) {
            // Opening animation
            submenu.classList.remove('hidden');
            
            // Trigger reflow for smooth animation
            submenu.offsetHeight;
            
            setTimeout(() => {
                arrow.classList.add('rotate-180');
                button.classList.add('bg-brand-gold');
            }, 10);
            
            // Save submenu state
            localStorage.setItem('openSubmenu', submenuId);
        } else {
            // Closing animation
            arrow.classList.remove('rotate-180');
            button.classList.remove('bg-brand-gold');
            
            setTimeout(() => {
                submenu.classList.add('hidden');
            }, 300); // Match CSS transition duration
            
            // Clear saved submenu state
            localStorage.removeItem('openSubmenu');
        }
    }
}

// Close all submenus
function closeAllSubmenus() {
    const submenus = ['content-management', 'social-media', 'branches', 'company-sections', 'user-management'];
    
    submenus.forEach(id => {
        const submenu = document.getElementById(id + '-submenu');
        const arrow = document.getElementById(id + '-arrow');
        const button = document.querySelector(`button[onclick="toggleSubmenu('${id}')"]`);
        
        if (submenu && arrow && button) {
            submenu.classList.add('hidden');
            arrow.classList.remove('rotate-180');
            button.classList.remove('bg-brand-gold');
        }
    });
}

// Restore submenu state from localStorage
function restoreSubmenuState() {
    const openSubmenu = localStorage.getItem('openSubmenu');
    if (openSubmenu) {
        const submenu = document.getElementById(openSubmenu + '-submenu');
        const arrow = document.getElementById(openSubmenu + '-arrow');
        const button = document.querySelector(`button[onclick="toggleSubmenu('${openSubmenu}')"]`);
        
        if (submenu && arrow && button) {
            submenu.classList.remove('hidden');
            arrow.classList.add('rotate-180');
            button.classList.add('bg-brand-gold');
        }
    }
}

// Initialize everything when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    initTooltips();
    
    // Restore submenu state
    restoreSubmenuState();
    
    // Add loading state to page
    document.body.classList.add('loaded');
    
    // Show welcome message
    setTimeout(() => {
        showNotification('مرحباً بك في لوحة التحكم!', 'success');
    }, 1000);
});