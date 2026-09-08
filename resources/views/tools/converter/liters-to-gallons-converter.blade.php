@extends('layouts.app', [
    'title' => 'Liters to Gallons Converter - Fast L to Gal Conversion',
    'meta_description' => 'Instantly convert liters (L) to gallons (US Liquid Gallons, Imperial UK Gallons, US Dry Gallons), quarts, and fluid ounces with real-time accuracy and charts.',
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
        <span class="pill">Liters to Gallons Converter</span>
    </nav>

    <h1>Liters to Gallons Converter</h1>
    <p class="tool-intro">
        Convert liters (L) to gallons (US Liquid, Imperial UK, and US Dry) with instant precision, step formulas, and volumetric reference tables.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabLToGal" onclick="setDirection('lToGal')">
                <i class="fas fa-arrow-right"></i> Liters to Gallons
            </button>
            <button class="tool-tab-btn" id="tabGalToL" onclick="setDirection('galToL')">
                <i class="fas fa-arrow-left"></i> Gallons to Liters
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
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Liters (L)</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="10" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Gallons (gal)</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="2.6417 gal" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Gallons</div>
                    <div class="r-val" id="resGalVal">2.6417 gal</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Quarts (qt)</div>
                    <div class="r-val" id="resQtVal">10.5669 qt</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Fluid Ounces (fl oz)</div>
                    <div class="r-val" id="resOzVal">338.14 fl oz</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>10 Liters &divide; 3.78541 = 2.6417 US Gallons</strong></span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick Liquids:</span>
                <button type="button" class="quick-time-btn" onclick="setLiters(1)">1 L (0.264 gal)</button>
                <button type="button" class="quick-time-btn" onclick="setLiters(2)">2 L (Soda Bottle / 0.528 gal)</button>
                <button type="button" class="quick-time-btn" onclick="setLiters(3.785)">3.785 L (1 US Gal)</button>
                <button type="button" class="quick-time-btn" onclick="setLiters(5)">5 L (1.321 gal)</button>
                <button type="button" class="quick-time-btn" onclick="setLiters(10)">10 L (2.642 gal)</button>
                <button type="button" class="quick-time-btn" onclick="setLiters(20)">20 L (Jerry Can / 5.28 gal)</button>
                <button type="button" class="quick-time-btn" onclick="setLiters(40)">40 L (Fuel Tank / 10.57 gal)</button>
                <button type="button" class="quick-time-btn" onclick="setLiters(50)">50 L (13.21 gal)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Liters to US &amp; Imperial Gallons Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Comprehensive volumetric lookup chart comparing Liters to US Liquid Gallons, Imperial UK Gallons, and Quarts:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Liters (L)</th>
                        <th>US Liquid Gallons</th>
                        <th>Imperial (UK) Gallons</th>
                        <th>US Quarts (qt)</th>
                        <th>US Fluid Ounces</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>0.5 L</td><td>0.1321 gal</td><td>0.1100 gal</td><td>0.5283 qt</td><td>16.91 fl oz</td></tr>
                    <tr><td>1.0 L</td><td>0.2642 gal</td><td>0.2200 gal</td><td>1.0567 qt</td><td>33.81 fl oz</td></tr>
                    <tr><td>2.0 L</td><td>0.5283 gal</td><td>0.4399 gal</td><td>2.1134 qt</td><td>67.63 fl oz</td></tr>
                    <tr><td>3.785 L (1 US Gal)</td><td>1.0000 gal</td><td>0.8327 gal</td><td>4.0000 qt</td><td>128.00 fl oz</td></tr>
                    <tr><td>4.546 L (1 UK Gal)</td><td>1.2009 gal</td><td>1.0000 gal</td><td>4.8038 qt</td><td>153.72 fl oz</td></tr>
                    <tr><td>5.0 L</td><td>1.3209 gal</td><td>1.0998 gal</td><td>5.2834 qt</td><td>169.07 fl oz</td></tr>
                    <tr><td>10.0 L</td><td>2.6417 gal</td><td>2.1997 gal</td><td>10.5669 qt</td><td>338.14 fl oz</td></tr>
                    <tr><td>15.0 L</td><td>3.9626 gal</td><td>3.2995 gal</td><td>15.8503 qt</td><td>507.21 fl oz</td></tr>
                    <tr><td>20.0 L (Jerry Can)</td><td>5.2834 gal</td><td>4.3994 gal</td><td>21.1338 qt</td><td>676.28 fl oz</td></tr>
                    <tr><td>30.0 L</td><td>7.9252 gal</td><td>6.5991 gal</td><td>31.7006 qt</td><td>1,014.42 fl oz</td></tr>
                    <tr><td>40.0 L</td><td>10.5669 gal</td><td>8.7988 gal</td><td>42.2675 qt</td><td>1,352.56 fl oz</td></tr>
                    <tr><td>50.0 L</td><td>13.2086 gal</td><td>10.9985 gal</td><td>52.8344 qt</td><td>1,690.70 fl oz</td></tr>
                    <tr><td>100.0 L</td><td>26.4172 gal</td><td>21.9969 gal</td><td>105.6688 qt</td><td>3,381.40 fl oz</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'lToGal';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabLToGal').classList.toggle('active', dir === 'lToGal');
    document.getElementById('tabGalToL').classList.toggle('active', dir === 'galToL');

    if (dir === 'lToGal') {
        document.getElementById('inputLabelText').innerText = 'Liters (L)';
        document.getElementById('outputLabelText').innerText = 'Gallons (gal)';
        document.getElementById('mainInputVal').value = 10;
    } else {
        document.getElementById('inputLabelText').innerText = 'Gallons (gal)';
        document.getElementById('outputLabelText').innerText = 'Liters (L)';
        document.getElementById('mainInputVal').value = 2.64;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'lToGal' ? 'galToL' : 'lToGal');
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
    const galType = document.getElementById('galTypeSelect').value;
    const galName = document.getElementById('galTypeSelect').options[document.getElementById('galTypeSelect').selectedIndex].text.split('(')[0].trim();

    if (currentDir === 'lToGal') {
        const gallons = val / factor;
        const quarts = gallons * 4;
        const flOz = val * 33.8140227;

        const roundedGal = (Math.round(gallons * 10000) / 10000);
        const roundedQt = (Math.round(quarts * 10000) / 10000);
        const roundedOz = (Math.round(flOz * 100) / 100);

        document.getElementById('mainOutputVal').value = roundedGal.toLocaleString() + ' gal';
        document.getElementById('res1Label').innerText = 'Gallons';
        document.getElementById('resGalVal').innerText = roundedGal.toLocaleString() + ' gal';
        
        document.getElementById('res2Label').innerText = 'Quarts (qt)';
        document.getElementById('resQtVal').innerText = roundedQt.toLocaleString() + ' qt';
        
        document.getElementById('res3Label').innerText = 'Fluid Ounces (fl oz)';
        document.getElementById('resOzVal').innerText = roundedOz.toLocaleString() + ' fl oz';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Liters &divide; ${factor.toFixed(5)} = ${roundedGal.toLocaleString()} ${galName}</strong>`;
    } else {
        const liters = val * factor;
        const quarts = val * 4;
        const flOz = liters * 33.8140227;

        const roundedL = (Math.round(liters * 10000) / 10000);
        const roundedQt = (Math.round(quarts * 10000) / 10000);
        const roundedOz = (Math.round(flOz * 100) / 100);

        document.getElementById('mainOutputVal').value = roundedL.toLocaleString() + ' L';
        document.getElementById('res1Label').innerText = 'Liters';
        document.getElementById('resGalVal').innerText = roundedL.toLocaleString() + ' L';
        
        document.getElementById('res2Label').innerText = 'Quarts (qt)';
        document.getElementById('resQtVal').innerText = roundedQt.toLocaleString() + ' qt';
        
        document.getElementById('res3Label').innerText = 'Fluid Ounces (fl oz)';
        document.getElementById('resOzVal').innerText = roundedOz.toLocaleString() + ' fl oz';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} ${galName} &times; ${factor.toFixed(5)} = ${roundedL.toLocaleString()} Liters</strong>`;
    }
}

function setLiters(l) {
    setDirection('lToGal');
    document.getElementById('mainInputVal').value = l;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
