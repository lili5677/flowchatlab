<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\KeterampilanTask;
use App\Services\KeterampilanBankService;
use App\Services\KeterampilanGraphBuilder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminQuizKeterampilanController extends Controller
{
    public function __construct(
        protected KeterampilanBankService $bankService,
        protected KeterampilanGraphBuilder $graphBuilder
    ) {}

    /**
     * Display a listing of Quiz Keterampilan tasks.
     */
    public function index(Request $request): View
    {
        $query = KeterampilanTask::query();

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('soal', 'like', "%{$search}%")
                    ->orWhere('kode', 'like', "%{$search}%");
            });
        }

        if ($request->filled('level')) {
            $level = (int) $request->input('level');
            if (in_array($level, [1, 2, 3], true)) {
                $query->where('level', $level);
            }
        }

        $tasks = $query->orderBy('level')->orderBy('kode')->paginate(12)->withQueryString();

        $levelCounts = [
            'all' => KeterampilanTask::count(),
            '1' => KeterampilanTask::where('level', 1)->count(),
            '2' => KeterampilanTask::where('level', 2)->count(),
            '3' => KeterampilanTask::where('level', 3)->count(),
        ];

        return view('admin.quiz_keterampilan.index', [
            'tasks' => $tasks,
            'levelCounts' => $levelCounts,
            'currentSearch' => $request->input('search', ''),
            'currentLevel' => $request->input('level', ''),
        ]);
    }

    /**
     * Show the form for creating a new task.
     */
    public function create(): View
    {
        $defaultGraph = [
            'nodes' => [
                ['id' => 'n1', 'simbol' => 'T', 'teks' => 'Mulai', 'x' => 275, 'y' => 40],
                ['id' => 'n2', 'simbol' => 'IO', 'teks' => 'Masukkan data input', 'x' => 260, 'y' => 150],
                ['id' => 'n3', 'simbol' => 'T', 'teks' => 'Selesai', 'x' => 275, 'y' => 270],
            ],
            'edges' => [
                ['id' => 'e1', 'from' => 'n1', 'fromPort' => 'out', 'to' => 'n2', 'toPort' => 'in'],
                ['id' => 'e2', 'from' => 'n2', 'fromPort' => 'out', 'to' => 'n3', 'toPort' => 'in'],
            ],
        ];

        return view('admin.quiz_keterampilan.create', [
            'levelNames' => [1 => 'Mudah', 2 => 'Sedang', 3 => 'Sulit'],
            'defaultGraph' => $defaultGraph,
        ]);
    }

    /**
     * Store a newly created task in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateRequest($request);

        $resolved = $this->resolveLangkahAndGraph($request, $validated);
        if (isset($resolved['error'])) {
            return back()->withInput()->withErrors(['graph_json' => $resolved['error']]);
        }

        $levelMap = [1 => 'Mudah', 2 => 'Sedang', 3 => 'Sulit'];

        $task = KeterampilanTask::create([
            'kode' => trim($validated['kode']),
            'level' => $validated['level'],
            'nama_level' => $levelMap[$validated['level']] ?? 'Mudah',
            'judul' => trim($validated['judul']),
            'soal' => trim($validated['soal']),
            'langkah' => $resolved['langkah'],
            'graph_kunci' => $resolved['graph_kunci'],
            'feedback_benar' => isset($validated['feedback_benar']) && trim($validated['feedback_benar']) !== '' ? trim($validated['feedback_benar']) : null,
            'feedback_salah' => isset($validated['feedback_salah']) && trim($validated['feedback_salah']) !== '' ? trim($validated['feedback_salah']) : null,
        ]);

        $this->bankService->clearCache();

        if (Auth::check()) {
            ActivityLog::record(
                'admin_keterampilan_created',
                'Admin '.Auth::user()->name." menambahkan tugas Quiz Keterampilan [{$task->kode}] {$task->judul}.",
                Auth::user(),
                ['task_id' => $task->id]
            );
        }

        return redirect()->route('admin.quiz-keterampilan.index')
            ->with('success', "Tugas keterampilan [{$task->kode}] berhasil ditambahkan ke bank soal.");
    }

    /**
     * Display the specified task.
     */
    public function show(KeterampilanTask $quiz_keterampilan): View
    {
        $graphKunci = (! empty($quiz_keterampilan->graph_kunci) && ! empty($quiz_keterampilan->graph_kunci['nodes']))
            ? $quiz_keterampilan->graph_kunci
            : $this->graphBuilder->fromLangkah($quiz_keterampilan->langkah ?? []);

        return view('admin.quiz_keterampilan.show', [
            'task' => $quiz_keterampilan,
            'graphKunci' => $graphKunci,
        ]);
    }

    /**
     * Show the form for editing the specified task.
     */
    public function edit(KeterampilanTask $quiz_keterampilan): View
    {
        $graphKunci = (! empty($quiz_keterampilan->graph_kunci) && ! empty($quiz_keterampilan->graph_kunci['nodes']))
            ? $quiz_keterampilan->graph_kunci
            : $this->graphBuilder->fromLangkah($quiz_keterampilan->langkah ?? []);

        return view('admin.quiz_keterampilan.edit', [
            'task' => $quiz_keterampilan,
            'levelNames' => [1 => 'Mudah', 2 => 'Sedang', 3 => 'Sulit'],
            'graphKunci' => $graphKunci,
        ]);
    }

    /**
     * Update the specified task in storage.
     */
    public function update(Request $request, KeterampilanTask $quiz_keterampilan): RedirectResponse
    {
        $validated = $this->validateRequest($request, $quiz_keterampilan->id);

        $resolved = $this->resolveLangkahAndGraph($request, $validated);
        if (isset($resolved['error'])) {
            return back()->withInput()->withErrors(['graph_json' => $resolved['error']]);
        }

        $levelMap = [1 => 'Mudah', 2 => 'Sedang', 3 => 'Sulit'];

        $quiz_keterampilan->update([
            'kode' => trim($validated['kode']),
            'level' => $validated['level'],
            'nama_level' => $levelMap[$validated['level']] ?? 'Mudah',
            'judul' => trim($validated['judul']),
            'soal' => trim($validated['soal']),
            'langkah' => $resolved['langkah'],
            'graph_kunci' => $resolved['graph_kunci'],
            'feedback_benar' => isset($validated['feedback_benar']) && trim($validated['feedback_benar']) !== '' ? trim($validated['feedback_benar']) : null,
            'feedback_salah' => isset($validated['feedback_salah']) && trim($validated['feedback_salah']) !== '' ? trim($validated['feedback_salah']) : null,
        ]);

        $this->bankService->clearCache();

        if (Auth::check()) {
            ActivityLog::record(
                'admin_keterampilan_updated',
                'Admin '.Auth::user()->name." memperbarui tugas Quiz Keterampilan [{$quiz_keterampilan->kode}] {$quiz_keterampilan->judul}.",
                Auth::user(),
                ['task_id' => $quiz_keterampilan->id]
            );
        }

        return redirect()->route('admin.quiz-keterampilan.index')
            ->with('success', "Tugas keterampilan [{$quiz_keterampilan->kode}] berhasil diperbarui.");
    }

    /**
     * Remove the specified task from storage.
     */
    public function destroy(KeterampilanTask $quiz_keterampilan): RedirectResponse
    {
        $kode = $quiz_keterampilan->kode;
        $quiz_keterampilan->delete();

        $this->bankService->clearCache();

        if (Auth::check()) {
            ActivityLog::record(
                'admin_keterampilan_deleted',
                'Admin '.Auth::user()->name." menghapus tugas Quiz Keterampilan [{$kode}].",
                Auth::user()
            );
        }

        return redirect()->route('admin.quiz-keterampilan.index')
            ->with('success', "Tugas keterampilan [{$kode}] berhasil dihapus dari bank soal.");
    }

    /**
     * Validate store/update request supporting both draw.io graph_json and legacy steps array.
     *
     * @return array<string, mixed>
     */
    protected function validateRequest(Request $request, ?int $ignoreId = null): array
    {
        $uniqueKode = Rule::unique('keterampilan_tasks', 'kode');
        if ($ignoreId !== null) {
            $uniqueKode = $uniqueKode->ignore($ignoreId);
        }

        return $request->validate([
            'kode' => ['required', 'string', 'max:50', $uniqueKode],
            'level' => ['required', 'integer', Rule::in([1, 2, 3])],
            'judul' => ['required', 'string', 'max:255'],
            'soal' => ['required', 'string'],
            'graph_json' => ['required_without:steps', 'nullable', 'string'],
            'steps' => ['required_without:graph_json', 'nullable', 'array', 'min:2'],
            'steps.*.teks' => ['required_with:steps', 'string'],
            'steps.*.simbol' => ['required_with:steps', 'string', Rule::in(['T', 'P', 'IO', 'D'])],
            'feedback_benar' => ['nullable', 'string'],
            'feedback_salah' => ['nullable', 'string'],
        ], [
            'kode.required' => 'Kode tugas wajib diisi (contoh: KS-1-5).',
            'kode.unique' => 'Kode tugas ini sudah digunakan.',
            'level.required' => 'Pilih tingkatan level tugas.',
            'judul.required' => 'Judul tugas wajib diisi.',
            'soal.required' => 'Deskripsi soal / skenario instruksi wajib diisi.',
            'graph_json.required_without' => 'Susun diagram flowchart pada kanvas terlebih dahulu.',
            'steps.required_without' => 'Minimal 2 langkah penyusunan flowchart wajib ditentukan.',
            'steps.min' => 'Minimal 2 langkah penyusunan flowchart wajib ditentukan.',
            'steps.*.teks.required_with' => 'Teks instruksi setiap langkah wajib diisi.',
            'steps.*.simbol.required_with' => 'Pilih simbol flowchart untuk setiap langkah.',
        ]);
    }

    /**
     * Resolve synchronized langkah & graph_kunci from either graph_json or legacy steps.
     *
     * @param  array<string, mixed>  $validated
     * @return array{langkah?: array<int, array<string, mixed>>, graph_kunci?: array<string, mixed>, error?: string}
     */
    protected function resolveLangkahAndGraph(Request $request, array $validated): array
    {
        if ($request->filled('graph_json')) {
            $decoded = json_decode((string) $request->input('graph_json'), true);
            if (! is_array($decoded) || ! isset($decoded['nodes']) || ! is_array($decoded['nodes'])) {
                return ['error' => 'Format data diagram flowchart tidak valid.'];
            }

            $nodes = [];
            $nodeSymbols = [];
            foreach ($decoded['nodes'] as $n) {
                $id = trim((string) ($n['id'] ?? ''));
                $simbol = strtoupper(trim((string) ($n['simbol'] ?? '')));
                $teks = trim((string) ($n['teks'] ?? ''));

                if ($id === '' || ! in_array($simbol, ['T', 'IO', 'P', 'D'], true)) {
                    return ['error' => 'Setiap simbol di kanvas harus memiliki jenis simbol yang valid (T, IO, P, atau D).'];
                }
                if ($teks === '') {
                    return ['error' => 'Semua simbol di kanvas wajib diisi teks langkahnya sebelum disimpan.'];
                }

                $nodeSymbols[$id] = $simbol;
                $nodes[] = [
                    'id' => $id,
                    'simbol' => $simbol,
                    'teks' => $teks,
                    'x' => (int) ($n['x'] ?? 0),
                    'y' => (int) ($n['y'] ?? 0),
                ];
            }

            if (count($nodes) < 2) {
                return ['error' => 'Diagram kunci wajib memiliki minimal 2 simbol flowchart.'];
            }

            $edges = [];
            $decisionPorts = [];
            foreach ($decoded['edges'] ?? [] as $e) {
                $from = trim((string) ($e['from'] ?? ''));
                $to = trim((string) ($e['to'] ?? ''));
                if (! isset($nodeSymbols[$from], $nodeSymbols[$to])) {
                    continue;
                }
                $fromPort = strtolower(trim((string) ($e['fromPort'] ?? 'out')));
                if ($nodeSymbols[$from] === 'D') {
                    if (! in_array($fromPort, ['ya', 'tidak'], true)) {
                        $fromPort = 'ya';
                    }
                    $decisionPorts[$from][$fromPort] = true;
                } else {
                    $fromPort = 'out';
                }

                $edges[] = [
                    'id' => (string) ($e['id'] ?? ''),
                    'from' => $from,
                    'fromPort' => $fromPort,
                    'to' => $to,
                    'toPort' => 'in',
                ];
            }

            if (empty($edges)) {
                return ['error' => 'Hubungkan simbol-simbol pada kanvas dengan panah alur terlebih dahulu.'];
            }

            foreach ($nodeSymbols as $nid => $sym) {
                if ($sym === 'D') {
                    if (empty($decisionPorts[$nid]['ya']) || empty($decisionPorts[$nid]['tidak'])) {
                        return ['error' => 'Setiap simbol Keputusan (◇) wajib memiliki panah keluar pada kedua titik: Ya dan Tidak.'];
                    }
                }
            }

            $graphKunci = ['nodes' => $nodes, 'edges' => $edges];
            $langkah = $this->graphBuilder->toLangkah($graphKunci);

            return [
                'langkah' => $langkah,
                'graph_kunci' => $graphKunci,
            ];
        }

        // Legacy steps payload fallback
        $langkah = [];
        $order = 1;
        foreach ($validated['steps'] ?? [] as $st) {
            $langkah[] = [
                'teks' => trim($st['teks']),
                'simbol' => strtoupper(trim($st['simbol'])),
                'urutan' => $order++,
            ];
        }

        return [
            'langkah' => $langkah,
            'graph_kunci' => $this->graphBuilder->fromLangkah($langkah),
        ];
    }
}
