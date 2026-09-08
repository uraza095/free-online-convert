@extends('layouts.app', ['title' => 'TikTok Money Calculator - Estimate Creator Earnings & Brand Sponsorship Rates', 'platforms' => $platforms])

@section('content')
<style>
    .tmcWrap {
        max-width: 920px;
        margin: 0 auto;
        font-family: inherit;
    }
    .tmcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .tmcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(16,185,129,0.12) 0%, rgba(255,0,80,0.12) 100%);
        color: #059669;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .tmcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .tmcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .tmcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Username bar */
    .tmcUserBar {
        display: flex;
        gap: 10px;
        margin-bottom: 24px;
    }
    .tmcUserInput {
        flex: 1;
        padding: 12px 16px;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        font-size: 14px;
        outline: none;
    }
    .tmcUserInput:focus {
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16,185,129,0.15);
    }
    .tmcFetchBtn {
        padding: 12px 20px;
        background: #0f172a;
        color: #fff;
        font-weight: 700;
        font-size: 14px;
        border: none;
        border-radius: 12px;
        cursor: pointer;
        transition: background 0.2s;
    }
    .tmcFetchBtn:hover {
        background: #1e293b;
    }

    .tmcDivider {
        display: flex;
        align-items: center;
        text-align: center;
        color: #94a3b8;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 24px;
    }
    .tmcDivider::before, .tmcDivider::after {
        content: '';
        flex: 1;
        border-bottom: 1px solid #e2e8f0;
    }
    .tmcDivider span {
        padding: 0 12px;
    }

    .tmcGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .tmcGrid { grid-template-columns: 1fr; }
    }
    .tmcGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .tmcLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        display: flex;
        justify-content: space-between;
    }
    .tmcLabel small {
        color: #64748b;
        font-weight: 500;
    }
    .tmcInput, .tmcSelect {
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
    .tmcInput:focus, .tmcSelect:focus {
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16,185,129,0.15);
    }
    .tmcBtn {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #059669 0%, #047857 50%, #0f172a 100%);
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
    .tmcBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(16,185,129,0.25);
    }

    /* Output Section */
    .tmcResultSection {
        margin-top: 24px;
        display: block;
    }
    .tmcSummaryBanner {
        background: linear-gradient(135deg, #064e3b 0%, #0f172a 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 24px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .tmcSummaryBanner { grid-template-columns: 1fr; text-align: center; }
    }
    .tmcSummaryItem {
        padding: 12px;
        background: rgba(255,255,255,0.06);
        border-radius: 12px;
        border: 1px solid rgba(255,255,255,0.1);
    }
    .tmcSummaryLabel {
        font-size: 12px;
        font-weight: 700;
        color: #a7f3d0;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .tmcSummaryValue {
        font-size: 32px;
        font-weight: 900;
        color: #ffffff;
        line-height: 1.1;
    }
    .tmcSummarySub {
        font-size: 12px;
        color: #cbd5e1;
        margin-top: 4px;
    }

    .tmcStatsGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .tmcStatsGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .tmcStatCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        text-align: center;
    }
    .tmcStatTitle {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .tmcStatVal {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
    }
    .tmcStatDesc {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 2px;
    }

    .tmcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
    }
    .tmcGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .tmcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="tmcWrap">
    <div class="tmcHeader">
        <div class="tmcBadge"><i class="fas fa-sack-dollar"></i> Total TikTok Creator Income</div>
        <h1 class="tmcTitle">TikTok Money Calculator</h1>
        <p class="tmcSub">Discover your total earning potential on TikTok across Creator Rewards, sponsored brand deals, TikTok Shop affiliate commissions, and live virtual gifts.</p>
    </div>

    <div class="tmcCard">
        <div class="tmcUserBar">
            <input type="text" id="tmcUsername" class="tmcUserInput" placeholder="Enter TikTok username (e.g. charlidamelio)...">
            <button id="tmcFetchBtn" class="tmcFetchBtn" type="button"><i class="fas fa-magnifying-glass"></i> Load Profile</button>
        </div>

        <div class="tmcDivider"><span>Or Calculate from Custom Metrics</span></div>

        <div class="tmcGrid">
            <div class="tmcGroup">
                <label class="tmcLabel">
                    <span><i class="fas fa-users"></i> Follower Count</span>
                </label>
                <input type="number" id="tmcFollowers" class="tmcInput" placeholder="Followers" value="50000" min="100">
            </div>

            <div class="tmcGroup">
                <label class="tmcLabel">
                    <span><i class="fas fa-eye"></i> Avg Views per Video</span>
                </label>
                <input type="number" id="tmcAvgViews" class="tmcInput" placeholder="Views/video" value="25000" min="100">
            </div>

            <div class="tmcGroup">
                <label class="tmcLabel">
                    <span><i class="fas fa-video"></i> Videos Published per Month</span>
                </label>
                <input type="number" id="tmcMonthlyVideos" class="tmcInput" placeholder="Videos" value="20" min="1">
            </div>

            <div class="tmcGroup">
                <label class="tmcLabel">
                    <span><i class="fas fa-heart"></i> Engagement Rate %</span>
                    <small>Likes + Comments / Views</small>
                </label>
                <input type="number" id="tmcEngagement" class="tmcInput" placeholder="Engagement %" value="4.5" step="0.1" min="0.1" max="50">
            </div>

            <div class="tmcGroup">
                <label class="tmcLabel">
                    <span><i class="fas fa-handshake"></i> Sponsored Deals / Month</span>
                </label>
                <input type="number" id="tmcDealsCount" class="tmcInput" placeholder="Deals" value="2" min="0">
            </div>

            <div class="tmcGroup">
                <label class="tmcLabel">
                    <span><i class="fas fa-layer-group"></i> Content Category</span>
                </label>
                <select id="tmcNiche" class="tmcSelect">
                    <option value="finance">Finance & Business (Top Tier)</option>
                    <option value="tech" selected>Tech & AI Software</option>
                    <option value="beauty">Beauty & Fashion</option>
                    <option value="fitness">Fitness & Health</option>
                    <option value="gaming">Gaming & Tech</option>
                    <option value="entertainment">Entertainment & Comedy</option>
                </select>
            </div>
        </div>

        <button id="tmcCalcBtn" class="tmcBtn">
            <i class="fas fa-calculator"></i> Calculate Complete TikTok Revenue Breakdown
        </button>

        <div id="tmcResultSection" class="tmcResultSection">
            <div class="tmcSummaryBanner">
                <div class="tmcSummaryItem">
                    <div class="tmcSummaryLabel">Total Estimated Monthly Income</div>
                    <div id="tmcTotalMonthly" class="tmcSummaryValue">$1,185.00</div>
                    <div class="tmcSummarySub">Combined earnings across all revenue channels</div>
                </div>

                <div class="tmcSummaryItem">
                    <div class="tmcSummaryLabel">Projected Annual Earnings</div>
                    <div id="tmcTotalAnnual" class="tmcSummaryValue">$14,220.00</div>
                    <div class="tmcSummarySub">12-month annualized projection</div>
                </div>
            </div>

            <div class="tmcStatsGrid">
                <div class="tmcStatCard">
                    <div class="tmcStatTitle">Sponsorship Rate</div>
                    <div id="tmcSponsorRate" class="tmcStatVal">$375.00</div>
                    <div class="tmcStatDesc">Per sponsored post</div>
                </div>

                <div class="tmcStatCard">
                    <div class="tmcStatTitle">Creator Rewards Payout</div>
                    <div id="tmcRewardsIncome" class="tmcStatVal">$285.00 / mo</div>
                    <div class="tmcStatDesc">From 500k monthly views</div>
                </div>

                <div class="tmcStatCard">
                    <div class="tmcStatTitle">Affiliate & Gifts Est.</div>
                    <div id="tmcAffiliateGifts" class="tmcStatVal">$150.00 / mo</div>
                    <div class="tmcStatDesc">Shop & live earnings</div>
                </div>

                <div class="tmcStatCard">
                    <div class="tmcStatTitle">Effective RPM</div>
                    <div id="tmcEffectiveRpm" class="tmcStatVal">$2.37</div>
                    <div class="tmcStatDesc">Total income / 1k views</div>
                </div>
            </div>

            <div class="tmcGuideBox">
                <h4><i class="fas fa-lightbulb" style="color: #059669;"></i> How Top TikTok Creators Maximize Earnings</h4>
                <ul class="tmcGuideList">
                    <li><strong>Diversify Beyond Creator Rewards:</strong> Ad revenue is only one pillar. Top creators generate 60–80% of total revenue through direct brand sponsorships and TikTok Shop commissions.</li>
                    <li><strong>Charge based on Engagement, not just Followers:</strong> Brands prioritize high view-to-follower ratios and engaged comment sections over sheer follower numbers.</li>
                    <li><strong>Publish 1-Minute+ Videos:</strong> Only videos over 60 seconds are eligible for TikTok Creator Rewards Program payouts.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const nicheRateMult = {
        'finance': 1.5,
        'tech': 1.25,
        'beauty': 1.15,
        'fitness': 1.05,
        'gaming': 0.9,
        'entertainment': 0.8
    };

    function calculateTotalMoney() {
        const followers = Math.max(100, parseFloat(document.getElementById('tmcFollowers').value) || 0);
        const avgViews = Math.max(100, parseFloat(document.getElementById('tmcAvgViews').value) || 0);
        const monthlyVideos = Math.max(1, parseFloat(document.getElementById('tmcMonthlyVideos').value) || 1);
        const engagement = (parseFloat(document.getElementById('tmcEngagement').value) || 3.0) / 100;
        const dealsCount = parseFloat(document.getElementById('tmcDealsCount').value) || 0;
        const niche = document.getElementById('tmcNiche').value;
        const mult = nicheRateMult[niche] || 1.0;

        const totalMonthlyViews = avgViews * monthlyVideos;

        // 1. Sponsorship rate estimate per video: (~$10-$15 per 1,000 views adjusted by engagement and niche)
        const baseSponsorPerPost = (avgViews / 1000) * 12 * (0.8 + engagement * 8) * mult;
        const sponsorRate = Math.max(25, baseSponsorPerPost);
        const monthlySponsorship = sponsorRate * dealsCount;

        // 2. Creator Rewards (RPM ~$0.65 - $0.95 on ~45% qualified views)
        const qualifiedViews = totalMonthlyViews * 0.45;
        const rpm = 0.75 * mult;
        const monthlyRewards = (qualifiedViews / 1000) * rpm;

        // 3. Affiliate & Live Gifts estimate
        const monthlyAffiliate = (totalMonthlyViews / 1000) * 0.30 * mult;

        const totalMonthly = monthlySponsorship + monthlyRewards + monthlyAffiliate;
        const totalAnnual = totalMonthly * 12;
        const effectiveRpm = totalMonthlyViews > 0 ? (totalMonthly / (totalMonthlyViews / 1000)) : 0;

        const fmt = (num) => '$' + num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

        document.getElementById('tmcTotalMonthly').textContent = fmt(totalMonthly);
        document.getElementById('tmcTotalAnnual').textContent = fmt(totalAnnual);
        document.getElementById('tmcSponsorRate').textContent = fmt(sponsorRate);
        document.getElementById('tmcRewardsIncome').textContent = fmt(monthlyRewards) + ' / mo';
        document.getElementById('tmcAffiliateGifts').textContent = fmt(monthlyAffiliate) + ' / mo';
        document.getElementById('tmcEffectiveRpm').textContent = fmt(effectiveRpm);
    }

    document.getElementById('tmcCalcBtn').addEventListener('click', calculateTotalMoney);

    // Fetch profile button
    document.getElementById('tmcFetchBtn').addEventListener('click', function() {
        const username = document.getElementById('tmcUsername').value.trim();
        if (!username) return;
        this.textContent = 'Loading...';
        
        fetch(`/api/tiktok/profile?username=${encodeURIComponent(username)}`)
            .then(res => res.json())
            .then(data => {
                this.innerHTML = '<i class="fas fa-magnifying-glass"></i> Load Profile';
                if (data && data.followers) {
                    document.getElementById('tmcFollowers').value = data.followers;
                    if (data.avgViews) document.getElementById('tmcAvgViews').value = data.avgViews;
                    calculateTotalMoney();
                } else {
                    calculateTotalMoney();
                }
            })
            .catch(() => {
                this.innerHTML = '<i class="fas fa-magnifying-glass"></i> Load Profile';
                calculateTotalMoney();
            });
    });

    calculateTotalMoney();
});
</script>
@endpush
@endsection

