@extends('layouts.app', ['title' => 'Refinance Calculator - Mortgage Refinance Savings, Break-Even & Payment Reductions', 'platforms' => $platforms])

@section('content')
<style>
    .refiCalcWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .refiCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .refiCalcBadge {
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
    .refiCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .refiCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 720px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .refiCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Currency selector pill bar */
    .refiCurrBar {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .refiCurrPill {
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
    .refiCurrPill.active {
        background: #4f46e5;
        color: #ffffff;
        border-color: #4f46e5;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
    }

    /* Presets bar */
    .refiPresetsBar {
        display: flex;
        justify-content: center;
        gap: 8px;
        margin-bottom: 24px;
        background: #f8fafc;
        padding: 6px;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        flex-wrap: wrap;
    }
    .refiPresetBtn {
        flex: 1 1 auto;
        padding: 8px 14px;
        border: none;
        border-radius: 10px;
        background: transparent;
        color: #64748b;
        font-weight: 700;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.2s ease;
        text-align: center;
        white-space: nowrap;
    }
    .refiPresetBtn.active {
        background: #ffffff;
        color: #4f46e5;
        box-shadow: 0 3px 10px rgba(79, 70, 229, 0.12);
    }

    /* 2-Column Comparison Layout */
    .refiDualCols {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }
    .refiCol {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
    }
    .refiCol.current {
        background: #fefce8;
        border-color: #fef08a;
    }
    .refiCol.newLoan {
        background: #eef2ff;
        border-color: #c7d2fe;
    }
    .colHeader {
        font-size: 15px;
        font-weight: 800;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
        padding-bottom: 8px;
        border-bottom: 2px solid rgba(0,0,0,0.06);
    }
    .colHeader.current { color: #854d0e; }
    .colHeader.newLoan { color: #3730a3; }

    .refiField {
        display: flex;
        flex-direction: column;
        gap: 5px;
        margin-bottom: 14px;
    }
    .refiField:last-child {
        margin-bottom: 0;
    }
    .refiField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .refiField small {
        font-size: 11px;
        color: #64748b;
    }
    .refiInput {
        padding: 9px 12px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14.5px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
        transition: all 0.2s ease;
    }
    .refiInput:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }
    select.refiInput {
        cursor: pointer;
    }

    /* Hero Banner */
    .refiHeroCard {
        background: linear-gradient(135deg, #1e1b4b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 26px 28px;
        color: #ffffff;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }
    .refiHeroCard::after {
        content: "";
        position: absolute;
        top: -40px;
        right: -40px;
        width: 150px;
        height: 150px;
        background: radial-gradient(circle, rgba(99, 102, 241, 0.3) 0%, transparent 70%);
        border-radius: 50%;
    }
    .resRefiBig {
        font-size: 44px;
        font-weight: 900;
        color: #818cf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 4px;
    }
    .resRefiSub {
        font-size: 13.5px;
        color: #cbd5e1;
        font-weight: 500;
    }

    /* Metrics Grid */
    .refiStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .refiStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px 18px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .refiStatBox.highlight {
        background: #eef2ff;
        border-color: #c7d2fe;
    }
    .refiStatLbl {
        font-size: 11.5px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 6px;
    }
    .refiStatVal {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }
    .refiStatSub {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 4px;
    }

    /* Comparison Table */
    .compareTable {
        width: 100%;
        border-collapse: collapse;
        margin-top: 14px;
        font-size: 13.5px;
    }
    .compareTable th {
        background: #f1f5f9;
        color: #334155;
        font-weight: 700;
        text-align: left;
        padding: 10px 12px;
        border-bottom: 2px solid #cbd5e1;
    }
    .compareTable td {
        padding: 10px 12px;
        border-bottom: 1px solid #e2e8f0;
        color: #1e293b;
    }
    .compareTable tr:hover {
        background: #f8fafc;
    }

    /* Editorial & Educational Content */
    .editorialSection {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 32px;
        margin-top: 30px;
        color: #334155;
        line-height: 1.7;
    }
    .editorialSection h2 {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        margin-top: 24px;
        margin-bottom: 12px;
    }
    .editorialSection h3 {
        font-size: 17px;
        font-weight: 700;
        color: #1e293b;
        margin-top: 18px;
        margin-bottom: 8px;
    }
    .editorialSection ul {
        padding-left: 20px;
        margin-bottom: 16px;
    }
    .editorialSection li {
        margin-bottom: 6px;
    }

    @media (max-width: 768px) {
        .refiDualCols { grid-template-columns: 1fr; }
        .refiCalcTitle { font-size: 26px; }
        .resRefiBig { font-size: 36px; }
        .refiStatsGrid { grid-template-columns: 1fr; }
    }
</style>

<div class="container py-4">
    <div class="refiCalcWrap">
        <!-- Header -->
        <div class="refiCalcHeader">
            <div class="refiCalcBadge">
                <i class="fas fa-arrow-rotate-right"></i> Mortgage Refinancing & Break-Even Engine
            </div>
            <h1 class="refiCalcTitle">Refinance Calculator</h1>
            <p class="refiCalcSub">
                Compare your current mortgage loan against a new refinance term. Calculate monthly payment savings, lifetime interest reduction, closing cost break-even timeline, and cash-out equity options.
            </p>
        </div>

        <!-- Currency Selector -->
        <div class="refiCurrBar">
            <button type="button" class="refiCurrPill active" data-curr="$" onclick="setCurrency('$', 'USD')">$ (USD / CAD / AUD)</button>
            <button type="button" class="refiCurrPill" data-curr="€" onclick="setCurrency('€', 'EUR')">€ (EUR)</button>
            <button type="button" class="refiCurrPill" data-curr="£" onclick="setCurrency('£', 'GBP')">£ (GBP)</button>
            <button type="button" class="refiCurrPill" data-curr="₹" onclick="setCurrency('₹', 'INR')">₹ (INR)</button>
            <button type="button" class="refiCurrPill" data-curr="AED " onclick="setCurrency('AED ', 'AED')">AED (Dirham)</button>
            <button type="button" class="refiCurrPill" data-curr="C$" onclick="setCurrency('C$', 'CAD')">C$ (CAD)</button>
            <button type="button" class="refiCurrPill" data-curr="A$" onclick="setCurrency('A$', 'AUD')">A$ (AUD)</button>
        </div>

        <!-- Presets -->
        <div class="refiPresetsBar">
            <button type="button" class="refiPresetBtn active" onclick="applyPreset('rate_drop', this)">
                <i class="fas fa-percent me-1 text-primary"></i> Rate Drop (7.25% &rarr; 5.75% / 30y)
            </button>
            <button type="button" class="refiPresetBtn" onclick="applyPreset('term_reduction', this)">
                <i class="fas fa-clock me-1 text-primary"></i> 30-Year &rarr; 15-Year Payoff
            </button>
            <button type="button" class="refiPresetBtn" onclick="applyPreset('cash_out', this)">
                <i class="fas fa-money-bill-transfer me-1 text-primary"></i> Cash-Out Refinance (+$50k)
            </button>
            <button type="button" class="refiPresetBtn" onclick="applyPreset('minor_drop', this)">
                <i class="fas fa-chart-line-down me-1 text-primary"></i> Modest 0.75% Rate Cut
            </button>
        </div>

        <div class="refiCalcCard">
            <!-- 2-Column Comparison Layout -->
            <div class="refiDualCols">
                <!-- Column 1: Current Loan -->
                <div class="refiCol current">
                    <div class="colHeader current">
                        <i class="fas fa-house-chimney"></i> 1. Current Existing Mortgage
                    </div>

                    <div class="refiField">
                        <label for="curBalance">Remaining Principal Balance (<span class="currSym">$</span>)</label>
                        <input type="number" id="curBalance" class="refiInput" value="380000" min="1000" step="5000" oninput="recalcRefi()">
                        <small>Current payoff balance</small>
                    </div>

                    <div class="refiField">
                        <label for="curRate">Current Interest Rate (% p.a.)</label>
                        <input type="number" id="curRate" class="refiInput" value="7.25" min="0.1" max="20" step="0.125" oninput="recalcRefi()">
                        <small>Your current note interest rate</small>
                    </div>

                    <div class="refiField">
                        <label for="curRemainingYears">Years Remaining on Loan</label>
                        <input type="number" id="curRemainingYears" class="refiInput" value="27" min="1" max="40" step="1" oninput="recalcRefi()">
                        <small>E.g. 27 years left on 30y loan</small>
                    </div>

                    <div class="refiField">
                        <label>Current Monthly P&amp;I Payment</label>
                        <input type="text" id="dispCurPayment" class="refiInput text-muted" value="$2,637.28" readonly style="background: #fefce8; border-color: #fde047;">
                        <small>Principal &amp; Interest only</small>
                    </div>
                </div>

                <!-- Column 2: New Refinanced Loan -->
                <div class="refiCol newLoan">
                    <div class="colHeader newLoan">
                        <i class="fas fa-hand-holding-dollar"></i> 2. New Refinanced Loan
                    </div>

                    <div class="refiField">
                        <label for="newRate">New Interest Rate (% p.a.)</label>
                        <input type="number" id="newRate" class="refiInput" value="5.75" min="0.1" max="20" step="0.125" oninput="recalcRefi()">
                        <small>Quoted new refinance APR</small>
                    </div>

                    <div class="refiField">
                        <label for="newTermYears">New Loan Term</label>
                        <select id="newTermYears" class="refiInput" onchange="recalcRefi()">
                            <option value="30" selected>30 Years (360 Months)</option>
                            <option value="25">25 Years (300 Months)</option>
                            <option value="20">20 Years (240 Months)</option>
                            <option value="15">15 Years (180 Months)</option>
                            <option value="10">10 Years (120 Months)</option>
                        </select>
                        <small>Repayment term for new loan</small>
                    </div>

                    <div class="refiField">
                        <label for="refiClosingCosts">Refinance Closing Costs (<span class="currSym">$</span>)</label>
                        <input type="number" id="refiClosingCosts" class="refiInput" value="5500" min="0" step="250" oninput="recalcRefi()">
                        <small>Appraisal, lender points, title, escrow (~1.5-3%)</small>
                    </div>

                    <div class="refiField">
                        <label for="rollInCosts">Financing of Closing Costs</label>
                        <select id="rollInCosts" class="refiInput" onchange="recalcRefi()">
                            <option value="out_of_pocket" selected>Pay Upfront Out-of-Pocket</option>
                            <option value="roll_in">Roll Costs into New Loan Balance</option>
                        </select>
                        <small>Whether closing costs are added to balance</small>
                    </div>

                    <div class="refiField">
                        <label for="cashOutAmount">Cash-Out Amount (<span class="currSym">$</span>)</label>
                        <input type="number" id="cashOutAmount" class="refiInput" value="0" min="0" step="5000" oninput="recalcRefi()">
                        <small>Optional equity extracted as cash</small>
                    </div>
                </div>
            </div>

            <!-- Hero Result Banner -->
            <div class="refiHeroCard">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <div class="text-uppercase tracking-wider text-indigo-300 fw-bold" style="font-size: 13px;">
                            Monthly Payment Difference
                        </div>
                        <div class="resRefiBig" id="heroMonthlySavings">Save $420.21 / mo</div>
                        <div class="resRefiSub" id="heroSavingsSub">From $2,637.28/mo down to $2,217.07/mo</div>
                    </div>
                    <div class="text-end">
                        <div class="text-indigo-200 text-sm fw-bold">BREAK-EVEN TIMELINE</div>
                        <div class="h3 fw-bold text-white mb-0" id="heroBreakEven">13 Months</div>
                        <div class="text-xs text-indigo-200" id="heroBreakEvenSub">To recoup $5,500 in closing costs</div>
                    </div>
                </div>
            </div>

            <!-- Metrics Summary Grid -->
            <div class="refiStatsGrid">
                <div class="refiStatBox highlight">
                    <div class="refiStatLbl">New Monthly Payment</div>
                    <div class="refiStatVal text-primary" id="stNewPayment">$2,217.07 / mo</div>
                    <div class="refiStatSub" id="stNewLoanAmount">On $380,000 new principal</div>
                </div>
                <div class="refiStatBox">
                    <div class="refiStatLbl">Lifetime Interest Saved</div>
                    <div class="refiStatVal text-success" id="stInterestSaved">$56,120.40</div>
                    <div class="refiStatSub" id="stInterestSub">Over the remaining life of loan</div>
                </div>
                <div class="refiStatBox">
                    <div class="refiStatLbl">Total Closing Costs</div>
                    <div class="refiStatVal text-danger" id="stClosingCosts">$5,500.00</div>
                    <div class="refiStatSub" id="stClosingSub">Paid upfront out-of-pocket</div>
                </div>
                <div class="refiStatBox">
                    <div class="refiStatLbl">Net Lifetime Benefit</div>
                    <div class="refiStatVal text-dark" id="stNetBenefit">$50,620.40</div>
                    <div class="refiStatSub">Total savings minus closing costs</div>
                </div>
            </div>

            <!-- Side-by-Side Comparison Table -->
            <div class="mt-4">
                <h5 class="fw-bold text-dark mb-2"><i class="fas fa-scale-balanced me-2 text-primary"></i>Side-by-Side Mortgage Comparison</h5>
                <p class="text-muted small mb-3">Compare key financial indicators between your current mortgage trajectory and the new refinance scenario.</p>
                <div class="table-responsive">
                    <table class="compareTable">
                        <thead>
                            <tr>
                                <th>Loan Metric</th>
                                <th>Current Existing Loan</th>
                                <th>New Refinance Loan</th>
                                <th>Net Financial Impact</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Monthly Payment (P&amp;I)</strong></td>
                                <td id="tblCurPayment">$2,637.28</td>
                                <td id="tblNewPayment" class="fw-bold text-primary">$2,217.07</td>
                                <td id="tblDiffPayment" class="text-success fw-bold">-$420.21 / mo</td>
                            </tr>
                            <tr>
                                <td><strong>Interest Rate</strong></td>
                                <td id="tblCurRate">7.25%</td>
                                <td id="tblNewRate" class="fw-bold text-primary">5.75%</td>
                                <td id="tblDiffRate" class="text-success fw-bold">-1.50% lower</td>
                            </tr>
                            <tr>
                                <td><strong>Repayment Term Remaining</strong></td>
                                <td id="tblCurTerm">27 Years (324 mo)</td>
                                <td id="tblNewTerm">30 Years (360 mo)</td>
                                <td id="tblDiffTerm">+3 Years longer</td>
                            </tr>
                            <tr>
                                <td><strong>Remaining Interest to Pay</strong></td>
                                <td id="tblCurInterest">$474,478.72</td>
                                <td id="tblNewInterest" class="text-primary">$418,358.32</td>
                                <td id="tblDiffInterest" class="text-success fw-bold">-$56,120.40 saved</td>
                            </tr>
                            <tr>
                                <td><strong>Total Remaining Payments</strong></td>
                                <td id="tblCurTotal">$854,478.72</td>
                                <td id="tblNewTotal">$798,358.32</td>
                                <td id="tblDiffTotal" class="text-success fw-bold">-$56,120.40</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Editorial & Educational Content -->
        <div class="editorialSection">
            <h2>Mortgage Refinance Guide: How to Calculate Break-Even & Maximize Savings</h2>
            <p>
                <strong>Mortgage refinancing</strong> replaces your existing home loan with a completely new mortgage, typically featuring a lower interest rate, a different loan term (e.g., switching from 30 years to 15 years), or converting home equity into liquid capital (cash-out refinance). Refinancing can lower your monthly mortgage commitment by hundreds of dollars or shorten your debt payoff timeline by a decade.
            </p>

            <h3>1. The Break-Even Calculation: When Does Refinancing Make Sense?</h3>
            <p>
                Refinancing is not free. Lenders, appraisers, title attorneys, and government recorders charge <strong>closing costs</strong> (typically 1.5% to 3.0% of the loan amount). To determine if refinancing is worthwhile, calculate your <strong>Break-Even Period</strong>:
            </p>
            <p style="background: #f8fafc; border-left: 4px solid #4f46e5; padding: 12px 18px; font-family: monospace; font-size: 14px;">
                Break-Even (Months) = Total Refinance Closing Costs &divide; Monthly Payment Savings
            </p>
            <p>
                For example, if closing costs are \$5,500 and your new monthly payment is \$420 lower, your break-even period is <strong>13.1 months</strong> (\$5,500 &divide; \$420). If you plan to stay in the home longer than 13 months, refinancing puts money back in your pocket; if you plan to sell or move sooner, refinancing will result in a net financial loss.
            </p>

            <h3>2. The "Term Reset" Trap</h3>
            <p>
                A common pitfall occurs when homeowners refinance a 30-year mortgage after paying it for 5 or 7 years back into a brand new 30-year loan. While the monthly payment drops significantly, you are resetting the amortization clock back to year 1, which can actually increase the <em>cumulative total interest</em> paid over your lifetime. To counter this:
            </p>
            <ul>
                <li><strong>Refinance into a shorter term:</strong> Refinance into a 20-year or 15-year term to match or beat your original payoff target while locking in lower rates.</li>
                <li><strong>Continue paying your old amount:</strong> Take the lower rate, but continue paying your original monthly payment amount; the difference goes 100% to principal, slashing years off the loan.</li>
            </ul>

            <h3>3. Rate-and-Term vs. Cash-Out Refinance</h3>
            <ul>
                <li><strong>Rate-and-Term Refinance:</strong> Strictly changes your interest rate and/or loan duration without taking cash out of home equity. Yields the lowest possible interest rates.</li>
                <li><strong>Cash-Out Refinance:</strong> Borrows more than your current mortgage balance, giving you the difference in cash for high-interest debt consolidation, home additions, or college tuition. Usually carries a slightly higher interest rate and requires maintaining at least 20% home equity.</li>
            </ul>

            <h3>Frequently Asked Questions (FAQs)</h3>
            <div class="mt-3">
                <h4 class="h6 fw-bold text-dark mb-1">How much should interest rates drop before refinancing?</h4>
                <p class="small text-muted mb-3">
                    The traditional rule of thumb is a 1% to 2% reduction in interest rate. However, on larger mortgage balances (\$400,000 to \$800,000+), even a 0.50% to 0.75% rate cut can yield substantial monthly savings (\$150 to \$300/mo) that easily justify closing costs within 18 to 24 months.
                </p>

                <h4 class="h6 fw-bold text-dark mb-1">What is a "No-Closing-Cost" refinance?</h4>
                <p class="small text-muted mb-3">
                    A no-closing-cost refinance does not eliminate lender fees; rather, the lender either rolls the closing costs directly into your principal balance or charges a slightly higher interest rate (lender credits) to absorb the upfront fees. This allows you to refinance with \$0 out-of-pocket cash.
                </p>

                <h4 class="h6 fw-bold text-dark mb-1">Does refinancing hurt your credit score?</h4>
                <p class="small text-muted mb-0">
                    Refinancing triggers a hard credit inquiry and temporarily closes one mortgage trade-line while opening a new one, which typically causes a temporary dip of 5 to 15 credit score points. However, within a few months of on-time payments, scores typically rebound fully.
                </p>
            </div>
        </div>
    </div>
</div>

<script>
let currentCurr = '$';

function setCurrency(symbol, code) {
    currentCurr = symbol;
    document.querySelectorAll('.refiCurrPill').forEach(pill => {
        pill.classList.toggle('active', pill.getAttribute('data-curr') === symbol);
    });
    document.querySelectorAll('.currSym').forEach(span => {
        span.textContent = symbol;
    });
    recalcRefi();
}

function fmtCurr(val) {
    const num = isNaN(val) ? 0 : val;
    return currentCurr + num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function applyPreset(type, btn) {
    document.querySelectorAll('.refiPresetBtn').forEach(b => b.classList.remove('active'));
    if (btn) btn.classList.add('active');

    if (type === 'rate_drop') {
        document.getElementById('curBalance').value = 380000;
        document.getElementById('curRate').value = 7.25;
        document.getElementById('curRemainingYears').value = 27;
        document.getElementById('newRate').value = 5.75;
        document.getElementById('newTermYears').value = 30;
        document.getElementById('refiClosingCosts').value = 5500;
        document.getElementById('rollInCosts').value = 'out_of_pocket';
        document.getElementById('cashOutAmount').value = 0;
    } else if (type === 'term_reduction') {
        document.getElementById('curBalance').value = 320000;
        document.getElementById('curRate').value = 6.875;
        document.getElementById('curRemainingYears').value = 25;
        document.getElementById('newRate').value = 5.25;
        document.getElementById('newTermYears').value = 15;
        document.getElementById('refiClosingCosts').value = 4800;
        document.getElementById('rollInCosts').value = 'out_of_pocket';
        document.getElementById('cashOutAmount').value = 0;
    } else if (type === 'cash_out') {
        document.getElementById('curBalance').value = 280000;
        document.getElementById('curRate').value = 5.5;
        document.getElementById('curRemainingYears').value = 22;
        document.getElementById('newRate').value = 6.25;
        document.getElementById('newTermYears').value = 30;
        document.getElementById('refiClosingCosts').value = 6200;
        document.getElementById('rollInCosts').value = 'roll_in';
        document.getElementById('cashOutAmount').value = 50000;
    } else if (type === 'minor_drop') {
        document.getElementById('curBalance').value = 450000;
        document.getElementById('curRate').value = 6.75;
        document.getElementById('curRemainingYears').value = 28;
        document.getElementById('newRate').value = 6.0;
        document.getElementById('newTermYears').value = 30;
        document.getElementById('refiClosingCosts').value = 5000;
        document.getElementById('rollInCosts').value = 'out_of_pocket';
        document.getElementById('cashOutAmount').value = 0;
    }
    recalcRefi();
}

function calculatePMT(principal, annualRate, months) {
    if (principal <= 0 || months <= 0) return 0;
    const r = (annualRate / 100) / 12;
    if (r === 0) return principal / months;
    const pow = Math.pow(1 + r, months);
    return (principal * r * pow) / (pow - 1);
}

function recalcRefi() {
    const curBalance = parseFloat(document.getElementById('curBalance').value) || 0;
    const curRate = parseFloat(document.getElementById('curRate').value) || 0;
    const curYears = parseFloat(document.getElementById('curRemainingYears').value) || 1;
    const curMonths = Math.max(1, Math.round(curYears * 12));

    const newRate = parseFloat(document.getElementById('newRate').value) || 0;
    const newYears = parseFloat(document.getElementById('newTermYears').value) || 30;
    const newMonths = Math.round(newYears * 12);

    const closingCosts = parseFloat(document.getElementById('refiClosingCosts').value) || 0;
    const rollIn = document.getElementById('rollInCosts').value === 'roll_in';
    const cashOut = parseFloat(document.getElementById('cashOutAmount').value) || 0;

    // 1. Current Loan Math
    const curPMT = calculatePMT(curBalance, curRate, curMonths);
    const curTotalPayments = curPMT * curMonths;
    const curTotalInterest = Math.max(0, curTotalPayments - curBalance);

    document.getElementById('dispCurPayment').value = `${fmtCurr(curPMT)} / mo`;

    // 2. New Loan Math
    let newLoanPrincipal = curBalance + cashOut;
    if (rollIn) {
        newLoanPrincipal += closingCosts;
    }

    const newPMT = calculatePMT(newLoanPrincipal, newRate, newMonths);
    const newTotalPayments = newPMT * newMonths;
    const newTotalInterest = Math.max(0, newTotalPayments - newLoanPrincipal);

    // 3. Comparison Metrics
    const monthlyDiff = curPMT - newPMT; // positive means savings
    const lifetimeSavings = curTotalPayments - (newTotalPayments + (rollIn ? 0 : closingCosts) - cashOut);
    const interestDiff = curTotalInterest - newTotalInterest;

    // Break-even calculation
    let breakEvenMonths = 0;
    if (monthlyDiff > 0 && closingCosts > 0) {
        breakEvenMonths = Math.ceil(closingCosts / monthlyDiff);
    }

    // Hero Banner Update
    if (monthlyDiff >= 0) {
        document.getElementById('heroMonthlySavings').textContent = `Save ${fmtCurr(monthlyDiff)} / mo`;
        document.getElementById('heroMonthlySavings').style.color = '#34d399';
        document.getElementById('heroSavingsSub').textContent = `From ${fmtCurr(curPMT)}/mo down to ${fmtCurr(newPMT)}/mo`;
    } else {
        document.getElementById('heroMonthlySavings').textContent = `+${fmtCurr(Math.abs(monthlyDiff))} / mo`;
        document.getElementById('heroMonthlySavings').style.color = '#f87171';
        document.getElementById('heroSavingsSub').textContent = `Higher payment due to shorter term / cash-out equity`;
    }

    if (monthlyDiff > 0) {
        document.getElementById('heroBreakEven').textContent = `${breakEvenMonths} Months`;
        document.getElementById('heroBreakEvenSub').textContent = `To recoup ${fmtCurr(closingCosts)} in closing fees`;
    } else {
        document.getElementById('heroBreakEven').textContent = 'N/A';
        document.getElementById('heroBreakEvenSub').textContent = monthlyDiff === 0 ? 'No payment change' : 'Payment increased (shorter term)';
    }

    // Summary Metrics Update
    document.getElementById('stNewPayment').textContent = `${fmtCurr(newPMT)} / mo`;
    document.getElementById('stNewLoanAmount').textContent = `On ${fmtCurr(newLoanPrincipal)} principal (${newYears}y @ ${newRate}%)`;

    if (interestDiff >= 0) {
        document.getElementById('stInterestSaved').textContent = fmtCurr(interestDiff);
        document.getElementById('stInterestSaved').className = 'refiStatVal text-success';
        document.getElementById('stInterestSub').textContent = 'Saved in total interest payments';
    } else {
        document.getElementById('stInterestSaved').textContent = `+${fmtCurr(Math.abs(interestDiff))}`;
        document.getElementById('stInterestSaved').className = 'refiStatVal text-danger';
        document.getElementById('stInterestSub').textContent = 'Additional interest over extended term';
    }

    document.getElementById('stClosingCosts').textContent = fmtCurr(closingCosts);
    document.getElementById('stClosingSub').textContent = rollIn ? 'Rolled into new loan principal' : 'Paid upfront out-of-pocket';

    const netBenefitVal = lifetimeSavings;
    if (netBenefitVal >= 0) {
        document.getElementById('stNetBenefit').textContent = fmtCurr(netBenefitVal);
        document.getElementById('stNetBenefit').className = 'refiStatVal text-success';
    } else {
        document.getElementById('stNetBenefit').textContent = `-${fmtCurr(Math.abs(netBenefitVal))}`;
        document.getElementById('stNetBenefit').className = 'refiStatVal text-danger';
    }

    // Table updates
    document.getElementById('tblCurPayment').textContent = fmtCurr(curPMT);
    document.getElementById('tblNewPayment').textContent = fmtCurr(newPMT);
    document.getElementById('tblDiffPayment').textContent = monthlyDiff >= 0 ? `-${fmtCurr(monthlyDiff)} / mo` : `+${fmtCurr(Math.abs(monthlyDiff))} / mo`;
    document.getElementById('tblDiffPayment').className = monthlyDiff >= 0 ? 'text-success fw-bold' : 'text-danger fw-bold';

    document.getElementById('tblCurRate').textContent = `${curRate.toFixed(3)}%`;
    document.getElementById('tblNewRate').textContent = `${newRate.toFixed(3)}%`;
    const rateDiff = curRate - newRate;
    document.getElementById('tblDiffRate').textContent = rateDiff >= 0 ? `-${rateDiff.toFixed(2)}% lower` : `+${Math.abs(rateDiff).toFixed(2)}% higher`;
    document.getElementById('tblDiffRate').className = rateDiff >= 0 ? 'text-success fw-bold' : 'text-danger fw-bold';

    document.getElementById('tblCurTerm').textContent = `${curYears} Years (${curMonths} mo)`;
    document.getElementById('tblNewTerm').textContent = `${newYears} Years (${newMonths} mo)`;
    const termDiff = newYears - curYears;
    document.getElementById('tblDiffTerm').textContent = termDiff === 0 ? 'Same term' : (termDiff > 0 ? `+${termDiff} Years longer` : `${Math.abs(termDiff)} Years shorter`);

    document.getElementById('tblCurInterest').textContent = fmtCurr(curTotalInterest);
    document.getElementById('tblNewInterest').textContent = fmtCurr(newTotalInterest);
    document.getElementById('tblDiffInterest').textContent = interestDiff >= 0 ? `-${fmtCurr(interestDiff)} saved` : `+${fmtCurr(Math.abs(interestDiff))} added`;
    document.getElementById('tblDiffInterest').className = interestDiff >= 0 ? 'text-success fw-bold' : 'text-danger fw-bold';

    document.getElementById('tblCurTotal').textContent = fmtCurr(curTotalPayments);
    document.getElementById('tblNewTotal').textContent = fmtCurr(newTotalPayments);
    document.getElementById('tblDiffTotal').textContent = (curTotalPayments - newTotalPayments) >= 0 ? `-${fmtCurr(curTotalPayments - newTotalPayments)}` : `+${fmtCurr(newTotalPayments - curTotalPayments)}`;
    document.getElementById('tblDiffTotal').className = (curTotalPayments - newTotalPayments) >= 0 ? 'text-success fw-bold' : 'text-danger fw-bold';
}

document.addEventListener('DOMContentLoaded', () => {
    recalcRefi();
});
</script>
@endsection