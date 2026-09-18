@extends('layouts.app', ['title' => 'Hours Calculator - Weekly Work Timesheet & Overtime Pay', 'platforms' => $platforms])

@section('content')
<style>
    .hrsCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .hrsCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .hrsCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(14, 165, 233, 0.15) 0%, rgba(2, 132, 199, 0.15) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .hrsCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .hrsCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .hrsCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Pay Settings Bar */
    .paySettingsBar {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .payField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .payField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .payInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .payInput:focus {
        outline: none;
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    /* Timesheet Table */
    .tsTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
    }
    .tsTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .tsTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
    }
    .tsTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }
    .tInputSmall {
        padding: 6px 10px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 700;
        background: #f8fafc;
    }
    .tInputSmall:focus {
        outline: none;
        border-color: #0284c7;
        background: #ffffff;
    }

    /* Hero Banner */
    .hrsHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resHrsBig {
        font-size: 40px;
        font-weight: 900;
        color: #38bdf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Summary Metrics Grid */
    .hrsStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .hrsStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .hrsStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .hrsStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .hrsGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .hrsGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="hrsCalcWrap">
    <div class="hrsCalcHeader">
        <div class="hrsCalcBadge"><i class="fas fa-business-time"></i> Weekly Timesheet, Overtime & Wage Calculator</div>
        <h1 class="hrsCalcTitle">Hours Calculator</h1>
        <p class="hrsCalcSub">Log 7-day weekly work hours, deduct unpaid break times, compute overtime thresholds ($40\text{h}$ standard), and calculate gross wage earnings.</p>
    </div>

    <div class="hrsCalcCard">
        <!-- Pay & Overtime Settings -->
        <div class="paySettingsBar">
            <div class="payField">
                <label for="hourlyRate"><i class="fas fa-dollar-sign" style="color: #10b981;"></i> Regular Hourly Rate ($/hr):</label>
                <input type="number" id="hourlyRate" class="payInput" value="25.00" min="0" step="0.25">
            </div>

            <div class="payField">
                <label for="otRateMult"><i class="fas fa-bolt" style="color: #ea580c;"></i> Overtime Multiplier:</label>
                <select id="otRateMult" class="payInput">
                    <option value="1.5" selected>1.5&times; (Time and a half)</option>
                    <option value="2.0">2.0&times; (Double time)</option>
                    <option value="1.0">1.0&times; (Straight pay)</option>
                </select>
            </div>

            <div class="payField">
                <label for="otThreshold"><i class="fas fa-hourglass-half" style="color: #0284c7;"></i> Overtime Threshold (Hours/wk):</label>
                <input type="number" id="otThreshold" class="payInput" value="40" min="0">
            </div>
        </div>

        <!-- Weekly Timesheet Table -->
        <div class="tsTableWrap">
            <table class="tsTable">
                <thead>
                    <tr>
                        <th>Day</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                        <th>Break (Mins)</th>
                        <th>Daily Total</th>
                    </tr>
                </thead>
                <tbody id="timesheetBody">
                    <tr data-day="Monday">
                        <td><strong>Monday</strong></td>
                        <td><input type="time" class="tInputSmall tIn" value="09:00"></td>
                        <td><input type="time" class="tInputSmall tOut" value="17:30"></td>
                        <td><input type="number" class="tInputSmall tBreak" value="30" min="0" style="width: 70px;"></td>
                        <td class="rowTotal" style="font-weight: 800; font-family: monospace; color: #0284c7;">8.00 hrs</td>
                    </tr>
                    <tr data-day="Tuesday">
                        <td><strong>Tuesday</strong></td>
                        <td><input type="time" class="tInputSmall tIn" value="09:00"></td>
                        <td><input type="time" class="tInputSmall tOut" value="17:30"></td>
                        <td><input type="number" class="tInputSmall tBreak" value="30" min="0" style="width: 70px;"></td>
                        <td class="rowTotal" style="font-weight: 800; font-family: monospace; color: #0284c7;">8.00 hrs</td>
                    </tr>
                    <tr data-day="Wednesday">
                        <td><strong>Wednesday</strong></td>
                        <td><input type="time" class="tInputSmall tIn" value="09:00"></td>
                        <td><input type="time" class="tInputSmall tOut" value="17:30"></td>
                        <td><input type="number" class="tInputSmall tBreak" value="30" min="0" style="width: 70px;"></td>
                        <td class="rowTotal" style="font-weight: 800; font-family: monospace; color: #0284c7;">8.00 hrs</td>
                    </tr>
                    <tr data-day="Thursday">
                        <td><strong>Thursday</strong></td>
                        <td><input type="time" class="tInputSmall tIn" value="09:00"></td>
                        <td><input type="time" class="tInputSmall tOut" value="18:00"></td>
                        <td><input type="number" class="tInputSmall tBreak" value="30" min="0" style="width: 70px;"></td>
                        <td class="rowTotal" style="font-weight: 800; font-family: monospace; color: #0284c7;">8.50 hrs</td>
                    </tr>
                    <tr data-day="Friday">
                        <td><strong>Friday</strong></td>
                        <td><input type="time" class="tInputSmall tIn" value="09:00"></td>
                        <td><input type="time" class="tInputSmall tOut" value="17:30"></td>
                        <td><input type="number" class="tInputSmall tBreak" value="30" min="0" style="width: 70px;"></td>
                        <td class="rowTotal" style="font-weight: 800; font-family: monospace; color: #0284c7;">8.00 hrs</td>
                    </tr>
                    <tr data-day="Saturday" style="background: #f8fafc;">
                        <td><span style="color: #64748b;">Saturday</span></td>
                        <td><input type="time" class="tInputSmall tIn"></td>
                        <td><input type="time" class="tInputSmall tOut"></td>
                        <td><input type="number" class="tInputSmall tBreak" value="0" min="0" style="width: 70px;"></td>
                        <td class="rowTotal" style="font-weight: 800; font-family: monospace; color: #64748b;">0.00 hrs</td>
                    </tr>
                    <tr data-day="Sunday" style="background: #f8fafc;">
                        <td><span style="color: #64748b;">Sunday</span></td>
                        <td><input type="time" class="tInputSmall tIn"></td>
                        <td><input type="time" class="tInputSmall tOut"></td>
                        <td><input type="number" class="tInputSmall tBreak" value="0" min="0" style="width: 70px;"></td>
                        <td class="rowTotal" style="font-weight: 800; font-family: monospace; color: #64748b;">0.00 hrs</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Result Banner -->
        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_efe3aec0" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(79, 70, 229, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-calculator"></i> Calculate Hours
            </button>
            <button type="button" id="btnResetTool_efe3aec0" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <div class="hrsHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Weekly Gross Earnings</div>
            <div class="resHrsBig" id="resGrossBig">$1,018.75</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Total 40.50 Hours (40.00 Regular + 0.50 Overtime)</div>
        </div>

        <!-- Metrics Grid -->
        <div class="hrsStatsGrid">
            <div class="hrsStatBox">
                <div class="hrsStatLbl">Total Hours Worked</div>
                <div class="hrsStatVal" id="stTotalHrs" style="color: #0284c7;">40.50 hrs</div>
            </div>
            <div class="hrsStatBox">
                <div class="hrsStatLbl">Regular Pay ($25.00/h)</div>
                <div class="hrsStatVal" id="stRegularPay" style="color: #10b981;">$1,000.00</div>
            </div>
            <div class="hrsStatBox">
                <div class="hrsStatLbl">Overtime Pay ($37.50/h)</div>
                <div class="hrsStatVal" id="stOvertimePay" style="color: #ea580c;">$18.75</div>
            </div>
            <div class="hrsStatBox">
                <div class="hrsStatLbl">Total Minutes Logged</div>
                <div class="hrsStatVal" id="stTotalMins">2,430 mins</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="hrsGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #0284c7;"></i> Timesheet & Overtime Rules</h4>
            <ul class="hrsGuideList">
                <li><strong>Overtime Allocation:</strong> Regular pay applies up to the configured weekly threshold (typically $40\text{ hours}$). Hours worked beyond that receive the selected overtime multiplier ($1.5\times$ or $2.0\times$).</li>
                <li><strong>Decimal Hours:</strong> Paychecks use decimal hours (e.g. $8\text{h } 30\text{m} = 8.5\text{ hrs}$). Minutes are converted as $\text{Mins} / 60$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const hourlyRateInput = document.getElementById('hourlyRate');
    const otRateMultInput = document.getElementById('otRateMult');
    const otThresholdInput = document.getElementById('otThreshold');
    const timesheetBody = document.getElementById('timesheetBody');

    const resGrossBig = document.getElementById('resGrossBig');
    const resSummary = document.getElementById('resSummary');

    const stTotalHrs = document.getElementById('stTotalHrs');
    const stRegularPay = document.getElementById('stRegularPay');
    const stOvertimePay = document.getElementById('stOvertimePay');
    const stTotalMins = document.getElementById('stTotalMins');

    function calculate() {
        const rate = parseFloat(hourlyRateInput.value) || 0;
        const otMult = parseFloat(otRateMultInput.value) || 1.5;
        const otThreshold = parseFloat(otThresholdInput.value) || 40;

        let totalWeekSec = 0;
        const rows = timesheetBody.querySelectorAll('tr');

        rows.forEach(row => {
            const inVal = row.querySelector('.tIn').value;
            const outVal = row.querySelector('.tOut').value;
            const breakMins = parseInt(row.querySelector('.tBreak').value) || 0;
            const rowTotalTd = row.querySelector('.rowTotal');

            if (!inVal || !outVal) {
                rowTotalTd.textContent = '0.00 hrs';
                return;
            }

            const [ih, im] = inVal.split(':').map(Number);
            const [oh, om] = outVal.split(':').map(Number);

            let secIn = (ih * 3600) + (im * 60);
            let secOut = (oh * 3600) + (om * 60);

            if (secOut < secIn) secOut += 86400; // Cross midnight

            let netSec = (secOut - secIn) - (breakMins * 60);
            if (netSec < 0) netSec = 0;

            totalWeekSec += netSec;

            const dayHrs = netSec / 3600;
            rowTotalTd.textContent = `${dayHrs.toFixed(2)} hrs`;
        });

        const totalHrs = totalWeekSec / 3600;
        const regHrs = Math.min(totalHrs, otThreshold);
        const otHrs = Math.max(0, totalHrs - otThreshold);

        const regPay = regHrs * rate;
        const otRate = rate * otMult;
        const otPay = otHrs * otRate;
        const grossPay = regPay + otPay;

        resGrossBig.textContent = `$${grossPay.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
        resSummary.textContent = `Total ${totalHrs.toFixed(2)} Hours (${regHrs.toFixed(2)} Regular + ${otHrs.toFixed(2)} Overtime)`;

        stTotalHrs.textContent = `${totalHrs.toFixed(2)} hrs`;
        stRegularPay.textContent = `$${regPay.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
        stOvertimePay.textContent = `$${otPay.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
        stTotalMins.textContent = `${Math.round(totalWeekSec / 60).toLocaleString()} mins`;
    }

    timesheetBody.querySelectorAll('input').forEach(el => el.addEventListener('input', calculate));
    [hourlyRateInput, otRateMultInput, otThresholdInput].forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_efe3aec0');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_efe3aec0');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calculate();
        });
    }
});
</script>
@endsection
