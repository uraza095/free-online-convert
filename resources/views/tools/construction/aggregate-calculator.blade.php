@extends('layouts.app', [
    'title' => 'Aggregate Calculator - Crushed Stone, Gravel & Sand Estimator in Tons & Yards',
    'meta_description' => 'Calculate aggregate quantities in tons, cubic yards, and cubic meters for crushed stone, gravel, road base, rip-rap, and asphalt aggregate projects.',
    'platforms' => $platforms
])

@section('content')
<style>
:root {
    --tool-slate-dark: #334155;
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
        <span class="pill">Aggregate Calculator</span>
    </nav>

    <h1>Aggregate Calculator</h1>
    <p class="tool-intro">
        Estimate total aggregate tonnage, cubic yards, and cubic meters for crushed limestone, road base (crusher run), subbase gravel, rip-rap, and asphalt aggregate projects.
    </p>

    <div class="tool-converter-card">
        <!-- Structural Shape Tabs -->
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabRect" onclick="setShape('rect')">
                <i class="fas fa-vector-square"></i> Rectangular Bed / Road Base
            </button>
            <button class="tool-tab-btn" id="tabCircular" onclick="setShape('circular')">
                <i class="fas fa-circle-dot"></i> Circular / Round Footprint
            </button>
            <button class="tool-tab-btn" id="tabTrench" onclick="setShape('trench')">
                <i class="fas fa-arrows-left-right-to-line"></i> Trench / Pipeline Backfill
            </button>
        </div>

        <div class="tool-converter-body">
            <!-- Mode 1: Rectangular Form -->
            <div class="converter-grid" id="gridRect">
                <div class="input-group">
                    <label class="input-label" for="rectLen">Length (Feet):</label>
                    <input type="number" id="rectLen" class="number-input" value="40" min="0.1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="rectWid">Width (Feet):</label>
                    <input type="number" id="rectWid" class="number-input" value="15" min="0.1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="rectDepth">Compacted Depth (Inches):</label>
                    <input type="number" id="rectDepth" class="number-input" value="4" min="0.5" step="any" oninput="calculate()">
                </div>
            </div>

            <!-- Mode 2: Circular Form -->
            <div class="converter-grid" id="gridCircular" style="display: none;">
                <div class="input-group">
                    <label class="input-label" for="circDiam">Diameter (Feet):</label>
                    <input type="number" id="circDiam" class="number-input" value="20" min="0.1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="circDepth">Compacted Depth (Inches):</label>
                    <input type="number" id="circDepth" class="number-input" value="4" min="0.5" step="any" oninput="calculate()">
                </div>
            </div>

            <!-- Mode 3: Trench Form -->
            <div class="converter-grid" id="gridTrench" style="display: none;">
                <div class="input-group">
                    <label class="input-label" for="trenchLen">Trench Length (Feet):</label>
                    <input type="number" id="trenchLen" class="number-input" value="100" min="0.1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="trenchWid">Trench Width (Inches):</label>
                    <input type="number" id="trenchWid" class="number-input" value="24" min="1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="trenchDepth">Aggregate Depth (Inches):</label>
                    <input type="number" id="trenchDepth" class="number-input" value="12" min="1" step="any" oninput="calculate()">
                </div>
            </div>

            <!-- Material Spec & Pricing -->
            <div class="converter-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
                <div class="input-group">
                    <label class="input-label" for="aggType">Aggregate Grade / Material:</label>
                    <select id="aggType" class="select-input" onchange="calculate()">
                        <option value="2700" selected>Crushed Stone #57 / Limestone (~2,700 lbs/yd³ / 1.35 tons)</option>
                        <option value="2970">Crusher Run / Road Base / DGA (~2,970 lbs/yd³ / 1.48 tons)</option>
                        <option value="2500">Clean Pea Gravel / Drain Rock (~2,500 lbs/yd³ / 1.25 tons)</option>
                        <option value="2800">Coarse Concrete Aggregate (~2,800 lbs/yd³ / 1.40 tons)</option>
                        <option value="3100">Heavy Rip-Rap Stone (~3,100 lbs/yd³ / 1.55 tons)</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="input-label" for="pricePerTon">Cost per Ton ($):</label>
                    <input type="number" id="pricePerTon" class="number-input" value="38" min="0" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="wastePct">Compaction / Waste Factor (%):</label>
                    <select id="wastePct" class="select-input" onchange="calculate()">
                        <option value="0">0% (Theoretical Net)</option>
                        <option value="5">5% Extra</option>
                        <option value="10" selected>10% Extra (Standard Compaction Buffer)</option>
                        <option value="15">15% Extra (Heavy Subgrade Settlement)</option>
                    </select>
                </div>
            </div>

            
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_69bc39f8" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Aggregate
            </button>
            <button type="button" id="btnResetTool_69bc39f8" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
            <div class="hero-result-card">
                <div class="hero-result-title">Total Aggregate Required</div>
                <div class="hero-result-value" id="resTons">11.00 Tons</div>
                <div class="hero-result-sub" id="resSummary">Volume: 8.15 cu yd (220.00 cu ft) &bull; 6.23 cu meters &bull; Est. Quarry Cost: $418.00</div>
            </div>

            <!-- Multi-Unit Metrics Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini">
                    <div class="r-label">Tons (Short Tons)</div>
                    <div class="r-val" id="valTons" style="color: #0284c7;">11.00 Tons</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Cubic Yards (yd³)</div>
                    <div class="r-val" id="valYards">8.15 yd³</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Metric Tonnes</div>
                    <div class="r-val" id="valMetricTons">9.98 Tonnes</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Est. Quarry Cost</div>
                    <div class="r-val" id="valCost">$418.00</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="font-size: 16px;"></i>
                <span id="formulaText">Volume Calculation: <strong>(40 ft &times; 15 ft &times; 0.333 ft) &divide; 27 + 10% compaction = 8.15 cu yd &bull; 11.00 Tons</strong></span>
            </div>

            <!-- Quick Project Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Common Jobs:</span>
                <button type="button" class="quick-time-btn" onclick="setRectPreset(20, 10, 4)">20x10 Shed Base (4" depth &bull; ~3.7 tons)</button>
                <button type="button" class="quick-time-btn" onclick="setRectPreset(50, 10, 4)">50x10 Driveway Base (4" depth &bull; ~9.2 tons)</button>
                <button type="button" class="quick-time-btn" onclick="setRectPreset(100, 12, 6)">100x12 Private Road (6" base &bull; ~33 tons)</button>
                <button type="button" class="quick-time-btn" onclick="setTrenchPreset(50, 18, 12)">50 ft Utility Trench (18"w &times; 12"d &bull; ~4.2 tons)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #334155; margin-right: 6px;"></i> Common Aggregate Classification &amp; Density Reference
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Standard aggregate bulk weights per cubic yard for civil engineering and site grading:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Aggregate Type</th>
                        <th>Nominal Size</th>
                        <th>Lbs per Cu Yd</th>
                        <th>Tons per Cu Yd</th>
                        <th>Typical Application</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>#57 Crushed Limestone</td><td>1/2" to 1" Clean</td><td>2,700 lbs</td><td>1.35 Tons</td><td>Concrete mix, French drains, driveways</td></tr>
                    <tr><td>Crusher Run / DGA / 21A</td><td>3/4" down to Fines</td><td>2,970 lbs</td><td>1.48 Tons</td><td>Driveway subbase, paver subgrade compaction</td></tr>
                    <tr><td>#4 Crushed Stone</td><td>1.5" to 2.5"</td><td>2,600 lbs</td><td>1.30 Tons</td><td>Construction entrances, heavy drainage</td></tr>
                    <tr><td>#8 Pea Gravel</td><td>3/8" Clean Round</td><td>2,500 lbs</td><td>1.25 Tons</td><td>Landscaping paths, pipe bedding, exposed aggregate</td></tr>
                    <tr><td>Rip-Rap (Class 1-3)</td><td>4" to 12" Heavy Rock</td><td>3,100 lbs</td><td>1.55 Tons</td><td>Erosion control, shorelines, ditch stabilization</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentShape = 'rect';

function setShape(shape) {
    currentShape = shape;
    ['rect', 'circular', 'trench'].forEach(s => {
        const tab = document.getElementById('tab' + s.charAt(0).toUpperCase() + s.slice(1));
        const grid = document.getElementById('grid' + s.charAt(0).toUpperCase() + s.slice(1));
        if (tab) tab.classList.toggle('active', s === shape);
        if (grid) grid.style.display = s === shape ? 'grid' : 'none';
    });
    calculate();
}

function calculate() {
    let cuFt = 0;
    const wastePct = (parseFloat(document.getElementById('wastePct').value) || 0) / 100;
    const densityLbs = parseFloat(document.getElementById('aggType').value) || 2700;
    const tonPrice = parseFloat(document.getElementById('pricePerTon').value) || 0;

    if (currentShape === 'rect') {
        const l = parseFloat(document.getElementById('rectLen').value) || 0;
        const w = parseFloat(document.getElementById('rectWid').value) || 0;
        const d = parseFloat(document.getElementById('rectDepth').value) || 0;
        cuFt = l * w * (d / 12);
        document.getElementById('formulaText').innerHTML = `Volume Calculation: <strong>(${l} ft &times; ${w} ft &times; ${(d/12).toFixed(3)} ft) + ${(wastePct*100)}% compaction</strong>`;
    } else if (currentShape === 'circular') {
        const diam = parseFloat(document.getElementById('circDiam').value) || 0;
        const d = parseFloat(document.getElementById('circDepth').value) || 0;
        const r = diam / 2;
        cuFt = Math.PI * r * r * (d / 12);
        document.getElementById('formulaText').innerHTML = `Volume Calculation: <strong>(&pi; &times; ${r}² &times; ${(d/12).toFixed(3)} ft) + ${(wastePct*100)}% compaction</strong>`;
    } else if (currentShape === 'trench') {
        const l = parseFloat(document.getElementById('trenchLen').value) || 0;
        const w = parseFloat(document.getElementById('trenchWid').value) || 0;
        const d = parseFloat(document.getElementById('trenchDepth').value) || 0;
        cuFt = l * (w / 12) * (d / 12);
        document.getElementById('formulaText').innerHTML = `Volume Calculation: <strong>(${l} ft &times; ${(w/12).toFixed(3)} ft &times; ${(d/12).toFixed(3)} ft) + ${(wastePct*100)}% compaction</strong>`;
    }

    const totalCuFt = cuFt * (1 + wastePct);
    const cuYds = totalCuFt / 27;
    const cuMeters = totalCuFt * 0.0283168;

    const totalLbs = cuYds * densityLbs;
    const shortTons = totalLbs / 2000;
    const metricTonnes = totalLbs * 0.000453592;
    const totalCost = shortTons * tonPrice;

    document.getElementById('resTons').innerText = `${shortTons.toFixed(2)} Tons`;
    document.getElementById('resSummary').innerText = `Volume: ${cuYds.toFixed(2)} cu yd (${totalCuFt.toFixed(2)} cu ft) \u2022 ${cuMeters.toFixed(2)} cu meters \u2022 Est. Quarry Cost: $${totalCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

    document.getElementById('valTons').innerText = `${shortTons.toFixed(2)} Tons`;
    document.getElementById('valYards').innerText = `${cuYds.toFixed(2)} yd³`;
    document.getElementById('valMetricTons').innerText = `${metricTonnes.toFixed(2)} Tonnes`;
    document.getElementById('valCost').innerText = `$${totalCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
}

function setRectPreset(l, w, d) {
    setShape('rect');
    document.getElementById('rectLen').value = l;
    document.getElementById('rectWid').value = w;
    document.getElementById('rectDepth').value = d;
    calculate();
}

function setTrenchPreset(l, w, d) {
    setShape('trench');
    document.getElementById('trenchLen').value = l;
    document.getElementById('trenchWid').value = w;
    document.getElementById('trenchDepth').value = d;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_69bc39f8');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_69bc39f8');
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
