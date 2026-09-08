@extends('layouts.app', ['title' => 'YouTube Shorts Idea Generator - Viral 9:16 Short-Form Concepts', 'platforms' => $platforms])

@section('content')
<style>
    .ysigWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ysigHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ysigBadge {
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
    .ysigTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ysigSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ysigCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .ysigControls {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr auto;
        gap: 12px;
        align-items: flex-end;
        margin-bottom: 24px;
    }
    @media(max-width: 860px) {
        .ysigControls { grid-template-columns: 1fr 1fr; }
    }
    @media(max-width: 540px) {
        .ysigControls { grid-template-columns: 1fr; }
    }
    .ysigGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ysigLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .ysigInput, .ysigSelect {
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
    .ysigInput:focus, .ysigSelect:focus {
        border-color: #ff0000;
        box-shadow: 0 0 0 3px rgba(255,0,0,0.12);
    }
    .ysigGenerateBtn {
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
    .ysigGenerateBtn:hover {
        opacity: 0.95;
        transform: translateY(-1px);
    }

    /* Shorts Ideas Feed */
    .ysigIdeasList {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .ysigShortCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        transition: all 0.15s;
    }
    .ysigShortCard:hover {
        background: #ffffff;
        border-color: #ff0000;
        box-shadow: 0 6px 18px rgba(255,0,0,0.06);
        transform: translateY(-2px);
    }
    .ysigShortTop {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }
    .ysigStyleBadge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 11.5px;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 6px;
        text-transform: uppercase;
        background: rgba(255,0,0,0.1);
        color: #ff0000;
    }
    .ysigDurBadge {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .ysigShortTitle {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 10px;
    }
    .ysigScriptBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 14px;
        margin-bottom: 12px;
        display: flex;
        flex-direction: column;
        gap: 8px;
        font-size: 13.5px;
        line-height: 1.5;
    }
    .ysigHookLine {
        color: #b91c1c;
        font-weight: 700;
    }
    .ysigVisualLine {
        color: #475569;
    }
    .ysigLoopLine {
        color: #7c3aed;
        font-weight: 600;
        font-size: 12.5px;
    }
    .ysigActionRow {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .ysigGoalTag {
        font-size: 12px;
        color: #64748b;
        font-weight: 600;
    }
    .ysigCopyBtn {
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
        gap: 6px;
    }
    .ysigCopyBtn:hover {
        background: #f1f5f9;
        border-color: #94a3b8;
    }

    .ysigGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .ysigGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ysigGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ysigWrap">
    <div class="ysigHeader">
        <div class="ysigBadge"><i class="fab fa-youtube"></i> 9:16 Vertical Short-Form Video Blueprint</div>
        <h1 class="ysigTitle">YouTube Shorts Idea Generator</h1>
        <p class="ysigSub">Generate viral YouTube Shorts video concepts engineered with 2-second visual pattern interrupts, high-retention loop bridges, and proven short-form structures.</p>
    </div>

    <div class="ysigCard">
        <div class="ysigControls">
            <div class="ysgGroup">
                <label class="ysigLabel">Niche / Video Topic</label>
                <input type="text" id="ysigTopic" class="ysigInput" placeholder="e.g. AI Productivity, Web Development, Crypto, Fitness..." value="AI Tools & Automation">
            </div>

            <div class="ysgGroup">
                <label class="ysigLabel">Shorts Video Style</label>
                <select id="ysigStyle" class="ysigSelect">
                    <option value="all" selected>All Video Formats</option>
                    <option value="screen">Screen Recording Demo</option>
                    <option value="broll">7-Sec Aesthetic B-Roll Loop</option>
                    <option value="talking">Direct-to-Camera Talking Head</option>
                    <option value="transformation">Before vs After Transformation</option>
                </select>
            </div>

            <div class="ysgGroup">
                <label class="ysigLabel">Target Length</label>
                <select id="ysigLength" class="ysigSelect">
                    <option value="all" selected>Any Length</option>
                    <option value="short">7 - 15s (Max Loop %)</option>
                    <option value="medium">16 - 30s (Optimal Retention)</option>
                    <option value="long">45 - 60s (Mini-Masterclass)</option>
                </select>
            </div>

            <button type="button" id="ysigGenerateBtn" class="ysigGenerateBtn">
                <i class="fas fa-wand-magic-sparkles"></i> Generate Shorts
            </button>
        </div>

        <!-- Generated Shorts Ideas Feed -->
        <div id="ysigContainer" class="ysigIdeasList">
            <!-- Populated via JS -->
        </div>

        <div class="ysigGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #ff0000;"></i> Secrets to Getting into the YouTube Shorts Feed</h4>
            <ul class="ysigGuideList">
                <li><strong>The 80%+ Viewed Target:</strong> In YouTube Analytics, look at your "Viewed vs Swiped Away" metric. Shorts that achieve >80% viewed rate receive exponential algorithmic distribution.</li>
                <li><strong>Always Add Bold Subtitles:</strong> Over 60% of YouTube Shorts viewers watch with muted or low audio. Clear, colored dynamic subtitles ensure complete retention.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const topicInput = document.getElementById('ysigTopic');
    const styleSelect = document.getElementById('ysigStyle');
    const lengthSelect = document.getElementById('ysigLength');
    const generateBtn = document.getElementById('ysigGenerateBtn');
    const container = document.getElementById('ysigContainer');

    const shortsTemplates = [
        {
            style: 'screen',
            styleLabel: 'Rapid Screen Demo',
            duration: '15 - 20 sec',
            lengthCategory: 'short',
            titleTemplate: "This Free Tool Does {T} in 10 Seconds",
            hookText: "Opening 2s Hook: 'Stop doing {T} manually. Watch this AI tool do it in 10 seconds:'",
            visualDirection: "Shot: Split-screen showing face reaction in corner + fast screencast click-through with bright yellow cursor highlights.",
            loopClose: "Loop Mechanic: Ends with 'And that is why you should never struggle with...' which flows directly into the opening hook.",
            goal: "High Bookmark / Save & Share Rate"
        },
        {
            style: 'broll',
            styleLabel: '7-Second Loop Hack',
            duration: '7 - 10 sec',
            lengthCategory: 'short',
            titleTemplate: "3 Brutal Truths About {T}",
            hookText: "On-Screen Text: '3 harsh truths about {T} you need to hear:'",
            visualDirection: "Shot: High-aesthetic 7-second coffee pouring / keyboard typing B-roll with 3 bullet tips on screen.",
            loopClose: "Loop Mechanic: Text takes 12 seconds to read on a 7-second video, automatically yielding a 170% completion rate.",
            goal: "150%+ Completion Percentage"
        },
        {
            style: 'talking',
            styleLabel: 'Talking Head Pattern Interrupt',
            duration: '25 - 30 sec',
            lengthCategory: 'medium',
            titleTemplate: "Stop Making This Fatal Mistake in {T}",
            hookText: "Opening 2s Hook: 'If your {T} setup looks like this, you are losing hours every single day.'",
            visualDirection: "Shot: Direct selfie angle holding mini-mic, jump cut zoom at second 2.5 to reset attention.",
            loopClose: "Loop Mechanic: 'Follow for part 2, but always remember...' -> connects to hook.",
            goal: "Subscriber Conversion & Authority"
        },
        {
            style: 'transformation',
            styleLabel: 'Before vs After Reveal',
            duration: '12 - 15 sec',
            lengthCategory: 'short',
            titleTemplate: "{T}: How It Started vs How It's Going",
            hookText: "Opening 2s Hook: 'How {T} looked on Day 1 vs Day 30:'",
            visualDirection: "Shot: Beat-drop transition at second 3.0 snapping from messy beginner workspace to elite automated workstation.",
            loopClose: "Loop Mechanic: Fast upbeat trending soundtrack with seamless loop beat.",
            goal: "High Share Velocity & DM Sends"
        }
    ];

    function generateShorts() {
        const topic = topicInput.value.trim() || 'AI Tools';
        const style = styleSelect.value;
        const length = lengthSelect.value;

        const filtered = shortsTemplates.filter(item => {
            const matchStyle = (style === 'all' || item.style === style);
            const matchLength = (length === 'all' || item.lengthCategory === length);
            return matchStyle && matchLength;
        });

        const list = filtered.length > 0 ? filtered : shortsTemplates;

        container.innerHTML = list.map(item => {
            const title = item.titleTemplate.replace(/{T}/g, topic);
            const hook = item.hookText.replace(/{T}/g, topic);

            return `
                <div class="ysigShortCard">
                    <div class="ysigShortTop">
                        <span class="ysigStyleBadge">
                            <i class="fab fa-youtube"></i> ${item.styleLabel}
                        </span>
                        <span class="ysigDurBadge">
                            <i class="fas fa-stopwatch"></i> ${item.duration}
                        </span>
                    </div>

                    <div class="ysigShortTitle">${title}</div>

                    <div class="ysigScriptBox">
                        <div class="ysigHookLine">${hook}</div>
                        <div class="ysigVisualLine"><i class="fas fa-camera"></i> <strong>Shot Direction:</strong> ${item.visualDirection}</div>
                        <div class="ysigLoopLine"><i class="fas fa-repeat"></i> <strong>${item.loopClose}</strong></div>
                    </div>

                    <div class="ysigActionRow">
                        <span class="ysigGoalTag"><i class="fas fa-bullseye" style="color: #ff0000;"></i> ${item.goal}</span>
                        <button type="button" class="ysigCopyBtn" onclick="copyShortConcept(this, '${title.replace(/'/g, "\\'")}', '${hook.replace(/'/g, "\\'")}')">
                            <i class="fas fa-copy"></i> Copy Concept
                        </button>
                    </div>
                </div>
            `;
        }).join('');
    }

    window.copyShortConcept = function(btn, title, hook) {
        const text = `${title}\n\n${hook}`;
        navigator.clipboard.writeText(text).then(() => {
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => btn.innerHTML = orig, 2000);
        });
    };

    generateBtn.addEventListener('click', generateShorts);
    styleSelect.addEventListener('change', generateShorts);
    lengthSelect.addEventListener('change', generateShorts);
    topicInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') generateShorts();
    });

    generateShorts();
});
</script>
@endpush
@endsection
