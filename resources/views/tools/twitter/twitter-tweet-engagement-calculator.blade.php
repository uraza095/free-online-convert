@extends('layouts.app', ['title' => 'Twitter (X) Tweet Engagement Calculator - Single Tweet Metrics & Algorithm Score', 'platforms' => $platforms])

@section('content')
<style>
    .ttecWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ttecHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ttecBadge {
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
    .ttecTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ttecSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ttecCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .ttecGridInputs {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }
    @media(max-width: 768px) {
        .ttecGridInputs { grid-template-columns: 1fr 1fr; }
    }
    .ttecGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ttecLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .ttecInput {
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
    .ttecInput:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    /* Hero Score */
    .ttecHero {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border-radius: 16px;
        padding: 24px;
        color: #fff;
        text-align: center;
        margin-bottom: 22px;
    }
    .ttecHeroVal {
        font-size: 48px;
        font-weight: 800;
        color: #38bdf8;
        line-height: 1.1;
        margin-bottom: 4px;
    }
    .ttecHeroLbl {
        font-size: 13.5px;
        color: #94a3b8;
        font-weight: 600;
    }
    .ttecScoreBadge {
        display: inline-block;
        margin-top: 10px;
        padding: 4px 14px;
        border-radius: 99px;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        background: rgba(56, 189, 248, 0.15);
        color: #38bdf8;
    }

    /* Ratios Grid */
    .ttecRatiosGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin-bottom: 22px;
    }
    @media(max-width: 768px) {
        .ttecRatiosGrid { grid-template-columns: 1fr 1fr; }
    }
    .ttecRatioCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
    }
    .ttecRatioVal {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .ttecRatioLbl {
        font-size: 11.5px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
    }

    .ttecGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .ttecGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ttecGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ttecWrap">
    <div class="ttecHeader">
        <div class="ttecBadge"><i class="fab fa-x-twitter"></i> Tweet-Level Algorithm Score & Ratio Diagnostics</div>
        <h1 class="ttecTitle">Twitter Tweet Engagement Calculator</h1>
        <p class="ttecSub">Analyze the viral health of a single tweet. Calculates Like-to-View Ratio, Retweet Virality Multiplier, Reply Velocity, and an Algorithm Quality Score out of 100.</p>
    </div>

    <div class="ttecCard">
        <div class="ttecGridInputs">
            <div class="ttecGroup">
                <label class="ttecLabel">Tweet Impressions (Views)</label>
                <input type="number" id="ttecViews" class="ttecInput" value="12500" min="1">
            </div>

            <div class="ttecGroup">
                <label class="ttecLabel">Likes / Hearts</label>
                <input type="number" id="ttecLikes" class="ttecInput" value="260" min="0">
            </div>

            <div class="ttecGroup">
                <label class="ttecLabel">Retweets / Reposts</label>
                <input type="number" id="ttecRetweets" class="ttecInput" value="48" min="0">
            </div>

            <div class="ttecGroup">
                <label class="ttecLabel">Replies / Comments</label>
                <input type="number" id="ttecReplies" class="ttecInput" value="34" min="0">
            </div>

            <div class="ttecGroup">
                <label class="ttecLabel">Bookmarks / Saves</label>
                <input type="number" id="ttecBookmarks" class="ttecInput" value="82" min="0">
            </div>

            <div class="ttecGroup">
                <label class="ttecLabel">Quotes / Quote Tweets</label>
                <input type="number" id="ttecQuotes" class="ttecInput" value="15" min="0">
            </div>
        </div>

        <div class="ttecHero">
            <div class="ttecHeroVal" id="ttecAlgoScore">88/100</div>
            <div class="ttecHeroLbl">X Algorithm Virality & Quality Score</div>
            <div class="ttecScoreBadge" id="ttecScoreBadge">🚀 High-Velocity Tweet (Ranked for 'For You' Feed)</div>
        </div>

        <div class="ttecRatiosGrid">
            <div class="ttecRatioCard">
                <div class="ttecRatioVal" id="ttecLikeRatio">2.08%</div>
                <div class="ttecRatioLbl">Likes ÷ Views Ratio</div>
            </div>
            <div class="ttecRatioCard">
                <div class="ttecRatioVal" id="ttecRetweetRatio">0.38%</div>
                <div class="ttecRatioLbl">Virality Multiplier (RT ÷ Views)</div>
            </div>
            <div class="ttecRatioCard">
                <div class="ttecRatioVal" id="ttecBookmarkRatio">0.66%</div>
                <div class="ttecRatioLbl">Save Index (Bookmarks ÷ Views)</div>
            </div>
            <div class="ttecRatioCard">
                <div class="ttecRatioVal" id="ttecReplyRatio">0.27%</div>
                <div class="ttecRatioLbl">Discussion Rate (Replies ÷ Views)</div>
            </div>
        </div>

        <div class="ttecGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> How the Twitter Recommendation Algorithm Evaluates a Tweet</h4>
            <ul class="ttecGuideList">
                <li><strong>Heavy Weight on Bookmarks & Retweets:</strong> Twitter's open-source algorithm ranks Bookmarks and Retweets significantly higher than simple Likes because they indicate enduring utility and willingness to endorse.</li>
                <li><strong>Reply Conversations:</strong> When an author replies back to commenters within the first 60 minutes, the algorithm awards an additional multiplier to thread distribution.</li>
            </ul>
        </div>
    </div>

        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_3a777f81" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-twitter"></i> Calculate Tweet Engagement
            </button>
            <button type="button" id="btnResetTool_3a777f81" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const viewsInput = document.getElementById('ttecViews');
    const likesInput = document.getElementById('ttecLikes');
    const retweetsInput = document.getElementById('ttecRetweets');
    const repliesInput = document.getElementById('ttecReplies');
    const bookmarksInput = document.getElementById('ttecBookmarks');
    const quotesInput = document.getElementById('ttecQuotes');

    const algoScoreEl = document.getElementById('ttecAlgoScore');
    const scoreBadgeEl = document.getElementById('ttecScoreBadge');
    const likeRatioEl = document.getElementById('ttecLikeRatio');
    const retweetRatioEl = document.getElementById('ttecRetweetRatio');
    const bookmarkRatioEl = document.getElementById('ttecBookmarkRatio');
    const replyRatioEl = document.getElementById('ttecReplyRatio');

    function calculateTweetMetrics() {
        const v = Math.max(1, parseFloat(viewsInput.value) || 1);
        const l = Math.max(0, parseFloat(likesInput.value) || 0);
        const rt = Math.max(0, parseFloat(retweetsInput.value) || 0);
        const rep = Math.max(0, parseFloat(repliesInput.value) || 0);
        const bm = Math.max(0, parseFloat(bookmarksInput.value) || 0);
        const q = Math.max(0, parseFloat(quotesInput.value) || 0);

        const likePct = (l / v) * 100;
        const rtPct = (rt / v) * 100;
        const bmPct = (bm / v) * 100;
        const repPct = (rep / v) * 100;

        likeRatioEl.textContent = likePct.toFixed(2) + '%';
        retweetRatioEl.textContent = rtPct.toFixed(2) + '%';
        bookmarkRatioEl.textContent = bmPct.toFixed(2) + '%';
        replyRatioEl.textContent = repPct.toFixed(2) + '%';

        // Algorithm score weighting out of 100
        // standard baseline: 1.5% likes = 30pts, 0.3% RTs = 25pts, 0.4% BM = 25pts, 0.2% rep = 20pts
        let score = (likePct / 1.5) * 30 + (rtPct / 0.3) * 25 + (bmPct / 0.4) * 25 + (repPct / 0.2) * 20;
        score = Math.min(100, Math.max(5, Math.round(score)));

        algoScoreEl.textContent = score + '/100';

        if (score >= 80) {
            scoreBadgeEl.textContent = "🚀 High-Velocity Tweet (Ranked for 'For You' Feed)";
            scoreBadgeEl.style.color = "#38bdf8";
            scoreBadgeEl.style.background = "rgba(56, 189, 248, 0.15)";
        } else if (score >= 60) {
            scoreBadgeEl.textContent = "✅ Solid Organic Reach (Above Average Performance)";
            scoreBadgeEl.style.color = "#4ade80";
            scoreBadgeEl.style.background = "rgba(74, 222, 128, 0.15)";
        } else if (score >= 40) {
            scoreBadgeEl.textContent = "⚖️ Moderate Engagement (Standard Baseline)";
            scoreBadgeEl.style.color = "#fbbf24";
            scoreBadgeEl.style.background = "rgba(251, 191, 36, 0.15)";
        } else {
            scoreBadgeEl.textContent = "⚠️ Low Algorithmic Signals (Consider Hook & Topic Revision)";
            scoreBadgeEl.style.color = "#f87171";
            scoreBadgeEl.style.background = "rgba(248, 113, 113, 0.15)";
        }
    }

    const inputs = [viewsInput, likesInput, retweetsInput, repliesInput, bookmarksInput, quotesInput];
    inputs.forEach(el => el.addEventListener('input', calculateTweetMetrics));

    calculateTweetMetrics();

    const btnSubmit = document.getElementById('btnSubmitTool_3a777f81');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculateTweetMetrics();
        });
    }
    const btnReset = document.getElementById('btnResetTool_3a777f81');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calculateTweetMetrics();
        });
    }
});
</script>
@endpush
@endsection
