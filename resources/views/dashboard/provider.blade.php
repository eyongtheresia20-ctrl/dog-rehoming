<!DOCTYPE html>
<html lang="en" class="h-full bg-[#fbf7f0]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dog Provider Dashboard - Goldendoodle Rehoming</title>
    <script>
        if ('scrollRestoration' in history) {
            history.scrollRestoration = 'manual';
        }
        window.scrollTo(0, 0);
    </script>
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
                <a href="{{ route('provider.dashboard') }}" class="flex items-center gap-3 group focus:outline-none">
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
                <a href="{{ route('provider.dashboard') }}" 
                   class="block px-4 py-2.5 rounded-xl transition-all {{ ($activeTab ?? '') === 'home' ? 'bg-[#f3ddd1]/55 text-[#b4533c] font-bold border border-[#b4533c]/20' : 'text-zinc-600 hover:text-zinc-900 hover:bg-stone-100' }}">
                    Home
                </a>

                <a href="{{ route('provider.dogs') }}" 
                   class="block px-4 py-2.5 rounded-xl transition-all {{ ($activeTab ?? '') === 'dogs' ? 'bg-[#f3ddd1]/55 text-[#b4533c] font-bold border border-[#b4533c]/20' : 'text-zinc-600 hover:text-zinc-900 hover:bg-stone-100' }}">
                    Dogs
                </a>

                <a href="{{ route('provider.applications') }}" 
                   class="block px-4 py-2.5 rounded-xl transition-all {{ ($activeTab ?? '') === 'applications' ? 'bg-[#f3ddd1]/55 text-[#b4533c] font-bold border border-[#b4533c]/20' : 'text-zinc-600 hover:text-zinc-900 hover:bg-stone-100' }}">
                    Adoption Applications
                </a>

                <a href="{{ route('provider.profile') }}" 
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
                <a href="{{ route('provider.notifications') }}"
                   class="relative w-10 h-10 rounded-full border flex items-center justify-center shadow-xs transition-all focus:outline-none {{ ($activeTab ?? '') === 'notifications' ? 'bg-[#b4533c] border-[#b4533c] text-white' : 'bg-stone-100 hover:bg-stone-200 border-stone-200 text-zinc-700' }}"
                   aria-label="View notifications">
                    <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                        <path d="M12 22c1.1 0 2-.9 2-2h-4c0 1.1.89 2 2 2zm6-6v-5c0-3.07-1.64-5.64-4.5-6.32V4c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5v.68C7.63 5.36 6 7.92 6 11v5l-2 2v1h16v-1l-2-2z"/>
                    </svg>

                    <!-- Notification Badge (Live DB unread count) -->
                    <span id="notif-badge" class="{{ ($unreadNotificationsCount ?? $pendingAppsCount ?? 0) > 0 ? '' : 'hidden' }} absolute -top-1 -right-1 w-4 h-4 bg-[#b4533c] text-white text-[9px] font-black rounded-full flex items-center justify-center border-2 border-white">
                        {{ $unreadNotificationsCount ?? $pendingAppsCount ?? 0 }}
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

            @if ($errors->any())
                <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-xs font-bold shadow-sm">
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- ======================================================== -->
            <!-- TAB 1: PROVIDER DASHBOARD HOME (6 Cards + Pie Chart)     -->
            <!-- ======================================================== -->
            @if (($activeTab ?? 'home') === 'home')

                @php
                    $totalDogsNum = (int) ($totalDogsCount ?? 0);
                    $availDogsNum = (int) ($availableDogsCount ?? 0);
                    $pendDogsNum = (int) ($pendingDogsCount ?? 0);
                    $rehomedDogsNum = (int) ($rehomedDogsCount ?? 0);

                    $pendAppsNum = (int) ($pendingAppsCount ?? 0);
                    $urAppsNum = (int) ($underReviewAppsCount ?? 0);
                    $appAppsNum = (int) ($approvedAppsCount ?? 0);
                    $rejAppsNum = (int) ($rejectedAppsCount ?? 0);
                    $compAppsNum = (int) ($completedAppsCount ?? 0);
                    $totalAppsNum = $pendAppsNum + $urAppsNum + $appAppsNum + $rejAppsNum + $compAppsNum;

                    $buildPieData = function (array $slices, int $total): array {
                        $cx = 110;
                        $cy = 110;
                        $radius = 92;
                        $startAngle = -M_PI / 2;
                        $activeCount = count(array_filter($slices, fn (array $s): bool => $s['count'] > 0));
                        $result = [];

                        foreach ($slices as $slice) {
                            $pct = $total > 0 ? round(($slice['count'] / $total) * 100, 1) : 0;
                            $pathData = null;
                            $isFullCircle = false;

                            if ($total > 0 && $slice['count'] > 0) {
                                if ($activeCount === 1) {
                                    $isFullCircle = true;
                                } else {
                                    $angle = ($slice['count'] / $total) * 2 * M_PI;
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

                            $result[] = array_merge($slice, [
                                'pct' => $pct,
                                'path' => $pathData,
                                'isFullCircle' => $isFullCircle,
                            ]);
                        }

                        return $result;
                    };

                    $dogSlices = $buildPieData([
                        ['label' => 'Available', 'subtitle' => 'Ready for adoption', 'count' => $availDogsNum, 'color' => '#b4533c'],
                        ['label' => 'Pending Adoption', 'subtitle' => 'In progress', 'count' => $pendDogsNum, 'color' => '#f3ddd1'],
                        ['label' => 'Rehomed', 'subtitle' => 'Successfully adopted', 'count' => $rehomedDogsNum, 'color' => '#7c3322'],
                    ], $totalDogsNum);

                    $appSlices = $buildPieData([
                        ['label' => 'Pending', 'subtitle' => 'Awaiting approval', 'count' => $pendAppsNum, 'color' => '#f3ddd1'],
                        ['label' => 'Under Review', 'subtitle' => 'Being evaluated', 'count' => $urAppsNum, 'color' => '#d6ccc2'],
                        ['label' => 'Approved', 'subtitle' => 'Accepted applications', 'count' => $appAppsNum, 'color' => '#b4533c'],
                        ['label' => 'Rejected', 'subtitle' => 'Declined requests', 'count' => $rejAppsNum, 'color' => '#c97a63'],
                        ['label' => 'Completed', 'subtitle' => 'Handed over', 'count' => $compAppsNum, 'color' => '#7c3322'],
                    ], $totalAppsNum);
                @endphp

                <!-- 6 STATUS SUMMARY CARDS (Matches Client Dashboard Home) -->
                <div class="grid grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-5">
                    <a href="{{ route('provider.dogs') }}" class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 border border-stone-200/90 shadow-sm hover:shadow-md transition-all block">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[10px] sm:text-xs font-black uppercase tracking-wider text-zinc-900 leading-tight">Listed Dogs</span>
                            <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-[#fbf7f0] border border-stone-200 text-zinc-700 font-black text-xs flex items-center justify-center shrink-0">🐕</span>
                        </div>
                        <div class="text-2xl sm:text-4xl font-black text-zinc-900 mt-2.5 sm:mt-3">{{ str_pad((string) $totalDogsNum, 2, '0', STR_PAD_LEFT) }}</div>
                        <p class="text-[10px] sm:text-[11px] text-zinc-500 mt-1 font-medium leading-snug">Under your shelter / foster care</p>
                    </a>

                    <a href="{{ route('provider.dogs') }}" class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 border border-stone-200/90 shadow-sm hover:shadow-md transition-all block">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[10px] sm:text-xs font-black uppercase tracking-wider text-[#b4533c] leading-tight">Available</span>
                            <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-[#b4533c]/10 text-[#b4533c] font-black text-xs flex items-center justify-center shrink-0">🐾</span>
                        </div>
                        <div class="text-2xl sm:text-4xl font-black text-[#b4533c] mt-2.5 sm:mt-3">{{ str_pad((string) $availDogsNum, 2, '0', STR_PAD_LEFT) }}</div>
                        <p class="text-[10px] sm:text-[11px] text-zinc-500 mt-1 font-medium leading-snug">Ready for adoption</p>
                    </a>

                    <a href="{{ route('provider.applications') }}" class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 border border-stone-200/90 shadow-sm hover:shadow-md transition-all block">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[10px] sm:text-xs font-black uppercase tracking-wider text-zinc-800 leading-tight">Pending</span>
                            <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-[#f3ddd1] text-zinc-900 font-black text-xs flex items-center justify-center shrink-0">⏳</span>
                        </div>
                        <div class="text-2xl sm:text-4xl font-black text-zinc-900 mt-2.5 sm:mt-3">{{ str_pad((string) $pendAppsNum, 2, '0', STR_PAD_LEFT) }}</div>
                        <p class="text-[10px] sm:text-[11px] text-zinc-500 mt-1 font-medium leading-snug">Awaiting your approval</p>
                    </a>

                    <a href="{{ route('provider.applications') }}" class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 border border-stone-200/90 shadow-sm hover:shadow-md transition-all block">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[10px] sm:text-xs font-black uppercase tracking-wider text-zinc-800 leading-tight">Under Review</span>
                            <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-[#fbf7f0] border border-stone-200 text-zinc-700 font-black text-xs flex items-center justify-center shrink-0">🔍</span>
                        </div>
                        <div class="text-2xl sm:text-4xl font-black text-zinc-900 mt-2.5 sm:mt-3">{{ str_pad((string) $urAppsNum, 2, '0', STR_PAD_LEFT) }}</div>
                        <p class="text-[10px] sm:text-[11px] text-zinc-500 mt-1 font-medium leading-snug">Being evaluated</p>
                    </a>

                    <a href="{{ route('provider.applications') }}" class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 border border-stone-200/90 shadow-sm hover:shadow-md transition-all block">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[10px] sm:text-xs font-black uppercase tracking-wider text-[#b4533c] leading-tight">Approved</span>
                            <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-[#b4533c] text-white font-black text-xs flex items-center justify-center shrink-0">✓</span>
                        </div>
                        <div class="text-2xl sm:text-4xl font-black text-[#b4533c] mt-2.5 sm:mt-3">{{ str_pad((string) $appAppsNum, 2, '0', STR_PAD_LEFT) }}</div>
                        <p class="text-[10px] sm:text-[11px] text-zinc-500 mt-1 font-medium leading-snug">Accepted applications</p>
                    </a>

                    <a href="{{ route('provider.dogs') }}" class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 border border-stone-200/90 shadow-sm hover:shadow-md transition-all block">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[10px] sm:text-xs font-black uppercase tracking-wider text-[#b4533c] leading-tight">Rehomed</span>
                            <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-[#f3ddd1]/80 text-[#b4533c] font-black text-xs flex items-center justify-center shrink-0">♥</span>
                        </div>
                        <div class="text-2xl sm:text-4xl font-black text-[#b4533c] mt-2.5 sm:mt-3">{{ str_pad((string) $rehomedDogsNum, 2, '0', STR_PAD_LEFT) }}</div>
                        <p class="text-[10px] sm:text-[11px] text-zinc-500 mt-1 font-medium leading-snug">Successfully adopted companions</p>
                    </a>
                </div>

                <!-- PIE CHART DESCRIBING PROVIDER CARDS -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-stone-200/90 shadow-sm">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-6 border-b border-stone-100">
                        <div>
                            <h2 class="text-base sm:text-lg font-black text-zinc-900 tracking-tight">Sanctuary Overview Breakdown</h2>
                            <p id="provider-pie-subtitle" class="text-xs text-zinc-500 mt-0.5">Visual proportion of all {{ $totalDogsNum }} listed {{ $totalDogsNum === 1 ? 'dog' : 'dogs' }} across statuses.</p>
                        </div>

                        <div class="inline-flex items-center gap-1.5 bg-[#fbf7f0] p-1 rounded-full border border-stone-200 shrink-0">
                            <button type="button"
                                    id="provider-pie-tab-dogs"
                                    onclick="switchProviderPieMode('dogs')"
                                    class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-[#b4533c] text-white transition">
                                Dogs ({{ $totalDogsNum }})
                            </button>
                            <button type="button"
                                    id="provider-pie-tab-apps"
                                    onclick="switchProviderPieMode('apps')"
                                    class="px-3.5 py-1.5 rounded-full text-xs font-bold text-zinc-600 hover:text-zinc-900 transition">
                                Applications ({{ $totalAppsNum }})
                            </button>
                        </div>
                    </div>

                    <!-- DOGS PIE VIEW -->
                    <div id="provider-pie-panel-dogs" class="pt-6 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                        <div class="lg:col-span-5 flex flex-col items-center justify-center">
                            <div class="relative w-56 h-56 flex items-center justify-center">
                                <svg viewBox="0 0 220 220" class="w-full h-full drop-shadow-xs" role="img" aria-label="Pie chart showing provider dog statuses">
                                    @if ($totalDogsNum === 0)
                                        <circle cx="110" cy="110" r="92" fill="#fbf7f0" stroke="#e7e5e4" stroke-width="2" />
                                    @else
                                        @foreach ($dogSlices as $slice)
                                            @if ($slice['isFullCircle'])
                                                <circle cx="110" cy="110" r="92"
                                                        fill="{{ $slice['color'] }}"
                                                        class="cursor-pointer transition-opacity duration-200 hover:opacity-90"
                                                        onmouseenter="showProviderPieInfo('dogs', '{{ $slice['label'] }}', '{{ $slice['count'] }}', '{{ $slice['pct'] }}', '{{ $slice['color'] }}')"
                                                        onmouseleave="resetProviderPieInfo('dogs', {{ $totalDogsNum }})">
                                                    <title>{{ $slice['label'] }}: {{ $slice['count'] }} ({{ $slice['pct'] }}%)</title>
                                                </circle>
                                            @elseif ($slice['path'])
                                                <path d="{{ $slice['path'] }}"
                                                      fill="{{ $slice['color'] }}"
                                                      stroke="#ffffff"
                                                      stroke-width="2.5"
                                                      stroke-linejoin="round"
                                                      class="cursor-pointer transition-opacity duration-200 hover:opacity-85"
                                                      onmouseenter="showProviderPieInfo('dogs', '{{ $slice['label'] }}', '{{ $slice['count'] }}', '{{ $slice['pct'] }}', '{{ $slice['color'] }}')"
                                                      onmouseleave="resetProviderPieInfo('dogs', {{ $totalDogsNum }})">
                                                    <title>{{ $slice['label'] }}: {{ $slice['count'] }} ({{ $slice['pct'] }}%)</title>
                                                </path>
                                            @endif
                                        @endforeach
                                    @endif
                                </svg>
                            </div>

                            <div class="mt-3 px-4 py-1.5 rounded-full bg-[#fbf7f0] border border-stone-200 text-xs font-bold text-zinc-800 flex items-center gap-2 whitespace-nowrap">
                                <span id="provider-pie-dot-dogs" class="w-2.5 h-2.5 rounded-full bg-[#b4533c]"></span>
                                <span id="provider-pie-label-dogs">Listed Dogs: {{ $totalDogsNum }}</span>
                            </div>
                        </div>

                        <div class="lg:col-span-7 space-y-3.5">
                            @foreach ($dogSlices as $slice)
                                <div class="p-3 rounded-2xl bg-[#fbf7f0] border border-stone-200/70 space-y-2 transition-colors hover:border-stone-300"
                                     onmouseenter="showProviderPieInfo('dogs', '{{ $slice['label'] }}', '{{ $slice['count'] }}', '{{ $slice['pct'] }}', '{{ $slice['color'] }}')"
                                     onmouseleave="resetProviderPieInfo('dogs', {{ $totalDogsNum }})">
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

                    <!-- APPLICATIONS PIE VIEW -->
                    <div id="provider-pie-panel-apps" class="hidden pt-6 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                        <div class="lg:col-span-5 flex flex-col items-center justify-center">
                            <div class="relative w-56 h-56 flex items-center justify-center">
                                <svg viewBox="0 0 220 220" class="w-full h-full drop-shadow-xs" role="img" aria-label="Pie chart showing provider application statuses">
                                    @if ($totalAppsNum === 0)
                                        <circle cx="110" cy="110" r="92" fill="#fbf7f0" stroke="#e7e5e4" stroke-width="2" />
                                    @else
                                        @foreach ($appSlices as $slice)
                                            @if ($slice['isFullCircle'])
                                                <circle cx="110" cy="110" r="92"
                                                        fill="{{ $slice['color'] }}"
                                                        class="cursor-pointer transition-opacity duration-200 hover:opacity-90"
                                                        onmouseenter="showProviderPieInfo('apps', '{{ $slice['label'] }}', '{{ $slice['count'] }}', '{{ $slice['pct'] }}', '{{ $slice['color'] }}')"
                                                        onmouseleave="resetProviderPieInfo('apps', {{ $totalAppsNum }})">
                                                    <title>{{ $slice['label'] }}: {{ $slice['count'] }} ({{ $slice['pct'] }}%)</title>
                                                </circle>
                                            @elseif ($slice['path'])
                                                <path d="{{ $slice['path'] }}"
                                                      fill="{{ $slice['color'] }}"
                                                      stroke="#ffffff"
                                                      stroke-width="2.5"
                                                      stroke-linejoin="round"
                                                      class="cursor-pointer transition-opacity duration-200 hover:opacity-85"
                                                      onmouseenter="showProviderPieInfo('apps', '{{ $slice['label'] }}', '{{ $slice['count'] }}', '{{ $slice['pct'] }}', '{{ $slice['color'] }}')"
                                                      onmouseleave="resetProviderPieInfo('apps', {{ $totalAppsNum }})">
                                                    <title>{{ $slice['label'] }}: {{ $slice['count'] }} ({{ $slice['pct'] }}%)</title>
                                                </path>
                                            @endif
                                        @endforeach
                                    @endif
                                </svg>
                            </div>

                            <div class="mt-3 px-4 py-1.5 rounded-full bg-[#fbf7f0] border border-stone-200 text-xs font-bold text-zinc-800 flex items-center gap-2 whitespace-nowrap">
                                <span id="provider-pie-dot-apps" class="w-2.5 h-2.5 rounded-full bg-[#b4533c]"></span>
                                <span id="provider-pie-label-apps">Total Applications: {{ $totalAppsNum }}</span>
                            </div>
                        </div>

                        <div class="lg:col-span-7 space-y-3.5">
                            @foreach ($appSlices as $slice)
                                <div class="p-3 rounded-2xl bg-[#fbf7f0] border border-stone-200/70 space-y-2 transition-colors hover:border-stone-300"
                                     onmouseenter="showProviderPieInfo('apps', '{{ $slice['label'] }}', '{{ $slice['count'] }}', '{{ $slice['pct'] }}', '{{ $slice['color'] }}')"
                                     onmouseleave="resetProviderPieInfo('apps', {{ $totalAppsNum }})">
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
                    function switchProviderPieMode(mode) {
                        const dogsPanel = document.getElementById('provider-pie-panel-dogs');
                        const appsPanel = document.getElementById('provider-pie-panel-apps');
                        const dogsBtn = document.getElementById('provider-pie-tab-dogs');
                        const appsBtn = document.getElementById('provider-pie-tab-apps');
                        const subtitle = document.getElementById('provider-pie-subtitle');

                        if (mode === 'apps') {
                            dogsPanel?.classList.add('hidden');
                            appsPanel?.classList.remove('hidden');
                            if (dogsBtn) dogsBtn.className = 'px-3.5 py-1.5 rounded-full text-xs font-bold text-zinc-600 hover:text-zinc-900 transition';
                            if (appsBtn) appsBtn.className = 'px-3.5 py-1.5 rounded-full text-xs font-bold bg-[#b4533c] text-white transition';
                            if (subtitle) {
                                subtitle.textContent = 'Visual proportion of all {{ $totalAppsNum }} adoption {{ $totalAppsNum === 1 ? "application" : "applications" }} received.';
                                window.retranslateElement?.(subtitle);
                            }
                        } else {
                            appsPanel?.classList.add('hidden');
                            dogsPanel?.classList.remove('hidden');
                            if (appsBtn) appsBtn.className = 'px-3.5 py-1.5 rounded-full text-xs font-bold text-zinc-600 hover:text-zinc-900 transition';
                            if (dogsBtn) dogsBtn.className = 'px-3.5 py-1.5 rounded-full text-xs font-bold bg-[#b4533c] text-white transition';
                            if (subtitle) {
                                subtitle.textContent = 'Visual proportion of all {{ $totalDogsNum }} listed {{ $totalDogsNum === 1 ? "dog" : "dogs" }} across statuses.';
                                window.retranslateElement?.(subtitle);
                            }
                        }
                    }

                    function showProviderPieInfo(mode, label, count, pct, color) {
                        const dot = document.getElementById(`provider-pie-dot-${mode}`);
                        const text = document.getElementById(`provider-pie-label-${mode}`);
                        if (dot) dot.style.backgroundColor = color;
                        if (text) {
                            text.textContent = `${label}: ${count} (${pct}%)`;
                            window.retranslateElement?.(text);
                        }
                    }

                    function resetProviderPieInfo(mode, total) {
                        const dot = document.getElementById(`provider-pie-dot-${mode}`);
                        const text = document.getElementById(`provider-pie-label-${mode}`);
                        if (dot) dot.style.backgroundColor = '#b4533c';
                        if (text) {
                            text.textContent = mode === 'apps' ? `Total Applications: ${total}` : `Listed Dogs: ${total}`;
                            window.retranslateElement?.(text);
                        }
                    }
                </script>

            <!-- ======================================================== -->
            <!-- TAB 2: DOGS CATALOG & MANAGEMENT EXCLUSIVELY             -->
            <!-- ======================================================== -->
            @elseif (($activeTab ?? '') === 'dogs')

                <!-- Search & Add Dog Bar (Mobile: + Add a New Dog up top, then Search + Icon + Status on one line; Desktop: single row) -->
                <div class="flex flex-col lg:flex-row-reverse lg:items-center justify-between gap-2.5 sm:gap-3">
                    <!-- Add Dog Button (Compact on the right above search on mobile, right side on desktop) -->
                    <div class="flex justify-end w-full lg:w-auto">
                        <button type="button"
                                onclick="openDogFormModal()"
                                class="px-4 sm:px-5 py-2 sm:py-2.5 rounded-full text-[11px] sm:text-xs font-bold bg-[#b4533c] hover:bg-[#923f2b] text-white shadow-xs transition whitespace-nowrap">
                            + Add a New Dog
                        </button>
                    </div>

                    <!-- Search input + Search icon + Status dropdown all on ONE line -->
                    <div class="flex items-center gap-1.5 sm:gap-2 w-full lg:flex-1 lg:max-w-xl">
                        <input type="text"
                               id="provider-dog-search"
                               value="{{ request('search') }}"
                               oninput="applyProviderDogFilters()"
                               placeholder="Search by name, breed, city..."
                               class="flex-1 min-w-0 text-xs px-3.5 sm:px-4 py-2.5 rounded-full border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#b4533c] bg-white shadow-inner">
                        <button type="button"
                                onclick="applyProviderDogFilters()"
                                aria-label="Search dogs"
                                title="Search"
                                class="inline-flex items-center justify-center w-9 h-9 rounded-full text-white bg-[#b4533c] hover:bg-[#923f2b] shadow-xs transition shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </button>
                        <select id="provider-status-select"
                                aria-label="Filter dogs by status"
                                onchange="setProviderStatusFilter(this.value)"
                                class="text-xs font-bold px-3 sm:px-3.5 py-2.5 rounded-full border border-stone-300 bg-white text-zinc-800 focus:outline-none focus:ring-2 focus:ring-[#b4533c] shrink-0">
                            <option value="all">All ({{ $dogs->count() }})</option>
                            <option value="available">Listed</option>
                            <option value="pending">Pending</option>
                            <option value="rehomed">Rehomed</option>
                        </select>
                    </div>
                </div>

                <!-- Dogs Grid (Spacious, uncrowded cards with 12-per-page rendering for instant speed) -->
                <div id="provider-dogs-grid" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-7">
                    @forelse ($dogs->take(12) as $dog)
                        @php
                            $dogPhotos = is_array($dog->photos) && count($dog->photos) > 0
                                ? $dog->photos
                                : [$dog->image ?: '/images/auth-dog-side.jpg'];
                            $primaryPhoto = $dogPhotos[0] ?? '/images/auth-dog-side.jpg';
                        @endphp
                        <div onclick="openDogDetailModal({{ $dog->id }})"
                             data-dog-card
                             data-status="{{ $dog->status }}"
                             data-search="{{ strtolower(trim($dog->name . ' ' . $dog->breed . ' ' . ($dog->gender ?? '') . ' ' . $dog->city . ' ' . $dog->age)) }}"
                             class="bg-white rounded-3xl overflow-hidden border border-stone-200 shadow-sm hover:shadow-xl hover:border-[#b4533c]/60 transition-all flex flex-col justify-between cursor-pointer group">
                            <div>
                                <div class="relative overflow-hidden bg-stone-100">
                                    <img src="{{ $primaryPhoto }}"
                                         alt="{{ $dog->name }}"
                                         loading="lazy"
                                         decoding="async"
                                         class="w-full h-60 object-cover group-hover:scale-105 transition-transform duration-300">

                                    @if (count($dogPhotos) > 1 || !empty($dog->video_url))
                                        <div class="absolute bottom-3 right-3 flex items-center gap-1.5">
                                            @if (count($dogPhotos) > 1)
                                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-black/65 text-white">📷 {{ count($dogPhotos) }}</span>
                                            @endif
                                            @if (!empty($dog->video_url))
                                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-black/65 text-white">🎬 Video</span>
                                            @endif
                                        </div>
                                    @endif
                                </div>

                                <div class="p-6 sm:p-7 space-y-3">
                                    <h3 class="text-2xl font-black text-zinc-900 group-hover:text-[#b4533c] transition-colors truncate">{{ $dog->name }}</h3>

                                    <div class="text-sm text-zinc-600 space-y-2 pt-1">
                                        <div><span class="font-bold text-zinc-800">Breed:</span> {{ $dog->breed }}</div>
                                        <div><span class="font-bold text-zinc-800">Gender:</span> {{ $dog->gender ?? 'Male' }}</div>
                                        <div><span class="font-bold text-zinc-800">Age:</span> {{ $dog->age }}</div>
                                        <div><span class="font-bold text-zinc-800">Location:</span> {{ $dog->city }}{{ $dog->country ? ', '.$dog->country : '' }}</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Provider Card Footer: View More only (Modify & Delete live inside View More) -->
                            <div onclick="event.stopPropagation()" class="px-6 sm:px-7 pb-6 pt-1">
                                <button type="button"
                                        onclick="openDogDetailModal({{ $dog->id }})"
                                        class="w-full py-3 px-4 rounded-xl text-sm font-bold bg-stone-100 hover:bg-slate-200 text-zinc-800 border border-stone-200 transition">
                                    View More
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-12 text-zinc-500 bg-white rounded-3xl border border-stone-200">
                            No dogs listed yet. Click <strong>+ Add a New Dog</strong> to add one.
                        </div>
                    @endforelse
                </div>

                <!-- Pagination Controls -->
                <div id="provider-dogs-pagination" class="hidden flex flex-col sm:flex-row items-center justify-between gap-3 pt-2">
                    <span id="provider-dogs-page-info" class="text-xs font-bold text-zinc-500"></span>
                    <div class="flex items-center gap-2">
                        <button type="button" id="provider-prev-page" onclick="changeProviderPage(-1)" class="px-4 py-2 rounded-xl text-xs font-bold bg-white border border-stone-300 text-zinc-700 hover:bg-stone-100 disabled:opacity-40 transition">
                            &larr; Previous
                        </button>
                        <button type="button" id="provider-next-page" onclick="changeProviderPage(1)" class="px-4 py-2 rounded-xl text-xs font-bold bg-[#b4533c] text-white hover:bg-[#923f2b] disabled:opacity-40 transition">
                            Next &rarr;
                        </button>
                    </div>
                </div>

                <div id="provider-dogs-empty" class="hidden text-center py-12 text-zinc-500 bg-white rounded-3xl border border-stone-200">
                    No dogs match your current search or filter.
                </div>

            <!-- ======================================================== -->
            <!-- TAB 3: APPLICATIONS EXCLUSIVELY (Adoption Requests Received) -->
            <!-- ======================================================== -->
            @elseif (($activeTab ?? '') === 'applications')

                <div class="flex items-center justify-end gap-3">
                    <span class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-stone-200/70 text-zinc-700">
                        {{ isset($applications) ? $applications->count() : 0 }} {{ (isset($applications) ? $applications->count() : 0) === 1 ? 'application' : 'applications' }}
                    </span>
                    <a href="{{ route('provider.dogs') }}" class="text-xs font-bold text-[#b4533c] hover:underline">
                        View Listed Dogs &rarr;
                    </a>
                </div>

                @php
                    $providerAppsPayload = [];
                @endphp

                <div class="pt-1">
                    @if (empty($applications) || $applications->isEmpty())
                        <div class="bg-white rounded-3xl p-10 text-center border border-stone-200 shadow-sm">
                            <div class="text-4xl mb-3">📭</div>
                            <h3 class="text-base font-bold text-zinc-800">No applications received yet</h3>
                            <p class="text-xs text-zinc-500 mt-1">As adopters submit applications for your listed dogs, they will appear here in real-time.</p>
                            <a href="{{ route('provider.dogs') }}"
                               class="inline-flex items-center gap-2 mt-4 px-6 py-2.5 rounded-full text-xs font-black bg-[#b4533c] hover:bg-[#923f2b] text-white shadow-sm transition">
                                View My Dogs
                            </a>
                        </div>
                    @else
                        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
                            @foreach ($applications as $app)
                                @php
                                    $dog = $app->dog;
                                    $statusVal = $app->status ?? 'pending';
                                    $submittedAt = ($app->submitted_at ?? $app->created_at);
                                    $submittedDateStr = $submittedAt ? $submittedAt->format('M d, Y') : 'Recent';
                                    $submittedLongStr = $submittedAt ? $submittedAt->format('F j, Y') : 'Recent';
                                    $applicantName = $app->full_name ?? $app->applicant_name ?? 'Applicant';
                                    $homeType = ucfirst((string) ($app->accommodation_type ?? $app->home_environment ?? 'House'));
                                    $adoptionFee = number_format((int) ($dog?->adoption_fee ?? 250));
                                    $reasonText = $app->adoption_reason ?? $app->care_plan ?? 'No motivation provided.';
                                    $isPaid = $app->isPaid();

                                    $statusLabel = match ($statusVal) {
                                        'approved' => 'Approved',
                                        'under_review' => 'Under Review',
                                        'completed' => 'Completed',
                                        'rejected', 'declined' => 'Rejected',
                                        default => 'Pending Review',
                                    };

                                    $statusSummary = match ($statusVal) {
                                        'approved' => $isPaid ? 'Payment confirmed — ready for handover.' : 'Approved — waiting for adopter payment.',
                                        'under_review' => 'Currently under review by your sanctuary.',
                                        'completed' => 'Completed and dog handed over.',
                                        'rejected', 'declined' => 'Application declined.',
                                        default => 'Waiting for your review and decision.',
                                    };

                                    $statusBadgeClass = match ($statusVal) {
                                        'approved', 'completed' => 'bg-[#f3ddd1]/55 text-[#b4533c] border border-[#b4533c]/20',
                                        'rejected', 'declined' => 'bg-red-50 text-red-700 border border-red-200',
                                        default => 'bg-stone-100 text-zinc-700 border border-stone-200',
                                    };

                                    $providerAppsPayload[$app->id] = [
                                        'id' => $app->id,
                                        'code' => $app->formattedCode(),
                                        'status' => $statusVal,
                                        'status_label' => $statusLabel,
                                        'submitted_long' => $submittedLongStr,
                                        'applicant_name' => $applicantName,
                                        'email' => $app->email ?? $app->applicant_email ?? 'N/A',
                                        'phone' => $app->phone ?? $app->applicant_phone ?? 'N/A',
                                        'age' => $app->age ? $app->age . ' years' : ($app->date_of_birth ? $app->date_of_birth->format('d M Y') : 'Not specified'),
                                        'address' => trim(($app->address ?? '') . ($app->city ? ', ' . $app->city : '') . ($app->country ? ', ' . $app->country : ''), ', '),
                                        'emergency_contact' => $app->emergency_contact ?? 'Not provided',
                                        'accommodation_type' => $homeType,
                                        'has_outdoor_space' => $app->has_outdoor_space ? 'Yes' : 'No',
                                        'household_members' => $app->household_members ?? 'Not specified',
                                        'household_agrees' => $app->household_agrees ? 'Yes' : 'No',
                                        'landlord_permission' => $app->landlord_permission ?? 'Not applicable',
                                        'previous_dog_experience' => $app->previous_dog_experience ? 'Yes' : 'No',
                                        'has_other_pets' => $app->has_other_pets ? 'Yes' : 'No',
                                        'care_responsibility' => $app->care_responsibility ?? 'Primary adopter',
                                        'dog_alone_hours' => $app->dog_alone_hours ?? 'Not specified',
                                        'travel_care_plan' => $app->travel_care_plan ?? 'Not specified',
                                        'financial_readiness' => $app->financial_readiness ? 'Yes' : 'No',
                                        'adoption_reason' => $reasonText,
                                        'additional_comments' => $app->additional_comments ?? '',
                                        'rejection_reason' => $app->rejection_reason ?? $app->provider_notes ?? '',
                                        'is_paid' => $isPaid,
                                        'update_url' => route('provider.applications.update', $app),
                                        'dog_name' => $dog?->name ?? 'Dog',
                                        'dog_breed' => $dog?->breed ?? 'Mixed Breed',
                                        'dog_code' => $dog ? $dog->formattedCode() : 'DOG-0000',
                                        'dog_gender' => $dog?->gender ?? 'Unknown',
                                        'dog_age' => $dog?->age_text ?? $dog?->age ?? 'Adult',
                                        'dog_city' => $dog?->city ?? 'Sanctuary',
                                        'dog_image' => $dog?->image ?? '/images/auth-dog-side.jpg',
                                        'dog_fee' => $adoptionFee,
                                    ];
                                @endphp

                                <div data-provider-app-card="{{ $app->id }}" class="bg-white rounded-3xl p-5 sm:p-6 border border-stone-200/90 shadow-sm flex flex-col justify-between space-y-5">
                                    <!-- Top Row: Dog & Fee -->
                                    <div class="flex items-start justify-between gap-4">
                                        <div class="flex items-center gap-3.5 min-w-0">
                                            <img src="{{ $dog?->image ?? '/images/auth-dog-side.jpg' }}"
                                                 alt="{{ $dog?->name ?? 'Dog' }}"
                                                 class="w-14 h-14 rounded-2xl object-cover border border-stone-200 shrink-0">
                                            <div class="min-w-0">
                                                <h2 class="text-base sm:text-lg font-black text-zinc-900 leading-tight truncate">
                                                    {{ $dog?->name ?? 'Dog' }}
                                                </h2>
                                                <p class="text-xs text-zinc-500 font-medium truncate mt-0.5">
                                                    {{ $dog?->breed ?? 'Mixed Breed' }} &middot; {{ $dog?->gender ?? 'Male' }} &middot; {{ $dog?->age_text ?? $dog?->age ?? 'Adult' }}
                                                </p>
                                                <p class="text-[11px] text-zinc-400 font-semibold mt-0.5">
                                                    {{ $dog ? $dog->formattedCode() : 'DOG-0000' }} &middot; {{ $dog?->city ?? 'Sanctuary' }}
                                                </p>
                                            </div>
                                        </div>

                                        <div class="text-right shrink-0">
                                            <span class="text-sm sm:text-base font-black text-[#b4533c] whitespace-nowrap">
                                                ${{ $adoptionFee }}
                                            </span>
                                            @if ($isPaid)
                                                <span class="block text-[10px] font-bold text-[#b4533c] uppercase tracking-wider mt-0.5">
                                                    Paid
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Middle Panel: Applicant Information & Quote -->
                                    <div class="bg-[#fbf7f0] rounded-2xl p-4 sm:p-5 border border-stone-200/70 space-y-4">
                                        <div class="space-y-3">
                                            <div class="text-[10px] font-black uppercase tracking-widest text-zinc-400">
                                                Applicant Information
                                            </div>
                                            <div>
                                                <div class="text-sm sm:text-base font-black text-zinc-900">
                                                    {{ $applicantName }}
                                                </div>
                                                <div class="text-xs text-zinc-500 mt-0.5">
                                                    {{ $app->formattedCode() }} &middot; Registered user
                                                </div>
                                            </div>

                                            <div class="grid grid-cols-2 gap-4 pt-1 text-xs">
                                                <div>
                                                    <span class="block text-[11px] text-zinc-400 font-medium">Home type</span>
                                                    <span class="font-bold text-zinc-900 mt-0.5 block">{{ $homeType }}</span>
                                                </div>
                                                <div>
                                                    <span class="block text-[11px] text-zinc-400 font-medium">Submitted</span>
                                                    <span class="font-bold text-zinc-900 mt-0.5 block">{{ $submittedDateStr }}</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="border-t border-stone-200/80 pt-3">
                                            <div class="text-[10px] font-black uppercase tracking-widest text-zinc-400 mb-1.5">
                                                Why They Want To Adopt
                                            </div>
                                            <p class="text-xs sm:text-sm text-zinc-700 leading-relaxed line-clamp-2">
                                                "{{ $reasonText }}"
                                            </p>
                                        </div>
                                    </div>

                                    <!-- Status Row + View Full Application Button -->
                                    @php
                                        $appPay = $app->payment;
                                        $appPayStatus = $appPay?->status;
                                    @endphp
                                    @if ($statusVal === 'approved' && ! $isPaid)
                                        <div class="rounded-2xl p-4 bg-[#f3ddd1]/30 border border-[#b4533c]/25 space-y-3">
                                            <div class="flex flex-wrap items-center justify-between gap-2">
                                                <div class="text-xs font-black text-zinc-900">
                                                    @if ($appPay)
                                                        Client wants to pay via <span class="text-[#b4533c]">{{ $appPay->payment_method }}</span>
                                                    @else
                                                        Send Payment Account Details
                                                    @endif
                                                </div>
                                                @if ($appPayStatus === 'awaiting_account')
                                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">Needs Account</span>
                                                @elseif ($appPayStatus === 'account_sent')
                                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800">Account Sent</span>
                                                @elseif ($appPayStatus === 'submitted')
                                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Client Marked Sent</span>
                                                @endif
                                            </div>

                                            @if ($appPay && $appPay->transaction_reference)
                                                <div class="text-[11px] text-zinc-600">
                                                    Client reference/handle: <strong>{{ $appPay->transaction_reference }}</strong>
                                                </div>
                                            @endif

                                            @if ($appPay && $appPay->proof_image)
                                                <div class="flex items-center gap-3 p-2.5 rounded-2xl bg-white border border-emerald-200">
                                                    <img src="{{ $appPay->proof_image }}"
                                                         alt="Client payment screenshot"
                                                         onclick="openProviderProofLightbox(@js($appPay->proof_image))"
                                                         class="w-14 h-14 rounded-xl object-cover border border-stone-200 cursor-pointer shrink-0">
                                                    <div class="min-w-0 flex-1">
                                                        <div class="text-xs font-black text-emerald-800">Payment Screenshot Received</div>
                                                        <p class="text-[11px] text-zinc-500">Tap to inspect the full payment receipt before confirming.</p>
                                                    </div>
                                                    <button type="button"
                                                            onclick="openProviderProofLightbox(@js($appPay->proof_image))"
                                                            class="px-3 py-1.5 rounded-full text-[11px] font-black bg-[#b4533c] hover:bg-[#923f2b] text-white shrink-0 transition cursor-pointer">
                                                        View
                                                    </button>
                                                </div>
                                            @endif

                                            <form method="POST" action="{{ route('provider.applications.payment-account', $app) }}" class="space-y-2 text-xs">
                                                @csrf
                                                <label class="block text-[11px] font-bold text-zinc-700">
                                                    Payment Account Number / Handle (where the client sends payment)
                                                </label>
                                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                                                    <select name="payment_method" class="px-3 py-2 rounded-xl border border-stone-300 bg-white font-semibold focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                                                        @foreach (['PayPal', 'Apple Pay', 'Chime', 'Cash App'] as $pmOpt)
                                                            <option value="{{ $pmOpt }}" {{ ($appPay?->payment_method ?? 'PayPal') === $pmOpt ? 'selected' : '' }}>{{ $pmOpt }}</option>
                                                        @endforeach
                                                    </select>
                                                    <input type="text"
                                                           name="payment_account_details"
                                                           required
                                                           value="{{ $appPay?->payment_account_details ?? '' }}"
                                                           placeholder="Account number, $Cashtag, $ChimeSign, or PayPal email"
                                                           class="sm:col-span-2 px-3 py-2 rounded-xl border border-stone-300 bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                                                </div>
                                                <div class="flex flex-col sm:flex-row gap-2">
                                                    <input type="text"
                                                           name="provider_instructions"
                                                           value="{{ $appPay?->provider_instructions ?? '' }}"
                                                           placeholder="Instructions for client (e.g. include APP code)"
                                                           class="flex-1 px-3 py-2 rounded-xl border border-stone-300 bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                                                    <button type="submit" class="px-4 py-2 rounded-xl text-xs font-black bg-[#b4533c] hover:bg-[#923f2b] text-white shrink-0 transition cursor-pointer">
                                                        {{ $appPay?->payment_account_details ? 'Update & Resend Account' : 'Send Account to Client' }}
                                                    </button>
                                                </div>
                                            </form>

                                            @if ($appPay && in_array($appPayStatus, ['account_sent', 'submitted'], true))
                                                <form method="POST" action="{{ route('provider.applications.confirm-payment', $app) }}">
                                                    @csrf
                                                    <button type="submit" class="w-full py-2.5 px-4 rounded-xl text-xs font-black bg-emerald-600 hover:bg-emerald-700 text-white shadow-xs transition cursor-pointer">
                                                        Confirm Payment Received &amp; Mark Rehomed
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    @endif

                                    <div class="space-y-4 pt-1">
                                        <div class="flex items-center justify-between gap-3">
                                            <p data-app-status-summary class="text-xs text-zinc-500 font-medium">
                                                {{ $statusSummary }}
                                            </p>
                                            <span data-app-status-label class="px-3.5 py-1 rounded-full text-xs font-bold shrink-0 {{ $statusBadgeClass }}">
                                                {{ $statusLabel }}
                                            </span>
                                        </div>

                                        <div class="flex items-center gap-2.5">
                                            <button type="button"
                                                    onclick="openProviderApplicationModal({{ $app->id }})"
                                                    class="flex-1 py-3.5 px-6 rounded-full text-sm font-bold bg-zinc-900 hover:bg-zinc-800 text-white shadow-sm transition flex items-center justify-center gap-2">
                                                View Full Application <span>&rarr;</span>
                                            </button>
                                            <button type="button"
                                                    onclick="deleteProviderApplicationInstant({{ $app->id }}, '{{ route('provider.applications.delete', $app) }}')"
                                                    title="Remove from my page"
                                                    class="px-4 py-3.5 rounded-full text-xs font-bold bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 transition shrink-0 cursor-pointer">
                                                Delete
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

            <!-- ======================================================== -->
            <!-- TAB 5: PROFILE SETTINGS (Card View First, Edit Button)    -->
            <!-- ======================================================== -->
            @elseif (($activeTab ?? '') === 'profile')

                <div class="max-w-2xl">
                    <h1 class="text-2xl sm:text-3xl font-black text-zinc-900 tracking-tight">Profile Settings</h1>
                    <p class="text-xs text-zinc-500 mt-1">View your provider sanctuary credentials and update your contact details.</p>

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
                                    Verified Sanctuary Dog Provider
                                </span>
                            </div>
                        </div>

                        <!-- User Details Grid -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                            <div class="p-4 rounded-2xl bg-stone-50 border border-stone-100">
                                <span class="text-[10px] font-bold text-zinc-400 uppercase tracking-wider block">Shelter / Provider Name</span>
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
                          action="{{ route('provider.profile.update') }}" 
                          class="hidden mt-6 space-y-4 bg-white p-6 sm:p-8 rounded-3xl border border-stone-200 shadow-sm">
                        @csrf
                        
                        <div class="pb-3 border-b border-stone-100 flex items-center justify-between">
                            <h3 class="text-base font-black text-zinc-900">Edit Profile Details</h3>
                            <button type="button" onclick="toggleProfileEdit(false)" class="text-xs font-bold text-zinc-400 hover:text-zinc-700">Cancel</button>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-zinc-700 mb-1.5">Shelter / Provider Name</label>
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
            <!-- TAB 6: PROVIDER NOTIFICATIONS DASHBOARD                  -->
            <!-- ======================================================== -->
            @elseif (($activeTab ?? '') === 'notifications')

                @php
                    $provNotifs = ($dbNotifications ?? collect())->values();
                @endphp

                <div class="flex items-center justify-between gap-4">
                    <a href="{{ route('provider.dashboard') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-zinc-600 hover:text-[#b4533c] transition">
                        <span>&larr;</span> Back to Dashboard
                    </a>
                    <div class="flex items-center gap-3">
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-stone-200/70 text-zinc-700">
                            {{ $provNotifs->count() }} {{ $provNotifs->count() === 1 ? 'notification' : 'notifications' }}
                        </span>
                        <button type="button" onclick="clearAllNotifications()" class="text-xs font-bold text-zinc-500 hover:text-red-600 transition">
                            Clear Read
                        </button>
                    </div>
                </div>

                <div id="db-notifications-list" class="space-y-3">
                    @forelse ($provNotifs as $notif)
                        <div id="db-notif-item-{{ $notif->id }}" class="bg-white rounded-3xl p-5 border border-[#b4533c]/25 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-center gap-4 min-w-0">
                                <div class="w-11 h-11 rounded-2xl bg-[#f3ddd1]/70 text-[#b4533c] flex items-center justify-center text-lg shrink-0">
                                    {{ $notif->type === 'payment_completed' ? '💳' : '📩' }}
                                </div>
                                <div class="min-w-0 space-y-0.5">
                                    <div class="text-sm font-black text-zinc-900 truncate">{{ $notif->title }}</div>
                                    <p class="text-xs text-zinc-600">{{ $notif->message }}</p>
                                    <div class="text-[11px] text-zinc-400">{{ $notif->created_at?->diffForHumans() }} ({{ $notif->created_at?->format('M d, Y · h:i A') }})</div>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                @if ($notif->link_url)
                                    <a href="{{ $notif->link_url }}" class="px-4 py-2 rounded-full text-xs font-bold bg-[#b4533c] hover:bg-[#923f2b] text-white transition">
                                        Open &rarr;
                                    </a>
                                @endif
                                <button type="button" onclick="dismissDbNotification({{ $notif->id }})" class="w-8 h-8 rounded-full bg-stone-100 hover:bg-red-50 text-zinc-500 hover:text-red-600 font-bold flex items-center justify-center transition" title="Mark as read">
                                    &times;
                                </button>
                            </div>
                        </div>
                    @empty
                        <div id="notif-empty" class="bg-white rounded-3xl p-10 text-center border border-stone-200 shadow-sm space-y-3">
                            <div class="text-3xl">🔔</div>
                            <h3 class="text-base font-bold text-zinc-900">No unread notifications</h3>
                            <p class="text-xs text-zinc-500">New adoption requests and payments from adopters will appear here directly from the database.</p>
                        </div>
                    @endforelse
                </div>

            @endif

        </main>

    </div>

    @include('partials.dog-detail-modal', ['modalMode' => 'provider'])

    @include('partials.dog-form-modal', ['storeUrl' => route('provider.dogs.store', [], false), 'updateBaseUrl' => '/provider/dogs'])

    <!-- ======================================================== -->
    <!-- PROVIDER APPLICATION DETAILS & DECISION MODAL            -->
    <!-- ======================================================== -->
    <div id="provider-app-modal" class="hidden fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4" onclick="if (event.target === this) closeProviderApplicationModal();">
        <div id="pam-scroll" tabindex="-1" class="bg-[#fbf7f0] rounded-3xl max-w-2xl w-full max-h-[90vh] overflow-y-auto shadow-2xl border border-stone-200 flex flex-col outline-none">
            <!-- Modal Header -->
            <div class="sticky top-0 z-10 bg-white/95 backdrop-blur-xs px-6 py-5 border-b border-stone-200 flex items-center justify-between gap-4 rounded-t-3xl">
                <div>
                    <h2 class="text-lg sm:text-xl font-black text-zinc-900 tracking-tight">Application Details</h2>
                    <p id="pam-subtitle" class="text-xs text-zinc-500 font-medium mt-0.5"></p>
                </div>
                <button type="button"
                        onclick="closeProviderApplicationModal()"
                        class="w-9 h-9 rounded-full bg-stone-100 hover:bg-stone-200 text-zinc-600 font-bold flex items-center justify-center transition">
                    &times;
                </button>
            </div>

            <!-- Modal Body -->
            <div class="p-6 space-y-5 text-sm">
                <div id="pam-sections" class="space-y-5"></div>

                <!-- Administrator Decision Panel -->
                <div class="bg-white rounded-3xl p-5 sm:p-6 border border-stone-200 shadow-sm space-y-4">
                    <h3 class="text-base font-black text-zinc-900">Administrator Decision</h3>

                    <form id="pam-decision-form" method="POST" action="" class="space-y-3">
                        @csrf
                        <div>
                            <label for="pam-rejection-reason" class="block text-[11px] font-bold uppercase tracking-wider text-zinc-500 mb-1.5">
                                Decision Note or Rejection Reason (Optional)
                            </label>
                            <input type="text"
                                   id="pam-rejection-reason"
                                   name="rejection_reason"
                                   placeholder="Provide a reason if declining, or add guidance for the adopter..."
                                   class="w-full text-xs sm:text-sm px-4 py-3 rounded-2xl border border-stone-300 bg-[#fbf7f0] focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                        </div>

                        <button type="submit"
                                name="status"
                                value="approved"
                                class="w-full py-3.5 px-6 rounded-full text-sm font-bold bg-[#b4533c] hover:bg-[#923f2b] text-white shadow-sm transition">
                            Approve Application
                        </button>

                        <button type="submit"
                                name="status"
                                value="rejected"
                                class="w-full py-3.5 px-6 rounded-full text-sm font-bold bg-white hover:bg-red-50 text-red-600 border border-red-200 transition">
                            Reject Application
                        </button>

                        <div class="flex flex-col sm:flex-row gap-2.5 pt-1">
                            <button type="submit"
                                    name="status"
                                    value="under_review"
                                    class="flex-1 py-2.5 px-5 rounded-full text-xs font-bold bg-white hover:bg-stone-100 text-zinc-700 border border-stone-200 transition">
                                Mark Under Review
                            </button>

                            <button type="submit"
                                    id="pam-complete-btn"
                                    name="status"
                                    value="completed"
                                    class="hidden flex-1 py-2.5 px-5 rounded-full text-xs font-bold bg-zinc-900 hover:bg-zinc-800 text-white transition">
                                Complete Handover
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const providerAppsById = @json($providerAppsPayload ?? []);
        const providerDogsList = @json($dogs ?? []);
        const providerDogsById = {};
        providerDogsList.forEach(d => {
            providerDogsById[d.id] = d;
        });

        function openProviderApplicationModal(appId) {
            const app = providerAppsById[appId];
            if (!app) {
                return;
            }

            const modal = document.getElementById('provider-app-modal');
            const subtitle = document.getElementById('pam-subtitle');
            const sections = document.getElementById('pam-sections');
            const form = document.getElementById('pam-decision-form');
            const reasonInput = document.getElementById('pam-rejection-reason');
            const completeBtn = document.getElementById('pam-complete-btn');

            if (subtitle) {
                subtitle.textContent = `Submitted ${app.submitted_long} · ${app.code}`;
            }

            if (form) {
                form.action = app.update_url;
                form.dataset.appId = String(app.id);
                form.onsubmit = function(event) {
                    event.preventDefault();
                    const nextStatus = event.submitter && event.submitter.value ? event.submitter.value : 'under_review';
                    const reasonVal = reasonInput ? reasonInput.value : '';
                    submitProviderApplicationDecisionInstant(app.id, nextStatus, reasonVal);
                };
            }

            if (reasonInput) {
                reasonInput.value = app.rejection_reason || '';
            }

            if (completeBtn) {
                if (app.is_paid && app.status !== 'completed') {
                    completeBtn.classList.remove('hidden');
                } else {
                    completeBtn.classList.add('hidden');
                }
            }

            const row = (label, value) => `
                <div class="flex items-start justify-between gap-4 py-2.5 border-b border-stone-100 last:border-b-0">
                    <span class="text-xs text-zinc-500 font-medium shrink-0">${escapeProviderHtml(label)}</span>
                    <span class="text-xs sm:text-sm font-bold text-zinc-900 text-right">${escapeProviderHtml(value)}</span>
                </div>
            `;

            const extraCommentsHtml = app.additional_comments
                ? `<div class="pt-3 mt-3 border-t border-stone-100">
                        <span class="block text-[11px] font-bold text-zinc-400 uppercase tracking-wider mb-1">Additional Notes</span>
                        <p class="text-xs sm:text-sm text-zinc-700 leading-relaxed">${escapeProviderHtml(app.additional_comments)}</p>
                   </div>`
                : '';

            if (sections) {
                sections.innerHTML = `
                    <div class="bg-white rounded-3xl p-5 sm:p-6 border border-stone-200 shadow-sm">
                        <div class="text-[11px] font-black uppercase tracking-widest text-zinc-400 mb-3">01. Applicant Details</div>
                        ${row('Full Name', app.applicant_name)}
                        ${row('Email', app.email)}
                        ${row('Phone Number', app.phone)}
                        ${row('Age', app.age)}
                        ${row('Address', app.address || 'Not provided')}
                        ${row('Emergency Contact', app.emergency_contact)}
                    </div>

                    <div class="bg-white rounded-3xl p-5 sm:p-6 border border-stone-200 shadow-sm">
                        <div class="text-[11px] font-black uppercase tracking-widest text-zinc-400 mb-3">02. Living Environment</div>
                        ${row('Accommodation Type', app.accommodation_type)}
                        ${row('Secure Outdoor Space', app.has_outdoor_space)}
                        ${row('Household Members', app.household_members)}
                        ${row('Everyone Agrees', app.household_agrees)}
                        ${row('Landlord Permission', app.landlord_permission)}
                    </div>

                    <div class="bg-white rounded-3xl p-5 sm:p-6 border border-stone-200 shadow-sm">
                        <div class="text-[11px] font-black uppercase tracking-widest text-zinc-400 mb-3">03. Pet Experience</div>
                        ${row('Owned a Dog Before', app.previous_dog_experience)}
                        ${row('Currently Has Other Pets', app.has_other_pets)}
                        ${row('Primary Caregiver', app.care_responsibility)}
                        ${row('Hours Alone Per Day', app.dog_alone_hours)}
                        ${row('Travel Care Plan', app.travel_care_plan)}
                        ${row('Financial Readiness', app.financial_readiness)}
                    </div>

                    <div class="bg-white rounded-3xl p-5 sm:p-6 border border-stone-200 shadow-sm">
                        <div class="text-[11px] font-black uppercase tracking-widest text-zinc-400 mb-3">04. Adoption Motivation</div>
                        <p class="text-xs sm:text-sm text-zinc-700 leading-relaxed">"${escapeProviderHtml(app.adoption_reason)}"</p>
                        ${extraCommentsHtml}
                    </div>

                    <div class="bg-white rounded-3xl p-5 sm:p-6 border border-stone-200 shadow-sm">
                        <div class="text-[11px] font-black uppercase tracking-widest text-zinc-400 mb-3">05. Requested Dog</div>
                        <div class="flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3.5 min-w-0">
                                <img src="${escapeProviderHtml(app.dog_image)}" alt="${escapeProviderHtml(app.dog_name)}" class="w-14 h-14 rounded-2xl object-cover border border-stone-200 shrink-0">
                                <div class="min-w-0">
                                    <div class="text-sm sm:text-base font-black text-zinc-900 truncate">${escapeProviderHtml(app.dog_name)}</div>
                                    <div class="text-xs text-zinc-500 truncate">${escapeProviderHtml(app.dog_code)} · ${escapeProviderHtml(app.dog_breed)} · ${escapeProviderHtml(app.dog_gender)}</div>
                                </div>
                            </div>
                            <span class="text-sm font-black text-[#b4533c] shrink-0">$${escapeProviderHtml(app.dog_fee)}</span>
                        </div>
                    </div>
                `;
            }

            const scrollEl = document.getElementById('pam-scroll');
            if (scrollEl) {
                scrollEl.scrollTop = 0;
            }
            if (modal) {
                modal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }
            if (scrollEl) {
                scrollEl.scrollTop = 0;
                scrollEl.focus({ preventScroll: true });
                requestAnimationFrame(() => {
                    scrollEl.scrollTop = 0;
                });
            }
        }

        function closeProviderApplicationModal() {
            const modal = document.getElementById('provider-app-modal');
            const scrollEl = document.getElementById('pam-scroll');
            if (modal) {
                modal.classList.add('hidden');
            }
            if (scrollEl) {
                scrollEl.scrollTop = 0;
            }
            document.body.classList.remove('overflow-hidden');
        }

        function providerAppUiMeta(status, isPaid) {
            const normalized = status === 'declined' ? 'rejected' : (status || 'pending');
            if (normalized === 'approved') {
                return {
                    status: 'approved',
                    label: 'Approved',
                    summary: isPaid ? 'Payment confirmed — ready for handover.' : 'Approved — waiting for adopter payment.',
                    badgeClass: 'bg-[#f3ddd1]/55 text-[#b4533c] border border-[#b4533c]/20',
                };
            }
            if (normalized === 'under_review') {
                return {
                    status: 'under_review',
                    label: 'Under Review',
                    summary: 'Currently under review by your sanctuary.',
                    badgeClass: 'bg-stone-100 text-zinc-700 border border-stone-200',
                };
            }
            if (normalized === 'completed') {
                return {
                    status: 'completed',
                    label: 'Completed',
                    summary: 'Completed and dog handed over.',
                    badgeClass: 'bg-[#f3ddd1]/55 text-[#b4533c] border border-[#b4533c]/20',
                };
            }
            if (normalized === 'rejected') {
                return {
                    status: 'rejected',
                    label: 'Rejected',
                    summary: 'Application declined.',
                    badgeClass: 'bg-red-50 text-red-700 border border-red-200',
                };
            }
            return {
                status: 'pending',
                label: 'Pending Review',
                summary: 'Waiting for your review and decision.',
                badgeClass: 'bg-stone-100 text-zinc-700 border border-stone-200',
            };
        }

        function applyProviderAppCardState(appId, status, rejectionReason) {
            const app = providerAppsById[appId];
            if (!app) {
                return;
            }
            const meta = providerAppUiMeta(status, !!app.is_paid);
            app.status = meta.status;
            app.status_label = meta.label;
            if (rejectionReason !== undefined) {
                app.rejection_reason = rejectionReason;
            }

            const card = document.querySelector(`[data-provider-app-card="${appId}"]`);
            if (card) {
                const summaryEl = card.querySelector('[data-app-status-summary]');
                const badgeEl = card.querySelector('[data-app-status-label]');
                if (summaryEl) {
                    summaryEl.textContent = meta.summary;
                }
                if (badgeEl) {
                    badgeEl.textContent = meta.label;
                    badgeEl.className = `px-3.5 py-1 rounded-full text-xs font-bold shrink-0 ${meta.badgeClass}`;
                }
            }
        }

        async function submitProviderApplicationDecisionInstant(appId, nextStatus, rejectionReason) {
            const app = providerAppsById[appId];
            if (!app) {
                return;
            }
            if (nextStatus === 'completed' && !app.is_paid) {
                return;
            }

            const prevStatus = app.status;
            const prevReason = app.rejection_reason;

            closeProviderApplicationModal();
            applyProviderAppCardState(appId, nextStatus, nextStatus === 'rejected' ? rejectionReason : prevReason);

            try {
                const res = await fetch(app.update_url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': notifCsrf,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({
                        status: nextStatus,
                        rejection_reason: rejectionReason,
                    }),
                    keepalive: true,
                });
                if (!res.ok) {
                    throw new Error('Application decision failed');
                }
            } catch (e) {
                applyProviderAppCardState(appId, prevStatus, prevReason);
            }
        }

        let activeProviderStatus = 'all';
        let providerCurrentPage = 1;
        const providerPageSize = 12;

        function setProviderStatusFilter(status) {
            activeProviderStatus = status;
            providerCurrentPage = 1;
            const statusSelect = document.getElementById('provider-status-select');
            if (statusSelect && statusSelect.value !== status) {
                statusSelect.value = status;
            }
            document.querySelectorAll('.provider-status-btn').forEach(btn => {
                const isSelected = btn.dataset.status === status;
                btn.className = isSelected
                    ? 'provider-status-btn px-3 py-1.5 rounded-full text-[11px] font-bold bg-[#b4533c] text-white transition'
                    : 'provider-status-btn px-3 py-1.5 rounded-full text-[11px] font-bold bg-white text-zinc-600 border border-stone-200 hover:border-[#b4533c] transition';
            });
            applyProviderDogFilters();
        }

        function changeProviderPage(delta) {
            providerCurrentPage = Math.max(1, providerCurrentPage + delta);
            applyProviderDogFilters(false);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function escapeProviderHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function renderProviderDogCardHtml(dog) {
            const photos = Array.isArray(dog.photos) && dog.photos.length > 0
                ? dog.photos
                : [dog.image || '/images/auth-dog-side.jpg'];
            const primaryPhoto = escapeProviderHtml(photos[0] || '/images/auth-dog-side.jpg');
            const badges = (photos.length > 1 || dog.video_url)
                ? `<div class="absolute bottom-3 right-3 flex items-center gap-1.5">
                        ${photos.length > 1 ? `<span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-black/65 text-white">📷 ${photos.length}</span>` : ''}
                        ${dog.video_url ? `<span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-black/65 text-white">🎬 Video</span>` : ''}
                   </div>`
                : '';

            return `
                <div onclick="openDogDetailModal(${dog.id})"
                     class="bg-white rounded-3xl overflow-hidden border border-stone-200 shadow-sm hover:shadow-xl hover:border-[#b4533c]/60 transition-all flex flex-col justify-between cursor-pointer group">
                    <div>
                        <div class="relative overflow-hidden bg-stone-100">
                            <img src="${primaryPhoto}" alt="${escapeProviderHtml(dog.name)}" loading="lazy" decoding="async" class="w-full h-60 object-cover group-hover:scale-105 transition-transform duration-300">
                            ${badges}
                        </div>
                        <div class="p-6 sm:p-7 space-y-3">
                            <h3 class="text-2xl font-black text-zinc-900 group-hover:text-[#b4533c] transition-colors truncate">${escapeProviderHtml(dog.name)}</h3>
                            <div class="text-sm text-zinc-600 space-y-2 pt-1">
                                <div><span class="font-bold text-zinc-800">Breed:</span> ${escapeProviderHtml(dog.breed)}</div>
                                <div><span class="font-bold text-zinc-800">Gender:</span> ${escapeProviderHtml(dog.gender || 'Male')}</div>
                                <div><span class="font-bold text-zinc-800">Age:</span> ${escapeProviderHtml(dog.age)}</div>
                                <div><span class="font-bold text-zinc-800">Location:</span> ${escapeProviderHtml([dog.city, dog.country].filter(Boolean).join(', '))}</div>
                            </div>
                        </div>
                    </div>
                    <div onclick="event.stopPropagation()" class="px-6 sm:px-7 pb-6 pt-1">
                        <button type="button" onclick="openDogDetailModal(${dog.id})" class="w-full py-3 px-4 rounded-xl text-sm font-bold bg-stone-100 hover:bg-slate-200 text-zinc-800 border border-stone-200 transition">
                            View More
                        </button>
                    </div>
                </div>
            `;
        }

        function applyProviderDogFilters(resetPage = true) {
            if (resetPage) {
                providerCurrentPage = 1;
            }
            const grid = document.getElementById('provider-dogs-grid');
            if (!grid) {
                return;
            }
            const searchInput = document.getElementById('provider-dog-search');
            const query = (searchInput ? searchInput.value : '').trim().toLowerCase();
            const emptyState = document.getElementById('provider-dogs-empty');
            const paginationWrap = document.getElementById('provider-dogs-pagination');
            const pageInfo = document.getElementById('provider-dogs-page-info');
            const prevBtn = document.getElementById('provider-prev-page');
            const nextBtn = document.getElementById('provider-next-page');

            const matching = providerDogsList.filter(dog => {
                const status = dog.status || 'available';
                const haystack = `${dog.name || ''} ${dog.breed || ''} ${dog.gender || ''} ${dog.city || ''} ${dog.country || ''} ${dog.age || ''}`.toLowerCase();
                const matchesStatus = activeProviderStatus === 'all' || status === activeProviderStatus;
                const matchesQuery = !query || haystack.includes(query);
                return matchesStatus && matchesQuery;
            });

            const totalMatching = matching.length;
            const totalPages = Math.max(1, Math.ceil(totalMatching / providerPageSize));
            if (providerCurrentPage > totalPages) {
                providerCurrentPage = totalPages;
            }

            const startIdx = (providerCurrentPage - 1) * providerPageSize;
            const endIdx = startIdx + providerPageSize;
            const pageSlice = matching.slice(startIdx, endIdx);

            if (totalMatching > 0) {
                grid.innerHTML = pageSlice.map(renderProviderDogCardHtml).join('');
            } else {
                grid.innerHTML = '';
            }

            if (emptyState) {
                emptyState.classList.toggle('hidden', totalMatching > 0);
            }

            if (paginationWrap) {
                paginationWrap.classList.toggle('hidden', totalMatching <= providerPageSize);
                if (pageInfo && totalMatching > 0) {
                    const shownEnd = Math.min(endIdx, totalMatching);
                    pageInfo.textContent = `Showing ${startIdx + 1}–${shownEnd} of ${totalMatching} dogs (Page ${providerCurrentPage} of ${totalPages})`;
                }
                if (prevBtn) prevBtn.disabled = providerCurrentPage <= 1;
                if (nextBtn) nextBtn.disabled = providerCurrentPage >= totalPages;
            }
        }

        function openDogDetailModal(dogId) {
            const dog = providerDogsById[dogId];
            if (!dog) {
                return;
            }
            populateDogDetailModal({
                ...dog,
                provider_name: dog.provider_name || '{{ addslashes($user->name) }}'
            });

            const modifyBtn = document.getElementById('detail-modify-btn');
            if (modifyBtn) {
                modifyBtn.onclick = function() {
                    closeDogDetailModal();
                    openDogFormModal(dog.id);
                };
            }

            const deleteForm = document.getElementById('detail-delete-form');
            if (deleteForm) {
                deleteForm.action = `/provider/dogs/${dog.id}`;
                deleteForm.dataset.dogId = String(dog.id);
                deleteForm.onsubmit = function(event) {
                    event.preventDefault();
                    deleteProviderDogInstant(dog.id);
                };
            }

            const modal = document.getElementById('dog-detail-modal');
            if (modal) {
                modal.classList.remove('hidden');
            }
        }

        function updateProviderAllCountLabel() {
            const allBtn = document.querySelector('.provider-status-btn[data-status="all"]');
            if (allBtn) {
                allBtn.textContent = `All (${providerDogsList.length})`;
                window.retranslateElement?.(allBtn);
            }
        }

        function upsertProviderDogCard(dog) {
            if (!dog) {
                return;
            }
            const resolvedId = dog.id ?? dog._id;
            if (!resolvedId) {
                return;
            }
            const normalizedDog = { ...dog, id: resolvedId };
            if (typeof normalizedDog.photos === 'string') {
                try {
                    normalizedDog.photos = JSON.parse(normalizedDog.photos);
                } catch (_) {}
            }
            const idx = providerDogsList.findIndex(d => Number(d.id) === Number(resolvedId));
            if (idx !== -1) {
                providerDogsList[idx] = normalizedDog;
            } else {
                providerDogsList.unshift(normalizedDog);
            }
            providerDogsById[resolvedId] = normalizedDog;
            updateProviderAllCountLabel();
            applyProviderDogFilters(idx === -1);
            const grid = document.getElementById('provider-dogs-grid');
            if (grid) {
                window.retranslateElement?.(grid);
            }
        }

        async function deleteProviderDogInstant(dogId) {
            const idx = providerDogsList.findIndex(d => Number(d.id) === Number(dogId));
            const snapshot = idx !== -1 ? providerDogsList[idx] : providerDogsById[dogId];
            if (!snapshot) {
                return;
            }

            closeDogDetailModal();

            if (idx !== -1) {
                providerDogsList.splice(idx, 1);
            }
            delete providerDogsById[dogId];
            updateProviderAllCountLabel();
            applyProviderDogFilters(false);

            try {
                const res = await fetch(`/provider/dogs/${dogId}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': notifCsrf,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    keepalive: true,
                });
                if (!res.ok) {
                    throw new Error('Delete failed');
                }
            } catch (e) {
                if (idx !== -1) {
                    providerDogsList.splice(idx, 0, snapshot);
                } else {
                    providerDogsList.unshift(snapshot);
                }
                providerDogsById[dogId] = snapshot;
                updateProviderAllCountLabel();
                applyProviderDogFilters(false);
            }
        }

        function toggleProfileEdit(showEdit) {
            const viewCard = document.getElementById('profile-view-card');
            const editForm = document.getElementById('profile-edit-form');
            if (viewCard && editForm) {
                viewCard.classList.toggle('hidden', !!showEdit);
                editForm.classList.toggle('hidden', !showEdit);
            }
        }

        async function deleteProviderApplicationInstant(appId, actionUrl) {
            const card = document.querySelector(`[data-provider-app-card="${appId}"]`);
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
                        'X-CSRF-TOKEN': notifCsrf,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    keepalive: true,
                });
                if (!res.ok) {
                    throw new Error('Delete application failed');
                }
                delete providerAppsById[appId];
            } catch (e) {
                if (card && parent) {
                    parent.insertBefore(card, nextSibling);
                }
            }
        }

        const notifCsrf = @json(csrf_token());

        async function dismissDbNotification(id) {
            const item = document.getElementById(`db-notif-item-${id}`);
            if (item) item.remove();
            try {
                const res = await fetch(`/notifications/${id}/read`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': notifCsrf, 'Accept': 'application/json' }
                });
                if (res.ok) {
                    const data = await res.json();
                    updateBadgeNumber(data.unread_count);
                }
            } catch (e) {}
        }

        async function clearAllNotifications() {
            const dbList = document.getElementById('db-notifications-list');
            if (dbList) dbList.innerHTML = '';
            try {
                await fetch(@json(route('notifications.read-all')), {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': notifCsrf, 'Accept': 'application/json' }
                });
                updateBadgeNumber(0);
            } catch (e) {}
        }

        function updateBadgeNumber(count) {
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

        async function pollUnreadNotifications() {
            try {
                const res = await fetch(@json(route('notifications.unread-count')), { headers: { 'Accept': 'application/json' } });
                if (res.ok) {
                    const data = await res.json();
                    updateBadgeNumber(data.unread_count);
                }
            } catch (e) {}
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

        // Close language dropdown when clicking outside
        document.addEventListener('click', function (event) {
            const dropdown = document.getElementById('lang-dropdown');
            if (!dropdown || dropdown.classList.contains('hidden')) return;
            if (!dropdown.parentElement?.contains(event.target)) {
                dropdown.classList.add('hidden');
            }
        });

        // Initialize state on page load: dog filters & clean top scroll
        document.addEventListener('DOMContentLoaded', function() {

            // Restore search & status filter state if on provider dogs page
            const providerSearch = document.getElementById('provider-dog-search');
            if (providerSearch) {
                const savedQuery = sessionStorage.getItem('provider_dog_search');
                if (savedQuery !== null && !providerSearch.value) {
                    providerSearch.value = savedQuery;
                }
                const savedStatus = sessionStorage.getItem('provider_dog_status');
                if (savedStatus && ['all', 'available', 'pending', 'rehomed'].includes(savedStatus)) {
                    setProviderStatusFilter(savedStatus);
                } else {
                    applyProviderDogFilters();
                }
            }

            // Always open cleanly at the top
            window.scrollTo({ top: 0, behavior: 'instant' });
        });

        window.addEventListener('pageshow', function() {
            window.scrollTo({ top: 0, behavior: 'instant' });
        });

        window.addEventListener('beforeunload', function() {
            const providerSearch = document.getElementById('provider-dog-search');
            if (providerSearch) {
                sessionStorage.setItem('provider_dog_search', providerSearch.value);
                sessionStorage.setItem('provider_dog_status', activeProviderStatus);
            }
        });
    </script>

    <!-- Provider Payment Proof Screenshot Lightbox -->
    <div id="provider-proof-lightbox"
         onclick="if (event.target === this) closeProviderProofLightbox();"
         class="hidden fixed inset-0 z-[80] bg-black/80 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="relative max-w-lg w-full bg-white rounded-3xl overflow-hidden shadow-2xl">
            <div class="flex items-center justify-between px-5 py-3.5 border-b border-stone-200">
                <span class="text-xs font-black text-zinc-900">Client Payment Screenshot</span>
                <button type="button" onclick="closeProviderProofLightbox()" class="w-8 h-8 rounded-full bg-stone-100 hover:bg-stone-200 text-zinc-700 font-bold text-sm flex items-center justify-center cursor-pointer">&times;</button>
            </div>
            <div class="p-3 bg-stone-50 flex items-center justify-center max-h-[75vh] overflow-auto">
                <img id="provider-proof-lightbox-img" src="" alt="Client payment screenshot" class="max-w-full max-h-[70vh] rounded-2xl object-contain">
            </div>
        </div>
    </div>

    <script>
        function openProviderProofLightbox(src) {
            const modal = document.getElementById('provider-proof-lightbox');
            const img = document.getElementById('provider-proof-lightbox-img');
            if (modal && img && src) {
                img.src = src;
                modal.classList.remove('hidden');
            }
        }

        function closeProviderProofLightbox() {
            const modal = document.getElementById('provider-proof-lightbox');
            if (modal) modal.classList.add('hidden');
        }
    </script>

    @include('partials.site-translator')

</body>
</html>
