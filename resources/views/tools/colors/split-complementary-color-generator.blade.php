@extends('layouts.app', ['title' => 'Split Complementary Color Generator - Create Nuanced High-Contrast Palettes', 'platforms' => $platforms])

@section('content')
<style>
    .scgWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .scgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .scgBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(244, 63, 94, 0.1) 0%, rgba(14, 165, 233, 0.1) 100%);
        color: #e11d48;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .scgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .scgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .scgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Controls Bar */
    .scgControlBar {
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
    .scgControlGroup {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .scgPicker {
        width: 44px;
        height: 40px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .scgPicker::-webkit-color-swatch-wrapper { padding: 0; }
    .scgPicker::-webkit-color-swatch { border-radius: 6px; border: 0; }

    .scgInput {
        width: 120px;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
    }
    .scgInput:focus { border-color: #e11d48; }

    .scgSelect {
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
        background: #fff;
    }
    .scgSelect:focus { border-color: #e11d48; }

    .scgRandomBtn {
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
    .scgRandomBtn:hover {
        border-color: #e11d48;
        color: #e11d48;
    }

    /* 3-Color Triad Grid */
    .scgTriadGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .scgTriadGrid { grid-template-columns: 1fr; }
    }
    .scgTriadCard {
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
    .scgTriadCard:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.12);
    }
    .scgTriadTag {
        font-size: 11px;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 6px;
        display: inline-block;
        align-self: flex-start;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .scgTriadHex {
        font-size: 24px;
        font-weight: 800;
        font-family: monospace;
        letter-spacing: -0.02em;
    }
    .scgTriadHsl {
        font-size: 12.5px;
        font-weight: 700;
        opacity: 0.85;
    }

    /* Direct vs Split Comparison */
    .scgSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .scgCompareBox {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px 22px;
        background: #f8fafc;
        margin-bottom: 24px;
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        align-items: center;
        justify-content: space-between;
    }

    /* UI Hero Mockup Preview */
    .scgHeroPreview {
        border-radius: 16px;
        padding: 26px;
        margin-bottom: 24px;
        border: 1px solid #e2e8f0;
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        align-items: center;
        justify-content: space-between;
    }

    /* Export Bar */
    .scgExportBar {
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
    .scgExportBtns {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .scgBtnSec {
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
    .scgBtnSec:hover {
        border-color: #e11d48;
        color: #e11d48;
    }

    .scgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .scgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="scgWrap">
    <div class="scgHeader">
        <div class="scgBadge"><i class="fas fa-code-fork"></i> Flanked Complement Dynamics</div>
        <h1 class="scgTitle">Split Complementary Color Generator</h1>
        <p class="scgSub">Generate sophisticated, high-contrast 3-color palettes using a base color paired with the two adjacent colors flanking its direct complement on the color wheel.</p>
    </div>

    <div class="scgCard">
        <!-- Control Bar -->
        <div class="scgControlBar">
            <div class="scgControlGroup">
                <label style="font-size: 13px; font-weight: 800; color: #475569;">Base Color:</label>
                <input type="color" id="scgPicker" class="scgPicker" value="#E11D48">
                <input type="text" id="scgInput" class="scgInput" value="#E11D48" placeholder="#E11D48" spellcheck="false">
            </div>

            <div class="scgControlGroup">
                <label style="font-size: 13px; font-weight: 800; color: #475569;">Divergence Angle:</label>
                <select id="scgDivergence" class="scgSelect">
                    <option value="30" selected>±30° (Standard Split: 150° & 210°)</option>
                    <option value="20">±20° (Tight Split: 160° & 200°)</option>
                    <option value="45">±45° (Wide Split: 135° & 225°)</option>
                </select>

                <button type="button" class="scgRandomBtn" id="scgRandomBtn">
                    <i class="fas fa-dice"></i> Random
                </button>
            </div>
        </div>

        <!-- 3-Color Swatch Grid -->
        <div class="scgTriadGrid" id="scgTriadGrid">
            <!-- Rendered by JS -->
        </div>

        <!-- Direct vs Split Explanation Box -->
        <div class="scgSectionTitle">Why Choose Split-Complementary?</div>
        <div class="scgCompareBox">
            <div style="max-width: 600px;">
                <h4 style="margin: 0 0 6px; font-size: 15px; color: #0f172a;">Less Visual Vibration, Equal Impact</h4>
                <p style="margin: 0; font-size: 13px; color: #64748b; line-height: 1.5;">Direct complements ($180^\circ$) can create harsh optical vibration when placed in large adjacent surfaces. Split-complements divide that contrast across two softer adjacent channels, retaining strong visual pop without eye fatigue.</p>
            </div>
            <div style="display: flex; gap: 8px; align-items: center;">
                <div id="scgDirectDot" style="width: 38px; height: 38px; border-radius: 8px; border: 1px solid rgba(0,0,0,0.1);" title="Direct Complement"></div>
                <span style="font-size: 12px; font-weight: 800; color: #94a3b8;">&rarr;</span>
                <div id="scgSplitDot1" style="width: 38px; height: 38px; border-radius: 8px; border: 1px solid rgba(0,0,0,0.1);" title="Split Flank 1"></div>
                <div id="scgSplitDot2" style="width: 38px; height: 38px; border-radius: 8px; border: 1px solid rgba(0,0,0,0.1);" title="Split Flank 2"></div>
            </div>
        </div>

        <!-- UI Hero Component Preview -->
        <div class="scgSectionTitle">Live UI Hero Section Mockup</div>
        <div class="scgHeroPreview" id="scgHeroPreview">
            <div>
                <span id="scgHeroTag" style="display: inline-block; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 800; text-transform: uppercase; margin-bottom: 8px;">Badge Accent</span>
                <h3 style="margin: 0 0 6px; font-size: 18px; font-weight: 800;" id="scgHeroTitle">Split-Complementary In Practice</h3>
                <p style="margin: 0; font-size: 13.5px; opacity: 0.9;" id="scgHeroDesc">Primary background pairs with supporting tag and high-contrast call-to-action button.</p>
            </div>
            <button type="button" id="scgHeroBtn" style="padding: 12px 22px; border-radius: 10px; font-weight: 800; font-size: 13.5px; border: none; cursor: pointer; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
                Get Started
            </button>
        </div>

        <!-- Export Bar -->
        <div class="scgExportBar">
            <span style="font-size: 13px; font-weight: 700; color: #64748b;">
                <i class="far fa-copy"></i> Click any card to copy HEX code.
            </span>

            <div class="scgExportBtns">
                <button type="button" class="scgBtnSec" id="scgCopyAll">
                    <i class="far fa-copy"></i> Copy Triad HEX
                </button>
                <button type="button" class="scgBtnSec" id="scgCopyCss">
                    <i class="fas fa-code"></i> CSS Variables
                </button>
                <button type="button" class="scgBtnSec" id="scgCopyTailwind">
                    <i class="fas fa-wind"></i> Tailwind Config
                </button>
            </div>
        </div>

        <div class="scgGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #e11d48;"></i> Design Rules for Split-Complements</h4>
            <ul class="scgGuideList">
                <li><strong>Beginner-Friendly Palette:</strong> Split-complementary is considered the easiest color harmony for beginners because it provides high contrast with virtually zero risk of chromatic clash.</li>
                <li><strong>Role Distribution:</strong> Use the primary base hue for backgrounds and key sections, Flank 1 for borders/subheadings, and Flank 2 for buttons and interactive badges.</li>
            </ul>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('scgInput');
    const picker = document.getElementById('scgPicker');
    const divSelect = document.getElementById('scgDivergence');
    const randomBtn = document.getElementById('scgRandomBtn');

    const grid = document.getElementById('scgTriadGrid');

    const directDot = document.getElementById('scgDirectDot');
    const splitDot1 = document.getElementById('scgSplitDot1');
    const splitDot2 = document.getElementById('scgSplitDot2');

    const heroPreview = document.getElementById('scgHeroPreview');
    const heroTag = document.getElementById('scgHeroTag');
    const heroBtn = document.getElementById('scgHeroBtn');

    const copyAllBtn = document.getElementById('scgCopyAll');
    const copyCssBtn = document.getElementById('scgCopyCss');
    const copyTailwindBtn = document.getElementById('scgCopyTailwind');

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
        const divAngle = parseInt(divSelect.value);

        const h1 = hsl.h;
        const h2 = (hsl.h + (180 - divAngle) + 360) % 360;
        const h3 = (hsl.h + (180 + divAngle) + 360) % 360;
        const directH = (hsl.h + 180) % 360;

        const rgb1 = rgb;
        const rgb2 = hslToRgb(h2, hsl.s, hsl.l);
        const rgb3 = hslToRgb(h3, hsl.s, hsl.l);
        const directRgb = hslToRgb(directH, hsl.s, hsl.l);

        currentTriad = [
            { label: 'Base Hue (0°)', hex: rgbToHex(rgb1.r, rgb1.g, rgb1.b), rgb: rgb1, hsl: { h: h1, s: hsl.s, l: hsl.l } },
            { label: `Split Flank 1 (${180 - divAngle}°)`, hex: rgbToHex(rgb2.r, rgb2.g, rgb2.b), rgb: rgb2, hsl: { h: h2, s: hsl.s, l: hsl.l } },
            { label: `Split Flank 2 (${180 + divAngle}°)`, hex: rgbToHex(rgb3.r, rgb3.g, rgb3.b), rgb: rgb3, hsl: { h: h3, s: hsl.s, l: hsl.l } }
        ];

        grid.innerHTML = currentTriad.map(item => {
            const yiq = ((item.rgb.r * 299) + (item.rgb.g * 587) + (item.rgb.b * 114)) / 1000;
            const textColor = yiq >= 128 ? '#0f172a' : '#ffffff';
            const badgeBg = yiq >= 128 ? 'rgba(0,0,0,0.08)' : 'rgba(255,255,255,0.2)';

            return `
                <div class="scgTriadCard" style="background: ${item.hex}; color: ${textColor};" onclick="copyCard('${item.hex}', this)">
                    <div class="scgTriadTag" style="background: ${badgeBg};">${item.label}</div>
                    <div>
                        <div class="scgTriadHex">${item.hex}</div>
                        <div class="scgTriadHsl">hsl(${item.hsl.h}°, ${item.hsl.s}%, ${item.hsl.l}%)</div>
                    </div>
                </div>
            `;
        }).join('');

        // Direct vs Split dots
        directDot.style.background = rgbToHex(directRgb.r, directRgb.g, directRgb.b);
        splitDot1.style.background = currentTriad[1].hex;
        splitDot2.style.background = currentTriad[2].hex;

        // UI Hero Preview
        const yiq1 = ((currentTriad[0].rgb.r * 299) + (currentTriad[0].rgb.g * 587) + (currentTriad[0].rgb.b * 114)) / 1000;
        const yiq2 = ((currentTriad[1].rgb.r * 299) + (currentTriad[1].rgb.g * 587) + (currentTriad[1].rgb.b * 114)) / 1000;
        const yiq3 = ((currentTriad[2].rgb.r * 299) + (currentTriad[2].rgb.g * 587) + (currentTriad[2].rgb.b * 114)) / 1000;

        heroPreview.style.background = currentTriad[0].hex;
        heroPreview.style.color = yiq1 >= 128 ? '#0f172a' : '#ffffff';

        heroTag.style.background = currentTriad[1].hex;
        heroTag.style.color = yiq2 >= 128 ? '#0f172a' : '#ffffff';

        heroBtn.style.background = currentTriad[2].hex;
        heroBtn.style.color = yiq3 >= 128 ? '#0f172a' : '#ffffff';

        if (hex.length === 6 || (hex.startsWith('#') && hex.length === 7)) {
            picker.value = currentTriad[0].hex;
        }
    }

    window.copyCard = function(hex, card) {
        navigator.clipboard.writeText(hex).then(() => {
            const hexEl = card.querySelector('.scgTriadHex');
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
        const str = `:root {\n  --color-split-base: ${currentTriad[0].hex};\n  --color-split-flank-1: ${currentTriad[1].hex};\n  --color-split-flank-2: ${currentTriad[2].hex};\n}`;
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyCssBtn.innerHTML;
            copyCssBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyCssBtn.innerHTML = orig; }, 1500);
        });
    });

    copyTailwindBtn.addEventListener('click', function() {
        const str = `colors: {\n  split: {\n    base: '${currentTriad[0].hex}',\n    flank1: '${currentTriad[1].hex}',\n    flank2: '${currentTriad[2].hex}',\n  }\n}`;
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
    divSelect.addEventListener('change', render);
    picker.addEventListener('input', function() {
        input.value = picker.value.toUpperCase();
        render();
    });

    render();
});
</script>

@endsection
