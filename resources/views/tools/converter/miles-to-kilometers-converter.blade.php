@extends('layouts.app', [
    'title' => 'Miles to Kilometers Converter - Fast mi to km Conversion',
    'meta_description' => 'Instantly convert statute miles (mi) to kilometers (km), meters (m), and nautical miles with real-time decimal precision, step formulas, and lookup charts.',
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
        <span class="pill">Miles to Kilometers Converter</span>
    </nav>

    <h1>Miles to Kilometers Converter</h1>
    <p class="tool-intro">
        Convert statute miles (mi) into kilometers (km), meters (m), and nautical miles (NM) with instant decimal precision and step-by-step arithmetic formulas.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabMiToKm" onclick="setDirection('miToKm')">
                <i class="fas fa-arrow-right"></i> Miles to Kilometers
            </button>
            <button class="tool-tab-btn" id="tabKmToMi" onclick="setDirection('kmToMi')">
                <i class="fas fa-arrow-left"></i> Kilometers to Miles
            </button>
        </div>

        <div class="tool-converter-body">
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Miles (mi)</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="5" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Kilometers (km)</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="8.0467 km" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Kilometers</div>
                    <div class="r-val" id="resKmVal">8.0467 km</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Meters</div>
                    <div class="r-val" id="resMVal">8,047 m</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Nautical Miles</div>
                    <div class="r-val" id="resNmVal">4.3449 NM</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>5 Miles &times; 1.609344 = 8.0467 Kilometers</strong></span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick Miles:</span>
                <button type="button" class="quick-time-btn" onclick="setMiles(1)">1 mi (1.61 km)</button>
                <button type="button" class="quick-time-btn" onclick="setMiles(3.10686)">3.11 mi (5K Run / 5km)</button>
                <button type="button" class="quick-time-btn" onclick="setMiles(5)">5 mi (8.05 km)</button>
                <button type="button" class="quick-time-btn" onclick="setMiles(6.21371)">6.21 mi (10K Run / 10km)</button>
                <button type="button" class="quick-time-btn" onclick="setMiles(10)">10 mi (16.09 km)</button>
                <button type="button" class="quick-time-btn" onclick="setMiles(13.1094)">13.1 mi (Half Marathon / 21.1km)</button>
                <button type="button" class="quick-time-btn" onclick="setMiles(26.2188)">26.2 mi (Full Marathon / 42.2km)</button>
                <button type="button" class="quick-time-btn" onclick="setMiles(50)">50 mi (80.47 km)</button>
                <button type="button" class="quick-time-btn" onclick="setMiles(60)">60 mph (96.56 km/h)</button>
                <button type="button" class="quick-time-btn" onclick="setMiles(100)">100 mi (160.93 km)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Miles to Kilometers &amp; Meters Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick look-up table showing miles converted into kilometers, meters, and nautical miles:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Miles (mi)</th>
                        <th>Kilometers (km)</th>
                        <th>Meters (m)</th>
                        <th>Nautical Miles (NM)</th>
                        <th>Feet (ft)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>1 mi</td><td>1.6093 km</td><td>1,609 m</td><td>0.8690 NM</td><td>5,280 ft</td></tr>
                    <tr><td>2 mi</td><td>3.2187 km</td><td>3,219 m</td><td>1.7379 NM</td><td>10,560 ft</td></tr>
                    <tr><td>3.11 mi (5K)</td><td>5.0000 km</td><td>5,000 m</td><td>2.6998 NM</td><td>16,404 ft</td></tr>
                    <tr><td>5 mi</td><td>8.0467 km</td><td>8,047 m</td><td>4.3449 NM</td><td>26,400 ft</td></tr>
                    <tr><td>6.21 mi (10K)</td><td>10.0000 km</td><td>10,000 m</td><td>5.3996 NM</td><td>32,808 ft</td></tr>
                    <tr><td>10 mi</td><td>16.0934 km</td><td>16,093 m</td><td>8.6898 NM</td><td>52,800 ft</td></tr>
                    <tr><td>13.11 mi (Half Marathon)</td><td>21.0975 km</td><td>21,098 m</td><td>11.3918 NM</td><td>69,221 ft</td></tr>
                    <tr><td>20 mi</td><td>32.1869 km</td><td>32,187 m</td><td>17.3795 NM</td><td>105,600 ft</td></tr>
                    <tr><td>26.22 mi (Full Marathon)</td><td>42.1950 km</td><td>42,195 m</td><td>22.7836 NM</td><td>138,442 ft</td></tr>
                    <tr><td>30 mi</td><td>48.2803 km</td><td>48,280 m</td><td>26.0693 NM</td><td>158,400 ft</td></tr>
                    <tr><td>50 mi</td><td>80.4672 km</td><td>80,467 m</td><td>43.4488 NM</td><td>264,000 ft</td></tr>
                    <tr><td>60 mi (60 mph speed)</td><td>96.5606 km</td><td>96,561 m</td><td>52.1386 NM</td><td>316,800 ft</td></tr>
                    <tr><td>70 mi (70 mph speed)</td><td>112.6541 km</td><td>112,654 m</td><td>60.8283 NM</td><td>369,600 ft</td></tr>
                    <tr><td>100 mi (Century)</td><td>160.9344 km</td><td>160,934 m</td><td>86.8976 NM</td><td>528,000 ft</td></tr>
                    <tr><td>500 mi</td><td>804.6720 km</td><td>804,672 m</td><td>434.4881 NM</td><td>2,640,000 ft</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'miToKm';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabMiToKm').classList.toggle('active', dir === 'miToKm');
    document.getElementById('tabKmToMi').classList.toggle('active', dir === 'kmToMi');

    if (dir === 'miToKm') {
        document.getElementById('inputLabelText').innerText = 'Miles (mi)';
        document.getElementById('outputLabelText').innerText = 'Kilometers (km)';
        document.getElementById('mainInputVal').value = 5;
    } else {
        document.getElementById('inputLabelText').innerText = 'Kilometers (km)';
        document.getElementById('outputLabelText').innerText = 'Miles (mi)';
        document.getElementById('mainInputVal').value = 8.0467;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'miToKm' ? 'kmToMi' : 'miToKm');
}

function calculate() {
    const val = parseFloat(document.getElementById('mainInputVal').value) || 0;

    if (currentDir === 'miToKm') {
        const kilometers = val * 1.609344;
        const meters = kilometers * 1000;
        const nauticalMiles = val * 0.868976242;

        const roundedKm = (Math.round(kilometers * 10000) / 10000);
        const roundedNm = (Math.round(nauticalMiles * 10000) / 10000);

        document.getElementById('mainOutputVal').value = roundedKm + ' km';
        document.getElementById('res1Label').innerText = 'Kilometers';
        document.getElementById('resKmVal').innerText = roundedKm.toLocaleString() + ' km';
        
        document.getElementById('res2Label').innerText = 'Meters';
        document.getElementById('resMVal').innerText = Math.round(meters).toLocaleString() + ' m';
        
        document.getElementById('res3Label').innerText = 'Nautical Miles';
        document.getElementById('resNmVal').innerText = roundedNm.toLocaleString() + ' NM';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Miles &times; 1.609344 = ${roundedKm.toLocaleString()} Kilometers</strong>`;
    } else {
        const miles = val * 0.621371192;
        const nauticalMiles = val * 0.539956803;
        const meters = val * 1000;

        const roundedMi = (Math.round(miles * 10000) / 10000);
        const roundedNm = (Math.round(nauticalMiles * 10000) / 10000);

        document.getElementById('mainOutputVal').value = roundedMi + ' mi';
        document.getElementById('res1Label').innerText = 'Miles';
        document.getElementById('resKmVal').innerText = roundedMi.toLocaleString() + ' mi';
        
        document.getElementById('res2Label').innerText = 'Meters';
        document.getElementById('resMVal').innerText = Math.round(meters).toLocaleString() + ' m';
        
        document.getElementById('res3Label').innerText = 'Nautical Miles';
        document.getElementById('resNmVal').innerText = roundedNm.toLocaleString() + ' NM';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Kilometers &times; 0.621371 = ${roundedMi.toLocaleString()} Miles</strong>`;
    }
}

function setMiles(m) {
    setDirection('miToKm');
    document.getElementById('mainInputVal').value = m;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
