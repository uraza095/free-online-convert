@extends('layouts.app', ['title' => 'Instagram Earnings Calculator - Multi-Stream Creator Revenue Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .iecWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .iecHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .iecBadge {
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
    .iecTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .iecSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .iecCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .iecLayout {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 24px;
    }
    @media(max-width: 860px) {
        .iecLayout { grid-template-columns: 1fr; }
    }

    .iecGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .iecGrid { grid-template-columns: 1fr; }
    }
    .iecGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .iecGroupFull {
        grid-column: 1 / -1;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .iecLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .iecInput, .iecSelect {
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
    .iecInput:focus, .iecSelect:focus {
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16,185,129,0.15);
    }

    /* Right Showcase Earnings Card */
    .iecEarningsBox {
        background: linear-gradient(135deg, #0f172a 0%, #064e3b 50%, #047857 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 24px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .iecEarningsHead {
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        color: #6ee7b7;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .iecBigIncome {
        font-size: 38px;
        font-weight: 900;
        color: #ffffff;
        margin-bottom: 16px;
    }
    .iecStreamList {
        display: flex;
        flex-direction: column;
        gap: 10px;
        border-top: 1px solid rgba(255,255,255,0.15);
        padding-top: 16px;
        margin-bottom: 16px;
    }
    .iecStreamRow {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
    }
    .iecStreamLabel {
        color: #cbd5e1;
    }
    .iecStreamVal {
        font-weight: 800;
        color: #ffffff;
    }
    .iecRevenueTierTag {
        background: rgba(255,255,255,0.12);
        color: #a7f3d0;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        text-align: center;
    }

    /* 5 Revenue Stream Cards */
    .iecStreamGrid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 10px;
        margin-top: 24px;
    }
    @media(max-width: 900px) {
        .iecStreamGrid { grid-template-columns: repeat(3, 1fr); }
    }
    @media(max-width: 600px) {
        .iecStreamGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .iecStreamCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        text-align: center;
        transition: all 0.15s;
    }
    .iecStreamCard:hover {
        background: #ffffff;
        border-color: #059669;
        box-shadow: 0 4px 12px rgba(16,185,129,0.1);
        transform: translateY(-2px);
    }
    .iecStreamIcon {
        font-size: 18px;
        color: #059669;
        margin-bottom: 4px;
    }
    .iecStreamTitle {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .iecStreamPrice {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
    }

    .iecGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .iecGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .iecGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="iecWrap">
    <div class="iecHeader">
        <div class="iecBadge"><i class="fas fa-sack-dollar"></i> 5-Stream Full Creator Monetization</div>
        <h1 class="iecTitle">Instagram Earnings Calculator</h1>
        <p class="iecSub">Calculate your total monthly and annual Instagram income across 5 diversified revenue channels: Brand Deals, Affiliate Commissions, IG Subscriptions, Digital Products, and Badges.</p>
    </div>

    <div class="iecCard">
        <div class="iecLayout">
            <div>
                <div class="iecGrid">
                    <div class="iecGroup">
                        <label class="iecLabel">Total Followers</label>
                        <input type="number" id="iecFollowers" class="iecInput" placeholder="e.g. 35000" value="35000" min="500" step="500">
                    </div>

                    <div class="iecGroup">
                        <label class="iecLabel">Avg. Monthly Post Views (Reach)</label>
                        <input type="number" id="iecViews" class="iecInput" placeholder="e.g. 150000" value="150000" min="1000" step="5000">
                    </div>

                    <div class="iecGroup">
                        <label class="iecLabel">Content Niche / Category</label>
                        <select id="iecNiche" class="iecSelect">
                            <option value="1.5">Personal Finance & Business ($$$$)</option>
                            <option value="1.3">Tech & AI Tools</option>
                            <option value="1.2">Beauty, Skincare & Wellness</option>
                            <option value="1.1">Fitness & Coaching</option>
                            <option value="1.0" selected>Lifestyle, Travel & Food (Standard)</option>
                            <option value="0.85">Comedy, Entertainment & Memes</option>
                        </select>
                    </div>

                    <div class="iecGroup">
                        <label class="iecLabel">Brand Deals / Month</label>
                        <input type="number" id="iecBrandDeals" class="iecInput" value="2" min="0" max="20">
                    </div>

                    <div class="iecGroup">
                        <label class="iecLabel">Active IG Subscribers (Paid)</label>
                        <input type="number" id="iecSubscribers" class="iecInput" placeholder="e.g. 45" value="45" min="0" max="10000">
                    </div>

                    <div class="iecGroup">
                        <label class="iecLabel">Monthly Digital Product Sales</label>
                        <input type="number" id="iecDigitalSales" class="iecInput" placeholder="e.g. 20" value="20" min="0">
                    </div>
                </div>
            </div>

            <!-- Revenue Summary Box -->
            <div>
                <div class="iecEarningsBox">
                    <div>
                        <div class="iecEarningsHead">Total Est. Monthly Income</div>
                        <div id="iecTotalMonthly" class="iecBigIncome">$2,145 / mo</div>

                        <div class="iecStreamList">
                            <div class="iecStreamRow">
                                <span class="iecStreamLabel">Est. Annual Revenue:</span>
                                <span id="iecTotalAnnual" class="iecStreamVal">$25,740 / yr</span>
                            </div>
                            <div class="iecStreamRow">
                                <span class="iecStreamLabel">Brand Deals Share:</span>
                                <span id="iecBrandShare" class="iecStreamVal">48%</span>
                            </div>
                            <div class="iecStreamRow">
                                <span class="iecStreamLabel">Passive / Products Share:</span>
                                <span id="iecPassiveShare" class="iecStreamVal">52%</span>
                            </div>
                        </div>
                    </div>

                    <div id="iecStatusTag" class="iecRevenueTierTag">💎 High-Diversification Monetization</div>
                </div>
            </div>
        </div>

        <!-- 5-Stream Breakdown Grid -->
        <div class="iecStreamGrid">
            <div class="iecStreamCard">
                <div class="iecStreamIcon"><i class="fas fa-handshake"></i></div>
                <div class="iecStreamTitle">Brand Deals</div>
                <div id="iecValBrand" class="iecStreamPrice">$1,050</div>
            </div>

            <div class="iecStreamCard">
                <div class="iecStreamIcon"><i class="fas fa-store"></i></div>
                <div class="iecStreamTitle">Digital Products</div>
                <div id="iecValDigital" class="iecStreamPrice">$580</div>
            </div>

            <div class="iecStreamCard">
                <div class="iecStreamIcon"><i class="fas fa-star"></i></div>
                <div class="iecStreamTitle">IG Subscriptions</div>
                <div id="iecValSubs" class="iecStreamPrice">$225</div>
            </div>

            <div class="iecStreamCard">
                <div class="iecStreamIcon"><i class="fas fa-link"></i></div>
                <div class="iecStreamTitle">Affiliate Links</div>
                <div id="iecValAffiliate" class="iecStreamPrice">$210</div>
            </div>

            <div class="iecStreamCard">
                <div class="iecStreamIcon"><i class="fas fa-gift"></i></div>
                <div class="iecStreamTitle">Live Badges</div>
                <div id="iecValGifts" class="iecStreamPrice">$80</div>
            </div>
        </div>

        <div class="iecGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #059669;"></i> The 5 Diversified Instagram Income Streams</h4>
            <ul class="iecGuideList">
                <li><strong>Brand Sponsorships:</strong> Flat fee payments for dedicated Reels, Stories, or Carousel placements.</li>
                <li><strong>Digital Products & Links in Bio:</strong> E-books, presets, templates, or consulting ($25–$99/unit) converting 0.5%–1% of your active audience.</li>
                <li><strong>Instagram Subscriptions:</strong> Direct recurring monthly supporter income ($4.99/mo) with subscriber-exclusive Stories, Reels, and broadcast channels.</li>
                <li><strong>Affiliate Marketing:</strong> Commission percentages (10%–30%) earned by sharing trackable Amazon, LTK, or brand promo codes in Stories.</li>
            </ul>
        </div>
    </div>

        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_575b4388" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(236, 72, 153, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-instagram"></i> Calculate Earnings
            </button>
            <button type="button" id="btnResetTool_575b4388" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const followersInput = document.getElementById('iecFollowers');
    const viewsInput = document.getElementById('iecViews');
    const nicheSelect = document.getElementById('iecNiche');
    const brandDealsInput = document.getElementById('iecBrandDeals');
    const subsInput = document.getElementById('iecSubscribers');
    const digitalSalesInput = document.getElementById('iecDigitalSales');

    const totalMonthlyEl = document.getElementById('iecTotalMonthly');
    const totalAnnualEl = document.getElementById('iecTotalAnnual');
    const brandShareEl = document.getElementById('iecBrandShare');
    const passiveShareEl = document.getElementById('iecPassiveShare');

    const valBrand = document.getElementById('iecValBrand');
    const valDigital = document.getElementById('iecValDigital');
    const valSubs = document.getElementById('iecValSubs');
    const valAffiliate = document.getElementById('iecValAffiliate');
    const valGifts = document.getElementById('iecValGifts');

    function calculateStreams() {
        const followers = Math.max(100, parseInt(followersInput.value) || 10000);
        const views = Math.max(500, parseInt(viewsInput.value) || 50000);
        const nicheMultiplier = parseFloat(nicheSelect.value) || 1.0;
        const brandDealsCount = Math.max(0, parseInt(brandDealsInput.value) || 0);
        const subsCount = Math.max(0, parseInt(subsInput.value) || 0);
        const digitalSalesCount = Math.max(0, parseInt(digitalSalesInput.value) || 0);

        // 1. Brand Deals: $100 per 10k followers * niche * count * 1.25 (Reels avg)
        const brandPerPost = Math.round((followers / 10000) * 100 * nicheMultiplier * 1.25);
        const brandTotal = brandPerPost * brandDealsCount;

        // 2. Digital Products: $29 avg price point
        const digitalTotal = digitalSalesCount * 29;

        // 3. Subscriptions: $4.99/mo avg
        const subsTotal = Math.round(subsCount * 4.99);

        // 4. Affiliate Links: 0.15% conversion on monthly reach, avg $7 commission
        const affiliateTotal = Math.round((views * 0.0002) * 7 * nicheMultiplier);

        // 5. Live Badges & Gifts: 0.05% of followers supporting ~$4
        const giftsTotal = Math.round((followers * 0.0005) * 4);

        const totalMonthly = brandTotal + digitalTotal + subsTotal + affiliateTotal + giftsTotal;
        const totalAnnual = totalMonthly * 12;

        totalMonthlyEl.textContent = `$${totalMonthly.toLocaleString()} / mo`;
        totalAnnualEl.textContent = `$${totalAnnual.toLocaleString()} / yr`;

        const brandShare = totalMonthly > 0 ? Math.round((brandTotal / totalMonthly) * 100) : 0;
        const passiveShare = 100 - brandShare;

        brandShareEl.textContent = `${brandShare}%`;
        passiveShareEl.textContent = `${passiveShare}%`;

        valBrand.textContent = `$${brandTotal.toLocaleString()}`;
        valDigital.textContent = `$${digitalTotal.toLocaleString()}`;
        valSubs.textContent = `$${subsTotal.toLocaleString()}`;
        valAffiliate.textContent = `$${affiliateTotal.toLocaleString()}`;
        valGifts.textContent = `$${giftsTotal.toLocaleString()}`;
    }

    followersInput.addEventListener('input', calculateStreams);
    viewsInput.addEventListener('input', calculateStreams);
    nicheSelect.addEventListener('change', calculateStreams);
    brandDealsInput.addEventListener('input', calculateStreams);
    subsInput.addEventListener('input', calculateStreams);
    digitalSalesInput.addEventListener('input', calculateStreams);

    calculateStreams();

    const btnSubmit = document.getElementById('btnSubmitTool_575b4388');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculateStreams();
        });
    }
    const btnReset = document.getElementById('btnResetTool_575b4388');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calculateStreams();
        });
    }
});
</script>
@endpush
@endsection
