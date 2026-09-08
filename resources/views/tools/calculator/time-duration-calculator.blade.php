@extends('layouts.app', ['title' => 'Time Duration Calculator - Elapsed Time, Work Shifts & Interval Tracking', 'platforms' => $platforms])

@section('content')
<style>
    .durCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .durCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .durCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(168, 85, 247, 0.15) 0%, rgba(147, 51, 234, 0.15) 100%);
        color: #9333ea;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .durCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .durCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .durCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .durTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .durTabBtn {
        background: none;
        border: none;
        font-size: 13.5px;
        font-weight: 800;
        color: #64748b;
        padding: 8px 16px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.15s;
    }
    .durTabBtn.active {
        background: #f3e8ff;
        color: #9333ea;
    }

    /* Forms */
    .durFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .durField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .durField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .durInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .durInput:focus {
        outline: none;
        border-color: #9333ea;
        box-shadow: 0 0 0 3px rgba(147, 51, 234, 0.15);
    }

    /* Result Banner */
    .durHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resDurBig {
        font-size: 38px;
        font-weight: 900;
        color: #c084fc;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .durStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .durStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .durStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .durStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .durGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .durGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="durCalcWrap">
    <div class="durCalcHeader">
        <div class="durCalcBadge"><i class="fas fa-stopwatch-20"></i> Timestamp Elapsed Time & Work Shifts</div>
        <h1 class="durCalcTitle">Time Duration Calculator</h1>
        <p class="durCalcSub">Calculate exact elapsed duration between dates and times, compute work hours minus unpaid lunch breaks, and determine gross earnings.</p>
    </div>

    <div class="durCalcCard">
        <!-- Tabs -->
        <div class="durTabs">
            <button type="button" class="durTabBtn active" id="tabTimestampBtn"><i class="fas fa-calendar-check"></i> Date & Time Elapsed Span</button>
            <button type="button" class="durTabBtn" id="tabWorkShiftBtn"><i class="fas fa-briefcase"></i> Work Shift & Break Deduction</button>
        </div>

        <!-- Mode 1: Timestamp Span -->
        <div id="modeTimestamp">
            <div class="durFormGrid">
                <div class="durField">
                    <label for="startDateTime"><i class="fas fa-play" style="color: #10b981;"></i> Start Date & Time:</label>
                    <input type="datetime-local" id="startDateTime" class="durInput">
                </div>

                <div class="durField">
                    <label for="endDateTime"><i class="fas fa-flag-checkered" style="color: #ef4444;"></i> End Date & Time:</label>
                    <input type="datetime-local" id="endDateTime" class="durInput">
                </div>
            </div>
        </div>

        <!-- Mode 2: Work Shift & Break Deduction -->
        <div id="modeWorkShift" style="display: none;">
            <div class="durFormGrid">
                <div class="durField">
                    <label for="wsStart"><i class="fas fa-clock" style="color: #10b981;"></i> Shift Start:</label>
                    <input type="time" id="wsStart" class="durInput" value="08:30">
                </div>

                <div class="durField">
                    <label for="wsEnd"><i class="fas fa-clock" style="color: #ef4444;"></i> Shift End:</label>
                    <input type="time" id="wsEnd" class="durInput" value="17:00">
                </div>

                <div class="durField">
                    <label for="wsBreak"><i class="fas fa-mug-hot" style="color: #ea580c;"></i> Break Deduction (Mins):</label>
                    <input type="number" id="wsBreak" class="durInput" value="45" min="0">
                </div>

                <div class="durField">
                    <label for="wsPayRate"><i class="fas fa-dollar-sign" style="color: #10b981;"></i> Hourly Pay Rate ($/hr):</label>
                    <input type="number" id="wsPayRate" class="durInput" value="25" min="0" step="any">
                </div>
            </div>
        </div>

        <!-- Hero Result Card -->
        <div class="durHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroResLbl">Total Elapsed Time</div>
            <div class="resDurBig" id="resDurBig">1d 4h 30m</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Equivalent to 28.50 decimal hours</div>
        </div>

        <!-- Stats Grid -->
        <div class="durStatsGrid">
            <div class="durStatBox">
                <div class="durStatLbl">Decimal Hours</div>
                <div class="durStatVal" id="stDecHours" style="color: #9333ea;">28.50 hrs</div>
            </div>
            <div class="durStatBox">
                <div class="durStatLbl">Total Minutes</div>
                <div class="durStatVal" id="stTotMinutes">1,710 mins</div>
            </div>
            <div class="durStatBox">
                <div class="durStatLbl">Total Seconds</div>
                <div class="durStatVal" id="stTotSeconds">102,600 s</div>
            </div>
            <div class="durStatBox">
                <div class="durStatLbl" id="stCustomLbl">Gross Earnings</div>
                <div class="durStatVal" id="stCustomVal" style="color: #10b981;">$712.50</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="durGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #9333ea;"></i> Elapsed Duration Applications</h4>
            <ul class="durGuideList">
                <li><strong>Work & Timesheets:</strong> Total work hours are calculated as $(\text{Shift End} - \text{Shift Start}) - \text{Unpaid Breaks}$. Multiplying net decimal hours by wage yields gross pay.</li>
                <li><strong>Overnight Spans:</strong> Automatically calculates spans across calendar days and midnight crossing.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabTimestampBtn = document.getElementById('tabTimestampBtn');
    const tabWorkShiftBtn = document.getElementById('tabWorkShiftBtn');
    const modeTimestamp = document.getElementById('modeTimestamp');
    const modeWorkShift = document.getElementById('modeWorkShift');

    const startDateTime = document.getElementById('startDateTime');
    const endDateTime = document.getElementById('endDateTime');

    const wsStart = document.getElementById('wsStart');
    const wsEnd = document.getElementById('wsEnd');
    const wsBreak = document.getElementById('wsBreak');
    const wsPayRate = document.getElementById('wsPayRate');

    const heroResLbl = document.getElementById('heroResLbl');
    const resDurBig = document.getElementById('resDurBig');
    const resSummary = document.getElementById('resSummary');

    const stDecHours = document.getElementById('stDecHours');
    const stTotMinutes = document.getElementById('stTotMinutes');
    const stTotSeconds = document.getElementById('stTotSeconds');
    const stCustomLbl = document.getElementById('stCustomLbl');
    const stCustomVal = document.getElementById('stCustomVal');

    // Default datetime values
    const now = new Date();
    const future = new Date(now.getTime() + (28.5 * 3600 * 1000));

    function toLocalISO(d) {
        const offset = d.getTimezoneOffset() * 60000;
        return new Date(d.getTime() - offset).toISOString().slice(0, 16);
    }

    startDateTime.value = toLocalISO(now);
    endDateTime.value = toLocalISO(future);

    let activeTab = 'timestamp';

    function setTab(tab) {
        activeTab = tab;
        if (tab === 'timestamp') {
            tabTimestampBtn.classList.add('active');
            tabWorkShiftBtn.classList.remove('active');
            modeTimestamp.style.display = 'block';
            modeWorkShift.style.display = 'none';
            heroResLbl.textContent = 'Total Elapsed Time';
            stCustomLbl.textContent = 'Day Equivalence';
            calcTimestamp();
        } else {
            tabWorkShiftBtn.classList.add('active');
            tabTimestampBtn.classList.remove('active');
            modeWorkShift.style.display = 'block';
            modeTimestamp.style.display = 'none';
            heroResLbl.textContent = 'Net Paid Work Duration';
            stCustomLbl.textContent = 'Estimated Gross Pay';
            calcWorkShift();
        }
    }

    tabTimestampBtn.onclick = () => setTab('timestamp');
    tabWorkShiftBtn.onclick = () => setTab('workshift');

    function formatDurationOutput(totalSec, isWorkShift = false) {
        const isNeg = totalSec < 0;
        const absSec = Math.abs(totalSec);

        const days = Math.floor(absSec / 86400);
        const hrs = Math.floor((absSec % 86400) / 3600);
        const mins = Math.floor((absSec % 3600) / 60);
        const secs = absSec % 60;

        let strParts = [];
        if (days > 0) strParts.push(`${days}d`);
        if (hrs > 0 || days > 0) strParts.push(`${hrs}h`);
        strParts.push(`${mins}m`);
        if (secs > 0 || strParts.length === 0) strParts.push(`${secs}s`);

        resDurBig.textContent = (isNeg ? '-' : '') + strParts.join(' ');

        const decHours = totalSec / 3600;
        const totMins = totalSec / 60;

        resSummary.textContent = `Equivalent to ${decHours.toFixed(4)} decimal hours`;
        stDecHours.textContent = `${decHours.toFixed(2)} hrs`;
        stTotMinutes.textContent = `${totMins.toLocaleString(undefined, {maximumFractionDigits: 1})} mins`;
        stTotSeconds.textContent = `${totalSec.toLocaleString()} s`;

        if (isWorkShift) {
            const rate = parseFloat(wsPayRate.value) || 0;
            const gross = Math.max(0, decHours) * rate;
            stCustomVal.textContent = `$${gross.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
        } else {
            stCustomVal.textContent = `${(totalSec / 86400).toFixed(2)} Days`;
        }
    }

    function calcTimestamp() {
        const sVal = startDateTime.value;
        const eVal = endDateTime.value;
        if (!sVal || !eVal) return;

        const d1 = new Date(sVal);
        const d2 = new Date(eVal);

        const totalSec = Math.round((d2 - d1) / 1000);
        formatDurationOutput(totalSec, false);
    }

    function calcWorkShift() {
        const sVal = wsStart.value;
        const eVal = wsEnd.value;
        const breakMins = parseInt(wsBreak.value) || 0;

        if (!sVal || !eVal) return;

        const [sh, sm] = sVal.split(':').map(Number);
        const [eh, em] = eVal.split(':').map(Number);

        let secStart = (sh * 3600) + (sm * 60);
        let secEnd = (eh * 3600) + (em * 60);

        if (secEnd < secStart) {
            secEnd += 86400; // Cross midnight
        }

        let netSec = (secEnd - secStart) - (breakMins * 60);
        if (netSec < 0) netSec = 0;

        formatDurationOutput(netSec, true);
    }

    [startDateTime, endDateTime].forEach(el => el.addEventListener('input', calcTimestamp));
    [wsStart, wsEnd, wsBreak, wsPayRate].forEach(el => el.addEventListener('input', calcWorkShift));

    calcTimestamp();
});
</script>
@endsection
