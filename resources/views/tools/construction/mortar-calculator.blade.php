@extends('layouts.app', [
    'title' => 'Mortar Calculator - Premix Bags, Cement, Sand & Bricklaying Estimator',
    'meta_description' => 'Calculate mortar bags (Type N, S, M, O), masonry cement, and sand quantities for bricklaying, CMU block walls, stone veneer, and pointing.',
    'platforms' => $platforms
])

@section('content')
<style>
:root {
    --tool-stone: #475569;
    --tool-stone-hover: #334155;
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
    color: #0f172a;
    background: rgba(255, 255, 255, 0.6);
}

.tool-tab-btn.active {
    background: #ffffff;
    color: #0f172a;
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
    border-color: #334155;
    box-shadow: 0 0 0 3px rgba(51, 65, 85, 0.12);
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
    color: #38bdf8;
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
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 12px 16px;
    font-size: 13px;
    color: #334155;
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
    background: #e2e8f0;
    color: #0f172a;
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
        <span class="pill">Mortar Calculator</span>
    </nav>

    <h1>Mortar Calculator</h1>
    <p class="tool-intro">
        Calculate the exact number of premix mortar bags (80 lb / 60 lb Type N, S, M), masonry cement, and sand needed for bricklaying, block walls, tuckpointing, or custom site-mix recipes.
    </p>

    <div class="tool-converter-card">
        <!-- Input Method Tabs -->
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabByUnits" onclick="setMode('units')">
                <i class="fas fa-cubes"></i> By Unit Count (Bricks / Blocks)
            </button>
            <button class="tool-tab-btn" id="tabByArea" onclick="setMode('area')">
                <i class="fas fa-vector-square"></i> By Wall Area (Sq Ft)
            </button>
            <button class="tool-tab-btn" id="tabPointing" onclick="setMode('pointing')">
                <i class="fas fa-screwdriver-wrench"></i> Repointing / Tuckpointing
            </button>
        </div>

        <div class="tool-converter-body">
            <!-- Mode 1: By Unit Count -->
            <div class="converter-grid" id="gridUnits">
                <div class="input-group">
                    <label class="input-label" for="unitType">Masonry Unit Type:</label>
                    <select id="unitType" class="select-input" onchange="calculate()">
                        <option value="brick" selected>Standard Modular Bricks (7⅝" × 2¼" × 3⅝")</option>
                        <option value="cmu8">Standard 8" CMU Cinder Block (8" × 8" × 16")</option>
                        <option value="cmu6">Standard 6" CMU Block (6" × 8" × 16")</option>
                        <option value="cmu12">Standard 12" CMU Block (12" × 8" × 16")</option>
                        <option value="stone">Stone Veneer / Manufactured Stone</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="input-label" for="unitCount">Number of Units:</label>
                    <input type="number" id="unitCount" class="number-input" value="1000" min="1" step="1" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="jointWidth">Mortar Joint Thickness:</label>
                    <select id="jointWidth" class="select-input" onchange="calculate()">
                        <option value="0.375" selected>⅜ Inch / 9.5 mm (Standard)</option>
                        <option value="0.5">½ Inch / 12.7 mm (Wide)</option>
                        <option value="0.25">¼ Inch / 6.4 mm (Thin)</option>
                    </select>
                </div>
            </div>

            <!-- Mode 2: By Wall Area -->
            <div class="converter-grid" id="gridArea" style="display: none;">
                <div class="input-group">
                    <label class="input-label" for="wallAreaInput">Wall Surface Area (Sq Ft):</label>
                    <input type="number" id="wallAreaInput" class="number-input" value="200" min="1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="areaWallType">Wall Construction:</label>
                    <select id="areaWallType" class="select-input" onchange="calculate()">
                        <option value="brickSingle" selected>Single Brick Wall (4.5" thick)</option>
                        <option value="brickDouble">Double Brick Wall (9" solid)</option>
                        <option value="cmuWall">8" CMU Block Wall</option>
                        <option value="stoneWall">Stone Masonry / Veneer</option>
                    </select>
                </div>
            </div>

            <!-- Mode 3: Repointing / Tuckpointing -->
            <div class="converter-grid" id="gridPointing" style="display: none;">
                <div class="input-group">
                    <label class="input-label" for="pointArea">Repointing Surface Area (Sq Ft):</label>
                    <input type="number" id="pointArea" class="number-input" value="150" min="1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="pointDepth">Raked Joint Depth (Inches):</label>
                    <select id="pointDepth" class="select-input" onchange="calculate()">
                        <option value="0.5" selected>½ Inch Depth (Standard)</option>
                        <option value="0.75">¾ Inch Depth (Deep Rake)</option>
                        <option value="1.0">1 Inch Depth (Structural Restoration)</option>
                    </select>
                </div>
            </div>

            <!-- Mortar Type & Wastage -->
            <div class="converter-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
                <div class="input-group">
                    <label class="input-label" for="mortarType">Mortar ASTM Spec / Type:</label>
                    <select id="mortarType" class="select-input" onchange="calculate()">
                        <option value="TypeN" selected>Type N (750 PSI - General Above-Grade / Chimneys)</option>
                        <option value="TypeS">Type S (1,800 PSI - Retaining Walls / Below-Grade)</option>
                        <option value="TypeM">Type M (2,500 PSI - Heavy Structural Foundations)</option>
                        <option value="TypeO">Type O (350 PSI - Historic Restoration / Non-load)</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="input-label" for="bagCost">Price per 80 lb Mortar Bag ($):</label>
                    <input type="number" id="bagCost" class="number-input" value="9.50" min="0" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="wastePct">Wastage / Droppings Margin (%):</label>
                    <select id="wastePct" class="select-input" onchange="calculate()">
                        <option value="0">0% (Exact Theoretical)</option>
                        <option value="5">5% Extra</option>
                        <option value="10" selected>10% Extra (Standard Droppings Loss)</option>
                        <option value="15">15% Extra (High Waste)</option>
                    </select>
                </div>
            </div>

            
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_17ee22bd" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Mortar
            </button>
            <button type="button" id="btnResetTool_17ee22bd" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
            <div class="hero-result-card">
                <div class="hero-result-title">Total Premix Mortar Required</div>
                <div class="hero-result-value" id="res80lbBags">8 Bags (80 lb)</div>
                <div class="hero-result-sub" id="resSummary">Total Wet Mortar Volume: 4.80 cu ft (0.18 cu yd) &bull; Site Mix: 2.8 Bags Masonry Cement + 0.35 Tons Sand</div>
            </div>

            <!-- Multi-Bag Size Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini">
                    <div class="r-label">80 lb Mortar Bags</div>
                    <div class="r-val" id="val80lb" style="color: #0284c7;">8 Bags</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">60 lb Mortar Bags</div>
                    <div class="r-val" id="val60lb">11 Bags</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Masonry Sand</div>
                    <div class="r-val" id="valSand">0.35 Tons</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Est. Mortar Cost</div>
                    <div class="r-val" id="valCost">$76.00</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="font-size: 16px;"></i>
                <span id="formulaText">Mortar Rule: <strong>1 bag of 80 lb mortar</strong> lays approximately <strong>140-150 standard bricks</strong> or <strong>30-33 CMU blocks</strong>.</span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Common Batches:</span>
                <button type="button" class="quick-time-btn" onclick="setPresetUnits('brick', 500)">500 Modular Bricks (~4 bags 80lb)</button>
                <button type="button" class="quick-time-btn" onclick="setPresetUnits('brick', 1000)">1,000 Modular Bricks (~7-8 bags 80lb)</button>
                <button type="button" class="quick-time-btn" onclick="setPresetUnits('cmu8', 200)">200 CMU Cinder Blocks (~7 bags 80lb)</button>
                <button type="button" class="quick-time-btn" onclick="setPresetUnits('cmu8', 500)">500 CMU Cinder Blocks (~17 bags 80lb)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #475569; margin-right: 6px;"></i> Mortar ASTM Specification &amp; Yield Guide
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Standard premix yield and ASTM structural rating guide:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Mortar Type</th>
                        <th>28-Day Strength</th>
                        <th>Mix Recipe (C : Lime : Sand)</th>
                        <th>Coverage per 80 lb Bag</th>
                        <th>Primary Construction Use</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td><strong>Type M</strong></td><td>2,500 PSI</td><td>1 : ¼ : 3</td><td>~140 Bricks / ~30 CMUs</td><td>Heavy foundation loads, retaining walls, earth contact</td></tr>
                    <tr><td><strong>Type S</strong></td><td>1,800 PSI</td><td>1 : ½ : 4½</td><td>~145 Bricks / ~33 CMUs</td><td>Below grade, exterior paving, high seismic zones</td></tr>
                    <tr><td><strong>Type N</strong></td><td>750 PSI</td><td>1 : 1 : 6</td><td>~145 Bricks / ~33 CMUs</td><td>Exterior above-grade walls, chimneys, veneers</td></tr>
                    <tr><td><strong>Type O</strong></td><td>350 PSI</td><td>1 : 2 : 9</td><td>~150 Bricks / ~35 CMUs</td><td>Interior non-loadbearing, historic restoration</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentMortarMode = 'units';

function setMode(mode) {
    currentMortarMode = mode;
    ['units', 'area', 'pointing'].forEach(m => {
        const tab = document.getElementById('tab' + m.charAt(0).toUpperCase() + m.slice(1));
        const grid = document.getElementById('grid' + m.charAt(0).toUpperCase() + m.slice(1));
        if (tab) tab.classList.toggle('active', m === mode);
        if (grid) grid.style.display = m === mode ? 'grid' : 'none';
    });
    calculate();
}

function calculate() {
    const wastePct = (parseFloat(document.getElementById('wastePct').value) || 0) / 100;
    const pricePer80 = parseFloat(document.getElementById('bagCost').value) || 0;

    let bags80 = 0;
    let cuFtMortar = 0;

    if (currentMortarMode === 'units') {
        const uType = document.getElementById('unitType').value;
        const count = parseFloat(document.getElementById('unitCount').value) || 0;
        const joint = parseFloat(document.getElementById('jointWidth').value) || 0.375;
        const jointFactor = joint / 0.375; // scale from 3/8"

        if (uType === 'brick') {
            // Standard: 1 bag of 80 lb mortar lays 145 bricks at 3/8" joint
            bags80 = (count / 145) * jointFactor;
        } else if (uType === 'cmu8') {
            // Standard: 1 bag of 80 lb mortar lays 33 8" blocks
            bags80 = (count / 33) * jointFactor;
        } else if (uType === 'cmu6') {
            bags80 = (count / 40) * jointFactor;
        } else if (uType === 'cmu12') {
            bags80 = (count / 24) * jointFactor;
        } else if (uType === 'stone') {
            // 1 bag 80 lb mortar installs ~12-15 sq ft of manufactured stone (~30 pieces)
            bags80 = (count / 30) * jointFactor;
        }
    } else if (currentMortarMode === 'area') {
        const area = parseFloat(document.getElementById('wallAreaInput').value) || 0;
        const wallType = document.getElementById('areaWallType').value;

        if (wallType === 'brickSingle') {
            // 1 sq ft single brick wall = ~6.75 bricks -> 6.75 / 145 = ~0.0465 bags/sq ft
            bags80 = area * 0.0465;
        } else if (wallType === 'brickDouble') {
            bags80 = area * 0.093;
        } else if (wallType === 'cmuWall') {
            // 1 sq ft 8" CMU = 1.125 blocks -> 1.125 / 33 = ~0.034 bags/sq ft
            bags80 = area * 0.034;
        } else if (wallType === 'stoneWall') {
            bags80 = area * 0.07;
        }
    } else if (currentMortarMode === 'pointing') {
        const area = parseFloat(document.getElementById('pointArea').value) || 0;
        const depth = parseFloat(document.getElementById('pointDepth').value) || 0.5;
        // Joint volume for tuckpointing:
        // In 100 sq ft brick wall, there are ~150 linear feet of 3/8" joints.
        // Volume = 150 ft * (0.375/12 ft) * (depth/12 ft) = ~0.39 cu ft per 100 sq ft
        const linFt = area * 1.5;
        const ptCuFt = linFt * (0.375 / 12) * (depth / 12);
        // 1 bag of 80 lb mortar yields approx 0.60 cu ft mixed
        bags80 = ptCuFt / 0.60;
    }

    const total80Bags = Math.ceil(bags80 * (1 + wastePct));
    // An 80 lb bag yields 0.60 cu ft; a 60 lb bag yields 0.45 cu ft
    const total60Bags = Math.ceil((total80Bags * 0.60) / 0.45);
    cuFtMortar = total80Bags * 0.60;
    const cuYdMortar = cuFtMortar / 27;

    // Site mixing equivalent:
    // 1 bag 80 lb premix is equivalent to ~0.35 bags of masonry cement + ~240 lbs sand
    const masonryCementBags = (total80Bags * 0.35).toFixed(1);
    const sandTons = ((total80Bags * 240) / 2000).toFixed(2);
    const totalCost = total80Bags * pricePer80;

    document.getElementById('res80lbBags').innerText = `${total80Bags} Bags (80 lb)`;
    document.getElementById('resSummary').innerText = `Wet Mortar Volume: ${cuFtMortar.toFixed(2)} cu ft (${cuYdMortar.toFixed(2)} yd³) \u2022 Site Mix: ${masonryCementBags} Cement Bags + ${sandTons} Tons Sand`;

    document.getElementById('val80lb').innerText = `${total80Bags} Bags`;
    document.getElementById('val60lb').innerText = `${total60Bags} Bags`;
    document.getElementById('valSand').innerText = `${sandTons} Tons`;
    document.getElementById('valCost').innerText = `$${totalCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

    document.getElementById('formulaText').innerHTML = `Yield: <strong>${total80Bags} bags (80 lb)</strong> provides <strong>${cuFtMortar.toFixed(2)} cu ft (${cuYdMortar.toFixed(2)} yd³)</strong> mixed wet mortar with ${(wastePct * 100)}% waste included.`;
}

function setPresetUnits(type, count) {
    setMode('units');
    document.getElementById('unitType').value = type;
    document.getElementById('unitCount').value = count;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_17ee22bd');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_17ee22bd');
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
