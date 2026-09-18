@extends('layouts.app', ['title' => 'Mean Median Mode Range Calculator - Statistical Summary & Box Plot', 'platforms' => $platforms])

@section('content')
<style>
    .mmmCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .mmmCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .mmmCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(168, 85, 247, 0.15) 0%, rgba(147, 51, 234, 0.15) 100%);
        color: #9333ea;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .mmmCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .mmmCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .mmmCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Input Section */
    .mmmInputArea {
        width: 100%;
        min-height: 110px;
        padding: 14px 16px;
        font-size: 16px;
        font-weight: 600;
        border: 2px solid #cbd5e1;
        border-radius: 14px;
        background: #f8fafc;
        color: #0f172a;
        font-family: monospace;
        resize: vertical;
        margin-bottom: 20px;
    }
    .mmmInputArea:focus {
        outline: none;
        border-color: #9333ea;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(147, 51, 234, 0.15);
    }

    /* 4 Primary Pillars Cards */
    .fourPillarsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .pillarCard {
        border-radius: 16px;
        padding: 20px;
        color: #ffffff;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .pillarLbl {
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        opacity: 0.9;
        margin-bottom: 6px;
    }
    .pillarVal {
        font-size: 32px;
        font-weight: 900;
        font-family: monospace;
        word-break: break-all;
        line-height: 1.1;
    }

    /* Summary & Quartiles Grid */
    .mmmSummaryGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .mmmStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 16px;
    }
    .mmmStatBoxLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .mmmStatBoxVal {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Step Breakdown */
    .stepsBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 20px;
    }
    .stepRow {
        font-size: 13.5px;
        color: #334155;
        line-height: 1.6;
        margin-bottom: 8px;
    }

    .mmmGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .mmmGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="mmmCalcWrap">
    <div class="mmmCalcHeader">
        <div class="mmmCalcBadge"><i class="fas fa-chart-pie"></i> Descriptive Statistics & Central Tendency</div>
        <h1 class="mmmCalcTitle">Mean Median Mode Calculator</h1>
        <p class="mmmCalcSub">Calculate statistical central tendencies (Mean, Median, Mode), dispersion range, quartiles ($Q_1, Q_2, Q_3$), and interquartile ranges ($IQR$).</p>
    </div>

    <div class="mmmCalcCard">
        <label style="font-size: 13px; font-weight: 800; color: #475569; margin-bottom: 6px; display: block;">Enter sample values (separated by comma, spaces, or lines):</label>
        <textarea id="sampleInput" class="mmmInputArea" placeholder="e.g. 5, 8, 12, 14, 14, 16, 20, 22, 28">7, 12, 15, 18, 18, 22, 25, 30, 42</textarea>

        <!-- 4 Pillars Cards -->
        <div class="fourPillarsGrid">
            <!-- Mean -->
            <div class="pillarCard" style="background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);">
                <div class="pillarLbl"><i class="fas fa-calculator"></i> Mean (Average)</div>
                <div class="pillarVal" id="pMean">21.00</div>
            </div>

            <!-- Median -->
            <div class="pillarCard" style="background: linear-gradient(135deg, #8b5cf6 0%, #6d28d9 100%);">
                <div class="pillarLbl"><i class="fas fa-arrows-left-right"></i> Median (Middle)</div>
                <div class="pillarVal" id="pMedian">18.00</div>
            </div>

            <!-- Mode -->
            <div class="pillarCard" style="background: linear-gradient(135deg, #10b981 0%, #047857 100%);">
                <div class="pillarLbl"><i class="fas fa-repeat"></i> Mode (Most Common)</div>
                <div class="pillarVal" id="pMode">18</div>
            </div>

            <!-- Range -->
            <div class="pillarCard" style="background: linear-gradient(135deg, #f59e0b 0%, #b45309 100%);">
                <div class="pillarLbl"><i class="fas fa-arrows-left-right-to-line"></i> Range (Spread)</div>
                <div class="pillarVal" id="pRange">35</div>
            </div>
        </div>

        <!-- Quartiles & Five-Number Summary -->
        <div class="mmmSummaryGrid">
            <div class="mmmStatBox">
                <div class="mmmStatBoxLbl">Sample Size (N)</div>
                <div class="mmmStatBoxVal" id="stCount">9 items</div>
            </div>
            <div class="mmmStatBox">
                <div class="mmmStatBoxLbl">Sum (&Sigma;x)</div>
                <div class="mmmStatBoxVal" id="stSum">189</div>
            </div>
            <div class="mmmStatBox">
                <div class="mmmStatBoxLbl">Minimum (Min)</div>
                <div class="mmmStatBoxVal" id="stMin">7</div>
            </div>
            <div class="mmmStatBox">
                <div class="mmmStatBoxLbl">First Quartile (Q₁)</div>
                <div class="mmmStatBoxVal" id="stQ1" style="color: #6366f1;">13.5</div>
            </div>
            <div class="mmmStatBox">
                <div class="mmmStatBoxLbl">Third Quartile (Q₃)</div>
                <div class="mmmStatBoxVal" id="stQ3" style="color: #6366f1;">27.5</div>
            </div>
            <div class="mmmStatBox">
                <div class="mmmStatBoxLbl">Interquartile (IQR)</div>
                <div class="mmmStatBoxVal" id="stIQR" style="color: #ec4899;">14</div>
            </div>
        </div>

        <!-- Step by Step Breakdown -->
        <div class="stepsBox">
            <h4 style="margin: 0 0 12px; font-size: 14px; font-weight: 800; color: #0f172a;"><i class="fas fa-list-check" style="color: #9333ea;"></i> Step-by-Step Mathematical Explanation</h4>
            <div id="stepsList"></div>
        </div>

        <!-- Guide Box -->
        <div class="mmmGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #9333ea;"></i> When to Use Mean vs Median vs Mode</h4>
            <ul class="mmmGuideList">
                <li><strong>Mean:</strong> Best for symmetric distributions without extreme outliers. Highly sensitive to skewed data.</li>
                <li><strong>Median:</strong> Robust measure of center resistant to extreme outliers (ideal for income distributions and real estate prices).</li>
                <li><strong>Mode:</strong> The only measure of central tendency usable for categorical data (e.g. favorite colors, most popular shoe size).</li>
            </ul>
        </div>
    </div>

        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_a624cda1" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(79, 70, 229, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-calculator"></i> Calculate Mean Median Mode
            </button>
            <button type="button" id="btnResetTool_a624cda1" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
    </div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sampleInput = document.getElementById('sampleInput');

    const pMean = document.getElementById('pMean');
    const pMedian = document.getElementById('pMedian');
    const pMode = document.getElementById('pMode');
    const pRange = document.getElementById('pRange');

    const stCount = document.getElementById('stCount');
    const stSum = document.getElementById('stSum');
    const stMin = document.getElementById('stMin');
    const stQ1 = document.getElementById('stQ1');
    const stQ3 = document.getElementById('stQ3');
    const stIQR = document.getElementById('stIQR');
    const stepsList = document.getElementById('stepsList');

    function getPercentile(sorted, p) {
        if (sorted.length === 0) return 0;
        if (sorted.length === 1) return sorted[0];
        const index = p * (sorted.length - 1);
        const lower = Math.floor(index);
        const upper = Math.ceil(index);
        const weight = index - lower;
        return sorted[lower] * (1 - weight) + sorted[upper] * weight;
    }

    function calculate() {
        const text = sampleInput.value;
        const nums = text.split(/[\s,;]+/).map(x => parseFloat(x)).filter(x => !isNaN(x));

        if (nums.length === 0) {
            pMean.textContent = '-';
            pMedian.textContent = '-';
            pMode.textContent = '-';
            pRange.textContent = '-';
            stCount.textContent = '0';
            stSum.textContent = '0';
            stMin.textContent = '-';
            stQ1.textContent = '-';
            stQ3.textContent = '-';
            stIQR.textContent = '-';
            stepsList.innerHTML = '<div class="stepRow">Please enter numbers above.</div>';
            return;
        }

        const count = nums.length;
        const sum = nums.reduce((a, b) => a + b, 0);
        const mean = sum / count;

        const sorted = [...nums].sort((a, b) => a - b);
        const min = sorted[0];
        const max = sorted[sorted.length - 1];
        const range = max - min;

        // Median
        let median = 0;
        const mid = Math.floor(sorted.length / 2);
        if (sorted.length % 2 === 0) {
            median = (sorted[mid - 1] + sorted[mid]) / 2;
        } else {
            median = sorted[mid];
        }

        // Mode
        const freq = {};
        let maxFreq = 0;
        nums.forEach(n => {
            freq[n] = (freq[n] || 0) + 1;
            if (freq[n] > maxFreq) maxFreq = freq[n];
        });
        const modes = Object.keys(freq).filter(k => freq[k] === maxFreq);
        const modeStr = (maxFreq > 1 && modes.length < nums.length) ? modes.join(', ') : 'None (All unique)';

        // Quartiles
        const q1 = getPercentile(sorted, 0.25);
        const q3 = getPercentile(sorted, 0.75);
        const iqr = q3 - q1;

        pMean.textContent = mean.toFixed(2).replace(/\.00$/, '');
        pMedian.textContent = median.toFixed(2).replace(/\.00$/, '');
        pMode.textContent = modeStr;
        pRange.textContent = range.toFixed(2).replace(/\.00$/, '');

        stCount.textContent = `${count} items`;
        stSum.textContent = sum.toLocaleString();
        stMin.textContent = min;
        stQ1.textContent = q1.toFixed(2).replace(/\.00$/, '');
        stQ3.textContent = q3.toFixed(2).replace(/\.00$/, '');
        stIQR.textContent = iqr.toFixed(2).replace(/\.00$/, '');

        const steps = [
            `<strong>1. Ordered Dataset:</strong> [${sorted.join(', ')}]`,
            `<strong>2. Compute Mean (&Sigma;x / N):</strong> ${sum} / ${count} = <strong>${mean.toFixed(4)}</strong>`,
            `<strong>3. Find Median (Middle Rank):</strong> Position ${Math.floor((count + 1) / 2)} &rarr; <strong>${median}</strong>`,
            `<strong>4. Frequency of Mode:</strong> Most recurring value is <strong>${modeStr}</strong> (appeared ${maxFreq} times)`,
            `<strong>5. Dispersion Range:</strong> ${max} - ${min} = <strong>${range}</strong>`,
            `<strong>6. Quartiles & IQR:</strong> Q₁ = ${q1.toFixed(2)}, Q₃ = ${q3.toFixed(2)}, IQR (Q₃ - Q₁) = <strong>${iqr.toFixed(2)}</strong>`
        ];
        stepsList.innerHTML = steps.map(s => `<div class="stepRow"><i class="fas fa-angle-right" style="color: #9333ea; margin-right: 6px;"></i>${s}</div>`).join('');
    }

    sampleInput.addEventListener('input', calculate);
    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_a624cda1');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_a624cda1');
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
