@extends('layouts.app', ['title' => 'TikTok CPM Calculator - Calculate Ad CPM, Total Cost & Impressions', 'platforms' => $platforms])

@section('content')
<style>
    .cpmWrap {
        max-width: 920px;
        margin: 0 auto;
        font-family: inherit;
    }
    .cpmHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .cpmBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(14,165,233,0.12) 0%, rgba(255,0,80,0.12) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .cpmTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .cpmSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .cpmCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Mode Tabs */
    .cpmTabs {
        display: flex;
        gap: 8px;
        background: #f1f5f9;
        padding: 4px;
        border-radius: 12px;
        margin-bottom: 24px;
    }
    .cpmTab {
        flex: 1;
        text-align: center;
        padding: 10px 12px;
        font-size: 13px;
        font-weight: 700;
        color: #64748b;
        background: transparent;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .cpmTab.active {
        background: #ffffff;
        color: #0284c7;
        box-shadow: 0 2px 6px rgba(0,0,0,0.06);
    }

    .cpmGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 700px) {
        .cpmGrid { grid-template-columns: 1fr; }
    }
    .cpmGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .cpmLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        display: flex;
        justify-content: space-between;
    }
    .cpmInput {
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
    .cpmInput:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2,132,199,0.15);
    }
    .cpmBtn {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #0284c7 0%, #0369a1 50%, #0f172a 100%);
        color: #ffffff;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    .cpmBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(2,132,199,0.25);
    }

    /* Output Section */
    .cpmResultSection {
        margin-top: 24px;
        display: block;
    }
    .cpmSummaryBanner {
        background: linear-gradient(135deg, #082f49 0%, #0f172a 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 24px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .cpmSummaryBanner { grid-template-columns: 1fr; text-align: center; }
    }
    .cpmSummaryItem {
        padding: 12px;
        background: rgba(255,255,255,0.06);
        border-radius: 12px;
        border: 1px solid rgba(255,255,255,0.1);
    }
    .cpmSummaryLabel {
        font-size: 12px;
        font-weight: 700;
        color: #bae6fd;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .cpmSummaryValue {
        font-size: 32px;
        font-weight: 900;
        color: #ffffff;
        line-height: 1.1;
    }
    .cpmSummarySub {
        font-size: 12px;
        color: #cbd5e1;
        margin-top: 4px;
    }

    .cpmStatsGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .cpmStatsGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .cpmStatCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        text-align: center;
    }
    .cpmStatTitle {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .cpmStatVal {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
    }
    .cpmStatDesc {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 2px;
    }

    .cpmGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
    }
    .cpmGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .cpmGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="cpmWrap">
    <div class="cpmHeader">
        <div class="cpmBadge"><i class="fas fa-chart-simple"></i> TikTok Media Planning</div>
        <h1 class="cpmTitle">TikTok CPM Calculator</h1>
        <p class="cpmSub">Calculate Cost Per Mille (CPM), total ad campaign cost, or required impressions to plan and optimize your TikTok advertising campaigns with precision.</p>
    </div>

    <div class="cpmCard">
        <div class="cpmTabs">
            <button class="cpmTab active" data-mode="cpm">Calculate CPM ($)</button>
            <button class="cpmTab" data-mode="cost">Calculate Total Cost ($)</button>
            <button class="cpmTab" data-mode="impressions">Calculate Impressions</button>
        </div>

        <div class="cpmGrid">
            <div class="cpmGroup" id="groupCost">
                <label class="cpmLabel">
                    <span><i class="fas fa-dollar-sign"></i> Total Campaign Cost / Spend ($)</span>
                </label>
                <input type="number" id="cpmCostInput" class="cpmInput" placeholder="Total Cost ($)" value="650" min="1">
            </div>

            <div class="cpmGroup" id="groupImpressions">
                <label class="cpmLabel">
                    <span><i class="fas fa-eye"></i> Total Ad Impressions</span>
                </label>
                <input type="number" id="cpmImpressionsInput" class="cpmInput" placeholder="Impressions" value="100000" min="100">
            </div>

            <div class="cpmGroup" id="groupCpm" style="display: none;">
                <label class="cpmLabel">
                    <span><i class="fas fa-tag"></i> Target CPM ($ / 1k views)</span>
                </label>
                <input type="number" id="cpmRateInput" class="cpmInput" placeholder="CPM ($)" value="6.50" step="0.1" min="0.1">
            </div>
        </div>

        <button id="cpmCalcBtn" class="cpmBtn">
            <i class="fas fa-calculator"></i> Calculate TikTok CPM Metrics
        </button>

        <div id="cpmResultSection" class="cpmResultSection">
            <div class="cpmSummaryBanner">
                <div class="cpmSummaryItem">
                    <div id="bannerMainLabel" class="cpmSummaryLabel">Calculated CPM Rate</div>
                    <div id="bannerMainVal" class="cpmSummaryValue">$6.50</div>
                    <div id="bannerMainSub" class="cpmSummarySub">Cost per 1,000 TikTok impressions</div>
                </div>

                <div class="cpmSummaryItem">
                    <div class="cpmSummaryLabel">Total Campaign Spend</div>
                    <div id="bannerCostVal" class="cpmSummaryValue">$650.00</div>
                    <div class="cpmSummarySub">Budget allocation</div>
                </div>
            </div>

            <div class="cpmStatsGrid">
                <div class="cpmStatCard">
                    <div class="cpmStatTitle">Total Impressions</div>
                    <div id="cpmStatImpressions" class="cpmStatVal">100,000</div>
                    <div class="cpmStatDesc">Target audience reach</div>
                </div>

                <div class="cpmStatCard">
                    <div class="cpmStatTitle">Cost Per Impression</div>
                    <div id="cpmStatSingleCost" class="cpmStatVal">$0.0065</div>
                    <div class="cpmStatDesc">Single view cost</div>
                </div>

                <div class="cpmStatCard">
                    <div class="cpmStatTitle">Est. Clicks (at 1.5% CTR)</div>
                    <div id="cpmStatClicks" class="cpmStatVal">1,500</div>
                    <div class="cpmStatDesc">Projected traffic</div>
                </div>

                <div class="cpmStatCard">
                    <div class="cpmStatTitle">Effective CPC</div>
                    <div id="cpmStatCpc" class="cpmStatVal">$0.43</div>
                    <div class="cpmStatDesc">Cost per click estimate</div>
                </div>
            </div>

            <div class="cpmGuideBox">
                <h4><i class="fas fa-circle-info" style="color: #0284c7;"></i> TikTok CPM Formulas & Industry Benchmarks</h4>
                <ul class="cpmGuideList">
                    <li><strong>CPM Formula:</strong> <code>CPM = (Total Cost / Impressions) &times; 1,000</code></li>
                    <li><strong>Total Cost Formula:</strong> <code>Total Cost = (Impressions / 1,000) &times; CPM</code></li>
                    <li><strong>Impressions Formula:</strong> <code>Impressions = (Total Cost / CPM) &times; 1,000</code></li>
                    <li><strong>Average TikTok Ad CPM:</strong> Ranges between $4.00 to $9.00 in Tier-1 markets depending on bidding strategy, seasonal demand (Q4 spikes), and target demographic age.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let currentMode = 'cpm';

    const groupCost = document.getElementById('groupCost');
    const groupImpressions = document.getElementById('groupImpressions');
    const groupCpm = document.getElementById('groupCpm');

    const costInput = document.getElementById('cpmCostInput');
    const impressionsInput = document.getElementById('cpmImpressionsInput');
    const cpmRateInput = document.getElementById('cpmRateInput');

    document.querySelectorAll('.cpmTab').forEach(tab => {
        tab.addEventListener('click', function() {
            document.querySelectorAll('.cpmTab').forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            currentMode = this.getAttribute('data-mode');

            if (currentMode === 'cpm') {
                groupCost.style.display = 'flex';
                groupImpressions.style.display = 'flex';
                groupCpm.style.display = 'none';
            } else if (currentMode === 'cost') {
                groupCost.style.display = 'none';
                groupImpressions.style.display = 'flex';
                groupCpm.style.display = 'flex';
            } else if (currentMode === 'impressions') {
                groupCost.style.display = 'flex';
                groupImpressions.style.display = 'none';
                groupCpm.style.display = 'flex';
            }

            calculateCPM();
        });
    });

    function calculateCPM() {
        let cost = parseFloat(costInput.value) || 0;
        let impressions = parseFloat(impressionsInput.value) || 0;
        let cpm = parseFloat(cpmRateInput.value) || 0;

        if (currentMode === 'cpm') {
            if (impressions > 0) {
                cpm = (cost / impressions) * 1000;
            }
        } else if (currentMode === 'cost') {
            cost = (impressions / 1000) * cpm;
        } else if (currentMode === 'impressions') {
            if (cpm > 0) {
                impressions = (cost / cpm) * 1000;
            }
        }

        const singleCost = impressions > 0 ? (cost / impressions) : 0;
        const estClicks = Math.round(impressions * 0.015);
        const estCpc = estClicks > 0 ? (cost / estClicks) : 0;

        const fmt = (num) => '$' + num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

        if (currentMode === 'cpm') {
            document.getElementById('bannerMainLabel').textContent = 'Calculated CPM Rate';
            document.getElementById('bannerMainVal').textContent = fmt(cpm);
            document.getElementById('bannerMainSub').textContent = 'Cost per 1,000 TikTok impressions';
        } else if (currentMode === 'cost') {
            document.getElementById('bannerMainLabel').textContent = 'Required Total Budget';
            document.getElementById('bannerMainVal').textContent = fmt(cost);
            document.getElementById('bannerMainSub').textContent = 'For ' + Math.round(impressions).toLocaleString() + ' impressions at ' + fmt(cpm) + ' CPM';
        } else if (currentMode === 'impressions') {
            document.getElementById('bannerMainLabel').textContent = 'Projected Impressions';
            document.getElementById('bannerMainVal').textContent = Math.round(impressions).toLocaleString();
            document.getElementById('bannerMainSub').textContent = 'For ' + fmt(cost) + ' budget at ' + fmt(cpm) + ' CPM';
        }

        document.getElementById('bannerCostVal').textContent = fmt(cost);
        document.getElementById('cpmStatImpressions').textContent = Math.round(impressions).toLocaleString();
        document.getElementById('cpmStatSingleCost').textContent = '$' + singleCost.toFixed(4);
        document.getElementById('cpmStatClicks').textContent = estClicks.toLocaleString();
        document.getElementById('cpmStatCpc').textContent = fmt(estCpc);
    }

    costInput.addEventListener('input', calculateCPM);
    impressionsInput.addEventListener('input', calculateCPM);
    cpmRateInput.addEventListener('input', calculateCPM);
    document.getElementById('cpmCalcBtn').addEventListener('click', calculateCPM);

    calculateCPM();
});
</script>
@endpush
@endsection
