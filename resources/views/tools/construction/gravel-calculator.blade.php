@extends('layouts.app', ['title' => 'Gravel Calculator - Tons, Cubic Yards, Bags & Driveway Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .grvCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .grvCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .grvCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(13, 148, 136, 0.15) 0%, rgba(15, 118, 110, 0.15) 100%);
        color: #0d9488;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .grvCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .grvCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .grvCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .grvTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .grvTabBtn {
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
    .grvTabBtn.active {
        background: #ccfbf1;
        color: #0d9488;
    }

    /* Form Grids */
    .grvFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .grvField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .grvField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .grvInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .grvInput:focus {
        outline: none;
        border-color: #0d9488;
        box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.15);
    }
    .grvSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }

    /* Hero Banner */
    .grvHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resGrvBig {
        font-size: 38px;
        font-weight: 900;
        color: #2dd4bf;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .grvStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .grvStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .grvStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .grvStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .grvGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .grvGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="grvCalcWrap">
    <div class="grvCalcHeader">
        <div class="grvCalcBadge"><i class="fas fa-mountain"></i> Driveway, Landscaping, Tons &amp; Bags Estimator</div>
        <h1 class="grvCalcTitle">Gravel Calculator</h1>
        <p class="grvCalcSub">Calculate exact gravel requirements in tons, cubic yards, cubic meters, and 50lb bags for driveways, landscaping, pathways, and foundations.</p>
    </div>

    <div class="grvCalcCard">
        <!-- Tabs -->
        <div class="grvTabs">
            <button type="button" class="grvTabBtn active" id="tabGrvRect"><i class="fas fa-road"></i> Rectangular Driveway / Path</button>
            <button type="button" class="grvTabBtn" id="tabGrvCircle"><i class="fas fa-circle-dot"></i> Circular Area / Firepit</button>
            <button type="button" class="grvTabBtn" id="tabGrvArea"><i class="fas fa-draw-polygon"></i> Direct Total Area</button>
        </div>

        <!-- Mode 1: Rectangular Form -->
        <div class="grvFormGrid" id="gridGrvRect">
            <div class="grvField">
                <label for="grvLength">Length (Feet):</label>
                <input type="number" id="grvLength" class="grvInput" value="30" min="1" step="any">
            </div>
            <div class="grvField">
                <label for="grvWidth">Width (Feet):</label>
                <input type="number" id="grvWidth" class="grvInput" value="10" min="1" step="any">
            </div>
            <div class="grvField">
                <label for="grvDepth">Depth (Inches):</label>
                <input type="number" id="grvDepth" class="grvInput" value="3" min="0.5" step="any">
            </div>
        </div>

        <!-- Mode 2: Circular Form -->
        <div class="grvFormGrid" id="gridGrvCircle" style="display: none;">
            <div class="grvField">
                <label for="grvDiameter">Diameter (Feet):</label>
                <input type="number" id="grvDiameter" class="grvInput" value="16" min="1" step="any">
            </div>
            <div class="grvField">
                <label for="grvDepthCircle">Depth (Inches):</label>
                <input type="number" id="grvDepthCircle" class="grvInput" value="3" min="0.5" step="any">
            </div>
        </div>

        <!-- Mode 3: Direct Area Form -->
        <div class="grvFormGrid" id="gridGrvArea" style="display: none;">
            <div class="grvField">
                <label for="grvDirectArea">Total Surface Area (sq ft):</label>
                <input type="number" id="grvDirectArea" class="grvInput" value="300" min="1" step="any">
            </div>
            <div class="grvField">
                <label for="grvDepthArea">Depth (Inches):</label>
                <input type="number" id="grvDepthArea" class="grvInput" value="3" min="0.5" step="any">
            </div>
        </div>

        <!-- Material Type & Costs Form -->
        <div class="grvFormGrid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
            <div class="grvField">
                <label for="gravelType">Gravel / Aggregate Material Type:</label>
                <select id="gravelType" class="grvSelect">
                    <option value="2700" selected>Crushed Stone / Crusher Run (2,700 lbs/yd³)</option>
                    <option value="2600">Pea Gravel / Rounded Stone (2,600 lbs/yd³)</option>
                    <option value="2800">River Rock / River Pebble (2,800 lbs/yd³)</option>
                    <option value="2900">Decomposed Granite (2,900 lbs/yd³)</option>
                    <option value="2750">Road Base (#411 / #57 Gravel - 2,750 lbs/yd³)</option>
                    <option value="1350">Lava Rock (Lightweight - 1,350 lbs/yd³)</option>
                </select>
            </div>
            <div class="grvField">
                <label for="settlingMargin">Compaction / Settling Margin (%):</label>
                <select id="settlingMargin" class="grvSelect">
                    <option value="5">5% (Minimal)</option>
                    <option value="10" selected>10% (Recommended Standard)</option>
                    <option value="15">15% (Heavy Driveway Compaction)</option>
                </select>
            </div>
            <div class="grvField">
                <label for="costPerTon">Gravel Cost per Ton ($):</label>
                <input type="number" id="costPerTon" class="grvInput" value="45" min="0" step="any">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_3eef15c4" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Gravel
            </button>
            <button type="button" id="btnResetTool_3eef15c4" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="grvHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroGrvLbl">Total Gravel Required (with 10% Compaction)</div>
            <div class="resGrvBig" id="resGrvBig">4.13 Tons (3.06 cu yd)</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resGrvSummary">Volume: 82.5 cu ft &bull; 50lb Bags: 165 Bags &bull; Est. Material Cost: $185.85</div>
        </div>

        <!-- Metrics Grid -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-boxes-stacked" style="color: #0d9488;"></i> Comprehensive Quarry Material Breakdown:</div>
        <div class="grvStatsGrid">
            <div class="grvStatBox">
                <div class="grvStatLbl">US Short Tons (2,000 lbs)</div>
                <div class="grvStatVal" id="stTons" style="color: #0d9488;">4.13 Tons</div>
            </div>
            <div class="grvStatBox">
                <div class="grvStatLbl">Cubic Yards (yd³)</div>
                <div class="grvStatVal" id="stCuYards" style="color: #0284c7;">3.06 cu yd</div>
            </div>
            <div class="grvStatBox">
                <div class="grvStatLbl">50 lb Pre-Packaged Bags</div>
                <div class="grvStatVal" id="stBags50" style="color: #ea580c;">165 Bags</div>
            </div>
            <div class="grvStatBox">
                <div class="grvStatLbl">Cubic Feet (ft³)</div>
                <div class="grvStatVal" id="stCuFeet" style="color: #9333ea;">82.50 ft³</div>
            </div>
            <div class="grvStatBox">
                <div class="grvStatLbl">Metric Tonnes (1,000 kg)</div>
                <div class="grvStatVal" id="stTonnes" style="color: #db2777;">3.75 Tonnes</div>
            </div>
            <div class="grvStatBox">
                <div class="grvStatLbl">Total Estimated Purchase Cost</div>
                <div class="grvStatVal" id="stTotalCost" style="color: #059669;">$185.85</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="grvGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #0d9488;"></i> Gravel Depth &amp; Sizing Rules</h4>
            <ul class="grvGuideList">
                <li><strong>Driveways:</strong> Recommended depth is $4" - 6"$ over a compacted geotextile sub-base for vehicular load support.</li>
                <li><strong>Walkways &amp; Patios:</strong> Recommended depth is $2" - 3"$ of pea gravel or decomposed granite.</li>
                <li><strong>Weight Conversion:</strong> 1 Cubic Yard of standard gravel weighs approximately $2,600 - 2,800\text{ lbs}$ ($1.3 - 1.4\text{ tons}$).</li>
                <li><strong>Compaction Allowance:</strong> Gravel settles significantly when rolled or compacted; always add $10\% - 15\%$ to loose volume orders.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabGrvRect = document.getElementById('tabGrvRect');
    const tabGrvCircle = document.getElementById('tabGrvCircle');
    const tabGrvArea = document.getElementById('tabGrvArea');

    const gridGrvRect = document.getElementById('gridGrvRect');
    const gridGrvCircle = document.getElementById('gridGrvCircle');
    const gridGrvArea = document.getElementById('gridGrvArea');

    const gravelType = document.getElementById('gravelType');
    const settlingMargin = document.getElementById('settlingMargin');
    const costPerTon = document.getElementById('costPerTon');

    const resGrvBig = document.getElementById('resGrvBig');
    const resGrvSummary = document.getElementById('resGrvSummary');

    const stTons = document.getElementById('stTons');
    const stCuYards = document.getElementById('stCuYards');
    const stBags50 = document.getElementById('stBags50');
    const stCuFeet = document.getElementById('stCuFeet');
    const stTonnes = document.getElementById('stTonnes');
    const stTotalCost = document.getElementById('stTotalCost');

    let mode = 'rect'; // 'rect', 'circle', 'area'

    function setTab(m) {
        mode = m;
        [tabGrvRect, tabGrvCircle, tabGrvArea].forEach(t => t.classList.remove('active'));
        [gridGrvRect, gridGrvCircle, gridGrvArea].forEach(g => g.style.display = 'none');

        if (m === 'rect') {
            tabGrvRect.classList.add('active');
            gridGrvRect.style.display = 'grid';
        } else if (m === 'circle') {
            tabGrvCircle.classList.add('active');
            gridGrvCircle.style.display = 'grid';
        } else if (m === 'area') {
            tabGrvArea.classList.add('active');
            gridGrvArea.style.display = 'grid';
        }
        calculate();
    }

    tabGrvRect.onclick = () => setTab('rect');
    tabGrvCircle.onclick = () => setTab('circle');
    tabGrvArea.onclick = () => setTab('area');

    function calculate() {
        let cuFt = 0;
        const wastePct = (parseFloat(settlingMargin.value) || 10) / 100;
        const densityLbsPerYd3 = parseFloat(gravelType.value) || 2700;
        const priceTon = parseFloat(costPerTon.value) || 0;

        if (mode === 'rect') {
            const l = parseFloat(document.getElementById('grvLength').value) || 0;
            const w = parseFloat(document.getElementById('grvWidth').value) || 0;
            const d = parseFloat(document.getElementById('grvDepth').value) || 0;
            cuFt = l * w * (d / 12);
        } else if (mode === 'circle') {
            const dia = parseFloat(document.getElementById('grvDiameter').value) || 0;
            const d = parseFloat(document.getElementById('grvDepthCircle').value) || 0;
            const radius = dia / 2;
            cuFt = Math.PI * Math.pow(radius, 2) * (d / 12);
        } else if (mode === 'area') {
            const area = parseFloat(document.getElementById('grvDirectArea').value) || 0;
            const d = parseFloat(document.getElementById('grvDepthArea').value) || 0;
            cuFt = area * (d / 12);
        }

        const totalCuFt = cuFt * (1 + wastePct);
        const totalCuYards = totalCuFt / 27;

        // Weight calculations
        const totalLbs = totalCuYards * densityLbsPerYd3;
        const tons = totalLbs / 2000;
        const tonnes = totalLbs * 0.000453592;
        const bags50 = Math.ceil(totalLbs / 50);

        const totalCost = tons * priceTon;

        resGrvBig.textContent = `${tons.toFixed(2)} Tons (${totalCuYards.toFixed(2)} cu yd)`;
        resGrvSummary.textContent = `Volume: ${totalCuFt.toFixed(1)} cu ft \u2022 50lb Bags: ${bags50.toLocaleString()} Bags \u2022 Est. Material Cost: $${totalCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

        stTons.textContent = `${tons.toFixed(2)} Tons`;
        stCuYards.textContent = `${totalCuYards.toFixed(2)} cu yd`;
        stBags50.textContent = `${bags50.toLocaleString()} Bags`;
        stCuFeet.textContent = `${totalCuFt.toFixed(2)} ft³`;
        stTonnes.textContent = `${tonnes.toFixed(2)} Tonnes`;
        stTotalCost.textContent = `$${totalCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
    }

    document.querySelectorAll('.grvInput, .grvSelect').forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_3eef15c4');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_3eef15c4');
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
