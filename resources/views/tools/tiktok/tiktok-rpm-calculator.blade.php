@extends('layouts.app', ['title' => 'TikTok RPM Calculator - Estimate Creator Rewards Program RPM & Payouts', 'platforms' => $platforms])

@section('content')
<style>
    .rpmWrap {
        max-width: 920px;
        margin: 0 auto;
        font-family: inherit;
    }
    .rpmHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .rpmBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(99,102,241,0.12) 0%, rgba(255,0,80,0.12) 100%);
        color: #4f46e5;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .rpmTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .rpmSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .rpmCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }
    .rpmGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .rpmGrid { grid-template-columns: 1fr; }
    }
    .rpmGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .rpmLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        display: flex;
        justify-content: space-between;
    }
    .rpmLabel small {
        color: #64748b;
        font-weight: 500;
    }
    .rpmInput, .rpmSelect {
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
    .rpmInput:focus, .rpmSelect:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79,70,229,0.15);
    }
    .rpmBtn {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #4338ca 0%, #1e1b4b 50%, #ff0050 100%);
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
    .rpmBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(79,70,229,0.25);
    }

    /* Output Section */
    .rpmResultSection {
        margin-top: 24px;
        display: block;
    }
    .rpmSummaryBanner {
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
        .rpmSummaryBanner { grid-template-columns: 1fr; text-align: center; }
    }
    .rpmSummaryItem {
        padding: 12px;
        background: rgba(255,255,255,0.06);
        border-radius: 12px;
        border: 1px solid rgba(255,255,255,0.1);
    }
    .rpmSummaryLabel {
        font-size: 12px;
        font-weight: 700;
        color: #c7d2fe;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .rpmSummaryValue {
        font-size: 32px;
        font-weight: 900;
        color: #ffffff;
        line-height: 1.1;
    }
    .rpmSummarySub {
        font-size: 12px;
        color: #cbd5e1;
        margin-top: 4px;
    }

    .rpmStatsGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .rpmStatsGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .rpmStatCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        text-align: center;
    }
    .rpmStatTitle {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .rpmStatVal {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
    }
    .rpmStatDesc {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 2px;
    }

    .rpmGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
    }
    .rpmGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .rpmGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="rpmWrap">
    <div class="rpmHeader">
        <div class="rpmBadge"><i class="fas fa-money-bill-wave"></i> TikTok Creator Rewards Program</div>
        <h1 class="rpmTitle">TikTok RPM Calculator</h1>
        <p class="rpmSub">Calculate your Revenue Per Mille (RPM) and estimate Creator Rewards Program payouts based on qualified 1-minute+ views, viewer geography, and content niche.</p>
    </div>

    <div class="rpmCard">
        <div class="rpmGrid">
            <div class="rpmGroup">
                <label class="rpmLabel">
                    <span><i class="fas fa-eye"></i> Total Monthly Video Views</span>
                </label>
                <input type="number" id="rpmViews" class="rpmInput" placeholder="Total views" value="500000" min="1000">
            </div>

            <div class="rpmGroup">
                <label class="rpmLabel">
                    <span><i class="fas fa-check-circle"></i> Qualified Views % (&gt;1 min &amp; FYP)</span>
                    <small>Avg: 30% - 60%</small>
                </label>
                <input type="number" id="rpmQualifiedRate" class="rpmInput" placeholder="Qualified %" value="45" min="5" max="100">
            </div>

            <div class="rpmGroup">
                <label class="rpmLabel">
                    <span><i class="fas fa-globe"></i> Primary Audience Region</span>
                </label>
                <select id="rpmRegion" class="rpmSelect">
                    <option value="tier1_us" selected>Tier 1 - US, UK, Canada, Australia ($0.60 - $1.40)</option>
                    <option value="tier1_eu">Tier 1 - Germany, France, Nordics ($0.45 - $0.90)</option>
                    <option value="tier2">Tier 2 - Southern / Eastern Europe, LATAM ($0.15 - $0.40)</option>
                    <option value="tier3">Tier 3 - South Asia, Southeast Asia, Africa ($0.03 - $0.15)</option>
                    <option value="global">Mixed Global Audience ($0.25 - $0.50)</option>
                </select>
            </div>

            <div class="rpmGroup">
                <label class="rpmLabel">
                    <span><i class="fas fa-layer-group"></i> Content Category / Niche</span>
                </label>
                <select id="rpmNiche" class="rpmSelect">
                    <option value="finance">Finance, Business & Investing (Highest)</option>
                    <option value="tech" selected>Tech, AI, Software & How-To</option>
                    <option value="education">Educational, History & Science</option>
                    <option value="lifestyle">Lifestyle, Vlogs & Fitness</option>
                    <option value="gaming">Gaming & Streaming</option>
                    <option value="entertainment">Comedy, Memes & Entertainment</option>
                </select>
            </div>

            <div class="rpmGroup">
                <label class="rpmLabel">
                    <span><i class="fas fa-hourglass-half"></i> Average Watch Duration %</span>
                    <small>Boosts RPM rate</small>
                </label>
                <input type="number" id="rpmWatchPercent" class="rpmInput" placeholder="Watch %" value="65" min="10" max="100">
            </div>

            <div class="rpmGroup">
                <label class="rpmLabel">
                    <span><i class="fas fa-video"></i> Videos per Month</span>
                </label>
                <input type="number" id="rpmVideos" class="rpmInput" placeholder="Videos" value="20" min="1">
            </div>
        </div>

        <button id="rpmCalcBtn" class="rpmBtn">
            <i class="fas fa-calculator"></i> Calculate TikTok RPM & Monthly Payout
        </button>

        <div id="rpmResultSection" class="rpmResultSection">
            <div class="rpmSummaryBanner">
                <div class="rpmSummaryItem">
                    <div class="rpmSummaryLabel">Estimated Effective RPM</div>
                    <div id="rpmDisplay" class="rpmSummaryValue">$0.85</div>
                    <div class="rpmSummarySub">Per 1,000 qualified 1-minute+ views</div>
                </div>

                <div class="rpmSummaryItem">
                    <div class="rpmSummaryLabel">Monthly Creator Rewards Income</div>
                    <div id="rpmMonthlyIncome" class="rpmSummaryValue">$191.25</div>
                    <div class="rpmSummarySub">Net payout based on 225,000 qualified views</div>
                </div>
            </div>

            <div class="rpmStatsGrid">
                <div class="rpmStatCard">
                    <div class="rpmStatTitle">Qualified Views</div>
                    <div id="rpmQualifiedViews" class="rpmStatVal">225,000</div>
                    <div class="rpmStatDesc">Eligible for monetization</div>
                </div>

                <div class="rpmStatCard">
                    <div class="rpmStatTitle">Per Video Average</div>
                    <div id="rpmPerVideo" class="rpmStatVal">$9.56</div>
                    <div class="rpmStatDesc">Avg payout per 1m+ video</div>
                </div>

                <div class="rpmStatCard">
                    <div class="rpmStatTitle">Raw RPM (All Views)</div>
                    <div id="rpmRawRpm" class="rpmStatVal">$0.38</div>
                    <div class="rpmStatDesc">Revenue / Total views</div>
                </div>

                <div class="rpmStatCard">
                    <div class="rpmStatTitle">Annual Projected</div>
                    <div id="rpmAnnualIncome" class="rpmStatVal">$2,295.00</div>
                    <div class="rpmStatDesc">12-month projection</div>
                </div>
            </div>

            <div class="rpmGuideBox">
                <h4><i class="fas fa-circle-info" style="color: #4f46e5;"></i> Key Factors That Determine TikTok RPM</h4>
                <ul class="rpmGuideList">
                    <li><strong>1-Minute+ Rule:</strong> Under the TikTok Creator Rewards Program (formerly Creativity Program Beta), only videos longer than 60 seconds are eligible for RPM rewards.</li>
                    <li><strong>Qualified Views Criteria:</strong> Views only qualify when watched for at least 5 seconds on the For You Feed, and duplicate views from the same user within 24 hours are excluded.</li>
                    <li><strong>Viewer Geography Impact:</strong> US, UK, and Tier-1 audiences command RPMs 4x to 10x higher than developing markets due to advertiser bidding density.</li>
                    <li><strong>Search Value Metric:</strong> Videos that rank for searched keywords on TikTok gain an automatic RPM multiplier bonus.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const regionBaseRpm = {
        'tier1_us': 0.85,
        'tier1_eu': 0.65,
        'tier2': 0.25,
        'tier3': 0.08,
        'global': 0.35
    };

    const nicheMultiplier = {
        'finance': 1.45,
        'tech': 1.25,
        'education': 1.10,
        'lifestyle': 0.95,
        'gaming': 0.85,
        'entertainment': 0.75
    };

    function calculateRpm() {
        const totalViews = parseFloat(document.getElementById('rpmViews').value) || 0;
        const qualifiedRate = (parseFloat(document.getElementById('rpmQualifiedRate').value) || 0) / 100;
        const region = document.getElementById('rpmRegion').value;
        const niche = document.getElementById('rpmNiche').value;
        const watchPercent = (parseFloat(document.getElementById('rpmWatchPercent').value) || 50) / 100;
        const videos = Math.max(1, parseFloat(document.getElementById('rpmVideos').value) || 1);

        const base = regionBaseRpm[region] || 0.50;
        const nicheMult = nicheMultiplier[niche] || 1.0;
        const watchMult = 0.7 + (watchPercent * 0.6); // 0.7x to 1.3x based on watch retention

        const calculatedRpm = base * nicheMult * watchMult;
        const qualifiedViews = Math.round(totalViews * qualifiedRate);
        const monthlyEarnings = (qualifiedViews / 1000) * calculatedRpm;
        const perVideo = monthlyEarnings / videos;
        const rawRpm = totalViews > 0 ? (monthlyEarnings / (totalViews / 1000)) : 0;
        const annual = monthlyEarnings * 12;

        const fmt = (num) => '$' + num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

        document.getElementById('rpmDisplay').textContent = fmt(calculatedRpm);
        document.getElementById('rpmMonthlyIncome').textContent = fmt(monthlyEarnings);
        document.getElementById('rpmQualifiedViews').textContent = qualifiedViews.toLocaleString();
        document.getElementById('rpmPerVideo').textContent = fmt(perVideo);
        document.getElementById('rpmRawRpm').textContent = fmt(rawRpm);
        document.getElementById('rpmAnnualIncome').textContent = fmt(annual);
    }

    document.getElementById('rpmCalcBtn').addEventListener('click', calculateRpm);
    calculateRpm();
});
</script>
@endpush
@endsection
