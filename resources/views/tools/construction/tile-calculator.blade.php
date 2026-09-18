@extends('layouts.app', ['title' => 'Tile Calculator - Floor & Wall Tiles, Boxes & Grout Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .tileCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .tileCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .tileCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(14, 165, 233, 0.15) 0%, rgba(2, 132, 199, 0.15) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .tileCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .tileCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .tileCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Form Grids */
    .tileFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .tileField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .tileField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .tileInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .tileInput:focus {
        outline: none;
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.15);
    }
    .tileSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }

    /* Hero Banner */
    .tileHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resTileBig {
        font-size: 38px;
        font-weight: 900;
        color: #38bdf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .tileStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .tileStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .tileStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .tileStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .tileGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .tileGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="tileCalcWrap">
    <div class="tileCalcHeader">
        <div class="tileCalcBadge"><i class="fas fa-table-cells"></i> Floor, Wall, Backsplash &amp; Grout Estimator</div>
        <h1 class="tileCalcTitle">Tile Calculator</h1>
        <p class="tileCalcSub">Calculate the number of individual tiles, full boxes, mortar thin-set, and grout bags required for your floor or bathroom wall tiling project.</p>
    </div>

    <div class="tileCalcCard">
        <!-- Room Area Form -->
        <div class="tileFormGrid">
            <div class="tileField">
                <label for="roomLength">Area Length (Feet):</label>
                <input type="number" id="roomLength" class="tileInput" value="15" min="0.5" step="any">
            </div>
            <div class="tileField">
                <label for="roomWidth">Area Width (Feet):</label>
                <input type="number" id="roomWidth" class="tileInput" value="12" min="0.5" step="any">
            </div>
            <div class="tileField">
                <label for="tilePreset">Tile Dimensions Preset:</label>
                <select id="tilePreset" class="tileSelect">
                    <option value="12x12" selected>12" × 12" (Standard Floor Tile)</option>
                    <option value="12x24">12" × 24" (Large Format Rectangle)</option>
                    <option value="24x24">24" × 24" (Modern Extra Large Format)</option>
                    <option value="6x24">6" × 24" (Wood Look Plank)</option>
                    <option value="4x4">4" × 4" (Classic Square Wall Tile)</option>
                    <option value="3x6">3" × 6" (Classic Subway Backsplash)</option>
                    <option value="2x2">2" × 2" (Mosaic Sheet)</option>
                </select>
            </div>
            <div class="tileField">
                <label for="groutGap">Grout Joint Gap (Inches):</label>
                <select id="groutGap" class="tileSelect">
                    <option value="0.0625">1/16" (1.5 mm) - Tight Rectified</option>
                    <option value="0.125" selected>1/8" (3 mm) - Standard Floor</option>
                    <option value="0.1875">3/16" (4.5 mm) - Non-Rectified</option>
                    <option value="0.250">1/4" (6 mm) - Wide Rustic</option>
                </select>
            </div>
        </div>

        <!-- Box details & Pattern Waste -->
        <div class="tileFormGrid">
            <div class="tileField">
                <label for="tilePattern">Laying Pattern / Waste Margin:</label>
                <select id="tilePattern" class="tileSelect">
                    <option value="10" selected>Standard Straight Grid (10% Waste)</option>
                    <option value="15">Diagonal / 45° Diamond Layout (15% Waste)</option>
                    <option value="15">Herringbone / Chevron Pattern (15% Waste)</option>
                    <option value="12">Running Bond / 50% Offset (12% Waste)</option>
                    <option value="20">Complex Curved / Mosaic Cuts (20% Waste)</option>
                </select>
            </div>
            <div class="tileField">
                <label for="tilesPerBox">Tiles Per Box (or Sq Ft Per Box):</label>
                <input type="number" id="tilesPerBox" class="tileInput" value="10" min="1" step="1">
            </div>
            <div class="tileField">
                <label for="costPerSqFt">Tile Price per Square Foot ($):</label>
                <input type="number" id="costPerSqFt" class="tileInput" value="3.50" min="0" step="any">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_f594b6b2" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Tile
            </button>
            <button type="button" id="btnResetTool_f594b6b2" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="tileHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroTileLbl">Total Tiles Required (with 10% Waste)</div>
            <div class="resTileBig" id="resTileBig">198 Tiles (20 Boxes)</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resTileSummary">Net Area: 180 sq ft &bull; Total Coverage with Waste: 198 sq ft &bull; Est. Tile Cost: $693.00</div>
        </div>

        <!-- Metrics Grid -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-boxes-stacked" style="color: #0284c7;"></i> Complete Installation Material Bill:</div>
        <div class="tileStatsGrid">
            <div class="tileStatBox">
                <div class="tileStatLbl">Individual Tiles Needed</div>
                <div class="tileStatVal" id="stTotalTiles" style="color: #0284c7;">198 Tiles</div>
            </div>
            <div class="tileStatBox">
                <div class="tileStatLbl">Boxes to Purchase</div>
                <div class="tileStatVal" id="stTotalBoxes" style="color: #ea580c;">20 Boxes</div>
            </div>
            <div class="tileStatBox">
                <div class="tileStatLbl">Total Square Footage (w/ Waste)</div>
                <div class="tileStatVal" id="stTotalSqFt" style="color: #059669;">198.0 sq ft</div>
            </div>
            <div class="tileStatBox">
                <div class="tileStatLbl">Thin-Set Mortar (50 lb Bags)</div>
                <div class="tileStatVal" id="stMortarBags" style="color: #9333ea;">4 Bags</div>
            </div>
            <div class="tileStatBox">
                <div class="tileStatLbl">Grout Required (25 lb Bags)</div>
                <div class="tileStatVal" id="stGroutBags" style="color: #db2777;">1 Bag (~16 lbs)</div>
            </div>
            <div class="tileStatBox">
                <div class="tileStatLbl">Estimated Tile Material Cost</div>
                <div class="tileStatVal" id="stTotalCost" style="color: #0d9488;">$693.00</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="tileGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #0284c7;"></i> Tiling Calculation &amp; Coverage Rules</h4>
            <ul class="tileGuideList">
                <li><strong>Tile Face Coverage:</strong> Area per tile $(\text{sq ft}) = \frac{\text{Width (in)} \times \text{Length (in)}}{144}$.</li>
                <li><strong>Waste Factor Guidelines:</strong> Straight grid installations need $\approx 10\%$ extra for edge cuts. Diagonal (45°) and herringbone patterns require $15\% - 20\%$ extra due to triangular border offcuts.</li>
                <li><strong>Thin-Set Mortar Coverage:</strong> One 50-lb bag of modified thin-set covers $\approx 45 - 50 \text{ sq ft}$ with a standard $\frac{1}{4}" \times \frac{3}{8}"$ square notch trowel.</li>
                <li><strong>Keep Extra Spares:</strong> Always save at least 1 unopened box of tiles for future pipe repairs, cracked tile replacements, or tile batch dye-lot matches.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const roomLength = document.getElementById('roomLength');
    const roomWidth = document.getElementById('roomWidth');
    const tilePreset = document.getElementById('tilePreset');
    const groutGap = document.getElementById('groutGap');
    const tilePattern = document.getElementById('tilePattern');
    const tilesPerBox = document.getElementById('tilesPerBox');
    const costPerSqFt = document.getElementById('costPerSqFt');

    const resTileBig = document.getElementById('resTileBig');
    const resTileSummary = document.getElementById('resTileSummary');

    const stTotalTiles = document.getElementById('stTotalTiles');
    const stTotalBoxes = document.getElementById('stTotalBoxes');
    const stTotalSqFt = document.getElementById('stTotalSqFt');
    const stMortarBags = document.getElementById('stMortarBags');
    const stGroutBags = document.getElementById('stGroutBags');
    const stTotalCost = document.getElementById('stTotalCost');

    const tileDims = {
        '12x12': [12, 12],
        '12x24': [12, 24],
        '24x24': [24, 24],
        '6x24': [6, 24],
        '4x4': [4, 4],
        '3x6': [3, 6],
        '2x2': [2, 2]
    };

    function calculate() {
        const l = parseFloat(roomLength.value) || 0;
        const w = parseFloat(roomWidth.value) || 0;
        const wastePct = (parseFloat(tilePattern.value) || 10) / 100;
        const perBox = parseInt(tilesPerBox.value) || 10;
        const unitCost = parseFloat(costPerSqFt.value) || 0;

        const netAreaSqFt = l * w;
        const totalAreaSqFt = netAreaSqFt * (1 + wastePct);

        const dims = tileDims[tilePreset.value] || [12, 12];
        const tileAreaSqFt = (dims[0] * dims[1]) / 144;

        const baseTiles = netAreaSqFt / tileAreaSqFt;
        const totalTiles = Math.ceil(baseTiles * (1 + wastePct));
        const totalBoxes = Math.ceil(totalTiles / perBox);

        // Thin-set mortar: approx 1 50lb bag per 48 sq ft
        const thinsetBags = Math.ceil(totalAreaSqFt / 48);

        // Grout estimation (lbs): (L+W)/(L*W) * Area * joint * thickness * density
        const joint = parseFloat(groutGap.value) || 0.125;
        const thickness = 0.375; // average tile thickness ~ 3/8"
        const groutLbs = ((dims[0] + dims[1]) / (dims[0] * dims[1])) * totalAreaSqFt * joint * thickness * 1.5;
        const groutBags = Math.ceil(groutLbs / 25);

        const totalCost = totalAreaSqFt * unitCost;

        resTileBig.textContent = `${totalTiles.toLocaleString()} Tiles (${totalBoxes} Boxes)`;
        resTileSummary.textContent = `Net Area: ${netAreaSqFt.toFixed(1)} sq ft \u2022 Total Coverage with Waste: ${totalAreaSqFt.toFixed(1)} sq ft \u2022 Est. Tile Cost: $${totalCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

        stTotalTiles.textContent = `${totalTiles.toLocaleString()} Tiles`;
        stTotalBoxes.textContent = `${totalBoxes} Boxes`;
        stTotalSqFt.textContent = `${totalAreaSqFt.toFixed(1)} sq ft`;
        stMortarBags.textContent = `${thinsetBags} Bags (50 lb)`;
        stGroutBags.textContent = `${groutBags} Bag (~${groutLbs.toFixed(0)} lbs)`;
        stTotalCost.textContent = `$${totalCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
    }

    document.querySelectorAll('.tileInput, .tileSelect').forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_f594b6b2');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_f594b6b2');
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
