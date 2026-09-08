@extends('layouts.app', ['title' => 'YouTube Keyword Generator - Search Intent & Long-Tail SEO Keywords', 'platforms' => $platforms])

@section('content')
<style>
    .ykgWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ykgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ykgBadge {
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
    .ykgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ykgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ykgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .ykgControls {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr auto;
        gap: 12px;
        align-items: flex-end;
        margin-bottom: 24px;
    }
    @media(max-width: 860px) {
        .ykgControls { grid-template-columns: 1fr 1fr; }
    }
    @media(max-width: 540px) {
        .ykgControls { grid-template-columns: 1fr; }
    }
    .ykgGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ykgLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .ykgInput, .ykgSelect {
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
    .ykgInput:focus, .ykgSelect:focus {
        border-color: #ff0000;
        box-shadow: 0 0 0 3px rgba(255,0,0,0.12);
    }
    .ykgGenerateBtn {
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
    .ykgGenerateBtn:hover {
        opacity: 0.95;
        transform: translateY(-1px);
    }

    /* Keywords Cluster Output */
    .ykgClusterSection {
        margin-bottom: 20px;
    }
    .ykgClusterTitle {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .ykgKeywordsGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }
    @media(max-width: 768px) {
        .ykgKeywordsGrid { grid-template-columns: 1fr; }
    }
    .ykgKwCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.15s;
    }
    .ykgKwCard:hover {
        background: #ffffff;
        border-color: #ff0000;
        box-shadow: 0 4px 12px rgba(255,0,0,0.05);
    }
    .ykgKwLeft {
        display: flex;
        flex-direction: column;
        gap: 3px;
    }
    .ykgKwText {
        font-size: 14px;
        font-weight: 700;
        color: #1e293b;
    }
    .ykgKwMeta {
        font-size: 11.5px;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .ykgDiffLow { color: #16a34a; font-weight: 700; }
    .ykgDiffMed { color: #d97706; font-weight: 700; }
    .ykgDiffHigh { color: #dc2626; font-weight: 700; }

    .ykgCopyBtn {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #334155;
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .ykgCopyBtn:hover {
        background: #f1f5f9;
        border-color: #94a3b8;
    }

    .ykgBatchActionRow {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 20px;
        padding-top: 16px;
        border-top: 1px solid #e2e8f0;
    }
    .ykgBatchCopyBtn {
        background: #0f172a;
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        padding: 10px 20px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s;
    }
    .ykgBatchCopyBtn:hover {
        background: #1e293b;
    }

    .ykgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .ykgGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ykgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ykgWrap">
    <div class="ykgHeader">
        <div class="ykgBadge"><i class="fab fa-youtube"></i> Search Autocomplete & Intent Engine</div>
        <h1 class="ykgTitle">YouTube Keyword Generator</h1>
        <p class="ykgSub">Find high-volume, low-competition keywords across YouTube search queries, question-based how-tos, and buyer comparison intents.</p>
    </div>

    <div class="ykgCard">
        <div class="ykgControls">
            <div class="ykgGroup">
                <label class="ykgLabel">Seed Keyword / Topic</label>
                <input type="text" id="ykgTopic" class="ykgInput" placeholder="e.g. video editing, python, fitness..." value="video editing">
            </div>

            <div class="ykgGroup">
                <label class="ykgLabel">Search Intent Focus</label>
                <select id="ykgIntent" class="ykgSelect">
                    <option value="all" selected>All 4 Intent Clusters</option>
                    <option value="seed">High Search Seed Keywords</option>
                    <option value="longtail">Long-Tail Problem Solvers</option>
                    <option value="question">Question / How-To Searches</option>
                    <option value="vs">Comparison & Versus</option>
                </select>
            </div>

            <div class="ykgGroup">
                <label class="ykgLabel">Modifier Filter</label>
                <select id="ykgYear" class="ykgSelect">
                    <option value="2026" selected>Year (2026)</option>
                    <option value="beginners">For Beginners</option>
                    <option value="free">Free / Budget</option>
                    <option value="none">Standard</option>
                </select>
            </div>

            <button type="button" id="ykgGenerateBtn" class="ykgGenerateBtn">
                <i class="fas fa-wand-magic-sparkles"></i> Find Keywords
            </button>
        </div>

        <!-- Keyword Clusters Container -->
        <div id="ykgContainer">
            <!-- Populated via JS -->
        </div>

        <div class="ykgBatchActionRow">
            <span style="font-size: 12px; color: #64748b;"><i class="fas fa-info-circle"></i> Use in titles, top description lines, and YouTube Studio tags.</span>
            <button type="button" id="ykgBatchCopy" class="ykgBatchCopyBtn">
                <i class="fas fa-copy"></i> Copy All Keywords (Comma Separated)
            </button>
        </div>

        <div class="ykgGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #ff0000;"></i> How to Use YouTube Keywords for Video Ranking</h4>
            <ul class="ykgGuideList">
                <li><strong>Exact-Match Title Placement:</strong> Place your primary long-tail keyword within the first 40 characters of your video title.</li>
                <li><strong>Spoken Keyword Recognition:</strong> YouTube's speech recognition engine transcribes your audio automatically. Say your primary keyword out loud in the first 15 seconds of the video.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const topicInput = document.getElementById('ykgTopic');
    const intentSelect = document.getElementById('ykgIntent');
    const yearSelect = document.getElementById('ykgYear');
    const generateBtn = document.getElementById('ykgGenerateBtn');
    const container = document.getElementById('ykgContainer');
    const batchCopyBtn = document.getElementById('ykgBatchCopy');

    let allGeneratedKeywords = [];

    function generateKeywords() {
        const topic = topicInput.value.trim().toLowerCase() || 'video editing';
        const intent = intentSelect.value;
        const mod = yearSelect.value;

        let suffix = "";
        if (mod === '2026') suffix = " 2026";
        if (mod === 'beginners') suffix = " for beginners";
        if (mod === 'free') suffix = " free";

        const clusters = [
            {
                id: 'seed',
                title: '🔥 High-Volume Seed Keywords',
                keywords: [
                    { kw: `${topic} tutorial${suffix}`, vol: 'Very High', diff: 'High', cls: 'ykgDiffHigh' },
                    { kw: `best ${topic} tools${suffix}`, vol: 'High', diff: 'Med', cls: 'ykgDiffMed' },
                    { kw: `${topic} workflow${suffix}`, vol: 'High', diff: 'Med', cls: 'ykgDiffMed' },
                    { kw: `${topic} course${suffix}`, vol: 'High', diff: 'High', cls: 'ykgDiffHigh' }
                ]
            },
            {
                id: 'longtail',
                title: '🎯 Long-Tail Problem Solvers (Easy to Rank)',
                keywords: [
                    { kw: `how to speed up ${topic}${suffix}`, vol: 'Med', diff: 'Low', cls: 'ykgDiffLow' },
                    { kw: `${topic} common mistakes to avoid`, vol: 'Med', diff: 'Low', cls: 'ykgDiffLow' },
                    { kw: `${topic} step by step roadmap`, vol: 'Med', diff: 'Low', cls: 'ykgDiffLow' },
                    { kw: `${topic} tips and tricks${suffix}`, vol: 'Med', diff: 'Low', cls: 'ykgDiffLow' }
                ]
            },
            {
                id: 'question',
                title: '❓ Question & How-To Search Intent',
                keywords: [
                    { kw: `how to learn ${topic} from scratch`, vol: 'High', diff: 'Low', cls: 'ykgDiffLow' },
                    { kw: `is ${topic} worth it in 2026`, vol: 'Med', diff: 'Low', cls: 'ykgDiffLow' },
                    { kw: `how to get better at ${topic}`, vol: 'Med', diff: 'Low', cls: 'ykgDiffLow' },
                    { kw: `what is the easiest way to do ${topic}`, vol: 'Low', diff: 'Low', cls: 'ykgDiffLow' }
                ]
            },
            {
                id: 'vs',
                title: '⚖️ Versus & Tool Comparison Keywords',
                keywords: [
                    { kw: `top 5 ${topic} software ranked`, vol: 'High', diff: 'Med', cls: 'ykgDiffMed' },
                    { kw: `${topic} free vs paid`, vol: 'Med', diff: 'Low', cls: 'ykgDiffLow' },
                    { kw: `${topic} alternatives${suffix}`, vol: 'Med', diff: 'Low', cls: 'ykgDiffLow' },
                    { kw: `which ${topic} tool is best`, vol: 'Med', diff: 'Low', cls: 'ykgDiffLow' }
                ]
            }
        ];

        const filteredClusters = clusters.filter(c => intent === 'all' || c.id === intent);

        allGeneratedKeywords = [];

        container.innerHTML = filteredClusters.map(cluster => {
            const cardsHtml = cluster.keywords.map(item => {
                allGeneratedKeywords.push(item.kw);
                return `
                    <div class="ykgKwCard">
                        <div class="ykgKwLeft">
                            <span class="ykgKwText">${item.kw}</span>
                            <span class="ykgKwMeta">
                                <span>Vol: <strong>${item.vol}</strong></span>
                                &bull;
                                <span>Comp: <span class="${item.cls}">${item.diff}</span></span>
                            </span>
                        </div>
                        <button type="button" class="ykgCopyBtn" onclick="copyKeyword(this, '${item.kw.replace(/'/g, "\\'")}')">
                            <i class="fas fa-copy"></i> Copy
                        </button>
                    </div>
                `;
            }).join('');

            return `
                <div class="ykgClusterSection">
                    <div class="ykgClusterTitle">${cluster.title}</div>
                    <div class="ykgKeywordsGrid">
                        ${cardsHtml}
                    </div>
                </div>
            `;
        }).join('');
    }

    window.copyKeyword = function(btn, kw) {
        navigator.clipboard.writeText(kw).then(() => {
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => btn.innerHTML = orig, 2000);
        });
    };

    batchCopyBtn.addEventListener('click', function() {
        if (allGeneratedKeywords.length === 0) return;
        const text = allGeneratedKeywords.join(', ');
        navigator.clipboard.writeText(text).then(() => {
            const orig = batchCopyBtn.innerHTML;
            batchCopyBtn.innerHTML = '<i class="fas fa-check"></i> All Keywords Copied!';
            setTimeout(() => batchCopyBtn.innerHTML = orig, 2000);
        });
    });

    generateBtn.addEventListener('click', generateKeywords);
    intentSelect.addEventListener('change', generateKeywords);
    yearSelect.addEventListener('change', generateKeywords);
    topicInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') generateKeywords();
    });

    generateKeywords();
});
</script>
@endpush
@endsection
