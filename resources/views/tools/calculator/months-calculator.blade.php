@extends('layouts.app', ['title' => 'Months Calculator - Calculate Months Between Dates & Add Months', 'platforms' => $platforms])

@section('content')
<style>
    .moCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .moCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .moCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.15) 0%, rgba(67, 56, 202, 0.15) 100%);
        color: #4f46e5;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .moCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .moCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .moCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .moTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .moTabBtn {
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
    .moTabBtn.active {
        background: #eef2ff;
        color: #4f46e5;
    }

    /* Form Grids */
    .moFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .moField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .moField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .moInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .moInput:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }

    /* Hero Banner */
    .moHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resMoBig {
        font-size: 40px;
        font-weight: 900;
        color: #818cf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .moStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .moStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .moStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .moStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .moGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .moGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="moCalcWrap">
    <div class="moCalcHeader">
        <div class="moCalcBadge"><i class="fas fa-calendar-alt"></i> Calendar Months & Quarterly Intervals</div>
        <h1 class="moCalcTitle">Months Calculator</h1>
        <p class="moCalcSub">Calculate the number of months between two dates, add or subtract month counts with end-of-month rollover protection, and compute quarterly spans.</p>
    </div>

    <div class="moCalcCard">
        <!-- Tabs -->
        <div class="moTabs">
            <button type="button" class="moTabBtn active" id="tabBetweenBtn"><i class="fas fa-arrows-left-right"></i> Months Between Two Dates</button>
            <button type="button" class="moTabBtn" id="tabAddSubBtn"><i class="fas fa-plus-minus"></i> Add / Subtract Months</button>
        </div>

        <!-- Mode 1: Months Between -->
        <div id="modeBetween">
            <div class="moFormGrid">
                <div class="moField">
                    <label for="mStart"><i class="fas fa-play" style="color: #10b981;"></i> Start Date:</label>
                    <input type="date" id="mStart" class="moInput">
                </div>

                <div class="moField">
                    <label for="mEnd"><i class="fas fa-flag-checkered" style="color: #ef4444;"></i> End Date:</label>
                    <input type="date" id="mEnd" class="moInput">
                </div>
            </div>
        </div>

        <!-- Mode 2: Add/Sub Months -->
        <div id="modeAddSub" style="display: none;">
            <div class="moFormGrid">
                <div class="moField">
                    <label for="asDate"><i class="fas fa-calendar-day" style="color: #4f46e5;"></i> Base Date:</label>
                    <input type="date" id="asDate" class="moInput">
                </div>

                <div class="moField">
                    <label for="asOp"><i class="fas fa-sliders" style="color: #ea580c;"></i> Action:</label>
                    <select id="asOp" class="moInput">
                        <option value="add" selected>Add (+)</option>
                        <option value="sub">Subtract (−)</option>
                    </select>
                </div>

                <div class="moField">
                    <label for="asNumMonths"><i class="fas fa-hashtag" style="color: #10b981;"></i> Number of Months:</label>
                    <input type="number" id="asNumMonths" class="moInput" value="6" min="0">
                </div>
            </div>
        </div>

        <!-- Result Banner -->
        <div class="moHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroResLbl">Total Months Duration</div>
            <div class="resMoBig" id="resMoBig">1 Month, 15 Days</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Equivalent to 1.50 decimal months (45 total days)</div>
        </div>

        <!-- Metrics Grid -->
        <div class="moStatsGrid">
            <div class="moStatBox">
                <div class="moStatLbl">Decimal Months</div>
                <div class="moStatVal" id="stDecMonths" style="color: #4f46e5;">1.50 mos</div>
            </div>
            <div class="moStatBox">
                <div class="moStatLbl">Quarter Equivalent</div>
                <div class="moStatVal" id="stQuarters">0.50 Qtrs</div>
            </div>
            <div class="moStatBox">
                <div class="moStatLbl">Total Days</div>
                <div class="moStatVal" id="stTotalDays">45 Days</div>
            </div>
            <div class="moStatBox">
                <div class="moStatLbl">Fraction of a Year</div>
                <div class="moStatVal" id="stYearPct">12.50%</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="moGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #4f46e5;"></i> Month Calculation Details</h4>
            <ul class="moGuideList">
                <li><strong>Variable Month Lengths:</strong> Months contain 28, 29, 30, or 31 days. When adding months to a 31st of a month, dates automatically adjust to the final valid day of the target month (e.g. August 31st $+$ 1 month $\to$ September 30th).</li>
                <li><strong>Quarterly Tracking:</strong> 1 fiscal or calendar quarter represents exactly 3 months.</li>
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

    const mStart = document.getElementById('mStart');
    const mEnd = document.getElementById('mEnd');

    const asDate = document.getElementById('asDate');
    const asOp = document.getElementById('asOp');
    const asNumMonths = document.getElementById('asNumMonths');

    const heroResLbl = document.getElementById('heroResLbl');
    const resMoBig = document.getElementById('resMoBig');
    const resSummary = document.getElementById('resSummary');

    const stDecMonths = document.getElementById('stDecMonths');
    const stQuarters = document.getElementById('stQuarters');
    const stTotalDays = document.getElementById('stTotalDays');
    const stYearPct = document.getElementById('stYearPct');

    // Default dates
    const now = new Date();
    const todayStr = now.toISOString().split('T')[0];
    mStart.value = todayStr;
    asDate.value = todayStr;

    const future = new Date(now);
    future.setDate(future.getDate() + 45);
    mEnd.value = future.toISOString().split('T')[0];

    let activeTab = 'between';

    function setTab(tab) {
        activeTab = tab;
        if (tab === 'between') {
            tabBetweenBtn.classList.add('active');
            tabAddSubBtn.classList.remove('active');
            modeBetween.style.display = 'block';
            modeAddSub.style.display = 'none';
            heroResLbl.textContent = 'Total Months Duration';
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
        const sVal = mStart.value;
        const eVal = mEnd.value;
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

        const totalMos = (y * 12) + m;
        const totalDays = Math.round((later - earlier) / (1000 * 60 * 60 * 24));
        const decMonths = totalDays / (365.25 / 12);
        const quarters = decMonths / 3;

        resMoBig.textContent = `${totalMos} Month${totalMos!==1?'s':''}${d > 0 ? ', ' + d + ' Day' + (d!==1?'s':'') : ''}`;
        resSummary.textContent = `Equivalent to ${decMonths.toFixed(2)} decimal months (${totalDays} total days)`;

        stDecMonths.textContent = `${decMonths.toFixed(2)} mos`;
        stQuarters.textContent = `${quarters.toFixed(2)} Qtrs`;
        stTotalDays.textContent = `${totalDays.toLocaleString()} Days`;
        stYearPct.textContent = `${((decMonths / 12) * 100).toFixed(2)}%`;
    }

    function calcAddSub() {
        const dateVal = asDate.value;
        const monthsCount = parseInt(asNumMonths.value) || 0;
        if (!dateVal) return;

        const isAdd = asOp.value === 'add';
        const mult = isAdd ? 1 : -1;

        const start = new Date(dateVal + 'T00:00:00');
        const target = new Date(start);

        const targetMonth = target.getMonth() + (monthsCount * mult);
        target.setMonth(targetMonth);

        // Check if date rolled over past end of target month (e.g. Jan 31 + 1 mo => Mar 3)
        // If so, clamp to last day of expected month
        const expectedMonth = ((start.getMonth() + (monthsCount * mult)) % 12 + 12) % 12;
        if (target.getMonth() !== expectedMonth) {
            target.setDate(0); // Sets to last day of previous month
        }

        resMoBig.textContent = formatDateFriendly(target);
        resSummary.textContent = `${monthsCount} months ${isAdd ? 'after' : 'before'} ${formatDateFriendly(start)}`;

        const totalDays = Math.round(Math.abs(target - start) / (1000 * 60 * 60 * 24));
        stDecMonths.textContent = `${monthsCount}.00 mos`;
        stQuarters.textContent = `${(monthsCount / 3).toFixed(2)} Qtrs`;
        stTotalDays.textContent = `${totalDays} Days`;
        stYearPct.textContent = `${((monthsCount / 12) * 100).toFixed(2)}%`;
    }

    [mStart, mEnd].forEach(el => el.addEventListener('input', calcBetween));
    [asDate, asOp, asNumMonths].forEach(el => el.addEventListener('input', calcAddSub));

    calcBetween();
});
</script>
@endsection
