@extends('layouts.app', ['title' => 'Budget Calculator - 50/30/20 Monthly Personal Budget Planner & Expense Tracker', 'platforms' => $platforms])

@section('content')
<style>
    .budgetCalcWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .budgetCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .budgetCalcBadge {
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
    .budgetCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .budgetCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 720px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .budgetCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Currency selector pill bar */
    .budgetCurrBar {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .budgetCurrPill {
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
    .budgetCurrPill.active {
        background: #059669;
        color: #ffffff;
        border-color: #059669;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);
    }

    /* Strategy Presets bar */
    .budgetPresetsBar {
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
    .budgetPresetBtn {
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
    .budgetPresetBtn.active {
        background: #ffffff;
        color: #059669;
        box-shadow: 0 3px 10px rgba(5, 150, 105, 0.12);
    }

    /* 3-Column Expense Categorization */
    .budgetColGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 18px;
        margin-bottom: 20px;
    }
    .budgetCol {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 18px;
    }
    .budgetCol.needs { background: #f0fdf4; border-color: #bbf7d0; }
    .budgetCol.wants { background: #fefce8; border-color: #fef08a; }
    .budgetCol.savings { background: #eff6ff; border-color: #bfdbfe; }

    .budgetColTitle {
        font-size: 14.5px;
        font-weight: 800;
        margin-bottom: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-bottom: 8px;
        border-bottom: 2px solid rgba(0,0,0,0.06);
    }
    .budgetColTitle.needs { color: #15803d; }
    .budgetColTitle.wants { color: #a16207; }
    .budgetColTitle.savings { color: #1d4ed8; }

    .budgetField {
        display: flex;
        flex-direction: column;
        gap: 4px;
        margin-bottom: 12px;
    }
    .budgetField:last-child {
        margin-bottom: 0;
    }
    .budgetField label {
        font-size: 12px;
        font-weight: 700;
        color: #334155;
    }
    .budgetInput {
        padding: 8px 12px;
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
        transition: all 0.2s ease;
    }
    .budgetInput:focus {
        outline: none;
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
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
    .budgetHeroCard {
        background: linear-gradient(135deg, #064e3b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 26px 28px;
        color: #ffffff;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }
    .budgetHeroCard::after {
        content: "";
        position: absolute;
        top: -40px;
        right: -40px;
        width: 150px;
        height: 150px;
        background: radial-gradient(circle, rgba(52, 211, 153, 0.25) 0%, transparent 70%);
        border-radius: 50%;
    }
    .resBudgetBig {
        font-size: 44px;
        font-weight: 900;
        color: #34d399;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 4px;
    }
    .resBudgetSub {
        font-size: 13.5px;
        color: #a7f3d0;
        font-weight: 500;
    }

    /* Visual 50/30/20 Progress Bar */
    .budgetBarWrap {
        margin: 20px 0;
        background: #f1f5f9;
        border-radius: 12px;
        overflow: hidden;
        height: 28px;
        display: flex;
        border: 1px solid #cbd5e1;
    }
    .barNeeds {
        background: #10b981;
        color: #ffffff;
        font-size: 12px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: width 0.3s ease;
    }
    .barWants {
        background: #f59e0b;
        color: #ffffff;
        font-size: 12px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: width 0.3s ease;
    }
    .barSavings {
        background: #3b82f6;
        color: #ffffff;
        font-size: 12px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: width 0.3s ease;
    }

    /* Metrics Grid */
    .budgetStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .budgetStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px 18px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .budgetStatLbl {
        font-size: 11.5px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 6px;
    }
    .budgetStatVal {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }
    .budgetStatSub {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 4px;
    }

    /* Budget Breakdown Receipt */
    .receiptCard {
        background: #ffffff;
        border: 1px dashed #cbd5e1;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .receiptRow {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13.5px;
    }
    .receiptRow:last-child {
        border-bottom: none;
        padding-top: 12px;
        font-weight: 800;
        font-size: 15px;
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
        .budgetCalcTitle { font-size: 26px; }
        .resBudgetBig { font-size: 36px; }
        .budgetColGrid { grid-template-columns: 1fr; }
        .budgetStatsGrid { grid-template-columns: 1fr; }
    }
</style>

<div class="container py-4">
    <div class="budgetCalcWrap">
        <!-- Header -->
        <div class="budgetCalcHeader">
            <div class="budgetCalcBadge">
                <i class="fas fa-wallet"></i> Personal Financial Planning &amp; Cash-Flow Engine
            </div>
            <h1 class="budgetCalcTitle">Budget Calculator</h1>
            <p class="budgetCalcSub">
                Master your personal cash flow using the proven 50/30/20 budgeting rule. Track net monthly income, categorize essential Needs, discretionary Wants, and future Savings, and instantly identify your remaining surplus.
            </p>
        </div>

        <!-- Currency Selector -->
        <div class="budgetCurrBar">
            <button type="button" class="budgetCurrPill active" data-curr="$" onclick="setCurrency('$', 'USD')">$ (USD / CAD / AUD)</button>
            <button type="button" class="budgetCurrPill" data-curr="€" onclick="setCurrency('€', 'EUR')">€ (EUR)</button>
            <button type="button" class="budgetCurrPill" data-curr="£" onclick="setCurrency('£', 'GBP')">£ (GBP)</button>
            <button type="button" class="budgetCurrPill" data-curr="₹" onclick="setCurrency('₹', 'INR')">₹ (INR)</button>
            <button type="button" class="budgetCurrPill" data-curr="AED " onclick="setCurrency('AED ', 'AED')">AED (Dirham)</button>
            <button type="button" class="budgetCurrPill" data-curr="C$" onclick="setCurrency('C$', 'CAD')">C$ (CAD)</button>
            <button type="button" class="budgetCurrPill" data-curr="A$" onclick="setCurrency('A$', 'AUD')">A$ (AUD)</button>
        </div>

        <!-- Strategy Presets -->
        <div class="budgetPresetsBar">
            <button type="button" class="budgetPresetBtn active" onclick="applyPreset('50_30_20', this)">
                <i class="fas fa-chart-pie me-1 text-success"></i> Balanced 50/30/20 Rule
            </button>
            <button type="button" class="budgetPresetBtn" onclick="applyPreset('70_20_10', this)">
                <i class="fas fa-layer-group me-1 text-success"></i> High-Expense 70/20/10 Rule
            </button>
            <button type="button" class="budgetPresetBtn" onclick="applyPreset('aggressive_save', this)">
                <i class="fas fa-piggy-bank me-1 text-success"></i> Aggressive FIRE Saver (40/20/40)
            </button>
            <button type="button" class="budgetPresetBtn" onclick="applyPreset('student_early', this)">
                <i class="fas fa-graduation-cap me-1 text-success"></i> Starter / Single Earner ($3.5k)
            </button>
        </div>

        <div class="budgetCalcCard">
            <!-- 1. Net Income -->
            <div class="sectionTitle">
                <i class="fas fa-money-bill-wave text-success"></i> 1. Monthly Take-Home (Net) Income
            </div>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="budgetField">
                        <label for="primaryIncome">Primary Take-Home Salary (<span class="currSym">$</span> / mo)</label>
                        <input type="number" id="primaryIncome" class="budgetInput" value="5000" min="0" step="100" oninput="recalcBudget()">
                        <small class="text-muted">Net pay deposited in your bank account</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="budgetField">
                        <label for="secondaryIncome">Side Hustle, Bonus &amp; Investments (<span class="currSym">$</span> / mo)</label>
                        <input type="number" id="secondaryIncome" class="budgetInput" value="500" min="0" step="50" oninput="recalcBudget()">
                        <small class="text-muted">Secondary income, dividends, or freelance</small>
                    </div>
                </div>
            </div>

            <!-- 2. Categorized Expenses -->
            <div class="sectionTitle">
                <i class="fas fa-receipt text-success"></i> 2. Categorized Monthly Expenses
            </div>
            <div class="budgetColGrid">
                <!-- Column 1: Needs (50%) -->
                <div class="budgetCol needs">
                    <div class="budgetColTitle needs">
                        <span><i class="fas fa-house-chimney me-1"></i> Essential Needs (50%)</span>
                        <span id="badgeNeedsTotal" class="badge bg-success">$2,750</span>
                    </div>

                    <div class="budgetField">
                        <label for="expRent">Rent / Mortgage</label>
                        <input type="number" id="expRent" class="budgetInput" value="1600" min="0" step="50" oninput="recalcBudget()">
                    </div>
                    <div class="budgetField">
                        <label for="expGroceries">Groceries &amp; Household</label>
                        <input type="number" id="expGroceries" class="budgetInput" value="450" min="0" step="25" oninput="recalcBudget()">
                    </div>
                    <div class="budgetField">
                        <label for="expUtilities">Utilities, Water &amp; Internet</label>
                        <input type="number" id="expUtilities" class="budgetInput" value="220" min="0" step="10" oninput="recalcBudget()">
                    </div>
                    <div class="budgetField">
                        <label for="expCar">Car Payment, Fuel &amp; Transit</label>
                        <input type="number" id="expCar" class="budgetInput" value="320" min="0" step="25" oninput="recalcBudget()">
                    </div>
                    <div class="budgetField">
                        <label for="expInsurance">Health, Auto &amp; Life Insurance</label>
                        <input type="number" id="expInsurance" class="budgetInput" value="160" min="0" step="10" oninput="recalcBudget()">
                    </div>
                </div>

                <!-- Column 2: Wants (30%) -->
                <div class="budgetCol wants">
                    <div class="budgetColTitle wants">
                        <span><i class="fas fa-utensils me-1"></i> Lifestyle Wants (30%)</span>
                        <span id="badgeWantsTotal" class="badge bg-warning text-dark">$1,650</span>
                    </div>

                    <div class="budgetField">
                        <label for="expDining">Dining Out &amp; Coffee</label>
                        <input type="number" id="expDining" class="budgetInput" value="400" min="0" step="25" oninput="recalcBudget()">
                    </div>
                    <div class="budgetField">
                        <label for="expEntertainment">Entertainment, Shows &amp; Hobbies</label>
                        <input type="number" id="expEntertainment" class="budgetInput" value="250" min="0" step="25" oninput="recalcBudget()">
                    </div>
                    <div class="budgetField">
                        <label for="expShopping">Shopping, Apparel &amp; Tech</label>
                        <input type="number" id="expShopping" class="budgetInput" value="200" min="0" step="25" oninput="recalcBudget()">
                    </div>
                    <div class="budgetField">
                        <label for="expSubscriptions">Streaming &amp; Subscriptions</label>
                        <input type="number" id="expSubscriptions" class="budgetInput" value="65" min="0" step="5" oninput="recalcBudget()">
                    </div>
                    <div class="budgetField">
                        <label for="expTravel">Vacations &amp; Weekend Getaways</label>
                        <input type="number" id="expTravel" class="budgetInput" value="200" min="0" step="25" oninput="recalcBudget()">
                    </div>
                </div>

                <!-- Column 3: Savings & Debt (20%) -->
                <div class="budgetCol savings">
                    <div class="budgetColTitle savings">
                        <span><i class="fas fa-vault me-1"></i> Savings &amp; Debt (20%)</span>
                        <span id="badgeSavingsTotal" class="badge bg-primary">$1,100</span>
                    </div>

                    <div class="budgetField">
                        <label for="expEmergency">Emergency Fund / Cash Savings</label>
                        <input type="number" id="expEmergency" class="budgetInput" value="350" min="0" step="50" oninput="recalcBudget()">
                    </div>
                    <div class="budgetField">
                        <label for="expInvesting">Brokerage, IRA &amp; Investments</label>
                        <input type="number" id="expInvesting" class="budgetInput" value="450" min="0" step="50" oninput="recalcBudget()">
                    </div>
                    <div class="budgetField">
                        <label for="expDebtExtra">Extra Debt Payoff (Credit Card/Loans)</label>
                        <input type="number" id="expDebtExtra" class="budgetInput" value="200" min="0" step="25" oninput="recalcBudget()">
                    </div>
                    <div class="budgetField">
                        <label for="expGoals">Specific Goals (House/Wedding/Car)</label>
                        <input type="number" id="expGoals" class="budgetInput" value="100" min="0" step="25" oninput="recalcBudget()">
                    </div>
                </div>
            </div>

            <!-- Hero Result Banner -->
            <div class="budgetHeroCard">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <div class="text-uppercase tracking-wider text-emerald-300 fw-bold" style="font-size: 13px;">
                            Net Monthly Budget Surplus / Deficit
                        </div>
                        <div class="resBudgetBig" id="heroSurplus">+$535.00 / mo</div>
                        <div class="resBudgetSub" id="heroSurplusSub">Unassigned buffer cash flow remaining</div>
                    </div>
                    <div class="text-end">
                        <div class="text-emerald-200 text-sm fw-bold">TOTAL MONTHLY INCOME</div>
                        <div class="h3 fw-bold text-white mb-0" id="heroTotalIncome">$5,500.00</div>
                        <div class="text-xs text-emerald-200" id="heroAnnualIncome">$66,000 / year</div>
                    </div>
                </div>
            </div>

            <!-- Visual 50/30/20 Ratio Progress Bar -->
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="small fw-bold text-dark">Actual Budget Distribution vs. 50/30/20 Target</span>
                <span class="small text-muted" id="distSummary">Needs: 50% &bull; Wants: 20% &bull; Savings: 20% &bull; Free: 10%</span>
            </div>
            <div class="budgetBarWrap">
                <div class="barNeeds" id="barNeeds" style="width: 50%;">Needs 50%</div>
                <div class="barWants" id="barWants" style="width: 20%;">Wants 20%</div>
                <div class="barSavings" id="barSavings" style="width: 20%;">Savings 20%</div>
            </div>

            <!-- Metrics Summary Grid -->
            <div class="budgetStatsGrid">
                <div class="budgetStatBox">
                    <div class="budgetStatLbl">Essential Needs</div>
                    <div class="budgetStatVal text-success" id="stNeedsVal">$2,750.00</div>
                    <div class="budgetStatSub" id="stNeedsTarget">Target 50%: $2,750.00</div>
                </div>
                <div class="budgetStatBox">
                    <div class="budgetStatLbl">Lifestyle Wants</div>
                    <div class="budgetStatVal text-warning" id="stWantsVal">$1,115.00</div>
                    <div class="budgetStatSub" id="stWantsTarget">Target 30%: $1,650.00</div>
                </div>
                <div class="budgetStatBox">
                    <div class="budgetStatLbl">Savings &amp; Wealth</div>
                    <div class="budgetStatVal text-primary" id="stSavingsVal">$1,100.00</div>
                    <div class="budgetStatSub" id="stSavingsTarget">Target 20%: $1,100.00</div>
                </div>
                <div class="budgetStatBox">
                    <div class="budgetStatLbl">Annualized Savings</div>
                    <div class="budgetStatVal text-dark" id="stAnnualSavings">$13,200.00</div>
                    <div class="budgetStatSub" id="stSavingsRate">Savings Rate: 20.0%</div>
                </div>
            </div>

            <!-- Itemized Budget Receipt -->
            <div class="receiptCard">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-receipt me-2 text-success"></i>Monthly Budget Cash-Flow Breakdown</h5>
                    <span class="badge bg-secondary" id="badgeTotalExpenses">Total Outflow: $4,965.00</span>
                </div>
                <div class="receiptRow">
                    <span class="text-muted">Total Net Take-Home Income</span>
                    <span class="fw-bold font-monospace text-dark" id="rowNetIncome">$5,500.00</span>
                </div>
                <div class="receiptRow">
                    <span class="text-muted">Total Essential Needs (Fixed living costs)</span>
                    <span class="fw-bold font-monospace text-danger" id="rowNeedsOut">-$2,750.00</span>
                </div>
                <div class="receiptRow">
                    <span class="text-muted">Total Lifestyle Wants (Discretionary spending)</span>
                    <span class="fw-bold font-monospace text-danger" id="rowWantsOut">-$1,115.00</span>
                </div>
                <div class="receiptRow">
                    <span class="text-muted">Total Savings &amp; Debt Paydown</span>
                    <span class="fw-bold font-monospace text-primary" id="rowSavingsOut">-$1,100.00</span>
                </div>
                <div class="receiptRow">
                    <span class="fw-bold text-dark">Remaining Monthly Cash Buffer (Surplus)</span>
                    <span class="fw-bold font-monospace" style="font-size: 17px;" id="rowNetBuffer">+$535.00</span>
                </div>
            </div>
        </div>

        <!-- Editorial & Educational Content -->
        <div class="editorialSection">
            <h2>The Complete Guide to Personal Budgeting &amp; the 50/30/20 Framework</h2>
            <p>
                A <strong>personal budget</strong> is your roadmap to financial freedom. Without intentional budget tracking, discretionary lifestyle creep often consumes pay raises and bonuses, leaving little toward emergency reserves or retirement. Popularized by Senator Elizabeth Warren in her book <em>All Your Worth</em>, the <strong>50/30/20 rule</strong> is the gold-standard framework for balancing immediate comfort with future wealth.
            </p>

            <h3>1. The 50/30/20 Rule Explained</h3>
            <p>Divide your total after-tax, take-home income into three simple buckets:</p>
            <ul>
                <li>
                    <strong>50% on Essential Needs:</strong> Expenses required for basic survival and maintaining employment. Includes housing (rent or mortgage), essential groceries, utilities, basic transportation (car loan, fuel, insurance), and health premiums. If your needs exceed 50%, you may be "house-poor" or carrying oversized vehicle debt.
                </li>
                <li>
                    <strong>30% on Discretionary Wants:</strong> Upgrades that enhance your quality of life but aren't strictly necessary. Includes restaurant dining, weekend travel, gym memberships, concert tickets, designer clothes, and subscription apps (Netflix, Spotify).
                </li>
                <li>
                    <strong>20% on Savings &amp; Debt Paydown:</strong> Money directed toward future security. Includes building a 3-to-6-month emergency fund in high-yield savings, funding Roth IRAs or 401(k)s, and making accelerated principal payments against high-interest credit cards or student loans.
                </li>
            </ul>

            <h3>2. Alternative Budgeting Systems</h3>
            <ul>
                <li><strong>The 70/20/10 Rule:</strong> Designed for high-cost-of-living areas (HCOL) where rent or mortgages demand 70% for combined needs and lifestyle expenses, leaving 20% for savings and 10% for charity/investing.</li>
                <li><strong>Aggressive FIRE Saver (40/20/40):</strong> Popular among proponents of the Financial Independence, Retire Early (FIRE) movement. Keeps living costs lean to channel 40%+ into index funds and real estate.</li>
                <li><strong>Zero-Based Budgeting:</strong> Every single dollar is assigned a specific task before the month begins (Income &minus; Expenses = \$0), eliminating mindless idle spending.</li>
            </ul>

            <h3>3. How to Fix a Budget Deficit</h3>
            <p>
                If your calculator reflects a negative monthly balance (deficit), you are funding your lifestyle through high-interest credit card debt or draining savings:
            </p>
            <ul>
                <li><strong>Audit Recurring Subscriptions:</strong> Cancel unused gym memberships and streaming services to instantly reclaim \$50 to \$150/month.</li>
                <li><strong>Cook at Home:</strong> Restaurant dining and food delivery apps often cost 300% to 400% more than equivalent home-cooked meals.</li>
                <li><strong>Refinance High-Interest Debt:</strong> Consolidating credit cards or refinancing home and auto loans can slash hundreds off mandatory monthly interest payments.</li>
            </ul>

            <h3>Frequently Asked Questions (FAQs)</h3>
            <div class="mt-3">
                <h4 class="h6 fw-bold text-dark mb-1">Should 401(k) deductions be included in the 20% savings rule?</h4>
                <p class="small text-muted mb-3">
                    Yes! If your employer deducts 6% for a 401(k) directly from your gross paycheck, that counts toward your 20% savings goal. You can either budget based on your true take-home pay (and aim for 15-20% of net) or add back 401(k) deductions to your net income for total accuracy.
                </p>

                <h4 class="h6 fw-bold text-dark mb-1">How big should my emergency fund be?</h4>
                <p class="small text-muted mb-3">
                    Financial advisors recommend keeping 3 to 6 months of <em>essential needs</em> (not wants) in a liquid High-Yield Savings Account (HYSA). If your monthly needs total \$2,500, target an emergency reserve of \$7,500 to \$15,000.
                </p>

                <h4 class="h6 fw-bold text-dark mb-1">Is minimum debt payment a Need or Savings?</h4>
                <p class="small text-muted mb-0">
                    Minimum required monthly payments on debts (credit cards, student loans, auto loans) are considered <strong>Needs</strong> because failing to pay damages your credit score and invites legal collection. Any <em>extra</em> payments made above the minimum to accelerate payoff count as <strong>Savings &amp; Debt Paydown</strong>.
                </p>
            </div>
        </div>
    </div>
</div>

<script>
let currentCurr = '$';

function setCurrency(symbol, code) {
    currentCurr = symbol;
    document.querySelectorAll('.budgetCurrPill').forEach(pill => {
        pill.classList.toggle('active', pill.getAttribute('data-curr') === symbol);
    });
    document.querySelectorAll('.currSym').forEach(span => {
        span.textContent = symbol;
    });
    recalcBudget();
}

function fmtCurr(val) {
    const num = isNaN(val) ? 0 : val;
    return currentCurr + num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function applyPreset(type, btn) {
    document.querySelectorAll('.budgetPresetBtn').forEach(b => b.classList.remove('active'));
    if (btn) btn.classList.add('active');

    if (type === '50_30_20') {
        document.getElementById('primaryIncome').value = 5000;
        document.getElementById('secondaryIncome').value = 500;
        document.getElementById('expRent').value = 1600;
        document.getElementById('expGroceries').value = 450;
        document.getElementById('expUtilities').value = 220;
        document.getElementById('expCar').value = 320;
        document.getElementById('expInsurance').value = 160;
        document.getElementById('expDining').value = 400;
        document.getElementById('expEntertainment').value = 250;
        document.getElementById('expShopping').value = 200;
        document.getElementById('expSubscriptions').value = 65;
        document.getElementById('expTravel').value = 200;
        document.getElementById('expEmergency').value = 350;
        document.getElementById('expInvesting').value = 450;
        document.getElementById('expDebtExtra').value = 200;
        document.getElementById('expGoals').value = 100;
    } else if (type === '70_20_10') {
        document.getElementById('primaryIncome').value = 4200;
        document.getElementById('secondaryIncome').value = 200;
        document.getElementById('expRent').value = 1800;
        document.getElementById('expGroceries').value = 500;
        document.getElementById('expUtilities').value = 250;
        document.getElementById('expCar').value = 380;
        document.getElementById('expInsurance').value = 150;
        document.getElementById('expDining').value = 300;
        document.getElementById('expEntertainment').value = 150;
        document.getElementById('expShopping').value = 150;
        document.getElementById('expSubscriptions').value = 50;
        document.getElementById('expTravel').value = 100;
        document.getElementById('expEmergency').value = 200;
        document.getElementById('expInvesting').value = 150;
        document.getElementById('expDebtExtra').value = 90;
        document.getElementById('expGoals').value = 0;
    } else if (type === 'aggressive_save') {
        document.getElementById('primaryIncome').value = 6500;
        document.getElementById('secondaryIncome').value = 1000;
        document.getElementById('expRent').value = 1500;
        document.getElementById('expGroceries').value = 400;
        document.getElementById('expUtilities').value = 180;
        document.getElementById('expCar').value = 200;
        document.getElementById('expInsurance').value = 120;
        document.getElementById('expDining').value = 250;
        document.getElementById('expEntertainment').value = 150;
        document.getElementById('expShopping').value = 100;
        document.getElementById('expSubscriptions').value = 35;
        document.getElementById('expTravel').value = 150;
        document.getElementById('expEmergency').value = 500;
        document.getElementById('expInvesting').value = 2000;
        document.getElementById('expDebtExtra').value = 500;
        document.getElementById('expGoals').value = 500;
    } else if (type === 'student_early') {
        document.getElementById('primaryIncome').value = 3200;
        document.getElementById('secondaryIncome').value = 300;
        document.getElementById('expRent').value = 1100;
        document.getElementById('expGroceries').value = 300;
        document.getElementById('expUtilities').value = 140;
        document.getElementById('expCar').value = 180;
        document.getElementById('expInsurance').value = 100;
        document.getElementById('expDining').value = 200;
        document.getElementById('expEntertainment').value = 100;
        document.getElementById('expShopping').value = 100;
        document.getElementById('expSubscriptions').value = 30;
        document.getElementById('expTravel').value = 50;
        document.getElementById('expEmergency').value = 200;
        document.getElementById('expInvesting').value = 150;
        document.getElementById('expDebtExtra').value = 150;
        document.getElementById('expGoals').value = 0;
    }
    recalcBudget();
}

function recalcBudget() {
    const primary = parseFloat(document.getElementById('primaryIncome').value) || 0;
    const secondary = parseFloat(document.getElementById('secondaryIncome').value) || 0;
    const totalIncome = primary + secondary;

    // Needs
    const rent = parseFloat(document.getElementById('expRent').value) || 0;
    const groceries = parseFloat(document.getElementById('expGroceries').value) || 0;
    const utilities = parseFloat(document.getElementById('expUtilities').value) || 0;
    const car = parseFloat(document.getElementById('expCar').value) || 0;
    const insurance = parseFloat(document.getElementById('expInsurance').value) || 0;
    const totalNeeds = rent + groceries + utilities + car + insurance;

    // Wants
    const dining = parseFloat(document.getElementById('expDining').value) || 0;
    const entertainment = parseFloat(document.getElementById('expEntertainment').value) || 0;
    const shopping = parseFloat(document.getElementById('expShopping').value) || 0;
    const subscriptions = parseFloat(document.getElementById('expSubscriptions').value) || 0;
    const travel = parseFloat(document.getElementById('expTravel').value) || 0;
    const totalWants = dining + entertainment + shopping + subscriptions + travel;

    // Savings
    const emergency = parseFloat(document.getElementById('expEmergency').value) || 0;
    const investing = parseFloat(document.getElementById('expInvesting').value) || 0;
    const debtExtra = parseFloat(document.getElementById('expDebtExtra').value) || 0;
    const goals = parseFloat(document.getElementById('expGoals').value) || 0;
    const totalSavings = emergency + investing + debtExtra + goals;

    const totalExpenses = totalNeeds + totalWants + totalSavings;
    const surplus = totalIncome - totalExpenses;

    // Targets (50/30/20)
    const targetNeeds = totalIncome * 0.50;
    const targetWants = totalIncome * 0.30;
    const targetSavings = totalIncome * 0.20;

    // Percentage of income
    const needsPct = totalIncome > 0 ? (totalNeeds / totalIncome) * 100 : 0;
    const wantsPct = totalIncome > 0 ? (totalWants / totalIncome) * 100 : 0;
    const savingsPct = totalIncome > 0 ? (totalSavings / totalIncome) * 100 : 0;
    const surplusPct = totalIncome > 0 ? (surplus / totalIncome) * 100 : 0;

    // Update Column Badges
    document.getElementById('badgeNeedsTotal').textContent = fmtCurr(totalNeeds);
    document.getElementById('badgeWantsTotal').textContent = fmtCurr(totalWants);
    document.getElementById('badgeSavingsTotal').textContent = fmtCurr(totalSavings);

    // Update Hero Banner
    const heroSurplus = document.getElementById('heroSurplus');
    if (surplus >= 0) {
        heroSurplus.textContent = `+${fmtCurr(surplus)} / mo`;
        heroSurplus.style.color = '#34d399';
        document.getElementById('heroSurplusSub').textContent = `Unassigned cash-flow surplus (${surplusPct.toFixed(1)}% of income)`;
    } else {
        heroSurplus.textContent = `-${fmtCurr(Math.abs(surplus))} / mo`;
        heroSurplus.style.color = '#f87171';
        document.getElementById('heroSurplusSub').textContent = `Monthly deficit! Expenses exceed income by ${Math.abs(surplusPct).toFixed(1)}%`;
    }
    document.getElementById('heroTotalIncome').textContent = fmtCurr(totalIncome);
    document.getElementById('heroAnnualIncome').textContent = `${fmtCurr(totalIncome * 12)} / year`;

    // Update Progress Bar
    const barN = Math.min(100, Math.max(0, needsPct));
    const barW = Math.min(100 - barN, Math.max(0, wantsPct));
    const barS = Math.min(100 - barN - barW, Math.max(0, savingsPct));

    document.getElementById('barNeeds').style.width = barN + '%';
    document.getElementById('barNeeds').textContent = barN > 10 ? `Needs ${needsPct.toFixed(0)}%` : '';
    document.getElementById('barWants').style.width = barW + '%';
    document.getElementById('barWants').textContent = barW > 10 ? `Wants ${wantsPct.toFixed(0)}%` : '';
    document.getElementById('barSavings').style.width = barS + '%';
    document.getElementById('barSavings').textContent = barS > 10 ? `Savings ${savingsPct.toFixed(0)}%` : '';

    document.getElementById('distSummary').innerHTML = `Needs: <strong>${needsPct.toFixed(1)}%</strong> &bull; Wants: <strong>${wantsPct.toFixed(1)}%</strong> &bull; Savings: <strong>${savingsPct.toFixed(1)}%</strong>${surplus > 0 ? ` &bull; Free: <strong class="text-success">${surplusPct.toFixed(1)}%</strong>` : ''}`;

    // Update Metrics Grid
    document.getElementById('stNeedsVal').textContent = fmtCurr(totalNeeds);
    document.getElementById('stNeedsTarget').textContent = `Target 50%: ${fmtCurr(targetNeeds)} (${needsPct.toFixed(1)}%)`;
    document.getElementById('stWantsVal').textContent = fmtCurr(totalWants);
    document.getElementById('stWantsTarget').textContent = `Target 30%: ${fmtCurr(targetWants)} (${wantsPct.toFixed(1)}%)`;
    document.getElementById('stSavingsVal').textContent = fmtCurr(totalSavings);
    document.getElementById('stSavingsTarget').textContent = `Target 20%: ${fmtCurr(targetSavings)} (${savingsPct.toFixed(1)}%)`;
    document.getElementById('stAnnualSavings').textContent = fmtCurr(totalSavings * 12);
    document.getElementById('stSavingsRate').textContent = `Savings Rate: ${savingsPct.toFixed(1)}%`;

    // Update Receipt Card
    document.getElementById('badgeTotalExpenses').textContent = `Total Outflow: ${fmtCurr(totalExpenses)}`;
    document.getElementById('rowNetIncome').textContent = fmtCurr(totalIncome);
    document.getElementById('rowNeedsOut').textContent = `-${fmtCurr(totalNeeds)} (${needsPct.toFixed(1)}%)`;
    document.getElementById('rowWantsOut').textContent = `-${fmtCurr(totalWants)} (${wantsPct.toFixed(1)}%)`;
    document.getElementById('rowSavingsOut').textContent = `-${fmtCurr(totalSavings)} (${savingsPct.toFixed(1)}%)`;

    const rowBuffer = document.getElementById('rowNetBuffer');
    if (surplus >= 0) {
        rowBuffer.textContent = `+${fmtCurr(surplus)}`;
        rowBuffer.className = 'fw-bold font-monospace text-success';
    } else {
        rowBuffer.textContent = `-${fmtCurr(Math.abs(surplus))}`;
        rowBuffer.className = 'fw-bold font-monospace text-danger';
    }
}

document.addEventListener('DOMContentLoaded', () => {
    recalcBudget();
});
</script>
@endsection