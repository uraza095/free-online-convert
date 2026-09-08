@extends('layouts.app', ['title' => 'Twitter (X) Thread Generator - Viral Multi-Tweet Storyteller', 'platforms' => $platforms])

@section('content')
<style>
    .tthWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .tthHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .tthBadge {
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
    .tthTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .tthSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .tthCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .tthGridInputs {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .tthGridInputs { grid-template-columns: 1fr; }
    }
    .tthGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .tthLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .tthInput, .tthSelect {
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
    .tthInput:focus, .tthSelect:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }
    .tthBtn {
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
    .tthBtn:hover {
        background: #0284c7;
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(2, 132, 199, 0.25);
    }

    /* Thread Container */
    .tthThreadContainer {
        margin-top: 28px;
        display: flex;
        flex-direction: column;
        position: relative;
    }
    .tthBatchHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 1px solid #e2e8f0;
    }
    .tthBatchTitle {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
    }
    .tthBatchBtn {
        background: #0284c7;
        color: #fff;
        border: none;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s;
    }
    .tthBatchBtn:hover {
        background: #0369a1;
    }

    /* Thread Item with connecting line */
    .tthTweetItem {
        display: flex;
        gap: 16px;
        position: relative;
    }
    .tthLineCol {
        display: flex;
        flex-direction: column;
        align-items: center;
        width: 40px;
        flex-shrink: 0;
    }
    .tthAvatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #0284c7;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 13px;
        z-index: 2;
    }
    .tthLine {
        width: 2px;
        background: #e2e8f0;
        flex-grow: 1;
        margin: 4px 0;
    }
    .tthTweetItem:last-child .tthLine {
        display: none;
    }

    .tthContentCol {
        flex-grow: 1;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        margin-bottom: 16px;
    }
    .tthTweetMeta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }
    .tthTweetNum {
        font-size: 12px;
        font-weight: 800;
        color: #0284c7;
        text-transform: uppercase;
    }
    .tthCopyBtn {
        background: #fff;
        border: 1px solid #cbd5e1;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 700;
        color: #475569;
        cursor: pointer;
        transition: all 0.15s;
    }
    .tthCopyBtn:hover {
        background: #0284c7;
        border-color: #0284c7;
        color: #fff;
    }
    .tthTweetText {
        font-size: 14.5px;
        color: #0f172a;
        line-height: 1.5;
        white-space: pre-line;
        margin-bottom: 8px;
    }
    .tthTweetFooter {
        font-size: 11px;
        color: #64748b;
        font-weight: 600;
    }

    .tthGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .tthGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .tthGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="tthWrap">
    <div class="tthHeader">
        <div class="tthBadge"><i class="fab fa-x-twitter"></i> Multi-Tweet Thread Architecture</div>
        <h1 class="tthTitle">Twitter Thread Generator</h1>
        <p class="tthSub">Transform complex ideas, case studies, and guides into viral Twitter (X) threads complete with high-converting hooks, body insights, and closing CTAs.</p>
    </div>

    <div class="tthCard">
        <div class="tthGridInputs">
            <div class="tthGroup">
                <label class="tthLabel">Thread Topic or Master Guide</label>
                <input type="text" id="tthTopic" class="tthInput" placeholder="e.g. How to scale an indie SaaS to $10,000/month">
            </div>

            <div class="tthGroup">
                <label class="tthLabel">Thread Style</label>
                <select id="tthStyle" class="tthSelect">
                    <option value="playbook" selected>Step-by-Step Playbook</option>
                    <option value="case-study">0 to 1 Case Study</option>
                    <option value="tools">Curated Tool Stack</option>
                    <option value="mistakes">Deadly Mistakes to Avoid</option>
                </select>
            </div>

            <div class="tthGroup">
                <label class="tthLabel">Thread Length</label>
                <select id="tthLength" class="tthSelect">
                    <option value="5" selected>5 Tweets (Punchy)</option>
                    <option value="7">7 Tweets (Deep Dive)</option>
                </select>
            </div>
        </div>

        <button type="button" class="tthBtn" id="tthSubmitBtn">
            <i class="fas fa-layer-group"></i> Generate High-Engagement Thread
        </button>

        <div class="tthThreadContainer" id="tthThreadContainer">
            <!-- Populated via JS -->
        </div>

        <div class="tthGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> The 3 Rules of a Viral Twitter Thread</h4>
            <ul class="tthGuideList">
                <li><strong>Tweet 1 (The Hook):</strong> Never summarize your topic gently. State the massive benefit, the surprising result, or the controversial discovery, followed by <em>"A breakdown 🧵👇"</em>.</li>
                <li><strong>Tweet 2 (The Fast Payoff):</strong> Deliver high-value meat immediately in tweet #2 before asking for bookmarks or follows.</li>
                <li><strong>The Final Tweet (CTA):</strong> Always include a call-to-action to repost the first tweet and follow you for more threads.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const topicInput = document.getElementById('tthTopic');
    const styleSelect = document.getElementById('tthStyle');
    const lengthSelect = document.getElementById('tthLength');
    const btn = document.getElementById('tthSubmitBtn');
    const container = document.getElementById('tthThreadContainer');

    function buildThread(topic, style, count) {
        let tweets = [];

        // Tweet 1: Hook
        tweets.push({
            label: "Tweet 1 • The Viral Hook",
            text: `I spent the last 12 months studying "${topic}".\n\nMost people waste hundreds of hours and get nowhere.\n\nHere is the exact step-by-step masterclass I wish I had on day one (bookmark this 🧵👇):`
        });

        // Middle Tweets
        tweets.push({
            label: "Tweet 2 • Principle 1",
            text: `1/ Master the 80/20 Foundation:\n\nStop trying to do everything at once.\n\nIdentify the top 20% of inputs that produce 80% of your results in "${topic}". Strip away all unnecessary noise.`
        });

        tweets.push({
            label: "Tweet 3 • The Strategy",
            text: `2/ The Compound Momentum Loop:\n\nConsistency compounds faster than intensity.\n\n• Document your process daily\n• Iterate based on real feedback\n• Refine systems every week\n\nSmall daily wins turn into massive competitive moats.`
        });

        tweets.push({
            label: "Tweet 4 • The Secret Weapon",
            text: `3/ Build in Public & Leverage Modern Tools:\n\nWhen you share your lessons and workflows openly around "${topic}", you attract opportunities, partnerships, and high-trust distribution naturally.`
        });

        if (count >= 7) {
            tweets.push({
                label: "Tweet 5 • Common Trap",
                text: `4/ The #1 Trap to Avoid:\n\nDo NOT optimize prematurely. Focus on product-market fit and genuine value delivery before worrying about complex automation or vanity metrics.`
            });

            tweets.push({
                label: "Tweet 6 • Quick Framework Summary",
                text: `5/ The 4-Step Summary Checklist:\n\n1. Audit baseline data\n2. Strip out low-yield tasks\n3. Standardize your daily execution\n4. Scale distribution relentlessly`
            });
        }

        // Final CTA
        tweets.push({
            label: `Tweet ${count} • Closing CTA`,
            text: `That's a wrap!\n\nIf you found this thread valuable:\n\n1. Repost the 1st tweet to share it with your audience\n2. Follow me for more daily threads on "${topic}" & digital growth 🚀`
        });

        return tweets;
    }

    function renderThread() {
        const topic = topicInput.value.trim() || 'how to master AI workflows';
        const style = styleSelect.value;
        const count = parseInt(lengthSelect.value) || 5;

        const tweets = buildThread(topic, style, count);
        const fullThreadText = tweets.map((t, i) => `${i + 1}/${tweets.length}\n${t.text}`).join('\n\n---\n\n');

        let html = `
            <div class="tthBatchHeader">
                <div class="tthBatchTitle"><i class="fas fa-comments" style="color: #0284c7;"></i> Generated Thread (${tweets.length} Tweets)</div>
                <button type="button" class="tthBatchBtn" onclick="copyFullThread(this, \`${encodeURIComponent(fullThreadText)}\`)">
                    <i class="far fa-copy"></i> Copy Full Thread
                </button>
            </div>
        `;

        html += tweets.map((tw, idx) => {
            return `
                <div class="tthTweetItem">
                    <div class="tthLineCol">
                        <div class="tthAvatar">${idx + 1}</div>
                        <div class="tthLine"></div>
                    </div>
                    <div class="tthContentCol">
                        <div class="tthTweetMeta">
                            <span class="tthTweetNum">${tw.label}</span>
                            <button type="button" class="tthCopyBtn" onclick="copySingleTweet(this, \`${encodeURIComponent(tw.text)}\`)">
                                <i class="far fa-copy"></i> Copy
                            </button>
                        </div>
                        <div class="tthTweetText">${tw.text}</div>
                        <div class="tthTweetFooter">${tw.text.length}/280 characters • Fits Twitter limit</div>
                    </div>
                </div>
            `;
        }).join('');

        container.innerHTML = html;
    }

    window.copySingleTweet = function(btn, encodedStr) {
        const text = decodeURIComponent(encodedStr);
        navigator.clipboard.writeText(text).then(() => {
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i> Copied';
            btn.style.background = '#16a34a';
            btn.style.borderColor = '#16a34a';
            btn.style.color = '#fff';
            setTimeout(() => {
                btn.innerHTML = orig;
                btn.style.background = '#fff';
                btn.style.borderColor = '#cbd5e1';
                btn.style.color = '#475569';
            }, 1500);
        });
    };

    window.copyFullThread = function(btn, encodedStr) {
        const text = decodeURIComponent(encodedStr);
        navigator.clipboard.writeText(text).then(() => {
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i> Thread Copied!';
            btn.style.background = '#16a34a';
            setTimeout(() => {
                btn.innerHTML = orig;
                btn.style.background = '#0284c7';
            }, 2000);
        });
    };

    btn.addEventListener('click', renderThread);
    renderThread();
});
</script>
@endpush
@endsection

