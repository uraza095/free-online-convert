@extends('layouts.app', ['title' => 'Student Loan Calculator - Repayment Plans & Interest Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .studentCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .studentCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .studentCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(14, 165, 233, 0.15) 0%, rgba(2, 132, 199, 0.15) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .studentCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .studentCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .studentCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Grid Layout */
    .studentGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .studentCol {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
    }
    .studentColTitle {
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

    .studentField {
        margin-bottom: 16px;
    }
    .studentField:last-child {
        margin-bottom: 0;
    }
    .studentLabel {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 6px;
    }
    .studentSubLabel {
        font-size: 11px;
        color: #64748b;
        font-weight: normal;
        margin-top: 2px;
    }
    .studentInputWrap {
        position: relative;
        display: flex;
        align-items: center;
    }
    .studentInputPrefix {
        position: absolute;
        left: 14px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }
    .studentInputSuffix {
        position: absolute;
        right: 14px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }
    .studentInput {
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
    .studentInput.noPrefix {
        padding-left: 14px;
    }
    .studentInput.hasSuffix {
        padding-right: 36px;
    }
    .studentInput:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }
    .studentSelect {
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
    .studentCurrBar {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .studentCurrPill {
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
    .studentCurrPill.active {
        background: #0284c7;
        color: #ffffff;
        border-color: #0284c7;
    }

    /* Results section */
    .studentResultBox {
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 24px;
        background: #f0f9ff;
        border: 1px solid #bae6fd;
        transition: all 0.2s ease;
    }
    .studentResultHeader {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        flex-wrap: wrap;
        gap: 10px;
    }
    .studentResultTag {
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 6px 14px;
        border-radius: 99px;
        background: #e0f2fe;
        color: #0369a1;
    }
    .studentResultBigVal {
        font-size: 38px;
        font-weight: 900;
        color: #0f172a;
        line-height: 1.1;
    }
    .studentResultSubText {
        font-size: 14px;
        color: #475569;
        margin-top: 4px;
    }

    /* Stat cards */
    .studentMetricsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .studentMetricCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .studentMetricLabel {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-bottom: 6px;
    }
    .studentMetricVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
    }

    .studentTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }
    .studentTable th, .studentTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
    }
    .studentTable th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        text-align: left;
    }
    .studentTable td.amount {
        text-align: right;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
    }

    .studentActionBtns {
        display: flex;
        gap: 12px;
        justify-content: center;
        margin-top: 20px;
    }
    .studentBtn {
        padding: 10px 22px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        border: none;
        transition: all 0.15s ease;
    }
    .studentBtnReset {
        background: #e2e8f0;
        color: #334155;
    }
    .studentBtnReset:hover {
        background: #cbd5e1;
    }

    /* Content & Guide sections */
    .studentContentCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 32px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
        color: #334155;
        line-height: 1.7;
    }
    .studentContentCard h2 {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        margin: 28px 0 12px 0;
    }
    .studentContentCard h2:first-child {
        margin-top: 0;
    }
    .studentContentCard h3 {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin: 20px 0 8px 0;
    }
    .studentContentCard p {
        margin-bottom: 16px;
        color: #475569;
    }
    .studentContentCard ul {
        margin-bottom: 16px;
        padding-left: 20px;
    }
    .studentContentCard li {
        margin-bottom: 8px;
    }
</style>

<div class="container py-4">
    <div class="studentCalcWrap">
        <!-- Header -->
        <div class="studentCalcHeader">
            <span class="studentCalcBadge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                College & Higher Education Financing
            </span>
            <h1 class="studentCalcTitle">Student Loan Calculator</h1>
            <p class="studentCalcSub">
                Calculate your monthly student loan payments, compare standard 10-year repayment with extended and income-driven plans, and see how extra payments save interest.
            </p>
        </div>

        <!-- Currency Selector -->
        <div class="studentCurrBar">
            <span style="font-size: 13px; font-weight: 700; color: #64748b;">Currency:</span>
            <button type="button" class="studentCurrPill active" data-symbol="$" data-code="USD">$ USD</button>
            <button type="button" class="studentCurrPill" data-symbol="€" data-code="EUR">€ EUR</button>
            <button type="button" class="studentCurrPill" data-symbol="£" data-code="GBP">£ GBP</button>
            <button type="button" class="studentCurrPill" data-symbol="₹" data-code="INR">₹ INR</button>
            <button type="button" class="studentCurrPill" data-symbol="C$" data-code="CAD">C$ CAD</button>
            <button type="button" class="studentCurrPill" data-symbol="A$" data-code="AUD">A$ AUD</button>
        </div>

        <!-- Main Calculator Card -->
        <div class="studentCalcCard">
            <div class="studentGrid">
                <!-- Column 1: Loan Balance & Rates -->
                <div class="studentCol">
                    <div class="studentColTitle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                        Student Loan Balance & Terms
                    </div>

                    <div class="studentField">
                        <label class="studentLabel" for="studentLoanBalance">Total Student Loan Balance</label>
                        <div class="studentInputWrap">
                            <span class="studentInputPrefix">$</span>
                            <input type="number" id="studentLoanBalance" class="studentInput" value="38000" min="500" step="1000">
                        </div>
                        <div class="studentSubLabel">Federal Direct, Direct PLUS, or private student loans</div>
                    </div>

                    <div class="studentField">
                        <label class="studentLabel" for="studentLoanRate">Interest Rate (Fixed APR)</label>
                        <div class="studentInputWrap">
                            <input type="number" id="studentLoanRate" class="studentInput noPrefix hasSuffix" value="5.5" min="0.1" max="25" step="0.1">
                            <span class="studentInputSuffix">%</span>
                        </div>
                        <div class="studentSubLabel">Undergraduate federal direct rates are currently 5.5%–6.5%</div>
                    </div>

                    <div class="studentField">
                        <label class="studentLabel" for="repayPlanTerm">Repayment Plan / Term</label>
                        <select id="repayPlanTerm" class="studentSelect">
                            <option value="10" selected>Standard Federal Plan (10 Years / 120 Months)</option>
                            <option value="15">Graduated / Mid Term (15 Years / 180 Months)</option>
                            <option value="20">Income-Driven Repayment (IDR / SAVE) Cap (20 Years)</option>
                            <option value="25">Extended Repayment Plan (25 Years / 300 Months)</option>
                        </select>
                        <div class="studentSubLabel">Longer terms reduce monthly payment but increase total interest</div>
                    </div>
                </div>

                <!-- Column 2: Accelerated Payments & Forgiveness -->
                <div class="studentCol">
                    <div class="studentColTitle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        Extra Monthly Repayments
                    </div>

                    <div class="studentField">
                        <label class="studentLabel" for="extraStudentPay">Extra Monthly Payment</label>
                        <div class="studentInputWrap">
                            <span class="studentInputPrefix">$</span>
                            <input type="number" id="extraStudentPay" class="studentInput" value="75" min="0" step="25">
                        </div>
                        <div class="studentSubLabel">Applied directly toward principal to accelerate payoff</div>
                    </div>

                    <div class="studentField">
                        <label class="studentLabel" for="annualSalaryBorrower">Your Annual Gross Income (Optional)</label>
                        <div class="studentInputWrap">
                            <span class="studentInputPrefix">$</span>
                            <input type="number" id="annualSalaryBorrower" class="studentInput" value="58000" min="0" step="1000">
                        </div>
                        <div class="studentSubLabel">Used to calculate debt-to-income and payment affordability</div>
                    </div>

                    <div class="studentField">
                        <label class="studentLabel" for="gracePeriodMonths">Grace Period Before Repayment</label>
                        <div class="studentInputWrap">
                            <input type="number" id="gracePeriodMonths" class="studentInput noPrefix hasSuffix" value="6" min="0" max="12" step="1">
                            <span class="studentInputSuffix">months</span>
                        </div>
                        <div class="studentSubLabel">Standard post-graduation grace window</div>
                    </div>
                </div>
            </div>

            <!-- Big Result Box -->
            <div id="studentResultBox" class="studentResultBox">
                <div class="studentResultHeader">
                    <div>
                        <span id="studentResultTag" class="studentResultTag">Standard Monthly Payment</span>
                        <div class="studentResultSubText" id="studentResultSub">10-Year Amortization Schedule (120 payments)</div>
                    </div>
                    <div style="text-align: right;">
                        <div style="font-size: 13px; font-weight: 700; color: #64748b;">Monthly Payment</div>
                        <div id="studentBigMonthly" class="studentResultBigVal">$412</div>
                    </div>
                </div>
            </div>

            <!-- Metric Cards -->
            <div class="studentMetricsGrid">
                <div class="studentMetricCard">
                    <div class="studentMetricLabel">Base Monthly Payment</div>
                    <div id="metricBaseMonthly" class="studentMetricVal">$412</div>
                </div>
                <div class="studentMetricCard">
                    <div class="studentMetricLabel">Total Interest Paid</div>
                    <div id="metricTotalInterestPaid" class="studentMetricVal" style="color: #dc2626;">$11,460</div>
                </div>
                <div class="studentMetricCard">
                    <div class="studentMetricLabel">Interest Saved (With Extra)</div>
                    <div id="metricInterestSavedExtra" class="studentMetricVal" style="color: #059669;">$2,140</div>
                </div>
                <div class="studentMetricCard">
                    <div class="studentMetricLabel">Time Saved (With Extra)</div>
                    <div id="metricTimeSavedExtra" class="studentMetricVal" style="color: #0284c7;">24 Months</div>
                </div>
            </div>

            <!-- Comparison Table: Standard vs Extended vs Extra Payments -->
            <div style="overflow-x: auto; margin-bottom: 20px;">
                <table class="studentTable">
                    <thead>
                        <tr>
                            <th>Repayment Plan</th>
                            <th class="amount">Monthly Payment</th>
                            <th class="amount">Payoff Horizon</th>
                            <th class="amount">Total Interest</th>
                            <th class="amount">Total Paid</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="background: #f0f9ff; font-weight: 700;">
                            <td>Selected Plan + Extra Repayment ($75/mo extra)</td>
                            <td class="amount" id="rowExtraMonthly" style="color: #0284c7;">$487</td>
                            <td class="amount" id="rowExtraHorizon" style="color: #059669;">8.0 Years</td>
                            <td class="amount" id="rowExtraInt">$9,320</td>
                            <td class="amount" id="rowExtraTotal">$47,320</td>
                        </tr>
                        <tr>
                            <td>Standard Selected Plan (No Extra Payments)</td>
                            <td class="amount" id="rowBaseMonthlyVal">$412</td>
                            <td class="amount" id="rowBaseHorizon">10.0 Years</td>
                            <td class="amount" id="rowBaseInt" style="color: #dc2626;">$11,460</td>
                            <td class="amount" id="rowBaseTotal">$49,460</td>
                        </tr>
                        <tr style="color: #64748b;">
                            <td>Extended 25-Year Repayment Plan (Lower Monthly, Higher Interest)</td>
                            <td class="amount" id="rowExtMonthly">$233</td>
                            <td class="amount">25.0 Years</td>
                            <td class="amount" id="rowExtInt" style="color: #dc2626;">$32,040</td>
                            <td class="amount" id="rowExtTotal">$70,040</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="studentActionBtns">
                <button type="button" id="btnResetStudent" class="studentBtn studentBtnReset">Reset Defaults</button>
            </div>
        </div>

        <!-- Educational Guide and Content -->
        <div class="studentContentCard">
            <h2>Navigating Student Loan Repayment Plans</h2>
            <p>
                Student loans in the United States generally fall into two categories: federal loans issued by the Department of Education and private loans originated by banks or credit unions. Understanding your repayment options can save you thousands of dollars in capitalized interest.
            </p>

            <h3>Standard 10-Year Repayment vs. Extended Plans</h3>
            <ul>
                <li><strong>Standard Plan (10 Years):</strong> The default plan for federal borrowers. It requires fixed monthly payments designed to clear the debt in exactly 120 payments (10 years). It offers the lowest overall interest charges among non-forgiveness options.</li>
                <li><strong>Graduated Repayment:</strong> Payments start low and increase every two years over 10 years, accommodating anticipated career salary growth.</li>
                <li><strong>Extended Repayment (25 Years):</strong> Lowers the monthly installment by stretching the term up to 25 years. While it frees up monthly cash flow, <strong>total interest often nearly doubles</strong> over the lifetime of the loan.</li>
            </ul>

            <h3>Income-Driven Repayment (IDR) & Forgiveness Options</h3>
            <p>
                If your debt is high relative to your annual income, federal Income-Driven Repayment plans cap your monthly payments at a percentage (5%–10%) of your discretionary income. Any remaining unpaid balance is forgiven after 20 to 25 years of qualifying payments.
            </p>
            <p>
                Additionally, borrowers working in qualifying government agencies, public schools, or 501(c)(3) non-profit organizations may qualify for tax-free loan cancellation in as little as 10 years through the <strong>Public Service Loan Forgiveness (PSLF)</strong> program.
            </p>

            <h3>The Student Loan Interest Tax Deduction</h3>
            <p>
                Under current IRS tax rules, eligible single and married borrowers can deduct up to <strong>$2,500 per year</strong> of student loan interest paid on their federal income tax return, even if they claim the standard deduction.
            </p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let currSymbol = '$';

    // Inputs
    const studentLoanBalance = document.getElementById('studentLoanBalance');
    const studentLoanRate = document.getElementById('studentLoanRate');
    const repayPlanTerm = document.getElementById('repayPlanTerm');
    const extraStudentPay = document.getElementById('extraStudentPay');
    const annualSalaryBorrower = document.getElementById('annualSalaryBorrower');
    const gracePeriodMonths = document.getElementById('gracePeriodMonths');

    // Outputs
    const studentBigMonthly = document.getElementById('studentBigMonthly');
    const studentResultTag = document.getElementById('studentResultTag');
    const studentResultSub = document.getElementById('studentResultSub');

    const metricBaseMonthly = document.getElementById('metricBaseMonthly');
    const metricTotalInterestPaid = document.getElementById('metricTotalInterestPaid');
    const metricInterestSavedExtra = document.getElementById('metricInterestSavedExtra');
    const metricTimeSavedExtra = document.getElementById('metricTimeSavedExtra');

    const rowExtraMonthly = document.getElementById('rowExtraMonthly');
    const rowExtraHorizon = document.getElementById('rowExtraHorizon');
    const rowExtraInt = document.getElementById('rowExtraInt');
    const rowExtraTotal = document.getElementById('rowExtraTotal');

    const rowBaseMonthlyVal = document.getElementById('rowBaseMonthlyVal');
    const rowBaseHorizon = document.getElementById('rowBaseHorizon');
    const rowBaseInt = document.getElementById('rowBaseInt');
    const rowBaseTotal = document.getElementById('rowBaseTotal');

    const rowExtMonthly = document.getElementById('rowExtMonthly');
    const rowExtInt = document.getElementById('rowExtInt');
    const rowExtTotal = document.getElementById('rowExtTotal');

    const btnResetStudent = document.getElementById('btnResetStudent');
    const currPills = document.querySelectorAll('.studentCurrPill');
    const prefixSpans = document.querySelectorAll('.studentInputPrefix');

    // Currency Switcher
    currPills.forEach(pill => {
        pill.addEventListener('click', function() {
            currPills.forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            currSymbol = this.getAttribute('data-symbol');
            prefixSpans.forEach(span => {
                span.textContent = currSymbol;
            });
            calculateStudentLoan();
        });
    });

    function fmt(val) {
        return currSymbol + Math.round(val).toLocaleString();
    }

    function calculateStudentLoan() {
        const principal = Math.max(0, parseFloat(studentLoanBalance.value) || 0);
        const rate = Math.max(0, parseFloat(studentLoanRate.value) || 0) / 100;
        const termYears = parseInt(repayPlanTerm.value) || 10;
        const extra = Math.max(0, parseFloat(extraStudentPay.value) || 0);

        const totalMonths = termYears * 12;
        const monthlyRate = rate / 12;

        // Base Plan calculation
        let baseMonthly = 0;
        if (monthlyRate > 0) {
            baseMonthly = (principal * monthlyRate) / (1 - Math.pow(1 + monthlyRate, -totalMonths));
        } else {
            baseMonthly = principal / totalMonths;
        }

        const baseTotalPaid = baseMonthly * totalMonths;
        const baseTotalInterest = Math.max(0, baseTotalPaid - principal);

        // Simulation with Extra Payments
        let extraBal = principal;
        let extraMonths = 0;
        let extraTotalInterest = 0;
        let extraTotalPaid = 0;
        const combinedMonthly = baseMonthly + extra;

        while (extraBal > 0.01 && extraMonths < totalMonths * 2) {
            extraMonths++;
            const interest = extraBal * monthlyRate;
            extraTotalInterest += interest;

            let pay = combinedMonthly;
            if (pay > extraBal + interest) {
                pay = extraBal + interest;
            }
            extraTotalPaid += pay;
            extraBal = (extraBal + interest) - pay;
        }

        const interestSaved = Math.max(0, baseTotalInterest - extraTotalInterest);
        const monthsSaved = Math.max(0, totalMonths - extraMonths);

        // Extended 25-year comparison
        const extMonths = 25 * 12;
        let extMonthly = 0;
        if (monthlyRate > 0) {
            extMonthly = (principal * monthlyRate) / (1 - Math.pow(1 + monthlyRate, -extMonths));
        } else {
            extMonthly = principal / extMonths;
        }
        const extTotalPaid = extMonthly * extMonths;
        const extTotalInterest = Math.max(0, extTotalPaid - principal);

        // Update Big Card
        studentBigMonthly.textContent = fmt(baseMonthly);
        studentResultTag.textContent = `${termYears}-Year Repayment Schedule`;
        studentResultSub.textContent = `Monthly payment of ${fmt(baseMonthly)} across ${totalMonths} installments`;

        // Update Metrics
        metricBaseMonthly.textContent = fmt(baseMonthly);
        metricTotalInterestPaid.textContent = fmt(baseTotalInterest);
        metricInterestSavedExtra.textContent = extra > 0 ? fmt(interestSaved) : '$0';
        metricTimeSavedExtra.textContent = monthsSaved > 0 ? `${monthsSaved} Months (${(monthsSaved / 12).toFixed(1)} yrs)` : '0 Months';

        // Update Comparison Table
        rowExtraMonthly.textContent = fmt(combinedMonthly);
        rowExtraHorizon.textContent = `${(extraMonths / 12).toFixed(1)} Years (${extraMonths} mos)`;
        rowExtraInt.textContent = fmt(extraTotalInterest);
        rowExtraTotal.textContent = fmt(extraTotalPaid);

        rowBaseMonthlyVal.textContent = fmt(baseMonthly);
        rowBaseHorizon.textContent = `${termYears}.0 Years (${totalMonths} mos)`;
        rowBaseInt.textContent = fmt(baseTotalInterest);
        rowBaseTotal.textContent = fmt(baseTotalPaid);

        rowExtMonthly.textContent = fmt(extMonthly);
        rowExtInt.textContent = fmt(extTotalInterest);
        rowExtTotal.textContent = fmt(extTotalPaid);
    }

    const allInputs = [studentLoanBalance, studentLoanRate, repayPlanTerm, extraStudentPay, annualSalaryBorrower, gracePeriodMonths];
    allInputs.forEach(el => {
        el.addEventListener('input', calculateStudentLoan);
        el.addEventListener('change', calculateStudentLoan);
    });

    btnResetStudent.addEventListener('click', function() {
        studentLoanBalance.value = 38000;
        studentLoanRate.value = 5.5;
        repayPlanTerm.value = "10";
        extraStudentPay.value = 75;
        annualSalaryBorrower.value = 58000;
        gracePeriodMonths.value = 6;
        calculateStudentLoan();
    });

    calculateStudentLoan();
});
</script>
@endsection