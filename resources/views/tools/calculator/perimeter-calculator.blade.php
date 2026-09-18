@extends('layouts.app', ['title' => 'Perimeter Calculator - 2D Shapes & Fencing Cost Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .perimCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .perimCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .perimCalcBadge {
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
    .perimCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .perimCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .perimCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Shape Selector */
    .perimSelectWrap {
        margin-bottom: 20px;
    }
    .perimSelect {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #cbd5e1;
        border-radius: 12px;
        font-size: 15px;
        font-weight: 700;
        background: #f8fafc;
        color: #0f172a;
    }
    .perimSelect:focus {
        outline: none;
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.15);
    }

    /* Form Grids */
    .perimFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .perimField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .perimField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .perimInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .perimInput:focus {
        outline: none;
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.15);
    }

    /* Hero Banner */
    .perimHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resPerimBig {
        font-size: 38px;
        font-weight: 900;
        color: #38bdf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .perimStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .perimStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .perimStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .perimStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .perimGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .perimGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="perimCalcWrap">
    <div class="perimCalcHeader">
        <div class="perimCalcBadge"><i class="fas fa-ruler"></i> 2D Boundary &amp; Circumference Engine</div>
        <h1 class="perimCalcTitle">Perimeter Calculator</h1>
        <p class="perimCalcSub">Calculate perimeter and boundary distance for geometric shapes with unit conversions and fencing cost estimation.</p>
    </div>

    <div class="perimCalcCard">
        <!-- Shape Dropdown -->
        <div class="perimSelectWrap">
            <label for="shapeSelect" style="font-size: 12.5px; font-weight: 800; color: #334155; display: block; margin-bottom: 6px;">Select Geometric Shape:</label>
            <select id="shapeSelect" class="perimSelect">
                <option value="rectangle">Rectangle / Square</option>
                <option value="triangle">Triangle (3 Sides)</option>
                <option value="circle">Circle (Circumference)</option>
                <option value="ellipse">Ellipse (Ramanujan Approximation)</option>
                <option value="trapezoid">Trapezoid (4 Sides)</option>
                <option value="parallelogram">Parallelogram</option>
                <option value="rhombus">Rhombus</option>
                <option value="regular_polygon">Regular Polygon (n-gon)</option>
            </select>
        </div>

        <!-- Dynamic Inputs Container -->
        <div class="perimFormGrid" id="perimInputsContainer">
            <!-- Inputs populated dynamically -->
        </div>

        <!-- Unit and Price Grid -->
        <div class="perimFormGrid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
            <div class="perimField">
                <label for="unitSelect">Measurement Unit:</label>
                <select id="unitSelect" class="perimSelect">
                    <option value="ft" selected>Feet (ft)</option>
                    <option value="m">Meters (m)</option>
                    <option value="in">Inches (in)</option>
                    <option value="yd">Yards (yd)</option>
                    <option value="cm">Centimeters (cm)</option>
                </select>
            </div>
            <div class="perimField">
                <label for="unitCost">Cost per Linear Unit ($) (Optional):</label>
                <input type="number" id="unitCost" class="perimInput" value="0" min="0" step="any">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_a571dba1" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(79, 70, 229, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-calculator"></i> Calculate Perimeter
            </button>
            <button type="button" id="btnResetTool_a571dba1" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="perimHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Calculated Perimeter / Boundary</div>
            <div class="resPerimBig" id="resPerimBig">44.00 ft</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resPerimSummary">Rectangle: 2(12 + 10) = 44 ft &bull; Fencing Cost: $0.00</div>
        </div>

        <!-- Unit Conversions Grid -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-arrow-right-arrow-left" style="color: #0284c7;"></i> Equivalent Linear Conversions:</div>
        <div class="perimStatsGrid">
            <div class="perimStatBox">
                <div class="perimStatLbl">Feet (ft)</div>
                <div class="perimStatVal" id="stFeet" style="color: #0284c7;">44.00 ft</div>
            </div>
            <div class="perimStatBox">
                <div class="perimStatLbl">Meters (m)</div>
                <div class="perimStatVal" id="stMeters" style="color: #059669;">13.4112 m</div>
            </div>
            <div class="perimStatBox">
                <div class="perimStatLbl">Yards (yd)</div>
                <div class="perimStatVal" id="stYards" style="color: #ea580c;">14.6667 yd</div>
            </div>
            <div class="perimStatBox">
                <div class="perimStatLbl">Inches (in)</div>
                <div class="perimStatVal" id="stInches" style="color: #9333ea;">528.00 in</div>
            </div>
            <div class="perimStatBox">
                <div class="perimStatLbl">Centimeters (cm)</div>
                <div class="perimStatVal" id="stCm" style="color: #db2777;">1,341.12 cm</div>
            </div>
            <div class="perimStatBox">
                <div class="perimStatLbl">Kilometers / Miles</div>
                <div class="perimStatVal" id="stKm" style="color: #0d9488;">0.0134 km</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="perimGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #0284c7;"></i> Perimeter Formulas</h4>
            <ul class="perimGuideList">
                <li><strong>Rectangle:</strong> $P = 2(l + w)$.</li>
                <li><strong>Triangle:</strong> $P = a + b + c$.</li>
                <li><strong>Circle (Circumference):</strong> $P = 2\pi r = \pi d$.</li>
                <li><strong>Ellipse (Ramanujan Approximation):</strong> $P \approx \pi [3(a+b) - \sqrt{(3a+b)(a+3b)}]$.</li>
                <li><strong>Regular Polygon:</strong> $P = n \times s$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const shapeSelect = document.getElementById('shapeSelect');
    const unitSelect = document.getElementById('unitSelect');
    const unitCost = document.getElementById('unitCost');
    const perimInputsContainer = document.getElementById('perimInputsContainer');

    const resPerimBig = document.getElementById('resPerimBig');
    const resPerimSummary = document.getElementById('resPerimSummary');

    const stFeet = document.getElementById('stFeet');
    const stMeters = document.getElementById('stMeters');
    const stYards = document.getElementById('stYards');
    const stInches = document.getElementById('stInches');
    const stCm = document.getElementById('stCm');
    const stKm = document.getElementById('stKm');

    function buildInputs() {
        perimInputsContainer.innerHTML = '';
        const shape = shapeSelect.value;
        const u = unitSelect.value;

        if (shape === 'rectangle') {
            createField('pmLength', `Length (${u}):`, 12);
            createField('pmWidth', `Width (${u}):`, 10);
        } else if (shape === 'triangle') {
            createField('pmSideA', `Side a (${u}):`, 6);
            createField('pmSideB', `Side b (${u}):`, 8);
            createField('pmSideC', `Side c (${u}):`, 10);
        } else if (shape === 'circle') {
            createField('pmRadius', `Radius (${u}):`, 7);
        } else if (shape === 'ellipse') {
            createField('pmSemiA', `Semi-Major Axis a (${u}):`, 8);
            createField('pmSemiB', `Semi-Minor Axis b (${u}):`, 5);
        } else if (shape === 'trapezoid') {
            createField('pmSideA', `Side a (${u}):`, 6);
            createField('pmSideB', `Side b (${u}):`, 10);
            createField('pmSideC', `Side c (${u}):`, 5);
            createField('pmSideD', `Side d (${u}):`, 5);
        } else if (shape === 'parallelogram') {
            createField('pmSideA', `Side a (${u}):`, 10);
            createField('pmSideB', `Side b (${u}):`, 6);
        } else if (shape === 'rhombus') {
            createField('pmSide', `Side Length (${u}):`, 7);
        } else if (shape === 'regular_polygon') {
            createField('pmSidesN', 'Number of Sides (n):', 6, 3, 100, 1);
            createField('pmSideLen', `Side Length (${u}):`, 5);
        }

        calculate();
    }

    function createField(id, label, defaultVal, min = 0.001, max = 100000, step = 'any') {
        const div = document.createElement('div');
        div.className = 'perimField';
        div.innerHTML = `
            <label for="${id}">${label}</label>
            <input type="number" id="${id}" class="perimInput" value="${defaultVal}" min="${min}" max="${max}" step="${step}">
        `;
        perimInputsContainer.appendChild(div);
        div.querySelector('input').addEventListener('input', calculate);
    }

    function calculate() {
        const shape = shapeSelect.value;
        const u = unitSelect.value;
        const costPerUnit = parseFloat(unitCost.value) || 0;

        let rawP = 0;

        if (shape === 'rectangle') {
            const l = parseFloat(document.getElementById('pmLength')?.value) || 0;
            const w = parseFloat(document.getElementById('pmWidth')?.value) || 0;
            rawP = 2 * (l + w);
        } else if (shape === 'triangle') {
            const a = parseFloat(document.getElementById('pmSideA')?.value) || 0;
            const b = parseFloat(document.getElementById('pmSideB')?.value) || 0;
            const c = parseFloat(document.getElementById('pmSideC')?.value) || 0;
            rawP = a + b + c;
        } else if (shape === 'circle') {
            const r = parseFloat(document.getElementById('pmRadius')?.value) || 0;
            rawP = 2 * Math.PI * r;
        } else if (shape === 'ellipse') {
            const a = parseFloat(document.getElementById('pmSemiA')?.value) || 0;
            const b = parseFloat(document.getElementById('pmSemiB')?.value) || 0;
            rawP = Math.PI * (3 * (a + b) - Math.sqrt((3 * a + b) * (a + 3 * b)));
        } else if (shape === 'trapezoid') {
            const a = parseFloat(document.getElementById('pmSideA')?.value) || 0;
            const b = parseFloat(document.getElementById('pmSideB')?.value) || 0;
            const c = parseFloat(document.getElementById('pmSideC')?.value) || 0;
            const d = parseFloat(document.getElementById('pmSideD')?.value) || 0;
            rawP = a + b + c + d;
        } else if (shape === 'parallelogram') {
            const a = parseFloat(document.getElementById('pmSideA')?.value) || 0;
            const b = parseFloat(document.getElementById('pmSideB')?.value) || 0;
            rawP = 2 * (a + b);
        } else if (shape === 'rhombus') {
            const s = parseFloat(document.getElementById('pmSide')?.value) || 0;
            rawP = 4 * s;
        } else if (shape === 'regular_polygon') {
            const n = parseInt(document.getElementById('pmSidesN')?.value) || 3;
            const s = parseFloat(document.getElementById('pmSideLen')?.value) || 0;
            rawP = n * s;
        }

        // Canonical conversion to meters
        let meters = 0;
        if (u === 'm') meters = rawP;
        else if (u === 'ft') meters = rawP * 0.3048;
        else if (u === 'in') meters = rawP * 0.0254;
        else if (u === 'yd') meters = rawP * 0.9144;
        else if (u === 'cm') meters = rawP * 0.01;

        const feet = meters / 0.3048;
        const yards = meters / 0.9144;
        const inches = meters / 0.0254;
        const cm = meters * 100;
        const km = meters / 1000;

        const totalCost = costPerUnit > 0 ? (rawP * costPerUnit).toLocaleString('en-US', { style: 'currency', currency: 'USD' }) : '$0.00';

        resPerimBig.textContent = `${rawP.toLocaleString('en-US', { maximumFractionDigits: 4 })} ${u}`;
        resPerimSummary.textContent = `Boundary Distance \u2022 Fencing Cost @ $${costPerUnit}/${u} = ${totalCost}`;

        stFeet.textContent = `${feet.toLocaleString('en-US', { maximumFractionDigits: 4 })} ft`;
        stMeters.textContent = `${meters.toLocaleString('en-US', { maximumFractionDigits: 4 })} m`;
        stYards.textContent = `${yards.toLocaleString('en-US', { maximumFractionDigits: 4 })} yd`;
        stInches.textContent = `${inches.toLocaleString('en-US', { maximumFractionDigits: 2 })} in`;
        stCm.textContent = `${cm.toLocaleString('en-US', { maximumFractionDigits: 2 })} cm`;
        stKm.textContent = `${km.toLocaleString('en-US', { maximumFractionDigits: 5 })} km`;
    }

    shapeSelect.addEventListener('change', buildInputs);
    unitSelect.addEventListener('change', buildInputs);
    unitCost.addEventListener('input', calculate);

    buildInputs();

    const btnSubmit = document.getElementById('btnSubmitTool_a571dba1');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_a571dba1');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calculate();
        });
    }
});
</script>
@endsection
