<?php

namespace App\Services;

use App\Models\KeterampilanTask;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Throwable;

class KeterampilanBankService
{
    protected ?array $cache = null;

    /**
     * Clear loaded cache.
     */
    public function clearCache(): void
    {
        $this->cache = null;
    }

    /**
     * Get the absolute path to the question bank JSON file.
     */
    public function getBankFilePath(): string
    {
        return database_path('data/bank_ks.json');
    }

    /**
     * Load all data from DB or bank_ks.json fallback.
     *
     * @return array<string, mixed>
     */
    public function loadBank(): array
    {
        if ($this->cache !== null) {
            return $this->cache;
        }

        try {
            if (Schema::hasTable('keterampilan_tasks') && KeterampilanTask::count() > 0) {
                $tasks = KeterampilanTask::orderBy('level')->orderBy('kode')->get();
                $levelGroups = [
                    1 => ['level' => 1, 'nama_level' => 'Mudah', 'deskripsi' => 'Algoritma sekuensial sederhana tanpa percabangan', 'tugas' => []],
                    2 => ['level' => 2, 'nama_level' => 'Sedang', 'deskripsi' => 'Algoritma dengan percabangan (decision) sederhana', 'tugas' => []],
                    3 => ['level' => 3, 'nama_level' => 'Sulit', 'deskripsi' => 'Algoritma kompleks dengan percabangan bertingkat atau perulangan', 'tugas' => []],
                ];

                foreach ($tasks as $task) {
                    $lvl = (int) $task->level;
                    if (! isset($levelGroups[$lvl])) {
                        $levelGroups[$lvl] = [
                            'level' => $lvl,
                            'nama_level' => $task->nama_level ?: "Level {$lvl}",
                            'deskripsi' => '',
                            'tugas' => [],
                        ];
                    }
                    $langkah = $task->langkah ?? [];
                    $graphKunci = (! empty($task->graph_kunci) && ! empty($task->graph_kunci['nodes']))
                        ? $task->graph_kunci
                        : app(KeterampilanGraphBuilder::class)->fromLangkah($langkah);

                    $levelGroups[$lvl]['tugas'][] = [
                        'id' => $task->id,
                        'kode' => $task->kode,
                        'judul' => $task->judul,
                        'soal' => $task->soal,
                        'langkah' => $langkah,
                        'graph_kunci' => $graphKunci,
                        'feedback_benar' => $task->feedback_benar,
                        'feedback_salah' => $task->feedback_salah,
                    ];
                }

                $this->cache = ['levels' => array_values($levelGroups)];

                return $this->cache;
            }
        } catch (Throwable $e) {
            // Fallback to json if table query fails
        }

        $filePath = $this->getBankFilePath();

        if (! File::exists($filePath)) {
            throw new RuntimeException("File bank soal keterampilan tidak ditemukan: {$filePath}");
        }

        $json = File::get($filePath);
        $data = json_decode($json, true);

        if (! is_array($data) || ! isset($data['levels'])) {
            throw new RuntimeException('Format bank soal bank_ks.json tidak valid.');
        }

        $builder = app(KeterampilanGraphBuilder::class);
        foreach ($data['levels'] as $lIdx => $lvl) {
            foreach ($lvl['tugas'] ?? [] as $tIdx => $tugas) {
                $data['levels'][$lIdx]['tugas'][$tIdx]['graph_kunci'] = $tugas['graph_kunci']
                    ?? $builder->fromLangkah($tugas['langkah'] ?? []);
            }
        }

        $this->cache = $data;

        return $this->cache;
    }

    /**
     * Get all levels with tasks.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getLevels(): array
    {
        $bank = $this->loadBank();

        return $bank['levels'] ?? [];
    }

    /**
     * Find a task by its unique code (e.g., 'KS-1-1').
     *
     * @return array<string, mixed>|null
     */
    public function findTaskByCode(string $code): ?array
    {
        try {
            if (Schema::hasTable('keterampilan_tasks')) {
                $task = KeterampilanTask::where('kode', $code)->first();
                if ($task) {
                    $langkah = $task->langkah ?? [];
                    $graphKunci = (! empty($task->graph_kunci) && ! empty($task->graph_kunci['nodes']))
                        ? $task->graph_kunci
                        : app(KeterampilanGraphBuilder::class)->fromLangkah($langkah);

                    return [
                        'id' => $task->id,
                        'kode' => $task->kode,
                        'level' => (int) $task->level,
                        'nama_level' => $task->nama_level ?: 'Mudah',
                        'judul' => $task->judul,
                        'soal' => $task->soal,
                        'langkah' => $langkah,
                        'graph_kunci' => $graphKunci,
                        'feedback_benar' => $task->feedback_benar,
                        'feedback_salah' => $task->feedback_salah,
                    ];
                }
            }
        } catch (Throwable $e) {
            // fallback
        }

        $levels = $this->getLevels();

        foreach ($levels as $level) {
            foreach ($level['tugas'] ?? [] as $tugas) {
                if (($tugas['kode'] ?? '') === $code) {
                    $tugas['level'] = $level['level'] ?? 1;
                    $tugas['nama_level'] = $level['nama_level'] ?? 'Mudah';

                    return $tugas;
                }
            }
        }

        return null;
    }

    /**
     * Pick 3 random tasks: 1 from level 1 (Mudah), 1 from level 2 (Sedang), 1 from level 3 (Sulit).
     *
     * @return array<int, array<string, mixed>>
     */
    public function getRandomTasksForQuiz(): array
    {
        $levels = $this->getLevels();
        $selectedTasks = [];

        // Sort levels ascending by level number (1, 2, 3)
        usort($levels, fn ($a, $b) => ($a['level'] ?? 1) <=> ($b['level'] ?? 1));

        foreach ($levels as $lvl) {
            $tugasList = $lvl['tugas'] ?? [];
            if (! empty($tugasList)) {
                $randomIndex = array_rand($tugasList);
                $chosen = $tugasList[$randomIndex];
                $chosen['level'] = $lvl['level'] ?? 1;
                $chosen['nama_level'] = $lvl['nama_level'] ?? 'Mudah';
                $chosen['graph_kunci'] = $chosen['graph_kunci']
                    ?? app(KeterampilanGraphBuilder::class)->fromLangkah($chosen['langkah'] ?? []);
                $selectedTasks[] = $chosen;
            }
        }

        return $selectedTasks;
    }
}
