@extends('layouts.app', [
    'title' => 'Meters to Yards Converter - Fast m to yd Conversion',
    'meta_description' => 'Instantly convert meters (m) to yards (yd), feet (ft), and inches with real-time decimal precision, step formulas, and conversion tables.',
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
        <span class="pill">Meters to Yards Converter</span>
    </nav>

    <h1>Meters to Yards Converter</h1>
    <p class="tool-intro">
        Convert meters (m) into yards (yd), feet (ft), and inches with real-time decimal precision, step-by-step arithmetic formulas, and lookup charts.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabMToYd" onclick="setDirection('mToYd')">
                <i class="fas fa-arrow-right"></i> Meters to Yards
            </button>
            <button class="tool-tab-btn" id="tabYdToM" onclick="setDirection('ydToM')">
                <i class="fas fa-arrow-left"></i> Yards to Meters
            </button>
        </div>

        <div class="tool-converter-body">
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Meters (m)</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="100" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Yards (yd)</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="109.36 yd" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Yards</div>
                    <div class="r-val" id="resYdVal">109.3613 yd</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Feet</div>
                    <div class="r-val" id="resFtVal">328.08 ft</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Inches</div>
                    <div class="r-val" id="resInVal">3,937.01 in</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>100 Meters &times; 1.093613 = 109.3613 Yards</strong></span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick Distances:</span>
                <button type="button" class="quick-time-btn" onclick="setMeters(1)">1 m (1.09 yd / 3.28 ft)</button>
                <button type="button" class="quick-time-btn" onclick="setMeters(10)">10 m (10.94 yd)</button>
                <button type="button" class="quick-time-btn" onclick="setMeters(25)">25 m (Pool / 27.34 yd)</button>
                <button type="button" class="quick-time-btn" onclick="setMeters(50)">50 m (Olympic Pool / 54.68 yd)</button>
                <button type="button" class="quick-time-btn" onclick="setMeters(100)">100 m (Sprint / 109.36 yd)</button>
                <button type="button" class="quick-time-btn" onclick="setMeters(200)">200 m (218.72 yd)</button>
                <button type="button" class="quick-time-btn" onclick="setMeters(400)">400 m (Track Lap / 437.45 yd)</button>
                <button type="button" class="quick-time-btn" onclick="setMeters(1000)">1,000 m (1 km / 1,093.61 yd)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Meters to Yards &amp; Feet Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick look-up table showing meters converted into yards, feet, and inches:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Meters (m)</th>
                        <th>Yards (yd)</th>
                        <th>Feet (ft)</th>
                        <th>Inches (in)</th>
                        <th>Centimeters (cm)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>1 m</td><td>1.0936 yd</td><td>3.2808 ft</td><td>39.37 in</td><td>100 cm</td></tr>
                    <tr><td>2 m</td><td>2.1872 yd</td><td>6.5617 ft</td><td>78.74 in</td><td>200 cm</td></tr>
                    <tr><td>5 m</td><td>5.4681 yd</td><td>16.4042 ft</td><td>196.85 in</td><td>500 cm</td></tr>
                    <tr><td>10 m</td><td>10.9361 yd</td><td>32.8084 ft</td><td>393.70 in</td><td>1,000 cm</td></tr>
                    <tr><td>20 m</td><td>21.8723 yd</td><td>65.6168 ft</td><td>787.40 in</td><td>2,000 cm</td></tr>
                    <tr><td>25 m (Pool Length)</td><td>27.3403 yd</td><td>82.0210 ft</td><td>984.25 in</td><td>2,500 cm</td></tr>
                    <tr><td>50 m (Olympic Pool)</td><td>54.6807 yd</td><td>164.0420 ft</td><td>1,968.50 in</td><td>5,000 cm</td></tr>
                    <tr><td>100 m (Sprint)</td><td>109.3613 yd</td><td>328.0840 ft</td><td>3,937.01 in</td><td>10,000 cm</td></tr>
                    <tr><td>200 m</td><td>218.7227 yd</td><td>656.1680 ft</td><td>7,874.02 in</td><td>20,000 cm</td></tr>
                    <tr><td>400 m (Track Lap)</td><td>437.4453 yd</td><td>1,312.3360 ft</td><td>15,748.03 in</td><td>40,000 cm</td></tr>
                    <tr><td>800 m</td><td>874.8906 yd</td><td>2,624.6720 ft</td><td>31,496.06 in</td><td>80,000 cm</td></tr>
                    <tr><td>1,000 m (1 km)</td><td>1,093.6133 yd</td><td>3,280.8400 ft</td><td>39,370.08 in</td><td>100,000 cm</td></tr>
                    <tr><td>1,500 m</td><td>1,640.4199 yd</td><td>4,921.2600 ft</td><td>59,055.12 in</td><td>150,000 cm</td></tr>
                    <tr><td>5,000 m (5 km)</td><td>5,468.0665 yd</td><td>16,404.2000 ft</td><td>196,850.39 in</td><td>500,000 cm</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'mToYd';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabMToYd').classList.toggle('active', dir === 'mToYd');
    document.getElementById('tabYdToM').classList.toggle('active', dir === 'ydToM');

    if (dir === 'mToYd') {
        document.getElementById('inputLabelText').innerText = 'Meters (m)';
        document.getElementById('outputLabelText').innerText = 'Yards (yd)';
        document.getElementById('mainInputVal').value = 100;
    } else {
        document.getElementById('inputLabelText').innerText = 'Yards (yd)';
        document.getElementById('outputLabelText').innerText = 'Meters (m)';
        document.getElementById('mainInputVal').value = 109.3613;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'mToYd' ? 'ydToM' : 'mToYd');
}

function calculate() {
    const val = parseFloat(document.getElementById('mainInputVal').value) || 0;

    if (currentDir === 'mToYd') {
        const yards = val * 1.093613298;
        const feet = val * 3.280839895;
        const inches = val * 39.37007874;

        const roundedYd = (Math.round(yards * 10000) / 10000);
        const roundedFt = (Math.round(feet * 100) / 100);
        const roundedIn = (Math.round(inches * 100) / 100);

        document.getElementById('mainOutputVal').value = roundedYd + ' yd';
        document.getElementById('res1Label').innerText = 'Yards';
        document.getElementById('resYdVal').innerText = roundedYd.toLocaleString() + ' yd';
        
        document.getElementById('res2Label').innerText = 'Feet';
        document.getElementById('resFtVal').innerText = roundedFt.toLocaleString() + ' ft';
        
        document.getElementById('res3Label').innerText = 'Inches';
        document.getElementById('resInVal').innerText = roundedIn.toLocaleString() + ' in';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Meters &times; 1.093613 = ${roundedYd.toLocaleString()} Yards</strong>`;
    } else {
        const meters = val * 0.9144;
        const feet = val * 3;
        const inches = val * 36;

        const roundedM = (Math.round(meters * 10000) / 10000);
        const roundedFt = (Math.round(feet * 100) / 100);
        const roundedIn = (Math.round(inches * 100) / 100);

        document.getElementById('mainOutputVal').value = roundedM + ' m';
        document.getElementById('res1Label').innerText = 'Meters';
        document.getElementById('resYdVal').innerText = roundedM.toLocaleString() + ' m';
        
        document.getElementById('res2Label').innerText = 'Feet';
        document.getElementById('resFtVal').innerText = roundedFt.toLocaleString() + ' ft';
        
        document.getElementById('res3Label').innerText = 'Inches';
        document.getElementById('resInVal').innerText = roundedIn.toLocaleString() + ' in';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Yards &times; 0.9144 = ${roundedM.toLocaleString()} Meters</strong>`;
    }
}

function setMeters(m) {
    setDirection('mToYd');
    document.getElementById('mainInputVal').value = m;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
