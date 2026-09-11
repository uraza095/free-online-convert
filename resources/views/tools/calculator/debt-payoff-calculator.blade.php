@extends('layouts.app', ['title' => 'Debt Payoff Calculator - Avalanche vs Snowball Total Debt Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .debtCalcWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .debtCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .debtCalcBadge {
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
    .debtCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .debtCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 720px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .debtCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Strategy Selection */
    .debtStrategyBar {
        display: flex;
        justify-content: center;
        gap: 12px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .debtStrategyPill {
        flex: 1;
        min-width: 240px;
        padding: 12px 18px;
        border-radius: 12px;
        border: 1.5px solid #e2e8f0;
        background: #f8fafc;
        cursor: pointer;
        transition: all 0.2s ease;
        text-align: left;
    }
    .debtStrategyPill.active {
        border-color: #4f46e5;
        background: #eef2ff;
        box-shadow: 0 4px 14px rgba(79, 70, 229, 0.12);
    }
    .debtStrategyTitle {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 4px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .debtStrategyPill.active .debtStrategyTitle {
        color: #4f46e5;
    }
    .debtStrategySub {
        font-size: 12px;
        color: #64748b;
        line-height: 1.4;
    }

    /* Table Styles */
    .debtTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
        margin-bottom: 16px;
    }
    .debtTable th, .debtTable td {
        padding: 10px 12px;
        border-bottom: 1px solid #e2e8f0;
        vertical-align: middle;
    }
    .debtTable th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        text-align: left;
    }
    .debtRowInput {
        width: 100%;
        height: 38px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 0 10px;
        font-size: 14px;
        font-weight: 600;
        color: #0f172a;
        outline: none;
    }
    .debtRowInput:focus {
        border-color: #4f46e5;
    }
    .debtRowSelect {
        width: 100%;
        height: 38px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 0 8px;
        font-size: 13px;
        font-weight: 600;
        color: #0f172a;
        outline: none;
    }
    .btnDeleteDebt {
        background: #fee2e2;
        color: #dc2626;
        border: none;
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .btnDeleteDebt:hover {
        background: #fecaca;
    }

    .btnAddDebt {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #cbd5e1;
        padding: 8px 16px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .btnAddDebt:hover {
        background: #e2e8f0;
    }

    /* Budget bar */
    .budgetBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px;
        margin: 20px 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }
    .budgetBoxLabel {
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
    }
    .budgetBoxSub {
        font-size: 12px;
        color: #64748b;
    }
    .budgetBoxInputWrap {
        display: flex;
        align-items: center;
        position: relative;
    }
    .budgetBoxInput {
        width: 180px;
        height: 44px;
        border-radius: 10px;
        border: 1.5px solid #cbd5e1;
        padding: 0 12px 0 28px;
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
    }
    .budgetBoxInput:focus {
        border-color: #4f46e5;
    }
    .budgetBoxPrefix {
        position: absolute;
        left: 12px;
        font-weight: 700;
        color: #64748b;
    }

    /* Currency selector */
    .debtCurrBar {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .debtCurrPill {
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
    .debtCurrPill.active {
        background: #4f46e5;
        color: #ffffff;
        border-color: #4f46e5;
    }

    /* Results section */
    .debtResultBox {
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 24px;
        background: #eef2ff;
        border: 1px solid #c7d2fe;
        transition: all 0.2s ease;
    }
    .debtResultHeader {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        flex-wrap: wrap;
        gap: 10px;
    }
    .debtResultTag {
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 6px 14px;
        border-radius: 99px;
        background: #e0e7ff;
        color: #3730a3;
    }
    .debtResultBigVal {
        font-size: 38px;
        font-weight: 900;
        color: #0f172a;
        line-height: 1.1;
    }
    .debtResultSubText {
        font-size: 14px;
        color: #475569;
        margin-top: 4px;
    }

    /* Stat cards */
    .debtMetricsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .debtMetricCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .debtMetricLabel {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-bottom: 6px;
    }
    .debtMetricVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
    }

    .debtSummaryTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }
    .debtSummaryTable th, .debtSummaryTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
    }
    .debtSummaryTable th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        text-align: left;
    }
    .debtSummaryTable td.amount {
        text-align: right;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
    }

    .debtActionBtns {
        display: flex;
        gap: 12px;
        justify-content: center;
        margin-top: 20px;
    }
    .debtBtn {
        padding: 10px 22px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        border: none;
        transition: all 0.15s ease;
    }
    .debtBtnReset {
        background: #e2e8f0;
        color: #334155;
    }
    .debtBtnReset:hover {
        background: #cbd5e1;
    }

    /* Content & Guide sections */
    .debtContentCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 32px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
        color: #334155;
        line-height: 1.7;
    }
    .debtContentCard h2 {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        margin: 28px 0 12px 0;
    }
    .debtContentCard h2:first-child {
        margin-top: 0;
    }
    .debtContentCard h3 {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin: 20px 0 8px 0;
    }
    .debtContentCard p {
        margin-bottom: 16px;
        color: #475569;
    }
    .debtContentCard ul {
        margin-bottom: 16px;
        padding-left: 20px;
    }
    .debtContentCard li {
        margin-bottom: 8px;
    }
</style>

<div class="container py-4">
    <div class="debtCalcWrap">
        <!-- Header -->
        <div class="debtCalcHeader">
            <span class="debtCalcBadge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                Total Consumer Debt Payoff
            </span>
            <h1 class="debtCalcTitle">Debt Payoff Calculator</h1>
            <p class="debtCalcSub">
                Calculate your exact debt-free date across all loans, auto financing, student debt, and credit cards. Compare Debt Avalanche and Debt Snowball payoff strategies with extra monthly payments.
            </p>
        </div>

        <!-- Currency Selector -->
        <div class="debtCurrBar">
            <span style="font-size: 13px; font-weight: 700; color: #64748b;">Currency:</span>
            <button type="button" class="debtCurrPill active" data-symbol="$" data-code="USD">$ USD</button>
            <button type="button" class="debtCurrPill" data-symbol="€" data-code="EUR">€ EUR</button>
            <button type="button" class="debtCurrPill" data-symbol="£" data-code="GBP">£ GBP</button>
            <button type="button" class="debtCurrPill" data-symbol="₹" data-code="INR">₹ INR</button>
            <button type="button" class="debtCurrPill" data-symbol="C$" data-code="CAD">C$ CAD</button>
            <button type="button" class="debtCurrPill" data-symbol="A$" data-code="AUD">A$ AUD</button>
        </div>

        <!-- Main Calculator Card -->
        <div class="debtCalcCard">
            <!-- Strategy Selection Bar -->
            <div class="debtStrategyBar">
                <div class="debtStrategyPill active" id="pillAvalanche">
                    <div class="debtStrategyTitle">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                        Debt Avalanche (Highest Interest Rate First)
                    </div>
                    <div class="debtStrategySub">Attacks high-interest debt first to minimize total interest paid over time.</div>
                </div>
                <div class="debtStrategyPill" id="pillSnowball">
                    <div class="debtStrategyTitle">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m4.93 4.93 4.24 4.24"/><path d="m14.83 9.17 4.24-4.24"/><path d="m14.83 14.83 4.24 4.24"/><path d="m9.17 14.83-4.24 4.24"/></svg>
                        Debt Snowball (Lowest Balance First)
                    </div>
                    <div class="debtStrategySub">Clears small debts rapidly to build psychological momentum and free up cash flow.</div>
                </div>
            </div>

            <!-- Debts Table -->
            <div style="overflow-x: auto;">
                <table class="debtTable" id="debtTable">
                    <thead>
                        <tr>
                            <th style="min-width: 140px;">Debt Name / Type</th>
                            <th style="min-width: 120px;">Category</th>
                            <th style="min-width: 130px;">Remaining Balance (<span class="dCurrSym">$</span>)</th>
                            <th style="min-width: 100px;">Interest Rate (%)</th>
                            <th style="min-width: 130px;">Minimum Payment (<span class="dCurrSym">$</span>)</th>
                            <th style="width: 50px;">Action</th>
                        </tr>
                    </thead>
                    <tbody id="debtRowsContainer">
                        <!-- Populated dynamically -->
                    </tbody>
                </table>
            </div>

            <button type="button" class="btnAddDebt" id="btnAddDebtRow">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Add Another Debt or Loan
            </button>

            <!-- Monthly Debt Budget Box -->
            <div class="budgetBox">
                <div>
                    <div class="budgetBoxLabel">Total Monthly Debt Repayment Budget</div>
                    <div class="budgetBoxSub" id="debtMinNotice">Required minimums: $610/mo</div>
                </div>
                <div class="budgetBoxInputWrap">
                    <span class="budgetBoxPrefix dCurrSym">$</span>
                    <input type="number" id="monthlyDebtBudget" class="budgetBoxInput" value="950" min="50" step="50">
                </div>
            </div>

            <!-- Big Result Box -->
            <div id="debtResultBox" class="debtResultBox">
                <div class="debtResultHeader">
                    <div>
                        <span id="debtResultTag" class="debtResultTag">Debt-Free in 34 Months</span>
                        <div class="debtResultSubText" id="debtResultSub">Payoff date estimated for March 2029</div>
                    </div>
                    <div style="text-align: right;">
                        <div style="font-size: 13px; font-weight: 700; color: #64748b;">Total Interest on Debts</div>
                        <div id="debtBigInterest" class="debtResultBigVal">$4,180</div>
                    </div>
                </div>
            </div>

            <!-- Metric Cards -->
            <div class="debtMetricsGrid">
                <div class="debtMetricCard">
                    <div class="debtMetricLabel">Total Principal Balance</div>
                    <div id="metricTotalPrincipal" class="debtMetricVal">$27,500</div>
                </div>
                <div class="debtMetricCard">
                    <div class="debtMetricLabel">Monthly Extra Accelerated</div>
                    <div id="metricExtraPayment" class="debtMetricVal" style="color: #4f46e5;">+$340 / mo</div>
                </div>
                <div class="debtMetricCard">
                    <div class="debtMetricLabel">Total Cumulative Paid</div>
                    <div id="metricTotalAllPaid" class="debtMetricVal">$31,680</div>
                </div>
                <div class="debtMetricCard">
                    <div class="debtMetricLabel">Avalanche vs Snowball Advantage</div>
                    <div id="metricAvalancheAdvantage" class="debtMetricVal" style="color: #059669;">Saves $410</div>
                </div>
            </div>

            <!-- Priority Payoff Breakdown Table -->
            <div style="overflow-x: auto; margin-bottom: 20px;">
                <table class="debtSummaryTable">
                    <thead>
                        <tr>
                            <th>Payoff Order</th>
                            <th>Debt Name</th>
                            <th>Category</th>
                            <th class="amount">Balance</th>
                            <th class="amount">Interest Rate</th>
                            <th class="amount">Months to Pay Off</th>
                            <th class="amount">Total Interest</th>
                        </tr>
                    </thead>
                    <tbody id="debtOrderBody">
                        <!-- Populated dynamically -->
                    </tbody>
                </table>
            </div>

            <div class="debtActionBtns">
                <button type="button" id="btnResetAllDebts" class="debtBtn debtBtnReset">Reset Default Debts</button>
            </div>
        </div>

        <!-- Educational Guide and Content -->
        <div class="debtContentCard">
            <h2>Complete Guide to Paying Off Consumer Debt</h2>
            <p>
                Consumer debt encompasses credit cards, auto loans, personal loans, student loans, and medical bills. When carrying multiple debts simultaneously, simply making the minimum required payments extends your debt repayment by years or decades while maximizing the total interest collected by lenders.
            </p>

            <h3>How Extra Payments Accelerate Payoff: The Rollover Effect</h3>
            <p>
                The secret to both the Avalanche and Snowball methods is the <strong>payment rollover</strong> (or "debt snowball"). When you pay off your first debt, you do NOT reduce your total monthly debt budget. Instead, you take the entire minimum payment from the cleared debt and redirect it to your next target debt.
            </p>
            <p>
                As each successive loan is eradicated, your monthly attack payment grows larger and larger, rapidly accelerating the elimination of your final debts.
            </p>

            <h3>Which Strategy Should You Choose?</h3>
            <ul>
                <li><strong>Choose Debt Avalanche if:</strong> You are mathematically driven and want to pay the absolute least amount of money in lifetime interest charges.</li>
                <li><strong>Choose Debt Snowball if:</strong> You need psychological momentum, feel overwhelmed by the number of monthly bills, or want quick wins to reinforce discipline.</li>
            </ul>

            <h3>Managing High-Interest vs. Low-Interest Debt</h3>
            <p>
                Debts with interest rates above 7% to 8% (credit cards, high-rate personal loans) should generally be prioritized aggressively before investing extra money into the stock market. Lower fixed-rate debts like low-rate federal student loans or 3% auto loans can safely be paid down on their normal schedule while investing spare capital for higher long-term compounding returns.
            </p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let currSymbol = '$';
    let debtStrategy = 'avalanche'; // 'avalanche' or 'snowball'

    const pillAvalanche = document.getElementById('pillAvalanche');
    const pillSnowball = document.getElementById('pillSnowball');

    const debtRowsContainer = document.getElementById('debtRowsContainer');
    const btnAddDebtRow = document.getElementById('btnAddDebtRow');
    const monthlyDebtBudget = document.getElementById('monthlyDebtBudget');
    const debtMinNotice = document.getElementById('debtMinNotice');

    const debtResultTag = document.getElementById('debtResultTag');
    const debtResultSub = document.getElementById('debtResultSub');
    const debtBigInterest = document.getElementById('debtBigInterest');

    const metricTotalPrincipal = document.getElementById('metricTotalPrincipal');
    const metricExtraPayment = document.getElementById('metricExtraPayment');
    const metricTotalAllPaid = document.getElementById('metricTotalAllPaid');
    const metricAvalancheAdvantage = document.getElementById('metricAvalancheAdvantage');
    const debtOrderBody = document.getElementById('debtOrderBody');

    const btnResetAllDebts = document.getElementById('btnResetAllDebts');
    const currPills = document.querySelectorAll('.debtCurrPill');
    const dCurrSymSpans = document.querySelectorAll('.dCurrSym');

    // Default mixed debts set
    const defaultDebts = [
        { name: 'Credit Card (High APR)', type: 'Credit Card', balance: 5500, rate: 24.9, min: 140 },
        { name: 'Personal Loan', type: 'Personal Loan', balance: 4000, rate: 11.5, min: 120 },
        { name: 'Auto Loan', type: 'Auto Loan', balance: 12000, rate: 6.5, min: 250 },
        { name: 'Medical Debt', type: 'Medical', balance: 1800, rate: 0.0, min: 50 },
        { name: 'Student Loan', type: 'Student Loan', balance: 4200, rate: 5.2, min: 50 }
    ];

    // Currency Switcher
    currPills.forEach(pill => {
        pill.addEventListener('click', function() {
            currPills.forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            currSymbol = this.getAttribute('data-symbol');
            dCurrSymSpans.forEach(span => {
                span.textContent = currSymbol;
            });
            calculateTotalDebt();
        });
    });

    pillAvalanche.addEventListener('click', function () {
        pillAvalanche.classList.add('active');
        pillSnowball.classList.remove('active');
        debtStrategy = 'avalanche';
        calculateTotalDebt();
    });

    pillSnowball.addEventListener('click', function () {
        pillSnowball.classList.add('active');
        pillAvalanche.classList.remove('active');
        debtStrategy = 'snowball';
        calculateTotalDebt();
    });

    function fmt(val) {
        return currSymbol + Math.round(val).toLocaleString();
    }

    function renderDebtRows(debts) {
        debtRowsContainer.innerHTML = '';
        debts.forEach((d, idx) => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><input type="text" class="debtRowInput dName" value="${d.name}"></td>
                <td>
                    <select class="debtRowSelect dType">
                        <option value="Credit Card" ${d.type === 'Credit Card' ? 'selected' : ''}>Credit Card</option>
                        <option value="Auto Loan" ${d.type === 'Auto Loan' ? 'selected' : ''}>Auto Loan</option>
                        <option value="Personal Loan" ${d.type === 'Personal Loan' ? 'selected' : ''}>Personal Loan</option>
                        <option value="Student Loan" ${d.type === 'Student Loan' ? 'selected' : ''}>Student Loan</option>
                        <option value="Medical" ${d.type === 'Medical' ? 'selected' : ''}>Medical / Other</option>
                    </select>
                </td>
                <td><input type="number" class="debtRowInput dBalance" value="${d.balance}" min="10" step="50"></td>
                <td><input type="number" class="debtRowInput dRate" value="${d.rate}" min="0" max="60" step="0.1"></td>
                <td><input type="number" class="debtRowInput dMin" value="${d.min}" min="5" step="5"></td>
                <td style="text-align: center;"><button type="button" class="btnDeleteDebt" data-idx="${idx}">✕</button></td>
            `;
            debtRowsContainer.appendChild(tr);
        });

        attachDebtRowListeners();
    }

    function attachDebtRowListeners() {
        const inputs = debtRowsContainer.querySelectorAll('input, select');
        inputs.forEach(inp => {
            inp.addEventListener('input', calculateTotalDebt);
            inp.addEventListener('change', calculateTotalDebt);
        });

        const delBtns = debtRowsContainer.querySelectorAll('.btnDeleteDebt');
        delBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                const rows = debtRowsContainer.querySelectorAll('tr');
                if (rows.length <= 1) {
                    alert('You must keep at least one debt item in the list.');
                    return;
                }
                this.closest('tr').remove();
                calculateTotalDebt();
            });
        });
    }

    btnAddDebtRow.addEventListener('click', function () {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><input type="text" class="debtRowInput dName" value="New Debt ${debtRowsContainer.children.length + 1}"></td>
            <td>
                <select class="debtRowSelect dType">
                    <option value="Credit Card">Credit Card</option>
                    <option value="Auto Loan">Auto Loan</option>
                    <option value="Personal Loan" selected>Personal Loan</option>
                    <option value="Student Loan">Student Loan</option>
                    <option value="Medical">Medical / Other</option>
                </select>
            </td>
            <td><input type="number" class="debtRowInput dBalance" value="3000" min="10" step="50"></td>
            <td><input type="number" class="debtRowInput dRate" value="10.0" min="0" max="60" step="0.1"></td>
            <td><input type="number" class="debtRowInput dMin" value="75" min="5" step="5"></td>
            <td style="text-align: center;"><button type="button" class="btnDeleteDebt">✕</button></td>
        `;
        debtRowsContainer.appendChild(tr);
        attachDebtRowListeners();
        calculateTotalDebt();
    });

    function getDebtsFromTable() {
        const rows = debtRowsContainer.querySelectorAll('tr');
        const debts = [];
        rows.forEach(r => {
            const name = r.querySelector('.dName').value || 'Unnamed Debt';
            const type = r.querySelector('.dType').value || 'Other';
            const balance = Math.max(0, parseFloat(r.querySelector('.dBalance').value) || 0);
            const rate = Math.max(0, parseFloat(r.querySelector('.dRate').value) || 0) / 100;
            const min = Math.max(0, parseFloat(r.querySelector('.dMin').value) || 0);
            debts.push({ name, type, balance, rate, min, initialBalance: balance });
        });
        return debts;
    }

    function simulateDebtPayoff(debtsInput, strategy, totalBudget) {
        let debts = debtsInput.map(d => ({
            name: d.name,
            type: d.type,
            balance: d.balance,
            rate: d.rate,
            min: d.min,
            monthlyRate: d.rate / 12,
            interestPaid: 0,
            monthsToClear: 0,
            isCleared: false
        }));

        let totalInterest = 0;
        let months = 0;
        const maxMonths = 360;

        while (months < maxMonths) {
            const active = debts.filter(d => d.balance > 0.01);
            if (active.length === 0) break;
            months++;

            // Monthly interest
            active.forEach(d => {
                const interest = d.balance * d.monthlyRate;
                d.interestPaid += interest;
                totalInterest += interest;
                d.balance += interest;
            });

            // Minimum payments
            let budgetLeft = totalBudget;
            active.forEach(d => {
                let pay = Math.min(d.min, d.balance);
                d.balance -= pay;
                budgetLeft -= pay;
                if (d.balance <= 0.01) {
                    d.balance = 0;
                    d.isCleared = true;
                    if (d.monthsToClear === 0) d.monthsToClear = months;
                }
            });

            // Extra payment allocated by strategy
            let remainingActive = debts.filter(d => d.balance > 0.01);
            if (strategy === 'avalanche') {
                remainingActive.sort((a, b) => b.rate - a.rate);
            } else {
                remainingActive.sort((a, b) => a.balance - b.balance);
            }

            for (let i = 0; i < remainingActive.length; i++) {
                if (budgetLeft <= 0) break;
                const target = remainingActive[i];
                const extra = Math.min(budgetLeft, target.balance);
                target.balance -= extra;
                budgetLeft -= extra;
                if (target.balance <= 0.01) {
                    target.balance = 0;
                    target.isCleared = true;
                    if (target.monthsToClear === 0) target.monthsToClear = months;
                }
            }
        }

        debts.forEach(d => {
            if (d.monthsToClear === 0 && d.balance <= 0.01) d.monthsToClear = months;
        });

        return { months, totalInterest, debts };
    }

    function calculateTotalDebt() {
        const debts = getDebtsFromTable();
        const totalPrincipal = debts.reduce((sum, d) => sum + d.balance, 0);
        const totalMin = debts.reduce((sum, d) => sum + d.min, 0);

        debtMinNotice.textContent = `Required minimums across all debts: ${fmt(totalMin)}/mo`;

        let budget = Math.max(totalMin, parseFloat(monthlyDebtBudget.value) || totalMin);
        if (parseFloat(monthlyDebtBudget.value) < totalMin) {
            monthlyDebtBudget.value = totalMin;
            budget = totalMin;
        }

        const extraMonthly = Math.max(0, budget - totalMin);

        const avResult = simulateDebtPayoff(debts, 'avalanche', budget);
        const snResult = simulateDebtPayoff(debts, 'snowball', budget);

        const activeResult = (debtStrategy === 'avalanche') ? avResult : snResult;
        const interestDiff = Math.abs(snResult.totalInterest - avResult.totalInterest);

        // Date projection
        const now = new Date();
        now.setMonth(now.getMonth() + activeResult.months);
        const debtFreeDateStr = now.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });

        const yearsStr = (activeResult.months / 12).toFixed(1);
        debtResultTag.textContent = `Debt-Free in ${activeResult.months} Months (${yearsStr} yrs)`;
        debtResultSub.textContent = `Projected debt-free by ${debtFreeDateStr} using ${debtStrategy === 'avalanche' ? 'Debt Avalanche' : 'Debt Snowball'}`;
        debtBigInterest.textContent = fmt(activeResult.totalInterest);

        metricTotalPrincipal.textContent = fmt(totalPrincipal);
        metricExtraPayment.textContent = `+${fmt(extraMonthly)} / mo`;
        metricTotalAllPaid.textContent = fmt(totalPrincipal + activeResult.totalInterest);

        if (debtStrategy === 'avalanche') {
            metricAvalancheAdvantage.textContent = `Saves ${fmt(interestDiff)} vs Snowball`;
            metricAvalancheAdvantage.style.color = '#059669';
        } else {
            metricAvalancheAdvantage.textContent = `Costs ${fmt(interestDiff)} more than Avalanche`;
            metricAvalancheAdvantage.style.color = '#d97706';
        }

        // Render Priority Schedule
        let displayDebts = [...activeResult.debts];
        displayDebts.sort((a, b) => a.monthsToClear - b.monthsToClear);

        let tableHtml = '';
        displayDebts.forEach((d, idx) => {
            tableHtml += `
                <tr>
                    <td><strong>#${idx + 1} Cleared</strong></td>
                    <td>${d.name}</td>
                    <td><span style="font-size: 12px; background: #f1f5f9; padding: 3px 8px; border-radius: 6px; font-weight: 600;">${d.type}</span></td>
                    <td class="amount">${fmt(d.balance + d.interestPaid > 0 ? d.balance : 0)}</td>
                    <td class="amount">${(d.rate * 100).toFixed(1)}%</td>
                    <td class="amount" style="color: #4f46e5; font-weight: 700;">${d.monthsToClear} mos</td>
                    <td class="amount">${fmt(d.interestPaid)}</td>
                </tr>
            `;
        });
        debtOrderBody.innerHTML = tableHtml;
    }

    monthlyDebtBudget.addEventListener('input', calculateTotalDebt);

    btnResetAllDebts.addEventListener('click', function() {
        renderDebtRows(defaultDebts);
        monthlyDebtBudget.value = 950;
        calculateTotalDebt();
    });

    renderDebtRows(defaultDebts);
    calculateTotalDebt();
});
</script>
@endsection