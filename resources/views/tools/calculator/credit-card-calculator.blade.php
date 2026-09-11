@extends('layouts.app', ['title' => 'Credit Card Calculator - Debt Payoff & Interest Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .ccCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .ccCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ccCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.15) 0%, rgba(220, 38, 38, 0.15) 100%);
        color: #dc2626;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .ccCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ccCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ccCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Strategy Switcher Tabs */
    .ccTabContainer {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-bottom: 24px;
        background: #f8fafc;
        padding: 6px;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
    }
    .ccTabBtn {
        flex: 1;
        padding: 10px 18px;
        border: none;
        border-radius: 10px;
        background: transparent;
        color: #64748b;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.2s ease;
        text-align: center;
    }
    .ccTabBtn.active {
        background: #ffffff;
        color: #dc2626;
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.12);
    }

    /* Grid Layout */
    .ccGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .ccCol {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
    }
    .ccColTitle {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
        padding-bottom: 10px;
        border-bottom: 2px solid #e2e8f0;
    }

    .ccField {
        margin-bottom: 16px;
    }
    .ccField:last-child {
        margin-bottom: 0;
    }
    .ccLabel {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 6px;
    }
    .ccSubLabel {
        font-size: 11px;
        color: #64748b;
        font-weight: normal;
        margin-top: 2px;
    }
    .ccInputWrap {
        position: relative;
        display: flex;
        align-items: center;
    }
    .ccInputPrefix {
        position: absolute;
        left: 14px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }
    .ccInputSuffix {
        position: absolute;
        right: 14px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }
    .ccInput {
        width: 100%;
        height: 44px;
        border-radius: 10px;
        border: 1.5px solid #cbd5e1;
        background: #ffffff;
        font-size: 15px;
        font-weight: 600;
        color: #0f172a;
        padding: 0 14px 0 32px;
        transition: all 0.15s ease;
        outline: none;
    }
    .ccInput.noPrefix {
        padding-left: 14px;
    }
    .ccInput.hasSuffix {
        padding-right: 36px;
    }
    .ccInput:focus {
        border-color: #dc2626;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.15);
    }
    .ccSelect {
        width: 100%;
        height: 44px;
        border-radius: 10px;
        border: 1.5px solid #cbd5e1;
        background: #ffffff;
        font-size: 14px;
        font-weight: 600;
        color: #0f172a;
        padding: 0 12px;
        outline: none;
        cursor: pointer;
    }

    /* Currency selector pill bar */
    .ccCurrBar {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .ccCurrPill {
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        color: #475569;
        padding: 6px 14px;
        border-radius: 99px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .ccCurrPill.active {
        background: #dc2626;
        color: #ffffff;
        border-color: #dc2626;
    }

    /* Results section */
    .ccResultBox {
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 24px;
        background: #fef2f2;
        border: 1px solid #fecaca;
        transition: all 0.2s ease;
    }
    .ccResultHeader {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        flex-wrap: wrap;
        gap: 10px;
    }
    .ccResultTag {
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 6px 14px;
        border-radius: 99px;
        background: #fee2e2;
        color: #b91c1c;
    }
    .ccResultBigVal {
        font-size: 38px;
        font-weight: 900;
        color: #0f172a;
        line-height: 1.1;
    }
    .ccResultSubText {
        font-size: 14px;
        color: #475569;
        margin-top: 4px;
    }

    /* Stat cards */
    .ccMetricsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .ccMetricCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .ccMetricLabel {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-bottom: 6px;
    }
    .ccMetricVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
    }

    /* Comparison Table */
    .ccTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }
    .ccTable th, .ccTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
    }
    .ccTable th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        text-align: left;
    }
    .ccTable td.amount {
        text-align: right;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
    }

    .ccActionBtns {
        display: flex;
        gap: 12px;
        justify-content: center;
        margin-top: 20px;
    }
    .ccBtn {
        padding: 10px 22px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        border: none;
        transition: all 0.15s ease;
    }
    .ccBtnReset {
        background: #e2e8f0;
        color: #334155;
    }
    .ccBtnReset:hover {
        background: #cbd5e1;
    }

    /* Content & Guide sections */
    .ccContentCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 32px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
        color: #334155;
        line-height: 1.7;
    }
    .ccContentCard h2 {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        margin: 28px 0 12px 0;
    }
    .ccContentCard h2:first-child {
        margin-top: 0;
    }
    .ccContentCard h3 {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin: 20px 0 8px 0;
    }
    .ccContentCard p {
        margin-bottom: 16px;
        color: #475569;
    }
    .ccContentCard ul {
        margin-bottom: 16px;
        padding-left: 20px;
    }
    .ccContentCard li {
        margin-bottom: 8px;
    }
</style>

<div class="container py-4">
    <div class="ccCalcWrap">
        <!-- Header -->
        <div class="ccCalcHeader">
            <span class="ccCalcBadge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                Debt Payoff & Interest Calculator
            </span>
            <h1 class="ccCalcTitle">Credit Card Calculator</h1>
            <p class="ccCalcSub">
                Calculate your debt payoff timeline, total interest charges, compare minimum payments versus fixed monthly payments, and see how much money you save.
            </p>
        </div>

        <!-- Currency Selector -->
        <div class="ccCurrBar">
            <span style="font-size: 13px; font-weight: 700; color: #64748b;">Currency:</span>
            <button type="button" class="ccCurrPill active" data-symbol="$" data-code="USD">$ USD</button>
            <button type="button" class="ccCurrPill" data-symbol="€" data-code="EUR">€ EUR</button>
            <button type="button" class="ccCurrPill" data-symbol="£" data-code="GBP">£ GBP</button>
            <button type="button" class="ccCurrPill" data-symbol="₹" data-code="INR">₹ INR</button>
            <button type="button" class="ccCurrPill" data-symbol="C$" data-code="CAD">C$ CAD</button>
            <button type="button" class="ccCurrPill" data-symbol="A$" data-code="AUD">A$ AUD</button>
        </div>

        <!-- Main Calculator Card -->
        <div class="ccCalcCard">
            <!-- Strategy Tabs -->
            <div class="ccTabContainer">
                <button type="button" class="ccTabBtn active" id="tabFixedPayment">Fixed Monthly Payment</button>
                <button type="button" class="ccTabBtn" id="tabTargetMonths">Target Payoff Timeline</button>
            </div>

            <div class="ccGrid">
                <!-- Column 1: Card Balance & Interest Rate -->
                <div class="ccCol">
                    <div class="ccColTitle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                        Card Balance & APR
                    </div>

                    <div class="ccField">
                        <label class="ccLabel" for="cardBalance">Credit Card Balance</label>
                        <div class="ccInputWrap">
                            <span class="ccInputPrefix">$</span>
                            <input type="number" id="cardBalance" class="ccInput" value="8000" min="100" step="100">
                        </div>
                        <div class="ccSubLabel">Current outstanding balance on your statement</div>
                    </div>

                    <div class="ccField">
                        <label class="ccLabel" for="interestApr">Annual Percentage Rate (APR)</label>
                        <div class="ccInputWrap">
                            <input type="number" id="interestApr" class="ccInput noPrefix hasSuffix" value="22.5" min="0" max="60" step="0.1">
                            <span class="ccInputSuffix">%</span>
                        </div>
                        <div class="ccSubLabel">Average card APR is currently between 20% and 25%</div>
                    </div>

                    <div class="ccField">
                        <label class="ccLabel" for="minPaymentPct">Minimum Payment Formula</label>
                        <select id="minPaymentPct" class="ccSelect">
                            <option value="2.0">Interest + 1% of Balance (or 2% minimum)</option>
                            <option value="2.5">Interest + 1.5% of Balance (or 2.5% minimum)</option>
                            <option value="3.0" selected>3% of Outstanding Balance ($25 minimum)</option>
                            <option value="4.0">4% of Outstanding Balance ($25 minimum)</option>
                        </select>
                    </div>
                </div>

                <!-- Column 2: Payoff Strategy -->
                <div class="ccCol">
                    <div class="ccColTitle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        Repayment Plan
                    </div>

                    <div class="ccField" id="fieldFixedPayment">
                        <label class="ccLabel" for="monthlyPayment">Proposed Monthly Payment</label>
                        <div class="ccInputWrap">
                            <span class="ccInputPrefix">$</span>
                            <input type="number" id="monthlyPayment" class="ccInput" value="350" min="25" step="10">
                        </div>
                        <div class="ccSubLabel" id="minPaymentWarning">Must be greater than interest to pay down principal</div>
                    </div>

                    <div class="ccField" id="fieldTargetMonths" style="display: none;">
                        <label class="ccLabel" for="targetPayoffMonths">Target Payoff Time</label>
                        <div class="ccInputWrap">
                            <input type="number" id="targetPayoffMonths" class="ccInput noPrefix hasSuffix" value="24" min="1" max="360" step="1">
                            <span class="ccInputSuffix">months</span>
                        </div>
                        <div class="ccSubLabel">How many months you want to be 100% debt-free</div>
                    </div>

                    <div class="ccField">
                        <label class="ccLabel" for="extraOneTime">Initial Extra One-Time Payment (Optional)</label>
                        <div class="ccInputWrap">
                            <span class="ccInputPrefix">$</span>
                            <input type="number" id="extraOneTime" class="ccInput" value="0" min="0" step="50">
                        </div>
                        <div class="ccSubLabel">E.g., tax refund, bonus, or savings applied immediately</div>
                    </div>
                </div>
            </div>

            <!-- Big Result Box -->
            <div id="ccResultBox" class="ccResultBox">
                <div class="ccResultHeader">
                    <div>
                        <span id="ccResultTag" class="ccResultTag">Debt-Free in 29 Months</span>
                        <div class="ccResultSubText" id="ccResultSub">Payoff date estimated for October 2028</div>
                    </div>
                    <div style="text-align: right;">
                        <div style="font-size: 13px; font-weight: 700; color: #64748b;" id="ccMainResultTitle">Total Interest Cost</div>
                        <div id="ccBigResult" class="ccResultBigVal">$2,380</div>
                    </div>
                </div>
            </div>

            <!-- Metric Cards -->
            <div class="ccMetricsGrid">
                <div class="ccMetricCard">
                    <div class="ccMetricLabel" id="lblMetricPayment">Monthly Payment</div>
                    <div id="valMetricPayment" class="ccMetricVal">$350</div>
                </div>
                <div class="ccMetricCard">
                    <div class="ccMetricLabel">Payoff Duration</div>
                    <div id="valMetricDuration" class="ccMetricVal" style="color: #0284c7;">29 mos (2.4 yrs)</div>
                </div>
                <div class="ccMetricCard">
                    <div class="ccMetricLabel">Total Amount Paid</div>
                    <div id="valMetricTotalPaid" class="ccMetricVal">$10,380</div>
                </div>
                <div class="ccMetricCard">
                    <div class="ccMetricLabel">Interest Saved vs Minimum</div>
                    <div id="valMetricSavings" class="ccMetricVal" style="color: #059669;">$6,420</div>
                </div>
            </div>

            <!-- Side by side comparison table: Fixed Payment vs Minimum Payments -->
            <div style="overflow-x: auto;">
                <table class="ccTable">
                    <thead>
                        <tr>
                            <th>Repayment Strategy</th>
                            <th class="amount">Monthly Payment</th>
                            <th class="amount">Time to Pay Off</th>
                            <th class="amount">Total Interest</th>
                            <th class="amount">Total Paid</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="background: #f0fdf4; font-weight: 700;">
                            <td>Your Plan (Fixed Accelerated Payment)</td>
                            <td class="amount" id="rowPlanPayment" style="color: #059669;">$350</td>
                            <td class="amount" id="rowPlanTime">29 Months</td>
                            <td class="amount" id="rowPlanInterest">$2,380</td>
                            <td class="amount" id="rowPlanTotal">$10,380</td>
                        </tr>
                        <tr style="color: #64748b;">
                            <td>Making Only Minimum Payments (The Minimum Trap)</td>
                            <td class="amount" id="rowMinPayment">Gradually decreases</td>
                            <td class="amount" id="rowMinTime" style="color: #dc2626;">248 Months (20.6 yrs)</td>
                            <td class="amount" id="rowMinInterest" style="color: #dc2626;">$8,800</td>
                            <td class="amount" id="rowMinTotal">$16,800</td>
                        </tr>
                        <tr style="background: #eff6ff; font-weight: 800;">
                            <td>Your Savings by Paying Fixed Amount</td>
                            <td class="amount" colspan="2" style="text-align: center; color: #2563eb;">Be Debt-Free 18 Years Sooner!</td>
                            <td class="amount" id="rowSaveInterest" style="color: #059669;">Save $6,420</td>
                            <td class="amount" id="rowSaveTotal" style="color: #059669;">Save $6,420</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="ccActionBtns">
                <button type="button" id="btnResetCC" class="ccBtn ccBtnReset">Reset Defaults</button>
            </div>
        </div>

        <!-- Educational Guide and Content -->
        <div class="ccContentCard">
            <h2>The Mechanics of Credit Card Debt and Compounding Interest</h2>
            <p>
                Credit cards are one of the most expensive forms of consumer debt due to high Annual Percentage Rates (APRs) that compound daily. When carrying a revolving month-to-month balance, credit card companies calculate finance charges using the <strong>Daily Periodic Rate (DPR)</strong>:
            </p>
            <p style="background: #f8fafc; padding: 14px 18px; border-left: 4px solid #dc2626; border-radius: 6px; font-weight: 600; color: #0f172a;">
                Daily Rate = APR ÷ 365 days &nbsp;|&nbsp; Daily Interest = Average Daily Balance × Daily Rate
            </p>

            <h3>The Minimum Payment Trap</h3>
            <p>
                Credit card issuers deliberately set minimum payments very low (usually 2% to 3% of the outstanding balance, or interest plus 1%). While paying only the minimum keeps your account in good standing and avoids late fees, it barely covers monthly interest charges.
            </p>
            <p>
                On an $8,000 balance at 22.5% APR, paying only the minimum can take over <strong>20 years to eliminate</strong> and cost more than <strong>$8,800 in interest alone</strong>—more than doubling the initial cost of your purchases!
            </p>

            <h3>Proven Strategies to Eliminate Credit Card Debt Faster</h3>
            <ul>
                <li><strong>The Fixed Payment Strategy:</strong> Keep your monthly payment fixed even as your required minimum payment drops each month. As your balance shrinks, a larger portion of your fixed payment attacks the principal.</li>
                <li><strong>The Debt Avalanche Method:</strong> Make minimum payments on all cards while allocating all extra cash to the card with the highest APR. Mathematically saves the most interest.</li>
                <li><strong>The Debt Snowball Method:</strong> Pay off the smallest credit card balance first for quick psychological momentum, then roll that payment into the next smallest balance.</li>
                <li><strong>0% APR Balance Transfer:</strong> Moving high-interest debt to a 0% introductory APR card (typically 12 to 21 months) can save thousands in interest, allowing 100% of your payments to reduce principal.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let currSymbol = '$';
    let currentTab = 'fixed'; // 'fixed' or 'target'

    // Tabs
    const tabFixedPayment = document.getElementById('tabFixedPayment');
    const tabTargetMonths = document.getElementById('tabTargetMonths');
    const fieldFixedPayment = document.getElementById('fieldFixedPayment');
    const fieldTargetMonths = document.getElementById('fieldTargetMonths');

    // Inputs
    const cardBalance = document.getElementById('cardBalance');
    const interestApr = document.getElementById('interestApr');
    const minPaymentPct = document.getElementById('minPaymentPct');
    const monthlyPayment = document.getElementById('monthlyPayment');
    const targetPayoffMonths = document.getElementById('targetPayoffMonths');
    const extraOneTime = document.getElementById('extraOneTime');
    const minPaymentWarning = document.getElementById('minPaymentWarning');

    // Outputs
    const ccResultTag = document.getElementById('ccResultTag');
    const ccResultSub = document.getElementById('ccResultSub');
    const ccMainResultTitle = document.getElementById('ccMainResultTitle');
    const ccBigResult = document.getElementById('ccBigResult');

    const lblMetricPayment = document.getElementById('lblMetricPayment');
    const valMetricPayment = document.getElementById('valMetricPayment');
    const valMetricDuration = document.getElementById('valMetricDuration');
    const valMetricTotalPaid = document.getElementById('valMetricTotalPaid');
    const valMetricSavings = document.getElementById('valMetricSavings');

    const rowPlanPayment = document.getElementById('rowPlanPayment');
    const rowPlanTime = document.getElementById('rowPlanTime');
    const rowPlanInterest = document.getElementById('rowPlanInterest');
    const rowPlanTotal = document.getElementById('rowPlanTotal');

    const rowMinTime = document.getElementById('rowMinTime');
    const rowMinInterest = document.getElementById('rowMinInterest');
    const rowMinTotal = document.getElementById('rowMinTotal');

    const rowSaveInterest = document.getElementById('rowSaveInterest');
    const rowSaveTotal = document.getElementById('rowSaveTotal');

    const btnResetCC = document.getElementById('btnResetCC');
    const currPills = document.querySelectorAll('.ccCurrPill');
    const prefixSpans = document.querySelectorAll('.ccInputPrefix');

    // Currency Switcher
    currPills.forEach(pill => {
        pill.addEventListener('click', function() {
            currPills.forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            currSymbol = this.getAttribute('data-symbol');
            prefixSpans.forEach(span => {
                span.textContent = currSymbol;
            });
            calculateCC();
        });
    });

    tabFixedPayment.addEventListener('click', function () {
        tabFixedPayment.classList.add('active');
        tabTargetMonths.classList.remove('active');
        fieldFixedPayment.style.display = 'block';
        fieldTargetMonths.style.display = 'none';
        currentTab = 'fixed';
        lblMetricPayment.textContent = 'Monthly Payment';
        calculateCC();
    });

    tabTargetMonths.addEventListener('click', function () {
        tabTargetMonths.classList.add('active');
        tabFixedPayment.classList.remove('active');
        fieldFixedPayment.style.display = 'none';
        fieldTargetMonths.style.display = 'block';
        currentTab = 'target';
        lblMetricPayment.textContent = 'Required Monthly Payment';
        calculateCC();
    });

    function fmt(val) {
        return currSymbol + Math.round(val).toLocaleString();
    }

    function calculateCC() {
        let balance = Math.max(0, parseFloat(cardBalance.value) || 0);
        const apr = Math.max(0, parseFloat(interestApr.value) || 0) / 100;
        const oneTime = Math.max(0, parseFloat(extraOneTime.value) || 0);
        const monthlyRate = apr / 12;

        balance = Math.max(0, balance - oneTime);

        // Compute Minimum Payment baseline
        // Formula: max(balance * pct, $25)
        const minPct = parseFloat(minPaymentPct.value) / 100 || 0.03;
        let minBal = balance;
        let minMonths = 0;
        let minTotalInterest = 0;
        let minTotalPaid = oneTime;

        while (minBal > 1 && minMonths < 600) {
            minMonths++;
            const interest = minBal * monthlyRate;
            minTotalInterest += interest;

            let payment = Math.max(25, minBal * minPct);
            if (payment > minBal + interest) {
                payment = minBal + interest;
            }
            minTotalPaid += payment;
            minBal = (minBal + interest) - payment;
        }

        // Plan Calculation
        let planPayment = 0;
        let planMonths = 0;
        let planInterest = 0;
        let planTotalPaid = oneTime;

        if (currentTab === 'fixed') {
            planPayment = Math.max(1, parseFloat(monthlyPayment.value) || 0);
            const firstMonthInterest = balance * monthlyRate;

            if (planPayment <= firstMonthInterest) {
                minPaymentWarning.style.color = '#dc2626';
                minPaymentWarning.textContent = `Warning: Payment must exceed monthly interest (${fmt(firstMonthInterest)}) to pay down debt!`;
                ccResultTag.textContent = 'PAYMENT TOO LOW';
                ccResultSub.textContent = `Interest charges exceed monthly payment of ${fmt(planPayment)}`;
                ccBigResult.textContent = 'Infinite';
                valMetricDuration.textContent = 'Never';
                valMetricTotalPaid.textContent = 'Infinite';
                valMetricSavings.textContent = '$0';
                return;
            } else {
                minPaymentWarning.style.color = '#64748b';
                minPaymentWarning.textContent = 'Must be greater than interest to pay down principal';
            }

            let planBal = balance;
            while (planBal > 0.01 && planMonths < 600) {
                planMonths++;
                const interest = planBal * monthlyRate;
                planInterest += interest;

                let pay = planPayment;
                if (pay > planBal + interest) {
                    pay = planBal + interest;
                }
                planTotalPaid += pay;
                planBal = (planBal + interest) - pay;
            }
        } else {
            // Target months
            const targetM = Math.max(1, parseInt(targetPayoffMonths.value) || 24);
            planMonths = targetM;

            if (monthlyRate > 0) {
                planPayment = (balance * monthlyRate) / (1 - Math.pow(1 + monthlyRate, -targetM));
            } else {
                planPayment = balance / targetM;
            }

            let planBal = balance;
            for (let m = 0; m < targetM; m++) {
                const interest = planBal * monthlyRate;
                planInterest += interest;
                planBal = (planBal + interest) - planPayment;
            }
            planTotalPaid = (planPayment * targetM) + oneTime;
        }

        // Interest Saved
        const interestSaved = Math.max(0, minTotalInterest - planInterest);

        // Date projection
        const now = new Date();
        now.setMonth(now.getMonth() + planMonths);
        const payoffDateStr = now.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });

        // Update Big Card
        const yearsStr = (planMonths / 12).toFixed(1);
        ccResultTag.textContent = `Debt-Free in ${planMonths} Months (${yearsStr} yrs)`;
        ccResultSub.textContent = `Projected debt-free date: ${payoffDateStr}`;
        ccBigResult.textContent = fmt(planInterest);

        // Update Metrics
        valMetricPayment.textContent = fmt(planPayment);
        valMetricDuration.textContent = `${planMonths} mos (${yearsStr} yrs)`;
        valMetricTotalPaid.textContent = fmt(planTotalPaid);
        valMetricSavings.textContent = fmt(interestSaved);

        // Update Table
        rowPlanPayment.textContent = fmt(planPayment) + ' / mo';
        rowPlanTime.textContent = `${planMonths} Months`;
        rowPlanInterest.textContent = fmt(planInterest);
        rowPlanTotal.textContent = fmt(planTotalPaid);

        const minYears = (minMonths / 12).toFixed(1);
        rowMinTime.textContent = `${minMonths} Months (${minYears} yrs)`;
        rowMinInterest.textContent = fmt(minTotalInterest);
        rowMinTotal.textContent = fmt(minTotalPaid);

        rowSaveInterest.textContent = 'Save ' + fmt(interestSaved);
        rowSaveTotal.textContent = 'Save ' + fmt(minTotalPaid - planTotalPaid);
    }

    const allInputs = [
        cardBalance, interestApr, minPaymentPct,
        monthlyPayment, targetPayoffMonths, extraOneTime
    ];
    allInputs.forEach(el => {
        el.addEventListener('input', calculateCC);
        el.addEventListener('change', calculateCC);
    });

    btnResetCC.addEventListener('click', function() {
        cardBalance.value = 8000;
        interestApr.value = 22.5;
        minPaymentPct.value = "3.0";
        monthlyPayment.value = 350;
        targetPayoffMonths.value = 24;
        extraOneTime.value = 0;
        calculateCC();
    });

    calculateCC();
});
</script>
@endsection