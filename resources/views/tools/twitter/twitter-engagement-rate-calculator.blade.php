@extends('layouts.app', ['title' => 'Twitter (X) Engagement Rate Calculator - Formula & Industry Benchmarks', 'platforms' => $platforms])

@section('content')
<style>
    .terWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .terHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .terBadge {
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
    .terTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .terSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .terCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .terGridInputs {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .terGridInputs { grid-template-columns: 1fr; }
    }
    .terSubGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .terSubGrid { grid-template-columns: 1fr 1fr; }
    }

    .terGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .terLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .terInput {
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
    .terInput:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    /* Primary Result Banner */
    .terHeroResult {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border-radius: 16px;
        padding: 24px;
        color: #fff;
        text-align: center;
        margin-bottom: 20px;
    }
    .terHeroVal {
        font-size: 48px;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: #38bdf8;
        line-height: 1.1;
        margin-bottom: 6px;
    }
    .terHeroLbl {
        font-size: 14px;
        color: #94a3b8;
        font-weight: 600;
    }
    .terHeroBadge {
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

    /* Comparison Dual Grid */
    .terDualGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .terDualGrid { grid-template-columns: 1fr; }
    }
    .terDualCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
    }
    .terDualVal {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .terDualLbl {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
    }

    .terGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .terGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .terGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="terWrap">
    <div class="terHeader">
        <div class="terBadge"><i class="fab fa-x-twitter"></i> Official Twitter Analytics Formula</div>
        <h1 class="terTitle">Twitter Engagement Rate Calculator</h1>
        <p class="terSub">Calculate both Impression-Based Engagement Rate (Official Twitter/X Analytics standard) and Follower-Based ER across likes, retweets, replies, and bookmarks.</p>
    </div>

    <div class="terCard">
        <div class="terGridInputs">
            <div class="terGroup">
                <label class="terLabel">Total Impressions (Views)</label>
                <input type="number" id="terImpressions" class="terInput" value="25000" min="1">
            </div>

            <div class="terGroup">
                <label class="terLabel">Total Account Followers</label>
                <input type="number" id="terFollowers" class="terInput" value="8500" min="1">
            </div>
        </div>

        <div class="terSubGrid">
            <div class="terGroup">
                <label class="terLabel">Likes / Hearts</label>
                <input type="number" id="terLikes" class="terInput" value="380" min="0">
            </div>

            <div class="terGroup">
                <label class="terLabel">Retweets / Reposts</label>
                <input type="number" id="terRetweets" class="terInput" value="85" min="0">
            </div>

            <div class="terGroup">
                <label class="terLabel">Replies</label>
                <input type="number" id="terReplies" class="terInput" value="62" min="0">
            </div>

            <div class="terGroup">
                <label class="terLabel">Bookmarks / Saves</label>
                <input type="number" id="terBookmarks" class="terInput" value="140" min="0">
            </div>

            <div class="terGroup">
                <label class="terLabel">Quotes / Quote Tweets</label>
                <input type="number" id="terQuotes" class="terInput" value="24" min="0">
            </div>

            <div class="terGroup">
                <label class="terLabel">Link Clicks / Detail Expands</label>
                <input type="number" id="terClicks" class="terInput" value="190" min="0">
            </div>
        </div>

        <div class="terHeroResult">
            <div class="terHeroVal" id="terImpressionRate">3.52%</div>
            <div class="terHeroLbl">Official Twitter ER (Engagements ÷ Impressions)</div>
            <div class="terHeroBadge" id="terHealthBadge">🔥 High Engagement (Above 1.5% Benchmark)</div>
        </div>

        <div class="terDualGrid">
            <div class="terDualCard">
                <div class="terDualVal" id="terTotalInteractions">881</div>
                <div class="terDualLbl">Total Engagements</div>
            </div>
            <div class="terDualCard">
                <div class="terDualVal" id="terFollowerRate">10.36%</div>
                <div class="terDualLbl">Follower-Based ER (Engagements ÷ Followers)</div>
            </div>
        </div>

        <div class="terGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> Understanding Twitter/X Engagement Benchmarks</h4>
            <ul class="terGuideList">
                <li><strong>Official Impression-Based Standard:</strong> Unlike Instagram which calculates by followers, Twitter/X Analytics officially defines Engagement Rate as <code>(Total Engagements ÷ Impressions) * 100</code>.</li>
                <li><strong>Industry Averages:</strong>
                    <ul>
                        <li><strong>0.5% – 1.0%:</strong> Average baseline for standard text tweets.</li>
                        <li><strong>1.0% – 2.0%:</strong> Good engagement with healthy reply ratios.</li>
                        <li><strong>2.5%+:</strong> Viral tier with strong bookmarking and repost velocity.</li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>

        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_3a2956cf" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-twitter"></i> Calculate Engagement Rate
            </button>
            <button type="button" id="btnResetTool_3a2956cf" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const impressionsInput = document.getElementById('terImpressions');
    const followersInput = document.getElementById('terFollowers');
    const likesInput = document.getElementById('terLikes');
    const retweetsInput = document.getElementById('terRetweets');
    const repliesInput = document.getElementById('terReplies');
    const bookmarksInput = document.getElementById('terBookmarks');
    const quotesInput = document.getElementById('terQuotes');
    const clicksInput = document.getElementById('terClicks');

    const impRate = document.getElementById('terImpressionRate');
    const folRate = document.getElementById('terFollowerRate');
    const totalInteractions = document.getElementById('terTotalInteractions');
    const healthBadge = document.getElementById('terHealthBadge');

    function calculateER() {
        const imp = Math.max(1, parseFloat(impressionsInput.value) || 1);
        const fol = Math.max(1, parseFloat(followersInput.value) || 1);

        const l = Math.max(0, parseFloat(likesInput.value) || 0);
        const rt = Math.max(0, parseFloat(retweetsInput.value) || 0);
        const rep = Math.max(0, parseFloat(repliesInput.value) || 0);
        const bm = Math.max(0, parseFloat(bookmarksInput.value) || 0);
        const q = Math.max(0, parseFloat(quotesInput.value) || 0);
        const clk = Math.max(0, parseFloat(clicksInput.value) || 0);

        const total = l + rt + rep + bm + q + clk;
        const erImp = (total / imp) * 100;
        const erFol = (total / fol) * 100;

        totalInteractions.textContent = total.toLocaleString();
        impRate.textContent = erImp.toFixed(2) + '%';
        folRate.textContent = erFol.toFixed(2) + '%';

        if (erImp >= 2.5) {
            healthBadge.textContent = "🔥 Viral Tier Engagement (Top 5% of X)";
            healthBadge.style.color = "#38bdf8";
            healthBadge.style.background = "rgba(56, 189, 248, 0.15)";
        } else if (erImp >= 1.2) {
            healthBadge.textContent = "✅ Healthy Engagement (Above 1.0% Benchmark)";
            healthBadge.style.color = "#4ade80";
            healthBadge.style.background = "rgba(74, 222, 128, 0.15)";
        } else if (erImp >= 0.5) {
            healthBadge.textContent = "⚖️ Average Performance (Standard 0.5%-1.0%)";
            healthBadge.style.color = "#fbbf24";
            healthBadge.style.background = "rgba(251, 191, 36, 0.15)";
        } else {
            healthBadge.textContent = "⚠️ Low Engagement (Under 0.5% - Needs Stronger Hooks)";
            healthBadge.style.color = "#f87171";
            healthBadge.style.background = "rgba(248, 113, 113, 0.15)";
        }
    }

    const inputs = [impressionsInput, followersInput, likesInput, retweetsInput, repliesInput, bookmarksInput, quotesInput, clicksInput];
    inputs.forEach(el => el.addEventListener('input', calculateER));

    calculateER();

    const btnSubmit = document.getElementById('btnSubmitTool_3a2956cf');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculateER();
        });
    }
    const btnReset = document.getElementById('btnResetTool_3a2956cf');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calculateER();
        });
    }
});
</script>
@endpush
@endsection
