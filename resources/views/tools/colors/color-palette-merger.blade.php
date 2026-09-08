@extends('layouts.app', ['title' => 'Color Palette Merger - Combine & Blend Two Color Palettes', 'platforms' => $platforms])

@section('content')
<style>
    .cpmWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .cpmHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .cpmBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.15) 0%, rgba(59, 130, 246, 0.15) 100%);
        color: #059669;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .cpmTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .cpmSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .cpmCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dual Palette Inputs Grid */
    .cpmInputGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .cpmInputGrid { grid-template-columns: 1fr; }
    }
    .cpmInputPanel {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 18px;
    }
    .cpmInputPanelTitle {
        font-size: 13px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .cpmChipsList {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 12px;
    }
    .cpmChip {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        border: 1px solid rgba(0,0,0,0.1);
        cursor: pointer;
    }

    /* Merge Settings Bar */
    .cpmSettingsBar {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        align-items: center;
        background: #f1f5f9;
        border-radius: 16px;
        padding: 16px 20px;
        margin-bottom: 24px;
    }
    .cpmSelect {
        padding: 8px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 800;
        color: #0f172a;
        outline: none;
        cursor: pointer;
    }

    /* Merged Result Palette */
    .cpmSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .cpmResultGrid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .cpmResultCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 12px;
        display: flex;
        flex-direction: column;
        align-items: center;
        cursor: pointer;
        transition: transform 0.15s;
    }
    .cpmResultCard:hover {
        transform: translateY(-2px);
        background: #ffffff;
        border-color: #cbd5e1;
    }
    .cpmResultChip {
        width: 100%;
        height: 54px;
        border-radius: 8px;
        margin-bottom: 8px;
        border: 1px solid rgba(0,0,0,0.06);
    }
    .cpmResultHex {
        font-size: 13px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
    }

    /* Continuous Merged Gradient */
    .cpmGradientBar {
        height: 36px;
        border-radius: 12px;
        border: 1px solid rgba(0,0,0,0.08);
        margin-bottom: 24px;
    }

    /* Multi-Tab Code Export */
    .cpmTabsNav {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 12px;
    }
    .cpmTabBtn {
        padding: 6px 16px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        font-size: 12px;
        font-weight: 800;
        color: #64748b;
        cursor: pointer;
        transition: all 0.15s;
    }
    .cpmTabBtn.active {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }
    .cpmCodeBox {
        background: #0f172a;
        border-radius: 14px;
        padding: 18px 20px;
        position: relative;
        margin-bottom: 24px;
    }
    .cpmCodeText {
        color: #6ee7b7;
        font-family: monospace;
        font-size: 12.5px;
        font-weight: 700;
        white-space: pre-wrap;
        word-break: break-all;
        margin: 0;
        max-height: 280px;
        overflow-y: auto;
    }
    .cpmCopyBtn {
        position: absolute;
        top: 14px;
        right: 14px;
        background: #6ee7b7;
        color: #0f172a;
        border: none;
        border-radius: 8px;
        padding: 6px 14px;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: opacity 0.15s;
    }
    .cpmCopyBtn:hover { opacity: 0.9; }

    .cpmGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .cpmGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="cpmWrap">
    <div class="cpmHeader">
        <div class="cpmBadge"><i class="fas fa-object-group"></i> Multi-Palette Fusion Engine</div>
        <h1 class="cpmTitle">Color Palette Merger</h1>
        <p class="cpmSub">Combine two distinct color schemes into a harmonious unified palette using color interpolation, interleaving, or gradient ramp fusion.</p>
    </div>

    <div class="cpmCard">
        <!-- Dual Palettes Input -->
        <div class="cpmInputGrid">
            <!-- Palette A -->
            <div class="cpmInputPanel">
                <div class="cpmInputPanelTitle">
                    <span>Palette A (Primary Theme)</span>
                    <button type="button" class="btn btn-sm btn-light" id="cpmRandABtn" style="font-size: 11px; font-weight: 800; border: 1px solid #cbd5e1; border-radius: 6px;">Random</button>
                </div>
                <div class="cpmChipsList" id="cpmChipsA"></div>
                <input type="text" id="cpmInputA" class="form-control" style="font-size: 13px; font-family: monospace; font-weight: 700;" value="#4F46E5, #3B82F6, #06B6D4">
            </div>

            <!-- Palette B -->
            <div class="cpmInputPanel">
                <div class="cpmInputPanelTitle">
                    <span>Palette B (Secondary / Accent)</span>
                    <button type="button" class="btn btn-sm btn-light" id="cpmRandBBtn" style="font-size: 11px; font-weight: 800; border: 1px solid #cbd5e1; border-radius: 6px;">Random</button>
                </div>
                <div class="cpmChipsList" id="cpmChipsB"></div>
                <input type="text" id="cpmInputB" class="form-control" style="font-size: 13px; font-family: monospace; font-weight: 700;" value="#EC4899, #F59E0B, #10B981">
            </div>
        </div>

        <!-- Merge Strategy Settings Bar -->
        <div class="cpmSettingsBar">
            <span style="font-size: 12px; font-weight: 800; color: #475569; text-transform: uppercase;">Merge Algorithm:</span>
            <select id="cpmModeSelect" class="cpmSelect">
                <option value="blend" selected>Color Interpolation (Pairwise RGB Blending)</option>
                <option value="interleave">Interleave (Alternate A and B)</option>
                <option value="concat">Concatenate & Deduplicate (Combined Full Swatch)</option>
                <option value="ramp">Gradient Ramp Flow (Dominant Transition Steps)</option>
            </select>
        </div>

        <!-- Continuous Merged Gradient -->
        <div class="cpmSectionTitle">Merged Gradient Flow</div>
        <div class="cpmGradientBar" id="cpmGradientBar"></div>

        <!-- Merged Palette Result Swatches -->
        <div class="cpmSectionTitle">Merged Palette Swatches (<span id="cpmResultCount">0</span>)</div>
        <div class="cpmResultGrid" id="cpmResultGrid"></div>

        <!-- Multi-Tab Code Export -->
        <div class="cpmSectionTitle">Merged Palette Code Exports</div>
        <div class="cpmTabsNav">
            <button type="button" class="cpmTabBtn active" data-tab="hex">HEX List</button>
            <button type="button" class="cpmTabBtn" data-tab="css">CSS Variables</button>
            <button type="button" class="cpmTabBtn" data-tab="tailwind">Tailwind Config</button>
            <button type="button" class="cpmTabBtn" data-tab="json">JSON Array</button>
        </div>

        <!-- Code Display Box -->
        <div class="cpmCodeBox">
            <pre class="cpmCodeText" id="cpmCodeText">// Merged Output</pre>
            <button type="button" class="cpmCopyBtn" id="cpmCopyBtn"><i class="fas fa-copy"></i> Copy Code</button>
        </div>

        <div class="cpmGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-info-circle" style="color: #059669;"></i> Merge Modes Explained</h4>
            <ul class="cpmGuideList">
                <li><strong>Color Interpolation:</strong> Computes the perceptual mathematical midpoint between matching indices in Palette A and Palette B.</li>
                <li><strong>Interleave:</strong> Alternates colors one-by-one ($A_1, B_1, A_2, B_2...$) to weave contrasting accents evenly into a base brand theme.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let paletteA = ['#4F46E5', '#3B82F6', '#06B6D4'];
    let paletteB = ['#EC4899', '#F59E0B', '#10B981'];
    let mergedResult = [];

    const inputA = document.getElementById('cpmInputA');
    const inputB = document.getElementById('cpmInputB');
    const chipsA = document.getElementById('cpmChipsA');
    const chipsB = document.getElementById('cpmChipsB');
    const randABtn = document.getElementById('cpmRandABtn');
    const randBBtn = document.getElementById('cpmRandBBtn');

    const modeSelect = document.getElementById('cpmModeSelect');
    const gradientBar = document.getElementById('cpmGradientBar');
    const resultGrid = document.getElementById('cpmResultGrid');
    const resultCount = document.getElementById('cpmResultCount');

    const tabBtns = document.querySelectorAll('.cpmTabBtn');
    const codeText = document.getElementById('cpmCodeText');
    const copyBtn = document.getElementById('cpmCopyBtn');

    let currentTab = 'hex';

    function hexToRgb(hex) {
        let clean = hex.replace('#', '').trim();
        if (clean.length === 3) clean = clean.split('').map(x => x+x).join('');
        if (clean.length !== 6) return { r: 0, g: 0, b: 0 };
        return {
            r: parseInt(clean.substring(0, 2), 16),
            g: parseInt(clean.substring(2, 4), 16),
            b: parseInt(clean.substring(4, 6), 16)
        };
    }

    function rgbToHex(r, g, b) {
        return '#' + [r, g, b].map(x => {
            const hex = Math.round(Math.max(0, Math.min(255, x))).toString(16);
            return hex.length === 1 ? '0' + hex : hex;
        }).join('').toUpperCase();
    }

    function blendColors(c1, c2, ratio = 0.5) {
        const rgb1 = hexToRgb(c1), rgb2 = hexToRgb(c2);
        return rgbToHex(
            rgb1.r + (rgb2.r - rgb1.r) * ratio,
            rgb1.g + (rgb2.g - rgb1.g) * ratio,
            rgb1.b + (rgb2.b - rgb1.b) * ratio
        );
    }

    function parsePalette(str) {
        return str.split(',')
            .map(s => s.trim().toUpperCase())
            .map(s => s.startsWith('#') ? s : '#' + s)
            .filter(s => /^#[0-9A-F]{6}$/i.test(s));
    }

    function computeMerge() {
        const mode = modeSelect.value;
        mergedResult = [];

        if (mode === 'blend') {
            const maxLen = Math.max(paletteA.length, paletteB.length);
            for (let i = 0; i < maxLen; i++) {
                const cA = paletteA[i % paletteA.length];
                const cB = paletteB[i % paletteB.length];
                mergedResult.push(blendColors(cA, cB, 0.5));
            }
        } else if (mode === 'interleave') {
            const maxLen = Math.max(paletteA.length, paletteB.length);
            for (let i = 0; i < maxLen; i++) {
                if (i < paletteA.length) mergedResult.push(paletteA[i]);
                if (i < paletteB.length) mergedResult.push(paletteB[i]);
            }
        } else if (mode === 'concat') {
            mergedResult = [...new Set([...paletteA, ...paletteB])];
        } else if (mode === 'ramp') {
            const steps = 7;
            for (let i = 0; i < steps; i++) {
                const ratio = i / (steps - 1);
                mergedResult.push(blendColors(paletteA[0], paletteB[paletteB.length - 1], ratio));
            }
        }
    }

    function renderChips(container, list) {
        container.innerHTML = '';
        list.forEach(hex => {
            const chip = document.createElement('div');
            chip.className = 'cpmChip';
            chip.style.backgroundColor = hex;
            container.appendChild(chip);
        });
    }

    function render() {
        computeMerge();
        renderChips(chipsA, paletteA);
        renderChips(chipsB, paletteB);

        resultCount.textContent = mergedResult.length;
        gradientBar.style.background = `linear-gradient(to right, ${mergedResult.join(', ')})`;

        resultGrid.innerHTML = '';
        mergedResult.forEach(hex => {
            const card = document.createElement('div');
            card.className = 'cpmResultCard';
            card.innerHTML = `
                <div class="cpmResultChip" style="background-color: ${hex};"></div>
                <div class="cpmResultHex">${hex}</div>
            `;
            card.onclick = () => {
                navigator.clipboard.writeText(hex).then(() => alert('Copied ' + hex));
            };
            resultGrid.appendChild(card);
        });

        // Code Output
        if (currentTab === 'hex') {
            codeText.textContent = mergedResult.join(', ');
        } else if (currentTab === 'css') {
            const lines = mergedResult.map((c, i) => `  --merged-color-${i + 1}: ${c};`).join('\n');
            codeText.textContent = `:root {\n${lines}\n}`;
        } else if (currentTab === 'tailwind') {
            const lines = mergedResult.map((c, i) => `        'merged-${i + 1}': '${c}',`).join('\n');
            codeText.textContent = `// tailwind.config.js\nmodule.exports = {\n  theme: {\n    extend: {\n      colors: {\n${lines}\n      }\n    }\n  }\n};`;
        } else if (currentTab === 'json') {
            codeText.textContent = JSON.stringify(mergedResult, null, 2);
        }
    }

    inputA.addEventListener('input', function() {
        const parsed = parsePalette(this.value);
        if (parsed.length > 0) {
            paletteA = parsed;
            render();
        }
    });

    inputB.addEventListener('input', function() {
        const parsed = parsePalette(this.value);
        if (parsed.length > 0) {
            paletteB = parsed;
            render();
        }
    });

    modeSelect.addEventListener('change', render);

    randABtn.addEventListener('click', function() {
        paletteA = [
            '#' + Math.floor(Math.random()*16777215).toString(16).padStart(6, '0').toUpperCase(),
            '#' + Math.floor(Math.random()*16777215).toString(16).padStart(6, '0').toUpperCase(),
            '#' + Math.floor(Math.random()*16777215).toString(16).padStart(6, '0').toUpperCase()
        ];
        inputA.value = paletteA.join(', ');
        render();
    });

    randBBtn.addEventListener('click', function() {
        paletteB = [
            '#' + Math.floor(Math.random()*16777215).toString(16).padStart(6, '0').toUpperCase(),
            '#' + Math.floor(Math.random()*16777215).toString(16).padStart(6, '0').toUpperCase(),
            '#' + Math.floor(Math.random()*16777215).toString(16).padStart(6, '0').toUpperCase()
        ];
        inputB.value = paletteB.join(', ');
        render();
    });

    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            tabBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentTab = this.dataset.tab;
            render();
        });
    });

    copyBtn.addEventListener('click', function() {
        navigator.clipboard.writeText(codeText.textContent).then(() => {
            alert('Copied merged palette code to clipboard!');
        });
    });

    render();
});
</script>
@endsection
