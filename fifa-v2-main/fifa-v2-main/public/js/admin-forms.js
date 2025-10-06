// Admin Forms Enhancement
document.addEventListener('DOMContentLoaded', function() {
    // Smooth scroll to form sections
    function smoothScrollToElement(element) {
        element.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }

    // Auto-save form data to localStorage
    function autoSaveForm(form) {
        const formData = new FormData(form);
        const formObject = {};
        
        for (let [key, value] of formData.entries()) {
            formObject[key] = value;
        }
        
        localStorage.setItem(`form_${form.id || 'default'}`, JSON.st    ringify(formObject));
    }

    // Restore form data from localStorage
    function restoreFormData(form) {
        const savedData = localStorage.getItem(`form_${form.id || 'default'}`);
        if (savedData) {
            const formObject = JSON.parse(savedData);
            
            Object.keys(formObject).forEach(key => {
                const input = form.querySelector(`[name="${key}"]`);
                if (input) {
                    if (input.type === 'checkbox') {
                        input.checked = formObject[key] === '1' || formObject[key] === true;
                    } else {
                        input.value = formObject[key];
                    }
                }
            });
        }
    }

    // Clear saved form data
    function clearFormData(form) {
        localStorage.removeItem(`form_${form.id || 'default'}`);
    }

    // Add loading state to forms
    function addLoadingState(form) {
        const submitButton = form.querySelector('button[type="submit"]');
        if (submitButton) {
            submitButton.disabled = true;
            submitButton.innerHTML = `
                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                جاري الحفظ...
            `;
        }
    }

    // Remove loading state from forms
    function removeLoadingState(form, originalText) {
        const submitButton = form.querySelector('button[type="submit"]');
        if (submitButton) {
            submitButton.disabled = false;
            submitButton.innerHTML = originalText;
        }
    }

    // Initialize all forms
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        // Add form ID if not exists
        if (!form.id) {
            form.id = 'form_' + Math.random().toString(36).substr(2, 9);
        }

        // Restore form data on page load
        restoreFormData(form);

        // Auto-save on input change
        form.addEventListener('input', function() {
            autoSaveForm(form);
        });

        // Handle form submission
        form.addEventListener('submit', function(e) {
            const submitButton = form.querySelector('button[type="submit"]');
            const originalText = submitButton ? submitButton.innerHTML : '';
            
            addLoadingState(form);
            
            // Clear saved data on successful submission
            setTimeout(() => {
                clearFormData(form);
            }, 1000);
        });

        // Add keyboard shortcuts
        form.addEventListener('keydown', function(e) {
            // Ctrl+S to save
            if (e.ctrlKey && e.key === 's') {
                e.preventDefault();
                form.submit();
            }
            
            // Escape to clear form
            if (e.key === 'Escape') {
                if (confirm('هل تريد مسح البيانات المحفوظة؟')) {
                    clearFormData(form);
                    form.reset();
                }
            }
        });
    });

    // Add scroll to top button
    const scrollToTopButton = document.createElement('button');
    scrollToTopButton.innerHTML = `
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
        </svg>
    `;
    scrollToTopButton.className = 'fixed bottom-20 right-4 bg-indigo-600 text-white p-3 rounded-full shadow-lg hover:bg-indigo-700 transition-all duration-200 z-40 hidden';
    scrollToTopButton.setAttribute('aria-label', 'العودة للأعلى');
    document.body.appendChild(scrollToTopButton);

    // Show/hide scroll to top button
    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            scrollToTopButton.classList.remove('hidden');
        } else {
            scrollToTopButton.classList.add('hidden');
        }
    });

    // Scroll to top functionality
    scrollToTopButton.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });

    // Add form validation feedback
    const inputs = document.querySelectorAll('input, textarea, select');
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.checkValidity()) {
                this.classList.remove('border-red-500');
                this.classList.add('border-green-500');
            } else {
                this.classList.remove('border-green-500');
                this.classList.add('border-red-500');
            }
        });

        input.addEventListener('input', function() {
            if (this.classList.contains('border-red-500') && this.checkValidity()) {
                this.classList.remove('border-red-500');
                this.classList.add('border-green-500');
            }
        });
    });

    // Add tooltips for form fields
    const tooltipElements = document.querySelectorAll('[data-tooltip]');
    tooltipElements.forEach(element => {
        element.addEventListener('mouseenter', function() {
            const tooltip = document.createElement('div');
            tooltip.className = 'absolute z-50 px-2 py-1 text-sm text-white bg-gray-800 rounded shadow-lg';
            tooltip.textContent = this.getAttribute('data-tooltip');
            tooltip.style.top = this.offsetTop - 30 + 'px';
            tooltip.style.left = this.offsetLeft + 'px';
            document.body.appendChild(tooltip);
            
            this._tooltip = tooltip;
        });

        element.addEventListener('mouseleave', function() {
            if (this._tooltip) {
                this._tooltip.remove();
                this._tooltip = null;
            }
        });
    });

    // Add confirmation for form reset
    const resetButtons = document.querySelectorAll('button[type="reset"]');
    resetButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('هل أنت متأكد من إعادة تعيين النموذج؟ سيتم فقدان جميع البيانات.')) {
                e.preventDefault();
            }
        });
    });

    // Add keyboard navigation for forms
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Tab') {
            const activeElement = document.activeElement;
            if (activeElement && activeElement.tagName === 'INPUT') {
                // Add focus ring
                activeElement.classList.add('ring-2', 'ring-indigo-500');
            }
        }
    });

    // Remove focus ring on click
    document.addEventListener('click', function(e) {
        const focusedElement = document.querySelector('.ring-2.ring-indigo-500');
        if (focusedElement && e.target !== focusedElement) {
            focusedElement.classList.remove('ring-2', 'ring-indigo-500');
        }
    });

    // Add form progress indicator
    const progressBars = document.querySelectorAll('.form-progress');
    progressBars.forEach(progressBar => {
        const form = progressBar.closest('form');
        if (form) {
            const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
            const totalInputs = inputs.length;
            
            function updateProgress() {
                let filledInputs = 0;
                inputs.forEach(input => {
                    if (input.value.trim() !== '') {
                        filledInputs++;
                    }
                });
                
                const progress = (filledInputs / totalInputs) * 100;
                progressBar.style.width = progress + '%';
                progressBar.setAttribute('aria-valuenow', progress);
            }
            
            inputs.forEach(input => {
                input.addEventListener('input', updateProgress);
            });
            
            updateProgress();
        }
    });
});

// Utility functions
window.AdminForms = {
    scrollToElement: function(selector) {
        const element = document.querySelector(selector);
        if (element) {
            element.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    },
    
    showNotification: function(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg text-white ${
            type === 'success' ? 'bg-green-500' : 
            type === 'error' ? 'bg-red-500' : 
            type === 'warning' ? 'bg-yellow-500' : 'bg-blue-500'
        }`;
        notification.textContent = message;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.remove();
        }, 3000);
    },
    
    clearFormData: function(formId) {
        localStorage.removeItem(`form_${formId}`);
    }
};
