@extends('layouts.app', [
    'title' => 'Plastering Material Calculator - Cement Bags, Fine Sand & Gypsum Estimator',
    'meta_description' => 'Calculate exact plastering materials including cement bags, plastering sand, water, and POP/gypsum for interior walls, ceilings, and exterior stucco rendering.',
    'platforms' => $platforms
])

@section('content')
<style>
:root {
    --tool-teal: #0d9488;
    --tool-teal-hover: #0f766e;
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
    color: var(--tool-teal);
    background: rgba(255, 255, 255, 0.6);
}

.tool-tab-btn.active {
    background: #ffffff;
    color: var(--tool-teal);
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
    border-color: var(--tool-teal);
    box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.12);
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
    color: #2dd4bf;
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
    background: #f0fdfa;
    border: 1px solid #ccfbf1;
    border-radius: 10px;
    padding: 12px 16px;
    font-size: 13px;
    color: #0f766e;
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
    background: #ccfbf1;
    border-color: #99f6e4;
    color: var(--tool-teal);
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
        <span class="pill">Plastering Material Calculator</span>
    </nav>

    <h1>Plastering Material Calculator</h1>
    <p class="tool-intro">
        Calculate precise bill of quantities for plastering: Portland Cement bags (50kg & 94lb), washed fine sand, water volume, and dry mix proportions.
    </p>

    <div class="tool-converter-card">
        <!-- Input Scope Tabs -->
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabWall" onclick="setScope('wall')">
                <i class="fas fa-bars-staggered"></i> Single Wall Surface
            </button>
            <button class="tool-tab-btn" id="tabRoom" onclick="setScope('room')">
                <i class="fas fa-door-open"></i> Full Room (4 Walls + Ceiling)
            </button>
            <button class="tool-tab-btn" id="tabDirectArea" onclick="setScope('area')">
                <i class="fas fa-chart-area"></i> Total Area Direct Input
            </button>
        </div>

        <div class="tool-converter-body">
            <!-- Mode 1: Single Wall -->
            <div class="converter-grid" id="gridWall">
                <div class="input-group">
                    <label class="input-label" for="wallLength">Wall Length (Feet):</label>
                    <input type="number" id="wallLength" class="number-input" value="25" min="0.1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="wallHeight">Wall Height (Feet):</label>
                    <input type="number" id="wallHeight" class="number-input" value="10" min="0.1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="wallSides">Coats / Sides:</label>
                    <select id="wallSides" class="select-input" onchange="calculate()">
                        <option value="1" selected>1 Side Only (250 sq ft)</option>
                        <option value="2">2 Sides (500 sq ft)</option>
                    </select>
                </div>
            </div>

            <!-- Mode 2: Full Room -->
            <div class="converter-grid" id="gridRoom" style="display: none;">
                <div class="input-group">
                    <label class="input-label" for="roomL">Room Length (Feet):</label>
                    <input type="number" id="roomL" class="number-input" value="14" min="0.1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="roomW">Room Width (Feet):</label>
                    <input type="number" id="roomW" class="number-input" value="12" min="0.1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="roomH">Ceiling Height (Feet):</label>
                    <input type="number" id="roomH" class="number-input" value="9" min="0.1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="includeCeiling">Include Ceiling?</label>
                    <select id="includeCeiling" class="select-input" onchange="calculate()">
                        <option value="yes" selected>Yes (Walls + Ceiling)</option>
                        <option value="no">No (4 Walls Only)</option>
                    </select>
                </div>
            </div>

            <!-- Mode 3: Direct Area -->
            <div class="converter-grid" id="gridArea" style="display: none;">
                <div class="input-group">
                    <label class="input-label" for="directSqFt">Total Surface Area (Sq Feet):</label>
                    <input type="number" id="directSqFt" class="number-input" value="500" min="1" step="any" oninput="calculate()">
                </div>
            </div>

            <!-- Plastering Mix Specifications -->
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" for="thickMm">Plaster Thickness:</label>
                    <select id="thickMm" class="select-input" onchange="calculate()">
                        <option value="12" selected>12 mm (½") - Standard Interior Brick Plaster</option>
                        <option value="15">15 mm (⅝") - Rough Brick / Concrete Ceiling</option>
                        <option value="20">20 mm (¾") - Exterior Weatherproof Stucco</option>
                        <option value="6">6 mm (¼") - Smooth Ceiling Skim Coat</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="input-label" for="mixRatio">Cement to Sand Ratio:</label>
                    <select id="mixRatio" class="select-input" onchange="calculate()">
                        <option value="1:4" selected>1 : 4 (Standard Interior Wall)</option>
                        <option value="1:3">1 : 3 (Waterproof / Bathroom / Ceiling)</option>
                        <option value="1:5">1 : 5 (Exterior Render / Stucco Base)</option>
                        <option value="1:6">1 : 6 (Low Stress General Plaster)</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="input-label" for="wasteMargin">Void Fill &amp; Wastage (%):</label>
                    <select id="wasteMargin" class="select-input" onchange="calculate()">
                        <option value="10">10% Extra</option>
                        <option value="15" selected>15% Extra (Recommended for Masonry)</option>
                        <option value="20">20% Extra (Rough / Deep Mortar Joints)</option>
                    </select>
                </div>
            </div>

            
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_2b996804" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Plastering Material
            </button>
            <button type="button" id="btnResetTool_2b996804" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
            <div class="hero-result-card">
                <div class="hero-result-title">Total Plastering Material Required</div>
                <div class="hero-result-value" id="resPrimary">3.8 Bags (50 kg)</div>
                <div class="hero-result-sub" id="resSummary">Total Surface: 250 sq ft &bull; 0.54 Tons Sand (12.1 cu ft) &bull; 28 Gallons Water</div>
            </div>

            <!-- Multi-Metric Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini">
                    <div class="r-label">50 kg Cement Bags</div>
                    <div class="r-val" id="valCement50" style="color: var(--tool-teal);">3.8 Bags</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">94 lb Bags (US)</div>
                    <div class="r-val" id="valCement94">4.5 Bags</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Plastering Sand</div>
                    <div class="r-val" id="valSand">0.54 Tons</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Mixing Water</div>
                    <div class="r-val" id="valWater">28 Gallons</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="font-size: 16px;"></i>
                <span id="formulaText">Plastering Dry Volume Factor = <strong>Wet Volume &times; 1.30 (accounts for 30% joint void penetration and compaction shrinkage)</strong>.</span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Common Jobs:</span>
                <button type="button" class="quick-time-btn" onclick="setWallPreset(12, 10, 1)">12x10 Single Wall (120 sq ft &bull; ~1.8 bags)</button>
                <button type="button" class="quick-time-btn" onclick="setRoomPreset(12, 10, 9)">12x10 Master Bedroom (~6.1 bags)</button>
                <button type="button" class="quick-time-btn" onclick="setRoomPreset(16, 14, 9)">16x14 Living Room (~8.7 bags)</button>
                <button type="button" class="quick-time-btn" onclick="setAreaPreset(1000)">1,000 sq ft Commercial Floor (~15.4 bags)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: var(--tool-teal); margin-right: 6px;"></i> Plastering Material Estimation Quick Guide (per 100 Sq Ft)
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Standard material requirement table per 100 sq ft for different mix proportions (12mm thickness):</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Mix Ratio (Cement : Sand)</th>
                        <th>50 kg Cement Bags</th>
                        <th>94 lb Cement Bags</th>
                        <th>Sand Weight (lbs / Tons)</th>
                        <th>Application</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td><strong>1 : 3 (Rich Mix)</strong></td><td>1.92 Bags</td><td>2.25 Bags</td><td>625 lbs (0.31 Tons)</td><td>Waterproofing, ceilings, water tanks</td></tr>
                    <tr><td><strong>1 : 4 (Standard)</strong></td><td>1.54 Bags</td><td>1.80 Bags</td><td>670 lbs (0.34 Tons)</td><td>Interior masonry walls &amp; residential rooms</td></tr>
                    <tr><td><strong>1 : 5 (Medium)</strong></td><td>1.28 Bags</td><td>1.50 Bags</td><td>695 lbs (0.35 Tons)</td><td>Exterior render &amp; boundary walls</td></tr>
                    <tr><td><strong>1 : 6 (Lean Mix)</strong></td><td>1.10 Bags</td><td>1.29 Bags</td><td>718 lbs (0.36 Tons)</td><td>Low-stress non-structural plastering</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentScope = 'wall';

function setScope(scope) {
    currentScope = scope;
    ['wall', 'room', 'area'].forEach(s => {
        const tab = document.getElementById('tab' + s.charAt(0).toUpperCase() + s.slice(1));
        const grid = document.getElementById('grid' + s.charAt(0).toUpperCase() + s.slice(1));
        if (tab) tab.classList.toggle('active', s === scope);
        if (grid) grid.style.display = s === scope ? 'grid' : 'none';
    });
    calculate();
}

function calculate() {
    let totalSqFt = 0;

    if (currentScope === 'wall') {
        const l = parseFloat(document.getElementById('wallLength').value) || 0;
        const h = parseFloat(document.getElementById('wallHeight').value) || 0;
        const sides = parseInt(document.getElementById('wallSides').value) || 1;
        totalSqFt = l * h * sides;
    } else if (currentScope === 'room') {
        const l = parseFloat(document.getElementById('roomL').value) || 0;
        const w = parseFloat(document.getElementById('roomW').value) || 0;
        const h = parseFloat(document.getElementById('roomH').value) || 0;
        const incC = document.getElementById('includeCeiling').value;

        // Perimeter * Height = 2 * (L + W) * H
        const wallsArea = 2 * (l + w) * h;
        // Ceiling Area = L * W
        const ceilingArea = incC === 'yes' ? (l * w) : 0;
        totalSqFt = wallsArea + ceilingArea;
    } else if (currentScope === 'area') {
        totalSqFt = parseFloat(document.getElementById('directSqFt').value) || 0;
    }

    const thickMm = parseFloat(document.getElementById('thickMm').value) || 12;
    const ratioStr = document.getElementById('mixRatio').value;
    const wastePct = (parseFloat(document.getElementById('wasteMargin').value) || 0) / 100;

    const totalAreaSqM = totalSqFt * 0.092903;
    const wetVolumeCuM = totalAreaSqM * (thickMm / 1000);
    const dryVolumeCuM = wetVolumeCuM * 1.30 * (1 + wastePct);

    const parts = ratioStr.split(':').map(Number);
    const totalParts = parts[0] + parts[1];

    const cementVolCuM = (dryVolumeCuM * parts[0]) / totalParts;
    const cementKg = cementVolCuM * 1440;
    const bags50 = cementKg / 50;
    const bags94 = cementKg / 42.6377;

    const sandVolCuM = (dryVolumeCuM * parts[1]) / totalParts;
    const sandTons = (sandVolCuM * 1600 * 2.20462) / 2000;
    const sandCuFt = sandVolCuM * 35.3147;

    const waterGallons = bags50 * 7.5;

    document.getElementById('resPrimary').innerText = `${bags50.toFixed(1)} Bags (50 kg)`;
    document.getElementById('resSummary').innerText = `Total Surface: ${totalSqFt.toFixed(1)} sq ft \u2022 ${sandTons.toFixed(2)} Tons Sand (${sandCuFt.toFixed(1)} cu ft) \u2022 ${Math.round(waterGallons)} Gal Water`;

    document.getElementById('valCement50').innerText = `${bags50.toFixed(1)} Bags`;
    document.getElementById('valCement94').innerText = `${bags94.toFixed(1)} Bags`;
    document.getElementById('valSand').innerText = `${sandTons.toFixed(2)} Tons`;
    document.getElementById('valWater').innerText = `${Math.round(waterGallons)} Gallons`;

    document.getElementById('formulaText').innerHTML = `Calculation: <strong>${totalSqFt.toFixed(1)} sq ft &times; ${thickMm}mm thickness + ${(wastePct*100)}% waste = ${bags50.toFixed(1)} Bags Cement &bull; ${sandTons.toFixed(2)} Tons Sand</strong>.`;
}

function setWallPreset(l, h, s) {
    setScope('wall');
    document.getElementById('wallLength').value = l;
    document.getElementById('wallHeight').value = h;
    document.getElementById('wallSides').value = s;
    calculate();
}

function setRoomPreset(l, w, h) {
    setScope('room');
    document.getElementById('roomL').value = l;
    document.getElementById('roomW').value = w;
    document.getElementById('roomH').value = h;
    document.getElementById('includeCeiling').value = 'yes';
    calculate();
}

function setAreaPreset(sqft) {
    setScope('area');
    document.getElementById('directSqFt').value = sqft;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_2b996804');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_2b996804');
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
