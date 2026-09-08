@extends('layouts.app', [
    'title' => 'Fahrenheit to Kelvin Converter - Fast °F to K Conversion',
    'meta_description' => 'Instantly convert Fahrenheit (°F) to Kelvin (K), Celsius (°C), and Rankine (°R) with step formulas, thermodynamic charts, and absolute zero validation.',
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
        <span class="pill">Fahrenheit to Kelvin Converter</span>
    </nav>

    <h1>Fahrenheit to Kelvin Converter</h1>
    <p class="tool-intro">
        Convert Fahrenheit (°F) to Kelvin (K), Celsius (°C), and Rankine (°R) with absolute zero validation, step formulas, and thermodynamic reference charts.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabFToK" onclick="setDirection('fToK')">
                <i class="fas fa-arrow-right"></i> Fahrenheit to Kelvin
            </button>
            <button class="tool-tab-btn" id="tabKToF" onclick="setDirection('kToF')">
                <i class="fas fa-arrow-left"></i> Kelvin to Fahrenheit
            </button>
        </div>

        <div class="tool-converter-body">
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Fahrenheit (°F)</label>
                    <input type="number" step="any" min="-459.67" id="mainInputVal" class="number-input" value="77" oninput="calculate()">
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
                    <div class="r-label" id="res2Label">Celsius (°C)</div>
                    <div class="r-val" id="resCVal">25.00 °C</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Rankine (°R)</div>
                    <div class="r-val" id="resRVal">536.67 °R</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>(77°F &minus; 32) &times; 5/9 + 273.15 = 298.15 K</strong></span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Common Benchmarks:</span>
                <button type="button" class="quick-time-btn" onclick="setFahrenheit(-459.67)">-459.67°F (0 K / Absolute Zero)</button>
                <button type="button" class="quick-time-btn" onclick="setFahrenheit(-320.42)">-320.42°F (77.36 K / Liquid Nitrogen)</button>
                <button type="button" class="quick-time-btn" onclick="setFahrenheit(32)">32°F (273.15 K / Ice Point)</button>
                <button type="button" class="quick-time-btn" onclick="setFahrenheit(68)">68°F (293.15 K / Room Temp)</button>
                <button type="button" class="quick-time-btn" onclick="setFahrenheit(77)">77°F (298.15 K / Standard STP)</button>
                <button type="button" class="quick-time-btn" onclick="setFahrenheit(98.6)">98.6°F (310.15 K / Body Temp)</button>
                <button type="button" class="quick-time-btn" onclick="setFahrenheit(212)">212°F (373.15 K / Boiling Point)</button>
                <button type="button" class="quick-time-btn" onclick="setFahrenheit(350)">350°F (449.82 K / Baking Temp)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Fahrenheit to Kelvin Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick look-up table showing Fahrenheit converted to Kelvin, Celsius, and Rankine:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Fahrenheit (°F)</th>
                        <th>Kelvin (K)</th>
                        <th>Celsius (°C)</th>
                        <th>Rankine (°R)</th>
                        <th>Description / Thermodynamic Milestone</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>-459.67 °F</td><td>0.00 K</td><td>-273.15 °C</td><td>0.00 °R</td><td>Absolute Zero (Lowest theoretical temperature)</td></tr>
                    <tr><td>-320.42 °F</td><td>77.36 K</td><td>-195.79 °C</td><td>139.25 °R</td><td>Boiling point of liquid Nitrogen</td></tr>
                    <tr><td>-109.30 °F</td><td>194.65 K</td><td>-78.50 °C</td><td>350.37 °R</td><td>Dry Ice Sublimation Temperature</td></tr>
                    <tr><td>-40.00 °F</td><td>233.15 K</td><td>-40.00 °C</td><td>419.67 °R</td><td>Convergence point of °F and °C</td></tr>
                    <tr><td>0.00 °F</td><td>255.37 K</td><td>-17.78 °C</td><td>459.67 °R</td><td>Freezing cold winter landmark</td></tr>
                    <tr><td>32.00 °F</td><td>273.15 K</td><td>0.00 °C</td><td>491.67 °R</td><td>Water Freezing Point</td></tr>
                    <tr><td>68.00 °F</td><td>293.15 K</td><td>20.00 °C</td><td>527.67 °R</td><td>Room Temperature</td></tr>
                    <tr><td>77.00 °F</td><td>298.15 K</td><td>25.00 °C</td><td>536.67 °R</td><td>Standard Thermodynamic State (25°C)</td></tr>
                    <tr><td>98.60 °F</td><td>310.15 K</td><td>37.00 °C</td><td>558.27 °R</td><td>Average Normal Human Body Temperature</td></tr>
                    <tr><td>212.00 °F</td><td>373.15 K</td><td>100.00 °C</td><td>671.67 °R</td><td>Water Boiling Point at Sea Level</td></tr>
                    <tr><td>350.00 °F</td><td>449.82 K</td><td>176.67 °C</td><td>809.67 °R</td><td>Standard Baking Oven Temperature</td></tr>
                    <tr><td>450.00 °F</td><td>505.37 K</td><td>232.22 °C</td><td>909.67 °R</td><td>Very Hot Roasting Oven (Autoignition of paper)</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'fToK';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabFToK').classList.toggle('active', dir === 'fToK');
    document.getElementById('tabKToF').classList.toggle('active', dir === 'kToF');

    if (dir === 'fToK') {
        document.getElementById('inputLabelText').innerText = 'Fahrenheit (°F)';
        document.getElementById('outputLabelText').innerText = 'Kelvin (K)';
        document.getElementById('mainInputVal').value = 77;
        document.getElementById('mainInputVal').min = -459.67;
    } else {
        document.getElementById('inputLabelText').innerText = 'Kelvin (K)';
        document.getElementById('outputLabelText').innerText = 'Fahrenheit (°F)';
        document.getElementById('mainInputVal').value = 298.15;
        document.getElementById('mainInputVal').min = 0;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'fToK' ? 'kToF' : 'fToK');
}

function calculate() {
    const rawVal = document.getElementById('mainInputVal').value;
    const val = parseFloat(rawVal);
    if (isNaN(val)) return;

    if (currentDir === 'fToK') {
        const kelvin = (val - 32) * 5/9 + 273.15;
        const celsius = (val - 32) * 5/9;
        const rankine = val + 459.67;

        const roundedK = (Math.round(kelvin * 100) / 100);
        const roundedC = (Math.round(celsius * 100) / 100);
        const roundedR = (Math.round(rankine * 100) / 100);

        document.getElementById('mainOutputVal').value = roundedK.toLocaleString() + ' K';
        document.getElementById('res1Label').innerText = 'Kelvin';
        document.getElementById('resKVal').innerText = roundedK.toLocaleString() + ' K';
        
        document.getElementById('res2Label').innerText = 'Celsius (°C)';
        document.getElementById('resCVal').innerText = roundedC.toLocaleString() + ' °C';
        
        document.getElementById('res3Label').innerText = 'Rankine (°R)';
        document.getElementById('resRVal').innerText = roundedR.toLocaleString() + ' °R';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>(${val}°F &minus; 32) &times; 5/9 + 273.15 = ${roundedK.toLocaleString()} K</strong>`;
    } else {
        const fahrenheit = (val - 273.15) * 9/5 + 32;
        const celsius = val - 273.15;
        const rankine = val * 1.8;

        const roundedF = (Math.round(fahrenheit * 100) / 100);
        const roundedC = (Math.round(celsius * 100) / 100);
        const roundedR = (Math.round(rankine * 100) / 100);

        document.getElementById('mainOutputVal').value = roundedF.toLocaleString() + ' °F';
        document.getElementById('res1Label').innerText = 'Fahrenheit';
        document.getElementById('resKVal').innerText = roundedF.toLocaleString() + ' °F';
        
        document.getElementById('res2Label').innerText = 'Celsius (°C)';
        document.getElementById('resCVal').innerText = roundedC.toLocaleString() + ' °C';
        
        document.getElementById('res3Label').innerText = 'Rankine (°R)';
        document.getElementById('resRVal').innerText = roundedR.toLocaleString() + ' °R';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>(${val} K &minus; 273.15) &times; 9/5 + 32 = ${roundedF.toLocaleString()}°F</strong>`;
    }
}

function setFahrenheit(f) {
    setDirection('fToK');
    document.getElementById('mainInputVal').value = f;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
