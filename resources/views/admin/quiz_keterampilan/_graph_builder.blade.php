@push('head')
    @vite(['resources/js/flowchart-editor.js'])
@endpush

@php
    $initialGraphJson = old('graph_json');
    if (is_string($initialGraphJson) && trim($initialGraphJson) !== '') {
        $initialGraphData = json_decode($initialGraphJson, true) ?: ($initialGraph ?? ['nodes' => [], 'edges' => []]);
    } else {
        $initialGraphData = $initialGraph ?? ['nodes' => [], 'edges' => []];
    }
@endphp

<div class="space-y-4 pt-2 border-t border-slate-100">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div>
            <h3 class="text-xs font-black uppercase tracking-wider text-slate-800">
                Kanvas Kunci Jawaban Flowchart (Drag &amp; Drop Ala Draw.io) *
            </h3>
            <p class="text-[11px] text-slate-500">
                Seret simbol dari palet ke kanvas, klik simbol untuk menulis teks langkah, lalu tarik panah dari titik keluar (<strong class="text-emerald-700">Ya</strong> / <strong class="text-rose-600">Tidak</strong> pada Keputusan).
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-1.5 shrink-0">
            <button type="button" onclick="adminCanvas?.zoomOut()" class="px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 cursor-pointer" title="Perkecil">−</button>
            <button type="button" onclick="adminCanvas?.resetZoom()" class="px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-[11px] font-bold text-slate-700 cursor-pointer">100%</button>
            <button type="button" onclick="adminCanvas?.zoomIn()" class="px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 cursor-pointer" title="Perbesar">+</button>
            <button type="button" onclick="loadBranchingPreset()" class="px-3 py-1.5 rounded-lg bg-amber-100 hover:bg-amber-200 text-amber-900 text-[11px] font-extrabold transition cursor-pointer inline-flex items-center gap-1">
                <i class="bi bi-stars"></i> Template Percabangan
            </button>
            <button type="button" onclick="if(confirm('Kosongkan seluruh simbol di kanvas?')) adminCanvas?.clear()" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-[11px] font-bold transition cursor-pointer">
                Bersihkan
            </button>
        </div>
    </div>

    <input type="hidden" name="graph_json" id="graph_json_input" value="{{ old('graph_json', json_encode($initialGraphData)) }}">

    @error('graph_json')
        <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold">
            {{ $message }}
        </div>
    @enderror

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-4 items-start">
        <!-- Left: Palet Simbol + Inspector Node Terpilih -->
        <div class="xl:col-span-4 space-y-4">
            <!-- Palet Simbol -->
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-black uppercase tracking-wider text-slate-700">Palet Simbol</span>
                    <span class="text-[10px] font-semibold text-slate-400">Seret atau Klik</span>
                </div>

                <div class="grid grid-cols-2 gap-2.5">
                    <div draggable="true"
                         data-palette-symbol="T"
                         onclick="adminCanvas?.addNode('T')"
                         class="palette-item p-3 rounded-2xl border-2 border-amber-300 bg-amber-50 hover:bg-amber-100 cursor-grab active:cursor-grabbing flex flex-col items-center text-center gap-1 transition select-none shadow-2xs">
                        <span class="px-4 py-1 rounded-full bg-amber-300 border border-amber-500 text-[10px] font-black text-slate-900">Mulai / Selesai</span>
                        <span class="text-[11px] font-extrabold text-slate-800">Terminator (T)</span>
                    </div>

                    <div draggable="true"
                         data-palette-symbol="IO"
                         onclick="adminCanvas?.addNode('IO')"
                         class="palette-item p-3 rounded-2xl border-2 border-slate-300 bg-white hover:bg-slate-100 cursor-grab active:cursor-grabbing flex flex-col items-center text-center gap-1 transition select-none shadow-2xs">
                        <span class="px-4 py-1 bg-slate-900 text-white text-[10px] font-black rounded-sm -skew-x-12"><span class="inline-block skew-x-12">Input / Output</span></span>
                        <span class="text-[11px] font-extrabold text-slate-800">Input / Output (IO)</span>
                    </div>

                    <div draggable="true"
                         data-palette-symbol="P"
                         onclick="adminCanvas?.addNode('P')"
                         class="palette-item p-3 rounded-2xl border-2 border-sky-300 bg-sky-50 hover:bg-sky-100 cursor-grab active:cursor-grabbing flex flex-col items-center text-center gap-1 transition select-none shadow-2xs">
                        <span class="px-4 py-1 rounded-md bg-sky-200 border border-sky-500 text-[10px] font-black text-sky-950">Proses Hitung</span>
                        <span class="text-[11px] font-extrabold text-slate-800">Proses (P)</span>
                    </div>

                    <div draggable="true"
                         data-palette-symbol="D"
                         onclick="adminCanvas?.addNode('D')"
                         class="palette-item p-3 rounded-2xl border-2 border-orange-300 bg-orange-50 hover:bg-orange-100 cursor-grab active:cursor-grabbing flex flex-col items-center text-center gap-1 transition select-none shadow-2xs">
                        <span class="px-3 py-1 bg-amber-100 border border-amber-500 text-[10px] font-black text-amber-900 rounded-md">◇ Ya / Tidak</span>
                        <span class="text-[11px] font-extrabold text-slate-800">Keputusan (D)</span>
                    </div>
                </div>
            </div>

            <!-- Inspector Node Terpilih -->
            <div class="p-4 rounded-2xl bg-white border-2 border-slate-200 space-y-3 shadow-2xs">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-black uppercase tracking-wider text-slate-700">Detail Simbol Terpilih</span>
                    <span id="admin-node-count-badge" class="text-[10px] font-extrabold px-2 py-0.5 rounded-full bg-slate-100 text-slate-700">0 Simbol</span>
                </div>

                <div id="admin-inspector-empty" class="py-4 text-center text-xs text-slate-400">
                    Klik salah satu simbol di kanvas untuk mengubah teks atau bentuk simbolnya.
                </div>

                <div id="admin-inspector-form" class="hidden space-y-3">
                    <div>
                        <label for="admin-node-text" class="block text-[11px] font-bold text-slate-600 mb-1">Teks Langkah pada Simbol</label>
                        <input type="text" id="admin-node-text"
                               oninput="if(selectedAdminNodeId) adminCanvas?.updateNodeText(selectedAdminNodeId, this.value)"
                               placeholder="Contoh: Apakah nilai >= 75?"
                               class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-amber-400">
                    </div>

                    <div>
                        <label for="admin-node-symbol" class="block text-[11px] font-bold text-slate-600 mb-1">Bentuk Simbol</label>
                        <select id="admin-node-symbol"
                                onchange="if(selectedAdminNodeId) adminCanvas?.updateNodeSymbol(selectedAdminNodeId, this.value)"
                                class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-bold bg-white focus:outline-none focus:ring-2 focus:ring-amber-400">
                            <option value="T">Terminator (T)</option>
                            <option value="IO">Input / Output (IO)</option>
                            <option value="P">Proses (P)</option>
                            <option value="D">Keputusan (D — Ya &amp; Tidak)</option>
                        </select>
                    </div>

                    <button type="button" onclick="adminCanvas?.removeSelectedNode()"
                            class="w-full py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition cursor-pointer inline-flex items-center justify-center gap-1.5">
                        <i class="bi bi-trash-fill"></i> Hapus Simbol Ini
                    </button>
                </div>
            </div>

            <!-- Live Summary of Derived Steps -->
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2">
                <div class="text-[10px] font-black uppercase tracking-wider text-slate-500">Ringkasan Kunci Terdeteksi</div>
                <div id="admin-graph-summary" class="text-[11px] text-slate-600 space-y-1"></div>
            </div>
        </div>

        <!-- Right: Kanvas JointJS -->
        <div class="xl:col-span-8">
            <div class="rounded-3xl border-2 border-amber-300/80 bg-[#FFFDF7] overflow-auto shadow-inner">
                <div id="admin-flowchart-paper" class="min-w-[740px]"></div>
            </div>
        </div>
    </div>
</div>

<script>
    let adminCanvas = null;
    let selectedAdminNodeId = null;
    const initialAdminGraph = @json($initialGraphData);

    function updateAdminGraphSummary(graph) {
        const badge = document.getElementById('admin-node-count-badge');
        const summary = document.getElementById('admin-graph-summary');
        const nodes = graph?.nodes || [];
        const edges = graph?.edges || [];

        if (badge) {
            badge.innerText = `${nodes.length} Simbol · ${edges.length} Panah`;
        }
        if (! summary) return;

        if (nodes.length === 0) {
            summary.innerHTML = '<span class="italic text-slate-400">Belum ada simbol di kanvas.</span>';
            return;
        }

        summary.innerHTML = nodes.map((n, i) => {
            const label = n.teks ? n.teks : '<span class="text-rose-500 italic">(belum ada teks)</span>';
            return `<div class="flex items-center gap-1.5"><span class="px-1.5 py-0.5 rounded bg-slate-200 text-slate-800 font-mono text-[10px] font-bold">${n.simbol}</span><span class="truncate">${label}</span></div>`;
        }).join('');
    }

    function loadBranchingPreset() {
        if (! adminCanvas) return;
        const current = adminCanvas.exportGraph();
        if (current.nodes.length > 0 && ! confirm('Ganti kanvas dengan template percabangan Ya/Tidak?')) {
            return;
        }
        adminCanvas.loadGraph({
            nodes: [
                { id: 'n1', simbol: 'T', teks: 'Mulai', x: 275, y: 30 },
                { id: 'n2', simbol: 'IO', teks: 'Masukkan nilai', x: 260, y: 135 },
                { id: 'n3', simbol: 'D', teks: 'Apakah nilai >= 75?', x: 260, y: 245 },
                { id: 'n4', simbol: 'IO', teks: 'Cetak "Lulus"', x: 75, y: 410 },
                { id: 'n5', simbol: 'IO', teks: 'Cetak "Remedial"', x: 455, y: 410 },
                { id: 'n6', simbol: 'T', teks: 'Selesai', x: 275, y: 540 },
            ],
            edges: [
                { id: 'e1', from: 'n1', fromPort: 'out', to: 'n2', toPort: 'in' },
                { id: 'e2', from: 'n2', fromPort: 'out', to: 'n3', toPort: 'in' },
                { id: 'e3', from: 'n3', fromPort: 'ya', to: 'n4', toPort: 'in' },
                { id: 'e4', from: 'n3', fromPort: 'tidak', to: 'n5', toPort: 'in' },
                { id: 'e5', from: 'n4', fromPort: 'out', to: 'n6', toPort: 'in' },
                { id: 'e6', from: 'n5', fromPort: 'out', to: 'n6', toPort: 'in' },
            ],
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.palette-item[data-palette-symbol]').forEach((el) => {
            el.addEventListener('dragstart', (e) => {
                e.dataTransfer.setData('application/flowchart-symbol', el.dataset.paletteSymbol);
                e.dataTransfer.effectAllowed = 'copy';
            });
        });

        const initEditor = () => {
            if (! window.FlowchartCanvasEditor) {
                setTimeout(initEditor, 40);
                return;
            }

            adminCanvas = new window.FlowchartCanvasEditor({
                container: '#admin-flowchart-paper',
                mode: 'admin',
                height: 640,
                initialGraph: initialAdminGraph,
                onChange: (graph) => {
                    const input = document.getElementById('graph_json_input');
                    if (input) {
                        input.value = JSON.stringify(graph);
                    }
                    updateAdminGraphSummary(graph);
                },
                onSelectNode: (node) => {
                    const emptyEl = document.getElementById('admin-inspector-empty');
                    const formEl = document.getElementById('admin-inspector-form');
                    const textInput = document.getElementById('admin-node-text');
                    const symSelect = document.getElementById('admin-node-symbol');

                    if (! node) {
                        selectedAdminNodeId = null;
                        emptyEl?.classList.remove('hidden');
                        formEl?.classList.add('hidden');
                        return;
                    }

                    selectedAdminNodeId = node.id;
                    emptyEl?.classList.add('hidden');
                    formEl?.classList.remove('hidden');

                    if (textInput && document.activeElement !== textInput) {
                        textInput.value = node.teks || '';
                        textInput.focus();
                    }
                    if (symSelect) {
                        symSelect.value = node.simbol || 'P';
                    }
                },
            });
        };

        initEditor();
    });
</script>
