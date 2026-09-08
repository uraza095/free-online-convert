@extends('layouts.app', ['title' => 'Instagram Keyword Generator - SEO & Explore Search Optimization', 'platforms' => $platforms])

@section('content')
<style>
    .ikgWrap {
        max-width: 920px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ikgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ikgBadge {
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
    .ikgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ikgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ikgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .ikgGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .ikgGrid { grid-template-columns: 1fr; }
    }
    .ikgGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ikgGroupFull {
        grid-column: 1 / -1;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ikgLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .ikgInput, .ikgSelect {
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
    .ikgInput:focus, .ikgSelect:focus {
        border-color: #e1306c;
        box-shadow: 0 0 0 3px rgba(225,48,108,0.15);
    }
    .ikgBtn {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #e1306c 0%, #833ab4 50%, #405de6 100%);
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
    .ikgBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(225,48,108,0.25);
    }

    /* Keyword Intent Sections */
    .ikgResultsWrap {
        display: flex;
        flex-direction: column;
        gap: 16px;
        margin-top: 24px;
    }
    .ikgClusterCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 18px;
        transition: all 0.15s;
    }
    .ikgClusterCard:hover {
        background: #ffffff;
        border-color: #e1306c;
        box-shadow: 0 4px 14px rgba(225,48,108,0.08);
    }
    .ikgClusterHead {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }
    .ikgClusterTitle {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .ikgClusterPills {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    .ikgPill {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        cursor: pointer;
        transition: all 0.15s;
    }
    .ikgPill:hover {
        border-color: #e1306c;
        background: #fff1f2;
        color: #e1306c;
    }
    .ikgCopyClusterBtn {
        padding: 4px 10px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        cursor: pointer;
        transition: all 0.15s;
    }
    .ikgCopyClusterBtn:hover {
        background: #e1306c;
        color: #ffffff;
        border-color: #e1306c;
    }

    .ikgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .ikgGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ikgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ikgWrap">
    <div class="ikgHeader">
        <div class="ikgBadge"><i class="fas fa-magnifying-glass"></i> Instagram SEO & Explore Algorithm</div>
        <h1 class="ikgTitle">Instagram Keyword Generator</h1>
        <p class="ikgSub">Discover high-search-intent keywords to naturally integrate into your Instagram captions, bio, audio name, and alt text for maximum Explore Page organic search visibility.</p>
    </div>

    <div class="ikgCard">
        <div class="ikgGrid">
            <div class="ikgGroupFull">
                <label class="ikgLabel">Core Topic or Content Niche</label>
                <input type="text" id="ikgTopic" class="ikgInput" placeholder="e.g. skin care routine, workout for beginners, digital nomad, home decor" value="skin care routine">
            </div>

            <div class="ikgGroup">
                <label class="ikgLabel">Primary Target Search Intent</label>
                <select id="ikgIntent" class="ikgSelect">
                    <option value="Educational & How-To" selected>Educational & How-To</option>
                    <option value="Inspirational & Aesthetic">Inspirational & Aesthetic</option>
                    <option value="Commercial & Recommendations">Commercial & Product Picks</option>
                    <option value="Trends & Viral Hooks">Trends & Viral Hooks</option>
                </select>
            </div>

            <div class="ikgGroup">
                <label class="ikgLabel">Placement Target</label>
                <select id="ikgPlacement" class="ikgSelect">
                    <option value="Captions & Reels Text" selected>Post Captions & Reels Text</option>
                    <option value="Profile Name & Bio">Profile Name & Bio</option>
                    <option value="Alt Text & Image SEO">Alt Text & Image SEO</option>
                </select>
            </div>
        </div>

        <button id="ikgGenBtn" class="ikgBtn">
            <i class="fas fa-sparkles"></i> Generate Instagram SEO Keywords
        </button>

        <div id="ikgResultsWrap" class="ikgResultsWrap">
            <!-- Populated via JS -->
        </div>

        <div class="ikgGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #e1306c;"></i> How Instagram Search SEO Works</h4>
            <ul class="ikgGuideList">
                <li><strong>Instagram Search Shift (Hashtags to Keywords):</strong> Instagram's search algorithm now parses natural plain text within captions, audio tracks, and user names — not just hashtags.</li>
                <li><strong>First 2 Lines Keyword Density:</strong> Mention your primary 2–3 target keywords naturally within the first sentence of your caption before the "...more" fold.</li>
                <li><strong>Accessibility Alt Text:</strong> Add 2 descriptive keywords in the Instagram "Advanced Settings &gt; Write Alt Text" menu for an extra ranking boost.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const topicInput = document.getElementById('ikgTopic');
    const intentSelect = document.getElementById('ikgIntent');
    const genBtn = document.getElementById('ikgGenBtn');
    const resultsWrap = document.getElementById('ikgResultsWrap');

    function generateKeywords() {
        const topic = topicInput.value.trim() || 'content creation';
        const clean = topic.toLowerCase();

        const clusters = [
            {
                title: "Educational & How-To Keywords",
                icon: "fa-graduation-cap",
                color: "#3b82f6",
                keywords: [
                    `how to start ${clean}`, `best ${clean} for beginners`, `step by step ${clean}`,
                    `${clean} mistakes to avoid`, `${clean} tutorial`, `easy ${clean} tips`,
                    `${clean} guide 2026`, `daily ${clean} breakdown`
                ]
            },
            {
                title: "High-Intent & Recommendation Keywords",
                icon: "fa-bag-shopping",
                color: "#10b981",
                keywords: [
                    `best ${clean} products`, `top rated ${clean}`, `affordable ${clean}`,
                    `must have ${clean}`, `${clean} review`, `${clean} favorites`,
                    `${clean} transformation`, `budget friendly ${clean}`
                ]
            },
            {
                title: "Aesthetic & Lifestyle Search Queries",
                icon: "fa-wand-magic-sparkles",
                color: "#e1306c",
                keywords: [
                    `aesthetic ${clean}`, `${clean} inspiration`, `${clean} morning routine`,
                    `minimalist ${clean}`, `clean ${clean} vibes`, `${clean} diary`,
                    `${clean} moodboard`, `satisfying ${clean}`
                ]
            },
            {
                title: "Viral Curiosity & Hook Phrases",
                icon: "fa-fire",
                color: "#f59e0b",
                keywords: [
                    `secret to ${clean}`, `why your ${clean} isn't working`, `stop doing ${clean} like this`,
                    `the truth about ${clean}`, `${clean} hack nobody talks about`, `${clean} changed my life`
                ]
            }
        ];

        resultsWrap.innerHTML = clusters.map((cluster, idx) => `
            <div class="ikgClusterCard">
                <div class="ikgClusterHead">
                    <div class="ikgClusterTitle">
                        <i class="fas ${cluster.icon}" style="color: ${cluster.color};"></i>
                        ${cluster.title}
                    </div>
                    <button class="ikgCopyClusterBtn" onclick="copyClusterGroup(this, 'clusterList_${idx}')">
                        <i class="fas fa-copy"></i> Copy Group
                    </button>
                </div>
                <div class="ikgClusterPills" id="clusterList_${idx}">
                    ${cluster.keywords.map(kw => `
                        <span class="ikgPill" onclick="copySingleKeyword(this, '${escapeAttr(kw)}')">${kw}</span>
                    `).join('')}
                </div>
            </div>
        `).join('');
    }

    function escapeAttr(str) {
        return str.replace(/'/g, "\\'").replace(/"/g, "&quot;");
    }

    window.copySingleKeyword = function(pill, kw) {
        navigator.clipboard.writeText(kw).then(() => {
            const orig = pill.style.borderColor;
            pill.style.borderColor = '#22c55e';
            pill.style.color = '#15803d';
            setTimeout(() => {
                pill.style.borderColor = orig;
                pill.style.color = '';
            }, 1200);
        });
    };

    window.copyClusterGroup = function(btn, clusterId) {
        const pills = document.querySelectorAll(`#${clusterId} .ikgPill`);
        const text = Array.from(pills).map(p => p.textContent.trim()).join(', ');
        navigator.clipboard.writeText(text).then(() => {
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => btn.innerHTML = orig, 1500);
        });
    };

    genBtn.addEventListener('click', generateKeywords);
    topicInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') generateKeywords();
    });

    generateKeywords();
});
</script>
@endpush
@endsection
