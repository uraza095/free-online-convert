@extends('layouts.app', ['title' => 'Triadic Color Generator - Create 120° Equilateral Color Palettes', 'platforms' => $platforms])

@section('content')
<style>
    .triWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .triHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .triBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(168, 85, 247, 0.1) 0%, rgba(236, 72, 153, 0.1) 100%);
        color: #9333ea;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .triTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .triSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .triCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Controls Bar */
    .triControlBar {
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
    .triControlGroup {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .triPicker {
        width: 44px;
        height: 40px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .triPicker::-webkit-color-swatch-wrapper { padding: 0; }
    .triPicker::-webkit-color-swatch { border-radius: 6px; border: 0; }

    .triInput {
        width: 120px;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
    }
    .triInput:focus { border-color: #9333ea; }

    .triRandomBtn {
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
    .triRandomBtn:hover {
        border-color: #9333ea;
        color: #9333ea;
    }

    /* Triad Grid */
    .triadGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .triadGrid { grid-template-columns: 1fr; }
    }
    .triadCard {
        height: 220px;
        border-radius: 16px;
        border: 1px solid rgba(0,0,0,0.06);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 20px;
        cursor: pointer;
        transition: transform 0.15s, box-shadow 0.15s;
    }
    .triadCard:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.12);
    }
    .triadTag {
        font-size: 11px;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 6px;
        display: inline-block;
        align-self: flex-start;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .triadHex {
        font-size: 24px;
        font-weight: 800;
        font-family: monospace;
        letter-spacing: -0.02em;
    }
    .triadHsl {
        font-size: 12.5px;
        font-weight: 700;
        opacity: 0.85;
    }

    /* Expanded Extended Swatches */
    .triSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .triExtendedGrid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 10px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .triExtendedGrid { grid-template-columns: repeat(3, 1fr); }
    }
    .triExtCard {
        height: 100px;
        border-radius: 10px;
        border: 1px solid rgba(0,0,0,0.06);
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding: 10px;
        cursor: pointer;
        transition: transform 0.15s;
    }
    .triExtCard:hover { transform: translateY(-2px); }
    .triExtHex {
        font-size: 12px;
        font-weight: 800;
        font-family: monospace;
    }

    /* UI Triad Demo Preview */
    .triDemoBox {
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
        .triDemoBox { grid-template-columns: 1fr; }
    }

    /* Export Bar */
    .triExportBar {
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
    .triExportBtns {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .triBtnSec {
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
    .triBtnSec:hover {
        border-color: #9333ea;
        color: #9333ea;
    }

    .triGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .triGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="triWrap">
    <div class="triHeader">
        <div class="triBadge"><i class="fas fa-shapes"></i> 120° Equilateral Geometry</div>
        <h1 class="triTitle">Triadic Color Generator</h1>
        <p class="triSub">Generate dynamic 3-color triadic palettes situated at equal $120^\circ$ distances around the color wheel, balancing rich vibrant diversity with geometric harmony.</p>
    </div>

    <div class="triCard">
        <!-- Control Bar -->
        <div class="triControlBar">
            <div class="triControlGroup">
                <label style="font-size: 13px; font-weight: 800; color: #475569;">Seed Color:</label>
                <input type="color" id="triPicker" class="triPicker" value="#8B5CF6">
                <input type="text" id="triInput" class="triInput" value="#8B5CF6" placeholder="#8B5CF6" spellcheck="false">
            </div>

            <button type="button" class="triRandomBtn" id="triRandomBtn">
                <i class="fas fa-dice"></i> Random Color
            </button>
        </div>

        <!-- Primary 3-Color Triad Grid -->
        <div class="triadGrid" id="triadGrid">
            <!-- Rendered by JS -->
        </div>

        <!-- Extended 6-Shade Triadic Palette -->
        <div class="triSectionTitle">Extended Triadic Tints & Shades (6 Swatches)</div>
        <div class="triExtendedGrid" id="triExtendedGrid">
            <!-- Rendered by JS -->
        </div>

        <!-- UI Component Demo Box -->
        <div class="triSectionTitle">Live Triadic UI Component Demo</div>
        <div class="triDemoBox" id="triDemoBox">
            <div>
                <span id="triDemoBadge" style="display: inline-block; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 800; text-transform: uppercase; margin-bottom: 8px;">Accent Badge</span>
                <h3 style="margin: 0 0 6px; font-size: 18px; font-weight: 800;" id="triDemoTitle">Triadic Interface Balance</h3>
                <p style="margin: 0; font-size: 13.5px; opacity: 0.9;" id="triDemoDesc">Triadic harmony combines one primary dominant background, a secondary surface accent, and a tertiary CTA button.</p>
            </div>
            <div style="text-align: right;">
                <button type="button" id="triDemoBtn" style="padding: 12px 20px; border-radius: 10px; font-weight: 800; font-size: 13.5px; border: none; cursor: pointer; box-shadow: 0 4px 12px rgba(0,0,0,0.15); width: 100%;">
                    Primary Action
                </button>
            </div>
        </div>

        <!-- Export Bar -->
        <div class="triExportBar">
            <span style="font-size: 13px; font-weight: 700; color: #64748b;">
                <i class="far fa-copy"></i> Click any card to copy HEX code.
            </span>

            <div class="triExportBtns">
                <button type="button" class="triBtnSec" id="triCopyAll">
                    <i class="far fa-copy"></i> Copy Triad HEX
                </button>
                <button type="button" class="triBtnSec" id="triCopyCss">
                    <i class="fas fa-code"></i> CSS Variables
                </button>
                <button type="button" class="triBtnSec" id="triCopyTailwind">
                    <i class="fas fa-wind"></i> Tailwind Config
                </button>
            </div>
        </div>

        <div class="triGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #9333ea;"></i> Mastering the Triadic Scheme</h4>
            <ul class="triGuideList">
                <li><strong>The 60-30-10 Rule:</strong> Use your primary seed color for 60% of the UI surface (backgrounds/cards), the second triadic hue for 30% (navigation/subheadings), and the third for 10% (badges and CTA buttons).</li>
                <li><strong>Equilateral Balance:</strong> The $120^\circ$ separation ensures that no single hue overpowers the others, creating a lively yet geometrically stable aesthetic.</li>
            </ul>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('triInput');
    const picker = document.getElementById('triPicker');
    const randomBtn = document.getElementById('triRandomBtn');

    const triadGrid = document.getElementById('triadGrid');
    const extGrid = document.getElementById('triExtendedGrid');

    const demoBox = document.getElementById('triDemoBox');
    const demoBadge = document.getElementById('triDemoBadge');
    const demoBtn = document.getElementById('triDemoBtn');

    const copyAllBtn = document.getElementById('triCopyAll');
    const copyCssBtn = document.getElementById('triCopyCss');
    const copyTailwindBtn = document.getElementById('triCopyTailwind');

    let currentTriad = [];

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

        const t1H = hsl.h;
        const t2H = (hsl.h + 120) % 360;
        const t3H = (hsl.h + 240) % 360;

        const t1Rgb = rgb;
        const t2Rgb = hslToRgb(t2H, hsl.s, hsl.l);
        const t3Rgb = hslToRgb(t3H, hsl.s, hsl.l);

        currentTriad = [
            { label: 'Primary (0°)', hex: rgbToHex(t1Rgb.r, t1Rgb.g, t1Rgb.b), rgb: t1Rgb, hsl: { h: t1H, s: hsl.s, l: hsl.l } },
            { label: 'Secondary (120°)', hex: rgbToHex(t2Rgb.r, t2Rgb.g, t2Rgb.b), rgb: t2Rgb, hsl: { h: t2H, s: hsl.s, l: hsl.l } },
            { label: 'Tertiary (240°)', hex: rgbToHex(t3Rgb.r, t3Rgb.g, t3Rgb.b), rgb: t3Rgb, hsl: { h: t3H, s: hsl.s, l: hsl.l } }
        ];

        triadGrid.innerHTML = currentTriad.map(item => {
            const yiq = ((item.rgb.r * 299) + (item.rgb.g * 587) + (item.rgb.b * 114)) / 1000;
            const textColor = yiq >= 128 ? '#0f172a' : '#ffffff';
            const badgeBg = yiq >= 128 ? 'rgba(0,0,0,0.08)' : 'rgba(255,255,255,0.2)';

            return `
                <div class="triadCard" style="background: ${item.hex}; color: ${textColor};" onclick="copyCard('${item.hex}', this)">
                    <div class="triadTag" style="background: ${badgeBg};">${item.label}</div>
                    <div>
                        <div class="triadHex">${item.hex}</div>
                        <div class="triadHsl">hsl(${item.hsl.h}°, ${item.hsl.s}%, ${item.hsl.l}%)</div>
                    </div>
                </div>
            `;
        }).join('');

        // Extended 6 Swatches (Light tint + Deep shade for each triad color)
        const extSwatches = [];
        currentTriad.forEach(item => {
            const lightRgb = hslToRgb(item.hsl.h, Math.max(20, item.hsl.s - 15), 85);
            const darkRgb = hslToRgb(item.hsl.h, Math.min(100, item.hsl.s + 10), 30);
            extSwatches.push({ hex: rgbToHex(lightRgb.r, lightRgb.g, lightRgb.b), rgb: lightRgb });
            extSwatches.push({ hex: rgbToHex(darkRgb.r, darkRgb.g, darkRgb.b), rgb: darkRgb });
        });

        extGrid.innerHTML = extSwatches.map(sw => {
            const yiq = ((sw.rgb.r * 299) + (sw.rgb.g * 587) + (sw.rgb.b * 114)) / 1000;
            const textColor = yiq >= 128 ? '#0f172a' : '#ffffff';

            return `
                <div class="triExtCard" style="background: ${sw.hex}; color: ${textColor};" onclick="copyCard('${sw.hex}', this)">
                    <div class="triExtHex">${sw.hex}</div>
                </div>
            `;
        }).join('');

        // UI Demo Mockup
        const yiq1 = ((currentTriad[0].rgb.r * 299) + (currentTriad[0].rgb.g * 587) + (currentTriad[0].rgb.b * 114)) / 1000;
        const yiq2 = ((currentTriad[1].rgb.r * 299) + (currentTriad[1].rgb.g * 587) + (currentTriad[1].rgb.b * 114)) / 1000;
        const yiq3 = ((currentTriad[2].rgb.r * 299) + (currentTriad[2].rgb.g * 587) + (currentTriad[2].rgb.b * 114)) / 1000;

        demoBox.style.background = currentTriad[0].hex;
        demoBox.style.color = yiq1 >= 128 ? '#0f172a' : '#ffffff';

        demoBadge.style.background = currentTriad[1].hex;
        demoBadge.style.color = yiq2 >= 128 ? '#0f172a' : '#ffffff';

        demoBtn.style.background = currentTriad[2].hex;
        demoBtn.style.color = yiq3 >= 128 ? '#0f172a' : '#ffffff';

        if (hex.length === 6 || (hex.startsWith('#') && hex.length === 7)) {
            picker.value = currentTriad[0].hex;
        }
    }

    window.copyCard = function(hex, card) {
        navigator.clipboard.writeText(hex).then(() => {
            const hexEl = card.querySelector('.triadHex, .triExtHex');
            if (hexEl) {
                const orig = hexEl.textContent;
                hexEl.textContent = 'COPIED!';
                setTimeout(() => { hexEl.textContent = orig; }, 1200);
            }
        });
    };

    copyAllBtn.addEventListener('click', function() {
        const str = currentTriad.map(t => t.hex).join(', ');
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyAllBtn.innerHTML;
            copyAllBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyAllBtn.innerHTML = orig; }, 1500);
        });
    });

    copyCssBtn.addEventListener('click', function() {
        const str = `:root {\n  --color-triad-primary: ${currentTriad[0].hex};\n  --color-triad-secondary: ${currentTriad[1].hex};\n  --color-triad-tertiary: ${currentTriad[2].hex};\n}`;
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyCssBtn.innerHTML;
            copyCssBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyCssBtn.innerHTML = orig; }, 1500);
        });
    });

    copyTailwindBtn.addEventListener('click', function() {
        const str = `colors: {\n  triad: {\n    primary: '${currentTriad[0].hex}',\n    secondary: '${currentTriad[1].hex}',\n    tertiary: '${currentTriad[2].hex}',\n  }\n}`;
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
    picker.addEventListener('input', function() {
        input.value = picker.value.toUpperCase();
        render();
    });

    render();
});
</script>

@endsection
