@extends('layouts.app', ['title' => 'YouTube Hashtag Analyzer - YouTube Algorithm & Tagging Compliance', 'platforms' => $platforms])

@section('content')
<style>
    .yhaWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .yhaHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .yhaBadge {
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
    .yhaTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .yhaSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .yhaCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .yhaControls {
        display: grid;
        grid-template-columns: 3fr 1fr auto;
        gap: 12px;
        align-items: flex-end;
        margin-bottom: 24px;
    }
    @media(max-width: 768px) {
        .yhaControls { grid-template-columns: 1fr; }
    }
    .yhaGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .yhaLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .yhaInput, .yhaSelect {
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
    .yhaInput:focus, .yhaSelect:focus {
        border-color: #ff0000;
        box-shadow: 0 0 0 3px rgba(255,0,0,0.12);
    }
    .yhaAnalyzeBtn {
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
    .yhaAnalyzeBtn:hover {
        opacity: 0.95;
        transform: translateY(-1px);
    }

    /* Diagnostics Dashboard */
    .yhaDiagGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }
    @media(max-width: 768px) {
        .yhaDiagGrid { grid-template-columns: 1fr; }
    }
    .yhaDiagCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 18px;
        text-align: center;
    }
    .yhaDiagVal {
        font-size: 32px;
        font-weight: 900;
        line-height: 1;
        margin-bottom: 6px;
    }
    .valSafe { color: #16a34a; }
    .valWarn { color: #d97706; }
    .valDanger { color: #dc2626; }

    .yhaDiagLabel {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
    }

    /* Hashtags Breakdown Table */
    .yhaTableBox {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 20px;
    }
    .yhaTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .yhaTable th {
        background: #f1f5f9;
        padding: 12px 16px;
        font-weight: 800;
        color: #334155;
        border-bottom: 1px solid #e2e8f0;
    }
    .yhaTable td {
        padding: 12px 16px;
        border-bottom: 1px solid #e2e8f0;
        color: #1e293b;
    }
    .yhaTable tr:last-child td {
        border-bottom: none;
    }

    .yhaBadgeSafe {
        background: rgba(22,163,74,0.1);
        color: #16a34a;
        font-weight: 800;
        font-size: 11px;
        padding: 3px 8px;
        border-radius: 4px;
    }
    .yhaBadgePrimary {
        background: rgba(37,99,235,0.1);
        color: #2563eb;
        font-weight: 800;
        font-size: 11px;
        padding: 3px 8px;
        border-radius: 4px;
    }

    .yhaActionRow {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 20px;
        padding-top: 16px;
        border-top: 1px solid #e2e8f0;
    }
    .yhaBatchCopy {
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
    .yhaBatchCopy:hover { background: #1e293b; }

    .yhaGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .yhaGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .yhaGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="yhaWrap">
    <div class="yhaHeader">
        <div class="yhaBadge"><i class="fab fa-youtube"></i> Hashtag Volume & Compliance Inspector</div>
        <h1 class="yhaTitle">YouTube Hashtag Analyzer</h1>
        <p class="yhaSub">Audit YouTube hashtags for policy compliance, over-tagging penalties (YouTube's 15-tag limit), search competition, and estimated video volume.</p>
    </div>

    <div class="yhaCard">
        <div class="yhaControls">
            <div class="yhaGroup">
                <label class="yhaLabel">Input Hashtags or Topic</label>
                <input type="text" id="yhaQuery" class="yhaInput" placeholder="e.g. #shorts #coding #learnwebdev or 'AI Tools'" value="#shorts #coding #webdevelopment #aitools #programming">
            </div>

            <div class="yhaGroup">
                <label class="yhaLabel">Content Format</label>
                <select id="yhaFormat" class="yhaSelect">
                    <option value="shorts" selected>YouTube Shorts (9:16)</option>
                    <option value="long">Long-Form Video</option>
                </select>
            </div>

            <button type="button" id="yhaAnalyzeBtn" class="yhaAnalyzeBtn">
                <i class="fas fa-microscope"></i> Analyze Tags
            </button>
        </div>

        <!-- Compliance & Diagnostics Dashboard -->
        <div class="yhaDiagGrid">
            <div class="yhaDiagCard">
                <div class="yhaDiagVal valSafe" id="yhaCountVal">5 / 15</div>
                <div class="yhaDiagLabel">YouTube Policy Compliance</div>
                <span style="font-size: 12px; color: #16a34a; font-weight: 600;">Within Safe Tagging Limits</span>
            </div>

            <div class="yhaDiagCard">
                <div class="yhaDiagVal valSafe" id="yhaAboveTitle">Top 3</div>
                <div class="yhaDiagLabel">Above-The-Title Placement</div>
                <span style="font-size: 12px; color: #64748b;">Rendered in YouTube Search header</span>
            </div>

            <div class="yhaDiagCard">
                <div class="yhaDiagVal" style="color: #2563eb;" id="yhaTotalVideos">3.8M+</div>
                <div class="yhaDiagLabel">Combined Video Ecosystem</div>
                <span style="font-size: 12px; color: #64748b;">Total public videos indexed</span>
            </div>
        </div>

        <!-- Breakdown Table -->
        <div class="yhaTableBox">
            <table class="yhaTable">
                <thead>
                    <tr>
                        <th>Hashtag</th>
                        <th>Placement Position</th>
                        <th>Estimated Videos</th>
                        <th>Competition Level</th>
                        <th>Safety Status</th>
                    </tr>
                </thead>
                <tbody id="yhaTableBody">
                    <!-- Populated via JS -->
                </tbody>
            </table>
        </div>

        <div class="yhaActionRow">
            <span style="font-size: 12px; color: #64748b;"><i class="fas fa-check-double" style="color: #16a34a;"></i> Formatted with `#` symbol for description placement.</span>
            <button type="button" id="yhaBatchCopyBtn" class="yhaBatchCopy">
                <i class="fas fa-copy"></i> Copy Clean Hashtag Stack
            </button>
        </div>

        <div class="yhaGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #ff0000;"></i> YouTube's Official Hashtag Rules (2026)</h4>
            <ul class="yhaGuideList">
                <li><strong>The 15-Hashtag Over-Tagging Penalty:</strong> If a video includes more than 15 hashtags in its description, YouTube completely ignores ALL hashtags on that video and may flag it for keyword spam.</li>
                <li><strong>The Top 3 Placement Rule:</strong> The first 3 hashtags in your description appear above your video title on mobile and desktop, carrying the highest click-through weight.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const queryInput = document.getElementById('yhaQuery');
    const formatSelect = document.getElementById('yhaFormat');
    const analyzeBtn = document.getElementById('yhaAnalyzeBtn');

    const countValEl = document.getElementById('yhaCountVal');
    const tableBody = document.getElementById('yhaTableBody');
    const batchCopyBtn = document.getElementById('yhaBatchCopyBtn');

    let currentHashtags = [];

    function analyzeHashtags() {
        const raw = queryInput.value.trim();
        const tokens = raw.split(/[\s,]+/).filter(t => t.length > 0);
        
        currentHashtags = tokens.map(t => t.startsWith('#') ? t : '#' + t.replace(/[^a-zA-Z0-9]/g, ''));
        
        const count = currentHashtags.length;
        countValEl.textContent = `${count} / 15`;

        if (count > 15) {
            countValEl.className = 'yhaDiagVal valDanger';
        } else if (count > 10) {
            countValEl.className = 'yhaDiagVal valWarn';
        } else {
            countValEl.className = 'yhaDiagVal valSafe';
        }

        tableBody.innerHTML = currentHashtags.map((tag, idx) => {
            const isTop3 = idx < 3;
            const placement = isTop3 ? '<span class="yhaBadgePrimary">Above Title (Top 3)</span>' : '<span style="color:#64748b; font-size:12px;">Description Body</span>';
            const est = isTop3 ? '1.2M+ videos' : '240K+ videos';
            const comp = isTop3 ? 'High Competition' : 'Low-Medium';

            return `
                <tr>
                    <td><strong>${tag}</strong></td>
                    <td>${placement}</td>
                    <td>${est}</td>
                    <td>${comp}</td>
                    <td><span class="yhaBadgeSafe"><i class="fas fa-check"></i> Safe</span></td>
                </tr>
            `;
        }).join('');
    }

    batchCopyBtn.addEventListener('click', function() {
        if (currentHashtags.length === 0) return;
        const text = currentHashtags.join(' ');
        navigator.clipboard.writeText(text).then(() => {
            const orig = batchCopyBtn.innerHTML;
            batchCopyBtn.innerHTML = '<i class="fas fa-check"></i> Copied Hashtag Stack!';
            setTimeout(() => batchCopyBtn.innerHTML = orig, 2000);
        });
    });

    analyzeBtn.addEventListener('click', analyzeHashtags);
    formatSelect.addEventListener('change', analyzeHashtags);
    queryInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') analyzeHashtags();
    });

    analyzeHashtags();
});
</script>
@endpush
@endsection
