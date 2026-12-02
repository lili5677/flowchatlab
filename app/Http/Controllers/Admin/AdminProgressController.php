<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminProgressController extends Controller
{
    /**
     * Display student learning progress overview & statistics.
     */
    public function index(Request $request): View
    {
        $query = User::where('role', 'siswa')
            ->with([
                'quizAttempts' => function ($q) {
                    $q->orderByDesc('id');
                },
                'activityLogs' => function ($q) {
                    $q->where('action', 'keterampilan_completed')->orderByDesc('id');
                },
            ]);

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%")
                    ->orWhere('school', 'like', "%{$search}%")
                    ->orWhere('kelas', 'like', "%{$search}%");
            });
        }

        if ($request->filled('filter')) {
            $filter = $request->input('filter');
            if ($filter === 'praktik_selesai') {
                $query->whereNotNull('skor_praktik');
            } elseif ($filter === 'praktik_belum') {
                $query->whereNull('skor_praktik');
            } elseif ($filter === 'pengetahuan_lulus') {
                $query->whereHas('quizAttempts', function ($q) {
                    $q->where('status', 'completed')->where('is_passed', true);
                });
            } elseif ($filter === 'pengetahuan_remedial') {
                $query->whereHas('quizAttempts', function ($q) {
                    $q->where('status', 'completed')->where('is_passed', false);
                });
            }
        }

        $students = $query->latest('id')->paginate(12)->withQueryString();

        // Calculate summary statistics
        $totalSiswa = User::where('role', 'siswa')->count();
        $totalCompletedPengetahuan = QuizAttempt::where('status', 'completed')->count();
        $passedPengetahuan = QuizAttempt::where('status', 'completed')->where('is_passed', true)->count();
        $avgPengetahuan = (float) (QuizAttempt::where('status', 'completed')->avg('score') ?? 0);

        $totalPraktikCompleted = User::where('role', 'siswa')->whereNotNull('skor_praktik')->count();
        $avgPraktik = (float) (User::where('role', 'siswa')->whereNotNull('skor_praktik')->avg('skor_praktik') ?? 0);
        $totalCompletedKeterampilan = ActivityLog::where('action', 'keterampilan_completed')->count();

        return view('admin.progress.index', [
            'students' => $students,
            'stats' => [
                'totalSiswa' => $totalSiswa,
                'totalCompletedPengetahuan' => $totalCompletedPengetahuan,
                'passedPengetahuan' => $passedPengetahuan,
                'avgPengetahuan' => round($avgPengetahuan, 1),
                'totalPraktikCompleted' => $totalPraktikCompleted,
                'avgPraktik' => round($avgPraktik, 1),
                'totalCompletedKeterampilan' => $totalCompletedKeterampilan,
            ],
            'currentSearch' => $request->input('search', ''),
            'currentFilter' => $request->input('filter', ''),
        ]);
    }

    /**
     * Show detailed answers and results for a specific student quiz attempt.
     */
    public function quizDetail(QuizAttempt $attempt): View
    {
        $attempt->load(['user', 'answers.question']);

        return view('admin.progress.quiz_detail', [
            'attempt' => $attempt,
            'user' => $attempt->user,
            'answers' => $attempt->answers,
        ]);
    }

    /**
     * Show detailed flowchart diagrams & evaluation for a completed Quiz Keterampilan log.
     */
    public function keterampilanDetail(ActivityLog $activityLog): View
    {
        abort_if($activityLog->action !== 'keterampilan_completed', 404);

        $activityLog->load('user');
        $props = $activityLog->properties ?? [];

        return view('admin.progress.keterampilan_detail', [
            'log' => $activityLog,
            'user' => $activityLog->user,
            'tasks' => $props['tasks'] ?? [],
            'results' => $props['results'] ?? [],
            'taskScores' => $props['task_scores'] ?? [],
            'skorAkhir' => (int) ($props['skor_akhir'] ?? $props['skor_praktik'] ?? 0),
        ]);
    }

    /**
     * Export comprehensive student progress (Quiz Pengetahuan & Keterampilan) to CSV.
     */
    public function export(): StreamedResponse
    {
        $students = $this->getStudentsForReport();

        $filename = 'laporan_progres_menyeluruh_siswa_'.now()->format('Ymd_His').'.csv';

        return response()->streamDownload(function () use ($students) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM for Microsoft Excel compatibility
            fwrite($handle, "\xEF\xBB\xBF");

            // Header
            fputcsv($handle, [
                'No',
                'NIS',
                'Nama Siswa',
                'Email',
                'Kelas',
                'Sekolah',
                'Percobaan Quiz Pengetahuan',
                'Rata-rata Skor Pengetahuan',
                'Skor Pengetahuan Tertinggi',
                'Skor Pengetahuan Terakhir',
                'Status Quiz Pengetahuan',
                'Percobaan Quiz Keterampilan',
                'Skor Keterampilan Tertinggi',
                'Skor Keterampilan Terakhir',
                'Predikat Quiz Keterampilan',
                'Total Poin',
                'Terakhir Aktivitas',
            ]);

            foreach ($students as $idx => $student) {
                $attempts = $student->quizAttempts;
                $maxScore = $attempts->max('score');
                $avgTeori = $attempts->isNotEmpty() ? round((float) $attempts->avg('score'), 1) : null;
                $latestTeori = $attempts->first();
                $isPassed = $maxScore !== null && $maxScore >= 75;

                $keterampilanLogs = $student->activityLogs;
                $kScores = $keterampilanLogs->map(static function (ActivityLog $log): int {
                    $props = $log->properties ?? [];

                    return (int) ($props['skor_akhir'] ?? $props['skor_praktik'] ?? 0);
                });
                $maxKeterampilan = $kScores->isNotEmpty() ? $kScores->max() : $student->skor_praktik;
                $latestKeterampilan = $student->skor_praktik !== null
                    ? $student->skor_praktik
                    : ($kScores->first() ?? null);

                $lastActivityAt = collect([
                    $latestTeori?->completed_at ?? $latestTeori?->created_at,
                    $keterampilanLogs->first()?->created_at,
                ])->filter()->sortDesc()->first();

                fputcsv($handle, [
                    $idx + 1,
                    $student->display_nis,
                    $student->name,
                    $student->email,
                    $student->display_kelas,
                    $student->school ?: '-',
                    $attempts->count(),
                    $avgTeori !== null ? $avgTeori : '-',
                    $maxScore !== null ? $maxScore : '-',
                    $latestTeori ? $latestTeori->score : '-',
                    $maxScore !== null ? ($isPassed ? 'LULUS' : 'REMEDIAL') : 'BELUM MENGERJAKAN',
                    $keterampilanLogs->count(),
                    $maxKeterampilan !== null ? $maxKeterampilan : '-',
                    $latestKeterampilan !== null ? $latestKeterampilan : '-',
                    $this->keterampilanPredicate($latestKeterampilan),
                    $student->points,
                    $lastActivityAt ? $lastActivityAt->format('d/m/Y H:i') : '-',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    /**
     * Show clean printable comprehensive student evaluation ledger report.
     */
    public function print(): View
    {
        $students = $this->getStudentsForReport();

        return view('admin.progress.print', [
            'students' => $students,
            'generatedAt' => now(),
        ]);
    }

    /**
     * Load all students with their completed knowledge and skill quiz records for reporting.
     *
     * @return EloquentCollection<int, User>
     */
    private function getStudentsForReport(): EloquentCollection
    {
        return User::where('role', 'siswa')
            ->with([
                'quizAttempts' => function ($q) {
                    $q->where('status', 'completed')->orderByDesc('id');
                },
                'activityLogs' => function ($q) {
                    $q->where('action', 'keterampilan_completed')->orderByDesc('id');
                },
            ])
            ->orderBy('name')
            ->get();
    }

    /**
     * Resolve Indonesian predicate label for a practical score.
     */
    private function keterampilanPredicate(?int $score): string
    {
        if ($score === null) {
            return 'Belum Mengerjakan';
        }
        if ($score >= 85) {
            return 'Sangat Terampil';
        }
        if ($score >= 75) {
            return 'Kompeten';
        }

        return 'Perlu Latihan';
    }
}
