@extends('layouts.app', [
    'title' => 'Kilometers to Miles Converter - Fast km to mi Conversion',
    'meta_description' => 'Instantly convert kilometers (km) to miles (mi), nautical miles, meters, and feet with real-time decimal precision, step formulas, and distance reference tables.',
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
        <span class="pill">Kilometers to Miles Converter</span>
    </nav>

    <h1>Kilometers to Miles Converter</h1>
    <p class="tool-intro">
        Convert kilometers (km) to statute miles (mi), nautical miles (NM), and meters (m) with real-time decimal precision, formulas, and driving/running charts.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabKmToMi" onclick="setDirection('kmToMi')">
                <i class="fas fa-arrow-right"></i> Kilometers to Miles
            </button>
            <button class="tool-tab-btn" id="tabMiToKm" onclick="setDirection('miToKm')">
                <i class="fas fa-arrow-left"></i> Miles to Kilometers
            </button>
        </div>

        <div class="tool-converter-body">
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Kilometers (km)</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="10" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Miles (mi)</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="6.2137 mi" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Miles</div>
                    <div class="r-val" id="resMiVal">6.2137 mi</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Nautical Miles</div>
                    <div class="r-val" id="resNmVal">5.3996 NM</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Meters</div>
                    <div class="r-val" id="resMVal">10,000 m</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>10 Kilometers &times; 0.621371 = 6.2137 Miles</strong></span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick Distances:</span>
                <button type="button" class="quick-time-btn" onclick="setKm(1)">1 km (0.62 mi)</button>
                <button type="button" class="quick-time-btn" onclick="setKm(5)">5 km (3.11 mi - 5K Run)</button>
                <button type="button" class="quick-time-btn" onclick="setKm(10)">10 km (6.21 mi - 10K Run)</button>
                <button type="button" class="quick-time-btn" onclick="setKm(21.0975)">21.1 km (Half Marathon)</button>
                <button type="button" class="quick-time-btn" onclick="setKm(42.195)">42.2 km (Full Marathon)</button>
                <button type="button" class="quick-time-btn" onclick="setKm(50)">50 km (31.07 mi)</button>
                <button type="button" class="quick-time-btn" onclick="setKm(100)">100 km (62.14 mi)</button>
                <button type="button" class="quick-time-btn" onclick="setKm(120)">120 km/h (75 mph)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Kilometers to Miles &amp; Nautical Miles Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick look-up table showing standard driving, running, and flight distances converted from km to miles:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Kilometers (km)</th>
                        <th>Miles (mi)</th>
                        <th>Nautical Miles (NM)</th>
                        <th>Meters (m)</th>
                        <th>Feet (ft)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>1 km</td><td>0.6214 mi</td><td>0.5400 NM</td><td>1,000 m</td><td>3,281 ft</td></tr>
                    <tr><td>3 km</td><td>1.8641 mi</td><td>1.6199 NM</td><td>3,000 m</td><td>9,843 ft</td></tr>
                    <tr><td>5 km (5K Run)</td><td>3.1069 mi</td><td>2.6998 NM</td><td>5,000 m</td><td>16,404 ft</td></tr>
                    <tr><td>10 km (10K Run)</td><td>6.2137 mi</td><td>5.3996 NM</td><td>10,000 m</td><td>32,808 ft</td></tr>
                    <tr><td>15 km</td><td>9.3206 mi</td><td>8.0994 NM</td><td>15,000 m</td><td>49,213 ft</td></tr>
                    <tr><td>21.1 km (Half Marathon)</td><td>13.1109 mi</td><td>11.3931 NM</td><td>21,100 m</td><td>69,226 ft</td></tr>
                    <tr><td>30 km</td><td>18.6411 mi</td><td>16.1987 NM</td><td>30,000 m</td><td>98,425 ft</td></tr>
                    <tr><td>42.2 km (Full Marathon)</td><td>26.2219 mi</td><td>22.7862 NM</td><td>42,200 m</td><td>138,451 ft</td></tr>
                    <tr><td>50 km</td><td>31.0686 mi</td><td>26.9978 NM</td><td>50,000 m</td><td>164,042 ft</td></tr>
                    <tr><td>80 km (50 mph speed)</td><td>49.7097 mi</td><td>43.1965 NM</td><td>80,000 m</td><td>262,467 ft</td></tr>
                    <tr><td>100 km</td><td>62.1371 mi</td><td>53.9957 NM</td><td>100,000 m</td><td>328,084 ft</td></tr>
                    <tr><td>120 km (75 mph speed)</td><td>74.5645 mi</td><td>64.7948 NM</td><td>120,000 m</td><td>393,701 ft</td></tr>
                    <tr><td>160.93 km (100 Miles)</td><td>100.0000 mi</td><td>86.8976 NM</td><td>160,934 m</td><td>528,000 ft</td></tr>
                    <tr><td>500 km</td><td>310.6856 mi</td><td>269.9784 NM</td><td>500,000 m</td><td>1,640,420 ft</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'kmToMi';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabKmToMi').classList.toggle('active', dir === 'kmToMi');
    document.getElementById('tabMiToKm').classList.toggle('active', dir === 'miToKm');

    if (dir === 'kmToMi') {
        document.getElementById('inputLabelText').innerText = 'Kilometers (km)';
        document.getElementById('outputLabelText').innerText = 'Miles (mi)';
        document.getElementById('mainInputVal').value = 10;
    } else {
        document.getElementById('inputLabelText').innerText = 'Miles (mi)';
        document.getElementById('outputLabelText').innerText = 'Kilometers (km)';
        document.getElementById('mainInputVal').value = 6.2137;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'kmToMi' ? 'miToKm' : 'kmToMi');
}

function calculate() {
    const val = parseFloat(document.getElementById('mainInputVal').value) || 0;

    if (currentDir === 'kmToMi') {
        const miles = val * 0.621371192;
        const nauticalMiles = val * 0.539956803;
        const meters = val * 1000;

        const roundedMi = (Math.round(miles * 10000) / 10000);
        const roundedNm = (Math.round(nauticalMiles * 10000) / 10000);

        document.getElementById('mainOutputVal').value = roundedMi + ' mi';
        document.getElementById('res1Label').innerText = 'Miles';
        document.getElementById('resMiVal').innerText = roundedMi.toLocaleString() + ' mi';
        
        document.getElementById('res2Label').innerText = 'Nautical Miles';
        document.getElementById('resNmVal').innerText = roundedNm.toLocaleString() + ' NM';
        
        document.getElementById('res3Label').innerText = 'Meters';
        document.getElementById('resMVal').innerText = Math.round(meters).toLocaleString() + ' m';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Kilometers &times; 0.621371 = ${roundedMi.toLocaleString()} Miles</strong>`;
    } else {
        const kilometers = val * 1.609344;
        const nauticalMiles = val * 0.868976;
        const meters = kilometers * 1000;

        const roundedKm = (Math.round(kilometers * 10000) / 10000);
        const roundedNm = (Math.round(nauticalMiles * 10000) / 10000);

        document.getElementById('mainOutputVal').value = roundedKm + ' km';
        document.getElementById('res1Label').innerText = 'Kilometers';
        document.getElementById('resMiVal').innerText = roundedKm.toLocaleString() + ' km';
        
        document.getElementById('res2Label').innerText = 'Nautical Miles';
        document.getElementById('resNmVal').innerText = roundedNm.toLocaleString() + ' NM';
        
        document.getElementById('res3Label').innerText = 'Meters';
        document.getElementById('resMVal').innerText = Math.round(meters).toLocaleString() + ' m';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Miles &times; 1.60934 = ${roundedKm.toLocaleString()} Kilometers</strong>`;
    }
}

function setKm(k) {
    setDirection('kmToMi');
    document.getElementById('mainInputVal').value = k;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
