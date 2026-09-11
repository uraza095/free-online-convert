@extends('layouts.app', ['title' => 'Repayment Calculator - Loan Repayment & Extra Payment Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .repayCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .repayCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .repayCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.15) 0%, rgba(59, 130, 246, 0.15) 100%);
        color: #2563eb;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .repayCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .repayCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .repayCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Grid Layout */
    .repayGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .repayCol {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
    }
    .repayColTitle {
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

    .repayField {
        margin-bottom: 16px;
    }
    .repayField:last-child {
        margin-bottom: 0;
    }
    .repayLabel {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 6px;
    }
    .repaySubLabel {
        font-size: 11px;
        color: #64748b;
        font-weight: normal;
        margin-top: 2px;
    }
    .repayInputWrap {
        position: relative;
        display: flex;
        align-items: center;
    }
    .repayInputPrefix {
        position: absolute;
        left: 14px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }
    .repayInputSuffix {
        position: absolute;
        right: 14px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }
    .repayInput {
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
    .repayInput.noPrefix {
        padding-left: 14px;
    }
    .repayInput.hasSuffix {
        padding-right: 36px;
    }
    .repayInput:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }
    .repaySelect {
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
    .repayCurrBar {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .repayCurrPill {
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
    .repayCurrPill.active {
        background: #2563eb;
        color: #ffffff;
        border-color: #2563eb;
    }

    /* Results section */
    .repayResultBox {
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 24px;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        transition: all 0.2s ease;
    }
    .repayResultHeader {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        flex-wrap: wrap;
        gap: 10px;
    }
    .repayResultTag {
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 6px 14px;
        border-radius: 99px;
        background: #dbeafe;
        color: #1d4ed8;
    }
    .repayResultBigVal {
        font-size: 38px;
        font-weight: 900;
        color: #0f172a;
        line-height: 1.1;
    }
    .repayResultSubText {
        font-size: 14px;
        color: #475569;
        margin-top: 4px;
    }

    /* Stat cards */
    .repayMetricsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .repayMetricCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .repayMetricLabel {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-bottom: 6px;
    }
    .repayMetricVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
    }

    .repayTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }
    .repayTable th, .repayTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
    }
    .repayTable th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        text-align: left;
    }
    .repayTable td.amount {
        text-align: right;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
    }

    .repayActionBtns {
        display: flex;
        gap: 12px;
        justify-content: center;
        margin-top: 20px;
    }
    .repayBtn {
        padding: 10px 22px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        border: none;
        transition: all 0.15s ease;
    }
    .repayBtnReset {
        background: #e2e8f0;
        color: #334155;
    }
    .repayBtnReset:hover {
        background: #cbd5e1;
    }

    /* Content & Guide sections */
    .repayContentCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 32px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
        color: #334155;
        line-height: 1.7;
    }
    .repayContentCard h2 {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        margin: 28px 0 12px 0;
    }
    .repayContentCard h2:first-child {
        margin-top: 0;
    }
    .repayContentCard h3 {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin: 20px 0 8px 0;
    }
    .repayContentCard p {
        margin-bottom: 16px;
        color: #475569;
    }
    .repayContentCard ul {
        margin-bottom: 16px;
        padding-left: 20px;
    }
    .repayContentCard li {
        margin-bottom: 8px;
    }
</style>

<div class="container py-4">
    <div class="repayCalcWrap">
        <!-- Header -->
        <div class="repayCalcHeader">
            <span class="repayCalcBadge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/></svg>
                Amortized Repayment Schedule
            </span>
            <h1 class="repayCalcTitle">Repayment Calculator</h1>
            <p class="repayCalcSub">
                Calculate loan repayment amounts across weekly, bi-weekly, and monthly frequencies. See how adding extra repayments shortens your loan term and slashes total interest charges.
            </p>
        </div>

        <!-- Currency Selector -->
        <div class="repayCurrBar">
            <span style="font-size: 13px; font-weight: 700; color: #64748b;">Currency:</span>
            <button type="button" class="repayCurrPill active" data-symbol="$" data-code="USD">$ USD</button>
            <button type="button" class="repayCurrPill" data-symbol="€" data-code="EUR">€ EUR</button>
            <button type="button" class="repayCurrPill" data-symbol="£" data-code="GBP">£ GBP</button>
            <button type="button" class="repayCurrPill" data-symbol="₹" data-code="INR">₹ INR</button>
            <button type="button" class="repayCurrPill" data-symbol="C$" data-code="CAD">C$ CAD</button>
            <button type="button" class="repayCurrPill" data-symbol="A$" data-code="AUD">A$ AUD</button>
        </div>

        <!-- Main Calculator Card -->
        <div class="repayCalcCard">
            <div class="repayGrid">
                <!-- Column 1: Loan Terms -->
                <div class="repayCol">
                    <div class="repayColTitle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                        Loan Details
                    </div>

                    <div class="repayField">
                        <label class="repayLabel" for="loanAmount">Loan Amount (Principal)</label>
                        <div class="repayInputWrap">
                            <span class="repayInputPrefix">$</span>
                            <input type="number" id="loanAmount" class="repayInput" value="45000" min="500" step="1000">
                        </div>
                        <div class="repaySubLabel">Mortgage, car loan, student loan, or personal loan balance</div>
                    </div>

                    <div class="repayField">
                        <label class="repayLabel" for="loanInterestRate">Interest Rate (Annual APR)</label>
                        <div class="repayInputWrap">
                            <input type="number" id="loanInterestRate" class="repayInput noPrefix hasSuffix" value="6.5" min="0.1" max="40" step="0.1">
                            <span class="repayInputSuffix">%</span>
                        </div>
                        <div class="repaySubLabel">Fixed annual nominal interest rate</div>
                    </div>

                    <div class="repayField">
                        <label class="repayLabel" for="loanTermYears">Loan Term</label>
                        <div class="repayInputWrap">
                            <input type="number" id="loanTermYears" class="repayInput noPrefix hasSuffix" value="5" min="1" max="40" step="1">
                            <span class="repayInputSuffix">years</span>
                        </div>
                        <div class="repaySubLabel">Repayment horizon (e.g., 5-year auto loan or 30-year mortgage)</div>
                    </div>
                </div>

                <!-- Column 2: Payment Frequency & Extra Payments -->
                <div class="repayCol">
                    <div class="repayColTitle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        Frequency & Accelerated Payoff
                    </div>

                    <div class="repayField">
                        <label class="repayLabel" for="repayFrequency">Repayment Frequency</label>
                        <select id="repayFrequency" class="repaySelect">
                            <option value="12" selected>Monthly (12 payments / year)</option>
                            <option value="26">Bi-Weekly (26 payments / year)</option>
                            <option value="52">Weekly (52 payments / year)</option>
                        </select>
                        <div class="repaySubLabel">Accelerated bi-weekly payments effectively add one full extra month of repayments per year</div>
                    </div>

                    <div class="repayField">
                        <label class="repayLabel" for="extraPeriodicPay">Extra Payment per Period</label>
                        <div class="repayInputWrap">
                            <span class="repayInputPrefix">$</span>
                            <input type="number" id="extraPeriodicPay" class="repayInput" value="100" min="0" step="25">
                        </div>
                        <div class="repaySubLabel">Applied 100% directly toward reducing remaining loan principal</div>
                    </div>

                    <div class="repayField">
                        <label class="repayLabel" for="oneTimeLumpSum">One-Time Lump Sum Repayment</label>
                        <div class="repayInputWrap">
                            <span class="repayInputPrefix">$</span>
                            <input type="number" id="oneTimeLumpSum" class="repayInput" value="0" min="0" step="500">
                        </div>
                        <div class="repaySubLabel">Immediate upfront principal reduction (bonus, savings)</div>
                    </div>
                </div>
            </div>

            <!-- Big Result Box -->
            <div id="repayResultBox" class="repayResultBox">
                <div class="repayResultHeader">
                    <div>
                        <span id="repayResultTag" class="repayResultTag">Repayment Installment</span>
                        <div class="repayResultSubText" id="repayResultSub">Monthly payment covering principal & interest</div>
                    </div>
                    <div style="text-align: right;">
                        <div style="font-size: 13px; font-weight: 700; color: #64748b;" id="repayMainValTitle">Monthly Repayment</div>
                        <div id="repayBigVal" class="repayResultBigVal">$881</div>
                    </div>
                </div>
            </div>

            <!-- Metric Cards -->
            <div class="repayMetricsGrid">
                <div class="repayMetricCard">
                    <div class="repayMetricLabel">Standard Repayment</div>
                    <div id="metricStandardPayment" class="repayMetricVal">$881</div>
                </div>
                <div class="repayMetricCard">
                    <div class="repayMetricLabel">Total Extra Paid</div>
                    <div id="metricTotalExtra" class="repayMetricVal" style="color: #2563eb;">+$100 / mo</div>
                </div>
                <div class="repayMetricCard">
                    <div class="repayMetricLabel">Interest Saved</div>
                    <div id="metricInterestSaved" class="repayMetricVal" style="color: #059669;">$1,120</div>
                </div>
                <div class="repayMetricCard">
                    <div class="repayMetricLabel">Time Saved</div>
                    <div id="metricTimeSaved" class="repayMetricVal" style="color: #059669;">7 Months</div>
                </div>
            </div>

            <!-- Comparison Table: Standard vs Accelerated -->
            <div style="overflow-x: auto; margin-bottom: 20px;">
                <table class="repayTable">
                    <thead>
                        <tr>
                            <th>Repayment Comparison</th>
                            <th class="amount">Standard Schedule</th>
                            <th class="amount">With Extra Repayments</th>
                            <th class="amount">Total Savings</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Scheduled Payment Per Period</td>
                            <td class="amount" id="rowStdPayment">$881</td>
                            <td class="amount" id="rowExtraPayment" style="font-weight: 700;">$981</td>
                            <td class="amount" style="color: #64748b;">+$100 extra/period</td>
                        </tr>
                        <tr>
                            <td>Total Number of Payments</td>
                            <td class="amount" id="rowStdCount">60 payments</td>
                            <td class="amount" id="rowExtraCount">53 payments</td>
                            <td class="amount" id="rowDiffCount" style="color: #059669;">7 fewer payments</td>
                        </tr>
                        <tr>
                            <td>Loan Term Duration</td>
                            <td class="amount" id="rowStdYears">5.0 Years</td>
                            <td class="amount" id="rowExtraYears">4.4 Years</td>
                            <td class="amount" id="rowDiffYears" style="color: #059669;">Be debt-free 7 mos earlier</td>
                        </tr>
                        <tr>
                            <td>Total Interest Charged</td>
                            <td class="amount" id="rowStdInterest" style="color: #dc2626;">$7,833</td>
                            <td class="amount" id="rowExtraInterest" style="color: #059669;">$6,713</td>
                            <td class="amount" id="rowDiffInterest" style="color: #059669; font-weight: 800;">Save $1,120</td>
                        </tr>
                        <tr style="background: #eff6ff; font-weight: 800; font-size: 15px;">
                            <td>Total Amount Repaid</td>
                            <td class="amount" id="rowStdTotal">$52,833</td>
                            <td class="amount" id="rowExtraTotal" style="color: #1d4ed8;">$51,713</td>
                            <td class="amount" id="rowDiffTotal" style="color: #059669;">Save $1,120 Net</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="repayActionBtns">
                <button type="button" id="btnResetRepay" class="repayBtn repayBtnReset">Reset Defaults</button>
            </div>
        </div>

        <!-- Educational Guide and Content -->
        <div class="repayContentCard">
            <h2>Understanding Loan Repayment and Amortization</h2>
            <p>
                When taking out any amortizing installment loan—whether a fixed-rate home mortgage, auto loan, or student debt—each repayment check is split into two parts:
            </p>
            <ul>
                <li><strong>Interest:</strong> The lender's finance fee, calculated on your remaining unpaid principal balance.</li>
                <li><strong>Principal:</strong> The portion of your payment that directly reduces what you owe.</li>
            </ul>
            <p>
                In the early years of an installment loan, the vast majority of each payment goes toward interest. Over time, as your principal decreases, more of each check chips away at the actual debt.
            </p>

            <h3>How Frequency Affects Loan Repayments</h3>
            <ul>
                <li><strong>Monthly (12/year):</strong> The traditional standard schedule where payments are deducted on the same date each month.</li>
                <li><strong>Bi-Weekly (26/year):</strong> Splitting your monthly repayment in half and paying every two weeks. Because there are 52 weeks (26 fortnights) in a year, you make 26 half-payments—equivalent to <strong>13 full monthly payments</strong> each year. This automatic extra payment shaves years off a 30-year mortgage without stressing your monthly cash flow.</li>
                <li><strong>Weekly (52/year):</strong> Paying one quarter of your monthly amount every 7 days, compounding interest reduction even faster.</li>
            </ul>

            <h3>The Power of Making Extra Principal Repayments</h3>
            <p>
                Unlike mandatory installment payments (which must satisfy interest first), <strong>100% of any extra repayment goes straight to reducing principal</strong>. Lowering your principal balance immediately reduces the amount of interest accrued in all future payment cycles, delivering an exponential compounding benefit for the borrower.
            </p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let currSymbol = '$';

    // Inputs
    const loanAmount = document.getElementById('loanAmount');
    const loanInterestRate = document.getElementById('loanInterestRate');
    const loanTermYears = document.getElementById('loanTermYears');
    const repayFrequency = document.getElementById('repayFrequency');
    const extraPeriodicPay = document.getElementById('extraPeriodicPay');
    const oneTimeLumpSum = document.getElementById('oneTimeLumpSum');

    // Displays
    const repayBigVal = document.getElementById('repayBigVal');
    const repayMainValTitle = document.getElementById('repayMainValTitle');
    const repayResultSub = document.getElementById('repayResultSub');

    const metricStandardPayment = document.getElementById('metricStandardPayment');
    const metricTotalExtra = document.getElementById('metricTotalExtra');
    const metricInterestSaved = document.getElementById('metricInterestSaved');
    const metricTimeSaved = document.getElementById('metricTimeSaved');

    const rowStdPayment = document.getElementById('rowStdPayment');
    const rowExtraPayment = document.getElementById('rowExtraPayment');
    const rowStdCount = document.getElementById('rowStdCount');
    const rowExtraCount = document.getElementById('rowExtraCount');
    const rowDiffCount = document.getElementById('rowDiffCount');
    const rowStdYears = document.getElementById('rowStdYears');
    const rowExtraYears = document.getElementById('rowExtraYears');
    const rowDiffYears = document.getElementById('rowDiffYears');
    const rowStdInterest = document.getElementById('rowStdInterest');
    const rowExtraInterest = document.getElementById('rowExtraInterest');
    const rowDiffInterest = document.getElementById('rowDiffInterest');
    const rowStdTotal = document.getElementById('rowStdTotal');
    const rowExtraTotal = document.getElementById('rowExtraTotal');
    const rowDiffTotal = document.getElementById('rowDiffTotal');

    const btnResetRepay = document.getElementById('btnResetRepay');
    const currPills = document.querySelectorAll('.repayCurrPill');
    const prefixSpans = document.querySelectorAll('.repayInputPrefix');

    // Currency Switcher
    currPills.forEach(pill => {
        pill.addEventListener('click', function() {
            currPills.forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            currSymbol = this.getAttribute('data-symbol');
            prefixSpans.forEach(span => {
                span.textContent = currSymbol;
            });
            calculateRepayment();
        });
    });

    function fmt(val) {
        return currSymbol + Math.round(val).toLocaleString();
    }

    function calculateRepayment() {
        const principal = Math.max(0, parseFloat(loanAmount.value) || 0);
        const annualRate = Math.max(0, parseFloat(loanInterestRate.value) || 0) / 100;
        const years = Math.max(1, parseFloat(loanTermYears.value) || 5);
        const freq = parseInt(repayFrequency.value) || 12;
        const extraPeriodic = Math.max(0, parseFloat(extraPeriodicPay.value) || 0);
        const lumpSum = Math.max(0, parseFloat(oneTimeLumpSum.value) || 0);

        const totalScheduledPeriods = years * freq;
        const periodRate = annualRate / freq;

        // Base regular periodic payment without extra
        let standardPayment = 0;
        if (periodRate > 0) {
            standardPayment = (principal * periodRate) / (1 - Math.pow(1 + periodRate, -totalScheduledPeriods));
        } else {
            standardPayment = principal / totalScheduledPeriods;
        }

        const standardTotalInterest = (standardPayment * totalScheduledPeriods) - principal;
        const standardTotalPaid = standardPayment * totalScheduledPeriods;

        // Simulation with Extra Payments & Lump Sum
        let remainingBal = Math.max(0, principal - lumpSum);
        let extraTotalInterest = 0;
        let extraPeriodCount = 0;
        let actualExtraTotalPaid = lumpSum;
        const totalPeriodicWithExtra = standardPayment + extraPeriodic;

        while (remainingBal > 0.01 && extraPeriodCount < totalScheduledPeriods * 2) {
            extraPeriodCount++;
            const periodInterest = remainingBal * periodRate;
            extraTotalInterest += periodInterest;

            let payment = totalPeriodicWithExtra;
            if (payment > remainingBal + periodInterest) {
                payment = remainingBal + periodInterest;
            }
            actualExtraTotalPaid += payment;
            remainingBal = (remainingBal + periodInterest) - payment;
        }

        // Savings
        const interestSaved = Math.max(0, standardTotalInterest - extraTotalInterest);
        const periodsSaved = Math.max(0, totalScheduledPeriods - extraPeriodCount);
        const yearsSaved = (periodsSaved / freq).toFixed(1);

        let freqName = 'Monthly';
        if (freq === 26) freqName = 'Bi-Weekly';
        if (freq === 52) freqName = 'Weekly';

        repayMainValTitle.textContent = `${freqName} Repayment`;
        repayResultSub.textContent = `${freqName} payment covering principal & interest for ${years} years`;

        repayBigVal.textContent = fmt(standardPayment);

        metricStandardPayment.textContent = fmt(standardPayment);
        metricTotalExtra.textContent = extraPeriodic > 0 ? `+${fmt(extraPeriodic)} / ${freqName.toLowerCase()}` : '$0';
        metricInterestSaved.textContent = fmt(interestSaved);
        metricTimeSaved.textContent = periodsSaved > 0 ? `${yearsSaved} Years (${periodsSaved} payments)` : '0 Months';

        // Table updates
        rowStdPayment.textContent = fmt(standardPayment);
        rowExtraPayment.textContent = fmt(totalPeriodicWithExtra);

        rowStdCount.textContent = `${totalScheduledPeriods} payments`;
        rowExtraCount.textContent = `${extraPeriodCount} payments`;
        rowDiffCount.textContent = periodsSaved > 0 ? `${periodsSaved} fewer payments` : 'None';

        rowStdYears.textContent = `${years.toFixed(1)} Years`;
        rowExtraYears.textContent = `${(extraPeriodCount / freq).toFixed(1)} Years`;
        rowDiffYears.textContent = periodsSaved > 0 ? `Be debt-free ${yearsSaved} yrs sooner` : 'Same timeline';

        rowStdInterest.textContent = fmt(standardTotalInterest);
        rowExtraInterest.textContent = fmt(extraTotalInterest);
        rowDiffInterest.textContent = 'Save ' + fmt(interestSaved);

        rowStdTotal.textContent = fmt(standardTotalPaid);
        rowExtraTotal.textContent = fmt(actualExtraTotalPaid);
        rowDiffTotal.textContent = 'Save ' + fmt(interestSaved);
    }

    const allInputs = [loanAmount, loanInterestRate, loanTermYears, repayFrequency, extraPeriodicPay, oneTimeLumpSum];
    allInputs.forEach(el => {
        el.addEventListener('input', calculateRepayment);
        el.addEventListener('change', calculateRepayment);
    });

    btnResetRepay.addEventListener('click', function() {
        loanAmount.value = 45000;
        loanInterestRate.value = 6.5;
        loanTermYears.value = 5;
        repayFrequency.value = "12";
        extraPeriodicPay.value = 100;
        oneTimeLumpSum.value = 0;
        calculateRepayment();
    });

    calculateRepayment();
});
</script>
@endsection