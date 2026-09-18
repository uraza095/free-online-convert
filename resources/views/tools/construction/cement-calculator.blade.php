@extends('layouts.app', ['title' => 'Cement Calculator - Concrete, Mortar & Plaster Mix Ratios', 'platforms' => $platforms])

@section('content')
<style>
    .cemCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .cemCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .cemCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(100, 116, 139, 0.15) 0%, rgba(71, 85, 105, 0.15) 100%);
        color: #475569;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .cemCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .cemCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .cemCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .cemTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .cemTabBtn {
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
    .cemTabBtn.active {
        background: #f1f5f9;
        color: #334155;
    }

    /* Form Grids */
    .cemFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .cemField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .cemField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .cemInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .cemInput:focus {
        outline: none;
        border-color: #475569;
        box-shadow: 0 0 0 3px rgba(100, 116, 139, 0.15);
    }
    .cemSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }

    /* Hero Banner */
    .cemHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resCemBig {
        font-size: 38px;
        font-weight: 900;
        color: #94a3b8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .cemStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .cemStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .cemStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .cemStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .cemGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .cemGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="cemCalcWrap">
    <div class="cemCalcHeader">
        <div class="cemCalcBadge"><i class="fas fa-cubes-stacked"></i> Cement, Sand, Aggregate &amp; Mortar Proportion Engine</div>
        <h1 class="cemCalcTitle">Cement Calculator</h1>
        <p class="cemCalcSub">Calculate cement bags, sand, gravel, and water quantities for concrete mixes (M15, M20, M25), brickwork mortar, and wall plastering.</p>
    </div>

    <div class="cemCalcCard">
        <!-- Tabs -->
        <div class="cemTabs">
            <button type="button" class="cemTabBtn active" id="tabCemConcrete"><i class="fas fa-building"></i> Concrete Mix (RCC / Slabs)</button>
            <button type="button" class="cemTabBtn" id="tabCemMortar"><i class="fas fa-trowel-bricks"></i> Brickwork Mortar</button>
            <button type="button" class="cemTabBtn" id="tabCemPlaster"><i class="fas fa-paint-roller"></i> Wall Plaster / Rendering</button>
        </div>

        <!-- Mode 1: Concrete Mix Form -->
        <div class="cemFormGrid" id="gridCemConcrete">
            <div class="cemField">
                <label for="concGrade">Standard Mix Grade (Cement : Sand : Aggregates):</label>
                <select id="concGrade" class="cemSelect">
                    <option value="1:1.5:3" selected>M20 Grade (1 : 1.5 : 3) - Standard RCC Slabs &amp; Beams</option>
                    <option value="1:1:2">M25 Grade (1 : 1 : 2) - Heavy Structural Foundation</option>
                    <option value="1:2:4">M15 Grade (1 : 2 : 4) - General Plain Concrete &amp; Footings</option>
                    <option value="1:3:6">M10 Grade (1 : 3 : 6) - Sub-base / Leveling</option>
                </select>
            </div>
            <div class="cemField">
                <label for="concVolume">Wet Concrete Volume (m³ / Cubic Meters):</label>
                <input type="number" id="concVolume" class="cemInput" value="5" min="0.1" step="any">
            </div>
            <div class="cemField">
                <label for="bagWeight">Cement Bag Unit Weight:</label>
                <select id="bagWeight" class="cemSelect">
                    <option value="50" selected>50 kg Bag (Standard Global)</option>
                    <option value="42.6">94 lb / 42.6 kg Bag (US Standard)</option>
                </select>
            </div>
        </div>

        <!-- Mode 2: Mortar Form -->
        <div class="cemFormGrid" id="gridCemMortar" style="display: none;">
            <div class="cemField">
                <label for="mortarRatio">Mortar Mix Ratio (Cement : Sand):</label>
                <select id="mortarRatio" class="cemSelect">
                    <option value="1:4">1 : 4 (Standard Brick Masonry &amp; Foundation)</option>
                    <option value="1:6" selected>1 : 6 (General Brickwork / Low-Stress Walls)</option>
                    <option value="1:3">1 : 3 (High-Strength Load Bearing)</option>
                </select>
            </div>
            <div class="cemField">
                <label for="brickCount">Number of Standard Bricks:</label>
                <input type="number" id="brickCount" class="cemInput" value="1000" min="10" step="10">
            </div>
        </div>

        <!-- Mode 3: Plaster Form -->
        <div class="cemFormGrid" id="gridCemPlaster" style="display: none;">
            <div class="cemField">
                <label for="plasterRatio">Plaster Mix Ratio (Cement : Fine Sand):</label>
                <select id="plasterRatio" class="cemSelect">
                    <option value="1:4" selected>1 : 4 (Ceiling &amp; External Walls Plaster)</option>
                    <option value="1:6">1 : 6 (Internal Smooth Wall Plaster)</option>
                    <option value="1:3">1 : 3 (Waterproof / Heavy Damp Course Plaster)</option>
                </select>
            </div>
            <div class="cemField">
                <label for="plasterArea">Plaster Area (m² / Square Meters):</label>
                <input type="number" id="plasterArea" class="cemInput" value="100" min="1" step="any">
            </div>
            <div class="cemField">
                <label for="plasterThick">Plaster Thickness (mm):</label>
                <input type="number" id="plasterThick" class="cemInput" value="12" min="6" max="25" step="1">
            </div>
        </div>

        <!-- Cost & Margin Inputs -->
        <div class="cemFormGrid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
            <div class="cemField">
                <label for="cementBagCost">Cost per Cement Bag ($):</label>
                <input type="number" id="cementBagCost" class="cemInput" value="9.50" min="0" step="any">
            </div>
            <div class="cemField">
                <label for="sandTonCost">Cost per Ton of Sand ($):</label>
                <input type="number" id="sandTonCost" class="cemInput" value="25" min="0" step="any">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_bee8e93c" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Cement
            </button>
            <button type="button" id="btnResetTool_bee8e93c" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="cemHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroCemLbl">Total Cement Bags Required</div>
            <div class="resCemBig" id="resCemBig">40 Bags (50kg)</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resCemSummary">Cement: 2,000 kg &bull; Sand: 3.25 m³ (5.20 Tons) &bull; Aggregates: 6.50 m³ (9.75 Tons)</div>
        </div>

        <!-- Metrics Grid -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-calculator" style="color: #475569;"></i> Complete Material Breakdown:</div>
        <div class="cemStatsGrid">
            <div class="cemStatBox">
                <div class="cemStatLbl">Cement Bags Required</div>
                <div class="cemStatVal" id="stCemBags" style="color: #475569;">40 Bags</div>
            </div>
            <div class="cemStatBox">
                <div class="cemStatLbl">Sand (Fine Aggregate)</div>
                <div class="cemStatVal" id="stSandVol" style="color: #ea580c;">5.20 Tons</div>
            </div>
            <div class="cemStatBox">
                <div class="cemStatLbl">Coarse Aggregates / Gravel</div>
                <div class="cemStatVal" id="stAggVol" style="color: #0284c7;">9.75 Tons</div>
            </div>
            <div class="cemStatBox">
                <div class="cemStatLbl">Mixing Water Needed</div>
                <div class="cemStatVal" id="stWater" style="color: #059669;">1,000 Liters</div>
            </div>
            <div class="cemStatBox">
                <div class="cemStatLbl">Total Dry Volume</div>
                <div class="cemStatVal" id="stDryVol" style="color: #9333ea;">7.70 m³</div>
            </div>
            <div class="cemStatBox">
                <div class="cemStatLbl">Estimated Cement Cost</div>
                <div class="cemStatVal" id="stTotalCemCost" style="color: #0d9488;">$380.00</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="cemGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #475569;"></i> Concrete &amp; Mortar Proportioning Principles</h4>
            <ul class="cemGuideList">
                <li><strong>Dry Volume Factor:</strong> Wet concrete shrinks by $\approx 54\%$ when water is added. Total Dry Volume $= \text{Wet Volume} \times 1.54$.</li>
                <li><strong>Cement Density:</strong> Standard Ordinary Portland Cement (OPC) weighs $\approx 1,440 \text{ kg/m}^3$. One $50\text{ kg}$ bag corresponds to $\approx 0.0347 \text{ m}^3$ ($1.226 \text{ cu ft}$).</li>
                <li><strong>Water-Cement Ratio:</strong> Typically maintained between $0.45 - 0.55$ by weight for optimal structural compressive strength.</li>
                <li><strong>Mortar Rule of Thumb:</strong> 1,000 standard bricks typically require $\approx 0.25 - 0.30 \text{ m}^3$ of wet mortar.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabCemConcrete = document.getElementById('tabCemConcrete');
    const tabCemMortar = document.getElementById('tabCemMortar');
    const tabCemPlaster = document.getElementById('tabCemPlaster');

    const gridCemConcrete = document.getElementById('gridCemConcrete');
    const gridCemMortar = document.getElementById('gridCemMortar');
    const gridCemPlaster = document.getElementById('gridCemPlaster');

    const concGrade = document.getElementById('concGrade');
    const concVolume = document.getElementById('concVolume');
    const bagWeight = document.getElementById('bagWeight');

    const mortarRatio = document.getElementById('mortarRatio');
    const brickCount = document.getElementById('brickCount');

    const plasterRatio = document.getElementById('plasterRatio');
    const plasterArea = document.getElementById('plasterArea');
    const plasterThick = document.getElementById('plasterThick');

    const cementBagCost = document.getElementById('cementBagCost');
    const sandTonCost = document.getElementById('sandTonCost');

    const resCemBig = document.getElementById('resCemBig');
    const resCemSummary = document.getElementById('resCemSummary');

    const stCemBags = document.getElementById('stCemBags');
    const stSandVol = document.getElementById('stSandVol');
    const stAggVol = document.getElementById('stAggVol');
    const stWater = document.getElementById('stWater');
    const stDryVol = document.getElementById('stDryVol');
    const stTotalCemCost = document.getElementById('stTotalCemCost');

    let mode = 'concrete'; // 'concrete', 'mortar', 'plaster'

    function setTab(m) {
        mode = m;
        [tabCemConcrete, tabCemMortar, tabCemPlaster].forEach(t => t.classList.remove('active'));
        [gridCemConcrete, gridCemMortar, gridCemPlaster].forEach(g => g.style.display = 'none');

        if (m === 'concrete') {
            tabCemConcrete.classList.add('active');
            gridCemConcrete.style.display = 'grid';
        } else if (m === 'mortar') {
            tabCemMortar.classList.add('active');
            gridCemMortar.style.display = 'grid';
        } else if (m === 'plaster') {
            tabCemPlaster.classList.add('active');
            gridCemPlaster.style.display = 'grid';
        }
        calculate();
    }

    tabCemConcrete.onclick = () => setTab('concrete');
    tabCemMortar.onclick = () => setTab('mortar');
    tabCemPlaster.onclick = () => setTab('plaster');

    function calculate() {
        const bagWt = parseFloat(bagWeight.value) || 50;
        const bagCost = parseFloat(cementBagCost.value) || 0;

        if (mode === 'concrete') {
            const wetVol = parseFloat(concVolume.value) || 0;
            const dryVol = wetVol * 1.54;
            const parts = concGrade.value.split(':').map(Number);
            const sumParts = parts[0] + parts[1] + parts[2];

            const cementVol = (parts[0] / sumParts) * dryVol;
            const sandVol = (parts[1] / sumParts) * dryVol;
            const aggVol = (parts[2] / sumParts) * dryVol;

            const cementKg = cementVol * 1440;
            const bags = Math.ceil(cementKg / bagWt);

            const sandTons = sandVol * 1.6; // Sand density ~ 1600 kg/m3
            const aggTons = aggVol * 1.5;   // Aggregate density ~ 1500 kg/m3
            const waterLiters = cementKg * 0.5; // w/c ratio ~ 0.50

            const totalCost = bags * bagCost;

            resCemBig.textContent = `${bags} Bags (${bagWt}kg)`;
            resCemSummary.textContent = `Cement: ${cementKg.toFixed(0)} kg \u2022 Sand: ${sandTons.toFixed(2)} Tons (${sandVol.toFixed(2)} m³) \u2022 Aggregates: ${aggTons.toFixed(2)} Tons (${aggVol.toFixed(2)} m³)`;

            stCemBags.textContent = `${bags} Bags`;
            stSandVol.textContent = `${sandTons.toFixed(2)} Tons (${(sandVol * 35.315).toFixed(1)} ft³)`;
            stAggVol.textContent = `${aggTons.toFixed(2)} Tons (${(aggVol * 35.315).toFixed(1)} ft³)`;
            stWater.textContent = `${waterLiters.toFixed(0)} Liters (~${(waterLiters * 0.264172).toFixed(0)} Gal)`;
            stDryVol.textContent = `${dryVol.toFixed(2)} m³`;
            stTotalCemCost.textContent = `$${totalCost.toFixed(2)}`;
        } else if (mode === 'mortar') {
            const bricks = parseFloat(brickCount.value) || 0;
            // ~0.26 m3 wet mortar per 1000 bricks
            const wetVol = (bricks / 1000) * 0.26;
            const dryVol = wetVol * 1.33;

            const parts = mortarRatio.value.split(':').map(Number);
            const sumParts = parts[0] + parts[1];

            const cementVol = (parts[0] / sumParts) * dryVol;
            const sandVol = (parts[1] / sumParts) * dryVol;

            const cementKg = cementVol * 1440;
            const bags = Math.ceil(cementKg / bagWt);
            const sandTons = sandVol * 1.6;
            const waterLiters = cementKg * 0.55;

            const totalCost = bags * bagCost;

            resCemBig.textContent = `${bags} Bags (${bagWt}kg)`;
            resCemSummary.textContent = `Mortar for ${bricks.toLocaleString()} Bricks \u2022 Cement: ${cementKg.toFixed(0)} kg \u2022 Sand: ${sandTons.toFixed(2)} Tons`;

            stCemBags.textContent = `${bags} Bags`;
            stSandVol.textContent = `${sandTons.toFixed(2)} Tons (${sandVol.toFixed(2)} m³)`;
            stAggVol.textContent = 'None (Mortar)';
            stWater.textContent = `${waterLiters.toFixed(0)} Liters`;
            stDryVol.textContent = `${dryVol.toFixed(2)} m³`;
            stTotalCemCost.textContent = `$${totalCost.toFixed(2)}`;
        } else if (mode === 'plaster') {
            const area = parseFloat(plasterArea.value) || 0;
            const thickMm = parseFloat(plasterThick.value) || 12;
            const wetVol = area * (thickMm / 1000);
            const dryVol = wetVol * 1.33;

            const parts = plasterRatio.value.split(':').map(Number);
            const sumParts = parts[0] + parts[1];

            const cementVol = (parts[0] / sumParts) * dryVol;
            const sandVol = (parts[1] / sumParts) * dryVol;

            const cementKg = cementVol * 1440;
            const bags = Math.ceil(cementKg / bagWt);
            const sandTons = sandVol * 1.6;
            const waterLiters = cementKg * 0.55;

            const totalCost = bags * bagCost;

            resCemBig.textContent = `${bags} Bags (${bagWt}kg)`;
            resCemSummary.textContent = `Plastering ${area} m² @ ${thickMm}mm thickness \u2022 Cement: ${cementKg.toFixed(0)} kg \u2022 Sand: ${sandTons.toFixed(2)} Tons`;

            stCemBags.textContent = `${bags} Bags`;
            stSandVol.textContent = `${sandTons.toFixed(2)} Tons (${sandVol.toFixed(2)} m³)`;
            stAggVol.textContent = 'None (Plaster)';
            stWater.textContent = `${waterLiters.toFixed(0)} Liters`;
            stDryVol.textContent = `${dryVol.toFixed(2)} m³`;
            stTotalCemCost.textContent = `$${totalCost.toFixed(2)}`;
        }
    }

    document.querySelectorAll('.cemInput, .cemSelect').forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_bee8e93c');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_bee8e93c');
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
