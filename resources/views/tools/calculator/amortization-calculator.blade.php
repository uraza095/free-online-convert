@extends('layouts.app', ['title' => 'Amortization Calculator - Free Loan & Mortgage Payoff Schedule', 'platforms' => $platforms])

@section('content')
<style>
    .amortCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .amortCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .amortCalcBadge {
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
    .amortCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .amortCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .amortCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Form Grid */
    .amortFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .amortField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .amortField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .amortInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .amortInput:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }

    /* Hero Banner */
    .amortHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resAmortBig {
        font-size: 42px;
        font-weight: 900;
        color: #818cf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Visual Ratio Bar */
    .amortBarWrap {
        margin-top: 14px;
    }
    .amortBarTrack {
        height: 10px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 99px;
        overflow: hidden;
        display: flex;
    }
    .amortBarPrin {
        background: #38bdf8;
        height: 100%;
        transition: width 0.3s ease;
    }
    .amortBarInt {
        background: #fb923c;
        height: 100%;
        transition: width 0.3s ease;
    }
    .amortBarLegend {
        display: flex;
        justify-content: space-between;
        font-size: 12px;
        color: #cbd5e1;
        margin-top: 6px;
    }

    /* Metrics Grid */
    .amortStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .amortStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .amortStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .amortStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Schedule View Tabs */
    .amortTabs {
        display: flex;
        gap: 8px;
        margin-bottom: 14px;
    }
    .amortTabBtn {
        padding: 8px 16px;
        font-size: 13.5px;
        font-weight: 700;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        color: #475569;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .amortTabBtn.active {
        background: #4f46e5;
        color: #ffffff;
        border-color: #4f46e5;
    }

    /* Amortization Table */
    .amortTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
        max-height: 420px;
    }
    .amortTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        text-align: left;
    }
    .amortTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    .amortTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .amortGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        margin-top: 24px;
    }
    .amortGuideBox h3 {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 12px;
    }
    .amortGuideBox p {
        font-size: 14.5px;
        color: #475569;
        line-height: 1.6;
        margin-bottom: 12px;
    }
</style>

<div class="amortCalcWrap">
    <div class="amortCalcHeader">
        <div class="amortCalcBadge">
            <i class="fas fa-calculator"></i>
            <span>Financial Calculators</span>
        </div>
        <h1 class="amortCalcTitle">Amortization Calculator</h1>
        <p class="amortCalcSub">
            Generate your comprehensive loan payoff schedule with monthly and annual breakdowns showing how each payment splits between principal and interest.
        </p>
    </div>

    <div class="amortCalcCard">
        <div class="amortFormGrid">
            <div class="amortField">
                <label for="aCurrency"><i class="fas fa-coins"></i> Currency</label>
                <select id="aCurrency" class="amortInput">
                    <option value="$" selected>USD ($)</option>
                    <option value="€">EUR (€)</option>
                    <option value="£">GBP (£)</option>
                    <option value="₹">INR (₹)</option>
                    <option value="C$">CAD (C$)</option>
                    <option value="A$">AUD (A$)</option>
                    <option value="¥">JPY (¥)</option>
                </select>
            </div>

            <div class="amortField">
                <label for="aAmount"><i class="fas fa-hand-holding-dollar"></i> Loan Amount</label>
                <input type="number" id="aAmount" class="amortInput" value="200000" min="500" step="1000">
            </div>

            <div class="amortField">
                <label for="aRate"><i class="fas fa-percent"></i> Interest Rate (%)</label>
                <input type="number" id="aRate" class="amortInput" value="6.0" min="0" max="100" step="0.05">
            </div>

            <div class="amortField">
                <label for="aYears"><i class="fas fa-calendar-alt"></i> Loan Term (Years)</label>
                <input type="number" id="aYears" class="amortInput" value="30" min="1" max="50" step="1">
            </div>

            <div class="amortField">
                <label for="aExtra"><i class="fas fa-plus-circle"></i> Extra Monthly Principal</label>
                <input type="number" id="aExtra" class="amortInput" value="0" min="0" step="25">
            </div>
        </div>

        <div class="amortHeroCard">
            <div style="font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #94a3b8; margin-bottom: 4px;">
                Monthly Payment (Principal & Interest)
            </div>
            <div id="resAmortBig" class="resAmortBig">$1,199.10</div>
            <div id="resSummary" style="font-size: 14px; color: #cbd5e1;">
                Base Monthly: $1,199.10 &bull; Total Repayment: $431,676.38
            </div>
            
            <div class="amortBarWrap">
                <div class="amortBarTrack">
                    <div id="amortBarPrin" class="amortBarPrin" style="width: 46%;"></div>
                    <div id="amortBarInt" class="amortBarInt" style="width: 54%;"></div>
                </div>
                <div class="amortBarLegend">
                    <span id="lblPrinRatio"><strong style="color: #38bdf8;">■</strong> Principal: $200,000 (46.3%)</span>
                    <span id="lblIntRatio"><strong style="color: #fb923c;">■</strong> Interest: $231,676 (53.7%)</span>
                </div>
            </div>
        </div>

        <div class="amortStatsGrid">
            <div class="amortStatBox">
                <div class="amortStatLbl">Total Interest Paid</div>
                <div id="stTotalInterest" class="amortStatVal" style="color: #ea580c;">$231,676.38</div>
            </div>
            <div class="amortStatBox">
                <div class="amortStatLbl">Total Loan Cost</div>
                <div id="stTotalCost" class="amortStatVal">$431,676.38</div>
            </div>
            <div class="amortStatBox">
                <div class="amortStatLbl">Payoff Horizon</div>
                <div id="stPayoffHorizon" class="amortStatVal">360 Months (30.0 Yrs)</div>
            </div>
            <div class="amortStatBox">
                <div class="amortStatLbl">Interest Savings</div>
                <div id="stSavings" class="amortStatVal" style="color: #16a34a;">$0.00</div>
            </div>
        </div>

        <div style="margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
            <div class="amortTabs">
                <button type="button" class="amortTabBtn active" data-view="monthly">Monthly Breakdown</button>
                <button type="button" class="amortTabBtn" data-view="annual">Annual Summary</button>
            </div>
            <span style="font-size: 12.5px; color: #64748b;">Principal reduction and interest payments over time</span>
        </div>

        <div class="amortTableWrap">
            <table class="amortTable">
                <thead id="amortTableHead">
                    <tr>
                        <th>Month</th>
                        <th>Payment</th>
                        <th>Principal</th>
                        <th>Interest</th>
                        <th>Remaining Balance</th>
                    </tr>
                </thead>
                <tbody id="amortScheduleBody">
                </tbody>
            </table>
        </div>
    </div>

    <div class="amortGuideBox">
        <h3>Understanding Loan Amortization</h3>
        <p>
            An amortization schedule details how regular loan payments are split between paying down principal debt and paying accrued interest. In early years of an amortized loan, the interest portion dominates each payment because interest is calculated on a large outstanding principal.
        </p>
        <p>
            As each payment incrementally reduces the principal balance, subsequent interest calculations shrink, allowing a larger percentage of your fixed payment to pay down the remaining principal.
        </p>
        <p>
            <strong>Accelerating Loan Payoff:</strong> Even modest extra principal payments made each month go entirely toward reducing the loan balance, eliminating future interest accrual and shaving years off your debt timeline.
        </p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const aCurrency = document.getElementById('aCurrency');
    const aAmount = document.getElementById('aAmount');
    const aRate = document.getElementById('aRate');
    const aYears = document.getElementById('aYears');
    const aExtra = document.getElementById('aExtra');

    const resAmortBig = document.getElementById('resAmortBig');
    const resSummary = document.getElementById('resSummary');
    const amortBarPrin = document.getElementById('amortBarPrin');
    const amortBarInt = document.getElementById('amortBarInt');
    const lblPrinRatio = document.getElementById('lblPrinRatio');
    const lblIntRatio = document.getElementById('lblIntRatio');

    const stTotalInterest = document.getElementById('stTotalInterest');
    const stTotalCost = document.getElementById('stTotalCost');
    const stPayoffHorizon = document.getElementById('stPayoffHorizon');
    const stSavings = document.getElementById('stSavings');

    const amortTableHead = document.getElementById('amortTableHead');
    const amortScheduleBody = document.getElementById('amortScheduleBody');
    const tabBtns = document.querySelectorAll('.amortTabBtn');

    let currentView = 'monthly';
    let cachedSchedule = [];

    function fmt(val) {
        const cur = aCurrency.value || '$';
        return cur + Number(val).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function renderTable() {
        amortScheduleBody.innerHTML = '';

        if (currentView === 'monthly') {
            amortTableHead.innerHTML = `
                <tr>
                    <th>Month</th>
                    <th>Payment</th>
                    <th>Principal</th>
                    <th>Interest</th>
                    <th>Remaining Balance</th>
                </tr>
            `;

            cachedSchedule.forEach(row => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td><strong>#${row.month}</strong></td>
                    <td>${fmt(row.payment)}</td>
                    <td style="color: #4f46e5; font-weight: 600;">${fmt(row.principalPaid)}</td>
                    <td style="color: #ea580c;">${fmt(row.interestPaid)}</td>
                    <td style="font-weight: 700;">${fmt(row.balance)}</td>
                `;
                amortScheduleBody.appendChild(tr);
            });
        } else {
            // Annual summary
            amortTableHead.innerHTML = `
                <tr>
                    <th>Year</th>
                    <th>Total Payments</th>
                    <th>Principal Paid</th>
                    <th>Interest Paid</th>
                    <th>End of Year Balance</th>
                </tr>
            `;

            const annualData = {};
            cachedSchedule.forEach(row => {
                const yr = Math.ceil(row.month / 12);
                if (!annualData[yr]) {
                    annualData[yr] = {
                        year: yr,
                        totalPayment: 0,
                        principalPaid: 0,
                        interestPaid: 0,
                        balance: row.balance
                    };
                }
                annualData[yr].totalPayment += row.payment;
                annualData[yr].principalPaid += row.principalPaid;
                annualData[yr].interestPaid += row.interestPaid;
                annualData[yr].balance = row.balance;
            });

            Object.values(annualData).forEach(item => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td><strong>Year ${item.year}</strong></td>
                    <td>${fmt(item.totalPayment)}</td>
                    <td style="color: #4f46e5; font-weight: 600;">${fmt(item.principalPaid)}</td>
                    <td style="color: #ea580c;">${fmt(item.interestPaid)}</td>
                    <td style="font-weight: 700;">${fmt(item.balance)}</td>
                `;
                amortScheduleBody.appendChild(tr);
            });
        }
    }

    function calculate() {
        const principal = parseFloat(aAmount.value) || 0;
        const ratePct = parseFloat(aRate.value) || 0;
        const years = parseFloat(aYears.value) || 0;
        const extra = Math.max(0, parseFloat(aExtra.value) || 0);

        const totalMonths = Math.round(years * 12);
        if (principal <= 0 || totalMonths <= 0) {
            resAmortBig.textContent = fmt(0);
            resSummary.textContent = 'Please enter valid loan terms';
            stTotalInterest.textContent = fmt(0);
            stTotalCost.textContent = fmt(0);
            stPayoffHorizon.textContent = '0 Months';
            stSavings.textContent = fmt(0);
            cachedSchedule = [];
            renderTable();
            return;
        }

        const r = (ratePct / 100) / 12;
        let baseMonthly = 0;

        if (r === 0) {
            baseMonthly = principal / totalMonths;
        } else {
            const pow = Math.pow(1 + r, totalMonths);
            baseMonthly = (principal * r * pow) / (pow - 1);
        }

        const baseTotalInterest = (baseMonthly * totalMonths) - principal;

        let balance = principal;
        let totalInterestPaid = 0;
        let monthCount = 0;
        cachedSchedule = [];

        while (balance > 0.001 && monthCount < 1200) {
            monthCount++;
            const monthInterest = balance * r;
            let principalPay = (baseMonthly - monthInterest) + extra;

            if (principalPay > balance) {
                principalPay = balance;
            }

            const monthPayment = principalPay + monthInterest;
            balance -= principalPay;
            totalInterestPaid += monthInterest;

            cachedSchedule.push({
                month: monthCount,
                payment: monthPayment,
                principalPaid: principalPay,
                interestPaid: monthInterest,
                balance: Math.max(0, balance)
            });
        }

        const totalPaid = principal + totalInterestPaid;
        const interestSaved = Math.max(0, baseTotalInterest - totalInterestPaid);
        const monthsSaved = Math.max(0, totalMonths - monthCount);

        const prinPct = ((principal / totalPaid) * 100).toFixed(1);
        const intPct = ((totalInterestPaid / totalPaid) * 100).toFixed(1);

        resAmortBig.textContent = fmt(baseMonthly + extra);
        resSummary.textContent = `Base Monthly: ${fmt(baseMonthly)}${extra > 0 ? ' + ' + fmt(extra) + ' Extra' : ''} \u2022 Total Repayment: ${fmt(totalPaid)}`;

        amortBarPrin.style.width = prinPct + '%';
        amortBarInt.style.width = intPct + '%';
        lblPrinRatio.innerHTML = `<strong style="color: #38bdf8;">■</strong> Principal: ${fmt(principal)} (${prinPct}%)`;
        lblIntRatio.innerHTML = `<strong style="color: #fb923c;">■</strong> Interest: ${fmt(totalInterestPaid)} (${intPct}%)`;

        stTotalInterest.textContent = fmt(totalInterestPaid);
        stTotalCost.textContent = fmt(totalPaid);
        stPayoffHorizon.textContent = `${monthCount} Mos (${(monthCount / 12).toFixed(1)} Yrs)${monthsSaved > 0 ? ' • ' + monthsSaved + ' mos saved' : ''}`;
        stSavings.textContent = extra > 0 ? `${fmt(interestSaved)} saved` : '$0.00 (No extra)';

        renderTable();
    }

    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            tabBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            currentView = btn.getAttribute('data-view');
            renderTable();
        });
    });

    [aCurrency, aAmount, aRate, aYears, aExtra].forEach(el => el.addEventListener('input', calculate));
    calculate();
});
</script>
@endsection