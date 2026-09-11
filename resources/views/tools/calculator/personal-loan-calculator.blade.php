@extends('layouts.app', ['title' => 'Personal Loan Calculator - Monthly Payments, APR, Extra Payments & Payoff Schedule', 'platforms' => $platforms])

@section('content')
<style>
    .plCalcWrap {
        max-width: 980px;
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
        max-width: 720px;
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

    /* Currency selector pill bar */
    .plCurrBar {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .plCurrPill {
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
    .plCurrPill.active {
        background: #4f46e5;
        color: #ffffff;
        border-color: #4f46e5;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
    }

    /* Loan Presets bar */
    .plPresetsBar {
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
    .plPresetBtn {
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
    .plPresetBtn.active {
        background: #ffffff;
        color: #4f46e5;
        box-shadow: 0 3px 10px rgba(79, 70, 229, 0.12);
    }

    /* Form Grids */
    .plFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 20px;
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
    .plField small {
        font-size: 11px;
        color: #94a3b8;
    }
    .plInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
        transition: all 0.2s ease;
    }
    .plInput:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }
    select.plInput {
        cursor: pointer;
    }

    .sectionTitle {
        font-size: 14.5px;
        font-weight: 800;
        color: #1e293b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 14px;
        padding-bottom: 6px;
        border-bottom: 2px solid #f1f5f9;
    }

    /* Hero Banner */
    .plHeroCard {
        background: linear-gradient(135deg, #1e1b4b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 26px 28px;
        color: #ffffff;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }
    .plHeroCard::after {
        content: "";
        position: absolute;
        top: -40px;
        right: -40px;
        width: 150px;
        height: 150px;
        background: radial-gradient(circle, rgba(99, 102, 241, 0.3) 0%, transparent 70%);
        border-radius: 50%;
    }
    .resPlBig {
        font-size: 44px;
        font-weight: 900;
        color: #818cf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 4px;
    }
    .resPlSub {
        font-size: 13.5px;
        color: #cbd5e1;
        font-weight: 500;
    }

    /* Metrics Grid */
    .plStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .plStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px 18px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .plStatBox.highlight {
        background: #eef2ff;
        border-color: #c7d2fe;
    }
    .plStatLbl {
        font-size: 11.5px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 6px;
    }
    .plStatVal {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }
    .plStatSub {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 4px;
    }

    /* Term Comparison Table */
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
    .compareTable tr.activeRow {
        background: #eef2ff;
        font-weight: 700;
    }

    /* Schedule Table */
    .plTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-top: 16px;
        max-height: 400px;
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
        border-bottom: 2px solid #cbd5e1;
    }
    .plTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }
    .plTable tr:hover {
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

    @media (max-width: 640px) {
        .plCalcTitle { font-size: 26px; }
        .resPlBig { font-size: 36px; }
        .plFormGrid { grid-template-columns: 1fr; }
        .plStatsGrid { grid-template-columns: 1fr; }
    }
</style>

<div class="container py-4">
    <div class="plCalcWrap">
        <!-- Header -->
        <div class="plCalcHeader">
            <div class="plCalcBadge">
                <i class="fas fa-hand-holding-dollar"></i> Unsecured Financing & Loan Payoff Engine
            </div>
            <h1 class="plCalcTitle">Personal Loan Calculator</h1>
            <p class="plCalcSub">
                Calculate your monthly personal loan payment, evaluate upfront origination fees and true APR, simulate extra monthly payments to accelerate payoff, and view complete amortization schedules.
            </p>
        </div>

        <!-- Currency Selector -->
        <div class="plCurrBar">
            <button type="button" class="plCurrPill active" data-curr="$" onclick="setCurrency('$', 'USD')">$ (USD / CAD / AUD)</button>
            <button type="button" class="plCurrPill" data-curr="€" onclick="setCurrency('€', 'EUR')">€ (EUR)</button>
            <button type="button" class="plCurrPill" data-curr="£" onclick="setCurrency('£', 'GBP')">£ (GBP)</button>
            <button type="button" class="plCurrPill" data-curr="₹" onclick="setCurrency('₹', 'INR')">₹ (INR)</button>
            <button type="button" class="plCurrPill" data-curr="AED " onclick="setCurrency('AED ', 'AED')">AED (Dirham)</button>
            <button type="button" class="plCurrPill" data-curr="C$" onclick="setCurrency('C$', 'CAD')">C$ (CAD)</button>
            <button type="button" class="plCurrPill" data-curr="A$" onclick="setCurrency('A$', 'AUD')">A$ (AUD)</button>
        </div>

        <!-- Presets -->
        <div class="plPresetsBar">
            <button type="button" class="plPresetBtn active" onclick="applyPreset('debt', this)">
                <i class="fas fa-credit-card me-1 text-primary"></i> Debt Consolidation ($15k / 36m)
            </button>
            <button type="button" class="plPresetBtn" onclick="applyPreset('home', this)">
                <i class="fas fa-tools me-1 text-primary"></i> Home Improvement ($25k / 60m)
            </button>
            <button type="button" class="plPresetBtn" onclick="applyPreset('major', this)">
                <i class="fas fa-bag-shopping me-1 text-primary"></i> Major Expense ($10k / 24m)
            </button>
            <button type="button" class="plPresetBtn" onclick="applyPreset('small', this)">
                <i class="fas fa-money-bill me-1 text-primary"></i> Small Personal ($5k / 12m)
            </button>
        </div>

        <div class="plCalcCard">
            <!-- 1. Loan Parameters -->
            <div class="sectionTitle">
                <i class="fas fa-file-invoice-dollar text-primary"></i> 1. Loan Terms & Financing Details
            </div>
            <div class="plFormGrid">
                <div class="plField">
                    <label for="plAmount">Loan Amount (<span class="currSym">$</span>)</label>
                    <input type="number" id="plAmount" class="plInput" value="15000" min="500" step="500" oninput="recalcLoan()">
                    <small>Total borrowed principal</small>
                </div>

                <div class="plField">
                    <label for="plRate">Interest Rate (% p.a.)</label>
                    <input type="number" id="plRate" class="plInput" value="11.5" min="0.1" max="40" step="0.1" oninput="recalcLoan()">
                    <small>Annual nominal interest rate</small>
                </div>

                <div class="plField">
                    <label for="plMonths">Loan Term</label>
                    <select id="plMonths" class="plInput" onchange="recalcLoan()">
                        <option value="12">12 Months (1 Year)</option>
                        <option value="24">24 Months (2 Years)</option>
                        <option value="36" selected>36 Months (3 Years)</option>
                        <option value="48">48 Months (4 Years)</option>
                        <option value="60">60 Months (5 Years)</option>
                        <option value="72">72 Months (6 Years)</option>
                        <option value="84">84 Months (7 Years)</option>
                    </select>
                    <small>Standard repayment duration</small>
                </div>
            </div>

            <!-- 2. Fees & Extra Payments -->
            <div class="sectionTitle">
                <i class="fas fa-sliders text-primary"></i> 2. Lender Fees & Accelerated Payoff Options
            </div>
            <div class="plFormGrid">
                <div class="plField">
                    <label for="plOrigFee">Origination Fee (%)</label>
                    <input type="number" id="plOrigFee" class="plInput" value="3.0" min="0" max="15" step="0.5" oninput="recalcLoan()">
                    <small>Upfront fee deducted from disbursement</small>
                </div>

                <div class="plField">
                    <label for="plExtraMonthly">Extra Monthly Payment (<span class="currSym">$</span>)</label>
                    <input type="number" id="plExtraMonthly" class="plInput" value="0" min="0" step="25" oninput="recalcLoan()">
                    <small>Additional principal payment per month</small>
                </div>

                <div class="plField">
                    <label for="plCreditScore">Estimated Credit Profile</label>
                    <select id="plCreditScore" class="plInput" onchange="suggestRateByCredit()">
                        <option value="custom">Custom Rate (Entered Above)</option>
                        <option value="excellent">Excellent (760-850) &bull; ~7.5% - 10.5%</option>
                        <option value="good" selected>Good (700-759) &bull; ~11.0% - 14.5%</option>
                        <option value="fair">Fair (640-699) &bull; ~15.0% - 21.0%</option>
                        <option value="poor">Needs Work (&lt;640) &bull; ~22.0% - 32.0%</option>
                    </select>
                    <small>Helps estimate representative rates</small>
                </div>
            </div>

            <!-- Hero Result Banner -->
            <div class="plHeroCard">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <div class="text-uppercase tracking-wider text-indigo-300 fw-bold" style="font-size: 13px;">
                            Monthly Loan Payment
                        </div>
                        <div class="resPlBig" id="heroMonthlyPay">$494.87 / mo</div>
                        <div class="resPlSub" id="heroSubText">Total 36 payments of $494.87</div>
                    </div>
                    <div class="text-end">
                        <div class="text-secondary text-sm fw-bold">EFFECTIVE APR</div>
                        <div class="h3 fw-bold text-white mb-0" id="heroApr">13.68%</div>
                        <div class="text-xs text-muted">Includes 3.0% origination fee</div>
                    </div>
                </div>
            </div>

            <!-- Metrics Summary Grid -->
            <div class="plStatsGrid">
                <div class="plStatBox highlight">
                    <div class="plStatLbl">Net Cash Disbursed</div>
                    <div class="plStatVal text-success" id="stNetPayout">$14,550.00</div>
                    <div class="plStatSub" id="stOrigFeeVal">Deducted fee: $450.00 (3.0%)</div>
                </div>
                <div class="plStatBox">
                    <div class="plStatLbl">Total Interest Paid</div>
                    <div class="plStatVal text-primary" id="stTotalInterest">$2,815.32</div>
                    <div class="plStatSub" id="stInterestPercent">18.8% of loan amount</div>
                </div>
                <div class="plStatBox">
                    <div class="plStatLbl">Total Loan Repayment</div>
                    <div class="plStatVal" id="stTotalRepaid">$17,815.32</div>
                    <div class="plStatSub">Principal + total interest</div>
                </div>
                <div class="plStatBox" id="boxPayoffBox">
                    <div class="plStatLbl">Payoff Timeline</div>
                    <div class="plStatVal text-dark" id="stPayoffTime">36 Months</div>
                    <div class="plStatSub" id="stPayoffSavings">No extra payment applied</div>
                </div>
            </div>

            <!-- Multi-Term Comparison Table -->
            <div class="mt-4">
                <h5 class="fw-bold text-dark mb-2"><i class="fas fa-table-columns me-2 text-primary"></i>Compare Loan Terms (12 to 84 Months)</h5>
                <p class="text-muted small mb-3">See how extending or shortening your personal loan term impacts monthly affordability and total finance costs.</p>
                <div class="table-responsive">
                    <table class="compareTable">
                        <thead>
                            <tr>
                                <th>Term Duration</th>
                                <th>Monthly Payment</th>
                                <th>Total Interest</th>
                                <th>Total Cost (Repaid)</th>
                                <th>Effective APR</th>
                            </tr>
                        </thead>
                        <tbody id="termCompareBody">
                            <!-- Populated dynamically -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Amortization Schedule Table -->
            <div class="mt-4">
                <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                    <h5 class="fw-bold text-dark mb-0"><i class="fas fa-calendar-days me-2 text-primary"></i>Monthly Amortization Schedule</h5>
                    <span class="badge bg-secondary" id="schedBadge">36 Months</span>
                </div>
                <div class="plTableWrap">
                    <table class="plTable">
                        <thead>
                            <tr>
                                <th>Month #</th>
                                <th>Payment</th>
                                <th>Principal Paid</th>
                                <th>Interest Paid</th>
                                <th>Extra Paid</th>
                                <th>Remaining Balance</th>
                            </tr>
                        </thead>
                        <tbody id="plScheduleBody">
                            <!-- Populated dynamically -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Editorial & Educational Content -->
        <div class="editorialSection">
            <h2>Understanding Personal Loans: Payments, APR & Total Cost</h2>
            <p>
                A <strong>personal loan</strong> is an unsecured, fixed-rate installment loan provided by banks, credit unions, and online lenders. Unlike home mortgages or auto loans, personal loans do not require collateral, making them popular for debt consolidation, emergency home renovations, and major life expenses. Because they are unsecured, lenders evaluate your credit score, income, and debt-to-income (DTI) ratio when determining your interest rate.
            </p>

            <h3>1. Personal Loan Payment Formula</h3>
            <p>Personal loan payments are calculated using standard monthly amortization formulas:</p>
            <p style="background: #f8fafc; border-left: 4px solid #4f46e5; padding: 12px 18px; font-family: monospace; font-size: 14px;">
                M = P &times; [ r(1 + r)<sup>n</sup> ] / [ (1 + r)<sup>n</sup> - 1 ]
            </p>
            <p>Where:</p>
            <ul>
                <li><strong>M:</strong> Fixed monthly installment payment.</li>
                <li><strong>P:</strong> Principal loan amount borrowed.</li>
                <li><strong>r:</strong> Monthly interest rate (annual nominal rate divided by 12).</li>
                <li><strong>n:</strong> Total number of monthly payments (term in months).</li>
            </ul>

            <h3>2. Interest Rate vs. Annual Percentage Rate (APR)</h3>
            <p>
                Many borrowers confuse the stated interest rate with the <strong>Annual Percentage Rate (APR)</strong>:
            </p>
            <ul>
                <li><strong>Interest Rate:</strong> The percentage cost of borrowing the principal balance per year, excluding fees.</li>
                <li><strong>Origination Fee:</strong> An upfront processing fee (typically between 1% and 8%) charged by lenders. If you borrow \$15,000 with a 3% origination fee (\$450), the lender deducts \$450 upfront, depositing \$14,550 into your bank account while requiring you to repay the full \$15,000 principal plus interest.</li>
                <li><strong>APR:</strong> Combines your interest rate, origination fee, and repayment term into a standardized annualized figure. Because you receive less cash in hand, the true APR is always higher than the nominal interest rate.</li>
            </ul>

            <h3>3. How Extra Monthly Payments Accelerate Payoff</h3>
            <p>
                Because personal loans generally carry no prepayment penalties, applying even an extra \$50 to \$150 toward principal each month can dramatically reduce total interest paid and shave months or years off your debt burden. Each additional dollar paid goes directly toward lowering the outstanding principal balance, immediately decreasing future interest accrual.
            </p>

            <h3>Frequently Asked Questions (FAQs)</h3>
            <div class="mt-3">
                <h4 class="h6 fw-bold text-dark mb-1">What is a good personal loan interest rate?</h4>
                <p class="small text-muted mb-3">
                    As a general rule, borrowers with excellent credit (760+) can secure personal loan rates between 7% and 11%. Borrowers with good credit (700-759) average 11% to 15%, while fair or average credit profiles typically fall between 16% and 22%.
                </p>

                <h4 class="h6 fw-bold text-dark mb-1">Are personal loan interest payments tax-deductible?</h4>
                <p class="small text-muted mb-3">
                    In most cases, personal loan interest is not tax-deductible for personal, family, or living expenses. However, if the personal loan is used exclusively for qualified business expenses or eligible capital home improvements, you may be able to claim a deduction—consult your CPA or tax professional.
                </p>

                <h4 class="h6 fw-bold text-dark mb-1">How does debt consolidation with a personal loan help?</h4>
                <p class="small text-muted mb-0">
                    If you carry high-interest credit card debt (often 20% to 28% APR), consolidating multiple balances into a single personal loan at 10% to 14% APR can cut your monthly interest charges in half, establish a definite payoff date, and simplify your finances into one single monthly payment.
                </p>
            </div>
        </div>
    </div>
</div>

<script>
let currentCurr = '$';

function setCurrency(symbol, code) {
    currentCurr = symbol;
    document.querySelectorAll('.plCurrPill').forEach(pill => {
        pill.classList.toggle('active', pill.getAttribute('data-curr') === symbol);
    });
    document.querySelectorAll('.currSym').forEach(span => {
        span.textContent = symbol;
    });
    recalcLoan();
}

function fmtCurr(val) {
    const num = isNaN(val) ? 0 : val;
    return currentCurr + num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function applyPreset(type, btn) {
    document.querySelectorAll('.plPresetBtn').forEach(b => b.classList.remove('active'));
    if (btn) btn.classList.add('active');

    if (type === 'debt') {
        document.getElementById('plAmount').value = 15000;
        document.getElementById('plRate').value = 11.5;
        document.getElementById('plMonths').value = 36;
        document.getElementById('plOrigFee').value = 3.0;
        document.getElementById('plCreditScore').value = 'good';
    } else if (type === 'home') {
        document.getElementById('plAmount').value = 25000;
        document.getElementById('plRate').value = 9.5;
        document.getElementById('plMonths').value = 60;
        document.getElementById('plOrigFee').value = 2.0;
        document.getElementById('plCreditScore').value = 'excellent';
    } else if (type === 'major') {
        document.getElementById('plAmount').value = 10000;
        document.getElementById('plRate').value = 13.0;
        document.getElementById('plMonths').value = 24;
        document.getElementById('plOrigFee').value = 3.5;
        document.getElementById('plCreditScore').value = 'good';
    } else if (type === 'small') {
        document.getElementById('plAmount').value = 5000;
        document.getElementById('plRate').value = 16.5;
        document.getElementById('plMonths').value = 12;
        document.getElementById('plOrigFee').value = 4.0;
        document.getElementById('plCreditScore').value = 'fair';
    }
    recalcLoan();
}

function suggestRateByCredit() {
    const score = document.getElementById('plCreditScore').value;
    if (score === 'excellent') {
        document.getElementById('plRate').value = 8.99;
    } else if (score === 'good') {
        document.getElementById('plRate').value = 11.99;
    } else if (score === 'fair') {
        document.getElementById('plRate').value = 17.50;
    } else if (score === 'poor') {
        document.getElementById('plRate').value = 26.99;
    }
    recalcLoan();
}

// Exact numerical IRR solver for APR with upfront fee
function solveAPR(netDisbursed, monthlyPayment, months) {
    if (netDisbursed <= 0 || monthlyPayment <= 0 || months <= 0) return 0;
    
    let low = 0.00001;
    let high = 2.0; // up to 200% annual
    let apr = 0.1;

    for (let iter = 0; iter < 40; iter++) {
        const mid = (low + high) / 2;
        const r = mid / 12;
        // Present value of annuity: PMT * (1 - (1+r)^-n) / r
        const pv = monthlyPayment * (1 - Math.pow(1 + r, -months)) / r;
        if (Math.abs(pv - netDisbursed) < 0.01) {
            apr = mid;
            break;
        }
        if (pv > netDisbursed) {
            low = mid;
        } else {
            high = mid;
        }
        apr = mid;
    }
    return (apr * 100).toFixed(2);
}

function recalcLoan() {
    const amount = parseFloat(document.getElementById('plAmount').value) || 0;
    const ratePct = parseFloat(document.getElementById('plRate').value) || 0;
    const months = parseInt(document.getElementById('plMonths').value, 10) || 36;
    const origFeePct = parseFloat(document.getElementById('plOrigFee').value) || 0;
    const extraMonthly = parseFloat(document.getElementById('plExtraMonthly').value) || 0;

    const origFeeDollar = amount * (origFeePct / 100);
    const netDisbursed = Math.max(0, amount - origFeeDollar);

    const r = (ratePct / 100) / 12;

    let baseMonthlyPayment = 0;
    if (r === 0) {
        baseMonthlyPayment = amount / months;
    } else {
        const pow = Math.pow(1 + r, months);
        baseMonthlyPayment = (amount * r * pow) / (pow - 1);
    }

    const totalBaseRepaid = baseMonthlyPayment * months;
    const totalBaseInterest = Math.max(0, totalBaseRepaid - amount);
    const calculatedApr = solveAPR(netDisbursed, baseMonthlyPayment, months);

    // Amortization Schedule with optional extra monthly payments
    let balance = amount;
    let actualMonths = 0;
    let actualTotalInterest = 0;
    let actualTotalRepaid = 0;
    const scheduleRows = [];

    const effectiveMonthly = baseMonthlyPayment + extraMonthly;

    while (balance > 0.01 && actualMonths < 600) {
        actualMonths++;
        const mInterest = balance * r;
        let mPrincipal = baseMonthlyPayment - mInterest;
        let mExtra = extraMonthly;

        if (mPrincipal + mExtra > balance) {
            const needed = balance - mPrincipal;
            if (needed > 0) {
                mExtra = needed;
            } else {
                mExtra = 0;
                mPrincipal = balance;
            }
        }

        const totalPayThisMonth = mPrincipal + mInterest + mExtra;
        balance = Math.max(0, balance - (mPrincipal + mExtra));
        actualTotalInterest += mInterest;
        actualTotalRepaid += totalPayThisMonth;

        scheduleRows.push({
            month: actualMonths,
            payment: totalPayThisMonth,
            principal: mPrincipal,
            interest: mInterest,
            extra: mExtra,
            balance: balance
        });
    }

    // Hero banner update
    document.getElementById('heroMonthlyPay').textContent = `${fmtCurr(baseMonthlyPayment)} / mo`;
    if (extraMonthly > 0) {
        document.getElementById('heroSubText').textContent = `Base payment ${fmtCurr(baseMonthlyPayment)} + ${fmtCurr(extraMonthly)} extra = ${fmtCurr(effectiveMonthly)}/mo`;
    } else {
        document.getElementById('heroSubText').textContent = `Total ${months} payments of ${fmtCurr(baseMonthlyPayment)}`;
    }
    document.getElementById('heroApr').textContent = `${calculatedApr}%`;

    // Metrics grid update
    document.getElementById('stNetPayout').textContent = fmtCurr(netDisbursed);
    document.getElementById('stOrigFeeVal').textContent = `Deducted fee: ${fmtCurr(origFeeDollar)} (${origFeePct}%)`;

    document.getElementById('stTotalInterest').textContent = fmtCurr(actualTotalInterest);
    const intPct = amount > 0 ? ((actualTotalInterest / amount) * 100).toFixed(1) : '0.0';
    document.getElementById('stInterestPercent').textContent = `${intPct}% of loan principal`;

    document.getElementById('stTotalRepaid').textContent = fmtCurr(actualTotalRepaid);

    if (extraMonthly > 0) {
        const monthsSaved = months - actualMonths;
        const interestSaved = Math.max(0, totalBaseInterest - actualTotalInterest);
        document.getElementById('stPayoffTime').textContent = `${actualMonths} Months`;
        document.getElementById('stPayoffSavings').textContent = `Saved ${monthsSaved} mo & ${fmtCurr(interestSaved)} interest!`;
        document.getElementById('stPayoffSavings').className = 'plStatSub text-success fw-bold';
    } else {
        document.getElementById('stPayoffTime').textContent = `${months} Months`;
        document.getElementById('stPayoffSavings').textContent = 'No extra payment applied';
        document.getElementById('stPayoffSavings').className = 'plStatSub text-muted';
    }

    // Comparison Table (12, 24, 36, 48, 60, 72, 84 months)
    const terms = [12, 24, 36, 48, 60, 72, 84];
    let compareHtml = '';
    terms.forEach(t => {
        const isActive = t === months;
        let pmt = 0;
        if (r === 0) {
            pmt = amount / t;
        } else {
            const pow = Math.pow(1 + r, t);
            pmt = (amount * r * pow) / (pow - 1);
        }
        const repaid = pmt * t;
        const intVal = Math.max(0, repaid - amount);
        const aprVal = solveAPR(netDisbursed, pmt, t);

        compareHtml += `
            <tr class="${isActive ? 'activeRow' : ''}">
                <td><strong>${t} Months (${(t/12).toFixed(t % 12 === 0 ? 0 : 1)} Yrs)</strong> ${isActive ? '<span class="badge bg-primary ms-1">Selected</span>' : ''}</td>
                <td class="fw-bold">${fmtCurr(pmt)}</td>
                <td class="text-primary">${fmtCurr(intVal)}</td>
                <td>${fmtCurr(repaid)}</td>
                <td>${aprVal}%</td>
            </tr>
        `;
    });
    document.getElementById('termCompareBody').innerHTML = compareHtml;

    // Amortization Table
    document.getElementById('schedBadge').textContent = `${actualMonths} Months (${scheduleRows.length} payments)`;
    let schedHtml = '';
    scheduleRows.forEach(row => {
        schedHtml += `
            <tr>
                <td><strong>#${row.month}</strong></td>
                <td>${fmtCurr(row.payment)}</td>
                <td class="text-primary fw-bold">${fmtCurr(row.principal)}</td>
                <td class="text-danger">${fmtCurr(row.interest)}</td>
                <td class="text-success">${row.extra > 0 ? '+' + fmtCurr(row.extra) : '-'}</td>
                <td class="fw-bold text-dark">${fmtCurr(row.balance)}</td>
            </tr>
        `;
    });
    document.getElementById('plScheduleBody').innerHTML = schedHtml;
}

document.addEventListener('DOMContentLoaded', () => {
    recalcLoan();
});
</script>
@endsection