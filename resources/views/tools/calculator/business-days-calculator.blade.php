@extends('layouts.app', ['title' => 'Business Days Calculator - Working Days Count & Add Business Days', 'platforms' => $platforms])

@section('content')
<style>
    .bdCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .bdCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .bdCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(2, 132, 199, 0.15) 0%, rgba(3, 105, 161, 0.15) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .bdCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .bdCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .bdCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .bdTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .bdTabBtn {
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
    .bdTabBtn.active {
        background: #f0f9ff;
        color: #0284c7;
    }

    /* Form Grids */
    .bdFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .bdField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .bdField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .bdInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .bdInput:focus {
        outline: none;
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    /* Work Days Checkbox Group */
    .workdaysRow {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 6px;
    }
    .dayChip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        user-select: none;
    }
    .dayChip input {
        cursor: pointer;
    }

    /* Hero Banner */
    .bdHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resBdBig {
        font-size: 42px;
        font-weight: 900;
        color: #38bdf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .bdStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .bdStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .bdStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .bdStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .bdGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .bdGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="bdCalcWrap">
    <div class="bdCalcHeader">
        <div class="bdCalcBadge"><i class="fas fa-briefcase"></i> Work Days & Business Delivery SLAs</div>
        <h1 class="bdCalcTitle">Business Days Calculator</h1>
        <p class="bdCalcSub">Calculate working business days between dates excluding weekend cycles, and add business days to compute project delivery deadlines.</p>
    </div>

    <div class="bdCalcCard">
        <!-- Tabs -->
        <div class="bdTabs">
            <button type="button" class="bdTabBtn active" id="tabBetweenBtn"><i class="fas fa-arrows-left-right"></i> Business Days Between Dates</button>
            <button type="button" class="bdTabBtn" id="tabAddSubBtn"><i class="fas fa-plus-minus"></i> Add / Subtract Business Days</button>
        </div>

        <!-- Mode 1: Business Days Between -->
        <div id="modeBetween">
            <div class="bdFormGrid">
                <div class="bdField">
                    <label for="bdStart"><i class="fas fa-play" style="color: #10b981;"></i> Start Date:</label>
                    <input type="date" id="bdStart" class="bdInput">
                </div>

                <div class="bdField">
                    <label for="bdEnd"><i class="fas fa-flag-checkered" style="color: #ef4444;"></i> End Date:</label>
                    <input type="date" id="bdEnd" class="bdInput">
                </div>
            </div>
        </div>

        <!-- Mode 2: Add/Sub Business Days -->
        <div id="modeAddSub" style="display: none;">
            <div class="bdFormGrid">
                <div class="bdField">
                    <label for="asDate"><i class="fas fa-calendar-day" style="color: #0284c7;"></i> Start Date:</label>
                    <input type="date" id="asDate" class="bdInput">
                </div>

                <div class="bdField">
                    <label for="asOp"><i class="fas fa-sliders" style="color: #ea580c;"></i> Action:</label>
                    <select id="asOp" class="bdInput">
                        <option value="add" selected>Add (+)</option>
                        <option value="sub">Subtract (−)</option>
                    </select>
                </div>

                <div class="bdField">
                    <label for="asNumBD"><i class="fas fa-hashtag" style="color: #10b981;"></i> Working Business Days:</label>
                    <input type="number" id="asNumBD" class="bdInput" value="10" min="0">
                </div>
            </div>
        </div>

        <!-- Active Working Days Config -->
        <div style="margin-bottom: 24px;">
            <div style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px;">Active Working Days in Week:</div>
            <div class="workdaysRow">
                <label class="dayChip"><input type="checkbox" class="chkDay" value="1" checked> Mon</label>
                <label class="dayChip"><input type="checkbox" class="chkDay" value="2" checked> Tue</label>
                <label class="dayChip"><input type="checkbox" class="chkDay" value="3" checked> Wed</label>
                <label class="dayChip"><input type="checkbox" class="chkDay" value="4" checked> Thu</label>
                <label class="dayChip"><input type="checkbox" class="chkDay" value="5" checked> Fri</label>
                <label class="dayChip"><input type="checkbox" class="chkDay" value="6"> Sat</label>
                <label class="dayChip"><input type="checkbox" class="chkDay" value="0"> Sun</label>
            </div>
        </div>

        <!-- Result Banner -->
        <div class="bdHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroResLbl">Working Business Days</div>
            <div class="resBdBig" id="resBdBig">32 Business Days</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Out of 45 total calendar days &bull; 13 weekend days skipped</div>
        </div>

        <!-- Metrics Grid -->
        <div class="bdStatsGrid">
            <div class="bdStatBox">
                <div class="bdStatLbl">Total Calendar Days</div>
                <div class="bdStatVal" id="stCalDays">45 Days</div>
            </div>
            <div class="bdStatBox">
                <div class="bdStatLbl">Weekend / Non-Work Days</div>
                <div class="bdStatVal" id="stNonWorkDays" style="color: #ea580c;">13 Days</div>
            </div>
            <div class="bdStatBox">
                <div class="bdStatLbl">Total Work Hours (8h/day)</div>
                <div class="bdStatVal" id="stWorkHours" style="color: #0284c7;">256 hrs</div>
            </div>
            <div class="bdStatBox">
                <div class="bdStatLbl">Workday Productivity Ratio</div>
                <div class="bdStatVal" id="stProdRatio">71.1%</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="bdGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #0284c7;"></i> Business Days & SLA Tracking</h4>
            <ul class="bdGuideList">
                <li><strong>Delivery Deadlines:</strong> When calculating project SLAs (e.g. $10\text{ business days}$ delivery), non-working days (Saturdays and Sundays) are automatically skipped over.</li>
                <li><strong>Custom Schedules:</strong> Toggle individual checkboxes above for 6-day retail or hospitality workweeks (Monday through Saturday).</li>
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

    const bdStart = document.getElementById('bdStart');
    const bdEnd = document.getElementById('bdEnd');

    const asDate = document.getElementById('asDate');
    const asOp = document.getElementById('asOp');
    const asNumBD = document.getElementById('asNumBD');
    const dayCheckboxes = document.querySelectorAll('.chkDay');

    const heroResLbl = document.getElementById('heroResLbl');
    const resBdBig = document.getElementById('resBdBig');
    const resSummary = document.getElementById('resSummary');

    const stCalDays = document.getElementById('stCalDays');
    const stNonWorkDays = document.getElementById('stNonWorkDays');
    const stWorkHours = document.getElementById('stWorkHours');
    const stProdRatio = document.getElementById('stProdRatio');

    // Defaults
    const now = new Date();
    const todayStr = now.toISOString().split('T')[0];
    bdStart.value = todayStr;
    asDate.value = todayStr;

    const future = new Date(now);
    future.setDate(future.getDate() + 45);
    bdEnd.value = future.toISOString().split('T')[0];

    let activeTab = 'between';

    function setTab(tab) {
        activeTab = tab;
        if (tab === 'between') {
            tabBetweenBtn.classList.add('active');
            tabAddSubBtn.classList.remove('active');
            modeBetween.style.display = 'block';
            modeAddSub.style.display = 'none';
            heroResLbl.textContent = 'Working Business Days';
            calcBetween();
        } else {
            tabAddSubBtn.classList.add('active');
            tabBetweenBtn.classList.remove('active');
            modeAddSub.style.display = 'block';
            modeBetween.style.display = 'none';
            heroResLbl.textContent = 'Calculated Target Business Date';
            calcAddSub();
        }
    }

    tabBetweenBtn.onclick = () => setTab('between');
    tabAddSubBtn.onclick = () => setTab('addsub');

    function getActiveDaysSet() {
        const active = new Set();
        dayCheckboxes.forEach(cb => {
            if (cb.checked) active.add(parseInt(cb.value));
        });
        return active;
    }

    function formatDateFriendly(date) {
        const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        const months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        return `${days[date.getDay()]}, ${months[date.getMonth()]} ${date.getDate()}, ${date.getFullYear()}`;
    }

    function calcBetween() {
        const sVal = bdStart.value;
        const eVal = bdEnd.value;
        if (!sVal || !eVal) return;

        const d1 = new Date(sVal + 'T00:00:00');
        const d2 = new Date(eVal + 'T00:00:00');

        const earlier = d1 < d2 ? d1 : d2;
        const later = d1 < d2 ? d2 : d1;

        const activeDays = getActiveDaysSet();

        let cur = new Date(earlier);
        let workDays = 0;
        let nonWorkDays = 0;
        let totalCal = 0;

        while (cur <= later) {
            totalCal++;
            if (activeDays.has(cur.getDay())) {
                workDays++;
            } else {
                nonWorkDays++;
            }
            cur.setDate(cur.getDate() + 1);
        }

        resBdBig.textContent = `${workDays.toLocaleString()} Business Days`;
        resSummary.textContent = `Out of ${totalCal} total calendar days \u2022 ${nonWorkDays} non-working days skipped`;

        stCalDays.textContent = `${totalCal} Days`;
        stNonWorkDays.textContent = `${nonWorkDays} Days`;
        stWorkHours.textContent = `${(workDays * 8).toLocaleString()} hrs`;
        stProdRatio.textContent = `${totalCal > 0 ? ((workDays / totalCal) * 100).toFixed(1) : 0}%`;
    }

    function calcAddSub() {
        const dateVal = asDate.value;
        const numBD = parseInt(asNumBD.value) || 0;
        if (!dateVal) return;

        const isAdd = asOp.value === 'add';
        const step = isAdd ? 1 : -1;
        const activeDays = getActiveDaysSet();

        if (activeDays.size === 0) {
            resBdBig.textContent = 'Please select at least 1 work day';
            return;
        }

        const start = new Date(dateVal + 'T00:00:00');
        let cur = new Date(start);
        let count = 0;
        let totalCalDays = 0;
        let nonWorkDays = 0;

        while (count < numBD) {
            cur.setDate(cur.getDate() + step);
            totalCalDays++;
            if (activeDays.has(cur.getDay())) {
                count++;
            } else {
                nonWorkDays++;
            }
        }

        resBdBig.textContent = formatDateFriendly(cur);
        resSummary.textContent = `${numBD} business days ${isAdd ? 'after' : 'before'} ${formatDateFriendly(start)} (${totalCalDays} calendar days)`;

        stCalDays.textContent = `${totalCalDays} Days`;
        stNonWorkDays.textContent = `${nonWorkDays} Days`;
        stWorkHours.textContent = `${(numBD * 8).toLocaleString()} hrs`;
        stProdRatio.textContent = `${totalCalDays > 0 ? ((numBD / totalCalDays) * 100).toFixed(1) : 0}%`;
    }

    [bdStart, bdEnd].forEach(el => el.addEventListener('input', calcBetween));
    [asDate, asOp, asNumBD].forEach(el => el.addEventListener('input', calcAddSub));
    dayCheckboxes.forEach(cb => cb.addEventListener('change', () => {
        if (activeTab === 'between') calcBetween();
        else calcAddSub();
    }));

    calcBetween();
});
</script>
@endsection
