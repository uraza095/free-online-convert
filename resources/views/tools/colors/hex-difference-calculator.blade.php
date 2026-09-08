@extends('layouts.app', ['title' => 'HEX Difference Calculator - Compare & Calculate Hex Color Variance', 'platforms' => $platforms])

@section('content')
<style>
    .hdcWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .hdcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .hdcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.15) 0%, rgba(14, 165, 233, 0.15) 100%);
        color: #6366f1;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .hdcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .hdcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .hdcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dual Color Input Bar */
    .hdcInputsGrid {
        display: grid;
        grid-template-columns: 1fr 60px 1fr;
        gap: 16px;
        align-items: center;
        margin-bottom: 24px;
    }
    @media (max-width: 680px) {
        .hdcInputsGrid { grid-template-columns: 1fr; }
    }
    .hdcColorBox {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        background: #f8fafc;
    }
    .hdcColorHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    .hdcColorTitle {
        font-size: 13px;
        font-weight: 800;
        color: #0f172a;
    }
    .hdcColorRow {
        display: flex;
        gap: 10px;
        align-items: center;
    }
    .hdcPicker {
        width: 46px;
        height: 42px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .hdcInput {
        flex: 1;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
        outline: none;
    }
    .hdcInput:focus { border-color: #6366f1; }
    .hdcSwapBtn {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #475569;
        font-size: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        margin: 0 auto;
        transition: all 0.15s;
    }
    .hdcSwapBtn:hover {
        background: #f1f5f9;
        color: #6366f1;
        border-color: #6366f1;
    }

    /* Channel Difference Breakdown Cards */
    .hdcChannelGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }
    @media (max-width: 640px) {
        .hdcChannelGrid { grid-template-columns: 1fr; }
    }
    .hdcChannelCard {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px;
        background: #f8fafc;
        text-align: center;
    }
    .hdcChannelVal {
        font-size: 26px;
        font-weight: 900;
        font-family: monospace;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .hdcChannelLabel {
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        color: #64748b;
    }

    /* Transition Blend Steps */
    .hdcSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .hdcStepsStrip {
        display: flex;
        height: 56px;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 24px;
        box-shadow: inset 0 0 0 1px rgba(0,0,0,0.08);
    }
    .hdcStepSlice {
        flex: 1;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 800;
        font-family: monospace;
        text-shadow: 0 1px 3px rgba(0,0,0,0.3);
        cursor: pointer;
        transition: transform 0.15s;
    }
    .hdcStepSlice:hover {
        transform: scaleY(1.1);
        z-index: 2;
    }

    /* Metric Summary Stats */
    .hdcStatsGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }
    @media (max-width: 640px) {
        .hdcStatsGrid { grid-template-columns: 1fr; }
    }
    .hdcStatCard {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        background: #ffffff;
        text-align: center;
    }
    .hdcStatVal {
        font-size: 20px;
        font-weight: 900;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .hdcStatLabel {
        font-size: 11.5px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
    }

    .hdcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .hdcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="hdcWrap">
    <div class="hdcHeader">
        <div class="hdcBadge"><i class="fas fa-microchip"></i> Hexadecimal & RGB Vector Analysis</div>
        <h1 class="hdcTitle">HEX Difference Calculator</h1>
        <p class="hdcSub">Compute exact hexadecimal offsets, channel-by-channel delta differences (&Delta;R, &Delta;G, &Delta;B), and Euclidean color distance between two HEX values.</p>
    </div>

    <div class="hdcCard">
        <!-- Dual Inputs -->
        <div class="hdcInputsGrid">
            <!-- Hex 1 -->
            <div class="hdcColorBox">
                <div class="hdcColorHeader">
                    <span class="hdcColorTitle">HEX 1 (Base Color)</span>
                </div>
                <div class="hdcColorRow">
                    <input type="color" id="hdcPicker1" class="hdcPicker" value="#6366F1">
                    <input type="text" id="hdcInput1" class="hdcInput" value="#6366F1" maxlength="7">
                </div>
            </div>

            <!-- Swap Button -->
            <button type="button" class="hdcSwapBtn" id="hdcSwapBtn" title="Swap HEX Values">
                <i class="fas fa-arrow-right-arrow-left"></i>
            </button>

            <!-- Hex 2 -->
            <div class="hdcColorBox">
                <div class="hdcColorHeader">
                    <span class="hdcColorTitle">HEX 2 (Target Color)</span>
                </div>
                <div class="hdcColorRow">
                    <input type="color" id="hdcPicker2" class="hdcPicker" value="#EC4899">
                    <input type="text" id="hdcInput2" class="hdcInput" value="#EC4899" maxlength="7">
                </div>
            </div>
        </div>

        <!-- 3 Channel Delta Cards -->
        <div class="hdcChannelGrid">
            <div class="hdcChannelCard">
                <div class="hdcChannelVal" id="hdcDeltaR" style="color: #ef4444;">+137 (89 &rarr; 236)</div>
                <div class="hdcChannelLabel">&Delta; Red Channel Offset</div>
            </div>
            <div class="hdcChannelCard">
                <div class="hdcChannelVal" id="hdcDeltaG" style="color: #10b981;">-30 (102 &rarr; 72)</div>
                <div class="hdcChannelLabel">&Delta; Green Channel Offset</div>
            </div>
            <div class="hdcChannelCard">
                <div class="hdcChannelVal" id="hdcDeltaB" style="color: #3b82f6;">-88 (241 &rarr; 153)</div>
                <div class="hdcChannelLabel">&Delta; Blue Channel Offset</div>
            </div>
        </div>

        <!-- Metric Summary Stats -->
        <div class="hdcStatsGrid">
            <div class="hdcStatCard">
                <div class="hdcStatVal" id="hdcEuclideanDist">165.6</div>
                <div class="hdcStatLabel">3D Euclidean Vector Distance</div>
            </div>
            <div class="hdcStatCard">
                <div class="hdcStatVal" id="hdcTotalVariance">37.5%</div>
                <div class="hdcStatLabel">Overall Chromatic Variance</div>
            </div>
            <div class="hdcStatCard">
                <div class="hdcStatVal" id="hdcContrastRatio">1.25:1</div>
                <div class="hdcStatLabel">Relative Contrast Ratio</div>
            </div>
        </div>

        <!-- Step Transition Blend Strip -->
        <div class="hdcSectionTitle">Interpolated Step Transition (HEX 1 &rarr; HEX 2)</div>
        <div class="hdcStepsStrip" id="hdcStepsStrip">
            <!-- Rendered by JS -->
        </div>

        <div class="hdcGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #6366f1;"></i> Technical Formula Explanations</h4>
            <ul class="hdcGuideList">
                <li><strong>3D Euclidean Distance:</strong> $\sqrt{(\Delta R)^2 + (\Delta G)^2 + (\Delta B)^2}$ measuring geometric distance in the standard $255 \times 255 \times 255$ sRGB color cube (Maximum: 441.67).</li>
                <li><strong>Hex Channel Offset:</strong> Computes positive or negative byte shift for individual 8-bit color channels.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const picker1 = document.getElementById('hdcPicker1');
    const input1 = document.getElementById('hdcInput1');
    const picker2 = document.getElementById('hdcPicker2');
    const input2 = document.getElementById('hdcInput2');
    const swapBtn = document.getElementById('hdcSwapBtn');

    const deltaR = document.getElementById('hdcDeltaR');
    const deltaG = document.getElementById('hdcDeltaG');
    const deltaB = document.getElementById('hdcDeltaB');

    const euclideanDist = document.getElementById('hdcEuclideanDist');
    const totalVariance = document.getElementById('hdcTotalVariance');
    const contrastRatio = document.getElementById('hdcContrastRatio');

    const stepsStrip = document.getElementById('hdcStepsStrip');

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
        const hex1 = input1.value;
        const hex2 = input2.value;

        const rgb1 = hexToRgb(hex1);
        const rgb2 = hexToRgb(hex2);

        const dr = rgb2.r - rgb1.r;
        const dg = rgb2.g - rgb1.g;
        const db = rgb2.b - rgb1.b;

        deltaR.textContent = `${dr >= 0 ? '+' : ''}${dr} (${rgb1.r} → ${rgb2.r})`;
        deltaG.textContent = `${dg >= 0 ? '+' : ''}${dg} (${rgb1.g} → ${rgb2.g})`;
        deltaB.textContent = `${db >= 0 ? '+' : ''}${db} (${rgb1.b} → ${rgb2.b})`;

        const dist = Math.sqrt(dr*dr + dg*dg + db*db);
        euclideanDist.textContent = dist.toFixed(1);

        const variancePct = ((dist / 441.67) * 100).toFixed(1);
        totalVariance.textContent = variancePct + '%';

        const lum1 = getLuminance(rgb1.r, rgb1.g, rgb1.b);
        const lum2 = getLuminance(rgb2.r, rgb2.g, rgb2.b);
        const l1 = Math.max(lum1, lum2);
        const l2 = Math.min(lum1, lum2);
        const cr = ((l1 + 0.05) / (l2 + 0.05)).toFixed(2);
        contrastRatio.textContent = `${cr}:1`;

        // Render Interpolated Steps
        const stepsCount = 7;
        const slices = [];
        for (let i = 0; i < stepsCount; i++) {
            const factor = i / (stepsCount - 1);
            const r = Math.round(rgb1.r + dr * factor);
            const g = Math.round(rgb1.g + dg * factor);
            const b = Math.round(rgb1.b + db * factor);
            const h = rgbToHex(r, g, b);
            const yiq = (r * 299 + g * 587 + b * 114) / 1000;
            const textCol = yiq >= 128 ? '#0f172a' : '#ffffff';
            slices.push(`<div class="hdcStepSlice" style="background: ${h}; color: ${textCol};" onclick="copyStepHex('${h}')">${h}</div>`);
        }
        stepsStrip.innerHTML = slices.join('');
    }

    window.copyStepHex = function(hex) {
        navigator.clipboard.writeText(hex).then(() => {
            alert(`Copied intermediate step HEX: ${hex}`);
        });
    };

    picker1.addEventListener('input', function() {
        input1.value = this.value.toUpperCase();
        calculate();
    });
    input1.addEventListener('input', function() {
        if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) {
            picker1.value = this.value;
            calculate();
        }
    });

    picker2.addEventListener('input', function() {
        input2.value = this.value.toUpperCase();
        calculate();
    });
    input2.addEventListener('input', function() {
        if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) {
            picker2.value = this.value;
            calculate();
        }
    });

    swapBtn.addEventListener('click', function() {
        const temp = input1.value;
        input1.value = input2.value;
        input2.value = temp;
        picker1.value = input1.value;
        picker2.value = input2.value;
        calculate();
    });

    calculate();
});
</script>
@endsection
