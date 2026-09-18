@extends('layouts.app', ['title' => 'Instagram Affiliate Earnings Calculator - Commission & Conversion Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .iaecWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .iaecHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .iaecBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(16,185,129,0.12) 0%, rgba(225,48,108,0.12) 100%);
        color: #059669;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .iaecTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .iaecSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .iaecCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .iaecLayout {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 24px;
    }
    @media(max-width: 860px) {
        .iaecLayout { grid-template-columns: 1fr; }
    }

    .iaecGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .iaecGrid { grid-template-columns: 1fr; }
    }
    .iaecGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .iaecGroupFull {
        grid-column: 1 / -1;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .iaecLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .iaecInput, .iaecSelect {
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
    .iaecInput:focus, .iaecSelect:focus {
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16,185,129,0.15);
    }

    /* Commission Showcase Box */
    .iaecEarningsBox {
        background: linear-gradient(135deg, #064e3b 0%, #047857 50%, #0f172a 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 24px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .iaecEarningsHead {
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        color: #a7f3d0;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .iaecBigPrice {
        font-size: 38px;
        font-weight: 900;
        color: #ffffff;
        margin-bottom: 16px;
    }
    .iaecBreakdownList {
        display: flex;
        flex-direction: column;
        gap: 10px;
        border-top: 1px solid rgba(255,255,255,0.15);
        padding-top: 16px;
        margin-bottom: 16px;
    }
    .iaecBreakdownRow {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
    }
    .iaecBreakdownLabel {
        color: #cbd5e1;
    }
    .iaecBreakdownVal {
        font-weight: 800;
        color: #ffffff;
    }
    .iaecTierTag {
        background: rgba(255,255,255,0.12);
        color: #a7f3d0;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        text-align: center;
    }

    /* Affiliate Funnel Breakdown Cards */
    .iaecFunnelGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-top: 24px;
    }
    @media(max-width: 768px) {
        .iaecFunnelGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .iaecFunnelCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
        transition: all 0.15s;
    }
    .iaecFunnelCard:hover {
        background: #ffffff;
        border-color: #059669;
        box-shadow: 0 4px 12px rgba(16,185,129,0.1);
        transform: translateY(-2px);
    }
    .iaecFunnelIcon {
        font-size: 18px;
        color: #059669;
        margin-bottom: 4px;
    }
    .iaecFunnelTitle {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .iaecFunnelVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
    }

    .iaecGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .iaecGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .iaecGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="iaecWrap">
    <div class="iaecHeader">
        <div class="iaecBadge"><i class="fas fa-link"></i> Story Links & Bio Funnel Commission Estimator</div>
        <h1 class="iaecTitle">Instagram Affiliate Earnings Calculator</h1>
        <p class="iaecSub">Calculate your monthly and annual commission income from Instagram Story link stickers, link-in-bio traffic, and Reel recommendations based on conversion benchmarks.</p>
    </div>

    <div class="iaecCard">
        <div class="iaecLayout">
            <div>
                <div class="iaecGrid">
                    <div class="iaecGroupFull">
                        <label class="iaecLabel">Affiliate Network / Product Type Preset</label>
                        <select id="iaecPreset" class="iaecSelect">
                            <option value="amazon">Amazon Associates (Standard Physical Products - 3% Commission)</option>
                            <option value="ltk" selected>LTK / RewardStyle (Fashion & Beauty - 12% Commission)</option>
                            <option value="saas">SaaS & Digital Tools / Apps (30% Recurring Commission)</option>
                            <option value="courses">Digital Courses & Info Products (40% Commission)</option>
                            <option value="custom">Custom Parameters</option>
                        </select>
                    </div>

                    <div class="iaecGroup">
                        <label class="iaecLabel">Monthly Story / Link Impressions</label>
                        <input type="number" id="iaecImpressions" class="iaecInput" placeholder="e.g. 50000" value="50000" min="500" step="1000">
                    </div>

                    <div class="iaecGroup">
                        <label class="iaecLabel">Click-Through Rate (CTR %)</label>
                        <input type="number" id="iaecCtr" class="iaecInput" placeholder="e.g. 2.5" value="2.5" min="0.1" max="25" step="0.1">
                    </div>

                    <div class="iaecGroup">
                        <label class="iaecLabel">Sales Conversion Rate (CVR %)</label>
                        <input type="number" id="iaecCvr" class="iaecInput" placeholder="e.g. 3.0" value="3.0" min="0.1" max="25" step="0.1">
                    </div>

                    <div class="iaecGroup">
                        <label class="iaecLabel">Average Order Value ($)</label>
                        <input type="number" id="iaecAov" class="iaecInput" placeholder="e.g. 65" value="65" min="1" step="5">
                    </div>

                    <div class="iaecGroupFull">
                        <label class="iaecLabel">Commission Rate (%)</label>
                        <input type="number" id="iaecCommission" class="iaecInput" placeholder="e.g. 12" value="12" min="1" max="100" step="1">
                    </div>
                </div>
            </div>

            <!-- Revenue Summary Box -->
            <div>
                <div class="iaecEarningsBox">
                    <div>
                        <div class="iaecEarningsHead">Est. Monthly Commissions</div>
                        <div id="iaecTotalMonthly" class="iaecBigPrice">$293 / mo</div>

                        <div class="iaecBreakdownList">
                            <div class="iaecBreakdownRow">
                                <span class="iaecBreakdownLabel">Est. Annual Income:</span>
                                <span id="iaecTotalAnnual" class="iaecBreakdownVal">$3,510 / yr</span>
                            </div>
                            <div class="iaecBreakdownRow">
                                <span class="iaecBreakdownLabel">Gross Merchandise Sales:</span>
                                <span id="iaecGrossSales" class="iaecBreakdownVal">$2,438 / mo</span>
                            </div>
                            <div class="iaecBreakdownRow">
                                <span class="iaecBreakdownLabel">Earnings Per Link Click (EPC):</span>
                                <span id="iaecEpc" class="iaecBreakdownVal">$0.23 / click</span>
                            </div>
                        </div>
                    </div>

                    <div id="iaecStatusTag" class="iaecTierTag">🛍️ High-Converting Creator Funnel</div>
                </div>
            </div>
        </div>

        <!-- 4-Step Funnel Metrics Cards -->
        <div class="iaecFunnelGrid">
            <div class="iaecFunnelCard">
                <div class="iaecFunnelIcon"><i class="fas fa-mouse-pointer"></i></div>
                <div class="iaecFunnelTitle">Outbound Clicks</div>
                <div id="iaecValClicks" class="iaecFunnelVal">1,250</div>
            </div>

            <div class="iaecFunnelCard">
                <div class="iaecFunnelIcon"><i class="fas fa-shopping-bag"></i></div>
                <div class="iaecFunnelTitle">Completed Orders</div>
                <div id="iaecValOrders" class="iaecFunnelVal">38 sales</div>
            </div>

            <div class="iaecFunnelCard">
                <div class="iaecFunnelIcon"><i class="fas fa-coins"></i></div>
                <div class="iaecFunnelTitle">Avg. Commission / Sale</div>
                <div id="iaecValPerSale" class="iaecFunnelVal">$7.80</div>
            </div>

            <div class="iaecFunnelCard">
                <div class="iaecFunnelIcon"><i class="fas fa-bullseye"></i></div>
                <div class="iaecFunnelTitle">Link CTR</div>
                <div id="iaecValCtr" class="iaecFunnelVal">2.5%</div>
            </div>
        </div>

        <div class="iaecGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #059669;"></i> Instagram Affiliate Marketing Best Practices</h4>
            <ul class="iaecGuideList">
                <li><strong>Instagram Story Link Stickers:</strong> Placing native link stickers on high-converting before/after proof slides yields a 2x higher CTR than standard swipe-ups.</li>
                <li><strong>Automated DM ManyChat Funnels:</strong> Prompting users to "Comment 'LINK' to get the outfit" automatically DMs the affiliate link to their inbox, raising CTR by over 300%.</li>
            </ul>
        </div>
    </div>

        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_1ba504e4" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(236, 72, 153, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-instagram"></i> Calculate Affiliate Earnings
            </button>
            <button type="button" id="btnResetTool_1ba504e4" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const presetSelect = document.getElementById('iaecPreset');
    const impressionsInput = document.getElementById('iaecImpressions');
    const ctrInput = document.getElementById('iaecCtr');
    const cvrInput = document.getElementById('iaecCvr');
    const aovInput = document.getElementById('iaecAov');
    const commissionInput = document.getElementById('iaecCommission');

    const totalMonthlyEl = document.getElementById('iaecTotalMonthly');
    const totalAnnualEl = document.getElementById('iaecTotalAnnual');
    const grossSalesEl = document.getElementById('iaecGrossSales');
    const epcEl = document.getElementById('iaecEpc');

    const valClicks = document.getElementById('iaecValClicks');
    const valOrders = document.getElementById('iaecValOrders');
    const valPerSale = document.getElementById('iaecValPerSale');
    const valCtr = document.getElementById('iaecValCtr');

    const presetConfigs = {
        amazon: { aov: 45, comm: 3 },
        ltk: { aov: 65, comm: 12 },
        saas: { aov: 50, comm: 30 },
        courses: { aov: 150, comm: 40 }
    };

    function calculateAffiliate() {
        const impressions = Math.max(100, parseInt(impressionsInput.value) || 10000);
        const ctr = Math.max(0.1, parseFloat(ctrInput.value) || 2.0);
        const cvr = Math.max(0.1, parseFloat(cvrInput.value) || 2.5);
        const aov = Math.max(1, parseFloat(aovInput.value) || 50);
        const commissionPct = Math.max(0.1, parseFloat(commissionInput.value) || 10);

        // 1. Clicks = Impressions * CTR
        const totalClicks = Math.round(impressions * (ctr / 100));

        // 2. Orders = Clicks * CVR
        const totalOrders = Math.round(totalClicks * (cvr / 100));

        // 3. Gross Sales = Orders * AOV
        const grossSales = totalOrders * aov;

        // 4. Net Commission = Gross Sales * Commission%
        const monthlyEarnings = Math.round(grossSales * (commissionPct / 100));
        const annualEarnings = monthlyEarnings * 12;

        const epc = totalClicks > 0 ? (monthlyEarnings / totalClicks).toFixed(2) : '0.00';
        const commPerSale = (aov * (commissionPct / 100)).toFixed(2);

        totalMonthlyEl.textContent = `$${monthlyEarnings.toLocaleString()} / mo`;
        totalAnnualEl.textContent = `$${annualEarnings.toLocaleString()} / yr`;
        grossSalesEl.textContent = `$${grossSales.toLocaleString()} / mo`;
        epcEl.textContent = `$${epc} / click`;

        valClicks.textContent = totalClicks.toLocaleString();
        valOrders.textContent = `${totalOrders.toLocaleString()} sales`;
        valPerSale.textContent = `$${commPerSale}`;
        valCtr.textContent = `${ctr}%`;
    }

    presetSelect.addEventListener('change', function() {
        const p = presetConfigs[this.value];
        if (p) {
            aovInput.value = p.aov;
            commissionInput.value = p.comm;
        }
        calculateAffiliate();
    });

    impressionsInput.addEventListener('input', calculateAffiliate);
    ctrInput.addEventListener('input', calculateAffiliate);
    cvrInput.addEventListener('input', calculateAffiliate);
    aovInput.addEventListener('input', calculateAffiliate);
    commissionInput.addEventListener('input', calculateAffiliate);

    calculateAffiliate();

    const btnSubmit = document.getElementById('btnSubmitTool_1ba504e4');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculateAffiliate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_1ba504e4');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calculateAffiliate();
        });
    }
});
</script>
@endpush
@endsection
