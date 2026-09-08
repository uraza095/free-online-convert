@extends('layouts.app', [
    'title' => 'Pounds to Stones Converter - Fast lbs to st Conversion',
    'meta_description' => 'Instantly convert pounds (lbs) to stones (st), kilograms (kg), and ounces (oz) with real-time stones & pounds breakdowns, step formulas, and weight charts.',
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
        <span class="pill">Pounds to Stones Converter</span>
    </nav>

    <h1>Pounds to Stones Converter</h1>
    <p class="tool-intro">
        Convert pounds (lbs) to stones (st), kilograms (kg), and ounces with instant stones & pounds precision, step formulas, and reference charts.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabLbToSt" onclick="setDirection('lbToSt')">
                <i class="fas fa-arrow-right"></i> Pounds to Stones
            </button>
            <button class="tool-tab-btn" id="tabStToLb" onclick="setDirection('stToLb')">
                <i class="fas fa-arrow-left"></i> Stones to Pounds
            </button>
        </div>

        <div class="tool-converter-body">
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Pounds (lbs)</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="160" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Stones &amp; Lbs</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="11 st 6 lbs" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Stones &amp; Pounds</div>
                    <div class="r-val" id="resStVal">11 st 6 lbs</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Decimal Stones</div>
                    <div class="r-val" id="resDecStVal">11.428 st</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Kilograms</div>
                    <div class="r-val" id="resKgVal">72.57 kg</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>160 Pounds &divide; 14 = 11.4286 Stones (11 st 6 lbs)</strong></span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick Weights:</span>
                <button type="button" class="quick-time-btn" onclick="setPounds(120)">120 lbs (8 st 8 lbs)</button>
                <button type="button" class="quick-time-btn" onclick="setPounds(130)">130 lbs (9 st 4 lbs)</button>
                <button type="button" class="quick-time-btn" onclick="setPounds(140)">140 lbs (10 st exact)</button>
                <button type="button" class="quick-time-btn" onclick="setPounds(150)">150 lbs (10 st 10 lbs)</button>
                <button type="button" class="quick-time-btn" onclick="setPounds(160)">160 lbs (11 st 6 lbs)</button>
                <button type="button" class="quick-time-btn" onclick="setPounds(170)">170 lbs (12 st 2 lbs)</button>
                <button type="button" class="quick-time-btn" onclick="setPounds(180)">180 lbs (12 st 12 lbs)</button>
                <button type="button" class="quick-time-btn" onclick="setPounds(196)">196 lbs (14 st exact)</button>
                <button type="button" class="quick-time-btn" onclick="setPounds(200)">200 lbs (14 st 4 lbs)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Pounds to Stones &amp; Kilograms Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick lookup chart showing pounds converted into stones & pounds, decimal stones, and kilograms:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Pounds (lbs)</th>
                        <th>Stones &amp; Pounds</th>
                        <th>Decimal Stones</th>
                        <th>Kilograms (kg)</th>
                        <th>Ounces (oz)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>100 lbs</td><td>7 st 2 lbs</td><td>7.1429 st</td><td>45.3592 kg</td><td>1,600 oz</td></tr>
                    <tr><td>110 lbs</td><td>7 st 12 lbs</td><td>7.8571 st</td><td>49.8952 kg</td><td>1,760 oz</td></tr>
                    <tr><td>120 lbs</td><td>8 st 8 lbs</td><td>8.5714 st</td><td>54.4311 kg</td><td>1,920 oz</td></tr>
                    <tr><td>130 lbs</td><td>9 st 4 lbs</td><td>9.2857 st</td><td>58.9670 kg</td><td>2,080 oz</td></tr>
                    <tr><td>140 lbs</td><td>10 st 0 lbs</td><td>10.0000 st</td><td>63.5029 kg</td><td>2,240 oz</td></tr>
                    <tr><td>150 lbs</td><td>10 st 10 lbs</td><td>10.7143 st</td><td>68.0389 kg</td><td>2,400 oz</td></tr>
                    <tr><td>160 lbs</td><td>11 st 6 lbs</td><td>11.4286 st</td><td>72.5748 kg</td><td>2,560 oz</td></tr>
                    <tr><td>170 lbs</td><td>12 st 2 lbs</td><td>12.1429 st</td><td>77.1107 kg</td><td>2,720 oz</td></tr>
                    <tr><td>180 lbs</td><td>12 st 12 lbs</td><td>12.8571 st</td><td>81.6466 kg</td><td>2,880 oz</td></tr>
                    <tr><td>190 lbs</td><td>13 st 8 lbs</td><td>13.5714 st</td><td>86.1826 kg</td><td>3,040 oz</td></tr>
                    <tr><td>200 lbs</td><td>14 st 4 lbs</td><td>14.2857 st</td><td>90.7185 kg</td><td>3,200 oz</td></tr>
                    <tr><td>210 lbs</td><td>15 st 0 lbs</td><td>15.0000 st</td><td>95.2544 kg</td><td>3,360 oz</td></tr>
                    <tr><td>220 lbs</td><td>15 st 10 lbs</td><td>15.7143 st</td><td>99.7903 kg</td><td>3,520 oz</td></tr>
                    <tr><td>250 lbs</td><td>17 st 12 lbs</td><td>17.8571 st</td><td>113.3981 kg</td><td>4,000 oz</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'lbToSt';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabLbToSt').classList.toggle('active', dir === 'lbToSt');
    document.getElementById('tabStToLb').classList.toggle('active', dir === 'stToLb');

    if (dir === 'lbToSt') {
        document.getElementById('inputLabelText').innerText = 'Pounds (lbs)';
        document.getElementById('outputLabelText').innerText = 'Stones & Lbs';
        document.getElementById('mainInputVal').value = 160;
    } else {
        document.getElementById('inputLabelText').innerText = 'Stones (st)';
        document.getElementById('outputLabelText').innerText = 'Pounds (lbs)';
        document.getElementById('mainInputVal').value = 11.43;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'lbToSt' ? 'stToLb' : 'lbToSt');
}

function calculate() {
    const val = parseFloat(document.getElementById('mainInputVal').value) || 0;

    if (currentDir === 'lbToSt') {
        const stones = Math.floor(val / 14);
        const remPounds = val % 14;
        const decStones = val / 14;
        const kilograms = val * 0.45359237;

        const roundedDecSt = (Math.round(decStones * 1000) / 1000);
        const roundedRemP = (Math.round(remPounds * 10) / 10);
        const roundedKg = (Math.round(kilograms * 100) / 100);

        document.getElementById('mainOutputVal').value = `${stones} st ${roundedRemP} lbs`;
        document.getElementById('res1Label').innerText = 'Stones & Lbs';
        document.getElementById('resStVal').innerText = `${stones} st ${roundedRemP} lbs`;
        
        document.getElementById('res2Label').innerText = 'Decimal Stones';
        document.getElementById('resDecStVal').innerText = `${roundedDecSt} st`;
        
        document.getElementById('res3Label').innerText = 'Kilograms';
        document.getElementById('resKgVal').innerText = `${roundedKg} kg`;

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Pounds &divide; 14 = ${roundedDecSt} Stones (${stones} st ${roundedRemP} lbs)</strong>`;
    } else {
        const pounds = val * 14;
        const kilograms = pounds * 0.45359237;
        const ounces = pounds * 16;

        const roundedLb = (Math.round(pounds * 100) / 100);
        const roundedKg = (Math.round(kilograms * 100) / 100);

        document.getElementById('mainOutputVal').value = roundedLb.toLocaleString() + ' lbs';
        document.getElementById('res1Label').innerText = 'Total Pounds';
        document.getElementById('resStVal').innerText = roundedLb.toLocaleString() + ' lbs';
        
        document.getElementById('res2Label').innerText = 'Kilograms';
        document.getElementById('resDecStVal').innerText = `${roundedKg} kg`;
        
        document.getElementById('res3Label').innerText = 'Total Ounces';
        document.getElementById('resKgVal').innerText = Math.round(ounces).toLocaleString() + ' oz';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Stones &times; 14 = ${roundedLb.toLocaleString()} Pounds</strong>`;
    }
}

function setPounds(p) {
    setDirection('lbToSt');
    document.getElementById('mainInputVal').value = p;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
