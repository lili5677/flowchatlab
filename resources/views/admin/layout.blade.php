<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Panel') - Flowchart Lab</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <!-- Styles & Scripts via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        }

        @media (min-width: 768px) {
            #admin-sidebar {
                width: 17.5rem;
                min-width: 17.5rem;
                transition: width 0.25s ease, min-width 0.25s ease, opacity 0.2s ease, border-color 0.2s ease;
            }
            #admin-sidebar.is-collapsed {
                width: 0 !important;
                min-width: 0 !important;
                opacity: 0;
                border-right-width: 0;
                overflow: hidden;
                pointer-events: none;
            }
        }
    </style>
</head>
<body class="h-dvh w-full overflow-hidden bg-slate-50 text-slate-900 antialiased selection:bg-amber-200 selection:text-amber-900 flex">

    <!-- ================= MOBILE SIDEBAR BACKDROP ================= -->
    <div id="admin-sidebar-backdrop"
         onclick="closeMobileAdminSidebar()"
         class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-40 hidden md:hidden transition-opacity">
    </div>

    <!-- ================= UNIFIED COLLAPSIBLE SIDEBAR ================= -->
    <aside id="admin-sidebar"
           class="max-md:fixed max-md:inset-y-0 max-md:left-0 z-50 w-72 bg-slate-900 text-white border-r border-slate-800 flex flex-col sticky top-0 h-screen select-none transform max-md:-translate-x-full transition-transform duration-300 ease-in-out md:translate-x-0 md:shrink-0 shadow-2xl md:shadow-none">

        <!-- Logo & Brand -->
        <div class="h-[4.5rem] sm:h-20 px-5 sm:px-6 flex items-center justify-between gap-3 border-b border-slate-800/80 shrink-0">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group min-w-0">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-8 h-8 shrink-0 group-hover:scale-105 transition-transform">
                <div class="flex flex-col min-w-0">
                    <span class="font-extrabold text-base tracking-tight text-white leading-tight truncate">Flowchart Lab</span>
                    <span class="text-[10px] font-bold tracking-wider text-amber-400 uppercase truncate">Panel Administrator</span>
                </div>
            </a>

            <!-- Close button (Mobile Drawer) -->
            <button type="button"
                    onclick="closeMobileAdminSidebar()"
                    aria-label="Tutup Menu Admin"
                    class="md:hidden p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition cursor-pointer shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 px-4 py-5 space-y-1.5 overflow-y-auto">
            <div class="px-3 pb-2 text-[10px] font-black uppercase tracking-wider text-slate-400">Menu Utama</div>

            <!-- Dashboard -->
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('admin.dashboard') ? 'bg-amber-500 text-slate-950 shadow-md shadow-amber-500/20' : 'text-slate-300 hover:text-white hover:bg-slate-800/70' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span class="truncate">Dashboard &amp; Statistik</span>
            </a>

            <!-- Manajemen User -->
            <a href="{{ route('admin.users.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('admin.users.*') ? 'bg-amber-500 text-slate-950 shadow-md shadow-amber-500/20' : 'text-slate-300 hover:text-white hover:bg-slate-800/70' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                <span class="truncate">Manajemen User</span>
            </a>

            <!-- Progress Pengerjaan Siswa -->
            <a href="{{ route('admin.progress.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('admin.progress.*') ? 'bg-amber-500 text-slate-950 shadow-md shadow-amber-500/20' : 'text-slate-300 hover:text-white hover:bg-slate-800/70' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                <span class="truncate">Progress Siswa</span>
            </a>

            <div class="pt-4 px-3 pb-2 text-[10px] font-black uppercase tracking-wider text-slate-400">Konten &amp; Soal</div>

            <!-- Manajemen Quiz Pengetahuan -->
            <a href="{{ route('admin.quiz-pengetahuan.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('admin.quiz-pengetahuan.*') ? 'bg-amber-500 text-slate-950 shadow-md shadow-amber-500/20' : 'text-slate-300 hover:text-white hover:bg-slate-800/70' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span class="truncate">Quiz Pengetahuan</span>
            </a>

            <!-- Manajemen Quiz Keterampilan -->
            <a href="{{ route('admin.quiz-keterampilan.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('admin.quiz-keterampilan.*') ? 'bg-amber-500 text-slate-950 shadow-md shadow-amber-500/20' : 'text-slate-300 hover:text-white hover:bg-slate-800/70' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                </svg>
                <span class="truncate">Quiz Keterampilan</span>
            </a>

            <!-- Manajemen Simulasi -->
            <a href="{{ route('admin.simulasi.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('admin.simulasi.*') ? 'bg-amber-500 text-slate-950 shadow-md shadow-amber-500/20' : 'text-slate-300 hover:text-white hover:bg-slate-800/70' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="truncate">Simulasi Flowchart</span>
            </a>

            <div class="pt-4 px-3 pb-2 text-[10px] font-black uppercase tracking-wider text-slate-400">Sistem</div>

            <!-- Log Aktifitas -->
            <a href="{{ route('admin.activity-logs.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('admin.activity-logs.*') ? 'bg-amber-500 text-slate-950 shadow-md shadow-amber-500/20' : 'text-slate-300 hover:text-white hover:bg-slate-800/70' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="truncate">Log Aktifitas</span>
            </a>

            <div class="pt-6 px-3 pb-2 text-[10px] font-black uppercase tracking-wider text-slate-400">Navigasi Luar</div>

            <!-- Kembali ke Lab -->
            <a href="{{ route('home') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold text-slate-300 hover:text-white hover:bg-slate-800/70 transition">
                <svg class="w-4 h-4 shrink-0 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span class="truncate">Kembali ke Website Lab</span>
            </a>
        </nav>

        <!-- Admin Profile & Logout in Sidebar Footer -->
        <div class="p-4 border-t border-slate-800 bg-slate-950/50 shrink-0">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-8 h-8 rounded-full bg-amber-400 text-slate-950 font-black flex items-center justify-center text-xs shrink-0">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="truncate">
                        <div class="text-xs font-bold text-white truncate">{{ Auth::user()->name }}</div>
                        <div class="text-[10px] font-medium text-slate-400 truncate">{{ Auth::user()->email }}</div>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="shrink-0">
                    @csrf
                    <button type="submit" title="Keluar" aria-label="Keluar" class="p-1.5 text-slate-400 hover:text-rose-400 rounded-lg hover:bg-slate-800 transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- ================= MAIN CONTENT AREA ================= -->
    <div class="flex-1 flex flex-col h-full min-w-0 overflow-y-auto bg-slate-50">
        <!-- Top App Bar -->
        <header class="min-h-[4.5rem] sm:min-h-20 bg-white/95 backdrop-blur-md border-b border-slate-200/80 px-4 sm:px-8 py-3.5 flex flex-wrap items-center justify-between gap-3 sticky top-0 z-30 shadow-2xs shrink-0">
            <div class="flex items-center gap-3 min-w-0">
                <!-- Sidebar Toggle Button (Works on both Mobile Drawer & Desktop Collapse) -->
                <button type="button"
                        id="admin-sidebar-toggle"
                        onclick="toggleAdminSidebar()"
                        aria-label="Buka atau Tutup Sidebar"
                        title="Buka / Tutup Sidebar"
                        class="p-2 rounded-xl border border-slate-200/90 bg-slate-50 hover:bg-amber-50 hover:border-amber-300 text-slate-700 hover:text-slate-950 transition cursor-pointer shrink-0 shadow-2xs">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <div class="min-w-0">
                    <h1 class="text-base sm:text-xl font-extrabold text-slate-900 leading-tight truncate">@yield('page-title', 'Panel Administrator')</h1>
                    <p class="text-[11px] sm:text-xs text-slate-500 font-medium line-clamp-1 sm:line-clamp-none">@yield('page-subtitle', 'Kelola pengguna, pantau progres pembelajaran, dan audit log sistem.')</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2 sm:gap-3 shrink-0">
                @yield('header-actions')
                <div class="hidden lg:flex items-center gap-2 pl-3 border-l border-slate-200">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800">
                        Role: Administrator
                    </span>
                </div>
            </div>
        </header>

        <!-- Flash Messages -->
        <div class="px-4 sm:px-8 pt-5 sm:pt-6">
            @if(session('success'))
                <div class="flex items-center gap-3 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 mb-4 animate-fade-in">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    <div class="text-xs sm:text-sm font-semibold">{{ session('success') }}</div>
                </div>
            @endif

            @if(session('error'))
                <div class="flex items-center gap-3 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 mb-4 animate-fade-in">
                    <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    <div class="text-xs sm:text-sm font-semibold">{{ session('error') }}</div>
                </div>
            @endif

            @if($errors->any())
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 mb-4 animate-fade-in">
                    <div class="font-bold text-xs mb-1">Terdapat kesalahan pada isian form:</div>
                    <ul class="list-disc list-inside text-xs space-y-1">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <!-- Page Body -->
        <main class="flex-1 px-4 sm:px-8 pb-12">
            @yield('content')
        </main>
    </div>

    <script>
        (function initAdminSidebarState() {
            const sidebar = document.getElementById('admin-sidebar');
            if (!sidebar) return;
            if (window.innerWidth >= 768 && localStorage.getItem('adminSidebarCollapsed') === 'true') {
                sidebar.classList.add('is-collapsed');
            }
        })();

        function isMobileViewport() {
            return window.innerWidth < 768;
        }

        function openMobileAdminSidebar() {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('admin-sidebar-backdrop');
            if (sidebar) sidebar.classList.remove('max-md:-translate-x-full');
            if (backdrop) backdrop.classList.remove('hidden');
        }

        function closeMobileAdminSidebar() {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('admin-sidebar-backdrop');
            if (sidebar) sidebar.classList.add('max-md:-translate-x-full');
            if (backdrop) backdrop.classList.add('hidden');
        }

        function toggleAdminSidebar() {
            const sidebar = document.getElementById('admin-sidebar');
            if (!sidebar) return;

            if (isMobileViewport()) {
                const isClosed = sidebar.classList.contains('max-md:-translate-x-full');
                if (isClosed) {
                    openMobileAdminSidebar();
                } else {
                    closeMobileAdminSidebar();
                }
            } else {
                const collapsed = sidebar.classList.toggle('is-collapsed');
                localStorage.setItem('adminSidebarCollapsed', collapsed ? 'true' : 'false');
            }
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && isMobileViewport()) {
                closeMobileAdminSidebar();
            }
        });

        window.addEventListener('resize', function() {
            if (!isMobileViewport()) {
                const backdrop = document.getElementById('admin-sidebar-backdrop');
                if (backdrop) backdrop.classList.add('hidden');
            }
        });
    </script>
</body>
</html>
