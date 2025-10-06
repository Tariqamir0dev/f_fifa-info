/**
 * لوحة تحكم عطارة فيفا - ملف JavaScript موحد
 * تم تقليل الأكواد واستبدال ما يمكن استبداله بـ CSS
 */

class AdminPanel {
    constructor() {
        this.data = null;
        this.currentSection = 'content';
        this.hasUnsavedChanges = false;
        this.init();
    }

    async init() {
        await this.loadData();
        this.setupEventListeners();
        this.updateStats();
        this.hideLoadingScreen();
        this.showToast('تم تحميل لوحة التحكم بنجاح!', 'success');
    }

    checkAuthentication() {
        const isLoggedIn = sessionStorage.getItem('adminLoggedIn') === 'true';
        if (!isLoggedIn) {
            window.location.href = 'login.html';
            return false;
        }
        this.displayUserInfo(sessionStorage.getItem('adminUser'));
        return true;
    }

    displayUserInfo(username) {
        const sidebarUsername = document.getElementById('sidebar-username');
        if (sidebarUsername) {
            sidebarUsername.textContent = this.getDisplayName(username);
        }
    }

    getDisplayName(username) {
        const displayNames = {
            'admin': 'المدير العام',
            'fyfa': 'عطارة فيفا',
            'manager': 'المدير',
            'user': 'المستخدم',
            'editor': 'المحرر'
        };
        return displayNames[username] || username;
    }

    logout() {
        if (confirm('هل أنت متأكد من تسجيل الخروج؟')) {
            sessionStorage.clear();
            this.showToast('تم تسجيل الخروج بنجاح', 'success');
            setTimeout(() => {
                // Create a form to POST to logout route
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/logout';

                // Add CSRF token if available
                const csrfToken = document.querySelector('meta[name="csrf-token"]');
                if (csrfToken) {
                    const csrfInput = document.createElement('input');
                    csrfInput.type = 'hidden';
                    csrfInput.name = '_token';
                    csrfInput.value = csrfToken.getAttribute('content');
                    form.appendChild(csrfInput);
                }

                document.body.appendChild(form);
                form.submit();
            }, 1000);
        }
    }

    async loadData() {
        try {
            const response = await fetch('../data.json');
            this.data = await response.json();
        } catch (error) {
            console.error('خطأ في تحميل البيانات:', error);
            this.data = this.getDefaultData();
        }
    }

    getDefaultData() {
        return {
            company: { name: "شركة عطارة فيفا التجارية", description: "عطارة فيفا - أكثر من 45 عامًا من الخبرة" },
            branches: [],
            socialMedia: [],
            contact: { phone: "+966501234567", whatsapp: { number: "+966501234567", message: "مرحباً" } }
        };
    }

    getSocialIcon(platformName) {
        const icons = {
            'Facebook': '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>',
            'Instagram': '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 6.62 5.367 11.987 11.988 11.987 6.62 0 11.987-5.367 11.987-11.987C24.014 5.367 18.637.001 12.017.001zM8.449 16.988c-1.297 0-2.448-.49-3.323-1.297C4.198 14.895 3.708 13.744 3.708 12.447s.49-2.448 1.297-3.323c.875-.807 2.026-1.297 3.323-1.297s2.448.49 3.323 1.297c.807.875 1.297 2.026 1.297 3.323s-.49 2.448-1.297 3.323c-.875.807-2.026 1.297-3.323 1.297zm7.83-9.281H7.721c-.49 0-.875.385-.875.875v8.558c0 .49.385.875.875.875h8.558c.49 0 .875-.385.875-.875V8.582c0-.49-.385-.875-.875-.875zM12.017 8.449c-2.026 0-3.323 1.297-3.323 3.323s1.297 3.323 3.323 3.323 3.323-1.297 3.323-3.323-1.297-3.323-3.323-3.323zm5.813-1.297c-.49 0-.875-.385-.875-.875s.385-.875.875-.875.875.385.875.875-.385.875-.875.875z"/></svg>',
            'Twitter': '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M13.808 10.469L20.88 2h-1.676l-6.142 7.353L8.158 2H2.5l7.418 11.12L2.5 22h1.676l6.486-7.765L15.842 22H21.5L13.808 10.469zm-2.296 2.748l-.752-1.107L4.78 3.3h2.575l4.826 7.11.751 1.107 6.273 9.242h-2.575l-5.118-7.541z"/></svg>',
            'LinkedIn': '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>',
            'Snapchat': '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 6.62 5.367 11.987 11.988 11.987 6.62 0 11.987-5.367 11.987-11.987C24.014 5.367 18.637.001 12.017.001zM17.83 16.988c-.49 0-.875-.385-.875-.875s.385-.875.875-.875.875.385.875.875-.385.875-.875.875zm-5.813 0c-.49 0-.875-.385-.875-.875s.385-.875.875-.875.875.385.875.875-.385.875-.875.875zm-5.813 0c-.49 0-.875-.385-.875-.875s.385-.875.875-.875.875.385.875.875-.385.875-.875.875z"/></svg>',
            'TikTok': '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>',
            'YouTube': '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>',
            'Pinterest': '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.373 0 0 5.372 0 12c0 5.084 3.163 9.426 7.627 11.174-.105-.949-.2-2.405.042-3.441.218-.937 1.407-5.965 1.407-5.965s-.359-.719-.359-1.782c0-1.668.967-2.914 2.171-2.914 1.023 0 1.518.769 1.518 1.69 0 1.029-.655 2.568-.994 3.995-.283 1.194.599 2.169 1.777 2.169 2.133 0 3.772-2.249 3.772-5.495 0-2.873-2.064-4.882-5.012-4.882-3.414 0-5.418 2.561-5.418 5.207 0 1.031.397 2.138.893 2.738.098.119.112.224.083.345l-.333 1.36c-.053.22-.174.267-.402.161-1.499-.698-2.436-2.889-2.436-4.649 0-3.785 2.75-7.262 7.929-7.262 4.163 0 7.398 2.967 7.398 6.931 0 4.136-2.607 7.464-6.227 7.464-1.216 0-2.359-.631-2.75-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146C9.57 23.812 10.763 24 12 24c6.627 0 12-5.373 12-12 0-6.628-5.373-12-12-12z"/></svg>',
            'WhatsApp': '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/></svg>',
            'Telegram': '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg>',
            'Threads': '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 192 192" xmlns="http://www.w3.org/2000/svg"><path d="M141.537 88.9883C140.71 88.5919 139.87 88.2104 139.019 87.8451C137.537 60.5382 122.616 44.905 97.5619 44.745C97.4484 44.7443 97.3355 44.7443 97.222 44.7443C82.2364 44.7443 69.7731 51.1409 62.102 62.7807L75.881 72.2328C81.6116 63.5383 90.6052 61.6848 97.2286 61.6848C97.3051 61.6848 97.3819 61.6848 97.4576 61.6855C105.707 61.7381 111.932 64.1366 115.961 68.814C118.893 72.2193 120.854 76.925 121.825 82.8638C114.511 81.6207 106.601 81.2385 98.145 81.7233C74.3247 83.0954 59.0111 96.9879 60.0396 116.292C60.5615 126.084 65.4397 134.508 73.775 140.011C80.8224 144.663 89.899 146.938 99.3323 146.423C111.79 145.74 121.563 140.987 128.381 132.296C133.559 125.696 136.834 117.143 138.28 106.366C144.217 109.949 148.617 114.664 151.047 120.332C155.179 129.967 155.42 145.8 142.501 158.708C131.182 170.016 117.576 174.908 97.0135 175.059C74.2042 174.89 56.9538 167.575 45.7381 153.317C35.2355 139.966 29.8077 120.682 29.6052 96C29.8077 71.3178 35.2355 52.0336 45.7381 38.6827C56.9538 24.4249 74.2039 17.11 97.0132 16.9405C119.988 17.1113 137.539 24.4614 149.184 38.788C154.894 45.8136 159.199 54.6488 162.037 64.9503L178.184 60.6422C174.744 47.9622 169.331 37.0357 161.965 27.974C147.036 9.60668 125.202 0.195148 97.0695 0H96.9569C68.8816 0.19447 47.2921 9.6418 32.7883 28.0793C19.8819 44.4864 13.2244 67.3157 13.0007 95.9325L13 96L13.0007 96.0675C13.2244 124.684 19.8819 147.514 32.7883 163.921C47.2921 182.358 68.8816 191.806 96.9569 192H97.0695C122.03 191.827 139.624 185.292 154.118 170.811C173.081 151.866 172.51 128.119 166.26 113.541C161.776 103.087 153.227 94.5962 141.537 88.9883ZM98.4405 129.507C88.0005 130.095 77.1544 125.409 76.6196 115.372C76.2232 107.93 81.9158 99.626 99.0812 98.6368C101.047 98.5234 102.976 98.468 104.871 98.468C111.106 98.468 116.939 99.0737 122.242 100.233C120.264 124.935 108.662 128.946 98.4405 129.507Z"/></svg>',
            'Reddit': '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0zm5.01 4.744c.688 0 1.25.561 1.25 1.249a1.25 1.25 0 0 1-2.498.056l-2.597-.547-.8 3.747c1.824.07 3.48.632 4.674 1.488.308-.309.73-.491 1.207-.491.968 0 1.754.786 1.754 1.754 0 .716-.435 1.333-1.01 1.614a3.111 3.111 0 0 1 .042.52c0 2.694-3.13 4.87-7.004 4.87-3.874 0-7.004-2.176-7.004-4.87 0-.183.015-.366.043-.534A1.748 1.748 0 0 1 4.028 12c0-.968.786-1.754 1.754-1.754.463 0 .898.196 1.207.49 1.207-.883 2.878-1.43 4.744-1.487l.885-4.182a.342.342 0 0 1 .14-.197.35.35 0 0 1 .238-.042l2.906.617a1.214 1.214 0 0 1 1.108-.701zM9.25 12C8.561 12 8 12.562 8 13.25c0 .687.561 1.248 1.25 1.248.687 0 1.248-.561 1.248-1.249 0-.688-.561-1.249-1.249-1.249zm5.5 0c-.687 0-1.248.561-1.248 1.25 0 .687.561 1.248 1.249 1.248.688 0 1.249-.561 1.249-1.249 0-.687-.562-1.249-1.25-1.249zm-5.466 3.99a.327.327 0 0 0-.231.094.33.33 0 0 0 0 .463c.842.842 2.484.913 2.961.913.477 0 2.105-.056 2.961-.913a.361.361 0 0 0 .029-.463.33.33 0 0 0-.464 0c-.547.533-1.684.73-2.512.73-.828 0-1.979-.196-2.512-.73a.326.326 0 0 0-.232-.095z"/></svg>'
        };

        return icons[platformName] || `<span class="text-gray-600 font-bold text-sm">${platformName.charAt(0).toUpperCase()}</span>`;
    }

    setupEventListeners() {
        // إغلاق الشريط الجانبي عند النقر خارجه
        document.addEventListener('click', (e) => {
            const sidebar = document.getElementById('sidebar');
            const menuButton = e.target.closest('button[onclick*="toggleSidebar"]');
            
            if (sidebar && !menuButton && !sidebar.contains(e.target) && window.innerWidth < 1024) {
                sidebar.classList.remove('mobile-open');
            }
        });

        // حفظ التغييرات عند الضغط على Ctrl+S
        document.addEventListener('keydown', (e) => {
            if (e.ctrlKey && e.key === 's') {
                e.preventDefault();
                this.saveChanges();
            }
        });

        // تحذير عند مغادرة الصفحة مع تغييرات غير محفوظة
        window.addEventListener('beforeunload', (e) => {
            if (this.hasUnsavedChanges) {
                e.preventDefault();
                e.returnValue = 'لديك تغييرات غير محفوظة. هل تريد المغادرة؟';
            }
        });

        this.setupDataChangeListeners();
    }

    setupDataChangeListeners() {
        const inputs = document.querySelectorAll('input, textarea, select');
        inputs.forEach(input => {
            input.addEventListener('input', () => {
                this.hasUnsavedChanges = true;
                this.updateSaveButton();
            });
        });
    }

    toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        sidebar.classList.toggle('mobile-open');
    }

    showSection(sectionName) {
        // إخفاء جميع الأقسام
        document.querySelectorAll('.section').forEach(section => {
            section.classList.add('hidden');
            section.classList.remove('active');
        });

        // إزالة التفعيل من جميع عناصر التنقل
        document.querySelectorAll('.nav-item').forEach(item => {
            item.classList.remove('active');
        });

        // عرض القسم المحدد
        const targetSection = document.getElementById(`${sectionName}-section`);
        if (targetSection) {
            targetSection.classList.remove('hidden');
            targetSection.classList.add('active');
        }

        // تفعيل عنصر التنقل المقابل
        const navItem = document.querySelector(`[onclick*="showSection('${sectionName}')"]`);
        if (navItem) {
            navItem.classList.add('active');
        }

        this.updatePageTitle(sectionName);
        this.loadSectionContent(sectionName);
        this.currentSection = sectionName;
    }

    updatePageTitle(sectionName) {
        const titles = {
            content: { title: 'إدارة المحتوى', subtitle: 'تعديل نصوص ووصف الشركة' },
            branches: { title: 'إدارة الفروع', subtitle: 'إضافة أو تعديل فروع الشركة' },
            social: { title: 'وسائل التواصل', subtitle: 'تعديل روابط وسائل التواصل' },
            settings: { title: 'الإعدادات', subtitle: 'الإعدادات العامة للموقع' }
        };

        const pageTitle = document.getElementById('page-title');
        const pageSubtitle = document.getElementById('page-subtitle');
        const pageTitleMobile = document.getElementById('page-title-mobile');

        if (titles[sectionName]) {
            if (pageTitle) pageTitle.textContent = titles[sectionName].title;
            if (pageSubtitle) pageSubtitle.textContent = titles[sectionName].subtitle;
            if (pageTitleMobile) pageTitleMobile.textContent = titles[sectionName].title;
        }
    }

    loadSectionContent(sectionName) {
        switch (sectionName) {
            case 'content':
                this.loadContentSection();
                break;
            case 'branches':
                this.loadBranchesSection();
                break;
            case 'social':
                this.loadSocialSection();
                break;
            case 'settings':
                this.loadSettingsSection();
                break;
        }
    }

    loadContentSection() {
        if (!this.data) return;

        const companyName = document.getElementById('company-name');
        const companyDescription = document.getElementById('company-description');

        if (companyName && this.data.company?.name) {
            companyName.value = this.data.company.name;
        }
        if (companyDescription && this.data.company?.description) {
            companyDescription.value = this.data.company.description;
        }
    }

    loadBranchesSection() {
        if (!this.data) return;

        const branchesList = document.getElementById('branches-list');
        if (!branchesList || !this.data?.branches) return;

        branchesList.innerHTML = this.data.branches.map((branch, index) => `
            <div class="border border-gray-200 rounded-lg p-4">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <h4 class="saudi-bold text-lg text-gray-800">${branch.name}</h4>
                        <p class="text-sm text-gray-600 saudi-regular">${branch.address}</p>
                    </div>
                    <div class="flex items-center space-x-2 space-x-reverse">
                        <button onclick="adminApp.editBranch(${index})" 
                                class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </button>
                        <button onclick="adminApp.deleteBranch(${index})" 
                                class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="text-sm text-gray-500 saudi-regular space-y-1">
                    <p><span class="saudi-bold text-gray-700">الهاتف:</span> ${branch.phone}</p>
                    ${branch.googleMaps ? `
                        <p><span class="saudi-bold text-gray-700">جوجل ماب:</span> 
                            <a href="${branch.googleMaps}" target="_blank" 
                               class="text-blue-600 hover:text-blue-800 underline">
                                عرض على الخريطة
                            </a>
                        </p>
                    ` : ''}
                </div>
            </div>
        `).join('');
    }

    loadSocialSection() {
        const socialList = document.getElementById('social-links-list');
        if (!socialList || !this.data?.socialMedia) return;

        socialList.innerHTML = this.data.socialMedia.map((social, index) => `
            <div class="border border-gray-200 rounded-lg p-4">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center space-x-3 space-x-reverse">
                        <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                            ${this.getSocialIcon(social.name)}
                        </div>
                        <div>
                            <h4 class="saudi-bold text-lg text-gray-800">${social.name}</h4>
                            <p class="text-sm text-gray-600 saudi-regular">${social.url}</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2 space-x-reverse">
                        <button onclick="adminApp.editSocialLink(${index})" 
                                class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </button>
                        <button onclick="adminApp.deleteSocialLink(${index})" 
                                class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        `).join('');
    }

    loadSettingsSection() {
        if (!this.data) return;

        const mainPhone = document.getElementById('main-phone');
        const whatsappNumber = document.getElementById('whatsapp-number');

        if (mainPhone && this.data.contact?.phone) {
            mainPhone.value = this.data.contact.phone;
        }
        if (whatsappNumber && this.data.contact?.whatsapp?.number) {
            whatsappNumber.value = this.data.contact.whatsapp.number;
        }
    }

    updateStats() {
        if (!this.data) return;

        const totalBranches = document.getElementById('total-branches');
        const totalSocial = document.getElementById('total-social');

        if (totalBranches) {
            totalBranches.textContent = this.data.branches?.length || 0;
        }
        if (totalSocial) {
            totalSocial.textContent = this.data.socialMedia?.length || 0;
        }
    }

    addBranch() {
        this.showModal('إضافة فرع جديد', this.getBranchFormHTML());
    }

    editBranch(index) {
        const branch = this.data.branches[index];
        this.showModal('تعديل الفرع', this.getBranchFormHTML(branch, index));
    }

    deleteBranch(index) {
        if (confirm('هل أنت متأكد من حذف هذا الفرع؟')) {
            this.data.branches.splice(index, 1);
            this.loadBranchesSection();
            this.updateStats();
            this.hasUnsavedChanges = true;
            this.showToast('تم حذف الفرع بنجاح', 'success');
        }
    }

    addSocialLink() {
        this.showModal('إضافة رابط وسائل تواصل', this.getSocialFormHTML());
    }

    editSocialLink(index) {
        const social = this.data.socialMedia[index];
        this.showModal('تعديل رابط وسائل تواصل', this.getSocialFormHTML(social, index));
    }

    deleteSocialLink(index) {
        if (confirm('هل أنت متأكد من حذف هذا الرابط؟')) {
            this.data.socialMedia.splice(index, 1);
            this.loadSocialSection();
            this.updateStats();
            this.hasUnsavedChanges = true;
            this.showToast('تم حذف الرابط بنجاح', 'success');
        }
    }

    getBranchFormHTML(branch = null, index = null) {
        return `
            <form id="branch-form" class="space-y-4">
                <div>
                    <label class="block text-sm saudi-bold text-gray-700 mb-2">اسم الفرع</label>
                    <input type="text" id="branch-name" value="${branch?.name || ''}" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent saudi-regular"
                           placeholder="أدخل اسم الفرع" required>
                </div>
                <div>
                    <label class="block text-sm saudi-bold text-gray-700 mb-2">العنوان</label>
                    <textarea id="branch-address" rows="3"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent saudi-regular"
                              placeholder="أدخل العنوان الكامل للفرع" required>${branch?.address || ''}</textarea>
                </div>
                <div>
                    <label class="block text-sm saudi-bold text-gray-700 mb-2">رقم الهاتف</label>
                    <input type="tel" id="branch-phone" value="${branch?.phone || ''}" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent saudi-regular"
                           placeholder="أدخل رقم الهاتف" required>
                </div>
                <div>
                    <label class="block text-sm saudi-bold text-gray-700 mb-2">رابط جوجل ماب</label>
                    <input type="url" id="branch-google-maps" value="${branch?.googleMaps || ''}" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent saudi-regular"
                           placeholder="https://maps.google.com/...">
                </div>
                <div class="flex justify-end space-x-3 space-x-reverse pt-4">
                    <button type="button" onclick="adminApp.hideModal()" 
                            class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors duration-200 saudi-regular">
                        إلغاء
                    </button>
                    <button type="submit" 
                            class="bg-primary text-white px-4 py-2 rounded-lg saudi-bold hover:bg-primary/90 transition-colors duration-200">
                        ${branch ? 'تحديث' : 'إضافة'}
                    </button>
                </div>
            </form>
        `;
    }

    getSocialFormHTML(social = null, index = null) {
        return `
            <form id="social-form" class="space-y-4">
                <div class="social-platform-select">
                    <label class="block text-sm saudi-bold text-gray-700 mb-2">اسم المنصة</label>
                    <select id="social-name" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent saudi-regular"
                            required>
                        <option value="">اختر المنصة</option>
                        <option value="Facebook" ${social?.name === 'Facebook' ? 'selected' : ''}>Facebook</option>
                        <option value="Instagram" ${social?.name === 'Instagram' ? 'selected' : ''}>Instagram</option>
                        <option value="Twitter" ${social?.name === 'Twitter' ? 'selected' : ''}>Twitter</option>
                        <option value="LinkedIn" ${social?.name === 'LinkedIn' ? 'selected' : ''}>LinkedIn</option>
                        <option value="Snapchat" ${social?.name === 'Snapchat' ? 'selected' : ''}>Snapchat</option>
                        <option value="TikTok" ${social?.name === 'TikTok' ? 'selected' : ''}>TikTok</option>
                        <option value="YouTube" ${social?.name === 'YouTube' ? 'selected' : ''}>YouTube</option>
                        <option value="Pinterest" ${social?.name === 'Pinterest' ? 'selected' : ''}>Pinterest</option>
                        <option value="WhatsApp" ${social?.name === 'WhatsApp' ? 'selected' : ''}>WhatsApp</option>
                        <option value="Telegram" ${social?.name === 'Telegram' ? 'selected' : ''}>Telegram</option>
                        <option value="Threads" ${social?.name === 'Threads' ? 'selected' : ''}>Threads</option>
                        <option value="Reddit" ${social?.name === 'Reddit' ? 'selected' : ''}>Reddit</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm saudi-bold text-gray-700 mb-2">الرابط</label>
                    <input type="url" id="social-url" value="${social?.url || ''}" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent saudi-regular"
                           required>
                </div>
                <div class="flex justify-end space-x-3 space-x-reverse pt-4">
                    <button type="button" onclick="adminApp.hideModal()" 
                            class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors duration-200 saudi-regular">
                        إلغاء
                    </button>
                    <button type="submit" 
                            class="bg-primary text-white px-4 py-2 rounded-lg saudi-bold hover:bg-primary/90 transition-colors duration-200">
                        ${social ? 'تحديث' : 'إضافة'}
                    </button>
                </div>
            </form>
        `;
    }

    showModal(title, content) {
        const modalOverlay = document.getElementById('modal-overlay');
        const modalContent = document.getElementById('modal-content');

        modalContent.innerHTML = `
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="saudi-bold text-lg text-gray-800">${title}</h3>
                    <button onclick="adminApp.hideModal()" 
                            class="p-2 text-gray-400 hover:text-gray-600 transition-colors duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                ${content}
            </div>
        `;

        modalOverlay.classList.remove('hidden');
        this.setupModalFormListeners();
    }

    hideModal() {
        const modalOverlay = document.getElementById('modal-overlay');
        modalOverlay.classList.add('hidden');
    }

    setupModalFormListeners() {
        const branchForm = document.getElementById('branch-form');
        const socialForm = document.getElementById('social-form');

        if (branchForm) {
            branchForm.addEventListener('submit', (e) => {
                e.preventDefault();
                this.saveBranch();
            });
        }

        if (socialForm) {
            socialForm.addEventListener('submit', (e) => {
                e.preventDefault();
                this.saveSocialLink();
            });
        }
    }

    saveBranch() {
        const name = document.getElementById('branch-name').value;
        const address = document.getElementById('branch-address').value;
        const phone = document.getElementById('branch-phone').value;
        const googleMaps = document.getElementById('branch-google-maps').value;

        if (!name || !address || !phone) {
            this.showToast('يرجى ملء جميع الحقول المطلوبة', 'error');
            return;
        }

        const branchData = { name, address, phone, googleMaps: googleMaps || null };
        const form = document.getElementById('branch-form');
        const isEdit = form.dataset.index !== undefined;
        
        if (isEdit) {
            const index = parseInt(form.dataset.index);
            this.data.branches[index] = branchData;
            this.showToast('تم تحديث الفرع بنجاح', 'success');
        } else {
            this.data.branches.push(branchData);
            this.showToast('تم إضافة الفرع بنجاح', 'success');
        }

        this.hideModal();
        this.loadBranchesSection();
        this.updateStats();
        this.hasUnsavedChanges = true;
    }

    saveSocialLink() {
        const name = document.getElementById('social-name').value;
        const url = document.getElementById('social-url').value;

        if (!name || !url) {
            this.showToast('يرجى ملء جميع الحقول المطلوبة', 'error');
            return;
        }

        const socialData = {
            name,
            url
        };

        const form = document.getElementById('social-form');
        const isEdit = form.dataset.index !== undefined;
        
        if (isEdit) {
            const index = parseInt(form.dataset.index);
            this.data.socialMedia[index] = socialData;
            this.showToast('تم تحديث الرابط بنجاح', 'success');
        } else {
            this.data.socialMedia.push(socialData);
            this.showToast('تم إضافة الرابط بنجاح', 'success');
        }

        this.hideModal();
        this.loadSocialSection();
        this.updateStats();
        this.hasUnsavedChanges = true;
    }

    async saveChanges() {
        try {
            this.collectFormData();
            localStorage.setItem('fyfa-admin-data', JSON.stringify(this.data));
            this.hasUnsavedChanges = false;
            this.updateSaveButton();
            this.showToast('تم حفظ التغييرات بنجاح!', 'success');
        } catch (error) {
            console.error('خطأ في حفظ البيانات:', error);
            this.showToast('حدث خطأ في حفظ البيانات', 'error');
        }
    }

    collectFormData() {
        const companyName = document.getElementById('company-name');
        const companyDescription = document.getElementById('company-description');

        if (companyName) {
            this.data.company.name = companyName.value;
        }
        if (companyDescription) {
            this.data.company.description = companyDescription.value;
        }

        const mainPhone = document.getElementById('main-phone');
        const whatsappNumber = document.getElementById('whatsapp-number');

        if (mainPhone) {
            this.data.contact.phone = mainPhone.value;
        }
        if (whatsappNumber) {
            this.data.contact.whatsapp.number = whatsappNumber.value;
        }
    }

    updateSaveButton() {
        const saveButton = document.querySelector('button[onclick*="saveChanges"]');
        if (saveButton) {
            if (this.hasUnsavedChanges) {
                saveButton.classList.add('bg-orange-500', 'hover:bg-orange-600');
                saveButton.classList.remove('bg-primary', 'hover:bg-primary/90');
            } else {
                saveButton.classList.remove('bg-orange-500', 'hover:bg-orange-600');
                saveButton.classList.add('bg-primary', 'hover:bg-primary/90');
            }
        }
    }

    hideLoadingScreen() {
        const loadingScreen = document.getElementById('loading-screen');
        if (loadingScreen) {
            loadingScreen.style.opacity = '0';
            setTimeout(() => {
                loadingScreen.style.display = 'none';
            }, 300);
        }
    }

    showToast(message, type = 'info') {
        const toastContainer = document.getElementById('toast-container');
        if (!toastContainer) return;

        const toast = document.createElement('div');
        toast.className = `toast ${type} text-white px-6 py-4 rounded-lg shadow-lg saudi-regular flex items-center space-x-3 space-x-reverse max-w-sm`;
        
        const icon = this.getToastIcon(type);
        toast.innerHTML = `${icon}<span>${message}</span>`;

        toastContainer.appendChild(toast);

        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(100%)';
            setTimeout(() => {
                if (toast.parentNode) {
                    toast.parentNode.removeChild(toast);
                }
            }, 300);
        }, 3000);
    }

    getToastIcon(type) {
        const icons = {
            success: '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>',
            error: '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>',
            warning: '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>',
            info: '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>'
        };
        return icons[type] || icons.info;
    }
}

// تهيئة لوحة التحكم عند تحميل الصفحة
let adminApp;
document.addEventListener('DOMContentLoaded', () => {
    adminApp = new AdminPanel();
});

