@extends('layouts.app', [
    'title' => 'Block Calculator - Concrete CMU Block, Mortar & Core Grout Estimator',
    'meta_description' => 'Calculate concrete blocks (CMU cinder blocks), mortar bags, and core fill concrete grout for retaining walls, foundations, and garages.',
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
        <span class="pill">Block Calculator</span>
    </nav>

    <h1>Block Calculator</h1>
    <p class="tool-intro">
        Calculate the exact number of concrete blocks (CMU cinder blocks), mortar bags, and core fill concrete grout required for masonry walls and foundations.
    </p>

    <div class="tool-converter-card">
        <!-- Input Form Structure -->
        <div class="tool-converter-body">
            <!-- Wall Dimensions -->
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" for="wallLen">Total Wall Length (Feet):</label>
                    <input type="number" id="wallLen" class="number-input" value="30" min="0.1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="wallHt">Total Wall Height (Feet):</label>
                    <input type="number" id="wallHt" class="number-input" value="8" min="0.1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="blockSize">CMU Block Dimensions:</label>
                    <select id="blockSize" class="select-input" onchange="calculate()">
                        <option value="8x8x16" selected>Standard 8" x 8" x 16" (Actual 7⅝" x 7⅝" x 15⅝")</option>
                        <option value="6x8x16">Standard 6" x 8" x 16" (Partition Block)</option>
                        <option value="4x8x16">Standard 4" x 8" x 16" (Veneer / Half Block)</option>
                        <option value="12x8x16">Standard 12" x 8" x 16" (Heavy Retaining Wall)</option>
                        <option value="metric400">UK/Metric 440mm x 215mm x 100mm</option>
                    </select>
                </div>
            </div>

            <!-- Openings & Core Grout Filling -->
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" for="openingsArea">Doors &amp; Windows Area (Sq Ft):</label>
                    <input type="number" id="openingsArea" class="number-input" value="0" min="0" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="groutFill">Core Grouting (Concrete Core Fill):</label>
                    <select id="groutFill" class="select-input" onchange="calculate()">
                        <option value="none">None / Hollow Unfilled</option>
                        <option value="solid" selected>Solid Fill (100% Core Grouting)</option>
                        <option value="half">Partial Fill (Every 2nd Core / 50%)</option>
                        <option value="third">Bond Beams &amp; Rebar (Every 3rd Core / 33%)</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="input-label" for="wastePct">Safety / Cutting Margin (%):</label>
                    <select id="wastePct" class="select-input" onchange="calculate()">
                        <option value="0">0% (Exact Count)</option>
                        <option value="5">5% Extra</option>
                        <option value="10" selected>10% Extra (Standard Recommended)</option>
                        <option value="15">15% Extra (Complex Cuts &amp; Corners)</option>
                    </select>
                </div>
            </div>

            <!-- Unit Pricing (Optional) -->
            <div class="converter-grid" style="grid-template-columns: 1fr 1fr;">
                <div class="input-group">
                    <label class="input-label" for="blockPrice">Price per CMU Block ($):</label>
                    <input type="number" id="blockPrice" class="number-input" value="2.65" min="0" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="mortarBagPrice">Price per 80 lb Mortar Bag ($):</label>
                    <input type="number" id="mortarBagPrice" class="number-input" value="9.50" min="0" step="any" oninput="calculate()">
                </div>
            </div>

            
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_91b6293a" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Block
            </button>
            <button type="button" id="btnResetTool_91b6293a" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
            <div class="hero-result-card">
                <div class="hero-result-title">Total Concrete Blocks Required</div>
                <div class="hero-result-value" id="resTotalBlocks">297 Blocks</div>
                <div class="hero-result-sub" id="resSummary">Wall Surface: 240 sq ft &bull; 9 Mortar Bags (80 lb) &bull; Core Grout: 1.98 cu yd &bull; Est. Materials Cost: $872.55</div>
            </div>

            <!-- Multi-Metric Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini">
                    <div class="r-label">CMU Blocks</div>
                    <div class="r-val" id="valBlocks" style="color: #0284c7;">297 Blocks</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">80 lb Mortar Bags</div>
                    <div class="r-val" id="valMortar">9 Bags</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Core Fill Grout</div>
                    <div class="r-val" id="valGrout">1.98 yd³</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Est. Total Cost</div>
                    <div class="r-val" id="valCost">$872.55</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="font-size: 16px;"></i>
                <span id="formulaText">Standard CMU Rule: <strong>1.125 Blocks per Sq Ft</strong> of wall surface area + 10% cutting margin.</span>
            </div>

            <!-- Quick Wall Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Common Jobs:</span>
                <button type="button" class="quick-time-btn" onclick="setWallPreset(20, 4)">20x4 Garden Retaining Wall (80 sq ft &bull; ~99 blocks)</button>
                <button type="button" class="quick-time-btn" onclick="setWallPreset(40, 4)">40x4 Landscape Wall (160 sq ft &bull; ~198 blocks)</button>
                <button type="button" class="quick-time-btn" onclick="setWallPreset(24, 8)">24x8 Garage Wall (192 sq ft &bull; ~238 blocks)</button>
                <button type="button" class="quick-time-btn" onclick="setWallPreset(50, 8)">50x8 Foundation Wall (400 sq ft &bull; ~495 blocks)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #475569; margin-right: 6px;"></i> Concrete Masonry Unit (CMU) Wall Area &amp; Mortar Guide
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Estimation chart based on standard 8x8x16 CMU block dimensions with 10% safety buffer:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Wall Area (Sq Ft)</th>
                        <th>Blocks (8x8x16)</th>
                        <th>80 lb Mortar Bags</th>
                        <th>Core Grout (100% Fill)</th>
                        <th>Typical Application</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>50 sq ft</td><td>62 Blocks</td><td>2 Bags</td><td>0.41 yd³</td><td>Short planter or fire pit enclosure</td></tr>
                    <tr><td>100 sq ft</td><td>124 Blocks</td><td>4 Bags</td><td>0.82 yd³</td><td>Property line retaining wall</td></tr>
                    <tr><td>200 sq ft</td><td>248 Blocks</td><td>7 Bags</td><td>1.65 yd³</td><td>Workshop / single shed wall</td></tr>
                    <tr><td>300 sq ft</td><td>372 Blocks</td><td>11 Bags</td><td>2.47 yd³</td><td>Full single car garage side</td></tr>
                    <tr><td>500 sq ft</td><td>619 Blocks</td><td>18 Bags</td><td>4.12 yd³</td><td>Residential basement foundation</td></tr>
                    <tr><td>1,000 sq ft</td><td>1,238 Blocks</td><td>35 Bags</td><td>8.23 yd³</td><td>Commercial warehouse building perimeter</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function calculate() {
    const l = parseFloat(document.getElementById('wallLen').value) || 0;
    const h = parseFloat(document.getElementById('wallHt').value) || 0;
    const openings = parseFloat(document.getElementById('openingsArea').value) || 0;
    const bSize = document.getElementById('blockSize').value;
    const groutMode = document.getElementById('groutFill').value;
    const wastePct = (parseFloat(document.getElementById('wastePct').value) || 0) / 100;
    const bPrice = parseFloat(document.getElementById('blockPrice').value) || 0;
    const mPrice = parseFloat(document.getElementById('mortarBagPrice').value) || 0;

    const netWallArea = Math.max(0, (l * h) - openings);

    // Standard 8x8x16 block has face dimensions: 8" high x 16" long (including 3/8" joint)
    // Face area = (8/12) * (16/12) = 0.8888 sq ft
    // Blocks per sq ft = 1 / 0.8888 = 1.125 blocks/sq ft
    let blocksPerSqFt = 1.125;
    let blockThickInches = 8;

    if (bSize === '6x8x16') {
        blocksPerSqFt = 1.125;
        blockThickInches = 6;
    } else if (bSize === '4x8x16') {
        blocksPerSqFt = 1.125;
        blockThickInches = 4;
    } else if (bSize === '12x8x16') {
        blocksPerSqFt = 1.125;
        blockThickInches = 12;
    } else if (bSize === 'metric400') {
        // 440mm x 215mm plus 10mm joint = 450mm x 225mm = 0.45m * 0.225m = 0.10125 m2 = 1.089 sq ft
        blocksPerSqFt = 0.918;
        blockThickInches = 4;
    }

    const totalBlocks = Math.ceil(netWallArea * blocksPerSqFt * (1 + wastePct));

    // Mortar estimation: 1 bag of 80 lb mortar lays approximately 30-35 CMU blocks
    const mortarBags = Math.ceil(totalBlocks / 33);

    // Core fill grout:
    // 8x8x16 block void volume ≈ 50% of nominal gross block volume
    // Gross volume = NetArea * (ThickInches / 12)
    let groutFactor = 0;
    if (groutMode === 'solid') groutFactor = 0.50;
    else if (groutMode === 'half') groutFactor = 0.25;
    else if (groutMode === 'third') groutFactor = 0.165;

    const grossWallCuFt = netWallArea * (blockThickInches / 12);
    const groutCuFt = grossWallCuFt * groutFactor * (1 + wastePct);
    const groutYards = groutCuFt / 27;

    const totalCost = (totalBlocks * bPrice) + (mortarBags * mPrice);

    document.getElementById('resTotalBlocks').innerText = `${totalBlocks} Blocks`;
    document.getElementById('resSummary').innerText = `Wall Surface: ${netWallArea.toFixed(1)} sq ft \u2022 ${mortarBags} Mortar Bags (80 lb) \u2022 Core Grout: ${groutYards.toFixed(2)} yd³ \u2022 Est. Materials Cost: $${totalCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

    document.getElementById('valBlocks').innerText = `${totalBlocks} Blocks`;
    document.getElementById('valMortar').innerText = `${mortarBags} Bags`;
    document.getElementById('valGrout').innerText = `${groutYards.toFixed(2)} yd³`;
    document.getElementById('valCost').innerText = `$${totalCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

    document.getElementById('formulaText').innerHTML = `Formula: <strong>(${netWallArea.toFixed(1)} sq ft &times; ${blocksPerSqFt.toFixed(3)}) + ${(wastePct*100)}% waste = ${totalBlocks} Blocks</strong>.`;
}

function setWallPreset(l, h) {
    document.getElementById('wallLen').value = l;
    document.getElementById('wallHt').value = h;
    document.getElementById('openingsArea').value = 0;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_91b6293a');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_91b6293a');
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
