@extends('layouts.app', ['title' => 'Instagram Reel Idea Generator - Viral Short-Form Video Concepts', 'platforms' => $platforms])

@section('content')
<style>
    .irigWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .irigHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .irigBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(225,48,108,0.12) 0%, rgba(131,58,180,0.12) 100%);
        color: #e1306c;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .irigTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .irigSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .irigCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .irigControls {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr auto;
        gap: 12px;
        align-items: flex-end;
        margin-bottom: 24px;
    }
    @media(max-width: 860px) {
        .irigControls { grid-template-columns: 1fr 1fr; }
    }
    @media(max-width: 540px) {
        .irigControls { grid-template-columns: 1fr; }
    }
    .irigGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .irigLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .irigInput, .irigSelect {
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
    .irigInput:focus, .irigSelect:focus {
        border-color: #e1306c;
        box-shadow: 0 0 0 3px rgba(225,48,108,0.15);
    }
    .irigGenerateBtn {
        background: linear-gradient(135deg, #e1306c 0%, #833ab4 100%);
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
    .irigGenerateBtn:hover {
        opacity: 0.95;
        transform: translateY(-1px);
    }

    /* Reels Cards Feed */
    .irigIdeasList {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .irigReelCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        transition: all 0.15s;
    }
    .irigReelCard:hover {
        background: #ffffff;
        border-color: #e1306c;
        box-shadow: 0 6px 18px rgba(225,48,108,0.08);
        transform: translateY(-2px);
    }
    .irigReelTop {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }
    .irigStyleBadge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 11.5px;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 6px;
        text-transform: uppercase;
        background: rgba(225,48,108,0.1);
        color: #e1306c;
    }
    .irigDurBadge {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .irigReelTitle {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 10px;
    }
    .irigScriptBox {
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
    .irigHookLine {
        color: #e11d48;
        font-weight: 700;
    }
    .irigVisualLine {
        color: #475569;
    }
    .irigAudioLine {
        color: #7c3aed;
        font-weight: 600;
        font-size: 12.5px;
    }
    .irigActionRow {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .irigGoalTag {
        font-size: 12px;
        color: #64748b;
        font-weight: 600;
    }
    .irigCopyBtn {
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
    .irigCopyBtn:hover {
        background: #f1f5f9;
        border-color: #94a3b8;
    }

    .irigGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .irigGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .irigGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="irigWrap">
    <div class="irigHeader">
        <div class="irigBadge"><i class="fas fa-video"></i> 9:16 Short-Form Video Blueprint Generator</div>
        <h1 class="irigTitle">Instagram Reel Idea Generator</h1>
        <p class="irigSub">Generate high-retention Instagram Reel video blueprints with 3-second opening visual hooks, camera shot directions, and recommended trending audio styles.</p>
    </div>

    <div class="irigCard">
        <div class="irigControls">
            <div class="irigGroup">
                <label class="irigLabel">Niche / Video Topic</label>
                <input type="text" id="irigTopic" class="irigInput" placeholder="e.g. AI Tools, Productivity, Gym, Cooking..." value="AI & Productivity Tools">
            </div>

            <div class="irigGroup">
                <label class="irigLabel">Reel Video Style</label>
                <select id="irigStyle" class="irigSelect">
                    <option value="all" selected>All Video Styles</option>
                    <option value="broll">B-Roll + Text on Screen (Faceless)</option>
                    <option value="talking">Direct-to-Camera Talking Head</option>
                    <option value="screen">Screen Recording Demo</option>
                    <option value="beforeafter">Before vs After Transformation</option>
                </select>
            </div>

            <div class="irigGroup">
                <label class="irigLabel">Target Video Length</label>
                <select id="irigLength" class="irigSelect">
                    <option value="all" selected>Any Length</option>
                    <option value="short">7 - 12s (High Loop Rate)</option>
                    <option value="medium">15 - 30s (Actionable Tutorial)</option>
                    <option value="long">45 - 60s (Deep-Dive Story)</option>
                </select>
            </div>

            <button type="button" id="irigGenerateBtn" class="irigGenerateBtn">
                <i class="fas fa-wand-magic-sparkles"></i> Generate Reels
            </button>
        </div>

        <!-- Reel Ideas Output Feed -->
        <div id="irigContainer" class="irigIdeasList">
            <!-- Populated via JS -->
        </div>

        <div class="irigGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #e1306c;"></i> The Secret to 100%+ Reel Watch Retention</h4>
            <ul class="irigGuideList">
                <li><strong>7-Second Loop Hack (Faceless B-Roll):</strong> Use high-aesthetic 7-second background video with a 2-paragraph valuable tip in the text overlay. Viewers take 10+ seconds to read the text, creating a 140%+ completion rate that triggers viral distribution.</li>
                <li><strong>Visual Pattern Interrupts:</strong> Change camera angles or text placement every 2.5–3.0 seconds to prevent viewer swipe-aways.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const topicInput = document.getElementById('irigTopic');
    const styleSelect = document.getElementById('irigStyle');
    const lengthSelect = document.getElementById('irigLength');
    const generateBtn = document.getElementById('irigGenerateBtn');
    const container = document.getElementById('irigContainer');

    const reelTemplates = [
        {
            style: 'broll',
            styleLabel: 'Faceless B-Roll + Overlay',
            duration: '7 - 10 sec',
            lengthCategory: 'short',
            titleTemplate: "The 7-Second Loop: 3 Uncomfortable Truths About {T}",
            hookText: "Visual Hook: '3 brutal truths about {T} that nobody wants to admit:'",
            visualDirection: "Camera: High-aesthetic aesthetic workspace B-roll (typing on laptop / pouring coffee) with fast, high-contrast serif subtitles.",
            audioStyle: "Audio: Low-fi Chill Beat or ambient trending instrumental with subtle beat drop.",
            goal: "High Loop Completion (> 130% retention)"
        },
        {
            style: 'talking',
            styleLabel: 'Talking Head Pattern Interrupt',
            duration: '20 - 30 sec',
            lengthCategory: 'medium',
            titleTemplate: "If You Are Still Doing {T} Like This, Stop Immediately",
            hookText: "Opening 3s Hook: 'Stop making this massive mistake in {T}. Here is what you should do instead:'",
            visualDirection: "Camera: Close-up selfie angle holding mic, quick zoom-in cut at second 2.4 to reset viewer attention.",
            audioStyle: "Audio: Original spoken audio + low volume upbeat background trending sound.",
            goal: "High Saves & Comments from authoritative advice"
        },
        {
            style: 'screen',
            styleLabel: 'Screen Recording Tutorial',
            duration: '15 - 25 sec',
            lengthCategory: 'medium',
            titleTemplate: "How to Automate {T} in 60 Seconds (Free Tool)",
            hookText: "Opening 3s Hook: 'Watch how fast I do {T} using this hidden AI workflow:'",
            visualDirection: "Camera: Split-screen showing face reaction in corner + crisp Mac/PC screen recording click-through.",
            audioStyle: "Audio: High-tempo modern phonk or tech upbeat soundtrack.",
            goal: "Massive Bookmark / Save Velocity"
        },
        {
            style: 'beforeafter',
            styleLabel: 'Before vs After Reveal',
            duration: '8 - 14 sec',
            lengthCategory: 'short',
            titleTemplate: "{T}: Month 1 vs Month 12",
            hookText: "Visual Hook: 'How {T} looked when I started vs How it looks now:'",
            visualDirection: "Camera: Fast beat transition snap cut at second 3.0 switching from cluttered beginner to elite polished setup.",
            audioStyle: "Audio: Trending TikTok/Reels transition audio with impactful beat drop.",
            goal: "High Shares to DM & Friends"
        },
        {
            style: 'talking',
            styleLabel: 'Deep Dive Breakdown',
            duration: '45 - 60 sec',
            lengthCategory: 'long',
            titleTemplate: "The Exact Roadmap to Master {T} From Scratch",
            hookText: "Opening 3s Hook: 'If I lost everything and had to start {T} again in 2026, here is my exact 4-phase playbook:'",
            visualDirection: "Camera: Sitting at desk, on-screen graphics pop up for Phase 1, Phase 2, Phase 3 with sound effects (pop/whoosh).",
            audioStyle: "Audio: Clean spoken voiceover with subtle motivational piano soundtrack.",
            goal: "Follower Conversion & Long Watch Time"
        }
    ];

    function generateReels() {
        const topic = topicInput.value.trim() || 'AI Productivity';
        const style = styleSelect.value;
        const length = lengthSelect.value;

        const filtered = reelTemplates.filter(r => {
            const matchStyle = (style === 'all' || r.style === style);
            const matchLength = (length === 'all' || r.lengthCategory === length);
            return matchStyle && matchLength;
        });

        const list = filtered.length > 0 ? filtered : reelTemplates;

        container.innerHTML = list.map((item, idx) => {
            const title = item.titleTemplate.replace(/{T}/g, topic);
            const hook = item.hookText.replace(/{T}/g, topic);
            const fullScript = `${title}\n\n${hook}\n${item.visualDirection}\n${item.audioStyle}`;

            return `
                <div class="irigReelCard">
                    <div class="irigReelTop">
                        <span class="irigStyleBadge">
                            <i class="fas fa-clapperboard"></i> ${item.styleLabel}
                        </span>
                        <span class="irigDurBadge">
                            <i class="fas fa-stopwatch"></i> ${item.duration}
                        </span>
                    </div>

                    <div class="irigReelTitle">${title}</div>

                    <div class="irigScriptBox">
                        <div class="irigHookLine">${hook}</div>
                        <div class="irigVisualLine"><i class="fas fa-camera"></i> <strong>Shot Direction:</strong> ${item.visualDirection}</div>
                        <div class="irigAudioLine"><i class="fas fa-music"></i> <strong>Audio Style:</strong> ${item.audioStyle}</div>
                    </div>

                    <div class="irigActionRow">
                        <span class="irigGoalTag"><i class="fas fa-bullseye" style="color: #e1306c;"></i> ${item.goal}</span>
                        <button type="button" class="irigCopyBtn" onclick="copyReel(this, '${title.replace(/'/g, "\\'")}', '${hook.replace(/'/g, "\\'")}')">
                            <i class="fas fa-copy"></i> Copy Script
                        </button>
                    </div>
                </div>
            `;
        }).join('');
    }

    window.copyReel = function(btn, title, hook) {
        const text = `${title}\n\n${hook}`;
        navigator.clipboard.writeText(text).then(() => {
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => btn.innerHTML = orig, 2000);
        });
    };

    generateBtn.addEventListener('click', generateReels);
    styleSelect.addEventListener('change', generateReels);
    lengthSelect.addEventListener('change', generateReels);
    topicInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') generateReels();
    });

    generateReels();
});
</script>
@endpush
@endsection
