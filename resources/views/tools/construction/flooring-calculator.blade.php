@extends('layouts.app', ['title' => 'Flooring Calculator - Hardwood, Vinyl, Laminate & Carpet Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .flrCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .flrCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .flrCalcBadge {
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
    .flrCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .flrCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .flrCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Form Grids */
    .flrFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .flrField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .flrField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .flrInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .flrInput:focus {
        outline: none;
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }
    .flrSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }

    /* Hero Banner */
    .flrHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resFlrBig {
        font-size: 38px;
        font-weight: 900;
        color: #34d399;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .flrStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .flrStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .flrStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .flrStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .flrGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .flrGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="flrCalcWrap">
    <div class="flrCalcHeader">
        <div class="flrCalcBadge"><i class="fas fa-layer-group"></i> Hardwood, Vinyl Plank, Laminate &amp; Carpet Estimator</div>
        <h1 class="flrCalcTitle">Flooring Calculator</h1>
        <p class="flrCalcSub">Estimate the total square footage, boxes/cartons, underlayment rolls, transition trim, and installation costs for your new floor.</p>
    </div>

    <div class="flrCalcCard">
        <!-- Room Dimensions Form -->
        <div class="flrFormGrid">
            <div class="flrField">
                <label for="roomLength">Room Length (Feet):</label>
                <input type="number" id="roomLength" class="flrInput" value="20" min="1" step="any">
            </div>
            <div class="flrField">
                <label for="roomWidth">Room Width (Feet):</label>
                <input type="number" id="roomWidth" class="flrInput" value="15" min="1" step="any">
            </div>
            <div class="flrField">
                <label for="flooringType">Flooring Material Type:</label>
                <select id="flooringType" class="flrSelect">
                    <option value="LVP" selected>Luxury Vinyl Plank (LVP / SPC Waterproof)</option>
                    <option value="LAMINATE">Laminate Planks (Click-Lock)</option>
                    <option value="HARDWOOD">Solid Hardwood / Engineered Wood</option>
                    <option value="CARPET">Carpet / Broadloom</option>
                    <option value="BAMBOO">Bamboo Flooring</option>
                </select>
            </div>
            <div class="flrField">
                <label for="wasteMargin">Waste &amp; Offcut Allowance (%):</label>
                <select id="wasteMargin" class="flrSelect">
                    <option value="5">5% (Simple Rectangular Room)</option>
                    <option value="10" selected>10% (Standard Recommendation)</option>
                    <option value="15">15% (Diagonal / Herringbone / Many Closets)</option>
                </select>
            </div>
        </div>

        <!-- Packaging & Costs Form -->
        <div class="flrFormGrid">
            <div class="flrField">
                <label for="sqFtPerBox">Coverage Per Box / Carton (sq ft):</label>
                <input type="number" id="sqFtPerBox" class="flrInput" value="23.5" min="1" step="any">
            </div>
            <div class="flrField">
                <label for="materialCostPerSqFt">Flooring Material Cost per Sq Ft ($):</label>
                <input type="number" id="materialCostPerSqFt" class="flrInput" value="3.25" min="0" step="any">
            </div>
            <div class="flrField">
                <label for="laborCostPerSqFt">Optional Labor / Install Cost per Sq Ft ($):</label>
                <input type="number" id="laborCostPerSqFt" class="flrInput" value="2.00" min="0" step="any">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_53a7dffe" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Flooring
            </button>
            <button type="button" id="btnResetTool_53a7dffe" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="flrHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroFlrLbl">Total Flooring Required (with 10% Waste)</div>
            <div class="resFlrBig" id="resFlrBig">330.0 sq ft (15 Boxes)</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resFlrSummary">Net Room Area: 300 sq ft &bull; Underlayment: 4 Rolls &bull; Est. Total Cost: $1,732.50</div>
        </div>

        <!-- Metrics Grid -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-boxes-stacked" style="color: #059669;"></i> Complete Project Bill of Materials:</div>
        <div class="flrStatsGrid">
            <div class="flrStatBox">
                <div class="flrStatLbl">Total Flooring (w/ Waste)</div>
                <div class="flrStatVal" id="stTotalSqFt" style="color: #059669;">330.0 sq ft</div>
            </div>
            <div class="flrStatBox">
                <div class="flrStatLbl">Boxes / Cartons to Buy</div>
                <div class="flrStatVal" id="stTotalBoxes" style="color: #ea580c;">15 Boxes</div>
            </div>
            <div class="flrStatBox">
                <div class="flrStatLbl">Underlayment Rolls (100 ft²)</div>
                <div class="flrStatVal" id="stUnderlayment" style="color: #0284c7;">4 Rolls</div>
            </div>
            <div class="flrStatBox">
                <div class="flrStatLbl">Perimeter Baseboard / Trim</div>
                <div class="flrStatVal" id="stPerimeter" style="color: #9333ea;">70.0 Linear ft</div>
            </div>
            <div class="flrStatBox">
                <div class="flrStatLbl">Material Purchase Cost</div>
                <div class="flrStatVal" id="stMaterialCost" style="color: #db2777;">$1,072.50</div>
            </div>
            <div class="flrStatBox">
                <div class="flrStatLbl">Total (Materials + Labor)</div>
                <div class="flrStatVal" id="stTotalProjectCost" style="color: #0d9488;">$1,732.50</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="flrGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #059669;"></i> Flooring Measurement Best Practices</h4>
            <ul class="flrGuideList">
                <li><strong>Always Round Up by Box:</strong> Flooring is sold exclusively in whole boxes/cartons. Always purchase full cartons to avoid running short mid-job.</li>
                <li><strong>Acclimation Time:</strong> Solid hardwood and bamboo require $48 - 72\text{ hours}$ of acclimation inside the room before installation to avoid buckling from moisture changes.</li>
                <li><strong>Underlayment Coverage:</strong> Standard foam/cork underlayment rolls cover $100\text{ sq ft}$. Ensure seams are taped with vapor-barrier tape.</li>
                <li><strong>Expansion Gaps:</strong> Leave a $\frac{1}{4}" - \frac{3}{8}"$ expansion perimeter around walls to allow floating floors to expand and contract with temperature shifts.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const roomLength = document.getElementById('roomLength');
    const roomWidth = document.getElementById('roomWidth');
    const wasteMargin = document.getElementById('wasteMargin');
    const sqFtPerBox = document.getElementById('sqFtPerBox');
    const materialCostPerSqFt = document.getElementById('materialCostPerSqFt');
    const laborCostPerSqFt = document.getElementById('laborCostPerSqFt');

    const resFlrBig = document.getElementById('resFlrBig');
    const resFlrSummary = document.getElementById('resFlrSummary');

    const stTotalSqFt = document.getElementById('stTotalSqFt');
    const stTotalBoxes = document.getElementById('stTotalBoxes');
    const stUnderlayment = document.getElementById('stUnderlayment');
    const stPerimeter = document.getElementById('stPerimeter');
    const stMaterialCost = document.getElementById('stMaterialCost');
    const stTotalProjectCost = document.getElementById('stTotalProjectCost');

    function calculate() {
        const l = parseFloat(roomLength.value) || 0;
        const w = parseFloat(roomWidth.value) || 0;
        const wastePct = (parseFloat(wasteMargin.value) || 10) / 100;
        const boxCov = parseFloat(sqFtPerBox.value) || 20;
        const matCost = parseFloat(materialCostPerSqFt.value) || 0;
        const labCost = parseFloat(laborCostPerSqFt.value) || 0;

        const netAreaSqFt = l * w;
        const totalAreaSqFt = netAreaSqFt * (1 + wastePct);

        const totalBoxes = Math.ceil(totalAreaSqFt / boxCov);
        const actualPurchasedSqFt = totalBoxes * boxCov;

        // Underlayment (100 sq ft per roll)
        const underlaymentRolls = Math.ceil(totalAreaSqFt / 100);

        // Perimeter for baseboards / quarter round
        const perimeterLinFt = 2 * (l + w);

        const materialTotal = actualPurchasedSqFt * matCost;
        const laborTotal = netAreaSqFt * labCost;
        const grandTotal = materialTotal + laborTotal;

        resFlrBig.textContent = `${totalAreaSqFt.toFixed(1)} sq ft (${totalBoxes} Boxes)`;
        resFlrSummary.textContent = `Net Room Area: ${netAreaSqFt.toFixed(0)} sq ft \u2022 Underlayment: ${underlaymentRolls} Rolls \u2022 Est. Total Cost: $${grandTotal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

        stTotalSqFt.textContent = `${totalAreaSqFt.toFixed(1)} sq ft`;
        stTotalBoxes.textContent = `${totalBoxes} Boxes (${actualPurchasedSqFt.toFixed(1)} ft²)`;
        stUnderlayment.textContent = `${underlaymentRolls} Rolls (100 ft² ea)`;
        stPerimeter.textContent = `${perimeterLinFt.toFixed(1)} Linear ft`;
        stMaterialCost.textContent = `$${materialTotal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
        stTotalProjectCost.textContent = `$${grandTotal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
    }

    document.querySelectorAll('.flrInput, .flrSelect').forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_53a7dffe');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_53a7dffe');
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
