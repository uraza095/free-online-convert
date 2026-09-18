@extends('layouts.app', ['title' => 'Volume Calculator - 3D Solids & Fluid Tank Capacity', 'platforms' => $platforms])

@section('content')
<style>
    .volCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .volCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .volCalcBadge {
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
    .volCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .volCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .volCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Shape Selector */
    .volSelectWrap {
        margin-bottom: 20px;
    }
    .volSelect {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #cbd5e1;
        border-radius: 12px;
        font-size: 15px;
        font-weight: 700;
        background: #f8fafc;
        color: #0f172a;
    }
    .volSelect:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
    }

    /* Form Grids */
    .volFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .volField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .volField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .volInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .volInput:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
    }

    /* Hero Banner */
    .volHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resVolBig {
        font-size: 38px;
        font-weight: 900;
        color: #818cf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .volStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .volStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .volStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .volStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .volGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .volGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="volCalcWrap">
    <div class="volCalcHeader">
        <div class="volCalcBadge"><i class="fas fa-cube"></i> 3D Solid Volume &amp; Tank Capacity Engine</div>
        <h1 class="volCalcTitle">Volume Calculator</h1>
        <p class="volCalcSub">Calculate volume for 3D geometric shapes, containers, and tanks with instant liquid capacity conversions across Liters, Gallons, and cubic units.</p>
    </div>

    <div class="volCalcCard">
        <!-- Shape Dropdown -->
        <div class="volSelectWrap">
            <label for="shapeSelect" style="font-size: 12.5px; font-weight: 800; color: #334155; display: block; margin-bottom: 6px;">Select 3D Geometric Solid:</label>
            <select id="shapeSelect" class="volSelect">
                <option value="cylinder">Cylinder / Pipe</option>
                <option value="cuboid">Rectangular Prism / Tank</option>
                <option value="sphere">Sphere</option>
                <option value="cone">Cone</option>
                <option value="cube">Cube</option>
                <option value="pyramid">Square Base Pyramid</option>
                <option value="ellipsoid">Ellipsoid</option>
                <option value="torus">Torus (Donut)</option>
            </select>
        </div>

        <!-- Dynamic Inputs Container -->
        <div class="volFormGrid" id="volInputsContainer">
            <!-- Inputs populated dynamically -->
        </div>

        <!-- Unit Selector -->
        <div class="volFormGrid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
            <div class="volField">
                <label for="unitSelect">Input Measurement Unit:</label>
                <select id="unitSelect" class="volSelect">
                    <option value="m">Meters (m)</option>
                    <option value="ft" selected>Feet (ft)</option>
                    <option value="in">Inches (in)</option>
                    <option value="cm">Centimeters (cm)</option>
                    <option value="yd">Yards (yd)</option>
                </select>
            </div>
            <div class="volField">
                <label for="liquidPercent">Tank Fill Percentage (%):</label>
                <input type="number" id="liquidPercent" class="volInput" value="100" min="0" max="100" step="1">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_4bede94b" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(79, 70, 229, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-calculator"></i> Calculate Volume
            </button>
            <button type="button" id="btnResetTool_4bede94b" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="volHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Total Geometric Volume</div>
            <div class="resVolBig" id="resVolBig">502.65 cu ft</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resVolSummary">Cylinder: r = 4 ft, h = 10 ft &bull; Fluid Capacity: 3,760.1 US Gallons</div>
        </div>

        <!-- Capacity Conversions Grid -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-faucet-drip" style="color: #4f46e5;"></i> Equivalent Fluid &amp; Metric Capacities:</div>
        <div class="volStatsGrid">
            <div class="volStatBox">
                <div class="volStatLbl">US Liquid Gallons (gal)</div>
                <div class="volStatVal" id="stGallons" style="color: #4f46e5;">3,760.1 gal</div>
            </div>
            <div class="volStatBox">
                <div class="volStatLbl">Liters (L)</div>
                <div class="volStatVal" id="stLiters" style="color: #0284c7;">14,233.5 L</div>
            </div>
            <div class="volStatBox">
                <div class="volStatLbl">Cubic Meters (m³)</div>
                <div class="volStatVal" id="stCubicM" style="color: #059669;">14.2335 m³</div>
            </div>
            <div class="volStatBox">
                <div class="volStatLbl">Cubic Feet (ft³)</div>
                <div class="volStatVal" id="stCubicFt" style="color: #ea580c;">502.65 ft³</div>
            </div>
            <div class="volStatBox">
                <div class="volStatLbl">Cubic Yards (yd³)</div>
                <div class="volStatVal" id="stCubicYd" style="color: #db2777;">18.617 yd³</div>
            </div>
            <div class="volStatBox">
                <div class="volStatLbl">Oil Barrels (bbl)</div>
                <div class="volStatVal" id="stBarrels" style="color: #0d9488;">89.53 bbl</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="volGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #4f46e5;"></i> 3D Volume Formulas</h4>
            <ul class="volGuideList">
                <li><strong>Cylinder:</strong> $V = \pi r^2 h$.</li>
                <li><strong>Rectangular Prism:</strong> $V = l \times w \times h$.</li>
                <li><strong>Sphere:</strong> $V = \frac{4}{3}\pi r^3$.</li>
                <li><strong>Cone:</strong> $V = \frac{1}{3}\pi r^2 h$.</li>
                <li><strong>1 Cubic Meter ($1\text{ m}^3$):</strong> $= 1,000 \text{ Liters} = 264.172 \text{ US Gallons} = 35.3147 \text{ cu ft}$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const shapeSelect = document.getElementById('shapeSelect');
    const unitSelect = document.getElementById('unitSelect');
    const liquidPercent = document.getElementById('liquidPercent');
    const volInputsContainer = document.getElementById('volInputsContainer');

    const resVolBig = document.getElementById('resVolBig');
    const resVolSummary = document.getElementById('resVolSummary');

    const stGallons = document.getElementById('stGallons');
    const stLiters = document.getElementById('stLiters');
    const stCubicM = document.getElementById('stCubicM');
    const stCubicFt = document.getElementById('stCubicFt');
    const stCubicYd = document.getElementById('stCubicYd');
    const stBarrels = document.getElementById('stBarrels');

    function buildInputs() {
        volInputsContainer.innerHTML = '';
        const shape = shapeSelect.value;
        const u = unitSelect.value;

        if (shape === 'cylinder') {
            createField('vlRadius', `Radius (${u}):`, 4);
            createField('vlHeight', `Height (${u}):`, 10);
        } else if (shape === 'cuboid') {
            createField('vlLength', `Length (${u}):`, 10);
            createField('vlWidth', `Width (${u}):`, 8);
            createField('vlHeight', `Height (${u}):`, 6);
        } else if (shape === 'sphere') {
            createField('vlRadius', `Radius (${u}):`, 5);
        } else if (shape === 'cone') {
            createField('vlRadius', `Radius (${u}):`, 4);
            createField('vlHeight', `Height (${u}):`, 9);
        } else if (shape === 'cube') {
            createField('vlSide', `Side Length (${u}):`, 5);
        } else if (shape === 'pyramid') {
            createField('vlBase', `Base Side (${u}):`, 6);
            createField('vlHeight', `Height (${u}):`, 8);
        } else if (shape === 'ellipsoid') {
            createField('vlAxisA', `Semi-Axis a (${u}):`, 6);
            createField('vlAxisB', `Semi-Axis b (${u}):`, 4);
            createField('vlAxisC', `Semi-Axis c (${u}):`, 3);
        } else if (shape === 'torus') {
            createField('vlMajorR', `Major Radius R (${u}):`, 8);
            createField('vlMinorR', `Minor Radius r (${u}):`, 2);
        }

        calculate();
    }

    function createField(id, label, defaultVal) {
        const div = document.createElement('div');
        div.className = 'volField';
        div.innerHTML = `
            <label for="${id}">${label}</label>
            <input type="number" id="${id}" class="volInput" value="${defaultVal}" min="0.001" step="any">
        `;
        volInputsContainer.appendChild(div);
        div.querySelector('input').addEventListener('input', calculate);
    }

    function calculate() {
        const shape = shapeSelect.value;
        const u = unitSelect.value;
        const fillPct = Math.min(100, Math.max(0, parseFloat(liquidPercent.value) || 100)) / 100;

        let totalVol = 0;

        if (shape === 'cylinder') {
            const r = parseFloat(document.getElementById('vlRadius')?.value) || 0;
            const h = parseFloat(document.getElementById('vlHeight')?.value) || 0;
            totalVol = Math.PI * r * r * h;
        } else if (shape === 'cuboid') {
            const l = parseFloat(document.getElementById('vlLength')?.value) || 0;
            const w = parseFloat(document.getElementById('vlWidth')?.value) || 0;
            const h = parseFloat(document.getElementById('vlHeight')?.value) || 0;
            totalVol = l * w * h;
        } else if (shape === 'sphere') {
            const r = parseFloat(document.getElementById('vlRadius')?.value) || 0;
            totalVol = (4 / 3) * Math.PI * Math.pow(r, 3);
        } else if (shape === 'cone') {
            const r = parseFloat(document.getElementById('vlRadius')?.value) || 0;
            const h = parseFloat(document.getElementById('vlHeight')?.value) || 0;
            totalVol = (1 / 3) * Math.PI * r * r * h;
        } else if (shape === 'cube') {
            const a = parseFloat(document.getElementById('vlSide')?.value) || 0;
            totalVol = Math.pow(a, 3);
        } else if (shape === 'pyramid') {
            const b = parseFloat(document.getElementById('vlBase')?.value) || 0;
            const h = parseFloat(document.getElementById('vlHeight')?.value) || 0;
            totalVol = (1 / 3) * (b * b) * h;
        } else if (shape === 'ellipsoid') {
            const a = parseFloat(document.getElementById('vlAxisA')?.value) || 0;
            const b = parseFloat(document.getElementById('vlAxisB')?.value) || 0;
            const c = parseFloat(document.getElementById('vlAxisC')?.value) || 0;
            totalVol = (4 / 3) * Math.PI * a * b * c;
        } else if (shape === 'torus') {
            const R = parseFloat(document.getElementById('vlMajorR')?.value) || 0;
            const r = parseFloat(document.getElementById('vlMinorR')?.value) || 0;
            totalVol = 2 * Math.PI * Math.PI * R * r * r;
        }

        const effectiveVol = totalVol * fillPct;

        // Canonical cubic meters
        let cubicMeters = 0;
        if (u === 'm') cubicMeters = effectiveVol;
        else if (u === 'ft') cubicMeters = effectiveVol * 0.0283168;
        else if (u === 'in') cubicMeters = effectiveVol * 0.000016387;
        else if (u === 'cm') cubicMeters = effectiveVol * 0.000001;
        else if (u === 'yd') cubicMeters = effectiveVol * 0.764555;

        const liters = cubicMeters * 1000;
        const gallons = cubicMeters * 264.172;
        const cubicFeet = cubicMeters / 0.0283168;
        const cubicYards = cubicMeters / 0.764555;
        const barrels = gallons / 42;

        resVolBig.textContent = `${effectiveVol.toLocaleString('en-US', { maximumFractionDigits: 4 })} cu ${u}`;
        resVolSummary = `Total Solid Volume = ${totalVol.toFixed(2)} ${u}³ \u2022 ${fillPct < 1 ? `Filled (${(fillPct*100).toFixed(0)}%): ` : ''}${liters.toLocaleString('en-US', { maximumFractionDigits: 1 })} Liters`;

        stGallons.textContent = `${gallons.toLocaleString('en-US', { maximumFractionDigits: 1 })} gal`;
        stLiters.textContent = `${liters.toLocaleString('en-US', { maximumFractionDigits: 1 })} L`;
        stCubicM.textContent = `${cubicMeters.toLocaleString('en-US', { maximumFractionDigits: 4 })} m³`;
        stCubicFt.textContent = `${cubicFeet.toLocaleString('en-US', { maximumFractionDigits: 2 })} ft³`;
        stCubicYd.textContent = `${cubicYards.toLocaleString('en-US', { maximumFractionDigits: 3 })} yd³`;
        stBarrels.textContent = `${barrels.toLocaleString('en-US', { maximumFractionDigits: 2 })} bbl`;
    }

    shapeSelect.addEventListener('change', buildInputs);
    unitSelect.addEventListener('change', buildInputs);
    liquidPercent.addEventListener('input', calculate);

    buildInputs();

    const btnSubmit = document.getElementById('btnSubmitTool_4bede94b');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_4bede94b');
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
