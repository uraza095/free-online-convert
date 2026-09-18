@extends('layouts.app', [
    'title' => 'Tile Adhesive Calculator - Thinset Mortar Bags & Coverage Estimator',
    'meta_description' => 'Calculate thinset tile adhesive bags (50 lb, 20 kg, 25 kg), trowel notch size coverage, and cost for floor, wall, large format, and mosaic tiling.',
    'platforms' => $platforms
])

@section('content')
<style>
:root {
    --tool-blue: #0284c7;
    --tool-blue-hover: #0369a1;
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
    color: var(--tool-blue);
    background: rgba(255, 255, 255, 0.6);
}

.tool-tab-btn.active {
    background: #ffffff;
    color: var(--tool-blue);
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
    border-color: var(--tool-blue);
    box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.12);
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
    background: #f0f9ff;
    border: 1px solid #e0f2fe;
    border-radius: 10px;
    padding: 12px 16px;
    font-size: 13px;
    color: #0369a1;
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
    background: #e0f2fe;
    color: var(--tool-blue);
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
        <span class="pill">Tile Adhesive Calculator</span>
    </nav>

    <h1>Tile Adhesive Calculator</h1>
    <p class="tool-intro">
        Calculate the exact number of thinset mortar / tile adhesive bags (50 lb, 20 kg, 25 kg) needed based on room dimensions, tile size, and trowel notch profile.
    </p>

    <div class="tool-converter-card">
        <!-- Input Scope Tabs -->
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabRoomDim" onclick="setMode('dim')">
                <i class="fas fa-ruler-combined"></i> By Room Dimensions (L &times; W)
            </button>
            <button class="tool-tab-btn" id="tabDirectArea" onclick="setMode('area')">
                <i class="fas fa-chart-area"></i> By Total Area (Sq Ft / m²)
            </button>
        </div>

        <div class="tool-converter-body">
            <!-- Mode 1: Dimensions Input -->
            <div class="converter-grid" id="gridDim">
                <div class="input-group">
                    <label class="input-label" for="roomLength">Area Length (Feet):</label>
                    <input type="number" id="roomLength" class="number-input" value="20" min="0.1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="roomWidth">Area Width (Feet):</label>
                    <input type="number" id="roomWidth" class="number-input" value="12" min="0.1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="deductArea">Deductions (Islands/Tubs - Sq Ft):</label>
                    <input type="number" id="deductArea" class="number-input" value="0" min="0" step="any" oninput="calculate()">
                </div>
            </div>

            <!-- Mode 2: Direct Area Input -->
            <div class="converter-grid" id="gridArea" style="display: none;">
                <div class="input-group">
                    <label class="input-label" for="directAreaSqFt">Total Tiling Surface Area (Sq Ft):</label>
                    <input type="number" id="directAreaSqFt" class="number-input" value="240" min="1" step="any" oninput="calculate()">
                </div>
            </div>

            <!-- Trowel Notch & Tile Profile -->
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" for="trowelSize">Trowel Notch Size / Tile Type:</label>
                    <select id="trowelSize" class="select-input" onchange="calculate()">
                        <option value="50" selected>¼" × ⅜" Square Notch (12"×12" to 16"×16" Tiles &bull; ~50 sq ft/bag)</option>
                        <option value="40">½" × ½" Square Notch (Large Format 12"×24"+ &bull; ~40 sq ft/bag)</option>
                        <option value="70">¼" × ¼" Square Notch (Small Tiles 4" to 8" &bull; ~70 sq ft/bag)</option>
                        <option value="90">3/16" V-Notch (Mosaics / Wall Tiles &bull; ~90 sq ft/bag)</option>
                        <option value="30">¾" Rounded / Euro Notch (Gauged Stone / Heavy Tile &bull; ~30 sq ft/bag)</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="input-label" for="backButter">Back-Butter Tile (Double Coverage):</label>
                    <select id="backButter" class="select-input" onchange="calculate()">
                        <option value="no" selected>No (Standard Substrate Troweling)</option>
                        <option value="yes">Yes (Recommended for 12x24"+ Large Format &bull; +20% adhesive)</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="input-label" for="bagSizeChoice">Adhesive Bag Packaging Size:</label>
                    <select id="bagSizeChoice" class="select-input" onchange="calculate()">
                        <option value="50lb" selected>50 lb (22.7 kg) Standard US Thinset Bag</option>
                        <option value="20kg">20 kg Bag (Standard International/UK)</option>
                        <option value="25kg">25 kg Bag (Heavy Duty Packaging)</option>
                    </select>
                </div>
            </div>

            <!-- Pricing & Safety Margin -->
            <div class="converter-grid" style="grid-template-columns: 1fr 1fr;">
                <div class="input-group">
                    <label class="input-label" for="pricePerBag">Price per Bag ($):</label>
                    <input type="number" id="pricePerBag" class="number-input" value="19.50" min="0" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="wasteBuffer">Waste / Substrate Irregularity Margin (%):</label>
                    <select id="wasteBuffer" class="select-input" onchange="calculate()">
                        <option value="5">5% Extra (Smooth Concrete Subfloor)</option>
                        <option value="10" selected>10% Extra (Standard Recommended)</option>
                        <option value="15">15% Extra (Uneven Cement Board / Plywood)</option>
                    </select>
                </div>
            </div>

            
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_efb94e04" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Tile Adhesive
            </button>
            <button type="button" id="btnResetTool_efb94e04" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
            <div class="hero-result-card">
                <div class="hero-result-title">Total Tile Adhesive Required</div>
                <div class="hero-result-value" id="resPrimaryBags">6 Bags (50 lb)</div>
                <div class="hero-result-sub" id="resSummary">Total Tiling Area: 240 sq ft &bull; Total Adhesive Mass: 300 lbs (136 kg) &bull; Est. Cost: $117.00</div>
            </div>

            <!-- Multi-Metric Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini">
                    <div class="r-label">50 lb Bags (US)</div>
                    <div class="r-val" id="val50lb" style="color: var(--tool-blue);">6 Bags</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">20 kg Bags</div>
                    <div class="r-val" id="val20kg">7 Bags</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">25 kg Bags</div>
                    <div class="r-val" id="val25kg">6 Bags</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Estimated Cost</div>
                    <div class="r-val" id="valCost">$117.00</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="font-size: 16px;"></i>
                <span id="formulaText">Coverage Formula: <strong>240 sq ft &divide; 50 sq ft/bag + 10% safety margin = 6 Bags (50 lb)</strong>.</span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Common Projects:</span>
                <button type="button" class="quick-time-btn" onclick="setPreset(6, 6, 0)">Small Bathroom (36 sq ft &bull; ~1 bag 50lb)</button>
                <button type="button" class="quick-time-btn" onclick="setPreset(10, 10, 0)">Kitchen Floor (100 sq ft &bull; ~3 bags 50lb)</button>
                <button type="button" class="quick-time-btn" onclick="setPreset(20, 12, 0)">Living Room Floor (240 sq ft &bull; ~6 bags 50lb)</button>
                <button type="button" class="quick-time-btn" onclick="setPreset(25, 20, 0)">Large Master Suite (500 sq ft &bull; ~11 bags 50lb)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: var(--tool-blue); margin-right: 6px;"></i> Trowel Notch Size vs. Thinset Bag Coverage Guide
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Standard coverage per 50 lb (22.7 kg) bag of modified thinset mortar:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Trowel Notch Size</th>
                        <th>Recommended Tile Format</th>
                        <th>Coverage (50 lb Bag)</th>
                        <th>Coverage (20 kg Bag)</th>
                        <th>Application</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>3/16" V-Notch</td><td>Glass Mosaics &amp; Small Glazed Wall Tile</td><td>85 - 95 sq ft</td><td>75 - 85 sq ft</td><td>Kitchen backsplashes, shower walls</td></tr>
                    <tr><td>¼" &times; ¼" Square Notch</td><td>4" &times; 4" up to 8" &times; 8" Ceramic Tiles</td><td>65 - 75 sq ft</td><td>55 - 65 sq ft</td><td>Standard bathroom floor &amp; wall</td></tr>
                    <tr><td>¼" &times; ⅜" Square Notch</td><td>12" &times; 12" to 16" &times; 16" Floor Tiles</td><td>45 - 55 sq ft</td><td>40 - 50 sq ft</td><td>Standard residential tile floors</td></tr>
                    <tr><td>½" &times; ½" Square Notch</td><td>12" &times; 24" and Larger Porcelain Planks</td><td>35 - 45 sq ft</td><td>30 - 40 sq ft</td><td>Large format tile (LFT) &amp; stone</td></tr>
                    <tr><td>¾" Round / Euro Notch</td><td>Gauged Natural Stone &amp; Quarry Tiles</td><td>25 - 35 sq ft</td><td>22 - 30 sq ft</td><td>Uneven stone floors &amp; exterior patios</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentMode = 'dim';

function setMode(mode) {
    currentMode = mode;
    ['dim', 'area'].forEach(m => {
        const tab = document.getElementById(m === 'dim' ? 'tabRoomDim' : 'tabDirectArea');
        const grid = document.getElementById(m === 'dim' ? 'gridDim' : 'gridArea');
        if (tab) tab.classList.toggle('active', m === mode);
        if (grid) grid.style.display = m === mode ? 'grid' : 'none';
    });
    calculate();
}

function calculate() {
    let netAreaSqFt = 0;

    if (currentMode === 'dim') {
        const l = parseFloat(document.getElementById('roomLength').value) || 0;
        const w = parseFloat(document.getElementById('roomWidth').value) || 0;
        const deduct = parseFloat(document.getElementById('deductArea').value) || 0;
        netAreaSqFt = Math.max(0, (l * w) - deduct);
    } else {
        netAreaSqFt = parseFloat(document.getElementById('directAreaSqFt').value) || 0;
    }

    const baseSqFtPer50lb = parseFloat(document.getElementById('trowelSize').value) || 50;
    const isBackButter = document.getElementById('backButter').value === 'yes';
    const wastePct = (parseFloat(document.getElementById('wasteBuffer').value) || 0) / 100;
    const bagChoice = document.getElementById('bagSizeChoice').value;
    const unitPrice = parseFloat(document.getElementById('pricePerBag').value) || 0;

    // Back-buttering adds ~20% more adhesive requirement
    const backButterMultiplier = isBackButter ? 1.20 : 1.0;

    // Effective coverage per 50 lb bag adjusted for back buttering
    const effectiveSqFtPer50lb = baseSqFtPer50lb / backButterMultiplier;

    // 50 lb bags needed
    const raw50lbBags = (netAreaSqFt / effectiveSqFtPer50lb) * (1 + wastePct);
    const total50lbBags = Math.ceil(raw50lbBags);

    // 20 kg bag (44.1 lbs) = (50 / 44.0925) * bags
    const total20kgBags = Math.ceil(raw50lbBags * (50 / 44.0925));
    // 25 kg bag (55.1 lbs) = (50 / 55.1156) * bags
    const total25kgBags = Math.ceil(raw50lbBags * (50 / 55.1156));

    let selectedBags = total50lbBags;
    let selectedLabel = "50 lb Bags";
    if (bagChoice === '20kg') { selectedBags = total20kgBags; selectedLabel = "20 kg Bags"; }
    else if (bagChoice === '25kg') { selectedBags = total25kgBags; selectedLabel = "25 kg Bags"; }

    const totalCost = selectedBags * unitPrice;
    const totalWeightLbs = total50lbBags * 50;
    const totalWeightKg = Math.round(totalWeightLbs * 0.453592);

    document.getElementById('resPrimaryBags').innerText = `${selectedBags} Bags (${selectedLabel})`;
    document.getElementById('resSummary').innerText = `Total Tiling Area: ${netAreaSqFt.toFixed(1)} sq ft \u2022 Total Adhesive Mass: ${totalWeightLbs} lbs (${totalWeightKg} kg) \u2022 Est. Cost: $${totalCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

    document.getElementById('val50lb').innerText = `${total50lbBags} Bags`;
    document.getElementById('val20kg').innerText = `${total20kgBags} Bags`;
    document.getElementById('val25kg').innerText = `${total25kgBags} Bags`;
    document.getElementById('valCost').innerText = `$${totalCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

    document.getElementById('formulaText').innerHTML = `Formula: <strong>(${netAreaSqFt.toFixed(1)} sq ft &divide; ${baseSqFtPer50lb} sq ft/bag) &times; ${backButterMultiplier} back-butter + ${(wastePct*100)}% waste = ${selectedBags} ${selectedLabel}</strong>.`;
}

function setPreset(l, w, d) {
    setMode('dim');
    document.getElementById('roomLength').value = l;
    document.getElementById('roomWidth').value = w;
    document.getElementById('deductArea').value = d;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_efb94e04');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_efb94e04');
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
