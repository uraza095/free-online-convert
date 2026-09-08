@extends('layouts.app', ['title' => 'Profit Calculator - Total Revenue, Break-Even & Profit Goals', 'platforms' => $platforms])

@section('content')
<style>
    .prfCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .prfCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .prfCalcBadge {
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
    .prfCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .prfCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .prfCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .prfTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .prfTabBtn {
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
    .prfTabBtn.active {
        background: #ecfdf5;
        color: #059669;
    }

    /* Form Grids */
    .prfFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .prfField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .prfField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .prfInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .prfInput:focus {
        outline: none;
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }

    /* Hero Banner */
    .prfHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resPrfBig {
        font-size: 42px;
        font-weight: 900;
        color: #34d399;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .prfStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .prfStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .prfStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .prfStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .prfGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .prfGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="prfCalcWrap">
    <div class="prfCalcHeader">
        <div class="prfCalcBadge"><i class="fas fa-sack-dollar"></i> Business Revenue, Break-Even & Profit Planner</div>
        <h1 class="prfCalcTitle">Profit Calculator</h1>
        <p class="prfCalcSub">Calculate gross profits, return on investment (ROI), break-even sales volume, and determine the units required to achieve target income goals.</p>
    </div>

    <div class="prfCalcCard">
        <!-- Tabs -->
        <div class="prfTabs">
            <button type="button" class="prfTabBtn active" id="tabVolumeBtn"><i class="fas fa-chart-line"></i> Total Profit &amp; ROI</button>
            <button type="button" class="prfTabBtn" id="tabBreakEvenBtn"><i class="fas fa-scale-balanced"></i> Break-Even Analysis</button>
            <button type="button" class="prfTabBtn" id="tabGoalBtn"><i class="fas fa-bullseye"></i> Target Profit Goal Planner</button>
        </div>

        <!-- Mode 1: Volume Profit -->
        <div id="modeVolume">
            <div class="prfFormGrid">
                <div class="prfField">
                    <label for="vCost"><i class="fas fa-box" style="color: #64748b;"></i> Unit Cost ($):</label>
                    <input type="number" id="vCost" class="prfInput" value="35.00" min="0" step="any">
                </div>

                <div class="prfField">
                    <label for="vPrice"><i class="fas fa-tag" style="color: #059669;"></i> Selling Price ($):</label>
                    <input type="number" id="vPrice" class="prfInput" value="75.00" min="0" step="any">
                </div>

                <div class="prfField">
                    <label for="vQty"><i class="fas fa-hashtag" style="color: #2563eb;"></i> Units Sold:</label>
                    <input type="number" id="vQty" class="prfInput" value="250" min="1">
                </div>
            </div>
        </div>

        <!-- Mode 2: Break-Even Analysis -->
        <div id="modeBreakEven" style="display: none;">
            <div class="prfFormGrid">
                <div class="prfField">
                    <label for="beFixed"><i class="fas fa-building" style="color: #ea580c;"></i> Fixed Overhead Costs ($):</label>
                    <input type="number" id="beFixed" class="prfInput" value="5000.00" min="0" step="any">
                </div>

                <div class="prfField">
                    <label for="beVarCost"><i class="fas fa-box" style="color: #64748b;"></i> Variable Cost per Unit ($):</label>
                    <input type="number" id="beVarCost" class="prfInput" value="20.00" min="0" step="any">
                </div>

                <div class="prfField">
                    <label for="bePrice"><i class="fas fa-tag" style="color: #059669;"></i> Selling Price per Unit ($):</label>
                    <input type="number" id="bePrice" class="prfInput" value="45.00" min="0" step="any">
                </div>
            </div>
        </div>

        <!-- Mode 3: Target Profit Goal Planner -->
        <div id="modeGoal" style="display: none;">
            <div class="prfFormGrid">
                <div class="prfField">
                    <label for="gTarget"><i class="fas fa-trophy" style="color: #eab308;"></i> Desired Profit Goal ($):</label>
                    <input type="number" id="gTarget" class="prfInput" value="10000.00" min="0" step="any">
                </div>

                <div class="prfField">
                    <label for="gFixed"><i class="fas fa-building" style="color: #ea580c;"></i> Fixed Costs ($):</label>
                    <input type="number" id="gFixed" class="prfInput" value="3000.00" min="0" step="any">
                </div>

                <div class="prfField">
                    <label for="gMarginPerUnit"><i class="fas fa-dollar-sign" style="color: #059669;"></i> Profit Margin / Unit ($):</label>
                    <input type="number" id="gMarginPerUnit" class="prfInput" value="40.00" min="0.01" step="any">
                </div>
            </div>
        </div>

        <!-- Hero Result Card -->
        <div class="prfHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroResLbl">Total Net Profit</div>
            <div class="resPrfBig" id="resPrfBig">$10,000.00</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Total Revenue: $18,750.00 &bull; Total Cost: $8,750.00 (114.29% ROI)</div>
        </div>

        <!-- Metrics Grid -->
        <div class="prfStatsGrid">
            <div class="prfStatBox">
                <div class="prfStatLbl" id="stVal1Lbl">Total Revenue</div>
                <div class="prfStatVal" id="stVal1" style="color: #059669;">$18,750.00</div>
            </div>
            <div class="prfStatBox">
                <div class="prfStatLbl" id="stVal2Lbl">Total Costs</div>
                <div class="prfStatVal" id="stVal2" style="color: #ea580c;">$8,750.00</div>
            </div>
            <div class="prfStatBox">
                <div class="prfStatLbl" id="stVal3Lbl">Profit Margin %</div>
                <div class="prfStatVal" id="stVal3" style="color: #2563eb;">53.33%</div>
            </div>
            <div class="prfStatBox">
                <div class="prfStatLbl" id="stVal4Lbl">Return on Investment (ROI)</div>
                <div class="prfStatVal" id="stVal4">114.29%</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="prfGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #059669;"></i> Profit & Break-Even Formulas</h4>
            <ul class="prfGuideList">
                <li><strong>Total Profit:</strong> $\text{Profit} = (\text{Price} - \text{Cost}) \times \text{Units Sold}$.</li>
                <li><strong>Break-Even Point:</strong> $\text{Break-Even Units} = \frac{\text{Fixed Overhead}}{\text{Selling Price} - \text{Unit Variable Cost}}$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabVolumeBtn = document.getElementById('tabVolumeBtn');
    const tabBreakEvenBtn = document.getElementById('tabBreakEvenBtn');
    const tabGoalBtn = document.getElementById('tabGoalBtn');

    const modeVolume = document.getElementById('modeVolume');
    const modeBreakEven = document.getElementById('modeBreakEven');
    const modeGoal = document.getElementById('modeGoal');

    const vCost = document.getElementById('vCost');
    const vPrice = document.getElementById('vPrice');
    const vQty = document.getElementById('vQty');

    const beFixed = document.getElementById('beFixed');
    const beVarCost = document.getElementById('beVarCost');
    const bePrice = document.getElementById('bePrice');

    const gTarget = document.getElementById('gTarget');
    const gFixed = document.getElementById('gFixed');
    const gMarginPerUnit = document.getElementById('gMarginPerUnit');

    const heroResLbl = document.getElementById('heroResLbl');
    const resPrfBig = document.getElementById('resPrfBig');
    const resSummary = document.getElementById('resSummary');

    const stVal1Lbl = document.getElementById('stVal1Lbl');
    const stVal1 = document.getElementById('stVal1');
    const stVal2Lbl = document.getElementById('stVal2Lbl');
    const stVal2 = document.getElementById('stVal2');
    const stVal3Lbl = document.getElementById('stVal3Lbl');
    const stVal3 = document.getElementById('stVal3');
    const stVal4Lbl = document.getElementById('stVal4Lbl');
    const stVal4 = document.getElementById('stVal4');

    let activeTab = 'volume';

    function setTab(tab) {
        activeTab = tab;
        [tabVolumeBtn, tabBreakEvenBtn, tabGoalBtn].forEach(b => b.classList.remove('active'));
        [modeVolume, modeBreakEven, modeGoal].forEach(m => m.style.display = 'none');

        if (tab === 'volume') {
            tabVolumeBtn.classList.add('active');
            modeVolume.style.display = 'block';
            heroResLbl.textContent = 'Total Net Profit';
            stVal1Lbl.textContent = 'Total Revenue';
            stVal2Lbl.textContent = 'Total Costs';
            stVal3Lbl.textContent = 'Profit Margin %';
            stVal4Lbl.textContent = 'Return on Investment (ROI)';
            calcVolume();
        } else if (tab === 'breakeven') {
            tabBreakEvenBtn.classList.add('active');
            modeBreakEven.style.display = 'block';
            heroResLbl.textContent = 'Break-Even Sales Volume';
            stVal1Lbl.textContent = 'Break-Even Revenue';
            stVal2Lbl.textContent = 'Contribution / Unit';
            stVal3Lbl.textContent = 'Contribution Margin %';
            stVal4Lbl.textContent = 'Fixed Costs';
            calcBreakEven();
        } else if (tab === 'goal') {
            tabGoalBtn.classList.add('active');
            modeGoal.style.display = 'block';
            heroResLbl.textContent = 'Required Sales Volume to Hit Goal';
            stVal1Lbl.textContent = 'Total Required Revenue';
            stVal2Lbl.textContent = 'Gross Revenue Needed';
            stVal3Lbl.textContent = 'Total Fixed Overhead';
            stVal4Lbl.textContent = 'Target Profit Goal';
            calcGoal();
        }
    }

    tabVolumeBtn.onclick = () => setTab('volume');
    tabBreakEvenBtn.onclick = () => setTab('breakeven');
    tabGoalBtn.onclick = () => setTab('goal');

    function fmt(num) {
        return '$' + num.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
    }

    function calcVolume() {
        const cost = parseFloat(vCost.value) || 0;
        const price = parseFloat(vPrice.value) || 0;
        const qty = Math.max(1, parseInt(vQty.value) || 1);

        const rev = price * qty;
        const totalCost = cost * qty;
        const profit = rev - totalCost;
        const roi = totalCost > 0 ? (profit / totalCost) * 100 : 0;
        const marginPct = rev > 0 ? (profit / rev) * 100 : 0;

        resPrfBig.textContent = fmt(profit);
        resSummary.textContent = `Total Revenue: ${fmt(rev)} \u2022 Total Cost: ${fmt(totalCost)} (${roi.toFixed(2)}% ROI)`;

        stVal1.textContent = fmt(rev);
        stVal2.textContent = fmt(totalCost);
        stVal3.textContent = `${marginPct.toFixed(2)}%`;
        stVal4.textContent = `${roi.toFixed(2)}%`;
    }

    function calcBreakEven() {
        const fixed = parseFloat(beFixed.value) || 0;
        const varCost = parseFloat(beVarCost.value) || 0;
        const price = parseFloat(bePrice.value) || 0;

        const contribMargin = price - varCost;
        const contribRatio = price > 0 ? (contribMargin / price) * 100 : 0;
        const beUnits = contribMargin > 0 ? Math.ceil(fixed / contribMargin) : 0;
        const beRev = beUnits * price;

        resPrfBig.textContent = `${beUnits.toLocaleString()} Units`;
        resSummary.textContent = `Requires ${fmt(beRev)} in sales to fully cover ${fmt(fixed)} fixed overhead`;

        stVal1.textContent = fmt(beRev);
        stVal2.textContent = fmt(contribMargin);
        stVal3.textContent = `${contribRatio.toFixed(2)}%`;
        stVal4.textContent = fmt(fixed);
    }

    function calcGoal() {
        const target = parseFloat(gTarget.value) || 0;
        const fixed = parseFloat(gFixed.value) || 0;
        const unitMargin = parseFloat(gMarginPerUnit.value) || 1;

        const totalNeeded = target + fixed;
        const requiredUnits = unitMargin > 0 ? Math.ceil(totalNeeded / unitMargin) : 0;

        resPrfBig.textContent = `${requiredUnits.toLocaleString()} Units`;
        resSummary.textContent = `Selling ${requiredUnits.toLocaleString()} units produces ${fmt(target)} net profit after ${fmt(fixed)} expenses`;

        stVal1.textContent = `${requiredUnits.toLocaleString()} Units`;
        stVal2.textContent = fmt(totalNeeded);
        stVal3.textContent = fmt(fixed);
        stVal4.textContent = fmt(target);
    }

    [vCost, vPrice, vQty].forEach(el => el.addEventListener('input', calcVolume));
    [beFixed, beVarCost, bePrice].forEach(el => el.addEventListener('input', calcBreakEven));
    [gTarget, gFixed, gMarginPerUnit].forEach(el => el.addEventListener('input', calcGoal));

    calcVolume();
});
</script>
@endsection
