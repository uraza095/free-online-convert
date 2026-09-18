@extends('layouts.app', ['title' => 'Instagram Ad Cost Calculator - Meta Campaign Budget & ROI Planner', 'platforms' => $platforms])

@section('content')
<style>
    .iadcWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .iadcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .iadcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(37,99,235,0.12) 0%, rgba(225,48,108,0.12) 100%);
        color: #2563eb;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .iadcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .iadcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .iadcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .iadcLayout {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 24px;
    }
    @media(max-width: 860px) {
        .iadcLayout { grid-template-columns: 1fr; }
    }

    .iadcGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .iadcGrid { grid-template-columns: 1fr; }
    }
    .iadcGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .iadcGroupFull {
        grid-column: 1 / -1;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .iadcLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .iadcInput, .iadcSelect {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        background: #fff;
        color: #0f172a;
        outline: none;
        transition: all 0.2s;
    }
    .iadcInput:focus, .iadcSelect:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.15);
    }

    /* Target Summary Box */
    .iadcBudgetBox {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #2563eb 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 24px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .iadcBudgetHead {
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        color: #93c5fd;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .iadcBigBudget {
        font-size: 38px;
        font-weight: 900;
        color: #ffffff;
        margin-bottom: 16px;
    }
    .iadcBreakdownList {
        display: flex;
        flex-direction: column;
        gap: 10px;
        border-top: 1px solid rgba(255,255,255,0.2);
        padding-top: 16px;
        margin-bottom: 16px;
    }
    .iadcBreakdownRow {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
    }
    .iadcBreakdownLabel {
        color: #cbd5e1;
    }
    .iadcBreakdownVal {
        font-weight: 800;
        color: #ffffff;
    }
    .iadcRoasTag {
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(4px);
        color: #ffffff;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        text-align: center;
    }

    /* Campaign Performance Projections Grid */
    .iadcMetricsGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-top: 24px;
    }
    @media(max-width: 768px) {
        .iadcMetricsGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .iadcMetricCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
        transition: all 0.15s;
    }
    .iadcMetricCard:hover {
        background: #ffffff;
        border-color: #2563eb;
        box-shadow: 0 4px 12px rgba(37,99,235,0.1);
        transform: translateY(-2px);
    }
    .iadcMetricIcon {
        font-size: 18px;
        color: #2563eb;
        margin-bottom: 4px;
    }
    .iadcMetricTitle {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .iadcMetricVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
    }

    .iadcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .iadcGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .iadcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="iadcWrap">
    <div class="iadcHeader">
        <div class="iadcBadge"><i class="fas fa-chart-line"></i> Meta Ads Budget & ROAS Forecaster</div>
        <h1 class="iadcTitle">Instagram Ad Cost Calculator</h1>
        <p class="iadcSub">Estimate required ad spend, cost per click (CPC), cost per lead (CPL), and return on ad spend (ROAS) across all Instagram campaign objectives.</p>
    </div>

    <div class="iadcCard">
        <div class="iadcLayout">
            <div>
                <div class="iadcGrid">
                    <div class="iadcGroupFull">
                        <label class="iadcLabel">Campaign Objective & Ad Type</label>
                        <select id="iadcObjective" class="iadcSelect">
                            <option value="traffic" selected>Traffic (Link Clicks to Website - CPC ~$0.55)</option>
                            <option value="sales">Sales & Purchases (E-Commerce CPA ~$18.50)</option>
                            <option value="leads">Leads & Form Submissions (CPL ~$8.50)</option>
                            <option value="reach">Brand Awareness & Reach (CPM ~$6.50)</option>
                            <option value="engagement">Post & Reels Engagement (CPE ~$0.08)</option>
                        </select>
                    </div>

                    <div class="iadcGroup">
                        <label class="iadcLabel">Daily Budget ($)</label>
                        <input type="number" id="iadcDailyBudget" class="iadcInput" placeholder="e.g. 30" value="30" min="1" step="5">
                    </div>

                    <div class="iadcGroup">
                        <label class="iadcLabel">Campaign Duration (Days)</label>
                        <input type="number" id="iadcDays" class="iadcInput" placeholder="e.g. 30" value="30" min="1" max="365">
                    </div>

                    <div class="iadcGroup">
                        <label class="iadcLabel">Average Product Sale Price ($)</label>
                        <input type="number" id="iadcPrice" class="iadcInput" placeholder="e.g. 49" value="49" min="1" step="5">
                    </div>

                    <div class="iadcGroup">
                        <label class="iadcLabel">Target Industry Niche</label>
                        <select id="iadcNiche" class="iadcSelect">
                            <option value="1.4">Finance, Legal & SaaS (High Competition)</option>
                            <option value="1.2">Real Estate, B2B & Education</option>
                            <option value="1.0" selected>E-Commerce, Apparel & Beauty (Standard)</option>
                            <option value="0.85">Food, Entertainment & Fitness</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Total Budget Summary Box -->
            <div>
                <div class="iadcBudgetBox">
                    <div>
                        <div class="iadcBudgetHead">Total Campaign Budget</div>
                        <div id="iadcTotalSpend" class="iadcBigBudget">$900</div>

                        <div class="iadcBreakdownList">
                            <div class="iadcBreakdownRow">
                                <span class="iadcBreakdownLabel">Est. Projected Revenue:</span>
                                <span id="iadcProjRevenue" class="iadcBreakdownVal">$2,646</span>
                            </div>
                            <div class="iadcBreakdownRow">
                                <span class="iadcBreakdownLabel">Estimated ROAS:</span>
                                <span id="iadcRoas" class="iadcBreakdownVal">2.94x</span>
                            </div>
                            <div class="iadcBreakdownRow">
                                <span class="iadcBreakdownLabel">Target Unit Cost:</span>
                                <span id="iadcUnitCost" class="iadcBreakdownVal">$0.55 / click</span>
                            </div>
                        </div>
                    </div>

                    <div id="iadcStatusTag" class="iadcRoasTag">📈 Profitable Campaign Projection</div>
                </div>
            </div>
        </div>

        <!-- 4 Projected Results Cards -->
        <div class="iadcMetricsGrid">
            <div class="iadcMetricCard">
                <div class="iadcMetricIcon"><i class="fas fa-bullseye"></i></div>
                <div id="iadcResultLabel" class="iadcMetricTitle">Estimated Clicks</div>
                <div id="iadcValResults" class="iadcMetricVal">1,636 clicks</div>
            </div>

            <div class="iadcMetricCard">
                <div class="iadcMetricIcon"><i class="fas fa-eye"></i></div>
                <div class="iadcMetricTitle">Total Impressions</div>
                <div id="iadcValImpressions" class="iadcMetricVal">138,400</div>
            </div>

            <div class="iadcMetricCard">
                <div class="iadcMetricIcon"><i class="fas fa-dollar-sign"></i></div>
                <div class="iadcMetricTitle">Effective CPM</div>
                <div id="iadcValCpm" class="iadcMetricVal">$6.50</div>
            </div>

            <div class="iadcMetricCard">
                <div class="iadcMetricIcon"><i class="fas fa-shopping-cart"></i></div>
                <div class="iadcMetricTitle">Estimated Sales</div>
                <div id="iadcValSales" class="iadcMetricVal">54 orders</div>
            </div>
        </div>

        <div class="iadcGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #2563eb;"></i> Key Instagram Ad Optimization Metrics</h4>
            <ul class="iadcGuideList">
                <li><strong>ROAS (Return on Ad Spend):</strong> <code>Gross Sales Revenue / Total Ad Spend</code>. A ROAS above 2.5x–3.0x generally signals a healthy, scalable e-commerce campaign.</li>
                <li><strong>Creative Relevance Score:</strong> High-performing Reels ads that hold viewer attention for 5+ seconds lower your effective CPM by up to 40% on the Meta bidding auction.</li>
            </ul>
        </div>
    </div>

        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_80b8a4e7" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(236, 72, 153, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-instagram"></i> Calculate Ad Cost
            </button>
            <button type="button" id="btnResetTool_80b8a4e7" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const objectiveSelect = document.getElementById('iadcObjective');
    const dailyBudgetInput = document.getElementById('iadcDailyBudget');
    const daysInput = document.getElementById('iadcDays');
    const priceInput = document.getElementById('iadcPrice');
    const nicheSelect = document.getElementById('iadcNiche');

    const totalSpendEl = document.getElementById('iadcTotalSpend');
    const projRevenueEl = document.getElementById('iadcProjRevenue');
    const roasEl = document.getElementById('iadcRoas');
    const unitCostEl = document.getElementById('iadcUnitCost');
    const statusTagEl = document.getElementById('iadcStatusTag');

    const resultLabelEl = document.getElementById('iadcResultLabel');
    const valResults = document.getElementById('iadcValResults');
    const valImpressions = document.getElementById('iadcValImpressions');
    const valCpm = document.getElementById('iadcValCpm');
    const valSales = document.getElementById('iadcValSales');

    const objectiveBenchmarks = {
        traffic: { baseCost: 0.55, unitLabel: "click", resultLabel: "Estimated Clicks", cpm: 6.50, cvr: 0.033 },
        sales: { baseCost: 18.50, unitLabel: "purchase", resultLabel: "Estimated Purchases", cpm: 9.50, cvr: 1.0 },
        leads: { baseCost: 8.50, unitLabel: "lead", resultLabel: "Estimated Leads", cpm: 8.00, cvr: 0.12 },
        reach: { baseCost: 0.0065, unitLabel: "impression", resultLabel: "Total Reach", cpm: 6.50, cvr: 0.001 },
        engagement: { baseCost: 0.08, unitLabel: "engagement", resultLabel: "Post Engagements", cpm: 5.00, cvr: 0.015 }
    };

    function calculateAdCost() {
        const daily = Math.max(1, parseFloat(dailyBudgetInput.value) || 10);
        const days = Math.max(1, parseInt(daysInput.value) || 1);
        const productPrice = Math.max(1, parseFloat(priceInput.value) || 30);
        const nicheMultiplier = parseFloat(nicheSelect.value) || 1.0;
        const objKey = objectiveSelect.value;
        const obj = objectiveBenchmarks[objKey];

        const totalSpend = daily * days;
        const adjustedUnitCost = obj.baseCost * nicheMultiplier;
        const adjustedCPM = obj.cpm * nicheMultiplier;

        const totalResults = Math.round(totalSpend / adjustedUnitCost);
        const totalImpressions = Math.round((totalSpend / adjustedCPM) * 1000);

        // Sales estimation based on objective
        let estimatedSales = 0;
        if (objKey === 'sales') {
            estimatedSales = totalResults;
        } else if (objKey === 'traffic') {
            estimatedSales = Math.round(totalResults * obj.cvr);
        } else if (objKey === 'leads') {
            estimatedSales = Math.round(totalResults * obj.cvr);
        } else {
            estimatedSales = Math.round(totalResults * obj.cvr);
        }

        const projRevenue = estimatedSales * productPrice;
        const roas = totalSpend > 0 ? (projRevenue / totalSpend).toFixed(2) : '0.00';

        totalSpendEl.textContent = `$${totalSpend.toLocaleString()}`;
        projRevenueEl.textContent = `$${projRevenue.toLocaleString()}`;
        roasEl.textContent = `${roas}x`;
        unitCostEl.textContent = `$${adjustedUnitCost.toFixed(2)} / ${obj.unitLabel}`;

        resultLabelEl.textContent = obj.resultLabel;
        valResults.textContent = `${totalResults.toLocaleString()} ${obj.unitLabel}s`;
        valImpressions.textContent = totalImpressions.toLocaleString();
        valCpm.textContent = `$${adjustedCPM.toFixed(2)}`;
        valSales.textContent = `${estimatedSales.toLocaleString()} orders`;

        if (roas >= 3.0) {
            statusTagEl.textContent = "🚀 High-ROI Scalable Campaign";
            statusTagEl.style.background = "rgba(34, 197, 94, 0.25)";
        } else if (roas >= 1.5) {
            statusTagEl.textContent = "📈 Profitable Campaign Projection";
            statusTagEl.style.background = "rgba(255, 255, 255, 0.15)";
        } else {
            statusTagEl.textContent = "⚠️ Optimization Required (< 1.5x ROAS)";
            statusTagEl.style.background = "rgba(239, 68, 68, 0.25)";
        }
    }

    objectiveSelect.addEventListener('change', calculateAdCost);
    dailyBudgetInput.addEventListener('input', calculateAdCost);
    daysInput.addEventListener('input', calculateAdCost);
    priceInput.addEventListener('input', calculateAdCost);
    nicheSelect.addEventListener('change', calculateAdCost);

    calculateAdCost();

    const btnSubmit = document.getElementById('btnSubmitTool_80b8a4e7');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculateAdCost();
        });
    }
    const btnReset = document.getElementById('btnResetTool_80b8a4e7');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calculateAdCost();
        });
    }
});
</script>
@endpush
@endsection
