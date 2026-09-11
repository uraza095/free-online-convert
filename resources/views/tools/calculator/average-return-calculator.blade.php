@extends('layouts.app', ['title' => 'Average Return Calculator - Arithmetic vs. Geometric CAGR Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .avgRetWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .avgRetHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .avgRetBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(14, 165, 233, 0.15) 0%, rgba(2, 132, 199, 0.15) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .avgRetTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .avgRetSub {
        font-size: 15px;
        color: #64748b;
        max-width: 720px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .avgRetCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Currency selector pill bar */
    .avgRetCurrBar {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .avgRetCurrPill {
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
    .avgRetCurrPill.active {
        background: #0284c7;
        color: #ffffff;
        border-color: #0284c7;
    }

    /* Mode selector tabs */
    .avgRetTabContainer {
        display: flex;
        justify-content: center;
        gap: 8px;
        margin-bottom: 24px;
        background: #f8fafc;
        padding: 6px;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
    }
    .avgRetTabBtn {
        flex: 1;
        padding: 10px 18px;
        border: none;
        border-radius: 10px;
        background: transparent;
        color: #64748b;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.2s ease;
        text-align: center;
    }
    .avgRetTabBtn.active {
        background: #ffffff;
        color: #0284c7;
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.12);
    }

    /* Grid Layout */
    .avgRetGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .avgRetCol {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
    }
    .avgRetColTitle {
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

    .avgRetField {
        margin-bottom: 16px;
    }
    .avgRetField:last-child {
        margin-bottom: 0;
    }
    .avgRetLabel {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 6px;
    }
    .avgRetSubLabel {
        font-size: 11px;
        color: #64748b;
        margin-top: 3px;
    }
    .avgRetInputWrap {
        position: relative;
        display: flex;
        align-items: center;
    }
    .avgRetInputPrefix {
        position: absolute;
        left: 14px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }
    .avgRetInputSuffix {
        position: absolute;
        right: 14px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }
    .avgRetInput {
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
    .avgRetInput.noPrefix {
        padding-left: 14px;
    }
    .avgRetInput.hasSuffix {
        padding-right: 48px;
    }
    .avgRetInput:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    /* Annual Return Dynamic Rows */
    .retYearRow {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 10px;
    }
    .retYearTag {
        width: 80px;
        font-size: 13px;
        font-weight: 700;
        color: #475569;
    }
    .retYearBtnRemove {
        background: #fee2e2;
        color: #dc2626;
        border: none;
        border-radius: 8px;
        width: 32px;
        height: 36px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
    }
    .retYearBtnRemove:hover {
        background: #fecaca;
    }
    .btnAddYear {
        background: #e0f2fe;
        color: #0284c7;
        border: 1px dashed #0284c7;
        padding: 8px 16px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 13px;
        cursor: pointer;
        width: 100%;
        text-align: center;
        margin-top: 8px;
        transition: all 0.15s ease;
    }
    .btnAddYear:hover {
        background: #bae6fd;
    }

    /* Results Showcase */
    .avgRetResultBox {
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 24px;
        background: #f0f9ff;
        border: 1px solid #bae6fd;
        transition: all 0.2s ease;
    }
    .avgRetResultHeader {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
        flex-wrap: wrap;
        gap: 10px;
    }
    .avgRetResultTag {
        font-size: 12.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 6px 14px;
        border-radius: 99px;
        background: #e0f2fe;
        color: #0369a1;
    }
    .avgRetBigVal {
        font-size: 38px;
        font-weight: 900;
        color: #0f172a;
        line-height: 1.1;
    }
    .avgRetResultSubText {
        font-size: 14px;
        color: #0284c7;
        margin-top: 4px;
        font-weight: 500;
    }

    /* Summary Metrics Grid */
    .avgRetMetricsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .avgRetMetricCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .avgRetMetricLabel {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-bottom: 6px;
    }
    .avgRetMetricVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
    }

    /* Schedule / Timeline Table */
    .avgRetTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #ffffff;
        margin-bottom: 24px;
    }
    .avgRetTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        min-width: 600px;
    }
    .avgRetTable th, .avgRetTable td {
        padding: 11px 14px;
        border-bottom: 1px solid #f1f5f9;
    }
    .avgRetTable th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        text-align: right;
    }
    .avgRetTable th:first-child, .avgRetTable td:first-child {
        text-align: left;
    }
    .avgRetTable td {
        text-align: right;
        font-variant-numeric: tabular-nums;
        color: #1e293b;
    }
    .avgRetTable tr:hover {
        background: #f8fafc;
    }
    .avgRetTable tfoot td {
        font-weight: 800;
        background: #f8fafc;
        border-top: 2px solid #cbd5e1;
        border-bottom: none;
    }

    .avgRetActionBtns {
        display: flex;
        gap: 12px;
        justify-content: center;
        margin-top: 20px;
    }
    .avgRetBtn {
        padding: 10px 22px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        border: none;
        transition: all 0.15s ease;
    }
    .avgRetBtnReset {
        background: #e2e8f0;
        color: #334155;
    }
    .avgRetBtnReset:hover {
        background: #cbd5e1;
    }

    /* Content & Guide */
    .avgRetContentCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 32px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
        color: #334155;
        line-height: 1.7;
    }
    .avgRetContentCard h2 {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        margin: 28px 0 12px 0;
    }
    .avgRetContentCard h2:first-child {
        margin-top: 0;
    }
    .avgRetContentCard h3 {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin: 20px 0 8px 0;
    }
    .avgRetContentCard p {
        margin-bottom: 16px;
        color: #475569;
    }
    .avgRetContentCard ul, .avgRetContentCard ol {
        margin-bottom: 16px;
        padding-left: 20px;
    }
    .avgRetContentCard li {
        margin-bottom: 8px;
    }

    /* FAQ accordion */
    .avgRetFaqItem {
        border-bottom: 1px solid #e2e8f0;
        padding: 16px 0;
    }
    .avgRetFaqItem:last-child {
        border-bottom: none;
    }
    .avgRetFaqQ {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .avgRetFaqA {
        margin-top: 10px;
        color: #475569;
        font-size: 14.5px;
        line-height: 1.6;
    }
</style>

<div class="container py-4">
    <div class="avgRetWrap">
        <!-- Header -->
        <div class="avgRetHeader">
            <span class="avgRetBadge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
                Portfolio Performance & Growth
            </span>
            <h1 class="avgRetTitle">Average Return Calculator</h1>
            <p class="avgRetSub">
                Calculate Compound Annual Growth Rate (CAGR / Geometric Mean), Arithmetic Average Return, total cumulative percentage gain, and inflation-adjusted real returns across multiple investment years.
            </p>
        </div>

        <!-- Currency Selector -->
        <div class="avgRetCurrBar">
            <span style="font-size: 13px; font-weight: 700; color: #64748b;">Currency:</span>
            <button type="button" class="avgRetCurrPill active" data-symbol="$" data-code="USD">$ USD</button>
            <button type="button" class="avgRetCurrPill" data-symbol="€" data-code="EUR">€ EUR</button>
            <button type="button" class="avgRetCurrPill" data-symbol="£" data-code="GBP">£ GBP</button>
            <button type="button" class="avgRetCurrPill" data-symbol="₹" data-code="INR">₹ INR</button>
            <button type="button" class="avgRetCurrPill" data-symbol="C$" data-code="CAD">C$ CAD</button>
            <button type="button" class="avgRetCurrPill" data-symbol="A$" data-code="AUD">A$ AUD</button>
        </div>

        <!-- Main Card -->
        <div class="avgRetCard">
            <!-- Mode Switcher Tabs -->
            <div class="avgRetTabContainer">
                <button type="button" class="avgRetTabBtn active" id="tabModeAnnual">Annual Percentage Returns (Series)</button>
                <button type="button" class="avgRetTabBtn" id="tabModeStartEnd">Starting & Ending Balances</button>
            </div>

            <div class="avgRetGrid">
                <!-- Col 1: Portfolio Capital Parameters -->
                <div class="avgRetCol">
                    <div class="avgRetColTitle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 18V6"/></svg>
                        Investment Capital
                    </div>

                    <div class="avgRetField">
                        <label class="avgRetLabel" for="initialPrincipal">Starting Portfolio Principal</label>
                        <div class="avgRetInputWrap">
                            <span class="avgRetInputPrefix">$</span>
                            <input type="number" id="initialPrincipal" class="avgRetInput" value="10000" min="100" step="500">
                        </div>
                        <div class="avgRetSubLabel">Initial lump-sum invested at the beginning of Year 1</div>
                    </div>

                    <!-- End Balance Mode Inputs (Shown only in StartEnd mode) -->
                    <div id="fieldsStartEndMode" style="display: none;">
                        <div class="avgRetField">
                            <label class="avgRetLabel" for="finalBalance">Ending Portfolio Value</label>
                            <div class="avgRetInputWrap">
                                <span class="avgRetInputPrefix">$</span>
                                <input type="number" id="finalBalance" class="avgRetInput" value="16105" min="1" step="500">
                            </div>
                            <div class="avgRetSubLabel">Total liquidated or current portfolio valuation</div>
                        </div>

                        <div class="avgRetField">
                            <label class="avgRetLabel" for="holdingYears">Holding Period (Years)</label>
                            <div class="avgRetInputWrap">
                                <input type="number" id="holdingYears" class="avgRetInput noPrefix hasSuffix" value="5" min="0.5" max="50" step="0.5">
                                <span class="avgRetInputSuffix">yrs</span>
                            </div>
                            <div class="avgRetSubLabel">Number of years elapsed between start and end</div>
                        </div>
                    </div>

                    <div class="avgRetField">
                        <label class="avgRetLabel" for="inflationRate">Expected Annual Inflation Rate</label>
                        <div class="avgRetInputWrap">
                            <input type="number" id="inflationRate" class="avgRetInput noPrefix hasSuffix" value="2.5" min="0" max="25" step="0.1">
                            <span class="avgRetInputSuffix">%</span>
                        </div>
                        <div class="avgRetSubLabel">Used to calculate real purchasing power return via the Fisher Equation</div>
                    </div>
                </div>

                <!-- Col 2: Annual Return Sequence (Series Mode) -->
                <div class="avgRetCol" id="colAnnualReturns">
                    <div class="avgRetColTitle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        Annual Returns (%) by Year
                    </div>

                    <div id="annualReturnList">
                        <!-- Populated with Year rows -->
                    </div>

                    <button type="button" class="btnAddYear" id="btnAddYearRow">
                        + Add Next Year (Year <span id="lblNextYear">6</span>)
                    </button>
                    <div class="avgRetSubLabel" style="margin-top: 8px;">Enter positive or negative percentage gains per calendar year</div>
                </div>
            </div>

            <!-- Results Showcase -->
            <div class="avgRetResultBox">
                <div class="avgRetResultHeader">
                    <span class="avgRetResultTag" id="resTag">Geometric Return (CAGR)</span>
                    <span style="font-size: 13px; font-weight: 600; color: #0284c7;">True Annual Compound Yield</span>
                </div>
                <div class="avgRetBigVal" id="resCAGR">10.01%</div>
                <div class="avgRetResultSubText" id="resSubText">Actual compound annual growth rate taking sequence of returns into account.</div>
            </div>

            <!-- Summary Metric Cards -->
            <div class="avgRetMetricsGrid">
                <div class="avgRetMetricCard">
                    <div class="avgRetMetricLabel">Arithmetic Average</div>
                    <div class="avgRetMetricVal" id="metricArithmetic">10.60%</div>
                </div>
                <div class="avgRetMetricCard">
                    <div class="avgRetMetricLabel">Total Cumulative Return</div>
                    <div class="avgRetMetricVal" id="metricCumulative">+61.05%</div>
                </div>
                <div class="avgRetMetricCard">
                    <div class="avgRetMetricLabel">Final Portfolio Value</div>
                    <div class="avgRetMetricVal" id="metricFinalVal">$16,105.10</div>
                </div>
                <div class="avgRetMetricCard">
                    <div class="avgRetMetricLabel">Real Return (After Inflation)</div>
                    <div class="avgRetMetricVal" id="metricRealCAGR">7.33%</div>
                </div>
            </div>

            <!-- Annual Breakdown Table -->
            <div class="avgRetColTitle" style="margin-top: 10px; margin-bottom: 12px; border-bottom: none;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                Year-by-Year Growth Progression
            </div>
            <div class="avgRetTableWrap">
                <table class="avgRetTable">
                    <thead>
                        <tr>
                            <th>Year</th>
                            <th>Starting Value</th>
                            <th>Annual Return</th>
                            <th>Dollar Gain / Loss</th>
                            <th>Ending Balance</th>
                        </tr>
                    </thead>
                    <tbody id="avgRetTableBody">
                        <!-- Populated by JavaScript -->
                    </tbody>
                    <tfoot>
                        <tr>
                            <td>Total Summary</td>
                            <td id="tfootStartPrincipal">$10,000.00</td>
                            <td id="tfootCumulativePct">+61.05%</td>
                            <td id="tfootTotalGain" style="color: #10b981;">+$6,105.10</td>
                            <td id="tfootFinalBal">$16,105.10</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="avgRetActionBtns">
                <button type="button" class="avgRetBtn avgRetBtnReset" id="btnResetAvgRet">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 4px;"><path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M8 16H3v5"/></svg>
                    Reset Example
                </button>
            </div>
        </div>

        <!-- Comprehensive Editorial & Educational Guide -->
        <div class="avgRetContentCard">
            <h2>Understanding Average Returns: Arithmetic Mean vs. Geometric Mean (CAGR)</h2>
            <p>
                In financial analysis and wealth management, calculating the performance of an investment portfolio or stock over multiple years often leads to confusion between the <strong>Arithmetic Average</strong> and the <strong>Geometric Mean (CAGR)</strong>. While mutual fund advertising and quick back-of-the-envelope calculations commonly cite arithmetic averages, the geometric mean is the only mathematically sound metric representing your true compounded dollar growth.
            </p>

            <h2>The Volatility Drag: Why Math Tricks the Intuition</h2>
            <p>
                Consider a classic financial trap: You invest $10,000. In Year 1, your portfolio surges <strong>+50%</strong> (your balance becomes $15,000). In Year 2, the market crashes <strong>-50%</strong> (your balance plummets to $7,500).
            </p>
            <ul>
                <li><strong>Arithmetic Average:</strong> (+50% - 50%) ÷ 2 = <strong>0.00%</strong> (Sounds like you broke even).</li>
                <li><strong>Real Reality:</strong> You started with $10,000 and now have $7,500—a net loss of <strong>-$2,500 (-25%)</strong>.</li>
                <li><strong>Geometric Mean / CAGR:</strong> \(\sqrt{(1 + 0.50) \times (1 - 0.50)} - 1 = \sqrt{0.75} - 1 = \mathbf{-13.40\%}\) per year.</li>
            </ul>
            <p>
                This phenomenon is known as <em>volatility drag</em>: negative percentage drops require much larger percentage gains to recover (a 50% drop requires a 100% gain just to break even).
            </p>

            <h2>Formulas Explained</h2>

            <h3>1. Compound Annual Growth Rate (CAGR / Geometric Mean)</h3>
            <div style="background: #f8fafc; padding: 14px 18px; border-left: 4px solid #0284c7; border-radius: 8px; margin-bottom: 16px; font-family: monospace; font-size: 14px;">
                CAGR = [ (Ending Balance ÷ Starting Principal) ^ (1 ÷ N) ] - 1
            </div>
            <p>
                Or when computed from an annual percentage sequence:
            </p>
            <div style="background: #f8fafc; padding: 14px 18px; border-left: 4px solid #0284c7; border-radius: 8px; margin-bottom: 16px; font-family: monospace; font-size: 14px;">
                Geometric Return = [ (1 + R1) × (1 + R2) × ... × (1 + Rn) ] ^ (1 ÷ n) - 1
            </div>

            <h3>2. Arithmetic Average Return</h3>
            <div style="background: #f8fafc; padding: 14px 18px; border-left: 4px solid #64748b; border-radius: 8px; margin-bottom: 16px; font-family: monospace; font-size: 14px;">
                Arithmetic Mean = (R1 + R2 + ... + Rn) ÷ n
            </div>
            <p>
                The arithmetic mean is useful in modern portfolio theory and CAPM for estimating the expected return of a single future random period, but it should <em>never</em> be used to measure compound past performance.
            </p>

            <h3>3. Real Return (Inflation-Adjusted via Fisher Equation)</h3>
            <div style="background: #f8fafc; padding: 14px 18px; border-left: 4px solid #10b981; border-radius: 8px; margin-bottom: 16px; font-family: monospace; font-size: 14px;">
                Real CAGR = [ (1 + Nominal CAGR) ÷ (1 + Inflation Rate) ] - 1
            </div>

            <h2>Frequently Asked Questions (FAQ)</h2>
            <div class="avgRetFaqItem">
                <div class="avgRetFaqQ">Which is higher: Arithmetic or Geometric Average?</div>
                <div class="avgRetFaqA">
                    The arithmetic mean will always be greater than or equal to the geometric mean. They are only equal if the return is identical every single year (zero volatility). The greater the variance in annual returns, the wider the gap between the arithmetic and geometric averages.
                </div>
            </div>

            <div class="avgRetFaqItem">
                <div class="avgRetFaqQ">What is the S&P 500 historical average return?</div>
                <div class="avgRetFaqA">
                    Historically over the last century, the S&P 500 has generated an arithmetic average annual return of approximately <strong>11.5% to 12%</strong>, but its compound annual growth rate (CAGR) is approximately <strong>10.2% to 10.5%</strong> nominal, or roughly <strong>7.0% to 7.3%</strong> real (adjusted for inflation).
                </div>
            </div>

            <div class="avgRetFaqItem">
                <div class="avgRetFaqQ">Does CAGR account for interim deposits or withdrawals?</div>
                <div class="avgRetFaqA">
                    CAGR assumes a single lump-sum deposit at time zero and no intermediate contributions or withdrawals. If you regularly dollar-cost average or withdraw funds, you should use the <strong>Internal Rate of Return (IRR)</strong> or <strong>Money-Weighted Rate of Return (MWRR)</strong>.
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let currSymbol = '$';
    let currentMode = 'annual'; // 'annual' or 'start-end'
    let returnYears = [15, -8, 22, 12, 10]; // Default 5-year illustrative sequence

    // Elements
    const tabModeAnnual = document.getElementById('tabModeAnnual');
    const tabModeStartEnd = document.getElementById('tabModeStartEnd');
    const initialPrincipal = document.getElementById('initialPrincipal');
    const finalBalance = document.getElementById('finalBalance');
    const holdingYears = document.getElementById('holdingYears');
    const inflationRate = document.getElementById('inflationRate');

    const fieldsStartEndMode = document.getElementById('fieldsStartEndMode');
    const colAnnualReturns = document.getElementById('colAnnualReturns');
    const annualReturnList = document.getElementById('annualReturnList');
    const btnAddYearRow = document.getElementById('btnAddYearRow');
    const lblNextYear = document.getElementById('lblNextYear');

    const resCAGR = document.getElementById('resCAGR');
    const resSubText = document.getElementById('resSubText');
    const resTag = document.getElementById('resTag');

    const metricArithmetic = document.getElementById('metricArithmetic');
    const metricCumulative = document.getElementById('metricCumulative');
    const metricFinalVal = document.getElementById('metricFinalVal');
    const metricRealCAGR = document.getElementById('metricRealCAGR');

    const avgRetTableBody = document.getElementById('avgRetTableBody');
    const tfootStartPrincipal = document.getElementById('tfootStartPrincipal');
    const tfootCumulativePct = document.getElementById('tfootCumulativePct');
    const tfootTotalGain = document.getElementById('tfootTotalGain');
    const tfootFinalBal = document.getElementById('tfootFinalBal');

    const btnResetAvgRet = document.getElementById('btnResetAvgRet');

    // Currency Switcher
    const currPills = document.querySelectorAll('.avgRetCurrPill');
    currPills.forEach(pill => {
        pill.addEventListener('click', function() {
            currPills.forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            currSymbol = this.getAttribute('data-symbol') || '$';
            document.querySelectorAll('.avgRetInputPrefix').forEach(p => p.textContent = currSymbol);
            calculateAverageReturn();
        });
    });

    // Tab Mode Switcher
    tabModeAnnual.addEventListener('click', function() {
        tabModeAnnual.classList.add('active');
        tabModeStartEnd.classList.remove('active');
        currentMode = 'annual';
        fieldsStartEndMode.style.display = 'none';
        colAnnualReturns.style.display = 'block';
        resTag.textContent = 'Geometric Return (CAGR)';
        calculateAverageReturn();
    });

    tabModeStartEnd.addEventListener('click', function() {
        tabModeStartEnd.classList.add('active');
        tabModeAnnual.classList.remove('active');
        currentMode = 'start-end';
        fieldsStartEndMode.style.display = 'block';
        colAnnualReturns.style.display = 'none';
        resTag.textContent = 'Compound Annual Growth Rate (CAGR)';
        calculateAverageReturn();
    });

    function fmt(val) {
        return currSymbol + parseFloat(val || 0).toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function renderYearInputs() {
        annualReturnList.innerHTML = '';
        returnYears.forEach((pct, idx) => {
            const row = document.createElement('div');
            row.className = 'retYearRow';
            row.innerHTML = `
                <div class="retYearTag">Year ${idx + 1}</div>
                <div class="avgRetInputWrap" style="flex: 1;">
                    <input type="number" class="avgRetInput noPrefix hasSuffix inpYearRet" data-index="${idx}" value="${pct}" step="0.1">
                    <span class="avgRetInputSuffix">%</span>
                </div>
                ${returnYears.length > 2 ? `<button type="button" class="retYearBtnRemove" data-remove="${idx}" title="Remove Year">×</button>` : ''}
            `;
            annualReturnList.appendChild(row);
        });

        lblNextYear.textContent = returnYears.length + 1;

        // Add listeners to new inputs
        document.querySelectorAll('.inpYearRet').forEach(inp => {
            inp.addEventListener('input', function() {
                const i = parseInt(this.getAttribute('data-index'));
                returnYears[i] = parseFloat(this.value) || 0;
                calculateAverageReturn();
            });
        });

        document.querySelectorAll('.retYearBtnRemove').forEach(btn => {
            btn.addEventListener('click', function() {
                const i = parseInt(this.getAttribute('data-remove'));
                returnYears.splice(i, 1);
                renderYearInputs();
                calculateAverageReturn();
            });
        });
    }

    btnAddYearRow.addEventListener('click', function() {
        if (returnYears.length < 30) {
            returnYears.push(10.0);
            renderYearInputs();
            calculateAverageReturn();
        }
    });

    function calculateAverageReturn() {
        const principal = Math.max(1, parseFloat(initialPrincipal.value) || 10000);
        const inflation = Math.max(0, parseFloat(inflationRate.value) || 0) / 100;

        avgRetTableBody.innerHTML = '';
        tfootStartPrincipal.textContent = fmt(principal);

        if (currentMode === 'annual') {
            const n = returnYears.length;
            let currentBal = principal;
            let sumRates = 0;
            let productMultiplier = 1.0;

            for (let i = 0; i < n; i++) {
                const r = returnYears[i] / 100;
                sumRates += returnYears[i];
                productMultiplier *= (1 + r);

                const startBal = currentBal;
                const dollarGain = startBal * r;
                const endBal = startBal + dollarGain;

                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>Year ${i + 1}</td>
                    <td>${fmt(startBal)}</td>
                    <td style="color: ${r >= 0 ? '#10b981' : '#ef4444'}; font-weight: 700;">
                        ${r >= 0 ? '+' : ''}${returnYears[i].toFixed(2)}%
                    </td>
                    <td style="color: ${dollarGain >= 0 ? '#10b981' : '#ef4444'};">
                        ${dollarGain >= 0 ? '+' : ''}${fmt(dollarGain)}
                    </td>
                    <td style="font-weight: 700;">${fmt(endBal)}</td>
                `;
                avgRetTableBody.appendChild(tr);
                currentBal = endBal;
            }

            const arithmeticMean = sumRates / n;
            const cagr = (Math.pow(productMultiplier, 1 / n) - 1) * 100;
            const cumulativeReturn = (productMultiplier - 1) * 100;
            const totalDollarGain = currentBal - principal;
            const realCagr = (( (1 + cagr / 100) / (1 + inflation) ) - 1) * 100;

            resCAGR.textContent = (cagr >= 0 ? '' : '') + cagr.toFixed(2) + '%';
            resSubText.textContent = `True compound annual growth across ${n} years. Cumulative gain: ${cumulativeReturn >= 0 ? '+' : ''}${cumulativeReturn.toFixed(2)}%.`;

            metricArithmetic.textContent = (arithmeticMean >= 0 ? '+' : '') + arithmeticMean.toFixed(2) + '%';
            metricCumulative.textContent = (cumulativeReturn >= 0 ? '+' : '') + cumulativeReturn.toFixed(2) + '%';
            metricFinalVal.textContent = fmt(currentBal);
            metricRealCAGR.textContent = (realCagr >= 0 ? '+' : '') + realCagr.toFixed(2) + '%';

            tfootCumulativePct.textContent = (cumulativeReturn >= 0 ? '+' : '') + cumulativeReturn.toFixed(2) + '%';
            tfootTotalGain.textContent = (totalDollarGain >= 0 ? '+' : '') + fmt(totalDollarGain);
            tfootTotalGain.style.color = totalDollarGain >= 0 ? '#10b981' : '#ef4444';
            tfootFinalBal.textContent = fmt(currentBal);

        } else {
            // Start & End Balance Mode
            const endBal = Math.max(0.01, parseFloat(finalBalance.value) || principal);
            const years = Math.max(0.1, parseFloat(holdingYears.value) || 1);

            const totalRatio = endBal / principal;
            const cagr = (Math.pow(totalRatio, 1 / years) - 1) * 100;
            const cumulativeReturn = (totalRatio - 1) * 100;
            const totalDollarGain = endBal - principal;
            const realCagr = (( (1 + cagr / 100) / (1 + inflation) ) - 1) * 100;

            resCAGR.textContent = (cagr >= 0 ? '' : '') + cagr.toFixed(2) + '%';
            resSubText.textContent = `Compound growth from ${fmt(principal)} to ${fmt(endBal)} over ${years} years.`;

            metricArithmetic.textContent = (cumulativeReturn / years).toFixed(2) + '%';
            metricCumulative.textContent = (cumulativeReturn >= 0 ? '+' : '') + cumulativeReturn.toFixed(2) + '%';
            metricFinalVal.textContent = fmt(endBal);
            metricRealCAGR.textContent = (realCagr >= 0 ? '+' : '') + realCagr.toFixed(2) + '%';

            // Generate representative year-by-year compounding progression
            const numYears = Math.min(30, Math.ceil(years));
            let cur = principal;
            const annRate = cagr / 100;

            for (let i = 1; i <= numYears; i++) {
                const s = cur;
                let e = (i === numYears) ? endBal : s * (1 + annRate);
                const g = e - s;

                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>Year ${i}</td>
                    <td>${fmt(s)}</td>
                    <td style="color: ${cagr >= 0 ? '#10b981' : '#ef4444'}; font-weight: 700;">
                        ${cagr >= 0 ? '+' : ''}${cagr.toFixed(2)}%
                    </td>
                    <td style="color: ${g >= 0 ? '#10b981' : '#ef4444'};">
                        ${g >= 0 ? '+' : ''}${fmt(g)}
                    </td>
                    <td style="font-weight: 700;">${fmt(e)}</td>
                `;
                avgRetTableBody.appendChild(tr);
                cur = e;
            }

            tfootCumulativePct.textContent = (cumulativeReturn >= 0 ? '+' : '') + cumulativeReturn.toFixed(2) + '%';
            tfootTotalGain.textContent = (totalDollarGain >= 0 ? '+' : '') + fmt(totalDollarGain);
            tfootTotalGain.style.color = totalDollarGain >= 0 ? '#10b981' : '#ef4444';
            tfootFinalBal.textContent = fmt(endBal);
        }
    }

    const standardInputs = [initialPrincipal, finalBalance, holdingYears, inflationRate];
    standardInputs.forEach(el => {
        el.addEventListener('input', calculateAverageReturn);
        el.addEventListener('change', calculateAverageReturn);
    });

    btnResetAvgRet.addEventListener('click', function() {
        initialPrincipal.value = 10000;
        finalBalance.value = 16105;
        holdingYears.value = 5;
        inflationRate.value = 2.5;
        returnYears = [15, -8, 22, 12, 10];
        renderYearInputs();
        calculateAverageReturn();
    });

    renderYearInputs();
    calculateAverageReturn();
});
</script>
@endsection