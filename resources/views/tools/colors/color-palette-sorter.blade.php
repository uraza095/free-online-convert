@extends('layouts.app', ['title' => 'Color Palette Sorter - Sort Colors by Hue, Luminance & Saturation', 'platforms' => $platforms])

@section('content')
<style>
    .cpsWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .cpsHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .cpsBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.15) 0%, rgba(236, 72, 153, 0.15) 100%);
        color: #4f46e5;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .cpsTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .cpsSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .cpsCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Controls Bar */
    .cpsControlsBar {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: center;
        justify-content: space-between;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 16px 20px;
        margin-bottom: 24px;
    }
    .cpsSortSelect {
        padding: 8px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 800;
        color: #0f172a;
        outline: none;
        cursor: pointer;
    }

    /* Continuous Gradient Flow Bar */
    .cpsGradientBar {
        height: 36px;
        border-radius: 12px;
        border: 1px solid rgba(0,0,0,0.08);
        margin-bottom: 24px;
        box-shadow: inset 0 2px 6px rgba(0,0,0,0.06);
    }

    /* Color Swatches Grid */
    .cpsSwatchesGrid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
        gap: 14px;
        margin-bottom: 28px;
    }
    .cpsSwatchCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 12px;
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        transition: transform 0.15s;
    }
    .cpsSwatchCard:hover {
        transform: translateY(-2px);
        border-color: #cbd5e1;
        background: #ffffff;
    }
    .cpsColorChip {
        width: 100%;
        height: 60px;
        border-radius: 10px;
        margin-bottom: 10px;
        border: 1px solid rgba(0,0,0,0.06);
        cursor: pointer;
    }
    .cpsHexText {
        font-size: 13px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .cpsMetricText {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
    }
    .cpsRemoveBtn {
        position: absolute;
        top: 6px;
        right: 6px;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: rgba(0,0,0,0.5);
        color: #ffffff;
        border: none;
        font-size: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        opacity: 0;
        transition: opacity 0.15s;
    }
    .cpsSwatchCard:hover .cpsRemoveBtn { opacity: 1; }

    /* Add Color Input Bar */
    .cpsAddBar {
        display: flex;
        gap: 10px;
        align-items: center;
        margin-bottom: 28px;
    }
    .cpsAddInput {
        padding: 8px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
        width: 140px;
        outline: none;
    }

    /* Multi-Tab Code Export */
    .cpsSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .cpsTabsNav {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 12px;
    }
    .cpsTabBtn {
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
    .cpsTabBtn.active {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }
    .cpsCodeBox {
        background: #0f172a;
        border-radius: 14px;
        padding: 18px 20px;
        position: relative;
        margin-bottom: 24px;
    }
    .cpsCodeText {
        color: #f472b6;
        font-family: monospace;
        font-size: 12.5px;
        font-weight: 700;
        white-space: pre-wrap;
        word-break: break-all;
        margin: 0;
        max-height: 280px;
        overflow-y: auto;
    }
    .cpsCopyBtn {
        position: absolute;
        top: 14px;
        right: 14px;
        background: #f472b6;
        color: #0f172a;
        border: none;
        border-radius: 8px;
        padding: 6px 14px;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: opacity 0.15s;
    }
    .cpsCopyBtn:hover { opacity: 0.9; }

    .cpsGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .cpsGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="cpsWrap">
    <div class="cpsHeader">
        <div class="cpsBadge"><i class="fas fa-arrow-down-short-wide"></i> Palette Reordering & Harmonizer</div>
        <h1 class="cpsTitle">Color Palette Sorter</h1>
        <p class="cpsSub">Organize, sort, and sequence any list of colors by Hue rainbow spectrum, perceived luminance, saturation, or temperature.</p>
    </div>

    <div class="cpsCard">
        <!-- Controls Bar -->
        <div class="cpsControlsBar">
            <div style="display: flex; align-items: center; gap: 10px;">
                <span style="font-size: 12px; font-weight: 800; color: #64748b; text-transform: uppercase;">Sort Order:</span>
                <select id="cpsSortSelect" class="cpsSortSelect">
                    <option value="hue-asc" selected>Hue Spectrum (Rainbow 0° → 360°)</option>
                    <option value="hue-desc">Hue Spectrum (Reverse 360° → 0°)</option>
                    <option value="lum-asc">Luminance (Dark → Bright)</option>
                    <option value="lum-desc">Luminance (Bright → Dark)</option>
                    <option value="sat-desc">Saturation (Vibrant → Muted)</option>
                    <option value="sat-asc">Saturation (Muted → Vibrant)</option>
                    <option value="temp-desc">Warmth / Temp (Warm → Cool)</option>
                    <option value="temp-asc">Warmth / Temp (Cool → Warm)</option>
                </select>
            </div>

            <div style="display: flex; gap: 8px;">
                <button type="button" class="btn btn-sm btn-light" id="cpsShuffleBtn" style="font-weight: 800; font-size: 12px; border: 1px solid #cbd5e1; border-radius: 8px; cursor: pointer;">
                    <i class="fas fa-random"></i> Shuffle
                </button>
                <button type="button" class="btn btn-sm btn-light" id="cpsPresetBtn" style="font-weight: 800; font-size: 12px; border: 1px solid #cbd5e1; border-radius: 8px; cursor: pointer;">
                    Random Palette
                </button>
            </div>
        </div>

        <!-- Continuous Gradient Bar -->
        <div class="cpsSectionTitle">Continuous Color Flow</div>
        <div class="cpsGradientBar" id="cpsGradientBar"></div>

        <!-- Swatches Grid -->
        <div class="cpsSectionTitle">Sorted Colors (<span id="cpsCountLabel">0</span>)</div>
        <div class="cpsSwatchesGrid" id="cpsSwatchesGrid"></div>

        <!-- Add Color Input -->
        <div class="cpsAddBar">
            <input type="color" id="cpsNewPicker" style="width: 44px; height: 38px; border-radius: 8px; border: 1px solid #cbd5e1; cursor: pointer;" value="#6366F1">
            <input type="text" id="cpsNewInput" class="cpsAddInput" value="#6366F1" maxlength="7">
            <button type="button" class="btn btn-sm btn-primary" id="cpsAddBtn" style="background: #4f46e5; border-color: #4f46e5; font-weight: 800; font-size: 12.5px; border-radius: 8px; padding: 8px 16px; cursor: pointer;">
                <i class="fas fa-plus"></i> Add Color
            </button>
        </div>

        <!-- Multi-Tab Code Export -->
        <div class="cpsSectionTitle">Sorted Palette Code Exports</div>
        <div class="cpsTabsNav">
            <button type="button" class="cpsTabBtn active" data-tab="hex">HEX List</button>
            <button type="button" class="cpsTabBtn" data-tab="css-vars">CSS Variables</button>
            <button type="button" class="cpsTabBtn" data-tab="gradient">CSS Linear Gradient</button>
            <button type="button" class="cpsTabBtn" data-tab="json">JSON Array</button>
        </div>

        <!-- Code Display Box -->
        <div class="cpsCodeBox">
            <pre class="cpsCodeText" id="cpsCodeText">// Sorted Palette</pre>
            <button type="button" class="cpsCopyBtn" id="cpsCopyBtn"><i class="fas fa-copy"></i> Copy Code</button>
        </div>

        <div class="cpsGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-info-circle" style="color: #4f46e5;"></i> Sorting Dimensions</h4>
            <ul class="cpsGuideList">
                <li><strong>Hue Spectrum:</strong> Arranges colors across the $0^\circ \to 360^\circ$ color wheel in standard natural rainbow order (Red $\to$ Orange $\to$ Yellow $\to$ Green $\to$ Cyan $\to$ Blue $\to$ Violet).</li>
                <li><strong>Luminance:</strong> Uses perceptual photometric weighting ($0.2126R + 0.7152G + 0.0722B$) to sequence shades from darkest tone to lightest highlight.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let colors = ['#EF4444', '#F59E0B', '#10B981', '#3B82F6', '#6366F1', '#EC4899', '#8B5CF6', '#14B8A6'];

    const sortSelect = document.getElementById('cpsSortSelect');
    const shuffleBtn = document.getElementById('cpsShuffleBtn');
    const presetBtn = document.getElementById('cpsPresetBtn');
    const gradientBar = document.getElementById('cpsGradientBar');
    const swatchesGrid = document.getElementById('cpsSwatchesGrid');
    const countLabel = document.getElementById('cpsCountLabel');

    const newPicker = document.getElementById('cpsNewPicker');
    const newInput = document.getElementById('cpsNewInput');
    const addBtn = document.getElementById('cpsAddBtn');

    const tabBtns = document.querySelectorAll('.cpsTabBtn');
    const codeText = document.getElementById('cpsCodeText');
    const copyBtn = document.getElementById('cpsCopyBtn');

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

    function rgbToHsl(r, g, b) {
        r /= 255; g /= 255; b /= 255;
        const max = Math.max(r, g, b), min = Math.min(r, g, b);
        let h, s, l = (max + min) / 2;
        if (max === min) {
            h = s = 0;
        } else {
            const d = max - min;
            s = l > 0.5 ? d / (2 - max - min) : d / (max + min);
            switch (max) {
                case r: h = (g - b) / d + (g < b ? 6 : 0); break;
                case g: h = (b - r) / d + 2; break;
                case b: h = (r - g) / d + 4; break;
            }
            h /= 6;
        }
        return { h: Math.round(h * 360), s: Math.round(s * 100), l: Math.round(l * 100) };
    }

    function getLuminance(r, g, b) {
        return (0.2126 * r + 0.7152 * g + 0.0722 * b) / 255;
    }

    function getWarmth(r, g, b) {
        return r - b;
    }

    function sortColors() {
        const order = sortSelect.value;
        colors.sort((a, b) => {
            const rgbA = hexToRgb(a), rgbB = hexToRgb(b);
            const hslA = rgbToHsl(rgbA.r, rgbA.g, rgbA.b);
            const hslB = rgbToHsl(rgbB.r, rgbB.g, rgbB.b);
            const lumA = getLuminance(rgbA.r, rgbA.g, rgbA.b);
            const lumB = getLuminance(rgbB.r, rgbB.g, rgbB.b);
            const warmA = getWarmth(rgbA.r, rgbA.g, rgbA.b);
            const warmB = getWarmth(rgbB.r, rgbB.g, rgbB.b);

            switch (order) {
                case 'hue-asc': return hslA.h - hslB.h;
                case 'hue-desc': return hslB.h - hslA.h;
                case 'lum-asc': return lumA - lumB;
                case 'lum-desc': return lumB - lumA;
                case 'sat-desc': return hslB.s - hslA.s;
                case 'sat-asc': return hslA.s - hslB.s;
                case 'temp-desc': return warmB - warmA;
                case 'temp-asc': return warmA - warmB;
                default: return 0;
            }
        });
    }

    function render() {
        sortColors();
        countLabel.textContent = colors.length;

        // Gradient Bar
        gradientBar.style.background = `linear-gradient(to right, ${colors.join(', ')})`;

        // Swatches Grid
        swatchesGrid.innerHTML = '';
        colors.forEach((hex, idx) => {
            const rgb = hexToRgb(hex);
            const hsl = rgbToHsl(rgb.r, rgb.g, rgb.b);

            let metricInfo = `Hue: ${hsl.h}°`;
            if (sortSelect.value.startsWith('lum')) {
                metricInfo = `Lum: ${Math.round(getLuminance(rgb.r, rgb.g, rgb.b)*100)}%`;
            } else if (sortSelect.value.startsWith('sat')) {
                metricInfo = `Sat: ${hsl.s}%`;
            }

            const card = document.createElement('div');
            card.className = 'cpsSwatchCard';
            card.innerHTML = `
                <button type="button" class="cpsRemoveBtn" data-idx="${idx}">&times;</button>
                <div class="cpsColorChip" style="background-color: ${hex};" onclick="copyHex('${hex}')"></div>
                <div class="cpsHexText">${hex}</div>
                <div class="cpsMetricText">${metricInfo}</div>
            `;
            swatchesGrid.appendChild(card);
        });

        // Code Box
        if (currentTab === 'hex') {
            codeText.textContent = colors.join(', ');
        } else if (currentTab === 'css-vars') {
            const lines = colors.map((c, i) => `  --color-${i + 1}: ${c};`).join('\n');
            codeText.textContent = `:root {\n${lines}\n}`;
        } else if (currentTab === 'gradient') {
            codeText.textContent = `background: linear-gradient(90deg, ${colors.join(', ')});`;
        } else if (currentTab === 'json') {
            codeText.textContent = JSON.stringify(colors, null, 2);
        }
    }

    sortSelect.addEventListener('change', render);

    shuffleBtn.addEventListener('click', function() {
        colors.sort(() => Math.random() - 0.5);
        render();
    });

    presetBtn.addEventListener('click', function() {
        colors = [];
        const count = 6 + Math.floor(Math.random() * 4);
        for (let i = 0; i < count; i++) {
            colors.push('#' + Math.floor(Math.random()*16777215).toString(16).padStart(6, '0').toUpperCase());
        }
        render();
    });

    newPicker.addEventListener('input', function() {
        newInput.value = this.value.toUpperCase();
    });

    addBtn.addEventListener('click', function() {
        let hex = newInput.value.trim().toUpperCase();
        if (!hex.startsWith('#')) hex = '#' + hex;
        if (/^#[0-9A-Fa-f]{6}$/.test(hex)) {
            colors.push(hex);
            render();
        }
    });

    swatchesGrid.addEventListener('click', function(e) {
        if (e.target.classList.contains('cpsRemoveBtn')) {
            const idx = parseInt(e.target.dataset.idx, 10);
            if (colors.length > 2) {
                colors.splice(idx, 1);
                render();
            } else {
                alert('Palette must have at least 2 colors.');
            }
        }
    });

    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            tabBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentTab = this.dataset.tab;
            render();
        });
    });

    window.copyHex = function(hex) {
        navigator.clipboard.writeText(hex).then(() => {
            alert('Copied ' + hex + ' to clipboard!');
        });
    };

    copyBtn.addEventListener('click', function() {
        navigator.clipboard.writeText(codeText.textContent).then(() => {
            alert('Copied sorted palette code to clipboard!');
        });
    });

    render();
});
</script>
@endsection
