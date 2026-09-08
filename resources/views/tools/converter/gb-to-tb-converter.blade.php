@extends('layouts.app', [
    'title' => 'GB to TB Converter - Fast Gigabytes to Terabytes Conversion',
    'meta_description' => 'Instantly convert Gigabytes (GB / GiB) to Terabytes (TB / TiB), Petabytes (PB), and Megabytes (MB) in Binary (1024) or Decimal (1000) standards with charts and formulas.',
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

.base-selector {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
    padding-bottom: 16px;
    border-bottom: 1px solid var(--tool-border);
}

.base-select {
    padding: 8px 12px;
    border: 1.5px solid var(--tool-border);
    border-radius: 8px;
    font-size: 13.5px;
    font-weight: 600;
    color: var(--tool-text-dark);
    background: #ffffff;
    outline: none;
    cursor: pointer;
}

.base-select:focus {
    border-color: var(--tool-blue);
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
        <span class="pill">GB to TB Converter</span>
    </nav>

    <h1>GB to TB Converter</h1>
    <p class="tool-intro">
        Convert Gigabytes (GB / GiB) to Terabytes (TB / TiB), Petabytes (PB), and Megabytes (MB) in Binary (1024) and Decimal (1000) standards.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabGbToTb" onclick="setDirection('gbToTb')">
                <i class="fas fa-arrow-right"></i> Gigabytes to Terabytes
            </button>
            <button class="tool-tab-btn" id="tabTbToGb" onclick="setDirection('tbToGb')">
                <i class="fas fa-arrow-left"></i> Terabytes to Gigabytes
            </button>
        </div>

        <div class="tool-converter-body">
            <!-- Standard / Base Selector -->
            <div class="base-selector">
                <label for="baseSelect" style="font-size: 13px; font-weight: 700; color: #475569;">Calculation Standard:</label>
                <select id="baseSelect" class="base-select" onchange="calculate()">
                    <option value="binary" selected>Binary / IEC (1 TB = 1024 GB) — Windows / Operating Systems / NAS</option>
                    <option value="decimal">Decimal / SI (1 TB = 1000 GB) — Hard Drives (HDD / SSD / Cloud)</option>
                </select>
            </div>

            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Gigabytes (GB)</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="1024" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Terabytes (TB)</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="1 TB" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Terabytes (TB)</div>
                    <div class="r-val" id="resTbVal">1 TB</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Petabytes (PB)</div>
                    <div class="r-val" id="resPbVal">0.00098 PB</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Megabytes (MB)</div>
                    <div class="r-val" id="resMbVal">1,048,576 MB</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>1,024 GB &divide; 1,024 = 1 TB</strong></span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick Hard Drive Sizes:</span>
                <button type="button" class="quick-time-btn" onclick="setGB(128)">128 GB (0.125 TB / SSD)</button>
                <button type="button" class="quick-time-btn" onclick="setGB(256)">256 GB (0.25 TB)</button>
                <button type="button" class="quick-time-btn" onclick="setGB(512)">512 GB (0.5 TB / NVMe)</button>
                <button type="button" class="quick-time-btn" onclick="setGB(1000)">1,000 GB (1 SI TB)</button>
                <button type="button" class="quick-time-btn" onclick="setGB(1024)">1,024 GB (1 TiB / 1 TB)</button>
                <button type="button" class="quick-time-btn" onclick="setGB(2048)">2,048 GB (2 TB / External Drive)</button>
                <button type="button" class="quick-time-btn" onclick="setGB(4096)">4,096 GB (4 TB)</button>
                <button type="button" class="quick-time-btn" onclick="setGB(8192)">8,192 GB (8 TB / NAS Drive)</button>
                <button type="button" class="quick-time-btn" onclick="setGB(16384)">16,384 GB (16 TB / Server HDD)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Gigabytes to Terabytes Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Comprehensive lookup table showing GB converted to Binary TB (TiB), Decimal TB, and Megabytes:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Gigabytes (GB)</th>
                        <th>Binary TB (TiB, 1024)</th>
                        <th>Decimal TB (SI, 1000)</th>
                        <th>Megabytes (MB)</th>
                        <th>Typical Storage Medium</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>64 GB</td><td>0.0625 TB</td><td>0.064 TB</td><td>65,536 MB</td><td>Smartphone storage / High-speed USB</td></tr>
                    <tr><td>128 GB</td><td>0.1250 TB</td><td>0.128 TB</td><td>131,072 MB</td><td>Base laptop SSD size</td></tr>
                    <tr><td>256 GB</td><td>0.2500 TB</td><td>0.256 TB</td><td>262,144 MB</td><td>Mainstream laptop SSD drive</td></tr>
                    <tr><td>512 GB</td><td>0.5000 TB</td><td>0.512 TB</td><td>524,288 MB</td><td>Gaming laptop SSD / Console storage</td></tr>
                    <tr><td>1,000 GB</td><td>0.9766 TB</td><td>1.000 TB</td><td>1,024,000 MB</td><td>1 SI Metric Terabyte (Retail HDD)</td></tr>
                    <tr><td>1,024 GB</td><td>1.0000 TB</td><td>1.024 TB</td><td>1,048,576 MB</td><td>1 Binary Tebibyte (TiB)</td></tr>
                    <tr><td>2,048 GB</td><td>2.0000 TB</td><td>2.048 TB</td><td>2,097,152 MB</td><td>2 TB NVMe M.2 SSD / External Backup</td></tr>
                    <tr><td>4,096 GB</td><td>4.0000 TB</td><td>4.096 TB</td><td>4,194,304 MB</td><td>4 TB Desktop HDD / Surveillance storage</td></tr>
                    <tr><td>8,192 GB</td><td>8.0000 TB</td><td>8.192 TB</td><td>8,388,608 MB</td><td>8 TB NAS / Home server array</td></tr>
                    <tr><td>16,384 GB</td><td>16.0000 TB</td><td>16.384 TB</td><td>16,777,216 MB</td><td>16 TB Enterprise datacenter hard disk</td></tr>
                    <tr><td>1,048,576 GB</td><td>1,024.0000 TB</td><td>1,048.576 TB</td><td>1,073,741,824 MB</td><td>1 Petabyte (PB / PiB) Datacenter Cluster</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'gbToTb';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabGbToTb').classList.toggle('active', dir === 'gbToTb');
    document.getElementById('tabTbToGb').classList.toggle('active', dir === 'tbToGb');

    if (dir === 'gbToTb') {
        document.getElementById('inputLabelText').innerText = 'Gigabytes (GB)';
        document.getElementById('outputLabelText').innerText = 'Terabytes (TB)';
        document.getElementById('mainInputVal').value = 1024;
    } else {
        document.getElementById('inputLabelText').innerText = 'Terabytes (TB)';
        document.getElementById('outputLabelText').innerText = 'Gigabytes (GB)';
        document.getElementById('mainInputVal').value = 1;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'gbToTb' ? 'tbToGb' : 'gbToTb');
}

function calculate() {
    const val = parseFloat(document.getElementById('mainInputVal').value) || 0;
    const isBinary = document.getElementById('baseSelect').value === 'binary';
    const divisor = isBinary ? 1024 : 1000;
    const unitName = isBinary ? 'Binary (1024)' : 'Decimal (1000)';

    if (currentDir === 'gbToTb') {
        const tb = val / divisor;
        const pb = tb / divisor;
        const mb = val * divisor;

        const roundedTb = (Math.round(tb * 10000) / 10000);
        const roundedPb = (Math.round(pb * 100000) / 100000);

        document.getElementById('mainOutputVal').value = roundedTb.toLocaleString() + ' TB';
        document.getElementById('res1Label').innerText = 'Terabytes (TB)';
        document.getElementById('resTbVal').innerText = roundedTb.toLocaleString() + ' TB';
        
        document.getElementById('res2Label').innerText = 'Petabytes (PB)';
        document.getElementById('resPbVal').innerText = roundedPb.toLocaleString() + ' PB';
        
        document.getElementById('res3Label').innerText = 'Megabytes (MB)';
        document.getElementById('resMbVal').innerText = Math.round(mb).toLocaleString() + ' MB';

        document.getElementById('formulaText').innerHTML = `Formula [${unitName}]: <strong>${val.toLocaleString()} GB &divide; ${divisor} = ${roundedTb.toLocaleString()} TB</strong>`;
    } else {
        const gb = val * divisor;
        const pb = val / divisor;
        const mb = gb * divisor;

        const roundedGb = (Math.round(gb * 10000) / 10000);
        const roundedPb = (Math.round(pb * 100000) / 100000);

        document.getElementById('mainOutputVal').value = roundedGb.toLocaleString() + ' GB';
        document.getElementById('res1Label').innerText = 'Gigabytes (GB)';
        document.getElementById('resTbVal').innerText = roundedGb.toLocaleString() + ' GB';
        
        document.getElementById('res2Label').innerText = 'Petabytes (PB)';
        document.getElementById('resPbVal').innerText = roundedPb.toLocaleString() + ' PB';
        
        document.getElementById('res3Label').innerText = 'Megabytes (MB)';
        document.getElementById('resMbVal').innerText = Math.round(mb).toLocaleString() + ' MB';

        document.getElementById('formulaText').innerHTML = `Formula [${unitName}]: <strong>${val.toLocaleString()} TB &times; ${divisor} = ${roundedGb.toLocaleString()} GB</strong>`;
    }
}

function setGB(g) {
    setDirection('gbToTb');
    document.getElementById('mainInputVal').value = g;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
