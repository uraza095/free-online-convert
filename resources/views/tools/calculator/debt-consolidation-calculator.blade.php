@extends('layouts.app', ['title' => 'Debt Consolidation Calculator - Loan Refinancing & Interest Savings', 'platforms' => $platforms])

@section('content')
<style>
    .consolCalcWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .consolCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .consolCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.15) 0%, rgba(5, 150, 105, 0.15) 100%);
        color: #059669;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .consolCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .consolCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 720px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .consolCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Debts Table */
    .debtsTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
        margin-bottom: 16px;
    }
    .debtsTable th, .debtsTable td {
        padding: 10px 12px;
        border-bottom: 1px solid #e2e8f0;
        vertical-align: middle;
    }
    .debtsTable th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        text-align: left;
    }
    .debtInput {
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
    .debtInput:focus {
        border-color: #059669;
    }
    .btnDeleteRow {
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
    .btnDeleteRow:hover {
        background: #fecaca;
    }

    .btnAddRow {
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
    .btnAddRow:hover {
        background: #e2e8f0;
    }

    /* Consolidation Loan Terms Box */
    .consolLoanBox {
        background: #f0fdf4;
        border: 1.5px solid #bbf7d0;
        border-radius: 16px;
        padding: 22px;
        margin: 24px 0;
    }
    .consolLoanTitle {
        font-size: 16px;
        font-weight: 800;
        color: #065f46;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .consolLoanGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
    }
    .consolField {
        margin-bottom: 0;
    }
    .consolLabel {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 6px;
    }
    .consolInputWrap {
        position: relative;
        display: flex;
        align-items: center;
    }
    .consolInput {
        width: 100%;
        height: 42px;
        border-radius: 10px;
        border: 1.5px solid #cbd5e1;
        background: #ffffff;
        padding: 0 12px;
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
    }
    .consolInput.hasSuffix {
        padding-right: 36px;
    }
    .consolInput:focus {
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.15);
    }
    .consolSuffix {
        position: absolute;
        right: 12px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }

    /* Currency selector */
    .consolCurrBar {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .consolCurrPill {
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
    .consolCurrPill.active {
        background: #059669;
        color: #ffffff;
        border-color: #059669;
    }

    /* Results section */
    .consolResultBox {
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 24px;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        transition: all 0.2s ease;
    }
    .consolResultHeader {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        flex-wrap: wrap;
        gap: 10px;
    }
    .consolResultTag {
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 6px 14px;
        border-radius: 99px;
        background: #d1fae5;
        color: #047857;
    }
    .consolResultBigVal {
        font-size: 38px;
        font-weight: 900;
        color: #0f172a;
        line-height: 1.1;
    }
    .consolResultSubText {
        font-size: 14px;
        color: #475569;
        margin-top: 4px;
    }

    /* Stat cards */
    .consolMetricsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .consolMetricCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .consolMetricLabel {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-bottom: 6px;
    }
    .consolMetricVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
    }

    .consolTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }
    .consolTable th, .consolTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
    }
    .consolTable th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        text-align: left;
    }
    .consolTable td.amount {
        text-align: right;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
    }

    .consolActionBtns {
        display: flex;
        gap: 12px;
        justify-content: center;
        margin-top: 20px;
    }
    .consolBtn {
        padding: 10px 22px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        border: none;
        transition: all 0.15s ease;
    }
    .consolBtnReset {
        background: #e2e8f0;
        color: #334155;
    }
    .consolBtnReset:hover {
        background: #cbd5e1;
    }

    /* Content & Guide sections */
    .consolContentCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 32px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
        color: #334155;
        line-height: 1.7;
    }
    .consolContentCard h2 {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        margin: 28px 0 12px 0;
    }
    .consolContentCard h2:first-child {
        margin-top: 0;
    }
    .consolContentCard h3 {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin: 20px 0 8px 0;
    }
    .consolContentCard p {
        margin-bottom: 16px;
        color: #475569;
    }
    .consolContentCard ul {
        margin-bottom: 16px;
        padding-left: 20px;
    }
    .consolContentCard li {
        margin-bottom: 8px;
    }
</style>

<div class="container py-4">
    <div class="consolCalcWrap">
        <!-- Header -->
        <div class="consolCalcHeader">
            <span class="consolCalcBadge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                Loan Refinancing & Consolidation
            </span>
            <h1 class="consolCalcTitle">Debt Consolidation Calculator</h1>
            <p class="consolCalcSub">
                Compare your current scattered debts against a single new consolidation loan. See how much money you can save in monthly payments and lifetime interest.
            </p>
        </div>

        <!-- Currency Selector -->
        <div class="consolCurrBar">
            <span style="font-size: 13px; font-weight: 700; color: #64748b;">Currency:</span>
            <button type="button" class="consolCurrPill active" data-symbol="$" data-code="USD">$ USD</button>
            <button type="button" class="consolCurrPill" data-symbol="€" data-code="EUR">€ EUR</button>
            <button type="button" class="consolCurrPill" data-symbol="£" data-code="GBP">£ GBP</button>
            <button type="button" class="consolCurrPill" data-symbol="₹" data-code="INR">₹ INR</button>
            <button type="button" class="consolCurrPill" data-symbol="C$" data-code="CAD">C$ CAD</button>
            <button type="button" class="consolCurrPill" data-symbol="A$" data-code="AUD">A$ AUD</button>
        </div>

        <!-- Main Calculator Card -->
        <div class="consolCalcCard">
            <!-- Current Debts Table -->
            <div style="font-size: 16px; font-weight: 800; color: #0f172a; margin-bottom: 12px;">
                1. Your Current Debts & Loans
            </div>

            <div style="overflow-x: auto;">
                <table class="debtsTable" id="debtsTable">
                    <thead>
                        <tr>
                            <th style="min-width: 140px;">Debt Name / Creditor</th>
                            <th style="min-width: 130px;">Balance (<span class="cCurrSym">$</span>)</th>
                            <th style="min-width: 100px;">Interest Rate (%)</th>
                            <th style="min-width: 130px;">Current Payment (<span class="cCurrSym">$</span>)</th>
                            <th style="width: 50px;">Action</th>
                        </tr>
                    </thead>
                    <tbody id="consolRowsContainer">
                        <!-- Populated dynamically -->
                    </tbody>
                </table>
            </div>

            <button type="button" class="btnAddRow" id="btnAddConsolRow">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Add Another Debt / Card
            </button>

            <!-- New Consolidation Loan Terms Box -->
            <div class="consolLoanBox">
                <div class="consolLoanTitle">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                    2. New Consolidation Loan Terms
                </div>
                <div class="consolLoanGrid">
                    <div class="consolField">
                        <label class="consolLabel" for="newLoanRate">New Loan Interest Rate</label>
                        <div class="consolInputWrap">
                            <input type="number" id="newLoanRate" class="consolInput hasSuffix" value="9.5" min="1" max="40" step="0.1">
                            <span class="consolSuffix">%</span>
                        </div>
                    </div>
                    <div class="consolField">
                        <label class="consolLabel" for="newLoanTerm">Loan Term</label>
                        <div class="consolInputWrap">
                            <input type="number" id="newLoanTerm" class="consolInput hasSuffix" value="36" min="6" max="120" step="6">
                            <span class="consolSuffix">months</span>
                        </div>
                    </div>
                    <div class="consolField">
                        <label class="consolLabel" for="newLoanOrigFee">Origination Fee (Optional)</label>
                        <div class="consolInputWrap">
                            <input type="number" id="newLoanOrigFee" class="consolInput hasSuffix" value="2.0" min="0" max="10" step="0.5">
                            <span class="consolSuffix">%</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Big Result Box -->
            <div id="consolResultBox" class="consolResultBox">
                <div class="consolResultHeader">
                    <div>
                        <span id="consolResultTag" class="consolResultTag">Consolidation Highly Recommended</span>
                        <div class="consolResultSubText" id="consolResultSub">Saves money on monthly payments and total interest</div>
                    </div>
                    <div style="text-align: right;">
                        <div style="font-size: 13px; font-weight: 700; color: #64748b;">Total Estimated Savings</div>
                        <div id="consolBigSavings" class="consolResultBigVal" style="color: #059669;">$4,350</div>
                    </div>
                </div>
            </div>

            <!-- Metric Cards -->
            <div class="consolMetricsGrid">
                <div class="consolMetricCard">
                    <div class="consolMetricLabel">Total Debt Consolidated</div>
                    <div id="metricConsolTotalDebt" class="consolMetricVal">$18,500</div>
                </div>
                <div class="consolMetricCard">
                    <div class="consolMetricLabel">New Single Monthly Payment</div>
                    <div id="metricNewPayment" class="consolMetricVal" style="color: #059669;">$605 / mo</div>
                </div>
                <div class="consolMetricCard">
                    <div class="consolMetricLabel">Monthly Payment Reduction</div>
                    <div id="metricMonthlyReduction" class="consolMetricVal" style="color: #0284c7;">-$165 / mo</div>
                </div>
                <div class="consolMetricCard">
                    <div class="consolMetricLabel">Average Rate Reduction</div>
                    <div id="metricRateReduction" class="consolMetricVal">21.8% → 9.5%</div>
                </div>
            </div>

            <!-- Comparison Table: Current Debts vs New Consolidation Loan -->
            <div style="overflow-x: auto; margin-bottom: 20px;">
                <table class="consolTable">
                    <thead>
                        <tr>
                            <th>Comparison Category</th>
                            <th class="amount">Current Debts Combined</th>
                            <th class="amount">New Consolidation Loan</th>
                            <th class="amount">Net Difference / Savings</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Total Outstanding Balance</td>
                            <td class="amount" id="rowCurrentBalance">$18,500</td>
                            <td class="amount" id="rowNewBalance">$18,870 (incl fee)</td>
                            <td class="amount" id="rowDiffBalance" style="color: #64748b;">+$370 fee</td>
                        </tr>
                        <tr>
                            <td>Average Interest Rate</td>
                            <td class="amount" id="rowCurrentRate">21.8%</td>
                            <td class="amount" id="rowNewRate" style="color: #059669;">9.5%</td>
                            <td class="amount" id="rowDiffRate" style="color: #059669;">-12.3% lower</td>
                        </tr>
                        <tr style="font-weight: 700;">
                            <td>Monthly Payment</td>
                            <td class="amount" id="rowCurrentMonthly">$770 / mo</td>
                            <td class="amount" id="rowNewMonthly" style="color: #059669;">$605 / mo</td>
                            <td class="amount" id="rowDiffMonthly" style="color: #059669;">Save $165 / mo</td>
                        </tr>
                        <tr>
                            <td>Total Lifetime Interest Paid</td>
                            <td class="amount" id="rowCurrentInterest" style="color: #dc2626;">$7,220</td>
                            <td class="amount" id="rowNewInterest" style="color: #059669;">$2,870</td>
                            <td class="amount" id="rowDiffInterest" style="color: #059669;">Save $4,350</td>
                        </tr>
                        <tr style="background: #ecfdf5; font-weight: 800; font-size: 15px;">
                            <td>Total Cost to Repay (Principal + Interest + Fees)</td>
                            <td class="amount" id="rowCurrentTotal">$25,720</td>
                            <td class="amount" id="rowNewTotal" style="color: #047857;">$21,740</td>
                            <td class="amount" id="rowDiffTotal" style="color: #047857;">Save $3,980 Net</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="consolActionBtns">
                <button type="button" id="btnResetConsol" class="consolBtn consolBtnReset">Reset Default Debts</button>
            </div>
        </div>

        <!-- Educational Guide and Content -->
        <div class="consolContentCard">
            <h2>How Debt Consolidation Works</h2>
            <p>
                Debt consolidation combines multiple high-interest unsecured debts—such as credit cards, retail store cards, high-APR personal loans, and medical balances—into a single new loan with one monthly payment, typically at a significantly lower interest rate.
            </p>

            <h3>Key Benefits of Consolidating Your Debt</h3>
            <ul>
                <li><strong>Lower Interest Rate:</strong> If you have good to excellent credit, personal consolidation loans frequently offer rates between 8% and 14%, compared to credit card APRs averaging 22% to 28%.</li>
                <li><strong>One Fixed Monthly Payment:</strong> Replaces multiple confusing due dates, statements, and minimums with a single predictable payment.</li>
                <li><strong>Fixed Payoff Date:</strong> Unlike credit cards with open-ended minimum payment traps, a consolidation loan has a strict maturity date (e.g., 36 or 60 months) ensuring you reach zero debt.</li>
                <li><strong>Credit Score Boost:</strong> Paying off revolving credit cards with an installment loan dramatically slashes your credit utilization ratio, often increasing your FICO score within 30 to 60 days.</li>
            </ul>

            <h3>When Debt Consolidation Makes Sense (and When It Doesn't)</h3>
            <ul>
                <li><strong>Good Idea:</strong> You qualify for an interest rate at least 4% to 8% lower than your current weighted average APR, and you have disciplined spending habits.</li>
                <li><strong>Caution:</strong> If you continue charging new purchases on cleared credit cards while paying off the consolidation loan, you risk doubling your debt burden.</li>
                <li><strong>Watch for Fees:</strong> Account for upfront loan origination fees (typically 1% to 6%) to ensure total interest savings easily exceed upfront costs.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let currSymbol = '$';

    const consolRowsContainer = document.getElementById('consolRowsContainer');
    const btnAddConsolRow = document.getElementById('btnAddConsolRow');
    const newLoanRate = document.getElementById('newLoanRate');
    const newLoanTerm = document.getElementById('newLoanTerm');
    const newLoanOrigFee = document.getElementById('newLoanOrigFee');

    const consolResultBox = document.getElementById('consolResultBox');
    const consolResultTag = document.getElementById('consolResultTag');
    const consolResultSubText = document.getElementById('consolResultSubText');
    const consolBigSavings = document.getElementById('consolBigSavings');

    const metricConsolTotalDebt = document.getElementById('metricConsolTotalDebt');
    const metricNewPayment = document.getElementById('metricNewPayment');
    const metricMonthlyReduction = document.getElementById('metricMonthlyReduction');
    const metricRateReduction = document.getElementById('metricRateReduction');

    const rowCurrentBalance = document.getElementById('rowCurrentBalance');
    const rowNewBalance = document.getElementById('rowNewBalance');
    const rowDiffBalance = document.getElementById('rowDiffBalance');
    const rowCurrentRate = document.getElementById('rowCurrentRate');
    const rowNewRate = document.getElementById('rowNewRate');
    const rowDiffRate = document.getElementById('rowDiffRate');
    const rowCurrentMonthly = document.getElementById('rowCurrentMonthly');
    const rowNewMonthly = document.getElementById('rowNewMonthly');
    const rowDiffMonthly = document.getElementById('rowDiffMonthly');
    const rowCurrentInterest = document.getElementById('rowCurrentInterest');
    const rowNewInterest = document.getElementById('rowNewInterest');
    const rowDiffInterest = document.getElementById('rowDiffInterest');
    const rowCurrentTotal = document.getElementById('rowCurrentTotal');
    const rowNewTotal = document.getElementById('rowNewTotal');
    const rowDiffTotal = document.getElementById('rowDiffTotal');

    const btnResetConsol = document.getElementById('btnResetConsol');
    const currPills = document.querySelectorAll('.consolCurrPill');
    const cCurrSymSpans = document.querySelectorAll('.cCurrSym');

    // Default card and loan mix
    const defaultConsolDebts = [
        { name: 'Credit Card A', balance: 6500, rate: 26.5, payment: 230 },
        { name: 'Credit Card B', balance: 4000, rate: 22.9, payment: 140 },
        { name: 'High-APR Personal Loan', balance: 8000, rate: 16.5, payment: 400 }
    ];

    // Currency Switcher
    currPills.forEach(pill => {
        pill.addEventListener('click', function() {
            currPills.forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            currSymbol = this.getAttribute('data-symbol');
            cCurrSymSpans.forEach(span => {
                span.textContent = currSymbol;
            });
            calculateConsolidation();
        });
    });

    function fmt(val) {
        return currSymbol + Math.round(val).toLocaleString();
    }

    function renderRows(debts) {
        consolRowsContainer.innerHTML = '';
        debts.forEach((d, idx) => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><input type="text" class="debtInput cName" value="${d.name}"></td>
                <td><input type="number" class="debtInput cBalance" value="${d.balance}" min="10" step="50"></td>
                <td><input type="number" class="debtInput cRate" value="${d.rate}" min="0" max="60" step="0.1"></td>
                <td><input type="number" class="debtInput cPayment" value="${d.payment}" min="5" step="5"></td>
                <td style="text-align: center;"><button type="button" class="btnDeleteRow" data-idx="${idx}">✕</button></td>
            `;
            consolRowsContainer.appendChild(tr);
        });

        attachListeners();
    }

    function attachListeners() {
        const inputs = consolRowsContainer.querySelectorAll('input');
        inputs.forEach(inp => {
            inp.addEventListener('input', calculateConsolidation);
        });

        const delBtns = consolRowsContainer.querySelectorAll('.btnDeleteRow');
        delBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                const rows = consolRowsContainer.querySelectorAll('tr');
                if (rows.length <= 1) {
                    alert('You must keep at least one debt item.');
                    return;
                }
                this.closest('tr').remove();
                calculateConsolidation();
            });
        });
    }

    btnAddConsolRow.addEventListener('click', function () {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><input type="text" class="debtInput cName" value="Credit Card ${consolRowsContainer.children.length + 1}"></td>
            <td><input type="number" class="debtInput cBalance" value="3000" min="10" step="50"></td>
            <td><input type="number" class="debtInput cRate" value="22.0" min="0" max="60" step="0.1"></td>
            <td><input type="number" class="debtInput cPayment" value="100" min="5" step="5"></td>
            <td style="text-align: center;"><button type="button" class="btnDeleteRow">✕</button></td>
        `;
        consolRowsContainer.appendChild(tr);
        attachListeners();
        calculateConsolidation();
    });

    function getDebts() {
        const rows = consolRowsContainer.querySelectorAll('tr');
        const debts = [];
        rows.forEach(r => {
            const name = r.querySelector('.cName').value || 'Unnamed';
            const balance = Math.max(0, parseFloat(r.querySelector('.cBalance').value) || 0);
            const rate = Math.max(0, parseFloat(r.querySelector('.cRate').value) || 0) / 100;
            const payment = Math.max(0, parseFloat(r.querySelector('.cPayment').value) || 0);
            debts.push({ name, balance, rate, payment });
        });
        return debts;
    }

    function calculateConsolidation() {
        const debts = getDebts();
        const totalBalance = debts.reduce((sum, d) => sum + d.balance, 0);
        const totalCurrentPayment = debts.reduce((sum, d) => sum + d.payment, 0);

        // Calculate weighted average interest rate
        let weightedRateSum = 0;
        debts.forEach(d => {
            weightedRateSum += d.balance * d.rate;
        });
        const currentAvgRate = totalBalance > 0 ? (weightedRateSum / totalBalance) : 0;

        // Current payoff projection: estimate total interest paid on current debts
        // Simulate each debt individually
        let currentTotalInterest = 0;
        debts.forEach(d => {
            let b = d.balance;
            const mRate = d.rate / 12;
            let mCount = 0;
            while (b > 0.01 && mCount < 360) {
                mCount++;
                const int = b * mRate;
                currentTotalInterest += int;
                let pay = d.payment;
                if (pay <= int) {
                    // Payment too small, assume amortization over 60 mos
                    pay = int + (b / 60);
                }
                b = (b + int) - pay;
            }
        });

        // New Consolidation Loan terms
        const newRate = Math.max(0, parseFloat(newLoanRate.value) || 0) / 100;
        const newMonths = Math.max(1, parseInt(newLoanTerm.value) || 36);
        const origFeePct = Math.max(0, parseFloat(newLoanOrigFee.value) || 0) / 100;

        const origFeeAmount = totalBalance * origFeePct;
        const newPrincipal = totalBalance + origFeeAmount;

        const newMonthlyRate = newRate / 12;
        let newMonthlyPayment = 0;
        if (newMonthlyRate > 0) {
            newMonthlyPayment = (newPrincipal * newMonthlyRate) / (1 - Math.pow(1 + newMonthlyRate, -newMonths));
        } else {
            newMonthlyPayment = newPrincipal / newMonths;
        }

        const newTotalPaid = newMonthlyPayment * newMonths;
        const newTotalInterest = Math.max(0, newTotalPaid - newPrincipal);

        // Savings
        const currentTotalCost = totalBalance + currentTotalInterest;
        const netTotalSavings = currentTotalCost - newTotalPaid;
        const monthlySavings = totalCurrentPayment - newMonthlyPayment;

        // Update Big Card
        if (netTotalSavings > 0) {
            consolResultBox.style.background = '#ecfdf5';
            consolResultBox.style.borderColor = '#a7f3d0';
            consolResultTag.style.background = '#d1fae5';
            consolResultTag.style.color = '#047857';
            consolResultTag.textContent = 'CONSOLIDATION RECOMMENDED';
            consolResultSubText.textContent = `Lower APR saves an estimated ${fmt(netTotalSavings)} overall.`;
            consolBigSavings.textContent = fmt(netTotalSavings);
            consolBigSavings.style.color = '#059669';
        } else {
            consolResultBox.style.background = '#fef2f2';
            consolResultBox.style.borderColor = '#fecaca';
            consolResultTag.style.background = '#fee2e2';
            consolResultTag.style.color = '#b91c1c';
            consolResultTag.textContent = 'CONSOLIDATION NOT BENEFICIAL';
            consolResultSubText.textContent = `New loan rate or term costs ${fmt(Math.abs(netTotalSavings))} more than current debts.`;
            consolBigSavings.textContent = '-' + fmt(Math.abs(netTotalSavings));
            consolBigSavings.style.color = '#dc2626';
        }

        // Metrics
        metricConsolTotalDebt.textContent = fmt(totalBalance);
        metricNewPayment.textContent = fmt(newMonthlyPayment) + ' / mo';
        metricMonthlyReduction.textContent = (monthlySavings >= 0 ? '-' : '+') + fmt(Math.abs(monthlySavings)) + ' / mo';
        metricRateReduction.textContent = `${(currentAvgRate * 100).toFixed(1)}% → ${(newRate * 100).toFixed(1)}%`;

        // Comparison Table
        rowCurrentBalance.textContent = fmt(totalBalance);
        rowNewBalance.textContent = fmt(newPrincipal) + (origFeeAmount > 0 ? ` (+${fmt(origFeeAmount)} fee)` : '');
        rowDiffBalance.textContent = origFeeAmount > 0 ? `+${fmt(origFeeAmount)} fee` : '$0';

        rowCurrentRate.textContent = (currentAvgRate * 100).toFixed(1) + '%';
        rowNewRate.textContent = (newRate * 100).toFixed(1) + '%';
        const rateDiff = (newRate - currentAvgRate) * 100;
        rowDiffRate.textContent = `${rateDiff < 0 ? '' : '+'}${rateDiff.toFixed(1)}%`;

        rowCurrentMonthly.textContent = fmt(totalCurrentPayment) + ' / mo';
        rowNewMonthly.textContent = fmt(newMonthlyPayment) + ' / mo';
        rowDiffMonthly.textContent = (monthlySavings >= 0 ? 'Save ' : 'Costs +') + fmt(Math.abs(monthlySavings)) + ' / mo';

        rowCurrentInterest.textContent = fmt(currentTotalInterest);
        rowNewInterest.textContent = fmt(newTotalInterest);
        rowDiffInterest.textContent = 'Save ' + fmt(currentTotalInterest - newTotalInterest);

        rowCurrentTotal.textContent = fmt(currentTotalCost);
        rowNewTotal.textContent = fmt(newTotalPaid);
        rowDiffTotal.textContent = (netTotalSavings >= 0 ? 'Save ' : 'Cost +') + fmt(Math.abs(netTotalSavings)) + ' Net';
    }

    [newLoanRate, newLoanTerm, newLoanOrigFee].forEach(el => {
        el.addEventListener('input', calculateConsolidation);
    });

    btnResetConsol.addEventListener('click', function() {
        renderRows(defaultConsolDebts);
        newLoanRate.value = 9.5;
        newLoanTerm.value = 36;
        newLoanOrigFee.value = 2.0;
        calculateConsolidation();
    });

    renderRows(defaultConsolDebts);
    calculateConsolidation();
});
</script>
@endsection