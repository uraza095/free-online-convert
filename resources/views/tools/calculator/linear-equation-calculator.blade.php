@extends('layouts.app', ['title' => 'Linear Equation Calculator - Single Variable & Line Equations (y = mx + b)', 'platforms' => $platforms])

@section('content')
<style>
    .linCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .linCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .linCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(2, 132, 199, 0.15) 0%, rgba(14, 165, 233, 0.15) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .linCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .linCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .linCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .linTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .linTabBtn {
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
    .linTabBtn.active {
        background: #e0f2fe;
        color: #0284c7;
    }

    /* Form Grids */
    .linFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .linField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .linField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .linInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .linInput:focus {
        outline: none;
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    /* Hero Banner */
    .linHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resLinBig {
        font-size: 38px;
        font-weight: 900;
        color: #38bdf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .linStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .linStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .linStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .linStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Step-by-Step Box */
    .linStepBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .linStepItem {
        display: flex;
        gap: 12px;
        margin-bottom: 12px;
        align-items: flex-start;
    }
    .linStepNum {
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
    .linStepText {
        font-size: 13.5px;
        color: #334155;
        line-height: 1.5;
    }

    .linGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .linGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="linCalcWrap">
    <div class="linCalcHeader">
        <div class="linCalcBadge"><i class="fas fa-chart-line"></i> 1-Variable Isolation &amp; Line Equation Solver</div>
        <h1 class="linCalcTitle">Linear Equation Calculator</h1>
        <p class="linCalcSub">Solve single-variable linear equations ($ax + b = cx + d$), 2-point line equations ($y = mx + b$), slope, intercepts, and perpendicular geometry.</p>
    </div>

    <div class="linCalcCard">
        <!-- Tabs -->
        <div class="linTabs">
            <button type="button" class="linTabBtn active" id="tabModeBalance"><i class="fas fa-scale-balanced"></i> Solve for x (ax + b = cx + d)</button>
            <button type="button" class="linTabBtn" id="tabMode2Points"><i class="fas fa-location-dot"></i> 2 Points (x₁, y₁) &amp; (x₂, y₂)</button>
            <button type="button" class="linTabBtn" id="tabModeSlopeInt"><i class="fas fa-bezier-curve"></i> Slope-Intercept (y = mx + b)</button>
        </div>

        <!-- Mode 1: Balance Form Inputs -->
        <div class="linFormGrid" id="gridBalance">
            <div class="linField">
                <label for="leA">Left Term a (ax):</label>
                <input type="number" id="leA" class="linInput" value="4" step="any">
            </div>
            <div class="linField">
                <label for="leB">Left Constant b (+ b):</label>
                <input type="number" id="leB" class="linInput" value="-7" step="any">
            </div>
            <div class="linField">
                <label for="leC">Right Term c (cx):</label>
                <input type="number" id="leC" class="linInput" value="1" step="any">
            </div>
            <div class="linField">
                <label for="leD">Right Constant d (+ d):</label>
                <input type="number" id="leD" class="linInput" value="8" step="any">
            </div>
        </div>

        <!-- Mode 2: 2 Points Inputs -->
        <div class="linFormGrid" id="grid2Points" style="display: none;">
            <div class="linField">
                <label for="ptX1">Point 1 x₁:</label>
                <input type="number" id="ptX1" class="linInput" value="1" step="any">
            </div>
            <div class="linField">
                <label for="ptY1">Point 1 y₁:</label>
                <input type="number" id="ptY1" class="linInput" value="2" step="any">
            </div>
            <div class="linField">
                <label for="ptX2">Point 2 x₂:</label>
                <input type="number" id="ptX2" class="linInput" value="4" step="any">
            </div>
            <div class="linField">
                <label for="ptY2">Point 2 y₂:</label>
                <input type="number" id="ptY2" class="linInput" value="8" step="any">
            </div>
        </div>

        <!-- Mode 3: Slope Intercept Inputs -->
        <div class="linFormGrid" id="gridSlopeInt" style="display: none;">
            <div class="linField">
                <label for="siM">Slope m:</label>
                <input type="number" id="siM" class="linInput" value="2" step="any">
            </div>
            <div class="linField">
                <label for="siB">Y-Intercept b:</label>
                <input type="number" id="siB" class="linInput" value="3" step="any">
            </div>
        </div>

        <!-- Hero Result Card -->
        <div class="linHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroLinLbl">Calculated Solution</div>
            <div class="resLinBig" id="resLinBig">x = 5</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resLinSummary">Verification: 4(5) - 7 = 1(5) + 8 = 13</div>
        </div>

        <!-- Metrics Grid (Mode 2/3) -->
        <div class="linStatsGrid" id="boxLinStats" style="display: none;">
            <div class="linStatBox">
                <div class="linStatLbl">Slope (m)</div>
                <div class="linStatVal" id="stSlope" style="color: #0284c7;">m = 2</div>
            </div>
            <div class="linStatBox">
                <div class="linStatLbl">Y-Intercept (b)</div>
                <div class="linStatVal" id="stYInt" style="color: #059669;">(0, 0)</div>
            </div>
            <div class="linStatBox">
                <div class="linStatLbl">X-Intercept</div>
                <div class="linStatVal" id="stXInt" style="color: #ea580c;">(0, 0)</div>
            </div>
            <div class="linStatBox">
                <div class="linStatLbl">Perpendicular Slope</div>
                <div class="linStatVal" id="stPerp" style="color: #4f46e5;">m_perp = -0.5</div>
            </div>
        </div>

        <!-- Step-by-Step Box -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-list-check" style="color: #0284c7;"></i> Step-by-Step Derivation:</div>
        <div class="linStepBox" id="linStepContainer">
            <!-- Populated dynamically -->
        </div>

        <!-- Guide Box -->
        <div class="linGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #0284c7;"></i> Linear Algebra &amp; Coordinate Geometry Formulas</h4>
            <ul class="linGuideList">
                <li><strong>Slope Formula:</strong> $m = \frac{y_2 - y_1}{x_2 - x_1}$.</li>
                <li><strong>Slope-Intercept Form:</strong> $y = mx + b$ where $m$ is the gradient and $b$ is the y-intercept $(0, b)$.</li>
                <li><strong>Standard Form:</strong> $Ax + By = C$ where $A, B, C$ are integers.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabModeBalance = document.getElementById('tabModeBalance');
    const tabMode2Points = document.getElementById('tabMode2Points');
    const tabModeSlopeInt = document.getElementById('tabModeSlopeInt');

    const gridBalance = document.getElementById('gridBalance');
    const grid2Points = document.getElementById('grid2Points');
    const gridSlopeInt = document.getElementById('gridSlopeInt');

    const leA = document.getElementById('leA');
    const leB = document.getElementById('leB');
    const leC = document.getElementById('leC');
    const leD = document.getElementById('leD');

    const ptX1 = document.getElementById('ptX1');
    const ptY1 = document.getElementById('ptY1');
    const ptX2 = document.getElementById('ptX2');
    const ptY2 = document.getElementById('ptY2');

    const siM = document.getElementById('siM');
    const siB = document.getElementById('siB');

    const heroLinLbl = document.getElementById('heroLinLbl');
    const resLinBig = document.getElementById('resLinBig');
    const resLinSummary = document.getElementById('resLinSummary');

    const boxLinStats = document.getElementById('boxLinStats');
    const stSlope = document.getElementById('stSlope');
    const stYInt = document.getElementById('stYInt');
    const stXInt = document.getElementById('stXInt');
    const stPerp = document.getElementById('stPerp');
    const linStepContainer = document.getElementById('linStepContainer');

    let mode = 'balance'; // 'balance', '2points', 'slopeint'

    tabModeBalance.onclick = () => {
        mode = 'balance';
        tabModeBalance.classList.add('active');
        tabMode2Points.classList.remove('active');
        tabModeSlopeInt.classList.remove('active');
        gridBalance.style.display = 'grid';
        grid2Points.style.display = 'none';
        gridSlopeInt.style.display = 'none';
        boxLinStats.style.display = 'none';
        heroLinLbl.textContent = 'Calculated Solution for x';
        calculate();
    };

    tabMode2Points.onclick = () => {
        mode = '2points';
        tabMode2Points.classList.add('active');
        tabModeBalance.classList.remove('active');
        tabModeSlopeInt.classList.remove('active');
        gridBalance.style.display = 'none';
        grid2Points.style.display = 'grid';
        gridSlopeInt.style.display = 'none';
        boxLinStats.style.display = 'grid';
        heroLinLbl.textContent = 'Line Equation (y = mx + b)';
        calculate();
    };

    tabModeSlopeInt.onclick = () => {
        mode = 'slopeint';
        tabModeSlopeInt.classList.add('active');
        tabModeBalance.classList.remove('active');
        tabMode2Points.classList.remove('active');
        gridBalance.style.display = 'none';
        grid2Points.style.display = 'none';
        gridSlopeInt.style.display = 'grid';
        boxLinStats.style.display = 'grid';
        heroLinLbl.textContent = 'Standard & Intercept Forms';
        calculate();
    };

    function addStep(num, text) {
        const div = document.createElement('div');
        div.className = 'linStepItem';
        div.innerHTML = `
            <div class="linStepNum">${num}</div>
            <div class="linStepText">${text}</div>
        `;
        linStepContainer.appendChild(div);
    }

    function calculate() {
        linStepContainer.innerHTML = '';

        if (mode === 'balance') {
            const a = parseFloat(leA.value) || 0;
            const b = parseFloat(leB.value) || 0;
            const c = parseFloat(leC.value) || 0;
            const d = parseFloat(leD.value) || 0;

            addStep(1, `Given equation: <strong>(${a})x + (${b}) = (${c})x + (${d})</strong>.`);

            const netA = a - c;
            const netD = d - b;

            addStep(2, `Subtract (${c})x from both sides: <strong>(${netA})x + (${b}) = ${d}</strong>.`);
            addStep(3, `Subtract (${b}) from both sides: <strong>(${netA})x = ${netD}</strong>.`);

            if (netA === 0) {
                if (netD === 0) {
                    resLinBig.textContent = 'Infinite Solutions';
                    resLinSummary.textContent = 'Identity: 0 = 0 (True for all real numbers x)';
                    addStep(4, '0x = 0 is always true. Every real number is a solution.');
                } else {
                    resLinBig.textContent = 'No Solution';
                    resLinSummary.textContent = `Contradiction: 0 = ${netD} (No values of x satisfy this)`;
                    addStep(4, `0x = ${netD} is impossible. The equation has no solution.`);
                }
                return;
            }

            const x = netD / netA;
            resLinBig.textContent = `x = ${x.toFixed(4).replace(/\.?0+$/, '')}`;
            resLinSummary.textContent = `Verification: ${a}(${x.toFixed(2)}) + ${b} = ${c}(${x.toFixed(2)}) + ${d} = ${(a*x + b).toFixed(2)}`;
            addStep(4, `Divide both sides by ${netA}: <strong>x = ${netD} / ${netA} = ${x.toFixed(4).replace(/\.?0+$/, '')}</strong>.`);
        } else if (mode === '2points') {
            const x1 = parseFloat(ptX1.value) || 0;
            const y1 = parseFloat(ptY1.value) || 0;
            const x2 = parseFloat(ptX2.value) || 0;
            const y2 = parseFloat(ptY2.value) || 0;

            addStep(1, `Given points: <strong>P₁(${x1}, ${y1})</strong> and <strong>P₂(${x2}, ${y2})</strong>.`);

            if (x1 === x2) {
                if (y1 === y2) {
                    resLinBig.textContent = 'Single Point (Infinite Lines)';
                    resLinSummary.textContent = 'Points are identical. An infinite number of lines pass through a single point.';
                } else {
                    resLinBig.textContent = `x = ${x1}`;
                    resLinSummary.textContent = 'Vertical Line (Slope is Undefined)';
                    stSlope.textContent = 'Undefined';
                    stYInt.textContent = 'None';
                    stXInt.textContent = `(${x1}, 0)`;
                    stPerp.textContent = 'm = 0 (Horizontal)';
                    addStep(2, `x₁ = x₂ = ${x1}. This is a vertical line: <strong>x = ${x1}</strong>.`);
                }
                return;
            }

            const dx = x2 - x1;
            const dy = y2 - y1;
            const m = dy / dx;
            const b = y1 - (m * x1);

            const signB = b >= 0 ? `+ ${b.toFixed(3).replace(/\.?0+$/, '')}` : `- ${Math.abs(b).toFixed(3).replace(/\.?0+$/, '')}`;
            resLinBig.textContent = `y = ${m.toFixed(3).replace(/\.?0+$/, '')}x ${signB}`;
            resLinSummary.textContent = `Slope m = ${m.toFixed(3)} \u2022 Y-Intercept b = ${b.toFixed(3)}`;

            const xInt = m !== 0 ? -b / m : null;
            const mPerp = m !== 0 ? -1 / m : null;
            const dist = Math.sqrt(dx*dx + dy*dy);
            const midX = (x1 + x2) / 2;
            const midY = (y1 + y2) / 2;

            stSlope.textContent = `${m.toFixed(3).replace(/\.?0+$/, '')}`;
            stYInt.textContent = `(0, ${b.toFixed(2)})`;
            stXInt.textContent = xInt !== null ? `(${xInt.toFixed(2)}, 0)` : 'None (Horizontal)';
            stPerp.textContent = mPerp !== null ? `${mPerp.toFixed(3).replace(/\.?0+$/, '')}` : 'Undefined';

            addStep(2, `Calculate slope: <strong>m = (y₂ - y₁) / (x₂ - x₁)</strong> = (${y2} - ${y1}) / (${x2} - ${x1}) = <strong>${m.toFixed(4).replace(/\.?0+$/, '')}</strong>.`);
            addStep(3, `Use point-slope form with (${x1}, ${y1}): y - ${y1} = ${m.toFixed(3)}(x - ${x1}) &rarr; <strong>y = ${m.toFixed(3)}x ${signB}</strong>.`);
            addStep(4, `Distance between points: <strong>d = √[(Δx)² + (Δy)²] = ${dist.toFixed(4)}</strong>.`);
            addStep(5, `Midpoint: <strong>M = ((${x1}+${x2})/2, (${y1}+${y2})/2) = (${midX.toFixed(2)}, ${midY.toFixed(2)})</strong>.`);
        } else if (mode === 'slopeint') {
            const m = parseFloat(siM.value) || 0;
            const b = parseFloat(siB.value) || 0;

            const signB = b >= 0 ? `+ ${b.toFixed(3).replace(/\.?0+$/, '')}` : `- ${Math.abs(b).toFixed(3).replace(/\.?0+$/, '')}`;
            resLinBig.textContent = `y = ${m.toFixed(3).replace(/\.?0+$/, '')}x ${signB}`;
            resLinSummary.textContent = `Standard Form: ${-m}x + y = ${b}`;

            const xInt = m !== 0 ? -b / m : null;
            const mPerp = m !== 0 ? -1 / m : null;

            stSlope.textContent = `${m.toFixed(3).replace(/\.?0+$/, '')}`;
            stYInt.textContent = `(0, ${b.toFixed(2)})`;
            stXInt.textContent = xInt !== null ? `(${xInt.toFixed(2)}, 0)` : 'None (Horizontal)';
            stPerp.textContent = mPerp !== null ? `${mPerp.toFixed(3).replace(/\.?0+$/, '')}` : 'Undefined';

            addStep(1, `Given Slope m = <strong>${m}</strong> and Y-Intercept b = <strong>${b}</strong>.`);
            addStep(2, `Slope-Intercept Form: <strong>y = ${m}x ${signB}</strong>.`);
            addStep(3, `Convert to Standard Form Ax + By = C: <strong>${-m}x + y = ${b}</strong>.`);
            if (xInt !== null) addStep(4, `Find X-Intercept (set y = 0): 0 = ${m}x + ${b} &rarr; <strong>x = ${xInt.toFixed(4).replace(/\.?0+$/, '')}</strong>.`);
        }
    }

    [leA, leB, leC, leD, ptX1, ptY1, ptX2, ptY2, siM, siB].forEach(el => el.addEventListener('input', calculate));

    calculate();
});
</script>
@endsection
