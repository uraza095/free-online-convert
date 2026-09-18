@extends('layouts.app', [
    'title' => 'Grout Calculator - Tile Grout Bags, Weight & Coverage Estimator',
    'meta_description' => 'Calculate exact tile grout weight (lbs, kg), number of 25 lb and 10 lb bags for sanded, unsanded, and epoxy grout based on tile dimensions and joint width.',
    'platforms' => $platforms
])

@section('content')
<style>
:root {
    --tool-indigo: #6366f1;
    --tool-indigo-hover: #4f46e5;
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
    color: var(--tool-indigo);
    background: rgba(255, 255, 255, 0.6);
}

.tool-tab-btn.active {
    background: #ffffff;
    color: var(--tool-indigo);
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
    border-color: var(--tool-indigo);
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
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
    color: #a5b4fc;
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
    background: #eef2ff;
    border: 1px solid #e0e7ff;
    border-radius: 10px;
    padding: 12px 16px;
    font-size: 13px;
    color: #4338ca;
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
    background: #e0e7ff;
    color: var(--tool-indigo);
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
        <span class="pill">Grout Calculator</span>
    </nav>

    <h1>Grout Calculator</h1>
    <p class="tool-intro">
        Calculate the exact weight of grout (lbs &amp; kg), number of 25 lb and 10 lb bags, and total cost based on tile length, width, thickness, and joint width.
    </p>

    <div class="tool-converter-card">
        <!-- Tile Format Select Tabs -->
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabStandard" onclick="setTilePreset('12x12')">
                <i class="fas fa-square"></i> 12" &times; 12" Floor
            </button>
            <button class="tool-tab-btn" id="tabLarge" onclick="setTilePreset('12x24')">
                <i class="fas fa-rectangle-ad"></i> 12" &times; 24" Plank
            </button>
            <button class="tool-tab-btn" id="tabSubway" onclick="setTilePreset('3x6')">
                <i class="fas fa-grip-lines"></i> 3" &times; 6" Subway
            </button>
            <button class="tool-tab-btn" id="tabMosaic" onclick="setTilePreset('2x2')">
                <i class="fas fa-border-all"></i> 2" &times; 2" Mosaic
            </button>
        </div>

        <div class="tool-converter-body">
            <!-- Tiling Area -->
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" for="tilingArea">Total Tiling Area (Sq Ft):</label>
                    <input type="number" id="tilingArea" class="number-input" value="200" min="0.1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="groutType">Grout Formula / Type:</label>
                    <select id="groutType" class="select-input" onchange="calculate()">
                        <option value="sanded" selected>Sanded Cement Grout (Joints ⅛" to ½")</option>
                        <option value="unsanded">Unsanded Grout (Delicate / Joints &lt; ⅛")</option>
                        <option value="epoxy">Epoxy Grout (Stainproof / High Traffic)</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="input-label" for="wasteBuffer">Waste / Cleanup Margin (%):</label>
                    <select id="wasteBuffer" class="select-input" onchange="calculate()">
                        <option value="5">5% Extra (Experienced Tiler)</option>
                        <option value="10" selected>10% Extra (Standard Recommended)</option>
                        <option value="15">15% Extra (Uneven Substrate / Mosaics)</option>
                    </select>
                </div>
            </div>

            <!-- Tile Dimensions (Inches) -->
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" for="tileLength">Tile Length (Inches):</label>
                    <input type="number" id="tileLength" class="number-input" value="12" min="0.5" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="tileWidth">Tile Width (Inches):</label>
                    <input type="number" id="tileWidth" class="number-input" value="12" min="0.5" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="tileThickness">Tile Thickness (Inches):</label>
                    <select id="tileThickness" class="select-input" onchange="calculate()">
                        <option value="0.375" selected>⅜ Inch / 9.5 mm (Standard Floor Tile)</option>
                        <option value="0.25">¼ Inch / 6.4 mm (Standard Wall Tile)</option>
                        <option value="0.5">½ Inch / 12.7 mm (Heavy Commercial / Paver)</option>
                        <option value="0.3125">5/16 Inch / 8 mm (Porcelain Subway)</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="input-label" for="jointWidth">Grout Joint Width (Inches):</label>
                    <select id="jointWidth" class="select-input" onchange="calculate()">
                        <option value="0.125" selected>⅛ Inch / 3.2 mm (Standard)</option>
                        <option value="0.0625">1/16 Inch / 1.6 mm (Tight / Rectified Tile)</option>
                        <option value="0.1875">3/16 Inch / 4.8 mm (Wide)</option>
                        <option value="0.25">¼ Inch / 6.4 mm (Saltillo / Rustic Paver)</option>
                        <option value="0.375">⅜ Inch / 9.5 mm (Heavy Quarry Stone)</option>
                    </select>
                </div>
            </div>

            <!-- Price Input -->
            <div class="converter-grid" style="grid-template-columns: 1fr 1fr;">
                <div class="input-group">
                    <label class="input-label" for="price25lb">Price per 25 lb Grout Bag ($):</label>
                    <input type="number" id="price25lb" class="number-input" value="18.50" min="0" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="price10lb">Price per 10 lb Grout Box ($):</label>
                    <input type="number" id="price10lb" class="number-input" value="12.00" min="0" step="any" oninput="calculate()">
                </div>
            </div>

            
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_91ac4163" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Grout
            </button>
            <button type="button" id="btnResetTool_91ac4163" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
            <div class="hero-result-card">
                <div class="hero-result-title">Total Grout Required</div>
                <div class="hero-result-value" id="resPrimaryGrout">17.8 lbs Grout</div>
                <div class="hero-result-sub" id="resSummary">Requires: 1 Bag (25 lb) OR 2 Boxes (10 lb) &bull; Equivalent to 8.1 kg &bull; Est. Cost: $18.50</div>
            </div>

            <!-- Multi-Metric Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini">
                    <div class="r-label">Grout Weight (lbs)</div>
                    <div class="r-val" id="valLbs" style="color: var(--tool-indigo);">17.8 lbs</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Grout Weight (kg)</div>
                    <div class="r-val" id="valKg">8.1 kg</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">25 lb Bags</div>
                    <div class="r-val" id="val25lb">1 Bag</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">10 lb Boxes</div>
                    <div class="r-val" id="val10lb">2 Boxes</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="font-size: 16px;"></i>
                <span id="formulaText">ANSI Standard Formula: <strong>Coverage = ((L + W) &times; H &times; J &times; Density) &divide; (L &times; W) &times; Area &times; (1 + Waste)</strong>.</span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Common Jobs:</span>
                <button type="button" class="quick-time-btn" onclick="setJobPreset(35, 3, 6, 0.25, 0.0625)">Kitchen Backsplash (35 sq ft 3x6 Subway &bull; ~7 lbs)</button>
                <button type="button" class="quick-time-btn" onclick="setJobPreset(50, 2, 2, 0.25, 0.125)">Shower Floor Mosaics (50 sq ft 2x2 &bull; ~24 lbs)</button>
                <button type="button" class="quick-time-btn" onclick="setJobPreset(150, 12, 24, 0.375, 0.0625)">Bathroom 12x24 Tiles (150 sq ft &bull; ~6 lbs)</button>
                <button type="button" class="quick-time-btn" onclick="setJobPreset(400, 12, 12, 0.375, 0.125)">Large Living Floor 12x12 (400 sq ft &bull; ~36 lbs)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: var(--tool-indigo); margin-right: 6px;"></i> Tile Grout Coverage Matrix (per 100 Sq Ft at ⅛" Joint)
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Average grout required per 100 sq ft for standard ⅜" (9.5mm) thick tiles with 10% waste buffer:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Tile Dimensions</th>
                        <th>1/16" Joint (1.6mm)</th>
                        <th>⅛" Joint (3.2mm)</th>
                        <th>3/16" Joint (4.8mm)</th>
                        <th>¼" Joint (6.4mm)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>2" &times; 2" Mosaic</td><td>24.2 lbs</td><td>48.4 lbs</td><td>72.6 lbs</td><td>96.8 lbs</td></tr>
                    <tr><td>3" &times; 6" Subway</td><td>12.1 lbs</td><td>24.2 lbs</td><td>36.3 lbs</td><td>48.4 lbs</td></tr>
                    <tr><td>6" &times; 6" Square</td><td>8.1 lbs</td><td>16.1 lbs</td><td>24.2 lbs</td><td>32.3 lbs</td></tr>
                    <tr><td>12" &times; 12" Standard</td><td>4.0 lbs</td><td>8.1 lbs</td><td>12.1 lbs</td><td>16.1 lbs</td></tr>
                    <tr><td>12" &times; 24" Large Plank</td><td>3.0 lbs</td><td>6.0 lbs</td><td>9.1 lbs</td><td>12.1 lbs</td></tr>
                    <tr><td>24" &times; 24" Extra Large</td><td>2.0 lbs</td><td>4.0 lbs</td><td>6.0 lbs</td><td>8.1 lbs</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function setTilePreset(preset) {
    ['tabStandard', 'tabLarge', 'tabSubway', 'tabMosaic'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.classList.remove('active');
    });

    if (preset === '12x12') {
        document.getElementById('tileLength').value = 12;
        document.getElementById('tileWidth').value = 12;
        document.getElementById('jointWidth').value = 0.125;
        document.getElementById('tabStandard').classList.add('active');
    } else if (preset === '12x24') {
        document.getElementById('tileLength').value = 24;
        document.getElementById('tileWidth').value = 12;
        document.getElementById('jointWidth').value = 0.0625;
        document.getElementById('tabLarge').classList.add('active');
    } else if (preset === '3x6') {
        document.getElementById('tileLength').value = 6;
        document.getElementById('tileWidth').value = 3;
        document.getElementById('tileThickness').value = 0.25;
        document.getElementById('jointWidth').value = 0.0625;
        document.getElementById('tabSubway').classList.add('active');
    } else if (preset === '2x2') {
        document.getElementById('tileLength').value = 2;
        document.getElementById('tileWidth').value = 2;
        document.getElementById('tileThickness').value = 0.25;
        document.getElementById('jointWidth').value = 0.125;
        document.getElementById('tabMosaic').classList.add('active');
    }
    calculate();
}

function calculate() {
    const area = parseFloat(document.getElementById('tilingArea').value) || 0;
    const l = parseFloat(document.getElementById('tileLength').value) || 12;
    const w = parseFloat(document.getElementById('tileWidth').value) || 12;
    const h = parseFloat(document.getElementById('tileThickness').value) || 0.375;
    const j = parseFloat(document.getElementById('jointWidth').value) || 0.125;
    const gType = document.getElementById('groutType').value;
    const wastePct = (parseFloat(document.getElementById('wasteBuffer').value) || 0) / 100;
    const p25 = parseFloat(document.getElementById('price25lb').value) || 0;
    const p10 = parseFloat(document.getElementById('price10lb').value) || 0;

    // Density constant:
    // Sanded cement grout: approx 1.75 - 1.85 g/cm3 (~110 lbs/cu ft) -> constant factor ~1.65 (imperial)
    // Formula for lbs of grout: ((L + W) * H * J * DensityFactor) / (L * W) * Area
    let densityFactor = 1.65; // Standard Sanded
    if (gType === 'unsanded') densityFactor = 1.45;
    else if (gType === 'epoxy') densityFactor = 1.80;

    const rawGroutLbs = (((l + w) * h * j * densityFactor) / (l * w)) * area * (1 + wastePct);
    const totalGroutLbs = Math.max(0, rawGroutLbs);
    const totalGroutKg = totalGroutLbs * 0.453592;

    const bags25 = Math.ceil(totalGroutLbs / 25);
    const boxes10 = Math.ceil(totalGroutLbs / 10);

    const estCost = bags25 * p25;

    document.getElementById('resPrimaryGrout').innerText = `${totalGroutLbs.toFixed(1)} lbs Grout`;
    document.getElementById('resSummary').innerText = `Requires: ${bags25} Bag${bags25 > 1 ? 's' : ''} (25 lb) OR ${boxes10} Box${boxes10 > 1 ? 'es' : ''} (10 lb) \u2022 ${totalGroutKg.toFixed(1)} kg \u2022 Est. Cost: $${estCost.toFixed(2)}`;

    document.getElementById('valLbs').innerText = `${totalGroutLbs.toFixed(1)} lbs`;
    document.getElementById('valKg').innerText = `${totalGroutKg.toFixed(1)} kg`;
    document.getElementById('val25lb').innerText = `${bags25} Bag${bags25 > 1 ? 's' : ''}`;
    document.getElementById('val10lb').innerText = `${boxes10} Box${boxes10 > 1 ? 'es' : ''}`;

    document.getElementById('formulaText').innerHTML = `Formula: <strong>(((${l}" + ${w}") &times; ${h}" &times; ${j}") &divide; (${l}" &times; ${w}")) &times; ${area} sq ft &times; ${(1 + wastePct).toFixed(2)} = ${totalGroutLbs.toFixed(1)} lbs</strong>.`;
}

function setJobPreset(area, l, w, h, j) {
    document.getElementById('tilingArea').value = area;
    document.getElementById('tileLength').value = l;
    document.getElementById('tileWidth').value = w;
    document.getElementById('tileThickness').value = h;
    document.getElementById('jointWidth').value = j;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_91ac4163');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_91ac4163');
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
