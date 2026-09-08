@extends('layouts.app', ['title' => 'TikTok Comment Generator - Viral, Funny & High-Engagement Comments', 'platforms' => $platforms])

@section('content')
<style>
    .tcgWrap {
        max-width: 920px;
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
        background: linear-gradient(135deg, rgba(59,130,246,0.12) 0%, rgba(255,0,80,0.12) 100%);
        color: #2563eb;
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

    .tcgGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .tcgGrid { grid-template-columns: 1fr; }
    }
    .tcgGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .tcgGroupFull {
        grid-column: 1 / -1;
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
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.15);
    }
    .tcgBtn {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 50%, #0f172a 100%);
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
    .tcgBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(37,99,235,0.25);
    }

    /* Comments Output List */
    .tcgList {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-top: 24px;
    }
    .tcgItem {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        transition: all 0.15s;
    }
    .tcgItem:hover {
        background: #ffffff;
        border-color: #2563eb;
        box-shadow: 0 4px 14px rgba(37,99,235,0.08);
    }
    .tcgText {
        font-size: 14.5px;
        color: #0f172a;
        line-height: 1.5;
        font-weight: 500;
    }
    .tcgCategoryTag {
        display: inline-block;
        font-size: 11px;
        font-weight: 700;
        color: #2563eb;
        background: #eff6ff;
        padding: 2px 8px;
        border-radius: 4px;
        margin-top: 6px;
    }
    .tcgCopyBtn {
        padding: 8px 14px;
        background: #ffffff;
        color: #2563eb;
        border: 1px solid #bfdbfe;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s;
        display: flex;
        align-items: center;
        gap: 6px;
        flex-shrink: 0;
    }
    .tcgCopyBtn:hover {
        background: #2563eb;
        color: #ffffff;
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
        <div class="tcgBadge"><i class="fas fa-comments"></i> Engagement & Top Comment Generator</div>
        <h1 class="tcgTitle">TikTok Comment Generator</h1>
        <p class="tcgSub">Generate clever, hilarious, viral, supportive, or debate-starting comments tailored to any video topic to earn Top Comment pinned spots.</p>
    </div>

    <div class="tcgCard">
        <div class="tcgGrid">
            <div class="tcgGroupFull">
                <label class="tcgLabel">Video Topic / Content Context</label>
                <input type="text" id="tcgTopic" class="tcgInput" placeholder="e.g. gym transformation, cooking steak, pov funny mom, crypto trading" value="gym workout motivation">
            </div>

            <div class="tcgGroup">
                <label class="tcgLabel">Comment Vibe & Style</label>
                <select id="tcgStyle" class="tcgSelect">
                    <option value="Viral Humor & Relatable" selected>Viral Humor & Relatable</option>
                    <option value="Supportive & Hype">Supportive & Hype</option>
                    <option value="Witty & Sarcastic">Witty & Sarcastic</option>
                    <option value="Debate & Question Trigger">Debate & Question Trigger</option>
                    <option value="POV & Situational">POV & Situational</option>
                </select>
            </div>

            <div class="tcgGroup">
                <label class="tcgLabel">Include Emojis</label>
                <select id="tcgEmoji" class="tcgSelect">
                    <option value="yes" selected>Yes (Expressive & Natural)</option>
                    <option value="subtle">Subtle (1 Emoji Max)</option>
                    <option value="no">No (Clean Text Only)</option>
                </select>
            </div>
        </div>

        <button id="tcgGenBtn" class="tcgBtn">
            <i class="fas fa-wand-magic-sparkles"></i> Generate Viral Comments
        </button>

        <div id="tcgList" class="tcgList">
            <!-- Populated via JS -->
        </div>

        <div class="tcgGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #2563eb;"></i> 3 Strategies to Win Top Pinned Comments</h4>
            <ul class="tcgGuideList">
                <li><strong>Comment Within the First 10 Minutes:</strong> The TikTok algorithm heavily ranks early comments that gain quick likes in the first hour of video release.</li>
                <li><strong>State What Everyone is Thinking:</strong> The highest-liked comments usually highlight a small background detail or relatable moment that viewers noticed.</li>
                <li><strong>Ask an Open Curiosity Question:</strong> Encourages the creator to reply with a video response, driving thousands of profile views to your account.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const topicInput = document.getElementById('tcgTopic');
    const styleSelect = document.getElementById('tcgStyle');
    const emojiSelect = document.getElementById('tcgEmoji');
    const genBtn = document.getElementById('tcgGenBtn');
    const listContainer = document.getElementById('tcgList');

    function generateComments() {
        const topic = topicInput.value.trim() || 'this video';
        const style = styleSelect.value;
        const emojiMode = emojiSelect.value;

        let templates = [];

        if (style === 'Viral Humor & Relatable') {
            templates = [
                `My algorithm really knows me better than my therapist at this point 😭`,
                `The way I didn't blink for the entire duration of this video 💀`,
                `Bro really dropped the most cinematic ${topic} video and thought we wouldn't notice 😭🔥`,
                `Not me watching this while eating snacks in bed taking mental notes 🍿`,
                `Why did this give me motivation to fix my entire life in 45 seconds? 😭`,
                `The background music alone deserves an Oscar tbh 🎬`
            ];
        } else if (style === 'Supportive & Hype') {
            templates = [
                `This is the type of high-value content TikTok was made for! Huge respect 🔥🙌`,
                `The consistency and dedication on display here is unmatched! Keep crushing it 👑`,
                `Immediately hitting save on this. So much useful info packed into one video! ✨`,
                `You literally never miss with your uploads. Best creator on my FYP right now 📈`,
                `Deserves millions of views! Dropping a follow immediately 🚀`
            ];
        } else if (style === 'Witty & Sarcastic') {
            templates = [
                `Instructions unclear, ended up doing the exact opposite 💀`,
                `Tell me you're a master at ${topic} without telling me you're a master at ${topic} 😏`,
                `Bro made it look effortless like it's a casual Sunday morning 😭`,
                `I tried this once and let's just say we don't talk about that day 🙃`
            ];
        } else if (style === 'Debate & Question Trigger') {
            templates = [
                `Wait, do people actually prefer this method or the traditional one? Curious 🤔`,
                `Part 2 explaining the exact step-by-step breakdown when?? Need it ASAP! ✍️`,
                `Okay but what happens if someone is a complete beginner starting from scratch? 💭`,
                `Hot take: This is 10x more effective than what 90% of people are doing right now 🔥`
            ];
        } else { // POV & Situational
            templates = [
                `POV: You finally found the one creator who explains ${topic} without wasting 3 minutes 📌`,
                `POV: Me opening TikTok for a quick scroll and getting hit with this masterpiece ✨`,
                `POV: Your FYP delivering exactly what you needed to hear today 🕊️`
            ];
        }

        if (emojiMode === 'no') {
            templates = templates.map(t => t.replace(/[\u{1F300}-\u{1F9FF}\u{2600}-\u{26FF}\u{2700}-\u{27BF}]/gu, '').trim());
        }

        listContainer.innerHTML = templates.map((comment, idx) => `
            <div class="tcgItem">
                <div>
                    <div class="tcgText" id="commentText_${idx}">${comment}</div>
                    <div class="tcgCategoryTag">${style}</div>
                </div>
                <button class="tcgCopyBtn" onclick="copyComment(this, 'commentText_${idx}')">
                    <i class="fas fa-copy"></i> Copy
                </button>
            </div>
        `).join('');
    }

    window.copyComment = function(btn, textId) {
        const text = document.getElementById(textId).textContent;
        navigator.clipboard.writeText(text).then(() => {
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => btn.innerHTML = orig, 2000);
        });
    };

    genBtn.addEventListener('click', generateComments);
    styleSelect.addEventListener('change', generateComments);
    emojiSelect.addEventListener('change', generateComments);
    topicInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') generateComments();
    });

    generateComments();
});
</script>
@endpush
@endsection
