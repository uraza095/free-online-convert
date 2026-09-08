@extends('layouts.app', ['title' => 'Twitter (X) Caption Generator - High-Engagement Media Captions', 'platforms' => $platforms])

@section('content')
<style>
    .tcgWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .tcgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .tcgBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(29, 161, 242, 0.12) 0%, rgba(15, 23, 42, 0.08) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .tcgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .tcgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .tcgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .tcgGridInputs {
        display: grid;
        grid-template-columns: 1fr 1.5fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .tcgGridInputs { grid-template-columns: 1fr; }
    }
    .tcgGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .tcgLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .tcgInput, .tcgSelect {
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
    .tcgInput:focus, .tcgSelect:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }
    .tcgBtn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 14px 20px;
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        color: #fff;
        font-size: 15px;
        font-weight: 700;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.2s;
    }
    .tcgBtn:hover {
        background: #0284c7;
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(2, 132, 199, 0.25);
    }

    /* Result Cards */
    .tcgResults {
        display: flex;
        flex-direction: column;
        gap: 16px;
        margin-top: 24px;
    }
    .tcgCaptionCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px;
        transition: all 0.15s;
    }
    .tcgCaptionCard:hover {
        border-color: #0284c7;
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.06);
    }
    .tcgCaptionHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    .tcgCaptionType {
        font-size: 12px;
        font-weight: 800;
        color: #0284c7;
        text-transform: uppercase;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .tcgCaptionText {
        font-size: 14.5px;
        color: #0f172a;
        line-height: 1.5;
        white-space: pre-line;
        margin-bottom: 12px;
        font-weight: 500;
    }
    .tcgCaptionFooter {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #e2e8f0;
        padding-top: 10px;
    }
    .tcgCaptionChars {
        font-size: 12px;
        font-weight: 700;
        color: #16a34a;
    }
    .tcgCopyBtn {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        padding: 5px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        color: #475569;
        cursor: pointer;
        transition: all 0.15s;
    }
    .tcgCopyBtn:hover {
        background: #0284c7;
        border-color: #0284c7;
        color: #fff;
    }

    .tcgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .tcgGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .tcgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="tcgWrap">
    <div class="tcgHeader">
        <div class="tcgBadge"><i class="fab fa-x-twitter"></i> Media & Visual Caption Engine</div>
        <h1 class="tcgTitle">Twitter Caption Generator</h1>
        <p class="tcgSub">Generate engaging captions for images, product UI screenshots, charts, video clips, and announcements on Twitter (X).</p>
    </div>

    <div class="tcgCard">
        <div class="tcgGridInputs">
            <div class="tcgGroup">
                <label class="tcgLabel">Media Type</label>
                <select id="tcgMediaType" class="tcgSelect">
                    <option value="screenshot" selected>📸 UI / Product Screenshot</option>
                    <option value="chart">📊 Chart / Data Graph</option>
                    <option value="video">🎥 Short Video / Demo</option>
                    <option value="launch">🚀 Launch / Feature Update</option>
                </select>
            </div>

            <div class="tcgGroup">
                <label class="tcgLabel">What Does The Media Show?</label>
                <input type="text" id="tcgContent" class="tcgInput" placeholder="e.g. New dark mode dashboard redesign and analytics table">
            </div>

            <div class="tcgGroup">
                <label class="tcgLabel">Desired Outcome / Goal</label>
                <input type="text" id="tcgGoal" class="tcgInput" placeholder="e.g. Feedback, Retweets, Signups">
            </div>
        </div>

        <button type="button" class="tcgBtn" id="tcgSubmitBtn">
            <i class="fas fa-sparkles"></i> Generate Engaging Captions
        </button>

        <div class="tcgResults" id="tcgResultsContainer">
            <!-- Populated via JS -->
        </div>

        <div class="tcgGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> Best Practices for Media Tweets on X</h4>
            <ul class="tcgGuideList">
                <li><strong>Contextualize the Visual:</strong> Never post an image or video without text explaining <em>why the reader should care in the first 2 seconds</em>.</li>
                <li><strong>Prompt Engagement:</strong> Media posts that end with an opinion question (e.g. "Option A or Option B?") earn significantly more replies, triggering the algorithm's discussion boost.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const mediaSelect = document.getElementById('tcgMediaType');
    const contentInput = document.getElementById('tcgContent');
    const goalInput = document.getElementById('tcgGoal');
    const btn = document.getElementById('tcgSubmitBtn');
    const container = document.getElementById('tcgResultsContainer');

    const captionTemplates = [
        {
            type: "🔥 The Curiosity & Teardown Hook",
            icon: "fa-fire",
            getCaption: (c, g) => `Spent 40+ hours redesigning this:\n\n${c}\n\nCleaned up the UI, removed 60% of the cognitive clutter, and 10x'd page load speed.\n\nDrop your honest thoughts below 👇`
        },
        {
            type: "💡 The Insight & Key Takeaway",
            icon: "fa-lightbulb",
            getCaption: (c, g) => `This single visual explains why most systems break:\n\n${c}\n\nFocus on simplifying the core loop before adding more features.\n\nSave this for your next sprint 📌`
        },
        {
            type: "🚀 The Feature Launch & Announcement",
            icon: "fa-rocket",
            getCaption: (c, g) => `It's finally live! 🎉\n\n${c}\n\nBuilt entirely based on your feedback over the past 3 weeks.\n\nTry it out now and let me know what you think 👇`
        },
        {
            type: "💬 The A/B Feedback Poll Question",
            icon: "fa-comments",
            getCaption: (c, g) => `Quick design check for the community:\n\n${c}\n\nWhich version feels cleaner and more intuitive to you? A or B? 👇`
        }
    ];

    function renderCaptions() {
        const c = contentInput.value.trim() || 'our new analytics dashboard';
        const g = goalInput.value.trim() || 'user feedback';

        container.innerHTML = captionTemplates.map(item => {
            let capText = item.getCaption(c, g);
            if (capText.length > 280) {
                capText = capText.substring(0, 277) + '...';
            }

            return `
                <div class="tcgCaptionCard">
                    <div class="tcgCaptionHeader">
                        <div class="tcgCaptionType"><i class="fas ${item.icon}"></i> ${item.type}</div>
                        <button type="button" class="tcgCopyBtn" onclick="copyCaptionText(this, \`${encodeURIComponent(capText)}\`)">
                            <i class="far fa-copy"></i> Copy Caption
                        </button>
                    </div>
                    <div class="tcgCaptionText">${capText}</div>
                    <div class="tcgCaptionFooter">
                        <span class="tcgCaptionChars"><i class="fas fa-check-circle"></i> ${capText.length}/280 Chars (Compliant)</span>
                        <span style="font-size: 11.5px; color: #64748b;">Optimized for media engagement</span>
                    </div>
                </div>
            `;
        }).join('');
    }

    window.copyCaptionText = function(btn, encodedStr) {
        const text = decodeURIComponent(encodedStr);
        navigator.clipboard.writeText(text).then(() => {
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            btn.style.background = '#16a34a';
            btn.style.borderColor = '#16a34a';
            btn.style.color = '#fff';
            setTimeout(() => {
                btn.innerHTML = orig;
                btn.style.background = '#fff';
                btn.style.borderColor = '#cbd5e1';
                btn.style.color = '#475569';
            }, 2000);
        });
    };

    btn.addEventListener('click', renderCaptions);
    renderCaptions();
});
</script>
@endpush
@endsection
