@extends('layouts.app', ['title' => 'Instagram Caption Analyzer - SEO, Hook & Truncation Auditor', 'platforms' => $platforms])

@section('content')
<style>
    .icaWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .icaHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .icaBadge {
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
    .icaTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .icaSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .icaCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .icaLayout {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 24px;
    }
    @media(max-width: 860px) {
        .icaLayout { grid-template-columns: 1fr; }
    }

    .icaGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-bottom: 16px;
    }
    .icaLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        display: flex;
        justify-content: space-between;
    }
    .icaTextarea {
        width: 100%;
        height: 180px;
        padding: 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        background: #fff;
        color: #0f172a;
        outline: none;
        transition: all 0.2s;
        line-height: 1.5;
        resize: vertical;
    }
    .icaTextarea:focus {
        border-color: #e1306c;
        box-shadow: 0 0 0 3px rgba(225,48,108,0.15);
    }

    /* Feed Truncation Mockup */
    .icaFeedMockup {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .icaFeedHead {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 12px;
    }
    .icaFeedAvatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: linear-gradient(135deg, #833ab4, #fd1d1d, #fcb045);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 14px;
    }
    .icaFeedUser {
        font-weight: 700;
        font-size: 13px;
        color: #0f172a;
    }
    .icaFeedText {
        font-size: 13px;
        color: #1e293b;
        line-height: 1.45;
        margin-bottom: 12px;
        word-break: break-word;
    }
    .icaFeedMore {
        color: #94a3b8;
        cursor: pointer;
        font-weight: 600;
    }
    .icaTruncationNotice {
        background: #fdf2f8;
        border: 1px dashed #f472b6;
        border-radius: 8px;
        padding: 10px;
        font-size: 11.5px;
        color: #9d174d;
        line-height: 1.4;
    }

    /* Audit Checklist */
    .icaAuditBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        margin-top: 16px;
    }
    .icaAuditHead {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }
    .icaAuditScore {
        font-size: 24px;
        font-weight: 900;
        color: #e1306c;
    }
    .icaChecklist {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .icaCheckItem {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12.5px;
        color: #334155;
    }
    .icaPass { color: #16a34a; font-weight: 700; }
    .icaFail { color: #dc2626; font-weight: 700; }

    /* Key Metric Pills */
    .icaMetricsRow {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-top: 20px;
    }
    @media(max-width: 768px) {
        .icaMetricsRow { grid-template-columns: repeat(2, 1fr); }
    }
    .icaMetricPill {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        text-align: center;
    }
    .icaMetricLabel {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .icaMetricValue {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
    }

    .icaGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .icaGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .icaGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="icaWrap">
    <div class="icaHeader">
        <div class="icaBadge"><i class="fas fa-magnifying-glass-chart"></i> Caption Hook & Truncation Auditor</div>
        <h1 class="icaTitle">Instagram Caption Analyzer</h1>
        <p class="icaSub">Audit your caption for search SEO keywords, inspect the 125-character fold cutoff preview, and score hook strength before publishing.</p>
    </div>

    <div class="icaCard">
        <div class="icaLayout">
            <div>
                <div class="icaGroup">
                    <label class="icaLabel">
                        <span>Paste Your Instagram Caption</span>
                        <span id="charCounter" style="color: #64748b;">0 / 2,200 chars</span>
                    </label>
                    <textarea id="icaInput" class="icaTextarea" placeholder="Write or paste your caption here...">Stop scrolling if you want to grow on Instagram in 2026. 🚨

Most creators fail because they post without an algorithmic keyword strategy. In this carousel, I break down the 4 search ranking factors you need to optimize today:

1. Search intent in the first 125 characters
2. Topic cluster hashtags (3 to 5 targeted tags)
3. Comment reply velocity
4. High save-to-like ratios

Save this post for your next content batching day! 👇

#instagramgrowth #contentcreator #socialmediatips #creatoreconomy</textarea>
                </div>

                <!-- Audit Checklist -->
                <div class="icaAuditBox">
                    <div class="icaAuditHead">
                        <strong style="font-size: 14px; color: #0f172a;">Caption Quality Score</strong>
                        <div id="icaScore" class="icaAuditScore">95 / 100</div>
                    </div>
                    <div class="icaChecklist" id="icaChecklistContainer">
                        <!-- Populated via JS -->
                    </div>
                </div>
            </div>

            <!-- Feed Truncation Fold Mockup -->
            <div>
                <div class="icaFeedMockup">
                    <div>
                        <div class="icaFeedHead">
                            <div class="icaFeedAvatar"><i class="fas fa-user"></i></div>
                            <span class="icaFeedUser">yourhandle</span>
                        </div>

                        <div class="icaFeedText">
                            <strong style="color: #0f172a;">yourhandle</strong>
                            <span id="mockFoldVisible">Stop scrolling if you want to grow on Instagram in 2026. 🚨 Most creators fail because...</span>
                            <span class="icaFeedMore"> ...more</span>
                        </div>
                    </div>

                    <div class="icaTruncationNotice">
                        <i class="fas fa-eye" style="margin-right: 4px;"></i>
                        <strong>Feed Fold Preview:</strong> Only the first <strong>125 characters</strong> appear in the feed before the user must tap "...more".
                    </div>
                </div>
            </div>
        </div>

        <!-- 4 Key Metrics Row -->
        <div class="icaMetricsRow">
            <div class="icaMetricPill">
                <div class="icaMetricLabel">Total Words</div>
                <div id="valWords" class="icaMetricValue">72</div>
            </div>

            <div class="icaMetricPill">
                <div class="icaMetricLabel">Hashtags Count</div>
                <div id="valHashtags" class="icaMetricValue">4 / 30</div>
            </div>

            <div class="icaMetricPill">
                <div class="icaMetricLabel">Reading Time</div>
                <div id="valReadTime" class="icaMetricValue">18 sec</div>
            </div>

            <div class="icaMetricPill">
                <div class="icaMetricLabel">Paragraph Spacing</div>
                <div id="valParagraphs" class="icaMetricValue">6 blocks</div>
            </div>
        </div>

        <div class="icaGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #e1306c;"></i> The Instagram Caption Algorithm Rule</h4>
            <ul class="icaGuideList">
                <li><strong>The 125-Character Hook Rule:</strong> Instagram cuts off captions after roughly 125 characters with a "...more" button. If your opening line doesn't spark intense curiosity, users will keep scrolling.</li>
                <li><strong>Instagram SEO Over Hashtag Stuffing:</strong> Instagram's natural language algorithm indexes caption text for Explore and Search recommendations. 3–5 targeted hashtags with rich keywords perform better than 30 generic tags.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('icaInput');
    const charCounter = document.getElementById('charCounter');
    const scoreEl = document.getElementById('icaScore');
    const mockFoldVisible = document.getElementById('mockFoldVisible');
    const checklistContainer = document.getElementById('icaChecklistContainer');

    const valWords = document.getElementById('valWords');
    const valHashtags = document.getElementById('valHashtags');
    const valReadTime = document.getElementById('valReadTime');
    const valParagraphs = document.getElementById('valParagraphs');

    function analyzeCaption() {
        const text = input.value;
        const totalChars = text.length;
        charCounter.textContent = `${totalChars.toLocaleString()} / 2,200 chars`;

        // Truncation fold at 125 chars
        const foldSnippet = text.length > 125 ? text.substring(0, 125) : text;
        mockFoldVisible.textContent = foldSnippet || 'Your caption will appear here...';

        // Words & Read time
        const words = text.trim() ? text.trim().split(/\s+/).length : 0;
        const readTimeSec = Math.max(1, Math.round((words / 200) * 60));

        // Hashtags
        const hashtagMatches = text.match(/#[a-zA-Z0-9_]+/g) || [];
        const hashtagCount = hashtagMatches.length;

        // Paragraphs
        const paragraphs = text.split(/\n+/).filter(p => p.trim().length > 0).length;

        valWords.textContent = words.toLocaleString();
        valHashtags.textContent = `${hashtagCount} / 30`;
        valReadTime.textContent = `${readTimeSec} sec`;
        valParagraphs.textContent = `${paragraphs} blocks`;

        // Audit rules
        let score = 0;
        const checks = [];

        // 1. Hook length & power (> 30 chars in hook)
        if (text.length >= 30) {
            score += 25;
            checks.push({ pass: true, text: "Strong Opening Hook before the '...more' fold (+25 pts)" });
        } else {
            checks.push({ pass: false, text: "Caption is too brief or missing an opening hook (+0/25)" });
        }

        // 2. Readability & Line breaks
        if (paragraphs >= 2) {
            score += 25;
            checks.push({ pass: true, text: "Clean Line Breaks & Skimmable Formatting (+25 pts)" });
        } else {
            checks.push({ pass: false, text: "Wall of text: Add line breaks between points (+0/25)" });
        }

        // 3. Clear CTA (save, comment, share, link, tap)
        const ctaRegex = /(save|comment|share|link|tap|below|grab|dm|read)/i;
        if (ctaRegex.test(text)) {
            score += 25;
            checks.push({ pass: true, text: "Call-to-Action (Save/Comment/Share) included (+25 pts)" });
        } else {
            checks.push({ pass: false, text: "Missing direct Call-To-Action (e.g. Save this post) (+0/25)" });
        }

        // 4. Optimal Hashtags (3 to 8 recommended)
        if (hashtagCount >= 2 && hashtagCount <= 10) {
            score += 25;
            checks.push({ pass: true, text: "Optimal Hashtag Count (3-10 tags) for SEO (+25 pts)" });
        } else if (hashtagCount > 10) {
            score += 15;
            checks.push({ pass: true, text: "Over 10 hashtags: Consider pruning to 5 high-relevance tags (+15 pts)" });
        } else {
            checks.push({ pass: false, text: "Missing hashtags: Add 3-5 relevant category tags (+0/25)" });
        }

        scoreEl.textContent = `${score} / 100`;

        checklistContainer.innerHTML = checks.map(c => `
            <div class="icaCheckItem">
                <i class="fas ${c.pass ? 'fa-circle-check icaPass' : 'fa-circle-xmark icaFail'}"></i>
                <span>${c.text}</span>
            </div>
        `).join('');
    }

    input.addEventListener('input', analyzeCaption);
    analyzeCaption();
});
</script>
@endpush
@endsection
