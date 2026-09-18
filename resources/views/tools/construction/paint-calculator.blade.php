@extends('layouts.app', ['title' => 'Paint Calculator - Gallons, Liters, Primer & Room Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .pntCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pntCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pntCalcBadge {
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
    .pntCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pntCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pntCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Form Grids */
    .pntFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .pntField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .pntField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .pntInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .pntInput:focus {
        outline: none;
        border-color: #db2777;
        box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.15);
    }
    .pntSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }

    /* Hero Banner */
    .pntHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resPntBig {
        font-size: 38px;
        font-weight: 900;
        color: #f472b6;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .pntStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .pntStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .pntStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .pntStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .pntGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pntGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pntCalcWrap">
    <div class="pntCalcHeader">
        <div class="pntCalcBadge"><i class="fas fa-paintbrush"></i> Wall, Ceiling &amp; Primer Estimator</div>
        <h1 class="pntCalcTitle">Paint Calculator</h1>
        <p class="pntCalcSub">Calculate the exact number of paint gallons, quarts, primer, and liters required for painting interior walls and ceilings.</p>
    </div>

    <div class="pntCalcCard">
        <!-- Room Dimensions Form -->
        <div class="pntFormGrid">
            <div class="pntField">
                <label for="roomLength">Room Length (Feet):</label>
                <input type="number" id="roomLength" class="pntInput" value="16" min="1" step="any">
            </div>
            <div class="pntField">
                <label for="roomWidth">Room Width (Feet):</label>
                <input type="number" id="roomWidth" class="pntInput" value="12" min="1" step="any">
            </div>
            <div class="pntField">
                <label for="roomHeight">Ceiling Height (Feet):</label>
                <input type="number" id="roomHeight" class="pntInput" value="9" min="6" step="any">
            </div>
            <div class="pntField">
                <label for="numCoats">Number of Paint Coats:</label>
                <select id="numCoats" class="pntSelect">
                    <option value="1">1 Coat (Touch-up / Same Color)</option>
                    <option value="2" selected>2 Coats (Recommended Standard)</option>
                    <option value="3">3 Coats (Drastic Dark to Light Change)</option>
                </select>
            </div>
        </div>

        <!-- Openings & Options Form -->
        <div class="pntFormGrid">
            <div class="pntField">
                <label for="numDoors">Number of Standard Doors:</label>
                <input type="number" id="numDoors" class="pntInput" value="2" min="0" step="1">
            </div>
            <div class="pntField">
                <label for="numWindows">Number of Standard Windows:</label>
                <input type="number" id="numWindows" class="pntInput" value="2" min="0" step="1">
            </div>
            <div class="pntField">
                <label for="includeCeiling">Paint Ceiling Too?</label>
                <select id="includeCeiling" class="pntSelect">
                    <option value="no" selected>No (Walls Only)</option>
                    <option value="yes">Yes (Include Ceiling Area)</option>
                </select>
            </div>
            <div class="pntField">
                <label for="costPerGallon">Paint Price per Gallon ($):</label>
                <input type="number" id="costPerGallon" class="pntInput" value="45" min="0" step="any">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_20c6d9cc" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Paint
            </button>
            <button type="button" id="btnResetTool_20c6d9cc" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="pntHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroPntLbl">Total Paint Required (2 Coats)</div>
            <div class="resPntBig" id="resPntBig">3 Gallons (2.42 Exact)</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resPntSummary">Net Paintable Area: 424 sq ft &bull; Metric: 9.2 Liters &bull; Est. Paint Cost: $135.00</div>
        </div>

        <!-- Metrics Grid -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-boxes-stacked" style="color: #db2777;"></i> Detailed Packaging &amp; Primer Summary:</div>
        <div class="pntStatsGrid">
            <div class="pntStatBox">
                <div class="pntStatLbl">1-Gallon Cans to Buy</div>
                <div class="pntStatVal" id="stGallons" style="color: #db2777;">3 Gallons</div>
            </div>
            <div class="pntStatBox">
                <div class="pntStatLbl">Liters Equivalent</div>
                <div class="pntStatVal" id="stLiters" style="color: #0284c7;">9.2 Liters</div>
            </div>
            <div class="pntStatBox">
                <div class="pntStatLbl">Net Wall Surface Area</div>
                <div class="pntStatVal" id="stNetArea" style="color: #059669;">424.0 sq ft</div>
            </div>
            <div class="pntStatBox">
                <div class="pntStatLbl">Primer Required (1 Coat)</div>
                <div class="pntStatVal" id="stPrimer" style="color: #9333ea;">2 Gallons (1.21 Gal)</div>
            </div>
            <div class="pntStatBox">
                <div class="pntStatLbl">Perimeter Baseboard Trim</div>
                <div class="pntStatVal" id="stTrim" style="color: #ea580c;">56.0 Linear ft</div>
            </div>
            <div class="pntStatBox">
                <div class="pntStatLbl">Total Estimated Cost</div>
                <div class="pntStatVal" id="stTotalCost" style="color: #0d9488;">$135.00</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="pntGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #db2777;"></i> Paint Coverage &amp; Application Guidelines</h4>
            <ul class="pntGuideList">
                <li><strong>Standard Coverage Rule:</strong> 1 Gallon of quality interior latex paint covers $\approx 350 - 400\text{ sq ft}$ of smooth wall surface per coat.</li>
                <li><strong>Standard Deductions:</strong> Each standard door subtracts $\approx 21\text{ sq ft}$, and each standard window subtracts $\approx 15\text{ sq ft}$.</li>
                <li><strong>When is Primer Needed?</strong> A separate coat of primer is recommended for unpainted bare drywall, patched plaster, raw wood, or when converting high-gloss to matte finishes.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const roomLength = document.getElementById('roomLength');
    const roomWidth = document.getElementById('roomWidth');
    const roomHeight = document.getElementById('roomHeight');
    const numCoats = document.getElementById('numCoats');
    const numDoors = document.getElementById('numDoors');
    const numWindows = document.getElementById('numWindows');
    const includeCeiling = document.getElementById('includeCeiling');
    const costPerGallon = document.getElementById('costPerGallon');

    const resPntBig = document.getElementById('resPntBig');
    const resPntSummary = document.getElementById('resPntSummary');

    const stGallons = document.getElementById('stGallons');
    const stLiters = document.getElementById('stLiters');
    const stNetArea = document.getElementById('stNetArea');
    const stPrimer = document.getElementById('stPrimer');
    const stTrim = document.getElementById('stTrim');
    const stTotalCost = document.getElementById('stTotalCost');

    function calculate() {
        const l = parseFloat(roomLength.value) || 0;
        const w = parseFloat(roomWidth.value) || 0;
        const h = parseFloat(roomHeight.value) || 0;
        const coats = parseInt(numCoats.value) || 2;
        const doors = parseInt(numDoors.value) || 0;
        const windows = parseInt(numWindows.value) || 0;
        const withCeiling = includeCeiling.value === 'yes';
        const pricePerGal = parseFloat(costPerGallon.value) || 0;

        const wallGrossArea = 2 * (l + w) * h;
        const deductions = (doors * 21) + (windows * 15);
        let netArea = Math.max(0, wallGrossArea - deductions);

        if (withCeiling) {
            netArea += (l * w);
        }

        const totalPaintCoverageNeeded = netArea * coats;
        const exactGallons = totalPaintCoverageNeeded / 350; // 350 sq ft per gallon
        const buyGallons = Math.ceil(exactGallons);
        const liters = exactGallons * 3.78541;

        const exactPrimerGal = netArea / 350;
        const buyPrimerGal = Math.ceil(exactPrimerGal);

        const perimeter = 2 * (l + w);
        const totalCost = buyGallons * pricePerGal;

        resPntBig.textContent = `${buyGallons} Gallons (${exactGallons.toFixed(2)} Exact)`;
        resPntSummary.textContent = `Net Paintable Area: ${netArea.toFixed(0)} sq ft \u2022 Metric: ${liters.toFixed(1)} Liters \u2022 Est. Paint Cost: $${totalCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

        stGallons.textContent = `${buyGallons} Gallons`;
        stLiters.textContent = `${liters.toFixed(1)} Liters`;
        stNetArea.textContent = `${netArea.toFixed(1)} sq ft`;
        stPrimer.textContent = `${buyPrimerGal} Gallons (${exactPrimerGal.toFixed(2)} Gal)`;
        stTrim.textContent = `${perimeter.toFixed(1)} Linear ft`;
        stTotalCost.textContent = `$${totalCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
    }

    document.querySelectorAll('.pntInput, .pntSelect').forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_20c6d9cc');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_20c6d9cc');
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
