@extends('layouts.app', [
    'title' => 'Gbps to GB/s Converter - High Speed & Network Bandwidth Calculator',
    'meta_description' => 'Instantly convert Gigabits per second (Gbps) to Gigabytes per second (GB/s), MB/s, and Mbps. Calculate real-world datacenter, fiber, and PCIe transfer speeds.',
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

/* Large Volume Transfer Estimator */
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
        <span class="pill">Gbps to GB/s Converter</span>
    </nav>

    <h1>Gbps to GB/s Converter</h1>
    <p class="tool-intro">
        Convert Gigabits per second (Gbps) to Gigabytes per second (GB/s), Megabytes per second (MB/s), and calculate high-speed data migration times.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabGbpsToGbs" onclick="setDirection('gbpsToGbs')">
                <i class="fas fa-arrow-right"></i> Gbps to GB/s
            </button>
            <button class="tool-tab-btn" id="tabGbsToGbps" onclick="setDirection('gbsToGbps')">
                <i class="fas fa-arrow-left"></i> GB/s to Gbps
            </button>
        </div>

        <div class="tool-converter-body">
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Bandwidth / Link Rate (Gbps)</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="10" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Throughput (GB/s)</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="1.25 GB/s" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Throughput (GB/s)</div>
                    <div class="r-val" id="resGbsVal">1.25 GB/s</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Throughput in MB/s</div>
                    <div class="r-val" id="resMbsVal">1,250 MB/s</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Bandwidth (Mbps)</div>
                    <div class="r-val" id="resMbpsVal">10,000 Mbps</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>10 Gbps &divide; 8 = 1.25 GB/s</strong></span>
            </div>

            <!-- Large Volume Migration Estimator -->
            <div class="download-estimator-box">
                <div style="font-size: 13.5px; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 6px;">
                    <i class="fas fa-server" style="color: var(--tool-blue);"></i> Data Migration Duration at this link rate:
                </div>
                <div class="dl-grid">
                    <div class="dl-item">
                        <div class="dl-name">100 GB Image Archive</div>
                        <div class="dl-time" id="dl100gb">1.3 min</div>
                    </div>
                    <div class="dl-item">
                        <div class="dl-name">500 GB Full Backup</div>
                        <div class="dl-time" id="dl500gb">6.7 min</div>
                    </div>
                    <div class="dl-item">
                        <div class="dl-name">1 TB SSD Image</div>
                        <div class="dl-time" id="dl1tb">13.3 min</div>
                    </div>
                    <div class="dl-item">
                        <div class="dl-name">10 TB NAS Volume</div>
                        <div class="dl-time" id="dl10tb">2.2 hrs</div>
                    </div>
                </div>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Hardware & Bus Standards:</span>
                <button type="button" class="quick-time-btn" onclick="setGbps(1)">1 Gbps (125 MB/s - Standard Ethernet)</button>
                <button type="button" class="quick-time-btn" onclick="setGbps(2.5)">2.5 Gbps (312.5 MB/s - 2.5GbE)</button>
                <button type="button" class="quick-time-btn" onclick="setGbps(5)">5 Gbps (625 MB/s - USB 3.0)</button>
                <button type="button" class="quick-time-btn" onclick="setGbps(10)">10 Gbps (1.25 GB/s - 10GbE / USB 3.2)</button>
                <button type="button" class="quick-time-btn" onclick="setGbps(20)">20 Gbps (2.5 GB/s - USB4 / TB3)</button>
                <button type="button" class="quick-time-btn" onclick="setGbps(40)">40 Gbps (5 GB/s - Thunderbolt 4 / PCIe 4x4)</button>
                <button type="button" class="quick-time-btn" onclick="setGbps(100)">100 Gbps (12.5 GB/s - Datacenter QSFP)</button>
                <button type="button" class="quick-time-btn" onclick="setGbps(400)">400 Gbps (50 GB/s - Hyperscale Optical)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> High-Speed Network & Bus Interface Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Overview of high-speed networking standards and hardware interface bandwidths:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Bandwidth (Gbps)</th>
                        <th>Throughput (GB/s)</th>
                        <th>Throughput in MB/s</th>
                        <th>1 TB Transfer Time</th>
                        <th>Typical Hardware / Protocol</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>1 Gbps</td><td>0.125 GB/s</td><td>125 MB/s</td><td>2.2 hours</td><td>Gigabit Ethernet (Cat 5e/6)</td></tr>
                    <tr><td>2.5 Gbps</td><td>0.3125 GB/s</td><td>312.5 MB/s</td><td>53.3 minutes</td><td>2.5G Multi-Gigabit LAN (Cat 6)</td></tr>
                    <tr><td>5 Gbps</td><td>0.625 GB/s</td><td>625 MB/s</td><td>26.7 minutes</td><td>USB 3.0 / USB 3.2 Gen 1</td></tr>
                    <tr><td>10 Gbps</td><td>1.250 GB/s</td><td>1,250 MB/s</td><td>13.3 minutes</td><td>10GBASE-T Ethernet / USB 3.2 Gen 2</td></tr>
                    <tr><td>20 Gbps</td><td>2.500 GB/s</td><td>2,500 MB/s</td><td>6.7 minutes</td><td>USB 3.2 Gen 2x2 / Thunderbolt 2</td></tr>
                    <tr><td>32 Gbps</td><td>4.000 GB/s</td><td>4,000 MB/s</td><td>4.2 minutes</td><td>PCIe 3.0 x4 (NVMe M.2 SSD)</td></tr>
                    <tr><td>40 Gbps</td><td>5.000 GB/s</td><td>5,000 MB/s</td><td>3.3 minutes</td><td>Thunderbolt 3 & 4 / USB4 / InfiniBand QDR</td></tr>
                    <tr><td>64 Gbps</td><td>8.000 GB/s</td><td>8,000 MB/s</td><td>2.1 minutes</td><td>PCIe 4.0 x4 (Gen4 NVMe SSD)</td></tr>
                    <tr><td>100 Gbps</td><td>12.500 GB/s</td><td>12,500 MB/s</td><td>1.3 minutes</td><td>100GbE QSFP28 Enterprise Switch</td></tr>
                    <tr><td>128 Gbps</td><td>16.000 GB/s</td><td>16,000 MB/s</td><td>1.0 minute</td><td>PCIe 5.0 x4 (Gen5 NVMe SSD)</td></tr>
                    <tr><td>400 Gbps</td><td>50.000 GB/s</td><td>50,000 MB/s</td><td>20.0 seconds</td><td>400GbE QSFP-DD Cloud Interconnect</td></tr>
                    <tr><td>800 Gbps</td><td>100.000 GB/s</td><td>100,000 MB/s</td><td>10.0 seconds</td><td>800G AI Supercluster Backbone (Infiniband NDR)</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'gbpsToGbs';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabGbpsToGbs').classList.toggle('active', dir === 'gbpsToGbs');
    document.getElementById('tabGbsToGbps').classList.toggle('active', dir === 'gbsToGbps');

    if (dir === 'gbpsToGbs') {
        document.getElementById('inputLabelText').innerText = 'Bandwidth / Link Rate (Gbps)';
        document.getElementById('outputLabelText').innerText = 'Throughput (GB/s)';
        document.getElementById('mainInputVal').value = 10;
    } else {
        document.getElementById('inputLabelText').innerText = 'Throughput (GB/s)';
        document.getElementById('outputLabelText').innerText = 'Bandwidth / Link Rate (Gbps)';
        document.getElementById('mainInputVal').value = 1.25;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'gbpsToGbs' ? 'gbsToGbps' : 'gbpsToGbs');
}

function formatDuration(seconds) {
    if (seconds < 60) return seconds.toFixed(1) + ' sec';
    if (seconds < 3600) return (seconds / 60).toFixed(1) + ' min';
    return (seconds / 3600).toFixed(1) + ' hrs';
}

function calculate() {
    const val = parseFloat(document.getElementById('mainInputVal').value) || 0;

    let gbs = 0;
    let gbps = 0;

    if (currentDir === 'gbpsToGbs') {
        gbps = val;
        gbs = val / 8;

        const mbs = gbs * 1000;
        const mbps = gbps * 1000;

        const roundedGbs = (Math.round(gbs * 1000) / 1000);

        document.getElementById('mainOutputVal').value = roundedGbs.toLocaleString() + ' GB/s';
        document.getElementById('res1Label').innerText = 'Throughput (GB/s)';
        document.getElementById('resGbsVal').innerText = roundedGbs.toLocaleString() + ' GB/s';
        
        document.getElementById('res2Label').innerText = 'Throughput in MB/s';
        document.getElementById('resMbsVal').innerText = Math.round(mbs).toLocaleString() + ' MB/s';
        
        document.getElementById('res3Label').innerText = 'Bandwidth (Mbps)';
        document.getElementById('resMbpsVal').innerText = Math.round(mbps).toLocaleString() + ' Mbps';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val.toLocaleString()} Gbps &divide; 8 = ${roundedGbs.toLocaleString()} GB/s</strong>`;
    } else {
        gbs = val;
        gbps = val * 8;

        const mbs = gbs * 1000;
        const mbps = gbps * 1000;

        const roundedGbps = (Math.round(gbps * 1000) / 1000);

        document.getElementById('mainOutputVal').value = roundedGbps.toLocaleString() + ' Gbps';
        document.getElementById('res1Label').innerText = 'Bandwidth (Gbps)';
        document.getElementById('resGbsVal').innerText = roundedGbps.toLocaleString() + ' Gbps';
        
        document.getElementById('res2Label').innerText = 'Throughput in MB/s';
        document.getElementById('resMbsVal').innerText = Math.round(mbs).toLocaleString() + ' MB/s';
        
        document.getElementById('res3Label').innerText = 'Bandwidth (Mbps)';
        document.getElementById('resMbpsVal').innerText = Math.round(mbps).toLocaleString() + ' Mbps';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val.toLocaleString()} GB/s &times; 8 = ${roundedGbps.toLocaleString()} Gbps</strong>`;
    }

    // Update large migration times (GB based)
    if (gbs > 0) {
        document.getElementById('dl100gb').innerText = formatDuration(100 / gbs);
        document.getElementById('dl500gb').innerText = formatDuration(500 / gbs);
        document.getElementById('dl1tb').innerText = formatDuration(1000 / gbs);
        document.getElementById('dl10tb').innerText = formatDuration(10000 / gbs);
    } else {
        document.getElementById('dl100gb').innerText = '--';
        document.getElementById('dl500gb').innerText = '--';
        document.getElementById('dl1tb').innerText = '--';
        document.getElementById('dl10tb').innerText = '--';
    }
}

function setGbps(g) {
    setDirection('gbpsToGbs');
    document.getElementById('mainInputVal').value = g;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
