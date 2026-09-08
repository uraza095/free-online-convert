@extends('layouts.app', ['title' => 'TikTok Live Earnings Calculator - Estimate TikTok Stream Revenue & Diamond Payouts', 'platforms' => $platforms])

@section('content')
<style>
    .leWrap {
        max-width: 920px;
        margin: 0 auto;
        font-family: inherit;
    }
    .leHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .leBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(239,68,68,0.12) 0%, rgba(255,0,80,0.12) 100%);
        color: #dc2626;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .leTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .leSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .leCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }
    .leGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .leGrid { grid-template-columns: 1fr; }
    }
    .leGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .leLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        display: flex;
        justify-content: space-between;
    }
    .leLabel small {
        color: #64748b;
        font-weight: 500;
    }
    .leInput, .leSelect {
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
    .leInput:focus, .leSelect:focus {
        border-color: #ef4444;
        box-shadow: 0 0 0 3px rgba(239,68,68,0.15);
    }
    .leBtn {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #dc2626 0%, #991b1b 50%, #0f172a 100%);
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
    .leBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(239,68,68,0.25);
    }

    /* Output Section */
    .leResultSection {
        margin-top: 24px;
        display: block;
    }
    .leSummaryBanner {
        background: linear-gradient(135deg, #881337 0%, #0f172a 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 24px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .leSummaryBanner { grid-template-columns: 1fr; text-align: center; }
    }
    .leSummaryItem {
        padding: 12px;
        background: rgba(255,255,255,0.06);
        border-radius: 12px;
        border: 1px solid rgba(255,255,255,0.1);
    }
    .leSummaryLabel {
        font-size: 12px;
        font-weight: 700;
        color: #fecdd3;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .leSummaryValue {
        font-size: 32px;
        font-weight: 900;
        color: #ffffff;
        line-height: 1.1;
    }
    .leSummarySub {
        font-size: 12px;
        color: #cbd5e1;
        margin-top: 4px;
    }

    .leStatsGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .leStatsGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .leStatCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        text-align: center;
    }
    .leStatTitle {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .leStatVal {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
    }
    .leStatDesc {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 2px;
    }

    .leGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
    }
    .leGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .leGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="leWrap">
    <div class="leHeader">
        <div class="leBadge"><i class="fas fa-tower-broadcast"></i> TikTok Live Stream Income</div>
        <h1 class="leTitle">TikTok Live Earnings Calculator</h1>
        <p class="leSub">Project your potential earnings from TikTok Live streams including virtual gifts, viewer diamonds, creator subscriptions, and LIVE battle bonuses.</p>
    </div>

    <div class="leCard">
        <div class="leGrid">
            <div class="leGroup">
                <label class="leLabel">
                    <span><i class="fas fa-users"></i> Average Live Viewers</span>
                    <small>Concurrent CCV</small>
                </label>
                <input type="number" id="leViewers" class="leInput" placeholder="e.g. 250" value="250" min="10">
            </div>

            <div class="leGroup">
                <label class="leLabel">
                    <span><i class="fas fa-clock"></i> Stream Hours (Per Live)</span>
                </label>
                <input type="number" id="leHoursPerLive" class="leInput" placeholder="Hours" value="2.0" step="0.5" min="0.5" max="24">
            </div>

            <div class="leGroup">
                <label class="leLabel">
                    <span><i class="fas fa-calendar-days"></i> Live Streams per Month</span>
                </label>
                <input type="number" id="leStreamsPerMonth" class="leInput" placeholder="Streams/month" value="12" min="1">
            </div>

            <div class="leGroup">
                <label class="leLabel">
                    <span><i class="fas fa-hand-holding-heart"></i> Gift Gifter Ratio %</span>
                    <small>Avg: 3% - 8%</small>
                </label>
                <input type="number" id="leGifterRate" class="leInput" placeholder="Gifter %" value="5.0" step="0.5" min="0.5" max="50">
            </div>

            <div class="leGroup">
                <label class="leLabel">
                    <span><i class="fas fa-gem"></i> Avg Coins per Gifter/Hour</span>
                    <small>Avg: 100 - 500</small>
                </label>
                <input type="number" id="leCoinsPerGifter" class="leInput" placeholder="Coins/hour" value="200" min="10">
            </div>

            <div class="leGroup">
                <label class="leLabel">
                    <span><i class="fas fa-star"></i> Active LIVE Subscribers</span>
                    <small>~$2.99 net/sub</small>
                </label>
                <input type="number" id="leSubscribers" class="leInput" placeholder="Active subs" value="25" min="0">
            </div>
        </div>

        <button id="leCalcBtn" class="leBtn">
            <i class="fas fa-calculator"></i> Calculate TikTok LIVE Income & Projections
        </button>

        <div id="leResultSection" class="leResultSection">
            <div class="leSummaryBanner">
                <div class="leSummaryItem">
                    <div class="leSummaryLabel">Estimated Monthly LIVE Income</div>
                    <div id="leMonthlyTotal" class="leSummaryValue">$374.75</div>
                    <div class="leSummarySub">Gifts ($300.00) + Subscriptions ($74.75)</div>
                </div>

                <div class="leSummaryItem">
                    <div class="leSummaryLabel">Hourly Earnings Rate</div>
                    <div id="leHourlyRate" class="leSummaryValue">$15.61 / hr</div>
                    <div class="leSummarySub">Effective return per stream hour</div>
                </div>
            </div>

            <div class="leStatsGrid">
                <div class="leStatCard">
                    <div class="leStatTitle">Per Stream Earnings</div>
                    <div id="lePerStream" class="leStatVal">$31.23</div>
                    <div class="leStatDesc">Avg payout per session</div>
                </div>

                <div class="leStatCard">
                    <div class="leStatTitle">Monthly Diamonds</div>
                    <div id="leMonthlyDiamonds" class="leStatVal">60,000</div>
                    <div class="leStatDesc">From live virtual gifts</div>
                </div>

                <div class="leStatCard">
                    <div class="leStatTitle">Subscription Payout</div>
                    <div id="leSubIncome" class="leStatVal">$74.75 / mo</div>
                    <div class="leStatDesc">Recurring monthly subs</div>
                </div>

                <div class="leStatCard">
                    <div class="leStatTitle">Annual Projected</div>
                    <div id="leAnnualTotal" class="leStatVal">$4,497.00</div>
                    <div class="leStatDesc">12-month projection</div>
                </div>
            </div>

            <div class="leGuideBox">
                <h4><i class="fas fa-lightbulb" style="color: #dc2626;"></i> Proven Strategies to Maximize TikTok LIVE Gifts</h4>
                <ul class="leGuideList">
                    <li><strong>Set a clear LIVE Goal:</strong> Use TikTok's built-in live goal overlay (e.g. 500 Paper Cranes or 1 Galaxy) so viewers have a shared milestone to complete.</li>
                    <li><strong>Participate in LIVE Match Battles (PK Battles):</strong> Daily battles against other creators activate competitive gifting dynamics between both audiences.</li>
                    <li><strong>Acknowledge & shout out every gifter:</strong> Personal shout-outs and on-screen celebrations significantly increase repeat gift frequency.</li>
                    <li><strong>Stream on consistent peak days & times:</strong> Build an appointment viewing habit by scheduling streams 3–4 times per week at regular evening hours.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    function calculateLiveEarnings() {
        const viewers = parseFloat(document.getElementById('leViewers').value) || 0;
        const hoursPerLive = Math.max(0.1, parseFloat(document.getElementById('leHoursPerLive').value) || 0);
        const streamsPerMonth = Math.max(1, parseFloat(document.getElementById('leStreamsPerMonth').value) || 1);
        const gifterRate = (parseFloat(document.getElementById('leGifterRate').value) || 0) / 100;
        const coinsPerGifter = parseFloat(document.getElementById('leCoinsPerGifter').value) || 0;
        const subscribers = parseFloat(document.getElementById('leSubscribers').value) || 0;

        const totalHoursMonthly = hoursPerLive * streamsPerMonth;
        const activeGifters = Math.round(viewers * gifterRate);
        const totalCoinsHourly = activeGifters * coinsPerGifter;
        const totalCoinsPerStream = totalCoinsHourly * hoursPerLive;
        const totalCoinsMonthly = totalCoinsPerStream * streamsPerMonth;

        // 2 Coins = 1 Diamond; 1 Diamond = $0.005 USD
        const totalDiamondsMonthly = Math.round(totalCoinsMonthly / 2);
        const giftEarningsMonthly = totalDiamondsMonthly * 0.005;

        // TikTok LIVE Subscription is typically $5.99/mo with creator taking ~50% ($2.99)
        const subEarningsMonthly = subscribers * 2.99;
        const totalMonthlyEarnings = giftEarningsMonthly + subEarningsMonthly;

        const perStreamEarnings = streamsPerMonth > 0 ? (totalMonthlyEarnings / streamsPerMonth) : 0;
        const hourlyRate = totalHoursMonthly > 0 ? (totalMonthlyEarnings / totalHoursMonthly) : 0;
        const annualTotal = totalMonthlyEarnings * 12;

        const fmt = (num) => '$' + num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

        document.getElementById('leMonthlyTotal').textContent = fmt(totalMonthlyEarnings);
        document.getElementById('leHourlyRate').textContent = fmt(hourlyRate) + ' / hr';
        document.getElementById('lePerStream').textContent = fmt(perStreamEarnings);
        document.getElementById('leMonthlyDiamonds').textContent = totalDiamondsMonthly.toLocaleString();
        document.getElementById('leSubIncome').textContent = fmt(subEarningsMonthly) + ' / mo';
        document.getElementById('leAnnualTotal').textContent = fmt(annualTotal);
    }

    document.getElementById('leCalcBtn').addEventListener('click', calculateLiveEarnings);
    calculateLiveEarnings();
});
</script>
@endpush
@endsection
