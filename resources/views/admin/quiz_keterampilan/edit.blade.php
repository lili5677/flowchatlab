@extends('admin.layout')

@section('title', 'Edit Tugas Quiz Keterampilan ' . $task->kode)
@section('page-title', 'Edit Tugas Keterampilan')
@section('page-subtitle', 'Perbarui skenario studi kasus atau susun ulang kunci flowchart di kanvas drag-and-drop.')

@section('header-actions')
    <a href="{{ route('admin.quiz-keterampilan.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-slate-300 hover:bg-slate-100 text-slate-700 font-bold text-xs transition">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        <span>Kembali ke Daftar</span>
    </a>
@endsection

@section('content')
<div class="w-full">
    <form action="{{ route('admin.quiz-keterampilan.update', $task->id) }}" method="POST" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-2xs space-y-6">
        @csrf
        @method('PUT')

        <!-- Metadata Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div>
                <label for="kode" class="block text-xs font-bold text-slate-700 mb-1.5">Kode Tugas *</label>
                <input type="text" name="kode" id="kode" value="{{ old('kode', $task->kode) }}" placeholder="Contoh: KS-1-5" required
                       class="w-full px-3.5 py-2.5 rounded-xl border @error('kode') border-rose-400 bg-rose-50/50 @else border-slate-200 bg-slate-50/50 @enderror text-xs font-mono font-bold focus:outline-none focus:ring-2 focus:ring-amber-400 focus:bg-white">
                <span class="text-[10px] text-slate-400 mt-1 block">Format unik (e.g. KS-1-X, KS-2-X)</span>
                @error('kode')
                    <p class="text-rose-500 text-[11px] mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="level" class="block text-xs font-bold text-slate-700 mb-1.5">Tingkat Level *</label>
                <select name="level" id="level" required
                        class="w-full px-3.5 py-2.5 rounded-xl border @error('level') border-rose-400 bg-rose-50/50 @else border-slate-200 bg-slate-50/50 @enderror text-xs font-bold focus:outline-none focus:ring-2 focus:ring-amber-400 focus:bg-white">
                    <option value="1" {{ old('level', $task->level) == 1 ? 'selected' : '' }}>Level 1 - Mudah (Sekuensial)</option>
                    <option value="2" {{ old('level', $task->level) == 2 ? 'selected' : '' }}>Level 2 - Sedang (Percabangan)</option>
                    <option value="3" {{ old('level', $task->level) == 3 ? 'selected' : '' }}>Level 3 - Sulit (Perulangan / Kompleks)</option>
                </select>
                @error('level')
                    <p class="text-rose-500 text-[11px] mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="judul" class="block text-xs font-bold text-slate-700 mb-1.5">Judul Kasus *</label>
                <input type="text" name="judul" id="judul" value="{{ old('judul', $task->judul) }}" placeholder="Contoh: Menghitung Keliling Persegi" required
                       class="w-full px-3.5 py-2.5 rounded-xl border @error('judul') border-rose-400 bg-rose-50/50 @else border-slate-200 bg-slate-50/50 @enderror text-xs font-bold focus:outline-none focus:ring-2 focus:ring-amber-400 focus:bg-white">
                @error('judul')
                    <p class="text-rose-500 text-[11px] mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Soal / Instruksi Skenario -->
        <div>
            <label for="soal" class="block text-xs font-bold text-slate-700 mb-1.5">Skenario Masalah &amp; Deskripsi Tugas *</label>
            <textarea name="soal" id="soal" rows="3" required placeholder="Tuliskan skenario masalah yang harus diselesaikan siswa..."
                      class="w-full px-3.5 py-2.5 rounded-xl border @error('soal') border-rose-400 bg-rose-50/50 @else border-slate-200 bg-slate-50/50 @enderror text-xs focus:outline-none focus:ring-2 focus:ring-amber-400 focus:bg-white leading-relaxed">{{ old('soal', $task->soal) }}</textarea>
            @error('soal')
                <p class="text-rose-500 text-[11px] mt-1 font-semibold">{{ $message }}</p>
            @enderror
        </div>

        @include('admin.quiz_keterampilan._graph_builder', [
            'initialGraph' => $graphKunci,
        ])

        <!-- Custom Feedback / Pembahasan Evaluasi (2 Kolom) -->
        <div class="space-y-4 pt-2 border-t border-slate-100">
            <div>
                <h3 class="text-xs font-black uppercase tracking-wider text-slate-800">Feedback &amp; Pembahasan Evaluasi (Kustom)</h3>
                <p class="text-[11px] text-slate-400">Sesuaikan kata-kata feedback evaluasi ketika siswa menjawab benar maupun saat masih perlu koreksi.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="p-4 rounded-2xl bg-emerald-50/50 border border-emerald-200/80 space-y-2">
                    <label for="feedback_benar" class="block text-xs font-extrabold text-emerald-900">
                        <i class="bi bi-check-circle-fill text-emerald-600"></i> Feedback Jika Jawaban Benar
                    </label>
                    <textarea name="feedback_benar" id="feedback_benar" rows="4"
                              placeholder="Contoh: Hebat! Susunan simbol dan panah flowchart sudah tepat sesuai standar ANSI/ISO 5807."
                              class="w-full px-3.5 py-2.5 rounded-xl border @error('feedback_benar') border-rose-400 bg-rose-50/50 @else border-emerald-200 bg-white @enderror text-xs focus:outline-none focus:ring-2 focus:ring-emerald-400 leading-relaxed">{{ old('feedback_benar', $task->feedback_benar) }}</textarea>
                    <p class="text-[11px] text-emerald-700/80">Ditampilkan saat semua simbol dan alur panah siswa benar.</p>
                    @error('feedback_benar')
                        <p class="text-rose-500 text-[11px] font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div class="p-4 rounded-2xl bg-rose-50/50 border border-rose-200/80 space-y-2">
                    <label for="feedback_salah" class="block text-xs font-extrabold text-rose-900">
                        <i class="bi bi-x-circle-fill text-rose-600"></i> Feedback Jika Jawaban Salah / Perlu Koreksi
                    </label>
                    <textarea name="feedback_salah" id="feedback_salah" rows="4"
                              placeholder="Contoh: Periksa kembali pemilihan simbol dan arah panah cabang Ya/Tidak."
                              class="w-full px-3.5 py-2.5 rounded-xl border @error('feedback_salah') border-rose-400 bg-rose-50/50 @else border-rose-200 bg-white @enderror text-xs focus:outline-none focus:ring-2 focus:ring-rose-400 leading-relaxed">{{ old('feedback_salah', $task->feedback_salah) }}</textarea>
                    <p class="text-[11px] text-rose-700/80">Ditampilkan saat ada simbol atau koneksi panah yang masih keliru.</p>
                    @error('feedback_salah')
                        <p class="text-rose-500 text-[11px] font-semibold">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Form Submit -->
        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('admin.quiz-keterampilan.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 text-xs font-extrabold shadow-sm transition cursor-pointer">
                Simpan Perubahan
            </button>
        </div>

    </form>
</div>
@endsection
