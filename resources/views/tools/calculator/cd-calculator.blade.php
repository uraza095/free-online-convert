@extends('layouts.app', ['title' => 'CD Calculator - Certificate of Deposit Interest & APY Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .cdCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .cdCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .cdCalcBadge {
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
    .cdCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .cdCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .cdCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Grid Layout */
    .cdGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .cdCol {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
    }
    .cdColTitle {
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

    .cdField {
        margin-bottom: 16px;
    }
    .cdField:last-child {
        margin-bottom: 0;
    }
    .cdLabel {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 6px;
    }
    .cdSubLabel {
        font-size: 11px;
        color: #64748b;
        font-weight: normal;
        margin-top: 2px;
    }
    .cdInputWrap {
        position: relative;
        display: flex;
        align-items: center;
    }
    .cdInputPrefix {
        position: absolute;
        left: 14px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }
    .cdInputSuffix {
        position: absolute;
        right: 14px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }
    .cdInput {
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
    .cdInput.noPrefix {
        padding-left: 14px;
    }
    .cdInput.hasSuffix {
        padding-right: 36px;
    }
    .cdInput:focus {
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.15);
    }
    .cdSelect {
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
    .cdCurrBar {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .cdCurrPill {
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
    .cdCurrPill.active {
        background: #059669;
        color: #ffffff;
        border-color: #059669;
    }

    /* Results section */
    .cdResultBox {
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 24px;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        transition: all 0.2s ease;
    }
    .cdResultHeader {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        flex-wrap: wrap;
        gap: 10px;
    }
    .cdResultTag {
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 6px 14px;
        border-radius: 99px;
        background: #dcfce7;
        color: #15803d;
    }
    .cdResultBigVal {
        font-size: 38px;
        font-weight: 900;
        color: #0f172a;
        line-height: 1.1;
    }
    .cdResultSubText {
        font-size: 14px;
        color: #475569;
        margin-top: 4px;
    }

    /* Stat cards */
    .cdMetricsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .cdMetricCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .cdMetricLabel {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-bottom: 6px;
    }
    .cdMetricVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
    }

    .cdTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }
    .cdTable th, .cdTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
    }
    .cdTable th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        text-align: left;
    }
    .cdTable td.amount {
        text-align: right;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
    }

    .cdActionBtns {
        display: flex;
        gap: 12px;
        justify-content: center;
        margin-top: 20px;
    }
    .cdBtn {
        padding: 10px 22px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        border: none;
        transition: all 0.15s ease;
    }
    .cdBtnReset {
        background: #e2e8f0;
        color: #334155;
    }
    .cdBtnReset:hover {
        background: #cbd5e1;
    }

    /* Content & Guide sections */
    .cdContentCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 32px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
        color: #334155;
        line-height: 1.7;
    }
    .cdContentCard h2 {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        margin: 28px 0 12px 0;
    }
    .cdContentCard h2:first-child {
        margin-top: 0;
    }
    .cdContentCard h3 {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin: 20px 0 8px 0;
    }
    .cdContentCard p {
        margin-bottom: 16px;
        color: #475569;
    }
    .cdContentCard ul {
        margin-bottom: 16px;
        padding-left: 20px;
    }
    .cdContentCard li {
        margin-bottom: 8px;
    }
</style>

<div class="container py-4">
    <div class="cdCalcWrap">
        <!-- Header -->
        <div class="cdCalcHeader">
            <span class="cdCalcBadge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                Fixed Income & Guaranteed Return
            </span>
            <h1 class="cdCalcTitle">CD Calculator</h1>
            <p class="cdCalcSub">
                Calculate total interest earned, final maturity value, and Annual Percentage Yield (APY) for Certificates of Deposit across various terms and compounding frequencies.
            </p>
        </div>

        <!-- Currency Selector -->
        <div class="cdCurrBar">
            <span style="font-size: 13px; font-weight: 700; color: #64748b;">Currency:</span>
            <button type="button" class="cdCurrPill active" data-symbol="$" data-code="USD">$ USD</button>
            <button type="button" class="cdCurrPill" data-symbol="€" data-code="EUR">€ EUR</button>
            <button type="button" class="cdCurrPill" data-symbol="£" data-code="GBP">£ GBP</button>
            <button type="button" class="cdCurrPill" data-symbol="₹" data-code="INR">₹ INR</button>
            <button type="button" class="cdCurrPill" data-symbol="C$" data-code="CAD">C$ CAD</button>
            <button type="button" class="cdCurrPill" data-symbol="A$" data-code="AUD">A$ AUD</button>
        </div>

        <!-- Main Calculator Card -->
        <div class="cdCalcCard">
            <div class="cdGrid">
                <!-- Column 1: Deposit & Rates -->
                <div class="cdCol">
                    <div class="cdColTitle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 18V6"/></svg>
                        Deposit & Rate Details
                    </div>

                    <div class="cdField">
                        <label class="cdLabel" for="initialDeposit">Initial Deposit Amount</label>
                        <div class="cdInputWrap">
                            <span class="cdInputPrefix">$</span>
                            <input type="number" id="initialDeposit" class="cdInput" value="25000" min="100" step="500">
                        </div>
                        <div class="cdSubLabel">Lump sum deposited into the Certificate of Deposit</div>
                    </div>

                    <div class="cdField">
                        <label class="cdLabel" for="interestRateAPY">Interest Rate (APY or APR)</label>
                        <div class="cdInputWrap">
                            <input type="number" id="interestRateAPY" class="cdInput noPrefix hasSuffix" value="5.25" min="0.1" max="20" step="0.05">
                            <span class="cdInputSuffix">%</span>
                        </div>
                        <div class="cdSubLabel">Fixed rate guaranteed by the bank or credit union</div>
                    </div>

                    <div class="cdField">
                        <label class="cdLabel" for="compoundingSchedule">Compounding Frequency</label>
                        <select id="compoundingSchedule" class="cdSelect">
                            <option value="365" selected>Daily (365/yr - Highest yield standard)</option>
                            <option value="12">Monthly (12/yr)</option>
                            <option value="4">Quarterly (4/yr)</option>
                            <option value="2">Semi-Annually (2/yr)</option>
                            <option value="1">Annually (1/yr)</option>
                        </select>
                    </div>
                </div>

                <!-- Column 2: Term Duration & Penalty -->
                <div class="cdCol">
                    <div class="cdColTitle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        CD Term & Early Withdrawal
                    </div>

                    <div class="cdField">
                        <label class="cdLabel" for="cdTermMonths">Term Length</label>
                        <div class="cdInputWrap">
                            <input type="number" id="cdTermMonths" class="cdInput noPrefix hasSuffix" value="12" min="1" max="120" step="1">
                            <span class="cdInputSuffix">months</span>
                        </div>
                        <div class="cdSubLabel">Popular terms: 6 months, 12 months (1 yr), 24 months, 60 months</div>
                    </div>

                    <div class="cdField">
                        <label class="cdLabel" for="earlyPenaltyMonths">Early Withdrawal Penalty (Optional)</label>
                        <div class="cdInputWrap">
                            <input type="number" id="earlyPenaltyMonths" class="cdInput noPrefix hasSuffix" value="3" min="0" max="24" step="1">
                            <span class="cdInputSuffix">mos interest</span>
                        </div>
                        <div class="cdSubLabel">Typically 90 to 180 days of simple interest forfeited for early exit</div>
                    </div>

                    <div class="cdField">
                        <label class="cdLabel" for="taxRateCD">Marginal Income Tax Bracket</label>
                        <div class="cdInputWrap">
                            <input type="number" id="taxRateCD" class="cdInput noPrefix hasSuffix" value="22" min="0" max="50" step="1">
                            <span class="cdInputSuffix">%</span>
                        </div>
                        <div class="cdSubLabel">CD interest is federally taxable as ordinary income in year earned</div>
                    </div>
                </div>
            </div>

            <!-- Big Result Box -->
            <div id="cdResultBox" class="cdResultBox">
                <div class="cdResultHeader">
                    <div>
                        <span id="cdResultTag" class="cdResultTag">Maturity Value in 12 Months</span>
                        <div class="cdResultSubText" id="cdResultSub">Total account balance available at maturity date</div>
                    </div>
                    <div style="text-align: right;">
                        <div style="font-size: 13px; font-weight: 700; color: #64748b;">Balance at Maturity</div>
                        <div id="cdBigMaturity" class="cdResultBigVal">$26,346</div>
                    </div>
                </div>
            </div>

            <!-- Metric Cards -->
            <div class="cdMetricsGrid">
                <div class="cdMetricCard">
                    <div class="cdMetricLabel">Total Interest Earned</div>
                    <div id="metricTotalInterest" class="cdMetricVal" style="color: #059669;">$1,346</div>
                </div>
                <div class="cdMetricCard">
                    <div class="cdMetricLabel">Effective APY</div>
                    <div id="metricEffectiveAPY" class="cdMetricVal" style="color: #2563eb;">5.39%</div>
                </div>
                <div class="cdMetricCard">
                    <div class="cdMetricLabel">After-Tax Net Profit</div>
                    <div id="metricAfterTaxReturn" class="cdMetricVal">$1,050</div>
                </div>
                <div class="cdMetricCard">
                    <div class="cdMetricLabel">Early Exit Penalty</div>
                    <div id="metricPenaltyAmount" class="cdMetricVal" style="color: #dc2626;">-$328</div>
                </div>
            </div>

            <!-- Detailed Breakdown Table -->
            <div style="overflow-x: auto; margin-bottom: 20px;">
                <table class="cdTable">
                    <thead>
                        <tr>
                            <th>CD Calculation Factor</th>
                            <th class="amount">Summary / Value</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Initial Principal Deposit</td>
                            <td class="amount" id="rowPrincipal">$25,000</td>
                        </tr>
                        <tr>
                            <td>Stated Interest Rate</td>
                            <td class="amount" id="rowStatedRate">5.25%</td>
                        </tr>
                        <tr>
                            <td>Compounding Schedule</td>
                            <td class="amount" id="rowCompounding">Daily (365 times/year)</td>
                        </tr>
                        <tr>
                            <td>Effective Annual Percentage Yield (APY)</td>
                            <td class="amount" id="rowAPY" style="color: #2563eb; font-weight: 700;">5.39%</td>
                        </tr>
                        <tr>
                            <td>Term Length</td>
                            <td class="amount" id="rowTermLength">12 Months (1.0 Year)</td>
                        </tr>
                        <tr style="font-weight: 700;">
                            <td>Total Pre-Tax Interest Earned</td>
                            <td class="amount" id="rowInterestEarned" style="color: #059669;">+$1,346</td>
                        </tr>
                        <tr style="background: #f0fdf4; font-weight: 800; font-size: 15px;">
                            <td>Final Maturity Balance (Principal + Interest)</td>
                            <td class="amount" id="rowFinalMaturity" style="color: #15803d;">$26,346</td>
                        </tr>
                        <tr>
                            <td>Estimated Income Tax on Interest (22% Bracket)</td>
                            <td class="amount" id="rowTaxAmount" style="color: #dc2626;">-$296</td>
                        </tr>
                        <tr style="font-weight: 700;">
                            <td>Net After-Tax Profit</td>
                            <td class="amount" id="rowNetProfit" style="color: #059669;">$1,050</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="cdActionBtns">
                <button type="button" id="btnResetCD" class="cdBtn cdBtnReset">Reset Defaults</button>
            </div>
        </div>

        <!-- Educational Guide and Content -->
        <div class="cdContentCard">
            <h2>Understanding Certificates of Deposit (CDs)</h2>
            <p>
                A Certificate of Deposit (CD) is a federally insured time-deposit account offered by banks and credit unions. When you purchase a CD, you agree to leave your funds untouched for a specified period (the "term"), ranging from one month to five or ten years, in exchange for a guaranteed, fixed interest rate.
            </p>

            <h3>How CD Compound Interest Works</h3>
            <p>
                Most modern banks compound CD interest daily or monthly, calculating interest on both your principal and the previously accumulated interest:
            </p>
            <p style="background: #f8fafc; padding: 14px 18px; border-left: 4px solid #059669; border-radius: 6px; font-weight: 600; color: #0f172a;">
                A = P × (1 + r/n)<sup>(n × t)</sup>
            </p>
            <p>
                Because compounding occurs throughout the year, the <strong>Annual Percentage Yield (APY)</strong> will always be slightly higher than the nominal stated interest rate ($r$).
            </p>

            <h3>The CD Laddering Strategy</h3>
            <p>
                A popular personal finance technique to optimize liquidity while capturing peak interest rates is a <strong>CD Ladder</strong>:
            </p>
            <ul>
                <li>Divide your total savings equally across multiple CD terms (e.g., 1-year, 2-year, 3-year, 4-year, and 5-year CDs).</li>
                <li>As the shortest 1-year CD matures, roll it over into a new 5-year CD at the prevailing interest rate.</li>
                <li>This strategy gives you access to a portion of your cash penalty-free every 12 months while keeping the majority compounding at long-term yields.</li>
            </ul>

            <h3>FDIC and NCUA Insurance</h3>
            <p>
                CDs are considered among the safest financial instruments available. Deposits at banks are backed by the <strong>FDIC (Federal Deposit Insurance Corporation)</strong> up to $250,000 per depositor, per insured institution. Credit union share certificates are identically protected up to $250,000 by the <strong>NCUA (National Credit Union Administration)</strong>.
            </p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let currSymbol = '$';

    // Inputs
    const initialDeposit = document.getElementById('initialDeposit');
    const interestRateAPY = document.getElementById('interestRateAPY');
    const compoundingSchedule = document.getElementById('compoundingSchedule');
    const cdTermMonths = document.getElementById('cdTermMonths');
    const earlyPenaltyMonths = document.getElementById('earlyPenaltyMonths');
    const taxRateCD = document.getElementById('taxRateCD');

    // Outputs
    const cdBigMaturity = document.getElementById('cdBigMaturity');
    const cdResultTag = document.getElementById('cdResultTag');
    const cdResultSub = document.getElementById('cdResultSub');

    const metricTotalInterest = document.getElementById('metricTotalInterest');
    const metricEffectiveAPY = document.getElementById('metricEffectiveAPY');
    const metricAfterTaxReturn = document.getElementById('metricAfterTaxReturn');
    const metricPenaltyAmount = document.getElementById('metricPenaltyAmount');

    const rowPrincipal = document.getElementById('rowPrincipal');
    const rowStatedRate = document.getElementById('rowStatedRate');
    const rowCompounding = document.getElementById('rowCompounding');
    const rowAPY = document.getElementById('rowAPY');
    const rowTermLength = document.getElementById('rowTermLength');
    const rowInterestEarned = document.getElementById('rowInterestEarned');
    const rowFinalMaturity = document.getElementById('rowFinalMaturity');
    const rowTaxAmount = document.getElementById('rowTaxAmount');
    const rowNetProfit = document.getElementById('rowNetProfit');

    const btnResetCD = document.getElementById('btnResetCD');
    const currPills = document.querySelectorAll('.cdCurrPill');
    const prefixSpans = document.querySelectorAll('.cdInputPrefix');

    // Currency Switcher
    currPills.forEach(pill => {
        pill.addEventListener('click', function() {
            currPills.forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            currSymbol = this.getAttribute('data-symbol');
            prefixSpans.forEach(span => {
                span.textContent = currSymbol;
            });
            calculateCD();
        });
    });

    function fmt(val) {
        return currSymbol + Math.round(val).toLocaleString();
    }

    function calculateCD() {
        const principal = Math.max(0, parseFloat(initialDeposit.value) || 0);
        const nominalRate = Math.max(0, parseFloat(interestRateAPY.value) || 0) / 100;
        const n = parseInt(compoundingSchedule.value) || 365;
        const months = Math.max(1, parseFloat(cdTermMonths.value) || 12);
        const penaltyMos = Math.max(0, parseFloat(earlyPenaltyMonths.value) || 0);
        const taxRate = Math.max(0, parseFloat(taxRateCD.value) || 0) / 100;

        const years = months / 12;

        // Effective APY = (1 + r/n)^n - 1
        const apy = Math.pow(1 + (nominalRate / n), n) - 1;

        // Future Value at Maturity = P * (1 + r/n)^(n * t)
        const totalPeriods = n * years;
        const maturityValue = principal * Math.pow(1 + (nominalRate / n), totalPeriods);
        const totalInterest = Math.max(0, maturityValue - principal);

        // Taxes
        const taxAmount = totalInterest * taxRate;
        const afterTaxProfit = Math.max(0, totalInterest - taxAmount);

        // Early withdrawal penalty: usually X months of simple interest
        // Penalty = P * r * (penaltyMos / 12)
        const penaltyAmount = principal * nominalRate * (penaltyMos / 12);

        // Date projection
        const now = new Date();
        now.setMonth(now.getMonth() + Math.round(months));
        const maturityDateStr = now.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });

        // Update Big Card
        cdBigMaturity.textContent = fmt(maturityValue);
        cdResultTag.textContent = `Maturity in ${months} Months (${years.toFixed(1)} yrs)`;
        cdResultSub.textContent = `Guaranteed full payout on ${maturityDateStr}`;

        // Update Metrics
        metricTotalInterest.textContent = fmt(totalInterest);
        metricEffectiveAPY.textContent = (apy * 100).toFixed(2) + '%';
        metricAfterTaxReturn.textContent = fmt(afterTaxProfit);
        metricPenaltyAmount.textContent = penaltyMos > 0 ? '-' + fmt(penaltyAmount) : '$0';

        // Update Table
        rowPrincipal.textContent = fmt(principal);
        rowStatedRate.textContent = (nominalRate * 100).toFixed(2) + '%';
        rowCompounding.textContent = compoundingSchedule.options[compoundingSchedule.selectedIndex].text;
        rowAPY.textContent = (apy * 100).toFixed(2) + '%';
        rowTermLength.textContent = `${months} Months (${years.toFixed(1)} Year${years === 1 ? '' : 's'})`;
        rowInterestEarned.textContent = '+' + fmt(totalInterest);
        rowFinalMaturity.textContent = fmt(maturityValue);
        rowTaxAmount.textContent = '-' + fmt(taxAmount);
        rowNetProfit.textContent = fmt(afterTaxProfit);
    }

    const allInputs = [initialDeposit, interestRateAPY, compoundingSchedule, cdTermMonths, earlyPenaltyMonths, taxRateCD];
    allInputs.forEach(el => {
        el.addEventListener('input', calculateCD);
        el.addEventListener('change', calculateCD);
    });

    btnResetCD.addEventListener('click', function() {
        initialDeposit.value = 25000;
        interestRateAPY.value = 5.25;
        compoundingSchedule.value = "365";
        cdTermMonths.value = 12;
        earlyPenaltyMonths.value = 3;
        taxRateCD.value = 22;
        calculateCD();
    });

    calculateCD();
});
</script>
@endsection