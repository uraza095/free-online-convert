@extends('layouts.app', [
    'title' => 'Paint Coverage Calculator - Gallons, Liters, Surface Texture & Coats',
    'meta_description' => 'Calculate exact paint coverage in square feet and square meters, required paint cans (1 gallon, 5 gallon buckets, quarts), and coat multipliers for any surface.',
    'platforms' => $platforms
])

@section('content')
<style>
:root {
    --tool-pink: #ec4899;
    --tool-pink-hover: #db2777;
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
    color: var(--tool-pink);
    background: rgba(255, 255, 255, 0.6);
}

.tool-tab-btn.active {
    background: #ffffff;
    color: var(--tool-pink);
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
    border-color: var(--tool-pink);
    box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.15);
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
    color: #f472b6;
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
    background: #fdf2f8;
    border: 1px solid #fce7f3;
    border-radius: 10px;
    padding: 12px 16px;
    font-size: 13px;
    color: #9d174d;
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
    background: #fce7f3;
    color: var(--tool-pink);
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
        <span class="pill">Paint Coverage Calculator</span>
    </nav>

    <h1>Paint Coverage Calculator</h1>
    <p class="tool-intro">
        Determine exact paint coverage, gallon and 5-gallon container quantities, and liter volume based on surface texture porosity and coat requirements.
    </p>

    <div class="tool-converter-card">
        <!-- Input Scope Tabs -->
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabSqFt" onclick="setMode('sqft')">
                <i class="fas fa-chart-area"></i> Total Area (Square Feet)
            </button>
            <button class="tool-tab-btn" id="tabSqM" onclick="setMode('sqm')">
                <i class="fas fa-vector-square"></i> Total Area (Square Meters)
            </button>
            <button class="tool-tab-btn" id="tabCanYield" onclick="setMode('yield')">
                <i class="fas fa-bucket"></i> Calculate Can Coverage Yield
            </button>
        </div>

        <div class="tool-converter-body">
            <!-- Mode 1 & 2: Area Input -->
            <div class="converter-grid" id="gridArea">
                <div class="input-group">
                    <label class="input-label" for="paintAreaVal" id="lblArea">Total Surface Area (Sq Ft):</label>
                    <input type="number" id="paintAreaVal" class="number-input" value="600" min="1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="numCoats">Number of Paint Coats:</label>
                    <select id="numCoats" class="select-input" onchange="calculate()">
                        <option value="1">1 Coat (Touch-up / Same Color Refresh)</option>
                        <option value="2" selected>2 Coats (Standard Coverage Recommended)</option>
                        <option value="3">3 Coats (Drastic Color Shift / Dark to Light)</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="input-label" for="surfacePorosity">Surface Texture &amp; Porosity:</label>
                    <select id="surfacePorosity" class="select-input" onchange="calculate()">
                        <option value="400" selected>Smooth Drywall / Pre-primed (400 sq ft/gal)</option>
                        <option value="350">Standard Interior Drywall (350 sq ft/gal)</option>
                        <option value="300">Textured Wall / Orange Peel (300 sq ft/gal)</option>
                        <option value="250">Rough Stucco / Unsealed Wood (250 sq ft/gal)</option>
                        <option value="200">Raw Concrete / Brick / Cinder Block (200 sq ft/gal)</option>
                    </select>
                </div>
            </div>

            <!-- Mode 3: Can Yield Reverse -->
            <div class="converter-grid" id="gridYield" style="display: none;">
                <div class="input-group">
                    <label class="input-label" for="gallonsBought">Gallons of Paint Owned:</label>
                    <input type="number" id="gallonsBought" class="number-input" value="2" min="0.25" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="yieldCoats">Planned Coats:</label>
                    <select id="yieldCoats" class="select-input" onchange="calculate()">
                        <option value="1">1 Coat</option>
                        <option value="2" selected>2 Coats</option>
                    </select>
                </div>
            </div>

            <!-- Pricing & Can Sizes -->
            <div class="converter-grid" style="grid-template-columns: 1fr 1fr;">
                <div class="input-group">
                    <label class="input-label" for="priceGal">Price per 1-Gallon Can ($):</label>
                    <input type="number" id="priceGal" class="number-input" value="45.00" min="0" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="paintBuffer">Safety Spillage / Touch-up Margin (%):</label>
                    <select id="paintBuffer" class="select-input" onchange="calculate()">
                        <option value="0">0% (Exact)</option>
                        <option value="5">5% Extra</option>
                        <option value="10" selected>10% Extra (Recommended for Future Touchups)</option>
                        <option value="15">15% Extra (High Waste)</option>
                    </select>
                </div>
            </div>

            
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_0389247e" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Paint Coverage
            </button>
            <button type="button" id="btnResetTool_0389247e" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
            <div class="hero-result-card">
                <div class="hero-result-title">Total Paint Coverage &amp; Cans</div>
                <div class="hero-result-value" id="resPrimaryPaint">4 Gallons (15.1 L)</div>
                <div class="hero-result-sub" id="resSummary">Effective Area: 1,200 sq ft (2 Coats) &bull; Can Purchase: 4 &times; 1-Gal Cans &bull; Est. Cost: $180.00</div>
            </div>

            <!-- Multi-Metric Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini">
                    <div class="r-label">1-Gallon Cans</div>
                    <div class="r-val" id="val1Gal" style="color: var(--tool-pink);">4 Cans</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">5-Gallon Buckets</div>
                    <div class="r-val" id="val5Gal">1 Bucket</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Liters Required</div>
                    <div class="r-val" id="valLiters">15.1 L</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Estimated Cost</div>
                    <div class="r-val" id="valCost">$180.00</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="font-size: 16px;"></i>
                <span id="formulaText">Coverage Formula: <strong>(600 sq ft &times; 2 coats) &divide; 400 sq ft/gal + 10% touch-up buffer = 3.3 Gallons &rarr; 4 Cans</strong>.</span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Common Spaces:</span>
                <button type="button" class="quick-time-btn" onclick="setAreaPreset(250)">Small Bedroom (250 sq ft &bull; ~2 Gal)</button>
                <button type="button" class="quick-time-btn" onclick="setAreaPreset(500)">Master Bedroom (500 sq ft &bull; ~3-4 Gal)</button>
                <button type="button" class="quick-time-btn" onclick="setAreaPreset(800)">Open Living &amp; Dining (800 sq ft &bull; ~5 Gal)</button>
                <button type="button" class="quick-time-btn" onclick="setAreaPreset(1500)">Full Apartment / House (1,500 sq ft &bull; ~9-10 Gal)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: var(--tool-pink); margin-right: 6px;"></i> Paint Coverage Matrix by Surface Texture
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Average coverage per 1 US Gallon (3.785 L) and 1 Liter across common materials:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Surface Material</th>
                        <th>Coverage per Gallon (Sq Ft)</th>
                        <th>Coverage per Gallon (Sq M)</th>
                        <th>Coverage per Liter (Sq M)</th>
                        <th>Recommended Primer</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>Smooth Pre-Primed Drywall</td><td>375 - 425 sq ft</td><td>35 - 40 m²</td><td>9.5 - 10.5 m²</td><td>None or 1 Light Coat</td></tr>
                    <tr><td>Standard Painted Drywall</td><td>325 - 375 sq ft</td><td>30 - 35 m²</td><td>8.0 - 9.5 m²</td><td>PVA Primer if patching</td></tr>
                    <tr><td>Textured Drywall / Plaster</td><td>275 - 325 sq ft</td><td>25 - 30 m²</td><td>7.0 - 8.0 m²</td><td>High-build primer</td></tr>
                    <tr><td>Rough Wood / Siding</td><td>225 - 275 sq ft</td><td>21 - 25 m²</td><td>5.5 - 7.0 m²</td><td>Oil-based or exterior acrylic</td></tr>
                    <tr><td>Concrete / Masonry / Stucco</td><td>175 - 225 sq ft</td><td>16 - 21 m²</td><td>4.5 - 5.5 m²</td><td>Alkali-resistant masonry primer</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentMode = 'sqft';

function setMode(mode) {
    currentMode = mode;
    ['sqft', 'sqm', 'yield'].forEach(m => {
        const tab = document.getElementById(m === 'sqft' ? 'tabSqFt' : (m === 'sqm' ? 'tabSqM' : 'tabCanYield'));
        if (tab) tab.classList.toggle('active', m === mode);
    });

    const gridArea = document.getElementById('gridArea');
    const gridYield = document.getElementById('gridYield');

    if (mode === 'yield') {
        gridArea.style.display = 'none';
        gridYield.style.display = 'grid';
    } else {
        gridArea.style.display = 'grid';
        gridYield.style.display = 'none';
        document.getElementById('lblArea').innerText = mode === 'sqft' ? 'Total Surface Area (Sq Ft):' : 'Total Surface Area (Sq Meters):';
    }

    calculate();
}

function calculate() {
    const pricePerGal = parseFloat(document.getElementById('priceGal').value) || 0;
    const wastePct = (parseFloat(document.getElementById('paintBuffer').value) || 0) / 100;

    if (currentMode === 'yield') {
        const gals = parseFloat(document.getElementById('gallonsBought').value) || 0;
        const coats = parseFloat(document.getElementById('yieldCoats').value) || 2;
        // Standard 350 sq ft per gal
        const totalCoverageSqFt = (gals * 350) / coats;
        const totalCoverageSqM = totalCoverageSqFt * 0.092903;

        document.getElementById('resPrimaryPaint').innerText = `${Math.round(totalCoverageSqFt).toLocaleString()} Sq Ft Coverage`;
        document.getElementById('resSummary').innerText = `${gals} Gallons (${(gals * 3.78541).toFixed(1)} L) will cover ${Math.round(totalCoverageSqFt)} sq ft (${Math.round(totalCoverageSqM)} m²) in ${coats} coat(s).`;

        document.getElementById('val1Gal').innerText = `${gals} Gals`;
        document.getElementById('val5Gal').innerText = `${(gals / 5).toFixed(1)} Buckets`;
        document.getElementById('valLiters').innerText = `${(gals * 3.78541).toFixed(1)} L`;
        document.getElementById('valCost').innerText = `$${(gals * pricePerGal).toFixed(2)}`;
        document.getElementById('formulaText').innerHTML = `Yield: <strong>${gals} Gallons &times; 350 sq ft/gal &divide; ${coats} coats = ${Math.round(totalCoverageSqFt)} Sq Ft</strong>.`;
        return;
    }

    let inputArea = parseFloat(document.getElementById('paintAreaVal').value) || 0;
    let areaSqFt = inputArea;
    if (currentMode === 'sqm') {
        areaSqFt = inputArea * 10.7639;
    }

    const coats = parseFloat(document.getElementById('numCoats').value) || 2;
    const coveragePerGal = parseFloat(document.getElementById('surfacePorosity').value) || 400;

    const totalEffSqFt = areaSqFt * coats;
    const rawGallons = (totalEffSqFt / coveragePerGal) * (1 + wastePct);
    const wholeGallons = Math.ceil(rawGallons);
    const litersTotal = rawGallons * 3.78541;
    const fiveGalBuckets = Math.ceil(wholeGallons / 5);
    const totalCost = wholeGallons * pricePerGal;

    document.getElementById('resPrimaryPaint').innerText = `${wholeGallons} Gallon${wholeGallons > 1 ? 's' : ''} (${litersTotal.toFixed(1)} L)`;
    document.getElementById('resSummary').innerText = `Effective Trowel/Roller Area: ${Math.round(totalEffSqFt).toLocaleString()} sq ft (${coats} Coats) \u2022 Purchase: ${wholeGallons} &times; 1-Gal Cans \u2022 Est. Cost: $${totalCost.toFixed(2)}`;

    document.getElementById('val1Gal').innerText = `${wholeGallons} Cans`;
    document.getElementById('val5Gal').innerText = `${fiveGalBuckets} Bucket${fiveGalBuckets > 1 ? 's' : ''}`;
    document.getElementById('valLiters').innerText = `${litersTotal.toFixed(1)} L`;
    document.getElementById('valCost').innerText = `$${totalCost.toFixed(2)}`;

    document.getElementById('formulaText').innerHTML = `Formula: <strong>(${Math.round(areaSqFt)} sq ft &times; ${coats} coats) &divide; ${coveragePerGal} sq ft/gal + ${(wastePct*100)}% buffer = ${rawGallons.toFixed(2)} Gals &rarr; ${wholeGallons} Cans</strong>.`;
}

function setAreaPreset(sqft) {
    setMode('sqft');
    document.getElementById('paintAreaVal').value = sqft;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_0389247e');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_0389247e');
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
