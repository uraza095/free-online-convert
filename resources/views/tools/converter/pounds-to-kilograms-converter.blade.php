@extends('layouts.app', [
    'title' => 'Pounds to Kilograms Converter - Fast lbs to kg Conversion',
    'meta_description' => 'Instantly convert pounds (lbs) to kilograms (kg), grams (g), and ounces with real-time decimal precision, step formulas, and weight charts.',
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
        <span class="pill">Pounds to Kilograms Converter</span>
    </nav>

    <h1>Pounds to Kilograms Converter</h1>
    <p class="tool-intro">
        Convert pounds (lbs) to kilograms (kg), grams (g), and ounces with instant decimal precision, step-by-step formulas, and lookup charts.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabLbToKg" onclick="setDirection('lbToKg')">
                <i class="fas fa-arrow-right"></i> Pounds to Kilograms
            </button>
            <button class="tool-tab-btn" id="tabKgToLb" onclick="setDirection('kgToLb')">
                <i class="fas fa-arrow-left"></i> Kilograms to Pounds
            </button>
        </div>

        <div class="tool-converter-body">
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Pounds (lbs)</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="150" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Kilograms (kg)</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="68.04 kg" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Kilograms</div>
                    <div class="r-val" id="resKgVal">68.0389 kg</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Grams</div>
                    <div class="r-val" id="resGVal">68,039 g</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Ounces</div>
                    <div class="r-val" id="resOzVal">2,400 oz</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>150 Pounds &times; 0.453592 = 68.0389 Kilograms</strong></span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick Pounds:</span>
                <button type="button" class="quick-time-btn" onclick="setPounds(1)">1 lb (0.45 kg)</button>
                <button type="button" class="quick-time-btn" onclick="setPounds(5)">5 lbs (2.27 kg)</button>
                <button type="button" class="quick-time-btn" onclick="setPounds(10)">10 lbs (4.54 kg)</button>
                <button type="button" class="quick-time-btn" onclick="setPounds(25)">25 lbs (Gym Plate / 11.34 kg)</button>
                <button type="button" class="quick-time-btn" onclick="setPounds(45)">45 lbs (Barbell Plate / 20.41 kg)</button>
                <button type="button" class="quick-time-btn" onclick="setPounds(50)">50 lbs (Baggage / 22.68 kg)</button>
                <button type="button" class="quick-time-btn" onclick="setPounds(100)">100 lbs (45.36 kg)</button>
                <button type="button" class="quick-time-btn" onclick="setPounds(150)">150 lbs (68.04 kg)</button>
                <button type="button" class="quick-time-btn" onclick="setPounds(180)">180 lbs (81.65 kg)</button>
                <button type="button" class="quick-time-btn" onclick="setPounds(200)">200 lbs (90.72 kg)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Pounds to Kilograms &amp; Grams Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick look-up table showing pounds converted into kilograms, grams, and ounces:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Pounds (lbs)</th>
                        <th>Kilograms (kg)</th>
                        <th>Grams (g)</th>
                        <th>Ounces (oz)</th>
                        <th>Stones (st)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>1 lb</td><td>0.4536 kg</td><td>453.6 g</td><td>16 oz</td><td>0.0714 st</td></tr>
                    <tr><td>2 lbs</td><td>0.9072 kg</td><td>907.2 g</td><td>32 oz</td><td>0.1429 st</td></tr>
                    <tr><td>5 lbs</td><td>2.2680 kg</td><td>2,268.0 g</td><td>80 oz</td><td>0.3571 st</td></tr>
                    <tr><td>10 lbs</td><td>4.5359 kg</td><td>4,535.9 g</td><td>160 oz</td><td>0.7143 st</td></tr>
                    <tr><td>20 lbs</td><td>9.0718 kg</td><td>9,071.8 g</td><td>320 oz</td><td>1.4286 st</td></tr>
                    <tr><td>25 lbs (Gym Plate)</td><td>11.3398 kg</td><td>11,339.8 g</td><td>400 oz</td><td>1.7857 st</td></tr>
                    <tr><td>45 lbs (Olympic Plate)</td><td>20.4117 kg</td><td>20,411.7 g</td><td>720 oz</td><td>3.2143 st</td></tr>
                    <tr><td>50 lbs (Baggage)</td><td>22.6796 kg</td><td>22,679.6 g</td><td>800 oz</td><td>3.5714 st</td></tr>
                    <tr><td>100 lbs</td><td>45.3592 kg</td><td>45,359.2 g</td><td>1,600 oz</td><td>7.1429 st</td></tr>
                    <tr><td>130 lbs</td><td>58.9670 kg</td><td>58,967.0 g</td><td>2,080 oz</td><td>9.2857 st</td></tr>
                    <tr><td>150 lbs</td><td>68.0389 kg</td><td>68,038.9 g</td><td>2,400 oz</td><td>10.7143 st</td></tr>
                    <tr><td>170 lbs</td><td>77.1107 kg</td><td>77,110.7 g</td><td>2,720 oz</td><td>12.1429 st</td></tr>
                    <tr><td>180 lbs</td><td>81.6466 kg</td><td>81,646.6 g</td><td>2,880 oz</td><td>12.8571 st</td></tr>
                    <tr><td>200 lbs</td><td>90.7185 kg</td><td>90,718.5 g</td><td>3,200 oz</td><td>14.2857 st</td></tr>
                    <tr><td>250 lbs</td><td>113.3981 kg</td><td>113,398.1 g</td><td>4,000 oz</td><td>17.8571 st</td></tr>
                    <tr><td>500 lbs</td><td>226.7962 kg</td><td>226,796.2 g</td><td>8,000 oz</td><td>35.7143 st</td></tr>
                    <tr><td>1,000 lbs</td><td>453.5924 kg</td><td>453,592.4 g</td><td>16,000 oz</td><td>71.4286 st</td></tr>
                    <tr><td>2,000 lbs (1 US Ton)</td><td>907.1847 kg</td><td>907,184.7 g</td><td>32,000 oz</td><td>142.8571 st</td></tr>
                    <tr><td>4,000 lbs (2 US Tons)</td><td>1,814.3695 kg</td><td>1,814,369.5 g</td><td>64,000 oz</td><td>285.7143 st</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'lbToKg';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabLbToKg').classList.toggle('active', dir === 'lbToKg');
    document.getElementById('tabKgToLb').classList.toggle('active', dir === 'kgToLb');

    if (dir === 'lbToKg') {
        document.getElementById('inputLabelText').innerText = 'Pounds (lbs)';
        document.getElementById('outputLabelText').innerText = 'Kilograms (kg)';
        document.getElementById('mainInputVal').value = 150;
    } else {
        document.getElementById('inputLabelText').innerText = 'Kilograms (kg)';
        document.getElementById('outputLabelText').innerText = 'Pounds (lbs)';
        document.getElementById('mainInputVal').value = 68.04;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'lbToKg' ? 'kgToLb' : 'lbToKg');
}

function calculate() {
    const val = parseFloat(document.getElementById('mainInputVal').value) || 0;

    if (currentDir === 'lbToKg') {
        const kilograms = val * 0.45359237;
        const grams = kilograms * 1000;
        const ounces = val * 16;

        const roundedKg = (Math.round(kilograms * 10000) / 10000);
        const roundedG = (Math.round(grams * 10) / 10);
        const roundedOz = (Math.round(ounces * 10) / 10);

        document.getElementById('mainOutputVal').value = roundedKg.toLocaleString() + ' kg';
        document.getElementById('res1Label').innerText = 'Kilograms';
        document.getElementById('resKgVal').innerText = roundedKg.toLocaleString() + ' kg';
        
        document.getElementById('res2Label').innerText = 'Grams';
        document.getElementById('resGVal').innerText = Math.round(grams).toLocaleString() + ' g';
        
        document.getElementById('res3Label').innerText = 'Ounces';
        document.getElementById('resOzVal').innerText = roundedOz.toLocaleString() + ' oz';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Pounds &times; 0.453592 = ${roundedKg.toLocaleString()} Kilograms</strong>`;
    } else {
        const pounds = val / 0.45359237;
        const wholePounds = Math.floor(pounds);
        const remOunces = (pounds - wholePounds) * 16;
        const stones = Math.floor(pounds / 14);
        const remStPounds = (pounds % 14);

        const roundedPounds = (Math.round(pounds * 100) / 100);
        const roundedOz = (Math.round(remOunces * 10) / 10);
        const roundedStPounds = (Math.round(remStPounds * 10) / 10);

        document.getElementById('mainOutputVal').value = roundedPounds.toLocaleString() + ' lbs';
        document.getElementById('res1Label').innerText = 'Total Pounds';
        document.getElementById('resKgVal').innerText = roundedPounds.toLocaleString() + ' lbs';
        
        document.getElementById('res2Label').innerText = 'Pounds & Ounces';
        document.getElementById('resGVal').innerText = `${wholePounds.toLocaleString()} lbs ${roundedOz} oz`;
        
        document.getElementById('res3Label').innerText = 'Stones & Lbs';
        document.getElementById('resOzVal').innerText = `${stones} st ${roundedStPounds} lbs`;

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Kilograms &divide; 0.453592 = ${roundedPounds.toLocaleString()} Pounds</strong>`;
    }
}

function setPounds(p) {
    setDirection('lbToKg');
    document.getElementById('mainInputVal').value = p;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
