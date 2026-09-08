@extends('layouts.app', [
    'title' => 'Liters to Cups Converter - Fast L to Cups Conversion',
    'meta_description' => 'Instantly convert liters (L) to cups (US Customary, Metric, Imperial UK, and US Legal Cups), fluid ounces, and milliliters with recipes and charts.',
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
        <span class="pill">Liters to Cups Converter</span>
    </nav>

    <h1>Liters to Cups Converter</h1>
    <p class="tool-intro">
        Convert liters (L) to cups (US Customary, Metric, Imperial UK, and US Legal) with instant precision, step formulas, and culinary reference tables.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabLToCup" onclick="setDirection('lToCup')">
                <i class="fas fa-arrow-right"></i> Liters to Cups
            </button>
            <button class="tool-tab-btn" id="tabCupToL" onclick="setDirection('cupToL')">
                <i class="fas fa-arrow-left"></i> Cups to Liters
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
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Liters (L)</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="1" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Cups</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="4.2268 cups" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Total Cups</div>
                    <div class="r-val" id="resCupVal">4.2268 cups</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Fluid Ounces (fl oz)</div>
                    <div class="r-val" id="resOzVal">33.81 fl oz</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Milliliters (mL)</div>
                    <div class="r-val" id="resMlVal">1,000 mL</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>1 Liter &times; 4.22675 = 4.2268 US Cups</strong></span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick Kitchen Volumes:</span>
                <button type="button" class="quick-time-btn" onclick="setLiters(0.25)">0.25 L (1.06 cups / 250 mL)</button>
                <button type="button" class="quick-time-btn" onclick="setLiters(0.5)">0.5 L (2.11 cups / 500 mL)</button>
                <button type="button" class="quick-time-btn" onclick="setLiters(0.75)">0.75 L (3.17 cups / Wine Bottle)</button>
                <button type="button" class="quick-time-btn" onclick="setLiters(1)">1 L (4.23 cups)</button>
                <button type="button" class="quick-time-btn" onclick="setLiters(1.5)">1.5 L (6.34 cups)</button>
                <button type="button" class="quick-time-btn" onclick="setLiters(2)">2 L (8.45 cups)</button>
                <button type="button" class="quick-time-btn" onclick="setLiters(3)">3 L (12.68 cups)</button>
                <button type="button" class="quick-time-btn" onclick="setLiters(3.785)">3.785 L (1 Gallon / 16 cups)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Liters to Cups Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick culinary chart showing Liters converted to US Cups, Metric Cups, Milliliters, and Fluid Ounces:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Liters (L)</th>
                        <th>US Customary Cups</th>
                        <th>Metric Cups (250 mL)</th>
                        <th>Milliliters (mL)</th>
                        <th>US Fluid Ounces</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>0.10 L</td><td>0.4227 cups</td><td>0.4000 cups</td><td>100 mL</td><td>3.38 fl oz</td></tr>
                    <tr><td>0.20 L</td><td>0.8454 cups</td><td>0.8000 cups</td><td>200 mL</td><td>6.76 fl oz</td></tr>
                    <tr><td>0.25 L</td><td>1.0567 cups</td><td>1.0000 cup</td><td>250 mL</td><td>8.45 fl oz</td></tr>
                    <tr><td>0.50 L</td><td>2.1134 cups</td><td>2.0000 cups</td><td>500 mL</td><td>16.91 fl oz</td></tr>
                    <tr><td>0.75 L</td><td>3.1701 cups</td><td>3.0000 cups</td><td>750 mL</td><td>25.36 fl oz</td></tr>
                    <tr><td>1.00 L</td><td>4.2268 cups</td><td>4.0000 cups</td><td>1,000 mL</td><td>33.81 fl oz</td></tr>
                    <tr><td>1.25 L</td><td>5.2834 cups</td><td>5.0000 cups</td><td>1,250 mL</td><td>42.27 fl oz</td></tr>
                    <tr><td>1.50 L</td><td>6.3401 cups</td><td>6.0000 cups</td><td>1,500 mL</td><td>50.72 fl oz</td></tr>
                    <tr><td>2.00 L</td><td>8.4535 cups</td><td>8.0000 cups</td><td>2,000 mL</td><td>67.63 fl oz</td></tr>
                    <tr><td>2.50 L</td><td>10.5669 cups</td><td>10.0000 cups</td><td>2,500 mL</td><td>84.54 fl oz</td></tr>
                    <tr><td>3.00 L</td><td>12.6803 cups</td><td>12.0000 cups</td><td>3,000 mL</td><td>101.44 fl oz</td></tr>
                    <tr><td>3.785 L (1 Gal)</td><td>16.0000 cups</td><td>15.1416 cups</td><td>3,785 mL</td><td>128.00 fl oz</td></tr>
                    <tr><td>5.00 L</td><td>21.1338 cups</td><td>20.0000 cups</td><td>5,000 mL</td><td>169.07 fl oz</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'lToCup';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabLToCup').classList.toggle('active', dir === 'lToCup');
    document.getElementById('tabCupToL').classList.toggle('active', dir === 'cupToL');

    if (dir === 'lToCup') {
        document.getElementById('inputLabelText').innerText = 'Liters (L)';
        document.getElementById('outputLabelText').innerText = 'Cups';
        document.getElementById('mainInputVal').value = 1;
    } else {
        document.getElementById('inputLabelText').innerText = 'Cups';
        document.getElementById('outputLabelText').innerText = 'Liters (L)';
        document.getElementById('mainInputVal').value = 4.23;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'lToCup' ? 'cupToL' : 'lToCup');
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

    if (currentDir === 'lToCup') {
        const cups = val / factor;
        const ml = val * 1000;
        const flOz = val * 33.8140227;

        const roundedCups = (Math.round(cups * 10000) / 10000);
        const roundedOz = (Math.round(flOz * 100) / 100);

        document.getElementById('mainOutputVal').value = roundedCups.toLocaleString() + ' cups';
        document.getElementById('res1Label').innerText = 'Total Cups';
        document.getElementById('resCupVal').innerText = roundedCups.toLocaleString() + ' cups';
        
        document.getElementById('res2Label').innerText = 'Fluid Ounces (fl oz)';
        document.getElementById('resOzVal').innerText = roundedOz.toLocaleString() + ' fl oz';
        
        document.getElementById('res3Label').innerText = 'Milliliters (mL)';
        document.getElementById('resMlVal').innerText = Math.round(ml).toLocaleString() + ' mL';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Liters &divide; ${factor.toFixed(5)} = ${roundedCups.toLocaleString()} ${cupName}</strong>`;
    } else {
        const liters = val * factor;
        const ml = liters * 1000;
        const flOz = liters * 33.8140227;

        const roundedL = (Math.round(liters * 10000) / 10000);
        const roundedOz = (Math.round(flOz * 100) / 100);

        document.getElementById('mainOutputVal').value = roundedL.toLocaleString() + ' L';
        document.getElementById('res1Label').innerText = 'Liters';
        document.getElementById('resCupVal').innerText = roundedL.toLocaleString() + ' L';
        
        document.getElementById('res2Label').innerText = 'Fluid Ounces (fl oz)';
        document.getElementById('resOzVal').innerText = roundedOz.toLocaleString() + ' fl oz';
        
        document.getElementById('res3Label').innerText = 'Milliliters (mL)';
        document.getElementById('resMlVal').innerText = Math.round(ml).toLocaleString() + ' mL';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} ${cupName} &times; ${factor.toFixed(5)} = ${roundedL.toLocaleString()} Liters</strong>`;
    }
}

function setLiters(l) {
    setDirection('lToCup');
    document.getElementById('mainInputVal').value = l;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
