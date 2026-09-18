@extends('layouts.app', [
    'title' => 'Block Wall Calculator - CMU Cinder Block, Core Grout & Mortar Estimator',
    'meta_description' => 'Calculate concrete CMU blocks, mortar bags, sand, rebar, and core-fill concrete grout for retaining walls, basement foundations, and property fences.',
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
        <span class="pill">Block Wall Calculator</span>
    </nav>

    <h1>Block Wall Calculator</h1>
    <p class="tool-intro">
        Calculate the exact number of cinder blocks (CMU), mortar bags, vertical rebar steel, and concrete core fill grout required for retaining walls, basement stem walls, and enclosures.
    </p>

    <div class="tool-converter-card">
        <!-- Wall Type Tabs -->
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabRetaining" onclick="setWallType('retaining')">
                <i class="fas fa-cubes-stacked"></i> Retaining Wall
            </button>
            <button class="tool-tab-btn" id="tabFoundation" onclick="setWallType('foundation')">
                <i class="fas fa-house-chimney-crack"></i> Basement / Stem Wall
            </button>
            <button class="tool-tab-btn" id="tabFence" onclick="setWallType('fence')">
                <i class="fas fa-border-all"></i> Privacy / Boundary Wall
            </button>
        </div>

        <div class="tool-converter-body">
            <!-- Wall Dimensions -->
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" for="wallLength">Wall Length (Feet):</label>
                    <input type="number" id="wallLength" class="number-input" value="32" min="0.1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="wallHeight">Wall Height (Feet):</label>
                    <input type="number" id="wallHeight" class="number-input" value="6" min="0.1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="blockSize">CMU Block Width / Size:</label>
                    <select id="blockSize" class="select-input" onchange="calculate()">
                        <option value="8x8x16" selected>8" x 8" x 16" (Standard Structural CMU)</option>
                        <option value="6x8x16">6" x 8" x 16" (Garden / Landscape Block)</option>
                        <option value="12x8x16">12" x 8" x 16" (Heavy Commercial Retaining)</option>
                        <option value="4x8x16">4" x 8" x 16" (Non-loadbearing Curtain Wall)</option>
                    </select>
                </div>
            </div>

            <!-- Grouting & Reinforcing Rebar -->
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" for="rebarSpacing">Vertical Rebar Spacing:</label>
                    <select id="rebarSpacing" class="select-input" onchange="calculate()">
                        <option value="32" selected>Every 32 Inches (Every 2nd Block)</option>
                        <option value="16">Every 16 Inches (Every Block - Heavy Load)</option>
                        <option value="48">Every 48 Inches (Light Landscape Wall)</option>
                        <option value="none">No Vertical Rebar</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="input-label" for="groutCores">Concrete Core Grouting:</label>
                    <select id="groutCores" class="select-input" onchange="calculate()">
                        <option value="rebarCores" selected>Grout Rebar Cores Only (Standard)</option>
                        <option value="solid">Solid Fill All Cores (100% Grouting)</option>
                        <option value="none">No Core Grout (Dry / Unfilled)</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="input-label" for="wasteBuffer">Waste / Cutting Factor (%):</label>
                    <select id="wasteBuffer" class="select-input" onchange="calculate()">
                        <option value="0">0% (Exact Theoretical)</option>
                        <option value="5">5% Extra</option>
                        <option value="10" selected>10% Extra (Standard Recommended)</option>
                        <option value="15">15% Extra (Stepped / Sloped Grade)</option>
                    </select>
                </div>
            </div>

            <!-- Unit Pricing -->
            <div class="converter-grid" style="grid-template-columns: 1fr 1fr;">
                <div class="input-group">
                    <label class="input-label" for="priceBlock">Price per CMU Block ($):</label>
                    <input type="number" id="priceBlock" class="number-input" value="2.65" min="0" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="priceMortar">Price per 80 lb Mortar Bag ($):</label>
                    <input type="number" id="priceMortar" class="number-input" value="9.50" min="0" step="any" oninput="calculate()">
                </div>
            </div>

            
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_025801f4" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Block Wall
            </button>
            <button type="button" id="btnResetTool_025801f4" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
            <div class="hero-result-card">
                <div class="hero-result-title">Total CMU Blocks Required</div>
                <div class="hero-result-value" id="resBlocks">238 Blocks</div>
                <div class="hero-result-sub" id="resSummary">Wall Area: 192 sq ft &bull; 8 Mortar Bags (80 lb) &bull; 13 Rebar Bars (#4 10ft) &bull; 0.66 yd³ Core Grout</div>
            </div>

            <!-- Multi-Item Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini">
                    <div class="r-label">CMU Blocks</div>
                    <div class="r-val" id="valBlocks" style="color: #0284c7;">238 Blocks</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">80 lb Mortar Bags</div>
                    <div class="r-val" id="valMortar">8 Bags</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Rebar (10ft Bars)</div>
                    <div class="r-val" id="valRebar">13 Bars</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Core Fill Grout</div>
                    <div class="r-val" id="valGrout">0.66 yd³</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="font-size: 16px;"></i>
                <span id="formulaText">Standard CMU Rule: <strong>1.125 Blocks per Sq Ft</strong> of wall face area + 10% cutting allowance.</span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Common Walls:</span>
                <button type="button" class="quick-time-btn" onclick="setPreset(20, 3)">20x3 Garden Wall (60 sq ft &bull; ~75 blocks)</button>
                <button type="button" class="quick-time-btn" onclick="setPreset(30, 6)">30x6 Retaining Wall (180 sq ft &bull; ~223 blocks)</button>
                <button type="button" class="quick-time-btn" onclick="setPreset(50, 6)">50x6 Boundary Wall (300 sq ft &bull; ~372 blocks)</button>
                <button type="button" class="quick-time-btn" onclick="setPreset(40, 8)">40x8 Basement Stem Wall (320 sq ft &bull; ~396 blocks)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #475569; margin-right: 6px;"></i> Block Wall Estimating Table (8x8x16 CMU with 10% Safety Buffer)
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Material requirements for standard 8x8x16 concrete masonry unit walls:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Wall Surface Area</th>
                        <th>Blocks (8x8x16)</th>
                        <th>80 lb Mortar Bags</th>
                        <th>#4 Rebar (32" OC)</th>
                        <th>Core Fill Grout</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>50 sq ft (e.g. 10' &times; 5')</td><td>62 Blocks</td><td>2 Bags</td><td>4 Bars</td><td>0.21 yd³</td></tr>
                    <tr><td>100 sq ft (e.g. 20' &times; 5')</td><td>124 Blocks</td><td>4 Bags</td><td>8 Bars</td><td>0.41 yd³</td></tr>
                    <tr><td>200 sq ft (e.g. 25' &times; 8')</td><td>248 Blocks</td><td>8 Bags</td><td>10 Bars</td><td>0.82 yd³</td></tr>
                    <tr><td>300 sq ft (e.g. 50' &times; 6')</td><td>372 Blocks</td><td>12 Bags</td><td>19 Bars</td><td>1.24 yd³</td></tr>
                    <tr><td>500 sq ft (e.g. 50' &times; 10')</td><td>619 Blocks</td><td>19 Bags</td><td>19 Bars</td><td>2.06 yd³</td></tr>
                    <tr><td>1,000 sq ft</td><td>1,238 Blocks</td><td>38 Bags</td><td>38 Bars</td><td>4.12 yd³</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentWallMode = 'retaining';

function setWallType(mode) {
    currentWallMode = mode;
    ['retaining', 'foundation', 'fence'].forEach(m => {
        const tab = document.getElementById('tab' + m.charAt(0).toUpperCase() + m.slice(1));
        if (tab) tab.classList.toggle('active', m === mode);
    });

    if (mode === 'retaining') {
        document.getElementById('rebarSpacing').value = "32";
        document.getElementById('groutCores').value = "rebarCores";
    } else if (mode === 'foundation') {
        document.getElementById('rebarSpacing').value = "16";
        document.getElementById('groutCores').value = "solid";
    } else if (mode === 'fence') {
        document.getElementById('rebarSpacing').value = "48";
        document.getElementById('groutCores').value = "rebarCores";
    }

    calculate();
}

function calculate() {
    const l = parseFloat(document.getElementById('wallLength').value) || 0;
    const h = parseFloat(document.getElementById('wallHeight').value) || 0;
    const bSize = document.getElementById('blockSize').value;
    const rebarSpc = document.getElementById('rebarSpacing').value;
    const groutMode = document.getElementById('groutCores').value;
    const wastePct = (parseFloat(document.getElementById('wasteBuffer').value) || 0) / 100;
    const bPrice = parseFloat(document.getElementById('priceBlock').value) || 0;
    const mPrice = parseFloat(document.getElementById('priceMortar').value) || 0;

    const netWallArea = l * h;

    let blockThickInches = 8;
    if (bSize === '6x8x16') blockThickInches = 6;
    else if (bSize === '12x8x16') blockThickInches = 12;
    else if (bSize === '4x8x16') blockThickInches = 4;

    // 1.125 blocks per sq ft of wall
    const totalBlocks = Math.ceil(netWallArea * 1.125 * (1 + wastePct));
    const mortarBags = Math.ceil(totalBlocks / 32);

    // Rebar calculations:
    let rebarCount = "--";
    let rebarCoresFraction = 0;
    if (rebarSpc !== 'none') {
        const spacingInches = parseFloat(rebarSpc);
        const verticalRuns = Math.ceil((l * 12) / spacingInches) + 1;
        // Bars needed assuming 10ft standard sticks:
        const barsPerRun = Math.ceil(h / 10);
        rebarCount = `${verticalRuns * barsPerRun} Bars`;

        // 16" spacing = 50% cores filled, 32" = 25% cores filled, 48" = 16.6%
        rebarCoresFraction = 16 / spacingInches * 0.50;
    }

    // Core Grout Calculation:
    let groutFactor = 0;
    if (groutMode === 'solid') {
        groutFactor = 0.50; // 50% void space
    } else if (groutMode === 'rebarCores') {
        groutFactor = 0.50 * rebarCoresFraction;
    }

    const grossWallCuFt = netWallArea * (blockThickInches / 12);
    const groutCuFt = grossWallCuFt * groutFactor * (1 + wastePct);
    const groutYards = groutCuFt / 27;

    const totalCost = (totalBlocks * bPrice) + (mortarBags * mPrice);

    document.getElementById('resBlocks').innerText = `${totalBlocks} Blocks`;
    document.getElementById('resSummary').innerText = `Wall Area: ${netWallArea.toFixed(1)} sq ft \u2022 ${mortarBags} Mortar Bags (80 lb) \u2022 ${rebarCount} (#4 10ft) \u2022 ${groutYards.toFixed(2)} yd³ Core Grout`;

    document.getElementById('valBlocks').innerText = `${totalBlocks} Blocks`;
    document.getElementById('valMortar').innerText = `${mortarBags} Bags`;
    document.getElementById('valRebar').innerText = rebarCount;
    document.getElementById('valGrout').innerText = `${groutYards.toFixed(2)} yd³`;

    document.getElementById('formulaText').innerHTML = `Formula: <strong>(${netWallArea.toFixed(1)} sq ft &times; 1.125) + ${(wastePct*100)}% waste = ${totalBlocks} CMU Blocks</strong>.`;
}

function setPreset(l, h) {
    document.getElementById('wallLength').value = l;
    document.getElementById('wallHeight').value = h;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_025801f4');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_025801f4');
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
