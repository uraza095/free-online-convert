@extends('layouts.app', ['title' => 'YouTube Tag Generator - 500 Character YouTube Studio SEO Tags', 'platforms' => $platforms])

@section('content')
<style>
    .ytgWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ytgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ytgBadge {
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
    .ytgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ytgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ytgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .ytgControls {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr auto;
        gap: 12px;
        align-items: flex-end;
        margin-bottom: 24px;
    }
    @media(max-width: 860px) {
        .ytgControls { grid-template-columns: 1fr 1fr; }
    }
    @media(max-width: 540px) {
        .ytgControls { grid-template-columns: 1fr; }
    }
    .ytgGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ytgLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .ytgInput, .ytgSelect {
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
    .ytgInput:focus, .ytgSelect:focus {
        border-color: #ff0000;
        box-shadow: 0 0 0 3px rgba(255,0,0,0.12);
    }
    .ytgGenerateBtn {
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
    .ytgGenerateBtn:hover {
        opacity: 0.95;
        transform: translateY(-1px);
    }

    /* 500-Character Studio Box */
    .ytgStudioBox {
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 20px;
    }
    .ytgStudioHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }
    .ytgStudioTitle {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .ytgCharCounter {
        font-size: 13px;
        font-weight: 700;
        color: #475569;
    }
    .ytgCharCounter strong {
        color: #ff0000;
    }

    /* Progress bar */
    .ytgProgressTrack {
        height: 6px;
        background: #e2e8f0;
        border-radius: 99px;
        overflow: hidden;
        margin-bottom: 16px;
    }
    .ytgProgressBar {
        height: 100%;
        width: 0%;
        background: #16a34a;
        transition: width 0.3s, background-color 0.3s;
    }

    /* Interactive Tag Chips */
    .ytgTagsContainer {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        min-height: 80px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px;
        margin-bottom: 16px;
    }
    .ytgTagChip {
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        color: #0f172a;
        font-size: 13px;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 20px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s;
    }
    .ytgTagChip:hover {
        background: #e2e8f0;
    }
    .ytgTagRemove {
        cursor: pointer;
        color: #94a3b8;
        font-size: 12px;
    }
    .ytgTagRemove:hover {
        color: #ff0000;
    }

    /* Comma Separated Raw Text Box */
    .ytgRawTextBox {
        width: 100%;
        height: 80px;
        padding: 10px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-family: monospace;
        font-size: 12.5px;
        color: #334155;
        background: #ffffff;
        resize: none;
        margin-bottom: 14px;
    }

    .ytgActionToolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .ytgCopyBtn {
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
    .ytgCopyBtn:hover {
        opacity: 0.95;
        transform: translateY(-1px);
    }

    .ytgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .ytgGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ytgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ytgWrap">
    <div class="ytgHeader">
        <div class="ytgBadge"><i class="fab fa-youtube"></i> YouTube Studio 500-Character Tag Engine</div>
        <h1 class="ytgTitle">YouTube Tag Generator</h1>
        <p class="ytgSub">Generate comma-separated video metadata tags optimized for the 500-character YouTube Studio limit, with real-time character counting and instant 1-click paste.</p>
    </div>

    <div class="ytgCard">
        <div class="ytgControls">
            <div class="ytgGroup">
                <label class="ytgLabel">Video Title / Core Keyword</label>
                <input type="text" id="ytgTopic" class="ytgInput" placeholder="e.g. Next.js Full Stack Tutorial 2026..." value="Build a Full Stack Web App in 2026">
            </div>

            <div class="ytgGroup">
                <label class="ytgLabel">Keyword Match Type</label>
                <select id="ytgMatchType" class="ytgSelect">
                    <option value="balanced" selected>Balanced (Broad & Exact)</option>
                    <option value="exact">High Exact-Search Volume</option>
                    <option value="longtail">Long-Tail Beginner Queries</option>
                </select>
            </div>

            <div class="ytgGroup">
                <label class="ytgLabel">Language / Region</label>
                <select id="ytgLang" class="ytgSelect">
                    <option value="en" selected>English (Global / US)</option>
                    <option value="es">Spanish</option>
                    <option value="hi">Hindi / Hinglish</option>
                </select>
            </div>

            <button type="button" id="ytgGenerateBtn" class="ytgGenerateBtn">
                <i class="fas fa-wand-magic-sparkles"></i> Generate Tags
            </button>
        </div>

        <!-- YouTube Studio 500 Char Interface -->
        <div class="ytgStudioBox">
            <div class="ytgStudioHeader">
                <span class="ytgStudioTitle"><i class="fas fa-tags" style="color: #ff0000;"></i> YouTube Studio Tags Field</span>
                <span class="ytgCharCounter"><span id="ytgCharCount">0</span> / 500 characters</span>
            </div>

            <div class="ytgProgressTrack">
                <div id="ytgProgressBar" class="ytgProgressBar"></div>
            </div>

            <!-- Chips Container -->
            <div id="ytgTagsChips" class="ytgTagsContainer">
                <!-- Chips rendered by JS -->
            </div>

            <label class="ytgLabel" style="margin-bottom: 6px; display: block;">Comma-Separated Output (Ready to Paste in YouTube Studio):</label>
            <textarea id="ytgRawText" class="ytgRawTextBox" readonly></textarea>

            <div class="ytgActionToolbar">
                <span style="font-size: 12px; color: #64748b;"><i class="fas fa-info-circle"></i> Paste directly into <strong>YouTube Studio &rarr; Content &rarr; Video Details &rarr; Show More &rarr; Tags</strong></span>
                <button type="button" id="ytgCopyBtn" class="ytgCopyBtn">
                    <i class="fas fa-copy"></i> Copy for YouTube Studio
                </button>
            </div>
        </div>

        <div class="ytgGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #ff0000;"></i> How YouTube Algorithm Utilizes Video Tags</h4>
            <ul class="yhgGuideList">
                <li><strong>Misspellings & Search Intent:</strong> YouTube primarily uses video tags to understand common spelling errors and alternative search queries that aren't already mentioned in your title or description.</li>
                <li><strong>500 Character Optimization:</strong> Fill between 400 and 480 characters without stuffing irrelevant keywords to maintain strong contextual topic clusters.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const topicInput = document.getElementById('ytgTopic');
    const matchTypeSelect = document.getElementById('ytgMatchType');
    const generateBtn = document.getElementById('ytgGenerateBtn');

    const chipsContainer = document.getElementById('ytgTagsChips');
    const rawTextArea = document.getElementById('ytgRawText');
    const charCountEl = document.getElementById('ytgCharCount');
    const progressBar = document.getElementById('ytgProgressBar');
    const copyBtn = document.getElementById('ytgCopyBtn');

    let currentTags = [];

    function generateTags() {
        const topic = topicInput.value.trim() || 'Full Stack Web App';
        const match = matchTypeSelect.value;

        // Base tag variations
        let baseList = [
            topic,
            `${topic} tutorial`,
            `${topic} full course`,
            `${topic} for beginners`,
            `how to ${topic.toLowerCase()}`,
            `${topic} 2026`,
            `${topic} step by step`,
            `best ${topic.toLowerCase()}`,
            `${topic} guide`,
            `learn ${topic.toLowerCase()}`,
            `web development`,
            `coding tutorial`,
            `programming for beginners`,
            `software engineering`,
            `tech tutorial`
        ];

        if (match === 'longtail') {
            baseList = [
                topic,
                `how to ${topic.toLowerCase()} for beginners step by step`,
                `${topic} complete roadmap 2026`,
                `easiest way to ${topic.toLowerCase()}`,
                `${topic} crash course for students`,
                `${topic} project tutorial with source code`,
                `${topic} free course online`
            ];
        }

        // Filter and fit within 500 characters
        currentTags = [];
        let totalLen = 0;

        for (const t of baseList) {
            const addedLen = (currentTags.length > 0 ? 2 : 0) + t.length; // +2 for comma and space
            if (totalLen + addedLen <= 485) {
                currentTags.push(t);
                totalLen += addedLen;
            }
        }

        renderTags();
    }

    function renderTags() {
        chipsContainer.innerHTML = currentTags.map((tag, idx) => `
            <span class="ytgTagChip">
                ${tag}
                <i class="fas fa-times ytgTagRemove" onclick="removeTag(${idx})"></i>
            </span>
        `).join('');

        const commaStr = currentTags.join(', ');
        rawTextArea.value = commaStr;

        const totalChars = commaStr.length;
        charCountEl.textContent = totalChars;

        const percent = Math.min(100, Math.round((totalChars / 500) * 100));
        progressBar.style.width = `${percent}%`;

        if (totalChars > 480) {
            progressBar.style.backgroundColor = '#e11d48';
        } else if (totalChars > 350) {
            progressBar.style.backgroundColor = '#16a34a';
        } else {
            progressBar.style.backgroundColor = '#3b82f6';
        }
    }

    window.removeTag = function(index) {
        currentTags.splice(index, 1);
        renderTags();
    };

    copyBtn.addEventListener('click', function() {
        const text = rawTextArea.value;
        if (!text) return;
        navigator.clipboard.writeText(text).then(() => {
            const orig = copyBtn.innerHTML;
            copyBtn.innerHTML = '<i class="fas fa-check"></i> Copied to Clipboard!';
            setTimeout(() => copyBtn.innerHTML = orig, 2000);
        });
    });

    generateBtn.addEventListener('click', generateTags);
    matchTypeSelect.addEventListener('change', generateTags);
    topicInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') generateTags();
    });

    generateTags();
});
</script>
@endpush
@endsection
