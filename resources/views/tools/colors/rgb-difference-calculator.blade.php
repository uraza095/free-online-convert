@extends('layouts.app', ['title' => 'RGB Difference Calculator - Compare RGB Values & Vector Distances', 'platforms' => $platforms])

@section('content')
<style>
    .rdcWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .rdcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .rdcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.15) 0%, rgba(16, 185, 129, 0.15) 50%, rgba(59, 130, 246, 0.15) 100%);
        color: #ef4444;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .rdcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .rdcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .rdcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dual Color Input Bar */
    .rdcInputsGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .rdcInputsGrid { grid-template-columns: 1fr; }
    }
    .rdcColorBox {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        background: #f8fafc;
    }
    .rdcColorTitle {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .rdcMiniSwatch {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: 1px solid rgba(0,0,0,0.1);
    }
    .rdcChannelRow {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
    }
    .rdcChannelLabel {
        width: 18px;
        font-size: 13px;
        font-weight: 800;
    }
    .rdcSlider {
        flex: 1;
        accent-color: #0284c7;
        cursor: pointer;
    }
    .rdcNumInput {
        width: 58px;
        padding: 6px 8px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
        text-align: center;
        outline: none;
    }
    .rdcNumInput:focus { border-color: #0284c7; }

    /* Visual Split Comparison Swatch */
    .rdcSplitComparison {
        display: flex;
        height: 110px;
        border-radius: 14px;
        overflow: hidden;
        margin-bottom: 24px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        border: 1px solid rgba(0,0,0,0.08);
    }
    .rdcSplitHalf {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 900;
        font-size: 15px;
        font-family: monospace;
        text-shadow: 0 1px 4px rgba(0,0,0,0.25);
    }

    /* Channel Difference Cards */
    .rdcChannelGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }
    @media (max-width: 640px) {
        .rdcChannelGrid { grid-template-columns: 1fr; }
    }
    .rdcChannelCard {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        background: #f8fafc;
        text-align: center;
    }
    .rdcChannelVal {
        font-size: 24px;
        font-weight: 900;
        font-family: monospace;
        margin-bottom: 4px;
    }
    .rdcChannelDesc {
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        color: #64748b;
    }

    /* Distance Metrics Cards */
    .rdcMetricsGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
    }
    @media (max-width: 640px) {
        .rdcMetricsGrid { grid-template-columns: 1fr; }
    }
    .rdcMetricCard {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        background: #ffffff;
        text-align: center;
    }
    .rdcMetricVal {
        font-size: 22px;
        font-weight: 900;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .rdcMetricLabel {
        font-size: 11.5px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
    }

    .rdcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .rdcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="rdcWrap">
    <div class="rdcHeader">
        <div class="rdcBadge"><i class="fas fa-sliders"></i> sRGB Channel Distance Analyzer</div>
        <h1 class="rdcTitle">RGB Difference Calculator</h1>
        <p class="rdcSub">Analyze the mathematical distance between two RGB colors with independent channel sliders, Manhattan distance, and human eye-weighted Euclidean distance.</p>
    </div>

    <div class="rdcCard">
        <!-- Dual Color Sliders -->
        <div class="rdcInputsGrid">
            <!-- RGB 1 -->
            <div class="rdcColorBox">
                <div class="rdcColorTitle">
                    <span>Color 1 (RGB)</span>
                    <div class="rdcMiniSwatch" id="rdcMini1" style="background: rgb(239, 68, 68);"></div>
                </div>

                <div class="rdcChannelRow">
                    <span class="rdcChannelLabel" style="color: #ef4444;">R</span>
                    <input type="range" id="rdcR1" class="rdcSlider" min="0" max="255" value="239">
                    <input type="number" id="rdcNumR1" class="rdcNumInput" min="0" max="255" value="239">
                </div>
                <div class="rdcChannelRow">
                    <span class="rdcChannelLabel" style="color: #10b981;">G</span>
                    <input type="range" id="rdcG1" class="rdcSlider" min="0" max="255" value="68">
                    <input type="number" id="rdcNumG1" class="rdcNumInput" min="0" max="255" value="68">
                </div>
                <div class="rdcChannelRow">
                    <span class="rdcChannelLabel" style="color: #3b82f6;">B</span>
                    <input type="range" id="rdcB1" class="rdcSlider" min="0" max="255" value="68">
                    <input type="number" id="rdcNumB1" class="rdcNumInput" min="0" max="255" value="68">
                </div>
            </div>

            <!-- RGB 2 -->
            <div class="rdcColorBox">
                <div class="rdcColorTitle">
                    <span>Color 2 (RGB)</span>
                    <div class="rdcMiniSwatch" id="rdcMini2" style="background: rgb(59, 130, 246);"></div>
                </div>

                <div class="rdcChannelRow">
                    <span class="rdcChannelLabel" style="color: #ef4444;">R</span>
                    <input type="range" id="rdcR2" class="rdcSlider" min="0" max="255" value="59">
                    <input type="number" id="rdcNumR2" class="rdcNumInput" min="0" max="255" value="59">
                </div>
                <div class="rdcChannelRow">
                    <span class="rdcChannelLabel" style="color: #10b981;">G</span>
                    <input type="range" id="rdcG2" class="rdcSlider" min="0" max="255" value="130">
                    <input type="number" id="rdcNumG2" class="rdcNumInput" min="0" max="255" value="130">
                </div>
                <div class="rdcChannelRow">
                    <span class="rdcChannelLabel" style="color: #3b82f6;">B</span>
                    <input type="range" id="rdcB2" class="rdcSlider" min="0" max="255" value="246">
                    <input type="number" id="rdcNumB2" class="rdcNumInput" min="0" max="255" value="246">
                </div>
            </div>
        </div>

        <!-- Visual Split Comparison -->
        <div class="rdcSplitComparison">
            <div class="rdcSplitHalf" id="rdcSplit1" style="background: rgb(239, 68, 68); color: #ffffff;">rgb(239, 68, 68)</div>
            <div class="rdcSplitHalf" id="rdcSplit2" style="background: rgb(59, 130, 246); color: #ffffff;">rgb(59, 130, 246)</div>
        </div>

        <!-- 3 Channel Delta Cards -->
        <div class="rdcChannelGrid">
            <div class="rdcChannelCard">
                <div class="rdcChannelVal" id="rdcDeltaR" style="color: #ef4444;">-180</div>
                <div class="rdcChannelDesc">&Delta; Red Channel Shift</div>
            </div>
            <div class="rdcChannelCard">
                <div class="rdcChannelVal" id="rdcDeltaG" style="color: #10b981;">+62</div>
                <div class="rdcChannelDesc">&Delta; Green Channel Shift</div>
            </div>
            <div class="rdcChannelCard">
                <div class="rdcChannelVal" id="rdcDeltaB" style="color: #3b82f6;">+178</div>
                <div class="rdcChannelDesc">&Delta; Blue Channel Shift</div>
            </div>
        </div>

        <!-- Distance Metrics Breakdown -->
        <div class="rdcMetricsGrid">
            <div class="rdcMetricCard">
                <div class="rdcMetricVal" id="rdcEuclidean">260.6</div>
                <div class="rdcMetricLabel">Standard Euclidean Distance</div>
            </div>
            <div class="rdcMetricCard">
                <div class="rdcMetricVal" id="rdcWeightedEuclidean">273.4</div>
                <div class="rdcMetricLabel">Human Eye Weighted Distance</div>
            </div>
            <div class="rdcMetricCard">
                <div class="rdcMetricVal" id="rdcManhattan">420</div>
                <div class="rdcMetricLabel">Manhattan City-Block Sum</div>
            </div>
        </div>

        <div class="rdcGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #ef4444;"></i> RGB Color Distance Formulations</h4>
            <ul class="rdcGuideList">
                <li><strong>Human Eye Weighted Distance:</strong> $\sqrt{2(\Delta R)^2 + 4(\Delta G)^2 + 3(\Delta B)^2}$ accounts for human retinal cone sensitivity being significantly higher to green wavelengths than red and blue.</li>
                <li><strong>Manhattan Distance:</strong> $|\Delta R| + |\Delta G| + |\Delta B|$ measures the sum of absolute channel deviations.</li>
            </ul>
        </div>
    </div>

        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_552fdd6f" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(99, 102, 241, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-palette"></i> Calculate Rgb Difference
            </button>
            <button type="button" id="btnResetTool_552fdd6f" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
    </div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const r1 = document.getElementById('rdcR1'), numR1 = document.getElementById('rdcNumR1');
    const g1 = document.getElementById('rdcG1'), numG1 = document.getElementById('rdcNumG1');
    const b1 = document.getElementById('rdcB1'), numB1 = document.getElementById('rdcNumB1');

    const r2 = document.getElementById('rdcR2'), numR2 = document.getElementById('rdcNumR2');
    const g2 = document.getElementById('rdcG2'), numG2 = document.getElementById('rdcNumG2');
    const b2 = document.getElementById('rdcB2'), numB2 = document.getElementById('rdcNumB2');

    const mini1 = document.getElementById('rdcMini1');
    const mini2 = document.getElementById('rdcMini2');
    const split1 = document.getElementById('rdcSplit1');
    const split2 = document.getElementById('rdcSplit2');

    const deltaR = document.getElementById('rdcDeltaR');
    const deltaG = document.getElementById('rdcDeltaG');
    const deltaB = document.getElementById('rdcDeltaB');

    const valEuclidean = document.getElementById('rdcEuclidean');
    const valWeighted = document.getElementById('rdcWeightedEuclidean');
    const valManhattan = document.getElementById('rdcManhattan');

    function sync(slider, num) {
        slider.addEventListener('input', () => { num.value = slider.value; calculate(); });
        num.addEventListener('input', () => { slider.value = num.value; calculate(); });
    }

    sync(r1, numR1); sync(g1, numG1); sync(b1, numB1);
    sync(r2, numR2); sync(g2, numG2); sync(b2, numB2);

    function calculate() {
        const red1 = parseInt(r1.value), grn1 = parseInt(g1.value), blu1 = parseInt(b1.value);
        const red2 = parseInt(r2.value), grn2 = parseInt(g2.value), blu2 = parseInt(b2.value);

        const col1 = `rgb(${red1}, ${grn1}, ${blu1})`;
        const col2 = `rgb(${red2}, ${grn2}, ${blu2})`;

        mini1.style.background = col1;
        mini2.style.background = col2;
        split1.style.background = col1;
        split1.textContent = col1;
        split2.style.background = col2;
        split2.textContent = col2;

        const dr = red2 - red1;
        const dg = grn2 - grn1;
        const db = blu2 - blu1;

        deltaR.textContent = `${dr >= 0 ? '+' : ''}${dr}`;
        deltaG.textContent = `${dg >= 0 ? '+' : ''}${dg}`;
        deltaB.textContent = `${db >= 0 ? '+' : ''}${db}`;

        // Standard Euclidean
        const euc = Math.sqrt(dr*dr + dg*dg + db*db);
        valEuclidean.textContent = euc.toFixed(1);

        // Human Eye Weighted Euclidean: sqrt(2*dr^2 + 4*dg^2 + 3*db^2)
        const weightedEuc = Math.sqrt(2 * dr * dr + 4 * dg * dg + 3 * db * db);
        valWeighted.textContent = weightedEuc.toFixed(1);

        // Manhattan Distance: |dr| + |dg| + |db|
        const manhattan = Math.abs(dr) + Math.abs(dg) + Math.abs(db);
        valManhattan.textContent = manhattan;
    }

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_552fdd6f');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_552fdd6f');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calculate();
        });
    }
});
</script>
@endsection
