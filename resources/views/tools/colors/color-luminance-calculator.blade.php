@extends('layouts.app', ['title' => 'Color Luminance Calculator - WCAG Relative Luminance & Photopic Y', 'platforms' => $platforms])

@section('content')
<style>
    .clcWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .clcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .clcBadge {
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
    .clcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .clcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .clcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Input Bar */
    .clcInputBar {
        display: flex;
        gap: 16px;
        align-items: center;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px 20px;
        margin-bottom: 24px;
    }
    .clcPicker {
        width: 48px;
        height: 44px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .clcInput {
        width: 140px;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
        outline: none;
    }
    .clcInput:focus { border-color: #059669; }

    /* Main Results Layout */
    .clcResultsGrid {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 24px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .clcResultsGrid { grid-template-columns: 1fr; }
    }
    .clcHeroCard {
        border-radius: 16px;
        padding: 32px 20px;
        text-align: center;
        box-shadow: 0 10px 25px rgba(0,0,0,0.06);
        transition: all 0.2s;
    }
    .clcLumValue {
        font-size: 44px;
        font-weight: 900;
        font-family: monospace;
        letter-spacing: -0.02em;
        margin-bottom: 4px;
    }
    .clcLumTitle {
        font-size: 14px;
        font-weight: 800;
        margin-bottom: 16px;
    }
    .clcHeroBadge {
        display: inline-block;
        padding: 6px 14px;
        border-radius: 99px;
        font-size: 12px;
        font-weight: 800;
    }

    /* Linearized Channels Cards */
    .clcChannelsGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media (max-width: 580px) {
        .clcChannelsGrid { grid-template-columns: 1fr; }
    }
    .clcChannelCard {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        background: #f8fafc;
        text-align: center;
    }
    .clcChannelVal {
        font-size: 20px;
        font-weight: 900;
        font-family: monospace;
        margin-bottom: 4px;
    }
    .clcChannelLabel {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        color: #64748b;
    }

    /* Contrast Pairs Comparison Grid */
    .clcContrastGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }
    @media (max-width: 580px) {
        .clcContrastGrid { grid-template-columns: 1fr; }
    }
    .clcContrastCard {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .clcContrastRatio {
        font-size: 22px;
        font-weight: 900;
        font-family: monospace;
        color: #0f172a;
    }
    .clcContrastLabel {
        font-size: 12px;
        font-weight: 800;
        color: #64748b;
    }

    .clcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .clcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="clcWrap">
    <div class="clcHeader">
        <div class="clcBadge"><i class="fas fa-eye"></i> WCAG 2.1 / ISO Relative Luminance (L)</div>
        <h1 class="clcTitle">Color Luminance Calculator</h1>
        <p class="clcSub">Compute precise relative luminance ($L$) and linearized sRGB spectral components ($R_{\text{lin}}, G_{\text{lin}}, B_{\text{lin}}$) according to WCAG 2.1 and CIE standards.</p>
    </div>

    <div class="clcCard">
        <!-- Control Bar -->
        <div class="clcInputBar">
            <input type="color" id="clcPicker" class="clcPicker" value="#10B981">
            <input type="text" id="clcInput" class="clcInput" value="#10B981" maxlength="7">

            <button type="button" class="btn btn-light" id="clcRandomBtn" style="padding: 9px 16px; font-weight: 800; font-size: 13px; border-radius: 8px; border: 1px solid #cbd5e1; cursor: pointer; margin-left: auto;">
                <i class="fas fa-arrows-rotate"></i> Random Color
            </button>
        </div>

        <!-- Main Display Grid -->
        <div class="clcResultsGrid">
            <!-- Hero Swatch Card -->
            <div class="clcHeroCard" id="clcHeroCard" style="background: #10B981; color: #ffffff;">
                <div class="clcLumValue" id="clcLumValue">0.395</div>
                <div class="clcLumTitle">Relative Luminance ($L$)</div>
                <div class="clcHeroBadge" id="clcHeroBadge" style="background: rgba(255,255,255,0.25);">
                    Mid-Range Luminance (39.5%)
                </div>
            </div>

            <!-- Linearized Channels Breakdown -->
            <div>
                <div style="font-size: 13px; font-weight: 800; color: #334155; text-transform: uppercase; margin-bottom: 10px;">
                    Linearized sRGB Color Channels ($sRGB \rightarrow Linear$)
                </div>
                <div class="clcChannelsGrid">
                    <div class="clcChannelCard">
                        <div class="clcChannelVal" id="valLinR" style="color: #ef4444;">0.004</div>
                        <div class="clcChannelLabel">$R_{\text{lin}}$ Component</div>
                    </div>
                    <div class="clcChannelCard">
                        <div class="clcChannelVal" id="valLinG" style="color: #10b981;">0.479</div>
                        <div class="clcChannelLabel">$G_{\text{lin}}$ Component</div>
                    </div>
                    <div class="clcChannelCard">
                        <div class="clcChannelVal" id="valLinB" style="color: #3b82f6;">0.218</div>
                        <div class="clcChannelLabel">$B_{\text{lin}}$ Component</div>
                    </div>
                </div>

                <div style="font-size: 13px; font-weight: 800; color: #334155; text-transform: uppercase; margin-bottom: 10px;">
                    Contrast vs Extremes
                </div>
                <div class="clcContrastGrid">
                    <div class="clcContrastCard">
                        <div>
                            <div class="clcContrastRatio" id="ratioWhite">2.36:1</div>
                            <div class="clcContrastLabel">vs Pure White (#FFF)</div>
                        </div>
                        <div style="width: 32px; height: 32px; border-radius: 8px; background: #ffffff; border: 1px solid #cbd5e1;"></div>
                    </div>
                    <div class="clcContrastCard">
                        <div>
                            <div class="clcContrastRatio" id="ratioBlack">8.90:1</div>
                            <div class="clcContrastLabel">vs Pure Black (#000)</div>
                        </div>
                        <div style="width: 32px; height: 32px; border-radius: 8px; background: #000000; border: 1px solid #cbd5e1;"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="clcGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #059669;"></i> The WCAG Luminance Formulation</h4>
            <ul class="clcGuideList">
                <li><strong>Linearization (Gamma De-companding):</strong> Converts nonlinear gamma-encoded sRGB values to linear light energy using: $C_{\text{linear}} = C / 12.92$ (if $C \le 0.04045$) or $((C + 0.055) / 1.055)^{2.4}$.</li>
                <li><strong>Relative Luminance ($L$):</strong> Computed as $0.2126 R_{\text{lin}} + 0.7152 G_{\text{lin}} + 0.0722 B_{\text{lin}}$, normalized from 0.0 (darkest black) to 1.0 (lightest white).</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const picker = document.getElementById('clcPicker');
    const input = document.getElementById('clcInput');
    const randomBtn = document.getElementById('clcRandomBtn');

    const heroCard = document.getElementById('clcHeroCard');
    const lumValue = document.getElementById('clcLumValue');
    const heroBadge = document.getElementById('clcHeroBadge');

    const valLinR = document.getElementById('valLinR');
    const valLinG = document.getElementById('valLinG');
    const valLinB = document.getElementById('valLinB');

    const ratioWhite = document.getElementById('ratioWhite');
    const ratioBlack = document.getElementById('ratioBlack');

    function hexToRgb(hex) {
        let clean = hex.replace('#', '').trim();
        if (clean.length === 3) clean = clean.split('').map(x => x+x).join('');
        if (clean.length !== 6) return { r: 0, g: 0, b: 0 };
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

    function linearize(val) {
        const v = val / 255;
        return v <= 0.04045 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4);
    }

    function calculate() {
        const hex = input.value;
        const rgb = hexToRgb(hex);

        const rLin = linearize(rgb.r);
        const gLin = linearize(rgb.g);
        const bLin = linearize(rgb.b);

        valLinR.textContent = rLin.toFixed(4);
        valLinG.textContent = gLin.toFixed(4);
        valLinB.textContent = bLin.toFixed(4);

        const lum = (0.2126 * rLin) + (0.7152 * gLin) + (0.0722 * bLin);
        lumValue.textContent = lum.toFixed(4);

        // Contrast Ratios
        const whiteContrast = (1.0 + 0.05) / (lum + 0.05);
        const blackContrast = (lum + 0.05) / (0.0 + 0.05);

        ratioWhite.textContent = `${whiteContrast.toFixed(2)}:1`;
        ratioBlack.textContent = `${blackContrast.toFixed(2)}:1`;

        // YIQ text threshold
        const yiq = ((rgb.r * 299) + (rgb.g * 587) + (rgb.b * 114)) / 1000;
        const textColor = yiq >= 128 ? '#0f172a' : '#ffffff';
        const badgeBg = yiq >= 128 ? 'rgba(0,0,0,0.1)' : 'rgba(255,255,255,0.2)';

        heroCard.style.background = hex;
        heroCard.style.color = textColor;
        heroBadge.style.background = badgeBg;
        heroBadge.textContent = `Luminance: ${(lum * 100).toFixed(1)}%`;
    }

    picker.addEventListener('input', function() {
        input.value = this.value.toUpperCase();
        calculate();
    });

    input.addEventListener('input', function() {
        if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) {
            picker.value = this.value;
            calculate();
        }
    });

    randomBtn.addEventListener('click', function() {
        const r = Math.floor(Math.random() * 256);
        const g = Math.floor(Math.random() * 256);
        const b = Math.floor(Math.random() * 256);
        const hex = rgbToHex(r, g, b);
        input.value = hex;
        picker.value = hex;
        calculate();
    });

    calculate();
});
</script>
@endsection
