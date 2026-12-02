<?php

namespace App\Services;

class KeterampilanChecker
{
    /**
     * Map of symbol abbreviations to their full Indonesian display names.
     */
    public const SIMBOL_NAMES = [
        'T' => 'Terminator',
        'P' => 'Proses',
        'IO' => 'Input/Output',
        'D' => 'Keputusan',
    ];

    /**
     * Check student's directed graph diagram against key graph structure (ignoring x,y screen coordinates).
     *
     * @param  array{nodes?: array<int, array<string, mixed>>, edges?: array<int, array<string, mixed>>}  $kunciGraph
     * @param  array{nodes?: array<int, array<string, mixed>>, edges?: array<int, array<string, mixed>>}  $siswaGraph
     * @return array<string, mixed>
     */
    public function checkGraph(
        array $kunciGraph,
        array $siswaGraph,
        ?string $feedbackBenar = null,
        ?string $feedbackSalah = null
    ): array {
        $kunciNodes = $kunciGraph['nodes'] ?? [];
        $kunciEdges = $kunciGraph['edges'] ?? [];
        $siswaNodes = $siswaGraph['nodes'] ?? [];
        $siswaEdges = $siswaGraph['edges'] ?? [];

        $n = count($kunciNodes);
        $pesanKoreksi = [];

        // Index key nodes and build normalized text lookup
        $kunciNodeMap = [];
        $kunciInDegree = [];
        foreach ($kunciNodes as $kn) {
            $kid = (string) ($kn['id'] ?? '');
            if ($kid === '') {
                continue;
            }
            $kunciNodeMap[$kid] = [
                'id' => $kid,
                'simbol' => strtoupper(trim((string) ($kn['simbol'] ?? 'P'))),
                'teks' => (string) ($kn['teks'] ?? ''),
                'norm' => $this->normalizeText($this->stripBranchPrefix((string) ($kn['teks'] ?? ''))),
            ];
            $kunciInDegree[$kid] = 0;
        }

        // Build key outgoing edges map and in-degree
        $expectedOut = [];
        foreach ($kunciNodeMap as $kid => $_) {
            $expectedOut[$kid] = [];
        }
        foreach ($kunciEdges as $ke) {
            $from = (string) ($ke['from'] ?? '');
            $to = (string) ($ke['to'] ?? '');
            if (! isset($kunciNodeMap[$from], $kunciNodeMap[$to])) {
                continue;
            }
            $kunciInDegree[$to] = ($kunciInDegree[$to] ?? 0) + 1;
            $port = $this->normalizePortForSymbol($kunciNodeMap[$from]['simbol'], (string) ($ke['fromPort'] ?? 'out'));
            $expectedOut[$from][] = [
                'port' => $port,
                'target' => $to,
            ];
        }

        // Match student nodes to key nodes (1-to-1 greedy, preferring symbol match when text matches)
        $siswaNodeMap = [];
        $studentToKey = [];
        $keyToStudent = [];
        $usedKeyIds = [];
        $unlabelledNodes = 0;

        foreach ($siswaNodes as $sn) {
            $sid = (string) ($sn['id'] ?? '');
            if ($sid === '') {
                continue;
            }
            $rawTeks = trim((string) ($sn['teks'] ?? ''));
            $cleanTeks = html_entity_decode(html_entity_decode($rawTeks, ENT_QUOTES | ENT_HTML5, 'UTF-8'), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $norm = $this->normalizeText($this->stripBranchPrefix($cleanTeks));
            $simbol = strtoupper(trim((string) ($sn['simbol'] ?? '')));

            $siswaNodeMap[$sid] = [
                'id' => $sid,
                'simbol' => $simbol,
                'teks' => $cleanTeks,
                'norm' => $norm,
                'x' => array_key_exists('x', $sn) && $sn['x'] !== null ? (int) round((float) $sn['x']) : null,
                'y' => array_key_exists('y', $sn) && $sn['y'] !== null ? (int) round((float) $sn['y']) : null,
            ];

            if ($norm === '') {
                $unlabelledNodes++;

                continue;
            }

            $matchedKeyId = $this->findMatchingKeyNodeId($norm, $simbol, $kunciNodeMap, $usedKeyIds);
            if ($matchedKeyId !== null) {
                $usedKeyIds[$matchedKeyId] = true;
                $studentToKey[$sid] = $matchedKeyId;
                $keyToStudent[$matchedKeyId] = $sid;
            }
        }

        $matchedCount = count($keyToStudent);
        $extraNodes = max(0, count($siswaNodeMap) - $matchedCount);
        $isLengkap = ($matchedCount === $n && $extraNodes === 0);

        if ($matchedCount < $n) {
            $missingLabels = [];
            foreach ($kunciNodeMap as $kid => $kNode) {
                if (! isset($keyToStudent[$kid])) {
                    $missingLabels[] = '“'.$kNode['teks'].'”';
                }
            }
            $sisa = $n - $matchedCount;
            $missingList = ! empty($missingLabels) ? ': '.implode(', ', $missingLabels) : '';
            $pesanKoreksi[] = "Masih ada {$sisa} langkah yang belum dipasang ke kanvas{$missingList}.";
        }
        if ($unlabelledNodes > 0) {
            $pesanKoreksi[] = "Masih ada {$unlabelledNodes} simbol di kanvas yang belum diberi teks langkah.";
        }
        if ($extraNodes > $unlabelledNodes) {
            $pesanKoreksi[] = 'Terdapat simbol tambahan di kanvas yang tidak sesuai dengan langkah soal.';
        }

        // Build student outgoing edges map
        $studentOut = [];
        foreach ($siswaNodeMap as $sid => $_) {
            $studentOut[$sid] = [];
        }
        $normalizedSiswaEdges = [];
        foreach ($siswaEdges as $eIdx => $se) {
            $from = (string) ($se['from'] ?? '');
            $to = (string) ($se['to'] ?? '');
            if (! isset($siswaNodeMap[$from], $siswaNodeMap[$to])) {
                continue;
            }
            $port = $this->normalizePortForSymbol($siswaNodeMap[$from]['simbol'], (string) ($se['fromPort'] ?? 'out'));
            $edgeKey = (string) ($se['id'] ?? "{$from}:{$port}->{$to}#{$eIdx}");
            $studentOut[$from][] = [
                'id' => $edgeKey,
                'port' => $port,
                'to' => $to,
            ];
            $normalizedSiswaEdges[] = [
                'id' => $edgeKey,
                'from' => $from,
                'fromPort' => $port,
                'to' => $to,
            ];
        }

        // Reachability BFS from student's matched start node(s)
        $rootKeyIds = array_keys(array_filter($kunciInDegree, fn ($deg) => $deg === 0));
        if (empty($rootKeyIds) && ! empty($kunciNodeMap)) {
            $firstKey = array_key_first($kunciNodeMap);
            if ($firstKey !== null) {
                $rootKeyIds = [$firstKey];
            }
        }

        $reachable = [];
        $queue = [];
        foreach ($rootKeyIds as $rk) {
            if (isset($keyToStudent[$rk])) {
                $sRoot = $keyToStudent[$rk];
                if (! isset($reachable[$sRoot])) {
                    $reachable[$sRoot] = true;
                    $queue[] = $sRoot;
                }
            }
        }

        while (! empty($queue)) {
            $curr = array_shift($queue);
            foreach ($studentOut[$curr] ?? [] as $edge) {
                $next = $edge['to'];
                if (! isset($reachable[$next])) {
                    $reachable[$next] = true;
                    $queue[] = $next;
                }
            }
        }

        // Evaluate every student node & edge
        $simbolBenar = 0;
        $koneksiBenar = 0;
        $extraBadEdges = 0;
        $nodeEvaluations = [];
        $edgeEvaluations = [];
        $evaluasiLangkah = [];

        foreach ($siswaNodeMap as $sid => $sNode) {
            $kid = $studentToKey[$sid] ?? null;
            $kNode = $kid !== null ? $kunciNodeMap[$kid] : null;
            $displayTeks = $kNode ? $kNode['teks'] : ($sNode['teks'] ?: '(Simbol Tanpa Label)');

            $namaSimbolSiswa = self::SIMBOL_NAMES[$sNode['simbol']] ?? ($sNode['simbol'] !== '' ? $sNode['simbol'] : 'Belum dipilih');
            $namaSimbolKunci = $kNode ? (self::SIMBOL_NAMES[$kNode['simbol']] ?? $kNode['simbol']) : null;

            $isSimbolOk = ($kNode !== null && $sNode['simbol'] === $kNode['simbol']);
            if ($isSimbolOk) {
                $simbolBenar++;
            } elseif ($kNode !== null && $namaSimbolKunci !== null) {
                if ($sNode['simbol'] === '') {
                    $pesanKoreksi[] = "Langkah “{$displayTeks}” belum memiliki bentuk simbol; seharusnya memakai simbol {$namaSimbolKunci}.";
                } else {
                    $pesanKoreksi[] = "Simbol pada “{$displayTeks}” salah ({$namaSimbolSiswa}), seharusnya memakai simbol {$namaSimbolKunci}.";
                }
            } elseif ($sNode['simbol'] === '') {
                $pesanKoreksi[] = "“{$displayTeks}”: pilih bentuk simbolnya.";
            } else {
                $pesanKoreksi[] = "“{$displayTeks}”: simbol tidak diperlukan pada soal ini.";
            }

            $isReachable = isset($reachable[$sid]);
            $isKoneksiOk = false;

            $expectedDescParts = [];
            if ($kid !== null) {
                foreach ($expectedOut[$kid] ?? [] as $expEdge) {
                    $targetKeyTeks = $kunciNodeMap[$expEdge['target']]['teks'] ?? $expEdge['target'];
                    if ($expEdge['port'] === 'ya') {
                        $expectedDescParts[] = "cabang Ya → “{$targetKeyTeks}”";
                    } elseif ($expEdge['port'] === 'tidak') {
                        $expectedDescParts[] = "cabang Tidak → “{$targetKeyTeks}”";
                    } else {
                        $expectedDescParts[] = "mengarah ke “{$targetKeyTeks}”";
                    }
                }
            }

            $actualDescParts = [];
            foreach ($studentOut[$sid] ?? [] as $actEdgePreview) {
                $targetSiswaTeks = $siswaNodeMap[$actEdgePreview['to']]['teks'] ?: '(Simbol Tanpa Label)';
                if ($actEdgePreview['port'] === 'ya') {
                    $actualDescParts[] = "cabang Ya → “{$targetSiswaTeks}”";
                } elseif ($actEdgePreview['port'] === 'tidak') {
                    $actualDescParts[] = "cabang Tidak → “{$targetSiswaTeks}”";
                } else {
                    $actualDescParts[] = "ke “{$targetSiswaTeks}”";
                }
            }

            if ($kid !== null && $kNode !== null) {
                $expSignatures = array_map(
                    fn ($e) => $e['port'].'=>'.$e['target'],
                    $expectedOut[$kid] ?? []
                );
                sort($expSignatures);

                $actSignatures = [];
                $allActMatched = true;

                foreach ($studentOut[$sid] ?? [] as $actEdge) {
                    $targetKey = $studentToKey[$actEdge['to']] ?? null;
                    $sig = $targetKey !== null ? ($actEdge['port'].'=>'.$targetKey) : ('unmatched=>'.$actEdge['to']);
                    $actSignatures[] = $sig;

                    $isEdgeValid = $targetKey !== null && in_array($sig, $expSignatures, true) && $isReachable;
                    if (! $isEdgeValid) {
                        $allActMatched = false;
                        $extraBadEdges++;
                    }
                    $edgeEvaluations[$actEdge['id']] = [
                        'id' => $actEdge['id'],
                        'from' => $sid,
                        'fromPort' => $actEdge['port'],
                        'to' => $actEdge['to'],
                        'is_benar' => $isEdgeValid,
                    ];
                }

                sort($actSignatures);
                $isKoneksiOk = $isReachable && $allActMatched && ($expSignatures === $actSignatures);

                if ($isKoneksiOk) {
                    $koneksiBenar++;
                } else {
                    if (! $isReachable) {
                        if (! empty($expectedDescParts)) {
                            $pesanKoreksi[] = "Langkah “{$displayTeks}” belum terhubung dalam alur dari Mulai; sambungkan ke alur dan pastikan panahnya ".implode(' serta ', $expectedDescParts).'.';
                        } else {
                            $pesanKoreksi[] = "Langkah “{$displayTeks}” belum menerima panah sambungan dari alur sebelumnya.";
                        }
                    } elseif ($sNode['simbol'] === 'D' || $kNode['simbol'] === 'D') {
                        $saatIni = ! empty($actualDescParts) ? ' (saat ini: '.implode(', ', $actualDescParts).')' : ' (cabang belum terhubung lengkap)';
                        $seharusnya = ! empty($expectedDescParts) ? implode(' dan ', $expectedDescParts) : 'langkah berikutnya';
                        $pesanKoreksi[] = "Arah cabang pada “{$displayTeks}” keliru{$saatIni}; seharusnya {$seharusnya}.";
                    } elseif (empty($expectedDescParts)) {
                        $pesanKoreksi[] = "Langkah “{$displayTeks}” merupakan akhir alur sehingga seharusnya tidak memiliki panah keluar.";
                    } elseif (empty($actualDescParts)) {
                        $pesanKoreksi[] = "Langkah “{$displayTeks}” belum memiliki panah keluar; seharusnya ".implode(', ', $expectedDescParts).'.';
                    } else {
                        $pesanKoreksi[] = "Arah panah dari “{$displayTeks}” keliru (saat ini ".implode(', ', $actualDescParts).'), seharusnya '.implode(', ', $expectedDescParts).'.';
                    }
                }
            } else {
                foreach ($studentOut[$sid] ?? [] as $actEdge) {
                    $extraBadEdges++;
                    $edgeEvaluations[$actEdge['id']] = [
                        'id' => $actEdge['id'],
                        'from' => $sid,
                        'fromPort' => $actEdge['port'],
                        'to' => $actEdge['to'],
                        'is_benar' => false,
                    ];
                }
            }

            $isSalah = ! $isSimbolOk || ! $isKoneksiOk;

            $catatanLines = [];
            if ($sNode['norm'] === '') {
                $catatanLines[] = 'Belum diberi teks langkah';
            } elseif ($kid === null) {
                $catatanLines[] = 'Simbol tambahan tidak sesuai soal';
            } else {
                if (! $isSimbolOk) {
                    $catatanLines[] = $namaSimbolKunci !== null
                        ? "Simbol salah, pakai {$namaSimbolKunci}"
                        : 'Simbol tidak tepat';
                }
                if (! $isKoneksiOk) {
                    if (! $isReachable) {
                        $catatanLines[] = 'Belum terhubung dari Mulai';
                    } elseif ($sNode['simbol'] === 'D' || $kNode['simbol'] === 'D') {
                        $catatanLines[] = 'Cabang Ya / Tidak keliru';
                    } elseif (empty($expectedDescParts)) {
                        $catatanLines[] = 'Akhir alur (tanpa panah keluar)';
                    } else {
                        $catatanLines[] = 'Arah panah keluar keliru';
                    }
                }
            }
            $catatan = $isSalah ? implode("\n", $catatanLines) : null;

            $nodeEvaluations[$sid] = [
                'node_id' => $sid,
                'teks' => $displayTeks,
                'simbol_siswa' => $sNode['simbol'],
                'simbol_kunci' => $kNode['simbol'] ?? null,
                'is_simbol_benar' => $isSimbolOk,
                'is_koneksi_benar' => $isKoneksiOk,
                'is_urutan_benar' => $isKoneksiOk,
                'is_salah' => $isSalah,
                'catatan' => $catatan,
            ];

            $evaluasiLangkah[] = [
                'node_id' => $sid,
                'teks' => $displayTeks,
                'simbol_siswa' => $sNode['simbol'],
                'simbol_kunci' => $kNode['simbol'] ?? null,
                'nama_simbol_kunci' => $kNode ? (self::SIMBOL_NAMES[$kNode['simbol']] ?? $kNode['simbol']) : null,
                'is_simbol_benar' => $isSimbolOk,
                'is_urutan_benar' => $isKoneksiOk,
                'is_salah' => $isSalah,
                'catatan' => $catatan,
            ];
        }

        // Score calculation: 50% symbols + 50% graph connections
        $rasioSimbol = $n > 0 ? ($simbolBenar / $n) : 0;
        $rasioKoneksi = $n > 0 ? ($koneksiBenar / $n) : 0;
        $extraPenalty = $extraNodes > 0 ? min(15, $extraNodes * 5) : 0;
        $skor = max(0, (int) round((50 * $rasioSimbol) + (50 * $rasioKoneksi)) - $extraPenalty);

        $urutanBenar = ($koneksiBenar === $n && $extraNodes === 0 && $extraBadEdges === 0);
        $isSemuaBenar = ($isLengkap && $simbolBenar === $n && $urutanBenar);
        $isCustomFeedback = false;
        $feedbackKustom = null;

        if ($isSemuaBenar) {
            if ($feedbackBenar !== null && trim($feedbackBenar) !== '') {
                $pesanKoreksi = [trim($feedbackBenar)];
                $feedbackKustom = trim($feedbackBenar);
                $isCustomFeedback = true;
            } else {
                $pesanKoreksi = ['Semua simbol dan alur panah flowchart sudah tepat!'];
            }
        } elseif ($feedbackSalah !== null && trim($feedbackSalah) !== '') {
            $feedbackKustom = trim($feedbackSalah);
            $isCustomFeedback = true;
        }

        // Build solution summary rows for Pembahasan Tugas
        $solusiAlur = [];
        foreach ($kunciNodeMap as $kid => $kNode) {
            $edgesOut = [];
            foreach ($expectedOut[$kid] ?? [] as $expEdge) {
                $edgesOut[] = [
                    'port' => $expEdge['port'],
                    'target_teks' => $kunciNodeMap[$expEdge['target']]['teks'] ?? '',
                ];
            }
            $solusiAlur[] = [
                'simbol' => $kNode['simbol'],
                'nama_simbol' => self::SIMBOL_NAMES[$kNode['simbol']] ?? $kNode['simbol'],
                'teks' => $kNode['teks'],
                'edges' => $edgesOut,
            ];
        }

        return [
            'mode' => 'graph',
            'skor' => $skor,
            'simbol_benar' => $simbolBenar,
            'urutan_benar' => $urutanBenar,
            'koneksi_benar' => $koneksiBenar,
            'langkah_terpasang' => count($siswaNodeMap),
            'total_langkah' => $n,
            'is_lengkap' => $isLengkap,
            'is_semua_benar' => $isSemuaBenar,
            'is_custom_feedback' => $isCustomFeedback,
            'feedback_kustom' => $feedbackKustom,
            'pesan' => array_values(array_unique($pesanKoreksi)),
            'solusi_alur' => $solusiAlur,
            'evaluasi_langkah' => $evaluasiLangkah,
            'node_evaluations' => $nodeEvaluations,
            'edge_evaluations' => $edgeEvaluations,
            'siswa_graph' => [
                'nodes' => array_values($siswaNodeMap),
                'edges' => $normalizedSiswaEdges,
            ],
        ];
    }

    /**
     * Legacy check for flat list student answers (kept for backward compatibility).
     *
     * @param  array<int, array<string, mixed>>  $kunciLangkah  Array of key steps: [{teks, simbol, urutan}, ...]
     * @param  array<int, array<string, mixed>>  $jawabanSiswa  Array of submitted steps: [{teks, simbol}, ...]
     * @return array<string, mixed>
     */
    public function check(
        array $kunciLangkah,
        array $jawabanSiswa,
        ?string $feedbackBenar = null,
        ?string $feedbackSalah = null
    ): array {
        $n = count($kunciLangkah);
        $langkahTerpasang = count($jawabanSiswa);
        $pesanKoreksi = [];

        $kunciMap = [];
        $expectedUrutans = [];
        foreach ($kunciLangkah as $item) {
            $norm = $this->normalizeText($item['teks'] ?? '');
            $kunciMap[$norm] = $item;
            $expectedUrutans[] = (int) ($item['urutan'] ?? 999);
        }
        sort($expectedUrutans);

        $isLengkap = ($langkahTerpasang === $n);
        if ($langkahTerpasang < $n) {
            $sisa = $n - $langkahTerpasang;
            $pesanKoreksi[] = "Masih ada {$sisa} langkah yang belum dipasang.";
        }

        $simbolBenar = 0;
        $evaluasiLangkah = [];
        $urutanNumbers = [];

        foreach ($jawabanSiswa as $idx => $step) {
            $teks = $step['teks'] ?? '';
            $cleanTeks = html_entity_decode(html_entity_decode($teks, ENT_QUOTES | ENT_HTML5, 'UTF-8'), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $norm = $this->normalizeText($cleanTeks);
            $simbolSiswa = ! empty($step['simbol']) ? strtoupper(trim($step['simbol'])) : null;

            $kunci = $kunciMap[$norm] ?? null;

            if ($kunci === null) {
                foreach ($kunciMap as $kNorm => $kItem) {
                    if ($this->normalizeText($kNorm) === $norm) {
                        $kunci = $kItem;
                        break;
                    }
                }
            }

            if ($kunci === null) {
                $strippedNorm = preg_replace('/[^a-z0-9]/', '', $norm);
                foreach ($kunciMap as $kNorm => $kItem) {
                    if (preg_replace('/[^a-z0-9]/', '', $kNorm) === $strippedNorm) {
                        $kunci = $kItem;
                        break;
                    }
                }
            }

            $simbolKunci = $kunci['simbol'] ?? null;
            $urutanKunci = (int) ($kunci['urutan'] ?? 999);
            $urutanNumbers[] = $urutanKunci;

            $namaSimbolKunci = self::SIMBOL_NAMES[$simbolKunci] ?? $simbolKunci;
            $isSimbolTepat = false;

            if ($simbolSiswa === null || $simbolSiswa === '') {
                $pesanKoreksi[] = "“{$cleanTeks}”: pilih bentuk simbolnya.";
            } elseif ($simbolKunci !== null && $simbolSiswa === strtoupper($simbolKunci)) {
                $simbolBenar++;
                $isSimbolTepat = true;
            } else {
                $pesanKoreksi[] = "“{$cleanTeks}”: simbol tidak tepat.";
            }

            $expectedUrutan = $expectedUrutans[$idx] ?? null;
            $isUrutanTepat = ($kunci !== null && $expectedUrutan !== null && $urutanKunci === $expectedUrutan);

            $evaluasiLangkah[] = [
                'teks' => $kunci !== null ? $kunci['teks'] : $cleanTeks,
                'simbol_siswa' => $simbolSiswa,
                'simbol_kunci' => $simbolKunci,
                'nama_simbol_kunci' => $namaSimbolKunci,
                'is_simbol_benar' => $isSimbolTepat,
                'is_urutan_benar' => $isUrutanTepat,
                'urutan_kunci' => $urutanKunci,
                'is_salah' => (! $isSimbolTepat || ! $isUrutanTepat),
            ];
        }

        $urutanBenar = true;
        $firstWrongIndex = null;
        $totalInstalled = count($urutanNumbers);

        for ($i = 0; $i < $totalInstalled; $i++) {
            for ($j = $i + 1; $j < $totalInstalled; $j++) {
                if ($urutanNumbers[$i] > $urutanNumbers[$j]) {
                    $urutanBenar = false;
                    $firstWrongIndex = $i;
                    break 2;
                }
            }
        }

        if (! $urutanBenar && $firstWrongIndex !== null) {
            $langkahSalah = $evaluasiLangkah[$firstWrongIndex]['teks'] ?? '';
            $pesanKoreksi[] = "Peletakan langkah “{$langkahSalah}” belum tepat.";
            $evaluasiLangkah[$firstWrongIndex]['is_urutan_benar'] = false;
            $evaluasiLangkah[$firstWrongIndex]['is_salah'] = true;
        }

        $rasioSimbol = $n > 0 ? ($simbolBenar / $n) : 0;
        $rasioUrutan = ($urutanBenar && $n > 0) ? ($langkahTerpasang / $n) : 0;
        $skor = (int) round((50 * $rasioSimbol) + (50 * $rasioUrutan));

        $isSemuaBenar = ($isLengkap && $simbolBenar === $n && $urutanBenar);
        $isCustomFeedback = false;

        if ($isSemuaBenar) {
            if ($feedbackBenar !== null && trim($feedbackBenar) !== '') {
                $pesanKoreksi = [trim($feedbackBenar)];
                $isCustomFeedback = true;
            } else {
                $pesanKoreksi = ['Semua langkah sudah tepat.'];
            }
        } elseif ($feedbackSalah !== null && trim($feedbackSalah) !== '') {
            $pesanKoreksi = [trim($feedbackSalah)];
            $isCustomFeedback = true;
        }

        return [
            'skor' => $skor,
            'simbol_benar' => $simbolBenar,
            'urutan_benar' => $urutanBenar,
            'langkah_terpasang' => $langkahTerpasang,
            'total_langkah' => $n,
            'is_lengkap' => $isLengkap,
            'is_semua_benar' => $isSemuaBenar,
            'is_custom_feedback' => $isCustomFeedback,
            'pesan' => $pesanKoreksi,
            'evaluasi_langkah' => $evaluasiLangkah,
        ];
    }

    /**
     * Match a normalized student node label to an unused key node ID.
     *
     * @param  array<string, array<string, string>>  $kunciNodeMap
     * @param  array<string, bool>  $usedKeyIds
     */
    protected function findMatchingKeyNodeId(string $norm, string $simbol, array $kunciNodeMap, array $usedKeyIds): ?string
    {
        $alnum = preg_replace('/[^a-z0-9]/', '', $norm);

        // Pass 1: exact normalized match + same symbol
        foreach ($kunciNodeMap as $kid => $kNode) {
            if (isset($usedKeyIds[$kid])) {
                continue;
            }
            if ($kNode['norm'] === $norm && $kNode['simbol'] === $simbol) {
                return $kid;
            }
        }

        // Pass 2: exact normalized match (any symbol)
        foreach ($kunciNodeMap as $kid => $kNode) {
            if (isset($usedKeyIds[$kid])) {
                continue;
            }
            if ($kNode['norm'] === $norm) {
                return $kid;
            }
        }

        // Pass 3: alphanumeric stripped fallback
        if ($alnum !== '') {
            foreach ($kunciNodeMap as $kid => $kNode) {
                if (isset($usedKeyIds[$kid])) {
                    continue;
                }
                if (preg_replace('/[^a-z0-9]/', '', $kNode['norm']) === $alnum) {
                    return $kid;
                }
            }
        }

        return null;
    }

    /**
     * Normalize outgoing port name based on symbol type.
     */
    protected function normalizePortForSymbol(string $simbol, string $rawPort): string
    {
        $p = strtolower(trim($rawPort));
        if ($simbol === 'D') {
            return in_array($p, ['ya', 'tidak'], true) ? $p : 'ya';
        }

        return 'out';
    }

    /**
     * Strip legacy "Ya:" / "Tidak:" prefixes from step labels.
     */
    public function stripBranchPrefix(string $text): string
    {
        return trim((string) preg_replace('/^(ya|tidak)\s*:\s*/i', '', $text));
    }

    /**
     * Calculate final overall score from an array of individual task scores.
     *
     * @param  array<int, int>  $taskScores
     */
    public function calculateFinalScore(array $taskScores): int
    {
        if (empty($taskScores)) {
            return 0;
        }

        $avg = array_sum($taskScores) / count($taskScores);

        return (int) round($avg);
    }

    /**
     * Normalize text for fuzzy matching of quotes, entities, and whitespace.
     */
    public function normalizeText(string $text): string
    {
        $text = html_entity_decode(html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8'), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        $search = ['“', '”', '‘', '’', '"', "'"];
        $replace = ['"', '"', "'", "'", '"', "'"];
        $text = str_replace($search, $replace, $text);

        $text = preg_replace('/\s+/', ' ', $text);

        return trim(mb_strtolower($text));
    }
}
