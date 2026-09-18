@extends('layouts.app', [
    'title' => 'Gypsum Board Calculator - Plasterboard Sheets, Studs, Screws & Joint Filler',
    'meta_description' => 'Calculate gypsum boards (Plasterboard sheets in metric and imperial), metal/wood studs, drywall screws, jointing compound, and perimeter tracking.',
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
        <span class="pill">Gypsum Board Calculator</span>
    </nav>

    <h1>Gypsum Board Calculator</h1>
    <p class="tool-intro">
        Calculate gypsum board plasterboards (metric 1.2m &times; 2.4m / 3.0m and imperial 4x8 / 4x12 sheets), metal studs, drywall screws, and jointing compound for partitions and ceilings.
    </p>

    <div class="tool-converter-card">
        <!-- Partition vs Room vs Ceiling Tabs -->
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabPartition" onclick="setStructure('partition')">
                <i class="fas fa-border-all"></i> Partition Wall (Drywall Stud Wall)
            </button>
            <button class="tool-tab-btn" id="tabRoom" onclick="setStructure('room')">
                <i class="fas fa-door-open"></i> Full Room (Walls + Ceiling)
            </button>
            <button class="tool-tab-btn" id="tabCeiling" onclick="setStructure('ceiling')">
                <i class="fas fa-arrows-up-to-line"></i> False Ceiling / Suspended
            </button>
        </div>

        <div class="tool-converter-body">
            <!-- Dimensions Grid -->
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" for="structL" id="lblL">Wall Length (Feet):</label>
                    <input type="number" id="structL" class="number-input" value="20" min="0.1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="structH" id="lblH">Wall Height (Feet):</label>
                    <input type="number" id="structH" class="number-input" value="9" min="0.1" step="any" oninput="calculate()">
                </div>
                <div class="input-group" id="groupSides">
                    <label class="input-label" for="boardLayers">Board Cladding / Sides:</label>
                    <select id="boardLayers" class="select-input" onchange="calculate()">
                        <option value="2" selected>2 Sides (Single Layer Each Side - 360 sq ft)</option>
                        <option value="4">4 Layers (Double Layer Soundproof Each Side)</option>
                        <option value="1">1 Side Only (Wall Lining / Cladding)</option>
                    </select>
                </div>
            </div>

            <!-- Board Type & Specs -->
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" for="boardSize">Gypsum Board Sheet Size:</label>
                    <select id="boardSize" class="select-input" onchange="calculate()">
                        <option value="4x8" selected>1.2m &times; 2.4m (4' &times; 8' &bull; 32 sq ft / 2.88 m²)</option>
                        <option value="4x10">1.2m &times; 3.0m (4' &times; 10' &bull; 40 sq ft / 3.60 m²)</option>
                        <option value="4x12">1.2m &times; 3.6m (4' &times; 12' &bull; 48 sq ft / 4.32 m²)</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="input-label" for="studSpacing">Metal / Timber Stud Spacing:</label>
                    <select id="studSpacing" class="select-input" onchange="calculate()">
                        <option value="16" selected>16 Inches (400 mm) O.C. - Heavy Duty</option>
                        <option value="24">24 Inches (600 mm) O.C. - Standard Interior</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="input-label" for="wastePct">Cutting &amp; Joint Margin (%):</label>
                    <select id="wastePct" class="select-input" onchange="calculate()">
                        <option value="5">5% Extra (Straight Walls)</option>
                        <option value="10" selected>10% Extra (Standard Recommended)</option>
                        <option value="15">15% Extra (Complex Partitions / Cutouts)</option>
                    </select>
                </div>
            </div>

            <!-- Pricing -->
            <div class="converter-grid" style="grid-template-columns: 1fr 1fr;">
                <div class="input-group">
                    <label class="input-label" for="priceBoard">Price per Gypsum Board ($):</label>
                    <input type="number" id="priceBoard" class="number-input" value="14.00" min="0" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="priceStud">Price per Stud ($):</label>
                    <input type="number" id="priceStud" class="number-input" value="6.50" min="0" step="any" oninput="calculate()">
                </div>
            </div>

            
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_531758cc" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Gypsum Board
            </button>
            <button type="button" id="btnResetTool_531758cc" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
            <div class="hero-result-card">
                <div class="hero-result-title">Total Gypsum Boards Required</div>
                <div class="hero-result-value" id="resBoards">13 Boards (4x8)</div>
                <div class="hero-result-sub" id="resSummary">Total Board Area: 396.0 sq ft &bull; 16 Studs &bull; 40 ft Track &bull; 416 Screws &bull; Est. Cost: $286.00</div>
            </div>

            <!-- Multi-Metric Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini">
                    <div class="r-label">Gypsum Boards</div>
                    <div class="r-val" id="valBoards" style="color: #d97706;">13 Boards</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Vertical Studs</div>
                    <div class="r-val" id="valStuds">16 Studs</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Joint Compound</div>
                    <div class="r-val" id="valCompound">1 Bucket (4.5 Gal)</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Drywall Screws</div>
                    <div class="r-val" id="valScrews">416 Screws</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="font-size: 16px;"></i>
                <span id="formulaText">Calculation: <strong>(180 sq ft &times; 2 sides) &divide; 32 sq ft/board + 10% waste = 13 Boards &bull; Studs at 16" O.C.</strong>.</span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Common Layouts:</span>
                <button type="button" class="quick-time-btn" onclick="setPreset(12, 9, 2)">12x9 Office Partition (~8 boards &bull; 10 studs)</button>
                <button type="button" class="quick-time-btn" onclick="setPreset(20, 9, 2)">20x9 Dividing Wall (~13 boards &bull; 16 studs)</button>
                <button type="button" class="quick-time-btn" onclick="setCeilingPreset(15, 12)">15x12 False Ceiling (~6 boards &bull; 12 furring)</button>
                <button type="button" class="quick-time-btn" onclick="setPreset(40, 10, 2)">40x10 Commercial Corridor (~28 boards &bull; 31 studs)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: var(--tool-amber); margin-right: 6px;"></i> Gypsum Board Metric &amp; Imperial Dimension Reference
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Standard plasterboard sizes and coverage equivalents:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Standard Board Format</th>
                        <th>Metric Dimensions</th>
                        <th>Imperial Dimensions</th>
                        <th>Surface Area</th>
                        <th>Primary Construction Use</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>Standard 8 ft (2.4m)</td><td>1200 mm &times; 2400 mm</td><td>4' &times; 8'</td><td>32.0 sq ft (2.88 m²)</td><td>Standard 8ft ceiling residential walls</td></tr>
                    <tr><td>Medium 9-10 ft (3.0m)</td><td>1200 mm &times; 3000 mm</td><td>4' &times; 10'</td><td>40.0 sq ft (3.60 m²)</td><td>Modern 9ft and 10ft high ceilings (no horizontal seam)</td></tr>
                    <tr><td>Long 12 ft (3.6m)</td><td>1200 mm &times; 3600 mm</td><td>4' &times; 12'</td><td>48.0 sq ft (4.32 m²)</td><td>Commercial corridors and continuous walls</td></tr>
                    <tr><td>Narrow Plasterboard</td><td>900 mm &times; 1800 mm</td><td>3' &times; 6'</td><td>18.0 sq ft (1.62 m²)</td><td>Restricted staircases and loft conversions</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentStructure = 'partition';

function setStructure(type) {
    currentStructure = type;
    ['partition', 'room', 'ceiling'].forEach(t => {
        const tab = document.getElementById('tab' + t.charAt(0).toUpperCase() + t.slice(1));
        if (tab) tab.classList.toggle('active', t === type);
    });

    const groupSides = document.getElementById('groupSides');
    const lblL = document.getElementById('lblL');
    const lblH = document.getElementById('lblH');

    if (type === 'ceiling') {
        lblL.innerText = 'Ceiling Length (Feet):';
        lblH.innerText = 'Ceiling Width (Feet):';
        groupSides.style.display = 'none';
    } else if (type === 'room') {
        lblL.innerText = 'Room Perimeter / Length (Feet):';
        lblH.innerText = 'Ceiling Height (Feet):';
        groupSides.style.display = 'none';
    } else {
        lblL.innerText = 'Wall Length (Feet):';
        lblH.innerText = 'Wall Height (Feet):';
        groupSides.style.display = 'flex';
    }

    calculate();
}

function calculate() {
    const l = parseFloat(document.getElementById('structL').value) || 0;
    const h = parseFloat(document.getElementById('structH').value) || 0;
    const sheetChoice = document.getElementById('boardSize').value;
    const studSpacingInches = parseFloat(document.getElementById('studSpacing').value) || 16;
    const wastePct = (parseFloat(document.getElementById('wastePct').value) || 0) / 100;
    const pBoard = parseFloat(document.getElementById('priceBoard').value) || 0;
    const pStud = parseFloat(document.getElementById('priceStud').value) || 0;

    let totalFaceSqFt = 0;
    let layers = 1;

    if (currentStructure === 'partition') {
        layers = parseInt(document.getElementById('boardLayers').value) || 2;
        totalFaceSqFt = l * h * layers;
    } else if (currentStructure === 'ceiling') {
        totalFaceSqFt = l * h;
    } else if (currentStructure === 'room') {
        totalFaceSqFt = l * h; // entered as total wall perimeter or area
    }

    let sqFtPerSheet = 32;
    if (sheetChoice === '4x10') sqFtPerSheet = 40;
    else if (sheetChoice === '4x12') sqFtPerSheet = 48;

    const rawBoards = (totalFaceSqFt / sqFtPerSheet) * (1 + wastePct);
    const totalBoards = Math.ceil(rawBoards);

    // Studs calculation (along the length):
    const totalStuds = Math.ceil((l * 12) / studSpacingInches) + 1;
    const trackingFeet = (l * 2); // Top and bottom tracks
    const screwsCount = totalBoards * 32;
    const compoundBuckets = Math.ceil(totalFaceSqFt / 350) || 1;

    const estCost = (totalBoards * pBoard) + (totalStuds * pStud);

    document.getElementById('resBoards').innerText = `${totalBoards} Boards (${sheetChoice})`;
    document.getElementById('resSummary').innerText = `Total Board Area: ${totalFaceSqFt.toFixed(1)} sq ft \u2022 ${totalStuds} Studs \u2022 ${Math.round(trackingFeet)} ft Track \u2022 ${screwsCount} Screws \u2022 Est: $${estCost.toFixed(2)}`;

    document.getElementById('valBoards').innerText = `${totalBoards} Boards`;
    document.getElementById('valStuds').innerText = `${totalStuds} Studs`;
    document.getElementById('valCompound').innerText = `${compoundBuckets} Bucket${compoundBuckets > 1 ? 's' : ''}`;
    document.getElementById('valScrews').innerText = `${screwsCount} Screws`;

    document.getElementById('formulaText').innerHTML = `Formula: <strong>(${totalFaceSqFt.toFixed(1)} sq ft &divide; ${sqFtPerSheet} sq ft/board) + ${(wastePct*100)}% waste = ${totalBoards} Boards &bull; Studs: ${totalStuds} (${studSpacingInches}" O.C.)</strong>.`;
}

function setPreset(l, h, layers) {
    setStructure('partition');
    document.getElementById('structL').value = l;
    document.getElementById('structH').value = h;
    document.getElementById('boardLayers').value = layers;
    calculate();
}

function setCeilingPreset(l, w) {
    setStructure('ceiling');
    document.getElementById('structL').value = l;
    document.getElementById('structH').value = w;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_531758cc');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_531758cc');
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
