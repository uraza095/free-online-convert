@extends('layouts.app', ['title' => 'Timestamp to Date Converter - Convert Epoch Seconds & Milliseconds to Calendar Dates', 'platforms' => $platforms])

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
    <h1>Timestamp to Date Converter</h1>

    <p class="tool-intro">
        Convert numeric timestamps (Epoch seconds, milliseconds, or microseconds) into <strong>Human-Readable Calendar Dates, UTC / GMT Times, ISO-8601 Strings, and Local Timezone Formats</strong>.
    </p>

    <ul class="tool-steps-list">
        <li>Paste any 10-digit (seconds) or 13-digit (milliseconds) timestamp.</li>
        <li>Converts automatically to formatted calendar dates, year day, and relative time expressions.</li>
        <li>Click <strong>Copy Result</strong> to copy formatted date conversions to clipboard.</li>
    </ul>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <a href="/timestamp-to-date-converter" class="tool-tab-link active"><i class="fas fa-calendar-alt"></i> Timestamp to Date</a>
            <a href="/unix-timestamp-converter" class="tool-tab-link"><i class="fas fa-terminal"></i> Unix Timestamp</a>
            <a href="/time-zone-converter" class="tool-tab-link"><i class="fas fa-globe"></i> Time Zone Converter</a>
            <a href="/unit-converter" class="tool-tab-link"><i class="fas fa-cubes"></i> Unit Converter</a>
        </div>

        <div class="tool-converter-body">
            <!-- Live Running Epoch Banner -->
            <div class="epoch-now-banner">
                <div>
                    <div class="epoch-now-label"><i class="fas fa-clock"></i> Current Live Epoch Timestamp</div>
                    <div class="epoch-now-val" id="liveEpochSeconds">1787407000</div>
                </div>
                <button type="button" class="unit-chip" style="background: rgba(255,255,255,0.15); border: 0; color: #fff;" onclick="setTimestampNow()">
                    Use Current Date & Time
                </button>
            </div>

            <!-- Result Summary Card -->
            <div class="unit-result-summary">
                <div>
                    <div class="unit-result-text" id="summaryFormula">Loading Date Conversion...</div>
                    <div class="unit-formula-text" id="summarySub">Coordinated Universal Time (UTC) formatted calendar date</div>
                </div>
                <button type="button" class="tool-btn tool-btn-copy" id="copyResultBtn">
                    <i class="fas fa-copy"></i> Copy Result
                </button>
            </div>

            <!-- Two-Way Input Grid -->
            <div class="unit-grid-layout">
                <!-- Timestamp Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>Timestamp Input</span>
                        <span>Epoch Integer</span>
                    </div>

                    <input type="text" id="timestampInput" class="unit-input-field" value="1787407000" placeholder="e.g. 1787407000">

                    <select id="timestampUnitSelect" class="unit-select-field">
                        <option value="s" selected>Seconds (Standard 10-digit, e.g. 1787407000)</option>
                        <option value="ms">Milliseconds (13-digit, e.g. 1787407000000)</option>
                        <option value="us">Microseconds (16-digit)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setTimestamp(0)">0 (Jan 1, 1970)</button>
                        <button type="button" class="unit-chip" onclick="setTimestamp(1000000000)">1 Billion (Sep 2001)</button>
                        <button type="button" class="unit-chip" onclick="setTimestamp(1704067200)">Jan 1, 2024</button>
                        <button type="button" class="unit-chip" onclick="setTimestamp(1767225600)">Jan 1, 2026</button>
                    </div>
                </div>

                <!-- Calendar Date Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>Calendar Date & Time</span>
                        <span id="tzOffsetLabel">Local / UTC</span>
                    </div>

                    <div class="time-inputs-cluster">
                        <input type="date" id="calendarDateInput" class="unit-input-field" style="flex: 1.2;">
                        <input type="time" id="calendarTimeInput" class="unit-input-field" step="1" style="flex: 0.8;">
                    </div>

                    <select id="tzFormatSelect" class="unit-select-field">
                        <option value="local" selected>Your Local Timezone</option>
                        <option value="utc">Coordinated Universal Time (UTC / GMT)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setCustomDate('2000-01-01', '00:00:00')">2000-01-01</button>
                        <button type="button" class="unit-chip" onclick="setCustomDate('2025-01-01', '00:00:00')">2025-01-01</button>
                        <button type="button" class="unit-chip" onclick="setCustomDate('2030-01-01', '00:00:00')">2030-01-01</button>
                    </div>
                </div>
            </div>

            <!-- Instant Multi-Unit Overview -->
            <div class="unit-all-conversions">
                <div class="unit-all-title">
                    <i class="fas fa-clock" style="color: var(--tool-blue);"></i> All Date & Time Formats:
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
        <h2>How Epoch Timestamps Map to Human Dates</h2>
        <p>
            An <strong>Epoch Timestamp</strong> is an integer counter that increments with every elapsed second since <strong>00:00:00 UTC on January 1, 1970</strong>. Converting to a date involves adding these seconds to the epoch starting date taking into account leap years and UTC timezone offsets.
        </p>

        <div class="tool-callout tool-callout-blue">
            <strong>10-Digit vs 13-Digit Timestamps:</strong>
            <ul>
                <li><strong>10 digits (Seconds):</strong> Standard Unix timestamp returned by backend languages like PHP (<code>time()</code>) and Python (<code>time.time()</code>).</li>
                <li><strong>13 digits (Milliseconds):</strong> Timestamp with millisecond precision used in JavaScript (<code>Date.now()</code>) and Java (<code>System.currentTimeMillis()</code>).</li>
            </ul>
        </div>

        <h2>Key Timestamp Milestones Table</h2>
        <table class="unit-table">
            <thead>
                <tr>
                    <th>Timestamp (Seconds)</th>
                    <th>UTC Date & Time</th>
                    <th>Significance</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>0</strong></td>
                    <td>1970-01-01 00:00:00 UTC</td>
                    <td>Unix Epoch Baseline</td>
                </tr>
                <tr>
                    <td><strong>946684800</strong></td>
                    <td>2000-01-01 00:00:00 UTC</td>
                    <td>Y2K Millennium Turn</td>
                </tr>
                <tr>
                    <td><strong>1000000000</strong></td>
                    <td>2001-09-09 01:46:40 UTC</td>
                    <td>1 Billion Seconds (Unix Gigasecond)</td>
                </tr>
                <tr>
                    <td><strong>1234567890</strong></td>
                    <td>2009-02-13 23:31:30 UTC</td>
                    <td>Sequential Digits Day</td>
                </tr>
                <tr>
                    <td><strong>2000000000</strong></td>
                    <td>2033-05-18 03:33:20 UTC</td>
                    <td>2 Billion Seconds Milestone</td>
                </tr>
                <tr>
                    <td><strong>2147483647</strong></td>
                    <td>2038-01-19 03:14:07 UTC</td>
                    <td>32-bit Signed Integer Maximum (Y2038)</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const timestampInput = document.getElementById('timestampInput');
    const timestampUnitSelect = document.getElementById('timestampUnitSelect');
    const calendarDateInput = document.getElementById('calendarDateInput');
    const calendarTimeInput = document.getElementById('calendarTimeInput');
    const tzFormatSelect = document.getElementById('tzFormatSelect');
    const tzOffsetLabel = document.getElementById('tzOffsetLabel');
    const summaryFormula = document.getElementById('summaryFormula');
    const summarySub = document.getElementById('summarySub');
    const multiGrid = document.getElementById('multiUnitGrid');
    const liveEpochSeconds = document.getElementById('liveEpochSeconds');
    const resetBtn = document.getElementById('resetInputsBtn');
    const copyBtn = document.getElementById('copyResultBtn');

    setInterval(() => {
        liveEpochSeconds.textContent = Math.floor(Date.now() / 1000);
    }, 1000);

    function calcFromTimestamp() {
        const raw = timestampInput.value.trim();
        const unit = timestampUnitSelect.value;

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
            calendarDateInput.value = `${y}-${m}-${d}`;
            calendarTimeInput.value = `${hh}:${mm}:${ss}`;
            tzOffsetLabel.textContent = 'UTC (+0:00)';
        } else {
            const y = dateObj.getFullYear();
            const m = String(dateObj.getMonth() + 1).padStart(2, '0');
            const d = String(dateObj.getDate()).padStart(2, '0');
            const hh = String(dateObj.getHours()).padStart(2, '0');
            const mm = String(dateObj.getMinutes()).padStart(2, '0');
            const ss = String(dateObj.getSeconds()).padStart(2, '0');
            calendarDateInput.value = `${y}-${m}-${d}`;
            calendarTimeInput.value = `${hh}:${mm}:${ss}`;
            tzOffsetLabel.textContent = 'Local Time';
        }

        summaryFormula.textContent = `${raw} ${unit.toUpperCase()} = ${dateObj.toUTCString()}`;
        summarySub.textContent = `ISO-8601: ${dateObj.toISOString()}`;

        updateMultiGrid(dateObj, Math.floor(ms / 1000));
    }

    function calcFromCalendar() {
        const dStr = calendarDateInput.value;
        const tStr = calendarTimeInput.value || '00:00:00';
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
        const unit = timestampUnitSelect.value;

        if (unit === 's') timestampInput.value = sec;
        else if (unit === 'ms') timestampInput.value = ms;
        else if (unit === 'us') timestampInput.value = ms * 1000;

        summaryFormula.textContent = `${dateObj.toUTCString()} = ${sec}s`;
        summarySub.textContent = `Converted from calendar input`;

        updateMultiGrid(dateObj, sec);
    }

    function updateMultiGrid(dateObj, sec) {
        multiGrid.innerHTML = '';
        if (!dateObj || isNaN(dateObj.getTime())) return;

        const ms = dateObj.getTime();
        const items = [
            { label: 'UTC / GMT (RFC 2822)', val: dateObj.toUTCString() },
            { label: 'ISO 8601 / RFC 3339', val: dateObj.toISOString() },
            { label: 'Local Timezone', val: dateObj.toString().split(' (')[0] },
            { label: 'Epoch Seconds', val: sec.toString() },
            { label: 'Epoch Milliseconds', val: ms.toString() },
            { label: 'Day of the Year', val: getDayOfYear(dateObj).toString() }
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

    function getDayOfYear(d) {
        const start = new Date(d.getUTCFullYear(), 0, 0);
        const diff = d - start;
        const oneDay = 1000 * 60 * 60 * 24;
        return Math.floor(diff / oneDay);
    }

    window.setTimestamp = function(val) {
        timestampUnitSelect.value = 's';
        timestampInput.value = val;
        calcFromTimestamp();
    };

    window.setCustomDate = function(d, t) {
        calendarDateInput.value = d;
        calendarTimeInput.value = t;
        calcFromCalendar();
    };

    window.setTimestampNow = function() {
        timestampUnitSelect.value = 's';
        timestampInput.value = Math.floor(Date.now() / 1000);
        calcFromTimestamp();
    };

    timestampInput.addEventListener('input', calcFromTimestamp);
    timestampUnitSelect.addEventListener('change', calcFromTimestamp);
    calendarDateInput.addEventListener('input', calcFromCalendar);
    calendarTimeInput.addEventListener('input', calcFromCalendar);
    tzFormatSelect.addEventListener('change', calcFromTimestamp);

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
