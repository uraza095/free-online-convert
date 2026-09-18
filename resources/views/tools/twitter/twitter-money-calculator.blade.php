@extends('layouts.app', ['title' => 'Twitter (X) Money Calculator - Creator Ads Revenue & Sponsorship Earnings', 'platforms' => $platforms])

@section('content')
<style>
    .tmcWrap {
        max-width: 960px;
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
        background: linear-gradient(135deg, rgba(29, 161, 242, 0.12) 0%, rgba(15, 23, 42, 0.08) 100%);
        color: #0284c7;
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

    .tmcGridInputs {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin-bottom: 24px;
    }
    @media(max-width: 768px) {
        .tmcGridInputs { grid-template-columns: 1fr 1fr; }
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
    }
    .tmcInput {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        background: #fff;
        color: #0f172a;
        outline: none;
        transition: all 0.2s;
    }
    .tmcInput:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    /* Hero Banner */
    .tmcHero {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border-radius: 16px;
        padding: 24px;
        color: #fff;
        text-align: center;
        margin-bottom: 22px;
    }
    .tmcHeroVal {
        font-size: 48px;
        font-weight: 800;
        color: #38bdf8;
        line-height: 1.1;
        margin-bottom: 4px;
    }
    .tmcHeroLbl {
        font-size: 13.5px;
        color: #94a3b8;
        font-weight: 600;
    }

    /* Breakdown Grid */
    .tmcBreakdownGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
        margin-bottom: 22px;
    }
    @media(max-width: 768px) {
        .tmcBreakdownGrid { grid-template-columns: 1fr; }
    }
    .tmcBreakCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
    }
    .tmcBreakVal {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .tmcBreakLbl {
        font-size: 11.5px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
    }

    .tmcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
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
        <div class="tmcBadge"><i class="fab fa-x-twitter"></i> Creator Revenue & Payout Forecaster</div>
        <h1 class="tmcTitle">Twitter Money Calculator</h1>
        <p class="tmcSub">Estimate your potential monthly and annual earnings on Twitter (X) across Official Ads Revenue Sharing, sponsored promotional tweets, and paid subscriptions.</p>
    </div>

    <div class="tmcCard">
        <div class="tmcGridInputs">
            <div class="tmcGroup">
                <label class="tmcLabel">Verified Impressions (30 Days)</label>
                <input type="number" id="tmcImpressions" class="tmcInput" value="2500000" min="0">
            </div>

            <div class="tmcGroup">
                <label class="tmcLabel">Total Followers</label>
                <input type="number" id="tmcFollowers" class="tmcInput" value="25000" min="0">
            </div>

            <div class="tmcGroup">
                <label class="tmcLabel">Sponsored Tweets / Month</label>
                <input type="number" id="tmcSponsored" class="tmcInput" value="2" min="0">
            </div>

            <div class="tmcGroup">
                <label class="tmcLabel">Paid Subscribers ($5/mo)</label>
                <input type="number" id="tmcSubscribers" class="tmcInput" value="35" min="0">
            </div>
        </div>

        <div class="tmcHero">
            <div class="tmcHeroVal" id="tmcTotalMonthly">$720 / mo</div>
            <div class="tmcHeroLbl" id="tmcTotalAnnual">Estimated ~$8,640 per year across all revenue streams</div>
        </div>

        <div class="tmcBreakdownGrid">
            <div class="tmcBreakCard">
                <div class="tmcBreakVal" id="tmcAdsShare">$75.00</div>
                <div class="tmcBreakLbl">X Ads Revenue Sharing</div>
            </div>
            <div class="tmcBreakCard">
                <div class="tmcBreakVal" id="tmcSponsorShare">$500.00</div>
                <div class="tmcBreakLbl">Brand Sponsorships</div>
            </div>
            <div class="tmcBreakCard">
                <div class="tmcBreakVal" id="tmcSubShare">$145.00</div>
                <div class="tmcBreakLbl">Paid Subscriptions (Net of fee)</div>
            </div>
        </div>

        <div class="tmcGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> How to Qualify for X Ads Revenue Sharing</h4>
            <ul class="tmcGuideList">
                <li><strong>Eligibility Thresholds:</strong> Be subscribed to X Premium (or Verified Organizations), have at least 500 followers, and accumulate at least <strong>5 Million organic impressions from verified accounts</strong> within the last 3 months.</li>
                <li><strong>Estimated Ads RPM:</strong> Effective payouts average between <strong>$8.00 and $30.00 per million verified organic impressions</strong> (reply ads view rate dependent).</li>
                <li><strong>Highest Monetization Channel:</strong> Direct brand sponsorships and newsletter/product conversions typically generate 5x–10x more revenue than platform ad revenue sharing alone.</li>
            </ul>
        </div>
    </div>

        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_3cb6448a" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-twitter"></i> Calculate Money
            </button>
            <button type="button" id="btnResetTool_3cb6448a" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const impressionsInput = document.getElementById('tmcImpressions');
    const followersInput = document.getElementById('tmcFollowers');
    const sponsoredInput = document.getElementById('tmcSponsored');
    const subscribersInput = document.getElementById('tmcSubscribers');

    const totalMonthlyEl = document.getElementById('tmcTotalMonthly');
    const totalAnnualEl = document.getElementById('tmcTotalAnnual');
    const adsShareEl = document.getElementById('tmcAdsShare');
    const sponsorShareEl = document.getElementById('tmcSponsorShare');
    const subShareEl = document.getElementById('tmcSubShare');

    function calculateRevenue() {
        const imp = Math.max(0, parseFloat(impressionsInput.value) || 0);
        const fol = Math.max(0, parseFloat(followersInput.value) || 0);
        const sp = Math.max(0, parseFloat(sponsoredInput.value) || 0);
        const subs = Math.max(0, parseFloat(subscribersInput.value) || 0);

        // Ads Revenue Share (~$30 per million verified impressions)
        const adsRev = (imp / 1000000) * 30;

        // Sponsored Tweets: approx $10 per 1,000 followers per post (standard creator rate)
        const ratePerSponsor = Math.max(50, (fol / 1000) * 10);
        const sponsorRev = sp * ratePerSponsor;

        // Paid Subscriptions: $5.00/mo minus ~17% app store & platform processing fee -> ~$4.15 net/sub
        const subRev = subs * 4.15;

        const totalMonthly = adsRev + sponsorRev + subRev;
        const totalAnnual = totalMonthly * 12;

        totalMonthlyEl.textContent = `$${Math.round(totalMonthly).toLocaleString()} / mo`;
        totalAnnualEl.textContent = `Estimated ~$${Math.round(totalAnnual).toLocaleString()} per year across all revenue streams`;

        adsShareEl.textContent = `$${adsRev.toFixed(2)}`;
        sponsorShareEl.textContent = `$${sponsorRev.toFixed(2)}`;
        subShareEl.textContent = `$${subRev.toFixed(2)}`;
    }

    [impressionsInput, followersInput, sponsoredInput, subscribersInput].forEach(el => el.addEventListener('input', calculateRevenue));

    calculateRevenue();

    const btnSubmit = document.getElementById('btnSubmitTool_3cb6448a');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculateRevenue();
        });
    }
    const btnReset = document.getElementById('btnResetTool_3cb6448a');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calculateRevenue();
        });
    }
});
</script>
@endpush
@endsection
