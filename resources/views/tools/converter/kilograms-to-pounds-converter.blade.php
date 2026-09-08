@extends('layouts.app', [
    'title' => 'Kilograms to Pounds Converter - Fast kg to lbs Conversion',
    'meta_description' => 'Instantly convert kilograms (kg) to pounds (lbs), ounces (oz), and stones (st) with real-time decimal precision, step formulas, and weight charts.',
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
        <span class="pill">Kilograms to Pounds Converter</span>
    </nav>

    <h1>Kilograms to Pounds Converter</h1>
    <p class="tool-intro">
        Convert kilograms (kg) to pounds (lbs), ounces (oz), and stones (st) with instant precision, step-by-step arithmetic formulas, and reference tables.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabKgToLb" onclick="setDirection('kgToLb')">
                <i class="fas fa-arrow-right"></i> Kilograms to Pounds
            </button>
            <button class="tool-tab-btn" id="tabLbToKg" onclick="setDirection('lbToKg')">
                <i class="fas fa-arrow-left"></i> Pounds to Kilograms
            </button>
        </div>

        <div class="tool-converter-body">
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Kilograms (kg)</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="70" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Pounds (lbs)</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="154.32 lbs" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Total Pounds</div>
                    <div class="r-val" id="resLbVal">154.32 lbs</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Pounds &amp; Ounces</div>
                    <div class="r-val" id="resLbOzVal">154 lbs 5.2 oz</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Stones &amp; Lbs</div>
                    <div class="r-val" id="resStVal">11 st 0.3 lbs</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>70 Kilograms &times; 2.204623 = 154.3236 Pounds</strong></span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick Weights:</span>
                <button type="button" class="quick-time-btn" onclick="setKg(1)">1 kg (2.2 lbs)</button>
                <button type="button" class="quick-time-btn" onclick="setKg(5)">5 kg (11.02 lbs)</button>
                <button type="button" class="quick-time-btn" onclick="setKg(10)">10 kg (22.05 lbs)</button>
                <button type="button" class="quick-time-btn" onclick="setKg(20)">20 kg (Luggage / 44.09 lbs)</button>
                <button type="button" class="quick-time-btn" onclick="setKg(23)">23 kg (Airline / 50.71 lbs)</button>
                <button type="button" class="quick-time-btn" onclick="setKg(50)">50 kg (110.23 lbs)</button>
                <button type="button" class="quick-time-btn" onclick="setKg(60)">60 kg (132.28 lbs)</button>
                <button type="button" class="quick-time-btn" onclick="setKg(70)">70 kg (154.32 lbs)</button>
                <button type="button" class="quick-time-btn" onclick="setKg(80)">80 kg (176.37 lbs)</button>
                <button type="button" class="quick-time-btn" onclick="setKg(100)">100 kg (220.46 lbs)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Kilograms to Pounds &amp; Ounces Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick look-up table showing kilograms converted into decimal pounds, pounds & ounces, stones, and grams:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Kilograms (kg)</th>
                        <th>Pounds (lbs)</th>
                        <th>Pounds &amp; Ounces</th>
                        <th>Stones (st)</th>
                        <th>Grams (g)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>0.5 kg</td><td>1.1023 lbs</td><td>1 lb 1.6 oz</td><td>0.0787 st</td><td>500 g</td></tr>
                    <tr><td>1 kg</td><td>2.2046 lbs</td><td>2 lbs 3.3 oz</td><td>0.1575 st</td><td>1,000 g</td></tr>
                    <tr><td>2 kg</td><td>4.4092 lbs</td><td>4 lbs 6.5 oz</td><td>0.3150 st</td><td>2,000 g</td></tr>
                    <tr><td>5 kg</td><td>11.0231 lbs</td><td>11 lbs 0.4 oz</td><td>0.7874 st</td><td>5,000 g</td></tr>
                    <tr><td>10 kg</td><td>22.0462 lbs</td><td>22 lbs 0.7 oz</td><td>1.5747 st</td><td>10,000 g</td></tr>
                    <tr><td>15 kg</td><td>33.0693 lbs</td><td>33 lbs 1.1 oz</td><td>2.3621 st</td><td>15,000 g</td></tr>
                    <tr><td>20 kg (Baggage)</td><td>44.0925 lbs</td><td>44 lbs 1.5 oz</td><td>3.1495 st</td><td>20,000 g</td></tr>
                    <tr><td>23 kg (Airline Max)</td><td>50.7063 lbs</td><td>50 lbs 11.3 oz</td><td>3.6219 st</td><td>23,000 g</td></tr>
                    <tr><td>30 kg</td><td>66.1387 lbs</td><td>66 lbs 2.2 oz</td><td>4.7242 st</td><td>30,000 g</td></tr>
                    <tr><td>50 kg</td><td>110.2311 lbs</td><td>110 lbs 3.7 oz</td><td>7.8737 st</td><td>50,000 g</td></tr>
                    <tr><td>60 kg</td><td>132.2774 lbs</td><td>132 lbs 4.4 oz</td><td>9.4484 st</td><td>60,000 g</td></tr>
                    <tr><td>70 kg</td><td>154.3236 lbs</td><td>154 lbs 5.2 oz</td><td>11.0231 st</td><td>70,000 g</td></tr>
                    <tr><td>80 kg</td><td>176.3698 lbs</td><td>176 lbs 5.9 oz</td><td>12.5978 st</td><td>80,000 g</td></tr>
                    <tr><td>90 kg</td><td>198.4160 lbs</td><td>198 lbs 6.7 oz</td><td>14.1726 st</td><td>90,000 g</td></tr>
                    <tr><td>100 kg</td><td>220.4623 lbs</td><td>220 lbs 7.4 oz</td><td>15.7473 st</td><td>100,000 g</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'kgToLb';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabKgToLb').classList.toggle('active', dir === 'kgToLb');
    document.getElementById('tabLbToKg').classList.toggle('active', dir === 'lbToKg');

    if (dir === 'kgToLb') {
        document.getElementById('inputLabelText').innerText = 'Kilograms (kg)';
        document.getElementById('outputLabelText').innerText = 'Pounds (lbs)';
        document.getElementById('mainInputVal').value = 70;
    } else {
        document.getElementById('inputLabelText').innerText = 'Pounds (lbs)';
        document.getElementById('outputLabelText').innerText = 'Kilograms (kg)';
        document.getElementById('mainInputVal').value = 154.32;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'kgToLb' ? 'lbToKg' : 'kgToLb');
}

function calculate() {
    const val = parseFloat(document.getElementById('mainInputVal').value) || 0;

    if (currentDir === 'kgToLb') {
        const totalPounds = val * 2.20462262185;
        const wholePounds = Math.floor(totalPounds);
        const remOunces = (totalPounds - wholePounds) * 16;
        const stones = Math.floor(totalPounds / 14);
        const remStPounds = (totalPounds % 14);

        const roundedPounds = (Math.round(totalPounds * 100) / 100);
        const roundedOz = (Math.round(remOunces * 10) / 10);
        const roundedStPounds = (Math.round(remStPounds * 10) / 10);

        document.getElementById('mainOutputVal').value = roundedPounds.toLocaleString() + ' lbs';
        document.getElementById('res1Label').innerText = 'Total Pounds';
        document.getElementById('resLbVal').innerText = roundedPounds.toLocaleString() + ' lbs';
        
        document.getElementById('res2Label').innerText = 'Pounds & Ounces';
        document.getElementById('resLbOzVal').innerText = `${wholePounds.toLocaleString()} lbs ${roundedOz} oz`;
        
        document.getElementById('res3Label').innerText = 'Stones & Lbs';
        document.getElementById('resStVal').innerText = `${stones} st ${roundedStPounds} lbs`;

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Kilograms &times; 2.204623 = ${roundedPounds.toLocaleString()} Pounds</strong>`;
    } else {
        const kilograms = val / 2.20462262185;
        const grams = kilograms * 1000;
        const stones = Math.floor(val / 14);
        const remStPounds = (val % 14);

        const roundedKg = (Math.round(kilograms * 1000) / 1000);
        const roundedStPounds = (Math.round(remStPounds * 10) / 10);

        document.getElementById('mainOutputVal').value = roundedKg.toLocaleString() + ' kg';
        document.getElementById('res1Label').innerText = 'Kilograms';
        document.getElementById('resLbVal').innerText = roundedKg.toLocaleString() + ' kg';
        
        document.getElementById('res2Label').innerText = 'Grams';
        document.getElementById('resLbOzVal').innerText = Math.round(grams).toLocaleString() + ' g';
        
        document.getElementById('res3Label').innerText = 'Stones & Lbs';
        document.getElementById('resStVal').innerText = `${stones} st ${roundedStPounds} lbs`;

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Pounds &divide; 2.204623 = ${roundedKg.toLocaleString()} Kilograms</strong>`;
    }
}

function setKg(k) {
    setDirection('kgToLb');
    document.getElementById('mainInputVal').value = k;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
