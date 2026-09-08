@extends('layouts.app', ['title' => 'YouTube Title Analyzer - CTR Score & Mobile Truncation Inspector', 'platforms' => $platforms])

@section('content')
<style>
    .ytaWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ytaHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ytaBadge {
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
    .ytaTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ytaSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ytaCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .ytaControls {
        display: grid;
        grid-template-columns: 3fr 1fr auto;
        gap: 12px;
        align-items: flex-end;
        margin-bottom: 24px;
    }
    @media(max-width: 768px) {
        .ytaControls { grid-template-columns: 1fr; }
    }
    .ytaGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ytaLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .ytaInput, .ytaSelect {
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
    .ytaInput:focus, .ytaSelect:focus {
        border-color: #ff0000;
        box-shadow: 0 0 0 3px rgba(255,0,0,0.12);
    }
    .ytaAnalyzeBtn {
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
    .ytaAnalyzeBtn:hover {
        opacity: 0.95;
        transform: translateY(-1px);
    }

    /* Overall Score Dashboard */
    .ytaScoreGrid {
        display: grid;
        grid-template-columns: 1.2fr 1fr 1fr;
        gap: 16px;
        margin-bottom: 24px;
    }
    @media(max-width: 768px) {
        .ytaScoreGrid { grid-template-columns: 1fr; }
    }
    .ytaScoreCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 18px;
        text-align: center;
    }
    .ytaScoreMain {
        font-size: 38px;
        font-weight: 900;
        line-height: 1;
        margin-bottom: 6px;
    }
    .scoreGreat { color: #16a34a; }
    .scoreGood { color: #2563eb; }
    .scoreFair { color: #d97706; }
    .scoreHard { color: #dc2626; }

    .ytaScoreLabel {
        font-size: 12.5px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .ytaScoreDesc {
        font-size: 12px;
        color: #475569;
        margin-top: 6px;
    }

    /* Mobile Truncation Box */
    .ytaPreviewBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 18px;
        margin-bottom: 20px;
    }
    .ytaPreviewTitle {
        font-size: 13px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .ytaTruncatedText {
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.4;
    }
    .ytaTruncatedAlert {
        font-size: 12px;
        margin-top: 6px;
        font-weight: 600;
    }
    .alertSafe { color: #16a34a; }
    .alertWarn { color: #d97706; }
    .alertDanger { color: #dc2626; }

    /* Checklist Grid */
    .ytaChecklistGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .ytaChecklistGrid { grid-template-columns: 1fr; }
    }
    .ytaCheckItem {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 14px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13px;
    }
    .iconPass { color: #16a34a; font-size: 16px; }
    .iconFail { color: #cbd5e1; font-size: 16px; }

    .ytaGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .ytaGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ytaGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ytaWrap">
    <div class="ytaHeader">
        <div class="ytaBadge"><i class="fab fa-youtube"></i> Click-Through Rate (CTR) Inspector</div>
        <h1 class="ytaTitle">YouTube Title Analyzer</h1>
        <p class="ytaSub">Evaluate your YouTube video title for clickability, mobile truncation cutoff (<60 characters), psychological emotional triggers, and keyword ranking power.</p>
    </div>

    <div class="ytaCard">
        <div class="ytaControls">
            <div class="ytaGroup">
                <label class="ytaLabel">Enter Video Title</label>
                <input type="text" id="ytaTitleInput" class="ytaInput" placeholder="e.g. How I Built a SaaS in 48 Hours with AI (Full Breakdown)" value="How I Built a SaaS in 48 Hours with AI (Full Breakdown)">
            </div>

            <div class="ytaGroup">
                <label class="ytaLabel">Video Objective</label>
                <select id="ytaObjective" class="ytaSelect">
                    <option value="browse" selected>Browse / Viral CTR</option>
                    <option value="search">Search & SEO</option>
                </select>
            </div>

            <button type="button" id="ytaAnalyzeBtn" class="ytaAnalyzeBtn">
                <i class="fas fa-chart-pie"></i> Analyze Title
            </button>
        </div>

        <!-- Overall Score Dashboard -->
        <div class="ytaScoreGrid">
            <div class="ytaScoreCard">
                <div class="ytaScoreMain scoreGreat" id="ytaScoreVal">88/100</div>
                <div class="ytaScoreLabel">Title CTR Score</div>
                <div class="ytaScoreDesc" id="ytaScoreDesc">Excellent balance of curiosity, numbers, and clarity.</div>
            </div>

            <div class="ytaScoreCard">
                <div class="ytaScoreMain scoreGood" id="ytaCharCount">57</div>
                <div class="ytaScoreLabel">Character Length</div>
                <div class="ytaScoreDesc" id="ytaCharDesc">Ideal length for mobile YouTube feeds.</div>
            </div>

            <div class="ytaScoreCard">
                <div class="ytaScoreMain scoreGreat" id="ytaWordCount">10 Words</div>
                <div class="ytaScoreLabel">Word Count</div>
                <div class="ytaScoreDesc">Fast scanning speed for viewers.</div>
            </div>
        </div>

        <!-- Mobile Safe Zone Preview -->
        <div class="ytaPreviewBox">
            <div class="ytaPreviewTitle"><i class="fas fa-mobile-screen" style="color: #ff0000;"></i> YouTube Mobile Feed Simulation (Under 60 Chars)</div>
            <div class="ytaTruncatedText" id="ytaMobilePreview"></div>
            <div class="ytaTruncatedAlert" id="ytaAlertMsg"></div>
        </div>

        <!-- Diagnostic Checklist -->
        <div class="ytaChecklistGrid" id="ytaChecklist">
            <!-- Populated via JS -->
        </div>

        <div class="ytaGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #ff0000;"></i> The Anatomy of a 10%+ CTR YouTube Title</h4>
            <ul class="ytaGuideList">
                <li><strong>The 50-Character Mobile Cutoff:</strong> Over 70% of YouTube views happen on mobile devices where titles longer than 60 characters get truncated with <code>...</code>. Always place the high-stakes curiosity words in the first 45 characters.</li>
                <li><strong>Numbers Add Concrete Credibility:</strong> Specific numbers (e.g., <em>"48 Hours"</em>, <em>"$10,000"</em>, <em>"Top 5"</em>) boost click-through confidence by setting clear expectations.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const titleInput = document.getElementById('ytaTitleInput');
    const objectiveSelect = document.getElementById('ytaObjective');
    const analyzeBtn = document.getElementById('ytaAnalyzeBtn');

    const scoreValEl = document.getElementById('ytaScoreVal');
    const scoreDescEl = document.getElementById('ytaScoreDesc');
    const charCountEl = document.getElementById('ytaCharCount');
    const charDescEl = document.getElementById('ytaCharDesc');
    const wordCountEl = document.getElementById('ytaWordCount');
    const previewEl = document.getElementById('ytaMobilePreview');
    const alertMsgEl = document.getElementById('ytaAlertMsg');
    const checklistEl = document.getElementById('ytaChecklist');

    const powerWords = ['how', 'built', 'secret', 'stop', 'master', 'brutal', 'truth', 'insane', 'free', 'fast', 'ultimate', 'full', 'breakdown', 'mistake', 'step by step', '2026', 'revealed', 'never'];

    function analyzeTitle() {
        const title = titleInput.value.trim() || 'How I Built a SaaS in 48 Hours with AI';
        const chars = title.length;
        const words = title.split(/\s+/).filter(w => w.length > 0);
        const wordCount = words.length;

        charCountEl.textContent = chars;
        wordCountEl.textContent = `${wordCount} Words`;

        // Mobile Truncation Calculation
        if (chars > 60) {
            previewEl.textContent = title.substring(0, 58) + '...';
            alertMsgEl.innerHTML = '<span class="alertDanger"><i class="fas fa-triangle-exclamation"></i> Warning: Title exceeds 60 characters and will be cut off on YouTube mobile apps.</span>';
        } else {
            previewEl.textContent = title;
            alertMsgEl.innerHTML = '<span class="alertSafe"><i class="fas fa-circle-check"></i> 100% visible on mobile and desktop without truncation.</span>';
        }

        // Checks
        const hasNumber = /\d+/.test(title);
        const hasBracket = /[\(\[\{]/.test(title);
        const hasQuestion = /\?|why|how|what/i.test(title);
        const lower = title.toLowerCase();
        const detectedPower = powerWords.filter(pw => lower.includes(pw));

        // Score Calc
        let score = 50;
        if (chars >= 40 && chars <= 65) score += 20;
        else if (chars < 40) score += 10;
        if (hasNumber) score += 10;
        if (hasBracket) score += 10;
        if (detectedPower.length > 0) score += 10;

        score = Math.min(100, score);
        scoreValEl.textContent = `${score}/100`;

        if (score >= 80) {
            scoreValEl.className = 'ytaScoreMain scoreGreat';
            scoreDescEl.textContent = 'High-CTR title with strong emotional pull and optimal length.';
        } else if (score >= 65) {
            scoreValEl.className = 'ytaScoreMain scoreGood';
            scoreDescEl.textContent = 'Solid title. Consider adding brackets or specific numbers to boost clicks.';
        } else {
            scoreValEl.className = 'ytaScoreMain scoreFair';
            scoreDescEl.textContent = 'Needs optimization. Shorten length or inject a stronger curiosity angle.';
        }

        // Checklist Render
        const checks = [
            { label: 'Length Safe Zone (40-60 Characters)', pass: chars >= 40 && chars <= 65 },
            { label: 'Contains Specific Numbers / Data Point', pass: hasNumber },
            { label: 'Uses Attention Brackets e.g. (Full Breakdown)', pass: hasBracket },
            { label: 'Includes Psychological Power Words', pass: detectedPower.length > 0 }
        ];

        checklistEl.innerHTML = checks.map(c => `
            <div class="ytaCheckItem">
                <i class="fas ${c.pass ? 'fa-circle-check iconPass' : 'fa-circle-xmark iconFail'}"></i>
                <span style="font-weight: 600; color: ${c.pass ? '#0f172a' : '#64748b'};">${c.label}</span>
            </div>
        `).join('');
    }

    analyzeBtn.addEventListener('click', analyzeTitle);
    objectiveSelect.addEventListener('change', analyzeTitle);
    titleInput.addEventListener('input', analyzeTitle);

    analyzeTitle();
});
</script>
@endpush
@endsection
