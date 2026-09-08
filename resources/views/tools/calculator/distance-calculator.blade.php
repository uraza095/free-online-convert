@extends('layouts.app', ['title' => 'Distance Calculator - 2D, 3D Coordinates & Haversine Earth Distance', 'platforms' => $platforms])

@section('content')
<style>
    .distCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .distCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .distCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.15) 0%, rgba(37, 99, 235, 0.15) 100%);
        color: #2563eb;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .distCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .distCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .distCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .distTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .distTabBtn {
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
    .distTabBtn.active {
        background: #dbeafe;
        color: #2563eb;
    }

    /* Form Grids */
    .distFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .distField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .distField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .distInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .distInput:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
    }

    /* Hero Banner */
    .distHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resDistBig {
        font-size: 38px;
        font-weight: 900;
        color: #60a5fa;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .distStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .distStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .distStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .distStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Step-by-Step Box */
    .distStepBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .distStepItem {
        display: flex;
        gap: 12px;
        margin-bottom: 12px;
        align-items: flex-start;
    }
    .distStepNum {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        border-radius: 99px;
        background: #2563eb;
        color: #ffffff;
        font-weight: 800;
        font-size: 12px;
        flex-shrink: 0;
    }
    .distStepText {
        font-size: 13.5px;
        color: #334155;
        line-height: 1.5;
    }

    .distGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .distGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="distCalcWrap">
    <div class="distCalcHeader">
        <div class="distCalcBadge"><i class="fas fa-route"></i> Euclidean &amp; Geographic Haversine Distance Engine</div>
        <h1 class="distCalcTitle">Distance Calculator</h1>
        <p class="distCalcSub">Calculate Euclidean distance in 2D and 3D coordinate planes or find Great-Circle distance between geographic latitude/longitude coordinates.</p>
    </div>

    <div class="distCalcCard">
        <!-- Tabs -->
        <div class="distTabs">
            <button type="button" class="distTabBtn active" id="tabDist2D"><i class="fas fa-chart-line"></i> 2D Points (x, y)</button>
            <button type="button" class="distTabBtn" id="tabDist3D"><i class="fas fa-cube"></i> 3D Points (x, y, z)</button>
            <button type="button" class="distTabBtn" id="tabDistGeo"><i class="fas fa-earth-americas"></i> Lat / Long (Haversine)</button>
        </div>

        <!-- 2D Inputs -->
        <div class="distFormGrid" id="gridDist2D">
            <div class="distField">
                <label for="x1_2d">Point 1 (x₁):</label>
                <input type="number" id="x1_2d" class="distInput" value="1" step="any">
            </div>
            <div class="distField">
                <label for="y1_2d">Point 1 (y₁):</label>
                <input type="number" id="y1_2d" class="distInput" value="2" step="any">
            </div>
            <div class="distField">
                <label for="x2_2d">Point 2 (x₂):</label>
                <input type="number" id="x2_2d" class="distInput" value="4" step="any">
            </div>
            <div class="distField">
                <label for="y2_2d">Point 2 (y₂):</label>
                <input type="number" id="y2_2d" class="distInput" value="6" step="any">
            </div>
        </div>

        <!-- 3D Inputs -->
        <div class="distFormGrid" id="gridDist3D" style="display: none;">
            <div class="distField">
                <label for="x1_3d">Point 1 (x₁):</label>
                <input type="number" id="x1_3d" class="distInput" value="1" step="any">
            </div>
            <div class="distField">
                <label for="y1_3d">Point 1 (y₁):</label>
                <input type="number" id="y1_3d" class="distInput" value="2" step="any">
            </div>
            <div class="distField">
                <label for="z1_3d">Point 1 (z₁):</label>
                <input type="number" id="z1_3d" class="distInput" value="3" step="any">
            </div>
            <div class="distField">
                <label for="x2_3d">Point 2 (x₂):</label>
                <input type="number" id="x2_3d" class="distInput" value="4" step="any">
            </div>
            <div class="distField">
                <label for="y2_3d">Point 2 (y₂):</label>
                <input type="number" id="y2_3d" class="distInput" value="6" step="any">
            </div>
            <div class="distField">
                <label for="z2_3d">Point 2 (z₂):</label>
                <input type="number" id="z2_3d" class="distInput" value="8" step="any">
            </div>
        </div>

        <!-- Geo Inputs -->
        <div class="distFormGrid" id="gridDistGeo" style="display: none;">
            <div class="distField">
                <label for="lat1">Point 1 Latitude (&deg;N/S):</label>
                <input type="number" id="lat1" class="distInput" value="40.7128" step="any" min="-90" max="90">
            </div>
            <div class="distField">
                <label for="lon1">Point 1 Longitude (&deg;E/W):</label>
                <input type="number" id="lon1" class="distInput" value="-74.0060" step="any" min="-180" max="180">
            </div>
            <div class="distField">
                <label for="lat2">Point 2 Latitude (&deg;N/S):</label>
                <input type="number" id="lat2" class="distInput" value="34.0522" step="any" min="-90" max="90">
            </div>
            <div class="distField">
                <label for="lon2">Point 2 Longitude (&deg;E/W):</label>
                <input type="number" id="lon2" class="distInput" value="-118.2437" step="any" min="-180" max="180">
            </div>
        </div>

        <!-- Hero Result Card -->
        <div class="distHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroDistLbl">Straight-Line Distance</div>
            <div class="resDistBig" id="resDistBig">d = 5.0000</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resDistSummary">Distance between (1, 2) and (4, 6) = &radic;((4-1)² + (6-2)²) = &radic;25 = 5.00</div>
        </div>

        <!-- Metrics Grid -->
        <div class="distStatsGrid" id="distStatsGrid">
            <div class="distStatBox">
                <div class="distStatLbl" id="stDistLbl1">Midpoint M</div>
                <div class="distStatVal" id="stDistVal1" style="color: #2563eb;">(2.5, 4.0)</div>
            </div>
            <div class="distStatBox">
                <div class="distStatLbl" id="stDistLbl2">Slope (m)</div>
                <div class="distStatVal" id="stDistVal2" style="color: #059669;">1.3333</div>
            </div>
            <div class="distStatBox">
                <div class="distStatLbl" id="stDistLbl3">Line Equation</div>
                <div class="distStatVal" id="stDistVal3" style="color: #ea580c;">y = 1.33x + 0.67</div>
            </div>
            <div class="distStatBox">
                <div class="distStatLbl" id="stDistLbl4">&Delta;x, &Delta;y Changes</div>
                <div class="distStatVal" id="stDistVal4" style="color: #9333ea;">&Delta;x=3, &Delta;y=4</div>
            </div>
        </div>

        <!-- Step-by-Step Box -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-list-check" style="color: #2563eb;"></i> Step-by-Step Solution Breakdown:</div>
        <div class="distStepBox" id="distStepContainer">
            <!-- Populated dynamically -->
        </div>

        <!-- Guide Box -->
        <div class="distGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #2563eb;"></i> Distance Formulas Reference</h4>
            <ul class="distGuideList">
                <li><strong>2D Euclidean Distance:</strong> $d = \sqrt{(x_2 - x_1)^2 + (y_2 - y_1)^2}$.</li>
                <li><strong>3D Euclidean Distance:</strong> $d = \sqrt{(x_2 - x_1)^2 + (y_2 - y_1)^2 + (z_2 - z_1)^2}$.</li>
                <li><strong>Haversine Great-Circle Distance:</strong> $a = \sin^2(\Delta\phi/2) + \cos\phi_1 \cos\phi_2 \sin^2(\Delta\lambda/2)$, $d = 2R \cdot \operatorname{atan2}(\sqrt{a}, \sqrt{1-a})$ with Earth radius $R \approx 6,371 \text{ km}$ ($3,958.8 \text{ miles}$).</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabDist2D = document.getElementById('tabDist2D');
    const tabDist3D = document.getElementById('tabDist3D');
    const tabDistGeo = document.getElementById('tabDistGeo');

    const gridDist2D = document.getElementById('gridDist2D');
    const gridDist3D = document.getElementById('gridDist3D');
    const gridDistGeo = document.getElementById('gridDistGeo');

    const heroDistLbl = document.getElementById('heroDistLbl');
    const resDistBig = document.getElementById('resDistBig');
    const resDistSummary = document.getElementById('resDistSummary');

    const stDistLbl1 = document.getElementById('stDistLbl1');
    const stDistVal1 = document.getElementById('stDistVal1');
    const stDistLbl2 = document.getElementById('stDistLbl2');
    const stDistVal2 = document.getElementById('stDistVal2');
    const stDistLbl3 = document.getElementById('stDistLbl3');
    const stDistVal3 = document.getElementById('stDistVal3');
    const stDistLbl4 = document.getElementById('stDistLbl4');
    const stDistVal4 = document.getElementById('stDistVal4');

    const distStepContainer = document.getElementById('distStepContainer');

    let mode = '2d'; // '2d', '3d', 'geo'

    function setTab(m) {
        mode = m;
        [tabDist2D, tabDist3D, tabDistGeo].forEach(t => t.classList.remove('active'));
        [gridDist2D, gridDist3D, gridDistGeo].forEach(g => g.style.display = 'none');

        if (m === '2d') {
            tabDist2D.classList.add('active');
            gridDist2D.style.display = 'grid';
            heroDistLbl.textContent = '2D Euclidean Distance';
        } else if (m === '3d') {
            tabDist3D.classList.add('active');
            gridDist3D.style.display = 'grid';
            heroDistLbl.textContent = '3D Euclidean Distance';
        } else if (m === 'geo') {
            tabDistGeo.classList.add('active');
            gridDistGeo.style.display = 'grid';
            heroDistLbl.textContent = 'Great-Circle Haversine Distance';
        }
        calculate();
    }

    tabDist2D.onclick = () => setTab('2d');
    tabDist3D.onclick = () => setTab('3d');
    tabDistGeo.onclick = () => setTab('geo');

    function addStep(num, text) {
        const div = document.createElement('div');
        div.className = 'distStepItem';
        div.innerHTML = `
            <div class="distStepNum">${num}</div>
            <div class="distStepText">${text}</div>
        `;
        distStepContainer.appendChild(div);
    }

    function calculate() {
        distStepContainer.innerHTML = '';

        if (mode === '2d') {
            const x1 = parseFloat(document.getElementById('x1_2d').value) || 0;
            const y1 = parseFloat(document.getElementById('y1_2d').value) || 0;
            const x2 = parseFloat(document.getElementById('x2_2d').value) || 0;
            const y2 = parseFloat(document.getElementById('y2_2d').value) || 0;

            const dx = x2 - x1;
            const dy = y2 - y1;
            const distSq = dx * dx + dy * dy;
            const d = Math.sqrt(distSq);

            const midX = (x1 + x2) / 2;
            const midY = (y1 + y2) / 2;

            const slope = dx !== 0 ? (dy / dx) : Infinity;
            const intercept = dx !== 0 ? (y1 - slope * x1) : null;

            resDistBig.textContent = `d = ${d.toFixed(4)}`;
            resDistSummary.textContent = `d = \u221A((${x2} - ${x1})² + (${y2} - ${y1})²) = \u221A(${dx}² + ${dy}²) = \u221A${distSq.toFixed(2)} = ${d.toFixed(4)}`;

            stDistLbl1.textContent = 'Midpoint M';
            stDistVal1.textContent = `(${midX.toFixed(2)}, ${midY.toFixed(2)})`;

            stDistLbl2.textContent = 'Slope (m)';
            stDistVal2.textContent = Number.isFinite(slope) ? slope.toFixed(4) : 'Undefined (Vertical)';

            stDistLbl3.textContent = 'Line Equation';
            stDistVal3.textContent = Number.isFinite(slope) ? `y = ${slope.toFixed(2)}x ${intercept >= 0 ? '+ ' + intercept.toFixed(2) : '- ' + Math.abs(intercept).toFixed(2)}` : `x = ${x1}`;

            stDistLbl4.textContent = '\u0394x, \u0394y Changes';
            stDistVal4.textContent = `\u0394x=${dx.toFixed(2)}, \u0394y=${dy.toFixed(2)}`;

            addStep(1, `Compute horizontal difference: <strong>&Delta;x = ${x2} - ${x1} = ${dx.toFixed(2)}</strong>`);
            addStep(2, `Compute vertical difference: <strong>&Delta;y = ${y2} - ${y1} = ${dy.toFixed(2)}</strong>`);
            addStep(3, `Square differences and sum: <strong>(${dx.toFixed(2)})² + (${dy.toFixed(2)})² = ${(dx*dx).toFixed(2)} + ${(dy*dy).toFixed(2)} = ${distSq.toFixed(2)}</strong>`);
            addStep(4, `Take square root: <strong>d = &radic;${distSq.toFixed(2)} = ${d.toFixed(4)}</strong>`);
        } else if (mode === '3d') {
            const x1 = parseFloat(document.getElementById('x1_3d').value) || 0;
            const y1 = parseFloat(document.getElementById('y1_3d').value) || 0;
            const z1 = parseFloat(document.getElementById('z1_3d').value) || 0;
            const x2 = parseFloat(document.getElementById('x2_3d').value) || 0;
            const y2 = parseFloat(document.getElementById('y2_3d').value) || 0;
            const z2 = parseFloat(document.getElementById('z2_3d').value) || 0;

            const dx = x2 - x1;
            const dy = y2 - y1;
            const dz = z2 - z1;
            const distSq = dx * dx + dy * dy + dz * dz;
            const d = Math.sqrt(distSq);

            const midX = (x1 + x2) / 2;
            const midY = (y1 + y2) / 2;
            const midZ = (z1 + z2) / 2;

            resDistBig.textContent = `d = ${d.toFixed(4)}`;
            resDistSummary.textContent = `d = \u221A(${dx}² + ${dy}² + ${dz}²) = \u221A${distSq.toFixed(2)} = ${d.toFixed(4)}`;

            stDistLbl1.textContent = '3D Midpoint';
            stDistVal1.textContent = `(${midX.toFixed(2)}, ${midY.toFixed(2)}, ${midZ.toFixed(2)})`;

            stDistLbl2.textContent = '\u0394x Difference';
            stDistVal2.textContent = dx.toFixed(2);

            stDistLbl3.textContent = '\u0394y Difference';
            stDistVal3.textContent = dy.toFixed(2);

            stDistLbl4.textContent = '\u0394z Difference';
            stDistVal4.textContent = dz.toFixed(2);

            addStep(1, `Compute differences: <strong>&Delta;x = ${dx.toFixed(2)}, &Delta;y = ${dy.toFixed(2)}, &Delta;z = ${dz.toFixed(2)}</strong>`);
            addStep(2, `Sum squares: <strong>${(dx*dx).toFixed(2)} + ${(dy*dy).toFixed(2)} + ${(dz*dz).toFixed(2)} = ${distSq.toFixed(2)}</strong>`);
            addStep(3, `Calculate 3D Euclidean distance: <strong>d = &radic;${distSq.toFixed(2)} = ${d.toFixed(4)}</strong>`);
        } else if (mode === 'geo') {
            const lat1 = parseFloat(document.getElementById('lat1').value) || 0;
            const lon1 = parseFloat(document.getElementById('lon1').value) || 0;
            const lat2 = parseFloat(document.getElementById('lat2').value) || 0;
            const lon2 = parseFloat(document.getElementById('lon2').value) || 0;

            const toRad = deg => deg * (Math.PI / 180);
            const R_km = 6371;
            const R_mi = 3958.8;

            const dLat = toRad(lat2 - lat1);
            const dLon = toRad(lon2 - lon1);
            const rLat1 = toRad(lat1);
            const rLat2 = toRad(lat2);

            const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                      Math.cos(rLat1) * Math.cos(rLat2) *
                      Math.sin(dLon / 2) * Math.sin(dLon / 2);

            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));

            const distKm = R_km * c;
            const distMi = R_mi * c;
            const distNm = distMi * 0.868976;

            resDistBig.textContent = `${distMi.toLocaleString('en-US', { maximumFractionDigits: 1 })} miles`;
            resDistSummary.textContent = `${distKm.toLocaleString('en-US', { maximumFractionDigits: 1 })} km \u2022 ${distNm.toLocaleString('en-US', { maximumFractionDigits: 1 })} Nautical Miles`;

            stDistLbl1.textContent = 'Miles (mi)';
            stDistVal1.textContent = `${distMi.toLocaleString('en-US', { maximumFractionDigits: 2 })} mi`;

            stDistLbl2.textContent = 'Kilometers (km)';
            stDistVal2.textContent = `${distKm.toLocaleString('en-US', { maximumFractionDigits: 2 })} km`;

            stDistLbl3.textContent = 'Nautical Miles (NM)';
            stDistVal3.textContent = `${distNm.toLocaleString('en-US', { maximumFractionDigits: 2 })} NM`;

            stDistLbl4.textContent = 'Angular Distance';
            stDistVal4.textContent = `${(c * 180 / Math.PI).toFixed(2)}\u00B0`;

            addStep(1, `Convert latitudes & longitudes to radians: <strong>(${lat1}&deg;, ${lon1}&deg;) &to; (${rLat1.toFixed(4)} rad, ${toRad(lon1).toFixed(4)} rad)</strong>`);
            addStep(2, `Apply Haversine square half-chord: <strong>a = sin²(&Delta;&phi;/2) + cos(&phi;₁)cos(&phi;₂)sin²(&Delta;&lambda;/2) = ${a.toFixed(6)}</strong>`);
            addStep(3, `Calculate angular distance in radians: <strong>c = 2 &times; atan2(&radic;a, &radic;(1-a)) = ${c.toFixed(6)} rad</strong>`);
            addStep(4, `Multiply by Earth's radius: <strong>d = ${R_mi} &times; ${c.toFixed(6)} = ${distMi.toFixed(2)} miles</strong> (${distKm.toFixed(2)} km)`);
        }
    }

    document.querySelectorAll('.distInput').forEach(inp => inp.addEventListener('input', calculate));

    calculate();
});
</script>
@endsection
