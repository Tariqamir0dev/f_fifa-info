<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>شركة عطارة فيفا التجارية </title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/jpeg" href="{{ asset('assest/logo.jpeg') }}">
    <link rel="shortcut icon" type="image/jpeg" href="assest/logo.jpeg">
    <link rel="apple-touch-icon" href="assest/logo.jpeg">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Custom Saudi Font -->
    <style>
        @font-face {
            font-family: 'Saudi';
            src: url('assest/font/Saudi-Regular.ttf') format('truetype');
            font-weight: 400;
            font-style: normal;
            font-display: swap;
        }
        
        @font-face {
            font-family: 'Saudi';
            src: url('assest/font/Saudi-Bold.ttf') format('truetype');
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
                    }
                }
            }
        }
    </script>
    
    <style>
        :root {
            --primary: 35 25% 28%;          /* اللون الأساسي الداكن */
            --secondary: 50 25% 55%;        /* اللون الثانوي الذهبي */
            --luxury-gold: 45 45% 65%;      /* الذهبي الفاخر */
        }
        
        body {
            font-family: 'Saudi', 'Tajawal', sans-serif;
            font-feature-settings: 'liga' 1, 'kern' 1;
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        /* Saudi Font Specific Styles */
        .saudi-bold {
            font-family: 'Saudi', 'Tajawal', sans-serif;
            font-weight: 700;
        }
        
        .saudi-regular {
            font-family: 'Saudi', 'Tajawal', sans-serif;
            font-weight: 400;
        }
        
        .main-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            max-width: 100%;
            margin: 0 auto;
        }
        
        @media (max-width: 768px) {
            .main-card {
                margin: 0 16px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            }
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #645448 0%, #a7a26d 100%);
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(100, 84, 72, 0.3);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #a7a26d 0%, #645448 100%);
            transition: all 0.3s ease;
        }
        
        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(167, 162, 109, 0.3);
        }
        
        .branch-card {
            transition: all 0.3s ease;
            height: fit-content;
        }
        
        .branch-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }
        
        /* Improved Grid Layout */
        .branches-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1rem;
        }
        
        @media (min-width: 768px) {
            .branches-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (min-width: 1024px) {
            .branches-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }
        
        .accordion-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }
        
        .accordion-content.active {
            max-height: 200px;
        }
        
        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #645448;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            transform: translateX(100%);
            transition: transform 0.3s ease;
            z-index: 1000;
        }
        
        .toast.show {
            transform: translateX(0);
        }
        
        .social-icon {
            transition: all 0.3s ease;
        }
        
        .social-icon:hover {
            transform: scale(1.1);
        }
        
        /* Ensure SVG icons display correctly */
        svg {
            display: block;
            width: 100%;
            height: 100%;
        }
        
        /* Fix for SVG icons not showing */
        .social-link svg,
        .platform-icon svg {
            display: inline-block;
            vertical-align: middle;
            fill: currentColor;
        }
        
        /* Ensure no fallback text appears */
        .social-link::before,
        .social-link::after {
            display: none !important;
        }
        
        /* Custom Icon Styles */
        .icon-button {
            transition: all 0.3s ease-in-out;
        }
        
        .icon-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(100, 84, 72, 0.2);
        }
        
        .icon-button:active {
            transform: scale(0.95);
        }
        
        /* Enhanced Visual Hierarchy */
        .section-title {
            position: relative;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 2px;
            background: linear-gradient(135deg, #645448 0%, #a7a26d 100%);
            border-radius: 1px;
        }
        
        /* Improved Footer */
        .footer-link {
            position: relative;
            overflow: hidden;
        }
        
        .footer-link::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 1px;
            background: #a7a26d;
            transition: width 0.3s ease;
        }
        
        .footer-link:hover::before {
            width: 100%;
        }
        
        /* Contact Section Colors */
        .contact-primary {
            color: hsl(var(--primary));
        }
        
        .contact-secondary {
            color: hsl(var(--secondary));
        }
        
        .contact-luxury-gold {
            color: hsl(var(--luxury-gold));
        }
        
        .bg-contact-primary {
            background-color: hsl(var(--primary));
        }
        
        .bg-contact-secondary {
            background-color: hsl(var(--secondary));
        }
        
        .bg-contact-luxury-gold {
            background-color: hsl(var(--luxury-gold));
        }
        
        .border-contact-primary {
            border-color: hsl(var(--primary));
        }
        
        .border-contact-secondary {
            border-color: hsl(var(--secondary));
        }
        
        .hover-bg-contact-secondary:hover {
            background-color: hsl(var(--secondary));
        }
        
        .hover-bg-contact-luxury-gold:hover {
            background-color: hsl(var(--luxury-gold));
        }
        
        /* Contact Section Enhancements */
        .contact-section {
            background: linear-gradient(135deg, hsl(var(--primary) / 0.05) 0%, hsl(var(--secondary) / 0.05) 100%);
            border: 1px solid hsl(var(--primary) / 0.1);
        }
        
        .contact-button {
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .contact-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .contact-button:hover::before {
            left: 100%;
        }
        
        .banner-image {
            width: 100%;
            height: auto;
            border-radius: 16px 16px 0 0;
            object-fit: cover;
            max-height: 400px;
        }
        
        .content-overlay {
            background: linear-gradient(to top, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.3) 50%, transparent 100%);
        }
        
        .service-tag {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
        }
        
        .service-tag:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }
        
        @media (max-width: 768px) {
            .banner-image {
                max-height: 250px;
            }
        }
        
        /* Trust Badge Styles */
        .trust-badge {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px rgba(59, 130, 246, 0.3);
            animation: trustPulse 2s ease-in-out infinite;
        }
        
        @keyframes trustPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        .trust-badge:hover {
            animation: none;
            transform: scale(1.1);
            box-shadow: 0 12px 40px rgba(59, 130, 246, 0.4);
        }
        
        .trust-check {
            animation: checkBounce 1.5s ease-in-out infinite;
        }
        
        @keyframes checkBounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-2px); }
        }
    </style>
</head>
<body class="bg-gray-100 font-saudi min-h-screen py-4 md:py-8">
    
    <!-- Toast Notification -->
    <div id="toast" class="toast">
        <span id="toast-message"></span>
    </div>
    
    <!-- Main Card Container -->
  @yield('content')
    
    <!-- JavaScript -->
    <script src="{{ asset('assest/app.js') }}"></script>
    
    <!-- Dynamic Content Loading Script -->
    <script>
        // Function to load dynamic content
        function loadDynamicContent() {
            fetch('/api/content')
                .then(response => response.json())
                .then(data => {
                    // Update title if element exists
                    const titleElement = document.querySelector('.dynamic-title');
                    if (titleElement && data.title) {
                        titleElement.textContent = data.title;
                    }
                    
                    // Update description if element exists
                    const descriptionElement = document.querySelector('.dynamic-description');
                    if (descriptionElement && data.description) {
                        descriptionElement.textContent = data.description;
                    }
                    
                    // Update banner image if element exists
                    const bannerImage = document.querySelector('.dynamic-banner');
                    if (bannerImage && data.image) {
                        bannerImage.src = data.image;
                        bannerImage.alt = data.title || 'عطارة فيفا - بانر الشركة';
                    }
                })
                .catch(error => {
                    console.log('Dynamic content loading failed, using default content');
                });
        }
        
        // Load content when page loads
        document.addEventListener('DOMContentLoaded', function() {
            loadDynamicContent();
        });
    </script>
</body>
</html>
