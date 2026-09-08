@extends('layouts.app', ['title' => 'Color Contrast Checker - WCAG 2.1 AA & AAA Compliance Tool', 'platforms' => $platforms])

@section('content')
<style>
    .cccWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .cccHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .cccBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.15) 0%, rgba(59, 130, 246, 0.15) 100%);
        color: #059669;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .cccTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .cccSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .cccCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dual Color Input Section */
    .cccInputsGrid {
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        gap: 16px;
        align-items: center;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .cccInputsGrid { grid-template-columns: 1fr; }
    }
    .cccColorBox {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px 20px;
        background: #f8fafc;
    }
    .cccColorBoxHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    .cccColorLabel {
        font-size: 13px;
        font-weight: 800;
        color: #0f172a;
    }
    .cccInputRow {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .cccPicker {
        width: 44px;
        height: 40px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .cccTextInput {
        flex: 1;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
    }
    .cccTextInput:focus { border-color: #059669; }

    .cccSwapBtn {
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
    .cccSwapBtn:hover {
        background: #059669;
        color: #ffffff;
        border-color: #059669;
        transform: rotate(180deg);
    }

    /* Score Ratio Banner */
    .cccRatioBanner {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
        background: #0f172a;
        color: #ffffff;
    }
    .cccRatioScore {
        font-size: 48px;
        font-weight: 900;
        letter-spacing: -0.03em;
        line-height: 1;
    }
    .cccRatioSummary {
        font-size: 13.5px;
        opacity: 0.9;
        margin-top: 6px;
    }

    /* WCAG Compliance Matrix */
    .cccMatrixGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .cccMatrixGrid { grid-template-columns: 1fr; }
    }
    .cccMatrixCard {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        background: #f8fafc;
    }
    .cccMatrixTitle {
        font-size: 13.5px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .cccRuleRow {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-top: 1px solid #e2e8f0;
        font-size: 12.5px;
    }
    .cccRuleLabel {
        color: #475569;
        font-weight: 600;
    }
    .cccBadgePass {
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
    .cccBadgeFail {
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

    /* Live Preview Section */
    .cccSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .cccPreviewBox {
        border-radius: 16px;
        padding: 28px;
        border: 1px solid #e2e8f0;
        margin-bottom: 24px;
        transition: all 0.2s;
    }

    .cccGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .cccGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="cccWrap">
    <div class="cccHeader">
        <div class="cccBadge"><i class="fas fa-universal-access"></i> WCAG 2.1 Accessibility Evaluator</div>
        <h1 class="cccTitle">Color Contrast Checker</h1>
        <p class="cccSub">Verify whether your text and background color combinations pass Web Content Accessibility Guidelines (WCAG 2.1) Level AA and AAA standards.</p>
    </div>

    <div class="cccCard">
        <!-- Dual Color Inputs -->
        <div class="cccInputsGrid">
            <!-- Text Color -->
            <div class="cccColorBox">
                <div class="cccColorBoxHeader">
                    <span class="cccColorLabel">Text (Foreground) Color</span>
                </div>
                <div class="cccInputRow">
                    <input type="color" id="cccFgPicker" class="cccPicker" value="#0F172A">
                    <input type="text" id="cccFgInput" class="cccTextInput" value="#0F172A" spellcheck="false">
                </div>
            </div>

            <!-- Swap Button -->
            <button type="button" class="cccSwapBtn" id="cccSwapBtn" title="Swap Foreground and Background">
                <i class="fas fa-arrow-right-arrow-left"></i>
            </button>

            <!-- Background Color -->
            <div class="cccColorBox">
                <div class="cccColorBoxHeader">
                    <span class="cccColorLabel">Background Color</span>
                </div>
                <div class="cccInputRow">
                    <input type="color" id="cccBgPicker" class="cccPicker" value="#FFFFFF">
                    <input type="text" id="cccBgInput" class="cccTextInput" value="#FFFFFF" spellcheck="false">
                </div>
            </div>
        </div>

        <!-- Ratio Score Banner -->
        <div class="cccRatioBanner" id="cccRatioBanner">
            <div>
                <div class="cccRatioScore" id="cccRatioDisplay">21.00 : 1</div>
                <div class="cccRatioSummary" id="cccRatioSummary">Excellent contrast ratio. Passes all accessibility requirements.</div>
            </div>
            <div style="text-align: right;">
                <div style="font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; opacity: 0.8;">Overall Rating</div>
                <div style="font-size: 24px; font-weight: 900; color: #4ade80;" id="cccOverallRating">PASS AAA</div>
            </div>
        </div>

        <!-- WCAG Compliance Matrix -->
        <div class="cccSectionTitle">WCAG 2.1 Compliance Matrix</div>
        <div class="cccMatrixGrid">
            <!-- Normal Text -->
            <div class="cccMatrixCard">
                <div class="cccMatrixTitle">
                    <span><i class="fas fa-font"></i> Normal Text (&lt; 18pt)</span>
                </div>
                <div class="cccRuleRow">
                    <span class="cccRuleLabel">Level AA (Min 4.5:1)</span>
                    <span id="cccNormalAA" class="cccBadgePass"><i class="fas fa-check"></i> PASS</span>
                </div>
                <div class="cccRuleRow">
                    <span class="cccRuleLabel">Level AAA (Min 7.0:1)</span>
                    <span id="cccNormalAAA" class="cccBadgePass"><i class="fas fa-check"></i> PASS</span>
                </div>
            </div>

            <!-- Large Text -->
            <div class="cccMatrixCard">
                <div class="cccMatrixTitle">
                    <span><i class="fas fa-heading"></i> Large Text (18pt+ / Bold 14pt+)</span>
                </div>
                <div class="cccRuleRow">
                    <span class="cccRuleLabel">Level AA (Min 3.0:1)</span>
                    <span id="cccLargeAA" class="cccBadgePass"><i class="fas fa-check"></i> PASS</span>
                </div>
                <div class="cccRuleRow">
                    <span class="cccRuleLabel">Level AAA (Min 4.5:1)</span>
                    <span id="cccLargeAAA" class="cccBadgePass"><i class="fas fa-check"></i> PASS</span>
                </div>
            </div>

            <!-- UI Components & Graphics -->
            <div class="cccMatrixCard">
                <div class="cccMatrixTitle">
                    <span><i class="fas fa-icons"></i> UI Components & Icons</span>
                </div>
                <div class="cccRuleRow">
                    <span class="cccRuleLabel">Level AA (Min 3.0:1)</span>
                    <span id="cccUiAA" class="cccBadgePass"><i class="fas fa-check"></i> PASS</span>
                </div>
                <div class="cccRuleRow">
                    <span class="cccRuleLabel">WCAG 2.1 Requirement</span>
                    <span style="font-size: 11px; font-weight: 700; color: #64748b;">3.0:1 Required</span>
                </div>
            </div>
        </div>

        <!-- Live Preview Box -->
        <div class="cccSectionTitle">Live Typography & UI Preview</div>
        <div class="cccPreviewBox" id="cccPreviewBox">
            <h2 style="margin: 0 0 10px; font-size: 26px; font-weight: 800;" id="cccPrevHeading">The Quick Brown Fox Jumps Over The Lazy Dog</h2>
            <p style="margin: 0 0 16px; font-size: 14.5px; line-height: 1.6;" id="cccPrevBody">
                Accessible color choices ensure that individuals with visual impairments, color blindness, or viewing on low-contrast mobile screens under bright sunlight can effortlessly read and navigate your interface.
            </p>
            <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                <button type="button" id="cccPrevBtn" style="padding: 10px 20px; border-radius: 8px; font-weight: 800; font-size: 13.5px; cursor: pointer; border: 2px solid currentColor; background: transparent;">
                    UI Button Element
                </button>
                <span style="font-size: 12px; font-weight: 700;">14px Regular UI Caption Text</span>
            </div>
        </div>

        <div class="cccGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #059669;"></i> WCAG 2.1 Contrast Standards Guide</h4>
            <ul class="cccGuideList">
                <li><strong>Normal Body Text (AA):</strong> Minimum <strong>4.5 : 1</strong> contrast ratio.</li>
                <li><strong>Normal Body Text (AAA):</strong> Minimum <strong>7.0 : 1</strong> contrast ratio.</li>
                <li><strong>Large Headers (AA):</strong> Minimum <strong>3.0 : 1</strong> contrast ratio for text 18pt+ or bold 14pt+.</li>
                <li><strong>UI Components & Form Fields:</strong> Minimum <strong>3.0 : 1</strong> contrast ratio against adjacent surfaces.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fgInput = document.getElementById('cccFgInput');
    const fgPicker = document.getElementById('cccFgPicker');
    const bgInput = document.getElementById('cccBgInput');
    const bgPicker = document.getElementById('cccBgPicker');
    const swapBtn = document.getElementById('cccSwapBtn');

    const ratioDisplay = document.getElementById('cccRatioDisplay');
    const ratioSummary = document.getElementById('cccRatioSummary');
    const overallRating = document.getElementById('cccOverallRating');

    const normalAA = document.getElementById('cccNormalAA');
    const normalAAA = document.getElementById('cccNormalAAA');
    const largeAA = document.getElementById('cccLargeAA');
    const largeAAA = document.getElementById('cccLargeAAA');
    const uiAA = document.getElementById('cccUiAA');

    const previewBox = document.getElementById('cccPreviewBox');
    const prevHeading = document.getElementById('cccPrevHeading');
    const prevBody = document.getElementById('cccPrevBody');
    const prevBtn = document.getElementById('cccPrevBtn');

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
            el.className = 'cccBadgePass';
            el.innerHTML = '<i class="fas fa-check"></i> PASS';
        } else {
            el.className = 'cccBadgeFail';
            el.innerHTML = '<i class="fas fa-times"></i> FAIL';
        }
    }

    function evaluate() {
        const fgHex = fgInput.value.trim();
        const bgHex = bgInput.value.trim();

        const fgRgb = hexToRgb(fgHex);
        const bgRgb = hexToRgb(bgHex);

        if (!fgRgb || !bgRgb) return;

        // Sync pickers if valid
        if (fgHex.startsWith('#') && fgHex.length === 7) fgPicker.value = fgHex;
        if (bgHex.startsWith('#') && bgHex.length === 7) bgPicker.value = bgHex;

        const ratio = calculateContrast(fgRgb, bgRgb);
        const formatted = ratio.toFixed(2) + ' : 1';
        ratioDisplay.textContent = formatted;

        // Evaluations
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

        // Live Preview Box
        previewBox.style.background = bgHex;
        previewBox.style.color = fgHex;
        prevBtn.style.borderColor = fgHex;
        prevBtn.style.color = fgHex;
    }

    swapBtn.addEventListener('click', function() {
        const temp = fgInput.value;
        fgInput.value = bgInput.value;
        bgInput.value = temp;

        fgPicker.value = fgInput.value;
        bgPicker.value = bgInput.value;
        evaluate();
    });

    fgInput.addEventListener('input', evaluate);
    bgInput.addEventListener('input', evaluate);

    fgPicker.addEventListener('input', function() {
        fgInput.value = fgPicker.value.toUpperCase();
        evaluate();
    });

    bgPicker.addEventListener('input', function() {
        bgInput.value = bgPicker.value.toUpperCase();
        evaluate();
    });

    evaluate();
});
</script>
@endsection
