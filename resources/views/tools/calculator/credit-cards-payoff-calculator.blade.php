@extends('layouts.app', ['title' => 'Credit Cards Payoff Calculator - Avalanche vs Snowball Multi-Card Payoff', 'platforms' => $platforms])

@section('content')
<style>
    .ccMultiWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .ccMultiHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ccMultiBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(225, 29, 72, 0.15) 0%, rgba(244, 63, 94, 0.15) 100%);
        color: #e11d48;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .ccMultiTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ccMultiSub {
        font-size: 15px;
        color: #64748b;
        max-width: 700px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ccMultiCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Strategy Switcher Pills */
    .strategyBar {
        display: flex;
        justify-content: center;
        gap: 12px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .strategyPill {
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
    .strategyPill.active {
        border-color: #e11d48;
        background: #fff1f2;
        box-shadow: 0 4px 14px rgba(225, 29, 72, 0.12);
    }
    .strategyPillTitle {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 4px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .strategyPill.active .strategyPillTitle {
        color: #e11d48;
    }
    .strategyPillSub {
        font-size: 12px;
        color: #64748b;
        line-height: 1.4;
    }

    /* Cards Table */
    .cardsTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
        margin-bottom: 16px;
    }
    .cardsTable th, .cardsTable td {
        padding: 10px 12px;
        border-bottom: 1px solid #e2e8f0;
        vertical-align: middle;
    }
    .cardsTable th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        text-align: left;
    }
    .cardRowInput {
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
    .cardRowInput:focus {
        border-color: #e11d48;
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

    .btnAddCard {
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
    .btnAddCard:hover {
        background: #e2e8f0;
    }

    /* Budget bar */
    .budgetWrap {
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
    .budgetLabel {
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
    }
    .budgetSub {
        font-size: 12px;
        color: #64748b;
    }
    .budgetInputWrap {
        display: flex;
        align-items: center;
        position: relative;
    }
    .budgetInput {
        width: 170px;
        height: 42px;
        border-radius: 10px;
        border: 1.5px solid #cbd5e1;
        padding: 0 12px 0 28px;
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
    }
    .budgetInput:focus {
        border-color: #e11d48;
    }
    .budgetPrefix {
        position: absolute;
        left: 12px;
        font-weight: 700;
        color: #64748b;
    }

    /* Currency selector */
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
        background: #e11d48;
        color: #ffffff;
        border-color: #e11d48;
    }

    /* Results section */
    .ccResultBox {
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 24px;
        background: #fff1f2;
        border: 1px solid #fecdd3;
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
        background: #ffe4e6;
        color: #be123c;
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
    <div class="ccMultiWrap">
        <!-- Header -->
        <div class="ccMultiHeader">
            <span class="ccMultiBadge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                Multi-Card Debt Reduction
            </span>
            <h1 class="ccMultiTitle">Credit Cards Payoff Calculator</h1>
            <p class="ccMultiSub">
                Organize all your credit cards in one place. Compare the Debt Avalanche and Debt Snowball payoff strategies to see which method pays off your debt fastest and saves the most interest.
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
        <div class="ccMultiCard">
            <!-- Strategy Selection Bar -->
            <div class="strategyBar">
                <div class="strategyPill active" id="stratAvalanche">
                    <div class="strategyPillTitle">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                        Debt Avalanche (Highest APR First)
                    </div>
                    <div class="strategyPillSub">Mathematically optimal: Saves the highest dollar amount in interest fees.</div>
                </div>
                <div class="strategyPill" id="stratSnowball">
                    <div class="strategyPillTitle">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m4.93 4.93 4.24 4.24"/><path d="m14.83 9.17 4.24-4.24"/><path d="m14.83 14.83 4.24 4.24"/><path d="m9.17 14.83-4.24 4.24"/></svg>
                        Debt Snowball (Lowest Balance First)
                    </div>
                    <div class="strategyPillSub">Psychological quick wins: Eliminates smaller individual card accounts first.</div>
                </div>
            </div>

            <!-- Credit Cards Table -->
            <div style="overflow-x: auto;">
                <table class="cardsTable" id="cardsTable">
                    <thead>
                        <tr>
                            <th style="min-width: 140px;">Card Name</th>
                            <th style="min-width: 130px;">Balance (<span class="currSym">$</span>)</th>
                            <th style="min-width: 100px;">APR (%)</th>
                            <th style="min-width: 130px;">Min Payment (<span class="currSym">$</span>)</th>
                            <th style="width: 50px;">Action</th>
                        </tr>
                    </thead>
                    <tbody id="cardRowsContainer">
                        <!-- Populated with defaults -->
                    </tbody>
                </table>
            </div>

            <button type="button" class="btnAddCard" id="btnAddCardRow">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Add Another Credit Card
            </button>

            <!-- Monthly Payment Budget Section -->
            <div class="budgetWrap">
                <div>
                    <div class="budgetLabel">Total Monthly Debt Payoff Budget</div>
                    <div class="budgetSub" id="minRequiredNotice">Minimum required across all cards: $350/mo</div>
                </div>
                <div class="budgetInputWrap">
                    <span class="budgetPrefix currSym">$</span>
                    <input type="number" id="totalMonthlyBudget" class="budgetInput" value="650" min="50" step="25">
                </div>
            </div>

            <!-- Big Result Box -->
            <div id="multiResultBox" class="ccResultBox">
                <div class="ccResultHeader">
                    <div>
                        <span id="multiResultTag" class="ccResultTag">Debt-Free in 26 Months</span>
                        <div class="ccResultSubText" id="multiResultSub">Projected debt-free by July 2028</div>
                    </div>
                    <div style="text-align: right;">
                        <div style="font-size: 13px; font-weight: 700; color: #64748b;">Total Interest on Debt</div>
                        <div id="multiBigInterest" class="ccResultBigVal">$3,420</div>
                    </div>
                </div>
            </div>

            <!-- Metric Cards -->
            <div class="ccMetricsGrid">
                <div class="ccMetricCard">
                    <div class="ccMetricLabel">Total Starting Debt</div>
                    <div id="metricTotalDebt" class="ccMetricVal">$14,500</div>
                </div>
                <div class="ccMetricCard">
                    <div class="ccMetricLabel">Monthly Extra Payment</div>
                    <div id="metricExtraPay" class="ccMetricVal" style="color: #e11d48;">+$300 / mo</div>
                </div>
                <div class="ccMetricCard">
                    <div class="ccMetricLabel">Total Paid Across Cards</div>
                    <div id="metricTotalPaidAll" class="ccMetricVal">$17,920</div>
                </div>
                <div class="ccMetricCard">
                    <div class="ccMetricLabel">Avalanche vs Snowball Saved</div>
                    <div id="metricStrategyAdvantage" class="ccMetricVal" style="color: #059669;">+$240 Saved</div>
                </div>
            </div>

            <!-- Card Payoff Order Breakdown Table -->
            <div style="overflow-x: auto; margin-bottom: 20px;">
                <table class="ccTable">
                    <thead>
                        <tr>
                            <th>Payoff Priority Order</th>
                            <th>Card Name</th>
                            <th class="amount">Balance</th>
                            <th class="amount">APR</th>
                            <th class="amount">Months to Clear</th>
                            <th class="amount">Total Interest</th>
                        </tr>
                    </thead>
                    <tbody id="payoffOrderBody">
                        <!-- Populated dynamically -->
                    </tbody>
                </table>
            </div>

            <div class="ccActionBtns">
                <button type="button" id="btnResetMulti" class="ccBtn ccBtnReset">Reset Default Cards</button>
            </div>
        </div>

        <!-- Educational Guide and Content -->
        <div class="ccContentCard">
            <h2>Comparing Debt Avalanche vs. Debt Snowball for Multiple Credit Cards</h2>
            <p>
                When managing debt across multiple credit cards, each carrying different balances and high interest rates, deciding how to allocate your monthly budget beyond the minimum payments is the single most critical factor in achieving debt freedom.
            </p>

            <h3>The Debt Avalanche Strategy (Highest APR First)</h3>
            <p>
                The Debt Avalanche method prioritizes paying off the card with the highest Annual Percentage Rate (APR) first while paying the minimums on all other accounts. Once that highest-interest card is eliminated, all payments previously directed toward it "avalanche" onto the card with the next highest APR.
            </p>
            <ul>
                <li><strong>Pro:</strong> Mathematically eliminates debt with the absolute minimum total interest paid.</li>
                <li><strong>Con:</strong> If your highest APR card also has your largest balance, it may take longer to see the first card reach zero balance.</li>
            </ul>

            <h3>The Debt Snowball Strategy (Lowest Balance First)</h3>
            <p>
                Popularized by personal finance authors, the Debt Snowball method targets the card with the smallest balance first, regardless of interest rate. Once cleared, you roll that full payment into the next smallest balance.
            </p>
            <ul>
                <li><strong>Pro:</strong> High psychological motivation and quick behavioral wins by reducing the number of open bills early on.</li>
                <li><strong>Con:</strong> May cost slightly more total interest if higher APR cards accrue finance charges while waiting their turn.</li>
            </ul>

            <h3>Actionable Tips for Accelerating Multi-Card Payoff</h3>
            <ul>
                <li><strong>Freeze Card Usage:</strong> Stop using credit cards while paying them down to prevent moving the finish line backwards.</li>
                <li><strong>Call for Rate Reductions:</strong> A simple phone call to customer service requesting an APR reduction based on your on-time payment history can lower rates by 2%–5%.</li>
                <li><strong>Consolidation Loans:</strong> If your credit score is still fair to good, consolidating multiple 22%–28% cards into an unsecured personal loan at 9%–13% can save thousands in interest.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let currSymbol = '$';
    let currentStrategy = 'avalanche'; // 'avalanche' or 'snowball'

    // Strategy pills
    const stratAvalanche = document.getElementById('stratAvalanche');
    const stratSnowball = document.getElementById('stratSnowball');

    const cardRowsContainer = document.getElementById('cardRowsContainer');
    const btnAddCardRow = document.getElementById('btnAddCardRow');
    const totalMonthlyBudget = document.getElementById('totalMonthlyBudget');
    const minRequiredNotice = document.getElementById('minRequiredNotice');

    const multiResultTag = document.getElementById('multiResultTag');
    const multiResultSub = document.getElementById('multiResultSub');
    const multiBigInterest = document.getElementById('multiBigInterest');

    const metricTotalDebt = document.getElementById('metricTotalDebt');
    const metricExtraPay = document.getElementById('metricExtraPay');
    const metricTotalPaidAll = document.getElementById('metricTotalPaidAll');
    const metricStrategyAdvantage = document.getElementById('metricStrategyAdvantage');
    const payoffOrderBody = document.getElementById('payoffOrderBody');

    const btnResetMulti = document.getElementById('btnResetMulti');
    const currPills = document.querySelectorAll('.ccCurrPill');
    const currSymSpans = document.querySelectorAll('.currSym');

    // Default card set
    const defaultCards = [
        { name: 'Card A (Store / Retail)', balance: 1800, apr: 28.9, min: 55 },
        { name: 'Card B (Rewards Card)', balance: 4500, apr: 24.5, min: 110 },
        { name: 'Card C (Low Rate Card)', balance: 8200, apr: 17.9, min: 185 },
    ];

    // Currency Switcher
    currPills.forEach(pill => {
        pill.addEventListener('click', function() {
            currPills.forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            currSymbol = this.getAttribute('data-symbol');
            currSymSpans.forEach(span => {
                span.textContent = currSymbol;
            });
            calculateMultiCard();
        });
    });

    stratAvalanche.addEventListener('click', function () {
        stratAvalanche.classList.add('active');
        stratSnowball.classList.remove('active');
        currentStrategy = 'avalanche';
        calculateMultiCard();
    });

    stratSnowball.addEventListener('click', function () {
        stratSnowball.classList.add('active');
        stratAvalanche.classList.remove('active');
        currentStrategy = 'snowball';
        calculateMultiCard();
    });

    function fmt(val) {
        return currSymbol + Math.round(val).toLocaleString();
    }

    function renderCardRows(cards) {
        cardRowsContainer.innerHTML = '';
        cards.forEach((card, idx) => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><input type="text" class="cardRowInput cardName" value="${card.name}"></td>
                <td><input type="number" class="cardRowInput cardBalance" value="${card.balance}" min="10" step="50"></td>
                <td><input type="number" class="cardRowInput cardApr" value="${card.apr}" min="0" max="60" step="0.1"></td>
                <td><input type="number" class="cardRowInput cardMin" value="${card.min}" min="5" step="5"></td>
                <td style="text-align: center;"><button type="button" class="btnDeleteRow" data-idx="${idx}">✕</button></td>
            `;
            cardRowsContainer.appendChild(tr);
        });

        attachRowListeners();
    }

    function attachRowListeners() {
        const inputs = cardRowsContainer.querySelectorAll('input');
        inputs.forEach(inp => {
            inp.addEventListener('input', calculateMultiCard);
        });

        const delBtns = cardRowsContainer.querySelectorAll('.btnDeleteRow');
        delBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                const rows = cardRowsContainer.querySelectorAll('tr');
                if (rows.length <= 1) {
                    alert('You must keep at least one credit card in the calculation.');
                    return;
                }
                this.closest('tr').remove();
                calculateMultiCard();
            });
        });
    }

    btnAddCardRow.addEventListener('click', function () {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><input type="text" class="cardRowInput cardName" value="Card ${cardRowsContainer.children.length + 1}"></td>
            <td><input type="number" class="cardRowInput cardBalance" value="2000" min="10" step="50"></td>
            <td><input type="number" class="cardRowInput cardApr" value="22.0" min="0" max="60" step="0.1"></td>
            <td><input type="number" class="cardRowInput cardMin" value="50" min="5" step="5"></td>
            <td style="text-align: center;"><button type="button" class="btnDeleteRow">✕</button></td>
        `;
        cardRowsContainer.appendChild(tr);
        attachRowListeners();
        calculateMultiCard();
    });

    function getCardsFromTable() {
        const rows = cardRowsContainer.querySelectorAll('tr');
        const cards = [];
        rows.forEach(r => {
            const name = r.querySelector('.cardName').value || 'Unnamed Card';
            const balance = Math.max(0, parseFloat(r.querySelector('.cardBalance').value) || 0);
            const apr = Math.max(0, parseFloat(r.querySelector('.cardApr').value) || 0) / 100;
            const min = Math.max(0, parseFloat(r.querySelector('.cardMin').value) || 0);
            cards.push({ name, balance, apr, min, initialBalance: balance });
        });
        return cards;
    }

    // Simulation Engine for Avalanche or Snowball
    function simulatePayoff(cardsInput, strategy, totalBudget) {
        // Deep copy
        let cards = cardsInput.map(c => ({
            name: c.name,
            balance: c.balance,
            apr: c.apr,
            min: c.min,
            monthlyRate: c.apr / 12,
            interestPaid: 0,
            monthsToClear: 0,
            isCleared: false
        }));

        let totalInterestAll = 0;
        let months = 0;
        const maxMonths = 360; // 30 yr cap

        while (months < maxMonths) {
            const activeCards = cards.filter(c => c.balance > 0.01);
            if (activeCards.length === 0) break;
            months++;

            // Step 1: Accrue monthly interest on each active card
            activeCards.forEach(c => {
                const interest = c.balance * c.monthlyRate;
                c.interestPaid += interest;
                totalInterestAll += interest;
                c.balance += interest;
            });

            // Step 2: Pay minimums on all active cards
            let budgetLeft = totalBudget;
            activeCards.forEach(c => {
                let pay = Math.min(c.min, c.balance);
                c.balance -= pay;
                budgetLeft -= pay;
                if (c.balance <= 0.01) {
                    c.balance = 0;
                    c.isCleared = true;
                    if (c.monthsToClear === 0) c.monthsToClear = months;
                }
            });

            // Step 3: Sort remaining active cards by chosen strategy to distribute extra budget
            let remainingActive = cards.filter(c => c.balance > 0.01);
            if (strategy === 'avalanche') {
                // Highest APR first
                remainingActive.sort((a, b) => b.apr - a.apr);
            } else {
                // Lowest Balance first (Snowball)
                remainingActive.sort((a, b) => a.balance - b.balance);
            }

            for (let i = 0; i < remainingActive.length; i++) {
                if (budgetLeft <= 0) break;
                const target = remainingActive[i];
                const extraPay = Math.min(budgetLeft, target.balance);
                target.balance -= extraPay;
                budgetLeft -= extraPay;

                if (target.balance <= 0.01) {
                    target.balance = 0;
                    target.isCleared = true;
                    if (target.monthsToClear === 0) target.monthsToClear = months;
                }
            }
        }

        cards.forEach(c => {
            if (c.monthsToClear === 0 && c.balance <= 0.01) c.monthsToClear = months;
        });

        return {
            months,
            totalInterestAll,
            cards
        };
    }

    function calculateMultiCard() {
        const cards = getCardsFromTable();
        const totalStartingDebt = cards.reduce((sum, c) => sum + c.balance, 0);
        const totalMinRequired = cards.reduce((sum, c) => sum + c.min, 0);

        minRequiredNotice.textContent = `Minimum required across all cards: ${fmt(totalMinRequired)}/mo`;

        let budget = Math.max(totalMinRequired, parseFloat(totalMonthlyBudget.value) || totalMinRequired);
        if (parseFloat(totalMonthlyBudget.value) < totalMinRequired) {
            totalMonthlyBudget.value = totalMinRequired;
            budget = totalMinRequired;
        }

        const extraMonthly = Math.max(0, budget - totalMinRequired);

        // Run simulations for both strategies
        const avResult = simulatePayoff(cards, 'avalanche', budget);
        const snResult = simulatePayoff(cards, 'snowball', budget);

        const currentResult = (currentStrategy === 'avalanche') ? avResult : snResult;
        const interestDiff = Math.abs(snResult.totalInterestAll - avResult.totalInterestAll);

        // Date projection
        const now = new Date();
        now.setMonth(now.getMonth() + currentResult.months);
        const payoffDateStr = now.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });

        const yearsStr = (currentResult.months / 12).toFixed(1);
        multiResultTag.textContent = `Debt-Free in ${currentResult.months} Months (${yearsStr} yrs)`;
        multiResultSub.textContent = `Projected debt-free by ${payoffDateStr} using ${currentStrategy === 'avalanche' ? 'Avalanche' : 'Snowball'}`;
        multiBigInterest.textContent = fmt(currentResult.totalInterestAll);

        metricTotalDebt.textContent = fmt(totalStartingDebt);
        metricExtraPay.textContent = `+${fmt(extraMonthly)} / mo`;
        metricTotalPaidAll.textContent = fmt(totalStartingDebt + currentResult.totalInterestAll);

        if (currentStrategy === 'avalanche') {
            metricStrategyAdvantage.textContent = `Saves ${fmt(interestDiff)} vs Snowball`;
            metricStrategyAdvantage.style.color = '#059669';
        } else {
            metricStrategyAdvantage.textContent = `Costs ${fmt(interestDiff)} more than Avalanche`;
            metricStrategyAdvantage.style.color = '#d97706';
        }

        // Render sorted Priority Order table
        let displayCards = [...currentResult.cards];
        displayCards.sort((a, b) => a.monthsToClear - b.monthsToClear);

        let tableHtml = '';
        displayCards.forEach((c, idx) => {
            tableHtml += `
                <tr>
                    <td><strong>#${idx + 1} Priority</strong></td>
                    <td>${c.name}</td>
                    <td class="amount">${fmt(c.balance + c.interestPaid > 0 ? c.balance : 0)}</td>
                    <td class="amount">${(c.apr * 100).toFixed(1)}%</td>
                    <td class="amount" style="color: #e11d48; font-weight: 700;">${c.monthsToClear} mos</td>
                    <td class="amount">${fmt(c.interestPaid)}</td>
                </tr>
            `;
        });
        payoffOrderBody.innerHTML = tableHtml;
    }

    totalMonthlyBudget.addEventListener('input', calculateMultiCard);

    btnResetMulti.addEventListener('click', function() {
        renderCardRows(defaultCards);
        totalMonthlyBudget.value = 650;
        calculateMultiCard();
    });

    // Initial render
    renderCardRows(defaultCards);
    calculateMultiCard();
});
</script>
@endsection