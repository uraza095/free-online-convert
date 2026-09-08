@extends('layouts.app', [
    'title' => 'Concrete Mix Calculator - Cement, Sand, Gravel & Water Ratio Estimator',
    'meta_description' => 'Calculate exact concrete mix ratios (1:2:3, 1:1.5:3, 1:2:4) for cement bags, sand, gravel/aggregate, and water by weight and volume for any project size.',
    'platforms' => $platforms
])

@section('content')
<style>
:root {
    --tool-orange: #ea580c;
    --tool-orange-hover: #c2410c;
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
    color: var(--tool-orange);
    background: rgba(255, 255, 255, 0.6);
}

.tool-tab-btn.active {
    background: #ffffff;
    color: var(--tool-orange);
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
    border-color: var(--tool-orange);
    box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.12);
}

/* Material Proportions Display Grid */
.mix-components-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    margin-bottom: 24px;
}

@media (max-width: 768px) {
    .mix-components-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

.mix-card {
    background: #ffffff;
    border: 1.5px solid var(--tool-border);
    border-radius: 12px;
    padding: 18px 14px;
    text-align: center;
    box-shadow: 0 2px 8px rgba(0,0,0,0.02);
}

.mix-card.cement { border-top: 4px solid #64748b; }
.mix-card.sand { border-top: 4px solid #eab308; }
.mix-card.gravel { border-top: 4px solid #6b7280; }
.mix-card.water { border-top: 4px solid #3b82f6; }

.mix-card .comp-icon {
    font-size: 20px;
    margin-bottom: 6px;
}
.mix-card.cement .comp-icon { color: #64748b; }
.mix-card.sand .comp-icon { color: #ca8a04; }
.mix-card.gravel .comp-icon { color: #4b5563; }
.mix-card.water .comp-icon { color: #2563eb; }

.mix-card .comp-name {
    font-size: 12px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #475569;
    margin-bottom: 6px;
}

.mix-card .comp-qty {
    font-size: 22px;
    font-weight: 900;
    color: #0f172a;
    font-family: 'Outfit', sans-serif;
    margin-bottom: 4px;
}

.mix-card .comp-sub {
    font-size: 12px;
    color: #64748b;
}

.formula-banner {
    background: #fff7ed;
    border: 1px solid #ffedd5;
    border-radius: 10px;
    padding: 12px 16px;
    font-size: 13px;
    color: #9a3412;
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
    background: #ffedd5;
    border-color: #fdba74;
    color: var(--tool-orange);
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
        <span class="pill">Concrete Mix Calculator</span>
    </nav>

    <h1>Concrete Mix Calculator</h1>
    <p class="tool-intro">
        Calculate precise ingredient quantities of Portland Cement, Sand (Fine Aggregate), Gravel (Coarse Aggregate), and Water for site-mixed concrete recipes.
    </p>

    <div class="tool-converter-card">
        <!-- Input Mode Tabs -->
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabByVolume" onclick="setMode('volume')">
                <i class="fas fa-cube"></i> By Total Volume (yd³ / m³)
            </button>
            <button class="tool-tab-btn" id="tabByDimensions" onclick="setMode('dimensions')">
                <i class="fas fa-ruler-combined"></i> By Slab Dimensions (L × W × T)
            </button>
        </div>

        <div class="tool-converter-body">
            <!-- Mode 1: Known Volume -->
            <div class="converter-grid" id="gridVolume">
                <div class="input-group">
                    <label class="input-label" for="volInput">Total Concrete Volume:</label>
                    <input type="number" id="volInput" class="number-input" value="1.0" min="0.1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="volUnit">Volume Unit:</label>
                    <select id="volUnit" class="select-input" onchange="calculate()">
                        <option value="yd3" selected>Cubic Yards (yd³)</option>
                        <option value="m3">Cubic Meters (m³)</option>
                        <option value="ft3">Cubic Feet (ft³)</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="input-label" for="mixRatio">Mix Design / Recipe:</label>
                    <select id="mixRatio" class="select-input" onchange="calculate()">
                        <option value="1:2:3" selected>1 : 2 : 3 (Standard 3,000 PSI - Driveways / Slabs)</option>
                        <option value="1:1.5:3">1 : 1.5 : 3 (Strong 3,500 PSI - Footings / Columns)</option>
                        <option value="1:2:4">1 : 2 : 4 (General 2,500 PSI - Foundations)</option>
                        <option value="1:3:3">1 : 3 : 3 (High Sand 2,500 PSI)</option>
                        <option value="1:1:2">1 : 1 : 2 (Ultra High 4,000+ PSI - Heavy Duty)</option>
                    </select>
                </div>
            </div>

            <!-- Mode 2: By Slab Dimensions -->
            <div class="converter-grid" id="gridDimensions" style="display: none;">
                <div class="input-group">
                    <label class="input-label" for="dimLen">Length (Feet):</label>
                    <input type="number" id="dimLen" class="number-input" value="12" min="0.1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="dimWid">Width (Feet):</label>
                    <input type="number" id="dimWid" class="number-input" value="10" min="0.1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="dimThick">Thickness (Inches):</label>
                    <input type="number" id="dimThick" class="number-input" value="4" min="1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="mixRatioDim">Mix Design / Recipe:</label>
                    <select id="mixRatioDim" class="select-input" onchange="calculate()">
                        <option value="1:2:3" selected>1 : 2 : 3 (Standard 3,000 PSI)</option>
                        <option value="1:1.5:3">1 : 1.5 : 3 (Strong 3,500 PSI)</option>
                        <option value="1:2:4">1 : 2 : 4 (General 2,500 PSI)</option>
                        <option value="1:1:2">1 : 1 : 2 (High Strength 4,000 PSI)</option>
                    </select>
                </div>
            </div>

            <!-- 4 Materials Breakdown Cards -->
            <div class="mix-components-grid">
                <!-- Cement -->
                <div class="mix-card cement">
                    <div class="comp-icon"><i class="fas fa-cubes-stacked"></i></div>
                    <div class="comp-name">Portland Cement</div>
                    <div class="comp-qty" id="resCementBags">5.8 Bags</div>
                    <div class="comp-sub" id="resCementWeight">544 lbs / 247 kg (94 lb bags)</div>
                </div>

                <!-- Sand -->
                <div class="mix-card sand">
                    <div class="comp-icon"><i class="fas fa-mountain"></i></div>
                    <div class="comp-name">Sand (Fine Aggregate)</div>
                    <div class="comp-qty" id="resSandWeight">1,280 lbs</div>
                    <div class="comp-sub" id="resSandVol">0.47 cu yd &bull; 0.64 tons</div>
                </div>

                <!-- Gravel -->
                <div class="mix-card gravel">
                    <div class="comp-icon"><i class="fas fa-gem"></i></div>
                    <div class="comp-name">Gravel (Coarse Stone)</div>
                    <div class="comp-qty" id="resGravelWeight">1,920 lbs</div>
                    <div class="comp-sub" id="resGravelVol">0.71 cu yd &bull; 0.96 tons</div>
                </div>

                <!-- Water -->
                <div class="mix-card water">
                    <div class="comp-icon"><i class="fas fa-droplet"></i></div>
                    <div class="comp-name">Mixing Water</div>
                    <div class="comp-qty" id="resWaterGallons">32 Gallons</div>
                    <div class="comp-sub" id="resWaterLitres">121 Liters (w/c ratio ≈ 0.5)</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-info-circle" style="font-size: 16px;"></i>
                <span id="formulaText">Standard 1:2:3 Mix Ratio consists of 1 Part Cement + 2 Parts Sand + 3 Parts Gravel by volume.</span>
            </div>

            <!-- Quick Recipe Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick Volume Targets:</span>
                <button type="button" class="quick-time-btn" onclick="setVol(0.5, 'yd3')">0.5 cu yd (Small Slab)</button>
                <button type="button" class="quick-time-btn" onclick="setVol(1.0, 'yd3')">1.0 cu yd (Standard Yard)</button>
                <button type="button" class="quick-time-btn" onclick="setVol(2.0, 'yd3')">2.0 cu yd (Patio Pour)</button>
                <button type="button" class="quick-time-btn" onclick="setVol(1.0, 'm3')">1.0 m³ (Metric Yard &bull; 1.31 yd³)</button>
                <button type="button" class="quick-time-btn" onclick="setVol(10, 'ft3')">10 cu ft (Small Mixer Batch)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: var(--tool-orange); margin-right: 6px;"></i> Concrete Mix Ratio &amp; Strength Reference Guide
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Standard volumetric proportioning guide for on-site concrete mixing:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Mix Ratio (C:S:G)</th>
                        <th>Nominal Grade</th>
                        <th>28-Day Strength (PSI)</th>
                        <th>Cement per yd³</th>
                        <th>Typical Application</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>1 : 1 : 2</td><td>M25</td><td>4,000+ PSI</td><td>7.5 bags (94 lb)</td><td>Heavy-duty industrial floors, chemical containment</td></tr>
                    <tr><td>1 : 1.5 : 3</td><td>M20</td><td>3,500 PSI</td><td>6.6 bags (94 lb)</td><td>Structural beams, columns, suspended slabs</td></tr>
                    <tr><td>1 : 2 : 3</td><td>M15 / Standard</td><td>3,000 PSI</td><td>5.8 bags (94 lb)</td><td>Driveways, patios, sidewalks, garage slabs</td></tr>
                    <tr><td>1 : 2 : 4</td><td>M15</td><td>2,500 PSI</td><td>5.0 bags (94 lb)</td><td>Standard residential footings, retaining walls</td></tr>
                    <tr><td>1 : 3 : 6</td><td>M10 / Lean</td><td>1,500 PSI</td><td>3.5 bags (94 lb)</td><td>Mud slabs, blindings, non-structural levelling</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentMode = 'volume';

function setMode(mode) {
    currentMode = mode;
    document.getElementById('tabByVolume').classList.toggle('active', mode === 'volume');
    document.getElementById('tabByDimensions').classList.toggle('active', mode === 'dimensions');

    document.getElementById('gridVolume').style.display = mode === 'volume' ? 'grid' : 'none';
    document.getElementById('gridDimensions').style.display = mode === 'dimensions' ? 'grid' : 'none';

    calculate();
}

function calculate() {
    let cuYards = 0;
    let ratioStr = '1:2:3';

    if (currentMode === 'volume') {
        const val = parseFloat(document.getElementById('volInput').value) || 0;
        const unit = document.getElementById('volUnit').value;
        ratioStr = document.getElementById('mixRatio').value;

        if (unit === 'yd3') {
            cuYards = val;
        } else if (unit === 'm3') {
            cuYards = val * 1.30795;
        } else if (unit === 'ft3') {
            cuYards = val / 27;
        }
    } else {
        const l = parseFloat(document.getElementById('dimLen').value) || 0;
        const w = parseFloat(document.getElementById('dimWid').value) || 0;
        const t = parseFloat(document.getElementById('dimThick').value) || 0;
        ratioStr = document.getElementById('mixRatioDim').value;

        const cuFt = l * w * (t / 12);
        cuYards = (cuFt * 1.10) / 27; // includes 10% waste for dimension mode
    }

    // Concrete mix volumetric and mass components per cubic yard:
    // Standard total dry mass per 1 cu yard ≈ 3,850 - 4,000 lbs
    // Ratio breakdown (Cement : Sand : Gravel)
    let parts = ratioStr.split(':').map(Number);
    let cPart = parts[0], sPart = parts[1], gPart = parts[2];
    let totalParts = cPart + sPart + gPart;

    // Cement bags (94 lbs each) per cubic yard baseline
    // 1:2:3 = 5.8 bags, 1:1.5:3 = 6.6 bags, 1:2:4 = 5.0 bags, 1:1:2 = 7.5 bags
    let baseBagsPerYard = 5.8;
    if (ratioStr === '1:1.5:3') baseBagsPerYard = 6.6;
    else if (ratioStr === '1:2:4') baseBagsPerYard = 5.0;
    else if (ratioStr === '1:1:2') baseBagsPerYard = 7.5;
    else if (ratioStr === '1:3:3') baseBagsPerYard = 5.0;

    let totalCementBags = cuYards * baseBagsPerYard;
    let cementLbs = totalCementBags * 94;
    let cementKg = cementLbs * 0.453592;

    // Sand and Gravel based on mix proportions
    // In a 1:2:3 mix, Sand is 2x cement volume, Gravel is 3x cement volume
    let sandLbs = cementLbs * (sPart / cPart) * 1.15; // density factored
    let gravelLbs = cementLbs * (gPart / cPart) * 1.20;

    let sandYards = sandLbs / 2700; // ~2700 lbs per cu yd dry sand
    let gravelYards = gravelLbs / 2700;

    // Water: Water-Cement ratio ≈ 0.50 (around 5.5 to 6 gallons per 94lb bag)
    let waterGallons = totalCementBags * 5.5;
    let waterLitres = waterGallons * 3.78541;

    document.getElementById('resCementBags').innerText = `${totalCementBags.toFixed(1)} Bags`;
    document.getElementById('resCementWeight').innerText = `${Math.round(cementLbs).toLocaleString()} lbs / ${Math.round(cementKg).toLocaleString()} kg (94 lb bags)`;

    document.getElementById('resSandWeight').innerText = `${Math.round(sandLbs).toLocaleString()} lbs`;
    document.getElementById('resSandVol').innerText = `${sandYards.toFixed(2)} cu yd \u2022 ${(sandLbs / 2000).toFixed(2)} tons`;

    document.getElementById('resGravelWeight').innerText = `${Math.round(gravelLbs).toLocaleString()} lbs`;
    document.getElementById('resGravelVol').innerText = `${gravelYards.toFixed(2)} cu yd \u2022 ${(gravelLbs / 2000).toFixed(2)} tons`;

    document.getElementById('resWaterGallons').innerText = `${Math.round(waterGallons)} Gallons`;
    document.getElementById('resWaterLitres').innerText = `${Math.round(waterLitres)} Liters (w/c ratio ≈ 0.5)`;

    document.getElementById('formulaText').innerHTML = `Recipe [${ratioStr}]: For <strong>${cuYards.toFixed(2)} yd³</strong> concrete, mix <strong>${totalCementBags.toFixed(1)} bags cement</strong>, <strong>${Math.round(sandLbs).toLocaleString()} lbs sand</strong>, <strong>${Math.round(gravelLbs).toLocaleString()} lbs gravel</strong>, and <strong>${Math.round(waterGallons)} gal water</strong>.`;
}

function setVol(val, unit) {
    setMode('volume');
    document.getElementById('volInput').value = val;
    document.getElementById('volUnit').value = unit;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
