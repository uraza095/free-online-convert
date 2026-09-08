@extends('layouts.app', [
    'title' => 'Liters to Quarts Converter - Fast L to qt Conversion',
    'meta_description' => 'Instantly convert liters (L) to quarts (US Liquid, Imperial UK, US Dry), gallons, pints, and cups with real-time decimal precision and lookup charts.',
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

.quart-type-selector {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
    padding-bottom: 16px;
    border-bottom: 1px solid var(--tool-border);
}

.quart-select {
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

.quart-select:focus {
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
        <span class="pill">Liters to Quarts Converter</span>
    </nav>

    <h1>Liters to Quarts Converter</h1>
    <p class="tool-intro">
        Convert liters (L) to quarts (US Liquid, Imperial UK, and US Dry), gallons, and pints with instant precision and lookup tables.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabLToQt" onclick="setDirection('lToQt')">
                <i class="fas fa-arrow-right"></i> Liters to Quarts
            </button>
            <button class="tool-tab-btn" id="tabQtToL" onclick="setDirection('qtToL')">
                <i class="fas fa-arrow-left"></i> Quarts to Liters
            </button>
        </div>

        <div class="tool-converter-body">
            <!-- Quart Standard Selector -->
            <div class="quart-type-selector">
                <label for="quartTypeSelect" style="font-size: 13px; font-weight: 700; color: #475569;">Quart Standard:</label>
                <select id="quartTypeSelect" class="quart-select" onchange="calculate()">
                    <option value="us-liquid" selected>US Liquid Quart (1 qt = 0.946353 L)</option>
                    <option value="imperial">Imperial UK Quart (1 qt = 1.13652 L)</option>
                    <option value="us-dry">US Dry Quart (1 qt = 1.10122 L)</option>
                </select>
            </div>

            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Liters (L)</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="5" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Quarts (qt)</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="5.2834 qt" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Quarts</div>
                    <div class="r-val" id="resQtVal">5.2834 qt</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Pints (pt)</div>
                    <div class="r-val" id="resPtVal">10.5669 pt</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Gallons (gal)</div>
                    <div class="r-val" id="resGalVal">1.3209 gal</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>5 Liters &times; 1.05669 = 5.2834 US Quarts</strong></span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick Liquids:</span>
                <button type="button" class="quick-time-btn" onclick="setLiters(0.5)">0.5 L (0.53 qt)</button>
                <button type="button" class="quick-time-btn" onclick="setLiters(0.946)">0.946 L (1 US Quart exact)</button>
                <button type="button" class="quick-time-btn" onclick="setLiters(1)">1 L (1.057 qt)</button>
                <button type="button" class="quick-time-btn" onclick="setLiters(2)">2 L (2.113 qt)</button>
                <button type="button" class="quick-time-btn" onclick="setLiters(3)">3 L (3.17 qt)</button>
                <button type="button" class="quick-time-btn" onclick="setLiters(4)">4 L (4.227 qt)</button>
                <button type="button" class="quick-time-btn" onclick="setLiters(5)">5 L (5.283 qt)</button>
                <button type="button" class="quick-time-btn" onclick="setLiters(10)">10 L (10.567 qt)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Liters to US &amp; Imperial Quarts Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick culinary and automotive lookup table showing Liters converted to Quarts, Pints, and Fluid Ounces:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Liters (L)</th>
                        <th>US Liquid Quarts</th>
                        <th>Imperial (UK) Quarts</th>
                        <th>US Pints (pt)</th>
                        <th>US Fluid Ounces</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>0.25 L</td><td>0.2642 qt</td><td>0.2200 qt</td><td>0.5283 pt</td><td>8.45 fl oz</td></tr>
                    <tr><td>0.50 L</td><td>0.5283 qt</td><td>0.4399 qt</td><td>1.0567 pt</td><td>16.91 fl oz</td></tr>
                    <tr><td>0.946 L (1 US Qt)</td><td>1.0000 qt</td><td>0.8327 qt</td><td>2.0000 pt</td><td>32.00 fl oz</td></tr>
                    <tr><td>1.00 L</td><td>1.0567 qt</td><td>0.8799 qt</td><td>2.1134 pt</td><td>33.81 fl oz</td></tr>
                    <tr><td>1.136 L (1 UK Qt)</td><td>1.2009 qt</td><td>1.0000 qt</td><td>2.4019 pt</td><td>38.43 fl oz</td></tr>
                    <tr><td>2.00 L</td><td>2.1134 qt</td><td>1.7598 qt</td><td>4.2268 pt</td><td>67.63 fl oz</td></tr>
                    <tr><td>3.00 L</td><td>3.1701 qt</td><td>2.6396 qt</td><td>6.3401 pt</td><td>101.44 fl oz</td></tr>
                    <tr><td>4.00 L</td><td>4.2268 qt</td><td>3.5195 qt</td><td>8.4535 pt</td><td>135.26 fl oz</td></tr>
                    <tr><td>5.00 L (Motor Oil Jug)</td><td>5.2834 qt</td><td>4.3994 qt</td><td>10.5669 pt</td><td>169.07 fl oz</td></tr>
                    <tr><td>10.00 L</td><td>10.5669 qt</td><td>8.7988 qt</td><td>21.1338 pt</td><td>338.14 fl oz</td></tr>
                    <tr><td>20.00 L</td><td>21.1338 qt</td><td>17.5975 qt</td><td>42.2675 pt</td><td>676.28 fl oz</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'lToQt';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabLToQt').classList.toggle('active', dir === 'lToQt');
    document.getElementById('tabQtToL').classList.toggle('active', dir === 'qtToL');

    if (dir === 'lToQt') {
        document.getElementById('inputLabelText').innerText = 'Liters (L)';
        document.getElementById('outputLabelText').innerText = 'Quarts (qt)';
        document.getElementById('mainInputVal').value = 5;
    } else {
        document.getElementById('inputLabelText').innerText = 'Quarts (qt)';
        document.getElementById('outputLabelText').innerText = 'Liters (L)';
        document.getElementById('mainInputVal').value = 5.28;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'lToQt' ? 'qtToL' : 'lToQt');
}

function getFactor() {
    const type = document.getElementById('quartTypeSelect').value;
    if (type === 'imperial') return 1.1365225;
    if (type === 'us-dry') return 1.101220942715;
    return 0.946352946; // US Liquid
}

function calculate() {
    const val = parseFloat(document.getElementById('mainInputVal').value) || 0;
    const factor = getFactor();
    const quartName = document.getElementById('quartTypeSelect').options[document.getElementById('quartTypeSelect').selectedIndex].text.split('(')[0].trim();

    if (currentDir === 'lToQt') {
        const quarts = val / factor;
        const pints = quarts * 2;
        const gallons = quarts / 4;

        const roundedQt = (Math.round(quarts * 10000) / 10000);
        const roundedPt = (Math.round(pints * 10000) / 10000);
        const roundedGal = (Math.round(gallons * 10000) / 10000);

        document.getElementById('mainOutputVal').value = roundedQt.toLocaleString() + ' qt';
        document.getElementById('res1Label').innerText = 'Quarts';
        document.getElementById('resQtVal').innerText = roundedQt.toLocaleString() + ' qt';
        
        document.getElementById('res2Label').innerText = 'Pints (pt)';
        document.getElementById('resPtVal').innerText = roundedPt.toLocaleString() + ' pt';
        
        document.getElementById('res3Label').innerText = 'Gallons (gal)';
        document.getElementById('resGalVal').innerText = roundedGal.toLocaleString() + ' gal';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Liters &divide; ${factor.toFixed(5)} = ${roundedQt.toLocaleString()} ${quartName}</strong>`;
    } else {
        const liters = val * factor;
        const pints = val * 2;
        const gallons = val / 4;

        const roundedL = (Math.round(liters * 10000) / 10000);
        const roundedPt = (Math.round(pints * 100) / 100);
        const roundedGal = (Math.round(gallons * 10000) / 10000);

        document.getElementById('mainOutputVal').value = roundedL.toLocaleString() + ' L';
        document.getElementById('res1Label').innerText = 'Liters';
        document.getElementById('resQtVal').innerText = roundedL.toLocaleString() + ' L';
        
        document.getElementById('res2Label').innerText = 'Pints (pt)';
        document.getElementById('resPtVal').innerText = roundedPt.toLocaleString() + ' pt';
        
        document.getElementById('res3Label').innerText = 'Gallons (gal)';
        document.getElementById('resGalVal').innerText = roundedGal.toLocaleString() + ' gal';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} ${quartName} &times; ${factor.toFixed(5)} = ${roundedL.toLocaleString()} Liters</strong>`;
    }
}

function setLiters(l) {
    setDirection('lToQt');
    document.getElementById('mainInputVal').value = l;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
