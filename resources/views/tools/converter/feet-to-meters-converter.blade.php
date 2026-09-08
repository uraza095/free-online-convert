@extends('layouts.app', [
    'title' => 'Feet to Meters Converter - Fast ft and Inches to Meters (m) Conversion',
    'meta_description' => 'Instantly convert feet (ft) and inches to meters (m) and centimeters (cm) with live formula calculations, height presets, and conversion charts.',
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
        <span class="pill">Feet to Meters Converter</span>
    </nav>

    <h1>Feet to Meters Converter</h1>
    <p class="tool-intro">
        Convert feet (ft) and inches into meters (m), centimeters (cm), and millimeters (mm) with instant precision and real-time step formulas.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabFtToM" onclick="setDirection('ftToM')">
                <i class="fas fa-arrow-right"></i> Feet to Meters
            </button>
            <button class="tool-tab-btn" id="tabMtoFt" onclick="setDirection('mToFt')">
                <i class="fas fa-arrow-left"></i> Meters to Feet
            </button>
        </div>

        <div class="tool-converter-body">
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Feet (ft)</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="6" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Meters (m)</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="1.8288 m" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Meters</div>
                    <div class="r-val" id="resMVal">1.8288 m</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Centimeters</div>
                    <div class="r-val" id="resCmVal">182.88 cm</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Total Inches</div>
                    <div class="r-val" id="resInVal">72 in</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>6 Feet &times; 0.3048 = 1.8288 Meters</strong></span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick Heights/Lengths:</span>
                <button type="button" class="quick-time-btn" onclick="setFeet(1)">1 ft (0.3048 m)</button>
                <button type="button" class="quick-time-btn" onclick="setFeet(3.28084)">1 Meter (3.28 ft)</button>
                <button type="button" class="quick-time-btn" onclick="setFeet(5)">5 ft (1.524 m)</button>
                <button type="button" class="quick-time-btn" onclick="setFeet(5.5)">5.5 ft (5'6" / 1.68 m)</button>
                <button type="button" class="quick-time-btn" onclick="setFeet(5.75)">5.75 ft (5'9" / 1.75 m)</button>
                <button type="button" class="quick-time-btn" onclick="setFeet(6)">6 ft (1.829 m)</button>
                <button type="button" class="quick-time-btn" onclick="setFeet(6.25)">6.25 ft (6'3" / 1.905 m)</button>
                <button type="button" class="quick-time-btn" onclick="setFeet(10)">10 ft (3.048 m)</button>
                <button type="button" class="quick-time-btn" onclick="setFeet(20)">20 ft (6.096 m)</button>
                <button type="button" class="quick-time-btn" onclick="setFeet(50)">50 ft (15.24 m)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Feet to Meters &amp; Centimeters Conversion Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick look-up table showing common feet measurements converted to meters, centimeters, and inches:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Feet (ft)</th>
                        <th>Feet &amp; Inches</th>
                        <th>Meters (m)</th>
                        <th>Centimeters (cm)</th>
                        <th>Inches (in)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>1 ft</td><td>1 ft 0 in</td><td>0.3048 m</td><td>30.48 cm</td><td>12 in</td></tr>
                    <tr><td>2 ft</td><td>2 ft 0 in</td><td>0.6096 m</td><td>60.96 cm</td><td>24 in</td></tr>
                    <tr><td>3 ft</td><td>3 ft 0 in</td><td>0.9144 m</td><td>91.44 cm</td><td>36 in</td></tr>
                    <tr><td>4 ft</td><td>4 ft 0 in</td><td>1.2192 m</td><td>121.92 cm</td><td>48 in</td></tr>
                    <tr><td>5 ft</td><td>5 ft 0 in</td><td>1.5240 m</td><td>152.40 cm</td><td>60 in</td></tr>
                    <tr><td>5.25 ft</td><td>5 ft 3 in</td><td>1.6002 m</td><td>160.02 cm</td><td>63 in</td></tr>
                    <tr><td>5.50 ft</td><td>5 ft 6 in</td><td>1.6764 m</td><td>167.64 cm</td><td>66 in</td></tr>
                    <tr><td>5.75 ft</td><td>5 ft 9 in</td><td>1.7526 m</td><td>175.26 cm</td><td>69 in</td></tr>
                    <tr><td>5.92 ft</td><td>5 ft 11 in</td><td>1.8034 m</td><td>180.34 cm</td><td>71 in</td></tr>
                    <tr><td>6 ft</td><td>6 ft 0 in</td><td>1.8288 m</td><td>182.88 cm</td><td>72 in</td></tr>
                    <tr><td>6.25 ft</td><td>6 ft 3 in</td><td>1.9050 m</td><td>190.50 cm</td><td>75 in</td></tr>
                    <tr><td>6.50 ft</td><td>6 ft 6 in</td><td>1.9812 m</td><td>198.12 cm</td><td>78 in</td></tr>
                    <tr><td>7 ft</td><td>7 ft 0 in</td><td>2.1336 m</td><td>213.36 cm</td><td>84 in</td></tr>
                    <tr><td>10 ft</td><td>10 ft 0 in</td><td>3.0480 m</td><td>304.80 cm</td><td>120 in</td></tr>
                    <tr><td>20 ft</td><td>20 ft 0 in</td><td>6.0960 m</td><td>609.60 cm</td><td>240 in</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'ftToM';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabFtToM').classList.toggle('active', dir === 'ftToM');
    document.getElementById('tabMtoFt').classList.toggle('active', dir === 'mToFt');

    if (dir === 'ftToM') {
        document.getElementById('inputLabelText').innerText = 'Feet (ft)';
        document.getElementById('outputLabelText').innerText = 'Meters (m)';
        document.getElementById('mainInputVal').value = 6;
    } else {
        document.getElementById('inputLabelText').innerText = 'Meters (m)';
        document.getElementById('outputLabelText').innerText = 'Feet & Inches';
        document.getElementById('mainInputVal').value = 1.8288;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'ftToM' ? 'mToFt' : 'ftToM');
}

function calculate() {
    const val = parseFloat(document.getElementById('mainInputVal').value) || 0;

    if (currentDir === 'ftToM') {
        const meters = val * 0.3048;
        const centimeters = meters * 100;
        const totalInches = val * 12;

        const roundedMeters = (Math.round(meters * 10000) / 10000);
        const roundedCm = (Math.round(centimeters * 100) / 100);
        const roundedIn = (Math.round(totalInches * 100) / 100);

        document.getElementById('mainOutputVal').value = roundedMeters + ' m';
        document.getElementById('res1Label').innerText = 'Meters';
        document.getElementById('resMVal').innerText = roundedMeters + ' m';
        
        document.getElementById('res2Label').innerText = 'Centimeters';
        document.getElementById('resCmVal').innerText = roundedCm + ' cm';
        
        document.getElementById('res3Label').innerText = 'Total Inches';
        document.getElementById('resInVal').innerText = roundedIn + ' in';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Feet &times; 0.3048 = ${roundedMeters} Meters</strong>`;
    } else {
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
        document.getElementById('resMVal').innerText = ftInStr;
        
        document.getElementById('res2Label').innerText = 'Decimal Feet';
        document.getElementById('resCmVal').innerText = decFtStr;
        
        document.getElementById('res3Label').innerText = 'Total Inches';
        document.getElementById('resInVal').innerText = totalInStr;

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Meters &times; 3.28084 = ${(Math.round(totalFeet * 10000) / 10000)} Feet</strong> (${ftInStr})`;
    }
}

function setFeet(f) {
    setDirection('ftToM');
    document.getElementById('mainInputVal').value = f;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
