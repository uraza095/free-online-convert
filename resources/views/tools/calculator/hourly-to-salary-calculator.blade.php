@extends('layouts.app', ['title' => 'Hourly to Salary Calculator - Wage Converter & Overtime Pay', 'platforms' => $platforms])

@section('content')
<style>
    .h2sCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .h2sCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .h2sCalcBadge {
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
    .h2sCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .h2sCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .h2sCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .h2sTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .h2sTabBtn {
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
    .h2sTabBtn.active {
        background: #ecfdf5;
        color: #059669;
    }

    /* Form Grids */
    .h2sFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .h2sField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .h2sField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .h2sInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .h2sInput:focus {
        outline: none;
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }

    /* Hero Banner */
    .h2sHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resH2sBig {
        font-size: 42px;
        font-weight: 900;
        color: #34d399;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .h2sStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .h2sStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .h2sStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .h2sStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Schedule Table */
    .h2sTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
    }
    .h2sTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .h2sTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
    }
    .h2sTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .h2sGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .h2sGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="h2sCalcWrap">
    <div class="h2sCalcHeader">
        <div class="h2sCalcBadge"><i class="fas fa-arrows-rotate"></i> Wage Conversion & Overtime Simulator</div>
        <h1 class="h2sCalcTitle">Hourly to Salary Calculator</h1>
        <p class="h2sCalcSub">Convert between hourly wage and yearly salary, include overtime pay, adjust for vacation time, and calculate net take-home earnings.</p>
    </div>

    <div class="h2sCalcCard">
        <!-- Tabs -->
        <div class="h2sTabs">
            <button type="button" class="h2sTabBtn active" id="tabHourlyToSalary"><i class="fas fa-clock"></i> Hourly &rarr; Annual Salary</button>
            <button type="button" class="h2sTabBtn" id="tabSalaryToHourly"><i class="fas fa-briefcase"></i> Annual Salary &rarr; Hourly Rate</button>
        </div>

        <!-- Form Inputs -->
        <div class="h2sFormGrid">
            <div class="h2sField">
                <label for="hsCurrency"><i class="fas fa-coins" style="color: #ea580c;"></i> Currency Symbol:</label>
                <select id="hsCurrency" class="h2sInput">
                    <option value="$" selected>$ USD / CAD / AUD</option>
                    <option value="€">€ EUR (Euro)</option>
                    <option value="£">£ GBP (Pound)</option>
                    <option value="¥">¥ JPY / CNY</option>
                    <option value="₹">₹ INR (Rupee)</option>
                </select>
            </div>

            <div class="h2sField">
                <label for="hsMainVal" id="hsMainLbl"><i class="fas fa-money-bill-1-wave" style="color: #059669;"></i> Hourly Wage ($/hr):</label>
                <input type="number" id="hsMainVal" class="h2sInput" value="30.00" min="0" step="any">
            </div>

            <div class="h2sField">
                <label for="hsHours"><i class="fas fa-business-time" style="color: #4f46e5;"></i> Regular Hours / Week:</label>
                <input type="number" id="hsHours" class="h2sInput" value="40" min="1" max="168" step="any">
            </div>

            <div class="h2sField">
                <label for="hsOtHours"><i class="fas fa-bolt" style="color: #ea580c;"></i> Overtime Hours / Wk (1.5x):</label>
                <input type="number" id="hsOtHours" class="h2sInput" value="0" min="0" max="60" step="any">
            </div>

            <div class="h2sField">
                <label for="hsVacation"><i class="fas fa-plane" style="color: #0284c7;"></i> Unpaid Vacation (Wks/yr):</label>
                <input type="number" id="hsVacation" class="h2sInput" value="0" min="0" max="52" step="any">
            </div>

            <div class="h2sField">
                <label for="hsTaxRate"><i class="fas fa-receipt" style="color: #64748b;"></i> Estimated Tax Rate (%):</label>
                <input type="number" id="hsTaxRate" class="h2sInput" value="20.0" min="0" max="80" step="any">
            </div>
        </div>

        <!-- Hero Result Card -->
        <div class="h2sHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroHsLbl">Equivalent Annual Salary</div>
            <div class="resH2sBig" id="resH2sBig">$62,400.00 / yr</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Monthly Pay: $5,200.00 &bull; Estimated Net Take-Home: $49,920.00 / yr ($4,160.00 / mo)</div>
        </div>

        <!-- Metrics Grid -->
        <div class="h2sStatsGrid">
            <div class="h2sStatBox">
                <div class="h2sStatLbl">Monthly Gross Pay</div>
                <div class="h2sStatVal" id="stMonthlyGross" style="color: #059669;">$5,200.00</div>
            </div>
            <div class="h2sStatBox">
                <div class="h2sStatLbl">Bi-Weekly Paycheck</div>
                <div class="h2sStatVal" id="stBiWeeklyGross" style="color: #4f46e5;">$2,400.00</div>
            </div>
            <div class="h2sStatBox">
                <div class="h2sStatLbl">Weekly Gross Pay</div>
                <div class="h2sStatVal" id="stWeeklyGross" style="color: #2563eb;">$1,200.00</div>
            </div>
            <div class="h2sStatBox">
                <div class="h2sStatLbl">Daily Rate (8 hrs)</div>
                <div class="h2sStatVal" id="stDailyRate" style="color: #ea580c;">$240.00</div>
            </div>
        </div>

        <!-- Conversion Breakdown Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-table" style="color: #059669;"></i> Complete Payroll Breakdown (Gross vs. Net):</div>
        <div class="h2sTableWrap">
            <table class="h2sTable">
                <thead>
                    <tr>
                        <th>Frequency</th>
                        <th>Gross Pay</th>
                        <th>Tax Deducted</th>
                        <th>Net Take-Home Pay</th>
                    </tr>
                </thead>
                <tbody id="h2sTableBody">
                    <!-- Populated dynamically -->
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="h2sGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #059669;"></i> Quick Conversion Rules of Thumb</h4>
            <ul class="h2sGuideList">
                <li><strong>The 2,000 / 2,080 Shortcut:</strong> Double your hourly wage and add three zeros to get your approximate annual salary (e.g. $\$30/\text{hr} \times 2,000 = \$60,000/\text{yr}$ or $\times 2,080 = \$62,400/\text{yr}$).</li>
                <li><strong>Overtime Pay:</strong> Hours worked in excess of 40 in a single workweek are legally mandated in the US to be compensated at $\ge 1.5\times$ regular base rate.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabHourlyToSalary = document.getElementById('tabHourlyToSalary');
    const tabSalaryToHourly = document.getElementById('tabSalaryToHourly');

    const hsCurrency = document.getElementById('hsCurrency');
    const hsMainVal = document.getElementById('hsMainVal');
    const hsMainLbl = document.getElementById('hsMainLbl');
    const hsHours = document.getElementById('hsHours');
    const hsOtHours = document.getElementById('hsOtHours');
    const hsVacation = document.getElementById('hsVacation');
    const hsTaxRate = document.getElementById('hsTaxRate');

    const heroHsLbl = document.getElementById('heroHsLbl');
    const resH2sBig = document.getElementById('resH2sBig');
    const resSummary = document.getElementById('resSummary');

    const stMonthlyGross = document.getElementById('stMonthlyGross');
    const stBiWeeklyGross = document.getElementById('stBiWeeklyGross');
    const stWeeklyGross = document.getElementById('stWeeklyGross');
    const stDailyRate = document.getElementById('stDailyRate');
    const h2sTableBody = document.getElementById('h2sTableBody');

    let mode = 'hourlyToSalary'; // or salaryToHourly

    tabHourlyToSalary.onclick = () => {
        mode = 'hourlyToSalary';
        tabHourlyToSalary.classList.add('active');
        tabSalaryToHourly.classList.remove('active');
        hsMainLbl.innerHTML = '<i class="fas fa-money-bill-1-wave" style="color: #059669;"></i> Hourly Wage ($/hr):';
        heroHsLbl.textContent = 'Equivalent Annual Salary';
        if (parseFloat(hsMainVal.value) > 1000) hsMainVal.value = 30;
        calculate();
    };

    tabSalaryToHourly.onclick = () => {
        mode = 'salaryToHourly';
        tabSalaryToHourly.classList.add('active');
        tabHourlyToSalary.classList.remove('active');
        hsMainLbl.innerHTML = '<i class="fas fa-briefcase" style="color: #059669;"></i> Annual Salary ($/yr):';
        heroHsLbl.textContent = 'Equivalent Hourly Rate';
        if (parseFloat(hsMainVal.value) < 1000) hsMainVal.value = 65000;
        calculate();
    };

    function fmt(n) {
        const c = hsCurrency.value;
        return `${c}${n.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
    }

    function calculate() {
        const val = parseFloat(hsMainVal.value) || 0;
        const hpw = Math.max(1, parseFloat(hsHours.value) || 40);
        const otHours = Math.max(0, parseFloat(hsOtHours.value) || 0);
        const unpaidWeeks = Math.min(51, Math.max(0, parseFloat(hsVacation.value) || 0));
        const paidWeeks = 52 - unpaidWeeks;
        const taxPct = (parseFloat(hsTaxRate.value) || 0) / 100;

        let baseHourly = 0;
        let annualGross = 0;

        if (mode === 'hourlyToSalary') {
            baseHourly = val;
            const regWeekly = baseHourly * hpw;
            const otWeekly = otHours * (baseHourly * 1.5);
            const totalWeekly = regWeekly + otWeekly;
            annualGross = totalWeekly * paidWeeks;
        } else {
            annualGross = val;
            const effectiveWeeklyHours = hpw + (otHours * 1.5);
            const totalPaidHours = effectiveWeeklyHours * paidWeeks;
            baseHourly = totalPaidHours > 0 ? annualGross / totalPaidHours : 0;
        }

        const annualTax = annualGross * taxPct;
        const annualNet = annualGross - annualTax;

        const monthlyGross = annualGross / 12;
        const monthlyNet = annualNet / 12;
        const biweeklyGross = annualGross / 26;
        const weeklyGross = annualGross / 52;
        const dailyRate = baseHourly * (hpw / 5);

        if (mode === 'hourlyToSalary') {
            resH2sBig.textContent = `${fmt(annualGross)} / yr`;
            resSummary.textContent = `Monthly Pay: ${fmt(monthlyGross)} \u2022 Estimated Net Take-Home: ${fmt(annualNet)} / yr (${fmt(monthlyNet)} / mo)`;
        } else {
            resH2sBig.textContent = `${fmt(baseHourly)} / hr`;
            resSummary.textContent = `Annual Gross: ${fmt(annualGross)} \u2022 Estimated Net Take-Home: ${fmt(annualNet)} / yr (${fmt(monthlyNet)} / mo)`;
        }

        stMonthlyGross.textContent = fmt(monthlyGross);
        stBiWeeklyGross.textContent = fmt(biweeklyGross);
        stWeeklyGross.textContent = fmt(weeklyGross);
        stDailyRate.textContent = fmt(dailyRate);

        const rows = [
            { period: 'Hourly Rate', gross: baseHourly },
            { period: 'Daily Pay (8 hrs)', gross: dailyRate },
            { period: 'Weekly (52x)', gross: weeklyGross },
            { period: 'Bi-Weekly (26x)', gross: biweeklyGross },
            { period: 'Semi-Monthly (24x)', gross: annualGross / 24 },
            { period: 'Monthly (12x)', gross: monthlyGross },
            { period: 'Annual Salary', gross: annualGross }
        ];

        h2sTableBody.innerHTML = '';
        rows.forEach(r => {
            const t = r.gross * taxPct;
            const n = r.gross - t;
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong>${r.period}</strong></td>
                <td style="font-weight: 700; color: #0f172a;">${fmt(r.gross)}</td>
                <td style="color: #ea580c;">${fmt(t)}</td>
                <td style="font-weight: 800; color: #059669;">${fmt(n)}</td>
            `;
            h2sTableBody.appendChild(tr);
        });
    }

    [hsCurrency, hsMainVal, hsHours, hsOtHours, hsVacation, hsTaxRate].forEach(el => el.addEventListener('input', calculate));

    calculate();
});
</script>
@endsection
