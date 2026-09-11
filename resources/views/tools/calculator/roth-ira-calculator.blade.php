@extends('layouts.app', ['title' => 'Roth IRA Calculator - Estimate Retirement Growth & Tax Savings', 'platforms' => $platforms])

@section('content')
<style>
    .rothCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .rothCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .rothCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.12) 0%, rgba(5, 150, 105, 0.12) 100%);
        color: #059669;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .rothCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .rothCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .rothCalcCard {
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
    .rothFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .rothField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .rothField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .rothInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .rothInput:focus {
        outline: none;
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }
    .rothHelper {
        font-size: 11px;
        color: #64748b;
        line-height: 1.25;
    }

    /* Hero Banner */
    .rothHeroCard {
        background: linear-gradient(135deg, #064e3b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resRothBig {
        font-size: 42px;
        font-weight: 900;
        color: #34d399;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }
    .rothHeroGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        margin-top: 18px;
        padding-top: 18px;
        border-top: 1px solid rgba(255, 255, 255, 0.12);
    }
    .rothHeroItem span {
        display: block;
        font-size: 12px;
        color: #a7f3d0;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 4px;
    }
    .rothHeroItem strong {
        font-size: 20px;
        color: #ffffff;
        font-family: monospace;
    }

    /* Comparison Cards (Roth vs Traditional) */
    .compareWrap {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 24px;
    }
    @media (max-width: 640px) {
        .compareWrap { grid-template-columns: 1fr; }
    }
    .compareCard {
        padding: 20px;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
    }
    .compareCard.rothSide {
        background: #f0fdf4;
        border-color: #bbf7d0;
    }
    .compareCard.tradSide {
        background: #f8fafc;
        border-color: #e2e8f0;
    }
    .compareCard h4 {
        font-size: 15px;
        font-weight: 800;
        margin: 0 0 12px 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .compareCard.rothSide h4 { color: #166534; }
    .compareCard.tradSide h4 { color: #334155; }
    .compRow {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        padding: 6px 0;
        border-bottom: 1px dashed rgba(0,0,0,0.06);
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
        background: #f0fdf4;
    }
</style>

<div class="rothCalcWrap">
    <div class="rothCalcHeader">
        <span class="rothCalcBadge">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            Retirement & Wealth Planning
        </span>
        <h1 class="rothCalcTitle">Roth IRA Calculator</h1>
        <p class="rothCalcSub">Project how your tax-free Roth IRA retirement nest egg grows over time. Compare your potential tax-free savings with traditional retirement accounts.</p>
    </div>

    <div class="currSelectWrap">
        <span class="currLabel">Currency Symbol:</span>
        <select id="rothCurrency" class="currSelect">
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

    <div class="rothCalcCard">
        <div class="rothFormGrid">
            <div class="rothField">
                <label for="currentAge">Current Age</label>
                <input type="number" id="currentAge" class="rothInput" value="30" min="15" max="85" step="1">
                <span class="rothHelper">Your age today</span>
            </div>
            <div class="rothField">
                <label for="retireAge">Retirement Age</label>
                <input type="number" id="retireAge" class="rothInput" value="65" min="20" max="95" step="1">
                <span class="rothHelper">Age you plan to start withdrawing</span>
            </div>
            <div class="rothField">
                <label for="startBalance">Starting Balance</label>
                <input type="number" id="startBalance" class="rothInput" value="10000" min="0" step="500">
                <span class="rothHelper">Current balance in Roth IRA</span>
            </div>
            <div class="rothField">
                <label for="annualContrib">Annual Contribution</label>
                <input type="number" id="annualContrib" class="rothInput" value="7000" min="0" max="8000" step="250">
                <span class="rothHelper">Max $7,000/yr (<50) or $8,000/yr (50+)</span>
            </div>
            <div class="rothField">
                <label for="annualReturn">Expected Annual Return (%)</label>
                <input type="number" id="annualReturn" class="rothInput" value="8.0" min="0" max="25" step="0.1">
                <span class="rothHelper">Historical S&P 500 average ~8% - 10%</span>
            </div>
            <div class="rothField">
                <label for="taxRateRetire">Expected Tax Rate in Retirement (%)</label>
                <input type="number" id="taxRateRetire" class="rothInput" value="22" min="0" max="50" step="1">
                <span class="rothHelper">Used to estimate tax saved vs Traditional IRA</span>
            </div>
        </div>

        <!-- Result Hero -->
        <div class="rothHeroCard">
            <div style="font-size: 13px; text-transform: uppercase; color: #6ee7b7; font-weight: 700; letter-spacing: 0.05em; margin-bottom: 6px;">
                Estimated Balance at Retirement (Age <span id="dispRetireAge">65</span>)
            </div>
            <div class="resRothBig" id="resTotalBalance">$1,385,820</div>
            <div style="font-size: 14px; color: #e2e8f0;">
                Entirely <strong style="color: #34d399;">100% Tax-Free</strong> in retirement!
            </div>

            <div class="rothHeroGrid">
                <div class="rothHeroItem">
                    <span>Total Contributions</span>
                    <strong id="resTotalContrib">$255,000</strong>
                </div>
                <div class="rothHeroItem">
                    <span>Tax-Free Investment Gains</span>
                    <strong id="resTotalGains">$1,130,820</strong>
                </div>
                <div class="rothHeroItem">
                    <span>Est. Tax Saved vs Traditional</span>
                    <strong id="resTaxSaved" style="color: #6ee7b7;">$304,880</strong>
                </div>
                <div class="rothHeroItem">
                    <span>Years of Growth</span>
                    <strong id="resYearsGrowth">35 Years</strong>
                </div>
            </div>
        </div>

        <!-- Progress Bar Breakdown -->
        <div class="barContainer">
            <div style="display: flex; justify-content: space-between; font-size: 13px; font-weight: 700; color: #334155;">
                <span>Portfolio Breakdown</span>
                <span id="gainRatioText">81.6% from investment growth</span>
            </div>
            <div class="barTrack">
                <div id="barContrib" class="barPartContrib" style="width: 18.4%;"></div>
                <div id="barGain" class="barPartGain" style="width: 81.6%;"></div>
            </div>
            <div class="barLegend">
                <div><span class="legendDot" style="background: #3b82f6;"></span>Your Deposits (<span id="pctContrib">18.4%</span>)</div>
                <div><span class="legendDot" style="background: #10b981;"></span>Compound Growth (<span id="pctGain">81.6%</span>)</div>
            </div>
        </div>

        <!-- Roth vs Traditional Comparison -->
        <div class="compareWrap">
            <div class="compareCard rothSide">
                <h4>
                    <span>Roth IRA (After-Tax)</span>
                    <span style="font-size: 11px; background: #dcfce7; color: #15803d; padding: 2px 8px; border-radius: 20px;">Tax-Free Growth</span>
                </h4>
                <div class="compRow">
                    <span>Contribution Tax Status:</span>
                    <strong>Taxes paid upfront</strong>
                </div>
                <div class="compRow">
                    <span>Portfolio at Retirement:</span>
                    <strong id="rothCompTotal">$1,385,820</strong>
                </div>
                <div class="compRow">
                    <span>Taxes Owed on Withdrawal:</span>
                    <strong style="color: #16a34a;">$0 (Tax-Free)</strong>
                </div>
                <div class="compRow">
                    <span>Net In-Pocket Spendable:</span>
                    <strong style="color: #15803d; font-size: 16px;" id="rothCompNet">$1,385,820</strong>
                </div>
            </div>

            <div class="compareCard tradSide">
                <h4>
                    <span>Traditional IRA (Pre-Tax)</span>
                    <span style="font-size: 11px; background: #e2e8f0; color: #475569; padding: 2px 8px; border-radius: 20px;">Tax-Deferred</span>
                </h4>
                <div class="compRow">
                    <span>Contribution Tax Status:</span>
                    <strong>Pre-tax deduction today</strong>
                </div>
                <div class="compRow">
                    <span>Portfolio at Retirement:</span>
                    <strong id="tradCompTotal">$1,385,820</strong>
                </div>
                <div class="compRow">
                    <span>Est. Taxes at Retirement:</span>
                    <strong style="color: #dc2626;" id="tradCompTax">-$304,880</strong>
                </div>
                <div class="compRow">
                    <span>Net In-Pocket Spendable:</span>
                    <strong style="color: #334155; font-size: 16px;" id="tradCompNet">$1,080,940</strong>
                </div>
            </div>
        </div>

        <!-- Annual Growth Schedule -->
        <div class="schedWrap">
            <div class="schedHeader">
                <h3>Year-by-Year Roth IRA Accumulation Schedule</h3>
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
                    <tbody id="schedBody">
                        <!-- Dynamic schedule rows -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Educational & SEO Content Guide -->
    <div class="rothCalcCard" style="line-height: 1.7; color: #334155;">
        <h2 style="color: #0f172a; font-size: 24px; font-weight: 800; margin-top: 0;">What is a Roth IRA and How Does It Work?</h2>
        <p>A <strong>Roth IRA</strong> (Individual Retirement Account) is one of the most powerful wealth-building tools available for retirement savers. Unlike a traditional IRA or 401(k) where you get an upfront tax deduction on contributions, a Roth IRA is funded with <em>after-tax dollars</em>. In exchange, every dollar of capital gains, dividends, and interest compound completely <strong>tax-free</strong>, and qualified withdrawals during retirement are 100% exempt from federal and state income taxes.</p>

        <h3 style="color: #0f172a; font-size: 18px; font-weight: 700;">2024 - 2025 Roth IRA Contribution Limits</h3>
        <p>The IRS updates annual contribution caps periodically to account for inflation:</p>
        <ul>
            <li><strong>Under Age 50:</strong> The maximum contribution limit is <strong>$7,000 per year</strong>.</li>
            <li><strong>Age 50 and Older:</strong> Catch-up contributions allow an additional $1,000, for a total of <strong>$8,000 per year</strong>.</li>
            <li><strong>Income Limits:</strong> Roth IRAs feature modified adjusted gross income (MAGI) phase-outs. High earners can still take advantage of Roth growth through legal strategies such as the <em>Backdoor Roth IRA</em>.</li>
        </ul>

        <h3 style="color: #0f172a; font-size: 18px; font-weight: 700;">Roth IRA vs. Traditional IRA: Key Differences</h3>
        <div style="overflow-x: auto; margin: 16px 0;">
            <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
                <thead>
                    <tr style="background: #f1f5f9; text-align: left;">
                        <th style="padding: 10px; border: 1px solid #cbd5e1;">Feature</th>
                        <th style="padding: 10px; border: 1px solid #cbd5e1;">Roth IRA</th>
                        <th style="padding: 10px; border: 1px solid #cbd5e1;">Traditional IRA</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="padding: 10px; border: 1px solid #cbd5e1;"><strong>Tax Deduction Today</strong></td>
                        <td style="padding: 10px; border: 1px solid #cbd5e1;">No (contributions made with after-tax money)</td>
                        <td style="padding: 10px; border: 1px solid #cbd5e1;">Yes (tax-deductible depending on income)</td>
                    </tr>
                    <tr>
                        <td style="padding: 10px; border: 1px solid #cbd5e1;"><strong>Tax on Growth & Withdrawals</strong></td>
                        <td style="padding: 10px; border: 1px solid #cbd5e1; color: #16a34a; font-weight: 700;">100% Tax-Free</td>
                        <td style="padding: 10px; border: 1px solid #cbd5e1;">Taxed as ordinary income at withdrawal</td>
                    </tr>
                    <tr>
                        <td style="padding: 10px; border: 1px solid #cbd5e1;"><strong>Required Minimum Distributions (RMDs)</strong></td>
                        <td style="padding: 10px; border: 1px solid #cbd5e1;">None during the original owner's lifetime</td>
                        <td style="padding: 10px; border: 1px solid #cbd5e1;">Required starting at age 73 (or 75)</td>
                    </tr>
                    <tr>
                        <td style="padding: 10px; border: 1px solid #cbd5e1;"><strong>Early Withdrawal of Contributions</strong></td>
                        <td style="padding: 10px; border: 1px solid #cbd5e1;">Anytime penalty-free and tax-free</td>
                        <td style="padding: 10px; border: 1px solid #cbd5e1;">Subject to 10% penalty plus regular income tax</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <h3 style="color: #0f172a; font-size: 18px; font-weight: 700;">Why Starting Early Matters: The Miracle of Compound Interest</h3>
        <p>Because investment earnings are never taxed, compound interest operates unhindered. A 25-year-old investing $500/month at an 8% annual return can amass over <strong>$1.5 million by age 65</strong>, having contributed only $240,000 out of pocket. That means more than $1.25 million is generated strictly through compound interest—and all of it can be withdrawn completely tax-free!</p>
    </div>

    <!-- FAQ Section -->
    <div class="rothCalcCard" style="color: #334155;">
        <h2 style="color: #0f172a; font-size: 22px; font-weight: 800; margin-top: 0;">Frequently Asked Questions (FAQ)</h2>
        <div style="margin-bottom: 16px;">
            <h4 style="color: #0f172a; margin-bottom: 4px; font-size: 15px;">Can I withdraw money from my Roth IRA before age 59½?</h4>
            <p style="margin-top: 0; font-size: 14px;">Yes. You can withdraw your <em>original contributions</em> at any time, for any reason, with <strong>zero taxes and zero penalties</strong>. However, withdrawing investment earnings before age 59½ and before the account has been open for at least 5 years may trigger taxes and a 10% early withdrawal penalty, unless qualifying exceptions apply (e.g., first-time home purchase up to $10,000).</p>
        </div>
        <div style="margin-bottom: 16px;">
            <h4 style="color: #0f172a; margin-bottom: 4px; font-size: 15px;">What rate of return should I assume?</h4>
            <p style="margin-top: 0; font-size: 14px;">The historical long-term annualized return of the S&P 500 index has hovered around 9% to 10% before inflation (or roughly 7% after inflation). For conservative long-term projections, financial advisors typically recommend using 6% to 8%.</p>
        </div>
        <div>
            <h4 style="color: #0f172a; margin-bottom: 4px; font-size: 15px;">Can I have both a 401(k) and a Roth IRA?</h4>
            <p style="margin-top: 0; font-size: 14px;">Yes! Participating in an employer-sponsored 401(k) does not prevent you from contributing to a Roth IRA, provided your income falls within the IRS eligibility limits. Contributing to both allows you to maximize total retirement savings.</p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const currentAgeEl = document.getElementById('currentAge');
    const retireAgeEl = document.getElementById('retireAge');
    const startBalanceEl = document.getElementById('startBalance');
    const annualContribEl = document.getElementById('annualContrib');
    const annualReturnEl = document.getElementById('annualReturn');
    const taxRateRetireEl = document.getElementById('taxRateRetire');
    const currencyEl = document.getElementById('rothCurrency');

    const dispRetireAgeEl = document.getElementById('dispRetireAge');
    const resTotalBalanceEl = document.getElementById('resTotalBalance');
    const resTotalContribEl = document.getElementById('resTotalContrib');
    const resTotalGainsEl = document.getElementById('resTotalGains');
    const resTaxSavedEl = document.getElementById('resTaxSaved');
    const resYearsGrowthEl = document.getElementById('resYearsGrowth');

    const barContribEl = document.getElementById('barContrib');
    const barGainEl = document.getElementById('barGain');
    const pctContribEl = document.getElementById('pctContrib');
    const pctGainEl = document.getElementById('pctGain');
    const gainRatioTextEl = document.getElementById('gainRatioText');

    const rothCompTotalEl = document.getElementById('rothCompTotal');
    const rothCompNetEl = document.getElementById('rothCompNet');
    const tradCompTotalEl = document.getElementById('tradCompTotal');
    const tradCompTaxEl = document.getElementById('tradCompTax');
    const tradCompNetEl = document.getElementById('tradCompNet');

    const schedBodyEl = document.getElementById('schedBody');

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

        const startBalance = parseFloat(startBalanceEl.value) || 0;
        const annualContrib = parseFloat(annualContribEl.value) || 0;
        const rate = (parseFloat(annualReturnEl.value) || 0) / 100;
        const taxRate = (parseFloat(taxRateRetireEl.value) || 0) / 100;

        const years = retireAge - currentAge;
        dispRetireAgeEl.textContent = retireAge;
        resYearsGrowthEl.textContent = years + (years === 1 ? ' Year' : ' Years');

        let balance = startBalance;
        let totalDeposited = startBalance;
        let scheduleRows = '';

        for (let y = 1; y <= years; y++) {
            const ageThisYear = currentAge + y;
            // Compound beginning balance plus annual deposit at year end or half-year convention
            const interest = (balance + annualContrib / 2) * rate;
            balance += annualContrib + interest;
            totalDeposited += annualContrib;

            scheduleRows += `
                <tr>
                    <td style="text-align: left; font-weight: 700;">${ageThisYear}</td>
                    <td>${y}</td>
                    <td>${fmt(annualContrib)}</td>
                    <td>${fmt(totalDeposited)}</td>
                    <td style="color: #059669; font-weight: 600;">+${fmt(interest)}</td>
                    <td style="font-weight: 700;">${fmt(balance)}</td>
                </tr>
            `;
        }

        const totalGains = Math.max(0, balance - totalDeposited);
        const taxSaved = balance * taxRate;

        // Populate summary
        resTotalBalanceEl.textContent = fmt(balance);
        resTotalContribEl.textContent = fmt(totalDeposited);
        resTotalGainsEl.textContent = fmt(totalGains);
        resTaxSavedEl.textContent = fmt(taxSaved);

        // Progress bar
        const totalVal = Math.max(balance, 1);
        const contribPct = Math.min(100, Math.max(0, (totalDeposited / totalVal) * 100));
        const gainPct = Math.min(100, Math.max(0, (totalGains / totalVal) * 100));

        barContribEl.style.width = contribPct.toFixed(1) + '%';
        barGainEl.style.width = gainPct.toFixed(1) + '%';
        pctContribEl.textContent = contribPct.toFixed(1) + '%';
        pctGainEl.textContent = gainPct.toFixed(1) + '%';
        gainRatioTextEl.textContent = gainPct.toFixed(1) + '% from compound growth';

        // Roth vs Trad Comparison
        rothCompTotalEl.textContent = fmt(balance);
        rothCompNetEl.textContent = fmt(balance);

        tradCompTotalEl.textContent = fmt(balance);
        tradCompTaxEl.textContent = '-' + fmt(taxSaved);
        tradCompNetEl.textContent = fmt(balance - taxSaved);

        schedBodyEl.innerHTML = scheduleRows;
    }

    [currentAgeEl, retireAgeEl, startBalanceEl, annualContribEl, annualReturnEl, taxRateRetireEl, currencyEl].forEach(el => {
        el.addEventListener('input', calculate);
        el.addEventListener('change', calculate);
    });

    calculate();
});
</script>
@endsection