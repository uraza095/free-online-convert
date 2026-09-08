@extends('layouts.app', [
    'title' => 'Kilograms to Tons Converter - Fast kg to t Conversion',
    'meta_description' => 'Instantly convert kilograms (kg) to tons (Metric Tonnes, US Short Tons, Imperial Long Tons) and pounds (lbs) with real-time decimal precision and charts.',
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
        <span class="pill">Kilograms to Tons Converter</span>
    </nav>

    <h1>Kilograms to Tons Converter</h1>
    <p class="tool-intro">
        Convert kilograms (kg) into metric tonnes (t), US short tons, imperial long tons, and pounds with real-time accuracy and look-up tables.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabKgToT" onclick="setDirection('kgToT')">
                <i class="fas fa-arrow-right"></i> Kilograms to Tons
            </button>
            <button class="tool-tab-btn" id="tabTToKg" onclick="setDirection('tToKg')">
                <i class="fas fa-arrow-left"></i> Tons to Kilograms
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
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Kilograms (kg)</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="2500" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Tons (t)</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="2.5 t" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Tons</div>
                    <div class="r-val" id="resTVal">2.5 t</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Pounds</div>
                    <div class="r-val" id="resLbVal">5,511.56 lbs</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Grams</div>
                    <div class="r-val" id="resGVal">2,500,000 g</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>2,500 Kilograms &divide; 1,000 = 2.5 Metric Tons</strong></span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick Weights:</span>
                <button type="button" class="quick-time-btn" onclick="setKg(500)">500 kg (0.5 t)</button>
                <button type="button" class="quick-time-btn" onclick="setKg(1000)">1,000 kg (1 t)</button>
                <button type="button" class="quick-time-btn" onclick="setKg(1500)">1,500 kg (1.5 t)</button>
                <button type="button" class="quick-time-btn" onclick="setKg(2000)">2,000 kg (2 t)</button>
                <button type="button" class="quick-time-btn" onclick="setKg(2500)">2,500 kg (2.5 t)</button>
                <button type="button" class="quick-time-btn" onclick="setKg(5000)">5,000 kg (5 t)</button>
                <button type="button" class="quick-time-btn" onclick="setKg(10000)">10,000 kg (10 t)</button>
                <button type="button" class="quick-time-btn" onclick="setKg(25000)">25,000 kg (25 t)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Kilograms to Tons &amp; Pounds Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick look-up chart showing kilograms converted into Metric Tonnes, US Short Tons, and Imperial Long Tons:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Kilograms (kg)</th>
                        <th>Metric Tonne (t)</th>
                        <th>US Short Ton</th>
                        <th>Imperial Long Ton</th>
                        <th>Pounds (lbs)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>100 kg</td><td>0.1000 t</td><td>0.1102 ton</td><td>0.0984 ton</td><td>220.46 lbs</td></tr>
                    <tr><td>250 kg</td><td>0.2500 t</td><td>0.2756 ton</td><td>0.2461 ton</td><td>551.16 lbs</td></tr>
                    <tr><td>500 kg</td><td>0.5000 t</td><td>0.5512 ton</td><td>0.4921 ton</td><td>1,102.31 lbs</td></tr>
                    <tr><td>750 kg</td><td>0.7500 t</td><td>0.8267 ton</td><td>0.7382 ton</td><td>1,653.47 lbs</td></tr>
                    <tr><td>1,000 kg</td><td>1.0000 t</td><td>1.1023 ton</td><td>0.9842 ton</td><td>2,204.62 lbs</td></tr>
                    <tr><td>1,500 kg</td><td>1.5000 t</td><td>1.6535 ton</td><td>1.4763 ton</td><td>3,306.93 lbs</td></tr>
                    <tr><td>2,000 kg</td><td>2.0000 t</td><td>2.2046 ton</td><td>1.9684 ton</td><td>4,409.25 lbs</td></tr>
                    <tr><td>2,500 kg</td><td>2.5000 t</td><td>2.7558 ton</td><td>2.4605 ton</td><td>5,511.56 lbs</td></tr>
                    <tr><td>5,000 kg</td><td>5.0000 t</td><td>5.5116 ton</td><td>4.9210 ton</td><td>11,023.11 lbs</td></tr>
                    <tr><td>10,000 kg</td><td>10.0000 t</td><td>11.0231 ton</td><td>9.8421 ton</td><td>22,046.23 lbs</td></tr>
                    <tr><td>25,000 kg</td><td>25.0000 t</td><td>27.5578 ton</td><td>24.6051 ton</td><td>55,115.57 lbs</td></tr>
                    <tr><td>50,000 kg</td><td>50.0000 t</td><td>55.1156 ton</td><td>49.2103 ton</td><td>110,231.13 lbs</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'kgToT';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabKgToT').classList.toggle('active', dir === 'kgToT');
    document.getElementById('tabTToKg').classList.toggle('active', dir === 'tToKg');

    if (dir === 'kgToT') {
        document.getElementById('inputLabelText').innerText = 'Kilograms (kg)';
        document.getElementById('outputLabelText').innerText = 'Tons';
        document.getElementById('mainInputVal').value = 2500;
    } else {
        document.getElementById('inputLabelText').innerText = 'Tons';
        document.getElementById('outputLabelText').innerText = 'Kilograms (kg)';
        document.getElementById('mainInputVal').value = 2.5;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'kgToT' ? 'tToKg' : 'kgToT');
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

    if (currentDir === 'kgToT') {
        const tons = val / factor;
        const pounds = val * 2.20462262;
        const grams = val * 1000;

        const roundedTons = (Math.round(tons * 10000) / 10000);
        const roundedLb = (Math.round(pounds * 100) / 100);

        document.getElementById('mainOutputVal').value = roundedTons.toLocaleString() + ' t';
        document.getElementById('res1Label').innerText = 'Tons';
        document.getElementById('resTVal').innerText = roundedTons.toLocaleString() + ' t';
        
        document.getElementById('res2Label').innerText = 'Pounds';
        document.getElementById('resLbVal').innerText = roundedLb.toLocaleString() + ' lbs';
        
        document.getElementById('res3Label').innerText = 'Grams';
        document.getElementById('resGVal').innerText = Math.round(grams).toLocaleString() + ' g';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val.toLocaleString()} Kilograms &divide; ${factor} = ${roundedTons.toLocaleString()} ${tonName}</strong>`;
    } else {
        const kg = val * factor;
        const pounds = kg * 2.20462262;
        const grams = kg * 1000;

        const roundedKg = (Math.round(kg * 100) / 100);
        const roundedLb = (Math.round(pounds * 100) / 100);

        document.getElementById('mainOutputVal').value = roundedKg.toLocaleString() + ' kg';
        document.getElementById('res1Label').innerText = 'Kilograms';
        document.getElementById('resTVal').innerText = roundedKg.toLocaleString() + ' kg';
        
        document.getElementById('res2Label').innerText = 'Pounds';
        document.getElementById('resLbVal').innerText = roundedLb.toLocaleString() + ' lbs';
        
        document.getElementById('res3Label').innerText = 'Grams';
        document.getElementById('resGVal').innerText = Math.round(grams).toLocaleString() + ' g';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} ${tonName} &times; ${factor} = ${roundedKg.toLocaleString()} Kilograms</strong>`;
    }
}

function setKg(k) {
    setDirection('kgToT');
    document.getElementById('mainInputVal').value = k;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
