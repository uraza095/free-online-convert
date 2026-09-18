@extends('layouts.app', [
    'title' => 'Sand Calculator - Tons, Cubic Yards & Bags for Landscaping & Construction',
    'meta_description' => 'Calculate how much sand you need in tons, cubic yards, cubic meters, and 50lb bags for pavers, masonry, concrete, sandboxes, and landscaping.',
    'platforms' => $platforms
])

@section('content')
<style>
:root {
    --tool-amber: #d97706;
    --tool-amber-hover: #b45309;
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
    color: var(--tool-amber);
    background: rgba(255, 255, 255, 0.6);
}

.tool-tab-btn.active {
    background: #ffffff;
    color: var(--tool-amber);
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
    border-color: var(--tool-amber);
    box-shadow: 0 0 0 3px rgba(217, 119, 6, 0.12);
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
    color: #fbbf24;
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
    background: #fefce8;
    border: 1px solid #fef08a;
    border-radius: 10px;
    padding: 12px 16px;
    font-size: 13px;
    color: #854d0e;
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
    background: #fef3c7;
    border-color: #fde68a;
    color: var(--tool-amber);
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
        <span class="pill">Sand Calculator</span>
    </nav>

    <h1>Sand Calculator</h1>
    <p class="tool-intro">
        Calculate exact sand quantities needed in tons, cubic yards ($\text{yd}^3$), cubic meters ($\text{m}^3$), and 50 lb bags for pavers, sandboxes, masonry, and landscaping beds.
    </p>

    <div class="tool-converter-card">
        <!-- Shape Selection Tabs -->
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabRect" onclick="setShape('rect')">
                <i class="fas fa-vector-square"></i> Rectangular Area (L &times; W)
            </button>
            <button class="tool-tab-btn" id="tabCircle" onclick="setShape('circle')">
                <i class="fas fa-circle-dot"></i> Circular / Round Area (D &times; H)
            </button>
            <button class="tool-tab-btn" id="tabPaver" onclick="setShape('paver')">
                <i class="fas fa-border-all"></i> Paver Base / Bedding Layer
            </button>
        </div>

        <div class="tool-converter-body">
            <!-- Mode 1: Rectangular Form -->
            <div class="converter-grid" id="gridRect">
                <div class="input-group">
                    <label class="input-label" for="rectLen">Length (Feet):</label>
                    <input type="number" id="rectLen" class="number-input" value="15" min="0.1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="rectWid">Width (Feet):</label>
                    <input type="number" id="rectWid" class="number-input" value="10" min="0.1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="rectDepth">Sand Depth (Inches):</label>
                    <input type="number" id="rectDepth" class="number-input" value="2" min="0.25" step="any" oninput="calculate()">
                </div>
            </div>

            <!-- Mode 2: Circular Form -->
            <div class="converter-grid" id="gridCircle" style="display: none;">
                <div class="input-group">
                    <label class="input-label" for="circDiam">Diameter (Feet):</label>
                    <input type="number" id="circDiam" class="number-input" value="10" min="0.1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="circDepth">Sand Depth (Inches):</label>
                    <input type="number" id="circDepth" class="number-input" value="3" min="0.25" step="any" oninput="calculate()">
                </div>
            </div>

            <!-- Mode 3: Paver Form -->
            <div class="converter-grid" id="gridPaver" style="display: none;">
                <div class="input-group">
                    <label class="input-label" for="paverArea">Total Patio / Driveway Area (Sq Ft):</label>
                    <input type="number" id="paverArea" class="number-input" value="250" min="1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="paverSandType">Sand Application Type:</label>
                    <select id="paverSandType" class="select-input" onchange="calculate()">
                        <option value="bedding" selected>1" Paver Bedding Sand (Standard)</option>
                        <option value="polymeric">Polymeric Joint Sand Only (~0.15 lbs/sq ft)</option>
                        <option value="both">Both (1" Bedding Sand + Joint Sand)</option>
                    </select>
                </div>
            </div>

            <!-- Sand Density, Waste & Cost -->
            <div class="converter-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
                <div class="input-group">
                    <label class="input-label" for="sandType">Sand Type / Moisture Density:</label>
                    <select id="sandType" class="select-input" onchange="calculate()">
                        <option value="2700" selected>Dry Mason / Concrete Sand (~2,700 lbs/yd³ / 1.35 tons)</option>
                        <option value="2600">Dry Play Sand (~2,600 lbs/yd³ / 1.30 tons)</option>
                        <option value="3000">Damp / Wet Sand (~3,000 lbs/yd³ / 1.50 tons)</option>
                        <option value="2800">Coarse Washed Sharp Sand (~2,800 lbs/yd³)</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="input-label" for="costPerTon">Price per Ton ($):</label>
                    <input type="number" id="costPerTon" class="number-input" value="45" min="0" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="wastePct">Safety / Compaction Margin (%):</label>
                    <select id="wastePct" class="select-input" onchange="calculate()">
                        <option value="0">0% (Exact Volume)</option>
                        <option value="5">5% Extra</option>
                        <option value="10" selected>10% Extra (Standard Compaction Buffer)</option>
                        <option value="15">15% Extra</option>
                    </select>
                </div>
            </div>

            
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_b28bbe9d" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Sand
            </button>
            <button type="button" id="btnResetTool_b28bbe9d" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
            <div class="hero-result-card">
                <div class="hero-result-title">Total Sand Required</div>
                <div class="hero-result-value" id="resTons">1.37 Tons</div>
                <div class="hero-result-sub" id="resSummary">Volume: 1.02 cu yd (27.50 cu ft) &bull; 55 Bags (50 lb) &bull; Est. Bulk Material Cost: $61.65</div>
            </div>

            <!-- Multi-Unit Metrics Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini">
                    <div class="r-label">Tons of Sand</div>
                    <div class="r-val" id="valTons" style="color: var(--tool-amber);">1.37 Tons</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Cubic Yards (yd³)</div>
                    <div class="r-val" id="valYards">1.02 yd³</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">50 lb Retail Bags</div>
                    <div class="r-val" id="valBags50">55 Bags</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Cubic Meters (m³)</div>
                    <div class="r-val" id="valMeters">0.78 m³</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="font-size: 16px;"></i>
                <span id="formulaText">Volume Calculation: <strong>(15 ft &times; 10 ft &times; 0.167 ft) &divide; 27 + 10% compaction = 1.02 cu yd &bull; 1.37 Tons</strong></span>
            </div>

            <!-- Quick Project Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Common Jobs:</span>
                <button type="button" class="quick-time-btn" onclick="setPresetRect(5, 5, 6)">5x5 Children's Sandbox (6" depth &bull; ~17 bags)</button>
                <button type="button" class="quick-time-btn" onclick="setPresetRect(10, 10, 1)">10x10 Paver Base (1" layer &bull; ~0.4 ton)</button>
                <button type="button" class="quick-time-btn" onclick="setPresetRect(20, 10, 2)">20x10 Walkway Base (2" layer &bull; ~1.8 tons)</button>
                <button type="button" class="quick-time-btn" onclick="setPresetCirc(12, 2)">12 ft Round Pool Base (2" depth &bull; ~1.0 ton)</button>
                <button type="button" class="quick-time-btn" onclick="setPresetCirc(15, 2)">15 ft Round Pool Base (2" depth &bull; ~1.6 tons)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: var(--tool-amber); margin-right: 6px;"></i> Sand Coverage &amp; Weight Reference Table (10% Compaction Factored)
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">General sand coverage chart for various surface areas and layer thicknesses:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Area (Sq Feet)</th>
                        <th>1-Inch Layer (Tons / Bags)</th>
                        <th>2-Inch Layer (Tons / Bags)</th>
                        <th>3-Inch Layer (Tons / Bags)</th>
                        <th>Typical Application</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>25 sq ft</td><td>0.11 Tons (5 Bags)</td><td>0.23 Tons (9 Bags)</td><td>0.34 Tons (14 Bags)</td><td>Small sandbox, garden post setting</td></tr>
                    <tr><td>50 sq ft</td><td>0.23 Tons (9 Bags)</td><td>0.46 Tons (19 Bags)</td><td>0.69 Tons (28 Bags)</td><td>Garden path, step leveling</td></tr>
                    <tr><td>100 sq ft</td><td>0.46 Tons (19 Bags)</td><td>0.92 Tons (37 Bags)</td><td>1.38 Tons (55 Bags)</td><td>Small patio bedding layer</td></tr>
                    <tr><td>200 sq ft</td><td>0.92 Tons (37 Bags)</td><td>1.84 Tons (74 Bags)</td><td>2.75 Tons (110 Bags)</td><td>Standard paver patio base</td></tr>
                    <tr><td>500 sq ft</td><td>2.29 Tons (Bulk)</td><td>4.59 Tons (Bulk)</td><td>6.88 Tons (Bulk)</td><td>Large backyard patio or pool base</td></tr>
                    <tr><td>1,000 sq ft</td><td>4.59 Tons (Bulk)</td><td>9.17 Tons (Bulk)</td><td>13.76 Tons (Bulk)</td><td>Full paver driveway installation</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentShape = 'rect';

function setShape(shape) {
    currentShape = shape;
    ['rect', 'circle', 'paver'].forEach(s => {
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
    const densityLbsPerYard = parseFloat(document.getElementById('sandType').value) || 2700;
    const pricePerTon = parseFloat(document.getElementById('costPerTon').value) || 0;

    if (currentShape === 'rect') {
        const l = parseFloat(document.getElementById('rectLen').value) || 0;
        const w = parseFloat(document.getElementById('rectWid').value) || 0;
        const d = parseFloat(document.getElementById('rectDepth').value) || 0;
        cuFt = l * w * (d / 12);
        document.getElementById('formulaText').innerHTML = `Calculation: <strong>(${l} ft &times; ${w} ft &times; ${(d/12).toFixed(3)} ft) + ${(wastePct*100)}% compaction buffer</strong>`;
    } else if (currentShape === 'circle') {
        const diam = parseFloat(document.getElementById('circDiam').value) || 0;
        const d = parseFloat(document.getElementById('circDepth').value) || 0;
        const r = diam / 2;
        cuFt = Math.PI * r * r * (d / 12);
        document.getElementById('formulaText').innerHTML = `Calculation: <strong>(&pi; &times; ${r}² &times; ${(d/12).toFixed(3)} ft) + ${(wastePct*100)}% compaction buffer</strong>`;
    } else if (currentShape === 'paver') {
        const area = parseFloat(document.getElementById('paverArea').value) || 0;
        const pType = document.getElementById('paverSandType').value;
        if (pType === 'bedding') {
            cuFt = area * (1 / 12); // 1 inch
        } else if (pType === 'polymeric') {
            // ~0.15 lbs/sq ft
            const polyLbs = area * 0.15;
            cuFt = (polyLbs / densityLbsPerYard) * 27;
        } else if (pType === 'both') {
            cuFt = (area * (1 / 12)) + ((area * 0.15 / densityLbsPerYard) * 27);
        }
        document.getElementById('formulaText').innerHTML = `Calculation: Paver Area: <strong>${area} sq ft</strong> for <strong>${pType}</strong> application + ${(wastePct*100)}% waste.`;
    }

    const totalCuFt = cuFt * (1 + wastePct);
    const cuYards = totalCuFt / 27;
    const cuMeters = totalCuFt * 0.0283168;

    const totalLbs = cuYards * densityLbsPerYard;
    const totalTons = totalLbs / 2000;
    const bags50 = Math.ceil(totalLbs / 50);
    const totalCost = totalTons * pricePerTon;

    document.getElementById('resTons').innerText = `${totalTons.toFixed(2)} Tons`;
    document.getElementById('resSummary').innerText = `Volume: ${cuYards.toFixed(2)} cu yd (${totalCuFt.toFixed(2)} cu ft) \u2022 ${bags50} Bags (50 lb) \u2022 Est. Bulk Cost: $${totalCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

    document.getElementById('valTons').innerText = `${totalTons.toFixed(2)} Tons`;
    document.getElementById('valYards').innerText = `${cuYards.toFixed(2)} yd³`;
    document.getElementById('valBags50').innerText = `${bags50} Bags`;
    document.getElementById('valMeters').innerText = `${cuMeters.toFixed(2)} m³`;
}

function setPresetRect(l, w, d) {
    setShape('rect');
    document.getElementById('rectLen').value = l;
    document.getElementById('rectWid').value = w;
    document.getElementById('rectDepth').value = d;
    calculate();
}

function setPresetCirc(diam, d) {
    setShape('circle');
    document.getElementById('circDiam').value = diam;
    document.getElementById('circDepth').value = d;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_b28bbe9d');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_b28bbe9d');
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
