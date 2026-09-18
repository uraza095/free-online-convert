@extends('layouts.app', ['title' => 'Break-Even Calculator - Calculate Break-Even Point & Contribution Margin', 'platforms' => $platforms])

@section('content')
<style>
    .beCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .beCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .beCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.15) 0%, rgba(67, 56, 202, 0.15) 100%);
        color: #4f46e5;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .beCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .beCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .beCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .beTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .beTabBtn {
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
    .beTabBtn.active {
        background: #eef2ff;
        color: #4f46e5;
    }

    /* Form Grids */
    .beFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .beField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .beField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .beInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .beInput:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }

    /* Hero Banner */
    .beHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resBeBig {
        font-size: 42px;
        font-weight: 900;
        color: #818cf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .beStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .beStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .beStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .beStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Schedule Table */
    .beTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
    }
    .beTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .beTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
    }
    .beTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .beGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .beGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="beCalcWrap">
    <div class="beCalcHeader">
        <div class="beCalcBadge"><i class="fas fa-scale-balanced"></i> Break-Even Point (BEP) & Contribution Margin</div>
        <h1 class="beCalcTitle">Break-Even Calculator</h1>
        <p class="beCalcSub">Determine the exact sales volume in units and dollar revenue required to cover all fixed and variable costs with zero profit/loss.</p>
    </div>

    <div class="beCalcCard">
        <!-- Form Inputs -->
        <div class="beFormGrid">
            <div class="beField">
                <label for="beFixed"><i class="fas fa-building" style="color: #ea580c;"></i> Total Fixed Overhead ($):</label>
                <input type="number" id="beFixed" class="beInput" value="6000.00" min="0" step="any">
            </div>

            <div class="beField">
                <label for="bePrice"><i class="fas fa-tag" style="color: #10b981;"></i> Unit Selling Price ($):</label>
                <input type="number" id="bePrice" class="beInput" value="50.00" min="0" step="any">
            </div>

            <div class="beField">
                <label for="beVarCost"><i class="fas fa-box" style="color: #64748b;"></i> Variable Cost / Unit ($):</label>
                <input type="number" id="beVarCost" class="beInput" value="20.00" min="0" step="any">
            </div>

            <div class="beField">
                <label for="beTargetProfit"><i class="fas fa-bullseye" style="color: #4f46e5;"></i> Target Profit (Optional $):</label>
                <input type="number" id="beTargetProfit" class="beInput" value="0.00" min="0" step="any">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_5163db2d" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(79, 70, 229, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-calculator"></i> Calculate Break Even
            </button>
            <button type="button" id="btnResetTool_5163db2d" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="beHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Break-Even Sales Volume</div>
            <div class="resBeBig" id="resBeUnitsBig">200 Units</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Requires $10,000.00 in Sales Revenue to break even</div>
        </div>

        <!-- Metrics Grid -->
        <div class="beStatsGrid">
            <div class="beStatBox">
                <div class="beStatLbl">Break-Even Revenue</div>
                <div class="beStatVal" id="stBeRev" style="color: #4f46e5;">$10,000.00</div>
            </div>
            <div class="beStatBox">
                <div class="beStatLbl">Unit Contribution Margin</div>
                <div class="beStatVal" id="stUnitMargin" style="color: #10b981;">$30.00</div>
            </div>
            <div class="beStatBox">
                <div class="beStatLbl">Contribution Margin Ratio</div>
                <div class="beStatVal" id="stMarginRatio" style="color: #0284c7;">60.00%</div>
            </div>
            <div class="beStatBox">
                <div class="beStatLbl">Variable Cost Ratio</div>
                <div class="beStatVal" id="stVarRatio" style="color: #ea580c;">40.00%</div>
            </div>
        </div>

        <!-- Sensitivity Analysis Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-table" style="color: #4f46e5;"></i> Multi-Volume Profit &amp; Loss Sensitivity Schedule:</div>
        <div class="beTableWrap">
            <table class="beTable">
                <thead>
                    <tr>
                        <th>Sales Capacity</th>
                        <th>Units Sold</th>
                        <th>Total Revenue</th>
                        <th>Total Costs</th>
                        <th>Net Profit / (Loss)</th>
                    </tr>
                </thead>
                <tbody id="beScheduleBody">
                    <!-- Populated dynamically -->
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="beGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #4f46e5;"></i> Break-Even Point Economics</h4>
            <ul class="beGuideList">
                <li><strong>Contribution Margin:</strong> $\text{Unit Contribution} = \text{Selling Price} - \text{Variable Cost}$. Every unit sold contributes this amount toward covering fixed costs.</li>
                <li><strong>Zero-Profit Threshold:</strong> $\text{BEP (Units)} = \frac{\text{Fixed Overhead} + \text{Target Profit}}{\text{Unit Contribution Margin}}$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const beFixed = document.getElementById('beFixed');
    const bePrice = document.getElementById('bePrice');
    const beVarCost = document.getElementById('beVarCost');
    const beTargetProfit = document.getElementById('beTargetProfit');

    const resBeUnitsBig = document.getElementById('resBeUnitsBig');
    const resSummary = document.getElementById('resSummary');

    const stBeRev = document.getElementById('stBeRev');
    const stUnitMargin = document.getElementById('stUnitMargin');
    const stMarginRatio = document.getElementById('stMarginRatio');
    const stVarRatio = document.getElementById('stVarRatio');
    const beScheduleBody = document.getElementById('beScheduleBody');

    function fmt(num) {
        return '$' + num.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
    }

    function calculate() {
        const fixed = parseFloat(beFixed.value) || 0;
        const price = parseFloat(bePrice.value) || 0;
        const varCost = parseFloat(beVarCost.value) || 0;
        const targetProfit = parseFloat(beTargetProfit.value) || 0;

        const unitContrib = price - varCost;
        const contribRatio = price > 0 ? (unitContrib / price) * 100 : 0;
        const varRatio = price > 0 ? (varCost / price) * 100 : 0;

        const totalToCover = fixed + targetProfit;
        const beUnits = unitContrib > 0 ? Math.ceil(totalToCover / unitContrib) : 0;
        const beRevenue = beUnits * price;

        resBeUnitsBig.textContent = `${beUnits.toLocaleString()} Units`;
        resSummary.textContent = `Requires ${fmt(beRevenue)} in Sales Revenue to ${targetProfit > 0 ? 'achieve ' + fmt(targetProfit) + ' profit' : 'break even'}`;

        stBeRev.textContent = fmt(beRevenue);
        stUnitMargin.textContent = fmt(unitContrib);
        stMarginRatio.textContent = `${contribRatio.toFixed(2)}%`;
        stVarRatio.textContent = `${varRatio.toFixed(2)}%`;

        // Generate Sensitivity Schedule
        const baseUnits = unitContrib > 0 ? Math.ceil(fixed / unitContrib) : 100;
        const capacities = [
            { label: '50% BEP', mult: 0.5 },
            { label: '75% BEP', mult: 0.75 },
            { label: '100% (Break-Even)', mult: 1.0 },
            { label: '125% BEP', mult: 1.25 },
            { label: '150% BEP', mult: 1.5 },
            { label: '200% BEP', mult: 2.0 }
        ];

        beScheduleBody.innerHTML = '';
        capacities.forEach(cap => {
            const u = Math.round(baseUnits * cap.mult);
            const rev = u * price;
            const costs = fixed + (u * varCost);
            const pnl = rev - costs;

            const isBe = cap.mult === 1.0;
            const isLoss = pnl < 0;

            const row = document.createElement('tr');
            if (isBe) row.style.background = '#eef2ff';

            row.innerHTML = `
                <td><strong>${cap.label}</strong></td>
                <td>${u.toLocaleString()}</td>
                <td>${fmt(rev)}</td>
                <td>${fmt(costs)}</td>
                <td style="font-weight: 800; color: ${isLoss ? '#ef4444' : (pnl > 0 ? '#10b981' : '#4f46e5')};">
                    ${isLoss ? '(' + fmt(Math.abs(pnl)) + ')' : fmt(pnl)}
                </td>
            `;
            beScheduleBody.appendChild(row);
        });
    }

    [beFixed, bePrice, beVarCost, beTargetProfit].forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_5163db2d');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_5163db2d');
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
