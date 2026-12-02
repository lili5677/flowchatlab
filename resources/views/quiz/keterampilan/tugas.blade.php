<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tugas {{ $taskNumber }} dari {{ $totalTasks }} - Quiz Keterampilan Flowchart Lab SMK</title>
    <meta name="description" content="Tantangan Kuis Keterampilan Praktik Alur Flowchart Algoritma Visual Siswa.">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <!-- Styles & Scripts via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/flowchart-editor.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            background-color: #10B981;
            color: #0F172A;
        }

        /* Explicit Two-Column Layout for Desktop (Prevents 90px grid collapse) */
        .quiz-workspace-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
            align-items: start;
            width: 100%;
        }

        @media (min-width: 1024px) {
            .quiz-workspace-grid {
                grid-template-columns: 380px minmax(0, 1fr) !important;
            }
        }

        /* Geometric Flowchart Block Shapes (Option 1: Bentuk Besar & Otentik seperti Gambar 2) */

        /* 1. Terminator (Mulai & Selesai): Kapsul / Oval Emas Tebal seperti Gambar 2 */
        .flow-node-T {
            border-radius: 9999px !important;
            background: linear-gradient(180deg, #FDC02F 0%, #F59E0B 100%) !important;
            border: 2.5px solid #D97706 !important;
            color: #0F172A !important;
            padding: 0.95rem 2.75rem !important;
            font-weight: 900 !important;
            box-shadow: 0 8px 20px -3px rgba(245, 158, 11, 0.45) !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            min-width: 220px !important;
            max-width: 92% !important;
            text-align: center !important;
            transition: all 0.2s ease !important;
        }
        .flow-node-T:hover {
            transform: translateY(-2px) scale(1.01) !important;
            box-shadow: 0 12px 24px -3px rgba(245, 158, 11, 0.55) !important;
        }

        /* 2. Input/Output: Jajar Genjang Gelap Elegan seperti Gambar 2 */
        .flow-node-IO {
            background-color: #0F172A !important;
            border: 2px solid #334155 !important;
            color: #F8FAFC !important;
            transform: skewX(-14deg) !important;
            border-radius: 6px !important;
            padding: 0.95rem 2.75rem !important;
            font-weight: 800 !important;
            box-shadow: 0 8px 22px -3px rgba(15, 23, 42, 0.4) !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            min-width: 260px !important;
            max-width: 92% !important;
            text-align: center !important;
            transition: all 0.2s ease !important;
        }
        .flow-node-IO .flow-unskew {
            transform: skewX(14deg) !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 0.6rem !important;
            width: 100% !important;
        }
        .flow-node-IO:hover {
            transform: translateY(-2px) skewX(-14deg) scale(1.01) !important;
            box-shadow: 0 12px 26px -3px rgba(15, 23, 42, 0.5) !important;
        }

        /* 3. Keputusan (Decision): Belah Ketupat (Diamond / Rhombus) Standar ANSI/ISO */
        .flow-node-D {
            position: relative !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            min-width: 320px !important;
            max-width: 520px !important;
            width: 100% !important;
            min-height: 130px !important;
            padding: 1.5rem 3.5rem !important;
            background: transparent !important;
            border: none !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            text-align: center !important;
            transition: transform 0.2s ease, filter 0.2s ease !important;
            filter: drop-shadow(0 8px 22px rgba(245, 158, 11, 0.32));
        }
        .flow-node-D:hover {
            transform: translateY(-2px) scale(1.01) !important;
            filter: drop-shadow(0 12px 28px rgba(245, 158, 11, 0.42));
        }
        .flow-diamond-svg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
            overflow: visible;
        }
        .flow-diamond-polygon {
            fill: #FFFDF7;
            stroke: #F59E0B;
            stroke-width: 2.8;
            stroke-linejoin: round;
            vector-effect: non-scaling-stroke;
            transition: all 0.2s ease;
        }
        .flow-node-D.is-correct {
            filter: drop-shadow(0 8px 22px rgba(16, 185, 129, 0.35)) !important;
        }
        .flow-node-D.is-correct .flow-diamond-polygon {
            fill: #F0FDF4 !important;
            stroke: #10B981 !important;
            stroke-width: 3.2 !important;
        }
        .flow-node-D.is-wrong {
            filter: drop-shadow(0 8px 22px rgba(244, 63, 94, 0.35)) !important;
        }
        .flow-node-D.is-wrong .flow-diamond-polygon {
            fill: #FFF1F2 !important;
            stroke: #F43F5E !important;
            stroke-width: 3.2 !important;
        }
        .flow-node-D.is-placeholder .flow-diamond-polygon {
            fill: #FFFBEB !important;
            stroke: #FCD34D !important;
            stroke-dasharray: 6 4 !important;
        }
        .flow-diamond-content {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            width: 100%;
            max-width: 82%;
        }

        /* 4. Proses: Persegi Panjang Biru Rapi ANSI/ISO */
        .flow-node-P {
            background: linear-gradient(180deg, #F0F9FF 0%, #E0F2FE 100%) !important;
            border: 2.5px solid #0284C7 !important;
            color: #0369A1 !important;
            border-radius: 10px !important;
            padding: 0.95rem 2.5rem !important;
            font-weight: 800 !important;
            box-shadow: 0 8px 22px -3px rgba(2, 132, 199, 0.25) !important;
            display: inline-flex !important;
            flex-direction: column !important;
            align-items: center !important;
            justify-content: center !important;
            min-width: 250px !important;
            max-width: 92% !important;
            text-align: center !important;
            transition: all 0.2s ease !important;
        }
        .flow-node-P:hover {
            transform: translateY(-2px) scale(1.01) !important;
            box-shadow: 0 12px 26px -3px rgba(2, 132, 199, 0.35) !important;
        }

        /* 5. Belum Dipilih: Kartu Pilihan Cepat 4 Simbol */
        .flow-node-empty {
            background-color: #FFFFFF !important;
            border: 2.5px dashed #CBD5E1 !important;
            border-radius: 20px !important;
            padding: 1.25rem 1.5rem !important;
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
            justify-content: center !important;
            min-width: 280px !important;
            max-width: 480px !important;
            width: 100% !important;
            text-align: center !important;
            box-shadow: 0 4px 12px -2px rgba(148, 163, 184, 0.15) !important;
            transition: all 0.2s ease !important;
        }
        .flow-node-empty:hover {
            border-color: #F59E0B !important;
            background-color: #FFFDF7 !important;
        }

        /* Vertical Flow Arrow Connector (Tanda Panah Tegas seperti Gambar 2) */
        .flow-connector-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 32px;
            position: relative;
            user-select: none;
        }
        .flow-connector-line {
            width: 2.5px;
            height: 20px;
            background-color: #334155;
        }
        .flow-connector-arrow {
            width: 0;
            height: 0;
            border-left: 6px solid transparent;
            border-right: 6px solid transparent;
            border-top: 8px solid #334155;
            margin-top: -1px;
        }

        /* Branching Flowchart Layout (Splitter & Merge seperti Gambar 2) */
        .branch-splitter-wrapper {
            width: 100%;
            max-width: 580px;
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            user-select: none;
            margin-top: 2px;
            margin-bottom: 8px;
        }

        .branch-crossbar-row {
            width: 100%;
            position: relative;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 0 12%;
        }

        .branch-crossbar-line {
            position: absolute;
            top: 0;
            left: 25%;
            right: 25%;
            height: 2.5px;
            background-color: #334155;
        }

        .branch-arm {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            z-index: 2;
            top: -12px;
        }

        .branch-merge-wrapper {
            width: 100%;
            max-width: 580px;
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            user-select: none;
            margin-top: 8px;
            margin-bottom: 2px;
        }

        .branch-merge-row {
            width: 100%;
            position: relative;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            padding: 0 12%;
            height: 20px;
        }

        .branch-merge-line {
            position: absolute;
            bottom: 0;
            left: 25%;
            right: 25%;
            height: 2.5px;
            background-color: #334155;
        }

        .branch-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.25rem;
            width: 100%;
            max-width: 660px;
        }

        @media (min-width: 640px) {
            .branch-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 639px) {
            .flow-node-T,
            .flow-node-IO,
            .flow-node-P,
            .flow-node-empty {
                min-width: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
                padding: 0.85rem 1.25rem !important;
            }
            .flow-node-D {
                min-width: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
                padding: 1.25rem 1.5rem !important;
            }
        }
    </style>
</head>
<body class="min-h-screen bg-[#10B981] text-slate-900 flex flex-col antialiased selection:bg-emerald-200 selection:text-emerald-950">

    <!-- ================= NAVBAR ================= -->
    <header class="w-full bg-white/95 backdrop-blur-md sticky top-0 z-40 border-b border-slate-100 transition-all">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            
            <!-- Left: Logo & Brand Name -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-9 h-9 group-hover:scale-105 transition-transform duration-200">
                <div class="flex flex-col">
                    <span class="font-extrabold text-[17px] text-slate-900 tracking-tight leading-snug">Flowchart Lab</span>
                    <span class="font-bold text-[10px] tracking-wider text-[#EA580C] uppercase leading-none mt-0.5">BELAJAR ALGORITMA VISUAL</span>
                </div>
            </a>

            <!-- Center Info: Progress indicator -->
            <div class="hidden sm:flex items-center gap-2 bg-slate-100 px-4 py-1.5 rounded-full border border-slate-200/80">
                <span class="text-xs font-bold text-slate-600">Progres Kuis:</span>
                <span class="text-xs font-black text-slate-900">Tugas {{ $taskNumber }} dari {{ $totalTasks }}</span>
                <div class="flex items-center gap-1.5 ml-2">
                    @for($i = 1; $i <= $totalTasks; $i++)
                        <span class="w-2.5 h-2.5 rounded-full {{ $i < $taskNumber ? 'bg-emerald-500' : ($i === $taskNumber ? 'bg-amber-500 ring-2 ring-amber-300' : 'bg-slate-300') }}"></span>
                    @endfor
                </div>
            </div>

            
            <!-- Right: Exit Button -->
            <button type="button" onclick="openExitModal()"
                class="inline-flex items-center gap-2 rounded-full border border-rose-200 bg-white px-4 py-2.5 text-xs font-bold text-rose-600 shadow-sm transition-all duration-200 hover:bg-rose-50 hover:shadow-md active:scale-95 cursor-pointer">
                <svg class="h-4 w-4" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M10 17l5-5-5-5m5 5H3m9-9h6a2 2 0 012 2v14a2 2 0 01-2 2h-6"/>
                </svg>
                <span>Keluar Kuis</span>
            </button>
        </div>
    </header>

    <!-- ================= MAIN CONTENT ================= -->
    <main class="flex-1 py-6 sm:py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-6xl mx-auto space-y-6">

            <!-- ================= 2. KARTU JUDUL & STATUS ================= -->
            <div class="bg-white rounded-[28px] sm:rounded-[34px] p-6 sm:p-8 shadow-xl shadow-amber-950/10 border border-white">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    
                    <!-- Left: Titles & Badges -->
                    <div class="space-y-2.5">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="bg-[#059669] text-white font-black text-[10px] sm:text-[11px] uppercase tracking-wider px-3.5 py-1 rounded-full shadow-xs">
                                KUIS KETERAMPILAN
                            </span>
                            <span class="bg-[#FFF1F2] border border-[#FECDD3] text-[#E11D48] font-black text-[10px] sm:text-[11px] uppercase tracking-wider px-3.5 py-1 rounded-full">
                                PRAKTIK ALUR DIAGRAM
                            </span>
                            <span class="bg-amber-100 text-[#92400E] font-extrabold text-[10px] sm:text-[11px] px-3 py-1 rounded-full">
                                STANDAR ANSI / ISO 5807
                            </span>
                        </div>

                        <h1 class="text-2xl sm:text-3xl lg:text-[34px] font-black text-slate-900 tracking-tight leading-tight">
                            {{ $currentTask['judul'] }}
                        </h1>

                        <p class="text-slate-600 font-medium text-xs sm:text-sm max-w-2xl leading-relaxed">
                            Rakit blok logika ke dalam kanvas alur secara terstruktur. Pilih bentuk simbol yang tepat untuk setiap instruksi algoritma.
                        </p>
                    </div>

                    <!-- Right: 3 Summary Status Boxes -->
                    <div class="grid grid-cols-3 gap-2 sm:gap-3 shrink-0 w-full lg:w-auto">
                        <!-- Box 1: Tugas Ke- -->
                        <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-2.5 sm:p-3.5 text-center min-w-0">
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider block">Tugas</span>
                            <span class="text-sm sm:text-lg font-black text-slate-900 mt-0.5 block">
                                {{ sprintf('%02d', $taskNumber) }} <span class="text-[11px] sm:text-xs text-slate-400 font-bold">/ {{ sprintf('%02d', $totalTasks) }}</span>
                            </span>
                        </div>

                        <!-- Box 2: Skor Sementara -->
                        <div class="bg-emerald-50/80 border border-emerald-200 rounded-2xl p-2.5 sm:p-3.5 text-center min-w-0">
                            <span class="text-[10px] font-black text-emerald-800 uppercase tracking-wider block">Skor Smt.</span>
                            <span class="text-sm sm:text-lg font-black text-emerald-600 mt-0.5 block">
                                {{ $skorSementara }} <span class="text-[11px] sm:text-xs text-emerald-700/60 font-bold">Poin</span>
                            </span>
                        </div>

                        <!-- Box 3: Waktu Berjalan (UI Timer Display) -->
                        <div class="bg-amber-50/80 border border-amber-200 rounded-2xl p-2.5 sm:p-3.5 text-center min-w-0">
                            <span class="text-[10px] font-black text-amber-800 uppercase tracking-wider block">Waktu</span>
                            <span id="quiz-timer-display" class="text-sm sm:text-lg font-black text-amber-900 mt-0.5 block font-mono">
                                00:00
                            </span>
                        </div>
                    </div>

                </div>
            </div>

            <!-- ================= 3. PETA TUGAS (3 KARTU HORIZONTAL) ================= -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5">
                @foreach($allTasks as $idx => $t)
                    @php
                        $isCompleted = ($allResults[$idx] ?? null) !== null;
                        $isActive = ($idx === $currentIndex);
                        $isLocked = (! $isCompleted && ! $isActive);
                        $tScore = $allResults[$idx]['skor'] ?? null;
                    @endphp

                    <div class="rounded-2xl p-4 transition-all {{ $isActive ? 'bg-white border-2 border-slate-900 shadow-lg shadow-slate-900/10' : ($isCompleted ? 'bg-white/95 border border-emerald-200 shadow-sm' : 'bg-white/60 border border-white/50 opacity-70') }}">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[10px] font-black uppercase tracking-wider px-2.5 py-0.5 rounded-full {{ $isActive ? 'bg-slate-900 text-white' : ($isCompleted ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600') }}">
                                {{ $t['kode'] }} • Level {{ $t['level'] ?? ($idx + 1) }}
                            </span>

                            @if($isCompleted)
                                <span class="bg-emerald-500 text-white text-[10px] font-black px-2 py-0.5 rounded-full flex items-center gap-1">
                                    <i class="bi bi-check-lg"></i> {{ $tScore }} Poin
                                </span>
                            @elseif($isActive)
                                <span class="bg-amber-400 text-slate-950 text-[10px] font-black px-2 py-0.5 rounded-full uppercase tracking-wider">
                                    FOKUS AKTIF
                                </span>
                            @else
                                <span class="text-slate-400 text-xs font-bold flex items-center gap-1">
                                    <i class="bi bi-lock-fill"></i> Terkunci
                                </span>
                            @endif
                        </div>

                        <div class="text-xs sm:text-[13px] font-black text-slate-900 truncate">
                            {{ $t['judul'] }}
                        </div>
                        <div class="text-[11px] text-slate-500 mt-0.5">
                            {{ $t['nama_level'] ?? 'Tingkat ' . ($idx + 1) }}
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- ================= 4. KARTU SOAL ================= -->
            <div class="bg-white rounded-[28px] p-6 shadow-xl shadow-amber-950/5 border border-white space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2.5 pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <span class="bg-[#059669] text-white font-black text-[10px] uppercase tracking-wider px-3 py-1 rounded-full">
                            LEVEL {{ $currentTask['level'] ?? 1 }} · {{ strtoupper($currentTask['nama_level'] ?? 'MUDAH') }}
                        </span>
                        <span class="bg-slate-100 text-slate-800 font-extrabold text-[10px] uppercase tracking-wider px-3 py-1 rounded-full">
                            KODE: {{ $currentTask['kode'] }}
                        </span>
                    </div>

                    <span class="bg-slate-100 text-slate-600 font-bold text-[11px] px-3 py-1 rounded-full">
                        Mode Uji Mandiri: Tanpa Bantuan
                    </span>
                </div>

                <div>
                    <h2 class="text-xl font-black text-slate-900">
                        {{ $currentTask['judul'] }}
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-700 font-medium leading-relaxed mt-2">
                        {{ $currentTask['soal'] }}
                    </p>
                </div>

                <!-- Yellow notice box -->
                <div class="p-3.5 rounded-2xl bg-[#FFF9EC] border border-[#FDE68A] text-[#92400E] text-xs font-bold flex items-center gap-2.5">
                    <i class="bi bi-exclamation-triangle-fill text-base shrink-0 text-amber-600"></i>
                    <span>Tantangan Praktik: tidak tersedia petunjuk otomatis atau hint pada kuis ini. Analisis logika algoritma dan pilih simbol yang tepat secara mandiri.</span>
                </div>
            </div>

            <!-- ================= 5. DUA KOLOM: PALET & LANGKAH + KANVAS DRAW.IO ================= -->
            <div class="quiz-workspace-grid">

                <!-- ================= KOLOM KIRI: PALET SIMBOL & DAFTAR LANGKAH ================= -->
                <div class="bg-white rounded-[28px] p-5 sm:p-6 shadow-xl shadow-amber-950/5 border border-white space-y-5 min-w-0">

                    @if(! $isSubmitted)
                        <!-- Palet Simbol Draw.io -->
                        <div class="space-y-3 pb-4 border-b border-slate-100">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="font-black text-slate-900 text-sm">1. Palet Simbol Flowchart</h3>
                                    <p class="text-[11px] text-slate-500">Seret simbol ke kanvas (atau klik untuk menambah)</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2.5">
                                <div draggable="true"
                                     data-palette-symbol="T"
                                     onclick="studentAddSymbol('T')"
                                     class="student-palette-item p-3 rounded-2xl border-2 border-amber-300 bg-amber-50 hover:bg-amber-100 cursor-grab active:cursor-grabbing flex flex-col items-center text-center gap-1 transition select-none shadow-2xs">
                                    <span class="px-3.5 py-1 rounded-full bg-amber-300 border border-amber-500 text-[10px] font-black text-slate-900">Terminator</span>
                                    <span class="text-[10px] font-bold text-slate-600">Mulai / Selesai</span>
                                </div>

                                <div draggable="true"
                                     data-palette-symbol="IO"
                                     onclick="studentAddSymbol('IO')"
                                     class="student-palette-item p-3 rounded-2xl border-2 border-slate-300 bg-slate-50 hover:bg-slate-100 cursor-grab active:cursor-grabbing flex flex-col items-center text-center gap-1 transition select-none shadow-2xs">
                                    <span class="px-3.5 py-1 bg-slate-900 text-white text-[10px] font-black rounded-sm -skew-x-12"><span class="inline-block skew-x-12">Input/Output</span></span>
                                    <span class="text-[10px] font-bold text-slate-600">Baca / Cetak</span>
                                </div>

                                <div draggable="true"
                                     data-palette-symbol="P"
                                     onclick="studentAddSymbol('P')"
                                     class="student-palette-item p-3 rounded-2xl border-2 border-sky-300 bg-sky-50 hover:bg-sky-100 cursor-grab active:cursor-grabbing flex flex-col items-center text-center gap-1 transition select-none shadow-2xs">
                                    <span class="px-3.5 py-1 rounded-md bg-sky-200 border border-sky-500 text-[10px] font-black text-sky-950">Proses</span>
                                    <span class="text-[10px] font-bold text-slate-600">Hitung / Aksi</span>
                                </div>

                                <div draggable="true"
                                     data-palette-symbol="D"
                                     onclick="studentAddSymbol('D')"
                                     class="student-palette-item p-3 rounded-2xl border-2 border-orange-300 bg-orange-50 hover:bg-orange-100 cursor-grab active:cursor-grabbing flex flex-col items-center text-center gap-1 transition select-none shadow-2xs">
                                    <span class="relative inline-flex items-center justify-center w-24 h-11">
                                        <svg class="absolute inset-0 w-full h-full" viewBox="0 0 100 50" preserveAspectRatio="none" aria-hidden="true">
                                            <polygon points="50,2 98,25 50,48 2,25"
                                                    fill="#FEF3C7" stroke="#F59E0B" stroke-width="2.5"
                                                    stroke-linejoin="round" vector-effect="non-scaling-stroke"/>
                                        </svg>
                                        <span class="relative text-[10px] font-black text-amber-900">Keputusan</span>
                                    </span>
                                    <span class="text-[10px] font-bold text-slate-600">Cabang Ya / Tidak</span>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                        <div>
                            <h3 class="font-black text-slate-900 text-sm">{{ $isSubmitted ? 'Daftar Langkah Soal' : '2. Label Langkah Soal' }}</h3>
                            <p class="text-[11px] text-slate-500">{{ $isSubmitted ? 'Langkah yang tersedia pada soal' : 'Seret ke simbol di kanvas atau klik untuk menempelkan' }}</p>
                        </div>
                        <span class="bg-slate-100 text-slate-800 text-[10px] font-black px-3 py-1 rounded-full">
                            {{ count($shuffledSteps) }} Langkah
                        </span>
                    </div>

                    <!-- Steps Pool List -->
                    <div id="step-pool-list" class="space-y-2.5">
                        @foreach($shuffledSteps as $index => $step)
                            @php
                                $teksStep = $step['teks'];
                                $cleanDisplayTeks = ucfirst(preg_replace('/^(ya|tidak)\s*:\s*/i', '', $teksStep));
                                $isInstalled = false;
                                if ($isSubmitted && $result) {
                                    $evalSource = $result['evaluasi_langkah'] ?? [];
                                    foreach ($evalSource as $ans) {
                                        $ansClean = ucfirst(preg_replace('/^(ya|tidak)\s*:\s*/i', '', $ans['teks'] ?? ''));
                                        if (mb_strtolower($ans['teks'] ?? '') === mb_strtolower($teksStep) || mb_strtolower($ansClean) === mb_strtolower($cleanDisplayTeks)) {
                                            $isInstalled = true;
                                            break;
                                        }
                                    }
                                }
                            @endphp

                            <div id="pool-item-{{ $index }}"
                                 draggable="{{ $isSubmitted ? 'false' : 'true' }}"
                                 data-step-index="{{ $index }}"
                                 data-step-text="{{ $cleanDisplayTeks }}"
                                 onclick="{{ $isSubmitted ? '' : 'assignPoolStepToCanvas(' . $index . ')' }}"
                                 class="step-pool-item p-3 rounded-2xl border border-slate-200/90 bg-slate-50/70 transition select-none flex items-center justify-between gap-3 {{ $isSubmitted ? 'opacity-60 cursor-default' : 'hover:border-amber-400 hover:bg-amber-50/60 cursor-pointer group shadow-2xs' }} {{ $isInstalled ? 'opacity-45 bg-slate-100 text-slate-400' : '' }}">
                                 
                                <div class="flex items-center gap-2.5 min-w-0 flex-1">
                                    <span class="w-6 h-6 rounded-lg bg-white border border-slate-200 text-slate-700 text-[11px] font-black flex items-center justify-center shrink-0 shadow-2xs">
                                        {{ $loop->iteration }}
                                    </span>
                                    <span class="text-xs sm:text-[13px] font-bold text-slate-800 leading-snug break-words min-w-0">
                                        {{ $cleanDisplayTeks }}
                                    </span>
                                </div>

                                @if(! $isSubmitted)
                                    <span id="pool-badge-{{ $index }}" class="px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-100 text-emerald-800 shrink-0 transition">
                                        Pasang
                                    </span>
                                @elseif($isInstalled)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-100 text-emerald-800 shrink-0">
                                        <i class="bi bi-check-lg"></i>
                                    </span>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <!-- Kriteria Penilaian Card -->
                    <div class="mt-4 p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2">
                        <div class="text-xs font-black text-slate-900 flex items-center gap-1.5">
                            <i class="bi bi-card-checklist text-emerald-600"></i>
                            <span>Kriteria Penilaian:</span>
                        </div>
                        <ul class="text-[11px] text-slate-600 space-y-1.5 leading-relaxed font-medium">
                            <li class="flex items-start gap-1.5">
                                <span class="text-emerald-600 font-bold">•</span>
                                <span><strong>Lengkap:</strong> Seluruh {{ count($shuffledSteps) }} langkah terpasang dengan labelnya.</span>
                            </li>
                            <li class="flex items-start gap-1.5">
                                <span class="text-emerald-600 font-bold">•</span>
                                <span><strong>Simbol Tepat:</strong> Pemilihan bentuk simbol standar ANSI/ISO (bobot 50%).</span>
                            </li>
                            <li class="flex items-start gap-1.5">
                                <span class="text-emerald-600 font-bold">•</span>
                                <span><strong>Alur &amp; Cabang Ya/Tidak Tepat:</strong> Urutan panah serta cabang Ya dan Tidak dari Keputusan sesuai logika soal, bebas di posisi mana pun di layar (bobot 50%).</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- ================= KOLOM KANAN: KANVAS DRAW.IO ================= -->
                <div class="bg-white rounded-[28px] p-5 sm:p-6 shadow-xl shadow-amber-950/5 border border-white space-y-4 min-w-0">
                    <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-slate-100">
                        <div>
                            <h3 class="font-black text-slate-900 text-sm">Kanvas Diagram Flowchart</h3>
                            <p class="text-[11px] text-slate-500">
                                {{ $isSubmitted ? 'Tata letak diagram sesuai susunanmu beserta catatan koreksi langsung pada kanvas' : 'Tarik panah dari titik keluar bawah/samping simbol menuju titik masuk atas simbol berikutnya' }}
                            </p>
                        </div>

                        @if(! $isSubmitted)
                            <div class="flex flex-wrap items-center gap-1.5">
                                <button type="button" onclick="studentCanvas?.zoomOut()" class="px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 cursor-pointer" title="Perkecil">−</button>
                                <button type="button" onclick="studentCanvas?.resetZoom()" class="px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-[11px] font-bold text-slate-700 cursor-pointer">100%</button>
                                <button type="button" onclick="studentCanvas?.zoomIn()" class="px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 cursor-pointer" title="Perbesar">+</button>
                                <button type="button" onclick="clearCanvas()" aria-label="Reset Susunan Kanvas" class="text-[11px] font-bold text-slate-500 hover:text-rose-600 bg-slate-100 hover:bg-rose-50 px-3 py-1.5 rounded-full border border-slate-200 transition cursor-pointer flex items-center gap-1">
                                    <i class="bi bi-arrow-repeat"></i>
                                    <span>Reset Kanvas</span>
                                </button>
                            </div>
                        @endif
                    </div>

                    @if(! $isSubmitted)
                        <!-- Inspector Bar for Selected Symbol -->
                        <div id="student-inspector-bar" class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/90">
                            <div id="student-inspector-empty" class="text-xs text-slate-600 font-medium flex flex-wrap items-center gap-2">
                                <span class="px-2 py-0.5 rounded-md bg-amber-100 text-amber-900 font-extrabold text-[10px]">TIPS</span>
                                <span>Seret simbol dari Palet ke kanvas, klik simbol untuk memilih label langkah, lalu tarik panah antar titik sambung (<strong class="text-emerald-700">Ya</strong> / <strong class="text-rose-600">Tidak</strong> pada Keputusan).</span>
                            </div>
                            <div id="student-inspector-active" class="hidden flex flex-wrap items-center gap-2.5">
                                <span class="text-[11px] font-black text-slate-700 uppercase tracking-wider">Simbol Terpilih:</span>
                                <select id="student-node-symbol"
                                        onchange="if(selectedStudentNodeId) studentCanvas?.updateNodeSymbol(selectedStudentNodeId, this.value)"
                                        class="px-2.5 py-1.5 rounded-xl border border-slate-300 bg-white text-xs font-bold focus:outline-none focus:ring-2 focus:ring-amber-400">
                                    <option value="T">Terminator</option>
                                    <option value="IO">Input/Output</option>
                                    <option value="P">Proses</option>
                                    <option value="D">Keputusan (Ya / Tidak)</option>
                                </select>
                                <select id="student-node-label-select"
                                        onchange="if(selectedStudentNodeId) studentCanvas?.updateNodeText(selectedStudentNodeId, this.value)"
                                        class="flex-1 min-w-[200px] px-3 py-1.5 rounded-xl border border-slate-300 bg-white text-xs font-bold focus:outline-none focus:ring-2 focus:ring-amber-400">
                                    <option value="">-- Pilih Teks Langkah Soal --</option>
                                </select>
                                <button type="button" onclick="studentCanvas?.removeSelectedNode()"
                                        class="px-3 py-1.5 rounded-xl bg-rose-100 hover:bg-rose-200 text-rose-800 text-xs font-extrabold transition cursor-pointer inline-flex items-center gap-1">
                                    <i class="bi bi-trash-fill"></i> Hapus
                                </button>
                            </div>
                        </div>
                    @endif

                    <!-- Canvas Area -->
                    @if($isSubmitted && $result)
                        @if(($result['mode'] ?? '') === 'graph' && ! empty($result['siswa_graph']))
                            <div class="rounded-3xl border-2 border-amber-300/70 bg-[#FFFDF7] overflow-auto">
                                <div id="student-result-flowchart-paper" class="min-w-[740px]"></div>
                            </div>
                        @else
                            <!-- Legacy Submitted Render Fallback -->
                            <div id="canvas-container" class="min-h-[380px] p-4 sm:p-6 rounded-3xl bg-[#FFFDF7] border-2 border-dashed border-[#FBD688] flex flex-col items-center justify-start space-y-1.5">
                                @if(empty($result['evaluasi_langkah']))
                                    <div class="py-16 text-center text-xs text-slate-400 font-medium">
                                        Tidak ada langkah yang terpasang pada kanvas saat dikirim.
                                    </div>
                                @else
                                    @foreach($result['evaluasi_langkah'] as $idx => $eval)
                                        @php
                                            $isSymbolOk = (bool) ($eval['is_simbol_benar'] ?? false);
                                            $isOrderOk = array_key_exists('is_urutan_benar', $eval) ? (bool) $eval['is_urutan_benar'] : ! ($eval['is_salah'] ?? false);
                                        @endphp
                                        <div class="w-full max-w-md p-3.5 rounded-2xl border {{ ($isSymbolOk && $isOrderOk) ? 'bg-emerald-50 border-emerald-300' : 'bg-rose-50 border-rose-300' }} space-y-1.5">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="text-xs font-extrabold text-slate-900">{{ $idx + 1 }}. {{ $eval['teks'] }}</span>
                                                <span class="text-[10px] font-black px-2 py-0.5 rounded bg-white border border-slate-200">{{ $eval['simbol_siswa'] ?: '?' }}</span>
                                            </div>
                                            <div class="flex flex-wrap gap-1.5">
                                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black inline-flex items-center gap-1 {{ $isSymbolOk ? 'bg-emerald-100 text-emerald-900' : 'bg-rose-100 text-rose-900' }}">
                                                    <i class="bi {{ $isSymbolOk ? 'bi-check-lg' : 'bi-x-lg' }}"></i> {{ $isSymbolOk ? 'Simbol Tepat' : 'Simbol Tidak Tepat' }}
                                                </span>
                                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black inline-flex items-center gap-1 {{ $isOrderOk ? 'bg-emerald-100 text-emerald-900' : 'bg-rose-100 text-rose-900' }}">
                                                    <i class="bi {{ $isOrderOk ? 'bi-check-lg' : 'bi-x-lg' }}"></i> {{ $isOrderOk ? 'Letak Tepat' : 'Peletakan Salah' }}
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        @endif
                    @else
                        <div class="rounded-3xl border-2 border-dashed border-[#FBD688] bg-[#FFFDF7] overflow-auto">
                            <div id="student-flowchart-paper" class="min-w-[740px]"></div>
                        </div>

                        <form id="quiz-submit-form" action="{{ route('quiz.keterampilan.submit') }}" method="POST">
                            @csrf
                            <input type="hidden" name="graph_json" id="student-graph-json-input" value='{"nodes":[],"edges":[]}'>
                        </form>
                    @endif
                </div>

            </div>

            <!-- ================= 6. KOTAK SOLUSI TEPAT & ANALISIS ALUR (PASCA-KIRIM) ================= -->
            @if($isSubmitted && $result)
                <div id="solusi-section" class="bg-white rounded-[28px] p-6 sm:p-8 shadow-xl shadow-amber-950/5 border border-white space-y-5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                        <div>
                            <span class="bg-[#059669] text-white font-black text-[10px] sm:text-[11px] uppercase tracking-wider px-3.5 py-1 rounded-full shadow-xs">
                                KOTAK SOLUSI TEPAT &amp; ANALISIS ALUR
                            </span>
                            <h2 class="text-2xl font-black text-slate-900 mt-2">
                                Pembahasan Tugas {{ $taskNumber }}: {{ $currentTask['judul'] }}
                            </h2>
                        </div>

                        <div class="bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3 text-right">
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider block">Skor Tugas</span>
                            <span class="text-2xl font-black {{ $result['skor'] >= 75 ? 'text-emerald-600' : 'text-amber-600' }}">
                                {{ $result['skor'] }} <span class="text-xs text-slate-400 font-bold">/ 100</span>
                            </span>
                        </div>
                    </div>

                    <!-- Koreksi Evaluasi / Feedback Pembahasan -->
                    <div class="p-4 rounded-2xl {{ $result['is_semua_benar'] ? 'bg-emerald-50/80 border border-emerald-200' : 'bg-rose-50/80 border border-rose-200' }} space-y-2">
                        <div class="text-xs font-black {{ $result['is_semua_benar'] ? 'text-emerald-800' : 'text-rose-800' }} flex items-center gap-1.5">
                            @if($result['is_semua_benar'])
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Catatan Penilaian: Sempurna</span>
                            @else
                                <i class="bi bi-exclamation-triangle-fill"></i>
                                <span>Catatan Koreksi &amp; Feedback Perbaikan:</span>
                            @endif
                        </div>
                        <ul class="space-y-1.5 text-xs sm:text-[13px] font-semibold leading-relaxed {{ $result['is_semua_benar'] ? 'text-emerald-700' : 'text-rose-700' }}">
                            @foreach($result['pesan'] as $pesan)
                                <li class="flex items-start gap-2">
                                    <span class="shrink-0">@if($result['is_semua_benar'])<i class="bi bi-check-lg"></i>@else &bull; @endif</span>
                                    <span>{!! nl2br(e($pesan)) !!}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    @if(! $result['is_semua_benar'] && ! empty($result['feedback_kustom']))
                        <div class="p-4 rounded-2xl bg-amber-50/80 border border-amber-200 space-y-1">
                            <div class="text-xs font-black text-amber-900"><i class="bi bi-lightbulb-fill text-amber-600"></i> Catatan Pembahasan Soal:</div>
                            <p class="text-xs sm:text-[13px] font-medium text-amber-900 leading-relaxed">
                                {!! nl2br(e($result['feedback_kustom'])) !!}
                            </p>
                        </div>
                    @endif
                    </div>
            @endif
            <!-- ================= 7. BILAH AKSI BAWAH ================= -->
            <div class="bg-white rounded-[24px] p-4 sm:p-5 shadow-xl shadow-amber-950/10 border border-white flex flex-col sm:flex-row items-center {{ $isSubmitted ? 'justify-end' : 'justify-between' }} gap-4">
                
                @if(! $isSubmitted)
                    <!-- Pre-submission Actions -->
                    <div class="text-xs sm:text-sm font-bold text-slate-600">
                        <span id="canvas-count-label" class="text-slate-900 font-black text-base">0</span> dari {{ count($shuffledSteps) }} langkah terpasang
                    </div>

                    <button type="button" onclick="submitCanvasForm()" aria-label="Kumpulkan Jawaban Tugas Ini" class="w-full sm:w-auto bg-slate-900 hover:bg-slate-800 text-white font-black text-sm py-4 px-9 rounded-full shadow-lg shadow-slate-900/25 transition cursor-pointer hover:scale-[1.02]">
                        Kumpulkan Jawaban →
                    </button>
                @else
                    <!-- Post-submission Actions -->
                    <form action="{{ route('quiz.keterampilan.next') }}" method="POST" class="w-full sm:w-auto">
                        @csrf
                        <button type="submit" class="w-full sm:w-auto bg-[#10B981] hover:bg-[#059669] text-white font-black text-sm py-3.5 px-8 rounded-full shadow-lg shadow-emerald-600/20 text-center transition cursor-pointer hover:scale-[1.02]">
                            {{ $isLastTask ? 'Lanjut ke Hasil Akhir Kuis →' : 'Tugas Berikutnya (' . ($taskNumber + 1) . '/' . $totalTasks . ') →' }}
                        </button>
                    </form>
                @endif
            </div>

        </div>
    </main>

    <!-- UI Scripts -->
    <script>
        // 1. Stopwatch Timer Display
        let secondsPassed = 0;
        const timerEl = document.getElementById('quiz-timer-display');
        if (timerEl) {
            setInterval(() => {
                secondsPassed++;
                const mins = String(Math.floor(secondsPassed / 60)).padStart(2, '0');
                const secs = String(secondsPassed % 60).padStart(2, '0');
                timerEl.innerText = `${mins}:${secs}`;
            }, 1000);
        }
    </script>

    @if(! $isSubmitted)
        <script>
            const rawPoolSteps = [
                @foreach($shuffledSteps as $sIdx => $s)
                    @php
                        $rawTeks = $s['teks'];
                        $cleanTeks = ucfirst(preg_replace('/^(ya|tidak)\s*:\s*/i', '', $rawTeks));
                    @endphp
                    {
                        poolIndex: {{ $sIdx }},
                        rawTeks: @json($rawTeks),
                        cleanTeks: @json($cleanTeks)
                    },
                @endforeach
            ];

            let studentCanvas = null;
            let selectedStudentNodeId = null;

            function normalizeLabel(str) {
                return (str || '').trim().toLowerCase();
            }

            function syncPoolAndInspector(graph) {
                const nodes = graph?.nodes || [];
                const usedSet = new Set(nodes.map(n => normalizeLabel(n.teks)).filter(Boolean));

                // Update count label at bottom bar
                const countLabel = document.getElementById('canvas-count-label');
                if (countLabel) {
                    const labelledCount = nodes.filter(n => (n.teks || '').trim() !== '').length;
                    countLabel.innerText = labelledCount;
                }

                // Dim/mark pool items that are already placed on canvas
                rawPoolSteps.forEach((step) => {
                    const item = document.getElementById('pool-item-' + step.poolIndex);
                    const badge = document.getElementById('pool-badge-' + step.poolIndex);
                    const isUsed = usedSet.has(normalizeLabel(step.cleanTeks)) || usedSet.has(normalizeLabel(step.rawTeks));

                    if (item) {
                        if (isUsed) {
                            item.classList.add('opacity-45', 'bg-slate-100', 'text-slate-400');
                        } else {
                            item.classList.remove('opacity-45', 'bg-slate-100', 'text-slate-400');
                        }
                    }
                    if (badge) {
                        if (isUsed) {
                            badge.innerHTML = '<i class="bi bi-check-lg"></i> Terpasang';
                            badge.className = 'px-2 py-0.5 rounded-full text-[10px] font-black bg-slate-200 text-slate-600 shrink-0 transition inline-flex items-center gap-1';
                        } else {
                            badge.innerText = 'Pasang';
                            badge.className = 'px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-100 text-emerald-800 shrink-0 transition';
                        }
                    }
                });

                // Refresh label dropdown options in inspector
                const labelSelect = document.getElementById('student-node-label-select');
                if (labelSelect) {
                    const currentVal = labelSelect.value;
                    let optsHtml = '<option value="">-- Pilih Teks Langkah Soal --</option>';
                    rawPoolSteps.forEach((step) => {
                        const isUsed = usedSet.has(normalizeLabel(step.cleanTeks)) && normalizeLabel(currentVal) !== normalizeLabel(step.cleanTeks);
                        const suffix = isUsed ? ' (Sudah dipakai)' : '';
                        optsHtml += `<option value="${escapeHtml(step.cleanTeks)}">${escapeHtml(step.cleanTeks)}${suffix}</option>`;
                    });
                    labelSelect.innerHTML = optsHtml;
                    labelSelect.value = currentVal;
                }
            }

            function studentAddSymbol(simbol) {
                if (! studentCanvas) return;
                studentCanvas.addNode(simbol);
            }

            function assignPoolStepToCanvas(poolIndex) {
                if (! studentCanvas) return;
                const step = rawPoolSteps[poolIndex];
                if (! step) return;

                if (selectedStudentNodeId) {
                    studentCanvas.updateNodeText(selectedStudentNodeId, step.cleanTeks);
                    return;
                }

                // Auto-pick first unlabelled node on canvas if user hasn't clicked a node yet
                const graph = studentCanvas.exportGraph();
                const unlabelled = (graph.nodes || []).find(n => (n.teks || '').trim() === '');
                if (unlabelled) {
                    studentCanvas.updateNodeText(unlabelled.id, step.cleanTeks);
                    const cell = studentCanvas.graph.getCell(unlabelled.id);
                    if (cell) studentCanvas.selectElement(cell);
                    return;
                }

                openInfoModal();
            }

            function clearCanvas() {
                if (! studentCanvas) return;
                studentCanvas.clear();
            }

            function submitCanvasForm() {
                if (! studentCanvas) return;
                const graph = studentCanvas.exportGraph();
                const input = document.getElementById('student-graph-json-input');
                if (input) {
                    input.value = JSON.stringify(graph);
                }

                if ((graph.nodes || []).length === 0) {
                    if (! confirm('Kanvas masih kosong. Yakin ingin mengumpulkan jawaban kosong?')) {
                        return;
                    }
                }

                document.getElementById('quiz-submit-form').submit();
            }

            function escapeHtml(string) {
                const div = document.createElement('div');
                div.appendChild(document.createTextNode(string || ''));
                return div.innerHTML;
            }

            document.addEventListener('DOMContentLoaded', function () {
                // Drag from Symbol Palette
                document.querySelectorAll('.student-palette-item[data-palette-symbol]').forEach((el) => {
                    el.addEventListener('dragstart', (e) => {
                        e.dataTransfer.setData('application/flowchart-symbol', el.dataset.paletteSymbol);
                        e.dataTransfer.effectAllowed = 'copy';
                    });
                });

                // Drag Step Labels onto existing nodes on canvas
                document.querySelectorAll('.step-pool-item[data-step-text]').forEach((el) => {
                    el.addEventListener('dragstart', (e) => {
                        e.dataTransfer.setData('application/flowchart-step-text', el.dataset.stepText);
                        e.dataTransfer.effectAllowed = 'copy';
                    });
                });

                const initStudentCanvas = () => {
                    if (! window.FlowchartCanvasEditor) {
                        setTimeout(initStudentCanvas, 40);
                        return;
                    }

                    studentCanvas = new window.FlowchartCanvasEditor({
                        container: '#student-flowchart-paper',
                        mode: 'student',
                        height: 640,
                        onChange: (graph) => {
                            const input = document.getElementById('student-graph-json-input');
                            if (input) {
                                input.value = JSON.stringify(graph);
                            }
                            syncPoolAndInspector(graph);
                        },
                        onSelectNode: (node) => {
                            const emptyEl = document.getElementById('student-inspector-empty');
                            const activeEl = document.getElementById('student-inspector-active');
                            const symSel = document.getElementById('student-node-symbol');
                            const labelSel = document.getElementById('student-node-label-select');

                            if (! node) {
                                selectedStudentNodeId = null;
                                emptyEl?.classList.remove('hidden');
                                activeEl?.classList.add('hidden');
                                return;
                            }

                            selectedStudentNodeId = node.id;
                            emptyEl?.classList.add('hidden');
                            activeEl?.classList.remove('hidden');

                            if (symSel) symSel.value = node.simbol || 'P';
                            if (labelSel) {
                                syncPoolAndInspector(studentCanvas.exportGraph());
                                const matchOpt = Array.from(labelSel.options).find(o => normalizeLabel(o.value) === normalizeLabel(node.teks));
                                labelSel.value = matchOpt ? matchOpt.value : '';
                            }
                        },
                    });
                };

                initStudentCanvas();
            });
        </script>
    @elseif(($result['mode'] ?? '') === 'graph' && ! empty($result['siswa_graph']))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const siswaGraph = @json($result['siswa_graph']);
                const evalPayload = {
                    node_evaluations: @json($result['node_evaluations'] ?? []),
                    edge_evaluations: @json($result['edge_evaluations'] ?? []),
                };

                const initResultCanvas = () => {
                    if (! window.FlowchartCanvasEditor) {
                        setTimeout(initResultCanvas, 40);
                        return;
                    }

                    new window.FlowchartCanvasEditor({
                        container: '#student-result-flowchart-paper',
                        mode: 'readonly',
                        height: 640,
                        initialGraph: siswaGraph,
                        evaluations: evalPayload,
                    });
                };

                initResultCanvas();
            });
        </script>
    @endif

    {{-- ── Exit Modal (always rendered so button works even after submit) ── --}}
    <!-- Modal Konfirmasi Keluar -->
    <div id="exitModal"
        class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-900/50 p-4 backdrop-blur-sm">
        <div class="w-full max-w-sm rounded-3xl border border-slate-200 bg-white p-6 text-center shadow-2xl">
            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-rose-100 text-rose-600">
                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 9v3.75m0 3h.008M10.3 3.86L1.82 18.5A2 2 0 003.55 21h16.9a2 2 0 001.73-2.5L13.7 3.86a2 2 0 00-3.4 0z"/>
                </svg>
            </div>
            <h3 class="mb-2 text-lg font-extrabold text-slate-800">Keluar dari Kuis?</h3>
            <p class="mb-6 text-sm leading-relaxed text-slate-500">
                Sesi kuis keterampilan yang sedang berjalan akan direset. Yakin ingin keluar?
            </p>
            <div class="flex gap-3">
                <button type="button" onclick="closeExitModal()"
                    class="flex-1 rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-bold text-slate-600 transition hover:bg-slate-50 cursor-pointer">
                    Batal
                </button>
                <form action="{{ route('quiz.keterampilan.reset') }}" method="POST" class="flex-1">
                    @csrf
                    <button type="submit"
                        class="w-full rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-bold text-white shadow-md transition hover:bg-rose-700 active:scale-95 cursor-pointer">
                        Ya, Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Info: Pilih Simbol Dulu -->
    <div id="infoModal"
        class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-900/50 p-4 backdrop-blur-sm"
        onclick="if(event.target === this) closeInfoModal()">
        <div class="w-full max-w-sm rounded-3xl border border-slate-200 bg-white p-6 text-center shadow-2xl">
            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-amber-100 text-amber-600">
                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h3 class="mb-2 text-lg font-extrabold text-slate-800">Pilih Simbol Dulu</h3>
            <p class="mb-6 text-sm leading-relaxed text-slate-500">
                Seret atau klik simbol dari <strong>"1. Palet Simbol Flowchart"</strong> terlebih dahulu,
                lalu tempelkan teks langkah ini ke simbol tersebut.
            </p>
            <button type="button" onclick="closeInfoModal()"
                class="w-full rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white shadow-md transition hover:bg-slate-800 active:scale-95 cursor-pointer">
                Mengerti
            </button>
        </div>
    </div>
    <script>
        function openExitModal() {
            const modal = document.getElementById('exitModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
        function closeExitModal() {
            const modal = document.getElementById('exitModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
        function openInfoModal() {
            const modal = document.getElementById('infoModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
        function closeInfoModal() {
            const modal = document.getElementById('infoModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>

</body>
</html>
