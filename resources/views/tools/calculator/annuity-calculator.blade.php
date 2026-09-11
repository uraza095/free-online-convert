@extends('layouts.app', ['title' => 'Annuity Calculator - Immediate & Deferred Annuity Payout Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .annuityCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .annuityCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .annuityCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(168, 85, 247, 0.15) 0%, rgba(147, 51, 234, 0.15) 100%);
        color: #9333ea;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .annuityCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .annuityCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .annuityCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Mode switcher tabs */
    .annuityTabContainer {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-bottom: 24px;
        background: #f8fafc;
        padding: 6px;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
    }
    .annuityTabBtn {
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
    .annuityTabBtn.active {
        background: #ffffff;
        color: #9333ea;
        box-shadow: 0 4px 12px rgba(147, 51, 234, 0.12);
    }

    /* Grid Layout */
    .annuityGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .annuityCol {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
    }
    .annuityColTitle {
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

    .annuityField {
        margin-bottom: 16px;
    }
    .annuityField:last-child {
        margin-bottom: 0;
    }
    .annuityLabel {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 6px;
    }
    .annuitySubLabel {
        font-size: 11px;
        color: #64748b;
        font-weight: normal;
        margin-top: 2px;
    }
    .annuityInputWrap {
        position: relative;
        display: flex;
        align-items: center;
    }
    .annuityInputPrefix {
        position: absolute;
        left: 14px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }
    .annuityInputSuffix {
        position: absolute;
        right: 14px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }
    .annuityInput {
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
    .annuityInput.noPrefix {
        padding-left: 14px;
    }
    .annuityInput.hasSuffix {
        padding-right: 36px;
    }
    .annuityInput:focus {
        border-color: #9333ea;
        box-shadow: 0 0 0 3px rgba(147, 51, 234, 0.15);
    }
    .annuitySelect {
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
    .annuityCurrBar {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .annuityCurrPill {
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
    .annuityCurrPill.active {
        background: #9333ea;
        color: #ffffff;
        border-color: #9333ea;
    }

    /* Results section */
    .annuityResultBox {
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 24px;
        background: #faf5ff;
        border: 1px solid #e9d5ff;
        transition: all 0.2s ease;
    }
    .annuityResultHeader {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        flex-wrap: wrap;
        gap: 10px;
    }
    .annuityResultTag {
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 6px 14px;
        border-radius: 99px;
        background: #f3e8ff;
        color: #7e22ce;
    }
    .annuityResultBigVal {
        font-size: 38px;
        font-weight: 900;
        color: #0f172a;
        line-height: 1.1;
    }
    .annuityResultSubText {
        font-size: 14px;
        color: #475569;
        margin-top: 4px;
    }

    /* Stat cards */
    .annuityMetricsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .annuityMetricCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .annuityMetricLabel {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-bottom: 6px;
    }
    .annuityMetricVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
    }

    /* Breakdown Table */
    .annuityTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }
    .annuityTable th, .annuityTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
    }
    .annuityTable th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        text-align: left;
    }
    .annuityTable td.amount {
        text-align: right;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
    }

    .annuityActionBtns {
        display: flex;
        gap: 12px;
        justify-content: center;
        margin-top: 20px;
    }
    .annuityBtn {
        padding: 10px 22px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        border: none;
        transition: all 0.15s ease;
    }
    .annuityBtnReset {
        background: #e2e8f0;
        color: #334155;
    }
    .annuityBtnReset:hover {
        background: #cbd5e1;
    }

    /* Content & Guide sections */
    .annuityContentCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 32px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
        color: #334155;
        line-height: 1.7;
    }
    .annuityContentCard h2 {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        margin: 28px 0 12px 0;
    }
    .annuityContentCard h2:first-child {
        margin-top: 0;
    }
    .annuityContentCard h3 {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin: 20px 0 8px 0;
    }
    .annuityContentCard p {
        margin-bottom: 16px;
        color: #475569;
    }
    .annuityContentCard ul {
        margin-bottom: 16px;
        padding-left: 20px;
    }
    .annuityContentCard li {
        margin-bottom: 8px;
    }
</style>

<div class="container py-4">
    <div class="annuityCalcWrap">
        <!-- Header -->
        <div class="annuityCalcHeader">
            <span class="annuityCalcBadge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                Guaranteed Retirement Income
            </span>
            <h1 class="annuityCalcTitle">Annuity Calculator</h1>
            <p class="annuityCalcSub">
                Calculate guaranteed monthly annuity payouts, future value accumulation, total interest earned, and compare immediate vs. deferred annuity contracts.
            </p>
        </div>

        <!-- Currency Selector -->
        <div class="annuityCurrBar">
            <span style="font-size: 13px; font-weight: 700; color: #64748b;">Currency:</span>
            <button type="button" class="annuityCurrPill active" data-symbol="$" data-code="USD">$ USD</button>
            <button type="button" class="annuityCurrPill" data-symbol="€" data-code="EUR">€ EUR</button>
            <button type="button" class="annuityCurrPill" data-symbol="£" data-code="GBP">£ GBP</button>
            <button type="button" class="annuityCurrPill" data-symbol="₹" data-code="INR">₹ INR</button>
            <button type="button" class="annuityCurrPill" data-symbol="C$" data-code="CAD">C$ CAD</button>
            <button type="button" class="annuityCurrPill" data-symbol="A$" data-code="AUD">A$ AUD</button>
        </div>

        <!-- Main Calculator Card -->
        <div class="annuityCalcCard">
            <!-- Mode Switcher Tabs -->
            <div class="annuityTabContainer">
                <button type="button" class="annuityTabBtn active" id="tabPayout">Immediate Payout (SPIA / Cash Flow)</button>
                <button type="button" class="annuityTabBtn" id="tabAccumulation">Deferred Growth (Fixed Accumulation)</button>
            </div>

            <div class="annuityGrid">
                <!-- Column 1: Investment & Rates -->
                <div class="annuityCol">
                    <div class="annuityColTitle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#9333ea" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 18V6"/></svg>
                        Principal & Interest Details
                    </div>

                    <div class="annuityField">
                        <label class="annuityLabel" for="initialPrincipal" id="lblPrincipal">Initial Premium / Principal</label>
                        <div class="annuityInputWrap">
                            <span class="annuityInputPrefix">$</span>
                            <input type="number" id="initialPrincipal" class="annuityInput" value="250000" min="1000" step="5000">
                        </div>
                        <div class="annuitySubLabel" id="subPrincipal">Lump sum deposited into the annuity contract</div>
                    </div>

                    <div class="annuityField" id="fieldPeriodicContrib" style="display: none;">
                        <label class="annuityLabel" for="monthlyContrib">Monthly Contribution (Optional)</label>
                        <div class="annuityInputWrap">
                            <span class="annuityInputPrefix">$</span>
                            <input type="number" id="monthlyContrib" class="annuityInput" value="500" min="0" step="50">
                        </div>
                        <div class="annuitySubLabel">Regular deposits added during accumulation phase</div>
                    </div>

                    <div class="annuityField">
                        <label class="annuityLabel" for="annualInterestRate">Guaranteed Annual Interest Rate</label>
                        <div class="annuityInputWrap">
                            <input type="number" id="annualInterestRate" class="annuityInput noPrefix hasSuffix" value="5.5" min="0.1" max="15" step="0.1">
                            <span class="annuityInputSuffix">%</span>
                        </div>
                        <div class="annuitySubLabel">Current multi-year guarantee (MYGA) or payout interest rate</div>
                    </div>

                    <div class="annuityField">
                        <label class="annuityLabel" for="compoundingFreq">Compounding Frequency</label>
                        <select id="compoundingFreq" class="annuitySelect">
                            <option value="12" selected>Monthly (Standard for Annuities)</option>
                            <option value="4">Quarterly</option>
                            <option value="2">Semi-Annually</option>
                            <option value="1">Annually</option>
                        </select>
                    </div>
                </div>

                <!-- Column 2: Timeline & Payout Strategy -->
                <div class="annuityCol">
                    <div class="annuityColTitle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        Timeline & Distribution Options
                    </div>

                    <div class="annuityField" id="fieldDeferralYears" style="display: none;">
                        <label class="annuityLabel" for="deferralYears">Accumulation / Deferral Period</label>
                        <div class="annuityInputWrap">
                            <input type="number" id="deferralYears" class="annuityInput noPrefix hasSuffix" value="10" min="1" max="40" step="1">
                            <span class="annuityInputSuffix">yrs</span>
                        </div>
                        <div class="annuitySubLabel">Years funds grow tax-deferred before withdrawals begin</div>
                    </div>

                    <div class="annuityField" id="fieldPayoutYears">
                        <label class="annuityLabel" for="payoutYears">Payout Duration / Life Expectancy</label>
                        <div class="annuityInputWrap">
                            <input type="number" id="payoutYears" class="annuityInput noPrefix hasSuffix" value="20" min="5" max="40" step="1">
                            <span class="annuityInputSuffix">yrs</span>
                        </div>
                        <div class="annuitySubLabel">Period over which payments will be distributed (e.g., 20 years or age 65 to 85)</div>
                    </div>

                    <div class="annuityField" id="fieldPayoutStructure">
                        <label class="annuityLabel" for="payoutStructure">Payout Type Election</label>
                        <select id="payoutStructure" class="annuitySelect">
                            <option value="period_certain" selected>Period Certain (Guaranteed for set number of years)</option>
                            <option value="life_only">Life Only (Maximum monthly income, ends at death)</option>
                            <option value="life_cash_refund">Life with Cash Refund (Protects unreturned principal)</option>
                        </select>
                    </div>

                    <div class="annuityField">
                        <label class="annuityLabel" for="payoutFrequency">Payment Distribution Frequency</label>
                        <select id="payoutFrequency" class="annuitySelect">
                            <option value="12" selected>Monthly Payouts (12/yr)</option>
                            <option value="4">Quarterly Payouts (4/yr)</option>
                            <option value="1">Annual Payouts (1/yr)</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Big Result Box -->
            <div id="annuityResultBox" class="annuityResultBox">
                <div class="annuityResultHeader">
                    <div>
                        <span id="annuityBadgeTag" class="annuityResultTag">Monthly Payout Distribution</span>
                        <div class="annuityResultSubText" id="annuitySummaryDesc">Guaranteed ongoing regular payments throughout the payout term</div>
                    </div>
                    <div style="text-align: right;">
                        <div style="font-size: 13px; font-weight: 700; color: #64748b;" id="annuityMainValTitle">Monthly Payout</div>
                        <div id="annuityBigResult" class="annuityResultBigVal">$1,719</div>
                    </div>
                </div>
            </div>

            <!-- Metric Cards -->
            <div class="annuityMetricsGrid">
                <div class="annuityMetricCard">
                    <div class="annuityMetricLabel" id="lblMetric1">Total Premium Invested</div>
                    <div id="valMetric1" class="annuityMetricVal">$250,000</div>
                </div>
                <div class="annuityMetricCard">
                    <div class="annuityMetricLabel" id="lblMetric2">Total Interest Earned</div>
                    <div id="valMetric2" class="annuityMetricVal" style="color: #059669;">$162,560</div>
                </div>
                <div class="annuityMetricCard">
                    <div class="annuityMetricLabel" id="lblMetric3">Total Cumulative Payout</div>
                    <div id="valMetric3" class="annuityMetricVal" style="color: #9333ea;">$412,560</div>
                </div>
                <div class="annuityMetricCard">
                    <div class="annuityMetricLabel" id="lblMetric4">Annualized Income</div>
                    <div id="valMetric4" class="annuityMetricVal">$20,628</div>
                </div>
            </div>

            <!-- Breakdown Table -->
            <div style="overflow-x: auto;">
                <table class="annuityTable">
                    <thead>
                        <tr>
                            <th>Metric / Line Item</th>
                            <th class="amount">Value / Calculation</th>
                        </tr>
                    </thead>
                    <tbody id="annuityTableBody">
                        <!-- Dynamically populated -->
                    </tbody>
                </table>
            </div>

            <div class="annuityActionBtns">
                <button type="button" id="btnResetAnnuity" class="annuityBtn annuityBtnReset">Reset Defaults</button>
            </div>
        </div>

        <!-- Educational Guide and Content -->
        <div class="annuityContentCard">
            <h2>Understanding Annuities and How They Work</h2>
            <p>
                An annuity is a financial contract issued by an insurance company designed to provide steady, guaranteed income in retirement. You purchase an annuity either with a lump-sum payment (single premium) or through a series of flexible payments over time. In return, the insurer promises to issue periodic disbursement checks for a specified duration or for the remainder of your life.
            </p>

            <h3>Immediate vs. Deferred Annuities</h3>
            <ul>
                <li><strong>Single Premium Immediate Annuity (SPIA):</strong> Converts a lump sum of money into an immediate cash flow stream beginning within 1 to 12 months. SPIAs are popular for retirees transitioning their 401(k) or IRA savings into a guaranteed monthly paycheck.</li>
                <li><strong>Deferred Annuity (Fixed or MYGA):</strong> Your money accumulates interest tax-deferred over an agreed term (typically 3 to 10 years) before you decide to either withdraw the full lump sum or convert it into an ongoing income stream (annuitization).</li>
            </ul>

            <h3>Key Annuity Payout Options</h3>
            <ul>
                <li><strong>Life Only (Straight Life):</strong> Delivers the highest possible monthly check because payments cease immediately upon your death, even if death occurs within months of purchase.</li>
                <li><strong>Period Certain:</strong> Guarantees income for a specific number of years (e.g., 10, 15, or 20 years). If the annuitant dies before the term expires, remaining payments go directly to designated beneficiaries.</li>
                <li><strong>Life with Cash Refund:</strong> Combines lifetime income with principal protection: if you pass away before receiving at least what you originally deposited, the insurer pays the remaining unreturned principal to your heirs.</li>
            </ul>

            <h3>Tax Advantages and the Exclusion Ratio</h3>
            <p>
                When purchasing an annuity with after-tax non-qualified funds, a portion of each monthly payout is considered a tax-free return of your original principal, determined by the IRS <em>Exclusion Ratio</em>. Only the interest earnings portion is subject to ordinary income tax. Qualified annuities funded with pre-tax IRA or 401(k) dollars are taxed as ordinary income upon distribution.
            </p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let currSymbol = '$';
    let currentMode = 'payout'; // 'payout' or 'accumulation'

    // Tabs
    const tabPayout = document.getElementById('tabPayout');
    const tabAccumulation = document.getElementById('tabAccumulation');

    // Inputs
    const initialPrincipal = document.getElementById('initialPrincipal');
    const monthlyContrib = document.getElementById('monthlyContrib');
    const annualInterestRate = document.getElementById('annualInterestRate');
    const compoundingFreq = document.getElementById('compoundingFreq');
    const deferralYears = document.getElementById('deferralYears');
    const payoutYears = document.getElementById('payoutYears');
    const payoutStructure = document.getElementById('payoutStructure');
    const payoutFrequency = document.getElementById('payoutFrequency');

    // Form fields conditional visibility
    const fieldPeriodicContrib = document.getElementById('fieldPeriodicContrib');
    const fieldDeferralYears = document.getElementById('fieldDeferralYears');
    const fieldPayoutYears = document.getElementById('fieldPayoutYears');
    const fieldPayoutStructure = document.getElementById('fieldPayoutStructure');
    const lblPrincipal = document.getElementById('lblPrincipal');
    const subPrincipal = document.getElementById('subPrincipal');

    // Outputs
    const annuityBigResult = document.getElementById('annuityBigResult');
    const annuityBadgeTag = document.getElementById('annuityBadgeTag');
    const annuitySummaryDesc = document.getElementById('annuitySummaryDesc');
    const annuityMainValTitle = document.getElementById('annuityMainValTitle');

    const lblMetric1 = document.getElementById('lblMetric1');
    const valMetric1 = document.getElementById('valMetric1');
    const lblMetric2 = document.getElementById('lblMetric2');
    const valMetric2 = document.getElementById('valMetric2');
    const lblMetric3 = document.getElementById('lblMetric3');
    const valMetric3 = document.getElementById('valMetric3');
    const lblMetric4 = document.getElementById('lblMetric4');
    const valMetric4 = document.getElementById('valMetric4');
    const annuityTableBody = document.getElementById('annuityTableBody');

    const btnResetAnnuity = document.getElementById('btnResetAnnuity');
    const currPills = document.querySelectorAll('.annuityCurrPill');
    const prefixSpans = document.querySelectorAll('.annuityInputPrefix');

    // Currency Switcher
    currPills.forEach(pill => {
        pill.addEventListener('click', function() {
            currPills.forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            currSymbol = this.getAttribute('data-symbol');
            prefixSpans.forEach(span => {
                span.textContent = currSymbol;
            });
            calculateAnnuity();
        });
    });

    // Tab switching
    tabPayout.addEventListener('click', function () {
        tabPayout.classList.add('active');
        tabAccumulation.classList.remove('active');
        currentMode = 'payout';

        fieldPeriodicContrib.style.display = 'none';
        fieldDeferralYears.style.display = 'none';
        fieldPayoutYears.style.display = 'block';
        fieldPayoutStructure.style.display = 'block';

        lblPrincipal.textContent = 'Initial Premium / Principal';
        subPrincipal.textContent = 'Lump sum deposited into the annuity contract';

        annuityBadgeTag.textContent = 'Monthly Payout Distribution';
        annuityMainValTitle.textContent = 'Monthly Payout';
        annuitySummaryDesc.textContent = 'Guaranteed ongoing regular payments throughout the payout term';

        lblMetric1.textContent = 'Total Premium Invested';
        lblMetric2.textContent = 'Total Interest Earned';
        lblMetric3.textContent = 'Total Cumulative Payout';
        lblMetric4.textContent = 'Annualized Income';

        calculateAnnuity();
    });

    tabAccumulation.addEventListener('click', function () {
        tabAccumulation.classList.add('active');
        tabPayout.classList.remove('active');
        currentMode = 'accumulation';

        fieldPeriodicContrib.style.display = 'block';
        fieldDeferralYears.style.display = 'block';
        fieldPayoutYears.style.display = 'none';
        fieldPayoutStructure.style.display = 'none';

        lblPrincipal.textContent = 'Starting Investment / Deposit';
        subPrincipal.textContent = 'Initial balance at the beginning of accumulation';

        annuityBadgeTag.textContent = 'Future Value at Maturity';
        annuityMainValTitle.textContent = 'Accumulated Future Value';
        annuitySummaryDesc.textContent = 'Total balance accumulated at the end of the deferral term';

        lblMetric1.textContent = 'Total Starting Deposit';
        lblMetric2.textContent = 'Total Contributions';
        lblMetric3.textContent = 'Total Interest Earned';
        lblMetric4.textContent = 'Future Account Value';

        calculateAnnuity();
    });

    function fmt(val) {
        return currSymbol + Math.round(val).toLocaleString();
    }

    function calculateAnnuity() {
        const principal = Math.max(0, parseFloat(initialPrincipal.value) || 0);
        const annualRate = Math.max(0, parseFloat(annualInterestRate.value) || 0) / 100;
        const pFreq = parseInt(payoutFrequency.value) || 12;

        if (currentMode === 'payout') {
            // Immediate Payout mode (SPIA)
            const years = Math.max(1, parseFloat(payoutYears.value) || 20);
            const totalPeriods = years * pFreq;
            const periodRate = annualRate / pFreq;

            // Adjust for structure (Life only gets ~8% higher payout, cash refund gets ~5% lower)
            let structureFactor = 1.0;
            if (payoutStructure.value === 'life_only') structureFactor = 1.08;
            if (payoutStructure.value === 'life_cash_refund') structureFactor = 0.95;

            let paymentPerPeriod = 0;
            if (periodRate > 0) {
                paymentPerPeriod = (principal * periodRate) / (1 - Math.pow(1 + periodRate, -totalPeriods));
            } else {
                paymentPerPeriod = principal / totalPeriods;
            }
            paymentPerPeriod *= structureFactor;

            const monthlyEquivalent = (pFreq === 12) ? paymentPerPeriod : (paymentPerPeriod * pFreq) / 12;
            const annualIncome = paymentPerPeriod * pFreq;
            const totalPayout = paymentPerPeriod * totalPeriods;
            const totalInterest = Math.max(0, totalPayout - principal);

            annuityBigResult.textContent = fmt(monthlyEquivalent);
            valMetric1.textContent = fmt(principal);
            valMetric2.textContent = fmt(totalInterest);
            valMetric3.textContent = fmt(totalPayout);
            valMetric4.textContent = fmt(annualIncome);

            annuityTableBody.innerHTML = `
                <tr>
                    <td>Initial Premium Deposited</td>
                    <td class="amount">${fmt(principal)}</td>
                </tr>
                <tr>
                    <td>Guaranteed Interest Rate</td>
                    <td class="amount">${(annualRate * 100).toFixed(2)}%</td>
                </tr>
                <tr>
                    <td>Payout Duration</td>
                    <td class="amount">${years} Years (${totalPeriods} Periods)</td>
                </tr>
                <tr>
                    <td>Payout Structure</td>
                    <td class="amount">${payoutStructure.options[payoutStructure.selectedIndex].text}</td>
                </tr>
                <tr style="background: #faf5ff; font-weight: 700;">
                    <td>Payment Per Period (${pFreq === 12 ? 'Monthly' : pFreq === 4 ? 'Quarterly' : 'Annual'})</td>
                    <td class="amount" style="color: #9333ea;">${fmt(paymentPerPeriod)}</td>
                </tr>
                <tr style="font-weight: 700;">
                    <td>Equivalent Monthly Income</td>
                    <td class="amount">${fmt(monthlyEquivalent)} / mo</td>
                </tr>
                <tr>
                    <td>Total Interest Paid by Insurer</td>
                    <td class="amount" style="color: #059669;">+${fmt(totalInterest)}</td>
                </tr>
                <tr style="background: #f3e8ff; font-weight: 800; font-size: 15px;">
                    <td>Total Lifetime Benefit Distributed</td>
                    <td class="amount" style="color: #7e22ce;">${fmt(totalPayout)}</td>
                </tr>
            `;

        } else {
            // Deferred Accumulation mode
            const deferYears = Math.max(1, parseFloat(deferralYears.value) || 10);
            const mContrib = Math.max(0, parseFloat(monthlyContrib.value) || 0);
            const cFreq = parseInt(compoundingFreq.value) || 12;
            const compRate = annualRate / cFreq;
            const totalCompoundPeriods = deferYears * cFreq;

            // Future value of lump sum
            const fvPrincipal = principal * Math.pow(1 + compRate, totalCompoundPeriods);

            // Future value of monthly contributions
            // Convert monthly contrib to periodic rate
            let fvContributions = 0;
            const totalMonths = deferYears * 12;
            const monthlyRate = annualRate / 12;
            if (mContrib > 0) {
                if (monthlyRate > 0) {
                    fvContributions = mContrib * ((Math.pow(1 + monthlyRate, totalMonths) - 1) / monthlyRate);
                } else {
                    fvContributions = mContrib * totalMonths;
                }
            }

            const totalFutureValue = fvPrincipal + fvContributions;
            const totalDeposited = principal + (mContrib * totalMonths);
            const totalInterestEarned = Math.max(0, totalFutureValue - totalDeposited);

            annuityBigResult.textContent = fmt(totalFutureValue);
            valMetric1.textContent = fmt(principal);
            valMetric2.textContent = fmt(mContrib * totalMonths);
            valMetric3.textContent = fmt(totalInterestEarned);
            valMetric4.textContent = fmt(totalFutureValue);

            annuityTableBody.innerHTML = `
                <tr>
                    <td>Initial Starting Deposit</td>
                    <td class="amount">${fmt(principal)}</td>
                </tr>
                <tr>
                    <td>Monthly Deposits (${mContrib > 0 ? fmt(mContrib) + '/mo' : '$0'})</td>
                    <td class="amount">${fmt(mContrib * totalMonths)}</td>
                </tr>
                <tr>
                    <td>Total Principal Invested</td>
                    <td class="amount">${fmt(totalDeposited)}</td>
                </tr>
                <tr>
                    <td>Guaranteed Annual Return</td>
                    <td class="amount">${(annualRate * 100).toFixed(2)}%</td>
                </tr>
                <tr>
                    <td>Accumulation Duration</td>
                    <td class="amount">${deferYears} Years</td>
                </tr>
                <tr>
                    <td>Total Compound Interest Earned</td>
                    <td class="amount" style="color: #059669;">+${fmt(totalInterestEarned)}</td>
                </tr>
                <tr style="background: #faf5ff; font-weight: 800; font-size: 15px;">
                    <td>Final Account Balance at Maturity</td>
                    <td class="amount" style="color: #9333ea;">${fmt(totalFutureValue)}</td>
                </tr>
            `;
        }
    }

    // Event listeners
    const allInputs = [
        initialPrincipal, monthlyContrib, annualInterestRate,
        compoundingFreq, deferralYears, payoutYears,
        payoutStructure, payoutFrequency
    ];
    allInputs.forEach(el => {
        el.addEventListener('input', calculateAnnuity);
        el.addEventListener('change', calculateAnnuity);
    });

    btnResetAnnuity.addEventListener('click', function() {
        initialPrincipal.value = 250000;
        monthlyContrib.value = 500;
        annualInterestRate.value = 5.5;
        compoundingFreq.value = "12";
        deferralYears.value = 10;
        payoutYears.value = 20;
        payoutStructure.value = "period_certain";
        payoutFrequency.value = "12";
        calculateAnnuity();
    });

    calculateAnnuity();
});
</script>
@endsection