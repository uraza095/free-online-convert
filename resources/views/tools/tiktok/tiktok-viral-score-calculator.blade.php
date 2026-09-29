@extends('layouts.app', ['title' => 'TikTok Viral Score Calculator - Predict & Measure Video Virality', 'platforms' => $platforms])

@section('content')
<style>
    .vsWrap {
        max-width: 900px;
        margin: 0 auto;
        font-family: inherit;
    }
    .vsHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .vsBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(255,0,80,0.12) 0%, rgba(0,242,234,0.12) 100%);
        color: #ff0050;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .vsTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .vsSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .vsCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }
    .vsGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 700px) {
        .vsGrid { grid-template-columns: 1fr; }
    }
    .vsGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .vsLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        display: flex;
        justify-content: space-between;
    }
    .vsLabel small {
        color: #64748b;
        font-weight: 500;
    }
    .vsInput, .vsSelect {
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
    .vsInput:focus, .vsSelect:focus {
        border-color: #ff0050;
        box-shadow: 0 0 0 3px rgba(255,0,80,0.1);
    }
    .vsBtn {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #000000 0%, #1e1b4b 50%, #ff0050 100%);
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
    .vsBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(255,0,80,0.25);
    }

    /* Score output section */
    .vsResultSection {
        margin-top: 24px;
        display: block;
    }
    .vsScoreBanner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 24px;
        display: grid;
        grid-template-columns: auto 1fr;
        gap: 24px;
        align-items: center;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .vsScoreBanner { grid-template-columns: 1fr; text-align: center; }
    }
    .vsScoreCircle {
        width: 110px;
        height: 110px;
        border-radius: 50%;
        background: rgba(255,255,255,0.08);
        border: 4px solid #ff0050;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
    }
    .vsScoreNumber {
        font-size: 34px;
        font-weight: 900;
        line-height: 1;
        color: #00f2ea;
    }
    .vsScoreMax {
        font-size: 11px;
        color: #94a3b8;
        font-weight: 700;
        margin-top: 2px;
    }
    .vsScoreDetails h3 {
        margin: 0 0 6px;
        font-size: 20px;
        font-weight: 800;
    }
    .vsScoreDetails p {
        margin: 0;
        color: #cbd5e1;
        font-size: 13.5px;
        line-height: 1.45;
    }

    .vsMetricsGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .vsMetricsGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .vsMetricCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        text-align: center;
    }
    .vsMetricTitle {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .vsMetricVal {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
    }
    .vsMetricStatus {
        font-size: 11px;
        font-weight: 700;
        margin-top: 4px;
    }
    .vsStatusGood { color: #16a34a; }
    .vsStatusMed { color: #d97706; }
    .vsStatusLow { color: #dc2626; }

    .vsAdviceBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
    }
    .vsAdviceBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .vsAdviceList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="vsWrap">
    <div class="vsHeader">
        <div class="vsBadge"><i class="fab fa-tiktok"></i> TikTok Algorithm Tool</div>
        <h1 class="vsTitle">TikTok Viral Score Calculator</h1>
        <p class="vsSub">Estimate the viral potential of your TikTok video before or after posting. Uses completion rate, share ratio, and watch-time multipliers calibrated to the TikTok recommendation algorithm.</p>
    </div>

    <div class="vsCard">
        <div class="vsGrid">
            <div class="vsGroup">
                <label class="vsLabel">
                    <span><i class="fas fa-eye"></i> Video Views</span>
                    <small>e.g. 15,000</small>
                </label>
                <input type="number" id="vsViews" class="vsInput" placeholder="Total views" value="10000" min="100">
            </div>

            <div class="vsGroup">
                <label class="vsLabel">
                    <span><i class="fas fa-heart"></i> Likes</span>
                    <small>e.g. 1,200</small>
                </label>
                <input type="number" id="vsLikes" class="vsInput" placeholder="Total likes" value="1200" min="0">
            </div>

            <div class="vsGroup">
                <label class="vsLabel">
                    <span><i class="fas fa-share"></i> Shares & Reposts</span>
                    <small>High algorithm weight</small>
                </label>
                <input type="number" id="vsShares" class="vsInput" placeholder="Total shares" value="180" min="0">
            </div>

            <div class="vsGroup">
                <label class="vsLabel">
                    <span><i class="fas fa-bookmark"></i> Saves / Favorites</span>
                    <small>Value indicator</small>
                </label>
                <input type="number" id="vsSaves" class="vsInput" placeholder="Total saves" value="240" min="0">
            </div>

            <div class="vsGroup">
                <label class="vsLabel">
                    <span><i class="fas fa-comments"></i> Comments</span>
                    <small>Community engagement</small>
                </label>
                <input type="number" id="vsComments" class="vsInput" placeholder="Total comments" value="95" min="0">
            </div>

            <div class="vsGroup">
                <label class="vsLabel">
                    <span><i class="fas fa-percent"></i> Watch Full Video % (Completion)</span>
                    <small>#1 Virality factor</small>
                </label>
                <input type="number" id="vsCompletion" class="vsInput" placeholder="e.g. 45" value="48" min="1" max="100">
            </div>
        </div>

        <button id="vsCalcBtn" class="vsBtn">
            <i class="fas fa-fire"></i> Calculate Viral Score & Probability
        </button>

        <div id="vsResultSection" class="vsResultSection">
            <div class="vsScoreBanner">
                <div class="vsScoreCircle">
                    <span id="vsScoreDisplay" class="vsScoreNumber">82</span>
                    <span class="vsScoreMax">/ 100</span>
                </div>
                <div class="vsScoreDetails">
                    <h3 id="vsVerdictTitle">🔥 High Viral Potential</h3>
                    <p id="vsVerdictDesc">Your video metrics demonstrate strong watch retention and sharing patterns that satisfy TikTok FYP wave promotion criteria.</p>
                </div>
            </div>

            <div class="vsMetricsGrid">
                <div class="vsMetricCard">
                    <div class="vsMetricTitle">Like Rate</div>
                    <div id="vsLikeRate" class="vsMetricVal">12.0%</div>
                    <div id="vsLikeStatus" class="vsMetricStatus vsStatusGood">Above Average</div>
                </div>

                <div class="vsMetricCard">
                    <div class="vsMetricTitle">Share Rate</div>
                    <div id="vsShareRate" class="vsMetricVal">1.8%</div>
                    <div id="vsShareStatus" class="vsMetricStatus vsStatusGood">Very Viral</div>
                </div>

                <div class="vsMetricCard">
                    <div class="vsMetricTitle">Save Rate</div>
                    <div id="vsSaveRate" class="vsMetricVal">2.4%</div>
                    <div id="vsSaveStatus" class="vsMetricStatus vsStatusGood">High Value</div>
                </div>

                <div class="vsMetricCard">
                    <div class="vsMetricTitle">Algorithm Score</div>
                    <div id="vsAlgoScore" class="vsMetricVal">Tier 1</div>
                    <div id="vsAlgoStatus" class="vsMetricStatus vsStatusGood">FYP Wave 3+</div>
                </div>
            </div>

            <div class="vsAdviceBox">
                <h4><i class="fas fa-chart-line" style="color: #ff0050;"></i> Algorithmic Breakdown &amp; Next Steps</h4>
                <ul id="vsAdviceList" class="vsAdviceList">
                    <!-- Dynamic tips -->
                </ul>
            </div>

            <!-- Related TikTok Money Tools -->
            <div style="margin-top: 20px; padding: 18px 20px; background: #fff1f2; border: 1px solid #fecdd3; border-radius: 12px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                <div>
                    <div style="font-size: 14px; font-weight: 700; color: #9f1239; margin-bottom: 2px;">
                        <i class="fas fa-coins" style="color: #e11d48;"></i> Monetizing your viral TikTok traffic?
                    </div>
                    <div style="font-size: 12.5px; color: #881337;">
                        Calculate live stream coin rates, gift conversions, and creator payouts with our free <a href="/tiktok-coin-calculator" style="color: #be123c; font-weight: 700; text-decoration: underline;">TikTok Coin Calculator</a>.
                    </div>
                </div>
                <a href="/tiktok-coin-calculator" style="display: inline-flex; align-items: center; gap: 6px; background: #e11d48; color: #ffffff; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 700; text-decoration: none;">
                    <span>TikTok Coin Calculator</span> <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    function computeViralScore() {
        const views = Math.max(1, parseFloat(document.getElementById('vsViews').value) || 0);
        const likes = parseFloat(document.getElementById('vsLikes').value) || 0;
        const shares = parseFloat(document.getElementById('vsShares').value) || 0;
        const saves = parseFloat(document.getElementById('vsSaves').value) || 0;
        const comments = parseFloat(document.getElementById('vsComments').value) || 0;
        const completion = Math.min(100, Math.max(0, parseFloat(document.getElementById('vsCompletion').value) || 0));

        const likeRate = (likes / views) * 100;
        const shareRate = (shares / views) * 100;
        const saveRate = (saves / views) * 100;
        const commentRate = (comments / views) * 100;

        // Weighted algorithm scoring out of 100
        // Completion rate: 40% weight
        // Shares (virality driver): 25% weight
        // Saves (utility driver): 15% weight
        // Likes: 12% weight
        // Comments: 8% weight

        const completionScore = Math.min(40, (completion / 60) * 40);
        const shareScore = Math.min(25, (shareRate / 2.5) * 25);
        const saveScore = Math.min(15, (saveRate / 3.0) * 15);
        const likeScore = Math.min(12, (likeRate / 15.0) * 12);
        const commentScore = Math.min(8, (commentRate / 1.5) * 8);

        let totalScore = Math.round(completionScore + shareScore + saveScore + likeScore + commentScore);
        totalScore = Math.max(10, Math.min(99, totalScore));

        document.getElementById('vsScoreDisplay').textContent = totalScore;
        document.getElementById('vsLikeRate').textContent = likeRate.toFixed(1) + '%';
        document.getElementById('vsShareRate').textContent = shareRate.toFixed(1) + '%';
        document.getElementById('vsSaveRate').textContent = saveRate.toFixed(1) + '%';

        let verdictTitle = '';
        let verdictDesc = '';
        let algoTier = '';
        const advice = [];

        if (totalScore >= 80) {
            verdictTitle = '🚀 Mega Viral Probability (Tier 1)';
            verdictDesc = 'Exceptional engagement! Your retention and share signals trigger TikTok\'s multi-batch FYP expansion protocol.';
            algoTier = 'Tier 1 (FYP Mega)';
            advice.push('Engage with the top comments immediately to boost interaction velocity in the first 2 hours.');
            advice.push('Prepare a Part 2 or follow-up video while audience interest is at peak momentum.');
            advice.push('Pin the most engaging or curiosity-driven comment to fuel deeper discussion.');
        } else if (totalScore >= 60) {
            verdictTitle = '🔥 Above Average Virality (Tier 2)';
            verdictDesc = 'Strong performance! Your metrics exceed normal baselines and will likely break through initial FYP testing rounds.';
            algoTier = 'Tier 2 (FYP Broad)';
            advice.push('Your completion and share velocity are solid. Aim to tighten your 0-3s hook on future videos.');
            advice.push('Pin a comment asking an engaging question to increase comment section retention.');
        } else if (totalScore >= 40) {
            verdictTitle = '📊 Moderate Performance (Tier 3)';
            verdictDesc = 'Decent baseline metrics. The video is receiving steady interest but needs stronger retention or shares to explode.';
            algoTier = 'Tier 3 (Core Audience)';
            advice.push('Boost completion rate by cutting dead air in the middle 30% of your video.');
            advice.push('Add a clear verbal or visual Call-to-Action to save or share for later reference.');
        } else {
            verdictTitle = '⚠️ Low Viral Velocity';
            verdictDesc = 'Engagement ratios and retention are below algorithmic push thresholds.';
            algoTier = 'Tier 4 (Limited Push)';
            advice.push('Hook improvement: 60%+ of drop-offs happen in the first 3 seconds. Use pattern interrupts or bold teaser hooks.');
            advice.push('Content length: Try condensing this topic into a faster-paced 15-30 second cut.');
        }

        document.getElementById('vsVerdictTitle').textContent = verdictTitle;
        document.getElementById('vsVerdictDesc').textContent = verdictDesc;
        document.getElementById('vsAlgoScore').textContent = algoTier;

        const adviceList = document.getElementById('vsAdviceList');
        adviceList.innerHTML = '';
        advice.forEach(a => {
            const li = document.createElement('li');
            li.textContent = a;
            adviceList.appendChild(li);
        });
    }

    document.getElementById('vsCalcBtn').addEventListener('click', computeViralScore);
    computeViralScore();
});
</script>
@endpush
@endsection
