// Social Media Dropdown Enhancement
document.addEventListener('DOMContentLoaded', function() {
    // Initialize all social platform selects
    initializeSocialPlatformSelects();
    
    // Add event listeners for form validation
    addFormValidationListeners();
    
    // Add platform-specific URL suggestions
    addPlatformUrlSuggestions();
});

function initializeSocialPlatformSelects() {
    const selects = document.querySelectorAll('.social-platform-select select');
    
    selects.forEach(select => {
        // Add loading state management
        select.addEventListener('change', function() {
            const container = this.closest('.social-platform-select');
            
            // Remove any existing error states
            container.classList.remove('error', 'success');
            
            // Add success state if valid selection
            if (this.value) {
                container.classList.add('success');
                
                // Auto-suggest URL based on platform
                suggestPlatformUrl(this.value);
            }
        });
        
        // Add focus/blur effects
        select.addEventListener('focus', function() {
            const container = this.closest('.social-platform-select');
            container.classList.add('focused');
        });
        
        select.addEventListener('blur', function() {
            const container = this.closest('.social-platform-select');
            container.classList.remove('focused');
        });
    });
}

function addFormValidationListeners() {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const platformSelect = form.querySelector('.social-platform-select select');
            
            if (platformSelect && !platformSelect.value) {
                e.preventDefault();
                
                const container = platformSelect.closest('.social-platform-select');
                container.classList.add('error');
                
                // Show error message
                showValidationError(platformSelect, 'يرجى اختيار منصة التواصل الاجتماعي');
                
                // Focus on the select
                platformSelect.focus();
            }
        });
    });
}

function addPlatformUrlSuggestions() {
    const platformSelects = document.querySelectorAll('.social-platform-select select');
    const urlInputs = document.querySelectorAll('input[name="url"], input[id*="url"]');
    
    platformSelects.forEach(select => {
        select.addEventListener('change', function() {
            const urlInput = findCorrespondingUrlInput(this);
            if (urlInput && this.value) {
                suggestPlatformUrl(this.value, urlInput);
            }
        });
    });
}

function findCorrespondingUrlInput(platformSelect) {
    const form = platformSelect.closest('form');
    if (form) {
        return form.querySelector('input[name="url"], input[id*="url"]');
    }
    return null;
}

function suggestPlatformUrl(platform, urlInput = null) {
    const urlSuggestions = {
        'Facebook': 'https://facebook.com/',
        'Instagram': 'https://instagram.com/',
        'Twitter': 'https://x.com/',
        'LinkedIn': 'https://linkedin.com/in/',
        'Snapchat': 'https://snapchat.com/add/',
        'TikTok': 'https://tiktok.com/@',
        'YouTube': 'https://youtube.com/@',
        'Pinterest': 'https://pinterest.com/',
        'WhatsApp': 'https://wa.me/',
        'Telegram': 'https://t.me/',
        'Threads': 'https://threads.net/@',
        'Reddit': 'https://reddit.com/user/'
    };
    
    const suggestion = urlSuggestions[platform];
    if (suggestion && urlInput) {
        // Only suggest if the input is empty or contains placeholder text
        if (!urlInput.value || urlInput.value.includes('example') || urlInput.value.includes('placeholder')) {
            urlInput.value = suggestion;
            urlInput.placeholder = suggestion;
            
            // Add visual feedback
            urlInput.classList.add('suggested');
            setTimeout(() => {
                urlInput.classList.remove('suggested');
            }, 2000);
        }
    }
}

function showValidationError(element, message) {
    // Remove existing error messages
    const existingError = element.parentNode.querySelector('.validation-error');
    if (existingError) {
        existingError.remove();
    }
    
    // Create error message element
    const errorElement = document.createElement('div');
    errorElement.className = 'validation-error text-red-600 text-sm mt-1 saudi-regular';
    errorElement.textContent = message;
    
    // Insert after the select element
    element.parentNode.insertBefore(errorElement, element.nextSibling);
    
    // Auto-remove after 5 seconds
    setTimeout(() => {
        if (errorElement.parentNode) {
            errorElement.remove();
        }
    }, 5000);
}

// Platform-specific color suggestions
function getPlatformColor(platform) {
    const colors = {
        'Facebook': '#1877f2',
        'Instagram': '#e4405f',
        'Twitter': '#000000',
        'LinkedIn': '#0077b5',
        'Snapchat': '#fffc00',
        'TikTok': '#000000',
        'YouTube': '#ff0000',
        'Pinterest': '#bd081c',
        'WhatsApp': '#25d366',
        'Telegram': '#0088cc',
        'Threads': '#000000',
        'Reddit': '#ff4500'
    };
    
    return colors[platform] || '#6b7280';
}

// Auto-suggest color when platform is selected
document.addEventListener('change', function(e) {
    if (e.target.classList.contains('social-platform-select') || 
        e.target.closest('.social-platform-select')) {
        
        const platformSelect = e.target.closest('.social-platform-select')?.querySelector('select') || e.target;
        const colorInput = findCorrespondingColorInput(platformSelect);
        
        if (colorInput && platformSelect.value) {
            const suggestedColor = getPlatformColor(platformSelect.value);
            
            // Only suggest if color input is empty or default
            if (!colorInput.value || colorInput.value === '#6b7280') {
                colorInput.value = suggestedColor;
                
                // Update color preview if exists
                updateColorPreview(colorInput, suggestedColor);
            }
        }
    }
});

function findCorrespondingColorInput(platformSelect) {
    const form = platformSelect.closest('form');
    if (form) {
        return form.querySelector('input[name="color"], input[id*="color"]');
    }
    return null;
}

function updateColorPreview(colorInput, color) {
    const preview = colorInput.parentNode.querySelector('.color-preview');
    if (preview) {
        preview.style.backgroundColor = color;
    }
}

// Mobile-specific enhancements
if (window.innerWidth <= 768) {
    document.addEventListener('DOMContentLoaded', function() {
        const selects = document.querySelectorAll('.social-platform-select select');
        
        selects.forEach(select => {
            // Increase touch target size on mobile
            select.style.minHeight = '48px';
            select.style.fontSize = '16px'; // Prevents zoom on iOS
            
            // Add mobile-specific event listeners
            select.addEventListener('touchstart', function() {
                this.classList.add('mobile-touch');
            });
            
            select.addEventListener('touchend', function() {
                setTimeout(() => {
                    this.classList.remove('mobile-touch');
                }, 150);
            });
        });
    });
}

// Accessibility enhancements
document.addEventListener('DOMContentLoaded', function() {
    const selects = document.querySelectorAll('.social-platform-select select');
    
    selects.forEach(select => {
        // Add ARIA attributes
        select.setAttribute('aria-label', 'اختر منصة التواصل الاجتماعي');
        select.setAttribute('aria-required', 'true');
        
        // Add keyboard navigation support
        select.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                this.focus();
                this.click();
            }
        });
    });
});

// Export functions for global use
window.SocialMediaDropdown = {
    suggestPlatformUrl,
    getPlatformColor,
    showValidationError
};
