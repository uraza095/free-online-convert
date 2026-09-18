@extends('layouts.app', [
    'title' => 'Brick Wall Calculator - Facing Bricks, Cavity Walls & Mortar Estimator',
    'meta_description' => 'Calculate bricks, mortar bags, sand, and ties for single wythe, double wythe cavity walls, garden walls, and piers with window and door deductions.',
    'platforms' => $platforms
])

@section('content')
<style>
:root {
    --tool-brick: #dc2626;
    --tool-brick-hover: #b91c1c;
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
    color: var(--tool-brick);
    background: rgba(255, 255, 255, 0.6);
}

.tool-tab-btn.active {
    background: #ffffff;
    color: var(--tool-brick);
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
    border-color: var(--tool-brick);
    box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.12);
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
    color: #f87171;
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
    background: #fef2f2;
    border: 1px solid #fee2e2;
    border-radius: 10px;
    padding: 12px 16px;
    font-size: 13px;
    color: #991b1b;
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
    background: #fee2e2;
    border-color: #fca5a5;
    color: var(--tool-brick);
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
        <span class="pill">Brick Wall Calculator</span>
    </nav>

    <h1>Brick Wall Calculator</h1>
    <p class="tool-intro">
        Calculate the precise number of facing bricks, mortar bags, sand tonnage, and wall ties required for single-skin (half-brick) or double-skin (cavity) brick walls.
    </p>

    <div class="tool-converter-card">
        <!-- Wall Style Tabs -->
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabSingle" onclick="setWallType('single')">
                <i class="fas fa-bars"></i> Single Wythe (Half Brick / 4.5")
            </button>
            <button class="tool-tab-btn" id="tabDouble" onclick="setWallType('double')">
                <i class="fas fa-layer-group"></i> Double Wythe (Solid / 9")
            </button>
            <button class="tool-tab-btn" id="tabCavity" onclick="setWallType('cavity')">
                <i class="fas fa-grip-lines-vertical"></i> Cavity Wall (Brick + Block + Ties)
            </button>
        </div>

        <div class="tool-converter-body">
            <!-- Wall Dimensions -->
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" for="wallLength">Wall Length (Feet):</label>
                    <input type="number" id="wallLength" class="number-input" value="25" min="0.1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="wallHeight">Wall Height (Feet):</label>
                    <input type="number" id="wallHeight" class="number-input" value="8" min="0.1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="brickFormat">Brick Format / Dimensions:</label>
                    <select id="brickFormat" class="select-input" onchange="calculate()">
                        <option value="usStandard" selected>US Standard Modular (7⅝" × 2¼" × 3⅝")</option>
                        <option value="ukStandard">UK Metric Standard (215mm × 65mm × 102.5mm)</option>
                        <option value="queen">US Queen Size (7⅝" × 2¾" × 3")</option>
                        <option value="king">US King Size (9⅝" × 2⅝" × 3")</option>
                        <option value="closure">US Closure Modular (7⅝" × 3⅝" × 3⅝")</option>
                    </select>
                </div>
            </div>

            <!-- Openings & Joint Width -->
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" for="mortarJoint">Mortar Joint Thickness:</label>
                    <select id="mortarJoint" class="select-input" onchange="calculate()">
                        <option value="0.375" selected>⅜ Inch / 9.5 mm (Standard)</option>
                        <option value="0.5">½ Inch / 12.7 mm (Wide Joint)</option>
                        <option value="0.25">¼ Inch / 6.4 mm (Thin Joint)</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="input-label" for="deductArea">Doors &amp; Windows Deduction (Sq Ft):</label>
                    <input type="number" id="deductArea" class="number-input" value="0" min="0" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="wasteMargin">Waste / Cutting Buffer (%):</label>
                    <select id="wasteMargin" class="select-input" onchange="calculate()">
                        <option value="0">0% (Exact Net)</option>
                        <option value="5">5% Extra</option>
                        <option value="10" selected>10% Extra (Standard Recommended)</option>
                        <option value="15">15% Extra (Curved / Complex Cuts)</option>
                    </select>
                </div>
            </div>

            <!-- Unit Pricing -->
            <div class="converter-grid" style="grid-template-columns: 1fr 1fr;">
                <div class="input-group">
                    <label class="input-label" for="brickCost">Price per Brick ($):</label>
                    <input type="number" id="brickCost" class="number-input" value="0.85" min="0" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="mortarCost">Price per 80 lb Mortar Bag ($):</label>
                    <input type="number" id="mortarCost" class="number-input" value="9.50" min="0" step="any" oninput="calculate()">
                </div>
            </div>

            
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_42e5c273" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Brick Wall
            </button>
            <button type="button" id="btnResetTool_42e5c273" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
            <div class="hero-result-card">
                <div class="hero-result-title">Total Bricks Required</div>
                <div class="hero-result-value" id="resTotalBricks">1,485 Bricks</div>
                <div class="hero-result-sub" id="resSummary">Gross Wall Area: 200 sq ft &bull; 10 Mortar Bags (80 lb) &bull; 0.60 Tons Mason Sand &bull; Est. Cost: $1,357.25</div>
            </div>

            <!-- Multi-Item Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini">
                    <div class="r-label">Facing Bricks</div>
                    <div class="r-val" id="valBricks" style="color: var(--tool-brick);">1,485 Bricks</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">80 lb Mortar Bags</div>
                    <div class="r-val" id="valMortar">10 Bags</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Masonry Sand</div>
                    <div class="r-val" id="valSand">0.60 Tons</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Wall Ties (Cavity)</div>
                    <div class="r-val" id="valTies">--</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="font-size: 16px;"></i>
                <span id="formulaText">Standard Modular Rule: <strong>6.75 Bricks per Sq Ft</strong> of wall surface area + 10% cutting margin.</span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Common Walls:</span>
                <button type="button" class="quick-time-btn" onclick="setPreset(15, 3)">15x3 Garden Border Wall (45 sq ft &bull; ~335 bricks)</button>
                <button type="button" class="quick-time-btn" onclick="setPreset(30, 4)">30x4 Boundary Wall (120 sq ft &bull; ~891 bricks)</button>
                <button type="button" class="quick-time-btn" onclick="setPreset(20, 8)">20x8 Single Garage Wall (160 sq ft &bull; ~1,188 bricks)</button>
                <button type="button" class="quick-time-btn" onclick="setPreset(40, 8)">40x8 House Extension Wall (320 sq ft &bull; ~2,376 bricks)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: var(--tool-brick); margin-right: 6px;"></i> Brick Wall Estimating Matrix (US Modular &amp; UK Standard)
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick brick and mortar requirements including 10% safety margin:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Wall Surface Area</th>
                        <th>Single Wythe (Half Brick)</th>
                        <th>Double Wythe (Solid Wall)</th>
                        <th>Mortar Bags (80 lb)</th>
                        <th>Wall Ties (Cavity)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>50 sq ft</td><td>372 Bricks</td><td>744 Bricks</td><td>3 Bags</td><td>125 Ties</td></tr>
                    <tr><td>100 sq ft</td><td>743 Bricks</td><td>1,485 Bricks</td><td>5 Bags</td><td>250 Ties</td></tr>
                    <tr><td>200 sq ft</td><td>1,485 Bricks</td><td>2,970 Bricks</td><td>10 Bags</td><td>500 Ties</td></tr>
                    <tr><td>500 sq ft</td><td>3,713 Bricks</td><td>7,425 Bricks</td><td>25 Bags</td><td>1,250 Ties</td></tr>
                    <tr><td>1,000 sq ft</td><td>7,425 Bricks</td><td>14,850 Bricks</td><td>50 Bags</td><td>2,500 Ties</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentWallType = 'single';

function setWallType(type) {
    currentWallType = type;
    ['single', 'double', 'cavity'].forEach(t => {
        const tab = document.getElementById('tab' + t.charAt(0).toUpperCase() + t.slice(1));
        if (tab) tab.classList.toggle('active', t === type);
    });
    calculate();
}

function calculate() {
    const l = parseFloat(document.getElementById('wallLength').value) || 0;
    const h = parseFloat(document.getElementById('wallHeight').value) || 0;
    const deductions = parseFloat(document.getElementById('deductArea').value) || 0;
    const format = document.getElementById('brickFormat').value;
    const joint = parseFloat(document.getElementById('mortarJoint').value) || 0.375;
    const wastePct = (parseFloat(document.getElementById('wasteMargin').value) || 0) / 100;
    const bCost = parseFloat(document.getElementById('brickCost').value) || 0;
    const mCost = parseFloat(document.getElementById('mortarCost').value) || 0;

    const netArea = Math.max(0, (l * h) - deductions);

    // Brick face area calculations (Length x Height in inches including joint)
    let bL = 7.625, bH = 2.25;
    if (format === 'ukStandard') { bL = 8.46; bH = 2.56; }
    else if (format === 'queen') { bL = 7.625; bH = 2.75; }
    else if (format === 'king') { bL = 9.625; bH = 2.625; }
    else if (format === 'closure') { bL = 7.625; bH = 3.625; }

    const faceAreaSqFt = ((bL + joint) * (bH + joint)) / 144;
    let singleWythePerSqFt = 1 / faceAreaSqFt;

    let wytheMultiplier = 1;
    if (currentWallType === 'double') wytheMultiplier = 2;
    else if (currentWallType === 'cavity') wytheMultiplier = 1; // 1 leaf of facing bricks

    const totalBricks = Math.ceil(netArea * singleWythePerSqFt * wytheMultiplier * (1 + wastePct));

    // Mortar: 1 bag of 80 lb mortar lays approximately 140-150 standard modular bricks
    const mortarBags = Math.ceil(totalBricks / 145);
    const sandTons = (mortarBags * 240) / 2000; // ~240 lbs sand per 80lb mortar bag

    // Wall Ties: Standard building code specifies 2.5 ties per sq ft (or every 16" horizontally and 16" vertically)
    let tiesCount = "--";
    if (currentWallType === 'cavity') {
        tiesCount = Math.ceil(netArea * 2.5 * (1 + wastePct)) + " Ties";
    }

    const totalEstCost = (totalBricks * bCost) + (mortarBags * mCost);

    document.getElementById('resTotalBricks').innerText = `${totalBricks.toLocaleString()} Bricks`;
    document.getElementById('resSummary').innerText = `Net Wall Area: ${netArea.toFixed(1)} sq ft \u2022 ${mortarBags} Mortar Bags (80 lb) \u2022 ${sandTons.toFixed(2)} Tons Sand \u2022 Est. Materials: $${totalEstCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

    document.getElementById('valBricks').innerText = `${totalBricks.toLocaleString()} Bricks`;
    document.getElementById('valMortar').innerText = `${mortarBags} Bags`;
    document.getElementById('valSand').innerText = `${sandTons.toFixed(2)} Tons`;
    document.getElementById('valTies').innerText = tiesCount;

    document.getElementById('formulaText').innerHTML = `Formula: <strong>(${netArea.toFixed(1)} sq ft &times; ${(singleWythePerSqFt * wytheMultiplier).toFixed(2)} bricks/ft²) + ${(wastePct * 100)}% waste = ${totalBricks.toLocaleString()} Bricks</strong>.`;
}

function setPreset(l, h) {
    document.getElementById('wallLength').value = l;
    document.getElementById('wallHeight').value = h;
    document.getElementById('deductArea').value = 0;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_42e5c273');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_42e5c273');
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
