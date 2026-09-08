@extends('layouts.app', ['title' => 'Time Zone Converter - Compare & Convert Global World Clocks and Timezones', 'platforms' => $platforms])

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

.unit-all-city {
    font-weight: 700;
    color: var(--tool-text-dark);
    display: flex;
    justify-content: space-between;
}

.unit-all-time {
    font-weight: 700;
    color: var(--tool-blue);
    font-size: 14px;
}

.unit-all-diff {
    font-size: 11px;
    color: var(--tool-text-muted);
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
    <h1>Time Zone Converter</h1>

    <p class="tool-intro">
        Convert meeting times and compare global world clocks across <strong>UTC/GMT, Eastern (EST/EDT), Pacific (PST/PDT), Central European (CET/CEST), India (IST), Gulf (GST), Japan (JST), and Sydney (AEST)</strong> with live local daylight saving adjustments.
    </p>

    <ul class="tool-steps-list">
        <li>Select any date, time, and location in either time zone box.</li>
        <li>Computes exact meeting overlap, international date line crossings, and hour offsets.</li>
        <li>Click <strong>Copy Result</strong> to copy formatted time conversion to clipboard.</li>
    </ul>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <a href="/time-zone-converter" class="tool-tab-link active"><i class="fas fa-globe"></i> Time Zone Converter</a>
            <a href="/unit-converter" class="tool-tab-link"><i class="fas fa-cubes"></i> Unit Converter</a>
        </div>

        <div class="tool-converter-body">
            <!-- Result Summary Card -->
            <div class="unit-result-summary">
                <div>
                    <div class="unit-result-text" id="summaryFormula">Loading World Clocks...</div>
                    <div class="unit-formula-text" id="summarySub">Coordinated Universal Time (UTC) reference offset</div>
                </div>
                <button type="button" class="tool-btn tool-btn-copy" id="copyResultBtn">
                    <i class="fas fa-copy"></i> Copy Result
                </button>
            </div>

            <!-- Two-Way Input Grid -->
            <div class="unit-grid-layout">
                <!-- From Time Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>From Time Zone</span>
                        <span id="fromOffsetLabel">UTC</span>
                    </div>

                    <div class="time-inputs-cluster">
                        <input type="date" id="fromDateInput" class="unit-input-field" style="flex: 1.2;">
                        <input type="time" id="fromTimeInput" class="unit-input-field" value="09:00" style="flex: 0.8;">
                    </div>

                    <select id="fromTzSelect" class="unit-select-field">
                        <option value="America/New_York" selected>New York (EST/EDT, UTC-5 / UTC-4)</option>
                        <option value="America/Los_Angeles">Los Angeles (PST/PDT, UTC-8 / UTC-7)</option>
                        <option value="America/Chicago">Chicago (CST/CDT, UTC-6 / UTC-5)</option>
                        <option value="Europe/London">London (GMT/BST, UTC+0 / UTC+1)</option>
                        <option value="UTC">Coordinated Universal Time (UTC, +0:00)</option>
                        <option value="Europe/Paris">Paris / Berlin (CET/CEST, UTC+1 / UTC+2)</option>
                        <option value="Asia/Dubai">Dubai (GST, UTC+4:00)</option>
                        <option value="Asia/Karachi">Karachi / Islamabad (PKT, UTC+5:00)</option>
                        <option value="Asia/Kolkata">New Delhi / Mumbai (IST, UTC+5:30)</option>
                        <option value="Asia/Singapore">Singapore / Hong Kong (SGT/HKT, UTC+8:00)</option>
                        <option value="Asia/Tokyo">Tokyo (JST, UTC+9:00)</option>
                        <option value="Australia/Sydney">Sydney (AEST/AEDT, UTC+10 / UTC+11)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setTime('09:00')">9:00 AM (Morning)</button>
                        <button type="button" class="unit-chip" onclick="setTime('12:00')">12:00 PM (Noon)</button>
                        <button type="button" class="unit-chip" onclick="setTime('15:00')">3:00 PM (Afternoon)</button>
                        <button type="button" class="unit-chip" onclick="setNow()">Set Current Time</button>
                    </div>
                </div>

                <!-- To Time Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>To Time Zone</span>
                        <span id="toOffsetLabel">UTC+1</span>
                    </div>

                    <div class="time-inputs-cluster">
                        <input type="date" id="toDateInput" class="unit-input-field" style="flex: 1.2;">
                        <input type="time" id="toTimeInput" class="unit-input-field" style="flex: 0.8;">
                    </div>

                    <select id="toTzSelect" class="unit-select-field">
                        <option value="America/New_York">New York (EST/EDT, UTC-5 / UTC-4)</option>
                        <option value="America/Los_Angeles">Los Angeles (PST/PDT, UTC-8 / UTC-7)</option>
                        <option value="America/Chicago">Chicago (CST/CDT, UTC-6 / UTC-5)</option>
                        <option value="Europe/London" selected>London (GMT/BST, UTC+0 / UTC+1)</option>
                        <option value="UTC">Coordinated Universal Time (UTC, +0:00)</option>
                        <option value="Europe/Paris">Paris / Berlin (CET/CEST, UTC+1 / UTC+2)</option>
                        <option value="Asia/Dubai">Dubai (GST, UTC+4:00)</option>
                        <option value="Asia/Karachi">Karachi / Islamabad (PKT, UTC+5:00)</option>
                        <option value="Asia/Kolkata">New Delhi / Mumbai (IST, UTC+5:30)</option>
                        <option value="Asia/Singapore">Singapore / Hong Kong (SGT/HKT, UTC+8:00)</option>
                        <option value="Asia/Tokyo">Tokyo (JST, UTC+9:00)</option>
                        <option value="Australia/Sydney">Sydney (AEST/AEDT, UTC+10 / UTC+11)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setTargetTz('Europe/London')">London (GMT)</button>
                        <button type="button" class="unit-chip" onclick="setTargetTz('Asia/Dubai')">Dubai (GST)</button>
                        <button type="button" class="unit-chip" onclick="setTargetTz('Asia/Tokyo')">Tokyo (JST)</button>
                        <button type="button" class="unit-chip" onclick="setTargetTz('Australia/Sydney')">Sydney (AEST)</button>
                    </div>
                </div>
            </div>

            <!-- Swap Button -->
            <div class="unit-swap-row">
                <button type="button" class="unit-swap-btn" id="swapUnitsBtn" title="Swap Time Zones">
                    <i class="fas fa-exchange-alt"></i>
                </button>
            </div>

            <!-- Instant Multi-Unit Overview -->
            <div class="unit-all-conversions">
                <div class="unit-all-title">
                    <i class="fas fa-clock" style="color: var(--tool-blue);"></i> Converted Time Across Major World Financial Centers:
                </div>
                <div class="unit-all-grid" id="multiUnitGrid">
                    <!-- Populated dynamically via JS -->
                </div>
            </div>

            <!-- Bottom Actions -->
            <div class="tool-toolbar">
                <div style="font-size: 12.5px; color: #64748b;">
                    <i class="fas fa-shield-halved" style="color: #10b981;"></i> 100% Client-side IANA Time Zone Engine
                </div>
                <button type="button" class="tool-btn tool-btn-clear" id="resetInputsBtn">
                    <i class="fas fa-rotate-left"></i> Reset
                </button>
            </div>
        </div>
    </div>

    <!-- Educational Guide -->
    <div class="tool-article">
        <h2>Global Time Zone & Daylight Saving Mathematics</h2>
        <p>
            The Earth is partitioned longitudinally into 24 standard 15-degree hourly time zones relative to the Prime Meridian at the Royal Observatory in Greenwich, London, known as <strong>Coordinated Universal Time (UTC)</strong>.
        </p>

        <div class="tool-callout tool-callout-blue">
            <strong>Meeting Planning Rule:</strong>
            When scheduling across borders, remember that some regions observe Daylight Saving Time (DST) while others (like Japan, India, and the UAE) maintain fixed standard offsets year-round.
        </div>

        <h2>Standard World Time Zone Reference Table</h2>
        <table class="unit-table">
            <thead>
                <tr>
                    <th>Region / City</th>
                    <th>Standard Abbreviation</th>
                    <th>Standard Offset</th>
                    <th>Daylight Offset (DST)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>San Francisco / LA</strong></td>
                    <td>PST / PDT</td>
                    <td>UTC-8</td>
                    <td>UTC-7</td>
                </tr>
                <tr>
                    <td><strong>New York / Toronto</strong></td>
                    <td>EST / EDT</td>
                    <td>UTC-5</td>
                    <td>UTC-4</td>
                </tr>
                <tr>
                    <td><strong>London / Dublin</strong></td>
                    <td>GMT / BST</td>
                    <td>UTC+0</td>
                    <td>UTC+1</td>
                </tr>
                <tr>
                    <td><strong>Paris / Berlin / Rome</strong></td>
                    <td>CET / CEST</td>
                    <td>UTC+1</td>
                    <td>UTC+2</td>
                </tr>
                <tr>
                    <td><strong>Dubai / Abu Dhabi</strong></td>
                    <td>GST</td>
                    <td>UTC+4</td>
                    <td>No DST (Fixed)</td>
                </tr>
                <tr>
                    <td><strong>Karachi / Islamabad</strong></td>
                    <td>PKT</td>
                    <td>UTC+5</td>
                    <td>No DST (Fixed)</td>
                </tr>
                <tr>
                    <td><strong>Mumbai / New Delhi</strong></td>
                    <td>IST</td>
                    <td>UTC+5:30</td>
                    <td>No DST (Fixed)</td>
                </tr>
                <tr>
                    <td><strong>Singapore / Beijing</strong></td>
                    <td>SGT / CST</td>
                    <td>UTC+8</td>
                    <td>No DST (Fixed)</td>
                </tr>
                <tr>
                    <td><strong>Tokyo / Seoul</strong></td>
                    <td>JST / KST</td>
                    <td>UTC+9</td>
                    <td>No DST (Fixed)</td>
                </tr>
                <tr>
                    <td><strong>Sydney / Melbourne</strong></td>
                    <td>AEST / AEDT</td>
                    <td>UTC+10</td>
                    <td>UTC+11</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
const majorCities = [
    { name: 'New York', tz: 'America/New_York' },
    { name: 'San Francisco', tz: 'America/Los_Angeles' },
    { name: 'London', tz: 'Europe/London' },
    { name: 'Paris / Berlin', tz: 'Europe/Paris' },
    { name: 'Dubai', tz: 'Asia/Dubai' },
    { name: 'Islamabad / Karachi', tz: 'Asia/Karachi' },
    { name: 'New Delhi / Mumbai', tz: 'Asia/Kolkata' },
    { name: 'Singapore', tz: 'Asia/Singapore' },
    { name: 'Tokyo', tz: 'Asia/Tokyo' },
    { name: 'Sydney', tz: 'Australia/Sydney' }
];

document.addEventListener('DOMContentLoaded', function() {
    const fromDate = document.getElementById('fromDateInput');
    const fromTime = document.getElementById('fromTimeInput');
    const toDate = document.getElementById('toDateInput');
    const toTime = document.getElementById('toTimeInput');
    const fromTz = document.getElementById('fromTzSelect');
    const toTz = document.getElementById('toTzSelect');
    const fromOffsetLabel = document.getElementById('fromOffsetLabel');
    const toOffsetLabel = document.getElementById('toOffsetLabel');
    const summaryFormula = document.getElementById('summaryFormula');
    const summarySub = document.getElementById('summarySub');
    const multiGrid = document.getElementById('multiUnitGrid');
    const swapBtn = document.getElementById('swapUnitsBtn');
    const resetBtn = document.getElementById('resetInputsBtn');
    const copyBtn = document.getElementById('copyResultBtn');

    // Init with today's date
    const now = new Date();
    const yyyy = now.getFullYear();
    const mm = String(now.getMonth() + 1).padStart(2, '0');
    const dd = String(now.getDate()).padStart(2, '0');
    fromDate.value = `${yyyy}-${mm}-${dd}`;

    function getTzParts(dateObj, timeZone) {
        const formatter = new Intl.DateTimeFormat('en-US', {
            timeZone: timeZone,
            year: 'numeric',
            month: '2-digit',
            day: '2-digit',
            hour: '2-digit',
            minute: '2-digit',
            hour12: false,
            timeZoneName: 'short'
        });
        const parts = formatter.formatToParts(dateObj);
        const map = {};
        parts.forEach(p => map[p.type] = p.value);
        return map;
    }

    function createDateFromTz(dateStr, timeStr, timeZone) {
        if (!dateStr || !timeStr) return null;
        // Parse approximate UTC timestamp then calibrate against local timezone
        const [y, m, d] = dateStr.split('-').map(Number);
        const [h, min] = timeStr.split(':').map(Number);

        // Reference UTC
        let guessUtc = new Date(Date.UTC(y, m - 1, d, h, min, 0));
        let p = getTzParts(guessUtc, timeZone);
        let actualLocal = new Date(Date.UTC(Number(p.year), Number(p.month) - 1, Number(p.day), Number(p.hour), Number(p.minute), 0));
        let diffMs = guessUtc.getTime() - actualLocal.getTime();
        return new Date(guessUtc.getTime() + diffMs);
    }

    function calcFromTo() {
        const dStr = fromDate.value;
        const tStr = fromTime.value;
        const fromZone = fromTz.value;
        const toZone = toTz.value;

        if (!dStr || !tStr) return;

        const dateObj = createDateFromTz(dStr, tStr, fromZone);
        if (!dateObj) return;

        const toParts = getTzParts(dateObj, toZone);
        const fromParts = getTzParts(dateObj, fromZone);

        toDate.value = `${toParts.year}-${toParts.month}-${toParts.day}`;
        toTime.value = `${toParts.hour}:${toParts.minute}`;

        fromOffsetLabel.textContent = fromParts.timeZoneName;
        toOffsetLabel.textContent = toParts.timeZoneName;

        const formattedFromTime = new Intl.DateTimeFormat('en-US', {
            timeZone: fromZone,
            weekday: 'short',
            month: 'short',
            day: 'numeric',
            hour: 'numeric',
            minute: '2-digit',
            hour12: true,
            timeZoneName: 'short'
        }).format(dateObj);

        const formattedToTime = new Intl.DateTimeFormat('en-US', {
            timeZone: toZone,
            weekday: 'short',
            month: 'short',
            day: 'numeric',
            hour: 'numeric',
            minute: '2-digit',
            hour12: true,
            timeZoneName: 'short'
        }).format(dateObj);

        summaryFormula.textContent = `${formattedFromTime} = ${formattedToTime}`;
        summarySub.textContent = `Live time translation between ${fromZone.split('/')[1] || fromZone} and ${toZone.split('/')[1] || toZone}`;

        updateMultiGrid(dateObj, fromZone);
    }

    function calcToFrom() {
        const dStr = toDate.value;
        const tStr = toTime.value;
        const fromZone = fromTz.value;
        const toZone = toTz.value;

        if (!dStr || !tStr) return;

        const dateObj = createDateFromTz(dStr, tStr, toZone);
        if (!dateObj) return;

        const fromParts = getTzParts(dateObj, fromZone);
        const toParts = getTzParts(dateObj, toZone);

        fromDate.value = `${fromParts.year}-${fromParts.month}-${fromParts.day}`;
        fromTime.value = `${fromParts.hour}:${fromParts.minute}`;

        fromOffsetLabel.textContent = fromParts.timeZoneName;
        toOffsetLabel.textContent = toParts.timeZoneName;

        const formattedFromTime = new Intl.DateTimeFormat('en-US', {
            timeZone: fromZone,
            weekday: 'short',
            month: 'short',
            day: 'numeric',
            hour: 'numeric',
            minute: '2-digit',
            hour12: true,
            timeZoneName: 'short'
        }).format(dateObj);

        const formattedToTime = new Intl.DateTimeFormat('en-US', {
            timeZone: toZone,
            weekday: 'short',
            month: 'short',
            day: 'numeric',
            hour: 'numeric',
            minute: '2-digit',
            hour12: true,
            timeZoneName: 'short'
        }).format(dateObj);

        summaryFormula.textContent = `${formattedFromTime} = ${formattedToTime}`;
        updateMultiGrid(dateObj, fromZone);
    }

    function updateMultiGrid(dateObj, activeZone) {
        multiGrid.innerHTML = '';
        if (!dateObj) return;

        majorCities.forEach(city => {
            const timeStr = new Intl.DateTimeFormat('en-US', {
                timeZone: city.tz,
                weekday: 'short',
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            }).format(dateObj);

            const tzName = new Intl.DateTimeFormat('en-US', {
                timeZone: city.tz,
                timeZoneName: 'short'
            }).formatToParts(dateObj).find(p => p.type === 'timeZoneName')?.value || '';

            const card = document.createElement('div');
            card.className = 'unit-all-card';
            card.innerHTML = `
                <div class="unit-all-city">
                    <span>${city.name}</span>
                    <span style="font-size: 11px; font-weight: 600; color: #64748b;">${tzName}</span>
                </div>
                <div class="unit-all-time">${timeStr}</div>
            `;
            multiGrid.appendChild(card);
        });
    }

    window.setTime = function(t) {
        fromTime.value = t;
        calcFromTo();
    };

    window.setNow = function() {
        const n = new Date();
        const hh = String(n.getHours()).padStart(2, '0');
        const min = String(n.getMinutes()).padStart(2, '0');
        fromTime.value = `${hh}:${min}`;
        calcFromTo();
    };

    window.setTargetTz = function(tz) {
        toTz.value = tz;
        calcFromTo();
    };

    fromDate.addEventListener('input', calcFromTo);
    fromTime.addEventListener('input', calcFromTo);
    toDate.addEventListener('input', calcToFrom);
    toTime.addEventListener('input', calcToFrom);
    fromTz.addEventListener('change', calcFromTo);
    toTz.addEventListener('change', calcFromTo);

    swapBtn.addEventListener('click', () => {
        const temp = fromTz.value;
        fromTz.value = toTz.value;
        toTz.value = temp;
        calcFromTo();
    });

    resetBtn.addEventListener('click', () => {
        fromTime.value = '09:00';
        calcFromTo();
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
    calcFromTo();
});
</script>
@endpush
@endsection
