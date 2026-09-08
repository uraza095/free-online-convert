@extends('layouts.app', ['title' => 'Color Brightness Calculator - YIQ, Luminance & Perceived Lightness', 'platforms' => $platforms])

@section('content')
<style>
    .cbcWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .cbcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .cbcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(234, 179, 8, 0.15) 0%, rgba(245, 158, 11, 0.15) 100%);
        color: #ca8a04;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .cbcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .cbcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .cbcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Input Controls Bar */
    .cbcControlBar {
        display: flex;
        gap: 16px;
        align-items: center;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px 20px;
        margin-bottom: 24px;
    }
    .cbcPicker {
        width: 48px;
        height: 44px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .cbcInput {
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
    .cbcInput:focus { border-color: #ca8a04; }

    /* Results Workspace Layout */
    .cbcResultsGrid {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 24px;
        align-items: start;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .cbcResultsGrid { grid-template-columns: 1fr; }
    }
    .cbcHeroCard {
        border-radius: 16px;
        padding: 28px 20px;
        text-align: center;
        box-shadow: 0 10px 25px rgba(0,0,0,0.06);
        transition: all 0.2s;
    }
    .cbcHeroScore {
        font-size: 40px;
        font-weight: 900;
        margin-bottom: 4px;
    }
    .cbcHeroType {
        font-size: 14px;
        font-weight: 800;
        margin-bottom: 14px;
    }
    .cbcHeroBadge {
        display: inline-block;
        padding: 6px 14px;
        border-radius: 99px;
        font-size: 12px;
        font-weight: 800;
    }

    /* 4 Mathematical Formula Metrics Grid */
    .cbcMetricsGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }
    @media (max-width: 580px) {
        .cbcMetricsGrid { grid-template-columns: 1fr; }
    }
    .cbcMetricCard {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px;
        background: #f8fafc;
        transition: all 0.15s;
    }
    .cbcMetricCard:hover {
        border-color: #ca8a04;
        background: #ffffff;
        transform: translateY(-2px);
    }
    .cbcMetricHeader {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        margin-bottom: 8px;
    }
    .cbcMetricVal {
        font-size: 24px;
        font-weight: 900;
        font-family: monospace;
        color: #0f172a;
    }
    .cbcMetricTitle {
        font-size: 12px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
    }
    .cbcProgressBar {
        height: 8px;
        border-radius: 99px;
        background: #e2e8f0;
        overflow: hidden;
    }
    .cbcProgressFill {
        height: 100%;
        border-radius: 99px;
        background: #ca8a04;
        transition: width 0.2s;
    }

    .cbcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .cbcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="cbcWrap">
    <div class="cbcHeader">
        <div class="cbcBadge"><i class="fas fa-sun"></i> Photometric Brightness & Luminance</div>
        <h1 class="cbcTitle">Color Brightness Calculator</h1>
        <p class="cbcSub">Calculate perceived optical brightness and relative luminance across W3C YIQ, WCAG 2.1 Luminance, CIELAB Lightness ($L^*$), and HSL coordinates.</p>
    </div>

    <div class="cbcCard">
        <!-- Control Bar -->
        <div class="cbcControlBar">
            <input type="color" id="cbcPicker" class="cbcPicker" value="#3B82F6">
            <input type="text" id="cbcInput" class="cbcInput" value="#3B82F6" maxlength="7">

            <button type="button" class="btn btn-light" id="cbcRandomBtn" style="padding: 9px 16px; font-weight: 800; font-size: 13px; border-radius: 8px; border: 1px solid #cbd5e1; cursor: pointer; margin-left: auto;">
                <i class="fas fa-arrows-rotate"></i> Random Color
            </button>
        </div>

        <!-- Main Display Grid -->
        <div class="cbcResultsGrid">
            <!-- Hero Swatch Card -->
            <div class="cbcHeroCard" id="cbcHeroCard" style="background: #3B82F6; color: #ffffff;">
                <div class="cbcHeroScore" id="cbcHeroScore">125 / 255</div>
                <div class="cbcHeroType" id="cbcHeroType">Medium Brightness (49%)</div>
                <div class="cbcHeroBadge" id="cbcHeroBadge" style="background: rgba(255,255,255,0.25);">
                    Requires Light Text (#FFF)
                </div>
            </div>

            <!-- 4 Metrics Breakdown Grid -->
            <div class="cbcMetricsGrid">
                <!-- 1. YIQ Brightness -->
                <div class="cbcMetricCard">
                    <div class="cbcMetricHeader">
                        <span class="cbcMetricTitle">W3C YIQ Brightness</span>
                        <span class="cbcMetricVal" id="valYiq">125.4</span>
                    </div>
                    <div class="cbcProgressBar">
                        <div class="cbcProgressFill" id="barYiq" style="width: 49.2%;"></div>
                    </div>
                    <div style="font-size: 11px; color: #64748b; margin-top: 6px;">Formula: $(299R + 587G + 114B)/1000$</div>
                </div>

                <!-- 2. WCAG Relative Luminance -->
                <div class="cbcMetricCard">
                    <div class="cbcMetricHeader">
                        <span class="cbcMetricTitle">WCAG 2.1 Luminance ($L$)</span>
                        <span class="cbcMetricVal" id="valLum">0.211</span>
                    </div>
                    <div class="cbcProgressBar">
                        <div class="cbcProgressFill" id="barLum" style="width: 21.1%;"></div>
                    </div>
                    <div style="font-size: 11px; color: #64748b; margin-top: 6px;">Gamma-corrected relative photopic luminance</div>
                </div>

                <!-- 3. CIELAB Lightness (L*) -->
                <div class="cbcMetricCard">
                    <div class="cbcMetricHeader">
                        <span class="cbcMetricTitle">CIELAB Lightness ($L^*$)</span>
                        <span class="cbcMetricVal" id="valLab">53.0%</span>
                    </div>
                    <div class="cbcProgressBar">
                        <div class="cbcProgressFill" id="barLab" style="width: 53.0%;"></div>
                    </div>
                    <div style="font-size: 11px; color: #64748b; margin-top: 6px;">Perceptually uniform human vision scale</div>
                </div>

                <!-- 4. HSL Lightness -->
                <div class="cbcMetricCard">
                    <div class="cbcMetricHeader">
                        <span class="cbcMetricTitle">HSL Coordinate Lightness</span>
                        <span class="cbcMetricVal" id="valHsl">59.8%</span>
                    </div>
                    <div class="cbcProgressBar">
                        <div class="cbcProgressFill" id="barHsl" style="width: 59.8%;"></div>
                    </div>
                    <div style="font-size: 11px; color: #64748b; margin-top: 6px;">Formula: $(\max(R,G,B) + \min(R,G,B))/2$</div>
                </div>
            </div>
        </div>

        <div class="cbcGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #ca8a04;"></i> Brightness Calculation Differences</h4>
            <ul class="cbcGuideList">
                <li><strong>W3C YIQ Formula:</strong> A threshold of <strong>128</strong> is used to determine whether dark or light text should be used over a background color.</li>
                <li><strong>WCAG Relative Luminance ($L$):</strong> Used by W3C to calculate official contrast ratios $(L_1 + 0.05)/(L_2 + 0.05)$ for accessibility compliance.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const picker = document.getElementById('cbcPicker');
    const input = document.getElementById('cbcInput');
    const randomBtn = document.getElementById('cbcRandomBtn');

    const heroCard = document.getElementById('cbcHeroCard');
    const heroScore = document.getElementById('cbcHeroScore');
    const heroType = document.getElementById('cbcHeroType');
    const heroBadge = document.getElementById('cbcHeroBadge');

    const valYiq = document.getElementById('valYiq'), barYiq = document.getElementById('barYiq');
    const valLum = document.getElementById('valLum'), barLum = document.getElementById('barLum');
    const valLab = document.getElementById('valLab'), barLab = document.getElementById('barLab');
    const valHsl = document.getElementById('valHsl'), barHsl = document.getElementById('barHsl');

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

    function getLuminance(r, g, b) {
        const a = [r, g, b].map(v => {
            v /= 255;
            return v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4);
        });
        return a[0] * 0.2126 + a[1] * 0.7152 + a[2] * 0.0722;
    }

    function calculate() {
        const hex = input.value;
        const rgb = hexToRgb(hex);

        // 1. YIQ
        const yiq = ((rgb.r * 299) + (rgb.g * 587) + (rgb.b * 114)) / 1000;
        const yiqPct = (yiq / 255) * 100;
        valYiq.textContent = yiq.toFixed(1);
        barYiq.style.width = `${yiqPct}%`;

        // 2. WCAG Luminance
        const lum = getLuminance(rgb.r, rgb.g, rgb.b);
        valLum.textContent = lum.toFixed(3);
        barLum.style.width = `${lum * 100}%`;

        // 3. CIELAB L*
        let y = lum;
        let lStar = y > 0.008856 ? (116 * Math.pow(y, 1/3)) - 16 : 903.3 * y;
        lStar = Math.max(0, Math.min(100, lStar));
        valLab.textContent = lStar.toFixed(1) + '%';
        barLab.style.width = `${lStar}%`;

        // 4. HSL Lightness
        const r_ = rgb.r / 255, g_ = rgb.g / 255, b_ = rgb.b / 255;
        const max = Math.max(r_, g_, b_), min = Math.min(r_, g_, b_);
        const hslL = ((max + min) / 2) * 100;
        valHsl.textContent = hslL.toFixed(1) + '%';
        barHsl.style.width = `${hslL}%`;

        // Update Hero Display
        const textColor = yiq >= 128 ? '#0f172a' : '#ffffff';
        const badgeBg = yiq >= 128 ? 'rgba(0,0,0,0.1)' : 'rgba(255,255,255,0.2)';

        heroCard.style.background = hex;
        heroCard.style.color = textColor;
        heroScore.textContent = `${Math.round(yiq)} / 255`;
        heroBadge.style.background = badgeBg;

        if (yiq >= 200) {
            heroType.textContent = 'Very Bright Color (' + Math.round(yiqPct) + '%)';
            heroBadge.textContent = 'Requires Dark Text (#000)';
        } else if (yiq >= 128) {
            heroType.textContent = 'Light / Medium Tone (' + Math.round(yiqPct) + '%)';
            heroBadge.textContent = 'Requires Dark Text (#000)';
        } else if (yiq >= 60) {
            heroType.textContent = 'Dark / Medium Tone (' + Math.round(yiqPct) + '%)';
            heroBadge.textContent = 'Requires Light Text (#FFF)';
        } else {
            heroType.textContent = 'Very Dark / Deep Tone (' + Math.round(yiqPct) + '%)';
            heroBadge.textContent = 'Requires Light Text (#FFF)';
        }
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
