@extends('layouts.app', [
    'title' => 'Stones to Pounds Converter - Fast st to lbs Conversion',
    'meta_description' => 'Instantly convert stones (st) to pounds (lbs), kilograms (kg), and ounces (oz) with real-time decimal precision, step formulas, and weight charts.',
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
        <span class="pill">Stones to Pounds Converter</span>
    </nav>

    <h1>Stones to Pounds Converter</h1>
    <p class="tool-intro">
        Convert British stones (st) to pounds (lbs), kilograms (kg), and ounces (oz) with instant precision, step formulas, and imperial weight tables.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabStToLb" onclick="setDirection('stToLb')">
                <i class="fas fa-arrow-right"></i> Stones to Pounds
            </button>
            <button class="tool-tab-btn" id="tabLbToSt" onclick="setDirection('lbToSt')">
                <i class="fas fa-arrow-left"></i> Pounds to Stones
            </button>
        </div>

        <div class="tool-converter-body">
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Stones (st)</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="11" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Pounds (lbs)</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="154 lbs" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Total Pounds</div>
                    <div class="r-val" id="resLbVal">154.0 lbs</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Kilograms</div>
                    <div class="r-val" id="resKgVal">69.85 kg</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Total Ounces</div>
                    <div class="r-val" id="resOzVal">2,464 oz</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>11 Stones &times; 14 = 154 Pounds</strong></span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick Body Weights:</span>
                <button type="button" class="quick-time-btn" onclick="setStones(1)">1 st (14 lbs / 6.35 kg)</button>
                <button type="button" class="quick-time-btn" onclick="setStones(8)">8 st (112 lbs / 50.8 kg)</button>
                <button type="button" class="quick-time-btn" onclick="setStones(9)">9 st (126 lbs / 57.15 kg)</button>
                <button type="button" class="quick-time-btn" onclick="setStones(10)">10 st (140 lbs / 63.5 kg)</button>
                <button type="button" class="quick-time-btn" onclick="setStones(11)">11 st (154 lbs / 69.85 kg)</button>
                <button type="button" class="quick-time-btn" onclick="setStones(12)">12 st (168 lbs / 76.2 kg)</button>
                <button type="button" class="quick-time-btn" onclick="setStones(13)">13 st (182 lbs / 82.55 kg)</button>
                <button type="button" class="quick-time-btn" onclick="setStones(14)">14 st (196 lbs / 88.9 kg)</button>
                <button type="button" class="quick-time-btn" onclick="setStones(15)">15 st (210 lbs / 95.25 kg)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Stones to Pounds &amp; Kilograms Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick look-up table showing British stones converted into total pounds, kilograms, and ounces:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Stones (st)</th>
                        <th>Pounds (lbs)</th>
                        <th>Kilograms (kg)</th>
                        <th>Grams (g)</th>
                        <th>Ounces (oz)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>1 st</td><td>14 lbs</td><td>6.3503 kg</td><td>6,350 g</td><td>224 oz</td></tr>
                    <tr><td>2 st</td><td>28 lbs</td><td>12.7006 kg</td><td>12,701 g</td><td>448 oz</td></tr>
                    <tr><td>5 st</td><td>70 lbs</td><td>31.7515 kg</td><td>31,751 g</td><td>1,120 oz</td></tr>
                    <tr><td>8 st</td><td>112 lbs</td><td>50.8023 kg</td><td>50,802 g</td><td>1,792 oz</td></tr>
                    <tr><td>9 st</td><td>126 lbs</td><td>57.1526 kg</td><td>57,153 g</td><td>2,016 oz</td></tr>
                    <tr><td>10 st</td><td>140 lbs</td><td>63.5029 kg</td><td>63,503 g</td><td>2,240 oz</td></tr>
                    <tr><td>11 st</td><td>154 lbs</td><td>69.8532 kg</td><td>69,853 g</td><td>2,464 oz</td></tr>
                    <tr><td>12 st</td><td>168 lbs</td><td>76.2035 kg</td><td>76,204 g</td><td>2,688 oz</td></tr>
                    <tr><td>13 st</td><td>182 lbs</td><td>82.5538 kg</td><td>82,554 g</td><td>2,912 oz</td></tr>
                    <tr><td>14 st</td><td>196 lbs</td><td>88.9041 kg</td><td>88,904 g</td><td>3,136 oz</td></tr>
                    <tr><td>15 st</td><td>210 lbs</td><td>95.2544 kg</td><td>95,254 g</td><td>3,360 oz</td></tr>
                    <tr><td>16 st</td><td>224 lbs</td><td>101.6047 kg</td><td>101,605 g</td><td>3,584 oz</td></tr>
                    <tr><td>18 st</td><td>252 lbs</td><td>114.3053 kg</td><td>114,305 g</td><td>4,032 oz</td></tr>
                    <tr><td>20 st</td><td>280 lbs</td><td>127.0059 kg</td><td>127,006 g</td><td>4,480 oz</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'stToLb';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabStToLb').classList.toggle('active', dir === 'stToLb');
    document.getElementById('tabLbToSt').classList.toggle('active', dir === 'lbToSt');

    if (dir === 'stToLb') {
        document.getElementById('inputLabelText').innerText = 'Stones (st)';
        document.getElementById('outputLabelText').innerText = 'Pounds (lbs)';
        document.getElementById('mainInputVal').value = 11;
    } else {
        document.getElementById('inputLabelText').innerText = 'Pounds (lbs)';
        document.getElementById('outputLabelText').innerText = 'Stones (st)';
        document.getElementById('mainInputVal').value = 154;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'stToLb' ? 'lbToSt' : 'stToLb');
}

function calculate() {
    const val = parseFloat(document.getElementById('mainInputVal').value) || 0;

    if (currentDir === 'stToLb') {
        const pounds = val * 14;
        const kilograms = pounds * 0.45359237;
        const ounces = pounds * 16;

        const roundedLb = (Math.round(pounds * 100) / 100);
        const roundedKg = (Math.round(kilograms * 100) / 100);
        const roundedOz = (Math.round(ounces * 10) / 10);

        document.getElementById('mainOutputVal').value = roundedLb.toLocaleString() + ' lbs';
        document.getElementById('res1Label').innerText = 'Total Pounds';
        document.getElementById('resLbVal').innerText = roundedLb.toLocaleString() + ' lbs';
        
        document.getElementById('res2Label').innerText = 'Kilograms';
        document.getElementById('resKgVal').innerText = roundedKg.toLocaleString() + ' kg';
        
        document.getElementById('res3Label').innerText = 'Total Ounces';
        document.getElementById('resOzVal').innerText = roundedOz.toLocaleString() + ' oz';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Stones &times; 14 = ${roundedLb.toLocaleString()} Pounds</strong>`;
    } else {
        const stones = Math.floor(val / 14);
        const remPounds = val % 14;
        const decStones = val / 14;
        const kilograms = val * 0.45359237;

        const roundedDecSt = (Math.round(decStones * 1000) / 1000);
        const roundedRemP = (Math.round(remPounds * 10) / 10);
        const roundedKg = (Math.round(kilograms * 100) / 100);

        document.getElementById('mainOutputVal').value = `${stones} st ${roundedRemP} lbs`;
        document.getElementById('res1Label').innerText = 'Stones & Lbs';
        document.getElementById('resLbVal').innerText = `${stones} st ${roundedRemP} lbs`;
        
        document.getElementById('res2Label').innerText = 'Decimal Stones';
        document.getElementById('resKgVal').innerText = `${roundedDecSt} st`;
        
        document.getElementById('res3Label').innerText = 'Kilograms';
        document.getElementById('resOzVal').innerText = `${roundedKg} kg`;

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Pounds &divide; 14 = ${roundedDecSt} Stones (${stones} st ${roundedRemP} lbs)</strong>`;
    }
}

function setStones(st) {
    setDirection('stToLb');
    document.getElementById('mainInputVal').value = st;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
