@extends('layouts.app', ['title' => 'Quadratic Equation Calculator - Step-by-Step Roots, Vertex & Factoring', 'platforms' => $platforms])

@section('content')
<style>
    .quadCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .quadCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .quadCalcBadge {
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
    .quadCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .quadCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .quadCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .quadTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .quadTabBtn {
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
    .quadTabBtn.active {
        background: #ecfdf5;
        color: #059669;
    }

    /* Form Grids */
    .quadFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .quadField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .quadField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .quadInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .quadInput:focus {
        outline: none;
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }

    /* Hero Banner */
    .quadHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resQuadBig {
        font-size: 38px;
        font-weight: 900;
        color: #34d399;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .quadStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .quadStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .quadStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .quadStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Step-by-Step Box */
    .quadStepBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .quadStepItem {
        display: flex;
        gap: 12px;
        margin-bottom: 12px;
        align-items: flex-start;
    }
    .quadStepNum {
        display: flex;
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
    .quadStepText {
        font-size: 13.5px;
        color: #334155;
        line-height: 1.5;
    }

    .quadGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .quadGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="quadCalcWrap">
    <div class="quadCalcHeader">
        <div class="quadCalcBadge"><i class="fas fa-superscript"></i> Parabola, Discriminant &amp; Quadratic Roots Engine</div>
        <h1 class="quadCalcTitle">Quadratic Equation Calculator</h1>
        <p class="quadCalcSub">Solve any second-degree polynomial equation ($ax^2 + bx + c = 0$) with exact real/complex roots, discriminant analysis, vertex coordinates, and step-by-step methods.</p>
    </div>

    <div class="quadCalcCard">
        <!-- Tabs for Method Selection -->
        <div class="quadTabs">
            <button type="button" class="quadTabBtn active" id="tabSolveFormula"><i class="fas fa-square-root-variable"></i> Quadratic Formula</button>
            <button type="button" class="quadTabBtn" id="tabSolveSquare"><i class="fas fa-vector-square"></i> Completing the Square</button>
            <button type="button" class="quadTabBtn" id="tabSolveFactoring"><i class="fas fa-puzzle-piece"></i> Factoring / AC Method</button>
        </div>

        <!-- Form Inputs -->
        <div class="quadFormGrid">
            <div class="quadField">
                <label for="qeA">Quadratic Coefficient a (x&sup2;):</label>
                <input type="number" id="qeA" class="quadInput" value="2" step="any">
            </div>
            <div class="quadField">
                <label for="qeB">Linear Coefficient b (x):</label>
                <input type="number" id="qeB" class="quadInput" value="5" step="any">
            </div>
            <div class="quadField">
                <label for="qeC">Constant Term c:</label>
                <input type="number" id="qeC" class="quadInput" value="-3" step="any">
            </div>
        </div>

        <!-- Hero Result Card -->
        <div class="quadHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Calculated Quadratic Solutions</div>
            <div class="resQuadBig" id="resQuadBig">x₁ = 0.5,  x₂ = -3</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resQuadSummary">Discriminant Δ = 49 &bull; Two Distinct Real Roots &bull; Opens Upward</div>
        </div>

        <!-- Metrics Grid -->
        <div class="quadStatsGrid">
            <div class="quadStatBox">
                <div class="quadStatLbl">Discriminant (Δ = b² - 4ac)</div>
                <div class="quadStatVal" id="stDelta" style="color: #059669;">49 (Δ > 0)</div>
            </div>
            <div class="quadStatBox">
                <div class="quadStatLbl">Parabola Vertex (h, k)</div>
                <div class="quadStatVal" id="stVertex" style="color: #0284c7;">(-1.25, -6.125)</div>
            </div>
            <div class="quadStatBox">
                <div class="quadStatLbl">Axis of Symmetry</div>
                <div class="quadStatVal" id="stAxis" style="color: #ea580c;">x = -1.25</div>
            </div>
            <div class="quadStatBox">
                <div class="quadStatLbl">Y-Intercept</div>
                <div class="quadStatVal" id="stYInt" style="color: #4f46e5;">(0, -3)</div>
            </div>
        </div>

        <!-- Step-by-Step Box -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-list-check" style="color: #059669;"></i> Step-by-Step Algebraic Derivation:</div>
        <div class="quadStepBox" id="quadStepContainer">
            <!-- Populated dynamically -->
        </div>

        <!-- Guide Box -->
        <div class="quadGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #059669;"></i> Key Properties of Quadratic Equations</h4>
            <ul class="quadGuideList">
                <li><strong>Quadratic Formula:</strong> $x = \frac{-b \pm \sqrt{b^2 - 4ac}}{2a}$.</li>
                <li><strong>Vertex Coordinates:</strong> The peak or trough of the parabola occurs at $h = -\frac{b}{2a}$ and $k = c - \frac{b^2}{4a}$.</li>
                <li><strong>Discriminant Interpretation:</strong> If $\Delta > 0$, the parabola intersects the x-axis twice. If $\Delta = 0$, it touches the x-axis at one point. If $\Delta < 0$, it does not cross the x-axis.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabSolveFormula = document.getElementById('tabSolveFormula');
    const tabSolveSquare = document.getElementById('tabSolveSquare');
    const tabSolveFactoring = document.getElementById('tabSolveFactoring');

    const qeA = document.getElementById('qeA');
    const qeB = document.getElementById('qeB');
    const qeC = document.getElementById('qeC');

    const resQuadBig = document.getElementById('resQuadBig');
    const resQuadSummary = document.getElementById('resQuadSummary');

    const stDelta = document.getElementById('stDelta');
    const stVertex = document.getElementById('stVertex');
    const stAxis = document.getElementById('stAxis');
    const stYInt = document.getElementById('stYInt');
    const quadStepContainer = document.getElementById('quadStepContainer');

    let method = 'formula'; // 'formula', 'square', 'factoring'

    tabSolveFormula.onclick = () => {
        method = 'formula';
        tabSolveFormula.classList.add('active');
        tabSolveSquare.classList.remove('active');
        tabSolveFactoring.classList.remove('active');
        calculate();
    };

    tabSolveSquare.onclick = () => {
        method = 'square';
        tabSolveSquare.classList.add('active');
        tabSolveFormula.classList.remove('active');
        tabSolveFactoring.classList.remove('active');
        calculate();
    };

    tabSolveFactoring.onclick = () => {
        method = 'factoring';
        tabSolveFactoring.classList.add('active');
        tabSolveFormula.classList.remove('active');
        tabSolveSquare.classList.remove('active');
        calculate();
    };

    function addStep(num, text) {
        const div = document.createElement('div');
        div.className = 'quadStepItem';
        div.innerHTML = `
            <div class="quadStepNum">${num}</div>
            <div class="quadStepText">${text}</div>
        `;
        quadStepContainer.appendChild(div);
    }

    function calculate() {
        quadStepContainer.innerHTML = '';

        const a = parseFloat(qeA.value) || 1;
        const b = parseFloat(qeB.value) || 0;
        const c = parseFloat(qeC.value) || 0;

        if (a === 0) {
            resQuadBig.textContent = 'a cannot be 0';
            resQuadSummary.textContent = 'When a = 0, this is a linear equation bx + c = 0';
            addStep(1, 'Lead coefficient a = 0. Please enter a non-zero value for a.');
            return;
        }

        const delta = (b * b) - (4 * a * c);
        const h = -b / (2 * a);
        const k = (a * h * h) + (b * h) + c;
        const opens = a > 0 ? 'Opens Upward (Minimum Vertex)' : 'Opens Downward (Maximum Vertex)';

        stDelta.textContent = `${delta} (${delta > 0 ? 'Δ > 0' : delta === 0 ? 'Δ = 0' : 'Δ < 0'})`;
        stVertex.textContent = `(${h.toFixed(3).replace(/\.?0+$/, '')}, ${k.toFixed(3).replace(/\.?0+$/, '')})`;
        stAxis.textContent = `x = ${h.toFixed(3).replace(/\.?0+$/, '')}`;
        stYInt.textContent = `(0, ${c})`;

        if (delta > 0) {
            const sqrtD = Math.sqrt(delta);
            const x1 = (-b + sqrtD) / (2 * a);
            const x2 = (-b - sqrtD) / (2 * a);
            resQuadBig.textContent = `x₁ = ${x1.toFixed(4).replace(/\.?0+$/, '')},  x₂ = ${x2.toFixed(4).replace(/\.?0+$/, '')}`;
            resQuadSummary.textContent = `Δ = ${delta} > 0 (Two Distinct Real Roots) \u2022 ${opens}`;
        } else if (delta === 0) {
            const x = -b / (2 * a);
            resQuadBig.textContent = `x = ${x.toFixed(4).replace(/\.?0+$/, '')} (Repeated)`;
            resQuadSummary.textContent = `Δ = 0 (One Repeated Real Root) \u2022 ${opens}`;
        } else {
            const realPart = -b / (2 * a);
            const imagPart = Math.sqrt(Math.abs(delta)) / (2 * a);
            resQuadBig.textContent = `x = ${realPart.toFixed(3)} ± ${imagPart.toFixed(3)}i`;
            resQuadSummary.textContent = `Δ = ${delta} < 0 (Complex Conjugate Roots) \u2022 ${opens}`;
        }

        // Generate Steps depending on active method
        if (method === 'formula') {
            addStep(1, `Identify coefficients from standard form <strong>ax² + bx + c = 0</strong>:<br><strong>a = ${a}</strong>, <strong>b = ${b}</strong>, <strong>c = ${c}</strong>.`);
            addStep(2, `Compute Discriminant: <strong>Δ = b² - 4ac</strong> = (${b})² - 4(${a})(${c}) = <strong>${delta}</strong>.`);
            addStep(3, `Substitute into quadratic formula: <strong>x = (-b ± √Δ) / 2a</strong> &rarr; x = (-(${b}) ± √${delta}) / (2 × ${a}).`);
            if (delta >= 0) {
                const sqrtD = Math.sqrt(delta);
                const x1 = (-b + sqrtD) / (2 * a);
                const x2 = (-b - sqrtD) / (2 * a);
                addStep(4, `x₁ = (${-b} + ${sqrtD.toFixed(3).replace(/\.?0+$/, '')}) / ${2*a} = <strong>${x1.toFixed(4).replace(/\.?0+$/, '')}</strong>.`);
                addStep(5, `x₂ = (${-b} - ${sqrtD.toFixed(3).replace(/\.?0+$/, '')}) / ${2*a} = <strong>${x2.toFixed(4).replace(/\.?0+$/, '')}</strong>.`);
            } else {
                const real = -b / (2 * a);
                const imag = Math.sqrt(Math.abs(delta)) / (2 * a);
                addStep(4, `Since √(${delta}) = i√${Math.abs(delta)}, the roots are complex conjugate pairs: <strong>${real.toFixed(3)} ± ${imag.toFixed(3)}i</strong>.`);
            }
        } else if (method === 'square') {
            addStep(1, `Divide entire equation by a = ${a}: <strong>x² + ${(b/a).toFixed(3)}x + ${(c/a).toFixed(3)} = 0</strong>.`);
            addStep(2, `Move constant term to right side: <strong>x² + ${(b/a).toFixed(3)}x = ${(-c/a).toFixed(3)}</strong>.`);
            const halfB = b / (2 * a);
            const sqHalfB = halfB * halfB;
            addStep(3, `Add (b/2a)² = (${halfB.toFixed(3)})² = <strong>${sqHalfB.toFixed(4)}</strong> to both sides:<br><strong>(x + ${halfB.toFixed(3)})² = ${(-c/a + sqHalfB).toFixed(4)}</strong>.`);
            addStep(4, `Take square root of both sides: <strong>x + ${halfB.toFixed(3)} = ±√${(-c/a + sqHalfB).toFixed(4)}</strong>.`);
            if (delta >= 0) {
                const sqrtRight = Math.sqrt(-c/a + sqHalfB);
                addStep(5, `Solve for x: <strong>x₁ = ${(-halfB + sqrtRight).toFixed(4).replace(/\.?0+$/, '')}</strong>, <strong>x₂ = ${(-halfB - sqrtRight).toFixed(4).replace(/\.?0+$/, '')}</strong>.`);
            } else {
                addStep(5, `Since right side is negative, roots are complex: <strong>${(-halfB).toFixed(3)} ± ${Math.sqrt(Math.abs(-c/a + sqHalfB)).toFixed(3)}i</strong>.`);
            }
        } else if (method === 'factoring') {
            addStep(1, `Compute product <strong>a × c = ${a} × (${c}) = ${a * c}</strong> and sum <strong>b = ${b}</strong>.`);
            if (delta >= 0 && Math.sqrt(delta) % 1 === 0) {
                addStep(2, `Since discriminant Δ = ${delta} is a perfect square (${Math.sqrt(delta)}²), this polynomial factors nicely with rational coefficients.`);
                const x1 = (-b + Math.sqrt(delta)) / (2 * a);
                const x2 = (-b - Math.sqrt(delta)) / (2 * a);
                addStep(3, `Factored form: <strong>${a === 1 ? '' : a}(x - (${x1.toFixed(3).replace(/\.?0+$/, '')}))(x - (${x2.toFixed(3).replace(/\.?0+$/, '')})) = 0</strong>.`);
                addStep(4, `Set each factor equal to zero: <strong>x = ${x1.toFixed(4).replace(/\.?0+$/, '')}</strong> or <strong>x = ${x2.toFixed(4).replace(/\.?0+$/, '')}</strong>.`);
            } else {
                addStep(2, `Discriminant Δ = ${delta} is not a perfect square. Factoring over integers is not possible; use the Quadratic Formula.`);
            }
        }
    }

    [qeA, qeB, qeC].forEach(el => el.addEventListener('input', calculate));

    calculate();
});
</script>
@endsection
