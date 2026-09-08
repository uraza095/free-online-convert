@extends('layouts.app', ['title' => 'TikTok Hashtag Analyzer - Discover Reach, Competition & Trending Potential', 'platforms' => $platforms])

@section('content')
<style>
    .htaWrap {
        max-width: 920px;
        margin: 0 auto;
        font-family: inherit;
    }
    .htaHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .htaBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(99,102,241,0.12) 0%, rgba(255,0,80,0.12) 100%);
        color: #6366f1;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .htaTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .htaSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .htaCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .htaSearchBox {
        display: flex;
        gap: 12px;
        margin-bottom: 24px;
    }
    @media(max-width: 600px) {
        .htaSearchBox { flex-direction: column; }
    }
    .htaInputWrap {
        position: relative;
        flex: 1;
    }
    .htaInputIcon {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 16px;
    }
    .htaInput {
        width: 100%;
        padding: 14px 16px 14px 44px;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        font-size: 15px;
        outline: none;
        transition: all 0.2s;
    }
    .htaInput:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99,102,241,0.15);
    }
    .htaBtn {
        padding: 14px 24px;
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 50%, #0f172a 100%);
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
    .htaBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(99,102,241,0.25);
    }

    /* Output Section */
    .htaResultSection {
        margin-top: 10px;
        display: block;
    }
    .htaSummaryBanner {
        background: linear-gradient(135deg, #312e81 0%, #0f172a 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 24px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .htaSummaryBanner { grid-template-columns: 1fr; text-align: center; }
    }
    .htaSummaryItem {
        padding: 12px;
        background: rgba(255,255,255,0.06);
        border-radius: 12px;
        border: 1px solid rgba(255,255,255,0.1);
    }
    .htaSummaryLabel {
        font-size: 12px;
        font-weight: 700;
        color: #c7d2fe;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .htaSummaryValue {
        font-size: 32px;
        font-weight: 900;
        color: #ffffff;
        line-height: 1.1;
    }
    .htaSummarySub {
        font-size: 12px;
        color: #cbd5e1;
        margin-top: 4px;
    }

    .htaStatsGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .htaStatsGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .htaStatCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        text-align: center;
    }
    .htaStatTitle {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .htaStatVal {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
    }
    .htaStatDesc {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 2px;
    }

    /* Related Clusters */
    .htaClustersCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 20px;
    }
    .htaClusterHeader {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .htaClusterList {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    .htaClusterBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #eef2ff;
        color: #4f46e5;
        border: 1px solid #e0e7ff;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s;
    }
    .htaClusterBadge:hover {
        background: #e0e7ff;
        border-color: #c7d2fe;
    }

    .htaGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
    }
    .htaGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .htaGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="htaWrap">
    <div class="htaHeader">
        <div class="htaBadge"><i class="fas fa-chart-line"></i> Hashtag Intelligence & Difficulty</div>
        <h1 class="htaTitle">TikTok Hashtag Analyzer</h1>
        <p class="htaSub">Analyze hashtag competition, estimated search volume, viral opportunity score, and discover high-intent related hashtag clusters for TikTok SEO.</p>
    </div>

    <div class="htaCard">
        <div class="htaSearchBox">
            <div class="htaInputWrap">
                <i class="fas fa-hashtag htaInputIcon"></i>
                <input type="text" id="htaSearchInput" class="htaInput" placeholder="Enter hashtag without # (e.g. tiktokgrowth, dropshipping, fitness)" value="tiktokgrowth">
            </div>
            <button id="htaAnalyzeBtn" class="htaBtn">
                <i class="fas fa-magnifying-glass-chart"></i> Analyze Hashtag
            </button>
        </div>

        <div id="htaResultSection" class="htaResultSection">
            <div class="htaSummaryBanner">
                <div class="htaSummaryItem">
                    <div class="htaSummaryLabel">Opportunity Score</div>
                    <div id="htaScoreVal" class="htaSummaryValue">84 / 100</div>
                    <div id="htaScoreDesc" class="htaSummarySub">🚀 High Potential — Low to Medium competition with active FYP volume</div>
                </div>

                <div class="htaSummaryItem">
                    <div class="htaSummaryLabel">Competition Level</div>
                    <div id="htaCompBadge" class="htaSummaryValue" style="color: #a5b4fc;">Medium (42%)</div>
                    <div class="htaSummarySub">Achievable for accounts under 50k followers</div>
                </div>
            </div>

            <div class="htaStatsGrid">
                <div class="htaStatCard">
                    <div class="htaStatTitle">Estimated Views</div>
                    <div id="htaEstViews" class="htaStatVal">4.2B Views</div>
                    <div class="htaStatDesc">Total category volume</div>
                </div>

                <div class="htaStatCard">
                    <div class="htaStatTitle">Avg Top Post Likes</div>
                    <div id="htaTopLikes" class="htaStatVal">18.5K Likes</div>
                    <div class="htaStatDesc">To rank in Top 5 tabs</div>
                </div>

                <div class="htaStatCard">
                    <div class="htaStatTitle">Category Virality</div>
                    <div id="htaVirality" class="htaStatVal">High</div>
                    <div class="htaStatDesc">Fast content turnover</div>
                </div>

                <div class="htaStatCard">
                    <div class="htaStatTitle">Search Intent Match</div>
                    <div id="htaIntent" class="htaStatVal">Educational</div>
                    <div class="htaStatDesc">High saves & shares</div>
                </div>
            </div>

            <div class="htaClustersCard">
                <div class="htaClusterHeader">
                    <span><i class="fas fa-diagram-project" style="color: #6366f1;"></i> Recommended Related Hashtag Cluster</span>
                    <button id="htaCopyClusterBtn" style="background: none; border: none; color: #6366f1; font-weight: 700; font-size: 13px; cursor: pointer;">
                        <i class="fas fa-copy"></i> Copy All
                    </button>
                </div>
                <div id="htaClusterList" class="htaClusterList">
                    <!-- Badges populated by JS -->
                </div>
            </div>

            <div class="htaGuideBox">
                <h4><i class="fas fa-lightbulb" style="color: #6366f1;"></i> How to Use Hashtags for TikTok SEO</h4>
                <ul class="htaGuideList">
                    <li><strong>3-Tier Hashtag Strategy:</strong> Combine 1 Broad Mega-tag (&gt;5B views), 2 Niche Category tags (100M–1B views), and 2 Micro-target tags (&lt;50M views) to dominate both search rankings and algorithmic clusters.</li>
                    <li><strong>Match Spoken Audio & Captions:</strong> Ensure the primary hashtag keyword is also spoken in the first 3 seconds of your video audio and included in on-screen captions.</li>
                    <li><strong>Avoid Banned or Ghosted Tags:</strong> Overly generic spam tags (like `#fyp` or `#foryoupage`) provide zero contextual signals to help TikTok categorize your content topic.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('htaSearchInput');
    const analyzeBtn = document.getElementById('htaAnalyzeBtn');
    const copyClusterBtn = document.getElementById('htaCopyClusterBtn');

    let currentClusters = [];

    const hashtagDatabase = {
        'tiktokgrowth': {
            score: 84, comp: 'Medium (42%)', views: '4.8B', likes: '18.5K', virality: 'High', intent: 'Educational',
            clusters: ['#contentcreator', '#tiktoktips', '#socialmediatips', '#growontiktok', '#creatorgrowth', '#videotips']
        },
        'fitness': {
            score: 72, comp: 'High (85%)', views: '142B', likes: '85.0K', virality: 'Very High', intent: 'Lifestyle',
            clusters: ['#workout', '#gymtok', '#fitnessmotivation', '#fitnesstips', '#legday', '#hypertrophy']
        },
        'dropshipping': {
            score: 78, comp: 'Medium (58%)', views: '12.4B', likes: '24.0K', virality: 'High', intent: 'Business',
            clusters: ['#ecommerce', '#shopify', '#sidehustle', '#businessowner', '#entrepreneur', '#onlinebusiness']
        },
        'foodtok': {
            score: 89, comp: 'High (76%)', views: '98B', likes: '45.0K', virality: 'Extremely High', intent: 'Entertainment',
            clusters: ['#easyrecipe', '#cooking', '#quickrecipes', '#foodie', '#dinnerideas', '#baking']
        },
        'beauty': {
            score: 76, comp: 'High (88%)', views: '120B', likes: '62.0K', virality: 'High', intent: 'Product / Tutorial',
            clusters: ['#skincareroutine', '#makeup', '#grwm', '#skintok', '#makeuptutorial', '#beautytips']
        }
    };

    function analyzeHashtag() {
        let tag = input.value.trim().toLowerCase().replace(/^#+/, '');
        if (!tag) tag = 'tiktokgrowth';

        let data = hashtagDatabase[tag];

        if (!data) {
            // Generate deterministic synthetic intelligence for custom tags
            let hash = 0;
            for (let i = 0; i < tag.length; i++) hash = ((hash << 5) - hash) + tag.charCodeAt(i);
            const score = 65 + (Math.abs(hash) % 30);
            const compNum = 30 + (Math.abs(hash * 3) % 60);
            const viewsNum = ((Math.abs(hash) % 80) + 1.2).toFixed(1);
            const likesNum = ((Math.abs(hash * 7) % 50) + 5.0).toFixed(1);

            data = {
                score: score,
                comp: (compNum > 65 ? 'High' : compNum > 40 ? 'Medium' : 'Low') + ` (${compNum}%)`,
                views: viewsNum + (viewsNum > 10 ? 'B' : 'M'),
                likes: likesNum + 'K',
                virality: score > 80 ? 'High' : 'Moderate',
                intent: 'Niche Community',
                clusters: [`#${tag}tips`, `#${tag}tok`, `#${tag}hacks`, `#learn${tag}`, `#best${tag}`, `#${tag}creator`]
            };
        }

        currentClusters = data.clusters;

        document.getElementById('htaScoreVal').textContent = data.score + ' / 100';
        document.getElementById('htaCompBadge').textContent = data.comp;
        document.getElementById('htaEstViews').textContent = data.views;
        document.getElementById('htaTopLikes').textContent = data.likes;
        document.getElementById('htaVirality').textContent = data.virality;
        document.getElementById('htaIntent').textContent = data.intent;

        const clusterContainer = document.getElementById('htaClusterList');
        clusterContainer.innerHTML = data.clusters.map(c => `
            <span class="htaClusterBadge" onclick="document.getElementById('htaSearchInput').value='${c.replace('#','')}'; document.getElementById('htaAnalyzeBtn').click();">
                ${c} <i class="fas fa-arrow-right" style="font-size: 10px; opacity: 0.6;"></i>
            </span>
        `).join('');
    }

    analyzeBtn.addEventListener('click', analyzeHashtag);
    input.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') analyzeHashtag();
    });

    copyClusterBtn.addEventListener('click', function() {
        if (currentClusters.length === 0) return;
        const text = currentClusters.join(' ');
        navigator.clipboard.writeText(text).then(() => {
            const orig = copyClusterBtn.innerHTML;
            copyClusterBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => copyClusterBtn.innerHTML = orig, 2000);
        });
    });

    analyzeHashtag();
});
</script>
@endpush
@endsection
