@extends('layouts.app', ['title' => 'Average Calculator - Mean, Median, Mode & Weighted Average', 'platforms' => $platforms])

@section('content')
<style>
    .avgCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .avgCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .avgCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(14, 165, 233, 0.15) 0%, rgba(2, 132, 199, 0.15) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .avgCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .avgCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .avgCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Mode Tabs */
    .avgTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .avgTabBtn {
        background: none;
        border: none;
        font-size: 13.5px;
        font-weight: 800;
        color: #64748b;
        padding: 8px 16px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.15s;
    }
    .avgTabBtn.active {
        background: #f0f9ff;
        color: #0284c7;
    }

    /* Input Section */
    .avgInputArea {
        width: 100%;
        min-height: 120px;
        padding: 14px 16px;
        font-size: 16px;
        font-weight: 600;
        border: 2px solid #cbd5e1;
        border-radius: 14px;
        background: #f8fafc;
        color: #0f172a;
        font-family: monospace;
        resize: vertical;
        margin-bottom: 16px;
    }
    .avgInputArea:focus {
        outline: none;
        border-color: #0284c7;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    /* Weighted Rows */
    .weightedRow {
        display: grid;
        grid-template-columns: 1fr 1fr 40px;
        gap: 12px;
        align-items: center;
        margin-bottom: 10px;
    }
    .weightInput {
        padding: 10px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 700;
        background: #f8fafc;
    }
    .weightInput:focus {
        outline: none;
        border-color: #0284c7;
        background: #ffffff;
    }
    .delRowBtn {
        background: #fee2e2;
        color: #ef4444;
        border: none;
        width: 36px;
        height: 36px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 800;
    }
    .addRowBtn {
        background: #f1f5f9;
        border: 1px dashed #cbd5e1;
        color: #475569;
        font-weight: 800;
        font-size: 13px;
        padding: 10px;
        border-radius: 8px;
        cursor: pointer;
        width: 100%;
        margin-bottom: 16px;
    }

    /* Result Banner */
    .avgHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 16px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resMeanBig {
        font-size: 42px;
        font-weight: 900;
        color: #38bdf8;
        font-family: monospace;
        letter-spacing: -0.02em;
    }

    /* Metrics Grid */
    .avgGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .avgStatCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .avgStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 4px;
    }
    .avgStatVal {
        font-size: 20px;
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

    .avgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .avgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="avgCalcWrap">
    <div class="avgCalcHeader">
        <div class="avgCalcBadge"><i class="fas fa-chart-simple"></i> Statistical Mean, Median, Mode & Weights</div>
        <h1 class="avgCalcTitle">Average Calculator</h1>
        <p class="avgCalcSub">Compute arithmetic mean, median, mode, geometric & harmonic means, weighted averages, and standard deviations from numeric data sets.</p>
    </div>

    <div class="avgCalcCard">
        <!-- Tabs -->
        <div class="avgTabs">
            <button type="button" class="avgTabBtn active" id="tabSimpleBtn"><i class="fas fa-list-ol"></i> Simple Data Set</button>
            <button type="button" class="avgTabBtn" id="tabWeightedBtn"><i class="fas fa-weight-hanging"></i> Weighted Average (Value + Weight)</button>
        </div>

        <!-- Mode 1: Simple Dataset -->
        <div id="modeSimple">
            <label style="font-size: 13px; font-weight: 800; color: #475569; margin-bottom: 6px; display: block;">Enter numbers (separated by comma, spaces, or new lines):</label>
            <textarea id="numInput" class="avgInputArea" placeholder="e.g. 10, 25, 30, 45, 50, 25, 60">12, 18, 25, 30, 30, 45, 50, 70</textarea>
        </div>

        <!-- Mode 2: Weighted Average -->
        <div id="modeWeighted" style="display: none;">
            <div style="display: grid; grid-template-columns: 1fr 1fr 40px; gap: 12px; font-size: 12px; font-weight: 800; color: #475569; margin-bottom: 6px;">
                <span>Value (Number / Score)</span>
                <span>Weight (Credits / % / Count)</span>
                <span></span>
            </div>
            <div id="weightedContainer">
                <div class="weightedRow">
                    <input type="number" class="weightInput wVal" value="85" placeholder="Value">
                    <input type="number" class="weightInput wWgt" value="3" placeholder="Weight">
                    <button type="button" class="delRowBtn">&times;</button>
                </div>
                <div class="weightedRow">
                    <input type="number" class="weightInput wVal" value="92" placeholder="Value">
                    <input type="number" class="weightInput wWgt" value="4" placeholder="Weight">
                    <button type="button" class="delRowBtn">&times;</button>
                </div>
                <div class="weightedRow">
                    <input type="number" class="weightInput wVal" value="78" placeholder="Value">
                    <input type="number" class="weightInput wWgt" value="2" placeholder="Weight">
                    <button type="button" class="delRowBtn">&times;</button>
                </div>
            </div>
            <button type="button" class="addRowBtn" id="addRowBtn">&plus; Add Another Weighted Value</button>
        </div>

        <!-- Result Banner -->
        <div class="avgHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroAvgLabel">Arithmetic Mean (Average)</div>
            <div class="resMeanBig" id="resMeanBig">35</div>
            <div style="font-size: 13px; color: #94a3b8;" id="resSummary">Sum: 280 &bull; Total Count: 8 items</div>
        </div>

        <!-- Statistical Metrics Grid -->
        <div class="avgGrid" id="statsGrid">
            <div class="avgStatCard">
                <div class="avgStatLbl">Median</div>
                <div class="avgStatVal" id="statMedian" style="color: #0284c7;">30</div>
            </div>
            <div class="avgStatCard">
                <div class="avgStatLbl">Mode</div>
                <div class="avgStatVal" id="statMode" style="color: #10b981;">30</div>
            </div>
            <div class="avgStatCard">
                <div class="avgStatLbl">Range (Max - Min)</div>
                <div class="avgStatVal" id="statRange">58 (12 - 70)</div>
            </div>
            <div class="avgStatCard">
                <div class="avgStatLbl">Geometric Mean</div>
                <div class="avgStatVal" id="statGeom">30.12</div>
            </div>
            <div class="avgStatCard">
                <div class="avgStatLbl">Harmonic Mean</div>
                <div class="avgStatVal" id="statHarm">25.46</div>
            </div>
            <div class="avgStatCard">
                <div class="avgStatLbl">Std Deviation (&sigma;)</div>
                <div class="avgStatVal" id="statSD">19.04</div>
            </div>
        </div>

        <!-- Step by Step Breakdown -->
        <div class="stepsBox">
            <h4 style="margin: 0 0 12px; font-size: 14px; font-weight: 800; color: #0f172a;"><i class="fas fa-list-ol" style="color: #0284c7;"></i> Step-by-Step Calculation Breakdown</h4>
            <div id="stepsList"></div>
        </div>

        <!-- Guide Box -->
        <div class="avgGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #0284c7;"></i> Mathematical Definitions</h4>
            <ul class="avgGuideList">
                <li><strong>Arithmetic Mean ($\bar{x}$):</strong> Sum of all values divided by count: $\frac{\sum x_i}{N}$.</li>
                <li><strong>Median:</strong> Middle value in an ordered dataset (or average of two middle values if $N$ is even).</li>
                <li><strong>Mode:</strong> Number that appears most frequently in the sample.</li>
                <li><strong>Weighted Average:</strong> $\frac{\sum (w_i \cdot x_i)}{\sum w_i}$, ideal for calculating GPAs and graded coursework.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabSimpleBtn = document.getElementById('tabSimpleBtn');
    const tabWeightedBtn = document.getElementById('tabWeightedBtn');
    const modeSimple = document.getElementById('modeSimple');
    const modeWeighted = document.getElementById('modeWeighted');

    const numInput = document.getElementById('numInput');
    const weightedContainer = document.getElementById('weightedContainer');
    const addRowBtn = document.getElementById('addRowBtn');

    const heroAvgLabel = document.getElementById('heroAvgLabel');
    const resMeanBig = document.getElementById('resMeanBig');
    const resSummary = document.getElementById('resSummary');
    const statsGrid = document.getElementById('statsGrid');
    const statMedian = document.getElementById('statMedian');
    const statMode = document.getElementById('statMode');
    const statRange = document.getElementById('statRange');
    const statGeom = document.getElementById('statGeom');
    const statHarm = document.getElementById('statHarm');
    const statSD = document.getElementById('statSD');
    const stepsList = document.getElementById('stepsList');

    let activeTab = 'simple';

    function setTab(tab) {
        activeTab = tab;
        if (tab === 'simple') {
            tabSimpleBtn.classList.add('active');
            tabWeightedBtn.classList.remove('active');
            modeSimple.style.display = 'block';
            modeWeighted.style.display = 'none';
            statsGrid.style.display = 'grid';
            heroAvgLabel.textContent = 'Arithmetic Mean (Average)';
            calcSimple();
        } else {
            tabWeightedBtn.classList.add('active');
            tabSimpleBtn.classList.remove('active');
            modeWeighted.style.display = 'block';
            modeSimple.style.display = 'none';
            statsGrid.style.display = 'none';
            heroAvgLabel.textContent = 'Weighted Average';
            calcWeighted();
        }
    }

    tabSimpleBtn.onclick = () => setTab('simple');
    tabWeightedBtn.onclick = () => setTab('weighted');

    function calcSimple() {
        const text = numInput.value;
        const nums = text.split(/[\s,;]+/).map(x => parseFloat(x)).filter(x => !isNaN(x));

        if (nums.length === 0) {
            resMeanBig.textContent = '0';
            resSummary.textContent = 'Please enter at least one number';
            return;
        }

        const count = nums.length;
        const sum = nums.reduce((a, b) => a + b, 0);
        const mean = sum / count;

        // Sort for median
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
        const modeStr = (maxFreq > 1 && modes.length < nums.length) ? modes.join(', ') : 'None';

        // Geometric & Harmonic Mean
        const allPos = nums.every(n => n > 0);
        let geom = '-';
        let harm = '-';
        if (allPos) {
            const prodLog = nums.reduce((acc, v) => acc + Math.log(v), 0);
            geom = Math.exp(prodLog / count).toFixed(2);
            const sumInv = nums.reduce((acc, v) => acc + (1 / v), 0);
            harm = (count / sumInv).toFixed(2);
        }

        // Standard Deviation
        const variance = nums.reduce((acc, v) => acc + Math.pow(v - mean, 2), 0) / count;
        const sd = Math.sqrt(variance);

        resMeanBig.textContent = mean.toFixed(2).replace(/\.00$/, '');
        resSummary.textContent = `Sum: ${sum.toLocaleString()} \u2022 Total Count: ${count} numbers \u2022 Min: ${min} \u2022 Max: ${max}`;

        statMedian.textContent = median.toFixed(2).replace(/\.00$/, '');
        statMode.textContent = modeStr;
        statRange.textContent = `${range} (${min} \u2192 ${max})`;
        statGeom.textContent = geom;
        statHarm.textContent = harm;
        statSD.textContent = sd.toFixed(2);

        const steps = [
            `<strong>1. Sum of all values (&Sigma;x):</strong> ${nums.join(' + ')} = <code>${sum}</code>`,
            `<strong>2. Arithmetic Mean:</strong> &Sigma;x / N = ${sum} / ${count} = <strong>${mean.toFixed(4)}</strong>`,
            `<strong>3. Sorted Dataset:</strong> [${sorted.join(', ')}]`,
            `<strong>4. Median (Middle Element):</strong> <strong>${median}</strong>`,
            `<strong>5. Sample Variance (&sigma;&sup2;):</strong> <code>${variance.toFixed(4)}</code> (SD: <code>${sd.toFixed(4)}</code>)`
        ];
        stepsList.innerHTML = steps.map(s => `<div class="stepRow"><i class="fas fa-angle-right" style="color: #0284c7; margin-right: 6px;"></i>${s}</div>`).join('');
    }

    function calcWeighted() {
        const rows = weightedContainer.querySelectorAll('.weightedRow');
        let totalWeightedSum = 0;
        let totalWeights = 0;
        const steps = [];

        rows.forEach((row, i) => {
            const v = parseFloat(row.querySelector('.wVal').value) || 0;
            const w = parseFloat(row.querySelector('.wWgt').value) || 0;
            const prod = v * w;
            totalWeightedSum += prod;
            totalWeights += w;
            steps.push(`<strong>Item ${i + 1}:</strong> ${v} &times; weight(${w}) = <code>${prod}</code>`);
        });

        if (totalWeights === 0) {
            resMeanBig.textContent = '0';
            resSummary.textContent = 'Total weight cannot be zero';
            return;
        }

        const weightedAvg = totalWeightedSum / totalWeights;
        resMeanBig.textContent = weightedAvg.toFixed(2).replace(/\.00$/, '');
        resSummary.textContent = `Sum of Weighted Products: ${totalWeightedSum} \u2022 Total Sum of Weights: ${totalWeights}`;

        steps.push(`<strong>Sum of (Value &times; Weight):</strong> <code>${totalWeightedSum}</code>`);
        steps.push(`<strong>Sum of Weights:</strong> <code>${totalWeights}</code>`);
        steps.push(`<strong>Weighted Average:</strong> ${totalWeightedSum} / ${totalWeights} = <strong>${weightedAvg.toFixed(4)}</strong>`);

        stepsList.innerHTML = steps.map(s => `<div class="stepRow"><i class="fas fa-angle-right" style="color: #0284c7; margin-right: 6px;"></i>${s}</div>`).join('');
    }

    function bindWeightedRows() {
        weightedContainer.querySelectorAll('.weightInput').forEach(el => {
            el.removeEventListener('input', calcWeighted);
            el.addEventListener('input', calcWeighted);
        });
        weightedContainer.querySelectorAll('.delRowBtn').forEach(btn => {
            btn.onclick = function() {
                if (weightedContainer.querySelectorAll('.weightedRow').length > 1) {
                    btn.closest('.weightedRow').remove();
                    calcWeighted();
                }
            };
        });
    }

    addRowBtn.onclick = function() {
        const div = document.createElement('div');
        div.className = 'weightedRow';
        div.innerHTML = `
            <input type="number" class="weightInput wVal" value="80" placeholder="Value">
            <input type="number" class="weightInput wWgt" value="1" placeholder="Weight">
            <button type="button" class="delRowBtn">&times;</button>
        `;
        weightedContainer.appendChild(div);
        bindWeightedRows();
        calcWeighted();
    };

    numInput.addEventListener('input', calcSimple);
    bindWeightedRows();
    calcSimple();
});
</script>
@endsection
