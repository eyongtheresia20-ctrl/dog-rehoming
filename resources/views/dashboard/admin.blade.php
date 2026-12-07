<!DOCTYPE html>
<html lang="en" class="h-full bg-[#fbf7f0]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard - Goldendoodle Rehoming</title>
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

    <!-- LEFT SIDEBAR / SLIDE BAR (Matches Client & Provider Dashboards) -->
    <aside id="dashboard-sidebar" class="fixed inset-y-0 left-0 w-72 md:w-64 lg:w-72 bg-white text-zinc-800 h-screen overflow-y-auto flex flex-col justify-between p-6 shrink-0 shadow-sm z-40 border-r border-stone-200 transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out">

        <div>
            <!-- Top Branding: Official App Logo -->
            <div class="mb-8 pt-2">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group focus:outline-none">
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
                <a href="{{ route('admin.dashboard') }}"
                   class="block px-4 py-2.5 rounded-xl transition-all {{ ($activeTab ?? 'home') === 'home' ? 'bg-[#f3ddd1]/55 text-[#b4533c] font-bold border border-[#b4533c]/20' : 'text-zinc-600 hover:text-zinc-900 hover:bg-stone-100' }}">
                    Home
                </a>

                <a href="{{ route('admin.dogs') }}"
                   class="block px-4 py-2.5 rounded-xl transition-all {{ ($activeTab ?? '') === 'dogs' ? 'bg-[#f3ddd1]/55 text-[#b4533c] font-bold border border-[#b4533c]/20' : 'text-zinc-600 hover:text-zinc-900 hover:bg-stone-100' }}">
                    Dogs
                </a>

                <a href="{{ route('admin.users') }}"
                   class="block px-4 py-2.5 rounded-xl transition-all {{ ($activeTab ?? '') === 'users' ? 'bg-[#f3ddd1]/55 text-[#b4533c] font-bold border border-[#b4533c]/20' : 'text-zinc-600 hover:text-zinc-900 hover:bg-stone-100' }}">
                    Users
                </a>

                <a href="{{ route('admin.applications') }}"
                   class="flex items-center justify-between px-4 py-2.5 rounded-xl transition-all {{ ($activeTab ?? '') === 'applications' ? 'bg-[#f3ddd1]/55 text-[#b4533c] font-bold border border-[#b4533c]/20' : 'text-zinc-600 hover:text-zinc-900 hover:bg-stone-100' }}">
                    <span>Adoption Applications</span>
                    @if (($pendingApplications ?? 0) > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-[#b4533c] text-white">{{ $pendingApplications }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.logs') }}"
                   class="block px-4 py-2.5 rounded-xl transition-all {{ ($activeTab ?? '') === 'logs' ? 'bg-[#f3ddd1]/55 text-[#b4533c] font-bold border border-[#b4533c]/20' : 'text-zinc-600 hover:text-zinc-900 hover:bg-stone-100' }}">
                    Activity Logs
                </a>
            </nav>
        </div>

        <!-- Bottom of Sidebar: Logout + Admin Profile Card -->
        <div class="pt-6 border-t border-stone-200 mt-8 space-y-3">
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

    <!-- RIGHT MAIN CONTENT AREA -->
    <div class="flex-1 min-w-0 flex flex-col min-h-screen md:ml-64 lg:ml-72">

        <!-- TOP BAR: Greeting, Mobile Menu Trigger, Language Selector & Notification Bell -->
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
                    <div class="text-sm sm:text-base font-black text-zinc-900 tracking-tight uppercase truncate">
                        GOOD MORNING {{ strtoupper(explode(' ', $user->name)[0]) }}
                    </div>
                </div>
            </div>

            <!-- Top Right Controls -->
            <div class="flex items-center gap-3">
                <!-- MULTI-LANGUAGE TOGGLE -->
                <div class="relative">
                    <button type="button"
                            onclick="document.getElementById('lang-dropdown').classList.toggle('hidden')"
                            class="px-3 py-1.5 rounded-full bg-stone-100 hover:bg-stone-200/80 border border-stone-200 text-xs font-bold text-zinc-800 flex items-center gap-1.5 transition shadow-sm focus:outline-none"
                            aria-label="Select language">
                        <span id="current-lang-flag">🌐</span>
                        <span id="current-lang-code" class="text-[11px] font-black uppercase">EN</span>
                        <svg class="w-3.5 h-3.5 text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div id="lang-dropdown" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-stone-200 p-2 z-50 text-xs max-h-72 overflow-y-auto space-y-1">
                        <div class="px-2 py-1 text-[10px] font-black uppercase text-zinc-400">Languages</div>
                        <button type="button" onclick="setAdminDashboardLanguage('en', '🇬🇧', 'EN')" class="w-full flex items-center justify-between px-3 py-2 text-zinc-700 hover:bg-[#f3ddd1]/55 rounded-xl font-bold transition">
                            <span class="flex items-center gap-2"><span>🇬🇧</span> English</span>
                            <span class="text-[10px] text-zinc-400">EN</span>
                        </button>
                        <button type="button" onclick="setAdminDashboardLanguage('fr', '🇫🇷', 'FR')" class="w-full flex items-center justify-between px-3 py-2 text-zinc-700 hover:bg-[#f3ddd1]/55 rounded-xl font-bold transition">
                            <span class="flex items-center gap-2"><span>🇫🇷</span> Français</span>
                            <span class="text-[10px] text-zinc-400">FR</span>
                        </button>
                        <button type="button" onclick="setAdminDashboardLanguage('es', '🇪🇸', 'ES')" class="w-full flex items-center justify-between px-3 py-2 text-zinc-700 hover:bg-[#f3ddd1]/55 rounded-xl font-bold transition">
                            <span class="flex items-center gap-2"><span>🇪🇸</span> Español</span>
                            <span class="text-[10px] text-zinc-400">ES</span>
                        </button>
                        <button type="button" onclick="setAdminDashboardLanguage('sw', '🇰🇪', 'SW')" class="w-full flex items-center justify-between px-3 py-2 text-zinc-700 hover:bg-[#f3ddd1]/55 rounded-xl font-bold transition">
                            <span class="flex items-center gap-2"><span>🇰🇪</span> Kiswahili</span>
                            <span class="text-[10px] text-zinc-400">SW</span>
                        </button>
                        <button type="button" onclick="setAdminDashboardLanguage('ha', '🇳🇬', 'HA')" class="w-full flex items-center justify-between px-3 py-2 text-zinc-700 hover:bg-[#f3ddd1]/55 rounded-xl font-bold transition">
                            <span class="flex items-center gap-2"><span>🇳🇬</span> Hausa</span>
                            <span class="text-[10px] text-zinc-400">HA</span>
                        </button>
                        <button type="button" onclick="setAdminDashboardLanguage('yo', '🇳🇬', 'YO')" class="w-full flex items-center justify-between px-3 py-2 text-zinc-700 hover:bg-[#f3ddd1]/55 rounded-xl font-bold transition">
                            <span class="flex items-center gap-2"><span>🇳🇬</span> Yorùbá</span>
                            <span class="text-[10px] text-zinc-400">YO</span>
                        </button>
                        <button type="button" onclick="setAdminDashboardLanguage('zu', '🇿🇦', 'ZU')" class="w-full flex items-center justify-between px-3 py-2 text-zinc-700 hover:bg-[#f3ddd1]/55 rounded-xl font-bold transition">
                            <span class="flex items-center gap-2"><span>🇿🇦</span> isiZulu</span>
                            <span class="text-[10px] text-zinc-400">ZU</span>
                        </button>
                        <button type="button" onclick="setAdminDashboardLanguage('am', '🇪🇹', 'AM')" class="w-full flex items-center justify-between px-3 py-2 text-zinc-700 hover:bg-[#f3ddd1]/55 rounded-xl font-bold transition">
                            <span class="flex items-center gap-2"><span>🇪🇹</span> አማርኛ</span>
                            <span class="text-[10px] text-zinc-400">AM</span>
                        </button>
                        <button type="button" onclick="setAdminDashboardLanguage('de', '🇩🇪', 'DE')" class="w-full flex items-center justify-between px-3 py-2 text-zinc-700 hover:bg-[#f3ddd1]/55 rounded-xl font-bold transition">
                            <span class="flex items-center gap-2"><span>🇩🇪</span> Deutsch</span>
                            <span class="text-[10px] text-zinc-400">DE</span>
                        </button>
                        <button type="button" onclick="setAdminDashboardLanguage('ar', '🇸🇦', 'AR')" class="w-full flex items-center justify-between px-3 py-2 text-zinc-700 hover:bg-[#f3ddd1]/55 rounded-xl font-bold transition">
                            <span class="flex items-center gap-2"><span>🇸🇦</span> العربية</span>
                            <span class="text-[10px] text-zinc-400">AR</span>
                        </button>
                    </div>
                </div>

                <!-- NOTIFICATION BELL LINK (Opens dedicated Notifications view) -->
                <a href="{{ route('admin.notifications') }}"
                   class="relative w-10 h-10 rounded-full border flex items-center justify-center shadow-xs transition-all focus:outline-none {{ ($activeTab ?? '') === 'notifications' ? 'bg-[#b4533c] border-[#b4533c] text-white' : 'bg-stone-100 hover:bg-stone-200 border-stone-200 text-zinc-700' }}"
                   aria-label="View notifications">
                    <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                        <path d="M12 22c1.1 0 2-.9 2-2h-4c0 1.1.89 2 2 2zm6-6v-5c0-3.07-1.64-5.64-4.5-6.32V4c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5v.68C7.63 5.36 6 7.92 6 11v5l-2 2v1h16v-1l-2-2z"/>
                    </svg>

                    <!-- Notification Badge (Live DB unread count) -->
                    <span id="notif-badge" class="{{ ($unreadNotificationsCount ?? $pendingApplications ?? 0) > 0 ? '' : 'hidden' }} absolute -top-1 -right-1 w-4 h-4 bg-[#b4533c] text-white text-[9px] font-black rounded-full flex items-center justify-center border-2 border-white">
                        {{ $unreadNotificationsCount ?? $pendingApplications ?? 0 }}
                    </span>
                </a>
            </div>
        </header>

        <!-- DYNAMIC CONTENT BY TAB -->
        <main class="flex-1 p-6 sm:p-10 space-y-8">

            <!-- Flash Errors -->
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
            <!-- TAB 1: ADMIN HOME OVERVIEW (Matches Client & Provider)   -->
            <!-- ======================================================== -->
            @if (($activeTab ?? 'home') === 'home')

                <!-- 3 SUMMARY STAT CARDS -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <a href="{{ route('admin.dogs') }}" class="bg-white rounded-3xl p-6 border border-stone-200/90 shadow-sm hover:shadow-md transition-all block">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-black uppercase tracking-wider text-zinc-900">Dogs</span>
                            <span class="w-8 h-8 rounded-full bg-[#f3ddd1]/55 text-[#b4533c] font-black text-xs flex items-center justify-center">🐕</span>
                        </div>
                        <div class="text-4xl font-black text-zinc-900 mt-3">{{ $totalDogs ?? 0 }}</div>
                        <p class="text-[11px] text-zinc-500 mt-1 font-medium">Available &amp; rehomed dogs</p>
                    </a>

                    <a href="{{ route('admin.users') }}" class="bg-white rounded-3xl p-6 border border-stone-200/90 shadow-sm hover:shadow-md transition-all block">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-black uppercase tracking-wider text-zinc-900">Users</span>
                            <span class="w-8 h-8 rounded-full bg-[#fbf7f0] border border-stone-200 text-zinc-700 font-black text-xs flex items-center justify-center">👥</span>
                        </div>
                        <div class="text-4xl font-black text-zinc-900 mt-3">{{ $totalUsers ?? 0 }}</div>
                        <p class="text-[11px] text-zinc-500 mt-1 font-medium">{{ $totalClients ?? 0 }} clients &middot; {{ $totalProviders ?? 0 }} providers</p>
                    </a>

                    <a href="{{ route('admin.applications') }}" class="bg-white rounded-3xl p-6 border border-stone-200/90 shadow-sm hover:shadow-md transition-all block">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-black uppercase tracking-wider text-[#b4533c]">Applications</span>
                            <span class="w-8 h-8 rounded-full bg-[#f3ddd1]/55 text-[#b4533c] font-black text-xs flex items-center justify-center">📋</span>
                        </div>
                        <div class="text-4xl font-black text-[#b4533c] mt-3">{{ $totalApplications ?? 0 }}</div>
                        <p class="text-[11px] text-zinc-500 mt-1 font-medium">{{ $pendingApplications ?? 0 }} awaiting review</p>
                    </a>
                </div>

                @php
                    $weeklySeries = $activitySeries['weekly'] ?? [];
                    $monthlySeries = $activitySeries['monthly'] ?? [];
                @endphp

                <!-- PLATFORM ACTIVITY GRAPH (SMOOTH SVG LINE & AREA CHART: PER WEEK / PER MONTH) -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-stone-200/90 shadow-sm space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-stone-100">
                        <div>
                            <h2 class="text-base sm:text-lg font-black text-zinc-900 tracking-tight">Platform Activity Overview</h2>
                            <p id="admin-graph-subtitle" class="text-xs text-zinc-500 mt-0.5">
                                Weekly trends across listed dogs, applications, users, and logged events.
                            </p>
                        </div>

                        <div class="inline-flex items-center gap-1.5 bg-[#fbf7f0] p-1 rounded-full border border-stone-200 shrink-0 self-start sm:self-auto">
                            <button type="button"
                                    id="admin-graph-btn-weekly"
                                    onclick="setAdminGraphMode('weekly')"
                                    class="px-4 py-1.5 rounded-full text-xs font-bold bg-[#b4533c] text-white transition">
                                Per Week
                            </button>
                            <button type="button"
                                    id="admin-graph-btn-monthly"
                                    onclick="setAdminGraphMode('monthly')"
                                    class="px-4 py-1.5 rounded-full text-xs font-bold text-zinc-600 hover:text-zinc-900 transition">
                                Per Month
                            </button>
                        </div>
                    </div>

                    <!-- Metric Selector Pills + Selected Period Readout -->
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 text-xs">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <button type="button" data-metric="all" onclick="setAdminGraphMetric('all')" class="admin-graph-metric-btn px-3 py-1.5 rounded-full text-[11px] font-bold bg-[#b4533c] text-white transition">All Activity</button>
                            <button type="button" data-metric="applications" onclick="setAdminGraphMetric('applications')" class="admin-graph-metric-btn px-3 py-1.5 rounded-full text-[11px] font-bold bg-[#fbf7f0] text-zinc-700 border border-stone-200 hover:border-[#b4533c] transition">Applications</button>
                            <button type="button" data-metric="dogs" onclick="setAdminGraphMetric('dogs')" class="admin-graph-metric-btn px-3 py-1.5 rounded-full text-[11px] font-bold bg-[#fbf7f0] text-zinc-700 border border-stone-200 hover:border-[#b4533c] transition">Dogs Listed</button>
                            <button type="button" data-metric="users" onclick="setAdminGraphMetric('users')" class="admin-graph-metric-btn px-3 py-1.5 rounded-full text-[11px] font-bold bg-[#fbf7f0] text-zinc-700 border border-stone-200 hover:border-[#b4533c] transition">New Users</button>
                            <button type="button" data-metric="events" onclick="setAdminGraphMetric('events')" class="admin-graph-metric-btn px-3 py-1.5 rounded-full text-[11px] font-bold bg-[#fbf7f0] text-zinc-700 border border-stone-200 hover:border-[#b4533c] transition">Activity Events</button>
                        </div>

                        <div id="admin-graph-period-badge" class="px-3.5 py-1.5 rounded-full bg-[#f3ddd1]/55 text-[#b4533c] text-[11px] font-bold self-start md:self-auto">
                            Current Period
                        </div>
                    </div>

                    <!-- Smooth SVG Trend Chart -->
                    <div class="w-full overflow-hidden">
                        <svg id="admin-activity-svg" viewBox="0 0 680 230" class="w-full h-56 sm:h-64" role="img" aria-label="Platform activity line chart"></svg>
                    </div>

                    <!-- Clean 4-Metric Period Readout Row -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2 border-t border-stone-100">
                        <div class="p-3.5 rounded-2xl bg-[#fbf7f0] border border-stone-200/80">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-zinc-500 block">Applications</span>
                            <span id="admin-readout-applications" class="text-xl font-black text-[#c97a63] mt-0.5 block">0</span>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-[#fbf7f0] border border-stone-200/80">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-zinc-500 block">Dogs Listed</span>
                            <span id="admin-readout-dogs" class="text-xl font-black text-[#b4533c] mt-0.5 block">0</span>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-[#fbf7f0] border border-stone-200/80">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-zinc-500 block">New Users</span>
                            <span id="admin-readout-users" class="text-xl font-black text-[#7c3322] mt-0.5 block">0</span>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-[#fbf7f0] border border-stone-200/80">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-zinc-500 block">Activity Events</span>
                            <span id="admin-readout-events" class="text-xl font-black text-zinc-900 mt-0.5 block">0</span>
                        </div>
                    </div>
                </div>

            <!-- ======================================================== -->
            <!-- TAB 2: ADMIN DOGS MANAGEMENT                             -->
            <!-- ======================================================== -->
            @elseif (($activeTab ?? '') === 'dogs')

                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="flex flex-col sm:flex-row sm:items-center gap-3 flex-1">
                        <div class="relative flex-1 sm:max-w-sm">
                            <svg class="w-4 h-4 text-zinc-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 105.64 5.64a7.5 7.5 0 0010.61 10.61z" />
                            </svg>
                            <input type="text"
                                   id="admin-dog-search"
                                   oninput="applyAdminDogFilters()"
                                   placeholder="Search dogs by name, breed, city, provider..."
                                   class="w-full text-xs pl-10 pr-4 py-2.5 rounded-full border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#b4533c] bg-white shadow-inner">
                        </div>

                        <div class="flex flex-wrap items-center gap-1.5">
                            <button type="button" data-status="all" onclick="setAdminDogStatusFilter('all')" class="admin-dog-status-btn px-3.5 py-1.5 rounded-full text-[11px] font-bold bg-[#b4533c] text-white transition">All ({{ $dogs->count() }})</button>
                            <button type="button" data-status="available" onclick="setAdminDogStatusFilter('available')" class="admin-dog-status-btn px-3.5 py-1.5 rounded-full text-[11px] font-bold bg-white text-zinc-600 border border-stone-200 hover:border-[#b4533c] transition">Available</button>
                            <button type="button" data-status="pending" onclick="setAdminDogStatusFilter('pending')" class="admin-dog-status-btn px-3.5 py-1.5 rounded-full text-[11px] font-bold bg-white text-zinc-600 border border-stone-200 hover:border-[#b4533c] transition">Pending</button>
                            <button type="button" data-status="rehomed" onclick="setAdminDogStatusFilter('rehomed')" class="admin-dog-status-btn px-3.5 py-1.5 rounded-full text-[11px] font-bold bg-white text-zinc-600 border border-stone-200 hover:border-[#b4533c] transition">Rehomed</button>
                        </div>
                    </div>

                    <div id="admin-dogs-count-label" class="text-xs font-bold text-zinc-500"></div>
                </div>

                <div id="admin-dogs-grid" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-7"></div>

                <div id="admin-dogs-pagination" class="flex items-center justify-between pt-2"></div>

                <div id="admin-dogs-empty" class="hidden text-center py-12 text-zinc-500 bg-white rounded-3xl border border-stone-200 text-sm">
                    No dogs match your current search or filter.
                </div>

            <!-- ======================================================== -->
            <!-- TAB 3: ADMIN USERS MANAGEMENT                            -->
            <!-- ======================================================== -->
            @elseif (($activeTab ?? '') === 'users')

                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="flex flex-wrap items-center gap-1.5">
                        <button type="button" data-role="all" onclick="setAdminUserRoleFilter('all')" class="admin-user-role-btn px-3.5 py-1.5 rounded-full text-[11px] font-bold bg-[#b4533c] text-white transition">All Users ({{ $users->count() }})</button>
                        <button type="button" data-role="client" onclick="setAdminUserRoleFilter('client')" class="admin-user-role-btn px-3.5 py-1.5 rounded-full text-[11px] font-bold bg-white text-zinc-600 border border-stone-200 hover:border-[#b4533c] transition">Clients</button>
                        <button type="button" data-role="provider" onclick="setAdminUserRoleFilter('provider')" class="admin-user-role-btn px-3.5 py-1.5 rounded-full text-[11px] font-bold bg-white text-zinc-600 border border-stone-200 hover:border-[#b4533c] transition">Providers</button>
                        <button type="button" data-role="admin" onclick="setAdminUserRoleFilter('admin')" class="admin-user-role-btn px-3.5 py-1.5 rounded-full text-[11px] font-bold bg-white text-zinc-600 border border-stone-200 hover:border-[#b4533c] transition">Admins</button>
                    </div>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                        <input type="text"
                               id="admin-user-search"
                               oninput="applyAdminUserFilters()"
                               placeholder="Search name, email, phone, city..."
                               class="text-xs px-4 py-2.5 rounded-full border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#b4533c] w-full sm:w-64 bg-white">
                        <button type="button"
                                onclick="openAdminAddUserModal()"
                                class="px-5 py-2.5 rounded-full text-xs font-bold bg-[#b4533c] hover:bg-[#923f2b] text-white shadow-xs transition shrink-0">
                            + Add User
                        </button>
                    </div>
                </div>

                <div class="bg-white rounded-3xl p-5 sm:p-6 border border-stone-200/90 shadow-sm overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-stone-200 text-zinc-400 font-bold uppercase tracking-wider text-[10px]">
                                <th class="pb-3 pr-4">User</th>
                                <th class="pb-3 pr-4">Role</th>
                                <th class="pb-3 pr-4">Contact</th>
                                <th class="pb-3 pr-4">Location</th>
                                <th class="pb-3 pr-4">Joined</th>
                                <th class="pb-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            @foreach ($users as $u)
                                <tr class="admin-user-row hover:bg-[#fbf7f0]/60 transition-colors"
                                    data-role="{{ $u->role }}"
                                    data-search="{{ strtolower($u->name.' '.$u->email.' '.$u->role.' '.($u->phone ?? '').' '.($u->city ?? '')) }}">
                                    <td class="py-3.5 pr-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-[#f3ddd1]/55 text-[#b4533c] font-black text-[11px] flex items-center justify-center shrink-0">
                                                {{ strtoupper(substr($u->name, 0, 2)) }}
                                            </div>
                                            <div>
                                                <div class="font-bold text-zinc-900">{{ $u->name }}</div>
                                                <div class="text-[11px] text-zinc-500">{{ $u->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3.5 pr-4">
                                        @if ($u->role === 'admin')
                                            <span data-user-role-badge class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-[#f3ddd1]/70 text-[#b4533c]">
                                                Admin
                                            </span>
                                        @elseif ($u->role === 'provider')
                                            <span data-user-role-badge class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-[#f3ddd1]/55 text-[#b4533c]">
                                                Dog Provider
                                            </span>
                                        @else
                                            <span data-user-role-badge class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-stone-100 text-zinc-700">
                                                Client Adopter
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 pr-4 text-zinc-600">{{ $u->phone ?? '—' }}</td>
                                    <td class="py-3.5 pr-4 text-zinc-600">{{ $u->city ?? '—' }}</td>
                                    <td class="py-3.5 pr-4 text-zinc-400 text-[11px]">{{ $u->created_at->format('M d, Y') }}</td>
                                    <td class="py-3.5 text-right">
                                        <div class="inline-flex items-center gap-2">
                                            <form method="POST" action="{{ route('admin.users.role', $u) }}" class="inline-flex items-center">
                                                @csrf
                                                <select name="role" onchange="updateAdminUserRoleInstant(this, this.form.action)"
                                                        class="text-xs font-semibold px-3 py-1.5 rounded-full border border-stone-300 bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                                                    <option value="client" {{ $u->role === 'client' ? 'selected' : '' }}>Client</option>
                                                    <option value="provider" {{ $u->role === 'provider' ? 'selected' : '' }}>Provider</option>
                                                    <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                                </select>
                                            </form>
                                            @if ($u->id !== $user->id)
                                                <form method="POST" action="{{ route('admin.users.delete', $u) }}" onsubmit="event.preventDefault(); deleteAdminUserInstant(this, this.action);">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="px-3 py-1.5 text-[11px] font-bold text-red-600 hover:bg-red-50 rounded-full border border-red-200 transition">
                                                        Delete
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div id="admin-users-empty" class="hidden py-10 text-center text-zinc-500 text-xs">
                        No users match your search or role filter.
                    </div>
                </div>

            <!-- ======================================================== -->
            <!-- TAB 4: ADMIN ADOPTION APPLICATIONS                       -->
            <!-- ======================================================== -->
            @elseif (($activeTab ?? '') === 'applications')

                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="flex flex-wrap items-center gap-1.5">
                        <button type="button" data-status="all" onclick="setAdminAppStatusFilter('all')" class="admin-app-status-btn px-3.5 py-1.5 rounded-full text-[11px] font-bold bg-[#b4533c] text-white transition">All ({{ $applications->count() }})</button>
                        <button type="button" data-status="pending" onclick="setAdminAppStatusFilter('pending')" class="admin-app-status-btn px-3.5 py-1.5 rounded-full text-[11px] font-bold bg-white text-zinc-600 border border-stone-200 hover:border-[#b4533c] transition">Pending</button>
                        <button type="button" data-status="under_review" onclick="setAdminAppStatusFilter('under_review')" class="admin-app-status-btn px-3.5 py-1.5 rounded-full text-[11px] font-bold bg-white text-zinc-600 border border-stone-200 hover:border-[#b4533c] transition">Under Review</button>
                        <button type="button" data-status="approved" onclick="setAdminAppStatusFilter('approved')" class="admin-app-status-btn px-3.5 py-1.5 rounded-full text-[11px] font-bold bg-white text-zinc-600 border border-stone-200 hover:border-[#b4533c] transition">Approved</button>
                        <button type="button" data-status="rejected" onclick="setAdminAppStatusFilter('rejected')" class="admin-app-status-btn px-3.5 py-1.5 rounded-full text-[11px] font-bold bg-white text-zinc-600 border border-stone-200 hover:border-[#b4533c] transition">Rejected</button>
                        <button type="button" data-status="completed" onclick="setAdminAppStatusFilter('completed')" class="admin-app-status-btn px-3.5 py-1.5 rounded-full text-[11px] font-bold bg-white text-zinc-600 border border-stone-200 hover:border-[#b4533c] transition">Completed</button>
                    </div>

                    <div class="flex items-center gap-3">
                        <input type="text"
                               id="admin-app-search"
                               oninput="applyAdminAppFilters()"
                               placeholder="Search APP ID, applicant, dog..."
                               class="text-xs px-4 py-2.5 rounded-full border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#b4533c] w-full sm:w-64 bg-white">
                    </div>
                </div>

                @php
                    $adminAppsPayload = [];
                @endphp

                @if ($applications->isEmpty())
                    <div class="bg-white rounded-3xl p-10 text-center border border-stone-200 shadow-sm">
                        <div class="text-4xl mb-3">📭</div>
                        <h3 class="text-base font-bold text-zinc-800">No applications submitted yet</h3>
                        <p class="text-xs text-zinc-500 mt-1">Submitted adoption applications across all sanctuary dogs will appear here.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
                        @foreach ($applications as $app)
                            @php
                                $dog = $app->dog;
                                $statusVal = $app->status === 'declined' ? 'rejected' : ($app->status ?? 'pending');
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
                                    'rejected' => 'Rejected',
                                    default => 'Pending Review',
                                };

                                $statusSummary = match ($statusVal) {
                                    'approved' => $isPaid ? 'Payment confirmed — ready for handover.' : 'Approved — waiting for adopter payment.',
                                    'under_review' => 'Currently under review by administrators.',
                                    'completed' => 'Completed and dog handed over.',
                                    'rejected' => 'Application rejected.',
                                    default => 'Waiting for review and decision.',
                                };

                                $statusBadgeClass = match ($statusVal) {
                                    'approved', 'completed' => 'bg-[#f3ddd1]/55 text-[#b4533c] border border-[#b4533c]/20',
                                    'rejected' => 'bg-red-50 text-red-700 border border-red-200',
                                    default => 'bg-stone-100 text-zinc-700 border border-stone-200',
                                };

                                $adminAppsPayload[$app->id] = [
                                    'id' => $app->id,
                                    'code' => $app->formattedCode(),
                                    'status' => $statusVal,
                                    'status_label' => $statusLabel,
                                    'submitted_long' => $submittedLongStr,
                                    'applicant_name' => $applicantName,
                                    'email' => $app->email ?? $app->applicant_email ?? 'N/A',
                                    'phone' => $app->phone ?? $app->applicant_phone ?? 'N/A',
                                    'age' => $app->age ? $app->age.' years' : ($app->date_of_birth ? $app->date_of_birth->format('d M Y') : 'Not specified'),
                                    'address' => trim(($app->address ?? '').($app->city ? ', '.$app->city : '').($app->country ? ', '.$app->country : ''), ', '),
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
                                    'payment_info' => $isPaid ? "{$app->payment->payment_method} · {$app->payment->transaction_reference}" : 'Not Paid',
                                    'update_url' => route('admin.applications.update', $app),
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

                            <div data-admin-app-card="{{ $app->id }}" class="admin-app-card bg-white rounded-3xl p-5 sm:p-6 border border-stone-200/90 shadow-sm flex flex-col justify-between space-y-5"
                                 data-status="{{ $statusVal }}"
                                 data-search="{{ strtolower($app->formattedCode().' '.$applicantName.' '.($app->email ?? $app->applicant_email).' '.($dog?->name ?? '').' '.($dog ? $dog->formattedCode() : '').' '.$statusVal) }}">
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
                                        <span class="block text-[10px] font-bold mt-0.5 {{ $isPaid ? 'text-[#b4533c]' : 'text-zinc-400' }}">
                                            {{ $isPaid ? 'Paid' : 'Not Paid' }}
                                        </span>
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
                                <div class="space-y-4 pt-1">
                                    <div class="flex items-center justify-between gap-3">
                                        <p data-app-status-summary class="text-xs text-zinc-500 font-medium">
                                            {{ $statusSummary }}
                                        </p>
                                        <span data-app-status-label class="px-3.5 py-1 rounded-full text-xs font-bold shrink-0 {{ $statusBadgeClass }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </div>

                                    <button type="button"
                                            onclick="openAdminApplicationModal({{ $app->id }})"
                                            class="w-full py-3.5 px-6 rounded-full text-sm font-bold bg-zinc-900 hover:bg-zinc-800 text-white shadow-sm transition flex items-center justify-center gap-2">
                                        View Full Application <span>&rarr;</span>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div id="admin-apps-empty" class="hidden text-center py-12 text-zinc-500 bg-white rounded-3xl border border-stone-200 text-sm">
                        No applications match your current search or filter.
                    </div>
                @endif

            <!-- ======================================================== -->
            <!-- TAB 5: ACTIVITY LOGS (Users Activities & Exact Times)    -->
            <!-- ======================================================== -->
            @elseif (($activeTab ?? '') === 'logs')

                <div class="flex flex-col sm:flex-row sm:items-center justify-end gap-2.5">
                    <input type="text"
                           id="admin-log-search"
                           oninput="applyAdminLogFilters()"
                           placeholder="Search user, action, description..."
                           class="text-xs px-4 py-2.5 rounded-full border border-stone-300 focus:outline-none focus:ring-2 focus:ring-[#b4533c] w-full sm:w-72 bg-white">
                    <select id="admin-log-role"
                            onchange="applyAdminLogFilters()"
                            class="text-xs font-semibold px-3.5 py-2.5 rounded-full border border-stone-300 bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                        <option value="all">All Roles</option>
                        <option value="client">Clients</option>
                        <option value="provider">Providers</option>
                        <option value="admin">Admins</option>
                    </select>
                </div>

                <div class="bg-white rounded-3xl p-5 sm:p-6 border border-stone-200/90 shadow-sm overflow-x-auto">
                    @if ($logs->isEmpty())
                        <div class="py-12 text-center text-zinc-500 text-xs">
                            No user activity has been recorded yet. Sign-ins, registrations, dog listings, adoption requests, and payments will be logged here with exact timestamps.
                        </div>
                    @else
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="border-b border-stone-200 text-zinc-400 font-bold uppercase tracking-wider text-[10px]">
                                    <th class="pb-3 pr-4">Date &amp; Time</th>
                                    <th class="pb-3 pr-4">User</th>
                                    <th class="pb-3 pr-4">Activity</th>
                                    <th class="pb-3 pr-4">Details</th>
                                    <th class="pb-3 text-right">IP</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100">
                                @foreach ($logs as $log)
                                    @php
                                        $roleLabel = ucfirst($log->actor_role ?? 'guest');
                                        $actionBadgeClass = match ($log->category) {
                                            'payments', 'applications' => 'bg-[#f3ddd1]/55 text-[#b4533c] border border-[#b4533c]/20',
                                            'users' => 'bg-[#f3ddd1]/70 text-[#b4533c] border border-[#b4533c]/20',
                                            default => 'bg-stone-100 text-zinc-700 border border-stone-200',
                                        };
                                    @endphp
                                    <tr class="admin-log-row hover:bg-[#fbf7f0]/60 transition-colors"
                                        data-category="{{ $log->category }}"
                                        data-role="{{ $log->actor_role ?? 'guest' }}"
                                        data-search="{{ strtolower(($log->actor_name ?? '').' '.($log->actor_email ?? '').' '.$log->action.' '.$log->category.' '.$log->description) }}">
                                        <td class="py-3.5 pr-4 whitespace-nowrap">
                                            <div class="font-bold text-zinc-900">{{ $log->created_at?->format('M d, Y') }}</div>
                                            <div class="text-[11px] text-zinc-500">{{ $log->created_at?->format('h:i:s A') }} &middot; {{ $log->created_at?->diffForHumans() }}</div>
                                        </td>
                                        <td class="py-3.5 pr-4">
                                            <div class="flex items-center gap-2.5">
                                                <div class="w-7 h-7 rounded-full bg-[#f3ddd1]/55 text-[#b4533c] font-black text-[10px] flex items-center justify-center shrink-0">
                                                    {{ strtoupper(substr($log->actor_name ?? 'U', 0, 2)) }}
                                                </div>
                                                <div>
                                                    <div class="font-bold text-zinc-900">{{ $log->actor_name ?? 'System' }}</div>
                                                    <div class="text-[10px] text-zinc-400">
                                                        {{ $log->actor_email ?? '—' }} &middot; <span class="font-semibold text-zinc-600">{{ $roleLabel }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3.5 pr-4 whitespace-nowrap">
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $actionBadgeClass }}">
                                                {{ str_replace('_', ' ', $log->action) }}
                                            </span>
                                        </td>
                                        <td class="py-3.5 pr-4 text-zinc-700 font-medium min-w-[260px]">
                                            {{ $log->description }}
                                        </td>
                                        <td class="py-3.5 text-right text-[11px] text-zinc-400 whitespace-nowrap">
                                            {{ $log->ip_address ?? '—' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div id="admin-logs-empty" class="hidden py-10 text-center text-zinc-500 text-xs">
                            No activity logs match your current filter.
                        </div>
                    @endif
                </div>

            <!-- ======================================================== -->
            <!-- TAB 6: ADMIN NOTIFICATIONS DASHBOARD                     -->
            <!-- ======================================================== -->
            @elseif (($activeTab ?? '') === 'notifications')

                @php
                    $adminDbNotifs = ($dbNotifications ?? collect())->values();
                @endphp

                <div class="flex items-center justify-between gap-4">
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-zinc-600 hover:text-[#b4533c] transition">
                        <span>&larr;</span> Back to Dashboard
                    </a>
                    <div class="flex items-center gap-3">
                        @if ($adminDbNotifs->isNotEmpty())
                            <button type="button" onclick="clearAdminNotifications()" class="text-xs font-bold text-zinc-500 hover:text-red-600 transition">
                                Clear Read ({{ $adminDbNotifs->count() }})
                            </button>
                        @endif
                        <a href="{{ route('admin.applications') }}" class="text-xs font-bold text-[#b4533c] hover:underline">
                            All Applications &rarr;
                        </a>
                        <a href="{{ route('admin.logs') }}" class="text-xs font-bold text-zinc-600 hover:text-[#b4533c] hover:underline">
                            Activity Logs &rarr;
                        </a>
                    </div>
                </div>

                @if ($adminDbNotifs->isNotEmpty())
                    <div id="admin-db-notifications-list" class="space-y-2.5">
                        @foreach ($adminDbNotifs as $notif)
                            <div id="admin-db-notif-{{ $notif->id }}" class="bg-white rounded-3xl p-4 sm:p-5 border border-[#b4533c]/25 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="min-w-0 space-y-0.5">
                                    <div class="text-xs sm:text-sm font-black text-zinc-900">{{ $notif->title }}</div>
                                    <p class="text-xs text-zinc-600">{{ $notif->message }}</p>
                                    <div class="text-[10px] text-zinc-400">{{ $notif->created_at?->diffForHumans() }}</div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    @if ($notif->link_url)
                                        <a href="{{ $notif->link_url }}" class="px-4 py-1.5 rounded-full text-xs font-bold bg-[#b4533c] hover:bg-[#923f2b] text-white transition">Open &rarr;</a>
                                    @endif
                                    <button type="button" onclick="dismissAdminDbNotification({{ $notif->id }})" class="w-8 h-8 rounded-full bg-stone-100 hover:bg-red-50 text-zinc-500 hover:text-red-600 font-bold flex items-center justify-center transition" title="Mark as read">&times;</button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Column 1: Adoption Request Alerts -->
                    <div class="bg-white rounded-3xl p-5 sm:p-6 border border-stone-200/90 shadow-sm space-y-4">
                        <div class="flex items-center justify-between pb-3 border-b border-stone-100">
                            <h2 class="text-base font-black text-zinc-900">Adoption Alerts</h2>
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-black bg-[#f3ddd1]/70 text-[#b4533c]">{{ $applications->count() }}</span>
                        </div>

                        <div class="space-y-3 max-h-[540px] overflow-y-auto pr-1">
                            @forelse ($applications as $app)
                                <a href="{{ route('admin.applications') }}" class="block p-4 rounded-2xl bg-[#fbf7f0] border border-stone-200/80 hover:border-[#b4533c]/30 transition">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-xs font-black text-zinc-900 truncate">{{ $app->full_name ?? $app->applicant_name }} &rarr; {{ $app->dog?->name ?? 'Dog' }}</span>
                                        <span class="text-[10px] text-zinc-400 shrink-0">{{ ($app->submitted_at ?? $app->created_at)?->diffForHumans() }}</span>
                                    </div>
                                    <div class="mt-1.5 flex items-center justify-between text-[11px]">
                                        <span class="text-zinc-500">{{ $app->formattedCode() }} &middot; {{ ($app->submitted_at ?? $app->created_at)?->format('M d, Y · h:i A') }}</span>
                                        <span class="px-2.5 py-0.5 rounded-full font-bold bg-white border border-stone-200 text-[#b4533c]">
                                            {{ ucfirst(str_replace('_', ' ', $app->status)) }}
                                        </span>
                                    </div>
                                </a>
                            @empty
                                <p class="text-xs text-zinc-500 text-center py-8">No adoption alerts yet.</p>
                            @endforelse
                        </div>
                    </div>

                    <!-- Column 2: Recent User Activity Alerts -->
                    <div class="bg-white rounded-3xl p-5 sm:p-6 border border-stone-200/90 shadow-sm space-y-4">
                        <div class="flex items-center justify-between pb-3 border-b border-stone-100">
                            <h2 class="text-base font-black text-zinc-900">Platform Activity Alerts</h2>
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-black bg-stone-100 text-zinc-700">{{ $logs->count() }}</span>
                        </div>

                        <div class="space-y-3 max-h-[540px] overflow-y-auto pr-1">
                            @forelse ($logs as $log)
                                <a href="{{ route('admin.logs') }}" class="block p-4 rounded-2xl bg-[#fbf7f0] border border-stone-200/80 hover:border-[#b4533c]/30 transition">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-xs font-black text-zinc-900 truncate">{{ $log->actor_name ?? 'User' }}</span>
                                        <span class="text-[10px] text-zinc-400 shrink-0">{{ $log->created_at?->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-xs text-zinc-600 mt-1">{{ $log->description }}</p>
                                    <div class="mt-1.5 text-[10px] text-zinc-400">
                                        {{ $log->created_at?->format('M d, Y · h:i:s A') }}
                                    </div>
                                </a>
                            @empty
                                <p class="text-xs text-zinc-500 text-center py-8">No platform activity alerts yet.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

            @endif

        </main>
    </div>

    <!-- ======================================================== -->
    <!-- ADMIN APPLICATION DETAILS & DECISION MODAL               -->
    <!-- ======================================================== -->
    <div id="admin-app-modal" class="hidden fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4" onclick="if (event.target === this) closeAdminApplicationModal();">
        <div id="aam-scroll" tabindex="-1" class="bg-[#fbf7f0] rounded-3xl max-w-2xl w-full max-h-[90vh] overflow-y-auto shadow-2xl border border-stone-200 flex flex-col outline-none">
            <!-- Modal Header -->
            <div class="sticky top-0 z-10 bg-white/95 backdrop-blur-xs px-6 py-5 border-b border-stone-200 flex items-center justify-between gap-4 rounded-t-3xl">
                <div>
                    <h2 class="text-lg sm:text-xl font-black text-zinc-900 tracking-tight">Application Details</h2>
                    <p id="aam-subtitle" class="text-xs text-zinc-500 font-medium mt-0.5"></p>
                </div>
                <button type="button"
                        onclick="closeAdminApplicationModal()"
                        class="w-9 h-9 rounded-full bg-stone-100 hover:bg-stone-200 text-zinc-600 font-bold flex items-center justify-center transition">
                    &times;
                </button>
            </div>

            <!-- Modal Body -->
            <div class="p-6 space-y-5 text-sm">
                <div id="aam-sections" class="space-y-5"></div>

                <!-- Administrator Decision Panel -->
                <div class="bg-white rounded-3xl p-5 sm:p-6 border border-stone-200 shadow-sm space-y-4">
                    <h3 class="text-base font-black text-zinc-900">Administrator Decision</h3>

                    <form id="aam-decision-form" method="POST" action="" class="space-y-3">
                        @csrf
                        <div>
                            <label for="aam-rejection-reason" class="block text-[11px] font-bold uppercase tracking-wider text-zinc-500 mb-1.5">
                                Decision Note or Rejection Reason (Optional)
                            </label>
                            <input type="text"
                                   id="aam-rejection-reason"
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
                                    id="aam-complete-btn"
                                    name="status"
                                    value="completed"
                                    class="flex-1 py-2.5 px-5 rounded-full text-xs font-bold bg-zinc-900 hover:bg-zinc-800 text-white transition">
                                Complete Handover
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- ADMIN ADD NEW USER MODAL                                 -->
    <!-- ======================================================== -->
    <div id="admin-add-user-modal" class="hidden fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4" onclick="if (event.target === this) closeAdminAddUserModal();">
        <div class="bg-white rounded-3xl max-w-lg w-full shadow-2xl border border-stone-200 overflow-hidden">
            <div class="px-6 py-5 border-b border-stone-200 flex items-center justify-between">
                <h2 class="text-lg font-black text-zinc-900 tracking-tight">Add New User</h2>
                <button type="button"
                        onclick="closeAdminAddUserModal()"
                        class="w-9 h-9 rounded-full bg-stone-100 hover:bg-stone-200 text-zinc-600 font-bold flex items-center justify-center transition">
                    &times;
                </button>
            </div>

            <form method="POST" action="{{ route('admin.users.store') }}" class="p-6 space-y-4 text-xs">
                @csrf
                <div>
                    <label for="add-user-name" class="block font-bold text-zinc-700 mb-1.5">Full Name <span class="text-red-500">*</span></label>
                    <input type="text" id="add-user-name" name="name" required placeholder="e.g. Sarah Mbah"
                           class="w-full px-4 py-2.5 rounded-2xl border border-stone-300 bg-[#fbf7f0] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="add-user-email" class="block font-bold text-zinc-700 mb-1.5">Email Address <span class="text-red-500">*</span></label>
                        <input type="email" id="add-user-email" name="email" required placeholder="user@example.com"
                               class="w-full px-4 py-2.5 rounded-2xl border border-stone-300 bg-[#fbf7f0] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                    </div>
                    <div>
                        <label for="add-user-role" class="block font-bold text-zinc-700 mb-1.5">Role <span class="text-red-500">*</span></label>
                        <select id="add-user-role" name="role" required
                                class="w-full px-4 py-2.5 rounded-2xl border border-stone-300 bg-[#fbf7f0] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                            <option value="client">Client Adopter</option>
                            <option value="provider">Dog Provider</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="add-user-password" class="block font-bold text-zinc-700 mb-1.5">Password <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <input type="password" id="add-user-password" name="password" required minlength="8" placeholder="Minimum 8 characters"
                                   class="w-full pl-4 pr-11 py-2.5 rounded-2xl border border-stone-300 bg-[#fbf7f0] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                            @include('partials.password-toggle', ['inputId' => 'add-user-password'])
                        </div>
                    </div>
                    <div>
                        <label for="add-user-city" class="block font-bold text-zinc-700 mb-1.5">City</label>
                        <input type="text" id="add-user-city" name="city" placeholder="e.g. Douala"
                               class="w-full px-4 py-2.5 rounded-2xl border border-stone-300 bg-[#fbf7f0] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                    </div>
                </div>

                <div>
                    <label for="add-user-phone" class="block font-bold text-zinc-700 mb-1.5">Phone Number</label>
                    <div class="flex flex-col sm:flex-row gap-2.5">
                        <select id="add-user-phone-code" name="phone_country_code"
                                class="w-full sm:w-44 shrink-0 text-xs font-semibold px-3 py-2.5 rounded-2xl border border-stone-300 bg-[#fbf7f0] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                            <option value="+237" selected>🇨🇲 Cameroon (+237)</option>
                            <option value="+234">🇳🇬 Nigeria (+234)</option>
                            <option value="+254">🇰🇪 Kenya (+254)</option>
                            <option value="+233">🇬🇭 Ghana (+233)</option>
                            <option value="+27">🇿🇦 South Africa (+27)</option>
                            <option value="+225">🇨🇮 Côte d'Ivoire (+225)</option>
                            <option value="+221">🇸🇳 Senegal (+221)</option>
                            <option value="+250">🇷🇼 Rwanda (+250)</option>
                            <option value="+251">🇪🇹 Ethiopia (+251)</option>
                            <option value="+212">🇲🇦 Morocco (+212)</option>
                            <option value="+20">🇪🇬 Egypt (+20)</option>
                            <option value="+1">🇺🇸 US / Canada (+1)</option>
                            <option value="+44">🇬🇧 UK (+44)</option>
                            <option value="+33">🇫🇷 France (+33)</option>
                        </select>
                        <input type="tel" id="add-user-phone" name="phone" placeholder="677 000 111"
                               class="flex-1 px-4 py-2.5 rounded-2xl border border-stone-300 bg-[#fbf7f0] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-2">
                    <button type="button" onclick="closeAdminAddUserModal()" class="px-5 py-2.5 rounded-full font-bold bg-stone-100 hover:bg-stone-200 text-zinc-700 transition">
                        Cancel
                    </button>
                    <button type="submit" class="px-6 py-2.5 rounded-full font-bold bg-[#b4533c] hover:bg-[#923f2b] text-white transition">
                        Create User
                    </button>
                </div>
            </form>
        </div>
    </div>

    @include('partials.dog-detail-modal', ['modalMode' => 'admin'])

    <script>
        const adminAppsById = @json($adminAppsPayload ?? []);
        const adminDogsList = @json($dogs ?? []);
        const adminDogsById = {};
        adminDogsList.forEach(d => {
            adminDogsById[d.id] = d;
        });

        let activeAdminDogStatus = 'all';
        let adminDogPage = 1;
        const adminDogPageSize = 12;

        let activeAdminUserRole = 'all';
        let activeAdminAppStatus = 'all';
        let activeAdminLogCategory = 'all';

        function toggleDashboardSidebar() {
            const sidebar = document.getElementById('dashboard-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            if (!sidebar || !backdrop) {
                return;
            }
            const isClosed = sidebar.classList.contains('-translate-x-full');
            if (isClosed) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }
        }

        function escapeAdminHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        // ============================================================
        // ADMIN DOGS TAB: INSTANT SEARCH, STATUS FILTER & VIEW MORE
        // ============================================================
        function setAdminDogStatusFilter(status) {
            activeAdminDogStatus = status;
            adminDogPage = 1;
            document.querySelectorAll('.admin-dog-status-btn').forEach(btn => {
                const isSelected = btn.dataset.status === status;
                btn.className = isSelected
                    ? 'admin-dog-status-btn px-3.5 py-1.5 rounded-full text-[11px] font-bold bg-[#b4533c] text-white transition'
                    : 'admin-dog-status-btn px-3.5 py-1.5 rounded-full text-[11px] font-bold bg-white text-zinc-600 border border-stone-200 hover:border-[#b4533c] transition';
            });
            applyAdminDogFilters();
        }

        function changeAdminDogPage(delta) {
            adminDogPage = Math.max(1, adminDogPage + delta);
            applyAdminDogFilters(false);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function renderAdminDogCardHtml(dog) {
            const photos = Array.isArray(dog.photos) && dog.photos.length > 0
                ? dog.photos
                : [dog.image || '/images/auth-dog-side.jpg'];
            const mainImg = escapeAdminHtml(photos[0]);
            const name = escapeAdminHtml(dog.name);
            const breed = escapeAdminHtml(dog.breed);
            const gender = escapeAdminHtml(dog.gender || 'Male');
            const age = escapeAdminHtml(dog.age);
            const city = escapeAdminHtml([dog.city, dog.country].filter(Boolean).join(', '));
            const provider = escapeAdminHtml(dog.provider_name || 'Sanctuary');
            const fee = Number(dog.adoption_fee ?? 250);
            const feeText = fee > 0 ? `$${fee.toLocaleString()}` : 'Free';
            const status = dog.status || 'available';
            const csrfToken = @json(csrf_token());

            const statusLabelMap = {
                available: ['Available', 'bg-[#b4533c] text-white'],
                pending: ['Pending', 'bg-[#f3ddd1] text-zinc-900'],
                rehomed: ['Rehomed', 'bg-zinc-900 text-white'],
            };
            const [statusText, statusBadgeCls] = statusLabelMap[status] || statusLabelMap.available;

            const statusSelectHtml = `
                <form method="POST" action="/admin/dogs/${dog.id}/status" class="min-w-[105px] flex-1">
                    <input type="hidden" name="_token" value="${csrfToken}">
                    <select name="status" onchange="updateAdminDogStatusInstant(${dog.id}, this.value)" class="w-full text-[11px] font-bold px-3 py-2 rounded-full border border-stone-300 bg-white focus:outline-none focus:ring-2 focus:ring-[#b4533c]">
                        <option value="available" ${status === 'available' ? 'selected' : ''}>Available</option>
                        <option value="pending" ${status === 'pending' ? 'selected' : ''}>Pending</option>
                        <option value="rehomed" ${status === 'rehomed' ? 'selected' : ''}>Rehomed</option>
                    </select>
                </form>
            `;

            return `
                <div class="bg-white rounded-3xl overflow-hidden border border-stone-200/90 shadow-sm hover:shadow-lg transition-all flex flex-col justify-between">
                    <div>
                        <div class="relative h-56 overflow-hidden bg-stone-100">
                            <img src="${mainImg}" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover scale-110 blur-xl opacity-45">
                            <img src="${mainImg}" alt="${name}" loading="lazy" class="relative z-10 w-full h-full object-contain p-1">
                            <div class="absolute z-20 top-3.5 left-3.5 bg-white/95 backdrop-blur-xs px-3 py-1 rounded-full text-[11px] font-bold text-zinc-900 shadow-sm">
                                ${city}
                            </div>
                            <div class="absolute z-20 top-3.5 right-3.5 px-3 py-1 rounded-full text-[11px] font-bold shadow-sm ${statusBadgeCls}">
                                ${statusText}
                            </div>
                            <div class="absolute z-20 bottom-3 left-3.5 bg-zinc-900/85 text-white px-2.5 py-0.5 rounded-full text-[10px] font-bold shadow-xs">
                                ${age}
                            </div>
                        </div>

                        <div class="p-5 sm:p-6 space-y-2.5">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <h3 class="text-lg font-black text-zinc-900 truncate">${name}</h3>
                                    <p class="text-xs font-bold text-[#b4533c] truncate">${breed} &middot; ${gender}</p>
                                </div>
                                <span class="text-xs font-black text-[#b4533c] shrink-0">${feeText}</span>
                            </div>
                            <p class="text-[11px] text-zinc-500 font-medium truncate">Provider: ${provider}</p>
                        </div>
                    </div>

                    <div class="px-5 sm:px-6 pb-5 sm:pb-6 pt-1 space-y-2.5">
                        <div class="flex items-center gap-2">
                            ${statusSelectHtml}
                            <button type="button" onclick="openDogFormModal(${dog.id}, adminDogsById)" class="px-3.5 py-2 rounded-full text-[11px] font-bold text-[#b4533c] bg-[#f3ddd1]/60 hover:bg-[#f3ddd1] border border-[#b4533c]/25 transition">
                                Modify
                            </button>
                            <form method="POST" action="/admin/dogs/${dog.id}" onsubmit="event.preventDefault(); deleteAdminDogInstant(${dog.id});">
                                <input type="hidden" name="_token" value="${csrfToken}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="px-3.5 py-2 rounded-full text-[11px] font-bold text-red-600 bg-red-50 hover:bg-red-100 border border-red-200 transition">
                                    Delete
                                </button>
                            </form>
                        </div>
                        <button type="button"
                                onclick="openAdminDogDetail(${dog.id})"
                                class="w-full py-2.5 px-4 rounded-full text-xs font-bold bg-zinc-900 hover:bg-zinc-800 text-white transition">
                            View More
                        </button>
                    </div>
                </div>
            `;
        }

        function applyAdminDogFilters(resetPage = true) {
            const grid = document.getElementById('admin-dogs-grid');
            if (!grid) {
                return;
            }
            if (resetPage) {
                adminDogPage = 1;
            }

            const query = (document.getElementById('admin-dog-search')?.value || '').toLowerCase().trim();
            const filtered = adminDogsList.filter(dog => {
                const haystack = `${dog.name || ''} ${dog.breed || ''} ${dog.city || ''} ${dog.country || ''} ${dog.provider_name || ''} ${dog.status || ''}`.toLowerCase();
                const matchesQuery = !query || haystack.includes(query);
                const matchesStatus = activeAdminDogStatus === 'all' || (dog.status || 'available') === activeAdminDogStatus;
                return matchesQuery && matchesStatus;
            });

            const total = filtered.length;
            const totalPages = Math.max(1, Math.ceil(total / adminDogPageSize));
            if (adminDogPage > totalPages) {
                adminDogPage = totalPages;
            }
            const start = (adminDogPage - 1) * adminDogPageSize;
            const pageItems = filtered.slice(start, start + adminDogPageSize);

            const countLabel = document.getElementById('admin-dogs-count-label');
            if (countLabel) {
                countLabel.textContent = total === 0 ? '0 dogs' : `Showing ${start + 1}-${start + pageItems.length} of ${total} dogs`;
            }

            const emptyState = document.getElementById('admin-dogs-empty');
            const pagination = document.getElementById('admin-dogs-pagination');

            if (total === 0) {
                grid.innerHTML = '';
                emptyState?.classList.remove('hidden');
                if (pagination) pagination.innerHTML = '';
                return;
            }

            emptyState?.classList.add('hidden');
            grid.innerHTML = pageItems.map(renderAdminDogCardHtml).join('');

            if (pagination) {
                pagination.innerHTML = totalPages > 1
                    ? `
                        <button type="button" onclick="changeAdminDogPage(-1)" ${adminDogPage <= 1 ? 'disabled' : ''} class="px-4 py-2 rounded-full text-xs font-bold border border-stone-200 bg-white disabled:opacity-40 hover:bg-stone-50 transition">&larr; Previous</button>
                        <span class="text-xs font-bold text-zinc-500">Page ${adminDogPage} of ${totalPages}</span>
                        <button type="button" onclick="changeAdminDogPage(1)" ${adminDogPage >= totalPages ? 'disabled' : ''} class="px-4 py-2 rounded-full text-xs font-bold border border-stone-200 bg-white disabled:opacity-40 hover:bg-stone-50 transition">Next &rarr;</button>
                    `
                    : '';
            }
        }

        function openAdminDogDetail(dogId) {
            const dog = adminDogsById[dogId];
            if (!dog) {
                return;
            }
            populateDogDetailModal(dog);
            const modifyBtn = document.getElementById('admin-detail-modify-btn');
            if (modifyBtn) {
                modifyBtn.onclick = function() {
                    closeDogDetailModal();
                    openDogFormModal(dog.id, adminDogsById);
                };
            }
            const deleteForm = document.getElementById('admin-detail-delete-form');
            if (deleteForm) {
                deleteForm.action = `/admin/dogs/${dog.id}`;
                deleteForm.dataset.dogId = String(dog.id);
                deleteForm.onsubmit = function(event) {
                    event.preventDefault();
                    deleteAdminDogInstant(dog.id);
                };
            }
        }

        function updateAdminDogAllCountLabel() {
            const allBtn = document.querySelector('.admin-dog-status-btn[data-status="all"]');
            if (allBtn) {
                allBtn.textContent = `All (${adminDogsList.length})`;
            }
        }

        function upsertAdminDogCard(dog) {
            if (!dog || !dog.id) {
                return;
            }
            const idx = adminDogsList.findIndex(d => Number(d.id) === Number(dog.id));
            if (idx !== -1) {
                adminDogsList[idx] = dog;
            } else {
                adminDogsList.unshift(dog);
            }
            adminDogsById[dog.id] = dog;
            updateAdminDogAllCountLabel();
            applyAdminDogFilters(idx === -1);
        }

        async function deleteAdminDogInstant(dogId) {
            const idx = adminDogsList.findIndex(d => Number(d.id) === Number(dogId));
            const snapshot = idx !== -1 ? adminDogsList[idx] : adminDogsById[dogId];
            if (!snapshot) {
                return;
            }

            if (typeof closeDogDetailModal === 'function') {
                closeDogDetailModal();
            }

            if (idx !== -1) {
                adminDogsList.splice(idx, 1);
            }
            delete adminDogsById[dogId];
            updateAdminDogAllCountLabel();
            applyAdminDogFilters(false);

            try {
                const res = await fetch(`/admin/dogs/${dogId}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': adminNotifCsrf,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    keepalive: true,
                });
                if (!res.ok) {
                    throw new Error('Delete failed');
                }
            } catch (e) {
                if (idx !== -1) {
                    adminDogsList.splice(idx, 0, snapshot);
                } else {
                    adminDogsList.unshift(snapshot);
                }
                adminDogsById[dogId] = snapshot;
                updateAdminDogAllCountLabel();
                applyAdminDogFilters(false);
            }
        }

        async function updateAdminDogStatusInstant(dogId, nextStatus) {
            const dog = adminDogsById[dogId] || adminDogsList.find(d => Number(d.id) === Number(dogId));
            if (!dog) {
                return;
            }
            const previousStatus = dog.status || 'available';
            dog.status = nextStatus;
            applyAdminDogFilters(false);

            try {
                const res = await fetch(`/admin/dogs/${dogId}/status`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': adminNotifCsrf,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({ status: nextStatus }),
                    keepalive: true,
                });
                if (!res.ok) {
                    throw new Error('Status update failed');
                }
            } catch (e) {
                dog.status = previousStatus;
                applyAdminDogFilters(false);
            }
        }

        function updateAdminUsersAllCountLabel() {
            const allBtn = document.querySelector('.admin-user-role-btn[data-role="all"]');
            if (allBtn) {
                allBtn.textContent = `All Users (${document.querySelectorAll('.admin-user-row').length})`;
            }
        }

        async function deleteAdminUserInstant(form, actionUrl) {
            const row = form.closest('.admin-user-row');
            const tbody = row ? row.parentNode : null;
            const nextSibling = row ? row.nextSibling : null;
            if (row) {
                row.remove();
                updateAdminUsersAllCountLabel();
                applyAdminUserFilters();
            }

            try {
                const res = await fetch(actionUrl, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': adminNotifCsrf,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    keepalive: true,
                });
                if (!res.ok) {
                    throw new Error('Delete user failed');
                }
            } catch (e) {
                if (row && tbody) {
                    tbody.insertBefore(row, nextSibling);
                    updateAdminUsersAllCountLabel();
                    applyAdminUserFilters();
                }
            }
        }

        async function updateAdminUserRoleInstant(selectEl, actionUrl) {
            const row = selectEl.closest('.admin-user-row');
            const badge = row ? row.querySelector('[data-user-role-badge]') : null;
            const prevRole = row ? row.dataset.role : selectEl.value;
            const nextRole = selectEl.value;

            const applyBadgeState = (role) => {
                if (row) {
                    row.dataset.role = role;
                }
                if (badge) {
                    if (role === 'admin') {
                        badge.className = 'px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-[#f3ddd1]/70 text-[#b4533c]';
                        badge.textContent = 'Admin';
                    } else if (role === 'provider') {
                        badge.className = 'px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-[#f3ddd1]/55 text-[#b4533c]';
                        badge.textContent = 'Dog Provider';
                    } else {
                        badge.className = 'px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-stone-100 text-zinc-700';
                        badge.textContent = 'Client Adopter';
                    }
                }
            };

            applyBadgeState(nextRole);
            applyAdminUserFilters();

            try {
                const res = await fetch(actionUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': adminNotifCsrf,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({ role: nextRole }),
                    keepalive: true,
                });
                if (!res.ok) {
                    throw new Error('Role update failed');
                }
            } catch (e) {
                selectEl.value = prevRole;
                applyBadgeState(prevRole);
                applyAdminUserFilters();
            }
        }

        // ============================================================
        // ADMIN USERS TAB FILTERS
        // ============================================================
        function setAdminUserRoleFilter(role) {
            activeAdminUserRole = role;
            document.querySelectorAll('.admin-user-role-btn').forEach(btn => {
                const isSelected = btn.dataset.role === role;
                btn.className = isSelected
                    ? 'admin-user-role-btn px-3.5 py-1.5 rounded-full text-[11px] font-bold bg-[#b4533c] text-white transition'
                    : 'admin-user-role-btn px-3.5 py-1.5 rounded-full text-[11px] font-bold bg-white text-zinc-600 border border-stone-200 hover:border-[#b4533c] transition';
            });
            applyAdminUserFilters();
        }

        function applyAdminUserFilters() {
            const query = (document.getElementById('admin-user-search')?.value || '').toLowerCase().trim();
            let visible = 0;
            document.querySelectorAll('.admin-user-row').forEach(row => {
                const matchesQuery = !query || (row.dataset.search || '').includes(query);
                const matchesRole = activeAdminUserRole === 'all' || row.dataset.role === activeAdminUserRole;
                const show = matchesQuery && matchesRole;
                row.style.display = show ? '' : 'none';
                if (show) visible++;
            });
            document.getElementById('admin-users-empty')?.classList.toggle('hidden', visible > 0);
        }

        // ============================================================
        // ADMIN APPLICATIONS TAB FILTERS & MODAL
        // ============================================================
        function setAdminAppStatusFilter(status) {
            activeAdminAppStatus = status;
            document.querySelectorAll('.admin-app-status-btn').forEach(btn => {
                const isSelected = btn.dataset.status === status;
                btn.className = isSelected
                    ? 'admin-app-status-btn px-3.5 py-1.5 rounded-full text-[11px] font-bold bg-[#b4533c] text-white transition'
                    : 'admin-app-status-btn px-3.5 py-1.5 rounded-full text-[11px] font-bold bg-white text-zinc-600 border border-stone-200 hover:border-[#b4533c] transition';
            });
            applyAdminAppFilters();
        }

        function applyAdminAppFilters() {
            const query = (document.getElementById('admin-app-search')?.value || '').toLowerCase().trim();
            let visible = 0;
            document.querySelectorAll('.admin-app-card').forEach(card => {
                const matchesQuery = !query || (card.dataset.search || '').includes(query);
                const matchesStatus = activeAdminAppStatus === 'all' || card.dataset.status === activeAdminAppStatus;
                const show = matchesQuery && matchesStatus;
                card.style.display = show ? '' : 'none';
                if (show) visible++;
            });
            document.getElementById('admin-apps-empty')?.classList.toggle('hidden', visible > 0);
        }

        function openAdminApplicationModal(appId) {
            const app = adminAppsById[appId];
            if (!app) {
                return;
            }

            const modal = document.getElementById('admin-app-modal');
            const subtitle = document.getElementById('aam-subtitle');
            const sections = document.getElementById('aam-sections');
            const form = document.getElementById('aam-decision-form');
            const reasonInput = document.getElementById('aam-rejection-reason');
            const completeBtn = document.getElementById('aam-complete-btn');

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
                    submitAdminApplicationDecisionInstant(app.id, nextStatus, reasonVal);
                };
            }

            if (reasonInput) {
                reasonInput.value = app.rejection_reason || '';
            }

            if (completeBtn) {
                completeBtn.disabled = !app.is_paid || app.status === 'completed';
                completeBtn.className = app.is_paid && app.status !== 'completed'
                    ? 'flex-1 py-2.5 px-5 rounded-full text-xs font-bold bg-zinc-900 hover:bg-zinc-800 text-white transition'
                    : 'flex-1 py-2.5 px-5 rounded-full text-xs font-bold bg-stone-200 text-zinc-400 cursor-not-allowed';
                completeBtn.title = app.is_paid
                    ? 'Confirm handover & mark dog Rehomed'
                    : 'Available after adopter confirms payment';
            }

            const row = (label, value) => `
                <div class="flex items-start justify-between gap-4 py-2.5 border-b border-stone-100 last:border-b-0">
                    <span class="text-xs text-zinc-500 font-medium shrink-0">${escapeAdminHtml(label)}</span>
                    <span class="text-xs sm:text-sm font-bold text-zinc-900 text-right">${escapeAdminHtml(value)}</span>
                </div>
            `;

            const extraCommentsHtml = app.additional_comments
                ? `<div class="pt-3 mt-3 border-t border-stone-100">
                        <span class="block text-[11px] font-bold text-zinc-400 uppercase tracking-wider mb-1">Additional Notes</span>
                        <p class="text-xs sm:text-sm text-zinc-700 leading-relaxed">${escapeAdminHtml(app.additional_comments)}</p>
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
                        <p class="text-xs sm:text-sm text-zinc-700 leading-relaxed">"${escapeAdminHtml(app.adoption_reason)}"</p>
                        ${extraCommentsHtml}
                    </div>

                    <div class="bg-white rounded-3xl p-5 sm:p-6 border border-stone-200 shadow-sm">
                        <div class="text-[11px] font-black uppercase tracking-widest text-zinc-400 mb-3">05. Requested Dog &amp; Payment</div>
                        <div class="flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3.5 min-w-0">
                                <img src="${escapeAdminHtml(app.dog_image)}" alt="${escapeAdminHtml(app.dog_name)}" class="w-14 h-14 rounded-2xl object-cover border border-stone-200 shrink-0">
                                <div class="min-w-0">
                                    <div class="text-sm sm:text-base font-black text-zinc-900 truncate">${escapeAdminHtml(app.dog_name)}</div>
                                    <div class="text-xs text-zinc-500 truncate">${escapeAdminHtml(app.dog_code)} · ${escapeAdminHtml(app.dog_breed)} · ${escapeAdminHtml(app.dog_gender)}</div>
                                    <div class="text-[11px] text-zinc-500 mt-0.5">Payment: <strong class="text-zinc-900">${escapeAdminHtml(app.payment_info)}</strong></div>
                                </div>
                            </div>
                            <span class="text-sm font-black text-[#b4533c] shrink-0">$${escapeAdminHtml(app.dog_fee)}</span>
                        </div>
                    </div>
                `;
            }

            const scrollEl = document.getElementById('aam-scroll');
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

        function closeAdminApplicationModal() {
            const modal = document.getElementById('admin-app-modal');
            const scrollEl = document.getElementById('aam-scroll');
            if (modal) {
                modal.classList.add('hidden');
            }
            if (scrollEl) {
                scrollEl.scrollTop = 0;
            }
            document.body.classList.remove('overflow-hidden');
        }

        function adminAppUiMeta(status, isPaid) {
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
                    summary: 'Currently under review.',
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
                summary: 'Waiting for provider review and decision.',
                badgeClass: 'bg-stone-100 text-zinc-700 border border-stone-200',
            };
        }

        function applyAdminAppCardState(appId, status, rejectionReason) {
            const app = adminAppsById[appId];
            if (!app) {
                return;
            }
            const meta = adminAppUiMeta(status, !!app.is_paid);
            app.status = meta.status;
            app.status_label = meta.label;
            if (rejectionReason !== undefined) {
                app.rejection_reason = rejectionReason;
            }

            const card = document.querySelector(`[data-admin-app-card="${appId}"]`);
            if (card) {
                card.dataset.status = meta.status;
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
            applyAdminAppFilters();
        }

        async function submitAdminApplicationDecisionInstant(appId, nextStatus, rejectionReason) {
            const app = adminAppsById[appId];
            if (!app) {
                return;
            }
            if (nextStatus === 'completed' && !app.is_paid) {
                return;
            }

            const prevStatus = app.status;
            const prevReason = app.rejection_reason;

            closeAdminApplicationModal();
            applyAdminAppCardState(appId, nextStatus, nextStatus === 'rejected' ? rejectionReason : prevReason);

            try {
                const res = await fetch(app.update_url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': adminNotifCsrf,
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
                applyAdminAppCardState(appId, prevStatus, prevReason);
            }
        }

        // ============================================================
        // ADMIN LOGS TAB FILTERS
        // ============================================================
        function setAdminLogCategoryFilter(category) {
            activeAdminLogCategory = category;
            document.querySelectorAll('.admin-log-cat-btn').forEach(btn => {
                const isSelected = btn.dataset.category === category;
                btn.className = isSelected
                    ? 'admin-log-cat-btn px-3.5 py-1.5 rounded-full text-[11px] font-bold bg-[#b4533c] text-white transition'
                    : 'admin-log-cat-btn px-3.5 py-1.5 rounded-full text-[11px] font-bold bg-white text-zinc-600 border border-stone-200 hover:border-[#b4533c] transition';
            });
            applyAdminLogFilters();
        }

        function applyAdminLogFilters() {
            const query = (document.getElementById('admin-log-search')?.value || '').toLowerCase().trim();
            const role = document.getElementById('admin-log-role')?.value || 'all';
            let visible = 0;
            document.querySelectorAll('.admin-log-row').forEach(row => {
                const matchesQuery = !query || (row.dataset.search || '').includes(query);
                const matchesRole = role === 'all' || row.dataset.role === role;
                const show = matchesQuery && matchesRole;
                row.style.display = show ? '' : 'none';
                if (show) visible++;
            });
            document.getElementById('admin-logs-empty')?.classList.toggle('hidden', visible > 0);
        }

        const adminActivityData = @json($activitySeries ?? ['weekly' => [], 'monthly' => []]);
        let adminGraphMode = 'weekly';
        let adminGraphMetric = 'all';

        function openAdminAddUserModal() {
            const modal = document.getElementById('admin-add-user-modal');
            if (modal) {
                modal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }
        }

        function closeAdminAddUserModal() {
            const modal = document.getElementById('admin-add-user-modal');
            if (modal) {
                modal.classList.add('hidden');
            }
            document.body.classList.remove('overflow-hidden');
        }

        function setAdminGraphMode(mode) {
            adminGraphMode = mode === 'monthly' ? 'monthly' : 'weekly';
            renderAdminActivityGraph();
        }

        function setAdminGraphMetric(metric) {
            adminGraphMetric = metric || 'all';
            document.querySelectorAll('.admin-graph-metric-btn').forEach(btn => {
                const isSelected = btn.dataset.metric === adminGraphMetric;
                btn.className = isSelected
                    ? 'admin-graph-metric-btn px-3 py-1.5 rounded-full text-[11px] font-bold bg-[#b4533c] text-white transition'
                    : 'admin-graph-metric-btn px-3 py-1.5 rounded-full text-[11px] font-bold bg-[#fbf7f0] text-zinc-700 border border-stone-200 hover:border-[#b4533c] transition';
            });
            renderAdminActivityGraph();
        }

        function updateAdminReadout(item) {
            if (!item) return;
            const badge = document.getElementById('admin-graph-period-badge');
            const apps = document.getElementById('admin-readout-applications');
            const dogs = document.getElementById('admin-readout-dogs');
            const users = document.getElementById('admin-readout-users');
            const events = document.getElementById('admin-readout-events');
            if (badge) badge.textContent = item.range;
            if (apps) apps.textContent = item.applications;
            if (dogs) dogs.textContent = item.dogs;
            if (users) users.textContent = item.users;
            if (events) events.textContent = item.events;
        }

        function renderAdminActivityGraph() {
            const svg = document.getElementById('admin-activity-svg');
            if (!svg) return;

            const weekBtn = document.getElementById('admin-graph-btn-weekly');
            const monthBtn = document.getElementById('admin-graph-btn-monthly');
            const subtitle = document.getElementById('admin-graph-subtitle');

            if (adminGraphMode === 'monthly') {
                if (weekBtn) weekBtn.className = 'px-4 py-1.5 rounded-full text-xs font-bold text-zinc-600 hover:text-zinc-900 transition';
                if (monthBtn) monthBtn.className = 'px-4 py-1.5 rounded-full text-xs font-bold bg-[#b4533c] text-white transition';
                if (subtitle) subtitle.textContent = 'Monthly trends across listed dogs, applications, users, and logged events.';
            } else {
                if (monthBtn) monthBtn.className = 'px-4 py-1.5 rounded-full text-xs font-bold text-zinc-600 hover:text-zinc-900 transition';
                if (weekBtn) weekBtn.className = 'px-4 py-1.5 rounded-full text-xs font-bold bg-[#b4533c] text-white transition';
                if (subtitle) subtitle.textContent = 'Weekly trends across listed dogs, applications, users, and logged events.';
            }

            const series = Array.isArray(adminActivityData[adminGraphMode]) ? adminActivityData[adminGraphMode] : [];
            if (series.length === 0) {
                svg.innerHTML = '';
                return;
            }

            const allLines = [
                { key: 'dogs', label: 'Dogs Listed', color: '#b4533c' },
                { key: 'applications', label: 'Applications', color: '#c97a63' },
                { key: 'users', label: 'New Users', color: '#7c3322' },
                { key: 'events', label: 'Activity Events', color: '#78716c' },
            ];
            const activeLines = adminGraphMetric === 'all'
                ? allLines
                : allLines.filter(l => l.key === adminGraphMetric);

            const W = 680;
            const H = 230;
            const padL = 38;
            const padR = 24;
            const padT = 18;
            const padB = 34;
            const plotW = W - padL - padR;
            const plotH = H - padT - padB;

            const rawMax = Math.max(1, ...series.flatMap(item => activeLines.map(l => Number(item[l.key] || 0))));
            const yMax = rawMax <= 4 ? 4 : Math.ceil(rawMax * 1.15);

            const xAt = idx => series.length === 1
                ? padL + plotW / 2
                : padL + (idx / (series.length - 1)) * plotW;
            const yAt = val => padT + plotH - (val / yMax) * plotH;

            let html = `<defs>
                <linearGradient id="adminSingleAreaGrad" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="${activeLines[0].color}" stop-opacity="0.20" />
                    <stop offset="100%" stop-color="${activeLines[0].color}" stop-opacity="0.01" />
                </linearGradient>
            </defs>`;

            // Horizontal dashed gridlines & Y labels
            const ticks = 4;
            for (let t = 0; t <= ticks; t++) {
                const val = Math.round((yMax / ticks) * t);
                const y = yAt((yMax / ticks) * t);
                html += `<line x1="${padL}" y1="${y}" x2="${W - padR}" y2="${y}" stroke="#e7e5e4" stroke-dasharray="4 4" stroke-width="1" />`;
                html += `<text x="${padL - 8}" y="${y + 3}" text-anchor="end" fill="#a1a1aa" font-size="10" font-weight="600">${val}</text>`;
            }

            // Smooth cubic curve path builder
            const buildSmoothPath = points => {
                if (points.length === 0) return '';
                if (points.length === 1) return `M ${points[0].x} ${points[0].y}`;
                let d = `M ${points[0].x} ${points[0].y}`;
                for (let i = 0; i < points.length - 1; i++) {
                    const p0 = points[i];
                    const p1 = points[i + 1];
                    const cx = (p0.x + p1.x) / 2;
                    d += ` C ${cx} ${p0.y}, ${cx} ${p1.y}, ${p1.x} ${p1.y}`;
                }
                return d;
            };

            activeLines.forEach(line => {
                const pts = series.map((item, idx) => ({
                    x: xAt(idx),
                    y: yAt(Number(item[line.key] || 0)),
                    val: Number(item[line.key] || 0),
                }));
                const pathD = buildSmoothPath(pts);

                if (activeLines.length === 1 && pts.length > 1) {
                    const areaD = `${pathD} L ${pts[pts.length - 1].x} ${padT + plotH} L ${pts[0].x} ${padT + plotH} Z`;
                    html += `<path d="${areaD}" fill="url(#adminSingleAreaGrad)" />`;
                }

                html += `<path d="${pathD}" fill="none" stroke="${line.color}" stroke-width="3" stroke-linecap="round" />`;

                pts.forEach((pt, idx) => {
                    html += `<circle cx="${pt.x}" cy="${pt.y}" r="4.5" fill="#ffffff" stroke="${line.color}" stroke-width="2.5">
                        <title>${escapeAdminHtml(series[idx].range)} — ${escapeAdminHtml(line.label)}: ${pt.val}</title>
                    </circle>`;
                });
            });

            // X-axis labels & interactive hover hit zones
            series.forEach((item, idx) => {
                const x = xAt(idx);
                const colW = plotW / Math.max(1, series.length);
                const hitX = Math.max(padL, x - colW / 2);
                const itemJson = escapeAdminHtml(JSON.stringify(item));
                html += `<text x="${x}" y="${H - 8}" text-anchor="middle" fill="#52525b" font-size="11" font-weight="700">${escapeAdminHtml(item.label)}</text>`;
                html += `<rect x="${hitX}" y="${padT}" width="${colW}" height="${plotH + padB}" fill="transparent" class="cursor-pointer"
                    onmouseenter="updateAdminReadout(JSON.parse(this.dataset.item))"
                    onclick="updateAdminReadout(JSON.parse(this.dataset.item))"
                    data-item="${itemJson}" />`;
            });

            svg.innerHTML = html;
            updateAdminReadout(series[series.length - 1]);
        }
    </script>

    @include('partials.dog-form-modal', ['storeUrl' => '', 'updateBaseUrl' => '/admin/dogs'])

    <script>
        const adminNotifCsrf = @json(csrf_token());

        function updateAdminBadgeNumber(count) {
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

        async function dismissAdminDbNotification(id) {
            const el = document.getElementById(`admin-db-notif-${id}`);
            if (el) el.remove();
            try {
                const res = await fetch(`/notifications/${id}/read`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': adminNotifCsrf, 'Accept': 'application/json' }
                });
                if (res.ok) {
                    const data = await res.json();
                    updateAdminBadgeNumber(data.unread_count);
                }
            } catch (e) {}
        }

        async function clearAdminNotifications() {
            const list = document.getElementById('admin-db-notifications-list');
            if (list) list.innerHTML = '';
            try {
                await fetch(@json(route('notifications.read-all')), {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': adminNotifCsrf, 'Accept': 'application/json' }
                });
                updateAdminBadgeNumber(0);
            } catch (e) {}
        }

        async function pollAdminUnreadNotifications() {
            try {
                const res = await fetch(@json(route('notifications.unread-count')), { headers: { 'Accept': 'application/json' } });
                if (res.ok) {
                    const data = await res.json();
                    updateAdminBadgeNumber(data.unread_count);
                }
            } catch (e) {}
        }

        document.addEventListener('DOMContentLoaded', function() {
            if (document.getElementById('admin-dogs-grid')) {
                applyAdminDogFilters();
            }

            if (document.getElementById('admin-activity-svg')) {
                renderAdminActivityGraph();
            }
        });
    </script>

    @include('partials.site-translator')

</body>
</html>
