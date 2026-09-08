@extends('layouts.app', ['title' => 'Personal Loan Calculator - Monthly Payments, APR & Origination Fees', 'platforms' => $platforms])

@section('content')
<style>
    .plCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .plCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .plCalcBadge {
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
    .plCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .plCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .plCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Form Grids */
    .plFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .plField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .plField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .plInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .plInput:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }

    /* Hero Banner */
    .plHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resPlBig {
        font-size: 42px;
        font-weight: 900;
        color: #818cf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .plStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .plStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .plStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .plStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Schedule Table */
    .plTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
        max-height: 380px;
    }
    .plTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .plTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    .plTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .plGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .plGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="plCalcWrap">
    <div class="plCalcHeader">
        <div class="plCalcBadge"><i class="fas fa-hand-holding-dollar"></i> Unsecured Personal Financing & Debt Consolidation</div>
        <h1 class="plCalcTitle">Personal Loan Calculator</h1>
        <p class="plCalcSub">Calculate monthly personal loan payments, assess upfront lender origination fees, compute effective APR, and view complete amortization schedules.</p>
    </div>

    <div class="plCalcCard">
        <!-- Form Inputs -->
        <div class="plFormGrid">
            <div class="plField">
                <label for="plCurrency"><i class="fas fa-coins" style="color: #ea580c;"></i> Currency Symbol:</label>
                <select id="plCurrency" class="plInput">
                    <option value="$" selected>$ USD / CAD / AUD</option>
                    <option value="€">€ EUR (Euro)</option>
                    <option value="£">£ GBP (Pound)</option>
                    <option value="₹">₹ INR (Rupee)</option>
                    <option value="AED ">AED (Dirham)</option>
                </select>
            </div>

            <div class="plField">
                <label for="plAmount"><i class="fas fa-wallet" style="color: #4f46e5;"></i> Desired Loan Amount ($):</label>
                <input type="number" id="plAmount" class="plInput" value="15000" min="0" step="any">
            </div>

            <div class="plField">
                <label for="plRate"><i class="fas fa-percent" style="color: #10b981;"></i> Interest Rate (% p.a.):</label>
                <input type="number" id="plRate" class="plInput" value="11.5" min="0" step="any">
            </div>

            <div class="plField">
                <label for="plMonths"><i class="fas fa-calendar" style="color: #ec4899;"></i> Loan Term:</label>
                <select id="plMonths" class="plInput">
                    <option value="12">12 Months (1 Year)</option>
                    <option value="24">24 Months (2 Years)</option>
                    <option value="36" selected>36 Months (3 Years)</option>
                    <option value="48">48 Months (4 Years)</option>
                    <option value="60">60 Months (5 Years)</option>
                    <option value="84">84 Months (7 Years)</option>
                </select>
            </div>

            <div class="plField">
                <label for="plOrigFee"><i class="fas fa-file-invoice-dollar" style="color: #ea580c;"></i> Origination Fee (%):</label>
                <input type="number" id="plOrigFee" class="plInput" value="3.0" min="0" max="15" step="any">
            </div>
        </div>

        <!-- Hero Result Card -->
        <div class="plHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Monthly Loan Payment</div>
            <div class="resPlBig" id="resPlMonthlyBig">$494.87 / mo</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Net Payout to Bank Account: $14,550.00 &bull; Total Interest: $2,815.32</div>
        </div>

        <!-- Metrics Grid -->
        <div class="plStatsGrid">
            <div class="plStatBox">
                <div class="plStatLbl">Net Cash Received</div>
                <div class="plStatVal" id="stNetPayout" style="color: #10b981;">$14,550.00</div>
            </div>
            <div class="plStatBox">
                <div class="plStatLbl">Origination Fee Deducted</div>
                <div class="plStatVal" id="stOrigFeeVal" style="color: #ea580c;">$450.00</div>
            </div>
            <div class="plStatBox">
                <div class="plStatLbl">Total Interest Paid</div>
                <div class="plStatVal" id="stTotalInterest" style="color: #4f46e5;">$2,815.32</div>
            </div>
            <div class="plStatBox">
                <div class="plStatLbl">Total Loan Repayment</div>
                <div class="plStatVal" id="stTotalRepaid" style="color: #0f172a;">$17,815.32</div>
            </div>
        </div>

        <!-- Monthly Amortization Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-table" style="color: #4f46e5;"></i> Personal Loan Monthly Amortization Schedule:</div>
        <div class="plTableWrap">
            <table class="plTable">
                <thead>
                    <tr>
                        <th>Month #</th>
                        <th>Monthly Payment</th>
                        <th>Principal Paid</th>
                        <th>Interest Paid</th>
                        <th>Remaining Balance</th>
                    </tr>
                </thead>
                <tbody id="plScheduleBody">
                    <!-- Populated dynamically -->
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="plGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #4f46e5;"></i> Personal Loan Origination Fees & APR</h4>
            <ul class="plGuideList">
                <li><strong>Origination Fees:</strong> Many online personal loan lenders deduct an upfront origination fee ($1\%\text{ to }8\%$) from your disbursed funds to process the application.</li>
                <li><strong>Interest vs. APR:</strong> The Annual Percentage Rate (APR) reflects the true borrowing cost by combining your baseline interest rate with upfront origination fees over the full term.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const plCurrency = document.getElementById('plCurrency');
    const plAmount = document.getElementById('plAmount');
    const plRate = document.getElementById('plRate');
    const plMonths = document.getElementById('plMonths');
    const plOrigFee = document.getElementById('plOrigFee');

    const resPlMonthlyBig = document.getElementById('resPlMonthlyBig');
    const resSummary = document.getElementById('resSummary');

    const stNetPayout = document.getElementById('stNetPayout');
    const stOrigFeeVal = document.getElementById('stOrigFeeVal');
    const stTotalInterest = document.getElementById('stTotalInterest');
    const stTotalRepaid = document.getElementById('stTotalRepaid');
    const plScheduleBody = document.getElementById('plScheduleBody');

    function fmt(n) {
        const c = plCurrency.value;
        return `${c}${n.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
    }

    function calculate() {
        const amount = parseFloat(plAmount.value) || 0;
        const ratePct = parseFloat(plRate.value) || 0;
        const months = Math.max(1, parseInt(plMonths.value) || 36);
        const origFeePct = parseFloat(plOrigFee.value) || 0;

        const origFeeDollar = amount * (origFeePct / 100);
        const netDisbursed = Math.max(0, amount - origFeeDollar);

        const r = (ratePct / 100) / 12;

        let monthlyPayment = 0;
        if (r === 0) {
            monthlyPayment = amount / months;
        } else {
            const pow = Math.pow(1 + r, months);
            monthlyPayment = (amount * r * pow) / (pow - 1);
        }

        const totalRepaid = monthlyPayment * months;
        const totalInterest = Math.max(0, totalRepaid - amount);

        resPlMonthlyBig.textContent = `${fmt(monthlyPayment)} / mo`;
        resSummary.textContent = `Net Payout to Bank Account: ${fmt(netDisbursed)} \u2022 Total Interest: ${fmt(totalInterest)}`;

        stNetPayout.textContent = fmt(netDisbursed);
        stOrigFeeVal.textContent = fmt(origFeeDollar);
        stTotalInterest.textContent = fmt(totalInterest);
        stTotalRepaid.textContent = fmt(totalRepaid);

        // Amortization Schedule
        let balance = amount;
        plScheduleBody.innerHTML = '';

        for (let m = 1; m <= months; m++) {
            if (balance <= 0.001) break;
            const mInterest = balance * r;
            let mPrincipal = monthlyPayment - mInterest;
            if (mPrincipal > balance) mPrincipal = balance;

            balance -= mPrincipal;

            const row = document.createElement('tr');
            row.innerHTML = `
                <td><strong>#${m}</strong></td>
                <td>${fmt(monthlyPayment)}</td>
                <td style="color: #4f46e5; font-weight: 700;">${fmt(mPrincipal)}</td>
                <td style="color: #ea580c;">${fmt(mInterest)}</td>
                <td style="font-weight: 800;">${fmt(Math.max(0, balance))}</td>
            `;
            plScheduleBody.appendChild(row);
        }
    }

    [plCurrency, plAmount, plRate, plMonths, plOrigFee].forEach(el => el.addEventListener('input', calculate));

    calculate();
});
</script>
@endsection
