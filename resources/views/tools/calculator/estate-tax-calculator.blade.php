@extends('layouts.app', ['title' => 'Estate Tax Calculator - Federal & State Inheritance Tax Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .estateCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .estateCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .estateCalcBadge {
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
    .estateCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .estateCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .estateCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Estate Form Grid */
    .estateGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .estateCol {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
    }
    .estateColTitle {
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

    .estateField {
        margin-bottom: 16px;
    }
    .estateField:last-child {
        margin-bottom: 0;
    }
    .estateLabel {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 6px;
    }
    .estateSubLabel {
        font-size: 11px;
        color: #64748b;
        font-weight: normal;
        margin-top: 2px;
    }
    .estateInputWrap {
        position: relative;
        display: flex;
        align-items: center;
    }
    .estateInputPrefix {
        position: absolute;
        left: 14px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }
    .estateInputSuffix {
        position: absolute;
        right: 14px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        pointer-events: none;
    }
    .estateInput {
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
    .estateInput.noPrefix {
        padding-left: 14px;
    }
    .estateInput.hasSuffix {
        padding-right: 36px;
    }
    .estateInput:focus {
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.15);
    }
    .estateSelect {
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
    .estateCurrBar {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .estateCurrPill {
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
    .estateCurrPill.active {
        background: #059669;
        color: #ffffff;
        border-color: #059669;
    }

    /* Results section */
    .estateResultBox {
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 24px;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        transition: all 0.2s ease;
    }
    .estateResultHeader {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        flex-wrap: wrap;
        gap: 10px;
    }
    .estateResultTag {
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 6px 14px;
        border-radius: 99px;
        background: #dcfce7;
        color: #15803d;
    }
    .estateResultBigVal {
        font-size: 36px;
        font-weight: 900;
        color: #0f172a;
        line-height: 1.1;
    }
    .estateResultSubText {
        font-size: 14px;
        color: #475569;
        margin-top: 4px;
    }

    /* Stat cards */
    .estateMetricsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .estateMetricCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .estateMetricLabel {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-bottom: 6px;
    }
    .estateMetricVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
    }

    /* Comparison Table */
    .estateTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }
    .estateTable th, .estateTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
    }
    .estateTable th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        text-align: left;
    }
    .estateTable td.amount {
        text-align: right;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
    }

    .estateActionBtns {
        display: flex;
        gap: 12px;
        justify-content: center;
        margin-top: 20px;
    }
    .estateBtn {
        padding: 10px 22px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        border: none;
        transition: all 0.15s ease;
    }
    .estateBtnReset {
        background: #e2e8f0;
        color: #334155;
    }
    .estateBtnReset:hover {
        background: #cbd5e1;
    }

    /* Content & Guide sections */
    .estateContentCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 32px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
        color: #334155;
        line-height: 1.7;
    }
    .estateContentCard h2 {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        margin: 28px 0 12px 0;
    }
    .estateContentCard h2:first-child {
        margin-top: 0;
    }
    .estateContentCard h3 {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin: 20px 0 8px 0;
    }
    .estateContentCard p {
        margin-bottom: 16px;
        color: #475569;
    }
    .estateContentCard ul {
        margin-bottom: 16px;
        padding-left: 20px;
    }
    .estateContentCard li {
        margin-bottom: 8px;
    }
</style>

<div class="container py-4">
    <div class="estateCalcWrap">
        <!-- Header -->
        <div class="estateCalcHeader">
            <span class="estateCalcBadge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                Wealth & Inheritance Planning
            </span>
            <h1 class="estateCalcTitle">Estate Tax Calculator</h1>
            <p class="estateCalcSub">
                Calculate federal and state estate tax liability, lifetime taxable gifts, applicable marital & charitable deductions, and final inheritance distributions.
            </p>
        </div>

        <!-- Currency Selector -->
        <div class="estateCurrBar">
            <span style="font-size: 13px; font-weight: 700; color: #64748b;">Currency:</span>
            <button type="button" class="estateCurrPill active" data-symbol="$" data-code="USD">$ USD</button>
            <button type="button" class="estateCurrPill" data-symbol="€" data-code="EUR">€ EUR</button>
            <button type="button" class="estateCurrPill" data-symbol="£" data-code="GBP">£ GBP</button>
            <button type="button" class="estateCurrPill" data-symbol="₹" data-code="INR">₹ INR</button>
            <button type="button" class="estateCurrPill" data-symbol="C$" data-code="CAD">C$ CAD</button>
            <button type="button" class="estateCurrPill" data-symbol="A$" data-code="AUD">A$ AUD</button>
        </div>

        <!-- Main Calculator Card -->
        <div class="estateCalcCard">
            <div class="estateGrid">
                <!-- Column 1: Gross Estate Assets -->
                <div class="estateCol">
                    <div class="estateColTitle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                        Gross Estate Assets
                    </div>

                    <div class="estateField">
                        <label class="estateLabel" for="realEstate">Real Estate & Properties</label>
                        <div class="estateInputWrap">
                            <span class="estateInputPrefix">$</span>
                            <input type="number" id="realEstate" class="estateInput" value="5000000" min="0" step="10000">
                        </div>
                        <div class="estateSubLabel">Primary home, vacation homes, land, commercial properties</div>
                    </div>

                    <div class="estateField">
                        <label class="estateLabel" for="investments">Investments & Liquid Cash</label>
                        <div class="estateInputWrap">
                            <span class="estateInputPrefix">$</span>
                            <input type="number" id="investments" class="estateInput" value="6500000" min="0" step="10000">
                        </div>
                        <div class="estateSubLabel">Stocks, bonds, mutual funds, savings, CDs</div>
                    </div>

                    <div class="estateField">
                        <label class="estateLabel" for="retirement">Retirement & Pension Accounts</label>
                        <div class="estateInputWrap">
                            <span class="estateInputPrefix">$</span>
                            <input type="number" id="retirement" class="estateInput" value="2500000" min="0" step="10000">
                        </div>
                        <div class="estateSubLabel">401(k), IRA, Roth IRA, defined pensions</div>
                    </div>

                    <div class="estateField">
                        <label class="estateLabel" for="lifeInsurance">Life Insurance & Business Interests</label>
                        <div class="estateInputWrap">
                            <span class="estateInputPrefix">$</span>
                            <input type="number" id="lifeInsurance" class="estateInput" value="1000000" min="0" step="10000">
                        </div>
                        <div class="estateSubLabel">Death benefit policies owned, private businesses, LLC shares</div>
                    </div>

                    <div class="estateField">
                        <label class="estateLabel" for="otherAssets">Personal & Other Valuables</label>
                        <div class="estateInputWrap">
                            <span class="estateInputPrefix">$</span>
                            <input type="number" id="otherAssets" class="estateInput" value="500000" min="0" step="5000">
                        </div>
                        <div class="estateSubLabel">Vehicles, jewelry, art collections, collectibles</div>
                    </div>
                </div>

                <!-- Column 2: Liabilities & Deductions -->
                <div class="estateCol">
                    <div class="estateColTitle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
                        Debts, Exemptions & Deductions
                    </div>

                    <div class="estateField">
                        <label class="estateLabel" for="mortgagesDebts">Mortgages, Debts & Liens</label>
                        <div class="estateInputWrap">
                            <span class="estateInputPrefix">$</span>
                            <input type="number" id="mortgagesDebts" class="estateInput" value="800000" min="0" step="10000">
                        </div>
                        <div class="estateSubLabel">Remaining mortgage balances, personal loans, tax liens</div>
                    </div>

                    <div class="estateField">
                        <label class="estateLabel" for="adminExpenses">Funeral & Administration Expenses</label>
                        <div class="estateInputWrap">
                            <span class="estateInputPrefix">$</span>
                            <input type="number" id="adminExpenses" class="estateInput" value="150000" min="0" step="5000">
                        </div>
                        <div class="estateSubLabel">Executor fees, attorney legal costs, probate court fees</div>
                    </div>

                    <div class="estateField">
                        <label class="estateLabel" for="maritalDeduction">Bequest to Surviving Spouse (Marital Deduction)</label>
                        <div class="estateInputWrap">
                            <span class="estateInputPrefix">$</span>
                            <input type="number" id="maritalDeduction" class="estateInput" value="0" min="0" step="50000">
                        </div>
                        <div class="estateSubLabel">Assets left directly to a US-citizen spouse are 100% tax-free</div>
                    </div>

                    <div class="estateField">
                        <label class="estateLabel" for="charitableDeduction">Charitable Bequests</label>
                        <div class="estateInputWrap">
                            <span class="estateInputPrefix">$</span>
                            <input type="number" id="charitableDeduction" class="estateInput" value="250000" min="0" step="10000">
                        </div>
                        <div class="estateSubLabel">Bequests to qualifying 501(c)(3) charitable organizations</div>
                    </div>

                    <div class="estateField">
                        <label class="estateLabel" for="taxYearExemption">Federal Exemption Threshold</label>
                        <select id="taxYearExemption" class="estateSelect">
                            <option value="13610000" selected>2024 - $13,610,000 (Single Individual)</option>
                            <option value="27220000">2024 - $27,220,000 (Married Couple with Portability)</option>
                            <option value="12920000">2023 - $12,920,000 (Single Individual)</option>
                            <option value="25840000">2023 - $25,840,000 (Married Couple with Portability)</option>
                            <option value="7000000">Post-TCJA Sunset Projection (~$7,000,000 Single)</option>
                            <option value="custom">Custom Lifetime Exemption Amount</option>
                        </select>
                    </div>

                    <div class="estateField" id="customExemptionField" style="display: none;">
                        <label class="estateLabel" for="customExemption">Custom Federal Exemption</label>
                        <div class="estateInputWrap">
                            <span class="estateInputPrefix">$</span>
                            <input type="number" id="customExemption" class="estateInput" value="13610000" min="0" step="100000">
                        </div>
                    </div>

                    <div class="estateField">
                        <label class="estateLabel" for="priorGifts">Lifetime Taxable Gifts Already Used</label>
                        <div class="estateInputWrap">
                            <span class="estateInputPrefix">$</span>
                            <input type="number" id="priorGifts" class="estateInput" value="0" min="0" step="10000">
                        </div>
                        <div class="estateSubLabel">Reported on Form 709 reducing your lifetime unified exemption</div>
                    </div>

                    <div class="estateField">
                        <label class="estateLabel" for="stateRate">State Estate / Inheritance Tax Rate</label>
                        <div class="estateInputWrap">
                            <input type="number" id="stateRate" class="estateInput noPrefix hasSuffix" value="0" min="0" max="25" step="0.5">
                            <span class="estateInputSuffix">%</span>
                        </div>
                        <div class="estateSubLabel">Applicable if residing in WA, OR, NY, MA, IL, MD, PA, NJ, etc.</div>
                    </div>
                </div>
            </div>

            <!-- Big Result Box -->
            <div id="estateResultBox" class="estateResultBox">
                <div class="estateResultHeader">
                    <div>
                        <span id="estateTaxStatusBadge" class="estateResultTag">Estate Tax Status</span>
                        <div class="estateResultSubText" id="estateTaxSummaryText">Based on assets and available lifetime unified tax exemption</div>
                    </div>
                    <div style="text-align: right;">
                        <div style="font-size: 13px; font-weight: 700; color: #64748b;">Total Estimated Estate Tax</div>
                        <div id="estateTotalTaxBig" class="estateResultBigVal">$0</div>
                    </div>
                </div>
            </div>

            <!-- Metric Cards -->
            <div class="estateMetricsGrid">
                <div class="estateMetricCard">
                    <div class="estateMetricLabel">Gross Estate Value</div>
                    <div id="metricGrossEstate" class="estateMetricVal">$0</div>
                </div>
                <div class="estateMetricCard">
                    <div class="estateMetricLabel">Total Deductions</div>
                    <div id="metricTotalDeductions" class="estateMetricVal">$0</div>
                </div>
                <div class="estateMetricCard">
                    <div class="estateMetricLabel">Taxable Estate</div>
                    <div id="metricTaxableEstate" class="estateMetricVal">$0</div>
                </div>
                <div class="estateMetricCard">
                    <div class="estateMetricLabel">Net Wealth to Heirs</div>
                    <div id="metricNetInheritance" class="estateMetricVal" style="color: #059669;">$0</div>
                </div>
            </div>

            <!-- Breakdown Table -->
            <div style="overflow-x: auto;">
                <table class="estateTable">
                    <thead>
                        <tr>
                            <th>Line Item</th>
                            <th class="amount">Calculation / Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Total Gross Estate (Real Estate, Investments, Insurance, Personal)</td>
                            <td class="amount" id="rowGrossEstate">$0</td>
                        </tr>
                        <tr>
                            <td>Less: Mortgages, Liens, & Liabilities</td>
                            <td class="amount" id="rowDebts" style="color: #dc2626;">-$0</td>
                        </tr>
                        <tr>
                            <td>Less: Funeral, Administrative & Legal Costs</td>
                            <td class="amount" id="rowAdmin" style="color: #dc2626;">-$0</td>
                        </tr>
                        <tr>
                            <td>Less: Marital Deduction (Unlimited Spouse Exemption)</td>
                            <td class="amount" id="rowMarital" style="color: #dc2626;">-$0</td>
                        </tr>
                        <tr>
                            <td>Less: Charitable Bequests Deduction</td>
                            <td class="amount" id="rowCharitable" style="color: #dc2626;">-$0</td>
                        </tr>
                        <tr style="background: #f8fafc; font-weight: 700;">
                            <td>Adjusted Taxable Estate</td>
                            <td class="amount" id="rowAdjustedEstate">$0</td>
                        </tr>
                        <tr>
                            <td>Federal Exemption Threshold Available (After Lifetime Gifts)</td>
                            <td class="amount" id="rowExemption">$0</td>
                        </tr>
                        <tr>
                            <td>Taxable Amount Subject to Federal Estate Tax (Top Rate 40%)</td>
                            <td class="amount" id="rowFedTaxable">$0</td>
                        </tr>
                        <tr style="font-weight: 700;">
                            <td>Federal Estate Tax Due</td>
                            <td class="amount" id="rowFedTaxDue">$0</td>
                        </tr>
                        <tr>
                            <td>State Estate / Inheritance Tax Due</td>
                            <td class="amount" id="rowStateTaxDue">$0</td>
                        </tr>
                        <tr style="background: #ecfdf5; font-weight: 800; font-size: 15px;">
                            <td>Net Remaining Inheritance Distributed to Beneficiaries</td>
                            <td class="amount" id="rowNetToHeirs" style="color: #059669;">$0</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="estateActionBtns">
                <button type="button" id="btnResetEstate" class="estateBtn estateBtnReset">Reset Defaults</button>
            </div>
        </div>

        <!-- Educational Guide and Content -->
        <div class="estateContentCard">
            <h2>Understanding the Estate Tax and Unified Credit</h2>
            <p>
                The federal estate tax is a levy on the transfer of property after a person passes away. It accounts for everything an individual owned or had certain interests in on the date of death: real estate, cash accounts, brokerage investments, trusts, annuities, business ownership interests, and even death benefits from life insurance policies owned by the decedent.
            </p>

            <h3>How the Federal Estate Tax Exemption Works</h3>
            <p>
                In the United States, most families will never owe federal estate taxes thanks to the generous lifetime basic exclusion amount. For 2024, the federal estate tax exemption is <strong>$13,610,000 per individual</strong> ($27,220,000 for a married couple utilizing portability). The statutory top marginal federal estate tax rate is <strong>40%</strong> applied to values exceeding the exclusion threshold.
            </p>

            <h3>Deductions That Reduce Your Taxable Estate</h3>
            <ul>
                <li><strong>Unlimited Marital Deduction:</strong> Any amount transferred to a surviving spouse who is a U.S. citizen is 100% exempt from federal estate taxes, regardless of value.</li>
                <li><strong>Charitable Deduction:</strong> Transfers and bequests made to qualified tax-exempt charities, private foundations, or donor-advised funds are completely deductible from the gross estate.</li>
                <li><strong>Debts and Mortgages:</strong> Mortgages on real estate, outstanding personal loans, unpaid income taxes, and credit card debts are subtracted before calculating tax liability.</li>
                <li><strong>Administrative & Funeral Expenses:</strong> Funeral costs, probate filing fees, appraisal charges, attorney fees, and executor compensation reduce taxable estate value.</li>
            </ul>

            <h3>State Estate Taxes vs. Federal Estate Taxes</h3>
            <p>
                Even if your estate falls below the federal $13.61 million threshold, several states impose their own estate taxes or inheritance taxes with much lower exemption limits (ranging from $1 million in Oregon and Massachusetts to $6.94 million in New York). State estate tax rates typically range between 10% and 20%.
            </p>

            <h3>Key Strategies to Minimize Estate Taxes</h3>
            <ul>
                <li><strong>Annual Exclusion Gifting:</strong> Gift up to $18,000 per year per recipient (for 2024) without using any of your lifetime federal exclusion amount.</li>
                <li><strong>Irrevocable Life Insurance Trusts (ILIT):</strong> Removing ownership of high-value life insurance policies prevents proceeds from adding to your taxable estate.</li>
                <li><strong>Spousal Lifetime Access Trusts (SLATs):</strong> Locking in high exemption limits before future statutory legislative sunset provisions.</li>
                <li><strong>Charitable Remainder Trusts (CRT):</strong> Securing upfront income stream while generating philanthropic tax deductions for the estate.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let currSymbol = '$';

    // DOM Elements
    const realEstate = document.getElementById('realEstate');
    const investments = document.getElementById('investments');
    const retirement = document.getElementById('retirement');
    const lifeInsurance = document.getElementById('lifeInsurance');
    const otherAssets = document.getElementById('otherAssets');

    const mortgagesDebts = document.getElementById('mortgagesDebts');
    const adminExpenses = document.getElementById('adminExpenses');
    const maritalDeduction = document.getElementById('maritalDeduction');
    const charitableDeduction = document.getElementById('charitableDeduction');
    const taxYearExemption = document.getElementById('taxYearExemption');
    const customExemptionField = document.getElementById('customExemptionField');
    const customExemption = document.getElementById('customExemption');
    const priorGifts = document.getElementById('priorGifts');
    const stateRate = document.getElementById('stateRate');

    const estateResultBox = document.getElementById('estateResultBox');
    const estateTaxStatusBadge = document.getElementById('estateTaxStatusBadge');
    const estateTaxSummaryText = document.getElementById('estateTaxSummaryText');
    const estateTotalTaxBig = document.getElementById('estateTotalTaxBig');

    const metricGrossEstate = document.getElementById('metricGrossEstate');
    const metricTotalDeductions = document.getElementById('metricTotalDeductions');
    const metricTaxableEstate = document.getElementById('metricTaxableEstate');
    const metricNetInheritance = document.getElementById('metricNetInheritance');

    const rowGrossEstate = document.getElementById('rowGrossEstate');
    const rowDebts = document.getElementById('rowDebts');
    const rowAdmin = document.getElementById('rowAdmin');
    const rowMarital = document.getElementById('rowMarital');
    const rowCharitable = document.getElementById('rowCharitable');
    const rowAdjustedEstate = document.getElementById('rowAdjustedEstate');
    const rowExemption = document.getElementById('rowExemption');
    const rowFedTaxable = document.getElementById('rowFedTaxable');
    const rowFedTaxDue = document.getElementById('rowFedTaxDue');
    const rowStateTaxDue = document.getElementById('rowStateTaxDue');
    const rowNetToHeirs = document.getElementById('rowNetToHeirs');

    const btnResetEstate = document.getElementById('btnResetEstate');
    const currPills = document.querySelectorAll('.estateCurrPill');
    const prefixSpans = document.querySelectorAll('.estateInputPrefix');

    // Currency Switcher
    currPills.forEach(pill => {
        pill.addEventListener('click', function() {
            currPills.forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            currSymbol = this.getAttribute('data-symbol');
            prefixSpans.forEach(span => {
                span.textContent = currSymbol;
            });
            calculateEstateTax();
        });
    });

    taxYearExemption.addEventListener('change', function () {
        if (this.value === 'custom') {
            customExemptionField.style.display = 'block';
        } else {
            customExemptionField.style.display = 'none';
        }
        calculateEstateTax();
    });

    // Formatting helper
    function fmt(val) {
        return currSymbol + Math.round(val).toLocaleString();
    }

    // Federal Estate Tax Brackets (up to 40%)
    function computeFederalTax(taxableOverExemption) {
        if (taxableOverExemption <= 0) return 0;
        // Top marginal federal estate tax bracket is 40%
        return taxableOverExemption * 0.40;
    }

    function calculateEstateTax() {
        const re = Math.max(0, parseFloat(realEstate.value) || 0);
        const inv = Math.max(0, parseFloat(investments.value) || 0);
        const ret = Math.max(0, parseFloat(retirement.value) || 0);
        const li = Math.max(0, parseFloat(lifeInsurance.value) || 0);
        const oth = Math.max(0, parseFloat(otherAssets.value) || 0);

        const totalGross = re + inv + ret + li + oth;

        const debts = Math.max(0, parseFloat(mortgagesDebts.value) || 0);
        const admin = Math.max(0, parseFloat(adminExpenses.value) || 0);
        const marital = Math.max(0, parseFloat(maritalDeduction.value) || 0);
        const charity = Math.max(0, parseFloat(charitableDeduction.value) || 0);

        const totalDeductions = debts + admin + marital + charity;
        const adjustedTaxableEstate = Math.max(0, totalGross - totalDeductions);

        let exemptionBase = 0;
        if (taxYearExemption.value === 'custom') {
            exemptionBase = Math.max(0, parseFloat(customExemption.value) || 0);
        } else {
            exemptionBase = parseFloat(taxYearExemption.value) || 13610000;
        }

        const gifts = Math.max(0, parseFloat(priorGifts.value) || 0);
        const remainingExemption = Math.max(0, exemptionBase - gifts);

        const taxableOverFed = Math.max(0, adjustedTaxableEstate - remainingExemption);
        const fedTaxDue = computeFederalTax(taxableOverFed);

        const sRate = Math.max(0, Math.min(25, parseFloat(stateRate.value) || 0)) / 100;
        const stateTaxDue = adjustedTaxableEstate * sRate;

        const totalEstateTax = fedTaxDue + stateTaxDue;
        const netToBeneficiaries = Math.max(0, totalGross - debts - admin - charity - totalEstateTax);

        // Update Big Result Box
        estateTotalTaxBig.textContent = fmt(totalEstateTax);

        if (totalEstateTax === 0) {
            estateResultBox.style.background = '#f0fdf4';
            estateResultBox.style.borderColor = '#bbf7d0';
            estateTaxStatusBadge.style.background = '#dcfce7';
            estateTaxStatusBadge.style.color = '#15803d';
            estateTaxStatusBadge.textContent = 'NO ESTATE TAX DUE (100% EXEMPT)';
            estateTaxSummaryText.textContent = 'The taxable estate is completely sheltered by available lifetime exemptions and deductions.';
        } else {
            estateResultBox.style.background = '#fef2f2';
            estateResultBox.style.borderColor = '#fecaca';
            estateTaxStatusBadge.style.background = '#fee2e2';
            estateTaxStatusBadge.style.color = '#b91c1c';
            estateTaxStatusBadge.textContent = 'ESTATE TAX PAYABLE';
            const effectiveRate = ((totalEstateTax / totalGross) * 100).toFixed(1);
            estateTaxSummaryText.textContent = `Effective estate tax rate is ${effectiveRate}% of the total gross estate.`;
        }

        // Update Metric Cards
        metricGrossEstate.textContent = fmt(totalGross);
        metricTotalDeductions.textContent = fmt(totalDeductions);
        metricTaxableEstate.textContent = fmt(adjustedTaxableEstate);
        metricNetInheritance.textContent = fmt(netToBeneficiaries);

        // Update Breakdown Table
        rowGrossEstate.textContent = fmt(totalGross);
        rowDebts.textContent = '-' + fmt(debts);
        rowAdmin.textContent = '-' + fmt(admin);
        rowMarital.textContent = '-' + fmt(marital);
        rowCharitable.textContent = '-' + fmt(charity);
        rowAdjustedEstate.textContent = fmt(adjustedTaxableEstate);
        rowExemption.textContent = fmt(remainingExemption);
        rowFedTaxable.textContent = fmt(taxableOverFed);
        rowFedTaxDue.textContent = fmt(fedTaxDue);
        rowStateTaxDue.textContent = fmt(stateTaxDue);
        rowNetToHeirs.textContent = fmt(netToBeneficiaries);
    }

    // Attach event listeners to all inputs
    const allInputs = [
        realEstate, investments, retirement, lifeInsurance, otherAssets,
        mortgagesDebts, adminExpenses, maritalDeduction, charitableDeduction,
        customExemption, priorGifts, stateRate
    ];
    allInputs.forEach(input => {
        input.addEventListener('input', calculateEstateTax);
    });

    // Reset button
    btnResetEstate.addEventListener('click', function() {
        realEstate.value = 5000000;
        investments.value = 6500000;
        retirement.value = 2500000;
        lifeInsurance.value = 1000000;
        otherAssets.value = 500000;

        mortgagesDebts.value = 800000;
        adminExpenses.value = 150000;
        maritalDeduction.value = 0;
        charitableDeduction.value = 250000;
        taxYearExemption.value = "13610000";
        customExemptionField.style.display = 'none';
        customExemption.value = 13610000;
        priorGifts.value = 0;
        stateRate.value = 0;

        calculateEstateTax();
    });

    // Initial calculation
    calculateEstateTax();
});
</script>
@endsection