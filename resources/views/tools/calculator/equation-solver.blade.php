@extends('layouts.app', ['title' => 'Equation Solver - Linear, Quadratic, Cubic & 3x3 Systems', 'platforms' => $platforms])

@section('content')
<style>
    .eqCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .eqCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .eqCalcBadge {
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
    .eqCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .eqCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .eqCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .eqTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .eqTabBtn {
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
    .eqTabBtn.active {
        background: #e0f2fe;
        color: #0284c7;
    }

    /* Form Grids */
    .eqFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .eqField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .eqField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .eqInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .eqInput:focus {
        outline: none;
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.15);
    }

    /* Hero Banner */
    .eqHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resEqBig {
        font-size: 36px;
        font-weight: 900;
        color: #38bdf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Step-by-Step Box */
    .eqStepBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .eqStepItem {
        display: flex;
        gap: 12px;
        margin-bottom: 12px;
        align-items: flex-start;
    }
    .eqStepNum {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        border-radius: 99px;
        background: #0284c7;
        color: #ffffff;
        font-weight: 800;
        font-size: 12px;
        flex-shrink: 0;
    }
    .eqStepText {
        font-size: 13.5px;
        color: #334155;
        line-height: 1.5;
    }

    .eqGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .eqGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="eqCalcWrap">
    <div class="eqCalcHeader">
        <div class="eqCalcBadge"><i class="fas fa-equals"></i> Universal Mathematical Equation Solver</div>
        <h1 class="eqCalcTitle">Equation Solver</h1>
        <p class="eqCalcSub">Solve linear equations, quadratic polynomials, cubic equations, and 3x3 systems of equations with detailed algebraic steps.</p>
    </div>

    <div class="eqCalcCard">
        <!-- Tabs -->
        <div class="eqTabs">
            <button type="button" class="eqTabBtn active" id="tabEqCubic"><i class="fas fa-cubes"></i> Cubic (ax&sup3; + bx&sup2; + cx + d = 0)</button>
            <button type="button" class="eqTabBtn" id="tabEqLinear"><i class="fas fa-left-right"></i> Linear (ax + b = cx + d)</button>
            <button type="button" class="eqTabBtn" id="tabEqSys3"><i class="fas fa-table-cells"></i> 3&times;3 System of Equations</button>
        </div>

        <!-- Mode 1: Cubic Equation Inputs -->
        <div class="eqFormGrid" id="gridCubic">
            <div class="eqField">
                <label for="cbA">a (x&sup3;):</label>
                <input type="number" id="cbA" class="eqInput" value="1" step="any">
            </div>
            <div class="eqField">
                <label for="cbB">b (x&sup2;):</label>
                <input type="number" id="cbB" class="eqInput" value="-6" step="any">
            </div>
            <div class="eqField">
                <label for="cbC">c (x):</label>
                <input type="number" id="cbC" class="eqInput" value="11" step="any">
            </div>
            <div class="eqField">
                <label for="cbD">d (constant):</label>
                <input type="number" id="cbD" class="eqInput" value="-6" step="any">
            </div>
        </div>

        <!-- Mode 2: Linear ax + b = cx + d -->
        <div class="eqFormGrid" id="gridLinearEq" style="display: none;">
            <div class="eqField">
                <label for="leqA">Left Coefficient a (ax):</label>
                <input type="number" id="leqA" class="eqInput" value="5" step="any">
            </div>
            <div class="eqField">
                <label for="leqB">Left Constant b (+ b):</label>
                <input type="number" id="leqB" class="eqInput" value="-4" step="any">
            </div>
            <div class="eqField">
                <label for="leqC">Right Coefficient c (cx):</label>
                <input type="number" id="leqC" class="eqInput" value="2" step="any">
            </div>
            <div class="eqField">
                <label for="leqD">Right Constant d (+ d):</label>
                <input type="number" id="leqD" class="eqInput" value="11" step="any">
            </div>
        </div>

        <!-- Mode 3: 3x3 System Inputs -->
        <div class="eqFormGrid" id="gridSys3" style="display: none; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));">
            <div style="grid-column: 1 / -1; font-weight: 800; color: #0284c7; font-size: 13px;">Equation 1: a₁x + b₁y + c₁z = d₁</div>
            <div class="eqField"><label>a₁:</label><input type="number" id="s1A" class="eqInput" value="1" step="any"></div>
            <div class="eqField"><label>b₁:</label><input type="number" id="s1B" class="eqInput" value="1" step="any"></div>
            <div class="eqField"><label>c₁:</label><input type="number" id="s1C" class="eqInput" value="1" step="any"></div>
            <div class="eqField"><label>d₁:</label><input type="number" id="s1D" class="eqInput" value="6" step="any"></div>

            <div style="grid-column: 1 / -1; font-weight: 800; color: #0284c7; font-size: 13px; margin-top: 8px;">Equation 2: a₂x + b₂y + c₂z = d₂</div>
            <div class="eqField"><label>a₂:</label><input type="number" id="s2A" class="eqInput" value="0" step="any"></div>
            <div class="eqField"><label>b₂:</label><input type="number" id="s2B" class="eqInput" value="2" step="any"></div>
            <div class="eqField"><label>c₂:</label><input type="number" id="s2C" class="eqInput" value="5" step="any"></div>
            <div class="eqField"><label>d₂:</label><input type="number" id="s2D" class="eqInput" value="-4" step="any"></div>

            <div style="grid-column: 1 / -1; font-weight: 800; color: #0284c7; font-size: 13px; margin-top: 8px;">Equation 3: a₃x + b₃y + c₃z = d₃</div>
            <div class="eqField"><label>a₃:</label><input type="number" id="s3A" class="eqInput" value="2" step="any"></div>
            <div class="eqField"><label>b₃:</label><input type="number" id="s3B" class="eqInput" value="5" step="any"></div>
            <div class="eqField"><label>c₃:</label><input type="number" id="s3C" class="eqInput" value="-1" step="any"></div>
            <div class="eqField"><label>d₃:</label><input type="number" id="s3D" class="eqInput" value="27" step="any"></div>
        </div>

        <!-- Hero Result Card -->
        <div class="eqHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroEqLbl">Calculated Equation Roots</div>
            <div class="resEqBig" id="resEqBig">x₁ = 1,  x₂ = 2,  x₃ = 3</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resEqSummary">Three Real Roots Found &bull; Cardan / Cardano Method Applied</div>
        </div>

        <!-- Step-by-Step Derivation Box -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-list-check" style="color: #0284c7;"></i> Algebraic Derivation Steps:</div>
        <div class="eqStepBox" id="eqStepContainer">
            <!-- Populated dynamically -->
        </div>

        <!-- Guide Box -->
        <div class="eqGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #0284c7;"></i> Fundamental Theorem of Algebra</h4>
            <ul class="eqGuideList">
                <li><strong>Degree &amp; Root Count:</strong> Every polynomial equation of degree $n$ has exactly $n$ complex roots (counting multiplicity). A cubic equation ($n=3$) always has at least one real root.</li>
                <li><strong>Cardano's Cubic Formula:</strong> Transforms the cubic into depressed form $t^3 + pt + q = 0$ by substituting $x = t - \frac{b}{3a}$.</li>
                <li><strong>3x3 Cramer's Rule:</strong> Evaluates determinant matrices $D, D_x, D_y, D_z$ to find unique solutions $(x, y, z)$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabEqCubic = document.getElementById('tabEqCubic');
    const tabEqLinear = document.getElementById('tabEqLinear');
    const tabEqSys3 = document.getElementById('tabEqSys3');

    const gridCubic = document.getElementById('gridCubic');
    const gridLinearEq = document.getElementById('gridLinearEq');
    const gridSys3 = document.getElementById('gridSys3');

    const cbA = document.getElementById('cbA');
    const cbB = document.getElementById('cbB');
    const cbC = document.getElementById('cbC');
    const cbD = document.getElementById('cbD');

    const leqA = document.getElementById('leqA');
    const leqB = document.getElementById('leqB');
    const leqC = document.getElementById('leqC');
    const leqD = document.getElementById('leqD');

    const s1A = document.getElementById('s1A'), s1B = document.getElementById('s1B'), s1C = document.getElementById('s1C'), s1D = document.getElementById('s1D');
    const s2A = document.getElementById('s2A'), s2B = document.getElementById('s2B'), s2C = document.getElementById('s2C'), s2D = document.getElementById('s2D');
    const s3A = document.getElementById('s3A'), s3B = document.getElementById('s3B'), s3C = document.getElementById('s3C'), s3D = document.getElementById('s3D');

    const heroEqLbl = document.getElementById('heroEqLbl');
    const resEqBig = document.getElementById('resEqBig');
    const resEqSummary = document.getElementById('resEqSummary');
    const eqStepContainer = document.getElementById('eqStepContainer');

    let mode = 'cubic'; // 'cubic', 'linear', 'sys3'

    tabEqCubic.onclick = () => {
        mode = 'cubic';
        tabEqCubic.classList.add('active');
        tabEqLinear.classList.remove('active');
        tabEqSys3.classList.remove('active');
        gridCubic.style.display = 'grid';
        gridLinearEq.style.display = 'none';
        gridSys3.style.display = 'none';
        heroEqLbl.textContent = 'Cubic Polynomial Roots';
        calculate();
    };

    tabEqLinear.onclick = () => {
        mode = 'linear';
        tabEqLinear.classList.add('active');
        tabEqCubic.classList.remove('active');
        tabEqSys3.classList.remove('active');
        gridCubic.style.display = 'none';
        gridLinearEq.style.display = 'grid';
        gridSys3.style.display = 'none';
        heroEqLbl.textContent = 'Linear Solution';
        calculate();
    };

    tabEqSys3.onclick = () => {
        mode = 'sys3';
        tabEqSys3.classList.add('active');
        tabEqCubic.classList.remove('active');
        tabEqLinear.classList.remove('active');
        gridCubic.style.display = 'none';
        gridLinearEq.style.display = 'none';
        gridSys3.style.display = 'grid';
        heroEqLbl.textContent = '3x3 System Solution (x, y, z)';
        calculate();
    };

    function addStep(num, text) {
        const div = document.createElement('div');
        div.className = 'eqStepItem';
        div.innerHTML = `
            <div class="eqStepNum">${num}</div>
            <div class="eqStepText">${text}</div>
        `;
        eqStepContainer.appendChild(div);
    }

    function det3x3(m) {
        return m[0][0]*(m[1][1]*m[2][2] - m[1][2]*m[2][1])
             - m[0][1]*(m[1][0]*m[2][2] - m[1][2]*m[2][0])
             + m[0][2]*(m[1][0]*m[2][1] - m[1][1]*m[2][0]);
    }

    function calculate() {
        eqStepContainer.innerHTML = '';

        if (mode === 'cubic') {
            const a = parseFloat(cbA.value) || 1;
            const b = parseFloat(cbB.value) || 0;
            const c = parseFloat(cbC.value) || 0;
            const d = parseFloat(cbD.value) || 0;

            if (a === 0) {
                resEqBig.textContent = 'a cannot be 0 (Not Cubic)';
                resEqSummary.textContent = 'When a = 0, the equation reduces to quadratic bx² + cx + d = 0';
                addStep(1, 'Lead coefficient a = 0. Please use the quadratic solver.');
                return;
            }

            addStep(1, `Given cubic equation: <strong>(${a})x³ + (${b})x² + (${c})x + (${d}) = 0</strong>.`);

            // Cardano substitution: x = t - b/(3a)
            const p = (3 * a * c - b * b) / (3 * a * a);
            const q = (2 * b * b * b - 9 * a * b * c + 27 * a * a * d) / (27 * a * a * a);
            const delta = (q * q / 4) + (p * p * p / 27);
            const shift = b / (3 * a);

            addStep(2, `Depress cubic to form t³ + pt + q = 0 with shift x = t - (${shift.toFixed(3)}):<br>p = <strong>${p.toFixed(4)}</strong>, q = <strong>${q.toFixed(4)}</strong>.`);
            addStep(3, `Compute Cardano discriminant: <strong>Δ = (q/2)² + (p/3)³ = ${delta.toFixed(4)}</strong>.`);

            if (delta > 0) {
                const u = Math.cbrt(-q / 2 + Math.sqrt(delta));
                const v = Math.cbrt(-q / 2 - Math.sqrt(delta));
                const t1 = u + v;
                const x1 = t1 - shift;

                const realPart = -(u + v) / 2 - shift;
                const imagPart = (Math.sqrt(3) / 2) * Math.abs(u - v);

                resEqBig.textContent = `x₁ = ${x1.toFixed(3)},  x₂,₃ = ${realPart.toFixed(3)} ± ${imagPart.toFixed(3)}i`;
                resEqSummary.textContent = 'Δ > 0 \u2022 One Real Root and Two Conjugate Complex Roots';
                addStep(4, `One Real Root: <strong>x₁ = ${x1.toFixed(4)}</strong>.`);
                addStep(5, `Complex Conjugate Roots: <strong>x₂,₃ = ${realPart.toFixed(4)} ± ${imagPart.toFixed(4)}i</strong>.`);
            } else if (Math.abs(delta) < 1e-9) {
                const u = Math.cbrt(-q / 2);
                const x1 = 2 * u - shift;
                const x2 = -u - shift;
                resEqBig.textContent = `x₁ = ${x1.toFixed(3)},  x₂,₃ = ${x2.toFixed(3)} (Multiple)`;
                resEqSummary.textContent = 'Δ = 0 \u2022 All Real Roots (At least two are equal)';
                addStep(4, `Roots: <strong>x₁ = ${x1.toFixed(4)}</strong>, <strong>x₂,₃ = ${x2.toFixed(4)}</strong>.`);
            } else {
                // 3 distinct real roots: trigonometric method
                const r = Math.sqrt(-p * p * p / 27);
                const phi = Math.acos(Math.max(-1, Math.min(1, -q / (2 * r))));
                const t1 = 2 * Math.cbrt(r) * Math.cos(phi / 3);
                const t2 = 2 * Math.cbrt(r) * Math.cos((phi + 2 * Math.PI) / 3);
                const t3 = 2 * Math.cbrt(r) * Math.cos((phi + 4 * Math.PI) / 3);

                const roots = [t1 - shift, t2 - shift, t3 - shift].sort((m, n) => m - n);
                resEqBig.textContent = `x₁ = ${roots[0].toFixed(3).replace(/\.?0+$/, '')},  x₂ = ${roots[1].toFixed(3).replace(/\.?0+$/, '')},  x₃ = ${roots[2].toFixed(3).replace(/\.?0+$/, '')}`;
                resEqSummary.textContent = 'Δ < 0 \u2022 Three Distinct Real Roots (Trigonometric Solution)';
                addStep(4, `Trigonometric angle: φ = ${phi.toFixed(4)} rad.`);
                addStep(5, `Three real roots:<br> <strong>x₁ = ${roots[0].toFixed(4)}</strong><br> <strong>x₂ = ${roots[1].toFixed(4)}</strong><br> <strong>x₃ = ${roots[2].toFixed(4)}</strong>.`);
            }
        } else if (mode === 'linear') {
            const a = parseFloat(leqA.value) || 0;
            const b = parseFloat(leqB.value) || 0;
            const c = parseFloat(leqC.value) || 0;
            const d = parseFloat(leqD.value) || 0;

            addStep(1, `Given equation: <strong>(${a})x + (${b}) = (${c})x + (${d})</strong>.`);

            const coeffDiff = a - c;
            const constDiff = d - b;

            addStep(2, `Collect variable terms on left: (${a} - ${c})x = (${d} - ${b}) &rarr; <strong>${coeffDiff}x = ${constDiff}</strong>.`);

            if (coeffDiff === 0) {
                if (constDiff === 0) {
                    resEqBig.textContent = 'Infinite Solutions (Identity)';
                    resEqSummary.textContent = '0x = 0 is satisfied for any real value of x.';
                    addStep(3, 'Both sides are identically equal for all x.');
                } else {
                    resEqBig.textContent = 'No Solution (Contradiction)';
                    resEqSummary.textContent = `0x = ${constDiff} is mathematically impossible.`;
                    addStep(3, 'Contradiction: parallel lines with no intersection.');
                }
                return;
            }

            const x = constDiff / coeffDiff;
            resEqBig.textContent = `x = ${x.toFixed(4).replace(/\.?0+$/, '')}`;
            resEqSummary.textContent = `Verification: ${a}(${x.toFixed(2)}) + ${b} = ${c}(${x.toFixed(2)}) + ${d} = ${(a * x + b).toFixed(2)}`;
            addStep(3, `Divide both sides by ${coeffDiff}: <strong>x = ${constDiff} / ${coeffDiff} = ${x.toFixed(4).replace(/\.?0+$/, '')}</strong>.`);
        } else if (mode === 'sys3') {
            const a1 = parseFloat(s1A.value) || 0, b1 = parseFloat(s1B.value) || 0, c1 = parseFloat(s1C.value) || 0, d1 = parseFloat(s1D.value) || 0;
            const a2 = parseFloat(s2A.value) || 0, b2 = parseFloat(s2B.value) || 0, c2 = parseFloat(s2C.value) || 0, d2 = parseFloat(s2D.value) || 0;
            const a3 = parseFloat(s3A.value) || 0, b3 = parseFloat(s3B.value) || 0, c3 = parseFloat(s3C.value) || 0, d3 = parseFloat(s3D.value) || 0;

            const D = det3x3([[a1, b1, c1], [a2, b2, c2], [a3, b3, c3]]);
            const Dx = det3x3([[d1, b1, c1], [d2, b2, c2], [d3, b3, c3]]);
            const Dy = det3x3([[a1, d1, c1], [a2, d2, c2], [a3, d3, c3]]);
            const Dz = det3x3([[a1, b1, d1], [a2, b2, d2], [a3, b3, d3]]);

            addStep(1, `Set up 3x3 Coefficient Matrix Determinant: <strong>D = ${D}</strong>.`);

            if (D === 0) {
                resEqBig.textContent = 'No Unique Solution (D = 0)';
                resEqSummary.textContent = 'The system is either dependent (infinite solutions) or inconsistent (no solution).';
                addStep(2, 'Since D = 0, Cramer\'s rule cannot provide a unique intersection point.');
                return;
            }

            const x = Dx / D;
            const y = Dy / D;
            const z = Dz / D;

            resEqBig.textContent = `x = ${x.toFixed(3).replace(/\.?0+$/, '')},  y = ${y.toFixed(3).replace(/\.?0+$/, '')},  z = ${z.toFixed(3).replace(/\.?0+$/, '')}`;
            resEqSummary.textContent = `Cramer's Rule: Dx = ${Dx}, Dy = ${Dy}, Dz = ${Dz} \u2022 Determinant D = ${D}`;

            addStep(2, `Calculate Dx = <strong>${Dx}</strong>, Dy = <strong>${Dy}</strong>, Dz = <strong>${Dz}</strong>.`);
            addStep(3, `Solve for variables:<br><strong>x = Dx / D = ${Dx} / ${D} = ${x.toFixed(4).replace(/\.?0+$/, '')}</strong><br><strong>y = Dy / D = ${Dy} / ${D} = ${y.toFixed(4).replace(/\.?0+$/, '')}</strong><br><strong>z = Dz / D = ${Dz} / ${D} = ${z.toFixed(4).replace(/\.?0+$/, '')}</strong>.`);
        }
    }

    [cbA, cbB, cbC, cbD, leqA, leqB, leqC, leqD, s1A, s1B, s1C, s1D, s2A, s2B, s2C, s2D, s3A, s3B, s3C, s3D].forEach(el => el.addEventListener('input', calculate));

    calculate();
});
</script>
@endsection
