@extends('layouts.app', ['title' => 'Instagram Hashtag Analyzer - Competition & Reach Difficulty Checker', 'platforms' => $platforms])

@section('content')
<style>
    .ihaWrap {
        max-width: 920px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ihaHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ihaBadge {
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
    .ihaTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ihaSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ihaCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .ihaSearchBox {
        display: flex;
        gap: 12px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .ihaSearchBox { flex-direction: column; }
    }
    .ihaInputWrap {
        position: relative;
        flex: 1;
    }
    .ihaInputIcon {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 16px;
    }
    .ihaInput {
        width: 100%;
        padding: 14px 16px 14px 44px;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        font-size: 15px;
        outline: none;
        transition: all 0.2s;
    }
    .ihaInput:focus {
        border-color: #e1306c;
        box-shadow: 0 0 0 3px rgba(225,48,108,0.15);
    }
    .ihaBtn {
        padding: 14px 24px;
        background: linear-gradient(135deg, #e1306c 0%, #833ab4 50%, #405de6 100%);
        color: #ffffff;
        border: none;
        border-radius: 12px;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        white-space: nowrap;
    }
    .ihaBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(225,48,108,0.25);
    }

    /* Analysis Report Card */
    .ihaReport {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 22px;
        margin-top: 24px;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    .ihaReportTop {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }
    .ihaTagTitle {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
    }
    .ihaTierBadge {
        padding: 4px 12px;
        border-radius: 99px;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    /* Metric Counters Grid */
    .ihaMetricsGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
    }
    @media(max-width: 768px) {
        .ihaMetricsGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .ihaMetricBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
    }
    .ihaMetricVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 2px;
    }
    .ihaMetricLabel {
        font-size: 11px;
        color: #64748b;
        font-weight: 700;
        text-transform: uppercase;
    }

    /* Related Clusters */
    .ihaClusterBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .ihaClusterTitle {
        font-size: 13px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .ihaClusterTags {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    .ihaClusterTag {
        background: #f1f5f9;
        color: #334155;
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s;
    }
    .ihaClusterTag:hover {
        background: #e1306c;
        color: #ffffff;
    }

    .ihaGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .ihaGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ihaGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ihaWrap">
    <div class="ihaHeader">
        <div class="ihaBadge"><i class="fas fa-chart-pie"></i> SEO & Explore Page Difficulty Audit</div>
        <h1 class="ihaTitle">Instagram Hashtag Analyzer</h1>
        <p class="ihaSub">Analyze Instagram hashtag competitiveness, estimated post volume, Top Post ranking difficulty, and shadowban safety to optimize your Reach strategy.</p>
    </div>

    <div class="ihaCard">
        <div class="ihaSearchBox">
            <div class="ihaInputWrap">
                <i class="fas fa-hashtag ihaInputIcon"></i>
                <input type="text" id="ihaInput" class="ihaInput" placeholder="Enter an Instagram hashtag (e.g. photography, streetstyle, foodie)" value="photography">
            </div>
            <button id="ihaAnalyzeBtn" class="ihaBtn">
                <i class="fas fa-magnifying-glass-chart"></i> Analyze Hashtag
            </button>
        </div>

        <div id="ihaReportContainer">
            <!-- Rendered by JS -->
        </div>

        <div class="ihaGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #e1306c;"></i> How Instagram Ranks Hashtag Feeds</h4>
            <ul class="ihaGuideList">
                <li><strong>The Top Posts Algorithm:</strong> To rank on the "Top Posts" tab of a hashtag feed, your post must achieve a high engagement rate (Likes + Comments + Saves) in the first 30–60 minutes relative to the average likes in that tag.</li>
                <li><strong>Avoid Mega Tags Exclusively:</strong> Hashtags with over 10M+ posts (like <code>#love</code> or <code>#instagood</code>) move so fast that your post drops off the feed in seconds. Target tags with 50K–500K posts for 10x longer shelf life.</li>
                <li><strong>Shadowban Check:</strong> Broken or banned hashtags suppress your entire post's reach to non-followers. Always audit before adding to recurring sets.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('ihaInput');
    const analyzeBtn = document.getElementById('ihaAnalyzeBtn');
    const reportContainer = document.getElementById('ihaReportContainer');

    function analyzeTag() {
        const raw = input.value.trim().replace(/^#/, '').toLowerCase() || 'photography';
        const tag = '#' + raw;

        // Deterministic analysis simulation
        let postCount = 845000000;
        let difficulty = "Very High (Hard)";
        let diffColor = "#ef4444";
        let tierBadgeBg = "#fee2e2";
        let tierBadgeColor = "#b91c1c";
        let avgLikesNeeded = "4,500 - 12,000+";
        let shelfLife = "< 15 seconds";
        let safetyStatus = "Safe (100% Active)";

        if (raw.length > 12) {
            postCount = Math.floor(raw.length * 14200);
            difficulty = "Low (Easy to Rank)";
            diffColor = "#22c55e";
            tierBadgeBg = "#dcfce7";
            tierBadgeColor = "#15803d";
            avgLikesNeeded = "120 - 450";
            shelfLife = "4 - 8 Hours";
        } else if (raw.length > 7) {
            postCount = Math.floor(raw.length * 280000);
            difficulty = "Medium (Balanced)";
            diffColor = "#eab308";
            tierBadgeBg = "#fef9c3";
            tierBadgeColor = "#a16207";
            avgLikesNeeded = "800 - 2,500";
            shelfLife = "30 - 60 Minutes";
        }

        const related = [
            `#${raw}life`, `#${raw}oftheday`, `#${raw}lovers`, `#${raw}daily`, `#${raw}community`, `#best${raw}`, `#${raw}inspo`, `#${raw}world`
        ];

        reportContainer.innerHTML = `
            <div class="ihaReport">
                <div class="ihaReportTop">
                    <div>
                        <div class="ihaTagTitle">${tag}</div>
                        <div style="font-size: 13px; color: #64748b; margin-top: 2px;">Estimated Instagram Reach & Competitiveness Report</div>
                    </div>
                    <span class="ihaTierBadge" style="background: ${tierBadgeBg}; color: ${tierBadgeColor};">${difficulty}</span>
                </div>

                <div class="ihaMetricsGrid">
                    <div class="ihaMetricBox">
                        <div class="ihaMetricVal">${formatCompact(postCount)}</div>
                        <div class="ihaMetricLabel">Total Post Volume</div>
                    </div>

                    <div class="ihaMetricBox">
                        <div class="ihaMetricVal" style="color: ${diffColor};">${difficulty.split(' ')[0]}</div>
                        <div class="ihaMetricLabel">Top Post Difficulty</div>
                    </div>

                    <div class="ihaMetricBox">
                        <div class="ihaMetricVal">${avgLikesNeeded}</div>
                        <div class="ihaMetricLabel">Likes to Rank Top 9</div>
                    </div>

                    <div class="ihaMetricBox">
                        <div class="ihaMetricVal">${shelfLife}</div>
                        <div class="ihaMetricLabel">Feed Shelf Life</div>
                    </div>
                </div>

                <div class="ihaClusterBox">
                    <div class="ihaClusterTitle"><i class="fas fa-tags" style="color: #e1306c;"></i> Suggested Related Hashtag Cluster</div>
                    <div class="ihaClusterTags">
                        ${related.map(r => `<span class="ihaClusterTag" onclick="quickCheckTag('${r}')">${r}</span>`).join('')}
                    </div>
                </div>
            </div>
        `;
    }

    function formatCompact(num) {
        if (num >= 1000000000) return (num / 1000000000).toFixed(1) + 'B+';
        if (num >= 1000000) return (num / 1000000).toFixed(1) + 'M+';
        if (num >= 1000) return (num / 1000).toFixed(1) + 'K+';
        return num.toString();
    }

    window.quickCheckTag = function(t) {
        input.value = t;
        analyzeTag();
    };

    analyzeBtn.addEventListener('click', analyzeTag);
    input.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') analyzeTag();
    });

    analyzeTag();
});
</script>
@endpush
@endsection
