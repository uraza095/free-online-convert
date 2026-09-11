@extends('layouts.app', ['title' => 'Debt-to-Income (DTI) Ratio Calculator - Front-End, Back-End & Mortgage Approval', 'platforms' => $platforms])

@section('content')
<style>
    .dtiCalcWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .dtiCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .dtiCalcBadge {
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
    .dtiCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .dtiCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 720px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .dtiCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Currency selector pill bar */
    .dtiCurrBar {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .dtiCurrPill {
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
    .dtiCurrPill.active {
        background: #059669;
        color: #ffffff;
        border-color: #059669;
    }

    /* Grid Layout */
    .dtiGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .dtiCol {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
    }
    .dtiColTitle {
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

    .dtiField {
        margin-bottom: 14px;
    }
    .dtiField:last-child {
        margin-bottom: 0;
    }
    .dtiLabel {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 5px;
    }
    .dtiSubLabel {
        font-size: 11px;
        color: #64748b;
        margin-top: 2px;
    }
    .dtiInputWrap {
        position: relative;
        display: flex;
        align-items: center;
    }
    .dtiInputPrefix {
        position: absolute;
        left: 14px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }
    .dtiInput {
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
    .dtiInput:focus {
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }

    /* Results Showcase */
    .dtiResultBox {
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 24px;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        transition: all 0.2s ease;
    }
    .dtiResultHeader {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
        flex-wrap: wrap;
        gap: 10px;
    }
    .dtiResultTag {
        font-size: 12.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 6px 14px;
        border-radius: 99px;
        background: #d1fae5;
        color: #065f46;
    }
    .dtiResultBigVal {
        font-size: 42px;
        font-weight: 900;
        color: #0f172a;
        line-height: 1.1;
    }
    .dtiResultSubText {
        font-size: 14px;
        color: #047857;
        margin-top: 4px;
        font-weight: 500;
    }

    /* Ratio Comparison Cards */
    .dtiMetricsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .dtiMetricCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .dtiMetricLabel {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-bottom: 6px;
    }
    .dtiMetricVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
    }

    /* DTI Gauge Visual Meter */
    .dtiMeterWrap {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .dtiMeterTrack {
        height: 16px;
        background: linear-gradient(to right, #10b981 0%, #10b981 36%, #3b82f6 36%, #3b82f6 43%, #f59e0b 43%, #f59e0b 50%, #ef4444 50%, #ef4444 100%);
        border-radius: 99px;
        position: relative;
        margin: 20px 0 10px 0;
    }
    .dtiMeterMarker {
        position: absolute;
        top: -6px;
        width: 6px;
        height: 28px;
        background: #0f172a;
        border-radius: 99px;
        transform: translateX(-50%);
        transition: left 0.3s ease;
        box-shadow: 0 2px 6px rgba(0,0,0,0.3);
    }
    .dtiMeterLabels {
        display: flex;
        justify-content: space-between;
        font-size: 11.5px;
        color: #64748b;
        font-weight: 700;
    }

    /* Breakdown Table */
    .dtiTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #ffffff;
        margin-bottom: 24px;
    }
    .dtiTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        min-width: 580px;
    }
    .dtiTable th, .dtiTable td {
        padding: 11px 14px;
        border-bottom: 1px solid #f1f5f9;
    }
    .dtiTable th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        text-align: right;
    }
    .dtiTable th:first-child, .dtiTable td:first-child {
        text-align: left;
    }
    .dtiTable td {
        text-align: right;
        font-variant-numeric: tabular-nums;
        color: #1e293b;
    }
    .dtiTable tr:hover {
        background: #f8fafc;
    }

    .dtiActionBtns {
        display: flex;
        gap: 12px;
        justify-content: center;
        margin-top: 20px;
    }
    .dtiBtn {
        padding: 10px 22px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        border: none;
        transition: all 0.15s ease;
    }
    .dtiBtnReset {
        background: #e2e8f0;
        color: #334155;
    }
    .dtiBtnReset:hover {
        background: #cbd5e1;
    }

    /* Content & Editorial */
    .dtiContentCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 32px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
        color: #334155;
        line-height: 1.7;
    }
    .dtiContentCard h2 {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        margin: 28px 0 12px 0;
    }
    .dtiContentCard h2:first-child {
        margin-top: 0;
    }
    .dtiContentCard h3 {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin: 20px 0 8px 0;
    }
    .dtiContentCard p {
        margin-bottom: 16px;
        color: #475569;
    }
    .dtiContentCard ul, .dtiContentCard ol {
        margin-bottom: 16px;
        padding-left: 20px;
    }
    .dtiContentCard li {
        margin-bottom: 8px;
    }

    /* FAQ */
    .dtiFaqItem {
        border-bottom: 1px solid #e2e8f0;
        padding: 16px 0;
    }
    .dtiFaqItem:last-child {
        border-bottom: none;
    }
    .dtiFaqQ {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .dtiFaqA {
        margin-top: 10px;
        color: #475569;
        font-size: 14.5px;
        line-height: 1.6;
    }
</style>

<div class="container py-4">
    <div class="dtiCalcWrap">
        <!-- Header -->
        <div class="dtiCalcHeader">
            <span class="dtiCalcBadge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                Mortgage Underwriting & Lending Health
            </span>
            <h1 class="dtiCalcTitle">Debt-to-Income (DTI) Ratio Calculator</h1>
            <p class="dtiCalcSub">
                Calculate your Front-End Housing Ratio and Back-End Total Debt Ratio to evaluate mortgage qualification guidelines across Conventional, FHA, VA, and Jumbo loan programs.
            </p>
        </div>

        <!-- Currency Selector -->
        <div class="dtiCurrBar">
            <span style="font-size: 13px; font-weight: 700; color: #64748b;">Currency:</span>
            <button type="button" class="dtiCurrPill active" data-symbol="$" data-code="USD">$ USD</button>
            <button type="button" class="dtiCurrPill" data-symbol="€" data-code="EUR">€ EUR</button>
            <button type="button" class="dtiCurrPill" data-symbol="£" data-code="GBP">£ GBP</button>
            <button type="button" class="dtiCurrPill" data-symbol="₹" data-code="INR">₹ INR</button>
            <button type="button" class="dtiCurrPill" data-symbol="C$" data-code="CAD">C$ CAD</button>
            <button type="button" class="dtiCurrPill" data-symbol="A$" data-code="AUD">A$ AUD</button>
        </div>

        <!-- Main Card -->
        <div class="dtiCalcCard">
            <div class="dtiGrid">
                <!-- Col 1: Monthly Income & Housing (Front-End) -->
                <div class="dtiCol">
                    <div class="dtiColTitle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 18V6"/></svg>
                        Gross Income &amp; Housing Costs
                    </div>

                    <div class="dtiField">
                        <label class="dtiLabel" for="grossMonthlyIncome">Gross Monthly Pre-Tax Income</label>
                        <div class="dtiInputWrap">
                            <span class="dtiInputPrefix">$</span>
                            <input type="number" id="grossMonthlyIncome" class="dtiInput" value="8500" min="500" step="100">
                        </div>
                        <div class="dtiSubLabel">Total household salary, wages, bonuses &amp; freelance income before taxes</div>
                    </div>

                    <div class="dtiField">
                        <label class="dtiLabel" for="mortgagePayment">Mortgage Principal &amp; Interest (or Rent)</label>
                        <div class="dtiInputWrap">
                            <span class="dtiInputPrefix">$</span>
                            <input type="number" id="mortgagePayment" class="dtiInput" value="1800" min="0" step="50">
                        </div>
                        <div class="dtiSubLabel">Proposed monthly home loan principal and interest</div>
                    </div>

                    <div class="dtiField">
                        <label class="dtiLabel" for="propertyTaxes">Monthly Property Taxes</label>
                        <div class="dtiInputWrap">
                            <span class="dtiInputPrefix">$</span>
                            <input type="number" id="propertyTaxes" class="dtiInput" value="350" min="0" step="25">
                        </div>
                    </div>

                    <div class="dtiField">
                        <label class="dtiLabel" for="homeInsurance">Homeowners Insurance &amp; HOA Dues</label>
                        <div class="dtiInputWrap">
                            <span class="dtiInputPrefix">$</span>
                            <input type="number" id="homeInsurance" class="dtiInput" value="150" min="0" step="10">
                        </div>
                        <div class="dtiSubLabel">Hazard insurance, flood insurance, PMI &amp; HOA dues (PITI)</div>
                    </div>
                </div>

                <!-- Col 2: Consumer Recurring Monthly Debts (Back-End) -->
                <div class="dtiCol">
                    <div class="dtiColTitle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                        Recurring Monthly Debt Payments
                    </div>

                    <div class="dtiField">
                        <label class="dtiLabel" for="autoLoans">Auto Loan / Lease Payments</label>
                        <div class="dtiInputWrap">
                            <span class="dtiInputPrefix">$</span>
                            <input type="number" id="autoLoans" class="dtiInput" value="450" min="0" step="25">
                        </div>
                        <div class="dtiSubLabel">Total monthly vehicle installment obligations</div>
                    </div>

                    <div class="dtiField">
                        <label class="dtiLabel" for="studentLoans">Student Loan Minimum Payments</label>
                        <div class="dtiInputWrap">
                            <span class="dtiInputPrefix">$</span>
                            <input type="number" id="studentLoans" class="dtiInput" value="250" min="0" step="25">
                        </div>
                    </div>

                    <div class="dtiField">
                        <label class="dtiLabel" for="creditCards">Credit Cards (Minimum Monthly Due)</label>
                        <div class="dtiInputWrap">
                            <span class="dtiInputPrefix">$</span>
                            <input type="number" id="creditCards" class="dtiInput" value="150" min="0" step="10">
                        </div>
                        <div class="dtiSubLabel">Required minimum monthly payments, not statement balances</div>
                    </div>

                    <div class="dtiField">
                        <label class="dtiLabel" for="otherLoans">Personal Loans, Child Support &amp; Other</label>
                        <div class="dtiInputWrap">
                            <span class="dtiInputPrefix">$</span>
                            <input type="number" id="otherLoans" class="dtiInput" value="0" min="0" step="25">
                        </div>
                        <div class="dtiSubLabel">Alimony, personal installment notes, or co-signed debt</div>
                    </div>
                </div>
            </div>

            <!-- Results Showcase -->
            <div class="dtiResultBox">
                <div class="dtiResultHeader">
                    <span class="dtiResultTag" id="resTag">Back-End DTI Ratio</span>
                    <span style="font-size: 13px; font-weight: 600; color: #047857;" id="resLenderStatus">Conventional Loan Approved</span>
                </div>
                <div class="dtiResultBigVal" id="resBackEndDti">37.06%</div>
                <div class="dtiResultSubText" id="resSubText">Total monthly debt obligations consume $3,150.00 of your $8,500.00 gross income.</div>
            </div>

            <!-- Visual DTI Range Meter -->
            <div class="dtiMeterWrap">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-size: 13px; font-weight: 700; color: #1e293b;">DTI Risk Meter</span>
                    <span style="font-size: 13px; font-weight: 800; color: #059669;" id="dispMeterScore">37.1% (Good Health)</span>
                </div>
                <div class="dtiMeterTrack">
                    <div class="dtiMeterMarker" id="meterMarker" style="left: 37.1%;"></div>
                </div>
                <div class="dtiMeterLabels">
                    <span style="color: #10b981;">Ideal (&lt; 36%)</span>
                    <span style="color: #3b82f6;">Conventional (36% - 43%)</span>
                    <span style="color: #f59e0b;">FHA / VA Max (43% - 50%)</span>
                    <span style="color: #ef4444;">High Risk (&gt; 50%)</span>
                </div>
            </div>

            <!-- Summary Metric Cards -->
            <div class="dtiMetricsGrid">
                <div class="dtiMetricCard">
                    <div class="dtiMetricLabel">Front-End Housing Ratio</div>
                    <div class="dtiMetricVal" id="metricFrontEnd" style="color: #059669;">27.06%</div>
                </div>
                <div class="dtiMetricCard">
                    <div class="dtiMetricLabel">Total Monthly Housing (PITI)</div>
                    <div class="dtiMetricVal" id="metricTotalHousing">$2,300.00</div>
                </div>
                <div class="dtiMetricCard">
                    <div class="dtiMetricLabel">Consumer Recurring Debt</div>
                    <div class="dtiMetricVal" id="metricConsumerDebt" style="color: #2563eb;">$850.00</div>
                </div>
                <div class="dtiMetricCard">
                    <div class="dtiMetricLabel">Remaining Unencumbered Cash</div>
                    <div class="dtiMetricVal" id="metricRemainingCash" style="color: #0f172a;">$5,350.00</div>
                </div>
            </div>

            <!-- Financial Breakdown Table -->
            <div class="dtiColTitle" style="margin-top: 10px; margin-bottom: 12px; border-bottom: none;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                Complete Monthly Cash Flow &amp; Underwriting Analysis
            </div>
            <div class="dtiTableWrap">
                <table class="dtiTable">
                    <thead>
                        <tr>
                            <th>Cash Flow Category</th>
                            <th>Monthly Expense</th>
                            <th>Annualized Amount</th>
                            <th>% of Gross Income</th>
                        </tr>
                    </thead>
                    <tbody id="dtiTableBody">
                        <!-- Populated by JS -->
                    </tbody>
                </table>
            </div>

            <div class="dtiActionBtns">
                <button type="button" class="dtiBtn dtiBtnReset" id="btnResetDti">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 4px;"><path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M8 16H3v5"/></svg>
                    Reset Defaults
                </button>
            </div>
        </div>

        <!-- Comprehensive Editorial & Educational Guide -->
        <div class="dtiContentCard">
            <h2>Understanding Debt-to-Income (DTI) Ratios: Mortgage Underwriting Guide</h2>
            <p>
                Your <strong>Debt-to-Income (DTI) ratio</strong> is the primary numerical benchmark mortgage lenders, underwriters, and auto financing institutions examine to determine how much money you can safely borrow without risking default. It compares your total fixed monthly debt commitments against your gross monthly earnings before taxes.
            </p>

            <h2>Front-End Ratio vs. Back-End Ratio Explained</h2>

            <h3>1. Front-End Ratio (Housing Ratio)</h3>
            <p>
                The <strong>Front-End Ratio</strong> calculates the percentage of your monthly income strictly dedicated to housing expenses. Underwriters refer to this bundle as <strong>PITI</strong> (Principal, Interest, Property Taxes, and Homeowners/Hazard Insurance + HOA Dues):
            </p>
            <div style="background: #f8fafc; padding: 14px 18px; border-left: 4px solid #059669; border-radius: 8px; margin-bottom: 16px; font-family: monospace; font-size: 14px;">
                Front-End DTI (%) = [ Total Monthly Housing Expenses (PITI) ÷ Gross Monthly Income ] × 100%
            </div>
            <p>
                The traditional mortgage rule of thumb recommends keeping your front-end housing ratio at or below <strong>28%</strong>.
            </p>

            <h3>2. Back-End Ratio (Total Debt Ratio)</h3>
            <p>
                The <strong>Back-End Ratio</strong> is the most critical metric for loan approval. It accounts for <em>all</em> recurring monthly debt commitments combined: housing (PITI) plus auto loans, student loans, minimum credit card payments, personal loans, child support, and alimony:
            </p>
            <div style="background: #f8fafc; padding: 14px 18px; border-left: 4px solid #2563eb; border-radius: 8px; margin-bottom: 16px; font-family: monospace; font-size: 14px;">
                Back-End DTI (%) = [ (Housing PITI + All Monthly Debt Payments) ÷ Gross Monthly Income ] × 100%
            </div>

            <h2>Lending Program Benchmarks: The "28/36 Rule" and Beyond</h2>
            <div style="overflow-x: auto; margin: 20px 0;">
                <table class="dtiTable" style="border: 1px solid #e2e8f0; border-radius: 10px;">
                    <thead>
                        <tr>
                            <th>Loan Type</th>
                            <th>Front-End Max</th>
                            <th>Back-End Max</th>
                            <th>Underwriting Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Conventional (Fannie Mae / Freddie Mac)</strong></td>
                            <td>28%</td>
                            <td>36% to 43%</td>
                            <td>Can stretch up to 45%–50% with strong credit score (740+) and cash reserves.</td>
                        </tr>
                        <tr>
                            <td><strong>FHA Loan (Federal Housing Administration)</strong></td>
                            <td>31%</td>
                            <td>43% to 50%</td>
                            <td>Lenient on lower credit scores; permits up to 50% with automated Desktop Underwriter (DU) compensating factors.</td>
                        </tr>
                        <tr>
                            <td><strong>VA Loan (Veterans Affairs)</strong></td>
                            <td>No strict limit</td>
                            <td>41% standard</td>
                            <td>No statutory maximum; prioritizes minimum monthly "Residual Income" formulas.</td>
                        </tr>
                        <tr>
                            <td><strong>USDA Rural Housing</strong></td>
                            <td>29%</td>
                            <td>41%</td>
                            <td>Zero-down rural home loans with strict income ceilings.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <h2>What is Excluded from DTI Calculations?</h2>
            <p>
                Many everyday household expenditures are <strong>not</strong> counted as debt in DTI underwriting because they are not legally binding credit contracts:
            </p>
            <ul>
                <li>Groceries, dining out, and household supplies</li>
                <li>Utility bills (electricity, water, gas, internet, mobile phone plans)</li>
                <li>Health insurance premiums, gym memberships, and streaming subscriptions</li>
                <li>Income taxes and 401(k) retirement contributions (these are accounted for via pre-tax income evaluation)</li>
            </ul>

            <h2>Frequently Asked Questions (FAQ)</h2>
            <div class="dtiFaqItem">
                <div class="dtiFaqQ">How can I quickly lower my DTI ratio before applying for a mortgage?</div>
                <div class="dtiFaqA">
                    The fastest strategy to drop your DTI is paying off small revolving credit card balances and eliminating installment loans that have fewer than 10 monthly payments remaining (many lenders allow omitting auto loans with under 10 months left). Increasing verified co-borrower income also immediately dilutes the percentage.
                </div>
            </div>

            <div class="dtiFaqItem">
                <div class="dtiFaqQ">Why does DTI use gross income instead of net take-home pay?</div>
                <div class="dtiFaqA">
                    Lenders use gross income to standardize calculations nationwide across varying state and local tax brackets, varying 401(k) deductions, and differing health benefit structures. The lower maximum thresholds (like 36% to 43%) intentionally leave room for taxes and general living costs.
                </div>
            </div>

            <div class="dtiFaqItem">
                <div class="dtiFaqQ">Can student loans in deferment or on an Income-Driven Repayment (IDR) plan hurt my DTI?</div>
                <div class="dtiFaqA">
                    Yes. Under Fannie Mae guidelines, if your student loans are deferred or report a $0 payment under an IDR plan, lenders must either obtain official documentation verifying the $0 IDR payment, or calculate a hypothetical debt payment equal to 0.5% to 1.0% of the total outstanding student loan balance each month.
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let currSymbol = '$';

    // Elements
    const grossMonthlyIncome = document.getElementById('grossMonthlyIncome');
    const mortgagePayment = document.getElementById('mortgagePayment');
    const propertyTaxes = document.getElementById('propertyTaxes');
    const homeInsurance = document.getElementById('homeInsurance');

    const autoLoans = document.getElementById('autoLoans');
    const studentLoans = document.getElementById('studentLoans');
    const creditCards = document.getElementById('creditCards');
    const otherLoans = document.getElementById('otherLoans');

    const resBackEndDti = document.getElementById('resBackEndDti');
    const resSubText = document.getElementById('resSubText');
    const resLenderStatus = document.getElementById('resLenderStatus');

    const meterMarker = document.getElementById('meterMarker');
    const dispMeterScore = document.getElementById('dispMeterScore');

    const metricFrontEnd = document.getElementById('metricFrontEnd');
    const metricTotalHousing = document.getElementById('metricTotalHousing');
    const metricConsumerDebt = document.getElementById('metricConsumerDebt');
    const metricRemainingCash = document.getElementById('metricRemainingCash');

    const dtiTableBody = document.getElementById('dtiTableBody');
    const btnResetDti = document.getElementById('btnResetDti');

    // Currency Switcher
    const currPills = document.querySelectorAll('.dtiCurrPill');
    currPills.forEach(pill => {
        pill.addEventListener('click', function() {
            currPills.forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            currSymbol = this.getAttribute('data-symbol') || '$';
            document.querySelectorAll('.dtiInputPrefix').forEach(p => p.textContent = currSymbol);
            calculateDTI();
        });
    });

    function fmt(val) {
        return currSymbol + parseFloat(val || 0).toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function calculateDTI() {
        const income = Math.max(100, parseFloat(grossMonthlyIncome.value) || 0);

        const mort = Math.max(0, parseFloat(mortgagePayment.value) || 0);
        const propTax = Math.max(0, parseFloat(propertyTaxes.value) || 0);
        const ins = Math.max(0, parseFloat(homeInsurance.value) || 0);
        const totalHousing = mort + propTax + ins;

        const auto = Math.max(0, parseFloat(autoLoans.value) || 0);
        const student = Math.max(0, parseFloat(studentLoans.value) || 0);
        const cc = Math.max(0, parseFloat(creditCards.value) || 0);
        const other = Math.max(0, parseFloat(otherLoans.value) || 0);
        const totalConsumer = auto + student + cc + other;

        const totalDebt = totalHousing + totalConsumer;
        const remainingCash = Math.max(0, income - totalDebt);

        const frontEndRatio = (totalHousing / income) * 100;
        const backEndRatio = (totalDebt / income) * 100;

        // Populate summary
        resBackEndDti.textContent = backEndRatio.toFixed(2) + '%';
        resSubText.textContent = `Total monthly debt obligations consume ${fmt(totalDebt)} of your ${fmt(income)} gross monthly earnings.`;

        metricFrontEnd.textContent = frontEndRatio.toFixed(2) + '%';
        metricTotalHousing.textContent = fmt(totalHousing);
        metricConsumerDebt.textContent = fmt(totalConsumer);
        metricRemainingCash.textContent = fmt(remainingCash);

        // Underwriting Status Badge & Meter
        const meterPct = Math.min(100, Math.max(0, backEndRatio));
        meterMarker.style.left = meterPct + '%';

        if (backEndRatio <= 35.99) {
            resLenderStatus.textContent = 'Excellent (Prime Mortgage Qualified)';
            resLenderStatus.style.color = '#047857';
            dispMeterScore.textContent = `${backEndRatio.toFixed(1)}% (Excellent - Ideal Range)`;
            dispMeterScore.style.color = '#10b981';
        } else if (backEndRatio <= 43.0) {
            resLenderStatus.textContent = 'Good (Conventional Approved)';
            resLenderStatus.style.color = '#0284c7';
            dispMeterScore.textContent = `${backEndRatio.toFixed(1)}% (Standard Conventional Approval)`;
            dispMeterScore.style.color = '#3b82f6';
        } else if (backEndRatio <= 50.0) {
            resLenderStatus.textContent = 'Acceptable (FHA / VA Max Limit)';
            resLenderStatus.style.color = '#d97706';
            dispMeterScore.textContent = `${backEndRatio.toFixed(1)}% (Requires Compensating Factors / FHA)`;
            dispMeterScore.style.color = '#f59e0b';
        } else {
            resLenderStatus.textContent = 'High Risk (Exceeds Lending Limits)';
            resLenderStatus.style.color = '#dc2626';
            dispMeterScore.textContent = `${backEndRatio.toFixed(1)}% (Debt Burden Too High for Approval)`;
            dispMeterScore.style.color = '#ef4444';
        }

        // Detailed Table Breakdown
        dtiTableBody.innerHTML = `
            <tr style="font-weight: 700;">
                <td><strong>Gross Monthly Pre-Tax Earnings</strong></td>
                <td>${fmt(income)}</td>
                <td>${fmt(income * 12)}</td>
                <td>100.00%</td>
            </tr>
            <tr>
                <td>Housing: Mortgage Principal & Interest</td>
                <td>${fmt(mort)}</td>
                <td>${fmt(mort * 12)}</td>
                <td>${((mort / income) * 100).toFixed(2)}%</td>
            </tr>
            <tr>
                <td>Housing: Property Taxes</td>
                <td>${fmt(propTax)}</td>
                <td>${fmt(propTax * 12)}</td>
                <td>${((propTax / income) * 100).toFixed(2)}%</td>
            </tr>
            <tr>
                <td>Housing: Hazard Insurance & HOA Dues</td>
                <td>${fmt(ins)}</td>
                <td>${fmt(ins * 12)}</td>
                <td>${((ins / income) * 100).toFixed(2)}%</td>
            </tr>
            <tr style="background: #f8fafc; font-weight: 700;">
                <td style="color: #059669;">Total Housing Expenses (Front-End DTI)</td>
                <td style="color: #059669;">${fmt(totalHousing)}</td>
                <td style="color: #059669;">${fmt(totalHousing * 12)}</td>
                <td style="color: #059669;">${frontEndRatio.toFixed(2)}%</td>
            </tr>
            <tr>
                <td>Consumer Debt: Auto Loans / Leases</td>
                <td>${fmt(auto)}</td>
                <td>${fmt(auto * 12)}</td>
                <td>${((auto / income) * 100).toFixed(2)}%</td>
            </tr>
            <tr>
                <td>Consumer Debt: Student Loans</td>
                <td>${fmt(student)}</td>
                <td>${fmt(student * 12)}</td>
                <td>${((student / income) * 100).toFixed(2)}%</td>
            </tr>
            <tr>
                <td>Consumer Debt: Credit Card Minimums</td>
                <td>${fmt(cc)}</td>
                <td>${fmt(cc * 12)}</td>
                <td>${((cc / income) * 100).toFixed(2)}%</td>
            </tr>
            <tr>
                <td>Consumer Debt: Other Installments / Alimony</td>
                <td>${fmt(other)}</td>
                <td>${fmt(other * 12)}</td>
                <td>${((other / income) * 100).toFixed(2)}%</td>
            </tr>
            <tr style="background: #ecfdf5; font-weight: 800;">
                <td style="color: #059669;">Total Monthly Debt Obligations (Back-End DTI)</td>
                <td style="color: #059669;">${fmt(totalDebt)}</td>
                <td style="color: #059669;">${fmt(totalDebt * 12)}</td>
                <td style="color: #059669;">${backEndRatio.toFixed(2)}%</td>
            </tr>
            <tr style="font-weight: 700;">
                <td>Unencumbered Discretionary Income</td>
                <td>${fmt(remainingCash)}</td>
                <td>${fmt(remainingCash * 12)}</td>
                <td>${((remainingCash / income) * 100).toFixed(2)}%</td>
            </tr>
        `;
    }

    const allInputs = [grossMonthlyIncome, mortgagePayment, propertyTaxes, homeInsurance, autoLoans, studentLoans, creditCards, otherLoans];
    allInputs.forEach(el => {
        el.addEventListener('input', calculateDTI);
        el.addEventListener('change', calculateDTI);
    });

    btnResetDti.addEventListener('click', function() {
        grossMonthlyIncome.value = 8500;
        mortgagePayment.value = 1800;
        propertyTaxes.value = 350;
        homeInsurance.value = 150;
        autoLoans.value = 450;
        studentLoans.value = 250;
        creditCards.value = 150;
        otherLoans.value = 0;
        calculateDTI();
    });

    calculateDTI();
});
</script>
@endsection