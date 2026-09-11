@extends('layouts.app', ['title' => 'Mutual Fund Calculator - SIP & Lump Sum Returns Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .fundCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .fundCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .fundCalcBadge {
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
    .fundCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .fundCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .fundCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Investment Type Tabs */
    .fundTabContainer {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-bottom: 24px;
        background: #f8fafc;
        padding: 6px;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
    }
    .fundTabBtn {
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
    .fundTabBtn.active {
        background: #ffffff;
        color: #059669;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.12);
    }

    /* Grid Layout */
    .fundGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .fundCol {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
    }
    .fundColTitle {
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

    .fundField {
        margin-bottom: 16px;
    }
    .fundField:last-child {
        margin-bottom: 0;
    }
    .fundLabel {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 6px;
    }
    .fundSubLabel {
        font-size: 11px;
        color: #64748b;
        font-weight: normal;
        margin-top: 2px;
    }
    .fundInputWrap {
        position: relative;
        display: flex;
        align-items: center;
    }
    .fundInputPrefix {
        position: absolute;
        left: 14px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }
    .fundInputSuffix {
        position: absolute;
        right: 14px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }
    .fundInput {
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
    .fundInput.noPrefix {
        padding-left: 14px;
    }
    .fundInput.hasSuffix {
        padding-right: 36px;
    }
    .fundInput:focus {
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.15);
    }
    .fundSelect {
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
    .fundCurrBar {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .fundCurrPill {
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
    .fundCurrPill.active {
        background: #059669;
        color: #ffffff;
        border-color: #059669;
    }

    /* Results section */
    .fundResultBox {
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 24px;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        transition: all 0.2s ease;
    }
    .fundResultHeader {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        flex-wrap: wrap;
        gap: 10px;
    }
    .fundResultTag {
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 6px 14px;
        border-radius: 99px;
        background: #dcfce7;
        color: #15803d;
    }
    .fundResultBigVal {
        font-size: 38px;
        font-weight: 900;
        color: #0f172a;
        line-height: 1.1;
    }
    .fundResultSubText {
        font-size: 14px;
        color: #475569;
        margin-top: 4px;
    }

    /* Stat cards */
    .fundMetricsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .fundMetricCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .fundMetricLabel {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-bottom: 6px;
    }
    .fundMetricVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
    }

    .fundTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }
    .fundTable th, .fundTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
    }
    .fundTable th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        text-align: left;
    }
    .fundTable td.amount {
        text-align: right;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
    }

    .fundActionBtns {
        display: flex;
        gap: 12px;
        justify-content: center;
        margin-top: 20px;
    }
    .fundBtn {
        padding: 10px 22px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        border: none;
        transition: all 0.15s ease;
    }
    .fundBtnReset {
        background: #e2e8f0;
        color: #334155;
    }
    .fundBtnReset:hover {
        background: #cbd5e1;
    }

    /* Content & Guide sections */
    .fundContentCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 32px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
        color: #334155;
        line-height: 1.7;
    }
    .fundContentCard h2 {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        margin: 28px 0 12px 0;
    }
    .fundContentCard h2:first-child {
        margin-top: 0;
    }
    .fundContentCard h3 {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin: 20px 0 8px 0;
    }
    .fundContentCard p {
        margin-bottom: 16px;
        color: #475569;
    }
    .fundContentCard ul {
        margin-bottom: 16px;
        padding-left: 20px;
    }
    .fundContentCard li {
        margin-bottom: 8px;
    }
</style>

<div class="container py-4">
    <div class="fundCalcWrap">
        <!-- Header -->
        <div class="fundCalcHeader">
            <span class="fundCalcBadge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="20" x2="12" y2="10"/><line x1="18" y1="20" x2="18" y2="4"/><line x1="6" y1="20" x2="6" y2="16"/></svg>
                Wealth Accumulation & Growth
            </span>
            <h1 class="fundCalcTitle">Mutual Fund Calculator</h1>
            <p class="fundCalcSub">
                Calculate the future value of your mutual fund investments. Compare recurring SIP (Systematic Investment Plan) deposits versus lump-sum investing, accounting for expense ratios.
            </p>
        </div>

        <!-- Currency Selector -->
        <div class="fundCurrBar">
            <span style="font-size: 13px; font-weight: 700; color: #64748b;">Currency:</span>
            <button type="button" class="fundCurrPill active" data-symbol="$" data-code="USD">$ USD</button>
            <button type="button" class="fundCurrPill" data-symbol="€" data-code="EUR">€ EUR</button>
            <button type="button" class="fundCurrPill" data-symbol="£" data-code="GBP">£ GBP</button>
            <button type="button" class="fundCurrPill" data-symbol="₹" data-code="INR">₹ INR</button>
            <button type="button" class="fundCurrPill" data-symbol="C$" data-code="CAD">C$ CAD</button>
            <button type="button" class="fundCurrPill" data-symbol="A$" data-code="AUD">A$ AUD</button>
        </div>

        <!-- Main Calculator Card -->
        <div class="fundCalcCard">
            <!-- Investment Mode Tabs -->
            <div class="fundTabContainer">
                <button type="button" class="fundTabBtn active" id="tabSip">Systematic Investment Plan (SIP / Recurring)</button>
                <button type="button" class="fundTabBtn" id="tabLumpSum">Lump Sum (One-Time Investment)</button>
            </div>

            <div class="fundGrid">
                <!-- Column 1: Investment Capital -->
                <div class="fundCol">
                    <div class="fundColTitle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 18V6"/></svg>
                        Contribution Details
                    </div>

                    <div class="fundField" id="fieldSipAmount">
                        <label class="fundLabel" for="monthlySip">Monthly SIP Contribution</label>
                        <div class="fundInputWrap">
                            <span class="fundInputPrefix">$</span>
                            <input type="number" id="monthlySip" class="fundInput" value="500" min="10" step="50">
                        </div>
                        <div class="fundSubLabel">Regular monthly automated investment</div>
                    </div>

                    <div class="fundField" id="fieldLumpSumAmount" style="display: none;">
                        <label class="fundLabel" for="lumpSumDeposit">Lump Sum Investment Amount</label>
                        <div class="fundInputWrap">
                            <span class="fundInputPrefix">$</span>
                            <input type="number" id="lumpSumDeposit" class="fundInput" value="25000" min="100" step="1000">
                        </div>
                        <div class="fundSubLabel">Single upfront capital deposit</div>
                    </div>

                    <div class="fundField" id="fieldInitialBalance">
                        <label class="fundLabel" for="initialPortfolioBal">Existing Portfolio Balance (Optional)</label>
                        <div class="fundInputWrap">
                            <span class="fundInputPrefix">$</span>
                            <input type="number" id="initialPortfolioBal" class="fundInput" value="5000" min="0" step="500">
                        </div>
                        <div class="fundSubLabel">Starting account balance already invested</div>
                    </div>

                    <div class="fundField" id="fieldStepUp">
                        <label class="fundLabel" for="sipStepUpRate">Annual SIP Step-Up (Optional)</label>
                        <div class="fundInputWrap">
                            <input type="number" id="sipStepUpRate" class="fundInput noPrefix hasSuffix" value="5" min="0" max="30" step="1">
                            <span class="fundInputSuffix">%</span>
                        </div>
                        <div class="fundSubLabel">Increase monthly contributions each year as salary rises</div>
                    </div>
                </div>

                <!-- Column 2: Returns & Horizon -->
                <div class="fundCol">
                    <div class="fundColTitle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                        Returns & Horizon
                    </div>

                    <div class="fundField">
                        <label class="fundLabel" for="expectedAnnualReturn">Expected Annual Return (CAGR)</label>
                        <div class="fundInputWrap">
                            <input type="number" id="expectedAnnualReturn" class="fundInput noPrefix hasSuffix" value="10.5" min="1" max="30" step="0.25">
                            <span class="fundInputSuffix">%</span>
                        </div>
                        <div class="fundSubLabel">Historical equity index funds average 10%–12% before inflation</div>
                    </div>

                    <div class="fundField">
                        <label class="fundLabel" for="investmentYears">Investment Time Horizon</label>
                        <div class="fundInputWrap">
                            <input type="number" id="investmentYears" class="fundInput noPrefix hasSuffix" value="15" min="1" max="45" step="1">
                            <span class="fundInputSuffix">years</span>
                        </div>
                        <div class="fundSubLabel">Number of years money remains compounding</div>
                    </div>

                    <div class="fundField">
                        <label class="fundLabel" for="expenseRatio">Fund Expense Ratio (TER)</label>
                        <div class="fundInputWrap">
                            <input type="number" id="expenseRatio" class="fundInput noPrefix hasSuffix" value="0.45" min="0" max="3" step="0.05">
                            <span class="fundInputSuffix">%</span>
                        </div>
                        <div class="fundSubLabel">Annual management fee deducted directly from fund NAV</div>
                    </div>
                </div>
            </div>

            <!-- Big Result Box -->
            <div id="fundResultBox" class="fundResultBox">
                <div class="fundResultHeader">
                    <div>
                        <span id="fundResultTag" class="fundResultTag">Expected Wealth in 15 Years</span>
                        <div class="fundResultSubText" id="fundResultSub">Net portfolio value after management fees</div>
                    </div>
                    <div style="text-align: right;">
                        <div style="font-size: 13px; font-weight: 700; color: #64748b;">Future Portfolio Value</div>
                        <div id="fundBigResult" class="fundResultBigVal">$248,350</div>
                    </div>
                </div>
            </div>

            <!-- Metric Cards -->
            <div class="fundMetricsGrid">
                <div class="fundMetricCard">
                    <div class="fundMetricLabel">Total Amount Invested</div>
                    <div id="metricTotalInvested" class="fundMetricVal">$134,460</div>
                </div>
                <div class="fundMetricCard">
                    <div class="fundMetricLabel">Estimated Wealth Gain</div>
                    <div id="metricEstimatedGain" class="fundMetricVal" style="color: #059669;">$113,890</div>
                </div>
                <div class="fundMetricCard">
                    <div class="fundMetricLabel">Fee Drag (Expense Ratio)</div>
                    <div id="metricFeeImpact" class="fundMetricVal" style="color: #dc2626;">-$10,420</div>
                </div>
                <div class="fundMetricCard">
                    <div class="fundMetricLabel">Return Multiple</div>
                    <div id="metricWealthMultiplier" class="fundMetricVal" style="color: #2563eb;">1.85x</div>
                </div>
            </div>

            <!-- Detailed Breakdown Table -->
            <div style="overflow-x: auto; margin-bottom: 20px;">
                <table class="fundTable">
                    <thead>
                        <tr>
                            <th>Performance Metric</th>
                            <th class="amount">Summary / Breakdown</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Total Out-of-Pocket Principal Invested</td>
                            <td class="amount" id="rowPrincipalInvested">$134,460</td>
                        </tr>
                        <tr>
                            <td>Gross Expected Growth Rate</td>
                            <td class="amount" id="rowGrossRate">10.50%</td>
                        </tr>
                        <tr>
                            <td>Net Growth Rate (After Expense Ratio)</td>
                            <td class="amount" id="rowNetRate" style="color: #059669; font-weight: 700;">10.05%</td>
                        </tr>
                        <tr>
                            <td>Capital Growth & Dividends Reinvested</td>
                            <td class="amount" id="rowWealthGain" style="color: #059669;">+$113,890</td>
                        </tr>
                        <tr>
                            <td>Cumulative Management Fees Paid (Expense Drag)</td>
                            <td class="amount" id="rowFeeCost" style="color: #dc2626;">-$10,420</td>
                        </tr>
                        <tr style="background: #f0fdf4; font-weight: 800; font-size: 15px;">
                            <td>Final Future Portfolio Value</td>
                            <td class="amount" id="rowFinalValue" style="color: #15803d;">$248,350</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="fundActionBtns">
                <button type="button" id="btnResetFund" class="fundBtn fundBtnReset">Reset Defaults</button>
            </div>
        </div>

        <!-- Educational Guide and Content -->
        <div class="fundContentCard">
            <h2>Understanding Mutual Funds and Systematic Investing (SIP)</h2>
            <p>
                A mutual fund pools money from multiple retail and institutional investors to purchase a diversified basket of stocks, bonds, or other securities. Instead of picking individual equities, buying fund shares gives you instantaneous diversification.
            </p>

            <h3>SIP (Systematic Investment Plan) vs. Lump Sum</h3>
            <ul>
                <li><strong>SIP (Dollar-Cost Averaging):</strong> Investing a fixed sum automatically every month removes emotional market timing. When stock prices drop, your fixed payment buys more units; when prices rise, it buys fewer units, resulting in a favorable average cost per share over time.</li>
                <li><strong>Lump Sum:</strong> If you receive a windfall (bonus, inheritance, home sale), historical stock market research shows that investing the entire lump sum immediately beats dollar-cost averaging roughly 66% of the time because markets trend upward over long horizons.</li>
            </ul>

            <h3>The Hidden Cost of Expense Ratios (TER)</h3>
            <p>
                The <strong>Total Expense Ratio (TER)</strong> is the annual operational management fee deducted daily from the fund's Net Asset Value (NAV). While a 1.0% fee might sound modest:
            </p>
            <ul>
                <li>A 1.0% expense ratio compounding over a 30-year career can consume more than <strong>25% of your total retirement wealth</strong>.</li>
                <li>Choosing low-cost, passively managed index mutual funds (expense ratios under 0.10%) saves tens of thousands in fee drag compared to actively managed funds (averaging 0.75%–1.50%).</li>
            </ul>

            <h3>The Power of Step-Up SIPs</h3>
            <p>
                As your salary and earning power increase throughout your career, increasing your monthly SIP contribution by just <strong>5% to 10% each year</strong> (Step-Up SIP) can more than double your eventual nest egg with minimal lifestyle sacrifice.
            </p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let currSymbol = '$';
    let fundMode = 'sip'; // 'sip' or 'lumpsum'

    const tabSip = document.getElementById('tabSip');
    const tabLumpSum = document.getElementById('tabLumpSum');
    const fieldSipAmount = document.getElementById('fieldSipAmount');
    const fieldLumpSumAmount = document.getElementById('fieldLumpSumAmount');
    const fieldStepUp = document.getElementById('fieldStepUp');

    const monthlySip = document.getElementById('monthlySip');
    const lumpSumDeposit = document.getElementById('lumpSumDeposit');
    const initialPortfolioBal = document.getElementById('initialPortfolioBal');
    const sipStepUpRate = document.getElementById('sipStepUpRate');
    const expectedAnnualReturn = document.getElementById('expectedAnnualReturn');
    const investmentYears = document.getElementById('investmentYears');
    const expenseRatio = document.getElementById('expenseRatio');

    const fundBigResult = document.getElementById('fundBigResult');
    const fundResultTag = document.getElementById('fundResultTag');
    const fundResultSub = document.getElementById('fundResultSub');

    const metricTotalInvested = document.getElementById('metricTotalInvested');
    const metricEstimatedGain = document.getElementById('metricEstimatedGain');
    const metricFeeImpact = document.getElementById('metricFeeImpact');
    const metricWealthMultiplier = document.getElementById('metricWealthMultiplier');

    const rowPrincipalInvested = document.getElementById('rowPrincipalInvested');
    const rowGrossRate = document.getElementById('rowGrossRate');
    const rowNetRate = document.getElementById('rowNetRate');
    const rowWealthGain = document.getElementById('rowWealthGain');
    const rowFeeCost = document.getElementById('rowFeeCost');
    const rowFinalValue = document.getElementById('rowFinalValue');

    const btnResetFund = document.getElementById('btnResetFund');
    const currPills = document.querySelectorAll('.fundCurrPill');
    const prefixSpans = document.querySelectorAll('.fundInputPrefix');

    // Currency Switcher
    currPills.forEach(pill => {
        pill.addEventListener('click', function() {
            currPills.forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            currSymbol = this.getAttribute('data-symbol');
            prefixSpans.forEach(span => {
                span.textContent = currSymbol;
            });
            calculateMutualFund();
        });
    });

    tabSip.addEventListener('click', function () {
        tabSip.classList.add('active');
        tabLumpSum.classList.remove('active');
        fieldSipAmount.style.display = 'block';
        fieldLumpSumAmount.style.display = 'none';
        fieldStepUp.style.display = 'block';
        fundMode = 'sip';
        calculateMutualFund();
    });

    tabLumpSum.addEventListener('click', function () {
        tabLumpSum.classList.add('active');
        tabSip.classList.remove('active');
        fieldSipAmount.style.display = 'none';
        fieldLumpSumAmount.style.display = 'block';
        fieldStepUp.style.display = 'none';
        fundMode = 'lumpsum';
        calculateMutualFund();
    });

    function fmt(val) {
        return currSymbol + Math.round(val).toLocaleString();
    }

    function calculateMutualFund() {
        const grossRate = Math.max(0, parseFloat(expectedAnnualReturn.value) || 0) / 100;
        const feeRate = Math.max(0, parseFloat(expenseRatio.value) || 0) / 100;
        const netRate = Math.max(0, grossRate - feeRate);
        const years = Math.max(1, parseFloat(investmentYears.value) || 15);
        const initBal = Math.max(0, parseFloat(initialPortfolioBal.value) || 0);

        const totalMonths = years * 12;
        const monthlyNetRate = netRate / 12;
        const monthlyGrossRate = grossRate / 12;

        let totalInvested = initBal;
        let finalValueNet = initBal;
        let finalValueGross = initBal;

        if (fundMode === 'sip') {
            let currentMonthlySip = Math.max(0, parseFloat(monthlySip.value) || 0);
            const stepUp = Math.max(0, parseFloat(sipStepUpRate.value) || 0) / 100;

            for (let y = 1; y <= years; y++) {
                for (let m = 1; m <= 12; m++) {
                    totalInvested += currentMonthlySip;
                    finalValueNet = (finalValueNet + currentMonthlySip) * (1 + monthlyNetRate);
                    finalValueGross = (finalValueGross + currentMonthlySip) * (1 + monthlyGrossRate);
                }
                currentMonthlySip *= (1 + stepUp);
            }
        } else {
            // Lump sum mode
            const lump = Math.max(0, parseFloat(lumpSumDeposit.value) || 0);
            totalInvested = initBal + lump;
            finalValueNet = (initBal + lump) * Math.pow(1 + monthlyNetRate, totalMonths);
            finalValueGross = (initBal + lump) * Math.pow(1 + monthlyGrossRate, totalMonths);
        }

        const wealthGain = Math.max(0, finalValueNet - totalInvested);
        const feeImpact = Math.max(0, finalValueGross - finalValueNet);
        const multiplier = totalInvested > 0 ? (finalValueNet / totalInvested).toFixed(2) : '1.00';

        // Update Big Card
        fundBigResult.textContent = fmt(finalValueNet);
        fundResultTag.textContent = `Portfolio in ${years} Years`;
        fundResultSub.textContent = `Net annualized return of ${(netRate * 100).toFixed(2)}% after ${(feeRate * 100).toFixed(2)}% expense ratio`;

        // Update Metrics
        metricTotalInvested.textContent = fmt(totalInvested);
        metricEstimatedGain.textContent = fmt(wealthGain);
        metricFeeImpact.textContent = '-' + fmt(feeImpact);
        metricWealthMultiplier.textContent = multiplier + 'x';

        // Update Table
        rowPrincipalInvested.textContent = fmt(totalInvested);
        rowGrossRate.textContent = (grossRate * 100).toFixed(2) + '%';
        rowNetRate.textContent = (netRate * 100).toFixed(2) + '%';
        rowWealthGain.textContent = '+' + fmt(wealthGain);
        rowFeeCost.textContent = '-' + fmt(feeImpact);
        rowFinalValue.textContent = fmt(finalValueNet);
    }

    const allInputs = [
        monthlySip, lumpSumDeposit, initialPortfolioBal,
        sipStepUpRate, expectedAnnualReturn, investmentYears, expenseRatio
    ];
    allInputs.forEach(el => {
        el.addEventListener('input', calculateMutualFund);
        el.addEventListener('change', calculateMutualFund);
    });

    btnResetFund.addEventListener('click', function() {
        monthlySip.value = 500;
        lumpSumDeposit.value = 25000;
        initialPortfolioBal.value = 5000;
        sipStepUpRate.value = 5;
        expectedAnnualReturn.value = 10.5;
        investmentYears.value = 15;
        expenseRatio.value = 0.45;
        calculateMutualFund();
    });

    calculateMutualFund();
});
</script>
@endsection