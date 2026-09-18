@extends('layouts.app', ['title' => 'Lumber Calculator - Board Feet (FBM), Wall Studs & Weight Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .lmbCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .lmbCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .lmbCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(180, 83, 9, 0.15) 0%, rgba(146, 64, 14, 0.15) 100%);
        color: #b45309;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .lmbCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .lmbCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .lmbCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .lmbTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .lmbTabBtn {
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
    .lmbTabBtn.active {
        background: #fef3c7;
        color: #b45309;
    }

    /* Form Grids */
    .lmbFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .lmbField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .lmbField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .lmbInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .lmbInput:focus {
        outline: none;
        border-color: #b45309;
        box-shadow: 0 0 0 3px rgba(180, 83, 9, 0.15);
    }
    .lmbSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }

    /* Hero Banner */
    .lmbHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resLmbBig {
        font-size: 38px;
        font-weight: 900;
        color: #fbbf24;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .lmbStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .lmbStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .lmbStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .lmbStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .lmbGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .lmbGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="lmbCalcWrap">
    <div class="lmbCalcHeader">
        <div class="lmbCalcBadge"><i class="fas fa-tree"></i> Board Feet (FBM), Wall Studs, Framing &amp; Weight</div>
        <h1 class="lmbCalcTitle">Lumber Calculator</h1>
        <p class="lmbCalcSub">Calculate total board footage (BF / FBM), wall stud framing lumber, linear feet, piece weight, and material purchase cost.</p>
    </div>

    <div class="lmbCalcCard">
        <!-- Tabs -->
        <div class="lmbTabs">
            <button type="button" class="lmbTabBtn active" id="tabLmbBf"><i class="fas fa-cubes"></i> Board Feet (FBM) Volume</button>
            <button type="button" class="lmbTabBtn" id="tabLmbStuds"><i class="fas fa-bars-staggered"></i> Wall Stud Framing Estimator</button>
        </div>

        <!-- Mode 1: Board Feet Form -->
        <div class="lmbFormGrid" id="gridLmbBf">
            <div class="lmbField">
                <label for="lmbPreset">Nominal Lumber Dimension Preset:</label>
                <select id="lmbPreset" class="lmbSelect">
                    <option value="2x4" selected>2 × 4 (Actual: 1.5" × 3.5")</option>
                    <option value="2x6">2 × 6 (Actual: 1.5" × 5.5")</option>
                    <option value="2x8">2 × 8 (Actual: 1.5" × 7.25")</option>
                    <option value="2x10">2 × 10 (Actual: 1.5" × 9.25")</option>
                    <option value="2x12">2 × 12 (Actual: 1.5" × 11.25")</option>
                    <option value="4x4">4 × 4 (Actual: 3.5" × 3.5")</option>
                    <option value="4x6">4 × 6 (Actual: 3.5" × 5.5")</option>
                    <option value="1x4">1 × 4 (Actual: 0.75" × 3.5")</option>
                    <option value="1x6">1 × 6 (Actual: 0.75" × 5.5")</option>
                </select>
            </div>
            <div class="lmbField">
                <label for="boardLength">Board Length (Feet):</label>
                <select id="boardLength" class="lmbSelect">
                    <option value="8" selected>8 Feet (Standard)</option>
                    <option value="10">10 Feet</option>
                    <option value="12">12 Feet</option>
                    <option value="14">14 Feet</option>
                    <option value="16">16 Feet</option>
                    <option value="20">20 Feet</option>
                </select>
            </div>
            <div class="lmbField">
                <label for="boardQty">Quantity of Pieces:</label>
                <input type="number" id="boardQty" class="lmbInput" value="20" min="1" step="1">
            </div>
        </div>

        <!-- Mode 2: Wall Studs Form -->
        <div class="lmbFormGrid" id="gridLmbStuds" style="display: none;">
            <div class="lmbField">
                <label for="wallLength">Total Wall Length (Feet):</label>
                <input type="number" id="wallLength" class="lmbInput" value="40" min="1" step="any">
            </div>
            <div class="lmbField">
                <label for="studSpacing">Stud Spacing (On-Center):</label>
                <select id="studSpacing" class="lmbSelect">
                    <option value="16" selected>16 Inches On-Center (Standard Residential)</option>
                    <option value="24">24 Inches On-Center (Non-Load Bearing / Advanced)</option>
                    <option value="12">12 Inches On-Center (Heavy Tile Backer / Commercial)</option>
                </select>
            </div>
            <div class="lmbField">
                <label for="wallCorners">Number of Wall Corners / Intersections:</label>
                <input type="number" id="wallCorners" class="lmbInput" value="4" min="0" step="1">
            </div>
        </div>

        <!-- Species & Cost Form -->
        <div class="lmbFormGrid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
            <div class="lmbField">
                <label for="woodSpecies">Wood Species (Weight Density):</label>
                <select id="woodSpecies" class="lmbSelect">
                    <option value="32" selected>Douglas Fir / Larch (32 lbs/cu ft)</option>
                    <option value="36">Southern Yellow Pine (36 lbs/cu ft)</option>
                    <option value="40">Pressure Treated (Wet Green - 40 lbs/cu ft)</option>
                    <option value="28">Western Red Cedar (28 lbs/cu ft)</option>
                    <option value="45">Red Oak Hardwood (45 lbs/cu ft)</option>
                </select>
            </div>
            <div class="lmbField">
                <label for="costPerBf">Price per Board Foot (or per piece) ($):</label>
                <input type="number" id="costPerBf" class="lmbInput" value="1.85" min="0" step="any">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_6037724c" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Lumber
            </button>
            <button type="button" id="btnResetTool_6037724c" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="lmbHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroLmbLbl">Total Board Footage (FBM Volume)</div>
            <div class="resLmbBig" id="resLmbBig">106.67 Board Feet</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resLmbSummary">20 Pieces &bull; Linear Feet: 160.0 ft &bull; Total Weight: ~182.2 lbs &bull; Est. Cost: $197.33</div>
        </div>

        <!-- Metrics Grid -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-boxes-stacked" style="color: #b45309;"></i> Complete Lumber Order Breakdown:</div>
        <div class="lmbStatsGrid">
            <div class="lmbStatBox">
                <div class="lmbStatLbl">Total Board Feet (BF / FBM)</div>
                <div class="lmbStatVal" id="stBoardFeet" style="color: #b45309;">106.67 FBM</div>
            </div>
            <div class="lmbStatBox">
                <div class="lmbStatLbl">Total Linear Feet</div>
                <div class="lmbStatVal" id="stLinFeet" style="color: #0284c7;">160.0 Linear ft</div>
            </div>
            <div class="lmbStatBox">
                <div class="lmbStatLbl">Total Estimated Weight</div>
                <div class="lmbStatVal" id="stWeight" style="color: #ea580c;">182.2 lbs (82.6 kg)</div>
            </div>
            <div class="lmbStatBox">
                <div class="lmbStatLbl">Cubic Volume (ft³)</div>
                <div class="lmbStatVal" id="stCuFt" style="color: #059669;">5.69 cu ft</div>
            </div>
            <div class="lmbStatBox">
                <div class="lmbStatLbl">BF per Individual Piece</div>
                <div class="lmbStatVal" id="stBfPerPiece" style="color: #9333ea;">5.33 FBM / board</div>
            </div>
            <div class="lmbStatBox">
                <div class="lmbStatLbl">Total Material Purchase Cost</div>
                <div class="lmbStatVal" id="stTotalCost" style="color: #0d9488;">$197.33</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="lmbGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #b45309;"></i> Board Foot Formula &amp; Nominal vs Actual Rules</h4>
            <ul class="lmbGuideList">
                <li><strong>Board Foot Formula:</strong> $\text{Board Feet (FBM)} = \frac{\text{Nominal Thickness (in)} \times \text{Nominal Width (in)} \times \text{Length (ft)}}{12}$.</li>
                <li><strong>Nominal vs Actual Dimensions:</strong> A $2\times 4$ is surfaced down to $1\frac{1}{2}" \times 3\frac{1}{2}"$, but board footage is always computed using its <strong>nominal 2" $\times$ 4"</strong> size.</li>
                <li><strong>Wall Stud Rule of Thumb:</strong> Wall stud count equals $\left(\frac{\text{Wall Length in ft} \times 12}{\text{Spacing in inches}}\right) + 1 + (\text{Corners} \times 2) + \text{Plates}$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabLmbBf = document.getElementById('tabLmbBf');
    const tabLmbStuds = document.getElementById('tabLmbStuds');

    const gridLmbBf = document.getElementById('gridLmbBf');
    const gridLmbStuds = document.getElementById('gridLmbStuds');

    const lmbPreset = document.getElementById('lmbPreset');
    const boardLength = document.getElementById('boardLength');
    const boardQty = document.getElementById('boardQty');

    const wallLength = document.getElementById('wallLength');
    const studSpacing = document.getElementById('studSpacing');
    const wallCorners = document.getElementById('wallCorners');

    const woodSpecies = document.getElementById('woodSpecies');
    const costPerBf = document.getElementById('costPerBf');

    const resLmbBig = document.getElementById('resLmbBig');
    const resLmbSummary = document.getElementById('resLmbSummary');

    const stBoardFeet = document.getElementById('stBoardFeet');
    const stLinFeet = document.getElementById('stLinFeet');
    const stWeight = document.getElementById('stWeight');
    const stCuFt = document.getElementById('stCuFt');
    const stBfPerPiece = document.getElementById('stBfPerPiece');
    const stTotalCost = document.getElementById('stTotalCost');

    let mode = 'bf'; // 'bf' or 'studs'

    const nominalDims = {
        '2x4': [2, 4, 1.5, 3.5],
        '2x6': [2, 6, 1.5, 5.5],
        '2x8': [2, 8, 1.5, 7.25],
        '2x10': [2, 10, 1.5, 9.25],
        '2x12': [2, 12, 1.5, 11.25],
        '4x4': [4, 4, 3.5, 3.5],
        '4x6': [4, 6, 3.5, 5.5],
        '1x4': [1, 4, 0.75, 3.5],
        '1x6': [1, 6, 0.75, 5.5]
    };

    function setTab(m) {
        mode = m;
        [tabLmbBf, tabLmbStuds].forEach(t => t.classList.remove('active'));
        [gridLmbBf, gridLmbStuds].forEach(g => g.style.display = 'none');

        if (m === 'bf') {
            tabLmbBf.classList.add('active');
            gridLmbBf.style.display = 'grid';
        } else if (m === 'studs') {
            tabLmbStuds.classList.add('active');
            gridLmbStuds.style.display = 'grid';
        }
        calculate();
    }

    tabLmbBf.onclick = () => setTab('bf');
    tabLmbStuds.onclick = () => setTab('studs');

    function calculate() {
        const density = parseFloat(woodSpecies.value) || 32;
        const priceBf = parseFloat(costPerBf.value) || 0;

        if (mode === 'bf') {
            const dims = nominalDims[lmbPreset.value] || [2, 4, 1.5, 3.5];
            const nomT = dims[0];
            const nomW = dims[1];
            const actT = dims[2];
            const actW = dims[3];

            const lenFt = parseFloat(boardLength.value) || 8;
            const qty = parseInt(boardQty.value) || 1;

            const bfPerPiece = (nomT * nomW * lenFt) / 12;
            const totalBf = bfPerPiece * qty;
            const totalLinFt = lenFt * qty;

            // Actual volume in cubic feet: (actT * actW * lenFt * 12) / 1728
            const actualCuFt = ((actT * actW * (lenFt * 12)) / 1728) * qty;
            const totalWeightLbs = actualCuFt * density;
            const totalCost = totalBf * priceBf;

            resLmbBig.textContent = `${totalBf.toFixed(2)} Board Feet`;
            resLmbSummary.textContent = `${qty} Pieces (${lmbPreset.value} × ${lenFt}') \u2022 Linear Feet: ${totalLinFt.toFixed(1)} ft \u2022 Total Weight: ~${totalWeightLbs.toFixed(1)} lbs \u2022 Est. Cost: $${totalCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

            stBoardFeet.textContent = `${totalBf.toFixed(2)} FBM`;
            stLinFeet.textContent = `${totalLinFt.toFixed(1)} Linear ft`;
            stWeight.textContent = `${totalWeightLbs.toFixed(1)} lbs (${(totalWeightLbs * 0.453592).toFixed(1)} kg)`;
            stCuFt.textContent = `${actualCuFt.toFixed(2)} cu ft`;
            stBfPerPiece.textContent = `${bfPerPiece.toFixed(2)} FBM / board`;
            stTotalCost.textContent = `$${totalCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
        } else if (mode === 'studs') {
            const wallLen = parseFloat(wallLength.value) || 0;
            const spacing = parseFloat(studSpacing.value) || 16;
            const corners = parseInt(wallCorners.value) || 0;

            // Standard stud count: (wallLen * 12 / spacing) + 1 + (corners * 2)
            const baseStuds = Math.ceil((wallLen * 12) / spacing) + 1;
            const cornerStuds = corners * 2; // Extra 2 studs per 3-stud corner
            const totalVerticalStuds = baseStuds + cornerStuds;

            // Top and bottom plates (1 bottom plate, 2 double top plates = 3x wall length)
            const plateLinFt = wallLen * 3;
            const plateBoards8ft = Math.ceil(plateLinFt / 8);

            const totalStudsToBuy = Math.ceil((totalVerticalStuds + plateBoards8ft) * 1.10); // 10% waste

            const bfPerStud8ft = (2 * 4 * 8) / 12; // 5.33 BF
            const totalBf = totalStudsToBuy * bfPerStud8ft;
            const totalLinFt = totalStudsToBuy * 8;
            const actualCuFt = ((1.5 * 3.5 * 96) / 1728) * totalStudsToBuy;
            const totalWeightLbs = actualCuFt * density;
            const totalCost = totalBf * priceBf;

            resLmbBig.textContent = `${totalStudsToBuy} Studs (2x4x8')`;
            resLmbSummary.textContent = `Wall Length: ${wallLen} ft @ ${spacing}" OC \u2022 Vertical Studs: ${totalVerticalStuds} \u2022 Plate Boards: ${plateBoards8ft} \u2022 Total BF: ${totalBf.toFixed(1)} FBM`;

            stBoardFeet.textContent = `${totalBf.toFixed(1)} FBM`;
            stLinFeet.textContent = `${totalLinFt.toFixed(1)} Linear ft`;
            stWeight.textContent = `${totalWeightLbs.toFixed(1)} lbs`;
            stCuFt.textContent = `${actualCuFt.toFixed(2)} cu ft`;
            stBfPerPiece.textContent = `${totalVerticalStuds} Vert + ${plateBoards8ft} Plates`;
            stTotalCost.textContent = `$${totalCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
        }
    }

    document.querySelectorAll('.lmbInput, .lmbSelect').forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_6037724c');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_6037724c');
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
