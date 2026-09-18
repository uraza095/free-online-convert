@extends('layouts.app', ['title' => 'Loan Calculator - Amortization Schedule & Payoff Details', 'platforms' => $platforms])

@section('content')
<style>
    .loanCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .loanCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .loanCalcBadge {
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
    .loanCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .loanCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .loanCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Form Grids */
    .loanFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .loanField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .loanField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .loanInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .loanInput:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }

    /* Hero Banner */
    .loanHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resLoanBig {
        font-size: 42px;
        font-weight: 900;
        color: #818cf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .loanStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .loanStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .loanStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .loanStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Schedule Table */
    .loanTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
        max-height: 380px;
    }
    .loanTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .loanTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    .loanTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .loanGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .loanGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="loanCalcWrap">
    <div class="loanCalcHeader">
        <div class="loanCalcBadge"><i class="fas fa-landmark"></i> Personal, Mortgages & Commercial Loan Engine</div>
        <h1 class="loanCalcTitle">Loan Calculator</h1>
        <p class="loanCalcSub">Calculate monthly principal and interest payments, evaluate the payoff acceleration of extra monthly principal, and view complete amortization schedules.</p>
    </div>

    <div class="loanCalcCard">
        <!-- Form Inputs -->
        <div class="loanFormGrid">
            <div class="loanField">
                <label for="lCurrency"><i class="fas fa-coins" style="color: #ea580c;"></i> Currency Symbol:</label>
                <select id="lCurrency" class="loanInput">
                    <option value="$" selected>$ USD / CAD / AUD</option>
                    <option value="€">€ EUR (Euro)</option>
                    <option value="£">£ GBP (Pound)</option>
                    <option value="¥">¥ JPY / CNY</option>
                    <option value="₹">₹ INR (Rupee)</option>
                </select>
            </div>

            <div class="loanField">
                <label for="lAmount"><i class="fas fa-wallet" style="color: #4f46e5;"></i> Loan Amount ($):</label>
                <input type="number" id="lAmount" class="loanInput" value="25000" min="0" step="any">
            </div>

            <div class="loanField">
                <label for="lRate"><i class="fas fa-percent" style="color: #10b981;"></i> Annual Interest Rate (%):</label>
                <input type="number" id="lRate" class="loanInput" value="6.5" min="0" step="any">
            </div>

            <div class="loanField">
                <label for="lMonths"><i class="fas fa-calendar" style="color: #2563eb;"></i> Loan Term (Months):</label>
                <input type="number" id="lMonths" class="loanInput" value="60" min="1" max="600">
            </div>

            <div class="loanField">
                <label for="lExtra"><i class="fas fa-circle-plus" style="color: #ec4899;"></i> Extra Monthly Payment ($):</label>
                <input type="number" id="lExtra" class="loanInput" value="50" min="0" step="any">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_f58695e3" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(5, 150, 105, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-calculator"></i> Calculate Loan
            </button>
            <button type="button" id="btnResetTool_f58695e3" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="loanHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Monthly Loan Payment</div>
            <div class="resLoanBig" id="resMonthlyBig">$489.15</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Total Interest: $3,923.63 &bull; Total Paid: $28,923.63</div>
        </div>

        <!-- Metrics Grid -->
        <div class="loanStatsGrid">
            <div class="loanStatBox">
                <div class="loanStatLbl">Total Interest Paid</div>
                <div class="loanStatVal" id="stTotalInterest" style="color: #ea580c;">$3,923.63</div>
            </div>
            <div class="loanStatBox">
                <div class="loanStatLbl">Total Cost of Loan</div>
                <div class="loanStatVal" id="stTotalCost" style="color: #4f46e5;">$28,923.63</div>
            </div>
            <div class="loanStatBox">
                <div class="loanStatLbl">Payoff Time</div>
                <div class="loanStatVal" id="stPayoffTime" style="color: #10b981;">54 Months</div>
            </div>
            <div class="loanStatBox">
                <div class="loanStatLbl">Interest Savings (Extra Pay)</div>
                <div class="loanStatVal" id="stSavings" style="color: #0284c7;">$425.37 saved</div>
            </div>
        </div>

        <!-- Amortization Schedule Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-table" style="color: #4f46e5;"></i> Monthly Amortization Schedule:</div>
        <div class="loanTableWrap">
            <table class="loanTable">
                <thead>
                    <tr>
                        <th>Month #</th>
                        <th>Payment</th>
                        <th>Principal Paid</th>
                        <th>Interest Paid</th>
                        <th>Remaining Balance</th>
                    </tr>
                </thead>
                <tbody id="loanScheduleBody">
                    <!-- Populated dynamically -->
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="loanGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #4f46e5;"></i> Loan Amortization Formula</h4>
            <ul class="loanGuideList">
                <li><strong>Fixed Monthly Payment:</strong> $M = P \cdot \frac{r(1+r)^n}{(1+r)^n - 1}$, where $P = \text{Loan Amount}$, $r = \frac{\text{Annual Rate}}{12}$, and $n = \text{Total Months}$.</li>
                <li><strong>Accelerated Payoff:</strong> Adding even modest extra principal each month directly reduces the outstanding principal balance, drastically cutting down total lifetime interest.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const lCurrency = document.getElementById('lCurrency');
    const lAmount = document.getElementById('lAmount');
    const lRate = document.getElementById('lRate');
    const lMonths = document.getElementById('lMonths');
    const lExtra = document.getElementById('lExtra');

    const resMonthlyBig = document.getElementById('resMonthlyBig');
    const resSummary = document.getElementById('resSummary');

    const stTotalInterest = document.getElementById('stTotalInterest');
    const stTotalCost = document.getElementById('stTotalCost');
    const stPayoffTime = document.getElementById('stPayoffTime');
    const stSavings = document.getElementById('stSavings');
    const loanScheduleBody = document.getElementById('loanScheduleBody');

    function fmt(n) {
        const c = lCurrency.value;
        return `${c}${n.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
    }

    function calculate() {
        const principal = parseFloat(lAmount.value) || 0;
        const ratePct = parseFloat(lRate.value) || 0;
        const months = Math.max(1, parseInt(lMonths.value) || 1);
        const extra = parseFloat(lExtra.value) || 0;

        const r = (ratePct / 100) / 12;

        let baseMonthly = 0;
        if (r === 0) {
            baseMonthly = principal / months;
        } else {
            const pow = Math.pow(1 + r, months);
            baseMonthly = (principal * r * pow) / (pow - 1);
        }

        // Calculate baseline total interest without extra payment
        let baseTotalInterest = (baseMonthly * months) - principal;

        // Simulate with extra payment
        let balance = principal;
        let totalInterestPaid = 0;
        let monthCount = 0;
        const maxIter = 1200;

        loanScheduleBody.innerHTML = '';

        while (balance > 0.001 && monthCount < maxIter) {
            monthCount++;
            const monthInterest = balance * r;
            let principalPay = (baseMonthly - monthInterest) + extra;

            if (principalPay > balance) {
                principalPay = balance;
            }

            const totalMonthPayment = principalPay + monthInterest;
            balance -= principalPay;
            totalInterestPaid += monthInterest;

            const row = document.createElement('tr');
            row.innerHTML = `
                <td><strong>#${monthCount}</strong></td>
                <td>${fmt(totalMonthPayment)}</td>
                <td style="color: #4f46e5;">${fmt(principalPay)}</td>
                <td style="color: #ea580c;">${fmt(monthInterest)}</td>
                <td style="font-weight: 700;">${fmt(Math.max(0, balance))}</td>
            `;
            loanScheduleBody.appendChild(row);
        }

        const totalPaid = principal + totalInterestPaid;
        const interestSaved = Math.max(0, baseTotalInterest - totalInterestPaid);
        const monthsSaved = Math.max(0, months - monthCount);

        resMonthlyBig.textContent = fmt(baseMonthly + extra);
        resSummary.textContent = `Base Payment: ${fmt(baseMonthly)}${extra > 0 ? ' + ' + fmt(extra) + ' Extra' : ''} \u2022 Total Paid: ${fmt(totalPaid)}`;

        stTotalInterest.textContent = fmt(totalInterestPaid);
        stTotalCost.textContent = fmt(totalPaid);
        stPayoffTime.textContent = `${monthCount} Months${monthsSaved > 0 ? ' (' + monthsSaved + ' mos saved)' : ''}`;
        stSavings.textContent = extra > 0 ? `${fmt(interestSaved)} saved` : '$0.00 (No extra)';
    }

    [lCurrency, lAmount, lRate, lMonths, lExtra].forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_f58695e3');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_f58695e3');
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
