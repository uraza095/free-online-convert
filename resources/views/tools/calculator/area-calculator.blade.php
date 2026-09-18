@extends('layouts.app', ['title' => 'Area Calculator - 2D Shapes, Unit Conversions & Land Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .areaCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .areaCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .areaCalcBadge {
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
    .areaCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .areaCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .areaCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Shape Selector */
    .areaSelectWrap {
        margin-bottom: 20px;
    }
    .areaSelect {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #cbd5e1;
        border-radius: 12px;
        font-size: 15px;
        font-weight: 700;
        background: #f8fafc;
        color: #0f172a;
    }
    .areaSelect:focus {
        outline: none;
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }

    /* Form Grids */
    .areaFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .areaField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .areaField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .areaInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .areaInput:focus {
        outline: none;
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }

    /* Hero Banner */
    .areaHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resAreaBig {
        font-size: 38px;
        font-weight: 900;
        color: #34d399;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .areaStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .areaStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .areaStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .areaStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .areaGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .areaGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="areaCalcWrap">
    <div class="areaCalcHeader">
        <div class="areaCalcBadge"><i class="fas fa-vector-square"></i> 2D Plane Surface Area &amp; Land Conversion Engine</div>
        <h1 class="areaCalcTitle">Area Calculator</h1>
        <p class="areaCalcSub">Calculate exact surface areas for standard 2D shapes with immediate conversion across square meters, square feet, acres, hectares, and square yards.</p>
    </div>

    <div class="areaCalcCard">
        <!-- Shape Dropdown -->
        <div class="areaSelectWrap">
            <label for="shapeSelect" style="font-size: 12.5px; font-weight: 800; color: #334155; display: block; margin-bottom: 6px;">Select Geometric Shape:</label>
            <select id="shapeSelect" class="areaSelect">
                <option value="rectangle">Rectangle / Square</option>
                <option value="triangle">Triangle (Base &amp; Height)</option>
                <option value="circle">Circle</option>
                <option value="ellipse">Ellipse</option>
                <option value="trapezoid">Trapezoid</option>
                <option value="parallelogram">Parallelogram</option>
                <option value="rhombus">Rhombus (Diagonals)</option>
            </select>
        </div>

        <!-- Dynamic Inputs Container -->
        <div class="areaFormGrid" id="areaInputsContainer">
            <!-- Inputs populated dynamically -->
        </div>

        <!-- Unit and Price Grid -->
        <div class="areaFormGrid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
            <div class="areaField">
                <label for="unitSelect">Input Measurement Unit:</label>
                <select id="unitSelect" class="areaSelect">
                    <option value="m">Meters (m)</option>
                    <option value="ft" selected>Feet (ft)</option>
                    <option value="in">Inches (in)</option>
                    <option value="yd">Yards (yd)</option>
                    <option value="cm">Centimeters (cm)</option>
                </select>
            </div>
            <div class="areaField">
                <label for="unitCost">Price / Cost per Sq Unit ($) (Optional):</label>
                <input type="number" id="unitCost" class="areaInput" value="0" min="0" step="any">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_010441d5" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(79, 70, 229, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-calculator"></i> Calculate Area
            </button>
            <button type="button" id="btnResetTool_010441d5" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="areaHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Calculated Surface Area</div>
            <div class="resAreaBig" id="resAreaBig">120.00 sq ft</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resAreaSummary">Rectangle: 12 ft &times; 10 ft &bull; Total Material Cost: $0.00</div>
        </div>

        <!-- Unit Conversions Grid -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-arrow-right-arrow-left" style="color: #059669;"></i> Equivalent Area Conversions:</div>
        <div class="areaStatsGrid">
            <div class="areaStatBox">
                <div class="areaStatLbl">Square Feet (sq ft)</div>
                <div class="areaStatVal" id="stSqFt" style="color: #059669;">120.00 ft²</div>
            </div>
            <div class="areaStatBox">
                <div class="areaStatLbl">Square Meters (sq m)</div>
                <div class="areaStatVal" id="stSqM" style="color: #0284c7;">11.1484 m²</div>
            </div>
            <div class="areaStatBox">
                <div class="areaStatLbl">Acres (ac)</div>
                <div class="areaStatVal" id="stAcres" style="color: #ea580c;">0.00275 ac</div>
            </div>
            <div class="areaStatBox">
                <div class="areaStatLbl">Hectares (ha)</div>
                <div class="areaStatVal" id="stHectares" style="color: #9333ea;">0.00111 ha</div>
            </div>
            <div class="areaStatBox">
                <div class="areaStatLbl">Square Yards (sq yd)</div>
                <div class="areaStatVal" id="stSqYd" style="color: #db2777;">13.3333 yd²</div>
            </div>
            <div class="areaStatBox">
                <div class="areaStatLbl">Square Inches (sq in)</div>
                <div class="areaStatVal" id="stSqIn" style="color: #0d9488;">17,280 in²</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="areaGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #059669;"></i> Standard Area Formulas</h4>
            <ul class="areaGuideList">
                <li><strong>Rectangle:</strong> $\text{Area} = l \times w$.</li>
                <li><strong>Triangle:</strong> $\text{Area} = \frac{1}{2} b \times h$.</li>
                <li><strong>Circle:</strong> $\text{Area} = \pi r^2$.</li>
                <li><strong>Ellipse:</strong> $\text{Area} = \pi a b$ (where $a$ and $b$ are semi-major and semi-minor axes).</li>
                <li><strong>Trapezoid:</strong> $\text{Area} = \frac{a + b}{2} \times h$.</li>
                <li><strong>1 Acre:</strong> $= 43,560 \text{ sq ft} = 4,046.86 \text{ m}^2$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const shapeSelect = document.getElementById('shapeSelect');
    const unitSelect = document.getElementById('unitSelect');
    const unitCost = document.getElementById('unitCost');
    const areaInputsContainer = document.getElementById('areaInputsContainer');

    const resAreaBig = document.getElementById('resAreaBig');
    const resAreaSummary = document.getElementById('resAreaSummary');

    const stSqFt = document.getElementById('stSqFt');
    const stSqM = document.getElementById('stSqM');
    const stAcres = document.getElementById('stAcres');
    const stHectares = document.getElementById('stHectares');
    const stSqYd = document.getElementById('stSqYd');
    const stSqIn = document.getElementById('stSqIn');

    function buildInputs() {
        areaInputsContainer.innerHTML = '';
        const shape = shapeSelect.value;
        const u = unitSelect.value;

        if (shape === 'rectangle') {
            createField('arLength', `Length (${u}):`, 12);
            createField('arWidth', `Width (${u}):`, 10);
        } else if (shape === 'triangle') {
            createField('arBase', `Base (${u}):`, 10);
            createField('arHeight', `Height (${u}):`, 8);
        } else if (shape === 'circle') {
            createField('arRadius', `Radius (${u}):`, 6);
        } else if (shape === 'ellipse') {
            createField('arSemiA', `Semi-Major Axis a (${u}):`, 8);
            createField('arSemiB', `Semi-Minor Axis b (${u}):`, 5);
        } else if (shape === 'trapezoid') {
            createField('arBaseA', `Base a (${u}):`, 8);
            createField('arBaseB', `Base b (${u}):`, 12);
            createField('arHeight', `Height (${u}):`, 6);
        } else if (shape === 'parallelogram') {
            createField('arBase', `Base (${u}):`, 14);
            createField('arHeight', `Height (${u}):`, 7);
        } else if (shape === 'rhombus') {
            createField('arDiag1', `Diagonal 1 (${u}):`, 10);
            createField('arDiag2', `Diagonal 2 (${u}):`, 8);
        }

        calculate();
    }

    function createField(id, label, defaultVal) {
        const div = document.createElement('div');
        div.className = 'areaField';
        div.innerHTML = `
            <label for="${id}">${label}</label>
            <input type="number" id="${id}" class="areaInput" value="${defaultVal}" min="0.001" step="any">
        `;
        areaInputsContainer.appendChild(div);
        div.querySelector('input').addEventListener('input', calculate);
    }

    function calculate() {
        const shape = shapeSelect.value;
        const u = unitSelect.value;
        const costPerUnit = parseFloat(unitCost.value) || 0;

        let rawArea = 0;

        if (shape === 'rectangle') {
            const l = parseFloat(document.getElementById('arLength')?.value) || 0;
            const w = parseFloat(document.getElementById('arWidth')?.value) || 0;
            rawArea = l * w;
        } else if (shape === 'triangle') {
            const b = parseFloat(document.getElementById('arBase')?.value) || 0;
            const h = parseFloat(document.getElementById('arHeight')?.value) || 0;
            rawArea = 0.5 * b * h;
        } else if (shape === 'circle') {
            const r = parseFloat(document.getElementById('arRadius')?.value) || 0;
            rawArea = Math.PI * r * r;
        } else if (shape === 'ellipse') {
            const a = parseFloat(document.getElementById('arSemiA')?.value) || 0;
            const b = parseFloat(document.getElementById('arSemiB')?.value) || 0;
            rawArea = Math.PI * a * b;
        } else if (shape === 'trapezoid') {
            const a = parseFloat(document.getElementById('arBaseA')?.value) || 0;
            const b = parseFloat(document.getElementById('arBaseB')?.value) || 0;
            const h = parseFloat(document.getElementById('arHeight')?.value) || 0;
            rawArea = ((a + b) / 2) * h;
        } else if (shape === 'parallelogram') {
            const b = parseFloat(document.getElementById('arBase')?.value) || 0;
            const h = parseFloat(document.getElementById('arHeight')?.value) || 0;
            rawArea = b * h;
        } else if (shape === 'rhombus') {
            const d1 = parseFloat(document.getElementById('arDiag1')?.value) || 0;
            const d2 = parseFloat(document.getElementById('arDiag2')?.value) || 0;
            rawArea = 0.5 * d1 * d2;
        }

        // Convert to square meters as canonical base
        let sqMeters = 0;
        if (u === 'm') sqMeters = rawArea;
        else if (u === 'ft') sqMeters = rawArea * 0.092903;
        else if (u === 'in') sqMeters = rawArea * 0.00064516;
        else if (u === 'yd') sqMeters = rawArea * 0.836127;
        else if (u === 'cm') sqMeters = rawArea * 0.0001;

        const sqFeet = sqMeters / 0.092903;
        const sqYards = sqMeters / 0.836127;
        const sqInches = sqMeters / 0.00064516;
        const acres = sqFeet / 43560;
        const hectares = sqMeters / 10000;

        const totalCost = costPerUnit > 0 ? (rawArea * costPerUnit).toLocaleString('en-US', { style: 'currency', currency: 'USD' }) : '$0.00';

        resAreaBig.textContent = `${rawArea.toLocaleString('en-US', { maximumFractionDigits: 4 })} sq ${u}`;
        resAreaSummary = `${rawArea.toFixed(2)} ${u}² \u2022 Material Cost @ $${costPerUnit}/${u}² = ${totalCost}`;

        stSqFt.textContent = `${sqFeet.toLocaleString('en-US', { maximumFractionDigits: 4 })} ft²`;
        stSqM.textContent = `${sqMeters.toLocaleString('en-US', { maximumFractionDigits: 4 })} m²`;
        stAcres.textContent = `${acres.toLocaleString('en-US', { maximumFractionDigits: 5 })} ac`;
        stHectares.textContent = `${hectares.toLocaleString('en-US', { maximumFractionDigits: 5 })} ha`;
        stSqYd.textContent = `${sqYards.toLocaleString('en-US', { maximumFractionDigits: 4 })} yd²`;
        stSqIn.textContent = `${sqInches.toLocaleString('en-US', { maximumFractionDigits: 2 })} in²`;
    }

    shapeSelect.addEventListener('change', buildInputs);
    unitSelect.addEventListener('change', buildInputs);
    unitCost.addEventListener('input', calculate);

    buildInputs();

    const btnSubmit = document.getElementById('btnSubmitTool_010441d5');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_010441d5');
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
