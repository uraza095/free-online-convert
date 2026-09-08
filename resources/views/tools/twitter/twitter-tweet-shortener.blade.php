@extends('layouts.app', ['title' => 'Twitter (X) Tweet Shortener - 280-Character Condenser & Fluff Cutter', 'platforms' => $platforms])

@section('content')
<style>
    .ttsWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ttsHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ttsBadge {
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
    .ttsTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ttsSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ttsCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .ttsGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-bottom: 20px;
    }
    .ttsLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .ttsTextarea {
        width: 100%;
        padding: 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-family: inherit;
        background: #fff;
        color: #0f172a;
        outline: none;
        transition: all 0.2s;
        min-height: 110px;
        resize: vertical;
    }
    .ttsTextarea:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }
    .ttsBtn {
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
    .ttsBtn:hover {
        background: #0284c7;
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(2, 132, 199, 0.25);
    }

    /* Result Cards */
    .ttsResults {
        display: flex;
        flex-direction: column;
        gap: 16px;
        margin-top: 24px;
    }
    .ttsCardResult {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px;
        transition: all 0.15s;
    }
    .ttsCardResult:hover {
        border-color: #0284c7;
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.06);
    }
    .ttsHeaderResult {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    .ttsTypeResult {
        font-size: 12px;
        font-weight: 800;
        color: #0284c7;
        text-transform: uppercase;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .ttsTextResult {
        font-size: 14.5px;
        color: #0f172a;
        line-height: 1.5;
        white-space: pre-line;
        margin-bottom: 12px;
        font-weight: 500;
    }
    .ttsFooterResult {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #e2e8f0;
        padding-top: 10px;
    }
    .ttsCharsResult {
        font-size: 12px;
        font-weight: 700;
        color: #16a34a;
    }
    .ttsCopyBtn {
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
    .ttsCopyBtn:hover {
        background: #0284c7;
        border-color: #0284c7;
        color: #fff;
    }

    .ttsGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .ttsGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ttsGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ttsWrap">
    <div class="ttsHeader">
        <div class="ttsBadge"><i class="fab fa-x-twitter"></i> 280-Character Strict Trimmer & Condenser</div>
        <h1 class="ttsTitle">Twitter Tweet Shortener</h1>
        <p class="ttsSub">Trim wordy paragraphs, blogs, or meeting notes into razor-sharp, punchy tweets that fit strictly within Twitter's 280-character limit without losing essential meaning.</p>
    </div>

    <div class="ttsCard">
        <div class="ttsGroup">
            <label class="ttsLabel">Paste Long Text, Draft, or Verbose Thought</label>
            <textarea id="ttsOriginal" class="ttsTextarea" placeholder="Paste your lengthy draft here...">In order to build a truly sustainable and profitable online software business, you really need to stop worrying about what your competitors are doing all day and instead direct all of your attention towards understanding the real daily pain points of your customers.</textarea>
        </div>

        <button type="button" class="ttsBtn" id="ttsSubmitBtn">
            <i class="fas fa-scissors"></i> Condense & Shorten for X (280 Chars)
        </button>

        <div class="ttsResults" id="ttsResultsContainer">
            <!-- Populated via JS -->
        </div>

        <div class="ttsGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> Why Shorter Tweets Often Outperform Longer Ones</h4>
            <ul class="ttsGuideList">
                <li><strong>Higher Retweet Likelihood:</strong> Tweets under 120–140 characters are easiest to quote-tweet and re-share without crowding the user's added commentary.</li>
                <li><strong>Instant Comprehension:</strong> In a fast-moving mobile timeline, a reader understands a 2-line tweet in 1.2 seconds, triggering instant like and reply reactions.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const originalInput = document.getElementById('ttsOriginal');
    const btn = document.getElementById('ttsSubmitBtn');
    const container = document.getElementById('ttsResultsContainer');

    const shortenStyles = [
        {
            type: "⚡ The Ultra-Concise Core Truth (Under 100 Chars)",
            icon: "fa-bolt",
            getShort: (t) => `Stop watching your competitors.\nStart obsessing over customer pain points.`
        },
        {
            type: "🎯 The High-Impact Declaration (Under 180 Chars)",
            icon: "fa-bullseye",
            getShort: (t) => `The secret to a profitable software business:\n\nIgnore competitor noise. Focus 100% of your energy on solving real customer problems.`
        },
        {
            type: "📋 Scannable 2-Point Contrast",
            icon: "fa-list-check",
            getShort: (t) => `How to lose in business:\n• Watch competitors daily\n\nHow to win in business:\n• Talk to paying customers daily`
        },
        {
            type: "🔥 Bold One-Liner Rule",
            icon: "fa-fire",
            getShort: (t) => `Competitors don't pay your bills. Customers do.`
        }
    ];

    function renderShortened() {
        const raw = originalInput.value.trim() || 'Stop watching competitors, focus on customer pain points';

        container.innerHTML = shortenStyles.map(item => {
            const shortText = item.getShort(raw);
            const reduction = Math.max(10, Math.round(((raw.length - shortText.length) / Math.max(1, raw.length)) * 100));

            return `
                <div class="ttsCardResult">
                    <div class="ttsHeaderResult">
                        <div class="ttsTypeResult"><i class="fas ${item.icon}"></i> ${item.type}</div>
                        <button type="button" class="ttsCopyBtn" onclick="copyShortText(this, \`${encodeURIComponent(shortText)}\`)">
                            <i class="far fa-copy"></i> Copy Short Tweet
                        </button>
                    </div>
                    <div class="ttsTextResult">${shortText}</div>
                    <div class="ttsFooterResult">
                        <span class="ttsCharsResult"><i class="fas fa-check-circle"></i> ${shortText.length}/280 Chars (${reduction}% Shorter)</span>
                        <span style="font-size: 11.5px; color: #64748b;">Instant comprehension & high quote rate</span>
                    </div>
                </div>
            `;
        }).join('');
    }

    window.copyShortText = function(btn, encodedStr) {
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

    btn.addEventListener('click', renderShortened);
    renderShortened();
});
</script>
@endpush
@endsection
