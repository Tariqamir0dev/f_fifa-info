/**
 * عطارة فيفا - تطبيق الواجهة التفاعلية
 * تطوير: فريق عطارة فيفا - م. طارق عامر
 */

class FyfaApp {
    constructor() {
        this.data = null;
        this.init();
    }

    /**
     * تهيئة التطبيق
     */
    async init() {
        try {
            await this.loadData();
            this.renderSocialLinks();
            this.renderShoppingLinks();
            this.renderAppLinks();
            this.renderBranches();
            this.renderContactButtons();
            this.renderJobApplication();
            this.setupEventListeners();
            this.showToast('مرحباً بك في عطارة فيفا! 🌿', 'success');
        } catch (error) {
            console.error('خطأ في تحميل البيانات:', error);
            this.showToast('حدث خطأ في تحميل البيانات', 'error');
        }
    }

    /**
     * تحميل البيانات من ملف JSON
     */
    async loadData() {
        try {
            const response = await fetch('data.json');
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            this.data = await response.json();
        } catch (error) {
            console.error('خطأ في تحميل البيانات:', error);
            throw error;
        }
    }

    /**
     * عرض روابط وسائل التواصل الاجتماعي
     */
    renderSocialLinks() {
        const container = document.getElementById('social-links');
        if (!container || !this.data?.socialMedia) return;

        container.innerHTML = this.data.socialMedia.map(social => `
            <a href="${social.url}" 
               target="_blank" 
               rel="noopener noreferrer"
               class="social-icon w-12 h-12 bg-white/20 rounded-full flex items-center justify-center hover:bg-white/30 transition-all duration-300"
               title="${social.name}">
                ${this.getSocialIcon(social.name)}
            </a>
        `).join('');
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

        return icons[platformName] || `<span class="text-white font-bold text-sm">${platformName.charAt(0).toUpperCase()}</span>`;
    }

    /**
     * عرض روابط التسوق
     */
    renderShoppingLinks() {
        const container = document.getElementById('shopping-links');
        if (!container || !this.data?.shopping) return;

        container.innerHTML = this.data.shopping.map(shop => `
            <a href="${shop.url}" 
               target="_blank" 
               rel="noopener noreferrer"
               class="btn-primary text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center justify-center space-x-2 space-x-reverse hover:shadow-lg transition-all duration-300">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${shop.icon}"/>
                </svg>
                <span>${shop.name}</span>
            </a>
        `).join('');
    }

    /**
     * عرض روابط التطبيقات
     */
    renderAppLinks() {
        const container = document.getElementById('app-links');
        if (!container || !this.data?.apps) return;

        container.innerHTML = this.data.apps.map(app => `
            <a href="${app.url}" 
               target="_blank" 
               rel="noopener noreferrer"
               class="btn-secondary text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center justify-center space-x-2 space-x-reverse hover:shadow-lg transition-all duration-300">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="${app.icon}"/>
                </svg>
                <span>${app.name}</span>
            </a>
        `).join('');
    }

    /**
     * عرض الفروع مع Accordion
     */
    renderBranches() {
        const container = document.getElementById('branches-container');
        if (!container || !this.data?.branches) return;

        container.innerHTML = this.data.branches.map((branch, index) => `
            <div class="branch-card bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
                <button class="w-full px-6 py-4 text-right flex items-center justify-between hover:bg-gray-50 transition-colors duration-200"
                        onclick="fyfaApp.toggleBranch(${index})"
                        id="branch-btn-${index}">
                    <div class="flex items-center space-x-3 space-x-reverse">
                        <div class="w-3 h-3 bg-secondary rounded-full"></div>
                        <div>
                            <h3 class="text-lg font-semibold text-primary">${branch.name}</h3>
                            <p class="text-sm text-gray-600">${branch.address}</p>
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-gray-400 transition-transform duration-300" 
                         id="branch-icon-${index}"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                
                <div class="accordion-content" id="branch-content-${index}">
                    <div class="px-6 pb-4 space-y-3">
                        <a href="tel:${branch.phone}" 
                           class="w-full bg-primary text-white px-4 py-2 rounded-lg text-center font-medium hover:bg-primary/90 transition-colors duration-200 flex items-center justify-center space-x-2 space-x-reverse">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <span>اتصال</span>
                        </a>
                        
                        <a href="https://wa.me/${branch.whatsapp.replace('+', '')}" 
                           target="_blank" 
                           rel="noopener noreferrer"
                           class="w-full bg-green-500 text-white px-4 py-2 rounded-lg text-center font-medium hover:bg-green-600 transition-colors duration-200 flex items-center justify-center space-x-2 space-x-reverse">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                            </svg>
                            <span>واتساب</span>
                        </a>
                        
                        ${branch.name !== 'قسم الجملة' && branch.name !== 'المصنع' ? `
                        <a href="${branch.directions}" 
                           target="_blank" 
                           rel="noopener noreferrer"
                           class="w-full bg-secondary text-white px-4 py-2 rounded-lg text-center font-medium hover:bg-secondary/90 transition-colors duration-200 flex items-center justify-center space-x-2 space-x-reverse">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                ${branch.name === 'الموقع الإلكتروني' ? 
                                    '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>' :
                                    '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>'
                                }
                            </svg>
                            <span>${branch.name === 'الموقع الإلكتروني' ? 'تسوق' : 'الاتجاهات'}</span>
                        </a>
                        ` : ''}
                    </div>
                </div>
            </div>
        `).join('');
    }

    /**
     * عرض أزرار التواصل
     */
    renderContactButtons() {
        const container = document.getElementById('contact-buttons');
        if (!container || !this.data?.contact) return;

        container.innerHTML = `
            <a href="https://wa.me/${this.data.contact.whatsapp.number.replace('+', '')}?text=${encodeURIComponent(this.data.contact.whatsapp.message)}" 
               target="_blank" 
               rel="noopener noreferrer"
               class="contact-button bg-contact-secondary hover-bg-contact-luxury-gold text-white px-6 py-4 rounded-xl saudi-bold text-center flex items-center justify-center space-x-3 space-x-reverse hover:shadow-lg">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                </svg>
                <span>تواصل عبر WhatsApp</span>
            </a>
            
            <a href="tel:${this.data.contact.phone}" 
               class="contact-button bg-contact-primary hover-bg-contact-secondary text-white px-6 py-4 rounded-xl saudi-bold text-center flex items-center justify-center space-x-3 space-x-reverse hover:shadow-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
                <span>اتصال مباشر</span>
            </a>
        `;
    }

    /**
     * تبديل حالة الفرع (فتح/إغلاق)
     */
    toggleBranch(index) {
        const content = document.getElementById(`branch-content-${index}`);
        const icon = document.getElementById(`branch-icon-${index}`);
        
        if (!content || !icon) return;

        const isActive = content.classList.contains('active');
        
        // إغلاق جميع الفروع الأخرى
        document.querySelectorAll('.accordion-content.active').forEach(item => {
            if (item.id !== `branch-content-${index}`) {
                item.classList.remove('active');
                const otherIndex = item.id.split('-')[2];
                const otherIcon = document.getElementById(`branch-icon-${otherIndex}`);
                if (otherIcon) {
                    otherIcon.style.transform = 'rotate(0deg)';
                }
            }
        });

        // تبديل الفرع الحالي
        if (isActive) {
            content.classList.remove('active');
            icon.style.transform = 'rotate(0deg)';
        } else {
            content.classList.add('active');
            icon.style.transform = 'rotate(180deg)';
        }
    }

    /**
     * فتح خرائط جوجل
     */
    openMaps(lat, lng, branchName) {
        // البحث عن "عطارة فيفا" في خرائط جوجل
        const searchQuery = encodeURIComponent('عطارة فيفا');
        const url = `https://www.google.com/maps/search/${searchQuery}`;
        window.open(url, '_blank');
        this.showToast(`جاري فتح خرائط جوجل للبحث عن عطارة فيفا`, 'info');
    }

    /**
     * إعداد مستمعي الأحداث
     */
    setupEventListeners() {
        // إضافة تأثيرات hover للأزرار
        document.addEventListener('mouseover', (e) => {
            if (e.target.matches('a[href^="tel:"]')) {
                this.showToast('اضغط للاتصال', 'info');
            }
        });

        // إضافة تأثيرات للنقر على الروابط
        document.addEventListener('click', (e) => {
            if (e.target.matches('a[href^="http"]')) {
                this.showToast('جاري فتح الرابط...', 'info');
            }
        });
    }

    /**
     * تبديل قسم الشركة
     */
    toggleDepartment(departmentId) {
        const content = document.getElementById(`${departmentId}-content`);
        const icon = document.getElementById(`${departmentId}-icon`);
        
        if (!content || !icon) return;
        
        const isHidden = content.classList.contains('hidden');
        
        // إغلاق جميع الأقسام الأخرى أولاً
        const allContents = document.querySelectorAll('.department-content');
        const allIcons = document.querySelectorAll('[id$="-icon"]');
        
        allContents.forEach(c => {
            if (c.id !== `${departmentId}-content`) {
                c.classList.add('hidden');
                c.classList.remove('block');
            }
        });
        
        allIcons.forEach(i => {
            if (i.id !== `${departmentId}-icon`) {
                i.style.transform = 'rotate(0deg)';
            }
        });
        
        // تبديل القسم المحدد
        if (isHidden) {
            // إظهار المحتوى
            content.classList.remove('hidden');
            content.classList.add('block');
            icon.style.transform = 'rotate(180deg)';
        } else {
            // إخفاء المحتوى
            content.classList.add('hidden');
            content.classList.remove('block');
            icon.style.transform = 'rotate(0deg)';
        }
    }

    /**
     * عرض رسالة تنبيه
     */
    showToast(message, type = 'info') {
        const toast = document.getElementById('toast');
        const toastMessage = document.getElementById('toast-message');
        
        if (!toast || !toastMessage) return;

        // تحديد لون الرسالة حسب النوع
        const colors = {
            success: 'bg-green-500',
            error: 'bg-red-500',
            info: 'bg-blue-500',
            warning: 'bg-yellow-500'
        };

        toast.className = `toast ${colors[type] || colors.info}`;
        toastMessage.textContent = message;
        toast.classList.add('show');

        // إخفاء الرسالة بعد 3 ثوان
        setTimeout(() => {
            toast.classList.remove('show');
        }, 3000);
    }

    /**
     * نسخ النص إلى الحافظة
     */
    async copyToClipboard(text) {
        try {
            await navigator.clipboard.writeText(text);
            this.showToast('تم نسخ الرابط!', 'success');
        } catch (error) {
            console.error('خطأ في النسخ:', error);
            this.showToast('فشل في نسخ الرابط', 'error');
        }
    }

    /**
     * تبديل قائمة المشاركة
     */
    toggleShareMenu() {
        const shareMenu = document.getElementById('shareMenu');
        if (shareMenu) {
            const isVisible = !shareMenu.classList.contains('opacity-0');
            
            if (isVisible) {
                // Hide menu
                shareMenu.classList.add('opacity-0', 'invisible', 'scale-95');
                shareMenu.classList.remove('opacity-100', 'visible', 'scale-100');
            } else {
                // Show menu
                shareMenu.classList.remove('opacity-0', 'invisible', 'scale-95');
                shareMenu.classList.add('opacity-100', 'visible', 'scale-100');
            }
        }
    }

    /**
     * عرض زر التقديم على الوظائف
     */
    renderJobApplication() {
        const jobButton = document.getElementById('job-application-button');
        const contactContainer = document.getElementById('contact-buttons-container');
        
        if (!jobButton || !contactContainer) return;

        // Get job application settings from localStorage or use defaults
        const jobSettings = this.getJobApplicationSettings();
        
        if (jobSettings.enabled) {
            // Update button text and link
            const textElement = document.getElementById('job-application-text');
            const tooltipElement = document.getElementById('job-application-tooltip');
            
            if (textElement) {
                textElement.textContent = jobSettings.text;
            }
            
            if (tooltipElement) {
                tooltipElement.textContent = jobSettings.text + ' المتاحة';
            }
            
            jobButton.href = jobSettings.url;
            jobButton.style.display = 'flex';
            
            // Update grid layout to 3 columns
            contactContainer.className = 'grid grid-cols-1 md:grid-cols-3 gap-3 md:gap-4 max-w-4xl mx-auto mb-8';
        } else {
            // Hide the job application button
            jobButton.style.display = 'none';
            
            // Update grid layout to 2 columns
            contactContainer.className = 'grid grid-cols-1 md:grid-cols-2 gap-3 md:gap-4 max-w-4xl mx-auto mb-8';
        }
    }

    /**
     * الحصول على إعدادات التقديم على الوظائف
     */
    getJobApplicationSettings() {
        const defaultSettings = {
            enabled: true,
            text: 'التقديم على الوظائف',
            url: 'https://forms.gle/rPVhAGC54Wv2EXGH9'
        };

        try {
            const savedSettings = localStorage.getItem('fyfa_job_application_settings');
            if (savedSettings) {
                return { ...defaultSettings, ...JSON.parse(savedSettings) };
            }
        } catch (error) {
            console.error('خطأ في قراءة إعدادات الوظائف:', error);
        }

        return defaultSettings;
    }

    /**
     * حفظ إعدادات التقديم على الوظائف
     */
    saveJobApplicationSettings(settings) {
        try {
            localStorage.setItem('fyfa_job_application_settings', JSON.stringify(settings));
            this.renderJobApplication(); // Re-render to apply changes
            return true;
        } catch (error) {
            console.error('خطأ في حفظ إعدادات الوظائف:', error);
            return false;
        }
    }

    /**
     * تحسين الأداء - Lazy Loading للصور
     */
    setupLazyLoading() {
        const images = document.querySelectorAll('img[data-src]');
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });

        images.forEach(img => imageObserver.observe(img));
    }
}

// تهيئة التطبيق عند تحميل الصفحة
let fyfaApp;
document.addEventListener('DOMContentLoaded', () => {
    fyfaApp = new FyfaApp();
    
    // إغلاق قائمة المشاركة عند النقر خارجها
    document.addEventListener('click', (event) => {
        const shareMenu = document.getElementById('shareMenu');
        const shareButton = event.target.closest('button[onclick*="toggleShareMenu"]');
        
        if (shareMenu && !shareButton && !shareMenu.contains(event.target)) {
            shareMenu.classList.add('opacity-0', 'invisible', 'scale-95');
            shareMenu.classList.remove('opacity-100', 'visible', 'scale-100');
        }
    });
});

// إضافة تأثيرات إضافية للصفحة
document.addEventListener('DOMContentLoaded', () => {
    // تأثير التمرير السلس
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // تأثير الظل المتحرك للبطاقات
    const cards = document.querySelectorAll('.branch-card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', () => {
            card.style.transform = 'translateY(-5px)';
        });
        
        card.addEventListener('mouseleave', () => {
            card.style.transform = 'translateY(0)';
        });
    });
});

/**
 * فتح الاتجاهات في خرائط جوجل
 */
function openDirections(location) {
    if (!location || location.trim() === '') {
        console.error('No location provided');
        return;
    }
    
    // فتح خرائط جوجل مع الموقع
    const mapsUrl = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(location)}`;
    window.open(mapsUrl, '_blank');
}

// إضافة دعم PWA (اختياري)
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js')
            .then(registration => {
                console.log('SW registered: ', registration);
            })
            .catch(registrationError => {
                console.log('SW registration failed: ', registrationError);
            });
    });
}
