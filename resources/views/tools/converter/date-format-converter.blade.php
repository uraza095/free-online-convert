@extends('layouts.app', ['title' => 'Date Format Converter - Convert Dates Between ISO, US, UK, European & SQL Formats', 'platforms' => $platforms])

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
    font-size: 16px;
    font-weight: 700;
    color: var(--tool-text-dark);
    background: #ffffff;
    border: 1px solid var(--tool-border);
    border-radius: 10px;
    outline: none;
    font-family: 'JetBrains Mono', 'Fira Code', monospace;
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
    font-size: 13.5px;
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
    font-family: 'JetBrains Mono', monospace;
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
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 10px;
}

.unit-all-card {
    background: var(--tool-bg-light);
    border: 1px solid var(--tool-border);
    border-radius: 8px;
    padding: 10px 12px;
    font-size: 13px;
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.unit-all-label {
    font-size: 11px;
    font-weight: 700;
    color: var(--tool-text-muted);
    text-transform: uppercase;
}

.unit-all-val {
    font-weight: 700;
    color: var(--tool-blue);
    font-family: 'JetBrains Mono', monospace;
    font-size: 13px;
    word-break: break-all;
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
    <h1>Date Format Converter</h1>

    <p class="tool-intro">
        Convert calendar dates across <strong>ISO-8601 (YYYY-MM-DD), US Format (MM/DD/YYYY), UK/European Format (DD/MM/YYYY), SQL Datetime, RFC 2822, and Written Long Forms</strong> with automatic parser validation.
    </p>

    <ul class="tool-steps-list">
        <li>Enter any date string in your source format or pick a custom date.</li>
        <li>Converts and validates across international, European, and American date conventions.</li>
        <li>Click <strong>Copy Result</strong> to copy formatted date strings to clipboard.</li>
    </ul>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <a href="/date-format-converter" class="tool-tab-link active"><i class="fas fa-calendar-check"></i> Date Format Converter</a>
            <a href="/date-to-timestamp-converter" class="tool-tab-link"><i class="fas fa-calendar-alt"></i> Date to Timestamp</a>
            <a href="/time-zone-converter" class="tool-tab-link"><i class="fas fa-globe"></i> Time Zone Converter</a>
            <a href="/unit-converter" class="tool-tab-link"><i class="fas fa-cubes"></i> Unit Converter</a>
        </div>

        <div class="tool-converter-body">
            <!-- Result Summary Card -->
            <div class="unit-result-summary">
                <div>
                    <div class="unit-result-text" id="summaryFormula">Loading Date Format...</div>
                    <div class="unit-formula-text" id="summarySub">Standard international date transformation</div>
                </div>
                <button type="button" class="tool-btn tool-btn-copy" id="copyResultBtn">
                    <i class="fas fa-copy"></i> Copy Result
                </button>
            </div>

            <!-- Two-Way Input Grid -->
            <div class="unit-grid-layout">
                <!-- From Format Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>Source Date</span>
                        <span id="fromFormatLabel">ISO 8601</span>
                    </div>

                    <input type="text" id="fromDateInput" class="unit-input-field" value="2026-08-22" placeholder="e.g. 2026-08-22">

                    <select id="fromFormatSelect" class="unit-select-field">
                        <option value="iso" selected>ISO 8601 (YYYY-MM-DD, e.g. 2026-08-22)</option>
                        <option value="us">US Format (MM/DD/YYYY, e.g. 08/22/2026)</option>
                        <option value="uk">UK / International (DD/MM/YYYY, e.g. 22/08/2026)</option>
                        <option value="eu_dot">European Dot (DD.MM.YYYY, e.g. 22.08.2026)</option>
                        <option value="sql">SQL Datetime (YYYY-MM-DD HH:MM:SS)</option>
                        <option value="written">Written Long (August 22, 2026)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setQuickDate('2026-08-22', 'iso')">2026-08-22 (ISO)</button>
                        <button type="button" class="unit-chip" onclick="setQuickDate('12/25/2026', 'us')">12/25/2026 (US)</button>
                        <button type="button" class="unit-chip" onclick="setQuickDate('31/12/2026', 'uk')">31/12/2026 (UK)</button>
                        <button type="button" class="unit-chip" onclick="setToday()">Set Today</button>
                    </div>
                </div>

                <!-- To Format Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>Target Date</span>
                        <span id="toFormatLabel">UK Format</span>
                    </div>

                    <input type="text" id="toDateInput" class="unit-input-field" value="22/08/2026" placeholder="Result">

                    <select id="toFormatSelect" class="unit-select-field">
                        <option value="iso">ISO 8601 (YYYY-MM-DD, e.g. 2026-08-22)</option>
                        <option value="us">US Format (MM/DD/YYYY, e.g. 08/22/2026)</option>
                        <option value="uk" selected>UK / International (DD/MM/YYYY, e.g. 22/08/2026)</option>
                        <option value="eu_dot">European Dot (DD.MM.YYYY, e.g. 22.08.2026)</option>
                        <option value="sql">SQL Datetime (YYYY-MM-DD HH:MM:SS)</option>
                        <option value="written">Written Long (August 22, 2026)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setTargetFormat('iso')">ISO 8601</button>
                        <button type="button" class="unit-chip" onclick="setTargetFormat('us')">US Style</button>
                        <button type="button" class="unit-chip" onclick="setTargetFormat('sql')">SQL Datetime</button>
                        <button type="button" class="unit-chip" onclick="setTargetFormat('written')">Written Long</button>
                    </div>
                </div>
            </div>

            <!-- Swap Button -->
            <div class="unit-swap-row">
                <button type="button" class="unit-swap-btn" id="swapUnitsBtn" title="Swap Formats">
                    <i class="fas fa-exchange-alt"></i>
                </button>
            </div>

            <!-- Instant Multi-Unit Overview -->
            <div class="unit-all-conversions">
                <div class="unit-all-title">
                    <i class="fas fa-globe" style="color: var(--tool-blue);"></i> All International Date Formats:
                </div>
                <div class="unit-all-grid" id="multiUnitGrid">
                    <!-- Populated dynamically via JS -->
                </div>
            </div>

            <!-- Bottom Actions -->
            <div class="tool-toolbar">
                <div style="font-size: 12.5px; color: #64748b;">
                    <i class="fas fa-shield-halved" style="color: #10b981;"></i> 100% Client-side Validation
                </div>
                <button type="button" class="tool-btn tool-btn-clear" id="resetInputsBtn">
                    <i class="fas fa-rotate-left"></i> Reset
                </button>
            </div>
        </div>
    </div>

    <!-- Educational Guide -->
    <div class="tool-article">
        <h2>Global Date Formats & Ambiguity Standards</h2>
        <p>
            Date format confusion is one of the most common issues in international software development. For example, <code>03/04/2026</code> means <strong>March 4, 2026</strong> in the United States (MM/DD/YYYY) but <strong>April 3, 2026</strong> in the UK, Europe, Australia, and South America (DD/MM/YYYY).
        </p>

        <div class="tool-callout tool-callout-blue">
            <strong>The ISO-8601 Standard (YYYY-MM-DD):</strong>
            To eliminate international ambiguity, the International Organization for Standardization created <strong>ISO 8601</strong> (<code>YYYY-MM-DD</code>). It orders digits from largest unit (Year) to smallest (Day), ensuring perfect chronological lexical sorting.
        </div>

        <h2>Standard International Date Format Cheatsheet</h2>
        <table class="unit-table">
            <thead>
                <tr>
                    <th>Standard / Region</th>
                    <th>Format Pattern</th>
                    <th>Example String</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>ISO 8601 (Universal)</strong></td>
                    <td><code>YYYY-MM-DD</code></td>
                    <td>2026-08-22</td>
                </tr>
                <tr>
                    <td><strong>United States (US)</strong></td>
                    <td><code>MM/DD/YYYY</code></td>
                    <td>08/22/2026</td>
                </tr>
                <tr>
                    <td><strong>United Kingdom & Commonwealth</strong></td>
                    <td><code>DD/MM/YYYY</code></td>
                    <td>22/08/2026</td>
                </tr>
                <tr>
                    <td><strong>Germany / Central Europe</strong></td>
                    <td><code>DD.MM.YYYY</code></td>
                    <td>22.08.2026</td>
                </tr>
                <tr>
                    <td><strong>ANSI / SQL Standard</strong></td>
                    <td><code>YYYY-MM-DD HH:MM:SS</code></td>
                    <td>2026-08-22 00:00:00</td>
                </tr>
                <tr>
                    <td><strong>RFC 2822 (Email / HTTP)</strong></td>
                    <td><code>Day, DD Mon YYYY HH:MM:SS GMT</code></td>
                    <td>Sat, 22 Aug 2026 00:00:00 GMT</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
const monthNames = [
    "January", "February", "March", "April", "May", "June",
    "July", "August", "September", "October", "November", "December"
];
const shortMonthNames = [
    "Jan", "Feb", "Mar", "Apr", "May", "Jun",
    "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
];

function parseDateInput(str, fmt) {
    if (!str.trim()) return null;
    str = str.trim();

    let y, m, d, hh = 0, mm = 0, ss = 0;

    if (fmt === 'iso') {
        const parts = str.split('-');
        if (parts.length >= 3) {
            y = parseInt(parts[0], 10);
            m = parseInt(parts[1], 10);
            d = parseInt(parts[2], 10);
        }
    } else if (fmt === 'us') {
        const parts = str.split('/');
        if (parts.length === 3) {
            m = parseInt(parts[0], 10);
            d = parseInt(parts[1], 10);
            y = parseInt(parts[2], 10);
        }
    } else if (fmt === 'uk') {
        const parts = str.split('/');
        if (parts.length === 3) {
            d = parseInt(parts[0], 10);
            m = parseInt(parts[1], 10);
            y = parseInt(parts[2], 10);
        }
    } else if (fmt === 'eu_dot') {
        const parts = str.split('.');
        if (parts.length === 3) {
            d = parseInt(parts[0], 10);
            m = parseInt(parts[1], 10);
            y = parseInt(parts[2], 10);
        }
    } else if (fmt === 'sql') {
        const spaceParts = str.split(' ');
        const dateParts = (spaceParts[0] || '').split('-');
        if (dateParts.length === 3) {
            y = parseInt(dateParts[0], 10);
            m = parseInt(dateParts[1], 10);
            d = parseInt(dateParts[2], 10);
        }
        if (spaceParts[1]) {
            const timeParts = spaceParts[1].split(':');
            hh = parseInt(timeParts[0], 10) || 0;
            mm = parseInt(timeParts[1], 10) || 0;
            ss = parseInt(timeParts[2], 10) || 0;
        }
    } else {
        const parsed = new Date(str);
        if (!isNaN(parsed.getTime())) {
            return parsed;
        }
    }

    if (y && m && d && !isNaN(y) && !isNaN(m) && !isNaN(d)) {
        return new Date(Date.UTC(y, m - 1, d, hh, mm, ss));
    }

    const fallback = new Date(str);
    return isNaN(fallback.getTime()) ? null : fallback;
}

function formatDateOutput(dateObj, fmt) {
    if (!dateObj || isNaN(dateObj.getTime())) return '';

    const y = dateObj.getUTCFullYear();
    const m = String(dateObj.getUTCMonth() + 1).padStart(2, '0');
    const d = String(dateObj.getUTCDate()).padStart(2, '0');
    const mName = monthNames[dateObj.getUTCMonth()];
    const mShort = shortMonthNames[dateObj.getUTCMonth()];

    if (fmt === 'iso') {
        return `${y}-${m}-${d}`;
    } else if (fmt === 'us') {
        return `${m}/${d}/${y}`;
    } else if (fmt === 'uk') {
        return `${d}/${m}/${y}`;
    } else if (fmt === 'eu_dot') {
        return `${d}.${m}.${y}`;
    } else if (fmt === 'sql') {
        return `${y}-${m}-${d} 00:00:00`;
    } else if (fmt === 'written') {
        return `${mName} ${dateObj.getUTCDate()}, ${y}`;
    }
    return `${y}-${m}-${d}`;
}

document.addEventListener('DOMContentLoaded', function() {
    const fromInput = document.getElementById('fromDateInput');
    const toInput = document.getElementById('toDateInput');
    const fromSelect = document.getElementById('fromFormatSelect');
    const toSelect = document.getElementById('toFormatSelect');
    const fromLabel = document.getElementById('fromFormatLabel');
    const toLabel = document.getElementById('toFormatLabel');
    const summaryFormula = document.getElementById('summaryFormula');
    const summarySub = document.getElementById('summarySub');
    const multiGrid = document.getElementById('multiUnitGrid');
    const swapBtn = document.getElementById('swapUnitsBtn');
    const resetBtn = document.getElementById('resetInputsBtn');
    const copyBtn = document.getElementById('copyResultBtn');

    function calcFromTo() {
        const str = fromInput.value;
        const fromFmt = fromSelect.value;
        const toFmt = toSelect.value;

        fromLabel.textContent = fromSelect.options[fromSelect.selectedIndex].text.split(' (')[0];
        toLabel.textContent = toSelect.options[toSelect.selectedIndex].text.split(' (')[0];

        const dateObj = parseDateInput(str, fromFmt);
        if (!dateObj) {
            toInput.value = 'Invalid Date';
            summaryFormula.textContent = 'Invalid Date Format';
            summarySub.textContent = 'Please check the input structure.';
            updateMultiGrid(null);
            return;
        }

        const result = formatDateOutput(dateObj, toFmt);
        toInput.value = result;

        summaryFormula.textContent = `${str} = ${result}`;
        summarySub.textContent = `Standard conversion from ${fromFmt.toUpperCase()} to ${toFmt.toUpperCase()}`;

        updateMultiGrid(dateObj);
    }

    function calcToFrom() {
        const str = toInput.value;
        const fromFmt = fromSelect.value;
        const toFmt = toSelect.value;

        const dateObj = parseDateInput(str, toFmt);
        if (!dateObj) return;

        fromInput.value = formatDateOutput(dateObj, fromFmt);
        summaryFormula.textContent = `${fromInput.value} = ${str}`;
        updateMultiGrid(dateObj);
    }

    function updateMultiGrid(dateObj) {
        multiGrid.innerHTML = '';
        if (!dateObj || isNaN(dateObj.getTime())) return;

        const formats = [
            { label: 'ISO 8601 (YYYY-MM-DD)', val: formatDateOutput(dateObj, 'iso') },
            { label: 'US Format (MM/DD/YYYY)', val: formatDateOutput(dateObj, 'us') },
            { label: 'UK / International (DD/MM/YYYY)', val: formatDateOutput(dateObj, 'uk') },
            { label: 'European Dot (DD.MM.YYYY)', val: formatDateOutput(dateObj, 'eu_dot') },
            { label: 'SQL Datetime', val: formatDateOutput(dateObj, 'sql') },
            { label: 'Written Long', val: formatDateOutput(dateObj, 'written') }
        ];

        formats.forEach(f => {
            const card = document.createElement('div');
            card.className = 'unit-all-card';
            card.innerHTML = `
                <span class="unit-all-label">${f.label}</span>
                <span class="unit-all-val">${f.val}</span>
            `;
            multiGrid.appendChild(card);
        });
    }

    window.setQuickDate = function(str, fmt) {
        fromSelect.value = fmt;
        fromInput.value = str;
        calcFromTo();
    };

    window.setTargetFormat = function(fmt) {
        toSelect.value = fmt;
        calcFromTo();
    };

    window.setToday = function() {
        const now = new Date();
        const y = now.getFullYear();
        const m = String(now.getMonth() + 1).padStart(2, '0');
        const d = String(now.getDate()).padStart(2, '0');
        fromSelect.value = 'iso';
        fromInput.value = `${y}-${m}-${d}`;
        calcFromTo();
    };

    fromInput.addEventListener('input', calcFromTo);
    toInput.addEventListener('input', calcToFrom);
    fromSelect.addEventListener('change', calcFromTo);
    toSelect.addEventListener('change', calcFromTo);

    swapBtn.addEventListener('click', () => {
        const temp = fromSelect.value;
        fromSelect.value = toSelect.value;
        toSelect.value = temp;
        calcFromTo();
    });

    resetBtn.addEventListener('click', () => {
        fromSelect.value = 'iso';
        fromInput.value = '2026-08-22';
        toSelect.value = 'uk';
        calcFromTo();
    });

    copyBtn.addEventListener('click', () => {
        const text = toInput.value;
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
