@extends('layouts.app', ['title' => 'Overtime Calculator - Time and a Half & Double Time Pay', 'platforms' => $platforms])

@section('content')
<style>
    .otCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .otCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .otCalcBadge {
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
    .otCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .otCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .otCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Form Grids */
    .otFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .otField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .otField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .otInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .otInput:focus {
        outline: none;
        border-color: #ea580c;
        box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.15);
    }

    /* Hero Banner */
    .otHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resOtBig {
        font-size: 42px;
        font-weight: 900;
        color: #fb923c;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .otStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .otStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .otStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .otStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Schedule Table */
    .otTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
    }
    .otTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .otTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
    }
    .otTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .otGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .otGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="otCalcWrap">
    <div class="otCalcHeader">
        <div class="otCalcBadge"><i class="fas fa-bolt"></i> 1.5x Time &amp; a Half, 2.0x Double Time Pay</div>
        <h1 class="otCalcTitle">Overtime Calculator</h1>
        <p class="otCalcSub">Calculate exact overtime earnings for time-and-a-half (1.5x), double time (2.0x), and holiday rates, plus total gross and take-home pay.</p>
    </div>

    <div class="otCalcCard">
        <!-- Form Inputs -->
        <div class="otFormGrid">
            <div class="otField">
                <label for="otCurrency"><i class="fas fa-coins" style="color: #ea580c;"></i> Currency Symbol:</label>
                <select id="otCurrency" class="otInput">
                    <option value="$" selected>$ USD / CAD / AUD</option>
                    <option value="€">€ EUR (Euro)</option>
                    <option value="£">£ GBP (Pound)</option>
                    <option value="¥">¥ JPY / CNY</option>
                    <option value="₹">₹ INR (Rupee)</option>
                </select>
            </div>

            <div class="otField">
                <label for="otBaseRate"><i class="fas fa-wallet" style="color: #059669;"></i> Regular Hourly Rate ($/hr):</label>
                <input type="number" id="otBaseRate" class="otInput" value="28.00" min="0" step="any">
            </div>

            <div class="otField">
                <label for="otRegHours"><i class="fas fa-clock" style="color: #4f46e5;"></i> Regular Hours / Week:</label>
                <input type="number" id="otRegHours" class="otInput" value="40" min="0" max="80" step="any">
            </div>

            <div class="otField">
                <label for="otHalfHours"><i class="fas fa-bolt" style="color: #ea580c;"></i> 1.5x Overtime Hours / Wk:</label>
                <input type="number" id="otHalfHours" class="otInput" value="10" min="0" max="80" step="any">
            </div>

            <div class="otField">
                <label for="otDoubleHours"><i class="fas fa-star" style="color: #ec4899;"></i> 2.0x Double Time Hours / Wk:</label>
                <input type="number" id="otDoubleHours" class="otInput" value="0" min="0" max="80" step="any">
            </div>

            <div class="otField">
                <label for="otTaxRate"><i class="fas fa-receipt" style="color: #64748b;"></i> Estimated Total Tax (%):</label>
                <input type="number" id="otTaxRate" class="otInput" value="20.0" min="0" max="80" step="any">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_e213ba3c" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(79, 70, 229, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-calculator"></i> Calculate Overtime
            </button>
            <button type="button" id="btnResetTool_e213ba3c" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="otHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Total Weekly Gross Pay</div>
            <div class="resOtBig" id="resOtBig">$1,540.00 / wk</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Regular Pay: $1,120.00 &bull; Total Overtime Pay: $420.00 (27.27% of total pay)</div>
        </div>

        <!-- Metrics Grid -->
        <div class="otStatsGrid">
            <div class="otStatBox">
                <div class="otStatLbl">1.5x Overtime Hourly Rate</div>
                <div class="otStatVal" id="stHalfRate" style="color: #ea580c;">$42.00 / hr</div>
            </div>
            <div class="otStatBox">
                <div class="otStatLbl">2.0x Double Time Rate</div>
                <div class="otStatVal" id="stDoubleRate" style="color: #ec4899;">$56.00 / hr</div>
            </div>
            <div class="otStatBox">
                <div class="otStatLbl">Weekly Take-Home (Net)</div>
                <div class="otStatVal" id="stNetWeekly" style="color: #059669;">$1,232.00</div>
            </div>
            <div class="otStatBox">
                <div class="otStatLbl">Annualized Gross Pay</div>
                <div class="otStatVal" id="stAnnualGross" style="color: #4f46e5;">$80,080.00</div>
            </div>
        </div>

        <!-- Breakdown Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-table" style="color: #ea580c;"></i> Hours &amp; Earnings Schedule Breakdown:</div>
        <div class="otTableWrap">
            <table class="otTable">
                <thead>
                    <tr>
                        <th>Earnings Component</th>
                        <th>Rate Multiplier</th>
                        <th>Hourly Rate</th>
                        <th>Hours Worked</th>
                        <th>Total Gross Earned</th>
                    </tr>
                </thead>
                <tbody id="otTableBody">
                    <!-- Populated dynamically -->
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="otGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #ea580c;"></i> Fair Labor Standards Act (FLSA) Overtime Rules</h4>
            <ul class="otGuideList">
                <li><strong>Time and a Half (1.5x):</strong> Federal law requires employers to pay non-exempt employees $1.5\times$ their regular base rate for all hours worked over 40 in a workweek.</li>
                <li><strong>Double Time (2.0x):</strong> Mandated in states like California for hours worked beyond 12 in a single day, or for work beyond 8 hours on the 7th consecutive day of a workweek.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const otCurrency = document.getElementById('otCurrency');
    const otBaseRate = document.getElementById('otBaseRate');
    const otRegHours = document.getElementById('otRegHours');
    const otHalfHours = document.getElementById('otHalfHours');
    const otDoubleHours = document.getElementById('otDoubleHours');
    const otTaxRate = document.getElementById('otTaxRate');

    const resOtBig = document.getElementById('resOtBig');
    const resSummary = document.getElementById('resSummary');

    const stHalfRate = document.getElementById('stHalfRate');
    const stDoubleRate = document.getElementById('stDoubleRate');
    const stNetWeekly = document.getElementById('stNetWeekly');
    const stAnnualGross = document.getElementById('stAnnualGross');
    const otTableBody = document.getElementById('otTableBody');

    function fmt(n) {
        const c = otCurrency.value;
        return `${c}${n.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
    }

    function calculate() {
        const baseRate = parseFloat(otBaseRate.value) || 0;
        const regHours = Math.max(0, parseFloat(otRegHours.value) || 0);
        const halfHours = Math.max(0, parseFloat(otHalfHours.value) || 0);
        const doubleHours = Math.max(0, parseFloat(otDoubleHours.value) || 0);
        const taxPct = (parseFloat(otTaxRate.value) || 0) / 100;

        const halfRate = baseRate * 1.5;
        const doubleRate = baseRate * 2.0;

        const regPay = baseRate * regHours;
        const halfPay = halfRate * halfHours;
        const doublePay = doubleRate * doubleHours;
        const totalOtPay = halfPay + doublePay;

        const totalWeeklyGross = regPay + totalOtPay;
        const weeklyTax = totalWeeklyGross * taxPct;
        const weeklyNet = totalWeeklyGross - weeklyTax;
        const annualGross = totalWeeklyGross * 52;

        const otSharePct = totalWeeklyGross > 0 ? (totalOtPay / totalWeeklyGross) * 100 : 0;

        resOtBig.textContent = `${fmt(totalWeeklyGross)} / wk`;
        resSummary.textContent = `Regular Pay: ${fmt(regPay)} \u2022 Total Overtime Pay: ${fmt(totalOtPay)} (${otSharePct.toFixed(2)}% of total pay)`;

        stHalfRate.textContent = `${fmt(halfRate)} / hr`;
        stDoubleRate.textContent = `${fmt(doubleRate)} / hr`;
        stNetWeekly.textContent = fmt(weeklyNet);
        stAnnualGross.textContent = fmt(annualGross);

        const rows = [
            { name: 'Regular Pay', mult: '1.0x (Standard)', rate: baseRate, hours: regHours, total: regPay },
            { name: 'Overtime Pay', mult: '1.5x (Time & a Half)', rate: halfRate, hours: halfHours, total: halfPay },
            { name: 'Double Time Pay', mult: '2.0x (Double Time)', rate: doubleRate, hours: doubleHours, total: doublePay },
            { name: 'Total Weekly Compensation', mult: '—', rate: '—', hours: regHours + halfHours + doubleHours, total: totalWeeklyGross, isTotal: true }
        ];

        otTableBody.innerHTML = '';
        rows.forEach(r => {
            const tr = document.createElement('tr');
            if (r.isTotal) {
                tr.style.background = '#f8fafc';
                tr.innerHTML = `
                    <td><strong>${r.name}</strong></td>
                    <td>${r.mult}</td>
                    <td>${r.rate}</td>
                    <td><strong>${r.hours} hrs</strong></td>
                    <td style="font-weight: 800; color: #ea580c; font-size: 15px;">${fmt(r.total)}</td>
                `;
            } else {
                tr.innerHTML = `
                    <td><strong>${r.name}</strong></td>
                    <td>${r.mult}</td>
                    <td>${fmt(r.rate)}</td>
                    <td>${r.hours} hrs</td>
                    <td style="font-weight: 700; color: #0f172a;">${fmt(r.total)}</td>
                `;
            }
            otTableBody.appendChild(tr);
        });
    }

    [otCurrency, otBaseRate, otRegHours, otHalfHours, otDoubleHours, otTaxRate].forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_e213ba3c');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_e213ba3c');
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
