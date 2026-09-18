@extends('layouts.app', [
    'title' => 'Drywall Calculator - Sheetrock Panels, Screws, Joint Compound & Tape',
    'meta_description' => 'Calculate drywall sheetrock panels (4x8, 4x12, 4x10), drywall screws, joint compound mud buckets, and paper tape rolls for walls and ceilings.',
    'platforms' => $platforms
])

@section('content')
<style>
:root {
    --tool-amber: #d97706;
    --tool-amber-hover: #b45309;
    --tool-border: #e2e8f0;
    --tool-text-dark: #0f172a;
    --tool-text-muted: #64748b;
    --tool-bg-light: #f8fafc;
}

.tool-page {
    max-width: 960px;
    margin: 0 auto;
    padding: 32px 16px 64px;
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
    color: var(--tool-text-dark);
}

.tool-page h1 {
    font-family: 'Outfit', sans-serif;
    font-size: 32px;
    font-weight: 800;
    letter-spacing: -0.02em;
    color: var(--tool-text-dark);
    margin: 0 0 12px 0;
    line-height: 1.2;
}

.tool-intro {
    font-size: 15px;
    line-height: 1.6;
    color: #334155;
    margin-bottom: 20px;
}

.tool-converter-card {
    background: #ffffff;
    border: 1px solid var(--tool-border);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
    margin-bottom: 40px;
}

.tool-tabs {
    display: flex;
    background: #f1f5f9;
    border-bottom: 1px solid var(--tool-border);
    padding: 8px 12px 0;
    gap: 6px;
    overflow-x: auto;
}

.tool-tab-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 10px 16px;
    background: transparent;
    border: 0;
    border-top-left-radius: 8px;
    border-top-right-radius: 8px;
    font-size: 13.5px;
    font-weight: 700;
    color: var(--tool-text-muted);
    cursor: pointer;
    white-space: nowrap;
    transition: all 0.15s ease;
}

.tool-tab-btn:hover {
    color: var(--tool-amber);
    background: rgba(255, 255, 255, 0.6);
}

.tool-tab-btn.active {
    background: #ffffff;
    color: var(--tool-amber);
    box-shadow: 0 -2px 6px rgba(0,0,0,0.02);
}

.tool-converter-body {
    padding: 32px 24px;
}

.converter-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 16px;
    background: #f8fafc;
    border: 1px solid var(--tool-border);
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 24px;
}

.input-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.input-label {
    font-size: 13px;
    font-weight: 700;
    color: #334155;
}

.number-input, .select-input {
    width: 100%;
    padding: 10px 12px;
    border: 1.5px solid var(--tool-border);
    border-radius: 8px;
    font-size: 15px;
    font-weight: 700;
    color: var(--tool-text-dark);
    background: #ffffff;
    outline: none;
    transition: all 0.15s ease;
    font-family: inherit;
    box-sizing: border-box;
}

.number-input:focus, .select-input:focus {
    border-color: var(--tool-amber);
    box-shadow: 0 0 0 3px rgba(217, 119, 6, 0.15);
}

/* Primary Result Hero Card */
.hero-result-card {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    border-radius: 14px;
    padding: 22px 24px;
    color: #ffffff;
    margin-bottom: 24px;
}

.hero-result-title {
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #94a3b8;
    margin-bottom: 4px;
}

.hero-result-value {
    font-size: 38px;
    font-weight: 900;
    color: #fbbf24;
    font-family: 'Outfit', sans-serif;
    line-height: 1.1;
    margin-bottom: 6px;
}

.hero-result-sub {
    font-size: 13.5px;
    color: #cbd5e1;
}

.results-display-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
    margin-bottom: 24px;
}

@media (max-width: 768px) {
    .results-display-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

.result-card-mini {
    background: #f8fafc;
    border: 1px solid var(--tool-border);
    border-radius: 10px;
    padding: 14px;
    text-align: center;
}

.result-card-mini .r-label {
    font-size: 11px;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.03em;
    margin-bottom: 4px;
}

.result-card-mini .r-val {
    font-size: 18px;
    font-weight: 800;
    color: #0f172a;
    font-family: 'Outfit', sans-serif;
}

.formula-banner {
    background: #fffbeb;
    border: 1px solid #fef3c7;
    border-radius: 10px;
    padding: 12px 16px;
    font-size: 13px;
    color: #92400e;
    display: flex;
    align-items: center;
    gap: 10px;
}

.quick-times {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid var(--tool-border);
}

.quick-time-btn {
    background: #f8fafc;
    border: 1px solid var(--tool-border);
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    color: #475569;
    cursor: pointer;
    transition: all 0.15s ease;
}

.quick-time-btn:hover {
    background: #fef3c7;
    color: var(--tool-amber);
}

.time-table {
    width: 100%;
    border-collapse: collapse;
    margin: 20px 0;
    font-size: 13.5px;
}

.time-table th {
    background: #f8fafc;
    padding: 10px 14px;
    border: 1px solid var(--tool-border);
    text-align: left;
    font-weight: 700;
    color: #0f172a;
}

.time-table td {
    padding: 10px 14px;
    border: 1px solid var(--tool-border);
    color: #334155;
}

.time-table tr:nth-child(even) {
    background: #f8fafc;
}
</style>

<div class="tool-page">
    <nav class="tp-breadcrumb" style="margin-bottom: 16px;" aria-label="Breadcrumb">
        <a href="/"><i class="fas fa-house"></i> <span>Home</span></a>
        <span>/</span>
        <a href="/calculator">Calculators</a>
        <span>/</span>
        <span class="pill">Drywall Calculator</span>
    </nav>

    <h1>Drywall Calculator</h1>
    <p class="tool-intro">
        Calculate the exact number of drywall panels (Sheetrock), joint compound mud buckets (4.5 gal / 5 gal), paper drywall tape, and drywall screws needed for walls and ceilings.
    </p>

    <div class="tool-converter-card">
        <!-- Room Scope Tabs -->
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabRoom" onclick="setMode('room')">
                <i class="fas fa-door-open"></i> Full Room (4 Walls &amp; Ceiling)
            </button>
            <button class="tool-tab-btn" id="tabDirect" onclick="setMode('direct')">
                <i class="fas fa-chart-area"></i> Total Area Direct Input
            </button>
        </div>

        <div class="tool-converter-body">
            <!-- Mode 1: Room Dimensions -->
            <div class="converter-grid" id="gridRoom">
                <div class="input-group">
                    <label class="input-label" for="roomL">Room Length (Feet):</label>
                    <input type="number" id="roomL" class="number-input" value="16" min="1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="roomW">Room Width (Feet):</label>
                    <input type="number" id="roomW" class="number-input" value="12" min="1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="roomH">Ceiling Height (Feet):</label>
                    <input type="number" id="roomH" class="number-input" value="9" min="1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="incCeiling">Include Ceiling?</label>
                    <select id="incCeiling" class="select-input" onchange="calculate()">
                        <option value="yes" selected>Yes (Walls + Ceiling)</option>
                        <option value="no">No (Walls Only)</option>
                    </select>
                </div>
            </div>

            <!-- Mode 2: Direct Area Input -->
            <div class="converter-grid" id="gridDirect" style="display: none;">
                <div class="input-group">
                    <label class="input-label" for="directSqFt">Total Drywall Surface Area (Sq Ft):</label>
                    <input type="number" id="directSqFt" class="number-input" value="696" min="1" step="any" oninput="calculate()">
                </div>
            </div>

            <!-- Sheet Size & Openings -->
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" for="sheetSize">Drywall Sheet Size:</label>
                    <select id="sheetSize" class="select-input" onchange="calculate()">
                        <option value="4x8" selected>4' &times; 8' Sheet (32 sq ft &bull; Standard DIY)</option>
                        <option value="4x12">4' &times; 12' Sheet (48 sq ft &bull; Less Seams / Pro)</option>
                        <option value="4x10">4' &times; 10' Sheet (40 sq ft &bull; 9ft / 10ft Ceilings)</option>
                        <option value="4x14">4' &times; 14' Sheet (56 sq ft &bull; Commercial)</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="input-label" for="numDoors">Number of Standard Doors (21 sq ft):</label>
                    <input type="number" id="numDoors" class="number-input" value="1" min="0" step="1" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="numWindows">Number of Windows (15 sq ft):</label>
                    <input type="number" id="numWindows" class="number-input" value="2" min="0" step="1" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="wasteMargin">Cutting Waste Buffer (%):</label>
                    <select id="wasteMargin" class="select-input" onchange="calculate()">
                        <option value="10" selected>10% Extra (Standard Recommended)</option>
                        <option value="15">15% Extra (Complex Layouts / High Cut)</option>
                        <option value="5">5% Extra (Straight Walls Only)</option>
                    </select>
                </div>
            </div>

            <!-- Unit Pricing -->
            <div class="converter-grid" style="grid-template-columns: 1fr 1fr;">
                <div class="input-group">
                    <label class="input-label" for="pricePerSheet">Price per Drywall Sheet ($):</label>
                    <input type="number" id="pricePerSheet" class="number-input" value="15.50" min="0" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="pricePerMud">Price per 4.5 Gal Joint Compound Bucket ($):</label>
                    <input type="number" id="pricePerMud" class="number-input" value="22.00" min="0" step="any" oninput="calculate()">
                </div>
            </div>

            
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_5a099aa4" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Drywall
            </button>
            <button type="button" id="btnResetTool_5a099aa4" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
            <div class="hero-result-card">
                <div class="hero-result-title">Total Drywall Panels Required</div>
                <div class="hero-result-value" id="resSheets">23 Sheets (4x8)</div>
                <div class="hero-result-sub" id="resSummary">Net Surface Area: 645.0 sq ft &bull; 2 Buckets Joint Compound (4.5 Gal) &bull; 1 Roll Tape &bull; 736 Screws</div>
            </div>

            <!-- Multi-Metric Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini">
                    <div class="r-label">Drywall Panels</div>
                    <div class="r-val" id="valSheets" style="color: #d97706;">23 Sheets</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">4.5 Gal Mud Buckets</div>
                    <div class="r-val" id="valMud">2 Buckets</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Drywall Tape (500ft)</div>
                    <div class="r-val" id="valTape">1 Roll</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Drywall Screws</div>
                    <div class="r-val" id="valScrews">736 Screws (5 lbs)</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="font-size: 16px;"></i>
                <span id="formulaText">Standard Drywall Rules: <strong>~32 screws per 4x8 sheet (16" O.C.) &bull; 1.5 gallons joint compound mud per 100 sq ft</strong>.</span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Common Rooms:</span>
                <button type="button" class="quick-time-btn" onclick="setRoomPreset(10, 10, 8)">10x10 Small Bedroom (~15 sheets 4x8)</button>
                <button type="button" class="quick-time-btn" onclick="setRoomPreset(14, 12, 9)">14x12 Standard Bedroom (~20 sheets 4x8)</button>
                <button type="button" class="quick-time-btn" onclick="setRoomPreset(20, 15, 9)">20x15 Living Room (~30 sheets 4x8)</button>
                <button type="button" class="quick-time-btn" onclick="setRoomPreset(24, 24, 9)">24x24 2-Car Garage (~45 sheets 4x8)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: var(--tool-amber); margin-right: 6px;"></i> Drywall Fastener &amp; Finishing Materials Reference
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Standard hardware and joint compound consumption guidelines per square footage:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Surface Area</th>
                        <th>4x8 Sheets (32 sq ft)</th>
                        <th>4x12 Sheets (48 sq ft)</th>
                        <th>Joint Compound (4.5 Gal)</th>
                        <th>Screws (1¼" Coarse)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>250 sq ft</td><td>9 Sheets</td><td>6 Sheets</td><td>1 Bucket</td><td>288 Screws (2 lbs)</td></tr>
                    <tr><td>500 sq ft</td><td>18 Sheets</td><td>12 Sheets</td><td>2 Buckets</td><td>576 Screws (4 lbs)</td></tr>
                    <tr><td>750 sq ft</td><td>26 Sheets</td><td>18 Sheets</td><td>3 Buckets</td><td>832 Screws (5.5 lbs)</td></tr>
                    <tr><td>1,000 sq ft</td><td>35 Sheets</td><td>23 Sheets</td><td>4 Buckets</td><td>1,120 Screws (7 lbs)</td></tr>
                    <tr><td>2,000 sq ft</td><td>69 Sheets</td><td>46 Sheets</td><td>7 Buckets</td><td>2,208 Screws (14 lbs)</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentMode = 'room';

function setMode(mode) {
    currentMode = mode;
    ['room', 'direct'].forEach(m => {
        const tab = document.getElementById(m === 'room' ? 'tabRoom' : 'tabDirect');
        const grid = document.getElementById(m === 'room' ? 'gridRoom' : 'gridDirect');
        if (tab) tab.classList.toggle('active', m === mode);
        if (grid) grid.style.display = m === mode ? 'grid' : 'none';
    });
    calculate();
}

function calculate() {
    let grossSqFt = 0;

    if (currentMode === 'room') {
        const l = parseFloat(document.getElementById('roomL').value) || 0;
        const w = parseFloat(document.getElementById('roomW').value) || 0;
        const h = parseFloat(document.getElementById('roomH').value) || 0;
        const incCeil = document.getElementById('incCeiling').value === 'yes';

        const wallArea = 2 * (l + w) * h;
        const ceilingArea = incCeil ? (l * w) : 0;
        grossSqFt = wallArea + ceilingArea;
    } else {
        grossSqFt = parseFloat(document.getElementById('directSqFt').value) || 0;
    }

    const doors = parseFloat(document.getElementById('numDoors').value) || 0;
    const windows = parseFloat(document.getElementById('numWindows').value) || 0;
    const deductions = (doors * 21) + (windows * 15);
    const netArea = Math.max(0, grossSqFt - deductions);

    const sheetChoice = document.getElementById('sheetSize').value;
    const wastePct = (parseFloat(document.getElementById('wasteMargin').value) || 0) / 100;
    const pSheet = parseFloat(document.getElementById('pricePerSheet').value) || 0;
    const pMud = parseFloat(document.getElementById('pricePerMud').value) || 0;

    let sqFtPerSheet = 32;
    let sheetLabel = "4x8";
    if (sheetChoice === '4x12') { sqFtPerSheet = 48; sheetLabel = "4x12"; }
    else if (sheetChoice === '4x10') { sqFtPerSheet = 40; sheetLabel = "4x10"; }
    else if (sheetChoice === '4x14') { sqFtPerSheet = 56; sheetLabel = "4x14"; }

    const rawSheets = (netArea / sqFtPerSheet) * (1 + wastePct);
    const totalSheets = Math.ceil(rawSheets);

    // Fasteners & Finishing:
    // ~32 screws per 4x8 sheet (or 1 screw per sq ft)
    const totalScrews = totalSheets * (sheetChoice === '4x12' ? 48 : 32);
    const screwLbs = (totalScrews / 150).toFixed(1); // approx 150 1-1/4" screws per lb

    // Joint Compound: 1 bucket (4.5 gal) finishes approx 350-400 sq ft of drywall (3 coats)
    const mudBuckets = Math.ceil(netArea / 350);

    // Tape: 1 roll (500 ft) covers approx 1,000 sq ft of drywall
    const tapeRolls = Math.ceil(netArea / 1000) || 1;

    const estCost = (totalSheets * pSheet) + (mudBuckets * pMud);

    document.getElementById('resSheets').innerText = `${totalSheets} Sheets (${sheetLabel})`;
    document.getElementById('resSummary').innerText = `Net Surface Area: ${netArea.toFixed(1)} sq ft \u2022 ${mudBuckets} Buckets Mud (4.5 Gal) \u2022 ${tapeRolls} Roll Tape \u2022 ${totalScrews} Screws \u2022 Est: $${estCost.toFixed(2)}`;

    document.getElementById('valSheets').innerText = `${totalSheets} Sheets`;
    document.getElementById('valMud').innerText = `${mudBuckets} Bucket${mudBuckets > 1 ? 's' : ''}`;
    document.getElementById('valTape').innerText = `${tapeRolls} Roll${tapeRolls > 1 ? 's' : ''}`;
    document.getElementById('valScrews').innerText = `${totalScrews} (${screwLbs} lbs)`;

    document.getElementById('formulaText').innerHTML = `Formula: <strong>(${netArea.toFixed(1)} sq ft &divide; ${sqFtPerSheet} sq ft/sheet) + ${(wastePct*100)}% waste = ${totalSheets} Sheets (${sheetLabel})</strong>.`;
}

function setRoomPreset(l, w, h) {
    setMode('room');
    document.getElementById('roomL').value = l;
    document.getElementById('roomW').value = w;
    document.getElementById('roomH').value = h;
    document.getElementById('incCeiling').value = 'yes';
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_5a099aa4');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_5a099aa4');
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
