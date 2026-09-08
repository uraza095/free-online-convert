@extends('layouts.app', [
    'title' => 'Bytes to KB Converter - Fast Bytes to Kilobytes Conversion',
    'meta_description' => 'Instantly convert Bytes (B) to Kilobytes (KB / KiB), Megabytes (MB), and Bits (b) in Decimal (SI 1000) or Binary (IEC 1024) standards with charts and formulas.',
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
        <span class="pill">Bytes to KB Converter</span>
    </nav>

    <h1>Bytes to KB Converter</h1>
    <p class="tool-intro">
        Convert Bytes (B) to Kilobytes (KB / KiB), Megabytes (MB), and Bits (b) in both Decimal (SI, Base 10) and Binary (IEC, Base 2) standards.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabBToKb" onclick="setDirection('bToKb')">
                <i class="fas fa-arrow-right"></i> Bytes to Kilobytes
            </button>
            <button class="tool-tab-btn" id="tabKbToB" onclick="setDirection('kbToB')">
                <i class="fas fa-arrow-left"></i> Kilobytes to Bytes
            </button>
        </div>

        <div class="tool-converter-body">
            <!-- Standard / Base Selector -->
            <div class="base-selector">
                <label for="baseSelect" style="font-size: 13px; font-weight: 700; color: #475569;">Calculation Standard:</label>
                <select id="baseSelect" class="base-select" onchange="calculate()">
                    <option value="binary" selected>Binary / IEC (1 KB = 1024 Bytes) — Windows / RAM / OS</option>
                    <option value="decimal">Decimal / SI (1 KB = 1000 Bytes) — Storage Drives / Network</option>
                </select>
            </div>

            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Bytes (B)</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="10240" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Kilobytes (KB)</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="10 KB" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Kilobytes (KB)</div>
                    <div class="r-val" id="resKbVal">10 KB</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Megabytes (MB)</div>
                    <div class="r-val" id="resMbVal">0.0098 MB</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Bits (b)</div>
                    <div class="r-val" id="resBitsVal">81,920 bits</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>10,240 Bytes &divide; 1,024 = 10 KB</strong></span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick Byte Sizes:</span>
                <button type="button" class="quick-time-btn" onclick="setBytes(512)">512 Bytes (0.5 KB / Sector)</button>
                <button type="button" class="quick-time-btn" onclick="setBytes(1024)">1,024 Bytes (1 KB)</button>
                <button type="button" class="quick-time-btn" onclick="setBytes(2048)">2,048 Bytes (2 KB)</button>
                <button type="button" class="quick-time-btn" onclick="setBytes(4096)">4,096 Bytes (4 KB Page / Cluster)</button>
                <button type="button" class="quick-time-btn" onclick="setBytes(10240)">10,240 Bytes (10 KB)</button>
                <button type="button" class="quick-time-btn" onclick="setBytes(65536)">65,536 Bytes (64 KB)</button>
                <button type="button" class="quick-time-btn" onclick="setBytes(524288)">524,288 Bytes (512 KB)</button>
                <button type="button" class="quick-time-btn" onclick="setBytes(1048576)">1,048,576 Bytes (1 MB / 1024 KB)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Bytes to Kilobytes Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick look-up table showing Bytes converted into Binary (KiB) and Decimal (KB) metrics:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Bytes (B)</th>
                        <th>Binary KB (KiB, 1024)</th>
                        <th>Decimal KB (SI, 1000)</th>
                        <th>Bits (b)</th>
                        <th>Typical Computing Context</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>256 Bytes</td><td>0.25 KB</td><td>0.256 KB</td><td>2,048 bits</td><td>Small text string / Key</td></tr>
                    <tr><td>512 Bytes</td><td>0.50 KB</td><td>0.512 KB</td><td>4,096 bits</td><td>Legacy HDD sector size</td></tr>
                    <tr><td>1,000 Bytes</td><td>0.9766 KB</td><td>1.000 KB</td><td>8,000 bits</td><td>1 SI Metric Kilobyte</td></tr>
                    <tr><td>1,024 Bytes</td><td>1.0000 KB</td><td>1.024 KB</td><td>8,192 bits</td><td>1 Binary Kibibyte (KiB)</td></tr>
                    <tr><td>2,048 Bytes</td><td>2.0000 KB</td><td>2.048 KB</td><td>16,384 bits</td><td>Small JSON payload</td></tr>
                    <tr><td>4,096 Bytes</td><td>4.0000 KB</td><td>4.096 KB</td><td>32,768 bits</td><td>NTFS Default Allocation Unit / Memory Page</td></tr>
                    <tr><td>8,192 Bytes</td><td>8.0000 KB</td><td>8.192 KB</td><td>65,536 bits</td><td>Typical Web Cookie maximum</td></tr>
                    <tr><td>16,384 Bytes</td><td>16.0000 KB</td><td>16.384 KB</td><td>131,072 bits</td><td>Microservice packet</td></tr>
                    <tr><td>65,536 Bytes</td><td>64.0000 KB</td><td>65.536 KB</td><td>524,288 bits</td><td>64K buffer / Old BIOS</td></tr>
                    <tr><td>524,288 Bytes</td><td>512.0000 KB</td><td>524.288 KB</td><td>4,194,304 bits</td><td>Small compressed image</td></tr>
                    <tr><td>1,048,576 Bytes</td><td>1,024.0000 KB</td><td>1,048.576 KB</td><td>8,388,608 bits</td><td>1 Megabyte (MB)</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'bToKb';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabBToKb').classList.toggle('active', dir === 'bToKb');
    document.getElementById('tabKbToB').classList.toggle('active', dir === 'kbToB');

    if (dir === 'bToKb') {
        document.getElementById('inputLabelText').innerText = 'Bytes (B)';
        document.getElementById('outputLabelText').innerText = 'Kilobytes (KB)';
        document.getElementById('mainInputVal').value = 10240;
    } else {
        document.getElementById('inputLabelText').innerText = 'Kilobytes (KB)';
        document.getElementById('outputLabelText').innerText = 'Bytes (B)';
        document.getElementById('mainInputVal').value = 10;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'bToKb' ? 'kbToB' : 'bToKb');
}

function calculate() {
    const val = parseFloat(document.getElementById('mainInputVal').value) || 0;
    const isBinary = document.getElementById('baseSelect').value === 'binary';
    const divisor = isBinary ? 1024 : 1000;
    const unitName = isBinary ? 'Binary (1024)' : 'Decimal (1000)';

    if (currentDir === 'bToKb') {
        const kb = val / divisor;
        const mb = kb / divisor;
        const bits = val * 8;

        const roundedKb = (Math.round(kb * 10000) / 10000);
        const roundedMb = (Math.round(mb * 10000) / 10000);

        document.getElementById('mainOutputVal').value = roundedKb.toLocaleString() + ' KB';
        document.getElementById('res1Label').innerText = 'Kilobytes (KB)';
        document.getElementById('resKbVal').innerText = roundedKb.toLocaleString() + ' KB';
        
        document.getElementById('res2Label').innerText = 'Megabytes (MB)';
        document.getElementById('resMbVal').innerText = roundedMb.toLocaleString() + ' MB';
        
        document.getElementById('res3Label').innerText = 'Bits (b)';
        document.getElementById('resBitsVal').innerText = Math.round(bits).toLocaleString() + ' bits';

        document.getElementById('formulaText').innerHTML = `Formula [${unitName}]: <strong>${val.toLocaleString()} Bytes &divide; ${divisor} = ${roundedKb.toLocaleString()} KB</strong>`;
    } else {
        const bytes = val * divisor;
        const mb = val / divisor;
        const bits = bytes * 8;

        const roundedMb = (Math.round(mb * 10000) / 10000);

        document.getElementById('mainOutputVal').value = Math.round(bytes).toLocaleString() + ' B';
        document.getElementById('res1Label').innerText = 'Bytes (B)';
        document.getElementById('resKbVal').innerText = Math.round(bytes).toLocaleString() + ' B';
        
        document.getElementById('res2Label').innerText = 'Megabytes (MB)';
        document.getElementById('resMbVal').innerText = roundedMb.toLocaleString() + ' MB';
        
        document.getElementById('res3Label').innerText = 'Bits (b)';
        document.getElementById('resBitsVal').innerText = Math.round(bits).toLocaleString() + ' bits';

        document.getElementById('formulaText').innerHTML = `Formula [${unitName}]: <strong>${val.toLocaleString()} KB &times; ${divisor} = ${Math.round(bytes).toLocaleString()} Bytes</strong>`;
    }
}

function setBytes(b) {
    setDirection('bToKb');
    document.getElementById('mainInputVal').value = b;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
