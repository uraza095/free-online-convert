@extends('layouts.app', ['title' => 'Social Security Calculator - Retirement Benefits Estimator by Age', 'platforms' => $platforms])

@section('content')
<style>
    .ssCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .ssCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ssCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.15) 0%, rgba(59, 130, 246, 0.15) 100%);
        color: #2563eb;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .ssCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ssCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ssCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Grid Layout */
    .ssGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .ssCol {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
    }
    .ssColTitle {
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

    .ssField {
        margin-bottom: 16px;
    }
    .ssField:last-child {
        margin-bottom: 0;
    }
    .ssLabel {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 6px;
    }
    .ssSubLabel {
        font-size: 11px;
        color: #64748b;
        font-weight: normal;
        margin-top: 2px;
    }
    .ssInputWrap {
        position: relative;
        display: flex;
        align-items: center;
    }
    .ssInputPrefix {
        position: absolute;
        left: 14px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }
    .ssInputSuffix {
        position: absolute;
        right: 14px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }
    .ssInput {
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
    .ssInput.noPrefix {
        padding-left: 14px;
    }
    .ssInput.hasSuffix {
        padding-right: 36px;
    }
    .ssInput:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }
    .ssSelect {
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
    .ssCurrBar {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .ssCurrPill {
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
    .ssCurrPill.active {
        background: #2563eb;
        color: #ffffff;
        border-color: #2563eb;
    }

    /* Results section */
    .ssResultBox {
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 24px;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        transition: all 0.2s ease;
    }
    .ssResultHeader {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        flex-wrap: wrap;
        gap: 10px;
    }
    .ssResultTag {
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 6px 14px;
        border-radius: 99px;
        background: #dbeafe;
        color: #1d4ed8;
    }
    .ssResultBigVal {
        font-size: 38px;
        font-weight: 900;
        color: #0f172a;
        line-height: 1.1;
    }
    .ssResultSubText {
        font-size: 14px;
        color: #475569;
        margin-top: 4px;
    }

    /* Stat cards */
    .ssMetricsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .ssMetricCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .ssMetricLabel {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-bottom: 6px;
    }
    .ssMetricVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
    }

    /* Comparison Table */
    .ssTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }
    .ssTable th, .ssTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
    }
    .ssTable th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        text-align: left;
    }
    .ssTable td.amount {
        text-align: right;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
    }
    .ssTable tr.highlightClaim {
        background: #eff6ff;
        font-weight: 800;
    }

    .ssActionBtns {
        display: flex;
        gap: 12px;
        justify-content: center;
        margin-top: 20px;
    }
    .ssBtn {
        padding: 10px 22px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        border: none;
        transition: all 0.15s ease;
    }
    .ssBtnReset {
        background: #e2e8f0;
        color: #334155;
    }
    .ssBtnReset:hover {
        background: #cbd5e1;
    }

    /* Content & Guide sections */
    .ssContentCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 32px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
        color: #334155;
        line-height: 1.7;
    }
    .ssContentCard h2 {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        margin: 28px 0 12px 0;
    }
    .ssContentCard h2:first-child {
        margin-top: 0;
    }
    .ssContentCard h3 {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin: 20px 0 8px 0;
    }
    .ssContentCard p {
        margin-bottom: 16px;
        color: #475569;
    }
    .ssContentCard ul {
        margin-bottom: 16px;
        padding-left: 20px;
    }
    .ssContentCard li {
        margin-bottom: 8px;
    }
</style>

<div class="container py-4">
    <div class="ssCalcWrap">
        <!-- Header -->
        <div class="ssCalcHeader">
            <span class="ssCalcBadge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                Social Security Administration (SSA) Benefits
            </span>
            <h1 class="ssCalcTitle">Social Security Calculator</h1>
            <p class="ssCalcSub">
                Estimate your monthly retirement benefits at ages 62 to 70 based on birth year, salary history, Full Retirement Age (FRA), and break-even age comparisons.
            </p>
        </div>

        <!-- Currency Selector -->
        <div class="ssCurrBar">
            <span style="font-size: 13px; font-weight: 700; color: #64748b;">Currency:</span>
            <button type="button" class="ssCurrPill active" data-symbol="$" data-code="USD">$ USD</button>
            <button type="button" class="ssCurrPill" data-symbol="€" data-code="EUR">€ EUR</button>
            <button type="button" class="ssCurrPill" data-symbol="£" data-code="GBP">£ GBP</button>
            <button type="button" class="ssCurrPill" data-symbol="₹" data-code="INR">₹ INR</button>
            <button type="button" class="ssCurrPill" data-symbol="C$" data-code="CAD">C$ CAD</button>
            <button type="button" class="ssCurrPill" data-symbol="A$" data-code="AUD">A$ AUD</button>
        </div>

        <!-- Main Calculator Card -->
        <div class="ssCalcCard">
            <div class="ssGrid">
                <!-- Column 1: Age & Earnings -->
                <div class="ssCol">
                    <div class="ssColTitle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        Your Profile & Earnings
                    </div>

                    <div class="ssField">
                        <label class="ssLabel" for="birthYear">Birth Year</label>
                        <div class="ssInputWrap">
                            <input type="number" id="birthYear" class="ssInput noPrefix" value="1965" min="1935" max="2010" step="1">
                        </div>
                        <div class="ssSubLabel" id="fraNotice">Full Retirement Age (FRA): 67 years 0 months</div>
                    </div>

                    <div class="ssField">
                        <label class="ssLabel" for="annualEarnings">Current Annual Earnings</label>
                        <div class="ssInputWrap">
                            <span class="ssInputPrefix">$</span>
                            <input type="number" id="annualEarnings" class="ssInput" value="75000" min="0" step="1000">
                        </div>
                        <div class="ssSubLabel">Subject to Social Security payroll tax (up to $168,600 wage base cap)</div>
                    </div>

                    <div class="ssField">
                        <label class="ssLabel" for="expectedSalaryGrowth">Expected Annual Salary Growth</label>
                        <div class="ssInputWrap">
                            <input type="number" id="expectedSalaryGrowth" class="ssInput noPrefix hasSuffix" value="2.5" min="0" max="15" step="0.5">
                            <span class="ssInputSuffix">%</span>
                        </div>
                        <div class="ssSubLabel">Estimated annual merit or inflationary wage increases</div>
                    </div>
                </div>

                <!-- Column 2: Claiming Strategy -->
                <div class="ssCol">
                    <div class="ssColTitle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        Claiming Age & Life Expectancy
                    </div>

                    <div class="ssField">
                        <label class="ssLabel" for="claimAge">Planned Claiming Age</label>
                        <select id="claimAge" class="ssSelect">
                            <option value="62">Age 62 (Earliest claim - Permanent ~30% reduction)</option>
                            <option value="63">Age 63 (~25% reduction)</option>
                            <option value="64">Age 64 (~20% reduction)</option>
                            <option value="65">Age 65 (~13.3% reduction)</option>
                            <option value="66">Age 66 (~6.7% reduction)</option>
                            <option value="67" selected>Age 67 (Full Retirement Age - 100% of PIA)</option>
                            <option value="68">Age 68 (+8% Delayed Credit)</option>
                            <option value="69">Age 69 (+16% Delayed Credit)</option>
                            <option value="70">Age 70 (Maximum Delay - +24% permanently)</option>
                        </select>
                        <div class="ssSubLabel">Your claiming age determines your monthly lifetime multiplier</div>
                    </div>

                    <div class="ssField">
                        <label class="ssLabel" for="lifeExpectancy">Estimated Life Expectancy</label>
                        <div class="ssInputWrap">
                            <input type="number" id="lifeExpectancy" class="ssInput noPrefix hasSuffix" value="85" min="65" max="105" step="1">
                            <span class="ssInputSuffix">age</span>
                        </div>
                        <div class="ssSubLabel">Used to calculate total lifetime cumulative payouts and break-even</div>
                    </div>

                    <div class="ssField">
                        <label class="ssLabel" for="annualCola">Estimated Annual COLA</label>
                        <div class="ssInputWrap">
                            <input type="number" id="annualCola" class="ssInput noPrefix hasSuffix" value="2.4" min="0" max="10" step="0.1">
                            <span class="ssInputSuffix">%</span>
                        </div>
                        <div class="ssSubLabel">SSA historical average Cost-of-Living Adjustment</div>
                    </div>
                </div>
            </div>

            <!-- Big Result Box -->
            <div id="ssResultBox" class="ssResultBox">
                <div class="ssResultHeader">
                    <div>
                        <span id="ssClaimTag" class="ssResultTag">Claiming at Full Retirement Age (67)</span>
                        <div class="ssResultSubText" id="ssBenefitStatusDesc">Receiving 100% of your Primary Insurance Amount (PIA)</div>
                    </div>
                    <div style="text-align: right;">
                        <div style="font-size: 13px; font-weight: 700; color: #64748b;">Estimated Monthly Benefit</div>
                        <div id="ssMonthlyBig" class="ssResultBigVal">$2,348</div>
                    </div>
                </div>
            </div>

            <!-- Metric Cards -->
            <div class="ssMetricsGrid">
                <div class="ssMetricCard">
                    <div class="ssMetricLabel">Full Retirement Age (FRA)</div>
                    <div id="metricFraDisplay" class="ssMetricVal" style="color: #2563eb;">67 yrs 0 mo</div>
                </div>
                <div class="ssMetricCard">
                    <div class="ssMetricLabel">Annual Benefit</div>
                    <div id="metricAnnualBenefit" class="ssMetricVal">$28,176</div>
                </div>
                <div class="ssMetricCard">
                    <div class="ssMetricLabel">Lifetime Payout</div>
                    <div id="metricLifetimeBenefit" class="ssMetricVal" style="color: #059669;">$620,000</div>
                </div>
                <div class="ssMetricCard">
                    <div class="ssMetricLabel">Break-Even vs Age 62</div>
                    <div id="metricBreakEven" class="ssMetricVal">Age 78</div>
                </div>
            </div>

            <!-- Benefit Comparison by Claiming Age Table -->
            <div style="overflow-x: auto; margin-bottom: 20px;">
                <table class="ssTable">
                    <thead>
                        <tr>
                            <th>Claiming Age</th>
                            <th>Status / Adjustment</th>
                            <th class="amount">Monthly Benefit</th>
                            <th class="amount">Annual Benefit</th>
                            <th class="amount">Lifetime Payout (to Age 85)</th>
                        </tr>
                    </thead>
                    <tbody id="ssComparisonTableBody">
                        <!-- Populated dynamically -->
                    </tbody>
                </table>
            </div>

            <div class="ssActionBtns">
                <button type="button" id="btnResetSS" class="ssBtn ssBtnReset">Reset Defaults</button>
            </div>
        </div>

        <!-- Educational Guide and Content -->
        <div class="ssContentCard">
            <h2>Understanding Your Social Security Retirement Benefits</h2>
            <p>
                Social Security retirement benefits are designed to replace a portion of your pre-retirement income based on your highest 35 years of earnings. Knowing your <strong>Full Retirement Age (FRA)</strong> and understanding the trade-offs between early claiming and delaying is one of the most consequential decisions in retirement planning.
            </p>

            <h3>How the SSA Calculates Your Primary Insurance Amount (PIA)</h3>
            <p>
                The Social Security Administration calculates your benefit through a three-step formula based on your Average Indexed Monthly Earnings (AIME) across your top 35 earning years, applying "bend points":
            </p>
            <ul>
                <li><strong>90%</strong> of the first bend point tier (replaces essential lower-income baseline).</li>
                <li><strong>32%</strong> of earnings between the first and second bend point.</li>
                <li><strong>15%</strong> of earnings above the second bend point up to the annual taxable maximum wage cap ($168,600 for 2024).</li>
            </ul>

            <h3>Full Retirement Age (FRA) by Birth Year</h3>
            <ul>
                <li><strong>1943–1954:</strong> Age 66</li>
                <li><strong>1955:</strong> Age 66 and 2 months</li>
                <li><strong>1956:</strong> Age 66 and 4 months</li>
                <li><strong>1957:</strong> Age 66 and 6 months</li>
                <li><strong>1958:</strong> Age 66 and 8 months</li>
                <li><strong>1959:</strong> Age 66 and 10 months</li>
                <li><strong>1960 and later:</strong> Age 67</li>
            </ul>

            <h3>Claiming Early (Age 62) vs. Full Retirement Age (67) vs. Delaying (Age 70)</h3>
            <ul>
                <li><strong>Claiming Early at 62:</strong> You can start receiving checks as early as age 62, but your monthly payment will be permanently reduced by up to <strong>30%</strong> compared to your FRA benefit. Additionally, if you continue working before reaching FRA, the retirement earnings test may temporarily withhold benefits.</li>
                <li><strong>Full Retirement Age (FRA):</strong> You receive 100% of your earned Primary Insurance Amount (PIA) with no earnings test penalties.</li>
                <li><strong>Delaying to Age 70:</strong> For each year you postpone claiming beyond your FRA up to age 70, your benefit increases by <strong>8% per year</strong> through Delayed Retirement Credits (DRCs). Delaying from 67 to 70 results in a permanent <strong>24% boost</strong> in your monthly checks for life.</li>
            </ul>

            <h3>Calculating Your Break-Even Age</h3>
            <p>
                The "break-even age" is the point at which the cumulative dollars received from delaying benefits surpasses the cumulative dollars collected by starting earlier at a lower monthly amount. For most retirees comparing age 62 versus age 67, the break-even age occurs around <strong>age 77 to 79</strong>. For those comparing age 67 versus delaying to age 70, break-even typically falls between <strong>age 82 and 83</strong>.
            </p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let currSymbol = '$';

    // Inputs
    const birthYear = document.getElementById('birthYear');
    const annualEarnings = document.getElementById('annualEarnings');
    const expectedSalaryGrowth = document.getElementById('expectedSalaryGrowth');
    const claimAge = document.getElementById('claimAge');
    const lifeExpectancy = document.getElementById('lifeExpectancy');
    const annualCola = document.getElementById('annualCola');
    const fraNotice = document.getElementById('fraNotice');

    // Displays
    const ssMonthlyBig = document.getElementById('ssMonthlyBig');
    const ssClaimTag = document.getElementById('ssClaimTag');
    const ssBenefitStatusDesc = document.getElementById('ssBenefitStatusDesc');
    const metricFraDisplay = document.getElementById('metricFraDisplay');
    const metricAnnualBenefit = document.getElementById('metricAnnualBenefit');
    const metricLifetimeBenefit = document.getElementById('metricLifetimeBenefit');
    const metricBreakEven = document.getElementById('metricBreakEven');
    const ssComparisonTableBody = document.getElementById('ssComparisonTableBody');

    const btnResetSS = document.getElementById('btnResetSS');
    const currPills = document.querySelectorAll('.ssCurrPill');
    const prefixSpans = document.querySelectorAll('.ssInputPrefix');

    // Currency Switcher
    currPills.forEach(pill => {
        pill.addEventListener('click', function() {
            currPills.forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            currSymbol = this.getAttribute('data-symbol');
            prefixSpans.forEach(span => {
                span.textContent = currSymbol;
            });
            calculateSS();
        });
    });

    function fmt(val) {
        return currSymbol + Math.round(val).toLocaleString();
    }

    // Determine Full Retirement Age based on birth year
    function getFRA(year) {
        if (year <= 1937) return { years: 65, months: 0, decimal: 65 };
        if (year === 1938) return { years: 65, months: 2, decimal: 65 + 2/12 };
        if (year === 1939) return { years: 65, months: 4, decimal: 65 + 4/12 };
        if (year === 1940) return { years: 65, months: 6, decimal: 65 + 6/12 };
        if (year === 1941) return { years: 65, months: 8, decimal: 65 + 8/12 };
        if (year === 1942) return { years: 65, months: 10, decimal: 65 + 10/12 };
        if (year >= 1943 && year <= 1954) return { years: 66, months: 0, decimal: 66 };
        if (year === 1955) return { years: 66, months: 2, decimal: 66 + 2/12 };
        if (year === 1956) return { years: 66, months: 4, decimal: 66 + 4/12 };
        if (year === 1957) return { years: 66, months: 6, decimal: 66 + 6/12 };
        if (year === 1958) return { years: 66, months: 8, decimal: 66 + 8/12 };
        if (year === 1959) return { years: 66, months: 10, decimal: 66 + 10/12 };
        return { years: 67, months: 0, decimal: 67 };
    }

    // Calculate Primary Insurance Amount (PIA) based on SSA Bend Points
    // 2024 bend points: $1,174 and $7,078 monthly AIME
    function calculatePIA(annualSalary) {
        const cappedSalary = Math.min(168600, annualSalary);
        const monthlyAIME = cappedSalary / 12;

        let pia = 0;
        const b1 = 1174;
        const b2 = 7078;

        if (monthlyAIME <= b1) {
            pia = monthlyAIME * 0.90;
        } else if (monthlyAIME <= b2) {
            pia = (b1 * 0.90) + ((monthlyAIME - b1) * 0.32);
        } else {
            pia = (b1 * 0.90) + ((b2 - b1) * 0.32) + ((monthlyAIME - b2) * 0.15);
        }
        return pia;
    }

    // Age adjustment factor relative to FRA
    function getAdjustmentFactor(cAge, fraDecimal) {
        const diffYears = cAge - fraDecimal;
        if (diffYears === 0) return 1.0;
        if (diffYears > 0) {
            // Delayed retirement credits: 8% per year (2/3 of 1% per month)
            return 1.0 + (diffYears * 0.08);
        } else {
            // Early reduction:
            // 5/9 of 1% per month for first 36 months early (up to 3 years) = 6.67%/yr
            // 5/12 of 1% per month for each additional month beyond 36 months = 5.0%/yr
            const earlyYears = Math.abs(diffYears);
            let reduction = 0;
            if (earlyYears <= 3) {
                reduction = earlyYears * (36 * (5/9)/100 / 3); // 20% over 3 years
            } else {
                reduction = 0.20 + ((earlyYears - 3) * 0.05);
            }
            return Math.max(0.60, 1.0 - reduction);
        }
    }

    function calculateSS() {
        const bYear = parseInt(birthYear.value) || 1965;
        const salary = Math.max(0, parseFloat(annualEarnings.value) || 0);
        const plannedClaimAge = parseInt(claimAge.value) || 67;
        const expAge = Math.max(plannedClaimAge + 1, parseFloat(lifeExpectancy.value) || 85);
        const cola = Math.max(0, parseFloat(annualCola.value) || 0) / 100;

        const fraObj = getFRA(bYear);
        const fraStr = `${fraObj.years} yrs ${fraObj.months} mo`;
        fraNotice.textContent = `Full Retirement Age (FRA): ${fraStr}`;
        metricFraDisplay.textContent = fraStr;

        const pia = calculatePIA(salary);
        const factor = getAdjustmentFactor(plannedClaimAge, fraObj.decimal);
        const chosenMonthly = pia * factor;
        const chosenAnnual = chosenMonthly * 12;

        // Cumulative lifetime for chosen age
        let chosenLifetime = 0;
        const chosenYearsInRetirement = Math.max(0, expAge - plannedClaimAge);
        let curAnnual = chosenAnnual;
        for (let y = 0; y < chosenYearsInRetirement; y++) {
            chosenLifetime += curAnnual;
            curAnnual *= (1 + cola);
        }

        // Calculate early 62 vs current age break-even
        const factor62 = getAdjustmentFactor(62, fraObj.decimal);
        const monthly62 = pia * factor62;
        const annual62 = monthly62 * 12;

        let breakEvenAgeText = 'N/A (Claiming at 62)';
        if (plannedClaimAge > 62) {
            let cum62 = 0;
            let cumChosen = 0;
            let foundBreakEven = null;

            for (let testAge = 62; testAge <= 100; testAge++) {
                if (testAge >= 62) {
                    cum62 += annual62 * Math.pow(1 + cola, testAge - 62);
                }
                if (testAge >= plannedClaimAge) {
                    cumChosen += chosenAnnual * Math.pow(1 + cola, testAge - plannedClaimAge);
                }
                if (testAge >= plannedClaimAge && cumChosen >= cum62 && foundBreakEven === null) {
                    foundBreakEven = testAge;
                    break;
                }
            }
            breakEvenAgeText = foundBreakEven ? `Age ${foundBreakEven}` : 'Age 80+';
        }

        // Update Big Result Card
        ssMonthlyBig.textContent = fmt(chosenMonthly);
        const pctDiff = ((factor - 1.0) * 100).toFixed(1);
        if (plannedClaimAge === fraObj.years) {
            ssClaimTag.textContent = `Claiming at FRA (${plannedClaimAge})`;
            ssBenefitStatusDesc.textContent = `Receiving 100% of Primary Insurance Amount (PIA)`;
        } else if (plannedClaimAge < fraObj.years) {
            ssClaimTag.textContent = `Claiming Early (${plannedClaimAge})`;
            ssBenefitStatusDesc.textContent = `Reduced by ${Math.abs(pctDiff)}% permanently from your Full Retirement Age benefit`;
        } else {
            ssClaimTag.textContent = `Delayed Claiming (${plannedClaimAge})`;
            ssBenefitStatusDesc.textContent = `Increased by +${pctDiff}% permanently via Delayed Retirement Credits`;
        }

        // Update Metrics
        metricAnnualBenefit.textContent = fmt(chosenAnnual);
        metricLifetimeBenefit.textContent = fmt(chosenLifetime);
        metricBreakEven.textContent = breakEvenAgeText;

        // Build Comparison Table for ages 62 through 70
        let tableHtml = '';
        for (let age = 62; age <= 70; age++) {
            const rowFactor = getAdjustmentFactor(age, fraObj.decimal);
            const rowMonthly = pia * rowFactor;
            const rowAnnual = rowMonthly * 12;

            let rowLifetime = 0;
            const yearsRet = Math.max(0, expAge - age);
            let rowCur = rowAnnual;
            for (let y = 0; y < yearsRet; y++) {
                rowLifetime += rowCur;
                rowCur *= (1 + cola);
            }

            const isSelected = (age === plannedClaimAge);
            const rowClass = isSelected ? 'class="highlightClaim"' : '';
            const deltaPct = ((rowFactor - 1.0) * 100).toFixed(1);
            let statusText = '';
            if (age === fraObj.years) {
                statusText = '<span style="color: #2563eb; font-weight: 700;">Full Retirement Age (100%)</span>';
            } else if (age < fraObj.years) {
                statusText = `<span style="color: #dc2626;">${deltaPct}% reduction</span>`;
            } else {
                statusText = `<span style="color: #16a34a;">+${deltaPct}% delayed credit</span>`;
            }

            tableHtml += `
                <tr ${rowClass}>
                    <td>Age ${age} ${isSelected ? '<strong>(Selected)</strong>' : ''}</td>
                    <td>${statusText}</td>
                    <td class="amount">${fmt(rowMonthly)} / mo</td>
                    <td class="amount">${fmt(rowAnnual)} / yr</td>
                    <td class="amount">${fmt(rowLifetime)}</td>
                </tr>
            `;
        }
        ssComparisonTableBody.innerHTML = tableHtml;
    }

    // Attach listeners
    [birthYear, annualEarnings, expectedSalaryGrowth, claimAge, lifeExpectancy, annualCola].forEach(input => {
        input.addEventListener('input', calculateSS);
        input.addEventListener('change', calculateSS);
    });

    btnResetSS.addEventListener('click', function() {
        birthYear.value = 1965;
        annualEarnings.value = 75000;
        expectedSalaryGrowth.value = 2.5;
        claimAge.value = 67;
        lifeExpectancy.value = 85;
        annualCola.value = 2.4;
        calculateSS();
    });

    calculateSS();
});
</script>
@endsection