@extends('layouts.app', ['title' => 'Background Gradient Generator - Fullscreen CSS Hero & UI Backgrounds', 'platforms' => $platforms])

@section('content')
<style>
    .bggWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .bggHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .bggBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.15) 0%, rgba(236, 72, 153, 0.15) 100%);
        color: #6366f1;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .bggTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .bggSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .bggCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Hero Background Canvas */
    .bggHeroCanvas {
        height: 250px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 10px 35px rgba(0,0,0,0.12);
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
        transition: background 0.15s;
    }
    .bggFullscreenTrigger {
        position: absolute;
        top: 14px;
        right: 14px;
        background: rgba(15, 23, 42, 0.7);
        backdrop-filter: blur(8px);
        color: #ffffff;
        border: none;
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: background 0.15s;
    }
    .bggFullscreenTrigger:hover { background: rgba(15, 23, 42, 0.9); }

    .bggHeroMockupCard {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        padding: 22px 32px;
        border-radius: 18px;
        box-shadow: 0 12px 36px rgba(0,0,0,0.15);
        text-align: center;
        border: 1px solid rgba(255,255,255,0.4);
    }

    /* Controls Bar: Type, Angle, Repeating */
    .bggControlsBar {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        align-items: center;
        justify-content: space-between;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 16px 20px;
        margin-bottom: 24px;
    }
    .bggTypeGroup {
        display: flex;
        gap: 8px;
    }
    .bggTypeBtn {
        padding: 6px 14px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        font-size: 12.5px;
        font-weight: 800;
        color: #475569;
        cursor: pointer;
        transition: all 0.15s;
    }
    .bggTypeBtn.active {
        background: #6366f1;
        color: #ffffff;
        border-color: #6366f1;
    }

    .bggAngleBox {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .bggAngleSlider {
        width: 130px;
        accent-color: #6366f1;
        cursor: pointer;
    }

    /* Color Stops List */
    .bggSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .bggStopsList {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 24px;
    }
    .bggStopRow {
        display: flex;
        gap: 12px;
        align-items: center;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 16px;
    }
    .bggPicker {
        width: 40px;
        height: 36px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .bggInput {
        width: 110px;
        padding: 6px 10px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 13.5px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
        outline: none;
    }
    .bggPosSlider {
        flex: 1;
        accent-color: #6366f1;
        cursor: pointer;
    }
    .bggPosVal {
        width: 45px;
        font-size: 12.5px;
        font-weight: 800;
        font-family: monospace;
        color: #475569;
        text-align: right;
    }
    .bggDelBtn {
        background: none;
        border: none;
        color: #ef4444;
        font-size: 15px;
        cursor: pointer;
        padding: 4px;
    }
    .bggDelBtn:disabled { opacity: 0.3; cursor: not-allowed; }

    /* CSS Code Export Box */
    .bggCodeBox {
        background: #0f172a;
        border-radius: 14px;
        padding: 16px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 28px;
    }
    .bggCodeText {
        color: #a5b4fc;
        font-family: monospace;
        font-size: 13.5px;
        font-weight: 700;
        word-break: break-all;
    }
    .bggCopyBtn {
        background: #a5b4fc;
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
    .bggCopyBtn:hover { opacity: 0.9; }

    /* Presets Grid */
    .bggPresetsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 12px;
    }
    .bggPresetPill {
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
    .bggPresetPill:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.15);
    }

    /* Fullscreen Overlay Modal */
    .bggFullscreenModal {
        display: none;
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        z-index: 99999;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .bggCloseFsBtn {
        position: absolute;
        top: 24px;
        right: 24px;
        background: rgba(15, 23, 42, 0.85);
        color: #ffffff;
        border: none;
        border-radius: 99px;
        padding: 10px 20px;
        font-weight: 800;
        cursor: pointer;
        box-shadow: 0 4px 16px rgba(0,0,0,0.3);
    }

    .bggGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .bggGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="bggWrap">
    <div class="bggHeader">
        <div class="bggBadge"><i class="fas fa-image"></i> Fullscreen Backgrounds & CSS Hero Generator</div>
        <h1 class="bggTitle">Background Gradient Generator</h1>
        <p class="bggSub">Generate linear, radial, and conic background gradients with multi-stop color positioning, full-viewport fullscreen testing, and instant CSS export.</p>
    </div>

    <div class="bggCard">
        <!-- Hero Background Canvas -->
        <div class="bggHeroCanvas" id="bggHeroCanvas">
            <button type="button" class="bggFullscreenTrigger" id="bggFsTrigger">
                <i class="fas fa-expand"></i> Fullscreen Preview
            </button>
            <div class="bggHeroMockupCard">
                <h2 style="font-size: 22px; font-weight: 900; margin: 0 0 6px; color: #0f172a;">Hero Section Headline</h2>
                <p style="font-size: 13px; color: #64748b; margin: 0;">Perfect backdrop contrast for landing pages and app interfaces.</p>
            </div>
        </div>

        <!-- Controls Bar -->
        <div class="bggControlsBar">
            <div class="bggTypeGroup">
                <button type="button" class="bggTypeBtn active" data-type="linear" id="btnLinear">Linear</button>
                <button type="button" class="bggTypeBtn" data-type="radial" id="btnRadial">Radial</button>
                <button type="button" class="bggTypeBtn" data-type="conic" id="btnConic">Conic</button>
            </div>

            <div class="bggAngleBox" id="angleBox">
                <span style="font-size: 12px; font-weight: 800; color: #475569;">Angle:</span>
                <input type="range" id="bggAngle" class="bggAngleSlider" min="0" max="360" value="135">
                <span id="bggAngleVal" style="font-size: 13px; font-weight: 800; font-family: monospace; width: 40px;">135°</span>
            </div>

            <button type="button" class="btn btn-sm btn-light" id="bggAddStopBtn" style="font-weight: 800; border: 1px solid #cbd5e1; border-radius: 8px;">
                <i class="fas fa-plus"></i> Add Color Stop
            </button>
        </div>

        <!-- Color Stops List -->
        <div class="bggSectionTitle">Background Color Stops</div>
        <div class="bggStopsList" id="bggStopsList">
            <!-- Rendered by JS -->
        </div>

        <!-- CSS Code Export Box -->
        <div class="bggCodeBox">
            <div class="bggCodeText" id="bggCodeText">background: linear-gradient(135deg, #6366F1 0%, #A855F7 50%, #EC4899 100%);</div>
            <button type="button" class="bggCopyBtn" id="bggCopyBtn"><i class="fas fa-copy"></i> Copy CSS</button>
        </div>

        <!-- Curated Landing Page Presets -->
        <div class="bggSectionTitle">Curated Landing Page Presets</div>
        <div class="bggPresetsGrid">
            <div class="bggPresetPill" style="background: linear-gradient(135deg, #667EEA 0%, #764BA2 100%);" onclick="loadBgPreset(['#667EEA', '#764BA2'])">Deep SaaS Indigo</div>
            <div class="bggPresetPill" style="background: linear-gradient(135deg, #2E0854 0%, #180B22 100%);" onclick="loadBgPreset(['#2E0854', '#180B22'])">Obsidian Cyber</div>
            <div class="bggPresetPill" style="background: linear-gradient(135deg, #FF9A8B 0%, #FF6A88 50%, #FF99AC 100%);" onclick="loadBgPreset(['#FF9A8B', '#FF6A88', '#FF99AC'])">Soft Coral</div>
            <div class="bggPresetPill" style="background: linear-gradient(135deg, #0F2027 0%, #203A43 50%, #2C5364 100%);" onclick="loadBgPreset(['#0F2027', '#203A43', '#2C5364'])">Dark Titanium</div>
            <div class="bggPresetPill" style="background: linear-gradient(135deg, #FA709A 0%, #FEE140 100%);" onclick="loadBgPreset(['#FA709A', '#FEE140'])">Warm Sunset</div>
            <div class="bggPresetPill" style="background: linear-gradient(135deg, #43E97B 0%, #38F9D7 100%);" onclick="loadBgPreset(['#43E97B', '#38F9D7'])">Spring Mint</div>
        </div>

        <div class="bggGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #6366f1;"></i> Best Practices for UI Background Gradients</h4>
            <ul class="bggGuideList">
                <li><strong>Hero Sections:</strong> Diagonal gradients ($135^\circ$) create natural eye-flow towards call-to-action buttons in the bottom-right quadrant.</li>
                <li><strong>Radial Spotlight:</strong> Creates a localized halo effect behind centralized product screenshots or title headers.</li>
            </ul>
        </div>
    </div>
</div>

<!-- Fullscreen Preview Modal -->
<div class="bggFullscreenModal" id="bggFullscreenModal">
    <button type="button" class="bggCloseFsBtn" id="bggCloseFsBtn">
        <i class="fas fa-xmark"></i> Exit Fullscreen
    </button>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const heroCanvas = document.getElementById('bggHeroCanvas');
    const btnLinear = document.getElementById('btnLinear');
    const btnRadial = document.getElementById('btnRadial');
    const btnConic = document.getElementById('btnConic');
    const angleBox = document.getElementById('angleBox');
    const angleSlider = document.getElementById('bggAngle');
    const angleVal = document.getElementById('bggAngleVal');
    const stopsList = document.getElementById('bggStopsList');
    const addStopBtn = document.getElementById('bggAddStopBtn');
    const codeText = document.getElementById('bggCodeText');
    const copyBtn = document.getElementById('bggCopyBtn');

    const fsTrigger = document.getElementById('bggFsTrigger');
    const fsModal = document.getElementById('bggFullscreenModal');
    const closeFsBtn = document.getElementById('bggCloseFsBtn');

    let gradientType = 'linear';
    let angle = 135;
    let stops = [
        { color: '#6366F1', pos: 0 },
        { color: '#A855F7', pos: 50 },
        { color: '#EC4899', pos: 100 }
    ];

    function render() {
        const stopsStr = stops.map(s => `${s.color} ${s.pos}%`).join(', ');
        let gradCss = '';

        if (gradientType === 'linear') {
            gradCss = `linear-gradient(${angle}deg, ${stopsStr})`;
        } else if (gradientType === 'radial') {
            gradCss = `radial-gradient(circle at center, ${stopsStr})`;
        } else if (gradientType === 'conic') {
            gradCss = `conic-gradient(from ${angle}deg at 50% 50%, ${stopsStr})`;
        }

        heroCanvas.style.background = gradCss;
        fsModal.style.background = gradCss;
        codeText.textContent = `background: ${gradCss};`;

        // Render Stops
        stopsList.innerHTML = '';
        stops.forEach((s, idx) => {
            const row = document.createElement('div');
            row.className = 'bggStopRow';
            row.innerHTML = `
                <input type="color" class="bggPicker" value="${s.color}">
                <input type="text" class="bggInput" value="${s.color}" maxlength="7">
                <input type="range" class="bggPosSlider" min="0" max="100" value="${s.pos}">
                <div class="bggPosVal">${s.pos}%</div>
                <button type="button" class="bggDelBtn" ${stops.length <= 2 ? 'disabled' : ''} title="Remove Stop">
                    <i class="fas fa-trash"></i>
                </button>
            `;

            const p = row.querySelector('.bggPicker');
            const txt = row.querySelector('.bggInput');
            const rng = row.querySelector('.bggPosSlider');
            const del = row.querySelector('.bggDelBtn');

            p.addEventListener('input', function() { txt.value = this.value.toUpperCase(); s.color = this.value.toUpperCase(); render(); });
            txt.addEventListener('input', function() { if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) { p.value = this.value; s.color = this.value.toUpperCase(); render(); } });
            rng.addEventListener('input', function() { s.pos = parseInt(this.value); render(); });
            del.addEventListener('click', function() {
                if (stops.length > 2) {
                    stops.splice(idx, 1);
                    render();
                }
            });

            stopsList.appendChild(row);
        });
    }

    window.loadBgPreset = function(presetColors) {
        stops = presetColors.map((c, i) => ({
            color: c,
            pos: Math.round((i / (presetColors.length - 1)) * 100)
        }));
        render();
    };

    btnLinear.addEventListener('click', function() {
        gradientType = 'linear';
        btnLinear.classList.add('active'); btnRadial.classList.remove('active'); btnConic.classList.remove('active');
        angleBox.style.display = 'flex';
        render();
    });

    btnRadial.addEventListener('click', function() {
        gradientType = 'radial';
        btnRadial.classList.add('active'); btnLinear.classList.remove('active'); btnConic.classList.remove('active');
        angleBox.style.display = 'none';
        render();
    });

    btnConic.addEventListener('click', function() {
        gradientType = 'conic';
        btnConic.classList.add('active'); btnLinear.classList.remove('active'); btnRadial.classList.remove('active');
        angleBox.style.display = 'flex';
        render();
    });

    angleSlider.addEventListener('input', function() {
        angle = parseInt(this.value);
        angleVal.textContent = `${angle}°`;
        render();
    });

    addStopBtn.addEventListener('click', function() {
        if (stops.length < 6) {
            stops.push({ color: '#0EA5E9', pos: 80 });
            stops.sort((a, b) => a.pos - b.pos);
            render();
        }
    });

    fsTrigger.addEventListener('click', () => { fsModal.style.display = 'flex'; });
    closeFsBtn.addEventListener('click', () => { fsModal.style.display = 'none'; });

    copyBtn.addEventListener('click', function() {
        navigator.clipboard.writeText(codeText.textContent).then(() => {
            alert('Copied CSS background gradient to clipboard!');
        });
    });

    render();
});
</script>
@endsection
