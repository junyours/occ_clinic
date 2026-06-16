<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#1e40af">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    
    <title>@yield('title') - OCC Clinic Management</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            -webkit-tap-highlight-color: transparent;
            -webkit-touch-callout: none;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            overscroll-behavior: none;
        }

        /* Loading screen */
        .loading-screen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }

        .loading-screen.hidden {
            opacity: 0;
            visibility: hidden;
        }

        .loading-logo {
            height: 80px;
            width: 80px;
            animation: pulse 1.5s ease-in-out infinite alternate;
        }

        @keyframes pulse {
            from { transform: scale(1); opacity: 0.7; }
            to { transform: scale(1.1); opacity: 1; }
        }

        .loading-text {
            font-size: 1.125rem;
            font-weight: 500;
            margin-top: 1rem;
            color: #374151;
        }

        /* Mobile-first responsive navigation */
        .mobile-nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 50;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease;
        }

        .mobile-nav.hidden-nav {
            transform: translateY(-100%);
        }

        /* Safe area for notched devices (iPhone X+) */
        @supports (padding: max(0px)) {
            .safe-top {
                padding-top: max(env(safe-area-inset-top), 16px);
            }
            .safe-bottom {
                padding-bottom: max(env(safe-area-inset-bottom), 16px);
            }
        }

        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
        }

        /* Touch-friendly buttons */
        .btn-touch {
            min-height: 44px;
            min-width: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            touch-action: manipulation;
        }

        /* Logo spin animation */
        @keyframes spin360 {
            from { transform: rotate(0deg) scale(1); }
            50% { transform: rotate(180deg) scale(1.15); }
            to { transform: rotate(360deg) scale(1); }
        }

        .logo-spin {
            animation: spin360 1s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        .logo-clickable {
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .logo-clickable:hover {
            transform: scale(1.05);
            filter: drop-shadow(0 8px 16px rgba(30, 64, 175, 0.3));
        }

        .logo-clickable:active {
            transform: scale(0.95);
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes slideUp {
            from { 
                opacity: 0; 
                transform: translateY(20px); 
            }
            to { 
                opacity: 1; 
                transform: translateY(0); 
            }
        }

        .animate-fade-in {
            animation: fadeIn 0.5s ease-out;
        }

        .animate-slide-up {
            animation: slideUp 0.5s ease-out;
        }

        /* Mobile menu */
        .mobile-menu {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 40;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }

        .mobile-menu.active {
            opacity: 1;
            visibility: visible;
        }

        .mobile-menu-content {
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            width: 80%;
            max-width: 300px;
            background: white;
            transform: translateX(100%);
            transition: transform 0.3s ease;
            overflow-y: auto;
        }

        .mobile-menu.active .mobile-menu-content {
            transform: translateX(0);
        }

        /* Loading spinner */
        .spinner {
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-top-color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            animation: spin 0.6s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Toast notifications */
        .toast {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%) translateY(100px);
            background: #1f2937;
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            z-index: 9999;
            opacity: 0;
            transition: all 0.3s ease;
            max-width: 90%;
        }

        .toast.show {
            transform: translateX(-50%) translateY(0);
            opacity: 1;
        }

        /* Responsive breakpoints helper */
        @media (min-width: 640px) {
            .container-custom {
                max-width: 640px;
            }
        }

        @media (min-width: 768px) {
            .container-custom {
                max-width: 768px;
            }
        }

        @media (min-width: 1024px) {
            .container-custom {
                max-width: 1024px;
            }
        }

        @media (min-width: 1280px) {
            .container-custom {
                max-width: 1280px;
            }
        }

        /* UPDATED: Enhanced navigation styles with blue background active state */
        .nav-link {
            position: relative;
            transition: all 0.3s ease;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 600;
            color: #4b5563;
            background: transparent;
            border: none;
            cursor: pointer;
            font-size: 15px;
            overflow: hidden;
        }

        .nav-link.active {
            background: #2563eb;
            color: white;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.4);
        }

        .nav-link:hover:not(.active) {
            color: #2563eb;
            transform: translateY(-2px);
        }

        /* UPDATED: Register button styles - same as other navigation items */
        .register-btn {
            background: transparent;
            color: #4b5563;
            font-weight: 600;
            border: none;
            transition: all 0.3s ease;
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 15px;
            cursor: pointer;
            overflow: hidden;
        }

        .register-btn:hover {
            color: #2563eb;
            transform: translateY(-2px);
        }

        .register-btn.active {
            background: #2563eb;
            color: white;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.4);
        }

        .register-btn.active:hover {
            background: #1d4ed8;
            color: white;
        }

        /* NEW: Enhanced logo size */
        .logo-large {
            height: 50px;
            width: 50px;
        }

        @media (min-width: 768px) {
            .logo-large {
                height: 60px;
                width: 60px;
            }
        }

        /* UPDATED: Enhanced mobile menu items with blue background active state */
        .mobile-nav-link {
            display: flex;
            align-items: center;
            padding: 14px 20px;
            border-radius: 10px;
            transition: all 0.3s ease;
            margin-bottom: 4px;
            font-weight: 500;
            color: #4b5563;
            background: transparent;
            border: none;
            cursor: pointer;
            width: 100%;
            text-align: left;
            font-size: 15px;
        }

        .mobile-nav-link.active {
            background: #2563eb;
            color: white;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.4);
        }

        .mobile-nav-link:not(.active):hover {
            color: #2563eb;
            transform: translateY(-2px);
        }

        .mobile-nav-link i {
            width: 20px;
            margin-right: 12px;
            text-align: center;
        }

        /* UPDATED: Mobile register button styles - same as other navigation items */
        .mobile-register-btn {
            background: transparent;
            color: #4b5563;
            font-weight: 600;
            border: none;
            transition: all 0.3s ease;
            padding: 14px 20px;
            border-radius: 10px;
            font-size: 15px;
            cursor: pointer;
            width: 100%;
            text-align: center;
        }

        .mobile-register-btn:hover {
            color: #2563eb;
            transform: translateY(-2px);
        }

        .mobile-register-btn.active {
            background: #2563eb;
            color: white;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.4);
        }

        .mobile-register-btn.active:hover {
            background: #1d4ed8;
            color: white;
        }

        /* NEW: Quick loading animation */
        .quick-load {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.95);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 9998;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }

        .quick-load.active {
            opacity: 1;
            visibility: visible;
        }

        .quick-load-logo {
            height: 70px;
            width: 70px;
            animation: quickSpin 0.8s ease-in-out;
        }

        @keyframes quickSpin {
            0% { transform: rotate(0deg) scale(0.8); opacity: 0; }
            50% { transform: rotate(180deg) scale(1.2); opacity: 1; }
            100% { transform: rotate(360deg) scale(1); opacity: 0; }
        }

        .quick-load-text {
            font-size: 1rem;
            font-weight: 500;
            margin-top: 1rem;
            color: #374151;
            opacity: 0;
            animation: fadeInText 0.5s ease 0.4s forwards;
        }

        @keyframes fadeInText {
            to { opacity: 1; }
        }

        /* NEW: Improved responsive design */
        @media (max-width: 640px) {
            .nav-brand-text {
                font-size: 0.875rem;
            }
            
            .nav-brand-subtext {
                display: none;
            }
            
            .loading-logo, .quick-load-logo {
                height: 60px;
                width: 60px;
            }
            
            .loading-text, .quick-load-text {
                font-size: 1rem;
            }
        }

        @media (max-width: 480px) {
            .mobile-menu-content {
                width: 85%;
            }
            
            .logo-large {
                height: 45px;
                width: 45px;
            }
        }

        /* NEW: Smooth page transitions */
        .page-transition {
            animation: fadeIn 0.4s ease-out;
        }
    </style>
    
    @stack('styles')
</head>
<body class="antialiased bg-gray-50">
    <!-- Loading Screen -->
    <div id="loadingScreen" class="loading-screen">
        <img src="{{ asset('images/occ-logo.png') }}" alt="OCC Logo" class="loading-logo">
        <p class="loading-text">Loading OCC Clinic Management System
    </div>

   

    <!-- Mobile Navigation -->
    <nav class="mobile-nav safe-top">
        <div class="container-custom mx-auto px-4">
            <div class="flex items-center justify-between h-16">
                <!-- Logo and Brand -->
                <div class="flex items-center gap-2 md:gap-3">
                    <img src="{{ asset('images/occ-logo.png') }}" 
                         alt="OCC Logo" 
                         class="logo-large object-contain logo-clickable"
                         onclick="refreshPage()">
                    <div class="hidden sm:block">
                        <span class="nav-brand-text text-base md:text-lg font-bold text-gray-900">Opol Community College</span>
                        <p class="nav-brand-subtext text-xs text-gray-500 hidden md:block">Clinic Management System</p>
                    </div>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center gap-2">
                    <a href="{{ route('home') }}" 
                       class="nav-link text-sm {{ request()->routeIs('home') ? 'active' : '' }}"
                       onclick="showQuickLoad(); setActiveNav(this);">
                        Home
                    </a>
                    <a href="{{ route('news.index') }}" 
                       class="nav-link text-sm {{ request()->routeIs('news.index') ? 'active' : '' }}"
                       onclick="showQuickLoad(); setActiveNav(this);">
                        News
                    </a>
                    
                    @guest
                        <a href="{{ route('login') }}" 
                           class="nav-link text-sm {{ request()->routeIs('login') ? 'active' : '' }}"
                           onclick="showQuickLoad(); setActiveNav(this);">
                            Login
                        </a>
                        <a href="{{ route('register') }}" 
                           class="register-btn text-sm rounded-lg transition ml-1 {{ request()->routeIs('register') ? 'active' : '' }}"
                           onclick="showQuickLoad(); setActiveNav(this);">
                            Register
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" 
                           class="register-btn text-sm rounded-lg transition ml-1 {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                           onclick="showQuickLoad(); setActiveNav(this);">
                            Dashboard
                        </a>
                    @endguest
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="md:hidden btn-touch p-2 rounded-lg hover:bg-gray-100 transition">
                    <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu Overlay -->
    <div id="mobile-menu" class="mobile-menu md:hidden">
        <div class="mobile-menu-content safe-top safe-bottom">
            <!-- Close Button -->
            <div class="flex items-center justify-between p-4 border-b">
                <span class="text-lg font-bold text-gray-900">Menu</span>
                <button id="close-menu-btn" class="btn-touch p-2 rounded-lg hover:bg-gray-100 transition">
                    <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Menu Items -->
            <div class="p-4 space-y-2">
                <!-- Logo in Mobile Menu -->
                <div class="flex justify-center mb-6">
                    <img src="{{ asset('images/occ-logo.png') }}" 
                         alt="OCC Logo" 
                         class="logo-large object-contain logo-clickable"
                         onclick="refreshPage()">
                </div>
                
                <a href="{{ route('home') }}" 
                   class="mobile-nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                   onclick="showQuickLoad(); setActiveMobileNav(this);">
                    <i class="fas fa-home"></i>
                    Home
                </a>
                <a href="{{ route('news.index') }}" 
                   class="mobile-nav-link {{ request()->routeIs('news.index') ? 'active' : '' }}"
                   onclick="showQuickLoad(); setActiveMobileNav(this);">
                    <i class="fas fa-newspaper"></i>
                    News & Updates
                </a>
                
                @guest
                    <div class="pt-4 mt-4 border-t space-y-2">
                        <a href="{{ route('login') }}" 
                           class="mobile-nav-link {{ request()->routeIs('login') ? 'active' : '' }}"
                           onclick="showQuickLoad(); setActiveMobileNav(this);">
                            <i class="fas fa-sign-in-alt"></i>
                            Login
                        </a>
                        <a href="{{ route('register') }}" 
                           class="mobile-register-btn font-semibold transition {{ request()->routeIs('register') ? 'active' : '' }}"
                           onclick="showQuickLoad(); setActiveMobileNav(this);">
                            Register
                        </a>
                    </div>
                @else
                    <div class="pt-4 mt-4 border-t">
                        <a href="{{ route('dashboard') }}" 
                           class="mobile-register-btn font-semibold transition {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                           onclick="showQuickLoad(); setActiveMobileNav(this);">
                            Go to Dashboard
                        </a>
                    </div>
                @endguest
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="pt-16 min-h-screen page-transition">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-12 safe-bottom">
        <div class="container-custom mx-auto px-4 py-8">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/occ-logo.png') }}" 
                         alt="OCC Logo" 
                         class="logo-large object-contain logo-clickable"
                         onclick="refreshPage()">
                    <div>
                        <p class="text-sm font-semibold text-gray-900">Opol Community College</p>
                        <p class="text-xs text-gray-500">Clinic Management System</p>
                    </div>
                </div>
                <div class="text-center md:text-right">
                    <p class="text-sm text-gray-600">&copy; {{ date('Y') }} OCC Clinic. All rights reserved.</p>
                    <p class="text-xs text-gray-500 mt-1">Made with care for student health</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Toast Container -->
    <div id="toast-container"></div>

    <!-- Scripts -->
    <script>
        // Hide loading screen when page is fully loaded
        window.addEventListener('load', function() {
            setTimeout(function() {
                const loadingScreen = document.getElementById('loadingScreen');
                if (loadingScreen) {
                    loadingScreen.classList.add('hidden');
                    setTimeout(() => loadingScreen.remove(), 500);
                }
            }, 800);
        });

        // Show quick loading animation
        function showQuickLoad() {
            const quickLoad = document.getElementById('quickLoad');
            if (quickLoad) {
                quickLoad.classList.add('active');
                setTimeout(() => {
                    quickLoad.classList.remove('active');
                }, 800);
            }
        }

        // Refresh page function for logo clicks
        function refreshPage() {
            showQuickLoad();
            setTimeout(() => {
                window.location.reload();
            }, 800);
        }

        // Set active navigation for desktop
        function setActiveNav(clickedElement) {
            // Remove active class from all nav links and register buttons
            document.querySelectorAll('.nav-link.active, .register-btn.active').forEach(element => {
                element.classList.remove('active');
            });
            
            // Add active class to clicked element
            clickedElement.classList.add('active');
        }

        // Set active navigation for mobile
        function setActiveMobileNav(clickedElement) {
            // Remove active class from all mobile nav links and register buttons
            document.querySelectorAll('.mobile-nav-link.active, .mobile-register-btn.active').forEach(element => {
                element.classList.remove('active');
            });
            
            // Add active class to clicked element
            clickedElement.classList.add('active');
            
            // Close mobile menu after click
            const mobileMenu = document.getElementById('mobile-menu');
            mobileMenu?.classList.remove('active');
            document.body.style.overflow = '';
        }

        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const closeMenuBtn = document.getElementById('close-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');

        mobileMenuBtn?.addEventListener('click', () => {
            mobileMenu?.classList.add('active');
            document.body.style.overflow = 'hidden';
        });

        closeMenuBtn?.addEventListener('click', () => {
            mobileMenu?.classList.remove('active');
            document.body.style.overflow = '';
        });

        mobileMenu?.addEventListener('click', (e) => {
            if (e.target === mobileMenu) {
                mobileMenu.classList.remove('active');
                document.body.style.overflow = '';
            }
        });

        // Hide navigation on scroll down, show on scroll up
        let lastScrollTop = 0;
        const nav = document.querySelector('.mobile-nav');
        
        window.addEventListener('scroll', () => {
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            
            if (scrollTop > lastScrollTop && scrollTop > 100) {
                nav?.classList.add('hidden-nav');
            } else {
                nav?.classList.remove('hidden-nav');
            }
            
            lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
        }, { passive: true });

        // Toast notification function
        function showToast(message, type = 'info', duration = 3000) {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = 'toast';
            
            const icon = type === 'success' ? '✓' : type === 'error' ? '✕' : 'ℹ';
            toast.innerHTML = `<span class="mr-2">${icon}</span>${message}`;
            
            if (type === 'success') toast.style.background = '#10b981';
            if (type === 'error') toast.style.background = '#ef4444';
            
            container.appendChild(toast);
            
            setTimeout(() => toast.classList.add('show'), 100);
            
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 300);
            }, duration);
        }

        // Flash messages
        @if(session('success'))
            showToast("{{ session('success') }}", 'success');
        @endif

        @if(session('error'))
            showToast("{{ session('error') }}", 'error');
        @endif

        @if($errors->any())
            showToast("{{ $errors->first() }}", 'error');
        @endif

        // Prevent double-tap zoom on iOS
        let lastTouchEnd = 0;
        document.addEventListener('touchend', (event) => {
            const now = Date.now();
            if (now - lastTouchEnd <= 300) {
                event.preventDefault();
            }
            lastTouchEnd = now;
        }, false);

        // Add loading state to forms
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                const submitBtn = this.querySelector('button[type="submit"]');
                if (submitBtn && !submitBtn.disabled) {
                    submitBtn.disabled = true;
                    const originalContent = submitBtn.innerHTML;
                    submitBtn.innerHTML = '<div class="spinner mx-auto"></div>';
                    
                    // Re-enable after 3 seconds as fallback
                    setTimeout(() => {
                        if (submitBtn.disabled) {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = originalContent;
                        }
                    }, 3000);
                }
            });
        });

        // Better responsive handling for window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 768) {
                // Close mobile menu when switching to desktop
                mobileMenu?.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
    </script>
    
    @stack('scripts')
</body>
</html>