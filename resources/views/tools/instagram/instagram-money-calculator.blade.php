@extends('layouts.app', ['title' => 'Instagram Money Calculator - Sponsored Post & Reel Earnings Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .imcWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .imcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .imcBadge {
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
    .imcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .imcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .imcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .imcLayout {
        display: grid;
        grid-template-columns: 1fr 360px;
        gap: 24px;
    }
    @media(max-width: 860px) {
        .imcLayout { grid-template-columns: 1fr; }
    }

    .imcGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .imcGrid { grid-template-columns: 1fr; }
    }
    .imcGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .imcGroupFull {
        grid-column: 1 / -1;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .imcLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .imcInput, .imcSelect {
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
    .imcInput:focus, .imcSelect:focus {
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16,185,129,0.15);
    }

    /* Right Showcase Earnings Card */
    .imcEarningsBox {
        background: linear-gradient(135deg, #065f46 0%, #047857 50%, #0f172a 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 24px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .imcEarningsHead {
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        color: #a7f3d0;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .imcBigPrice {
        font-size: 38px;
        font-weight: 900;
        color: #ffffff;
        margin-bottom: 16px;
    }
    .imcBreakdownList {
        display: flex;
        flex-direction: column;
        gap: 10px;
        border-top: 1px solid rgba(255,255,255,0.15);
        padding-top: 16px;
        margin-bottom: 16px;
    }
    .imcBreakdownRow {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
    }
    .imcBreakdownLabel {
        color: #cbd5e1;
    }
    .imcBreakdownVal {
        font-weight: 800;
        color: #ffffff;
    }
    .imcTierTag {
        background: rgba(255,255,255,0.12);
        color: #a7f3d0;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        text-align: center;
    }

    /* Format Rate Cards */
    .imcFormatGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-top: 24px;
    }
    @media(max-width: 768px) {
        .imcFormatGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .imcFormatCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
        transition: all 0.15s;
    }
    .imcFormatCard:hover {
        background: #ffffff;
        border-color: #059669;
        box-shadow: 0 4px 12px rgba(16,185,129,0.1);
        transform: translateY(-2px);
    }
    .imcFormatIcon {
        font-size: 20px;
        color: #059669;
        margin-bottom: 6px;
    }
    .imcFormatTitle {
        font-size: 12px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 4px;
    }
    .imcFormatVal {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
    }

    .imcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .imcGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .imcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="imcWrap">
    <div class="imcHeader">
        <div class="imcBadge"><i class="fas fa-dollar-sign"></i> Brand Deal & Sponsored Pricing Calculator</div>
        <h1 class="imcTitle">Instagram Money Calculator</h1>
        <p class="imcSub">Estimate your potential brand deal earnings for Instagram Reels, Feed Posts, Stories, and Carousels based on follower count, engagement rate, and niche value.</p>
    </div>

    <div class="imcCard">
        <div class="imcLayout">
            <!-- Left Input Sliders & Selectors -->
            <div>
                <div class="imcGrid">
                    <div class="imcGroup">
                        <label class="imcLabel">Follower Count</label>
                        <input type="number" id="imcFollowers" class="imcInput" placeholder="e.g. 50000" value="50000" min="500" step="500">
                    </div>

                    <div class="imcGroup">
                        <label class="imcLabel">Average Engagement Rate (%)</label>
                        <input type="number" id="imcEngagement" class="imcInput" placeholder="e.g. 3.5" value="3.5" min="0.1" max="25" step="0.1">
                    </div>

                    <div class="imcGroup">
                        <label class="imcLabel">Account Niche / Industry</label>
                        <select id="imcNiche" class="imcSelect">
                            <option value="1.5">Finance & Crypto (Highest RPM)</option>
                            <option value="1.3">Tech & Software</option>
                            <option value="1.2">Beauty & Skincare</option>
                            <option value="1.1">Fitness & Health</option>
                            <option value="1.0" selected>Lifestyle & Travel (Standard)</option>
                            <option value="0.9">Fashion & Apparel</option>
                            <option value="0.8">Memes & Entertainment</option>
                        </select>
                    </div>

                    <div class="imcGroup">
                        <label class="imcLabel">Deals per Month</label>
                        <input type="number" id="imcDealsCount" class="imcInput" value="3" min="1" max="30">
                    </div>
                </div>
            </div>

            <!-- Right Estimated Value Summary Box -->
            <div>
                <div class="imcEarningsBox">
                    <div>
                        <div class="imcEarningsHead">Est. Sponsored Reel Rate</div>
                        <div id="imcReelRate" class="imcBigPrice">$525 - $785</div>

                        <div class="imcBreakdownList">
                            <div class="imcBreakdownRow">
                                <span class="imcBreakdownLabel">Est. Monthly Income:</span>
                                <span id="imcMonthlyIncome" class="imcBreakdownVal">$1,575 - $2,355</span>
                            </div>
                            <div class="imcBreakdownRow">
                                <span class="imcBreakdownLabel">Est. Annual Earnings:</span>
                                <span id="imcAnnualIncome" class="imcBreakdownVal">$18,900 - $28,260</span>
                            </div>
                            <div class="imcBreakdownRow">
                                <span class="imcBreakdownLabel">Creator Tier:</span>
                                <span id="imcCreatorTier" class="imcBreakdownVal">Micro-Influencer</span>
                            </div>
                        </div>
                    </div>

                    <div id="imcTierStatus" class="imcTierTag">✨ 3.5% Engagement &bull; Above Average</div>
                </div>
            </div>
        </div>

        <!-- Format Breakdown Cards -->
        <div class="imcFormatGrid">
            <div class="imcFormatCard">
                <div class="imcFormatIcon"><i class="fas fa-video"></i></div>
                <div class="imcFormatTitle">Sponsored Reel</div>
                <div id="imcValReel" class="imcFormatVal">$650</div>
            </div>

            <div class="imcFormatCard">
                <div class="imcFormatIcon"><i class="fas fa-images"></i></div>
                <div class="imcFormatTitle">Feed Carousel</div>
                <div id="imcValCarousel" class="imcFormatVal">$500</div>
            </div>

            <div class="imcFormatCard">
                <div class="imcFormatIcon"><i class="fas fa-image"></i></div>
                <div class="imcFormatTitle">Single Photo Post</div>
                <div id="imcValPost" class="imcFormatVal">$400</div>
            </div>

            <div class="imcFormatCard">
                <div class="imcFormatIcon"><i class="fas fa-clock"></i></div>
                <div class="imcFormatTitle">Story (3 Frames)</div>
                <div id="imcValStory" class="imcFormatVal">$220</div>
            </div>
        </div>

        <div class="imcGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #059669;"></i> Industry Benchmark Formula: The $100 per 10k Followers Rule</h4>
            <ul class="imcGuideList">
                <li><strong>Baseline Standard:</strong> The industry standard base rate starts around <strong>$100 per 10,000 followers</strong> for a single feed post, with Instagram Reels commanding a 25%–35% premium due to viral Reach potential.</li>
                <li><strong>Engagement Multiplier:</strong> Accounts with engagement rates above 4% can charge up to 50% more, as brands prioritize actual active clicks and conversion over passive follower numbers.</li>
                <li><strong>Usage Rights & Exclusivity:</strong> Always charge an additional 25%–50% if the brand requests 30+ days of ad usage rights (Spark Ads / Whitelisting).</li>
            </ul>
        </div>
    </div>

        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_4fbebf94" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(236, 72, 153, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-instagram"></i> Calculate Money
            </button>
            <button type="button" id="btnResetTool_4fbebf94" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const followersInput = document.getElementById('imcFollowers');
    const engagementInput = document.getElementById('imcEngagement');
    const nicheSelect = document.getElementById('imcNiche');
    const dealsInput = document.getElementById('imcDealsCount');

    const reelRateEl = document.getElementById('imcReelRate');
    const monthlyEl = document.getElementById('imcMonthlyIncome');
    const annualEl = document.getElementById('imcAnnualIncome');
    const tierEl = document.getElementById('imcCreatorTier');
    const tierStatusEl = document.getElementById('imcTierStatus');

    const valReel = document.getElementById('imcValReel');
    const valCarousel = document.getElementById('imcValCarousel');
    const valPost = document.getElementById('imcValPost');
    const valStory = document.getElementById('imcValStory');

    function calculateEarnings() {
        const followers = Math.max(100, parseInt(followersInput.value) || 10000);
        const engagement = Math.max(0.1, parseFloat(engagementInput.value) || 3.0);
        const nicheMultiplier = parseFloat(nicheSelect.value) || 1.0;
        const dealsCount = Math.max(1, parseInt(dealsInput.value) || 1);

        // Engagement multiplier: 3% is standard baseline
        const engMultiplier = Math.max(0.6, Math.min(2.5, engagement / 3.0));

        // Base 1 Post rate: $100 per 10,000 followers adjusted
        const basePostRate = (followers / 10000) * 100 * nicheMultiplier * engMultiplier;

        const reelRate = Math.round(basePostRate * 1.3);
        const carouselRate = Math.round(basePostRate * 1.15);
        const singlePostRate = Math.round(basePostRate);
        const storyRate = Math.round(basePostRate * 0.45);

        const reelMin = Math.round(reelRate * 0.85);
        const reelMax = Math.round(reelRate * 1.25);

        const monthlyMin = reelMin * dealsCount;
        const monthlyMax = reelMax * dealsCount;

        const annualMin = monthlyMin * 12;
        const annualMax = monthlyMax * 12;

        reelRateEl.textContent = `$${reelMin.toLocaleString()} - $${reelMax.toLocaleString()}`;
        monthlyEl.textContent = `$${monthlyMin.toLocaleString()} - $${monthlyMax.toLocaleString()}`;
        annualEl.textContent = `$${annualMin.toLocaleString()} - $${annualMax.toLocaleString()}`;

        // Tier classification
        let tierName = "Nano-Influencer (1K - 10K)";
        if (followers >= 1000000) tierName = "Mega-Influencer (1M+)";
        else if (followers >= 500000) tierName = "Macro-Influencer (500K - 1M)";
        else if (followers >= 100000) tierName = "Mid-Tier Influencer (100K - 500K)";
        else if (followers >= 10000) tierName = "Micro-Influencer (10K - 100K)";

        tierEl.textContent = tierName;

        let statusVibe = engagement > 4.5 ? '🔥 Excellent High Engagement' : (engagement >= 2.5 ? '✨ Above Average Engagement' : '⚠️ Lower Engagement');
        tierStatusEl.textContent = `${statusVibe} (${engagement}% ER)`;

        valReel.textContent = `$${reelRate.toLocaleString()}`;
        valCarousel.textContent = `$${carouselRate.toLocaleString()}`;
        valPost.textContent = `$${singlePostRate.toLocaleString()}`;
        valStory.textContent = `$${storyRate.toLocaleString()}`;
    }

    followersInput.addEventListener('input', calculateEarnings);
    engagementInput.addEventListener('input', calculateEarnings);
    nicheSelect.addEventListener('change', calculateEarnings);
    dealsInput.addEventListener('input', calculateEarnings);

    calculateEarnings();

    const btnSubmit = document.getElementById('btnSubmitTool_4fbebf94');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculateEarnings();
        });
    }
    const btnReset = document.getElementById('btnResetTool_4fbebf94');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calculateEarnings();
        });
    }
});
</script>
@endpush
@endsection
