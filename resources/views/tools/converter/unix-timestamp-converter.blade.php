@extends('layouts.app', ['title' => 'Unix Timestamp Converter - Convert Epoch Seconds & Milliseconds to Human Readable Dates', 'platforms' => $platforms])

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

.epoch-now-banner {
    background: #0f172a;
    border-radius: 12px;
    padding: 18px 22px;
    color: #ffffff;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
}

.epoch-now-label {
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #94a3b8;
    font-weight: 700;
}

.epoch-now-val {
    font-family: 'JetBrains Mono', monospace;
    font-size: 24px;
    font-weight: 800;
    color: #38bdf8;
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

.time-inputs-cluster {
    display: flex;
    gap: 8px;
}

.unit-input-field {
    width: 100%;
    box-sizing: border-box;
    padding: 12px 14px;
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
    .epoch-now-banner { flex-direction: column; gap: 8px; text-align: center; }
}
</style>

<div class="tool-page">
    <h1>Unix Timestamp Converter</h1>

    <p class="tool-intro">
        Convert Unix Epoch timestamps (in seconds, milliseconds, microseconds, or nanoseconds) into <strong>Human-Readable UTC, ISO-8601, RFC-2822, and Local Timezone Strings</strong>.
    </p>

    <ul class="tool-steps-list">
        <li>Enter any Unix epoch timestamp or pick a local date & time.</li>
        <li>Converts across ISO-8601, UTC GMT, RFC 2822, and relative time expressions.</li>
        <li>Click <strong>Copy Result</strong> to copy formatted dates or timestamps to clipboard.</li>
    </ul>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <a href="/unix-timestamp-converter" class="tool-tab-link active"><i class="fas fa-terminal"></i> Unix Timestamp</a>
            <a href="/time-zone-converter" class="tool-tab-link"><i class="fas fa-globe"></i> Time Zone Converter</a>
            <a href="/unit-converter" class="tool-tab-link"><i class="fas fa-cubes"></i> Unit Converter</a>
        </div>

        <div class="tool-converter-body">
            <!-- Live Running Epoch Banner -->
            <div class="epoch-now-banner">
                <div>
                    <div class="epoch-now-label"><i class="fas fa-clock"></i> Current Live Unix Epoch (Seconds)</div>
                    <div class="epoch-now-val" id="liveEpochSeconds">1787407000</div>
                </div>
                <button type="button" class="unit-chip" style="background: rgba(255,255,255,0.15); border: 0; color: #fff;" onclick="setTimestampNow()">
                    Use Current Time
                </button>
            </div>

            <!-- Result Summary Card -->
            <div class="unit-result-summary">
                <div>
                    <div class="unit-result-text" id="summaryFormula">Loading Timestamp...</div>
                    <div class="unit-formula-text" id="summarySub">Unix timestamp seconds since Jan 01, 1970 00:00:00 UTC</div>
                </div>
                <button type="button" class="tool-btn tool-btn-copy" id="copyResultBtn">
                    <i class="fas fa-copy"></i> Copy Result
                </button>
            </div>

            <!-- Two-Way Input Grid -->
            <div class="unit-grid-layout">
                <!-- Epoch Input Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>Unix Timestamp</span>
                        <span>Epoch Integer</span>
                    </div>

                    <input type="text" id="epochInput" class="unit-input-field" value="1787407000" placeholder="e.g. 1787407000">

                    <select id="epochUnitSelect" class="unit-select-field">
                        <option value="s" selected>Seconds (Standard 10-digit)</option>
                        <option value="ms">Milliseconds (JS 13-digit)</option>
                        <option value="us">Microseconds (16-digit)</option>
                        <option value="ns">Nanoseconds (19-digit)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setEpoch(0)">0 (Epoch Origin)</button>
                        <button type="button" class="unit-chip" onclick="setEpoch(1000000000)">1 Billion (2001)</button>
                        <button type="button" class="unit-chip" onclick="setEpoch(2000000000)">2 Billion (2033)</button>
                        <button type="button" class="unit-chip" onclick="setEpoch(2147483647)">Y2038 Bug (32-bit)</button>
                    </div>
                </div>

                <!-- Human Date Output Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>Human-Readable Date & Time</span>
                        <span id="tzOffsetLabel">Local / UTC</span>
                    </div>

                    <div class="time-inputs-cluster">
                        <input type="date" id="humanDateInput" class="unit-input-field" style="flex: 1.2;">
                        <input type="time" id="humanTimeInput" class="unit-input-field" step="1" style="flex: 0.8;">
                    </div>

                    <select id="tzFormatSelect" class="unit-select-field">
                        <option value="local" selected>Your Local Timezone</option>
                        <option value="utc">Coordinated Universal Time (UTC / GMT)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setCustomDate('2000-01-01', '00:00:00')">Y2K (2000-01-01)</button>
                        <button type="button" class="unit-chip" onclick="setCustomDate('2026-01-01', '00:00:00')">Jan 1, 2026</button>
                        <button type="button" class="unit-chip" onclick="setCustomDate('2038-01-19', '03:14:07')">Jan 19, 2038</button>
                    </div>
                </div>
            </div>

            <!-- Instant Multi-Unit Overview -->
            <div class="unit-all-conversions">
                <div class="unit-all-title">
                    <i class="fas fa-calendar-alt" style="color: var(--tool-blue);"></i> Comprehensive Timestamp Representations:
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
        <h2>What is a Unix Timestamp?</h2>
        <p>
            A <strong>Unix Timestamp</strong> (also known as POSIX or Epoch time) measures the number of non-leap seconds that have elapsed since the Unix epoch: <strong>January 1, 1970 at 00:00:00 UTC</strong>.
        </p>

        <div class="tool-callout tool-callout-blue">
            <strong>The Year 2038 Problem (Y2038):</strong>
            Signed 32-bit systems store timestamps up to \(2^{31} - 1 = 2,147,483,647\) seconds, which corresponds to <strong>Tuesday, January 19, 2038 at 03:14:07 UTC</strong>. Modern 64-bit systems extend this limit by hundreds of billions of years.
        </div>

        <h2>Programming Language Timestamp Cheatsheet</h2>
        <table class="unit-table">
            <thead>
                <tr>
                    <th>Language / Environment</th>
                    <th>Get Current Seconds (10-digit)</th>
                    <th>Get Milliseconds (13-digit)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>JavaScript / Node.js</strong></td>
                    <td><code>Math.floor(Date.now() / 1000)</code></td>
                    <td><code>Date.now()</code></td>
                </tr>
                <tr>
                    <td><strong>PHP</strong></td>
                    <td><code>time()</code></td>
                    <td><code>round(microtime(true) * 1000)</code></td>
                </tr>
                <tr>
                    <td><strong>Python</strong></td>
                    <td><code>import time; int(time.time())</code></td>
                    <td><code>int(time.time() * 1000)</code></td>
                </tr>
                <tr>
                    <td><strong>Go</strong></td>
                    <td><code>time.Now().Unix()</code></td>
                    <td><code>time.Now().UnixMilli()</code></td>
                </tr>
                <tr>
                    <td><strong>MySQL / MariaDB</strong></td>
                    <td><code>UNIX_TIMESTAMP()</code></td>
                    <td><code>UNIX_TIMESTAMP(NOW(3)) * 1000</code></td>
                </tr>
                <tr>
                    <td><strong>PostgreSQL</strong></td>
                    <td><code>EXTRACT(EPOCH FROM NOW())</code></td>
                    <td><code>EXTRACT(EPOCH FROM NOW()) * 1000</code></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const epochInput = document.getElementById('epochInput');
    const epochUnitSelect = document.getElementById('epochUnitSelect');
    const humanDateInput = document.getElementById('humanDateInput');
    const humanTimeInput = document.getElementById('humanTimeInput');
    const tzFormatSelect = document.getElementById('tzFormatSelect');
    const tzOffsetLabel = document.getElementById('tzOffsetLabel');
    const summaryFormula = document.getElementById('summaryFormula');
    const summarySub = document.getElementById('summarySub');
    const multiGrid = document.getElementById('multiUnitGrid');
    const liveEpochSeconds = document.getElementById('liveEpochSeconds');
    const resetBtn = document.getElementById('resetInputsBtn');
    const copyBtn = document.getElementById('copyResultBtn');

    // Live clock ticker
    setInterval(() => {
        liveEpochSeconds.textContent = Math.floor(Date.now() / 1000);
    }, 1000);

    function calcFromEpoch() {
        const raw = epochInput.value.trim();
        const unit = epochUnitSelect.value;

        if (!raw) {
            summaryFormula.textContent = 'Empty Timestamp';
            summarySub.textContent = '';
            updateMultiGrid(null);
            return;
        }

        let ms = 0;
        const num = parseFloat(raw);
        if (isNaN(num)) return;

        if (unit === 's') ms = num * 1000;
        else if (unit === 'ms') ms = num;
        else if (unit === 'us') ms = num / 1000;
        else if (unit === 'ns') ms = num / 1e6;

        const dateObj = new Date(ms);
        if (isNaN(dateObj.getTime())) return;

        const isUtc = tzFormatSelect.value === 'utc';
        if (isUtc) {
            const y = dateObj.getUTCFullYear();
            const m = String(dateObj.getUTCMonth() + 1).padStart(2, '0');
            const d = String(dateObj.getUTCDate()).padStart(2, '0');
            const hh = String(dateObj.getUTCHours()).padStart(2, '0');
            const mm = String(dateObj.getUTCMinutes()).padStart(2, '0');
            const ss = String(dateObj.getUTCSeconds()).padStart(2, '0');
            humanDateInput.value = `${y}-${m}-${d}`;
            humanTimeInput.value = `${hh}:${mm}:${ss}`;
            tzOffsetLabel.textContent = 'UTC (+0:00)';
        } else {
            const y = dateObj.getFullYear();
            const m = String(dateObj.getMonth() + 1).padStart(2, '0');
            const d = String(dateObj.getDate()).padStart(2, '0');
            const hh = String(dateObj.getHours()).padStart(2, '0');
            const mm = String(dateObj.getMinutes()).padStart(2, '0');
            const ss = String(dateObj.getSeconds()).padStart(2, '0');
            humanDateInput.value = `${y}-${m}-${d}`;
            humanTimeInput.value = `${hh}:${mm}:${ss}`;
            tzOffsetLabel.textContent = 'Local Time';
        }

        summaryFormula.textContent = `${raw} ${unit.toUpperCase()} = ${dateObj.toUTCString()}`;
        summarySub.textContent = `ISO: ${dateObj.toISOString()}`;

        updateMultiGrid(dateObj, Math.floor(ms / 1000));
    }

    function calcFromHuman() {
        const dStr = humanDateInput.value;
        const tStr = humanTimeInput.value || '00:00:00';
        const isUtc = tzFormatSelect.value === 'utc';

        if (!dStr) return;

        let dateObj;
        if (isUtc) {
            dateObj = new Date(`${dStr}T${tStr}Z`);
        } else {
            dateObj = new Date(`${dStr}T${tStr}`);
        }

        if (isNaN(dateObj.getTime())) return;

        const ms = dateObj.getTime();
        const sec = Math.floor(ms / 1000);
        const unit = epochUnitSelect.value;

        if (unit === 's') epochInput.value = sec;
        else if (unit === 'ms') epochInput.value = ms;
        else if (unit === 'us') epochInput.value = ms * 1000;
        else if (unit === 'ns') epochInput.value = ms * 1e6;

        summaryFormula.textContent = `${dateObj.toUTCString()} = ${sec}s`;
        summarySub.textContent = `Converted from ${isUtc ? 'UTC' : 'Local'} input`;

        updateMultiGrid(dateObj, sec);
    }

    function updateMultiGrid(dateObj, sec) {
        multiGrid.innerHTML = '';
        if (!dateObj || isNaN(dateObj.getTime())) return;

        const ms = dateObj.getTime();
        const items = [
            { label: 'Seconds (Epoch)', val: sec.toString() },
            { label: 'Milliseconds (JS)', val: ms.toString() },
            { label: 'ISO 8601 / RFC 3339', val: dateObj.toISOString() },
            { label: 'UTC / GMT (RFC 2822)', val: dateObj.toUTCString() },
            { label: 'Local Timezone', val: dateObj.toString().split(' (')[0] },
            { label: 'Relative Time', val: getRelativeTime(ms) }
        ];

        items.forEach(it => {
            const card = document.createElement('div');
            card.className = 'unit-all-card';
            card.innerHTML = `
                <span class="unit-all-label">${it.label}</span>
                <span class="unit-all-val">${it.val}</span>
            `;
            multiGrid.appendChild(card);
        });
    }

    function getRelativeTime(timestampMs) {
        const diffSec = Math.round((timestampMs - Date.now()) / 1000);
        const rtf = new Intl.RelativeTimeFormat('en', { numeric: 'auto' });
        if (Math.abs(diffSec) < 60) return rtf.format(diffSec, 'second');
        const diffMin = Math.round(diffSec / 60);
        if (Math.abs(diffMin) < 60) return rtf.format(diffMin, 'minute');
        const diffHour = Math.round(diffMin / 60);
        if (Math.abs(diffHour) < 24) return rtf.format(diffHour, 'hour');
        const diffDay = Math.round(diffHour / 24);
        return rtf.format(diffDay, 'day');
    }

    window.setEpoch = function(val) {
        epochUnitSelect.value = 's';
        epochInput.value = val;
        calcFromEpoch();
    };

    window.setCustomDate = function(d, t) {
        humanDateInput.value = d;
        humanTimeInput.value = t;
        calcFromHuman();
    };

    window.setTimestampNow = function() {
        epochUnitSelect.value = 's';
        epochInput.value = Math.floor(Date.now() / 1000);
        calcFromEpoch();
    };

    epochInput.addEventListener('input', calcFromEpoch);
    epochUnitSelect.addEventListener('change', calcFromEpoch);
    humanDateInput.addEventListener('input', calcFromHuman);
    humanTimeInput.addEventListener('input', calcFromHuman);
    tzFormatSelect.addEventListener('change', calcFromEpoch);

    resetBtn.addEventListener('click', () => {
        setTimestampNow();
    });

    copyBtn.addEventListener('click', () => {
        const text = summaryFormula.textContent;
        navigator.clipboard.writeText(text).then(() => {
            copyBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => {
                copyBtn.innerHTML = '<i class="fas fa-copy"></i> Copy Result';
            }, 2000);
        });
    });

    // Init
    setTimestampNow();
});
</script>
@endpush
@endsection
