@extends('layouts.app', [
    'title' => 'Centimeters to Inches Converter - Fast cm to in Conversion',
    'meta_description' => 'Instantly convert centimeters (cm) to inches (in), feet and inches, and fractional inches with real-time step formulas, height presets, and conversion charts.',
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
        <span class="pill">Centimeters to Inches Converter</span>
    </nav>

    <h1>Centimeters to Inches Converter</h1>
    <p class="tool-intro">
        Convert centimeters (cm) into inches (in), feet &amp; inches, and meters (m) with real-time decimal precision, height presets, and conversion charts.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabCmToIn" onclick="setDirection('cmToIn')">
                <i class="fas fa-arrow-right"></i> Centimeters to Inches
            </button>
            <button class="tool-tab-btn" id="tabInToCm" onclick="setDirection('inToCm')">
                <i class="fas fa-arrow-left"></i> Inches to Centimeters
            </button>
        </div>

        <div class="tool-converter-body">
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Centimeters (cm)</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="175" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Inches (in)</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="68.90 in" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Total Inches</div>
                    <div class="r-val" id="resInVal">68.90 in</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Feet &amp; Inches</div>
                    <div class="r-val" id="resFtInVal">5 ft 8.90 in</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Meters</div>
                    <div class="r-val" id="resMVal">1.75 m</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>175 Centimeters &divide; 2.54 = 68.8976 Inches</strong></span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick Heights/Lengths:</span>
                <button type="button" class="quick-time-btn" onclick="setCm(10)">10 cm (3.94 in)</button>
                <button type="button" class="quick-time-btn" onclick="setCm(30)">30 cm (11.81 in)</button>
                <button type="button" class="quick-time-btn" onclick="setCm(50)">50 cm (19.69 in)</button>
                <button type="button" class="quick-time-btn" onclick="setCm(100)">100 cm (1 m / 39.37 in)</button>
                <button type="button" class="quick-time-btn" onclick="setCm(160)">160 cm (5'3")</button>
                <button type="button" class="quick-time-btn" onclick="setCm(170)">170 cm (5'7")</button>
                <button type="button" class="quick-time-btn" onclick="setCm(175)">175 cm (5'9")</button>
                <button type="button" class="quick-time-btn" onclick="setCm(180)">180 cm (5'11")</button>
                <button type="button" class="quick-time-btn" onclick="setCm(185)">185 cm (6'1")</button>
                <button type="button" class="quick-time-btn" onclick="setCm(200)">200 cm (6'7")</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Centimeters to Inches &amp; Feet Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick look-up table showing centimeters converted into total inches, feet & inches, and meters:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Centimeters (cm)</th>
                        <th>Inches (in)</th>
                        <th>Feet &amp; Inches</th>
                        <th>Decimal Feet</th>
                        <th>Meters (m)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>1 cm</td><td>0.3937 in</td><td>0 ft 0.39 in</td><td>0.0328 ft</td><td>0.01 m</td></tr>
                    <tr><td>5 cm</td><td>1.9685 in</td><td>0 ft 1.97 in</td><td>0.1640 ft</td><td>0.05 m</td></tr>
                    <tr><td>10 cm</td><td>3.9370 in</td><td>0 ft 3.94 in</td><td>0.3281 ft</td><td>0.10 m</td></tr>
                    <tr><td>25 cm</td><td>9.8425 in</td><td>0 ft 9.84 in</td><td>0.8202 ft</td><td>0.25 m</td></tr>
                    <tr><td>50 cm</td><td>19.6850 in</td><td>1 ft 7.69 in</td><td>1.6404 ft</td><td>0.50 m</td></tr>
                    <tr><td>100 cm (1m)</td><td>39.3701 in</td><td>3 ft 3.37 in</td><td>3.2808 ft</td><td>1.00 m</td></tr>
                    <tr><td>150 cm</td><td>59.0551 in</td><td>4 ft 11.06 in</td><td>4.9213 ft</td><td>1.50 m</td></tr>
                    <tr><td>160 cm</td><td>62.9921 in</td><td>5 ft 2.99 in</td><td>5.2493 ft</td><td>1.60 m</td></tr>
                    <tr><td>165 cm</td><td>64.9606 in</td><td>5 ft 4.96 in</td><td>5.4134 ft</td><td>1.65 m</td></tr>
                    <tr><td>170 cm</td><td>66.9291 in</td><td>5 ft 6.93 in</td><td>5.5774 ft</td><td>1.70 m</td></tr>
                    <tr><td>175 cm</td><td>68.8976 in</td><td>5 ft 8.90 in</td><td>5.7415 ft</td><td>1.75 m</td></tr>
                    <tr><td>180 cm</td><td>70.8661 in</td><td>5 ft 10.87 in</td><td>5.9055 ft</td><td>1.80 m</td></tr>
                    <tr><td>185 cm</td><td>72.8346 in</td><td>6 ft 0.83 in</td><td>6.0696 ft</td><td>1.85 m</td></tr>
                    <tr><td>190 cm</td><td>74.8031 in</td><td>6 ft 2.80 in</td><td>6.2336 ft</td><td>1.90 m</td></tr>
                    <tr><td>200 cm</td><td>78.7402 in</td><td>6 ft 6.74 in</td><td>6.5617 ft</td><td>2.00 m</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'cmToIn';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabCmToIn').classList.toggle('active', dir === 'cmToIn');
    document.getElementById('tabInToCm').classList.toggle('active', dir === 'inToCm');

    if (dir === 'cmToIn') {
        document.getElementById('inputLabelText').innerText = 'Centimeters (cm)';
        document.getElementById('outputLabelText').innerText = 'Inches (in)';
        document.getElementById('mainInputVal').value = 175;
    } else {
        document.getElementById('inputLabelText').innerText = 'Inches (in)';
        document.getElementById('outputLabelText').innerText = 'Centimeters (cm)';
        document.getElementById('mainInputVal').value = 69;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'cmToIn' ? 'inToCm' : 'cmToIn');
}

function calculate() {
    const val = parseFloat(document.getElementById('mainInputVal').value) || 0;

    if (currentDir === 'cmToIn') {
        const totalInches = val / 2.54;
        const meters = val / 100;
        const totalFeet = totalInches / 12;
        const wholeFeet = Math.floor(totalFeet);
        const remInches = (totalInches % 12);

        const roundedInches = (Math.round(totalInches * 100) / 100);
        const roundedRemInches = (Math.round(remInches * 100) / 100);
        const ftInStr = `${wholeFeet} ft ${roundedRemInches} in`;

        document.getElementById('mainOutputVal').value = roundedInches + ' in';
        document.getElementById('res1Label').innerText = 'Total Inches';
        document.getElementById('resInVal').innerText = roundedInches + ' in';
        
        document.getElementById('res2Label').innerText = 'Feet & Inches';
        document.getElementById('resFtInVal').innerText = ftInStr;
        
        document.getElementById('res3Label').innerText = 'Meters';
        document.getElementById('resMVal').innerText = (Math.round(meters * 1000) / 1000) + ' m';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Centimeters &divide; 2.54 = ${roundedInches} Inches</strong> (${ftInStr})`;
    } else {
        const centimeters = val * 2.54;
        const meters = centimeters / 100;
        const totalFeet = val / 12;
        const wholeFeet = Math.floor(totalFeet);
        const remInches = (val % 12);

        const roundedCm = (Math.round(centimeters * 100) / 100);
        const roundedRemInches = (Math.round(remInches * 100) / 100);
        const ftInStr = `${wholeFeet} ft ${roundedRemInches} in`;

        document.getElementById('mainOutputVal').value = roundedCm + ' cm';
        document.getElementById('res1Label').innerText = 'Centimeters';
        document.getElementById('resInVal').innerText = roundedCm + ' cm';
        
        document.getElementById('res2Label').innerText = 'Feet & Inches';
        document.getElementById('resFtInVal').innerText = ftInStr;
        
        document.getElementById('res3Label').innerText = 'Meters';
        document.getElementById('resMVal').innerText = (Math.round(meters * 1000) / 1000) + ' m';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Inches &times; 2.54 = ${roundedCm} Centimeters</strong>`;
    }
}

function setCm(c) {
    setDirection('cmToIn');
    document.getElementById('mainInputVal').value = c;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
