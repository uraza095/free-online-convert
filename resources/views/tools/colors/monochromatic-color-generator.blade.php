@extends('layouts.app', ['title' => 'Monochromatic Color Generator - Create Harmonic Single-Hue Palettes', 'platforms' => $platforms])

@section('content')
<style>
    .mcWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .mcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .mcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%);
        color: #059669;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .mcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .mcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .mcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Controls Bar */
    .mcControlBar {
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
    .mcControlGroup {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .mcPicker {
        width: 44px;
        height: 40px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .mcPicker::-webkit-color-swatch-wrapper { padding: 0; }
    .mcPicker::-webkit-color-swatch { border-radius: 6px; border: 0; }

    .mcInput {
        width: 120px;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
    }
    .mcInput:focus { border-color: #059669; }

    .mcSelect {
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
        background: #fff;
    }
    .mcSelect:focus { border-color: #059669; }

    /* Palette Swatches Strip */
    .mcPaletteGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .mcSwatchCard {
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
    .mcSwatchCard:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .mcSwatchBadge {
        font-size: 11px;
        font-weight: 800;
        padding: 3px 8px;
        border-radius: 6px;
        display: inline-block;
        align-self: flex-start;
    }
    .mcSwatchInfo {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }
    .mcSwatchHex {
        font-size: 16px;
        font-weight: 800;
        font-family: monospace;
    }
    .mcSwatchHsl {
        font-size: 11px;
        font-weight: 700;
        opacity: 0.85;
    }

    /* Export Bar */
    .mcExportBar {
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
    .mcExportBtns {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .mcBtnSec {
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
    .mcBtnSec:hover {
        border-color: #059669;
        color: #059669;
    }

    .mcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .mcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="mcWrap">
    <div class="mcHeader">
        <div class="mcBadge"><i class="fas fa-layer-group"></i> Pure Harmonic Harmony</div>
        <h1 class="mcTitle">Monochromatic Color Generator</h1>
        <p class="mcSub">Generate clean, harmonious monochromatic color palettes by locking hue angle constant while calculating progressive saturation and lightness curves.</p>
    </div>

    <div class="mcCard">
        <!-- Control Bar -->
        <div class="mcControlBar">
            <div class="mcControlGroup">
                <label style="font-size: 13px; font-weight: 800; color: #475569;">Seed Color:</label>
                <input type="color" id="mcPicker" class="mcPicker" value="#10B981">
                <input type="text" id="mcInput" class="mcInput" value="#10B981" placeholder="#10B981" spellcheck="false">
            </div>

            <div class="mcControlGroup">
                <label style="font-size: 13px; font-weight: 800; color: #475569;">Palette Size:</label>
                <select id="mcCount" class="mcSelect">
                    <option value="3">3 Swatches</option>
                    <option value="5" selected>5 Swatches</option>
                    <option value="6">6 Swatches</option>
                    <option value="7">7 Swatches</option>
                    <option value="9">9 Swatches</option>
                </select>

                <label style="font-size: 13px; font-weight: 800; color: #475569; margin-left: 8px;">Progression:</label>
                <select id="mcProgression" class="mcSelect">
                    <option value="balanced" selected>Balanced (Light to Dark)</option>
                    <option value="soft">Soft Pastels (High Lightness)</option>
                    <option value="deep">Deep & Moody (Low Lightness)</option>
                    <option value="saturation">Pure Saturation Shift</option>
                </select>
            </div>
        </div>

        <!-- Palette Swatches Grid -->
        <div class="mcPaletteGrid" id="mcPaletteGrid">
            <!-- Rendered by JS -->
        </div>

        <!-- Export Bar -->
        <div class="mcExportBar">
            <span style="font-size: 13px; font-weight: 700; color: #64748b;">
                <i class="far fa-copy"></i> Click any card to copy HEX value.
            </span>

            <div class="mcExportBtns">
                <button type="button" class="mcBtnSec" id="mcCopyAll">
                    <i class="far fa-copy"></i> Copy All HEX
                </button>
                <button type="button" class="mcBtnSec" id="mcCopyTailwind">
                    <i class="fas fa-wind"></i> Tailwind Palette
                </button>
                <button type="button" class="mcBtnSec" id="mcCopyCss">
                    <i class="fas fa-code"></i> CSS Variables
                </button>
            </div>
        </div>

        <div class="mcGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #059669;"></i> The Monochromatic Advantage</h4>
            <ul class="mcGuideList">
                <li><strong>Guaranteed Visual Harmony:</strong> Because every color shares the identical hue ($H^\circ$), monochromatic palettes are impossible to clash visually and always feel unified.</li>
                <li><strong>Accessibility & Hierarchy:</strong> Use the lightest swatches ($L \ge 90\%$) for card backgrounds, mid swatches for borders and badges, and darkest swatches ($L \le 25\%$) for high-contrast typography.</li>
            </ul>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('mcInput');
    const picker = document.getElementById('mcPicker');
    const countSelect = document.getElementById('mcCount');
    const progSelect = document.getElementById('mcProgression');
    const grid = document.getElementById('mcPaletteGrid');

    const copyAllBtn = document.getElementById('mcCopyAll');
    const copyTailwindBtn = document.getElementById('mcCopyTailwind');
    const copyCssBtn = document.getElementById('mcCopyCss');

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
        const prog = progSelect.value;

        currentSwatches = [];

        for (let i = 0; i < count; i++) {
            const factor = i / (count - 1);
            let s = hsl.s;
            let l = hsl.l;
            let label = `Step ${i + 1}`;

            if (prog === 'balanced') {
                l = Math.round(92 - factor * 74); // 92% down to 18%
                s = Math.round(Math.max(20, hsl.s - (1 - factor) * 15));
            } else if (prog === 'soft') {
                l = Math.round(96 - factor * 30); // 96% to 66%
                s = Math.round(Math.max(25, hsl.s - 20 + factor * 20));
            } else if (prog === 'deep') {
                l = Math.round(55 - factor * 42); // 55% to 13%
                s = Math.round(Math.min(100, hsl.s + factor * 10));
            } else if (prog === 'saturation') {
                s = Math.round(15 + factor * 80); // 15% to 95%
                l = hsl.l;
            }

            const swRgb = hslToRgb(hsl.h, s, l);
            const swHex = rgbToHex(swRgb.r, swRgb.g, swRgb.b);

            currentSwatches.push({
                hex: swHex,
                rgb: swRgb,
                hsl: { h: hsl.h, s, l },
                label: `L: ${l}% | S: ${s}%`
            });
        }

        grid.innerHTML = currentSwatches.map(sw => {
            const yiq = ((sw.rgb.r * 299) + (sw.rgb.g * 587) + (sw.rgb.b * 114)) / 1000;
            const textColor = yiq >= 128 ? '#0f172a' : '#ffffff';
            const badgeBg = yiq >= 128 ? 'rgba(0,0,0,0.08)' : 'rgba(255,255,255,0.2)';

            return `
                <div class="mcSwatchCard" style="background: ${sw.hex}; color: ${textColor};" onclick="copyCard('${sw.hex}', this)">
                    <div class="mcSwatchBadge" style="background: ${badgeBg};">${sw.label}</div>
                    <div class="mcSwatchInfo">
                        <div class="mcSwatchHex">${sw.hex}</div>
                        <div class="mcSwatchHsl">hsl(${sw.hsl.h}°, ${sw.hsl.s}%, ${sw.hsl.l}%)</div>
                    </div>
                </div>
            `;
        }).join('');

        if (hex.length === 6 || (hex.startsWith('#') && hex.length === 7)) {
            picker.value = hex.startsWith('#') ? hex : '#' + hex;
        }
    }

    window.copyCard = function(hex, card) {
        navigator.clipboard.writeText(hex).then(() => {
            const hexEl = card.querySelector('.mcSwatchHex');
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

    copyTailwindBtn.addEventListener('click', function() {
        let str = "colors: {\n  mono: {\n";
        currentSwatches.forEach((sw, i) => {
            const weight = (i + 1) * 100;
            str += `    ${weight}: '${sw.hex}',\n`;
        });
        str += "  }\n}";
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyTailwindBtn.innerHTML;
            copyTailwindBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyTailwindBtn.innerHTML = orig; }, 1500);
        });
    });

    copyCssBtn.addEventListener('click', function() {
        let str = ":root {\n";
        currentSwatches.forEach((sw, i) => {
            str += `  --color-mono-${(i + 1) * 100}: ${sw.hex};\n`;
        });
        str += "}";
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyCssBtn.innerHTML;
            copyCssBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyCssBtn.innerHTML = orig; }, 1500);
        });
    });

    input.addEventListener('input', render);
    countSelect.addEventListener('change', render);
    progSelect.addEventListener('change', render);
    picker.addEventListener('input', function() {
        input.value = picker.value.toUpperCase();
        render();
    });

    render();
});
</script>

@endsection
