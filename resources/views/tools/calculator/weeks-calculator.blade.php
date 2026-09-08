@extends('layouts.app', ['title' => 'Weeks Calculator - Weeks Between Dates & Weekly Project Sprints', 'platforms' => $platforms])

@section('content')
<style>
    .weeksCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .weeksCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .weeksCalcBadge {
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
    .weeksCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .weeksCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .weeksCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .weeksTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .weeksTabBtn {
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
    .weeksTabBtn.active {
        background: #ecfdf5;
        color: #059669;
    }

    /* Form Grids */
    .weeksFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .weeksField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .weeksField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .weeksInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .weeksInput:focus {
        outline: none;
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }

    /* Hero Banner */
    .weeksHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resWeeksBig {
        font-size: 40px;
        font-weight: 900;
        color: #34d399;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .weeksStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .weeksStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .weeksStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .weeksStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .weeksGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .weeksGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="weeksCalcWrap">
    <div class="weeksCalcHeader">
        <div class="weeksCalcBadge"><i class="fas fa-calendar-week"></i> Weeks Interval & Project Sprints Suite</div>
        <h1 class="weeksCalcTitle">Weeks Calculator</h1>
        <p class="weeksCalcSub">Calculate the exact number of weeks between two dates, project bi-weekly agile sprint milestones, and inspect ISO-8601 calendar week numbers.</p>
    </div>

    <div class="weeksCalcCard">
        <!-- Tabs -->
        <div class="weeksTabs">
            <button type="button" class="weeksTabBtn active" id="tabBetweenBtn"><i class="fas fa-arrows-left-right"></i> Weeks Between Two Dates</button>
            <button type="button" class="weeksTabBtn" id="tabAddSubBtn"><i class="fas fa-plus-minus"></i> Add / Subtract Weeks</button>
        </div>

        <!-- Mode 1: Weeks Between -->
        <div id="modeBetween">
            <div class="weeksFormGrid">
                <div class="weeksField">
                    <label for="wStart"><i class="fas fa-play" style="color: #10b981;"></i> Start Date:</label>
                    <input type="date" id="wStart" class="weeksInput">
                </div>

                <div class="weeksField">
                    <label for="wEnd"><i class="fas fa-flag-checkered" style="color: #ef4444;"></i> End Date:</label>
                    <input type="date" id="wEnd" class="weeksInput">
                </div>
            </div>
        </div>

        <!-- Mode 2: Add/Sub Weeks -->
        <div id="modeAddSub" style="display: none;">
            <div class="weeksFormGrid">
                <div class="weeksField">
                    <label for="asDate"><i class="fas fa-calendar-day" style="color: #2563eb;"></i> Start Date:</label>
                    <input type="date" id="asDate" class="weeksInput">
                </div>

                <div class="weeksField">
                    <label for="asOp"><i class="fas fa-sliders" style="color: #ea580c;"></i> Action:</label>
                    <select id="asOp" class="weeksInput">
                        <option value="add" selected>Add (+)</option>
                        <option value="sub">Subtract (−)</option>
                    </select>
                </div>

                <div class="weeksField">
                    <label for="asNumWeeks"><i class="fas fa-hashtag" style="color: #10b981;"></i> Number of Weeks:</label>
                    <input type="number" id="asNumWeeks" class="weeksInput" value="6" min="0">
                </div>
            </div>
        </div>

        <!-- Result Banner -->
        <div class="weeksHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroResLbl">Total Weeks Count</div>
            <div class="resWeeksBig" id="resWeeksBig">6 Weeks, 3 Days</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Equivalent to 6.43 decimal weeks (45 total days)</div>
        </div>

        <!-- Metrics Grid -->
        <div class="weeksStatsGrid">
            <div class="weeksStatBox">
                <div class="weeksStatLbl">Decimal Weeks</div>
                <div class="weeksStatVal" id="stDecWeeks" style="color: #059669;">6.43 wks</div>
            </div>
            <div class="weeksStatBox">
                <div class="weeksStatLbl">Total Days</div>
                <div class="weeksStatVal" id="stTotalDays">45 Days</div>
            </div>
            <div class="weeksStatBox">
                <div class="weeksStatLbl">Total Weekends</div>
                <div class="weeksStatVal" id="stWeekends" style="color: #ea580c;">7 Weekends</div>
            </div>
            <div class="weeksStatBox">
                <div class="weeksStatLbl">% of Full Year (52 wks)</div>
                <div class="weeksStatVal" id="stYearPct">12.33%</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="weeksGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #059669;"></i> Week Counting Rules</h4>
            <ul class="weeksGuideList">
                <li><strong>Exact Week Spans:</strong> A complete standard calendar week represents exactly $7\text{ consecutive days}$ ($168\text{ hours}$).</li>
                <li><strong>Agile & Sprints:</strong> Standard project development cycles run in $2\text{-week}$ (14 days) or $4\text{-week}$ intervals.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabBetweenBtn = document.getElementById('tabBetweenBtn');
    const tabAddSubBtn = document.getElementById('tabAddSubBtn');
    const modeBetween = document.getElementById('modeBetween');
    const modeAddSub = document.getElementById('modeAddSub');

    const wStart = document.getElementById('wStart');
    const wEnd = document.getElementById('wEnd');

    const asDate = document.getElementById('asDate');
    const asOp = document.getElementById('asOp');
    const asNumWeeks = document.getElementById('asNumWeeks');

    const heroResLbl = document.getElementById('heroResLbl');
    const resWeeksBig = document.getElementById('resWeeksBig');
    const resSummary = document.getElementById('resSummary');

    const stDecWeeks = document.getElementById('stDecWeeks');
    const stTotalDays = document.getElementById('stTotalDays');
    const stWeekends = document.getElementById('stWeekends');
    const stYearPct = document.getElementById('stYearPct');

    // Default dates
    const now = new Date();
    const todayStr = now.toISOString().split('T')[0];
    wStart.value = todayStr;
    asDate.value = todayStr;

    const future = new Date(now);
    future.setDate(future.getDate() + 45);
    wEnd.value = future.toISOString().split('T')[0];

    let activeTab = 'between';

    function setTab(tab) {
        activeTab = tab;
        if (tab === 'between') {
            tabBetweenBtn.classList.add('active');
            tabAddSubBtn.classList.remove('active');
            modeBetween.style.display = 'block';
            modeAddSub.style.display = 'none';
            heroResLbl.textContent = 'Total Weeks Count';
            calcBetween();
        } else {
            tabAddSubBtn.classList.add('active');
            tabBetweenBtn.classList.remove('active');
            modeAddSub.style.display = 'block';
            modeBetween.style.display = 'none';
            heroResLbl.textContent = 'Calculated Target Date';
            calcAddSub();
        }
    }

    tabBetweenBtn.onclick = () => setTab('between');
    tabAddSubBtn.onclick = () => setTab('addsub');

    function formatDateFriendly(date) {
        const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        const months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        return `${days[date.getDay()]}, ${months[date.getMonth()]} ${date.getDate()}, ${date.getFullYear()}`;
    }

    function calcBetween() {
        const sVal = wStart.value;
        const eVal = wEnd.value;
        if (!sVal || !eVal) return;

        const d1 = new Date(sVal + 'T00:00:00');
        const d2 = new Date(eVal + 'T00:00:00');

        const earlier = d1 < d2 ? d1 : d2;
        const later = d1 < d2 ? d2 : d1;

        const totalDays = Math.round((later - earlier) / (1000 * 60 * 60 * 24));
        const fullWeeks = Math.floor(totalDays / 7);
        const remDays = totalDays % 7;
        const decWeeks = (totalDays / 7);
        const yearPct = (totalDays / 365.25) * 100;

        resWeeksBig.textContent = `${fullWeeks} Week${fullWeeks!==1?'s':''}${remDays > 0 ? ', ' + remDays + ' Day' + (remDays!==1?'s':'') : ''}`;
        resSummary.textContent = `Equivalent to ${decWeeks.toFixed(2)} decimal weeks (${totalDays} total days)`;

        stDecWeeks.textContent = `${decWeeks.toFixed(2)} wks`;
        stTotalDays.textContent = `${totalDays.toLocaleString()} Days`;
        stWeekends.textContent = `${Math.ceil(totalDays / 7)} Weekends`;
        stYearPct.textContent = `${yearPct.toFixed(2)}%`;
    }

    function calcAddSub() {
        const dateVal = asDate.value;
        const weeksCount = parseInt(asNumWeeks.value) || 0;
        if (!dateVal) return;

        const isAdd = asOp.value === 'add';
        const mult = isAdd ? 1 : -1;

        const start = new Date(dateVal + 'T00:00:00');
        const target = new Date(start);
        const totalDays = weeksCount * 7;
        target.setDate(target.getDate() + (totalDays * mult));

        resWeeksBig.textContent = formatDateFriendly(target);
        resSummary.textContent = `${weeksCount} weeks (${totalDays} days) ${isAdd ? 'after' : 'before'} ${formatDateFriendly(start)}`;

        stDecWeeks.textContent = `${weeksCount}.00 wks`;
        stTotalDays.textContent = `${totalDays} Days`;
        stWeekends.textContent = `${weeksCount} Weekends`;
        stYearPct.textContent = `${((totalDays / 365.25) * 100).toFixed(2)}%`;
    }

    [wStart, wEnd].forEach(el => el.addEventListener('input', calcBetween));
    [asDate, asOp, asNumWeeks].forEach(el => el.addEventListener('input', calcAddSub));

    calcBetween();
});
</script>
@endsection
