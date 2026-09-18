@extends('layouts.app', [
    'title' => 'Roof Area Calculator - Pitch Multiplier, Gable & Hip Roof Surface Estimator',
    'meta_description' => 'Calculate true 3D roof surface area (sq ft and m²), roofing squares, shingle bundles, and overhangs for Gable, Hip, Shed, and Mansard roofs.',
    'platforms' => $platforms
])

@section('content')
<style>
:root {
    --tool-sky: #0284c7;
    --tool-sky-hover: #0369a1;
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
    color: var(--tool-sky);
    background: rgba(255, 255, 255, 0.6);
}

.tool-tab-btn.active {
    background: #ffffff;
    color: var(--tool-sky);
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
    border-color: var(--tool-sky);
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
    color: var(--tool-sky);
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
        <span class="pill">Roof Area Calculator</span>
    </nav>

    <h1>Roof Area Calculator</h1>
    <p class="tool-intro">
        Calculate the true 3D surface area of any roof (Gable, Hip, Shed, Mansard) from base building dimensions, overhangs, and roof pitch multiplier.
    </p>

    <div class="tool-converter-card">
        <!-- Roof Type Tabs -->
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabGable" onclick="setRoofType('gable')">
                <i class="fas fa-house"></i> Gable Roof (Dual Slope)
            </button>
            <button class="tool-tab-btn" id="tabHip" onclick="setRoofType('hip')">
                <i class="fas fa-cubes"></i> Hip Roof (4 Slopes)
            </button>
            <button class="tool-tab-btn" id="tabShed" onclick="setRoofType('shed')">
                <i class="fas fa-arrows-split-up-and-left"></i> Shed / Monopitch
            </button>
            <button class="tool-tab-btn" id="tabDirect" onclick="setRoofType('direct')">
                <i class="fas fa-chart-area"></i> Direct Footprint (Sq Ft)
            </button>
        </div>

        <div class="tool-converter-body">
            <!-- Dimensions Input -->
            <div class="converter-grid" id="gridDimensions">
                <div class="input-group">
                    <label class="input-label" for="baseL">Building Base Length (Feet):</label>
                    <input type="number" id="baseL" class="number-input" value="40" min="1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="baseW">Building Base Width (Feet):</label>
                    <input type="number" id="baseW" class="number-input" value="30" min="1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="overhang">Eave Overhang (Inches):</label>
                    <input type="number" id="overhang" class="number-input" value="12" min="0" step="any" oninput="calculate()">
                </div>
            </div>

            <!-- Direct Footprint Input -->
            <div class="converter-grid" id="gridDirect" style="display: none;">
                <div class="input-group">
                    <label class="input-label" for="footprintArea">Ground Footprint Area (Sq Ft):</label>
                    <input type="number" id="footprintArea" class="number-input" value="1200" min="1" step="any" oninput="calculate()">
                </div>
            </div>

            <!-- Pitch & Waste -->
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" for="roofPitch">Roof Pitch (Slope X/12):</label>
                    <select id="roofPitch" class="select-input" onchange="calculate()">
                        <option value="1.003">1 / 12 (4.8&deg; &bull; Multiplier: 1.003)</option>
                        <option value="1.014">2 / 12 (9.5&deg; &bull; Multiplier: 1.014)</option>
                        <option value="1.031">3 / 12 (14.0&deg; &bull; Multiplier: 1.031)</option>
                        <option value="1.054">4 / 12 (18.4&deg; &bull; Multiplier: 1.054)</option>
                        <option value="1.083">5 / 12 (22.6&deg; &bull; Multiplier: 1.083)</option>
                        <option value="1.118" selected>6 / 12 (26.6&deg; &bull; Multiplier: 1.118)</option>
                        <option value="1.158">7 / 12 (30.3&deg; &bull; Multiplier: 1.158)</option>
                        <option value="1.202">8 / 12 (33.7&deg; &bull; Multiplier: 1.202)</option>
                        <option value="1.250">9 / 12 (36.9&deg; &bull; Multiplier: 1.250)</option>
                        <option value="1.302">10 / 12 (39.8&deg; &bull; Multiplier: 1.302)</option>
                        <option value="1.414">12 / 12 (45.0&deg; &bull; Multiplier: 1.414)</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="input-label" for="wasteMargin">Cutting / Valley Waste (%):</label>
                    <select id="wasteMargin" class="select-input" onchange="calculate()">
                        <option value="5">5% Extra (Simple Gable)</option>
                        <option value="10" selected>10% Extra (Standard Recommended)</option>
                        <option value="15">15% Extra (Hip Roof / Valleys)</option>
                        <option value="20">20% Extra (Complex Multi-Dormer Roof)</option>
                    </select>
                </div>
            </div>

            
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_529eff5c" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Roof Area
            </button>
            <button type="button" id="btnResetTool_529eff5c" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
            <div class="hero-result-card">
                <div class="hero-result-title">Total 3D Roof Surface Area</div>
                <div class="hero-result-value" id="resPrimaryArea">1,502.6 Sq Ft</div>
                <div class="hero-result-sub" id="resSummary">Roofing Squares: 15.0 Squares &bull; Shingle Bundles: 46 Bundles &bull; Metric: 139.6 m²</div>
            </div>

            <!-- Multi-Metric Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini">
                    <div class="r-label">Roofing Squares</div>
                    <div class="r-val" id="valSquares" style="color: var(--tool-sky);">15.0 Sqs</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Shingle Bundles</div>
                    <div class="r-val" id="valBundles">46 Bundles</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Square Meters</div>
                    <div class="r-val" id="valSqM">139.6 m²</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Flat Footprint</div>
                    <div class="r-val" id="valFootprint">1,344 sq ft</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="font-size: 16px;"></i>
                <span id="formulaText">Area Formula: <strong>(Base 40' &times; 30' + 12" eave overhang) = 1,344 sq ft &times; 1.118 (6:12 pitch) &times; 1.10 waste = 1,503 sq ft</strong>.</span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Common Homes:</span>
                <button type="button" class="quick-time-btn" onclick="setPresetDim(24, 24, 12, 1.118)">24x24 Garage (576 sq ft &bull; ~7.5 Sqs)</button>
                <button type="button" class="quick-time-btn" onclick="setPresetDim(40, 30, 12, 1.118)">40x30 Ranch Home (1,200 sq ft &bull; ~15 Sqs)</button>
                <button type="button" class="quick-time-btn" onclick="setPresetDim(50, 35, 18, 1.202)">50x35 2-Story Colonial (1,750 sq ft &bull; ~25 Sqs)</button>
                <button type="button" class="quick-time-btn" onclick="setPresetDim(60, 40, 18, 1.158)">60x40 Luxury Villa (2,400 sq ft &bull; ~33 Sqs)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: var(--tool-sky); margin-right: 6px;"></i> Roof Footprint vs. Pitch Surface Area Multiplier
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">True roof area per 1,000 sq ft flat footprint at varying roof pitches:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Roof Pitch</th>
                        <th>Pitch Multiplier</th>
                        <th>True Area (per 1,000 sq ft base)</th>
                        <th>Roofing Squares</th>
                        <th>Bundles (3/Square)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>3 / 12 (14.0&deg;)</td><td>1.031</td><td>1,031 sq ft</td><td>10.3 Squares</td><td>31 Bundles</td></tr>
                    <tr><td>4 / 12 (18.4&deg;)</td><td>1.054</td><td>1,054 sq ft</td><td>10.5 Squares</td><td>32 Bundles</td></tr>
                    <tr><td>5 / 12 (22.6&deg;)</td><td>1.083</td><td>1,083 sq ft</td><td>10.8 Squares</td><td>33 Bundles</td></tr>
                    <tr><td>6 / 12 (26.6&deg;)</td><td>1.118</td><td>1,118 sq ft</td><td>11.2 Squares</td><td>34 Bundles</td></tr>
                    <tr><td>8 / 12 (33.7&deg;)</td><td>1.202</td><td>1,202 sq ft</td><td>12.0 Squares</td><td>36 Bundles</td></tr>
                    <tr><td>10 / 12 (39.8&deg;)</td><td>1.302</td><td>1,302 sq ft</td><td>13.0 Squares</td><td>39 Bundles</td></tr>
                    <tr><td>12 / 12 (45.0&deg;)</td><td>1.414</td><td>1,414 sq ft</td><td>14.1 Squares</td><td>43 Bundles</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentRoofStyle = 'gable';

function setRoofType(type) {
    currentRoofStyle = type;
    ['gable', 'hip', 'shed', 'direct'].forEach(t => {
        const tab = document.getElementById('tab' + t.charAt(0).toUpperCase() + t.slice(1));
        if (tab) tab.classList.toggle('active', t === type);
    });

    const gridDims = document.getElementById('gridDimensions');
    const gridDirect = document.getElementById('gridDirect');

    if (type === 'direct') {
        gridDims.style.display = 'none';
        gridDirect.style.display = 'grid';
    } else {
        gridDims.style.display = 'grid';
        gridDirect.style.display = 'none';
    }

    if (type === 'hip') {
        document.getElementById('wasteMargin').value = "15"; // Hips have more cut waste
    } else {
        document.getElementById('wasteMargin').value = "10";
    }

    calculate();
}

function calculate() {
    let grossFootprint = 0;

    if (currentRoofStyle === 'direct') {
        grossFootprint = parseFloat(document.getElementById('footprintArea').value) || 0;
    } else {
        const l = parseFloat(document.getElementById('baseL').value) || 0;
        const w = parseFloat(document.getElementById('baseW').value) || 0;
        const overhangInches = parseFloat(document.getElementById('overhang').value) || 0;
        const overhangFeet = overhangInches / 12;

        const totalL = l + (2 * overhangFeet);
        const totalW = w + (2 * overhangFeet);
        grossFootprint = totalL * totalW;
    }

    const multiplier = parseFloat(document.getElementById('roofPitch').value) || 1.118;
    const wastePct = (parseFloat(document.getElementById('wasteMargin').value) || 0) / 100;

    const trueRoofArea = grossFootprint * multiplier * (1 + wastePct);
    const squares = trueRoofArea / 100;
    const bundles = Math.ceil(squares * 3);
    const sqMeters = trueRoofArea * 0.092903;

    document.getElementById('resPrimaryArea').innerText = `${trueRoofArea.toFixed(1)} Sq Ft`;
    document.getElementById('resSummary').innerText = `Roofing Squares: ${squares.toFixed(1)} Squares \u2022 Shingle Bundles: ${bundles} Bundles \u2022 Metric: ${sqMeters.toFixed(1)} m²`;

    document.getElementById('valSquares').innerText = `${squares.toFixed(1)} Sqs`;
    document.getElementById('valBundles').innerText = `${bundles} Bundles`;
    document.getElementById('valSqM').innerText = `${sqMeters.toFixed(1)} m²`;
    document.getElementById('valFootprint').innerText = `${Math.round(grossFootprint).toLocaleString()} sq ft`;

    document.getElementById('formulaText').innerHTML = `Formula: <strong>(${Math.round(grossFootprint)} sq ft footprint &times; ${multiplier} pitch multiplier) + ${(wastePct * 100)}% waste = ${trueRoofArea.toFixed(1)} sq ft</strong>.`;
}

function setPresetDim(l, w, o, p) {
    setRoofType('gable');
    document.getElementById('baseL').value = l;
    document.getElementById('baseW').value = w;
    document.getElementById('overhang').value = o;
    document.getElementById('roofPitch').value = p;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_529eff5c');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_529eff5c');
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
