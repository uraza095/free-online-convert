@extends('layouts.app', ['title' => 'TikTok Engagement Rate Calculator - Calculate Engagement by Views & Followers', 'platforms' => $platforms])

@section('content')
<style>
    .ercWrap {
        max-width: 920px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ercHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ercBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(236,72,153,0.12) 0%, rgba(255,0,80,0.12) 100%);
        color: #db2777;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .ercTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ercSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ercCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Calculation Method Toggle */
    .ercTabs {
        display: flex;
        gap: 8px;
        background: #f1f5f9;
        padding: 4px;
        border-radius: 12px;
        margin-bottom: 24px;
    }
    .ercTab {
        flex: 1;
        text-align: center;
        padding: 10px 12px;
        font-size: 13px;
        font-weight: 700;
        color: #64748b;
        background: transparent;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .ercTab.active {
        background: #ffffff;
        color: #db2777;
        box-shadow: 0 2px 6px rgba(0,0,0,0.06);
    }

    .ercGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .ercGrid { grid-template-columns: 1fr; }
    }
    .ercGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ercLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        display: flex;
        justify-content: space-between;
    }
    .ercLabel small {
        color: #64748b;
        font-weight: 500;
    }
    .ercInput {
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
    .ercInput:focus {
        border-color: #db2777;
        box-shadow: 0 0 0 3px rgba(219,39,119,0.15);
    }
    .ercBtn {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #db2777 0%, #be185d 50%, #0f172a 100%);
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
    .ercBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(219,39,119,0.25);
    }

    /* Output Section */
    .ercResultSection {
        margin-top: 24px;
        display: block;
    }
    .ercSummaryBanner {
        background: linear-gradient(135deg, #831843 0%, #0f172a 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 24px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .ercSummaryBanner { grid-template-columns: 1fr; text-align: center; }
    }
    .ercSummaryItem {
        padding: 12px;
        background: rgba(255,255,255,0.06);
        border-radius: 12px;
        border: 1px solid rgba(255,255,255,0.1);
    }
    .ercSummaryLabel {
        font-size: 12px;
        font-weight: 700;
        color: #fbcfe8;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .ercSummaryValue {
        font-size: 32px;
        font-weight: 900;
        color: #ffffff;
        line-height: 1.1;
    }
    .ercSummarySub {
        font-size: 12px;
        color: #cbd5e1;
        margin-top: 4px;
    }

    .ercStatsGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .ercStatsGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .ercStatCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        text-align: center;
    }
    .ercStatTitle {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .ercStatVal {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
    }
    .ercStatDesc {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 2px;
    }

    .ercGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
    }
    .ercGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ercGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ercWrap">
    <div class="ercHeader">
        <div class="ercBadge"><i class="fas fa-chart-pie"></i> Engagement Analytics & Benchmarks</div>
        <h1 class="ercTitle">TikTok Engagement Rate Calculator</h1>
        <p class="ercSub">Calculate accurate engagement rates by Views or Followers using standard and algorithmically-weighted formulas (Shares, Saves, Comments, and Likes).</p>
    </div>

    <div class="ercCard">
        <div class="ercTabs">
            <button class="ercTab active" data-basis="views">Calculate By Views (Industry Standard)</button>
            <button class="ercTab" data-basis="followers">Calculate By Followers</button>
        </div>

        <div class="ercGrid">
            <div class="ercGroup" id="groupViews">
                <label class="ercLabel">
                    <span><i class="fas fa-eye"></i> Total Views</span>
                </label>
                <input type="number" id="ercViews" class="ercInput" placeholder="Views" value="45000" min="1">
            </div>

            <div class="ercGroup" id="groupFollowers" style="display: none;">
                <label class="ercLabel">
                    <span><i class="fas fa-users"></i> Total Followers</span>
                </label>
                <input type="number" id="ercFollowers" class="ercInput" placeholder="Followers" value="20000" min="1">
            </div>

            <div class="ercGroup">
                <label class="ercLabel">
                    <span><i class="fas fa-heart"></i> Total Likes</span>
                </label>
                <input type="number" id="ercLikes" class="ercInput" placeholder="Likes" value="4200" min="0">
            </div>

            <div class="ercGroup">
                <label class="ercLabel">
                    <span><i class="fas fa-comments"></i> Total Comments</span>
                </label>
                <input type="number" id="ercComments" class="ercInput" placeholder="Comments" value="310" min="0">
            </div>

            <div class="ercGroup">
                <label class="ercLabel">
                    <span><i class="fas fa-share"></i> Total Shares / Reposts</span>
                </label>
                <input type="number" id="ercShares" class="ercInput" placeholder="Shares" value="240" min="0">
            </div>

            <div class="ercGroup">
                <label class="ercLabel">
                    <span><i class="fas fa-bookmark"></i> Total Saves / Favorites</span>
                </label>
                <input type="number" id="ercSaves" class="ercInput" placeholder="Saves" value="510" min="0">
            </div>

            <div class="ercGroup">
                <label class="ercLabel">
                    <span><i class="fas fa-film"></i> Number of Posts Analyzed</span>
                </label>
                <input type="number" id="ercPostsCount" class="ercInput" placeholder="Posts" value="1" min="1">
            </div>
        </div>

        <button id="ercCalcBtn" class="ercBtn">
            <i class="fas fa-calculator"></i> Calculate TikTok Engagement Metrics
        </button>

        <div id="ercResultSection" class="ercResultSection">
            <div class="ercSummaryBanner">
                <div class="ercSummaryItem">
                    <div class="ercSummaryLabel">Standard Engagement Rate</div>
                    <div id="ercStandardRate" class="ercSummaryValue">11.69%</div>
                    <div id="ercBenchmarkRating" class="ercSummarySub">🌟 Outstanding — Substantially above the 4% - 8% average</div>
                </div>

                <div class="ercSummaryItem">
                    <div class="ercSummaryLabel">Algorithm Weighted Score</div>
                    <div id="ercWeightedScore" class="ercSummaryValue">16.02%</div>
                    <div class="ercSummarySub">Higher weight on Shares (3x) and Saves (2x)</div>
                </div>
            </div>

            <div class="ercStatsGrid">
                <div class="ercStatCard">
                    <div class="ercStatTitle">Total Interactions</div>
                    <div id="ercTotalActions" class="ercStatVal">5,260</div>
                    <div class="ercStatDesc">All recorded engagements</div>
                </div>

                <div class="ercStatCard">
                    <div class="ercStatTitle">Share Rate %</div>
                    <div id="ercShareRate" class="ercStatVal">0.53%</div>
                    <div class="ercStatDesc">High viral signal</div>
                </div>

                <div class="ercStatCard">
                    <div class="ercStatTitle">Save Rate %</div>
                    <div id="ercSaveRate" class="ercStatVal">1.13%</div>
                    <div class="ercStatDesc">Value & bookmark metric</div>
                </div>

                <div class="ercStatCard">
                    <div class="ercStatTitle">Comment Rate %</div>
                    <div id="ercCommentRate" class="ercStatVal">0.69%</div>
                    <div class="ercStatDesc">Community conversation</div>
                </div>
            </div>

            <div class="ercGuideBox">
                <h4><i class="fas fa-chart-simple" style="color: #db2777;"></i> TikTok Engagement Rate Industry Standards</h4>
                <ul class="ercGuideList">
                    <li><strong>By Views (Recommended):</strong> Because TikTok is discovery-driven (FYP), measuring interactions divided by total views gives the truest representation of content quality.</li>
                    <li><strong>Engagement Rate Benchmarks on TikTok:</strong>
                        <br>&bull; <em>&gt;9%:</em> Exceptional / High viral probability.
                        <br>&bull; <em>5% - 9%:</em> Above average / Strong community resonance.
                        <br>&bull; <em>3% - 5%:</em> Average standard TikTok performance.
                        <br>&bull; <em>&lt;3%:</em> Low engagement — rework hook, CTA, and value proposition.
                    </li>
                    <li><strong>Algorithm Weighting:</strong> Shares (3x weight) and Saves (2x weight) carry significantly more algorithmic value than passive double-tap Likes.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let currentBasis = 'views';

    const groupViews = document.getElementById('groupViews');
    const groupFollowers = document.getElementById('groupFollowers');

    document.querySelectorAll('.ercTab').forEach(tab => {
        tab.addEventListener('click', function() {
            document.querySelectorAll('.ercTab').forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            currentBasis = this.getAttribute('data-basis');

            if (currentBasis === 'views') {
                groupViews.style.display = 'flex';
                groupFollowers.style.display = 'none';
            } else {
                groupViews.style.display = 'none';
                groupFollowers.style.display = 'flex';
            }

            calculateEngagement();
        });
    });

    function calculateEngagement() {
        const views = Math.max(1, parseFloat(document.getElementById('ercViews').value) || 0);
        const followers = Math.max(1, parseFloat(document.getElementById('ercFollowers').value) || 0);
        const likes = parseFloat(document.getElementById('ercLikes').value) || 0;
        const comments = parseFloat(document.getElementById('ercComments').value) || 0;
        const shares = parseFloat(document.getElementById('ercShares').value) || 0;
        const saves = parseFloat(document.getElementById('ercSaves').value) || 0;
        const posts = Math.max(1, parseFloat(document.getElementById('ercPostsCount').value) || 1);

        const denominator = (currentBasis === 'views' ? views : followers) * posts;
        const totalActions = likes + comments + shares + saves;

        // Standard ER = (Likes + Comments + Shares + Saves) / Base * 100
        const standardRate = (totalActions / denominator) * 100;

        // Weighted ER: Likes (1x) + Comments (1.5x) + Saves (2x) + Shares (3x)
        const weightedActions = (likes * 1) + (comments * 1.5) + (saves * 2) + (shares * 3);
        const weightedScore = (weightedActions / denominator) * 100;

        const shareRate = (shares / denominator) * 100;
        const saveRate = (saves / denominator) * 100;
        const commentRate = (comments / denominator) * 100;

        let rating = 'Average — Standard TikTok Performance';
        if (standardRate >= 10) rating = '🔥 Viral Level — Outstanding Engagement';
        else if (standardRate >= 6) rating = '🌟 High Resonance — Above Industry Average';
        else if (standardRate >= 3) rating = '👍 Healthy — Standard Baseline';
        else rating = '⚠️ Low Engagement — Rework Hook & Value Proposition';

        document.getElementById('ercStandardRate').textContent = standardRate.toFixed(2) + '%';
        document.getElementById('ercBenchmarkRating').textContent = rating;
        document.getElementById('ercWeightedScore').textContent = weightedScore.toFixed(2) + '%';
        document.getElementById('ercTotalActions').textContent = Math.round(totalActions).toLocaleString();
        document.getElementById('ercShareRate').textContent = shareRate.toFixed(2) + '%';
        document.getElementById('ercSaveRate').textContent = saveRate.toFixed(2) + '%';
        document.getElementById('ercCommentRate').textContent = commentRate.toFixed(2) + '%';
    }

    document.querySelectorAll('.ercInput').forEach(inp => {
        inp.addEventListener('input', calculateEngagement);
    });
    document.getElementById('ercCalcBtn').addEventListener('click', calculateEngagement);

    calculateEngagement();
});
</script>
@endpush
@endsection
