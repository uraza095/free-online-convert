@extends('layouts.app', ['title' => 'Brick Calculator - Wall Bricks, Mortar & Material Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .brkCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .brkCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .brkCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(220, 38, 38, 0.15) 0%, rgba(185, 28, 28, 0.15) 100%);
        color: #dc2626;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .brkCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .brkCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .brkCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Form Grids */
    .brkFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .brkField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .brkField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .brkInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .brkInput:focus {
        outline: none;
        border-color: #dc2626;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.15);
    }
    .brkSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }

    /* Hero Banner */
    .brkHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resBrkBig {
        font-size: 38px;
        font-weight: 900;
        color: #f87171;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .brkStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .brkStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .brkStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .brkStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .brkGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .brkGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="brkCalcWrap">
    <div class="brkCalcHeader">
        <div class="brkCalcBadge"><i class="fas fa-trowel-bricks"></i> Masonry &amp; Brick Wall Estimator</div>
        <h1 class="brkCalcTitle">Brick Calculator</h1>
        <p class="brkCalcSub">Calculate the exact number of bricks, mortar bags, and sand required for single or double wythe masonry walls including door/window deductions.</p>
    </div>

    <div class="brkCalcCard">
        <!-- Wall Dimensions Form -->
        <div class="brkFormGrid">
            <div class="brkField">
                <label for="wallLength">Wall Length (Feet):</label>
                <input type="number" id="wallLength" class="brkInput" value="20" min="0.5" step="any">
            </div>
            <div class="brkField">
                <label for="wallHeight">Wall Height (Feet):</label>
                <input type="number" id="wallHeight" class="brkInput" value="8" min="0.5" step="any">
            </div>
            <div class="brkField">
                <label for="wallWythe">Wall Structure / Thickness:</label>
                <select id="wallWythe" class="brkSelect">
                    <option value="1" selected>Single Wythe / Half-Brick Wall (4" / 100mm)</option>
                    <option value="2">Double Wythe / Full-Brick Wall (9" / 230mm)</option>
                    <option value="3">Triple Wythe / Heavy Foundation Wall (14" / 350mm)</option>
                </select>
            </div>
            <div class="brkField">
                <label for="brickSizePreset">Standard Brick Size Preset:</label>
                <select id="brickSizePreset" class="brkSelect">
                    <option value="US_MODULAR" selected>US Modular (7 ⅝" × 3 ⅝" × 2 ¼")</option>
                    <option value="US_STANDARD">US Standard (8" × 3 ¾" × 2 ¼")</option>
                    <option value="UK_STANDARD">UK Standard (215mm × 102.5mm × 65mm)</option>
                    <option value="INDIAN_STD">Indian Standard (190mm × 90mm × 90mm)</option>
                    <option value="METRIC_MOD">Metric Modular (190mm × 90mm × 57mm)</option>
                </select>
            </div>
        </div>

        <!-- Openings & Mortar Details -->
        <div class="brkFormGrid">
            <div class="brkField">
                <label for="openingsArea">Doors &amp; Windows Deductions (sq ft):</label>
                <input type="number" id="openingsArea" class="brkInput" value="21" min="0" step="any" placeholder="e.g. 21 sq ft for door">
            </div>
            <div class="brkField">
                <label for="mortarJoint">Mortar Joint Thickness (Inches):</label>
                <select id="mortarJoint" class="brkSelect">
                    <option value="0.375" selected>⅜ Inch (10 mm) - Standard Joint</option>
                    <option value="0.500">½ Inch (12.5 mm) - Thick Joint</option>
                    <option value="0.250">¼ Inch (6 mm) - Thin Joint</option>
                </select>
            </div>
            <div class="brkField">
                <label for="wasteMargin">Waste Allowance (%):</label>
                <select id="wasteMargin" class="brkSelect">
                    <option value="5">5% (Minimal)</option>
                    <option value="10" selected>10% (Recommended Standard)</option>
                    <option value="15">15% (Custom Cuts &amp; Corners)</option>
                </select>
            </div>
            <div class="brkField">
                <label for="brickUnitCost">Cost per Single Brick ($):</label>
                <input type="number" id="brickUnitCost" class="brkInput" value="0.75" min="0" step="any">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_af20d811" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Brick
            </button>
            <button type="button" id="btnResetTool_af20d811" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="brkHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroBrkLbl">Total Bricks Required (with 10% Waste)</div>
            <div class="resBrkBig" id="resBrkBig">1,029 Bricks</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resBrkSummary">Net Wall Area: 139 sq ft &bull; Mortar: 6.8 Bags (80lb) &bull; Est. Brick Cost: $771.75</div>
        </div>

        <!-- Metrics Grid -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-boxes-stacked" style="color: #dc2626;"></i> Comprehensive Masonry Material Bill:</div>
        <div class="brkStatsGrid">
            <div class="brkStatBox">
                <div class="brkStatLbl">Total Bricks Required</div>
                <div class="brkStatVal" id="stBricksCount" style="color: #dc2626;">1,029 Bricks</div>
            </div>
            <div class="brkStatBox">
                <div class="brkStatLbl">Net Wall Surface Area</div>
                <div class="brkStatVal" id="stNetArea" style="color: #ea580c;">139.0 sq ft</div>
            </div>
            <div class="brkStatBox">
                <div class="brkStatLbl">Mortar Bags (80 lb / Type N)</div>
                <div class="brkStatVal" id="stMortarBags" style="color: #0284c7;">7 Bags</div>
            </div>
            <div class="brkStatBox">
                <div class="brkStatLbl">Masonry Sand Required</div>
                <div class="brkStatVal" id="stSandLbs" style="color: #059669;">1,420 lbs (0.71 Tons)</div>
            </div>
            <div class="brkStatBox">
                <div class="brkStatLbl">Bricks per Square Foot</div>
                <div class="brkStatVal" id="stBrkPerSqFt" style="color: #9333ea;">6.73 Bricks/ft²</div>
            </div>
            <div class="brkStatBox">
                <div class="brkStatLbl">Total Brick Purchase Cost</div>
                <div class="brkStatVal" id="stTotalCost" style="color: #0d9488;">$771.75</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="brkGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #dc2626;"></i> Masonry Estimation Rules</h4>
            <ul class="brkGuideList">
                <li><strong>Nominal vs Actual Size:</strong> Bricks are laid with mortar joints. Nominal size includes the brick dimensions plus one mortar joint (typically $\frac{3}{8}"$ or $10\text{ mm}$).</li>
                <li><strong>Wythe Count Multiplier:</strong> Single wythe (half brick) walls use $1\times$ face area, double wythe (full 9" solid brick) walls double the brick count ($2\times$).</li>
                <li><strong>Mortar Consumption:</strong> Standard masonry typically consumes $\approx 1$ 80-lb bag of Type N/S masonry cement per 120 to 140 modular bricks.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const wallLength = document.getElementById('wallLength');
    const wallHeight = document.getElementById('wallHeight');
    const wallWythe = document.getElementById('wallWythe');
    const brickSizePreset = document.getElementById('brickSizePreset');
    const openingsArea = document.getElementById('openingsArea');
    const mortarJoint = document.getElementById('mortarJoint');
    const wasteMargin = document.getElementById('wasteMargin');
    const brickUnitCost = document.getElementById('brickUnitCost');

    const resBrkBig = document.getElementById('resBrkBig');
    const resBrkSummary = document.getElementById('resBrkSummary');

    const stBricksCount = document.getElementById('stBricksCount');
    const stNetArea = document.getElementById('stNetArea');
    const stMortarBags = document.getElementById('stMortarBags');
    const stSandLbs = document.getElementById('stSandLbs');
    const stBrkPerSqFt = document.getElementById('stBrkPerSqFt');
    const stTotalCost = document.getElementById('stTotalCost');

    // Preset Dimensions in inches: [Length, Width, Height]
    const presets = {
        'US_MODULAR': [7.625, 3.625, 2.25],
        'US_STANDARD': [8.0, 3.75, 2.25],
        'UK_STANDARD': [215 / 25.4, 102.5 / 25.4, 65 / 25.4],
        'INDIAN_STD': [190 / 25.4, 90 / 25.4, 90 / 25.4],
        'METRIC_MOD': [190 / 25.4, 90 / 25.4, 57 / 25.4]
    };

    function calculate() {
        const l = parseFloat(wallLength.value) || 0;
        const h = parseFloat(wallHeight.value) || 0;
        const wythe = parseInt(wallWythe.value) || 1;
        const opening = parseFloat(openingsArea.value) || 0;
        const joint = parseFloat(mortarJoint.value) || 0.375;
        const wastePct = (parseFloat(wasteMargin.value) || 0) / 100;
        const costPerBrk = parseFloat(brickUnitCost.value) || 0;

        const grossArea = l * h;
        const netArea = Math.max(0, grossArea - opening);

        const dims = presets[brickSizePreset.value] || presets['US_MODULAR'];
        const brkLen = dims[0];
        const brkHt = dims[2];

        // Brick face area in square inches (including mortar joint)
        const nomFaceAreaSqIn = (brkLen + joint) * (brkHt + joint);
        // Bricks per single square foot
        const bricksPerSqFt = 144 / nomFaceAreaSqIn;

        const baseBricks = netArea * bricksPerSqFt * wythe;
        const totalBricks = Math.ceil(baseBricks * (1 + wastePct));

        // Mortar calculation: approx 1 80lb bag per 130 modular bricks
        const mortarBags = Math.ceil(totalBricks / 130);
        // Sand calculation: approx 3 cubic feet (240 lbs) per 80lb mortar bag
        const sandLbs = mortarBags * 240;
        const sandTons = sandLbs / 2000;

        const totalCost = totalBricks * costPerBrk;

        resBrkBig.textContent = `${totalBricks.toLocaleString()} Bricks`;
        resBrkSummary.textContent = `Net Wall Area: ${netArea.toFixed(1)} sq ft \u2022 Mortar: ${mortarBags} Bags (80lb) \u2022 Est. Brick Cost: $${totalCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

        stBricksCount.textContent = `${totalBricks.toLocaleString()} Bricks`;
        stNetArea.textContent = `${netArea.toFixed(1)} sq ft`;
        stMortarBags.textContent = `${mortarBags} Bags`;
        stSandLbs.textContent = `${sandLbs.toLocaleString()} lbs (${sandTons.toFixed(2)} Tons)`;
        stBrkPerSqFt.textContent = `${(bricksPerSqFt * wythe).toFixed(2)} / ft²`;
        stTotalCost.textContent = `$${totalCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
    }

    document.querySelectorAll('.brkInput, .brkSelect').forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_af20d811');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_af20d811');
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
