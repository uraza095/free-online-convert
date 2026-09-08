@extends('layouts.app', ['title' => 'Data Transfer Rate Converter - Convert Mbps, MB/s, Gbps, KB/s, TB/s & Network Speeds', 'platforms' => $platforms])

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

.tool-steps-list {
    margin: 0 0 28px 0;
    padding-left: 20px;
    color: #475569;
    font-size: 14px;
    line-height: 1.6;
}

.tool-steps-list li {
    margin-bottom: 6px;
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

.tool-tab-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 10px 14px;
    background: transparent;
    border: 0;
    border-top-left-radius: 8px;
    border-top-right-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    color: var(--tool-text-muted);
    text-decoration: none;
    cursor: pointer;
    white-space: nowrap;
    transition: all 0.15s ease;
}

.tool-tab-link:hover {
    color: var(--tool-blue);
    background: rgba(255, 255, 255, 0.5);
}

.tool-tab-link.active {
    background: #ffffff;
    color: var(--tool-blue);
    box-shadow: 0 -2px 6px rgba(0,0,0,0.02);
}

.tool-converter-body {
    padding: 28px 24px;
}

.unit-grid-layout {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
    margin-bottom: 24px;
}

.unit-box {
    background: var(--tool-bg-light);
    border: 1px solid var(--tool-border);
    border-radius: 12px;
    padding: 20px;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.unit-box-label {
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--tool-text-muted);
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.unit-input-field {
    width: 100%;
    box-sizing: border-box;
    padding: 14px 16px;
    font-size: 20px;
    font-weight: 700;
    color: var(--tool-text-dark);
    background: #ffffff;
    border: 1px solid var(--tool-border);
    border-radius: 10px;
    outline: none;
    transition: all 0.15s ease;
}

.unit-input-field:focus {
    border-color: var(--tool-blue);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
}

.unit-select-field {
    width: 100%;
    box-sizing: border-box;
    padding: 12px 14px;
    font-size: 14px;
    font-weight: 600;
    color: var(--tool-text-dark);
    background: #ffffff;
    border: 1px solid var(--tool-border);
    border-radius: 10px;
    outline: none;
    cursor: pointer;
}

.unit-select-field:focus {
    border-color: var(--tool-blue);
}

.unit-swap-row {
    display: flex;
    align-items: center;
    justify-content: center;
    margin: -10px 0 14px;
}

.unit-swap-btn {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #ffffff;
    border: 1px solid var(--tool-border);
    color: var(--tool-blue);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    cursor: pointer;
    transition: all 0.2s ease;
    box-shadow: 0 4px 12px rgba(0,0,0,0.06);
}

.unit-swap-btn:hover {
    background: var(--tool-blue);
    color: #ffffff;
    transform: rotate(180deg);
}

.unit-quick-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 8px;
}

.unit-chip {
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    background: #ffffff;
    border: 1px solid var(--tool-border);
    color: var(--tool-text-dark);
    cursor: pointer;
    transition: all 0.15s ease;
}

.unit-chip:hover {
    border-color: var(--tool-blue);
    color: var(--tool-blue);
}

.unit-result-summary {
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    border-radius: 12px;
    padding: 16px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
}

.unit-result-text {
    font-size: 18px;
    font-weight: 700;
    color: #1e3a8a;
}

.unit-formula-text {
    font-size: 12.5px;
    color: #3b82f6;
    margin-top: 2px;
}

.unit-all-conversions {
    margin-top: 24px;
    background: #ffffff;
    border: 1px solid var(--tool-border);
    border-radius: 12px;
    padding: 18px;
}

.unit-all-title {
    font-size: 13.5px;
    font-weight: 700;
    color: var(--tool-text-dark);
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.unit-all-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 10px;
}

.unit-all-card {
    background: var(--tool-bg-light);
    border: 1px solid var(--tool-border);
    border-radius: 8px;
    padding: 10px 12px;
    font-size: 13px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.unit-all-val {
    font-weight: 700;
    color: var(--tool-blue);
}

.tool-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 16px;
    padding-top: 16px;
    border-top: 1px solid var(--tool-border);
}

.tool-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    border: 0;
    transition: all 0.15s ease;
}

.tool-btn-copy {
    background: var(--tool-blue);
    color: #ffffff;
}

.tool-btn-copy:hover {
    background: var(--tool-blue-hover);
}

.tool-btn-clear {
    background: #f1f5f9;
    color: #475569;
}

.tool-btn-clear:hover {
    background: #e2e8f0;
    color: #0f172a;
}

/* Article / Educational Section */
.tool-article {
    border-top: 1px solid var(--tool-border);
    padding-top: 36px;
    line-height: 1.7;
    color: #334155;
}

.tool-article h2 {
    font-family: 'Outfit', sans-serif;
    font-size: 24px;
    font-weight: 700;
    color: var(--tool-text-dark);
    margin: 32px 0 14px 0;
}

.tool-article h3 {
    font-size: 18px;
    font-weight: 700;
    color: var(--tool-text-dark);
    margin: 24px 0 10px 0;
}

.tool-article p {
    margin-bottom: 16px;
}

.tool-callout {
    border-radius: 10px;
    padding: 16px 20px;
    margin: 20px 0;
    font-size: 14px;
}

.tool-callout-blue {
    background: #eff6ff;
    border-left: 4px solid var(--tool-blue);
    color: #1e40af;
}

.unit-table {
    width: 100%;
    border-collapse: collapse;
    margin: 20px 0;
    font-size: 13.5px;
}

.unit-table th, .unit-table td {
    padding: 12px 14px;
    border: 1px solid var(--tool-border);
    text-align: left;
}

.unit-table th {
    background: #f8fafc;
    font-weight: 700;
    color: var(--tool-text-dark);
}

@media (max-width: 640px) {
    .unit-grid-layout { grid-template-columns: 1fr; }
    .tool-page h1 { font-size: 26px; }
}
</style>

<div class="tool-page">
    <h1>Data Transfer Rate Converter</h1>

    <p class="tool-intro">
        Convert broadband internet speeds, network bandwidth, and file download transfer rates between <strong>Megabits per second (Mbps), Megabytes per second (MB/s), Gigabits per second (Gbps), Gigabit Ethernet, and Kilobits per second (kbps)</strong>.
    </p>

    <ul class="tool-steps-list">
        <li>Enter any internet bandwidth or download speed in either box — rates convert in real-time.</li>
        <li>Clearly differentiates between network transmission bits (b/s, Mbps, Gbps) and file download bytes (B/s, MB/s, GB/s).</li>
        <li>Click <strong>Copy Result</strong> to copy formatted conversions to clipboard.</li>
    </ul>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <a href="/data-transfer-rate-converter" class="tool-tab-link active"><i class="fas fa-network-wired"></i> Transfer Rate Converter</a>
            <a href="/data-storage-converter" class="tool-tab-link"><i class="fas fa-hard-drive"></i> Data Storage Converter</a>
            <a href="/unit-converter" class="tool-tab-link"><i class="fas fa-cubes"></i> Unit Converter</a>
        </div>

        <div class="tool-converter-body">
            <!-- Result Summary Card -->
            <div class="unit-result-summary">
                <div>
                    <div class="unit-result-text" id="summaryFormula">100 Mbps (Megabits) = 12.5 MB/s (Megabytes)</div>
                    <div class="unit-formula-text" id="summarySub">ISP network speed to actual browser/game download rate</div>
                </div>
                <button type="button" class="tool-btn tool-btn-copy" id="copyResultBtn">
                    <i class="fas fa-copy"></i> Copy Result
                </button>
            </div>

            <!-- Two-Way Input Grid -->
            <div class="unit-grid-layout">
                <!-- From Unit Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>From Transfer Rate</span>
                        <span id="fromUnitCode">Mbps</span>
                    </div>
                    <input type="number" id="fromValue" class="unit-input-field" value="100" step="any" placeholder="0">
                    <select id="fromUnitSelect" class="unit-select-field">
                        <option value="bps">Bits per second (bps)</option>
                        <option value="kbps">Kilobits per second (kbps / Kbps)</option>
                        <option value="mbps" selected>Megabits per second (Mbps)</option>
                        <option value="gbps">Gigabits per second (Gbps)</option>
                        <option value="tbps">Terabits per second (Tbps)</option>
                        <option value="B_s">Bytes per second (B/s)</option>
                        <option value="KB_s">Kilobytes per second (KB/s)</option>
                        <option value="MB_s">Megabytes per second (MB/s)</option>
                        <option value="GB_s">Gigabytes per second (GB/s)</option>
                        <option value="TB_s">Terabytes per second (TB/s)</option>
                        <option value="Kibps">Kibibits per second (Kibit/s)</option>
                        <option value="Mibps">Mebibits per second (Mibit/s)</option>
                        <option value="Gibps">Gibibits per second (Gibit/s)</option>
                        <option value="MiB_s">Mebibytes per second (MiB/s)</option>
                        <option value="GiB_s">Gibibytes per second (GiB/s)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setQuickVal(100)">100 Mbps (Standard Broadband)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(300)">300 Mbps (Fast Cable)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(1000)">1,000 Mbps (1 Gbps Fiber)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(5000)">5,000 Mbps (5G / 5G Fiber)</button>
                    </div>
                </div>

                <!-- To Unit Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>To Transfer Rate</span>
                        <span id="toUnitCode">MB/s</span>
                    </div>
                    <input type="number" id="toValue" class="unit-input-field" value="12.5" step="any" placeholder="0">
                    <select id="toUnitSelect" class="unit-select-field">
                        <option value="bps">Bits per second (bps)</option>
                        <option value="kbps">Kilobits per second (kbps / Kbps)</option>
                        <option value="mbps">Megabits per second (Mbps)</option>
                        <option value="gbps">Gigabits per second (Gbps)</option>
                        <option value="tbps">Terabits per second (Tbps)</option>
                        <option value="B_s">Bytes per second (B/s)</option>
                        <option value="KB_s">Kilobytes per second (KB/s)</option>
                        <option value="MB_s" selected>Megabytes per second (MB/s)</option>
                        <option value="GB_s">Gigabytes per second (GB/s)</option>
                        <option value="TB_s">Terabytes per second (TB/s)</option>
                        <option value="Kibps">Kibibits per second (Kibit/s)</option>
                        <option value="Mibps">Mebibits per second (Mibit/s)</option>
                        <option value="Gibps">Gibibits per second (Gibit/s)</option>
                        <option value="MiB_s">Mebibytes per second (MiB/s)</option>
                        <option value="GiB_s">Gibibytes per second (GiB/s)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setQuickVal(12.5, true, 'MB_s')">12.5 MB/s (100 Mbps)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(125, true, 'MB_s')">125 MB/s (1 Gbps)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(1, true, 'gbps')">1 Gbps (Ethernet)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(10, true, 'gbps')">10 Gbps (10GbE)</button>
                    </div>
                </div>
            </div>

            <!-- Swap Button -->
            <div class="unit-swap-row">
                <button type="button" class="unit-swap-btn" id="swapUnitsBtn" title="Swap Units">
                    <i class="fas fa-exchange-alt"></i>
                </button>
            </div>

            <!-- Instant Multi-Unit Overview -->
            <div class="unit-all-conversions">
                <div class="unit-all-title">
                    <i class="fas fa-tower-broadcast" style="color: var(--tool-blue);"></i> Equivalent Transfer Rates Across Networks:
                </div>
                <div class="unit-all-grid" id="multiUnitGrid">
                    <!-- Populated dynamically via JS -->
                </div>
            </div>

            <!-- Bottom Actions -->
            <div class="tool-toolbar">
                <div style="font-size: 12.5px; color: #64748b;">
                    <i class="fas fa-shield-halved" style="color: #10b981;"></i> 100% Client-side Calculation
                </div>
                <button type="button" class="tool-btn tool-btn-clear" id="resetInputsBtn">
                    <i class="fas fa-rotate-left"></i> Reset
                </button>
            </div>
        </div>
    </div>

    <!-- Educational Guide -->
    <div class="tool-article">
        <h2>Bits vs Bytes in Internet & Download Speeds</h2>
        <p>
            The most common source of confusion in network bandwidth is the difference between <strong>bits (lower-case 'b')</strong> and <strong>bytes (upper-case 'B')</strong>. Because there are exactly <strong>8 bits in 1 byte</strong>:
        </p>

        <div class="tool-callout tool-callout-blue">
            <strong>The 8-to-1 Rule:</strong>
            $$\text{Download Speed (MB/s)} = \frac{\text{Internet Speed (Mbps)}}{8}$$
            For example, a <strong>100 Mbps broadband connection</strong> yields a theoretical maximum download rate of <strong>12.5 MB/s</strong>.
        </div>

        <h2>Common Internet Connection Benchmarks</h2>
        <table class="unit-table">
            <thead>
                <tr>
                    <th>Connection Type</th>
                    <th>ISP Advertised Speed (Mbps/Gbps)</th>
                    <th>Max Download Speed (MB/s)</th>
                    <th>Time to Download 10 GB File</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>4G LTE Mobile</strong></td>
                    <td>25 Mbps</td>
                    <td>3.125 MB/s</td>
                    <td>~53 minutes</td>
                </tr>
                <tr>
                    <td><strong>Standard Home Broadband</strong></td>
                    <td>100 Mbps</td>
                    <td>12.5 MB/s</td>
                    <td>~13.3 minutes</td>
                </tr>
                <tr>
                    <td><strong>5G Ultra Wideband / Fast Cable</strong></td>
                    <td>300 Mbps</td>
                    <td>37.5 MB/s</td>
                    <td>~4.4 minutes</td>
                </tr>
                <tr>
                    <td><strong>Gigabit Fiber (1G)</strong></td>
                    <td>1,000 Mbps (1 Gbps)</td>
                    <td>125 MB/s</td>
                    <td>~80 seconds</td>
                </tr>
                <tr>
                    <td><strong>Multi-Gigabit Fiber (2.5G)</strong></td>
                    <td>2,500 Mbps (2.5 Gbps)</td>
                    <td>312.5 MB/s</td>
                    <td>~32 seconds</td>
                </tr>
                <tr>
                    <td><strong>Ultra-Fast Enterprise (10G)</strong></td>
                    <td>10,000 Mbps (10 Gbps)</td>
                    <td>1,250 MB/s (1.25 GB/s)</td>
                    <td>~8 seconds</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
// Base canonical unit: bits per second (bps)
const rateUnits = {
    bps: { name: 'Bits per second (bps)', toBps: 1 },
    kbps: { name: 'Kilobits / sec (kbps)', toBps: 1000 },
    mbps: { name: 'Megabits / sec (Mbps)', toBps: 1e6 },
    gbps: { name: 'Gigabits / sec (Gbps)', toBps: 1e9 },
    tbps: { name: 'Terabits / sec (Tbps)', toBps: 1e12 },
    B_s: { name: 'Bytes / sec (B/s)', toBps: 8 },
    KB_s: { name: 'Kilobytes / sec (KB/s)', toBps: 8000 },
    MB_s: { name: 'Megabytes / sec (MB/s)', toBps: 8e6 },
    GB_s: { name: 'Gigabytes / sec (GB/s)', toBps: 8e9 },
    TB_s: { name: 'Terabytes / sec (TB/s)', toBps: 8e12 },
    Kibps: { name: 'Kibibits / sec (Kibit/s)', toBps: 1024 },
    Mibps: { name: 'Mebibits / sec (Mibit/s)', toBps: 1048576 },
    Gibps: { name: 'Gibibits / sec (Gibit/s)', toBps: 1073741824 },
    MiB_s: { name: 'Mebibytes / sec (MiB/s)', toBps: 1048576 * 8 },
    GiB_s: { name: 'Gibibytes / sec (GiB/s)', toBps: 1073741824 * 8 }
};

document.addEventListener('DOMContentLoaded', function() {
    const fromSelect = document.getElementById('fromUnitSelect');
    const toSelect = document.getElementById('toUnitSelect');
    const fromVal = document.getElementById('fromValue');
    const toVal = document.getElementById('toValue');
    const fromCode = document.getElementById('fromUnitCode');
    const toCode = document.getElementById('toUnitCode');
    const summaryFormula = document.getElementById('summaryFormula');
    const multiGrid = document.getElementById('multiUnitGrid');
    const swapBtn = document.getElementById('swapUnitsBtn');
    const resetBtn = document.getElementById('resetInputsBtn');
    const copyBtn = document.getElementById('copyResultBtn');

    function formatNumber(num) {
        if (isNaN(num)) return '0';
        if (num === 0) return '0';
        if (Math.abs(num) < 0.0001) {
            return num.toExponential(4);
        }
        return parseFloat(num.toFixed(4)).toString();
    }

    function calcFromTo() {
        const val = parseFloat(fromVal.value);
        const fromU = fromSelect.value;
        const toU = toSelect.value;

        fromCode.textContent = fromSelect.options[fromSelect.selectedIndex].text.split(' (')[1]?.replace(')', '') || fromU;
        toCode.textContent = toSelect.options[toSelect.selectedIndex].text.split(' (')[1]?.replace(')', '') || toU;

        if (isNaN(val)) {
            toVal.value = '';
            summaryFormula.textContent = `0 ${rateUnits[fromU].name} = 0 ${rateUnits[toU].name}`;
            updateMultiGrid(0, fromU);
            return;
        }

        const bps = val * rateUnits[fromU].toBps;
        const result = bps / rateUnits[toU].toBps;
        toVal.value = formatNumber(result);

        summaryFormula.textContent = `${fromVal.value} ${rateUnits[fromU].name.split(' (')[0]} = ${formatNumber(result)} ${rateUnits[toU].name.split(' (')[0]}`;
        updateMultiGrid(bps, fromU);
    }

    function calcToFrom() {
        const val = parseFloat(toVal.value);
        const fromU = fromSelect.value;
        const toU = toSelect.value;

        if (isNaN(val)) {
            fromVal.value = '';
            return;
        }

        const bps = val * rateUnits[toU].toBps;
        const result = bps / rateUnits[fromU].toBps;
        fromVal.value = formatNumber(result);

        summaryFormula.textContent = `${formatNumber(result)} ${rateUnits[fromU].name.split(' (')[0]} = ${toVal.value} ${rateUnits[toU].name.split(' (')[0]}`;
        updateMultiGrid(bps, fromU);
    }

    function updateMultiGrid(bps, activeFrom) {
        multiGrid.innerHTML = '';
        const displayKeys = ['mbps', 'MB_s', 'gbps', 'GB_s', 'kbps', 'KB_s', 'MiB_s'];
        displayKeys.forEach(k => {
            const val = bps / rateUnits[k].toBps;
            const card = document.createElement('div');
            card.className = 'unit-all-card';
            card.innerHTML = `
                <span>${rateUnits[k].name.split(' (')[0]}</span>
                <span class="unit-all-val">${formatNumber(val)} ${k.replace('_s', '/s')}</span>
            `;
            multiGrid.appendChild(card);
        });
    }

    window.setQuickVal = function(val, isTo = false, unit = null) {
        if (unit) {
            if (isTo) toSelect.value = unit;
            else fromSelect.value = unit;
        }
        if (isTo) {
            toVal.value = val;
            calcToFrom();
        } else {
            fromVal.value = val;
            calcFromTo();
        }
    };

    fromVal.addEventListener('input', calcFromTo);
    toVal.addEventListener('input', calcToFrom);
    fromSelect.addEventListener('change', calcFromTo);
    toSelect.addEventListener('change', calcFromTo);

    swapBtn.addEventListener('click', () => {
        const temp = fromSelect.value;
        fromSelect.value = toSelect.value;
        toSelect.value = temp;
        calcFromTo();
    });

    resetBtn.addEventListener('click', () => {
        fromVal.value = '100';
        calcFromTo();
    });

    copyBtn.addEventListener('click', () => {
        const text = `${fromVal.value} ${fromSelect.options[fromSelect.selectedIndex].text} = ${toVal.value} ${toSelect.options[toSelect.selectedIndex].text}`;
        navigator.clipboard.writeText(text).then(() => {
            copyBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => {
                copyBtn.innerHTML = '<i class="fas fa-copy"></i> Copy Result';
            }, 2000);
        });
    });

    // Init
    calcFromTo();
});
</script>
@endpush
@endsection
