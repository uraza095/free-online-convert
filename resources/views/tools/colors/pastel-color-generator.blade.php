@extends('layouts.app', ['title' => 'Pastel Color Generator - Create Soft, Aesthetic Pastel Palettes', 'platforms' => $platforms])

@section('content')
<style>
    .pcgWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pcgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pcgBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(244, 114, 182, 0.15) 0%, rgba(192, 132, 252, 0.15) 100%);
        color: #db2777;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .pcgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pcgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pcgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Controls Bar */
    .pcgControlBar {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        align-items: center;
        justify-content: space-between;
        background: #fdf2f8;
        border: 1px solid #fbcfe8;
        border-radius: 14px;
        padding: 16px 20px;
        margin-bottom: 24px;
    }
    .pcgControlGroup {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .pcgSelect {
        padding: 9px 14px;
        border: 1px solid #f472b6;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
        background: #fff;
    }
    .pcgSelect:focus { border-color: #db2777; }

    .pcgGenBtn {
        height: 40px;
        padding: 0 18px;
        border-radius: 8px;
        border: none;
        background: #db2777;
        color: #ffffff;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 12px rgba(219, 39, 119, 0.25);
        transition: all 0.15s;
    }
    .pcgGenBtn:hover {
        background: #be185d;
        transform: translateY(-1px);
    }

    /* 5-Color Pastel Palette Strip */
    .pcgPaletteGrid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        height: 240px;
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 24px;
        border: 1px solid rgba(0,0,0,0.06);
        box-shadow: 0 8px 24px rgba(0,0,0,0.04);
    }
    @media (max-width: 768px) {
        .pcgPaletteGrid { grid-template-columns: 1fr; height: 480px; }
    }
    .pcgColumn {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 20px 16px;
        cursor: pointer;
        transition: transform 0.15s, flex 0.2s;
    }
    .pcgColumn:hover {
        transform: scale(1.02);
        z-index: 2;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }
    .pcgTag {
        font-size: 10.5px;
        font-weight: 800;
        text-transform: uppercase;
        padding: 4px 8px;
        border-radius: 6px;
        display: inline-block;
        align-self: flex-start;
        letter-spacing: 0.04em;
        background: rgba(255,255,255,0.4);
        color: #475569;
    }
    .pcgHex {
        font-size: 20px;
        font-weight: 800;
        font-family: monospace;
        letter-spacing: -0.02em;
        color: #1e293b;
    }
    .pcgHsl {
        font-size: 11.5px;
        font-weight: 700;
        color: #64748b;
    }

    /* Pastelize Single Custom Color */
    .pcgSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .pcgPastelizeBox {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px 20px;
        background: #f8fafc;
        margin-bottom: 24px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        align-items: center;
    }
    @media (max-width: 680px) {
        .pcgPastelizeBox { grid-template-columns: 1fr; }
    }
    .pcgConvertRow {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .pcgPicker {
        width: 44px;
        height: 40px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .pcgInput {
        width: 120px;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
    }

    .pcgResultPreview {
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .pcgResultSwatch {
        width: 64px;
        height: 64px;
        border-radius: 12px;
        border: 1px solid rgba(0,0,0,0.08);
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    }

    /* UI Card Demo */
    .pcgDemoCard {
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
        border: 1px solid #e2e8f0;
        display: grid;
        grid-template-columns: 1fr 200px;
        gap: 20px;
        align-items: center;
    }
    @media (max-width: 680px) {
        .pcgDemoCard { grid-template-columns: 1fr; }
    }

    /* Export Bar */
    .pcgExportBar {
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
    .pcgExportBtns {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .pcgBtnSec {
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
    .pcgBtnSec:hover {
        border-color: #db2777;
        color: #db2777;
    }

    .pcgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pcgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pcgWrap">
    <div class="pcgHeader">
        <div class="pcgBadge"><i class="fas fa-heart"></i> Aesthetic & Calming Tones</div>
        <h1 class="pcgTitle">Pastel Color Generator</h1>
        <p class="pcgSub">Generate soothing, low-saturation pastel color palettes and convert any vibrant color into a soft creamy aesthetic tint with high luminance.</p>
    </div>

    <div class="pcgCard">
        <!-- Control Bar -->
        <div class="pcgControlBar">
            <div class="pcgControlGroup">
                <label style="font-size: 13px; font-weight: 800; color: #831843;">Pastel Aesthetic:</label>
                <select id="pcgStyleSelect" class="pcgSelect">
                    <option value="soft" selected>Soft & Dreamy (85% Lightness)</option>
                    <option value="creamy">Creamy Milk (88% Lightness)</option>
                    <option value="macaron">French Macaron (75% Saturation)</option>
                    <option value="powder">Powder Pastel (92% Lightness)</option>
                    <option value="vintage">Vintage Retro Pastel</option>
                </select>
            </div>

            <button type="button" class="pcgGenBtn" id="pcgGenBtn">
                <i class="fas fa-wand-magic-sparkles"></i> Generate Pastel Palette
            </button>
        </div>

        <!-- 5-Slot Palette Grid -->
        <div class="pcgPaletteGrid" id="pcgPaletteGrid">
            <!-- Rendered by JS -->
        </div>

        <!-- Single Color Pastelizer -->
        <div class="pcgSectionTitle">Color to Pastel Converter</div>
        <div class="pcgPastelizeBox">
            <div>
                <label style="display: block; font-size: 13px; font-weight: 800; color: #0f172a; margin-bottom: 8px;">Select Any Vibrant Color:</label>
                <div class="pcgConvertRow">
                    <input type="color" id="pcgConvPicker" class="pcgPicker" value="#3B82F6">
                    <input type="text" id="pcgConvInput" class="pcgInput" value="#3B82F6" placeholder="#3B82F6" spellcheck="false">
                </div>
            </div>

            <div class="pcgResultPreview">
                <div class="pcgResultSwatch" id="pcgResultSwatch"></div>
                <div>
                    <div style="font-size: 11px; font-weight: 800; color: #db2777; text-transform: uppercase;">Pastelized Result</div>
                    <div style="font-size: 18px; font-weight: 800; font-family: monospace;" id="pcgResultHex">#DCEBFE</div>
                    <button type="button" class="pcgBtnSec" id="pcgCopyPastelBtn" style="padding: 4px 10px; font-size: 11.5px; margin-top: 4px;">
                        <i class="far fa-copy"></i> Copy HEX
                    </button>
                </div>
            </div>
        </div>

        <!-- UI Component Preview -->
        <div class="pcgSectionTitle">Live Pastel UI Application</div>
        <div class="pcgDemoCard" id="pcgDemoCard">
            <div>
                <span id="pcgDemoBadge" style="display: inline-block; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 800; text-transform: uppercase; margin-bottom: 8px;">Gentle Highlight</span>
                <h3 style="margin: 0 0 6px; font-size: 18px; font-weight: 800;" id="pcgDemoTitle">Calming Visual Aesthetic</h3>
                <p style="margin: 0; font-size: 13.5px; opacity: 0.9;" id="pcgDemoDesc">Pastels create a comforting, approachable, and modern user experience with minimal cognitive fatigue.</p>
            </div>
            <div style="text-align: right;">
                <button type="button" id="pcgDemoBtn" style="padding: 12px 20px; border-radius: 10px; font-weight: 800; font-size: 13.5px; border: none; cursor: pointer; box-shadow: 0 4px 12px rgba(0,0,0,0.08); width: 100%;">
                    Soft Action
                </button>
            </div>
        </div>

        <!-- Export Bar -->
        <div class="pcgExportBar">
            <span style="font-size: 13px; font-weight: 700; color: #64748b;">
                <i class="far fa-copy"></i> Click any pastel swatch to copy HEX.
            </span>

            <div class="pcgExportBtns">
                <button type="button" class="pcgBtnSec" id="pcgCopyAll">
                    <i class="far fa-copy"></i> Copy All HEX
                </button>
                <button type="button" class="pcgBtnSec" id="pcgCopyCss">
                    <i class="fas fa-code"></i> CSS Variables
                </button>
                <button type="button" class="pcgBtnSec" id="pcgCopyTailwind">
                    <i class="fas fa-wind"></i> Tailwind Config
                </button>
            </div>
        </div>

        <div class="pcgGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #db2777;"></i> What Defines a Pastel Color?</h4>
            <ul class="pcgGuideList">
                <li><strong>High Value & Low Saturation:</strong> Pastel colors (also called tints) are formed by adding substantial white to pure pigments, maintaining lightness above <strong>80%–92%</strong> with soft saturation.</li>
                <li><strong>UI Applications:</strong> Excellent for wellness apps, e-commerce, lifestyle blogs, badge tags, and subtle backdrop cards.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const styleSelect = document.getElementById('pcgStyleSelect');
    const genBtn = document.getElementById('pcgGenBtn');
    const paletteGrid = document.getElementById('pcgPaletteGrid');

    const convInput = document.getElementById('pcgConvInput');
    const convPicker = document.getElementById('pcgConvPicker');
    const resSwatch = document.getElementById('pcgResultSwatch');
    const resHex = document.getElementById('pcgResultHex');
    const copyPastelBtn = document.getElementById('pcgCopyPastelBtn');

    const demoCard = document.getElementById('pcgDemoCard');
    const demoBadge = document.getElementById('pcgDemoBadge');
    const demoBtn = document.getElementById('pcgDemoBtn');

    const copyAllBtn = document.getElementById('pcgCopyAll');
    const copyCssBtn = document.getElementById('pcgCopyCss');
    const copyTailwindBtn = document.getElementById('pcgCopyTailwind');

    let currentPastels = [];

    function hexToRgb(hex) {
        let clean = hex.replace('#', '').trim();
        if (clean.length === 3) clean = clean.split('').map(x => x + x).join('');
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

    function generatePastelPalette() {
        const style = styleSelect.value;
        const count = 5;
        const startHue = Math.floor(Math.random() * 360);
        const step = Math.floor(360 / count);

        currentPastels = [];

        for (let i = 0; i < count; i++) {
            const h = (startHue + (i * step) + Math.floor(Math.random() * 20 - 10) + 360) % 360;
            let s = 70;
            let l = 85;

            if (style === 'creamy') {
                s = Math.floor(Math.random() * 20) + 60;
                l = Math.floor(Math.random() * 6) + 87;
            } else if (style === 'macaron') {
                s = Math.floor(Math.random() * 15) + 75;
                l = Math.floor(Math.random() * 6) + 80;
            } else if (style === 'powder') {
                s = Math.floor(Math.random() * 25) + 50;
                l = Math.floor(Math.random() * 4) + 91;
            } else if (style === 'vintage') {
                s = Math.floor(Math.random() * 20) + 40;
                l = Math.floor(Math.random() * 10) + 80;
            } else {
                s = Math.floor(Math.random() * 20) + 65;
                l = Math.floor(Math.random() * 8) + 84;
            }

            const rgb = hslToRgb(h, s, l);
            const hex = rgbToHex(rgb.r, rgb.g, rgb.b);

            currentPastels.push({
                label: `Pastel ${i + 1}`,
                hex: hex,
                rgb: rgb,
                hsl: { h, s, l }
            });
        }

        renderPalette();
    }

    function renderPalette() {
        paletteGrid.innerHTML = currentPastels.map(item => {
            return `
                <div class="pcgColumn" style="background: ${item.hex};" onclick="copyCard('${item.hex}', this)">
                    <span class="pcgTag">${item.label}</span>
                    <div>
                        <div class="pcgHex">${item.hex}</div>
                        <div class="pcgHsl">hsl(${item.hsl.h}°, ${item.hsl.s}%, ${item.hsl.l}%)</div>
                    </div>
                </div>
            `;
        }).join('');

        // UI Demo Mockup
        if (currentPastels.length >= 3) {
            demoCard.style.background = currentPastels[0].hex;
            demoBadge.style.background = currentPastels[1].hex;
            demoBadge.style.color = '#1e293b';
            demoBtn.style.background = currentPastels[2].hex;
            demoBtn.style.color = '#1e293b';
        }
    }

    function updatePastelizer() {
        const hex = convInput.value.trim();
        const rgb = hexToRgb(hex);
        if (!rgb || isNaN(rgb.r)) return;

        const hsl = rgbToHsl(rgb.r, rgb.g, rgb.b);
        const pastelRgb = hslToRgb(hsl.h, Math.max(30, hsl.s - 20), Math.max(86, Math.min(94, 88)));
        const pastelHex = rgbToHex(pastelRgb.r, pastelRgb.g, pastelRgb.b);

        resSwatch.style.background = pastelHex;
        resHex.textContent = pastelHex;

        if (hex.length === 6 || (hex.startsWith('#') && hex.length === 7)) {
            convPicker.value = rgbToHex(rgb.r, rgb.g, rgb.b);
        }
    }

    window.copyCard = function(hex, el) {
        navigator.clipboard.writeText(hex).then(() => {
            const hexEl = el.querySelector('.pcgHex');
            if (hexEl) {
                const orig = hexEl.textContent;
                hexEl.textContent = 'COPIED!';
                setTimeout(() => { hexEl.textContent = orig; }, 1200);
            }
        });
    };

    copyPastelBtn.addEventListener('click', function() {
        navigator.clipboard.writeText(resHex.textContent).then(() => {
            const orig = copyPastelBtn.innerHTML;
            copyPastelBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyPastelBtn.innerHTML = orig; }, 1500);
        });
    });

    copyAllBtn.addEventListener('click', function() {
        const str = currentPastels.map(p => p.hex).join(', ');
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyAllBtn.innerHTML;
            copyAllBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyAllBtn.innerHTML = orig; }, 1500);
        });
    });

    copyCssBtn.addEventListener('click', function() {
        let str = ":root {\n";
        currentPastels.forEach((p, i) => {
            str += `  --color-pastel-${i + 1}: ${p.hex};\n`;
        });
        str += "}";
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyCssBtn.innerHTML;
            copyCssBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyCssBtn.innerHTML = orig; }, 1500);
        });
    });

    copyTailwindBtn.addEventListener('click', function() {
        let str = "colors: {\n  pastel: {\n";
        currentPastels.forEach((p, i) => {
            str += `    '${i + 1}': '${p.hex}',\n`;
        });
        str += "  }\n}";
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyTailwindBtn.innerHTML;
            copyTailwindBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyTailwindBtn.innerHTML = orig; }, 1500);
        });
    });

    genBtn.addEventListener('click', generatePastelPalette);
    styleSelect.addEventListener('change', generatePastelPalette);

    convInput.addEventListener('input', updatePastelizer);
    convPicker.addEventListener('input', function() {
        convInput.value = convPicker.value.toUpperCase();
        updatePastelizer();
    });

    generatePastelPalette();
    updatePastelizer();
});
</script>
@endsection
