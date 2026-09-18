@extends('layouts.app', [
    'title' => 'Wallpaper Calculator - Rolls, Strips & Pattern Repeat Estimator',
    'meta_description' => 'Calculate wallpaper rolls (Standard US double roll, Euro metric roll), number of vertical strips, pattern repeat waste, and door/window deductions.',
    'platforms' => $platforms
])

@section('content')
<style>
:root {
    --tool-violet: #8b5cf6;
    --tool-violet-hover: #7c3aed;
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
    color: var(--tool-violet);
    background: rgba(255, 255, 255, 0.6);
}

.tool-tab-btn.active {
    background: #ffffff;
    color: var(--tool-violet);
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
    border-color: var(--tool-violet);
    box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.15);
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
    color: #c4b5fd;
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
    background: #f5f3ff;
    border: 1px solid #ede9fe;
    border-radius: 10px;
    padding: 12px 16px;
    font-size: 13px;
    color: #5b21b6;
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
    background: #ede9fe;
    color: var(--tool-violet);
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
        <span class="pill">Wallpaper Calculator</span>
    </nav>

    <h1>Wallpaper Calculator</h1>
    <p class="tool-intro">
        Calculate the exact number of wallpaper rolls, vertical hanging strips, pattern match repeat waste, and total cost for accent walls or entire rooms.
    </p>

    <div class="tool-converter-card">
        <!-- Room vs Accent Wall Tabs -->
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabRoom" onclick="setScope('room')">
                <i class="fas fa-door-open"></i> Full Room (4 Walls)
            </button>
            <button class="tool-tab-btn" id="tabAccent" onclick="setScope('accent')">
                <i class="fas fa-image"></i> Accent Feature Wall (Single Wall)
            </button>
        </div>

        <div class="tool-converter-body">
            <!-- Mode 1: Full Room Dimensions -->
            <div class="converter-grid" id="gridRoom">
                <div class="input-group">
                    <label class="input-label" for="roomL">Room Length (Feet):</label>
                    <input type="number" id="roomL" class="number-input" value="14" min="1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="roomW">Room Width (Feet):</label>
                    <input type="number" id="roomW" class="number-input" value="12" min="1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="roomH">Ceiling Height (Feet):</label>
                    <input type="number" id="roomH" class="number-input" value="8.5" min="1" step="any" oninput="calculate()">
                </div>
            </div>

            <!-- Mode 2: Accent Wall Dimensions -->
            <div class="converter-grid" id="gridAccent" style="display: none;">
                <div class="input-group">
                    <label class="input-label" for="wallWidth">Wall Width (Feet):</label>
                    <input type="number" id="wallWidth" class="number-input" value="16" min="1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="wallHeight">Wall Height (Feet):</label>
                    <input type="number" id="wallHeight" class="number-input" value="9" min="1" step="any" oninput="calculate()">
                </div>
            </div>

            <!-- Openings & Deductions -->
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" for="numDoors">Number of Standard Doors (21 sq ft):</label>
                    <input type="number" id="numDoors" class="number-input" value="1" min="0" step="1" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="numWindows">Number of Standard Windows (15 sq ft):</label>
                    <input type="number" id="numWindows" class="number-input" value="2" min="0" step="1" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="rollSize">Wallpaper Roll Dimensions:</label>
                    <select id="rollSize" class="select-input" onchange="calculate()">
                        <option value="usDouble" selected>Standard US Double Roll (20.5" &times; 33 ft &bull; 56 sq ft)</option>
                        <option value="euroStandard">Euro Standard Metric Roll (20.8" &times; 32.8 ft &bull; 57 sq ft)</option>
                        <option value="usSingle">US Single Bolt / Commercial (27" &times; 27 ft &bull; 60 sq ft)</option>
                        <option value="grasscloth">Grasscloth / Wide Roll (36" &times; 24 ft &bull; 72 sq ft)</option>
                    </select>
                </div>
            </div>

            <!-- Pattern Repeat & Costs -->
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" for="patternRepeat">Pattern Match &amp; Repeat Size:</label>
                    <select id="patternRepeat" class="select-input" onchange="calculate()">
                        <option value="0" selected>Random Match / Solid (0" repeat &bull; No waste)</option>
                        <option value="6">Small Repeat (Up to 6" / 15 cm &bull; ~10% waste)</option>
                        <option value="18">Medium Straight Match (12" - 18" &bull; ~15% waste)</option>
                        <option value="25">Large Drop Match (20" - 25"+ &bull; ~20% waste)</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="input-label" for="pricePerRoll">Price per Roll ($):</label>
                    <input type="number" id="pricePerRoll" class="number-input" value="38.00" min="0" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="safetyMargin">Trimming Safety Margin (%):</label>
                    <select id="safetyMargin" class="select-input" onchange="calculate()">
                        <option value="10" selected>10% Extra (Standard Recommended)</option>
                        <option value="15">15% Extra (Complex Architectural Corners)</option>
                        <option value="5">5% Extra (Straightforward Room)</option>
                    </select>
                </div>
            </div>

            
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_f78af678" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Wallpaper
            </button>
            <button type="button" id="btnResetTool_f78af678" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
            <div class="hero-result-card">
                <div class="hero-result-title">Total Wallpaper Rolls Needed</div>
                <div class="hero-result-value" id="resRolls">8 Rolls</div>
                <div class="hero-result-sub" id="resSummary">Net Wall Surface: 391.0 sq ft &bull; 31 Vertical Strips &bull; Est. Cost: $304.00</div>
            </div>

            <!-- Multi-Metric Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini">
                    <div class="r-label">Total Rolls</div>
                    <div class="r-val" id="valRolls" style="color: var(--tool-violet);">8 Rolls</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Vertical Strips</div>
                    <div class="r-val" id="valStrips">31 Strips</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Net Wall Area</div>
                    <div class="r-val" id="valNetArea">391 sq ft</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Estimated Cost</div>
                    <div class="r-val" id="valCost">$304.00</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="font-size: 16px;"></i>
                <span id="formulaText">Standard Rule: <strong>Net Wall Area &divide; Effective Usable Roll Area (accounting for pattern repeat + 10% trim buffer)</strong>.</span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Common Spaces:</span>
                <button type="button" class="quick-time-btn" onclick="setAccentPreset(12, 8)">12x8 Bedroom Accent Wall (~2 rolls)</button>
                <button type="button" class="quick-time-btn" onclick="setAccentPreset(16, 9)">16x9 Living Room Accent Wall (~3 rolls)</button>
                <button type="button" class="quick-time-btn" onclick="setRoomPreset(10, 10, 8)">10x10 Small Powder Room (~6 rolls)</button>
                <button type="button" class="quick-time-btn" onclick="setRoomPreset(14, 12, 9)">14x12 Master Bedroom (~9 rolls)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: var(--tool-violet); margin-right: 6px;"></i> Wallpaper Roll Specification Guide
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Standard roll sizes and typical usable yield after pattern alignment:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Roll Format</th>
                        <th>Dimensions</th>
                        <th>Gross Area</th>
                        <th>Usable Area (No Repeat)</th>
                        <th>Usable Area (Large Repeat)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>US Double Roll (Standard)</td><td>20.5" &times; 33 ft (52cm &times; 10m)</td><td>56.4 sq ft</td><td>~50 sq ft</td><td>~42 sq ft</td></tr>
                    <tr><td>Euro Standard Metric Roll</td><td>20.8" &times; 32.8 ft (53cm &times; 10m)</td><td>56.8 sq ft</td><td>~50 sq ft</td><td>~42 sq ft</td></tr>
                    <tr><td>US Commercial / Bolt</td><td>27" &times; 27 ft (68cm &times; 8.2m)</td><td>60.7 sq ft</td><td>~54 sq ft</td><td>~45 sq ft</td></tr>
                    <tr><td>Grasscloth / Wide Textile</td><td>36" &times; 24 ft (91cm &times; 7.3m)</td><td>72.0 sq ft</td><td>~65 sq ft</td><td>~55 sq ft</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentScope = 'room';

function setScope(scope) {
    currentScope = scope;
    ['room', 'accent'].forEach(s => {
        const tab = document.getElementById(s === 'room' ? 'tabRoom' : 'tabAccent');
        const grid = document.getElementById(s === 'room' ? 'gridRoom' : 'gridAccent');
        if (tab) tab.classList.toggle('active', s === scope);
        if (grid) grid.style.display = s === scope ? 'grid' : 'none';
    });
    calculate();
}

function calculate() {
    let grossWallSqFt = 0;
    let perimeterFeet = 0;
    let wallH = 8.5;

    if (currentScope === 'room') {
        const l = parseFloat(document.getElementById('roomL').value) || 0;
        const w = parseFloat(document.getElementById('roomW').value) || 0;
        wallH = parseFloat(document.getElementById('roomH').value) || 8.5;
        perimeterFeet = 2 * (l + w);
        grossWallSqFt = perimeterFeet * wallH;
    } else {
        const w = parseFloat(document.getElementById('wallWidth').value) || 0;
        wallH = parseFloat(document.getElementById('wallHeight').value) || 9;
        perimeterFeet = w;
        grossWallSqFt = w * wallH;
    }

    const doors = parseFloat(document.getElementById('numDoors').value) || 0;
    const windows = parseFloat(document.getElementById('numWindows').value) || 0;
    const deductions = (doors * 21) + (windows * 15);
    const netArea = Math.max(0, grossWallSqFt - deductions);

    const rollType = document.getElementById('rollSize').value;
    const repeatWasteInches = parseFloat(document.getElementById('patternRepeat').value) || 0;
    const safetyMarginPct = (parseFloat(document.getElementById('safetyMargin').value) || 10) / 100;
    const unitPrice = parseFloat(document.getElementById('pricePerRoll').value) || 0;

    let rollWidthInches = 20.5;
    let rollLengthFeet = 33;
    let grossRollSqFt = 56.4;

    if (rollType === 'euroStandard') { rollWidthInches = 20.8; rollLengthFeet = 32.8; grossRollSqFt = 56.8; }
    else if (rollType === 'usSingle') { rollWidthInches = 27; rollLengthFeet = 27; grossRollSqFt = 60.7; }
    else if (rollType === 'grasscloth') { rollWidthInches = 36; rollLengthFeet = 24; grossRollSqFt = 72.0; }

    // Strip method calculation:
    // 1. Total vertical strips needed across wall width:
    const totalStrips = Math.ceil((perimeterFeet * 12) / rollWidthInches);

    // 2. Cut length per strip (including repeat waste and 4" top/bottom trimming):
    const trimBufferFeet = 0.33; // 4 inches
    const repeatBufferFeet = repeatWasteInches / 12;
    const cutLengthPerStrip = wallH + trimBufferFeet + repeatBufferFeet;

    // 3. Strips obtained per roll:
    const stripsPerRoll = Math.floor(rollLengthFeet / cutLengthPerStrip);

    let totalRolls = 0;
    if (stripsPerRoll > 0) {
        totalRolls = Math.ceil(totalStrips / stripsPerRoll);
    } else {
        // Fallback to square footage method
        let usableRollSqFt = grossRollSqFt * 0.85;
        totalRolls = Math.ceil((netArea * (1 + safetyMarginPct)) / usableRollSqFt);
    }

    // Include safety margin in final roll count
    totalRolls = Math.ceil(totalRolls * (1 + (safetyMarginPct * 0.5)));

    const estCost = totalRolls * unitPrice;

    document.getElementById('resRolls').innerText = `${totalRolls} Roll${totalRolls > 1 ? 's' : ''}`;
    document.getElementById('resSummary').innerText = `Net Wall Area: ${netArea.toFixed(1)} sq ft \u2022 ${totalStrips} Vertical Strips \u2022 Est. Cost: $${estCost.toFixed(2)}`;

    document.getElementById('valRolls').innerText = `${totalRolls} Rolls`;
    document.getElementById('valStrips').innerText = `${totalStrips} Strips`;
    document.getElementById('valNetArea').innerText = `${Math.round(netArea)} sq ft`;
    document.getElementById('valCost').innerText = `$${estCost.toFixed(2)}`;

    document.getElementById('formulaText').innerHTML = `Formula: <strong>${totalStrips} strips needed &divide; ${stripsPerRoll || 3} strips/roll (cut length: ${cutLengthPerStrip.toFixed(2)} ft) = ${totalRolls} Rolls</strong>.`;
}

function setRoomPreset(l, w, h) {
    setScope('room');
    document.getElementById('roomL').value = l;
    document.getElementById('roomW').value = w;
    document.getElementById('roomH').value = h;
    document.getElementById('numDoors').value = 1;
    document.getElementById('numWindows').value = 1;
    calculate();
}

function setAccentPreset(w, h) {
    setScope('accent');
    document.getElementById('wallWidth').value = w;
    document.getElementById('wallHeight').value = h;
    document.getElementById('numDoors').value = 0;
    document.getElementById('numWindows').value = 0;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_f78af678');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_f78af678');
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
