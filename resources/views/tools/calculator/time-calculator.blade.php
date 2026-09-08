@extends('layouts.app', ['title' => 'Time Calculator - Add, Subtract & Calculate Hours and Minutes', 'platforms' => $platforms])

@section('content')
<style>
    .timeCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .timeCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .timeCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.15) 0%, rgba(5, 150, 105, 0.15) 100%);
        color: #059669;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .timeCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .timeCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .timeCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .timeTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .timeTabBtn {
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
    .timeTabBtn.active {
        background: #ecfdf5;
        color: #059669;
    }

    /* Time Inputs Layout */
    .timeInputRow {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
    }
    .timeUnitGroup {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .tInput {
        width: 75px;
        height: 48px;
        text-align: center;
        font-size: 19px;
        font-weight: 800;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        background: #ffffff;
        color: #0f172a;
    }
    .tInput:focus {
        outline: none;
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }
    .tColon {
        font-size: 22px;
        font-weight: 900;
        color: #94a3b8;
    }
    .tOpSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 18px;
        font-weight: 900;
        background: #ffffff;
        color: #059669;
        cursor: pointer;
    }

    /* Result Banner */
    .timeHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resTimeBig {
        font-size: 40px;
        font-weight: 900;
        color: #34d399;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .timeStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .timeStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .timeStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .timeStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .timeGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .timeGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="timeCalcWrap">
    <div class="timeCalcHeader">
        <div class="timeCalcBadge"><i class="fas fa-clock"></i> Hours, Minutes & Seconds Arithmetic</div>
        <h1 class="timeCalcTitle">Time Calculator</h1>
        <p class="timeCalcSub">Add or subtract time durations in hours, minutes, and seconds, calculate time spans between clock times, and convert time to decimal hours.</p>
    </div>

    <div class="timeCalcCard">
        <!-- Tabs -->
        <div class="timeTabs">
            <button type="button" class="timeTabBtn active" id="tabAddSubBtn"><i class="fas fa-plus-minus"></i> Add / Subtract Time (HH:MM:SS)</button>
            <button type="button" class="timeTabBtn" id="tabDurationBtn"><i class="fas fa-stopwatch"></i> Clock Time Span (Start &rarr; End)</button>
            <button type="button" class="timeTabBtn" id="tabDecimalBtn"><i class="fas fa-arrow-right-arrow-left"></i> Time &harr; Decimal Hours</button>
        </div>

        <!-- Mode 1: Add / Subtract -->
        <div id="modeAddSub">
            <div class="timeInputRow">
                <!-- Time 1 -->
                <div class="timeUnitGroup">
                    <input type="number" id="h1" class="tInput" value="3" placeholder="HH" min="0">
                    <span class="tColon">:</span>
                    <input type="number" id="m1" class="tInput" value="45" placeholder="MM" min="0" max="59">
                    <span class="tColon">:</span>
                    <input type="number" id="s1" class="tInput" value="30" placeholder="SS" min="0" max="59">
                </div>

                <!-- Operator -->
                <div>
                    <select id="timeOp" class="tOpSelect">
                        <option value="add" selected>&plus;</option>
                        <option value="sub">&minus;</option>
                    </select>
                </div>

                <!-- Time 2 -->
                <div class="timeUnitGroup">
                    <input type="number" id="h2" class="tInput" value="2" placeholder="HH" min="0">
                    <span class="tColon">:</span>
                    <input type="number" id="m2" class="tInput" value="25" placeholder="MM" min="0" max="59">
                    <span class="tColon">:</span>
                    <input type="number" id="s2" class="tInput" value="45" placeholder="SS" min="0" max="59">
                </div>
            </div>
        </div>

        <!-- Mode 2: Duration Between Clock Times -->
        <div id="modeDuration" style="display: none;">
            <div class="timeInputRow">
                <div style="display: flex; flex-direction: column; gap: 4px;">
                    <label style="font-size: 12px; font-weight: 800; color: #475569;">Start Time:</label>
                    <input type="time" id="clockStart" class="tInput" value="09:15" style="width: 140px;" step="1">
                </div>
                <span style="font-size: 20px; font-weight: 900; color: #059669; margin-top: 18px;">&rarr;</span>
                <div style="display: flex; flex-direction: column; gap: 4px;">
                    <label style="font-size: 12px; font-weight: 800; color: #475569;">End Time:</label>
                    <input type="time" id="clockEnd" class="tInput" value="17:45" style="width: 140px;" step="1">
                </div>
            </div>
        </div>

        <!-- Mode 3: Time <-> Decimal -->
        <div id="modeDecimal" style="display: none;">
            <div class="timeInputRow">
                <div style="display: flex; flex-direction: column; gap: 4px;">
                    <label style="font-size: 12px; font-weight: 800; color: #475569;">Enter Decimal Hours:</label>
                    <input type="number" id="decHoursInput" class="tInput" value="7.75" step="any" style="width: 160px;">
                </div>
            </div>
        </div>

        <!-- Result Banner -->
        <div class="timeHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroResLbl">Computed Duration</div>
            <div class="resTimeBig" id="resTimeBig">6h 11m 15s</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Equivalent to 6.1875 decimal hours</div>
        </div>

        <!-- Metrics Grid -->
        <div class="timeStatsGrid">
            <div class="timeStatBox">
                <div class="timeStatLbl">Decimal Hours</div>
                <div class="timeStatVal" id="stDecHours" style="color: #059669;">6.1875 hrs</div>
            </div>
            <div class="timeStatBox">
                <div class="timeStatLbl">Total Minutes</div>
                <div class="timeStatVal" id="stTotMinutes">371.25 mins</div>
            </div>
            <div class="timeStatBox">
                <div class="timeStatLbl">Total Seconds</div>
                <div class="timeStatVal" id="stTotSeconds">22,275 secs</div>
            </div>
            <div class="timeStatBox">
                <div class="timeStatLbl">Fraction of a 24h Day</div>
                <div class="timeStatVal" id="stDayFraction">25.78%</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="timeGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #059669;"></i> Time Calculations Overview</h4>
            <ul class="timeGuideList">
                <li><strong>Sexagesimal (Base-60) Arithmetic:</strong> Time calculations convert hours to minutes ($\times 60$) and seconds ($\times 3600$), resolve arithmetic carryovers, and normalize results.</li>
                <li><strong>Decimal Hours Formula:</strong> $\text{Decimal Hours} = \text{Hours} + \frac{\text{Minutes}}{60} + \frac{\text{Seconds}}{3600}$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabAddSubBtn = document.getElementById('tabAddSubBtn');
    const tabDurationBtn = document.getElementById('tabDurationBtn');
    const tabDecimalBtn = document.getElementById('tabDecimalBtn');

    const modeAddSub = document.getElementById('modeAddSub');
    const modeDuration = document.getElementById('modeDuration');
    const modeDecimal = document.getElementById('modeDecimal');

    const h1 = document.getElementById('h1');
    const m1 = document.getElementById('m1');
    const s1 = document.getElementById('s1');
    const timeOp = document.getElementById('timeOp');
    const h2 = document.getElementById('h2');
    const m2 = document.getElementById('m2');
    const s2 = document.getElementById('s2');

    const clockStart = document.getElementById('clockStart');
    const clockEnd = document.getElementById('clockEnd');
    const decHoursInput = document.getElementById('decHoursInput');

    const heroResLbl = document.getElementById('heroResLbl');
    const resTimeBig = document.getElementById('resTimeBig');
    const resSummary = document.getElementById('resSummary');

    const stDecHours = document.getElementById('stDecHours');
    const stTotMinutes = document.getElementById('stTotMinutes');
    const stTotSeconds = document.getElementById('stTotSeconds');
    const stDayFraction = document.getElementById('stDayFraction');

    let activeTab = 'addsub';

    function setTab(tab) {
        activeTab = tab;
        [tabAddSubBtn, tabDurationBtn, tabDecimalBtn].forEach(b => b.classList.remove('active'));
        [modeAddSub, modeDuration, modeDecimal].forEach(m => m.style.display = 'none');

        if (tab === 'addsub') { tabAddSubBtn.classList.add('active'); modeAddSub.style.display = 'block'; calcAddSub(); }
        else if (tab === 'duration') { tabDurationBtn.classList.add('active'); modeDuration.style.display = 'block'; calcDuration(); }
        else if (tab === 'decimal') { tabDecimalBtn.classList.add('active'); modeDecimal.style.display = 'block'; calcDecimal(); }
    }

    tabAddSubBtn.onclick = () => setTab('addsub');
    tabDurationBtn.onclick = () => setTab('duration');
    tabDecimalBtn.onclick = () => setTab('decimal');

    function formatTimeOutputs(totalSec) {
        const isNeg = totalSec < 0;
        const absSec = Math.abs(totalSec);

        const hrs = Math.floor(absSec / 3600);
        const mins = Math.floor((absSec % 3600) / 60);
        const secs = absSec % 60;

        const timeStr = `${isNeg ? '-' : ''}${hrs}h ${mins}m ${secs}s`;
        resTimeBig.textContent = timeStr;

        const decHrs = totalSec / 3600;
        const decMins = totalSec / 60;
        const dayPct = (totalSec / 86400) * 100;

        resSummary.textContent = `Equivalent to ${decHrs.toFixed(4)} decimal hours`;
        stDecHours.textContent = `${decHrs.toFixed(4)} hrs`;
        stTotMinutes.textContent = `${decMins.toLocaleString(undefined, {maximumFractionDigits: 2})} mins`;
        stTotSeconds.textContent = `${totalSec.toLocaleString()} secs`;
        stDayFraction.textContent = `${dayPct.toFixed(2)}% of day`;
    }

    function calcAddSub() {
        const hr1 = parseInt(h1.value) || 0;
        const mn1 = parseInt(m1.value) || 0;
        const sc1 = parseInt(s1.value) || 0;

        const hr2 = parseInt(h2.value) || 0;
        const mn2 = parseInt(m2.value) || 0;
        const sc2 = parseInt(s2.value) || 0;

        const sec1 = (hr1 * 3600) + (mn1 * 60) + sc1;
        const sec2 = (hr2 * 3600) + (mn2 * 60) + sc2;

        const isAdd = timeOp.value === 'add';
        const totalSec = isAdd ? (sec1 + sec2) : (sec1 - sec2);

        formatTimeOutputs(totalSec);
    }

    function calcDuration() {
        const sVal = clockStart.value;
        const eVal = clockEnd.value;
        if (!sVal || !eVal) return;

        const [sh, sm, ss = 0] = sVal.split(':').map(Number);
        const [eh, em, es = 0] = eVal.split(':').map(Number);

        let secStart = (sh * 3600) + (sm * 60) + ss;
        let secEnd = (eh * 3600) + (em * 60) + es;

        // If end time is before start time, it crossed midnight (next day)
        if (secEnd < secStart) {
            secEnd += 86400; // + 24 hours
        }

        const diffSec = secEnd - secStart;
        formatTimeOutputs(diffSec);
    }

    function calcDecimal() {
        const dec = parseFloat(decHoursInput.value) || 0;
        const totalSec = Math.round(dec * 3600);
        formatTimeOutputs(totalSec);
    }

    [h1, m1, s1, timeOp, h2, m2, s2].forEach(el => el.addEventListener('input', calcAddSub));
    [clockStart, clockEnd].forEach(el => el.addEventListener('input', calcDuration));
    decHoursInput.addEventListener('input', calcDecimal);

    calcAddSub();
});
</script>
@endsection
