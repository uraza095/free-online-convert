@extends('layouts.app', ['title' => 'Margin Calculator - Gross & Net Profit Margin Analysis', 'platforms' => $platforms])

@section('content')
<style>
    .marCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .marCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .marCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(2, 132, 199, 0.15) 0%, rgba(3, 105, 161, 0.15) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .marCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .marCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .marCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .marTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .marTabBtn {
        background: none;
        border: none;
        font-size: 13.5px;
        font-weight: 800;
        color: #64748b;
        padding: 8px 16px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.15s;
    }
    .marTabBtn.active {
        background: #f0f9ff;
        color: #0284c7;
    }

    /* Form Grids */
    .marFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .marField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .marField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .marInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .marInput:focus {
        outline: none;
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    /* Hero Banner */
    .marHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resMarBig {
        font-size: 42px;
        font-weight: 900;
        color: #38bdf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .marStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .marStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .marStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .marStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .marGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .marGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="marCalcWrap">
    <div class="marCalcHeader">
        <div class="marCalcBadge"><i class="fas fa-percent"></i> Profit Margins, COGS & Business Profitability</div>
        <h1 class="marCalcTitle">Margin Calculator</h1>
        <p class="marCalcSub">Calculate gross profit margins from revenue and cost of goods sold (COGS), compute net profit margins factoring in operating expenses, and inspect markup percentages.</p>
    </div>

    <div class="marCalcCard">
        <!-- Tabs -->
        <div class="marTabs">
            <button type="button" class="marTabBtn active" id="tabGrossBtn"><i class="fas fa-chart-pie"></i> Gross Profit Margin</button>
            <button type="button" class="marTabBtn" id="tabNetBtn"><i class="fas fa-wallet"></i> Net Profit Margin (With OpEx &amp; Tax)</button>
        </div>

        <!-- Mode 1: Gross Profit Margin -->
        <div id="modeGross">
            <div class="marFormGrid">
                <div class="marField">
                    <label for="gmCost"><i class="fas fa-boxes-stacked" style="color: #64748b;"></i> Cost of Goods Sold (COGS $):</label>
                    <input type="number" id="gmCost" class="marInput" value="65.00" min="0" step="any">
                </div>

                <div class="marField">
                    <label for="gmRevenue"><i class="fas fa-dollar-sign" style="color: #0284c7;"></i> Selling Price / Revenue ($):</label>
                    <input type="number" id="gmRevenue" class="marInput" value="100.00" min="0" step="any">
                </div>
            </div>
        </div>

        <!-- Mode 2: Net Profit Margin -->
        <div id="modeNet" style="display: none;">
            <div class="marFormGrid">
                <div class="marField">
                    <label for="nmRevenue"><i class="fas fa-dollar-sign" style="color: #0284c7;"></i> Total Gross Revenue ($):</label>
                    <input type="number" id="nmRevenue" class="marInput" value="10000.00" min="0" step="any">
                </div>

                <div class="marField">
                    <label for="nmCogs"><i class="fas fa-boxes-stacked" style="color: #64748b;"></i> Total COGS ($):</label>
                    <input type="number" id="nmCogs" class="marInput" value="4000.00" min="0" step="any">
                </div>

                <div class="marField">
                    <label for="nmOpex"><i class="fas fa-building" style="color: #ea580c;"></i> Operating Expenses (OpEx $):</label>
                    <input type="number" id="nmOpex" class="marInput" value="2500.00" min="0" step="any">
                </div>

                <div class="marField">
                    <label for="nmTaxes"><i class="fas fa-receipt" style="color: #ec4899;"></i> Taxes &amp; Interest ($):</label>
                    <input type="number" id="nmTaxes" class="marInput" value="1000.00" min="0" step="any">
                </div>
            </div>
        </div>

        <!-- Hero Result Card -->
        <div class="marHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroResLbl">Gross Profit Margin</div>
            <div class="resMarBig" id="resMarginBig">35.00%</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Generates $35.00 Gross Profit per unit (53.85% Markup on Cost)</div>
        </div>

        <!-- Metrics Grid -->
        <div class="marStatsGrid">
            <div class="marStatBox">
                <div class="marStatLbl" id="stProfitLbl">Gross Profit</div>
                <div class="marStatVal" id="stProfitVal" style="color: #0284c7;">$35.00</div>
            </div>
            <div class="marStatBox">
                <div class="marStatLbl" id="stMarkupLbl">Markup on Cost</div>
                <div class="marStatVal" id="stMarkupVal" style="color: #10b981;">53.85%</div>
            </div>
            <div class="marStatBox">
                <div class="marStatLbl">Cost / Expense Ratio</div>
                <div class="marStatVal" id="stCostRatio" style="color: #ea580c;">65.00%</div>
            </div>
            <div class="marStatBox">
                <div class="marStatLbl">Profit Multiplier</div>
                <div class="marStatVal" id="stMultiplier">1.5385&times;</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="marGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #0284c7;"></i> Financial Margin Definitions</h4>
            <ul class="marGuideList">
                <li><strong>Gross Margin:</strong> $\frac{\text{Revenue} - \text{COGS}}{\text{Revenue}} \times 100\%$. Measures production profitability before overhead.</li>
                <li><strong>Net Margin:</strong> $\frac{\text{Net Income}}{\text{Revenue}} \times 100\%$. The bottom-line percentage of every dollar that turns into actual business take-home profit.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabGrossBtn = document.getElementById('tabGrossBtn');
    const tabNetBtn = document.getElementById('tabNetBtn');
    const modeGross = document.getElementById('modeGross');
    const modeNet = document.getElementById('modeNet');

    const gmCost = document.getElementById('gmCost');
    const gmRevenue = document.getElementById('gmRevenue');

    const nmRevenue = document.getElementById('nmRevenue');
    const nmCogs = document.getElementById('nmCogs');
    const nmOpex = document.getElementById('nmOpex');
    const nmTaxes = document.getElementById('nmTaxes');

    const heroResLbl = document.getElementById('heroResLbl');
    const resMarginBig = document.getElementById('resMarginBig');
    const resSummary = document.getElementById('resSummary');

    const stProfitLbl = document.getElementById('stProfitLbl');
    const stProfitVal = document.getElementById('stProfitVal');
    const stMarkupLbl = document.getElementById('stMarkupLbl');
    const stMarkupVal = document.getElementById('stMarkupVal');
    const stCostRatio = document.getElementById('stCostRatio');
    const stMultiplier = document.getElementById('stMultiplier');

    let activeTab = 'gross';

    function setTab(tab) {
        activeTab = tab;
        if (tab === 'gross') {
            tabGrossBtn.classList.add('active');
            tabNetBtn.classList.remove('active');
            modeGross.style.display = 'block';
            modeNet.style.display = 'none';
            heroResLbl.textContent = 'Gross Profit Margin';
            stProfitLbl.textContent = 'Gross Profit';
            stMarkupLbl.textContent = 'Markup on Cost';
            calcGross();
        } else {
            tabNetBtn.classList.add('active');
            tabGrossBtn.classList.remove('active');
            modeNet.style.display = 'block';
            modeGross.style.display = 'none';
            heroResLbl.textContent = 'Net Profit Margin';
            stProfitLbl.textContent = 'Net Income (Profit)';
            stMarkupLbl.textContent = 'Operating Margin';
            calcNet();
        }
    }

    tabGrossBtn.onclick = () => setTab('gross');
    tabNetBtn.onclick = () => setTab('net');

    function fmt(num) {
        return '$' + num.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
    }

    function calcGross() {
        const cost = parseFloat(gmCost.value) || 0;
        const rev = parseFloat(gmRevenue.value) || 0;

        const profit = rev - cost;
        const marginPct = rev > 0 ? (profit / rev) * 100 : 0;
        const markupPct = cost > 0 ? (profit / cost) * 100 : 0;
        const costRatio = rev > 0 ? (cost / rev) * 100 : 0;
        const mult = cost > 0 ? (rev / cost) : 1;

        resMarginBig.textContent = `${marginPct.toFixed(2)}%`;
        resSummary.textContent = `Generates ${fmt(profit)} Gross Profit per unit (${markupPct.toFixed(2)}% Markup on Cost)`;

        stProfitVal.textContent = fmt(profit);
        stMarkupVal.textContent = `${markupPct.toFixed(2)}%`;
        stCostRatio.textContent = `${costRatio.toFixed(2)}%`;
        stMultiplier.textContent = `${mult.toFixed(4)}\u00d7`;
    }

    function calcNet() {
        const rev = parseFloat(nmRevenue.value) || 0;
        const cogs = parseFloat(nmCogs.value) || 0;
        const opex = parseFloat(nmOpex.value) || 0;
        const taxes = parseFloat(nmTaxes.value) || 0;

        const opProfit = rev - cogs - opex;
        const opMarginPct = rev > 0 ? (opProfit / rev) * 100 : 0;

        const netIncome = opProfit - taxes;
        const netMarginPct = rev > 0 ? (netIncome / rev) * 100 : 0;
        const totalExpenses = cogs + opex + taxes;
        const expRatio = rev > 0 ? (totalExpenses / rev) * 100 : 0;

        resMarginBig.textContent = `${netMarginPct.toFixed(2)}%`;
        resSummary.textContent = `Net Income: ${fmt(netIncome)} from ${fmt(rev)} Gross Revenue`;

        stProfitVal.textContent = fmt(netIncome);
        stMarkupVal.textContent = `${opMarginPct.toFixed(2)}%`;
        stCostRatio.textContent = `${expRatio.toFixed(2)}%`;
        stMultiplier.textContent = `${totalExpenses > 0 ? (rev / totalExpenses).toFixed(4) : '1.0000'}\u00d7`;
    }

    [gmCost, gmRevenue].forEach(el => el.addEventListener('input', calcGross));
    [nmRevenue, nmCogs, nmOpex, nmTaxes].forEach(el => el.addEventListener('input', calcNet));

    calcGross();
});
</script>
@endsection
