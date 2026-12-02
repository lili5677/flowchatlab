@extends('admin.layout')

@section('title', 'Detail Tugas ' . $task->kode)
@section('page-title', 'Detail Tugas Keterampilan')
@section('page-subtitle', 'Pratinjau skenario masalah dan diagram kunci jawaban flowchart.')

@push('head')
    @vite(['resources/js/flowchart-editor.js'])
@endpush

@section('header-actions')
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.quiz-keterampilan.edit', $task->id) }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold text-xs shadow-sm transition">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
            <span>Edit Tugas</span>
        </a>
        <a href="{{ route('admin.quiz-keterampilan.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-slate-300 hover:bg-slate-100 text-slate-700 font-bold text-xs transition">
            Kembali
        </a>
    </div>
@endsection

@section('content')
<div class="w-full space-y-6">

    <!-- Card Overview -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-2xs space-y-6">
        
        <!-- Header Badges -->
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
            <div class="flex items-center gap-2.5">
                <span class="px-3 py-1 rounded-full text-xs font-mono font-black bg-slate-900 text-white">
                    {{ $task->kode }}
                </span>
                @if($task->level == 1)
                    <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-100 text-emerald-800">Tingkat 1 - Mudah</span>
                @elseif($task->level == 2)
                    <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-amber-100 text-amber-800">Tingkat 2 - Sedang</span>
                @else
                    <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-rose-100 text-rose-800">Tingkat 3 - Sulit</span>
                @endif
            </div>
            <span class="text-xs font-bold text-slate-400">
                {{ count($graphKunci['nodes'] ?? $task->langkah ?? []) }} Simbol · {{ count($graphKunci['edges'] ?? []) }} Panah
            </span>
        </div>

        <!-- Judul & Skenario -->
        <div class="space-y-2">
            <h2 class="text-lg font-black text-slate-900">
                {{ $task->judul }}
            </h2>
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70 text-xs text-slate-700 font-medium leading-relaxed">
                {{ $task->soal }}
            </div>
        </div>

        <!-- Visual Graph Kunci Preview -->
        <div class="space-y-3 pt-2">
            <div class="text-[11px] font-black uppercase tracking-wider text-slate-400">
                Diagram Kunci Jawaban Flowchart
            </div>
            <div class="rounded-3xl border-2 border-slate-200 bg-[#FFFDF7] overflow-auto">
                <div id="admin-show-flowchart-paper" class="min-w-[720px]"></div>
            </div>
        </div>

        <!-- Custom Feedback Preview (2 Kolom) -->
        <div class="space-y-3 pt-4 border-t border-slate-100">
            <div class="text-[11px] font-black uppercase tracking-wider text-slate-400">
                Feedback &amp; Pembahasan Evaluasi (Kustom)
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200/80 space-y-1.5">
                    <div class="text-[10px] font-black uppercase tracking-wider text-emerald-800"><i class="bi bi-check-circle-fill text-emerald-600"></i> Jika Jawaban Benar</div>
                    <p class="text-xs text-emerald-950 font-medium leading-relaxed">
                        {{ $task->feedback_benar ?: 'Belum diisi (akan menggunakan pesan standar sistem).' }}
                    </p>
                </div>
                <div class="p-4 rounded-2xl bg-rose-50/70 border border-rose-200/80 space-y-1.5">
                    <div class="text-[10px] font-black uppercase tracking-wider text-rose-800"><i class="bi bi-x-circle-fill text-rose-600"></i> Jika Jawaban Salah</div>
                    <p class="text-xs text-rose-950 font-medium leading-relaxed">
                        {{ $task->feedback_salah ?: 'Belum diisi (akan menggunakan pesan koreksi standar sistem).' }}
                    </p>
                </div>
            </div>
        </div>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const graphData = @json($graphKunci);
        const initPreview = () => {
            if (! window.FlowchartCanvasEditor) {
                setTimeout(initPreview, 40);
                return;
            }
            new window.FlowchartCanvasEditor({
                container: '#admin-show-flowchart-paper',
                mode: 'readonly',
                height: 620,
                initialGraph: graphData,
            });
        };
        initPreview();
    });
</script>
@endsection
