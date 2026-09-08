@extends('layouts.app', [
    'title' => 'Inches to Centimeters Converter - Fast in to cm Conversion',
    'meta_description' => 'Instantly convert inches (in) to centimeters (cm), millimeters (mm), and meters (m) with real-time decimal precision, step formulas, and lookup charts.',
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
        <span class="pill">Inches to Centimeters Converter</span>
    </nav>

    <h1>Inches to Centimeters Converter</h1>
    <p class="tool-intro">
        Convert inches (in) to centimeters (cm), millimeters (mm), and meters (m) with real-time precision, step formulas, and comprehensive reference charts.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabInToCm" onclick="setDirection('inToCm')">
                <i class="fas fa-arrow-right"></i> Inches to Centimeters
            </button>
            <button class="tool-tab-btn" id="tabCmToIn" onclick="setDirection('cmToIn')">
                <i class="fas fa-arrow-left"></i> Centimeters to Inches
            </button>
        </div>

        <div class="tool-converter-body">
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Inches (in)</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="69" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Centimeters (cm)</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="175.26 cm" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Centimeters</div>
                    <div class="r-val" id="resCmVal">175.26 cm</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Millimeters</div>
                    <div class="r-val" id="resMmVal">1,752.6 mm</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Meters</div>
                    <div class="r-val" id="resMVal">1.7526 m</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>69 Inches &times; 2.54 = 175.26 Centimeters</strong></span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick Inches:</span>
                <button type="button" class="quick-time-btn" onclick="setInches(1)">1 in (2.54 cm)</button>
                <button type="button" class="quick-time-btn" onclick="setInches(6)">6 in (15.24 cm)</button>
                <button type="button" class="quick-time-btn" onclick="setInches(12)">12 in (1 ft / 30.48 cm)</button>
                <button type="button" class="quick-time-btn" onclick="setInches(24)">24 in (2 ft / 60.96 cm)</button>
                <button type="button" class="quick-time-btn" onclick="setInches(36)">36 in (1 yd / 91.44 cm)</button>
                <button type="button" class="quick-time-btn" onclick="setInches(60)">60 in (5 ft / 152.4 cm)</button>
                <button type="button" class="quick-time-btn" onclick="setInches(66)">66 in (5'6" / 167.64 cm)</button>
                <button type="button" class="quick-time-btn" onclick="setInches(69)">69 in (5'9" / 175.26 cm)</button>
                <button type="button" class="quick-time-btn" onclick="setInches(72)">72 in (6 ft / 182.88 cm)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Inches to Centimeters &amp; Millimeters Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick look-up table showing inches converted into centimeters, millimeters, and meters:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Inches (in)</th>
                        <th>Centimeters (cm)</th>
                        <th>Millimeters (mm)</th>
                        <th>Meters (m)</th>
                        <th>Feet &amp; Inches</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>0.25 in (1/4")</td><td>0.635 cm</td><td>6.35 mm</td><td>0.0064 m</td><td>0 ft 0.25 in</td></tr>
                    <tr><td>0.50 in (1/2")</td><td>1.270 cm</td><td>12.70 mm</td><td>0.0127 m</td><td>0 ft 0.50 in</td></tr>
                    <tr><td>1.00 in</td><td>2.540 cm</td><td>25.40 mm</td><td>0.0254 m</td><td>0 ft 1.00 in</td></tr>
                    <tr><td>2.00 in</td><td>5.080 cm</td><td>50.80 mm</td><td>0.0508 m</td><td>0 ft 2.00 in</td></tr>
                    <tr><td>6.00 in</td><td>15.240 cm</td><td>152.40 mm</td><td>0.1524 m</td><td>0 ft 6.00 in</td></tr>
                    <tr><td>12.00 in (1 ft)</td><td>30.480 cm</td><td>304.80 mm</td><td>0.3048 m</td><td>1 ft 0.00 in</td></tr>
                    <tr><td>18.00 in</td><td>45.720 cm</td><td>457.20 mm</td><td>0.4572 m</td><td>1 ft 6.00 in</td></tr>
                    <tr><td>24.00 in (2 ft)</td><td>60.960 cm</td><td>609.60 mm</td><td>0.6096 m</td><td>2 ft 0.00 in</td></tr>
                    <tr><td>36.00 in (1 yd)</td><td>91.440 cm</td><td>914.40 mm</td><td>0.9144 m</td><td>3 ft 0.00 in</td></tr>
                    <tr><td>48.00 in (4 ft)</td><td>121.920 cm</td><td>1,219.20 mm</td><td>1.2192 m</td><td>4 ft 0.00 in</td></tr>
                    <tr><td>60.00 in (5 ft)</td><td>152.400 cm</td><td>1,524.00 mm</td><td>1.5240 m</td><td>5 ft 0.00 in</td></tr>
                    <tr><td>66.00 in (5'6")</td><td>167.640 cm</td><td>1,676.40 mm</td><td>1.6764 m</td><td>5 ft 6.00 in</td></tr>
                    <tr><td>69.00 in (5'9")</td><td>175.260 cm</td><td>1,752.60 mm</td><td>1.7526 m</td><td>5 ft 9.00 in</td></tr>
                    <tr><td>72.00 in (6 ft)</td><td>182.880 cm</td><td>1,828.80 mm</td><td>1.8288 m</td><td>6 ft 0.00 in</td></tr>
                    <tr><td>100.00 in</td><td>254.000 cm</td><td>2,540.00 mm</td><td>2.5400 m</td><td>8 ft 4.00 in</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'inToCm';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabInToCm').classList.toggle('active', dir === 'inToCm');
    document.getElementById('tabCmToIn').classList.toggle('active', dir === 'cmToIn');

    if (dir === 'inToCm') {
        document.getElementById('inputLabelText').innerText = 'Inches (in)';
        document.getElementById('outputLabelText').innerText = 'Centimeters (cm)';
        document.getElementById('mainInputVal').value = 69;
    } else {
        document.getElementById('inputLabelText').innerText = 'Centimeters (cm)';
        document.getElementById('outputLabelText').innerText = 'Inches (in)';
        document.getElementById('mainInputVal').value = 175.26;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'inToCm' ? 'cmToIn' : 'inToCm');
}

function calculate() {
    const val = parseFloat(document.getElementById('mainInputVal').value) || 0;

    if (currentDir === 'inToCm') {
        const cm = val * 2.54;
        const mm = cm * 10;
        const meters = cm / 100;

        const roundedCm = (Math.round(cm * 100) / 100);
        const roundedMm = (Math.round(mm * 10) / 10);
        const roundedM = (Math.round(meters * 10000) / 10000);

        document.getElementById('mainOutputVal').value = roundedCm + ' cm';
        document.getElementById('res1Label').innerText = 'Centimeters';
        document.getElementById('resCmVal').innerText = roundedCm.toLocaleString() + ' cm';
        
        document.getElementById('res2Label').innerText = 'Millimeters';
        document.getElementById('resMmVal').innerText = roundedMm.toLocaleString() + ' mm';
        
        document.getElementById('res3Label').innerText = 'Meters';
        document.getElementById('resMVal').innerText = roundedM.toLocaleString() + ' m';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Inches &times; 2.54 = ${roundedCm.toLocaleString()} Centimeters</strong>`;
    } else {
        const inches = val / 2.54;
        const wholeFeet = Math.floor(inches / 12);
        const remInches = (inches % 12);
        const mm = val * 10;

        const roundedInches = (Math.round(inches * 100) / 100);
        const roundedRemInches = (Math.round(remInches * 100) / 100);
        const ftInStr = `${wholeFeet} ft ${roundedRemInches} in`;

        document.getElementById('mainOutputVal').value = roundedInches + ' in';
        document.getElementById('res1Label').innerText = 'Total Inches';
        document.getElementById('resCmVal').innerText = roundedInches + ' in';
        
        document.getElementById('res2Label').innerText = 'Feet & Inches';
        document.getElementById('resMmVal').innerText = ftInStr;
        
        document.getElementById('res3Label').innerText = 'Millimeters';
        document.getElementById('resMVal').innerText = (Math.round(mm * 10) / 10).toLocaleString() + ' mm';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Centimeters &divide; 2.54 = ${roundedInches} Inches</strong> (${ftInStr})`;
    }
}

function setInches(inch) {
    setDirection('inToCm');
    document.getElementById('mainInputVal').value = inch;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
