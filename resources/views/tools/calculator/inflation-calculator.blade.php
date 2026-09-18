@extends('layouts.app', ['title' => 'Inflation Calculator - Calculate Purchasing Power & Future Money Value', 'platforms' => $platforms])

@section('content')
<style>
    .infCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .infCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .infCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.15) 0%, rgba(99, 102, 241, 0.15) 100%);
        color: #4f46e5;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .infCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .infCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .infCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Form Grid */
    .infFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .infField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .infField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .infInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .infInput:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }

    /* Hero Banner */
    .infHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resInfBig {
        font-size: 42px;
        font-weight: 900;
        color: #818cf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .infStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .infStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .infStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .infStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Table */
    .infTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
        max-height: 380px;
    }
    .infTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .infTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    .infTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .infGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        margin-top: 24px;
    }
    .infGuideBox h3 {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 12px;
    }
    .infGuideBox p {
        font-size: 14.5px;
        color: #475569;
        line-height: 1.6;
        margin-bottom: 12px;
    }
</style>

<div class="infCalcWrap">
    <div class="infCalcHeader">
        <div class="infCalcBadge">
            <i class="fas fa-calculator"></i>
            <span>Financial Calculators</span>
        </div>
        <h1 class="infCalcTitle">Inflation Calculator</h1>
        <p class="infCalcSub">
            Determine how annual inflation rates erode your cash's purchasing power over time and calculate the future capital required to match your current lifestyle.
        </p>
    </div>

    <div class="infCalcCard">
        <div class="infFormGrid">
            <div class="infField">
                <label for="iCurrency"><i class="fas fa-coins"></i> Currency</label>
                <select id="iCurrency" class="infInput">
                    <option value="$" selected>USD ($)</option>
                    <option value="€">EUR (€)</option>
                    <option value="£">GBP (£)</option>
                    <option value="₹">INR (₹)</option>
                    <option value="C$">CAD (C$)</option>
                    <option value="A$">AUD (A$)</option>
                    <option value="¥">JPY (¥)</option>
                </select>
            </div>

            <div class="infField">
                <label for="iAmount"><i class="fas fa-wallet"></i> Starting Amount</label>
                <input type="number" id="iAmount" class="infInput" value="10000" min="1" step="100">
            </div>

            <div class="infField">
                <label for="iRate"><i class="fas fa-arrow-trend-up"></i> Annual Inflation Rate (%)</label>
                <input type="number" id="iRate" class="infInput" value="3.5" min="-10" max="100" step="0.1">
            </div>

            <div class="infField">
                <label for="iYears"><i class="fas fa-hourglass-half"></i> Number of Years</label>
                <input type="number" id="iYears" class="infInput" value="10" min="1" max="100" step="1">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_896e20c9" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(79, 70, 229, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-calculator"></i> Calculate Inflation
            </button>
            <button type="button" id="btnResetTool_896e20c9" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <div class="infHeroCard">
            <div style="font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #94a3b8; margin-bottom: 4px;">
                Future Cost to Match Today's Value
            </div>
            <div id="resFutureCost" class="resInfBig">$14,105.99</div>
            <div id="resSummary" style="font-size: 14px; color: #cbd5e1;">
                Today's $10,000 will require $14,105.99 in 10 years to purchase the exact same basket of goods.
            </div>
        </div>

        <div class="infStatsGrid">
            <div class="infStatBox">
                <div class="infStatLbl">Future Purchasing Power</div>
                <div id="stPurchasingPower" class="infStatVal" style="color: #ea580c;">$7,089.19</div>
            </div>
            <div class="infStatBox">
                <div class="infStatLbl">Purchasing Power Loss</div>
                <div id="stPowerLoss" class="infStatVal" style="color: #dc2626;">-29.11%</div>
            </div>
            <div class="infStatBox">
                <div class="infStatLbl">Cumulative Inflation</div>
                <div id="stCumulativeRate" class="infStatVal" style="color: #4f46e5;">+41.06%</div>
            </div>
            <div class="infStatBox">
                <div class="infStatLbl">Price Difference</div>
                <div id="stPriceDiff" class="infStatVal">+$4,105.99</div>
            </div>
        </div>

        <div style="margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0;">Year-by-Year Inflation Breakdown</h3>
            <span style="font-size: 12.5px; color: #64748b;">Annual cost progression and erosion</span>
        </div>

        <div class="infTableWrap">
            <table class="infTable">
                <thead>
                    <tr>
                        <th>Year</th>
                        <th>Equivalent Future Cost</th>
                        <th>Purchasing Power of Today's Cash</th>
                        <th>Cumulative Inflation</th>
                    </tr>
                </thead>
                <tbody id="infScheduleBody">
                </tbody>
            </table>
        </div>
    </div>

    <div class="infGuideBox">
        <h3>How Inflation Impacts Your Wealth</h3>
        <p>
            Inflation represents the gradual general increase in prices and fall in the purchasing value of currency. Over extended horizons, compounding inflation quietly erodes uninvested cash reserves.
        </p>
        <p style="font-family: monospace; background: #f8fafc; padding: 10px 14px; border-radius: 8px; font-weight: 700;">
            Future Cost = Present Value &times; (1 + r)<sup>n</sup>
        </p>
        <p>
            Similarly, the <em>purchasing power</em> of today's initial deposit diminishes according to:
        </p>
        <p style="font-family: monospace; background: #f8fafc; padding: 10px 14px; border-radius: 8px; font-weight: 700;">
            Future Purchasing Power = Present Value &divide; (1 + r)<sup>n</sup>
        </p>
        <p>
            To protect your wealth and preserve long-term purchasing strength, financial advisors recommend keeping emergency reserves accessible while placing longer-term capital in assets that outpace average inflation, such as equities, index funds, and real estate.
        </p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const iCurrency = document.getElementById('iCurrency');
    const iAmount = document.getElementById('iAmount');
    const iRate = document.getElementById('iRate');
    const iYears = document.getElementById('iYears');

    const resFutureCost = document.getElementById('resFutureCost');
    const resSummary = document.getElementById('resSummary');
    const stPurchasingPower = document.getElementById('stPurchasingPower');
    const stPowerLoss = document.getElementById('stPowerLoss');
    const stCumulativeRate = document.getElementById('stCumulativeRate');
    const stPriceDiff = document.getElementById('stPriceDiff');
    const infScheduleBody = document.getElementById('infScheduleBody');

    function fmt(val) {
        const cur = iCurrency.value || '$';
        return cur + Number(val).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function calculate() {
        const principal = parseFloat(iAmount.value) || 0;
        const ratePct = parseFloat(iRate.value) || 0;
        const years = parseInt(iYears.value, 10) || 0;

        if (principal <= 0 || years <= 0) {
            resFutureCost.textContent = fmt(0);
            resSummary.textContent = 'Please enter valid positive values';
            stPurchasingPower.textContent = fmt(0);
            stPowerLoss.textContent = '0.00%';
            stCumulativeRate.textContent = '0.00%';
            stPriceDiff.textContent = fmt(0);
            infScheduleBody.innerHTML = '';
            return;
        }

        const r = ratePct / 100;
        const futureCost = principal * Math.pow(1 + r, years);
        const futurePower = principal / Math.pow(1 + r, years);
        const cumRate = (Math.pow(1 + r, years) - 1) * 100;
        const powerLossPct = ((principal - futurePower) / principal) * 100;
        const diff = futureCost - principal;

        resFutureCost.textContent = fmt(futureCost);
        resSummary.textContent = `Today's ${fmt(principal)} will require ${fmt(futureCost)} in ${years} year${years > 1 ? 's' : ''} to buy the same goods.`;

        stPurchasingPower.textContent = fmt(futurePower);
        stPowerLoss.textContent = `-${powerLossPct.toFixed(2)}%`;
        stCumulativeRate.textContent = `${cumRate >= 0 ? '+' : ''}${cumRate.toFixed(2)}%`;
        stPriceDiff.textContent = `${diff >= 0 ? '+' : ''}${fmt(diff)}`;

        infScheduleBody.innerHTML = '';
        for (let yr = 1; yr <= years; yr++) {
            const yrCost = principal * Math.pow(1 + r, yr);
            const yrPower = principal / Math.pow(1 + r, yr);
            const yrCum = (Math.pow(1 + r, yr) - 1) * 100;

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong>Year ${yr}</strong></td>
                <td style="font-weight: 700; color: #0f172a;">${fmt(yrCost)}</td>
                <td style="color: #ea580c;">${fmt(yrPower)}</td>
                <td style="color: #4f46e5; font-weight: 600;">${yrCum >= 0 ? '+' : ''}${yrCum.toFixed(2)}%</td>
            `;
            infScheduleBody.appendChild(tr);
        }
    }

    [iCurrency, iAmount, iRate, iYears].forEach(el => el.addEventListener('input', calculate));
    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_896e20c9');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_896e20c9');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calculate();
        });
    }
});
</script>
@endsection