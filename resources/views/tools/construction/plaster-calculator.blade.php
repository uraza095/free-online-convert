@extends('layouts.app', [
    'title' => 'Plaster Calculator - Cement, Sand & Gypsum Wall Render Estimator',
    'meta_description' => 'Calculate cement bags, fine sand, gypsum plaster, and water required for interior walls, ceilings, and exterior stucco/render by thickness and area.',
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
        <span class="pill">Plaster Calculator</span>
    </nav>

    <h1>Plaster Calculator</h1>
    <p class="tool-intro">
        Calculate cement bags (50kg / 94lb), plastering sand, gypsum plaster, and water needed for interior brick walls, ceilings, and exterior stucco rendering.
    </p>

    <div class="tool-converter-card">
        <!-- Plaster Type Tabs -->
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabCement" onclick="setType('cement')">
                <i class="fas fa-trowel"></i> Cement &amp; Sand Plaster
            </button>
            <button class="tool-tab-btn" id="tabGypsum" onclick="setType('gypsum')">
                <i class="fas fa-paint-roller"></i> Gypsum Plaster / POP
            </button>
            <button class="tool-tab-btn" id="tabStucco" onclick="setType('stucco')">
                <i class="fas fa-building"></i> Exterior Stucco (3-Coat)
            </button>
        </div>

        <div class="tool-converter-body">
            <!-- Surface Dimensions -->
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" for="plasterLength">Length of Surface (Feet):</label>
                    <input type="number" id="plasterLength" class="number-input" value="30" min="0.1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="plasterHeight">Height / Width (Feet):</label>
                    <input type="number" id="plasterHeight" class="number-input" value="10" min="0.1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="plasterSides">Sides to Plaster:</label>
                    <select id="plasterSides" class="select-input" onchange="calculate()">
                        <option value="1" selected>1 Side (Interior or Exterior Only)</option>
                        <option value="2">2 Sides (Both Face &amp; Back)</option>
                    </select>
                </div>
            </div>

            <!-- Plaster Specs -->
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" for="plasterThickness">Plaster Thickness:</label>
                    <select id="plasterThickness" class="select-input" onchange="calculate()">
                        <option value="12" selected>12 mm (½") - Standard Interior Brickwork</option>
                        <option value="15">15 mm (⅝") - Rough Masonry / Ceiling</option>
                        <option value="20">20 mm (¾") - Exterior Weatherproof Render</option>
                        <option value="6">6 mm (¼") - Direct Concrete Ceiling / POP Skim</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="input-label" for="mixRatio">Cement Plaster Ratio (C : S):</label>
                    <select id="mixRatio" class="select-input" onchange="calculate()">
                        <option value="1:4" selected>1 : 4 (Standard Interior Wall Plaster)</option>
                        <option value="1:3">1 : 3 (Waterproof / Ceilings / Bathrooms)</option>
                        <option value="1:5">1 : 5 (Exterior Stucco Scratch/Brown)</option>
                        <option value="1:6">1 : 6 (Low-Stress General Plaster)</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="input-label" for="wasteBuffer">Waste / Uneven Surface Margin (%):</label>
                    <select id="wasteBuffer" class="select-input" onchange="calculate()">
                        <option value="5">5% Extra</option>
                        <option value="10">10% Extra</option>
                        <option value="15" selected>15% Extra (Recommended for Joint Filling)</option>
                        <option value="20">20% Extra (Rough Uneven Masonry)</option>
                    </select>
                </div>
            </div>

            <!-- Material Costs -->
            <div class="converter-grid" style="grid-template-columns: 1fr 1fr;">
                <div class="input-group">
                    <label class="input-label" for="cementPrice">Price per 50 kg Cement Bag ($):</label>
                    <input type="number" id="cementPrice" class="number-input" value="11.50" min="0" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="sandPrice">Price per Ton Sand ($):</label>
                    <input type="number" id="sandPrice" class="number-input" value="35.00" min="0" step="any" oninput="calculate()">
                </div>
            </div>

            
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_d7bf993e" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Plaster
            </button>
            <button type="button" id="btnResetTool_d7bf993e" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
            <div class="hero-result-card">
                <div class="hero-result-title">Total Plaster Materials Required</div>
                <div class="hero-result-value" id="resPrimary">4.6 Bags Cement</div>
                <div class="hero-result-sub" id="resSummary">Total Area: 300 sq ft &bull; 0.65 Tons Sand &bull; Wet Volume: 13.97 cu ft &bull; Est. Cost: $75.65</div>
            </div>

            <!-- Multi-Metric Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini">
                    <div class="r-label">50 kg Cement Bags</div>
                    <div class="r-val" id="valCement50" style="color: var(--tool-teal);">4.6 Bags</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">94 lb Bags (US)</div>
                    <div class="r-val" id="valCement94">5.4 Bags</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Fine Plaster Sand</div>
                    <div class="r-val" id="valSand">0.65 Tons</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Mixing Water</div>
                    <div class="r-val" id="valWater">26 Gallons</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="font-size: 16px;"></i>
                <span id="formulaText">Plaster Formula: <strong>Dry Volume Factor = Wet Volume &times; 1.30 (accounts for 30% joint void penetration and shrinkage)</strong>.</span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Common Jobs:</span>
                <button type="button" class="quick-time-btn" onclick="setPreset(12, 10, 1)">Bedroom Wall (120 sq ft &bull; ~2 bags 50kg)</button>
                <button type="button" class="quick-time-btn" onclick="setPreset(30, 10, 1)">Long Hallway Wall (300 sq ft &bull; ~4.6 bags)</button>
                <button type="button" class="quick-time-btn" onclick="setPreset(20, 10, 2)">Partition Wall (2 Sides &bull; 400 sq ft &bull; ~6.2 bags)</button>
                <button type="button" class="quick-time-btn" onclick="setPreset(40, 10, 1)">Exterior House Wall (400 sq ft 20mm &bull; ~10.2 bags)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: var(--tool-teal); margin-right: 6px;"></i> Cement Plaster Coverage Reference Table (1:4 Mix Ratio)
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Material requirements per 100 sq ft across standard thickness specifications:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Plaster Thickness</th>
                        <th>Recommended Application</th>
                        <th>50 kg Cement Bags / 100 sq ft</th>
                        <th>Sand (Tons) / 100 sq ft</th>
                        <th>Gypsum (25 kg Bags)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>6 mm (¼")</td><td>Smooth concrete ceiling skim coat</td><td>0.77 Bags</td><td>0.11 Tons</td><td>1.2 Bags</td></tr>
                    <tr><td>12 mm (½")</td><td>Standard interior brick / block plaster</td><td>1.54 Bags</td><td>0.22 Tons</td><td>2.4 Bags</td></tr>
                    <tr><td>15 mm (⅝")</td><td>Rough masonry &amp; ceiling leveling</td><td>1.92 Bags</td><td>0.27 Tons</td><td>3.0 Bags</td></tr>
                    <tr><td>20 mm (¾")</td><td>Exterior weatherproofing render / 2-coat</td><td>2.56 Bags</td><td>0.36 Tons</td><td>4.0 Bags</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentPlasterType = 'cement';

function setType(type) {
    currentPlasterType = type;
    ['cement', 'gypsum', 'stucco'].forEach(t => {
        const tab = document.getElementById('tab' + t.charAt(0).toUpperCase() + t.slice(1));
        if (tab) tab.classList.toggle('active', t === type);
    });

    if (type === 'gypsum') {
        document.getElementById('plasterThickness').value = "12";
    } else if (type === 'stucco') {
        document.getElementById('plasterThickness').value = "20";
        document.getElementById('mixRatio').value = "1:5";
    } else {
        document.getElementById('plasterThickness').value = "12";
        document.getElementById('mixRatio').value = "1:4";
    }

    calculate();
}

function calculate() {
    const l = parseFloat(document.getElementById('plasterLength').value) || 0;
    const h = parseFloat(document.getElementById('plasterHeight').value) || 0;
    const sides = parseInt(document.getElementById('plasterSides').value) || 1;
    const thickMm = parseFloat(document.getElementById('plasterThickness').value) || 12;
    const ratioStr = document.getElementById('mixRatio').value;
    const wastePct = (parseFloat(document.getElementById('wasteBuffer').value) || 0) / 100;
    const cPrice = parseFloat(document.getElementById('cementPrice').value) || 0;
    const sPrice = parseFloat(document.getElementById('sandPrice').value) || 0;

    const totalAreaSqFt = l * h * sides;
    const totalAreaSqM = totalAreaSqFt * 0.092903;

    // Wet volume in cubic meters = Area (m2) * (thickness in mm / 1000)
    const wetVolumeCuM = totalAreaSqM * (thickMm / 1000);
    // Dry volume factor for plaster = 1.30 (filling joint voids, compaction, shrinkage)
    const dryVolumeCuM = wetVolumeCuM * 1.30 * (1 + wastePct);

    if (currentPlasterType === 'gypsum') {
        // Gypsum density approx 800 - 900 kg/m3
        const gypsumKg = dryVolumeCuM * 850;
        const bags25kg = Math.ceil(gypsumKg / 25);
        const estCost = bags25kg * 8.50; // typical 25kg bag cost

        document.getElementById('resPrimary').innerText = `${bags25kg} Bags (25 kg Gypsum)`;
        document.getElementById('resSummary').innerText = `Total Surface: ${totalAreaSqFt.toFixed(1)} sq ft \u2022 Total Gypsum Mass: ${Math.round(gypsumKg).toLocaleString()} kg (${Math.round(gypsumKg * 2.20462).toLocaleString()} lbs)`;

        document.getElementById('valCement50').innerText = `${bags25kg} Bags`;
        document.getElementById('valCement94').innerText = `${Math.ceil(gypsumKg / 40)} (40kg)`;
        document.getElementById('valSand').innerText = `No Sand Required`;
        document.getElementById('valWater').innerText = `${Math.round(bags25kg * 3.5)} Gallons`;
        return;
    }

    const parts = ratioStr.split(':').map(Number);
    const totalParts = parts[0] + parts[1];

    // Cement volume = (Dry Volume * Cement Part) / Total Parts
    const cementVolCuM = (dryVolumeCuM * parts[0]) / totalParts;
    // Density of cement = 1440 kg/m3
    const cementKg = cementVolCuM * 1440;
    const bags50 = cementKg / 50;
    const bags94 = cementKg / 42.6377;

    // Sand volume = (Dry Volume * Sand Part) / Total Parts
    const sandVolCuM = (dryVolumeCuM * parts[1]) / totalParts;
    const sandCuFt = sandVolCuM * 35.3147;
    // Sand density ≈ 1600 kg/m3 (approx 1.6 tonnes per m3)
    const sandTons = (sandVolCuM * 1600 * 2.20462) / 2000;

    // Water: approx 28-30 liters per 50kg bag
    const waterGallons = bags50 * 7.5;
    const wetCuFt = wetVolumeCuM * 35.3147;

    const totalCost = (bags50 * cPrice) + (sandTons * sPrice);

    document.getElementById('resPrimary').innerText = `${bags50.toFixed(1)} Bags (50 kg Cement)`;
    document.getElementById('resSummary').innerText = `Total Surface: ${totalAreaSqFt.toFixed(1)} sq ft \u2022 ${sandTons.toFixed(2)} Tons Sand \u2022 Wet Volume: ${wetCuFt.toFixed(2)} cu ft \u2022 Est. Cost: $${totalCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

    document.getElementById('valCement50').innerText = `${bags50.toFixed(1)} Bags`;
    document.getElementById('valCement94').innerText = `${bags94.toFixed(1)} Bags`;
    document.getElementById('valSand').innerText = `${sandTons.toFixed(2)} Tons`;
    document.getElementById('valWater').innerText = `${Math.round(waterGallons)} Gallons`;

    document.getElementById('formulaText').innerHTML = `Formula: <strong>(${totalAreaSqFt.toFixed(1)} sq ft &times; ${thickMm} mm) + ${(wastePct*100)}% void factor = ${bags50.toFixed(1)} Bags Cement &bull; ${sandTons.toFixed(2)} Tons Sand</strong>.`;
}

function setPreset(l, h, s) {
    document.getElementById('plasterLength').value = l;
    document.getElementById('plasterHeight').value = h;
    document.getElementById('plasterSides').value = s;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_d7bf993e');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_d7bf993e');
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
