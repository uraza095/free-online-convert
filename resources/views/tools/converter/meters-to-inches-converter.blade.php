@extends('layouts.app', [
    'title' => 'Meters to Inches Converter - Convert Meters (m) to Inches (in)',
    'meta_description' => 'Instantly convert meters to inches (m to in) and feet with real-time decimal precision, fractional inches, formula breakdowns, and conversion charts.',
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
        <span class="pill">Meters to Inches Converter</span>
    </nav>

    <h1>Meters to Inches Converter</h1>
    <p class="tool-intro">
        Convert meters (m) to inches (in) and feet with real-time decimal precision, fractional inches breakdowns, formulas, and conversion tables.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabMtoIn" onclick="setDirection('mToIn')">
                <i class="fas fa-arrow-right"></i> Meters to Inches
            </button>
            <button class="tool-tab-btn" id="tabInToM" onclick="setDirection('inToM')">
                <i class="fas fa-arrow-left"></i> Inches to Meters
            </button>
        </div>

        <div class="tool-converter-body">
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Meters (m)</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="1.5" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Inches (in)</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="59.06 in" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Total Inches</div>
                    <div class="r-val" id="resInVal">59.06 in</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Feet &amp; Inches</div>
                    <div class="r-val" id="resFtInVal">4 ft 11.06 in</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Centimeters</div>
                    <div class="r-val" id="resCmVal">150 cm</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>1.5 Meters &times; 39.3701 = 59.0551 Inches</strong></span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick Lengths:</span>
                <button type="button" class="quick-time-btn" onclick="setMeters(0.25)">0.25 m (9.84 in)</button>
                <button type="button" class="quick-time-btn" onclick="setMeters(0.5)">0.5 m (19.69 in)</button>
                <button type="button" class="quick-time-btn" onclick="setMeters(1)">1 m (39.37 in)</button>
                <button type="button" class="quick-time-btn" onclick="setMeters(1.2)">1.2 m (47.24 in)</button>
                <button type="button" class="quick-time-btn" onclick="setMeters(1.5)">1.5 m (59.06 in)</button>
                <button type="button" class="quick-time-btn" onclick="setMeters(1.8)">1.8 m (70.87 in)</button>
                <button type="button" class="quick-time-btn" onclick="setMeters(2)">2 m (78.74 in)</button>
                <button type="button" class="quick-time-btn" onclick="setMeters(2.5)">2.5 m (98.43 in)</button>
                <button type="button" class="quick-time-btn" onclick="setMeters(3)">3 m (118.11 in)</button>
                <button type="button" class="quick-time-btn" onclick="setMeters(5)">5 m (196.85 in)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Meters to Inches &amp; Feet Conversion Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick look-up table showing meters converted into total inches, feet & inches, and centimeters:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Meters (m)</th>
                        <th>Inches (in)</th>
                        <th>Feet &amp; Inches</th>
                        <th>Decimal Feet</th>
                        <th>Centimeters (cm)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>0.10 m</td><td>3.937 in</td><td>0 ft 3.94 in</td><td>0.328 ft</td><td>10 cm</td></tr>
                    <tr><td>0.25 m</td><td>9.843 in</td><td>0 ft 9.84 in</td><td>0.820 ft</td><td>25 cm</td></tr>
                    <tr><td>0.50 m</td><td>19.685 in</td><td>1 ft 7.69 in</td><td>1.640 ft</td><td>50 cm</td></tr>
                    <tr><td>0.75 m</td><td>29.528 in</td><td>2 ft 5.53 in</td><td>2.461 ft</td><td>75 cm</td></tr>
                    <tr><td>1.00 m</td><td>39.370 in</td><td>3 ft 3.37 in</td><td>3.281 ft</td><td>100 cm</td></tr>
                    <tr><td>1.25 m</td><td>49.213 in</td><td>4 ft 1.21 in</td><td>4.101 ft</td><td>125 cm</td></tr>
                    <tr><td>1.50 m</td><td>59.055 in</td><td>4 ft 11.06 in</td><td>4.921 ft</td><td>150 cm</td></tr>
                    <tr><td>1.75 m</td><td>68.898 in</td><td>5 ft 8.90 in</td><td>5.741 ft</td><td>175 cm</td></tr>
                    <tr><td>2.00 m</td><td>78.740 in</td><td>6 ft 6.74 in</td><td>6.562 ft</td><td>200 cm</td></tr>
                    <tr><td>2.50 m</td><td>98.425 in</td><td>8 ft 2.43 in</td><td>8.202 ft</td><td>250 cm</td></tr>
                    <tr><td>3.00 m</td><td>118.110 in</td><td>9 ft 10.11 in</td><td>9.843 ft</td><td>300 cm</td></tr>
                    <tr><td>4.00 m</td><td>157.480 in</td><td>13 ft 1.48 in</td><td>13.123 ft</td><td>400 cm</td></tr>
                    <tr><td>5.00 m</td><td>196.850 in</td><td>16 ft 4.85 in</td><td>16.404 ft</td><td>500 cm</td></tr>
                    <tr><td>10.00 m</td><td>393.701 in</td><td>32 ft 9.70 in</td><td>32.808 ft</td><td>1,000 cm</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'mToIn';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabMtoIn').classList.toggle('active', dir === 'mToIn');
    document.getElementById('tabInToM').classList.toggle('active', dir === 'inToM');

    if (dir === 'mToIn') {
        document.getElementById('inputLabelText').innerText = 'Meters (m)';
        document.getElementById('outputLabelText').innerText = 'Inches (in)';
        document.getElementById('mainInputVal').value = 1.5;
    } else {
        document.getElementById('inputLabelText').innerText = 'Inches (in)';
        document.getElementById('outputLabelText').innerText = 'Meters (m)';
        document.getElementById('mainInputVal').value = 60;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'mToIn' ? 'inToM' : 'mToIn');
}

function calculate() {
    const val = parseFloat(document.getElementById('mainInputVal').value) || 0;

    if (currentDir === 'mToIn') {
        const totalInches = val * 39.37007874;
        const totalFeet = val * 3.2808399;
        const centimeters = val * 100;
        const wholeFeet = Math.floor(totalInches / 12);
        const remInches = (totalInches % 12);

        const roundedInches = (Math.round(totalInches * 100) / 100);
        const roundedRemInches = (Math.round(remInches * 100) / 100);
        const ftInStr = `${wholeFeet} ft ${roundedRemInches} in`;

        document.getElementById('mainOutputVal').value = roundedInches + ' in';
        document.getElementById('res1Label').innerText = 'Total Inches';
        document.getElementById('resInVal').innerText = roundedInches + ' in';
        
        document.getElementById('res2Label').innerText = 'Feet & Inches';
        document.getElementById('resFtInVal').innerText = ftInStr;
        
        document.getElementById('res3Label').innerText = 'Centimeters';
        document.getElementById('resCmVal').innerText = (Math.round(centimeters * 100) / 100) + ' cm';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Meters &times; 39.3701 = ${roundedInches} Inches</strong>`;
    } else {
        const meters = val * 0.0254;
        const centimeters = val * 2.54;
        const totalFeet = val / 12;
        const wholeFeet = Math.floor(totalFeet);
        const remInches = (val % 12);

        const roundedMeters = (Math.round(meters * 10000) / 10000);
        const roundedCm = (Math.round(centimeters * 100) / 100);
        const roundedRemInches = (Math.round(remInches * 100) / 100);
        const ftInStr = `${wholeFeet} ft ${roundedRemInches} in`;

        document.getElementById('mainOutputVal').value = roundedMeters + ' m';
        document.getElementById('res1Label').innerText = 'Meters';
        document.getElementById('resInVal').innerText = roundedMeters + ' m';
        
        document.getElementById('res2Label').innerText = 'Feet & Inches';
        document.getElementById('resFtInVal').innerText = ftInStr;
        
        document.getElementById('res3Label').innerText = 'Centimeters';
        document.getElementById('resCmVal').innerText = roundedCm + ' cm';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Inches &times; 0.0254 = ${roundedMeters} Meters</strong>`;
    }
}

function setMeters(m) {
    setDirection('mToIn');
    document.getElementById('mainInputVal').value = m;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
