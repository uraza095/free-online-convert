@extends('layouts.app', ['title' => 'Discount Calculator - Calculate Sale Price, Double Discounts & BOGO Deals', 'platforms' => $platforms])

@section('content')
<style>
    .discCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .discCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .discCalcBadge {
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
    .discCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .discCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .discCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .discTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .discTabBtn {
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
    .discTabBtn.active {
        background: #ecfdf5;
        color: #059669;
    }

    /* Form Grids */
    .discFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .discField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .discField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .discInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .discInput:focus {
        outline: none;
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }

    /* Hero Result Card */
    .discHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resPriceBig {
        font-size: 42px;
        font-weight: 900;
        color: #34d399;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .discStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .discStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .discStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .discStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .discGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .discGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="discCalcWrap">
    <div class="discCalcHeader">
        <div class="discCalcBadge"><i class="fas fa-tags"></i> Shopping Sales, Double Discounts & BOGO Suite</div>
        <h1 class="discCalcTitle">Discount Calculator</h1>
        <p class="discCalcSub">Calculate sale prices, stack double coupon discounts, analyze Buy-One-Get-One (BOGO) promotions, and calculate sales tax.</p>
    </div>

    <div class="discCalcCard">
        <!-- Tabs -->
        <div class="discTabs">
            <button type="button" class="discTabBtn active" id="tabStandardBtn"><i class="fas fa-percent"></i> Standard % / $ Off</button>
            <button type="button" class="discTabBtn" id="tabStackedBtn"><i class="fas fa-layer-group"></i> Stacked (Double) Discount</button>
            <button type="button" class="discTabBtn" id="tabBogoBtn"><i class="fas fa-basket-shopping"></i> Buy X, Get Y Deals</button>
        </div>

        <!-- Mode 1: Standard % / $ Off -->
        <div id="modeStandard">
            <div class="discFormGrid">
                <div class="discField">
                    <label for="origPrice"><i class="fas fa-tag" style="color: #059669;"></i> Original Price ($):</label>
                    <input type="number" id="origPrice" class="discInput" value="120.00" min="0" step="any">
                </div>

                <div class="discField">
                    <label for="discPercent"><i class="fas fa-percent" style="color: #ea580c;"></i> Discount (% Off):</label>
                    <input type="number" id="discPercent" class="discInput" value="25" min="0" max="100" step="any">
                </div>

                <div class="discField">
                    <label for="taxRate"><i class="fas fa-receipt" style="color: #64748b;"></i> Sales Tax (% optional):</label>
                    <input type="number" id="taxRate" class="discInput" value="8.25" min="0" step="any">
                </div>
            </div>
        </div>

        <!-- Mode 2: Stacked Double Discount -->
        <div id="modeStacked" style="display: none;">
            <div class="discFormGrid">
                <div class="discField">
                    <label for="stackPrice"><i class="fas fa-tag" style="color: #059669;"></i> Original Price ($):</label>
                    <input type="number" id="stackPrice" class="discInput" value="200.00" min="0" step="any">
                </div>

                <div class="discField">
                    <label for="stackDisc1"><i class="fas fa-percent" style="color: #ea580c;"></i> Primary Discount (%):</label>
                    <input type="number" id="stackDisc1" class="discInput" value="30" min="0" max="100" step="any">
                </div>

                <div class="discField">
                    <label for="stackDisc2"><i class="fas fa-ticket" style="color: #2563eb;"></i> Extra Coupon (% Off):</label>
                    <input type="number" id="stackDisc2" class="discInput" value="15" min="0" max="100" step="any">
                </div>

                <div class="discField">
                    <label for="stackTax"><i class="fas fa-receipt" style="color: #64748b;"></i> Sales Tax (%):</label>
                    <input type="number" id="stackTax" class="discInput" value="7.00" min="0" step="any">
                </div>
            </div>
        </div>

        <!-- Mode 3: BOGO Deal Analyzer -->
        <div id="modeBogo" style="display: none;">
            <div class="discFormGrid">
                <div class="discField">
                    <label for="bogoUnitPrice"><i class="fas fa-tag" style="color: #059669;"></i> Unit Price ($ each):</label>
                    <input type="number" id="bogoUnitPrice" class="discInput" value="40.00" min="0" step="any">
                </div>

                <div class="discField">
                    <label for="bogoBuyQty"><i class="fas fa-hashtag" style="color: #2563eb;"></i> Buy Quantity (Full Price):</label>
                    <input type="number" id="bogoBuyQty" class="discInput" value="1" min="1">
                </div>

                <div class="discField">
                    <label for="bogoGetQty"><i class="fas fa-gift" style="color: #ec4899;"></i> Get Quantity:</label>
                    <input type="number" id="bogoGetQty" class="discInput" value="1" min="1">
                </div>

                <div class="discField">
                    <label for="bogoGetDisc"><i class="fas fa-percent" style="color: #ea580c;"></i> at % Off:</label>
                    <input type="number" id="bogoGetDisc" class="discInput" value="50" min="0" max="100">
                </div>
            </div>
        </div>

        <!-- Result Banner -->
        <div class="discHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroResLbl">Final Discounted Total</div>
            <div class="resPriceBig" id="resPriceBig">$97.43</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">You save $30.00 (25.00% total savings)</div>
        </div>

        <!-- Metrics Grid -->
        <div class="discStatsGrid">
            <div class="discStatBox">
                <div class="discStatLbl">Total Money Saved</div>
                <div class="discStatVal" id="stMoneySaved" style="color: #059669;">$30.00</div>
            </div>
            <div class="discStatBox">
                <div class="discStatLbl">Effective % Off</div>
                <div class="discStatVal" id="stEffectivePct">25.00%</div>
            </div>
            <div class="discStatBox">
                <div class="discStatLbl">Subtotal (Pre-Tax)</div>
                <div class="discStatVal" id="stPreTax">$90.00</div>
            </div>
            <div class="discStatBox">
                <div class="discStatLbl">Sales Tax Amount</div>
                <div class="discStatVal" id="stTaxAmount" style="color: #64748b;">$7.43</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="discGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #059669;"></i> Understanding Discount Calculations</h4>
            <ul class="discGuideList">
                <li><strong>Stacked Discounts:</strong> When stores offer $30\%$ off plus an extra $15\%$ coupon, the second discount applies to the already discounted price, resulting in an effective $40.50\%$ total discount (not $45\%$).</li>
                <li><strong>BOGO Deals:</strong> "Buy 1 Get 1 50% off" produces an effective $25\%$ discount per item across the 2 units purchased.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabStandardBtn = document.getElementById('tabStandardBtn');
    const tabStackedBtn = document.getElementById('tabStackedBtn');
    const tabBogoBtn = document.getElementById('tabBogoBtn');

    const modeStandard = document.getElementById('modeStandard');
    const modeStacked = document.getElementById('modeStacked');
    const modeBogo = document.getElementById('modeBogo');

    const origPrice = document.getElementById('origPrice');
    const discPercent = document.getElementById('discPercent');
    const taxRate = document.getElementById('taxRate');

    const stackPrice = document.getElementById('stackPrice');
    const stackDisc1 = document.getElementById('stackDisc1');
    const stackDisc2 = document.getElementById('stackDisc2');
    const stackTax = document.getElementById('stackTax');

    const bogoUnitPrice = document.getElementById('bogoUnitPrice');
    const bogoBuyQty = document.getElementById('bogoBuyQty');
    const bogoGetQty = document.getElementById('bogoGetQty');
    const bogoGetDisc = document.getElementById('bogoGetDisc');

    const heroResLbl = document.getElementById('heroResLbl');
    const resPriceBig = document.getElementById('resPriceBig');
    const resSummary = document.getElementById('resSummary');

    const stMoneySaved = document.getElementById('stMoneySaved');
    const stEffectivePct = document.getElementById('stEffectivePct');
    const stPreTax = document.getElementById('stPreTax');
    const stTaxAmount = document.getElementById('stTaxAmount');

    let activeTab = 'standard';

    function setTab(tab) {
        activeTab = tab;
        [tabStandardBtn, tabStackedBtn, tabBogoBtn].forEach(b => b.classList.remove('active'));
        [modeStandard, modeStacked, modeBogo].forEach(m => m.style.display = 'none');

        if (tab === 'standard') { tabStandardBtn.classList.add('active'); modeStandard.style.display = 'block'; calcStandard(); }
        else if (tab === 'stacked') { tabStackedBtn.classList.add('active'); modeStacked.style.display = 'block'; calcStacked(); }
        else if (tab === 'bogo') { tabBogoBtn.classList.add('active'); modeBogo.style.display = 'block'; calcBogo(); }
    }

    tabStandardBtn.onclick = () => setTab('standard');
    tabStackedBtn.onclick = () => setTab('stacked');
    tabBogoBtn.onclick = () => setTab('bogo');

    function fmt(num) {
        return '$' + num.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
    }

    function calcStandard() {
        const p = parseFloat(origPrice.value) || 0;
        const d = parseFloat(discPercent.value) || 0;
        const t = parseFloat(taxRate.value) || 0;

        const savings = p * (d / 100);
        const subtotal = Math.max(0, p - savings);
        const tax = subtotal * (t / 100);
        const finalTotal = subtotal + tax;

        resPriceBig.textContent = fmt(finalTotal);
        resSummary.textContent = `You save ${fmt(savings)} (${d.toFixed(2)}% total savings)`;

        stMoneySaved.textContent = fmt(savings);
        stEffectivePct.textContent = `${d.toFixed(2)}%`;
        stPreTax.textContent = fmt(subtotal);
        stTaxAmount.textContent = fmt(tax);
    }

    function calcStacked() {
        const p = parseFloat(stackPrice.value) || 0;
        const d1 = parseFloat(stackDisc1.value) || 0;
        const d2 = parseFloat(stackDisc2.value) || 0;
        const t = parseFloat(stackTax.value) || 0;

        const priceAfterD1 = p * (1 - (d1 / 100));
        const priceAfterD2 = priceAfterD1 * (1 - (d2 / 100));
        const savings = p - priceAfterD2;
        const effectivePct = p > 0 ? (savings / p) * 100 : 0;

        const tax = priceAfterD2 * (t / 100);
        const finalTotal = priceAfterD2 + tax;

        resPriceBig.textContent = fmt(finalTotal);
        resSummary.textContent = `You save ${fmt(savings)} (${effectivePct.toFixed(2)}% effective total discount)`;

        stMoneySaved.textContent = fmt(savings);
        stEffectivePct.textContent = `${effectivePct.toFixed(2)}%`;
        stPreTax.textContent = fmt(priceAfterD2);
        stTaxAmount.textContent = fmt(tax);
    }

    function calcBogo() {
        const unit = parseFloat(bogoUnitPrice.value) || 0;
        const buyQ = parseInt(bogoBuyQty.value) || 1;
        const getQ = parseInt(bogoGetQty.value) || 1;
        const getDisc = parseFloat(bogoGetDisc.value) || 0;

        const totalItems = buyQ + getQ;
        const regularTotal = totalItems * unit;

        const buyCost = buyQ * unit;
        const getCost = getQ * unit * (1 - (getDisc / 100));
        const finalPreTax = buyCost + getCost;
        const savings = regularTotal - finalPreTax;
        const effectivePct = regularTotal > 0 ? (savings / regularTotal) * 100 : 0;
        const pricePerItem = totalItems > 0 ? finalPreTax / totalItems : 0;

        resPriceBig.textContent = fmt(finalPreTax);
        resSummary.textContent = `Effective unit price: ${fmt(pricePerItem)} each across ${totalItems} items`;

        stMoneySaved.textContent = fmt(savings);
        stEffectivePct.textContent = `${effectivePct.toFixed(2)}%`;
        stPreTax.textContent = `${fmt(pricePerItem)} / item`;
        stTaxAmount.textContent = `${totalItems} items total`;
    }

    [origPrice, discPercent, taxRate].forEach(el => el.addEventListener('input', calcStandard));
    [stackPrice, stackDisc1, stackDisc2, stackTax].forEach(el => el.addEventListener('input', calcStacked));
    [bogoUnitPrice, bogoBuyQty, bogoGetQty, bogoGetDisc].forEach(el => el.addEventListener('input', calcBogo));

    calcStandard();
});
</script>
@endsection
