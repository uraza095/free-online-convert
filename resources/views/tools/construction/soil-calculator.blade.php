@extends('layouts.app', ['title' => 'Soil Calculator - Topsoil, Raised Beds, Cubic Yards & Bags Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .soilCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .soilCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .soilCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(120, 53, 15, 0.15) 0%, rgba(69, 26, 3, 0.15) 100%);
        color: #78350f;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .soilCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .soilCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .soilCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .soilTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .soilTabBtn {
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
    .soilTabBtn.active {
        background: #fef3c7;
        color: #78350f;
    }

    /* Form Grids */
    .soilFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .soilField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .soilField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .soilInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .soilInput:focus {
        outline: none;
        border-color: #78350f;
        box-shadow: 0 0 0 3px rgba(120, 53, 15, 0.15);
    }
    .soilSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }

    /* Hero Banner */
    .soilHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resSoilBig {
        font-size: 38px;
        font-weight: 900;
        color: #fcd34d;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .soilStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .soilStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .soilStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .soilStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .soilGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .soilGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="soilCalcWrap">
    <div class="soilCalcHeader">
        <div class="soilCalcBadge"><i class="fas fa-seedling"></i> Topsoil, Raised Beds, Garden Soil &amp; Weight Estimator</div>
        <h1 class="soilCalcTitle">Soil Calculator</h1>
        <p class="soilCalcSub">Calculate soil volume in cubic yards, cubic meters, tons, and bags (1 cu ft, 1.5 cu ft, 40lb) for raised garden beds, lawn topdressing, and planting plots.</p>
    </div>

    <div class="soilCalcCard">
        <!-- Tabs -->
        <div class="soilTabs">
            <button type="button" class="soilTabBtn active" id="tabSoilRect"><i class="fas fa-rectangle-wide"></i> Raised Bed / Rectangular Area</button>
            <button type="button" class="soilTabBtn" id="tabSoilCircle"><i class="fas fa-circle-dot"></i> Circular Planter / Round Plot</button>
            <button type="button" class="soilTabBtn" id="tabSoilLawn"><i class="fas fa-draw-polygon"></i> Direct Lawn Area Topdressing</button>
        </div>

        <!-- Mode 1: Rectangular Form -->
        <div class="soilFormGrid" id="gridSoilRect">
            <div class="soilField">
                <label for="soilLength">Bed Length (Feet):</label>
                <input type="number" id="soilLength" class="soilInput" value="8" min="1" step="any">
            </div>
            <div class="soilField">
                <label for="soilWidth">Bed Width (Feet):</label>
                <input type="number" id="soilWidth" class="soilInput" value="4" min="1" step="any">
            </div>
            <div class="soilField">
                <label for="soilDepth">Soil Depth / Height (Inches):</label>
                <input type="number" id="soilDepth" class="soilInput" value="12" min="1" step="any">
            </div>
            <div class="soilField">
                <label for="numBeds">Number of Identical Beds:</label>
                <input type="number" id="numBeds" class="soilInput" value="2" min="1" step="1">
            </div>
        </div>

        <!-- Mode 2: Circular Form -->
        <div class="soilFormGrid" id="gridSoilCircle" style="display: none;">
            <div class="soilField">
                <label for="soilDiameter">Planter Diameter (Feet):</label>
                <input type="number" id="soilDiameter" class="soilInput" value="6" min="1" step="any">
            </div>
            <div class="soilField">
                <label for="soilDepthCircle">Soil Depth / Height (Inches):</label>
                <input type="number" id="soilDepthCircle" class="soilInput" value="12" min="1" step="any">
            </div>
            <div class="soilField">
                <label for="numPlanters">Number of Planters:</label>
                <input type="number" id="numPlanters" class="soilInput" value="1" min="1" step="1">
            </div>
        </div>

        <!-- Mode 3: Lawn Area Form -->
        <div class="soilFormGrid" id="gridSoilLawn" style="display: none;">
            <div class="soilField">
                <label for="lawnArea">Lawn Area (sq ft):</label>
                <input type="number" id="lawnArea" class="soilInput" value="1000" min="1" step="any">
            </div>
            <div class="soilField">
                <label for="soilDepthLawn">Topdressing Depth (Inches):</label>
                <select id="soilDepthLawn" class="soilSelect">
                    <option value="0.25">¼ Inch (Light Lawn Topdressing / Overseeding)</option>
                    <option value="0.5" selected>½ Inch (Standard Lawn Aeration &amp; Leveling)</option>
                    <option value="1.0">1.0 Inch (Heavy Reseeding / Grade Leveling)</option>
                </select>
            </div>
        </div>

        <!-- Soil Density & Costs Form -->
        <div class="soilFormGrid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
            <div class="soilField">
                <label for="soilType">Soil Blend &amp; Density Type:</label>
                <select id="soilType" class="soilSelect">
                    <option value="2200" selected>Screened Topsoil (2,200 lbs/yd³)</option>
                    <option value="1800">Garden Soil Mix with Compost (1,800 lbs/yd³)</option>
                    <option value="1000">Potting Soil / Peat Moss Blend (1,000 lbs/yd³)</option>
                    <option value="2400">Sandy Loam Mix (2,400 lbs/yd³)</option>
                    <option value="2600">Clay / Heavy Fill Dirt (2,600 lbs/yd³)</option>
                </select>
            </div>
            <div class="soilField">
                <label for="costPerYard">Bulk Soil Cost per Cubic Yard ($):</label>
                <input type="number" id="costPerYard" class="soilInput" value="38.00" min="0" step="any">
            </div>
            <div class="soilField">
                <label for="costPerBag">Cost per 1.5 cu ft Bag ($):</label>
                <input type="number" id="costPerBag" class="soilInput" value="6.50" min="0" step="any">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_2754c400" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Soil
            </button>
            <button type="button" id="btnResetTool_2754c400" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="soilHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroSoilLbl">Total Soil Required (with 10% Settling)</div>
            <div class="resSoilBig" id="resSoilBig">2.61 cu yd (2.87 Tons)</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSoilSummary">Volume: 70.40 cu ft &bull; 1.5 cu ft Bags: 47 Bags &bull; Est. Bulk Cost: $99.18</div>
        </div>

        <!-- Metrics Grid -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-boxes-stacked" style="color: #78350f;"></i> Complete Soil Breakdown &amp; Bags:</div>
        <div class="soilStatsGrid">
            <div class="soilStatBox">
                <div class="soilStatLbl">Cubic Yards (yd³)</div>
                <div class="soilStatVal" id="stCuYards" style="color: #78350f;">2.61 cu yd</div>
            </div>
            <div class="soilStatBox">
                <div class="soilStatLbl">1.5 cu ft Soil Bags</div>
                <div class="soilStatVal" id="stBags15" style="color: #0284c7;">47 Bags</div>
            </div>
            <div class="soilStatBox">
                <div class="soilStatLbl">1.0 cu ft Soil Bags</div>
                <div class="soilStatVal" id="stBags10" style="color: #059669;">71 Bags</div>
            </div>
            <div class="soilStatBox">
                <div class="soilStatLbl">Total Weight (Tons)</div>
                <div class="soilStatVal" id="stTons" style="color: #ea580c;">2.87 Tons (5,742 lbs)</div>
            </div>
            <div class="soilStatBox">
                <div class="soilStatLbl">Cubic Meters (m³)</div>
                <div class="soilStatVal" id="stCuMeters" style="color: #9333ea;">1.99 m³</div>
            </div>
            <div class="soilStatBox">
                <div class="soilStatLbl">Estimated Bulk Purchase Cost</div>
                <div class="soilStatVal" id="stTotalCost" style="color: #0d9488;">$99.18</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="soilGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #78350f;"></i> Raised Bed Soil Mix Recipe ("Mel's Mix")</h4>
            <ul class="soilGuideList">
                <li><strong>Optimal Raised Bed Blend:</strong> For vegetable gardens, mix $\frac{1}{3}$ Compost (nutrient rich), $\frac{1}{3}$ Peat Moss / Coco Coir (moisture sponge), and $\frac{1}{3}$ Coarse Vermiculite (aeration).</li>
                <li><strong>Settling Allowance:</strong> Organic garden soil settles and compacts $10\% - 15\%$ after initial watering. Order $10\%$ extra to fill beds to the top rim.</li>
                <li><strong>Bulk Savings:</strong> Any garden bed project needing more than $1\text{ cubic yard}$ ($> 18\text{ bags}$) is far cheaper purchased as bulk topsoil/compost blend.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabSoilRect = document.getElementById('tabSoilRect');
    const tabSoilCircle = document.getElementById('tabSoilCircle');
    const tabSoilLawn = document.getElementById('tabSoilLawn');

    const gridSoilRect = document.getElementById('gridSoilRect');
    const gridSoilCircle = document.getElementById('gridSoilCircle');
    const gridSoilLawn = document.getElementById('gridSoilLawn');

    const soilType = document.getElementById('soilType');
    const costPerYard = document.getElementById('costPerYard');
    const costPerBag = document.getElementById('costPerBag');

    const resSoilBig = document.getElementById('resSoilBig');
    const resSoilSummary = document.getElementById('resSoilSummary');

    const stCuYards = document.getElementById('stCuYards');
    const stBags15 = document.getElementById('stBags15');
    const stBags10 = document.getElementById('stBags10');
    const stTons = document.getElementById('stTons');
    const stCuMeters = document.getElementById('stCuMeters');
    const stTotalCost = document.getElementById('stTotalCost');

    let mode = 'rect'; // 'rect', 'circle', 'lawn'

    function setTab(m) {
        mode = m;
        [tabSoilRect, tabSoilCircle, tabSoilLawn].forEach(t => t.classList.remove('active'));
        [gridSoilRect, gridSoilCircle, gridSoilLawn].forEach(g => g.style.display = 'none');

        if (m === 'rect') {
            tabSoilRect.classList.add('active');
            gridSoilRect.style.display = 'grid';
        } else if (m === 'circle') {
            tabSoilCircle.classList.add('active');
            gridSoilCircle.style.display = 'grid';
        } else if (m === 'lawn') {
            tabSoilLawn.classList.add('active');
            gridSoilLawn.style.display = 'grid';
        }
        calculate();
    }

    tabSoilRect.onclick = () => setTab('rect');
    tabSoilCircle.onclick = () => setTab('circle');
    tabSoilLawn.onclick = () => setTab('lawn');

    function calculate() {
        let cuFt = 0;
        const densityLbsPerYd3 = parseFloat(soilType.value) || 2200;
        const pricePerYd = parseFloat(costPerYard.value) || 0;
        const pricePerB = parseFloat(costPerBag.value) || 0;

        if (mode === 'rect') {
            const l = parseFloat(document.getElementById('soilLength').value) || 0;
            const w = parseFloat(document.getElementById('soilWidth').value) || 0;
            const d = parseFloat(document.getElementById('soilDepth').value) || 0;
            const q = parseInt(document.getElementById('numBeds').value) || 1;
            cuFt = l * w * (d / 12) * q;
        } else if (mode === 'circle') {
            const dia = parseFloat(document.getElementById('soilDiameter').value) || 0;
            const d = parseFloat(document.getElementById('soilDepthCircle').value) || 0;
            const q = parseInt(document.getElementById('numPlanters').value) || 1;
            const r = dia / 2;
            cuFt = Math.PI * Math.pow(r, 2) * (d / 12) * q;
        } else if (mode === 'lawn') {
            const area = parseFloat(document.getElementById('lawnArea').value) || 0;
            const d = parseFloat(document.getElementById('soilDepthLawn').value) || 0.5;
            cuFt = area * (d / 12);
        }

        // Add standard 10% settling factor
        const totalCuFt = cuFt * 1.10;
        const cuYards = totalCuFt / 27;
        const cuMeters = totalCuFt * 0.0283168;

        const totalLbs = cuYards * densityLbsPerYd3;
        const tons = totalLbs / 2000;

        const bags15 = Math.ceil(totalCuFt / 1.5);
        const bags10 = Math.ceil(totalCuFt / 1.0);

        const totalBulkCost = cuYards * pricePerYd;
        const totalBagCost = bags15 * pricePerB;

        resSoilBig.textContent = `${cuYards.toFixed(2)} cu yd (${tons.toFixed(2)} Tons)`;
        resSoilSummary.textContent = `Volume: ${totalCuFt.toFixed(2)} cu ft \u2022 1.5 cu ft Bags: ${bags15} Bags \u2022 Est. Bulk Cost: $${totalBulkCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

        stCuYards.textContent = `${cuYards.toFixed(2)} cu yd`;
        stBags15.textContent = `${bags15} Bags (1.5 cu ft)`;
        stBags10.textContent = `${bags10} Bags (1.0 cu ft)`;
        stTons.textContent = `${tons.toFixed(2)} Tons (${totalLbs.toFixed(0)} lbs)`;
        stCuMeters.textContent = `${cuMeters.toFixed(2)} m³`;
        stTotalCost.textContent = `$${totalBulkCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
    }

    document.querySelectorAll('.soilInput, .soilSelect').forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_2754c400');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_2754c400');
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
