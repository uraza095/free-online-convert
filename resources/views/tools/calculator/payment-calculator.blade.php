@extends('layouts.app', ['title' => 'Payment Calculator - Estimate Monthly & Total Loan Payments', 'platforms' => $platforms])

@section('content')
<style>
    .payCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .payCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .payCalcBadge {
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
    .payCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .payCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .payCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Form Grid */
    .payFormGrid {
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
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }

    /* Hero Banner */
    .payHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resPayBig {
        font-size: 42px;
        font-weight: 900;
        color: #818cf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .payStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .payStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .payStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .payStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Amortization Table */
    .payTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
        max-height: 380px;
    }
    .payTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .payTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    .payTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .payGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        margin-top: 24px;
    }
    .payGuideBox h3 {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 12px;
    }
    .payGuideBox p {
        font-size: 14.5px;
        color: #475569;
        line-height: 1.6;
        margin-bottom: 12px;
    }
</style>

<div class="payCalcWrap">
    <div class="payCalcHeader">
        <div class="payCalcBadge">
            <i class="fas fa-calculator"></i>
            <span>Financial Calculators</span>
        </div>
        <h1 class="payCalcTitle">Payment Calculator</h1>
        <p class="payCalcSub">
            Accurately calculate your fixed periodic payments, total repayment amount, and interest charges for loans, mortgages, auto financing, and personal credit.
        </p>
    </div>

    <div class="payCalcCard">
        <div class="payFormGrid">
            <div class="payField">
                <label for="pCurrency"><i class="fas fa-coins"></i> Currency</label>
                <select id="pCurrency" class="payInput">
                    <option value="$" selected>USD ($)</option>
                    <option value="€">EUR (€)</option>
                    <option value="£">GBP (£)</option>
                    <option value="₹">INR (₹)</option>
                    <option value="C$">CAD (C$)</option>
                    <option value="A$">AUD (A$)</option>
                    <option value="¥">JPY (¥)</option>
                </select>
            </div>

            <div class="payField">
                <label for="pAmount"><i class="fas fa-hand-holding-dollar"></i> Loan Amount</label>
                <input type="number" id="pAmount" class="payInput" value="25000" min="100" step="500">
            </div>

            <div class="payField">
                <label for="pRate"><i class="fas fa-percent"></i> Interest Rate (APR %)</label>
                <input type="number" id="pRate" class="payInput" value="6.5" min="0" max="100" step="0.05">
            </div>

            <div class="payField">
                <label for="pTerm"><i class="fas fa-calendar-alt"></i> Loan Term (Years)</label>
                <input type="number" id="pTerm" class="payInput" value="5" min="0.5" max="50" step="0.5">
            </div>

            <div class="payField">
                <label for="pFreq"><i class="fas fa-clock"></i> Payment Frequency</label>
                <select id="pFreq" class="payInput">
                    <option value="12" selected>Monthly (12/yr)</option>
                    <option value="26">Bi-Weekly (26/yr)</option>
                    <option value="52">Weekly (52/yr)</option>
                    <option value="1">Annually (1/yr)</option>
                </select>
            </div>

            <div class="payField">
                <label for="pExtra"><i class="fas fa-plus-circle"></i> Extra Payment / Period</label>
                <input type="number" id="pExtra" class="payInput" value="0" min="0" step="50">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_b0cbbc9c" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(79, 70, 229, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-calculator"></i> Calculate Payment
            </button>
            <button type="button" id="btnResetTool_b0cbbc9c" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <div class="payHeroCard">
            <div style="font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #94a3b8; margin-bottom: 4px;">
                Estimated Periodic Payment
            </div>
            <div id="resPayBig" class="resPayBig">$489.15</div>
            <div id="resSummary" style="font-size: 14px; color: #cbd5e1;">
                Base Payment: $489.15 &bull; Total Paid: $29,349.26
            </div>
        </div>

        <div class="payStatsGrid">
            <div class="payStatBox">
                <div class="payStatLbl">Total Interest Paid</div>
                <div id="stTotalInterest" class="payStatVal" style="color: #ea580c;">$4,349.26</div>
            </div>
            <div class="payStatBox">
                <div class="payStatLbl">Total Loan Cost</div>
                <div id="stTotalCost" class="payStatVal">$29,349.26</div>
            </div>
            <div class="payStatBox">
                <div class="payStatLbl">Total Payments</div>
                <div id="stTotalPeriods" class="payStatVal">60 Payments</div>
            </div>
            <div class="payStatBox">
                <div class="payStatLbl">Interest Savings</div>
                <div id="stSavings" class="payStatVal" style="color: #16a34a;">$0.00</div>
            </div>
        </div>

        <div style="margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0;">Amortization Schedule</h3>
            <span style="font-size: 12.5px; color: #64748b;">Periodic principal and interest breakdown</span>
        </div>

        <div class="payTableWrap">
            <table class="payTable">
                <thead>
                    <tr>
                        <th>Period</th>
                        <th>Payment</th>
                        <th>Principal</th>
                        <th>Interest</th>
                        <th>Remaining Balance</th>
                    </tr>
                </thead>
                <tbody id="payScheduleBody">
                </tbody>
            </table>
        </div>
    </div>

    <div class="payGuideBox">
        <h3>How Payment Calculation Works</h3>
        <p>
            The standard annuity amortization formula determines the periodic installment required to amortize a principal loan balance over a chosen duration:
        </p>
        <p style="font-family: monospace; background: #f8fafc; padding: 10px 14px; border-radius: 8px; font-weight: 700;">
            PMT = P &times; [ r(1 + r)<sup>n</sup> ] &divide; [ (1 + r)<sup>n</sup> - 1 ]
        </p>
        <p>
            Where <strong>P</strong> is the principal loan amount, <strong>r</strong> is the periodic interest rate (annual percentage rate divided by the number of payments per year), and <strong>n</strong> is total number of payment periods.
        </p>
        <p>
            Making additional recurring payments directly against your principal balance reduces the compounding interest on future cycles, shrinking your total payoff time and saving hundreds or thousands in finance charges.
        </p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const pCurrency = document.getElementById('pCurrency');
    const pAmount = document.getElementById('pAmount');
    const pRate = document.getElementById('pRate');
    const pTerm = document.getElementById('pTerm');
    const pFreq = document.getElementById('pFreq');
    const pExtra = document.getElementById('pExtra');

    const resPayBig = document.getElementById('resPayBig');
    const resSummary = document.getElementById('resSummary');
    const stTotalInterest = document.getElementById('stTotalInterest');
    const stTotalCost = document.getElementById('stTotalCost');
    const stTotalPeriods = document.getElementById('stTotalPeriods');
    const stSavings = document.getElementById('stSavings');
    const payScheduleBody = document.getElementById('payScheduleBody');

    function fmt(val) {
        const cur = pCurrency.value || '$';
        return cur + Number(val).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function calculate() {
        const principal = parseFloat(pAmount.value) || 0;
        const ratePct = parseFloat(pRate.value) || 0;
        const termYears = parseFloat(pTerm.value) || 0;
        const freq = parseInt(pFreq.value, 10) || 12;
        const extra = Math.max(0, parseFloat(pExtra.value) || 0);

        const totalPlannedPeriods = Math.round(termYears * freq);
        if (principal <= 0 || totalPlannedPeriods <= 0) {
            resPayBig.textContent = fmt(0);
            resSummary.textContent = 'Please enter valid loan details';
            stTotalInterest.textContent = fmt(0);
            stTotalCost.textContent = fmt(0);
            stTotalPeriods.textContent = '0 Payments';
            stSavings.textContent = fmt(0);
            payScheduleBody.innerHTML = '';
            return;
        }

        const r = (ratePct / 100) / freq;
        let basePayment = 0;

        if (r === 0) {
            basePayment = principal / totalPlannedPeriods;
        } else {
            const pow = Math.pow(1 + r, totalPlannedPeriods);
            basePayment = (principal * r * pow) / (pow - 1);
        }

        const baseTotalInterest = (basePayment * totalPlannedPeriods) - principal;

        let balance = principal;
        let totalInterestPaid = 0;
        let periodCount = 0;
        const maxIter = 1500;

        payScheduleBody.innerHTML = '';

        while (balance > 0.001 && periodCount < maxIter) {
            periodCount++;
            const periodInterest = balance * r;
            let principalPay = (basePayment - periodInterest) + extra;

            if (principalPay > balance) {
                principalPay = balance;
            }

            const totalPeriodPayment = principalPay + periodInterest;
            balance -= principalPay;
            totalInterestPaid += periodInterest;

            const row = document.createElement('tr');
            row.innerHTML = `
                <td><strong>#${periodCount}</strong></td>
                <td>${fmt(totalPeriodPayment)}</td>
                <td style="color: #4f46e5;">${fmt(principalPay)}</td>
                <td style="color: #ea580c;">${fmt(periodInterest)}</td>
                <td style="font-weight: 700;">${fmt(Math.max(0, balance))}</td>
            `;
            payScheduleBody.appendChild(row);
        }

        const totalPaid = principal + totalInterestPaid;
        const interestSaved = Math.max(0, baseTotalInterest - totalInterestPaid);
        const periodsSaved = Math.max(0, totalPlannedPeriods - periodCount);

        resPayBig.textContent = fmt(basePayment + extra);
        resSummary.textContent = `Base Payment: ${fmt(basePayment)}${extra > 0 ? ' + ' + fmt(extra) + ' Extra' : ''} \u2022 Total Paid: ${fmt(totalPaid)}`;

        stTotalInterest.textContent = fmt(totalInterestPaid);
        stTotalCost.textContent = fmt(totalPaid);
        stTotalPeriods.textContent = `${periodCount} Payments${periodsSaved > 0 ? ' (' + periodsSaved + ' saved)' : ''}`;
        stSavings.textContent = extra > 0 ? `${fmt(interestSaved)} saved` : '$0.00 (No extra)';
    }

    [pCurrency, pAmount, pRate, pTerm, pFreq, pExtra].forEach(el => el.addEventListener('input', calculate));
    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_b0cbbc9c');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_b0cbbc9c');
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