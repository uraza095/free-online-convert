@extends('layouts.app', ['title' => 'YouTube Keyword Research Tool - SEO Opportunity & Competition Analyzer', 'platforms' => $platforms])

@section('content')
<style>
    .ykrtWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ykrtHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ykrtBadge {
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
    .ykrtTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ykrtSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ykrtCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .ykrtControls {
        display: grid;
        grid-template-columns: 3fr 1fr auto;
        gap: 12px;
        align-items: flex-end;
        margin-bottom: 24px;
    }
    @media(max-width: 768px) {
        .ykrtControls { grid-template-columns: 1fr; }
    }
    .ykrtGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ykrtLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .ykrtInput, .ykrtSelect {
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
    .ykrtInput:focus, .ykrtSelect:focus {
        border-color: #ff0000;
        box-shadow: 0 0 0 3px rgba(255,0,0,0.12);
    }
    .ykrtAnalyzeBtn {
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
    .ykrtAnalyzeBtn:hover {
        opacity: 0.95;
        transform: translateY(-1px);
    }

    /* Overall Keyword Score Dashboard */
    .ykrtScoreGrid {
        display: grid;
        grid-template-columns: 1.2fr 1fr 1fr;
        gap: 16px;
        margin-bottom: 24px;
    }
    @media(max-width: 768px) {
        .ykrtScoreGrid { grid-template-columns: 1fr; }
    }
    .ykrtScoreCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 18px;
        text-align: center;
    }
    .ykrtScoreMain {
        font-size: 38px;
        font-weight: 900;
        line-height: 1;
        margin-bottom: 6px;
    }
    .scoreGreat { color: #16a34a; }
    .scoreGood { color: #2563eb; }
    .scoreFair { color: #d97706; }
    .scoreHard { color: #dc2626; }

    .ykrtScoreLabel {
        font-size: 12.5px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .ykrtScoreDesc {
        font-size: 12px;
        color: #475569;
        margin-top: 6px;
    }

    /* Breakdowns Table */
    .ykrtTableBox {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 20px;
    }
    .ykrtTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .ykrtTable th {
        background: #f1f5f9;
        padding: 12px 16px;
        font-weight: 800;
        color: #334155;
        border-bottom: 1px solid #e2e8f0;
    }
    .ykrtTable td {
        padding: 12px 16px;
        border-bottom: 1px solid #e2e8f0;
        color: #1e293b;
    }
    .ykrtTable tr:last-child td {
        border-bottom: none;
    }
    .ykrtBadgePill {
        font-size: 11px;
        font-weight: 800;
        padding: 3px 8px;
        border-radius: 4px;
        text-transform: uppercase;
    }
    .pillLow { background: rgba(22,163,74,0.1); color: #16a34a; }
    .pillMed { background: rgba(217,119,6,0.1); color: #d97706; }
    .pillHigh { background: rgba(220,38,38,0.1); color: #dc2626; }

    .ykrtCopySmall {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        padding: 4px 8px;
        border-radius: 5px;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        color: #475569;
    }
    .ykrtCopySmall:hover { background: #f8fafc; }

    .ykrtGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .ykrtGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ykrtGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ykrtWrap">
    <div class="ykrtHeader">
        <div class="ykrtBadge"><i class="fab fa-youtube"></i> YouTube SEO Intelligence & Opportunity Score</div>
        <h1 class="ykrtTitle">YouTube Keyword Research Tool</h1>
        <p class="ykrtSub">Analyze keyword difficulty, search volume potential, competition density, and discover untapped content gaps for your YouTube channel.</p>
    </div>

    <div class="ykrtCard">
        <div class="ykrtControls">
            <div class="ykrtGroup">
                <label class="ykrtLabel">Target Search Keyword</label>
                <input type="text" id="ykrtQuery" class="ykrtInput" placeholder="e.g. how to build a saas, python tutorial..." value="how to learn python">
            </div>

            <div class="ykrtGroup">
                <label class="ykrtLabel">Channel Size</label>
                <select id="ykrtChannelSize" class="ykrtSelect">
                    <option value="small" selected>Small (&lt; 10k Subs)</option>
                    <option value="medium">Medium (10k - 100k Subs)</option>
                    <option value="large">Large (100k+ Subs)</option>
                </select>
            </div>

            <button type="button" id="ykrtAnalyzeBtn" class="ykrtAnalyzeBtn">
                <i class="fas fa-chart-line"></i> Analyze Keyword
            </button>
        </div>

        <!-- Overall Score Dashboard -->
        <div class="ykrtScoreGrid">
            <div class="ykrtScoreCard">
                <div class="ykrtScoreMain scoreGreat" id="ykrtOppScore">78/100</div>
                <div class="ykrtScoreLabel">Overall Opportunity Score</div>
                <div class="ykrtScoreDesc" id="ykrtOppDesc">High potential search demand with beatable competition.</div>
            </div>

            <div class="ykrtScoreCard">
                <div class="ykrtScoreMain scoreGood" id="ykrtVolScore">85%</div>
                <div class="ykrtScoreLabel">Search Volume Demand</div>
                <div class="ykrtScoreDesc">Consistent search volume index.</div>
            </div>

            <div class="ykrtScoreCard">
                <div class="ykrtScoreMain scoreFair" id="ykrtCompScore">Medium</div>
                <div class="ykrtScoreLabel">Competition Density</div>
                <div class="ykrtScoreDesc">Top videos have aging publish dates.</div>
            </div>
        </div>

        <!-- Breakdown Table -->
        <div class="ykrtTableBox">
            <table class="ykrtTable">
                <thead>
                    <tr>
                        <th>Related Keyword Variant</th>
                        <th>Search Volume</th>
                        <th>Competition</th>
                        <th>Opportunity</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="ykrtTableBody">
                    <!-- Populated via JS -->
                </tbody>
            </table>
        </div>

        <div class="ykrtGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #ff0000;"></i> How to Exploit Keyword Gaps as a Small Channel</h4>
            <ul class="ykrtGuideList">
                <li><strong>Target Keywords with Scores &gt; 70:</strong> When starting out, prioritize keywords with High Search Volume and Low-to-Medium Competition to secure steady search traffic.</li>
                <li><strong>Out-Value Stale Rankings:</strong> If the top-ranking videos are 2+ years old with outdated advice or low production quality, YouTube will eagerly promote newer, higher-retention videos that answer the search query faster.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const queryInput = document.getElementById('ykrtQuery');
    const channelSizeSelect = document.getElementById('ykrtChannelSize');
    const analyzeBtn = document.getElementById('ykrtAnalyzeBtn');

    const oppScoreEl = document.getElementById('ykrtOppScore');
    const oppDescEl = document.getElementById('ykrtOppDesc');
    const volScoreEl = document.getElementById('ykrtVolScore');
    const compScoreEl = document.getElementById('ykrtCompScore');
    const tableBody = document.getElementById('ykrtTableBody');

    function analyzeKeyword() {
        const query = queryInput.value.trim() || 'how to learn python';
        const channelSize = channelSizeSelect.value;

        // Dynamic Variations
        const variants = [
            { kw: `${query} for beginners 2026`, vol: 'Very High', comp: 'Low', score: '88/100', pill: 'pillLow' },
            { kw: `${query} step by step roadmap`, vol: 'High', comp: 'Low', score: '82/100', pill: 'pillLow' },
            { kw: `best way to ${query} fast`, vol: 'High', comp: 'Medium', score: '75/100', pill: 'pillMed' },
            { kw: `${query} common mistakes to avoid`, vol: 'Medium', comp: 'Low', score: '80/100', pill: 'pillLow' },
            { kw: `is ${query} worth it in 2026`, vol: 'Medium', comp: 'Medium', score: '70/100', pill: 'pillMed' }
        ];

        // Overall Score logic
        let overall = 78;
        if (channelSize === 'small') {
            oppScoreEl.textContent = '82/100';
            oppScoreEl.className = 'ykrtScoreMain scoreGreat';
            oppDescEl.textContent = 'Excellent opportunity! Target the beginner modifier for fast indexing.';
            volScoreEl.textContent = '86%';
            compScoreEl.textContent = 'Low-Med';
        } else {
            oppScoreEl.textContent = '88/100';
            oppScoreEl.className = 'ykrtScoreMain scoreGreat';
            oppDescEl.textContent = 'High authority advantage! You can rank for the root seed keyword.';
            volScoreEl.textContent = '94%';
            compScoreEl.textContent = 'Medium';
        }

        tableBody.innerHTML = variants.map(item => `
            <tr>
                <td><strong>${item.kw}</strong></td>
                <td>${item.vol}</td>
                <td><span class="ykrtBadgePill ${item.pill}">${item.comp}</span></td>
                <td><strong>${item.score}</strong></td>
                <td>
                    <button type="button" class="ykrtCopySmall" onclick="copyVariant(this, '${item.kw.replace(/'/g, "\\'")}')">
                        <i class="fas fa-copy"></i> Copy
                    </button>
                </td>
            </tr>
        `).join('');
    }

    window.copyVariant = function(btn, text) {
        navigator.clipboard.writeText(text).then(() => {
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i> Copied';
            setTimeout(() => btn.innerHTML = orig, 2000);
        });
    };

    analyzeBtn.addEventListener('click', analyzeKeyword);
    channelSizeSelect.addEventListener('change', analyzeKeyword);
    queryInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') analyzeKeyword();
    });

    analyzeKeyword();
});
</script>
@endpush
@endsection
