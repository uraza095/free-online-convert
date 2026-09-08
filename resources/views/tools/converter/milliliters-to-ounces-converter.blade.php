@extends('layouts.app', [
    'title' => 'Milliliters to Ounces Converter - Fast mL to fl oz Conversion',
    'meta_description' => 'Instantly convert milliliters (mL) to fluid ounces (US fl oz, Imperial UK fl oz), liters, and cups with real-time decimal precision and charts.',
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

.oz-type-selector {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
    padding-bottom: 16px;
    border-bottom: 1px solid var(--tool-border);
}

.oz-select {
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

.oz-select:focus {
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
        <span class="pill">Milliliters to Ounces Converter</span>
    </nav>

    <h1>Milliliters to Ounces Converter</h1>
    <p class="tool-intro">
        Convert milliliters (mL) to fluid ounces (US fl oz, UK Imperial fl oz), tablespoons, and cups with real-time decimal accuracy and lookup charts.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabMlToOz" onclick="setDirection('mlToOz')">
                <i class="fas fa-arrow-right"></i> Milliliters to Fluid Ounces
            </button>
            <button class="tool-tab-btn" id="tabOzToMl" onclick="setDirection('ozToMl')">
                <i class="fas fa-arrow-left"></i> Fluid Ounces to Milliliters
            </button>
        </div>

        <div class="tool-converter-body">
            <!-- Fluid Ounce Standard Selector -->
            <div class="oz-type-selector">
                <label for="ozTypeSelect" style="font-size: 13px; font-weight: 700; color: #475569;">Fluid Ounce Standard:</label>
                <select id="ozTypeSelect" class="oz-select" onchange="calculate()">
                    <option value="us-liquid" selected>US Fluid Ounce (1 fl oz = 29.5735 mL)</option>
                    <option value="imperial">Imperial UK Fluid Ounce (1 fl oz = 28.4131 mL)</option>
                    <option value="us-nutrition">US Nutrition / Labeling (1 fl oz = 30 mL)</option>
                </select>
            </div>

            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Milliliters (mL)</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="250" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Fluid Ounces (fl oz)</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="8.4535 fl oz" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Fluid Ounces</div>
                    <div class="r-val" id="resOzVal">8.4535 fl oz</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">US Cups</div>
                    <div class="r-val" id="resCupVal">1.0567 cups</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Tablespoons (tbsp)</div>
                    <div class="r-val" id="resTbspVal">16.91 tbsp</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>250 Milliliters &divide; 29.5735 = 8.4535 US Fluid Ounces</strong></span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick Beverage &amp; Pharma Volumes:</span>
                <button type="button" class="quick-time-btn" onclick="setMl(5)">5 mL (1 tsp / 0.17 oz)</button>
                <button type="button" class="quick-time-btn" onclick="setMl(15)">15 mL (1 tbsp / 0.51 oz)</button>
                <button type="button" class="quick-time-btn" onclick="setMl(30)">30 mL (Shot / 1.01 oz)</button>
                <button type="button" class="quick-time-btn" onclick="setMl(60)">60 mL (2.03 oz)</button>
                <button type="button" class="quick-time-btn" onclick="setMl(100)">100 mL (TSA Carry-on / 3.38 oz)</button>
                <button type="button" class="quick-time-btn" onclick="setMl(250)">250 mL (1 Cup / 8.45 oz)</button>
                <button type="button" class="quick-time-btn" onclick="setMl(330)">330 mL (Soda Can / 11.16 oz)</button>
                <button type="button" class="quick-time-btn" onclick="setMl(500)">500 mL (Water Bottle / 16.91 oz)</button>
                <button type="button" class="quick-time-btn" onclick="setMl(750)">750 mL (Wine Bottle / 25.36 oz)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Milliliters to Fluid Ounces Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick look-up table showing Milliliters converted to US Fluid Ounces, UK Fluid Ounces, Cups, and Tablespoons:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Milliliters (mL)</th>
                        <th>US Fluid Ounces</th>
                        <th>Imperial (UK) fl oz</th>
                        <th>US Cups</th>
                        <th>Tablespoons (tbsp)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>5 mL</td><td>0.1691 fl oz</td><td>0.1760 fl oz</td><td>0.0211 cups</td><td>0.3381 tbsp</td></tr>
                    <tr><td>10 mL</td><td>0.3381 fl oz</td><td>0.3519 fl oz</td><td>0.0423 cups</td><td>0.6763 tbsp</td></tr>
                    <tr><td>15 mL</td><td>0.5072 fl oz</td><td>0.5279 fl oz</td><td>0.0634 cups</td><td>1.0144 tbsp</td></tr>
                    <tr><td>30 mL</td><td>1.0144 fl oz</td><td>1.0559 fl oz</td><td>0.1268 cups</td><td>2.0288 tbsp</td></tr>
                    <tr><td>50 mL</td><td>1.6907 fl oz</td><td>1.7598 fl oz</td><td>0.2113 cups</td><td>3.3814 tbsp</td></tr>
                    <tr><td>100 mL (Airport Limit)</td><td>3.3814 fl oz</td><td>3.5195 fl oz</td><td>0.4227 cups</td><td>6.7628 tbsp</td></tr>
                    <tr><td>150 mL</td><td>5.0721 fl oz</td><td>5.2793 fl oz</td><td>0.6340 cups</td><td>10.1442 tbsp</td></tr>
                    <tr><td>200 mL</td><td>6.7628 fl oz</td><td>7.0390 fl oz</td><td>0.8454 cups</td><td>13.5256 tbsp</td></tr>
                    <tr><td>250 mL</td><td>8.4535 fl oz</td><td>8.7988 fl oz</td><td>1.0567 cups</td><td>16.9070 tbsp</td></tr>
                    <tr><td>330 mL (Can)</td><td>11.1586 fl oz</td><td>11.6143 fl oz</td><td>1.3948 cups</td><td>22.3173 tbsp</td></tr>
                    <tr><td>500 mL (Bottle)</td><td>16.9070 fl oz</td><td>17.5975 fl oz</td><td>2.1134 cups</td><td>33.8140 tbsp</td></tr>
                    <tr><td>750 mL (Wine)</td><td>25.3605 fl oz</td><td>26.3963 fl oz</td><td>3.1701 cups</td><td>50.7210 tbsp</td></tr>
                    <tr><td>1,000 mL (1 L)</td><td>33.8140 fl oz</td><td>35.1951 fl oz</td><td>4.2268 cups</td><td>67.6280 tbsp</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'mlToOz';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabMlToOz').classList.toggle('active', dir === 'mlToOz');
    document.getElementById('tabOzToMl').classList.toggle('active', dir === 'ozToMl');

    if (dir === 'mlToOz') {
        document.getElementById('inputLabelText').innerText = 'Milliliters (mL)';
        document.getElementById('outputLabelText').innerText = 'Fluid Ounces (fl oz)';
        document.getElementById('mainInputVal').value = 250;
    } else {
        document.getElementById('inputLabelText').innerText = 'Fluid Ounces (fl oz)';
        document.getElementById('outputLabelText').innerText = 'Milliliters (mL)';
        document.getElementById('mainInputVal').value = 8.45;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'mlToOz' ? 'ozToMl' : 'mlToOz');
}

function getFactor() {
    const type = document.getElementById('ozTypeSelect').value;
    if (type === 'imperial') return 28.4130625;
    if (type === 'us-nutrition') return 30.0;
    return 29.5735295625; // US Fluid Ounce
}

function calculate() {
    const val = parseFloat(document.getElementById('mainInputVal').value) || 0;
    const factor = getFactor();
    const ozName = document.getElementById('ozTypeSelect').options[document.getElementById('ozTypeSelect').selectedIndex].text.split('(')[0].trim();

    if (currentDir === 'mlToOz') {
        const flOz = val / factor;
        const cups = val / 236.5882365;
        const tbsp = val / 14.78676478125;

        const roundedOz = (Math.round(flOz * 10000) / 10000);
        const roundedCups = (Math.round(cups * 10000) / 10000);
        const roundedTbsp = (Math.round(tbsp * 100) / 100);

        document.getElementById('mainOutputVal').value = roundedOz.toLocaleString() + ' fl oz';
        document.getElementById('res1Label').innerText = 'Fluid Ounces';
        document.getElementById('resOzVal').innerText = roundedOz.toLocaleString() + ' fl oz';
        
        document.getElementById('res2Label').innerText = 'US Cups';
        document.getElementById('resCupVal').innerText = roundedCups.toLocaleString() + ' cups';
        
        document.getElementById('res3Label').innerText = 'Tablespoons (tbsp)';
        document.getElementById('resTbspVal').innerText = roundedTbsp.toLocaleString() + ' tbsp';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Milliliters &divide; ${factor.toFixed(4)} = ${roundedOz.toLocaleString()} ${ozName}</strong>`;
    } else {
        const ml = val * factor;
        const cups = ml / 236.5882365;
        const tbsp = ml / 14.78676478125;

        const roundedMl = (Math.round(ml * 100) / 100);
        const roundedCups = (Math.round(cups * 10000) / 10000);
        const roundedTbsp = (Math.round(tbsp * 100) / 100);

        document.getElementById('mainOutputVal').value = roundedMl.toLocaleString() + ' mL';
        document.getElementById('res1Label').innerText = 'Milliliters';
        document.getElementById('resOzVal').innerText = roundedMl.toLocaleString() + ' mL';
        
        document.getElementById('res2Label').innerText = 'US Cups';
        document.getElementById('resCupVal').innerText = roundedCups.toLocaleString() + ' cups';
        
        document.getElementById('res3Label').innerText = 'Tablespoons (tbsp)';
        document.getElementById('resTbspVal').innerText = roundedTbsp.toLocaleString() + ' tbsp';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} ${ozName} &times; ${factor.toFixed(4)} = ${roundedMl.toLocaleString()} Milliliters</strong>`;
    }
}

function setMl(m) {
    setDirection('mlToOz');
    document.getElementById('mainInputVal').value = m;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
