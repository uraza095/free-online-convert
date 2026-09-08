@extends('layouts.app', [
    'title' => 'Nautical Miles to Miles Converter - NM to Statute Miles & Kilometers',
    'meta_description' => 'Instantly convert nautical miles (NM / nmi) to statute miles (mi), kilometers (km), and meters with aviation/marine presets and conversion charts.',
    'platforms' => $platforms
])

@section('content')
<style>
:root {
    --tool-blue: #2563eb;
    --tool-blue-hover: #1d4ed8;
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
    margin-bottom: 48px;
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
    color: var(--tool-blue);
    background: rgba(255, 255, 255, 0.6);
}

.tool-tab-btn.active {
    background: #ffffff;
    color: var(--tool-blue);
    box-shadow: 0 -2px 6px rgba(0,0,0,0.02);
}

.tool-converter-body {
    padding: 32px 24px;
}

.converter-grid {
    display: grid;
    grid-template-columns: 1fr 60px 1fr;
    gap: 20px;
    align-items: center;
}

@media (max-width: 768px) {
    .converter-grid {
        grid-template-columns: 1fr;
        gap: 16px;
    }
    .swap-btn-wrap {
        display: flex;
        justify-content: center;
    }
}

.input-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.input-label {
    font-size: 13px;
    font-weight: 700;
    color: var(--tool-text-dark);
}

.number-input {
    width: 100%;
    padding: 12px 14px;
    border: 1.5px solid var(--tool-border);
    border-radius: 10px;
    font-size: 18px;
    font-weight: 700;
    color: var(--tool-text-dark);
    background: #ffffff;
    outline: none;
    transition: all 0.15s ease;
    font-family: inherit;
    box-sizing: border-box;
}

.number-input:focus {
    border-color: var(--tool-blue);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
}

.swap-btn {
    width: 46px;
    height: 46px;
    border-radius: 50%;
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    color: var(--tool-blue);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.2s ease;
    margin: 0 auto;
}

.swap-btn:hover {
    background: var(--tool-blue);
    color: #ffffff;
    transform: rotate(180deg);
}

.results-display-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
    margin-top: 24px;
}

@media (max-width: 640px) {
    .results-display-grid {
        grid-template-columns: 1fr;
    }
}

.result-card-mini {
    background: #f8fafc;
    border: 1px solid var(--tool-border);
    border-radius: 12px;
    padding: 16px;
    text-align: center;
}

.result-card-mini.primary {
    background: linear-gradient(135deg, #eff6ff 0%, #ffffff 100%);
    border-color: #93c5fd;
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.06);
}

.result-card-mini .r-label {
    font-size: 11.5px;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 4px;
}

.result-card-mini .r-val {
    font-size: 24px;
    font-weight: 900;
    color: #0f172a;
    font-family: 'Outfit', sans-serif;
}

.result-card-mini.primary .r-val {
    color: var(--tool-blue);
}

.formula-banner {
    background: #f1f5f9;
    border-radius: 10px;
    padding: 12px 16px;
    margin-top: 20px;
    font-size: 13px;
    color: #475569;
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
    background: #eff6ff;
    border-color: #93c5fd;
    color: var(--tool-blue);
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
        <a href="/converter">Converters</a>
        <span>/</span>
        <span class="pill">Nautical Miles to Miles Converter</span>
    </nav>

    <h1>Nautical Miles to Miles Converter</h1>
    <p class="tool-intro">
        Convert nautical miles (NM / nmi) to statute miles (mi), kilometers (km), and meters (m) with aviation and maritime decimal precision.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabNmToMi" onclick="setDirection('nmToMi')">
                <i class="fas fa-arrow-right"></i> Nautical Miles to Miles
            </button>
            <button class="tool-tab-btn" id="tabMiToNm" onclick="setDirection('miToNm')">
                <i class="fas fa-arrow-left"></i> Miles to Nautical Miles
            </button>
        </div>

        <div class="tool-converter-body">
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Nautical Miles (NM)</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="10" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Statute Miles (mi)</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="11.5078 mi" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Statute Miles</div>
                    <div class="r-val" id="resMiVal">11.5078 mi</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Kilometers</div>
                    <div class="r-val" id="resKmVal">18.52 km</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Feet</div>
                    <div class="r-val" id="resFtVal">60,761 ft</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>10 Nautical Miles &times; 1.150779 = 11.5078 Statute Miles</strong></span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick Nav Distances:</span>
                <button type="button" class="quick-time-btn" onclick="setNM(1)">1 NM (1.15 mi / 1.852 km)</button>
                <button type="button" class="quick-time-btn" onclick="setNM(3)">3 NM (Territorial Waters)</button>
                <button type="button" class="quick-time-btn" onclick="setNM(10)">10 NM (11.51 mi)</button>
                <button type="button" class="quick-time-btn" onclick="setNM(12)">12 NM (Maritime Border Limit)</button>
                <button type="button" class="quick-time-btn" onclick="setNM(24)">24 NM (Contiguous Zone)</button>
                <button type="button" class="quick-time-btn" onclick="setNM(50)">50 NM (57.54 mi)</button>
                <button type="button" class="quick-time-btn" onclick="setNM(100)">100 NM (115.08 mi)</button>
                <button type="button" class="quick-time-btn" onclick="setNM(200)">200 NM (EEZ Exclusive Zone)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Nautical Miles to Statute Miles &amp; Kilometers Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Maritime & aviation look-up table showing nautical miles converted to statute miles, kilometers, and feet:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Nautical Miles (NM)</th>
                        <th>Statute Miles (mi)</th>
                        <th>Kilometers (km)</th>
                        <th>Meters (m)</th>
                        <th>Feet (ft)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>1 NM</td><td>1.1508 mi</td><td>1.8520 km</td><td>1,852 m</td><td>6,076.12 ft</td></tr>
                    <tr><td>2 NM</td><td>2.3016 mi</td><td>3.7040 km</td><td>3,704 m</td><td>12,152.23 ft</td></tr>
                    <tr><td>3 NM (Territorial Limit)</td><td>3.4523 mi</td><td>5.5560 km</td><td>5,556 m</td><td>18,228.35 ft</td></tr>
                    <tr><td>5 NM</td><td>5.7539 mi</td><td>9.2600 km</td><td>9,260 m</td><td>30,380.58 ft</td></tr>
                    <tr><td>10 NM</td><td>11.5078 mi</td><td>18.5200 km</td><td>18,520 m</td><td>60,761.15 ft</td></tr>
                    <tr><td>12 NM (Sovereign Limit)</td><td>13.8093 mi</td><td>22.2240 km</td><td>22,224 m</td><td>72,913.39 ft</td></tr>
                    <tr><td>20 NM</td><td>23.0156 mi</td><td>37.0400 km</td><td>37,040 m</td><td>121,522.31 ft</td></tr>
                    <tr><td>24 NM (Contiguous Zone)</td><td>27.6187 mi</td><td>44.4480 km</td><td>44,448 m</td><td>145,826.77 ft</td></tr>
                    <tr><td>50 NM</td><td>57.5390 mi</td><td>92.6000 km</td><td>92,600 m</td><td>303,805.77 ft</td></tr>
                    <tr><td>100 NM</td><td>115.0779 mi</td><td>185.2000 km</td><td>185,200 m</td><td>607,611.55 ft</td></tr>
                    <tr><td>200 NM (EEZ Border)</td><td>230.1559 mi</td><td>370.4000 km</td><td>370,400 m</td><td>1,215,223.10 ft</td></tr>
                    <tr><td>500 NM</td><td>575.3897 mi</td><td>926.0000 km</td><td>926,000 m</td><td>3,038,057.74 ft</td></tr>
                    <tr><td>1,000 NM</td><td>1,150.7794 mi</td><td>1,852.0000 km</td><td>1,852,000 m</td><td>6,076,115.49 ft</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'nmToMi';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabNmToMi').classList.toggle('active', dir === 'nmToMi');
    document.getElementById('tabMiToNm').classList.toggle('active', dir === 'miToNm');

    if (dir === 'nmToMi') {
        document.getElementById('inputLabelText').innerText = 'Nautical Miles (NM)';
        document.getElementById('outputLabelText').innerText = 'Statute Miles (mi)';
        document.getElementById('mainInputVal').value = 10;
    } else {
        document.getElementById('inputLabelText').innerText = 'Statute Miles (mi)';
        document.getElementById('outputLabelText').innerText = 'Nautical Miles (NM)';
        document.getElementById('mainInputVal').value = 11.5078;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'nmToMi' ? 'miToNm' : 'nmToMi');
}

function calculate() {
    const val = parseFloat(document.getElementById('mainInputVal').value) || 0;

    if (currentDir === 'nmToMi') {
        const miles = val * 1.150779448;
        const km = val * 1.852;
        const feet = val * 6076.11548556;

        const roundedMi = (Math.round(miles * 10000) / 10000);
        const roundedKm = (Math.round(km * 10000) / 10000);

        document.getElementById('mainOutputVal').value = roundedMi + ' mi';
        document.getElementById('res1Label').innerText = 'Statute Miles';
        document.getElementById('resMiVal').innerText = roundedMi.toLocaleString() + ' mi';
        
        document.getElementById('res2Label').innerText = 'Kilometers';
        document.getElementById('resKmVal').innerText = roundedKm.toLocaleString() + ' km';
        
        document.getElementById('res3Label').innerText = 'Feet';
        document.getElementById('resFtVal').innerText = Math.round(feet).toLocaleString() + ' ft';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Nautical Miles &times; 1.150779 = ${roundedMi.toLocaleString()} Statute Miles</strong>`;
    } else {
        const nm = val * 0.868976242;
        const km = val * 1.609344;
        const feet = val * 5280;

        const roundedNm = (Math.round(nm * 10000) / 10000);
        const roundedKm = (Math.round(km * 10000) / 10000);

        document.getElementById('mainOutputVal').value = roundedNm + ' NM';
        document.getElementById('res1Label').innerText = 'Nautical Miles';
        document.getElementById('resMiVal').innerText = roundedNm.toLocaleString() + ' NM';
        
        document.getElementById('res2Label').innerText = 'Kilometers';
        document.getElementById('resKmVal').innerText = roundedKm.toLocaleString() + ' km';
        
        document.getElementById('res3Label').innerText = 'Feet';
        document.getElementById('resFtVal').innerText = Math.round(feet).toLocaleString() + ' ft';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Statute Miles &times; 0.868976 = ${roundedNm.toLocaleString()} Nautical Miles</strong>`;
    }
}

function setNM(n) {
    setDirection('nmToMi');
    document.getElementById('mainInputVal').value = n;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
