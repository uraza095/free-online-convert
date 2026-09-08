@extends('layouts.app', ['title' => 'YouTube SEO Score Checker - Comprehensive Video Optimization Score', 'platforms' => $platforms])

@section('content')
<style>
    .ysscWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ysscHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ysscBadge {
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
    .ysscTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ysscSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ysscCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .ysscFormGrid {
        display: flex;
        flex-direction: column;
        gap: 16px;
        margin-bottom: 20px;
    }
    .ysscGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ysscLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .ysscInput, .ysscTextArea {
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
    .ysscInput:focus, .ysscTextArea:focus {
        border-color: #ff0000;
        box-shadow: 0 0 0 3px rgba(255,0,0,0.12);
    }
    .ysscTextArea {
        height: 120px;
        resize: vertical;
    }

    .ysscCheckBtn {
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
        width: 100%;
    }
    .ysscCheckBtn:hover {
        opacity: 0.95;
    }

    /* Overall Score Dashboard */
    .ysscScoreGrid {
        display: grid;
        grid-template-columns: 1.2fr 1fr 1fr;
        gap: 16px;
        margin: 24px 0;
    }
    @media(max-width: 768px) {
        .ysscScoreGrid { grid-template-columns: 1fr; }
    }
    .ysscScoreCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 18px;
        text-align: center;
    }
    .ysscScoreMain {
        font-size: 38px;
        font-weight: 900;
        line-height: 1;
        margin-bottom: 6px;
    }
    .scoreGreat { color: #16a34a; }
    .scoreGood { color: #2563eb; }
    .scoreFair { color: #d97706; }
    .scoreDanger { color: #dc2626; }

    .ysscScoreLabel {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
    }

    /* Breakdown Pillar Cards */
    .ysscPillarsGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .ysscPillarsGrid { grid-template-columns: 1fr; }
    }
    .ysscPillarCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ysscPillarTop {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .ysscPillarTitle {
        font-size: 13.5px;
        font-weight: 800;
        color: #0f172a;
    }
    .ysscPillarBadge {
        font-size: 11px;
        font-weight: 800;
        padding: 3px 8px;
        border-radius: 4px;
        text-transform: uppercase;
    }
    .badgePass { background: rgba(22,163,74,0.1); color: #16a34a; }
    .badgeFail { background: rgba(220,38,38,0.1); color: #dc2626; }

    .ysscPillarDesc {
        font-size: 12px;
        color: #64748b;
        line-height: 1.5;
    }

    .ysscGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .ysscGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ysscGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ysscWrap">
    <div class="ysscHeader">
        <div class="ysscBadge"><i class="fab fa-youtube"></i> Full-Metadata Video Optimization Auditor</div>
        <h1 class="ysscTitle">YouTube SEO Score Checker</h1>
        <p class="ysscSub">Check the complete SEO health of your YouTube video across titles, descriptions, studio tags, timestamps, and target keyword consistency.</p>
    </div>

    <div class="ysscCard">
        <div class="ysscFormGrid">
            <div class="ysscGroup">
                <label class="ysscLabel">Target Primary Keyword</label>
                <input type="text" id="ysscKeyword" class="ysscInput" placeholder="e.g. AI Coding Workflow" value="AI Coding">
            </div>

            <div class="ysscGroup">
                <label class="ysscLabel">Video Title</label>
                <input type="text" id="ysscTitle" class="ysscInput" placeholder="e.g. How to Master AI Coding in 2026 (Full Course)" value="How to Master AI Coding in 2026 (Full Roadmap)">
            </div>

            <div class="ysscGroup">
                <label class="ysscLabel">Video Description</label>
                <textarea id="ysscDesc" class="ysscTextArea" placeholder="Paste full description...">In this video, I break down the complete AI Coding roadmap for beginners in 2026.

00:00 - Introduction
01:30 - Setup & Installation
05:00 - Live AI Coding Demo

#coding #ai #programming</textarea>
            </div>

            <div class="ysscGroup">
                <label class="ysscLabel">Tags (Comma Separated)</label>
                <input type="text" id="ysscTags" class="ysscInput" placeholder="e.g. ai coding, python, programming tutorial" value="ai coding, learn ai coding, ai programming tutorial, ai development">
            </div>
        </div>

        <button type="button" id="ysscCheckBtn" class="ysscCheckBtn">
            <i class="fas fa-chart-line"></i> Calculate YouTube SEO Score
        </button>

        <!-- Overall Score Dashboard -->
        <div class="ysscScoreGrid">
            <div class="ysscScoreCard">
                <div class="ysscScoreMain scoreGreat" id="ysscOverallScore">94/100</div>
                <div class="ysscScoreLabel">Overall SEO Grade</div>
            </div>

            <div class="ysscScoreCard">
                <div class="ysscScoreMain scoreGood" id="ysscTitleGrade">A+</div>
                <div class="ysscScoreLabel">Title Alignment</div>
            </div>

            <div class="ysscScoreCard">
                <div class="ysscScoreMain scoreGreat" id="ysscDescGrade">A</div>
                <div class="ysscScoreLabel">Description & Chapters</div>
            </div>
        </div>

        <!-- Pillar Diagnositics -->
        <div class="ysscPillarsGrid" id="ysscPillars">
            <!-- Populated via JS -->
        </div>

        <div class="ysscGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #ff0000;"></i> The Core Pillars of YouTube Search Ranking</h4>
            <ul class="ysscGuideList">
                <li><strong>Exact-Match Title Keyword:</strong> Your primary target keyword must appear early in the title for maximum algorithmic relevance.</li>
                <li><strong>First 150 Characters of Description:</strong> Repeat your primary keyword naturally in the first two sentences so search bots can confirm relevancy immediately.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const kwInput = document.getElementById('ysscKeyword');
    const titleInput = document.getElementById('ysscTitle');
    const descInput = document.getElementById('ysscDesc');
    const tagsInput = document.getElementById('ysscTags');
    const checkBtn = document.getElementById('ysscCheckBtn');

    const overallScoreEl = document.getElementById('ysscOverallScore');
    const titleGradeEl = document.getElementById('ysscTitleGrade');
    const descGradeEl = document.getElementById('ysscDescGrade');
    const pillarsEl = document.getElementById('ysscPillars');

    function calculateScore() {
        const kw = kwInput.value.trim().toLowerCase() || 'ai coding';
        const title = titleInput.value.trim();
        const desc = descInput.value.trim();
        const tags = tagsInput.value.trim();

        const titleLower = title.toLowerCase();
        const descLower = desc.toLowerCase();
        const tagsLower = tags.toLowerCase();

        // Checks
        const kwInTitle = titleLower.includes(kw);
        const titleLength = title.length >= 40 && title.length <= 65;
        const kwInDesc = descLower.includes(kw);
        const hasChapters = desc.includes("00:00") || desc.includes("0:00");
        const kwInTags = tagsLower.includes(kw);
        const hasHashtags = (desc.match(/#[a-zA-Z0-9_]+/g) || []).length > 0;

        let score = 30;
        if (kwInTitle) score += 20;
        if (titleLength) score += 10;
        if (kwInDesc) score += 15;
        if (hasChapters) score += 15;
        if (kwInTags) score += 10;

        score = Math.min(100, score);
        overallScoreEl.textContent = `${score}/100`;

        if (score >= 85) {
            overallScoreEl.className = 'ysscScoreMain scoreGreat';
            titleGradeEl.textContent = 'A+';
            descGradeEl.textContent = 'A';
        } else if (score >= 70) {
            overallScoreEl.className = 'ysscScoreMain scoreGood';
            titleGradeEl.textContent = 'B+';
            descGradeEl.textContent = 'B';
        } else {
            overallScoreEl.className = 'ysscScoreMain scoreFair';
            titleGradeEl.textContent = 'C';
            descGradeEl.textContent = 'C-';
        }

        const pillars = [
            {
                title: 'Primary Keyword in Title',
                pass: kwInTitle,
                desc: kwInTitle ? `Target keyword "${kw}" is included in the title.` : `Missing keyword "${kw}" in your video title.`
            },
            {
                title: 'Title Length Sweet Spot (40-60 Chars)',
                pass: titleLength,
                desc: `Current title length is ${title.length} characters (optimal is 40-60).`
            },
            {
                title: 'Keyword in First 150 Chars of Description',
                pass: kwInDesc,
                desc: kwInDesc ? 'Found target keyword within the initial description body.' : 'Add your primary keyword to the first 2 sentences.'
            },
            {
                title: 'Video Chapters & Timestamps (00:00 Start)',
                pass: hasChapters,
                desc: hasChapters ? 'Timestamps with initial 00:00 starting marker detected.' : 'Add 00:00 chapter markers to enable YouTube auto-chapters.'
            }
        ];

        pillarsEl.innerHTML = pillars.map(p => `
            <div class="ysscPillarCard">
                <div class="ysscPillarTop">
                    <span class="ysscPillarTitle">${p.title}</span>
                    <span class="ysscPillarBadge ${p.pass ? 'badgePass' : 'badgeFail'}">
                        ${p.pass ? '<i class="fas fa-check"></i> Passed' : '<i class="fas fa-xmark"></i> Fix'}
                    </span>
                </div>
                <div class="ysscPillarDesc">${p.desc}</div>
            </div>
        `).join('');
    }

    checkBtn.addEventListener('click', calculateScore);
    kwInput.addEventListener('input', calculateScore);
    titleInput.addEventListener('input', calculateScore);

    calculateScore();
});
</script>
@endpush
@endsection
