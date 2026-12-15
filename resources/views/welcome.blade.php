<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Goldendoodle - Safe & Loving Dog Rehoming Platform</title>
    <meta name="description" content="Goldendoodle is a compassionate dog rehoming platform connecting loving adopters with verified dog providers and rescue shelters.">
    <script>
        if ('scrollRestoration' in history) {
            history.scrollRestoration = 'manual';
        }
        if (!window.location.hash) {
            window.scrollTo(0, 0);
        }
    </script>

    <!-- Local Leaflet CSS for Live Interactive Map -->
    <link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Smooth link underline and color darkening on hover/focus */
        .nav-link {
            position: relative;
            transition: color 0.2s ease, text-decoration 0.2s ease;
        }
        .nav-link:hover, .nav-link:active, .nav-link:focus {
            color: #7c3322 !important;
            text-decoration: underline !important;
            text-underline-offset: 8px !important;
            text-decoration-thickness: 2px !important;
        }

        /* Leaflet map custom popup styling */
        .leaflet-popup-content-wrapper {
            border-radius: 1rem;
            padding: 0;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.15);
        }
        .leaflet-popup-content {
            margin: 0;
            line-height: 1.4;
        }
    </style>
</head>
<body class="bg-[#fbf7f0] text-zinc-900 font-sans antialiased overflow-x-hidden selection:bg-[#b4533c] selection:text-white">

    <!-- MAIN WRAPPER -->
    <div class="relative z-10 flex flex-col min-h-screen">



        <!-- HEADER / NAVIGATION -->
        <header class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-4">
            <div class="flex items-center justify-between gap-4">
                
                <!-- LOGO: Goldendoodle with cute puppy emblem -->
                <a href="#home" class="flex items-center gap-3 group focus:outline-none p-1">
                    <div class="relative flex items-center justify-center w-11 h-11 rounded-full bg-gradient-to-tr from-[#b4533c] to-[#cf6f57] text-white shadow-md shadow-[#b4533c]/20 group-hover:scale-105 transition-transform duration-200">
                        <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                            <path d="M18 4a2 2 0 0 0-2 2v.56a5.98 5.98 0 0 0-8 0V6a2 2 0 1 0-4 0c0 4.14 2.5 7.6 6 8.65V18a3 3 0 0 0 3 3h2a3 3 0 0 0 3-3v-3.35c3.5-1.05 6-4.51 6-8.65a2 2 0 0 0-2-2zm-12 2a.5.5 0 0 1 1 0v1.64c-.37.4-.7.83-1 1.3V6zm14 0v2.94c-.3-.47-.63-.9-1-1.3V6a.5.5 0 0 1 1 0zM12 7a4 4 0 0 1 4 4c0 1.93-1.07 3.5-2.5 3.88V13.5a1.5 1.5 0 0 0-3 0v1.38C9.07 14.5 8 12.93 8 11a4 4 0 0 1 4-4zm1.5 9.5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5V15h3v1.5z"/>
                        </svg>
                        <span class="absolute -top-1 -right-1 flex h-4 w-4 items-center justify-center rounded-full bg-[#f3ddd1] text-[#b4533c] text-[10px] font-bold">♥</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-xl font-black tracking-tight text-zinc-900 group-hover:text-[#7c3322] transition-colors">
                            Goldendoodle
                        </span>
                    </div>
                </a>

                <!-- DESKTOP NAVIGATION LINKS: Ordered chronologically as the page flows -->
                <!-- 1. Home | 2. About Us | 3. Why Choose Us | 4. Dogs | 5. Map -->
                <nav class="hidden lg:flex items-center gap-4 xl:gap-7 text-sm xl:text-[15px] font-bold text-zinc-900">
                    <!-- 1. Home -->
                    <a href="#home" class="nav-link text-zinc-900">
                        <span data-i18n="nav_home">Home</span>
                    </a>
                    
                    <!-- 2. About Us -->
                    <a href="#about" class="nav-link text-zinc-900">
                        <span data-i18n="nav_about">About Us</span>
                    </a>
                    
                    <!-- 3. Why Choose Us -->
                    <a href="#why-choose-us" class="nav-link text-zinc-900">
                        <span data-i18n="nav_why">Why Choose Us</span>
                    </a>
                    
                    <!-- 4. Dogs -->
                    <a href="#dogs" class="nav-link text-zinc-900">
                        <span data-i18n="nav_dogs">Dogs</span>
                    </a>

                    <!-- 5. Map (Changed from 'Find Near Me' to 'Map' as requested) -->
                    <a href="#map-section" class="nav-link text-zinc-900 flex items-center gap-1.5">
                        <span>🗺️</span>
                        <span data-i18n="nav_map">Map</span>
                    </a>
                </nav>

                <!-- TOP RIGHT: Language Toggle, Person Account Dropdown (Mobile), Auth Buttons (Desktop), Slide Drawer Trigger -->
                <div class="flex items-center justify-end gap-2 sm:gap-3 shrink-0">
                    <!-- UNIFIED LANGUAGE TOGGLE DROPDOWN (Compact up top on phone, full label on desktop) -->
                    <div class="relative inline-block text-left" id="language-dropdown-container">
                        <button type="button"
                                id="language-toggle-btn"
                                onclick="toggleLanguageMenu()"
                                aria-label="Select Language"
                                class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-2 sm:py-1.5 rounded-full border border-stone-300 bg-white hover:bg-stone-50 text-zinc-900 text-xs font-bold transition-all shadow-xs focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                            <svg class="w-4 h-4 text-[#b4533c] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10" stroke-width="1.8"/>
                                <path stroke-width="1.8" d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
                            </svg>
                            <span id="current-lang-short" class="sm:hidden">EN</span>
                            <span id="current-lang-label" class="hidden sm:inline">English (EN)</span>
                            <svg class="w-3.5 h-3.5 text-zinc-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <!-- Compact Language Dropdown Menu -->
                        <div id="language-menu"
                             class="hidden absolute right-0 mt-2 w-60 max-h-80 overflow-y-auto rounded-2xl bg-white shadow-xl ring-1 ring-black/5 divide-y divide-zinc-100 focus:outline-none z-50 transform origin-top-right transition-all">
                            <div class="p-2">
                                <p class="px-3 py-1.5 text-[11px] font-black text-[#b4533c] uppercase tracking-wider flex items-center gap-1.5">
                                    <span>🌍</span> African Languages
                                </p>
                                <button onclick="setLanguage('sw', 'Kiswahili (SW)')" class="w-full flex items-center justify-between px-3 py-2 text-xs text-zinc-700 hover:bg-[#f3ddd1]/55 hover:text-[#b4533c] rounded-xl transition-colors font-semibold">
                                    <span class="flex items-center gap-2"><span>🇰🇪</span> Kiswahili</span>
                                    <span class="text-[10px] text-zinc-400 font-bold">SW</span>
                                </button>
                                <button onclick="setLanguage('yo', 'Yorùbá (YO)')" class="w-full flex items-center justify-between px-3 py-2 text-xs text-zinc-700 hover:bg-[#f3ddd1]/55 hover:text-[#b4533c] rounded-xl transition-colors font-semibold">
                                    <span class="flex items-center gap-2"><span>🇳🇬</span> Yorùbá</span>
                                    <span class="text-[10px] text-zinc-400 font-bold">YO</span>
                                </button>
                                <button onclick="setLanguage('ha', 'Hausa (HA)')" class="w-full flex items-center justify-between px-3 py-2 text-xs text-zinc-700 hover:bg-[#f3ddd1]/55 hover:text-[#b4533c] rounded-xl transition-colors font-semibold">
                                    <span class="flex items-center gap-2"><span>🇳🇬</span> Hausa</span>
                                    <span class="text-[10px] text-zinc-400 font-bold">HA</span>
                                </button>
                                <button onclick="setLanguage('zu', 'isiZulu (ZU)')" class="w-full flex items-center justify-between px-3 py-2 text-xs text-zinc-700 hover:bg-[#f3ddd1]/55 hover:text-[#b4533c] rounded-xl transition-colors font-semibold">
                                    <span class="flex items-center gap-2"><span>🇿🇦</span> isiZulu</span>
                                    <span class="text-[10px] text-zinc-400 font-bold">ZU</span>
                                </button>
                                <button onclick="setLanguage('am', 'አማርኛ (AM)')" class="w-full flex items-center justify-between px-3 py-2 text-xs text-zinc-700 hover:bg-[#f3ddd1]/55 hover:text-[#b4533c] rounded-xl transition-colors font-semibold">
                                    <span class="flex items-center gap-2"><span>🇪🇹</span> አማርኛ (Amharic)</span>
                                    <span class="text-[10px] text-zinc-400 font-bold">AM</span>
                                </button>
                                <button onclick="setLanguage('af', 'Afrikaans (AF)')" class="w-full flex items-center justify-between px-3 py-2 text-xs text-zinc-700 hover:bg-[#f3ddd1]/55 hover:text-[#b4533c] rounded-xl transition-colors font-semibold">
                                    <span class="flex items-center gap-2"><span>🇿🇦</span> Afrikaans</span>
                                    <span class="text-[10px] text-zinc-400 font-bold">AF</span>
                                </button>
                            </div>
                            <div class="p-2">
                                <p class="px-3 py-1.5 text-[11px] font-bold text-zinc-400 uppercase tracking-wider flex items-center gap-1.5">
                                    <span>🌐</span> International Languages
                                </p>
                                <button onclick="setLanguage('en', 'English (EN)')" class="w-full flex items-center justify-between px-3 py-2 text-xs text-zinc-700 hover:bg-[#f3ddd1]/55 hover:text-[#b4533c] rounded-xl transition-colors font-semibold">
                                    <span class="flex items-center gap-2"><span>🇬🇧</span> English</span>
                                    <span class="text-[10px] text-zinc-400">EN</span>
                                </button>
                                <button onclick="setLanguage('fr', 'Français (FR)')" class="w-full flex items-center justify-between px-3 py-2 text-xs text-zinc-700 hover:bg-[#f3ddd1]/55 hover:text-[#b4533c] rounded-xl transition-colors font-semibold">
                                    <span class="flex items-center gap-2"><span>🇫🇷</span> Français</span>
                                    <span class="text-[10px] text-zinc-400">FR</span>
                                </button>
                                <button onclick="setLanguage('es', 'Español (ES)')" class="w-full flex items-center justify-between px-3 py-2 text-xs text-zinc-700 hover:bg-[#f3ddd1]/55 hover:text-[#b4533c] rounded-xl transition-colors font-semibold">
                                    <span class="flex items-center gap-2"><span>🇪🇸</span> Español</span>
                                    <span class="text-[10px] text-zinc-400">ES</span>
                                </button>
                                <button onclick="setLanguage('de', 'Deutsch (DE)')" class="w-full flex items-center justify-between px-3 py-2 text-xs text-zinc-700 hover:bg-[#f3ddd1]/55 hover:text-[#b4533c] rounded-xl transition-colors font-semibold">
                                    <span class="flex items-center gap-2"><span>🇩🇪</span> Deutsch</span>
                                    <span class="text-[10px] text-zinc-400">DE</span>
                                </button>
                                <button onclick="setLanguage('ar', 'العربية (AR)')" class="w-full flex items-center justify-between px-3 py-2 text-xs text-zinc-700 hover:bg-[#f3ddd1]/55 hover:text-[#b4533c] rounded-xl transition-colors font-semibold">
                                    <span class="flex items-center gap-2"><span>🇸🇦</span> العربية</span>
                                    <span class="text-[10px] text-zinc-400">AR</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- MOBILE PERSON ICON ACCOUNT DROPDOWN (Log In / Create Account or Dashboard / Sign Out) -->
                    <div class="relative sm:hidden" id="mobile-account-dropdown-container">
                        <button type="button"
                                onclick="toggleMobileAccountMenu()"
                                aria-label="Account menu"
                                class="inline-flex items-center justify-center w-9 h-9 rounded-full border border-stone-300 bg-white hover:bg-stone-50 text-zinc-900 hover:text-[#b4533c] shadow-xs transition-all focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </button>

                        <div id="mobile-account-menu"
                             class="hidden absolute right-0 mt-2 w-48 rounded-2xl bg-white shadow-xl ring-1 ring-black/5 p-2 z-50 transform origin-top-right">
                            @guest
                                <a href="{{ route('login') }}"
                                   class="flex items-center gap-2.5 w-full px-3.5 py-2.5 rounded-xl text-xs font-bold text-zinc-800 hover:bg-[#f3ddd1]/55 hover:text-[#b4533c] transition-colors">
                                    <svg class="w-4 h-4 text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                                    </svg>
                                    <span>Log In</span>
                                </a>
                                <a href="{{ route('register') }}"
                                   class="mt-1 flex items-center gap-2.5 w-full px-3.5 py-2.5 rounded-xl text-xs font-bold text-white bg-[#b4533c] hover:bg-[#923f2b] transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                    </svg>
                                    <span>Create Account</span>
                                </a>
                            @else
                                <div class="px-3 py-2 border-b border-stone-100 mb-1">
                                    <p class="text-xs font-black text-zinc-900 truncate">{{ Auth::user()->name }}</p>
                                    <p class="text-[10px] text-zinc-500 truncate">{{ Auth::user()->email }}</p>
                                </div>
                                @if (Auth::user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 w-full px-3 py-2 rounded-xl text-xs font-bold text-zinc-800 hover:bg-[#f3ddd1]/55 hover:text-[#b4533c]">
                                        <span>👑</span> <span>Admin Panel</span>
                                    </a>
                                @elseif (Auth::user()->isProvider())
                                    <a href="{{ route('provider.dashboard') }}" class="flex items-center gap-2 w-full px-3 py-2 rounded-xl text-xs font-bold text-zinc-800 hover:bg-[#f3ddd1]/55 hover:text-[#b4533c]">
                                        <span>🏡</span> <span>Provider Portal</span>
                                    </a>
                                @else
                                    <a href="{{ route('client.dashboard') }}" class="flex items-center gap-2 w-full px-3 py-2 rounded-xl text-xs font-bold text-zinc-800 hover:bg-[#f3ddd1]/55 hover:text-[#b4533c]">
                                        <span>📋</span> <span>Adopter Dashboard</span>
                                    </a>
                                @endif
                                <form method="POST" action="{{ route('logout') }}" class="mt-1">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-3 py-2 rounded-xl text-xs font-bold text-red-600 hover:bg-red-50 transition-colors">
                                        Sign Out
                                    </button>
                                </form>
                            @endguest
                        </div>
                    </div>

                    <!-- DESKTOP / TABLET ACCOUNT BUTTONS -->
                    @auth
                        <div class="hidden sm:flex items-center justify-end gap-2 sm:gap-3">
                            <!-- Role Dashboard Link -->
                            @if (Auth::user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" 
                                   class="px-3.5 sm:px-4 py-2 rounded-full text-xs font-black text-white bg-[#b4533c] hover:bg-[#923f2b] shadow-sm flex items-center gap-1.5 whitespace-nowrap transition">
                                    <span>👑</span> Admin Panel
                                </a>
                            @elseif (Auth::user()->isProvider())
                                <a href="{{ route('provider.dashboard') }}" 
                                   class="px-3.5 sm:px-4 py-2 rounded-full text-xs font-bold text-white bg-[#b4533c] hover:bg-[#923f2b] shadow-sm flex items-center gap-1.5 whitespace-nowrap transition">
                                    <span>🏡</span> Provider Portal
                                </a>
                            @else
                                <a href="{{ route('client.dashboard') }}" 
                                   class="px-3.5 sm:px-4 py-2 rounded-full text-xs font-bold text-white bg-[#b4533c] hover:bg-[#923f2b] shadow-sm flex items-center gap-1.5 whitespace-nowrap transition">
                                    <span>📋</span> Adopter Dashboard
                                </a>
                            @endif

                            <span class="hidden md:inline text-xs font-bold text-zinc-900">{{ Auth::user()->name }}</span>
                            
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" 
                                        class="px-3.5 py-1.5 text-xs font-bold text-red-600 bg-red-50 hover:bg-red-100 border border-red-200 rounded-full whitespace-nowrap transition-all">
                                    Sign Out
                                </button>
                            </form>
                        </div>
                    @else
                        <!-- Log In (Tablet/Desktop) -->
                        <a href="{{ route('login') }}" 
                           class="hidden sm:inline-flex items-center px-4 sm:px-5 py-2 text-xs sm:text-sm font-bold text-zinc-900 hover:text-[#7c3322] hover:underline underline-offset-4 border border-stone-300 hover:border-[#b4533c] rounded-full whitespace-nowrap transition-all">
                            Log In
                        </a>

                        <!-- Create Account (Tablet/Desktop) -->
                        <a href="{{ route('register') }}" 
                           class="hidden sm:inline-flex items-center px-4 sm:px-5 py-2 text-xs sm:text-sm font-bold text-white bg-[#b4533c] hover:bg-[#923f2b] active:bg-[#b4533c] rounded-full shadow-xs whitespace-nowrap transition-all hover:-translate-y-0.5">
                            Create Account
                        </a>
                    @endauth

                    <!-- Mobile Slide Menu Hamburger -->
                    <button type="button" 
                            onclick="toggleMobileMenu()" 
                            class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-full border border-stone-300 bg-white text-zinc-900 hover:text-[#7c3322] shrink-0 shadow-xs"
                            aria-label="Toggle navigation">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/>
                        </svg>
                    </button>
                </div>

            </div>
        </header>

        <!-- MOBILE SLIDE-OVER NAVIGATION DRAWER (Full-height slide overlay) -->
        <div id="mobile-menu-backdrop"
             onclick="toggleMobileMenu(true)"
             class="hidden fixed inset-0 bg-black/45 backdrop-blur-xs z-50 lg:hidden transition-opacity"></div>

        <aside id="mobile-menu"
               aria-label="Mobile Navigation"
               class="fixed inset-y-0 right-0 w-72 max-w-[82vw] bg-[#fbf7f0] shadow-2xl z-50 lg:hidden transform translate-x-full transition-transform duration-300 ease-in-out flex flex-col">
            <div class="flex items-center justify-between px-5 py-4 border-b border-stone-200 bg-white">
                <a href="{{ url('/') }}" onclick="toggleMobileMenu(true)" class="flex items-center gap-2.5">
                    <div class="flex items-center justify-center w-8 h-8 rounded-full bg-gradient-to-tr from-[#b4533c] to-[#cf6f57] text-white shadow-xs">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                            <path d="M18 4a2 2 0 0 0-2 2v.56a5.98 5.98 0 0 0-8 0V6a2 2 0 1 0-4 0c0 4.14 2.5 7.6 6 8.65V18a3 3 0 0 0 3 3h2a3 3 0 0 0 3-3v-3.35c3.5-1.05 6-4.51 6-8.65a2 2 0 0 0-2-2zm-12 2a.5.5 0 0 1 1 0v1.64c-.37.4-.7.83-1 1.3V6zm14 0v2.94c-.3-.47-.63-.9-1-1.3V6a.5.5 0 0 1 1 0zM12 7a4 4 0 0 1 4 4c0 1.93-1.07 3.5-2.5 3.88V13.5a1.5 1.5 0 0 0-3 0v1.38C9.07 14.5 8 12.93 8 11a4 4 0 0 1 4-4zm1.5 9.5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5V15h3v1.5z"/>
                        </svg>
                    </div>
                    <span class="text-base font-black tracking-tight text-zinc-900">Goldendoodle</span>
                </a>
                <button type="button"
                        onclick="toggleMobileMenu(true)"
                        aria-label="Close menu"
                        class="inline-flex items-center justify-center w-8 h-8 rounded-full border border-stone-200 bg-stone-50 text-zinc-700 hover:text-[#b4533c]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <nav class="flex-1 overflow-y-auto px-4 py-5 flex flex-col gap-1.5">
                <a href="#home" onclick="toggleMobileMenu(true)" class="flex items-center justify-between px-4 py-3.5 rounded-2xl text-sm font-bold text-zinc-900 hover:bg-white hover:text-[#b4533c] transition-colors">
                    <span data-i18n="nav_home">Home</span>
                    <span class="text-zinc-400">›</span>
                </a>
                <a href="#about" onclick="toggleMobileMenu(true)" class="flex items-center justify-between px-4 py-3.5 rounded-2xl text-sm font-bold text-zinc-900 hover:bg-white hover:text-[#b4533c] transition-colors">
                    <span data-i18n="nav_about">About Us</span>
                    <span class="text-zinc-400">›</span>
                </a>
                <a href="#why-choose-us" onclick="toggleMobileMenu(true)" class="flex items-center justify-between px-4 py-3.5 rounded-2xl text-sm font-bold text-zinc-900 hover:bg-white hover:text-[#b4533c] transition-colors">
                    <span data-i18n="nav_why">Why Choose Us</span>
                    <span class="text-zinc-400">›</span>
                </a>
                <a href="#dogs" onclick="toggleMobileMenu(true)" class="flex items-center justify-between px-4 py-3.5 rounded-2xl text-sm font-bold text-zinc-900 hover:bg-white hover:text-[#b4533c] transition-colors">
                    <span data-i18n="nav_dogs">Dogs</span>
                    <span class="text-zinc-400">›</span>
                </a>
                <a href="#map-section" onclick="toggleMobileMenu(true)" class="flex items-center justify-between px-4 py-3.5 rounded-2xl text-sm font-bold text-zinc-900 hover:bg-white hover:text-[#b4533c] transition-colors">
                    <span class="flex items-center gap-2"><span>🗺️</span> <span data-i18n="nav_map">Map</span></span>
                    <span class="text-zinc-400">›</span>
                </a>
            </nav>
        </aside>

        <!-- 1. HERO SECTION (#home) -->
        <section id="home" class="relative pt-4 pb-16 lg:pt-8 lg:pb-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">

                    <!-- LEFT COLUMN: Headline, Subheading, CTAs ("About Us" and "Adopt Dog") -->
                    <div class="lg:col-span-6 z-10 text-left pt-2 lg:pt-4">
                        
                        <!-- Role Tag Badge -->
                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#f3ddd1]/55 text-zinc-900 text-xs font-bold mb-6">
                            <span>🐾</span>
                            <span data-i18n="hero_badge">Ethical Canine Rehoming Sanctuary</span>
                        </div>

                        <!-- MAIN HEADLINE -->
                        <h1 class="text-4xl sm:text-5xl lg:text-[56px] font-black tracking-tight leading-[1.12] mb-6">
                            <span class="block text-zinc-900" data-i18n="hero_title_line1">WE CARE OF YOUR</span>
                            <span class="block text-[#b4533c]" data-i18n="hero_title_line2">BELOVED PAWS</span>
                        </h1>

                        <!-- PARAGRAPH -->
                        <p class="text-zinc-600 text-base sm:text-lg leading-relaxed max-w-xl mb-8" data-i18n="hero_subtitle">
                            Compassionate, verified dog rehoming tailored to ensure furry companions receive the love, attention, and lifelong care they need to thrive.
                        </p>

                        <!-- CALL TO ACTION BUTTONS -->
                        <div class="flex flex-wrap items-center gap-4 mb-4">
                            <a href="#about" 
                               class="inline-flex items-center justify-center px-8 py-3.5 text-sm sm:text-base font-bold text-zinc-800 bg-white hover:bg-stone-100 border border-slate-300 rounded-full shadow-xs hover:-translate-y-0.5 transition-all duration-200">
                                <span data-i18n="btn_about_us">About Us</span>
                            </a>

                            @auth
                                <a href="{{ Auth::user()->isAdmin() ? route('admin.dashboard') : (Auth::user()->isProvider() ? route('provider.dashboard') : route('client.dogs')) }}" 
                                   class="inline-flex items-center justify-center px-8 py-3.5 text-sm sm:text-base font-bold text-white bg-[#b4533c] hover:bg-[#923f2b] rounded-full shadow-sm hover:-translate-y-0.5 transition-all duration-200">
                                    <span data-i18n="btn_adopt_dog">Adopt Dog</span>
                                </a>
                            @else
                                <a href="{{ route('login', ['intent' => 'adopt']) }}" 
                                   class="inline-flex items-center justify-center px-8 py-3.5 text-sm sm:text-base font-bold text-white bg-[#b4533c] hover:bg-[#923f2b] rounded-full shadow-sm hover:-translate-y-0.5 transition-all duration-200">
                                    <span data-i18n="btn_adopt_dog">Adopt Dog</span>
                                </a>
                            @endauth
                        </div>

                    </div>

                    <!-- RIGHT COLUMN: User's Uploaded Goldendoodle Puppy Image (Image 7) without 24H badge -->
                    <div class="lg:col-span-6 relative flex justify-center lg:justify-end mt-6 lg:mt-0">
                        <div class="relative w-full max-w-[460px]">
                            <!-- Cute real Goldendoodle puppy image (Clean cutout/portrait with soft border) -->
                            <div class="relative rounded-3xl overflow-hidden shadow-2xl shadow-stone-300/80 border-4 border-white bg-white group">
                                <img src="/images/goldendoodle-hero.jpg" 
                                     alt="Adorable Goldendoodle puppy ready for adoption" 
                                     class="w-full h-auto object-cover max-h-[500px] transform group-hover:scale-102 transition-transform duration-500">
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- 2. ABOUT US SECTION (#about - Chronologically 2nd) -->
        <section id="about" class="py-16 lg:py-24 bg-white border-y border-stone-200/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                    
                    <!-- Left: Real Numbers & Talks -->
                    <div class="lg:col-span-6">
                        <span class="text-xs uppercase font-extrabold tracking-wider text-zinc-900 bg-[#f3ddd1]/55 px-3 py-1 rounded-full">
                            About Goldendoodle Platform
                        </span>
                        
                        <h2 class="text-3xl sm:text-4xl font-black text-zinc-900 mt-4 leading-tight">
                            Built Solely For Dogs. Powered By Loving Families.
                        </h2>

                        <!-- Brief, impactful talks -->
                        <div class="space-y-4 text-zinc-700 text-sm sm:text-base leading-relaxed mt-5">
                            <p>
                                <strong class="text-zinc-900">Our Purpose:</strong> Traditional pet classifieds are full of scams and irresponsible breeders. Goldendoodle was founded as a safe, ethical rehoming sanctuary dedicated exclusively to canines.
                            </p>
                            <p>
                                <strong class="text-zinc-900">Direct Home Transition:</strong> Dogs remain comfortably in their existing homes or foster shelters while we thoroughly vet compassionate adopters. Zero shelter stress.
                            </p>
                            <p>
                                <strong class="text-zinc-900">Lifelong Commitment:</strong> Every placement includes identity checks, medical records, and continuous behavioral transition advice.
                            </p>
                        </div>

                        <!-- Real Database Numbers (Queried live from the database) -->
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-8 pt-6 border-t border-stone-200">
                            <div>
                                <div class="text-2xl sm:text-3xl font-black text-zinc-900">{{ number_format($rehomedCount) }}+</div>
                                <div class="text-xs font-bold text-zinc-500">Dogs Rehomed</div>
                            </div>
                            <div>
                                <div class="text-2xl sm:text-3xl font-black text-[#b4533c]">{{ $successRate }}%</div>
                                <div class="text-xs font-bold text-zinc-500">Forever Matches</div>
                            </div>
                            <div>
                                <div class="text-2xl sm:text-3xl font-black text-[#b4533c]">{{ $availableCount }}</div>
                                <div class="text-xs font-bold text-zinc-500">Dogs Waiting</div>
                            </div>
                            <div>
                                <div class="text-2xl sm:text-3xl font-black text-zinc-900">{{ $usersCount ?? 0 }}</div>
                                <div class="text-xs font-bold text-zinc-500">Registered Users</div>
                            </div>
                        </div>

                    </div>

                    <!-- Right: Real Dogs Gallery / Authentic Natural Photos -->
                    <div class="lg:col-span-6">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-4">
                                <div class="rounded-3xl overflow-hidden shadow-md border-4 border-white">
                                    <img src="/images/real-dog-about-1.jpg" alt="Healthy dog playing outdoors" class="w-full h-56 object-cover hover:scale-105 transition-transform duration-300">
                                </div>
                                <div class="p-4 rounded-3xl bg-[#fbf7f0] border border-stone-200">
                                    <div class="text-xs font-bold text-zinc-900">Safe Home Visits</div>
                                    <p class="text-[11px] text-zinc-600 mt-1">Pre-adoption questionnaires guarantee safe living environments.</p>
                                </div>
                            </div>

                            <div class="space-y-4 pt-6">
                                <div class="p-4 rounded-3xl bg-[#f3ddd1]/55 text-zinc-900 border border-[#b4533c]/20 shadow-xs">
                                    <div class="text-xs font-bold text-[#b4533c]">Veterinary Certified</div>
                                    <p class="text-[11px] text-zinc-600 mt-1">Microchipped, vaccinated, and health-screened canine profiles.</p>
                                </div>
                                <div class="rounded-3xl overflow-hidden shadow-md border-4 border-white">
                                    <img src="/images/real-dog-about-2.jpg" alt="Loving companion dog" class="w-full h-56 object-cover hover:scale-105 transition-transform duration-300">
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </section>

        <!-- 3. WHY CHOOSE US SECTION (#why-choose-us - Chronologically 3rd) -->
        <section id="why-choose-us" class="py-16 lg:py-24 bg-[#fbf7f0] relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                    
                    <!-- Left: Real Dog in Grass Image -->
                    <div class="lg:col-span-5 order-2 lg:order-1">
                        <div class="relative rounded-3xl overflow-hidden shadow-xl border-4 border-white bg-white">
                            <img src="/images/real-dog-why-1.jpg" alt="Happy dog in green park" class="w-full h-[480px] object-cover">
                            <div class="absolute bottom-4 left-4 right-4 bg-white/95 backdrop-blur-sm p-4 rounded-2xl shadow-lg border border-stone-200">
                                <div class="flex items-center gap-3">
                                    <span class="text-2xl">🐶</span>
                                    <div>
                                        <div class="text-xs font-bold text-zinc-900">Zero Puppy-Mill Guarantee</div>
                                        <div class="text-[11px] text-zinc-600">Every dog is verified through documented shelter or private owner cases.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: WHY CHOOSE US? structured list matching Image 7 -->
                    <div class="lg:col-span-7 order-1 lg:order-2">
                        
                        <!-- Header with Dark Green "WHY" and Bright Green "CHOOSE US?" -->
                        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight mb-8">
                            <span class="block text-zinc-900">WHY</span>
                            <span class="block text-[#b4533c]">CHOOSE US?</span>
                        </h2>

                        <!-- Feature List -->
                        <div class="space-y-6">
                            
                            <!-- Item 1: Health & Vaccinations -->
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-[#f3ddd1]/55 text-zinc-900 flex items-center justify-center shrink-0">
                                    <svg class="w-6 h-6 text-[#b4533c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-base font-bold text-zinc-900 mb-1">Complete Health & Vaccination Verifications</h3>
                                    <p class="text-xs sm:text-sm text-zinc-700 leading-relaxed">
                                        Each dog listing includes verified veterinary checks, rabies & core shots, microchipping records, and neuter/spay status.
                                    </p>
                                </div>
                            </div>

                            <!-- Item 2: Safe Screening -->
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-[#f3ddd1]/55 text-zinc-900 flex items-center justify-center shrink-0">
                                    <svg class="w-6 h-6 text-[#b4533c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-base font-bold text-zinc-900 mb-1">Strict Safe Screening for Adopters & Providers</h3>
                                    <p class="text-xs sm:text-sm text-zinc-700 leading-relaxed">
                                        Both dog providers and adopters pass identity verification. No anonymous buyers or commercial pet brokers.
                                    </p>
                                </div>
                            </div>

                            <!-- Item 3: Temperament Assessment -->
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-[#f3ddd1]/55 text-zinc-900 flex items-center justify-center shrink-0">
                                    <svg class="w-6 h-6 text-[#b4533c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-base font-bold text-zinc-900 mb-1">Transparent Temperament & Energy Profiling</h3>
                                    <p class="text-xs sm:text-sm text-zinc-700 leading-relaxed">
                                        Know in advance how each dog behaves with kids, cats, and other dogs, plus their energy level and training.
                                    </p>
                                </div>
                            </div>

                            <!-- Item 4: Interactive Location Map -->
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-[#f3ddd1]/55 text-zinc-900 flex items-center justify-center shrink-0">
                                    <svg class="w-6 h-6 text-[#b4533c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-base font-bold text-zinc-900 mb-1">Interactive Geographic Map for Easy Meet-ups</h3>
                                    <p class="text-xs sm:text-sm text-zinc-700 leading-relaxed">
                                        Find dogs nearby, view pins on our interactive map, and schedule convenient local meet-and-greets.
                                    </p>
                                </div>
                            </div>

                            <!-- Item 5: Continuous Guidance -->
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-[#f3ddd1]/55 text-zinc-900 flex items-center justify-center shrink-0">
                                    <svg class="w-6 h-6 text-[#b4533c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-base font-bold text-zinc-900 mb-1">Direct Rehoming Support Line</h3>
                                    <p class="text-xs sm:text-sm text-zinc-700 leading-relaxed">
                                        Our canine care specialists assist you with transition advice before, during, and after adoption.
                                    </p>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>
            </div>
        </section>

        <!-- 4. DOGS SECTION (#dogs - Chronologically 4th, before Map) -->
        <section id="dogs" class="py-16 lg:py-24 bg-white border-y border-stone-200/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <div class="flex flex-col xl:flex-row xl:items-end justify-between gap-6 mb-10">
                    <div class="min-w-0">
                        <span class="text-xs uppercase font-extrabold tracking-wider text-zinc-900 bg-[#f3ddd1]/55 px-3 py-1 rounded-full">
                            Available For Rehoming
                        </span>
                        <h2 class="text-2xl sm:text-3xl font-black text-zinc-900 mt-3">Dogs Seeking Loving Families</h2>
                    </div>

                    <form onsubmit="event.preventDefault(); applyDogFilters();" class="flex flex-col gap-3 w-full xl:max-w-xl">
                        <label for="dog-search-input" class="sr-only">Search dogs</label>
                        <div class="flex items-center gap-1.5 sm:gap-2 w-full">
                            <div class="relative flex-1 min-w-0">
                                <span class="hidden sm:flex absolute inset-y-0 left-0 items-center pl-3.5 pointer-events-none text-zinc-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </span>
                                <input type="search"
                                       id="dog-search-input"
                                       name="search"
                                       value="{{ $search }}"
                                       oninput="applyDogFilters()"
                                       placeholder="Search dogs by name, breed, or city..."
                                       class="w-full text-xs sm:text-sm pl-3.5 sm:pl-10 pr-3.5 sm:pr-4 py-2.5 rounded-full bg-[#fbf7f0] border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#b4533c] focus:bg-white text-zinc-800 placeholder-zinc-400 transition-all shadow-inner">
                            </div>
                            <button type="submit"
                                    aria-label="Search dogs"
                                    title="Search"
                                    class="inline-flex items-center justify-center w-10 h-10 sm:w-auto sm:h-auto sm:px-5 sm:py-2.5 rounded-full text-sm font-bold text-white bg-[#b4533c] hover:bg-[#923f2b] shadow-sm transition shrink-0">
                                <svg class="w-4 h-4 sm:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                <span class="hidden sm:inline">Search</span>
                            </button>
                        </div>

                        <div class="flex flex-wrap gap-2">
                            @foreach (['all' => 'All Dogs', 'puppy' => 'Puppies', 'young' => 'Young (1-3 yrs)', 'adult' => 'Adults (3+ yrs)'] as $value => $label)
                                <button type="button"
                                        onclick="filterDogs('{{ $value }}')"
                                        data-filter="{{ $value }}"
                                        class="dog-filter-btn px-4 py-1.5 rounded-full text-xs font-bold shadow-sm transition {{ $category === $value ? 'bg-[#b4533c] text-white' : 'bg-[#fbf7f0] text-zinc-700 hover:bg-[#f3ddd1]/55 hover:text-[#b4533c] border border-stone-300' }}">
                                    {{ $label }}
                                </button>
                            @endforeach
                        </div>
                    </form>
                </div>

                <!-- DOG CARDS GRID (Spacious cards with View More + Adopt Me) -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="dog-grid">
                    @forelse ($dogs as $dog)
                        <div class="dog-card group rounded-3xl overflow-hidden border border-stone-200 bg-white shadow-sm hover:shadow-xl hover:border-[#b4533c]/30 transition-all duration-300 flex flex-col justify-between"
                             data-category="{{ $dog->category }}"
                             data-search="{{ mb_strtolower($dog->name.' '.$dog->breed.' '.$dog->city.' '.($dog->provider_name ?? '').' '.($dog->color ?? '').' '.$dog->description) }}">
                            <div>
                                <div class="relative h-64 overflow-hidden bg-stone-100">
                                    <img src="{{ $dog->image ?? '/images/dog-1.jpg' }}"
                                         alt="{{ $dog->name }} - {{ $dog->breed }}"
                                         loading="lazy"
                                         decoding="async"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    @if ($dog->status === 'rehomed')
                                        <span class="absolute top-3 right-3 px-3 py-1 rounded-full text-xs font-extrabold bg-zinc-900/90 text-white shadow-sm">
                                            Rehomed
                                        </span>
                                    @elseif ($dog->status === 'pending')
                                        <span class="absolute top-3 right-3 px-3 py-1 rounded-full text-xs font-extrabold bg-amber-500/95 text-white shadow-sm">
                                            Pending
                                        </span>
                                    @endif
                                </div>

                                <div class="p-6 sm:p-7 space-y-2.5 text-sm">
                                    <h3 class="text-2xl font-black text-zinc-900 group-hover:text-[#b4533c] transition-colors mb-1 truncate">{{ $dog->name }}</h3>
                                    <div><span class="font-bold text-zinc-800">Breed:</span> <span class="text-zinc-600">{{ $dog->breed }}</span></div>
                                    <div><span class="font-bold text-zinc-800">Gender:</span> <span class="text-zinc-600">{{ $dog->gender ?? 'Male' }}</span></div>
                                    <div><span class="font-bold text-zinc-800">Age:</span> <span class="text-zinc-600">{{ $dog->age }}</span></div>
                                    <div><span class="font-bold text-zinc-800">Location:</span> <span class="text-zinc-600">{{ $dog->city }}</span></div>
                                </div>
                            </div>

                            <div class="px-6 sm:px-7 pb-6 pt-1 grid grid-cols-2 gap-3">
                                <button type="button"
                                        onclick="openLandingDogDetail({{ $dog->id }})"
                                        class="py-3 px-4 rounded-xl text-sm font-bold bg-stone-100 hover:bg-slate-200 text-zinc-800 border border-stone-200 transition text-center">
                                    View More
                                </button>
                                @if ($dog->status === 'rehomed')
                                    <span class="py-3 px-4 rounded-xl text-sm font-bold bg-stone-100 text-zinc-500 border border-stone-200 text-center cursor-not-allowed">
                                        Rehomed
                                    </span>
                                @else
                                    @guest
                                        <a href="{{ route('login', ['intent' => 'adopt', 'dog_id' => $dog->id, 'dog_name' => $dog->name]) }}"
                                           class="py-3 px-4 rounded-xl text-sm font-bold bg-[#b4533c] hover:bg-[#923f2b] text-white shadow-xs transition text-center">
                                            Adopt Me
                                        </a>
                                    @else
                                        <a href="{{ route('adoption.create', $dog) }}"
                                           class="py-3 px-4 rounded-xl text-sm font-bold bg-[#b4533c] hover:bg-[#923f2b] text-white shadow-xs transition text-center">
                                            Adopt Me
                                        </a>
                                    @endguest
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-12 px-4 rounded-3xl bg-[#fbf7f0] border border-stone-200">
                            <p class="text-sm font-bold text-zinc-900">No dogs currently available.</p>
                        </div>
                    @endforelse
                </div>

                <!-- Instant Empty Search State -->
                <div id="dog-empty-state" class="hidden mt-6 text-center py-10 px-4 rounded-3xl bg-[#fbf7f0] border border-stone-200">
                    <p class="text-sm font-bold text-zinc-900">No dogs match your current search or filter.</p>
                    <p class="text-xs text-zinc-500 mt-1">Try another name, breed, or city.</p>
                    <button type="button" onclick="resetDogFilters()" class="inline-block mt-4 px-5 py-2 rounded-full text-xs font-bold bg-[#b4533c] text-white hover:bg-[#923f2b] transition">
                        Show All Dogs
                    </button>
                </div>

            </div>
        </section>

        <!-- 5. MAP SECTION (#map-section - Chronologically 5th, after Dogs) -->
        <section id="map-section" class="py-16 lg:py-24 bg-[#fbf7f0] border-b border-stone-200/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8">
                    <div>
                        <div class="inline-flex items-center gap-2 text-xs uppercase font-extrabold tracking-wider text-zinc-900 bg-[#f3ddd1]/55 px-3 py-1 rounded-full">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span>Geographic Explorer · Live Sync</span>
                        </div>
                        <h2 class="text-3xl font-black text-zinc-900 mt-3">Live Interactive Dog Map</h2>
                        <p class="text-zinc-600 text-sm mt-1">Locate real rehoming dogs across cities. Pins sync live from our database—click any pin for details and directions.</p>
                    </div>

                    <div class="flex items-center gap-1.5 sm:gap-2 w-full md:w-auto">
                        <form onsubmit="event.preventDefault(); searchMapLocation();" class="flex items-center gap-1.5 sm:gap-2 flex-1 min-w-0 md:min-w-80">
                            <label for="map-search-input" class="sr-only">Search the map</label>
                            <input type="search"
                                   id="map-search-input"
                                   name="search"
                                   value="{{ $search }}"
                                   oninput="if (!this.value.trim()) { resetMapSearch(); }"
                                   placeholder="Search location, city, breed, or dog..."
                                   class="text-xs sm:text-sm px-3.5 sm:px-4 py-2.5 rounded-full border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#b4533c] flex-1 min-w-0 bg-white">
                            <button type="submit"
                                    aria-label="Search"
                                    title="Search"
                                    class="inline-flex items-center justify-center w-10 h-10 sm:w-auto sm:h-auto sm:px-5 sm:py-2.5 rounded-full text-xs font-bold text-white bg-[#b4533c] hover:bg-[#923f2b] shadow-sm transition shrink-0">
                                <svg class="w-4 h-4 sm:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                <span class="hidden sm:inline">Search</span>
                            </button>
                        </form>
                        <button type="button"
                                onclick="locateNearMeOnWelcomeMap()"
                                class="px-3 sm:px-4 py-2.5 rounded-full text-xs font-bold text-[#b4533c] bg-white hover:bg-[#f3ddd1]/50 border border-[#b4533c]/30 shadow-sm transition shrink-0 whitespace-nowrap">
                            📍 Near Me
                        </button>
                    </div>
                </div>

                <!-- Inline Map Search Message Banner -->
                <div id="map-search-feedback" class="hidden mb-4 px-4 py-3 rounded-2xl bg-white border border-stone-200 text-sm text-zinc-700 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-sm">
                    <span id="map-search-feedback-text"></span>
                    <button type="button" onclick="resetMapSearch()" class="font-bold text-zinc-900 hover:text-[#b4533c] underline underline-offset-4 text-left sm:text-right">
                        Reset Map View
                    </button>
                </div>

                <!-- MAP CANVAS -->
                <div class="relative rounded-3xl overflow-hidden shadow-xl border-4 border-white h-[340px] sm:h-[440px] lg:h-[500px] w-full" id="dog-live-map"></div>

                <!-- Map Legend -->
                <div class="mt-6 flex flex-wrap items-center justify-between gap-4 p-4 rounded-2xl bg-white border border-stone-200">
                    <div class="flex items-center gap-4 text-xs font-bold text-zinc-700">
                        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-[#b4533c]"></span> Available Dog Pin</span>
                        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-[#b4533c]"></span> Verified Rescue Location</span>
                    </div>

                    <div class="text-xs text-zinc-600">
                        Map data sourced directly from database dogs. Click any marker to view dog or open directions in Google Maps.
                    </div>
                </div>

            </div>
        </section>

        <!-- FOOTER (Warm Terracotta Theme) -->
        <footer class="mt-auto bg-[#b4533c] text-[#f3ddd1] py-12 border-t border-[#923f2b]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                    
                    <!-- Brand info -->
                    <div class="md:col-span-1">
                        <div class="flex items-center gap-2 text-white font-black text-xl mb-3">
                            <span>🐾</span> Goldendoodle
                        </div>
                        <p class="text-xs leading-relaxed text-[#f3ddd1]/90">
                            The safe, compassionate dog-only rehoming sanctuary connecting loving adopters with genuine dog providers.
                        </p>
                    </div>

                    <!-- Quick Links in Chronological Order -->
                    <div>
                        <h4 class="text-sm font-bold text-white mb-3">Navigation</h4>
                        <ul class="space-y-2 text-xs">
                            <li><a href="#home" class="text-[#f3ddd1] hover:text-white hover:underline underline-offset-4 transition">Home</a></li>
                            <li><a href="#about" class="text-[#f3ddd1] hover:text-white hover:underline underline-offset-4 transition">About Us</a></li>
                            <li><a href="#why-choose-us" class="text-[#f3ddd1] hover:text-white hover:underline underline-offset-4 transition">Why Choose Us</a></li>
                            <li><a href="#dogs" class="text-[#f3ddd1] hover:text-white hover:underline underline-offset-4 transition">Dogs</a></li>
                            <li><a href="#map-section" class="text-[#f3ddd1] hover:text-white hover:underline underline-offset-4 transition">Map</a></li>
                        </ul>
                    </div>

                    <!-- Accounts & Portals -->
                    <div>
                        <h4 class="text-sm font-bold text-white mb-3">Accounts</h4>
                        <ul class="space-y-2 text-xs">
                            @guest
                                <li><a href="{{ route('login') }}" class="text-[#f3ddd1] hover:text-white hover:underline underline-offset-4 transition">Log In / Sign In</a></li>
                                <li><a href="{{ route('register') }}" class="text-[#f3ddd1] hover:text-white hover:underline underline-offset-4 transition">Create Adopter Account</a></li>
                            @else
                                <li><span class="text-white font-bold">Logged in as {{ Auth::user()->name }}</span></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="mt-1 px-3 py-1 rounded-full bg-white/15 hover:bg-white/25 text-white text-xs font-bold transition">Sign Out</button>
                                    </form>
                                </li>
                            @endguest
                        </ul>
                    </div>

                </div>

                <div class="pt-8 border-t border-white/20 text-xs text-[#f3ddd1]/85 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div>
                        &copy; {{ date('Y') }} Goldendoodle Dog Rehoming Platform. All rights reserved.
                    </div>
                    <div class="flex items-center gap-4 text-[#f3ddd1]/85">
                        <span>Compassionate</span> • <span>Verified</span> • <span>Safe</span>
                    </div>
                </div>
            </div>
        </footer>

    </div>

    <!-- MODAL: ADOPTION APPLICATION (Directly Connected to Database) -->
    <div id="adopt-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
        <div class="bg-white rounded-3xl max-w-lg w-full p-7 shadow-2xl relative max-h-[90vh] overflow-y-auto">
            <button onclick="closeAdoptModal()" class="absolute top-5 right-5 text-zinc-400 hover:text-zinc-600 text-xl font-bold p-1">&times;</button>
            
            <div class="flex items-center gap-4 mb-6">
                <img id="modal-dog-img" src="" alt="Dog" class="w-16 h-16 rounded-2xl object-cover shadow-sm">
                <div>
                    <h3 class="text-2xl font-black text-zinc-900" id="modal-dog-name">Adopt Dog</h3>
                    <p class="text-xs text-zinc-500" id="modal-dog-details">Breed • Age • Ready for Adoption</p>
                </div>
            </div>

            <form method="POST" action="{{ route('adopt.submit') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="dog_id" id="modal-dog-id" value="">

                <div>
                    <label class="block text-xs font-bold text-zinc-900 mb-1">Your Full Name</label>
                    <input type="text" name="applicant_name" required value="{{ Auth::check() ? Auth::user()->name : '' }}" placeholder="Jane Doe" 
                           class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-zinc-300 focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-zinc-900 mb-1">Email</label>
                        <input type="email" name="applicant_email" required value="{{ Auth::check() ? Auth::user()->email : '' }}" placeholder="jane@example.com" 
                               class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-zinc-300 focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-zinc-900 mb-1">Phone Number</label>
                        <input type="tel" name="applicant_phone" required value="{{ Auth::check() ? Auth::user()->phone : '' }}" placeholder="+1 (555) 000-0000" 
                               class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-zinc-300 focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-zinc-900 mb-1">Your Home Environment</label>
                    <select name="home_environment" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-zinc-300 focus:outline-none focus:ring-2 focus:ring-[#b4533c] bg-white">
                        <option value="House with Secure Fenced Yard">House with Secure Fenced Yard</option>
                        <option value="Apartment (Close to Parks / Walking trails)">Apartment (Close to Parks / Walking trails)</option>
                        <option value="Farm / Acreage Property">Farm / Acreage Property</option>
                        <option value="Townhouse with Patio">Townhouse with Patio</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-zinc-900 mb-1">Tell the dog provider about your daily routine and dog care plan:</label>
                    <textarea name="care_plan" rows="3" required placeholder="Describe your experience with dogs, who lives in your home, and work schedule..." 
                              class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-zinc-300 focus:outline-none focus:ring-2 focus:ring-[#b4533c]"></textarea>
                </div>
                <button type="submit" class="w-full py-3.5 rounded-full text-sm font-bold text-white bg-[#b4533c] hover:bg-[#923f2b] shadow-md transition-all">
                    Submit Adoption Application
                </button>
            </form>
        </div>
    </div>

    @include('partials.dog-detail-modal', ['modalMode' => 'landing'])

    <!-- LEAFLET JS FOR MAP -->
    <script src="{{ asset('vendor/leaflet/leaflet.js') }}"></script>

    <!-- SCRIPTS: Real Database Map Data, Filtering, and Language Switcher -->
    <script>
        let dbDogs = @json($mapDogs ?? $dogs);

        let map;
        let markers = [];
        let welcomeMarkersLayer = null;
        let welcomeMapBounds = null;

        function escapeWelcomeMapText(value) {
            return String(value ?? '').replace(/[&<>"']/g, function(ch) {
                return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[ch];
            });
        }

        function formatWelcomeDogPlace(dog) {
            return [dog.address, dog.city, dog.country]
                .map(v => String(v || '').trim())
                .filter(Boolean)
                .join(', ') || 'Sanctuary Location';
        }

        function buildWelcomePopup(dog) {
            const placeText = formatWelcomeDogPlace(dog);
            const safePlace = encodeURIComponent(placeText);
            const statusLabel = dog.status === 'pending' ? 'Pending Adoption' : 'Available Now';
            return `
                <div style="width: 225px; font-family: sans-serif;">
                    <img src="${dog.image || '/images/dog-1.jpg'}" style="width: 100%; height: 120px; object-fit: cover; border-top-left-radius: 12px; border-top-right-radius: 12px;" />
                    <div style="padding: 10px;">
                        <div style="font-weight: 800; font-size: 15px; color: #b4533c;">${escapeWelcomeMapText(dog.name)}</div>
                        <div style="font-size: 11px; color: #b4533c; font-weight: 700;">${escapeWelcomeMapText(dog.breed)} • ${escapeWelcomeMapText(dog.age)} (${statusLabel})</div>
                        <div style="font-size: 11px; color: #444; margin-top: 4px;">📍 ${escapeWelcomeMapText(placeText)}</div>
                        <div style="margin-top: 8px; display: flex; gap: 4px;">
                            <a href="https://www.google.com/maps/search/?api=1&query=${safePlace}" target="_blank" style="flex: 1; text-align: center; font-size: 10px; font-weight: 600; padding: 5px; background: #fbf7f0; border: 1px solid #ddd; border-radius: 6px; text-decoration: none; color: #b4533c;">Open Google Map</a>
                            <button type="button" onclick="adoptDog(${dog.id}, ${JSON.stringify(dog.name)}, ${JSON.stringify(dog.breed)}, ${JSON.stringify(dog.age)}, ${JSON.stringify(dog.image)})" style="flex: 1; font-size: 10px; font-weight: 700; padding: 5px; background: #b4533c; color: #fff; border: none; border-radius: 6px; cursor: pointer;">Adopt</button>
                        </div>
                    </div>
                </div>
            `;
        }

        function renderWelcomeMarkers(dogsList, fitView = false) {
            if (!map || !welcomeMarkersLayer) return;
            welcomeMarkersLayer.clearLayers();
            markers = [];

            const seenCoords = {};
            const points = [];

            dogsList.forEach(dog => {
                if (dog.latitude && dog.longitude) {
                    const baseLat = Number(dog.latitude);
                    const baseLng = Number(dog.longitude);
                    const key = `${baseLat.toFixed(4)}:${baseLng.toFixed(4)}`;
                    const idx = seenCoords[key] || 0;
                    seenCoords[key] = idx + 1;

                    const angle = idx * 0.9;
                    const offset = idx === 0 ? 0 : 0.0045 * Math.ceil(idx / 6);
                    const lat = baseLat + Math.cos(angle) * offset;
                    const lng = baseLng + Math.sin(angle) * offset;

                    const dogIcon = L.divIcon({
                        className: 'custom-dog-pin',
                        html: `<div style="background-color: #b4533c; border: 3px solid #f3ddd1; border-radius: 9999px; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; font-size: 18px; box-shadow: 0 4px 10px rgba(0,0,0,0.3); color: white;">🐶</div>`,
                        iconSize: [36, 36],
                        iconAnchor: [18, 18]
                    });

                    const marker = L.marker([lat, lng], { icon: dogIcon }).addTo(welcomeMarkersLayer);
                    marker.bindPopup(buildWelcomePopup(dog));
                    markers.push({ marker, dog: { ...dog, latitude: lat, longitude: lng } });
                    points.push([lat, lng]);
                }
            });

            welcomeMapBounds = points.length ? L.latLngBounds(points) : null;
            if (fitView && welcomeMapBounds) {
                map.fitBounds(welcomeMapBounds, { padding: [45, 45], maxZoom: 12 });
            }
        }

        async function syncWelcomeMapDogs() {
            try {
                const res = await fetch(@json(route('dogs.map-feed')), { headers: { 'Accept': 'application/json' } });
                if (!res.ok) return;
                const payload = await res.json();
                if (Array.isArray(payload.dogs)) {
                    dbDogs = payload.dogs;
                    dbDogs.forEach(d => { dbDogsById[d.id] = d; });
                    renderWelcomeMarkers(dbDogs, false);
                }
            } catch (e) {}
        }

        function locateNearMeOnWelcomeMap() {
            if (!navigator.geolocation || !map) return;
            navigator.geolocation.getCurrentPosition(function(pos) {
                const { latitude, longitude } = pos.coords;
                map.flyTo([latitude, longitude], 10, { duration: 1.2 });
                L.circleMarker([latitude, longitude], {
                    radius: 8,
                    color: '#b4533c',
                    fillColor: '#f3ddd1',
                    fillOpacity: 0.9,
                    weight: 3
                }).addTo(map).bindPopup('<strong>Your Current Location</strong>').openPopup();
            });
        }

        function initMap() {
            map = L.map('dog-live-map').setView([4.0511, 9.7679], 5);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            welcomeMarkersLayer = L.layerGroup().addTo(map);
            renderWelcomeMarkers(dbDogs, true);
        }

        function zoomDogOnMap(lat, lng, dogName) {
            const mapSection = document.getElementById('map-section');
            if (mapSection) {
                mapSection.scrollIntoView({ behavior: 'smooth' });
            }
            if (map) {
                map.flyTo([lat, lng], 11, { duration: 1.5 });
                const found = markers.find(m => m.dog.name === dogName);
                if (found) {
                    setTimeout(() => found.marker.openPopup(), 1600);
                }
            }
        }

        const dbDogsById = {};
        dbDogs.forEach(d => { dbDogsById[d.id] = d; });

        function openLandingDogDetail(dogId) {
            const dog = dbDogsById[dogId];
            if (!dog) return;
            populateDogDetailModal(dog);
            const adoptBtn = document.getElementById('detail-adopt-btn');
            if (adoptBtn) {
                adoptBtn.onclick = function() {
                    closeDogDetailModal();
                    adoptDog(dog.id, dog.name, dog.breed, dog.age, dog.image);
                };
            }
            document.getElementById('dog-detail-modal').classList.remove('hidden');
        }

        let activeDogCategory = @json($category ?? 'all');

        function filterDogs(category) {
            activeDogCategory = category;
            document.querySelectorAll('.dog-filter-btn').forEach(btn => {
                if (btn.getAttribute('data-filter') === category) {
                    btn.classList.remove('bg-[#fbf7f0]', 'text-zinc-700', 'border', 'border-stone-300');
                    btn.classList.add('bg-[#b4533c]', 'text-white');
                } else {
                    btn.classList.remove('bg-[#b4533c]', 'text-white');
                    btn.classList.add('bg-[#fbf7f0]', 'text-zinc-700', 'border', 'border-stone-300');
                }
            });
            applyDogFilters();
        }

        function applyDogFilters() {
            const query = (document.getElementById('dog-search-input')?.value || '').toLowerCase().trim();
            const cards = document.querySelectorAll('.dog-card');
            const emptyState = document.getElementById('dog-empty-state');
            let visible = 0;

            cards.forEach(card => {
                const cat = card.getAttribute('data-category');
                const search = card.getAttribute('data-search') || '';
                const ok = (activeDogCategory === 'all' || cat === activeDogCategory) && (!query || search.includes(query));
                card.style.display = ok ? 'flex' : 'none';
                if (ok) visible++;
            });

            if (emptyState) {
                emptyState.classList.toggle('hidden', visible > 0 || cards.length === 0);
            }
        }

        function resetDogFilters() {
            const input = document.getElementById('dog-search-input');
            if (input) input.value = '';
            filterDogs('all');
        }

        function resetMapSearch() {
            const inputEl = document.getElementById('map-search-input');
            const feedbackEl = document.getElementById('map-search-feedback');
            if (inputEl) inputEl.value = '';
            if (feedbackEl) feedbackEl.classList.add('hidden');
            if (map) {
                if (welcomeMapBounds) {
                    map.fitBounds(welcomeMapBounds, { padding: [45, 45], maxZoom: 12 });
                } else {
                    map.setView([4.0511, 9.7679], 5);
                }
                map.closePopup();
            }
        }

        function searchMapLocation() {
            const inputEl = document.getElementById('map-search-input');
            const feedbackEl = document.getElementById('map-search-feedback');
            const feedbackText = document.getElementById('map-search-feedback-text');
            const q = (inputEl ? inputEl.value : '').toLowerCase().trim();
            if (!q) {
                resetMapSearch();
                return;
            }
            const match = markers.find(m =>
                formatWelcomeDogPlace(m.dog).toLowerCase().includes(q) ||
                (m.dog.name && m.dog.name.toLowerCase().includes(q)) ||
                (m.dog.breed && m.dog.breed.toLowerCase().includes(q))
            );
            if (match && map) {
                if (feedbackEl) feedbackEl.classList.add('hidden');
                map.flyTo([match.dog.latitude, match.dog.longitude], 10, { duration: 1.2 });
                setTimeout(() => match.marker.openPopup(), 1300);
            } else if (feedbackEl && feedbackText) {
                feedbackText.textContent = `No sanctuary dogs found matching "${inputEl.value.trim()}".`;
                feedbackEl.classList.remove('hidden');
            }
        }

        window.addEventListener('DOMContentLoaded', () => {
            initMap();
            applyDogFilters();
            if (!window.location.hash) {
                window.scrollTo({ top: 0, behavior: 'instant' });
            }
        });

        window.addEventListener('pageshow', () => {
            if (!window.location.hash) {
                window.scrollTo({ top: 0, behavior: 'instant' });
            }
        });

        // LANGUAGE TOGGLE & MOBILE ACCOUNT DROPDOWN
        function toggleLanguageMenu() {
            const menu = document.getElementById('language-menu');
            const accountMenu = document.getElementById('mobile-account-menu');
            if (accountMenu) accountMenu.classList.add('hidden');
            if (menu) menu.classList.toggle('hidden');
        }

        function toggleMobileAccountMenu() {
            const accountMenu = document.getElementById('mobile-account-menu');
            const langMenu = document.getElementById('language-menu');
            if (langMenu) langMenu.classList.add('hidden');
            if (accountMenu) accountMenu.classList.toggle('hidden');
        }

        document.addEventListener('click', function(event) {
            const langContainer = document.getElementById('language-dropdown-container');
            const langMenu = document.getElementById('language-menu');
            if (langContainer && !langContainer.contains(event.target)) {
                if (langMenu) langMenu.classList.add('hidden');
            }

            const accountContainer = document.getElementById('mobile-account-dropdown-container');
            const accountMenu = document.getElementById('mobile-account-menu');
            if (accountContainer && !accountContainer.contains(event.target)) {
                if (accountMenu) accountMenu.classList.add('hidden');
            }
        });

        function toggleMobileMenu(forceClose = false) {
            const drawer = document.getElementById('mobile-menu');
            const backdrop = document.getElementById('mobile-menu-backdrop');
            if (!drawer || !backdrop) return;
            const isOpen = !drawer.classList.contains('translate-x-full');
            const shouldClose = forceClose === true || isOpen;

            if (shouldClose) {
                drawer.classList.add('translate-x-full');
                backdrop.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            } else {
                document.getElementById('language-menu')?.classList.add('hidden');
                document.getElementById('mobile-account-menu')?.classList.add('hidden');
                drawer.classList.remove('translate-x-full');
                backdrop.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }
        }

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                toggleMobileMenu(true);
                document.getElementById('language-menu')?.classList.add('hidden');
                document.getElementById('mobile-account-menu')?.classList.add('hidden');
            }
        });

        const isUserAuth = @json(Auth::check());
        const loginUrl = @json(route('login'));

        function adoptDog(dogId, name, breed, age, imgUrl) {
            if (!isUserAuth) {
                const url = new URL(loginUrl, window.location.origin);
                url.searchParams.set('intent', 'adopt');
                url.searchParams.set('dog_id', String(dogId || ''));
                url.searchParams.set('dog_name', name || '');
                window.location.href = url.toString();
                return;
            }

            window.location.href = `/adopt/${dogId}`;
        }

        function openAdoptModal(dogId, name, breed, age, imgUrl) {
            document.getElementById('modal-dog-id').value = dogId || '';
            document.getElementById('modal-dog-name').textContent = `Adopt ${name}`;
            document.getElementById('modal-dog-details').textContent = `${breed} • ${age} • Ready for Adoption`;
            document.getElementById('modal-dog-img').src = imgUrl || '/images/dog-1.jpg';
            document.getElementById('adopt-modal').classList.remove('hidden');
        }

        function closeAdoptModal() {
            document.getElementById('adopt-modal').classList.add('hidden');
        }
    </script>
    @include('partials.client-chat-widget')
    @include('partials.site-translator')
</body>
</html>
