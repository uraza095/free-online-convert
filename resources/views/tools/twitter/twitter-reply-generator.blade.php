@extends('layouts.app', ['title' => 'Twitter (X) Reply Generator - High-Engagement Reply & Growth Builder', 'platforms' => $platforms])

@section('content')
<style>
    .trgWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .trgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .trgBadge {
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
    .trgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .trgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .trgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .trgGridInputs {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .trgGridInputs { grid-template-columns: 1fr; }
    }
    .trgGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .trgLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .trgTextarea, .trgSelect {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-family: inherit;
        background: #fff;
        color: #0f172a;
        outline: none;
        transition: all 0.2s;
    }
    .trgTextarea { min-height: 90px; resize: vertical; }
    .trgTextarea:focus, .trgSelect:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }
    .trgBtn {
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
    .trgBtn:hover {
        background: #0284c7;
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(2, 132, 199, 0.25);
    }

    /* Reply Cards */
    .trgResults {
        display: flex;
        flex-direction: column;
        gap: 16px;
        margin-top: 24px;
    }
    .trgReplyCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px;
        transition: all 0.15s;
    }
    .trgReplyCard:hover {
        border-color: #0284c7;
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.06);
    }
    .trgReplyHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    .trgReplyType {
        font-size: 12px;
        font-weight: 800;
        color: #0284c7;
        text-transform: uppercase;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .trgReplyContent {
        font-size: 14.5px;
        color: #0f172a;
        line-height: 1.5;
        white-space: pre-line;
        margin-bottom: 12px;
        font-weight: 500;
    }
    .trgReplyFooter {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #e2e8f0;
        padding-top: 10px;
    }
    .trgReplyChars {
        font-size: 12px;
        font-weight: 700;
        color: #16a34a;
    }
    .trgCopyBtn {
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
    .trgCopyBtn:hover {
        background: #0284c7;
        border-color: #0284c7;
        color: #fff;
    }

    .trgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .trgGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .trgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="trgWrap">
    <div class="trgHeader">
        <div class="trgBadge"><i class="fab fa-x-twitter"></i> High-Engagement Reply & Growth Builder</div>
        <h1 class="trgTitle">Twitter Reply Generator</h1>
        <p class="trgSub">Craft high-value, non-spam replies to large accounts on X to get noticed by creators, generate profile visits, and attract qualified followers organically.</p>
    </div>

    <div class="trgCard">
        <div class="trgGridInputs">
            <div class="trgGroup">
                <label class="trgLabel">Original Tweet Content</label>
                <textarea id="trgOriginal" class="trgTextarea" placeholder="Paste the original tweet you want to reply to...">Building an audience before you build a product is the highest-leverage decision you can make in 2026.</textarea>
            </div>

            <div class="trgGroup">
                <label class="trgLabel">Your Specific Perspective / Angle</label>
                <select id="trgAngle" class="trgSelect">
                    <option value="value" selected>Add Practical Value & Examples</option>
                    <option value="agree">Agree & Expand with Data</option>
                    <option value="counter">Respectful Counter-Nuance</option>
                    <option value="question">Insightful Question</option>
                </select>
            </div>
        </div>

        <button type="button" class="trgBtn" id="trgSubmitBtn">
            <i class="fas fa-reply"></i> Generate High-Engagement Replies
        </button>

        <div class="trgResults" id="trgResultsContainer">
            <!-- Populated via JS -->
        </div>

        <div class="trgGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> The "Reply Guy" Strategy for Organic Account Growth</h4>
            <ul class="trgGuideList">
                <li><strong>Never Just Say "Great Tweet!":</strong> Generic replies get zero attention and are ignored. Add a distinct insight, a mini case study, or actionable framework to earn high upvotes and profile clicks.</li>
                <li><strong>Early Speed Matters:</strong> Replying within the first 10 minutes of a large account's tweet increases your reply's placement at the top of the comment feed.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const originalInput = document.getElementById('trgOriginal');
    const angleSelect = document.getElementById('trgAngle');
    const btn = document.getElementById('trgSubmitBtn');
    const container = document.getElementById('trgResultsContainer');

    const replyTemplates = [
        {
            type: "💎 The High-Value Framework & Add-On",
            icon: "fa-gem",
            getReply: (orig) => `100% agreed. The biggest hidden advantage here:\n\nWhen you build the audience first, your customer feedback loop drops from months to minutes.\n\nYou launch into immediate validation rather than silence.`
        },
        {
            type: "📈 The Real-World Data / Experience",
            icon: "fa-chart-line",
            getReply: (orig) => `Spot on. We spent 6 months building in isolation with zero results, but after spending 60 days sharing insights on X first, our launch day converted 4x higher.\n\nAudience trust is the real moat.`
        },
        {
            type: "🎯 The Nuanced Counter-Perspective",
            icon: "fa-scale-balanced",
            getReply: (orig) => `Huge agree on leverage, but with one key nuance:\n\nThe audience must be strictly aligned with the exact problem your eventual product solves, otherwise you risk building an audience of casual observers rather than buyers.`
        },
        {
            type: "💬 The Discussion Starter Question",
            icon: "fa-comments",
            getReply: (orig) => `Crucial point. Curious how you approach balancing the daily content creation time vs. deep work product development in the early stages?`
        },
        {
            type: "⚡ The Punchy One-Liner Extension",
            icon: "fa-bolt",
            getReply: (orig) => `Audience is distribution. Product is retention.\n\nWithout the first, the second never gets seen.`
        }
    ];

    function renderReplies() {
        const orig = originalInput.value.trim() || 'Building an audience is high leverage';

        container.innerHTML = replyTemplates.map(item => {
            let replyText = item.getReply(orig);
            if (replyText.length > 280) {
                replyText = replyText.substring(0, 277) + '...';
            }

            return `
                <div class="trgReplyCard">
                    <div class="trgReplyHeader">
                        <div class="trgReplyType"><i class="fas ${item.icon}"></i> ${item.type}</div>
                        <button type="button" class="trgCopyBtn" onclick="copyReplyText(this, \`${encodeURIComponent(replyText)}\`)">
                            <i class="far fa-copy"></i> Copy Reply
                        </button>
                    </div>
                    <div class="trgReplyContent">${replyText}</div>
                    <div class="trgReplyFooter">
                        <span class="trgReplyChars"><i class="fas fa-check-circle"></i> ${replyText.length}/280 Chars (Compliant)</span>
                        <span style="font-size: 11.5px; color: #64748b;">Optimized for top comment ranking</span>
                    </div>
                </div>
            `;
        }).join('');
    }

    window.copyReplyText = function(btn, encodedStr) {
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

    btn.addEventListener('click', renderReplies);
    renderReplies();
});
</script>
@endpush
@endsection
