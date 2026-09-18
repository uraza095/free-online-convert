@extends('layouts.app', ['title' => 'Standard Deviation Calculator - Sample (s) & Population (σ)', 'platforms' => $platforms])

@section('content')
<style>
    .sdCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .sdCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .sdCalcBadge {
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
    .sdCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .sdCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .sdCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Input Section */
    .sdInputArea {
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
    .sdInputArea:focus {
        outline: none;
        border-color: #0284c7;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    /* Dual Hero Cards: Sample vs Population */
    .sdDualHero {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .sdDualHero { grid-template-columns: 1fr; }
    }
    .sdHeroCard {
        border-radius: 16px;
        padding: 24px;
        color: #ffffff;
    }
    .sdHeroVal {
        font-size: 38px;
        font-weight: 900;
        font-family: monospace;
        line-height: 1.1;
        margin: 6px 0 10px;
    }

    /* Metrics Grid */
    .sdGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .sdStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 16px;
    }
    .sdStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .sdStatVal {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Deviation Table */
    .sdTableWrap {
        max-height: 240px;
        overflow-y: auto;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        margin-bottom: 20px;
    }
    .sdTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        text-align: left;
    }
    .sdTable th {
        background: #f1f5f9;
        padding: 10px 14px;
        font-weight: 800;
        color: #334155;
        position: sticky;
        top: 0;
    }
    .sdTable td {
        padding: 8px 14px;
        border-top: 1px solid #e2e8f0;
        font-family: monospace;
        color: #0f172a;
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

    .sdGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .sdGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="sdCalcWrap">
    <div class="sdCalcHeader">
        <div class="sdCalcBadge"><i class="fas fa-chart-line"></i> Sample & Population Dispersion Analysis</div>
        <h1 class="sdCalcTitle">Standard Deviation Calculator</h1>
        <p class="sdCalcSub">Calculate sample standard deviation ($s$), population standard deviation ($\sigma$), variance ($s^2, \sigma^2$), standard error of mean ($SEM$), and deviation tables.</p>
    </div>

    <div class="sdCalcCard">
        <label style="font-size: 13px; font-weight: 800; color: #475569; margin-bottom: 6px; display: block;">Enter sample values (separated by comma, spaces, or lines):</label>
        <textarea id="sdInput" class="sdInputArea" placeholder="e.g. 10, 12, 23, 23, 16, 23, 21, 16">10, 12, 23, 23, 16, 23, 21, 16</textarea>

        <!-- Dual Hero: Sample vs Population -->
        <div class="sdDualHero">
            <!-- Sample SD -->
            
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_660ae645" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(79, 70, 229, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-calculator"></i> Calculate Standard Deviation
            </button>
            <button type="button" id="btnResetTool_660ae645" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <div class="sdHeroCard" style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);">
                <div style="font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; opacity: 0.9;">Sample Standard Deviation (s)</div>
                <div class="sdHeroVal" id="heroSampleSD">5.2372</div>
                <div style="font-size: 13px; opacity: 0.9;" id="heroSampleVar">Sample Variance (s²): 27.4286</div>
            </div>

            <!-- Population SD -->
            <div class="sdHeroCard" style="background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);">
                <div style="font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; opacity: 0.9;">Population Standard Deviation (&sigma;)</div>
                <div class="sdHeroVal" id="heroPopSD">4.8989</div>
                <div style="font-size: 13px; opacity: 0.9;" id="heroPopVar">Population Variance (&sigma;²): 24.0000</div>
            </div>
        </div>

        <!-- Metrics Grid -->
        <div class="sdGrid">
            <div class="sdStatBox">
                <div class="sdStatLbl">Count (N)</div>
                <div class="sdStatVal" id="stCount">8 items</div>
            </div>
            <div class="sdStatBox">
                <div class="sdStatLbl">Mean (&mu; / x̄)</div>
                <div class="sdStatVal" id="stMean">18.00</div>
            </div>
            <div class="sdStatBox">
                <div class="sdStatLbl">Sum of Squares (SS)</div>
                <div class="sdStatVal" id="stSS">192.00</div>
            </div>
            <div class="sdStatBox">
                <div class="sdStatLbl">Standard Error (SEM)</div>
                <div class="sdStatVal" id="stSEM" style="color: #0284c7;">1.8516</div>
            </div>
            <div class="sdStatBox">
                <div class="sdStatLbl">Coeff of Variation (CV)</div>
                <div class="sdStatVal" id="stCV" style="color: #10b981;">29.10%</div>
            </div>
            <div class="sdStatBox">
                <div class="sdStatLbl">Total Sum (&Sigma;x)</div>
                <div class="sdStatVal" id="stSum">144</div>
            </div>
        </div>

        <!-- Deviation Table -->
        <div style="margin-bottom: 20px;">
            <h4 style="margin: 0 0 10px; font-size: 14px; font-weight: 800; color: #0f172a;"><i class="fas fa-table" style="color: #0284c7;"></i> Deviation From Mean Table $(x_i - \bar{x})^2$</h4>
            <div class="sdTableWrap">
                <table class="sdTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Value ($x_i$)</th>
                            <th>Deviation ($x_i - \bar{x}$)</th>
                            <th>Squared Deviation $(x_i - \bar{x})^2$</th>
                        </tr>
                    </thead>
                    <tbody id="sdTableBody"></tbody>
                </table>
            </div>
        </div>

        <!-- Step by Step Breakdown -->
        <div class="stepsBox">
            <h4 style="margin: 0 0 12px; font-size: 14px; font-weight: 800; color: #0f172a;"><i class="fas fa-list-check" style="color: #0284c7;"></i> Step-by-Step Calculation Proof</h4>
            <div id="stepsList"></div>
        </div>

        <!-- Guide Box -->
        <div class="sdGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #0284c7;"></i> Sample (s) vs Population (&sigma;) Standard Deviation</h4>
            <ul class="sdGuideList">
                <li><strong>Sample Standard Deviation ($s$):</strong> Used when your numbers represent a random sample drawn from a larger population. Applies Bessel's correction with denominator $(n - 1)$: $s = \sqrt{\frac{\sum (x_i - \bar{x})^2}{n - 1}}$.</li>
                <li><strong>Population Standard Deviation ($\sigma$):</strong> Used when your dataset represents the entire complete population. Uses denominator $N$: $\sigma = \sqrt{\frac{\sum (x_i - \mu)^2}{N}}$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sdInput = document.getElementById('sdInput');

    const heroSampleSD = document.getElementById('heroSampleSD');
    const heroSampleVar = document.getElementById('heroSampleVar');
    const heroPopSD = document.getElementById('heroPopSD');
    const heroPopVar = document.getElementById('heroPopVar');

    const stCount = document.getElementById('stCount');
    const stMean = document.getElementById('stMean');
    const stSS = document.getElementById('stSS');
    const stSEM = document.getElementById('stSEM');
    const stCV = document.getElementById('stCV');
    const stSum = document.getElementById('stSum');

    const sdTableBody = document.getElementById('sdTableBody');
    const stepsList = document.getElementById('stepsList');

    function calculate() {
        const text = sdInput.value;
        const nums = text.split(/[\s,;]+/).map(x => parseFloat(x)).filter(x => !isNaN(x));

        if (nums.length === 0) {
            heroSampleSD.textContent = '-';
            heroSampleVar.textContent = 'Sample Variance (s²): -';
            heroPopSD.textContent = '-';
            heroPopVar.textContent = 'Population Variance (σ²): -';
            stCount.textContent = '0';
            stMean.textContent = '-';
            stSS.textContent = '-';
            stSEM.textContent = '-';
            stCV.textContent = '-';
            stSum.textContent = '0';
            sdTableBody.innerHTML = '';
            stepsList.innerHTML = '<div class="stepRow">Please enter numbers above.</div>';
            return;
        }

        const count = nums.length;
        const sum = nums.reduce((a, b) => a + b, 0);
        const mean = sum / count;

        let sumSquares = 0;
        let tableRowsHtml = '';

        nums.forEach((n, i) => {
            const dev = n - mean;
            const sqDev = dev * dev;
            sumSquares += sqDev;
            tableRowsHtml += `
                <tr>
                    <td>${i + 1}</td>
                    <td>${n}</td>
                    <td>${dev >= 0 ? '+' : ''}${dev.toFixed(4)}</td>
                    <td>${sqDev.toFixed(4)}</td>
                </tr>
            `;
        });

        sdTableBody.innerHTML = tableRowsHtml;

        // Population
        const popVar = sumSquares / count;
        const popSD = Math.sqrt(popVar);

        // Sample (n > 1)
        const sampleVar = count > 1 ? (sumSquares / (count - 1)) : 0;
        const sampleSD = Math.sqrt(sampleVar);

        const sem = count > 1 ? (sampleSD / Math.sqrt(count)) : 0;
        const cv = mean !== 0 ? ((sampleSD / Math.abs(mean)) * 100) : 0;

        heroSampleSD.textContent = count > 1 ? sampleSD.toFixed(4) : 'N/A (N=1)';
        heroSampleVar.textContent = `Sample Variance (s²): ${count > 1 ? sampleVar.toFixed(4) : 'N/A'}`;

        heroPopSD.textContent = popSD.toFixed(4);
        heroPopVar.textContent = `Population Variance (σ²): ${popVar.toFixed(4)}`;

        stCount.textContent = `${count} items`;
        stMean.textContent = mean.toFixed(4);
        stSS.textContent = sumSquares.toFixed(4);
        stSEM.textContent = count > 1 ? sem.toFixed(4) : '-';
        stCV.textContent = `${cv.toFixed(2)}%`;
        stSum.textContent = sum.toLocaleString();

        const steps = [
            `<strong>1. Calculate Mean (x̄):</strong> ${sum} / ${count} = <code>${mean.toFixed(4)}</code>`,
            `<strong>2. Calculate Sum of Squared Deviations (SS):</strong> &Sigma;(xᵢ - x̄)² = <code>${sumSquares.toFixed(4)}</code>`,
            `<strong>3. Sample Variance (s²):</strong> SS / (n - 1) = ${sumSquares.toFixed(4)} / ${count - 1} = <code>${sampleVar.toFixed(4)}</code>`,
            `<strong>4. Sample Standard Deviation (s):</strong> &radic;(${sampleVar.toFixed(4)}) = <strong>${sampleSD.toFixed(4)}</strong>`,
            `<strong>5. Population Standard Deviation (&sigma;):</strong> &radic;(SS / N) = &radic;(${sumSquares.toFixed(4)} / ${count}) = <strong>${popSD.toFixed(4)}</strong>`
        ];
        stepsList.innerHTML = steps.map(s => `<div class="stepRow"><i class="fas fa-angle-right" style="color: #0284c7; margin-right: 6px;"></i>${s}</div>`).join('');
    }

    sdInput.addEventListener('input', calculate);
    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_660ae645');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_660ae645');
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
