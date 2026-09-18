@extends('layouts.app', ['title' => 'Instagram Reels Earnings Calculator - Short Video Monetization Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .irecWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .irecHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .irecBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(225,48,108,0.12) 0%, rgba(131,58,180,0.12) 100%);
        color: #e1306c;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .irecTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .irecSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .irecCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .irecLayout {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 24px;
    }
    @media(max-width: 860px) {
        .irecLayout { grid-template-columns: 1fr; }
    }

    .irecGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .irecGrid { grid-template-columns: 1fr; }
    }
    .irecGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .irecLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .irecInput, .irecSelect {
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
    .irecInput:focus, .irecSelect:focus {
        border-color: #e1306c;
        box-shadow: 0 0 0 3px rgba(225,48,108,0.15);
    }

    /* Video Performance Score Box */
    .irecEarningsBox {
        background: linear-gradient(135deg, #833ab4 0%, #fd1d1d 50%, #fcb045 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 24px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .irecEarningsHead {
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        color: #ffe4e6;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .irecBigPrice {
        font-size: 38px;
        font-weight: 900;
        color: #ffffff;
        margin-bottom: 16px;
    }
    .irecBreakdownList {
        display: flex;
        flex-direction: column;
        gap: 10px;
        border-top: 1px solid rgba(255,255,255,0.25);
        padding-top: 16px;
        margin-bottom: 16px;
    }
    .irecBreakdownRow {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
    }
    .irecBreakdownLabel {
        color: #fce7f3;
    }
    .irecBreakdownVal {
        font-weight: 800;
        color: #ffffff;
    }
    .irecVelocityTag {
        background: rgba(255,255,255,0.2);
        backdrop-filter: blur(4px);
        color: #ffffff;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        text-align: center;
    }

    /* Reels Monetization Channel Cards */
    .irecChannelsGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-top: 24px;
    }
    @media(max-width: 768px) {
        .irecChannelsGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .irecChannelCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
        transition: all 0.15s;
    }
    .irecChannelCard:hover {
        background: #ffffff;
        border-color: #e1306c;
        box-shadow: 0 4px 12px rgba(225,48,108,0.1);
        transform: translateY(-2px);
    }
    .irecChannelIcon {
        font-size: 18px;
        color: #e1306c;
        margin-bottom: 4px;
    }
    .irecChannelTitle {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .irecChannelVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
    }

    .irecGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .irecGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .irecGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="irecWrap">
    <div class="irecHeader">
        <div class="irecBadge"><i class="fas fa-video"></i> Short-Form Video Revenue Engine</div>
        <h1 class="irecTitle">Instagram Reels Earnings Calculator</h1>
        <p class="irecSub">Estimate your total earnings from Instagram Reels video views, Play Bonus payouts, brand integrations, and viewer affiliate commissions.</p>
    </div>

    <div class="irecCard">
        <div class="irecLayout">
            <div>
                <div class="irecGrid">
                    <div class="irecGroup">
                        <label class="irecLabel">Average Views per Reel</label>
                        <input type="number" id="irecViews" class="irecInput" placeholder="e.g. 50000" value="50000" min="500" step="1000">
                    </div>

                    <div class="irecGroup">
                        <label class="irecLabel">Reels Published per Month</label>
                        <input type="number" id="irecCount" class="irecInput" placeholder="e.g. 16" value="16" min="1" max="60">
                    </div>

                    <div class="irecGroup">
                        <label class="irecLabel">Content Niche / Category</label>
                        <select id="irecNiche" class="irecSelect">
                            <option value="1.5">Finance, Business & Tech (High CPM)</option>
                            <option value="1.2">Fitness, Health & Beauty</option>
                            <option value="1.0" selected>Lifestyle, Travel & Food (Standard)</option>
                            <option value="0.8">Entertainment, Humor & Memes</option>
                        </select>
                    </div>

                    <div class="irecGroup">
                        <label class="irecLabel">Sponsored Reels per Month</label>
                        <input type="number" id="irecSponsored" class="irecInput" value="2" min="0" max="20">
                    </div>
                </div>
            </div>

            <!-- Revenue Summary Box -->
            <div>
                <div class="irecEarningsBox">
                    <div>
                        <div class="irecEarningsHead">Est. Monthly Reels Income</div>
                        <div id="irecTotalMonthly" class="irecBigPrice">$1,860 / mo</div>

                        <div class="irecBreakdownList">
                            <div class="irecBreakdownRow">
                                <span class="irecBreakdownLabel">Total Monthly Views:</span>
                                <span id="irecMonthlyViews" class="irecBreakdownVal">800,000</span>
                            </div>
                            <div class="irecBreakdownRow">
                                <span class="irecBreakdownLabel">Est. Annual Revenue:</span>
                                <span id="irecTotalAnnual" class="irecBreakdownVal">$22,320 / yr</span>
                            </div>
                            <div class="irecBreakdownRow">
                                <span class="irecBreakdownLabel">Est. Single Reel Value:</span>
                                <span id="irecSingleValue" class="irecBreakdownVal">~$116</span>
                            </div>
                        </div>
                    </div>

                    <div id="irecStatusTag" class="irecVelocityTag">🚀 High-Velocity Short Form Channel</div>
                </div>
            </div>
        </div>

        <!-- 4 Monetization Pillars Cards -->
        <div class="irecChannelsGrid">
            <div class="irecChannelCard">
                <div class="irecChannelIcon"><i class="fas fa-handshake"></i></div>
                <div class="irecChannelTitle">Sponsored Reels</div>
                <div id="irecValSponsor" class="irecChannelVal">$1,200</div>
            </div>

            <div class="irecChannelCard">
                <div class="irecChannelIcon"><i class="fas fa-play"></i></div>
                <div class="irecChannelTitle">Bonus & Overlay Ads</div>
                <div id="irecValBonus" class="irecChannelVal">$360</div>
            </div>

            <div class="irecChannelCard">
                <div class="irecChannelIcon"><i class="fas fa-link"></i></div>
                <div class="irecChannelTitle">Affiliate Sales</div>
                <div id="irecValAffiliate" class="irecChannelVal">$220</div>
            </div>

            <div class="irecChannelCard">
                <div class="irecChannelIcon"><i class="fas fa-gifts"></i></div>
                <div class="irecChannelTitle">Reels Gifts & Stars</div>
                <div id="irecValGifts" class="irecChannelVal">$80</div>
            </div>
        </div>

        <div class="irecGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #e1306c;"></i> How Creators Monetize Instagram Reels</h4>
            <ul class="irecGuideList">
                <li><strong>Brand Integrations:</strong> Dedicated sponsored Reels are the highest paying format, generating 70%+ of total income for short-form creators.</li>
                <li><strong>Reels Gifts & Virtual Stars:</strong> Viewers can purchase Stars directly on your Reels to send appreciation badges, providing direct creator monetization.</li>
                <li><strong>Audio & Caption Affiliate Funnels:</strong> Mentioning promo codes in the spoken audio and bio link drives high conversion on video recommendations.</li>
            </ul>
        </div>
    </div>

        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_f449e586" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(236, 72, 153, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-instagram"></i> Calculate Reels Earnings
            </button>
            <button type="button" id="btnResetTool_f449e586" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const viewsInput = document.getElementById('irecViews');
    const countInput = document.getElementById('irecCount');
    const nicheSelect = document.getElementById('irecNiche');
    const sponsoredInput = document.getElementById('irecSponsored');

    const totalMonthlyEl = document.getElementById('irecTotalMonthly');
    const monthlyViewsEl = document.getElementById('irecMonthlyViews');
    const totalAnnualEl = document.getElementById('irecTotalAnnual');
    const singleValueEl = document.getElementById('irecSingleValue');

    const valSponsor = document.getElementById('irecValSponsor');
    const valBonus = document.getElementById('irecValBonus');
    const valAffiliate = document.getElementById('irecValAffiliate');
    const valGifts = document.getElementById('irecValGifts');

    function calculateReels() {
        const avgViews = Math.max(100, parseInt(viewsInput.value) || 10000);
        const reelsCount = Math.max(1, parseInt(countInput.value) || 10);
        const nicheMultiplier = parseFloat(nicheSelect.value) || 1.0;
        const sponsoredCount = Math.max(0, parseInt(sponsoredInput.value) || 0);

        const totalMonthlyViews = avgViews * reelsCount;

        // 1. Sponsored Reels: based on view volume ($12 CPM equivalent)
        const sponsorPerReel = Math.round((avgViews / 1000) * 12 * nicheMultiplier);
        const sponsorTotal = sponsorPerReel * sponsoredCount;

        // 2. Play Bonus & Overlay Ads: ~$0.45 per 1,000 views * niche
        const bonusTotal = Math.round((totalMonthlyViews / 1000) * 0.45 * nicheMultiplier);

        // 3. Affiliate conversion: 0.04% conversion on views, $7 commission
        const affiliateTotal = Math.round((totalMonthlyViews * 0.00004) * 7 * nicheMultiplier);

        // 4. Reels Gifts & Badges
        const giftsTotal = Math.round((totalMonthlyViews / 1000) * 0.10);

        const totalMonthly = sponsorTotal + bonusTotal + affiliateTotal + giftsTotal;
        const totalAnnual = totalMonthly * 12;
        const singleReelVal = Math.round(totalMonthly / reelsCount);

        totalMonthlyEl.textContent = `$${totalMonthly.toLocaleString()} / mo`;
        monthlyViewsEl.textContent = totalMonthlyViews.toLocaleString();
        totalAnnualEl.textContent = `$${totalAnnual.toLocaleString()} / yr`;
        singleValueEl.textContent = `~$${singleReelVal.toLocaleString()}`;

        valSponsor.textContent = `$${sponsorTotal.toLocaleString()}`;
        valBonus.textContent = `$${bonusTotal.toLocaleString()}`;
        valAffiliate.textContent = `$${affiliateTotal.toLocaleString()}`;
        valGifts.textContent = `$${giftsTotal.toLocaleString()}`;
    }

    viewsInput.addEventListener('input', calculateReels);
    countInput.addEventListener('input', calculateReels);
    nicheSelect.addEventListener('change', calculateReels);
    sponsoredInput.addEventListener('input', calculateReels);

    calculateReels();

    const btnSubmit = document.getElementById('btnSubmitTool_f449e586');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculateReels();
        });
    }
    const btnReset = document.getElementById('btnResetTool_f449e586');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calculateReels();
        });
    }
});
</script>
@endpush
@endsection
