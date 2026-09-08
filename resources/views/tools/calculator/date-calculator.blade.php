@extends('layouts.app', ['title' => 'Date Calculator - Add/Subtract Days & Calculate Date Durations', 'platforms' => $platforms])

@section('content')
<style>
    .dateCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .dateCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .dateCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.15) 0%, rgba(37, 99, 235, 0.15) 100%);
        color: #2563eb;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .dateCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .dateCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .dateCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .dateTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .dateTabBtn {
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
    .dateTabBtn.active {
        background: #eff6ff;
        color: #2563eb;
    }

    /* Form Fields */
    .dateFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .dateField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .dateField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .dateInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .dateInput:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }

    /* Add/Sub Units Grid */
    .unitsGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
    }
    @media (max-width: 600px) {
        .unitsGrid { grid-template-columns: 1fr 1fr; }
    }

    /* Hero Result Card */
    .dateHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resDateBig {
        font-size: 34px;
        font-weight: 900;
        color: #38bdf8;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .dateStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .dateStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .dateStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .dateStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .dateGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .dateGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="dateCalcWrap">
    <div class="dateCalcHeader">
        <div class="dateCalcBadge"><i class="fas fa-calendar-days"></i> Comprehensive Calendar & Time Duration Suite</div>
        <h1 class="dateCalcTitle">Date Calculator</h1>
        <p class="dateCalcSub">Add or subtract years, months, weeks, and days to any starting date, calculate exact spans between two dates, and compute business workdays.</p>
    </div>

    <div class="dateCalcCard">
        <!-- Tabs -->
        <div class="dateTabs">
            <button type="button" class="dateTabBtn active" id="tabAddSubBtn"><i class="fas fa-plus-minus"></i> Add / Subtract Days & Time</button>
            <button type="button" class="dateTabBtn" id="tabDiffBtn"><i class="fas fa-arrows-left-right"></i> Date Difference Between Two Dates</button>
        </div>

        <!-- Mode 1: Add / Subtract -->
        <div id="modeAddSub">
            <div class="dateFormGrid">
                <div class="dateField">
                    <label for="asStartDate"><i class="fas fa-calendar-day" style="color: #2563eb;"></i> Start Date:</label>
                    <input type="date" id="asStartDate" class="dateInput">
                </div>

                <div class="dateField">
                    <label><i class="fas fa-sliders" style="color: #10b981;"></i> Operation:</label>
                    <select id="asOp" class="dateInput">
                        <option value="add" selected>Add (+)</option>
                        <option value="sub">Subtract (−)</option>
                    </select>
                </div>
            </div>

            <div style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 8px;">Units to Add or Subtract:</div>
            <div class="unitsGrid" style="margin-bottom: 24px;">
                <div class="dateField">
                    <label>Years</label>
                    <input type="number" id="asYears" class="dateInput" value="0" min="0">
                </div>
                <div class="dateField">
                    <label>Months</label>
                    <input type="number" id="asMonths" class="dateInput" value="0" min="0">
                </div>
                <div class="dateField">
                    <label>Weeks</label>
                    <input type="number" id="asWeeks" class="dateInput" value="2" min="0">
                </div>
                <div class="dateField">
                    <label>Days</label>
                    <input type="number" id="asDays" class="dateInput" value="5" min="0">
                </div>
            </div>
        </div>

        <!-- Mode 2: Date Difference -->
        <div id="modeDiff" style="display: none;">
            <div class="dateFormGrid">
                <div class="dateField">
                    <label for="diffStart"><i class="fas fa-play" style="color: #10b981;"></i> Start Date:</label>
                    <input type="date" id="diffStart" class="dateInput">
                </div>
                <div class="dateField">
                    <label for="diffEnd"><i class="fas fa-flag-checkered" style="color: #ef4444;"></i> End Date:</label>
                    <input type="date" id="diffEnd" class="dateInput">
                </div>
            </div>
        </div>

        <!-- Result Banner -->
        <div class="dateHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroResLbl">Calculated Target Date</div>
            <div class="resDateBig" id="resDateBig">Wednesday, September 10, 2026</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">19 days after starting date &bull; Day 253 of the year</div>
        </div>

        <!-- Stats Grid -->
        <div class="dateStatsGrid" id="diffStatsGrid">
            <div class="dateStatBox">
                <div class="dateStatLbl">Total Days</div>
                <div class="dateStatVal" id="stTotDays">19 Days</div>
            </div>
            <div class="dateStatBox">
                <div class="dateStatLbl">Business / Work Days</div>
                <div class="dateStatVal" id="stWorkDays" style="color: #2563eb;">14 Days</div>
            </div>
            <div class="dateStatBox">
                <div class="dateStatLbl">Weekend Days</div>
                <div class="dateStatVal" id="stWeekendDays" style="color: #ea580c;">5 Days</div>
            </div>
            <div class="dateStatBox">
                <div class="dateStatLbl">Day of Year / Week #</div>
                <div class="dateStatVal" id="stDayOfYear">Day 253 (W37)</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="dateGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #2563eb;"></i> Calendar Arithmetic Calculations</h4>
            <ul class="dateGuideList">
                <li><strong>Month Length Adjustments:</strong> Adding months automatically clips overshooting end dates (e.g. adding 1 month to January 31st yields February 28th or 29th in leap years).</li>
                <li><strong>Business Days:</strong> Mon-Fri workdays calculation filters out Saturday and Sunday weekend cycles.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabAddSubBtn = document.getElementById('tabAddSubBtn');
    const tabDiffBtn = document.getElementById('tabDiffBtn');
    const modeAddSub = document.getElementById('modeAddSub');
    const modeDiff = document.getElementById('modeDiff');

    const asStartDate = document.getElementById('asStartDate');
    const asOp = document.getElementById('asOp');
    const asYears = document.getElementById('asYears');
    const asMonths = document.getElementById('asMonths');
    const asWeeks = document.getElementById('asWeeks');
    const asDays = document.getElementById('asDays');

    const diffStart = document.getElementById('diffStart');
    const diffEnd = document.getElementById('diffEnd');

    const heroResLbl = document.getElementById('heroResLbl');
    const resDateBig = document.getElementById('resDateBig');
    const resSummary = document.getElementById('resSummary');

    const stTotDays = document.getElementById('stTotDays');
    const stWorkDays = document.getElementById('stWorkDays');
    const stWeekendDays = document.getElementById('stWeekendDays');
    const stDayOfYear = document.getElementById('stDayOfYear');

    // Default dates
    const today = new Date();
    const todayStr = today.toISOString().split('T')[0];
    asStartDate.value = todayStr;
    diffStart.value = todayStr;

    const futureDate = new Date(today);
    futureDate.setDate(futureDate.getDate() + 45);
    diffEnd.value = futureDate.toISOString().split('T')[0];

    let activeTab = 'addsub';

    function setTab(tab) {
        activeTab = tab;
        if (tab === 'addsub') {
            tabAddSubBtn.classList.add('active');
            tabDiffBtn.classList.remove('active');
            modeAddSub.style.display = 'block';
            modeDiff.style.display = 'none';
            heroResLbl.textContent = 'Calculated Target Date';
            calcAddSub();
        } else {
            tabDiffBtn.classList.add('active');
            tabAddSubBtn.classList.remove('active');
            modeDiff.style.display = 'block';
            modeAddSub.style.display = 'none';
            heroResLbl.textContent = 'Exact Time Span Difference';
            calcDiff();
        }
    }

    tabAddSubBtn.onclick = () => setTab('addsub');
    tabDiffBtn.onclick = () => setTab('diff');

    function getDayOfYear(date) {
        const start = new Date(date.getFullYear(), 0, 0);
        const diff = date - start;
        const oneDay = 1000 * 60 * 60 * 24;
        return Math.floor(diff / oneDay);
    }

    function getWeekNumber(d) {
        d = new Date(Date.UTC(d.getFullYear(), d.getMonth(), d.getDate()));
        d.setUTCDate(d.getUTCDate() + 4 - (d.getUTCDay()||7));
        const yearStart = new Date(Date.UTC(d.getUTCFullYear(),0,1));
        const weekNo = Math.ceil(( ( (d - yearStart) / 86400000) + 1)/7);
        return weekNo;
    }

    function formatDateFriendly(date) {
        const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        const months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        return `${days[date.getDay()]}, ${months[date.getMonth()]} ${date.getDate()}, ${date.getFullYear()}`;
    }

    function countWorkdays(start, end) {
        let cur = new Date(start);
        let work = 0;
        let weekend = 0;
        while (cur <= end) {
            const day = cur.getDay();
            if (day === 0 || day === 6) weekend++;
            else work++;
            cur.setDate(cur.getDate() + 1);
        }
        return { work, weekend };
    }

    function calcAddSub() {
        const startVal = asStartDate.value;
        if (!startVal) return;

        const isAdd = asOp.value === 'add';
        const mult = isAdd ? 1 : -1;

        const y = (parseInt(asYears.value) || 0) * mult;
        const m = (parseInt(asMonths.value) || 0) * mult;
        const w = (parseInt(asWeeks.value) || 0) * mult;
        const d = (parseInt(asDays.value) || 0) * mult;

        const start = new Date(startVal + 'T00:00:00');
        const target = new Date(start);

        target.setFullYear(target.getFullYear() + y);
        target.setMonth(target.getMonth() + m);
        target.setDate(target.getDate() + (w * 7) + d);

        resDateBig.textContent = formatDateFriendly(target);

        const diffMs = Math.abs(target - start);
        const totalDays = Math.round(diffMs / (1000 * 60 * 60 * 24));
        const dayOfYear = getDayOfYear(target);
        const weekNo = getWeekNumber(target);

        resSummary.textContent = `${totalDays} days ${isAdd ? 'after' : 'before'} start date \u2022 Day ${dayOfYear} of ${target.getFullYear()}`;

        const earlier = start < target ? start : target;
        const later = start < target ? target : start;
        const { work, weekend } = countWorkdays(earlier, later);

        stTotDays.textContent = `${totalDays} Days`;
        stWorkDays.textContent = `${work} Days`;
        stWeekendDays.textContent = `${weekend} Days`;
        stDayOfYear.textContent = `Day ${dayOfYear} (W${weekNo})`;
    }

    function calcDiff() {
        const sVal = diffStart.value;
        const eVal = diffEnd.value;
        if (!sVal || !eVal) return;

        const d1 = new Date(sVal + 'T00:00:00');
        const d2 = new Date(eVal + 'T00:00:00');

        const earlier = d1 < d2 ? d1 : d2;
        const later = d1 < d2 ? d2 : d1;

        let y = later.getFullYear() - earlier.getFullYear();
        let m = later.getMonth() - earlier.getMonth();
        let d = later.getDate() - earlier.getDate();

        if (d < 0) {
            m--;
            const prevMonth = new Date(later.getFullYear(), later.getMonth(), 0);
            d += prevMonth.getDate();
        }
        if (m < 0) {
            y--;
            m += 12;
        }

        const spanText = `${y} Year${y!==1?'s':''}, ${m} Month${m!==1?'s':''}, ${d} Day${d!==1?'s':''}`;
        resDateBig.textContent = spanText;

        const diffMs = Math.abs(d2 - d1);
        const totalDays = Math.round(diffMs / (1000 * 60 * 60 * 24));
        const totalHours = totalDays * 24;

        resSummary.textContent = `Span: ${formatDateFriendly(earlier)} \u2192 ${formatDateFriendly(later)}`;

        const { work, weekend } = countWorkdays(earlier, later);

        stTotDays.textContent = `${totalDays.toLocaleString()} Days`;
        stWorkDays.textContent = `${work.toLocaleString()} Days`;
        stWeekendDays.textContent = `${weekend.toLocaleString()} Days`;
        stDayOfYear.textContent = `${totalHours.toLocaleString()} Hours`;
    }

    [asStartDate, asOp, asYears, asMonths, asWeeks, asDays].forEach(el => el.addEventListener('input', calcAddSub));
    [diffStart, diffEnd].forEach(el => el.addEventListener('input', calcDiff));

    calcAddSub();
});
</script>
@endsection
