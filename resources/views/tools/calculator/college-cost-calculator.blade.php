@extends('layouts.app', ['title' => 'College Cost Calculator - Higher Education Tuition & Savings Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .collegeCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .collegeCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .collegeCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.15) 0%, rgba(79, 70, 229, 0.15) 100%);
        color: #4f46e5;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .collegeCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .collegeCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .collegeCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Grid Layout */
    .collegeGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .collegeCol {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
    }
    .collegeColTitle {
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

    .collegeField {
        margin-bottom: 16px;
    }
    .collegeField:last-child {
        margin-bottom: 0;
    }
    .collegeLabel {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 6px;
    }
    .collegeSubLabel {
        font-size: 11px;
        color: #64748b;
        font-weight: normal;
        margin-top: 2px;
    }
    .collegeInputWrap {
        position: relative;
        display: flex;
        align-items: center;
    }
    .collegeInputPrefix {
        position: absolute;
        left: 14px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }
    .collegeInputSuffix {
        position: absolute;
        right: 14px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }
    .collegeInput {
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
    .collegeInput.noPrefix {
        padding-left: 14px;
    }
    .collegeInput.hasSuffix {
        padding-right: 36px;
    }
    .collegeInput:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }
    .collegeSelect {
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
    .collegeCurrBar {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .collegeCurrPill {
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
    .collegeCurrPill.active {
        background: #4f46e5;
        color: #ffffff;
        border-color: #4f46e5;
    }

    /* Results section */
    .collegeResultBox {
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 24px;
        background: #eef2ff;
        border: 1px solid #c7d2fe;
        transition: all 0.2s ease;
    }
    .collegeResultHeader {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        flex-wrap: wrap;
        gap: 10px;
    }
    .collegeResultTag {
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 6px 14px;
        border-radius: 99px;
        background: #e0e7ff;
        color: #3730a3;
    }
    .collegeResultBigVal {
        font-size: 38px;
        font-weight: 900;
        color: #0f172a;
        line-height: 1.1;
    }
    .collegeResultSubText {
        font-size: 14px;
        color: #475569;
        margin-top: 4px;
    }

    /* Stat cards */
    .collegeMetricsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .collegeMetricCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .collegeMetricLabel {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-bottom: 6px;
    }
    .collegeMetricVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
    }

    .collegeTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }
    .collegeTable th, .collegeTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
    }
    .collegeTable th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        text-align: left;
    }
    .collegeTable td.amount {
        text-align: right;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
    }

    .collegeActionBtns {
        display: flex;
        gap: 12px;
        justify-content: center;
        margin-top: 20px;
    }
    .collegeBtn {
        padding: 10px 22px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        border: none;
        transition: all 0.15s ease;
    }
    .collegeBtnReset {
        background: #e2e8f0;
        color: #334155;
    }
    .collegeBtnReset:hover {
        background: #cbd5e1;
    }

    /* Content & Guide sections */
    .collegeContentCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 32px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
        color: #334155;
        line-height: 1.7;
    }
    .collegeContentCard h2 {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        margin: 28px 0 12px 0;
    }
    .collegeContentCard h2:first-child {
        margin-top: 0;
    }
    .collegeContentCard h3 {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin: 20px 0 8px 0;
    }
    .collegeContentCard p {
        margin-bottom: 16px;
        color: #475569;
    }
    .collegeContentCard ul {
        margin-bottom: 16px;
        padding-left: 20px;
    }
    .collegeContentCard li {
        margin-bottom: 8px;
    }
</style>

<div class="container py-4">
    <div class="collegeCalcWrap">
        <!-- Header -->
        <div class="collegeCalcHeader">
            <span class="collegeCalcBadge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"/><polyline points="10 2 10 10 13 7 16 10 16 2"/></svg>
                Higher Education Planning
            </span>
            <h1 class="collegeCalcTitle">College Cost Calculator</h1>
            <p class="collegeCalcSub">
                Estimate the future total cost of college factoring in tuition inflation, room and board, 529 plan savings growth, and the required monthly contribution to be fully funded.
            </p>
        </div>

        <!-- Currency Selector -->
        <div class="collegeCurrBar">
            <span style="font-size: 13px; font-weight: 700; color: #64748b;">Currency:</span>
            <button type="button" class="collegeCurrPill active" data-symbol="$" data-code="USD">$ USD</button>
            <button type="button" class="collegeCurrPill" data-symbol="€" data-code="EUR">€ EUR</button>
            <button type="button" class="collegeCurrPill" data-symbol="£" data-code="GBP">£ GBP</button>
            <button type="button" class="collegeCurrPill" data-symbol="₹" data-code="INR">₹ INR</button>
            <button type="button" class="collegeCurrPill" data-symbol="C$" data-code="CAD">C$ CAD</button>
            <button type="button" class="collegeCurrPill" data-symbol="A$" data-code="AUD">A$ AUD</button>
        </div>

        <!-- Main Calculator Card -->
        <div class="collegeCalcCard">
            <div class="collegeGrid">
                <!-- Column 1: College Costs & Timeline -->
                <div class="collegeCol">
                    <div class="collegeColTitle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4f46e5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                        College Expenses & Horizon
                    </div>

                    <div class="collegeField">
                        <label class="collegeLabel" for="collegeType">Type of Institution</label>
                        <select id="collegeType" class="collegeSelect">
                            <option value="in_state" selected>In-State Public 4-Year University (~$28,000/yr)</option>
                            <option value="out_state">Out-of-State Public 4-Year University (~$45,000/yr)</option>
                            <option value="private">Private Non-Profit 4-Year University (~$60,000/yr)</option>
                            <option value="custom">Custom Annual Cost</option>
                        </select>
                    </div>

                    <div class="collegeField">
                        <label class="collegeLabel" for="annualCostCurrent">Current Annual Cost (Tuition, Room & Board)</label>
                        <div class="collegeInputWrap">
                            <span class="collegeInputPrefix">$</span>
                            <input type="number" id="annualCostCurrent" class="collegeInput" value="28000" min="1000" step="1000">
                        </div>
                        <div class="collegeSubLabel">Includes tuition, room, board, books, fees, and supplies</div>
                    </div>

                    <div class="collegeField">
                        <label class="collegeLabel" for="yearsUntilCollege">Years Until College Starts</label>
                        <div class="collegeInputWrap">
                            <input type="number" id="yearsUntilCollege" class="collegeInput noPrefix hasSuffix" value="10" min="0" max="25" step="1">
                            <span class="collegeInputSuffix">years</span>
                        </div>
                        <div class="collegeSubLabel">E.g., child is currently 8 years old = 10 years until freshman year</div>
                    </div>

                    <div class="collegeField">
                        <label class="collegeLabel" for="yearsInCollege">Years in College</label>
                        <div class="collegeInputWrap">
                            <input type="number" id="yearsInCollege" class="collegeInput noPrefix hasSuffix" value="4" min="1" max="8" step="1">
                            <span class="collegeInputSuffix">years</span>
                        </div>
                        <div class="collegeSubLabel">Typically 4 years for undergraduate bachelor's degree</div>
                    </div>

                    <div class="collegeField">
                        <label class="collegeLabel" for="collegeInflation">College Cost Inflation Rate</label>
                        <div class="collegeInputWrap">
                            <input type="number" id="collegeInflation" class="collegeInput noPrefix hasSuffix" value="4.5" min="0" max="15" step="0.1">
                            <span class="collegeInputSuffix">%</span>
                        </div>
                        <div class="collegeSubLabel">Historical higher education inflation has averaged 4%–5%</div>
                    </div>
                </div>

                <!-- Column 2: 529 Savings & Aid -->
                <div class="collegeCol">
                    <div class="collegeColTitle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 18V6"/></svg>
                        529 Savings, Investments & Aid
                    </div>

                    <div class="collegeField">
                        <label class="collegeLabel" for="currentSavings">Current College Savings (529 Plan / ESA)</label>
                        <div class="collegeInputWrap">
                            <span class="collegeInputPrefix">$</span>
                            <input type="number" id="currentSavings" class="collegeInput" value="20000" min="0" step="1000">
                        </div>
                        <div class="collegeSubLabel">Existing balance dedicated to college funds</div>
                    </div>

                    <div class="collegeField">
                        <label class="collegeLabel" for="currentMonthlyContrib">Current Monthly Contribution</label>
                        <div class="collegeInputWrap">
                            <span class="collegeInputPrefix">$</span>
                            <input type="number" id="currentMonthlyContrib" class="collegeInput" value="300" min="0" step="25">
                        </div>
                        <div class="collegeSubLabel">What you are currently putting away each month</div>
                    </div>

                    <div class="collegeField">
                        <label class="collegeLabel" for="annualReturn">Expected Investment Annual Return</label>
                        <div class="collegeInputWrap">
                            <input type="number" id="annualReturn" class="collegeInput noPrefix hasSuffix" value="6.5" min="0" max="15" step="0.1">
                            <span class="collegeInputSuffix">%</span>
                        </div>
                        <div class="collegeSubLabel">Conservative equity/bond allocation in an age-based 529 portfolio</div>
                    </div>

                    <div class="collegeField">
                        <label class="collegeLabel" for="financialAidExpected">Expected Financial Aid / Scholarships (Total 4 Yrs)</label>
                        <div class="collegeInputWrap">
                            <span class="collegeInputPrefix">$</span>
                            <input type="number" id="financialAidExpected" class="collegeInput" value="25000" min="0" step="2500">
                        </div>
                        <div class="collegeSubLabel">Pell grants, institutional merit awards, athletic scholarships</div>
                    </div>
                </div>
            </div>

            <!-- Big Result Box -->
            <div id="collegeResultBox" class="collegeResultBox">
                <div class="collegeResultHeader">
                    <div>
                        <span id="collegeResultTag" class="collegeResultTag">Projected 4-Year Total Cost</span>
                        <div class="collegeResultSubText" id="collegeResultSub">Total inflation-adjusted expenses for 4 years of college</div>
                    </div>
                    <div style="text-align: right;">
                        <div style="font-size: 13px; font-weight: 700; color: #64748b;">Estimated 4-Year Cost</div>
                        <div id="collegeBigCost" class="collegeResultBigVal">$187,420</div>
                    </div>
                </div>
            </div>

            <!-- Metric Cards -->
            <div class="collegeMetricsGrid">
                <div class="collegeMetricCard">
                    <div class="collegeMetricLabel">Projected 529 Balance</div>
                    <div id="metricProjected529" class="collegeMetricVal" style="color: #059669;">$85,420</div>
                </div>
                <div class="collegeMetricCard">
                    <div class="collegeMetricLabel">Funding Gap / Deficit</div>
                    <div id="metricFundingGap" class="collegeMetricVal" style="color: #dc2626;">$77,000</div>
                </div>
                <div class="collegeMetricCard">
                    <div class="collegeMetricLabel">Required Monthly Savings</div>
                    <div id="metricRequiredSavings" class="collegeMetricVal" style="color: #4f46e5;">$745 / mo</div>
                </div>
                <div class="collegeMetricCard">
                    <div class="collegeMetricLabel">Percent Funded</div>
                    <div id="metricPercentFunded" class="collegeMetricVal">52.8%</div>
                </div>
            </div>

            <!-- Detailed Breakdown Table -->
            <div style="overflow-x: auto; margin-bottom: 20px;">
                <table class="collegeTable">
                    <thead>
                        <tr>
                            <th>Cost & Funding Breakdown</th>
                            <th class="amount">Estimated Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Current Annual Cost in Today's Dollars</td>
                            <td class="amount" id="rowTodayCost">$28,000 / yr</td>
                        </tr>
                        <tr>
                            <td>Projected Freshman Year Annual Cost (after inflation)</td>
                            <td class="amount" id="rowFreshmanCost">$43,480 / yr</td>
                        </tr>
                        <tr style="background: #eef2ff; font-weight: 700;">
                            <td>Total Future 4-Year College Cost (with inflation)</td>
                            <td class="amount" id="rowTotalFutureCost" style="color: #4f46e5;">$187,420</td>
                        </tr>
                        <tr>
                            <td>Less: Expected Financial Aid & Merit Scholarships</td>
                            <td class="amount" id="rowAidDeduction" style="color: #059669;">-$25,000</td>
                        </tr>
                        <tr style="font-weight: 700;">
                            <td>Net Out-of-Pocket Family Obligation</td>
                            <td class="amount" id="rowNetFamilyObligation">$162,420</td>
                        </tr>
                        <tr>
                            <td>Projected 529 Account Balance at Enrollment</td>
                            <td class="amount" id="rowProjected529Val" style="color: #059669;">$85,420</td>
                        </tr>
                        <tr style="background: #fff1f2; font-weight: 800; font-size: 15px;">
                            <td>Net College Funding Shortfall (Gap to Cover)</td>
                            <td class="amount" id="rowFinalShortfall" style="color: #dc2626;">$77,000</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="collegeActionBtns">
                <button type="button" id="btnResetCollege" class="collegeBtn collegeBtnReset">Reset Defaults</button>
            </div>
        </div>

        <!-- Educational Guide and Content -->
        <div class="collegeContentCard">
            <h2>Planning and Saving for Higher Education Costs</h2>
            <p>
                The cost of higher education has historically increased at roughly twice the general rate of inflation. A child born today can expect tuition and room and board costs to more than double by the time they finish high school.
            </p>

            <h3>Why a 529 College Savings Plan is Essential</h3>
            <p>
                A 529 college savings plan is a tax-advantaged investment account sponsored by state governments:
            </p>
            <ul>
                <li><strong>Tax-Free Growth:</strong> Investments inside a 529 plan grow 100% free of federal and state capital gains taxes.</li>
                <li><strong>Tax-Free Qualified Withdrawals:</strong> Withdrawals used for qualified education expenses—including tuition, mandatory fees, room and board, computers, books, and software—are completely income-tax free.</li>
                <li><strong>State Tax Deductions:</strong> Over 30 states offer an income tax deduction or credit for contributing to a state-sponsored 529 plan.</li>
                <li><strong>Secure Roth IRA Rollovers:</strong> Under the SECURE 2.0 Act, up to $35,000 of unused 529 funds can be rolled over tax-free into a Roth IRA in the beneficiary's name.</li>
            </ul>

            <h3>Strategies to Close the College Funding Gap</h3>
            <ul>
                <li><strong>Start Early:</strong> Because compound interest does the heavy lifting, saving $250/month from birth can grow to over $100,000 by age 18.</li>
                <li><strong>The 1/3 Rule of College Funding:</strong> Financial planners often recommend parents aim to cover one-third of costs from past savings (529), one-third from current income during the college years, and one-third from financial aid, scholarships, and student contributions.</li>
                <li><strong>AP & Community College Credits:</strong> Taking dual-enrollment college credits in high school or completing general education requirements at an accredited local community college can slash overall degree expenses by 30% to 50%.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let currSymbol = '$';

    // Inputs
    const collegeType = document.getElementById('collegeType');
    const annualCostCurrent = document.getElementById('annualCostCurrent');
    const yearsUntilCollege = document.getElementById('yearsUntilCollege');
    const yearsInCollege = document.getElementById('yearsInCollege');
    const collegeInflation = document.getElementById('collegeInflation');

    const currentSavings = document.getElementById('currentSavings');
    const currentMonthlyContrib = document.getElementById('currentMonthlyContrib');
    const annualReturn = document.getElementById('annualReturn');
    const financialAidExpected = document.getElementById('financialAidExpected');

    // Outputs
    const collegeBigCost = document.getElementById('collegeBigCost');
    const collegeResultSub = document.getElementById('collegeResultSub');

    const metricProjected529 = document.getElementById('metricProjected529');
    const metricFundingGap = document.getElementById('metricFundingGap');
    const metricRequiredSavings = document.getElementById('metricRequiredSavings');
    const metricPercentFunded = document.getElementById('metricPercentFunded');

    const rowTodayCost = document.getElementById('rowTodayCost');
    const rowFreshmanCost = document.getElementById('rowFreshmanCost');
    const rowTotalFutureCost = document.getElementById('rowTotalFutureCost');
    const rowAidDeduction = document.getElementById('rowAidDeduction');
    const rowNetFamilyObligation = document.getElementById('rowNetFamilyObligation');
    const rowProjected529Val = document.getElementById('rowProjected529Val');
    const rowFinalShortfall = document.getElementById('rowFinalShortfall');

    const btnResetCollege = document.getElementById('btnResetCollege');
    const currPills = document.querySelectorAll('.collegeCurrPill');
    const prefixSpans = document.querySelectorAll('.collegeInputPrefix');

    // Currency Switcher
    currPills.forEach(pill => {
        pill.addEventListener('click', function() {
            currPills.forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            currSymbol = this.getAttribute('data-symbol');
            prefixSpans.forEach(span => {
                span.textContent = currSymbol;
            });
            calculateCollege();
        });
    });

    collegeType.addEventListener('change', function () {
        if (this.value === 'in_state') annualCostCurrent.value = 28000;
        if (this.value === 'out_state') annualCostCurrent.value = 45000;
        if (this.value === 'private') annualCostCurrent.value = 60000;
        calculateCollege();
    });

    function fmt(val) {
        return currSymbol + Math.round(val).toLocaleString();
    }

    function calculateCollege() {
        const todayCost = Math.max(0, parseFloat(annualCostCurrent.value) || 0);
        const yearsToStart = Math.max(0, parseFloat(yearsUntilCollege.value) || 0);
        const collegeYears = Math.max(1, parseInt(yearsInCollege.value) || 4);
        const inflationRate = Math.max(0, parseFloat(collegeInflation.value) || 0) / 100;

        const curSaved = Math.max(0, parseFloat(currentSavings.value) || 0);
        const monthlySave = Math.max(0, parseFloat(currentMonthlyContrib.value) || 0);
        const rRate = Math.max(0, parseFloat(annualReturn.value) || 0) / 100;
        const totalAid = Math.max(0, parseFloat(financialAidExpected.value) || 0);

        // 1. Calculate future cost for each year in college with compounding inflation
        let totalCollegeCost = 0;
        let freshmanYearCost = todayCost * Math.pow(1 + inflationRate, yearsToStart);

        for (let y = 0; y < collegeYears; y++) {
            const costYear = todayCost * Math.pow(1 + inflationRate, yearsToStart + y);
            totalCollegeCost += costYear;
        }

        const netFamilyCost = Math.max(0, totalCollegeCost - totalAid);

        // 2. Project 529 savings growth until college starts
        const totalMonthsToCollege = yearsToStart * 12;
        const monthlyGrowthRate = rRate / 12;

        let fvInitialSavings = curSaved * Math.pow(1 + monthlyGrowthRate, totalMonthsToCollege);
        let fvMonthlyContributions = 0;
        if (monthlyGrowthRate > 0) {
            fvMonthlyContributions = monthlySave * ((Math.pow(1 + monthlyGrowthRate, totalMonthsToCollege) - 1) / monthlyGrowthRate);
        } else {
            fvMonthlyContributions = monthlySave * totalMonthsToCollege;
        }

        const projected529 = fvInitialSavings + fvMonthlyContributions;
        const fundingShortfall = Math.max(0, netFamilyCost - projected529);
        const pctFunded = netFamilyCost > 0 ? ((projected529 / netFamilyCost) * 100).toFixed(1) : 100;

        // 3. Calculate required total monthly savings to cover 100% of net family cost
        let requiredMonthly = 0;
        const targetFVNeeded = Math.max(0, netFamilyCost - fvInitialSavings);
        if (targetFVNeeded > 0 && totalMonthsToCollege > 0) {
            if (monthlyGrowthRate > 0) {
                requiredMonthly = targetFVNeeded * (monthlyGrowthRate / (Math.pow(1 + monthlyGrowthRate, totalMonthsToCollege) - 1));
            } else {
                requiredMonthly = targetFVNeeded / totalMonthsToCollege;
            }
        }

        // Update Big Card
        collegeBigCost.textContent = fmt(totalCollegeCost);
        collegeResultSub.textContent = `Includes ${collegeYears} years of tuition, room, and board adjusted for ${annualCostCurrent.value ? (inflationRate * 100).toFixed(1) : 0}% annual inflation`;

        // Update Metrics
        metricProjected529.textContent = fmt(projected529);
        metricFundingGap.textContent = fundingShortfall > 0 ? fmt(fundingShortfall) : '$0 (Fully Funded)';
        metricFundingGap.style.color = fundingShortfall > 0 ? '#dc2626' : '#059669';
        metricRequiredSavings.textContent = totalMonthsToCollege > 0 ? fmt(requiredMonthly) + ' / mo' : 'N/A';
        metricPercentFunded.textContent = pctFunded + '%';

        // Update Table
        rowTodayCost.textContent = fmt(todayCost) + ' / yr';
        rowFreshmanCost.textContent = fmt(freshmanYearCost) + ' / yr';
        rowTotalFutureCost.textContent = fmt(totalCollegeCost);
        rowAidDeduction.textContent = '-' + fmt(totalAid);
        rowNetFamilyObligation.textContent = fmt(netFamilyCost);
        rowProjected529Val.textContent = fmt(projected529);
        rowFinalShortfall.textContent = fundingShortfall > 0 ? fmt(fundingShortfall) : '$0 (No Deficit)';
    }

    const allInputs = [
        annualCostCurrent, yearsUntilCollege, yearsInCollege,
        collegeInflation, currentSavings, currentMonthlyContrib,
        annualReturn, financialAidExpected
    ];
    allInputs.forEach(el => {
        el.addEventListener('input', calculateCollege);
        el.addEventListener('change', calculateCollege);
    });

    btnResetCollege.addEventListener('click', function() {
        collegeType.value = 'in_state';
        annualCostCurrent.value = 28000;
        yearsUntilCollege.value = 10;
        yearsInCollege.value = 4;
        collegeInflation.value = 4.5;
        currentSavings.value = 20000;
        currentMonthlyContrib.value = 300;
        annualReturn.value = 6.5;
        financialAidExpected.value = 25000;
        calculateCollege();
    });

    calculateCollege();
});
</script>
@endsection