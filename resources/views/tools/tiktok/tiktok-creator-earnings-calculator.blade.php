@extends('layouts.app', ['title' => 'TikTok Creator Earnings Calculator - Creator Fund & Income Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .cecWrap {
        max-width: 920px;
        margin: 0 auto;
        font-family: inherit;
    }
    .cecHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .cecBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(168,85,247,0.12) 0%, rgba(255,0,80,0.12) 100%);
        color: #9333ea;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .cecTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .cecSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .cecCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .cecGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .cecGrid { grid-template-columns: 1fr; }
    }
    .cecGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .cecLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        display: flex;
        justify-content: space-between;
    }
    .cecLabel small {
        color: #64748b;
        font-weight: 500;
    }
    .cecInput, .cecSelect {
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
    .cecInput:focus, .cecSelect:focus {
        border-color: #9333ea;
        box-shadow: 0 0 0 3px rgba(147,51,234,0.15);
    }
    .cecBtn {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #9333ea 0%, #7e22ce 50%, #0f172a 100%);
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
    .cecBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(147,51,234,0.25);
    }

    /* Output Section */
    .cecResultSection {
        margin-top: 24px;
        display: block;
    }
    .cecSummaryBanner {
        background: linear-gradient(135deg, #3b0764 0%, #0f172a 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 24px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .cecSummaryBanner { grid-template-columns: 1fr; text-align: center; }
    }
    .cecSummaryItem {
        padding: 12px;
        background: rgba(255,255,255,0.06);
        border-radius: 12px;
        border: 1px solid rgba(255,255,255,0.1);
    }
    .cecSummaryLabel {
        font-size: 12px;
        font-weight: 700;
        color: #e9d5ff;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .cecSummaryValue {
        font-size: 32px;
        font-weight: 900;
        color: #ffffff;
        line-height: 1.1;
    }
    .cecSummarySub {
        font-size: 12px;
        color: #cbd5e1;
        margin-top: 4px;
    }

    .cecStatsGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .cecStatsGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .cecStatCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        text-align: center;
    }
    .cecStatTitle {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .cecStatVal {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
    }
    .cecStatDesc {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 2px;
    }

    .cecGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
    }
    .cecGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .cecGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="cecWrap">
    <div class="cecHeader">
        <div class="cecBadge"><i class="fas fa-crown"></i> Creator Economy & Income Breakdown</div>
        <h1 class="cecTitle">TikTok Creator Earnings Calculator</h1>
        <p class="cecSub">Forecast comprehensive TikTok creator earnings across Creator Rewards Program, brand endorsements, TikTok Series paywalled episodes, and merchandising.</p>
    </div>

    <div class="cecCard">
        <div class="cecGrid">
            <div class="cecGroup">
                <label class="cecLabel">
                    <span><i class="fas fa-users"></i> Followers</span>
                </label>
                <input type="number" id="cecFollowers" class="cecInput" placeholder="Followers" value="100000" min="1000">
            </div>

            <div class="cecGroup">
                <label class="cecLabel">
                    <span><i class="fas fa-eye"></i> Monthly Video Views</span>
                </label>
                <input type="number" id="cecMonthlyViews" class="cecInput" placeholder="Monthly Views" value="750000" min="1000">
            </div>

            <div class="cecGroup">
                <label class="cecLabel">
                    <span><i class="fas fa-handshake"></i> Sponsored Posts / Month</span>
                </label>
                <input type="number" id="cecSponsorPosts" class="cecInput" placeholder="Posts" value="2" min="0">
            </div>

            <div class="cecGroup">
                <label class="cecLabel">
                    <span><i class="fas fa-layer-group"></i> Content Category</span>
                </label>
                <select id="cecNiche" class="cecSelect">
                    <option value="business">Business, Finance & Career</option>
                    <option value="tech" selected>Tech, AI & Gadgets</option>
                    <option value="beauty">Beauty, Skincare & Fashion</option>
                    <option value="fitness">Health, Fitness & Wellness</option>
                    <option value="food">Food, Cooking & Travel</option>
                    <option value="entertainment">Entertainment, Comedy & Dance</option>
                </select>
            </div>

            <div class="cecGroup">
                <label class="cecLabel">
                    <span><i class="fas fa-tv"></i> TikTok Series / Paywall Buyers</span>
                    <small>Avg $9.99/sale</small>
                </label>
                <input type="number" id="cecSeriesBuyers" class="cecInput" placeholder="Monthly buyers" value="15" min="0">
            </div>

            <div class="cecGroup">
                <label class="cecLabel">
                    <span><i class="fas fa-bag-shopping"></i> Merch / Affiliate Sales ($)</span>
                    <small>Monthly gross</small>
                </label>
                <input type="number" id="cecMerchSales" class="cecInput" placeholder="Merch/Affiliate ($)" value="450" min="0">
            </div>
        </div>

        <button id="cecCalcBtn" class="cecBtn">
            <i class="fas fa-calculator"></i> Calculate Creator Earnings Breakdown
        </button>

        <div id="cecResultSection" class="cecResultSection">
            <div class="cecSummaryBanner">
                <div class="cecSummaryItem">
                    <div class="cecSummaryLabel">Estimated Monthly Creator Income</div>
                    <div id="cecMonthlyIncome" class="cecSummaryValue">$2,082.50</div>
                    <div class="cecSummarySub">All revenue streams combined</div>
                </div>

                <div class="cecSummaryItem">
                    <div class="cecSummaryLabel">Projected Annual Earnings</div>
                    <div id="cecAnnualIncome" class="cecSummaryValue">$24,990.00</div>
                    <div class="cecSummarySub">12-month annualized projection</div>
                </div>
            </div>

            <div class="cecStatsGrid">
                <div class="cecStatCard">
                    <div class="cecStatTitle">Brand Sponsorships</div>
                    <div id="cecBrandIncome" class="cecStatVal">$1,200.00</div>
                    <div class="cecStatDesc">Direct brand deals</div>
                </div>

                <div class="cecStatCard">
                    <div class="cecStatTitle">Creator Rewards</div>
                    <div id="cecRewardsIncome" class="cecStatVal">$307.50</div>
                    <div class="cecStatDesc">1m+ video RPM payout</div>
                </div>

                <div class="cecStatCard">
                    <div class="cecStatTitle">TikTok Series & Paywalls</div>
                    <div id="cecSeriesIncome" class="cecStatVal">$125.00</div>
                    <div class="cecStatDesc">Direct fan access</div>
                </div>

                <div class="cecStatCard">
                    <div class="cecStatTitle">Merch & Affiliate</div>
                    <div id="cecMerchIncome" class="cecStatVal">$450.00</div>
                    <div class="cecStatDesc">Shop & creator store</div>
                </div>
            </div>

            <div class="cecGuideBox">
                <h4><i class="fas fa-lightbulb" style="color: #9333ea;"></i> 4 Pillars of a Sustainable TikTok Creator Business</h4>
                <ul class="cecGuideList">
                    <li><strong>1. Brand Partnerships (50-60% of income):</strong> Build media kits highlighting audience demographics, average watch time, and conversion case studies.</li>
                    <li><strong>2. Creator Rewards Program (15-25%):</strong> Focus on high-retention 1-minute to 3-minute videos with strong hooks and episodic formats.</li>
                    <li><strong>3. TikTok Series & Exclusive Content (10-15%):</strong> Package your top expertise, masterclasses, or behind-the-scenes into paid TikTok Series.</li>
                    <li><strong>4. TikTok Shop & Merchandise (15-20%):</strong> Tag relevant products in videos to earn recurring creator commissions on every checkout.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const nicheMults = {
        'business': 1.6,
        'tech': 1.35,
        'beauty': 1.2,
        'fitness': 1.1,
        'food': 0.95,
        'entertainment': 0.8
    };

    function calculateCreatorEarnings() {
        const followers = Math.max(100, parseFloat(document.getElementById('cecFollowers').value) || 0);
        const monthlyViews = Math.max(100, parseFloat(document.getElementById('cecMonthlyViews').value) || 0);
        const sponsorPosts = parseFloat(document.getElementById('cecSponsorPosts').value) || 0;
        const niche = document.getElementById('cecNiche').value;
        const seriesBuyers = parseFloat(document.getElementById('cecSeriesBuyers').value) || 0;
        const merchSales = parseFloat(document.getElementById('cecMerchSales').value) || 0;
        const mult = nicheMults[niche] || 1.0;

        // 1. Sponsorship Income: (~$10-$15 per 1,000 views adjusted for niche)
        const avgViewsPerPost = monthlyViews / 20;
        const sponsorRate = Math.max(50, (avgViewsPerPost / 1000) * 16 * mult);
        const totalBrandIncome = sponsorRate * sponsorPosts;

        // 2. Creator Rewards: ~45% qualified views * $0.75 RPM * mult
        const qualifiedViews = monthlyViews * 0.45;
        const totalRewardsIncome = (qualifiedViews / 1000) * 0.75 * (mult * 0.9);

        // 3. Series Income: $9.99 * buyers * ~85% (TikTok takes approx 15% on Series including app store fees)
        const totalSeriesIncome = seriesBuyers * 9.99 * 0.85;

        // 4. Merch & Affiliate
        const totalMerchIncome = merchSales;

        const totalMonthly = totalBrandIncome + totalRewardsIncome + totalSeriesIncome + totalMerchIncome;
        const totalAnnual = totalMonthly * 12;

        const fmt = (num) => '$' + num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

        document.getElementById('cecMonthlyIncome').textContent = fmt(totalMonthly);
        document.getElementById('cecAnnualIncome').textContent = fmt(totalAnnual);
        document.getElementById('cecBrandIncome').textContent = fmt(totalBrandIncome);
        document.getElementById('cecRewardsIncome').textContent = fmt(totalRewardsIncome);
        document.getElementById('cecSeriesIncome').textContent = fmt(totalSeriesIncome);
        document.getElementById('cecMerchIncome').textContent = fmt(totalMerchIncome);
    }

    document.getElementById('cecCalcBtn').addEventListener('click', calculateCreatorEarnings);
    calculateCreatorEarnings();
});
</script>
@endpush
@endsection
