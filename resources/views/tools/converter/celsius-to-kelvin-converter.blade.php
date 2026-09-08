@extends('layouts.app', [
    'title' => 'Celsius to Kelvin Converter - Fast °C to K Conversion',
    'meta_description' => 'Instantly convert Celsius (°C) to Kelvin (K), Fahrenheit (°F), and Rankine (°R) with scientific precision, thermal charts, and step formulas.',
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
        <span class="pill">Celsius to Kelvin Converter</span>
    </nav>

    <h1>Celsius to Kelvin Converter</h1>
    <p class="tool-intro">
        Convert Celsius (°C) to Kelvin (K), Fahrenheit (°F), and Rankine (°R) with absolute zero validation, step formulas, and scientific reference charts.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabCToK" onclick="setDirection('cToK')">
                <i class="fas fa-arrow-right"></i> Celsius to Kelvin
            </button>
            <button class="tool-tab-btn" id="tabKToC" onclick="setDirection('kToC')">
                <i class="fas fa-arrow-left"></i> Kelvin to Celsius
            </button>
        </div>

        <div class="tool-converter-body">
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Celsius (°C)</label>
                    <input type="number" step="any" min="-273.15" id="mainInputVal" class="number-input" value="25" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Kelvin (K)</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="298.15 K" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Scale Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Kelvin</div>
                    <div class="r-val" id="resKVal">298.15 K</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Fahrenheit (°F)</div>
                    <div class="r-val" id="resFVal">77.0 °F</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Rankine (°R)</div>
                    <div class="r-val" id="resRVal">536.67 °R</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>25°C + 273.15 = 298.15 K</strong></span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Scientific Benchmarks:</span>
                <button type="button" class="quick-time-btn" onclick="setCelsius(-273.15)">-273.15°C (0 K / Absolute Zero)</button>
                <button type="button" class="quick-time-btn" onclick="setCelsius(-195.79)">-195.79°C (77.36 K / Liquid Nitrogen)</button>
                <button type="button" class="quick-time-btn" onclick="setCelsius(-78.5)">-78.5°C (194.65 K / Dry Ice)</button>
                <button type="button" class="quick-time-btn" onclick="setCelsius(0)">0°C (273.15 K / Ice Point)</button>
                <button type="button" class="quick-time-btn" onclick="setCelsius(20)">20°C (293.15 K / Room Temp)</button>
                <button type="button" class="quick-time-btn" onclick="setCelsius(25)">25°C (298.15 K / Standard Temp)</button>
                <button type="button" class="quick-time-btn" onclick="setCelsius(37)">37°C (310.15 K / Body Temp)</button>
                <button type="button" class="quick-time-btn" onclick="setCelsius(100)">100°C (373.15 K / Steam Point)</button>
                <button type="button" class="quick-time-btn" onclick="setCelsius(5500)">5,500°C (5,773 K / Sun's Surface)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Celsius to Kelvin Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Comprehensive scientific temperature reference chart:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Celsius (°C)</th>
                        <th>Kelvin (K)</th>
                        <th>Fahrenheit (°F)</th>
                        <th>Thermodynamic State / Description</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>-273.15 °C</td><td>0.00 K</td><td>-459.67 °F</td><td>Absolute Zero (Complete cessation of molecular motion)</td></tr>
                    <tr><td>-268.93 °C</td><td>4.22 K</td><td>-452.07 °F</td><td>Boiling point of liquid Helium</td></tr>
                    <tr><td>-195.79 °C</td><td>77.36 K</td><td>-320.42 °F</td><td>Boiling point of liquid Nitrogen</td></tr>
                    <tr><td>-78.50 °C</td><td>194.65 K</td><td>-109.30 °F</td><td>Sublimation point of Dry Ice (solid CO2)</td></tr>
                    <tr><td>-40.00 °C</td><td>233.15 K</td><td>-40.00 °F</td><td>Equal point on Celsius and Fahrenheit scales</td></tr>
                    <tr><td>0.00 °C</td><td>273.15 K</td><td>32.00 °F</td><td>Water Freezing / Ice Melting Point</td></tr>
                    <tr><td>0.01 °C</td><td>273.16 K</td><td>32.02 °F</td><td>Triple Point of Water (Standard definition of Kelvin)</td></tr>
                    <tr><td>20.00 °C</td><td>293.15 K</td><td>68.00 °F</td><td>Standard Laboratory Ambient Temperature</td></tr>
                    <tr><td>25.00 °C</td><td>298.15 K</td><td>77.00 °F</td><td>Standard Temperature and Pressure (STP Thermodynamic)</td></tr>
                    <tr><td>37.00 °C</td><td>310.15 K</td><td>98.60 °F</td><td>Normal Human Body Core Temperature</td></tr>
                    <tr><td>100.00 °C</td><td>373.15 K</td><td>212.00 °F</td><td>Water Boiling Point at standard 1 atm</td></tr>
                    <tr><td>1,000.00 °C</td><td>1,273.15 K</td><td>1,832.00 °F</td><td>Incandescent Orange Glow (Molten Lava)</td></tr>
                    <tr><td>5,505.00 °C</td><td>5,778.15 K</td><td>9,941.00 °F</td><td>Effective surface temperature of the Sun</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'cToK';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabCToK').classList.toggle('active', dir === 'cToK');
    document.getElementById('tabKToC').classList.toggle('active', dir === 'kToC');

    if (dir === 'cToK') {
        document.getElementById('inputLabelText').innerText = 'Celsius (°C)';
        document.getElementById('outputLabelText').innerText = 'Kelvin (K)';
        document.getElementById('mainInputVal').value = 25;
        document.getElementById('mainInputVal').min = -273.15;
    } else {
        document.getElementById('inputLabelText').innerText = 'Kelvin (K)';
        document.getElementById('outputLabelText').innerText = 'Celsius (°C)';
        document.getElementById('mainInputVal').value = 298.15;
        document.getElementById('mainInputVal').min = 0;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'cToK' ? 'kToC' : 'cToK');
}

function calculate() {
    const rawVal = document.getElementById('mainInputVal').value;
    const val = parseFloat(rawVal);
    if (isNaN(val)) return;

    if (currentDir === 'cToK') {
        const kelvin = val + 273.15;
        const fahrenheit = (val * 9/5) + 32;
        const rankine = kelvin * 1.8;

        const roundedK = (Math.round(kelvin * 100) / 100);
        const roundedF = (Math.round(fahrenheit * 100) / 100);
        const roundedR = (Math.round(rankine * 100) / 100);

        document.getElementById('mainOutputVal').value = roundedK.toLocaleString() + ' K';
        document.getElementById('res1Label').innerText = 'Kelvin';
        document.getElementById('resKVal').innerText = roundedK.toLocaleString() + ' K';
        
        document.getElementById('res2Label').innerText = 'Fahrenheit (°F)';
        document.getElementById('resFVal').innerText = roundedF.toLocaleString() + ' °F';
        
        document.getElementById('res3Label').innerText = 'Rankine (°R)';
        document.getElementById('resRVal').innerText = roundedR.toLocaleString() + ' °R';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val}°C + 273.15 = ${roundedK.toLocaleString()} K</strong>`;
    } else {
        const celsius = val - 273.15;
        const fahrenheit = (celsius * 9/5) + 32;
        const rankine = val * 1.8;

        const roundedC = (Math.round(celsius * 100) / 100);
        const roundedF = (Math.round(fahrenheit * 100) / 100);
        const roundedR = (Math.round(rankine * 100) / 100);

        document.getElementById('mainOutputVal').value = roundedC.toLocaleString() + ' °C';
        document.getElementById('res1Label').innerText = 'Celsius';
        document.getElementById('resKVal').innerText = roundedC.toLocaleString() + ' °C';
        
        document.getElementById('res2Label').innerText = 'Fahrenheit (°F)';
        document.getElementById('resFVal').innerText = roundedF.toLocaleString() + ' °F';
        
        document.getElementById('res3Label').innerText = 'Rankine (°R)';
        document.getElementById('resRVal').innerText = roundedR.toLocaleString() + ' °R';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} K &minus; 273.15 = ${roundedC.toLocaleString()}°C</strong>`;
    }
}

function setCelsius(c) {
    setDirection('cToK');
    document.getElementById('mainInputVal').value = c;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
