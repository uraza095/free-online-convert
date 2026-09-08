@extends('layouts.app', ['title' => 'YouTube Title Generator - High CTR & Search Optimized Titles', 'platforms' => $platforms])

@section('content')
<style>
    .ytgWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ytgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ytgBadge {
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
    .ytgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ytgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ytgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .ytgControls {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr auto;
        gap: 12px;
        align-items: flex-end;
        margin-bottom: 24px;
    }
    @media(max-width: 860px) {
        .ytgControls { grid-template-columns: 1fr 1fr; }
    }
    @media(max-width: 540px) {
        .ytgControls { grid-template-columns: 1fr; }
    }
    .ytgGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ytgLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .ytgInput, .ytgSelect {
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
    .ytgInput:focus, .ytgSelect:focus {
        border-color: #ff0000;
        box-shadow: 0 0 0 3px rgba(255,0,0,0.12);
    }
    .ytgGenerateBtn {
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
    .ytgGenerateBtn:hover {
        opacity: 0.95;
        transform: translateY(-1px);
    }

    /* Titles Feed */
    .ytgTitlesFeed {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .ytgTitleItem {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.15s;
    }
    .ytgTitleItem:hover {
        background: #ffffff;
        border-color: #ff0000;
        box-shadow: 0 4px 14px rgba(255,0,0,0.06);
        transform: translateY(-1px);
    }
    .ytgTitleLeft {
        display: flex;
        flex-direction: column;
        gap: 6px;
        max-width: 75%;
    }
    .ytgMetaRow {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .ytgPillarBadge {
        font-size: 11px;
        font-weight: 800;
        padding: 3px 8px;
        border-radius: 5px;
        text-transform: uppercase;
    }
    .badgeCuriosity { background: rgba(147,51,234,0.1); color: #9333ea; }
    .badgeNegative { background: rgba(220,38,38,0.1); color: #dc2626; }
    .badgeBlueprint { background: rgba(37,99,235,0.1); color: #2563eb; }
    .badgeChallenge { background: rgba(234,88,12,0.1); color: #ea580c; }
    .badgeListicle { background: rgba(16,185,129,0.1); color: #059669; }

    .ytgCharBadge {
        font-size: 11.5px;
        font-weight: 700;
    }
    .charSafe { color: #16a34a; }
    .charCutoff { color: #ea580c; }

    .ytgTitleText {
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.4;
    }

    .ytgCopyBtn {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #334155;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .ytgCopyBtn:hover {
        background: #f1f5f9;
        border-color: #94a3b8;
    }

    .ytgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .ytgGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ytgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ytgWrap">
    <div class="ytgHeader">
        <div class="ytgBadge"><i class="fab fa-youtube"></i> High-CTR Video Headline Engine</div>
        <h1 class="ytgTitle">YouTube Title Generator</h1>
        <p class="ytgSub">Generate click-optimized YouTube titles across 5 proven viral psychology frameworks, with mobile truncation safe-zone checks (<60 characters) for maximum CTR.</p>
    </div>

    <div class="ytgCard">
        <div class="ytgControls">
            <div class="ytgGroup">
                <label class="ytgLabel">Video Subject / Topic</label>
                <input type="text" id="ytgTopic" class="ytgInput" placeholder="e.g. AI Coding, Investing, Dropshipping, Web Design..." value="AI Coding Agents">
            </div>

            <div class="ytgGroup">
                <label class="ytgLabel">Psychology Angle</label>
                <select id="ytgAngle" class="ytgSelect">
                    <option value="all" selected>All 5 Click Frameworks</option>
                    <option value="curiosity">Curiosity Gap & Shock</option>
                    <option value="negative">Negative / Mistakes to Avoid</option>
                    <option value="blueprint">Complete Playbook / Blueprint</option>
                    <option value="challenge">Extreme Challenge / Experiment</option>
                    <option value="listicle">Numbered Secrets & Listicles</option>
                </select>
            </div>

            <div class="ytgGroup">
                <label class="ytgLabel">Title Length Goal</label>
                <select id="ytgLengthGoal" class="ytgSelect">
                    <option value="safe" selected>Mobile Safe (< 60 chars)</option>
                    <option value="all">Any Length (up to 100)</option>
                </select>
            </div>

            <button type="button" id="ytgGenerateBtn" class="ytgGenerateBtn">
                <i class="fas fa-wand-magic-sparkles"></i> Generate Titles
            </button>
        </div>

        <!-- Generated Titles Feed -->
        <div id="ytgTitlesContainer" class="ytgTitlesFeed">
            <!-- Populated via JS -->
        </div>

        <div class="ytgGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #ff0000;"></i> The Golden Rules of YouTube Video Titles</h4>
            <ul class="ytgGuideList">
                <li><strong>The 60-Character Mobile Cutoff:</strong> Over 70% of YouTube views occur on mobile devices. Titles exceeding 60 characters get truncated with <em>"..."</em> in browse feeds and suggested video trays.</li>
                <li><strong>Synergy with Thumbnails:</strong> Never repeat your thumbnail text word-for-word in your title. Use the thumbnail to spark curiosity and the title to provide the context.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const topicInput = document.getElementById('ytgTopic');
    const angleSelect = document.getElementById('ytgAngle');
    const lengthSelect = document.getElementById('ytgLengthGoal');
    const generateBtn = document.getElementById('ytgGenerateBtn');
    const container = document.getElementById('ytgTitlesContainer');

    const titleTemplates = [
        {
            angle: 'negative',
            badge: 'Avoid Mistakes',
            badgeClass: 'badgeNegative',
            template: "Stop Doing {T} (Watch Before It's Too Late)"
        },
        {
            angle: 'curiosity',
            badge: 'Curiosity Gap',
            badgeClass: 'badgeCuriosity',
            template: "I Tested {T} for 30 Days. The Truth."
        },
        {
            angle: 'blueprint',
            badge: 'Mastery Blueprint',
            badgeClass: 'badgeBlueprint',
            template: "{T}: The Complete 2026 Beginner Guide"
        },
        {
            angle: 'challenge',
            badge: 'Extreme Experiment',
            badgeClass: 'badgeChallenge',
            template: "Can You Master {T} in Only 24 Hours?"
        },
        {
            angle: 'listicle',
            badge: 'Numbered Secrets',
            badgeClass: 'badgeListicle',
            template: "7 Hidden {T} Features You Aren't Using"
        },
        {
            angle: 'negative',
            badge: 'Brutal Warning',
            badgeClass: 'badgeNegative',
            template: "Why 99% Fail at {T} (And How to Win)"
        },
        {
            angle: 'blueprint',
            badge: 'Step by Step',
            badgeClass: 'badgeBlueprint',
            template: "How I Mastered {T} (Full Roadmap)"
        },
        {
            angle: 'curiosity',
            badge: 'Shocking Discovery',
            badgeClass: 'badgeCuriosity',
            template: "The Dangerous Lie About {T} Nobody Tells You"
        }
    ];

    function generateTitles() {
        const topic = topicInput.value.trim() || 'AI Tools';
        const angle = angleSelect.value;
        const lengthGoal = lengthSelect.value;

        const filtered = titleTemplates.filter(t => {
            return (angle === 'all' || t.angle === angle);
        });

        container.innerHTML = filtered.map(item => {
            const rawTitle = item.template.replace(/{T}/g, topic);
            const charLen = rawTitle.length;
            const isSafe = charLen <= 60;

            if (lengthGoal === 'safe' && !isSafe && filtered.length > 3) {
                // If user only wants safe and we have enough
                // continue
            }

            const charClass = isSafe ? 'charSafe' : 'charCutoff';
            const charText = isSafe ? `${charLen} chars (Mobile Safe)` : `${charLen} chars (May Truncate)`;

            return `
                <div class="ytgTitleItem">
                    <div class="ytgTitleLeft">
                        <div class="ytgMetaRow">
                            <span class="ytgPillarBadge ${item.badgeClass}">${item.badge}</span>
                            <span class="ytgCharBadge ${charClass}"><i class="fas fa-mobile-screen"></i> ${charText}</span>
                        </div>
                        <div class="ytgTitleText">${rawTitle}</div>
                    </div>
                    <button type="button" class="ytgCopyBtn" onclick="copyTitle(this, '${rawTitle.replace(/'/g, "\\'")}')">
                        <i class="fas fa-copy"></i> Copy
                    </button>
                </div>
            `;
        }).join('');
    }

    window.copyTitle = function(btn, text) {
        navigator.clipboard.writeText(text).then(() => {
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => btn.innerHTML = orig, 2000);
        });
    };

    generateBtn.addEventListener('click', generateTitles);
    angleSelect.addEventListener('change', generateTitles);
    lengthSelect.addEventListener('change', generateTitles);
    topicInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') generateTitles();
    });

    generateTitles();
});
</script>
@endpush
@endsection
