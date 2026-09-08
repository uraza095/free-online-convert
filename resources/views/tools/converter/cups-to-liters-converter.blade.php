@extends('layouts.app', [
    'title' => 'Cups to Liters Converter - Fast Cups to L Conversion',
    'meta_description' => 'Instantly convert cups (US Customary, Metric, Imperial UK, and US Legal) to liters (L), milliliters (mL), and fluid ounces with recipes and conversion charts.',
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

.cup-type-selector {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
    padding-bottom: 16px;
    border-bottom: 1px solid var(--tool-border);
}

.cup-select {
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

.cup-select:focus {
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
        <span class="pill">Cups to Liters Converter</span>
    </nav>

    <h1>Cups to Liters Converter</h1>
    <p class="tool-intro">
        Convert cups (US Customary, Metric, Imperial UK, and US Legal) to liters (L), milliliters (mL), and fluid ounces with instant accuracy and recipe tables.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabCupToL" onclick="setDirection('cupToL')">
                <i class="fas fa-arrow-right"></i> Cups to Liters
            </button>
            <button class="tool-tab-btn" id="tabLToCup" onclick="setDirection('lToCup')">
                <i class="fas fa-arrow-left"></i> Liters to Cups
            </button>
        </div>

        <div class="tool-converter-body">
            <!-- Cup Standard Selector -->
            <div class="cup-type-selector">
                <label for="cupTypeSelect" style="font-size: 13px; font-weight: 700; color: #475569;">Cup Standard:</label>
                <select id="cupTypeSelect" class="cup-select" onchange="calculate()">
                    <option value="us-customary" selected>US Customary Cup (1 cup = 236.588 mL)</option>
                    <option value="metric">Metric Cup (1 cup = 250 mL)</option>
                    <option value="us-legal">US Legal / Nutrition Cup (1 cup = 240 mL)</option>
                    <option value="imperial">Imperial UK Cup (1 cup = 284.131 mL)</option>
                </select>
            </div>

            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Cups</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="4" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Liters (L)</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="0.9464 L" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Liters</div>
                    <div class="r-val" id="resLVal">0.9464 L</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Milliliters (mL)</div>
                    <div class="r-val" id="resMlVal">946.4 mL</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Fluid Ounces (fl oz)</div>
                    <div class="r-val" id="resOzVal">32.00 fl oz</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>4 US Cups &times; 0.236588 = 0.9464 Liters</strong></span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick Recipe Cups:</span>
                <button type="button" class="quick-time-btn" onclick="setCups(0.25)">1/4 cup (59.1 mL)</button>
                <button type="button" class="quick-time-btn" onclick="setCups(0.333)">1/3 cup (78.9 mL)</button>
                <button type="button" class="quick-time-btn" onclick="setCups(0.5)">1/2 cup (118.3 mL)</button>
                <button type="button" class="quick-time-btn" onclick="setCups(0.75)">3/4 cup (177.4 mL)</button>
                <button type="button" class="quick-time-btn" onclick="setCups(1)">1 cup (236.6 mL / 8 oz)</button>
                <button type="button" class="quick-time-btn" onclick="setCups(2)">2 cups (1 pint / 0.473 L)</button>
                <button type="button" class="quick-time-btn" onclick="setCups(4)">4 cups (1 quart / 0.946 L)</button>
                <button type="button" class="quick-time-btn" onclick="setCups(8)">8 cups (1/2 gal / 1.893 L)</button>
                <button type="button" class="quick-time-btn" onclick="setCups(16)">16 cups (1 gallon / 3.785 L)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Cups to Liters &amp; Milliliters Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick baking and recipe lookup table showing Cups converted to Liters, Milliliters, Tablespoons, and Fluid Ounces:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>US Cups</th>
                        <th>Liters (L)</th>
                        <th>Milliliters (mL)</th>
                        <th>Fluid Ounces</th>
                        <th>Tablespoons (tbsp)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>1/8 cup</td><td>0.0296 L</td><td>29.57 mL</td><td>1.0 fl oz</td><td>2 tbsp</td></tr>
                    <tr><td>1/4 cup</td><td>0.0591 L</td><td>59.15 mL</td><td>2.0 fl oz</td><td>4 tbsp</td></tr>
                    <tr><td>1/3 cup</td><td>0.0789 L</td><td>78.86 mL</td><td>2.67 fl oz</td><td>5.33 tbsp</td></tr>
                    <tr><td>1/2 cup</td><td>0.1183 L</td><td>118.29 mL</td><td>4.0 fl oz</td><td>8 tbsp</td></tr>
                    <tr><td>2/3 cup</td><td>0.1577 L</td><td>157.73 mL</td><td>5.33 fl oz</td><td>10.67 tbsp</td></tr>
                    <tr><td>3/4 cup</td><td>0.1774 L</td><td>177.44 mL</td><td>6.0 fl oz</td><td>12 tbsp</td></tr>
                    <tr><td>1 cup</td><td>0.2366 L</td><td>236.59 mL</td><td>8.0 fl oz</td><td>16 tbsp</td></tr>
                    <tr><td>1.5 cups</td><td>0.3549 L</td><td>354.88 mL</td><td>12.0 fl oz</td><td>24 tbsp</td></tr>
                    <tr><td>2 cups (1 pt)</td><td>0.4732 L</td><td>473.18 mL</td><td>16.0 fl oz</td><td>32 tbsp</td></tr>
                    <tr><td>3 cups</td><td>0.7098 L</td><td>709.76 mL</td><td>24.0 fl oz</td><td>48 tbsp</td></tr>
                    <tr><td>4 cups (1 qt)</td><td>0.9464 L</td><td>946.35 mL</td><td>32.0 fl oz</td><td>64 tbsp</td></tr>
                    <tr><td>8 cups (1/2 gal)</td><td>1.8927 L</td><td>1,892.71 mL</td><td>64.0 fl oz</td><td>128 tbsp</td></tr>
                    <tr><td>16 cups (1 gal)</td><td>3.7854 L</td><td>3,785.41 mL</td><td>128.0 fl oz</td><td>256 tbsp</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'cupToL';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabCupToL').classList.toggle('active', dir === 'cupToL');
    document.getElementById('tabLToCup').classList.toggle('active', dir === 'lToCup');

    if (dir === 'cupToL') {
        document.getElementById('inputLabelText').innerText = 'Cups';
        document.getElementById('outputLabelText').innerText = 'Liters (L)';
        document.getElementById('mainInputVal').value = 4;
    } else {
        document.getElementById('inputLabelText').innerText = 'Liters (L)';
        document.getElementById('outputLabelText').innerText = 'Cups';
        document.getElementById('mainInputVal').value = 0.95;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'cupToL' ? 'lToCup' : 'cupToL');
}

function getFactor() {
    const type = document.getElementById('cupTypeSelect').value;
    if (type === 'metric') return 0.25; // 250 mL
    if (type === 'us-legal') return 0.24; // 240 mL
    if (type === 'imperial') return 0.284130625; // 284.13 mL
    return 0.2365882365; // US Customary (236.59 mL)
}

function calculate() {
    const val = parseFloat(document.getElementById('mainInputVal').value) || 0;
    const factor = getFactor();
    const cupName = document.getElementById('cupTypeSelect').options[document.getElementById('cupTypeSelect').selectedIndex].text.split('(')[0].trim();

    if (currentDir === 'cupToL') {
        const liters = val * factor;
        const ml = liters * 1000;
        const flOz = liters * 33.8140227;

        const roundedL = (Math.round(liters * 10000) / 10000);
        const roundedMl = (Math.round(ml * 10) / 10);
        const roundedOz = (Math.round(flOz * 100) / 100);

        document.getElementById('mainOutputVal').value = roundedL.toLocaleString() + ' L';
        document.getElementById('res1Label').innerText = 'Liters';
        document.getElementById('resLVal').innerText = roundedL.toLocaleString() + ' L';
        
        document.getElementById('res2Label').innerText = 'Milliliters (mL)';
        document.getElementById('resMlVal').innerText = roundedMl.toLocaleString() + ' mL';
        
        document.getElementById('res3Label').innerText = 'Fluid Ounces (fl oz)';
        document.getElementById('resOzVal').innerText = roundedOz.toLocaleString() + ' fl oz';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} ${cupName} &times; ${factor.toFixed(5)} = ${roundedL.toLocaleString()} Liters</strong>`;
    } else {
        const cups = val / factor;
        const ml = val * 1000;
        const flOz = val * 33.8140227;

        const roundedCups = (Math.round(cups * 10000) / 10000);
        const roundedMl = (Math.round(ml * 10) / 10);
        const roundedOz = (Math.round(flOz * 100) / 100);

        document.getElementById('mainOutputVal').value = roundedCups.toLocaleString() + ' cups';
        document.getElementById('res1Label').innerText = 'Total Cups';
        document.getElementById('resLVal').innerText = roundedCups.toLocaleString() + ' cups';
        
        document.getElementById('res2Label').innerText = 'Milliliters (mL)';
        document.getElementById('resMlVal').innerText = roundedMl.toLocaleString() + ' mL';
        
        document.getElementById('res3Label').innerText = 'Fluid Ounces (fl oz)';
        document.getElementById('resOzVal').innerText = roundedOz.toLocaleString() + ' fl oz';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Liters &divide; ${factor.toFixed(5)} = ${roundedCups.toLocaleString()} ${cupName}</strong>`;
    }
}

function setCups(c) {
    setDirection('cupToL');
    document.getElementById('mainInputVal').value = c;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
