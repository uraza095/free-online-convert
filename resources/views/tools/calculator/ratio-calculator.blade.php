@extends('layouts.app', ['title' => 'Ratio Calculator - Solve Proportions, Simplify & Scale Ratios', 'platforms' => $platforms])

@section('content')
<style>
    .ratioCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .ratioCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ratioCalcBadge {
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
    .ratioCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ratioCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ratioCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .ratioTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .ratioTabBtn {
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
    .ratioTabBtn.active {
        background: #ecfdf5;
        color: #059669;
    }

    /* Ratio Form Elements */
    .ratioRow {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 12px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 28px 16px;
        margin-bottom: 24px;
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
    }
    .ratioInput {
        width: 110px;
        height: 52px;
        text-align: center;
        font-size: 20px;
        font-weight: 800;
        border: 2px solid #cbd5e1;
        border-radius: 12px;
        background: #ffffff;
        color: #0f172a;
    }
    .ratioInput:focus {
        outline: none;
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }
    .ratioInput.target {
        border-color: #10b981;
        background: #f0fdf4;
        color: #059669;
    }

    /* Results Card */
    .ratioResCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 16px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resValBig {
        font-size: 38px;
        font-weight: 900;
        color: #10b981;
        font-family: monospace;
        letter-spacing: -0.02em;
    }

    /* Proportional Color Bar */
    .propBarContainer {
        height: 24px;
        border-radius: 99px;
        overflow: hidden;
        display: flex;
        margin-top: 14px;
        background: #334155;
    }
    .propBarSeg {
        height: 100%;
        transition: width 0.3s;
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

    .ratioGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .ratioGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="ratioCalcWrap">
    <div class="ratioCalcHeader">
        <div class="ratioCalcBadge"><i class="fas fa-scale-balanced"></i> Proportions, Simplification & Scaling</div>
        <h1 class="ratioCalcTitle">Ratio Calculator</h1>
        <p class="ratioCalcSub">Solve missing variables in proportions ($A : B = C : D$), reduce ratios to simplest forms, scale dimensions, and divide quantities into proportional shares.</p>
    </div>

    <div class="ratioCalcCard">
        <!-- Tabs -->
        <div class="ratioTabs">
            <button type="button" class="ratioTabBtn active" id="tabSolveBtn"><i class="fas fa-xmark"></i> Solve Proportion (A:B = C:D)</button>
            <button type="button" class="ratioTabBtn" id="tabSimplifyBtn"><i class="fas fa-compress"></i> Simplify Ratio</button>
            <button type="button" class="ratioTabBtn" id="tabScaleBtn"><i class="fas fa-up-right-and-down-left-from-center"></i> Scale Ratio</button>
            <button type="button" class="ratioTabBtn" id="tabSplitBtn"><i class="fas fa-pie-chart"></i> Split Total into Ratio</button>
        </div>

        <!-- Mode 1: Solve Missing Value -->
        <div id="modeSolve">
            <div style="font-size: 13px; color: #64748b; margin-bottom: 12px; font-weight: 700; text-align: center;">Leave any ONE box blank or enter "x" to solve for that missing term:</div>
            <div class="ratioRow">
                <input type="number" id="pA" class="ratioInput" value="3" placeholder="A" step="any">
                <span>:</span>
                <input type="number" id="pB" class="ratioInput" value="4" placeholder="B" step="any">
                <span style="color: #10b981; margin: 0 8px;">=</span>
                <input type="number" id="pC" class="ratioInput" value="9" placeholder="C" step="any">
                <span>:</span>
                <input type="number" id="pD" class="ratioInput target" placeholder="x" step="any">
            </div>
        </div>

        <!-- Mode 2: Simplify Ratio -->
        <div id="modeSimplify" style="display: none;">
            <div class="ratioRow">
                <input type="number" id="simA" class="ratioInput" value="1920" step="any" placeholder="A">
                <span>:</span>
                <input type="number" id="simB" class="ratioInput" value="1080" step="any" placeholder="B">
                <span>:</span>
                <input type="number" id="simC" class="ratioInput" placeholder="C (opt)" step="any" style="width: 120px;">
            </div>
        </div>

        <!-- Mode 3: Scale Ratio -->
        <div id="modeScale" style="display: none;">
            <div class="ratioRow">
                <span>Ratio:</span>
                <input type="number" id="scA" class="ratioInput" value="16" step="any">
                <span>:</span>
                <input type="number" id="scB" class="ratioInput" value="9" step="any">
                <span style="margin: 0 8px;">&times; Factor:</span>
                <input type="number" id="scFactor" class="ratioInput target" value="120" step="any">
            </div>
        </div>

        <!-- Mode 4: Split Total -->
        <div id="modeSplit" style="display: none;">
            <div class="ratioRow">
                <span>Total Amount:</span>
                <input type="number" id="spTotal" class="ratioInput" value="1000" step="any" style="width: 140px;">
                <span style="margin: 0 8px;">Split by:</span>
                <input type="text" id="spParts" class="ratioInput" value="2:3:5" style="width: 140px;" placeholder="e.g. 2:3:5">
            </div>
        </div>

        <!-- Result Banner -->
        <div class="ratioResCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Computed Solution</div>
            <div class="resValBig" id="resValBig">D = 12</div>
            <div style="font-size: 13px; color: #94a3b8;" id="resSummary">3 : 4 = 9 : 12 (Scale Factor: 3)</div>
            <div class="propBarContainer" id="propBarContainer" style="display: none;"></div>
        </div>

        <!-- Step by Step Breakdown -->
        <div class="stepsBox">
            <h4 style="margin: 0 0 12px; font-size: 14px; font-weight: 800; color: #0f172a;"><i class="fas fa-list-ol" style="color: #10b981;"></i> Step-by-Step Mathematical Explanation</h4>
            <div id="stepsList"></div>
        </div>

        <!-- Guide Box -->
        <div class="ratioGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #10b981;"></i> Core Ratio Properties</h4>
            <ul class="ratioGuideList">
                <li><strong>Cross-Multiplication Rule:</strong> In any true proportion $\frac{A}{B} = \frac{C}{D}$, the cross-products are equal: $A \cdot D = B \cdot C$.</li>
                <li><strong>Simplification via GCD:</strong> Divide every part of the ratio by their Greatest Common Divisor ($\text{GCD}$) to obtain integer simplest terms.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabSolveBtn = document.getElementById('tabSolveBtn');
    const tabSimplifyBtn = document.getElementById('tabSimplifyBtn');
    const tabScaleBtn = document.getElementById('tabScaleBtn');
    const tabSplitBtn = document.getElementById('tabSplitBtn');

    const modeSolve = document.getElementById('modeSolve');
    const modeSimplify = document.getElementById('modeSimplify');
    const modeScale = document.getElementById('modeScale');
    const modeSplit = document.getElementById('modeSplit');

    const pA = document.getElementById('pA');
    const pB = document.getElementById('pB');
    const pC = document.getElementById('pC');
    const pD = document.getElementById('pD');

    const simA = document.getElementById('simA');
    const simB = document.getElementById('simB');
    const simC = document.getElementById('simC');

    const scA = document.getElementById('scA');
    const scB = document.getElementById('scB');
    const scFactor = document.getElementById('scFactor');

    const spTotal = document.getElementById('spTotal');
    const spParts = document.getElementById('spParts');

    const resValBig = document.getElementById('resValBig');
    const resSummary = document.getElementById('resSummary');
    const propBarContainer = document.getElementById('propBarContainer');
    const stepsList = document.getElementById('stepsList');

    let activeTab = 'solve';

    function setTab(tab) {
        activeTab = tab;
        [tabSolveBtn, tabSimplifyBtn, tabScaleBtn, tabSplitBtn].forEach(b => b.classList.remove('active'));
        [modeSolve, modeSimplify, modeScale, modeSplit].forEach(m => m.style.display = 'none');
        propBarContainer.style.display = 'none';

        if (tab === 'solve') { tabSolveBtn.classList.add('active'); modeSolve.style.display = 'block'; calcSolve(); }
        else if (tab === 'simplify') { tabSimplifyBtn.classList.add('active'); modeSimplify.style.display = 'block'; calcSimplify(); }
        else if (tab === 'scale') { tabScaleBtn.classList.add('active'); modeScale.style.display = 'block'; calcScale(); }
        else if (tab === 'split') { tabSplitBtn.classList.add('active'); modeSplit.style.display = 'block'; calcSplit(); }
    }

    tabSolveBtn.onclick = () => setTab('solve');
    tabSimplifyBtn.onclick = () => setTab('simplify');
    tabScaleBtn.onclick = () => setTab('scale');
    tabSplitBtn.onclick = () => setTab('split');

    function gcd(a, b) {
        a = Math.abs(Math.round(a));
        b = Math.abs(Math.round(b));
        while (b) { const t = b; b = a % b; a = t; }
        return a;
    }

    function calcSolve() {
        const a = parseFloat(pA.value);
        const b = parseFloat(pB.value);
        const c = parseFloat(pC.value);
        const d = parseFloat(pD.value);

        const steps = [];
        let solved = 0;
        let varName = '';

        if (isNaN(d)) {
            varName = 'D';
            solved = (b * c) / a;
            steps.push(`<strong>Formula:</strong> D = (B &times; C) / A`);
            steps.push(`<strong>Calculation:</strong> (${b} &times; ${c}) / ${a} = <code>${solved}</code>`);
        } else if (isNaN(c)) {
            varName = 'C';
            solved = (a * d) / b;
            steps.push(`<strong>Formula:</strong> C = (A &times; D) / B`);
            steps.push(`<strong>Calculation:</strong> (${a} &times; ${d}) / ${b} = <code>${solved}</code>`);
        } else if (isNaN(b)) {
            varName = 'B';
            solved = (a * d) / c;
            steps.push(`<strong>Formula:</strong> B = (A &times; D) / C`);
            steps.push(`<strong>Calculation:</strong> (${a} &times; ${d}) / ${c} = <code>${solved}</code>`);
        } else if (isNaN(a)) {
            varName = 'A';
            solved = (b * c) / d;
            steps.push(`<strong>Formula:</strong> A = (B &times; C) / D`);
            steps.push(`<strong>Calculation:</strong> (${b} &times; ${c}) / ${d} = <code>${solved}</code>`);
        } else {
            resValBig.textContent = 'Enter values';
            return;
        }

        const fmt = parseFloat(solved.toFixed(4));
        resValBig.textContent = `${varName} = ${fmt}`;
        resSummary.textContent = `Proportion holds: Cross-product equals ${((a || solved) * (d || solved)).toFixed(2)}`;
        stepsList.innerHTML = steps.map(s => `<div class="stepRow"><i class="fas fa-angle-right" style="color: #10b981; margin-right: 6px;"></i>${s}</div>`).join('');
    }

    function calcSimplify() {
        const a = parseFloat(simA.value) || 0;
        const b = parseFloat(simB.value) || 0;
        const c = parseFloat(simC.value) || 0;

        if (a === 0 || b === 0) return;

        let common = gcd(a, b);
        if (c > 0) common = gcd(common, c);

        const simpA = a / common;
        const simpB = b / common;
        const simpC = c > 0 ? (c / common) : 0;

        const resStr = c > 0 ? `${simpA} : ${simpB} : ${simpC}` : `${simpA} : ${simpB}`;
        resValBig.textContent = resStr;
        resSummary.textContent = `Reduced by Greatest Common Divisor (${common})`;

        const steps = [
            `<strong>Original Ratio:</strong> ${a} : ${b} ${c > 0 ? ': ' + c : ''}`,
            `<strong>Greatest Common Divisor (GCD):</strong> <code>${common}</code>`,
            `<strong>Simplified Form:</strong> ${a}/${common} : ${b}/${common} ${c > 0 ? ': ' + c + '/' + common : ''} = <strong>${resStr}</strong>`
        ];
        stepsList.innerHTML = steps.map(s => `<div class="stepRow"><i class="fas fa-angle-right" style="color: #10b981; margin-right: 6px;"></i>${s}</div>`).join('');
    }

    function calcScale() {
        const a = parseFloat(scA.value) || 0;
        const b = parseFloat(scB.value) || 0;
        const f = parseFloat(scFactor.value) || 1;

        const scaledA = a * f;
        const scaledB = b * f;

        resValBig.textContent = `${scaledA.toLocaleString()} : ${scaledB.toLocaleString()}`;
        resSummary.textContent = `Original ${a}:${b} scaled by ${f}\u00D7`;

        const steps = [
            `<strong>A Scaled:</strong> ${a} &times; ${f} = <code>${scaledA}</code>`,
            `<strong>B Scaled:</strong> ${b} &times; ${f} = <code>${scaledB}</code>`,
            `<strong>Scaled Ratio:</strong> <strong>${scaledA} : ${scaledB}</strong>`
        ];
        stepsList.innerHTML = steps.map(s => `<div class="stepRow"><i class="fas fa-angle-right" style="color: #10b981; margin-right: 6px;"></i>${s}</div>`).join('');
    }

    function calcSplit() {
        const total = parseFloat(spTotal.value) || 0;
        const rawParts = spParts.value.split(/[:,\s]+/).map(x => parseFloat(x)).filter(x => !isNaN(x) && x > 0);

        if (rawParts.length === 0 || total === 0) return;

        const sumParts = rawParts.reduce((acc, v) => acc + v, 0);
        const shares = rawParts.map(p => (p / sumParts) * total);

        resValBig.textContent = shares.map(s => s.toFixed(2)).join(' : ');
        resSummary.textContent = `Total of ${total} divided into ${rawParts.length} shares (Sum of ratio parts = ${sumParts})`;

        // Render Proportional Bar
        propBarContainer.innerHTML = '';
        const colors = ['#10b981', '#3b82f6', '#8b5cf6', '#f59e0b', '#ec4899', '#06b6d4'];
        rawParts.forEach((p, i) => {
            const seg = document.createElement('div');
            seg.className = 'propBarSeg';
            const pct = (p / sumParts) * 100;
            seg.style.width = `${pct}%`;
            seg.style.backgroundColor = colors[i % colors.length];
            seg.title = `Share ${i + 1}: ${shares[i].toFixed(2)} (${pct.toFixed(1)}%)`;
            propBarContainer.appendChild(seg);
        });
        propBarContainer.style.display = 'flex';

        const steps = rawParts.map((p, i) => {
            return `<strong>Share ${i + 1} (${p}/${sumParts}):</strong> (${p} / ${sumParts}) &times; ${total} = <code>${shares[i].toFixed(2)}</code> (${((p / sumParts) * 100).toFixed(1)}%)`;
        });
        stepsList.innerHTML = steps.map(s => `<div class="stepRow"><i class="fas fa-angle-right" style="color: #10b981; margin-right: 6px;"></i>${s}</div>`).join('');
    }

    [pA, pB, pC, pD].forEach(el => el.addEventListener('input', calcSolve));
    [simA, simB, simC].forEach(el => el.addEventListener('input', calcSimplify));
    [scA, scB, scFactor].forEach(el => el.addEventListener('input', calcScale));
    [spTotal, spParts].forEach(el => el.addEventListener('input', calcSplit));

    calcSolve();
});
</script>
@endsection
