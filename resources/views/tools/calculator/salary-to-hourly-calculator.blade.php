@extends('layouts.app', ['title' => 'Salary to Hourly Calculator - True Hourly Wage & PTO Converter', 'platforms' => $platforms])

@section('content')
<style>
    .s2hCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .s2hCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .s2hCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.15) 0%, rgba(99, 102, 241, 0.15) 100%);
        color: #4f46e5;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .s2hCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .s2hCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .s2hCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Form Grids */
    .s2hFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .s2hField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .s2hField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .s2hInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .s2hInput:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }

    /* Hero Banner */
    .s2hHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resS2hBig {
        font-size: 42px;
        font-weight: 900;
        color: #818cf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .s2hStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .s2hStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .s2hStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .s2hStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Schedule Table */
    .s2hTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
    }
    .s2hTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .s2hTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
    }
    .s2hTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .s2hGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .s2hGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="s2hCalcWrap">
    <div class="s2hCalcHeader">
        <div class="s2hCalcBadge"><i class="fas fa-money-check-dollar"></i> True Hourly Wage & Overtime Analyzer</div>
        <h1 class="s2hCalcTitle">Salary to Hourly Calculator</h1>
        <p class="s2hCalcSub">Calculate your true hourly wage from your yearly salary, factor in annual cash bonuses, accounting for actual hours worked per week and paid time off.</p>
    </div>

    <div class="s2hCalcCard">
        <!-- Form Inputs -->
        <div class="s2hFormGrid">
            <div class="s2hField">
                <label for="shCurrency"><i class="fas fa-coins" style="color: #ea580c;"></i> Currency Symbol:</label>
                <select id="shCurrency" class="s2hInput">
                    <option value="$" selected>$ USD / CAD / AUD</option>
                    <option value="€">€ EUR (Euro)</option>
                    <option value="£">£ GBP (Pound)</option>
                    <option value="¥">¥ JPY / CNY</option>
                    <option value="₹">₹ INR (Rupee)</option>
                </select>
            </div>

            <div class="s2hField">
                <label for="shSalary"><i class="fas fa-briefcase" style="color: #4f46e5;"></i> Annual Base Salary ($):</label>
                <input type="number" id="shSalary" class="s2hInput" value="75000" min="0" step="any">
            </div>

            <div class="s2hField">
                <label for="shBonus"><i class="fas fa-gift" style="color: #059669;"></i> Annual Bonus / Incentives ($):</label>
                <input type="number" id="shBonus" class="s2hInput" value="5000" min="0" step="any">
            </div>

            <div class="s2hField">
                <label for="shHours"><i class="fas fa-clock" style="color: #2563eb;"></i> Actual Hours Worked / Week:</label>
                <input type="number" id="shHours" class="s2hInput" value="40" min="1" max="168" step="any">
            </div>

            <div class="s2hField">
                <label for="shPto"><i class="fas fa-umbrella-beach" style="color: #ec4899;"></i> Paid Vacation / PTO (Days/yr):</label>
                <input type="number" id="shPto" class="s2hInput" value="15" min="0" max="100" step="any">
            </div>

            <div class="s2hField">
                <label for="shTaxRate"><i class="fas fa-receipt" style="color: #64748b;"></i> Estimated Tax Rate (%):</label>
                <input type="number" id="shTaxRate" class="s2hInput" value="22.0" min="0" max="80" step="any">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_2b664427" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(5, 150, 105, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-calculator"></i> Calculate Salary To Hourly
            </button>
            <button type="button" id="btnResetTool_2b664427" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="s2hHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">True Effective Hourly Wage</div>
            <div class="resS2hBig" id="resS2hBig">$38.46 / hr</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Unadjusted Base Wage: $36.06 / hr &bull; Total Annual Compensation: $80,000.00</div>
        </div>

        <!-- Metrics Grid -->
        <div class="s2hStatsGrid">
            <div class="s2hStatBox">
                <div class="s2hStatLbl">Total Annual Compensation</div>
                <div class="s2hStatVal" id="stTotalComp" style="color: #4f46e5;">$80,000.00</div>
            </div>
            <div class="s2hStatBox">
                <div class="s2hStatLbl">Monthly Take-Home (Net)</div>
                <div class="s2hStatVal" id="stNetMonthly" style="color: #059669;">$5,200.00</div>
            </div>
            <div class="s2hStatBox">
                <div class="s2hStatLbl">Daily Rate (8 hrs)</div>
                <div class="s2hStatVal" id="stDailyRate" style="color: #2563eb;">$307.69</div>
            </div>
            <div class="s2hStatBox">
                <div class="s2hStatLbl">Annual Hours Worked</div>
                <div class="s2hStatVal" id="stTotalHours">1,960 Hours</div>
            </div>
        </div>

        <!-- Breakdown Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-table" style="color: #4f46e5;"></i> Compensation & Payroll Matrix (Gross vs. Net):</div>
        <div class="s2hTableWrap">
            <table class="s2hTable">
                <thead>
                    <tr>
                        <th>Interval</th>
                        <th>Gross Compensation</th>
                        <th>Tax Withheld</th>
                        <th>Net Take-Home Pay</th>
                    </tr>
                </thead>
                <tbody id="s2hTableBody">
                    <!-- Populated dynamically -->
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="s2hGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #4f46e5;"></i> Why Calculate True Hourly Rate?</h4>
            <ul class="s2hGuideList">
                <li><strong>Salary Overwork Effect:</strong> If you earn $\$80,000/\text{yr}$ on salary but work 55 hours/week, your true hourly rate drops from $\$38.46/\text{hr}$ to $\$27.97/\text{hr}$.</li>
                <li><strong>Bonus & PTO Impact:</strong> Adding annual cash bonuses and factoring in 3 weeks of paid PTO raises your hourly value per productive working hour.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const shCurrency = document.getElementById('shCurrency');
    const shSalary = document.getElementById('shSalary');
    const shBonus = document.getElementById('shBonus');
    const shHours = document.getElementById('shHours');
    const shPto = document.getElementById('shPto');
    const shTaxRate = document.getElementById('shTaxRate');

    const resS2hBig = document.getElementById('resS2hBig');
    const resSummary = document.getElementById('resSummary');

    const stTotalComp = document.getElementById('stTotalComp');
    const stNetMonthly = document.getElementById('stNetMonthly');
    const stDailyRate = document.getElementById('stDailyRate');
    const stTotalHours = document.getElementById('stTotalHours');
    const s2hTableBody = document.getElementById('s2hTableBody');

    function fmt(n) {
        const c = shCurrency.value;
        return `${c}${n.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
    }

    function calculate() {
        const salary = parseFloat(shSalary.value) || 0;
        const bonus = parseFloat(shBonus.value) || 0;
        const hpw = Math.max(1, parseFloat(shHours.value) || 40);
        const ptoDays = Math.max(0, parseFloat(shPto.value) || 0);
        const taxPct = (parseFloat(shTaxRate.value) || 0) / 100;

        const totalComp = salary + bonus;
        const standardAnnualHours = hpw * 52;
        const unadjustedHourly = standardAnnualHours > 0 ? totalComp / standardAnnualHours : 0;

        // Actual productive working hours (deducting PTO days * daily hours)
        const dailyHours = hpw / 5;
        const ptoHours = ptoDays * dailyHours;
        const actualHoursWorked = Math.max(1, standardAnnualHours - ptoHours);

        // Effective hourly rate
        const effectiveHourly = totalComp / actualHoursWorked;

        const annualTax = totalComp * taxPct;
        const annualNet = totalComp - annualTax;

        const monthlyGross = totalComp / 12;
        const monthlyNet = annualNet / 12;
        const biweeklyGross = totalComp / 26;
        const weeklyGross = totalComp / 52;
        const dailyRate = unadjustedHourly * dailyHours;

        resS2hBig.textContent = `${fmt(effectiveHourly)} / hr`;
        resSummary.textContent = `Unadjusted Base Wage: ${fmt(unadjustedHourly)} / hr \u2022 Total Annual Compensation: ${fmt(totalComp)}`;

        stTotalComp.textContent = fmt(totalComp);
        stNetMonthly.textContent = fmt(monthlyNet);
        stDailyRate.textContent = fmt(dailyRate);
        stTotalHours.textContent = `${actualHoursWorked.toLocaleString()} Hours`;

        const rows = [
            { period: 'Effective Hourly (PTO Adjusted)', gross: effectiveHourly },
            { period: 'Standard Hourly (2,080 hrs)', gross: unadjustedHourly },
            { period: 'Daily Pay (8 hrs)', gross: dailyRate },
            { period: 'Weekly (52x)', gross: weeklyGross },
            { period: 'Bi-Weekly (26x)', gross: biweeklyGross },
            { period: 'Monthly (12x)', gross: monthlyGross },
            { period: 'Annual Compensation', gross: totalComp }
        ];

        s2hTableBody.innerHTML = '';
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
            s2hTableBody.appendChild(tr);
        });
    }

    [shCurrency, shSalary, shBonus, shHours, shPto, shTaxRate].forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_2b664427');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_2b664427');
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
