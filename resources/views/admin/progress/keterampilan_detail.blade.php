@extends('admin.layout')

@section('title', 'Detail Quiz Keterampilan #' . $log->id . ' - ' . ($user ? $user->name : 'Siswa'))
@section('page-title', 'Detail Evaluasi Quiz Keterampilan')
@section('page-subtitle', 'Riwayat susunan diagram flowchart serta evaluasi tiap tugas praktik siswa.')

@push('head')
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/flowchart-editor.js'])
@endpush

@section('header-actions')
    <div class="flex items-center gap-2">
        @if($user)
            <a href="{{ route('admin.users.show', $user->id) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs transition">
                Profil Siswa
            </a>
        @endif
        <a href="{{ route('admin.progress.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs transition">
            &larr; Kembali ke Rekap
        </a>
    </div>
@endsection

@section('content')
<div class="space-y-6">

    <!-- Overview Result Card -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-2xs">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 pb-6 border-b border-slate-100">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-slate-100 text-slate-700">
                        Percobaan #{{ $log->id }}
                    </span>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase {{ $skorAkhir >= 75 ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                        {{ $skorAkhir >= 85 ? 'Sangat Terampil' : ($skorAkhir >= 75 ? 'Kompeten' : 'Perlu Latihan') }}
                    </span>
                </div>
                <h2 class="text-xl font-black text-slate-900">{{ $user ? $user->name : 'Peserta' }}</h2>
                <div class="text-xs text-slate-500 mt-1">
                    NIS: {{ $user ? $user->display_nis : '-' }} &bull; {{ $user ? $user->display_kelas : '-' }} &bull; {{ $user ? ($user->school ?: '-') : '-' }}
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-4">
                <div class="px-5 py-3 rounded-2xl {{ $skorAkhir >= 75 ? 'bg-purple-50 border border-purple-200' : 'bg-rose-50 border border-rose-200' }}">
                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Skor Akhir Praktik</span>
                    <div class="flex items-baseline gap-1">
                        <span class="text-3xl font-black {{ $skorAkhir >= 75 ? 'text-purple-700' : 'text-rose-700' }}">{{ $skorAkhir }}</span>
                        <span class="text-xs font-bold text-slate-400">/ 100</span>
                    </div>
                </div>

                <div class="px-5 py-3 rounded-2xl bg-slate-50 border border-slate-200">
                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Jumlah Tugas</span>
                    <div class="flex items-baseline gap-1">
                        <span class="text-3xl font-black text-slate-800">{{ count($tasks) }}</span>
                        <span class="text-xs font-bold text-slate-400">Studi Kasus</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="pt-4 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
            <span>Diselesaikan pada: <strong>{{ $log->created_at->format('d M Y, H:i:s') }}</strong></span>
            <span>{{ $log->description }}</span>
        </div>
    </div>

    <!-- Per-Task Detail Cards -->
    <div class="space-y-5">
        <h3 class="text-base font-extrabold text-slate-900 px-1">Rincian Jawaban Diagram Flowchart per Tugas</h3>

        @forelse($tasks as $idx => $task)
            @php
                $res = $results[$idx] ?? [];
                $taskScore = (int) ($res['skor'] ?? ($taskScores[$idx] ?? 0));
                $isOk = (bool) ($res['is_semua_benar'] ?? ($taskScore >= 100));
                $pesanList = $res['pesan'] ?? [];
            @endphp
            <div class="bg-white rounded-3xl p-6 border {{ $isOk ? 'border-emerald-200/80' : 'border-slate-200/80' }} shadow-2xs space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-slate-900 text-white">
                                {{ $task['kode'] ?? ('TUGAS-' . ($idx + 1)) }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">
                                Level {{ $task['level'] ?? ($idx + 1) }} &bull; {{ $task['nama_level'] ?? 'Praktik' }}
                            </span>
                        </div>
                        <h4 class="text-base font-black text-slate-900">{{ $task['judul'] ?? ('Tugas ' . ($idx + 1)) }}</h4>
                        @if(! empty($task['soal']))
                            <p class="text-xs text-slate-600 mt-1">{{ $task['soal'] }}</p>
                        @endif
                    </div>

                    <div class="px-4 py-2 rounded-2xl {{ $taskScore >= 75 ? 'bg-emerald-50 border border-emerald-200' : 'bg-rose-50 border border-rose-200' }} text-right shrink-0">
                        <span class="text-[10px] font-bold uppercase text-slate-500 block">Skor Tugas</span>
                        <span class="text-2xl font-black {{ $taskScore >= 75 ? 'text-emerald-700' : 'text-rose-700' }}">{{ $taskScore }}</span>
                        <span class="text-xs font-bold text-slate-400">/ 100</span>
                    </div>
                </div>

                @if(($res['mode'] ?? '') === 'graph' && ! empty($res['siswa_graph']))
                    <div class="rounded-2xl border-2 border-slate-200 bg-[#FFFDF7] overflow-auto">
                        <div id="admin-keterampilan-paper-{{ $idx }}" class="min-w-[700px]"></div>
                    </div>
                @elseif(! empty($res['evaluasi_langkah']))
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        @foreach($res['evaluasi_langkah'] as $evalStep)
                            @php
                                $stepWrong = (bool) ($evalStep['is_salah'] ?? false);
                            @endphp
                            <div class="p-3 rounded-2xl border {{ $stepWrong ? 'bg-rose-50/70 border-rose-200' : 'bg-emerald-50/70 border-emerald-200' }} text-xs flex items-center justify-between gap-2">
                                <span class="font-bold text-slate-900">{{ $evalStep['teks'] ?? '-' }}</span>
                                <span class="px-2 py-0.5 rounded bg-white border border-slate-200 font-black text-[10px]">
                                    {{ $evalStep['simbol_siswa'] ?: '?' }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-4 rounded-2xl bg-slate-50 text-xs text-slate-500 italic">
                        Rekaman diagram detail tidak tersedia untuk percobaan ini.
                    </div>
                @endif

                @if(! empty($pesanList))
                    <div class="p-3.5 rounded-2xl {{ $isOk ? 'bg-emerald-50/70 border border-emerald-200 text-emerald-800' : 'bg-rose-50/70 border border-rose-200 text-rose-800' }} text-xs space-y-1">
                        <div class="font-black">
                            @if($isOk)
                                <i class="bi bi-check-circle-fill"></i> Evaluasi Tepat:
                            @else
                                <i class="bi bi-exclamation-triangle-fill"></i> Catatan Koreksi:
                            @endif
                        </div>
                        <ul class="space-y-1 font-medium">
                            @foreach($pesanList as $msg)
                                <li>• {{ $msg }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @empty
            <div class="bg-white rounded-3xl p-8 border border-slate-200 text-center text-xs text-slate-500">
                Data tugas untuk riwayat Quiz Keterampilan ini tidak tersedia.
            </div>
        @endforelse
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const graphPayloads = [
            @foreach($tasks as $idx => $task)
                @php $res = $results[$idx] ?? []; @endphp
                @if(($res['mode'] ?? '') === 'graph' && ! empty($res['siswa_graph']))
                    {
                        idx: {{ $idx }},
                        graph: @json($res['siswa_graph']),
                        evaluations: {
                            node_evaluations: @json($res['node_evaluations'] ?? []),
                            edge_evaluations: @json($res['edge_evaluations'] ?? []),
                        }
                    },
                @endif
            @endforeach
        ];

        if (graphPayloads.length === 0) return;

        const initGraphs = () => {
            if (! window.FlowchartCanvasEditor) {
                setTimeout(initGraphs, 40);
                return;
            }
            graphPayloads.forEach((item) => {
                const container = document.getElementById('admin-keterampilan-paper-' + item.idx);
                if (! container) return;
                new window.FlowchartCanvasEditor({
                    container,
                    mode: 'readonly',
                    height: 460,
                    initialGraph: item.graph,
                    evaluations: item.evaluations,
                });
            });
        };

        initGraphs();
    });
</script>
@endsection
