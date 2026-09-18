@extends('layouts.app', [
    'title' => 'Cement Bag Calculator - Bags of Cement for Slabs, Mortar & Plaster',
    'meta_description' => 'Calculate exactly how many bags of cement (50kg, 94lb, 25kg, 40kg) you need for concrete slabs, masonry brick mortar, and plaster with cost estimation.',
    'platforms' => $platforms
])

@section('content')
<style>
:root {
    --tool-slate: #475569;
    --tool-slate-hover: #334155;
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
        <span class="pill">Cement Bag Calculator</span>
    </nav>

    <h1>Cement Bag Calculator</h1>
    <p class="tool-intro">
        Estimate the exact number of cement bags (50kg, 94lb, 25kg, 40kg) needed for concrete slabs, masonry brick mortar, plastering, and general foundation pours.
    </p>

    <div class="tool-converter-card">
        <!-- Application Tabs -->
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabConcrete" onclick="setApp('concrete')">
                <i class="fas fa-vector-square"></i> Concrete Slab / Pour
            </button>
            <button class="tool-tab-btn" id="tabMortar" onclick="setApp('mortar')">
                <i class="fas fa-cubes"></i> Brickwork Mortar
            </button>
            <button class="tool-tab-btn" id="tabPlaster" onclick="setApp('plaster')">
                <i class="fas fa-paint-roller"></i> Wall Plaster / Render
            </button>
        </div>

        <div class="tool-converter-body">
            <!-- Mode 1: Concrete Pour -->
            <div class="converter-grid" id="gridConcrete">
                <div class="input-group">
                    <label class="input-label" for="concLen">Length (Feet):</label>
                    <input type="number" id="concLen" class="number-input" value="20" min="0.1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="concWid">Width (Feet):</label>
                    <input type="number" id="concWid" class="number-input" value="10" min="0.1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="concThick">Thickness (Inches):</label>
                    <input type="number" id="concThick" class="number-input" value="4" min="1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="concMix">Concrete Grade / Ratio:</label>
                    <select id="concMix" class="select-input" onchange="calculate()">
                        <option value="1:2:3" selected>1 : 2 : 3 (Standard 3,000 PSI / M15)</option>
                        <option value="1:1.5:3">1 : 1.5 : 3 (Strong 3,500 PSI / M20)</option>
                        <option value="1:2:4">1 : 2 : 4 (General 2,500 PSI / M15)</option>
                        <option value="1:1:2">1 : 1 : 2 (Heavy Duty 4,000 PSI / M25)</option>
                    </select>
                </div>
            </div>

            <!-- Mode 2: Brickwork Mortar -->
            <div class="converter-grid" id="gridMortar" style="display: none;">
                <div class="input-group">
                    <label class="input-label" for="mortarWallArea">Wall Area (Sq Feet):</label>
                    <input type="number" id="mortarWallArea" class="number-input" value="150" min="1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="mortarWallThick">Wall Thickness:</label>
                    <select id="mortarWallThick" class="select-input" onchange="calculate()">
                        <option value="4.5" selected>4.5 Inches (Single Wythe Half-Brick)</option>
                        <option value="9">9 Inches (Double Wythe Full-Brick)</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="input-label" for="mortarRatio">Mortar Mix Ratio:</label>
                    <select id="mortarRatio" class="select-input" onchange="calculate()">
                        <option value="1:4">1 : 4 (Standard Masonry Mortar)</option>
                        <option value="1:5">1 : 5 (Medium Strength Mortar)</option>
                        <option value="1:6" selected>1 : 6 (Standard Bricklaying Mortar)</option>
                    </select>
                </div>
            </div>

            <!-- Mode 3: Plaster -->
            <div class="converter-grid" id="gridPlaster" style="display: none;">
                <div class="input-group">
                    <label class="input-label" for="plasterArea">Plaster Area (Sq Feet):</label>
                    <input type="number" id="plasterArea" class="number-input" value="250" min="1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="plasterThick">Plaster Thickness:</label>
                    <select id="plasterThick" class="select-input" onchange="calculate()">
                        <option value="12" selected>12 mm (Standard Interior Wall)</option>
                        <option value="15">15 mm (Rough Wall / Ceiling)</option>
                        <option value="20">20 mm (Exterior Weatherproofing)</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="input-label" for="plasterRatio">Plaster Mix Ratio:</label>
                    <select id="plasterRatio" class="select-input" onchange="calculate()">
                        <option value="1:3">1 : 3 (Ceilings / Waterproof)</option>
                        <option value="1:4" selected>1 : 4 (Standard Interior Plaster)</option>
                        <option value="1:5">1 : 5 (External Render)</option>
                        <option value="1:6">1 : 6 (Low Stress Wall Plaster)</option>
                    </select>
                </div>
            </div>

            <!-- Bag Size & Pricing Options -->
            <div class="converter-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
                <div class="input-group">
                    <label class="input-label" for="bagType">Target Cement Bag Size:</label>
                    <select id="bagType" class="select-input" onchange="calculate()">
                        <option value="50kg" selected>50 kg Bag (Standard International)</option>
                        <option value="94lb">94 lb Bag / 42.6 kg (Standard US)</option>
                        <option value="40kg">40 kg Bag (Retail DIY Size)</option>
                        <option value="25kg">25 kg Bag (Lightweight Trade Bag)</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="input-label" for="costPerBag">Price per Bag ($):</label>
                    <input type="number" id="costPerBag" class="number-input" value="12.50" min="0" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="wasteMargin">Waste / Spillage Margin (%):</label>
                    <select id="wasteMargin" class="select-input" onchange="calculate()">
                        <option value="0">0% (Exact Theoretical)</option>
                        <option value="5">5% Extra</option>
                        <option value="10" selected>10% Extra (Recommended)</option>
                        <option value="15">15% Extra</option>
                    </select>
                </div>
            </div>

            
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_cafbd93f" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Cement Bag
            </button>
            <button type="button" id="btnResetTool_cafbd93f" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
            <div class="hero-result-card">
                <div class="hero-result-title">Total Cement Required</div>
                <div class="hero-result-value" id="resPrimaryBags">15 Bags</div>
                <div class="hero-result-sub" id="resSummary">Total Weight: 1,653 lbs (750 kg) &bull; Est. Cement Purchase Cost: $187.50</div>
            </div>

            <!-- Multi-Bag Size Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini">
                    <div class="r-label">50 kg Bags</div>
                    <div class="r-val" id="val50kg" style="color: #0284c7;">15 Bags</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">94 lb Bags (US)</div>
                    <div class="r-val" id="val94lb">18 Bags</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Sand Required</div>
                    <div class="r-val" id="valSand">1.6 Tons</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Est. Total Cost</div>
                    <div class="r-val" id="valCost">$187.50</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="font-size: 16px;"></i>
                <span id="formulaText">Cement Calculation: <strong>Concrete Volume &times; Cement Factor + 10% Waste = 15 Bags (50kg)</strong></span>
            </div>

            <!-- Quick Dimension Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Common Jobs:</span>
                <button type="button" class="quick-time-btn" onclick="setConcPreset(10, 10, 4)">10x10 Concrete Patio (4" slab &bull; ~8 bags 50kg)</button>
                <button type="button" class="quick-time-btn" onclick="setConcPreset(20, 12, 4)">20x12 Concrete Slab (4" slab &bull; ~18 bags 50kg)</button>
                <button type="button" class="quick-time-btn" onclick="setMortarPreset(100)">100 sq ft Brick Wall (4.5" thick &bull; ~3 bags 50kg)</button>
                <button type="button" class="quick-time-btn" onclick="setPlasterPreset(200)">200 sq ft Wall Plaster (12mm &bull; ~3 bags 50kg)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #475569; margin-right: 6px;"></i> Cement Bags Required per 100 Sq Ft / Volume Reference
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick estimation benchmark table including 10% standard wastage:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Job Type</th>
                        <th>Coverage / Size</th>
                        <th>Standard Mix Ratio</th>
                        <th>50 kg Bags</th>
                        <th>94 lb Bags</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>Concrete Slab (4" thick)</td><td>100 sq ft (1.23 yd³)</td><td>1 : 2 : 3</td><td>8 Bags</td><td>9 Bags</td></tr>
                    <tr><td>Concrete Slab (6" thick)</td><td>100 sq ft (1.85 yd³)</td><td>1 : 2 : 3</td><td>11 Bags</td><td>13 Bags</td></tr>
                    <tr><td>Concrete Footing (12" x 12")</td><td>50 ft length (1.85 yd³)</td><td>1 : 1.5 : 3</td><td>13 Bags</td><td>15 Bags</td></tr>
                    <tr><td>Brick Wall Mortar (4.5" wall)</td><td>100 sq ft wall (~500 bricks)</td><td>1 : 6</td><td>3 Bags</td><td>3.5 Bags</td></tr>
                    <tr><td>Brick Wall Mortar (9" wall)</td><td>100 sq ft wall (~1000 bricks)</td><td>1 : 6</td><td>5.5 Bags</td><td>6.5 Bags</td></tr>
                    <tr><td>Wall Plastering (12 mm)</td><td>100 sq ft area</td><td>1 : 4</td><td>1.5 Bags</td><td>1.8 Bags</td></tr>
                    <tr><td>Wall Plastering (15 mm)</td><td>100 sq ft area</td><td>1 : 4</td><td>1.9 Bags</td><td>2.2 Bags</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentApp = 'concrete';

function setApp(app) {
    currentApp = app;
    ['concrete', 'mortar', 'plaster'].forEach(a => {
        const tab = document.getElementById('tab' + a.charAt(0).toUpperCase() + a.slice(1));
        const grid = document.getElementById('grid' + a.charAt(0).toUpperCase() + a.slice(1));
        if (tab) tab.classList.toggle('active', a === app);
        if (grid) grid.style.display = a === app ? 'grid' : 'none';
    });
    calculate();
}

function calculate() {
    const wastePct = (parseFloat(document.getElementById('wasteMargin').value) || 0) / 100;
    const bagChoice = document.getElementById('bagType').value;
    const bagCost = parseFloat(document.getElementById('costPerBag').value) || 0;

    let cementKg = 0;
    let sandKg = 0;

    if (currentApp === 'concrete') {
        const l = parseFloat(document.getElementById('concLen').value) || 0;
        const w = parseFloat(document.getElementById('concWid').value) || 0;
        const t = parseFloat(document.getElementById('concThick').value) || 0;
        const mix = document.getElementById('concMix').value;

        const cuFt = l * w * (t / 12);
        const cuMeters = cuFt * 0.0283168;

        // Density of wet concrete ≈ 2400 kg/m3. Dry volume factor ≈ 1.54
        // For 1:2:3 mix, cement per m3 ≈ 320 kg (approx 6.4 bags of 50kg per m3)
        let cementPerM3 = 320;
        if (mix === '1:1.5:3') cementPerM3 = 360;
        else if (mix === '1:2:4') cementPerM3 = 280;
        else if (mix === '1:1:2') cementPerM3 = 410;

        cementKg = cuMeters * cementPerM3 * (1 + wastePct);
        sandKg = cementKg * 2.1; // sand ratio weight
    } else if (currentApp === 'mortar') {
        const area = parseFloat(document.getElementById('mortarWallArea').value) || 0;
        const thickInches = parseFloat(document.getElementById('mortarWallThick').value) || 4.5;
        const ratio = document.getElementById('mortarRatio').value;
        const parts = ratio.split(':').map(Number);

        // Standard brickwork volume: 100 sq ft of 4.5" wall = ~37.5 cu ft gross brickwork
        // Mortar volume ≈ 25% of gross masonry volume
        const masonryCuFt = area * (thickInches / 12);
        const wetMortarCuFt = masonryCuFt * 0.25;
        const dryMortarCuM = (wetMortarCuFt * 1.33) * 0.0283168; // dry factor 1.33

        const totalParts = parts[0] + parts[1];
        const cementVolM3 = (dryMortarCuM * parts[0]) / totalParts;
        cementKg = cementVolM3 * 1440 * (1 + wastePct); // cement density 1440 kg/m3
        sandKg = cementKg * parts[1];
    } else if (currentApp === 'plaster') {
        const areaSqFt = parseFloat(document.getElementById('plasterArea').value) || 0;
        const thickMm = parseFloat(document.getElementById('plasterThick').value) || 12;
        const ratio = document.getElementById('plasterRatio').value;
        const parts = ratio.split(':').map(Number);

        const areaSqM = areaSqFt * 0.092903;
        const wetPlasterCuM = areaSqM * (thickMm / 1000);
        const dryPlasterCuM = wetPlasterCuM * 1.30; // 30% void fill & dry factor

        const totalParts = parts[0] + parts[1];
        const cementVolM3 = (dryPlasterCuM * parts[0]) / totalParts;
        cementKg = cementVolM3 * 1440 * (1 + wastePct);
        sandKg = cementKg * parts[1];
    }

    // Convert kg to bags
    const bags50 = Math.ceil(cementKg / 50);
    const bags94lb = Math.ceil(cementKg / 42.6377);
    const bags40 = Math.ceil(cementKg / 40);
    const bags25 = Math.ceil(cementKg / 25);

    let selectedBags = bags50;
    let selectedBagLabel = "50 kg Bags";
    if (bagChoice === '94lb') { selectedBags = bags94lb; selectedBagLabel = "94 lb Bags"; }
    else if (bagChoice === '40kg') { selectedBags = bags40; selectedBagLabel = "40 kg Bags"; }
    else if (bagChoice === '25kg') { selectedBags = bags25; selectedBagLabel = "25 kg Bags"; }

    const totalCost = selectedBags * bagCost;
    const cementLbs = cementKg * 2.20462;
    const sandTons = (sandKg * 2.20462) / 2000;

    document.getElementById('resPrimaryBags').innerText = `${selectedBags} Bags (${selectedBagLabel})`;
    document.getElementById('resSummary').innerText = `Total Weight: ${Math.round(cementLbs).toLocaleString()} lbs (${Math.round(cementKg).toLocaleString()} kg) \u2022 Est. Purchase Cost: $${totalCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

    document.getElementById('val50kg').innerText = `${bags50} Bags`;
    document.getElementById('val94lb').innerText = `${bags94lb} Bags`;
    document.getElementById('valSand').innerText = `${sandTons.toFixed(2)} Tons`;
    document.getElementById('valCost').innerText = `$${totalCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

    document.getElementById('formulaText').innerHTML = `Calculation: Required dry cement mass of <strong>${Math.round(cementKg).toLocaleString()} kg (${Math.round(cementLbs).toLocaleString()} lbs)</strong> = <strong>${selectedBags} ${selectedBagLabel}</strong> with ${(wastePct * 100)}% safety waste included.`;
}

function setConcPreset(l, w, t) {
    setApp('concrete');
    document.getElementById('concLen').value = l;
    document.getElementById('concWid').value = w;
    document.getElementById('concThick').value = t;
    calculate();
}

function setMortarPreset(area) {
    setApp('mortar');
    document.getElementById('mortarWallArea').value = area;
    calculate();
}

function setPlasterPreset(area) {
    setApp('plaster');
    document.getElementById('plasterArea').value = area;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_cafbd93f');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_cafbd93f');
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
