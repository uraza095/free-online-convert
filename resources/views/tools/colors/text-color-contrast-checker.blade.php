@extends('layouts.app', ['title' => 'Text Color Contrast Checker - Multi-Size Font Readability Analyzer', 'platforms' => $platforms])

@section('content')
<style>
    .tccWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .tccHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .tccBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.15) 0%, rgba(147, 51, 234, 0.15) 100%);
        color: #4f46e5;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .tccTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .tccSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .tccCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dual Color Input Section */
    .tccInputsGrid {
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        gap: 16px;
        align-items: center;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .tccInputsGrid { grid-template-columns: 1fr; }
    }
    .tccColorBox {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px 20px;
        background: #f8fafc;
    }
    .tccColorLabel {
        font-size: 13px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 10px;
        display: block;
    }
    .tccInputRow {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .tccPicker {
        width: 44px;
        height: 40px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .tccTextInput {
        flex: 1;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
    }
    .tccTextInput:focus { border-color: #4f46e5; }

    .tccSwapBtn {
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
    .tccSwapBtn:hover {
        background: #4f46e5;
        color: #ffffff;
        border-color: #4f46e5;
        transform: rotate(180deg);
    }

    /* Score Ratio Banner */
    .tccRatioBanner {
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
    .tccRatioScore {
        font-size: 48px;
        font-weight: 900;
        letter-spacing: -0.03em;
        line-height: 1;
    }
    .tccRatioSummary {
        font-size: 13.5px;
        opacity: 0.9;
        margin-top: 6px;
    }

    /* Typography Scale Hierarchy Visualizer */
    .tccSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .tccScaleBox {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 28px;
        margin-bottom: 24px;
        display: flex;
        flex-direction: column;
        gap: 20px;
        transition: all 0.2s;
    }
    .tccScaleRow {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        padding-bottom: 16px;
        border-bottom: 1px solid rgba(0,0,0,0.06);
        gap: 16px;
        flex-wrap: wrap;
    }
    .tccScaleRow:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    .tccScaleMeta {
        font-size: 11.5px;
        font-weight: 800;
        text-transform: uppercase;
        opacity: 0.7;
        width: 140px;
        flex-shrink: 0;
    }
    .tccScaleSample {
        flex: 1;
        line-height: 1.3;
    }

    .tccGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .tccGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="tccWrap">
    <div class="tccHeader">
        <div class="tccBadge"><i class="fas fa-text-size"></i> Typography Readability Matrix</div>
        <h1 class="tccTitle">Text Color Contrast Checker</h1>
        <p class="tccSub">Analyze typography legibility across multiple font sizes, line heights, and font weights to ensure optimal reading comfort for web applications and digital publications.</p>
    </div>

    <div class="tccCard">
        <!-- Dual Color Inputs -->
        <div class="tccInputsGrid">
            <!-- Text Color -->
            <div class="tccColorBox">
                <span class="tccColorLabel">Text (Font) Color</span>
                <div class="tccInputRow">
                    <input type="color" id="tccFgPicker" class="tccPicker" value="#0F172A">
                    <input type="text" id="tccFgInput" class="tccTextInput" value="#0F172A" spellcheck="false">
                </div>
            </div>

            <!-- Swap Button -->
            <button type="button" class="tccSwapBtn" id="tccSwapBtn" title="Swap Colors">
                <i class="fas fa-arrow-right-arrow-left"></i>
            </button>

            <!-- Background Color -->
            <div class="tccColorBox">
                <span class="tccColorLabel">Background Container Color</span>
                <div class="tccInputRow">
                    <input type="color" id="tccBgPicker" class="tccPicker" value="#FFFFFF">
                    <input type="text" id="tccBgInput" class="tccTextInput" value="#FFFFFF" spellcheck="false">
                </div>
            </div>
        </div>

        <!-- Ratio Score Banner -->
        <div class="tccRatioBanner" id="tccRatioBanner">
            <div>
                <div class="tccRatioScore" id="tccRatioDisplay">21.00 : 1</div>
                <div class="tccRatioSummary" id="tccRatioSummary">Optimal reading contrast. Crystal clear at all font sizes.</div>
            </div>
            <div style="text-align: right;">
                <div style="font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; opacity: 0.8;">Readability Status</div>
                <div style="font-size: 24px; font-weight: 900; color: #4ade80;" id="tccOverallRating">EXCELLENT</div>
            </div>
        </div>

        <!-- Typography Size Scale Visualizer -->
        <div class="tccSectionTitle">Typography Hierarchy Legibility Scale</div>
        <div class="tccScaleBox" id="tccScaleBox">
            <!-- 48px Hero Title -->
            <div class="tccScaleRow">
                <div class="tccScaleMeta">48px Display (900)</div>
                <div class="tccScaleSample" style="font-size: 48px; font-weight: 900;">
                    Hero Headline Title
                </div>
            </div>

            <!-- 32px Page Heading -->
            <div class="tccScaleRow">
                <div class="tccScaleMeta">32px Heading (800)</div>
                <div class="tccScaleSample" style="font-size: 32px; font-weight: 800;">
                    Section Main Heading
                </div>
            </div>

            <!-- 20px Subhead -->
            <div class="tccScaleRow">
                <div class="tccScaleMeta">20px Subhead (700)</div>
                <div class="tccScaleSample" style="font-size: 20px; font-weight: 700;">
                    Feature Callout & Subtitle Lead
                </div>
            </div>

            <!-- 16px Body Text -->
            <div class="tccScaleRow">
                <div class="tccScaleMeta">16px Body (400)</div>
                <div class="tccScaleSample" style="font-size: 16px; font-weight: 400; line-height: 1.6;">
                    Primary standard paragraph text used across articles, documentation, and interface explanations for extended continuous reading.
                </div>
            </div>

            <!-- 14px UI Label -->
            <div class="tccScaleRow">
                <div class="tccScaleMeta">14px UI Label (600)</div>
                <div class="tccScaleSample" style="font-size: 14px; font-weight: 600;">
                    Button Text, Input Fields, and Navigation Menu Items
                </div>
            </div>

            <!-- 12px Caption -->
            <div class="tccScaleRow">
                <div class="tccScaleMeta">12px Caption (500)</div>
                <div class="tccScaleSample" style="font-size: 12px; font-weight: 500;">
                    Timestamps, footnote disclaimers, microcopy, and metadata badges.
                </div>
            </div>
        </div>

        <div class="tccGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #4f46e5;"></i> Typography Legibility Best Practices</h4>
            <ul class="tccGuideList">
                <li><strong>Font Size Compensation:</strong> Smaller text ($< 14\text{px}$) requires higher contrast ($> 7:1$) than large bold headers ($> 3:1$) to maintain equivalent optical legibility.</li>
                <li><strong>Font Weight Impact:</strong> Thin/Light weights ($300$ or thinner) reduce apparent contrast; prefer medium ($500$) or bold ($700$) when working with low-contrast palettes.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fgInput = document.getElementById('tccFgInput');
    const fgPicker = document.getElementById('tccFgPicker');
    const bgInput = document.getElementById('tccBgInput');
    const bgPicker = document.getElementById('tccBgPicker');
    const swapBtn = document.getElementById('tccSwapBtn');

    const ratioDisplay = document.getElementById('tccRatioDisplay');
    const ratioSummary = document.getElementById('tccRatioSummary');
    const overallRating = document.getElementById('tccOverallRating');
    const scaleBox = document.getElementById('tccScaleBox');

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

        if (ratio >= 7.0) {
            overallRating.textContent = 'EXCELLENT';
            overallRating.style.color = '#4ade80';
            ratioSummary.textContent = 'Passes AAA standards. Flawless legibility from 12px caption to 48px hero titles.';
        } else if (ratio >= 4.5) {
            overallRating.textContent = 'GOOD (AA)';
            overallRating.style.color = '#38bdf8';
            ratioSummary.textContent = 'Passes AA standards. Highly readable for standard body paragraphs and UI labels.';
        } else if (ratio >= 3.0) {
            overallRating.textContent = 'FAIR (LARGE)';
            overallRating.style.color = '#fbbf24';
            ratioSummary.textContent = 'Acceptable for large headings (18px+), but body text (14-16px) may cause eye strain.';
        } else {
            overallRating.textContent = 'POOR (FAIL)';
            overallRating.style.color = '#f87171';
            ratioSummary.textContent = 'Insufficient contrast. Text is hard to read and fails web accessibility standards.';
        }

        // Apply to scale preview box
        scaleBox.style.background = bgHex;
        scaleBox.style.color = fgHex;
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
