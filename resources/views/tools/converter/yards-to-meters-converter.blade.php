@extends('layouts.app', [
    'title' => 'Yards to Meters Converter - Fast yd to m Conversion',
    'meta_description' => 'Instantly convert yards (yd) to meters (m), feet (ft), inches, and kilometers with real-time decimal precision, step formulas, and conversion tables.',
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
        <span class="pill">Yards to Meters Converter</span>
    </nav>

    <h1>Yards to Meters Converter</h1>
    <p class="tool-intro">
        Convert yards (yd) to meters (m), feet (ft), and inches with instant decimal calculations, athletic field presets, and conversion charts.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabYdToM" onclick="setDirection('ydToM')">
                <i class="fas fa-arrow-right"></i> Yards to Meters
            </button>
            <button class="tool-tab-btn" id="tabMToYd" onclick="setDirection('mToYd')">
                <i class="fas fa-arrow-left"></i> Meters to Yards
            </button>
        </div>

        <div class="tool-converter-body">
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Yards (yd)</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="100" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Meters (m)</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="91.44 m" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Meters</div>
                    <div class="r-val" id="resMVal">91.44 m</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Feet</div>
                    <div class="r-val" id="resFtVal">300 ft</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Centimeters</div>
                    <div class="r-val" id="resCmVal">9,144 cm</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>100 Yards &times; 0.9144 = 91.44 Meters</strong></span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick Distances:</span>
                <button type="button" class="quick-time-btn" onclick="setYards(1)">1 yd (0.914m / 3 ft)</button>
                <button type="button" class="quick-time-btn" onclick="setYards(5)">5 yd (4.572m)</button>
                <button type="button" class="quick-time-btn" onclick="setYards(10)">10 yd (First Down / 9.144m)</button>
                <button type="button" class="quick-time-btn" onclick="setYards(25)">25 yd (Pool / 22.86m)</button>
                <button type="button" class="quick-time-btn" onclick="setYards(50)">50 yd (45.72m)</button>
                <button type="button" class="quick-time-btn" onclick="setYards(100)">100 yd (Football Field / 91.44m)</button>
                <button type="button" class="quick-time-btn" onclick="setYards(440)">440 yd (Quarter Mile / 402.3m)</button>
                <button type="button" class="quick-time-btn" onclick="setYards(1760)">1,760 yd (1 Mile / 1,609.3m)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Yards to Meters &amp; Feet Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick look-up table showing yards converted into meters, feet, inches, and centimeters:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Yards (yd)</th>
                        <th>Meters (m)</th>
                        <th>Feet (ft)</th>
                        <th>Inches (in)</th>
                        <th>Centimeters (cm)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>1 yd</td><td>0.9144 m</td><td>3 ft</td><td>36 in</td><td>91.44 cm</td></tr>
                    <tr><td>2 yd</td><td>1.8288 m</td><td>6 ft</td><td>72 in</td><td>182.88 cm</td></tr>
                    <tr><td>5 yd</td><td>4.5720 m</td><td>15 ft</td><td>180 in</td><td>457.20 cm</td></tr>
                    <tr><td>10 yd</td><td>9.1440 m</td><td>30 ft</td><td>360 in</td><td>914.40 cm</td></tr>
                    <tr><td>20 yd</td><td>18.2880 m</td><td>60 ft</td><td>720 in</td><td>1,828.80 cm</td></tr>
                    <tr><td>25 yd (Swimming Pool)</td><td>22.8600 m</td><td>75 ft</td><td>900 in</td><td>2,286.00 cm</td></tr>
                    <tr><td>50 yd</td><td>45.7200 m</td><td>150 ft</td><td>1,800 in</td><td>4,572.00 cm</td></tr>
                    <tr><td>100 yd (Football Field)</td><td>91.4400 m</td><td>300 ft</td><td>3,600 in</td><td>9,144.00 cm</td></tr>
                    <tr><td>120 yd (Full Field w/ Endzones)</td><td>109.7280 m</td><td>360 ft</td><td>4,320 in</td><td>10,972.80 cm</td></tr>
                    <tr><td>200 yd</td><td>182.8800 m</td><td>600 ft</td><td>7,200 in</td><td>18,288.00 cm</td></tr>
                    <tr><td>440 yd (1/4 Mile)</td><td>402.3360 m</td><td>1,320 ft</td><td>15,840 in</td><td>40,233.60 cm</td></tr>
                    <tr><td>880 yd (1/2 Mile)</td><td>804.6720 m</td><td>2,640 ft</td><td>31,680 in</td><td>80,467.20 cm</td></tr>
                    <tr><td>1,000 yd</td><td>914.4000 m</td><td>3,000 ft</td><td>36,000 in</td><td>91,440.00 cm</td></tr>
                    <tr><td>1,760 yd (1 Mile)</td><td>1,609.3440 m</td><td>5,280 ft</td><td>63,360 in</td><td>160,934.40 cm</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'ydToM';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabYdToM').classList.toggle('active', dir === 'ydToM');
    document.getElementById('tabMToYd').classList.toggle('active', dir === 'mToYd');

    if (dir === 'ydToM') {
        document.getElementById('inputLabelText').innerText = 'Yards (yd)';
        document.getElementById('outputLabelText').innerText = 'Meters (m)';
        document.getElementById('mainInputVal').value = 100;
    } else {
        document.getElementById('inputLabelText').innerText = 'Meters (m)';
        document.getElementById('outputLabelText').innerText = 'Yards (yd)';
        document.getElementById('mainInputVal').value = 91.44;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'ydToM' ? 'mToYd' : 'ydToM');
}

function calculate() {
    const val = parseFloat(document.getElementById('mainInputVal').value) || 0;

    if (currentDir === 'ydToM') {
        const meters = val * 0.9144;
        const feet = val * 3;
        const cm = meters * 100;

        const roundedM = (Math.round(meters * 10000) / 10000);
        const roundedCm = (Math.round(cm * 100) / 100);

        document.getElementById('mainOutputVal').value = roundedM + ' m';
        document.getElementById('res1Label').innerText = 'Meters';
        document.getElementById('resMVal').innerText = roundedM.toLocaleString() + ' m';
        
        document.getElementById('res2Label').innerText = 'Feet';
        document.getElementById('resFtVal').innerText = (Math.round(feet * 100) / 100).toLocaleString() + ' ft';
        
        document.getElementById('res3Label').innerText = 'Centimeters';
        document.getElementById('resCmVal').innerText = roundedCm.toLocaleString() + ' cm';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Yards &times; 0.9144 = ${roundedM.toLocaleString()} Meters</strong>`;
    } else {
        const yards = val / 0.9144;
        const feet = yards * 3;
        const cm = val * 100;

        const roundedYd = (Math.round(yards * 10000) / 10000);
        const roundedFt = (Math.round(feet * 100) / 100);

        document.getElementById('mainOutputVal').value = roundedYd + ' yd';
        document.getElementById('res1Label').innerText = 'Yards';
        document.getElementById('resMVal').innerText = roundedYd.toLocaleString() + ' yd';
        
        document.getElementById('res2Label').innerText = 'Feet';
        document.getElementById('resFtVal').innerText = roundedFt.toLocaleString() + ' ft';
        
        document.getElementById('res3Label').innerText = 'Centimeters';
        document.getElementById('resCmVal').innerText = (Math.round(cm * 100) / 100).toLocaleString() + ' cm';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Meters &divide; 0.9144 = ${roundedYd.toLocaleString()} Yards</strong>`;
    }
}

function setYards(y) {
    setDirection('ydToM');
    document.getElementById('mainInputVal').value = y;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
