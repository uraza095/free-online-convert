@extends('layouts.app', ['title' => 'Discount Calculator - Sale Price, Double Discounts, BOGO & Sales Tax', 'platforms' => $platforms])

@section('content')
<style>
    .discCalcWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .discCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .discCalcBadge {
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
    .discCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .discCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 720px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .discCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Currency selector pill bar */
    .discCurrBar {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .discCurrPill {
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
    .discCurrPill.active {
        background: #059669;
        color: #ffffff;
        border-color: #059669;
    }

    /* Mode selector tabs */
    .discTabContainer {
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
    .discTabBtn {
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
    .discTabBtn.active {
        background: #ffffff;
        color: #059669;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.12);
    }

    /* Quick Preset Buttons */
    .discPresetBar {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: 8px;
    }
    .discPresetBtn {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #334155;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .discPresetBtn:hover {
        background: #ecfdf5;
        border-color: #059669;
        color: #059669;
    }

    /* Form Grids */
    .discGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .discCol {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
    }
    .discColTitle {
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

    .discField {
        margin-bottom: 16px;
    }
    .discField:last-child {
        margin-bottom: 0;
    }
    .discLabel {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 6px;
    }
    .discSubLabel {
        font-size: 11px;
        color: #64748b;
        margin-top: 3px;
    }
    .discInputWrap {
        position: relative;
        display: flex;
        align-items: center;
    }
    .discInputPrefix {
        position: absolute;
        left: 14px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }
    .discInputSuffix {
        position: absolute;
        right: 14px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }
    .discInput {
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
    .discInput.noPrefix {
        padding-left: 14px;
    }
    .discInput.hasSuffix {
        padding-right: 36px;
    }
    .discInput:focus {
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }

    /* Results Showcase */
    .discResultBox {
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 24px;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        transition: all 0.2s ease;
    }
    .discResultHeader {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
        flex-wrap: wrap;
        gap: 10px;
    }
    .discResultTag {
        font-size: 12.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 6px 14px;
        border-radius: 99px;
        background: #d1fae5;
        color: #065f46;
    }
    .discResultBigVal {
        font-size: 42px;
        font-weight: 900;
        color: #0f172a;
        line-height: 1.1;
    }
    .discResultSubText {
        font-size: 14px;
        color: #047857;
        margin-top: 4px;
        font-weight: 500;
    }

    /* Summary Metrics Grid */
    .discMetricsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .discMetricCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .discMetricLabel {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-bottom: 6px;
    }
    .discMetricVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
    }

    /* Breakdown Table */
    .discTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #ffffff;
        margin-bottom: 24px;
    }
    .discTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
    }
    .discTable th, .discTable td {
        padding: 11px 14px;
        border-bottom: 1px solid #f1f5f9;
    }
    .discTable th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        text-align: right;
    }
    .discTable th:first-child, .discTable td:first-child {
        text-align: left;
    }
    .discTable td {
        text-align: right;
        font-variant-numeric: tabular-nums;
        color: #1e293b;
    }
    .discTable tr:hover {
        background: #f8fafc;
    }

    .discActionBtns {
        display: flex;
        gap: 12px;
        justify-content: center;
        margin-top: 20px;
    }
    .discBtn {
        padding: 10px 22px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        border: none;
        transition: all 0.15s ease;
    }
    .discBtnReset {
        background: #e2e8f0;
        color: #334155;
    }
    .discBtnReset:hover {
        background: #cbd5e1;
    }

    /* Content & Editorial */
    .discContentCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 32px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
        color: #334155;
        line-height: 1.7;
    }
    .discContentCard h2 {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        margin: 28px 0 12px 0;
    }
    .discContentCard h2:first-child {
        margin-top: 0;
    }
    .discContentCard h3 {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin: 20px 0 8px 0;
    }
    .discContentCard p {
        margin-bottom: 16px;
        color: #475569;
    }
    .discContentCard ul, .discContentCard ol {
        margin-bottom: 16px;
        padding-left: 20px;
    }
    .discContentCard li {
        margin-bottom: 8px;
    }

    /* FAQ */
    .discFaqItem {
        border-bottom: 1px solid #e2e8f0;
        padding: 16px 0;
    }
    .discFaqItem:last-child {
        border-bottom: none;
    }
    .discFaqQ {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .discFaqA {
        margin-top: 10px;
        color: #475569;
        font-size: 14.5px;
        line-height: 1.6;
    }
</style>

<div class="container py-4">
    <div class="discCalcWrap">
        <!-- Header -->
        <div class="discCalcHeader">
            <span class="discCalcBadge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                Shopping, Retail & Promo Calculator
            </span>
            <h1 class="discCalcTitle">Discount Calculator</h1>
            <p class="discCalcSub">
                Calculate sale prices, double stacked promo codes, Buy-One-Get-One (BOGO) retail promotions, and post-tax checkout totals with itemized savings receipts.
            </p>
        </div>

        <!-- Currency Selector -->
        <div class="discCurrBar">
            <span style="font-size: 13px; font-weight: 700; color: #64748b;">Currency:</span>
            <button type="button" class="discCurrPill active" data-symbol="$" data-code="USD">$ USD</button>
            <button type="button" class="discCurrPill" data-symbol="€" data-code="EUR">€ EUR</button>
            <button type="button" class="discCurrPill" data-symbol="£" data-code="GBP">£ GBP</button>
            <button type="button" class="discCurrPill" data-symbol="₹" data-code="INR">₹ INR</button>
            <button type="button" class="discCurrPill" data-symbol="C$" data-code="CAD">C$ CAD</button>
            <button type="button" class="discCurrPill" data-symbol="A$" data-code="AUD">A$ AUD</button>
        </div>

        <!-- Main Card -->
        <div class="discCalcCard">
            <!-- Mode Switcher Tabs -->
            <div class="discTabContainer">
                <button type="button" class="discTabBtn active" data-mode="standard">Standard Sale (% or $ Off)</button>
                <button type="button" class="discTabBtn" data-mode="stacked">Double / Stacked Discounts</button>
                <button type="button" class="discTabBtn" data-mode="bogo">Buy X, Get Y (BOGO Deals)</button>
            </div>

            <!-- Mode 1: Standard Sale -->
            <div id="viewStandard">
                <div class="discGrid">
                    <div class="discCol">
                        <div class="discColTitle">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                            Price & Discount Details
                        </div>

                        <div class="discField">
                            <label class="discLabel" for="origPrice">Original Tag / List Price</label>
                            <div class="discInputWrap">
                                <span class="discInputPrefix">$</span>
                                <input type="number" id="origPrice" class="discInput" value="120.00" min="0" step="any">
                            </div>
                            <div class="discSubLabel">Retail price before markdowns or coupons</div>
                        </div>

                        <div class="discField">
                            <label class="discLabel" for="discPercent">Discount Percentage (% Off)</label>
                            <div class="discInputWrap">
                                <input type="number" id="discPercent" class="discInput noPrefix hasSuffix" value="25" min="0" max="100" step="any">
                                <span class="discInputSuffix">%</span>
                            </div>
                            <div class="discPresetBar">
                                <button type="button" class="discPresetBtn" data-pct="10">10%</button>
                                <button type="button" class="discPresetBtn" data-pct="15">15%</button>
                                <button type="button" class="discPresetBtn" data-pct="20">20%</button>
                                <button type="button" class="discPresetBtn" data-pct="25">25%</button>
                                <button type="button" class="discPresetBtn" data-pct="30">30%</button>
                                <button type="button" class="discPresetBtn" data-pct="40">40%</button>
                                <button type="button" class="discPresetBtn" data-pct="50">50%</button>
                                <button type="button" class="discPresetBtn" data-pct="70">70%</button>
                            </div>
                        </div>
                    </div>

                    <div class="discCol">
                        <div class="discColTitle">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                            Tax & Quantity (Optional)
                        </div>

                        <div class="discField">
                            <label class="discLabel" for="itemQuantity">Quantity Purchased</label>
                            <div class="discInputWrap">
                                <input type="number" id="itemQuantity" class="discInput noPrefix hasSuffix" value="1" min="1" step="1">
                                <span class="discInputSuffix">items</span>
                            </div>
                            <div class="discSubLabel">Calculates cart total for multiple matching items</div>
                        </div>

                        <div class="discField">
                            <label class="discLabel" for="taxRate">Local Sales Tax / VAT (%)</label>
                            <div class="discInputWrap">
                                <input type="number" id="taxRate" class="discInput noPrefix hasSuffix" value="8.25" min="0" max="35" step="0.05">
                                <span class="discInputSuffix">%</span>
                            </div>
                            <div class="discSubLabel">Applied to discounted subtotal at checkout</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mode 2: Stacked Double Discount -->
            <div id="viewStacked" style="display: none;">
                <div class="discGrid">
                    <div class="discCol">
                        <div class="discColTitle">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                            Primary Sale Item
                        </div>

                        <div class="discField">
                            <label class="discLabel" for="stackPrice">Original List Price</label>
                            <div class="discInputWrap">
                                <span class="discInputPrefix">$</span>
                                <input type="number" id="stackPrice" class="discInput" value="200.00" min="0" step="any">
                            </div>
                        </div>

                        <div class="discField">
                            <label class="discLabel" for="stackDisc1">Primary Store Markdown (% Off)</label>
                            <div class="discInputWrap">
                                <input type="number" id="stackDisc1" class="discInput noPrefix hasSuffix" value="30" min="0" max="100" step="any">
                                <span class="discInputSuffix">%</span>
                            </div>
                            <div class="discSubLabel">First markdown (e.g. 30% storewide clearance)</div>
                        </div>
                    </div>

                    <div class="discCol">
                        <div class="discColTitle">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6366f1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M13 5v2"/><path d="M13 17v2"/><path d="M13 11v2"/></svg>
                            Secondary Coupon & Tax
                        </div>

                        <div class="discField">
                            <label class="discLabel" for="stackDisc2">Additional Coupon / Promo Code (% Off)</label>
                            <div class="discInputWrap">
                                <input type="number" id="stackDisc2" class="discInput noPrefix hasSuffix" value="15" min="0" max="100" step="any">
                                <span class="discInputSuffix">%</span>
                            </div>
                            <div class="discSubLabel">Applies on top of the already reduced sale price</div>
                        </div>

                        <div class="discField">
                            <label class="discLabel" for="stackTax">Sales Tax (%)</label>
                            <div class="discInputWrap">
                                <input type="number" id="stackTax" class="discInput noPrefix hasSuffix" value="7.00" min="0" step="any">
                                <span class="discInputSuffix">%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mode 3: BOGO Deal Analyzer -->
            <div id="viewBogo" style="display: none;">
                <div class="discGrid">
                    <div class="discCol">
                        <div class="discColTitle">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                            Promotional Buy / Get Quantities
                        </div>

                        <div class="discField">
                            <label class="discLabel" for="bogoUnitPrice">Unit Price Each</label>
                            <div class="discInputWrap">
                                <span class="discInputPrefix">$</span>
                                <input type="number" id="bogoUnitPrice" class="discInput" value="40.00" min="0" step="any">
                            </div>
                            <div class="discSubLabel">Regular list price per individual item</div>
                        </div>

                        <div class="discField">
                            <label class="discLabel" for="bogoBuyQty">Buy Quantity (Full Price)</label>
                            <div class="discInputWrap">
                                <input type="number" id="bogoBuyQty" class="discInput noPrefix hasSuffix" value="1" min="1" step="1">
                                <span class="discInputSuffix">item(s)</span>
                            </div>
                        </div>
                    </div>

                    <div class="discCol">
                        <div class="discColTitle">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#ec4899" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 12 20 22 4 22 4 12"/><rect x="2" y="7" width="20" height="5"/><line x1="12" y1="22" x2="12" y2="7"/><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"/><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/></svg>
                            Discounted / Free Units
                        </div>

                        <div class="discField">
                            <label class="discLabel" for="bogoGetQty">Get Quantity (Discounted)</label>
                            <div class="discInputWrap">
                                <input type="number" id="bogoGetQty" class="discInput noPrefix hasSuffix" value="1" min="1" step="1">
                                <span class="discInputSuffix">item(s)</span>
                            </div>
                        </div>

                        <div class="discField">
                            <label class="discLabel" for="bogoGetDisc">Discount on "Get" Units (%)</label>
                            <div class="discInputWrap">
                                <input type="number" id="bogoGetDisc" class="discInput noPrefix hasSuffix" value="50" min="0" max="100" step="5">
                                <span class="discInputSuffix">%</span>
                            </div>
                            <div class="discSubLabel">100% = Buy 1 Get 1 Free | 50% = Buy 1 Get 1 Half Off</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Results Showcase -->
            <div class="discResultBox">
                <div class="discResultHeader">
                    <span class="discResultTag" id="resTag">Final Checkout Total</span>
                    <span style="font-size: 13px; font-weight: 600; color: #047857;">After Savings &amp; Tax</span>
                </div>
                <div class="discResultBigVal" id="resPriceBig">$97.43</div>
                <div class="discResultSubText" id="resSummary">You save $30.00 (25.00% total savings)</div>
            </div>

            <!-- Summary Metric Cards -->
            <div class="discMetricsGrid">
                <div class="discMetricCard">
                    <div class="discMetricLabel">Total Money Saved</div>
                    <div class="discMetricVal" id="stMoneySaved" style="color: #059669;">$30.00</div>
                </div>
                <div class="discMetricCard">
                    <div class="discMetricLabel">Effective % Off</div>
                    <div class="discMetricVal" id="stEffectivePct" style="color: #0284c7;">25.00%</div>
                </div>
                <div class="discMetricCard">
                    <div class="discMetricLabel">Pre-Tax Subtotal</div>
                    <div class="discMetricVal" id="stPreTax">$90.00</div>
                </div>
                <div class="discMetricCard">
                    <div class="discMetricLabel" id="lblMetric4">Sales Tax Amount</div>
                    <div class="discMetricVal" id="stMetric4" style="color: #64748b;">$7.43</div>
                </div>
            </div>

            <!-- Detailed Savings Receipt Table -->
            <div class="discColTitle" style="margin-top: 10px; margin-bottom: 12px; border-bottom: none;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                Itemized Checkout &amp; Discount Breakdown
            </div>
            <div class="discTableWrap">
                <table class="discTable">
                    <thead>
                        <tr>
                            <th>Line Item</th>
                            <th>Unit Rate</th>
                            <th>Total Amount</th>
                            <th>Savings Impact</th>
                        </tr>
                    </thead>
                    <tbody id="discTableBody">
                        <!-- Populated by JS -->
                    </tbody>
                </table>
            </div>

            <div class="discActionBtns">
                <button type="button" class="discBtn discBtnReset" id="btnResetDisc">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 4px;"><path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M8 16H3v5"/></svg>
                    Reset Defaults
                </button>
            </div>
        </div>

        <!-- Comprehensive Editorial & Educational Guide -->
        <div class="discContentCard">
            <h2>How to Calculate Discounts: Shopping Guide & Formula Math</h2>
            <p>
                Whether calculating seasonal clearance prices, Black Friday doorbusters, or stacking online promo codes at checkout, knowing how discounts are calculated helps shoppers verify receipts and businesses set profitable promotional promotions.
            </p>

            <h2>Discount Formulas</h2>

            <h3>1. Standard Percentage Discount</h3>
            <div style="background: #f8fafc; padding: 14px 18px; border-left: 4px solid #059669; border-radius: 8px; margin-bottom: 16px; font-family: monospace; font-size: 14px;">
                Savings ($) = Original Price × (Discount % ÷ 100)<br>
                Sale Price ($) = Original Price - Savings = Original Price × (1 - Discount % ÷ 100)
            </div>

            <h3>2. The Truth About "Stacked" Double Discounts</h3>
            <p>
                A frequent consumer misconception occurs when a store advertises <strong>"Take 30% off, plus an extra 20% off with coupon"</strong>. Shoppers often assume this equals a 50% discount. In reality, the second discount applies to the <em>already reduced sale price</em>:
            </p>
            <ul>
                <li>Original Price: <strong>$100.00</strong></li>
                <li>After 30% markdown: <strong>$70.00</strong></li>
                <li>Extra 20% coupon on $70: $70 - ($70 × 0.20) = <strong>$56.00</strong></li>
                <li>Total actual savings: <strong>$44.00 (44% total discount)</strong>, NOT 50% ($50.00).</li>
            </ul>
            <div style="background: #f8fafc; padding: 14px 18px; border-left: 4px solid #6366f1; border-radius: 8px; margin-bottom: 16px; font-family: monospace; font-size: 14px;">
                Effective Stacked Discount = 1 - [(1 - Discount 1) × (1 - Discount 2)]
            </div>

            <h3>3. Buy-One-Get-One (BOGO) True Cost</h3>
            <p>
                BOGO promotions sound lucrative, but what is their effective savings rate across your cart?
            </p>
            <ul>
                <li><strong>Buy 1 Get 1 Free (BOGO Free):</strong> Pay for 1 item, get 2. Effective discount = <strong>50% off each item</strong>.</li>
                <li><strong>Buy 1 Get 1 50% Off:</strong> Pay 100% on item 1, 50% on item 2 (Total = 150% for 2 items = 75% average per item). Effective discount = <strong>25% off each item</strong>.</li>
                <li><strong>Buy 2 Get 1 Free:</strong> Pay for 2 items, get 3 (Total = 200% for 3 items = 66.67% average per item). Effective discount = <strong>33.33% off each item</strong>.</li>
            </ul>

            <h2>Frequently Asked Questions (FAQ)</h2>
            <div class="discFaqItem">
                <div class="discFaqQ">Is sales tax calculated before or after the discount?</div>
                <div class="discFaqA">
                    In almost all jurisdictions, sales tax is calculated on the <strong>discounted sale price (subtotal)</strong>, not the original retail price. However, manufacturer rebate coupons (reimbursed to the retailer by a manufacturer) may legally be taxed on the pre-coupon price in some US states.
                </div>
            </div>

            <div class="discFaqItem">
                <div class="discFaqQ">How do I quickly calculate a discount in my head?</div>
                <div class="discFaqA">
                    Move the decimal point one place to the left to find <strong>10%</strong>. For a 20% discount, double that number. For 15%, take 10% and add half of it. For 25%, divide the original price by 4.
                </div>
            </div>

            <div class="discFaqItem">
                <div class="discFaqQ">What is the difference between a cash discount and a trade discount?</div>
                <div class="discFaqA">
                    A <strong>trade discount</strong> is a price reduction given by a manufacturer or wholesaler to a retailer based on volume or catalog agreements. A <strong>cash discount</strong> (or early payment discount, like 2/10 net 30) is an incentive offered to buyers for paying their invoice within a specified number of days.
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let currSymbol = '$';
    let currentMode = 'standard'; // 'standard', 'stacked', 'bogo'

    // Elements
    const origPrice = document.getElementById('origPrice');
    const discPercent = document.getElementById('discPercent');
    const itemQuantity = document.getElementById('itemQuantity');
    const taxRate = document.getElementById('taxRate');

    const stackPrice = document.getElementById('stackPrice');
    const stackDisc1 = document.getElementById('stackDisc1');
    const stackDisc2 = document.getElementById('stackDisc2');
    const stackTax = document.getElementById('stackTax');

    const bogoUnitPrice = document.getElementById('bogoUnitPrice');
    const bogoBuyQty = document.getElementById('bogoBuyQty');
    const bogoGetQty = document.getElementById('bogoGetQty');
    const bogoGetDisc = document.getElementById('bogoGetDisc');

    const viewStandard = document.getElementById('viewStandard');
    const viewStacked = document.getElementById('viewStacked');
    const viewBogo = document.getElementById('viewBogo');

    const resTag = document.getElementById('resTag');
    const resPriceBig = document.getElementById('resPriceBig');
    const resSummary = document.getElementById('resSummary');

    const stMoneySaved = document.getElementById('stMoneySaved');
    const stEffectivePct = document.getElementById('stEffectivePct');
    const stPreTax = document.getElementById('stPreTax');
    const lblMetric4 = document.getElementById('lblMetric4');
    const stMetric4 = document.getElementById('stMetric4');

    const discTableBody = document.getElementById('discTableBody');
    const btnResetDisc = document.getElementById('btnResetDisc');

    // Currency Switcher
    const currPills = document.querySelectorAll('.discCurrPill');
    currPills.forEach(pill => {
        pill.addEventListener('click', function() {
            currPills.forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            currSymbol = this.getAttribute('data-symbol') || '$';
            document.querySelectorAll('.discInputPrefix').forEach(p => p.textContent = currSymbol);
            calculateDiscounts();
        });
    });

    // Tab Switcher
    const tabBtns = document.querySelectorAll('.discTabBtn');
    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            tabBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentMode = this.getAttribute('data-mode');

            if (currentMode === 'standard') {
                viewStandard.style.display = 'block';
                viewStacked.style.display = 'none';
                viewBogo.style.display = 'none';
                resTag.textContent = 'Final Checkout Total';
                lblMetric4.textContent = 'Sales Tax Amount';
            } else if (currentMode === 'stacked') {
                viewStandard.style.display = 'none';
                viewStacked.style.display = 'block';
                viewBogo.style.display = 'none';
                resTag.textContent = 'Double Discount Total';
                lblMetric4.textContent = 'Sales Tax Amount';
            } else if (currentMode === 'bogo') {
                viewStandard.style.display = 'none';
                viewStacked.style.display = 'none';
                viewBogo.style.display = 'block';
                resTag.textContent = 'Effective Promo Total';
                lblMetric4.textContent = 'Total Items in Cart';
            }
            calculateDiscounts();
        });
    });

    // Preset Buttons
    document.querySelectorAll('.discPresetBtn').forEach(btn => {
        btn.addEventListener('click', function() {
            discPercent.value = this.getAttribute('data-pct');
            calculateDiscounts();
        });
    });

    function fmt(val) {
        return currSymbol + parseFloat(val || 0).toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function calculateDiscounts() {
        discTableBody.innerHTML = '';

        if (currentMode === 'standard') {
            const price = Math.max(0, parseFloat(origPrice.value) || 0);
            const disc = Math.min(100, Math.max(0, parseFloat(discPercent.value) || 0));
            const qty = Math.max(1, parseInt(itemQuantity.value) || 1);
            const tax = Math.max(0, parseFloat(taxRate.value) || 0);

            const singleSavings = price * (disc / 100);
            const singleSale = price - singleSavings;

            const totalOriginal = price * qty;
            const totalSavings = singleSavings * qty;
            const subtotal = singleSale * qty;
            const taxAmount = subtotal * (tax / 100);
            const grandTotal = subtotal + taxAmount;

            resPriceBig.textContent = fmt(grandTotal);
            resSummary.textContent = `You save ${fmt(totalSavings)} (${disc.toFixed(2)}% total savings) across ${qty} item(s)`;

            stMoneySaved.textContent = fmt(totalSavings);
            stEffectivePct.textContent = disc.toFixed(2) + '%';
            stPreTax.textContent = fmt(subtotal);
            lblMetric4.textContent = 'Sales Tax Amount';
            stMetric4.textContent = fmt(taxAmount);

            discTableBody.innerHTML = `
                <tr>
                    <td><strong>Original Retail Value</strong></td>
                    <td>${fmt(price)}</td>
                    <td>${fmt(totalOriginal)}</td>
                    <td>Regular Price</td>
                </tr>
                <tr>
                    <td>Store Markdown (${disc.toFixed(2)}% Off)</td>
                    <td style="color: #059669;">-${fmt(singleSavings)}</td>
                    <td style="color: #059669;">-${fmt(totalSavings)}</td>
                    <td style="color: #059669;">Save ${disc.toFixed(1)}%</td>
                </tr>
                <tr style="background: #f8fafc; font-weight: 700;">
                    <td>Discounted Subtotal</td>
                    <td>${fmt(singleSale)}</td>
                    <td>${fmt(subtotal)}</td>
                    <td>Net Pre-Tax</td>
                </tr>
                <tr>
                    <td>Estimated Sales Tax (${tax.toFixed(2)}%)</td>
                    <td>—</td>
                    <td style="color: #64748b;">+${fmt(taxAmount)}</td>
                    <td>Taxable Subtotal</td>
                </tr>
                <tr style="background: #ecfdf5; font-weight: 800;">
                    <td style="color: #059669;">Final Checkout Total</td>
                    <td style="color: #059669;">${fmt(grandTotal / qty)} / item</td>
                    <td style="color: #059669;">${fmt(grandTotal)}</td>
                    <td style="color: #059669;">Total Due</td>
                </tr>
            `;

        } else if (currentMode === 'stacked') {
            const price = Math.max(0, parseFloat(stackPrice.value) || 0);
            const d1 = Math.min(100, Math.max(0, parseFloat(stackDisc1.value) || 0));
            const d2 = Math.min(100, Math.max(0, parseFloat(stackDisc2.value) || 0));
            const tax = Math.max(0, parseFloat(stackTax.value) || 0);

            const priceAfterD1 = price * (1 - (d1 / 100));
            const savingsD1 = price - priceAfterD1;

            const priceAfterD2 = priceAfterD1 * (1 - (d2 / 100));
            const savingsD2 = priceAfterD1 - priceAfterD2;

            const totalSavings = savingsD1 + savingsD2;
            const effectivePct = price > 0 ? (totalSavings / price) * 100 : 0;
            const taxAmount = priceAfterD2 * (tax / 100);
            const finalTotal = priceAfterD2 + taxAmount;

            resPriceBig.textContent = fmt(finalTotal);
            resSummary.textContent = `You save ${fmt(totalSavings)} (${effectivePct.toFixed(2)}% effective total discount)`;

            stMoneySaved.textContent = fmt(totalSavings);
            stEffectivePct.textContent = effectivePct.toFixed(2) + '%';
            stPreTax.textContent = fmt(priceAfterD2);
            lblMetric4.textContent = 'Sales Tax Amount';
            stMetric4.textContent = fmt(taxAmount);

            discTableBody.innerHTML = `
                <tr>
                    <td><strong>Original List Price</strong></td>
                    <td>—</td>
                    <td>${fmt(price)}</td>
                    <td>100.00%</td>
                </tr>
                <tr>
                    <td>Primary Store Markdown (${d1.toFixed(1)}% Off)</td>
                    <td>—</td>
                    <td style="color: #059669;">-${fmt(savingsD1)}</td>
                    <td>Price becomes ${fmt(priceAfterD1)}</td>
                </tr>
                <tr>
                    <td>Stacked Promo Code (${d2.toFixed(1)}% Off)</td>
                    <td>—</td>
                    <td style="color: #059669;">-${fmt(savingsD2)}</td>
                    <td>Calculated on ${fmt(priceAfterD1)}</td>
                </tr>
                <tr style="background: #f8fafc; font-weight: 700;">
                    <td>Pre-Tax Subtotal</td>
                    <td>—</td>
                    <td>${fmt(priceAfterD2)}</td>
                    <td>${effectivePct.toFixed(2)}% Net Off</td>
                </tr>
                <tr>
                    <td>Sales Tax (${tax.toFixed(2)}%)</td>
                    <td>—</td>
                    <td style="color: #64748b;">+${fmt(taxAmount)}</td>
                    <td>Added at Checkout</td>
                </tr>
                <tr style="background: #ecfdf5; font-weight: 800;">
                    <td style="color: #059669;">Final Out-of-Pocket Price</td>
                    <td>—</td>
                    <td style="color: #059669;">${fmt(finalTotal)}</td>
                    <td style="color: #059669;">${fmt(totalSavings)} Total Savings</td>
                </tr>
            `;

        } else if (currentMode === 'bogo') {
            const unit = Math.max(0, parseFloat(bogoUnitPrice.value) || 0);
            const buyQ = Math.max(1, parseInt(bogoBuyQty.value) || 1);
            const getQ = Math.max(1, parseInt(bogoGetQty.value) || 1);
            const getDisc = Math.min(100, Math.max(0, parseFloat(bogoGetDisc.value) || 0));

            const totalItems = buyQ + getQ;
            const regularTotal = totalItems * unit;

            const buyCost = buyQ * unit;
            const getCost = getQ * unit * (1 - (getDisc / 100));
            const promoSubtotal = buyCost + getCost;
            const totalSavings = regularTotal - promoSubtotal;
            const effectivePct = regularTotal > 0 ? (totalSavings / regularTotal) * 100 : 0;
            const pricePerItem = totalItems > 0 ? promoSubtotal / totalItems : 0;

            resPriceBig.textContent = fmt(promoSubtotal);
            resSummary.textContent = `Effective unit price: ${fmt(pricePerItem)} each across ${totalItems} items (${effectivePct.toFixed(2)}% total savings)`;

            stMoneySaved.textContent = fmt(totalSavings);
            stEffectivePct.textContent = effectivePct.toFixed(2) + '%';
            stPreTax.textContent = fmt(promoSubtotal);
            lblMetric4.textContent = 'Total Items in Cart';
            stMetric4.textContent = `${totalItems} items`;

            discTableBody.innerHTML = `
                <tr>
                    <td>Full Price Items (${buyQ} &times; ${fmt(unit)})</td>
                    <td>${fmt(unit)}</td>
                    <td>${fmt(buyCost)}</td>
                    <td>Paid in Full</td>
                </tr>
                <tr>
                    <td>Promo "Get" Items (${getQ} &times; ${getDisc}% Off)</td>
                    <td style="color: #059669;">${fmt(unit * (1 - getDisc / 100))}</td>
                    <td style="color: #059669;">${fmt(getCost)}</td>
                    <td style="color: #059669;">Saved ${fmt(getQ * unit * (getDisc / 100))}</td>
                </tr>
                <tr style="background: #f8fafc; font-weight: 700;">
                    <td>Standard Combined Value</td>
                    <td>${fmt(unit)}</td>
                    <td>${fmt(regularTotal)}</td>
                    <td>Regular Retail</td>
                </tr>
                <tr style="background: #ecfdf5; font-weight: 800;">
                    <td style="color: #059669;">Total BOGO Cart Price</td>
                    <td style="color: #059669;">${fmt(pricePerItem)} avg</td>
                    <td style="color: #059669;">${fmt(promoSubtotal)}</td>
                    <td style="color: #059669;">Save ${fmt(totalSavings)} (${effectivePct.toFixed(1)}%)</td>
                </tr>
            `;
        }
    }

    const allInputs = [origPrice, discPercent, itemQuantity, taxRate, stackPrice, stackDisc1, stackDisc2, stackTax, bogoUnitPrice, bogoBuyQty, bogoGetQty, bogoGetDisc];
    allInputs.forEach(el => {
        el.addEventListener('input', calculateDiscounts);
        el.addEventListener('change', calculateDiscounts);
    });

    btnResetDisc.addEventListener('click', function() {
        origPrice.value = 120.00;
        discPercent.value = 25;
        itemQuantity.value = 1;
        taxRate.value = 8.25;
        stackPrice.value = 200.00;
        stackDisc1.value = 30;
        stackDisc2.value = 15;
        stackTax.value = 7.00;
        bogoUnitPrice.value = 40.00;
        bogoBuyQty.value = 1;
        bogoGetQty.value = 1;
        bogoGetDisc.value = 50;
        calculateDiscounts();
    });

    calculateDiscounts();
});
</script>
@endsection