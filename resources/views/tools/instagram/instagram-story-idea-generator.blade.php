@extends('layouts.app', ['title' => 'Instagram Story Idea Generator - Interactive 3-5 Slide Sequences', 'platforms' => $platforms])

@section('content')
<style>
    .isigWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .isigHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .isigBadge {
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
    .isigTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .isigSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .isigCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .isigControls {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr auto;
        gap: 12px;
        align-items: flex-end;
        margin-bottom: 24px;
    }
    @media(max-width: 860px) {
        .isigControls { grid-template-columns: 1fr 1fr; }
    }
    @media(max-width: 540px) {
        .isigControls { grid-template-columns: 1fr; }
    }
    .isigGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .isigLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .isigInput, .isigSelect {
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
    .isigInput:focus, .isigSelect:focus {
        border-color: #e1306c;
        box-shadow: 0 0 0 3px rgba(225,48,108,0.15);
    }
    .isigGenerateBtn {
        background: linear-gradient(135deg, #e1306c 0%, #833ab4 100%);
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
    .isigGenerateBtn:hover {
        opacity: 0.95;
        transform: translateY(-1px);
    }

    /* Story Sequence Card */
    .isigSequenceList {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    .isigSeqCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        transition: all 0.15s;
    }
    .isigSeqCard:hover {
        background: #ffffff;
        border-color: #e1306c;
        box-shadow: 0 8px 24px rgba(225,48,108,0.08);
        transform: translateY(-2px);
    }
    .isigSeqTop {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }
    .isigSeqBadge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 11.5px;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 6px;
        text-transform: uppercase;
        background: rgba(225,48,108,0.1);
        color: #e1306c;
    }
    .isigStickerBadge {
        font-size: 12px;
        font-weight: 700;
        color: #833ab4;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .isigSeqTitle {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 14px;
    }

    /* 3 to 4 Slide Sequence Grid */
    .isigFramesGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 10px;
        margin-bottom: 16px;
    }
    .isigFrameBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 14px;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .isigFrameNum {
        font-size: 11px;
        font-weight: 800;
        color: #e1306c;
        text-transform: uppercase;
    }
    .isigFrameContent {
        font-size: 13px;
        color: #334155;
        line-height: 1.45;
    }
    .isigFrameSticker {
        font-size: 11.5px;
        font-weight: 700;
        color: #2563eb;
        background: rgba(37,99,235,0.06);
        padding: 4px 8px;
        border-radius: 4px;
        margin-top: 4px;
    }

    .isigActionRow {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #e2e8f0;
        padding-top: 12px;
    }
    .isigSeqGoal {
        font-size: 12px;
        color: #64748b;
        font-weight: 600;
    }
    .isigCopyBtn {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #334155;
        padding: 6px 14px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .isigCopyBtn:hover {
        background: #f1f5f9;
        border-color: #94a3b8;
    }

    .isigGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .isigGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .isigGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="isigWrap">
    <div class="isigHeader">
        <div class="isigBadge"><i class="fas fa-layer-group"></i> Multi-Slide Interactive Storyline Generator</div>
        <h1 class="isigTitle">Instagram Story Idea Generator</h1>
        <p class="isigSub">Generate high-converting 3 to 4 frame Story sequences using interactive Polls, Question Boxes, Emoji Sliders, and Link Stickers to maximize audience retention.</p>
    </div>

    <div class="isigCard">
        <div class="isigControls">
            <div class="isigGroup">
                <label class="isigLabel">Your Niche / Story Topic</label>
                <input type="text" id="isigTopic" class="isigInput" placeholder="e.g. Fitness Coaching, SaaS, Real Estate, E-Commerce..." value="Fitness & Healthy Habits">
            </div>

            <div class="isigGroup">
                <label class="isigLabel">Story Objective</label>
                <select id="isigObjective" class="isigSelect">
                    <option value="all" selected>All Story Objectives</option>
                    <option value="engagement">High Interaction (Polls & Quizzes)</option>
                    <option value="conversion">DM Lead Magnet & Sales</option>
                    <option value="qa">Ask Me Anything / Q&A</option>
                    <option value="bts">Day in the Life & Authentic BTS</option>
                </select>
            </div>

            <div class="isigGroup">
                <label class="isigLabel">Interactive Feature</label>
                <select id="isigSticker" class="isigSelect">
                    <option value="all" selected>Any Sticker</option>
                    <option value="poll">Poll Sticker</option>
                    <option value="qa">Question Box</option>
                    <option value="link">Link Sticker</option>
                    <option value="slider">Emoji Slider</option>
                </select>
            </div>

            <button type="button" id="isigGenerateBtn" class="isigGenerateBtn">
                <i class="fas fa-wand-magic-sparkles"></i> Generate Stories
            </button>
        </div>

        <!-- Story Sequences Feed -->
        <div id="isigContainer" class="isigSequenceList">
            <!-- Populated via JS -->
        </div>

        <div class="isigGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #e1306c;"></i> The Story Interaction Algorithm Principle</h4>
            <ul class="isigGuideList">
                <li><strong>Stickers Boost Story Position to Front of Feed:</strong> When a follower taps your Poll or Quiz sticker, Instagram interprets this as a close-friend interaction and moves your Story circle to the front of their tray.</li>
                <li><strong>The 3-Slide Funnel Strategy:</strong> Slide 1 (Curiosity Hook + Poll) &rarr; Slide 2 (Valuable Solution / Insight) &rarr; Slide 3 (Link Sticker or "DM me" CTA).</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const topicInput = document.getElementById('isigTopic');
    const objectiveSelect = document.getElementById('isigObjective');
    const stickerSelect = document.getElementById('isigSticker');
    const generateBtn = document.getElementById('isigGenerateBtn');
    const container = document.getElementById('isigContainer');

    const storyTemplates = [
        {
            objective: 'engagement',
            objectiveLabel: 'Interaction Spike Funnel',
            sticker: 'poll',
            stickerLabel: '📊 Poll Sticker',
            titleTemplate: "The 2-Option Debate: {T}",
            goal: "High Tap Interaction -> Moves Story to 1st in Feed",
            frames: [
                { num: "Slide 1 (Hook)", content: "Quick question for anyone working on {T}: Do you prefer Method A or Method B?", sticker: "Sticker: Poll (Method A vs Method B)" },
                { num: "Slide 2 (Insight)", content: "Most people vote Method A, but here is why Method B actually produces 2x faster results...", sticker: "Format: Talking video / clean text" },
                { num: "Slide 3 (CTA)", content: "Drop your biggest struggle with {T} below and I'll give you customized feedback!", sticker: "Sticker: Question Box" }
            ]
        },
        {
            objective: 'conversion',
            objectiveLabel: 'DM Lead Magnet Funnel',
            sticker: 'link',
            stickerLabel: '🔗 Link / DM Trigger',
            titleTemplate: "The Free {T} Template Drop",
            goal: "Lead Magnet Downloads & Inbound Direct Messages",
            frames: [
                { num: "Slide 1 (Problem)", content: "Stop wasting hours trying to figure out {T} by yourself. I spent 2 weeks building this free roadmap.", sticker: "Format: Video proof / screen recording" },
                { num: "Slide 2 (Proof)", content: "Here is a quick sneak peek of all the resources inside...", sticker: "Format: Screencast walkthrough" },
                { num: "Slide 3 (Conversion)", content: "Tap the link below or reply 'SEND' to get the download link instantly sent to your DM!", sticker: "Sticker: Link Sticker to Landing Page" }
            ]
        },
        {
            objective: 'qa',
            objectiveLabel: 'Ask Me Anything (AMA)',
            sticker: 'qa',
            stickerLabel: '💬 Question Box',
            titleTemplate: "Office Hours: Answering All Questions on {T}",
            goal: "Authority Building & Content Ideation",
            frames: [
                { num: "Slide 1 (Callout)", content: "Doing a rapid-fire Q&A today! Ask me your #1 burning question about {T} right here 👇", sticker: "Sticker: Question Box ('Ask me about {T}')" },
                { num: "Slide 2 (Answer 1)", content: "Question: 'How do I start {T} on a budget?' -> Here is my 3-step breakdown...", sticker: "Format: Video response holding mic" },
                { num: "Slide 3 (Answer 2)", content: "Question: 'What mistake should I avoid?' -> Don't skip this critical step...", sticker: "Format: Screenshot + text explanation" }
            ]
        },
        {
            objective: 'bts',
            objectiveLabel: 'Raw Behind-The-Scenes',
            sticker: 'slider',
            stickerLabel: '🔥 Emoji Slider',
            titleTemplate: "Behind the Scenes of My {T} Routine",
            goal: "Relatability & Long-Term Audience Loyalty",
            frames: [
                { num: "Slide 1 (Morning)", content: "Real time look at how I structure my day when tackling {T} projects ☕", sticker: "Format: Aesthetic morning B-roll photo" },
                { num: "Slide 2 (Work)", content: "Currently testing this new framework. How intense does this setup look? 😂", sticker: "Sticker: 🔥 Emoji Slider" },
                { num: "Slide 3 (Wrap Up)", content: "Final results from today's test. Always remember consistency beats intensity!", sticker: "Format: Quick selfie video wrap-up" }
            ]
        }
    ];

    function generateStories() {
        const topic = topicInput.value.trim() || 'Healthy Habits';
        const obj = objectiveSelect.value;
        const stk = stickerSelect.value;

        const filtered = storyTemplates.filter(s => {
            const matchObj = (obj === 'all' || s.objective === obj);
            const matchStk = (stk === 'all' || s.sticker === stk);
            return matchObj && matchStk;
        });

        const list = filtered.length > 0 ? filtered : storyTemplates;

        container.innerHTML = list.map((item, idx) => {
            const title = item.titleTemplate.replace(/{T}/g, topic);

            const framesHtml = item.frames.map(f => {
                const content = f.content.replace(/{T}/g, topic);
                const sticker = f.sticker.replace(/{T}/g, topic);
                return `
                    <div class="isigFrameBox">
                        <div class="isigFrameNum">${f.num}</div>
                        <div class="isigFrameContent">${content}</div>
                        <div class="isigFrameSticker">${sticker}</div>
                    </div>
                `;
            }).join('');

            const sequenceText = `${title}\n\n` + item.frames.map(f => `${f.num}: ${f.content.replace(/{T}/g, topic)} (${f.sticker.replace(/{T}/g, topic)})`).join('\n');

            return `
                <div class="isigSeqCard">
                    <div class="isigSeqTop">
                        <span class="isigSeqBadge">
                            <i class="fas fa-layer-group"></i> ${item.objectiveLabel}
                        </span>
                        <span class="isigStickerBadge">
                            ${item.stickerLabel}
                        </span>
                    </div>

                    <div class="isigSeqTitle">${title}</div>

                    <div class="isigFramesGrid">
                        ${framesHtml}
                    </div>

                    <div class="isigActionRow">
                        <span class="isigSeqGoal"><i class="fas fa-bullseye" style="color: #e1306c;"></i> ${item.goal}</span>
                        <button type="button" class="isigCopyBtn" onclick="copyStory(this, '${title.replace(/'/g, "\\'")}', '${sequenceText.replace(/'/g, "\\'").replace(/\n/g, "\\n")}')">
                            <i class="fas fa-copy"></i> Copy Sequence
                        </button>
                    </div>
                </div>
            `;
        }).join('');
    }

    window.copyStory = function(btn, title, text) {
        navigator.clipboard.writeText(text).then(() => {
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => btn.innerHTML = orig, 2000);
        });
    };

    generateBtn.addEventListener('click', generateStories);
    objectiveSelect.addEventListener('change', generateStories);
    stickerSelect.addEventListener('change', generateStories);
    topicInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') generateStories();
    });

    generateStories();
});
</script>
@endpush
@endsection
