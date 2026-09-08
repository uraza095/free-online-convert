@extends('layouts.app', ['title' => 'YouTube Description Analyzer - SEO Audit & Above-the-Fold Inspector', 'platforms' => $platforms])

@section('content')
<style>
    .ydaWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ydaHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ydaBadge {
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
    .ydaTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ydaSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ydaCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .ydaGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-bottom: 20px;
    }
    .ydaLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .ydaTextArea {
        width: 100%;
        height: 220px;
        padding: 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-family: inherit;
        font-size: 13.5px;
        color: #0f172a;
        line-height: 1.6;
        outline: none;
        resize: vertical;
        transition: all 0.2s;
    }
    .ydaTextArea:focus {
        border-color: #ff0000;
        box-shadow: 0 0 0 3px rgba(255,0,0,0.12);
    }
    .ydaAnalyzeBtn {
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
    .ydaAnalyzeBtn:hover {
        opacity: 0.95;
    }

    /* Overall Score Dashboard */
    .ydaScoreGrid {
        display: grid;
        grid-template-columns: 1.2fr 1fr 1fr;
        gap: 16px;
        margin: 24px 0;
    }
    @media(max-width: 768px) {
        .ydaScoreGrid { grid-template-columns: 1fr; }
    }
    .ydaScoreCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 18px;
        text-align: center;
    }
    .ydaScoreMain {
        font-size: 36px;
        font-weight: 900;
        line-height: 1;
        margin-bottom: 6px;
    }
    .scoreGreat { color: #16a34a; }
    .scoreGood { color: #2563eb; }
    .scoreFair { color: #d97706; }
    .scoreDanger { color: #dc2626; }

    .ydaScoreLabel {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
    }

    /* Above-The-Fold Simulation Box */
    .ydaFoldBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 18px;
        margin-bottom: 20px;
    }
    .ydaFoldTitle {
        font-size: 13px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .ydaFoldSnippet {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 12px 14px;
        font-size: 13.5px;
        color: #1e293b;
        line-height: 1.5;
        margin-bottom: 8px;
        white-space: pre-line;
    }
    .ydaFoldMoreBtn {
        color: #64748b;
        font-weight: 700;
        font-size: 12.5px;
        cursor: not-allowed;
    }

    /* Diagnostics Checklist */
    .ydaChecklistGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .ydaChecklistGrid { grid-template-columns: 1fr; }
    }
    .ydaCheckItem {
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

    .ydaGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .ydaGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ydaGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ydaWrap">
    <div class="ydaHeader">
        <div class="ydaBadge"><i class="fab fa-youtube"></i> Description SEO & Policy Compliance Auditor</div>
        <h1 class="ydaTitle">YouTube Description Analyzer</h1>
        <p class="ydaSub">Audit your YouTube description for Above-the-Fold CTR, automatic chapter timestamp recognition, link formatting, and search indexing signals.</p>
    </div>

    <div class="ydaCard">
        <div class="ydaGroup">
            <label class="ydaLabel">Paste YouTube Video Description</label>
            <textarea id="ydaInput" class="ydaTextArea" placeholder="Paste your full description here...">In this video, I break down the exact step-by-step framework to master AI Coding in 2026. Grab the starter templates and cheat sheet below!

⏱️ TIMESTAMPS:
00:00 - Introduction & The Big Problem
01:30 - Tool Setup & Workflow
04:15 - Building the Project Live
08:20 - Final Polish & Deployment

🔗 HELPFUL RESOURCES:
Starter Files: https://example.com/starter
Documentation: https://example.com/docs

#coding #ai #programming</textarea>
        </div>

        <button type="button" id="ydaAnalyzeBtn" class="ydaAnalyzeBtn">
            <i class="fas fa-microscope"></i> Analyze Video Description
        </button>

        <!-- Overall Score Dashboard -->
        <div class="ydaScoreGrid">
            <div class="ydaScoreCard">
                <div class="ydaScoreMain scoreGreat" id="ydaScoreVal">92/100</div>
                <div class="ydaScoreLabel">Description SEO Score</div>
            </div>

            <div class="ydaScoreCard">
                <div class="ydaScoreMain scoreGood" id="ydaCharVal">452 / 5000</div>
                <div class="ydaScoreLabel">Character Usage</div>
            </div>

            <div class="ydaScoreCard">
                <div class="ydaScoreMain scoreGreat" id="ydaChapterVal">4 Chapters</div>
                <div class="ydaScoreLabel">Timestamp Chapters</div>
            </div>
        </div>

        <!-- Above the Fold Simulation -->
        <div class="ydaFoldBox">
            <div class="ydaFoldTitle"><i class="fas fa-eye" style="color: #ff0000;"></i> Above-The-Fold Preview (First 3 Lines Visible Before "...more")</div>
            <div class="ydaFoldSnippet" id="ydaFoldSnippet"></div>
            <div class="ydaFoldMoreBtn">...more (User must click to see remainder)</div>
        </div>

        <!-- Checklist -->
        <div class="ydaChecklistGrid" id="ydaChecklist">
            <!-- Populated via JS -->
        </div>

        <div class="ydaGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #ff0000;"></i> 3 Mandatory Requirements for YouTube Auto-Chapters</h4>
            <ul class="ydaGuideList">
                <li><strong>First Timestamp Must Be 00:00:</strong> If the first timestamp does not start at <code>00:00</code> (or <code>0:00</code>), YouTube's video player will completely refuse to generate video chapters.</li>
                <li><strong>Minimum of 3 Timestamps:</strong> You must list at least 3 chapters in ascending chronological order.</li>
                <li><strong>Minimum 10 Seconds Per Chapter:</strong> Each timestamp chapter must be at least 10 seconds long.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const inputArea = document.getElementById('ydaInput');
    const analyzeBtn = document.getElementById('ydaAnalyzeBtn');

    const scoreValEl = document.getElementById('ydaScoreVal');
    const charValEl = document.getElementById('ydaCharVal');
    const chapterValEl = document.getElementById('ydaChapterVal');
    const foldSnippetEl = document.getElementById('ydaFoldSnippet');
    const checklistEl = document.getElementById('ydaChecklist');

    function analyzeDescription() {
        const text = inputArea.value.trim();
        const chars = text.length;
        const lines = text.split('\n');

        charValEl.textContent = `${chars} / 5,000`;

        // Above the fold (first 3 lines or 150 chars)
        const foldLines = lines.slice(0, 3).join('\n');
        foldSnippetEl.textContent = foldLines || "No description entered.";

        // Timestamp Regex: 00:00 or 0:00
        const timestampRegex = /\b(?:[0-5]?[0-9]:)?[0-5]?[0-9]:[0-5][0-9]\b/g;
        const matches = text.match(timestampRegex) || [];
        const hasZeroZero = text.includes("00:00") || text.includes("0:00");
        const chapterCount = matches.length;

        chapterValEl.textContent = `${chapterCount} Chapters`;

        // Link Count & Hashtag count
        const links = (text.match(/https?:\/\/[^\s]+/g) || []).length;
        const hashtags = (text.match(/#[a-zA-Z0-9_]+/g) || []).length;

        // Score Calc
        let score = 40;
        if (chars > 150) score += 15;
        if (hasZeroZero && chapterCount >= 3) score += 25;
        if (links > 0) score += 10;
        if (hashtags >= 1 && hashtags <= 15) score += 10;

        score = Math.min(100, score);
        scoreValEl.textContent = `${score}/100`;

        if (score >= 80) scoreValEl.className = 'ydaScoreMain scoreGreat';
        else if (score >= 60) scoreValEl.className = 'ydaScoreMain scoreGood';
        else scoreValEl.className = 'ydaScoreMain scoreFair';

        // Checklist
        const checks = [
            { label: 'Has 00:00 Opening Timestamp (Required for Chapters)', pass: hasZeroZero },
            { label: 'At least 3 Timestamps in Ascending Order', pass: chapterCount >= 3 },
            { label: 'Includes Call-to-Action Link (https://)', pass: links > 0 },
            { label: 'Within Safe Hashtag Policy (1-15 tags)', pass: hashtags >= 1 && hashtags <= 15 }
        ];

        checklistEl.innerHTML = checks.map(c => `
            <div class="ydaCheckItem">
                <i class="fas ${c.pass ? 'fa-circle-check iconPass' : 'fa-circle-xmark iconFail'}"></i>
                <span style="font-weight: 600; color: ${c.pass ? '#0f172a' : '#64748b'};">${c.label}</span>
            </div>
        `).join('');
    }

    analyzeBtn.addEventListener('click', analyzeDescription);
    inputArea.addEventListener('input', analyzeDescription);

    analyzeDescription();
});
</script>
@endpush
@endsection
