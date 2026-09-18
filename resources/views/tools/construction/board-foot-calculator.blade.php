@extends('layouts.app', ['title' => 'Board Foot Calculator - Hardwood Lumber, FBM & Tally Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .bfCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .bfCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .bfCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(217, 119, 6, 0.15) 0%, rgba(180, 83, 9, 0.15) 100%);
        color: #d97706;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .bfCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .bfCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .bfCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .bfTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .bfTabBtn {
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
    .bfTabBtn.active {
        background: #fef3c7;
        color: #d97706;
    }

    /* Form Grids */
    .bfFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .bfField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .bfField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .bfInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .bfInput:focus {
        outline: none;
        border-color: #d97706;
        box-shadow: 0 0 0 3px rgba(217, 119, 6, 0.15);
    }
    .bfSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }

    /* Hero Banner */
    .bfHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resBfBig {
        font-size: 38px;
        font-weight: 900;
        color: #fbbf24;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .bfStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .bfStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .bfStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .bfStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .bfGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .bfGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="bfCalcWrap">
    <div class="bfCalcHeader">
        <div class="bfCalcBadge"><i class="fas fa-cubes-stacked"></i> Hardwood Lumber, FBM &amp; Sawmill Sizing</div>
        <h1 class="bfCalcTitle">Board Foot Calculator</h1>
        <p class="bfCalcSub">Calculate volume in board feet (BF / FBM), thousand board feet (MBF), weight in pounds, and cost for rough-sawn and milled hardwood lumber.</p>
    </div>

    <div class="bfCalcCard">
        <!-- Tabs -->
        <div class="bfTabs">
            <button type="button" class="bfTabBtn active" id="tabBfInches"><i class="fas fa-ruler-combined"></i> Length in Feet (Standard)</button>
            <button type="button" class="bfTabBtn" id="tabBfAllInches"><i class="fas fa-ruler"></i> All Dimensions in Inches</button>
        </div>

        <!-- Mode 1: Thickness in Inches, Width in Inches, Length in Feet -->
        <div class="bfFormGrid" id="gridBfFeet">
            <div class="bfField">
                <label for="bfThickness">Rough / Quarter Thickness:</label>
                <select id="bfThickness" class="bfSelect">
                    <option value="0.75">¾" (3/4 Lumber)</option>
                    <option value="1.0" selected>4/4 (1.00" Standard 1-inch)</option>
                    <option value="1.25">5/4 (1.25" / 1¼ inch)</option>
                    <option value="1.5">6/4 (1.50" / 1½ inch)</option>
                    <option value="2.0">8/4 (2.00" / 2-inch heavy)</option>
                    <option value="2.5">10/4 (2.50" / 2½ inch)</option>
                    <option value="3.0">12/4 (3.00" / 3-inch slab)</option>
                    <option value="4.0">16/4 (4.00" / 4-inch beam)</option>
                </select>
            </div>
            <div class="bfField">
                <label for="bfWidth">Board Width (Inches):</label>
                <input type="number" id="bfWidth" class="bfInput" value="8" min="0.5" step="any">
            </div>
            <div class="bfField">
                <label for="bfLengthFt">Board Length (Feet):</label>
                <input type="number" id="bfLengthFt" class="bfInput" value="10" min="0.5" step="any">
            </div>
            <div class="bfField">
                <label for="bfQty">Number of Pieces:</label>
                <input type="number" id="bfQty" class="bfInput" value="12" min="1" step="1">
            </div>
        </div>

        <!-- Mode 2: All Inches -->
        <div class="bfFormGrid" id="gridBfInches" style="display: none;">
            <div class="bfField">
                <label for="bfThickIn">Thickness (Inches):</label>
                <input type="number" id="bfThickIn" class="bfInput" value="1.5" min="0.1" step="any">
            </div>
            <div class="bfField">
                <label for="bfWidthIn">Width (Inches):</label>
                <input type="number" id="bfWidthIn" class="bfInput" value="6" min="0.1" step="any">
            </div>
            <div class="bfField">
                <label for="bfLengthIn">Length (Inches):</label>
                <input type="number" id="bfLengthIn" class="bfInput" value="96" min="1" step="any">
            </div>
            <div class="bfField">
                <label for="bfQtyIn">Number of Pieces:</label>
                <input type="number" id="bfQtyIn" class="bfInput" value="10" min="1" step="1">
            </div>
        </div>

        <!-- Species, Waste & Pricing Form -->
        <div class="bfFormGrid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
            <div class="bfField">
                <label for="woodSpeciesBf">Wood Species (Density):</label>
                <select id="woodSpeciesBf" class="bfSelect">
                    <option value="44" selected>Black Walnut (44 lbs/cu ft)</option>
                    <option value="47">White Oak (47 lbs/cu ft)</option>
                    <option value="45">Hard Maple / Sugar Maple (45 lbs/cu ft)</option>
                    <option value="35">Black Cherry (35 lbs/cu ft)</option>
                    <option value="29">Poplar / Tulipwood (29 lbs/cu ft)</option>
                    <option value="42">African Mahogany (42 lbs/cu ft)</option>
                    <option value="34">Douglas Fir (34 lbs/cu ft)</option>
                </select>
            </div>
            <div class="bfField">
                <label for="wasteMargin">Cutting Waste Allowance (%):</label>
                <select id="wasteMargin" class="bfSelect">
                    <option value="0">0% (Exact Net Volume)</option>
                    <option value="10">10% (Clean S4S Boards)</option>
                    <option value="15" selected>15% (Standard Rough Lumber / Knots)</option>
                    <option value="20">20% (Complex Joinery / Figured Grain)</option>
                </select>
            </div>
            <div class="bfField">
                <label for="pricePerBf">Price per Board Foot ($/BF):</label>
                <input type="number" id="pricePerBf" class="bfInput" value="9.50" min="0" step="any">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_f97975f0" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Board Foot
            </button>
            <button type="button" id="btnResetTool_f97975f0" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="bfHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroBfLbl">Total Board Footage Required (with 15% Waste)</div>
            <div class="resBfBig" id="resBfBig">92.00 Board Feet</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resBfSummary">Net: 80.00 BF &bull; Individual: 6.67 BF/board &bull; Weight: ~293.3 lbs &bull; Est. Total Cost: $874.00</div>
        </div>

        <!-- Metrics Grid -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-boxes-stacked" style="color: #d97706;"></i> Comprehensive Sawmill &amp; Lumberyard Specs:</div>
        <div class="bfStatsGrid">
            <div class="bfStatBox">
                <div class="bfStatLbl">Total Gross Board Feet (FBM)</div>
                <div class="bfStatVal" id="stGrossBf" style="color: #d97706;">92.00 FBM</div>
            </div>
            <div class="bfStatBox">
                <div class="bfStatLbl">Net Board Feet (Exact)</div>
                <div class="bfStatVal" id="stNetBf" style="color: #0284c7;">80.00 FBM</div>
            </div>
            <div class="bfStatBox">
                <div class="bfStatLbl">Thousand Board Feet (MBF)</div>
                <div class="bfStatVal" id="stMbf" style="color: #059669;">0.092 MBF</div>
            </div>
            <div class="bfStatBox">
                <div class="bfStatLbl">Estimated Total Lumber Weight</div>
                <div class="bfStatVal" id="stBfWeight" style="color: #ea580c;">293.3 lbs (133.0 kg)</div>
            </div>
            <div class="bfStatBox">
                <div class="bfStatLbl">Total Surface Area (Face Area)</div>
                <div class="bfStatVal" id="stFaceArea" style="color: #9333ea;">80.00 sq ft</div>
            </div>
            <div class="bfStatBox">
                <div class="bfStatLbl">Total Order Purchase Cost</div>
                <div class="bfStatVal" id="stBfTotalCost" style="color: #0d9488;">$874.00</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="bfGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #d97706;"></i> Board Foot Formulas &amp; The Hardwood Quarter System</h4>
            <ul class="bfGuideList">
                <li><strong>Length in Feet:</strong> $\text{Board Feet} = \frac{\text{Thickness (in)} \times \text{Width (in)} \times \text{Length (ft)}}{12}$.</li>
                <li><strong>Length in Inches:</strong> $\text{Board Feet} = \frac{\text{Thickness (in)} \times \text{Width (in)} \times \text{Length (in)}}{144}$.</li>
                <li><strong>The Quarter System:</strong> Hardwood sawmills measure rough-sawn lumber thickness in quarters of an inch: $4/4 = 1"$, $5/4 = 1\frac{1}{4}"$, $6/4 = 1\frac{1}{2}"$, and $8/4 = 2"$.</li>
                <li><strong>Sawmill Waste Allowance:</strong> Rough lumber contains checks, sapwood, and wane; woodworkers typically buy $+15\%$ to $+20\%$ above net finished dimensions.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabBfInches = document.getElementById('tabBfInches');
    const tabBfAllInches = document.getElementById('tabBfAllInches');

    const gridBfFeet = document.getElementById('gridBfFeet');
    const gridBfInches = document.getElementById('gridBfInches');

    const woodSpeciesBf = document.getElementById('woodSpeciesBf');
    const wasteMargin = document.getElementById('wasteMargin');
    const pricePerBf = document.getElementById('pricePerBf');

    const resBfBig = document.getElementById('resBfBig');
    const resBfSummary = document.getElementById('resBfSummary');

    const stGrossBf = document.getElementById('stGrossBf');
    const stNetBf = document.getElementById('stNetBf');
    const stMbf = document.getElementById('stMbf');
    const stBfWeight = document.getElementById('stBfWeight');
    const stFaceArea = document.getElementById('stFaceArea');
    const stBfTotalCost = document.getElementById('stBfTotalCost');

    let mode = 'feet'; // 'feet' or 'allInches'

    function setTab(m) {
        mode = m;
        [tabBfInches, tabBfAllInches].forEach(t => t.classList.remove('active'));
        [gridBfFeet, gridBfInches].forEach(g => g.style.display = 'none');

        if (m === 'feet') {
            tabBfInches.classList.add('active');
            gridBfFeet.style.display = 'grid';
        } else if (m === 'allInches') {
            tabBfAllInches.classList.add('active');
            gridBfInches.style.display = 'grid';
        }
        calculate();
    }

    tabBfInches.onclick = () => setTab('feet');
    tabBfAllInches.onclick = () => setTab('allInches');

    function calculate() {
        let singleBf = 0;
        let qty = 1;
        let faceSqFt = 0;

        if (mode === 'feet') {
            const t = parseFloat(document.getElementById('bfThickness').value) || 1.0;
            const w = parseFloat(document.getElementById('bfWidth').value) || 0;
            const l = parseFloat(document.getElementById('bfLengthFt').value) || 0;
            qty = parseInt(document.getElementById('bfQty').value) || 1;

            singleBf = (t * w * l) / 12;
            faceSqFt = (w / 12) * l * qty;
        } else if (mode === 'allInches') {
            const t = parseFloat(document.getElementById('bfThickIn').value) || 0;
            const w = parseFloat(document.getElementById('bfWidthIn').value) || 0;
            const l = parseFloat(document.getElementById('bfLengthIn').value) || 0;
            qty = parseInt(document.getElementById('bfQtyIn').value) || 1;

            singleBf = (t * w * l) / 144;
            faceSqFt = ((w * l) / 144) * qty;
        }

        const netBf = singleBf * qty;
        const wastePct = (parseFloat(wasteMargin.value) || 0) / 100;
        const grossBf = netBf * (1 + wastePct);
        const mbf = grossBf / 1000;

        const density = parseFloat(woodSpeciesBf.value) || 44;
        // 1 Board Foot = 1/12 cubic foot
        const cuFt = grossBf / 12;
        const weightLbs = cuFt * density;
        const price = parseFloat(pricePerBf.value) || 0;
        const totalCost = grossBf * price;

        resBfBig.textContent = `${grossBf.toFixed(2)} Board Feet`;
        resBfSummary.textContent = `Net: ${netBf.toFixed(2)} BF \u2022 Individual: ${singleBf.toFixed(2)} BF/board \u2022 Weight: ~${weightLbs.toFixed(1)} lbs \u2022 Est. Cost: $${totalCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

        stGrossBf.textContent = `${grossBf.toFixed(2)} FBM`;
        stNetBf.textContent = `${netBf.toFixed(2)} FBM`;
        stMbf.textContent = `${mbf.toFixed(3)} MBF`;
        stBfWeight.textContent = `${weightLbs.toFixed(1)} lbs (${(weightLbs * 0.453592).toFixed(1)} kg)`;
        stFaceArea.textContent = `${faceSqFt.toFixed(2)} sq ft`;
        stBfTotalCost.textContent = `$${totalCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
    }

    document.querySelectorAll('.bfInput, .bfSelect').forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_f97975f0');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_f97975f0');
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
