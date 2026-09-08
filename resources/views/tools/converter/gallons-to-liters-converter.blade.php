@extends('layouts.app', [
    'title' => 'Gallons to Liters Converter - Fast Gal to L Conversion',
    'meta_description' => 'Instantly convert gallons (US Liquid, Imperial UK, US Dry) to liters (L), milliliters (mL), and quarts with real-time accuracy, step formulas, and lookup charts.',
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

.gal-type-selector {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
    padding-bottom: 16px;
    border-bottom: 1px solid var(--tool-border);
}

.gal-select {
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

.gal-select:focus {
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
        <span class="pill">Gallons to Liters Converter</span>
    </nav>

    <h1>Gallons to Liters Converter</h1>
    <p class="tool-intro">
        Convert gallons (US Liquid, Imperial UK, and US Dry) to liters (L), milliliters (mL), and pints with precision and lookup tables.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabGalToL" onclick="setDirection('galToL')">
                <i class="fas fa-arrow-right"></i> Gallons to Liters
            </button>
            <button class="tool-tab-btn" id="tabLToGal" onclick="setDirection('lToGal')">
                <i class="fas fa-arrow-left"></i> Liters to Gallons
            </button>
        </div>

        <div class="tool-converter-body">
            <!-- Gallon Standard Selector -->
            <div class="gal-type-selector">
                <label for="galTypeSelect" style="font-size: 13px; font-weight: 700; color: #475569;">Gallon Standard:</label>
                <select id="galTypeSelect" class="gal-select" onchange="calculate()">
                    <option value="us-liquid" selected>US Liquid Gallon (1 gal = 3.78541 L)</option>
                    <option value="imperial">Imperial UK Gallon (1 gal = 4.54609 L)</option>
                    <option value="us-dry">US Dry Gallon (1 gal = 4.40488 L)</option>
                </select>
            </div>

            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Gallons (gal)</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="5" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Liters (L)</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="18.9271 L" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Liters</div>
                    <div class="r-val" id="resLVal">18.9271 L</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Milliliters</div>
                    <div class="r-val" id="resMlVal">18,927 mL</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">US Quarts</div>
                    <div class="r-val" id="resQtVal">20.00 qt</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>5 US Gallons &times; 3.78541 = 18.9271 Liters</strong></span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick Gallons:</span>
                <button type="button" class="quick-time-btn" onclick="setGallons(0.5)">0.5 gal (1.89 L)</button>
                <button type="button" class="quick-time-btn" onclick="setGallons(1)">1 gal (Milk Jug / 3.79 L)</button>
                <button type="button" class="quick-time-btn" onclick="setGallons(2)">2 gal (7.57 L)</button>
                <button type="button" class="quick-time-btn" onclick="setGallons(5)">5 gal (Water Jug / 18.93 L)</button>
                <button type="button" class="quick-time-btn" onclick="setGallons(10)">10 gal (37.85 L)</button>
                <button type="button" class="quick-time-btn" onclick="setGallons(15)">15 gal (Car Tank / 56.78 L)</button>
                <button type="button" class="quick-time-btn" onclick="setGallons(20)">20 gal (75.71 L)</button>
                <button type="button" class="quick-time-btn" onclick="setGallons(55)">55 gal (Oil Drum / 208.2 L)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Gallons to Liters &amp; Milliliters Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick look-up table showing US Liquid Gallons converted into Liters, Milliliters, Quarts, and Pints:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>US Gallons (gal)</th>
                        <th>Liters (L)</th>
                        <th>Milliliters (mL)</th>
                        <th>US Quarts (qt)</th>
                        <th>US Pints (pt)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>0.25 gal (1 qt)</td><td>0.9464 L</td><td>946 mL</td><td>1.0 qt</td><td>2.0 pt</td></tr>
                    <tr><td>0.50 gal (2 qt)</td><td>1.8927 L</td><td>1,893 mL</td><td>2.0 qt</td><td>4.0 pt</td></tr>
                    <tr><td>1.00 gal</td><td>3.7854 L</td><td>3,785 mL</td><td>4.0 qt</td><td>8.0 pt</td></tr>
                    <tr><td>2.00 gal</td><td>7.5708 L</td><td>7,571 mL</td><td>8.0 qt</td><td>16.0 pt</td></tr>
                    <tr><td>3.00 gal</td><td>11.3562 L</td><td>11,356 mL</td><td>12.0 qt</td><td>24.0 pt</td></tr>
                    <tr><td>5.00 gal (Water Bottle)</td><td>18.9271 L</td><td>18,927 mL</td><td>20.0 qt</td><td>40.0 pt</td></tr>
                    <tr><td>10.00 gal</td><td>37.8541 L</td><td>37,854 mL</td><td>40.0 qt</td><td>80.0 pt</td></tr>
                    <tr><td>15.00 gal (Gas Tank)</td><td>56.7812 L</td><td>56,781 mL</td><td>60.0 qt</td><td>120.0 pt</td></tr>
                    <tr><td>20.00 gal</td><td>75.7082 L</td><td>75,708 mL</td><td>80.0 qt</td><td>160.0 pt</td></tr>
                    <tr><td>30.00 gal</td><td>113.5624 L</td><td>113,562 mL</td><td>120.0 qt</td><td>240.0 pt</td></tr>
                    <tr><td>50.00 gal</td><td>189.2706 L</td><td>189,271 mL</td><td>200.0 qt</td><td>400.0 pt</td></tr>
                    <tr><td>55.00 gal (Barrel)</td><td>208.1976 L</td><td>208,198 mL</td><td>220.0 qt</td><td>440.0 pt</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'galToL';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabGalToL').classList.toggle('active', dir === 'galToL');
    document.getElementById('tabLToGal').classList.toggle('active', dir === 'lToGal');

    if (dir === 'galToL') {
        document.getElementById('inputLabelText').innerText = 'Gallons (gal)';
        document.getElementById('outputLabelText').innerText = 'Liters (L)';
        document.getElementById('mainInputVal').value = 5;
    } else {
        document.getElementById('inputLabelText').innerText = 'Liters (L)';
        document.getElementById('outputLabelText').innerText = 'Gallons (gal)';
        document.getElementById('mainInputVal').value = 18.93;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'galToL' ? 'lToGal' : 'galToL');
}

function getFactor() {
    const type = document.getElementById('galTypeSelect').value;
    if (type === 'imperial') return 4.54609;
    if (type === 'us-dry') return 4.40488377086;
    return 3.785411784; // US Liquid
}

function calculate() {
    const val = parseFloat(document.getElementById('mainInputVal').value) || 0;
    const factor = getFactor();
    const galName = document.getElementById('galTypeSelect').options[document.getElementById('galTypeSelect').selectedIndex].text.split('(')[0].trim();

    if (currentDir === 'galToL') {
        const liters = val * factor;
        const ml = liters * 1000;
        const quarts = val * 4;

        const roundedL = (Math.round(liters * 10000) / 10000);
        const roundedQt = (Math.round(quarts * 100) / 100);

        document.getElementById('mainOutputVal').value = roundedL.toLocaleString() + ' L';
        document.getElementById('res1Label').innerText = 'Liters';
        document.getElementById('resLVal').innerText = roundedL.toLocaleString() + ' L';
        
        document.getElementById('res2Label').innerText = 'Milliliters';
        document.getElementById('resMlVal').innerText = Math.round(ml).toLocaleString() + ' mL';
        
        document.getElementById('res3Label').innerText = 'Quarts';
        document.getElementById('resQtVal').innerText = roundedQt.toLocaleString() + ' qt';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} ${galName} &times; ${factor.toFixed(5)} = ${roundedL.toLocaleString()} Liters</strong>`;
    } else {
        const gallons = val / factor;
        const ml = val * 1000;
        const quarts = gallons * 4;

        const roundedGal = (Math.round(gallons * 10000) / 10000);
        const roundedQt = (Math.round(quarts * 100) / 100);

        document.getElementById('mainOutputVal').value = roundedGal.toLocaleString() + ' gal';
        document.getElementById('res1Label').innerText = 'Gallons';
        document.getElementById('resLVal').innerText = roundedGal.toLocaleString() + ' gal';
        
        document.getElementById('res2Label').innerText = 'Milliliters';
        document.getElementById('resMlVal').innerText = Math.round(ml).toLocaleString() + ' mL';
        
        document.getElementById('res3Label').innerText = 'Quarts';
        document.getElementById('resQtVal').innerText = roundedQt.toLocaleString() + ' qt';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Liters &divide; ${factor.toFixed(5)} = ${roundedGal.toLocaleString()} ${galName}</strong>`;
    }
}

function setGallons(g) {
    setDirection('galToL');
    document.getElementById('mainInputVal').value = g;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
