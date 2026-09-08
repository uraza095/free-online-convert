@extends('layouts.app', [
    'title' => 'Fahrenheit to Celsius Converter - Fast °F to °C Conversion',
    'meta_description' => 'Instantly convert Fahrenheit (°F) to Celsius (°C), Kelvin (K), and Rankine (°R) with interactive visual thermometer, step formulas, and weather reference tables.',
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

.temp-visual-bar {
    margin-top: 24px;
    padding: 16px;
    background: #f8fafc;
    border: 1px solid var(--tool-border);
    border-radius: 12px;
}

.temp-status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 10px;
}

.temp-range-track {
    height: 10px;
    border-radius: 5px;
    background: linear-gradient(to right, #3b82f6 0%, #06b6d4 25%, #22c55e 50%, #f59e0b 75%, #ef4444 100%);
    position: relative;
    margin: 10px 0 6px;
}

.temp-range-marker {
    position: absolute;
    top: -5px;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: #ffffff;
    border: 3px solid #0f172a;
    transform: translateX(-50%);
    transition: left 0.2s ease;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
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
        <span class="pill">Fahrenheit to Celsius Converter</span>
    </nav>

    <h1>Fahrenheit to Celsius Converter</h1>
    <p class="tool-intro">
        Convert Fahrenheit (°F) to Celsius (°C), Kelvin (K), and Rankine (°R) with real-time temperature status, step formulas, and weather lookup charts.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabFToC" onclick="setDirection('fToC')">
                <i class="fas fa-arrow-right"></i> Fahrenheit to Celsius
            </button>
            <button class="tool-tab-btn" id="tabCToF" onclick="setDirection('cToF')">
                <i class="fas fa-arrow-left"></i> Celsius to Fahrenheit
            </button>
        </div>

        <div class="tool-converter-body">
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Fahrenheit (°F)</label>
                    <input type="number" step="any" id="mainInputVal" class="number-input" value="77" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Celsius (°C)</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="25.0 °C" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Scale Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Celsius</div>
                    <div class="r-val" id="resCVal">25.0 °C</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Kelvin (K)</div>
                    <div class="r-val" id="resKVal">298.15 K</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Rankine (°R)</div>
                    <div class="r-val" id="resRVal">536.67 °R</div>
                </div>
            </div>

            <!-- Temperature Experience Bar -->
            <div class="temp-visual-bar">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-size: 13px; font-weight: 700; color: #475569;">Thermal Category:</span>
                    <span id="tempBadge" class="temp-status-badge" style="background: #dcfce7; color: #15803d;">
                        <i class="fas fa-thermometer-half"></i> Comfortable / Room Temp
                    </span>
                </div>
                <div class="temp-range-track">
                    <div class="temp-range-marker" id="tempMarker" style="left: 60%;"></div>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 11px; font-weight: 700; color: #94a3b8;">
                    <span>-4°F (Freezing)</span>
                    <span>32°F (Ice)</span>
                    <span>68°F (Room)</span>
                    <span>98.6°F (Body)</span>
                    <span>212°F (Boiling)</span>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>(77°F &minus; 32) &times; 5/9 = 25°C</strong></span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Common Temperatures:</span>
                <button type="button" class="quick-time-btn" onclick="setFahrenheit(-40)">-40°F (-40°C / Equal)</button>
                <button type="button" class="quick-time-btn" onclick="setFahrenheit(32)">32°F (0°C / Water Freezes)</button>
                <button type="button" class="quick-time-btn" onclick="setFahrenheit(50)">50°F (10°C / Cool Day)</button>
                <button type="button" class="quick-time-btn" onclick="setFahrenheit(68)">68°F (20°C / Room Temp)</button>
                <button type="button" class="quick-time-btn" onclick="setFahrenheit(77)">77°F (25°C / Warm Room)</button>
                <button type="button" class="quick-time-btn" onclick="setFahrenheit(98.6)">98.6°F (37°C / Human Body)</button>
                <button type="button" class="quick-time-btn" onclick="setFahrenheit(104)">104°F (40°C / High Fever / Desert)</button>
                <button type="button" class="quick-time-btn" onclick="setFahrenheit(212)">212°F (100°C / Water Boils)</button>
                <button type="button" class="quick-time-btn" onclick="setFahrenheit(350)">350°F (176.7°C / Standard Baking)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Fahrenheit to Celsius Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick look-up table showing Fahrenheit converted to Celsius, Kelvin, and environmental landmarks:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Fahrenheit (°F)</th>
                        <th>Celsius (°C)</th>
                        <th>Kelvin (K)</th>
                        <th>Description / Environmental Landmark</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>-459.67 °F</td><td>-273.15 °C</td><td>0 K</td><td>Absolute Zero (Lowest possible temperature)</td></tr>
                    <tr><td>-40.00 °F</td><td>-40.00 °C</td><td>233.15 K</td><td>Equal point on both scales</td></tr>
                    <tr><td>0.00 °F</td><td>-17.78 °C</td><td>255.37 K</td><td>Freezing cold winter weather</td></tr>
                    <tr><td>32.00 °F</td><td>0.00 °C</td><td>273.15 K</td><td>Water Freezing Point</td></tr>
                    <tr><td>50.00 °F</td><td>10.00 °C</td><td>283.15 K</td><td>Cool Autumn / Spring Morning</td></tr>
                    <tr><td>60.00 °F</td><td>15.56 °C</td><td>288.71 K</td><td>Mild Spring Temperature</td></tr>
                    <tr><td>68.00 °F</td><td>20.00 °C</td><td>293.15 K</td><td>Standard Room Temperature</td></tr>
                    <tr><td>72.00 °F</td><td>22.22 °C</td><td>295.37 K</td><td>Ideal Indoor Climate</td></tr>
                    <tr><td>77.00 °F</td><td>25.00 °C</td><td>298.15 K</td><td>Warm Summer Day</td></tr>
                    <tr><td>86.00 °F</td><td>30.00 °C</td><td>303.15 K</td><td>Hot Summer Day</td></tr>
                    <tr><td>98.60 °F</td><td>37.00 °C</td><td>310.15 K</td><td>Average Normal Human Body Temperature</td></tr>
                    <tr><td>104.00 °F</td><td>40.00 °C</td><td>313.15 K</td><td>Severe Heatwave / High Fever</td></tr>
                    <tr><td>212.00 °F</td><td>100.00 °C</td><td>373.15 K</td><td>Water Boiling Point at Sea Level</td></tr>
                    <tr><td>350.00 °F</td><td>176.67 °C</td><td>449.82 K</td><td>Standard Baking Oven (Moderate Heat)</td></tr>
                    <tr><td>400.00 °F</td><td>204.44 °C</td><td>477.59 K</td><td>Hot Oven (Roasting &amp; Pastries)</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'fToC';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabFToC').classList.toggle('active', dir === 'fToC');
    document.getElementById('tabCToF').classList.toggle('active', dir === 'cToF');

    if (dir === 'fToC') {
        document.getElementById('inputLabelText').innerText = 'Fahrenheit (°F)';
        document.getElementById('outputLabelText').innerText = 'Celsius (°C)';
        document.getElementById('mainInputVal').value = 77;
    } else {
        document.getElementById('inputLabelText').innerText = 'Celsius (°C)';
        document.getElementById('outputLabelText').innerText = 'Fahrenheit (°F)';
        document.getElementById('mainInputVal').value = 25;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'fToC' ? 'cToF' : 'fToC');
}

function updateVisuals(celsius) {
    const badge = document.getElementById('tempBadge');
    const marker = document.getElementById('tempMarker');

    let pct = ((celsius + 20) / 120) * 100;
    pct = Math.max(0, Math.min(100, pct));
    marker.style.left = pct + '%';

    if (celsius < 0) {
        badge.style.background = '#dbeafe';
        badge.style.color = '#1e40af';
        badge.innerHTML = '<i class="fas fa-snowflake"></i> Freezing / Ice';
    } else if (celsius < 15) {
        badge.style.background = '#e0f2fe';
        badge.style.color = '#0369a1';
        badge.innerHTML = '<i class="fas fa-cloud"></i> Cool / Chilly';
    } else if (celsius <= 26) {
        badge.style.background = '#dcfce7';
        badge.style.color = '#15803d';
        badge.innerHTML = '<i class="fas fa-thermometer-half"></i> Comfortable / Room Temp';
    } else if (celsius <= 38) {
        badge.style.background = '#fef3c7';
        badge.style.color = '#b45309';
        badge.innerHTML = '<i class="fas fa-sun"></i> Warm / Body Heat';
    } else {
        badge.style.background = '#fee2e2';
        badge.style.color = '#b91c1c';
        badge.innerHTML = '<i class="fas fa-fire"></i> Hot / Scalding / Boiling';
    }
}

function calculate() {
    const rawVal = document.getElementById('mainInputVal').value;
    const val = parseFloat(rawVal);
    if (isNaN(val)) return;

    if (currentDir === 'fToC') {
        const celsius = (val - 32) * 5/9;
        const kelvin = celsius + 273.15;
        const rankine = val + 459.67;

        const roundedC = (Math.round(celsius * 100) / 100);
        const roundedK = (Math.round(kelvin * 100) / 100);
        const roundedR = (Math.round(rankine * 100) / 100);

        document.getElementById('mainOutputVal').value = roundedC.toLocaleString() + ' °C';
        document.getElementById('res1Label').innerText = 'Celsius';
        document.getElementById('resCVal').innerText = roundedC.toLocaleString() + ' °C';
        
        document.getElementById('res2Label').innerText = 'Kelvin (K)';
        document.getElementById('resKVal').innerText = roundedK.toLocaleString() + ' K';
        
        document.getElementById('res3Label').innerText = 'Rankine (°R)';
        document.getElementById('resRVal').innerText = roundedR.toLocaleString() + ' °R';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>(${val}°F &minus; 32) &times; 5/9 = ${roundedC.toLocaleString()}°C</strong>`;
        updateVisuals(celsius);
    } else {
        const fahrenheit = (val * 9/5) + 32;
        const kelvin = val + 273.15;
        const rankine = (val + 273.15) * 9/5;

        const roundedF = (Math.round(fahrenheit * 100) / 100);
        const roundedK = (Math.round(kelvin * 100) / 100);
        const roundedR = (Math.round(rankine * 100) / 100);

        document.getElementById('mainOutputVal').value = roundedF.toLocaleString() + ' °F';
        document.getElementById('res1Label').innerText = 'Fahrenheit';
        document.getElementById('resCVal').innerText = roundedF.toLocaleString() + ' °F';
        
        document.getElementById('res2Label').innerText = 'Kelvin (K)';
        document.getElementById('resKVal').innerText = roundedK.toLocaleString() + ' K';
        
        document.getElementById('res3Label').innerText = 'Rankine (°R)';
        document.getElementById('resRVal').innerText = roundedR.toLocaleString() + ' °R';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>(${val}°C &times; 9/5) + 32 = ${roundedF.toLocaleString()}°F</strong>`;
        updateVisuals(val);
    }
}

function setFahrenheit(f) {
    setDirection('fToC');
    document.getElementById('mainInputVal').value = f;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
