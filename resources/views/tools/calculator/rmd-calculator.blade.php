@extends('layouts.app', ['title' => 'RMD Calculator - Required Minimum Distribution Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .rmdCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .rmdCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .rmdCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.15) 0%, rgba(217, 119, 6, 0.15) 100%);
        color: #d97706;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .rmdCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .rmdCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .rmdCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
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
    .rmdFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .rmdField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .rmdField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .rmdInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .rmdInput:focus {
        outline: none;
        border-color: #d97706;
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.18);
    }
    .rmdHelper {
        font-size: 11px;
        color: #64748b;
        line-height: 1.25;
    }

    /* Hero Banner */
    .rmdHeroCard {
        background: linear-gradient(135deg, #78350f 0%, #1e293b 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resRmdBig {
        font-size: 42px;
        font-weight: 900;
        color: #fbbf24;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }
    .rmdHeroGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        margin-top: 18px;
        padding-top: 18px;
        border-top: 1px solid rgba(255, 255, 255, 0.12);
    }
    .rmdHeroItem span {
        display: block;
        font-size: 12px;
        color: #fde68a;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 4px;
    }
    .rmdHeroItem strong {
        font-size: 20px;
        color: #ffffff;
        font-family: monospace;
    }

    /* Distribution factor display */
    .factorBox {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
        background: #fffbeb;
        border: 1px solid #fef3c7;
        border-radius: 12px;
        margin-bottom: 24px;
    }
    .factorText {
        font-size: 13.5px;
        color: #92400e;
        line-height: 1.4;
    }
    .factorVal {
        font-size: 24px;
        font-weight: 800;
        color: #b45309;
        font-family: monospace;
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
        max-height: 420px;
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
        background: #fffbeb;
    }
</style>

<div class="rmdCalcWrap">
    <div class="rmdCalcHeader">
        <span class="rmdCalcBadge">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            IRS Uniform Lifetime Table Compliant
        </span>
        <h1 class="rmdCalcTitle">RMD Calculator</h1>
        <p class="rmdCalcSub">Calculate your IRS Required Minimum Distribution (RMD) from Traditional IRAs, 401(k)s, and 403(b)s, and project distributions over your retirement lifetime.</p>
    </div>

    <div class="currSelectWrap">
        <span class="currLabel">Currency:</span>
        <select id="rmdCurrency" class="currSelect">
            <option value="$" selected>$ (USD / CAD / AUD)</option>
            <option value="£">£ (GBP)</option>
            <option value="€">€ (EUR)</option>
            <option value="₹">₹ (INR)</option>
            <option value="¥">¥ (JPY)</option>
            <option value="₩">₩ (KRW)</option>
            <option value="CHF">CHF</option>
        </select>
    </div>

    <div class="rmdCalcCard">
        <div class="rmdFormGrid">
            <div class="rmdField">
                <label for="rmdAge">Your Age at Year-End</label>
                <input type="number" id="rmdAge" class="rmdInput" value="73" min="72" max="115" step="1">
                <span class="rmdHelper">Age reached by Dec 31 of tax year</span>
            </div>
            <div class="rmdField">
                <label for="priorBalance">Account Balance (Dec 31 Prior Year)</label>
                <input type="number" id="priorBalance" class="rmdInput" value="500000" min="0" step="5000">
                <span class="rmdHelper">Year-end balance of all eligible accounts</span>
            </div>
            <div class="rmdField">
                <label for="invReturn">Annual Portfolio Growth Rate (%)</label>
                <input type="number" id="invReturn" class="rmdInput" value="5.0" min="0" max="20" step="0.1">
                <span class="rmdHelper">Estimated investment return during distribution</span>
            </div>
            <div class="rmdField">
                <label for="estTaxRate">Estimated Income Tax Rate (%)</label>
                <input type="number" id="estTaxRate" class="rmdInput" value="22" min="0" max="50" step="1">
                <span class="rmdHelper">Federal + State tax rate on distributions</span>
            </div>
        </div>

        <!-- Result Hero -->
        <div class="rmdHeroCard">
            <div style="font-size: 13px; text-transform: uppercase; color: #fde68a; font-weight: 700; letter-spacing: 0.05em; margin-bottom: 6px;">
                Your Required Minimum Distribution (RMD) This Year
            </div>
            <div class="resRmdBig" id="resRmdAnnual">$18,868</div>
            <div style="font-size: 14px; color: #e2e8f0;">
                Equivalent to <strong style="color: #fde68a;" id="resRmdMonthly">$1,572 / month</strong>
            </div>

            <div class="rmdHeroGrid">
                <div class="rmdHeroItem">
                    <span>IRS Life Expectancy Factor</span>
                    <strong id="resFactor">26.5</strong>
                </div>
                <div class="rmdHeroItem">
                    <span>Estimated Income Tax Owed</span>
                    <strong id="resTaxOwed" style="color: #fca5a5;">$4,151</strong>
                </div>
                <div class="rmdHeroItem">
                    <span>Net After-Tax Distribution</span>
                    <strong id="resNetPayout" style="color: #86efac;">$14,717</strong>
                </div>
                <div class="rmdHeroItem">
                    <span>Effective Withdrawal %</span>
                    <strong id="resPctOfBal">3.77%</strong>
                </div>
            </div>
        </div>

        <div class="factorBox">
            <div class="factorText">
                <strong>IRS Uniform Lifetime Formula:</strong><br>
                RMD = Prior Year-End Balance ÷ Life Expectancy Factor (<span id="calcFormulaText">$500,000 ÷ 26.5</span>)
            </div>
            <div class="factorVal" id="factorRatio">3.77%</div>
        </div>

        <!-- Multi-year distribution projection schedule -->
        <div class="schedWrap">
            <div class="schedHeader">
                <h3>Multi-Year Lifetime RMD Projection Schedule</h3>
                <button type="button" onclick="window.print()" style="background:#f1f5f9; border:1px solid #cbd5e1; padding:6px 12px; border-radius:8px; font-size:12px; font-weight:600; cursor:pointer;">Print / Save PDF</button>
            </div>
            <div class="tableOverflow">
                <table class="schedTable">
                    <thead>
                        <tr>
                            <th style="text-align: left;">Age</th>
                            <th>Beginning Balance</th>
                            <th>Life Factor</th>
                            <th>Required Distribution</th>
                            <th>Est. Tax</th>
                            <th>Net Payout</th>
                            <th>Investment Return</th>
                            <th>Ending Balance</th>
                        </tr>
                    </thead>
                    <tbody id="rmdSchedBody">
                        <!-- Dynamic schedule rows -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Educational & SEO Content Guide -->
    <div class="rmdCalcCard" style="line-height: 1.7; color: #334155;">
        <h2 style="color: #0f172a; font-size: 24px; font-weight: 800; margin-top: 0;">What is an RMD (Required Minimum Distribution)?</h2>
        <p>A <strong>Required Minimum Distribution (RMD)</strong> is the minimum amount of money the Internal Revenue Service (IRS) mandates you withdraw annually from your employer-sponsored retirement plans and traditional retirement accounts once you reach a specific age. The IRS imposes RMDs so that money that has grown tax-deferred doesn’t remain shielded from income tax indefinitely.</p>

        <h3 style="color: #0f172a; font-size: 18px; font-weight: 700;">When Do You Have to Start Taking RMDs?</h3>
        <p>Under the <strong>SECURE 2.0 Act</strong>, the mandatory starting age for RMDs has increased:</p>
        <ul>
            <li><strong>Born before July 1, 1949:</strong> RMD age is <strong>70½</strong>.</li>
            <li><strong>Born between July 1, 1949 and 1950:</strong> RMD age is <strong>72</strong>.</li>
            <li><strong>Born between 1951 and 1959:</strong> RMD age is <strong>73</strong> (applies to most retirees currently entering RMD phase).</li>
            <li><strong>Born in 1960 or later:</strong> RMD age increases to <strong>75</strong> beginning in the year 2033.</li>
        </ul>

        <h3 style="color: #0f172a; font-size: 18px; font-weight: 700;">Which Accounts Require RMDs?</h3>
        <p>RMD rules apply to the following retirement vehicle types:</p>
        <ul>
            <li>Traditional IRAs, SEP IRAs, and SIMPLE IRAs</li>
            <li>Traditional 401(k), 403(b), and 457(b) plans</li>
            <li>Profit-sharing and Keogh plans</li>
            <li><em>Note:</em> Beginning in 2024, <strong>Roth 401(k) accounts</strong> are exempt from pre-death RMDs, matching the long-standing rule for <strong>Roth IRAs</strong> (which never require RMDs for the original account owner).</li>
        </ul>

        <h3 style="color: #0f172a; font-size: 18px; font-weight: 700;">Penalty for Failing to Take Your RMD</h3>
        <p>Failure to withdraw the required amount by the deadline carries steep IRS penalties. Prior to the SECURE 2.0 Act, the penalty was an onerous 50% excise tax on the undistributed amount. SECURE 2.0 lowered this excise penalty to <strong>25%</strong>, and if the mistake is corrected in a timely manner (typically within two years), the penalty drops further to <strong>10%</strong>.</p>
    </div>

    <!-- FAQ Section -->
    <div class="rmdCalcCard" style="color: #334155;">
        <h2 style="color: #0f172a; font-size: 22px; font-weight: 800; margin-top: 0;">Frequently Asked Questions (FAQ)</h2>
        <div style="margin-bottom: 16px;">
            <h4 style="color: #0f172a; margin-bottom: 4px; font-size: 15px;">When is the annual RMD deadline?</h4>
            <p style="margin-top: 0; font-size: 14px;">For every year after your initial RMD year, the deadline is <strong>December 31st</strong>. For your very first RMD, you have until <strong>April 1st</strong> of the year following the year you turn the required RMD age. However, delaying your first RMD means taking two distributions in the same tax year, which may push you into a higher income tax bracket.</p>
        </div>
        <div style="margin-bottom: 16px;">
            <h4 style="color: #0f172a; margin-bottom: 4px; font-size: 15px;">What is a Qualified Charitable Distribution (QCD)?</h4>
            <p style="margin-top: 0; font-size: 14px;">If you are age 70½ or older, you can transfer up to $105,000 (indexed for inflation) directly from your Traditional IRA to an eligible 501(c)(3) charity. A QCD counts toward satisfying your RMD for the year without being included in your adjusted gross income (AGI).</p>
        </div>
        <div>
            <h4 style="color: #0f172a; margin-bottom: 4px; font-size: 15px;">Can I withdraw more than the required minimum?</h4>
            <p style="margin-top: 0; font-size: 14px;">Yes. You can withdraw as much as you need at any time. Any amount withdrawn above your calculated RMD will simply be taxed as ordinary income, but excess distributions cannot be carried forward to offset future years' RMDs.</p>
        </div>
    </div>
</div>

<script>
// IRS Uniform Lifetime Table (updated 2022+ life expectancy factors)
const irsUniformTable = {
    72: 27.4, 73: 26.5, 74: 25.5, 75: 24.6, 76: 23.7, 77: 22.9, 78: 22.0, 79: 21.1,
    80: 20.2, 81: 19.4, 82: 18.5, 83: 17.7, 84: 16.8, 85: 16.0, 86: 15.2, 87: 14.4,
    88: 13.7, 89: 12.9, 90: 12.2, 91: 11.5, 92: 10.8, 93: 10.1, 94: 9.5,  95: 8.9,
    96: 8.4,  97: 7.8,  98: 7.3,  99: 6.8,  100: 6.4, 101: 6.0, 102: 5.6, 103: 5.2,
    104: 4.9, 105: 4.6, 106: 4.3, 107: 4.1, 108: 3.9, 109: 3.7, 110: 3.5, 111: 3.4,
    112: 3.3, 113: 3.1, 114: 3.0, 115: 2.9
};

function getFactor(age) {
    if (age < 72) return 27.4 + (72 - age);
    if (age > 115) return 2.9;
    return irsUniformTable[age] || 20.0;
}

document.addEventListener('DOMContentLoaded', function () {
    const ageEl = document.getElementById('rmdAge');
    const priorBalanceEl = document.getElementById('priorBalance');
    const invReturnEl = document.getElementById('invReturn');
    const estTaxRateEl = document.getElementById('estTaxRate');
    const currencyEl = document.getElementById('rmdCurrency');

    const resRmdAnnualEl = document.getElementById('resRmdAnnual');
    const resRmdMonthlyEl = document.getElementById('resRmdMonthly');
    const resFactorEl = document.getElementById('resFactor');
    const resTaxOwedEl = document.getElementById('resTaxOwed');
    const resNetPayoutEl = document.getElementById('resNetPayout');
    const resPctOfBalEl = document.getElementById('resPctOfBal');
    const calcFormulaTextEl = document.getElementById('calcFormulaText');
    const factorRatioEl = document.getElementById('factorRatio');
    const schedBodyEl = document.getElementById('rmdSchedBody');

    function fmt(num) {
        const sym = currencyEl.value;
        return sym + Math.round(num).toLocaleString('en-US');
    }

    function calculate() {
        const startAge = parseInt(ageEl.value) || 73;
        let bal = parseFloat(priorBalanceEl.value) || 0;
        const retRate = (parseFloat(invReturnEl.value) || 0) / 100;
        const taxRate = (parseFloat(estTaxRateEl.value) || 0) / 100;

        const currentFactor = getFactor(startAge);
        const currentRmd = bal / currentFactor;
        const currentTax = currentRmd * taxRate;
        const currentNet = currentRmd - currentTax;
        const pctOfBal = bal > 0 ? (currentRmd / bal) * 100 : 0;

        resRmdAnnualEl.textContent = fmt(currentRmd);
        resRmdMonthlyEl.textContent = fmt(currentRmd / 12) + ' / month';
        resFactorEl.textContent = currentFactor.toFixed(1);
        resTaxOwedEl.textContent = fmt(currentTax);
        resNetPayoutEl.textContent = fmt(currentNet);
        resPctOfBalEl.textContent = pctOfBal.toFixed(2) + '%';
        factorRatioEl.textContent = pctOfBal.toFixed(2) + '%';
        calcFormulaTextEl.textContent = `${fmt(bal)} ÷ ${currentFactor.toFixed(1)}`;

        // Build Multi-year Schedule up to age 100 or 25 years
        let scheduleRows = '';
        let currentBal = bal;
        const maxAge = Math.min(105, startAge + 25);

        for (let a = startAge; a <= maxAge; a++) {
            if (currentBal <= 0) break;
            const factor = getFactor(a);
            const rmd = currentBal / factor;
            const tax = rmd * taxRate;
            const net = rmd - tax;
            const returnEarned = (currentBal - rmd) * retRate;
            const endBal = Math.max(0, (currentBal - rmd) + returnEarned);

            scheduleRows += `
                <tr>
                    <td style="text-align: left; font-weight: 700;">${a}</td>
                    <td>${fmt(currentBal)}</td>
                    <td style="color: #64748b; font-weight: 600;">${factor.toFixed(1)}</td>
                    <td style="color: #b45309; font-weight: 700;">${fmt(rmd)}</td>
                    <td style="color: #dc2626;">${fmt(tax)}</td>
                    <td style="color: #16a34a; font-weight: 600;">${fmt(net)}</td>
                    <td style="color: #2563eb;">+${fmt(returnEarned)}</td>
                    <td style="font-weight: 700;">${fmt(endBal)}</td>
                </tr>
            `;

            currentBal = endBal;
        }

        schedBodyEl.innerHTML = scheduleRows;
    }

    [ageEl, priorBalanceEl, invReturnEl, estTaxRateEl, currencyEl].forEach(el => {
        el.addEventListener('input', calculate);
        el.addEventListener('change', calculate);
    });

    calculate();
});
</script>
@endsection