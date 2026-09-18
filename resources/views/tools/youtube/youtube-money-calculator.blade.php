@extends('layouts.app', ['title' => 'YouTube Money Calculator - Total Channel Income & Revenue Streams', 'platforms' => $platforms])

@section('content')
<style>
    .ymcWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ymcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ymcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(255,0,0,0.12) 0%, rgba(200,0,0,0.08) 100%);
        color: #ff0000;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .ymcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ymcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ymcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Sliders / Inputs Grid */
    .ymcInputsGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 18px;
        margin-bottom: 24px;
    }
    @media(max-width: 768px) {
        .ymcInputsGrid { grid-template-columns: 1fr; }
    }
    .ymcInputGroup {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .ymcInputHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .ymcInputLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .ymcInputValue {
        font-size: 14px;
        font-weight: 800;
        color: #ff0000;
    }
    .ymcSlider {
        width: 100%;
        accent-color: #ff0000;
        cursor: pointer;
    }

    /* Highlights Dashboard */
    .ymcHighlightsGrid {
        display: grid;
        grid-template-columns: 1.2fr 1fr 1fr;
        gap: 16px;
        margin: 24px 0;
    }
    @media(max-width: 768px) {
        .ymcHighlightsGrid { grid-template-columns: 1fr; }
    }
    .ymcHighlightCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
    }
    .ymcHighlightMain {
        font-size: 38px;
        font-weight: 900;
        line-height: 1;
        margin-bottom: 6px;
        color: #16a34a;
    }
    .ymcHighlightLabel {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
    }
    .ymcHighlightDesc {
        font-size: 12px;
        color: #475569;
        margin-top: 6px;
    }

    /* Revenue Stream Breakdown */
    .ymcStreamBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .ymcStreamTitle {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .ymcStreamsGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
    }
    @media(max-width: 860px) {
        .ymcStreamsGrid { grid-template-columns: repeat(2, 1fr); }
    }
    @media(max-width: 500px) {
        .ymcStreamsGrid { grid-template-columns: 1fr; }
    }
    .ymcStreamItem {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 14px;
        text-align: center;
    }
    .ymcStreamVal {
        font-size: 18px;
        font-weight: 900;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .ymcStreamLabel {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
    }

    .ymcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .ymcGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ymcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ymcWrap">
    <div class="ymcHeader">
        <div class="ymcBadge"><i class="fab fa-youtube"></i> Full Multi-Stream Creator Revenue Model</div>
        <h1 class="ymcTitle">YouTube Money Calculator</h1>
        <p class="ymcSub">Forecast total YouTube channel revenue across all monetization channels: AdSense RPM, Brand Sponsorship Deals, Affiliate Marketing, and Channel Memberships.</p>
    </div>

    <div class="ymcCard">
        <!-- Interactive Controls -->
        <div class="ymcInputsGrid">
            <div class="ymcInputGroup">
                <div class="ymcInputHeader">
                    <span class="ymcInputLabel">Daily Video Views</span>
                    <span class="ymcInputValue" id="valDailyViews">10,000</span>
                </div>
                <input type="range" id="slideViews" class="ymcSlider" min="1000" max="500000" step="1000" value="10000">
            </div>

            <div class="ymcInputGroup">
                <div class="ymcInputHeader">
                    <span class="ymcInputLabel">AdSense RPM Rate ($)</span>
                    <span class="ymcInputValue" id="valRpm">$5.50</span>
                </div>
                <input type="range" id="slideRpm" class="ymcSlider" min="0.5" max="25" step="0.5" value="5.5">
            </div>

            <div class="ymcInputGroup">
                <div class="ymcInputHeader">
                    <span class="ymcInputLabel">Sponsored Videos / Month</span>
                    <span class="ymcInputValue" id="valSponsors">2 Deals</span>
                </div>
                <input type="range" id="slideSponsors" class="ymcSlider" min="0" max="10" step="1" value="2">
            </div>

            <div class="ymcInputGroup">
                <div class="ymcInputHeader">
                    <span class="ymcInputLabel">Avg. Sponsor Fee ($)</span>
                    <span class="ymcInputValue" id="valSponsorFee">$1,200</span>
                </div>
                <input type="range" id="slideSponsorFee" class="ymcSlider" min="100" max="15000" step="100" value="1200">
            </div>
        </div>

        <!-- Overall Score Dashboard -->
        <div class="ymcHighlightsGrid">
            <div class="ymcHighlightCard">
                <div class="ymcHighlightMain" id="ymcTotalMonthly">$4,050.00</div>
                <div class="ymcHighlightLabel">Estimated Monthly Income</div>
                <div class="ymcHighlightDesc">Combined total across all revenue streams</div>
            </div>

            <div class="ymcHighlightCard">
                <div class="ymcHighlightMain" style="color: #2563eb;" id="ymcTotalYearly">$48,600.00</div>
                <div class="ymcHighlightLabel">Projected Annual Earnings</div>
                <div class="ymcHighlightDesc">Estimated 12-month run rate</div>
            </div>

            <div class="ymcHighlightCard">
                <div class="ymcHighlightMain" style="color: #0f172a;" id="ymcDailyRun">$135.00</div>
                <div class="ymcHighlightLabel">Daily Creator Earnings</div>
                <div class="ymcHighlightDesc">Average revenue generated per day</div>
            </div>
        </div>

        <!-- Revenue Streams Breakdown -->
        <div class="ymcStreamBox">
            <div class="ymcStreamTitle"><i class="fas fa-layer-group" style="color: #ff0000;"></i> Monthly Income Stream Breakdown</div>
            <div class="ymcStreamsGrid">
                <div class="ymcStreamItem">
                    <div class="ymcStreamVal" id="streamAds">$1,650.00</div>
                    <div class="ymcStreamLabel">YouTube AdSense</div>
                </div>

                <div class="ymcStreamItem">
                    <div class="ymcStreamVal" id="streamSponsors">$2,400.00</div>
                    <div class="ymcStreamLabel">Brand Integrations</div>
                </div>

                <div class="ymcStreamItem">
                    <div class="ymcStreamVal" id="streamAffiliate">$350.00</div>
                    <div class="ymcStreamLabel">Affiliate Commissions</div>
                </div>

                <div class="ymcStreamItem">
                    <div class="ymcStreamVal" id="streamMembers">$250.00</div>
                    <div class="ymcStreamLabel">Channel Memberships</div>
                </div>
            </div>
        </div>

        <div class="ymcGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #ff0000;"></i> The 4 Core Monetization Pillars of Top Creators</h4>
            <ul class="ymcGuideList">
                <li><strong>AdSense is Only 30-40% of Total Income:</strong> Top creators build diversified revenue models where sponsorships, courses, affiliate links, and digital products generate 2x–3x their AdSense payout.</li>
                <li><strong>Sponsorship Pricing Formula:</strong> Standard brand integrations range from <strong>$20 to $45 CPM per dedicated video</strong> based on audience buying power and niche relevance.</li>
            </ul>
        </div>
    </div>

        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_14427aa5" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(220, 38, 38, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-youtube"></i> Calculate Money
            </button>
            <button type="button" id="btnResetTool_14427aa5" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const slideViews = document.getElementById('slideViews');
    const slideRpm = document.getElementById('slideRpm');
    const slideSponsors = document.getElementById('slideSponsors');
    const slideSponsorFee = document.getElementById('slideSponsorFee');

    const valDailyViews = document.getElementById('valDailyViews');
    const valRpm = document.getElementById('valRpm');
    const valSponsors = document.getElementById('valSponsors');
    const valSponsorFee = document.getElementById('valSponsorFee');

    const totalMonthlyEl = document.getElementById('ymcTotalMonthly');
    const totalYearlyEl = document.getElementById('ymcTotalYearly');
    const dailyRunEl = document.getElementById('ymcDailyRun');

    const streamAdsEl = document.getElementById('streamAds');
    const streamSponsorsEl = document.getElementById('streamSponsors');
    const streamAffiliateEl = document.getElementById('streamAffiliate');
    const streamMembersEl = document.getElementById('streamMembers');

    function updateMoney() {
        const dailyViews = parseFloat(slideViews.value);
        const rpm = parseFloat(slideRpm.value);
        const sponsors = parseFloat(slideSponsors.value);
        const sponsorFee = parseFloat(slideSponsorFee.value);

        valDailyViews.textContent = dailyViews.toLocaleString();
        valRpm.textContent = `$${rpm.toFixed(2)}`;
        valSponsors.textContent = `${sponsors} ${sponsors === 1 ? 'Deal' : 'Deals'}`;
        valSponsorFee.textContent = `$${sponsorFee.toLocaleString()}`;

        // Monthly AdSense
        const monthlyViews = dailyViews * 30;
        const monthlyAds = (monthlyViews / 1000) * rpm;

        // Sponsorships
        const monthlySponsors = sponsors * sponsorFee;

        // Estimated Affiliate (approx 10% of AdSense for tech/finance)
        const monthlyAffiliate = Math.round(monthlyAds * 0.15);

        // Memberships (approx $0.50 per 1k views)
        const monthlyMembers = Math.round((monthlyViews / 1000) * 0.60);

        const totalMonthly = monthlyAds + monthlySponsors + monthlyAffiliate + monthlyMembers;
        const totalYearly = totalMonthly * 12;
        const dailyRun = totalMonthly / 30;

        totalMonthlyEl.textContent = `$${totalMonthly.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
        totalYearlyEl.textContent = `$${totalYearly.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
        dailyRunEl.textContent = `$${dailyRun.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;

        streamAdsEl.textContent = `$${monthlyAds.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
        streamSponsorsEl.textContent = `$${monthlySponsors.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
        streamAffiliateEl.textContent = `$${monthlyAffiliate.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
        streamMembersEl.textContent = `$${monthlyMembers.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
    }

    slideViews.addEventListener('input', updateMoney);
    slideRpm.addEventListener('input', updateMoney);
    slideSponsors.addEventListener('input', updateMoney);
    slideSponsorFee.addEventListener('input', updateMoney);

    updateMoney();

    const btnSubmit = document.getElementById('btnSubmitTool_14427aa5');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            updateMoney();
        });
    }
    const btnReset = document.getElementById('btnResetTool_14427aa5');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            updateMoney();
        });
    }
});
</script>
@endpush
@endsection
