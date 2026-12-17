<!DOCTYPE html>
<html lang="en" class="h-full bg-[#fbf7f0]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Adopter Dashboard - Goldendoodle Rehoming</title>
    <script>
        if ('scrollRestoration' in history) {
            history.scrollRestoration = 'manual';
        }
        window.scrollTo(0, 0);
    </script>
    @if (($activeTab ?? '') === 'map')
        <!-- Local Leaflet CSS for Map -->
        <link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}" />
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-[#fbf7f0] text-zinc-900 font-sans antialiased flex flex-col md:flex-row overflow-x-hidden">

    <!-- Mobile Sidebar Backdrop -->
    <div id="sidebar-backdrop" onclick="toggleDashboardSidebar()" class="hidden fixed inset-0 bg-black/40 backdrop-blur-xs z-30 md:hidden"></div>

    <!-- LEFT SIDEBAR / SLIDE BAR (Clean Light Theme) -->
    <aside id="dashboard-sidebar" class="fixed inset-y-0 left-0 w-72 md:w-64 lg:w-72 bg-white text-zinc-800 h-screen overflow-y-auto flex flex-col justify-between p-6 shrink-0 shadow-sm z-40 border-r border-stone-200 transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out">
        
        <div>
            <!-- Top Branding: Official App Logo -->
            <div class="mb-8 pt-2">
                <a href="{{ route('client.dashboard') }}" class="flex items-center gap-3 group focus:outline-none">
                    <div class="relative flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-tr from-[#b4533c] to-[#cf6f57] text-white shadow-xs shrink-0 group-hover:scale-105 transition-transform">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                            <path d="M18 4a2 2 0 0 0-2 2v.56a5.98 5.98 0 0 0-8 0V6a2 2 0 1 0-4 0c0 4.14 2.5 7.6 6 8.65V18a3 3 0 0 0 3 3h2a3 3 0 0 0 3-3v-3.35c3.5-1.05 6-4.51 6-8.65a2 2 0 0 0-2-2zm-12 2a.5.5 0 0 1 1 0v1.64c-.37.4-.7.83-1 1.3V6zm14 0v2.94c-.3-.47-.63-.9-1-1.3V6a.5.5 0 0 1 1 0zM12 7a4 4 0 0 1 4 4c0 1.93-1.07 3.5-2.5 3.88V13.5a1.5 1.5 0 0 0-3 0v1.38C9.07 14.5 8 12.93 8 11a4 4 0 0 1 4-4zm1.5 9.5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5V15h3v1.5z"/>
                        </svg>
                    </div>
                    <span class="text-lg font-black tracking-tight text-zinc-900">
                        Goldendoodle
                    </span>
                </a>
            </div>

            <!-- Navigation Links -->
            <nav class="space-y-1.5 text-sm font-semibold">
                <a href="{{ route('client.dashboard') }}" 
                   class="block px-4 py-2.5 rounded-xl transition-all {{ ($activeTab ?? '') === 'home' ? 'bg-[#f3ddd1]/55 text-[#b4533c] font-bold border border-[#b4533c]/20' : 'text-zinc-600 hover:text-zinc-900 hover:bg-stone-100' }}">
                    Home
                </a>

                <a href="{{ route('client.dogs') }}" 
                   class="block px-4 py-2.5 rounded-xl transition-all {{ ($activeTab ?? '') === 'dogs' ? 'bg-[#f3ddd1]/55 text-[#b4533c] font-bold border border-[#b4533c]/20' : 'text-zinc-600 hover:text-zinc-900 hover:bg-stone-100' }}">
                    Dogs
                </a>

                <a href="{{ route('client.map') }}" 
                   class="block px-4 py-2.5 rounded-xl transition-all {{ ($activeTab ?? '') === 'map' ? 'bg-[#f3ddd1]/55 text-[#b4533c] font-bold border border-[#b4533c]/20' : 'text-zinc-600 hover:text-zinc-900 hover:bg-stone-100' }}">
                    Map
                </a>

                <a href="{{ route('client.adoption') }}" 
                   class="block px-4 py-2.5 rounded-xl transition-all {{ ($activeTab ?? '') === 'adoption' ? 'bg-[#f3ddd1]/55 text-[#b4533c] font-bold border border-[#b4533c]/20' : 'text-zinc-600 hover:text-zinc-900 hover:bg-stone-100' }}">
                    My Applications
                </a>

                <a href="{{ route('client.profile') }}" 
                   class="block px-4 py-2.5 rounded-xl transition-all {{ ($activeTab ?? '') === 'profile' ? 'bg-[#f3ddd1]/55 text-[#b4533c] font-bold border border-[#b4533c]/20' : 'text-zinc-600 hover:text-zinc-900 hover:bg-stone-100' }}">
                    Profile Settings
                </a>
            </nav>
        </div>

        <!-- Bottom of Sidebar: Logout & User Profile Card -->
        <div class="pt-6 border-t border-stone-200 mt-8 space-y-3">
            
            <!-- Logout Button -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" 
                        class="w-full text-left px-4 py-2 rounded-xl text-xs font-bold text-zinc-500 hover:text-red-600 hover:bg-red-50 transition-all flex items-center justify-between">
                    <span>Logout</span>
                    <span>&rarr;</span>
                </button>
            </form>

            <!-- User Profile Card -->
            <div class="flex items-center gap-3 p-3 rounded-2xl bg-[#fbf7f0] border border-stone-200">
                <div class="w-9 h-9 rounded-full bg-[#b4533c] text-white font-black text-xs flex items-center justify-center shrink-0">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <div class="min-w-0 flex-1">
                    <div class="text-xs font-bold text-zinc-900 truncate">{{ $user->name }}</div>
                    <div class="text-[10px] text-zinc-500 truncate">{{ $user->email }}</div>
                </div>
            </div>

        </div>

    </aside>

    <!-- RIGHT MAIN CONTENT AREA (Offset by md:ml-64 lg:ml-72 to account for fixed sidebar) -->
    <div class="flex-1 min-w-0 flex flex-col min-h-screen md:ml-64 lg:ml-72">

        <!-- TOP BAR: Greeting, Mobile Menu Trigger, Multi-Language Toggle & Notification Bell -->
        <header class="bg-white/90 backdrop-blur-md border-b border-stone-200/80 px-4 sm:px-10 py-3.5 flex items-center justify-between gap-4 sticky top-0 z-20">
            <div class="flex items-center gap-3 min-w-0">
                <!-- Mobile Hamburger Button -->
                <button type="button" 
                        onclick="toggleDashboardSidebar()" 
                        class="md:hidden p-2 rounded-xl text-zinc-900 hover:bg-stone-100 focus:outline-none shrink-0"
                        aria-label="Toggle navigation menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <div class="min-w-0">
                    <div data-greeting-name="{{ strtoupper(explode(' ', $user->name)[0]) }}" class="text-sm sm:text-base font-black text-zinc-900 tracking-tight uppercase truncate">
                        GOOD MORNING {{ strtoupper(explode(' ', $user->name)[0]) }}
                    </div>
                </div>
            </div>

            <!-- Top Right: Multi-Language Switcher & Notification Bell -->
            <div class="flex items-center gap-3">
                
                <!-- MULTI-LANGUAGE TOGGLE -->
                <div class="relative">
                    <button type="button" 
                            onclick="document.getElementById('lang-dropdown').classList.toggle('hidden')" 
                            class="px-2.5 sm:px-3 py-1.5 rounded-full bg-stone-100 hover:bg-stone-200/80 border border-stone-200 text-xs font-bold text-zinc-800 flex items-center gap-1.5 whitespace-nowrap transition shadow-sm focus:outline-none"
                            aria-label="Select language">
                        <span id="current-lang-flag">🌐</span>
                        <span id="current-lang-short" class="sm:hidden text-[11px] font-black uppercase">EN</span>
                        <span id="current-lang-code" class="hidden sm:inline text-[11px] font-black uppercase">EN</span>
                        <svg class="w-3.5 h-3.5 text-zinc-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    
                    <!-- Language Selection Dropdown -->
                    <div id="lang-dropdown" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-stone-200 p-2 z-50 text-xs max-h-72 overflow-y-auto space-y-1">
                        <div class="px-2 py-1 text-[10px] font-black uppercase text-zinc-400">Languages</div>
                        <button type="button" onclick="setDashboardLanguage('en', '🇬🇧', 'EN')" class="w-full flex items-center justify-between px-3 py-2 text-zinc-700 hover:bg-[#f3ddd1]/55 rounded-xl font-bold transition">
                            <span class="flex items-center gap-2"><span>🇬🇧</span> English</span>
                            <span class="text-[10px] text-zinc-400">EN</span>
                        </button>
                        <button type="button" onclick="setDashboardLanguage('fr', '🇫🇷', 'FR')" class="w-full flex items-center justify-between px-3 py-2 text-zinc-700 hover:bg-[#f3ddd1]/55 rounded-xl font-bold transition">
                            <span class="flex items-center gap-2"><span>🇫🇷</span> Français</span>
                            <span class="text-[10px] text-zinc-400">FR</span>
                        </button>
                        <button type="button" onclick="setDashboardLanguage('es', '🇪🇸', 'ES')" class="w-full flex items-center justify-between px-3 py-2 text-zinc-700 hover:bg-[#f3ddd1]/55 rounded-xl font-bold transition">
                            <span class="flex items-center gap-2"><span>🇪🇸</span> Español</span>
                            <span class="text-[10px] text-zinc-400">ES</span>
                        </button>
                        <button type="button" onclick="setDashboardLanguage('sw', '🇰🇪', 'SW')" class="w-full flex items-center justify-between px-3 py-2 text-zinc-700 hover:bg-[#f3ddd1]/55 rounded-xl font-bold transition">
                            <span class="flex items-center gap-2"><span>🇰🇪</span> Kiswahili</span>
                            <span class="text-[10px] text-zinc-400">SW</span>
                        </button>
                        <button type="button" onclick="setDashboardLanguage('ha', '🇳🇬', 'HA')" class="w-full flex items-center justify-between px-3 py-2 text-zinc-700 hover:bg-[#f3ddd1]/55 rounded-xl font-bold transition">
                            <span class="flex items-center gap-2"><span>🇳🇬</span> Hausa</span>
                            <span class="text-[10px] text-zinc-400">HA</span>
                        </button>
                        <button type="button" onclick="setDashboardLanguage('yo', '🇳🇬', 'YO')" class="w-full flex items-center justify-between px-3 py-2 text-zinc-700 hover:bg-[#f3ddd1]/55 rounded-xl font-bold transition">
                            <span class="flex items-center gap-2"><span>🇳🇬</span> Yorùbá</span>
                            <span class="text-[10px] text-zinc-400">YO</span>
                        </button>
                        <button type="button" onclick="setDashboardLanguage('zu', '🇿🇦', 'ZU')" class="w-full flex items-center justify-between px-3 py-2 text-zinc-700 hover:bg-[#f3ddd1]/55 rounded-xl font-bold transition">
                            <span class="flex items-center gap-2"><span>🇿🇦</span> isiZulu</span>
                            <span class="text-[10px] text-zinc-400">ZU</span>
                        </button>
                        <button type="button" onclick="setDashboardLanguage('am', '🇪🇹', 'AM')" class="w-full flex items-center justify-between px-3 py-2 text-zinc-700 hover:bg-[#f3ddd1]/55 rounded-xl font-bold transition">
                            <span class="flex items-center gap-2"><span>🇪🇹</span> አማርኛ</span>
                            <span class="text-[10px] text-zinc-400">AM</span>
                        </button>
                        <button type="button" onclick="setDashboardLanguage('de', '🇩🇪', 'DE')" class="w-full flex items-center justify-between px-3 py-2 text-zinc-700 hover:bg-[#f3ddd1]/55 rounded-xl font-bold transition">
                            <span class="flex items-center gap-2"><span>🇩🇪</span> Deutsch</span>
                            <span class="text-[10px] text-zinc-400">DE</span>
                        </button>
                        <button type="button" onclick="setDashboardLanguage('ar', '🇸🇦', 'AR')" class="w-full flex items-center justify-between px-3 py-2 text-zinc-700 hover:bg-[#f3ddd1]/55 rounded-xl font-bold transition">
                            <span class="flex items-center gap-2"><span>🇸🇦</span> العربية</span>
                            <span class="text-[10px] text-zinc-400">AR</span>
                        </button>
                    </div>
                </div>

                <!-- NOTIFICATION BELL LINK (Opens dedicated Notifications view) -->
                <a href="{{ route('client.notifications') }}"
                   class="relative w-10 h-10 rounded-full border flex items-center justify-center shadow-xs transition-all focus:outline-none {{ ($activeTab ?? '') === 'notifications' ? 'bg-[#b4533c] border-[#b4533c] text-white' : 'bg-stone-100 hover:bg-stone-200 border-stone-200 text-zinc-700' }}"
                   aria-label="View notifications">
                    <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                        <path d="M12 22c1.1 0 2-.9 2-2h-4c0 1.1.89 2 2 2zm6-6v-5c0-3.07-1.64-5.64-4.5-6.32V4c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5v.68C7.63 5.36 6 7.92 6 11v5l-2 2v1h16v-1l-2-2z"/>
                    </svg>

                    <!-- Notification Badge (Live DB unread count) -->
                    <span id="notif-badge" class="{{ ($unreadNotificationsCount ?? 0) > 0 ? '' : 'hidden' }} absolute -top-1 -right-1 w-4 h-4 bg-[#b4533c] text-white text-[9px] font-black rounded-full flex items-center justify-center border-2 border-white">
                        {{ $unreadNotificationsCount ?? 0 }}
                    </span>
                </a>

            </div>

        </header>

        <!-- DYNAMIC CONTENT (EVERYTHING UNDER ITS OWN LINK) -->
        <main class="flex-1 p-6 sm:p-10 space-y-8">

            @if (session('error'))
                <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-xs font-bold flex items-center gap-2 shadow-sm">
                    <span>⚠️</span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- ======================================================== -->
            <!-- TAB 1: DASHBOARD HOME (Greeting + Stat Cards + Pie Chart)-->
            <!-- ======================================================== -->
            @if (($activeTab ?? 'home') === 'home')

                @php
                    $totalApps = (int) ($totalApplicationsCount ?? ($applications?->count() ?? 0));
                    $pCount = (int) ($pendingCount ?? 0);
                    $urCount = (int) ($underReviewCount ?? 0);
                    $aCount = (int) ($approvedCount ?? 0);
                    $rCount = (int) ($rejectedCount ?? 0);
                    $adCount = (int) ($adoptedCount ?? 0);

                    $pieSlices = [
                        ['key' => 'pending', 'label' => 'Pending', 'subtitle' => 'Awaiting review', 'count' => $pCount, 'color' => '#f3ddd1'],
                        ['key' => 'under_review', 'label' => 'Under Review', 'subtitle' => 'Being evaluated', 'count' => $urCount, 'color' => '#d6ccc2'],
                        ['key' => 'approved', 'label' => 'Approved', 'subtitle' => 'Accepted applications', 'count' => $aCount, 'color' => '#b4533c'],
                        ['key' => 'rejected', 'label' => 'Rejected', 'subtitle' => 'Unsuccessful requests', 'count' => $rCount, 'color' => '#c97a63'],
                        ['key' => 'adopted', 'label' => 'Adopted', 'subtitle' => 'Forever companions', 'count' => $adCount, 'color' => '#7c3322'],
                    ];

                    // Compute exact SVG pie paths on a 220x220 viewBox centered at (110, 110) radius 92
                    $cx = 110;
                    $cy = 110;
                    $radius = 92;
                    $startAngle = -M_PI / 2;
                    $renderedSlices = [];
                    $activeSegments = array_values(array_filter($pieSlices, fn (array $s): bool => $s['count'] > 0));
                    $activeSegmentCount = count($activeSegments);

                    foreach ($pieSlices as $slice) {
                        $pct = $totalApps > 0 ? round(($slice['count'] / $totalApps) * 100, 1) : 0;
                        $pathData = null;
                        $isFullCircle = false;

                        if ($totalApps > 0 && $slice['count'] > 0) {
                            if ($activeSegmentCount === 1) {
                                $isFullCircle = true;
                            } else {
                                $angle = ($slice['count'] / $totalApps) * 2 * M_PI;
                                $endAngle = $startAngle + $angle;
                                $x1 = round($cx + $radius * cos($startAngle), 3);
                                $y1 = round($cy + $radius * sin($startAngle), 3);
                                $x2 = round($cx + $radius * cos($endAngle), 3);
                                $y2 = round($cy + $radius * sin($endAngle), 3);
                                $largeArc = $angle > M_PI ? 1 : 0;
                                $pathData = "M {$cx} {$cy} L {$x1} {$y1} A {$radius} {$radius} 0 {$largeArc} 1 {$x2} {$y2} Z";
                                $startAngle = $endAngle;
                            }
                        }

                        $renderedSlices[] = array_merge($slice, [
                            'pct' => $pct,
                            'path' => $pathData,
                            'isFullCircle' => $isFullCircle,
                        ]);
                    }
                @endphp

                <!-- 6 STATUS SUMMARY CARDS -->
                <div class="grid grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-5">
                    <a href="{{ route('client.adoption') }}" class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 border border-stone-200/90 shadow-sm hover:shadow-md transition-all block">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[10px] sm:text-xs font-black uppercase tracking-wider text-zinc-900 leading-tight">Total Applications</span>
                            <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-[#fbf7f0] border border-stone-200 text-zinc-700 font-black text-xs flex items-center justify-center shrink-0">📋</span>
                        </div>
                        <div class="text-2xl sm:text-4xl font-black text-zinc-900 mt-2.5 sm:mt-3">{{ str_pad((string) $totalApps, 2, '0', STR_PAD_LEFT) }}</div>
                        <p class="text-[10px] sm:text-[11px] text-zinc-500 mt-1 font-medium leading-snug">All submitted requests</p>
                    </a>

                    <a href="{{ route('client.adoption') }}" class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 border border-stone-200/90 shadow-sm hover:shadow-md transition-all block">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[10px] sm:text-xs font-black uppercase tracking-wider text-zinc-800 leading-tight">Pending</span>
                            <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-[#f3ddd1] text-zinc-900 font-black text-xs flex items-center justify-center shrink-0">⏳</span>
                        </div>
                        <div class="text-2xl sm:text-4xl font-black text-zinc-900 mt-2.5 sm:mt-3">{{ str_pad((string) $pCount, 2, '0', STR_PAD_LEFT) }}</div>
                        <p class="text-[10px] sm:text-[11px] text-zinc-500 mt-1 font-medium leading-snug">Awaiting review</p>
                    </a>

                    <a href="{{ route('client.adoption') }}" class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 border border-stone-200/90 shadow-sm hover:shadow-md transition-all block">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[10px] sm:text-xs font-black uppercase tracking-wider text-zinc-800 leading-tight">Under Review</span>
                            <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-[#fbf7f0] border border-stone-200 text-zinc-700 font-black text-xs flex items-center justify-center shrink-0">🔍</span>
                        </div>
                        <div class="text-2xl sm:text-4xl font-black text-zinc-900 mt-2.5 sm:mt-3">{{ str_pad((string) $urCount, 2, '0', STR_PAD_LEFT) }}</div>
                        <p class="text-[10px] sm:text-[11px] text-zinc-500 mt-1 font-medium leading-snug">Being evaluated</p>
                    </a>

                    <a href="{{ route('client.adoption') }}" class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 border border-stone-200/90 shadow-sm hover:shadow-md transition-all block">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[10px] sm:text-xs font-black uppercase tracking-wider text-[#b4533c] leading-tight">Approved</span>
                            <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-[#b4533c] text-white font-black text-xs flex items-center justify-center shrink-0">✓</span>
                        </div>
                        <div class="text-2xl sm:text-4xl font-black text-[#b4533c] mt-2.5 sm:mt-3">{{ str_pad((string) $aCount, 2, '0', STR_PAD_LEFT) }}</div>
                        <p class="text-[10px] sm:text-[11px] text-zinc-500 mt-1 font-medium leading-snug">Accepted applications</p>
                    </a>

                    <a href="{{ route('client.adoption') }}" class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 border border-stone-200/90 shadow-sm hover:shadow-md transition-all block">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[10px] sm:text-xs font-black uppercase tracking-wider text-[#9c4c37] leading-tight">Rejected</span>
                            <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-[#f3ddd1]/80 text-[#9c4c37] font-black text-xs flex items-center justify-center shrink-0">&times;</span>
                        </div>
                        <div class="text-2xl sm:text-4xl font-black text-[#9c4c37] mt-2.5 sm:mt-3">{{ str_pad((string) $rCount, 2, '0', STR_PAD_LEFT) }}</div>
                        <p class="text-[10px] sm:text-[11px] text-zinc-500 mt-1 font-medium leading-snug">Unsuccessful requests</p>
                    </a>

                    <a href="{{ route('client.adoption') }}" class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 border border-stone-200/90 shadow-sm hover:shadow-md transition-all block">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[10px] sm:text-xs font-black uppercase tracking-wider text-[#b4533c] leading-tight">Adopted</span>
                            <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-[#b4533c]/10 text-[#b4533c] font-black text-xs flex items-center justify-center shrink-0">♥</span>
                        </div>
                        <div class="text-2xl sm:text-4xl font-black text-[#b4533c] mt-2.5 sm:mt-3">{{ str_pad((string) $adCount, 2, '0', STR_PAD_LEFT) }}</div>
                        <p class="text-[10px] sm:text-[11px] text-zinc-500 mt-1 font-medium leading-snug">Forever companions</p>
                    </a>
                </div>

                <!-- PIE CHART DESCRIBING APPLICATION CARDS -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-stone-200/90 shadow-sm">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-6 border-b border-stone-100">
                        <div>
                            <h2 class="text-base sm:text-lg font-black text-zinc-900 tracking-tight">Application Status Breakdown</h2>
                            <p class="text-xs text-zinc-500 mt-0.5">Visual proportion of all {{ $totalApps }} submitted {{ $totalApps === 1 ? 'application' : 'applications' }} across each stage.</p>
                        </div>
                        <a href="{{ route('client.dogs') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#b4533c] hover:underline shrink-0">
                            Browse Available Dogs &rarr;
                        </a>
                    </div>

                    <div class="pt-6 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                        <!-- SVG Pie Chart -->
                        <div class="lg:col-span-5 flex flex-col items-center justify-center">
                            <div class="relative w-56 h-56 flex items-center justify-center">
                                <svg viewBox="0 0 220 220" class="w-full h-full drop-shadow-xs" role="img" aria-label="Pie chart showing adoption application statuses">
                                    @if ($totalApps === 0)
                                        <circle cx="110" cy="110" r="92" fill="#fbf7f0" stroke="#e7e5e4" stroke-width="2" />
                                    @else
                                        @foreach ($renderedSlices as $slice)
                                            @if ($slice['isFullCircle'])
                                                <circle cx="110" cy="110" r="92"
                                                        fill="{{ $slice['color'] }}"
                                                        class="cursor-pointer transition-opacity duration-200 hover:opacity-90"
                                                        onmouseenter="showClientPieInfo('{{ $slice['label'] }}', '{{ $slice['count'] }}', '{{ $slice['pct'] }}', '{{ $slice['color'] }}')"
                                                        onmouseleave="resetClientPieInfo()">
                                                    <title>{{ $slice['label'] }}: {{ $slice['count'] }} ({{ $slice['pct'] }}%)</title>
                                                </circle>
                                            @elseif ($slice['path'])
                                                <path d="{{ $slice['path'] }}"
                                                      fill="{{ $slice['color'] }}"
                                                      stroke="#ffffff"
                                                      stroke-width="2.5"
                                                      stroke-linejoin="round"
                                                      class="cursor-pointer transition-opacity duration-200 hover:opacity-85"
                                                      onmouseenter="showClientPieInfo('{{ $slice['label'] }}', '{{ $slice['count'] }}', '{{ $slice['pct'] }}', '{{ $slice['color'] }}')"
                                                      onmouseleave="resetClientPieInfo()">
                                                    <title>{{ $slice['label'] }}: {{ $slice['count'] }} ({{ $slice['pct'] }}%)</title>
                                                </path>
                                            @endif
                                        @endforeach
                                    @endif
                                </svg>
                            </div>

                            <!-- Interactive Callout Pill -->
                            <div id="client-pie-callout" class="mt-3 px-4 py-1.5 rounded-full bg-[#fbf7f0] border border-stone-200 text-xs font-bold text-zinc-800 flex items-center gap-2 whitespace-nowrap">
                                <span id="client-pie-dot" class="w-2.5 h-2.5 rounded-full bg-[#b4533c]"></span>
                                <span id="client-pie-label">Total Applications: {{ $totalApps }}</span>
                            </div>
                        </div>

                        <!-- Legend Describing Each Card -->
                        <div class="lg:col-span-7 space-y-3.5">
                            @foreach ($renderedSlices as $slice)
                                <div class="p-3 rounded-2xl bg-[#fbf7f0] border border-stone-200/70 space-y-2 transition-colors hover:border-stone-300"
                                     onmouseenter="showClientPieInfo('{{ $slice['label'] }}', '{{ $slice['count'] }}', '{{ $slice['pct'] }}', '{{ $slice['color'] }}')"
                                     onmouseleave="resetClientPieInfo()">
                                    <div class="flex items-center justify-between gap-3 text-xs">
                                        <div class="flex items-center gap-2.5 min-w-0">
                                            <span class="w-3 h-3 rounded-full shrink-0 border border-stone-300/60" style="background-color: {{ $slice['color'] }}"></span>
                                            <span class="font-bold text-zinc-900">{{ $slice['label'] }}</span>
                                            <span class="text-zinc-400 hidden sm:inline">&middot; {{ $slice['subtitle'] }}</span>
                                        </div>
                                        <div class="font-black text-zinc-900 shrink-0">
                                            {{ $slice['count'] }}
                                            <span class="text-zinc-400 font-semibold ml-1">({{ $slice['pct'] }}%)</span>
                                        </div>
                                    </div>
                                    <div class="w-full h-1.5 rounded-full bg-stone-200/80 overflow-hidden">
                                        <div class="h-full rounded-full transition-all duration-300" style="width: {{ $slice['pct'] }}%; background-color: {{ $slice['color'] }}"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <script>
                    function showClientPieInfo(label, count, pct, color) {
                        const dot = document.getElementById('client-pie-dot');
                        const text = document.getElementById('client-pie-label');
                        if (dot) dot.style.backgroundColor = color;
                        if (text) {
                            text.textContent = `${label}: ${count} (${pct}%)`;
                            window.retranslateElement?.(text);
                        }
                    }

                    function resetClientPieInfo() {
                        const dot = document.getElementById('client-pie-dot');
                        const text = document.getElementById('client-pie-label');
                        if (dot) dot.style.backgroundColor = '#b4533c';
                        if (text) {
                            text.textContent = 'Total Applications: {{ $totalApps }}';
                            window.retranslateElement?.(text);
                        }
                    }
                </script>

            <!-- ======================================================== -->
            <!-- TAB 2: MY APPLICATIONS (Matches Client Applications UI)   -->
            <!-- ======================================================== -->
            @elseif (($activeTab ?? '') === 'adoption')

                @php
                    $appsList = $applications ?? collect();
                    $totalAppsCount = $appsList->count();
                @endphp

                <!-- APPLICATIONS LIST -->
                <div class="space-y-4">
                    <div class="flex items-center justify-end gap-3">
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-stone-200/70 text-zinc-700">
                            {{ $totalAppsCount }} {{ $totalAppsCount === 1 ? 'application' : 'applications' }}
                        </span>
                        <a href="{{ route('client.dogs') }}" class="text-xs font-bold text-[#b4533c] hover:underline">
                            + Apply for a Dog
                        </a>
                    </div>

                    @if ($appsList->isEmpty())
                        <div class="bg-white rounded-3xl p-10 text-center border border-stone-200 shadow-sm">
                            <div class="text-4xl mb-3">🐶</div>
                            <h3 class="text-base font-bold text-zinc-800">No applications started yet</h3>
                            <p class="text-xs text-zinc-500 mt-1">Explore our dogs and submit your 4-step adoption application.</p>
                            <a href="{{ route('client.dogs') }}"
                               class="inline-flex items-center gap-2 mt-4 px-6 py-2.5 rounded-full text-xs font-black bg-[#b4533c] hover:bg-[#923f2b] text-white shadow-sm transition">
                                Browse Dogs
                            </a>
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach ($appsList as $app)
                                @php
                                    $fee = (int) ($app->dog->adoption_fee ?? 250);
                                    $isPaid = $app->isPaid();
                                    $statusPill = match($app->status) {
                                        'approved' => ['Approved', 'bg-[#b4533c]/10 text-[#b4533c]'],
                                        'completed' => ['Completed', 'bg-[#b4533c] text-white'],
                                        'under_review' => ['Under Review', 'bg-[#f3ddd1] text-zinc-900'],
                                        'rejected', 'declined' => ['Rejected', 'bg-[#f3ddd1]/70 text-[#9c4c37]'],
                                        default => ['Pending', 'bg-[#fbf7f0] border border-stone-200 text-zinc-700'],
                                    };
                                    $statusSubtitle = match($app->status) {
                                        'approved' => $isPaid
                                            ? 'Payment verified. Your companion is marked Rehomed and handover will be coordinated shortly.'
                                            : 'Your application has been approved by the dog provider. Complete payment to finalize rehoming.',
                                        'completed' => 'Adoption payment confirmed and dog rehomed.',
                                        'under_review' => 'The dog provider is carefully reviewing your application details.',
                                        'rejected', 'declined' => "Your application was not approved. View the provider's feedback.",
                                        default => 'Your application is waiting for provider review.',
                                    };
                                @endphp
                                <div data-client-app-card="{{ $app->id }}" class="bg-white rounded-3xl p-5 sm:p-6 border border-stone-200/90 shadow-sm space-y-4">

                                    <!-- Row 1: Dog photo + meta + right Status Pill -->
                                    <div class="flex items-start justify-between gap-4">
                                        <div class="flex items-center gap-4 min-w-0">
                                            <img src="{{ $app->dog->image ?? '/images/auth-dog-side.jpg' }}"
                                                 alt="{{ $app->dog->name }}"
                                                 class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl object-cover border border-stone-200 shrink-0">
                                            <div class="min-w-0 space-y-0.5">
                                                <h3 class="text-lg sm:text-xl font-black text-zinc-900 truncate">{{ $app->dog->name }}</h3>
                                                <div class="text-xs sm:text-sm text-zinc-500 truncate">
                                                    {{ $app->dog->breed }} · {{ $app->dog->formattedCode() }}
                                                </div>
                                                <div class="text-xs text-zinc-400">
                                                    {{ $app->formattedCode() }} · {{ ($app->submitted_at ?? $app->created_at)->format('d M Y') }}
                                                </div>
                                            </div>
                                        </div>

                                        <span class="px-3.5 py-1 rounded-full text-xs font-bold shrink-0 {{ $statusPill[1] }}">
                                            {{ $statusPill[0] }}
                                        </span>
                                    </div>

                                    <!-- Row 2: Status Message & Fee Due -->
                                    @php
                                        $payRecord = $app->payment;
                                        $payStatus = $payRecord?->status;
                                    @endphp
                                    <div class="space-y-3">
                                        <p class="text-sm text-zinc-600">{{ $statusSubtitle }}</p>

                                        @if ($app->status === 'approved' && ! $isPaid)
                                            <div class="flex items-center justify-between pt-1">
                                                <span class="text-base font-black text-zinc-900">{{ $fee > 0 ? '$'.number_format($fee) : 'Free' }}</span>
                                                @if ($payStatus === 'account_sent')
                                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">Account Details Received</span>
                                                @elseif ($payStatus === 'submitted')
                                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">Payment Submitted · Verifying</span>
                                                @elseif ($payStatus === 'awaiting_account')
                                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">Requested: {{ $payRecord->payment_method }}</span>
                                                @else
                                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#f3ddd1] text-zinc-900">Payment due</span>
                                                @endif
                                            </div>

                                            @if ($payStatus === 'awaiting_account')
                                                <div class="p-4 rounded-2xl bg-[#fbf7f0] border border-stone-200 text-xs text-zinc-700 space-y-1">
                                                    <div class="font-black text-zinc-900">Waiting for Provider Account Details</div>
                                                    <p>You selected <strong>{{ $payRecord->payment_method }}</strong>. The provider has been notified and will send you the payment account details shortly.</p>
                                                </div>
                                            @elseif ($payStatus === 'account_sent')
                                                <div class="p-4 rounded-2xl bg-[#f3ddd1]/40 border border-[#b4533c]/30 text-xs space-y-3">
                                                    <div class="flex flex-wrap items-start justify-between gap-2">
                                                        <div class="min-w-0">
                                                            <div class="text-[11px] font-black uppercase tracking-wider text-[#b4533c]">Pay {{ $fee > 0 ? '$'.number_format($fee) : '$250' }} via {{ $payRecord->payment_method }}</div>
                                                            <div class="mt-1 text-sm font-black text-zinc-900 break-all" data-no-translate>{{ $payRecord->payment_account_details }}</div>
                                                        </div>
                                                        <button type="button"
                                                                onclick="navigator.clipboard?.writeText(@js($payRecord->payment_account_details)).then(() => { this.textContent = 'Copied!'; setTimeout(() => this.textContent = 'Copy Account', 1800); })"
                                                                class="px-3 py-1 rounded-full text-[11px] font-bold bg-white hover:bg-stone-50 text-[#b4533c] border border-[#b4533c]/30 shrink-0 transition cursor-pointer">
                                                            Copy Account
                                                        </button>
                                                    </div>
                                                    @if ($payRecord->provider_instructions)
                                                        <p class="text-zinc-600">{{ $payRecord->provider_instructions }}</p>
                                                    @endif
                                                    <p class="text-[11px] text-zinc-600">After paying, upload your payment screenshot and/or enter your sender name or transaction ID below.</p>
                                                    <form method="POST"
                                                          action="{{ route('adoption.payment-sent', $app) }}"
                                                          enctype="multipart/form-data"
                                                          onsubmit="return handlePaymentProofSubmit(event, this)"
                                                          class="space-y-2.5">
                                                        @csrf
                                                        <input type="hidden" name="proof_screenshot_data_url" class="payment-proof-data-url">

                                                        <label class="flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl border border-dashed border-[#b4533c]/45 bg-white hover:bg-stone-50 cursor-pointer transition">
                                                            <span class="flex items-center gap-2 text-xs font-bold text-zinc-800 min-w-0">
                                                                <span class="text-base leading-none shrink-0">📷</span>
                                                                <span class="payment-proof-label truncate">Attach payment screenshot</span>
                                                            </span>
                                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-black bg-[#f3ddd1] text-[#b4533c] shrink-0">Choose</span>
                                                            <input type="file"
                                                                   name="proof_screenshot"
                                                                   accept="image/*"
                                                                   onchange="previewPaymentScreenshot(this)"
                                                                   class="hidden">
                                                        </label>

                                                        <div class="payment-proof-preview hidden flex items-center gap-2.5 p-2 rounded-xl bg-white border border-stone-200">
                                                            <img src="" alt="Payment screenshot preview" class="w-12 h-12 rounded-lg object-cover border border-stone-200 shrink-0">
                                                            <div class="min-w-0 flex-1">
                                                                <div class="text-[11px] font-bold text-emerald-700">Screenshot ready to send</div>
                                                                <div class="payment-proof-filename text-[10px] text-zinc-500 truncate"></div>
                                                            </div>
                                                        </div>

                                                        <div class="flex flex-col sm:flex-row gap-2">
                                                            <input type="text" name="transaction_reference" placeholder="Sender name, account used, or transaction ID (optional)"
                                                                   class="flex-1 text-xs px-3 py-2 rounded-xl border border-stone-300 bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                                                            <button type="submit" class="px-4 py-2 rounded-xl text-xs font-black bg-[#b4533c] hover:bg-[#923f2b] text-white shrink-0 transition cursor-pointer">
                                                                I Have Sent Payment
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            @elseif ($payStatus === 'submitted')
                                                <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-900 space-y-2">
                                                    <div class="font-black">Payment Marked as Sent ({{ $payRecord->payment_method }})</div>
                                                    <p>Reference: <strong>{{ $payRecord->transaction_reference }}</strong>. Waiting for the provider to confirm receipt.</p>
                                                    @if ($payRecord->proof_image)
                                                        <button type="button"
                                                                onclick="openPaymentProofLightbox(@js($payRecord->proof_image))"
                                                                class="inline-flex items-center gap-2 p-1.5 pr-3 rounded-xl bg-white border border-amber-200 hover:border-[#b4533c] transition cursor-pointer">
                                                            <img src="{{ $payRecord->proof_image }}" alt="Payment screenshot" class="w-10 h-10 rounded-lg object-cover border border-stone-200">
                                                            <span class="text-[11px] font-bold text-[#b4533c]">View Sent Screenshot</span>
                                                        </button>
                                                    @endif
                                                </div>
                                            @endif
                                        @elseif ($isPaid)
                                            <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                                                <span class="text-sm font-bold text-zinc-800">${{ number_format($app->payment->amount) }} · {{ $app->payment->payment_method }}</span>
                                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#b4533c]/10 text-[#b4533c]">Confirmed ({{ $app->payment->transaction_reference }})</span>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Row 3: Full-Width Action Buttons -->
                                    <div class="pt-1 space-y-2">
                                        @if ($app->status === 'approved' && ! $isPaid)
                                            @if (! in_array($payStatus, ['account_sent', 'submitted'], true))
                                                <button type="button"
                                                        onclick="openPaymentModal({{ $app->id }})"
                                                        class="w-full py-3 px-4 rounded-2xl text-sm font-black bg-[#b4533c] hover:bg-[#923f2b] text-white shadow-sm transition cursor-pointer">
                                                    {{ $payStatus === 'awaiting_account' ? 'Change Payment Method' : 'Proceed to Payment' }}
                                                </button>
                                            @endif
                                            <button type="button"
                                                    onclick="openClientAppDetailsModal({{ $app->id }})"
                                                    class="w-full py-2.5 px-4 rounded-2xl text-xs font-bold bg-white hover:bg-stone-50 text-zinc-700 border border-stone-200 transition">
                                                View Application
                                            </button>
                                        @elseif ($app->status === 'rejected' || $app->status === 'declined')
                                            <button type="button"
                                                    onclick="openClientFeedbackModal({{ $app->id }})"
                                                    class="w-full py-3 px-4 rounded-2xl text-sm font-bold bg-white hover:bg-stone-50 text-zinc-800 border border-stone-300 transition">
                                                View Feedback
                                            </button>
                                        @elseif ($isPaid)
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                                <button type="button"
                                                        onclick="openClientReceiptModal({{ $app->id }})"
                                                        class="w-full py-3 px-4 rounded-2xl text-sm font-black bg-[#b4533c] hover:bg-[#923f2b] text-white shadow-sm transition">
                                                    View Receipt
                                                </button>
                                                <button type="button"
                                                        onclick="openClientAppDetailsModal({{ $app->id }})"
                                                        class="w-full py-3 px-4 rounded-2xl text-sm font-bold bg-white hover:bg-stone-50 text-zinc-800 border border-stone-300 transition">
                                                    View Application
                                                </button>
                                            </div>
                                        @else
                                            <button type="button"
                                                    onclick="openClientAppDetailsModal({{ $app->id }})"
                                                    class="w-full py-3 px-4 rounded-2xl text-sm font-bold bg-white hover:bg-stone-50 text-zinc-800 border border-stone-300 transition">
                                                View Application
                                            </button>
                                        @endif
                                        <button type="button"
                                                onclick="deleteClientApplicationInstant({{ $app->id }}, '{{ route('client.applications.delete', $app) }}')"
                                                class="w-full py-2.5 px-4 rounded-2xl text-xs font-bold bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 transition cursor-pointer">
                                            Delete
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- 1. APPLICATION DETAILS MODAL (Matches Application Details View) -->
                <div id="client-app-details-modal" onclick="if (event.target === this) this.classList.add('hidden')" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
                    <div class="bg-white rounded-3xl max-w-2xl w-full max-h-[92vh] overflow-y-auto shadow-2xl p-6 sm:p-8 space-y-6 relative">
                        <div class="flex items-start justify-between gap-4 pb-4 border-b border-stone-200">
                            <div>
                                <h3 class="text-xl sm:text-2xl font-black text-zinc-900">Application Details</h3>
                                <p id="cad-reference" class="text-xs text-zinc-500 mt-0.5">Reference: APP-0001</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span id="cad-status-pill" class="px-3 py-1 rounded-full text-xs font-bold bg-stone-100 text-zinc-700">Pending</span>
                                <button type="button" onclick="document.getElementById('client-app-details-modal').classList.add('hidden')" class="w-8 h-8 rounded-full bg-stone-100 hover:bg-stone-200 text-zinc-600 font-bold flex items-center justify-center">&times;</button>
                            </div>
                        </div>

                        <div id="cad-body" class="space-y-6 text-sm"></div>

                        <button type="button" onclick="document.getElementById('client-app-details-modal').classList.add('hidden')" class="w-full py-3 rounded-2xl text-sm font-bold bg-white hover:bg-stone-50 text-zinc-800 border border-stone-300 transition">
                            Back to My Applications
                        </button>
                    </div>
                </div>

                <!-- 2. PAYMENT CHECKOUT MODAL (PayPal, Apple Pay, Chime, Cash App) -->
                <div id="client-payment-modal" onclick="if (event.target === this) this.classList.add('hidden')" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
                    <div class="bg-white rounded-3xl max-w-lg w-full max-h-[92vh] overflow-y-auto p-6 sm:p-8 shadow-2xl relative space-y-5">
                        <div class="flex items-start justify-between">
                            <div>
                                <div class="text-xs font-bold uppercase tracking-wider text-zinc-400">Adoption Summary</div>
                                <h3 class="text-2xl font-black text-zinc-900 mt-0.5">Complete Payment</h3>
                            </div>
                            <button type="button" onclick="document.getElementById('client-payment-modal').classList.add('hidden')" class="w-8 h-8 rounded-full bg-stone-100 hover:bg-stone-200 text-zinc-600 font-bold flex items-center justify-center">&times;</button>
                        </div>

                        <div class="flex items-center gap-4 p-4 rounded-2xl bg-stone-50 border border-stone-200">
                            <img id="pay-dog-img" src="/images/auth-dog-side.jpg" alt="Dog" class="w-16 h-16 rounded-2xl object-cover border border-stone-200 shrink-0">
                            <div>
                                <div id="pay-dog-name" class="text-lg font-black text-zinc-900">Max</div>
                                <div id="pay-dog-meta" class="text-xs text-zinc-500">Golden Retriever · DOG-0012</div>
                                <div id="pay-app-code" class="text-xs text-zinc-400 mt-0.5">Application APP-0001</div>
                            </div>
                        </div>

                        <div class="space-y-2.5 text-sm border-b border-stone-200 pb-4">
                            <div class="font-black text-zinc-900">Payment Breakdown</div>
                            <div class="flex justify-between text-zinc-600">
                                <span>Adoption fee</span>
                                <span id="pay-fee-row">$250</span>
                            </div>
                            <div class="flex justify-between text-zinc-600">
                                <span>Additional charges</span>
                                <span>$0</span>
                            </div>
                            <div class="flex justify-between items-center pt-2 border-t border-stone-100">
                                <span class="font-bold text-zinc-900">Total Amount</span>
                                <span id="pay-amount-label" class="text-xl font-black text-[#b4533c]">$250</span>
                            </div>
                        </div>

                        @php
                            $paymentOptions = [
                                [
                                    'name' => 'PayPal',
                                    'icon' => 'P',
                                    'badge_bg' => 'bg-[#003087] text-white',
                                    'desc' => 'Pay securely using your PayPal account',
                                ],
                                [
                                    'name' => 'Apple Pay',
                                    'icon' => '',
                                    'badge_bg' => 'bg-zinc-900 text-white',
                                    'desc' => 'Express checkout with Apple Pay',
                                ],
                                [
                                    'name' => 'Chime',
                                    'icon' => 'C',
                                    'badge_bg' => 'bg-emerald-600 text-white',
                                    'desc' => 'Pay using your Chime $ChimeSign or account',
                                ],
                                [
                                    'name' => 'Cash App',
                                    'icon' => '$',
                                    'badge_bg' => 'bg-[#00D632] text-white',
                                    'desc' => 'Send instant payment with Cash App $Cashtag',
                                ],
                            ];
                        @endphp

                        <form id="client-payment-form" method="POST" action="" class="space-y-4">
                            @csrf
                            <input type="hidden" name="payment_method" id="pay-method-input" value="PayPal">

                            <div class="space-y-2.5">
                                <div class="text-sm font-black text-zinc-900">Select How You Want to Pay</div>
                                <p class="text-xs text-zinc-500">Choose your preferred payment method. The provider will review it and send you the payment account details.</p>

                                @foreach ($paymentOptions as $opt)
                                    @php $isFirst = $loop->first; @endphp
                                    <button type="button"
                                            onclick="selectPaymentMethod(@js($opt['name']))"
                                            data-payment-card="{{ $opt['name'] }}"
                                            class="w-full p-3.5 rounded-2xl {{ $isFirst ? 'border-2 border-[#b4533c] bg-[#f3ddd1]/25' : 'border border-stone-200 bg-white hover:border-stone-300' }} flex items-center justify-between text-left transition cursor-pointer">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <span class="w-9 h-9 rounded-xl {{ $opt['badge_bg'] }} font-black text-sm flex items-center justify-center shrink-0">
                                                {{ $opt['icon'] }}
                                            </span>
                                            <div class="min-w-0">
                                                <div class="text-sm font-bold text-zinc-900">{{ $opt['name'] }}</div>
                                                <div class="text-xs text-zinc-500">{{ $opt['desc'] }}</div>
                                            </div>
                                        </div>
                                        <span data-payment-badge class="{{ $isFirst ? '' : 'hidden' }} px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#f3ddd1]/70 text-[#b4533c] shrink-0">Selected</span>
                                    </button>
                                @endforeach
                            </div>

                            <div>
                                <label for="pay-ref" id="pay-ref-label" class="block text-xs font-bold text-zinc-700 mb-1.5">Your PayPal Email (Optional)</label>
                                <input type="text" name="transaction_reference" id="pay-ref" placeholder="you@example.com"
                                       class="w-full text-sm px-4 py-2.5 rounded-2xl border border-stone-300 bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                            </div>

                            <label class="flex items-start gap-2.5 text-xs text-zinc-700 cursor-pointer">
                                <input type="checkbox" required class="mt-0.5 rounded text-[#b4533c] focus:ring-[#b4533c]">
                                <span>I confirm the adoption fee amount and want the provider to send payment account details for my chosen method.</span>
                            </label>

                            <button type="submit" id="pay-submit-btn" class="w-full py-3.5 rounded-2xl text-sm font-black bg-[#b4533c] hover:bg-[#923f2b] text-white shadow-md transition">
                                Request Payment Account ($250)
                            </button>
                        </form>
                    </div>
                </div>

                <!-- 3. PAYMENT RECEIPT MODAL (Matches Payment Successful View) -->
                <div id="client-receipt-modal" onclick="if (event.target === this) this.classList.add('hidden')" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
                    <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl relative text-center space-y-5">
                        <button type="button" onclick="document.getElementById('client-receipt-modal').classList.add('hidden')" class="absolute top-4 right-4 text-zinc-400 hover:text-zinc-600 text-xl font-bold">&times;</button>
                        <div class="w-12 h-12 rounded-full bg-[#b4533c] text-white text-xl font-black flex items-center justify-center mx-auto">✓</div>
                        <div>
                            <h3 class="text-xl font-black text-zinc-900">Payment Successful</h3>
                            <span class="inline-block mt-1.5 px-3 py-0.5 rounded-full text-xs font-bold bg-[#f3ddd1]/70 text-[#b4533c]">Confirmed</span>
                            <p class="text-xs text-zinc-500 mt-2">Your payment has been verified. Your adoption is being finalized.</p>
                        </div>
                        <div id="receipt-body" class="text-left p-4 rounded-2xl bg-stone-50 border border-stone-200 text-xs space-y-2"></div>
                        <button type="button" onclick="document.getElementById('client-receipt-modal').classList.add('hidden')" class="w-full py-3 rounded-2xl text-sm font-bold bg-zinc-900 hover:bg-zinc-800 text-white transition">
                            Close Receipt
                        </button>
                    </div>
                </div>

                <!-- 4. REJECTED APPLICATION FEEDBACK MODAL (Matches Application Feedback View) -->
                <div id="client-feedback-modal" onclick="if (event.target === this) this.classList.add('hidden')" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
                    <div class="bg-white rounded-3xl max-w-xl w-full max-h-[92vh] overflow-y-auto shadow-2xl p-6 sm:p-8 space-y-5 relative">
                        <div class="flex items-start justify-between gap-4 pb-4 border-b border-stone-200">
                            <h3 class="text-xl sm:text-2xl font-black text-zinc-900">Application Feedback</h3>
                            <div class="flex items-center gap-2">
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-red-50 text-red-600">Rejected</span>
                                <button type="button" onclick="document.getElementById('client-feedback-modal').classList.add('hidden')" class="w-8 h-8 rounded-full bg-stone-100 hover:bg-stone-200 text-zinc-600 font-bold flex items-center justify-center">&times;</button>
                            </div>
                        </div>

                        <div id="cfb-body" class="space-y-5 text-sm"></div>

                        <div class="space-y-2.5 pt-2">
                            <a href="{{ route('client.dogs') }}" class="block w-full py-3 px-4 rounded-2xl text-center text-sm font-bold bg-zinc-900 hover:bg-zinc-800 text-white transition">
                                Browse Available Dogs
                            </a>
                            <button type="button" onclick="document.getElementById('client-feedback-modal').classList.add('hidden')" class="w-full py-2.5 px-4 rounded-2xl text-xs font-bold bg-white hover:bg-stone-50 text-zinc-700 border border-stone-200 transition">
                                Back to My Applications
                            </button>
                        </div>
                    </div>
                </div>

            <!-- ======================================================== -->
            <!-- TAB 3: DOGS CATALOG EXCLUSIVELY                           -->
            <!-- ======================================================== -->
            @elseif (($activeTab ?? '') === 'dogs')

                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
                    <form onsubmit="event.preventDefault(); applyClientDogFilters();" class="flex flex-col gap-3 w-full lg:max-w-2xl">
                        <div class="flex items-center gap-1.5 sm:gap-2">
                            <input type="search" id="client-dog-search" name="search" value="{{ $search ?? '' }}" oninput="applyClientDogFilters()" placeholder="Search by name, breed, city..."
                                   class="text-xs sm:text-sm px-3.5 sm:px-4 py-2.5 rounded-full border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#b4533c] bg-white flex-1 min-w-0 shadow-inner">
                            <button type="submit"
                                    aria-label="Search dogs"
                                    title="Search"
                                    class="inline-flex items-center justify-center w-10 h-10 sm:w-auto sm:h-auto sm:px-5 sm:py-2.5 rounded-full text-xs font-black bg-[#b4533c] text-white hover:bg-[#923f2b] transition shadow-sm shrink-0">
                                <svg class="w-4 h-4 sm:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                <span class="hidden sm:inline">Search</span>
                            </button>
                        </div>
                        <div class="flex items-center gap-1.5 sm:gap-2 flex-nowrap overflow-x-auto pb-1">
                            @foreach (['all' => 'All Dogs ('.$dogs->count().')', 'available' => 'Available Only', 'puppy' => 'Puppies', 'young' => 'Young (1-3 yrs)', 'adult' => 'Adults (3+ yrs)'] as $value => $label)
                                <button type="button"
                                        onclick="filterClientDogs('{{ $value }}')"
                                        data-filter="{{ $value }}"
                                        class="client-dog-filter-btn shrink-0 whitespace-nowrap px-3 sm:px-4 py-1.5 rounded-full text-[11px] sm:text-xs font-bold transition {{ ($category ?? 'all') === $value ? 'bg-[#b4533c] text-white shadow-sm' : 'bg-white text-zinc-700 border border-stone-300 hover:bg-[#f3ddd1]/55' }}">
                                    {{ $label }}
                                </button>
                            @endforeach
                        </div>
                    </form>
                    <div id="client-dogs-count-label" class="text-xs font-bold text-zinc-500"></div>
                </div>

                <!-- Dogs Grid (All DB dogs, 12 per page for instant rendering) -->
                <div id="client-dogs-grid" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-7">
                    @forelse ($dogs->take(12) as $dog)
                        @php
                            $dogStatus = $dog->status ?? 'available';
                            $statusLabel = match($dogStatus) {
                                'pending' => 'Pending Match',
                                'rehomed' => 'Rehomed',
                                default => 'Available',
                            };
                            $statusBadgeClass = match($dogStatus) {
                                'pending' => 'bg-[#f3ddd1] text-zinc-900',
                                'rehomed' => 'bg-zinc-900/90 text-white',
                                default => 'bg-white/95 text-[#b4533c]',
                            };
                        @endphp
                        <div class="client-dog-card bg-white rounded-3xl overflow-hidden border border-stone-200 shadow-sm hover:shadow-xl hover:border-[#b4533c]/50 transition-all flex flex-col justify-between group">
                            <div>
                                <div class="relative overflow-hidden h-60 bg-stone-100">
                                    <img src="{{ $dog->image ?? '/images/auth-dog-side.jpg' }}"
                                         alt="{{ $dog->name }}"
                                         loading="lazy"
                                         decoding="async"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    <span class="absolute top-3 right-3 px-3 py-1 rounded-full text-[11px] font-black shadow {{ $statusBadgeClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                    @if (in_array($dog->id, $appliedDogIds ?? [], true))
                                        <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-[11px] font-black bg-[#b4533c] text-white shadow">
                                            Applied
                                        </span>
                                    @endif
                                </div>
                                <div class="p-6 sm:p-7 space-y-2.5 text-sm">
                                    <h3 class="text-2xl font-black text-zinc-900 mb-1 truncate">{{ $dog->name }}</h3>
                                    <div><span class="font-bold text-zinc-800">Breed:</span> <span class="text-zinc-600">{{ $dog->breed }}</span></div>
                                    <div><span class="font-bold text-zinc-800">Gender:</span> <span class="text-zinc-600">{{ $dog->gender ?? 'Male' }}</span></div>
                                    <div><span class="font-bold text-zinc-800">Age:</span> <span class="text-zinc-600">{{ $dog->age }}</span></div>
                                    <div><span class="font-bold text-zinc-800">Location:</span> <span class="text-zinc-600">{{ $dog->city }}{{ $dog->country ? ', '.$dog->country : '' }}</span></div>
                                </div>
                            </div>

                            <div class="px-6 sm:px-7 pb-6 pt-1 grid grid-cols-2 gap-3">
                                <button type="button"
                                        onclick="openClientDogDetail({{ $dog->id }})"
                                        class="py-3 px-4 rounded-xl text-sm font-bold bg-stone-100 hover:bg-slate-200 text-zinc-800 border border-stone-200 transition">
                                    View More
                                </button>
                                @if ($dogStatus === 'available')
                                    <a href="{{ route('adoption.create', $dog) }}"
                                       class="py-3 px-4 rounded-xl text-sm font-bold bg-[#b4533c] hover:bg-[#923f2b] text-white shadow-xs transition text-center">
                                        Adopt Me
                                    </a>
                                @else
                                    <span class="py-3 px-4 rounded-xl text-sm font-bold bg-stone-100 text-zinc-400 border border-stone-200 text-center cursor-not-allowed">
                                        {{ $statusLabel }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-12 px-4 text-zinc-500 bg-white rounded-3xl border border-stone-200">
                            No dogs are available right now.
                        </div>
                    @endforelse
                </div>

                <!-- Pagination Controls -->
                <div id="client-dogs-pagination" class="flex items-center justify-between pt-2"></div>

                <!-- Instant Empty Search State -->
                <div id="client-dog-empty" class="hidden text-center py-12 px-4 text-zinc-500 bg-white rounded-3xl border border-stone-200">
                    <p class="text-sm font-bold text-zinc-900">No dogs match your current search.</p>
                    <button type="button" onclick="document.getElementById('client-dog-search').value=''; filterClientDogs('all');" class="mt-3 px-5 py-2 rounded-full text-xs font-bold bg-[#b4533c] text-white">
                        Show All Dogs
                    </button>
                </div>

            <!-- ======================================================== -->
            <!-- TAB 4: MAP EXCLUSIVELY (Search on the Right under text)   -->
            <!-- ======================================================== -->
            @elseif (($activeTab ?? '') === 'map')

                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div>
                        <div class="inline-flex items-center gap-2 text-[11px] uppercase font-extrabold tracking-wider text-zinc-900 bg-[#f3ddd1]/60 px-3 py-1 rounded-full mb-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span>Live Sync Map</span>
                        </div>
                        <h1 class="text-2xl sm:text-3xl font-black text-zinc-900 tracking-tight">Interactive Sanctuary Map</h1>
                        <p class="text-xs text-zinc-500 mt-1">Explore dogs available for adoption across cities and locations in real time.</p>
                    </div>

                    <!-- Search for the map + Search icon + Near Me on one horizontal line -->
                    <div class="flex items-center gap-1.5 sm:gap-2 w-full sm:w-auto">
                        <input type="text" 
                               id="map-search-input" 
                               onkeyup="filterMapDogs(this.value)" 
                               placeholder="Search location, city, breed, or dog..." 
                               class="flex-1 min-w-0 sm:w-64 text-xs px-3.5 py-2.5 rounded-full bg-white border border-stone-200/90 focus:outline-none focus:ring-2 focus:ring-[#b4533c] shadow-inner text-zinc-800 placeholder-zinc-400 transition-all">
                        <button type="button"
                                onclick="filterMapDogs(document.getElementById('map-search-input')?.value || '')"
                                aria-label="Search"
                                title="Search"
                                class="inline-flex items-center justify-center w-9 h-9 sm:w-auto sm:h-auto sm:px-4 sm:py-2.5 rounded-full text-xs font-bold text-white bg-[#b4533c] hover:bg-[#923f2b] shadow-xs transition shrink-0">
                            <svg class="w-4 h-4 sm:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <span class="hidden sm:inline">Search</span>
                        </button>
                        <button type="button"
                                onclick="locateNearMeClientMap()"
                                class="px-3 sm:px-4 py-2.5 rounded-full text-xs font-bold text-[#b4533c] bg-white hover:bg-[#f3ddd1]/50 border border-[#b4533c]/30 shadow-xs transition shrink-0 whitespace-nowrap">
                            📍 Near Me
                        </button>
                    </div>
                </div>

                <div class="bg-white rounded-3xl p-4 border border-stone-200 shadow-sm overflow-hidden">
                    <div id="client-map" class="w-full h-[380px] sm:h-[500px] lg:h-[600px] rounded-2xl z-10"></div>
                </div>

            <!-- ======================================================== -->
            <!-- TAB 5: PROFILE SETTINGS (Card View First, Edit Button)    -->
            <!-- ======================================================== -->
            @elseif (($activeTab ?? '') === 'profile')

                <div class="max-w-2xl">
                    <h1 class="text-2xl sm:text-3xl font-black text-zinc-900 tracking-tight">Profile Settings</h1>
                    <p class="text-xs text-zinc-500 mt-1">View your sanctuary credentials and update your personal contact details.</p>

                    <!-- 1. READ-ONLY PROFILE SUMMARY CARD (Default view) -->
                    <div id="profile-view-card" class="mt-6 bg-white p-6 sm:p-8 rounded-3xl border border-stone-200 shadow-sm space-y-6">
                        
                        <!-- Top Avatar & Name -->
                        <div class="flex items-center gap-4 pb-6 border-b border-stone-100">
                            <div class="w-16 h-16 rounded-full bg-[#b4533c] text-white font-black text-xl flex items-center justify-center shrink-0 shadow-md">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <h2 class="text-xl font-black text-zinc-900">{{ $user->name }}</h2>
                                <p class="text-xs text-zinc-500">{{ $user->email }}</p>
                                <span class="inline-block mt-1 px-3 py-0.5 rounded-full text-[10px] font-black bg-[#f3ddd1]/70 text-[#b4533c]">
                                    Verified Sanctuary Client
                                </span>
                            </div>
                        </div>

                        <!-- User Details Grid -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                            <div class="p-4 rounded-2xl bg-stone-50 border border-stone-100">
                                <span class="text-[10px] font-bold text-zinc-400 uppercase tracking-wider block">Full Name</span>
                                <span class="text-sm font-black text-zinc-800 mt-1 block">{{ $user->name }}</span>
                            </div>
                            <div class="p-4 rounded-2xl bg-stone-50 border border-stone-100">
                                <span class="text-[10px] font-bold text-zinc-400 uppercase tracking-wider block">Email Address</span>
                                <span class="text-sm font-black text-zinc-800 mt-1 block truncate">{{ $user->email }}</span>
                            </div>
                            <div class="p-4 rounded-2xl bg-stone-50 border border-stone-100">
                                <span class="text-[10px] font-bold text-zinc-400 uppercase tracking-wider block">Phone Number</span>
                                <span class="text-sm font-black text-zinc-800 mt-1 block">{{ $user->phone ?? 'Not provided' }}</span>
                            </div>
                            <div class="p-4 rounded-2xl bg-stone-50 border border-stone-100">
                                <span class="text-[10px] font-bold text-zinc-400 uppercase tracking-wider block">City / State</span>
                                <span class="text-sm font-black text-zinc-800 mt-1 block">{{ $user->city ?? 'Not set' }}</span>
                            </div>
                        </div>

                        <!-- Edit Button -->
                        <div class="pt-2">
                            <button type="button" 
                                    onclick="toggleProfileEdit(true)" 
                                    class="py-3 px-8 rounded-full text-xs font-black bg-[#b4533c] hover:bg-[#923f2b] text-white shadow-md transition flex items-center gap-2">
                                <span>✏️</span> Edit Profile
                            </button>
                        </div>
                    </div>

                    <!-- 2. EDIT FORM (Shown after clicking Edit Profile) -->
                    <form id="profile-edit-form" 
                          method="POST" 
                          action="{{ route('client.profile.update') }}" 
                          class="hidden mt-6 space-y-4 bg-white p-6 sm:p-8 rounded-3xl border border-stone-200 shadow-sm">
                        @csrf
                        
                        <div class="pb-3 border-b border-stone-100 flex items-center justify-between">
                            <h3 class="text-base font-black text-zinc-900">Edit Profile Details</h3>
                            <button type="button" onclick="toggleProfileEdit(false)" class="text-xs font-bold text-zinc-400 hover:text-zinc-700">Cancel</button>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-zinc-700 mb-1.5">Full Name</label>
                            <input type="text" name="name" required value="{{ old('name', $user->name) }}" 
                                   class="w-full text-xs px-4 py-3 rounded-2xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#b4533c] bg-stone-50">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-zinc-700 mb-1.5">Email Address</label>
                            <input type="email" disabled value="{{ $user->email }}" 
                                   class="w-full text-xs px-4 py-3 rounded-2xl border border-stone-200 bg-stone-100 text-zinc-500 cursor-not-allowed">
                            <span class="text-[10px] text-zinc-400">Email address is managed by authentication provider.</span>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-zinc-700 mb-1.5">Phone Number</label>
                            <input type="tel" name="phone" required value="{{ old('phone', $user->phone) }}" 
                                   class="w-full text-xs px-4 py-3 rounded-2xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#b4533c] bg-stone-50">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-zinc-700 mb-1.5">City / State</label>
                            <input type="text" name="city" value="{{ old('city', $user->city) }}" placeholder="e.g. Austin, TX" 
                                   class="w-full text-xs px-4 py-3 rounded-2xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#b4533c] bg-stone-50">
                        </div>

                        <div class="pt-3 flex items-center gap-3">
                            <button type="submit" 
                                     class="py-3.5 px-8 rounded-full text-xs font-black bg-[#b4533c] hover:bg-[#923f2b] text-white shadow-md transition">
                                Save Profile Settings
                            </button>
                            <button type="button" 
                                    onclick="toggleProfileEdit(false)" 
                                    class="py-3.5 px-6 rounded-full text-xs font-bold bg-stone-100 hover:bg-stone-200 text-zinc-700 transition">
                                Cancel
                            </button>
                        </div>
                    </form>

                </div>

            <!-- ======================================================== -->
            <!-- TAB 6: CLIENT NOTIFICATIONS DASHBOARD                    -->
            <!-- ======================================================== -->
            @elseif (($activeTab ?? '') === 'notifications')

                @php
                    $clientNotifs = ($dbNotifications ?? collect())->values();
                @endphp

                <div class="flex items-center justify-between gap-4">
                    <a href="{{ route('client.dashboard') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-zinc-600 hover:text-[#b4533c] transition">
                        <span>&larr;</span> Back to Dashboard
                    </a>
                    <div class="flex items-center gap-3">
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-stone-200/70 text-zinc-700">
                            {{ $clientNotifs->count() }} {{ $clientNotifs->count() === 1 ? 'notification' : 'notifications' }}
                        </span>
                        <button type="button" onclick="clearAllNotifications()" class="text-xs font-bold text-zinc-500 hover:text-red-600 transition">
                            Clear Read
                        </button>
                    </div>
                </div>

                @if (!empty($latestApproved))
                    <div id="notif-banner-approved" class="p-5 rounded-3xl bg-[#f3ddd1]/65 border border-[#b4533c]/20 text-[#b4533c] flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-sm">
                        <div class="space-y-1">
                            <div class="text-xs font-black uppercase tracking-wider flex items-center gap-1.5">
                                <span>🎉</span> Adoption Request Approved
                            </div>
                            <p class="text-sm font-medium">
                                Your adoption application for <strong>{{ $latestApproved->dog->name }}</strong> has been approved. Complete payment in My Applications to finalize handover.
                            </p>
                        </div>
                        <a href="{{ route('client.adoption') }}" class="px-5 py-2.5 rounded-full text-xs font-bold bg-[#b4533c] hover:bg-[#923f2b] text-white shrink-0 transition">
                            Go to Payment &rarr;
                        </a>
                    </div>
                @endif

                <div id="notifications-list" class="space-y-3">
                    @forelse ($clientNotifs as $notif)
                        @php
                            $dogImg = $notif->dog?->image ?? '/images/auth-dog-side.jpg';
                            $isDogAlert = $notif->type === 'dog_available';
                            $pillClass = $isDogAlert ? 'bg-[#b4533c]/10 text-[#b4533c]' : 'bg-[#f3ddd1] text-zinc-900';
                            $pillText = $isDogAlert ? 'New Dog' : 'Application Update';
                        @endphp
                        <div id="notif-item-{{ $notif->id }}" class="bg-white rounded-3xl p-5 border border-stone-200/90 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-center gap-4 min-w-0">
                                <img src="{{ $dogImg }}"
                                     alt="{{ $notif->dog?->name ?? 'Dog' }}"
                                     class="w-14 h-14 rounded-2xl object-cover border border-stone-200 shrink-0">
                                <div class="min-w-0 space-y-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-sm font-black text-zinc-900 truncate">{{ $notif->title }}</span>
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $pillClass }}">
                                            {{ $pillText }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-zinc-600">{{ $notif->message }}</p>
                                    <div class="text-[11px] text-zinc-400">
                                        {{ $notif->created_at?->diffForHumans() }} ({{ $notif->created_at?->format('M d, Y · h:i A') }})
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center gap-2.5 shrink-0">
                                @if ($notif->link_url)
                                    <a href="{{ $notif->link_url }}" class="px-4 py-2 rounded-full text-xs font-bold bg-[#fbf7f0] hover:bg-[#f3ddd1]/60 text-zinc-900 border border-stone-200 transition">
                                        {{ $isDogAlert ? 'View & Adopt' : 'View Application' }}
                                    </a>
                                @endif
                                <button type="button"
                                        onclick="dismissNotification({{ $notif->id }})"
                                        class="w-8 h-8 rounded-full bg-stone-100 hover:bg-red-50 text-zinc-500 hover:text-red-600 font-bold flex items-center justify-center transition"
                                        title="Dismiss notification">
                                    &times;
                                </button>
                            </div>
                        </div>
                    @empty
                        <div id="notif-empty" class="bg-white rounded-3xl p-10 text-center border border-stone-200 shadow-sm space-y-3">
                            <div class="text-3xl">🔔</div>
                            <h3 class="text-base font-bold text-zinc-900">No unread notifications</h3>
                            <p class="text-xs text-zinc-500">Newly added dogs and adoption updates from the database will appear here automatically.</p>
                            <a href="{{ route('client.dogs') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-xs font-bold bg-[#b4533c] hover:bg-[#923f2b] text-white transition">
                                Browse Dogs &rarr;
                            </a>
                        </div>
                    @endforelse
                </div>

            @endif

        </main>

    </div>

    <!-- ADOPT APPLICATION MODAL (Brand App Green Button, Never Orange) -->
    <div id="adopt-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
        <div class="bg-white rounded-3xl max-w-lg w-full p-7 shadow-2xl relative max-h-[90vh] overflow-y-auto">
            <button onclick="document.getElementById('adopt-modal').classList.add('hidden')" class="absolute top-5 right-5 text-zinc-400 hover:text-zinc-600 text-xl font-bold p-1">&times;</button>
            
            <div class="flex items-center gap-4 mb-6">
                <img id="modal-dog-img" src="" alt="Dog" class="w-16 h-16 rounded-2xl object-cover shadow-sm">
                <div>
                    <h3 class="text-2xl font-black text-zinc-900" id="modal-dog-name">Adopt Dog</h3>
                    <p class="text-xs text-zinc-500" id="modal-dog-details">Breed • Age</p>
                </div>
            </div>

            <form method="POST" action="{{ route('adopt.submit') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="dog_id" id="modal-dog-id" value="">

                <div>
                    <label class="block text-xs font-bold text-zinc-700 mb-1">Your Full Name</label>
                    <input type="text" name="applicant_name" required value="{{ $user->name }}" 
                           class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-zinc-700 mb-1">Email</label>
                        <input type="email" name="applicant_email" required value="{{ $user->email }}" 
                               class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-zinc-700 mb-1">Phone</label>
                        <input type="tel" name="applicant_phone" required value="{{ $user->phone }}" 
                               class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-zinc-700 mb-1">Home Environment</label>
                    <select name="home_environment" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#b4533c] bg-white">
                        <option value="House with Secure Fenced Yard">House with Secure Fenced Yard</option>
                        <option value="Apartment (Close to Parks / Trails)">Apartment (Close to Parks / Trails)</option>
                        <option value="Farm / Rural Acreage">Farm / Rural Acreage</option>
                        <option value="Townhouse with Patio">Townhouse with Patio</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-zinc-700 mb-1">Care Plan & Routine</label>
                    <textarea name="care_plan" rows="3" required placeholder="Describe your experience with dogs and daily schedule..." 
                              class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#b4533c]"></textarea>
                </div>
                <button type="submit" class="w-full py-3.5 rounded-full text-xs font-black bg-[#b4533c] hover:bg-[#923f2b] text-white shadow-md transition">
                    Submit Adoption Application
                </button>
            </form>
        </div>
    </div>

    <!-- LEAFLET JS FOR MAP IF MAP TAB IS ACTIVE -->
    @if (($activeTab ?? '') === 'map')
        <script src="{{ asset('vendor/leaflet/leaflet.js') }}"></script>
        <script>
            let mapDogs = @json($dogs ?? []);
            let leafletMap = null;
            let clientMarkersLayer = null;
            let activeDogMarkers = [];
            let clientMapBounds = null;

            const dogPinIcon = L.divIcon({
                html: '<div style="background-color: #b4533c; color: white; border-radius: 50%; width: 34px; height: 34px; display: flex; align-items: center; justify-content: center; font-size: 16px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.3); border: 2px solid #f3ddd1;">🐶</div>',
                className: 'custom-dog-marker',
                iconSize: [34, 34],
                iconAnchor: [17, 17]
            });

            function escapeClientMapText(value) {
                return String(value ?? '').replace(/[&<>"']/g, function(ch) {
                    return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[ch];
                });
            }

            function formatClientDogPlace(dog) {
                return [dog.address, dog.city, dog.country]
                    .map(v => String(v || '').trim())
                    .filter(Boolean)
                    .join(', ') || 'Sanctuary Location';
            }

            function matchesClientMapQuery(dog, query) {
                if (!query) return true;
                const place = formatClientDogPlace(dog).toLowerCase();
                return (dog.name && dog.name.toLowerCase().includes(query)) ||
                    (dog.breed && dog.breed.toLowerCase().includes(query)) ||
                    place.includes(query);
            }

            function renderClientMapMarkers(dogsList, fitView = false) {
                if (!leafletMap || !clientMarkersLayer) return;
                clientMarkersLayer.clearLayers();
                activeDogMarkers = [];

                const seenCoords = {};
                const points = [];
                const query = (document.getElementById('map-search-input')?.value || '').toLowerCase().trim();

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

                        const marker = L.marker([lat, lng], { icon: dogPinIcon });
                        const placeText = formatClientDogPlace(dog);
                        const safeDirections = encodeURIComponent(placeText);
                        const statusLabel = dog.status === 'pending' ? 'Pending Adoption' : 'Available Now';
                        marker.bindPopup(`
                            <div style="font-family: sans-serif; width: 205px;">
                                <img src="${dog.image || '/images/auth-dog-side.jpg'}" style="width: 100%; height: 105px; object-fit: cover; border-radius: 8px;" />
                                <div style="font-weight: 800; font-size: 14px; margin-top: 6px; color: #b4533c;">${escapeClientMapText(dog.name)}</div>
                                <div style="font-size: 11px; color: #b4533c; font-weight: 700;">${escapeClientMapText(dog.breed)} • ${statusLabel}</div>
                                <div style="font-size: 11px; color: #444; margin-top: 2px;">📍 ${escapeClientMapText(placeText)}</div>
                                <div style="display: flex; gap: 4px; margin-top: 6px;">
                                    <a href="https://www.google.com/maps/search/?api=1&query=${safeDirections}" target="_blank" style="flex: 1; text-align: center; padding: 6px; background: #fbf7f0; color: #b4533c; border: 1px solid #ddd; border-radius: 6px; font-size: 10px; font-weight: 700; text-decoration: none;">Directions</a>
                                    <a href="/adopt/${dog.id}" style="flex: 1; text-align: center; padding: 6px; background: #b4533c; color: white; border-radius: 6px; font-size: 10px; font-weight: 700; text-decoration: none;">Adopt</a>
                                </div>
                            </div>
                        `);

                        const matches = matchesClientMapQuery(dog, query);

                        if (matches) {
                            marker.addTo(clientMarkersLayer);
                        }
                        activeDogMarkers.push({ dog, marker });
                        points.push([lat, lng]);
                    }
                });

                clientMapBounds = points.length ? L.latLngBounds(points) : null;
                if (fitView && clientMapBounds) {
                    leafletMap.fitBounds(clientMapBounds, { padding: [45, 45], maxZoom: 12 });
                }
            }

            async function syncClientMapDogs() {
                try {
                    const res = await fetch(@json(route('dogs.map-feed')), { headers: { 'Accept': 'application/json' } });
                    if (!res.ok) return;
                    const payload = await res.json();
                    if (Array.isArray(payload.dogs)) {
                        mapDogs = payload.dogs;
                        renderClientMapMarkers(mapDogs, false);
                    }
                } catch (e) {}
            }

            function locateNearMeClientMap() {
                if (!navigator.geolocation || !leafletMap) return;
                navigator.geolocation.getCurrentPosition(function(pos) {
                    const { latitude, longitude } = pos.coords;
                    leafletMap.flyTo([latitude, longitude], 10, { duration: 1.2 });
                    L.circleMarker([latitude, longitude], {
                        radius: 8,
                        color: '#b4533c',
                        fillColor: '#f3ddd1',
                        fillOpacity: 0.9,
                        weight: 3
                    }).addTo(leafletMap).bindPopup('<strong>Your Current Location</strong>').openPopup();
                });
            }

            document.addEventListener('DOMContentLoaded', function() {
                leafletMap = L.map('client-map').setView([4.0511, 9.7679], 5);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap'
                }).addTo(leafletMap);

                clientMarkersLayer = L.layerGroup().addTo(leafletMap);
                renderClientMapMarkers(mapDogs, true);
            });

            // Live filter on map pins by search input under text on the right
            function filterMapDogs(query) {
                const q = (query || '').toLowerCase().trim();
                let firstMatchMarker = null;

                activeDogMarkers.forEach(({ dog, marker }) => {
                    const match = matchesClientMapQuery(dog, q);

                    if (match) {
                        if (!clientMarkersLayer.hasLayer(marker)) {
                            marker.addTo(clientMarkersLayer);
                        }
                        if (!firstMatchMarker && q) {
                            firstMatchMarker = marker;
                        }
                    } else {
                        if (clientMarkersLayer.hasLayer(marker)) {
                            clientMarkersLayer.removeLayer(marker);
                        }
                    }
                });

                if (firstMatchMarker && leafletMap) {
                    leafletMap.flyTo(firstMatchMarker.getLatLng(), 9, { duration: 1 });
                    firstMatchMarker.openPopup();
                } else if (!q && clientMapBounds && leafletMap) {
                    leafletMap.fitBounds(clientMapBounds, { padding: [45, 45], maxZoom: 12 });
                }
            }
        </script>
    @endif

    @include('partials.dog-detail-modal', ['modalMode' => 'client'])

    <script>
        const clientDogsList = @json($dogs ?? []);
        const clientDogsById = {};
        clientDogsList.forEach(d => { clientDogsById[d.id] = d; });

        const clientAppsList = @json(($applications ?? collect())->values());
        const clientAppsById = {};
        clientAppsList.forEach(a => { clientAppsById[a.id] = a; });

        const PAYMENT_METHOD_INPUTS = {
            'PayPal': { label: 'Your PayPal Email (Optional)', placeholder: 'you@example.com' },
            'Apple Pay': { label: 'Your Apple Pay Email or Phone (Optional)', placeholder: 'appleid@icloud.com' },
            'Chime': { label: 'Your Chime $ChimeSign or Email (Optional)', placeholder: '$YourChimeSign or email' },
            'Cash App': { label: 'Your Cash App $Cashtag (Optional)', placeholder: '$YourCashtag' }
        };

        function selectPaymentMethod(method) {
            const active = PAYMENT_METHOD_INPUTS[method] ? method : 'PayPal';
            document.getElementById('pay-method-input').value = active;

            document.querySelectorAll('[data-payment-card]').forEach(card => {
                const isSelected = card.getAttribute('data-payment-card') === active;
                card.className = isSelected
                    ? 'w-full p-3.5 rounded-2xl border-2 border-[#b4533c] bg-[#f3ddd1]/25 flex items-center justify-between text-left transition cursor-pointer'
                    : 'w-full p-3.5 rounded-2xl border border-stone-200 bg-white hover:border-stone-300 flex items-center justify-between text-left transition cursor-pointer';
                const badge = card.querySelector('[data-payment-badge]');
                if (badge) {
                    badge.classList.toggle('hidden', !isSelected);
                }
            });

            const meta = PAYMENT_METHOD_INPUTS[active];
            const labelEl = document.getElementById('pay-ref-label');
            const inputEl = document.getElementById('pay-ref');
            if (labelEl) labelEl.textContent = meta.label;
            if (inputEl) inputEl.placeholder = meta.placeholder;
        }

        function openPaymentModal(appId) {
            const app = clientAppsById[appId];
            if (!app) return;
            const dog = app.dog || {};
            const fee = Number(dog.adoption_fee ?? 250);
            const appCode = `APP-${String(app.id).padStart(4, '0')}`;
            const dogCode = dog.id ? `DOG-${String(dog.id).padStart(4, '0')}` : 'DOG-0000';

            document.getElementById('pay-dog-img').src = dog.image || '/images/auth-dog-side.jpg';
            document.getElementById('pay-dog-name').textContent = dog.name || 'Dog';
            document.getElementById('pay-dog-meta').textContent = `${dog.breed || ''} · ${dogCode}`;
            document.getElementById('pay-app-code').textContent = `Application ${appCode}`;
            document.getElementById('pay-fee-row').textContent = `$${fee.toLocaleString()}`;
            document.getElementById('pay-amount-label').textContent = `$${fee.toLocaleString()}`;
            document.getElementById('pay-submit-btn').textContent = `Request Payment Account ($${fee.toLocaleString()})`;
            document.getElementById('client-payment-form').action = `/adoption/applications/${app.id}/pay`;
            selectPaymentMethod('PayPal');
            const payModal = document.getElementById('client-payment-modal');
            window.retranslateElement?.(payModal);
            payModal.classList.remove('hidden');
        }

        function openClientAppDetailsModal(appId) {
            const app = clientAppsById[appId];
            if (!app) return;
            const dog = app.dog || {};
            const fee = Number(dog.adoption_fee ?? 250);
            const appCode = `APP-${String(app.id).padStart(4, '0')}`;
            const yesNo = v => (v ? 'Yes' : 'No');

            document.getElementById('cad-reference').textContent = `Reference: ${appCode}`;
            const pill = document.getElementById('cad-status-pill');
            const labelMap = { approved: 'Approved', under_review: 'Under Review', rejected: 'Rejected', declined: 'Rejected', completed: 'Completed', pending: 'Pending' };
            pill.textContent = labelMap[app.status] || 'Pending';

            const submittedDate = (app.submitted_at || app.created_at || '').slice(0, 10);
            document.getElementById('cad-body').innerHTML = `
                <div class="space-y-3">
                    <div class="font-bold text-zinc-900">Dog Information</div>
                    <div class="flex items-center gap-4 p-4 rounded-2xl bg-stone-50 border border-stone-200">
                        <img src="${dog.image || '/images/auth-dog-side.jpg'}" alt="${dog.name || 'Dog'}" class="w-16 h-16 rounded-2xl object-cover border border-stone-200 shrink-0">
                        <div>
                            <div class="font-black text-base text-zinc-900">${dog.name || 'Dog'}</div>
                            <div class="text-xs text-zinc-500"><span>${dog.breed || ''}</span> · <span>${dog.age || ''}</span></div>
                            <div class="font-black text-sm text-zinc-900 mt-1">${fee > 0 ? `$${fee.toLocaleString()}` : 'Free'}</div>
                        </div>
                    </div>
                </div>

                <div class="space-y-2">
                    <div class="font-bold text-zinc-900">Personal Information</div>
                    <div class="divide-y divide-stone-100 border-t border-b border-stone-200 text-xs sm:text-sm">
                        <div class="py-2.5 flex justify-between gap-4"><span class="text-zinc-500">Full name</span><span class="font-semibold text-zinc-900">${app.full_name || app.applicant_name || '—'}</span></div>
                        <div class="py-2.5 flex justify-between gap-4"><span class="text-zinc-500">Email</span><span class="font-semibold text-zinc-900">${app.email || app.applicant_email || '—'}</span></div>
                        <div class="py-2.5 flex justify-between gap-4"><span class="text-zinc-500">Phone</span><span class="font-semibold text-zinc-900">${app.phone || app.applicant_phone || '—'}</span></div>
                        <div class="py-2.5 flex justify-between gap-4"><span class="text-zinc-500">Age</span><span class="font-semibold text-zinc-900">${app.age ? `${app.age} years` : '—'}</span></div>
                        <div class="py-2.5 flex justify-between gap-4"><span class="text-zinc-500">City</span><span class="font-semibold text-zinc-900">${app.city || '—'}</span></div>
                        <div class="py-2.5 flex justify-between gap-4"><span class="text-zinc-500">Emergency contact</span><span class="font-semibold text-zinc-900 text-right">${app.emergency_contact || '—'}</span></div>
                    </div>
                </div>

                <div class="space-y-2">
                    <div class="font-bold text-zinc-900">Living Environment</div>
                    <div class="divide-y divide-stone-100 border-t border-b border-stone-200 text-xs sm:text-sm">
                        <div class="py-2.5 flex justify-between gap-4"><span class="text-zinc-500">Home type</span><span class="font-semibold text-zinc-900">${app.accommodation_type || app.home_environment || '—'}</span></div>
                        <div class="py-2.5 flex justify-between gap-4"><span class="text-zinc-500">Outdoor space</span><span class="font-semibold text-zinc-900">${yesNo(app.has_outdoor_space)}</span></div>
                        <div class="py-2.5 flex justify-between gap-4"><span class="text-zinc-500">Other pets</span><span class="font-semibold text-zinc-900">${yesNo(app.has_other_pets)}</span></div>
                        <div class="py-2.5 flex justify-between gap-4"><span class="text-zinc-500">Owned dog before</span><span class="font-semibold text-zinc-900">${yesNo(app.previous_dog_experience)}</span></div>
                        <div class="py-2.5 flex justify-between gap-4"><span class="text-zinc-500">Hours alone daily</span><span class="font-semibold text-zinc-900">${app.dog_alone_hours || '—'}</span></div>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <div class="font-bold text-zinc-900">Reason for Adoption</div>
                    <p class="text-xs sm:text-sm text-zinc-600 leading-relaxed">${app.adoption_reason || app.care_plan || '—'}</p>
                </div>

                <div class="flex justify-between items-center text-xs pt-2 border-t border-stone-100">
                    <span class="text-zinc-500">Submitted on</span>
                    <span class="font-bold text-zinc-900">${submittedDate}</span>
                </div>

                <div class="p-4 rounded-2xl bg-stone-50 border border-stone-200 text-xs space-y-1">
                    <div class="font-bold text-zinc-900">⏱ Application status: ${labelMap[app.status] || 'Pending'}</div>
                    <p class="text-zinc-500">Your application has been recorded. Our team updates this status as review, payment, and handover progress.</p>
                </div>
            `;
            const appDetailsModal = document.getElementById('client-app-details-modal');
            window.retranslateElement?.(appDetailsModal);
            appDetailsModal.classList.remove('hidden');
        }

        function openClientReceiptModal(appId) {
            const app = clientAppsById[appId];
            if (!app || !app.payment) return;
            const dog = app.dog || {};
            const p = app.payment;
            document.getElementById('receipt-body').innerHTML = `
                <div class="flex justify-between"><span class="text-zinc-500">Reference:</span><strong data-no-translate>${p.transaction_reference || '—'}</strong></div>
                <div class="flex justify-between"><span class="text-zinc-500">Application:</span><strong data-no-translate>APP-${String(app.id).padStart(4, '0')}</strong></div>
                <div class="flex justify-between"><span class="text-zinc-500">Dog:</span><strong data-no-translate>${dog.name || 'Dog'}</strong></div>
                <div class="flex justify-between"><span class="text-zinc-500">Method:</span><strong data-no-translate>${p.payment_method}</strong></div>
                <div class="flex justify-between"><span class="text-zinc-500">Amount Paid:</span><strong class="text-[#b4533c]" data-no-translate>$${Number(p.amount).toLocaleString()}</strong></div>
            `;
            const receiptModal = document.getElementById('client-receipt-modal');
            window.retranslateElement?.(receiptModal);
            receiptModal.classList.remove('hidden');
        }

        function openClientFeedbackModal(appId) {
            const app = clientAppsById[appId];
            if (!app) return;
            const dog = app.dog || {};
            const appCode = `APP-${String(app.id).padStart(4, '0')}`;
            const dogCode = dog.id ? `DOG-${String(dog.id).padStart(4, '0')}` : 'DOG-0000';
            const feedback = app.rejection_reason || app.provider_notes || `Thank you for your interest in adopting ${dog.name || 'this dog'}. Unfortunately, we cannot approve your application at this time.`;
            const reviewedDate = (app.updated_at || app.created_at || '').slice(0, 10);

            document.getElementById('cfb-body').innerHTML = `
                <div class="flex items-center gap-4 p-4 rounded-2xl bg-stone-50 border border-stone-200">
                    <img src="${dog.image || '/images/auth-dog-side.jpg'}" alt="${dog.name || 'Dog'}" class="w-16 h-16 rounded-2xl object-cover border border-stone-200 shrink-0">
                    <div>
                        <div class="font-black text-base text-zinc-900">${dog.name || 'Dog'}</div>
                        <div class="text-xs text-zinc-500">${dog.breed || ''} · ${dogCode}</div>
                        <div class="text-xs text-zinc-400">${appCode}</div>
                    </div>
                </div>

                <div class="space-y-2">
                    <div class="text-xs font-bold uppercase tracking-wider text-zinc-500">Provider's Decision</div>
                    <div class="text-base font-black text-red-600">Application Not Approved</div>
                    <div class="p-4 rounded-2xl bg-stone-50 border border-stone-200 space-y-1.5">
                        <div class="text-xs font-bold text-zinc-800">💬 Feedback from the provider</div>
                        <p class="text-xs sm:text-sm text-zinc-700 leading-relaxed">${feedback}</p>
                    </div>
                    <div class="flex justify-between text-xs text-zinc-500 pt-1">
                        <span>Reviewed on</span><strong class="text-zinc-900">${reviewedDate}</strong>
                    </div>
                    <div class="flex justify-between text-xs text-zinc-500">
                        <span>Reviewed by</span><strong class="text-zinc-900">Dog Provider</strong>
                    </div>
                </div>

                <div class="space-y-1.5 text-xs text-zinc-600 border-t border-stone-200 pt-4">
                    <div class="font-bold text-zinc-900 text-sm mb-1">What can you do next?</div>
                    <div>• Contact the adoption team for clarification.</div>
                    <div>• Explore other dogs that may suit your circumstances.</div>
                </div>
            `;
            const feedbackModal = document.getElementById('client-feedback-modal');
            window.retranslateElement?.(feedbackModal);
            feedbackModal.classList.remove('hidden');
        }

        const appliedDogIdsSet = new Set(@json($appliedDogIds ?? []));

        function openClientDogDetail(dogId) {
            const dog = clientDogsById[dogId];
            if (!dog) return;
            populateDogDetailModal(dog);
            const adoptBtn = document.getElementById('detail-adopt-btn');
            if (adoptBtn) {
                if ((dog.status || 'available') === 'available') {
                    adoptBtn.disabled = false;
                    adoptBtn.textContent = 'Adopt Me';
                    adoptBtn.className = 'px-6 py-2.5 rounded-xl text-xs font-bold bg-[#b4533c] hover:bg-[#923f2b] text-white shadow-xs transition';
                    adoptBtn.onclick = function() {
                        closeDogDetailModal();
                        window.location.href = `/adopt/${dog.id}`;
                    };
                } else {
                    adoptBtn.disabled = true;
                    adoptBtn.textContent = dog.status === 'pending' ? 'Pending Match' : 'Rehomed';
                    adoptBtn.className = 'px-6 py-2.5 rounded-xl text-xs font-bold bg-stone-200 text-zinc-500 cursor-not-allowed';
                    adoptBtn.onclick = null;
                }
            }
            const dogModal = document.getElementById('dog-detail-modal');
            window.retranslateElement?.(dogModal);
            dogModal.classList.remove('hidden');
        }

        let activeClientDogCategory = @json($category ?? 'all');
        let clientDogPage = 1;
        const clientDogPageSize = 12;

        function escapeClientHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function filterClientDogs(category) {
            activeClientDogCategory = category;
            clientDogPage = 1;
            document.querySelectorAll('.client-dog-filter-btn').forEach(btn => {
                if (btn.getAttribute('data-filter') === category) {
                    btn.className = 'client-dog-filter-btn px-4 py-1.5 rounded-full text-xs font-bold transition bg-[#b4533c] text-white shadow-sm';
                } else {
                    btn.className = 'client-dog-filter-btn px-4 py-1.5 rounded-full text-xs font-bold transition bg-white text-zinc-700 border border-stone-300 hover:bg-[#f3ddd1]/55';
                }
            });
            applyClientDogFilters();
        }

        function changeClientDogPage(delta) {
            clientDogPage = Math.max(1, clientDogPage + delta);
            applyClientDogFilters(false);
            window.scrollTo({ top: 0, behavior: 'instant' });
        }

        function renderClientDogCardHtml(dog) {
            const img = escapeClientHtml(dog.image || '/images/auth-dog-side.jpg');
            const name = escapeClientHtml(dog.name);
            const breed = escapeClientHtml(dog.breed);
            const gender = escapeClientHtml(dog.gender || 'Male');
            const age = escapeClientHtml(dog.age || '');
            const city = escapeClientHtml([dog.city, dog.country].filter(Boolean).join(', '));
            const status = dog.status || 'available';
            const statusLabel = status === 'pending' ? 'Pending Match' : (status === 'rehomed' ? 'Rehomed' : 'Available');
            const statusBadgeClass = status === 'pending'
                ? 'bg-[#f3ddd1] text-zinc-900'
                : (status === 'rehomed' ? 'bg-zinc-900/90 text-white' : 'bg-white/95 text-[#b4533c]');
            const appliedBadge = appliedDogIdsSet.has(dog.id)
                ? '<span class="absolute top-3 left-3 px-3 py-1 rounded-full text-[11px] font-black bg-[#b4533c] text-white shadow">Applied</span>'
                : '';
            const rightAction = status === 'available'
                ? `<a href="/adopt/${dog.id}" class="py-3 px-4 rounded-xl text-sm font-bold bg-[#b4533c] hover:bg-[#923f2b] text-white shadow-xs transition text-center">Adopt Me</a>`
                : `<span class="py-3 px-4 rounded-xl text-sm font-bold bg-stone-100 text-zinc-400 border border-stone-200 text-center cursor-not-allowed">${statusLabel}</span>`;

            return `
                <div class="client-dog-card bg-white rounded-3xl overflow-hidden border border-stone-200 shadow-sm hover:shadow-xl hover:border-[#b4533c]/50 transition-all flex flex-col justify-between group">
                    <div>
                        <div class="relative overflow-hidden h-60 bg-stone-100">
                            <img src="${img}" alt="${name}" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            <span class="absolute top-3 right-3 px-3 py-1 rounded-full text-[11px] font-black shadow ${statusBadgeClass}">${statusLabel}</span>
                            ${appliedBadge}
                        </div>
                        <div class="p-6 sm:p-7 space-y-2.5 text-sm">
                            <h3 class="text-2xl font-black text-zinc-900 mb-1 truncate">${name}</h3>
                            <div><span class="font-bold text-zinc-800">Breed:</span> <span class="text-zinc-600">${breed}</span></div>
                            <div><span class="font-bold text-zinc-800">Gender:</span> <span class="text-zinc-600">${gender}</span></div>
                            <div><span class="font-bold text-zinc-800">Age:</span> <span class="text-zinc-600">${age}</span></div>
                            <div><span class="font-bold text-zinc-800">Location:</span> <span class="text-zinc-600">${city}</span></div>
                        </div>
                    </div>
                    <div class="px-6 sm:px-7 pb-6 pt-1 grid grid-cols-2 gap-3">
                        <button type="button" onclick="openClientDogDetail(${dog.id})" class="py-3 px-4 rounded-xl text-sm font-bold bg-stone-100 hover:bg-slate-200 text-zinc-800 border border-stone-200 transition">View More</button>
                        ${rightAction}
                    </div>
                </div>
            `;
        }

        function applyClientDogFilters(resetPage = true) {
            const grid = document.getElementById('client-dogs-grid');
            if (!grid) return;
            if (resetPage) clientDogPage = 1;

            const q = (document.getElementById('client-dog-search')?.value || '').toLowerCase().trim();
            const filtered = clientDogsList.filter(dog => {
                const status = dog.status || 'available';
                const cat = dog.category || '';
                const haystack = `${dog.name || ''} ${dog.breed || ''} ${dog.city || ''} ${dog.country || ''} ${dog.provider_name || ''} ${dog.color || ''} ${dog.description || ''}`.toLowerCase();
                const matchesFilter = activeClientDogCategory === 'all'
                    || (activeClientDogCategory === 'available' && status === 'available')
                    || (activeClientDogCategory !== 'available' && cat === activeClientDogCategory);
                return matchesFilter && (!q || haystack.includes(q));
            });

            const total = filtered.length;
            const totalPages = Math.max(1, Math.ceil(total / clientDogPageSize));
            if (clientDogPage > totalPages) clientDogPage = totalPages;
            const start = (clientDogPage - 1) * clientDogPageSize;
            const pageItems = filtered.slice(start, start + clientDogPageSize);

            const countLabel = document.getElementById('client-dogs-count-label');
            if (countLabel) {
                countLabel.textContent = total === 0 ? '0 dogs' : `Showing ${start + 1}-${start + pageItems.length} of ${total} dogs`;
            }

            const emptyEl = document.getElementById('client-dog-empty');
            const pagination = document.getElementById('client-dogs-pagination');

            if (total === 0) {
                grid.innerHTML = '';
                emptyEl?.classList.remove('hidden');
                if (pagination) pagination.innerHTML = '';
                return;
            }

            emptyEl?.classList.add('hidden');
            grid.innerHTML = pageItems.map(renderClientDogCardHtml).join('');

            if (pagination) {
                pagination.innerHTML = totalPages > 1
                    ? `
                        <button type="button" onclick="changeClientDogPage(-1)" ${clientDogPage <= 1 ? 'disabled' : ''} class="px-4 py-2 rounded-full text-xs font-bold border border-stone-200 bg-white disabled:opacity-40 hover:bg-stone-50 transition">&larr; Previous</button>
                        <span class="text-xs font-bold text-zinc-500">Page ${clientDogPage} of ${totalPages}</span>
                        <button type="button" onclick="changeClientDogPage(1)" ${clientDogPage >= totalPages ? 'disabled' : ''} class="px-4 py-2 rounded-full text-xs font-bold border border-stone-200 bg-white disabled:opacity-40 hover:bg-stone-50 transition">Next &rarr;</button>
                    `
                    : '';
            }
        }

        // Responsive Mobile Sidebar Drawer Toggle
        function toggleDashboardSidebar() {
            const sidebar = document.getElementById('dashboard-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            if (sidebar && backdrop) {
                sidebar.classList.toggle('-translate-x-full');
                backdrop.classList.toggle('hidden');
            }
        }

        // Modal Handlers
        function openAdoptModal(dogId, name, breed, age, imgUrl) {
            document.getElementById('modal-dog-id').value = dogId || '';
            document.getElementById('modal-dog-name').textContent = `Adopt ${name}`;
            document.getElementById('modal-dog-details').textContent = `${breed} • ${age}`;
            document.getElementById('modal-dog-img').src = imgUrl || '/images/auth-dog-side.jpg';
            document.getElementById('adopt-modal').classList.remove('hidden');
        }

        // Profile Edit Toggle (View Details Card vs Edit Form)
        function toggleProfileEdit(showEdit) {
            const viewCard = document.getElementById('profile-view-card');
            const editForm = document.getElementById('profile-edit-form');
            if (viewCard && editForm) {
                viewCard.classList.toggle('hidden', showEdit);
                editForm.classList.toggle('hidden', !showEdit);
            }
        }

        // Database-backed Notification Management
        const clientNotifCsrf = @json(csrf_token());

        async function deleteClientApplicationInstant(appId, actionUrl) {
            const card = document.querySelector(`[data-client-app-card="${appId}"]`);
            const parent = card ? card.parentNode : null;
            const nextSibling = card ? card.nextSibling : null;
            if (card) {
                card.remove();
            }

            try {
                const res = await fetch(actionUrl, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': clientNotifCsrf,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    keepalive: true,
                });
                if (!res.ok) {
                    throw new Error('Delete application failed');
                }
            } catch (e) {
                if (card && parent) {
                    parent.insertBefore(card, nextSibling);
                }
            }
        }

        function updateNotifBadge(count) {
            const badge = document.getElementById('notif-badge');
            if (!badge) return;
            const n = Number(count || 0);
            if (n <= 0) {
                badge.classList.add('hidden');
            } else {
                badge.textContent = n;
                badge.classList.remove('hidden');
            }
        }

        async function dismissNotification(id) {
            const item = document.getElementById(`notif-item-${id}`);
            if (item) {
                item.remove();
            }
            try {
                const res = await fetch(`/notifications/${id}/read`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': clientNotifCsrf, 'Accept': 'application/json' }
                });
                if (res.ok) {
                    const data = await res.json();
                    updateNotifBadge(data.unread_count);
                }
            } catch (e) {}
        }

        async function clearAllNotifications() {
            const list = document.getElementById('notifications-list');
            if (list) {
                list.innerHTML = '<p class="text-zinc-500 text-center py-6 text-xs">All notifications marked as read in the database.</p>';
            }
            const banner = document.getElementById('notif-banner-approved');
            if (banner) {
                banner.remove();
            }
            try {
                await fetch(@json(route('notifications.read-all')), {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': clientNotifCsrf, 'Accept': 'application/json' }
                });
                updateNotifBadge(0);
            } catch (e) {}
        }

        async function pollClientUnreadNotifications() {
            try {
                const res = await fetch(@json(route('notifications.unread-count')), { headers: { 'Accept': 'application/json' } });
                if (res.ok) {
                    const data = await res.json();
                    updateNotifBadge(data.unread_count);
                }
            } catch (e) {}
        }

        // Initialize state on page load: search filter & clean top scroll
        document.addEventListener('DOMContentLoaded', function() {

            // Default to showing all dogs unless explicit URL params were provided
            const clientSearchEl = document.getElementById('client-dog-search');
            if (clientSearchEl) {
                sessionStorage.removeItem('client_dog_search');
                sessionStorage.removeItem('client_dog_category');
                const urlParams = new URLSearchParams(window.location.search);
                const paramCat = urlParams.get('category');
                const initialSearch = (clientSearchEl.value || '').trim();
                if (paramCat && ['available', 'puppy', 'young', 'adult'].includes(paramCat)) {
                    filterClientDogs(paramCat);
                } else if (initialSearch !== '') {
                    applyClientDogFilters(true);
                } else {
                    // Server already rendered page 1; only update the count label & pagination without rebuilding cards
                    const total = clientDogsList.length;
                    const shown = Math.min(total, clientDogPageSize);
                    const totalPages = Math.max(1, Math.ceil(total / clientDogPageSize));
                    const countLabel = document.getElementById('client-dogs-count-label');
                    if (countLabel) {
                        countLabel.textContent = total === 0 ? '0 dogs' : `Showing 1-${shown} of ${total} dogs`;
                        window.retranslateElement?.(countLabel);
                    }
                    const pagination = document.getElementById('client-dogs-pagination');
                    if (pagination && totalPages > 1) {
                        pagination.innerHTML = `
                            <button type="button" onclick="changeClientDogPage(-1)" disabled class="px-4 py-2 rounded-full text-xs font-bold border border-stone-200 bg-white disabled:opacity-40 hover:bg-stone-50 transition">&larr; Previous</button>
                            <span class="text-xs font-bold text-zinc-500">Page 1 of ${totalPages}</span>
                            <button type="button" onclick="changeClientDogPage(1)" class="px-4 py-2 rounded-full text-xs font-bold border border-stone-200 bg-white disabled:opacity-40 hover:bg-stone-50 transition">Next &rarr;</button>
                        `;
                        window.retranslateElement?.(pagination);
                    }
                }
            }

            // Always open cleanly at the top
            window.scrollTo({ top: 0, behavior: 'instant' });
        });

        window.addEventListener('pageshow', function() {
            window.scrollTo({ top: 0, behavior: 'instant' });
        });

        document.addEventListener('prerenderingchange', function() {
            window.scrollTo({ top: 0, behavior: 'instant' });
            if (typeof leafletMap !== 'undefined' && leafletMap) {
                setTimeout(function() { leafletMap.invalidateSize(); }, 60);
            }
        });
    </script>

    <!-- Payment Screenshot Lightbox Modal -->
    <div id="payment-proof-lightbox"
         onclick="if (event.target === this) closePaymentProofLightbox();"
         class="hidden fixed inset-0 z-[80] bg-black/80 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="relative max-w-lg w-full bg-white rounded-3xl overflow-hidden shadow-2xl">
            <div class="flex items-center justify-between px-5 py-3.5 border-b border-stone-200">
                <span class="text-xs font-black text-zinc-900">Payment Screenshot</span>
                <button type="button" onclick="closePaymentProofLightbox()" class="w-8 h-8 rounded-full bg-stone-100 hover:bg-stone-200 text-zinc-700 font-bold text-sm flex items-center justify-center cursor-pointer">&times;</button>
            </div>
            <div class="p-3 bg-stone-50 flex items-center justify-center max-h-[75vh] overflow-auto">
                <img id="payment-proof-lightbox-img" src="" alt="Payment proof screenshot" class="max-w-full max-h-[70vh] rounded-2xl object-contain">
            </div>
        </div>
    </div>

    <script>
        const paymentProofPromises = new WeakMap();

        function compressPaymentScreenshotFile(file) {
            return new Promise((resolve) => {
                if (!file || (file.type && !file.type.startsWith('image/'))) {
                    resolve(null);
                    return;
                }
                const img = new Image();
                const objUrl = URL.createObjectURL(file);
                img.onload = () => {
                    URL.revokeObjectURL(objUrl);
                    const maxDim = 1100;
                    const scale = Math.min(1, maxDim / Math.max(img.width || 1, img.height || 1));
                    const canvas = document.createElement('canvas');
                    canvas.width = Math.max(1, Math.round((img.width || 1) * scale));
                    canvas.height = Math.max(1, Math.round((img.height || 1) * scale));
                    const ctx = canvas.getContext('2d');
                    if (!ctx) {
                        resolve(null);
                        return;
                    }
                    ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                    resolve(canvas.toDataURL('image/jpeg', 0.78));
                };
                img.onerror = () => {
                    URL.revokeObjectURL(objUrl);
                    resolve(null);
                };
                img.src = objUrl;
            });
        }

        function previewPaymentScreenshot(input) {
            const form = input.closest('form');
            if (!form) return;
            const file = input.files && input.files[0] ? input.files[0] : null;
            const previewBox = form.querySelector('.payment-proof-preview');
            const previewImg = previewBox ? previewBox.querySelector('img') : null;
            const fileLabel = form.querySelector('.payment-proof-label');
            const nameLabel = form.querySelector('.payment-proof-filename');
            const hiddenDataInput = form.querySelector('.payment-proof-data-url');

            if (!file) {
                if (previewBox) previewBox.classList.add('hidden');
                if (fileLabel) fileLabel.textContent = 'Attach payment screenshot';
                if (hiddenDataInput) hiddenDataInput.value = '';
                paymentProofPromises.delete(form);
                return;
            }

            if (fileLabel) fileLabel.textContent = 'Screenshot attached';
            if (nameLabel) nameLabel.textContent = file.name || 'payment-proof.jpg';
            if (previewImg) previewImg.src = URL.createObjectURL(file);
            if (previewBox) previewBox.classList.remove('hidden');

            const pending = compressPaymentScreenshotFile(file).then((dataUrl) => {
                if (hiddenDataInput && dataUrl) {
                    hiddenDataInput.value = dataUrl;
                }
            });
            paymentProofPromises.set(form, pending);
        }

        function handlePaymentProofSubmit(event, form) {
            const pending = paymentProofPromises.get(form);
            const hiddenDataInput = form.querySelector('.payment-proof-data-url');
            const fileInput = form.querySelector('input[type="file"][name="proof_screenshot"]');
            if (pending && hiddenDataInput && !hiddenDataInput.value) {
                event.preventDefault();
                pending.then(() => {
                    if (hiddenDataInput.value && fileInput) {
                        fileInput.value = '';
                    }
                    paymentProofPromises.delete(form);
                    form.submit();
                });
                return false;
            }
            if (hiddenDataInput && hiddenDataInput.value && fileInput) {
                fileInput.value = '';
            }
            return true;
        }

        function openPaymentProofLightbox(src) {
            const modal = document.getElementById('payment-proof-lightbox');
            const img = document.getElementById('payment-proof-lightbox-img');
            if (modal && img && src) {
                img.src = src;
                modal.classList.remove('hidden');
            }
        }

        function closePaymentProofLightbox() {
            const modal = document.getElementById('payment-proof-lightbox');
            if (modal) modal.classList.add('hidden');
        }
    </script>

    @include('partials.client-chat-widget')
    @include('partials.site-translator')

</body>
</html>
