@extends('layouts.app', [
    'title' => 'Gutter Calculator - Linear Feet, Downspouts, Brackets & Gutter Sizing',
    'meta_description' => 'Calculate gutter linear footage (10ft sections), downspouts, hidden hanger brackets, end caps, elbows, and gutter size (5-inch vs 6-inch K-style).',
    'platforms' => $platforms
])

@section('content')
<style>
:root {
    --tool-cyan: #0891b2;
    --tool-cyan-hover: #0e7490;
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
    color: var(--tool-cyan);
    background: rgba(255, 255, 255, 0.6);
}

.tool-tab-btn.active {
    background: #ffffff;
    color: var(--tool-cyan);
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
    border-color: var(--tool-cyan);
    box-shadow: 0 0 0 3px rgba(8, 145, 178, 0.15);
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
    color: #22d3ee;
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
    background: #ecfeff;
    border: 1px solid #cffafe;
    border-radius: 10px;
    padding: 12px 16px;
    font-size: 13px;
    color: #155e75;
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
    background: #cffafe;
    color: var(--tool-cyan);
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
        <span class="pill">Gutter Calculator</span>
    </nav>

    <h1>Gutter Calculator</h1>
    <p class="tool-intro">
        Calculate total gutter linear footage (10ft or 20ft sections), downspout assemblies, hidden hanger brackets (every 24"), end caps, elbows, and drainage capacity sizing.
    </p>

    <div class="tool-converter-card">
        <!-- Input Mode Tabs -->
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabHouse" onclick="setGutterMode('house')">
                <i class="fas fa-house"></i> By House Dimensions (Gable / Hip)
            </button>
            <button class="tool-tab-btn" id="tabDirect" onclick="setGutterMode('direct')">
                <i class="fas fa-ruler-horizontal"></i> Direct Linear Footage
            </button>
        </div>

        <div class="tool-converter-body">
            <!-- Mode 1: House Dimensions -->
            <div class="converter-grid" id="gridHouse">
                <div class="input-group">
                    <label class="input-label" for="houseL">House Length (Feet):</label>
                    <input type="number" id="houseL" class="number-input" value="40" min="1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="houseW">House Width (Feet):</label>
                    <input type="number" id="houseW" class="number-input" value="30" min="1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="roofStyle">Roof Architecture:</label>
                    <select id="roofStyle" class="select-input" onchange="calculate()">
                        <option value="gable" selected>Gable Roof (2 Gutter Sides &bull; 80 Linear Feet)</option>
                        <option value="hip">Hip Roof (4 Full Perimeter Sides &bull; 140 Linear Feet)</option>
                        <option value="shed">Shed Roof (1 Single Downslope Side &bull; 40 Linear Feet)</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="input-label" for="stories">Building Height / Stories:</label>
                    <select id="stories" class="select-input" onchange="calculate()">
                        <option value="10" selected>1-Story Home (10 ft Downspout Height)</option>
                        <option value="20">2-Story Home (20 ft Downspout Height)</option>
                        <option value="30">3-Story / Townhome (30 ft Downspout Height)</option>
                    </select>
                </div>
            </div>

            <!-- Mode 2: Direct Footage -->
            <div class="converter-grid" id="gridDirect" style="display: none;">
                <div class="input-group">
                    <label class="input-label" for="directFootage">Total Gutter Run (Linear Feet):</label>
                    <input type="number" id="directFootage" class="number-input" value="80" min="1" step="any" oninput="calculate()">
                </div>
            </div>

            <!-- Hardware & Profile Selection -->
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" for="gutterProfile">Gutter Profile &amp; Size:</label>
                    <select id="gutterProfile" class="select-input" onchange="calculate()">
                        <option value="5_k" selected>5" K-Style Seamless (Standard Residential)</option>
                        <option value="6_k">6" K-Style Oversized (High Rainfall / Heavy Pitch)</option>
                        <option value="6_half">6" Half-Round European (High End / Historic)</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="input-label" for="bracketSpacing">Hanger Bracket Spacing:</label>
                    <select id="bracketSpacing" class="select-input" onchange="calculate()">
                        <option value="24" selected>24 Inches (Standard Recommended)</option>
                        <option value="18">18 Inches (Heavy Snow / Ice Regions)</option>
                        <option value="36">36 Inches (Light Rainfall / Dry Climate)</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="input-label" for="downspoutRule">Downspout Placement:</label>
                    <select id="downspoutRule" class="select-input" onchange="calculate()">
                        <option value="35" selected>Every 30 - 35 Linear Feet (Standard)</option>
                        <option value="25">Every 25 Feet (Heavy Rainfall Zone)</option>
                        <option value="40">Every 40 Feet (Maximum Distance)</option>
                    </select>
                </div>
            </div>

            <!-- Unit Pricing -->
            <div class="converter-grid" style="grid-template-columns: 1fr 1fr;">
                <div class="input-group">
                    <label class="input-label" for="priceGutterPerFt">Estimated Gutter Price per Linear Foot ($):</label>
                    <input type="number" id="priceGutterPerFt" class="number-input" value="7.50" min="0" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="priceDownspout">Price per Downspout Assembly ($):</label>
                    <input type="number" id="priceDownspout" class="number-input" value="35.00" min="0" step="any" oninput="calculate()">
                </div>
            </div>

            
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_1654f842" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Gutter
            </button>
            <button type="button" id="btnResetTool_1654f842" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
            <div class="hero-result-card">
                <div class="hero-result-title">Total Gutter Footage &amp; Downspouts Required</div>
                <div class="hero-result-value" id="resPrimaryGutter">80 Linear Feet (8 &times; 10ft Sections)</div>
                <div class="hero-result-sub" id="resSummary">Downspouts: 3 Units &bull; 41 Hanger Brackets &bull; 4 End Caps &bull; 6 Elbows (A/B) &bull; Est. Cost: $705.00</div>
            </div>

            <!-- Multi-Metric Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini">
                    <div class="r-label">Gutter Sections (10ft)</div>
                    <div class="r-val" id="valSections" style="color: var(--tool-cyan);">8 Sections</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Downspout Assemblies</div>
                    <div class="r-val" id="valDownspouts">3 Downspouts</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Hanger Brackets</div>
                    <div class="r-val" id="valBrackets">41 Brackets</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Fittings (Caps &amp; Elbows)</div>
                    <div class="r-val" id="valFittings">4 Caps &bull; 6 Elbows</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="font-size: 16px;"></i>
                <span id="formulaText">Standard Gutter Rules: <strong>Slope gutter 1/4" per 10 feet toward downspouts &bull; Space hidden hangers every 24" O.C.</strong></span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Common Setups:</span>
                <button type="button" class="quick-time-btn" onclick="setPresetHouse(24, 24, 'gable', 10)">24x24 Garage (48 ft &bull; 2 downspouts)</button>
                <button type="button" class="quick-time-btn" onclick="setPresetHouse(40, 30, 'gable', 10)">40x30 Ranch Gable (80 ft &bull; 3 downspouts)</button>
                <button type="button" class="quick-time-btn" onclick="setPresetHouse(40, 30, 'hip', 10)">40x30 Ranch Hip (140 ft &bull; 4 downspouts)</button>
                <button type="button" class="quick-time-btn" onclick="setPresetHouse(50, 35, 'hip', 20)">50x35 2-Story Colonial (170 ft &bull; 5 downspouts)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: var(--tool-cyan); margin-right: 6px;"></i> Gutter Sizing &amp; Drainage Capacity Reference
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Drainage capacities according to SMACNA standards:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Gutter Size &amp; Style</th>
                        <th>Recommended Downspout Size</th>
                        <th>Max Roof Drainage Area</th>
                        <th>Best Construction Application</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>5-Inch K-Style</td><td>2" &times; 3" Rectangular</td><td>Up to 5,520 sq ft</td><td>Standard residential with low-to-medium pitch</td></tr>
                    <tr><td>6-Inch K-Style</td><td>3" &times; 4" Rectangular</td><td>Up to 7,960 sq ft (+40% capacity)</td><td>Steep roofs (8:12+), tile, slate, or heavy rain zones</td></tr>
                    <tr><td>5-Inch Half-Round</td><td>3" Round Corrugated</td><td>Up to 2,500 sq ft</td><td>Historic restorations and small porches</td></tr>
                    <tr><td>6-Inch Half-Round</td><td>4" Round Corrugated</td><td>Up to 3,840 sq ft</td><td>Luxury architectural and copper applications</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentGutterMode = 'house';

function setGutterMode(mode) {
    currentGutterMode = mode;
    ['house', 'direct'].forEach(m => {
        const tab = document.getElementById(m === 'house' ? 'tabHouse' : 'tabDirect');
        const grid = document.getElementById(m === 'house' ? 'gridHouse' : 'gridDirect');
        if (tab) tab.classList.toggle('active', m === mode);
        if (grid) grid.style.display = m === mode ? 'grid' : 'none';
    });
    calculate();
}

function calculate() {
    let linearFeet = 0;
    let endCaps = 4;

    if (currentGutterMode === 'house') {
        const l = parseFloat(document.getElementById('houseL').value) || 0;
        const w = parseFloat(document.getElementById('houseW').value) || 0;
        const style = document.getElementById('roofStyle').value;

        if (style === 'gable') {
            linearFeet = 2 * l;
            endCaps = 4; // 2 open ends per side
        } else if (style === 'hip') {
            linearFeet = 2 * (l + w);
            endCaps = 0; // Wraps around corner miters
        } else if (style === 'shed') {
            linearFeet = l;
            endCaps = 2;
        }
    } else {
        linearFeet = parseFloat(document.getElementById('directFootage').value) || 0;
        endCaps = 4;
    }

    const bracketSpacingInches = parseFloat(document.getElementById('bracketSpacing').value) || 24;
    const downspoutSpacingFt = parseFloat(document.getElementById('downspoutRule').value) || 35;
    const pGutterFt = parseFloat(document.getElementById('priceGutterPerFt').value) || 0;
    const pDownspout = parseFloat(document.getElementById('priceDownspout').value) || 0;

    const sections10ft = Math.ceil(linearFeet / 10);
    const numDownspouts = Math.max(1, Math.ceil(linearFeet / downspoutSpacingFt));
    const numBrackets = Math.ceil((linearFeet * 12) / bracketSpacingInches) + 1;
    const numElbows = numDownspouts * 2; // 2 elbows per downspout (A/B style offset)

    const totalCost = (linearFeet * pGutterFt) + (numDownspouts * pDownspout);

    document.getElementById('resPrimaryGutter').innerText = `${linearFeet.toFixed(0)} Linear Feet (${sections10ft} \u00D7 10ft Sections)`;
    document.getElementById('resSummary').innerText = `Downspouts: ${numDownspouts} Units \u2022 ${numBrackets} Hanger Brackets \u2022 ${endCaps} End Caps \u2022 ${numElbows} Elbows \u2022 Est: $${totalCost.toFixed(2)}`;

    document.getElementById('valSections').innerText = `${sections10ft} (${linearFeet.toFixed(0)} ft)`;
    document.getElementById('valDownspouts').innerText = `${numDownspouts} Units`;
    document.getElementById('valBrackets').innerText = `${numBrackets} Brackets`;
    document.getElementById('valFittings').innerText = `${endCaps} Caps \u2022 ${numElbows} Elbows`;

    document.getElementById('formulaText').innerHTML = `Gutter Engineering: <strong>${linearFeet.toFixed(0)} ft &divide; 10ft sections = ${sections10ft} sections &bull; 1 downspout every ${downspoutSpacingFt} ft = ${numDownspouts} downspouts</strong>.`;
}

function setPresetHouse(l, w, style, storyHeight) {
    setGutterMode('house');
    document.getElementById('houseL').value = l;
    document.getElementById('houseW').value = w;
    document.getElementById('roofStyle').value = style;
    document.getElementById('stories').value = storyHeight;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_1654f842');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_1654f842');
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
