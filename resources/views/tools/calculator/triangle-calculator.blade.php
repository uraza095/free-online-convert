@extends('layouts.app', ['title' => 'Triangle Calculator - SSS, SAS, ASA, Area, Inradius & Law of Sines', 'platforms' => $platforms])

@section('content')
<style>
    .triCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .triCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .triCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.15) 0%, rgba(217, 119, 6, 0.15) 100%);
        color: #d97706;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .triCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .triCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .triCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .triTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .triTabBtn {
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
    .triTabBtn.active {
        background: #fef3c7;
        color: #d97706;
    }

    /* Form Grids */
    .triFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .triField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .triField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .triInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .triInput:focus {
        outline: none;
        border-color: #d97706;
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
    }

    /* Hero Banner */
    .triHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resTriBig {
        font-size: 38px;
        font-weight: 900;
        color: #fbbf24;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .triStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .triStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .triStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .triStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .triGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .triGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="triCalcWrap">
    <div class="triCalcHeader">
        <div class="triCalcBadge"><i class="fas fa-play" style="transform: rotate(-90deg);"></i> Trigonometric &amp; Euclidean Triangle Engine</div>
        <h1 class="triCalcTitle">Triangle Calculator</h1>
        <p class="triCalcSub">Solve complete triangles from known sides and angles (SSS, SAS, ASA/AAS), calculating area, perimeter, inradius, circumradius, and altitudes.</p>
    </div>

    <div class="triCalcCard">
        <!-- Tabs -->
        <div class="triTabs">
            <button type="button" class="triTabBtn active" id="tabTriSss"><i class="fas fa-ruler-combined"></i> 3 Sides (SSS)</button>
            <button type="button" class="triTabBtn" id="tabTriSas"><i class="fas fa-compass"></i> Side-Angle-Side (SAS)</button>
            <button type="button" class="triTabBtn" id="tabTriAsa"><i class="fas fa-drafting-compass"></i> Angle-Side-Angle (ASA)</button>
        </div>

        <!-- Mode 1: SSS -->
        <div class="triFormGrid" id="gridTriSss">
            <div class="triField">
                <label for="sssSideA">Side a:</label>
                <input type="number" id="sssSideA" class="triInput" value="6" min="0.01" step="any">
            </div>
            <div class="triField">
                <label for="sssSideB">Side b:</label>
                <input type="number" id="sssSideB" class="triInput" value="8" min="0.01" step="any">
            </div>
            <div class="triField">
                <label for="sssSideC">Side c:</label>
                <input type="number" id="sssSideC" class="triInput" value="10" min="0.01" step="any">
            </div>
        </div>

        <!-- Mode 2: SAS -->
        <div class="triFormGrid" id="gridTriSas" style="display: none;">
            <div class="triField">
                <label for="sasSideA">Side a:</label>
                <input type="number" id="sasSideA" class="triInput" value="7" min="0.01" step="any">
            </div>
            <div class="triField">
                <label for="sasAngleC">Included Angle &gamma; (Degrees):</label>
                <input type="number" id="sasAngleC" class="triInput" value="60" min="0.1" max="179.9" step="any">
            </div>
            <div class="triField">
                <label for="sasSideB">Side b:</label>
                <input type="number" id="sasSideB" class="triInput" value="9" min="0.01" step="any">
            </div>
        </div>

        <!-- Mode 3: ASA -->
        <div class="triFormGrid" id="gridTriAsa" style="display: none;">
            <div class="triField">
                <label for="asaAngleA">Angle &alpha; (Degrees):</label>
                <input type="number" id="asaAngleA" class="triInput" value="45" min="0.1" max="179.9" step="any">
            </div>
            <div class="triField">
                <label for="asaSideC">Included Side c:</label>
                <input type="number" id="asaSideC" class="triInput" value="10" min="0.01" step="any">
            </div>
            <div class="triField">
                <label for="asaAngleB">Angle &beta; (Degrees):</label>
                <input type="number" id="asaAngleB" class="triInput" value="60" min="0.1" max="179.9" step="any">
            </div>
        </div>

        <!-- Hero Result Card -->
        <div class="triHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Triangle Classification &amp; Area</div>
            <div class="resTriBig" id="resTriBig">Area: 24.00</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resTriSummary">Right-Angled Scalene Triangle &bull; &alpha; = 36.87&deg;, &beta; = 53.13&deg;, &gamma; = 90.00&deg;</div>
        </div>

        <!-- Metrics Grid -->
        <div class="triStatsGrid">
            <div class="triStatBox">
                <div class="triStatLbl">Angles (&alpha;, &beta;, &gamma;)</div>
                <div class="triStatVal" id="stAngles" style="color: #d97706;">36.87&deg;, 53.13&deg;, 90&deg;</div>
            </div>
            <div class="triStatBox">
                <div class="triStatLbl">Sides (a, b, c)</div>
                <div class="triStatVal" id="stSides" style="color: #0284c7;">6, 8, 10</div>
            </div>
            <div class="triStatBox">
                <div class="triStatLbl">Perimeter (P = a+b+c)</div>
                <div class="triStatVal" id="stPerim" style="color: #059669;">24.00</div>
            </div>
            <div class="triStatBox">
                <div class="triStatLbl">Inradius (r = Area/s)</div>
                <div class="triStatVal" id="stInradius" style="color: #9333ea;">2.00</div>
            </div>
            <div class="triStatBox">
                <div class="triStatLbl">Circumradius (R)</div>
                <div class="triStatVal" id="stCircumradius" style="color: #db2777;">5.00</div>
            </div>
            <div class="triStatBox">
                <div class="triStatLbl">Altitudes (ha, hb, hc)</div>
                <div class="triStatVal" id="stAltitudes" style="color: #ea580c;">8.0, 6.0, 4.8</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="triGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #d97706;"></i> Trigonometric Laws &amp; Formulas</h4>
            <ul class="triGuideList">
                <li><strong>Law of Cosines:</strong> $c^2 = a^2 + b^2 - 2ab\cos\gamma$. Used to find missing angles or opposite sides.</li>
                <li><strong>Law of Sines:</strong> $\frac{a}{\sin\alpha} = \frac{b}{\sin\beta} = \frac{c}{\sin\gamma} = 2R$.</li>
                <li><strong>Heron's Formula:</strong> $\text{Area} = \sqrt{s(s-a)(s-b)(s-c)}$ where $s = \frac{a+b+c}{2}$.</li>
                <li><strong>Inradius &amp; Circumradius:</strong> $r = \frac{\text{Area}}{s}$ and $R = \frac{abc}{4 \times \text{Area}}$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabTriSss = document.getElementById('tabTriSss');
    const tabTriSas = document.getElementById('tabTriSas');
    const tabTriAsa = document.getElementById('tabTriAsa');

    const gridTriSss = document.getElementById('gridTriSss');
    const gridTriSas = document.getElementById('gridTriSas');
    const gridTriAsa = document.getElementById('gridTriAsa');

    const sssSideA = document.getElementById('sssSideA');
    const sssSideB = document.getElementById('sssSideB');
    const sssSideC = document.getElementById('sssSideC');

    const sasSideA = document.getElementById('sasSideA');
    const sasAngleC = document.getElementById('sasAngleC');
    const sasSideB = document.getElementById('sasSideB');

    const asaAngleA = document.getElementById('asaAngleA');
    const asaSideC = document.getElementById('asaSideC');
    const asaAngleB = document.getElementById('asaAngleB');

    const resTriBig = document.getElementById('resTriBig');
    const resTriSummary = document.getElementById('resTriSummary');

    const stAngles = document.getElementById('stAngles');
    const stSides = document.getElementById('stSides');
    const stPerim = document.getElementById('stPerim');
    const stInradius = document.getElementById('stInradius');
    const stCircumradius = document.getElementById('stCircumradius');
    const stAltitudes = document.getElementById('stAltitudes');

    let mode = 'sss'; // 'sss', 'sas', 'asa'

    function setTab(m) {
        mode = m;
        [tabTriSss, tabTriSas, tabTriAsa].forEach(t => t.classList.remove('active'));
        [gridTriSss, gridTriSas, gridTriAsa].forEach(g => g.style.display = 'none');

        if (m === 'sss') {
            tabTriSss.classList.add('active');
            gridTriSss.style.display = 'grid';
        } else if (m === 'sas') {
            tabTriSas.classList.add('active');
            gridTriSas.style.display = 'grid';
        } else if (m === 'asa') {
            tabTriAsa.classList.add('active');
            gridTriAsa.style.display = 'grid';
        }
        calculate();
    }

    tabTriSss.onclick = () => setTab('sss');
    tabTriSas.onclick = () => setTab('sas');
    tabTriAsa.onclick = () => setTab('asa');

    const toDeg = rad => rad * (180 / Math.PI);
    const toRad = deg => deg * (Math.PI / 180);

    function calculate() {
        let a, b, c, alpha, beta, gamma;

        if (mode === 'sss') {
            a = parseFloat(sssSideA.value) || 0;
            b = parseFloat(sssSideB.value) || 0;
            c = parseFloat(sssSideC.value) || 0;

            if (a + b <= c || a + c <= b || b + c <= a) {
                resTriBig.textContent = 'Invalid Triangle';
                resTriSummary.textContent = 'Triangle inequality violated: sum of any 2 sides must exceed 3rd side.';
                clearStats();
                return;
            }

            // Law of Cosines
            alpha = toDeg(Math.acos((b * b + c * c - a * a) / (2 * b * c)));
            beta = toDeg(Math.acos((a * a + c * c - b * b) / (2 * a * c)));
            gamma = 180 - alpha - beta;
        } else if (mode === 'sas') {
            a = parseFloat(sasSideA.value) || 0;
            b = parseFloat(sasSideB.value) || 0;
            gamma = parseFloat(sasAngleC.value) || 0;

            if (gamma <= 0 || gamma >= 180) {
                resTriBig.textContent = 'Invalid Angle';
                resTriSummary.textContent = 'Angle must be between 0° and 180°.';
                clearStats();
                return;
            }

            // Law of Cosines to find side c
            const gammaRad = toRad(gamma);
            c = Math.sqrt(a * a + b * b - 2 * a * b * Math.cos(gammaRad));

            alpha = toDeg(Math.acos((b * b + c * c - a * a) / (2 * b * c)));
            beta = 180 - alpha - gamma;
        } else if (mode === 'asa') {
            alpha = parseFloat(asaAngleA.value) || 0;
            beta = parseFloat(asaAngleB.value) || 0;
            c = parseFloat(asaSideC.value) || 0;

            if (alpha + beta >= 180 || alpha <= 0 || beta <= 0) {
                resTriBig.textContent = 'Invalid Angles';
                resTriSummary.textContent = 'Sum of two angles in a triangle must be strictly less than 180°.';
                clearStats();
                return;
            }

            gamma = 180 - alpha - beta;

            // Law of Sines
            const sinGamma = Math.sin(toRad(gamma));
            a = (c * Math.sin(toRad(alpha))) / sinGamma;
            b = (c * Math.sin(toRad(beta))) / sinGamma;
        }

        const perim = a + b + c;
        const s = perim / 2;
        const area = Math.sqrt(s * (s - a) * (s - b) * (s - c));

        const inradius = area / s;
        const circumradius = (a * b * c) / (4 * area);

        const ha = (2 * area) / a;
        const hb = (2 * area) / b;
        const hc = (2 * area) / c;

        // Classification
        let sideType = 'Scalene';
        if (Math.abs(a - b) < 1e-4 && Math.abs(b - c) < 1e-4) sideType = 'Equilateral';
        else if (Math.abs(a - b) < 1e-4 || Math.abs(b - c) < 1e-4 || Math.abs(a - c) < 1e-4) sideType = 'Isosceles';

        let angleType = 'Acute';
        const maxAngle = Math.max(alpha, beta, gamma);
        if (Math.abs(maxAngle - 90) < 0.01) angleType = 'Right-Angled';
        else if (maxAngle > 90) angleType = 'Obtuse';

        resTriBig.textContent = `Area: ${area.toFixed(4)}`;
        resTriSummary.textContent = `${angleType} ${sideType} Triangle \u2022 \u03B1 = ${alpha.toFixed(2)}\u00B0, \u03B2 = ${beta.toFixed(2)}\u00B0, \u03B3 = ${gamma.toFixed(2)}\u00B0`;

        stAngles.textContent = `${alpha.toFixed(2)}\u00B0, ${beta.toFixed(2)}\u00B0, ${gamma.toFixed(2)}\u00B0`;
        stSides.textContent = `${a.toFixed(2)}, ${b.toFixed(2)}, ${c.toFixed(2)}`;
        stPerim.textContent = perim.toFixed(4);
        stInradius.textContent = inradius.toFixed(4);
        stCircumradius.textContent = circumradius.toFixed(4);
        stAltitudes.textContent = `${ha.toFixed(2)}, ${hb.toFixed(2)}, ${hc.toFixed(2)}`;
    }

    function clearStats() {
        stAngles.textContent = 'N/A';
        stSides.textContent = 'N/A';
        stPerim.textContent = 'N/A';
        stInradius.textContent = 'N/A';
        stCircumradius.textContent = 'N/A';
        stAltitudes.textContent = 'N/A';
    }

    [sssSideA, sssSideB, sssSideC, sasSideA, sasAngleC, sasSideB, asaAngleA, asaSideC, asaAngleB].forEach(el => {
        el.addEventListener('input', calculate);
    });

    calculate();
});
</script>
@endsection
