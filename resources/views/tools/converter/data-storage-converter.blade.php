@extends('layouts.app', ['title' => 'Data Storage Converter - Convert Bytes, KB, MB, GB, TB, PB & Binary Gibibytes (GiB)', 'platforms' => $platforms])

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
    <h1>Data Storage Converter</h1>

    <p class="tool-intro">
        Convert digital computer storage, memory sizes, and hard drive capacities between <strong>Decimal SI Units (Bytes, KB, MB, GB, TB, PB) and Binary IEC Units (KiB, MiB, GiB, TiB, PiB)</strong> with instant two-way accuracy.
    </p>

    <ul class="tool-steps-list">
        <li>Enter any data size in either field — conversions recalculate in real-time.</li>
        <li>Select from standard commercial storage (1,000 base) and operating system RAM/binary (1,024 base) units.</li>
        <li>Click <strong>Copy Result</strong> to copy formatted conversions to clipboard.</li>
    </ul>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <a href="/data-storage-converter" class="tool-tab-link active"><i class="fas fa-hard-drive"></i> Data Storage Converter</a>
            <a href="/unit-converter" class="tool-tab-link"><i class="fas fa-cubes"></i> Unit Converter</a>
        </div>

        <div class="tool-converter-body">
            <!-- Result Summary Card -->
            <div class="unit-result-summary">
                <div>
                    <div class="unit-result-text" id="summaryFormula">1 Terabyte = 931.32 Gibibytes (GiB)</div>
                    <div class="unit-formula-text" id="summarySub">Decimal storage to Operating System (Windows) binary storage</div>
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
                        <span>From Data Size</span>
                        <span id="fromUnitCode">TB</span>
                    </div>
                    <input type="number" id="fromValue" class="unit-input-field" value="1" step="any" placeholder="0">
                    <select id="fromUnitSelect" class="unit-select-field">
                        <option value="b">Bit (b)</option>
                        <option value="B">Byte (B)</option>
                        <option value="KB">Kilobyte (KB - 1,000 B)</option>
                        <option value="MB">Megabyte (MB - 10⁶ B)</option>
                        <option value="GB">Gigabyte (GB - 10⁹ B)</option>
                        <option value="TB" selected>Terabyte (TB - 10¹² B)</option>
                        <option value="PB">Petabyte (PB - 10¹⁵ B)</option>
                        <option value="KiB">Kibibyte (KiB - 1,024 B)</option>
                        <option value="MiB">Mebibyte (MiB - 1,024² B)</option>
                        <option value="GiB">Gibibyte (GiB - 1,024³ B)</option>
                        <option value="TiB">Tebibyte (TiB - 1,024⁴ B)</option>
                        <option value="PiB">Pebibyte (PiB - 1,024⁵ B)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setQuickVal(256, false, 'GB')">256 GB (Phone/SSD)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(512, false, 'GB')">512 GB (Laptop)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(1, false, 'TB')">1 TB (Drive)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(2, false, 'TB')">2 TB (External SSD)</button>
                    </div>
                </div>

                <!-- To Unit Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>To Data Size</span>
                        <span id="toUnitCode">GiB</span>
                    </div>
                    <input type="number" id="toValue" class="unit-input-field" value="931.32" step="any" placeholder="0">
                    <select id="toUnitSelect" class="unit-select-field">
                        <option value="b">Bit (b)</option>
                        <option value="B">Byte (B)</option>
                        <option value="KB">Kilobyte (KB - 1,000 B)</option>
                        <option value="MB">Megabyte (MB - 10⁶ B)</option>
                        <option value="GB">Gigabyte (GB - 10⁹ B)</option>
                        <option value="TB">Terabyte (TB - 10¹² B)</option>
                        <option value="PB">Petabyte (PB - 10¹⁵ B)</option>
                        <option value="KiB">Kibibyte (KiB - 1,024 B)</option>
                        <option value="MiB">Mebibyte (MiB - 1,024² B)</option>
                        <option value="GiB" selected>Gibibyte (GiB - 1,024³ B)</option>
                        <option value="TiB">Tebibyte (TiB - 1,024⁴ B)</option>
                        <option value="PiB">Pebibyte (PiB - 1,024⁵ B)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setQuickVal(16, true, 'GiB')">16 GiB (RAM)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(32, true, 'GiB')">32 GiB (RAM)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(1000, true, 'GB')">1,000 GB (1 TB)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(4.7, true, 'GB')">4.7 GB (DVD)</button>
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
                    <i class="fas fa-server" style="color: var(--tool-blue);"></i> Equivalent Storage Capacities:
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
        <h2>Why Does a 1 TB Hard Drive Show as 931 GB in Windows?</h2>
        <p>
            Storage drive manufacturers label drives in <strong>Decimal (SI) units</strong> based on powers of 10 (\(1\text{ TB} = 1,000,000,000,000\text{ Bytes}\)). However, operating systems like Microsoft Windows calculate file and drive sizes in <strong>Binary (IEC) units</strong> based on powers of 2 (\(1\text{ GiB} = 1,024^3 = 1,073,741,824\text{ Bytes}\)).
        </p>

        <div class="tool-callout tool-callout-blue">
            <strong>The Exact Math:</strong>
            $$\frac{1,000,000,000,000\text{ Bytes}}{1,073,741,824\text{ Bytes/GiB}} \approx 931.32\text{ GiB}$$
        </div>

        <h2>Standard Decimal vs Binary Storage Reference</h2>
        <table class="unit-table">
            <thead>
                <tr>
                    <th>Decimal Unit (SI / Base 10)</th>
                    <th>Exact Bytes</th>
                    <th>Binary Unit (IEC / Base 2)</th>
                    <th>Exact Bytes</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>1 Kilobyte (KB)</strong></td>
                    <td>1,000 Bytes (\(10^3\))</td>
                    <td><strong>1 Kibibyte (KiB)</strong></td>
                    <td>1,024 Bytes (\(2^{10}\))</td>
                </tr>
                <tr>
                    <td><strong>1 Megabyte (MB)</strong></td>
                    <td>1,000,000 Bytes (\(10^6\))</td>
                    <td><strong>1 Mebibyte (MiB)</strong></td>
                    <td>1,048,576 Bytes (\(2^{20}\))</td>
                </tr>
                <tr>
                    <td><strong>1 Gigabyte (GB)</strong></td>
                    <td>1,000,000,000 Bytes (\(10^9\))</td>
                    <td><strong>1 Gibibyte (GiB)</strong></td>
                    <td>1,073,741,824 Bytes (\(2^{30}\))</td>
                </tr>
                <tr>
                    <td><strong>1 Terabyte (TB)</strong></td>
                    <td>\(10^{12}\) Bytes</td>
                    <td><strong>1 Tebibyte (TiB)</strong></td>
                    <td>1,099,511,627,776 Bytes (\(2^{40}\))</td>
                </tr>
                <tr>
                    <td><strong>1 Petabyte (PB)</strong></td>
                    <td>\(10^{15}\) Bytes</td>
                    <td><strong>1 Pebibyte (PiB)</strong></td>
                    <td>\(2^{50}\) Bytes</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
const dataUnits = {
    b: { name: 'Bit (b)', toB: 0.125 },
    B: { name: 'Byte (B)', toB: 1 },
    KB: { name: 'Kilobyte (KB)', toB: 1000 },
    MB: { name: 'Megabyte (MB)', toB: 1e6 },
    GB: { name: 'Gigabyte (GB)', toB: 1e9 },
    TB: { name: 'Terabyte (TB)', toB: 1e12 },
    PB: { name: 'Petabyte (PB)', toB: 1e15 },
    KiB: { name: 'Kibibyte (KiB)', toB: 1024 },
    MiB: { name: 'Mebibyte (MiB)', toB: 1048576 },
    GiB: { name: 'Gibibyte (GiB)', toB: 1073741824 },
    TiB: { name: 'Tebibyte (TiB)', toB: 1099511627776 },
    PiB: { name: 'Pebibyte (PiB)', toB: 1125899906842624 }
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

        fromCode.textContent = fromU;
        toCode.textContent = toU;

        if (isNaN(val)) {
            toVal.value = '';
            summaryFormula.textContent = `0 ${dataUnits[fromU].name} = 0 ${dataUnits[toU].name}`;
            updateMultiGrid(0, fromU);
            return;
        }

        const bytes = val * dataUnits[fromU].toB;
        const result = bytes / dataUnits[toU].toB;
        toVal.value = formatNumber(result);

        summaryFormula.textContent = `${fromVal.value} ${dataUnits[fromU].name.split(' (')[0]} = ${formatNumber(result)} ${dataUnits[toU].name.split(' (')[0]}`;
        updateMultiGrid(bytes, fromU);
    }

    function calcToFrom() {
        const val = parseFloat(toVal.value);
        const fromU = fromSelect.value;
        const toU = toSelect.value;

        if (isNaN(val)) {
            fromVal.value = '';
            return;
        }

        const bytes = val * dataUnits[toU].toB;
        const result = bytes / dataUnits[fromU].toB;
        fromVal.value = formatNumber(result);

        summaryFormula.textContent = `${formatNumber(result)} ${dataUnits[fromU].name.split(' (')[0]} = ${toVal.value} ${dataUnits[toU].name.split(' (')[0]}`;
        updateMultiGrid(bytes, fromU);
    }

    function updateMultiGrid(bytes, activeFrom) {
        multiGrid.innerHTML = '';
        const displayKeys = ['TB', 'TiB', 'GB', 'GiB', 'MB', 'MiB', 'B'];
        displayKeys.forEach(k => {
            const val = bytes / dataUnits[k].toB;
            const card = document.createElement('div');
            card.className = 'unit-all-card';
            card.innerHTML = `
                <span>${dataUnits[k].name.split(' (')[0]}</span>
                <span class="unit-all-val">${formatNumber(val)} ${k}</span>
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
        fromVal.value = '1';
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
