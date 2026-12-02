<?php

namespace App\Services;

use App\Models\KeterampilanTask;

class KeterampilanGraphBuilder
{
    /**
     * Build a visual directed graph ({nodes, edges}) from a flat steps list.
     *
     * @param  array<int, array<string, mixed>>  $langkah
     * @return array{nodes: array<int, array<string, mixed>>, edges: array<int, array<string, mixed>>}
     */
    public function fromLangkah(array $langkah, ?string $polaAlur = null): array
    {
        $nodes = [];
        $edges = [];

        $hasDecision = false;
        $hasYaPrefix = false;
        $hasTidakPrefix = false;

        foreach ($langkah as $step) {
            if (strtoupper((string) ($step['simbol'] ?? '')) === 'D') {
                $hasDecision = true;
            }
            $lowTeks = strtolower(trim((string) ($step['teks'] ?? '')));
            $jalur = strtolower(trim((string) ($step['jalur'] ?? '')));
            if ($jalur === 'ya' || str_starts_with($lowTeks, 'ya:') || str_starts_with($lowTeks, 'ya :')) {
                $hasYaPrefix = true;
            }
            if ($jalur === 'tidak' || str_starts_with($lowTeks, 'tidak:') || str_starts_with($lowTeks, 'tidak :')) {
                $hasTidakPrefix = true;
            }
        }

        if ($polaAlur === null) {
            if (! $hasDecision && ! $hasYaPrefix && ! $hasTidakPrefix) {
                $polaAlur = KeterampilanTask::POLA_SEKUENSIAL;
            } elseif ($hasDecision && (! $hasTidakPrefix || ($hasYaPrefix && ! $hasTidakPrefix))) {
                $polaAlur = KeterampilanTask::POLA_PERULANGAN;
            } else {
                $polaAlur = KeterampilanTask::POLA_PERCABANGAN;
            }
        }

        $utamaSteps = [];
        $yaSteps = [];
        $tidakSteps = [];
        $akhirSteps = [];

        $seenDecision = false;
        $seenBranch = false;
        $totalSteps = count($langkah);

        foreach ($langkah as $idx => $step) {
            $jalur = strtolower(trim((string) ($step['jalur'] ?? '')));
            $rawTeks = (string) ($step['teks'] ?? '');
            $lowTeks = strtolower(trim($rawTeks));
            $simbol = strtoupper(trim((string) ($step['simbol'] ?? 'P')));

            if (! in_array($jalur, ['utama', 'ya', 'tidak', 'akhir'], true)) {
                if (str_starts_with($lowTeks, 'ya:') || str_starts_with($lowTeks, 'ya :')) {
                    $jalur = 'ya';
                } elseif (str_starts_with($lowTeks, 'tidak:') || str_starts_with($lowTeks, 'tidak :')) {
                    $jalur = 'tidak';
                } elseif ($polaAlur === KeterampilanTask::POLA_PERULANGAN && $seenDecision) {
                    $isFinalTerminator = ($idx === $totalSteps - 1) && $simbol === 'T';
                    $jalur = $isFinalTerminator ? 'akhir' : 'ya';
                } elseif ($seenDecision && $seenBranch) {
                    $jalur = 'akhir';
                } else {
                    $jalur = 'utama';
                }
            }

            if ($simbol === 'D') {
                $seenDecision = true;
            }
            if (in_array($jalur, ['ya', 'tidak'], true)) {
                $seenBranch = true;
            }

            $cleanTeks = trim((string) preg_replace('/^(ya|tidak)\s*:\s*/i', '', $rawTeks));
            $entry = [
                'teks' => $cleanTeks,
                'simbol' => $simbol,
            ];

            match ($jalur) {
                'ya' => $yaSteps[] = $entry,
                'tidak' => $tidakSteps[] = $entry,
                'akhir' => $akhirSteps[] = $entry,
                default => $utamaSteps[] = $entry,
            };
        }

        $nodeSeq = 1;
        $centerX = 320;
        $leftX = 120;
        $rightX = 520;
        $y = 40;
        $vGap = 115;

        $addNode = function (string $simbol, string $teks, int $x, int $posY) use (&$nodes, &$nodeSeq): string {
            $id = 'n'.$nodeSeq++;
            $nodes[] = [
                'id' => $id,
                'simbol' => $simbol,
                'teks' => $teks,
                'x' => $x,
                'y' => $posY,
            ];

            return $id;
        };

        // 1. Utama nodes
        $utamaIds = [];
        foreach ($utamaSteps as $st) {
            $utamaIds[] = $addNode($st['simbol'], $st['teks'], $centerX, $y);
            $y += ($st['simbol'] === 'D') ? 140 : $vGap;
        }

        for ($i = 0; $i < count($utamaIds) - 1; $i++) {
            $edges[] = [
                'from' => $utamaIds[$i],
                'fromPort' => 'out',
                'to' => $utamaIds[$i + 1],
                'toPort' => 'in',
            ];
        }

        if ($polaAlur === KeterampilanTask::POLA_SEKUENSIAL && empty($yaSteps) && empty($tidakSteps)) {
            return ['nodes' => $nodes, 'edges' => $edges];
        }

        $decisionId = ! empty($utamaIds) ? $utamaIds[count($utamaIds) - 1] : null;
        $branchStartY = $y + 15;

        // 2. Ya branch (left)
        $yaIds = [];
        $yaY = $branchStartY;
        foreach ($yaSteps as $st) {
            $yaIds[] = $addNode($st['simbol'], $st['teks'], $leftX, $yaY);
            $yaY += $vGap;
        }

        if ($decisionId !== null && ! empty($yaIds)) {
            $edges[] = [
                'from' => $decisionId,
                'fromPort' => 'ya',
                'to' => $yaIds[0],
                'toPort' => 'in',
            ];
            for ($i = 0; $i < count($yaIds) - 1; $i++) {
                $edges[] = [
                    'from' => $yaIds[$i],
                    'fromPort' => 'out',
                    'to' => $yaIds[$i + 1],
                    'toPort' => 'in',
                ];
            }
        }

        // 3. Tidak branch (right)
        $tidakIds = [];
        $tidakY = $branchStartY;
        foreach ($tidakSteps as $st) {
            $tidakIds[] = $addNode($st['simbol'], $st['teks'], $rightX, $tidakY);
            $tidakY += $vGap;
        }

        if ($decisionId !== null && ! empty($tidakIds)) {
            $edges[] = [
                'from' => $decisionId,
                'fromPort' => 'tidak',
                'to' => $tidakIds[0],
                'toPort' => 'in',
            ];
            for ($i = 0; $i < count($tidakIds) - 1; $i++) {
                $edges[] = [
                    'from' => $tidakIds[$i],
                    'fromPort' => 'out',
                    'to' => $tidakIds[$i + 1],
                    'toPort' => 'in',
                ];
            }
        }

        // 4. Loop-back arrow for perulangan
        if ($polaAlur === KeterampilanTask::POLA_PERULANGAN && $decisionId !== null && ! empty($yaIds)) {
            $edges[] = [
                'from' => $yaIds[count($yaIds) - 1],
                'fromPort' => 'out',
                'to' => $decisionId,
                'toPort' => 'in',
            ];
        }

        // 5. Akhir nodes below branches
        $akhirY = max($yaY, $tidakY, $branchStartY + 30) + 20;
        $akhirIds = [];
        foreach ($akhirSteps as $st) {
            $akhirIds[] = $addNode($st['simbol'], $st['teks'], $centerX, $akhirY);
            $akhirY += $vGap;
        }

        if (! empty($akhirIds)) {
            $firstAkhirId = $akhirIds[0];

            if ($polaAlur !== KeterampilanTask::POLA_PERULANGAN && ! empty($yaIds)) {
                $edges[] = [
                    'from' => $yaIds[count($yaIds) - 1],
                    'fromPort' => 'out',
                    'to' => $firstAkhirId,
                    'toPort' => 'in',
                ];
            } elseif ($polaAlur !== KeterampilanTask::POLA_PERULANGAN && $decisionId !== null && empty($yaIds)) {
                $edges[] = [
                    'from' => $decisionId,
                    'fromPort' => 'ya',
                    'to' => $firstAkhirId,
                    'toPort' => 'in',
                ];
            }

            if (! empty($tidakIds)) {
                $edges[] = [
                    'from' => $tidakIds[count($tidakIds) - 1],
                    'fromPort' => 'out',
                    'to' => $firstAkhirId,
                    'toPort' => 'in',
                ];
            } elseif ($decisionId !== null) {
                $edges[] = [
                    'from' => $decisionId,
                    'fromPort' => 'tidak',
                    'to' => $firstAkhirId,
                    'toPort' => 'in',
                ];
            }

            for ($i = 0; $i < count($akhirIds) - 1; $i++) {
                $edges[] = [
                    'from' => $akhirIds[$i],
                    'fromPort' => 'out',
                    'to' => $akhirIds[$i + 1],
                    'toPort' => 'in',
                ];
            }
        }

        return [
            'nodes' => $nodes,
            'edges' => $edges,
        ];
    }

    /**
     * Derive a flat ordered langkah list from a graph payload so step pools,
     * admin card summaries, and legacy views remain synchronized.
     *
     * @param  array{nodes?: array<int, array<string, mixed>>, edges?: array<int, array<string, mixed>>}  $graph
     * @return array<int, array<string, mixed>>
     */
    public function toLangkah(array $graph): array
    {
        $nodes = $graph['nodes'] ?? [];
        $edges = $graph['edges'] ?? [];

        $nodeMap = [];
        $inDegree = [];
        $outEdges = [];

        foreach ($nodes as $n) {
            $id = (string) ($n['id'] ?? '');
            if ($id === '') {
                continue;
            }
            $nodeMap[$id] = [
                'id' => $id,
                'simbol' => strtoupper(trim((string) ($n['simbol'] ?? 'P'))),
                'teks' => trim((string) ($n['teks'] ?? '')),
                'y' => (float) ($n['y'] ?? 0),
                'x' => (float) ($n['x'] ?? 0),
            ];
            $inDegree[$id] = 0;
            $outEdges[$id] = [];
        }

        foreach ($edges as $e) {
            $from = (string) ($e['from'] ?? '');
            $to = (string) ($e['to'] ?? '');
            $fromPort = strtolower(trim((string) ($e['fromPort'] ?? 'out')));
            if (isset($nodeMap[$from], $nodeMap[$to])) {
                $inDegree[$to] = ($inDegree[$to] ?? 0) + 1;
                $outEdges[$from][] = ['to' => $to, 'fromPort' => $fromPort];
            }
        }

        $roots = array_keys(array_filter($inDegree, fn ($deg) => $deg === 0));
        if (empty($roots) && ! empty($nodeMap)) {
            $sortedIds = array_keys($nodeMap);
            usort($sortedIds, fn ($a, $b) => $nodeMap[$a]['y'] <=> $nodeMap[$b]['y']);
            $roots = [$sortedIds[0]];
        }

        $visited = [];
        $queue = [];
        foreach ($roots as $r) {
            $queue[] = ['id' => $r, 'jalur' => 'utama'];
            $visited[$r] = true;
        }

        $langkah = [];
        $order = 1;

        while (! empty($queue)) {
            $curr = array_shift($queue);
            $cid = $curr['id'];
            $cJalur = $curr['jalur'];
            $node = $nodeMap[$cid];

            $langkah[] = [
                'teks' => $node['teks'],
                'simbol' => $node['simbol'],
                'urutan' => $order++,
                'jalur' => $cJalur,
            ];

            foreach ($outEdges[$cid] ?? [] as $edge) {
                $nextId = $edge['to'];
                if (isset($visited[$nextId])) {
                    continue;
                }
                $visited[$nextId] = true;

                $nextJalur = $cJalur;
                if ($node['simbol'] === 'D') {
                    if ($edge['fromPort'] === 'ya') {
                        $nextJalur = 'ya';
                    } elseif ($edge['fromPort'] === 'tidak') {
                        $nextJalur = 'tidak';
                    }
                } elseif (in_array($cJalur, ['ya', 'tidak'], true) && ($inDegree[$nextId] ?? 0) > 1) {
                    $nextJalur = 'akhir';
                }

                $queue[] = ['id' => $nextId, 'jalur' => $nextJalur];
            }
        }

        foreach ($nodeMap as $nid => $node) {
            if (! isset($visited[$nid])) {
                $langkah[] = [
                    'teks' => $node['teks'],
                    'simbol' => $node['simbol'],
                    'urutan' => $order++,
                    'jalur' => 'utama',
                ];
            }
        }

        return $langkah;
    }
}
