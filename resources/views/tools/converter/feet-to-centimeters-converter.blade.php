@extends('layouts.app', [
    'title' => 'Feet to Centimeters Converter - Fast ft to cm Conversion',
    'meta_description' => 'Instantly convert feet (ft) and inches into centimeters (cm), millimeters (mm), and meters (m) with real-time precision, step formulas, and height charts.',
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
        <span class="pill">Feet to Centimeters Converter</span>
    </nav>

    <h1>Feet to Centimeters Converter</h1>
    <p class="tool-intro">
        Convert feet (ft) and inches into centimeters (cm), millimeters (mm), and meters (m) with instant decimal precision and height charts.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabFtToCm" onclick="setDirection('ftToCm')">
                <i class="fas fa-arrow-right"></i> Feet to Centimeters
            </button>
            <button class="tool-tab-btn" id="tabCmToFt" onclick="setDirection('cmToFt')">
                <i class="fas fa-arrow-left"></i> Centimeters to Feet
            </button>
        </div>

        <div class="tool-converter-body">
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Feet (ft)</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="5.75" oninput="calculate()">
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
                    <div class="r-label" id="res2Label">Feet &amp; Inches</div>
                    <div class="r-val" id="resFtInVal">5 ft 9 in</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Meters</div>
                    <div class="r-val" id="resMVal">1.7526 m</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>5.75 Feet &times; 30.48 = 175.26 Centimeters</strong> (5 ft 9 in)</span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick Heights:</span>
                <button type="button" class="quick-time-btn" onclick="setFeet(5)">5 ft (152.4 cm)</button>
                <button type="button" class="quick-time-btn" onclick="setFeet(5.25)">5'3" (160.02 cm)</button>
                <button type="button" class="quick-time-btn" onclick="setFeet(5.5)">5'6" (167.64 cm)</button>
                <button type="button" class="quick-time-btn" onclick="setFeet(5.75)">5'9" (175.26 cm)</button>
                <button type="button" class="quick-time-btn" onclick="setFeet(5.9167)">5'11" (180.34 cm)</button>
                <button type="button" class="quick-time-btn" onclick="setFeet(6)">6 ft (182.88 cm)</button>
                <button type="button" class="quick-time-btn" onclick="setFeet(6.1667)">6'2" (187.96 cm)</button>
                <button type="button" class="quick-time-btn" onclick="setFeet(6.25)">6'3" (190.5 cm)</button>
                <button type="button" class="quick-time-btn" onclick="setFeet(10)">10 ft (304.8 cm)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Feet to Centimeters &amp; Millimeters Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick look-up table showing feet and inches converted into centimeters, millimeters, and meters:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Feet &amp; Inches</th>
                        <th>Decimal Feet (ft)</th>
                        <th>Centimeters (cm)</th>
                        <th>Millimeters (mm)</th>
                        <th>Meters (m)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>4 ft 11 in</td><td>4.9167 ft</td><td>149.86 cm</td><td>1,498.6 mm</td><td>1.4986 m</td></tr>
                    <tr><td>5 ft 0 in</td><td>5.0000 ft</td><td>152.40 cm</td><td>1,524.0 mm</td><td>1.5240 m</td></tr>
                    <tr><td>5 ft 2 in</td><td>5.1667 ft</td><td>157.48 cm</td><td>1,574.8 mm</td><td>1.5748 m</td></tr>
                    <tr><td>5 ft 4 in</td><td>5.3333 ft</td><td>162.56 cm</td><td>1,625.6 mm</td><td>1.6256 m</td></tr>
                    <tr><td>5 ft 6 in</td><td>5.5000 ft</td><td>167.64 cm</td><td>1,676.4 mm</td><td>1.6764 m</td></tr>
                    <tr><td>5 ft 7 in</td><td>5.5833 ft</td><td>170.18 cm</td><td>1,701.8 mm</td><td>1.7018 m</td></tr>
                    <tr><td>5 ft 8 in</td><td>5.6667 ft</td><td>172.72 cm</td><td>1,727.2 mm</td><td>1.7272 m</td></tr>
                    <tr><td>5 ft 9 in</td><td>5.7500 ft</td><td>175.26 cm</td><td>1,752.6 mm</td><td>1.7526 m</td></tr>
                    <tr><td>5 ft 10 in</td><td>5.8333 ft</td><td>177.80 cm</td><td>1,778.0 mm</td><td>1.7780 m</td></tr>
                    <tr><td>5 ft 11 in</td><td>5.9167 ft</td><td>180.34 cm</td><td>1,803.4 mm</td><td>1.8034 m</td></tr>
                    <tr><td>6 ft 0 in</td><td>6.0000 ft</td><td>182.88 cm</td><td>1,828.8 mm</td><td>1.8288 m</td></tr>
                    <tr><td>6 ft 1 in</td><td>6.0833 ft</td><td>185.42 cm</td><td>1,854.2 mm</td><td>1.8542 m</td></tr>
                    <tr><td>6 ft 2 in</td><td>6.1667 ft</td><td>187.96 cm</td><td>1,879.6 mm</td><td>1.8796 m</td></tr>
                    <tr><td>6 ft 3 in</td><td>6.2500 ft</td><td>190.50 cm</td><td>1,905.0 mm</td><td>1.9050 m</td></tr>
                    <tr><td>6 ft 6 in</td><td>6.5000 ft</td><td>198.12 cm</td><td>1,981.2 mm</td><td>1.9812 m</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'ftToCm';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabFtToCm').classList.toggle('active', dir === 'ftToCm');
    document.getElementById('tabCmToFt').classList.toggle('active', dir === 'cmToFt');

    if (dir === 'ftToCm') {
        document.getElementById('inputLabelText').innerText = 'Feet (ft)';
        document.getElementById('outputLabelText').innerText = 'Centimeters (cm)';
        document.getElementById('mainInputVal').value = 5.75;
    } else {
        document.getElementById('inputLabelText').innerText = 'Centimeters (cm)';
        document.getElementById('outputLabelText').innerText = 'Feet & Inches';
        document.getElementById('mainInputVal').value = 175.26;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'ftToCm' ? 'cmToFt' : 'ftToCm');
}

function calculate() {
    const val = parseFloat(document.getElementById('mainInputVal').value) || 0;

    if (currentDir === 'ftToCm') {
        const centimeters = val * 30.48;
        const meters = centimeters / 100;
        const totalInches = val * 12;
        const wholeFeet = Math.floor(val);
        const remInches = (val - wholeFeet) * 12;

        const roundedCm = (Math.round(centimeters * 100) / 100);
        const roundedRemInches = (Math.round(remInches * 100) / 100);
        const ftInStr = `${wholeFeet} ft ${roundedRemInches} in`;

        document.getElementById('mainOutputVal').value = roundedCm + ' cm';
        document.getElementById('res1Label').innerText = 'Centimeters';
        document.getElementById('resCmVal').innerText = roundedCm.toLocaleString() + ' cm';
        
        document.getElementById('res2Label').innerText = 'Feet & Inches';
        document.getElementById('resFtInVal').innerText = ftInStr;
        
        document.getElementById('res3Label').innerText = 'Meters';
        document.getElementById('resMVal').innerText = (Math.round(meters * 10000) / 10000) + ' m';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Feet &times; 30.48 = ${roundedCm.toLocaleString()} Centimeters</strong> (${ftInStr})`;
    } else {
        const totalInches = val / 2.54;
        const totalFeet = val / 30.48;
        const wholeFeet = Math.floor(totalInches / 12);
        const remInches = (totalInches % 12);
        const meters = val / 100;

        const roundedFeet = (Math.round(totalFeet * 10000) / 10000);
        const roundedRemInches = (Math.round(remInches * 100) / 100);
        const ftInStr = `${wholeFeet} ft ${roundedRemInches} in`;

        document.getElementById('mainOutputVal').value = ftInStr;
        document.getElementById('res1Label').innerText = 'Feet & Inches';
        document.getElementById('resCmVal').innerText = ftInStr;
        
        document.getElementById('res2Label').innerText = 'Decimal Feet';
        document.getElementById('resFtInVal').innerText = roundedFeet + ' ft';
        
        document.getElementById('res3Label').innerText = 'Meters';
        document.getElementById('resMVal').innerText = (Math.round(meters * 1000) / 1000) + ' m';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Centimeters &divide; 30.48 = ${roundedFeet} Feet</strong> (${ftInStr})`;
    }
}

function setFeet(f) {
    setDirection('ftToCm');
    document.getElementById('mainInputVal').value = f;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
