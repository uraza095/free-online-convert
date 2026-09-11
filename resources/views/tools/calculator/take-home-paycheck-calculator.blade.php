@extends('layouts.app', ['title' => 'Take-Home-Paycheck Calculator - Calculate Net Pay, Taxes & Deductions', 'platforms' => $platforms])

@section('content')
<style>
    .paycheckCalcWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .paycheckCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .paycheckCalcBadge {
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
    .paycheckCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .paycheckCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 720px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .paycheckCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Currency selector pill bar */
    .paycheckCurrBar {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .paycheckCurrPill {
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        border-radius: 999px;
        padding: 6px 14px;
        font-size: 13px;
        font-weight: 700;
        color: #475569;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .paycheckCurrPill.active {
        background: #059669;
        color: #ffffff;
        border-color: #059669;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);
    }

    /* Section headers inside form */
    .sectionTitle {
        font-size: 15px;
        font-weight: 800;
        color: #1e293b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 14px;
        padding-bottom: 6px;
        border-bottom: 2px solid #f1f5f9;
    }

    /* Form Grids */
    .paycheckFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 20px;
    }
    .paycheckField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .paycheckField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .paycheckField small {
        font-size: 11px;
        color: #94a3b8;
    }
    .paycheckInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
        transition: all 0.2s ease;
    }
    .paycheckInput:focus {
        outline: none;
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }
    select.paycheckInput {
        cursor: pointer;
    }

    /* Hero Banner */
    .paycheckHeroCard {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border-radius: 18px;
        padding: 26px 28px;
        color: #ffffff;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }
    .paycheckHeroCard::after {
        content: "";
        position: absolute;
        top: -40px;
        right: -40px;
        width: 140px;
        height: 140px;
        background: radial-gradient(circle, rgba(16, 185, 129, 0.25) 0%, transparent 70%);
        border-radius: 50%;
    }
    .resPaycheckBig {
        font-size: 46px;
        font-weight: 900;
        color: #34d399;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 4px;
    }
    .resPaycheckSub {
        font-size: 13.5px;
        color: #94a3b8;
        font-weight: 600;
    }

    /* 4 Metric Cards Grid */
    .metricsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .metricBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px 18px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .metricBox.primary {
        background: #f0fdf4;
        border-color: #bbf7d0;
    }
    .metricLabel {
        font-size: 11.5px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 6px;
    }
    .metricVal {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }
    .metricSub {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 4px;
    }

    /* Comparison / Multi-Frequency Table */
    .freqTable {
        width: 100%;
        border-collapse: collapse;
        margin-top: 14px;
        font-size: 13.5px;
    }
    .freqTable th {
        background: #f1f5f9;
        color: #334155;
        font-weight: 700;
        text-align: left;
        padding: 10px 12px;
        border-bottom: 2px solid #cbd5e1;
    }
    .freqTable td {
        padding: 10px 12px;
        border-bottom: 1px solid #e2e8f0;
        color: #1e293b;
    }
    .freqTable tr:hover {
        background: #f8fafc;
    }
    .freqTable tr.activeRow {
        background: #ecfdf5;
        font-weight: 700;
    }

    /* Itemized Deduction Receipt */
    .receiptWrap {
        background: #ffffff;
        border: 1px dashed #cbd5e1;
        border-radius: 14px;
        padding: 18px 20px;
        margin-top: 20px;
    }
    .receiptRow {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13.5px;
    }
    .receiptRow:last-child {
        border-bottom: none;
        padding-top: 12px;
        font-weight: 800;
        font-size: 15px;
        color: #059669;
    }
    .receiptTag {
        color: #64748b;
        font-weight: 600;
    }
    .receiptAmount {
        font-family: monospace;
        font-weight: 700;
        color: #0f172a;
    }
    .receiptDeduct {
        color: #dc2626;
    }

    /* Editorial / Guide Sections */
    .editorialSection {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 32px;
        margin-top: 30px;
        color: #334155;
        line-height: 1.7;
    }
    .editorialSection h2 {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        margin-top: 24px;
        margin-bottom: 12px;
    }
    .editorialSection h3 {
        font-size: 17px;
        font-weight: 700;
        color: #1e293b;
        margin-top: 18px;
        margin-bottom: 8px;
    }
    .editorialSection ul {
        padding-left: 20px;
        margin-bottom: 16px;
    }
    .editorialSection li {
        margin-bottom: 6px;
    }

    @media (max-width: 640px) {
        .paycheckCalcTitle { font-size: 26px; }
        .resPaycheckBig { font-size: 36px; }
        .paycheckFormGrid { grid-template-columns: 1fr; }
        .metricsGrid { grid-template-columns: 1fr; }
    }
</style>

<div class="container py-4">
    <div class="paycheckCalcWrap">
        <!-- Header -->
        <div class="paycheckCalcHeader">
            <div class="paycheckCalcBadge">
                <i class="fas fa-money-check-alt"></i> Payroll & Take-Home Tax Engine
            </div>
            <h1 class="paycheckCalcTitle">Take-Home-Paycheck Calculator</h1>
            <p class="paycheckCalcSub">
                Calculate your exact take-home pay per paycheck across all pay schedules. Accurately factors in federal income tax brackets, FICA (Social Security & Medicare), state taxes, and pre-tax retirement or healthcare deductions.
            </p>
        </div>

        <!-- Currency Selector -->
        <div class="paycheckCurrBar">
            <button type="button" class="paycheckCurrPill active" data-curr="$" onclick="setCurrency('$', 'USD')">$ (USD / CAD / AUD)</button>
            <button type="button" class="paycheckCurrPill" data-curr="€" onclick="setCurrency('€', 'EUR')">€ (EUR)</button>
            <button type="button" class="paycheckCurrPill" data-curr="£" onclick="setCurrency('£', 'GBP')">£ (GBP)</button>
            <button type="button" class="paycheckCurrPill" data-curr="₹" onclick="setCurrency('₹', 'INR')">₹ (INR)</button>
            <button type="button" class="paycheckCurrPill" data-curr="C$" onclick="setCurrency('C$', 'CAD')">C$ (CAD)</button>
            <button type="button" class="paycheckCurrPill" data-curr="A$" onclick="setCurrency('A$', 'AUD')">A$ (AUD)</button>
        </div>

        <!-- Calculator Form -->
        <div class="paycheckCalcCard">
            <!-- Income & Pay Frequency -->
            <div class="sectionTitle">
                <i class="fas fa-wallet text-emerald-600"></i> 1. Gross Earnings & Pay Frequency
            </div>
            <div class="paycheckFormGrid">
                <div class="paycheckField">
                    <label for="payType">Pay Rate Basis</label>
                    <select id="payType" class="paycheckInput" onchange="togglePayBasis()">
                        <option value="annual" selected>Annual Salary</option>
                        <option value="hourly">Hourly Wage</option>
                    </select>
                    <small>Choose salary or hourly compensation</small>
                </div>

                <div class="paycheckField" id="salaryFieldWrap">
                    <label for="grossSalary">Gross Annual Salary (<span class="currSym">$</span>)</label>
                    <input type="number" id="grossSalary" class="paycheckInput" value="75000" min="0" step="500" oninput="recalcPaycheck()">
                    <small>Total yearly pre-tax salary</small>
                </div>

                <div class="paycheckField d-none" id="hourlyFieldWrap">
                    <label for="hourlyRate">Hourly Wage (<span class="currSym">$</span>)</label>
                    <input type="number" id="hourlyRate" class="paycheckInput" value="36.06" min="0" step="0.5" oninput="recalcPaycheck()">
                    <small>Base hourly rate</small>
                </div>

                <div class="paycheckField d-none" id="hoursPerWeekWrap">
                    <label for="hoursPerWeek">Hours Per Week</label>
                    <input type="number" id="hoursPerWeek" class="paycheckInput" value="40" min="1" max="168" step="1" oninput="recalcPaycheck()">
                    <small>Standard full-time is 40 hrs</small>
                </div>

                <div class="paycheckField">
                    <label for="payFrequency">Paycheck Frequency</label>
                    <select id="payFrequency" class="paycheckInput" onchange="recalcPaycheck()">
                        <option value="52">Weekly (52 paychecks/yr)</option>
                        <option value="26" selected>Bi-Weekly (Every 2 wks / 26 paychecks)</option>
                        <option value="24">Semi-Monthly (Twice a month / 24 paychecks)</option>
                        <option value="12">Monthly (12 paychecks/yr)</option>
                        <option value="1">Annually (1 lump-sum / yr)</option>
                    </select>
                    <small>How frequently your employer pays you</small>
                </div>
            </div>

            <!-- Tax Filing & Location -->
            <div class="sectionTitle">
                <i class="fas fa-file-invoice-dollar text-emerald-600"></i> 2. Tax Status & Withholding
            </div>
            <div class="paycheckFormGrid">
                <div class="paycheckField">
                    <label for="filingStatus">Filing Status</label>
                    <select id="filingStatus" class="paycheckInput" onchange="recalcPaycheck()">
                        <option value="single" selected>Single / Married Filing Separately</option>
                        <option value="married">Married Filing Jointly</option>
                    </select>
                    <small>Determines standard deduction & brackets</small>
                </div>

                <div class="paycheckField">
                    <label for="stateTaxRate">State / Local Tax Rate (%)</label>
                    <input type="number" id="stateTaxRate" class="paycheckInput" value="4.5" min="0" max="25" step="0.1" oninput="recalcPaycheck()">
                    <small>E.g. 0% for TX/FL/WA, ~4-9% avg</small>
                </div>

                <div class="paycheckField">
                    <label for="ficaExempt">FICA Taxes (SS & Medicare)</label>
                    <select id="ficaExempt" class="paycheckInput" onchange="recalcPaycheck()">
                        <option value="standard" selected>Standard (6.2% SS + 1.45% Medicare)</option>
                        <option value="exempt">FICA Exempt (e.g. Student / F1 visa)</option>
                    </select>
                    <small>Mandatory payroll taxes</small>
                </div>
            </div>

            <!-- Pre-Tax Deductions -->
            <div class="sectionTitle">
                <i class="fas fa-shield-alt text-emerald-600"></i> 3. Pre-Tax Deductions (Annual / Percentage)
            </div>
            <div class="paycheckFormGrid">
                <div class="paycheckField">
                    <label for="retirementPercent">401(k) / Retirement (% of Gross)</label>
                    <input type="number" id="retirementPercent" class="paycheckInput" value="6.0" min="0" max="100" step="0.5" oninput="recalcPaycheck()">
                    <small>Pre-tax employer 401(k) or 403(b)</small>
                </div>

                <div class="paycheckField">
                    <label for="healthInsuranceAnnual">Health / Dental / Vision (<span class="currSym">$</span> / Year)</label>
                    <input type="number" id="healthInsuranceAnnual" class="paycheckInput" value="2400" min="0" step="100" oninput="recalcPaycheck()">
                    <small>Total annual insurance premiums</small>
                </div>

                <div class="paycheckField">
                    <label for="hsaAnnual">HSA / FSA / Other (<span class="currSym">$</span> / Year)</label>
                    <input type="number" id="hsaAnnual" class="paycheckInput" value="1000" min="0" step="50" oninput="recalcPaycheck()">
                    <small>Pre-tax savings accounts</small>
                </div>
            </div>

            <!-- Hero Result Banner -->
            <div class="paycheckHeroCard">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <div class="text-uppercase tracking-wider text-emerald-400 fw-bold" style="font-size: 13px;">
                            Net Take-Home Pay Per Paycheck
                        </div>
                        <div class="resPaycheckBig" id="heroNetPaycheck">$2,192.31</div>
                        <div class="resPaycheckSub" id="heroPaycheckSub">Bi-Weekly Paycheck (26 checks / year)</div>
                    </div>
                    <div class="text-end">
                        <div class="text-secondary text-sm fw-bold">ANNUAL TAKE-HOME</div>
                        <div class="h3 fw-bold text-white mb-0" id="heroAnnualNet">$57,000.00</div>
                        <div class="text-xs text-muted" id="heroPercentNet">76.0% of gross earnings</div>
                    </div>
                </div>
            </div>

            <!-- 4 Metrics Summary Grid -->
            <div class="metricsGrid">
                <div class="metricBox">
                    <div class="metricLabel">Effective Tax Rate</div>
                    <div class="metricVal text-danger" id="boxTaxRate">17.8%</div>
                    <div class="metricSub">Federal + FICA + State</div>
                </div>
                <div class="metricBox">
                    <div class="metricLabel">Total Taxes Deducted</div>
                    <div class="metricVal" id="boxTotalTaxes">$13,350</div>
                    <div class="metricSub" id="boxTaxesPerCheck">$513.46 / paycheck</div>
                </div>
                <div class="metricBox">
                    <div class="metricLabel">Pre-Tax Deductions</div>
                    <div class="metricVal text-warning" id="boxPreTax">$7,900</div>
                    <div class="metricSub" id="boxPreTaxPerCheck">$303.85 / paycheck</div>
                </div>
                <div class="metricBox primary">
                    <div class="metricLabel">Gross Pay Per Check</div>
                    <div class="metricVal text-success" id="boxGrossPerCheck">$2,884.62</div>
                    <div class="metricSub" id="boxAnnualGross">$75,000 / year</div>
                </div>
            </div>

            <!-- Itemized Paystub Receipt -->
            <div class="receiptWrap">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-receipt me-2"></i>Itemized Paycheck Deduction Breakdown</h5>
                    <span class="badge bg-secondary" id="receiptFreqBadge">Bi-Weekly</span>
                </div>
                <div class="receiptRow">
                    <span class="receiptTag">Gross Pay Per Paycheck</span>
                    <span class="receiptAmount text-dark" id="itemGrossCheck">$2,884.62</span>
                </div>
                <div class="receiptRow">
                    <span class="receiptTag">Pre-Tax 401(k) / Retirement</span>
                    <span class="receiptAmount receiptDeduct" id="itemRetirement">-$173.08</span>
                </div>
                <div class="receiptRow">
                    <span class="receiptTag">Pre-Tax Health & Dental Premiums</span>
                    <span class="receiptAmount receiptDeduct" id="itemHealth">-$92.31</span>
                </div>
                <div class="receiptRow">
                    <span class="receiptTag">Pre-Tax HSA / FSA Contribution</span>
                    <span class="receiptAmount receiptDeduct" id="itemHsa">-$38.46</span>
                </div>
                <div class="receiptRow">
                    <span class="receiptTag">Federal Income Tax Withholding</span>
                    <span class="receiptAmount receiptDeduct" id="itemFedTax">-$263.15</span>
                </div>
                <div class="receiptRow">
                    <span class="receiptTag">Social Security Tax (6.2% FICA)</span>
                    <span class="receiptAmount receiptDeduct" id="itemSocSec">-$178.85</span>
                </div>
                <div class="receiptRow">
                    <span class="receiptTag">Medicare Tax (1.45% FICA)</span>
                    <span class="receiptAmount receiptDeduct" id="itemMedicare">-$41.83</span>
                </div>
                <div class="receiptRow">
                    <span class="receiptTag">State & Local Income Tax</span>
                    <span class="receiptAmount receiptDeduct" id="itemStateTax">-$104.63</span>
                </div>
                <div class="receiptRow">
                    <span class="text-success fw-bold">Estimated Net Take-Home Pay</span>
                    <span class="receiptAmount text-success" id="itemNetTakeHome">$2,192.31</span>
                </div>
            </div>

            <!-- Multi-Schedule Comparison Table -->
            <div class="mt-4">
                <h5 class="fw-bold text-dark mb-2"><i class="fas fa-calendar-alt me-2 text-primary"></i>Take-Home Pay Across All Pay Schedules</h5>
                <p class="text-muted small mb-3">Compare what your net salary looks like across different payroll cycles.</p>
                <div class="table-responsive">
                    <table class="freqTable">
                        <thead>
                            <tr>
                                <th>Schedule</th>
                                <th>Paychecks / Year</th>
                                <th>Gross Pay</th>
                                <th>Deductions & Taxes</th>
                                <th>Net Take-Home Pay</th>
                            </tr>
                        </thead>
                        <tbody id="multiFreqBody">
                            <!-- Populated via JS -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Editorial & Educational Content -->
        <div class="editorialSection">
            <h2>Understanding Your Take-Home Pay: How Net Salary is Calculated</h2>
            <p>
                Your <strong>take-home pay</strong> (or net salary) is the actual amount of money deposited into your bank account on payday after all payroll deductions, statutory taxes, and voluntary contributions are withheld from your gross salary. Many employees are surprised to find that a \$75,000 or \$100,000 annual salary yields substantially lower net income due to federal, state, and FICA withholdings.
            </p>

            <h3>1. The Components of Payroll Withholding</h3>
            <p>When reviewing your paystub, deductions generally fall into three distinct categories:</p>
            <ul>
                <li>
                    <strong>Pre-Tax Deductions:</strong> Traditional 401(k) / 403(b) retirement plans, health and dental insurance premiums, and Health Savings Accounts (HSA) or Flexible Spending Accounts (FSA). These contributions are deducted directly from your gross income <em>before</em> income taxes are calculated, lowering your overall taxable income.
                </li>
                <li>
                    <strong>FICA (Federal Insurance Contributions Act):</strong> Mandatory federal payroll taxes comprising <strong>Social Security (6.2%)</strong> on earnings up to the annual wage cap limit (\$168,600 for 2024), and <strong>Medicare (1.45%)</strong> on all earnings, plus an additional 0.9% surtax on single earners making over \$200,000 (\$250,000 for married couples).
                </li>
                <li>
                    <strong>Federal & State Income Tax:</strong> Progressive income tax brackets applied to your taxable earnings after applying the IRS Standard Deduction (\$14,600 Single, \$29,200 Married Filing Jointly for 2024).
                </li>
            </ul>

            <h3>2. Standard Paycheck Frequencies Compared</h3>
            <div class="table-responsive my-3">
                <table class="freqTable">
                    <thead>
                        <tr>
                            <th>Pay Schedule</th>
                            <th>Periods / Year</th>
                            <th>Common Industry Practice</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Weekly</strong></td>
                            <td>52</td>
                            <td>Common in construction, manufacturing, hospitality, and hourly trades.</td>
                        </tr>
                        <tr>
                            <td><strong>Bi-Weekly</strong></td>
                            <td>26</td>
                            <td>Paid every other week (typically alternating Fridays). Results in two "3-paycheck" months per year.</td>
                        </tr>
                        <tr>
                            <td><strong>Semi-Monthly</strong></td>
                            <td>24</td>
                            <td>Paid twice per month, typically on the 1st and 15th (or 15th and last day of the month).</td>
                        </tr>
                        <tr>
                            <td><strong>Monthly</strong></td>
                            <td>12</td>
                            <td>Paid once a month (usually the last business day). Common in academia and corporate executive positions.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <h3>3. How to Maximize Your Take-Home Pay</h3>
            <ul>
                <li><strong>Optimize Form W-4:</strong> Ensure your allowances, dependents, and multiple-job adjustments accurately reflect your tax situation to avoid giving the government an interest-free loan through oversized tax refunds.</li>
                <li><strong>Take Advantage of Pre-Tax Benefits:</strong> Contributing to an HSA or 401(k) lowers your adjusted gross income (AGI), decreasing your top-marginal federal and state tax burden.</li>
                <li><strong>Evaluate State Tax Residency:</strong> Moving to states with zero state income tax (such as Texas, Florida, Washington, Nevada, Tennessee, Wyoming, or Alaska) can instantly boost your net take-home pay by 3% to 10% annually.</li>
            </ul>

            <h3>Frequently Asked Questions (FAQs)</h3>
            <div class="mt-3">
                <h4 class="h6 fw-bold text-dark mb-1">What is the difference between Bi-Weekly and Semi-Monthly pay?</h4>
                <p class="small text-muted mb-3">
                    Bi-weekly pay occurs every 14 days, resulting in 26 paychecks per year. Because 52 weeks divided by 2 is 26, two months every year will feature three paychecks instead of two. Semi-monthly occurs exactly twice each month (24 paychecks per year), meaning every monthly budget is identical.
                </p>

                <h4 class="h6 fw-bold text-dark mb-1">Does 401(k) reduce FICA taxes?</h4>
                <p class="small text-muted mb-3">
                    No. Traditional 401(k) contributions reduce your taxable income for <em>Federal and State income taxes</em>, but FICA taxes (Social Security and Medicare) are still levied against your gross salary before retirement deductions are subtracted. However, Section 125 cafeteria plans (health, dental, HSA) do reduce FICA taxable wages.
                </p>

                <h4 class="h6 fw-bold text-dark mb-1">Why does bonus pay get taxed higher?</h4>
                <p class="small text-muted mb-0">
                    Bonuses are classified as supplemental wages by the IRS and are withheld at a statutory flat rate of 22% (or 37% for amounts exceeding \$1 million), which may feel higher or lower than your regular paycheck withholding. However, when you file your annual tax return, bonus income is combined with regular wages, and any excess withholding is refunded.
                </p>
            </div>
        </div>
    </div>
</div>

<script>
let currentCurr = '$';

function setCurrency(symbol, code) {
    currentCurr = symbol;
    document.querySelectorAll('.paycheckCurrPill').forEach(pill => {
        pill.classList.toggle('active', pill.getAttribute('data-curr') === symbol);
    });
    document.querySelectorAll('.currSym').forEach(span => {
        span.textContent = symbol;
    });
    recalcPaycheck();
}

function fmtCurr(val) {
    const num = isNaN(val) ? 0 : val;
    return currentCurr + num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function togglePayBasis() {
    const payType = document.getElementById('payType').value;
    const isHourly = payType === 'hourly';
    document.getElementById('salaryFieldWrap').classList.toggle('d-none', isHourly);
    document.getElementById('hourlyFieldWrap').classList.toggle('d-none', !isHourly);
    document.getElementById('hoursPerWeekWrap').classList.toggle('d-none', !isHourly);
    recalcPaycheck();
}

// 2024 Federal Tax Brackets
function calculateFederalTax(taxableIncome, status) {
    if (taxableIncome <= 0) return 0;
    
    // Standard deductions
    const stdDeduction = status === 'married' ? 29200 : 14600;
    const netTaxable = Math.max(0, taxableIncome - stdDeduction);
    if (netTaxable <= 0) return 0;

    let brackets = [];
    if (status === 'married') {
        brackets = [
            { limit: 23200, rate: 0.10 },
            { limit: 94300, rate: 0.12 },
            { limit: 201050, rate: 0.22 },
            { limit: 383900, rate: 0.24 },
            { limit: 487450, rate: 0.32 },
            { limit: 731200, rate: 0.35 },
            { limit: Infinity, rate: 0.37 }
        ];
    } else {
        brackets = [
            { limit: 11600, rate: 0.10 },
            { limit: 47150, rate: 0.12 },
            { limit: 100525, rate: 0.22 },
            { limit: 191950, rate: 0.24 },
            { limit: 243725, rate: 0.32 },
            { limit: 609350, rate: 0.35 },
            { limit: Infinity, rate: 0.37 }
        ];
    }

    let tax = 0;
    let prev = 0;
    for (const b of brackets) {
        if (netTaxable > prev) {
            const chunk = Math.min(netTaxable, b.limit) - prev;
            tax += chunk * b.rate;
            prev = b.limit;
        } else {
            break;
        }
    }
    return tax;
}

function recalcPaycheck() {
    const payType = document.getElementById('payType').value;
    let annualGross = 0;

    if (payType === 'hourly') {
        const hourlyRate = parseFloat(document.getElementById('hourlyRate').value) || 0;
        const hoursPerWeek = parseFloat(document.getElementById('hoursPerWeek').value) || 0;
        annualGross = hourlyRate * hoursPerWeek * 52;
    } else {
        annualGross = parseFloat(document.getElementById('grossSalary').value) || 0;
    }

    const payFreq = parseInt(document.getElementById('payFrequency').value, 10) || 26;
    const filingStatus = document.getElementById('filingStatus').value;
    const stateTaxRate = (parseFloat(document.getElementById('stateTaxRate').value) || 0) / 100;
    const ficaExempt = document.getElementById('ficaExempt').value === 'exempt';
    const retirementPercent = (parseFloat(document.getElementById('retirementPercent').value) || 0) / 100;
    const healthAnnual = parseFloat(document.getElementById('healthInsuranceAnnual').value) || 0;
    const hsaAnnual = parseFloat(document.getElementById('hsaAnnual').value) || 0;

    // 1. Pre-Tax Deductions
    const annual401k = annualGross * retirementPercent;
    const preTaxHealthcare = healthAnnual + hsaAnnual;
    const totalPreTaxDeductions = annual401k + preTaxHealthcare;

    // 2. FICA Calculation (Social Security & Medicare)
    // Section 125 cafeteria plans (health/HSA) reduce FICA wages; 401k does NOT
    let annualSocSec = 0;
    let annualMedicare = 0;

    if (!ficaExempt) {
        const ficaWages = Math.max(0, annualGross - preTaxHealthcare);
        const ssCap = 168600; // 2024 limit
        const ssTaxableWages = Math.min(ficaWages, ssCap);
        annualSocSec = ssTaxableWages * 0.062;

        // Base Medicare 1.45%
        annualMedicare = ficaWages * 0.0145;

        // Additional Medicare Tax (0.9% over $200k single / $250k married)
        const medThreshold = filingStatus === 'married' ? 250000 : 200000;
        if (ficaWages > medThreshold) {
            annualMedicare += (ficaWages - medThreshold) * 0.009;
        }
    }

    // 3. Federal Income Tax
    // Pre-tax 401k and pre-tax health/HSA both reduce Federal & State taxable income
    const fedTaxableIncome = Math.max(0, annualGross - totalPreTaxDeductions);
    const annualFedTax = calculateFederalTax(fedTaxableIncome, filingStatus);

    // 4. State & Local Income Tax
    // Approximation: flat rate on post-pretax taxable income after standard deduction
    const stdDeduction = filingStatus === 'married' ? 29200 : 14600;
    const stateTaxable = Math.max(0, fedTaxableIncome - stdDeduction);
    const annualStateTax = stateTaxable * stateTaxRate;

    // Total Taxes & Net Annual Pay
    const totalAnnualTaxes = annualFedTax + annualSocSec + annualMedicare + annualStateTax;
    const annualNetPay = Math.max(0, annualGross - totalPreTaxDeductions - totalAnnualTaxes);

    // Paycheck specific breakdowns
    const grossPerCheck = annualGross / payFreq;
    const netPerCheck = annualNetPay / payFreq;
    const taxesPerCheck = totalAnnualTaxes / payFreq;
    const preTaxPerCheck = totalPreTaxDeductions / payFreq;

    const retirementPerCheck = annual401k / payFreq;
    const healthPerCheck = healthAnnual / payFreq;
    const hsaPerCheck = hsaAnnual / payFreq;
    const fedTaxPerCheck = annualFedTax / payFreq;
    const socSecPerCheck = annualSocSec / payFreq;
    const medicarePerCheck = annualMedicare / payFreq;
    const stateTaxPerCheck = annualStateTax / payFreq;

    const effTaxRate = annualGross > 0 ? ((totalAnnualTaxes / annualGross) * 100).toFixed(1) : '0.0';
    const netPercent = annualGross > 0 ? ((annualNetPay / annualGross) * 100).toFixed(1) : '0.0';

    // Update Hero Banner
    document.getElementById('heroNetPaycheck').textContent = fmtCurr(netPerCheck);
    const freqLabels = {
        52: 'Weekly Paycheck (52 checks / year)',
        26: 'Bi-Weekly Paycheck (26 checks / year)',
        24: 'Semi-Monthly Paycheck (24 checks / year)',
        12: 'Monthly Paycheck (12 checks / year)',
        1: 'Annual Lump-Sum (1 check / year)'
    };
    document.getElementById('heroPaycheckSub').textContent = freqLabels[payFreq] || 'Per Paycheck';
    document.getElementById('heroAnnualNet').textContent = fmtCurr(annualNetPay);
    document.getElementById('heroPercentNet').textContent = `${netPercent}% of gross earnings`;

    // Update 4 Metric Boxes
    document.getElementById('boxTaxRate').textContent = effTaxRate + '%';
    document.getElementById('boxTotalTaxes').textContent = fmtCurr(totalAnnualTaxes);
    document.getElementById('boxTaxesPerCheck').textContent = `${fmtCurr(taxesPerCheck)} / paycheck`;
    document.getElementById('boxPreTax').textContent = fmtCurr(totalPreTaxDeductions);
    document.getElementById('boxPreTaxPerCheck').textContent = `${fmtCurr(preTaxPerCheck)} / paycheck`;
    document.getElementById('boxGrossPerCheck').textContent = fmtCurr(grossPerCheck);
    document.getElementById('boxAnnualGross').textContent = `${fmtCurr(annualGross)} / year`;

    // Update Itemized Receipt
    const freqBadgeLabels = {
        52: 'Weekly',
        26: 'Bi-Weekly',
        24: 'Semi-Monthly',
        12: 'Monthly',
        1: 'Annually'
    };
    document.getElementById('receiptFreqBadge').textContent = freqBadgeLabels[payFreq] || 'Per Check';
    document.getElementById('itemGrossCheck').textContent = fmtCurr(grossPerCheck);
    document.getElementById('itemRetirement').textContent = '-' + fmtCurr(retirementPerCheck);
    document.getElementById('itemHealth').textContent = '-' + fmtCurr(healthPerCheck);
    document.getElementById('itemHsa').textContent = '-' + fmtCurr(hsaPerCheck);
    document.getElementById('itemFedTax').textContent = '-' + fmtCurr(fedTaxPerCheck);
    document.getElementById('itemSocSec').textContent = '-' + fmtCurr(socSecPerCheck);
    document.getElementById('itemMedicare').textContent = '-' + fmtCurr(medicarePerCheck);
    document.getElementById('itemStateTax').textContent = '-' + fmtCurr(stateTaxPerCheck);
    document.getElementById('itemNetTakeHome').textContent = fmtCurr(netPerCheck);

    // Multi-Frequency Comparison Table
    const schedules = [
        { label: 'Weekly', checks: 52 },
        { label: 'Bi-Weekly', checks: 26 },
        { label: 'Semi-Monthly', checks: 24 },
        { label: 'Monthly', checks: 12 },
        { label: 'Annually', checks: 1 }
    ];

    let multiRows = '';
    schedules.forEach(s => {
        const isCurrent = s.checks === payFreq;
        const sGross = annualGross / s.checks;
        const sDeduct = (totalPreTaxDeductions + totalAnnualTaxes) / s.checks;
        const sNet = annualNetPay / s.checks;
        multiRows += `
            <tr class="${isCurrent ? 'activeRow' : ''}">
                <td><strong>${s.label}</strong> ${isCurrent ? '<span class="badge bg-success ms-1">Selected</span>' : ''}</td>
                <td>${s.checks}</td>
                <td>${fmtCurr(sGross)}</td>
                <td class="text-danger">-${fmtCurr(sDeduct)}</td>
                <td class="text-success fw-bold">${fmtCurr(sNet)}</td>
            </tr>
        `;
    });
    document.getElementById('multiFreqBody').innerHTML = multiRows;
}

document.addEventListener('DOMContentLoaded', () => {
    recalcPaycheck();
});
</script>
@endsection