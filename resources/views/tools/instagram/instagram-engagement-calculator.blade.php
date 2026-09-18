@extends('layouts.app', ['title' => 'Instagram Engagement Calculator - Algorithmic Health & Action Ratios', 'platforms' => $platforms])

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
        background: linear-gradient(135deg, rgba(225,48,108,0.12) 0%, rgba(131,58,180,0.12) 100%);
        color: #e1306c;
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
    .iecInput {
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
    .iecInput:focus {
        border-color: #e1306c;
        box-shadow: 0 0 0 3px rgba(225,48,108,0.15);
    }

    /* Score Showcase Box */
    .iecScoreBox {
        background: linear-gradient(135deg, #4c0519 0%, #831843 50%, #9d174d 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 24px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .iecScoreHead {
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        color: #fbcfe8;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .iecBigScore {
        font-size: 40px;
        font-weight: 900;
        color: #ffffff;
        margin-bottom: 16px;
    }
    .iecScoreList {
        display: flex;
        flex-direction: column;
        gap: 10px;
        border-top: 1px solid rgba(255,255,255,0.2);
        padding-top: 16px;
        margin-bottom: 16px;
    }
    .iecScoreRow {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
    }
    .iecScoreLabel {
        color: #fce7f3;
    }
    .iecScoreVal {
        font-weight: 800;
        color: #ffffff;
    }
    .iecHealthTag {
        background: rgba(255,255,255,0.18);
        backdrop-filter: blur(4px);
        color: #ffffff;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        text-align: center;
    }

    /* 4 Interaction Ratios Grid */
    .iecRatiosGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-top: 24px;
    }
    @media(max-width: 768px) {
        .iecRatiosGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .iecRatioCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
        transition: all 0.15s;
    }
    .iecRatioCard:hover {
        background: #ffffff;
        border-color: #e1306c;
        box-shadow: 0 4px 12px rgba(225,48,108,0.1);
        transform: translateY(-2px);
    }
    .iecRatioIcon {
        font-size: 18px;
        color: #e1306c;
        margin-bottom: 4px;
    }
    .iecRatioTitle {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .iecRatioVal {
        font-size: 17px;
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
        <div class="iecBadge"><i class="fas fa-chart-column"></i> In-Depth Algorithm Quality Audit</div>
        <h1 class="iecTitle">Instagram Engagement Calculator</h1>
        <p class="iecSub">Measure your true algorithmic engagement score, calculate Save and Share conversion ratios, and benchmark active community health against top creators.</p>
    </div>

    <div class="iecCard">
        <div class="iecLayout">
            <div>
                <div class="iecGrid">
                    <div class="iecGroupFull">
                        <label class="iecLabel">Total Followers Count</label>
                        <input type="number" id="iecFollowers" class="iecInput" placeholder="e.g. 15000" value="15000" min="10" step="100">
                    </div>

                    <div class="iecGroup">
                        <label class="iecLabel">Average Likes per Post</label>
                        <input type="number" id="iecLikes" class="iecInput" placeholder="e.g. 620" value="620" min="0" step="10">
                    </div>

                    <div class="iecGroup">
                        <label class="iecLabel">Average Comments per Post</label>
                        <input type="number" id="iecComments" class="iecInput" placeholder="e.g. 38" value="38" min="0" step="5">
                    </div>

                    <div class="iecGroup">
                        <label class="iecLabel">Average Shares per Post</label>
                        <input type="number" id="iecShares" class="iecInput" placeholder="e.g. 52" value="52" min="0" step="5">
                    </div>

                    <div class="iecGroup">
                        <label class="iecLabel">Average Saves per Post</label>
                        <input type="number" id="iecSaves" class="iecInput" placeholder="e.g. 95" value="95" min="0" step="5">
                    </div>
                </div>
            </div>

            <!-- Score Showcase Box -->
            <div>
                <div class="iecScoreBox">
                    <div>
                        <div class="iecScoreHead">Algorithm Engagement Score</div>
                        <div id="iecBigScore" class="iecBigScore">92 / 100</div>

                        <div class="iecScoreList">
                            <div class="iecScoreRow">
                                <span class="iecScoreLabel">Standard ER:</span>
                                <span id="iecStandardEr" class="iecScoreVal">5.37%</span>
                            </div>
                            <div class="iecScoreRow">
                                <span class="iecScoreLabel">Algorithm-Weighted ER:</span>
                                <span id="iecWeightedEr" class="iecScoreVal">7.92%</span>
                            </div>
                            <div class="iecScoreRow">
                                <span class="iecScoreLabel">Community Health:</span>
                                <span id="iecHealthRank" class="iecScoreVal">Grade A+ (Elite)</span>
                            </div>
                        </div>
                    </div>

                    <div id="iecHealthTag" class="iecHealthTag">🏆 Top 5% Organic Community Health</div>
                </div>
            </div>
        </div>

        <!-- 4 Action Ratio Breakdown Cards -->
        <div class="iecRatiosGrid">
            <div class="iecRatioCard">
                <div class="iecRatioIcon"><i class="fas fa-bookmark"></i></div>
                <div class="iecRatioTitle">Save-to-Like Ratio</div>
                <div id="iecRatioSave" class="iecRatioVal">15.3%</div>
            </div>

            <div class="iecRatioCard">
                <div class="iecRatioIcon"><i class="fas fa-paper-plane"></i></div>
                <div class="iecRatioTitle">Share-to-Like Ratio</div>
                <div id="iecRatioShare" class="iecRatioVal">8.4%</div>
            </div>

            <div class="iecRatioCard">
                <div class="iecRatioIcon"><i class="fas fa-comment-dots"></i></div>
                <div class="iecRatioTitle">Comment-to-Like Ratio</div>
                <div id="iecRatioComment" class="iecRatioVal">6.1%</div>
            </div>

            <div class="iecRatioCard">
                <div class="iecRatioIcon"><i class="fas fa-users"></i></div>
                <div class="iecRatioTitle">Total Interactions</div>
                <div id="iecTotalInteractions" class="iecRatioVal">805 / post</div>
            </div>
        </div>

        <div class="iecGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #e1306c;"></i> The Difference: Standard ER vs. Algorithm-Weighted ER</h4>
            <ul class="iecGuideList">
                <li><strong>Standard ER:</strong> Treats Likes and Saves equally (<code>(Likes + Comments + Shares + Saves) / Followers</code>).</li>
                <li><strong>Algorithm-Weighted ER:</strong> Reflects Instagram's internal ranking weights: <strong>Saves (x2.5)</strong> and <strong>Shares (x3.0)</strong> trigger viral distribution far more powerfully than passive double-taps.</li>
            </ul>
        </div>
    </div>

        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_6f31b1a1" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(236, 72, 153, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-instagram"></i> Calculate Engagement
            </button>
            <button type="button" id="btnResetTool_6f31b1a1" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const followersInput = document.getElementById('iecFollowers');
    const likesInput = document.getElementById('iecLikes');
    const commentsInput = document.getElementById('iecComments');
    const sharesInput = document.getElementById('iecShares');
    const savesInput = document.getElementById('iecSaves');

    const bigScoreEl = document.getElementById('iecBigScore');
    const standardErEl = document.getElementById('iecStandardEr');
    const weightedErEl = document.getElementById('iecWeightedEr');
    const healthRankEl = document.getElementById('iecHealthRank');
    const healthTagEl = document.getElementById('iecHealthTag');

    const ratioSaveEl = document.getElementById('iecRatioSave');
    const ratioShareEl = document.getElementById('iecRatioShare');
    const ratioCommentEl = document.getElementById('iecRatioComment');
    const totalInteractionsEl = document.getElementById('iecTotalInteractions');

    function calculateAudit() {
        const followers = Math.max(1, parseInt(followersInput.value) || 1000);
        const likes = Math.max(0, parseInt(likesInput.value) || 0);
        const comments = Math.max(0, parseInt(commentsInput.value) || 0);
        const shares = Math.max(0, parseInt(sharesInput.value) || 0);
        const saves = Math.max(0, parseInt(savesInput.value) || 0);

        const totalInteractions = likes + comments + shares + saves;
        const standardEr = (totalInteractions / followers) * 100;

        // Weighted ER: Likes (1x) + Comments (1.5x) + Shares (3x) + Saves (2.5x)
        const weightedPoints = likes + (comments * 1.5) + (shares * 3.0) + (saves * 2.5);
        const weightedEr = (weightedPoints / followers) * 100;

        // Algorithm score out of 100
        let score = Math.min(99, Math.round(weightedEr * 12));
        if (score < 10 && totalInteractions > 0) score = 15;

        bigScoreEl.textContent = `${score} / 100`;
        standardErEl.textContent = `${standardEr.toFixed(2)}%`;
        weightedErEl.textContent = `${weightedEr.toFixed(2)}%`;

        const saveRatio = likes > 0 ? ((saves / likes) * 100).toFixed(1) : '0';
        const shareRatio = likes > 0 ? ((shares / likes) * 100).toFixed(1) : '0';
        const commentRatio = likes > 0 ? ((comments / likes) * 100).toFixed(1) : '0';

        ratioSaveEl.textContent = `${saveRatio}%`;
        ratioShareEl.textContent = `${shareRatio}%`;
        ratioCommentEl.textContent = `${commentRatio}%`;
        totalInteractionsEl.textContent = `${totalInteractions.toLocaleString()} / post`;

        if (score >= 80) {
            healthRankEl.textContent = "Grade A+ (Elite)";
            healthTagEl.textContent = "🏆 Top 5% Organic Community Health";
        } else if (score >= 60) {
            healthRankEl.textContent = "Grade A (Above Avg)";
            healthTagEl.textContent = "🚀 Strong Active Follower Base";
        } else if (score >= 40) {
            healthRankEl.textContent = "Grade B (Standard)";
            healthTagEl.textContent = "✨ Healthy Normal Interaction";
        } else {
            healthRankEl.textContent = "Grade C (Low)";
            healthTagEl.textContent = "⚠️ Ghost Follower Clean-up Recommended";
        }
    }

    followersInput.addEventListener('input', calculateAudit);
    likesInput.addEventListener('input', calculateAudit);
    commentsInput.addEventListener('input', calculateAudit);
    sharesInput.addEventListener('input', calculateAudit);
    savesInput.addEventListener('input', calculateAudit);

    calculateAudit();

    const btnSubmit = document.getElementById('btnSubmitTool_6f31b1a1');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculateAudit();
        });
    }
    const btnReset = document.getElementById('btnResetTool_6f31b1a1');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calculateAudit();
        });
    }
});
</script>
@endpush
@endsection
