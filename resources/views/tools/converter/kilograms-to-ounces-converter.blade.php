@extends('layouts.app', [
    'title' => 'Kilograms to Ounces Converter - Fast kg to oz Conversion',
    'meta_description' => 'Instantly convert kilograms (kg) to ounces (oz), pounds (lbs), and grams (g) with real-time decimal precision, step formulas, and conversion tables.',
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
        <span class="pill">Kilograms to Ounces Converter</span>
    </nav>

    <h1>Kilograms to Ounces Converter</h1>
    <p class="tool-intro">
        Convert kilograms (kg) into ounces (oz), pounds (lbs), and grams (g) with real-time decimal precision, step formulas, and lookup tables.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabKgToOz" onclick="setDirection('kgToOz')">
                <i class="fas fa-arrow-right"></i> Kilograms to Ounces
            </button>
            <button class="tool-tab-btn" id="tabOzToKg" onclick="setDirection('ozToKg')">
                <i class="fas fa-arrow-left"></i> Ounces to Kilograms
            </button>
        </div>

        <div class="tool-converter-body">
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Kilograms (kg)</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="2.5" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Ounces (oz)</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="88.18 oz" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Ounces</div>
                    <div class="r-val" id="resOzVal">88.18 oz</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Pounds</div>
                    <div class="r-val" id="resLbVal">5.51 lbs</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Grams</div>
                    <div class="r-val" id="resGVal">2,500 g</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>2.5 Kilograms &times; 35.27396 = 88.1849 Ounces</strong></span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick Weights:</span>
                <button type="button" class="quick-time-btn" onclick="setKg(0.25)">0.25 kg (8.82 oz)</button>
                <button type="button" class="quick-time-btn" onclick="setKg(0.5)">0.5 kg (17.64 oz)</button>
                <button type="button" class="quick-time-btn" onclick="setKg(1)">1 kg (35.27 oz / 2.2 lbs)</button>
                <button type="button" class="quick-time-btn" onclick="setKg(2)">2 kg (70.55 oz)</button>
                <button type="button" class="quick-time-btn" onclick="setKg(2.5)">2.5 kg (88.18 oz)</button>
                <button type="button" class="quick-time-btn" onclick="setKg(5)">5 kg (176.37 oz)</button>
                <button type="button" class="quick-time-btn" onclick="setKg(10)">10 kg (352.74 oz)</button>
                <button type="button" class="quick-time-btn" onclick="setKg(20)">20 kg (705.48 oz)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Kilograms to Ounces &amp; Pounds Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick look-up table showing kilograms converted into ounces, pounds, and grams:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Kilograms (kg)</th>
                        <th>Ounces (oz)</th>
                        <th>Pounds (lbs)</th>
                        <th>Grams (g)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>0.10 kg</td><td>3.5274 oz</td><td>0.2205 lbs</td><td>100 g</td></tr>
                    <tr><td>0.25 kg</td><td>8.8185 oz</td><td>0.5512 lbs</td><td>250 g</td></tr>
                    <tr><td>0.50 kg</td><td>17.6370 oz</td><td>1.1023 lbs</td><td>500 g</td></tr>
                    <tr><td>0.75 kg</td><td>26.4555 oz</td><td>1.6535 lbs</td><td>750 g</td></tr>
                    <tr><td>1.00 kg</td><td>35.2740 oz</td><td>2.2046 lbs</td><td>1,000 g</td></tr>
                    <tr><td>1.50 kg</td><td>52.9109 oz</td><td>3.3069 lbs</td><td>1,500 g</td></tr>
                    <tr><td>2.00 kg</td><td>70.5479 oz</td><td>4.4092 lbs</td><td>2,000 g</td></tr>
                    <tr><td>2.50 kg</td><td>88.1849 oz</td><td>5.5116 lbs</td><td>2,500 g</td></tr>
                    <tr><td>3.00 kg</td><td>105.8219 oz</td><td>6.6139 lbs</td><td>3,000 g</td></tr>
                    <tr><td>4.00 kg</td><td>141.0958 oz</td><td>8.8185 lbs</td><td>4,000 g</td></tr>
                    <tr><td>5.00 kg</td><td>176.3698 oz</td><td>11.0231 lbs</td><td>5,000 g</td></tr>
                    <tr><td>10.00 kg</td><td>352.7396 oz</td><td>22.0462 lbs</td><td>10,000 g</td></tr>
                    <tr><td>20.00 kg</td><td>705.4792 oz</td><td>44.0925 lbs</td><td>20,000 g</td></tr>
                    <tr><td>50.00 kg</td><td>1,763.6981 oz</td><td>110.2311 lbs</td><td>50,000 g</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'kgToOz';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabKgToOz').classList.toggle('active', dir === 'kgToOz');
    document.getElementById('tabOzToKg').classList.toggle('active', dir === 'ozToKg');

    if (dir === 'kgToOz') {
        document.getElementById('inputLabelText').innerText = 'Kilograms (kg)';
        document.getElementById('outputLabelText').innerText = 'Ounces (oz)';
        document.getElementById('mainInputVal').value = 2.5;
    } else {
        document.getElementById('inputLabelText').innerText = 'Ounces (oz)';
        document.getElementById('outputLabelText').innerText = 'Kilograms (kg)';
        document.getElementById('mainInputVal').value = 88.18;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'kgToOz' ? 'ozToKg' : 'kgToOz');
}

function calculate() {
    const val = parseFloat(document.getElementById('mainInputVal').value) || 0;

    if (currentDir === 'kgToOz') {
        const ounces = val * 35.27396195;
        const pounds = val * 2.20462262;
        const grams = val * 1000;

        const roundedOz = (Math.round(ounces * 100) / 100);
        const roundedLb = (Math.round(pounds * 100) / 100);

        document.getElementById('mainOutputVal').value = roundedOz.toLocaleString() + ' oz';
        document.getElementById('res1Label').innerText = 'Ounces';
        document.getElementById('resOzVal').innerText = roundedOz.toLocaleString() + ' oz';
        
        document.getElementById('res2Label').innerText = 'Pounds';
        document.getElementById('resLbVal').innerText = roundedLb.toLocaleString() + ' lbs';
        
        document.getElementById('res3Label').innerText = 'Grams';
        document.getElementById('resGVal').innerText = Math.round(grams).toLocaleString() + ' g';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Kilograms &times; 35.27396 = ${roundedOz.toLocaleString()} Ounces</strong>`;
    } else {
        const kilograms = val / 35.27396195;
        const pounds = val / 16;
        const grams = kilograms * 1000;

        const roundedKg = (Math.round(kilograms * 10000) / 10000);
        const roundedLb = (Math.round(pounds * 10000) / 10000);

        document.getElementById('mainOutputVal').value = roundedKg.toLocaleString() + ' kg';
        document.getElementById('res1Label').innerText = 'Kilograms';
        document.getElementById('resOzVal').innerText = roundedKg.toLocaleString() + ' kg';
        
        document.getElementById('res2Label').innerText = 'Pounds';
        document.getElementById('resLbVal').innerText = roundedLb.toLocaleString() + ' lbs';
        
        document.getElementById('res3Label').innerText = 'Grams';
        document.getElementById('resGVal').innerText = Math.round(grams).toLocaleString() + ' g';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Ounces &divide; 35.27396 = ${roundedKg.toLocaleString()} Kilograms</strong>`;
    }
}

function setKg(k) {
    setDirection('kgToOz');
    document.getElementById('mainInputVal').value = k;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
