@extends('layouts.app', ['title' => 'Material Color Generator - Create Material Design Palettes', 'platforms' => $platforms])

@section('content')
<style>
    .mcgWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .mcgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .mcgBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.1) 0%, rgba(16, 185, 129, 0.1) 100%);
        color: #4f46e5;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .mcgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .mcgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .mcgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Top Input Controls */
    .mcgTopBar {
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
    .mcgBaseGroup {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .mcgPicker {
        width: 46px;
        height: 42px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        padding: 3px;
        background: #fff;
        cursor: pointer;
    }
    .mcgPicker::-webkit-color-swatch-wrapper { padding: 0; }
    .mcgPicker::-webkit-color-swatch { border-radius: 6px; border: 0; }

    .mcgInput {
        width: 130px;
        padding: 10px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
    }
    .mcgInput:focus { border-color: #4f46e5; }

    .mcgPresets {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .mcgPresetDot {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        cursor: pointer;
        border: 2px solid #ffffff;
        box-shadow: 0 1px 4px rgba(0,0,0,0.15);
        transition: transform 0.15s;
    }
    .mcgPresetDot:hover { transform: scale(1.15); }

    /* Shades Display Matrix */
    .mcgMatrixGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .mcgMatrixGrid { grid-template-columns: 1fr; }
    }

    .mcgSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .mcgShadesList {
        display: flex;
        flex-direction: column;
        gap: 4px;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
    }
    .mcgShadeRow {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 16px;
        cursor: pointer;
        transition: padding-left 0.15s;
    }
    .mcgShadeRow:hover {
        padding-left: 20px;
    }
    .mcgShadeWeight {
        font-size: 13.5px;
        font-weight: 800;
    }
    .mcgShadeHex {
        font-size: 13px;
        font-weight: 700;
        font-family: monospace;
    }

    /* Export Bar */
    .mcgExportBar {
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
    .mcgExportBtns {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .mcgBtnSec {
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
    .mcgBtnSec:hover {
        border-color: #4f46e5;
        color: #4f46e5;
    }

    .mcgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .mcgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="mcgWrap">
    <div class="mcgHeader">
        <div class="mcgBadge"><i class="fab fa-google"></i> Google Material Design Spec</div>
        <h1 class="mcgTitle">Material Color Generator</h1>
        <p class="mcgSub">Generate complete Material Design color systems with primary shades (50–900) and accent highlights (A100–A700) from any single seed color.</p>
    </div>

    <div class="mcgCard">
        <!-- Top Bar -->
        <div class="mcgTopBar">
            <div class="mcgBaseGroup">
                <label style="font-size: 13px; font-weight: 800; color: #475569;">Seed Color:</label>
                <input type="color" id="mcgPicker" class="mcgPicker" value="#6366F1">
                <input type="text" id="mcgInput" class="mcgInput" value="#6366F1" placeholder="#6366F1" spellcheck="false">
            </div>

            <div class="mcgPresets">
                <span style="font-size: 12px; font-weight: 800; color: #64748b; margin-right: 4px;">Material Presets:</span>
                <div class="mcgPresetDot" style="background: #F44336;" onclick="applyPreset('#F44336')" title="Red"></div>
                <div class="mcgPresetDot" style="background: #E91E63;" onclick="applyPreset('#E91E63')" title="Pink"></div>
                <div class="mcgPresetDot" style="background: #9C27B0;" onclick="applyPreset('#9C27B0')" title="Purple"></div>
                <div class="mcgPresetDot" style="background: #3F51B5;" onclick="applyPreset('#3F51B5')" title="Indigo"></div>
                <div class="mcgPresetDot" style="background: #2196F3;" onclick="applyPreset('#2196F3')" title="Blue"></div>
                <div class="mcgPresetDot" style="background: #009688;" onclick="applyPreset('#009688')" title="Teal"></div>
                <div class="mcgPresetDot" style="background: #4CAF50;" onclick="applyPreset('#4CAF50')" title="Green"></div>
                <div class="mcgPresetDot" style="background: #FF9800;" onclick="applyPreset('#FF9800')" title="Orange"></div>
            </div>
        </div>

        <!-- Shades Matrix -->
        <div class="mcgMatrixGrid">
            <!-- Primary Spectrum (50 - 900) -->
            <div>
                <div class="mcgSectionTitle">Primary Spectrum (50 - 900)</div>
                <div class="mcgShadesList" id="mcgPrimaryList">
                    <!-- Populated by JS -->
                </div>
            </div>

            <!-- Accent Spectrum (A100 - A700) -->
            <div>
                <div class="mcgSectionTitle">Accent Highlights (A100 - A700)</div>
                <div class="mcgShadesList" id="mcgAccentList">
                    <!-- Populated by JS -->
                </div>
            </div>
        </div>

        <!-- Export Bar -->
        <div class="mcgExportBar">
            <span style="font-size: 13px; font-weight: 700; color: #64748b;">
                <i class="far fa-copy"></i> Click any shade row to copy its HEX code.
            </span>

            <div class="mcgExportBtns">
                <button type="button" class="mcgBtnSec" id="mcgCopyTailwind">
                    <i class="fas fa-wind"></i> Tailwind Config
                </button>
                <button type="button" class="mcgBtnSec" id="mcgCopyCssVars">
                    <i class="fas fa-code"></i> CSS Variables
                </button>
                <button type="button" class="mcgBtnSec" id="mcgCopyJson">
                    <i class="fas fa-file-code"></i> JSON Map
                </button>
                <button type="button" class="mcgBtnSec" id="mcgCopyFlutter">
                    <i class="fas fa-mobile-screen"></i> Flutter Code
                </button>
            </div>
        </div>

        <div class="mcgGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #4f46e5;"></i> Material Design Hierarchy</h4>
            <ul class="mcgGuideList">
                <li><strong>500 as Baseline:</strong> Material Design standardizes shade <code>500</code> as the primary UI anchor for top app bars, primary action buttons, and active states.</li>
                <li><strong>Accent Scales (A100–A700):</strong> Provide heightened saturation for floating action buttons (FAB), switches, sliders, and selected tabs.</li>
            </ul>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('mcgInput');
    const picker = document.getElementById('mcgPicker');
    const primaryList = document.getElementById('mcgPrimaryList');
    const accentList = document.getElementById('mcgAccentList');

    const copyTailwind = document.getElementById('mcgCopyTailwind');
    const copyCssVars = document.getElementById('mcgCopyCssVars');
    const copyJson = document.getElementById('mcgCopyJson');
    const copyFlutter = document.getElementById('mcgCopyFlutter');

    let currentPalette = {};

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

    function generateMaterialShades(baseHex) {
        const rgb = hexToRgb(baseHex);
        if (!rgb) return null;
        const hsl = rgbToHsl(rgb.r, rgb.g, rgb.b);

        const primaryWeights = [
            { weight: '50', l: 95, sOffset: -10 },
            { weight: '100', l: 90, sOffset: -5 },
            { weight: '200', l: 80, sOffset: 0 },
            { weight: '300', l: 70, sOffset: 0 },
            { weight: '400', l: 60, sOffset: 0 },
            { weight: '500', l: hsl.l, sOffset: 0, override: baseHex.toUpperCase() },
            { weight: '600', l: 40, sOffset: 5 },
            { weight: '700', l: 32, sOffset: 8 },
            { weight: '800', l: 24, sOffset: 10 },
            { weight: '900', l: 15, sOffset: 12 }
        ];

        const accentWeights = [
            { weight: 'A100', l: 80, sOffset: 25 },
            { weight: 'A200', l: 65, sOffset: 30 },
            { weight: 'A400', l: 50, sOffset: 35 },
            { weight: 'A700', l: 40, sOffset: 40 }
        ];

        const palette = { primary: [], accents: [] };

        primaryWeights.forEach(w => {
            if (w.override) {
                palette.primary.push({ weight: w.weight, hex: w.override, rgb });
            } else {
                const s = Math.max(0, Math.min(100, hsl.s + w.sOffset));
                const sRgb = hslToRgb(hsl.h, s, w.l);
                palette.primary.push({ weight: w.weight, hex: rgbToHex(sRgb.r, sRgb.g, sRgb.b), rgb: sRgb });
            }
        });

        accentWeights.forEach(w => {
            const s = Math.max(0, Math.min(100, hsl.s + w.sOffset));
            const sRgb = hslToRgb(hsl.h, s, w.l);
            palette.accents.push({ weight: w.weight, hex: rgbToHex(sRgb.r, sRgb.g, sRgb.b), rgb: sRgb });
        });

        return palette;
    }

    function render() {
        const hex = input.value.trim();
        const pal = generateMaterialShades(hex);
        if (!pal) return;

        currentPalette = pal;

        const renderItem = (item) => {
            const yiq = ((item.rgb.r * 299) + (item.rgb.g * 587) + (item.rgb.b * 114)) / 1000;
            const textColor = yiq >= 128 ? '#0f172a' : '#ffffff';

            return `
                <div class="mcgShadeRow" style="background: ${item.hex}; color: ${textColor};" onclick="copyShade('${item.hex}', this)">
                    <span class="mcgShadeWeight">${item.weight}</span>
                    <span class="mcgShadeHex">${item.hex}</span>
                </div>
            `;
        };

        primaryList.innerHTML = pal.primary.map(renderItem).join('');
        accentList.innerHTML = pal.accents.map(renderItem).join('');

        if (hex.length === 6 || (hex.startsWith('#') && hex.length === 7)) {
            picker.value = hex.startsWith('#') ? hex : '#' + hex;
        }
    }

    window.copyShade = function(hex, row) {
        navigator.clipboard.writeText(hex).then(() => {
            const hexEl = row.querySelector('.mcgShadeHex');
            const orig = hexEl.textContent;
            hexEl.textContent = 'COPIED!';
            setTimeout(() => { hexEl.textContent = orig; }, 1200);
        });
    };

    window.applyPreset = function(presetHex) {
        input.value = presetHex;
        picker.value = presetHex;
        render();
    };

    copyTailwind.addEventListener('click', function() {
        if (!currentPalette.primary) return;
        let str = "colors: {\n  brand: {\n";
        currentPalette.primary.forEach(p => { str += `    ${p.weight}: '${p.hex}',\n`; });
        currentPalette.accents.forEach(p => { str += `    '${p.weight}': '${p.hex}',\n`; });
        str += "  }\n}";
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyTailwind.innerHTML;
            copyTailwind.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyTailwind.innerHTML = orig; }, 1500);
        });
    });

    copyCssVars.addEventListener('click', function() {
        if (!currentPalette.primary) return;
        let str = ":root {\n";
        currentPalette.primary.forEach(p => { str += `  --color-brand-${p.weight}: ${p.hex};\n`; });
        currentPalette.accents.forEach(p => { str += `  --color-brand-${p.weight.toLowerCase()}: ${p.hex};\n`; });
        str += "}";
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyCssVars.innerHTML;
            copyCssVars.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyCssVars.innerHTML = orig; }, 1500);
        });
    });

    copyJson.addEventListener('click', function() {
        if (!currentPalette.primary) return;
        const obj = {};
        currentPalette.primary.forEach(p => { obj[p.weight] = p.hex; });
        currentPalette.accents.forEach(p => { obj[p.weight] = p.hex; });
        navigator.clipboard.writeText(JSON.stringify(obj, null, 2)).then(() => {
            const orig = copyJson.innerHTML;
            copyJson.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyJson.innerHTML = orig; }, 1500);
        });
    });

    copyFlutter.addEventListener('click', function() {
        if (!currentPalette.primary) return;
        let str = "static const MaterialColor brandColor = MaterialColor(\n  0xFF" + currentPalette.primary[5].hex.replace('#','') + ",\n  <int, Color>{\n";
        currentPalette.primary.forEach(p => {
            str += `    ${p.weight}: Color(0xFF${p.hex.replace('#','')}),\n`;
        });
        str += "  },\n);";
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyFlutter.innerHTML;
            copyFlutter.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyFlutter.innerHTML = orig; }, 1500);
        });
    });

    input.addEventListener('input', render);
    picker.addEventListener('input', function() {
        input.value = picker.value.toUpperCase();
        render();
    });

    render();
});
</script>

@endsection
