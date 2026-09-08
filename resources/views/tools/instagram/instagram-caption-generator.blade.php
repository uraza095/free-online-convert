@extends('layouts.app', ['title' => 'Instagram Caption Generator - Viral, Aesthetic & Engaging Post Captions', 'platforms' => $platforms])

@section('content')
<style>
    .icgWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .icgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .icgBadge {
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
    .icgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .icgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .icgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .icgLayout {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 24px;
    }
    @media(max-width: 860px) {
        .icgLayout { grid-template-columns: 1fr; }
    }

    .icgGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .icgGrid { grid-template-columns: 1fr; }
    }
    .icgGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .icgGroupFull {
        grid-column: 1 / -1;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .icgLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .icgInput, .icgSelect, .icgTextarea {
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
    .icgInput:focus, .icgSelect:focus, .icgTextarea:focus {
        border-color: #e1306c;
        box-shadow: 0 0 0 3px rgba(225,48,108,0.15);
    }
    .icgBtn {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #e1306c 0%, #833ab4 50%, #405de6 100%);
        color: #ffffff;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    .icgBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(225,48,108,0.25);
    }

    /* Live Feed Post Mockup */
    .icgMockup {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
    }
    .icgMockHead {
        padding: 12px 14px;
        display: flex;
        align-items: center;
        gap: 10px;
        border-bottom: 1px solid #f1f5f9;
    }
    .icgMockAvatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: linear-gradient(135deg, #f59e0b 0%, #e1306c 50%, #833ab4 100%);
        padding: 2px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 13px;
        font-weight: 800;
    }
    .icgMockUser {
        font-size: 13px;
        font-weight: 700;
        color: #0f172a;
    }
    .icgMockMedia {
        width: 100%;
        height: 180px;
        background: linear-gradient(135deg, #fbcfe8 0%, #fed7aa 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 40px;
    }
    .icgMockIcons {
        padding: 10px 14px 6px;
        display: flex;
        justify-content: space-between;
        color: #0f172a;
        font-size: 16px;
    }
    .icgMockIconsLeft {
        display: flex;
        gap: 14px;
    }
    .icgMockCaption {
        padding: 0 14px 14px;
        font-size: 13px;
        line-height: 1.5;
        color: #0f172a;
    }
    .icgMockCapText {
        white-space: pre-line;
        max-height: 140px;
        overflow-y: auto;
    }

    /* Output Variations List */
    .icgResultsList {
        display: flex;
        flex-direction: column;
        gap: 16px;
        margin-top: 24px;
    }
    .icgCopyCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 18px;
        transition: all 0.2s;
    }
    .icgCopyCard:hover {
        background: #fff;
        border-color: #e1306c;
        box-shadow: 0 4px 14px rgba(225,48,108,0.08);
    }
    .icgCopyHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    .icgCopyStyleBadge {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        color: #e1306c;
        background: #fff1f2;
        padding: 3px 8px;
        border-radius: 6px;
    }
    .icgCopyText {
        font-size: 14px;
        line-height: 1.6;
        color: #0f172a;
        white-space: pre-line;
        margin-bottom: 12px;
    }
    .icgActionRow {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
    }
    .icgSmallBtn {
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        border: 1px solid #cbd5e1;
        background: #fff;
        color: #334155;
        transition: all 0.15s;
    }
    .icgSmallBtnPrimary {
        background: #e1306c;
        color: #fff;
        border-color: #e1306c;
    }
    .icgSmallBtnPrimary:hover {
        background: #be185d;
    }

    .icgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .icgGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .icgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="icgWrap">
    <div class="icgHeader">
        <div class="icgBadge"><i class="fa-brands fa-instagram"></i> Aesthetic, Storytelling & CTA Captions</div>
        <h1 class="icgTitle">Instagram Caption Generator</h1>
        <p class="icgSub">Generate engaging, aesthetic, funny, or business-focused Instagram captions complete with line breaks, relevant emojis, and strategic calls-to-action.</p>
    </div>

    <div class="icgCard">
        <div class="icgLayout">
            <!-- Left Form Input -->
            <div>
                <div class="icgGrid">
                    <div class="icgGroupFull">
                        <label class="icgLabel">Post Topic or Photo Description</label>
                        <input type="text" id="icgTopic" class="icgInput" placeholder="e.g. Golden hour sunset at the beach, launching our new coffee blend, morning gym workout" value="Golden hour sunset walk at the beach">
                    </div>

                    <div class="icgGroup">
                        <label class="icgLabel">Caption Vibe & Tone</label>
                        <select id="icgTone" class="icgSelect">
                            <option value="Aesthetic & Cozy" selected>Aesthetic & Cozy</option>
                            <option value="Funny & Relatable">Funny & Relatable</option>
                            <option value="Short & Minimalist">Short & Minimalist (1-Liner)</option>
                            <option value="Storytelling & Deep">Storytelling & Deep</option>
                            <option value="Business & CTA Driven">Business & CTA Driven</option>
                            <option value="Hype & Motivation">Hype & Motivation</option>
                        </select>
                    </div>

                    <div class="icgGroup">
                        <label class="icgLabel">Include Strategic Hashtags</label>
                        <select id="icgHashtags" class="icgSelect">
                            <option value="yes" selected>Yes (3-5 Relevant Tags)</option>
                            <option value="no">No (Clean Text Only)</option>
                        </select>
                    </div>
                </div>

                <button id="icgGenBtn" class="icgBtn">
                    <i class="fas fa-wand-magic-sparkles"></i> Generate Instagram Captions
                </button>
            </div>

            <!-- Right Feed Post Mockup -->
            <div>
                <div class="icgMockup">
                    <div class="icgMockHead">
                        <div class="icgMockAvatar"><i class="fas fa-user"></i></div>
                        <div class="icgMockUser">your_account</div>
                    </div>
                    <div class="icgMockMedia">🌅</div>
                    <div class="icgMockIcons">
                        <div class="icgMockIconsLeft">
                            <i class="far fa-heart"></i>
                            <i class="far fa-comment"></i>
                            <i class="far fa-paper-plane"></i>
                        </div>
                        <i class="far fa-bookmark"></i>
                    </div>
                    <div class="icgMockCaption">
                        <span style="font-weight: 700;">your_account</span> <span id="icgMockText" class="icgMockCapText">Chasing the golden light before the day slips away. 🕊️✨

Sometimes the best moments are the quiet ones.

#sunsetlovers #goldenhour #aesthetic</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Output Variations List -->
        <div class="icgResultsList" id="icgResultsList">
            <!-- Populated via JS -->
        </div>

        <div class="icgGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #e1306c;"></i> The First-Line Instagram Hook Secret</h4>
            <ul class="icgGuideList">
                <li><strong>The 125-Character Truncation:</strong> Instagram hides the rest of your caption behind a <em>"...more"</em> button after 125 characters. Make your first sentence impossible not to click.</li>
                <li><strong>Spacing & Clean Line Breaks:</strong> Use clean spacing between paragraphs to prevent long walls of unreadable text.</li>
                <li><strong>Question Prompt at the End:</strong> Always close with a simple question (e.g. *1 or 2?* or *Which slide is your favorite?*) to 3x your comment engagement.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const topicInput = document.getElementById('icgTopic');
    const toneSelect = document.getElementById('icgTone');
    const hashtagSelect = document.getElementById('icgHashtags');
    const genBtn = document.getElementById('icgGenBtn');
    const resultsContainer = document.getElementById('icgResultsList');
    const mockText = document.getElementById('icgMockText');

    function generateCaptions() {
        const topic = topicInput.value.trim() || 'this moment';
        const tone = toneSelect.value;
        const addTags = hashtagSelect.value === 'yes';

        const cleanTopic = topic.replace(/[^a-zA-Z0-9 ]/g, '').toLowerCase();
        const tag1 = '#' + cleanTopic.split(' ').slice(0, 2).join('');
        const tagSuffix = addTags ? `\n\n${tag1} #instagood #instadaily #explorepage` : '';

        const variations = [
            {
                style: "Aesthetic & Mood",
                text: `Chasing the moments that make you feel truly alive. 🕊️✨\n\n${topic} hits completely different when you take a second to slow down.${tagSuffix}`
            },
            {
                style: "Short & Punchy (High Aesthetic)",
                text: `${topic}. Nothing more, nothing less. ☕💫${tagSuffix}`
            },
            {
                style: "Relatable & Engaging Question",
                text: `Tell me I'm not the only one obsessed with ${topic}? 😭🙌\n\nRate this vibe from 1 to 10 in the comments 👇${tagSuffix}`
            },
            {
                style: "Storytelling & Mindset",
                text: `Reminder for today: Don't forget to appreciate the simple things.\n\nTaking in ${topic} reminded me how important it is to pause and recharge. 🌱✨\n\nWhat was the highlight of your day?${tagSuffix}`
            },
            {
                style: "Hype & Confidence",
                text: `Entering a new chapter and not looking back. ⚡🔥\n\n${topic} was the energy we needed today. Save this for future inspiration!${tagSuffix}`
            }
        ];

        mockText.textContent = variations[0].text;

        resultsContainer.innerHTML = variations.map((item, idx) => `
            <div class="icgCopyCard">
                <div class="icgCopyHeader">
                    <span class="icgCopyStyleBadge">${item.style}</span>
                </div>
                <div class="icgCopyText" id="capText_${idx}">${item.text}</div>
                <div class="icgActionRow">
                    <button class="icgSmallBtn" onclick="previewCaption(${idx})"><i class="fas fa-eye"></i> Preview</button>
                    <button class="icgSmallBtn icgSmallBtnPrimary" onclick="copyCaptionText(this, 'capText_${idx}')"><i class="fas fa-copy"></i> Copy Caption</button>
                </div>
            </div>
        `).join('');

        window.currentCaptions = variations;
    }

    window.previewCaption = function(idx) {
        if (window.currentCaptions && window.currentCaptions[idx]) {
            mockText.textContent = window.currentCaptions[idx].text;
        }
    };

    window.copyCaptionText = function(btn, textId) {
        const text = document.getElementById(textId).textContent;
        navigator.clipboard.writeText(text).then(() => {
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => btn.innerHTML = orig, 2000);
        });
    };

    genBtn.addEventListener('click', generateCaptions);
    toneSelect.addEventListener('change', generateCaptions);
    hashtagSelect.addEventListener('change', generateCaptions);
    topicInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') generateCaptions();
    });

    generateCaptions();
});
</script>
@endpush
@endsection
