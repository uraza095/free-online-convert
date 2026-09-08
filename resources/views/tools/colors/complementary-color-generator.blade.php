@extends('layouts.app', ['title' => 'Complementary Color Generator - Create Opposite & Split-Complementary Palettes', 'platforms' => $platforms])

@section('content')
<style>
    .compWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .compHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .compBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%);
        color: #ef4444;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .compTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .compSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .compCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Controls Bar */
    .compControlBar {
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
    .compControlGroup {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .compPicker {
        width: 44px;
        height: 40px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .compPicker::-webkit-color-swatch-wrapper { padding: 0; }
    .compPicker::-webkit-color-swatch { border-radius: 6px; border: 0; }

    .compInput {
        width: 120px;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
    }
    .compInput:focus { border-color: #ef4444; }

    .compRandomBtn {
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
    .compRandomBtn:hover {
        border-color: #ef4444;
        color: #ef4444;
    }

    /* Main Duo Display */
    .compDuoGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 24px;
    }
    @media (max-width: 700px) {
        .compDuoGrid { grid-template-columns: 1fr; }
    }
    .compDuoCard {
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
    .compDuoCard:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.12);
    }
    .compDuoTag {
        font-size: 11px;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 6px;
        display: inline-block;
        align-self: flex-start;
        letter-spacing: 0.05em;
        text-transform: uppercase;
    }
    .compDuoHex {
        font-size: 26px;
        font-weight: 800;
        font-family: monospace;
        letter-spacing: -0.02em;
    }
    .compDuoHsl {
        font-size: 13px;
        font-weight: 700;
        opacity: 0.85;
    }

    /* Split-Complementary Grid */
    .compSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .compSplitGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
        margin-bottom: 24px;
    }
    @media (max-width: 600px) {
        .compSplitGrid { grid-template-columns: 1fr; }
    }
    .compSplitCard {
        height: 140px;
        border-radius: 12px;
        border: 1px solid rgba(0,0,0,0.06);
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding: 14px;
        cursor: pointer;
        transition: transform 0.15s;
    }
    .compSplitCard:hover { transform: translateY(-2px); }
    .compSplitHex {
        font-size: 15px;
        font-weight: 800;
        font-family: monospace;
    }
    .compSplitDeg {
        font-size: 11px;
        font-weight: 700;
        opacity: 0.85;
    }

    /* UI Contrast Simulation Box */
    .compPreviewBox {
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        align-items: center;
        justify-content: space-between;
        border: 1px solid #e2e8f0;
    }

    /* Export Bar */
    .compExportBar {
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
    .compExportBtns {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .compBtnSec {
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
    .compBtnSec:hover {
        border-color: #ef4444;
        color: #ef4444;
    }

    .compGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .compGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="compWrap">
    <div class="compHeader">
        <div class="compBadge"><i class="fas fa-arrows-left-right"></i> 180° Color Wheel Dynamics</div>
        <h1 class="compTitle">Complementary Color Generator</h1>
        <p class="compSub">Find the exact $180^\circ$ complementary opposite on the color wheel, along with balanced split-complementary triads and live UI contrast pairing.</p>
    </div>

    <div class="compCard">
        <!-- Control Bar -->
        <div class="compControlBar">
            <div class="compControlGroup">
                <label style="font-size: 13px; font-weight: 800; color: #475569;">Base Color:</label>
                <input type="color" id="compPicker" class="compPicker" value="#3B82F6">
                <input type="text" id="compInput" class="compInput" value="#3B82F6" placeholder="#3B82F6" spellcheck="false">
            </div>

            <button type="button" class="compRandomBtn" id="compRandomBtn">
                <i class="fas fa-dice"></i> Random Color
            </button>
        </div>

        <!-- Complementary Duo Grid -->
        <div class="compDuoGrid">
            <div class="compDuoCard" id="compBaseCard" onclick="copyCard(currentPair.base.hex, this)">
                <div class="compDuoTag" id="compBaseTag">Base Hue (0°)</div>
                <div>
                    <div class="compDuoHex" id="compBaseHex">#3B82F6</div>
                    <div class="compDuoHsl" id="compBaseHsl">hsl(217°, 91%, 60%)</div>
                </div>
            </div>

            <div class="compDuoCard" id="compOppCard" onclick="copyCard(currentPair.comp.hex, this)">
                <div class="compDuoTag" id="compOppTag">Exact Complement (180°)</div>
                <div>
                    <div class="compDuoHex" id="compOppHex">#F6AF3B</div>
                    <div class="compDuoHsl" id="compOppHsl">hsl(37°, 91%, 60%)</div>
                </div>
            </div>
        </div>

        <!-- Split Complementary Grid -->
        <div class="compSectionTitle">Split-Complementary Triad (Base + 150° + 210°)</div>
        <div class="compSplitGrid" id="compSplitGrid">
            <!-- Rendered by JS -->
        </div>

        <!-- UI Pairing Preview Box -->
        <div class="compSectionTitle">Live Contrast Application Mockup</div>
        <div class="compPreviewBox" id="compPreviewBox">
            <div>
                <h3 style="margin: 0 0 6px; font-size: 18px; font-weight: 800;" id="compPreviewHeading">High-Energy UI Pair</h3>
                <p style="margin: 0; font-size: 13.5px; opacity: 0.9;" id="compPreviewText">Complementary colors maximize visual tension, making CTA buttons pop effortlessly.</p>
            </div>
            <button type="button" id="compPreviewBtn" style="padding: 12px 22px; border-radius: 10px; font-weight: 800; font-size: 14px; border: none; cursor: pointer; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
                Click Action
            </button>
        </div>

        <!-- Export Bar -->
        <div class="compExportBar">
            <span style="font-size: 13px; font-weight: 700; color: #64748b;">
                <i class="far fa-copy"></i> Click any swatch to copy HEX code.
            </span>

            <div class="compExportBtns">
                <button type="button" class="compBtnSec" id="compCopyBoth">
                    <i class="far fa-copy"></i> Copy Pair HEX
                </button>
                <button type="button" class="compBtnSec" id="compCopyCss">
                    <i class="fas fa-code"></i> CSS Variables
                </button>
                <button type="button" class="compBtnSec" id="compCopyTailwind">
                    <i class="fas fa-wind"></i> Tailwind Classes
                </button>
            </div>
        </div>

        <div class="compGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #ef4444;"></i> Designing with Complementary Colors</h4>
            <ul class="compGuideList">
                <li><strong>Maximum Chromatic Contrast:</strong> Colors situated directly opposite on the standard 360-degree color wheel offer the highest color contrast, ideal for primary background vs. high-converting call-to-action buttons.</li>
                <li><strong>Split-Complementary Harmony:</strong> Taking the two colors adjacent to the direct complement ($150^\circ$ and $210^\circ$) creates a gentler, more nuanced palette with less harsh vibration.</li>
            </ul>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('compInput');
    const picker = document.getElementById('compPicker');
    const randomBtn = document.getElementById('compRandomBtn');

    const baseCard = document.getElementById('compBaseCard');
    const baseHexEl = document.getElementById('compBaseHex');
    const baseHslEl = document.getElementById('compBaseHsl');
    const baseTag = document.getElementById('compBaseTag');

    const oppCard = document.getElementById('compOppCard');
    const oppHexEl = document.getElementById('compOppHex');
    const oppHslEl = document.getElementById('compOppHsl');
    const oppTag = document.getElementById('compOppTag');

    const splitGrid = document.getElementById('compSplitGrid');
    const previewBox = document.getElementById('compPreviewBox');
    const previewBtn = document.getElementById('compPreviewBtn');

    const copyBothBtn = document.getElementById('compCopyBoth');
    const copyCssBtn = document.getElementById('compCopyCss');
    const copyTailwindBtn = document.getElementById('compCopyTailwind');

    window.currentPair = { base: {}, comp: {}, split: [] };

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
        const compH = (hsl.h + 180) % 360;
        const compRgb = hslToRgb(compH, hsl.s, hsl.l);
        const compHex = rgbToHex(compRgb.r, compRgb.g, compRgb.b);

        const baseHex = rgbToHex(rgb.r, rgb.g, rgb.b);

        currentPair.base = { hex: baseHex, rgb, hsl };
        currentPair.comp = { hex: compHex, rgb: compRgb, hsl: { h: compH, s: hsl.s, l: hsl.l } };

        // Card 1
        const yiq1 = ((rgb.r * 299) + (rgb.g * 587) + (rgb.b * 114)) / 1000;
        const text1 = yiq1 >= 128 ? '#0f172a' : '#ffffff';
        baseCard.style.background = baseHex;
        baseCard.style.color = text1;
        baseTag.style.background = yiq1 >= 128 ? 'rgba(0,0,0,0.08)' : 'rgba(255,255,255,0.2)';
        baseHexEl.textContent = baseHex;
        baseHslEl.textContent = `hsl(${hsl.h}°, ${hsl.s}%, ${hsl.l}%)`;

        // Card 2
        const yiq2 = ((compRgb.r * 299) + (compRgb.g * 587) + (compRgb.b * 114)) / 1000;
        const text2 = yiq2 >= 128 ? '#0f172a' : '#ffffff';
        oppCard.style.background = compHex;
        oppCard.style.color = text2;
        oppTag.style.background = yiq2 >= 128 ? 'rgba(0,0,0,0.08)' : 'rgba(255,255,255,0.2)';
        oppHexEl.textContent = compHex;
        oppHslEl.textContent = `hsl(${compH}°, ${hsl.s}%, ${hsl.l}%)`;

        // Split-Complementary
        const split1H = (hsl.h + 150) % 360;
        const split2H = (hsl.h + 210) % 360;
        const s1Rgb = hslToRgb(split1H, hsl.s, hsl.l);
        const s2Rgb = hslToRgb(split2H, hsl.s, hsl.l);
        const s1Hex = rgbToHex(s1Rgb.r, s1Rgb.g, s1Rgb.b);
        const s2Hex = rgbToHex(s2Rgb.r, s2Rgb.g, s2Rgb.b);

        currentPair.split = [
            { label: 'Base', hex: baseHex, rgb },
            { label: 'Split 1 (150°)', hex: s1Hex, rgb: s1Rgb },
            { label: 'Split 2 (210°)', hex: s2Hex, rgb: s2Rgb }
        ];

        splitGrid.innerHTML = currentPair.split.map(item => {
            const yiq = ((item.rgb.r * 299) + (item.rgb.g * 587) + (item.rgb.b * 114)) / 1000;
            const textColor = yiq >= 128 ? '#0f172a' : '#ffffff';

            return `
                <div class="compSplitCard" style="background: ${item.hex}; color: ${textColor};" onclick="copyCard('${item.hex}', this)">
                    <div class="compSplitDeg">${item.label}</div>
                    <div class="compSplitHex">${item.hex}</div>
                </div>
            `;
        }).join('');

        // UI Preview
        previewBox.style.background = baseHex;
        previewBox.style.color = text1;
        previewBtn.style.background = compHex;
        previewBtn.style.color = text2;

        if (hex.length === 6 || (hex.startsWith('#') && hex.length === 7)) {
            picker.value = baseHex;
        }
    }

    window.copyCard = function(hex, card) {
        navigator.clipboard.writeText(hex).then(() => {
            const hexEl = card.querySelector('.compDuoHex, .compSplitHex');
            if (hexEl) {
                const orig = hexEl.textContent;
                hexEl.textContent = 'COPIED!';
                setTimeout(() => { hexEl.textContent = orig; }, 1200);
            }
        });
    };

    copyBothBtn.addEventListener('click', function() {
        const str = `${currentPair.base.hex}, ${currentPair.comp.hex}`;
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyBothBtn.innerHTML;
            copyBothBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyBothBtn.innerHTML = orig; }, 1500);
        });
    });

    copyCssBtn.addEventListener('click', function() {
        const str = `:root {\n  --color-primary: ${currentPair.base.hex};\n  --color-complement: ${currentPair.comp.hex};\n}`;
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyCssBtn.innerHTML;
            copyCssBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyCssBtn.innerHTML = orig; }, 1500);
        });
    });

    copyTailwindBtn.addEventListener('click', function() {
        const str = `bg-[${currentPair.base.hex}] text-[${currentPair.comp.hex}]`;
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
