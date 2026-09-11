@extends('layouts.app', ['title' => 'Annuity Payout Calculator - Monthly Income & Distribution Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .payoutCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .payoutCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .payoutCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(13, 148, 136, 0.15) 0%, rgba(20, 184, 166, 0.15) 100%);
        color: #0d9488;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .payoutCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .payoutCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .payoutCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Grid Layout */
    .payoutGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .payoutCol {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
    }
    .payoutColTitle {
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

    .payoutField {
        margin-bottom: 16px;
    }
    .payoutField:last-child {
        margin-bottom: 0;
    }
    .payoutLabel {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 6px;
    }
    .payoutSubLabel {
        font-size: 11px;
        color: #64748b;
        font-weight: normal;
        margin-top: 2px;
    }
    .payoutInputWrap {
        position: relative;
        display: flex;
        align-items: center;
    }
    .payoutInputPrefix {
        position: absolute;
        left: 14px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }
    .payoutInputSuffix {
        position: absolute;
        right: 14px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }
    .payoutInput {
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
    .payoutInput.noPrefix {
        padding-left: 14px;
    }
    .payoutInput.hasSuffix {
        padding-right: 36px;
    }
    .payoutInput:focus {
        border-color: #0d9488;
        box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.15);
    }
    .payoutSelect {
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
    .payoutCurrBar {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .payoutCurrPill {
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
    .payoutCurrPill.active {
        background: #0d9488;
        color: #ffffff;
        border-color: #0d9488;
    }

    /* Results section */
    .payoutResultBox {
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 24px;
        background: #f0fdfa;
        border: 1px solid #99f6e4;
        transition: all 0.2s ease;
    }
    .payoutResultHeader {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        flex-wrap: wrap;
        gap: 10px;
    }
    .payoutResultTag {
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 6px 14px;
        border-radius: 99px;
        background: #ccfbf1;
        color: #0f766e;
    }
    .payoutResultBigVal {
        font-size: 38px;
        font-weight: 900;
        color: #0f172a;
        line-height: 1.1;
    }
    .payoutResultSubText {
        font-size: 14px;
        color: #475569;
        margin-top: 4px;
    }

    /* Stat cards */
    .payoutMetricsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .payoutMetricCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .payoutMetricLabel {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-bottom: 6px;
    }
    .payoutMetricVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
    }

    /* Breakdown Table */
    .payoutTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }
    .payoutTable th, .payoutTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
    }
    .payoutTable th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        text-align: left;
    }
    .payoutTable td.amount {
        text-align: right;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
    }

    .payoutActionBtns {
        display: flex;
        gap: 12px;
        justify-content: center;
        margin-top: 20px;
    }
    .payoutBtn {
        padding: 10px 22px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        border: none;
        transition: all 0.15s ease;
    }
    .payoutBtnReset {
        background: #e2e8f0;
        color: #334155;
    }
    .payoutBtnReset:hover {
        background: #cbd5e1;
    }

    /* Content & Guide sections */
    .payoutContentCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 32px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
        color: #334155;
        line-height: 1.7;
    }
    .payoutContentCard h2 {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        margin: 28px 0 12px 0;
    }
    .payoutContentCard h2:first-child {
        margin-top: 0;
    }
    .payoutContentCard h3 {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin: 20px 0 8px 0;
    }
    .payoutContentCard p {
        margin-bottom: 16px;
        color: #475569;
    }
    .payoutContentCard ul {
        margin-bottom: 16px;
        padding-left: 20px;
    }
    .payoutContentCard li {
        margin-bottom: 8px;
    }
</style>

<div class="container py-4">
    <div class="payoutCalcWrap">
        <!-- Header -->
        <div class="payoutCalcHeader">
            <span class="payoutCalcBadge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                Income Distribution & Cash Flow
            </span>
            <h1 class="payoutCalcTitle">Annuity Payout Calculator</h1>
            <p class="payoutCalcSub">
                Calculate regular monthly, quarterly, or annual income disbursements from your annuity principal, tax-free return of basis, and total cumulative payouts.
            </p>
        </div>

        <!-- Currency Selector -->
        <div class="payoutCurrBar">
            <span style="font-size: 13px; font-weight: 700; color: #64748b;">Currency:</span>
            <button type="button" class="payoutCurrPill active" data-symbol="$" data-code="USD">$ USD</button>
            <button type="button" class="payoutCurrPill" data-symbol="€" data-code="EUR">€ EUR</button>
            <button type="button" class="payoutCurrPill" data-symbol="£" data-code="GBP">£ GBP</button>
            <button type="button" class="payoutCurrPill" data-symbol="₹" data-code="INR">₹ INR</button>
            <button type="button" class="payoutCurrPill" data-symbol="C$" data-code="CAD">C$ CAD</button>
            <button type="button" class="payoutCurrPill" data-symbol="A$" data-code="AUD">A$ AUD</button>
        </div>

        <!-- Main Calculator Card -->
        <div class="payoutCalcCard">
            <div class="payoutGrid">
                <!-- Column 1: Investment Capital & Rate -->
                <div class="payoutCol">
                    <div class="payoutColTitle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0d9488" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                        Capital & Growth Rate
                    </div>

                    <div class="payoutField">
                        <label class="payoutLabel" for="investedPrincipal">Total Annuity Balance / Premium</label>
                        <div class="payoutInputWrap">
                            <span class="payoutInputPrefix">$</span>
                            <input type="number" id="investedPrincipal" class="payoutInput" value="300000" min="5000" step="5000">
                        </div>
                        <div class="payoutSubLabel">Starting principal available for periodic payouts</div>
                    </div>

                    <div class="payoutField">
                        <label class="payoutLabel" for="growthRate">Expected Annual Return / Interest Rate</label>
                        <div class="payoutInputWrap">
                            <input type="number" id="growthRate" class="payoutInput noPrefix hasSuffix" value="5.0" min="0" max="15" step="0.1">
                            <span class="payoutInputSuffix">%</span>
                        </div>
                        <div class="payoutSubLabel">Guaranteed or conservative annual yield on remaining balance</div>
                    </div>

                    <div class="payoutField">
                        <label class="payoutLabel" for="distributionFreq">Distribution Frequency</label>
                        <select id="distributionFreq" class="payoutSelect">
                            <option value="12" selected>Monthly Checks (12 times / year)</option>
                            <option value="4">Quarterly Checks (4 times / year)</option>
                            <option value="2">Semi-Annual Checks (2 times / year)</option>
                            <option value="1">Annual Check (1 time / year)</option>
                        </select>
                    </div>
                </div>

                <!-- Column 2: Timeline & Tax Status -->
                <div class="payoutCol">
                    <div class="payoutColTitle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6366f1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        Payout Duration & Taxation
                    </div>

                    <div class="payoutField">
                        <label class="payoutLabel" for="yearsPayout">Payout Term (Years)</label>
                        <div class="payoutInputWrap">
                            <input type="number" id="yearsPayout" class="payoutInput noPrefix hasSuffix" value="20" min="1" max="45" step="1">
                            <span class="payoutInputSuffix">yrs</span>
                        </div>
                        <div class="payoutSubLabel">Length of the distribution period (e.g., 20 years = 240 payments)</div>
                    </div>

                    <div class="payoutField">
                        <label class="payoutLabel" for="annuityTaxStatus">Tax Classification</label>
                        <select id="annuityTaxStatus" class="payoutSelect">
                            <option value="non_qualified" selected>Non-Qualified (Funded with after-tax money, partial exclusion)</option>
                            <option value="qualified">Qualified (Funded with pre-tax IRA / 401(k), 100% taxable)</option>
                        </select>
                        <div class="payoutSubLabel">Determines the IRS tax-free principal exclusion ratio</div>
                    </div>

                    <div class="payoutField">
                        <label class="payoutLabel" for="taxBracket">Estimated Retirement Income Tax Bracket</label>
                        <div class="payoutInputWrap">
                            <input type="number" id="taxBracket" class="payoutInput noPrefix hasSuffix" value="22" min="0" max="50" step="1">
                            <span class="payoutInputSuffix">%</span>
                        </div>
                        <div class="payoutSubLabel">Used to calculate net after-tax monthly income</div>
                    </div>
                </div>
            </div>

            <!-- Big Result Box -->
            <div id="payoutResultBox" class="payoutResultBox">
                <div class="payoutResultHeader">
                    <div>
                        <span class="payoutResultTag">Periodic Income Check</span>
                        <div class="payoutResultSubText" id="payoutSummaryText">Guaranteed payout distribution for 20 years</div>
                    </div>
                    <div style="text-align: right;">
                        <div style="font-size: 13px; font-weight: 700; color: #64748b;" id="payoutFrequencyLabel">Monthly Payout</div>
                        <div id="payoutBigVal" class="payoutResultBigVal">$1,980</div>
                    </div>
                </div>
            </div>

            <!-- Metric Cards -->
            <div class="payoutMetricsGrid">
                <div class="payoutMetricCard">
                    <div class="payoutMetricLabel">Annual Gross Payout</div>
                    <div id="metricAnnualGross" class="payoutMetricVal">$23,760</div>
                </div>
                <div class="payoutMetricCard">
                    <div class="payoutMetricLabel">Total Interest Generated</div>
                    <div id="metricTotalInterest" class="payoutMetricVal" style="color: #0d9488;">$175,182</div>
                </div>
                <div class="payoutMetricCard">
                    <div class="payoutMetricLabel">Cumulative Payout Total</div>
                    <div id="metricTotalCumulative" class="payoutMetricVal">$475,182</div>
                </div>
                <div class="payoutMetricCard">
                    <div class="payoutMetricLabel">Estimated Net Monthly (After Tax)</div>
                    <div id="metricNetMonthly" class="payoutMetricVal" style="color: #059669;">$1,789</div>
                </div>
            </div>

            <!-- Detailed Breakdown Table -->
            <div style="overflow-x: auto;">
                <table class="payoutTable">
                    <thead>
                        <tr>
                            <th>Distribution Line Item</th>
                            <th class="amount">Amount / Breakdown</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Starting Capital / Initial Premium</td>
                            <td class="amount" id="rowInitialPrincipal">$0</td>
                        </tr>
                        <tr>
                            <td>Annual Return Rate</td>
                            <td class="amount" id="rowRate">0.0%</td>
                        </tr>
                        <tr>
                            <td>Total Number of Distribution Payments</td>
                            <td class="amount" id="rowTotalPayments">0</td>
                        </tr>
                        <tr style="background: #f0fdfa; font-weight: 700;">
                            <td>Gross Payment Per Distribution</td>
                            <td class="amount" id="rowGrossPayment" style="color: #0d9488;">$0</td>
                        </tr>
                        <tr>
                            <td>Annualized Gross Income</td>
                            <td class="amount" id="rowAnnualized">$0 / yr</td>
                        </tr>
                        <tr>
                            <td>Total Lifetime Interest Earned from Insurer</td>
                            <td class="amount" id="rowInterestEarned" style="color: #0d9488;">+$0</td>
                        </tr>
                        <tr>
                            <td>IRS Exclusion Ratio (Tax-Free Principal Portion)</td>
                            <td class="amount" id="rowExclusionRatio">0.0%</td>
                        </tr>
                        <tr>
                            <td>Taxable Portion Per Payment</td>
                            <td class="amount" id="rowTaxablePortion">$0</td>
                        </tr>
                        <tr>
                            <td>Estimated Income Tax Per Payment</td>
                            <td class="amount" id="rowTaxPerPayment" style="color: #dc2626;">-$0</td>
                        </tr>
                        <tr style="background: #ccfbf1; font-weight: 800; font-size: 15px;">
                            <td>Estimated Net After-Tax Monthly Income</td>
                            <td class="amount" id="rowNetMonthly" style="color: #0f766e;">$0</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="payoutActionBtns">
                <button type="button" id="btnResetPayout" class="payoutBtn payoutBtnReset">Reset Defaults</button>
            </div>
        </div>

        <!-- Educational Guide and Content -->
        <div class="payoutContentCard">
            <h2>How Annuity Payouts are Calculated</h2>
            <p>
                An annuity payout is structured using an amortization formula similar to a reverse loan. Each check you receive consists of two distinct components: a partial return of your original principal, plus interest earned on the remaining undistributed balance.
            </p>

            <h3>The Payout Math Formula</h3>
            <p>
                For a fixed period annuity with periodic compounding rate $r$ and total distribution payments $n$, each payment $PMT$ is calculated as:
            </p>
            <p style="background: #f8fafc; padding: 14px 18px; border-left: 4px solid #0d9488; border-radius: 6px; font-weight: 600; color: #0f172a;">
                PMT = Principal × [ r / (1 - (1 + r)<sup>-n</sup>) ]
            </p>
            <p>
                Because the unpaid balance continues compounding at the contract interest rate, your cumulative total payouts will substantially exceed the original premium deposited.
            </p>

            <h3>Taxation: Qualified vs. Non-Qualified Annuity Payouts</h3>
            <ul>
                <li><strong>Qualified Annuity:</strong> Purchased using pre-tax funds such as a traditional 401(k), 403(b), or traditional rollover IRA. Because you never paid taxes on the initial deposits, <strong>100% of each payout check is taxable</strong> as ordinary income.</li>
                <li><strong>Non-Qualified Annuity:</strong> Funded with post-tax savings (e.g., bank deposits or taxable brokerage). Under the IRS <strong>Exclusion Ratio</strong>, your original basis is returned tax-free over the duration of your payments, and only the interest growth portion is taxed.</li>
            </ul>

            <h3>Maximizing Your Retirement Cash Flow</h3>
            <p>
                Structuring your annuity payouts depends on your specific retirement goals:
            </p>
            <ul>
                <li><strong>Fixed Period (e.g., 10–20 Years):</strong> Guarantees higher monthly checks for a predictable bridge window before Social Security or pensions kick in.</li>
                <li><strong>Lifetime Payouts:</strong> Eliminates longevity risk by providing guaranteed income regardless of how long you live, even if the account balance reaches zero.</li>
                <li><strong>COLA Riders:</strong> Some contracts include an optional Cost-of-Living adjustment (typically 1% to 3% annually) to hedge payouts against inflation over multi-decade retirements.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let currSymbol = '$';

    // Inputs
    const investedPrincipal = document.getElementById('investedPrincipal');
    const growthRate = document.getElementById('growthRate');
    const distributionFreq = document.getElementById('distributionFreq');
    const yearsPayout = document.getElementById('yearsPayout');
    const annuityTaxStatus = document.getElementById('annuityTaxStatus');
    const taxBracket = document.getElementById('taxBracket');

    // Outputs
    const payoutBigVal = document.getElementById('payoutBigVal');
    const payoutSummaryText = document.getElementById('payoutSummaryText');
    const payoutFrequencyLabel = document.getElementById('payoutFrequencyLabel');

    const metricAnnualGross = document.getElementById('metricAnnualGross');
    const metricTotalInterest = document.getElementById('metricTotalInterest');
    const metricTotalCumulative = document.getElementById('metricTotalCumulative');
    const metricNetMonthly = document.getElementById('metricNetMonthly');

    const rowInitialPrincipal = document.getElementById('rowInitialPrincipal');
    const rowRate = document.getElementById('rowRate');
    const rowTotalPayments = document.getElementById('rowTotalPayments');
    const rowGrossPayment = document.getElementById('rowGrossPayment');
    const rowAnnualized = document.getElementById('rowAnnualized');
    const rowInterestEarned = document.getElementById('rowInterestEarned');
    const rowExclusionRatio = document.getElementById('rowExclusionRatio');
    const rowTaxablePortion = document.getElementById('rowTaxablePortion');
    const rowTaxPerPayment = document.getElementById('rowTaxPerPayment');
    const rowNetMonthly = document.getElementById('rowNetMonthly');

    const btnResetPayout = document.getElementById('btnResetPayout');
    const currPills = document.querySelectorAll('.payoutCurrPill');
    const prefixSpans = document.querySelectorAll('.payoutInputPrefix');

    // Currency Switcher
    currPills.forEach(pill => {
        pill.addEventListener('click', function() {
            currPills.forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            currSymbol = this.getAttribute('data-symbol');
            prefixSpans.forEach(span => {
                span.textContent = currSymbol;
            });
            calculatePayout();
        });
    });

    function fmt(val) {
        return currSymbol + Math.round(val).toLocaleString();
    }

    function calculatePayout() {
        const principal = Math.max(0, parseFloat(investedPrincipal.value) || 0);
        const rate = Math.max(0, parseFloat(growthRate.value) || 0) / 100;
        const freq = parseInt(distributionFreq.value) || 12;
        const years = Math.max(1, parseFloat(yearsPayout.value) || 20);
        const bracket = Math.max(0, parseFloat(taxBracket.value) || 0) / 100;
        const isQualified = annuityTaxStatus.value === 'qualified';

        const totalPayments = years * freq;
        const periodRate = rate / freq;

        let grossPayment = 0;
        if (periodRate > 0) {
            grossPayment = (principal * periodRate) / (1 - Math.pow(1 + periodRate, -totalPayments));
        } else {
            grossPayment = principal / totalPayments;
        }

        const annualGross = grossPayment * freq;
        const totalCumulative = grossPayment * totalPayments;
        const totalInterest = Math.max(0, totalCumulative - principal);

        // Tax calculations & exclusion ratio
        let exclusionRatio = 0; // % of payment that is tax free
        let taxablePerPayment = grossPayment;
        if (!isQualified && totalCumulative > 0) {
            exclusionRatio = Math.min(1.0, principal / totalCumulative);
            taxablePerPayment = grossPayment * (1 - exclusionRatio);
        }

        const taxPerPayment = taxablePerPayment * bracket;
        const netPerPayment = Math.max(0, grossPayment - taxPerPayment);
        const netMonthly = (freq === 12) ? netPerPayment : (netPerPayment * freq) / 12;

        // Update Labels based on frequency
        let freqName = 'Monthly';
        if (freq === 4) freqName = 'Quarterly';
        if (freq === 2) freqName = 'Semi-Annual';
        if (freq === 1) freqName = 'Annual';

        payoutFrequencyLabel.textContent = `${freqName} Payout`;
        payoutSummaryText.textContent = `Guaranteed ${freqName.toLowerCase()} payout distribution for ${years} years`;

        // Update Big Display
        payoutBigVal.textContent = fmt(grossPayment);

        // Update Metrics
        metricAnnualGross.textContent = fmt(annualGross);
        metricTotalInterest.textContent = fmt(totalInterest);
        metricTotalCumulative.textContent = fmt(totalCumulative);
        metricNetMonthly.textContent = fmt(netMonthly);

        // Update Breakdown Table
        rowInitialPrincipal.textContent = fmt(principal);
        rowRate.textContent = (rate * 100).toFixed(2) + '%';
        rowTotalPayments.textContent = totalPayments.toLocaleString() + ' payments';
        rowGrossPayment.textContent = fmt(grossPayment) + ` / ${freqName.toLowerCase()}`;
        rowAnnualized.textContent = fmt(annualGross) + ' / yr';
        rowInterestEarned.textContent = '+' + fmt(totalInterest);
        rowExclusionRatio.textContent = isQualified ? '0.0% (Fully Taxable)' : (exclusionRatio * 100).toFixed(1) + '%';
        rowTaxablePortion.textContent = fmt(taxablePerPayment);
        rowTaxPerPayment.textContent = '-' + fmt(taxPerPayment);
        rowNetMonthly.textContent = fmt(netMonthly) + ' / mo';
    }

    const allInputs = [
        investedPrincipal, growthRate, distributionFreq,
        yearsPayout, annuityTaxStatus, taxBracket
    ];
    allInputs.forEach(el => {
        el.addEventListener('input', calculatePayout);
        el.addEventListener('change', calculatePayout);
    });

    btnResetPayout.addEventListener('click', function() {
        investedPrincipal.value = 300000;
        growthRate.value = 5.0;
        distributionFreq.value = "12";
        yearsPayout.value = 20;
        annuityTaxStatus.value = "non_qualified";
        taxBracket.value = 22;
        calculatePayout();
    });

    calculatePayout();
});
</script>
@endsection