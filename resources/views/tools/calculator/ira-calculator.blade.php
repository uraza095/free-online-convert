@extends('layouts.app', ['title' => 'IRA Calculator - Traditional & Roth Retirement Savings Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .iraCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .iraCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .iraCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.12) 0%, rgba(37, 99, 235, 0.12) 100%);
        color: #2563eb;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .iraCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .iraCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .iraCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Type Switcher */
    .typeSwitchWrap {
        display: flex;
        justify-content: center;
        margin-bottom: 22px;
    }
    .typeSwitch {
        display: inline-flex;
        background: #f1f5f9;
        padding: 4px;
        border-radius: 12px;
        gap: 4px;
    }
    .typeBtn {
        padding: 8px 20px;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        border: none;
        background: transparent;
        color: #64748b;
        transition: all 0.2s;
    }
    .typeBtn.active {
        background: #ffffff;
        color: #0f172a;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }

    /* Currency selector */
    .currSelectWrap {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        margin-bottom: 16px;
    }
    .currLabel {
        font-size: 13px;
        font-weight: 600;
        color: #64748b;
    }
    .currSelect {
        padding: 6px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        background: #f8fafc;
        color: #0f172a;
    }

    /* Form Grid */
    .iraFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .iraField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .iraField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .iraInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .iraInput:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }
    .iraHelper {
        font-size: 11px;
        color: #64748b;
        line-height: 1.25;
    }

    /* Hero Banner */
    .iraHeroCard {
        background: linear-gradient(135deg, #1e3a8a 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resIraBig {
        font-size: 42px;
        font-weight: 900;
        color: #60a5fa;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }
    .iraHeroGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        margin-top: 18px;
        padding-top: 18px;
        border-top: 1px solid rgba(255, 255, 255, 0.12);
    }
    .iraHeroItem span {
        display: block;
        font-size: 12px;
        color: #bfdbfe;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 4px;
    }
    .iraHeroItem strong {
        font-size: 20px;
        color: #ffffff;
        font-family: monospace;
    }

    /* Comparison Cards */
    .compGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 24px;
    }
    @media (max-width: 640px) {
        .compGrid { grid-template-columns: 1fr; }
    }
    .compBox {
        padding: 20px;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
    }
    .compBox.trad {
        background: #eff6ff;
        border-color: #bfdbfe;
    }
    .compBox.roth {
        background: #f0fdf4;
        border-color: #bbf7d0;
    }
    .compBox h4 {
        font-size: 15px;
        font-weight: 800;
        margin: 0 0 12px 0;
        display: flex;
        justify-content: space-between;
    }
    .compBox.trad h4 { color: #1e40af; }
    .compBox.roth h4 { color: #166534; }
    .compRow {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        padding: 6px 0;
        border-bottom: 1px dashed rgba(0,0,0,0.08);
    }
    .compRow:last-child {
        border-bottom: none;
        font-weight: 800;
        padding-top: 10px;
        font-size: 14px;
    }

    /* Visual Progress Bar */
    .barContainer {
        margin-bottom: 24px;
        padding: 16px 20px;
        background: #f8fafc;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
    }
    .barTrack {
        height: 18px;
        background: #e2e8f0;
        border-radius: 9px;
        overflow: hidden;
        display: flex;
        margin: 10px 0;
    }
    .barPartContrib {
        background: #3b82f6;
        transition: width 0.3s ease;
    }
    .barPartGain {
        background: #10b981;
        transition: width 0.3s ease;
    }
    .barLegend {
        display: flex;
        gap: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    .legendDot {
        display: inline-block;
        width: 10px;
        height: 10px;
        border-radius: 3px;
        margin-right: 5px;
    }

    /* Schedule Table */
    .schedWrap {
        margin-top: 24px;
    }
    .schedHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }
    .schedHeader h3 {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
    }
    .tableOverflow {
        max-height: 400px;
        overflow-y: auto;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
    }
    .schedTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        text-align: right;
    }
    .schedTable th {
        background: #f1f5f9;
        color: #475569;
        font-weight: 700;
        padding: 10px 14px;
        position: sticky;
        top: 0;
        border-bottom: 2px solid #cbd5e1;
    }
    .schedTable td {
        padding: 8px 14px;
        border-bottom: 1px solid #e2e8f0;
        color: #1e293b;
    }
    .schedTable tr:nth-child(even) {
        background: #f8fafc;
    }
    .schedTable tr:hover {
        background: #eff6ff;
    }
</style>

<div class="iraCalcWrap">
    <div class="iraCalcHeader">
        <span class="iraCalcBadge">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            Retirement Savings & Wealth Plan
        </span>
        <h1 class="iraCalcTitle">IRA Calculator</h1>
        <p class="iraCalcSub">Calculate your Individual Retirement Account (Traditional & Roth IRA) future nest egg, annual compound earnings, tax deductions, and spendable retirement balance.</p>
    </div>

    <div class="currSelectWrap">
        <span class="currLabel">Currency:</span>
        <select id="iraCurrency" class="currSelect">
            <option value="$" selected>$ (USD / CAD / AUD)</option>
            <option value="£">£ (GBP)</option>
            <option value="€">€ (EUR)</option>
            <option value="₹">₹ (INR)</option>
            <option value="¥">¥ (JPY)</option>
            <option value="₩">₩ (KRW)</option>
            <option value="R$">R$ (BRL)</option>
            <option value="CHF">CHF</option>
        </select>
    </div>

    <div class="iraCalcCard">
        <!-- IRA Mode Selector -->
        <div class="typeSwitchWrap">
            <div class="typeSwitch">
                <button type="button" class="typeBtn active" id="btnTrad" onclick="setIraType('traditional')">Traditional IRA (Tax-Deferred)</button>
                <button type="button" class="typeBtn" id="btnRoth" onclick="setIraType('roth')">Roth IRA (Tax-Free)</button>
            </div>
        </div>

        <div class="iraFormGrid">
            <div class="iraField">
                <label for="iraCurrentAge">Current Age</label>
                <input type="number" id="iraCurrentAge" class="iraInput" value="30" min="15" max="85" step="1">
                <span class="iraHelper">Your age today</span>
            </div>
            <div class="iraField">
                <label for="iraRetireAge">Retirement Age</label>
                <input type="number" id="iraRetireAge" class="iraInput" value="65" min="20" max="95" step="1">
                <span class="iraHelper">Planned retirement age</span>
            </div>
            <div class="iraField">
                <label for="iraStartBal">Current IRA Balance</label>
                <input type="number" id="iraStartBal" class="iraInput" value="15000" min="0" step="500">
                <span class="iraHelper">Existing savings in IRA</span>
            </div>
            <div class="iraField">
                <label for="iraAnnualContrib">Annual Contribution</label>
                <input type="number" id="iraAnnualContrib" class="iraInput" value="7000" min="0" max="8000" step="250">
                <span class="iraHelper">Max $7,000/yr (<50) or $8,000/yr (50+)</span>
            </div>
            <div class="iraField">
                <label for="iraReturn">Expected Annual Return (%)</label>
                <input type="number" id="iraReturn" class="iraInput" value="8.0" min="0" max="25" step="0.1">
                <span class="iraHelper">Historical S&P 500 average ~8% - 10%</span>
            </div>
            <div class="iraField">
                <label for="iraTaxCurrent">Current Income Tax Rate (%)</label>
                <input type="number" id="iraTaxCurrent" class="iraInput" value="24" min="0" max="50" step="1">
                <span class="iraHelper">For upfront tax deduction calculation</span>
            </div>
            <div class="iraField">
                <label for="iraTaxRetire">Retirement Income Tax Rate (%)</label>
                <input type="number" id="iraTaxRetire" class="iraInput" value="20" min="0" max="50" step="1">
                <span class="iraHelper">Estimated tax bracket at withdrawal</span>
            </div>
        </div>

        <!-- Result Hero -->
        <div class="iraHeroCard">
            <div style="font-size: 13px; text-transform: uppercase; color: #93c5fd; font-weight: 700; letter-spacing: 0.05em; margin-bottom: 6px;">
                Total Estimated IRA Balance at Age <span id="iraDispRetireAge">65</span>
            </div>
            <div class="resIraBig" id="iraResBalance">$1,459,200</div>
            <div style="font-size: 14px; color: #e2e8f0;" id="iraTaxNote">
                Pre-tax total (withdrawals subject to income taxes in retirement)
            </div>

            <div class="iraHeroGrid">
                <div class="iraHeroItem">
                    <span>Total Deposits</span>
                    <strong id="iraResDeposits">$260,000</strong>
                </div>
                <div class="iraHeroItem">
                    <span>Investment Growth</span>
                    <strong id="iraResGains">$1,199,200</strong>
                </div>
                <div class="iraHeroItem">
                    <span id="taxMetricLabel">Annual Tax Deduction</span>
                    <strong id="taxMetricVal">$1,680 / yr</strong>
                </div>
                <div class="iraHeroItem">
                    <span>Net After-Tax Balance</span>
                    <strong id="iraResNetAfter" style="color: #6ee7b7;">$1,167,360</strong>
                </div>
            </div>
        </div>

        <!-- Progress Bar Breakdown -->
        <div class="barContainer">
            <div style="display: flex; justify-content: space-between; font-size: 13px; font-weight: 700; color: #334155;">
                <span>Balance Composition</span>
                <span id="iraRatioText">82.2% from investment growth</span>
            </div>
            <div class="barTrack">
                <div id="iraBarContrib" class="barPartContrib" style="width: 17.8%;"></div>
                <div id="iraBarGain" class="barPartGain" style="width: 82.2%;"></div>
            </div>
            <div class="barLegend">
                <div><span class="legendDot" style="background: #3b82f6;"></span>Total Deposits (<span id="iraPctContrib">17.8%</span>)</div>
                <div><span class="legendDot" style="background: #10b981;"></span>Compound Interest (<span id="iraPctGain">82.2%</span>)</div>
            </div>
        </div>

        <!-- Side-by-Side Comparison -->
        <div class="compGrid">
            <div class="compBox trad">
                <h4>
                    <span>Traditional IRA</span>
                    <span style="font-size: 11px; background: #dbeafe; color: #1e40af; padding: 2px 8px; border-radius: 20px;">Deductible Upfront</span>
                </h4>
                <div class="compRow">
                    <span>Annual Tax Savings Today:</span>
                    <strong style="color: #2563eb;" id="tradAnnualTaxSave">$1,680</strong>
                </div>
                <div class="compRow">
                    <span>Gross Retirement Balance:</span>
                    <strong id="tradGrossBal">$1,459,200</strong>
                </div>
                <div class="compRow">
                    <span>Estimated Withdrawal Tax:</span>
                    <strong style="color: #dc2626;" id="tradWithdrawTax">-$291,840</strong>
                </div>
                <div class="compRow">
                    <span>Estimated Spendable Money:</span>
                    <strong style="color: #1e40af; font-size: 16px;" id="tradSpendable">$1,167,360</strong>
                </div>
            </div>

            <div class="compBox roth">
                <h4>
                    <span>Roth IRA</span>
                    <span style="font-size: 11px; background: #dcfce7; color: #166534; padding: 2px 8px; border-radius: 20px;">100% Tax-Free</span>
                </h4>
                <div class="compRow">
                    <span>Annual Tax Savings Today:</span>
                    <strong>$0 (funded after-tax)</strong>
                </div>
                <div class="compRow">
                    <span>Gross Retirement Balance:</span>
                    <strong id="rothGrossBal">$1,459,200</strong>
                </div>
                <div class="compRow">
                    <span>Estimated Withdrawal Tax:</span>
                    <strong style="color: #16a34a;">$0 (Tax-Free)</strong>
                </div>
                <div class="compRow">
                    <span>Estimated Spendable Money:</span>
                    <strong style="color: #15803d; font-size: 16px;" id="rothSpendable">$1,459,200</strong>
                </div>
            </div>
        </div>

        <!-- Annual Growth Schedule -->
        <div class="schedWrap">
            <div class="schedHeader">
                <h3>Year-by-Year IRA Growth Schedule</h3>
                <button type="button" onclick="window.print()" style="background:#f1f5f9; border:1px solid #cbd5e1; padding:6px 12px; border-radius:8px; font-size:12px; font-weight:600; cursor:pointer;">Print / Save PDF</button>
            </div>
            <div class="tableOverflow">
                <table class="schedTable">
                    <thead>
                        <tr>
                            <th style="text-align: left;">Age</th>
                            <th>Year</th>
                            <th>Annual Deposit</th>
                            <th>Total Deposited</th>
                            <th>Interest Earned</th>
                            <th>Ending Balance</th>
                        </tr>
                    </thead>
                    <tbody id="iraSchedBody">
                        <!-- Dynamic schedule rows -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Educational & SEO Content Guide -->
    <div class="iraCalcCard" style="line-height: 1.7; color: #334155;">
        <h2 style="color: #0f172a; font-size: 24px; font-weight: 800; margin-top: 0;">Comprehensive Guide to Individual Retirement Accounts (IRAs)</h2>
        <p>An <strong>Individual Retirement Account (IRA)</strong> is a tax-advantaged account designed to help individuals save for retirement independently or in tandem with workplace plans like a 401(k). Choosing the right IRA—and maximizing your contributions each year—can significantly increase your total wealth in retirement thanks to compound interest and strategic tax advantages.</p>

        <h3 style="color: #0f172a; font-size: 18px; font-weight: 700;">Traditional IRA vs. Roth IRA: Which Is Best for You?</h3>
        <p>The primary decision when opening an IRA is choosing between <strong>pre-tax (Traditional)</strong> and <strong>after-tax (Roth)</strong> contributions:</p>
        <ul>
            <li><strong>Traditional IRA:</strong> Contributions are often tax-deductible in the year you make them, lowering your current adjusted gross income. Investments grow tax-deferred, but every dollar withdrawn during retirement is taxed as ordinary income. <em>Best if you expect to be in a lower tax bracket in retirement than you are today.</em></li>
            <li><strong>Roth IRA:</strong> Contributions are made with money you’ve already paid taxes on. Because of this, your investments grow 100% tax-free, and qualified withdrawals in retirement are completely tax-exempt. <em>Best if you expect your income or tax bracket to be higher in retirement, or if you want lifetime freedom from Required Minimum Distributions (RMDs).</em></li>
        </ul>

        <h3 style="color: #0f172a; font-size: 18px; font-weight: 700;">Annual Contribution Limits & Catch-Up Rules</h3>
        <p>For 2024 and 2025, the IRS establishes the following aggregate contribution caps across all your traditional and Roth IRAs:</p>
        <ul>
            <li><strong>Under Age 50:</strong> Maximum of <strong>$7,000 per year</strong>.</li>
            <li><strong>Age 50 and Older:</strong> Maximum of <strong>$8,000 per year</strong> (including a $1,000 catch-up contribution).</li>
            <li><strong>Spousal IRA:</strong> If your spouse does not earn income or earns less than the contribution limit, a working spouse can fund a Spousal IRA on their behalf, effectively doubling your household's annual retirement deposits.</li>
        </ul>

        <h3 style="color: #0f172a; font-size: 18px; font-weight: 700;">The Power of Tax-Deferred Compounding</h3>
        <p>In a standard taxable brokerage account, you owe taxes every year on dividends, bond interest, and realized capital gains, creating a persistent "tax drag" that slows portfolio growth. In an IRA, earnings remain fully shielded from annual taxation, allowing the entire balance to compound uninterrupted year after year.</p>
    </div>

    <!-- FAQ Section -->
    <div class="iraCalcCard" style="color: #334155;">
        <h2 style="color: #0f172a; font-size: 22px; font-weight: 800; margin-top: 0;">Frequently Asked Questions (FAQ)</h2>
        <div style="margin-bottom: 16px;">
            <h4 style="color: #0f172a; margin-bottom: 4px; font-size: 15px;">Can I contribute to both a 401(k) and an IRA in the same year?</h4>
            <p style="margin-top: 0; font-size: 14px;">Yes! Contributing to an employer 401(k) does not disqualify you from opening and funding an IRA. However, if you or your spouse are covered by a workplace retirement plan, your ability to deduct Traditional IRA contributions phases out above specific income thresholds.</p>
        </div>
        <div style="margin-bottom: 16px;">
            <h4 style="color: #0f172a; margin-bottom: 4px; font-size: 15px;">What are Required Minimum Distributions (RMDs)?</h4>
            <p style="margin-top: 0; font-size: 14px;">Under current IRS rules (SECURE 2.0 Act), owners of Traditional IRAs must begin taking mandatory annual withdrawals called RMDs starting at age 73 (rising to 75 in 2033). Roth IRAs have no RMDs during the lifetime of the original owner.</p>
        </div>
        <div>
            <h4 style="color: #0f172a; margin-bottom: 4px; font-size: 15px;">What happens if I withdraw funds before age 59½?</h4>
            <p style="margin-top: 0; font-size: 14px;">Early withdrawals from Traditional IRAs are generally subject to regular income taxes plus a 10% IRS penalty, unless an exemption applies (such as qualifying higher education expenses or up to $10,000 for a first-time home purchase).</p>
        </div>
    </div>
</div>

<script>
let currentIraType = 'traditional';

function setIraType(type) {
    currentIraType = type;
    document.getElementById('btnTrad').classList.toggle('active', type === 'traditional');
    document.getElementById('btnRoth').classList.toggle('active', type === 'roth');
    document.dispatchEvent(new Event('recalcIra'));
}

document.addEventListener('DOMContentLoaded', function () {
    const currentAgeEl = document.getElementById('iraCurrentAge');
    const retireAgeEl = document.getElementById('iraRetireAge');
    const startBalEl = document.getElementById('iraStartBal');
    const annualContribEl = document.getElementById('iraAnnualContrib');
    const returnEl = document.getElementById('iraReturn');
    const taxCurrentEl = document.getElementById('iraTaxCurrent');
    const taxRetireEl = document.getElementById('iraTaxRetire');
    const currencyEl = document.getElementById('iraCurrency');

    const dispRetireAgeEl = document.getElementById('iraDispRetireAge');
    const resBalanceEl = document.getElementById('iraResBalance');
    const resDepositsEl = document.getElementById('iraResDeposits');
    const resGainsEl = document.getElementById('iraResGains');
    const taxMetricLabelEl = document.getElementById('taxMetricLabel');
    const taxMetricValEl = document.getElementById('taxMetricVal');
    const resNetAfterEl = document.getElementById('iraResNetAfter');
    const taxNoteEl = document.getElementById('iraTaxNote');

    const barContribEl = document.getElementById('iraBarContrib');
    const barGainEl = document.getElementById('iraBarGain');
    const pctContribEl = document.getElementById('iraPctContrib');
    const pctGainEl = document.getElementById('iraPctGain');
    const ratioTextEl = document.getElementById('iraRatioText');

    const tradAnnualTaxSaveEl = document.getElementById('tradAnnualTaxSave');
    const tradGrossBalEl = document.getElementById('tradGrossBal');
    const tradWithdrawTaxEl = document.getElementById('tradWithdrawTax');
    const tradSpendableEl = document.getElementById('tradSpendable');

    const rothGrossBalEl = document.getElementById('rothGrossBal');
    const rothSpendableEl = document.getElementById('rothSpendable');

    const schedBodyEl = document.getElementById('iraSchedBody');

    function fmt(num) {
        const sym = currencyEl.value;
        return sym + Math.round(num).toLocaleString('en-US');
    }

    function calculate() {
        let currentAge = parseInt(currentAgeEl.value) || 30;
        let retireAge = parseInt(retireAgeEl.value) || 65;
        if (retireAge <= currentAge) {
            retireAge = currentAge + 1;
            retireAgeEl.value = retireAge;
        }

        const startBal = parseFloat(startBalEl.value) || 0;
        const annualContrib = parseFloat(annualContribEl.value) || 0;
        const rate = (parseFloat(returnEl.value) || 0) / 100;
        const curTaxRate = (parseFloat(taxCurrentEl.value) || 0) / 100;
        const retTaxRate = (parseFloat(taxRetireEl.value) || 0) / 100;

        const years = retireAge - currentAge;
        dispRetireAgeEl.textContent = retireAge;

        let balance = startBal;
        let totalDeposited = startBal;
        let scheduleRows = '';

        for (let y = 1; y <= years; y++) {
            const ageThisYear = currentAge + y;
            const interest = (balance + annualContrib / 2) * rate;
            balance += annualContrib + interest;
            totalDeposited += annualContrib;

            scheduleRows += `
                <tr>
                    <td style="text-align: left; font-weight: 700;">${ageThisYear}</td>
                    <td>${y}</td>
                    <td>${fmt(annualContrib)}</td>
                    <td>${fmt(totalDeposited)}</td>
                    <td style="color: #2563eb; font-weight: 600;">+${fmt(interest)}</td>
                    <td style="font-weight: 700;">${fmt(balance)}</td>
                </tr>
            `;
        }

        const totalGains = Math.max(0, balance - totalDeposited);
        const annualTaxDeduction = annualContrib * curTaxRate;
        const tradRetTax = balance * retTaxRate;
        const tradNet = balance - tradRetTax;
        const rothNet = balance;

        // Populate Main Results based on current selected mode
        resBalanceEl.textContent = fmt(balance);
        resDepositsEl.textContent = fmt(totalDeposited);
        resGainsEl.textContent = fmt(totalGains);

        if (currentIraType === 'traditional') {
            taxNoteEl.innerHTML = 'Pre-tax balance (withdrawals subject to ordinary income tax in retirement)';
            taxMetricLabelEl.textContent = 'Annual Tax Deduction';
            taxMetricValEl.textContent = fmt(annualTaxDeduction) + ' / yr';
            resNetAfterEl.textContent = fmt(tradNet);
        } else {
            taxNoteEl.innerHTML = '<strong style="color:#34d399;">100% Tax-Free</strong> in retirement (no taxes on earnings or withdrawals)';
            taxMetricLabelEl.textContent = 'Retirement Tax Savings';
            taxMetricValEl.textContent = fmt(tradRetTax);
            resNetAfterEl.textContent = fmt(rothNet);
        }

        // Progress Bar
        const totalVal = Math.max(balance, 1);
        const contribPct = Math.min(100, Math.max(0, (totalDeposited / totalVal) * 100));
        const gainPct = Math.min(100, Math.max(0, (totalGains / totalVal) * 100));

        barContribEl.style.width = contribPct.toFixed(1) + '%';
        barGainEl.style.width = gainPct.toFixed(1) + '%';
        pctContribEl.textContent = contribPct.toFixed(1) + '%';
        pctGainEl.textContent = gainPct.toFixed(1) + '%';
        ratioTextEl.textContent = gainPct.toFixed(1) + '% from compound growth';

        // Side-by-side comparison boxes
        tradAnnualTaxSaveEl.textContent = fmt(annualTaxDeduction);
        tradGrossBalEl.textContent = fmt(balance);
        tradWithdrawTaxEl.textContent = '-' + fmt(tradRetTax);
        tradSpendableEl.textContent = fmt(tradNet);

        rothGrossBalEl.textContent = fmt(balance);
        rothSpendableEl.textContent = fmt(rothNet);

        schedBodyEl.innerHTML = scheduleRows;
    }

    [currentAgeEl, retireAgeEl, startBalEl, annualContribEl, returnEl, taxCurrentEl, taxRetireEl, currencyEl].forEach(el => {
        el.addEventListener('input', calculate);
        el.addEventListener('change', calculate);
    });

    document.addEventListener('recalcIra', calculate);

    calculate();
});
</script>
@endsection