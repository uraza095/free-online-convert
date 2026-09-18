@extends('layouts.app', ['title' => 'Instagram Reach Calculator - Organic Reach Rate & Explore Forecaster', 'platforms' => $platforms])

@section('content')
<style>
    .ircWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ircHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ircBadge {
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
    .ircTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ircSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ircCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .ircLayout {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 24px;
    }
    @media(max-width: 860px) {
        .ircLayout { grid-template-columns: 1fr; }
    }

    .ircGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .ircGrid { grid-template-columns: 1fr; }
    }
    .ircGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ircGroupFull {
        grid-column: 1 / -1;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ircLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .ircInput, .ircSelect {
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
    .ircInput:focus, .ircSelect:focus {
        border-color: #e1306c;
        box-shadow: 0 0 0 3px rgba(225,48,108,0.15);
    }

    /* Reach Score Output Card */
    .ircScoreBox {
        background: linear-gradient(135deg, #312e81 0%, #701a75 50%, #e11d48 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 24px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .ircScoreHead {
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        color: #fbcfe8;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .ircBigReach {
        font-size: 38px;
        font-weight: 900;
        color: #ffffff;
        margin-bottom: 16px;
    }
    .ircBreakdownList {
        display: flex;
        flex-direction: column;
        gap: 10px;
        border-top: 1px solid rgba(255,255,255,0.2);
        padding-top: 16px;
        margin-bottom: 16px;
    }
    .ircBreakdownRow {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
    }
    .ircBreakdownLabel {
        color: #fce7f3;
    }
    .ircBreakdownVal {
        font-weight: 800;
        color: #ffffff;
    }
    .ircStatusTag {
        background: rgba(255,255,255,0.18);
        backdrop-filter: blur(4px);
        color: #ffffff;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        text-align: center;
    }

    /* Format Comparison Cards */
    .ircFormatsGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-top: 24px;
    }
    @media(max-width: 768px) {
        .ircFormatsGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .ircFormatCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
        transition: all 0.15s;
    }
    .ircFormatCard:hover {
        background: #ffffff;
        border-color: #e1306c;
        box-shadow: 0 4px 12px rgba(225,48,108,0.1);
        transform: translateY(-2px);
    }
    .ircFormatIcon {
        font-size: 18px;
        color: #e1306c;
        margin-bottom: 4px;
    }
    .ircFormatTitle {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .ircFormatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
    }

    .ircGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .ircGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ircGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ircWrap">
    <div class="ircHeader">
        <div class="ircBadge"><i class="fas fa-chart-pie"></i> Algorithm Distribution & Explore Reach</div>
        <h1 class="ircTitle">Instagram Reach Calculator</h1>
        <p class="ircSub">Calculate your Organic Reach Rate (Reach %), evaluate the non-follower Explore page discovery split, and compare reach efficiency across Reels, Carousels, and Stories.</p>
    </div>

    <div class="ircCard">
        <div class="ircLayout">
            <div>
                <div class="ircGrid">
                    <div class="ircGroup">
                        <label class="ircLabel">Total Account Followers</label>
                        <input type="number" id="ircFollowers" class="ircInput" placeholder="e.g. 20000" value="20000" min="100" step="500">
                    </div>

                    <div class="ircGroup">
                        <label class="ircLabel">Content Format</label>
                        <select id="ircFormat" class="ircSelect">
                            <option value="reel" selected>Instagram Reel (Short Video - Highest Reach)</option>
                            <option value="carousel">Feed Carousel (Multi-Slide)</option>
                            <option value="photo">Single Photo Post</option>
                            <option value="story">Story (Followers Only)</option>
                        </select>
                    </div>

                    <div class="ircGroup">
                        <label class="ircLabel">Post Engagement Level</label>
                        <select id="ircEngagementLevel" class="ircSelect">
                            <option value="1.6">Viral High Shares & Saves (Top 10%)</option>
                            <option value="1.2" selected>Above Average Interaction</option>
                            <option value="1.0">Standard / Typical Engagement</option>
                            <option value="0.75">Lower Engagement (Few comments/shares)</option>
                        </select>
                    </div>

                    <div class="ircGroup">
                        <label class="ircLabel">Average Views per Post / Reel</label>
                        <input type="number" id="ircActualViews" class="ircInput" placeholder="e.g. 18500" value="18500" min="50" step="500">
                    </div>
                </div>
            </div>

            <!-- Reach Result Card -->
            <div>
                <div class="ircScoreBox">
                    <div>
                        <div class="ircScoreHead">Est. Unique Account Reach</div>
                        <div id="ircTotalReach" class="ircBigReach">14,800</div>

                        <div class="ircBreakdownList">
                            <div class="ircBreakdownRow">
                                <span class="ircBreakdownLabel">Organic Reach Rate:</span>
                                <span id="ircReachRate" class="ircBreakdownVal">74.0%</span>
                            </div>
                            <div class="ircBreakdownRow">
                                <span class="ircBreakdownLabel">Non-Follower Explore %:</span>
                                <span id="ircNonFollowerSplit" class="ircBreakdownVal">68% Non-Followers</span>
                            </div>
                            <div class="ircBreakdownRow">
                                <span class="ircBreakdownLabel">Impression Frequency:</span>
                                <span id="ircFrequency" class="ircBreakdownVal">1.25 views / user</span>
                            </div>
                        </div>
                    </div>

                    <div id="ircStatusTag" class="ircStatusTag">🔥 High Explore Algorithm Distribution</div>
                </div>
            </div>
        </div>

        <!-- 4 Formats Reach Benchmark Grid -->
        <div class="ircFormatsGrid">
            <div class="ircFormatCard">
                <div class="ircFormatIcon"><i class="fas fa-video"></i></div>
                <div class="ircFormatTitle">Reels Avg Reach</div>
                <div id="ircBenchReel" class="ircFormatVal">60% - 150%+</div>
            </div>

            <div class="ircFormatCard">
                <div class="ircFormatIcon"><i class="fas fa-images"></i></div>
                <div class="ircFormatTitle">Carousel Reach</div>
                <div id="ircBenchCarousel" class="ircFormatVal">20% - 35%</div>
            </div>

            <div class="ircFormatCard">
                <div class="ircFormatIcon"><i class="fas fa-image"></i></div>
                <div class="ircFormatTitle">Photo Reach</div>
                <div id="ircBenchPhoto" class="ircFormatVal">12% - 22%</div>
            </div>

            <div class="ircFormatCard">
                <div class="ircFormatIcon"><i class="fas fa-clock"></i></div>
                <div class="ircFormatTitle">Story View Rate</div>
                <div id="ircBenchStory" class="ircFormatVal">5% - 10%</div>
            </div>
        </div>

        <div class="ircGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #e1306c;"></i> How Instagram Measures Reach vs. Impressions</h4>
            <ul class="ircGuideList">
                <li><strong>Reach (Unique People):</strong> The total number of unique individual accounts that saw your post at least once.</li>
                <li><strong>Impressions (Total Views):</strong> The total number of times your post was rendered on screen (including repeat views by the same person).</li>
                <li><strong>Reach Rate Formula:</strong> <code>(Total Unique Reach / Total Followers) * 100</code>. On Reels, this can exceed 100%+ when recommended on Explore to non-followers.</li>
            </ul>
        </div>
    </div>

        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_42582edc" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(236, 72, 153, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-instagram"></i> Calculate Reach
            </button>
            <button type="button" id="btnResetTool_42582edc" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const followersInput = document.getElementById('ircFollowers');
    const formatSelect = document.getElementById('ircFormat');
    const engSelect = document.getElementById('ircEngagementLevel');
    const viewsInput = document.getElementById('ircActualViews');

    const totalReachEl = document.getElementById('ircTotalReach');
    const reachRateEl = document.getElementById('ircReachRate');
    const nonFollowerSplitEl = document.getElementById('ircNonFollowerSplit');
    const frequencyEl = document.getElementById('ircFrequency');
    const statusTagEl = document.getElementById('ircStatusTag');

    function calculateReach() {
        const followers = Math.max(10, parseInt(followersInput.value) || 10000);
        const views = Math.max(10, parseInt(viewsInput.value) || 5000);
        const format = formatSelect.value;
        const engMultiplier = parseFloat(engSelect.value) || 1.0;

        // Frequency multiplier (views per reach)
        let freq = 1.22;
        let nonFollowerPct = 65;

        if (format === 'reel') {
            freq = 1.25;
            nonFollowerPct = Math.min(95, Math.round(60 * engMultiplier));
        } else if (format === 'carousel') {
            freq = 1.35; // carousels get re-shown with slide 2
            nonFollowerPct = Math.min(60, Math.round(25 * engMultiplier));
        } else if (format === 'photo') {
            freq = 1.15;
            nonFollowerPct = Math.min(45, Math.round(15 * engMultiplier));
        } else if (format === 'story') {
            freq = 1.05;
            nonFollowerPct = 2; // Stories reach almost entirely followers
        }

        const calculatedReach = Math.round(views / freq);
        const reachRate = ((calculatedReach / followers) * 100).toFixed(1);

        totalReachEl.textContent = calculatedReach.toLocaleString();
        reachRateEl.textContent = `${reachRate}%`;
        nonFollowerSplitEl.textContent = `${nonFollowerPct}% Non-Followers`;
        frequencyEl.textContent = `${freq.toFixed(2)} views / user`;

        if (parseFloat(reachRate) >= 60.0) {
            statusTagEl.textContent = "🔥 Viral / Explore Feed Domination";
            statusTagEl.style.background = "rgba(225, 29, 72, 0.35)";
        } else if (parseFloat(reachRate) >= 25.0) {
            statusTagEl.textContent = "🚀 Strong Above Average Distribution";
            statusTagEl.style.background = "rgba(255, 255, 255, 0.2)";
        } else {
            statusTagEl.textContent = "✨ Normal Follower-Base Reach";
            statusTagEl.style.background = "rgba(255, 255, 255, 0.15)";
        }
    }

    followersInput.addEventListener('input', calculateReach);
    formatSelect.addEventListener('change', calculateReach);
    engSelect.addEventListener('change', calculateReach);
    viewsInput.addEventListener('input', calculateReach);

    calculateReach();

    const btnSubmit = document.getElementById('btnSubmitTool_42582edc');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculateReach();
        });
    }
    const btnReset = document.getElementById('btnResetTool_42582edc');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calculateReach();
        });
    }
});
</script>
@endpush
@endsection
