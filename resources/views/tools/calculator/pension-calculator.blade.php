@extends('layouts.app', ['title' => 'Pension Calculator - Defined Benefit Retirement Annuity Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .pensionCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pensionCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pensionCalcBadge {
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
    .pensionCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pensionCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pensionCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Grid Layout */
    .pensionGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .pensionCol {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
    }
    .pensionColTitle {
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

    .pensionField {
        margin-bottom: 16px;
    }
    .pensionField:last-child {
        margin-bottom: 0;
    }
    .pensionLabel {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 6px;
    }
    .pensionSubLabel {
        font-size: 11px;
        color: #64748b;
        font-weight: normal;
        margin-top: 2px;
    }
    .pensionInputWrap {
        position: relative;
        display: flex;
        align-items: center;
    }
    .pensionInputPrefix {
        position: absolute;
        left: 14px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }
    .pensionInputSuffix {
        position: absolute;
        right: 14px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }
    .pensionInput {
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
    .pensionInput.noPrefix {
        padding-left: 14px;
    }
    .pensionInput.hasSuffix {
        padding-right: 36px;
    }
    .pensionInput:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }
    .pensionSelect {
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
    .pensionCurrBar {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .pensionCurrPill {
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
    .pensionCurrPill.active {
        background: #0284c7;
        color: #ffffff;
        border-color: #0284c7;
    }

    /* Results section */
    .pensionResultBox {
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 24px;
        background: #f0f9ff;
        border: 1px solid #bae6fd;
        transition: all 0.2s ease;
    }
    .pensionResultHeader {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        flex-wrap: wrap;
        gap: 10px;
    }
    .pensionResultTag {
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 6px 14px;
        border-radius: 99px;
        background: #e0f2fe;
        color: #0369a1;
    }
    .pensionResultBigVal {
        font-size: 38px;
        font-weight: 900;
        color: #0f172a;
        line-height: 1.1;
    }
    .pensionResultSubText {
        font-size: 14px;
        color: #475569;
        margin-top: 4px;
    }

    /* Stat cards */
    .pensionMetricsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .pensionMetricCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .pensionMetricLabel {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-bottom: 6px;
    }
    .pensionMetricVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
    }

    /* Breakdown Table */
    .pensionTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }
    .pensionTable th, .pensionTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
    }
    .pensionTable th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        text-align: left;
    }
    .pensionTable td.amount {
        text-align: right;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
    }

    .pensionActionBtns {
        display: flex;
        gap: 12px;
        justify-content: center;
        margin-top: 20px;
    }
    .pensionBtn {
        padding: 10px 22px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        border: none;
        transition: all 0.15s ease;
    }
    .pensionBtnReset {
        background: #e2e8f0;
        color: #334155;
    }
    .pensionBtnReset:hover {
        background: #cbd5e1;
    }

    /* Content & Guide sections */
    .pensionContentCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 32px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
        color: #334155;
        line-height: 1.7;
    }
    .pensionContentCard h2 {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        margin: 28px 0 12px 0;
    }
    .pensionContentCard h2:first-child {
        margin-top: 0;
    }
    .pensionContentCard h3 {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin: 20px 0 8px 0;
    }
    .pensionContentCard p {
        margin-bottom: 16px;
        color: #475569;
    }
    .pensionContentCard ul {
        margin-bottom: 16px;
        padding-left: 20px;
    }
    .pensionContentCard li {
        margin-bottom: 8px;
    }
</style>

<div class="container py-4">
    <div class="pensionCalcWrap">
        <!-- Header -->
        <div class="pensionCalcHeader">
            <span class="pensionCalcBadge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></svg>
                Retirement Planning & Defined Benefit
            </span>
            <h1 class="pensionCalcTitle">Pension Calculator</h1>
            <p class="pensionCalcSub">
                Calculate your defined benefit pension payout, monthly annuity payments, survivor benefit reductions, and compare lifetime payouts against a lump-sum distribution.
            </p>
        </div>

        <!-- Currency Selector -->
        <div class="pensionCurrBar">
            <span style="font-size: 13px; font-weight: 700; color: #64748b;">Currency:</span>
            <button type="button" class="pensionCurrPill active" data-symbol="$" data-code="USD">$ USD</button>
            <button type="button" class="pensionCurrPill" data-symbol="€" data-code="EUR">€ EUR</button>
            <button type="button" class="pensionCurrPill" data-symbol="£" data-code="GBP">£ GBP</button>
            <button type="button" class="pensionCurrPill" data-symbol="₹" data-code="INR">₹ INR</button>
            <button type="button" class="pensionCurrPill" data-symbol="C$" data-code="CAD">C$ CAD</button>
            <button type="button" class="pensionCurrPill" data-symbol="A$" data-code="AUD">A$ AUD</button>
        </div>

        <!-- Main Calculator Card -->
        <div class="pensionCalcCard">
            <div class="pensionGrid">
                <!-- Column 1: Salary & Service History -->
                <div class="pensionCol">
                    <div class="pensionColTitle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                        Service & Salary Formula
                    </div>

                    <div class="pensionField">
                        <label class="pensionLabel" for="avgSalary">Final Average Salary (FAS / High-3 / High-5)</label>
                        <div class="pensionInputWrap">
                            <span class="pensionInputPrefix">$</span>
                            <input type="number" id="avgSalary" class="pensionInput" value="85000" min="0" step="1000">
                        </div>
                        <div class="pensionSubLabel">Average of your highest consecutive 3 or 5 years of earnings</div>
                    </div>

                    <div class="pensionField">
                        <label class="pensionLabel" for="yearsService">Years of Credited Service</label>
                        <div class="pensionInputWrap">
                            <input type="number" id="yearsService" class="pensionInput noPrefix hasSuffix" value="25" min="1" max="50" step="0.5">
                            <span class="pensionInputSuffix">yrs</span>
                        </div>
                        <div class="pensionSubLabel">Total vested years of employment under the pension plan</div>
                    </div>

                    <div class="pensionField">
                        <label class="pensionLabel" for="multiplierRate">Accrual Multiplier Rate</label>
                        <div class="pensionInputWrap">
                            <input type="number" id="multiplierRate" class="pensionInput noPrefix hasSuffix" value="2.0" min="0.5" max="4.0" step="0.1">
                            <span class="pensionInputSuffix">%</span>
                        </div>
                        <div class="pensionSubLabel">Typical rates: 1.5% - 2.0% (Public/Civil: up to 2.5% - 3.0%)</div>
                    </div>

                    <div class="pensionField">
                        <label class="pensionLabel" for="costOfLiving">Estimated Annual COLA (Inflation Adjustment)</label>
                        <div class="pensionInputWrap">
                            <input type="number" id="costOfLiving" class="pensionInput noPrefix hasSuffix" value="2.0" min="0" max="10" step="0.25">
                            <span class="pensionInputSuffix">%</span>
                        </div>
                        <div class="pensionSubLabel">Annual post-retirement cost-of-living increase</div>
                    </div>
                </div>

                <!-- Column 2: Retirement Ages & Payout Options -->
                <div class="pensionCol">
                    <div class="pensionColTitle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6366f1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        Retirement Age & Payout Election
                    </div>

                    <div class="pensionField">
                        <label class="pensionLabel" for="retireAge">Planned Retirement Age</label>
                        <div class="pensionInputWrap">
                            <input type="number" id="retireAge" class="pensionInput noPrefix hasSuffix" value="62" min="45" max="80" step="1">
                            <span class="pensionInputSuffix">age</span>
                        </div>
                        <div class="pensionSubLabel">Age when monthly benefit payouts commence</div>
                    </div>

                    <div class="pensionField">
                        <label class="pensionLabel" for="fullRetireAge">Plan Full Retirement Age</label>
                        <div class="pensionInputWrap">
                            <input type="number" id="fullRetireAge" class="pensionInput noPrefix hasSuffix" value="65" min="50" max="75" step="1">
                            <span class="pensionInputSuffix">age</span>
                        </div>
                        <div class="pensionSubLabel">Normal retirement age under your pension agreement</div>
                    </div>

                    <div class="pensionField">
                        <label class="pensionLabel" for="survivorOption">Survivor Benefit Option</label>
                        <select id="survivorOption" class="pensionSelect">
                            <option value="single" selected>Single Life Annuity (100% Payout, 0% to Survivor)</option>
                            <option value="survivor_50">Joint & 50% Survivor (~10% reduction in base payout)</option>
                            <option value="survivor_75">Joint & 75% Survivor (~15% reduction in base payout)</option>
                            <option value="survivor_100">Joint & 100% Survivor (~20% reduction in base payout)</option>
                        </select>
                        <div class="pensionSubLabel">Protects a surviving spouse if the retiree passes away first</div>
                    </div>

                    <div class="pensionField">
                        <label class="pensionLabel" for="lifeExpectancy">Life Expectancy in Retirement</label>
                        <div class="pensionInputWrap">
                            <input type="number" id="lifeExpectancy" class="pensionInput noPrefix hasSuffix" value="85" min="65" max="105" step="1">
                            <span class="pensionInputSuffix">age</span>
                        </div>
                        <div class="pensionSubLabel">Used to estimate total lifetime cumulative pension payouts</div>
                    </div>
                </div>
            </div>

            <!-- Big Result Box -->
            <div id="pensionResultBox" class="pensionResultBox">
                <div class="pensionResultHeader">
                    <div>
                        <span id="pensionStatusTag" class="pensionResultTag">Monthly Benefit Payout</span>
                        <div class="pensionResultSubText" id="pensionSummaryText">Guaranteed lifetime monthly defined benefit pension</div>
                    </div>
                    <div style="text-align: right;">
                        <div style="font-size: 13px; font-weight: 700; color: #64748b;">Monthly Pension Check</div>
                        <div id="pensionMonthlyBig" class="pensionResultBigVal">$3,542</div>
                    </div>
                </div>
            </div>

            <!-- Metric Cards -->
            <div class="pensionMetricsGrid">
                <div class="pensionMetricCard">
                    <div class="pensionMetricLabel">Annual Pension Income</div>
                    <div id="metricAnnualPension" class="pensionMetricVal">$0</div>
                </div>
                <div class="pensionMetricCard">
                    <div class="pensionMetricLabel">Income Replacement</div>
                    <div id="metricReplacementRate" class="pensionMetricVal" style="color: #0284c7;">0%</div>
                </div>
                <div class="pensionMetricCard">
                    <div class="pensionMetricLabel">Estimated Lifetime Total</div>
                    <div id="metricLifetimeTotal" class="pensionMetricVal" style="color: #059669;">$0</div>
                </div>
                <div class="pensionMetricCard">
                    <div class="pensionMetricLabel">Equivalent Lump-Sum Value</div>
                    <div id="metricLumpSumEquivalent" class="pensionMetricVal">$0</div>
                </div>
            </div>

            <!-- Breakdown Table -->
            <div style="overflow-x: auto;">
                <table class="pensionTable">
                    <thead>
                        <tr>
                            <th>Calculation Factor</th>
                            <th class="amount">Details & Values</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Final Average Salary (Base Earnings)</td>
                            <td class="amount" id="rowAvgSalary">$0</td>
                        </tr>
                        <tr>
                            <td>Total Accrual Percentage (Years of Service × Multiplier)</td>
                            <td class="amount" id="rowAccrualRate">0.0%</td>
                        </tr>
                        <tr>
                            <td>Unreduced Base Annual Pension (At Normal Retirement Age)</td>
                            <td class="amount" id="rowBasePension">$0</td>
                        </tr>
                        <tr>
                            <td>Early Retirement Adjustment Factor (Penalty / Reduction)</td>
                            <td class="amount" id="rowEarlyPenalty">None (100%)</td>
                        </tr>
                        <tr>
                            <td>Survivor Option Adjustment Factor</td>
                            <td class="amount" id="rowSurvivorReduction">None (Single Life)</td>
                        </tr>
                        <tr style="background: #f0f9ff; font-weight: 700;">
                            <td>Adjusted Starting Annual Pension</td>
                            <td class="amount" id="rowStartingAnnual">$0</td>
                        </tr>
                        <tr style="background: #e0f2fe; font-weight: 800; font-size: 15px;">
                            <td>Starting Monthly Pension Benefit</td>
                            <td class="amount" id="rowStartingMonthly" style="color: #0284c7;">$0</td>
                        </tr>
                        <tr>
                            <td>Survivor Monthly Benefit (Paid to Surviving Beneficiary)</td>
                            <td class="amount" id="rowSurvivorBenefit">$0 / mo</td>
                        </tr>
                        <tr>
                            <td>Cumulative Estimated Payout over Retirement Lifetime (with COLA)</td>
                            <td class="amount" id="rowCumulativePayout" style="color: #059669;">$0</td>
                        </tr>
                        <tr>
                            <td>Estimated Lump-Sum Value Equivalent (4% Discount Annuity)</td>
                            <td class="amount" id="rowLumpSum">$0</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="pensionActionBtns">
                <button type="button" id="btnResetPension" class="pensionBtn pensionBtnReset">Reset Defaults</button>
            </div>
        </div>

        <!-- Educational Guide and Content -->
        <div class="pensionContentCard">
            <h2>How Defined Benefit Pensions Work</h2>
            <p>
                A defined benefit (DB) pension is an employer-sponsored retirement plan where benefits are determined by a pre-established formula rather than investment returns. Unlike a defined contribution plan like a 401(k) or 403(b), the employer bears the investment risk and guarantees monthly lifetime retirement income.
            </p>

            <h3>The Universal Pension Formula</h3>
            <p>
                Most public employee retirement systems (CalPERS, FERS, TRS, civil service, military) and private union pensions calculate your benefit using the standard three-part equation:
            </p>
            <p style="background: #f8fafc; padding: 14px 18px; border-left: 4px solid #0284c7; border-radius: 6px; font-weight: 600; color: #0f172a;">
                Annual Pension = Final Average Salary (FAS) × Years of Credited Service × Multiplier Rate
            </p>
            <ul>
                <li><strong>Final Average Salary (FAS):</strong> The average of your highest consecutive 36 or 60 months of pension-eligible compensation.</li>
                <li><strong>Years of Service:</strong> Total verified years of service, including fractional years or purchased service credits.</li>
                <li><strong>Multiplier / Benefit Accrual Rate:</strong> Typically ranges between 1.5% and 2.0% per year for general employees, and up to 2.5% to 3.0% for public safety or military careers.</li>
            </ul>

            <h3>Early Retirement Reductions vs. Full Retirement Age</h3>
            <p>
                Retiring before reaching your plan’s normal retirement age or "Rule of 80/85/90" (where age plus years of service equals a target threshold) triggers an actuarial early retirement penalty. This reduction typically ranges from <strong>3% to 6% per year</strong> under the plan's full retirement age to compensate for payouts starting earlier.
            </p>

            <h3>Lump-Sum Payout vs. Monthly Annuity: Which is Better?</h3>
            <p>
                Many private pensions offer employees the choice between an ongoing monthly lifetime check or an upfront single lump-sum payout:
            </p>
            <ul>
                <li><strong>Why Choose the Monthly Annuity:</strong> Guaranteed lifetime cash flow that cannot be outlived, immune to stock market crashes, and often provides optional survivor protection for a spouse.</li>
                <li><strong>Why Choose the Lump Sum:</strong> Maximum flexibility to roll over into a Traditional IRA, potential for higher long-term investment growth, and the ability to leave remaining capital to children or heirs rather than having benefits terminate upon death.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let currSymbol = '$';

    // Elements
    const avgSalary = document.getElementById('avgSalary');
    const yearsService = document.getElementById('yearsService');
    const multiplierRate = document.getElementById('multiplierRate');
    const costOfLiving = document.getElementById('costOfLiving');
    const retireAge = document.getElementById('retireAge');
    const fullRetireAge = document.getElementById('fullRetireAge');
    const survivorOption = document.getElementById('survivorOption');
    const lifeExpectancy = document.getElementById('lifeExpectancy');

    const pensionMonthlyBig = document.getElementById('pensionMonthlyBig');
    const metricAnnualPension = document.getElementById('metricAnnualPension');
    const metricReplacementRate = document.getElementById('metricReplacementRate');
    const metricLifetimeTotal = document.getElementById('metricLifetimeTotal');
    const metricLumpSumEquivalent = document.getElementById('metricLumpSumEquivalent');

    const rowAvgSalary = document.getElementById('rowAvgSalary');
    const rowAccrualRate = document.getElementById('rowAccrualRate');
    const rowBasePension = document.getElementById('rowBasePension');
    const rowEarlyPenalty = document.getElementById('rowEarlyPenalty');
    const rowSurvivorReduction = document.getElementById('rowSurvivorReduction');
    const rowStartingAnnual = document.getElementById('rowStartingAnnual');
    const rowStartingMonthly = document.getElementById('rowStartingMonthly');
    const rowSurvivorBenefit = document.getElementById('rowSurvivorBenefit');
    const rowCumulativePayout = document.getElementById('rowCumulativePayout');
    const rowLumpSum = document.getElementById('rowLumpSum');

    const btnResetPension = document.getElementById('btnResetPension');
    const currPills = document.querySelectorAll('.pensionCurrPill');
    const prefixSpans = document.querySelectorAll('.pensionInputPrefix');

    // Currency Switcher
    currPills.forEach(pill => {
        pill.addEventListener('click', function() {
            currPills.forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            currSymbol = this.getAttribute('data-symbol');
            prefixSpans.forEach(span => {
                span.textContent = currSymbol;
            });
            calculatePension();
        });
    });

    function fmt(val) {
        return currSymbol + Math.round(val).toLocaleString();
    }

    function calculatePension() {
        const fas = Math.max(0, parseFloat(avgSalary.value) || 0);
        const yos = Math.max(0, parseFloat(yearsService.value) || 0);
        const mult = Math.max(0, parseFloat(multiplierRate.value) || 0) / 100;
        const cola = Math.max(0, parseFloat(costOfLiving.value) || 0) / 100;
        const rAge = Math.max(30, parseFloat(retireAge.value) || 62);
        const fAge = Math.max(30, parseFloat(fullRetireAge.value) || 65);
        const expAge = Math.max(rAge + 1, parseFloat(lifeExpectancy.value) || 85);

        // Base Unreduced Formula
        const accrualPct = yos * mult;
        const baseAnnual = fas * accrualPct;

        // Early Retirement Penalty
        // Typically 5% reduction per year under full retirement age
        let earlyFactor = 1.0;
        let penaltyDesc = 'None (Eligible for Full Benefit)';
        if (rAge < fAge) {
            const yearsEarly = fAge - rAge;
            const reduction = Math.min(0.50, yearsEarly * 0.05); // max 50% early penalty
            earlyFactor = 1.0 - reduction;
            penaltyDesc = `-${(reduction * 100).toFixed(1)}% (${yearsEarly} yrs early @ 5%/yr)`;
        }

        // Survivor option factors
        let survivorFactor = 1.0;
        let survivorPct = 0;
        let survivorDesc = '100% Payout (No Survivor Benefit)';
        if (survivorOption.value === 'survivor_50') {
            survivorFactor = 0.90;
            survivorPct = 0.50;
            survivorDesc = '10% reduction for 50% survivor benefit';
        } else if (survivorOption.value === 'survivor_75') {
            survivorFactor = 0.85;
            survivorPct = 0.75;
            survivorDesc = '15% reduction for 75% survivor benefit';
        } else if (survivorOption.value === 'survivor_100') {
            survivorFactor = 0.80;
            survivorPct = 1.00;
            survivorDesc = '20% reduction for 100% survivor benefit';
        }

        const startingAnnual = baseAnnual * earlyFactor * survivorFactor;
        const startingMonthly = startingAnnual / 12;
        const survivorMonthly = startingMonthly * survivorPct;

        // Income replacement ratio
        const replacementRate = fas > 0 ? ((startingAnnual / fas) * 100).toFixed(1) : 0;

        // Cumulative lifetime payout with COLA
        const retirementYears = Math.max(1, expAge - rAge);
        let totalLifetime = 0;
        let currYearAnnual = startingAnnual;
        for (let i = 0; i < retirementYears; i++) {
            totalLifetime += currYearAnnual;
            currYearAnnual *= (1 + cola);
        }

        // Lump Sum Equivalent (Present value of annuity discounted at 4% real interest rate)
        const discountRate = 0.04;
        let pvLumpSum = 0;
        if (discountRate > 0) {
            pvLumpSum = startingAnnual * ((1 - Math.pow(1 + discountRate, -retirementYears)) / discountRate);
        }

        // Update Big Display
        pensionMonthlyBig.textContent = fmt(startingMonthly);

        // Update Metric Cards
        metricAnnualPension.textContent = fmt(startingAnnual);
        metricReplacementRate.textContent = replacementRate + '%';
        metricLifetimeTotal.textContent = fmt(totalLifetime);
        metricLumpSumEquivalent.textContent = fmt(pvLumpSum);

        // Update Breakdown Table
        rowAvgSalary.textContent = fmt(fas);
        rowAccrualRate.textContent = (accrualPct * 100).toFixed(2) + '%';
        rowBasePension.textContent = fmt(baseAnnual);
        rowEarlyPenalty.textContent = penaltyDesc;
        rowSurvivorReduction.textContent = survivorDesc;
        rowStartingAnnual.textContent = fmt(startingAnnual);
        rowStartingMonthly.textContent = fmt(startingMonthly);
        rowSurvivorBenefit.textContent = survivorPct > 0 ? fmt(survivorMonthly) + ' / mo' : 'None ($0)';
        rowCumulativePayout.textContent = fmt(totalLifetime);
        rowLumpSum.textContent = fmt(pvLumpSum);
    }

    const allInputs = [
        avgSalary, yearsService, multiplierRate, costOfLiving,
        retireAge, fullRetireAge, survivorOption, lifeExpectancy
    ];
    allInputs.forEach(el => {
        el.addEventListener('input', calculatePension);
        el.addEventListener('change', calculatePension);
    });

    btnResetPension.addEventListener('click', function() {
        avgSalary.value = 85000;
        yearsService.value = 25;
        multiplierRate.value = 2.0;
        costOfLiving.value = 2.0;
        retireAge.value = 62;
        fullRetireAge.value = 65;
        survivorOption.value = 'single';
        lifeExpectancy.value = 85;
        calculatePension();
    });

    calculatePension();
});
</script>
@endsection