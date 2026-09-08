@extends('layouts.app', ['title' => 'Days Calculator - Count Days Between Dates & Business Days', 'platforms' => $platforms])

@section('content')
<style>
    .daysCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .daysCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .daysCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(234, 88, 12, 0.15) 0%, rgba(194, 65, 12, 0.15) 100%);
        color: #ea580c;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .daysCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .daysCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .daysCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .daysTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .daysTabBtn {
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
    .daysTabBtn.active {
        background: #fff7ed;
        color: #ea580c;
    }

    /* Form Grids */
    .daysFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .daysField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .daysField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .daysInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .daysInput:focus {
        outline: none;
        border-color: #ea580c;
        box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.15);
    }

    /* Hero Banner */
    .daysHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resDaysBig {
        font-size: 42px;
        font-weight: 900;
        color: #fb923c;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .daysStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .daysStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .daysStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .daysStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .daysGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .daysGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="daysCalcWrap">
    <div class="daysCalcHeader">
        <div class="daysCalcBadge"><i class="fas fa-calendar-check"></i> Calendar Spans, Day Counting & Business Days</div>
        <h1 class="daysCalcTitle">Days Calculator</h1>
        <p class="daysCalcSub">Count the exact number of days between two dates, add or subtract day counts, and break down business working days versus weekends.</p>
    </div>

    <div class="daysCalcCard">
        <!-- Tabs -->
        <div class="daysTabs">
            <button type="button" class="daysTabBtn active" id="tabBetweenBtn"><i class="fas fa-arrows-left-right"></i> Days Between Two Dates</button>
            <button type="button" class="daysTabBtn" id="tabAddSubBtn"><i class="fas fa-plus-minus"></i> Add / Subtract Days from Date</button>
        </div>

        <!-- Mode 1: Days Between -->
        <div id="modeBetween">
            <div class="daysFormGrid">
                <div class="daysField">
                    <label for="bStart"><i class="fas fa-play" style="color: #10b981;"></i> Start Date:</label>
                    <input type="date" id="bStart" class="daysInput">
                </div>

                <div class="daysField">
                    <label for="bEnd"><i class="fas fa-flag-checkered" style="color: #ef4444;"></i> End Date:</label>
                    <input type="date" id="bEnd" class="daysInput">
                </div>

                <div class="daysField">
                    <label><i class="fas fa-square-check" style="color: #ea580c;"></i> Include End Date?</label>
                    <select id="bIncludeEnd" class="daysInput">
                        <option value="no" selected>No (Standard span)</option>
                        <option value="yes">Yes (Include both start & end)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Mode 2: Add/Sub Days -->
        <div id="modeAddSub" style="display: none;">
            <div class="daysFormGrid">
                <div class="daysField">
                    <label for="asDate"><i class="fas fa-calendar-day" style="color: #2563eb;"></i> Base Date:</label>
                    <input type="date" id="asDate" class="daysInput">
                </div>

                <div class="daysField">
                    <label for="asOp"><i class="fas fa-sliders" style="color: #ea580c;"></i> Action:</label>
                    <select id="asOp" class="daysInput">
                        <option value="add" selected>Add (+)</option>
                        <option value="sub">Subtract (−)</option>
                    </select>
                </div>

                <div class="daysField">
                    <label for="asNumDays"><i class="fas fa-hashtag" style="color: #10b981;"></i> Number of Days:</label>
                    <input type="number" id="asNumDays" class="daysInput" value="30" min="0">
                </div>
            </div>
        </div>

        <!-- Result Banner -->
        <div class="daysHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroResLbl">Total Day Count</div>
            <div class="resDaysBig" id="resDaysBig">45 Days</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">6 Weeks and 3 Days &bull; 32 Working Days</div>
        </div>

        <!-- Metrics Grid -->
        <div class="daysStatsGrid">
            <div class="daysStatBox">
                <div class="daysStatLbl">Business / Work Days</div>
                <div class="daysStatVal" id="stWorkDays" style="color: #ea580c;">32 Days</div>
            </div>
            <div class="daysStatBox">
                <div class="daysStatLbl">Weekend Days</div>
                <div class="daysStatVal" id="stWeekendDays" style="color: #64748b;">13 Days</div>
            </div>
            <div class="daysStatBox">
                <div class="daysStatLbl">Total Weeks & Remainder</div>
                <div class="daysStatVal" id="stWeeksDays">6w 3d</div>
            </div>
            <div class="daysStatBox">
                <div class="daysStatLbl">Total Hours</div>
                <div class="daysStatVal" id="stTotalHours">1,080 hrs</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="daysGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #ea580c;"></i> Day Calculation Methodology</h4>
            <ul class="daysGuideList">
                <li><strong>Start/End Inclusivity:</strong> Standard day differences count the full 24-hour periods elapsed between two calendar dates. Toggling <em>Include End Date</em> adds $1\text{ day}$ to count both endpoints as active calendar days.</li>
                <li><strong>Workdays Isolation:</strong> Filters out Saturdays and Sundays to produce precise project milestone and SLA timelines.</li>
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

    const bStart = document.getElementById('bStart');
    const bEnd = document.getElementById('bEnd');
    const bIncludeEnd = document.getElementById('bIncludeEnd');

    const asDate = document.getElementById('asDate');
    const asOp = document.getElementById('asOp');
    const asNumDays = document.getElementById('asNumDays');

    const heroResLbl = document.getElementById('heroResLbl');
    const resDaysBig = document.getElementById('resDaysBig');
    const resSummary = document.getElementById('resSummary');

    const stWorkDays = document.getElementById('stWorkDays');
    const stWeekendDays = document.getElementById('stWeekendDays');
    const stWeeksDays = document.getElementById('stWeeksDays');
    const stTotalHours = document.getElementById('stTotalHours');

    // Default dates
    const now = new Date();
    const todayStr = now.toISOString().split('T')[0];
    bStart.value = todayStr;
    asDate.value = todayStr;

    const future = new Date(now);
    future.setDate(future.getDate() + 45);
    bEnd.value = future.toISOString().split('T')[0];

    let activeTab = 'between';

    function setTab(tab) {
        activeTab = tab;
        if (tab === 'between') {
            tabBetweenBtn.classList.add('active');
            tabAddSubBtn.classList.remove('active');
            modeBetween.style.display = 'block';
            modeAddSub.style.display = 'none';
            heroResLbl.textContent = 'Total Day Count';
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

    function calcBetween() {
        const sVal = bStart.value;
        const eVal = bEnd.value;
        if (!sVal || !eVal) return;

        const d1 = new Date(sVal + 'T00:00:00');
        const d2 = new Date(eVal + 'T00:00:00');

        const earlier = d1 < d2 ? d1 : d2;
        const later = d1 < d2 ? d2 : d1;

        const incEnd = bIncludeEnd.value === 'yes';
        let totalDays = Math.round((later - earlier) / (1000 * 60 * 60 * 24));
        if (incEnd) totalDays += 1;

        resDaysBig.textContent = `${totalDays.toLocaleString()} Days`;

        const weeks = Math.floor(totalDays / 7);
        const remDays = totalDays % 7;
        const hours = totalDays * 24;

        const { work, weekend } = countWorkdays(earlier, later);

        resSummary.textContent = `${weeks} Week${weeks!==1?'s':''} and ${remDays} Day${remDays!==1?'s':''} \u2022 Span: ${formatDateFriendly(earlier)} \u2192 ${formatDateFriendly(later)}`;

        stWorkDays.textContent = `${work.toLocaleString()} Days`;
        stWeekendDays.textContent = `${weekend.toLocaleString()} Days`;
        stWeeksDays.textContent = `${weeks}w ${remDays}d`;
        stTotalHours.textContent = `${hours.toLocaleString()} hrs`;
    }

    function calcAddSub() {
        const dateVal = asDate.value;
        const daysCount = parseInt(asNumDays.value) || 0;
        if (!dateVal) return;

        const isAdd = asOp.value === 'add';
        const mult = isAdd ? 1 : -1;

        const start = new Date(dateVal + 'T00:00:00');
        const target = new Date(start);
        target.setDate(target.getDate() + (daysCount * mult));

        resDaysBig.textContent = formatDateFriendly(target);

        const earlier = start < target ? start : target;
        const later = start < target ? target : start;
        const { work, weekend } = countWorkdays(earlier, later);

        resSummary.textContent = `${daysCount} days ${isAdd ? 'after' : 'before'} ${formatDateFriendly(start)}`;

        stWorkDays.textContent = `${work.toLocaleString()} Days`;
        stWeekendDays.textContent = `${weekend.toLocaleString()} Days`;
        stWeeksDays.textContent = `${Math.floor(daysCount / 7)}w ${daysCount % 7}d`;
        stTotalHours.textContent = `${(daysCount * 24).toLocaleString()} hrs`;
    }

    [bStart, bEnd, bIncludeEnd].forEach(el => el.addEventListener('input', calcBetween));
    [asDate, asOp, asNumDays].forEach(el => el.addEventListener('input', calcAddSub));

    calcBetween();
});
</script>
@endsection
