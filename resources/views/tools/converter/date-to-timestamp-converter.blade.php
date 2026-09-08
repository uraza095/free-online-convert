@extends('layouts.app', ['title' => 'Date to Timestamp Converter - Convert Calendar Dates & Times to Epoch Seconds & Milliseconds', 'platforms' => $platforms])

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
    <h1>Date to Timestamp Converter</h1>

    <p class="tool-intro">
        Convert calendar dates, ISO-8601 strings, and local or UTC clock times into <strong>Unix Epoch Timestamps (Seconds, Milliseconds, Microseconds, and Hex Epoch)</strong>.
    </p>

    <ul class="tool-steps-list">
        <li>Select any calendar date and time (or choose UTC / Local time).</li>
        <li>Computes exact 10-digit seconds, 13-digit milliseconds, and ISO format strings.</li>
        <li>Click <strong>Copy Result</strong> to copy the epoch timestamp to clipboard.</li>
    </ul>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <a href="/date-to-timestamp-converter" class="tool-tab-link active"><i class="fas fa-calendar-alt"></i> Date to Timestamp</a>
            <a href="/timestamp-to-date-converter" class="tool-tab-link"><i class="fas fa-clock"></i> Timestamp to Date</a>
            <a href="/unix-timestamp-converter" class="tool-tab-link"><i class="fas fa-terminal"></i> Unix Timestamp</a>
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
                    Use Current Date & Time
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
                <!-- Calendar Date Input Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>Date & Time Input</span>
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
                        <button type="button" class="unit-chip" onclick="setCustomDate('1970-01-01', '00:00:00', true)">1970-01-01 (Epoch)</button>
                        <button type="button" class="unit-chip" onclick="setCustomDate('2000-01-01', '00:00:00')">2000-01-01 (Y2K)</button>
                        <button type="button" class="unit-chip" onclick="setCustomDate('2026-01-01', '00:00:00')">2026-01-01</button>
                        <button type="button" class="unit-chip" onclick="setCustomDate('2038-01-19', '03:14:07', true)">Y2038 Max</button>
                    </div>
                </div>

                <!-- Timestamp Output Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>Timestamp Result</span>
                        <span>Epoch Integer</span>
                    </div>

                    <input type="text" id="timestampInput" class="unit-input-field" value="1787407000" placeholder="e.g. 1787407000">

                    <select id="timestampUnitSelect" class="unit-select-field">
                        <option value="s" selected>Seconds (Standard 10-digit, e.g. 1787407000)</option>
                        <option value="ms">Milliseconds (13-digit, e.g. 1787407000000)</option>
                        <option value="us">Microseconds (16-digit)</option>
                        <option value="hex">Hexadecimal (e.g. 0x6A89B...)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setTimestamp(0)">0 (Epoch 1970)</button>
                        <button type="button" class="unit-chip" onclick="setTimestamp(1000000000)">1 Billion (2001)</button>
                        <button type="button" class="unit-chip" onclick="setTimestamp(2000000000)">2 Billion (2033)</button>
                        <button type="button" class="unit-chip" onclick="setTimestamp(2147483647)">2,147,483,647</button>
                    </div>
                </div>
            </div>

            <!-- Instant Multi-Unit Overview -->
            <div class="unit-all-conversions">
                <div class="unit-all-title">
                    <i class="fas fa-terminal" style="color: var(--tool-blue);"></i> All Equivalent Epoch Timestamp Representations:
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
        <h2>Converting Calendar Dates to Unix Epoch Timestamps</h2>
        <p>
            When converting a calendar date to a timestamp, the computer calculates the total duration in seconds between the specified date and <strong>January 1, 1970 00:00:00 UTC</strong>.
        </p>

        <div class="tool-callout tool-callout-blue">
            <strong>Timezone Sensitivity:</strong>
            Because timestamps represent absolute points in universal time (UTC), specifying whether your input date is in <strong>Local Time</strong> or <strong>UTC</strong> changes the resulting integer by your local timezone offset.
        </div>

        <h2>Programming Syntax to Convert Dates into Epoch Timestamps</h2>
        <table class="unit-table">
            <thead>
                <tr>
                    <th>Language / Runtime</th>
                    <th>Code Example (Date to Epoch Seconds)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>JavaScript / TypeScript</strong></td>
                    <td><code>Math.floor(new Date('2026-08-22T19:00:00Z').getTime() / 1000)</code></td>
                </tr>
                <tr>
                    <td><strong>PHP</strong></td>
                    <td><code>strtotime('2026-08-22 19:00:00 UTC')</code></td>
                </tr>
                <tr>
                    <td><strong>Python</strong></td>
                    <td><code>from datetime import datetime; int(datetime.fromisoformat('2026-08-22T19:00:00+00:00').timestamp())</code></td>
                </tr>
                <tr>
                    <td><strong>Go</strong></td>
                    <td><code>t, _ := time.Parse(time.RFC3339, "2026-08-22T19:00:00Z"); t.Unix()</code></td>
                </tr>
                <tr>
                    <td><strong>SQL (MySQL / Postgres)</strong></td>
                    <td><code>UNIX_TIMESTAMP('2026-08-22 19:00:00')</code></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const calendarDateInput = document.getElementById('calendarDateInput');
    const calendarTimeInput = document.getElementById('calendarTimeInput');
    const tzFormatSelect = document.getElementById('tzFormatSelect');
    const tzOffsetLabel = document.getElementById('tzOffsetLabel');
    const timestampInput = document.getElementById('timestampInput');
    const timestampUnitSelect = document.getElementById('timestampUnitSelect');
    const summaryFormula = document.getElementById('summaryFormula');
    const summarySub = document.getElementById('summarySub');
    const multiGrid = document.getElementById('multiUnitGrid');
    const liveEpochSeconds = document.getElementById('liveEpochSeconds');
    const resetBtn = document.getElementById('resetInputsBtn');
    const copyBtn = document.getElementById('copyResultBtn');

    setInterval(() => {
        liveEpochSeconds.textContent = Math.floor(Date.now() / 1000);
    }, 1000);

    function calcFromCalendar() {
        const dStr = calendarDateInput.value;
        const tStr = calendarTimeInput.value || '00:00:00';
        const isUtc = tzFormatSelect.value === 'utc';

        if (!dStr) return;

        let dateObj;
        if (isUtc) {
            dateObj = new Date(`${dStr}T${tStr}Z`);
            tzOffsetLabel.textContent = 'UTC (+0:00)';
        } else {
            dateObj = new Date(`${dStr}T${tStr}`);
            tzOffsetLabel.textContent = 'Local Time';
        }

        if (isNaN(dateObj.getTime())) return;

        const ms = dateObj.getTime();
        const sec = Math.floor(ms / 1000);
        const unit = timestampUnitSelect.value;

        if (unit === 's') timestampInput.value = sec;
        else if (unit === 'ms') timestampInput.value = ms;
        else if (unit === 'us') timestampInput.value = ms * 1000;
        else if (unit === 'hex') timestampInput.value = '0x' + sec.toString(16).toUpperCase();

        summaryFormula.textContent = `${dateObj.toUTCString()} = ${sec}s`;
        summarySub.textContent = `ISO-8601: ${dateObj.toISOString()}`;

        updateMultiGrid(dateObj, sec);
    }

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
        let num;
        if (unit === 'hex') {
            num = parseInt(raw.replace(/^0x/i, ''), 16);
        } else {
            num = parseFloat(raw);
        }

        if (isNaN(num)) return;

        if (unit === 's' || unit === 'hex') ms = num * 1000;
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
        updateMultiGrid(dateObj, Math.floor(ms / 1000));
    }

    function updateMultiGrid(dateObj, sec) {
        multiGrid.innerHTML = '';
        if (!dateObj || isNaN(dateObj.getTime())) return;

        const ms = dateObj.getTime();
        const items = [
            { label: 'Epoch Seconds (10-digit)', val: sec.toString() },
            { label: 'Epoch Milliseconds (13-digit)', val: ms.toString() },
            { label: 'Hexadecimal (0x)', val: '0x' + sec.toString(16).toUpperCase() },
            { label: 'UTC / GMT (RFC 2822)', val: dateObj.toUTCString() },
            { label: 'ISO-8601 / RFC 3339', val: dateObj.toISOString() },
            { label: 'Local Timezone', val: dateObj.toString().split(' (')[0] }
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

    window.setCustomDate = function(d, t, isUtc = false) {
        if (isUtc) tzFormatSelect.value = 'utc';
        calendarDateInput.value = d;
        calendarTimeInput.value = t;
        calcFromCalendar();
    };

    window.setTimestamp = function(val) {
        timestampUnitSelect.value = 's';
        timestampInput.value = val;
        calcFromTimestamp();
    };

    window.setTimestampNow = function() {
        const n = new Date();
        const y = n.getFullYear();
        const m = String(n.getMonth() + 1).padStart(2, '0');
        const d = String(n.getDate()).padStart(2, '0');
        const hh = String(n.getHours()).padStart(2, '0');
        const mm = String(n.getMinutes()).padStart(2, '0');
        const ss = String(n.getSeconds()).padStart(2, '0');
        calendarDateInput.value = `${y}-${m}-${d}`;
        calendarTimeInput.value = `${hh}:${mm}:${ss}`;
        calcFromCalendar();
    };

    calendarDateInput.addEventListener('input', calcFromCalendar);
    calendarTimeInput.addEventListener('input', calcFromCalendar);
    tzFormatSelect.addEventListener('change', calcFromCalendar);
    timestampInput.addEventListener('input', calcFromTimestamp);
    timestampUnitSelect.addEventListener('change', calcFromCalendar);

    resetBtn.addEventListener('click', () => {
        setTimestampNow();
    });

    copyBtn.addEventListener('click', () => {
        const text = timestampInput.value;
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
