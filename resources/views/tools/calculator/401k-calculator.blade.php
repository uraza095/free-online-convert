@extends('layouts.app', ['title' => '401K Calculator - Estimate Your Retirement Savings & Employer Match', 'platforms' => $platforms])

@section('content')
<style>
    .kCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .kCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .kCalcBadge {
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
    .kCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .kCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .kCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Form Grid */
    .kFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .kField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .kField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .kInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .kInput:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }

    /* Hero Banner */
    .kHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resKBig {
        font-size: 42px;
        font-weight: 900;
        color: #34d399;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Progress Stack Bar */
    .kBarTrack {
        height: 12px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 99px;
        overflow: hidden;
        display: flex;
        margin: 14px 0 6px;
    }
    .kBarEmp {
        background: #38bdf8;
        height: 100%;
        transition: width 0.3s ease;
    }
    .kBarMatch {
        background: #a78bfa;
        height: 100%;
        transition: width 0.3s ease;
    }
    .kBarGains {
        background: #34d399;
        height: 100%;
        transition: width 0.3s ease;
    }
    .kBarLegend {
        display: flex;
        justify-content: space-between;
        font-size: 12px;
        color: #cbd5e1;
        flex-wrap: wrap;
        gap: 6px;
    }

    /* Metrics Grid */
    .kStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .kStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .kStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .kStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Table */
    .kTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
        max-height: 380px;
    }
    .kTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .kTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    .kTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .kGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        margin-top: 24px;
    }
    .kGuideBox h3 {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 12px;
    }
    .kGuideBox p {
        font-size: 14.5px;
        color: #475569;
        line-height: 1.6;
        margin-bottom: 12px;
    }
</style>

<div class="kCalcWrap">
    <div class="kCalcHeader">
        <div class="kCalcBadge">
            <i class="fas fa-piggy-bank"></i>
            <span>Financial Calculators</span>
        </div>
        <h1 class="kCalcTitle">401(k) Retirement Calculator</h1>
        <p class="kCalcSub">
            Forecast your retirement nest egg growth with your personal contributions, employer matching funds, and long-term investment compound returns.
        </p>
    </div>

    <div class="kCalcCard">
        <div class="kFormGrid">
            <div class="kField">
                <label for="kCurrency"><i class="fas fa-coins"></i> Currency</label>
                <select id="kCurrency" class="kInput">
                    <option value="$" selected>USD ($)</option>
                    <option value="€">EUR (€)</option>
                    <option value="£">GBP (£)</option>
                    <option value="₹">INR (₹)</option>
                    <option value="C$">CAD (C$)</option>
                    <option value="A$">AUD (A$)</option>
                    <option value="¥">JPY (¥)</option>
                </select>
            </div>

            <div class="kField">
                <label for="kCurrentAge"><i class="fas fa-user"></i> Current Age</label>
                <input type="number" id="kCurrentAge" class="kInput" value="30" min="18" max="80">
            </div>

            <div class="kField">
                <label for="kRetireAge"><i class="fas fa-umbrella-beach"></i> Retirement Age</label>
                <input type="number" id="kRetireAge" class="kInput" value="65" min="30" max="90">
            </div>

            <div class="kField">
                <label for="kCurrentBalance"><i class="fas fa-vault"></i> Current 401(k) Balance</label>
                <input type="number" id="kCurrentBalance" class="kInput" value="25000" min="0" step="1000">
            </div>

            <div class="kField">
                <label for="kSalary"><i class="fas fa-money-bill-wave"></i> Annual Salary</label>
                <input type="number" id="kSalary" class="kInput" value="75000" min="1000" step="2500">
            </div>

            <div class="kField">
                <label for="kContributionPct"><i class="fas fa-hand-holding-dollar"></i> Employee Contribution (%)</label>
                <input type="number" id="kContributionPct" class="kInput" value="8" min="0" max="100" step="0.5">
            </div>

            <div class="kField">
                <label for="kEmployerMatchPct"><i class="fas fa-building"></i> Employer Match Rate (%)</label>
                <input type="number" id="kEmployerMatchPct" class="kInput" value="50" min="0" max="100" step="5" title="e.g., 50% match of your contribution">
            </div>

            <div class="kField">
                <label for="kEmployerMatchLimit"><i class="fas fa-hand-paper"></i> Match Salary Cap (%)</label>
                <input type="number" id="kEmployerMatchLimit" class="kInput" value="6" min="0" max="100" step="0.5" title="Up to what % of salary employer matches">
            </div>

            <div class="kField">
                <label for="kAnnualReturn"><i class="fas fa-chart-line"></i> Expected Annual Return (%)</label>
                <input type="number" id="kAnnualReturn" class="kInput" value="7.5" min="0" max="25" step="0.1">
            </div>

            <div class="kField">
                <label for="kSalaryGrowth"><i class="fas fa-arrow-trend-up"></i> Annual Salary Increase (%)</label>
                <input type="number" id="kSalaryGrowth" class="kInput" value="2.5" min="0" max="15" step="0.5">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_93a861de" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(5, 150, 105, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-calculator"></i> Calculate 401k
            </button>
            <button type="button" id="btnResetTool_93a861de" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <div class="kHeroCard">
            <div style="font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #94a3b8; margin-bottom: 4px;">
                Projected 401(k) Balance at Age <span id="lblRetireAge">65</span>
            </div>
            <div id="resKBig" class="resKBig">$1,384,129.50</div>
            <div id="resKSummary" style="font-size: 14px; color: #cbd5e1;">
                Estimated Annual Retirement Income (4% Rule): $55,365.18 / year ($4,613.76 / mo)
            </div>

            <div class="kBarTrack">
                <div id="kBarEmp" class="kBarEmp" style="width: 25%;"></div>
                <div id="kBarMatch" class="kBarMatch" style="width: 10%;"></div>
                <div id="kBarGains" class="kBarGains" style="width: 65%;"></div>
            </div>
            <div class="kBarLegend">
                <span id="lblEmpShare"><strong style="color: #38bdf8;">■</strong> Employee: $340k</span>
                <span id="lblMatchShare"><strong style="color: #a78bfa;">■</strong> Employer Match: $128k</span>
                <span id="lblGainsShare"><strong style="color: #34d399;">■</strong> Investment Gains: $916k</span>
            </div>
        </div>

        <div class="kStatsGrid">
            <div class="kStatBox">
                <div class="kStatLbl">Total Employee Contributions</div>
                <div id="stEmpContrib" class="kStatVal" style="color: #38bdf8;">$340,120</div>
            </div>
            <div class="kStatBox">
                <div class="kStatLbl">Total Employer Match (Free Money)</div>
                <div id="stMatchContrib" class="kStatVal" style="color: #a78bfa;">$127,545</div>
            </div>
            <div class="kStatBox">
                <div class="kStatLbl">Compound Investment Gains</div>
                <div id="stGains" class="kStatVal" style="color: #16a34a;">+$891,464</div>
            </div>
            <div class="kStatBox">
                <div class="kStatLbl">Years to Accumulate</div>
                <div id="stYearsToRetire" class="kStatVal">35 Years</div>
            </div>
        </div>

        <div style="margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0;">Year-by-Year Growth Progression</h3>
            <span style="font-size: 12.5px; color: #64748b;">Annual contributions & compounding</span>
        </div>

        <div class="kTableWrap">
            <table class="kTable">
                <thead>
                    <tr>
                        <th>Age</th>
                        <th>Salary</th>
                        <th>Your Contribution</th>
                        <th>Employer Match</th>
                        <th>Investment Gains</th>
                        <th>End of Year Balance</th>
                    </tr>
                </thead>
                <tbody id="kScheduleBody">
                </tbody>
            </table>
        </div>
    </div>

    <div class="kGuideBox">
        <h3>Maximizing Your 401(k) Retirement Advantage</h3>
        <p>
            A 401(k) retirement plan provides significant advantages including pre-tax salary deductions, tax-deferred compounding, and employer-matching contributions.
        </p>
        <p>
            <strong>Never Leave Free Money on the Table:</strong> Always contribute at least enough to capture your full employer match. For example, a 50% match up to 6% of your salary represents an instantaneous 50% risk-free return on your investment.
        </p>
        <p>
            <strong>The Compounding Snowball:</strong> Notice in the growth table how your investment gains eventually eclipse both your personal and company contributions combined. Starting 5 to 10 years earlier dramatically multiplies your ultimate wealth.
        </p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const kCurrency = document.getElementById('kCurrency');
    const kCurrentAge = document.getElementById('kCurrentAge');
    const kRetireAge = document.getElementById('kRetireAge');
    const kCurrentBalance = document.getElementById('kCurrentBalance');
    const kSalary = document.getElementById('kSalary');
    const kContributionPct = document.getElementById('kContributionPct');
    const kEmployerMatchPct = document.getElementById('kEmployerMatchPct');
    const kEmployerMatchLimit = document.getElementById('kEmployerMatchLimit');
    const kAnnualReturn = document.getElementById('kAnnualReturn');
    const kSalaryGrowth = document.getElementById('kSalaryGrowth');

    const lblRetireAge = document.getElementById('lblRetireAge');
    const resKBig = document.getElementById('resKBig');
    const resKSummary = document.getElementById('resKSummary');
    const kBarEmp = document.getElementById('kBarEmp');
    const kBarMatch = document.getElementById('kBarMatch');
    const kBarGains = document.getElementById('kBarGains');
    const lblEmpShare = document.getElementById('lblEmpShare');
    const lblMatchShare = document.getElementById('lblMatchShare');
    const lblGainsShare = document.getElementById('lblGainsShare');

    const stEmpContrib = document.getElementById('stEmpContrib');
    const stMatchContrib = document.getElementById('stMatchContrib');
    const stGains = document.getElementById('stGains');
    const stYearsToRetire = document.getElementById('stYearsToRetire');
    const kScheduleBody = document.getElementById('kScheduleBody');

    function fmt(val) {
        const cur = kCurrency.value || '$';
        return cur + Number(val).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function calculate() {
        const curAge = parseInt(kCurrentAge.value, 10) || 30;
        const retAge = parseInt(kRetireAge.value, 10) || 65;
        let startBal = parseFloat(kCurrentBalance.value) || 0;
        let salary = parseFloat(kSalary.value) || 0;
        const empPct = (parseFloat(kContributionPct.value) || 0) / 100;
        const matchRate = (parseFloat(kEmployerMatchPct.value) || 0) / 100;
        const matchCap = (parseFloat(kEmployerMatchLimit.value) || 0) / 100;
        const retRate = (parseFloat(kAnnualReturn.value) || 0) / 100;
        const salGrowth = (parseFloat(kSalaryGrowth.value) || 0) / 100;

        lblRetireAge.textContent = retAge;

        const years = Math.max(0, retAge - curAge);
        if (years <= 0 || salary <= 0) {
            resKBig.textContent = fmt(startBal);
            resKSummary.textContent = 'Retirement age must be greater than current age';
            stEmpContrib.textContent = fmt(0);
            stMatchContrib.textContent = fmt(0);
            stGains.textContent = fmt(0);
            stYearsToRetire.textContent = '0 Years';
            kScheduleBody.innerHTML = '';
            return;
        }

        let balance = startBal;
        let totalEmp = startBal;
        let totalMatch = 0;
        let totalGains = 0;

        kScheduleBody.innerHTML = '';

        for (let y = 1; y <= years; y++) {
            const age = curAge + y;
            const empContrib = salary * empPct;

            const eligibleForMatch = Math.min(empPct, matchCap);
            const matchContrib = (salary * eligibleForMatch) * matchRate;

            const investmentGain = (balance + ((empContrib + matchContrib) / 2)) * retRate;

            balance += empContrib + matchContrib + investmentGain;
            totalEmp += empContrib;
            totalMatch += matchContrib;
            totalGains += investmentGain;

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong>Age ${age}</strong></td>
                <td>${fmt(salary)}</td>
                <td style="color: #38bdf8;">${fmt(empContrib)}</td>
                <td style="color: #a78bfa;">${fmt(matchContrib)}</td>
                <td style="color: #16a34a;">${fmt(investmentGain)}</td>
                <td style="font-weight: 700;">${fmt(balance)}</td>
            `;
            kScheduleBody.appendChild(tr);

            salary *= (1 + salGrowth);
        }

        const totalFund = balance;
        const empSharePct = ((totalEmp / totalFund) * 100).toFixed(1);
        const matchSharePct = ((totalMatch / totalFund) * 100).toFixed(1);
        const gainsSharePct = ((totalGains / totalFund) * 100).toFixed(1);

        resKBig.textContent = fmt(totalFund);
        const annualWithdrawal = totalFund * 0.04;
        resKSummary.textContent = `Estimated Annual Retirement Income (4% Safe Rule): ${fmt(annualWithdrawal)} / yr (${fmt(annualWithdrawal / 12)} / mo)`;

        kBarEmp.style.width = empSharePct + '%';
        kBarMatch.style.width = matchSharePct + '%';
        kBarGains.style.width = gainsSharePct + '%';

        lblEmpShare.innerHTML = `<strong style="color: #38bdf8;">■</strong> Your Principal: ${fmt(totalEmp)} (${empSharePct}%)`;
        lblMatchShare.innerHTML = `<strong style="color: #a78bfa;">■</strong> Employer Match: ${fmt(totalMatch)} (${matchSharePct}%)`;
        lblGainsShare.innerHTML = `<strong style="color: #34d399;">■</strong> Investment Returns: ${fmt(totalGains)} (${gainsSharePct}%)`;

        stEmpContrib.textContent = fmt(totalEmp);
        stMatchContrib.textContent = fmt(totalMatch);
        stGains.textContent = '+' + fmt(totalGains);
        stYearsToRetire.textContent = `${years} Years (Age ${retAge})`;
    }

    [kCurrency, kCurrentAge, kRetireAge, kCurrentBalance, kSalary, kContributionPct, kEmployerMatchPct, kEmployerMatchLimit, kAnnualReturn, kSalaryGrowth].forEach(el => el.addEventListener('input', calculate));
    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_93a861de');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_93a861de');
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