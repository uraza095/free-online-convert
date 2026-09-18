@extends('layouts.app', ['title' => 'Concrete Calculator - Slabs, Footers, Columns & Bag Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .concCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .concCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .concCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(234, 88, 12, 0.15) 0%, rgba(194, 65, 12, 0.15) 100%);
        color: #ea580c;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .concCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .concCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .concCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .concTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .concTabBtn {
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
    .concTabBtn.active {
        background: #ffedd5;
        color: #ea580c;
    }

    /* Form Grids */
    .concFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .concField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .concField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .concInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .concInput:focus {
        outline: none;
        border-color: #ea580c;
        box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.15);
    }
    .concSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }

    /* Hero Banner */
    .concHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resConcBig {
        font-size: 38px;
        font-weight: 900;
        color: #fb923c;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .concStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .concStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .concStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .concStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .concGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .concGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="concCalcWrap">
    <div class="concCalcHeader">
        <div class="concCalcBadge"><i class="fas fa-helmet-safety"></i> Slabs, Footers, Columns &amp; Premix Bag Estimator</div>
        <h1 class="concCalcTitle">Concrete Calculator</h1>
        <p class="concCalcSub">Calculate exact cubic yards, cubic meters, and number of premix bags (40lb, 60lb, 80lb) needed for concrete slabs, footings, round columns, and walls.</p>
    </div>

    <div class="concCalcCard">
        <!-- Tabs -->
        <div class="concTabs">
            <button type="button" class="concTabBtn active" id="tabConcSlab"><i class="fas fa-square"></i> Slab / Rectangular Pour</button>
            <button type="button" class="concTabBtn" id="tabConcColumn"><i class="fas fa-circle-dot"></i> Round Column / Sonotube</button>
            <button type="button" class="concTabBtn" id="tabConcWall"><i class="fas fa-cubes"></i> Concrete Block Wall</button>
        </div>

        <!-- Mode 1: Slab Form -->
        <div class="concFormGrid" id="gridConcSlab">
            <div class="concField">
                <label for="slabLength">Length (Feet):</label>
                <input type="number" id="slabLength" class="concInput" value="20" min="0.1" step="any">
            </div>
            <div class="concField">
                <label for="slabWidth">Width (Feet):</label>
                <input type="number" id="slabWidth" class="concInput" value="10" min="0.1" step="any">
            </div>
            <div class="concField">
                <label for="slabThick">Thickness / Depth (Inches):</label>
                <input type="number" id="slabThick" class="concInput" value="4" min="0.5" step="any">
            </div>
            <div class="concField">
                <label for="slabQuantity">Number of Slabs:</label>
                <input type="number" id="slabQuantity" class="concInput" value="1" min="1" step="1">
            </div>
        </div>

        <!-- Mode 2: Column Form -->
        <div class="concFormGrid" id="gridConcColumn" style="display: none;">
            <div class="concField">
                <label for="colDiameter">Diameter (Inches):</label>
                <input type="number" id="colDiameter" class="concInput" value="12" min="1" step="any">
            </div>
            <div class="concField">
                <label for="colHeight">Height / Depth (Feet):</label>
                <input type="number" id="colHeight" class="concInput" value="4" min="0.5" step="any">
            </div>
            <div class="concField">
                <label for="colQuantity">Number of Columns:</label>
                <input type="number" id="colQuantity" class="concInput" value="4" min="1" step="1">
            </div>
        </div>

        <!-- Mode 3: Wall Form -->
        <div class="concFormGrid" id="gridConcWall" style="display: none;">
            <div class="concField">
                <label for="wallLength">Wall Length (Feet):</label>
                <input type="number" id="wallLength" class="concInput" value="24" min="1" step="any">
            </div>
            <div class="concField">
                <label for="wallHeight">Wall Height (Feet):</label>
                <input type="number" id="wallHeight" class="concInput" value="8" min="1" step="any">
            </div>
            <div class="concField">
                <label for="wallThick">Block Core Fill Thickness (Inches):</label>
                <input type="number" id="wallThick" class="concInput" value="8" min="4" step="any">
            </div>
        </div>

        <!-- Waste Margin and Cost -->
        <div class="concFormGrid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
            <div class="concField">
                <label for="wasteMargin">Waste / Spillage Margin (%):</label>
                <select id="wasteMargin" class="concSelect">
                    <option value="0">0% (Exact)</option>
                    <option value="5">5% (Minimal)</option>
                    <option value="10" selected>10% (Recommended Standard)</option>
                    <option value="15">15% (Rough Subgrade)</option>
                </select>
            </div>
            <div class="concField">
                <label for="costPerYard">Ready-Mix Cost per Cubic Yard ($):</label>
                <input type="number" id="costPerYard" class="concInput" value="135" min="0" step="any">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_b6eed3ce" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Concrete
            </button>
            <button type="button" id="btnResetTool_b6eed3ce" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="concHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroConcLbl">Total Concrete Required (with 10% Waste)</div>
            <div class="resConcBig" id="resConcBig">2.72 cu yd</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resConcSummary">Cubic Yards: 2.72 yd³ &bull; Cubic Meters: 2.08 m³ &bull; Est. Ready-Mix Truck Cost: $367.20</div>
        </div>

        <!-- Metrics Grid -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-boxes-stacked" style="color: #ea580c;"></i> Premix Bag Estimates &amp; Unit Breakdown:</div>
        <div class="concStatsGrid">
            <div class="concStatBox">
                <div class="concStatLbl">80 lb Premix Bags (0.60 cu ft)</div>
                <div class="concStatVal" id="stBags80" style="color: #ea580c;">123 Bags</div>
            </div>
            <div class="concStatBox">
                <div class="concStatLbl">60 lb Premix Bags (0.45 cu ft)</div>
                <div class="concStatVal" id="stBags60" style="color: #0284c7;">163 Bags</div>
            </div>
            <div class="concStatBox">
                <div class="concStatLbl">40 lb Premix Bags (0.30 cu ft)</div>
                <div class="concStatVal" id="stBags40" style="color: #059669;">245 Bags</div>
            </div>
            <div class="concStatBox">
                <div class="concStatLbl">Cubic Feet (ft³)</div>
                <div class="concStatVal" id="stCuFt" style="color: #9333ea;">73.33 ft³</div>
            </div>
            <div class="concStatBox">
                <div class="concStatLbl">Cubic Meters (m³)</div>
                <div class="concStatVal" id="stCuM" style="color: #db2777;">2.08 m³</div>
            </div>
            <div class="concStatBox">
                <div class="concStatLbl">Total Estimated Cost ($)</div>
                <div class="concStatVal" id="stTotalCost" style="color: #0d9488;">$367.20</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="concGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #ea580c;"></i> Concrete Sizing &amp; Ordering Rules</h4>
            <ul class="concGuideList">
                <li><strong>Slab Volume Formula:</strong> $\text{Cubic Yards} = \frac{\text{Length (ft)} \times \text{Width (ft)} \times (\text{Thickness in inches} / 12)}{27}$.</li>
                <li><strong>Column Volume Formula:</strong> $\text{Cubic Yards} = \frac{\pi \times (\text{Radius in feet})^2 \times \text{Height (ft)}}{27}$.</li>
                <li><strong>Standard 10% Waste Factor:</strong> Always order at least $10\%$ extra concrete to account for subgrade settlement, uneven ground, and spillage.</li>
                <li><strong>Premix Bag Yields:</strong> An 80-lb bag yields $\approx 0.60 \text{ cu ft}$, a 60-lb bag yields $\approx 0.45 \text{ cu ft}$, and a 40-lb bag yields $\approx 0.30 \text{ cu ft}$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabConcSlab = document.getElementById('tabConcSlab');
    const tabConcColumn = document.getElementById('tabConcColumn');
    const tabConcWall = document.getElementById('tabConcWall');

    const gridConcSlab = document.getElementById('gridConcSlab');
    const gridConcColumn = document.getElementById('gridConcColumn');
    const gridConcWall = document.getElementById('gridConcWall');

    const wasteMargin = document.getElementById('wasteMargin');
    const costPerYard = document.getElementById('costPerYard');

    const resConcBig = document.getElementById('resConcBig');
    const resConcSummary = document.getElementById('resConcSummary');

    const stBags80 = document.getElementById('stBags80');
    const stBags60 = document.getElementById('stBags60');
    const stBags40 = document.getElementById('stBags40');
    const stCuFt = document.getElementById('stCuFt');
    const stCuM = document.getElementById('stCuM');
    const stTotalCost = document.getElementById('stTotalCost');

    let mode = 'slab'; // 'slab', 'column', 'wall'

    function setTab(m) {
        mode = m;
        [tabConcSlab, tabConcColumn, tabConcWall].forEach(t => t.classList.remove('active'));
        [gridConcSlab, gridConcColumn, gridConcWall].forEach(g => g.style.display = 'none');

        if (m === 'slab') {
            tabConcSlab.classList.add('active');
            gridConcSlab.style.display = 'grid';
        } else if (m === 'column') {
            tabConcColumn.classList.add('active');
            gridConcColumn.style.display = 'grid';
        } else if (m === 'wall') {
            tabConcWall.classList.add('active');
            gridConcWall.style.display = 'grid';
        }
        calculate();
    }

    tabConcSlab.onclick = () => setTab('slab');
    tabConcColumn.onclick = () => setTab('column');
    tabConcWall.onclick = () => setTab('wall');

    function calculate() {
        let cuFt = 0;
        const wastePct = (parseFloat(wasteMargin.value) || 0) / 100;
        const yardCost = parseFloat(costPerYard.value) || 0;

        if (mode === 'slab') {
            const l = parseFloat(document.getElementById('slabLength').value) || 0;
            const w = parseFloat(document.getElementById('slabWidth').value) || 0;
            const t = parseFloat(document.getElementById('slabThick').value) || 0;
            const q = parseInt(document.getElementById('slabQuantity').value) || 1;
            cuFt = l * w * (t / 12) * q;
        } else if (mode === 'column') {
            const d = parseFloat(document.getElementById('colDiameter').value) || 0;
            const h = parseFloat(document.getElementById('colHeight').value) || 0;
            const q = parseInt(document.getElementById('colQuantity').value) || 1;
            const r_ft = (d / 2) / 12;
            cuFt = Math.PI * r_ft * r_ft * h * q;
        } else if (mode === 'wall') {
            const l = parseFloat(document.getElementById('wallLength').value) || 0;
            const h = parseFloat(document.getElementById('wallHeight').value) || 0;
            const t = parseFloat(document.getElementById('wallThick').value) || 0;
            // Concrete masonry block grout fill is approximately 50% void space
            cuFt = l * h * (t / 12) * 0.5;
        }

        const totalCuFt = cuFt * (1 + wastePct);
        const cuYards = totalCuFt / 27;
        const cuMeters = totalCuFt * 0.0283168;

        const bags80 = Math.ceil(totalCuFt / 0.60);
        const bags60 = Math.ceil(totalCuFt / 0.45);
        const bags40 = Math.ceil(totalCuFt / 0.30);

        const totalCost = cuYards * yardCost;

        resConcBig.textContent = `${cuYards.toFixed(2)} cu yd`;
        resConcSummary.textContent = `Cubic Yards: ${cuYards.toFixed(2)} yd³ \u2022 Cubic Meters: ${cuMeters.toFixed(2)} m³ \u2022 Est. Ready-Mix Truck Cost: $${totalCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

        stBags80.textContent = `${bags80} Bags`;
        stBags60.textContent = `${bags60} Bags`;
        stBags40.textContent = `${bags40} Bags`;
        stCuFt.textContent = `${totalCuFt.toFixed(2)} ft³`;
        stCuM.textContent = `${cuMeters.toFixed(2)} m³`;
        stTotalCost.textContent = `$${totalCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
    }

    document.querySelectorAll('.concInput, .concSelect').forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_b6eed3ce');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_b6eed3ce');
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
