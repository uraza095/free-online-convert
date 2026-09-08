@extends('layouts.app', [
    'title' => 'MB/s to Mbps Converter - Download Rate to Internet Speed',
    'meta_description' => 'Instantly convert Megabytes per second (MB/s) to Megabits per second (Mbps), Gbps, and KB/s. Estimate real download times for games, movies, and large files.',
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
        <span class="pill">MB/s to Mbps Converter</span>
    </nav>

    <h1>MB/s to Mbps Converter</h1>
    <p class="tool-intro">
        Convert Megabytes per second (MB/s — Actual Download Speed) to Megabits per second (Mbps — ISP Internet Plan), Gbps, and calculate real file download durations.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabMbsToMbps" onclick="setDirection('mbsToMbps')">
                <i class="fas fa-arrow-right"></i> MB/s to Mbps
            </button>
            <button class="tool-tab-btn" id="tabMbpsToMbs" onclick="setDirection('mbpsToMbs')">
                <i class="fas fa-arrow-left"></i> Mbps to MB/s
            </button>
        </div>

        <div class="tool-converter-body">
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Download Rate (MB/s / Megabytes per sec)</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="12.5" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Internet Speed (Mbps / Megabits per sec)</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="100 Mbps" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Internet Bandwidth</div>
                    <div class="r-val" id="resMbpsVal">100 Mbps</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Gigabits per sec (Gbps)</div>
                    <div class="r-val" id="resGbpsVal">0.10 Gbps</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Kilobytes per sec (KB/s)</div>
                    <div class="r-val" id="resKbsVal">12,500 KB/s</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>12.5 MB/s &times; 8 = 100 Mbps</strong></span>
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
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Common Download Speeds:</span>
                <button type="button" class="quick-time-btn" onclick="setMBSpeed(1.25)">1.25 MB/s (10 Mbps DSL)</button>
                <button type="button" class="quick-time-btn" onclick="setMBSpeed(3.125)">3.125 MB/s (25 Mbps)</button>
                <button type="button" class="quick-time-btn" onclick="setMBSpeed(6.25)">6.25 MB/s (50 Mbps)</button>
                <button type="button" class="quick-time-btn" onclick="setMBSpeed(12.5)">12.5 MB/s (100 Mbps Fiber)</button>
                <button type="button" class="quick-time-btn" onclick="setMBSpeed(31.25)">31.25 MB/s (250 Mbps)</button>
                <button type="button" class="quick-time-btn" onclick="setMBSpeed(62.5)">62.5 MB/s (500 Mbps)</button>
                <button type="button" class="quick-time-btn" onclick="setMBSpeed(125)">125 MB/s (1 Gbps Fiber)</button>
                <button type="button" class="quick-time-btn" onclick="setMBSpeed(312.5)">312.5 MB/s (2.5 Gbps)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Download Speed (MB/s) to Internet Plan (Mbps) Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick look-up table showing MB/s converted into required ISP bandwidth and file durations:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Download Rate (MB/s)</th>
                        <th>Required ISP Speed (Mbps)</th>
                        <th>Rate in KB/s</th>
                        <th>50 GB Game Download Time</th>
                        <th>Connection Scenario</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>1.25 MB/s</td><td>10 Mbps</td><td>1,250 KB/s</td><td>11.1 hours</td><td>Entry-level DSL / 3G Mobile</td></tr>
                    <tr><td>3.13 MB/s</td><td>25 Mbps</td><td>3,125 KB/s</td><td>4.4 hours</td><td>Basic Broadband / 4K UHD streaming</td></tr>
                    <tr><td>6.25 MB/s</td><td>50 Mbps</td><td>6,250 KB/s</td><td>2.2 hours</td><td>Standard Home Broadband / 4G LTE</td></tr>
                    <tr><td>12.50 MB/s</td><td>100 Mbps</td><td>12,500 KB/s</td><td>1.1 hours</td><td>Fast Fiber / Standard Family Plan</td></tr>
                    <tr><td>25.00 MB/s</td><td>200 Mbps</td><td>25,000 KB/s</td><td>33.3 minutes</td><td>High-Speed Cable / 5G Mobile</td></tr>
                    <tr><td>62.50 MB/s</td><td>500 Mbps</td><td>62,500 KB/s</td><td>13.3 minutes</td><td>Ultra-Fast Fiber connection</td></tr>
                    <tr><td>125.00 MB/s</td><td>1,000 Mbps (1 Gbps)</td><td>125,000 KB/s</td><td>6.7 minutes</td><td>Gigabit Fiber Connection</td></tr>
                    <tr><td>312.50 MB/s</td><td>2,500 Mbps (2.5 Gbps)</td><td>312,500 KB/s</td><td>2.7 minutes</td><td>Multi-Gigabit Enthusiast Fiber</td></tr>
                    <tr><td>1,250.00 MB/s</td><td>10,000 Mbps (10 Gbps)</td><td>1,250,000 KB/s</td><td>40.0 seconds</td><td>10G Enterprise Symmetric Line</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'mbsToMbps';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabMbsToMbps').classList.toggle('active', dir === 'mbsToMbps');
    document.getElementById('tabMbpsToMbs').classList.toggle('active', dir === 'mbpsToMbs');

    if (dir === 'mbsToMbps') {
        document.getElementById('inputLabelText').innerText = 'Download Rate (MB/s / Megabytes per sec)';
        document.getElementById('outputLabelText').innerText = 'Internet Speed (Mbps / Megabits per sec)';
        document.getElementById('mainInputVal').value = 12.5;
    } else {
        document.getElementById('inputLabelText').innerText = 'Internet Speed (Mbps / Megabits per sec)';
        document.getElementById('outputLabelText').innerText = 'Download Rate (MB/s / Megabytes per sec)';
        document.getElementById('mainInputVal').value = 100;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'mbsToMbps' ? 'mbpsToMbs' : 'mbsToMbps');
}

function formatDuration(seconds) {
    if (seconds < 60) return seconds.toFixed(1) + ' sec';
    if (seconds < 3600) return (seconds / 60).toFixed(1) + ' min';
    return (seconds / 3600).toFixed(1) + ' hrs';
}

function calculate() {
    const val = parseFloat(document.getElementById('mainInputVal').value) || 0;

    let mbs = 0;
    let mbps = 0;

    if (currentDir === 'mbsToMbps') {
        mbs = val;
        mbps = val * 8;

        const gbps = mbps / 1000;
        const kbs = mbs * 1000;

        const roundedMbps = (Math.round(mbps * 1000) / 1000);
        const roundedGbps = (Math.round(gbps * 1000) / 1000);

        document.getElementById('mainOutputVal').value = roundedMbps.toLocaleString() + ' Mbps';
        document.getElementById('res1Label').innerText = 'Internet Bandwidth';
        document.getElementById('resMbpsVal').innerText = roundedMbps.toLocaleString() + ' Mbps';
        
        document.getElementById('res2Label').innerText = 'Gigabits per sec (Gbps)';
        document.getElementById('resGbpsVal').innerText = roundedGbps.toLocaleString() + ' Gbps';
        
        document.getElementById('res3Label').innerText = 'Kilobytes per sec (KB/s)';
        document.getElementById('resKbsVal').innerText = Math.round(kbs).toLocaleString() + ' KB/s';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val.toLocaleString()} MB/s &times; 8 = ${roundedMbps.toLocaleString()} Mbps</strong>`;
    } else {
        mbps = val;
        mbs = val / 8;

        const gbps = val / 1000;
        const kbs = mbs * 1000;

        const roundedMbs = (Math.round(mbs * 1000) / 1000);
        const roundedGbps = (Math.round(gbps * 1000) / 1000);

        document.getElementById('mainOutputVal').value = roundedMbs.toLocaleString() + ' MB/s';
        document.getElementById('res1Label').innerText = 'Actual Download Rate';
        document.getElementById('resMbpsVal').innerText = roundedMbs.toLocaleString() + ' MB/s';
        
        document.getElementById('res2Label').innerText = 'Gigabits per sec (Gbps)';
        document.getElementById('resGbpsVal').innerText = roundedGbps.toLocaleString() + ' Gbps';
        
        document.getElementById('res3Label').innerText = 'Kilobytes per sec (KB/s)';
        document.getElementById('resKbsVal').innerText = Math.round(kbs).toLocaleString() + ' KB/s';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val.toLocaleString()} Mbps &divide; 8 = ${roundedMbs.toLocaleString()} MB/s</strong>`;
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

function setMBSpeed(s) {
    setDirection('mbsToMbps');
    document.getElementById('mainInputVal').value = s;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
