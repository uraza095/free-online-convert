@extends('layouts.app', ['title' => 'Markup Calculator - Markup vs Margin, Cost & Revenue Pricing', 'platforms' => $platforms])

@section('content')
<style>
    .muCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .muCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .muCalcBadge {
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
    .muCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .muCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .muCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .muTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .muTabBtn {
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
    .muTabBtn.active {
        background: #ecfdf5;
        color: #059669;
    }

    /* Form Grids */
    .muFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .muField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .muField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .muInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .muInput:focus {
        outline: none;
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }

    /* Hero Banner */
    .muHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resMuBig {
        font-size: 42px;
        font-weight: 900;
        color: #34d399;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .muStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .muStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .muStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .muStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .muGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .muGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="muCalcWrap">
    <div class="muCalcHeader">
        <div class="muCalcBadge"><i class="fas fa-chart-line"></i> Retail Pricing, Profit Margin & Cost Analysis</div>
        <h1 class="muCalcTitle">Markup Calculator</h1>
        <p class="muCalcSub">Calculate selling prices from cost and markup percentage, compute gross profit margins, and compare markup vs. margin formulas.</p>
    </div>

    <div class="muCalcCard">
        <!-- Tabs -->
        <div class="muTabs">
            <button type="button" class="muTabBtn active" id="tabCostMarkupBtn"><i class="fas fa-calculator"></i> Cost &amp; Markup % &rarr; Price</button>
            <button type="button" class="muTabBtn" id="tabCostMarginBtn"><i class="fas fa-bullseye"></i> Cost &amp; Desired Margin % &rarr; Price</button>
            <button type="button" class="muTabBtn" id="tabCostPriceBtn"><i class="fas fa-scale-balanced"></i> Cost &amp; Selling Price &rarr; % Breakdown</button>
        </div>

        <!-- Mode 1: Cost + Markup % -->
        <div id="modeCostMarkup">
            <div class="muFormGrid">
                <div class="muField">
                    <label for="cmCost"><i class="fas fa-box" style="color: #64748b;"></i> Unit Cost ($):</label>
                    <input type="number" id="cmCost" class="muInput" value="50.00" min="0" step="any">
                </div>

                <div class="muField">
                    <label for="cmMarkup"><i class="fas fa-percent" style="color: #059669;"></i> Markup Percentage (%):</label>
                    <input type="number" id="cmMarkup" class="muInput" value="60" min="0" step="any">
                </div>

                <div class="muField">
                    <label for="cmQuantity"><i class="fas fa-layer-group" style="color: #2563eb;"></i> Batch Quantity (Optional):</label>
                    <input type="number" id="cmQuantity" class="muInput" value="1" min="1">
                </div>
            </div>
        </div>

        <!-- Mode 2: Cost + Margin % -->
        <div id="modeCostMargin" style="display: none;">
            <div class="muFormGrid">
                <div class="muField">
                    <label for="cmgCost"><i class="fas fa-box" style="color: #64748b;"></i> Unit Cost ($):</label>
                    <input type="number" id="cmgCost" class="muInput" value="50.00" min="0" step="any">
                </div>

                <div class="muField">
                    <label for="cmgMargin"><i class="fas fa-bullseye" style="color: #059669;"></i> Desired Gross Margin (%):</label>
                    <input type="number" id="cmgMargin" class="muInput" value="37.5" min="0" max="99.9" step="any">
                </div>

                <div class="muField">
                    <label for="cmgQuantity"><i class="fas fa-layer-group" style="color: #2563eb;"></i> Batch Quantity (Optional):</label>
                    <input type="number" id="cmgQuantity" class="muInput" value="1" min="1">
                </div>
            </div>
        </div>

        <!-- Mode 3: Cost + Price -->
        <div id="modeCostPrice" style="display: none;">
            <div class="muFormGrid">
                <div class="muField">
                    <label for="cpCost"><i class="fas fa-box" style="color: #64748b;"></i> Unit Cost ($):</label>
                    <input type="number" id="cpCost" class="muInput" value="50.00" min="0" step="any">
                </div>

                <div class="muField">
                    <label for="cpPrice"><i class="fas fa-tag" style="color: #059669;"></i> Selling Price ($):</label>
                    <input type="number" id="cpPrice" class="muInput" value="80.00" min="0" step="any">
                </div>

                <div class="muField">
                    <label for="cpQuantity"><i class="fas fa-layer-group" style="color: #2563eb;"></i> Batch Quantity (Optional):</label>
                    <input type="number" id="cpQuantity" class="muInput" value="1" min="1">
                </div>
            </div>
        </div>

        <!-- Hero Result Card -->
        <div class="muHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroResLbl">Optimal Selling Price</div>
            <div class="resMuBig" id="resPriceBig">$80.00</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Generates $30.00 Profit per unit (37.50% Gross Margin)</div>
        </div>

        <!-- Metrics Grid -->
        <div class="muStatsGrid">
            <div class="muStatBox">
                <div class="muStatLbl">Unit Gross Profit</div>
                <div class="muStatVal" id="stProfit" style="color: #059669;">$30.00</div>
            </div>
            <div class="muStatBox">
                <div class="muStatLbl">Gross Profit Margin</div>
                <div class="muStatVal" id="stMargin" style="color: #2563eb;">37.50%</div>
            </div>
            <div class="muStatBox">
                <div class="muStatLbl">Markup Percentage</div>
                <div class="muStatVal" id="stMarkup" style="color: #ea580c;">60.00%</div>
            </div>
            <div class="muStatBox">
                <div class="muStatLbl">Batch Total Revenue</div>
                <div class="muStatVal" id="stBatchRev">$80.00</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="muGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #059669;"></i> Markup vs. Margin Explained</h4>
            <ul class="muGuideList">
                <li><strong>Markup:</strong> Percentage added to the cost to determine the selling price: $\text{Markup} = \frac{\text{Price} - \text{Cost}}{\text{Cost}} \times 100$.</li>
                <li><strong>Margin:</strong> Percentage of selling price that represents gross profit: $\text{Margin} = \frac{\text{Price} - \text{Cost}}{\text{Price}} \times 100$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabCostMarkupBtn = document.getElementById('tabCostMarkupBtn');
    const tabCostMarginBtn = document.getElementById('tabCostMarginBtn');
    const tabCostPriceBtn = document.getElementById('tabCostPriceBtn');

    const modeCostMarkup = document.getElementById('modeCostMarkup');
    const modeCostMargin = document.getElementById('modeCostMargin');
    const modeCostPrice = document.getElementById('modeCostPrice');

    const cmCost = document.getElementById('cmCost');
    const cmMarkup = document.getElementById('cmMarkup');
    const cmQuantity = document.getElementById('cmQuantity');

    const cmgCost = document.getElementById('cmgCost');
    const cmgMargin = document.getElementById('cmgMargin');
    const cmgQuantity = document.getElementById('cmgQuantity');

    const cpCost = document.getElementById('cpCost');
    const cpPrice = document.getElementById('cpPrice');
    const cpQuantity = document.getElementById('cpQuantity');

    const heroResLbl = document.getElementById('heroResLbl');
    const resPriceBig = document.getElementById('resPriceBig');
    const resSummary = document.getElementById('resSummary');

    const stProfit = document.getElementById('stProfit');
    const stMargin = document.getElementById('stMargin');
    const stMarkup = document.getElementById('stMarkup');
    const stBatchRev = document.getElementById('stBatchRev');

    let activeTab = 'markup';

    function setTab(tab) {
        activeTab = tab;
        [tabCostMarkupBtn, tabCostMarginBtn, tabCostPriceBtn].forEach(b => b.classList.remove('active'));
        [modeCostMarkup, modeCostMargin, modeCostPrice].forEach(m => m.style.display = 'none');

        if (tab === 'markup') { tabCostMarkupBtn.classList.add('active'); modeCostMarkup.style.display = 'block'; calcMarkup(); }
        else if (tab === 'margin') { tabCostMarginBtn.classList.add('active'); modeCostMargin.style.display = 'block'; calcMargin(); }
        else if (tab === 'price') { tabCostPriceBtn.classList.add('active'); modeCostPrice.style.display = 'block'; calcPrice(); }
    }

    tabCostMarkupBtn.onclick = () => setTab('markup');
    tabCostMarginBtn.onclick = () => setTab('margin');
    tabCostPriceBtn.onclick = () => setTab('price');

    function fmt(num) {
        return '$' + num.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
    }

    function calcMarkup() {
        const cost = parseFloat(cmCost.value) || 0;
        const markupPct = parseFloat(cmMarkup.value) || 0;
        const qty = Math.max(1, parseInt(cmQuantity.value) || 1);

        const profit = cost * (markupPct / 100);
        const price = cost + profit;
        const marginPct = price > 0 ? (profit / price) * 100 : 0;
        const batchRev = price * qty;

        resPriceBig.textContent = fmt(price);
        resSummary.textContent = `Generates ${fmt(profit)} Profit per unit (${marginPct.toFixed(2)}% Gross Margin)`;

        stProfit.textContent = fmt(profit);
        stMargin.textContent = `${marginPct.toFixed(2)}%`;
        stMarkup.textContent = `${markupPct.toFixed(2)}%`;
        stBatchRev.textContent = fmt(batchRev);
    }

    function calcMargin() {
        const cost = parseFloat(cmgCost.value) || 0;
        const marginPct = parseFloat(cmgMargin.value) || 0;
        const qty = Math.max(1, parseInt(cmgQuantity.value) || 1);

        const price = marginPct < 100 ? cost / (1 - (marginPct / 100)) : cost;
        const profit = price - cost;
        const markupPct = cost > 0 ? (profit / cost) * 100 : 0;
        const batchRev = price * qty;

        resPriceBig.textContent = fmt(price);
        resSummary.textContent = `Requires ${markupPct.toFixed(2)}% Markup to achieve ${marginPct.toFixed(2)}% Gross Margin`;

        stProfit.textContent = fmt(profit);
        stMargin.textContent = `${marginPct.toFixed(2)}%`;
        stMarkup.textContent = `${markupPct.toFixed(2)}%`;
        stBatchRev.textContent = fmt(batchRev);
    }

    function calcPrice() {
        const cost = parseFloat(cpCost.value) || 0;
        const price = parseFloat(cpPrice.value) || 0;
        const qty = Math.max(1, parseInt(cpQuantity.value) || 1);

        const profit = price - cost;
        const markupPct = cost > 0 ? (profit / cost) * 100 : 0;
        const marginPct = price > 0 ? (profit / price) * 100 : 0;
        const batchRev = price * qty;

        resPriceBig.textContent = `${marginPct.toFixed(2)}% Margin`;
        resSummary.textContent = `Unit Profit: ${fmt(profit)} \u2022 Markup: ${markupPct.toFixed(2)}% on cost`;

        stProfit.textContent = fmt(profit);
        stMargin.textContent = `${marginPct.toFixed(2)}%`;
        stMarkup.textContent = `${markupPct.toFixed(2)}%`;
        stBatchRev.textContent = fmt(batchRev);
    }

    [cmCost, cmMarkup, cmQuantity].forEach(el => el.addEventListener('input', calcMarkup));
    [cmgCost, cmgMargin, cmgQuantity].forEach(el => el.addEventListener('input', calcMargin));
    [cpCost, cpPrice, cpQuantity].forEach(el => el.addEventListener('input', calcPrice));

    calcMarkup();
});
</script>
@endsection
