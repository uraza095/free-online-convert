@extends('layouts.app', [
    'title' => 'Ounces to Grams Converter - Fast oz to g Conversion',
    'meta_description' => 'Instantly convert ounces (oz) to grams (g), kilograms (kg), and milligrams (mg) with real-time decimal precision, baking/kitchen presets, and lookup charts.',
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
        <span class="pill">Ounces to Grams Converter</span>
    </nav>

    <h1>Ounces to Grams Converter</h1>
    <p class="tool-intro">
        Convert ounces (oz) to grams (g), kilograms (kg), and milligrams (mg) with real-time decimal precision, culinary recipe presets, and lookup charts.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabOzToG" onclick="setDirection('ozToG')">
                <i class="fas fa-arrow-right"></i> Ounces to Grams
            </button>
            <button class="tool-tab-btn" id="tabGToOz" onclick="setDirection('gToOz')">
                <i class="fas fa-arrow-left"></i> Grams to Ounces
            </button>
        </div>

        <div class="tool-converter-body">
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Ounces (oz)</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="4" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Grams (g)</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="113.40 g" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Grams</div>
                    <div class="r-val" id="resGVal">113.40 g</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Pounds</div>
                    <div class="r-val" id="resLbVal">0.2500 lbs</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Kilograms</div>
                    <div class="r-val" id="resKgVal">0.1134 kg</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>4 Ounces &times; 28.3495 = 113.3981 Grams</strong></span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick Ounces:</span>
                <button type="button" class="quick-time-btn" onclick="setOunces(0.5)">0.5 oz (14.17 g)</button>
                <button type="button" class="quick-time-btn" onclick="setOunces(1)">1 oz (28.35 g)</button>
                <button type="button" class="quick-time-btn" onclick="setOunces(2)">2 oz (56.70 g)</button>
                <button type="button" class="quick-time-btn" onclick="setOunces(4)">4 oz (1/4 lb / 113.4 g)</button>
                <button type="button" class="quick-time-btn" onclick="setOunces(8)">8 oz (1/2 lb / 226.8 g)</button>
                <button type="button" class="quick-time-btn" onclick="setOunces(12)">12 oz (340.19 g)</button>
                <button type="button" class="quick-time-btn" onclick="setOunces(16)">16 oz (1 lb / 453.59 g)</button>
                <button type="button" class="quick-time-btn" onclick="setOunces(32)">32 oz (2 lbs / 907.18 g)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Ounces to Grams &amp; Kilograms Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick culinary and postal table showing ounces converted to grams, kilograms, and pounds:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Ounces (oz)</th>
                        <th>Grams (g)</th>
                        <th>Kilograms (kg)</th>
                        <th>Pounds (lbs)</th>
                        <th>Milligrams (mg)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>0.25 oz (1/4 oz)</td><td>7.0874 g</td><td>0.0071 kg</td><td>0.0156 lbs</td><td>7,087 mg</td></tr>
                    <tr><td>0.50 oz (1/2 oz)</td><td>14.1748 g</td><td>0.0142 kg</td><td>0.0313 lbs</td><td>14,175 mg</td></tr>
                    <tr><td>1.00 oz</td><td>28.3495 g</td><td>0.0283 kg</td><td>0.0625 lbs</td><td>28,350 mg</td></tr>
                    <tr><td>2.00 oz</td><td>56.6990 g</td><td>0.0567 kg</td><td>0.1250 lbs</td><td>56,699 mg</td></tr>
                    <tr><td>3.00 oz</td><td>85.0486 g</td><td>0.0850 kg</td><td>0.1875 lbs</td><td>85,049 mg</td></tr>
                    <tr><td>4.00 oz (1/4 lb)</td><td>113.3981 g</td><td>0.1134 kg</td><td>0.2500 lbs</td><td>113,398 mg</td></tr>
                    <tr><td>6.00 oz</td><td>170.0971 g</td><td>0.1701 kg</td><td>0.3750 lbs</td><td>170,097 mg</td></tr>
                    <tr><td>8.00 oz (1/2 lb)</td><td>226.7962 g</td><td>0.2268 kg</td><td>0.5000 lbs</td><td>226,796 mg</td></tr>
                    <tr><td>10.00 oz</td><td>283.4952 g</td><td>0.2835 kg</td><td>0.6250 lbs</td><td>283,495 mg</td></tr>
                    <tr><td>12.00 oz (3/4 lb)</td><td>340.1943 g</td><td>0.3402 kg</td><td>0.7500 lbs</td><td>340,194 mg</td></tr>
                    <tr><td>14.00 oz</td><td>396.8933 g</td><td>0.3969 kg</td><td>0.8750 lbs</td><td>396,893 mg</td></tr>
                    <tr><td>16.00 oz (1 lb)</td><td>453.5924 g</td><td>0.4536 kg</td><td>1.0000 lbs</td><td>453,592 mg</td></tr>
                    <tr><td>24.00 oz (1.5 lbs)</td><td>680.3886 g</td><td>0.6804 kg</td><td>1.5000 lbs</td><td>680,389 mg</td></tr>
                    <tr><td>32.00 oz (2 lbs)</td><td>907.1847 g</td><td>0.9072 kg</td><td>2.0000 lbs</td><td>907,185 mg</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'ozToG';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabOzToG').classList.toggle('active', dir === 'ozToG');
    document.getElementById('tabGToOz').classList.toggle('active', dir === 'gToOz');

    if (dir === 'ozToG') {
        document.getElementById('inputLabelText').innerText = 'Ounces (oz)';
        document.getElementById('outputLabelText').innerText = 'Grams (g)';
        document.getElementById('mainInputVal').value = 4;
    } else {
        document.getElementById('inputLabelText').innerText = 'Grams (g)';
        document.getElementById('outputLabelText').innerText = 'Ounces (oz)';
        document.getElementById('mainInputVal').value = 113.4;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'ozToG' ? 'gToOz' : 'ozToG');
}

function calculate() {
    const val = parseFloat(document.getElementById('mainInputVal').value) || 0;

    if (currentDir === 'ozToG') {
        const grams = val * 28.349523125;
        const pounds = val / 16;
        const kilograms = grams / 1000;

        const roundedG = (Math.round(grams * 100) / 100);
        const roundedLb = (Math.round(pounds * 10000) / 10000);
        const roundedKg = (Math.round(kilograms * 10000) / 10000);

        document.getElementById('mainOutputVal').value = roundedG.toLocaleString() + ' g';
        document.getElementById('res1Label').innerText = 'Grams';
        document.getElementById('resGVal').innerText = roundedG.toLocaleString() + ' g';
        
        document.getElementById('res2Label').innerText = 'Pounds';
        document.getElementById('resLbVal').innerText = roundedLb.toLocaleString() + ' lbs';
        
        document.getElementById('res3Label').innerText = 'Kilograms';
        document.getElementById('resKgVal').innerText = roundedKg.toLocaleString() + ' kg';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Ounces &times; 28.3495 = ${roundedG.toLocaleString()} Grams</strong>`;
    } else {
        const ounces = val / 28.349523125;
        const pounds = val / 453.59237;
        const kilograms = val / 1000;

        const roundedOz = (Math.round(ounces * 10000) / 10000);
        const roundedLb = (Math.round(pounds * 10000) / 10000);
        const roundedKg = (Math.round(kilograms * 10000) / 10000);

        document.getElementById('mainOutputVal').value = roundedOz.toLocaleString() + ' oz';
        document.getElementById('res1Label').innerText = 'Ounces';
        document.getElementById('resGVal').innerText = roundedOz.toLocaleString() + ' oz';
        
        document.getElementById('res2Label').innerText = 'Pounds';
        document.getElementById('resLbVal').innerText = roundedLb.toLocaleString() + ' lbs';
        
        document.getElementById('res3Label').innerText = 'Kilograms';
        document.getElementById('resKgVal').innerText = roundedKg.toLocaleString() + ' kg';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Grams &divide; 28.3495 = ${roundedOz.toLocaleString()} Ounces</strong>`;
    }
}

function setOunces(oz) {
    setDirection('ozToG');
    document.getElementById('mainInputVal').value = oz;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
