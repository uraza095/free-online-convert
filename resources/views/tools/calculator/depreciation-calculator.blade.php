@extends('layouts.app', ['title' => 'Depreciation Calculator - Straight Line, Declining Balance & SYD Schedules', 'platforms' => $platforms])

@section('content')
<style>
    .depCalcWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .depCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .depCalcBadge {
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
    .depCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .depCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 720px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .depCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Currency selector pill bar */
    .depCurrBar {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .depCurrPill {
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
    .depCurrPill.active {
        background: #059669;
        color: #ffffff;
        border-color: #059669;
    }

    /* Method Selector Tabs */
    .depTabContainer {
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
    .depTabBtn {
        flex: 1 1 auto;
        padding: 10px 16px;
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
    .depTabBtn.active {
        background: #ffffff;
        color: #059669;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.12);
    }

    /* Form Grid */
    .depGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .depCol {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
    }
    .depColTitle {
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

    .depField {
        margin-bottom: 16px;
    }
    .depField:last-child {
        margin-bottom: 0;
    }
    .depLabel {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 6px;
    }
    .depSubLabel {
        font-size: 11px;
        color: #64748b;
        margin-top: 3px;
    }
    .depInputWrap {
        position: relative;
        display: flex;
        align-items: center;
    }
    .depInputPrefix {
        position: absolute;
        left: 14px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }
    .depInputSuffix {
        position: absolute;
        right: 14px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }
    .depInput {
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
    .depInput.noPrefix {
        padding-left: 14px;
    }
    .depInput.hasSuffix {
        padding-right: 48px;
    }
    .depInput:focus {
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.15);
    }
    .depSelect {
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

    /* Result Showcase */
    .depResultBox {
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 24px;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        transition: all 0.2s ease;
    }
    .depResultHeader {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
        flex-wrap: wrap;
        gap: 10px;
    }
    .depResultTag {
        font-size: 12.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 6px 14px;
        border-radius: 99px;
        background: #d1fae5;
        color: #065f46;
    }
    .depResultBigVal {
        font-size: 38px;
        font-weight: 900;
        color: #0f172a;
        line-height: 1.1;
    }
    .depResultSubText {
        font-size: 14px;
        color: #047857;
        margin-top: 4px;
        font-weight: 500;
    }

    /* Summary Metrics Grid */
    .depMetricsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .depMetricCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .depMetricLabel {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-bottom: 6px;
    }
    .depMetricVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
    }

    /* Schedule Table */
    .depTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #ffffff;
        margin-bottom: 24px;
    }
    .depTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        min-width: 620px;
    }
    .depTable th, .depTable td {
        padding: 11px 14px;
        border-bottom: 1px solid #f1f5f9;
    }
    .depTable th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        text-align: right;
    }
    .depTable th:first-child, .depTable td:first-child {
        text-align: left;
    }
    .depTable td {
        text-align: right;
        font-variant-numeric: tabular-nums;
        color: #1e293b;
    }
    .depTable tr:hover {
        background: #f8fafc;
    }
    .depTable tfoot td {
        font-weight: 800;
        background: #f8fafc;
        border-top: 2px solid #cbd5e1;
        border-bottom: none;
    }

    .depActionBtns {
        display: flex;
        gap: 12px;
        justify-content: center;
        margin-top: 20px;
    }
    .depBtn {
        padding: 10px 22px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        border: none;
        transition: all 0.15s ease;
    }
    .depBtnReset {
        background: #e2e8f0;
        color: #334155;
    }
    .depBtnReset:hover {
        background: #cbd5e1;
    }

    /* Content & Guide sections */
    .depContentCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 32px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
        color: #334155;
        line-height: 1.7;
    }
    .depContentCard h2 {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        margin: 28px 0 12px 0;
    }
    .depContentCard h2:first-child {
        margin-top: 0;
    }
    .depContentCard h3 {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin: 20px 0 8px 0;
    }
    .depContentCard p {
        margin-bottom: 16px;
        color: #475569;
    }
    .depContentCard ul, .depContentCard ol {
        margin-bottom: 16px;
        padding-left: 20px;
    }
    .depContentCard li {
        margin-bottom: 8px;
    }

    /* FAQ accordion */
    .depFaqItem {
        border-bottom: 1px solid #e2e8f0;
        padding: 16px 0;
    }
    .depFaqItem:last-child {
        border-bottom: none;
    }
    .depFaqQ {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .depFaqA {
        margin-top: 10px;
        color: #475569;
        font-size: 14.5px;
        line-height: 1.6;
    }
</style>

<div class="container py-4">
    <div class="depCalcWrap">
        <!-- Header -->
        <div class="depCalcHeader">
            <span class="depCalcBadge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                Asset Amortization & Depreciation
            </span>
            <h1 class="depCalcTitle">Depreciation Calculator</h1>
            <p class="depCalcSub">
                Calculate annual asset depreciation, book value, and cumulative tax deductions across Straight Line, Double Declining Balance (DB), Sum of the Years' Digits (SYD), and Units of Production methods.
            </p>
        </div>

        <!-- Currency Selector -->
        <div class="depCurrBar">
            <span style="font-size: 13px; font-weight: 700; color: #64748b;">Currency:</span>
            <button type="button" class="depCurrPill active" data-symbol="$" data-code="USD">$ USD</button>
            <button type="button" class="depCurrPill" data-symbol="€" data-code="EUR">€ EUR</button>
            <button type="button" class="depCurrPill" data-symbol="£" data-code="GBP">£ GBP</button>
            <button type="button" class="depCurrPill" data-symbol="₹" data-code="INR">₹ INR</button>
            <button type="button" class="depCurrPill" data-symbol="C$" data-code="CAD">C$ CAD</button>
            <button type="button" class="depCurrPill" data-symbol="A$" data-code="AUD">A$ AUD</button>
        </div>

        <!-- Main Card -->
        <div class="depCalcCard">
            <!-- Method Tabs -->
            <div class="depTabContainer">
                <button type="button" class="depTabBtn active" data-method="straight-line">Straight Line (SL)</button>
                <button type="button" class="depTabBtn" data-method="declining-balance">Double Declining (200% / 150%)</button>
                <button type="button" class="depTabBtn" data-method="sum-of-years">Sum of Years' Digits (SYD)</button>
                <button type="button" class="depTabBtn" data-method="units-of-production">Units of Production</button>
            </div>

            <div class="depGrid">
                <!-- Col 1: Asset Cost & Salvage Value -->
                <div class="depCol">
                    <div class="depColTitle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                        Asset Valuation Parameters
                    </div>

                    <div class="depField">
                        <label class="depLabel" for="assetCost">Asset Purchase Price / Initial Cost</label>
                        <div class="depInputWrap">
                            <span class="depInputPrefix">$</span>
                            <input type="number" id="assetCost" class="depInput" value="50000" min="100" step="500">
                        </div>
                        <div class="depSubLabel">Original purchase price including installation, freight, and setup fees</div>
                    </div>

                    <div class="depField">
                        <label class="depLabel" for="salvageValue">Salvage / Scrap / Residual Value</label>
                        <div class="depInputWrap">
                            <span class="depInputPrefix">$</span>
                            <input type="number" id="salvageValue" class="depInput" value="5000" min="0" step="500">
                        </div>
                        <div class="depSubLabel">Estimated resale or scrap value at the end of its useful lifespan</div>
                    </div>

                    <div class="depField" id="fieldConvention">
                        <label class="depLabel" for="firstYearMonths">First Year Usage Period (Months in Service)</label>
                        <select id="firstYearMonths" class="depSelect">
                            <option value="12" selected>Full Year (12 months - placed in service Jan 1)</option>
                            <option value="9">9 Months (placed in service April 1)</option>
                            <option value="6">Half Year (6 months - Mid-year convention)</option>
                            <option value="3">3 Months (placed in service Oct 1)</option>
                            <option value="1">1 Month (placed in service Dec 1)</option>
                        </select>
                        <div class="depSubLabel">Prorates first and final year depreciation based on service date</div>
                    </div>
                </div>

                <!-- Col 2: Lifespan & Method Specific Inputs -->
                <div class="depCol">
                    <div class="depColTitle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        Lifespan & Method Specifics
                    </div>

                    <div class="depField" id="fieldUsefulLife">
                        <label class="depLabel" for="usefulLife">Useful Asset Lifespan (Years)</label>
                        <div class="depInputWrap">
                            <input type="number" id="usefulLife" class="depInput noPrefix hasSuffix" value="5" min="1" max="50" step="1">
                            <span class="depInputSuffix">yrs</span>
                        </div>
                        <div class="depSubLabel">Standard: Tech/Computers (3-5 yrs), Vehicles (5 yrs), Machinery (7-10 yrs)</div>
                    </div>

                    <!-- Declining Balance Rate Multiplier (Shown for Declining Balance) -->
                    <div class="depField" id="fieldFactor" style="display: none;">
                        <label class="depLabel" for="decliningFactor">Depreciation Multiplier Factor</label>
                        <select id="decliningFactor" class="depSelect">
                            <option value="2.0" selected>200% - Double Declining Balance (DDB)</option>
                            <option value="1.5">150% - Declining Balance (150% DB)</option>
                            <option value="1.25">125% - Declining Balance</option>
                        </select>
                        <div class="depSubLabel">Accelerates expense in early operating years</div>
                    </div>

                    <!-- Units of production fields (Shown for Units method) -->
                    <div id="fieldsUnitsOfProd" style="display: none;">
                        <div class="depField">
                            <label class="depLabel" for="totalEstimatedUnits">Estimated Lifetime Production Units</label>
                            <div class="depInputWrap">
                                <input type="number" id="totalEstimatedUnits" class="depInput noPrefix hasSuffix" value="100000" min="100" step="1000">
                                <span class="depInputSuffix">units</span>
                            </div>
                            <div class="depSubLabel">Total lifetime miles, hours, copies, or parts produced</div>
                        </div>
                        <div class="depField">
                            <label class="depLabel" for="firstYearUnits">First Year Units Produced</label>
                            <div class="depInputWrap">
                                <input type="number" id="firstYearUnits" class="depInput noPrefix hasSuffix" value="25000" min="0" step="500">
                                <span class="depInputSuffix">units</span>
                            </div>
                            <div class="depSubLabel">Output generated during current accounting year</div>
                        </div>
                    </div>

                    <div class="depField">
                        <label class="depLabel">Depreciable Cost Basis</label>
                        <div style="font-size: 18px; font-weight: 800; color: #0f172a; padding: 10px 14px; background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 10px;" id="dispDepreciableBasis">
                            $45,000.00
                        </div>
                        <div class="depSubLabel">Asset Purchase Cost minus Scrap / Salvage Value</div>
                    </div>
                </div>
            </div>

            <!-- Results Showcase -->
            <div class="depResultBox">
                <div class="depResultHeader">
                    <span class="depResultTag" id="resTag">Straight Line Method</span>
                    <span style="font-size: 13px; font-weight: 600; color: #047857;">Annual Write-Off</span>
                </div>
                <div class="depResultBigVal" id="resFirstYearDep">$9,000.00</div>
                <div class="depResultSubText" id="resSubText">Year 1 depreciation expense deductible from business taxable income.</div>
            </div>

            <!-- Summary Metric Cards -->
            <div class="depMetricsGrid">
                <div class="depMetricCard">
                    <div class="depMetricLabel">Total Depreciable Base</div>
                    <div class="depMetricVal" id="metricDepreciableBase">$45,000.00</div>
                </div>
                <div class="depMetricCard">
                    <div class="depMetricLabel">Salvage / Terminal Value</div>
                    <div class="depMetricVal" id="metricSalvageVal">$5,000.00</div>
                </div>
                <div class="depMetricCard">
                    <div class="depMetricLabel">Annual Rate (%)</div>
                    <div class="depMetricVal" id="metricAnnualRate">20.00%</div>
                </div>
                <div class="depMetricCard">
                    <div class="depMetricLabel">Final Book Value</div>
                    <div class="depMetricVal" id="metricFinalBook">$5,000.00</div>
                </div>
            </div>

            <!-- Depreciation Schedule Table -->
            <div class="depColTitle" style="margin-top: 10px; margin-bottom: 12px; border-bottom: none;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                Complete Annual Depreciation Schedule
            </div>
            <div class="depTableWrap">
                <table class="depTable">
                    <thead>
                        <tr>
                            <th>Year</th>
                            <th>Beginning Book Value</th>
                            <th>Depreciation Expense</th>
                            <th>Accumulated Depreciation</th>
                            <th>Ending Book Value</th>
                        </tr>
                    </thead>
                    <tbody id="depTableBody">
                        <!-- Populated by JavaScript -->
                    </tbody>
                    <tfoot>
                        <tr>
                            <td>Total / Final</td>
                            <td>—</td>
                            <td id="tfootTotalExpense">$45,000.00</td>
                            <td id="tfootTotalAccum">$45,000.00</td>
                            <td id="tfootEndingBook">$5,000.00</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="depActionBtns">
                <button type="button" class="depBtn depBtnReset" id="btnResetDep">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 4px;"><path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M8 16H3v5"/></svg>
                    Reset Defaults
                </button>
            </div>
        </div>

        <!-- Comprehensive Editorial & Educational Guide -->
        <div class="depContentCard">
            <h2>Understanding Asset Depreciation: Guide for Businesses & Investors</h2>
            <p>
                Depreciation is an essential non-cash accounting convention used by businesses, property owners, and sole proprietors to allocate the purchase cost of tangible fixed assets across their estimated productive lifespans. Under the <strong>Matching Principle</strong> of Generally Accepted Accounting Principles (GAAP) and International Financial Reporting Standards (IFRS), matching an asset's cost against the revenues it generates over multiple years provides a true and fair picture of operating profitability.
            </p>

            <h2>Major Depreciation Methods Explained</h2>

            <h3>1. Straight Line Depreciation (SL)</h3>
            <p>
                The Straight Line method is the most widely adopted and straightforward accounting technique. It expenses an equal dollar portion of the asset's depreciable cost base each year:
            </p>
            <div style="background: #f8fafc; padding: 14px 18px; border-left: 4px solid #059669; border-radius: 8px; margin-bottom: 16px; font-family: monospace; font-size: 14px;">
                Annual Depreciation = (Cost - Salvage Value) ÷ Useful Life in Years
            </div>
            <p>
                Straight-line is standard for office furniture, commercial buildings, software systems, and assets whose utility does not degrade rapidly in early operational phases.
            </p>

            <h3>2. Double Declining Balance (DDB / 200% & 150%)</h3>
            <p>
                The Double Declining Balance method is an accelerated depreciation technique. Because technology, commercial trucks, heavy machinery, and automobiles experience maximum wear, mechanical stress, or technological obsolescence during their initial years, accelerated depreciation front-loads write-offs:
            </p>
            <div style="background: #f8fafc; padding: 14px 18px; border-left: 4px solid #3b82f6; border-radius: 8px; margin-bottom: 16px; font-family: monospace; font-size: 14px;">
                Depreciation Rate = (100% ÷ Useful Life in Years) × Factor (2.0 for DDB)<br>
                Annual Expense = Beginning Book Value × Depreciation Rate
            </div>
            <p>
                <em>Crucial rule:</em> The asset cannot be depreciated below its declared salvage value. If the calculated expense would push ending book value below the salvage threshold, the write-off is capped.
            </p>

            <h3>3. Sum of the Years' Digits (SYD)</h3>
            <p>
                Sum of the Years' Digits is another accelerated convention that provides a smoother depreciation glide-path than DDB. It calculates a fraction based on the sum of remaining useful years divided by the total sum of digits:
            </p>
            <div style="background: #f8fafc; padding: 14px 18px; border-left: 4px solid #8b5cf6; border-radius: 8px; margin-bottom: 16px; font-family: monospace; font-size: 14px;">
                Sum of Digits (S) = [N × (N + 1)] ÷ 2<br>
                Year T Fraction = (Remaining Lifespan) ÷ S<br>
                Annual Expense = Depreciable Base × Year T Fraction
            </div>

            <h3>4. Units of Production Method</h3>
            <p>
                Ideal for manufacturing equipment, commercial aircraft, delivery vans, and industrial tooling. Instead of measuring passing calendar time, depreciation is tied directly to physical utilization:
            </p>
            <div style="background: #f8fafc; padding: 14px 18px; border-left: 4px solid #f59e0b; border-radius: 8px; margin-bottom: 16px; font-family: monospace; font-size: 14px;">
                Depreciation per Unit = (Asset Cost - Salvage Value) ÷ Total Lifetime Estimated Units<br>
                Annual Expense = Units Produced in Year × Depreciation per Unit
            </div>

            <h2>Tax Implications & IRS Section 179 vs. MACRS</h2>
            <p>
                For United States tax reporting, businesses frequently utilize the <strong>Modified Accelerated Cost Recovery System (MACRS)</strong> or claim <strong>Section 179 expensing</strong> and bonus depreciation to write off 100% or an accelerated percentage of eligible equipment, computers, and commercial vehicles during the acquisition tax year. Straight-line and book depreciation are typically preserved for external GAAP financial statements and balance sheet audits.
            </p>

            <h2>Frequently Asked Questions (FAQ)</h2>
            <div class="depFaqItem">
                <div class="depFaqQ">What is the difference between book value and market value?</div>
                <div class="depFaqA">
                    <strong>Book Value</strong> (carrying value) is an asset's historical acquisition cost minus accumulated depreciation recorded on the company's balance sheet. <strong>Market Value</strong> is what an independent third party would actually pay for the equipment or property in the open market today.
                </div>
            </div>

            <div class="depFaqItem">
                <div class="depFaqQ">What happens when an asset's book value equals its salvage value?</div>
                <div class="depFaqA">
                    Once the asset's net book value reaches the salvage/scrap value, depreciation deductions permanently cease. The asset can remain in active business operation, but no further depreciation expense can be recognized.
                </div>
            </div>

            <div class="depFaqItem">
                <div class="depFaqQ">Can land be depreciated?</div>
                <div class="depFaqA">
                    No. Under both GAAP and IRS tax regulations, land has an indefinite lifespan and does not physically deteriorate, deplete, or become technologically obsolete. Therefore, land is never depreciated. Buildings and physical improvements built on the land, however, are depreciable over 27.5 years (residential rental) or 39 years (commercial).
                </div>
            </div>

            <div class="depFaqItem">
                <div class="depFaqQ">What is the mid-year (half-year) convention?</div>
                <div class="depFaqA">
                    The half-year convention treats all assets placed in service during a tax year as having been placed in service on the midpoint of that year (July 1 for a calendar tax year). Under this convention, an asset receives 6 months of depreciation in its first year, regardless of whether it was bought in February or November.
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let currSymbol = '$';
    let currentMethod = 'straight-line';

    // Elements
    const assetCost = document.getElementById('assetCost');
    const salvageValue = document.getElementById('salvageValue');
    const usefulLife = document.getElementById('usefulLife');
    const firstYearMonths = document.getElementById('firstYearMonths');
    const decliningFactor = document.getElementById('decliningFactor');
    const totalEstimatedUnits = document.getElementById('totalEstimatedUnits');
    const firstYearUnits = document.getElementById('firstYearUnits');

    const fieldConvention = document.getElementById('fieldConvention');
    const fieldUsefulLife = document.getElementById('fieldUsefulLife');
    const fieldFactor = document.getElementById('fieldFactor');
    const fieldsUnitsOfProd = document.getElementById('fieldsUnitsOfProd');

    const dispDepreciableBasis = document.getElementById('dispDepreciableBasis');
    const resTag = document.getElementById('resTag');
    const resFirstYearDep = document.getElementById('resFirstYearDep');
    const resSubText = document.getElementById('resSubText');

    const metricDepreciableBase = document.getElementById('metricDepreciableBase');
    const metricSalvageVal = document.getElementById('metricSalvageVal');
    const metricAnnualRate = document.getElementById('metricAnnualRate');
    const metricFinalBook = document.getElementById('metricFinalBook');

    const depTableBody = document.getElementById('depTableBody');
    const tfootTotalExpense = document.getElementById('tfootTotalExpense');
    const tfootTotalAccum = document.getElementById('tfootTotalAccum');
    const tfootEndingBook = document.getElementById('tfootEndingBook');

    const btnResetDep = document.getElementById('btnResetDep');

    // Currency Switcher
    const currPills = document.querySelectorAll('.depCurrPill');
    currPills.forEach(pill => {
        pill.addEventListener('click', function() {
            currPills.forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            currSymbol = this.getAttribute('data-symbol') || '$';
            document.querySelectorAll('.depInputPrefix').forEach(p => p.textContent = currSymbol);
            calculateDepreciation();
        });
    });

    // Method Switcher Tabs
    const tabBtns = document.querySelectorAll('.depTabBtn');
    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            tabBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentMethod = this.getAttribute('data-method');

            // Toggle visibility of method-specific inputs
            if (currentMethod === 'straight-line') {
                fieldConvention.style.display = 'block';
                fieldUsefulLife.style.display = 'block';
                fieldFactor.style.display = 'none';
                fieldsUnitsOfProd.style.display = 'none';
                resTag.textContent = 'Straight Line Method';
            } else if (currentMethod === 'declining-balance') {
                fieldConvention.style.display = 'block';
                fieldUsefulLife.style.display = 'block';
                fieldFactor.style.display = 'block';
                fieldsUnitsOfProd.style.display = 'none';
                resTag.textContent = 'Declining Balance Method';
            } else if (currentMethod === 'sum-of-years') {
                fieldConvention.style.display = 'block';
                fieldUsefulLife.style.display = 'block';
                fieldFactor.style.display = 'none';
                fieldsUnitsOfProd.style.display = 'none';
                resTag.textContent = 'Sum of Years\' Digits (SYD)';
            } else if (currentMethod === 'units-of-production') {
                fieldConvention.style.display = 'none';
                fieldUsefulLife.style.display = 'none';
                fieldFactor.style.display = 'none';
                fieldsUnitsOfProd.style.display = 'block';
                resTag.textContent = 'Units of Production Method';
            }
            calculateDepreciation();
        });
    });

    function fmt(val) {
        return currSymbol + parseFloat(val || 0).toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function calculateDepreciation() {
        const cost = Math.max(1, parseFloat(assetCost.value) || 0);
        let salvage = Math.max(0, parseFloat(salvageValue.value) || 0);
        if (salvage > cost) {
            salvage = cost * 0.1;
            salvageValue.value = salvage;
        }

        const depreciableBase = Math.max(0, cost - salvage);
        dispDepreciableBasis.textContent = fmt(depreciableBase);
        metricDepreciableBase.textContent = fmt(depreciableBase);
        metricSalvageVal.textContent = fmt(salvage);
        metricFinalBook.textContent = fmt(salvage);

        let totalExpense = 0;

        if (currentMethod === 'units-of-production') {
            const totalUnits = Math.max(1, parseFloat(totalEstimatedUnits.value) || 100000);
            const yr1Units = Math.max(0, parseFloat(firstYearUnits.value) || 0);
            const depPerUnit = depreciableBase / totalUnits;
            const yr1Expense = Math.min(depreciableBase, yr1Units * depPerUnit);

            resFirstYearDep.textContent = fmt(yr1Expense);
            resSubText.textContent = `Depreciation rate is ${currSymbol}${depPerUnit.toFixed(4)} per output unit across ${totalUnits.toLocaleString()} estimated lifetime units.`;
            metricAnnualRate.textContent = (depPerUnit * 100).toFixed(2) + ' /unit';

            // Generate sample 5-year illustrative table based on unit decay
            let currentBook = cost;
            let accumDep = 0;
            let unitShares = [0.25, 0.25, 0.20, 0.15, 0.15];
            depTableBody.innerHTML = '';

            for (let i = 0; i < unitShares.length; i++) {
                const u = totalUnits * unitShares[i];
                let exp = u * depPerUnit;
                if (accumDep + exp > depreciableBase) {
                    exp = depreciableBase - accumDep;
                }
                accumDep += exp;
                const endBook = currentBook - exp;

                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>Year ${i + 1} (${u.toLocaleString()} units)</td>
                    <td>${fmt(currentBook)}</td>
                    <td style="color: #059669; font-weight: 700;">${fmt(exp)}</td>
                    <td>${fmt(accumDep)}</td>
                    <td style="font-weight: 700;">${fmt(endBook)}</td>
                `;
                depTableBody.appendChild(tr);

                currentBook = endBook;
                totalExpense += exp;
                if (currentBook <= salvage) break;
            }

            tfootTotalExpense.textContent = fmt(totalExpense);
            tfootTotalAccum.textContent = fmt(totalExpense);
            tfootEndingBook.textContent = fmt(currentBook);
            return;
        }

        // Time-based methods
        const lifeYears = Math.max(1, Math.min(50, parseInt(usefulLife.value) || 5));
        const monthsInYr1 = parseInt(firstYearMonths.value) || 12;
        const yr1Fraction = monthsInYr1 / 12.0;

        depTableBody.innerHTML = '';
        let currentBook = cost;
        let accumDep = 0;

        if (currentMethod === 'straight-line') {
            const annualStraight = depreciableBase / lifeYears;
            const annualRatePct = (1 / lifeYears) * 100;
            metricAnnualRate.textContent = annualRatePct.toFixed(2) + '%';

            let remainingBase = depreciableBase;
            let yr = 1;
            const maxYears = yr1Fraction < 1.0 ? lifeYears + 1 : lifeYears;

            for (yr = 1; yr <= maxYears; yr++) {
                let exp = 0;
                if (yr === 1) {
                    exp = annualStraight * yr1Fraction;
                } else if (yr === maxYears && yr1Fraction < 1.0) {
                    exp = annualStraight * (1.0 - yr1Fraction);
                } else {
                    exp = annualStraight;
                }

                if (exp > remainingBase) {
                    exp = remainingBase;
                }
                remainingBase -= exp;
                accumDep += exp;
                const endBook = currentBook - exp;

                if (yr === 1) {
                    resFirstYearDep.textContent = fmt(exp);
                    resSubText.textContent = `Year 1 straight-line deduction (${monthsInYr1} months in service). Full annual write-off is ${fmt(annualStraight)}/yr.`;
                }

                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>Year ${yr} ${yr === 1 && yr1Fraction < 1.0 ? `(${monthsInYr1} mos)` : ''}</td>
                    <td>${fmt(currentBook)}</td>
                    <td style="color: #059669; font-weight: 700;">${fmt(exp)}</td>
                    <td>${fmt(accumDep)}</td>
                    <td style="font-weight: 700;">${fmt(endBook)}</td>
                `;
                depTableBody.appendChild(tr);

                currentBook = endBook;
                totalExpense += exp;
                if (remainingBase <= 0.001) break;
            }
        } else if (currentMethod === 'declining-balance') {
            const factor = parseFloat(decliningFactor.value) || 2.0;
            const depRate = Math.min(1, (1 / lifeYears) * factor);
            metricAnnualRate.textContent = (depRate * 100).toFixed(2) + '%';

            let yr = 1;
            const maxYears = lifeYears + 5; // Safety margin for trailing tail

            for (yr = 1; yr <= maxYears; yr++) {
                let exp = 0;
                if (yr === 1) {
                    exp = currentBook * depRate * yr1Fraction;
                } else {
                    exp = currentBook * depRate;
                }

                // Prevent depreciation below salvage value
                if (currentBook - exp < salvage) {
                    exp = Math.max(0, currentBook - salvage);
                }

                accumDep += exp;
                const endBook = currentBook - exp;

                if (yr === 1) {
                    resFirstYearDep.textContent = fmt(exp);
                    resSubText.textContent = `Year 1 accelerated declining write-off (${(depRate * 100).toFixed(1)}% annual rate).`;
                }

                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>Year ${yr} ${yr === 1 && yr1Fraction < 1.0 ? `(${monthsInYr1} mos)` : ''}</td>
                    <td>${fmt(currentBook)}</td>
                    <td style="color: #059669; font-weight: 700;">${fmt(exp)}</td>
                    <td>${fmt(accumDep)}</td>
                    <td style="font-weight: 700;">${fmt(endBook)}</td>
                `;
                depTableBody.appendChild(tr);

                currentBook = endBook;
                totalExpense += exp;

                if (Math.abs(currentBook - salvage) < 0.01 || exp <= 0) {
                    break;
                }
            }
        } else if (currentMethod === 'sum-of-years') {
            const sumDigits = (lifeYears * (lifeYears + 1)) / 2;
            metricAnnualRate.textContent = `SYD Sum: ${sumDigits}`;

            let yr = 1;
            let remainingBase = depreciableBase;
            const maxYears = yr1Fraction < 1.0 ? lifeYears + 1 : lifeYears;

            for (yr = 1; yr <= maxYears; yr++) {
                let exp = 0;
                if (yr1Fraction >= 1.0) {
                    const remainingLife = lifeYears - yr + 1;
                    exp = depreciableBase * (remainingLife / sumDigits);
                } else {
                    // With prorating convention
                    if (yr === 1) {
                        exp = depreciableBase * (lifeYears / sumDigits) * yr1Fraction;
                    } else if (yr <= lifeYears) {
                        const prevShare = depreciableBase * ((lifeYears - yr + 2) / sumDigits) * (1 - yr1Fraction);
                        const currShare = depreciableBase * ((lifeYears - yr + 1) / sumDigits) * yr1Fraction;
                        exp = prevShare + currShare;
                    } else {
                        exp = depreciableBase * (1 / sumDigits) * (1 - yr1Fraction);
                    }
                }

                if (exp > remainingBase) {
                    exp = remainingBase;
                }
                remainingBase -= exp;
                accumDep += exp;
                const endBook = currentBook - exp;

                if (yr === 1) {
                    resFirstYearDep.textContent = fmt(exp);
                    resSubText.textContent = `Year 1 SYD deduction with fraction ${(lifeYears / sumDigits).toFixed(4)}.`;
                }

                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>Year ${yr}</td>
                    <td>${fmt(currentBook)}</td>
                    <td style="color: #059669; font-weight: 700;">${fmt(exp)}</td>
                    <td>${fmt(accumDep)}</td>
                    <td style="font-weight: 700;">${fmt(endBook)}</td>
                `;
                depTableBody.appendChild(tr);

                currentBook = endBook;
                totalExpense += exp;
                if (remainingBase <= 0.001) break;
            }
        }

        tfootTotalExpense.textContent = fmt(totalExpense);
        tfootTotalAccum.textContent = fmt(totalExpense);
        tfootEndingBook.textContent = fmt(currentBook);
    }

    const allInputs = [assetCost, salvageValue, usefulLife, firstYearMonths, decliningFactor, totalEstimatedUnits, firstYearUnits];
    allInputs.forEach(el => {
        el.addEventListener('input', calculateDepreciation);
        el.addEventListener('change', calculateDepreciation);
    });

    btnResetDep.addEventListener('click', function() {
        assetCost.value = 50000;
        salvageValue.value = 5000;
        usefulLife.value = 5;
        firstYearMonths.value = "12";
        decliningFactor.value = "2.0";
        totalEstimatedUnits.value = 100000;
        firstYearUnits.value = 25000;
        calculateDepreciation();
    });

    calculateDepreciation();
});
</script>
@endsection