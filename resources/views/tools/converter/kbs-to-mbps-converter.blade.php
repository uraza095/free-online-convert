@extends('layouts.app', [
    'title' => 'KB/s to Mbps Converter - Kilobytes to Megabits Calculator',
    'meta_description' => 'Instantly convert Kilobytes per second (KB/s) to Megabits per second (Mbps), MB/s, and Kbps. Estimate file download times and connection bandwidth.',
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

/* Download Time Estimator Box */
.download-estimator-box {
    margin-top: 24px;
    padding: 20px;
    background: #f8fafc;
    border: 1px solid var(--tool-border);
    border-radius: 12px;
}

.dl-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
    margin-top: 14px;
}

@media (max-width: 768px) {
    .dl-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

.dl-item {
    background: #ffffff;
    border: 1px solid var(--tool-border);
    border-radius: 8px;
    padding: 12px;
    text-align: center;
}

.dl-item .dl-name {
    font-size: 11.5px;
    font-weight: 700;
    color: #64748b;
    margin-bottom: 4px;
}

.dl-item .dl-time {
    font-size: 15px;
    font-weight: 800;
    color: var(--tool-blue);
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
        <span class="pill">KB/s to Mbps Converter</span>
    </nav>

    <h1>KB/s to Mbps Converter</h1>
    <p class="tool-intro">
        Convert Kilobytes per second (KB/s — Download Speed) to Megabits per second (Mbps — Internet Plan), MB/s, and calculate real file download durations.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabKbsToMbps" onclick="setDirection('kbsToMbps')">
                <i class="fas fa-arrow-right"></i> KB/s to Mbps
            </button>
            <button class="tool-tab-btn" id="tabMbpsToKbs" onclick="setDirection('mbpsToKbs')">
                <i class="fas fa-arrow-left"></i> Mbps to KB/s
            </button>
        </div>

        <div class="tool-converter-body">
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Download Rate (KB/s / Kilobytes per sec)</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="12500" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Internet Bandwidth (Mbps)</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="100 Mbps" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Internet Speed (Mbps)</div>
                    <div class="r-val" id="resMbpsVal">100 Mbps</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Download in MB/s</div>
                    <div class="r-val" id="resMbsVal">12.50 MB/s</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Bandwidth (Kbps)</div>
                    <div class="r-val" id="resKbpsVal">100,000 Kbps</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>(12,500 KB/s &times; 8) &divide; 1,000 = 100 Mbps</strong></span>
            </div>

            <!-- Real-Time Download Time Estimator -->
            <div class="download-estimator-box">
                <div style="font-size: 13.5px; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 6px;">
                    <i class="fas fa-stopwatch" style="color: var(--tool-blue);"></i> Estimated Download Durations at this speed:
                </div>
                <div class="dl-grid">
                    <div class="dl-item">
                        <div class="dl-name">MP3 Song (10 MB)</div>
                        <div class="dl-time" id="dlSong">0.8 sec</div>
                    </div>
                    <div class="dl-item">
                        <div class="dl-name">HD Movie (2.5 GB)</div>
                        <div class="dl-time" id="dlMovie">3.3 min</div>
                    </div>
                    <div class="dl-item">
                        <div class="dl-name">4K Movie (15 GB)</div>
                        <div class="dl-time" id="dl4k">20.0 min</div>
                    </div>
                    <div class="dl-item">
                        <div class="dl-name">AAA Game (70 GB)</div>
                        <div class="dl-time" id="dlGame">1.5 hrs</div>
                    </div>
                </div>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Common Transfer Rates:</span>
                <button type="button" class="quick-time-btn" onclick="setKBsSpeed(250)">250 KB/s (2 Mbps / 3G)</button>
                <button type="button" class="quick-time-btn" onclick="setKBsSpeed(625)">625 KB/s (5 Mbps)</button>
                <button type="button" class="quick-time-btn" onclick="setKBsSpeed(1250)">1,250 KB/s (10 Mbps DSL)</button>
                <button type="button" class="quick-time-btn" onclick="setKBsSpeed(3125)">3,125 KB/s (25 Mbps)</button>
                <button type="button" class="quick-time-btn" onclick="setKBsSpeed(6250)">6,250 KB/s (50 Mbps)</button>
                <button type="button" class="quick-time-btn" onclick="setKBsSpeed(12500)">12,500 KB/s (100 Mbps)</button>
                <button type="button" class="quick-time-btn" onclick="setKBsSpeed(31250)">31,250 KB/s (250 Mbps)</button>
                <button type="button" class="quick-time-btn" onclick="setKBsSpeed(62500)">62,500 KB/s (500 Mbps)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Kilobytes per second (KB/s) to Megabits per second (Mbps) Table
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick look-up table showing KB/s converted into ISP bandwidth in Mbps and download durations:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Download Rate (KB/s)</th>
                        <th>ISP Speed (Mbps)</th>
                        <th>Rate in MB/s</th>
                        <th>1 GB Download Time</th>
                        <th>Connection Scenario</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>125 KB/s</td><td>1.00 Mbps</td><td>0.125 MB/s</td><td>2.2 hours</td><td>Basic 2G/EDGE / Low DSL</td></tr>
                    <tr><td>250 KB/s</td><td>2.00 Mbps</td><td>0.250 MB/s</td><td>1.1 hours</td><td>Standard 3G Mobile</td></tr>
                    <tr><td>625 KB/s</td><td>5.00 Mbps</td><td>0.625 MB/s</td><td>26.7 minutes</td><td>Standard Definition Streaming</td></tr>
                    <tr><td>1,250 KB/s</td><td>10.00 Mbps</td><td>1.250 MB/s</td><td>13.3 minutes</td><td>Entry-level ADSL</td></tr>
                    <tr><td>3,125 KB/s</td><td>25.00 Mbps</td><td>3.125 MB/s</td><td>5.3 minutes</td><td>4K UHD Video Streaming tier</td></tr>
                    <tr><td>6,250 KB/s</td><td>50.00 Mbps</td><td>6.250 MB/s</td><td>2.7 minutes</td><td>4G LTE / Entry Fiber</td></tr>
                    <tr><td>12,500 KB/s</td><td>100.00 Mbps</td><td>12.500 MB/s</td><td>1.3 minutes</td><td>Standard 100M Fiber plan</td></tr>
                    <tr><td>25,000 KB/s</td><td>200.00 Mbps</td><td>25.000 MB/s</td><td>40.0 seconds</td><td>High-Speed Cable / 5G Mobile</td></tr>
                    <tr><td>62,500 KB/s</td><td>500.00 Mbps</td><td>62.500 MB/s</td><td>16.0 seconds</td><td>Ultra-Fast Fiber connection</td></tr>
                    <tr><td>125,000 KB/s</td><td>1,000.00 Mbps (1 Gbps)</td><td>125.000 MB/s</td><td>8.0 seconds</td><td>Gigabit Fiber Connection</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'kbsToMbps';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabKbsToMbps').classList.toggle('active', dir === 'kbsToMbps');
    document.getElementById('tabMbpsToKbs').classList.toggle('active', dir === 'mbpsToKbs');

    if (dir === 'kbsToMbps') {
        document.getElementById('inputLabelText').innerText = 'Download Rate (KB/s / Kilobytes per sec)';
        document.getElementById('outputLabelText').innerText = 'Internet Bandwidth (Mbps)';
        document.getElementById('mainInputVal').value = 12500;
    } else {
        document.getElementById('inputLabelText').innerText = 'Internet Bandwidth (Mbps)';
        document.getElementById('outputLabelText').innerText = 'Download Rate (KB/s / Kilobytes per sec)';
        document.getElementById('mainInputVal').value = 100;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'kbsToMbps' ? 'mbpsToKbs' : 'kbsToMbps');
}

function formatDuration(seconds) {
    if (seconds < 60) return seconds.toFixed(1) + ' sec';
    if (seconds < 3600) return (seconds / 60).toFixed(1) + ' min';
    return (seconds / 3600).toFixed(1) + ' hrs';
}

function calculate() {
    const val = parseFloat(document.getElementById('mainInputVal').value) || 0;

    let kbs = 0;
    let mbps = 0;
    let mbs = 0;

    if (currentDir === 'kbsToMbps') {
        kbs = val;
        mbps = (val * 8) / 1000;
        mbs = val / 1000;

        const kbps = val * 8;

        const roundedMbps = (Math.round(mbps * 1000) / 1000);
        const roundedMbs = (Math.round(mbs * 1000) / 1000);

        document.getElementById('mainOutputVal').value = roundedMbps.toLocaleString() + ' Mbps';
        document.getElementById('res1Label').innerText = 'Internet Speed (Mbps)';
        document.getElementById('resMbpsVal').innerText = roundedMbps.toLocaleString() + ' Mbps';
        
        document.getElementById('res2Label').innerText = 'Download in MB/s';
        document.getElementById('resMbsVal').innerText = roundedMbs.toLocaleString() + ' MB/s';
        
        document.getElementById('res3Label').innerText = 'Bandwidth (Kbps)';
        document.getElementById('resKbpsVal').innerText = Math.round(kbps).toLocaleString() + ' Kbps';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>(${val.toLocaleString()} KB/s &times; 8) &divide; 1,000 = ${roundedMbps.toLocaleString()} Mbps</strong>`;
    } else {
        mbps = val;
        kbs = (val * 1000) / 8;
        mbs = val / 8;

        const kbps = val * 1000;

        const roundedKbs = (Math.round(kbs * 100) / 100);
        const roundedMbs = (Math.round(mbs * 1000) / 1000);

        document.getElementById('mainOutputVal').value = roundedKbs.toLocaleString() + ' KB/s';
        document.getElementById('res1Label').innerText = 'Download Rate (KB/s)';
        document.getElementById('resMbpsVal').innerText = roundedKbs.toLocaleString() + ' KB/s';
        
        document.getElementById('res2Label').innerText = 'Download in MB/s';
        document.getElementById('resMbsVal').innerText = roundedMbs.toLocaleString() + ' MB/s';
        
        document.getElementById('res3Label').innerText = 'Bandwidth (Kbps)';
        document.getElementById('resKbpsVal').innerText = Math.round(kbps).toLocaleString() + ' Kbps';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>(${val.toLocaleString()} Mbps &times; 1,000) &divide; 8 = ${roundedKbs.toLocaleString()} KB/s</strong>`;
    }

    // Update estimated download times
    if (mbs > 0) {
        document.getElementById('dlSong').innerText = formatDuration(10 / mbs);
        document.getElementById('dlMovie').innerText = formatDuration(2500 / mbs);
        document.getElementById('dl4k').innerText = formatDuration(15000 / mbs);
        document.getElementById('dlGame').innerText = formatDuration(70000 / mbs);
    } else {
        document.getElementById('dlSong').innerText = '--';
        document.getElementById('dlMovie').innerText = '--';
        document.getElementById('dl4k').innerText = '--';
        document.getElementById('dlGame').innerText = '--';
    }
}

function setKBsSpeed(k) {
    setDirection('kbsToMbps');
    document.getElementById('mainInputVal').value = k;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
