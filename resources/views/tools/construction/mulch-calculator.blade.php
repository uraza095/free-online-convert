@extends('layouts.app', ['title' => 'Mulch Calculator - Cubic Yards, Bags & Garden Bed Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .mlchCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .mlchCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .mlchCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(161, 98, 7, 0.15) 0%, rgba(133, 77, 14, 0.15) 100%);
        color: #854d0e;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .mlchCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .mlchCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .mlchCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .mlchTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .mlchTabBtn {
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
    .mlchTabBtn.active {
        background: #fef3c7;
        color: #854d0e;
    }

    /* Form Grids */
    .mlchFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .mlchField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .mlchField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .mlchInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .mlchInput:focus {
        outline: none;
        border-color: #854d0e;
        box-shadow: 0 0 0 3px rgba(161, 98, 7, 0.15);
    }
    .mlchSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }

    /* Hero Banner */
    .mlchHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resMlchBig {
        font-size: 38px;
        font-weight: 900;
        color: #fde047;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .mlchStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .mlchStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .mlchStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .mlchStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .mlchGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .mlchGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="mlchCalcWrap">
    <div class="mlchCalcHeader">
        <div class="mlchCalcBadge"><i class="fas fa-seedling"></i> Garden Bed, Landscaping &amp; Bulk Bags Estimator</div>
        <h1 class="mlchCalcTitle">Mulch Calculator</h1>
        <p class="mlchCalcSub">Calculate the cubic yards, cubic meters, and number of bags (2 cu ft &amp; 3 cu ft) needed for garden beds, tree rings, and landscape coverage.</p>
    </div>

    <div class="mlchCalcCard">
        <!-- Tabs -->
        <div class="mlchTabs">
            <button type="button" class="mlchTabBtn active" id="tabMlchRect"><i class="fas fa-rectangle-wide"></i> Rectangular Garden Bed</button>
            <button type="button" class="mlchTabBtn" id="tabMlchCircle"><i class="fas fa-circle-dot"></i> Circular Bed / Tree Ring</button>
            <button type="button" class="mlchTabBtn" id="tabMlchArea"><i class="fas fa-draw-polygon"></i> Direct Total Bed Area</button>
        </div>

        <!-- Mode 1: Rectangular Form -->
        <div class="mlchFormGrid" id="gridMlchRect">
            <div class="mlchField">
                <label for="bedLength">Garden Bed Length (Feet):</label>
                <input type="number" id="bedLength" class="mlchInput" value="30" min="1" step="any">
            </div>
            <div class="mlchField">
                <label for="bedWidth">Garden Bed Width (Feet):</label>
                <input type="number" id="bedWidth" class="mlchInput" value="8" min="1" step="any">
            </div>
            <div class="mlchField">
                <label for="bedDepth">Mulch Layer Depth (Inches):</label>
                <select id="bedDepth" class="mlchSelect">
                    <option value="1">1 Inch (Annual Refresh / Top Dressing)</option>
                    <option value="2">2 Inches (Standard Flower Beds)</option>
                    <option value="3" selected>3 Inches (Weed Suppression Recommended)</option>
                    <option value="4">4 Inches (Heavy Moisture Retention / Slopes)</option>
                </select>
            </div>
        </div>

        <!-- Mode 2: Circular Form -->
        <div class="mlchFormGrid" id="gridMlchCircle" style="display: none;">
            <div class="mlchField">
                <label for="bedDiameter">Circle Outer Diameter (Feet):</label>
                <input type="number" id="bedDiameter" class="mlchInput" value="12" min="1" step="any">
            </div>
            <div class="mlchField">
                <label for="treeInnerDia">Tree Trunk / Center Cutout (Feet):</label>
                <input type="number" id="treeInnerDia" class="mlchInput" value="2" min="0" step="any">
            </div>
            <div class="mlchField">
                <label for="bedDepthCircle">Mulch Layer Depth (Inches):</label>
                <select id="bedDepthCircle" class="mlchSelect">
                    <option value="1">1 Inch (Top Dressing)</option>
                    <option value="2">2 Inches (Flower Beds)</option>
                    <option value="3" selected>3 Inches (Standard Weed Barrier)</option>
                    <option value="4">4 Inches (Moisture Protection)</option>
                </select>
            </div>
        </div>

        <!-- Mode 3: Direct Area Form -->
        <div class="mlchFormGrid" id="gridMlchArea" style="display: none;">
            <div class="mlchField">
                <label for="directBedArea">Total Bed Area (sq ft):</label>
                <input type="number" id="directBedArea" class="mlchInput" value="240" min="1" step="any">
            </div>
            <div class="mlchField">
                <label for="bedDepthArea">Mulch Layer Depth (Inches):</label>
                <select id="bedDepthArea" class="mlchSelect">
                    <option value="1">1 Inch</option>
                    <option value="2">2 Inches</option>
                    <option value="3" selected>3 Inches (Standard)</option>
                    <option value="4">4 Inches</option>
                </select>
            </div>
        </div>

        <!-- Bag Sizing & Costs Form -->
        <div class="mlchFormGrid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
            <div class="mlchField">
                <label for="mulchType">Mulch Material Type:</label>
                <select id="mulchType" class="mlchSelect">
                    <option value="hardwood" selected>Shredded Hardwood Bark</option>
                    <option value="cedar">Cedar Mulch (Insect Repellent)</option>
                    <option value="pine">Pine Bark Nuggets / Needles</option>
                    <option value="black_dyed">Dyed Color Enhanced (Black / Red / Brown)</option>
                    <option value="rubber">Rubber Playground Mulch</option>
                </select>
            </div>
            <div class="mlchField">
                <label for="costPerBag">Cost per 2 cu ft Bag ($):</label>
                <input type="number" id="costPerBag" class="mlchInput" value="3.95" min="0" step="any">
            </div>
            <div class="mlchField">
                <label for="costPerYard">Bulk Mulch Cost per Yard ($):</label>
                <input type="number" id="costPerYard" class="mlchInput" value="36.00" min="0" step="any">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_6ec287c0" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Mulch
            </button>
            <button type="button" id="btnResetTool_6ec287c0" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="mlchHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroMlchLbl">Total Mulch Volume Required</div>
            <div class="resMlchBig" id="resMlchBig">2.22 cu yd (30 Bags)</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resMlchSummary">Volume: 60.0 cu ft &bull; Bulk Price: $79.92 &bull; Bagged Price (2 cu ft): $118.50</div>
        </div>

        <!-- Metrics Grid -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-boxes-stacked" style="color: #854d0e;"></i> Complete Packaging &amp; Volume Options:</div>
        <div class="mlchStatsGrid">
            <div class="mlchStatBox">
                <div class="mlchStatLbl">Cubic Yards (yd³)</div>
                <div class="mlchStatVal" id="stCuYards" style="color: #854d0e;">2.22 cu yd</div>
            </div>
            <div class="mlchStatBox">
                <div class="mlchStatLbl">2.0 cu ft Retail Bags</div>
                <div class="mlchStatVal" id="stBags2" style="color: #0284c7;">30 Bags</div>
            </div>
            <div class="mlchStatBox">
                <div class="mlchStatLbl">3.0 cu ft Retail Bags</div>
                <div class="mlchStatVal" id="stBags3" style="color: #059669;">20 Bags</div>
            </div>
            <div class="mlchStatBox">
                <div class="mlchStatLbl">Cubic Feet (ft³)</div>
                <div class="mlchStatVal" id="stCuFeet" style="color: #9333ea;">60.00 ft³</div>
            </div>
            <div class="mlchStatBox">
                <div class="mlchStatLbl">Cubic Meters (m³)</div>
                <div class="mlchStatVal" id="stCuMeters" style="color: #db2777;">1.70 m³</div>
            </div>
            <div class="mlchStatBox">
                <div class="mlchStatLbl">Bulk Truckloads (~2 yd³ bed)</div>
                <div class="mlchStatVal" id="stTruckloads" style="color: #0d9488;">1.1 Truckloads</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="mlchGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #854d0e;"></i> Landscaping &amp; Mulching Rule of Thumb</h4>
            <ul class="mlchGuideList">
                <li><strong>The 3-Inch Rule:</strong> A $3"$ mulch depth is optimal for blocking weed seeds from sunlight while preserving sub-soil root moisture.</li>
                <li><strong>Bag to Yard Conversion:</strong> $1\text{ Cubic Yard} = 27\text{ Cubic Feet} = 13.5 \times \text{2-cu-ft bags}$ (or $9 \times \text{3-cu-ft bags}$).</li>
                <li><strong>When to Buy Bulk vs Bagged:</strong> If your project requires more than $2\text{ cubic yards}$ ($> 27\text{ bags}$), ordering bulk delivery from a local nursery is almost always significantly cheaper.</li>
                <li><strong>Keep Clear of Tree Trunks:</strong> Never pile mulch directly against tree bark (avoid "mulch volcanoes"); maintain a $2" - 3"$ air buffer around the trunk flare.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabMlchRect = document.getElementById('tabMlchRect');
    const tabMlchCircle = document.getElementById('tabMlchCircle');
    const tabMlchArea = document.getElementById('tabMlchArea');

    const gridMlchRect = document.getElementById('gridMlchRect');
    const gridMlchCircle = document.getElementById('gridMlchCircle');
    const gridMlchArea = document.getElementById('gridMlchArea');

    const bedDepth = document.getElementById('bedDepth');
    const bedDepthCircle = document.getElementById('bedDepthCircle');
    const bedDepthArea = document.getElementById('bedDepthArea');

    const costPerBag = document.getElementById('costPerBag');
    const costPerYard = document.getElementById('costPerYard');

    const resMlchBig = document.getElementById('resMlchBig');
    const resMlchSummary = document.getElementById('resMlchSummary');

    const stCuYards = document.getElementById('stCuYards');
    const stBags2 = document.getElementById('stBags2');
    const stBags3 = document.getElementById('stBags3');
    const stCuFeet = document.getElementById('stCuFeet');
    const stCuMeters = document.getElementById('stCuMeters');
    const stTruckloads = document.getElementById('stTruckloads');

    let mode = 'rect'; // 'rect', 'circle', 'area'

    function setTab(m) {
        mode = m;
        [tabMlchRect, tabMlchCircle, tabMlchArea].forEach(t => t.classList.remove('active'));
        [gridMlchRect, gridMlchCircle, gridMlchArea].forEach(g => g.style.display = 'none');

        if (m === 'rect') {
            tabMlchRect.classList.add('active');
            gridMlchRect.style.display = 'grid';
        } else if (m === 'circle') {
            tabMlchCircle.classList.add('active');
            gridMlchCircle.style.display = 'grid';
        } else if (m === 'area') {
            tabMlchArea.classList.add('active');
            gridMlchArea.style.display = 'grid';
        }
        calculate();
    }

    tabMlchRect.onclick = () => setTab('rect');
    tabMlchCircle.onclick = () => setTab('circle');
    tabMlchArea.onclick = () => setTab('area');

    function calculate() {
        let cuFt = 0;
        const bagPrice = parseFloat(costPerBag.value) || 0;
        const yardPrice = parseFloat(costPerYard.value) || 0;

        if (mode === 'rect') {
            const l = parseFloat(document.getElementById('bedLength').value) || 0;
            const w = parseFloat(document.getElementById('bedWidth').value) || 0;
            const d = parseFloat(bedDepth.value) || 3;
            cuFt = l * w * (d / 12);
        } else if (mode === 'circle') {
            const outerDia = parseFloat(document.getElementById('bedDiameter').value) || 0;
            const innerDia = parseFloat(document.getElementById('treeInnerDia').value) || 0;
            const d = parseFloat(bedDepthCircle.value) || 3;
            const outerR = outerDia / 2;
            const innerR = innerDia / 2;
            const netArea = (Math.PI * Math.pow(outerR, 2)) - (Math.PI * Math.pow(innerR, 2));
            cuFt = Math.max(0, netArea) * (d / 12);
        } else if (mode === 'area') {
            const area = parseFloat(document.getElementById('directBedArea').value) || 0;
            const d = parseFloat(bedDepthArea.value) || 3;
            cuFt = area * (d / 12);
        }

        const cuYards = cuFt / 27;
        const cuMeters = cuFt * 0.0283168;

        const bags2 = Math.ceil(cuFt / 2.0);
        const bags3 = Math.ceil(cuFt / 3.0);
        const truckloads = cuYards / 2.0; // standard pickup bed holds ~2 cu yd

        const bulkCost = cuYards * yardPrice;
        const bagCost = bags2 * bagPrice;

        resMlchBig.textContent = `${cuYards.toFixed(2)} cu yd (${bags2} Bags)`;
        resMlchSummary.textContent = `Volume: ${cuFt.toFixed(1)} cu ft \u2022 Bulk Price: $${bulkCost.toFixed(2)} \u2022 Bagged Price (2 cu ft): $${bagCost.toFixed(2)}`;

        stCuYards.textContent = `${cuYards.toFixed(2)} cu yd`;
        stBags2.textContent = `${bags2} Bags (2 cu ft)`;
        stBags3.textContent = `${bags3} Bags (3 cu ft)`;
        stCuFeet.textContent = `${cuFt.toFixed(2)} ft³`;
        stCuMeters.textContent = `${cuMeters.toFixed(2)} m³`;
        stTruckloads.textContent = `${truckloads.toFixed(1)} Truckloads`;
    }

    document.querySelectorAll('.mlchInput, .mlchSelect').forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_6ec287c0');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_6ec287c0');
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
