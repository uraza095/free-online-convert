@extends('layouts.app', ['title' => 'Bond Calculator - Price, Yield to Maturity (YTM) & Coupon Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .bondCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .bondCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .bondCalcBadge {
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
    .bondCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .bondCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .bondCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Mode switcher tabs */
    .bondTabContainer {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-bottom: 24px;
        background: #f8fafc;
        padding: 6px;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
    }
    .bondTabBtn {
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
    .bondTabBtn.active {
        background: #ffffff;
        color: #4f46e5;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.12);
    }

    /* Grid Layout */
    .bondGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .bondCol {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
    }
    .bondColTitle {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
        padding-bottom: 10px;
        border-bottom: 2px solid #e2e8f0;
    }

    .bondField {
        margin-bottom: 16px;
    }
    .bondField:last-child {
        margin-bottom: 0;
    }
    .bondLabel {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 6px;
    }
    .bondSubLabel {
        font-size: 11px;
        color: #64748b;
        font-weight: normal;
        margin-top: 2px;
    }
    .bondInputWrap {
        position: relative;
        display: flex;
        align-items: center;
    }
    .bondInputPrefix {
        position: absolute;
        left: 14px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }
    .bondInputSuffix {
        position: absolute;
        right: 14px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }
    .bondInput {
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
    .bondInput.noPrefix {
        padding-left: 14px;
    }
    .bondInput.hasSuffix {
        padding-right: 36px;
    }
    .bondInput:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }
    .bondSelect {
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

    /* Currency selector pill bar */
    .bondCurrBar {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .bondCurrPill {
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
    .bondCurrPill.active {
        background: #4f46e5;
        color: #ffffff;
        border-color: #4f46e5;
    }

    /* Results section */
    .bondResultBox {
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 24px;
        background: #eef2ff;
        border: 1px solid #c7d2fe;
        transition: all 0.2s ease;
    }
    .bondResultHeader {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        flex-wrap: wrap;
        gap: 10px;
    }
    .bondResultTag {
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 6px 14px;
        border-radius: 99px;
        background: #e0e7ff;
        color: #3730a3;
    }
    .bondResultBigVal {
        font-size: 38px;
        font-weight: 900;
        color: #0f172a;
        line-height: 1.1;
    }
    .bondResultSubText {
        font-size: 14px;
        color: #475569;
        margin-top: 4px;
    }

    /* Stat cards */
    .bondMetricsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .bondMetricCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .bondMetricLabel {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-bottom: 6px;
    }
    .bondMetricVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
    }

    .bondTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }
    .bondTable th, .bondTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
    }
    .bondTable th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        text-align: left;
    }
    .bondTable td.amount {
        text-align: right;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
    }

    .bondActionBtns {
        display: flex;
        gap: 12px;
        justify-content: center;
        margin-top: 20px;
    }
    .bondBtn {
        padding: 10px 22px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        border: none;
        transition: all 0.15s ease;
    }
    .bondBtnReset {
        background: #e2e8f0;
        color: #334155;
    }
    .bondBtnReset:hover {
        background: #cbd5e1;
    }

    /* Content & Guide sections */
    .bondContentCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 32px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
        color: #334155;
        line-height: 1.7;
    }
    .bondContentCard h2 {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        margin: 28px 0 12px 0;
    }
    .bondContentCard h2:first-child {
        margin-top: 0;
    }
    .bondContentCard h3 {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin: 20px 0 8px 0;
    }
    .bondContentCard p {
        margin-bottom: 16px;
        color: #475569;
    }
    .bondContentCard ul {
        margin-bottom: 16px;
        padding-left: 20px;
    }
    .bondContentCard li {
        margin-bottom: 8px;
    }
</style>

<div class="container py-4">
    <div class="bondCalcWrap">
        <!-- Header -->
        <div class="bondCalcHeader">
            <span class="bondCalcBadge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                Fixed Income Valuation
            </span>
            <h1 class="bondCalcTitle">Bond Calculator</h1>
            <p class="bondCalcSub">
                Calculate bond price, Yield to Maturity (YTM), current yield, periodic coupon distributions, and premium vs. discount valuations.
            </p>
        </div>

        <!-- Currency Selector -->
        <div class="bondCurrBar">
            <span style="font-size: 13px; font-weight: 700; color: #64748b;">Currency:</span>
            <button type="button" class="bondCurrPill active" data-symbol="$" data-code="USD">$ USD</button>
            <button type="button" class="bondCurrPill" data-symbol="€" data-code="EUR">€ EUR</button>
            <button type="button" class="bondCurrPill" data-symbol="£" data-code="GBP">£ GBP</button>
            <button type="button" class="bondCurrPill" data-symbol="₹" data-code="INR">₹ INR</button>
            <button type="button" class="bondCurrPill" data-symbol="C$" data-code="CAD">C$ CAD</button>
            <button type="button" class="bondCurrPill" data-symbol="A$" data-code="AUD">A$ AUD</button>
        </div>

        <!-- Main Calculator Card -->
        <div class="bondCalcCard">
            <!-- Mode Switcher -->
            <div class="bondTabContainer">
                <button type="button" class="bondTabBtn active" id="tabSolvePrice">Calculate Bond Price (from Market Yield)</button>
                <button type="button" class="bondTabBtn" id="tabSolveYTM">Calculate Yield to Maturity (from Market Price)</button>
            </div>

            <div class="bondGrid">
                <!-- Column 1: Face Value & Coupon Rate -->
                <div class="bondCol">
                    <div class="bondColTitle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4f46e5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 18V6"/></svg>
                        Bond Characteristics
                    </div>

                    <div class="bondField">
                        <label class="bondLabel" for="faceValue">Par / Face Value</label>
                        <div class="bondInputWrap">
                            <span class="bondInputPrefix">$</span>
                            <input type="number" id="faceValue" class="bondInput" value="1000" min="100" step="100">
                        </div>
                        <div class="bondSubLabel">The principal redeemed at maturity (standard is $1,000)</div>
                    </div>

                    <div class="bondField">
                        <label class="bondLabel" for="couponRate">Annual Coupon Rate</label>
                        <div class="bondInputWrap">
                            <input type="number" id="couponRate" class="bondInput noPrefix hasSuffix" value="5.0" min="0" max="30" step="0.1">
                            <span class="bondInputSuffix">%</span>
                        </div>
                        <div class="bondSubLabel">Stated annual interest paid on face value</div>
                    </div>

                    <div class="bondField">
                        <label class="bondLabel" for="couponFrequency">Payment Frequency</label>
                        <select id="couponFrequency" class="bondSelect">
                            <option value="2" selected>Semi-Annual (2/year - US Standard)</option>
                            <option value="1">Annual (1/year - Eurobond standard)</option>
                            <option value="4">Quarterly (4/year)</option>
                            <option value="12">Monthly (12/year)</option>
                        </select>
                    </div>
                </div>

                <!-- Column 2: Market Rates & Maturity -->
                <div class="bondCol">
                    <div class="bondColTitle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        Market Yield & Term
                    </div>

                    <div class="bondField">
                        <label class="bondLabel" for="yearsToMaturity">Years to Maturity</label>
                        <div class="bondInputWrap">
                            <input type="number" id="yearsToMaturity" class="bondInput noPrefix hasSuffix" value="10" min="0.5" max="50" step="0.5">
                            <span class="bondInputSuffix">years</span>
                        </div>
                        <div class="bondSubLabel">Remaining lifespan until bond principal is repaid</div>
                    </div>

                    <div class="bondField" id="fieldMarketYield">
                        <label class="bondLabel" for="marketYieldYTM">Market Yield / Required Return (YTM)</label>
                        <div class="bondInputWrap">
                            <input type="number" id="marketYieldYTM" class="bondInput noPrefix hasSuffix" value="4.5" min="0.1" max="30" step="0.05">
                            <span class="bondInputSuffix">%</span>
                        </div>
                        <div class="bondSubLabel">Current prevailing interest rate for comparable bonds</div>
                    </div>

                    <div class="bondField" id="fieldBondPrice" style="display: none;">
                        <label class="bondLabel" for="bondMarketPrice">Current Bond Market Price</label>
                        <div class="bondInputWrap">
                            <span class="bondInputPrefix">$</span>
                            <input type="number" id="bondMarketPrice" class="bondInput" value="1039.56" min="10" step="10">
                        </div>
                        <div class="bondSubLabel">Current trading price in the secondary market</div>
                    </div>
                </div>
            </div>

            <!-- Big Result Box -->
            <div id="bondResultBox" class="bondResultBox">
                <div class="bondResultHeader">
                    <div>
                        <span id="bondResultTag" class="bondResultTag">Trading at a Premium</span>
                        <div class="bondResultSubText" id="bondResultSub">Coupon rate (5.0%) exceeds market yield (4.5%)</div>
                    </div>
                    <div style="text-align: right;">
                        <div style="font-size: 13px; font-weight: 700; color: #64748b;" id="bondMainResultTitle">Fair Market Price</div>
                        <div id="bondBigResult" class="bondResultBigVal">$1,039.56</div>
                    </div>
                </div>
            </div>

            <!-- Metric Cards -->
            <div class="bondMetricsGrid">
                <div class="bondMetricCard">
                    <div class="bondMetricLabel" id="lblCard1">Current Yield</div>
                    <div id="valCard1" class="bondMetricVal" style="color: #4f46e5;">4.81%</div>
                </div>
                <div class="bondMetricCard">
                    <div class="bondMetricLabel" id="lblCard2">Yield to Maturity (YTM)</div>
                    <div id="valCard2" class="bondMetricVal" style="color: #059669;">4.50%</div>
                </div>
                <div class="bondMetricCard">
                    <div class="bondMetricLabel">Periodic Coupon Payment</div>
                    <div id="valCard3" class="bondMetricVal">$25.00</div>
                </div>
                <div class="bondMetricCard">
                    <div class="bondMetricLabel">Total Lifetime Cash Flow</div>
                    <div id="valCard4" class="bondMetricVal">$1,500.00</div>
                </div>
            </div>

            <!-- Detailed Breakdown Table -->
            <div style="overflow-x: auto; margin-bottom: 20px;">
                <table class="bondTable">
                    <thead>
                        <tr>
                            <th>Bond Valuation Metric</th>
                            <th class="amount">Value / Measurement</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Face Value / Par Amount</td>
                            <td class="amount" id="rowFaceValue">$1,000.00</td>
                        </tr>
                        <tr>
                            <td>Annual Coupon Rate</td>
                            <td class="amount" id="rowCouponRate">5.00%</td>
                        </tr>
                        <tr>
                            <td>Annual Coupon Income</td>
                            <td class="amount" id="rowAnnualCoupon">$50.00 / yr</td>
                        </tr>
                        <tr>
                            <td>Coupon Payment Per Period (Semi-Annual)</td>
                            <td class="amount" id="rowPeriodicCoupon">$25.00</td>
                        </tr>
                        <tr>
                            <td>Total Coupon Distributions (20 Payments)</td>
                            <td class="amount" id="rowTotalCoupons">$500.00</td>
                        </tr>
                        <tr style="background: #eef2ff; font-weight: 700;">
                            <td>Present Value of Future Coupon Cash Flows</td>
                            <td class="amount" id="rowPvCoupons">$398.24</td>
                        </tr>
                        <tr style="background: #eef2ff; font-weight: 700;">
                            <td>Present Value of Par Lump Sum at Maturity</td>
                            <td class="amount" id="rowPvPar">$641.32</td>
                        </tr>
                        <tr style="background: #e0e7ff; font-weight: 800; font-size: 15px;">
                            <td>Calculated Intrinsic Bond Price</td>
                            <td class="amount" id="rowCalculatedPrice" style="color: #3730a3;">$1,039.56</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="bondActionBtns">
                <button type="button" id="btnResetBond" class="bondBtn bondBtnReset">Reset Defaults</button>
            </div>
        </div>

        <!-- Educational Guide and Content -->
        <div class="bondContentCard">
            <h2>Understanding Bond Pricing and Yield to Maturity</h2>
            <p>
                A bond is a debt security where an investor loans money to an entity (corporate, municipal, or sovereign government) for a defined period of time at a fixed interest rate.
            </p>

            <h3>How Bond Prices and Interest Rates Move (Inverse Relationship)</h3>
            <p>
                Bond prices and market interest rates share a fundamental <strong>inverse relationship</strong>:
            </p>
            <ul>
                <li><strong>Premium Bond (Price &gt; Par):</strong> Occurs when the bond's coupon rate is <em>higher</em> than the prevailing market interest rate. Investors pay a premium because the bond offers above-market interest.</li>
                <li><strong>Discount Bond (Price &lt; Par):</strong> Occurs when the bond's coupon rate is <em>lower</em> than current market rates. The price discounts below par to yield an attractive overall return.</li>
                <li><strong>Par Bond (Price = Par):</strong> Occurs when the coupon rate matches the prevailing market interest rate exactly.</li>
            </ul>

            <h3>The Intrinsic Bond Pricing Formula</h3>
            <p>
                The theoretical fair price of a bond equals the present value of all expected future coupon cash flows, plus the present value of the face value paid at maturity:
            </p>
            <p style="background: #f8fafc; padding: 14px 18px; border-left: 4px solid #4f46e5; border-radius: 6px; font-weight: 600; color: #0f172a;">
                Price = ∑ [ C / (1 + y)<sup>t</sup> ] + [ Par / (1 + y)<sup>n</sup> ]
            </p>

            <h3>Current Yield vs. Yield to Maturity (YTM)</h3>
            <ul>
                <li><strong>Current Yield:</strong> Simply the annual dollar coupon divided by the current market price ($CY = \text{Coupon} / \text{Price}$). It only reflects immediate cash flow.</li>
                <li><strong>Yield to Maturity (YTM):</strong> The total annualized rate of return anticipated on a bond if held until maturity date, factoring in coupon payments and capital gains or losses resulting from buying at a premium or discount.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let currSymbol = '$';
    let currentMode = 'price'; // 'price' or 'ytm'

    const tabSolvePrice = document.getElementById('tabSolvePrice');
    const tabSolveYTM = document.getElementById('tabSolveYTM');
    const fieldMarketYield = document.getElementById('fieldMarketYield');
    const fieldBondPrice = document.getElementById('fieldBondPrice');

    const faceValue = document.getElementById('faceValue');
    const couponRate = document.getElementById('couponRate');
    const couponFrequency = document.getElementById('couponFrequency');
    const yearsToMaturity = document.getElementById('yearsToMaturity');
    const marketYieldYTM = document.getElementById('marketYieldYTM');
    const bondMarketPrice = document.getElementById('bondMarketPrice');

    const bondBigResult = document.getElementById('bondBigResult');
    const bondResultTag = document.getElementById('bondResultTag');
    const bondResultSub = document.getElementById('bondResultSub');
    const bondMainResultTitle = document.getElementById('bondMainResultTitle');

    const lblCard1 = document.getElementById('lblCard1');
    const valCard1 = document.getElementById('valCard1');
    const lblCard2 = document.getElementById('lblCard2');
    const valCard2 = document.getElementById('valCard2');
    const valCard3 = document.getElementById('valCard3');
    const valCard4 = document.getElementById('valCard4');

    const rowFaceValue = document.getElementById('rowFaceValue');
    const rowCouponRate = document.getElementById('rowCouponRate');
    const rowAnnualCoupon = document.getElementById('rowAnnualCoupon');
    const rowPeriodicCoupon = document.getElementById('rowPeriodicCoupon');
    const rowTotalCoupons = document.getElementById('rowTotalCoupons');
    const rowPvCoupons = document.getElementById('rowPvCoupons');
    const rowPvPar = document.getElementById('rowPvPar');
    const rowCalculatedPrice = document.getElementById('rowCalculatedPrice');

    const btnResetBond = document.getElementById('btnResetBond');
    const currPills = document.querySelectorAll('.bondCurrPill');
    const prefixSpans = document.querySelectorAll('.bondInputPrefix');

    // Currency Switcher
    currPills.forEach(pill => {
        pill.addEventListener('click', function() {
            currPills.forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            currSymbol = this.getAttribute('data-symbol');
            prefixSpans.forEach(span => {
                span.textContent = currSymbol;
            });
            calculateBond();
        });
    });

    tabSolvePrice.addEventListener('click', function () {
        tabSolvePrice.classList.add('active');
        tabSolveYTM.classList.remove('active');
        fieldMarketYield.style.display = 'block';
        fieldBondPrice.style.display = 'none';
        currentMode = 'price';
        bondMainResultTitle.textContent = 'Fair Market Price';
        calculateBond();
    });

    tabSolveYTM.addEventListener('click', function () {
        tabSolveYTM.classList.add('active');
        tabSolvePrice.classList.remove('active');
        fieldMarketYield.style.display = 'none';
        fieldBondPrice.style.display = 'block';
        currentMode = 'ytm';
        bondMainResultTitle.textContent = 'Yield to Maturity (YTM)';
        calculateBond();
    });

    function fmt(val) {
        return currSymbol + val.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    // Solve bond price given YTM
    function computePrice(par, cRate, ytm, years, freq) {
        const n = years * freq;
        const c = (par * cRate) / freq;
        const y = ytm / freq;

        let pvCoupons = 0;
        if (y > 0) {
            pvCoupons = c * ((1 - Math.pow(1 + y, -n)) / y);
        } else {
            pvCoupons = c * n;
        }
        const pvPar = par / Math.pow(1 + y, n);
        return { price: pvCoupons + pvPar, pvCoupons, pvPar };
    }

    // Solve YTM given price using Newton-Raphson approximation
    function solveYTM(targetPrice, par, cRate, years, freq) {
        let y = cRate; // initial guess
        for (let i = 0; i < 100; i++) {
            const res = computePrice(par, cRate, y, years, freq);
            const diff = res.price - targetPrice;
            if (Math.abs(diff) < 0.001) break;

            // derivative approximation
            const delta = 0.0001;
            const priceDelta = computePrice(par, cRate, y + delta, years, freq).price;
            const derivative = (priceDelta - res.price) / delta;
            y = y - (diff / derivative);
            if (y <= 0) y = 0.001;
        }
        return Math.max(0, y);
    }

    function calculateBond() {
        const par = Math.max(1, parseFloat(faceValue.value) || 1000);
        const cRate = Math.max(0, parseFloat(couponRate.value) || 0) / 100;
        const freq = parseInt(couponFrequency.value) || 2;
        const years = Math.max(0.1, parseFloat(yearsToMaturity.value) || 10);

        const totalPeriods = years * freq;
        const annualCouponDollars = par * cRate;
        const periodicCouponDollars = annualCouponDollars / freq;
        const totalCouponsLifetime = periodicCouponDollars * totalPeriods;
        const totalCashFlow = totalCouponsLifetime + par;

        let calculatedPrice = 0;
        let ytmRate = 0;
        let pvCoupons = 0;
        let pvPar = 0;

        if (currentMode === 'price') {
            ytmRate = Math.max(0, parseFloat(marketYieldYTM.value) || 0) / 100;
            const res = computePrice(par, cRate, ytmRate, years, freq);
            calculatedPrice = res.price;
            pvCoupons = res.pvCoupons;
            pvPar = res.pvPar;
            bondBigResult.textContent = fmt(calculatedPrice);
        } else {
            calculatedPrice = Math.max(1, parseFloat(bondMarketPrice.value) || par);
            ytmRate = solveYTM(calculatedPrice, par, cRate, years, freq);
            const res = computePrice(par, cRate, ytmRate, years, freq);
            pvCoupons = res.pvCoupons;
            pvPar = res.pvPar;
            bondBigResult.textContent = (ytmRate * 100).toFixed(2) + '%';
        }

        const currentYield = calculatedPrice > 0 ? (annualCouponDollars / calculatedPrice) : 0;

        // Premium vs Discount styling
        if (Math.abs(calculatedPrice - par) < 1.0) {
            bondResultTag.textContent = 'Trading at Par (Face Value)';
            bondResultTag.style.background = '#f1f5f9';
            bondResultTag.style.color = '#334155';
            bondResultSub.textContent = `Coupon rate (${(cRate * 100).toFixed(2)}%) equals required market yield (${(ytmRate * 100).toFixed(2)}%)`;
        } else if (calculatedPrice > par) {
            bondResultTag.textContent = 'Trading at a Premium';
            bondResultTag.style.background = '#e0e7ff';
            bondResultTag.style.color = '#3730a3';
            bondResultSub.textContent = `Coupon rate (${(cRate * 100).toFixed(2)}%) exceeds market yield (${(ytmRate * 100).toFixed(2)}%)`;
        } else {
            bondResultTag.textContent = 'Trading at a Discount';
            bondResultTag.style.background = '#dcfce7';
            bondResultTag.style.color = '#15803d';
            bondResultSub.textContent = `Market yield (${(ytmRate * 100).toFixed(2)}%) exceeds coupon rate (${(cRate * 100).toFixed(2)}%)`;
        }

        // Update Metrics
        valCard1.textContent = (currentYield * 100).toFixed(2) + '%';
        valCard2.textContent = (ytmRate * 100).toFixed(2) + '%';
        valCard3.textContent = fmt(periodicCouponDollars);
        valCard4.textContent = fmt(totalCashFlow);

        // Update Table
        rowFaceValue.textContent = fmt(par);
        rowCouponRate.textContent = (cRate * 100).toFixed(2) + '%';
        rowAnnualCoupon.textContent = fmt(annualCouponDollars) + ' / yr';
        rowPeriodicCoupon.textContent = fmt(periodicCouponDollars);
        rowTotalCoupons.textContent = fmt(totalCouponsLifetime) + ` (${totalPeriods} payments)`;
        rowPvCoupons.textContent = fmt(pvCoupons);
        rowPvPar.textContent = fmt(pvPar);
        rowCalculatedPrice.textContent = fmt(calculatedPrice);
    }

    const allInputs = [faceValue, couponRate, couponFrequency, yearsToMaturity, marketYieldYTM, bondMarketPrice];
    allInputs.forEach(el => {
        el.addEventListener('input', calculateBond);
        el.addEventListener('change', calculateBond);
    });

    btnResetBond.addEventListener('click', function() {
        faceValue.value = 1000;
        couponRate.value = 5.0;
        couponFrequency.value = "2";
        yearsToMaturity.value = 10;
        marketYieldYTM.value = 4.5;
        bondMarketPrice.value = 1039.56;
        calculateBond();
    });

    calculateBond();
});
</script>
@endsection