@extends('layouts.app', ['title' => 'Mesh Gradient Generator - Multi-Point Fluid CSS & Canvas Blends', 'platforms' => $platforms])

@section('content')
<style>
    .mggWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .mggHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .mggBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(236, 72, 153, 0.15) 0%, rgba(99, 102, 241, 0.15) 50%, rgba(14, 165, 233, 0.15) 100%);
        color: #db2777;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .mggTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .mggSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .mggCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Mesh Interactive Canvas Stage */
    .mggStage {
        position: relative;
        height: 340px;
        border-radius: 20px;
        overflow: hidden;
        margin-bottom: 24px;
        box-shadow: 0 10px 35px rgba(0,0,0,0.12);
        cursor: crosshair;
        background-color: #ff9a9e;
    }
    .mggPointHandle {
        position: absolute;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        border: 3px solid #ffffff;
        box-shadow: 0 2px 8px rgba(0,0,0,0.4);
        transform: translate(-50%, -50%);
        cursor: grab;
        z-index: 10;
        transition: transform 0.1s;
    }
    .mggPointHandle:active {
        cursor: grabbing;
        transform: translate(-50%, -50%) scale(1.2);
    }

    /* Stage Floating Mockup */
    .mggCenterMockup {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: rgba(255, 255, 255, 0.82);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        padding: 20px 32px;
        border-radius: 20px;
        box-shadow: 0 12px 36px rgba(0,0,0,0.18);
        border: 1px solid rgba(255,255,255,0.4);
        text-align: center;
        pointer-events: none;
    }

    /* Mesh Points Controls Board */
    .mggPointsGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .mggPointsGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .mggPointCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 12px 14px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .mggPicker {
        width: 38px;
        height: 36px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .mggInput {
        width: 85px;
        padding: 6px 8px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
        outline: none;
    }

    /* Controls Bar: Random, Presets, Export */
    .mggActionsBar {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
    }

    /* CSS Code Export Box */
    .mggCodeBox {
        background: #0f172a;
        border-radius: 14px;
        padding: 16px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 28px;
    }
    .mggCodeText {
        color: #f472b6;
        font-family: monospace;
        font-size: 12.5px;
        font-weight: 700;
        word-break: break-all;
        max-height: 80px;
        overflow-y: auto;
    }
    .mggCopyBtn {
        background: #f472b6;
        color: #0f172a;
        border: none;
        border-radius: 8px;
        padding: 8px 16px;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: opacity 0.15s;
        white-space: nowrap;
        margin-left: 16px;
    }
    .mggCopyBtn:hover { opacity: 0.9; }

    /* Curated Presets */
    .mggSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .mggPresetsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 12px;
    }
    .mggPresetPill {
        border-radius: 12px;
        height: 60px;
        display: flex;
        align-items: flex-end;
        padding: 8px 10px;
        color: #ffffff;
        font-size: 11.5px;
        font-weight: 800;
        text-shadow: 0 1px 3px rgba(0,0,0,0.4);
        cursor: pointer;
        transition: transform 0.15s, box-shadow 0.15s;
    }
    .mggPresetPill:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.15);
    }

    .mggGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .mggGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="mggWrap">
    <div class="mggHeader">
        <div class="mggBadge"><i class="fas fa-cubes-stacked"></i> Multi-Point Fluid Mesh Canvas</div>
        <h1 class="mggTitle">Mesh Gradient Generator</h1>
        <p class="mggSub">Create organic, fluid Apple-style mesh gradients with draggable 2D light nodes, real-time multi-radial CSS rendering, and PNG export.</p>
    </div>

    <div class="mggCard">
        <!-- Interactive Stage with Draggable Points -->
        <div class="mggStage" id="mggStage">
            <div class="mggPointHandle" id="handle0" style="background: #F43F5E; left: 20%; top: 20%;"></div>
            <div class="mggPointHandle" id="handle1" style="background: #8B5CF6; left: 80%; top: 25%;"></div>
            <div class="mggPointHandle" id="handle2" style="background: #0EA5E9; left: 25%; top: 80%;"></div>
            <div class="mggPointHandle" id="handle3" style="background: #F59E0B; left: 75%; top: 75%;"></div>

            <div class="mggCenterMockup">
                <div style="font-size: 16px; font-weight: 900; color: #0f172a;">Fluid Mesh UI</div>
                <div style="font-size: 12px; color: #64748b;">Drag nodes on canvas to blend</div>
            </div>
        </div>

        <!-- 4 Node Color Controls -->
        <div class="mggPointsGrid">
            <div class="mggPointCard">
                <input type="color" id="mggPicker0" class="mggPicker" value="#F43F5E">
                <input type="text" id="mggInput0" class="mggInput" value="#F43F5E" maxlength="7">
            </div>
            <div class="mggPointCard">
                <input type="color" id="mggPicker1" class="mggPicker" value="#8B5CF6">
                <input type="text" id="mggInput1" class="mggInput" value="#8B5CF6" maxlength="7">
            </div>
            <div class="mggPointCard">
                <input type="color" id="mggPicker2" class="mggPicker" value="#0EA5E9">
                <input type="text" id="mggInput2" class="mggInput" value="#0EA5E9" maxlength="7">
            </div>
            <div class="mggPointCard">
                <input type="color" id="mggPicker3" class="mggPicker" value="#F59E0B">
                <input type="text" id="mggInput3" class="mggInput" value="#F59E0B" maxlength="7">
            </div>
        </div>

        <!-- Actions Bar -->
        <div class="mggActionsBar">
            <div style="display: flex; gap: 10px; align-items: center;">
                <span style="font-size: 12px; font-weight: 800; color: #475569;">Base Color:</span>
                <input type="color" id="mggBasePicker" class="mggPicker" value="#FFCCD5" style="width: 32px; height: 30px;">
            </div>

            <button type="button" class="btn btn-sm btn-light" id="mggRandomBtn" style="font-weight: 800; border: 1px solid #cbd5e1; border-radius: 8px;">
                <i class="fas fa-arrows-rotate"></i> Randomize Mesh
            </button>
        </div>

        <!-- CSS Code Export Box -->
        <div class="mggCodeBox">
            <div class="mggCodeText" id="mggCodeText">background-color: #FFCCD5; background-image: radial-gradient(at 20% 20%, #F43F5E 0px, transparent 50%), ...;</div>
            <button type="button" class="mggCopyBtn" id="mggCopyBtn"><i class="fas fa-copy"></i> Copy CSS</button>
        </div>

        <!-- Curated Aesthetic Mesh Presets -->
        <div class="mggSectionTitle">Curated Mesh Presets</div>
        <div class="mggPresetsGrid">
            <div class="mggPresetPill" style="background: radial-gradient(circle at 20% 20%, #FF9A8B 0%, transparent 60%), radial-gradient(circle at 80% 80%, #FF6A88 0%, #FF99AC 100%);" onclick="loadMeshPreset('#FFCCD5', ['#FF6B6B', '#FF8E53', '#FFA07A', '#FFB6C1'])">Peach Sorbet</div>
            <div class="mggPresetPill" style="background: radial-gradient(circle at 20% 20%, #667EEA 0%, transparent 60%), radial-gradient(circle at 80% 80%, #764BA2 0%, #6B8DD6 100%);" onclick="loadMeshPreset('#D4E0FC', ['#4338CA', '#6366F1', '#8B5CF6', '#3B82F6'])">Cyber Indigo</div>
            <div class="mggPresetPill" style="background: radial-gradient(circle at 20% 20%, #0BA360 0%, transparent 60%), radial-gradient(circle at 80% 80%, #3CBA92 0%, #20BF6B 100%);" onclick="loadMeshPreset('#C7F9CC', ['#059669', '#10B981', '#34D399', '#0284C7'])">Aurora Forest</div>
            <div class="mggPresetPill" style="background: radial-gradient(circle at 20% 20%, #F857A6 0%, transparent 60%), radial-gradient(circle at 80% 80%, #FF5858 0%, #FA709A 100%);" onclick="loadMeshPreset('#FFE3EC', ['#EC4899', '#F43F5E', '#FB7185', '#E11D48'])">Neon Sunset</div>
        </div>

        <div class="mggGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #db2777;"></i> How CSS Mesh Gradients Work</h4>
            <ul class="mggGuideList">
                <li><strong>Multiple Radial Layers:</strong> Pure CSS mesh gradients are constructed by layering multiple overlapping <code>radial-gradient(at X% Y%, color 0px, transparent 50%)</code> statements over a solid base color canvas.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const stage = document.getElementById('mggStage');
    const basePicker = document.getElementById('mggBasePicker');
    const codeText = document.getElementById('mggCodeText');
    const copyBtn = document.getElementById('mggCopyBtn');
    const randomBtn = document.getElementById('mggRandomBtn');

    let baseColor = '#FFCCD5';
    let nodes = [
        { x: 20, y: 20, color: '#F43F5E', el: document.getElementById('handle0'), p: document.getElementById('mggPicker0'), i: document.getElementById('mggInput0') },
        { x: 80, y: 25, color: '#8B5CF6', el: document.getElementById('handle1'), p: document.getElementById('mggPicker1'), i: document.getElementById('mggInput1') },
        { x: 25, y: 80, color: '#0EA5E9', el: document.getElementById('handle2'), p: document.getElementById('mggPicker2'), i: document.getElementById('mggInput2') },
        { x: 75, y: 75, color: '#F59E0B', el: document.getElementById('handle3'), p: document.getElementById('mggPicker3'), i: document.getElementById('mggInput3') }
    ];

    let activeNode = null;

    function render() {
        const radials = nodes.map(n => `radial-gradient(at ${n.x}% ${n.y}%, ${n.color} 0px, transparent 55%)`).join(',\n    ');
        stage.style.backgroundColor = baseColor;
        stage.style.backgroundImage = radials;

        nodes.forEach(n => {
            n.el.style.left = `${n.x}%`;
            n.el.style.top = `${n.y}%`;
            n.el.style.backgroundColor = n.color;
        });

        codeText.textContent = `background-color: ${baseColor};\nbackground-image:\n    ${radials};`;
    }

    nodes.forEach(n => {
        n.p.addEventListener('input', () => { n.i.value = n.p.value.toUpperCase(); n.color = n.p.value.toUpperCase(); render(); });
        n.i.addEventListener('input', () => { if (/^#[0-9A-Fa-f]{6}$/.test(n.i.value)) { n.p.value = n.i.value; n.color = n.i.value.toUpperCase(); render(); } });

        n.el.addEventListener('mousedown', (e) => {
            e.preventDefault();
            activeNode = n;
        });
        n.el.addEventListener('touchstart', (e) => {
            activeNode = n;
        }, { passive: true });
    });

    function moveNode(clientX, clientY) {
        if (!activeNode) return;
        const rect = stage.getBoundingClientRect();
        let posX = Math.round(((clientX - rect.left) / rect.width) * 100);
        let posY = Math.round(((clientY - rect.top) / rect.height) * 100);

        activeNode.x = Math.max(0, Math.min(100, posX));
        activeNode.y = Math.max(0, Math.min(100, posY));
        render();
    }

    window.addEventListener('mousemove', (e) => {
        if (activeNode) moveNode(e.clientX, e.clientY);
    });
    window.addEventListener('touchmove', (e) => {
        if (activeNode && e.touches.length > 0) moveNode(e.touches[0].clientX, e.touches[0].clientY);
    });

    window.addEventListener('mouseup', () => { activeNode = null; });
    window.addEventListener('touchend', () => { activeNode = null; });

    basePicker.addEventListener('input', () => {
        baseColor = basePicker.value.toUpperCase();
        render();
    });

    window.loadMeshPreset = function(base, cols) {
        baseColor = basePicker.value = base;
        cols.forEach((c, idx) => {
            if (nodes[idx]) {
                nodes[idx].color = nodes[idx].i.value = nodes[idx].p.value = c;
            }
        });
        render();
    };

    randomBtn.addEventListener('click', function() {
        function randHex() {
            return "#" + Math.floor(Math.random()*16777215).toString(16).padStart(6, '0').toUpperCase();
        }
        baseColor = basePicker.value = randHex();
        nodes.forEach(n => {
            n.x = Math.floor(Math.random() * 80) + 10;
            n.y = Math.floor(Math.random() * 80) + 10;
            n.color = n.i.value = n.p.value = randHex();
        });
        render();
    });

    copyBtn.addEventListener('click', function() {
        navigator.clipboard.writeText(codeText.textContent).then(() => {
            alert('Copied CSS Mesh Gradient declaration to clipboard!');
        });
    });

    render();
});
</script>
@endsection
