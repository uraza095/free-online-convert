@extends('layouts.app', ['title' => 'Tetradic Color Generator - Create 4-Color Dual Complementary Palettes', 'platforms' => $platforms])

@section('content')
<style>
    .tetWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .tetHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .tetBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.1) 0%, rgba(236, 72, 153, 0.1) 100%);
        color: #6366f1;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .tetTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .tetSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .tetCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Controls Bar */
    .tetControlBar {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        align-items: center;
        justify-content: space-between;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px 20px;
        margin-bottom: 24px;
    }
    .tetControlGroup {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .tetPicker {
        width: 44px;
        height: 40px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .tetPicker::-webkit-color-swatch-wrapper { padding: 0; }
    .tetPicker::-webkit-color-swatch { border-radius: 6px; border: 0; }

    .tetInput {
        width: 120px;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
    }
    .tetInput:focus { border-color: #6366f1; }

    .tetSelect {
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
        background: #fff;
    }
    .tetSelect:focus { border-color: #6366f1; }

    .tetRandomBtn {
        height: 40px;
        padding: 0 14px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .tetRandomBtn:hover {
        border-color: #6366f1;
        color: #6366f1;
    }

    /* 4-Color Tetrad Grid */
    .tetradGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }
    @media (max-width: 820px) {
        .tetradGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .tetradCard {
        height: 220px;
        border-radius: 16px;
        border: 1px solid rgba(0,0,0,0.06);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 18px;
        cursor: pointer;
        transition: transform 0.15s, box-shadow 0.15s;
    }
    .tetradCard:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.12);
    }
    .tetradTag {
        font-size: 11px;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 6px;
        display: inline-block;
        align-self: flex-start;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .tetradHex {
        font-size: 22px;
        font-weight: 800;
        font-family: monospace;
        letter-spacing: -0.02em;
    }
    .tetradHsl {
        font-size: 12px;
        font-weight: 700;
        opacity: 0.85;
    }

    /* Dual Complementary Pairs Comparison */
    .tetSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .tetPairsGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 24px;
    }
    @media (max-width: 600px) {
        .tetPairsGrid { grid-template-columns: 1fr; }
    }
    .tetPairBox {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .tetPairSwatches {
        display: flex;
        gap: 8px;
    }
    .tetPairDot {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        border: 1px solid rgba(0,0,0,0.1);
    }

    /* UI Dashboard Multi-Tile Preview */
    .tetDemoGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .tetDemoGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .tetDemoTile {
        border-radius: 12px;
        padding: 16px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 110px;
        border: 1px solid rgba(0,0,0,0.06);
    }
    .tetDemoTileTitle { font-size: 12px; font-weight: 800; text-transform: uppercase; }
    .tetDemoTileVal { font-size: 20px; font-weight: 800; }

    /* Export Bar */
    .tetExportBar {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        justify-content: space-between;
        align-items: center;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 18px;
    }
    .tetExportBtns {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .tetBtnSec {
        padding: 8px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #ffffff;
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        cursor: pointer;
        transition: all 0.15s;
    }
    .tetBtnSec:hover {
        border-color: #6366f1;
        color: #6366f1;
    }

    .tetGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .tetGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="tetWrap">
    <div class="tetHeader">
        <div class="tetBadge"><i class="fas fa-cube"></i> Dual Complementary Geometry</div>
        <h1 class="tetTitle">Tetradic Color Generator</h1>
        <p class="tetSub">Generate rich 4-color tetradic palettes formed by two complementary color pairs arranged in Rectangle or Square geometry around the color wheel.</p>
    </div>

    <div class="tetCard">
        <!-- Control Bar -->
        <div class="tetControlBar">
            <div class="tetControlGroup">
                <label style="font-size: 13px; font-weight: 800; color: #475569;">Seed Color:</label>
                <input type="color" id="tetPicker" class="tetPicker" value="#6366F1">
                <input type="text" id="tetInput" class="tetInput" value="#6366F1" placeholder="#6366F1" spellcheck="false">
            </div>

            <div class="tetControlGroup">
                <label style="font-size: 13px; font-weight: 800; color: #475569;">Geometry:</label>
                <select id="tetGeometry" class="tetSelect">
                    <option value="rectangle" selected>Rectangle (0°, +60°, +180°, +240°)</option>
                    <option value="square">Square (0°, +90°, +180°, +270°)</option>
                    <option value="narrow">Narrow (0°, +30°, +180°, +210°)</option>
                </select>

                <button type="button" class="tetRandomBtn" id="tetRandomBtn">
                    <i class="fas fa-dice"></i> Random
                </button>
            </div>
        </div>

        <!-- 4-Color Swatch Grid -->
        <div class="tetradGrid" id="tetradGrid">
            <!-- Rendered by JS -->
        </div>

        <!-- Dual Complementary Breakdown -->
        <div class="tetSectionTitle">Dual Complementary Pair Breakdown</div>
        <div class="tetPairsGrid">
            <div class="tetPairBox">
                <div>
                    <div style="font-size: 13px; font-weight: 800; color: #0f172a;">Primary Pair (A &harr; A')</div>
                    <div style="font-size: 11.5px; font-weight: 700; color: #64748b;" id="tetPair1Label">0° & 180° Complement</div>
                </div>
                <div class="tetPairSwatches">
                    <div class="tetPairDot" id="tetDotA"></div>
                    <div class="tetPairDot" id="tetDotAComp"></div>
                </div>
            </div>

            <div class="tetPairBox">
                <div>
                    <div style="font-size: 13px; font-weight: 800; color: #0f172a;">Secondary Pair (B &harr; B')</div>
                    <div style="font-size: 11.5px; font-weight: 700; color: #64748b;" id="tetPair2Label">Offset Complement</div>
                </div>
                <div class="tetPairSwatches">
                    <div class="tetPairDot" id="tetDotB"></div>
                    <div class="tetPairDot" id="tetDotBComp"></div>
                </div>
            </div>
        </div>

        <!-- UI Dashboard Preview -->
        <div class="tetSectionTitle">Live 4-Metric Dashboard Card Preview</div>
        <div class="tetDemoGrid" id="tetDemoGrid">
            <!-- Rendered by JS -->
        </div>

        <!-- Export Bar -->
        <div class="tetExportBar">
            <span style="font-size: 13px; font-weight: 700; color: #64748b;">
                <i class="far fa-copy"></i> Click any card to copy HEX code.
            </span>

            <div class="tetExportBtns">
                <button type="button" class="tetBtnSec" id="tetCopyAll">
                    <i class="far fa-copy"></i> Copy All HEX
                </button>
                <button type="button" class="tetBtnSec" id="tetCopyCss">
                    <i class="fas fa-code"></i> CSS Variables
                </button>
                <button type="button" class="tetBtnSec" id="tetCopyTailwind">
                    <i class="fas fa-wind"></i> Tailwind Config
                </button>
            </div>
        </div>

        <div class="tetGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #6366f1;"></i> Managing 4 Colors Effectively</h4>
            <ul class="tetGuideList">
                <li><strong>Designate One Dominant Hue:</strong> Tetradic palettes contain rich color tension. Always choose one dominant color for key UI sections while using the remaining three as supporting accents to avoid visual chaos.</li>
                <li><strong>Rectangle vs. Square:</strong> Rectangular tetrads favor a warmer or cooler dominance, while square tetrads ($90^\circ$ apart) distribute visual weight evenly across all 4 chromatic quadrants.</li>
            </ul>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('tetInput');
    const picker = document.getElementById('tetPicker');
    const geoSelect = document.getElementById('tetGeometry');
    const randomBtn = document.getElementById('tetRandomBtn');

    const grid = document.getElementById('tetradGrid');
    const demoGrid = document.getElementById('tetDemoGrid');

    const dotA = document.getElementById('tetDotA');
    const dotAComp = document.getElementById('tetDotAComp');
    const dotB = document.getElementById('tetDotB');
    const dotBComp = document.getElementById('tetDotBComp');

    const copyAllBtn = document.getElementById('tetCopyAll');
    const copyCssBtn = document.getElementById('tetCopyCss');
    const copyTailwindBtn = document.getElementById('tetCopyTailwind');

    let currentTetrad = [];

    function hexToRgb(hex) {
        let clean = hex.replace('#', '').trim();
        if (clean.length === 3) clean = clean.split('').map(x => x + x).join('');
        if (clean.length !== 6) return null;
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

    function hslToRgb(h, s, l) {
        h = ((h % 360) + 360) % 360;
        h /= 360; s /= 100; l /= 100;
        let r, g, b;
        if (s === 0) {
            r = g = b = l;
        } else {
            const hue2rgb = (p, q, t) => {
                if (t < 0) t += 1;
                if (t > 1) t -= 1;
                if (t < 1/6) return p + (q - p) * 6 * t;
                if (t < 1/2) return q;
                if (t < 2/3) return p + (q - p) * (2/3 - t) * 6;
                return p;
            };
            const q = l < 0.5 ? l * (1 + s) : l + s - l * s;
            const p = 2 * l - q;
            r = hue2rgb(p, q, h + 1/3);
            g = hue2rgb(p, q, h);
            b = hue2rgb(p, q, h - 1/3);
        }
        return {
            r: Math.round(r * 255),
            g: Math.round(g * 255),
            b: Math.round(b * 255)
        };
    }

    function rgbToHex(r, g, b) {
        return "#" + [r, g, b].map(x => {
            const hex = Math.max(0, Math.min(255, Math.round(x))).toString(16);
            return hex.length === 1 ? "0" + hex : hex;
        }).join('').toUpperCase();
    }

    function render() {
        const hex = input.value.trim();
        const rgb = hexToRgb(hex);
        if (!rgb || isNaN(rgb.r) || isNaN(rgb.g) || isNaN(rgb.b)) return;

        const hsl = rgbToHsl(rgb.r, rgb.g, rgb.b);
        const geo = geoSelect.value;

        let offsets = [0, 60, 180, 240];
        if (geo === 'square') offsets = [0, 90, 180, 270];
        else if (geo === 'narrow') offsets = [0, 30, 180, 210];

        const labels = ['Primary (A)', 'Accent (B)', 'Complement (A\')', 'Complement (B\')'];

        currentTetrad = offsets.map((off, idx) => {
            const h = (hsl.h + off) % 360;
            const swRgb = hslToRgb(h, hsl.s, hsl.l);
            const swHex = rgbToHex(swRgb.r, swRgb.g, swRgb.b);
            return {
                label: labels[idx],
                deg: `+${off}°`,
                hex: swHex,
                rgb: swRgb,
                hsl: { h, s: hsl.s, l: hsl.l }
            };
        });

        grid.innerHTML = currentTetrad.map(item => {
            const yiq = ((item.rgb.r * 299) + (item.rgb.g * 587) + (item.rgb.b * 114)) / 1000;
            const textColor = yiq >= 128 ? '#0f172a' : '#ffffff';
            const badgeBg = yiq >= 128 ? 'rgba(0,0,0,0.08)' : 'rgba(255,255,255,0.2)';

            return `
                <div class="tetradCard" style="background: ${item.hex}; color: ${textColor};" onclick="copyCard('${item.hex}', this)">
                    <div class="tetradTag" style="background: ${badgeBg};">${item.label} (${item.deg})</div>
                    <div>
                        <div class="tetradHex">${item.hex}</div>
                        <div class="tetradHsl">hsl(${item.hsl.h}°, ${item.hsl.s}%, ${item.hsl.l}%)</div>
                    </div>
                </div>
            `;
        }).join('');

        // Dots
        dotA.style.background = currentTetrad[0].hex;
        dotAComp.style.background = currentTetrad[2].hex;
        dotB.style.background = currentTetrad[1].hex;
        dotBComp.style.background = currentTetrad[3].hex;

        // UI Dashboard Mockup
        const demoMetrics = [
            { title: 'Total Revenue', val: '$48,290' },
            { title: 'Conversion Rate', val: '4.82%' },
            { title: 'Active Sessions', val: '1,420' },
            { title: 'User Retention', val: '89.4%' }
        ];

        demoGrid.innerHTML = currentTetrad.map((t, idx) => {
            const yiq = ((t.rgb.r * 299) + (t.rgb.g * 587) + (t.rgb.b * 114)) / 1000;
            const textColor = yiq >= 128 ? '#0f172a' : '#ffffff';

            return `
                <div class="tetDemoTile" style="background: ${t.hex}; color: ${textColor};">
                    <div class="tetDemoTileTitle" style="opacity: 0.85;">${demoMetrics[idx].title}</div>
                    <div class="tetDemoTileVal">${demoMetrics[idx].val}</div>
                </div>
            `;
        }).join('');

        if (hex.length === 6 || (hex.startsWith('#') && hex.length === 7)) {
            picker.value = currentTetrad[0].hex;
        }
    }

    window.copyCard = function(hex, card) {
        navigator.clipboard.writeText(hex).then(() => {
            const hexEl = card.querySelector('.tetradHex');
            if (hexEl) {
                const orig = hexEl.textContent;
                hexEl.textContent = 'COPIED!';
                setTimeout(() => { hexEl.textContent = orig; }, 1200);
            }
        });
    };

    copyAllBtn.addEventListener('click', function() {
        const str = currentTetrad.map(t => t.hex).join(', ');
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyAllBtn.innerHTML;
            copyAllBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyAllBtn.innerHTML = orig; }, 1500);
        });
    });

    copyCssBtn.addEventListener('click', function() {
        let str = ":root {\n";
        currentTetrad.forEach((t, i) => {
            str += `  --color-tetrad-${i + 1}: ${t.hex};\n`;
        });
        str += "}";
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyCssBtn.innerHTML;
            copyCssBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyCssBtn.innerHTML = orig; }, 1500);
        });
    });

    copyTailwindBtn.addEventListener('click', function() {
        let str = "colors: {\n  tetrad: {\n";
        currentTetrad.forEach((t, i) => {
            str += `    '${i + 1}': '${t.hex}',\n`;
        });
        str += "  }\n}";
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyTailwindBtn.innerHTML;
            copyTailwindBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyTailwindBtn.innerHTML = orig; }, 1500);
        });
    });

    randomBtn.addEventListener('click', function() {
        const rHex = '#' + Math.floor(Math.random()*16777215).toString(16).padStart(6, '0').toUpperCase();
        input.value = rHex;
        picker.value = rHex;
        render();
    });

    input.addEventListener('input', render);
    geoSelect.addEventListener('change', render);
    picker.addEventListener('input', function() {
        input.value = picker.value.toUpperCase();
        render();
    });

    render();
});
</script>

@endsection
