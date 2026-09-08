@extends('layouts.app', ['title' => 'Twitter (X) Tweet Expander - Turn Short Thoughts into Viral Deep Dives', 'platforms' => $platforms])

@section('content')
<style>
    .tteWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .tteHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .tteBadge {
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
    .tteTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .tteSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .tteCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .tteGridInputs {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .tteGridInputs { grid-template-columns: 1fr; }
    }
    .tteGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .tteLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .tteTextarea, .tteSelect {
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
    .tteTextarea { min-height: 90px; resize: vertical; }
    .tteTextarea:focus, .tteSelect:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }
    .tteBtn {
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
    .tteBtn:hover {
        background: #0284c7;
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(2, 132, 199, 0.25);
    }

    /* Result Cards */
    .tteResults {
        display: flex;
        flex-direction: column;
        gap: 16px;
        margin-top: 24px;
    }
    .tteCardResult {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        transition: all 0.15s;
    }
    .tteCardResult:hover {
        border-color: #0284c7;
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.06);
    }
    .tteHeaderResult {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }
    .tteTypeResult {
        font-size: 12.5px;
        font-weight: 800;
        color: #0284c7;
        text-transform: uppercase;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .tteTextResult {
        font-size: 14.5px;
        color: #0f172a;
        line-height: 1.55;
        white-space: pre-line;
        margin-bottom: 14px;
        font-weight: 500;
    }
    .tteFooterResult {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #e2e8f0;
        padding-top: 10px;
    }
    .tteCharsResult {
        font-size: 12px;
        font-weight: 700;
        color: #0284c7;
    }
    .tteCopyBtn {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        color: #475569;
        cursor: pointer;
        transition: all 0.15s;
    }
    .tteCopyBtn:hover {
        background: #0284c7;
        border-color: #0284c7;
        color: #fff;
    }

    .tteGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .tteGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .tteGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="tteWrap">
    <div class="tteHeader">
        <div class="tteBadge"><i class="fab fa-x-twitter"></i> Long-Form & Thread Expander</div>
        <h1 class="tteTitle">Twitter Tweet Expander</h1>
        <p class="tteSub">Turn a single sentence or quick thought into an authoritative, long-form post or structured multi-tweet breakdown complete with frameworks, data points, and actionable takeaways.</p>
    </div>

    <div class="tteCard">
        <div class="tteGridInputs">
            <div class="tteGroup">
                <label class="tteLabel">Short Tweet or Single Thought</label>
                <textarea id="tteShort" class="tteTextarea" placeholder="Enter your 1-line concept...">Consistency in writing is more important than talent.</textarea>
            </div>

            <div class="tteGroup">
                <label class="tteLabel">Expansion Target</label>
                <select id="tteFormat" class="tteSelect">
                    <option value="long" selected>📖 Long-Form Post (X Premium)</option>
                    <option value="thread">🧵 4-Part Mini Thread</option>
                    <option value="playbook">🛠️ Actionable Playbook Breakdown</option>
                </select>
            </div>
        </div>

        <button type="button" class="tteBtn" id="tteSubmitBtn">
            <i class="fas fa-arrows-maximize"></i> Expand Into High-Value Deep Dive
        </button>

        <div class="tteResults" id="tteResultsContainer">
            <!-- Populated via JS -->
        </div>

        <div class="tteGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> Why Long-Form & Expanded Tweets Dominate on X</h4>
            <ul class="tteGuideList">
                <li><strong>The Algorithm Rewards Dwell Time:</strong> Long-form posts that keep users reading for 30+ seconds receive up to 5x higher distribution across the "For You" feed.</li>
                <li><strong>Higher Save & Bookmark Velocity:</strong> Comprehensive deep-dives get bookmarked at significantly higher rates, signaling enduring value to Twitter's ranking models.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const shortInput = document.getElementById('tteShort');
    const formatSelect = document.getElementById('tteFormat');
    const btn = document.getElementById('tteSubmitBtn');
    const container = document.getElementById('tteResultsContainer');

    const expansions = [
        {
            type: "📖 Authoritative Long-Form Post (X Premium)",
            icon: "fa-book-open",
            getExpanded: (s) => `"${s}"\n\nHere is why 99% of people fail to understand this concept:\n\nTalent gives you an early spark, but consistency builds the engine.\n\nWhen you show up every day, 3 irreversible things happen:\n\n1. Feedback Loops Accelerate: You get 365 data points a year while others get 12. You learn what resonates 30x faster.\n\n2. Skill Floor Rises: Your "bad days" become better than the average person's best days.\n\n3. The Moat Widens: Most competitors quit when motivation dips in month 3. Your routine carries you past the dip.\n\nStop relying on inspiration. Build the daily habit.`
        },
        {
            type: "🧵 Structured 4-Part Mini Thread",
            icon: "fa-comments",
            getExpanded: (s) => `1/4 "${s}"\n\nA quick breakdown on why daily execution always outperforms raw ability 🧵👇\n\n---\n\n2/4 The Talent Trap:\nTalent without discipline leads to sporadic bursts of brilliance followed by months of silence. Audiences don't follow sporadic brilliance—they follow reliable value.\n\n---\n\n3/4 The Compounding Advantage:\nSmall daily iterations compound exponentially. If you improve by just 1% every week, you are 67% better in a year. 5 years in, you are untouchable.\n\n---\n\n4/4 If you want to win in your niche:\n• Set a daily non-negotiable time block\n• Publish regardless of mood\n• Track outputs, not just outcomes`
        },
        {
            type: "🛠️ Actionable Step-by-Step Playbook",
            icon: "fa-screwdriver-wrench",
            getExpanded: (s) => `How to apply "${s}" in your daily workflow:\n\nPhase 1: Lower the Activation Energy\nNever stare at a blank page. Maintain a swipe file of 50+ proven frameworks.\n\nPhase 2: Establish the Minimum Viable Output\nCommit to 15 minutes of uninterrupted output before checking notifications.\n\nPhase 3: The 30-Day Retrospective\nReview your top 20% highest-performing assets and double down on what converted.\n\nSimple systems outlive complex intentions.`
        }
    ];

    function renderExpansions() {
        const raw = shortInput.value.trim() || 'Consistency in writing is more important than talent';

        container.innerHTML = expansions.map(item => {
            const expText = item.getExpanded(raw);

            return `
                <div class="tteCardResult">
                    <div class="tteHeaderResult">
                        <div class="tteTypeResult"><i class="fas ${item.icon}"></i> ${item.type}</div>
                        <button type="button" class="tteCopyBtn" onclick="copyExpandedText(this, \`${encodeURIComponent(expText)}\`)">
                            <i class="far fa-copy"></i> Copy Post
                        </button>
                    </div>
                    <div class="tteTextResult">${expText}</div>
                    <div class="tteFooterResult">
                        <span class="tteCharsResult"><i class="fas fa-chart-line"></i> Long-Form / High-Dwell Architecture</span>
                        <span style="font-size: 11.5px; color: #64748b;">Optimized for deep engagement & saves</span>
                    </div>
                </div>
            `;
        }).join('');
    }

    window.copyExpandedText = function(btn, encodedStr) {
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

    formatSelect.addEventListener('change', renderExpansions);
    btn.addEventListener('click', renderExpansions);
    renderExpansions();
});
</script>
@endpush
@endsection
