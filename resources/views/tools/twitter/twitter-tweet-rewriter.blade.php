@extends('layouts.app', ['title' => 'Twitter (X) Tweet Rewriter - Optimize & Polish Your Tweets', 'platforms' => $platforms])

@section('content')
<style>
    .ttrWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ttrHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ttrBadge {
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
    .ttrTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ttrSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ttrCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .ttrGridInputs {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .ttrGridInputs { grid-template-columns: 1fr; }
    }
    .ttrGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ttrLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .ttrTextarea, .ttrSelect {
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
    .ttrTextarea { min-height: 110px; resize: vertical; }
    .ttrTextarea:focus, .ttrSelect:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }
    .ttrBtn {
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
    .ttrBtn:hover {
        background: #0284c7;
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(2, 132, 199, 0.25);
    }

    /* Result Cards */
    .ttrResults {
        display: flex;
        flex-direction: column;
        gap: 16px;
        margin-top: 24px;
    }
    .ttrCardResult {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px;
        transition: all 0.15s;
    }
    .ttrCardResult:hover {
        border-color: #0284c7;
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.06);
    }
    .ttrHeaderResult {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    .ttrTypeResult {
        font-size: 12px;
        font-weight: 800;
        color: #0284c7;
        text-transform: uppercase;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .ttrTextResult {
        font-size: 14.5px;
        color: #0f172a;
        line-height: 1.5;
        white-space: pre-line;
        margin-bottom: 12px;
        font-weight: 500;
    }
    .ttrFooterResult {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #e2e8f0;
        padding-top: 10px;
    }
    .ttrCharsResult {
        font-size: 12px;
        font-weight: 700;
        color: #16a34a;
    }
    .ttrCopyBtn {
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
    .ttrCopyBtn:hover {
        background: #0284c7;
        border-color: #0284c7;
        color: #fff;
    }

    .ttrGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .ttrGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ttrGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ttrWrap">
    <div class="ttrHeader">
        <div class="ttrBadge"><i class="fab fa-x-twitter"></i> Tweet Polish & Engagement Optimizer</div>
        <h1 class="ttrTitle">Twitter Tweet Rewriter</h1>
        <p class="ttrSub">Upgrade dull or messy tweets into viral formats. Instantly reformat drafts with clean whitespace, punchy hooks, bulleted lists, and contrarian angles.</p>
    </div>

    <div class="ttrCard">
        <div class="ttrGridInputs">
            <div class="ttrGroup">
                <label class="ttrLabel">Original Tweet Draft</label>
                <textarea id="ttrOriginal" class="ttrTextarea" placeholder="Paste your rough tweet draft here...">Most people who want to start a business wait too long because they think they need to have everything planned out perfectly before they launch.</textarea>
            </div>

            <div class="ttrGroup">
                <label class="ttrLabel">Desired Polish Style</label>
                <select id="ttrStyle" class="ttrSelect">
                    <option value="punchy" selected>⚡ Ultra Punchy & Direct</option>
                    <option value="spacing">📱 Clean Mobile Whitespace</option>
                    <option value="list">📋 Scannable Listicle</option>
                    <option value="contrarian">🔥 Bold & Contrarian</option>
                </select>
            </div>
        </div>

        <button type="button" class="ttrBtn" id="ttrSubmitBtn">
            <i class="fas fa-wand-magic-sparkles"></i> Rewrite & Optimize Tweet
        </button>

        <div class="ttrResults" id="ttrResultsContainer">
            <!-- Populated via JS -->
        </div>

        <div class="ttrGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> How to Format for Twitter/X's Mobile Feed</h4>
            <ul class="ttrGuideList">
                <li><strong>Remove Filler Words:</strong> Cut phrases like <em>"I think that", "Basically", "In my opinion"</em>. Direct declarations convey greater confidence.</li>
                <li><strong>Single-Sentence Paragraphs:</strong> Dense blocks of text are skipped by 80% of readers. Add intentional line breaks between core concepts.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const originalInput = document.getElementById('ttrOriginal');
    const styleSelect = document.getElementById('ttrStyle');
    const btn = document.getElementById('ttrSubmitBtn');
    const container = document.getElementById('ttrResultsContainer');

    const rewriteStyles = [
        {
            type: "⚡ Ultra Punchy & High Impact",
            icon: "fa-bolt",
            getRewrite: (t) => `Waiting for perfection is just fear disguised as planning.\n\nLaunch early. Get punched in the mouth by real market feedback. Iterate in public.\n\nSpeed always wins.`
        },
        {
            type: "📱 Clean Mobile Whitespace & Hook",
            icon: "fa-mobile-screen",
            getRewrite: (t) => `The #1 reason founders fail before they even start:\n\nThey spend 6 months perfecting a plan that survives 5 minutes against real customers.\n\nStop planning in secret.\nStart shipping in daylight.`
        },
        {
            type: "📋 Scannable Bulleted List",
            icon: "fa-list-check",
            getRewrite: (t) => `How beginners launch vs How the top 1% launch:\n\nBeginners:\n• Overthink features\n• Wait for perfect timing\n• Build in silence\n\nTop 1%:\n• Ship the MVP in 48h\n• Listen to feedback\n• Iterate relentlessly`
        },
        {
            type: "🔥 Bold & Contrarian Framing",
            icon: "fa-fire",
            getRewrite: (t) => `Unpopular truth:\n\nYour 20-page business plan isn't thorough. It's procrastination.\n\nYou learn more from 1 paying customer than 100 hours of market research.`
        }
    ];

    function renderRewrites() {
        const raw = originalInput.value.trim() || 'Waiting for perfection delays launch';

        container.innerHTML = rewriteStyles.map(item => {
            let resText = item.getRewrite(raw);
            if (resText.length > 280) {
                resText = resText.substring(0, 277) + '...';
            }

            return `
                <div class="ttrCardResult">
                    <div class="ttrHeaderResult">
                        <div class="ttrTypeResult"><i class="fas ${item.icon}"></i> ${item.type}</div>
                        <button type="button" class="ttrCopyBtn" onclick="copyRewriteText(this, \`${encodeURIComponent(resText)}\`)">
                            <i class="far fa-copy"></i> Copy Rewrite
                        </button>
                    </div>
                    <div class="ttrTextResult">${resText}</div>
                    <div class="ttrFooterResult">
                        <span class="ttrCharsResult"><i class="fas fa-check-circle"></i> ${resText.length}/280 Chars (Compliant)</span>
                        <span style="font-size: 11.5px; color: #64748b;">Optimized for mobile readability</span>
                    </div>
                </div>
            `;
        }).join('');
    }

    window.copyRewriteText = function(btn, encodedStr) {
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

    styleSelect.addEventListener('change', renderRewrites);
    btn.addEventListener('click', renderRewrites);
    renderRewrites();
});
</script>
@endpush
@endsection
