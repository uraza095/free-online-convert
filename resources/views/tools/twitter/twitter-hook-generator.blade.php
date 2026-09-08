@extends('layouts.app', ['title' => 'Twitter (X) Hook Generator - Scroll-Stopping First Lines', 'platforms' => $platforms])

@section('content')
<style>
    .thkWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .thkHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .thkBadge {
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
    .thkTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .thkSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .thkCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .thkGridInputs {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .thkGridInputs { grid-template-columns: 1fr; }
    }
    .thkGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .thkLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .thkInput, .thkSelect {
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
    .thkInput:focus, .thkSelect:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }
    .thkBtn {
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
    .thkBtn:hover {
        background: #0284c7;
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(2, 132, 199, 0.25);
    }

    /* Hook Cards */
    .thkResults {
        display: flex;
        flex-direction: column;
        gap: 16px;
        margin-top: 24px;
    }
    .thkHookCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px;
        transition: all 0.15s;
    }
    .thkHookCard:hover {
        border-color: #0284c7;
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.06);
    }
    .thkHookHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    .thkHookType {
        font-size: 12px;
        font-weight: 800;
        color: #0284c7;
        text-transform: uppercase;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .thkHookText {
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.45;
        white-space: pre-line;
        margin-bottom: 12px;
    }
    .thkHookFooter {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #e2e8f0;
        padding-top: 10px;
    }
    .thkHookScore {
        font-size: 12px;
        font-weight: 700;
        color: #16a34a;
    }
    .thkCopyBtn {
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
    .thkCopyBtn:hover {
        background: #0284c7;
        border-color: #0284c7;
        color: #fff;
    }

    .thkGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .thkGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .thkGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="thkWrap">
    <div class="thkHeader">
        <div class="thkBadge"><i class="fab fa-x-twitter"></i> Scroll-Stopping Hook Architect</div>
        <h1 class="thkTitle">Twitter Hook Generator</h1>
        <p class="thkSub">Generate psychological, high-CTR opening hooks for single tweets and threads to maximize impressions, dwell time, and retweets on X.</p>
    </div>

    <div class="thkCard">
        <div class="thkGridInputs">
            <div class="thkGroup">
                <label class="thkLabel">Topic or Core Discovery</label>
                <input type="text" id="thkTopic" class="thkInput" placeholder="e.g. Scaling a SaaS business to $10,000 MRR">
            </div>

            <div class="thkGroup">
                <label class="thkLabel">Target Persona</label>
                <input type="text" id="thkAudience" class="thkInput" placeholder="e.g. Founders, Marketers, Developers">
            </div>

            <div class="thkGroup">
                <label class="thkLabel">Hook Intensity</label>
                <select id="thkIntensity" class="thkSelect">
                    <option value="high" selected>High Curiosity & Viral</option>
                    <option value="proof">High Credibility & Data</option>
                    <option value="contrarian">Contrarian & Provocative</option>
                </select>
            </div>
        </div>

        <button type="button" class="thkBtn" id="thkSubmitBtn">
            <i class="fas fa-bolt"></i> Generate Viral Opening Hooks
        </button>

        <div class="thkResults" id="thkResultsContainer">
            <!-- Populated via JS -->
        </div>

        <div class="thkGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> Why the First Line on X Decides 90% of Performance</h4>
            <ul class="thkGuideList">
                <li><strong>The "Show More" Truncation Trigger:</strong> If your opening 2 lines create an irresistible curiosity gap, readers click to expand or pause scrolling. This dwell time immediately signals to the algorithm that your content is high quality.</li>
                <li><strong>Specific Numbers Beat Vague Statements:</strong> "How I gained 12,410 followers in 47 days" outperforms "How I grew my Twitter fast" by over 300%.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const topicInput = document.getElementById('thkTopic');
    const audienceInput = document.getElementById('thkAudience');
    const btn = document.getElementById('thkSubmitBtn');
    const container = document.getElementById('thkResultsContainer');

    const hookArchetypes = [
        {
            type: "🔥 The Contrarian Truth Reversal",
            icon: "fa-bolt",
            score: "99/100 Dwell Velocity",
            getHook: (t, a) => `Most ${a} are approaching "${t}" completely wrong.\n\nThey spend 80% of their energy on things that don't move the needle.\n\nHere is the counter-intuitive playbook that actually works:`
        },
        {
            type: "📈 The 0-to-1 Transformation / Case Study",
            icon: "fa-arrow-trend-up",
            score: "97/100 Dwell Velocity",
            getHook: (t, a) => `I spent the last 2 years testing every known strategy for "${t}".\n\n95% of them were a total waste of time.\n\nHere are the 4 breakthroughs that changed everything (bookmark this 🧵):`
        },
        {
            type: "🎁 The \"Steal My Framework\" Asset",
            icon: "fa-folder-open",
            score: "98/100 Dwell Velocity",
            getHook: (t, a) => `I turned my complete playbook for "${t}" into a step-by-step masterclass.\n\nNo courses. No paid gates. 100% free.\n\nHere is everything you need to know in 5 minutes:`
        },
        {
            type: "⚠️ The Costly Mistake / Warning",
            icon: "fa-triangle-exclamation",
            score: "94/100 Dwell Velocity",
            getHook: (t, a) => `If you want to master "${t}" in 2026, stop making these 5 fatal mistakes.\n\nNumber 3 is costing you months of progress:`
        },
        {
            type: "⚡ The Relatable Harsh Reality",
            icon: "fa-bullseye",
            score: "92/100 Dwell Velocity",
            getHook: (t, a) => `The biggest lie you've been told about "${t}":\n\nYou don't need more tactics. You need better execution on the fundamentals.\n\nA breakdown 🧵👇`
        }
    ];

    function renderHooks() {
        const t = topicInput.value.trim() || 'building in public';
        const a = audienceInput.value.trim() || 'founders';

        container.innerHTML = hookArchetypes.map(item => {
            const hookText = item.getHook(t, a);

            return `
                <div class="thkHookCard">
                    <div class="thkHookHeader">
                        <div class="thkHookType"><i class="fas ${item.icon}"></i> ${item.type}</div>
                        <button type="button" class="thkCopyBtn" onclick="copyHookText(this, \`${encodeURIComponent(hookText)}\`)">
                            <i class="far fa-copy"></i> Copy Hook
                        </button>
                    </div>
                    <div class="thkHookText">${hookText}</div>
                    <div class="thkHookFooter">
                        <span class="thkHookScore"><i class="fas fa-gauge-high"></i> ${item.score}</span>
                        <span style="font-size: 11.5px; color: #64748b;">Optimized for high CTR & bookmarking</span>
                    </div>
                </div>
            `;
        }).join('');
    }

    window.copyHookText = function(btn, encodedStr) {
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

    btn.addEventListener('click', renderHooks);
    renderHooks();
});
</script>
@endpush
@endsection
