import * as joint from '@joint/core';

const SYMBOL_CONFIG = {
    T: {
        name: 'Terminator',
        width: 210,
        height: 58,
        fill: '#FDE68A',
        stroke: '#D97706',
        textFill: '#0F172A',
        placeholder: 'Mulai / Selesai',
    },
    IO: {
        name: 'Input / Output',
        width: 240,
        height: 64,
        fill: '#0F172A',
        stroke: '#334155',
        textFill: '#F8FAFC',
        placeholder: 'Input / Tampilkan Data',
    },
    P: {
        name: 'Proses',
        width: 230,
        height: 64,
        fill: '#E0F2FE',
        stroke: '#0284C7',
        textFill: '#0C4A6E',
        placeholder: 'Proses Perhitungan',
    },
    D: {
        name: 'Keputusan',
        width: 240,
        height: 112,
        fill: '#FFFBEB',
        stroke: '#F59E0B',
        textFill: '#78350F',
        placeholder: 'Apakah kondisi ... ?',
    },
};

const PORT_GROUPS = {
    in: {
        position: 'top',
        attrs: {
            circle: {
                r: 7,
                magnet: 'passive',
                fill: '#FFFFFF',
                stroke: '#334155',
                strokeWidth: 2.5,
                cursor: 'crosshair',
            },
        },
    },
    out: {
        position: 'bottom',
        attrs: {
            circle: {
                r: 7,
                magnet: true,
                fill: '#334155',
                stroke: '#FFFFFF',
                strokeWidth: 2,
                cursor: 'crosshair',
            },
        },
    },
    ya: {
        position: 'left',
        label: {
            position: {
                name: 'left',
                args: { x: -12, y: -12 },
            },
        },
        attrs: {
            circle: {
                r: 8,
                magnet: true,
                fill: '#10B981',
                stroke: '#FFFFFF',
                strokeWidth: 2.5,
                cursor: 'crosshair',
            },
            text: {
                text: 'Ya',
                fill: '#047857',
                fontSize: 12,
                fontWeight: 900,
                fontFamily: 'Plus Jakarta Sans, sans-serif',
            },
        },
    },
    tidak: {
        position: 'right',
        label: {
            position: {
                name: 'right',
                args: { x: 12, y: -12 },
            },
        },
        attrs: {
            circle: {
                r: 8,
                magnet: true,
                fill: '#EF4444',
                stroke: '#FFFFFF',
                strokeWidth: 2.5,
                cursor: 'crosshair',
            },
            text: {
                text: 'Tidak',
                fill: '#B91C1C',
                fontSize: 12,
                fontWeight: 900,
                fontFamily: 'Plus Jakarta Sans, sans-serif',
            },
        },
    },
};

function wrapNodeLabel(text, simbol) {
    const clean = (text || '').trim();
    const fallback = SYMBOL_CONFIG[simbol]?.placeholder || 'Klik untuk isi teks';
    const display = clean !== '' ? clean : fallback;
    const maxWidth = simbol === 'D' ? 140 : (simbol === 'T' ? 165 : 175);
    const maxHeight = simbol === 'D' ? 76 : 48;

    return joint.util.breakText(display, { width: maxWidth, height: maxHeight }, {
        fontSize: simbol === 'D' ? 12 : 12.5,
        fontWeight: 700,
    });
}

function buildElementPorts(simbol, interactive) {
    const portItems = [
        { id: 'in', group: 'in' },
    ];

    if (simbol === 'D') {
        portItems.push({ id: 'ya', group: 'ya', attrs: { text: { text: 'Ya' } } });
        portItems.push({ id: 'tidak', group: 'tidak', attrs: { text: { text: 'Tidak' } } });
    } else {
        portItems.push({ id: 'out', group: 'out' });
    }

    // In readonly mode, hide interactive magnet cursor
    const groups = JSON.parse(JSON.stringify(PORT_GROUPS));
    if (! interactive) {
        Object.keys(groups).forEach((g) => {
            groups[g].attrs.circle.magnet = false;
            groups[g].attrs.circle.cursor = 'default';
            if (g === 'in' || g === 'out') {
                groups[g].attrs.circle.r = 4;
            }
        });
    }

    return {
        groups,
        items: portItems,
    };
}

function createFlowNode({ id, simbol, teks, x, y, interactive = true, evalStatus = null }) {
    const cfg = SYMBOL_CONFIG[simbol] || SYMBOL_CONFIG.P;
    const hasText = (teks || '').trim() !== '';

    let strokeColor = cfg.stroke;
    let strokeWidth = 2.5;
    let fillColor = cfg.fill;
    let textFill = hasText ? cfg.textFill : (simbol === 'IO' ? '#94A3B8' : '#64748B');

    if (evalStatus === 'correct') {
        strokeColor = '#10B981';
        strokeWidth = 3.5;
    } else if (evalStatus === 'wrong') {
        strokeColor = '#EF4444';
        strokeWidth = 3.5;
        fillColor = simbol === 'IO' ? '#3B0A16' : '#FFF1F2';
    }

    const commonAttrs = {
        root: {
            cursor: interactive ? 'move' : 'default',
        },
        body: {
            fill: fillColor,
            stroke: strokeColor,
            strokeWidth,
            strokeDasharray: (! hasText && evalStatus === null) ? '6 4' : 'none',
        },
        label: {
            text: wrapNodeLabel(teks, simbol),
            fill: textFill,
            fontSize: simbol === 'D' ? 12 : 12.5,
            fontWeight: hasText ? 800 : 600,
            fontFamily: 'Plus Jakarta Sans, ui-sans-serif, system-ui, sans-serif',
        },
    };

    const ports = buildElementPorts(simbol, interactive);
    let el;

    if (simbol === 'T') {
        el = new joint.shapes.standard.Rectangle({
            id,
            position: { x, y },
            size: { width: cfg.width, height: cfg.height },
            attrs: {
                ...commonAttrs,
                body: {
                    ...commonAttrs.body,
                    rx: 29,
                    ry: 29,
                },
            },
            ports,
        });
    } else if (simbol === 'IO') {
        el = new joint.shapes.standard.Polygon({
            id,
            position: { x, y },
            size: { width: cfg.width, height: cfg.height },
            attrs: {
                ...commonAttrs,
                body: {
                    ...commonAttrs.body,
                    points: '22 0 calc(w) 0 calc(w-22) calc(h) 0 calc(h)',
                },
            },
            ports,
        });
    } else if (simbol === 'D') {
        el = new joint.shapes.standard.Polygon({
            id,
            position: { x, y },
            size: { width: cfg.width, height: cfg.height },
            attrs: {
                ...commonAttrs,
                body: {
                    ...commonAttrs.body,
                    points: 'calc(w/2) 0 calc(w) calc(h/2) calc(w/2) calc(h) 0 calc(h/2)',
                },
            },
            ports,
        });
    } else {
        el = new joint.shapes.standard.Rectangle({
            id,
            position: { x, y },
            size: { width: cfg.width, height: cfg.height },
            attrs: {
                ...commonAttrs,
                body: {
                    ...commonAttrs.body,
                    rx: 10,
                    ry: 10,
                },
            },
            ports,
        });
    }

    el.set('flowSimbol', simbol);
    el.set('flowTeks', (teks || '').trim());

    return el;
}

function createFlowLink({ id, sourceId, sourcePort, targetId, targetPort = 'in', evalState = null }) {
    const isYa = sourcePort === 'ya';
    const isTidak = sourcePort === 'tidak';

    let stroke = isYa ? '#059669' : (isTidak ? '#DC2626' : '#334155');
    let strokeDasharray = 'none';
    if (evalState === true) {
        stroke = '#10B981';
    } else if (evalState === false) {
        stroke = '#EF4444';
        strokeDasharray = '6 4';
    }

    const link = new joint.shapes.standard.Link({
        id,
        source: { id: sourceId, port: sourcePort || 'out' },
        target: { id: targetId, port: targetPort || 'in' },
        router: {
            name: 'manhattan',
            args: {
                padding: 20,
                startDirections: isYa ? ['left'] : (isTidak ? ['right'] : ['bottom']),
                endDirections: ['top', 'left', 'right'],
            },
        },
        connector: {
            name: 'rounded',
            args: { radius: 10 },
        },
        attrs: {
            line: {
                stroke,
                strokeWidth: 2.5,
                strokeDasharray,
                targetMarker: {
                    type: 'path',
                    d: 'M 10 -5 0 0 10 5 z',
                    fill: stroke,
                },
            },
        },
    });

    if (isYa || isTidak) {
        link.appendLabel({
            attrs: {
                text: {
                    text: isYa ? 'Ya' : 'Tidak',
                    fill: '#FFFFFF',
                    fontSize: 11,
                    fontWeight: 900,
                    fontFamily: 'Plus Jakarta Sans, sans-serif',
                },
                rect: {
                    fill: isYa ? '#10B981' : '#EF4444',
                    stroke: '#FFFFFF',
                    strokeWidth: 1.5,
                    rx: 9,
                    ry: 9,
                    refWidth: '100%',
                    refHeight: '100%',
                    padding: 6,
                },
            },
            position: {
                distance: 0.28,
            },
        });
    }

    link.set('flowPort', sourcePort || 'out');
    return link;
}

function rectsOverlap(a, b, pad = 10) {
    return (
        a.x < b.x + b.width + pad
        && a.x + a.width + pad > b.x
        && a.y < b.y + b.height + pad
        && a.y + a.height + pad > b.y
    );
}

function resolveErrorNoteLines(nodeEval, simbol) {
    const rawCatatan = (nodeEval?.catatan || '').trim();
    if (rawCatatan !== '') {
        return rawCatatan
            .split(/\s*\n\s*/)
            .map((line) => line.trim())
            .filter(Boolean)
            .map((line) => (/^[✕⚠✓]/.test(line) ? line : `✕ ${line}`));
    }

    const lines = [];
    if (nodeEval && nodeEval.is_simbol_benar === false) {
        lines.push('✕ Simbol tidak tepat');
    }
    if (nodeEval && (nodeEval.is_urutan_benar === false || nodeEval.is_koneksi_benar === false)) {
        lines.push(simbol === 'D' ? '✕ Cabang Ya / Tidak keliru' : '✕ Panah / alur keliru');
    }
    if (lines.length === 0) {
        lines.push('✕ Perlu diperiksa kembali');
    }
    return lines;
}

function createEvalAnnotationPill({ id, x, y, width, height, text }) {
    const pill = new joint.shapes.standard.Rectangle({
        id,
        position: { x, y },
        size: { width, height },
        attrs: {
            root: {
                cursor: 'default',
            },
            body: {
                fill: '#FFF1F2',
                stroke: '#FB7185',
                strokeWidth: 1.8,
                rx: 10,
                ry: 10,
            },
            label: {
                text,
                fill: '#9F1239',
                fontSize: 11,
                fontWeight: 800,
                fontFamily: 'Plus Jakarta Sans, ui-sans-serif, system-ui, sans-serif',
            },
        },
    });
    pill.set('isEvalAnnotation', true);
    return pill;
}

function createEvalAnnotationConnector(id, sourceId, targetId) {
    const connector = new joint.shapes.standard.Link({
        id,
        source: { id: sourceId },
        target: { id: targetId },
        router: { name: 'normal' },
        attrs: {
            line: {
                stroke: '#FB7185',
                strokeWidth: 1.5,
                strokeDasharray: '4 3',
                targetMarker: {
                    type: 'circle',
                    r: 3,
                    fill: '#EF4444',
                },
                sourceMarker: {
                    type: 'circle',
                    r: 2.5,
                    fill: '#EF4444',
                },
            },
        },
    });
    connector.set('isEvalAnnotation', true);
    return connector;
}

export class FlowchartCanvasEditor {
    constructor(options) {
        this.container = typeof options.container === 'string'
            ? document.querySelector(options.container)
            : options.container;
        this.mode = options.mode || 'student'; // 'admin' | 'student' | 'readonly'
        this.interactive = this.mode !== 'readonly';
        this.onChange = typeof options.onChange === 'function' ? options.onChange : () => {};
        this.onSelectNode = typeof options.onSelectNode === 'function' ? options.onSelectNode : () => {};

        this.nodeCounter = 1;
        this.edgeCounter = 1;
        this.selectedElement = null;
        this.scale = 1;

        this.graph = new joint.dia.Graph({}, { cellNamespace: joint.shapes });

        const width = Math.max(760, this.container?.clientWidth || 760);
        const height = options.height || 660;

        this.paper = new joint.dia.Paper({
            el: this.container,
            model: this.graph,
            cellViewNamespace: joint.shapes,
            width,
            height,
            gridSize: 16,
            drawGrid: {
                name: 'dot',
                args: { color: '#CBD5E1', thickness: 1.4 },
            },
            background: {
                color: '#FFFDF7',
            },
            interactive: this.interactive
                ? {
                    linkMove: false,
                    labelMove: false,
                }
                : false,
            defaultLink: (cellView, magnet) => {
                const portId = magnet?.getAttribute('port') || 'out';
                const isYa = portId === 'ya';
                const isTidak = portId === 'tidak';
                const stroke = isYa ? '#059669' : (isTidak ? '#DC2626' : '#334155');
                return createFlowLink({
                    id: this.nextEdgeId(),
                    sourceId: cellView.model.id,
                    sourcePort: portId,
                    targetId: cellView.model.id,
                });
            },
            linkPinning: false,
            snapLinks: { radius: 38 },
            markAvailable: true,
            validateConnection: (cellViewS, magnetS, cellViewT, magnetT, end) => {
                if (! this.interactive) return false;
                if (! cellViewT || cellViewS === cellViewT) return false;
                if (end === 'target') {
                    const sourcePort = magnetS?.getAttribute('port') || '';
                    if (sourcePort === 'in' || sourcePort === '') return false;
                    // Allow dropping onto any magnet or element body (snaps to 'in' port below)
                    if (magnetT) {
                        const targetPort = magnetT.getAttribute('port');
                        if (targetPort && targetPort !== 'in') return false;
                    }
                    return true;
                }
                return false;
            },
        });

        this.bindPaperEvents();

        if (options.initialGraph) {
            this.loadGraph(options.initialGraph, options.evaluations || null);
        }
    }

    nextNodeId() {
        while (this.graph.getCell('n' + this.nodeCounter)) {
            this.nodeCounter++;
        }
        return 'n' + this.nodeCounter++;
    }

    nextEdgeId() {
        while (this.graph.getCell('e' + this.edgeCounter)) {
            this.edgeCounter++;
        }
        return 'e' + this.edgeCounter++;
    }

    bindPaperEvents() {
        if (! this.interactive) {
            return;
        }

        // Force target connections to always attach cleanly to the target element's 'in' port
        this.paper.on('link:connect', (linkView) => {
            const link = linkView.model;
            const source = link.source();
            const target = link.target();

            if (target?.id && target.port !== 'in') {
                link.target({ id: target.id, port: 'in' });
            }

            const sourcePort = source?.port || 'out';
            link.set('flowPort', sourcePort);

            // Replace any prior outgoing link from the exact same source port so each port has 1 clear arrow
            this.graph.getConnectedLinks(this.graph.getCell(source.id), { outbound: true }).forEach((existing) => {
                if (existing.id !== link.id && (existing.source()?.port || 'out') === sourcePort) {
                    existing.remove();
                }
            });

            // Re-apply directional start routing & label after connect
            const sourceModel = this.graph.getCell(source.id);
            const targetModel = this.graph.getCell(target.id);
            if (sourceModel && targetModel) {
                const fresh = createFlowLink({
                    id: link.id,
                    sourceId: source.id,
                    sourcePort,
                    targetId: target.id,
                    targetPort: 'in',
                });
                link.remove();
                this.graph.addCell(fresh);
            }

            this.emitChange();
        });

        // Show remove tool on hover for links & elements
        this.paper.on('element:mouseenter', (elementView) => {
            const tools = new joint.dia.ToolsView({
                tools: [
                    new joint.elementTools.Remove({
                        x: '100%',
                        y: 0,
                        offset: { x: 6, y: -6 },
                        action: (evt, view) => {
                            const removedId = view.model.id;
                            view.model.remove();
                            if (this.selectedElement && this.selectedElement.id === removedId) {
                                this.selectElement(null);
                            }
                            this.emitChange();
                        },
                    }),
                ],
            });
            elementView.addTools(tools);
        });

        this.paper.on('element:mouseleave', (elementView) => {
            elementView.removeTools();
        });

        this.paper.on('link:mouseenter', (linkView) => {
            const tools = new joint.dia.ToolsView({
                tools: [
                    new joint.linkTools.Remove({
                        distance: '50%',
                        action: (evt, view) => {
                            view.model.remove();
                            this.emitChange();
                        },
                    }),
                ],
            });
            linkView.addTools(tools);
        });

        this.paper.on('link:mouseleave', (linkView) => {
            linkView.removeTools();
        });

        // Select element on click
        this.paper.on('element:pointerclick', (elementView) => {
            this.selectElement(elementView.model);
        });

        this.paper.on('blank:pointerclick', () => {
            this.selectElement(null);
        });

        // Track drag end positions
        this.paper.on('element:pointerup', () => {
            this.emitChange();
        });

        this.graph.on('remove', () => {
            this.emitChange();
        });

        // HTML5 Drag & Drop support from Palette or Step Pool onto the paper
        this.container.addEventListener('dragover', (e) => {
            e.preventDefault();
            e.dataTransfer.dropEffect = 'copy';
        });

        this.container.addEventListener('drop', (e) => {
            e.preventDefault();
            const symbol = e.dataTransfer.getData('application/flowchart-symbol');
            const stepText = e.dataTransfer.getData('application/flowchart-step-text');
            const localPt = this.paper.clientToLocalPoint({ x: e.clientX, y: e.clientY });

            if (symbol && SYMBOL_CONFIG[symbol]) {
                const cfg = SYMBOL_CONFIG[symbol];
                const node = this.addNode(
                    symbol,
                    stepText || '',
                    Math.max(16, Math.round(localPt.x - cfg.width / 2)),
                    Math.max(16, Math.round(localPt.y - cfg.height / 2))
                );
                this.selectElement(node);
                return;
            }

            // Dropped a step label onto an existing node on canvas
            if (stepText) {
                const views = this.paper.findViewsFromPoint(localPt);
                if (views.length > 0 && views[0].model.isElement()) {
                    this.updateNodeText(views[0].model.id, stepText);
                    this.selectElement(views[0].model);
                } else if (this.selectedElement) {
                    this.updateNodeText(this.selectedElement.id, stepText);
                }
            }
        });
    }

    selectElement(model) {
        // Clear previous selection highlight
        if (this.selectedElement) {
            const prevSimbol = this.selectedElement.get('flowSimbol');
            const prevCfg = SYMBOL_CONFIG[prevSimbol] || SYMBOL_CONFIG.P;
            const hasText = (this.selectedElement.get('flowTeks') || '').trim() !== '';
            this.selectedElement.attr('body/stroke', prevCfg.stroke);
            this.selectedElement.attr('body/strokeWidth', 2.5);
            this.selectedElement.attr('body/strokeDasharray', hasText ? 'none' : '6 4');
        }

        this.selectedElement = model;

        if (model) {
            model.attr('body/stroke', '#EA580C');
            model.attr('body/strokeWidth', 3.5);
            model.attr('body/strokeDasharray', 'none');
            this.onSelectNode({
                id: model.id,
                simbol: model.get('flowSimbol'),
                teks: model.get('flowTeks') || '',
            });
        } else {
            this.onSelectNode(null);
        }
    }

    addNode(simbol, teks = '', x = null, y = null) {
        const cfg = SYMBOL_CONFIG[simbol] || SYMBOL_CONFIG.P;
        const count = this.graph.getElements().length;
        const posX = x !== null ? x : Math.max(40, Math.round((this.paper.options.width - cfg.width) / 2) + ((count % 3) - 1) * 35);
        const posY = y !== null ? y : (32 + (count * 82) % 440);

        const node = createFlowNode({
            id: this.nextNodeId(),
            simbol,
            teks,
            x: posX,
            y: posY,
            interactive: this.interactive,
        });

        this.graph.addCell(node);
        this.emitChange();
        this.selectElement(node);

        return node;
    }

    updateNodeText(nodeId, newText) {
        const cell = this.graph.getCell(nodeId);
        if (! cell || ! cell.isElement()) return;

        const simbol = cell.get('flowSimbol');
        const cfg = SYMBOL_CONFIG[simbol] || SYMBOL_CONFIG.P;
        const clean = (newText || '').trim();
        const hasText = clean !== '';

        cell.set('flowTeks', clean);
        cell.attr('label/text', wrapNodeLabel(clean, simbol));
        cell.attr('label/fill', hasText ? cfg.textFill : (simbol === 'IO' ? '#94A3B8' : '#64748B'));
        cell.attr('label/fontWeight', hasText ? 800 : 600);
        if (this.selectedElement?.id !== nodeId) {
            cell.attr('body/strokeDasharray', hasText ? 'none' : '6 4');
        }

        this.emitChange();

        if (this.selectedElement?.id === nodeId) {
            this.onSelectNode({
                id: cell.id,
                simbol,
                teks: clean,
            });
        }
    }

    updateNodeSymbol(nodeId, newSimbol) {
        const cell = this.graph.getCell(nodeId);
        if (! cell || ! cell.isElement() || ! SYMBOL_CONFIG[newSimbol]) return;

        const pos = cell.position();
        const teks = cell.get('flowTeks') || '';

        // Preserve connected links if compatible
        const incomingLinks = this.graph.getConnectedLinks(cell, { inbound: true }).map(l => ({
            source: l.source(),
            port: l.get('flowPort') || 'out',
        }));
        const outgoingLinks = this.graph.getConnectedLinks(cell, { outbound: true }).map(l => ({
            target: l.target(),
            port: newSimbol === 'D'
                ? (['ya', 'tidak'].includes(l.source()?.port) ? l.source().port : 'ya')
                : 'out',
        }));

        cell.remove();

        const replacement = createFlowNode({
            id: nodeId,
            simbol: newSimbol,
            teks,
            x: pos.x,
            y: pos.y,
            interactive: this.interactive,
        });
        this.graph.addCell(replacement);

        incomingLinks.forEach((il) => {
            if (il.source?.id && this.graph.getCell(il.source.id)) {
                this.graph.addCell(createFlowLink({
                    id: this.nextEdgeId(),
                    sourceId: il.source.id,
                    sourcePort: il.port,
                    targetId: nodeId,
                    targetPort: 'in',
                }));
            }
        });

        outgoingLinks.forEach((ol) => {
            if (ol.target?.id && this.graph.getCell(ol.target.id)) {
                this.graph.addCell(createFlowLink({
                    id: this.nextEdgeId(),
                    sourceId: nodeId,
                    sourcePort: ol.port,
                    targetId: ol.target.id,
                    targetPort: 'in',
                }));
            }
        });

        this.selectElement(replacement);
        this.emitChange();
    }

    removeSelectedNode() {
        if (! this.selectedElement) return;
        this.selectedElement.remove();
        this.selectElement(null);
        this.emitChange();
    }

    clear() {
        this.graph.clear();
        this.selectedElement = null;
        this.nodeCounter = 1;
        this.edgeCounter = 1;
        this.onSelectNode(null);
        this.emitChange();
    }

    zoomIn() {
        this.scale = Math.min(1.5, +(this.scale + 0.1).toFixed(2));
        this.paper.scale(this.scale);
    }

    zoomOut() {
        this.scale = Math.max(0.6, +(this.scale - 0.1).toFixed(2));
        this.paper.scale(this.scale);
    }

    resetZoom() {
        this.scale = 1;
        this.paper.scale(1);
    }

    loadGraph(graphData, evaluations = null) {
        this.graph.clear();
        this.selectedElement = null;

        const nodes = graphData?.nodes || [];
        const edges = graphData?.edges || [];
        const nodeEvals = evaluations?.node_evaluations || null;
        const edgeEvals = evaluations?.edge_evaluations || null;

        let maxY = 500;
        let maxX = 760;
        const placedNodeRects = [];

        nodes.forEach((n, idx) => {
            const simbol = n.simbol || 'P';
            const cfg = SYMBOL_CONFIG[simbol] || SYMBOL_CONFIG.P;
            let evalStatus = null;
            if (nodeEvals && nodeEvals[n.id]) {
                evalStatus = nodeEvals[n.id].is_salah ? 'wrong' : 'correct';
            }

            const hasX = n.x !== null && n.x !== undefined && ! Number.isNaN(Number(n.x));
            const hasY = n.y !== null && n.y !== undefined && ! Number.isNaN(Number(n.y));
            const x = hasX ? Number(n.x) : 240;
            const y = hasY ? Number(n.y) : (40 + idx * 120);
            maxX = Math.max(maxX, x + cfg.width + 60);
            maxY = Math.max(maxY, y + cfg.height + 80);

            const el = createFlowNode({
                id: String(n.id),
                simbol,
                teks: n.teks || '',
                x,
                y,
                interactive: this.interactive,
                evalStatus,
            });
            this.graph.addCell(el);
            placedNodeRects.push({
                id: String(n.id),
                simbol,
                x,
                y,
                width: cfg.width,
                height: cfg.height,
            });
        });

        edges.forEach((e, idx) => {
            if (! this.graph.getCell(e.from) || ! this.graph.getCell(e.to)) {
                return;
            }
            const edgeId = String(e.id || `${e.from}:${e.fromPort || 'out'}->${e.to}#${idx}`);
            let evalState = null;
            if (edgeEvals && edgeEvals[edgeId]) {
                evalState = !! edgeEvals[edgeId].is_benar;
            }
            const link = createFlowLink({
                id: edgeId,
                sourceId: String(e.from),
                sourcePort: e.fromPort || 'out',
                targetId: String(e.to),
                targetPort: e.toPort || 'in',
                evalState,
            });
            this.graph.addCell(link);
        });

        // Render inline error notes directly beside wrong symbols in readonly review mode
        if (! this.interactive && nodeEvals) {
            const occupiedRects = placedNodeRects.map(({ x, y, width, height }) => ({ x, y, width, height }));

            placedNodeRects.forEach((nodeBox, idx) => {
                const nodeEval = nodeEvals[nodeBox.id];
                if (! nodeEval || ! nodeEval.is_salah) {
                    return;
                }

                const rawLines = resolveErrorNoteLines(nodeEval, nodeBox.simbol);
                const wrappedLines = rawLines.map((line) => joint.util.breakText(line, { width: 176 }, {
                    fontSize: 11,
                    fontWeight: 800,
                }));
                const displayNote = wrappedLines.join('\n');
                const lineCount = displayNote.split('\n').length;
                const pillW = 198;
                const pillH = Math.max(36, 18 + lineCount * 16);

                const candidates = nodeBox.simbol === 'D'
                    ? [
                        { x: Math.max(12, Math.round(nodeBox.x + (nodeBox.width - pillW) / 2)), y: nodeBox.y + nodeBox.height + 16 },
                        { x: nodeBox.x + nodeBox.width + 24, y: Math.max(12, nodeBox.y - 8) },
                        { x: nodeBox.x + nodeBox.width + 24, y: Math.max(12, nodeBox.y + nodeBox.height - pillH + 6) },
                        { x: Math.max(12, nodeBox.x - pillW - 24), y: Math.max(12, nodeBox.y - 8) },
                        { x: Math.max(12, Math.round(nodeBox.x + (nodeBox.width - pillW) / 2)), y: Math.max(12, nodeBox.y - pillH - 18) },
                    ]
                    : [
                        { x: nodeBox.x + nodeBox.width + 18, y: Math.max(12, Math.round(nodeBox.y + (nodeBox.height - pillH) / 2)) },
                        { x: nodeBox.x + nodeBox.width + 18, y: Math.max(12, nodeBox.y - pillH - 8) },
                        { x: Math.max(12, nodeBox.x - pillW - 18), y: Math.max(12, Math.round(nodeBox.y + (nodeBox.height - pillH) / 2)) },
                        { x: Math.max(12, Math.round(nodeBox.x + (nodeBox.width - pillW) / 2)), y: nodeBox.y + nodeBox.height + 16 },
                        { x: Math.max(12, Math.round(nodeBox.x + (nodeBox.width - pillW) / 2)), y: Math.max(12, nodeBox.y - pillH - 16) },
                    ];

                let chosen = null;
                for (const cand of candidates) {
                    const rect = { x: cand.x, y: cand.y, width: pillW, height: pillH };
                    if (! occupiedRects.some((occ) => rectsOverlap(rect, occ, 8))) {
                        chosen = rect;
                        break;
                    }
                }

                if (! chosen) {
                    chosen = { x: candidates[0].x, y: candidates[0].y, width: pillW, height: pillH };
                    while (occupiedRects.some((occ) => rectsOverlap(chosen, occ, 8))) {
                        chosen.y += pillH + 10;
                    }
                }

                occupiedRects.push(chosen);
                maxX = Math.max(maxX, chosen.x + pillW + 28);
                maxY = Math.max(maxY, chosen.y + pillH + 28);

                const noteId = `eval_note_${nodeBox.id}_${idx}`;
                const pill = createEvalAnnotationPill({
                    id: noteId,
                    x: chosen.x,
                    y: chosen.y,
                    width: pillW,
                    height: pillH,
                    text: displayNote,
                });
                const connector = createEvalAnnotationConnector(`eval_link_${nodeBox.id}_${idx}`, nodeBox.id, noteId);

                this.graph.addCell(pill);
                this.graph.addCell(connector);
                connector.toBack();
            });
        }

        if (! this.interactive && (maxY > this.paper.options.height || maxX > this.paper.options.width)) {
            this.paper.setDimensions(
                Math.max(this.paper.options.width, maxX),
                Math.max(this.paper.options.height, maxY)
            );
        }

        this.emitChange();
    }

    exportGraph() {
        const nodes = this.graph.getElements()
            .filter((el) => ! el.get('isEvalAnnotation'))
            .map((el) => {
                const pos = el.position();
                return {
                    id: String(el.id),
                    simbol: el.get('flowSimbol') || 'P',
                    teks: el.get('flowTeks') || '',
                    x: Math.round(pos.x),
                    y: Math.round(pos.y),
                };
            });

        const edges = this.graph.getLinks()
            .filter((l) => ! l.get('isEvalAnnotation') && l.source()?.id && l.target()?.id)
            .map((l) => ({
                id: String(l.id),
                from: String(l.source().id),
                fromPort: String(l.source().port || l.get('flowPort') || 'out'),
                to: String(l.target().id),
                toPort: String(l.target().port || 'in'),
            }));

        return { nodes, edges };
    }

    emitChange() {
        this.onChange(this.exportGraph());
    }
}

window.FlowchartCanvasEditor = FlowchartCanvasEditor;
