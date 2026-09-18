@extends('layouts.app', ['title' => 'Area of Wall Calculator - Net Surface Area, Openings & Room Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .wallAreaCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .wallAreaCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .wallAreaCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.15) 0%, rgba(67, 56, 202, 0.15) 100%);
        color: #4f46e5;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .wallAreaCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .wallAreaCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .wallAreaCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .wallTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .wallTabBtn {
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
    .wallTabBtn.active {
        background: #eef2ff;
        color: #4f46e5;
    }

    /* Form Grids */
    .wallFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .wallField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .wallField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .wallInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .wallInput:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }
    .wallSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }

    /* Hero Banner */
    .wallHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resWallBig {
        font-size: 38px;
        font-weight: 900;
        color: #818cf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .wallStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .wallStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .wallStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .wallStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .wallGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .wallGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="wallAreaCalcWrap">
    <div class="wallAreaCalcHeader">
        <div class="wallAreaCalcBadge"><i class="fas fa-vector-square"></i> Single Wall, 4-Wall Room &amp; Gable Peak Sizing</div>
        <h1 class="wallAreaCalcTitle">Area of Wall Calculator</h1>
        <p class="wallAreaCalcSub">Calculate gross and net wall surface area with door, window, and opening deductions for painting, wallpaper, drywall, and insulation.</p>
    </div>

    <div class="wallAreaCalcCard">
        <!-- Tabs -->
        <div class="wallTabs">
            <button type="button" class="wallTabBtn active" id="tabWallSingle"><i class="fas fa-square"></i> Single Wall</button>
            <button type="button" class="wallTabBtn" id="tabWallRoom"><i class="fas fa-house-chimney-window"></i> 4-Wall Enclosed Room</button>
            <button type="button" class="wallTabBtn" id="tabWallGable"><i class="fas fa-triangle"></i> Gable / Attic Peak Wall</button>
        </div>

        <!-- Mode 1: Single Wall Form -->
        <div class="wallFormGrid" id="gridWallSingle">
            <div class="wallField">
                <label for="singleLength">Wall Length (Feet):</label>
                <input type="number" id="singleLength" class="wallInput" value="20" min="0.5" step="any">
            </div>
            <div class="wallField">
                <label for="singleHeight">Wall Height (Feet):</label>
                <input type="number" id="singleHeight" class="wallInput" value="9" min="0.5" step="any">
            </div>
            <div class="wallField">
                <label for="singleQty">Number of Identical Walls:</label>
                <input type="number" id="singleQty" class="wallInput" value="1" min="1" step="1">
            </div>
        </div>

        <!-- Mode 2: Room Form -->
        <div class="wallFormGrid" id="gridWallRoom" style="display: none;">
            <div class="wallField">
                <label for="roomLength">Room Length (Feet):</label>
                <input type="number" id="roomLength" class="wallInput" value="18" min="1" step="any">
            </div>
            <div class="wallField">
                <label for="roomWidth">Room Width (Feet):</label>
                <input type="number" id="roomWidth" class="wallInput" value="14" min="1" step="any">
            </div>
            <div class="wallField">
                <label for="roomHeight">Ceiling Height (Feet):</label>
                <input type="number" id="roomHeight" class="wallInput" value="9" min="1" step="any">
            </div>
        </div>

        <!-- Mode 3: Gable Wall Form -->
        <div class="wallFormGrid" id="gridWallGable" style="display: none;">
            <div class="wallField">
                <label for="gableWidth">Gable Base Width (Feet):</label>
                <input type="number" id="gableWidth" class="wallInput" value="24" min="1" step="any">
            </div>
            <div class="wallField">
                <label for="gableWallHt">Straight Wall Height (Feet):</label>
                <input type="number" id="gableWallHt" class="wallInput" value="9" min="1" step="any">
            </div>
            <div class="wallField">
                <label for="gablePeakHt">Triangular Peak Height (Feet):</label>
                <input type="number" id="gablePeakHt" class="wallInput" value="6" min="0" step="any">
            </div>
        </div>

        <!-- Deductions Form -->
        <div class="wallFormGrid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
            <div class="wallField">
                <label for="deductDoors">Standard Doors (21 sq ft ea):</label>
                <input type="number" id="deductDoors" class="wallInput" value="1" min="0" step="1">
            </div>
            <div class="wallField">
                <label for="deductWindows">Standard Windows (15 sq ft ea):</label>
                <input type="number" id="deductWindows" class="wallInput" value="2" min="0" step="1">
            </div>
            <div class="wallField">
                <label for="deductCustom">Custom Openings Deduction (sq ft):</label>
                <input type="number" id="deductCustom" class="wallInput" value="0" min="0" step="any" placeholder="e.g. fireplace, archway">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_c0188038" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Area Of Wall
            </button>
            <button type="button" id="btnResetTool_c0188038" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="wallHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroWallLbl">Net Paintable &amp; Coverable Wall Area</div>
            <div class="resWallBig" id="resWallBig">129.00 sq ft</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resWallSummary">Gross Area: 180.00 sq ft &bull; Deductions: 51.00 sq ft &bull; Metric: 11.98 m²</div>
        </div>

        <!-- Metrics Grid -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-calculator" style="color: #4f46e5;"></i> Unit Conversions &amp; Material Coverage:</div>
        <div class="wallStatsGrid">
            <div class="wallStatBox">
                <div class="wallStatLbl">Net Square Feet (ft²)</div>
                <div class="wallStatVal" id="stSqFt" style="color: #4f46e5;">129.00 sq ft</div>
            </div>
            <div class="wallStatBox">
                <div class="wallStatLbl">Square Meters (m²)</div>
                <div class="wallStatVal" id="stSqM" style="color: #0284c7;">11.98 m²</div>
            </div>
            <div class="wallStatBox">
                <div class="wallStatLbl">Square Yards (yd²)</div>
                <div class="wallStatVal" id="stSqYd" style="color: #059669;">14.33 sq yd</div>
            </div>
            <div class="wallStatBox">
                <div class="wallStatLbl">Drywall Sheets (4x8 ft = 32 ft²)</div>
                <div class="wallStatVal" id="stDrywall" style="color: #ea580c;">5 Sheets (4.03)</div>
            </div>
            <div class="wallStatBox">
                <div class="wallStatLbl">Paint (2 Coats @ 350 ft²/gal)</div>
                <div class="wallStatVal" id="stPaintGal" style="color: #db2777;">1 Gallon (0.74)</div>
            </div>
            <div class="wallStatBox">
                <div class="wallStatLbl">Standard Wallpaper Rolls (56 ft²)</div>
                <div class="wallStatVal" id="stWallpaper" style="color: #0d9488;">3 Rolls</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="wallGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #4f46e5;"></i> Wall Area Formulas &amp; Standards</h4>
            <ul class="wallGuideList">
                <li><strong>Rectangular Wall:</strong> $\text{Area} = \text{Length} \times \text{Height}$.</li>
                <li><strong>Enclosed 4-Wall Room:</strong> $\text{Total Gross Wall Area} = 2 \times (\text{Length} + \text{Width}) \times \text{Ceiling Height}$.</li>
                <li><strong>Gable Peak Wall:</strong> $\text{Area} = (\text{Width} \times \text{Wall Height}) + \left(\frac{1}{2} \times \text{Width} \times \text{Peak Height}\right)$.</li>
                <li><strong>Standard Openings:</strong> Standard interior door $= 3\text{ ft} \times 7\text{ ft} = 21\text{ sq ft}$. Standard window $= 3\text{ ft} \times 5\text{ ft} = 15\text{ sq ft}$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabWallSingle = document.getElementById('tabWallSingle');
    const tabWallRoom = document.getElementById('tabWallRoom');
    const tabWallGable = document.getElementById('tabWallGable');

    const gridWallSingle = document.getElementById('gridWallSingle');
    const gridWallRoom = document.getElementById('gridWallRoom');
    const gridWallGable = document.getElementById('gridWallGable');

    const deductDoors = document.getElementById('deductDoors');
    const deductWindows = document.getElementById('deductWindows');
    const deductCustom = document.getElementById('deductCustom');

    const resWallBig = document.getElementById('resWallBig');
    const resWallSummary = document.getElementById('resWallSummary');

    const stSqFt = document.getElementById('stSqFt');
    const stSqM = document.getElementById('stSqM');
    const stSqYd = document.getElementById('stSqYd');
    const stDrywall = document.getElementById('stDrywall');
    const stPaintGal = document.getElementById('stPaintGal');
    const stWallpaper = document.getElementById('stWallpaper');

    let mode = 'single'; // 'single', 'room', 'gable'

    function setTab(m) {
        mode = m;
        [tabWallSingle, tabWallRoom, tabWallGable].forEach(t => t.classList.remove('active'));
        [gridWallSingle, gridWallRoom, gridWallGable].forEach(g => g.style.display = 'none');

        if (m === 'single') {
            tabWallSingle.classList.add('active');
            gridWallSingle.style.display = 'grid';
        } else if (m === 'room') {
            tabWallRoom.classList.add('active');
            gridWallRoom.style.display = 'grid';
        } else if (m === 'gable') {
            tabWallGable.classList.add('active');
            gridWallGable.style.display = 'grid';
        }
        calculate();
    }

    tabWallSingle.onclick = () => setTab('single');
    tabWallRoom.onclick = () => setTab('room');
    tabWallGable.onclick = () => setTab('gable');

    function calculate() {
        let grossArea = 0;

        if (mode === 'single') {
            const l = parseFloat(document.getElementById('singleLength').value) || 0;
            const h = parseFloat(document.getElementById('singleHeight').value) || 0;
            const qty = parseInt(document.getElementById('singleQty').value) || 1;
            grossArea = l * h * qty;
        } else if (mode === 'room') {
            const l = parseFloat(document.getElementById('roomLength').value) || 0;
            const w = parseFloat(document.getElementById('roomWidth').value) || 0;
            const h = parseFloat(document.getElementById('roomHeight').value) || 0;
            grossArea = 2 * (l + w) * h;
        } else if (mode === 'gable') {
            const w = parseFloat(document.getElementById('gableWidth').value) || 0;
            const h = parseFloat(document.getElementById('gableWallHt').value) || 0;
            const peak = parseFloat(document.getElementById('gablePeakHt').value) || 0;
            grossArea = (w * h) + (0.5 * w * peak);
        }

        const doors = parseInt(deductDoors.value) || 0;
        const windows = parseInt(deductWindows.value) || 0;
        const custom = parseFloat(deductCustom.value) || 0;
        const totalDeductions = (doors * 21) + (windows * 15) + custom;

        const netAreaSqFt = Math.max(0, grossArea - totalDeductions);
        const netAreaSqM = netAreaSqFt * 0.092903;
        const netAreaSqYd = netAreaSqFt / 9;

        // Drywall sheets: 4x8 ft = 32 sq ft per sheet with 10% waste
        const drywallExact = (netAreaSqFt * 1.1) / 32;
        const drywallSheets = Math.ceil(drywallExact);

        // Paint 2 coats @ 350 sq ft per gallon
        const paintGalExact = (netAreaSqFt * 2) / 350;
        const paintGallons = Math.ceil(paintGalExact);

        // Wallpaper: standard American double roll covers ~56 sq ft
        const wallpaperRolls = Math.ceil((netAreaSqFt * 1.15) / 56);

        resWallBig.textContent = `${netAreaSqFt.toFixed(2)} sq ft`;
        resWallSummary.textContent = `Gross Area: ${grossArea.toFixed(2)} sq ft \u2022 Deductions: ${totalDeductions.toFixed(2)} sq ft \u2022 Metric: ${netAreaSqM.toFixed(2)} m²`;

        stSqFt.textContent = `${netAreaSqFt.toFixed(2)} sq ft`;
        stSqM.textContent = `${netAreaSqM.toFixed(2)} m²`;
        stSqYd.textContent = `${netAreaSqYd.toFixed(2)} sq yd`;
        stDrywall.textContent = `${drywallSheets} Sheets (${drywallExact.toFixed(1)})`;
        stPaintGal.textContent = `${paintGallons} Gallon (${paintGalExact.toFixed(2)})`;
        stWallpaper.textContent = `${wallpaperRolls} Rolls (56 ft² ea)`;
    }

    document.querySelectorAll('.wallInput').forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_c0188038');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_c0188038');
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
