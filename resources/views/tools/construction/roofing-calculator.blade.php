@extends('layouts.app', ['title' => 'Roofing Calculator - Squares, Bundles, Pitch & Materials Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .roofCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .roofCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .roofCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.15) 0%, rgba(15, 23, 42, 0.15) 100%);
        color: #0f172a;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .roofCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .roofCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .roofCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Form Grids */
    .roofFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .roofField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .roofField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .roofInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .roofInput:focus {
        outline: none;
        border-color: #0f172a;
        box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.15);
    }
    .roofSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }

    /* Hero Banner */
    .roofHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resRoofBig {
        font-size: 38px;
        font-weight: 900;
        color: #38bdf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .roofStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .roofStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .roofStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .roofStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .roofGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .roofGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="roofCalcWrap">
    <div class="roofCalcHeader">
        <div class="roofCalcBadge"><i class="fas fa-house-chimney"></i> Roof Squares, Shingle Bundles &amp; Pitch Multiplier</div>
        <h1 class="roofCalcTitle">Roofing Calculator</h1>
        <p class="roofCalcSub">Calculate total roof squares, shingle bundle counts, synthetic underlayment rolls, ridge caps, and pitch slope adjustments for your re-roofing project.</p>
    </div>

    <div class="roofCalcCard">
        <!-- Building Footprint Form -->
        <div class="roofFormGrid">
            <div class="roofField">
                <label for="houseLength">House Footprint Length (Feet):</label>
                <input type="number" id="houseLength" class="roofInput" value="50" min="1" step="any">
            </div>
            <div class="roofField">
                <label for="houseWidth">House Footprint Width (Feet):</label>
                <input type="number" id="houseWidth" class="roofInput" value="30" min="1" step="any">
            </div>
            <div class="roofField">
                <label for="roofPitch">Roof Pitch / Slope (Rise : 12):</label>
                <select id="roofPitch" class="roofSelect">
                    <option value="0">Flat Roof (0 : 12) - Factor 1.00</option>
                    <option value="3">3 : 12 (Low Slope) - Factor 1.031</option>
                    <option value="4">4 : 12 (Moderate Slope) - Factor 1.054</option>
                    <option value="5">5 : 12 (Standard Gable) - Factor 1.083</option>
                    <option value="6" selected>6 : 12 (Common Residential) - Factor 1.118</option>
                    <option value="8">8 : 12 (Steep Slope) - Factor 1.202</option>
                    <option value="10">10 : 12 (Very Steep) - Factor 1.302</option>
                    <option value="12">12 : 12 (45° Angle Steep) - Factor 1.414</option>
                </select>
            </div>
            <div class="roofField">
                <label for="eavesOverhang">Eaves &amp; Rake Overhang (Inches):</label>
                <input type="number" id="eavesOverhang" class="roofInput" value="12" min="0" max="36" step="1">
            </div>
        </div>

        <!-- Complexity & Cost Form -->
        <div class="roofFormGrid">
            <div class="roofField">
                <label for="wasteMargin">Roof Complexity &amp; Waste (%):</label>
                <select id="wasteMargin" class="roofSelect">
                    <option value="10" selected>Simple Gable / Shed Roof (10% Waste)</option>
                    <option value="15">Hip Roof / Valleys &amp; Dormers (15% Waste)</option>
                    <option value="20">Complex Multi-Gable / Turrets (20% Waste)</option>
                </select>
            </div>
            <div class="roofField">
                <label for="costPerSquare">Shingle Price per Square ($):</label>
                <input type="number" id="costPerSquare" class="roofInput" value="115" min="0" step="any">
            </div>
            <div class="roofField">
                <label for="laborPerSquare">Install Labor per Square ($):</label>
                <input type="number" id="laborPerSquare" class="roofInput" value="175" min="0" step="any">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_0c44a697" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Roofing
            </button>
            <button type="button" id="btnResetTool_0c44a697" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="roofHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroRoofLbl">Total Roofing Squares Required (with 10% Waste)</div>
            <div class="resRoofBig" id="resRoofBig">20.5 Squares (62 Bundles)</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resRoofSummary">Actual Surface Area: 2,050 sq ft &bull; Underlayment: 3 Rolls (1000 ft² ea) &bull; Est. Total Cost: $5,945.00</div>
        </div>

        <!-- Metrics Grid -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-boxes-stacked" style="color: #38bdf8;"></i> Complete Roofing Materials Breakdown:</div>
        <div class="roofStatsGrid">
            <div class="roofStatBox">
                <div class="roofStatLbl">Roofing Squares (100 sq ft)</div>
                <div class="roofStatVal" id="stSquares" style="color: #0284c7;">20.5 Squares</div>
            </div>
            <div class="roofStatBox">
                <div class="roofStatLbl">Shingle Bundles (3/Square)</div>
                <div class="roofStatVal" id="stBundles" style="color: #ea580c;">62 Bundles</div>
            </div>
            <div class="roofStatBox">
                <div class="roofStatLbl">Total Surface Area (w/ Waste)</div>
                <div class="roofStatVal" id="stSurfaceArea" style="color: #059669;">2,050.2 sq ft</div>
            </div>
            <div class="roofStatBox">
                <div class="roofStatLbl">Synthetic Underlayment Rolls</div>
                <div class="roofStatVal" id="stUnderlayment" style="color: #9333ea;">3 Rolls (1,000 ft²)</div>
            </div>
            <div class="roofStatBox">
                <div class="roofStatLbl">Ridge Cap Shingles (Est.)</div>
                <div class="roofStatVal" id="stRidgeCaps" style="color: #db2777;">52.0 Linear ft</div>
            </div>
            <div class="roofStatBox">
                <div class="roofStatLbl">Total Cost (Material + Labor)</div>
                <div class="roofStatVal" id="stTotalCost" style="color: #0d9488;">$5,945.00</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="roofGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #0f172a;"></i> Roofing Units &amp; Estimation Guidelines</h4>
            <ul class="roofGuideList">
                <li><strong>What is a Roofing Square?</strong> In construction terminology, $1\text{ Roofing Square} = 100\text{ square feet}$ of roof surface area.</li>
                <li><strong>Shingle Bundles per Square:</strong> Standard 3-Tab and Architectural (Laminate) shingles are packaged with <strong>3 bundles per square</strong> ($33.3\text{ sq ft}$ coverage per bundle).</li>
                <li><strong>Pitch Slope Factor Formula:</strong> $\text{Multiplier} = \sqrt{1 + (\text{Pitch Rise} / 12)^2}$. For a 6:12 pitch, multiplier is $\approx 1.118$.</li>
                <li><strong>Synthetic Underlayment:</strong> Standard heavy-duty synthetic felt rolls cover $1,000\text{ sq ft}$ (10 squares) with a $4"$ overlap.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const houseLength = document.getElementById('houseLength');
    const houseWidth = document.getElementById('houseWidth');
    const roofPitch = document.getElementById('roofPitch');
    const eavesOverhang = document.getElementById('eavesOverhang');
    const wasteMargin = document.getElementById('wasteMargin');
    const costPerSquare = document.getElementById('costPerSquare');
    const laborPerSquare = document.getElementById('laborPerSquare');

    const resRoofBig = document.getElementById('resRoofBig');
    const resRoofSummary = document.getElementById('resRoofSummary');

    const stSquares = document.getElementById('stSquares');
    const stBundles = document.getElementById('stBundles');
    const stSurfaceArea = document.getElementById('stSurfaceArea');
    const stUnderlayment = document.getElementById('stUnderlayment');
    const stRidgeCaps = document.getElementById('stRidgeCaps');
    const stTotalCost = document.getElementById('stTotalCost');

    function calculate() {
        const l = parseFloat(houseLength.value) || 0;
        const w = parseFloat(houseWidth.value) || 0;
        const pitch = parseFloat(roofPitch.value) || 0;
        const overhangInches = parseFloat(eavesOverhang.value) || 0;
        const wastePct = (parseFloat(wasteMargin.value) || 10) / 100;
        const matCost = parseFloat(costPerSquare.value) || 0;
        const labCost = parseFloat(laborPerSquare.value) || 0;

        // Add overhangs to footprint
        const totalL = l + (2 * (overhangInches / 12));
        const totalW = w + (2 * (overhangInches / 12));
        const flatArea = totalL * totalW;

        // Pitch multiplier: sqrt(1 + (pitch / 12)^2)
        const pitchMultiplier = Math.sqrt(1 + Math.pow(pitch / 12, 2));
        const actualSurfaceArea = flatArea * pitchMultiplier;
        const totalAreaWithWaste = actualSurfaceArea * (1 + wastePct);

        const squares = totalAreaWithWaste / 100;
        const bundles = Math.ceil(squares * 3);
        const underlaymentRolls = Math.ceil(totalAreaWithWaste / 1000);
        const ridgeLineFt = totalL; // Main ridge estimate

        const grandTotal = squares * (matCost + labCost);

        resRoofBig.textContent = `${squares.toFixed(1)} Squares (${bundles} Bundles)`;
        resRoofSummary.textContent = `Actual Surface Area: ${totalAreaWithWaste.toFixed(0)} sq ft \u2022 Underlayment: ${underlaymentRolls} Rolls (1000 ft² ea) \u2022 Est. Total Cost: $${grandTotal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

        stSquares.textContent = `${squares.toFixed(1)} Squares`;
        stBundles.textContent = `${bundles} Bundles`;
        stSurfaceArea.textContent = `${totalAreaWithWaste.toFixed(1)} sq ft`;
        stUnderlayment.textContent = `${underlaymentRolls} Rolls (1,000 ft²)`;
        stRidgeCaps.textContent = `${ridgeLineFt.toFixed(1)} Linear ft`;
        stTotalCost.textContent = `$${grandTotal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
    }

    document.querySelectorAll('.roofInput, .roofSelect').forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_0c44a697');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_0c44a697');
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
