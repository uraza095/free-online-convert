@extends('layouts.app', ['title' => 'Twitter (X) Tweet Generator - Viral Formats & High Engagement', 'platforms' => $platforms])

@section('content')
<style>
    .ttgWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ttgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ttgBadge {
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
    .ttgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ttgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ttgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .ttgGridInputs {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .ttgGridInputs { grid-template-columns: 1fr; }
    }
    .ttgGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ttgLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .ttgInput, .ttgSelect {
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
    .ttgInput:focus, .ttgSelect:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }
    .ttgBtn {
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
    .ttgBtn:hover {
        background: #0284c7;
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(2, 132, 199, 0.25);
    }

    /* Tweet Cards */
    .ttgResults {
        display: flex;
        flex-direction: column;
        gap: 18px;
        margin-top: 24px;
    }
    .ttgTweetCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        transition: all 0.2s;
    }
    .ttgTweetCard:hover {
        border-color: #0284c7;
        box-shadow: 0 6px 18px rgba(2, 132, 199, 0.08);
    }
    .ttgTweetHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }
    .ttgTweetAuthor {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .ttgAvatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 14px;
    }
    .ttgAuthorName {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
    }
    .ttgAuthorHandle {
        font-size: 12px;
        color: #64748b;
    }
    .ttgFormatBadge {
        font-size: 11.5px;
        font-weight: 800;
        color: #0284c7;
        background: rgba(2, 132, 199, 0.1);
        padding: 4px 10px;
        border-radius: 99px;
        text-transform: uppercase;
    }

    .ttgTweetBody {
        font-size: 15px;
        color: #0f172a;
        line-height: 1.5;
        white-space: pre-line;
        margin-bottom: 16px;
    }

    .ttgTweetFooter {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #f1f5f9;
        padding-top: 12px;
    }
    .ttgCharBadge {
        font-size: 12px;
        font-weight: 700;
        color: #16a34a;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .ttgCopyBtn {
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 12.5px;
        font-weight: 700;
        color: #475569;
        cursor: pointer;
        transition: all 0.15s;
    }
    .ttgCopyBtn:hover {
        background: #0284c7;
        border-color: #0284c7;
        color: #fff;
    }

    .ttgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .ttgGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ttgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ttgWrap">
    <div class="ttgHeader">
        <div class="ttgBadge"><i class="fab fa-x-twitter"></i> Viral X (Twitter) Algorithm Engine</div>
        <h1 class="ttgTitle">Twitter Tweet Generator</h1>
        <p class="ttgSub">Create viral, high-engagement tweets across 5 battle-tested Twitter frameworks: Contrarian Takes, Playbooks, Story-Lessons, Listicles, and Punchy One-Liners.</p>
    </div>

    <div class="ttgCard">
        <div class="ttgGridInputs">
            <div class="ttgGroup">
                <label class="ttgLabel">Tweet Topic or Core Idea</label>
                <input type="text" id="ttgTopic" class="ttgInput" placeholder="e.g. Why most software startups fail in year one">
            </div>

            <div class="ttgGroup">
                <label class="ttgLabel">Target Audience / Niche</label>
                <input type="text" id="ttgAudience" class="ttgInput" placeholder="e.g. Founders, Devs, Marketers">
            </div>

            <div class="ttgGroup">
                <label class="ttgLabel">Writing Tone</label>
                <select id="ttgTone" class="ttgSelect">
                    <option value="direct" selected>Direct & Authoritative</option>
                    <option value="story">Reflective & Authentic</option>
                    <option value="bold">Contrarian & Provocative</option>
                    <option value="playful">Witty & Casual</option>
                </select>
            </div>
        </div>

        <button type="button" class="ttgBtn" id="ttgSubmitBtn">
            <i class="fas fa-feather-pointed"></i> Generate Viral Tweets
        </button>

        <div class="ttgResults" id="ttgResultsContainer">
            <!-- Populated via JS -->
        </div>

        <div class="ttgGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> The Mechanics of a Viral Tweet on X</h4>
            <ul class="ttgGuideList">
                <li><strong>Line 1 is 80% of the Battle:</strong> Your opening hook determines whether someone stops scrolling on their mobile feed. Use bold statements, surprising numbers, or counter-intuitive logic.</li>
                <li><strong>Whitespace Improves Dwell Time:</strong> Dwell time (how long a user pauses on your tweet) is a major ranking signal for the "For You" algorithm. Single-sentence paragraphs increase read-through rates.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const topicInput = document.getElementById('ttgTopic');
    const audienceInput = document.getElementById('ttgAudience');
    const btn = document.getElementById('ttgSubmitBtn');
    const container = document.getElementById('ttgResultsContainer');

    const formats = [
        {
            name: "The Contrarian Take",
            getTweet: (topic, aud) => `Most ${aud} are doing "${topic}" completely backwards.\n\nThey optimize for vanity metrics instead of real retention.\n\nHere's the counter-intuitive truth that changed how I build:`
        },
        {
            name: "The Step-by-Step Playbook",
            getTweet: (topic, aud) => `How to master "${topic}" without wasting 6 months:\n\n1. Audit your baseline\n2. Cut 80% of the low-impact noise\n3. Automate recurring workflows\n4. Double down on what converts\n\nSimple frameworks always win.`
        },
        {
            name: "The Story & Hard Lesson",
            getTweet: (topic, aud) => `I spent 3 years failing at "${topic}".\n\nThen I made 1 fundamental shift:\n\nI stopped guessing and started studying top 1% data.\n\nResults 10x'd in 90 days. Never rely on hope.`
        },
        {
            name: "The High-Value Listicle",
            getTweet: (topic, aud) => `5 harsh truths about "${topic}" every ${aud} needs to hear:\n\n• Speed beats perfection\n• Consistency compounds exponentially\n• Distribution matters more than product\n• Attention is the new currency\n• Iterate in public`
        },
        {
            name: "The Relatable One-Liner",
            getTweet: (topic, aud) => `The biggest growth hack for "${topic}" is simply showing up every single day when everyone else gets tired.`
        }
    ];

    function renderTweets() {
        const topic = topicInput.value.trim() || 'building in public';
        const aud = audienceInput.value.trim() || 'founders';

        container.innerHTML = formats.map(f => {
            let tweetText = f.getTweet(topic, aud);
            if (tweetText.length > 280) {
                tweetText = tweetText.substring(0, 277) + '...';
            }

            return `
                <div class="ttgTweetCard">
                    <div class="ttgTweetHeader">
                        <div class="ttgTweetAuthor">
                            <div class="ttgAvatar">X</div>
                            <div>
                                <div class="ttgAuthorName">Creator Profile</div>
                                <div class="ttgAuthorHandle">@creator • Now</div>
                            </div>
                        </div>
                        <span class="ttgFormatBadge">${f.name}</span>
                    </div>

                    <div class="ttgTweetBody">${tweetText}</div>

                    <div class="ttgTweetFooter">
                        <span class="ttgCharBadge"><i class="fas fa-check-circle"></i> ${tweetText.length}/280 Chars (Compliant)</span>
                        <button type="button" class="ttgCopyBtn" onclick="copyTweetText(this, \`${encodeURIComponent(tweetText)}\`)">
                            <i class="far fa-copy"></i> Copy Tweet
                        </button>
                    </div>
                </div>
            `;
        }).join('');
    }

    window.copyTweetText = function(btn, encodedStr) {
        const text = decodeURIComponent(encodedStr);
        navigator.clipboard.writeText(text).then(() => {
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            btn.style.background = '#16a34a';
            btn.style.borderColor = '#16a34a';
            btn.style.color = '#fff';
            setTimeout(() => {
                btn.innerHTML = orig;
                btn.style.background = '#f8fafc';
                btn.style.borderColor = '#cbd5e1';
                btn.style.color = '#475569';
            }, 2000);
        });
    };

    btn.addEventListener('click', renderTweets);
    renderTweets();
});
</script>
@endpush
@endsection
