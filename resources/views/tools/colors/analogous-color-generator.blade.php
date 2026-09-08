@extends('layouts.app', ['title' => 'Analogous Color Generator - Create Harmonic Adjacent Palettes', 'platforms' => $platforms])

@section('content')
<style>
    .anWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .anHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .anBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.1) 0%, rgba(16, 185, 129, 0.1) 100%);
        color: #d97706;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .anTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .anSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .anCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Controls Bar */
    .anControlBar {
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
    .anControlGroup {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .anPicker {
        width: 44px;
        height: 40px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .anPicker::-webkit-color-swatch-wrapper { padding: 0; }
    .anPicker::-webkit-color-swatch { border-radius: 6px; border: 0; }

    .anInput {
        width: 120px;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
    }
    .anInput:focus { border-color: #d97706; }

    .anSelect {
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
        background: #fff;
    }
    .anSelect:focus { border-color: #d97706; }

    /* Palette Swatches Strip */
    .anPaletteGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .anSwatchCard {
        height: 220px;
        border-radius: 14px;
        border: 1px solid rgba(0,0,0,0.06);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 16px 14px;
        cursor: pointer;
        transition: transform 0.15s, box-shadow 0.15s;
    }
    .anSwatchCard:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .anSwatchBadge {
        font-size: 11px;
        font-weight: 800;
        padding: 3px 8px;
        border-radius: 6px;
        display: inline-block;
        align-self: flex-start;
    }
    .anSwatchInfo {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }
    .anSwatchHex {
        font-size: 16px;
        font-weight: 800;
        font-family: monospace;
    }
    .anSwatchHsl {
        font-size: 11px;
        font-weight: 700;
        opacity: 0.85;
    }

    /* Gradient Blend Preview */
    .anSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .anGradPreview {
        height: 80px;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        margin-bottom: 24px;
        box-shadow: inset 0 2px 6px rgba(0,0,0,0.05);
    }

    /* Export Bar */
    .anExportBar {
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
    .anExportBtns {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .anBtnSec {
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
    .anBtnSec:hover {
        border-color: #d97706;
        color: #d97706;
    }

    .anGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .anGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="anWrap">
    <div class="anHeader">
        <div class="anBadge"><i class="fas fa-compass-drafting"></i> Adjacent Harmonic Geometry</div>
        <h1 class="anTitle">Analogous Color Generator</h1>
        <p class="anSub">Generate organic, naturally soothing analogous color palettes by selecting neighboring hues situated side-by-side on the 12-spoke color wheel.</p>
    </div>

    <div class="anCard">
        <!-- Control Bar -->
        <div class="anControlBar">
            <div class="anControlGroup">
                <label style="font-size: 13px; font-weight: 800; color: #475569;">Base Color:</label>
                <input type="color" id="anPicker" class="anPicker" value="#F59E0B">
                <input type="text" id="anInput" class="anInput" value="#F59E0B" placeholder="#F59E0B" spellcheck="false">
            </div>

            <div class="anControlGroup">
                <label style="font-size: 13px; font-weight: 800; color: #475569;">Swatches:</label>
                <select id="anCount" class="anSelect">
                    <option value="3">3 Colors</option>
                    <option value="5" selected>5 Colors</option>
                    <option value="7">7 Colors</option>
                </select>

                <label style="font-size: 13px; font-weight: 800; color: #475569; margin-left: 8px;">Angle Spread:</label>
                <select id="anAngle" class="anSelect">
                    <option value="15">15° (Subtle / Tight)</option>
                    <option value="30" selected>30° (Standard Analogous)</option>
                    <option value="45">45° (Wide Spectrum)</option>
                </select>
            </div>
        </div>

        <!-- Palette Swatches Grid -->
        <div class="anPaletteGrid" id="anPaletteGrid">
            <!-- Rendered by JS -->
        </div>

        <!-- Gradient Blend Preview -->
        <div class="anSectionTitle">Linear Gradient Blend</div>
        <div class="anGradPreview" id="anGradPreview"></div>

        <!-- Export Bar -->
        <div class="anExportBar">
            <span style="font-size: 13px; font-weight: 700; color: #64748b;">
                <i class="far fa-copy"></i> Click any swatch to copy HEX value.
            </span>

            <div class="anExportBtns">
                <button type="button" class="anBtnSec" id="anCopyAll">
                    <i class="far fa-copy"></i> Copy All HEX
                </button>
                <button type="button" class="anBtnSec" id="anCopyCss">
                    <i class="fas fa-code"></i> CSS Variables
                </button>
                <button type="button" class="anBtnSec" id="anCopyGrad">
                    <i class="fas fa-brush"></i> Copy Gradient CSS
                </button>
            </div>
        </div>

        <div class="anGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #d97706;"></i> The Power of Analogous Harmony</h4>
            <ul class="anGuideList">
                <li><strong>Natural Serenity:</strong> Analogous schemes are prevalent throughout nature (e.g., sunsets transitioning from red to orange to golden yellow). They create comfortable, serene visual flow.</li>
                <li><strong>Primary & Secondary Rule:</strong> Choose one color to dominate as the primary theme anchor, a second supporting color for subheadings and card accents, and the third for subtle decorative touches.</li>
            </ul>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('anInput');
    const picker = document.getElementById('anPicker');
    const countSelect = document.getElementById('anCount');
    const angleSelect = document.getElementById('anAngle');

    const grid = document.getElementById('anPaletteGrid');
    const gradPreview = document.getElementById('anGradPreview');

    const copyAllBtn = document.getElementById('anCopyAll');
    const copyCssBtn = document.getElementById('anCopyCss');
    const copyGradBtn = document.getElementById('anCopyGrad');

    let currentSwatches = [];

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
        const count = parseInt(countSelect.value);
        const stepAngle = parseInt(angleSelect.value);

        const midIndex = Math.floor(count / 2);
        currentSwatches = [];

        for (let i = 0; i < count; i++) {
            const offset = (i - midIndex) * stepAngle;
            const currentHue = (hsl.h + offset + 360) % 360;
            const swRgb = hslToRgb(currentHue, hsl.s, hsl.l);
            const swHex = rgbToHex(swRgb.r, swRgb.g, swRgb.b);

            const offsetLabel = offset === 0 ? 'Base Hue' : (offset > 0 ? `+${offset}°` : `${offset}°`);

            currentSwatches.push({
                hex: swHex,
                rgb: swRgb,
                hsl: { h: currentHue, s: hsl.s, l: hsl.l },
                label: offsetLabel
            });
        }

        grid.innerHTML = currentSwatches.map(sw => {
            const yiq = ((sw.rgb.r * 299) + (sw.rgb.g * 587) + (sw.rgb.b * 114)) / 1000;
            const textColor = yiq >= 128 ? '#0f172a' : '#ffffff';
            const badgeBg = yiq >= 128 ? 'rgba(0,0,0,0.08)' : 'rgba(255,255,255,0.2)';

            return `
                <div class="anSwatchCard" style="background: ${sw.hex}; color: ${textColor};" onclick="copyCard('${sw.hex}', this)">
                    <div class="anSwatchBadge" style="background: ${badgeBg};">${sw.label}</div>
                    <div class="anSwatchInfo">
                        <div class="anSwatchHex">${sw.hex}</div>
                        <div class="anSwatchHsl">hsl(${sw.hsl.h}°, ${sw.hsl.s}%, ${sw.hsl.l}%)</div>
                    </div>
                </div>
            `;
        }).join('');

        const gradCss = `linear-gradient(90deg, ${currentSwatches.map(s => s.hex).join(', ')})`;
        gradPreview.style.background = gradCss;

        if (hex.length === 6 || (hex.startsWith('#') && hex.length === 7)) {
            picker.value = hex.startsWith('#') ? hex : '#' + hex;
        }
    }

    window.copyCard = function(hex, card) {
        navigator.clipboard.writeText(hex).then(() => {
            const hexEl = card.querySelector('.anSwatchHex');
            const orig = hexEl.textContent;
            hexEl.textContent = 'COPIED!';
            setTimeout(() => { hexEl.textContent = orig; }, 1200);
        });
    };

    copyAllBtn.addEventListener('click', function() {
        const str = currentSwatches.map(sw => sw.hex).join(', ');
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyAllBtn.innerHTML;
            copyAllBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyAllBtn.innerHTML = orig; }, 1500);
        });
    });

    copyCssBtn.addEventListener('click', function() {
        let str = ":root {\n";
        currentSwatches.forEach((sw, i) => {
            str += `  --color-analogous-${i + 1}: ${sw.hex};\n`;
        });
        str += "}";
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyCssBtn.innerHTML;
            copyCssBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyCssBtn.innerHTML = orig; }, 1500);
        });
    });

    copyGradBtn.addEventListener('click', function() {
        const str = `background: linear-gradient(90deg, ${currentSwatches.map(s => s.hex).join(', ')});`;
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyGradBtn.innerHTML;
            copyGradBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyGradBtn.innerHTML = orig; }, 1500);
        });
    });

    input.addEventListener('input', render);
    countSelect.addEventListener('change', render);
    angleSelect.addEventListener('change', render);
    picker.addEventListener('input', function() {
        input.value = picker.value.toUpperCase();
        render();
    });

    render();
});
</script>

@endsection
