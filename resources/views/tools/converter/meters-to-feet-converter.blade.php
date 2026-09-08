@extends('layouts.app', [
    'title' => 'Meters to Feet Converter - Fast m to ft and Inches Conversion',
    'meta_description' => 'Instantly convert meters to feet and inches (m to ft) with decimal, fractional, and total inches breakdowns, real-time formula, and comparison chart.',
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
        <span class="pill">Meters to Feet Converter</span>
    </nav>

    <h1>Meters to Feet Converter</h1>
    <p class="tool-intro">
        Convert meters (m) to feet (ft) and inches with instant precision. Includes decimal feet, exact feet & inches breakdown, total inches, and centimeters.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabMtoFt" onclick="setDirection('mToFt')">
                <i class="fas fa-arrow-right"></i> Meters to Feet
            </button>
            <button class="tool-tab-btn" id="tabFtToM" onclick="setDirection('ftToM')">
                <i class="fas fa-arrow-left"></i> Feet to Meters
            </button>
        </div>

        <div class="tool-converter-body">
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Meters (m)</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="1.8" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Feet &amp; Inches</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="5 ft 10.87 in" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Feet &amp; Inches</div>
                    <div class="r-val" id="resFtInVal">5 ft 10.87 in</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Decimal Feet</div>
                    <div class="r-val" id="resDecFtVal">5.9055 ft</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Total Inches</div>
                    <div class="r-val" id="resInchesVal">70.87 in</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>1.8 Meters &times; 3.28084 = 5.9055 Feet</strong></span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick Heights/Lengths:</span>
                <button type="button" class="quick-time-btn" onclick="setMeters(1)">1 m (3.28 ft)</button>
                <button type="button" class="quick-time-btn" onclick="setMeters(1.5)">1.5 m (4 ft 11 in)</button>
                <button type="button" class="quick-time-btn" onclick="setMeters(1.65)">1.65 m (5 ft 5 in)</button>
                <button type="button" class="quick-time-btn" onclick="setMeters(1.70)">1.70 m (5 ft 7 in)</button>
                <button type="button" class="quick-time-btn" onclick="setMeters(1.75)">1.75 m (5 ft 9 in)</button>
                <button type="button" class="quick-time-btn" onclick="setMeters(1.80)">1.80 m (5 ft 11 in)</button>
                <button type="button" class="quick-time-btn" onclick="setMeters(1.85)">1.85 m (6 ft 1 in)</button>
                <button type="button" class="quick-time-btn" onclick="setMeters(2)">2 m (6.56 ft)</button>
                <button type="button" class="quick-time-btn" onclick="setMeters(5)">5 m (16.4 ft)</button>
                <button type="button" class="quick-time-btn" onclick="setMeters(10)">10 m (32.8 ft)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Meters to Feet &amp; Inches Conversion Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick look-up table showing common human height and architectural meter measurements in feet and inches:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Meters (m)</th>
                        <th>Feet &amp; Inches</th>
                        <th>Decimal Feet</th>
                        <th>Total Inches</th>
                        <th>Centimeters (cm)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>1.00 m</td><td>3 ft 3.37 in</td><td>3.2808 ft</td><td>39.37 in</td><td>100 cm</td></tr>
                    <tr><td>1.50 m</td><td>4 ft 11.06 in</td><td>4.9213 ft</td><td>59.06 in</td><td>150 cm</td></tr>
                    <tr><td>1.55 m</td><td>5 ft 1.02 in</td><td>5.0853 ft</td><td>61.02 in</td><td>155 cm</td></tr>
                    <tr><td>1.60 m</td><td>5 ft 2.99 in</td><td>5.2493 ft</td><td>62.99 in</td><td>160 cm</td></tr>
                    <tr><td>1.65 m</td><td>5 ft 4.96 in</td><td>5.4134 ft</td><td>64.96 in</td><td>165 cm</td></tr>
                    <tr><td>1.70 m</td><td>5 ft 6.93 in</td><td>5.5774 ft</td><td>66.93 in</td><td>170 cm</td></tr>
                    <tr><td>1.75 m</td><td>5 ft 8.90 in</td><td>5.7415 ft</td><td>68.90 in</td><td>175 cm</td></tr>
                    <tr><td>1.80 m</td><td>5 ft 10.87 in</td><td>5.9055 ft</td><td>70.87 in</td><td>180 cm</td></tr>
                    <tr><td>1.85 m</td><td>6 ft 0.83 in</td><td>6.0696 ft</td><td>72.83 in</td><td>185 cm</td></tr>
                    <tr><td>1.90 m</td><td>6 ft 2.80 in</td><td>6.2336 ft</td><td>74.80 in</td><td>190 cm</td></tr>
                    <tr><td>2.00 m</td><td>6 ft 6.74 in</td><td>6.5617 ft</td><td>78.74 in</td><td>200 cm</td></tr>
                    <tr><td>2.50 m</td><td>8 ft 2.43 in</td><td>8.2021 ft</td><td>98.43 in</td><td>250 cm</td></tr>
                    <tr><td>3.00 m</td><td>9 ft 10.11 in</td><td>9.8425 ft</td><td>118.11 in</td><td>300 cm</td></tr>
                    <tr><td>5.00 m</td><td>16 ft 4.85 in</td><td>16.4042 ft</td><td>196.85 in</td><td>500 cm</td></tr>
                    <tr><td>10.00 m</td><td>32 ft 9.70 in</td><td>32.8084 ft</td><td>393.70 in</td><td>1,000 cm</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'mToFt';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabMtoFt').classList.toggle('active', dir === 'mToFt');
    document.getElementById('tabFtToM').classList.toggle('active', dir === 'ftToM');

    if (dir === 'mToFt') {
        document.getElementById('inputLabelText').innerText = 'Meters (m)';
        document.getElementById('outputLabelText').innerText = 'Feet & Inches';
        document.getElementById('mainInputVal').value = 1.8;
    } else {
        document.getElementById('inputLabelText').innerText = 'Feet (ft)';
        document.getElementById('outputLabelText').innerText = 'Meters (m)';
        document.getElementById('mainInputVal').value = 6;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'mToFt' ? 'ftToM' : 'mToFt');
}

function calculate() {
    const val = parseFloat(document.getElementById('mainInputVal').value) || 0;

    if (currentDir === 'mToFt') {
        const totalInches = val * 39.3700787;
        const totalFeet = val * 3.2808399;
        const wholeFeet = Math.floor(totalInches / 12);
        const remInches = (totalInches % 12);
        const roundedRemInches = (Math.round(remInches * 100) / 100);

        const ftInStr = `${wholeFeet} ft ${roundedRemInches} in`;
        const decFtStr = (Math.round(totalFeet * 10000) / 10000) + ' ft';
        const totalInStr = (Math.round(totalInches * 100) / 100) + ' in';

        document.getElementById('mainOutputVal').value = ftInStr;
        document.getElementById('res1Label').innerText = 'Feet & Inches';
        document.getElementById('resFtInVal').innerText = ftInStr;
        
        document.getElementById('res2Label').innerText = 'Decimal Feet';
        document.getElementById('resDecFtVal').innerText = decFtStr;
        
        document.getElementById('res3Label').innerText = 'Total Inches';
        document.getElementById('resInchesVal').innerText = totalInStr;

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Meters &times; 3.28084 = ${(Math.round(totalFeet * 10000) / 10000)} Feet</strong> (${ftInStr})`;
    } else {
        const meters = val * 0.3048;
        const centimeters = meters * 100;
        const totalInches = val * 12;

        const roundedMeters = (Math.round(meters * 10000) / 10000);
        const roundedCm = (Math.round(centimeters * 100) / 100);

        document.getElementById('mainOutputVal').value = roundedMeters + ' m';
        document.getElementById('res1Label').innerText = 'Meters';
        document.getElementById('resFtInVal').innerText = roundedMeters + ' m';
        
        document.getElementById('res2Label').innerText = 'Centimeters';
        document.getElementById('resDecFtVal').innerText = roundedCm + ' cm';
        
        document.getElementById('res3Label').innerText = 'Total Inches';
        document.getElementById('resInchesVal').innerText = totalInches + ' in';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Feet &times; 0.3048 = ${roundedMeters} Meters</strong>`;
    }
}

function setMeters(m) {
    setDirection('mToFt');
    document.getElementById('mainInputVal').value = m;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
