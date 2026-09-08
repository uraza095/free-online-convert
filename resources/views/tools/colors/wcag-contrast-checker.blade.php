@extends('layouts.app', ['title' => 'WCAG Contrast Checker - Real-Time Accessibility Analyzer & Auto-Fixer', 'platforms' => $platforms])

@section('content')
<style>
    .wccWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .wccHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .wccBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.15) 0%, rgba(16, 185, 129, 0.15) 100%);
        color: #2563eb;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .wccTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .wccSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .wccCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dual Color Input Section */
    .wccInputsGrid {
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        gap: 16px;
        align-items: start;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .wccInputsGrid { grid-template-columns: 1fr; }
    }
    .wccColorBox {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px 20px;
        background: #f8fafc;
    }
    .wccColorLabel {
        font-size: 13px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 10px;
        display: block;
    }
    .wccInputRow {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 12px;
    }
    .wccPicker {
        width: 44px;
        height: 40px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .wccTextInput {
        flex: 1;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
    }
    .wccTextInput:focus { border-color: #2563eb; }

    /* Lightness Slider */
    .wccSliderRow {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
    }
    .wccSlider {
        flex: 1;
        accent-color: #2563eb;
        cursor: pointer;
    }

    .wccSwapBtn {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #475569;
        cursor: pointer;
        display: grid;
        place-items: center;
        font-size: 15px;
        transition: all 0.15s;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        margin-top: 40px;
    }
    @media (max-width: 768px) {
        .wccSwapBtn { margin: 0 auto; }
    }
    .wccSwapBtn:hover {
        background: #2563eb;
        color: #ffffff;
        border-color: #2563eb;
        transform: rotate(180deg);
    }

    /* Score Ratio Banner */
    .wccRatioBanner {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
        background: #0f172a;
        color: #ffffff;
        gap: 16px;
    }
    .wccRatioScore {
        font-size: 48px;
        font-weight: 900;
        letter-spacing: -0.03em;
        line-height: 1;
    }
    .wccRatioSummary {
        font-size: 13.5px;
        opacity: 0.9;
        margin-top: 6px;
    }

    .wccFixBtn {
        padding: 10px 18px;
        border-radius: 8px;
        border: none;
        background: #2563eb;
        color: #ffffff;
        font-size: 13px;
        font-weight: 800;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s;
    }
    .wccFixBtn:hover {
        background: #1d4ed8;
        transform: translateY(-1px);
    }

    /* WCAG Compliance Matrix */
    .wccSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .wccMatrixGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .wccMatrixGrid { grid-template-columns: 1fr; }
    }
    .wccMatrixCard {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        background: #f8fafc;
    }
    .wccMatrixTitle {
        font-size: 13.5px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .wccRuleRow {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-top: 1px solid #e2e8f0;
        font-size: 12.5px;
    }
    .wccRuleLabel {
        color: #475569;
        font-weight: 600;
    }
    .wccBadgePass {
        background: #dcfce7;
        color: #15803d;
        font-weight: 800;
        font-size: 11px;
        padding: 3px 8px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .wccBadgeFail {
        background: #fee2e2;
        color: #b91c1c;
        font-weight: 800;
        font-size: 11px;
        padding: 3px 8px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    /* Live Preview Box */
    .wccPreviewBox {
        border-radius: 16px;
        padding: 28px;
        border: 1px solid #e2e8f0;
        margin-bottom: 24px;
        transition: all 0.2s;
    }

    .wccGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .wccGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="wccWrap">
    <div class="wccHeader">
        <div class="wccBadge"><i class="fas fa-universal-access"></i> Web Accessibility Compliance Engine</div>
        <h1 class="wccTitle">WCAG Contrast Checker</h1>
        <p class="wccSub">Evaluate and auto-fix color pairs to guarantee compliance with WCAG 2.1 AA and AAA standards. Adjust luminance sliders in real time for effortless accessibility tuning.</p>
    </div>

    <div class="wccCard">
        <!-- Dual Color Inputs with Sliders -->
        <div class="wccInputsGrid">
            <!-- Foreground -->
            <div class="wccColorBox">
                <span class="wccColorLabel">Text (Foreground) Color</span>
                <div class="wccInputRow">
                    <input type="color" id="wccFgPicker" class="wccPicker" value="#1E293B">
                    <input type="text" id="wccFgInput" class="wccTextInput" value="#1E293B" spellcheck="false">
                </div>
                <div class="wccSliderRow">
                    <span>Lightness:</span>
                    <input type="range" id="wccFgSlider" class="wccSlider" min="0" max="100" value="18">
                    <span id="wccFgLumVal" style="width: 35px; text-align: right;">18%</span>
                </div>
            </div>

            <!-- Swap Button -->
            <button type="button" class="wccSwapBtn" id="wccSwapBtn" title="Swap Foreground and Background">
                <i class="fas fa-arrow-right-arrow-left"></i>
            </button>

            <!-- Background -->
            <div class="wccColorBox">
                <span class="wccColorLabel">Background Surface Color</span>
                <div class="wccInputRow">
                    <input type="color" id="wccBgPicker" class="wccPicker" value="#FFFFFF">
                    <input type="text" id="wccBgInput" class="wccTextInput" value="#FFFFFF" spellcheck="false">
                </div>
                <div class="wccSliderRow">
                    <span>Lightness:</span>
                    <input type="range" id="wccBgSlider" class="wccSlider" min="0" max="100" value="100">
                    <span id="wccBgLumVal" style="width: 35px; text-align: right;">100%</span>
                </div>
            </div>
        </div>

        <!-- Ratio Score Banner -->
        <div class="wccRatioBanner" id="wccRatioBanner">
            <div>
                <div class="wccRatioScore" id="wccRatioDisplay">15.50 : 1</div>
                <div class="wccRatioSummary" id="wccRatioSummary">Meets WCAG 2.1 Level AAA requirements.</div>
            </div>
            <div style="text-align: right; display: flex; flex-direction: column; align-items: flex-end; gap: 8px;">
                <div style="font-size: 24px; font-weight: 900; color: #4ade80;" id="wccOverallRating">PASS AAA</div>
                <button type="button" class="wccFixBtn" id="wccAutoFixBtn">
                    <i class="fas fa-wand-magic-sparkles"></i> Auto-Fix to AAA
                </button>
            </div>
        </div>

        <!-- WCAG Compliance Matrix -->
        <div class="wccSectionTitle">WCAG 2.1 Compliance Matrix</div>
        <div class="wccMatrixGrid">
            <!-- Normal Text -->
            <div class="wccMatrixCard">
                <div class="wccMatrixTitle">
                    <span><i class="fas fa-font"></i> Normal Text (&lt; 18pt)</span>
                </div>
                <div class="wccRuleRow">
                    <span class="wccRuleLabel">Level AA (Min 4.5:1)</span>
                    <span id="wccNormalAA" class="wccBadgePass"><i class="fas fa-check"></i> PASS</span>
                </div>
                <div class="wccRuleRow">
                    <span class="wccRuleLabel">Level AAA (Min 7.0:1)</span>
                    <span id="wccNormalAAA" class="wccBadgePass"><i class="fas fa-check"></i> PASS</span>
                </div>
            </div>

            <!-- Large Text -->
            <div class="wccMatrixCard">
                <div class="wccMatrixTitle">
                    <span><i class="fas fa-heading"></i> Large Text (18pt+ / Bold 14pt+)</span>
                </div>
                <div class="wccRuleRow">
                    <span class="wccRuleLabel">Level AA (Min 3.0:1)</span>
                    <span id="wccLargeAA" class="wccBadgePass"><i class="fas fa-check"></i> PASS</span>
                </div>
                <div class="wccRuleRow">
                    <span class="wccRuleLabel">Level AAA (Min 4.5:1)</span>
                    <span id="wccLargeAAA" class="wccBadgePass"><i class="fas fa-check"></i> PASS</span>
                </div>
            </div>

            <!-- UI Components & Graphics -->
            <div class="wccMatrixCard">
                <div class="wccMatrixTitle">
                    <span><i class="fas fa-icons"></i> UI Components & Form Fields</span>
                </div>
                <div class="wccRuleRow">
                    <span class="wccRuleLabel">Level AA (Min 3.0:1)</span>
                    <span id="wccUiAA" class="wccBadgePass"><i class="fas fa-check"></i> PASS</span>
                </div>
                <div class="wccRuleRow">
                    <span class="wccRuleLabel">WCAG 2.1 Criteria</span>
                    <span style="font-size: 11px; font-weight: 700; color: #64748b;">3.0:1 Threshold</span>
                </div>
            </div>
        </div>

        <!-- Live Preview Box -->
        <div class="wccSectionTitle">Live Typography & UI Preview</div>
        <div class="wccPreviewBox" id="wccPreviewBox">
            <h2 style="margin: 0 0 10px; font-size: 26px; font-weight: 800;" id="wccPrevHeading">Accessible Digital Experience</h2>
            <p style="margin: 0 0 16px; font-size: 14.5px; line-height: 1.6;" id="wccPrevBody">
                Adhering to WCAG guidelines guarantees that your digital application is easily legible for individuals with low vision, color blindness, and elderly users on any mobile display.
            </p>
            <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                <button type="button" id="wccPrevBtn" style="padding: 10px 20px; border-radius: 8px; font-weight: 800; font-size: 13.5px; cursor: pointer; border: 2px solid currentColor; background: transparent;">
                    Action Button
                </button>
                <span style="font-size: 12px; font-weight: 700;">14px Standard Secondary Label</span>
            </div>
        </div>

        <div class="wccGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #2563eb;"></i> WCAG 2.1 Accessibility Levels</h4>
            <ul class="wccGuideList">
                <li><strong>Level AA:</strong> The legal baseline required by the Americans with Disabilities Act (ADA), Section 508, and European EN 301 549 standards.</li>
                <li><strong>Level AAA:</strong> The highest standard of visual accessibility recommended for dedicated content portals, medical interfaces, and government portals.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fgInput = document.getElementById('wccFgInput');
    const fgPicker = document.getElementById('wccFgPicker');
    const fgSlider = document.getElementById('wccFgSlider');
    const fgLumVal = document.getElementById('wccFgLumVal');

    const bgInput = document.getElementById('wccBgInput');
    const bgPicker = document.getElementById('wccBgPicker');
    const bgSlider = document.getElementById('wccBgSlider');
    const bgLumVal = document.getElementById('wccBgLumVal');

    const swapBtn = document.getElementById('wccSwapBtn');
    const autoFixBtn = document.getElementById('wccAutoFixBtn');

    const ratioDisplay = document.getElementById('wccRatioDisplay');
    const ratioSummary = document.getElementById('wccRatioSummary');
    const overallRating = document.getElementById('wccOverallRating');

    const normalAA = document.getElementById('wccNormalAA');
    const normalAAA = document.getElementById('wccNormalAAA');
    const largeAA = document.getElementById('wccLargeAA');
    const largeAAA = document.getElementById('wccLargeAAA');
    const uiAA = document.getElementById('wccUiAA');

    const previewBox = document.getElementById('wccPreviewBox');
    const prevBtn = document.getElementById('wccPrevBtn');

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

    function getLuminance(rgb) {
        const a = [rgb.r, rgb.g, rgb.b].map(v => {
            v /= 255;
            return v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4);
        });
        return a[0] * 0.2126 + a[1] * 0.7152 + a[2] * 0.0722;
    }

    function calculateContrast(rgb1, rgb2) {
        const lum1 = getLuminance(rgb1);
        const lum2 = getLuminance(rgb2);
        const brightest = Math.max(lum1, lum2);
        const darkest = Math.min(lum1, lum2);
        return (brightest + 0.05) / (darkest + 0.05);
    }

    function updateBadge(el, pass) {
        if (pass) {
            el.className = 'wccBadgePass';
            el.innerHTML = '<i class="fas fa-check"></i> PASS';
        } else {
            el.className = 'wccBadgeFail';
            el.innerHTML = '<i class="fas fa-times"></i> FAIL';
        }
    }

    function evaluate() {
        const fgHex = fgInput.value.trim();
        const bgHex = bgInput.value.trim();

        const fgRgb = hexToRgb(fgHex);
        const bgRgb = hexToRgb(bgHex);

        if (!fgRgb || !bgRgb) return;

        if (fgHex.startsWith('#') && fgHex.length === 7) fgPicker.value = fgHex;
        if (bgHex.startsWith('#') && bgHex.length === 7) bgPicker.value = bgHex;

        const fgHsl = rgbToHsl(fgRgb.r, fgRgb.g, fgRgb.b);
        const bgHsl = rgbToHsl(bgRgb.r, bgRgb.g, bgRgb.b);

        fgSlider.value = fgHsl.l;
        fgLumVal.textContent = fgHsl.l + '%';
        bgSlider.value = bgHsl.l;
        bgLumVal.textContent = bgHsl.l + '%';

        const ratio = calculateContrast(fgRgb, bgRgb);
        ratioDisplay.textContent = ratio.toFixed(2) + ' : 1';

        const passNormalAA = ratio >= 4.5;
        const passNormalAAA = ratio >= 7.0;
        const passLargeAA = ratio >= 3.0;
        const passLargeAAA = ratio >= 4.5;
        const passUiAA = ratio >= 3.0;

        updateBadge(normalAA, passNormalAA);
        updateBadge(normalAAA, passNormalAAA);
        updateBadge(largeAA, passLargeAA);
        updateBadge(largeAAA, passLargeAAA);
        updateBadge(uiAA, passUiAA);

        if (passNormalAAA) {
            overallRating.textContent = 'PASS AAA';
            overallRating.style.color = '#4ade80';
            ratioSummary.textContent = 'Passes all WCAG 2.1 Level AAA requirements for all text and UI elements.';
        } else if (passNormalAA) {
            overallRating.textContent = 'PASS AA';
            overallRating.style.color = '#38bdf8';
            ratioSummary.textContent = 'Passes standard WCAG 2.1 Level AA requirements for normal body text and UI.';
        } else if (passLargeAA) {
            overallRating.textContent = 'PASS (LARGE ONLY)';
            overallRating.style.color = '#fbbf24';
            ratioSummary.textContent = 'Only acceptable for large 18pt+ headings and decorative UI elements.';
        } else {
            overallRating.textContent = 'FAIL';
            overallRating.style.color = '#f87171';
            ratioSummary.textContent = 'Fails WCAG accessibility guidelines. Insufficient contrast for readable text.';
        }

        previewBox.style.background = bgHex;
        previewBox.style.color = fgHex;
        prevBtn.style.borderColor = fgHex;
        prevBtn.style.color = fgHex;
    }

    fgSlider.addEventListener('input', function() {
        const fgRgb = hexToRgb(fgInput.value.trim()) || {r:0,g:0,b:0};
        const hsl = rgbToHsl(fgRgb.r, fgRgb.g, fgRgb.b);
        hsl.l = parseInt(fgSlider.value);
        const newRgb = hslToRgb(hsl.h, hsl.s, hsl.l);
        const newHex = rgbToHex(newRgb.r, newRgb.g, newRgb.b);
        fgInput.value = newHex;
        evaluate();
    });

    bgSlider.addEventListener('input', function() {
        const bgRgb = hexToRgb(bgInput.value.trim()) || {r:255,g:255,b:255};
        const hsl = rgbToHsl(bgRgb.r, bgRgb.g, bgRgb.b);
        hsl.l = parseInt(bgSlider.value);
        const newRgb = hslToRgb(hsl.h, hsl.s, hsl.l);
        const newHex = rgbToHex(newRgb.r, newRgb.g, newRgb.b);
        bgInput.value = newHex;
        evaluate();
    });

    autoFixBtn.addEventListener('click', function() {
        const bgRgb = hexToRgb(bgInput.value.trim()) || {r:255,g:255,b:255};
        const bgLum = getLuminance(bgRgb);
        const fgRgb = hexToRgb(fgInput.value.trim()) || {r:0,g:0,b:0};
        const fgHsl = rgbToHsl(fgRgb.r, fgRgb.g, fgRgb.b);

        if (bgLum > 0.5) {
            // Darken foreground until >= 7.0
            for (let l = fgHsl.l; l >= 0; l--) {
                const testRgb = hslToRgb(fgHsl.h, fgHsl.s, l);
                if (calculateContrast(testRgb, bgRgb) >= 7.0) {
                    fgInput.value = rgbToHex(testRgb.r, testRgb.g, testRgb.b);
                    break;
                }
            }
        } else {
            // Lighten foreground until >= 7.0
            for (let l = fgHsl.l; l <= 100; l++) {
                const testRgb = hslToRgb(fgHsl.h, fgHsl.s, l);
                if (calculateContrast(testRgb, bgRgb) >= 7.0) {
                    fgInput.value = rgbToHex(testRgb.r, testRgb.g, testRgb.b);
                    break;
                }
            }
        }
        evaluate();
    });

    swapBtn.addEventListener('click', function() {
        const temp = fgInput.value;
        fgInput.value = bgInput.value;
        bgInput.value = temp;
        evaluate();
    });

    fgInput.addEventListener('input', evaluate);
    bgInput.addEventListener('input', evaluate);
    fgPicker.addEventListener('input', function() { fgInput.value = fgPicker.value.toUpperCase(); evaluate(); });
    bgPicker.addEventListener('input', function() { bgInput.value = bgPicker.value.toUpperCase(); evaluate(); });

    evaluate();
});
</script>
@endsection
