@extends('layouts.app', ['title' => 'Surface Area Calculator - 3D Solids & Paint Coating Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .saCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .saCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .saCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(236, 72, 153, 0.15) 0%, rgba(219, 39, 119, 0.15) 100%);
        color: #db2777;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .saCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .saCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .saCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Shape Selector */
    .saSelectWrap {
        margin-bottom: 20px;
    }
    .saSelect {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #cbd5e1;
        border-radius: 12px;
        font-size: 15px;
        font-weight: 700;
        background: #f8fafc;
        color: #0f172a;
    }
    .saSelect:focus {
        outline: none;
        border-color: #db2777;
        box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.15);
    }

    /* Form Grids */
    .saFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .saField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .saField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .saInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .saInput:focus {
        outline: none;
        border-color: #db2777;
        box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.15);
    }

    /* Hero Banner */
    .saHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resSaBig {
        font-size: 38px;
        font-weight: 900;
        color: #f472b6;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .saStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .saStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .saStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .saStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .saGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .saGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="saCalcWrap">
    <div class="saCalcHeader">
        <div class="saCalcBadge"><i class="fas fa-layer-group"></i> 3D Total &amp; Lateral Surface Area Engine</div>
        <h1 class="saCalcTitle">Surface Area Calculator</h1>
        <p class="saCalcSub">Calculate total surface area, lateral area, base area, and paint coating requirements for common 3D solids.</p>
    </div>

    <div class="saCalcCard">
        <!-- Shape Dropdown -->
        <div class="saSelectWrap">
            <label for="shapeSelect" style="font-size: 12.5px; font-weight: 800; color: #334155; display: block; margin-bottom: 6px;">Select 3D Geometric Solid:</label>
            <select id="shapeSelect" class="saSelect">
                <option value="cylinder">Cylinder</option>
                <option value="cuboid">Rectangular Prism / Box</option>
                <option value="sphere">Sphere</option>
                <option value="cone">Cone</option>
                <option value="cube">Cube</option>
                <option value="pyramid">Square Base Pyramid</option>
                <option value="capsule">Capsule</option>
                <option value="torus">Torus (Donut)</option>
            </select>
        </div>

        <!-- Dynamic Inputs Container -->
        <div class="saFormGrid" id="saInputsContainer">
            <!-- Inputs populated dynamically -->
        </div>

        <!-- Unit & Paint Grid -->
        <div class="saFormGrid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
            <div class="saField">
                <label for="unitSelect">Input Measurement Unit:</label>
                <select id="unitSelect" class="saSelect">
                    <option value="ft" selected>Feet (ft)</option>
                    <option value="m">Meters (m)</option>
                    <option value="in">Inches (in)</option>
                    <option value="cm">Centimeters (cm)</option>
                    <option value="yd">Yards (yd)</option>
                </select>
            </div>
            <div class="saField">
                <label for="paintCoats">Number of Paint / Primer Coats:</label>
                <input type="number" id="paintCoats" class="saInput" value="1" min="1" max="10" step="1">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_9e8656bf" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(79, 70, 229, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-calculator"></i> Calculate Surface Area
            </button>
            <button type="button" id="btnResetTool_9e8656bf" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="saHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Total Surface Area (TSA)</div>
            <div class="resSaBig" id="resSaBig">351.86 sq ft</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSaSummary">Cylinder: r = 4 ft, h = 10 ft &bull; Paint Needed: ~1.0 Gallons (at 350 sq ft/gal)</div>
        </div>

        <!-- Metrics Grid -->
        <div class="saStatsGrid">
            <div class="saStatBox">
                <div class="saStatLbl">Total Surface Area (TSA)</div>
                <div class="saStatVal" id="stTsa" style="color: #db2777;">351.86 ft²</div>
            </div>
            <div class="saStatBox">
                <div class="saStatLbl">Lateral Surface Area (LSA)</div>
                <div class="saStatVal" id="stLsa" style="color: #0284c7;">251.33 ft²</div>
            </div>
            <div class="saStatBox">
                <div class="saStatLbl">Base Area (Top + Bottom)</div>
                <div class="saStatVal" id="stBases" style="color: #059669;">100.53 ft²</div>
            </div>
            <div class="saStatBox">
                <div class="saStatLbl">Paint Estimator (1 Coat)</div>
                <div class="saStatVal" id="stPaint" style="color: #ea580c;">1.0 Gallon(s)</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="saGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #db2777;"></i> Surface Area Formulas</h4>
            <ul class="saGuideList">
                <li><strong>Cylinder:</strong> $\text{TSA} = 2\pi r(r + h)$, $\text{LSA} = 2\pi rh$.</li>
                <li><strong>Rectangular Prism:</strong> $\text{TSA} = 2(lw + lh + wh)$.</li>
                <li><strong>Sphere:</strong> $\text{TSA} = 4\pi r^2$.</li>
                <li><strong>Cone:</strong> $\text{TSA} = \pi r(r + l)$ where slant height $l = \sqrt{r^2 + h^2}$.</li>
                <li><strong>Paint Coverage Rule of Thumb:</strong> 1 US Gallon of paint typically covers $\approx 350 - 400 \text{ sq ft}$ ($32.5 \text{ m}^2$) of surface.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const shapeSelect = document.getElementById('shapeSelect');
    const unitSelect = document.getElementById('unitSelect');
    const paintCoats = document.getElementById('paintCoats');
    const saInputsContainer = document.getElementById('saInputsContainer');

    const resSaBig = document.getElementById('resSaBig');
    const resSaSummary = document.getElementById('resSaSummary');

    const stTsa = document.getElementById('stTsa');
    const stLsa = document.getElementById('stLsa');
    const stBases = document.getElementById('stBases');
    const stPaint = document.getElementById('stPaint');

    function buildInputs() {
        saInputsContainer.innerHTML = '';
        const shape = shapeSelect.value;
        const u = unitSelect.value;

        if (shape === 'cylinder') {
            createField('saRadius', `Radius (${u}):`, 4);
            createField('saHeight', `Height (${u}):`, 10);
        } else if (shape === 'cuboid') {
            createField('saLength', `Length (${u}):`, 10);
            createField('saWidth', `Width (${u}):`, 8);
            createField('saHeight', `Height (${u}):`, 6);
        } else if (shape === 'sphere') {
            createField('saRadius', `Radius (${u}):`, 5);
        } else if (shape === 'cone') {
            createField('saRadius', `Radius (${u}):`, 4);
            createField('saHeight', `Height (${u}):`, 9);
        } else if (shape === 'cube') {
            createField('saSide', `Side Length (${u}):`, 5);
        } else if (shape === 'pyramid') {
            createField('saBase', `Base Side (${u}):`, 6);
            createField('saHeight', `Height (${u}):`, 8);
        } else if (shape === 'capsule') {
            createField('saRadius', `Radius (${u}):`, 3);
            createField('saCylH', `Cylinder Height (${u}):`, 8);
        } else if (shape === 'torus') {
            createField('saMajorR', `Major Radius R (${u}):`, 8);
            createField('saMinorR', `Minor Radius r (${u}):`, 2);
        }

        calculate();
    }

    function createField(id, label, defaultVal) {
        const div = document.createElement('div');
        div.className = 'saField';
        div.innerHTML = `
            <label for="${id}">${label}</label>
            <input type="number" id="${id}" class="saInput" value="${defaultVal}" min="0.001" step="any">
        `;
        saInputsContainer.appendChild(div);
        div.querySelector('input').addEventListener('input', calculate);
    }

    function calculate() {
        const shape = shapeSelect.value;
        const u = unitSelect.value;
        const coats = Math.max(1, parseInt(paintCoats.value) || 1);

        let tsa = 0;
        let lsa = 0;
        let baseArea = 0;

        if (shape === 'cylinder') {
            const r = parseFloat(document.getElementById('saRadius')?.value) || 0;
            const h = parseFloat(document.getElementById('saHeight')?.value) || 0;
            lsa = 2 * Math.PI * r * h;
            baseArea = 2 * (Math.PI * r * r);
            tsa = lsa + baseArea;
        } else if (shape === 'cuboid') {
            const l = parseFloat(document.getElementById('saLength')?.value) || 0;
            const w = parseFloat(document.getElementById('saWidth')?.value) || 0;
            const h = parseFloat(document.getElementById('saHeight')?.value) || 0;
            lsa = 2 * (l * h + w * h);
            baseArea = 2 * (l * w);
            tsa = lsa + baseArea;
        } else if (shape === 'sphere') {
            const r = parseFloat(document.getElementById('saRadius')?.value) || 0;
            tsa = 4 * Math.PI * r * r;
            lsa = tsa;
            baseArea = 0;
        } else if (shape === 'cone') {
            const r = parseFloat(document.getElementById('saRadius')?.value) || 0;
            const h = parseFloat(document.getElementById('saHeight')?.value) || 0;
            const slantL = Math.sqrt(r * r + h * h);
            lsa = Math.PI * r * slantL;
            baseArea = Math.PI * r * r;
            tsa = lsa + baseArea;
        } else if (shape === 'cube') {
            const a = parseFloat(document.getElementById('saSide')?.value) || 0;
            tsa = 6 * a * a;
            lsa = 4 * a * a;
            baseArea = 2 * a * a;
        } else if (shape === 'pyramid') {
            const b = parseFloat(document.getElementById('saBase')?.value) || 0;
            const h = parseFloat(document.getElementById('saHeight')?.value) || 0;
            const slantH = Math.sqrt((b / 2) * (b / 2) + h * h);
            lsa = 2 * b * slantH;
            baseArea = b * b;
            tsa = lsa + baseArea;
        } else if (shape === 'capsule') {
            const r = parseFloat(document.getElementById('saRadius')?.value) || 0;
            const h = parseFloat(document.getElementById('saCylH')?.value) || 0;
            tsa = 4 * Math.PI * r * r + 2 * Math.PI * r * h;
            lsa = 2 * Math.PI * r * h;
            baseArea = 4 * Math.PI * r * r;
        } else if (shape === 'torus') {
            const R = parseFloat(document.getElementById('saMajorR')?.value) || 0;
            const r = parseFloat(document.getElementById('saMinorR')?.value) || 0;
            tsa = 4 * Math.PI * Math.PI * R * r;
            lsa = tsa;
            baseArea = 0;
        }

        // Convert to sq ft for paint estimation (1 gal ~ 350 sq ft)
        let sqFeet = 0;
        if (u === 'ft') sqFeet = tsa;
        else if (u === 'm') sqFeet = tsa / 0.092903;
        else if (u === 'in') sqFeet = tsa / 144;
        else if (u === 'cm') sqFeet = tsa / 929.03;
        else if (u === 'yd') sqFeet = tsa * 9;

        const gallonsNeeded = (sqFeet * coats) / 350;

        resSaBig.textContent = `${tsa.toLocaleString('en-US', { maximumFractionDigits: 4 })} sq ${u}`;
        resSaSummary = `Total Surface Area \u2022 Paint Required (${coats} coat${coats > 1 ? 's' : ''}): ~${gallonsNeeded.toFixed(2)} US Gallons`;

        stTsa.textContent = `${tsa.toLocaleString('en-US', { maximumFractionDigits: 4 })} ${u}²`;
        stLsa.textContent = `${lsa.toLocaleString('en-US', { maximumFractionDigits: 4 })} ${u}²`;
        stBases.textContent = `${baseArea.toLocaleString('en-US', { maximumFractionDigits: 4 })} ${u}²`;
        stPaint.textContent = `~${gallonsNeeded.toFixed(2)} Gal (${(gallonsNeeded * 3.78541).toFixed(2)} L)`;
    }

    shapeSelect.addEventListener('change', buildInputs);
    unitSelect.addEventListener('change', buildInputs);
    paintCoats.addEventListener('input', calculate);

    buildInputs();

    const btnSubmit = document.getElementById('btnSubmitTool_9e8656bf');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_9e8656bf');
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
