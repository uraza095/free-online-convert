@extends('layouts.app', ['title' => 'Instagram Engagement Rate Calculator - Formula & Benchmark Checker', 'platforms' => $platforms])

@section('content')
<style>
    .iercWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .iercHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .iercBadge {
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
    .iercTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .iercSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .iercCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .iercLayout {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 24px;
    }
    @media(max-width: 860px) {
        .iercLayout { grid-template-columns: 1fr; }
    }

    /* Mode Tabs */
    .iercModeTabs {
        display: flex;
        gap: 8px;
        margin-bottom: 20px;
    }
    .iercModeTab {
        padding: 8px 16px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
        color: #475569;
        cursor: pointer;
        transition: all 0.15s;
    }
    .iercModeTab.active {
        background: #e1306c;
        color: #ffffff;
        border-color: #e1306c;
    }

    .iercGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .iercGrid { grid-template-columns: 1fr; }
    }
    .iercGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .iercGroupFull {
        grid-column: 1 / -1;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .iercLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .iercInput {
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
    .iercInput:focus {
        border-color: #e1306c;
        box-shadow: 0 0 0 3px rgba(225,48,108,0.15);
    }

    /* Score Showcase Box */
    .iercScoreBox {
        background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #4338ca 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 24px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .iercScoreHead {
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        color: #c7d2fe;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .iercBigRate {
        font-size: 44px;
        font-weight: 900;
        color: #ffffff;
        margin-bottom: 16px;
    }
    .iercStatsList {
        display: flex;
        flex-direction: column;
        gap: 10px;
        border-top: 1px solid rgba(255,255,255,0.15);
        padding-top: 16px;
        margin-bottom: 16px;
    }
    .iercStatRow {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
    }
    .iercStatLabel {
        color: #e0e7ff;
    }
    .iercStatVal {
        font-weight: 800;
        color: #ffffff;
    }
    .iercStatusTag {
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(4px);
        color: #ffffff;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        text-align: center;
    }

    /* Metric breakdown chips */
    .iercMetricChips {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-top: 24px;
    }
    @media(max-width: 768px) {
        .iercMetricChips { grid-template-columns: repeat(2, 1fr); }
    }
    .iercChip {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
        transition: all 0.15s;
    }
    .iercChip:hover {
        background: #ffffff;
        border-color: #e1306c;
        box-shadow: 0 4px 12px rgba(225,48,108,0.1);
    }
    .iercChipIcon {
        font-size: 18px;
        color: #e1306c;
        margin-bottom: 4px;
    }
    .iercChipTitle {
        font-size: 11.5px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .iercChipVal {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
    }

    .iercGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .iercGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .iercGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="iercWrap">
    <div class="iercHeader">
        <div class="iercBadge"><i class="fas fa-percent"></i> Instagram Algorithm Health Check</div>
        <h1 class="iercTitle">Instagram Engagement Rate Calculator</h1>
        <p class="iercSub">Calculate your true Instagram engagement rate (ER) by post or account level, evaluate Saves and Shares weighting, and compare against industry benchmarks.</p>
    </div>

    <div class="iercCard">
        <div class="iercModeTabs">
            <button class="iercModeTab active" data-mode="followers">Standard Formula (By Followers)</button>
            <button class="iercModeTab" data-mode="reach">Reach-Based Formula (By Reach)</button>
        </div>

        <div class="iercLayout">
            <div>
                <div class="iercGrid">
                    <div class="iercGroupFull" id="iercAudienceGroup">
                        <label class="iercLabel" id="iercAudienceLabel">Total Followers Count</label>
                        <input type="number" id="iercAudienceInput" class="iercInput" placeholder="e.g. 25000" value="25000" min="10" step="100">
                    </div>

                    <div class="iercGroup">
                        <label class="iercLabel">Average Likes per Post</label>
                        <input type="number" id="iercLikes" class="iercInput" placeholder="e.g. 850" value="850" min="0" step="10">
                    </div>

                    <div class="iercGroup">
                        <label class="iercLabel">Average Comments per Post</label>
                        <input type="number" id="iercComments" class="iercInput" placeholder="e.g. 45" value="45" min="0" step="5">
                    </div>

                    <div class="iercGroup">
                        <label class="iercLabel">Average Shares per Post</label>
                        <input type="number" id="iercShares" class="iercInput" placeholder="e.g. 60" value="60" min="0" step="5">
                    </div>

                    <div class="iercGroup">
                        <label class="iercLabel">Average Saves / Bookmarks</label>
                        <input type="number" id="iercSaves" class="iercInput" placeholder="e.g. 110" value="110" min="0" step="5">
                    </div>
                </div>
            </div>

            <!-- Score Output Card -->
            <div>
                <div class="iercScoreBox">
                    <div>
                        <div class="iercScoreHead">Engagement Rate (ER)</div>
                        <div id="iercBigRate" class="iercBigRate">4.26%</div>

                        <div class="iercStatsList">
                            <div class="iercStatRow">
                                <span class="iercStatLabel">Total Engagements:</span>
                                <span id="iercTotalEngagements" class="iercStatVal">1,065</span>
                            </div>
                            <div class="iercStatRow">
                                <span class="iercStatLabel">Industry Benchmark:</span>
                                <span id="iercBenchmark" class="iercStatVal">1.5% - 3.0%</span>
                            </div>
                            <div class="iercStatRow">
                                <span class="iercStatLabel">Save-to-Like Ratio:</span>
                                <span id="iercSaveRatio" class="iercStatVal">12.9%</span>
                            </div>
                        </div>
                    </div>

                    <div id="iercStatusBadge" class="iercStatusTag">🔥 Excellent (Top 10% Tier)</div>
                </div>
            </div>
        </div>

        <!-- Metric Breakdown Chips -->
        <div class="iercMetricChips">
            <div class="iercChip">
                <div class="iercChipIcon"><i class="fas fa-heart"></i></div>
                <div class="iercChipTitle">Likes</div>
                <div id="iercValLikes" class="iercChipVal">850</div>
            </div>

            <div class="iercChip">
                <div class="iercChipIcon"><i class="fas fa-comment"></i></div>
                <div class="iercChipTitle">Comments</div>
                <div id="iercValComments" class="iercChipVal">45</div>
            </div>

            <div class="iercChip">
                <div class="iercChipIcon"><i class="fas fa-paper-plane"></i></div>
                <div class="iercChipTitle">Shares</div>
                <div id="iercValShares" class="iercChipVal">60</div>
            </div>

            <div class="iercChip">
                <div class="iercChipIcon"><i class="fas fa-bookmark"></i></div>
                <div class="iercChipTitle">Saves</div>
                <div id="iercValSaves" class="iercChipVal">110</div>
            </div>
        </div>

        <div class="iercGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #e1306c;"></i> Instagram Engagement Rate Industry Standards</h4>
            <ul class="iercGuideList">
                <li><strong>Followers-Based Formula:</strong> <code>((Likes + Comments + Shares + Saves) / Followers) * 100</code>. Standard benchmark for brand deals and sponsor discovery.</li>
                <li><strong>Reach-Based Formula (ERR):</strong> <code>((Likes + Comments + Shares + Saves) / Total Reach) * 100</code>. Best for creators to audit how effectively their content converts viewers who actually see the post.</li>
                <li><strong>Algorithm Weight:</strong> Shares and Saves are weighted 3x heavier by Instagram's ranking algorithm than plain Likes when deciding Explore page distribution.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const audienceInput = document.getElementById('iercAudienceInput');
    const audienceLabel = document.getElementById('iercAudienceLabel');
    const likesInput = document.getElementById('iercLikes');
    const commentsInput = document.getElementById('iercComments');
    const sharesInput = document.getElementById('iercShares');
    const savesInput = document.getElementById('iercSaves');
    const modeTabs = document.querySelectorAll('.iercModeTab');

    const bigRateEl = document.getElementById('iercBigRate');
    const totalEngEl = document.getElementById('iercTotalEngagements');
    const saveRatioEl = document.getElementById('iercSaveRatio');
    const statusBadgeEl = document.getElementById('iercStatusBadge');

    const valLikes = document.getElementById('iercValLikes');
    const valComments = document.getElementById('iercValComments');
    const valShares = document.getElementById('iercValShares');
    const valSaves = document.getElementById('iercValSaves');

    let currentMode = 'followers';

    function calculateER() {
        const base = Math.max(1, parseInt(audienceInput.value) || 1000);
        const likes = Math.max(0, parseInt(likesInput.value) || 0);
        const comments = Math.max(0, parseInt(commentsInput.value) || 0);
        const shares = Math.max(0, parseInt(sharesInput.value) || 0);
        const saves = Math.max(0, parseInt(savesInput.value) || 0);

        const totalEng = likes + comments + shares + saves;
        const er = (totalEng / base) * 100;

        bigRateEl.textContent = `${er.toFixed(2)}%`;
        totalEngEl.textContent = totalEng.toLocaleString();

        const saveRatio = likes > 0 ? ((saves / likes) * 100).toFixed(1) : '0';
        saveRatioEl.textContent = `${saveRatio}%`;

        // Classification
        let badgeText = '✨ Average Engagement';
        let badgeBg = 'rgba(255,255,255,0.15)';

        if (er >= 5.0) {
            badgeText = '🔥 Viral / Top 5% Tier';
            badgeBg = 'rgba(34, 197, 94, 0.3)';
        } else if (er >= 3.5) {
            badgeText = '🚀 High Engagement (Above Average)';
            badgeBg = 'rgba(59, 130, 246, 0.3)';
        } else if (er >= 1.5) {
            badgeText = '✨ Good / Standard Industry Rate';
            badgeBg = 'rgba(255,255,255,0.15)';
        } else {
            badgeText = '⚠️ Low Engagement (< 1.5%)';
            badgeBg = 'rgba(239, 68, 68, 0.3)';
        }

        statusBadgeEl.textContent = badgeText;
        statusBadgeEl.style.background = badgeBg;

        valLikes.textContent = likes.toLocaleString();
        valComments.textContent = comments.toLocaleString();
        valShares.textContent = shares.toLocaleString();
        valSaves.textContent = saves.toLocaleString();
    }

    modeTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            modeTabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            currentMode = this.getAttribute('data-mode');

            if (currentMode === 'reach') {
                audienceLabel.textContent = "Estimated Post Reach (Unique Viewers)";
                audienceInput.value = "12000";
            } else {
                audienceLabel.textContent = "Total Followers Count";
                audienceInput.value = "25000";
            }
            calculateER();
        });
    });

    audienceInput.addEventListener('input', calculateER);
    likesInput.addEventListener('input', calculateER);
    commentsInput.addEventListener('input', calculateER);
    sharesInput.addEventListener('input', calculateER);
    savesInput.addEventListener('input', calculateER);

    calculateER();
});
</script>
@endpush
@endsection
