@extends('layouts.app', ['title' => 'Margin Calculator - Gross Profit, Net Margin & Markup Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .marCalcWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .marCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .marCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(2, 132, 199, 0.15) 0%, rgba(3, 105, 161, 0.15) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .marCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .marCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 720px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .marCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Currency selector pill bar */
    .marCurrBar {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .marCurrPill {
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
    .marCurrPill.active {
        background: #0284c7;
        color: #ffffff;
        border-color: #0284c7;
    }

    /* Mode selector tabs */
    .marTabContainer {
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
    .marTabBtn {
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
    .marTabBtn.active {
        background: #ffffff;
        color: #0284c7;
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.12);
    }

    /* Form Grids */
    .marGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .marCol {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
    }
    .marColTitle {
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

    .marField {
        margin-bottom: 16px;
    }
    .marField:last-child {
        margin-bottom: 0;
    }
    .marLabel {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 6px;
    }
    .marSubLabel {
        font-size: 11px;
        color: #64748b;
        margin-top: 3px;
    }
    .marInputWrap {
        position: relative;
        display: flex;
        align-items: center;
    }
    .marInputPrefix {
        position: absolute;
        left: 14px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }
    .marInputSuffix {
        position: absolute;
        right: 14px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }
    .marInput {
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
    .marInput.noPrefix {
        padding-left: 14px;
    }
    .marInput.hasSuffix {
        padding-right: 36px;
    }
    .marInput:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    /* Results Showcase */
    .marResultBox {
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 24px;
        background: #f0f9ff;
        border: 1px solid #bae6fd;
        transition: all 0.2s ease;
    }
    .marResultHeader {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
        flex-wrap: wrap;
        gap: 10px;
    }
    .marResultTag {
        font-size: 12.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 6px 14px;
        border-radius: 99px;
        background: #e0f2fe;
        color: #0369a1;
    }
    .marResultBigVal {
        font-size: 42px;
        font-weight: 900;
        color: #0f172a;
        line-height: 1.1;
    }
    .marResultSubText {
        font-size: 14px;
        color: #0284c7;
        margin-top: 4px;
        font-weight: 500;
    }

    /* Summary Metrics Grid */
    .marMetricsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .marMetricCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .marMetricLabel {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-bottom: 6px;
    }
    .marMetricVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
    }

    /* Breakdown Table */
    .marTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #ffffff;
        margin-bottom: 24px;
    }
    .marTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
    }
    .marTable th, .marTable td {
        padding: 11px 14px;
        border-bottom: 1px solid #f1f5f9;
    }
    .marTable th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        text-align: right;
    }
    .marTable th:first-child, .marTable td:first-child {
        text-align: left;
    }
    .marTable td {
        text-align: right;
        font-variant-numeric: tabular-nums;
        color: #1e293b;
    }
    .marTable tr:hover {
        background: #f8fafc;
    }

    .marActionBtns {
        display: flex;
        gap: 12px;
        justify-content: center;
        margin-top: 20px;
    }
    .marBtn {
        padding: 10px 22px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        border: none;
        transition: all 0.15s ease;
    }
    .marBtnReset {
        background: #e2e8f0;
        color: #334155;
    }
    .marBtnReset:hover {
        background: #cbd5e1;
    }

    /* Content & Editorial */
    .marContentCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 32px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
        color: #334155;
        line-height: 1.7;
    }
    .marContentCard h2 {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        margin: 28px 0 12px 0;
    }
    .marContentCard h2:first-child {
        margin-top: 0;
    }
    .marContentCard h3 {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin: 20px 0 8px 0;
    }
    .marContentCard p {
        margin-bottom: 16px;
        color: #475569;
    }
    .marContentCard ul, .marContentCard ol {
        margin-bottom: 16px;
        padding-left: 20px;
    }
    .marContentCard li {
        margin-bottom: 8px;
    }

    /* FAQ */
    .marFaqItem {
        border-bottom: 1px solid #e2e8f0;
        padding: 16px 0;
    }
    .marFaqItem:last-child {
        border-bottom: none;
    }
    .marFaqQ {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .marFaqA {
        margin-top: 10px;
        color: #475569;
        font-size: 14.5px;
        line-height: 1.6;
    }
</style>

<div class="container py-4">
    <div class="marCalcWrap">
        <!-- Header -->
        <div class="marCalcHeader">
            <span class="marCalcBadge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="5" x2="5" y2="19"/><circle cx="6.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/></svg>
                Pricing Strategy & Business Profitability
            </span>
            <h1 class="marCalcTitle">Margin Calculator</h1>
            <p class="marCalcSub">
                Calculate gross profit margin, net profit margin, markup on cost, target selling prices, and revenue requirements with live breakdown tables.
            </p>
        </div>

        <!-- Currency Selector -->
        <div class="marCurrBar">
            <span style="font-size: 13px; font-weight: 700; color: #64748b;">Currency:</span>
            <button type="button" class="marCurrPill active" data-symbol="$" data-code="USD">$ USD</button>
            <button type="button" class="marCurrPill" data-symbol="€" data-code="EUR">€ EUR</button>
            <button type="button" class="marCurrPill" data-symbol="£" data-code="GBP">£ GBP</button>
            <button type="button" class="marCurrPill" data-symbol="₹" data-code="INR">₹ INR</button>
            <button type="button" class="marCurrPill" data-symbol="C$" data-code="CAD">C$ CAD</button>
            <button type="button" class="marCurrPill" data-symbol="A$" data-code="AUD">A$ AUD</button>
        </div>

        <!-- Main Card -->
        <div class="marCalcCard">
            <!-- Mode Switcher Tabs -->
            <div class="marTabContainer">
                <button type="button" class="marTabBtn active" data-mode="gross">Gross Profit Margin (Cost & Revenue)</button>
                <button type="button" class="marTabBtn" data-mode="target">Target Price from Desired Margin</button>
                <button type="button" class="marTabBtn" data-mode="net">Net Profit Margin (With OpEx & Taxes)</button>
            </div>

            <!-- Mode 1: Gross Profit Margin (Cost & Revenue) -->
            <div id="viewGross">
                <div class="marGrid">
                    <div class="marCol">
                        <div class="marColTitle">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                            Product Cost & Pricing
                        </div>

                        <div class="marField">
                            <label class="marLabel" for="costOfGoods">Cost of Goods Sold (COGS)</label>
                            <div class="marInputWrap">
                                <span class="marInputPrefix">$</span>
                                <input type="number" id="costOfGoods" class="marInput" value="65.00" min="0" step="any">
                            </div>
                            <div class="marSubLabel">Direct manufacturing, material, wholesale, or acquisition cost</div>
                        </div>

                        <div class="marField">
                            <label class="marLabel" for="sellingPrice">Selling Price / Revenue</label>
                            <div class="marInputWrap">
                                <span class="marInputPrefix">$</span>
                                <input type="number" id="sellingPrice" class="marInput" value="100.00" min="0" step="any">
                            </div>
                            <div class="marSubLabel">Customer retail or wholesale invoice price</div>
                        </div>
                    </div>

                    <div class="marCol">
                        <div class="marColTitle">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 18V6"/></svg>
                            Volume / Batch Sizing (Optional)
                        </div>

                        <div class="marField">
                            <label class="marLabel" for="unitsSold">Units Sold / Projected Volume</label>
                            <div class="marInputWrap">
                                <input type="number" id="unitsSold" class="marInput noPrefix hasSuffix" value="100" min="1" step="10">
                                <span class="marInputSuffix">units</span>
                            </div>
                            <div class="marSubLabel">Scales single-unit margins into total batch cash profit</div>
                        </div>

                        <div class="marField">
                            <label class="marLabel">Total Batch Revenue</label>
                            <div style="font-size: 18px; font-weight: 800; color: #0f172a; padding: 10px 14px; background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 10px;" id="dispTotalRev">
                                $10,000.00
                            </div>
                            <div class="marSubLabel">Units sold &times; Selling price per unit</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mode 2: Target Price from Desired Margin -->
            <div id="viewTarget" style="display: none;">
                <div class="marGrid">
                    <div class="marCol">
                        <div class="marColTitle">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                            Cost & Margin Goal
                        </div>

                        <div class="marField">
                            <label class="marLabel" for="targetItemCost">Unit Cost (COGS)</label>
                            <div class="marInputWrap">
                                <span class="marInputPrefix">$</span>
                                <input type="number" id="targetItemCost" class="marInput" value="50.00" min="0" step="any">
                            </div>
                            <div class="marSubLabel">Your landed cost per unit produced or acquired</div>
                        </div>

                        <div class="marField">
                            <label class="marLabel" for="desiredMarginPct">Desired Gross Margin (%)</label>
                            <div class="marInputWrap">
                                <input type="number" id="desiredMarginPct" class="marInput noPrefix hasSuffix" value="40.0" min="0" max="99.9" step="0.5">
                                <span class="marInputSuffix">%</span>
                            </div>
                            <div class="marSubLabel">Target profit percentage of final customer selling price</div>
                        </div>
                    </div>

                    <div class="marCol">
                        <div class="marColTitle">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6366f1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            Pricing Formula Rule
                        </div>
                        <div style="background: #ffffff; padding: 14px; border-radius: 12px; border: 1px solid #e2e8f0; font-size: 13.5px; color: #475569; line-height: 1.6;">
                            <strong>Common Pricing Pitfall:</strong><br>
                            To achieve a <strong>40% margin</strong> on a $50 item, you do NOT simply add 40% to cost ($70).<br>
                            Selling Price = \(\frac{\text{Cost}}{1 - \text{Margin}} = \frac{\$50}{1 - 0.40} = \mathbf{\$83.33}\).<br>
                            This delivers exactly 40% margin ($33.33 profit on an $83.33 price).
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mode 3: Net Profit Margin (Full OpEx & Taxes) -->
            <div id="viewNet" style="display: none;">
                <div class="marGrid">
                    <div class="marCol">
                        <div class="marColTitle">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                            Revenue & COGS
                        </div>

                        <div class="marField">
                            <label class="marLabel" for="netRevenue">Total Gross Sales / Revenue</label>
                            <div class="marInputWrap">
                                <span class="marInputPrefix">$</span>
                                <input type="number" id="netRevenue" class="marInput" value="50000" min="0" step="1000">
                            </div>
                        </div>

                        <div class="marField">
                            <label class="marLabel" for="netCogs">Total Cost of Goods Sold (COGS)</label>
                            <div class="marInputWrap">
                                <span class="marInputPrefix">$</span>
                                <input type="number" id="netCogs" class="marInput" value="20000" min="0" step="1000">
                            </div>
                        </div>
                    </div>

                    <div class="marCol">
                        <div class="marColTitle">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                            Overhead, Operating Expenses & Tax
                        </div>

                        <div class="marField">
                            <label class="marLabel" for="netOpex">Operating Expenses (SG&amp;A, Rent, Salaries, Ads)</label>
                            <div class="marInputWrap">
                                <span class="marInputPrefix">$</span>
                                <input type="number" id="netOpex" class="marInput" value="12000" min="0" step="500">
                            </div>
                        </div>

                        <div class="marField">
                            <label class="marLabel" for="netTaxes">Interest &amp; Income Taxes</label>
                            <div class="marInputWrap">
                                <span class="marInputPrefix">$</span>
                                <input type="number" id="netTaxes" class="marInput" value="3600" min="0" step="200">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Results Showcase -->
            <div class="marResultBox">
                <div class="marResultHeader">
                    <span class="marResultTag" id="resTag">Gross Profit Margin</span>
                    <span style="font-size: 13px; font-weight: 600; color: #0284c7;">Profitability Metric</span>
                </div>
                <div class="marResultBigVal" id="resBigVal">35.00%</div>
                <div class="marResultSubText" id="resSubText">Generates $35.00 Gross Profit per unit (53.85% Markup on Cost)</div>
            </div>

            <!-- Summary Metric Cards -->
            <div class="marMetricsGrid">
                <div class="marMetricCard">
                    <div class="marMetricLabel" id="lblCard1">Gross Profit / Unit</div>
                    <div class="marMetricVal" id="valCard1" style="color: #0284c7;">$35.00</div>
                </div>
                <div class="marMetricCard">
                    <div class="marMetricLabel" id="lblCard2">Markup on Cost</div>
                    <div class="marMetricVal" id="valCard2" style="color: #10b981;">53.85%</div>
                </div>
                <div class="marMetricCard">
                    <div class="marMetricLabel" id="lblCard3">Cost Ratio</div>
                    <div class="marMetricVal" id="valCard3" style="color: #f59e0b;">65.00%</div>
                </div>
                <div class="marMetricCard">
                    <div class="marMetricLabel" id="lblCard4">Total Batch Profit</div>
                    <div class="marMetricVal" id="valCard4" style="color: #0f172a;">$3,500.00</div>
                </div>
            </div>

            <!-- Financial Breakdown Table -->
            <div class="marColTitle" style="margin-top: 10px; margin-bottom: 12px; border-bottom: none;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                Detailed Income Statement &amp; Margin Breakdown
            </div>
            <div class="marTableWrap">
                <table class="marTable">
                    <thead>
                        <tr>
                            <th>Metric / Line Item</th>
                            <th>Amount (Single Unit)</th>
                            <th>Total Batch Volume</th>
                            <th>% of Revenue</th>
                        </tr>
                    </thead>
                    <tbody id="marTableBody">
                        <!-- Populated by JS -->
                    </tbody>
                </table>
            </div>

            <div class="marActionBtns">
                <button type="button" class="marBtn marBtnReset" id="btnResetMar">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 4px;"><path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M8 16H3v5"/></svg>
                    Reset Defaults
                </button>
            </div>
        </div>

        <!-- Comprehensive Editorial & Educational Guide -->
        <div class="marContentCard">
            <h2>Understanding Profit Margins: The Complete Guide for Businesses</h2>
            <p>
                In retail, e-commerce, manufacturing, and service businesses, understanding the mathematical difference between <strong>Margin</strong> and <strong>Markup</strong> is the single most critical factor in avoiding pricing mistakes and protecting bottom-line profitability.
            </p>

            <h2>Margin vs. Markup: The Crucial Difference</h2>
            <p>
                While both metrics describe the relationship between cost and selling price, they use different denominators:
            </p>
            <ul>
                <li><strong>Gross Margin</strong> expresses profit as a percentage of the <em>Selling Price (Revenue)</em>:
                    <div style="background: #f8fafc; padding: 10px 16px; border-left: 4px solid #0284c7; border-radius: 6px; margin: 8px 0; font-family: monospace;">
                        Margin = [(Revenue - Cost) ÷ Revenue] × 100%
                    </div>
                </li>
                <li><strong>Markup</strong> expresses profit as a percentage of the <em>Cost of Goods Sold (COGS)</em>:
                    <div style="background: #f8fafc; padding: 10px 16px; border-left: 4px solid #10b981; border-radius: 6px; margin: 8px 0; font-family: monospace;">
                        Markup = [(Revenue - Cost) ÷ Cost] × 100%
                    </div>
                </li>
            </ul>

            <div style="overflow-x: auto; margin: 20px 0;">
                <table class="marTable" style="border: 1px solid #e2e8f0; border-radius: 10px;">
                    <thead>
                        <tr>
                            <th>Markup on Cost</th>
                            <th>Resulting Gross Margin</th>
                            <th>Cost Multiplier</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>15.0%</td><td>13.04%</td><td>1.15&times;</td></tr>
                        <tr><td>25.0%</td><td>20.00%</td><td>1.25&times;</td></tr>
                        <tr><td>33.3%</td><td>25.00%</td><td>1.33&times;</td></tr>
                        <tr><td>50.0%</td><td>33.33%</td><td>1.50&times;</td></tr>
                        <tr><td>100.0% (Keystone)</td><td>50.00%</td><td>2.00&times;</td></tr>
                        <tr><td>200.0%</td><td>66.67%</td><td>3.00&times;</td></tr>
                    </tbody>
                </table>
            </div>

            <h2>The Three Tiers of Profit Margins</h2>
            <ol>
                <li><strong>Gross Profit Margin:</strong> Revenue minus direct Cost of Goods Sold (materials, direct labor, freight). Measures raw production efficiency.</li>
                <li><strong>Operating Profit Margin (EBITDA/EBIT):</strong> Gross profit minus overhead (rent, marketing, executive salaries, software). Measures operational leverage.</li>
                <li><strong>Net Profit Margin:</strong> Final bottom line after deducting interest expenses and income taxes. This represents true take-home earnings that can be distributed as dividends or reinvested.</li>
            </ol>

            <h2>Frequently Asked Questions (FAQ)</h2>
            <div class="marFaqItem">
                <div class="marFaqQ">Can a gross margin ever exceed 100%?</div>
                <div class="marFaqA">
                    No. Because revenue is the denominator, gross margin can never exceed 100% (unless costs are negative, which is impossible). A 100% margin means the product cost exactly $0.00 to produce. In contrast, <em>markup</em> can easily exceed 100%, 500%, or 1,000% (e.g., luxury designer goods or digital software).
                </div>
            </div>

            <div class="marFaqItem">
                <div class="marFaqQ">What is "Keystone Pricing"?</div>
                <div class="marFaqA">
                    Keystone pricing is a traditional retail pricing rule of thumb where merchandise is priced at exactly double the wholesale cost (a <strong>100% markup</strong>, which yields exactly a <strong>50% gross margin</strong>).
                </div>
            </div>

            <div class="marFaqItem">
                <div class="marFaqQ">What is considered a "good" net profit margin?</div>
                <div class="marFaqA">
                    Healthy margins vary drastically by industry:
                    <ul>
                        <li><strong>Grocery Stores & Supermarkets:</strong> 1% to 3% net margin (high volume, low margin).</li>
                        <li><strong>Restaurants & Retail:</strong> 3% to 7% net margin.</li>
                        <li><strong>Manufacturing & Automotive:</strong> 7% to 12% net margin.</li>
                        <li><strong>SaaS & Enterprise Software:</strong> 18% to 30%+ net margin (low variable COGS).</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let currSymbol = '$';
    let currentMode = 'gross'; // 'gross', 'target', 'net'

    // Elements
    const costOfGoods = document.getElementById('costOfGoods');
    const sellingPrice = document.getElementById('sellingPrice');
    const unitsSold = document.getElementById('unitsSold');
    const dispTotalRev = document.getElementById('dispTotalRev');

    const targetItemCost = document.getElementById('targetItemCost');
    const desiredMarginPct = document.getElementById('desiredMarginPct');

    const netRevenue = document.getElementById('netRevenue');
    const netCogs = document.getElementById('netCogs');
    const netOpex = document.getElementById('netOpex');
    const netTaxes = document.getElementById('netTaxes');

    const viewGross = document.getElementById('viewGross');
    const viewTarget = document.getElementById('viewTarget');
    const viewNet = document.getElementById('viewNet');

    const resTag = document.getElementById('resTag');
    const resBigVal = document.getElementById('resBigVal');
    const resSubText = document.getElementById('resSubText');

    const lblCard1 = document.getElementById('lblCard1');
    const valCard1 = document.getElementById('valCard1');
    const lblCard2 = document.getElementById('lblCard2');
    const valCard2 = document.getElementById('valCard2');
    const lblCard3 = document.getElementById('lblCard3');
    const valCard3 = document.getElementById('valCard3');
    const lblCard4 = document.getElementById('lblCard4');
    const valCard4 = document.getElementById('valCard4');

    const marTableBody = document.getElementById('marTableBody');
    const btnResetMar = document.getElementById('btnResetMar');

    // Currency Switcher
    const currPills = document.querySelectorAll('.marCurrPill');
    currPills.forEach(pill => {
        pill.addEventListener('click', function() {
            currPills.forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            currSymbol = this.getAttribute('data-symbol') || '$';
            document.querySelectorAll('.marInputPrefix').forEach(p => p.textContent = currSymbol);
            calculateMargin();
        });
    });

    // Tab Switcher
    const tabBtns = document.querySelectorAll('.marTabBtn');
    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            tabBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentMode = this.getAttribute('data-mode');

            if (currentMode === 'gross') {
                viewGross.style.display = 'block';
                viewTarget.style.display = 'none';
                viewNet.style.display = 'none';
                resTag.textContent = 'Gross Profit Margin';
            } else if (currentMode === 'target') {
                viewGross.style.display = 'none';
                viewTarget.style.display = 'block';
                viewNet.style.display = 'none';
                resTag.textContent = 'Target Selling Price';
            } else if (currentMode === 'net') {
                viewGross.style.display = 'none';
                viewTarget.style.display = 'none';
                viewNet.style.display = 'block';
                resTag.textContent = 'Net Profit Margin';
            }
            calculateMargin();
        });
    });

    function fmt(val) {
        return currSymbol + parseFloat(val || 0).toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function calculateMargin() {
        marTableBody.innerHTML = '';

        if (currentMode === 'gross') {
            const cost = Math.max(0, parseFloat(costOfGoods.value) || 0);
            const price = Math.max(0, parseFloat(sellingPrice.value) || 0);
            const qty = Math.max(1, parseInt(unitsSold.value) || 1);

            const unitProfit = price - cost;
            const marginPct = price > 0 ? (unitProfit / price) * 100 : 0;
            const markupPct = cost > 0 ? (unitProfit / cost) * 100 : 0;
            const costRatio = price > 0 ? (cost / price) * 100 : 0;

            const batchRev = price * qty;
            const batchCost = cost * qty;
            const batchProfit = unitProfit * qty;

            dispTotalRev.textContent = fmt(batchRev);

            resBigVal.textContent = marginPct.toFixed(2) + '%';
            resSubText.textContent = `Generates ${fmt(unitProfit)} gross profit per unit (${markupPct.toFixed(2)}% markup on cost).`;

            lblCard1.textContent = 'Gross Profit / Unit';
            valCard1.textContent = fmt(unitProfit);
            lblCard2.textContent = 'Markup on Cost';
            valCard2.textContent = markupPct.toFixed(2) + '%';
            lblCard3.textContent = 'Cost Ratio';
            valCard3.textContent = costRatio.toFixed(2) + '%';
            lblCard4.textContent = `Total Batch Profit (${qty} units)`;
            valCard4.textContent = fmt(batchProfit);

            marTableBody.innerHTML = `
                <tr>
                    <td><strong>Gross Revenue / Selling Price</strong></td>
                    <td>${fmt(price)}</td>
                    <td>${fmt(batchRev)}</td>
                    <td>100.00%</td>
                </tr>
                <tr>
                    <td>Cost of Goods Sold (COGS)</td>
                    <td style="color: #ea580c;">-${fmt(cost)}</td>
                    <td style="color: #ea580c;">-${fmt(batchCost)}</td>
                    <td>${costRatio.toFixed(2)}%</td>
                </tr>
                <tr style="background: #f8fafc; font-weight: 800;">
                    <td style="color: #0284c7;">Gross Profit</td>
                    <td style="color: #0284c7;">${fmt(unitProfit)}</td>
                    <td style="color: #0284c7;">${fmt(batchProfit)}</td>
                    <td style="color: #0284c7;">${marginPct.toFixed(2)}%</td>
                </tr>
            `;

        } else if (currentMode === 'target') {
            const cost = Math.max(0.01, parseFloat(targetItemCost.value) || 50);
            const targetMargin = Math.min(99.9, Math.max(0, parseFloat(desiredMarginPct.value) || 40)) / 100;

            // Price = Cost / (1 - Margin)
            const calculatedPrice = cost / (1 - targetMargin);
            const profit = calculatedPrice - cost;
            const markupPct = (profit / cost) * 100;
            const costRatio = (cost / calculatedPrice) * 100;

            resBigVal.textContent = fmt(calculatedPrice);
            resSubText.textContent = `Required selling price to secure ${(targetMargin * 100).toFixed(1)}% gross margin with ${fmt(cost)} unit cost.`;

            lblCard1.textContent = 'Target Profit / Unit';
            valCard1.textContent = fmt(profit);
            lblCard2.textContent = 'Required Markup';
            valCard2.textContent = markupPct.toFixed(2) + '%';
            lblCard3.textContent = 'Cost Share of Price';
            valCard3.textContent = costRatio.toFixed(2) + '%';
            lblCard4.textContent = 'Price Multiplier';
            valCard4.textContent = (calculatedPrice / cost).toFixed(3) + '×';

            marTableBody.innerHTML = `
                <tr style="background: #f0f9ff; font-weight: 800;">
                    <td style="color: #0284c7;">Target Selling Price</td>
                    <td>${fmt(calculatedPrice)}</td>
                    <td>—</td>
                    <td>100.00%</td>
                </tr>
                <tr>
                    <td>Direct Product Cost (COGS)</td>
                    <td style="color: #ea580c;">-${fmt(cost)}</td>
                    <td>—</td>
                    <td>${costRatio.toFixed(2)}%</td>
                </tr>
                <tr style="font-weight: 700;">
                    <td style="color: #10b981;">Target Margin Dollar Profit</td>
                    <td style="color: #10b981;">${fmt(profit)}</td>
                    <td>—</td>
                    <td style="color: #10b981;">${(targetMargin * 100).toFixed(2)}%</td>
                </tr>
            `;

        } else if (currentMode === 'net') {
            const rev = Math.max(0.01, parseFloat(netRevenue.value) || 50000);
            const cogs = Math.max(0, parseFloat(netCogs.value) || 20000);
            const opex = Math.max(0, parseFloat(netOpex.value) || 12000);
            const taxes = Math.max(0, parseFloat(netTaxes.value) || 3600);

            const grossProfit = rev - cogs;
            const grossMarginPct = (grossProfit / rev) * 100;

            const opProfit = grossProfit - opex;
            const opMarginPct = (opProfit / rev) * 100;

            const netIncome = opProfit - taxes;
            const netMarginPct = (netIncome / rev) * 100;

            resBigVal.textContent = netMarginPct.toFixed(2) + '%';
            resSubText.textContent = `Net take-home profit: ${fmt(netIncome)} from ${fmt(rev)} gross revenue.`;

            lblCard1.textContent = 'Gross Profit Margin';
            valCard1.textContent = grossMarginPct.toFixed(2) + '%';
            lblCard2.textContent = 'Operating Margin (EBIT)';
            valCard2.textContent = opMarginPct.toFixed(2) + '%';
            lblCard3.textContent = 'Total Operating Overhead';
            valCard3.textContent = fmt(opex);
            lblCard4.textContent = 'Bottom Line Net Income';
            valCard4.textContent = fmt(netIncome);

            marTableBody.innerHTML = `
                <tr>
                    <td><strong>Total Sales / Gross Revenue</strong></td>
                    <td>—</td>
                    <td>${fmt(rev)}</td>
                    <td>100.00%</td>
                </tr>
                <tr>
                    <td>Cost of Goods Sold (COGS)</td>
                    <td>—</td>
                    <td style="color: #ea580c;">-${fmt(cogs)}</td>
                    <td>${((cogs / rev) * 100).toFixed(2)}%</td>
                </tr>
                <tr style="background: #f8fafc; font-weight: 700;">
                    <td>Gross Profit</td>
                    <td>—</td>
                    <td style="color: #0284c7;">${fmt(grossProfit)}</td>
                    <td>${grossMarginPct.toFixed(2)}%</td>
                </tr>
                <tr>
                    <td>Operating Overhead (SG&A)</td>
                    <td>—</td>
                    <td style="color: #ea580c;">-${fmt(opex)}</td>
                    <td>${((opex / rev) * 100).toFixed(2)}%</td>
                </tr>
                <tr style="background: #f8fafc; font-weight: 700;">
                    <td>Operating Profit (EBIT)</td>
                    <td>—</td>
                    <td style="color: #6366f1;">${fmt(opProfit)}</td>
                    <td>${opMarginPct.toFixed(2)}%</td>
                </tr>
                <tr>
                    <td>Interest & Income Taxes</td>
                    <td>—</td>
                    <td style="color: #ea580c;">-${fmt(taxes)}</td>
                    <td>${((taxes / rev) * 100).toFixed(2)}%</td>
                </tr>
                <tr style="background: #f0fdf4; font-weight: 800;">
                    <td style="color: #10b981;">Net Income (Take-Home Profit)</td>
                    <td>—</td>
                    <td style="color: #10b981;">${fmt(netIncome)}</td>
                    <td style="color: #10b981;">${netMarginPct.toFixed(2)}%</td>
                </tr>
            `;
        }
    }

    const allInputs = [costOfGoods, sellingPrice, unitsSold, targetItemCost, desiredMarginPct, netRevenue, netCogs, netOpex, netTaxes];
    allInputs.forEach(el => {
        el.addEventListener('input', calculateMargin);
        el.addEventListener('change', calculateMargin);
    });

    btnResetMar.addEventListener('click', function() {
        costOfGoods.value = 65.00;
        sellingPrice.value = 100.00;
        unitsSold.value = 100;
        targetItemCost.value = 50.00;
        desiredMarginPct.value = 40.0;
        netRevenue.value = 50000;
        netCogs.value = 20000;
        netOpex.value = 12000;
        netTaxes.value = 3600;
        calculateMargin();
    });

    calculateMargin();
});
</script>
@endsection