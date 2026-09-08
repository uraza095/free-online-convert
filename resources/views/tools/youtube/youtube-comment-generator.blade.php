@extends('layouts.app', ['title' => 'YouTube Comment Generator - Pinned CTAs & Top Comments', 'platforms' => $platforms])

@section('content')
<style>
    .ycgWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ycgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ycgBadge {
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
    .ycgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ycgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ycgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .ycgControls {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr auto;
        gap: 12px;
        align-items: flex-end;
        margin-bottom: 24px;
    }
    @media(max-width: 860px) {
        .ycgControls { grid-template-columns: 1fr 1fr; }
    }
    @media(max-width: 540px) {
        .ycgControls { grid-template-columns: 1fr; }
    }
    .ycgGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ycgLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .ycgInput, .ycgSelect {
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
    .ycgInput:focus, .ycgSelect:focus {
        border-color: #ff0000;
        box-shadow: 0 0 0 3px rgba(255,0,0,0.12);
    }
    .ycgGenerateBtn {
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
    .ycgGenerateBtn:hover {
        opacity: 0.95;
        transform: translateY(-1px);
    }

    /* Comments Output Feed */
    .ycgCommentsFeed {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .ycgCommentCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 18px 20px;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        transition: all 0.15s;
        gap: 16px;
    }
    .ycgCommentCard:hover {
        background: #ffffff;
        border-color: #ff0000;
        box-shadow: 0 4px 14px rgba(255,0,0,0.06);
    }
    .ycgCommentLeft {
        display: flex;
        flex-direction: column;
        gap: 8px;
        flex: 1;
    }
    .ycgTypeBadge {
        font-size: 11px;
        font-weight: 800;
        padding: 3px 8px;
        border-radius: 5px;
        text-transform: uppercase;
        width: fit-content;
    }
    .badgePinned { background: rgba(255,0,0,0.1); color: #ff0000; }
    .badgeTime { background: rgba(37,99,235,0.1); color: #2563eb; }
    .badgeSupport { background: rgba(16,185,129,0.1); color: #059669; }
    .badgeMeme { background: rgba(147,51,234,0.1); color: #9333ea; }
    .badgeQuestion { background: rgba(234,88,12,0.1); color: #ea580c; }

    .ycgCommentText {
        font-size: 14px;
        color: #0f172a;
        line-height: 1.55;
        white-space: pre-line;
    }

    .ycgCopyBtn {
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
        gap: 5px;
        white-space: nowrap;
    }
    .ycgCopyBtn:hover {
        background: #f1f5f9;
        border-color: #94a3b8;
    }

    .ycgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .ycgGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ycgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ycgWrap">
    <div class="ycgHeader">
        <div class="ycgBadge"><i class="fab fa-youtube"></i> Pinned Comment & Engagement Generator</div>
        <h1 class="ycgTitle">YouTube Comment Generator</h1>
        <p class="ycgSub">Generate high-engagement YouTube comments including Creator Pinned CTAs, timestamp breakdowns, insightful discussion starters, and top-comment like magnets.</p>
    </div>

    <div class="ycgCard">
        <div class="ycgControls">
            <div class="ycgGroup">
                <label class="ycgLabel">Video Title / Subject</label>
                <input type="text" id="ycgTopic" class="ycgInput" placeholder="e.g. AI Coding Workflow, How to Grow on YouTube..." value="How to Master AI Coding in 2026">
            </div>

            <div class="ycgGroup">
                <label class="ycgLabel">Comment Purpose</label>
                <select id="ycgType" class="ycgSelect">
                    <option value="all" selected>All Comment Styles</option>
                    <option value="pinned">Creator Pinned Comment (Lead Magnet / CTA)</option>
                    <option value="timestamp">Timestamp Summary (Key Moments)</option>
                    <option value="question">Discussion / Debate Starter</option>
                    <option value="appreciation">Supportive & High Value Feedback</option>
                    <option value="meme">Funny & Relatable Top Comment</option>
                </select>
            </div>

            <div class="ycgGroup">
                <label class="ycgLabel">Role</label>
                <select id="ycgRole" class="ycgSelect">
                    <option value="creator" selected>Channel Creator</option>
                    <option value="viewer">Engaged Viewer</option>
                </select>
            </div>

            <button type="button" id="ycgGenerateBtn" class="ycgGenerateBtn">
                <i class="fas fa-wand-magic-sparkles"></i> Generate Comments
            </button>
        </div>

        <!-- Comments Output Feed -->
        <div id="ycgContainer" class="ycgCommentsFeed">
            <!-- Populated via JS -->
        </div>

        <div class="ycgGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #ff0000;"></i> The Power of the Creator Pinned Comment</h4>
            <ul class="ycgGuideList">
                <li><strong>The #1 Conversion Real Estate:</strong> Pinned comments achieve up to a <strong>400% higher click-through rate</strong> than links hidden deep in video descriptions. Always pin a comment with your primary lead magnet, resource link, or open-ended question.</li>
                <li><strong>Hearting & Replying in First 60 Minutes:</strong> Replying to every comment in the first hour notifies viewers on their phone, prompting them to return to the video and double watch sessions.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const topicInput = document.getElementById('ycgTopic');
    const typeSelect = document.getElementById('ycgType');
    const roleSelect = document.getElementById('ycgRole');
    const generateBtn = document.getElementById('ycgGenerateBtn');
    const container = document.getElementById('ycgContainer');

    const commentTemplates = [
        {
            type: 'pinned',
            typeLabel: '📌 Creator Pinned CTA',
            cls: 'badgePinned',
            template: "👇 Quick question for everyone:\nWhat is your biggest obstacle when it comes to {T}? Drop your thoughts below and I'll reply with personalized feedback to as many comments as I can today!\n\n🚀 Get the free starter files & resource checklist here:\n👉 https://yourwebsite.com/free-guide"
        },
        {
            type: 'timestamp',
            typeLabel: '⏱️ Timestamp Key Moments',
            cls: 'badgeTime',
            template: "For anyone short on time, here are the most important takeaways on {T}:\n01:30 - The #1 biggest mistake\n03:45 - The core framework breakdown\n07:15 - Real-world live demo\n\nThank you for this high-value tutorial! 🔥"
        },
        {
            type: 'question',
            typeLabel: '💬 Discussion Starter',
            cls: 'badgeQuestion',
            template: "At 04:20 you made a really interesting point about {T}. Do you think this approach still works for beginners who don't have a high budget yet? Would love to hear your thoughts on that!"
        },
        {
            type: 'appreciation',
            typeLabel: '⭐ High-Value Feedback',
            cls: 'badgeSupport',
            template: "Honestly one of the clearest and most actionable breakdowns of {T} on YouTube. Most creators drag this out into a 45-minute fluff video, but you delivered straight value. Subscribed! 👏"
        },
        {
            type: 'meme',
            typeLabel: '😂 Relatable Top Comment',
            cls: 'badgeMeme',
            template: "Other tutorials on {T}: 20 minutes of intro, sponsor, and life story.\nThis video: Straight value from second 1. \n\nProtect this creator at all costs! 👑"
        }
    ];

    function generateComments() {
        const topic = topicInput.value.trim() || 'AI Coding';
        const type = typeSelect.value;

        const filtered = commentTemplates.filter(item => {
            return (type === 'all' || item.type === type);
        });

        container.innerHTML = filtered.map(item => {
            const commentText = item.template.replace(/{T}/g, topic);

            return `
                <div class="ycgCommentCard">
                    <div class="ycgCommentLeft">
                        <span class="ycgTypeBadge ${item.cls}">${item.typeLabel}</span>
                        <div class="ycgCommentText">${commentText}</div>
                    </div>
                    <button type="button" class="ycgCopyBtn" onclick="copyComment(this, '${commentText.replace(/'/g, "\\'").replace(/\n/g, "\\n")}')">
                        <i class="fas fa-copy"></i> Copy
                    </button>
                </div>
            `;
        }).join('');
    }

    window.copyComment = function(btn, text) {
        navigator.clipboard.writeText(text).then(() => {
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => btn.innerHTML = orig, 2000);
        });
    };

    generateBtn.addEventListener('click', generateComments);
    typeSelect.addEventListener('change', generateComments);
    roleSelect.addEventListener('change', generateComments);
    topicInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') generateComments();
    });

    generateComments();
});
</script>
@endpush
@endsection
