@extends('layouts.app', [
    'title' => 'Inches to Feet Converter - Convert Inches (in) to Feet & Inches',
    'meta_description' => 'Instantly convert inches (in) to decimal feet (ft), exact feet and inches, centimeters (cm), and meters with real-time step formulas and reference charts.',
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
        <span class="pill">Inches to Feet Converter</span>
    </nav>

    <h1>Inches to Feet Converter</h1>
    <p class="tool-intro">
        Convert inches (in) into feet and inches (ft &amp; in), decimal feet, centimeters (cm), and meters (m) with instant precision and step-by-step formulas.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabInToFt" onclick="setDirection('inToFt')">
                <i class="fas fa-arrow-right"></i> Inches to Feet
            </button>
            <button class="tool-tab-btn" id="tabFtToIn" onclick="setDirection('ftToIn')">
                <i class="fas fa-arrow-left"></i> Feet to Inches
            </button>
        </div>

        <div class="tool-converter-body">
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Inches (in)</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="68" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Feet &amp; Inches</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="5 ft 8 in" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Feet &amp; Inches</div>
                    <div class="r-val" id="resFtInVal">5 ft 8 in</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Decimal Feet</div>
                    <div class="r-val" id="resDecFtVal">5.6667 ft</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Centimeters</div>
                    <div class="r-val" id="resCmVal">172.72 cm</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>68 Inches &divide; 12 = 5.6667 Feet</strong> (5 ft 8 in)</span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick Inches:</span>
                <button type="button" class="quick-time-btn" onclick="setInches(12)">12 in (1 ft)</button>
                <button type="button" class="quick-time-btn" onclick="setInches(24)">24 in (2 ft)</button>
                <button type="button" class="quick-time-btn" onclick="setInches(36)">36 in (3 ft / 1 yd)</button>
                <button type="button" class="quick-time-btn" onclick="setInches(48)">48 in (4 ft)</button>
                <button type="button" class="quick-time-btn" onclick="setInches(60)">60 in (5 ft)</button>
                <button type="button" class="quick-time-btn" onclick="setInches(65)">65 in (5 ft 5 in)</button>
                <button type="button" class="quick-time-btn" onclick="setInches(68)">68 in (5 ft 8 in)</button>
                <button type="button" class="quick-time-btn" onclick="setInches(70)">70 in (5 ft 10 in)</button>
                <button type="button" class="quick-time-btn" onclick="setInches(72)">72 in (6 ft)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Inches to Feet &amp; Inches Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick look-up table showing inches converted to feet & inches, decimal feet, and centimeters:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Inches (in)</th>
                        <th>Feet &amp; Inches</th>
                        <th>Decimal Feet (ft)</th>
                        <th>Centimeters (cm)</th>
                        <th>Meters (m)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>1 in</td><td>0 ft 1 in</td><td>0.0833 ft</td><td>2.54 cm</td><td>0.0254 m</td></tr>
                    <tr><td>6 in</td><td>0 ft 6 in</td><td>0.5000 ft</td><td>15.24 cm</td><td>0.1524 m</td></tr>
                    <tr><td>12 in</td><td>1 ft 0 in</td><td>1.0000 ft</td><td>30.48 cm</td><td>0.3048 m</td></tr>
                    <tr><td>18 in</td><td>1 ft 6 in</td><td>1.5000 ft</td><td>45.72 cm</td><td>0.4572 m</td></tr>
                    <tr><td>24 in</td><td>2 ft 0 in</td><td>2.0000 ft</td><td>60.96 cm</td><td>0.6096 m</td></tr>
                    <tr><td>30 in</td><td>2 ft 6 in</td><td>2.5000 ft</td><td>76.20 cm</td><td>0.7620 m</td></tr>
                    <tr><td>36 in (1 Yard)</td><td>3 ft 0 in</td><td>3.0000 ft</td><td>91.44 cm</td><td>0.9144 m</td></tr>
                    <tr><td>48 in</td><td>4 ft 0 in</td><td>4.0000 ft</td><td>121.92 cm</td><td>1.2192 m</td></tr>
                    <tr><td>60 in</td><td>5 ft 0 in</td><td>5.0000 ft</td><td>152.40 cm</td><td>1.5240 m</td></tr>
                    <tr><td>64 in</td><td>5 ft 4 in</td><td>5.3333 ft</td><td>162.56 cm</td><td>1.6256 m</td></tr>
                    <tr><td>66 in</td><td>5 ft 6 in</td><td>5.5000 ft</td><td>167.64 cm</td><td>1.6764 m</td></tr>
                    <tr><td>68 in</td><td>5 ft 8 in</td><td>5.6667 ft</td><td>172.72 cm</td><td>1.7272 m</td></tr>
                    <tr><td>70 in</td><td>5 ft 10 in</td><td>5.8333 ft</td><td>177.80 cm</td><td>1.7780 m</td></tr>
                    <tr><td>72 in</td><td>6 ft 0 in</td><td>6.0000 ft</td><td>182.88 cm</td><td>1.8288 m</td></tr>
                    <tr><td>84 in</td><td>7 ft 0 in</td><td>7.0000 ft</td><td>213.36 cm</td><td>2.1336 m</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'inToFt';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabInToFt').classList.toggle('active', dir === 'inToFt');
    document.getElementById('tabFtToIn').classList.toggle('active', dir === 'ftToIn');

    if (dir === 'inToFt') {
        document.getElementById('inputLabelText').innerText = 'Inches (in)';
        document.getElementById('outputLabelText').innerText = 'Feet & Inches';
        document.getElementById('mainInputVal').value = 68;
    } else {
        document.getElementById('inputLabelText').innerText = 'Decimal Feet (ft)';
        document.getElementById('outputLabelText').innerText = 'Total Inches (in)';
        document.getElementById('mainInputVal').value = 5.6667;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'inToFt' ? 'ftToIn' : 'inToFt');
}

function calculate() {
    const val = parseFloat(document.getElementById('mainInputVal').value) || 0;

    if (currentDir === 'inToFt') {
        const totalFeet = val / 12;
        const wholeFeet = Math.floor(val / 12);
        const remInches = (val % 12);
        const centimeters = val * 2.54;

        const roundedFeet = (Math.round(totalFeet * 10000) / 10000);
        const roundedRemInches = (Math.round(remInches * 100) / 100);
        const ftInStr = `${wholeFeet} ft ${roundedRemInches} in`;

        document.getElementById('mainOutputVal').value = ftInStr;
        document.getElementById('res1Label').innerText = 'Feet & Inches';
        document.getElementById('resFtInVal').innerText = ftInStr;
        
        document.getElementById('res2Label').innerText = 'Decimal Feet';
        document.getElementById('resDecFtVal').innerText = roundedFeet + ' ft';
        
        document.getElementById('res3Label').innerText = 'Centimeters';
        document.getElementById('resCmVal').innerText = (Math.round(centimeters * 100) / 100) + ' cm';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Inches &divide; 12 = ${roundedFeet} Feet</strong> (${ftInStr})`;
    } else {
        const totalInches = val * 12;
        const wholeFeet = Math.floor(val);
        const remInches = (val - wholeFeet) * 12;
        const centimeters = val * 30.48;

        const roundedInches = (Math.round(totalInches * 100) / 100);
        const roundedRemInches = (Math.round(remInches * 100) / 100);
        const ftInStr = `${wholeFeet} ft ${roundedRemInches} in`;

        document.getElementById('mainOutputVal').value = roundedInches + ' in';
        document.getElementById('res1Label').innerText = 'Total Inches';
        document.getElementById('resFtInVal').innerText = roundedInches + ' in';
        
        document.getElementById('res2Label').innerText = 'Feet & Inches';
        document.getElementById('resDecFtVal').innerText = ftInStr;
        
        document.getElementById('res3Label').innerText = 'Centimeters';
        document.getElementById('resCmVal').innerText = (Math.round(centimeters * 100) / 100) + ' cm';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Feet &times; 12 = ${roundedInches} Inches</strong> (${ftInStr})`;
    }
}

function setInches(inch) {
    setDirection('inToFt');
    document.getElementById('mainInputVal').value = inch;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
