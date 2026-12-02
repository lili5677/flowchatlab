@props([
    'active' => 'home',
    'theme' => 'amber',
])

@php
    $isEmerald = $theme === 'emerald';
    $navHoverClass = $isEmerald ? 'hover:text-emerald-700' : 'hover:text-slate-900';
    $activePillClass = $isEmerald ? 'bg-emerald-100 text-emerald-900' : 'bg-amber-100 text-amber-900';
    $activeArrowClass = $isEmerald ? 'text-emerald-700' : 'text-amber-700';
    $guestBtnClass = $isEmerald
        ? 'bg-emerald-500 hover:bg-emerald-600 text-white'
        : 'bg-amber-400 hover:bg-amber-500 text-slate-950';
    $avatarRingClass = Auth::check() && Auth::user()->isAdmin()
        ? 'ring-amber-400 bg-amber-50'
        : ($isEmerald ? 'ring-emerald-300 bg-emerald-50 hover:ring-emerald-400' : 'ring-sky-300 bg-sky-50 hover:ring-amber-400');
    $tieColor = Auth::check() && Auth::user()->isAdmin()
        ? '#D97706'
        : ($isEmerald ? '#059669' : '#0284C7');
    $roleBadgeClass = $isEmerald
        ? 'bg-emerald-50 text-emerald-800 border border-emerald-200'
        : 'bg-sky-50 text-sky-800 border border-sky-200';
    $adminBtnAccent = $isEmerald ? 'text-emerald-400' : 'text-amber-400';
    $adminBtnIconBg = $isEmerald ? 'bg-emerald-400/20 text-emerald-300' : 'bg-amber-400/20 text-amber-300';
    $adminBtnSub = $isEmerald ? 'text-emerald-300' : 'text-amber-300';
    $isQuizActive = in_array($active, ['quiz-pengetahuan', 'quiz-keterampilan'], true);
@endphp

<!-- ================= NAVBAR ================= -->
<header class="w-full bg-white/95 backdrop-blur-md sticky top-0 z-40 border-b border-slate-100 transition-all">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-20 flex items-center justify-between gap-2">

        <!-- Left: Logo & Brand Name -->
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 group min-w-0 shrink">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-8 h-8 sm:w-9 sm:h-9 shrink-0 group-hover:scale-105 transition-transform duration-200">
            <div class="flex flex-col min-w-0">
                <span class="font-extrabold text-base sm:text-[17px] text-slate-900 tracking-tight leading-snug truncate">Flowchart Lab</span>
                <span class="font-bold text-[9px] sm:text-[10px] tracking-wider text-[#EA580C] uppercase leading-none mt-0.5 truncate">BELAJAR ALGORITMA VISUAL</span>
            </div>
        </a>

        <!-- Center Navigation (Desktop) -->
        <nav class="hidden md:flex items-center gap-1.5 bg-slate-50/70 p-1.5 rounded-full border border-slate-100 shrink-0">
            <a href="{{ route('home') }}"
               class="{{ $active === 'home' ? $activePillClass . ' font-bold px-4 shadow-2xs' : 'text-slate-600 ' . $navHoverClass . ' font-semibold px-3.5 hover:bg-white' }} py-1.5 rounded-full text-[13px] transition">
                Beranda
            </a>
            <a href="{{ route('materi') }}"
               class="{{ $active === 'materi' ? $activePillClass . ' font-bold px-4 shadow-2xs' : 'text-slate-600 ' . $navHoverClass . ' font-semibold px-3.5 hover:bg-white' }} py-1.5 rounded-full text-[13px] transition">
                Materi
            </a>
            <a href="{{ route('simulasi') }}"
               class="{{ $active === 'simulasi' ? $activePillClass . ' font-bold px-4 shadow-2xs' : 'text-slate-600 ' . $navHoverClass . ' font-semibold px-3.5 hover:bg-white' }} py-1.5 rounded-full text-[13px] transition">
                Simulasi
            </a>

            <!-- Quiz Dropdown -->
            <div class="relative" id="quiz-dropdown-wrapper">
                <button type="button"
                        id="quiz-dropdown-btn"
                        onclick="toggleQuizDropdown(event)"
                        aria-expanded="false"
                        aria-controls="quiz-dropdown-menu"
                        class="{{ $isQuizActive ? $activePillClass . ' font-bold px-4 shadow-2xs' : 'text-slate-600 ' . $navHoverClass . ' font-semibold px-3.5 hover:bg-white' }} py-1.5 rounded-full text-[13px] transition inline-flex items-center gap-1.5 cursor-pointer">
                    <span>Quiz</span>
                    <svg id="quiz-dropdown-arrow" class="w-3.5 h-3.5 {{ $isQuizActive ? $activeArrowClass : 'text-slate-400' }} transition-transform duration-200" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                    </svg>
                </button>
                <div id="quiz-dropdown-menu" class="absolute left-0 mt-2 w-52 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 hidden transition-all z-50">
                    <a href="{{ route('quiz.index') }}"
                       class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-bold transition {{ $active === 'quiz-pengetahuan' ? 'text-amber-900 bg-amber-50/80' : 'text-slate-700 hover:bg-amber-50 hover:text-amber-800' }}">
                        <span class="w-6 h-6 rounded-lg {{ $active === 'quiz-pengetahuan' ? 'bg-amber-200 text-amber-800' : 'bg-amber-100 text-amber-700' }} flex items-center justify-center text-xs"><i class="bi bi-book-half"></i></span>
                        <span>Quiz Pengetahuan</span>
                    </a>
                    <a href="{{ route('quiz.keterampilan') }}"
                       class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-bold transition {{ $active === 'quiz-keterampilan' ? 'text-emerald-800 bg-emerald-50/70' : 'text-slate-700 hover:bg-emerald-50 hover:text-emerald-800' }}">
                        <span class="w-6 h-6 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs"><i class="bi bi-puzzle-fill"></i></span>
                        <span>Quiz Keterampilan</span>
                    </a>
                </div>
            </div>
        </nav>

        <!-- Right: User Profile, Auth & Mobile Hamburger -->
        <div class="flex items-center gap-2 sm:gap-4 shrink-0">
            @guest
                <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-extrabold {{ $guestBtnClass }} transition shadow-2xs">
                    <span>Masuk</span>
                    <span>&rarr;</span>
                </a>
            @endguest

            <!-- User Profile Container (Desktop Hover + Touch-Safe Click) -->
            <div class="relative group" id="profile-dropdown-wrapper" onmouseenter="openProfileDropdown()" onmouseleave="closeProfileDropdown()">
                <button type="button"
                        onclick="handleProfileClick(event)"
                        aria-label="Menu Profil Akun"
                        aria-expanded="false"
                        aria-controls="profile-dropdown-menu"
                        class="flex items-center gap-2.5 pl-1 sm:pl-2 cursor-pointer py-1 text-left focus:outline-none">
                    @auth
                        <div class="text-right hidden sm:block">
                            <div class="font-extrabold text-[13px] text-slate-900 leading-tight max-w-[140px] truncate">{{ Auth::user()->name }}</div>
                            <div class="mt-0.5 flex items-center justify-end gap-1.5">
                                @if(Auth::user()->isAdmin())
                                    <span class="bg-amber-100 text-amber-900 border border-amber-300 font-black text-[9px] px-2 py-0.5 rounded uppercase tracking-wider inline-flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                        Admin
                                    </span>
                                @else
                                    <span class="bg-[#FEE3A2] text-[#9A3412] font-black text-[9px] px-2 py-0.5 rounded uppercase tracking-wider inline-block">
                                        Siswa
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endauth

                    <!-- User Avatar -->
                    <div class="relative shrink-0" title="{{ Auth::check() ? Auth::user()->name : 'Klik untuk Masuk Akun' }}">
                        <div class="w-9 h-9 rounded-full ring-2 {{ $avatarRingClass }} ring-offset-2 overflow-hidden flex items-center justify-center shrink-0 shadow-2xs transition">
                            <svg class="w-full h-full text-sky-800" viewBox="0 0 40 40" fill="none">
                                <circle cx="20" cy="20" r="20" fill="{{ Auth::check() && Auth::user()->isAdmin() ? '#FEF3C7' : '#E0F2FE' }}" />
                                <circle cx="20" cy="15" r="7" fill="#FBCFE8" />
                                <path d="M20 9C15 9 14 13 14 15C14 16 15 17 20 17C25 17 26 16 26 15C26 13 25 9 20 9Z" fill="#1E293B" />
                                <path d="M9 36C9 28 14 25 20 25C26 25 31 28 31 36" fill="#FFFFFF" />
                                <path d="M18 25L20 31L22 25" fill="{{ $tieColor }}" />
                                <circle cx="18" cy="14" r="1" fill="#0F172A" />
                                <circle cx="22" cy="14" r="1" fill="#0F172A" />
                                <path d="M18.5 17C19 18 21 18 21.5 17" stroke="#0F172A" stroke-width="0.8" stroke-linecap="round" />
                            </svg>
                        </div>
                        @auth
                            <span class="absolute bottom-0 right-0 w-2.5 h-2.5 {{ Auth::user()->isAdmin() ? 'bg-amber-500' : 'bg-emerald-500' }} border-2 border-white rounded-full"></span>
                        @endauth
                    </div>
                </button>

                <!-- Profile Dropdown (Desktop Hover & Universal Click) -->
                <div id="profile-dropdown-menu" class="absolute right-0 top-full pt-1.5 w-64 sm:w-72 max-w-[calc(100vw-2rem)] hidden md:group-hover:block transition-all duration-150 z-50">
                    <div class="bg-white rounded-2xl shadow-xl border border-slate-200/90 p-3.5 text-slate-800 space-y-3">
                        @auth
                            <div class="px-2 py-1 border-b border-slate-100 pb-2.5">
                                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Akun Masuk</div>
                                <div class="font-black text-sm text-slate-900 truncate">{{ Auth::user()->name }}</div>
                                <div class="text-xs text-slate-500 truncate">{{ Auth::user()->email }}</div>
                                <div class="mt-1.5">
                                    @if(Auth::user()->isAdmin())
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-50 text-amber-900 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                            Administrator Flowchart Lab
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold {{ $roleBadgeClass }}">
                                            Siswa
                                        </span>
                                    @endif
                                </div>
                            </div>

                            @if(Auth::user()->isAdmin())
                                <div class="p-0.5">
                                    <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-between gap-3 w-full px-4 py-3 bg-gradient-to-r from-slate-900 via-slate-850 to-slate-900 hover:from-slate-800 hover:to-slate-750 {{ $adminBtnAccent }} font-black text-xs rounded-xl shadow-md border border-slate-800 transition transform hover:-translate-y-0.5">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-7 h-7 rounded-lg {{ $adminBtnIconBg }} flex items-center justify-center text-sm font-bold">
                                                <i class="bi bi-gear-fill"></i>
                                            </div>
                                            <div class="text-left">
                                                <span class="block text-white font-extrabold text-xs leading-tight">Panel Administrator</span>
                                                <span class="block text-[10px] {{ $adminBtnSub }} font-normal">Kelola Soal, Kasus &amp; Siswa</span>
                                            </div>
                                        </div>
                                        <span class="{{ $adminBtnAccent }} font-extrabold text-sm">&rarr;</span>
                                    </a>
                                </div>
                            @endif

                            <div class="space-y-1 pt-1 border-t border-slate-100">
                                <a href="{{ route('profile.show') }}" class="w-full text-left px-3 py-2 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-100 flex items-center gap-2.5 transition">
                                    <i class="bi bi-person-circle text-slate-500"></i>
                                    <span>Buka Detail Profil</span>
                                </a>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-3 py-2 rounded-xl text-xs font-bold text-rose-600 hover:bg-rose-50 flex items-center gap-2.5 transition cursor-pointer">
                                        <i class="bi bi-box-arrow-right"></i>
                                        <span>Keluar (Logout)</span>
                                    </button>
                                </form>
                            </div>
                        @else
                            <div class="p-2 text-center space-y-2.5">
                                <p class="text-xs text-slate-600 font-medium">Anda belum masuk akun</p>
                                <a href="{{ route('login') }}" class="block w-full py-2.5 bg-amber-400 hover:bg-amber-500 text-slate-950 font-extrabold text-xs rounded-xl transition shadow-sm">
                                    Masuk ke Akun
                                </a>
                                <a href="{{ route('register') }}" class="block w-full py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition">
                                    Daftar Akun Baru
                                </a>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>

            <!-- Mobile Hamburger Button -->
            <button type="button"
                    id="mobile-menu-btn"
                    onclick="toggleMobileMenu()"
                    aria-label="Buka Menu Navigasi"
                    aria-expanded="false"
                    aria-controls="mobile-menu"
                    class="md:hidden p-2 rounded-xl text-slate-700 hover:text-slate-950 hover:bg-slate-100 transition cursor-pointer">
                <svg id="mobile-menu-icon-open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg id="mobile-menu-icon-close" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Nav Drawer (Collapsible) -->
    <div id="mobile-menu" class="hidden md:hidden border-t border-slate-100 bg-white/95 backdrop-blur-md px-4 pt-3 pb-4 space-y-1.5 shadow-lg">
        @auth
            <div class="sm:hidden pb-2.5 mb-2 border-b border-slate-100 flex items-center justify-between gap-2">
                <div class="min-w-0">
                    <div class="font-extrabold text-sm text-slate-900 truncate">{{ Auth::user()->name }}</div>
                    <span class="bg-[#FEE3A2] text-[#9A3412] font-black text-[9px] px-2 py-0.5 rounded uppercase tracking-wider inline-block mt-0.5">
                        {{ Auth::user()->isAdmin() ? 'Administrator' : 'Siswa' }}
                    </span>
                </div>
                @if(Auth::user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="bg-slate-900 text-amber-400 text-[11px] font-bold px-3 py-1.5 rounded-xl shrink-0">
                        Admin &rarr;
                    </a>
                @endif
            </div>
        @endauth

        <a href="{{ route('home') }}"
           class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-sm {{ $active === 'home' ? 'font-bold ' . $activePillClass : 'font-semibold text-slate-700 hover:bg-slate-50' }} transition">
            <i class="bi bi-house-door-fill"></i> Beranda
        </a>
        <a href="{{ route('materi') }}"
           class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-sm {{ $active === 'materi' ? 'font-bold ' . $activePillClass : 'font-semibold text-slate-700 hover:bg-slate-50' }} transition">
            <i class="bi bi-journal-bookmark-fill"></i> Materi Standar Flowchart
        </a>
        <a href="{{ route('simulasi') }}"
           class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-sm {{ $active === 'simulasi' ? 'font-bold ' . $activePillClass : 'font-semibold text-slate-700 hover:bg-slate-50' }} transition">
            <i class="bi bi-lightning-charge-fill"></i> Simulasi Interaktif
        </a>
        <a href="{{ route('quiz.index') }}"
           class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-sm {{ $active === 'quiz-pengetahuan' ? 'font-bold bg-amber-100 text-amber-900' : 'font-semibold text-slate-700 hover:bg-amber-50' }} transition">
            <i class="bi bi-book-half"></i> Quiz Pengetahuan
        </a>
        <a href="{{ route('quiz.keterampilan') }}"
           class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-sm {{ $active === 'quiz-keterampilan' ? 'font-bold bg-emerald-100 text-emerald-900' : 'font-semibold text-slate-700 hover:bg-emerald-50' }} transition">
            <i class="bi bi-puzzle-fill"></i> Quiz Keterampilan
        </a>

        @guest
            <div class="pt-2 mt-2 border-t border-slate-100 grid grid-cols-2 gap-2 sm:hidden">
                <a href="{{ route('login') }}" class="py-2.5 rounded-xl text-xs font-extrabold text-center {{ $guestBtnClass }} shadow-2xs">
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="py-2.5 rounded-xl text-xs font-bold text-center bg-slate-100 text-slate-700 hover:bg-slate-200">
                    Daftar
                </a>
            </div>
        @endguest
    </div>
</header>

<script>
    function toggleMobileMenu() {
        const menu = document.getElementById('mobile-menu');
        const btn = document.getElementById('mobile-menu-btn');
        const openIcon = document.getElementById('mobile-menu-icon-open');
        const closeIcon = document.getElementById('mobile-menu-icon-close');
        if (!menu) return;

        const isHidden = menu.classList.toggle('hidden');
        if (btn) btn.setAttribute('aria-expanded', String(!isHidden));
        if (openIcon && closeIcon) {
            openIcon.classList.toggle('hidden', !isHidden);
            closeIcon.classList.toggle('hidden', isHidden);
        }
    }

    function toggleQuizDropdown(event) {
        if (event) event.stopPropagation();
        const menu = document.getElementById('quiz-dropdown-menu');
        const arrow = document.getElementById('quiz-dropdown-arrow');
        const btn = document.getElementById('quiz-dropdown-btn');
        if (!menu) return;

        const isCurrentlyOpen = !menu.classList.contains('hidden');
        if (isCurrentlyOpen) {
            closeQuizDropdown();
        } else {
            closeProfileDropdown(true);
            menu.classList.remove('hidden');
            if (arrow) arrow.classList.add('rotate-180');
            if (btn) btn.setAttribute('aria-expanded', 'true');
        }
    }

    function closeQuizDropdown() {
        const menu = document.getElementById('quiz-dropdown-menu');
        const arrow = document.getElementById('quiz-dropdown-arrow');
        const btn = document.getElementById('quiz-dropdown-btn');
        if (menu) menu.classList.add('hidden');
        if (arrow) arrow.classList.remove('rotate-180');
        if (btn) btn.setAttribute('aria-expanded', 'false');
    }

    function supportsHover() {
        return window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    }

    function openProfileDropdown() {
        if (!supportsHover()) return;
        const menu = document.getElementById('profile-dropdown-menu');
        if (menu) menu.classList.remove('hidden');
    }

    function closeProfileDropdown(force = false) {
        if (!force && !supportsHover()) return;
        const menu = document.getElementById('profile-dropdown-menu');
        if (menu) menu.classList.add('hidden');
    }

    function handleProfileClick(event) {
        if (event) event.stopPropagation();
        closeQuizDropdown();
        const menu = document.getElementById('profile-dropdown-menu');
        if (menu) {
            menu.classList.toggle('hidden');
        }
    }

    document.addEventListener('click', function(e) {
        const wrapper = document.getElementById('quiz-dropdown-wrapper');
        if (wrapper && !wrapper.contains(e.target)) {
            closeQuizDropdown();
        }
        const pWrapper = document.getElementById('profile-dropdown-wrapper');
        if (pWrapper && !pWrapper.contains(e.target)) {
            closeProfileDropdown(true);
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeQuizDropdown();
            closeProfileDropdown(true);
        }
    });
</script>
