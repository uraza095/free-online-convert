@extends('layouts.app', [
    'title' => 'Roof Shingle Calculator - Bundles, Squares, Nails & Underlayment',
    'meta_description' => 'Calculate asphalt shingle bundles (Architectural, 3-Tab, Luxury), roofing squares, starter strip bundles, ridge caps, nails, and underlayment rolls.',
    'platforms' => $platforms
])

@section('content')
<style>
:root {
    --tool-slate: #0f172a;
    --tool-slate-hover: #1e293b;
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
    border-color: #0f172a;
    box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.12);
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
        <span class="pill">Roof Shingle Calculator</span>
    </nav>

    <h1>Roof Shingle Calculator</h1>
    <p class="tool-intro">
        Calculate the exact number of asphalt shingle bundles, roofing squares, starter strips, hip &amp; ridge caps, nails, and synthetic underlayment rolls.
    </p>

    <div class="tool-converter-card">
        <!-- Input Method Tabs -->
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabFootprint" onclick="setShingleMode('footprint')">
                <i class="fas fa-ruler-combined"></i> Ground Footprint &amp; Pitch
            </button>
            <button class="tool-tab-btn" id="tabSquares" onclick="setShingleMode('squares')">
                <i class="fas fa-layer-group"></i> Total Roofing Squares / Sq Ft
            </button>
        </div>

        <div class="tool-converter-body">
            <!-- Mode 1: Footprint & Pitch -->
            <div class="converter-grid" id="gridFootprint">
                <div class="input-group">
                    <label class="input-label" for="footprintArea">House Ground Area (Sq Ft):</label>
                    <input type="number" id="footprintArea" class="number-input" value="1500" min="1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="roofPitch">Roof Pitch (Slope X/12):</label>
                    <select id="roofPitch" class="select-input" onchange="calculate()">
                        <option value="1.054">4 / 12 (18.4&deg; &bull; Low Pitch)</option>
                        <option value="1.083">5 / 12 (22.6&deg; &bull; Common Ranch)</option>
                        <option value="1.118" selected>6 / 12 (26.6&deg; &bull; Standard Gable)</option>
                        <option value="1.158">7 / 12 (30.3&deg; &bull; Moderate Pitch)</option>
                        <option value="1.202">8 / 12 (33.7&deg; &bull; Traditional Colonial)</option>
                        <option value="1.302">10 / 12 (39.8&deg; &bull; Steep Slope)</option>
                        <option value="1.414">12 / 12 (45.0&deg; &bull; Victorian / Tudor)</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="input-label" for="overhangBuffer">Eave Overhang Extra (%):</label>
                    <select id="overhangBuffer" class="select-input" onchange="calculate()">
                        <option value="1.08" selected>8% - 10% Extra (Standard 12" Eave)</option>
                        <option value="1.15">15% Extra (Wide 18"-24" Overhangs)</option>
                        <option value="1.00">0% (Exact Ground Dimension)</option>
                    </select>
                </div>
            </div>

            <!-- Mode 2: Direct Squares Input -->
            <div class="converter-grid" id="gridSquares" style="display: none;">
                <div class="input-group">
                    <label class="input-label" for="directSquares">Total Roofing Squares:</label>
                    <input type="number" id="directSquares" class="number-input" value="20" min="0.1" step="any" oninput="calculate()">
                </div>
            </div>

            <!-- Shingle Style & Waste -->
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" for="shingleType">Shingle Type &amp; Packaging:</label>
                    <select id="shingleType" class="select-input" onchange="calculate()">
                        <option value="3" selected>Architectural / Laminate Shingles (3 Bundles / Square)</option>
                        <option value="3_tab">Traditional 3-Tab Shingles (3 Bundles / Square)</option>
                        <option value="4">Heavy Duty / Luxury Shingles (4 Bundles / Square)</option>
                        <option value="5">Premium Designer Slate/Shake (5 Bundles / Square)</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="input-label" for="wasteMargin">Cutting / Valley Waste (%):</label>
                    <select id="wasteMargin" class="select-input" onchange="calculate()">
                        <option value="10" selected>10% Extra (Standard Gable Roof)</option>
                        <option value="15">15% Extra (Hip Roof with Valleys)</option>
                        <option value="20">20% Extra (Complex Multi-Gable / Dormers)</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="input-label" for="bundlePrice">Price per Shingle Bundle ($):</label>
                    <input type="number" id="bundlePrice" class="number-input" value="36.00" min="0" step="any" oninput="calculate()">
                </div>
            </div>

            
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_98221391" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Roof Shingle
            </button>
            <button type="button" id="btnResetTool_98221391" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
            <div class="hero-result-card">
                <div class="hero-result-title">Total Shingle Bundles Required</div>
                <div class="hero-result-value" id="resPrimaryBundles">60 Bundles</div>
                <div class="hero-result-sub" id="resSummary">Total Surface: 2,008 sq ft (20.1 Squares) &bull; 2 Rolls Underlayment (10 sq) &bull; 50 lbs Nails &bull; Est: $2,160.00</div>
            </div>

            <!-- Multi-Metric Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini">
                    <div class="r-label">Shingle Bundles</div>
                    <div class="r-val" id="valBundles" style="color: #0284c7;">60 Bundles</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Roofing Squares</div>
                    <div class="r-val" id="valSquares">20.1 Squares</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Underlayment (10 Sq)</div>
                    <div class="r-val" id="valUnderlay">2 Rolls</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Roofing Nails (1¼")</div>
                    <div class="r-val" id="valNails">50 lbs (1 Box)</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="font-size: 16px;"></i>
                <span id="formulaText">Standard Rule: <strong>1 Roofing Square = 100 sq ft = 3 Bundles of Architectural Shingles &bull; ~320 nails per square</strong>.</span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Common Jobs:</span>
                <button type="button" class="quick-time-btn" onclick="setPresetFootprint(600, 1.118)">2-Car Garage (~600 sq ft &bull; ~24 bundles)</button>
                <button type="button" class="quick-time-btn" onclick="setPresetFootprint(1200, 1.118)">Small Ranch Home (~1,200 sq ft &bull; ~48 bundles)</button>
                <button type="button" class="quick-time-btn" onclick="setPresetFootprint(1800, 1.118)">Standard 3-Bed Home (~1,800 sq ft &bull; ~72 bundles)</button>
                <button type="button" class="quick-time-btn" onclick="setPresetFootprint(2500, 1.202)">Large 2-Story Home (~2,500 sq ft &bull; ~108 bundles)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #0f172a; margin-right: 6px;"></i> Roofing Shingle &amp; Accessory Estimation Table
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Material requirements including 10% standard waste allowance:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Roof Size (Squares / Sq Ft)</th>
                        <th>Architectural Bundles (3/Sq)</th>
                        <th>Luxury Bundles (4/Sq)</th>
                        <th>Synthetic Felt Rolls (1,000 sq ft)</th>
                        <th>Roofing Nails (lbs)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>10 Squares (1,000 sq ft)</td><td>33 Bundles</td><td>44 Bundles</td><td>1 Roll</td><td>25 lbs</td></tr>
                    <tr><td>15 Squares (1,500 sq ft)</td><td>50 Bundles</td><td>66 Bundles</td><td>2 Rolls</td><td>38 lbs</td></tr>
                    <tr><td>20 Squares (2,000 sq ft)</td><td>66 Bundles</td><td>88 Bundles</td><td>2 Rolls</td><td>50 lbs</td></tr>
                    <tr><td>25 Squares (2,500 sq ft)</td><td>83 Bundles</td><td>110 Bundles</td><td>3 Rolls</td><td>63 lbs</td></tr>
                    <tr><td>30 Squares (3,000 sq ft)</td><td>99 Bundles</td><td>132 Bundles</td><td>3 Rolls</td><td>75 lbs</td></tr>
                    <tr><td>40 Squares (4,000 sq ft)</td><td>132 Bundles</td><td>176 Bundles</td><td>4 Rolls</td><td>100 lbs</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentMode = 'footprint';

function setShingleMode(mode) {
    currentMode = mode;
    ['footprint', 'squares'].forEach(m => {
        const tab = document.getElementById(m === 'footprint' ? 'tabFootprint' : 'tabSquares');
        const grid = document.getElementById(m === 'footprint' ? 'gridFootprint' : 'gridSquares');
        if (tab) tab.classList.toggle('active', m === mode);
        if (grid) grid.style.display = m === mode ? 'grid' : 'none';
    });
    calculate();
}

function calculate() {
    let totalSquares = 0;
    let netRoofSqFt = 0;

    if (currentMode === 'footprint') {
        const fp = parseFloat(document.getElementById('footprintArea').value) || 0;
        const pitchMult = parseFloat(document.getElementById('roofPitch').value) || 1.118;
        const eaveMult = parseFloat(document.getElementById('overhangBuffer').value) || 1.08;
        netRoofSqFt = fp * pitchMult * eaveMult;
        totalSquares = netRoofSqFt / 100;
    } else {
        totalSquares = parseFloat(document.getElementById('directSquares').value) || 0;
        netRoofSqFt = totalSquares * 100;
    }

    const bundlesPerSquare = parseFloat(document.getElementById('shingleType').value) || 3;
    const wastePct = (parseFloat(document.getElementById('wasteMargin').value) || 0) / 100;
    const pricePerBundle = parseFloat(document.getElementById('bundlePrice').value) || 0;

    const grossSquares = totalSquares * (1 + wastePct);
    const totalBundles = Math.ceil(grossSquares * bundlesPerSquare);
    const underlaymentRolls = Math.ceil(grossSquares / 10) || 1; // 1 roll synthetic = 10 squares (1,000 sq ft)
    const nailLbs = Math.ceil(grossSquares * 2.5); // ~2.5 lbs nails per square (320 nails @ 4 nails/shingle)

    const totalCost = totalBundles * pricePerBundle;

    document.getElementById('resPrimaryBundles').innerText = `${totalBundles} Bundles`;
    document.getElementById('resSummary').innerText = `Total Roof: ${netRoofSqFt.toFixed(0)} sq ft (${grossSquares.toFixed(1)} Squares with ${(wastePct*100)}% waste) \u2022 ${underlaymentRolls} Felt Rolls \u2022 ${nailLbs} lbs Nails \u2022 Est: $${totalCost.toFixed(2)}`;

    document.getElementById('valBundles').innerText = `${totalBundles} Bundles`;
    document.getElementById('valSquares').innerText = `${grossSquares.toFixed(1)} Squares`;
    document.getElementById('valUnderlay').innerText = `${underlaymentRolls} Roll${underlaymentRolls > 1 ? 's' : ''}`;
    document.getElementById('valNails').innerText = `${nailLbs} lbs`;

    document.getElementById('formulaText').innerHTML = `Calculation: <strong>${grossSquares.toFixed(1)} Squares &times; ${bundlesPerSquare} bundles/square = ${totalBundles} Bundles</strong>.`;
}

function setPresetFootprint(fp, pitch) {
    setShingleMode('footprint');
    document.getElementById('footprintArea').value = fp;
    document.getElementById('roofPitch').value = pitch;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_98221391');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_98221391');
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
