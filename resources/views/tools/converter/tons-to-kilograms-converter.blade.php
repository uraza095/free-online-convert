@extends('layouts.app', [
    'title' => 'Tons to Kilograms Converter - Metric Ton (t) to kg Conversion',
    'meta_description' => 'Instantly convert tons (Metric Tonnes, US Short Tons, Imperial Long Tons) to kilograms (kg), pounds (lbs), and grams (g) with real-time accuracy and charts.',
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

.ton-type-selector {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
    padding-bottom: 16px;
    border-bottom: 1px solid var(--tool-border);
}

.ton-select {
    padding: 8px 12px;
    border: 1.5px solid var(--tool-border);
    border-radius: 8px;
    font-size: 13.5px;
    font-weight: 600;
    color: var(--tool-text-dark);
    background: #ffffff;
    outline: none;
    cursor: pointer;
}

.ton-select:focus {
    border-color: var(--tool-blue);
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
        <span class="pill">Tons to Kilograms Converter</span>
    </nav>

    <h1>Tons to Kilograms Converter</h1>
    <p class="tool-intro">
        Convert tons (Metric Tonnes, US Short Tons, Imperial Long Tons) to kilograms (kg), pounds (lbs), and grams (g) with real-time formulas and charts.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabTToKg" onclick="setDirection('tToKg')">
                <i class="fas fa-arrow-right"></i> Tons to Kilograms
            </button>
            <button class="tool-tab-btn" id="tabKgToT" onclick="setDirection('kgToT')">
                <i class="fas fa-arrow-left"></i> Kilograms to Tons
            </button>
        </div>

        <div class="tool-converter-body">
            <!-- Ton Type Selector -->
            <div class="ton-type-selector">
                <label for="tonTypeSelect" style="font-size: 13px; font-weight: 700; color: #475569;">Ton Standard:</label>
                <select id="tonTypeSelect" class="ton-select" onchange="calculate()">
                    <option value="metric" selected>Metric Ton / Tonne (1 t = 1,000 kg)</option>
                    <option value="us">US Short Ton (1 ton = 907.185 kg / 2,000 lbs)</option>
                    <option value="imperial">Imperial Long Ton (1 ton = 1,016.05 kg / 2,240 lbs)</option>
                </select>
            </div>

            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Tons (t)</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="3.5" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Kilograms (kg)</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="3,500 kg" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Kilograms</div>
                    <div class="r-val" id="resKgVal">3,500 kg</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Pounds</div>
                    <div class="r-val" id="resLbVal">7,716.18 lbs</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Grams</div>
                    <div class="r-val" id="resGVal">3,500,000 g</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>3.5 Metric Tons &times; 1,000 = 3,500 Kilograms</strong></span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick Tons:</span>
                <button type="button" class="quick-time-btn" onclick="setTons(0.5)">0.5 t (500 kg)</button>
                <button type="button" class="quick-time-btn" onclick="setTons(1)">1 t (1,000 kg)</button>
                <button type="button" class="quick-time-btn" onclick="setTons(1.5)">1.5 t (Sedan / 1,500 kg)</button>
                <button type="button" class="quick-time-btn" onclick="setTons(2)">2 t (SUV / 2,000 kg)</button>
                <button type="button" class="quick-time-btn" onclick="setTons(3.5)">3.5 t (Light Truck)</button>
                <button type="button" class="quick-time-btn" onclick="setTons(5)">5 t (5,000 kg)</button>
                <button type="button" class="quick-time-btn" onclick="setTons(10)">10 t (10,000 kg)</button>
                <button type="button" class="quick-time-btn" onclick="setTons(20)">20 t (Shipping Container)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Tons to Kilograms &amp; Pounds Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick look-up chart showing Metric Tonnes, US Short Tons, and Imperial Long Tons in Kilograms and Pounds:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Tons</th>
                        <th>Metric Tonne (kg)</th>
                        <th>US Short Ton (kg)</th>
                        <th>Imperial Long Ton (kg)</th>
                        <th>Pounds (Metric t)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>0.25 ton</td><td>250 kg</td><td>226.80 kg</td><td>254.01 kg</td><td>551.16 lbs</td></tr>
                    <tr><td>0.50 ton</td><td>500 kg</td><td>453.59 kg</td><td>508.02 kg</td><td>1,102.31 lbs</td></tr>
                    <tr><td>1.00 ton</td><td>1,000 kg</td><td>907.18 kg</td><td>1,016.05 kg</td><td>2,204.62 lbs</td></tr>
                    <tr><td>1.50 ton</td><td>1,500 kg</td><td>1,360.78 kg</td><td>1,524.07 kg</td><td>3,306.93 lbs</td></tr>
                    <tr><td>2.00 ton</td><td>2,000 kg</td><td>1,814.37 kg</td><td>2,032.09 kg</td><td>4,409.25 lbs</td></tr>
                    <tr><td>3.00 ton</td><td>3,000 kg</td><td>2,721.55 kg</td><td>3,048.14 kg</td><td>6,613.87 lbs</td></tr>
                    <tr><td>5.00 ton</td><td>5,000 kg</td><td>4,535.92 kg</td><td>5,080.23 kg</td><td>11,023.11 lbs</td></tr>
                    <tr><td>10.00 ton</td><td>10,000 kg</td><td>9,071.85 kg</td><td>10,160.47 kg</td><td>22,046.23 lbs</td></tr>
                    <tr><td>20.00 ton</td><td>20,000 kg</td><td>18,143.69 kg</td><td>20,320.94 kg</td><td>44,092.45 lbs</td></tr>
                    <tr><td>50.00 ton</td><td>50,000 kg</td><td>45,359.24 kg</td><td>50,802.35 kg</td><td>110,231.13 lbs</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'tToKg';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabTToKg').classList.toggle('active', dir === 'tToKg');
    document.getElementById('tabKgToT').classList.toggle('active', dir === 'kgToT');

    if (dir === 'tToKg') {
        document.getElementById('inputLabelText').innerText = 'Tons';
        document.getElementById('outputLabelText').innerText = 'Kilograms (kg)';
        document.getElementById('mainInputVal').value = 3.5;
    } else {
        document.getElementById('inputLabelText').innerText = 'Kilograms (kg)';
        document.getElementById('outputLabelText').innerText = 'Tons';
        document.getElementById('mainInputVal').value = 3500;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'tToKg' ? 'kgToT' : 'tToKg');
}

function getFactor() {
    const type = document.getElementById('tonTypeSelect').value;
    if (type === 'us') return 907.18474;
    if (type === 'imperial') return 1016.0469088;
    return 1000; // Metric
}

function calculate() {
    const val = parseFloat(document.getElementById('mainInputVal').value) || 0;
    const factor = getFactor();
    const tonName = document.getElementById('tonTypeSelect').options[document.getElementById('tonTypeSelect').selectedIndex].text.split('(')[0].trim();

    if (currentDir === 'tToKg') {
        const kg = val * factor;
        const pounds = kg * 2.20462262;
        const grams = kg * 1000;

        const roundedKg = (Math.round(kg * 100) / 100);
        const roundedLb = (Math.round(pounds * 100) / 100);

        document.getElementById('mainOutputVal').value = roundedKg.toLocaleString() + ' kg';
        document.getElementById('res1Label').innerText = 'Kilograms';
        document.getElementById('resKgVal').innerText = roundedKg.toLocaleString() + ' kg';
        
        document.getElementById('res2Label').innerText = 'Pounds';
        document.getElementById('resLbVal').innerText = roundedLb.toLocaleString() + ' lbs';
        
        document.getElementById('res3Label').innerText = 'Grams';
        document.getElementById('resGVal').innerText = Math.round(grams).toLocaleString() + ' g';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} ${tonName} &times; ${factor} = ${roundedKg.toLocaleString()} Kilograms</strong>`;
    } else {
        const tons = val / factor;
        const pounds = val * 2.20462262;
        const grams = val * 1000;

        const roundedTons = (Math.round(tons * 10000) / 10000);
        const roundedLb = (Math.round(pounds * 100) / 100);

        document.getElementById('mainOutputVal').value = roundedTons.toLocaleString() + ' t';
        document.getElementById('res1Label').innerText = 'Tons';
        document.getElementById('resKgVal').innerText = roundedTons.toLocaleString() + ' t';
        
        document.getElementById('res2Label').innerText = 'Pounds';
        document.getElementById('resLbVal').innerText = roundedLb.toLocaleString() + ' lbs';
        
        document.getElementById('res3Label').innerText = 'Grams';
        document.getElementById('resGVal').innerText = Math.round(grams).toLocaleString() + ' g';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Kilograms &divide; ${factor} = ${roundedTons.toLocaleString()} ${tonName}</strong>`;
    }
}

function setTons(t) {
    setDirection('tToKg');
    document.getElementById('mainInputVal').value = t;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
