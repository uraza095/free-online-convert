@extends('layouts.app', ['title' => 'Proportion Calculator - Direct, Inverse & Continued Proportions', 'platforms' => $platforms])

@section('content')
<style>
    .propCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .propCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .propCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.15) 0%, rgba(79, 70, 229, 0.15) 100%);
        color: #4f46e5;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .propCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .propCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .propCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .propTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .propTabBtn {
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
    .propTabBtn.active {
        background: #eef2ff;
        color: #4f46e5;
    }

    /* Fraction Form Grid */
    .propFractionRow {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 20px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 28px 16px;
        margin-bottom: 24px;
    }
    .propFractionStack {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
    }
    .propInput {
        width: 100px;
        height: 48px;
        text-align: center;
        font-size: 19px;
        font-weight: 800;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        background: #ffffff;
        color: #0f172a;
    }
    .propInput:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }
    .propInput.target {
        border-color: #4f46e5;
        background: #eef2ff;
        color: #4f46e5;
    }
    .propDivider {
        width: 100%;
        height: 3px;
        background: #0f172a;
        border-radius: 2px;
    }

    /* Word Problem Form */
    .wordFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }

    /* Result Banner */
    .propHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 16px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resValLarge {
        font-size: 38px;
        font-weight: 900;
        color: #818cf8;
        font-family: monospace;
        letter-spacing: -0.02em;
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

    .propGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .propGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="propCalcWrap">
    <div class="propCalcHeader">
        <div class="propCalcBadge"><i class="fas fa-arrows-split-up-and-left"></i> Direct & Inverse Proportions</div>
        <h1 class="propCalcTitle">Proportion Calculator</h1>
        <p class="propCalcSub">Solve direct proportions ($\frac{A}{B} = \frac{C}{D}$), inverse proportionality ($A \cdot B = C \cdot D$), and practical scaling word problems.</p>
    </div>

    <div class="propCalcCard">
        <!-- Tabs -->
        <div class="propTabs">
            <button type="button" class="propTabBtn active" id="tabDirectBtn"><i class="fas fa-equals"></i> Direct Proportion (A/B = C/D)</button>
            <button type="button" class="propTabBtn" id="tabInverseBtn"><i class="fas fa-arrows-left-right"></i> Inverse Proportion (A&times;B = C&times;D)</button>
            <button type="button" class="propTabBtn" id="tabStoryBtn"><i class="fas fa-scale-balanced"></i> Practical Scaling Problem</button>
        </div>

        <!-- Mode 1: Direct Proportion (A/B = C/D) -->
        <div id="modeDirect">
            <div style="font-size: 13px; color: #64748b; margin-bottom: 14px; font-weight: 700; text-align: center;">Leave any ONE box blank or empty to solve for that unknown:</div>
            <div class="propFractionRow">
                <!-- Fraction 1: A / B -->
                <div class="propFractionStack">
                    <input type="number" id="dA" class="propInput" value="5" placeholder="A" step="any">
                    <div class="propDivider"></div>
                    <input type="number" id="dB" class="propInput" value="8" placeholder="B" step="any">
                </div>

                <div style="font-size: 28px; font-weight: 900; color: #4f46e5;">=</div>

                <!-- Fraction 2: C / D -->
                <div class="propFractionStack">
                    <input type="number" id="dC" class="propInput" value="25" placeholder="C" step="any">
                    <div class="propDivider"></div>
                    <input type="number" id="dD" class="propInput target" placeholder="x" step="any">
                </div>
            </div>
        </div>

        <!-- Mode 2: Inverse Proportion (A * B = C * D) -->
        <div id="modeInverse" style="display: none;">
            <div style="font-size: 13px; color: #64748b; margin-bottom: 14px; font-weight: 700; text-align: center;">Inverse proportionality (e.g. 4 workers take 6 days &rarr; 8 workers take how many days?):</div>
            <div class="propFractionRow">
                <input type="number" id="iA" class="propInput" value="4" placeholder="A" step="any">
                <span style="font-size: 22px; font-weight: 900;">&times;</span>
                <input type="number" id="iB" class="propInput" value="6" placeholder="B" step="any">
                <span style="font-size: 26px; font-weight: 900; color: #4f46e5; margin: 0 8px;">=</span>
                <input type="number" id="iC" class="propInput" value="8" placeholder="C" step="any">
                <span style="font-size: 22px; font-weight: 900;">&times;</span>
                <input type="number" id="iD" class="propInput target" placeholder="x" step="any">
            </div>
        </div>

        <!-- Mode 3: Story Problem -->
        <div id="modeStory" style="display: none;">
            <div class="wordFormGrid">
                <div>
                    <label style="font-size: 12px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">If quantity (A):</label>
                    <input type="number" id="stA" class="propInput" value="3" style="width: 100%;">
                </div>
                <div>
                    <label style="font-size: 12px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Yields/Costs (B):</label>
                    <input type="number" id="stB" class="propInput" value="15" style="width: 100%;">
                </div>
                <div>
                    <label style="font-size: 12px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Then quantity (C):</label>
                    <input type="number" id="stC" class="propInput" value="7" style="width: 100%;">
                </div>
                <div>
                    <label style="font-size: 12px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Proportion Type:</label>
                    <select id="stType" class="form-select" style="font-size: 13px; font-weight: 700; height: 48px; border-radius: 10px;">
                        <option value="direct" selected>Direct (More A = More B)</option>
                        <option value="inverse">Inverse (More A = Less B)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Result Card -->
        <div class="propHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Computed Solution</div>
            <div class="resValLarge" id="resValLarge">D = 40</div>
            <div style="font-size: 13px; color: #94a3b8;" id="resSummary">5 / 8 = 25 / 40 (Scale multiplier: 5&times;)</div>
        </div>

        <!-- Step by Step Breakdown -->
        <div class="stepsBox">
            <h4 style="margin: 0 0 12px; font-size: 14px; font-weight: 800; color: #0f172a;"><i class="fas fa-list-ol" style="color: #4f46e5;"></i> Step-by-Step Proof</h4>
            <div id="stepsList"></div>
        </div>

        <!-- Guide Box -->
        <div class="propGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #4f46e5;"></i> Direct vs Inverse Proportions</h4>
            <ul class="propGuideList">
                <li><strong>Direct Proportion ($\frac{A}{B} = \frac{C}{D}$):</strong> When one value increases, the other increases proportionally at a constant ratio $k = A/B$ (e.g. currency exchange, recipe ingredients).</li>
                <li><strong>Inverse Proportion ($A \times B = C \times D$):</strong> When one value increases, the other decreases such that their product remains constant $k = A \times B$ (e.g. workers on a construction project, speed vs travel time).</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabDirectBtn = document.getElementById('tabDirectBtn');
    const tabInverseBtn = document.getElementById('tabInverseBtn');
    const tabStoryBtn = document.getElementById('tabStoryBtn');

    const modeDirect = document.getElementById('modeDirect');
    const modeInverse = document.getElementById('modeInverse');
    const modeStory = document.getElementById('modeStory');

    const dA = document.getElementById('dA');
    const dB = document.getElementById('dB');
    const dC = document.getElementById('dC');
    const dD = document.getElementById('dD');

    const iA = document.getElementById('iA');
    const iB = document.getElementById('iB');
    const iC = document.getElementById('iC');
    const iD = document.getElementById('iD');

    const stA = document.getElementById('stA');
    const stB = document.getElementById('stB');
    const stC = document.getElementById('stC');
    const stType = document.getElementById('stType');

    const resValLarge = document.getElementById('resValLarge');
    const resSummary = document.getElementById('resSummary');
    const stepsList = document.getElementById('stepsList');

    let activeTab = 'direct';

    function setTab(tab) {
        activeTab = tab;
        [tabDirectBtn, tabInverseBtn, tabStoryBtn].forEach(b => b.classList.remove('active'));
        [modeDirect, modeInverse, modeStory].forEach(m => m.style.display = 'none');

        if (tab === 'direct') { tabDirectBtn.classList.add('active'); modeDirect.style.display = 'block'; calcDirect(); }
        else if (tab === 'inverse') { tabInverseBtn.classList.add('active'); modeInverse.style.display = 'block'; calcInverse(); }
        else if (tab === 'story') { tabStoryBtn.classList.add('active'); modeStory.style.display = 'block'; calcStory(); }
    }

    tabDirectBtn.onclick = () => setTab('direct');
    tabInverseBtn.onclick = () => setTab('inverse');
    tabStoryBtn.onclick = () => setTab('story');

    function calcDirect() {
        const a = parseFloat(dA.value);
        const b = parseFloat(dB.value);
        const c = parseFloat(dC.value);
        const d = parseFloat(dD.value);

        const steps = [];
        let solved = 0;
        let varName = '';

        if (isNaN(d)) {
            varName = 'D';
            solved = (b * c) / a;
            steps.push(`<strong>Cross-Multiplication:</strong> A &times; D = B &times; C`);
            steps.push(`<strong>Solve for D:</strong> D = (${b} &times; ${c}) / ${a} = <code>${solved}</code>`);
        } else if (isNaN(c)) {
            varName = 'C';
            solved = (a * d) / b;
            steps.push(`<strong>Cross-Multiplication:</strong> A &times; D = B &times; C`);
            steps.push(`<strong>Solve for C:</strong> C = (${a} &times; ${d}) / ${b} = <code>${solved}</code>`);
        } else if (isNaN(b)) {
            varName = 'B';
            solved = (a * d) / c;
            steps.push(`<strong>Cross-Multiplication:</strong> A &times; D = B &times; C`);
            steps.push(`<strong>Solve for B:</strong> B = (${a} &times; ${d}) / ${c} = <code>${solved}</code>`);
        } else if (isNaN(a)) {
            varName = 'A';
            solved = (b * c) / d;
            steps.push(`<strong>Cross-Multiplication:</strong> A &times; D = B &times; C`);
            steps.push(`<strong>Solve for A:</strong> A = (${b} &times; ${c}) / ${d} = <code>${solved}</code>`);
        } else {
            resValLarge.textContent = 'Enter values';
            return;
        }

        const fmt = parseFloat(solved.toFixed(4));
        resValLarge.textContent = `${varName} = ${fmt}`;
        resSummary.textContent = `Direct Proportion: Both ratios simplify to equal constants`;
        stepsList.innerHTML = steps.map(s => `<div class="stepRow"><i class="fas fa-angle-right" style="color: #4f46e5; margin-right: 6px;"></i>${s}</div>`).join('');
    }

    function calcInverse() {
        const a = parseFloat(iA.value);
        const b = parseFloat(iB.value);
        const c = parseFloat(iC.value);
        const d = parseFloat(iD.value);

        const steps = [];
        let solved = 0;
        let varName = '';

        if (isNaN(d)) {
            varName = 'D';
            solved = (a * b) / c;
            steps.push(`<strong>Constant Product:</strong> K = A &times; B = ${a * b}`);
            steps.push(`<strong>Solve for D:</strong> D = (${a} &times; ${b}) / ${c} = <code>${solved}</code>`);
        } else if (isNaN(c)) {
            varName = 'C';
            solved = (a * b) / d;
            steps.push(`<strong>Constant Product:</strong> K = A &times; B = ${a * b}`);
            steps.push(`<strong>Solve for C:</strong> C = (${a} &times; ${b}) / ${d} = <code>${solved}</code>`);
        } else if (isNaN(b)) {
            varName = 'B';
            solved = (c * d) / a;
            steps.push(`<strong>Constant Product:</strong> K = C &times; D = ${c * d}`);
            steps.push(`<strong>Solve for B:</strong> B = (${c} &times; ${d}) / ${a} = <code>${solved}</code>`);
        } else if (isNaN(a)) {
            varName = 'A';
            solved = (c * d) / b;
            steps.push(`<strong>Constant Product:</strong> K = C &times; D = ${c * d}`);
            steps.push(`<strong>Solve for A:</strong> A = (${c} &times; ${d}) / ${b} = <code>${solved}</code>`);
        } else {
            resValLarge.textContent = 'Enter values';
            return;
        }

        const fmt = parseFloat(solved.toFixed(4));
        resValLarge.textContent = `${varName} = ${fmt}`;
        resSummary.textContent = `Inverse Proportion: Constant Product K = ${(a || solved) * (b || solved)}`;
        stepsList.innerHTML = steps.map(s => `<div class="stepRow"><i class="fas fa-angle-right" style="color: #4f46e5; margin-right: 6px;"></i>${s}</div>`).join('');
    }

    function calcStory() {
        const a = parseFloat(stA.value) || 0;
        const b = parseFloat(stB.value) || 0;
        const c = parseFloat(stC.value) || 0;
        const type = stType.value;

        if (a === 0) return;

        let solved = 0;
        const steps = [];

        if (type === 'direct') {
            solved = (b * c) / a;
            steps.push(`<strong>Unit Rate:</strong> 1 unit of A = ${b} / ${a} = <code>${(b / a).toFixed(4)}</code> of B`);
            steps.push(`<strong>Scaled Outcome:</strong> ${c} &times; ${(b / a).toFixed(4)} = <code>${solved.toFixed(4)}</code>`);
            resSummary.textContent = `If ${a} \u2192 ${b}, then ${c} \u2192 ${solved.toFixed(2)} (Direct)`;
        } else {
            solved = (a * b) / c;
            steps.push(`<strong>Total Work / Constant:</strong> ${a} &times; ${b} = <code>${a * b}</code>`);
            steps.push(`<strong>Inverse Outcome:</strong> ${a * b} / ${c} = <code>${solved.toFixed(4)}</code>`);
            resSummary.textContent = `If ${a} \u2192 ${b}, then ${c} \u2192 ${solved.toFixed(2)} (Inverse)`;
        }

        resValLarge.textContent = `Outcome = ${solved.toFixed(2)}`;
        stepsList.innerHTML = steps.map(s => `<div class="stepRow"><i class="fas fa-angle-right" style="color: #4f46e5; margin-right: 6px;"></i>${s}</div>`).join('');
    }

    [dA, dB, dC, dD].forEach(el => el.addEventListener('input', calcDirect));
    [iA, iB, iC, iD].forEach(el => el.addEventListener('input', calcInverse));
    [stA, stB, stC, stType].forEach(el => el.addEventListener('input', calcStory));

    calcDirect();
});
</script>
@endsection
