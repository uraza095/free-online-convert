@extends('layouts.app', ['title' => 'Midpoint Calculator - 2D, 3D & Missing Endpoint Solver', 'platforms' => $platforms])

@section('content')
<style>
    .midCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .midCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .midCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(168, 85, 247, 0.15) 0%, rgba(147, 51, 234, 0.15) 100%);
        color: #9333ea;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .midCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .midCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .midCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .midTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .midTabBtn {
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
    .midTabBtn.active {
        background: #f3e8ff;
        color: #9333ea;
    }

    /* Form Grids */
    .midFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .midField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .midField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .midInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .midInput:focus {
        outline: none;
        border-color: #9333ea;
        box-shadow: 0 0 0 3px rgba(168, 85, 247, 0.15);
    }

    /* Hero Banner */
    .midHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resMidBig {
        font-size: 38px;
        font-weight: 900;
        color: #c084fc;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .midStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .midStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .midStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .midStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Step-by-Step Box */
    .midStepBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .midStepItem {
        display: flex;
        gap: 12px;
        margin-bottom: 12px;
        align-items: flex-start;
    }
    .midStepNum {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        border-radius: 99px;
        background: #9333ea;
        color: #ffffff;
        font-weight: 800;
        font-size: 12px;
        flex-shrink: 0;
    }
    .midStepText {
        font-size: 13.5px;
        color: #334155;
        line-height: 1.5;
    }

    .midGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .midGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="midCalcWrap">
    <div class="midCalcHeader">
        <div class="midCalcBadge"><i class="fas fa-crosshairs"></i> 2D, 3D &amp; Missing Endpoint Coordinate Solver</div>
        <h1 class="midCalcTitle">Midpoint Calculator</h1>
        <p class="midCalcSub">Find the exact midpoint of a line segment in 2D or 3D space, solve for a missing endpoint, or calculate internal partition section points.</p>
    </div>

    <div class="midCalcCard">
        <!-- Tabs -->
        <div class="midTabs">
            <button type="button" class="midTabBtn active" id="tabMid2D"><i class="fas fa-chart-line"></i> 2D Midpoint</button>
            <button type="button" class="midTabBtn" id="tabMidMissing"><i class="fas fa-arrow-right-to-bracket"></i> Find Missing Endpoint</button>
            <button type="button" class="midTabBtn" id="tabMid3D"><i class="fas fa-cube"></i> 3D Midpoint</button>
            <button type="button" class="midTabBtn" id="tabMidSection"><i class="fas fa-divide"></i> Section Formula (m:n)</button>
        </div>

        <!-- 2D Inputs -->
        <div class="midFormGrid" id="gridMid2D">
            <div class="midField">
                <label for="x1_2d">Point 1 (x₁):</label>
                <input type="number" id="x1_2d" class="midInput" value="-2" step="any">
            </div>
            <div class="midField">
                <label for="y1_2d">Point 1 (y₁):</label>
                <input type="number" id="y1_2d" class="midInput" value="3" step="any">
            </div>
            <div class="midField">
                <label for="x2_2d">Point 2 (x₂):</label>
                <input type="number" id="x2_2d" class="midInput" value="4" step="any">
            </div>
            <div class="midField">
                <label for="y2_2d">Point 2 (y₂):</label>
                <input type="number" id="y2_2d" class="midInput" value="7" step="any">
            </div>
        </div>

        <!-- Missing Endpoint Inputs -->
        <div class="midFormGrid" id="gridMidMissing" style="display: none;">
            <div class="midField">
                <label for="endX">Known Endpoint (x₁):</label>
                <input type="number" id="endX" class="midInput" value="2" step="any">
            </div>
            <div class="midField">
                <label for="endY">Known Endpoint (y₁):</label>
                <input type="number" id="endY" class="midInput" value="5" step="any">
            </div>
            <div class="midField">
                <label for="midX">Given Midpoint (M_x):</label>
                <input type="number" id="midX" class="midInput" value="6" step="any">
            </div>
            <div class="midField">
                <label for="midY">Given Midpoint (M_y):</label>
                <input type="number" id="midY" class="midInput" value="8" step="any">
            </div>
        </div>

        <!-- 3D Inputs -->
        <div class="midFormGrid" id="gridMid3D" style="display: none;">
            <div class="midField">
                <label for="x1_3d">Point 1 (x₁):</label>
                <input type="number" id="x1_3d" class="midInput" value="1" step="any">
            </div>
            <div class="midField">
                <label for="y1_3d">Point 1 (y₁):</label>
                <input type="number" id="y1_3d" class="midInput" value="2" step="any">
            </div>
            <div class="midField">
                <label for="z1_3d">Point 1 (z₁):</label>
                <input type="number" id="z1_3d" class="midInput" value="3" step="any">
            </div>
            <div class="midField">
                <label for="x2_3d">Point 2 (x₂):</label>
                <input type="number" id="x2_3d" class="midInput" value="5" step="any">
            </div>
            <div class="midField">
                <label for="y2_3d">Point 2 (y₂):</label>
                <input type="number" id="y2_3d" class="midInput" value="8" step="any">
            </div>
            <div class="midField">
                <label for="z2_3d">Point 2 (z₂):</label>
                <input type="number" id="z2_3d" class="midInput" value="11" step="any">
            </div>
        </div>

        <!-- Section Formula Inputs -->
        <div class="midFormGrid" id="gridMidSection" style="display: none;">
            <div class="midField">
                <label for="sec_x1">Point 1 (x₁):</label>
                <input type="number" id="sec_x1" class="midInput" value="2" step="any">
            </div>
            <div class="midField">
                <label for="sec_y1">Point 1 (y₁):</label>
                <input type="number" id="sec_y1" class="midInput" value="3" step="any">
            </div>
            <div class="midField">
                <label for="sec_x2">Point 2 (x₂):</label>
                <input type="number" id="sec_x2" class="midInput" value="8" step="any">
            </div>
            <div class="midField">
                <label for="sec_y2">Point 2 (y₂):</label>
                <input type="number" id="sec_y2" class="midInput" value="6" step="any">
            </div>
            <div class="midField">
                <label for="sec_m">Ratio (m):</label>
                <input type="number" id="sec_m" class="midInput" value="1" min="0.01" step="any">
            </div>
            <div class="midField">
                <label for="sec_n">Ratio (n):</label>
                <input type="number" id="sec_n" class="midInput" value="2" min="0.01" step="any">
            </div>
        </div>

        <!-- Hero Result Card -->
        <div class="midHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroMidLbl">Calculated Midpoint (M)</div>
            <div class="resMidBig" id="resMidBig">M = (1.00, 5.00)</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resMidSummary">M = ((-2 + 4)/2, (3 + 7)/2) = (1.00, 5.00)</div>
        </div>

        <!-- Metrics Grid -->
        <div class="midStatsGrid">
            <div class="midStatBox">
                <div class="midStatLbl" id="stMidLbl1">X-Coordinate</div>
                <div class="midStatVal" id="stMidVal1" style="color: #9333ea;">1.0000</div>
            </div>
            <div class="midStatBox">
                <div class="midStatLbl" id="stMidLbl2">Y-Coordinate</div>
                <div class="midStatVal" id="stMidVal2" style="color: #0284c7;">5.0000</div>
            </div>
            <div class="midStatBox">
                <div class="midStatLbl" id="stMidLbl3">Segment Length (d)</div>
                <div class="midStatVal" id="stMidVal3" style="color: #059669;">7.2111</div>
            </div>
            <div class="midStatBox">
                <div class="midStatLbl" id="stMidLbl4">Line Slope (m)</div>
                <div class="midStatVal" id="stMidVal4" style="color: #ea580c;">0.6667</div>
            </div>
        </div>

        <!-- Step-by-Step Box -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-list-check" style="color: #9333ea;"></i> Step-by-Step Coordinate Breakdown:</div>
        <div class="midStepBox" id="midStepContainer">
            <!-- Populated dynamically -->
        </div>

        <!-- Guide Box -->
        <div class="midGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #9333ea;"></i> Midpoint &amp; Section Formulas</h4>
            <ul class="midGuideList">
                <li><strong>2D Midpoint Formula:</strong> $M = \left(\frac{x_1 + x_2}{2}, \frac{y_1 + y_2}{2}\right)$.</li>
                <li><strong>Missing Endpoint Formula:</strong> Given $A(x_1, y_1)$ and $M(M_x, M_y)$, the other endpoint is $B(2M_x - x_1, 2M_y - y_1)$.</li>
                <li><strong>3D Midpoint:</strong> $M = \left(\frac{x_1 + x_2}{2}, \frac{y_1 + y_2}{2}, \frac{z_1 + z_2}{2}\right)$.</li>
                <li><strong>Internal Section Formula ($m:n$):</strong> $P = \left(\frac{m x_2 + n x_1}{m + n}, \frac{m y_2 + n y_1}{m + n}\right)$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabMid2D = document.getElementById('tabMid2D');
    const tabMidMissing = document.getElementById('tabMidMissing');
    const tabMid3D = document.getElementById('tabMid3D');
    const tabMidSection = document.getElementById('tabMidSection');

    const gridMid2D = document.getElementById('gridMid2D');
    const gridMidMissing = document.getElementById('gridMidMissing');
    const gridMid3D = document.getElementById('gridMid3D');
    const gridMidSection = document.getElementById('gridMidSection');

    const heroMidLbl = document.getElementById('heroMidLbl');
    const resMidBig = document.getElementById('resMidBig');
    const resMidSummary = document.getElementById('resMidSummary');

    const stMidLbl1 = document.getElementById('stMidLbl1');
    const stMidVal1 = document.getElementById('stMidVal1');
    const stMidLbl2 = document.getElementById('stMidLbl2');
    const stMidVal2 = document.getElementById('stMidVal2');
    const stMidLbl3 = document.getElementById('stMidLbl3');
    const stMidVal3 = document.getElementById('stMidVal3');
    const stMidLbl4 = document.getElementById('stMidLbl4');
    const stMidVal4 = document.getElementById('stMidVal4');

    const midStepContainer = document.getElementById('midStepContainer');

    let mode = '2d'; // '2d', 'missing', '3d', 'section'

    function setTab(m) {
        mode = m;
        [tabMid2D, tabMidMissing, tabMid3D, tabMidSection].forEach(t => t.classList.remove('active'));
        [gridMid2D, gridMidMissing, gridMid3D, gridMidSection].forEach(g => g.style.display = 'none');

        if (m === '2d') {
            tabMid2D.classList.add('active');
            gridMid2D.style.display = 'grid';
            heroMidLbl.textContent = 'Calculated 2D Midpoint (M)';
        } else if (m === 'missing') {
            tabMidMissing.classList.add('active');
            gridMidMissing.style.display = 'grid';
            heroMidLbl.textContent = 'Solved Missing Endpoint (B)';
        } else if (m === '3d') {
            tabMid3D.classList.add('active');
            gridMid3D.style.display = 'grid';
            heroMidLbl.textContent = 'Calculated 3D Midpoint (M)';
        } else if (m === 'section') {
            tabMidSection.classList.add('active');
            gridMidSection.style.display = 'grid';
            heroMidLbl.textContent = 'Section Point (P) at Ratio m:n';
        }
        calculate();
    }

    tabMid2D.onclick = () => setTab('2d');
    tabMidMissing.onclick = () => setTab('missing');
    tabMid3D.onclick = () => setTab('3d');
    tabMidSection.onclick = () => setTab('section');

    function addStep(num, text) {
        const div = document.createElement('div');
        div.className = 'midStepItem';
        div.innerHTML = `
            <div class="midStepNum">${num}</div>
            <div class="midStepText">${text}</div>
        `;
        midStepContainer.appendChild(div);
    }

    function calculate() {
        midStepContainer.innerHTML = '';

        if (mode === '2d') {
            const x1 = parseFloat(document.getElementById('x1_2d').value) || 0;
            const y1 = parseFloat(document.getElementById('y1_2d').value) || 0;
            const x2 = parseFloat(document.getElementById('x2_2d').value) || 0;
            const y2 = parseFloat(document.getElementById('y2_2d').value) || 0;

            const mx = (x1 + x2) / 2;
            const my = (y1 + y2) / 2;

            const dx = x2 - x1;
            const dy = y2 - y1;
            const dist = Math.sqrt(dx * dx + dy * dy);
            const slope = dx !== 0 ? (dy / dx) : Infinity;

            resMidBig.textContent = `M = (${mx.toFixed(2)}, ${my.toFixed(2)})`;
            resMidSummary.textContent = `M = ((${x1} + ${x2})/2, (${y1} + ${y2})/2) = (${mx.toFixed(4)}, ${my.toFixed(4)})`;

            stMidLbl1.textContent = 'Midpoint X';
            stMidVal1.textContent = mx.toFixed(4);

            stMidLbl2.textContent = 'Midpoint Y';
            stMidVal2.textContent = my.toFixed(4);

            stMidLbl3.textContent = 'Total Length (d)';
            stMidVal3.textContent = dist.toFixed(4);

            stMidLbl4.textContent = 'Slope (m)';
            stMidVal4.textContent = Number.isFinite(slope) ? slope.toFixed(4) : 'Undefined';

            addStep(1, `Average x-coordinates: <strong>M_x = (${x1} + ${x2}) / 2 = ${(x1+x2).toFixed(2)} / 2 = ${mx.toFixed(4)}</strong>`);
            addStep(2, `Average y-coordinates: <strong>M_y = (${y1} + ${y2}) / 2 = ${(y1+y2).toFixed(2)} / 2 = ${my.toFixed(4)}</strong>`);
            addStep(3, `Combine components into coordinate pair: <strong>M = (${mx.toFixed(4)}, ${my.toFixed(4)})</strong>`);
        } else if (mode === 'missing') {
            const x1 = parseFloat(document.getElementById('endX').value) || 0;
            const y1 = parseFloat(document.getElementById('endY').value) || 0;
            const mx = parseFloat(document.getElementById('midX').value) || 0;
            const my = parseFloat(document.getElementById('midY').value) || 0;

            const x2 = 2 * mx - x1;
            const y2 = 2 * my - y1;

            const dx = x2 - x1;
            const dy = y2 - y1;
            const dist = Math.sqrt(dx * dx + dy * dy);

            resMidBig.textContent = `B = (${x2.toFixed(2)}, ${y2.toFixed(2)})`;
            resMidSummary.textContent = `B = (2(${mx}) - ${x1}, 2(${my}) - ${y1}) = (${x2.toFixed(4)}, ${y2.toFixed(4)})`;

            stMidLbl1.textContent = 'Missing X₂';
            stMidVal1.textContent = x2.toFixed(4);

            stMidLbl2.textContent = 'Missing Y₂';
            stMidVal2.textContent = y2.toFixed(4);

            stMidLbl3.textContent = 'Segment Length (AB)';
            stMidVal3.textContent = dist.toFixed(4);

            stMidLbl4.textContent = 'Half Length (AM)';
            stMidVal4.textContent = (dist / 2).toFixed(4);

            addStep(1, `Rearrange midpoint formula for x₂: <strong>x₂ = 2M_x - x₁ = 2(${mx}) - (${x1}) = ${(2*mx).toFixed(2)} - ${x1} = ${x2.toFixed(4)}</strong>`);
            addStep(2, `Rearrange midpoint formula for y₂: <strong>y₂ = 2M_y - y₁ = 2(${my}) - (${y1}) = ${(2*my).toFixed(2)} - ${y1} = ${y2.toFixed(4)}</strong>`);
            addStep(3, `Missing endpoint coordinate: <strong>B = (${x2.toFixed(4)}, ${y2.toFixed(4)})</strong>`);
        } else if (mode === '3d') {
            const x1 = parseFloat(document.getElementById('x1_3d').value) || 0;
            const y1 = parseFloat(document.getElementById('y1_3d').value) || 0;
            const z1 = parseFloat(document.getElementById('z1_3d').value) || 0;
            const x2 = parseFloat(document.getElementById('x2_3d').value) || 0;
            const y2 = parseFloat(document.getElementById('y2_3d').value) || 0;
            const z2 = parseFloat(document.getElementById('z2_3d').value) || 0;

            const mx = (x1 + x2) / 2;
            const my = (y1 + y2) / 2;
            const mz = (z1 + z2) / 2;

            const dx = x2 - x1;
            const dy = y2 - y1;
            const dz = z2 - z1;
            const dist = Math.sqrt(dx * dx + dy * dy + dz * dz);

            resMidBig.textContent = `M = (${mx.toFixed(2)}, ${my.toFixed(2)}, ${mz.toFixed(2)})`;
            resMidSummary.textContent = `3D Midpoint = (${mx.toFixed(4)}, ${my.toFixed(4)}, ${mz.toFixed(4)})`;

            stMidLbl1.textContent = 'Midpoint X';
            stMidVal1.textContent = mx.toFixed(4);

            stMidLbl2.textContent = 'Midpoint Y';
            stMidVal2.textContent = my.toFixed(4);

            stMidLbl3.textContent = 'Midpoint Z';
            stMidVal3.textContent = mz.toFixed(4);

            stMidLbl4.textContent = '3D Distance (d)';
            stMidVal4.textContent = dist.toFixed(4);

            addStep(1, `Compute <strong>M_x = (${x1} + ${x2}) / 2 = ${mx.toFixed(4)}</strong>`);
            addStep(2, `Compute <strong>M_y = (${y1} + ${y2}) / 2 = ${my.toFixed(4)}</strong>`);
            addStep(3, `Compute <strong>M_z = (${z1} + ${z2}) / 2 = ${mz.toFixed(4)}</strong>`);
        } else if (mode === 'section') {
            const x1 = parseFloat(document.getElementById('sec_x1').value) || 0;
            const y1 = parseFloat(document.getElementById('sec_y1').value) || 0;
            const x2 = parseFloat(document.getElementById('sec_x2').value) || 0;
            const y2 = parseFloat(document.getElementById('sec_y2').value) || 0;
            const m = parseFloat(document.getElementById('sec_m').value) || 1;
            const n = parseFloat(document.getElementById('sec_n').value) || 1;

            const sum = m + n;
            const px = (m * x2 + n * x1) / sum;
            const py = (m * y2 + n * y1) / sum;

            resMidBig.textContent = `P = (${px.toFixed(2)}, ${py.toFixed(2)})`;
            resMidSummary.textContent = `P partitions segment in ratio ${m}:${n} \u2022 P = (${px.toFixed(4)}, ${py.toFixed(4)})`;

            stMidLbl1.textContent = 'Point P_x';
            stMidVal1.textContent = px.toFixed(4);

            stMidLbl2.textContent = 'Point P_y';
            stMidVal2.textContent = py.toFixed(4);

            stMidLbl3.textContent = 'Ratio (m:n)';
            stMidVal3.textContent = `${m} : ${n}`;

            stMidLbl4.textContent = 'Fractional Distance';
            stMidVal4.textContent = `${((m / sum) * 100).toFixed(1)}% of AB`;

            addStep(1, `Sum ratio components: <strong>m + n = ${m} + ${n} = ${sum}</strong>`);
            addStep(2, `Apply x section formula: <strong>P_x = (${m}&times;${x2} + ${n}&times;${x1}) / ${sum} = ${(m*x2 + n*x1).toFixed(2)} / ${sum} = ${px.toFixed(4)}</strong>`);
            addStep(3, `Apply y section formula: <strong>P_y = (${m}&times;${y2} + ${n}&times;${y1}) / ${sum} = ${(m*y2 + n*y1).toFixed(2)} / ${sum} = ${py.toFixed(4)}</strong>`);
        }
    }

    document.querySelectorAll('.midInput').forEach(inp => inp.addEventListener('input', calculate));

    calculate();
});
</script>
@endsection
