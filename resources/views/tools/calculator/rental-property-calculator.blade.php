@extends('layouts.app', ['title' => 'Rental Property Calculator - Cash Flow, Cap Rate, Cash-on-Cash & ROI Analysis', 'platforms' => $platforms])

@section('content')
<style>
    .rentalCalcWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .rentalCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .rentalCalcBadge {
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
    .rentalCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .rentalCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 720px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .rentalCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Currency selector pill bar */
    .rentalCurrBar {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .rentalCurrPill {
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
    .rentalCurrPill.active {
        background: #059669;
        color: #ffffff;
        border-color: #059669;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);
    }

    /* Presets bar */
    .rentalPresetsBar {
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
    .rentalPresetBtn {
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
    .rentalPresetBtn.active {
        background: #ffffff;
        color: #059669;
        box-shadow: 0 3px 10px rgba(5, 150, 105, 0.12);
    }

    /* Form Layout Grid */
    .rentalGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .rentalCol {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
    }
    .rentalColTitle {
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
        padding-bottom: 10px;
        border-bottom: 2px solid #e2e8f0;
    }

    .rentalField {
        margin-bottom: 14px;
    }
    .rentalField:last-child {
        margin-bottom: 0;
    }
    .rentalField label {
        display: block;
        font-size: 12.5px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 4px;
    }
    .rentalField small {
        font-size: 11px;
        color: #64748b;
    }
    .rentalInput {
        width: 100%;
        padding: 9px 12px;
        border: 1.5px solid #cbd5e1;
        border-radius: 9px;
        font-size: 14.5px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
        transition: all 0.2s ease;
        outline: none;
    }
    .rentalInput:focus {
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }
    select.rentalInput {
        cursor: pointer;
    }

    /* Hero Banner */
    .rentalHeroCard {
        background: linear-gradient(135deg, #064e3b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 26px 28px;
        color: #ffffff;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }
    .rentalHeroCard::after {
        content: "";
        position: absolute;
        top: -40px;
        right: -40px;
        width: 150px;
        height: 150px;
        background: radial-gradient(circle, rgba(52, 211, 153, 0.25) 0%, transparent 70%);
        border-radius: 50%;
    }
    .resRentalBig {
        font-size: 44px;
        font-weight: 900;
        color: #34d399;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 4px;
    }
    .resRentalSub {
        font-size: 13.5px;
        color: #a7f3d0;
        font-weight: 500;
    }

    /* Metrics Grid */
    .rentalStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .rentalStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px 18px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .rentalStatBox.highlight {
        background: #ecfdf5;
        border-color: #a7f3d0;
    }
    .rentalStatLbl {
        font-size: 11.5px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 6px;
    }
    .rentalStatVal {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }
    .rentalStatSub {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 4px;
    }

    /* Itemized Cash-Flow Receipt */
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
        .rentalCalcTitle { font-size: 26px; }
        .resRentalBig { font-size: 36px; }
        .rentalGrid { grid-template-columns: 1fr; }
        .rentalStatsGrid { grid-template-columns: 1fr; }
    }
</style>

<div class="container py-4">
    <div class="rentalCalcWrap">
        <!-- Header -->
        <div class="rentalCalcHeader">
            <div class="rentalCalcBadge">
                <i class="fas fa-building"></i> Real Estate Cash-Flow &amp; Yield Engine
            </div>
            <h1 class="rentalCalcTitle">Rental Property Calculator</h1>
            <p class="rentalCalcSub">
                Evaluate prospective real estate investments. Calculate monthly net cash flow, Capitalization Rate (Cap Rate), Cash-on-Cash Return, Net Operating Income (NOI), 1% rule compliance, and Gross Rent Multiplier (GRM).
            </p>
        </div>

        <!-- Currency Selector -->
        <div class="rentalCurrBar">
            <button type="button" class="rentalCurrPill active" data-curr="$" onclick="setCurrency('$', 'USD')">$ (USD / CAD / AUD)</button>
            <button type="button" class="rentalCurrPill" data-curr="€" onclick="setCurrency('€', 'EUR')">€ (EUR)</button>
            <button type="button" class="rentalCurrPill" data-curr="£" onclick="setCurrency('£', 'GBP')">£ (GBP)</button>
            <button type="button" class="rentalCurrPill" data-curr="₹" onclick="setCurrency('₹', 'INR')">₹ (INR)</button>
            <button type="button" class="rentalCurrPill" data-curr="AED " onclick="setCurrency('AED ', 'AED')">AED (Dirham)</button>
            <button type="button" class="rentalCurrPill" data-curr="C$" onclick="setCurrency('C$', 'CAD')">C$ (CAD)</button>
            <button type="button" class="rentalCurrPill" data-curr="A$" onclick="setCurrency('A$', 'AUD')">A$ (AUD)</button>
        </div>

        <!-- Presets -->
        <div class="rentalPresetsBar">
            <button type="button" class="rentalPresetBtn active" onclick="applyPreset('sfr', this)">
                <i class="fas fa-house me-1 text-success"></i> Single Family ($300k / $2.4k rent)
            </button>
            <button type="button" class="rentalPresetBtn" onclick="applyPreset('duplex', this)">
                <i class="fas fa-house-chimney-window me-1 text-success"></i> Duplex / Small Multi ($450k / $3.8k rent)
            </button>
            <button type="button" class="rentalPresetBtn" onclick="applyPreset('brrrr', this)">
                <i class="fas fa-hammer me-1 text-success"></i> BRRRR Value-Add ($200k + $40k rehab)
            </button>
            <button type="button" class="rentalPresetBtn" onclick="applyPreset('cash_deal', this)">
                <i class="fas fa-money-bill-wave me-1 text-success"></i> All-Cash Purchase ($250k)
            </button>
        </div>

        <div class="rentalCalcCard">
            <!-- 3 Column Form Layout -->
            <div class="rentalGrid">
                <!-- Column 1: Purchase & Financing -->
                <div class="rentalCol">
                    <div class="rentalColTitle">
                        <i class="fas fa-tag text-success"></i> 1. Purchase &amp; Loan Details
                    </div>

                    <div class="rentalField">
                        <label for="purchasePrice">Purchase Price (<span class="currSym">$</span>)</label>
                        <input type="number" id="purchasePrice" class="rentalInput" value="300000" min="10000" step="5000" oninput="syncDownPct()">
                    </div>

                    <div class="rentalField">
                        <label for="downPaymentPct">Down Payment (%)</label>
                        <input type="number" id="downPaymentPct" class="rentalInput" value="20" min="0" max="100" step="1" oninput="syncDownPct()">
                        <small>Typically 20% to 25% for investment</small>
                    </div>

                    <div class="rentalField">
                        <label for="downPaymentDollar">Down Payment (<span class="currSym">$</span>)</label>
                        <input type="number" id="downPaymentDollar" class="rentalInput" value="60000" min="0" step="1000" oninput="syncDownDollar()">
                    </div>

                    <div class="rentalField">
                        <label for="closingCosts">Closing Costs (<span class="currSym">$</span>)</label>
                        <input type="number" id="closingCosts" class="rentalInput" value="7500" min="0" step="500" oninput="recalcRental()">
                        <small>Lender fees, title, appraisal (~2-3%)</small>
                    </div>

                    <div class="rentalField">
                        <label for="rehabCosts">Immediate Rehab / Repairs (<span class="currSym">$</span>)</label>
                        <input type="number" id="rehabCosts" class="rentalInput" value="5000" min="0" step="500" oninput="recalcRental()">
                        <small>Upfront capital improvements</small>
                    </div>

                    <div class="rentalField">
                        <label for="interestRate">Mortgage Interest Rate (%)</label>
                        <input type="number" id="interestRate" class="rentalInput" value="6.75" min="0" max="18" step="0.125" oninput="recalcRental()">
                    </div>

                    <div class="rentalField">
                        <label for="loanTermYears">Loan Term</label>
                        <select id="loanTermYears" class="rentalInput" onchange="recalcRental()">
                            <option value="30" selected>30 Years (360 Months)</option>
                            <option value="20">20 Years (240 Months)</option>
                            <option value="15">15 Years (180 Months)</option>
                            <option value="0">All Cash (No Mortgage)</option>
                        </select>
                    </div>
                </div>

                <!-- Column 2: Rental Income -->
                <div class="rentalCol">
                    <div class="rentalColTitle">
                        <i class="fas fa-hand-holding-dollar text-success"></i> 2. Income &amp; Vacancy
                    </div>

                    <div class="rentalField">
                        <label for="monthlyRent">Gross Monthly Rent (<span class="currSym">$</span> / mo)</label>
                        <input type="number" id="monthlyRent" class="rentalInput" value="2400" min="0" step="50" oninput="recalcRental()">
                        <small>Total scheduled monthly tenant rent</small>
                    </div>

                    <div class="rentalField">
                        <label for="otherIncome">Other Monthly Income (<span class="currSym">$</span> / mo)</label>
                        <input type="number" id="otherIncome" class="rentalInput" value="50" min="0" step="10" oninput="recalcRental()">
                        <small>Laundry, parking, pet rent, storage</small>
                    </div>

                    <div class="rentalField">
                        <label for="vacancyRate">Vacancy Allowance (%)</label>
                        <input type="number" id="vacancyRate" class="rentalInput" value="5.0" min="0" max="30" step="0.5" oninput="recalcRental()">
                        <small>5% = ~18 days vacant per year</small>
                    </div>

                    <div class="rentalField">
                        <label for="mgmtFeePct">Property Management (%)</label>
                        <input type="number" id="mgmtFeePct" class="rentalInput" value="8.0" min="0" max="25" step="0.5" oninput="recalcRental()">
                        <small>0% if self-managing, ~8-10% avg</small>
                    </div>

                    <div class="rentalField">
                        <label for="annualAppreciation">Annual Value Appreciation (%)</label>
                        <input type="number" id="annualAppreciation" class="rentalInput" value="3.5" min="0" max="15" step="0.5" oninput="recalcRental()">
                        <small>Historical national average: 3-4%</small>
                    </div>
                </div>

                <!-- Column 3: Operating Expenses -->
                <div class="rentalCol">
                    <div class="rentalColTitle">
                        <i class="fas fa-receipt text-success"></i> 3. Recurring Monthly Expenses
                    </div>

                    <div class="rentalField">
                        <label for="propertyTaxAnnual">Property Taxes (<span class="currSym">$</span> / Year)</label>
                        <input type="number" id="propertyTaxAnnual" class="rentalInput" value="3600" min="0" step="100" oninput="recalcRental()">
                        <small>Local county real estate taxes</small>
                    </div>

                    <div class="rentalField">
                        <label for="insuranceAnnual">Property Insurance (<span class="currSym">$</span> / Year)</label>
                        <input type="number" id="insuranceAnnual" class="rentalInput" value="1500" min="0" step="50" oninput="recalcRental()">
                        <small>Landlord hazard &amp; liability insurance</small>
                    </div>

                    <div class="rentalField">
                        <label for="maintenancePct">Maintenance / Repairs (%)</label>
                        <input type="number" id="maintenancePct" class="rentalInput" value="5.0" min="0" max="20" step="0.5" oninput="recalcRental()">
                        <small>% of monthly rent reserved for repairs</small>
                    </div>

                    <div class="rentalField">
                        <label for="capexPct">Capital Expenditures - CapEx (%)</label>
                        <input type="number" id="capexPct" class="rentalInput" value="5.0" min="0" max="20" step="0.5" oninput="recalcRental()">
                        <small>Reserves for roof, HVAC, appliances</small>
                    </div>

                    <div class="rentalField">
                        <label for="hoaMonthly">HOA Dues / Other (<span class="currSym">$</span> / mo)</label>
                        <input type="number" id="hoaMonthly" class="rentalInput" value="0" min="0" step="10" oninput="recalcRental()">
                        <small>Condo fees or owner utilities</small>
                    </div>
                </div>
            </div>

            <!-- Hero Result Banner -->
            <div class="rentalHeroCard">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <div class="text-uppercase tracking-wider text-emerald-300 fw-bold" style="font-size: 13px;">
                            Monthly Net Cash Flow
                        </div>
                        <div class="resRentalBig" id="heroCashFlow">+$352.48 / mo</div>
                        <div class="resRentalSub" id="heroCashFlowSub">Annual cash flow: +$4,229.76 / year</div>
                    </div>
                    <div class="text-end">
                        <div class="text-emerald-200 text-sm fw-bold">CASH-ON-CASH RETURN</div>
                        <div class="h3 fw-bold text-white mb-0" id="heroCoC">5.83%</div>
                        <div class="text-xs text-emerald-200" id="heroCoCSub">On $72,500 total cash invested</div>
                    </div>
                </div>
            </div>

            <!-- Metrics Summary Grid -->
            <div class="rentalStatsGrid">
                <div class="rentalStatBox highlight">
                    <div class="rentalStatLbl">Cap Rate (Purchase)</div>
                    <div class="rentalStatVal text-success" id="stCapRate">6.52%</div>
                    <div class="rentalStatSub">Unleveraged property return</div>
                </div>
                <div class="rentalStatBox">
                    <div class="rentalStatLbl">Net Operating Income (NOI)</div>
                    <div class="rentalStatVal text-primary" id="stAnnualNoi">$19,560 / yr</div>
                    <div class="rentalStatSub" id="stMonthlyNoi">$1,630.00 / mo</div>
                </div>
                <div class="rentalStatBox">
                    <div class="rentalStatLbl">1% Rule Ratio</div>
                    <div class="rentalStatVal" id="stOnePercent">0.80%</div>
                    <div class="rentalStatSub" id="stOnePercentSub">&gt; 1.0% = Strong cash-flow market</div>
                </div>
                <div class="rentalStatBox">
                    <div class="rentalStatLbl">Gross Rent Multiplier</div>
                    <div class="rentalStatVal" id="stGrm">10.42x</div>
                    <div class="rentalStatSub">Price &divide; Annual Gross Rent</div>
                </div>
            </div>

            <!-- Itemized Cash-Flow Receipt -->
            <div class="receiptCard">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-receipt me-2 text-success"></i>Monthly Rental Income &amp; Expense Breakdown</h5>
                    <span class="badge bg-secondary" id="badgeMortgage">Mortgage P&amp;I: $1,556.32/mo</span>
                </div>
                <div class="receiptRow">
                    <span class="text-muted">Total Gross Scheduled Income (Rent + Other)</span>
                    <span class="fw-bold font-monospace text-dark" id="rowGrossInc">$2,450.00</span>
                </div>
                <div class="receiptRow">
                    <span class="text-muted">Less: Vacancy Allowance (<span id="lblVacancyPct">5.0%</span>)</span>
                    <span class="fw-bold font-monospace text-danger" id="rowVacancy">-$122.50</span>
                </div>
                <div class="receiptRow">
                    <span class="text-dark fw-bold">Effective Gross Income (Operating Revenue)</span>
                    <span class="fw-bold font-monospace text-success" id="rowEgi">$2,327.50</span>
                </div>
                <div class="receiptRow">
                    <span class="text-muted">Property Taxes ($300.00) &amp; Insurance ($125.00)</span>
                    <span class="fw-bold font-monospace text-danger" id="rowTaxIns">-$425.00</span>
                </div>
                <div class="receiptRow">
                    <span class="text-muted">Property Management Fee (<span id="lblMgmtPct">8.0%</span>)</span>
                    <span class="fw-bold font-monospace text-danger" id="rowMgmt">-$186.20</span>
                </div>
                <div class="receiptRow">
                    <span class="text-muted">Maintenance (<span id="lblMaintPct">5%</span>) &amp; CapEx (<span id="lblCapexPct">5%</span>) Reserves</span>
                    <span class="fw-bold font-monospace text-danger" id="rowMaintCapex">-$240.00</span>
                </div>
                <div class="receiptRow">
                    <span class="text-muted">HOA &amp; Other Monthly Expenses</span>
                    <span class="fw-bold font-monospace text-danger" id="rowHoa">-$0.00</span>
                </div>
                <div class="receiptRow">
                    <span class="text-primary fw-bold">Net Operating Income (NOI Before Mortgage)</span>
                    <span class="fw-bold font-monospace text-primary" id="rowNoi">$1,476.30 / mo</span>
                </div>
                <div class="receiptRow">
                    <span class="text-muted">Less: Debt Service (Mortgage P&amp;I)</span>
                    <span class="fw-bold font-monospace text-danger" id="rowMortgage">-$1,556.32</span>
                </div>
                <div class="receiptRow">
                    <span class="fw-bold text-dark">Net Monthly Cash Flow (In Your Pocket)</span>
                    <span class="fw-bold font-monospace" style="font-size: 17px;" id="rowNetCashFlow">+$352.48</span>
                </div>
            </div>
        </div>

        <!-- Editorial & Educational Content -->
        <div class="editorialSection">
            <h2>Rental Property Investment Guide: How to Calculate Returns &amp; Mitigate Risk</h2>
            <p>
                Investing in <strong>residential rental properties</strong> offers a powerful blend of ongoing monthly cash flow, long-term equity appreciation, loan principal paydown by tenants, and significant tax advantages through depreciation. However, successful real estate investors never buy on emotion; they underwrite deals using concrete financial metrics.
            </p>

            <h3>1. Core Real Estate Return Metrics Defined</h3>
            <ul>
                <li>
                    <strong>Net Operating Income (NOI):</strong>
                    <br>
                    <code>NOI = Effective Gross Income - All Operating Expenses (Excluding Mortgage)</code>
                    <br>
                    NOI evaluates the property's intrinsic operational profitability regardless of whether you pay all-cash or use 80% leverage.
                </li>
                <li>
                    <strong>Capitalization Rate (Cap Rate):</strong>
                    <br>
                    <code>Cap Rate = Annual NOI &divide; Purchase Price</code>
                    <br>
                    Cap Rate measures the unleveraged rate of return on your property. A Cap Rate of 6% to 9% is standard for residential real estate, varying by market appreciation potential.
                </li>
                <li>
                    <strong>Cash-on-Cash Return (CoC):</strong>
                    <br>
                    <code>Cash-on-Cash Return = Annual Net Cash Flow &divide; Total Cash Out-of-Pocket</code>
                    <br>
                    Where total cash invested equals your down payment, closing costs, and upfront repair rehab. This tells you the true annual yield on the actual dollars leaving your bank account.
                </li>
            </ul>

            <h3>2. Quick Screening Rules of Thumb</h3>
            <ul>
                <li>
                    <strong>The 1% Rule:</strong> A prospective rental property should generate at least <strong>1% of its purchase price in monthly gross rent</strong>. For example, a \$250,000 house should command at least \$2,500/month in rent to reliably produce positive cash flow after debt service and expenses.
                </li>
                <li>
                    <strong>The 50% Rule:</strong> In the absence of detailed property history, assume that <strong>50% of gross income will be consumed by operating expenses</strong> (taxes, insurance, maintenance, vacancy, management), leaving the remaining 50% for mortgage payments and net cash flow.
                </li>
            </ul>

            <h3>3. Capital Expenditures (CapEx) vs. Routine Maintenance</h3>
            <p>
                Many novice landlords calculate positive cash flow on paper by forgetting <strong>CapEx reserves</strong>. While routine maintenance covers minor plumbing clogs and paint touch-ups, CapEx accounts for large, periodic capital expenses that are guaranteed to happen:
            </p>
            <ul>
                <li><strong>Roof replacement:</strong> Every 20-25 years (\$8,000 - \$15,000)</li>
                <li><strong>HVAC replacement:</strong> Every 12-15 years (\$6,000 - \$10,000)</li>
                <li><strong>Water heater:</strong> Every 8-10 years (\$1,200 - \$2,000)</li>
                <li><strong>Flooring &amp; Appliances:</strong> Every 5-8 years (\$3,000 - \$6,000)</li>
            </ul>

            <h3>Frequently Asked Questions (FAQs)</h3>
            <div class="mt-3">
                <h4 class="h6 fw-bold text-dark mb-1">What is a good Cash-on-Cash return for a rental property?</h4>
                <p class="small text-muted mb-3">
                    Most real estate investors target a Cash-on-Cash return between <strong>8% and 12%</strong> in stable cash-flowing markets. In high-appreciation coastal metros (e.g., California or New York), investors may accept 4% to 6% initial cash yields with expectations of substantial capital gains.
                </p>

                <h4 class="h6 fw-bold text-dark mb-1">How does property management affect ROI?</h4>
                <p class="small text-muted mb-3">
                    Professional property managers typically charge 8% to 10% of monthly collected rents, plus half or a full month's rent for tenant placement. While self-managing saves these fees, hiring a qualified manager allows you to scale your portfolio passively across different geographic markets.
                </p>

                <h4 class="h6 fw-bold text-dark mb-1">What is Gross Rent Multiplier (GRM)?</h4>
                <p class="small text-muted mb-0">
                    Gross Rent Multiplier is calculated as <code>Purchase Price &divide; Annual Gross Rent</code>. A lower GRM (e.g., 6x to 9x) indicates a property that is priced attractively relative to the revenue it generates, making it a handy tool for rapidly ranking multiple neighborhood comps.
                </p>
            </div>
        </div>
    </div>
</div>

<script>
let currentCurr = '$';

function setCurrency(symbol, code) {
    currentCurr = symbol;
    document.querySelectorAll('.rentalCurrPill').forEach(pill => {
        pill.classList.toggle('active', pill.getAttribute('data-curr') === symbol);
    });
    document.querySelectorAll('.currSym').forEach(span => {
        span.textContent = symbol;
    });
    recalcRental();
}

function fmtCurr(val) {
    const num = isNaN(val) ? 0 : val;
    return currentCurr + num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function applyPreset(type, btn) {
    document.querySelectorAll('.rentalPresetBtn').forEach(b => b.classList.remove('active'));
    if (btn) btn.classList.add('active');

    if (type === 'sfr') {
        document.getElementById('purchasePrice').value = 300000;
        document.getElementById('downPaymentPct').value = 20;
        document.getElementById('closingCosts').value = 7500;
        document.getElementById('rehabCosts').value = 5000;
        document.getElementById('interestRate').value = 6.75;
        document.getElementById('loanTermYears').value = 30;
        document.getElementById('monthlyRent').value = 2400;
        document.getElementById('otherIncome').value = 50;
        document.getElementById('vacancyRate').value = 5.0;
        document.getElementById('mgmtFeePct').value = 8.0;
        document.getElementById('propertyTaxAnnual').value = 3600;
        document.getElementById('insuranceAnnual').value = 1500;
        document.getElementById('maintenancePct').value = 5.0;
        document.getElementById('capexPct').value = 5.0;
        document.getElementById('hoaMonthly').value = 0;
    } else if (type === 'duplex') {
        document.getElementById('purchasePrice').value = 450000;
        document.getElementById('downPaymentPct').value = 25;
        document.getElementById('closingCosts').value = 10000;
        document.getElementById('rehabCosts').value = 8000;
        document.getElementById('interestRate').value = 7.0;
        document.getElementById('loanTermYears').value = 30;
        document.getElementById('monthlyRent').value = 3800;
        document.getElementById('otherIncome').value = 100;
        document.getElementById('vacancyRate').value = 6.0;
        document.getElementById('mgmtFeePct').value = 8.0;
        document.getElementById('propertyTaxAnnual').value = 5400;
        document.getElementById('insuranceAnnual').value = 2200;
        document.getElementById('maintenancePct').value = 6.0;
        document.getElementById('capexPct').value = 6.0;
        document.getElementById('hoaMonthly').value = 0;
    } else if (type === 'brrrr') {
        document.getElementById('purchasePrice').value = 200000;
        document.getElementById('downPaymentPct').value = 20;
        document.getElementById('closingCosts').value = 6000;
        document.getElementById('rehabCosts').value = 40000;
        document.getElementById('interestRate').value = 7.25;
        document.getElementById('loanTermYears').value = 30;
        document.getElementById('monthlyRent').value = 2200;
        document.getElementById('otherIncome').value = 50;
        document.getElementById('vacancyRate').value = 5.0;
        document.getElementById('mgmtFeePct').value = 10.0;
        document.getElementById('propertyTaxAnnual').value = 2800;
        document.getElementById('insuranceAnnual').value = 1400;
        document.getElementById('maintenancePct').value = 5.0;
        document.getElementById('capexPct').value = 5.0;
        document.getElementById('hoaMonthly').value = 0;
    } else if (type === 'cash_deal') {
        document.getElementById('purchasePrice').value = 250000;
        document.getElementById('downPaymentPct').value = 100;
        document.getElementById('closingCosts').value = 3500;
        document.getElementById('rehabCosts').value = 2000;
        document.getElementById('interestRate').value = 0;
        document.getElementById('loanTermYears').value = 0;
        document.getElementById('monthlyRent').value = 2000;
        document.getElementById('otherIncome').value = 50;
        document.getElementById('vacancyRate').value = 5.0;
        document.getElementById('mgmtFeePct').value = 8.0;
        document.getElementById('propertyTaxAnnual').value = 3000;
        document.getElementById('insuranceAnnual').value = 1200;
        document.getElementById('maintenancePct').value = 5.0;
        document.getElementById('capexPct').value = 5.0;
        document.getElementById('hoaMonthly').value = 0;
    }
    syncDownPct();
}

function syncDownPct() {
    const price = parseFloat(document.getElementById('purchasePrice').value) || 0;
    const pct = parseFloat(document.getElementById('downPaymentPct').value) || 0;
    const dollar = price * (pct / 100);
    document.getElementById('downPaymentDollar').value = Math.round(dollar);
    recalcRental();
}

function syncDownDollar() {
    const price = parseFloat(document.getElementById('purchasePrice').value) || 0;
    const dollar = parseFloat(document.getElementById('downPaymentDollar').value) || 0;
    const pct = price > 0 ? ((dollar / price) * 100).toFixed(1) : 0;
    document.getElementById('downPaymentPct').value = pct;
    recalcRental();
}

function recalcRental() {
    const price = parseFloat(document.getElementById('purchasePrice').value) || 0;
    const downDollar = parseFloat(document.getElementById('downPaymentDollar').value) || 0;
    const closing = parseFloat(document.getElementById('closingCosts').value) || 0;
    const rehab = parseFloat(document.getElementById('rehabCosts').value) || 0;
    const totalCashInvested = downDollar + closing + rehab;

    const rate = parseFloat(document.getElementById('interestRate').value) || 0;
    const termYears = parseInt(document.getElementById('loanTermYears').value, 10) || 0;

    // Loan math
    const principal = Math.max(0, price - downDollar);
    let monthlyPI = 0;
    if (termYears > 0 && principal > 0) {
        const r = (rate / 100) / 12;
        const n = termYears * 12;
        if (r === 0) {
            monthlyPI = principal / n;
        } else {
            const pow = Math.pow(1 + r, n);
            monthlyPI = (principal * r * pow) / (pow - 1);
        }
    }

    // Revenue
    const monthlyRent = parseFloat(document.getElementById('monthlyRent').value) || 0;
    const otherInc = parseFloat(document.getElementById('otherIncome').value) || 0;
    const totalGrossMonthly = monthlyRent + otherInc;
    const vacancyRate = (parseFloat(document.getElementById('vacancyRate').value) || 0) / 100;
    const vacancyDollar = totalGrossMonthly * vacancyRate;
    const effectiveGrossIncome = totalGrossMonthly - vacancyDollar;

    // Expenses
    const mgmtFeePct = (parseFloat(document.getElementById('mgmtFeePct').value) || 0) / 100;
    const mgmtFeeDollar = effectiveGrossIncome * mgmtFeePct;

    const propertyTaxAnnual = parseFloat(document.getElementById('propertyTaxAnnual').value) || 0;
    const propertyTaxMo = propertyTaxAnnual / 12;

    const insuranceAnnual = parseFloat(document.getElementById('insuranceAnnual').value) || 0;
    const insuranceMo = insuranceAnnual / 12;

    const maintPct = (parseFloat(document.getElementById('maintenancePct').value) || 0) / 100;
    const maintMo = monthlyRent * maintPct;

    const capexPct = (parseFloat(document.getElementById('capexPct').value) || 0) / 100;
    const capexMo = monthlyRent * capexPct;

    const hoaMo = parseFloat(document.getElementById('hoaMonthly').value) || 0;

    const totalOperatingExpensesMo = mgmtFeeDollar + propertyTaxMo + insuranceMo + maintMo + capexMo + hoaMo;

    // NOI
    const monthlyNOI = effectiveGrossIncome - totalOperatingExpensesMo;
    const annualNOI = monthlyNOI * 12;

    // Cash Flow
    const netCashFlowMo = monthlyNOI - monthlyPI;
    const annualCashFlow = netCashFlowMo * 12;

    // Return metrics
    const capRate = price > 0 ? ((annualNOI / price) * 100).toFixed(2) : '0.00';
    const cocReturn = totalCashInvested > 0 ? ((annualCashFlow / totalCashInvested) * 100).toFixed(2) : '0.00';
    const onePercentRule = price > 0 ? ((monthlyRent / price) * 100).toFixed(2) : '0.00';
    const grm = (monthlyRent * 12) > 0 ? (price / (monthlyRent * 12)).toFixed(2) : '0.00';

    // Hero banner
    const heroCashFlow = document.getElementById('heroCashFlow');
    if (netCashFlowMo >= 0) {
        heroCashFlow.textContent = `+${fmtCurr(netCashFlowMo)} / mo`;
        heroCashFlow.style.color = '#34d399';
        document.getElementById('heroCashFlowSub').textContent = `Annual net cash flow: +${fmtCurr(annualCashFlow)} / year`;
    } else {
        heroCashFlow.textContent = `-${fmtCurr(Math.abs(netCashFlowMo))} / mo`;
        heroCashFlow.style.color = '#f87171';
        document.getElementById('heroCashFlowSub').textContent = `Negative cash flow! Deficit of -${fmtCurr(Math.abs(annualCashFlow))} / year`;
    }

    document.getElementById('heroCoC').textContent = `${cocReturn}%`;
    document.getElementById('heroCoCSub').textContent = `On ${fmtCurr(totalCashInvested)} total cash invested`;

    // Metrics grid
    document.getElementById('stCapRate').textContent = `${capRate}%`;
    document.getElementById('stAnnualNoi').textContent = `${fmtCurr(annualNOI)} / yr`;
    document.getElementById('stMonthlyNoi').textContent = `${fmtCurr(monthlyNOI)} / mo`;
    document.getElementById('stOnePercent').textContent = `${onePercentRule}%`;
    document.getElementById('stOnePercentSub').textContent = parseFloat(onePercentRule) >= 1.0 ? 'Meets 1% rule target' : 'Under 1% target';
    document.getElementById('stGrm').textContent = `${grm}x`;

    // Itemized receipt
    document.getElementById('badgeMortgage').textContent = termYears > 0 ? `Mortgage P&I: ${fmtCurr(monthlyPI)}/mo (${termYears}y @ ${rate}%)` : 'All-Cash Deal (No Debt)';
    document.getElementById('rowGrossInc').textContent = fmtCurr(totalGrossMonthly);
    document.getElementById('lblVacancyPct').textContent = `${(vacancyRate * 100).toFixed(1)}%`;
    document.getElementById('rowVacancy').textContent = `-${fmtCurr(vacancyDollar)}`;
    document.getElementById('rowEgi').textContent = fmtCurr(effectiveGrossIncome);
    document.getElementById('rowTaxIns').textContent = `-${fmtCurr(propertyTaxMo + insuranceMo)}`;
    document.getElementById('lblMgmtPct').textContent = `${(mgmtFeePct * 100).toFixed(1)}%`;
    document.getElementById('rowMgmt').textContent = `-${fmtCurr(mgmtFeeDollar)}`;
    document.getElementById('lblMaintPct').textContent = `${(maintPct * 100).toFixed(0)}%`;
    document.getElementById('lblCapexPct').textContent = `${(capexPct * 100).toFixed(0)}%`;
    document.getElementById('rowMaintCapex').textContent = `-${fmtCurr(maintMo + capexMo)}`;
    document.getElementById('rowHoa').textContent = `-${fmtCurr(hoaMo)}`;
    document.getElementById('rowNoi').textContent = `${fmtCurr(monthlyNOI)} / mo`;
    document.getElementById('rowMortgage').textContent = `-${fmtCurr(monthlyPI)}`;

    const rowNet = document.getElementById('rowNetCashFlow');
    if (netCashFlowMo >= 0) {
        rowNet.textContent = `+${fmtCurr(netCashFlowMo)}`;
        rowNet.className = 'fw-bold font-monospace text-success';
    } else {
        rowNet.textContent = `-${fmtCurr(Math.abs(netCashFlowMo))}`;
        rowNet.className = 'fw-bold font-monospace text-danger';
    }
}

document.addEventListener('DOMContentLoaded', () => {
    syncDownPct();
});
</script>
@endsection