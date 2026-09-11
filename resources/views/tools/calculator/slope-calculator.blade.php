@extends('layouts.app', ['title' => 'Slope Calculator - Find Slope (m), Line Equations & Angle', 'platforms' => $platforms])

@section('content')
<style>
    .slopeCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .slopeCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .slopeCalcBadge {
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
    .slopeCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .slopeCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .slopeCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .slopeTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .slopeTabBtn {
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
    .slopeTabBtn.active {
        background: #e0f2fe;
        color: #0284c7;
    }

    .slopeFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .slopeField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .slopeField label {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .slopeInput {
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
    .slopeInput:focus {
        outline: none;
        border-color: #0284c7;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.12);
    }

    /* Hero Result Card */
    .slopeHeroCard {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border-radius: 16px;
        padding: 24px;
        color: #ffffff;
        text-align: center;
        margin-bottom: 24px;
    }
    .resSlopeBig {
        font-size: 38px;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: #38bdf8;
        margin: 6px 0;
        word-break: break-word;
    }

    /* Stats Grid */
    .slopeStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .slopeStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
    }
    .slopeStatLbl {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 4px;
    }
    .slopeStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        word-break: break-word;
    }

    /* Canvas / Graph Visualizer */
    .slopeGraphBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 18px;
        margin-bottom: 24px;
        text-align: center;
    }
    .slopeCanvas {
        max-width: 100%;
        height: auto;
        border-radius: 8px;
        background: #fafafa;
        border: 1px solid #f1f5f9;
    }

    /* Step-by-Step Box */
    .slopeStepsBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
    }
    .slopeStepsTitle {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .slopeStepItem {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 12px;
    }
    .slopeStepItem:last-child {
        margin-bottom: 0;
    }
    .slopeStepNum {
        display: inline-flex;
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
    .slopeStepText {
        font-size: 13.5px;
        color: #334155;
        line-height: 1.5;
    }

    .slopeGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .slopeGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="slopeCalcWrap">
    <div class="slopeCalcHeader">
        <div class="slopeCalcBadge"><i class="fas fa-chart-line"></i> Coordinate Geometry &amp; Linear Equation Engine</div>
        <h1 class="slopeCalcTitle">Slope Calculator</h1>
        <p class="slopeCalcSub">Calculate the slope (\(m\)), rise over run, inclination angle, percentage grade, line equations, and perpendicular/parallel slope values with an interactive Cartesian graph.</p>
    </div>

    <div class="slopeCalcCard">
        <!-- Tabs -->
        <div class="slopeTabs">
            <button type="button" class="slopeTabBtn active" id="tabTwoPoints"><i class="fas fa-map-pin"></i> Two Points (x₁, y₁) &amp; (x₂, y₂)</button>
            <button type="button" class="slopeTabBtn" id="tabPointSlope"><i class="fas fa-crosshairs"></i> Point &amp; Slope (x₁, y₁, m)</button>
            <button type="button" class="slopeTabBtn" id="tabStandardForm"><i class="fas fa-equals"></i> Line Equation (Ax + By = C)</button>
        </div>

        <!-- Mode 1: Two Points -->
        <div class="slopeFormGrid" id="gridTwoPoints">
            <div class="slopeField">
                <label for="x1">Point 1 (x₁):</label>
                <input type="number" id="x1" class="slopeInput" value="2" step="any">
            </div>
            <div class="slopeField">
                <label for="y1">Point 1 (y₁):</label>
                <input type="number" id="y1" class="slopeInput" value="3" step="any">
            </div>
            <div class="slopeField">
                <label for="x2">Point 2 (x₂):</label>
                <input type="number" id="x2" class="slopeInput" value="6" step="any">
            </div>
            <div class="slopeField">
                <label for="y2">Point 2 (y₂):</label>
                <input type="number" id="y2" class="slopeInput" value="9" step="any">
            </div>
        </div>

        <!-- Mode 2: Point & Slope -->
        <div class="slopeFormGrid" id="gridPointSlope" style="display: none;">
            <div class="slopeField">
                <label for="ps_x1">Given Point (x₁):</label>
                <input type="number" id="ps_x1" class="slopeInput" value="2" step="any">
            </div>
            <div class="slopeField">
                <label for="ps_y1">Given Point (y₁):</label>
                <input type="number" id="ps_y1" class="slopeInput" value="5" step="any">
            </div>
            <div class="slopeField">
                <label for="ps_m">Slope (m):</label>
                <input type="number" id="ps_m" class="slopeInput" value="1.5" step="any">
            </div>
        </div>

        <!-- Mode 3: Standard Form Ax + By = C -->
        <div class="slopeFormGrid" id="gridStandardForm" style="display: none;">
            <div class="slopeField">
                <label for="eq_A">Coefficient A (x):</label>
                <input type="number" id="eq_A" class="slopeInput" value="3" step="any">
            </div>
            <div class="slopeField">
                <label for="eq_B">Coefficient B (y):</label>
                <input type="number" id="eq_B" class="slopeInput" value="-2" step="any">
            </div>
            <div class="slopeField">
                <label for="eq_C">Constant C:</label>
                <input type="number" id="eq_C" class="slopeInput" value="6" step="any">
            </div>
        </div>

        <!-- Hero Result Card -->
        <div class="slopeHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroSlopeLbl">Calculated Slope (m)</div>
            <div class="resSlopeBig" id="resSlopeBig">m = 1.5</div>
            <div style="font-size: 13.5px; color: #cbd5e1;" id="resSlopeSummary">Rise / Run = Δy / Δx = 6 / 4 = 1.5 &bull; Increasing Line</div>
        </div>

        <!-- Metrics Grid -->
        <div class="slopeStatsGrid">
            <div class="slopeStatBox">
                <div class="slopeStatLbl">Slope-Intercept Form</div>
                <div class="slopeStatVal" id="stSlopeInt" style="color: #0284c7;">y = 1.5x</div>
            </div>
            <div class="slopeStatBox">
                <div class="slopeStatLbl">Standard Form</div>
                <div class="slopeStatVal" id="stStandardEq" style="color: #059669;">3x - 2y = 0</div>
            </div>
            <div class="slopeStatBox">
                <div class="slopeStatLbl">Angle of Inclination (θ)</div>
                <div class="slopeStatVal" id="stAngle" style="color: #ea580c;">56.31° (0.9828 rad)</div>
            </div>
            <div class="slopeStatBox">
                <div class="slopeStatLbl">Percentage Grade</div>
                <div class="slopeStatVal" id="stGrade" style="color: #9333ea;">150.00%</div>
            </div>
            <div class="slopeStatBox">
                <div class="slopeStatLbl">X-Intercept &amp; Y-Intercept</div>
                <div class="slopeStatVal" id="stIntercepts" style="color: #0f172a;">(0, 0) &amp; (0, 0)</div>
            </div>
            <div class="slopeStatBox">
                <div class="slopeStatLbl">Perpendicular Slope (m⊥)</div>
                <div class="slopeStatVal" id="stPerpSlope" style="color: #dc2626;">-0.6667 (-2/3)</div>
            </div>
            <div class="slopeStatBox">
                <div class="slopeStatLbl">Distance (d) Between Points</div>
                <div class="slopeStatVal" id="stDistance" style="color: #0284c7;">7.2111</div>
            </div>
            <div class="slopeStatBox">
                <div class="slopeStatLbl">Line Direction &amp; Type</div>
                <div class="slopeStatVal" id="stLineType" style="color: #10b981;">Increasing (Positive Slope)</div>
            </div>
        </div>

        <!-- Cartesian Coordinate Visualizer -->
        <div class="slopeGraphBox">
            <div style="font-size: 13px; font-weight: 700; color: #475569; margin-bottom: 10px; display: flex; align-items: center; justify-content: center; gap: 6px;">
                <i class="fas fa-chart-area"></i> Visual Cartesian Coordinate Plot
            </div>
            <canvas id="slopeCanvas" class="slopeCanvas" width="560" height="340"></canvas>
        </div>

        <!-- Step-by-Step Breakdown -->
        <div class="slopeStepsBox">
            <div class="slopeStepsTitle"><i class="fas fa-list-ol"></i> Step-by-Step Mathematical Derivation</div>
            <div id="slopeStepsList"></div>
        </div>

        <!-- Educational Reference Guide -->
        <div class="slopeGuideBox">
            <h2 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0 0 10px;"><i class="fas fa-book-open"></i> Slope &amp; Line Formula Reference</h2>
            <ul class="slopeGuideList">
                <li><strong>Slope Formula (\(m\)):</strong> \(m = \frac{\Delta y}{\Delta x} = \frac{y_2 - y_1}{x_2 - x_1}\). Measures steepness and direction.</li>
                <li><strong>Slope-Intercept Form:</strong> \(y = mx + b\), where \(m\) is the slope and \(b\) is the y-intercept \((0, b)\).</li>
                <li><strong>Point-Slope Form:</strong> \(y - y_1 = m(x - x_1)\). Easily written when one point and the slope are known.</li>
                <li><strong>Standard Form:</strong> \(Ax + By = C\), where \(A, B, C\) are integers and \(A \ge 0\). Slope \(m = -\frac{A}{B}\).</li>
                <li><strong>Angle of Inclination (\(\theta\)):</strong> \(\theta = \arctan(m)\). Angle measured counterclockwise from the positive x-axis.</li>
                <li><strong>Perpendicular Line Slope:</strong> The negative reciprocal \(m_\perp = -\frac{1}{m}\) (for non-zero, non-vertical slopes).</li>
                <li><strong>Special Cases:</strong> Horizontal lines have slope \(m = 0\) (\(\Delta y = 0\)). Vertical lines have an <em>undefined slope</em> (\(\Delta x = 0\)).</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let currentMode = 'twopoints';

    const tabTwoPoints = document.getElementById('tabTwoPoints');
    const tabPointSlope = document.getElementById('tabPointSlope');
    const tabStandardForm = document.getElementById('tabStandardForm');

    const gridTwoPoints = document.getElementById('gridTwoPoints');
    const gridPointSlope = document.getElementById('gridPointSlope');
    const gridStandardForm = document.getElementById('gridStandardForm');

    // Two points inputs
    const x1El = document.getElementById('x1');
    const y1El = document.getElementById('y1');
    const x2El = document.getElementById('x2');
    const y2El = document.getElementById('y2');

    // Point-slope inputs
    const psX1El = document.getElementById('ps_x1');
    const psY1El = document.getElementById('ps_y1');
    const psMEl = document.getElementById('ps_m');

    // Standard form inputs
    const eqAEl = document.getElementById('eq_A');
    const eqBEl = document.getElementById('eq_B');
    const eqCEl = document.getElementById('eq_C');

    // Output elements
    const heroSlopeLbl = document.getElementById('heroSlopeLbl');
    const resSlopeBig = document.getElementById('resSlopeBig');
    const resSlopeSummary = document.getElementById('resSlopeSummary');

    const stSlopeInt = document.getElementById('stSlopeInt');
    const stStandardEq = document.getElementById('stStandardEq');
    const stAngle = document.getElementById('stAngle');
    const stGrade = document.getElementById('stGrade');
    const stIntercepts = document.getElementById('stIntercepts');
    const stPerpSlope = document.getElementById('stPerpSlope');
    const stDistance = document.getElementById('stDistance');
    const stLineType = document.getElementById('stLineType');
    const slopeStepsList = document.getElementById('slopeStepsList');
    const canvas = document.getElementById('slopeCanvas');
    const ctx = canvas.getContext('2d');

    function setMode(mode) {
        currentMode = mode;
        [tabTwoPoints, tabPointSlope, tabStandardForm].forEach(t => t.classList.remove('active'));
        gridTwoPoints.style.display = 'none';
        gridPointSlope.style.display = 'none';
        gridStandardForm.style.display = 'none';

        if (mode === 'twopoints') {
            tabTwoPoints.classList.add('active');
            gridTwoPoints.style.display = 'grid';
        } else if (mode === 'pointslope') {
            tabPointSlope.classList.add('active');
            gridPointSlope.style.display = 'grid';
        } else if (mode === 'standard') {
            tabStandardForm.classList.add('active');
            gridStandardForm.style.display = 'grid';
        }
        calculate();
    }

    tabTwoPoints.addEventListener('click', () => setMode('twopoints'));
    tabPointSlope.addEventListener('click', () => setMode('pointslope'));
    tabStandardForm.addEventListener('click', () => setMode('standard'));

    function gcd(a, b) {
        a = Math.abs(Math.round(a));
        b = Math.abs(Math.round(b));
        while (b) {
            const t = b;
            b = a % b;
            a = t;
        }
        return a;
    }

    function toFraction(val, maxDenom = 1000) {
        if (!isFinite(val)) return 'Undefined';
        if (Math.abs(val - Math.round(val)) < 1e-6) return `${Math.round(val)}`;
        const sign = val < 0 ? '-' : '';
        val = Math.abs(val);

        let bestNum = 1, bestDen = 1, bestErr = Math.abs(val - 1);
        for (let den = 1; den <= maxDenom; den++) {
            const num = Math.round(val * den);
            const err = Math.abs(val - (num / den));
            if (err < bestErr) {
                bestNum = num;
                bestDen = den;
                bestErr = err;
                if (err < 1e-6) break;
            }
        }
        const g = gcd(bestNum, bestDen);
        return `${sign}${bestNum / g}/${bestDen / g}`;
    }

    function formatNumber(num, decimals = 4) {
        if (!isFinite(num)) return 'Undefined';
        const fixed = num.toFixed(decimals);
        return fixed.replace(/\.?0+$/, '');
    }

    function addStep(num, text) {
        const item = document.createElement('div');
        item.className = 'slopeStepItem';
        item.innerHTML = `<span class="slopeStepNum">${num}</span><div class="slopeStepText">${text}</div>`;
        slopeStepsList.appendChild(item);
    }

    function drawGraph(p1, p2, isVertical, isHorizontal, m, b) {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        const w = canvas.width;
        const h = canvas.height;

        // Determine coordinate bounding window
        let minX = Math.min(p1.x, p2.x);
        let maxX = Math.max(p1.x, p2.x);
        let minY = Math.min(p1.y, p2.y);
        let maxY = Math.max(p1.y, p2.y);

        // Expand bounds to ensure 0 is in view and buffer exists
        minX = Math.min(minX, -2) - 2;
        maxX = Math.max(maxX, 2) + 2;
        minY = Math.min(minY, -2) - 2;
        maxY = Math.max(maxY, 2) + 2;

        const rangeX = maxX - minX;
        const rangeY = maxY - minY;

        function toScreenX(x) {
            return ((x - minX) / rangeX) * (w - 60) + 30;
        }
        function toScreenY(y) {
            return h - (((y - minY) / rangeY) * (h - 60) + 30);
        }

        // Draw Grid
        ctx.strokeStyle = '#f1f5f9';
        ctx.lineWidth = 1;
        const stepX = Math.max(1, Math.round(rangeX / 10));
        for (let x = Math.floor(minX); x <= Math.ceil(maxX); x += stepX) {
            const sx = toScreenX(x);
            ctx.beginPath();
            ctx.moveTo(sx, 0);
            ctx.lineTo(sx, h);
            ctx.stroke();
        }
        const stepY = Math.max(1, Math.round(rangeY / 8));
        for (let y = Math.floor(minY); y <= Math.ceil(maxY); y += stepY) {
            const sy = toScreenY(y);
            ctx.beginPath();
            ctx.moveTo(0, sy);
            ctx.lineTo(w, sy);
            ctx.stroke();
        }

        // Draw Axes
        const originX = toScreenX(0);
        const originY = toScreenY(0);

        ctx.strokeStyle = '#cbd5e1';
        ctx.lineWidth = 1.5;
        // X-Axis
        if (originY >= 0 && originY <= h) {
            ctx.beginPath();
            ctx.moveTo(0, originY);
            ctx.lineTo(w, originY);
            ctx.stroke();
        }
        // Y-Axis
        if (originX >= 0 && originX <= w) {
            ctx.beginPath();
            ctx.moveTo(originX, 0);
            ctx.lineTo(originX, h);
            ctx.stroke();
        }

        // Draw Line
        ctx.strokeStyle = '#0284c7';
        ctx.lineWidth = 2.5;
        ctx.beginPath();
        if (isVertical) {
            const sx = toScreenX(p1.x);
            ctx.moveTo(sx, 0);
            ctx.lineTo(sx, h);
        } else {
            const startY = m * minX + b;
            const endY = m * maxX + b;
            ctx.moveTo(toScreenX(minX), toScreenY(startY));
            ctx.lineTo(toScreenX(maxX), toScreenY(endY));
        }
        ctx.stroke();

        // Draw Rise and Run Triangle if not vertical/horizontal
        if (!isVertical && !isHorizontal) {
            ctx.strokeStyle = '#f59e0b';
            ctx.setLineDash([4, 4]);
            ctx.lineWidth = 1.5;
            ctx.beginPath();
            ctx.moveTo(toScreenX(p1.x), toScreenY(p1.y));
            ctx.lineTo(toScreenX(p2.x), toScreenY(p1.y)); // Run
            ctx.lineTo(toScreenX(p2.x), toScreenY(p2.y)); // Rise
            ctx.stroke();
            ctx.setLineDash([]);
        }

        // Draw Points
        [p1, p2].forEach((pt, idx) => {
            const sx = toScreenX(pt.x);
            const sy = toScreenY(pt.y);
            ctx.fillStyle = idx === 0 ? '#0284c7' : '#059669';
            ctx.beginPath();
            ctx.arc(sx, sy, 5, 0, 2 * Math.PI);
            ctx.fill();
            ctx.strokeStyle = '#ffffff';
            ctx.lineWidth = 2;
            ctx.stroke();

            // Label
            ctx.fillStyle = '#0f172a';
            ctx.font = 'bold 11px Inter, sans-serif';
            ctx.fillText(`P${idx + 1} (${formatNumber(pt.x, 2)}, ${formatNumber(pt.y, 2)})`, sx + 8, sy - 8);
        });
    }

    function calculate() {
        slopeStepsList.innerHTML = '';

        let x1, y1, x2, y2, m, b;
        let isVertical = false;
        let isHorizontal = false;

        if (currentMode === 'twopoints') {
            x1 = parseFloat(x1El.value);
            y1 = parseFloat(y1El.value);
            x2 = parseFloat(x2El.value);
            y2 = parseFloat(y2El.value);

            if (isNaN(x1) || isNaN(y1) || isNaN(x2) || isNaN(y2)) return;

            if (Math.abs(x1 - x2) < 1e-9 && Math.abs(y1 - y2) < 1e-9) {
                heroSlopeLbl.textContent = 'Indeterminate';
                resSlopeBig.textContent = 'Same Points';
                resSlopeSummary.textContent = 'Points (x₁, y₁) and (x₂, y₂) must be distinct to define a unique straight line.';
                return;
            }

            const deltaX = x2 - x1;
            const deltaY = y2 - y1;

            if (Math.abs(deltaX) < 1e-9) {
                isVertical = true;
                m = Infinity;
            } else {
                m = deltaY / deltaX;
                if (Math.abs(m) < 1e-9) isHorizontal = true;
                b = y1 - (m * x1);
            }

            // Steps
            addStep(1, `Given points: <strong>P₁ = (${x1}, ${y1})</strong> and <strong>P₂ = (${x2}, ${y2})</strong>.`);
            addStep(2, `Compute change in coordinates (Rise &amp; Run):<br>
                <strong>Δy (Rise)</strong> = y₂ - y₁ = ${y2} - (${y1}) = <strong>${formatNumber(deltaY)}</strong><br>
                <strong>Δx (Run)</strong> = x₂ - x₁ = ${x2} - (${x1}) = <strong>${formatNumber(deltaX)}</strong>.`);

            if (isVertical) {
                addStep(3, `Since Δx = 0, division by zero occurs: <strong>m = Δy / 0 = Undefined</strong>. This line is completely vertical.`);
            } else {
                const fracStr = toFraction(m);
                addStep(3, `Compute slope: <strong>m = Δy / Δx</strong> = (${deltaY}) / (${deltaX}) = <strong>${formatNumber(m)}</strong> ${fracStr !== formatNumber(m) ? `(${fracStr})` : ''}.`);
                addStep(4, `Find y-intercept using y = mx + b &rarr; b = y₁ - mx₁ = ${y1} - (${formatNumber(m)} × ${x1}) = <strong>${formatNumber(b)}</strong>.`);
            }

        } else if (currentMode === 'pointslope') {
            x1 = parseFloat(psX1El.value);
            y1 = parseFloat(psY1El.value);
            m = parseFloat(psMEl.value);

            if (isNaN(x1) || isNaN(y1) || isNaN(m)) return;

            if (Math.abs(m) < 1e-9) isHorizontal = true;
            b = y1 - (m * x1);

            // Construct second point for graph / display
            x2 = x1 + 4;
            y2 = y1 + (m * 4);

            addStep(1, `Given point <strong>P₁ = (${x1}, ${y1})</strong> and slope <strong>m = ${m}</strong>.`);
            addStep(2, `Use Point-Slope form: <strong>y - y₁ = m(x - x₁)</strong> &rarr; y - (${y1}) = ${m}(x - (${x1})).`);
            addStep(3, `Expand to Slope-Intercept form (y = mx + b):<br>y = ${m}x - ${formatNumber(m * x1)} + ${y1} = <strong>${m}x ${b >= 0 ? '+ ' + formatNumber(b) : '- ' + formatNumber(Math.abs(b))}</strong>.`);

        } else if (currentMode === 'standard') {
            const A = parseFloat(eqAEl.value);
            const B = parseFloat(eqBEl.value);
            const C = parseFloat(eqCEl.value);

            if (isNaN(A) || isNaN(B) || isNaN(C)) return;
            if (Math.abs(A) < 1e-9 && Math.abs(B) < 1e-9) {
                resSlopeBig.textContent = 'Invalid';
                resSlopeSummary.textContent = 'Coefficients A and B cannot both be zero.';
                return;
            }

            if (Math.abs(B) < 1e-9) {
                isVertical = true;
                m = Infinity;
                x1 = C / A;
                y1 = 0;
                x2 = x1;
                y2 = 4;
            } else {
                m = -A / B;
                b = C / B;
                if (Math.abs(m) < 1e-9) isHorizontal = true;
                x1 = 0;
                y1 = b;
                x2 = 4;
                y2 = m * 4 + b;
            }

            addStep(1, `Given standard form linear equation: <strong>${A}x ${B >= 0 ? '+ ' + B : '- ' + Math.abs(B)}y = ${C}</strong>.`);
            if (isVertical) {
                addStep(2, `Since B = 0, the equation reduces to <strong>x = ${C}/${A} = ${formatNumber(x1)}</strong>, which is a vertical line with undefined slope.`);
            } else {
                addStep(2, `Rearrange to solve for y: <strong>By = -Ax + C</strong> &rarr; y = (-A/B)x + (C/B).`);
                addStep(3, `Slope <strong>m = -A / B</strong> = -(${A}) / (${B}) = <strong>${formatNumber(m)}</strong>.`);
                addStep(4, `Y-intercept <strong>b = C / B</strong> = ${C} / ${B} = <strong>${formatNumber(b)}</strong>.`);
            }
        }

        // Common derivations & display updates
        heroSlopeLbl.textContent = 'Calculated Slope (m)';

        if (isVertical) {
            resSlopeBig.textContent = 'm = Undefined';
            resSlopeSummary.textContent = `Vertical Line \u2022 Δx = 0 \u2022 Equation: x = ${formatNumber(x1)}`;
            stSlopeInt.textContent = `N/A (Vertical: x = ${formatNumber(x1)})`;
            stStandardEq.textContent = `x = ${formatNumber(x1)}`;
            stAngle.textContent = `90.00° (π/2 rad)`;
            stGrade.textContent = `Undefined (∞%)`;
            stIntercepts.textContent = `X: (${formatNumber(x1)}, 0) | Y: None`;
            stPerpSlope.textContent = `0 (Horizontal)`;
            stDistance.textContent = formatNumber(Math.abs(y2 - y1));
            stLineType.textContent = 'Vertical Line (Infinite Steepness)';
            addStep(slopeStepsList.children.length + 1, `Angle of inclination: θ = 90° (vertical). Perpendicular slope m⊥ = 0 (horizontal).`);
        } else {
            const frac = toFraction(m);
            resSlopeBig.textContent = `m = ${formatNumber(m)} ${frac !== formatNumber(m) ? '(' + frac + ')' : ''}`;

            const dirText = isHorizontal ? 'Horizontal Line (Zero Slope)' : (m > 0 ? 'Increasing (Positive Slope)' : 'Decreasing (Negative Slope)');
            resSlopeSummary.textContent = `${dirText} \u2022 y = ${formatNumber(m)}x ${b >= 0 ? '+ ' + formatNumber(b) : '- ' + formatNumber(Math.abs(b))}`;

            // Slope-Intercept string
            const bStr = Math.abs(b) < 1e-9 ? '' : (b > 0 ? ` + ${formatNumber(b)}` : ` - ${formatNumber(Math.abs(b))}`);
            const mStr = Math.abs(m) < 1e-9 ? '' : (m === 1 ? 'x' : (m === -1 ? '-x' : `${formatNumber(m)}x`));
            stSlopeInt.textContent = isHorizontal ? `y = ${formatNumber(b)}` : `y = ${mStr || '0'}${bStr}`;

            // Standard Form Ax + By = C with integer reduction
            let aInt = Math.round(m * 1000);
            let bInt = -1000;
            let cInt = Math.round(-b * 1000);
            const g = gcd(gcd(aInt, bInt), cInt);
            aInt /= g;
            bInt /= g;
            cInt /= g;
            if (aInt < 0) { aInt = -aInt; bInt = -bInt; cInt = -cInt; }
            stStandardEq.textContent = `${aInt}x ${bInt >= 0 ? '+ ' + bInt : '- ' + Math.abs(bInt)}y = ${cInt}`;

            // Angle
            let angleRad = Math.atan(m);
            let angleDeg = angleRad * (180 / Math.PI);
            if (angleDeg < 0) angleDeg += 180; // Standard inclination from positive x-axis
            stAngle.textContent = `${angleDeg.toFixed(2)}° (${angleRad.toFixed(4)} rad)`;

            // Grade %
            stGrade.textContent = `${(m * 100).toFixed(2)}%`;

            // Intercepts
            const yIntVal = `(0, ${formatNumber(b)})`;
            let xIntVal = 'None';
            if (!isHorizontal) {
                const xIntercept = -b / m;
                xIntVal = `(${formatNumber(xIntercept)}, 0)`;
            }
            stIntercepts.textContent = `X: ${xIntVal} | Y: ${yIntVal}`;

            // Perpendicular slope
            if (isHorizontal) {
                stPerpSlope.textContent = 'Undefined (Vertical)';
            } else {
                const perpM = -1 / m;
                stPerpSlope.textContent = `${formatNumber(perpM)} (${toFraction(perpM)})`;
            }

            // Distance
            const dist = Math.sqrt(Math.pow(x2 - x1, 2) + Math.pow(y2 - y1, 2));
            stDistance.textContent = formatNumber(dist);
            stLineType.textContent = dirText;

            addStep(slopeStepsList.children.length + 1, `Angle of inclination: θ = arctan(${formatNumber(m)}) = <strong>${angleDeg.toFixed(2)}°</strong>.`);
            if (!isHorizontal) {
                addStep(slopeStepsList.children.length + 1, `Perpendicular slope: <strong>m⊥ = -1 / m</strong> = -1 / (${formatNumber(m)}) = <strong>${formatNumber(-1/m)}</strong>.`);
            }
        }

        // Draw coordinate plot
        drawGraph({x: x1, y: y1}, {x: x2, y: y2}, isVertical, isHorizontal, m, b);
    }

    // Event listeners
    [x1El, y1El, x2El, y2El, psX1El, psY1El, psMEl, eqAEl, eqBEl, eqCEl].forEach(el => {
        if (el) el.addEventListener('input', calculate);
    });

    calculate();
});
</script>
@endsection
