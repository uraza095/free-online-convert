@extends('layouts.app', ['title' => 'YouTube Description Generator - 5-Part Video SEO Architecture', 'platforms' => $platforms])

@section('content')
<style>
    .ydgWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ydgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ydgBadge {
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
    .ydgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ydgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ydgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .ydgControls {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr auto;
        gap: 12px;
        align-items: flex-end;
        margin-bottom: 24px;
    }
    @media(max-width: 860px) {
        .ydgControls { grid-template-columns: 1fr 1fr; }
    }
    @media(max-width: 540px) {
        .ydgControls { grid-template-columns: 1fr; }
    }
    .ydgGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ydgLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .ydgInput, .ydgSelect {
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
    .ydgInput:focus, .ydgSelect:focus {
        border-color: #ff0000;
        box-shadow: 0 0 0 3px rgba(255,0,0,0.12);
    }
    .ydgGenerateBtn {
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
    .ydgGenerateBtn:hover {
        opacity: 0.95;
        transform: translateY(-1px);
    }

    /* Output Editor */
    .ydgOutputBox {
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 20px;
    }
    .ydgOutputHead {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }
    .ydgOutputTitle {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .ydgCharCount {
        font-size: 12.5px;
        font-weight: 700;
        color: #64748b;
    }

    .ydgTextArea {
        width: 100%;
        height: 380px;
        padding: 16px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-family: inherit;
        font-size: 13.5px;
        color: #1e293b;
        line-height: 1.6;
        background: #ffffff;
        resize: vertical;
        outline: none;
    }
    .ydgTextArea:focus {
        border-color: #ff0000;
    }

    .ydgToolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 14px;
    }
    .ydgCopyBtn {
        background: linear-gradient(135deg, #ff0000 0%, #cc0000 100%);
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        padding: 10px 22px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s;
    }
    .ydgCopyBtn:hover {
        opacity: 0.95;
        transform: translateY(-1px);
    }

    .ydgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .ydgGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ydgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ydgWrap">
    <div class="ydgHeader">
        <div class="ydgBadge"><i class="fab fa-youtube"></i> 5-Part Video SEO Description Builder</div>
        <h1 class="ydgTitle">YouTube Description Generator</h1>
        <p class="ydgSub">Generate structured, high-ranking YouTube video descriptions complete with Above-The-Fold hooks, auto-generated video timestamps, resource links, and search hashtags.</p>
    </div>

    <div class="ydgCard">
        <div class="ydgControls">
            <div class="ydgGroup">
                <label class="ydgLabel">Video Title / Core Topic</label>
                <input type="text" id="ydgTopic" class="ydgInput" placeholder="e.g. Build an AI SaaS in 2026..." value="How to Build and Launch an AI SaaS App in 2026">
            </div>

            <div class="ydgGroup">
                <label class="ydgLabel">Video Content Style</label>
                <select id="ydgStyle" class="ydgSelect">
                    <option value="tutorial" selected>Step-by-Step Tutorial</option>
                    <option value="review">Product / Tool Review</option>
                    <option value="story">Case Study & Results</option>
                    <option value="list">Top 10 Listicle</option>
                </select>
            </div>

            <div class="ydgGroup">
                <label class="ydgLabel">Include Timestamps?</label>
                <select id="ydgIncludeChapters" class="ydgSelect">
                    <option value="yes" selected>Yes (Auto Chapters)</option>
                    <option value="no">No Chapters</option>
                </select>
            </div>

            <button type="button" id="ydgGenerateBtn" class="ydgGenerateBtn">
                <i class="fas fa-wand-magic-sparkles"></i> Generate Description
            </button>
        </div>

        <!-- Output Editor -->
        <div class="ydgOutputBox">
            <div class="ydgOutputHead">
                <span class="ydgOutputTitle"><i class="fas fa-align-left" style="color: #ff0000;"></i> Formatted YouTube Description</span>
                <span class="ydgCharCount"><span id="ydgCharCounter">0</span> / 5,000 characters</span>
            </div>

            <textarea id="ydgText" class="ydgTextArea"></textarea>

            <div class="ydgToolbar">
                <span style="font-size: 12px; color: #64748b;"><i class="fas fa-check-circle" style="color: #16a34a;"></i> Fully formatted with timestamps & clickable links</span>
                <button type="button" id="ydgCopyBtn" class="ydgCopyBtn">
                    <i class="fas fa-copy"></i> Copy Description
                </button>
            </div>
        </div>

        <div class="ydgGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #ff0000;"></i> The 5-Part Description Anatomy for Maximum Search Ranking</h4>
            <ul class="ydgGuideList">
                <li><strong>1. The First 150 Characters (Above-the-Fold):</strong> The first 2 lines appear in search engine snippets and before the <em>"Show more"</em> fold. Always place your core keywords and primary call-to-action here.</li>
                <li><strong>2. YouTube Chapters / Timestamps:</strong> Starting with <code>00:00 - Introduction</code> enables Google search video moments and helps viewers navigate directly to specific answers.</li>
                <li><strong>3. The 3-Hashtag Placement:</strong> Placing 3 relevant hashtags at the bottom auto-renders them above your video title on YouTube watch pages.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const topicInput = document.getElementById('ydgTopic');
    const styleSelect = document.getElementById('ydgStyle');
    const chaptersSelect = document.getElementById('ydgIncludeChapters');
    const generateBtn = document.getElementById('ydgGenerateBtn');

    const textArea = document.getElementById('ydgText');
    const charCounter = document.getElementById('ydgCharCounter');
    const copyBtn = document.getElementById('ydgCopyBtn');

    function toCamelCase(str) {
        return str.replace(/[^a-zA-Z0-9 ]/g, '').split(' ').map(w => w.charAt(0).toUpperCase() + w.slice(1).toLowerCase()).join('');
    }

    function generateDescription() {
        const topic = topicInput.value.trim() || 'AI Web Development';
        const style = styleSelect.value;
        const includeChapters = chaptersSelect.value === 'yes';

        const tag = toCamelCase(topic);

        let chaptersText = "";
        if (includeChapters) {
            chaptersText = `
⏱️ TIMESTAMPS / CHAPTERS:
00:00 - Introduction & Overview
01:30 - Prerequisites & Architecture Setup
04:45 - Core Implementation & Best Practices
09:15 - Live Testing & Deployment
12:30 - Final Results & Next Steps
`;
        }

        const template = `In this video, you'll learn everything you need to know about ${topic}. We break down the complete process step-by-step with practical examples and real-world tips!

🚀 Get the resources & source code mentioned in this video:
👉 https://yourwebsite.com/resources

${chaptersText}
🔗 HELPFUL LINKS & TOOLS MENTIONED:
• Official Tool Setup: https://example.com/tool
• Community Discord Server: https://discord.gg/yourchannel
• Free Starter Template: https://github.com/your-repo

💡 ABOUT THIS CHANNEL:
Welcome to the channel! We publish weekly high-impact tutorials, breakdowns, and guides covering tech, AI, and productivity. Make sure to subscribe and hit the notification bell so you never miss an upload!

🔔 Subscribe for more tutorials: https://youtube.com/@YourChannel?sub_confirmation=1

📱 CONNECT WITH ME:
• Twitter / X: https://x.com/yourhandle
• LinkedIn: https://linkedin.com/in/yourhandle
• Instagram: https://instagram.com/yourhandle

#${tag} #YouTubeTutorial #TechGuide`;

        textArea.value = template.trim();
        updateCount();
    }

    function updateCount() {
        const len = textArea.value.length;
        charCounter.textContent = len;
    }

    textArea.addEventListener('input', updateCount);

    copyBtn.addEventListener('click', function() {
        const text = textArea.value;
        if (!text) return;
        navigator.clipboard.writeText(text).then(() => {
            const orig = copyBtn.innerHTML;
            copyBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => copyBtn.innerHTML = orig, 2000);
        });
    });

    generateBtn.addEventListener('click', generateDescription);
    styleSelect.addEventListener('change', generateDescription);
    chaptersSelect.addEventListener('change', generateDescription);
    topicInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') generateDescription();
    });

    generateDescription();
});
</script>
@endpush
@endsection
