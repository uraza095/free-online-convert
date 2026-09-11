@extends('layouts.app', ['title' => 'Business Loan Calculator - Commercial Debt, SBA 7(a), APR & DSCR Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .bizLoanWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .bizLoanHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .bizLoanBadge {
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
    .bizLoanTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .bizLoanSub {
        font-size: 15px;
        color: #64748b;
        max-width: 720px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .bizLoanCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Currency selector pill bar */
    .bizLoanCurrBar {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .bizLoanCurrPill {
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
    .bizLoanCurrPill.active {
        background: #4f46e5;
        color: #ffffff;
        border-color: #4f46e5;
    }

    /* Loan Preset Tabs */
    .bizLoanTabContainer {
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
    .bizLoanTabBtn {
        flex: 1 1 auto;
        padding: 10px 18px;
        border: none;
        border-radius: 10px;
        background: transparent;
        color: #64748b;
        font-weight: 700;
        font-size: 13.5px;
        cursor: pointer;
        transition: all 0.2s ease;
        text-align: center;
        white-space: nowrap;
    }
    .bizLoanTabBtn.active {
        background: #ffffff;
        color: #4f46e5;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.12);
    }

    /* Grid Layout */
    .bizLoanGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .bizLoanCol {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
    }
    .bizLoanColTitle {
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

    .bizLoanField {
        margin-bottom: 16px;
    }
    .bizLoanField:last-child {
        margin-bottom: 0;
    }
    .bizLoanLabel {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 6px;
    }
    .bizLoanSubLabel {
        font-size: 11px;
        color: #64748b;
        margin-top: 3px;
    }
    .bizLoanInputWrap {
        position: relative;
        display: flex;
        align-items: center;
    }
    .bizLoanInputPrefix {
        position: absolute;
        left: 14px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }
    .bizLoanInputSuffix {
        position: absolute;
        right: 14px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }
    .bizLoanInput {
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
    .bizLoanInput.noPrefix {
        padding-left: 14px;
    }
    .bizLoanInput.hasSuffix {
        padding-right: 36px;
    }
    .bizLoanInput:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }
    .bizLoanSelect {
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

    /* Results Showcase */
    .bizLoanResultBox {
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 24px;
        background: #eef2ff;
        border: 1px solid #c7d2fe;
        transition: all 0.2s ease;
    }
    .bizLoanResultHeader {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
        flex-wrap: wrap;
        gap: 10px;
    }
    .bizLoanResultTag {
        font-size: 12.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 6px 14px;
        border-radius: 99px;
        background: #e0e7ff;
        color: #3730a3;
    }
    .bizLoanBigVal {
        font-size: 42px;
        font-weight: 900;
        color: #0f172a;
        line-height: 1.1;
    }
    .bizLoanSubText {
        font-size: 14px;
        color: #4f46e5;
        margin-top: 4px;
        font-weight: 500;
    }

    /* Summary Metrics Grid */
    .bizLoanMetricsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .bizLoanMetricCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .bizLoanMetricLabel {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-bottom: 6px;
    }
    .bizLoanMetricVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
    }

    /* Amortization Table */
    .bizLoanTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #ffffff;
        margin-bottom: 24px;
    }
    .bizLoanTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        min-width: 620px;
    }
    .bizLoanTable th, .bizLoanTable td {
        padding: 11px 14px;
        border-bottom: 1px solid #f1f5f9;
    }
    .bizLoanTable th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        text-align: right;
    }
    .bizLoanTable th:first-child, .bizLoanTable td:first-child {
        text-align: left;
    }
    .bizLoanTable td {
        text-align: right;
        font-variant-numeric: tabular-nums;
        color: #1e293b;
    }
    .bizLoanTable tr:hover {
        background: #f8fafc;
    }
    .bizLoanTable tfoot td {
        font-weight: 800;
        background: #f8fafc;
        border-top: 2px solid #cbd5e1;
        border-bottom: none;
    }

    .bizLoanActionBtns {
        display: flex;
        gap: 12px;
        justify-content: center;
        margin-top: 20px;
    }
    .bizLoanBtn {
        padding: 10px 22px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        border: none;
        transition: all 0.15s ease;
    }
    .bizLoanBtnReset {
        background: #e2e8f0;
        color: #334155;
    }
    .bizLoanBtnReset:hover {
        background: #cbd5e1;
    }

    /* Content & Editorial */
    .bizLoanContentCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 32px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
        color: #334155;
        line-height: 1.7;
    }
    .bizLoanContentCard h2 {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        margin: 28px 0 12px 0;
    }
    .bizLoanContentCard h2:first-child {
        margin-top: 0;
    }
    .bizLoanContentCard h3 {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin: 20px 0 8px 0;
    }
    .bizLoanContentCard p {
        margin-bottom: 16px;
        color: #475569;
    }
    .bizLoanContentCard ul, .bizLoanContentCard ol {
        margin-bottom: 16px;
        padding-left: 20px;
    }
    .bizLoanContentCard li {
        margin-bottom: 8px;
    }

    /* FAQ */
    .bizLoanFaqItem {
        border-bottom: 1px solid #e2e8f0;
        padding: 16px 0;
    }
    .bizLoanFaqItem:last-child {
        border-bottom: none;
    }
    .bizLoanFaqQ {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .bizLoanFaqA {
        margin-top: 10px;
        color: #475569;
        font-size: 14.5px;
        line-height: 1.6;
    }
</style>

<div class="container py-4">
    <div class="bizLoanWrap">
        <!-- Header -->
        <div class="bizLoanHeader">
            <span class="bizLoanBadge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                Commercial Debt & Lending Suite
            </span>
            <h1 class="bizLoanTitle">Business Loan Calculator</h1>
            <p class="bizLoanSub">
                Estimate monthly debt payments, total interest costs, origination fees, true APR, and Debt Service Coverage Ratios (DSCR) for SBA 7(a), commercial mortgages, and working capital loans.
            </p>
        </div>

        <!-- Currency Selector -->
        <div class="bizLoanCurrBar">
            <span style="font-size: 13px; font-weight: 700; color: #64748b;">Currency:</span>
            <button type="button" class="bizLoanCurrPill active" data-symbol="$" data-code="USD">$ USD</button>
            <button type="button" class="bizLoanCurrPill" data-symbol="€" data-code="EUR">€ EUR</button>
            <button type="button" class="bizLoanCurrPill" data-symbol="£" data-code="GBP">£ GBP</button>
            <button type="button" class="bizLoanCurrPill" data-symbol="₹" data-code="INR">₹ INR</button>
            <button type="button" class="bizLoanCurrPill" data-symbol="C$" data-code="CAD">C$ CAD</button>
            <button type="button" class="bizLoanCurrPill" data-symbol="A$" data-code="AUD">A$ AUD</button>
        </div>

        <!-- Main Card -->
        <div class="bizLoanCard">
            <!-- Loan Presets Switcher -->
            <div class="bizLoanTabContainer">
                <button type="button" class="bizLoanTabBtn active" data-type="sba7a">SBA 7(a) Loan (10 Yrs @ 11.5%)</button>
                <button type="button" class="bizLoanTabBtn" data-type="term">Bank Term Loan (5 Yrs @ 9.0%)</button>
                <button type="button" class="bizLoanTabBtn" data-type="equipment">Equipment Financing (7 Yrs @ 7.5%)</button>
                <button type="button" class="bizLoanTabBtn" data-type="commercial">Commercial Real Estate (25 Yrs @ 7.0%)</button>
            </div>

            <div class="bizLoanGrid">
                <!-- Col 1: Loan Principal, Term & Rates -->
                <div class="bizLoanCol">
                    <div class="bizLoanColTitle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4f46e5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 18V6"/></svg>
                        Loan Terms & Borrowing Details
                    </div>

                    <div class="bizLoanField">
                        <label class="bizLoanLabel" for="loanAmount">Loan Principal Amount</label>
                        <div class="bizLoanInputWrap">
                            <span class="bizLoanInputPrefix">$</span>
                            <input type="number" id="loanAmount" class="bizLoanInput" value="250000" min="1000" step="5000">
                        </div>
                        <div class="bizLoanSubLabel">Total capital borrowed from bank or commercial lender</div>
                    </div>

                    <div class="bizLoanField">
                        <label class="bizLoanLabel" for="interestRate">Annual Interest Rate</label>
                        <div class="bizLoanInputWrap">
                            <input type="number" id="interestRate" class="bizLoanInput noPrefix hasSuffix" value="11.5" min="0.5" max="35" step="0.1">
                            <span class="bizLoanInputSuffix">%</span>
                        </div>
                        <div class="bizLoanSubLabel">Stated annual base interest rate (e.g. Prime + 3.0%)</div>
                    </div>

                    <div class="bizLoanField">
                        <label class="bizLoanLabel" for="loanTermYears">Loan Term (Years)</label>
                        <div class="bizLoanInputWrap">
                            <input type="number" id="loanTermYears" class="bizLoanInput noPrefix hasSuffix" value="10" min="1" max="30" step="1">
                            <span class="bizLoanInputSuffix">yrs</span>
                        </div>
                        <div class="bizLoanSubLabel">SBA: 10 yrs (working capital) or 25 yrs (real estate)</div>
                    </div>
                </div>

                <!-- Col 2: Fees & DSCR Underwriting -->
                <div class="bizLoanCol">
                    <div class="bizLoanColTitle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                        Origination Fees & DSCR Underwriting
                    </div>

                    <div class="bizLoanField">
                        <label class="bizLoanLabel" for="originationFeePct">Origination &amp; Closing Fees (%)</label>
                        <div class="bizLoanInputWrap">
                            <input type="number" id="originationFeePct" class="bizLoanInput noPrefix hasSuffix" value="3.0" min="0" max="10" step="0.1">
                            <span class="bizLoanInputSuffix">%</span>
                        </div>
                        <div class="bizLoanSubLabel">Standard SBA guaranty fees + bank origination (typically 2% to 4%)</div>
                    </div>

                    <div class="bizLoanField">
                        <label class="bizLoanLabel" for="annualNetOperatingIncome">Annual Net Operating Income (NOI / EBITDA)</label>
                        <div class="bizLoanInputWrap">
                            <span class="bizLoanInputPrefix">$</span>
                            <input type="number" id="annualNetOperatingIncome" class="bizLoanInput" value="65000" min="0" step="2500">
                        </div>
                        <div class="bizLoanSubLabel">Annual business earnings before interest, taxes, and debt service</div>
                    </div>

                    <div class="bizLoanField">
                        <label class="bizLoanLabel">Debt Service Coverage Ratio (DSCR)</label>
                        <div style="font-size: 18px; font-weight: 800; color: #0f172a; padding: 10px 14px; background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 10px; display: flex; justify-content: space-between; align-items: center;">
                            <span id="dispDscrVal">1.54x</span>
                            <span id="dispDscrBadge" style="font-size: 11px; padding: 3px 10px; border-radius: 99px; background: #dcfce7; color: #15803d; font-weight: 800;">Strong (Lender Approved)</span>
                        </div>
                        <div class="bizLoanSubLabel">Lenders generally require DSCR &gt; 1.25x to qualify</div>
                    </div>
                </div>
            </div>

            <!-- Results Showcase -->
            <div class="bizLoanResultBox">
                <div class="bizLoanResultHeader">
                    <span class="bizLoanResultTag" id="resTag">Monthly Debt Payment</span>
                    <span style="font-size: 13px; font-weight: 600; color: #4f46e5;">Principal &amp; Interest</span>
                </div>
                <div class="bizLoanBigVal" id="resMonthlyPayment">$3,516.48</div>
                <div class="bizLoanSubText" id="resSubText">Annual debt service is $42,197.76 across 120 monthly installments.</div>
            </div>

            <!-- Summary Metric Cards -->
            <div class="bizLoanMetricsGrid">
                <div class="bizLoanMetricCard">
                    <div class="bizLoanMetricLabel">Total Interest Cost</div>
                    <div class="bizLoanMetricVal" id="metricTotalInterest" style="color: #ea580c;">$171,977.60</div>
                </div>
                <div class="bizLoanMetricCard">
                    <div class="bizLoanMetricLabel">Total Upfront Fees</div>
                    <div class="bizLoanMetricVal" id="metricUpfrontFees">$7,500.00</div>
                </div>
                <div class="bizLoanMetricCard">
                    <div class="bizLoanMetricLabel">Effective APR (With Fees)</div>
                    <div class="bizLoanMetricVal" id="metricAprVal" style="color: #4f46e5;">12.24%</div>
                </div>
                <div class="bizLoanMetricCard">
                    <div class="bizLoanMetricLabel">Total Cost of Loan</div>
                    <div class="bizLoanMetricVal" id="metricTotalCost" style="color: #0f172a;">$429,477.60</div>
                </div>
            </div>

            <!-- Annual Amortization Table -->
            <div class="bizLoanColTitle" style="margin-top: 10px; margin-bottom: 12px; border-bottom: none;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4f46e5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                Annual Commercial Debt Amortization Schedule
            </div>
            <div class="bizLoanTableWrap">
                <table class="bizLoanTable">
                    <thead>
                        <tr>
                            <th>Year</th>
                            <th>Starting Principal</th>
                            <th>Annual Payment</th>
                            <th>Principal Paid</th>
                            <th>Interest Paid</th>
                            <th>Ending Balance</th>
                        </tr>
                    </thead>
                    <tbody id="bizLoanTableBody">
                        <!-- Populated by JS -->
                    </tbody>
                    <tfoot>
                        <tr>
                            <td>Total / Final</td>
                            <td>—</td>
                            <td id="tfootTotalPaid">$421,977.60</td>
                            <td id="tfootTotalPrincipal">$250,000.00</td>
                            <td id="tfootTotalInterest" style="color: #ea580c;">$171,977.60</td>
                            <td>$0.00</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="bizLoanActionBtns">
                <button type="button" class="bizLoanBtn bizLoanBtnReset" id="btnResetBizLoan">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 4px;"><path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M8 16H3v5"/></svg>
                    Reset Defaults
                </button>
            </div>
        </div>

        <!-- Comprehensive Editorial & Educational Guide -->
        <div class="bizLoanContentCard">
            <h2>Guide to Commercial Financing: SBA Loans, Debt Service & APR</h2>
            <p>
                Financing a small business expansion, commercial building purchase, or equipment acquisition requires careful debt modeling. Unlike personal consumer loans, commercial lenders evaluate creditworthiness using cash flow ratios, collateral valuation, and strict debt coverage benchmarks.
            </p>

            <h2>Major Business Loan Types Compared</h2>
            <div style="overflow-x: auto; margin: 20px 0;">
                <table class="bizLoanTable" style="border: 1px solid #e2e8f0; border-radius: 10px;">
                    <thead>
                        <tr>
                            <th>Financing Program</th>
                            <th>Typical Terms</th>
                            <th>Interest Rates</th>
                            <th>Best Used For</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>SBA 7(a) Loan</strong></td>
                            <td>10 to 25 Years</td>
                            <td>Prime + 2.25% to 4.75%</td>
                            <td>Working capital, business acquisitions, refinancing</td>
                        </tr>
                        <tr>
                            <td><strong>SBA 504 Loan</strong></td>
                            <td>10, 20, or 25 Years</td>
                            <td>Fixed below-market rates</td>
                            <td>Owner-occupied commercial real estate & heavy machinery</td>
                        </tr>
                        <tr>
                            <td><strong>Conventional Term Loan</strong></td>
                            <td>3 to 10 Years</td>
                            <td>7.0% to 12.0%</td>
                            <td>Established businesses with strong balance sheets</td>
                        </tr>
                        <tr>
                            <td><strong>Equipment Financing</strong></td>
                            <td>3 to 7 Years</td>
                            <td>6.5% to 14.0%</td>
                            <td>Vehicles, manufacturing tooling, computers (asset acts as collateral)</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <h2>What is the Debt Service Coverage Ratio (DSCR)?</h2>
            <p>
                The <strong>Debt Service Coverage Ratio (DSCR)</strong> is the primary underwriting metric commercial credit analysts inspect to determine loan eligibility. It measures whether your business produces sufficient operating income (EBITDA / Net Operating Income) to service its annual principal and interest payments:
            </p>
            <div style="background: #f8fafc; padding: 14px 18px; border-left: 4px solid #4f46e5; border-radius: 8px; margin-bottom: 16px; font-family: monospace; font-size: 14px;">
                DSCR = Annual Net Operating Income (NOI) ÷ Total Annual Debt Service (P&amp;I)
            </div>
            <ul>
                <li><strong>DSCR &gt; 1.25x:</strong> Standard commercial approval benchmark. The business produces a 25% cash buffer above its loan obligations.</li>
                <li><strong>DSCR = 1.00x:</strong> Break-even cash flow. Any minor downturn or revenue dip creates a loan default.</li>
                <li><strong>DSCR &lt; 1.00x:</strong> Negative cash flow. The company loses money and cannot service its debt without outside equity injections.</li>
            </ul>

            <h2>Nominal Interest Rate vs. Effective APR</h2>
            <p>
                A commercial loan stating an "8% interest rate" with a 3% origination fee and closing costs carries a significantly higher <strong>Annual Percentage Rate (APR)</strong>. The APR reflects the true annual cost of borrowing by factoring upfront lender points, legal fees, appraisals, and guaranty assessments amortized over the life of the loan.
            </p>

            <h2>Frequently Asked Questions (FAQ)</h2>
            <div class="bizLoanFaqItem">
                <div class="bizLoanFaqQ">Are business loan interest payments tax-deductible?</div>
                <div class="bizLoanFaqA">
                    Yes. Under IRS rules, interest paid on business loans used strictly for business operations, equipment purchases, or working capital is generally 100% tax-deductible as an ordinary business expense (subject to Section 163(j) interest expense limitation rules for large corporations).
                </div>
            </div>

            <div class="bizLoanFaqItem">
                <div class="bizLoanFaqQ">What credit score is needed for an SBA business loan?</div>
                <div class="bizLoanFaqA">
                    Most SBA Preferred Lenders require a personal FICO credit score of at least <strong>680+</strong> from all owners with 20% or greater equity, alongside a proven business operating history of at least 2 years and a minimum DSCR of 1.15x to 1.25x.
                </div>
            </div>

            <div class="bizLoanFaqItem">
                <div class="bizLoanFaqQ">What is a personal guarantee on a commercial loan?</div>
                <div class="bizLoanFaqA">
                    A personal guarantee is a legal agreement stating that the business owner(s) will personally repay the loan balance using personal assets (such as home equity, personal savings, or investments) if the business entity defaults. Almost all SBA loans require unlimited personal guarantees from any owner holding 20% or more ownership.
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let currSymbol = '$';

    // Elements
    const loanAmount = document.getElementById('loanAmount');
    const interestRate = document.getElementById('interestRate');
    const loanTermYears = document.getElementById('loanTermYears');
    const originationFeePct = document.getElementById('originationFeePct');
    const annualNetOperatingIncome = document.getElementById('annualNetOperatingIncome');

    const dispDscrVal = document.getElementById('dispDscrVal');
    const dispDscrBadge = document.getElementById('dispDscrBadge');

    const resMonthlyPayment = document.getElementById('resMonthlyPayment');
    const resSubText = document.getElementById('resSubText');

    const metricTotalInterest = document.getElementById('metricTotalInterest');
    const metricUpfrontFees = document.getElementById('metricUpfrontFees');
    const metricAprVal = document.getElementById('metricAprVal');
    const metricTotalCost = document.getElementById('metricTotalCost');

    const bizLoanTableBody = document.getElementById('bizLoanTableBody');
    const tfootTotalPaid = document.getElementById('tfootTotalPaid');
    const tfootTotalPrincipal = document.getElementById('tfootTotalPrincipal');
    const tfootTotalInterest = document.getElementById('tfootTotalInterest');

    const btnResetBizLoan = document.getElementById('btnResetBizLoan');

    // Currency Switcher
    const currPills = document.querySelectorAll('.bizLoanCurrPill');
    currPills.forEach(pill => {
        pill.addEventListener('click', function() {
            currPills.forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            currSymbol = this.getAttribute('data-symbol') || '$';
            document.querySelectorAll('.bizLoanInputPrefix').forEach(p => p.textContent = currSymbol);
            calculateBizLoan();
        });
    });

    // Preset Tabs
    const tabBtns = document.querySelectorAll('.bizLoanTabBtn');
    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            tabBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const type = this.getAttribute('data-type');

            if (type === 'sba7a') {
                loanAmount.value = 250000;
                interestRate.value = 11.5;
                loanTermYears.value = 10;
                originationFeePct.value = 3.0;
                annualNetOperatingIncome.value = 65000;
            } else if (type === 'term') {
                loanAmount.value = 150000;
                interestRate.value = 9.0;
                loanTermYears.value = 5;
                originationFeePct.value = 2.0;
                annualNetOperatingIncome.value = 55000;
            } else if (type === 'equipment') {
                loanAmount.value = 100000;
                interestRate.value = 7.5;
                loanTermYears.value = 7;
                originationFeePct.value = 1.5;
                annualNetOperatingIncome.value = 40000;
            } else if (type === 'commercial') {
                loanAmount.value = 750000;
                interestRate.value = 7.0;
                loanTermYears.value = 25;
                originationFeePct.value = 1.5;
                annualNetOperatingIncome.value = 90000;
            }
            calculateBizLoan();
        });
    });

    function fmt(val) {
        return currSymbol + parseFloat(val || 0).toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function calculateBizLoan() {
        const principal = Math.max(100, parseFloat(loanAmount.value) || 0);
        const annualRate = Math.max(0.01, parseFloat(interestRate.value) || 0) / 100;
        const years = Math.max(1, Math.min(30, parseInt(loanTermYears.value) || 1));
        const feePct = Math.max(0, parseFloat(originationFeePct.value) || 0) / 100;
        const noi = Math.max(0, parseFloat(annualNetOperatingIncome.value) || 0);

        const totalMonths = years * 12;
        const monthlyRate = annualRate / 12;

        // Standard Monthly Payment formula: P * (r * (1+r)^n) / ((1+r)^n - 1)
        const monthlyPayment = principal * (monthlyRate * Math.pow(1 + monthlyRate, totalMonths)) / (Math.pow(1 + monthlyRate, totalMonths) - 1);
        const annualDebtService = monthlyPayment * 12;
        const totalPayments = monthlyPayment * totalMonths;
        const totalInterest = totalPayments - principal;
        const upfrontFees = principal * feePct;
        const totalLoanCost = totalPayments + upfrontFees;

        // DSCR Calculation
        const dscr = annualDebtService > 0 ? (noi / annualDebtService) : 0;
        dispDscrVal.textContent = dscr.toFixed(2) + 'x';

        if (dscr >= 1.35) {
            dispDscrBadge.textContent = 'Strong (Prime Approval)';
            dispDscrBadge.style.background = '#dcfce7';
            dispDscrBadge.style.color = '#15803d';
        } else if (dscr >= 1.20) {
            dispDscrBadge.textContent = 'Acceptable (Standard SBA)';
            dispDscrBadge.style.background = '#e0f2fe';
            dispDscrBadge.style.color = '#0369a1';
        } else if (dscr >= 1.0) {
            dispDscrBadge.textContent = 'Marginal (High Risk)';
            dispDscrBadge.style.background = '#fef3c7';
            dispDscrBadge.style.color = '#b45309';
        } else {
            dispDscrBadge.textContent = 'Deficit (Declined)';
            dispDscrBadge.style.background = '#fee2e2';
            dispDscrBadge.style.color = '#b91c1c';
        }

        // APR Approximation (Newton-Raphson IRR for fee amortization)
        const netDisbursed = principal - upfrontFees;
        let guessRate = monthlyRate;
        for (let iter = 0; iter < 20; iter++) {
            let f = 0;
            let df = 0;
            for (let m = 1; m <= totalMonths; m++) {
                const disc = Math.pow(1 + guessRate, -m);
                f += monthlyPayment * disc;
                df -= m * monthlyPayment * Math.pow(1 + guessRate, -m - 1);
            }
            f -= netDisbursed;
            const diff = f / df;
            guessRate -= diff;
            if (Math.abs(diff) < 0.000001) break;
        }
        const effectiveApr = guessRate * 12 * 100;

        // Populate summary
        resMonthlyPayment.textContent = fmt(monthlyPayment);
        resSubText.textContent = `Annual debt service is ${fmt(annualDebtService)} across ${totalMonths} monthly installments.`;

        metricTotalInterest.textContent = fmt(totalInterest);
        metricUpfrontFees.textContent = fmt(upfrontFees);
        metricAprVal.textContent = effectiveApr.toFixed(2) + '%';
        metricTotalCost.textContent = fmt(totalLoanCost);

        // Amortization Schedule Table (Aggregated by Year)
        bizLoanTableBody.innerHTML = '';
        let balance = principal;
        let sumPrincipalYear = 0;
        let sumInterestYear = 0;

        for (let y = 1; y <= years; y++) {
            const startBalYear = balance;
            sumPrincipalYear = 0;
            sumInterestYear = 0;

            for (let m = 1; m <= 12; m++) {
                const interestMonth = balance * monthlyRate;
                const principalMonth = monthlyPayment - interestMonth;
                sumInterestYear += interestMonth;
                sumPrincipalYear += principalMonth;
                balance -= principalMonth;
                if (balance < 0) balance = 0;
            }

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>Year ${y}</td>
                <td>${fmt(startBalYear)}</td>
                <td style="font-weight: 700;">${fmt(sumPrincipalYear + sumInterestYear)}</td>
                <td style="color: #4f46e5; font-weight: 700;">${fmt(sumPrincipalYear)}</td>
                <td style="color: #ea580c;">${fmt(sumInterestYear)}</td>
                <td style="font-weight: 700;">${fmt(balance)}</td>
            `;
            bizLoanTableBody.appendChild(tr);
        }

        tfootTotalPaid.textContent = fmt(totalPayments);
        tfootTotalPrincipal.textContent = fmt(principal);
        tfootTotalInterest.textContent = fmt(totalInterest);
    }

    const allInputs = [loanAmount, interestRate, loanTermYears, originationFeePct, annualNetOperatingIncome];
    allInputs.forEach(el => {
        el.addEventListener('input', calculateBizLoan);
        el.addEventListener('change', calculateBizLoan);
    });

    btnResetBizLoan.addEventListener('click', function() {
        loanAmount.value = 250000;
        interestRate.value = 11.5;
        loanTermYears.value = 10;
        originationFeePct.value = 3.0;
        annualNetOperatingIncome.value = 65000;
        calculateBizLoan();
    });

    calculateBizLoan();
});
</script>
@endsection