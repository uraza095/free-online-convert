@extends('layouts.app', ['title' => 'Algebra Calculator - Linear, Quadratic & System of Equations Solver', 'platforms' => $platforms])

@section('content')
<style>
    .algCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .algCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .algCalcBadge {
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
    .algCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .algCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .algCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .algTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .algTabBtn {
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
    .algTabBtn.active {
        background: #e0e7ff;
        color: #4f46e5;
    }

    /* Form Grids */
    .algFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .algField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .algField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .algInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .algInput:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
    }

    /* Hero Banner */
    .algHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resAlgBig {
        font-size: 38px;
        font-weight: 900;
        color: #818cf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Step-by-Step Box */
    .algStepBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .algStepItem {
        display: flex;
        gap: 12px;
        margin-bottom: 12px;
        align-items: flex-start;
    }
    .algStepNum {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        border-radius: 99px;
        background: #4f46e5;
        color: #ffffff;
        font-weight: 800;
        font-size: 12px;
        flex-shrink: 0;
    }
    .algStepText {
        font-size: 13.5px;
        color: #334155;
        line-height: 1.5;
    }

    .algGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .algGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="algCalcWrap">
    <div class="algCalcHeader">
        <div class="algCalcBadge"><i class="fas fa-square-root-variable"></i> Symbolic Algebra &amp; Step-by-Step Solver Engine</div>
        <h1 class="algCalcTitle">Algebra Calculator</h1>
        <p class="algCalcSub">Solve linear equations, quadratic polynomials, and systems of 2x2 linear equations with complete step-by-step algebraic derivations.</p>
    </div>

    <div class="algCalcCard">
        <!-- Tabs -->
        <div class="algTabs">
            <button type="button" class="algTabBtn active" id="tabModeQuad"><i class="fas fa-superscript"></i> Quadratic Equation (ax&sup2; + bx + c = 0)</button>
            <button type="button" class="algTabBtn" id="tabModeLinear"><i class="fas fa-equals"></i> Linear Equation (ax + b = c)</button>
            <button type="button" class="algTabBtn" id="tabModeSystem"><i class="fas fa-table-cells-large"></i> 2&times;2 System of Equations</button>
        </div>

        <!-- Mode 1: Quadratic Inputs -->
        <div class="algFormGrid" id="gridQuad">
            <div class="algField">
                <label for="qdA">Coefficient a (x&sup2;):</label>
                <input type="number" id="qdA" class="algInput" value="1" step="any">
            </div>
            <div class="algField">
                <label for="qdB">Coefficient b (x):</label>
                <input type="number" id="qdB" class="algInput" value="-5" step="any">
            </div>
            <div class="algField">
                <label for="qdC">Constant c:</label>
                <input type="number" id="qdC" class="algInput" value="6" step="any">
            </div>
        </div>

        <!-- Mode 2: Linear Inputs -->
        <div class="algFormGrid" id="gridLinear" style="display: none;">
            <div class="algField">
                <label for="lnA">Coefficient a (ax):</label>
                <input type="number" id="lnA" class="algInput" value="3" step="any">
            </div>
            <div class="algField">
                <label for="lnB">Constant b (+ b):</label>
                <input type="number" id="lnB" class="algInput" value="7" step="any">
            </div>
            <div class="algField">
                <label for="lnC">Equals c (= c):</label>
                <input type="number" id="lnC" class="algInput" value="22" step="any">
            </div>
        </div>

        <!-- Mode 3: 2x2 System Inputs -->
        <div class="algFormGrid" id="gridSystem" style="display: none;">
            <div class="algField" style="grid-column: 1 / -1; font-weight: 800; color: #4f46e5; font-size: 13px;">
                Equation 1: a₁x + b₁y = c₁
            </div>
            <div class="algField">
                <label for="sysA1">a₁:</label>
                <input type="number" id="sysA1" class="algInput" value="2" step="any">
            </div>
            <div class="algField">
                <label for="sysB1">b₁:</label>
                <input type="number" id="sysB1" class="algInput" value="3" step="any">
            </div>
            <div class="algField">
                <label for="sysC1">c₁:</label>
                <input type="number" id="sysC1" class="algInput" value="12" step="any">
            </div>

            <div class="algField" style="grid-column: 1 / -1; font-weight: 800; color: #4f46e5; font-size: 13px; margin-top: 10px;">
                Equation 2: a₂x + b₂y = c₂
            </div>
            <div class="algField">
                <label for="sysA2">a₂:</label>
                <input type="number" id="sysA2" class="algInput" value="5" step="any">
            </div>
            <div class="algField">
                <label for="sysB2">b₂:</label>
                <input type="number" id="sysB2" class="algInput" value="-2" step="any">
            </div>
            <div class="algField">
                <label for="sysC2">c₂:</label>
                <input type="number" id="sysC2" class="algInput" value="11" step="any">
            </div>
        </div>

        <!-- Hero Result Card -->
        <div class="algHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroAlgLbl">Calculated Solution Roots</div>
            <div class="resAlgBig" id="resAlgBig">x₁ = 3,  x₂ = 2</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resAlgSummary">Discriminant Δ = 1 &bull; Two Distinct Real Roots &bull; Vertex: (2.5, -0.25)</div>
        </div>

        <!-- Step-by-Step Derivation Box -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-list-check" style="color: #4f46e5;"></i> Step-by-Step Solution Breakdown:</div>
        <div class="algStepBox" id="algStepContainer">
            <!-- Populated dynamically -->
        </div>

        <!-- Guide Box -->
        <div class="algGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #4f46e5;"></i> Fundamental Algebraic Identities &amp; Theorems</h4>
            <ul class="algGuideList">
                <li><strong>Quadratic Formula:</strong> $x = \frac{-b \pm \sqrt{b^2 - 4ac}}{2a}$ with Discriminant $\Delta = b^2 - 4ac$.</li>
                <li><strong>Discriminant Rules:</strong> If $\Delta > 0$, two distinct real roots exist. If $\Delta = 0$, exactly one repeated real root exists. If $\Delta < 0$, two conjugate complex/imaginary roots exist.</li>
                <li><strong>Cramer's Rule for 2x2 Systems:</strong> $x = \frac{c_1 b_2 - c_2 b_1}{a_1 b_2 - a_2 b_1}$ and $y = \frac{a_1 c_2 - a_2 c_1}{a_1 b_2 - a_2 b_1}$ provided determinant $D \neq 0$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabModeQuad = document.getElementById('tabModeQuad');
    const tabModeLinear = document.getElementById('tabModeLinear');
    const tabModeSystem = document.getElementById('tabModeSystem');

    const gridQuad = document.getElementById('gridQuad');
    const gridLinear = document.getElementById('gridLinear');
    const gridSystem = document.getElementById('gridSystem');

    const qdA = document.getElementById('qdA');
    const qdB = document.getElementById('qdB');
    const qdC = document.getElementById('qdC');

    const lnA = document.getElementById('lnA');
    const lnB = document.getElementById('lnB');
    const lnC = document.getElementById('lnC');

    const sysA1 = document.getElementById('sysA1');
    const sysB1 = document.getElementById('sysB1');
    const sysC1 = document.getElementById('sysC1');
    const sysA2 = document.getElementById('sysA2');
    const sysB2 = document.getElementById('sysB2');
    const sysC2 = document.getElementById('sysC2');

    const heroAlgLbl = document.getElementById('heroAlgLbl');
    const resAlgBig = document.getElementById('resAlgBig');
    const resAlgSummary = document.getElementById('resAlgSummary');
    const algStepContainer = document.getElementById('algStepContainer');

    let mode = 'quad'; // 'quad', 'linear', 'system'

    tabModeQuad.onclick = () => {
        mode = 'quad';
        tabModeQuad.classList.add('active');
        tabModeLinear.classList.remove('active');
        tabModeSystem.classList.remove('active');
        gridQuad.style.display = 'grid';
        gridLinear.style.display = 'none';
        gridSystem.style.display = 'none';
        heroAlgLbl.textContent = 'Quadratic Roots';
        calculate();
    };

    tabModeLinear.onclick = () => {
        mode = 'linear';
        tabModeLinear.classList.add('active');
        tabModeQuad.classList.remove('active');
        tabModeSystem.classList.remove('active');
        gridQuad.style.display = 'none';
        gridLinear.style.display = 'grid';
        gridSystem.style.display = 'none';
        heroAlgLbl.textContent = 'Linear Equation Solution';
        calculate();
    };

    tabModeSystem.onclick = () => {
        mode = 'system';
        tabModeSystem.classList.add('active');
        tabModeQuad.classList.remove('active');
        tabModeLinear.classList.remove('active');
        gridQuad.style.display = 'none';
        gridLinear.style.display = 'none';
        gridSystem.style.display = 'grid';
        heroAlgLbl.textContent = 'System (x, y) Solution';
        calculate();
    };

    function addStep(num, text) {
        const div = document.createElement('div');
        div.className = 'algStepItem';
        div.innerHTML = `
            <div class="algStepNum">${num}</div>
            <div class="algStepText">${text}</div>
        `;
        algStepContainer.appendChild(div);
    }

    function calculate() {
        algStepContainer.innerHTML = '';

        if (mode === 'quad') {
            const a = parseFloat(qdA.value) || 1;
            const b = parseFloat(qdB.value) || 0;
            const c = parseFloat(qdC.value) || 0;

            if (a === 0) {
                resAlgBig.textContent = 'a cannot be 0 (Not Quadratic)';
                resAlgSummary.textContent = 'When a = 0, the equation reduces to linear bx + c = 0';
                addStep(1, `Given equation: 0x² + ${b}x + ${c} = 0. This is a linear equation.`);
                return;
            }

            const delta = (b * b) - (4 * a * c);
            const vx = -b / (2 * a);
            const vy = (a * vx * vx) + (b * vx) + c;

            addStep(1, `Identify coefficients: <strong>a = ${a}</strong>, <strong>b = ${b}</strong>, <strong>c = ${c}</strong>.`);
            addStep(2, `Compute discriminant: <strong>Δ = b² - 4ac</strong> = (${b})² - 4(${a})(${c}) = <strong>${delta}</strong>.`);

            if (delta > 0) {
                const sqrtD = Math.sqrt(delta);
                const x1 = (-b + sqrtD) / (2 * a);
                const x2 = (-b - sqrtD) / (2 * a);
                resAlgBig.textContent = `x₁ = ${x1.toFixed(4).replace(/\.?0+$/, '')},  x₂ = ${x2.toFixed(4).replace(/\.?0+$/, '')}`;
                resAlgSummary.textContent = `Δ = ${delta} > 0 (Two Distinct Real Roots) \u2022 Parabola Vertex: (${vx.toFixed(2)}, ${vy.toFixed(2)})`;
                addStep(3, `Since Δ > 0, apply quadratic formula: x = (-b ± √Δ) / 2a.`);
                addStep(4, `x₁ = (-(${b}) + √${delta}) / (2 × ${a}) = <strong>${x1.toFixed(4).replace(/\.?0+$/, '')}</strong>`);
                addStep(5, `x₂ = (-(${b}) - √${delta}) / (2 × ${a}) = <strong>${x2.toFixed(4).replace(/\.?0+$/, '')}</strong>`);
            } else if (delta === 0) {
                const x = -b / (2 * a);
                resAlgBig.textContent = `x = ${x.toFixed(4).replace(/\.?0+$/, '')} (Repeated)`;
                resAlgSummary.textContent = `Δ = 0 (One Repeated Real Root) \u2022 Parabola Vertex: (${vx.toFixed(2)}, ${vy.toFixed(2)})`;
                addStep(3, `Since Δ = 0, the equation has one repeated root: x = -b / 2a = -(${b}) / (2 × ${a}) = <strong>${x.toFixed(4).replace(/\.?0+$/, '')}</strong>.`);
            } else {
                const realPart = -b / (2 * a);
                const imagPart = Math.sqrt(Math.abs(delta)) / (2 * a);
                resAlgBig.textContent = `x = ${realPart.toFixed(3)} ± ${imagPart.toFixed(3)}i`;
                resAlgSummary.textContent = `Δ = ${delta} < 0 (Complex Conjugate Roots) \u2022 Vertex: (${vx.toFixed(2)}, ${vy.toFixed(2)})`;
                addStep(3, `Since Δ < 0, roots are complex numbers: x = (-b ± i√|Δ|) / 2a.`);
                addStep(4, `Real part: ${realPart.toFixed(4)}, Imaginary part: ±${imagPart.toFixed(4)}i.`);
            }
        } else if (mode === 'linear') {
            const a = parseFloat(lnA.value) || 1;
            const b = parseFloat(lnB.value) || 0;
            const c = parseFloat(lnC.value) || 0;

            addStep(1, `Given linear equation: <strong>${a}x + (${b}) = ${c}</strong>.`);

            if (a === 0) {
                if (b === c) {
                    resAlgBig.textContent = 'Infinite Solutions (Identity)';
                    resAlgSummary.textContent = `${b} = ${c} is always true for all real values of x.`;
                } else {
                    resAlgBig.textContent = 'No Solution (Contradiction)';
                    resAlgSummary.textContent = `${b} ≠ ${c} is impossible.`;
                }
                return;
            }

            const x = (c - b) / a;
            resAlgBig.textContent = `x = ${x.toFixed(4).replace(/\.?0+$/, '')}`;
            resAlgSummary.textContent = `Verification: ${a}(${x.toFixed(4).replace(/\.?0+$/, '')}) + ${b} = ${c}`;

            addStep(2, `Subtract constant ${b} from both sides: ${a}x = ${c} - (${b}) = <strong>${c - b}</strong>.`);
            addStep(3, `Divide both sides by coefficient ${a}: x = (${c - b}) / ${a} = <strong>${x.toFixed(4).replace(/\.?0+$/, '')}</strong>.`);
        } else if (mode === 'system') {
            const a1 = parseFloat(sysA1.value) || 2;
            const b1 = parseFloat(sysB1.value) || 3;
            const c1 = parseFloat(sysC1.value) || 12;
            const a2 = parseFloat(sysA2.value) || 5;
            const b2 = parseFloat(sysB2.value) || -2;
            const c2 = parseFloat(sysC2.value) || 11;

            const det = (a1 * b2) - (a2 * b1);

            addStep(1, `System of equations:<br> (1) ${a1}x + ${b1}y = ${c1}<br> (2) ${a2}x + ${b2}y = ${c2}`);
            addStep(2, `Calculate determinant D = (a₁b₂ - a₂b₁) = (${a1})(${b2}) - (${a2})(${b1}) = <strong>${det}</strong>.`);

            if (det === 0) {
                resAlgBig.textContent = 'No Unique Solution';
                resAlgSummary.textContent = 'Determinant D = 0 (Parallel lines or Coincident lines)';
                addStep(3, 'Since D = 0, lines are either parallel (no solution) or identical (infinitely many solutions).');
                return;
            }

            const dx = (c1 * b2) - (c2 * b1);
            const dy = (a1 * c2) - (a2 * c1);
            const x = dx / det;
            const y = dy / det;

            resAlgBig.textContent = `x = ${x.toFixed(4).replace(/\.?0+$/, '')},  y = ${y.toFixed(4).replace(/\.?0+$/, '')}`;
            resAlgSummary.textContent = `Unique Intersection Point: (${x.toFixed(2)}, ${y.toFixed(2)}) \u2022 Determinant D = ${det}`;

            addStep(3, `Calculate Dx = (c₁b₂ - c₂b₁) = (${c1})(${b2}) - (${c2})(${b1}) = <strong>${dx}</strong>.`);
            addStep(4, `Calculate Dy = (a₁c₂ - a₂c₁) = (${a1})(${c2}) - (${a2})(${c1}) = <strong>${dy}</strong>.`);
            addStep(5, `Compute variables: <strong>x = Dx / D = ${dx} / ${det} = ${x.toFixed(4).replace(/\.?0+$/, '')}</strong>, <strong>y = Dy / D = ${dy} / ${det} = ${y.toFixed(4).replace(/\.?0+$/, '')}</strong>.`);
        }
    }

    [qdA, qdB, qdC, lnA, lnB, lnC, sysA1, sysB1, sysC1, sysA2, sysB2, sysC2].forEach(el => el.addEventListener('input', calculate));

    calculate();
});
</script>
@endsection
