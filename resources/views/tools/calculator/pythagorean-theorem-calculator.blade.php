@extends('layouts.app', ['title' => 'Pythagorean Theorem Calculator - Solve a² + b² = c² & Pythagorean Triples', 'platforms' => $platforms])

@section('content')
<style>
    .pythCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pythCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pythCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(20, 184, 166, 0.15) 0%, rgba(13, 148, 136, 0.15) 100%);
        color: #0d9488;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .pythCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pythCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pythCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .pythTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .pythTabBtn {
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
    .pythTabBtn.active {
        background: #ccfbf1;
        color: #0d9488;
    }

    /* Form Grids */
    .pythFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .pythField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .pythField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .pythInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .pythInput:focus {
        outline: none;
        border-color: #0d9488;
        box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.15);
    }

    /* Hero Banner */
    .pythHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resPythBig {
        font-size: 38px;
        font-weight: 900;
        color: #2dd4bf;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .pythStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .pythStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .pythStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .pythStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Step-by-Step Box */
    .pythStepBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .pythStepItem {
        display: flex;
        gap: 12px;
        margin-bottom: 12px;
        align-items: flex-start;
    }
    .pythStepNum {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        border-radius: 99px;
        background: #0d9488;
        color: #ffffff;
        font-weight: 800;
        font-size: 12px;
        flex-shrink: 0;
    }
    .pythStepText {
        font-size: 13.5px;
        color: #334155;
        line-height: 1.5;
    }

    .pythGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pythGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pythCalcWrap">
    <div class="pythCalcHeader">
        <div class="pythCalcBadge"><i class="fas fa-square-root-variable"></i> Right Triangle &amp; Pythagorean Triples Solver</div>
        <h1 class="pythCalcTitle">Pythagorean Theorem Calculator</h1>
        <p class="pythCalcSub">Solve missing sides of a right triangle ($a^2 + b^2 = c^2$), detect Pythagorean triples, calculate angles, and view step-by-step radical solutions.</p>
    </div>

    <div class="pythCalcCard">
        <!-- Tabs -->
        <div class="pythTabs">
            <button type="button" class="pythTabBtn active" id="tabPythHyp"><i class="fas fa-slash"></i> Find Hypotenuse (c)</button>
            <button type="button" class="pythTabBtn" id="tabPythLegA"><i class="fas fa-arrows-left-right"></i> Find Leg (a)</button>
            <button type="button" class="pythTabBtn" id="tabPythLegB"><i class="fas fa-arrows-up-down"></i> Find Leg (b)</button>
        </div>

        <!-- Form Inputs -->
        <div class="pythFormGrid">
            <div class="pythField" id="fieldSideA">
                <label for="ptSideA">Leg a:</label>
                <input type="number" id="ptSideA" class="pythInput" value="3" min="0.01" step="any">
            </div>
            <div class="pythField" id="fieldSideB">
                <label for="ptSideB">Leg b:</label>
                <input type="number" id="ptSideB" class="pythInput" value="4" min="0.01" step="any">
            </div>
            <div class="pythField" id="fieldSideC" style="display: none;">
                <label for="ptSideC">Hypotenuse c:</label>
                <input type="number" id="ptSideC" class="pythInput" value="5" min="0.01" step="any">
            </div>
        </div>

        <!-- Hero Result Card -->
        <div class="pythHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroPythLbl">Solved Hypotenuse (c)</div>
            <div class="resPythBig" id="resPythBig">c = 5.00</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resPythSummary">c = &radic;(3² + 4²) = &radic;(9 + 16) = &radic;25 = 5.00</div>
        </div>

        <!-- Metrics Grid -->
        <div class="pythStatsGrid">
            <div class="pythStatBox">
                <div class="pythStatLbl">Pythagorean Triple Status</div>
                <div class="pythStatVal" id="stTriple" style="color: #0d9488;">Yes (3, 4, 5)</div>
            </div>
            <div class="pythStatBox">
                <div class="pythStatLbl">Triangle Area (½ab)</div>
                <div class="pythStatVal" id="stArea" style="color: #0284c7;">6.00</div>
            </div>
            <div class="pythStatBox">
                <div class="pythStatLbl">Perimeter (a + b + c)</div>
                <div class="pythStatVal" id="stPerim" style="color: #ea580c;">12.00</div>
            </div>
            <div class="pythStatBox">
                <div class="pythStatLbl">Acute Angles (&alpha;, &beta;)</div>
                <div class="pythStatVal" id="stAngles" style="color: #9333ea;">36.87&deg;, 53.13&deg;</div>
            </div>
        </div>

        <!-- Step-by-Step Box -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-list-check" style="color: #0d9488;"></i> Step-by-Step Algebraic Derivation:</div>
        <div class="pythStepBox" id="pythStepContainer">
            <!-- Populated dynamically -->
        </div>

        <!-- Guide Box -->
        <div class="pythGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #0d9488;"></i> Theorem &amp; Common Triples Reference</h4>
            <ul class="pythGuideList">
                <li><strong>Theorem Statement:</strong> In a right-angled triangle, the square of the hypotenuse is equal to the sum of the squares of the other two sides: $a^2 + b^2 = c^2$.</li>
                <li><strong>Solving for Legs:</strong> $a = \sqrt{c^2 - b^2}$ and $b = \sqrt{c^2 - a^2}$. Note that hypotenuse $c$ must strictly exceed both legs ($c > a, c > b$).</li>
                <li><strong>Famous Primitive Triples:</strong> $(3, 4, 5), (5, 12, 13), (8, 15, 17), (7, 24, 25), (9, 40, 41), (11, 60, 61), (12, 35, 37), (20, 21, 29)$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabPythHyp = document.getElementById('tabPythHyp');
    const tabPythLegA = document.getElementById('tabPythLegA');
    const tabPythLegB = document.getElementById('tabPythLegB');

    const fieldSideA = document.getElementById('fieldSideA');
    const fieldSideB = document.getElementById('fieldSideB');
    const fieldSideC = document.getElementById('fieldSideC');

    const ptSideA = document.getElementById('ptSideA');
    const ptSideB = document.getElementById('ptSideB');
    const ptSideC = document.getElementById('ptSideC');

    const heroPythLbl = document.getElementById('heroPythLbl');
    const resPythBig = document.getElementById('resPythBig');
    const resPythSummary = document.getElementById('resPythSummary');

    const stTriple = document.getElementById('stTriple');
    const stArea = document.getElementById('stArea');
    const stPerim = document.getElementById('stPerim');
    const stAngles = document.getElementById('stAngles');
    const pythStepContainer = document.getElementById('pythStepContainer');

    let mode = 'hyp'; // 'hyp', 'legA', 'legB'

    function setTab(m) {
        mode = m;
        [tabPythHyp, tabPythLegA, tabPythLegB].forEach(t => t.classList.remove('active'));

        if (m === 'hyp') {
            tabPythHyp.classList.add('active');
            fieldSideA.style.display = 'flex';
            fieldSideB.style.display = 'flex';
            fieldSideC.style.display = 'none';
            heroPythLbl.textContent = 'Solved Hypotenuse (c)';
        } else if (m === 'legA') {
            tabPythLegA.classList.add('active');
            fieldSideA.style.display = 'none';
            fieldSideB.style.display = 'flex';
            fieldSideC.style.display = 'flex';
            heroPythLbl.textContent = 'Solved Leg (a)';
        } else if (m === 'legB') {
            tabPythLegB.classList.add('active');
            fieldSideA.style.display = 'flex';
            fieldSideB.style.display = 'none';
            fieldSideC.style.display = 'flex';
            heroPythLbl.textContent = 'Solved Leg (b)';
        }
        calculate();
    }

    tabPythHyp.onclick = () => setTab('hyp');
    tabPythLegA.onclick = () => setTab('legA');
    tabPythLegB.onclick = () => setTab('legB');

    function addStep(num, text) {
        const div = document.createElement('div');
        div.className = 'pythStepItem';
        div.innerHTML = `
            <div class="pythStepNum">${num}</div>
            <div class="pythStepText">${text}</div>
        `;
        pythStepContainer.appendChild(div);
    }

    function calculate() {
        pythStepContainer.innerHTML = '';

        let a, b, c;

        if (mode === 'hyp') {
            a = parseFloat(ptSideA.value) || 0;
            b = parseFloat(ptSideB.value) || 0;

            if (a <= 0 || b <= 0) {
                resPythBig.textContent = 'Enter positive leg lengths';
                return;
            }

            const aSq = a * a;
            const bSq = b * b;
            const cSq = aSq + bSq;
            c = Math.sqrt(cSq);

            resPythBig.textContent = `c = ${c.toFixed(4)}`;
            resPythSummary.textContent = `c = \u221A(${a}² + ${b}²) = \u221A(${aSq.toFixed(2)} + ${bSq.toFixed(2)}) = \u221A${cSq.toFixed(2)} = ${c.toFixed(4)}`;

            addStep(1, `Start with standard Pythagorean equation: <strong>c = &radic;(a² + b²)</strong>.`);
            addStep(2, `Square both legs: <strong>${a}² = ${aSq.toFixed(2)}</strong> and <strong>${b}² = ${bSq.toFixed(2)}</strong>.`);
            addStep(3, `Sum squares: <strong>${aSq.toFixed(2)} + ${bSq.toFixed(2)} = ${cSq.toFixed(2)}</strong>.`);
            addStep(4, `Take square root: <strong>c = &radic;${cSq.toFixed(2)} = ${c.toFixed(4)}</strong>.`);
        } else if (mode === 'legA') {
            b = parseFloat(ptSideB.value) || 0;
            c = parseFloat(ptSideC.value) || 0;

            if (c <= b || b <= 0 || c <= 0) {
                resPythBig.textContent = 'Hypotenuse (c) must exceed Leg (b)';
                resPythSummary.textContent = 'In right triangles, the hypotenuse is strictly the longest side.';
                clearStats();
                return;
            }

            const cSq = c * c;
            const bSq = b * b;
            const aSq = cSq - bSq;
            a = Math.sqrt(aSq);

            resPythBig.textContent = `a = ${a.toFixed(4)}`;
            resPythSummary.textContent = `a = \u221A(${c}² - ${b}²) = \u221A(${cSq.toFixed(2)} - ${bSq.toFixed(2)}) = \u221A${aSq.toFixed(2)} = ${a.toFixed(4)}`;

            addStep(1, `Rearrange theorem for leg a: <strong>a = &radic;(c² - b²)</strong>.`);
            addStep(2, `Square values: <strong>${c}² = ${cSq.toFixed(2)}</strong> and <strong>${b}² = ${bSq.toFixed(2)}</strong>.`);
            addStep(3, `Subtract: <strong>${cSq.toFixed(2)} - ${bSq.toFixed(2)} = ${aSq.toFixed(2)}</strong>.`);
            addStep(4, `Take square root: <strong>a = &radic;${aSq.toFixed(2)} = ${a.toFixed(4)}</strong>.`);
        } else if (mode === 'legB') {
            a = parseFloat(ptSideA.value) || 0;
            c = parseFloat(ptSideC.value) || 0;

            if (c <= a || a <= 0 || c <= 0) {
                resPythBig.textContent = 'Hypotenuse (c) must exceed Leg (a)';
                resPythSummary.textContent = 'In right triangles, the hypotenuse is strictly the longest side.';
                clearStats();
                return;
            }

            const cSq = c * c;
            const aSq = a * a;
            const bSq = cSq - aSq;
            b = Math.sqrt(bSq);

            resPythBig.textContent = `b = ${b.toFixed(4)}`;
            resPythSummary.textContent = `b = \u221A(${c}² - ${a}²) = \u221A(${cSq.toFixed(2)} - ${aSq.toFixed(2)}) = \u221A${bSq.toFixed(2)} = ${b.toFixed(4)}`;

            addStep(1, `Rearrange theorem for leg b: <strong>b = &radic;(c² - a²)</strong>.`);
            addStep(2, `Square values: <strong>${c}² = ${cSq.toFixed(2)}</strong> and <strong>${a}² = ${aSq.toFixed(2)}</strong>.`);
            addStep(3, `Subtract: <strong>${cSq.toFixed(2)} - ${aSq.toFixed(2)} = ${bSq.toFixed(2)}</strong>.`);
            addStep(4, `Take square root: <strong>b = &radic;${bSq.toFixed(2)} = ${b.toFixed(4)}</strong>.`);
        }

        const area = 0.5 * a * b;
        const perim = a + b + c;
        const alpha = (Math.atan(a / b) * 180) / Math.PI;
        const beta = 90 - alpha;

        const isIntA = Number.isInteger(Math.round(a * 1000) / 1000);
        const isIntB = Number.isInteger(Math.round(b * 1000) / 1000);
        const isIntC = Number.isInteger(Math.round(c * 1000) / 1000);
        const isTriple = isIntA && isIntB && isIntC && Math.abs(a*a + b*b - c*c) < 0.001;

        stTriple.textContent = isTriple ? `Yes (${Math.round(a)}, ${Math.round(b)}, ${Math.round(c)})` : 'No (Non-Integer Sides)';
        stArea.textContent = area.toFixed(4);
        stPerim.textContent = perim.toFixed(4);
        stAngles.textContent = `${alpha.toFixed(2)}\u00B0, ${beta.toFixed(2)}\u00B0`;
    }

    function clearStats() {
        stTriple.textContent = 'N/A';
        stArea.textContent = 'N/A';
        stPerim.textContent = 'N/A';
        stAngles.textContent = 'N/A';
    }

    [ptSideA, ptSideB, ptSideC].forEach(el => el.addEventListener('input', calculate));

    calculate();
});
</script>
@endsection
