<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quiz Keterampilan - Flowchart Lab</title>
    <meta name="description" content="Quiz Keterampilan Praktik Alur Flowchart Algoritma Visual untuk Pelajar SMA/SMK/MA.">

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
            background-color: #F8FAFC;
            color: #0F172A;
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-b from-emerald-500 via-emerald-300 to-emerald-200 text-slate-900 flex flex-col antialiased selection:bg-emerald-300 selection:text-emerald-950">

    <!-- ================= NAVBAR ================= -->
    <x-site-navbar active="quiz-keterampilan" theme="emerald" />

    <!-- ================= MAIN CONTENT ================= -->
    <main class="flex-1 py-8 sm:py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto space-y-8">

            <!-- Hero Intro Card -->
            <div class="bg-white rounded-[32px] sm:rounded-[36px] p-6 sm:p-10 shadow-xl shadow-slate-200/50 border border-slate-100">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                    <div class="bg-[#059669] text-white font-black text-[11px] sm:text-xs uppercase tracking-wider px-4 py-1.5 rounded-full inline-flex items-center gap-2 shadow-sm">
                        <i class="bi bi-puzzle-fill"></i>
                        <span>QUIZ KETERAMPILAN BELAJAR ALGORITMA VISUAL</span>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="bg-[#FFF1F2] border border-[#FECDD3] text-[#E11D48] font-black text-[10px] sm:text-[11px] uppercase tracking-wider px-3.5 py-1 rounded-full">
                            PRAKTIK MANDIRI
                        </span>
                    </div>
                </div>

                <h1 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight leading-tight">
                    Tantangan Praktik Merakit <span class="text-[#EF4444]">Flowchart</span>
                </h1>

                <p class="text-slate-600 font-medium text-sm sm:text-base leading-relaxed mt-4 max-w-2xl">
                    Uji pemahaman mendalammu dalam menyusun diagram alir algoritma standar ANSI/ISO. Kamu akan menyelesaikan 3 tantangan tugas langsung di kanvas interaktif.
                </p>

                <!-- Current Score Card (if authenticated) -->
                @auth
                    @if(Auth::user()->skor_praktik !== null)
                        @php
                            $sp = (int) Auth::user()->skor_praktik;
                            $spLulus = $sp >= 75;
                            $spCirc = 339.29;
                            $spOffset = $spCirc - (($sp / 100) * $spCirc);
                            $spGauge = $spLulus ? 'stroke-emerald-500' : 'stroke-rose-500';
                            if ($sp >= 85)     { $spBadge = 'SANGAT TERAMPIL'; $spIcon = 'bi-stars'; $spBadgeClass = 'bg-emerald-600'; }
                            elseif ($sp >= 75) { $spBadge = 'KOMPETEN'; $spIcon = 'bi-check-circle-fill'; $spBadgeClass = 'bg-emerald-600'; }
                            elseif ($sp >= 60) { $spBadge = 'CUKUP KOMPETEN'; $spIcon = 'bi-graph-up-arrow'; $spBadgeClass = 'bg-amber-500'; }
                            else               { $spBadge = 'PERLU LATIHAN'; $spIcon = 'bi-book-half'; $spBadgeClass = 'bg-rose-600'; }
                        @endphp
                        <div class="mt-6 bg-slate-50 rounded-3xl p-6 border border-slate-200 shadow-sm space-y-5">
                            <!-- Predikat Badge -->
                            <div class="text-center">
                                <span class="inline-flex items-center gap-2 {{ $spBadgeClass }} text-white font-extrabold text-xs px-5 py-2 rounded-full uppercase tracking-wider shadow-md">
                                    <i class="bi {{ $spIcon }}"></i>
                                    <span>{{ $spBadge }}</span>
                                </span>
                            </div>

                            <!-- Score Display -->
                            <div class="flex items-center justify-center gap-6">
                                <div class="relative w-32 h-32 flex items-center justify-center shrink-0">
                                    <svg class="w-full h-full score-circle" viewBox="0 0 120 120" style="transform: rotate(-90deg)">
                                        <circle cx="60" cy="60" r="54" class="stroke-slate-200 fill-none" stroke-width="10" />
                                        <circle cx="60" cy="60" r="54"
                                                class="{{ $spGauge }} fill-none"
                                                stroke-width="10"
                                                stroke-linecap="round"
                                                stroke-dasharray="{{ $spCirc }}"
                                                stroke-dashoffset="{{ $spOffset }}" />
                                    </svg>
                                    <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                                        <span class="text-3xl font-black text-slate-900 tracking-tight leading-none">{{ $sp }}</span>
                                        <span class="text-[9px] font-black tracking-widest text-slate-400 uppercase mt-1">SKOR PRAKTIK</span>
                                    </div>
                                </div>
                                <!-- Stats -->
                                <div class="space-y-3 flex-1">
                                    <div class="flex items-center gap-2.5">
                                        <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 w-20 shrink-0">Skor Praktik</span>
                                        <span class="font-black text-slate-900 text-sm">{{ $sp }}<span class="text-slate-400 font-semibold text-xs"> / 100</span></span>
                                    </div>
                                    <div class="flex items-center gap-2.5">
                                        <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 w-20 shrink-0">Status KKM</span>
                                        @if($spLulus)
                                            <span class="bg-emerald-100 text-emerald-800 font-black text-[10px] px-2.5 py-0.5 rounded-full inline-flex items-center gap-1"><i class="bi bi-check-lg"></i> Lulus (KKM 75)</span>
                                        @else
                                            <span class="bg-rose-100 text-rose-800 font-black text-[10px] px-2.5 py-0.5 rounded-full inline-flex items-center gap-1"><i class="bi bi-x-lg"></i> Belum Lulus (KKM 75)</span>
                                        @endif
                                    </div>
                                    <div class="flex items-center gap-2.5">
                                        <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 w-20 shrink-0">Dikerjakan</span>
                                        <span class="font-semibold text-slate-600 text-xs">
                                            {{ isset($completedAt) && $completedAt ? $completedAt->locale('id')->diffForHumans() : '1 sesi yang lalu' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="border-t border-slate-200"></div>

                            <!-- Action Buttons -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <a href="{{ route('quiz.keterampilan.hasil') }}"
                                   class="w-full bg-slate-100 hover:bg-slate-200 text-slate-900 font-extrabold text-xs sm:text-[13px] px-6 py-3.5 rounded-full inline-flex items-center justify-center gap-2.5 transition shadow-2xs cursor-pointer">
                                    <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                    <span>Lihat Hasil Sebelumnya</span>
                                </a>
                                <form action="{{ route('quiz.keterampilan.mulai') }}" method="POST" id="form-retry-kt">
                                    @csrf
                                    <button type="submit"
                                            class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold text-xs sm:text-[13px] uppercase tracking-wide px-6 py-3.5 rounded-full inline-flex items-center justify-center gap-2.5 shadow-lg shadow-emerald-500/30 transition cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                        <span>Kerjakan Ulang</span>
                                    </button>
                                </form>
                            </div>
                            <p class="text-center text-[11px] text-slate-400 font-medium">
                                <i class="bi bi-exclamation-triangle-fill text-amber-500"></i> Mengerjakan ulang akan memulai sesi baru. Skor praktik sebelumnya akan tertimpa.
                            </p>
                        </div>
                    @endif
                @endauth

                <!-- 3 Rule Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-8">
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                        <div class="w-8 h-8 rounded-xl bg-blue-100 text-blue-700 font-black text-xs flex items-center justify-center mb-3">
                            01
                        </div>
                        <h3 class="font-extrabold text-slate-900 text-sm mb-1">3 Tugas Berjenjang</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            1 tugas Level 1 (Mudah), 1 tugas Level 2 (Sedang), dan 1 tugas Level 3 (Sulit) diundi secara acak.
                        </p>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                        <div class="w-8 h-8 rounded-xl bg-amber-100 text-amber-700 font-black text-xs flex items-center justify-center mb-3">
                            02
                        </div>
                        <h3 class="font-extrabold text-slate-900 text-sm mb-1">Tanpa Hint & Legenda</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Tidak ada tombol cek sementara atau petunjuk simbol. Pilih bentuk simbol dan atur urutan langkah secara mandiri.
                        </p>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                        <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 font-black text-xs flex items-center justify-center mb-3">
                            03
                        </div>
                        <h3 class="font-extrabold text-slate-900 text-sm mb-1">Skor Muncul Usai Kirim</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Setelah menekan "Kirim jawaban", kanvas akan terkunci dan sistem server menampilkan koreksi serta skor perolehan.
                        </p>
                    </div>
                </div>

                <!-- Action Button -->
                @auth
                    @if(Auth::user()->skor_praktik === null)
                        <div class="mt-8 pt-6 border-t border-slate-100 flex flex-col sm:flex-row items-center gap-3">
                            <form action="{{ route('quiz.keterampilan.mulai') }}" method="POST" class="w-full sm:w-auto">
                                @csrf
                                <button type="submit" class="w-full sm:w-auto bg-[#10B981] hover:bg-[#059669] text-white font-black text-sm py-4 px-10 rounded-full shadow-lg shadow-emerald-600/25 text-center transition cursor-pointer hover:scale-[1.02]">
                                    Mulai Kuis Keterampilan Sekarang →
                                </button>
                            </form>
                        </div>
                    @endif
                @else
                    {{-- Guest: tampilkan tombol yang membuka modal login --}}
                    <div class="mt-8 pt-6 border-t border-slate-100 flex flex-col sm:flex-row items-center gap-3">
                        <button type="button" onclick="document.getElementById('modal-login-guard').classList.remove('hidden'); document.getElementById('modal-login-guard').classList.add('flex');"
                            class="w-full sm:w-auto bg-[#10B981] hover:bg-[#059669] text-white font-black text-sm py-4 px-10 rounded-full shadow-lg shadow-emerald-600/25 text-center transition cursor-pointer hover:scale-[1.02]">
                            Mulai Kuis Keterampilan Sekarang →
                        </button>
                    </div>
                @endauth
            </div>

        </div>
    </main>

    <!-- ================= FOOTER ================= -->
    <x-site-footer />

    {{-- Modal: Login Guard untuk Guest --}}
    <div id="modal-login-guard" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-900/50 p-4 backdrop-blur-sm">
        <div class="w-full max-w-sm rounded-3xl border border-slate-200 bg-white p-7 text-center shadow-2xl">
            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-amber-100 text-amber-600">
                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <h3 class="mb-2 text-lg font-extrabold text-slate-800">Login Diperlukan</h3>
            <p class="mb-6 text-sm leading-relaxed text-slate-500">
                Kamu harus masuk ke akun terlebih dahulu untuk mengerjakan Quiz Keterampilan. Nilai dan histori pengerjaan kamu akan tersimpan otomatis.
            </p>
            <div class="flex flex-col gap-3">
                <a href="{{ route('login') }}"
                   class="w-full rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-extrabold text-white shadow-md transition hover:bg-emerald-700">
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
</body>
</html>
