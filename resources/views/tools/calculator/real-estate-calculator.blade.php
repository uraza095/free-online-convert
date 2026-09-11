@extends('layouts.app', ['title' => 'Real Estate Calculator - Rental Property Cap Rate, Cash-on-Cash & Cash Flow', 'platforms' => $platforms])

@section('content')
<style>
    .reCalcWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .reCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .reCalcBadge {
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
    .reCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .reCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 720px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .reCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Currency selector pill bar */
    .reCurrBar {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .reCurrPill {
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
    .reCurrPill.active {
        background: #059669;
        color: #ffffff;
        border-color: #059669;
    }

    /* Grid Layout */
    .reGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .reCol {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
    }
    .reColTitle {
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

    .reField {
        margin-bottom: 14px;
    }
    .reField:last-child {
        margin-bottom: 0;
    }
    .reLabel {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 5px;
    }
    .reSubLabel {
        font-size: 11px;
        color: #64748b;
        margin-top: 2px;
    }
    .reInputWrap {
        position: relative;
        display: flex;
        align-items: center;
    }
    .reInputPrefix {
        position: absolute;
        left: 14px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }
    .reInputSuffix {
        position: absolute;
        right: 14px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }
    .reInput {
        width: 100%;
        height: 42px;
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
    .reInput.noPrefix {
        padding-left: 14px;
    }
    .reInput.hasSuffix {
        padding-right: 36px;
    }
    .reInput:focus {
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }

    /* Results Showcase */
    .reResultBox {
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 24px;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        transition: all 0.2s ease;
    }
    .reResultHeader {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
        flex-wrap: wrap;
        gap: 10px;
    }
    .reResultTag {
        font-size: 12.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 6px 14px;
        border-radius: 99px;
        background: #d1fae5;
        color: #065f46;
    }
    .reResultBigVal {
        font-size: 42px;
        font-weight: 900;
        color: #0f172a;
        line-height: 1.1;
    }
    .reResultSubText {
        font-size: 14px;
        color: #047857;
        margin-top: 4px;
        font-weight: 500;
    }

    /* Key Metrics Grid */
    .reMetricsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .reMetricCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .reMetricLabel {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-bottom: 6px;
    }
    .reMetricVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
    }

    /* Breakdown Table */
    .reTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #ffffff;
        margin-bottom: 24px;
    }
    .reTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        min-width: 600px;
    }
    .reTable th, .reTable td {
        padding: 11px 14px;
        border-bottom: 1px solid #f1f5f9;
    }
    .reTable th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        text-align: right;
    }
    .reTable th:first-child, .reTable td:first-child {
        text-align: left;
    }
    .reTable td {
        text-align: right;
        font-variant-numeric: tabular-nums;
        color: #1e293b;
    }
    .reTable tr:hover {
        background: #f8fafc;
    }

    .reActionBtns {
        display: flex;
        gap: 12px;
        justify-content: center;
        margin-top: 20px;
    }
    .reBtn {
        padding: 10px 22px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        border: none;
        transition: all 0.15s ease;
    }
    .reBtnReset {
        background: #e2e8f0;
        color: #334155;
    }
    .reBtnReset:hover {
        background: #cbd5e1;
    }

    /* Content & Editorial */
    .reContentCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 32px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
        color: #334155;
        line-height: 1.7;
    }
    .reContentCard h2 {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        margin: 28px 0 12px 0;
    }
    .reContentCard h2:first-child {
        margin-top: 0;
    }
    .reContentCard h3 {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin: 20px 0 8px 0;
    }
    .reContentCard p {
        margin-bottom: 16px;
        color: #475569;
    }
    .reContentCard ul, .reContentCard ol {
        margin-bottom: 16px;
        padding-left: 20px;
    }
    .reContentCard li {
        margin-bottom: 8px;
    }

    /* FAQ */
    .reFaqItem {
        border-bottom: 1px solid #e2e8f0;
        padding: 16px 0;
    }
    .reFaqItem:last-child {
        border-bottom: none;
    }
    .reFaqQ {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .reFaqA {
        margin-top: 10px;
        color: #475569;
        font-size: 14.5px;
        line-height: 1.6;
    }
</style>

<div class="container py-4">
    <div class="reCalcWrap">
        <!-- Header -->
        <div class="reCalcHeader">
            <span class="reCalcBadge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                Real Estate Valuation & Investment Analysis
            </span>
            <h1 class="reCalcTitle">Real Estate Calculator</h1>
            <p class="reCalcSub">
                Evaluate rental property investments, capitalization rate (Cap Rate), Cash-on-Cash return (CoC), Net Operating Income (NOI), Gross Rent Multiplier (GRM), and annual net cash flows.
            </p>
        </div>

        <!-- Currency Selector -->
        <div class="reCurrBar">
            <span style="font-size: 13px; font-weight: 700; color: #64748b;">Currency:</span>
            <button type="button" class="reCurrPill active" data-symbol="$" data-code="USD">$ USD</button>
            <button type="button" class="reCurrPill" data-symbol="€" data-code="EUR">€ EUR</button>
            <button type="button" class="reCurrPill" data-symbol="£" data-code="GBP">£ GBP</button>
            <button type="button" class="reCurrPill" data-symbol="₹" data-code="INR">₹ INR</button>
            <button type="button" class="reCurrPill" data-symbol="C$" data-code="CAD">C$ CAD</button>
            <button type="button" class="reCurrPill" data-symbol="A$" data-code="AUD">A$ AUD</button>
        </div>

        <!-- Main Card -->
        <div class="reCalcCard">
            <div class="reGrid">
                <!-- Col 1: Purchase Price & Financing -->
                <div class="reCol">
                    <div class="reColTitle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 18V6"/></svg>
                        Acquisition &amp; Mortgage Terms
                    </div>

                    <div class="reField">
                        <label class="reLabel" for="purchasePrice">Property Purchase Price</label>
                        <div class="reInputWrap">
                            <span class="reInputPrefix">$</span>
                            <input type="number" id="purchasePrice" class="reInput" value="350000" min="10000" step="5000">
                        </div>
                    </div>

                    <div class="reField">
                        <label class="reLabel" for="downPaymentPct">Down Payment (%)</label>
                        <div class="reInputWrap">
                            <input type="number" id="downPaymentPct" class="reInput noPrefix hasSuffix" value="20" min="0" max="100" step="1">
                            <span class="reInputSuffix">%</span>
                        </div>
                        <div class="reSubLabel">Standard investment property down payment is 20% to 25%</div>
                    </div>

                    <div class="reField">
                        <label class="reLabel" for="closingCosts">Closing Costs &amp; Initial Repairs</label>
                        <div class="reInputWrap">
                            <span class="reInputPrefix">$</span>
                            <input type="number" id="closingCosts" class="reInput" value="10000" min="0" step="500">
                        </div>
                        <div class="reSubLabel">Title fees, inspections, appraisal &amp; immediate make-ready rehab</div>
                    </div>

                    <div class="reField">
                        <label class="reLabel" for="mortgageRate">Mortgage Interest Rate</label>
                        <div class="reInputWrap">
                            <input type="number" id="mortgageRate" class="reInput noPrefix hasSuffix" value="6.75" min="0.5" max="25" step="0.125">
                            <span class="reInputSuffix">%</span>
                        </div>
                    </div>

                    <div class="reField">
                        <label class="reLabel" for="loanTermYears">Mortgage Term (Years)</label>
                        <div class="reInputWrap">
                            <input type="number" id="loanTermYears" class="reInput noPrefix hasSuffix" value="30" min="5" max="40" step="5">
                            <span class="reInputSuffix">yrs</span>
                        </div>
                    </div>
                </div>

                <!-- Col 2: Rental Income & Operating Expenses -->
                <div class="reCol">
                    <div class="reColTitle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        Rental Income &amp; Operating Expenses
                    </div>

                    <div class="reField">
                        <label class="reLabel" for="monthlyGrossRent">Gross Monthly Rental Income</label>
                        <div class="reInputWrap">
                            <span class="reInputPrefix">$</span>
                            <input type="number" id="monthlyGrossRent" class="reInput" value="2600" min="100" step="50">
                        </div>
                        <div class="reSubLabel">Total monthly rent collected from all units</div>
                    </div>

                    <div class="reField">
                        <label class="reLabel" for="vacancyRatePct">Vacancy Rate (%)</label>
                        <div class="reInputWrap">
                            <input type="number" id="vacancyRatePct" class="reInput noPrefix hasSuffix" value="5.0" min="0" max="30" step="0.5">
                            <span class="reInputSuffix">%</span>
                        </div>
                        <div class="reSubLabel">Expected unleased turnover allowance (typically 5% to 8%)</div>
                    </div>

                    <div class="reField">
                        <label class="reLabel" for="annualPropertyTaxes">Annual Property Taxes</label>
                        <div class="reInputWrap">
                            <span class="reInputPrefix">$</span>
                            <input type="number" id="annualPropertyTaxes" class="reInput" value="4200" min="0" step="100">
                        </div>
                    </div>

                    <div class="reField">
                        <label class="reLabel" for="annualInsurance">Annual Hazard Insurance</label>
                        <div class="reInputWrap">
                            <span class="reInputPrefix">$</span>
                            <input type="number" id="annualInsurance" class="reInput" value="1500" min="0" step="50">
                        </div>
                    </div>

                    <div class="reField">
                        <label class="reLabel" for="managementFeePct">Property Management Fee (%)</label>
                        <div class="reInputWrap">
                            <input type="number" id="managementFeePct" class="reInput noPrefix hasSuffix" value="8.0" min="0" max="25" step="0.5">
                            <span class="reInputSuffix">%</span>
                        </div>
                        <div class="reSubLabel">Professional manager fee (0% if self-managed)</div>
                    </div>

                    <div class="reField">
                        <label class="reLabel" for="maintenanceCapExPct">Repairs &amp; CapEx Reserve (%)</label>
                        <div class="reInputWrap">
                            <input type="number" id="maintenanceCapExPct" class="reInput noPrefix hasSuffix" value="8.0" min="0" max="25" step="0.5">
                            <span class="reInputSuffix">%</span>
                        </div>
                        <div class="reSubLabel">Routine maintenance + capital expenditures (roof, HVAC)</div>
                    </div>
                </div>
            </div>

            <!-- Results Showcase -->
            <div class="reResultBox">
                <div class="reResultHeader">
                    <span class="reResultTag" id="resTag">Net Annual Cash Flow</span>
                    <span style="font-size: 13px; font-weight: 600; color: #047857;" id="resCoCBadge">Cash-on-Cash: 7.21%</span>
                </div>
                <div class="reResultBigVal" id="resNetCashFlow">$5,768.40 / yr</div>
                <div class="reResultSubText" id="resSubText">Generates $480.70 net monthly cash flow into your pocket after mortgage debt service.</div>
            </div>

            <!-- Key Investment Metrics Grid -->
            <div class="reMetricsGrid">
                <div class="reMetricCard">
                    <div class="reMetricLabel">Capitalization Rate (Cap Rate)</div>
                    <div class="reMetricVal" id="metricCapRate" style="color: #059669;">6.57%</div>
                </div>
                <div class="reMetricCard">
                    <div class="reMetricLabel">Cash-on-Cash Return (CoC)</div>
                    <div class="reMetricVal" id="metricCashOnCash" style="color: #2563eb;">7.21%</div>
                </div>
                <div class="reMetricCard">
                    <div class="reMetricLabel">Net Operating Income (NOI)</div>
                    <div class="reMetricVal" id="metricNOI" style="color: #0f172a;">$23,004.00</div>
                </div>
                <div class="reMetricCard">
                    <div class="reMetricLabel">Gross Rent Multiplier (GRM)</div>
                    <div class="reMetricVal" id="metricGRM" style="color: #6366f1;">11.22x</div>
                </div>
            </div>

            <!-- Investment Breakdown Table -->
            <div class="reColTitle" style="margin-top: 10px; margin-bottom: 12px; border-bottom: none;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                Detailed Annual Pro Forma Cash Flow Statement
            </div>
            <div class="reTableWrap">
                <table class="reTable">
                    <thead>
                        <tr>
                            <th>Operating Statement Line Item</th>
                            <th>Monthly</th>
                            <th>Annual</th>
                            <th>% of Effective Gross Income</th>
                        </tr>
                    </thead>
                    <tbody id="reTableBody">
                        <!-- Populated by JS -->
                    </tbody>
                </table>
            </div>

            <div class="reActionBtns">
                <button type="button" class="reBtn reBtnReset" id="btnResetRe">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 4px;"><path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M8 16H3v5"/></svg>
                    Reset Defaults
                </button>
            </div>
        </div>

        <!-- Comprehensive Editorial & Educational Guide -->
        <div class="reContentCard">
            <h2>Real Estate Investment Analysis: Cap Rate, Cash-on-Cash & Cash Flow</h2>
            <p>
                Purchasing residential duplexes, single-family rental homes, or multi-family commercial buildings requires thorough quantitative underwriting. Relying solely on gross rental revenue without accounting for vacancy, property management, capital reserves, and debt service is the most common reason real estate investors fail to achieve projected returns.
            </p>

            <h2>Essential Real Estate Investment Metrics</h2>

            <h3>1. Capitalization Rate (Cap Rate)</h3>
            <p>
                The <strong>Cap Rate</strong> measures an unleveraged property's intrinsic return on purchase price. It assumes you bought the property 100% in cash with no mortgage:
            </p>
            <div style="background: #f8fafc; padding: 14px 18px; border-left: 4px solid #059669; border-radius: 8px; margin-bottom: 16px; font-family: monospace; font-size: 14px;">
                Cap Rate (%) = [ Net Operating Income (NOI) ÷ Purchase Price ] × 100%
            </div>
            <p>
                A higher Cap Rate indicates higher annual yield (and typically higher tenant risk or an older property), whereas low Cap Rates (4%–5%) denote prime, highly liquid Class-A metropolitan assets.
            </p>

            <h3>2. Cash-on-Cash Return (CoC)</h3>
            <p>
                Unlike Cap Rate, <strong>Cash-on-Cash Return</strong> evaluates your leveraged yield based strictly on the actual liquid equity you invested out of pocket (Down Payment + Closing Costs + Initial Rehab):
            </p>
            <div style="background: #f8fafc; padding: 14px 18px; border-left: 4px solid #2563eb; border-radius: 8px; margin-bottom: 16px; font-family: monospace; font-size: 14px;">
                Cash-on-Cash (%) = [ Annual Net Cash Flow (After Debt Service) ÷ Total Out-of-Pocket Cash Invested ] × 100%
            </div>

            <h3>3. Net Operating Income (NOI)</h3>
            <div style="background: #f8fafc; padding: 14px 18px; border-left: 4px solid #6366f1; border-radius: 8px; margin-bottom: 16px; font-family: monospace; font-size: 14px;">
                NOI = Effective Gross Income (Gross Rent - Vacancy) - All Operating Expenses (Taxes, Insurance, Management, CapEx/Repairs)
            </div>
            <p>
                <em>Crucial note:</em> Under standard accounting principles, mortgage principal and interest are <strong>never</strong> deducted from NOI (mortgage payments are debt service, not property operating expenses).
            </p>

            <h3>4. Gross Rent Multiplier (GRM)</h3>
            <div style="background: #f8fafc; padding: 14px 18px; border-left: 4px solid #f59e0b; border-radius: 8px; margin-bottom: 16px; font-family: monospace; font-size: 14px;">
                GRM = Property Purchase Price ÷ Gross Annual Scheduled Rental Income
            </div>

            <h2>The 50% Rule & 1% Rule of Thumb</h2>
            <ul>
                <li><strong>The 1% Rule:</strong> A prospective rental property should generate approximately 1% of its total acquisition cost in gross monthly rent (e.g., a $200,000 property should rent for ~$2,000/mo) to comfortably cover expenses and debt.</li>
                <li><strong>The 50% Rule:</strong> On average across national historical datasets, operating expenses (taxes, insurance, vacancy, maintenance, management) consume roughly 45% to 50% of effective gross rental income before paying the mortgage.</li>
            </ul>

            <h2>Frequently Asked Questions (FAQ)</h2>
            <div class="reFaqItem">
                <div class="reFaqQ">What is the difference between Cap Rate and Cash-on-Cash Return?</div>
                <div class="reFaqA">
                    <strong>Cap Rate</strong> ignores leverage and evaluates the pure return of the real estate itself. <strong>Cash-on-Cash Return</strong> measures the leveraged return on your personal invested cash, explicitly accounting for your mortgage payments.
                </div>
            </div>

            <div class="reFaqItem">
                <div class="reFaqQ">What is CapEx (Capital Expenditures) vs. Routine Maintenance?</div>
                <div class="reFaqA">
                    <strong>Routine Maintenance</strong> covers recurring minor repairs (leaky faucets, unclogging drains, touch-up paint). <strong>CapEx</strong> represents long-term major component replacements that occur every 10–30 years (replacing an entire roof, installing a new HVAC system, repaving a parking lot, or replacing water heaters).
                </div>
            </div>

            <div class="reFaqItem">
                <div class="reFaqQ">How does depreciation shelter rental real estate income from taxes?</div>
                <div class="reFaqA">
                    Under US tax law, residential rental building value (excluding land) is depreciated over 27.5 years on a straight-line basis. This non-cash paper deduction frequently reduces or completely wipes out your taxable net rental profit on IRS Schedule E while your bank account still collects positive green cash flow.
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let currSymbol = '$';

    // Elements
    const purchasePrice = document.getElementById('purchasePrice');
    const downPaymentPct = document.getElementById('downPaymentPct');
    const closingCosts = document.getElementById('closingCosts');
    const mortgageRate = document.getElementById('mortgageRate');
    const loanTermYears = document.getElementById('loanTermYears');

    const monthlyGrossRent = document.getElementById('monthlyGrossRent');
    const vacancyRatePct = document.getElementById('vacancyRatePct');
    const annualPropertyTaxes = document.getElementById('annualPropertyTaxes');
    const annualInsurance = document.getElementById('annualInsurance');
    const managementFeePct = document.getElementById('managementFeePct');
    const maintenanceCapExPct = document.getElementById('maintenanceCapExPct');

    const resNetCashFlow = document.getElementById('resNetCashFlow');
    const resSubText = document.getElementById('resSubText');
    const resCoCBadge = document.getElementById('resCoCBadge');

    const metricCapRate = document.getElementById('metricCapRate');
    const metricCashOnCash = document.getElementById('metricCashOnCash');
    const metricNOI = document.getElementById('metricNOI');
    const metricGRM = document.getElementById('metricGRM');

    const reTableBody = document.getElementById('reTableBody');
    const btnResetRe = document.getElementById('btnResetRe');

    // Currency Switcher
    const currPills = document.querySelectorAll('.reCurrPill');
    currPills.forEach(pill => {
        pill.addEventListener('click', function() {
            currPills.forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            currSymbol = this.getAttribute('data-symbol') || '$';
            document.querySelectorAll('.reInputPrefix').forEach(p => p.textContent = currSymbol);
            calculateRealEstate();
        });
    });

    function fmt(val) {
        return currSymbol + parseFloat(val || 0).toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function calculateRealEstate() {
        const price = Math.max(1000, parseFloat(purchasePrice.value) || 0);
        const downPct = Math.min(100, Math.max(0, parseFloat(downPaymentPct.value) || 0)) / 100;
        const closing = Math.max(0, parseFloat(closingCosts.value) || 0);
        const mortInterest = Math.max(0, parseFloat(mortgageRate.value) || 0) / 100;
        const years = Math.max(1, parseInt(loanTermYears.value) || 30);

        const grossRentMonthly = Math.max(0, parseFloat(monthlyGrossRent.value) || 0);
        const grossRentAnnual = grossRentMonthly * 12;

        const vacPct = Math.min(100, Math.max(0, parseFloat(vacancyRatePct.value) || 0)) / 100;
        const propTaxAnnual = Math.max(0, parseFloat(annualPropertyTaxes.value) || 0);
        const insuranceAnnual = Math.max(0, parseFloat(annualInsurance.value) || 0);
        const mgmtPct = Math.max(0, parseFloat(managementFeePct.value) || 0) / 100;
        const maintPct = Math.max(0, parseFloat(maintenanceCapExPct.value) || 0) / 100;

        // Investment Capital
        const downPayment = price * downPct;
        const loanAmount = price - downPayment;
        const totalCashInvested = downPayment + closing;

        // Effective Gross Income (EGI)
        const vacancyLossAnnual = grossRentAnnual * vacPct;
        const effectiveGrossIncome = grossRentAnnual - vacancyLossAnnual;

        // Operating Expenses
        const mgmtCostAnnual = effectiveGrossIncome * mgmtPct;
        const maintCostAnnual = effectiveGrossIncome * maintPct;
        const totalOperatingExpenses = propTaxAnnual + insuranceAnnual + mgmtCostAnnual + maintCostAnnual;

        // Net Operating Income (NOI)
        const noi = effectiveGrossIncome - totalOperatingExpenses;

        // Mortgage Debt Service
        let monthlyMortgage = 0;
        if (loanAmount > 0 && mortInterest > 0) {
            const monthlyRate = mortInterest / 12;
            const numMonths = years * 12;
            monthlyMortgage = loanAmount * (monthlyRate * Math.pow(1 + monthlyRate, numMonths)) / (Math.pow(1 + monthlyRate, numMonths) - 1);
        } else if (loanAmount > 0) {
            monthlyMortgage = loanAmount / (years * 12);
        }
        const annualDebtService = monthlyMortgage * 12;

        // Cash Flow
        const netCashFlowAnnual = noi - annualDebtService;
        const netCashFlowMonthly = netCashFlowAnnual / 12;

        // Valuation Metrics
        const capRate = price > 0 ? (noi / price) * 100 : 0;
        const cashOnCash = totalCashInvested > 0 ? (netCashFlowAnnual / totalCashInvested) * 100 : 0;
        const grm = grossRentAnnual > 0 ? (price / grossRentAnnual) : 0;

        // Render Results
        resNetCashFlow.textContent = `${fmt(netCashFlowAnnual)} / yr`;
        resSubText.textContent = `Generates ${fmt(netCashFlowMonthly)} net monthly cash flow after ${fmt(monthlyMortgage)} monthly mortgage debt service.`;
        resCoCBadge.textContent = `Cash-on-Cash: ${cashOnCash.toFixed(2)}%`;

        metricCapRate.textContent = capRate.toFixed(2) + '%';
        metricCashOnCash.textContent = cashOnCash.toFixed(2) + '%';
        metricNOI.textContent = fmt(noi);
        metricGRM.textContent = grm.toFixed(2) + 'x';

        // Pro Forma Table
        const egiSafe = effectiveGrossIncome > 0 ? effectiveGrossIncome : 1;
        reTableBody.innerHTML = `
            <tr style="font-weight: 700;">
                <td><strong>Gross Scheduled Rental Income</strong></td>
                <td>${fmt(grossRentMonthly)}</td>
                <td>${fmt(grossRentAnnual)}</td>
                <td>—</td>
            </tr>
            <tr>
                <td>Vacancy Allowance (${(vacPct * 100).toFixed(1)}%)</td>
                <td style="color: #ea580c;">-${fmt(vacancyLossAnnual / 12)}</td>
                <td style="color: #ea580c;">-${fmt(vacancyLossAnnual)}</td>
                <td>—</td>
            </tr>
            <tr style="background: #f8fafc; font-weight: 700;">
                <td style="color: #059669;">Effective Gross Income (EGI)</td>
                <td style="color: #059669;">${fmt(effectiveGrossIncome / 12)}</td>
                <td style="color: #059669;">${fmt(effectiveGrossIncome)}</td>
                <td>100.00%</td>
            </tr>
            <tr>
                <td>Property Taxes</td>
                <td style="color: #ea580c;">-${fmt(propTaxAnnual / 12)}</td>
                <td style="color: #ea580c;">-${fmt(propTaxAnnual)}</td>
                <td>${((propTaxAnnual / egiSafe) * 100).toFixed(2)}%</td>
            </tr>
            <tr>
                <td>Property Hazard Insurance</td>
                <td style="color: #ea580c;">-${fmt(insuranceAnnual / 12)}</td>
                <td style="color: #ea580c;">-${fmt(insuranceAnnual)}</td>
                <td>${((insuranceAnnual / egiSafe) * 100).toFixed(2)}%</td>
            </tr>
            <tr>
                <td>Property Management (${(mgmtPct * 100).toFixed(1)}%)</td>
                <td style="color: #ea580c;">-${fmt(mgmtCostAnnual / 12)}</td>
                <td style="color: #ea580c;">-${fmt(mgmtCostAnnual)}</td>
                <td>${((mgmtCostAnnual / egiSafe) * 100).toFixed(2)}%</td>
            </tr>
            <tr>
                <td>Maintenance & CapEx Reserves (${(maintPct * 100).toFixed(1)}%)</td>
                <td style="color: #ea580c;">-${fmt(maintCostAnnual / 12)}</td>
                <td style="color: #ea580c;">-${fmt(maintCostAnnual)}</td>
                <td>${((maintCostAnnual / egiSafe) * 100).toFixed(2)}%</td>
            </tr>
            <tr style="background: #f1f5f9; font-weight: 700;">
                <td>Total Operating Expenses</td>
                <td style="color: #ea580c;">-${fmt(totalOperatingExpenses / 12)}</td>
                <td style="color: #ea580c;">-${fmt(totalOperatingExpenses)}</td>
                <td>${((totalOperatingExpenses / egiSafe) * 100).toFixed(2)}%</td>
            </tr>
            <tr style="background: #f0fdf4; font-weight: 800;">
                <td style="color: #059669;">Net Operating Income (NOI)</td>
                <td style="color: #059669;">${fmt(noi / 12)}</td>
                <td style="color: #059669;">${fmt(noi)}</td>
                <td style="color: #059669;">${((noi / egiSafe) * 100).toFixed(2)}%</td>
            </tr>
            <tr>
                <td>Mortgage Debt Service (P&I)</td>
                <td style="color: #ea580c;">-${fmt(monthlyMortgage)}</td>
                <td style="color: #ea580c;">-${fmt(annualDebtService)}</td>
                <td>${((annualDebtService / egiSafe) * 100).toFixed(2)}%</td>
            </tr>
            <tr style="background: #ecfdf5; font-weight: 900; font-size: 14.5px;">
                <td style="color: #047857;">Net Pre-Tax Cash Flow</td>
                <td style="color: #047857;">${fmt(netCashFlowMonthly)}</td>
                <td style="color: #047857;">${fmt(netCashFlowAnnual)}</td>
                <td style="color: #047857;">${((netCashFlowAnnual / egiSafe) * 100).toFixed(2)}%</td>
            </tr>
        `;
    }

    const allInputs = [purchasePrice, downPaymentPct, closingCosts, mortgageRate, loanTermYears, monthlyGrossRent, vacancyRatePct, annualPropertyTaxes, annualInsurance, managementFeePct, maintenanceCapExPct];
    allInputs.forEach(el => {
        el.addEventListener('input', calculateRealEstate);
        el.addEventListener('change', calculateRealEstate);
    });

    btnResetRe.addEventListener('click', function() {
        purchasePrice.value = 350000;
        downPaymentPct.value = 20;
        closingCosts.value = 10000;
        mortgageRate.value = 6.75;
        loanTermYears.value = 30;
        monthlyGrossRent.value = 2600;
        vacancyRatePct.value = 5.0;
        annualPropertyTaxes.value = 4200;
        annualInsurance.value = 1500;
        managementFeePct.value = 8.0;
        maintenanceCapExPct.value = 8.0;
        calculateRealEstate();
    });

    calculateRealEstate();
});
</script>
@endsection