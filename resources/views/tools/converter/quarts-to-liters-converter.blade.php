@extends('layouts.app', [
    'title' => 'Quarts to Liters Converter - Fast qt to L Conversion',
    'meta_description' => 'Instantly convert quarts (US Liquid, Imperial UK, US Dry) to liters (L), milliliters (mL), and gallons with real-time decimal precision and lookup charts.',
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
        <span class="pill">Quarts to Liters Converter</span>
    </nav>

    <h1>Quarts to Liters Converter</h1>
    <p class="tool-intro">
        Convert quarts (US Liquid, Imperial UK, and US Dry) to liters (L), milliliters (mL), and gallons with instant precision and lookup tables.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabQtToL" onclick="setDirection('qtToL')">
                <i class="fas fa-arrow-right"></i> Quarts to Liters
            </button>
            <button class="tool-tab-btn" id="tabLToQt" onclick="setDirection('lToQt')">
                <i class="fas fa-arrow-left"></i> Liters to Quarts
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
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Quarts (qt)</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="4" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Liters (L)</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="3.7854 L" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Liters</div>
                    <div class="r-val" id="resLVal">3.7854 L</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Milliliters</div>
                    <div class="r-val" id="resMlVal">3,785 mL</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Gallons (gal)</div>
                    <div class="r-val" id="resGalVal">1.0000 gal</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>4 US Quarts &times; 0.946353 = 3.7854 Liters</strong></span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick Quarts:</span>
                <button type="button" class="quick-time-btn" onclick="setQuarts(0.5)">0.5 qt (1 pt / 0.473 L)</button>
                <button type="button" class="quick-time-btn" onclick="setQuarts(1)">1 qt (0.946 L / 32 fl oz)</button>
                <button type="button" class="quick-time-btn" onclick="setQuarts(2)">2 qt (1/2 gal / 1.893 L)</button>
                <button type="button" class="quick-time-btn" onclick="setQuarts(4)">4 qt (1 gal / 3.785 L)</button>
                <button type="button" class="quick-time-btn" onclick="setQuarts(5)">5 qt (Motor Oil Jug / 4.732 L)</button>
                <button type="button" class="quick-time-btn" onclick="setQuarts(8)">8 qt (2 gal / 7.571 L)</button>
                <button type="button" class="quick-time-btn" onclick="setQuarts(12)">12 qt (3 gal / 11.356 L)</button>
                <button type="button" class="quick-time-btn" onclick="setQuarts(20)">20 qt (5 gal / 18.927 L)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Quarts to Liters &amp; Milliliters Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Comprehensive lookup table showing Quarts converted to Liters, Milliliters, Gallons, and Fluid Ounces:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>US Quarts (qt)</th>
                        <th>Liters (L)</th>
                        <th>Milliliters (mL)</th>
                        <th>US Gallons (gal)</th>
                        <th>US Fluid Ounces</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>0.5 qt (1 pt)</td><td>0.4732 L</td><td>473 mL</td><td>0.1250 gal</td><td>16 fl oz</td></tr>
                    <tr><td>1.0 qt</td><td>0.9464 L</td><td>946 mL</td><td>0.2500 gal</td><td>32 fl oz</td></tr>
                    <tr><td>1.5 qt</td><td>1.4195 L</td><td>1,420 mL</td><td>0.3750 gal</td><td>48 fl oz</td></tr>
                    <tr><td>2.0 qt (1/2 gal)</td><td>1.8927 L</td><td>1,893 mL</td><td>0.5000 gal</td><td>64 fl oz</td></tr>
                    <tr><td>3.0 qt</td><td>2.8391 L</td><td>2,839 mL</td><td>0.7500 gal</td><td>96 fl oz</td></tr>
                    <tr><td>4.0 qt (1 gal)</td><td>3.7854 L</td><td>3,785 mL</td><td>1.0000 gal</td><td>128 fl oz</td></tr>
                    <tr><td>5.0 qt (Oil Jug)</td><td>4.7318 L</td><td>4,732 mL</td><td>1.2500 gal</td><td>160 fl oz</td></tr>
                    <tr><td>6.0 qt</td><td>5.6781 L</td><td>5,678 mL</td><td>1.5000 gal</td><td>192 fl oz</td></tr>
                    <tr><td>8.0 qt (2 gal)</td><td>7.5708 L</td><td>7,571 mL</td><td>2.0000 gal</td><td>256 fl oz</td></tr>
                    <tr><td>10.0 qt</td><td>9.4635 L</td><td>9,464 mL</td><td>2.5000 gal</td><td>320 fl oz</td></tr>
                    <tr><td>20.0 qt (5 gal)</td><td>18.9271 L</td><td>18,927 mL</td><td>5.0000 gal</td><td>640 fl oz</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'qtToL';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabQtToL').classList.toggle('active', dir === 'qtToL');
    document.getElementById('tabLToQt').classList.toggle('active', dir === 'lToQt');

    if (dir === 'qtToL') {
        document.getElementById('inputLabelText').innerText = 'Quarts (qt)';
        document.getElementById('outputLabelText').innerText = 'Liters (L)';
        document.getElementById('mainInputVal').value = 4;
    } else {
        document.getElementById('inputLabelText').innerText = 'Liters (L)';
        document.getElementById('outputLabelText').innerText = 'Quarts (qt)';
        document.getElementById('mainInputVal').value = 3.785;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'qtToL' ? 'lToQt' : 'qtToL');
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

    if (currentDir === 'qtToL') {
        const liters = val * factor;
        const ml = liters * 1000;
        const gallons = val / 4;

        const roundedL = (Math.round(liters * 10000) / 10000);
        const roundedGal = (Math.round(gallons * 10000) / 10000);

        document.getElementById('mainOutputVal').value = roundedL.toLocaleString() + ' L';
        document.getElementById('res1Label').innerText = 'Liters';
        document.getElementById('resLVal').innerText = roundedL.toLocaleString() + ' L';
        
        document.getElementById('res2Label').innerText = 'Milliliters';
        document.getElementById('resMlVal').innerText = Math.round(ml).toLocaleString() + ' mL';
        
        document.getElementById('res3Label').innerText = 'Gallons (gal)';
        document.getElementById('resGalVal').innerText = roundedGal.toLocaleString() + ' gal';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} ${quartName} &times; ${factor.toFixed(5)} = ${roundedL.toLocaleString()} Liters</strong>`;
    } else {
        const quarts = val / factor;
        const ml = val * 1000;
        const gallons = quarts / 4;

        const roundedQt = (Math.round(quarts * 10000) / 10000);
        const roundedGal = (Math.round(gallons * 10000) / 10000);

        document.getElementById('mainOutputVal').value = roundedQt.toLocaleString() + ' qt';
        document.getElementById('res1Label').innerText = 'Quarts';
        document.getElementById('resLVal').innerText = roundedQt.toLocaleString() + ' qt';
        
        document.getElementById('res2Label').innerText = 'Milliliters';
        document.getElementById('resMlVal').innerText = Math.round(ml).toLocaleString() + ' mL';
        
        document.getElementById('res3Label').innerText = 'Gallons (gal)';
        document.getElementById('resGalVal').innerText = roundedGal.toLocaleString() + ' gal';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Liters &divide; ${factor.toFixed(5)} = ${roundedQt.toLocaleString()} ${quartName}</strong>`;
    }
}

function setQuarts(q) {
    setDirection('qtToL');
    document.getElementById('mainInputVal').value = q;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
