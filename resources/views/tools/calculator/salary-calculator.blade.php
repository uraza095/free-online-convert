@extends('layouts.app', ['title' => 'Salary Calculator - Hourly to Annual, Overtime & Take-Home Pay', 'platforms' => $platforms])

@section('content')
<style>
    .salCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .salCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .salCalcBadge {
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
    .salCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .salCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .salCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Form Grids */
    .salFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .salField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .salField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .salInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .salInput:focus {
        outline: none;
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }

    /* Hero Banner */
    .salHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resSalBig {
        font-size: 42px;
        font-weight: 900;
        color: #34d399;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .salStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .salStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .salStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .salStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Schedule Table */
    .salTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
    }
    .salTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .salTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
    }
    .salTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .salGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .salGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="salCalcWrap">
    <div class="salCalcHeader">
        <div class="salCalcBadge"><i class="fas fa-money-bill-wave"></i> Wage Conversion, Overtime & Take-Home Estimator</div>
        <h1 class="salCalcTitle">Salary Calculator</h1>
        <p class="salCalcSub">Convert hourly wages, daily rates, and monthly pay into annual salary equivalents, model overtime hours, and estimate net take-home pay.</p>
    </div>

    <div class="salCalcCard">
        <!-- Form Inputs -->
        <div class="salFormGrid">
            <div class="salField">
                <label for="slCurrency"><i class="fas fa-coins" style="color: #ea580c;"></i> Currency Symbol:</label>
                <select id="slCurrency" class="salInput">
                    <option value="$" selected>$ USD / CAD / AUD</option>
                    <option value="€">€ EUR (Euro)</option>
                    <option value="£">£ GBP (Pound)</option>
                    <option value="¥">¥ JPY / CNY</option>
                    <option value="₹">₹ INR (Rupee)</option>
                </select>
            </div>

            <div class="salField">
                <label for="slAmount"><i class="fas fa-wallet" style="color: #059669;"></i> Salary / Wage Amount:</label>
                <input type="number" id="slAmount" class="salInput" value="35.00" min="0" step="any">
            </div>

            <div class="salField">
                <label for="slFreq"><i class="fas fa-clock" style="color: #2563eb;"></i> Pay Frequency:</label>
                <select id="slFreq" class="salInput">
                    <option value="hourly" selected>Hourly</option>
                    <option value="daily">Daily</option>
                    <option value="weekly">Weekly</option>
                    <option value="biweekly">Bi-Weekly (Every 2 weeks)</option>
                    <option value="semimonthly">Semi-Monthly (2x/month)</option>
                    <option value="monthly">Monthly</option>
                    <option value="annual">Annual / Yearly</option>
                </select>
            </div>

            <div class="salField">
                <label for="slHours"><i class="fas fa-business-time" style="color: #4f46e5;"></i> Hours per Week:</label>
                <input type="number" id="slHours" class="salInput" value="40" min="1" max="168" step="any">
            </div>

            <div class="salField">
                <label for="slDays"><i class="fas fa-calendar-day" style="color: #ec4899;"></i> Days per Week:</label>
                <input type="number" id="slDays" class="salInput" value="5" min="1" max="7" step="any">
            </div>

            <div class="salField">
                <label for="slOtHours"><i class="fas fa-bolt" style="color: #ea580c;"></i> Overtime Hours / Wk (1.5x):</label>
                <input type="number" id="slOtHours" class="salInput" value="0" min="0" max="60" step="any">
            </div>

            <div class="salField">
                <label for="slHolidays"><i class="fas fa-plane" style="color: #0284c7;"></i> Unpaid Vacation (Wks/yr):</label>
                <input type="number" id="slHolidays" class="salInput" value="0" min="0" max="52" step="any">
            </div>

            <div class="salField">
                <label for="slTaxRate"><i class="fas fa-receipt" style="color: #64748b;"></i> Estimated Total Tax (%):</label>
                <input type="number" id="slTaxRate" class="salInput" value="22.0" min="0" max="80" step="any">
            </div>
        </div>

        <!-- Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnCalcSalary" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(5, 150, 105, 0.25); transition: transform 0.15s;">
                <i class="fas fa-calculator"></i> Calculate Take-Home Salary
            </button>
            <button type="button" id="btnResetSalary" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>

        <!-- Hero Result Card -->
        <div class="salHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Total Annual Gross Salary</div>
            <div class="resSalBig" id="resSalBig">$72,800.00 / yr</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Monthly Gross: $6,066.67 &bull; Estimated Net Take-Home: $56,784.00 / yr ($4,732.00 / mo)</div>
        </div>

        <!-- Metrics Grid -->
        <div class="salStatsGrid">
            <div class="salStatBox">
                <div class="salStatLbl">Monthly Take-Home (Net)</div>
                <div class="salStatVal" id="stNetMonthly" style="color: #059669;">$4,732.00</div>
            </div>
            <div class="salStatBox">
                <div class="salStatLbl">Bi-Weekly Paycheck (Gross)</div>
                <div class="salStatVal" id="stGrossBiWeekly" style="color: #4f46e5;">$2,800.00</div>
            </div>
            <div class="salStatBox">
                <div class="salStatLbl">Estimated Annual Taxes</div>
                <div class="salStatVal" id="stAnnualTax" style="color: #ea580c;">$16,016.00</div>
            </div>
            <div class="salStatBox">
                <div class="salStatLbl">Equivalent Hourly Rate</div>
                <div class="salStatVal" id="stHourlyEq" style="color: #0284c7;">$35.00 / hr</div>
            </div>
        </div>

        <!-- Conversion Breakdown Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-table" style="color: #059669;"></i> Salary Conversion Matrix (Gross vs. Net):</div>
        <div class="salTableWrap">
            <table class="salTable">
                <thead>
                    <tr>
                        <th>Pay Period</th>
                        <th>Gross Pay</th>
                        <th>Estimated Tax Paid</th>
                        <th>Net Take-Home Pay</th>
                    </tr>
                </thead>
                <tbody id="salTableBody">
                    <!-- Populated dynamically -->
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="salGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #059669;"></i> Standard Work Year Metrics</h4>
            <ul class="salGuideList">
                <li><strong>2,080 Hours Benchmark:</strong> A standard 40-hour work week equals 2,080 hours per year ($40\text{ hrs} \times 52\text{ weeks}$).</li>
                <li><strong>Gross vs. Net:</strong> Gross salary is your total contracted wage before payroll deductions (Federal/State income tax, FICA Social Security & Medicare, 401k).</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const slCurrency = document.getElementById('slCurrency');
    const slAmount = document.getElementById('slAmount');
    const slFreq = document.getElementById('slFreq');
    const slHours = document.getElementById('slHours');
    const slDays = document.getElementById('slDays');
    const slOtHours = document.getElementById('slOtHours');
    const slHolidays = document.getElementById('slHolidays');
    const slTaxRate = document.getElementById('slTaxRate');

    const resSalBig = document.getElementById('resSalBig');
    const resSummary = document.getElementById('resSummary');

    const stNetMonthly = document.getElementById('stNetMonthly');
    const stGrossBiWeekly = document.getElementById('stGrossBiWeekly');
    const stAnnualTax = document.getElementById('stAnnualTax');
    const stHourlyEq = document.getElementById('stHourlyEq');
    const salTableBody = document.getElementById('salTableBody');

    function fmt(n) {
        const c = slCurrency.value;
        return `${c}${n.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
    }

    function calculate() {
        const rawAmt = parseFloat(slAmount.value) || 0;
        const freq = slFreq.value;
        const hpw = Math.max(1, parseFloat(slHours.value) || 40);
        const dpw = Math.max(1, parseFloat(slDays.value) || 5);
        const otHours = Math.max(0, parseFloat(slOtHours.value) || 0);
        const unpaidWeeks = Math.min(51, Math.max(0, parseFloat(slHolidays.value) || 0));
        const paidWeeks = 52 - unpaidWeeks;
        const taxPct = (parseFloat(slTaxRate.value) || 0) / 100;

        // Determine base hourly wage
        let baseHourly = 0;
        if (freq === 'hourly') {
            baseHourly = rawAmt;
        } else if (freq === 'daily') {
            const hpd = hpw / dpw;
            baseHourly = hpd > 0 ? rawAmt / hpd : 0;
        } else if (freq === 'weekly') {
            baseHourly = hpw > 0 ? rawAmt / hpw : 0;
        } else if (freq === 'biweekly') {
            baseHourly = (hpw * 2) > 0 ? rawAmt / (hpw * 2) : 0;
        } else if (freq === 'semimonthly') {
            const annual = rawAmt * 24;
            const totalHours = hpw * paidWeeks;
            baseHourly = totalHours > 0 ? annual / totalHours : 0;
        } else if (freq === 'monthly') {
            const annual = rawAmt * 12;
            const totalHours = hpw * paidWeeks;
            baseHourly = totalHours > 0 ? annual / totalHours : 0;
        } else if (freq === 'annual') {
            const totalHours = hpw * paidWeeks;
            baseHourly = totalHours > 0 ? rawAmt / totalHours : 0;
        }

        const regularWeeklyPay = baseHourly * hpw;
        const otWeeklyPay = otHours * (baseHourly * 1.5);
        const totalWeeklyGross = regularWeeklyPay + otWeeklyPay;

        const annualGross = totalWeeklyGross * paidWeeks;
        const annualTax = annualGross * taxPct;
        const annualNet = annualGross - annualTax;

        const monthlyGross = annualGross / 12;
        const monthlyNet = annualNet / 12;
        const biweeklyGross = annualGross / 26;

        resSalBig.textContent = `${fmt(annualGross)} / yr`;
        resSummary.textContent = `Monthly Gross: ${fmt(monthlyGross)} \u2022 Estimated Net Take-Home: ${fmt(annualNet)} / yr (${fmt(monthlyNet)} / mo)`;

        stNetMonthly.textContent = fmt(monthlyNet);
        stGrossBiWeekly.textContent = fmt(biweeklyGross);
        stAnnualTax.textContent = fmt(annualTax);
        stHourlyEq.textContent = `${fmt(baseHourly)} / hr`;

        // Populate Table Matrix
        const rows = [
            { period: 'Hourly', mult: 1 / (hpw * paidWeeks) },
            { period: 'Daily', mult: 1 / (dpw * paidWeeks) },
            { period: 'Weekly', mult: 1 / 52 },
            { period: 'Bi-Weekly (26x)', mult: 1 / 26 },
            { period: 'Semi-Monthly (24x)', mult: 1 / 24 },
            { period: 'Monthly (12x)', mult: 1 / 12 },
            { period: 'Quarterly (4x)', mult: 1 / 4 },
            { period: 'Annual (Yearly)', mult: 1 }
        ];

        salTableBody.innerHTML = '';
        rows.forEach(r => {
            const g = annualGross * r.mult;
            const t = g * taxPct;
            const n = g - t;

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong>${r.period}</strong></td>
                <td style="font-weight: 700; color: #0f172a;">${fmt(g)}</td>
                <td style="color: #ea580c;">${fmt(t)}</td>
                <td style="font-weight: 800; color: #059669;">${fmt(n)}</td>
            `;
            salTableBody.appendChild(tr);
        });
    }

    [slCurrency, slAmount, slFreq, slHours, slDays, slOtHours, slHolidays, slTaxRate].forEach(el => el.addEventListener('input', calculate));

    const btnCalc = document.getElementById('btnCalcSalary');
    if (btnCalc) {
        btnCalc.addEventListener('click', calculate);
    }
    const btnReset = document.getElementById('btnResetSalary');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            slAmount.value = "35.00";
            slFreq.value = "hourly";
            slHours.value = 40;
            slDays.value = 5;
            slOtHours.value = 0;
            slHolidays.value = 0;
            slTaxRate.value = 22.0;
            calculate();
        });
    }

    calculate();
});
</script>
@endsection
