<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quiz Pengetahuan – Riwayat Pengerjaan - Flowchart Lab</title>
    <meta name="description" content="Kamu telah mengerjakan Quiz Pengetahuan. Lihat hasil sebelumnya atau mulai pengerjaan ulang.">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <!-- Styles & Scripts via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-b from-amber-400 via-amber-200 to-amber-100 text-slate-900 flex flex-col antialiased selection:bg-amber-300 selection:text-amber-950">

    <!-- ================= NAVBAR ================= -->
    <x-site-navbar active="quiz-pengetahuan" theme="amber" />

    <!-- ================= MAIN CONTENT ================= -->
    <main class="flex-1 flex items-center justify-center px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <div class="w-full max-w-xl space-y-6">

            <!-- Badge Row -->
            <div class="flex items-center justify-center gap-2">
                <span class="bg-emerald-600 text-white font-extrabold text-[11px] px-3.5 py-1 rounded-full uppercase tracking-wider shadow-2xs">
                    Modul Dasar Flowchart
                </span>
                <span class="bg-white/80 backdrop-blur-xs text-amber-950 border border-amber-200 font-bold text-[11px] px-3.5 py-1 rounded-full uppercase tracking-wider shadow-2xs">
                    {{ $lastAttempt ? 'Riwayat Pengerjaan' : 'Quiz Pengetahuan' }}
                </span>
            </div>

            <!-- Title -->
            <div class="text-center space-y-1.5">
                <h1 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight leading-tight">
                    @if($lastAttempt)
                        Kamu Sudah Pernah<br>Mengerjakan Quiz Ini!
                    @else
                        Siap Uji Pengetahuan<br>Algoritma Visualmu?
                    @endif
                </h1>
                <p class="text-sm text-slate-700 font-medium">
                    @if($lastAttempt)
                        Berikut hasil pengerjaan terakhir kamu. Pilih tindakan yang ingin dilakukan.
                    @else
                        20 soal pilihan ganda, 3 tingkat kesulitan, diacak setiap sesi. Selesaikan semua untuk mendapatkan nilai dan rekap pembahasan.
                    @endif
                </p>
            </div>

            @if($lastAttempt)
            <!-- Previous Score Card -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-amber-200/80 shadow-2xl space-y-5">

                <!-- Predicate Badge -->
                <div class="text-center">
                    @if ($lastAttempt->is_passed)
                        <span class="inline-flex items-center gap-2 bg-emerald-600 text-white font-extrabold text-xs sm:text-sm px-5 py-2 rounded-full uppercase tracking-wider shadow-md shadow-emerald-600/20">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                            </svg>
                            {{ $predicateConfig['badge'] }}
                        </span>
                    @else
                        <span class="inline-flex items-center gap-2 bg-rose-600 text-white font-extrabold text-xs sm:text-sm px-5 py-2 rounded-full uppercase tracking-wider shadow-md shadow-rose-600/20">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            {{ $predicateConfig['badge'] }}
                        </span>
                    @endif
                </div>

                <!-- Score Display -->
                <div class="flex items-center justify-center gap-6">
                    @php
                        $circumference = 339.29;
                        $offset = $circumference - (($lastAttempt->score / 100) * $circumference);
                        $gaugeColor = $lastAttempt->is_passed ? 'stroke-emerald-500' : 'stroke-rose-500';
                    @endphp
                    <div class="relative w-36 h-36 flex items-center justify-center shrink-0">
                        <svg class="w-full h-full score-circle" viewBox="0 0 120 120">
                            <circle cx="60" cy="60" r="54" class="stroke-slate-100 fill-none" stroke-width="10" />
                            <circle cx="60" cy="60" r="54"
                                    class="{{ $gaugeColor }} fill-none"
                                    stroke-width="10"
                                    stroke-linecap="round"
                                    stroke-dasharray="{{ $circumference }}"
                                    stroke-dashoffset="{{ $offset }}" />
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                            <span class="text-4xl font-black text-slate-900 tracking-tight leading-none">
                                {{ $lastAttempt->score }}
                            </span>
                            <span class="text-[9px] font-black tracking-widest text-slate-400 uppercase mt-1">SKOR AKHIR</span>
                        </div>
                    </div>

                    <!-- Stats -->
                    <div class="space-y-3 flex-1">
                        <div class="flex items-center gap-2.5">
                            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 w-20 shrink-0">Jawaban Benar</span>
                            <span class="font-black text-slate-900 text-sm">{{ $lastAttempt->correct_count }}<span class="text-slate-400 font-semibold text-xs"> / {{ $lastAttempt->total_questions }} soal</span></span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 w-20 shrink-0">Total Poin</span>
                            <span class="font-black text-slate-900 text-sm">{{ $lastAttempt->total_points }}<span class="text-slate-400 font-semibold text-xs"> / 100</span></span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 w-20 shrink-0">Status KKM</span>
                            @if ($lastAttempt->is_passed)
                                <span class="bg-emerald-100 text-emerald-800 font-black text-[10px] px-2.5 py-0.5 rounded-full inline-flex items-center gap-1"><i class="bi bi-check-lg"></i> Lulus (KKM {{ $passingScore }})</span>
                            @else
                                <span class="bg-rose-100 text-rose-800 font-black text-[10px] px-2.5 py-0.5 rounded-full inline-flex items-center gap-1"><i class="bi bi-x-lg"></i> Belum Lulus (KKM {{ $passingScore }})</span>
                            @endif
                        </div>
                        <div class="flex items-center gap-2.5">
                            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 w-20 shrink-0">Dikerjakan</span>
                            <span class="font-semibold text-slate-600 text-xs">{{ $lastAttempt->completed_at?->locale('id')->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>

                <!-- Divider -->
                <div class="border-t border-slate-100"></div>

                <!-- Action Buttons -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <!-- Review Hasil -->
                    <a href="{{ route('quiz.result', $lastAttempt->id) }}"
                       id="btn-lihat-hasil"
                       class="w-full bg-slate-100 hover:bg-slate-200 text-slate-900 font-extrabold text-xs sm:text-[13px] px-6 py-3.5 rounded-full inline-flex items-center justify-center gap-2.5 transition shadow-2xs cursor-pointer">
                        <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <span>Lihat Hasil Sebelumnya</span>
                    </a>

                    <!-- Kerjakan Ulang -->
                    <form method="POST" action="{{ route('quiz.retry') }}" id="form-retry">
                        @csrf
                        <button type="submit"
                                id="btn-kerjakan-ulang"
                                class="w-full bg-amber-500 hover:bg-amber-600 text-white font-extrabold text-xs sm:text-[13px] uppercase tracking-wide px-6 py-3.5 rounded-full inline-flex items-center justify-center gap-2.5 shadow-lg shadow-amber-500/30 transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            <span>Kerjakan Ulang</span>
                        </button>
                    </form>
                </div>

                <!-- Info note -->
                <p class="text-center text-[11px] text-slate-400 font-medium">
                    <i class="bi bi-exclamation-triangle-fill text-amber-500"></i> Mengerjakan ulang akan memulai sesi baru. Riwayat pengerjaan sebelumnya tetap tersimpan.
                </p>
            </div>

            <!-- 3 Rule Cards (Tampil juga ketika sudah ada riwayat pengerjaan) -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-amber-200/80 shadow-xl space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                        <div class="w-8 h-8 rounded-xl bg-blue-100 text-blue-700 font-black text-xs flex items-center justify-center mb-3">01</div>
                        <h3 class="font-extrabold text-slate-900 text-sm mb-1">20 Soal Adaptif</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">Dibagi 3 tingkat: 8 Mudah, 7 Sedang, 5 Sulit. Urutan diacak setiap sesi.</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                        <div class="w-8 h-8 rounded-xl bg-amber-100 text-amber-700 font-black text-xs flex items-center justify-center mb-3">02</div>
                        <h3 class="font-extrabold text-slate-900 text-sm mb-1">Bertingkat Ketat</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">Tingkat berikutnya terbuka setelah semua soal di tingkat sebelumnya dijawab.</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                        <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 font-black text-xs flex items-center justify-center mb-3">03</div>
                        <h3 class="font-extrabold text-slate-900 text-sm mb-1">Rekap Pembahasan</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">Setelah selesai, kamu bisa lihat rekap dan pembahasan tiap soal secara detail.</p>
                    </div>
                </div>
            </div>
            @else
            {{-- Belum pernah mengerjakan: tampilkan info kuis + tombol mulai --}}
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-amber-200/80 shadow-2xl space-y-5">
                <!-- Rule cards -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                        <div class="w-8 h-8 rounded-xl bg-blue-100 text-blue-700 font-black text-xs flex items-center justify-center mb-3">01</div>
                        <h3 class="font-extrabold text-slate-900 text-sm mb-1">20 Soal Adaptif</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">Dibagi 3 tingkat: 8 Mudah, 7 Sedang, 5 Sulit. Urutan diacak setiap sesi.</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                        <div class="w-8 h-8 rounded-xl bg-amber-100 text-amber-700 font-black text-xs flex items-center justify-center mb-3">02</div>
                        <h3 class="font-extrabold text-slate-900 text-sm mb-1">Bertingkat Ketat</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">Tingkat berikutnya terbuka setelah semua soal di tingkat sebelumnya dijawab.</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                        <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 font-black text-xs flex items-center justify-center mb-3">03</div>
                        <h3 class="font-extrabold text-slate-900 text-sm mb-1">Rekap Pembahasan</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">Setelah selesai, kamu bisa lihat rekap dan pembahasan tiap soal secara detail.</p>
                    </div>
                </div>
                <div class="border-t border-slate-100"></div>
                <!-- Start Button -->
                @auth
                <form method="POST" action="{{ route('quiz.retry') }}">
                    @csrf
                    <button type="submit"
                        class="w-full bg-amber-500 hover:bg-amber-600 text-white font-extrabold text-sm uppercase tracking-wide px-6 py-3.5 rounded-full inline-flex items-center justify-center gap-2.5 shadow-lg shadow-amber-500/30 transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Mulai Quiz Pengetahuan Sekarang</span>
                    </button>
                </form>
                @else
                <button type="button"
                    onclick="document.getElementById('modal-login-guard').classList.remove('hidden'); document.getElementById('modal-login-guard').classList.add('flex');"
                    class="w-full bg-amber-500 hover:bg-amber-600 text-white font-extrabold text-sm uppercase tracking-wide px-6 py-3.5 rounded-full inline-flex items-center justify-center gap-2.5 shadow-lg shadow-amber-500/30 transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Mulai Quiz Pengetahuan Sekarang</span>
                </button>
                @endauth
                <p class="text-center text-[11px] text-slate-400 font-medium">
                    <i class="bi bi-stopwatch"></i> Tidak ada batas waktu. Jawab dengan cermat dan teliti.
                </p>
            </div>
            @endif

            <!-- Sub info cards -->
            <div class="grid grid-cols-2 gap-3">
                <div class="bg-white/80 rounded-2xl p-4 border border-amber-200/80 shadow-xs flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center text-lg shrink-0"><i class="bi bi-laptop"></i></div>
                    <div>
                        <div class="font-extrabold text-xs text-slate-900">20 Soal Adaptif</div>
                        <p class="text-[10px] text-slate-600 mt-0.5">3 tingkat kesulitan: Mudah, Sedang, Sulit.</p>
                    </div>
                </div>
                <a href="{{ route('materi') }}" class="bg-white/80 hover:bg-amber-50/80 rounded-2xl p-4 border border-amber-200/80 shadow-xs flex items-center gap-3 transition group">
                    <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-lg shrink-0"><i class="bi bi-book-half"></i></div>
                    <div>
                        <div class="font-extrabold text-xs text-slate-900 group-hover:text-amber-800 flex items-center gap-1">
                            <span>Pelajari Materi</span>
                            <span class="text-slate-400 group-hover:text-amber-600 text-[9px]">↗</span>
                        </div>
                        <p class="text-[10px] text-slate-600 mt-0.5">Baca materi sebelum mengerjakan ulang.</p>
                    </div>
                </a>
            </div>

        </div>
    </main>

    <!-- ================= FOOTER ================= -->
    <x-site-footer />

    {{-- Modal: Login Guard untuk Guest --}}
    @guest
    <div id="modal-login-guard" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-900/50 p-4 backdrop-blur-sm">
        <div class="w-full max-w-sm rounded-3xl border border-slate-200 bg-white p-7 text-center shadow-2xl">
            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-amber-100 text-amber-600">
                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <h3 class="mb-2 text-lg font-extrabold text-slate-800">Login Diperlukan</h3>
            <p class="mb-6 text-sm leading-relaxed text-slate-500">
                Kamu harus masuk ke akun terlebih dahulu untuk mengerjakan Quiz Pengetahuan. Nilai dan histori pengerjaan kamu akan tersimpan otomatis.
            </p>
            <div class="flex flex-col gap-3">
                <a href="{{ route('login') }}"
                   class="w-full rounded-xl bg-amber-500 px-4 py-2.5 text-sm font-extrabold text-white shadow-md transition hover:bg-amber-600">
                    Masuk ke Akun
                </a>
                <a href="{{ route('register') }}"
                   class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                    Daftar Akun Baru
                </a>
                <button type="button"
                    onclick="document.getElementById('modal-login-guard').classList.add('hidden'); document.getElementById('modal-login-guard').classList.remove('flex');"
                    class="text-xs font-semibold text-slate-400 hover:text-slate-600 mt-1 cursor-pointer">
                    Batal
                </button>
            </div>
        </div>
    </div>
    @endguest
</body>
</html>