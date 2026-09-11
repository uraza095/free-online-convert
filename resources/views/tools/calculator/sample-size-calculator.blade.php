@extends('layouts.app', ['title' => 'Sample Size Calculator - Survey, Clinical & Statistical Sampling', 'platforms' => $platforms])

@section('content')
<style>
    .sampleCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .sampleCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .sampleCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.15) 0%, rgba(5, 150, 105, 0.15) 100%);
        color: #059669;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .sampleCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .sampleCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .sampleCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .sampleTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .sampleTabBtn {
        background: none;
        border: none;
        font-size: 13.5px;
        font-weight: 800;
        color: #64748b;
        padding: 8px 16px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.15s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .sampleTabBtn.active {
        background: #d1fae5;
        color: #059669;
    }

    .sampleFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .sampleField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .sampleField label {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .sampleInput, .sampleSelect {
        width: 100%;
        height: 44px;
        padding: 8px 14px;
        border-radius: 10px;
        border: 1.5px solid #cbd5e1;
        font-size: 15px;
        font-weight: 600;
        color: #0f172a;
        background: #f8fafc;
        transition: border-color 0.15s, box-shadow 0.15s;
        box-sizing: border-box;
    }
    .sampleInput:focus, .sampleSelect:focus {
        outline: none;
        border-color: #059669;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.12);
    }
    .sampleHelp {
        font-size: 11.5px;
        color: #64748b;
        line-height: 1.3;
    }

    /* Hero Result Card */
    .sampleHeroCard {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border-radius: 16px;
        padding: 24px;
        color: #ffffff;
        text-align: center;
        margin-bottom: 24px;
    }
    .resSampleBig {
        font-size: 42px;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: #34d399;
        margin: 6px 0;
        word-break: break-word;
    }

    /* Stats Grid */
    .sampleStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .sampleStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
    }
    .sampleStatLbl {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 4px;
    }
    .sampleStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        word-break: break-word;
    }

    /* Sensitivity Table */
    .sampleTableCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 24px;
        overflow-x: auto;
    }
    .sampleTableTitle {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .sampleTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .sampleTable th, .sampleTable td {
        padding: 10px 14px;
        border-bottom: 1px solid #e2e8f0;
    }
    .sampleTable th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
    }
    .sampleTable tr:hover {
        background: #f1f5f9;
    }
    .highlightRow {
        background: #ecfdf5 !important;
        font-weight: 700;
        color: #065f46;
    }

    /* Step-by-Step Box */
    .sampleStepsBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
    }
    .sampleStepsTitle {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .sampleStepItem {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 12px;
    }
    .sampleStepItem:last-child {
        margin-bottom: 0;
    }
    .sampleStepNum {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        border-radius: 99px;
        background: #059669;
        color: #ffffff;
        font-weight: 800;
        font-size: 12px;
        flex-shrink: 0;
    }
    .sampleStepText {
        font-size: 13.5px;
        color: #334155;
        line-height: 1.5;
    }

    .sampleGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .sampleGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="sampleCalcWrap">
    <div class="sampleCalcHeader">
        <div class="sampleCalcBadge"><i class="fas fa-users-viewfinder"></i> Cochran &amp; Yamane Sampling Formula Engine</div>
        <h1 class="sampleCalcTitle">Sample Size Calculator</h1>
        <p class="sampleCalcSub">Determine the statistically required sample size for surveys, scientific research, A/B testing, and quality control with custom confidence levels, margins of error, and finite population corrections.</p>
    </div>

    <div class="sampleCalcCard">
        <!-- Tabs -->
        <div class="sampleTabs">
            <button type="button" class="sampleTabBtn active" id="tabFindSample"><i class="fas fa-calculator"></i> Calculate Sample Size (n)</button>
            <button type="button" class="sampleTabBtn" id="tabFindMargin"><i class="fas fa-arrows-split-up-and-left"></i> Find Margin of Error (e)</button>
        </div>

        <!-- Mode 1: Calculate Sample Size -->
        <div class="sampleFormGrid" id="gridFindSample">
            <div class="sampleField">
                <label for="confLevel">Confidence Level (%):</label>
                <select id="confLevel" class="sampleSelect">
                    <option value="90">90% (Z = 1.645)</option>
                    <option value="95" selected>95% (Z = 1.960) — Standard</option>
                    <option value="99">99% (Z = 2.576) — High Rigor</option>
                    <option value="99.9">99.9% (Z = 3.291)</option>
                    <option value="80">80% (Z = 1.282)</option>
                    <option value="85">85% (Z = 1.440)</option>
                </select>
                <span class="sampleHelp">Likelihood that results mirror the true population.</span>
            </div>

            <div class="sampleField">
                <label for="marginError">Margin of Error (%):</label>
                <input type="number" id="marginError" class="sampleInput" value="5" min="0.01" max="50" step="0.1">
                <span class="sampleHelp">Max acceptable deviation from true population (e.g. ±5%).</span>
            </div>

            <div class="sampleField">
                <label for="popSize">Population Size (N):</label>
                <input type="number" id="popSize" class="sampleInput" placeholder="Leave empty if infinite" value="20000" min="1" step="1">
                <span class="sampleHelp">Total group size (leave blank for infinite / unknown).</span>
            </div>

            <div class="sampleField">
                <label for="propP">Expected Proportion (p %):</label>
                <input type="number" id="propP" class="sampleInput" value="50" min="1" max="99" step="1">
                <span class="sampleHelp">Default 50% gives the most conservative (safest) sample size.</span>
            </div>
        </div>

        <!-- Mode 2: Calculate Margin of Error -->
        <div class="sampleFormGrid" id="gridFindMargin" style="display: none;">
            <div class="sampleField">
                <label for="moeConfLevel">Confidence Level (%):</label>
                <select id="moeConfLevel" class="sampleSelect">
                    <option value="90">90% (Z = 1.645)</option>
                    <option value="95" selected>95% (Z = 1.960)</option>
                    <option value="99">99% (Z = 2.576)</option>
                    <option value="99.9">99.9% (Z = 3.291)</option>
                    <option value="80">80% (Z = 1.282)</option>
                </select>
            </div>

            <div class="sampleField">
                <label for="sampleN">Observed Sample Size (n):</label>
                <input type="number" id="sampleN" class="sampleInput" value="384" min="1" step="1">
            </div>

            <div class="sampleField">
                <label for="moePopSize">Population Size (N):</label>
                <input type="number" id="moePopSize" class="sampleInput" placeholder="Leave empty if infinite" value="20000" min="1" step="1">
            </div>

            <div class="sampleField">
                <label for="moePropP">Sample Proportion (p %):</label>
                <input type="number" id="moePropP" class="sampleInput" value="50" min="1" max="99" step="1">
            </div>
        </div>

        <!-- Hero Result Card -->
        <div class="sampleHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroSampleLbl">Recommended Sample Size</div>
            <div class="resSampleBig" id="resSampleBig">377 respondents</div>
            <div style="font-size: 13.5px; color: #cbd5e1;" id="resSampleSummary">95% Confidence &bull; ±5% Margin of Error &bull; Finite Population N = 20,000</div>
        </div>

        <!-- Metrics Grid -->
        <div class="sampleStatsGrid">
            <div class="sampleStatBox">
                <div class="sampleStatLbl">Z-Score Critical Value</div>
                <div class="sampleStatVal" id="stZScore" style="color: #059669;">1.960</div>
            </div>
            <div class="sampleStatBox">
                <div class="sampleStatLbl">Infinite Population Baseline (n₀)</div>
                <div class="sampleStatVal" id="stBaseN" style="color: #0284c7;">385 respondents</div>
            </div>
            <div class="sampleStatBox">
                <div class="sampleStatLbl">Finite Population Reduction</div>
                <div class="sampleStatVal" id="stReduction" style="color: #9333ea;">-2.1% (8 saved)</div>
            </div>
            <div class="sampleStatBox">
                <div class="sampleStatLbl">Sampling Fraction (n / N)</div>
                <div class="sampleStatVal" id="stFraction" style="color: #ea580c;">1.89%</div>
            </div>
        </div>

        <!-- Sensitivity Matrix Table -->
        <div class="sampleTableCard">
            <div class="sampleTableTitle"><i class="fas fa-table"></i> Sample Size Matrix Across Confidence Levels &amp; Margins of Error</div>
            <table class="sampleTable">
                <thead>
                    <tr>
                        <th>Margin of Error (e)</th>
                        <th>90% Confidence (Z=1.645)</th>
                        <th>95% Confidence (Z=1.960)</th>
                        <th>99% Confidence (Z=2.576)</th>
                    </tr>
                </thead>
                <tbody id="matrixTableBody">
                    <!-- Dynamic Matrix Rows -->
                </tbody>
            </table>
        </div>

        <!-- Step-by-Step Breakdown -->
        <div class="sampleStepsBox">
            <div class="sampleStepsTitle"><i class="fas fa-list-ol"></i> Step-by-Step Statistical Calculation</div>
            <div id="sampleStepsList"></div>
        </div>

        <!-- Educational Reference Guide -->
        <div class="sampleGuideBox">
            <h2 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0 0 10px;"><i class="fas fa-book-open"></i> Sample Size Statistical Reference &amp; Guidelines</h2>
            <ul class="sampleGuideList">
                <li><strong>Cochran's Formula for Infinite Populations:</strong> \(n_0 = \frac{Z^2 \cdot p(1 - p)}{e^2}\), where \(Z\) is the standard normal critical value, \(p\) is the population proportion, and \(e\) is the acceptable margin of error.</li>
                <li><strong>Finite Population Correction (FPC):</strong> When sampling from a known population \(N\), the adjusted sample size is \(n = \frac{n_0}{1 + \frac{n_0 - 1}{N}}\). FPC becomes meaningful when the sample size exceeds 5% of the total population.</li>
                <li><strong>Proportion \(p = 0.50\):</strong> In statistical survey design, \(p = 0.50\) produces the maximum variance (\(p(1-p) = 0.25\)), guaranteeing that your chosen sample size will be sufficient regardless of the actual response split.</li>
                <li><strong>Margin of Error (\(e\)):</strong> An error of \(\pm 5\%\) is the industry standard for commercial, market, and opinion polling. High-stakes clinical research typically requires \(\pm 1\%\) to \(\pm 3\%\).</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let currentMode = 'findsample';

    const tabFindSample = document.getElementById('tabFindSample');
    const tabFindMargin = document.getElementById('tabFindMargin');

    const gridFindSample = document.getElementById('gridFindSample');
    const gridFindMargin = document.getElementById('gridFindMargin');

    // Inputs Mode 1
    const confLevelEl = document.getElementById('confLevel');
    const marginErrorEl = document.getElementById('marginError');
    const popSizeEl = document.getElementById('popSize');
    const propPEl = document.getElementById('propP');

    // Inputs Mode 2
    const moeConfLevelEl = document.getElementById('moeConfLevel');
    const sampleNEl = document.getElementById('sampleN');
    const moePopSizeEl = document.getElementById('moePopSize');
    const moePropPEl = document.getElementById('moePropP');

    // Outputs
    const heroSampleLbl = document.getElementById('heroSampleLbl');
    const resSampleBig = document.getElementById('resSampleBig');
    const resSampleSummary = document.getElementById('resSampleSummary');
    const stZScore = document.getElementById('stZScore');
    const stBaseN = document.getElementById('stBaseN');
    const stReduction = document.getElementById('stReduction');
    const stFraction = document.getElementById('stFraction');
    const matrixTableBody = document.getElementById('matrixTableBody');
    const sampleStepsList = document.getElementById('sampleStepsList');

    const zMap = {
        '80': 1.282,
        '85': 1.440,
        '90': 1.645,
        '95': 1.960,
        '99': 2.576,
        '99.9': 3.291
    };

    function setMode(mode) {
        currentMode = mode;
        [tabFindSample, tabFindMargin].forEach(t => t.classList.remove('active'));
        gridFindSample.style.display = 'none';
        gridFindMargin.style.display = 'none';

        if (mode === 'findsample') {
            tabFindSample.classList.add('active');
            gridFindSample.style.display = 'grid';
        } else {
            tabFindMargin.classList.add('active');
            gridFindMargin.style.display = 'grid';
        }
        calculate();
    }

    tabFindSample.addEventListener('click', () => setMode('findsample'));
    tabFindMargin.addEventListener('click', () => setMode('findmargin'));

    function addStep(num, text) {
        const item = document.createElement('div');
        item.className = 'sampleStepItem';
        item.innerHTML = `<span class="sampleStepNum">${num}</span><div class="sampleStepText">${text}</div>`;
        sampleStepsList.appendChild(item);
    }

    function calcSampleFor(z, eDec, pDec, N) {
        const n0 = (Math.pow(z, 2) * pDec * (1 - pDec)) / Math.pow(eDec, 2);
        if (N && N > 0) {
            const adjusted = n0 / (1 + ((n0 - 1) / N));
            return Math.ceil(adjusted);
        }
        return Math.ceil(n0);
    }

    function calculate() {
        sampleStepsList.innerHTML = '';

        if (currentMode === 'findsample') {
            const cStr = confLevelEl.value;
            const z = zMap[cStr] || 1.960;
            const ePct = parseFloat(marginErrorEl.value);
            const pPct = parseFloat(propPEl.value);
            const N = parseFloat(popSizeEl.value);

            if (isNaN(ePct) || ePct <= 0 || isNaN(pPct) || pPct <= 0 || pPct >= 100) return;

            const eDec = ePct / 100;
            const pDec = pPct / 100;

            const n0 = (Math.pow(z, 2) * pDec * (1 - pDec)) / Math.pow(eDec, 2);
            const n0Ceil = Math.ceil(n0);

            let finalN = n0Ceil;
            const hasPop = !isNaN(N) && N > 0;

            if (hasPop) {
                const adjusted = n0 / (1 + ((n0 - 1) / N));
                finalN = Math.ceil(adjusted);
            }

            heroSampleLbl.textContent = 'Statistically Required Sample Size';
            resSampleBig.textContent = `${finalN.toLocaleString()} respondents`;

            const popText = hasPop ? `Finite Population N = ${N.toLocaleString()}` : 'Infinite / Large Population';
            resSampleSummary.textContent = `${cStr}% Confidence Level \u2022 \u00B1${ePct}% Margin of Error \u2022 ${popText}`;

            stZScore.textContent = `${z.toFixed(3)} (${cStr}%)`;
            stBaseN.textContent = `${n0Ceil.toLocaleString()} respondents`;

            if (hasPop) {
                const diff = n0Ceil - finalN;
                const pctSaved = ((diff / n0Ceil) * 100).toFixed(1);
                stReduction.textContent = diff > 0 ? `-${pctSaved}% (${diff.toLocaleString()} saved)` : '0% (minimal)';
                const frac = ((finalN / N) * 100).toFixed(2);
                stFraction.textContent = `${frac}% of population`;
            } else {
                stReduction.textContent = 'None (Infinite N)';
                stFraction.textContent = '< 0.01% (Effectively 0)';
            }

            // Steps
            addStep(1, `Identify statistical parameters: Confidence Level = <strong>${cStr}%</strong> &rarr; Critical Z-value <strong>Z = ${z}</strong>; Margin of Error <strong>e = ${ePct}% = ${eDec}</strong>; Proportion <strong>p = ${pPct}% = ${pDec}</strong>.`);
            addStep(2, `Apply Cochran's Formula for large populations:<br>
                <strong>n₀ = (Z² × p × (1 - p)) / e²</strong> = (${z}² × ${pDec} × ${1 - pDec}) / (${eDec}²)<br>
                = (${Math.pow(z, 2).toFixed(4)} × ${(pDec * (1 - pDec)).toFixed(4)}) / ${Math.pow(eDec, 4) ? Math.pow(eDec, 2).toFixed(6) : Math.pow(eDec, 2)} = <strong>${n0.toFixed(2)}</strong> &rarr; rounds up to <strong>${n0Ceil.toLocaleString()}</strong>.`);

            if (hasPop) {
                addStep(3, `Adjust for finite population size <strong>N = ${N.toLocaleString()}</strong> using Finite Population Correction (FPC):<br>
                    <strong>n = n₀ / (1 + (n₀ - 1) / N)</strong> = ${n0.toFixed(2)} / (1 + (${n0.toFixed(2)} - 1) / ${N})<br>
                    = ${n0.toFixed(2)} / (1 + ${( (n0 - 1) / N ).toFixed(6)}) = <strong>${finalN.toLocaleString()} respondents</strong>.`);
            } else {
                addStep(3, `Since population is unknown or infinite, no finite population correction is necessary. Required sample size remains <strong>${finalN.toLocaleString()} respondents</strong>.`);
            }

            // Render Sensitivity Matrix
            renderMatrix(hasPop ? N : null, pDec, ePct);

        } else if (currentMode === 'findmargin') {
            const cStr = moeConfLevelEl.value;
            const z = zMap[cStr] || 1.960;
            const n = parseFloat(sampleNEl.value);
            const pPct = parseFloat(moePropPEl.value);
            const N = parseFloat(moePopSizeEl.value);

            if (isNaN(n) || n <= 0 || isNaN(pPct) || pPct <= 0 || pPct >= 100) return;

            const pDec = pPct / 100;
            const hasPop = !isNaN(N) && N > 0;

            let moeDec = z * Math.sqrt((pDec * (1 - pDec)) / n);
            if (hasPop && N > n) {
                const fpc = Math.sqrt((N - n) / (N - 1));
                moeDec *= fpc;
            }

            const moePct = (moeDec * 100).toFixed(2);

            heroSampleLbl.textContent = 'Calculated Margin of Error';
            resSampleBig.textContent = `\u00B1${moePct}%`;

            const popText = hasPop ? `Finite Population N = ${N.toLocaleString()}` : 'Infinite Population';
            resSampleSummary.textContent = `Sample Size n = ${n.toLocaleString()} \u2022 ${cStr}% Confidence \u2022 ${popText}`;

            stZScore.textContent = `${z.toFixed(3)} (${cStr}%)`;
            stBaseN.textContent = `${n.toLocaleString()} respondents`;
            stReduction.textContent = hasPop ? `Adjusted with FPC` : 'Standard Error';
            stFraction.textContent = hasPop ? `${((n / N) * 100).toFixed(2)}% of N` : 'N/A';

            addStep(1, `Given sample size <strong>n = ${n.toLocaleString()}</strong>, Confidence <strong>${cStr}% (Z = ${z})</strong>, and proportion <strong>p = ${pPct}%</strong>.`);
            addStep(2, `Compute standard error: <strong>SE = √[p(1 - p) / n]</strong> = √[${(pDec * (1 - pDec)).toFixed(4)} / ${n}] = <strong>${Math.sqrt((pDec * (1 - pDec)) / n).toFixed(5)}</strong>.`);
            if (hasPop && N > n) {
                const fpc = Math.sqrt((N - n) / (N - 1));
                addStep(3, `Multiply by Finite Population Correction: <strong>FPC = √[(N - n) / (N - 1)] = ${fpc.toFixed(4)}</strong>.`);
                addStep(4, `Margin of Error: <strong>e = Z × SE × FPC = ${z} × ${Math.sqrt((pDec * (1 - pDec)) / n).toFixed(5)} × ${fpc.toFixed(4)} = \u00B1${moePct}%</strong>.`);
            } else {
                addStep(3, `Margin of Error: <strong>e = Z × SE = ${z} × ${Math.sqrt((pDec * (1 - pDec)) / n).toFixed(5)} = \u00B1${moePct}%</strong>.`);
            }

            renderMatrix(hasPop ? N : null, pDec, parseFloat(moePct));
        }
    }

    function renderMatrix(N, pDec, currentE) {
        matrixTableBody.innerHTML = '';
        const errors = [1, 2, 3, 5, 7, 10];
        const confs = [
            { z: zMap['90'] },
            { z: zMap['95'] },
            { z: zMap['99'] }
        ];

        errors.forEach(e => {
            const tr = document.createElement('tr');
            if (Math.abs(e - currentE) < 0.2) {
                tr.className = 'highlightRow';
            }
            const tdError = document.createElement('td');
            tdError.innerHTML = `<strong>\u00B1${e}%</strong>`;
            tr.appendChild(tdError);

            confs.forEach(c => {
                const td = document.createElement('td');
                const nRes = calcSampleFor(c.z, e / 100, pDec, N);
                td.textContent = `${nRes.toLocaleString()} respondents`;
                tr.appendChild(td);
            });

            matrixTableBody.appendChild(tr);
        });
    }

    [confLevelEl, marginErrorEl, popSizeEl, propPEl, moeConfLevelEl, sampleNEl, moePopSizeEl, moePropPEl].forEach(el => {
        if (el) el.addEventListener('input', calculate);
    });

    calculate();
});
</script>
@endsection
