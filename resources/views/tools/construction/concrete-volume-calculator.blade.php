@extends('layouts.app', [
    'title' => 'Concrete Volume Calculator - Cubic Yards & Meters Estimator',
    'meta_description' => 'Calculate concrete volume in cubic yards, cubic meters, cubic feet, and premix bags for slabs, footings, round piers, stairs, and curbed gutters.',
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
    grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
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

/* Primary Hero Result */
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
    color: #fb923c;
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
        <span class="pill">Concrete Volume Calculator</span>
    </nav>

    <h1>Concrete Volume Calculator</h1>
    <p class="tool-intro">
        Calculate precise concrete volume in cubic yards ($\text{yd}^3$), cubic meters ($\text{m}^3$), and cubic feet ($\text{ft}^3$) for slabs, footings, round piers, and stairs with waste factoring.
    </p>

    <div class="tool-converter-card">
        <!-- Structural Shape Tabs -->
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabSlab" onclick="setShape('slab')">
                <i class="fas fa-vector-square"></i> Slab / Patio / Driveway
            </button>
            <button class="tool-tab-btn" id="tabFooting" onclick="setShape('footing')">
                <i class="fas fa-border-all"></i> Wall Footing / Trench
            </button>
            <button class="tool-tab-btn" id="tabColumn" onclick="setShape('column')">
                <i class="fas fa-circle-dot"></i> Round Column / Sonotube
            </button>
            <button class="tool-tab-btn" id="tabStairs" onclick="setShape('stairs')">
                <i class="fas fa-stairs"></i> Concrete Stairs / Steps
            </button>
        </div>

        <div class="tool-converter-body">
            <!-- Mode 1: Slab Form -->
            <div class="converter-grid" id="gridSlab">
                <div class="input-group">
                    <label class="input-label" for="slabLen">Length (Feet):</label>
                    <input type="number" id="slabLen" class="number-input" value="20" min="0.1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="slabWid">Width (Feet):</label>
                    <input type="number" id="slabWid" class="number-input" value="12" min="0.1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="slabThick">Thickness (Inches):</label>
                    <input type="number" id="slabThick" class="number-input" value="4" min="0.5" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="slabQty">Quantity of Slabs:</label>
                    <input type="number" id="slabQty" class="number-input" value="1" min="1" step="1" oninput="calculate()">
                </div>
            </div>

            <!-- Mode 2: Footing Form -->
            <div class="converter-grid" id="gridFooting" style="display: none;">
                <div class="input-group">
                    <label class="input-label" for="footLen">Total Trench Length (Feet):</label>
                    <input type="number" id="footLen" class="number-input" value="60" min="0.1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="footWid">Footing Width (Inches):</label>
                    <input type="number" id="footWid" class="number-input" value="16" min="1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="footDepth">Footing Depth (Inches):</label>
                    <input type="number" id="footDepth" class="number-input" value="12" min="1" step="any" oninput="calculate()">
                </div>
            </div>

            <!-- Mode 3: Column Form -->
            <div class="converter-grid" id="gridColumn" style="display: none;">
                <div class="input-group">
                    <label class="input-label" for="colDiam">Diameter (Inches):</label>
                    <input type="number" id="colDiam" class="number-input" value="12" min="1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="colHeight">Height / Depth (Feet):</label>
                    <input type="number" id="colHeight" class="number-input" value="4" min="0.1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="colQty">Number of Columns / Piers:</label>
                    <input type="number" id="colQty" class="number-input" value="6" min="1" step="1" oninput="calculate()">
                </div>
            </div>

            <!-- Mode 4: Stairs Form -->
            <div class="converter-grid" id="gridStairs" style="display: none;">
                <div class="input-group">
                    <label class="input-label" for="stairSteps">Number of Steps:</label>
                    <input type="number" id="stairSteps" class="number-input" value="4" min="1" step="1" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="stairWidth">Step Width (Feet):</label>
                    <input type="number" id="stairWidth" class="number-input" value="4" min="0.5" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="stairRiser">Riser Height (Inches):</label>
                    <input type="number" id="stairRiser" class="number-input" value="7" min="1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="stairTread">Tread Depth (Inches):</label>
                    <input type="number" id="stairTread" class="number-input" value="11" min="1" step="any" oninput="calculate()">
                </div>
            </div>

            <!-- Waste and Cost Adjustments -->
            <div class="converter-grid" style="grid-template-columns: 1fr 1fr;">
                <div class="input-group">
                    <label class="input-label" for="wastePct">Safety / Waste Factor:</label>
                    <select id="wastePct" class="select-input" onchange="calculate()">
                        <option value="0">0% (Exact Theoretical Net)</option>
                        <option value="5">5% Extra</option>
                        <option value="10" selected>10% Extra (Standard Recommended)</option>
                        <option value="15">15% Extra (Uneven Excavation)</option>
                        <option value="20">20% Extra (Rocky / Rough Subgrade)</option>
                    </select>
                </div>
                <div class="input-group">
                    <label class="input-label" for="pricePerYd">Ready-Mix Cost per Cubic Yard ($):</label>
                    <input type="number" id="pricePerYd" class="number-input" value="140" min="0" step="any" oninput="calculate()">
                </div>
            </div>

            
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_e491d5dc" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Concrete Volume
            </button>
            <button type="button" id="btnResetTool_e491d5dc" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
            <div class="hero-result-card">
                <div class="hero-result-title">Total Concrete Volume Required</div>
                <div class="hero-result-value" id="resYards">3.26 cu yd</div>
                <div class="hero-result-sub" id="resSummary">Total Volume: 88.00 cu ft &bull; 2.49 cu meters &bull; Est. Ready-Mix Truck Cost: $456.40</div>
            </div>

            <!-- Multi-Metric Mini Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini">
                    <div class="r-label">Cubic Yards (yd³)</div>
                    <div class="r-val" id="stYards" style="color: var(--tool-orange);">3.26 yd³</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Cubic Meters (m³)</div>
                    <div class="r-val" id="stMeters">2.49 m³</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">80 lb Bags</div>
                    <div class="r-val" id="stBags80">147 Bags</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">60 lb Bags</div>
                    <div class="r-val" id="stBags60">196 Bags</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="font-size: 16px;"></i>
                <span id="formulaText">Calculation: <strong>(20 ft &times; 12 ft &times; 0.333 ft) &divide; 27 + 10% waste = 3.26 Cubic Yards</strong></span>
            </div>

            <!-- Quick Project Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Common Pour Presets:</span>
                <button type="button" class="quick-time-btn" onclick="setSlabPreset(10, 10, 4)">10x10 Patio (4" slab &bull; 1.36 yd³)</button>
                <button type="button" class="quick-time-btn" onclick="setSlabPreset(12, 12, 4)">12x12 Shed Base (4" slab &bull; 1.96 yd³)</button>
                <button type="button" class="quick-time-btn" onclick="setSlabPreset(20, 20, 4)">20x20 2-Car Garage (4" slab &bull; 5.43 yd³)</button>
                <button type="button" class="quick-time-btn" onclick="setSlabPreset(50, 10, 5)">50x10 Driveway (5" slab &bull; 8.49 yd³)</button>
                <button type="button" class="quick-time-btn" onclick="setColPreset(12, 4, 4)">4 Deck Piers (12" Sonotube &bull; 0.47 yd³)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: var(--tool-orange); margin-right: 6px;"></i> Concrete Slab Volume &amp; Bag Estimation Chart (4-Inch Depth)
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick estimation table for standard 4-inch deep concrete slabs with 10% safety margin included:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Slab Dimensions</th>
                        <th>Square Footage</th>
                        <th>Cubic Yards (yd³)</th>
                        <th>Cubic Meters (m³)</th>
                        <th>80 lb Bags</th>
                        <th>60 lb Bags</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>6 ft &times; 6 ft</td><td>36 sq ft</td><td>0.49 yd³</td><td>0.37 m³</td><td>22 Bags</td><td>30 Bags</td></tr>
                    <tr><td>8 ft &times; 8 ft</td><td>64 sq ft</td><td>0.87 yd³</td><td>0.66 m³</td><td>39 Bags</td><td>53 Bags</td></tr>
                    <tr><td>10 ft &times; 10 ft</td><td>100 sq ft</td><td>1.36 yd³</td><td>1.04 m³</td><td>61 Bags</td><td>82 Bags</td></tr>
                    <tr><td>12 ft &times; 12 ft</td><td>144 sq ft</td><td>1.96 yd³</td><td>1.49 m³</td><td>88 Bags</td><td>118 Bags</td></tr>
                    <tr><td>12 ft &times; 20 ft</td><td>240 sq ft</td><td>3.26 yd³</td><td>2.49 m³</td><td>147 Bags</td><td>196 Bags</td></tr>
                    <tr><td>16 ft &times; 24 ft</td><td>384 sq ft</td><td>5.21 yd³</td><td>3.99 m³</td><td>235 Bags</td><td>313 Bags</td></tr>
                    <tr><td>20 ft &times; 20 ft</td><td>400 sq ft</td><td>5.43 yd³</td><td>4.15 m³</td><td>245 Bags</td><td>326 Bags</td></tr>
                    <tr><td>24 ft &times; 24 ft</td><td>576 sq ft</td><td>7.82 yd³</td><td>5.98 m³</td><td>352 Bags</td><td>470 Bags</td></tr>
                    <tr><td>30 ft &times; 40 ft</td><td>1,200 sq ft</td><td>16.30 yd³</td><td>12.46 m³</td><td>734 Bags</td><td>978 Bags</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentShape = 'slab';

function setShape(shape) {
    currentShape = shape;
    ['slab', 'footing', 'column', 'stairs'].forEach(s => {
        const tab = document.getElementById('tab' + s.charAt(0).toUpperCase() + s.slice(1));
        const grid = document.getElementById('grid' + s.charAt(0).toUpperCase() + s.slice(1));
        if (tab) tab.classList.toggle('active', s === shape);
        if (grid) grid.style.display = s === shape ? 'grid' : 'none';
    });
    calculate();
}

function calculate() {
    let cuFt = 0;
    const wasteMargin = (parseFloat(document.getElementById('wastePct').value) || 0) / 100;
    const yardPrice = parseFloat(document.getElementById('pricePerYd').value) || 0;

    if (currentShape === 'slab') {
        const l = parseFloat(document.getElementById('slabLen').value) || 0;
        const w = parseFloat(document.getElementById('slabWid').value) || 0;
        const t = parseFloat(document.getElementById('slabThick').value) || 0;
        const q = parseInt(document.getElementById('slabQty').value) || 1;
        cuFt = l * w * (t / 12) * q;
        document.getElementById('formulaText').innerHTML = `Formula: <strong>(${l} ft &times; ${w} ft &times; ${(t/12).toFixed(3)} ft) &times; ${q} + ${(wasteMargin*100)}% waste</strong>`;
    } else if (currentShape === 'footing') {
        const l = parseFloat(document.getElementById('footLen').value) || 0;
        const w = parseFloat(document.getElementById('footWid').value) || 0;
        const d = parseFloat(document.getElementById('footDepth').value) || 0;
        cuFt = l * (w / 12) * (d / 12);
        document.getElementById('formulaText').innerHTML = `Formula: <strong>(${l} ft &times; ${(w/12).toFixed(3)} ft &times; ${(d/12).toFixed(3)} ft) + ${(wasteMargin*100)}% waste</strong>`;
    } else if (currentShape === 'column') {
        const d = parseFloat(document.getElementById('colDiam').value) || 0;
        const h = parseFloat(document.getElementById('colHeight').value) || 0;
        const q = parseInt(document.getElementById('colQty').value) || 1;
        const radiusFt = (d / 2) / 12;
        cuFt = Math.PI * radiusFt * radiusFt * h * q;
        document.getElementById('formulaText').innerHTML = `Formula: <strong>(&pi; &times; ${radiusFt.toFixed(3)}² &times; ${h} ft) &times; ${q} + ${(wasteMargin*100)}% waste</strong>`;
    } else if (currentShape === 'stairs') {
        const steps = parseInt(document.getElementById('stairSteps').value) || 1;
        const width = parseFloat(document.getElementById('stairWidth').value) || 0;
        const riser = parseFloat(document.getElementById('stairRiser').value) || 0;
        const tread = parseFloat(document.getElementById('stairTread').value) || 0;
        
        // Sum of triangular/rectangular step volume: Volume = Width * (Steps * (Steps + 1) / 2) * (Riser/12) * (Tread/12)
        const areaUnderSteps = (steps * (steps + 1) / 2) * (riser / 12) * (tread / 12);
        cuFt = width * areaUnderSteps;
        document.getElementById('formulaText').innerHTML = `Formula: <strong>${steps} steps &times; ${width} ft width &times; step area + ${(wasteMargin*100)}% waste</strong>`;
    }

    const totalCuFt = cuFt * (1 + wasteMargin);
    const cuYds = totalCuFt / 27;
    const cuMeters = totalCuFt * 0.0283168;

    const bags80 = Math.ceil(totalCuFt / 0.60);
    const bags60 = Math.ceil(totalCuFt / 0.45);
    const bags40 = Math.ceil(totalCuFt / 0.30);
    const estCost = cuYds * yardPrice;

    document.getElementById('resYards').innerText = `${cuYds.toFixed(2)} cu yd`;
    document.getElementById('resSummary').innerText = `Total Volume: ${totalCuFt.toFixed(2)} cu ft \u2022 ${cuMeters.toFixed(2)} cu meters \u2022 Est. Ready-Mix Truck Cost: $${estCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

    document.getElementById('stYards').innerText = `${cuYds.toFixed(2)} yd³`;
    document.getElementById('stMeters').innerText = `${cuMeters.toFixed(2)} m³`;
    document.getElementById('stBags80').innerText = `${bags80} Bags`;
    document.getElementById('stBags60').innerText = `${bags60} Bags`;
}

function setSlabPreset(l, w, t) {
    setShape('slab');
    document.getElementById('slabLen').value = l;
    document.getElementById('slabWid').value = w;
    document.getElementById('slabThick').value = t;
    document.getElementById('slabQty').value = 1;
    calculate();
}

function setColPreset(d, h, q) {
    setShape('column');
    document.getElementById('colDiam').value = d;
    document.getElementById('colHeight').value = h;
    document.getElementById('colQty').value = q;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_e491d5dc');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_e491d5dc');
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
