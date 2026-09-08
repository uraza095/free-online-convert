@extends('layouts.app', [
    'title' => 'KB to MB Converter - Fast Kilobytes to Megabytes Conversion',
    'meta_description' => 'Instantly convert Kilobytes (KB / KiB) to Megabytes (MB / MiB), Gigabytes (GB), and Bytes (B) in Binary (1024) or Decimal (1000) standards with charts and formulas.',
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
        <span class="pill">KB to MB Converter</span>
    </nav>

    <h1>KB to MB Converter</h1>
    <p class="tool-intro">
        Convert Kilobytes (KB / KiB) to Megabytes (MB / MiB), Gigabytes (GB), and Bytes (B) in Binary (1024) and Decimal (1000) standards.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabKbToMb" onclick="setDirection('kbToMb')">
                <i class="fas fa-arrow-right"></i> Kilobytes to Megabytes
            </button>
            <button class="tool-tab-btn" id="tabMbToKb" onclick="setDirection('mbToKb')">
                <i class="fas fa-arrow-left"></i> Megabytes to Kilobytes
            </button>
        </div>

        <div class="tool-converter-body">
            <!-- Standard / Base Selector -->
            <div class="base-selector">
                <label for="baseSelect" style="font-size: 13px; font-weight: 700; color: #475569;">Calculation Standard:</label>
                <select id="baseSelect" class="base-select" onchange="calculate()">
                    <option value="binary" selected>Binary / IEC (1 MB = 1024 KB) — Windows / RAM / System Memory</option>
                    <option value="decimal">Decimal / SI (1 MB = 1000 KB) — Storage Drives / Network Data</option>
                </select>
            </div>

            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Kilobytes (KB)</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="1024" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Megabytes (MB)</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="1 MB" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Megabytes (MB)</div>
                    <div class="r-val" id="resMbVal">1 MB</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Gigabytes (GB)</div>
                    <div class="r-val" id="resGbVal">0.00098 GB</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Bytes (B)</div>
                    <div class="r-val" id="resBytesVal">1,048,576 B</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>1,024 KB &divide; 1,024 = 1 MB</strong></span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick File Sizes:</span>
                <button type="button" class="quick-time-btn" onclick="setKB(512)">512 KB (0.5 MB)</button>
                <button type="button" class="quick-time-btn" onclick="setKB(1024)">1,024 KB (1 MB)</button>
                <button type="button" class="quick-time-btn" onclick="setKB(2048)">2,048 KB (2 MB / Photo)</button>
                <button type="button" class="quick-time-btn" onclick="setKB(5120)">5,120 KB (5 MB / MP3 Song)</button>
                <button type="button" class="quick-time-btn" onclick="setKB(10240)">10,240 KB (10 MB / Email limit)</button>
                <button type="button" class="quick-time-btn" onclick="setKB(51200)">51,200 KB (50 MB)</button>
                <button type="button" class="quick-time-btn" onclick="setKB(102400)">102,400 KB (100 MB)</button>
                <button type="button" class="quick-time-btn" onclick="setKB(1048576)">1,048,576 KB (1 GB / 1024 MB)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Kilobytes to Megabytes Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Comprehensive lookup table showing KB converted to Binary MB (MiB), Decimal MB, and Bytes:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Kilobytes (KB)</th>
                        <th>Binary MB (MiB, 1024)</th>
                        <th>Decimal MB (SI, 1000)</th>
                        <th>Bytes (B)</th>
                        <th>Typical File / Media Type</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>100 KB</td><td>0.0977 MB</td><td>0.100 MB</td><td>102,400 B</td><td>Medium web image / PDF doc</td></tr>
                    <tr><td>250 KB</td><td>0.2441 MB</td><td>0.250 MB</td><td>256,000 B</td><td>Standard webpage HTML/CSS</td></tr>
                    <tr><td>500 KB</td><td>0.4883 MB</td><td>0.500 MB</td><td>512,000 B</td><td>High-res vector SVG / Word doc</td></tr>
                    <tr><td>1,000 KB</td><td>0.9766 MB</td><td>1.000 MB</td><td>1,024,000 B</td><td>1 Decimal Megabyte</td></tr>
                    <tr><td>1,024 KB</td><td>1.0000 MB</td><td>1.024 MB</td><td>1,048,576 B</td><td>1 Binary Megabyte (MiB)</td></tr>
                    <tr><td>2,048 KB</td><td>2.0000 MB</td><td>2.048 MB</td><td>2,097,152 B</td><td>Smartphone snapshot (JPEG)</td></tr>
                    <tr><td>5,120 KB</td><td>5.0000 MB</td><td>5.120 MB</td><td>5,242,880 B</td><td>Standard 320kbps MP3 audio file</td></tr>
                    <tr><td>10,240 KB</td><td>10.0000 MB</td><td>10.240 MB</td><td>10,485,760 B</td><td>Standard Email Attachment Limit</td></tr>
                    <tr><td>25,600 KB</td><td>25.0000 MB</td><td>25.600 MB</td><td>26,214,400 B</td><td>Gmail attachment maximum</td></tr>
                    <tr><td>102,400 KB</td><td>100.0000 MB</td><td>102.400 MB</td><td>104,857,600 B</td><td>Short 1080p video clip</td></tr>
                    <tr><td>1,048,576 KB</td><td>1,024.0000 MB</td><td>1,048.576 MB</td><td>1,073,741,824 B</td><td>1 Gigabyte (GB / GiB)</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'kbToMb';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabKbToMb').classList.toggle('active', dir === 'kbToMb');
    document.getElementById('tabMbToKb').classList.toggle('active', dir === 'mbToKb');

    if (dir === 'kbToMb') {
        document.getElementById('inputLabelText').innerText = 'Kilobytes (KB)';
        document.getElementById('outputLabelText').innerText = 'Megabytes (MB)';
        document.getElementById('mainInputVal').value = 1024;
    } else {
        document.getElementById('inputLabelText').innerText = 'Megabytes (MB)';
        document.getElementById('outputLabelText').innerText = 'Kilobytes (KB)';
        document.getElementById('mainInputVal').value = 1;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'kbToMb' ? 'mbToKb' : 'kbToMb');
}

function calculate() {
    const val = parseFloat(document.getElementById('mainInputVal').value) || 0;
    const isBinary = document.getElementById('baseSelect').value === 'binary';
    const divisor = isBinary ? 1024 : 1000;
    const unitName = isBinary ? 'Binary (1024)' : 'Decimal (1000)';

    if (currentDir === 'kbToMb') {
        const mb = val / divisor;
        const gb = mb / divisor;
        const bytes = val * divisor;

        const roundedMb = (Math.round(mb * 10000) / 10000);
        const roundedGb = (Math.round(gb * 100000) / 100000);

        document.getElementById('mainOutputVal').value = roundedMb.toLocaleString() + ' MB';
        document.getElementById('res1Label').innerText = 'Megabytes (MB)';
        document.getElementById('resMbVal').innerText = roundedMb.toLocaleString() + ' MB';
        
        document.getElementById('res2Label').innerText = 'Gigabytes (GB)';
        document.getElementById('resGbVal').innerText = roundedGb.toLocaleString() + ' GB';
        
        document.getElementById('res3Label').innerText = 'Bytes (B)';
        document.getElementById('resBytesVal').innerText = Math.round(bytes).toLocaleString() + ' B';

        document.getElementById('formulaText').innerHTML = `Formula [${unitName}]: <strong>${val.toLocaleString()} KB &divide; ${divisor} = ${roundedMb.toLocaleString()} MB</strong>`;
    } else {
        const kb = val * divisor;
        const gb = val / divisor;
        const bytes = kb * divisor;

        const roundedKb = (Math.round(kb * 10000) / 10000);
        const roundedGb = (Math.round(gb * 100000) / 100000);

        document.getElementById('mainOutputVal').value = roundedKb.toLocaleString() + ' KB';
        document.getElementById('res1Label').innerText = 'Kilobytes (KB)';
        document.getElementById('resMbVal').innerText = roundedKb.toLocaleString() + ' KB';
        
        document.getElementById('res2Label').innerText = 'Gigabytes (GB)';
        document.getElementById('resGbVal').innerText = roundedGb.toLocaleString() + ' GB';
        
        document.getElementById('res3Label').innerText = 'Bytes (B)';
        document.getElementById('resBytesVal').innerText = Math.round(bytes).toLocaleString() + ' B';

        document.getElementById('formulaText').innerHTML = `Formula [${unitName}]: <strong>${val.toLocaleString()} MB &times; ${divisor} = ${roundedKb.toLocaleString()} KB</strong>`;
    }
}

function setKB(k) {
    setDirection('kbToMb');
    document.getElementById('mainInputVal').value = k;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
