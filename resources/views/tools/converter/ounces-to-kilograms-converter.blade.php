@extends('layouts.app', [
    'title' => 'Ounces to Kilograms Converter - Fast oz to kg Conversion',
    'meta_description' => 'Instantly convert ounces (oz) to kilograms (kg), grams (g), and pounds (lbs) with real-time decimal precision, step formulas, and conversion tables.',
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
        <span class="pill">Ounces to Kilograms Converter</span>
    </nav>

    <h1>Ounces to Kilograms Converter</h1>
    <p class="tool-intro">
        Convert ounces (oz) to kilograms (kg), grams (g), and pounds (lbs) with real-time decimal precision, step-by-step arithmetic formulas, and lookup charts.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabOzToKg" onclick="setDirection('ozToKg')">
                <i class="fas fa-arrow-right"></i> Ounces to Kilograms
            </button>
            <button class="tool-tab-btn" id="tabKgToOz" onclick="setDirection('kgToOz')">
                <i class="fas fa-arrow-left"></i> Kilograms to Ounces
            </button>
        </div>

        <div class="tool-converter-body">
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Ounces (oz)</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="50" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Kilograms (kg)</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="1.4175 kg" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Kilograms</div>
                    <div class="r-val" id="resKgVal">1.4175 kg</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Grams</div>
                    <div class="r-val" id="resGVal">1,417.5 g</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Pounds</div>
                    <div class="r-val" id="resLbVal">3.1250 lbs</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>50 Ounces &times; 0.0283495 = 1.4175 Kilograms</strong></span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick Ounces:</span>
                <button type="button" class="quick-time-btn" onclick="setOunces(8)">8 oz (0.227 kg)</button>
                <button type="button" class="quick-time-btn" onclick="setOunces(16)">16 oz (1 lb / 0.454 kg)</button>
                <button type="button" class="quick-time-btn" onclick="setOunces(32)">32 oz (2 lbs / 0.907 kg)</button>
                <button type="button" class="quick-time-btn" onclick="setOunces(35.274)">35.27 oz (1 kg exact)</button>
                <button type="button" class="quick-time-btn" onclick="setOunces(50)">50 oz (1.417 kg)</button>
                <button type="button" class="quick-time-btn" onclick="setOunces(64)">64 oz (4 lbs / 1.814 kg)</button>
                <button type="button" class="quick-time-btn" onclick="setOunces(100)">100 oz (2.835 kg)</button>
                <button type="button" class="quick-time-btn" onclick="setOunces(160)">160 oz (10 lbs / 4.536 kg)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Ounces to Kilograms &amp; Pounds Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick lookup table showing ounces converted into kilograms, grams, and pounds:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Ounces (oz)</th>
                        <th>Kilograms (kg)</th>
                        <th>Grams (g)</th>
                        <th>Pounds (lbs)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>1 oz</td><td>0.0283 kg</td><td>28.35 g</td><td>0.0625 lbs</td></tr>
                    <tr><td>4 oz (1/4 lb)</td><td>0.1134 kg</td><td>113.40 g</td><td>0.2500 lbs</td></tr>
                    <tr><td>8 oz (1/2 lb)</td><td>0.2268 kg</td><td>226.80 g</td><td>0.5000 lbs</td></tr>
                    <tr><td>12 oz</td><td>0.3402 kg</td><td>340.19 g</td><td>0.7500 lbs</td></tr>
                    <tr><td>16 oz (1 lb)</td><td>0.4536 kg</td><td>453.59 g</td><td>1.0000 lbs</td></tr>
                    <tr><td>24 oz (1.5 lbs)</td><td>0.6804 kg</td><td>680.39 g</td><td>1.5000 lbs</td></tr>
                    <tr><td>32 oz (2 lbs)</td><td>0.9072 kg</td><td>907.18 g</td><td>2.0000 lbs</td></tr>
                    <tr><td>35.27 oz</td><td>1.0000 kg</td><td>1,000.00 g</td><td>2.2046 lbs</td></tr>
                    <tr><td>48 oz (3 lbs)</td><td>1.3608 kg</td><td>1,360.78 g</td><td>3.0000 lbs</td></tr>
                    <tr><td>50 oz</td><td>1.4175 kg</td><td>1,417.48 g</td><td>3.1250 lbs</td></tr>
                    <tr><td>64 oz (4 lbs)</td><td>1.8144 kg</td><td>1,814.37 g</td><td>4.0000 lbs</td></tr>
                    <tr><td>80 oz (5 lbs)</td><td>2.2680 kg</td><td>2,267.96 g</td><td>5.0000 lbs</td></tr>
                    <tr><td>100 oz</td><td>2.8350 kg</td><td>2,834.95 g</td><td>6.2500 lbs</td></tr>
                    <tr><td>160 oz (10 lbs)</td><td>4.5359 kg</td><td>4,535.92 g</td><td>10.0000 lbs</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'ozToKg';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabOzToKg').classList.toggle('active', dir === 'ozToKg');
    document.getElementById('tabKgToOz').classList.toggle('active', dir === 'kgToOz');

    if (dir === 'ozToKg') {
        document.getElementById('inputLabelText').innerText = 'Ounces (oz)';
        document.getElementById('outputLabelText').innerText = 'Kilograms (kg)';
        document.getElementById('mainInputVal').value = 50;
    } else {
        document.getElementById('inputLabelText').innerText = 'Kilograms (kg)';
        document.getElementById('outputLabelText').innerText = 'Ounces (oz)';
        document.getElementById('mainInputVal').value = 1.4175;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'ozToKg' ? 'kgToOz' : 'ozToKg');
}

function calculate() {
    const val = parseFloat(document.getElementById('mainInputVal').value) || 0;

    if (currentDir === 'ozToKg') {
        const grams = val * 28.349523125;
        const kilograms = grams / 1000;
        const pounds = val / 16;

        const roundedKg = (Math.round(kilograms * 10000) / 10000);
        const roundedG = (Math.round(grams * 10) / 10);
        const roundedLb = (Math.round(pounds * 10000) / 10000);

        document.getElementById('mainOutputVal').value = roundedKg.toLocaleString() + ' kg';
        document.getElementById('res1Label').innerText = 'Kilograms';
        document.getElementById('resKgVal').innerText = roundedKg.toLocaleString() + ' kg';
        
        document.getElementById('res2Label').innerText = 'Grams';
        document.getElementById('resGVal').innerText = roundedG.toLocaleString() + ' g';
        
        document.getElementById('res3Label').innerText = 'Pounds';
        document.getElementById('resLbVal').innerText = roundedLb.toLocaleString() + ' lbs';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Ounces &times; 0.0283495 = ${roundedKg.toLocaleString()} Kilograms</strong>`;
    } else {
        const ounces = val * 35.27396195;
        const pounds = val * 2.20462262;
        const grams = val * 1000;

        const roundedOz = (Math.round(ounces * 100) / 100);
        const roundedLb = (Math.round(pounds * 100) / 100);

        document.getElementById('mainOutputVal').value = roundedOz.toLocaleString() + ' oz';
        document.getElementById('res1Label').innerText = 'Ounces';
        document.getElementById('resKgVal').innerText = roundedOz.toLocaleString() + ' oz';
        
        document.getElementById('res2Label').innerText = 'Grams';
        document.getElementById('resGVal').innerText = Math.round(grams).toLocaleString() + ' g';
        
        document.getElementById('res3Label').innerText = 'Pounds';
        document.getElementById('resLbVal').innerText = roundedLb.toLocaleString() + ' lbs';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Kilograms &times; 35.27396 = ${roundedOz.toLocaleString()} Ounces</strong>`;
    }
}

function setOunces(oz) {
    setDirection('ozToKg');
    document.getElementById('mainInputVal').value = oz;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
