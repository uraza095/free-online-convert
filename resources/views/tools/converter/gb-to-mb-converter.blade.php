@extends('layouts.app', [
    'title' => 'GB to MB Converter - Fast Gigabytes to Megabytes Conversion',
    'meta_description' => 'Instantly convert Gigabytes (GB / GiB) to Megabytes (MB / MiB), Terabytes (TB), and Kilobytes (KB) in Binary (1024) or Decimal (1000) standards with charts and formulas.',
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
        <span class="pill">GB to MB Converter</span>
    </nav>

    <h1>GB to MB Converter</h1>
    <p class="tool-intro">
        Convert Gigabytes (GB / GiB) to Megabytes (MB / MiB), Terabytes (TB), and Kilobytes (KB) in Binary (1024) and Decimal (1000) standards.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabGbToMb" onclick="setDirection('gbToMb')">
                <i class="fas fa-arrow-right"></i> Gigabytes to Megabytes
            </button>
            <button class="tool-tab-btn" id="tabMbToGb" onclick="setDirection('mbToGb')">
                <i class="fas fa-arrow-left"></i> Megabytes to Gigabytes
            </button>
        </div>

        <div class="tool-converter-body">
            <!-- Standard / Base Selector -->
            <div class="base-selector">
                <label for="baseSelect" style="font-size: 13px; font-weight: 700; color: #475569;">Calculation Standard:</label>
                <select id="baseSelect" class="base-select" onchange="calculate()">
                    <option value="binary" selected>Binary / IEC (1 GB = 1024 MB) — Windows / RAM / Operating Systems</option>
                    <option value="decimal">Decimal / SI (1 GB = 1000 MB) — Storage Drives (SSD / Flash / Cloud)</option>
                </select>
            </div>

            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Gigabytes (GB)</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="1" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Megabytes (MB)</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="1,024 MB" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Megabytes (MB)</div>
                    <div class="r-val" id="resMbVal">1,024 MB</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Kilobytes (KB)</div>
                    <div class="r-val" id="resKbVal">1,048,576 KB</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Terabytes (TB)</div>
                    <div class="r-val" id="resTbVal">0.00098 TB</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>1 GB &times; 1,024 = 1,024 MB</strong></span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick Storage Sizes:</span>
                <button type="button" class="quick-time-btn" onclick="setGB(0.5)">0.5 GB (512 MB)</button>
                <button type="button" class="quick-time-btn" onclick="setGB(1)">1 GB (1,024 MB)</button>
                <button type="button" class="quick-time-btn" onclick="setGB(2)">2 GB (2,048 MB / Video)</button>
                <button type="button" class="quick-time-btn" onclick="setGB(4)">4 GB (4,096 MB / RAM)</button>
                <button type="button" class="quick-time-btn" onclick="setGB(8)">8 GB (8,192 MB)</button>
                <button type="button" class="quick-time-btn" onclick="setGB(16)">16 GB (16,384 MB / Flash)</button>
                <button type="button" class="quick-time-btn" onclick="setGB(32)">32 GB (32,768 MB)</button>
                <button type="button" class="quick-time-btn" onclick="setGB(64)">64 GB (65,536 MB / SD Card)</button>
                <button type="button" class="quick-time-btn" onclick="setGB(1024)">1,024 GB (1 TB / 1,048,576 MB)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Gigabytes to Megabytes Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Comprehensive lookup table showing GB converted to Binary MB (MiB), Decimal MB, and Kilobytes:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Gigabytes (GB)</th>
                        <th>Binary MB (MiB, 1024)</th>
                        <th>Decimal MB (SI, 1000)</th>
                        <th>Kilobytes (KB)</th>
                        <th>Typical Media / Context</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>0.25 GB</td><td>256 MB</td><td>250 MB</td><td>262,144 KB</td><td>Small installer / Linux mini ISO</td></tr>
                    <tr><td>0.50 GB</td><td>512 MB</td><td>500 MB</td><td>524,288 KB</td><td>Single CD album / System RAM module</td></tr>
                    <tr><td>0.70 GB</td><td>716.8 MB</td><td>700 MB</td><td>734,003 KB</td><td>Standard Compact Disc (CD-ROM)</td></tr>
                    <tr><td>1.00 GB</td><td>1,024 MB</td><td>1,000 MB</td><td>1,048,576 KB</td><td>1 Binary Gigabyte (GiB)</td></tr>
                    <tr><td>2.00 GB</td><td>2,048 MB</td><td>2,000 MB</td><td>2,097,152 KB</td><td>720p Movie download / Mobile game</td></tr>
                    <tr><td>4.00 GB</td><td>4,096 MB</td><td>4,000 MB</td><td>4,194,304 KB</td><td>Single-layer DVD-ROM / 4GB RAM stick</td></tr>
                    <tr><td>8.00 GB</td><td>8,192 MB</td><td>8,000 MB</td><td>8,388,608 KB</td><td>Dual-layer DVD / Standard laptop RAM</td></tr>
                    <tr><td>16.00 GB</td><td>16,384 MB</td><td>16,000 MB</td><td>16,777,216 KB</td><td>Standard USB flash drive size</td></tr>
                    <tr><td>32.00 GB</td><td>32,768 MB</td><td>32,000 MB</td><td>33,554,432 KB</td><td>Standard MicroSD card</td></tr>
                    <tr><td>64.00 GB</td><td>65,536 MB</td><td>64,000 MB</td><td>67,108,864 KB</td><td>High capacity SD Card / 64GB Smartphone</td></tr>
                    <tr><td>1,024.00 GB</td><td>1,048,576 MB</td><td>1,000,000 MB</td><td>1,073,741,824 KB</td><td>1 Terabyte (TB / TiB) SSD Drive</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'gbToMb';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabGbToMb').classList.toggle('active', dir === 'gbToMb');
    document.getElementById('tabMbToGb').classList.toggle('active', dir === 'mbToGb');

    if (dir === 'gbToMb') {
        document.getElementById('inputLabelText').innerText = 'Gigabytes (GB)';
        document.getElementById('outputLabelText').innerText = 'Megabytes (MB)';
        document.getElementById('mainInputVal').value = 1;
    } else {
        document.getElementById('inputLabelText').innerText = 'Megabytes (MB)';
        document.getElementById('outputLabelText').innerText = 'Gigabytes (GB)';
        document.getElementById('mainInputVal').value = 1024;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'gbToMb' ? 'mbToGb' : 'gbToMb');
}

function calculate() {
    const val = parseFloat(document.getElementById('mainInputVal').value) || 0;
    const isBinary = document.getElementById('baseSelect').value === 'binary';
    const divisor = isBinary ? 1024 : 1000;
    const unitName = isBinary ? 'Binary (1024)' : 'Decimal (1000)';

    if (currentDir === 'gbToMb') {
        const mb = val * divisor;
        const kb = mb * divisor;
        const tb = val / divisor;

        const roundedMb = (Math.round(mb * 10000) / 10000);
        const roundedTb = (Math.round(tb * 100000) / 100000);

        document.getElementById('mainOutputVal').value = roundedMb.toLocaleString() + ' MB';
        document.getElementById('res1Label').innerText = 'Megabytes (MB)';
        document.getElementById('resMbVal').innerText = roundedMb.toLocaleString() + ' MB';
        
        document.getElementById('res2Label').innerText = 'Kilobytes (KB)';
        document.getElementById('resKbVal').innerText = Math.round(kb).toLocaleString() + ' KB';
        
        document.getElementById('res3Label').innerText = 'Terabytes (TB)';
        document.getElementById('resTbVal').innerText = roundedTb.toLocaleString() + ' TB';

        document.getElementById('formulaText').innerHTML = `Formula [${unitName}]: <strong>${val.toLocaleString()} GB &times; ${divisor} = ${roundedMb.toLocaleString()} MB</strong>`;
    } else {
        const gb = val / divisor;
        const tb = gb / divisor;
        const kb = val * divisor;

        const roundedGb = (Math.round(gb * 10000) / 10000);
        const roundedTb = (Math.round(tb * 100000) / 100000);

        document.getElementById('mainOutputVal').value = roundedGb.toLocaleString() + ' GB';
        document.getElementById('res1Label').innerText = 'Gigabytes (GB)';
        document.getElementById('resMbVal').innerText = roundedGb.toLocaleString() + ' GB';
        
        document.getElementById('res2Label').innerText = 'Kilobytes (KB)';
        document.getElementById('resKbVal').innerText = Math.round(kb).toLocaleString() + ' KB';
        
        document.getElementById('res3Label').innerText = 'Terabytes (TB)';
        document.getElementById('resTbVal').innerText = roundedTb.toLocaleString() + ' TB';

        document.getElementById('formulaText').innerHTML = `Formula [${unitName}]: <strong>${val.toLocaleString()} MB &divide; ${divisor} = ${roundedGb.toLocaleString()} GB</strong>`;
    }
}

function setGB(g) {
    setDirection('gbToMb');
    document.getElementById('mainInputVal').value = g;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
