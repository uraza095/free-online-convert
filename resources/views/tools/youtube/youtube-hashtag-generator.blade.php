@extends('layouts.app', ['title' => 'YouTube Hashtag Generator - Video & Shorts SEO Tags', 'platforms' => $platforms])

@section('content')
<style>
    .yhgWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .yhgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .yhgBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(255,0,0,0.12) 0%, rgba(200,0,0,0.08) 100%);
        color: #ff0000;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .yhgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .yhgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .yhgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .yhgControls {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr auto;
        gap: 12px;
        align-items: flex-end;
        margin-bottom: 24px;
    }
    @media(max-width: 860px) {
        .yhgControls { grid-template-columns: 1fr 1fr; }
    }
    @media(max-width: 540px) {
        .yhgControls { grid-template-columns: 1fr; }
    }
    .yhgGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .yhgLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .yhgInput, .yhgSelect {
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
    .yhgInput:focus, .yhgSelect:focus {
        border-color: #ff0000;
        box-shadow: 0 0 0 3px rgba(255,0,0,0.12);
    }
    .yhgGenerateBtn {
        background: linear-gradient(135deg, #ff0000 0%, #cc0000 100%);
        color: #ffffff;
        font-weight: 800;
        font-size: 14px;
        padding: 13px 24px;
        border-radius: 10px;
        border: none;
        cursor: pointer;
        transition: all 0.15s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        justify-content: center;
        white-space: nowrap;
    }
    .yhgGenerateBtn:hover {
        opacity: 0.95;
        transform: translateY(-1px);
    }

    /* Live YouTube Title Mockup */
    .yhgMockupBox {
        background: #0f172a;
        border-radius: 12px;
        padding: 18px 22px;
        margin-bottom: 24px;
        color: #ffffff;
    }
    .yhgMockupHeader {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        color: #94a3b8;
        letter-spacing: 0.05em;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .yhgTop3Tags {
        color: #3b82f6;
        font-weight: 700;
        font-size: 13px;
        margin-bottom: 4px;
    }
    .yhgMockTitle {
        font-size: 17px;
        font-weight: 800;
        color: #ffffff;
    }

    /* 3 Clusters Output Grid */
    .yhgClustersGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }
    @media(max-width: 768px) {
        .yhgClustersGrid { grid-template-columns: 1fr; }
    }
    .yhgClusterCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .yhgClusterHead {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }
    .yhgClusterBadge {
        font-size: 11.5px;
        font-weight: 800;
        padding: 3px 8px;
        border-radius: 5px;
        text-transform: uppercase;
    }
    .tierPrimary { background: rgba(255,0,0,0.1); color: #ff0000; }
    .tierTrending { background: rgba(147,51,234,0.1); color: #9333ea; }
    .tierLongtail { background: rgba(37,99,235,0.1); color: #2563eb; }

    .yhgTagsList {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 14px;
    }
    .yhgTagChip {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #0f172a;
        font-size: 12px;
        font-weight: 600;
        padding: 5px 10px;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.15s;
    }
    .yhgTagChip:hover {
        border-color: #ff0000;
        color: #ff0000;
    }
    .yhgClusterFoot {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #e2e8f0;
        padding-top: 10px;
    }

    /* Batch Copy Toolbar */
    .yhgToolbar {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .yhgCounterNotice {
        font-size: 13px;
        color: #334155;
        font-weight: 600;
    }
    .yhgCopyAllBtn {
        background: linear-gradient(135deg, #ff0000 0%, #cc0000 100%);
        color: #ffffff;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s;
    }
    .yhgCopyAllBtn:hover {
        opacity: 0.95;
        transform: translateY(-1px);
    }

    .yhgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .yhgGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .yhgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="yhgWrap">
    <div class="yhgHeader">
        <div class="yhgBadge"><i class="fab fa-youtube"></i> YouTube Video & Shorts Tag Engine</div>
        <h1 class="yhgTitle">YouTube Hashtag Generator</h1>
        <p class="yhgSub">Generate high-ranking YouTube hashtags categorized by search intent, inspect the 3-tag video title placement preview, and optimize for YouTube SEO discovery.</p>
    </div>

    <div class="yhgCard">
        <div class="yhgControls">
            <div class="yhgGroup">
                <label class="yhgLabel">Video Topic / Title</label>
                <input type="text" id="yhgTopic" class="yhgInput" placeholder="e.g. How to grow on YouTube, Python for Beginners..." value="How to Grow on YouTube in 2026">
            </div>

            <div class="yhgGroup">
                <label class="yhgLabel">Video Format</label>
                <select id="yhgFormat" class="yhgSelect">
                    <option value="both" selected>Standard Long Video & Shorts</option>
                    <option value="shorts">YouTube Shorts (#Shorts)</option>
                    <option value="long">Long-Form Video (10+ min)</option>
                </select>
            </div>

            <div class="yhgGroup">
                <label class="yhgLabel">Channel Category</label>
                <select id="yhgNiche" class="yhgSelect">
                    <option value="tech" selected>Tech & AI</option>
                    <option value="education">Education & How-To</option>
                    <option value="gaming">Gaming & Entertainment</option>
                    <option value="finance">Business & Finance</option>
                    <option value="fitness">Fitness & Health</option>
                </select>
            </div>

            <button type="button" id="yhgGenerateBtn" class="yhgGenerateBtn">
                <i class="fas fa-wand-magic-sparkles"></i> Generate Tags
            </button>
        </div>

        <!-- YouTube Video Header Simulation -->
        <div class="yhgMockupBox">
            <div class="yhgMockupHeader"><i class="fab fa-youtube" style="color: #ff0000;"></i> YouTube Video Title Preview</div>
            <div id="yhgTop3Tags" class="yhgTop3Tags">#YouTubeGrowth #ContentCreator #GrowOnYouTube</div>
            <div id="yhgMockTitle" class="yhgMockTitle">How to Grow on YouTube in 2026 (0 to 100k Subscribers Full Guide)</div>
        </div>

        <!-- 3 Clusters Output -->
        <div class="yhgClustersGrid">
            <!-- 1. Primary Keyword Tags -->
            <div class="yhgClusterCard">
                <div>
                    <div class="yhgClusterHead">
                        <span class="yhgClusterBadge tierPrimary"><i class="fas fa-bullseye"></i> High-Intent Primary</span>
                        <span style="font-size: 11px; color: #64748b;">Top 3 Title Placement</span>
                    </div>
                    <div class="yhgTagsList" id="clusterPrimary">
                        <!-- Rendered by JS -->
                    </div>
                </div>
                <div class="yhgClusterFoot">
                    <span style="font-size: 11.5px; color: #64748b;">High algorithmic weight</span>
                    <button type="button" class="yhgTagChip" onclick="copyCluster('clusterPrimary')"><i class="fas fa-copy"></i> Copy</button>
                </div>
            </div>

            <!-- 2. Shorts & Trending Tags -->
            <div class="yhgClusterCard">
                <div>
                    <div class="yhgClusterHead">
                        <span class="yhgClusterBadge tierTrending"><i class="fas fa-bolt"></i> Shorts & Viral</span>
                        <span style="font-size: 11px; color: #64748b;">Browse & Feed</span>
                    </div>
                    <div class="yhgTagsList" id="clusterTrending">
                        <!-- Rendered by JS -->
                    </div>
                </div>
                <div class="yhgClusterFoot">
                    <span style="font-size: 11.5px; color: #64748b;">Algorithm discovery</span>
                    <button type="button" class="yhgTagChip" onclick="copyCluster('clusterTrending')"><i class="fas fa-copy"></i> Copy</button>
                </div>
            </div>

            <!-- 3. Long-Tail Search Tags -->
            <div class="yhgClusterCard">
                <div>
                    <div class="yhgClusterHead">
                        <span class="yhgClusterBadge tierLongtail"><i class="fas fa-magnifying-glass"></i> Long-Tail SEO</span>
                        <span style="font-size: 11px; color: #64748b;">Suggested Videos</span>
                    </div>
                    <div class="yhgTagsList" id="clusterLongtail">
                        <!-- Rendered by JS -->
                    </div>
                </div>
                <div class="yhgClusterFoot">
                    <span style="font-size: 11.5px; color: #64748b;">Low competition</span>
                    <button type="button" class="yhgTagChip" onclick="copyCluster('clusterLongtail')"><i class="fas fa-copy"></i> Copy</button>
                </div>
            </div>
        </div>

        <!-- Toolbar -->
        <div class="yhgToolbar">
            <div class="yhgCounterNotice">
                <i class="fas fa-check-circle" style="color: #16a34a; margin-right: 6px;"></i>
                <span id="yhgTagCounter">Showing 15 Recommended SEO Tags (Optimal Description Count)</span>
            </div>
            <button type="button" id="yhgCopyAllBtn" class="yhgCopyAllBtn">
                <i class="fas fa-copy"></i> Copy All 15 Tags
            </button>
        </div>

        <div class="yhgGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #ff0000;"></i> YouTube Official Hashtag Rules & Best Practices</h4>
            <ul class="yhgGuideList">
                <li><strong>The 3-Hashtag Title Rule:</strong> YouTube automatically takes the <strong>first 3 hashtags</strong> found in your video description and renders them prominently above your video title. Place your highest-intent tags first!</li>
                <li><strong>The 15-Hashtag Limit (Over-tagging Penalty):</strong> If your video description contains more than 15 hashtags, YouTube's search algorithm ignores ALL hashtags on that video. Keep your count strictly between 3 and 10 tags.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const topicInput = document.getElementById('yhgTopic');
    const formatSelect = document.getElementById('yhgFormat');
    const nicheSelect = document.getElementById('yhgNiche');
    const generateBtn = document.getElementById('yhgGenerateBtn');

    const top3TagsEl = document.getElementById('yhgTop3Tags');
    const mockTitleEl = document.getElementById('yhgMockTitle');
    const clusterPrimary = document.getElementById('clusterPrimary');
    const clusterTrending = document.getElementById('clusterTrending');
    const clusterLongtail = document.getElementById('clusterLongtail');
    const copyAllBtn = document.getElementById('yhgCopyAllBtn');

    function cleanTopic(t) {
        return t.replace(/[^a-zA-Z0-9 ]/g, '').trim();
    }

    function toCamelCase(str) {
        return str.split(' ').map(w => w.charAt(0).toUpperCase() + w.slice(1).toLowerCase()).join('');
    }

    function generateTags() {
        const rawTopic = topicInput.value.trim() || 'YouTube Growth';
        const clean = cleanTopic(rawTopic);
        const format = formatSelect.value;
        const niche = nicheSelect.value;

        const mainTag = toCamelCase(clean);
        mockTitleEl.textContent = `${rawTopic} (Full Video Guide)`;

        // 1. Primary Tags
        let primary = [
            `#${mainTag}`,
            `#${mainTag}2026`,
            `#${mainTag}Tips`,
            `#${toCamelCase(niche)}`,
            `#ContentCreator`
        ];

        // 2. Trending & Shorts Tags
        let trending = [
            `#Shorts`,
            `#YouTubeShorts`,
            `#Viral`,
            `#CreatorEconomy`,
            `#Trending`
        ];
        if (format === 'long') {
            trending[0] = `#FullGuide`;
            trending[1] = `#Tutorial`;
        }

        // 3. Long-tail Specific Tags
        let longtail = [
            `#HowTo${mainTag}`,
            `#${mainTag}Tutorial`,
            `#${mainTag}ForBeginners`,
            `#${mainTag}Strategy`,
            `#Best${mainTag}Tips`
        ];

        // Update Top 3 Above-Title Display
        top3TagsEl.textContent = `${primary[0]} ${primary[1]} ${primary[2]}`;

        clusterPrimary.innerHTML = primary.map(t => `<span class="yhgTagChip" onclick="copySingleTag('${t}')">${t}</span>`).join('');
        clusterTrending.innerHTML = trending.map(t => `<span class="yhgTagChip" onclick="copySingleTag('${t}')">${t}</span>`).join('');
        clusterLongtail.innerHTML = longtail.map(t => `<span class="yhgTagChip" onclick="copySingleTag('${t}')">${t}</span>`).join('');
    }

    window.copySingleTag = function(tag) {
        navigator.clipboard.writeText(tag).then(() => {
            alert(`Copied ${tag}`);
        });
    };

    window.copyCluster = function(clusterId) {
        const chips = Array.from(document.getElementById(clusterId).querySelectorAll('.yhgTagChip')).map(c => c.textContent);
        navigator.clipboard.writeText(chips.join(' ')).then(() => {
            alert(`Copied: ${chips.join(' ')}`);
        });
    };

    copyAllBtn.addEventListener('click', function() {
        const allTags = Array.from(document.querySelectorAll('.yhgTagChip')).map(c => c.textContent.trim()).filter(t => t.startsWith('#'));
        const unique = Array.from(new Set(allTags)).slice(0, 15);
        navigator.clipboard.writeText(unique.join(' ')).then(() => {
            const orig = copyAllBtn.innerHTML;
            copyAllBtn.innerHTML = '<i class="fas fa-check"></i> Copied 15 Tags!';
            setTimeout(() => copyAllBtn.innerHTML = orig, 2000);
        });
    });

    generateBtn.addEventListener('click', generateTags);
    formatSelect.addEventListener('change', generateTags);
    nicheSelect.addEventListener('change', generateTags);
    topicInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') generateTags();
    });

    generateTags();
});
</script>
@endpush
@endsection
