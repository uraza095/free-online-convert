@extends('layouts.app', ['title' => 'TikTok Ads Cost Calculator - Estimate TikTok Ad Spend, CPM, CPC & CPA', 'platforms' => $platforms])

@section('content')
<style>
    .adcWrap {
        max-width: 920px;
        margin: 0 auto;
        font-family: inherit;
    }
    .adcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .adcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(37,99,235,0.12) 0%, rgba(255,0,80,0.12) 100%);
        color: #2563eb;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .adcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .adcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .adcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }
    .adcGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .adcGrid { grid-template-columns: 1fr; }
    }
    .adcGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .adcLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        display: flex;
        justify-content: space-between;
    }
    .adcLabel small {
        color: #64748b;
        font-weight: 500;
    }
    .adcInput, .adcSelect {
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
    .adcInput:focus, .adcSelect:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
    }
    .adcBtn {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #2563eb 0%, #1e1b4b 50%, #ff0050 100%);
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
    .adcBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(37,99,235,0.25);
    }

    /* Output Section */
    .adcResultSection {
        margin-top: 24px;
        display: block;
    }
    .adcSummaryBanner {
        background: linear-gradient(135deg, #1e1b4b 0%, #0f172a 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 24px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .adcSummaryBanner { grid-template-columns: 1fr; text-align: center; }
    }
    .adcSummaryItem {
        padding: 12px;
        background: rgba(255,255,255,0.06);
        border-radius: 12px;
        border: 1px solid rgba(255,255,255,0.1);
    }
    .adcSummaryLabel {
        font-size: 12px;
        font-weight: 700;
        color: #93c5fd;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .adcSummaryValue {
        font-size: 32px;
        font-weight: 900;
        color: #ffffff;
        line-height: 1.1;
    }
    .adcSummarySub {
        font-size: 12px;
        color: #cbd5e1;
        margin-top: 4px;
    }

    .adcStatsGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .adcStatsGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .adcStatCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        text-align: center;
    }
    .adcStatTitle {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .adcStatVal {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
    }
    .adcStatDesc {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 2px;
    }

    .adcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
    }
    .adcGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .adcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="adcWrap">
    <div class="adcHeader">
        <div class="adcBadge"><i class="fas fa-bullhorn"></i> TikTok Ads & Paid Growth</div>
        <h1 class="adcTitle">TikTok Ads Cost Calculator</h1>
        <p class="adcSub">Estimate campaign ad spend, expected impressions, clicks, conversions, and target Cost Per Acquisition (CPA) across standard TikTok ad formats and bidding objectives.</p>
    </div>

    <div class="adcCard">
        <div class="adcGrid">
            <div class="adcGroup">
                <label class="adcLabel">
                    <span><i class="fas fa-wallet"></i> Total Ad Budget ($)</span>
                </label>
                <input type="number" id="adcBudget" class="adcInput" placeholder="Total spend" value="500" min="20">
            </div>

            <div class="adcGroup">
                <label class="adcLabel">
                    <span><i class="fas fa-bullseye"></i> Campaign Objective</span>
                </label>
                <select id="adcObjective" class="adcSelect">
                    <option value="traffic" selected>Traffic / Link Clicks</option>
                    <option value="conversions">Conversions / Sales / Leads</option>
                    <option value="awareness">Brand Reach & Impressions</option>
                    <option value="video_views">6s / 15s Video Views</option>
                    <option value="app_install">App Installs</option>
                </select>
            </div>

            <div class="adcGroup">
                <label class="adcLabel">
                    <span><i class="fas fa-eye"></i> Estimated CPM ($)</span>
                    <small>Cost per 1k views</small>
                </label>
                <input type="number" id="adcCpm" class="adcInput" placeholder="e.g. 6.50" value="6.50" step="0.1" min="0.5">
            </div>

            <div class="adcGroup">
                <label class="adcLabel">
                    <span><i class="fas fa-arrow-pointer"></i> Click-Through Rate (CTR %)</span>
                    <small>Avg: 0.8% - 2.5%</small>
                </label>
                <input type="number" id="adcCtr" class="adcInput" placeholder="CTR %" value="1.5" step="0.1" min="0.1" max="25">
            </div>

            <div class="adcGroup">
                <label class="adcLabel">
                    <span><i class="fas fa-cart-arrow-down"></i> Conversion Rate (%)</span>
                    <small>Landing page CVR</small>
                </label>
                <input type="number" id="adcCvr" class="adcInput" placeholder="CVR %" value="2.5" step="0.1" min="0.1" max="50">
            </div>

            <div class="adcGroup">
                <label class="adcLabel">
                    <span><i class="fas fa-tag"></i> Target Product Price / AOV ($)</span>
                </label>
                <input type="number" id="adcAov" class="adcInput" placeholder="Average order value" value="45" min="1">
            </div>
        </div>

        <button id="adcCalcBtn" class="adcBtn">
            <i class="fas fa-chart-pie"></i> Calculate TikTok Ad Campaign Estimates
        </button>

        <div id="adcResultSection" class="adcResultSection">
            <div class="adcSummaryBanner">
                <div class="adcSummaryItem">
                    <div class="adcSummaryLabel">Estimated Impressions</div>
                    <div id="adcImpressions" class="adcSummaryValue">76,923</div>
                    <div class="adcSummarySub">Total targeted ad views</div>
                </div>

                <div class="adcSummaryItem">
                    <div class="adcSummaryLabel">Estimated Clicks (Traffic)</div>
                    <div id="adcClicks" class="adcSummaryValue">1,154</div>
                    <div class="adcSummarySub">High-intent visitors to page</div>
                </div>
            </div>

            <div class="adcStatsGrid">
                <div class="adcStatCard">
                    <div class="adcStatTitle">Average CPC</div>
                    <div id="adcCpc" class="adcStatVal">$0.43</div>
                    <div class="adcStatDesc">Cost per click</div>
                </div>

                <div class="adcStatCard">
                    <div class="adcStatTitle">Estimated Conversions</div>
                    <div id="adcConversions" class="adcStatVal">29</div>
                    <div class="adcStatDesc">Leads or purchases</div>
                </div>

                <div class="adcStatCard">
                    <div class="adcStatTitle">Cost Per Acquisition (CPA)</div>
                    <div id="adcCpa" class="adcStatVal">$17.24</div>
                    <div class="adcStatDesc">Target cost per sale</div>
                </div>

                <div class="adcStatCard">
                    <div class="adcStatTitle">Projected ROAS</div>
                    <div id="adcRoas" class="adcStatVal">2.61x</div>
                    <div class="adcStatDesc">Return on ad spend</div>
                </div>
            </div>

            <div class="adcGuideBox">
                <h4><i class="fas fa-lightbulb" style="color: #2563eb;"></i> Strategic Tips to Lower TikTok Ad Costs</h4>
                <ul class="adcGuideList">
                    <li><strong>Adopt native UGC creative styles:</strong> TikTok users scroll past corporate ads. Real user testimonials shot on smartphones generate 2x higher CTR and lower CPMs.</li>
                    <li><strong>Refresh ad creatives every 7–10 days:</strong> Creative fatigue on TikTok happens quickly. Rotate 3–5 variations with different hooks to avoid rising CPCs.</li>
                    <li><strong>Set a minimum daily ad group budget:</strong> TikTok recommends setting your ad group daily budget to at least 20x your target CPA to pass the initial machine learning learning phase.</li>
                    <li><strong>Leverage Spark Ads:</strong> Boosting organic posts that already show strong retention typically reduces CPA by 30-40% compared to dark in-feed ads.</li>
                </ul>
            </div>

            <!-- Related TikTok Money Tools -->
            <div style="margin-top: 20px; padding: 18px 20px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                <div>
                    <div style="font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 2px;">
                        <i class="fas fa-coins" style="color: #ca8a04;"></i> Managing TikTok Live campaigns or creator gifting?
                    </div>
                    <div style="font-size: 12.5px; color: #64748b;">
                        Calculate live recharge bundle costs and diamond payouts with our free <a href="/tiktok-coin-calculator" style="color: #2563eb; font-weight: 700; text-decoration: underline;">TikTok Coin Calculator</a>.
                    </div>
                </div>
                <a href="/tiktok-coin-calculator" style="display: inline-flex; align-items: center; gap: 6px; background: #2563eb; color: #ffffff; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 700; text-decoration: none;">
                    <span>TikTok Coin Calculator</span> <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const objectivePresets = {
        'traffic': { cpm: 5.50, ctr: 1.8, cvr: 2.0 },
        'conversions': { cpm: 8.50, ctr: 1.2, cvr: 3.2 },
        'awareness': { cpm: 3.20, ctr: 0.9, cvr: 0.5 },
        'video_views': { cpm: 4.00, ctr: 1.0, cvr: 1.0 },
        'app_install': { cpm: 7.50, ctr: 1.4, cvr: 4.5 }
    };

    document.getElementById('adcObjective').addEventListener('change', function() {
        const preset = objectivePresets[this.value];
        if (preset) {
            document.getElementById('adcCpm').value = preset.cpm.toFixed(2);
            document.getElementById('adcCtr').value = preset.ctr.toFixed(1);
            document.getElementById('adcCvr').value = preset.cvr.toFixed(1);
            calculateAds();
        }
    });

    function calculateAds() {
        const budget = Math.max(1, parseFloat(document.getElementById('adcBudget').value) || 0);
        const cpm = Math.max(0.1, parseFloat(document.getElementById('adcCpm').value) || 6.5);
        const ctr = (parseFloat(document.getElementById('adcCtr').value) || 0) / 100;
        const cvr = (parseFloat(document.getElementById('adcCvr').value) || 0) / 100;
        const aov = Math.max(1, parseFloat(document.getElementById('adcAov').value) || 45);

        const impressions = Math.round((budget / cpm) * 1000);
        const clicks = Math.round(impressions * ctr);
        const cpc = clicks > 0 ? (budget / clicks) : 0;
        const conversions = Math.round(clicks * cvr);
        const cpa = conversions > 0 ? (budget / conversions) : 0;
        const revenue = conversions * aov;
        const roas = budget > 0 ? (revenue / budget) : 0;

        const fmtCurr = (num) => '$' + num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

        document.getElementById('adcImpressions').textContent = impressions.toLocaleString();
        document.getElementById('adcClicks').textContent = clicks.toLocaleString();
        document.getElementById('adcCpc').textContent = fmtCurr(cpc);
        document.getElementById('adcConversions').textContent = conversions.toLocaleString();
        document.getElementById('adcCpa').textContent = fmtCurr(cpa);
        document.getElementById('adcRoas').textContent = roas.toFixed(2) + 'x';
    }

    document.getElementById('adcCalcBtn').addEventListener('click', calculateAds);
    calculateAds();
});
</script>
@endpush
@endsection
