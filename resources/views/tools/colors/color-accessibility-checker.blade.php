@extends('layouts.app', ['title' => 'Color Accessibility Checker - Comprehensive WCAG & Color Blindness Audit', 'platforms' => $platforms])

@section('content')
<style>
    .cacWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .cacHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .cacBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.15) 0%, rgba(6, 182, 212, 0.15) 100%);
        color: #059669;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .cacTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .cacSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .cacCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dual Color Input Section */
    .cacInputsGrid {
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        gap: 16px;
        align-items: center;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .cacInputsGrid { grid-template-columns: 1fr; }
    }
    .cacColorBox {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px 20px;
        background: #f8fafc;
    }
    .cacColorLabel {
        font-size: 13px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 10px;
        display: block;
    }
    .cacInputRow {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .cacPicker {
        width: 44px;
        height: 40px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .cacTextInput {
        flex: 1;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
    }
    .cacTextInput:focus { border-color: #059669; }

    .cacSwapBtn {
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
        margin: 0 auto;
    }
    .cacSwapBtn:hover {
        background: #059669;
        color: #ffffff;
        border-color: #059669;
        transform: rotate(180deg);
    }

    /* Score Ratio Banner */
    .cacRatioBanner {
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
    .cacRatioScore {
        font-size: 48px;
        font-weight: 900;
        letter-spacing: -0.03em;
        line-height: 1;
    }
    .cacRatioSummary {
        font-size: 13.5px;
        opacity: 0.9;
        margin-top: 6px;
    }

    /* Color Blindness Simulator Grid */
    .cacSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .cacCvdGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .cacCvdGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .cacCvdCard {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        background: #f8fafc;
        text-align: center;
    }
    .cacCvdName {
        font-size: 12.5px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .cacCvdType {
        font-size: 11px;
        color: #64748b;
        margin-bottom: 12px;
    }
    .cacCvdPreview {
        border-radius: 10px;
        padding: 16px 12px;
        font-size: 14px;
        font-weight: 800;
        box-shadow: inset 0 0 0 1px rgba(0,0,0,0.06);
    }

    /* WCAG Checklist Grid */
    .cacMatrixGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .cacMatrixGrid { grid-template-columns: 1fr; }
    }
    .cacMatrixCard {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        background: #f8fafc;
    }
    .cacMatrixTitle {
        font-size: 13.5px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .cacRuleRow {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-top: 1px solid #e2e8f0;
        font-size: 12.5px;
    }
    .cacRuleLabel {
        color: #475569;
        font-weight: 600;
    }
    .cacBadgePass {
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
    .cacBadgeFail {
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

    .cacGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .cacGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="cacWrap">
    <div class="cacHeader">
        <div class="cacBadge"><i class="fas fa-eye"></i> Universal Design & CVD Analyzer</div>
        <h1 class="cacTitle">Color Accessibility Checker</h1>
        <p class="cacSub">Audit digital colors against WCAG 2.1 contrast guidelines and simulate real-time visual perception for red-green, blue-yellow, and total color vision deficiencies (CVD).</p>
    </div>

    <div class="cacCard">
        <!-- Dual Color Inputs -->
        <div class="cacInputsGrid">
            <!-- Foreground -->
            <div class="cacColorBox">
                <span class="cacColorLabel">Foreground (Text / Icon)</span>
                <div class="cacInputRow">
                    <input type="color" id="cacFgPicker" class="cacPicker" value="#0F172A">
                    <input type="text" id="cacFgInput" class="cacTextInput" value="#0F172A" spellcheck="false">
                </div>
            </div>

            <!-- Swap Button -->
            <button type="button" class="cacSwapBtn" id="cacSwapBtn" title="Swap Colors">
                <i class="fas fa-arrow-right-arrow-left"></i>
            </button>

            <!-- Background -->
            <div class="cacColorBox">
                <span class="cacColorLabel">Background Container</span>
                <div class="cacInputRow">
                    <input type="color" id="cacBgPicker" class="cacPicker" value="#FFFFFF">
                    <input type="text" id="cacBgInput" class="cacTextInput" value="#FFFFFF" spellcheck="false">
                </div>
            </div>
        </div>

        <!-- Ratio Score Banner -->
        <div class="cacRatioBanner" id="cacRatioBanner">
            <div>
                <div class="cacRatioScore" id="cacRatioDisplay">21.00 : 1</div>
                <div class="cacRatioSummary" id="cacRatioSummary">Optimal visual accessibility score. Passes all WCAG 2.1 checkpoints.</div>
            </div>
            <div style="text-align: right;">
                <div style="font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; opacity: 0.8;">Audit Rating</div>
                <div style="font-size: 24px; font-weight: 900; color: #4ade80;" id="cacOverallRating">PASS AAA</div>
            </div>
        </div>

        <!-- Color Vision Deficiency (CVD) Simulations -->
        <div class="cacSectionTitle">Color Blindness Simulations</div>
        <div class="cacCvdGrid">
            <!-- Protanopia -->
            <div class="cacCvdCard">
                <div class="cacCvdName">Protanopia</div>
                <div class="cacCvdType">Red-Blind (1% Males)</div>
                <div class="cacCvdPreview" id="cacCvdProtan">
                    Sample Text
                </div>
            </div>

            <!-- Deuteranopia -->
            <div class="cacCvdCard">
                <div class="cacCvdName">Deuteranopia</div>
                <div class="cacCvdType">Green-Blind (5% Males)</div>
                <div class="cacCvdPreview" id="cacCvdDeuter">
                    Sample Text
                </div>
            </div>

            <!-- Tritanopia -->
            <div class="cacCvdCard">
                <div class="cacCvdName">Tritanopia</div>
                <div class="cacCvdType">Blue-Blind (Rare)</div>
                <div class="cacCvdPreview" id="cacCvdTritan">
                    Sample Text
                </div>
            </div>

            <!-- Achromatopsia -->
            <div class="cacCvdCard">
                <div class="cacCvdName">Achromatopsia</div>
                <div class="cacCvdType">Monochromacy / Grayscale</div>
                <div class="cacCvdPreview" id="cacCvdAchrom">
                    Sample Text
                </div>
            </div>
        </div>

        <!-- WCAG Compliance Matrix -->
        <div class="cacSectionTitle">WCAG 2.1 Compliance Matrix</div>
        <div class="cacMatrixGrid">
            <!-- Normal Text -->
            <div class="cacMatrixCard">
                <div class="cacMatrixTitle">
                    <span><i class="fas fa-font"></i> Normal Text (&lt; 18pt)</span>
                </div>
                <div class="cacRuleRow">
                    <span class="cacRuleLabel">Level AA (Min 4.5:1)</span>
                    <span id="cacNormalAA" class="cccBadgePass"><i class="fas fa-check"></i> PASS</span>
                </div>
                <div class="cacRuleRow">
                    <span class="cacRuleLabel">Level AAA (Min 7.0:1)</span>
                    <span id="cacNormalAAA" class="cccBadgePass"><i class="fas fa-check"></i> PASS</span>
                </div>
            </div>

            <!-- Large Text -->
            <div class="cacMatrixCard">
                <div class="cacMatrixTitle">
                    <span><i class="fas fa-heading"></i> Large Text (18pt+ / Bold 14pt+)</span>
                </div>
                <div class="cacRuleRow">
                    <span class="cacRuleLabel">Level AA (Min 3.0:1)</span>
                    <span id="cacLargeAA" class="cccBadgePass"><i class="fas fa-check"></i> PASS</span>
                </div>
                <div class="cacRuleRow">
                    <span class="cacRuleLabel">Level AAA (Min 4.5:1)</span>
                    <span id="cacLargeAAA" class="cccBadgePass"><i class="fas fa-check"></i> PASS</span>
                </div>
            </div>

            <!-- UI Components & Graphics -->
            <div class="cacMatrixCard">
                <div class="cacMatrixTitle">
                    <span><i class="fas fa-icons"></i> Graphical Objects & UI</span>
                </div>
                <div class="cacRuleRow">
                    <span class="cacRuleLabel">Level AA (Min 3.0:1)</span>
                    <span id="cacUiAA" class="cccBadgePass"><i class="fas fa-check"></i> PASS</span>
                </div>
                <div class="cacRuleRow">
                    <span class="cacRuleLabel">WCAG Criterion</span>
                    <span style="font-size: 11px; font-weight: 700; color: #64748b;">3.0:1 Minimum</span>
                </div>
            </div>
        </div>

        <div class="cacGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #059669;"></i> Universal Color Accessibility Principles</h4>
            <ul class="cacGuideList">
                <li><strong>Don't Rely on Color Alone:</strong> Use icons, text labels, or underline styling alongside color indicators for status messages, errors, and link states.</li>
                <li><strong>Test With Monochromacy:</strong> If a UI design communicates meaning without color (grayscale luminance alone), it is universally accessible across all visual impairments.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fgInput = document.getElementById('cacFgInput');
    const fgPicker = document.getElementById('cacFgPicker');
    const bgInput = document.getElementById('cacBgInput');
    const bgPicker = document.getElementById('cacBgPicker');
    const swapBtn = document.getElementById('cacSwapBtn');

    const ratioDisplay = document.getElementById('cacRatioDisplay');
    const ratioSummary = document.getElementById('cacRatioSummary');
    const overallRating = document.getElementById('cacOverallRating');

    const normalAA = document.getElementById('cacNormalAA');
    const normalAAA = document.getElementById('cacNormalAAA');
    const largeAA = document.getElementById('cacLargeAA');
    const largeAAA = document.getElementById('cacLargeAAA');
    const uiAA = document.getElementById('cacUiAA');

    const cvdProtan = document.getElementById('cacCvdProtan');
    const cvdDeuter = document.getElementById('cacCvdDeuter');
    const cvdTritan = document.getElementById('cacCvdTritan');
    const cvdAchrom = document.getElementById('cacCvdAchrom');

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

    // Color Blindness Simulation Matrices (Machado et al.)
    function simulateCVD(rgb, type) {
        let r = rgb.r, g = rgb.g, b = rgb.b;
        if (type === 'protan') {
            return {
                r: 0.56667 * r + 0.43333 * g + 0 * b,
                g: 0.55833 * r + 0.44167 * g + 0 * b,
                b: 0 * r + 0.24167 * g + 0.75833 * b
            };
        } else if (type === 'deuter') {
            return {
                r: 0.625 * r + 0.375 * g + 0 * b,
                g: 0.7 * r + 0.3 * g + 0 * b,
                b: 0 * r + 0.3 * g + 0.7 * b
            };
        } else if (type === 'tritan') {
            return {
                r: 0.95 * r + 0.05 * g + 0 * b,
                g: 0 * r + 0.43333 * g + 0.56667 * b,
                b: 0 * r + 0.475 * g + 0.525 * b
            };
        } else if (type === 'achrom') {
            const gray = 0.299 * r + 0.587 * g + 0.114 * b;
            return { r: gray, g: gray, b: gray };
        }
        return rgb;
    }

    function updateBadge(el, pass) {
        if (pass) {
            el.className = 'cacBadgePass';
            el.innerHTML = '<i class="fas fa-check"></i> PASS';
        } else {
            el.className = 'cacBadgeFail';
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

        // CVD Simulations
        const pFg = simulateCVD(fgRgb, 'protan'), pBg = simulateCVD(bgRgb, 'protan');
        cvdProtan.style.color = rgbToHex(pFg.r, pFg.g, pFg.b);
        cvdProtan.style.background = rgbToHex(pBg.r, pBg.g, pBg.b);

        const dFg = simulateCVD(fgRgb, 'deuter'), dBg = simulateCVD(bgRgb, 'deuter');
        cvdDeuter.style.color = rgbToHex(dFg.r, dFg.g, dFg.b);
        cvdDeuter.style.background = rgbToHex(dBg.r, dBg.g, dBg.b);

        const tFg = simulateCVD(fgRgb, 'tritan'), tBg = simulateCVD(bgRgb, 'tritan');
        cvdTritan.style.color = rgbToHex(tFg.r, tFg.g, tFg.b);
        cvdTritan.style.background = rgbToHex(tBg.r, tBg.g, tBg.b);

        const aFg = simulateCVD(fgRgb, 'achrom'), aBg = simulateCVD(bgRgb, 'achrom');
        cvdAchrom.style.color = rgbToHex(aFg.r, aFg.g, aFg.b);
        cvdAchrom.style.background = rgbToHex(aBg.r, aBg.g, aBg.b);
    }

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
