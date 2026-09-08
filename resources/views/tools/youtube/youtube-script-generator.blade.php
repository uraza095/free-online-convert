@extends('layouts.app', ['title' => 'YouTube Script Generator - Long-Form Video Production Screenplay', 'platforms' => $platforms])

@section('content')
<style>
    .ysgWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ysgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ysgBadge {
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
    .ysgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ysgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ysgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .ysgControls {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr auto;
        gap: 12px;
        align-items: flex-end;
        margin-bottom: 24px;
    }
    @media(max-width: 860px) {
        .ysgControls { grid-template-columns: 1fr 1fr; }
    }
    @media(max-width: 540px) {
        .ysgControls { grid-template-columns: 1fr; }
    }
    .ysgGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ysgLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .ysgInput, .ysgSelect {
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
    .ysgInput:focus, .ysgSelect:focus {
        border-color: #ff0000;
        box-shadow: 0 0 0 3px rgba(255,0,0,0.12);
    }
    .ysgGenerateBtn {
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
    .ysgGenerateBtn:hover {
        opacity: 0.95;
        transform: translateY(-1px);
    }

    /* Screenplay Container */
    .ysgScriptBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 24px;
        margin-bottom: 20px;
    }
    .ysgScriptHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 14px;
        border-bottom: 1px solid #e2e8f0;
    }
    .ysgScriptTitle {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 4px;
    }
    .ysgMetaPills {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 12.5px;
        color: #64748b;
    }
    .ysgMetaPills strong {
        color: #0f172a;
    }

    /* 5 Video Sections */
    .ysgSectionsList {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .ysgSectionCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px 20px;
    }
    .ysgSectionHead {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    .ysgSecName {
        font-size: 13px;
        font-weight: 800;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .ysgTimeBadge {
        font-size: 11px;
        font-weight: 800;
        background: #e2e8f0;
        color: #475569;
        padding: 3px 8px;
        border-radius: 4px;
    }
    .ysgDialogue {
        font-size: 14px;
        color: #1e293b;
        line-height: 1.6;
        margin-bottom: 10px;
    }
    .ysgVisualNote {
        font-size: 12px;
        color: #64748b;
        background: #ffffff;
        border: 1px dashed #cbd5e1;
        border-radius: 6px;
        padding: 8px 12px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .ysgToolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 20px;
        padding-top: 14px;
        border-top: 1px solid #e2e8f0;
    }
    .ysgCopyBtn {
        background: linear-gradient(135deg, #ff0000 0%, #cc0000 100%);
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        padding: 10px 22px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s;
    }
    .ysgCopyBtn:hover {
        opacity: 0.95;
        transform: translateY(-1px);
    }

    .ysgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .ysgGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ysgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ysgWrap">
    <div class="ysgHeader">
        <div class="ysgBadge"><i class="fab fa-youtube"></i> Full Video Production Script Engine</div>
        <h1 class="ysgTitle">YouTube Script Generator</h1>
        <p class="ysgSub">Generate structured YouTube video screenplays with 5 production sections: Hook, Payoff Promise, Core Framework, Deep Walkthrough, and High-Retention Outro.</p>
    </div>

    <div class="ysgCard">
        <div class="ysgControls">
            <div class="ysgGroup">
                <label class="ysgLabel">Video Topic / Premise</label>
                <input type="text" id="ysgTopic" class="ysgInput" placeholder="e.g. How to get your first 1,000 subscribers..." value="How to Get Your First 1,000 YouTube Subscribers in 30 Days">
            </div>

            <div class="ysgGroup">
                <label class="ysgLabel">Video Format</label>
                <select id="ysgLength" class="ysgSelect">
                    <option value="long" selected>Long-Form Video (8 - 10 min)</option>
                    <option value="medium">Short Tutorial (3 - 5 min)</option>
                </select>
            </div>

            <div class="ysgGroup">
                <label class="ysgLabel">Channel Delivery Style</label>
                <select id="ysgStyle" class="ysgSelect">
                    <option value="authoritative" selected>Authoritative & Educational</option>
                    <option value="story">Documentary / Storytelling</option>
                    <option value="fast">High-Energy & Fast Paced</option>
                </select>
            </div>

            <button type="button" id="ysgGenerateBtn" class="ysgGenerateBtn">
                <i class="fas fa-wand-magic-sparkles"></i> Generate Script
            </button>
        </div>

        <!-- Script Output Container -->
        <div class="ysgScriptBox">
            <div class="ysgScriptHeader">
                <div>
                    <h3 id="ysgScriptTitle" class="ysgScriptTitle">YouTube Screenplay: First 1,000 Subscribers Strategy</h3>
                    <div style="font-size: 12px; color: #64748b;">Complete teleprompter dialogue & camera directions</div>
                </div>

                <div class="ysgMetaPills">
                    <span>Est. Watch Time: <strong id="ysgDuration">~8:30 min</strong></span>
                    <span>Total Words: <strong id="ysgWordCount">410 words</strong></span>
                </div>
            </div>

            <div class="ysgSectionsList" id="ysgSectionsContainer">
                <!-- 5 Production Sections Rendered by JS -->
            </div>

            <div class="ysgToolbar">
                <span style="font-size: 12px; color: #64748b;"><i class="fas fa-video"></i> Includes B-Roll shot suggestions and on-screen graphic cues</span>
                <button type="button" id="ysgCopyBtn" class="ysgCopyBtn">
                    <i class="fas fa-copy"></i> Copy Full Screenplay
                </button>
            </div>
        </div>

        <div class="ysgGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #ff0000;"></i> The YouTube Retention Graph Formula</h4>
            <ul class="ysgGuideList">
                <li><strong>The 30-Second Dip Prevention:</strong> Most YouTube viewers abandon videos within the first 30 seconds. Never waste this window on lengthy branded intros or asking for likes. Deliver the core premise immediately!</li>
                <li><strong>Open Loops & End-Screen Bridges:</strong> At minute 6–7, tease a related video that answers their next logical question and point directly to the end-screen video card to double your session watch time.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const topicInput = document.getElementById('ysgTopic');
    const lengthSelect = document.getElementById('ysgLength');
    const styleSelect = document.getElementById('ysgStyle');
    const generateBtn = document.getElementById('ysgGenerateBtn');

    const scriptTitle = document.getElementById('ysgScriptTitle');
    const scriptDuration = document.getElementById('ysgDuration');
    const scriptWordCount = document.getElementById('ysgWordCount');
    const sectionsContainer = document.getElementById('ysgSectionsContainer');
    const copyBtn = document.getElementById('ysgCopyBtn');

    function generateScript() {
        const topic = topicInput.value.trim() || 'YouTube Growth Strategy';
        const length = lengthSelect.value;
        const style = styleSelect.value;

        scriptTitle.textContent = `YouTube Screenplay: ${topic}`;

        const sections = [
            {
                name: "1. The 10-Second Visual Hook",
                timestamp: "0:00 - 0:15",
                dialogue: `Most creators fail at ${topic} because they are following advice from 5 years ago. In this video, I'm going to show you the exact modern framework that actually works today.`,
                visual: "Visual: Direct to camera close-up, text pop-up with glitch sound effect, quick screen recording proof."
            },
            {
                name: "2. The Payoff Promise & Outline",
                timestamp: "0:16 - 0:45",
                dialogue: `By the end of this video, you will have a step-by-step roadmap to master ${topic} without wasting months guessing. We're covering the 3 foundational pillars and the #1 mistake you must avoid.`,
                visual: "Visual: Clean 3-point bullet overlay on left side of screen with subtle whoosh audio."
            },
            {
                name: "3. Pillar 1: The Core Framework",
                timestamp: "0:46 - 3:00",
                dialogue: `Let's start with Pillar #1. The biggest factor in ${topic} comes down to search intent and click-through velocity. If your audience doesn't understand your value proposition in 3 seconds, they leave.`,
                visual: "Visual: B-Roll of analytic graph showing audience retention curve and CTR metrics."
            },
            {
                name: "4. Pillar 2 & 3: Practical Execution",
                timestamp: "3:01 - 6:30",
                dialogue: `Now let's dive into practical execution. When applying ${topic}, make sure you execute in this specific sequence: First, build the asset foundation. Second, optimize your distribution loops. Third, double down on what works.`,
                visual: "Visual: Screencast walkthrough demonstrating the step-by-step workflow with highlight circles."
            },
            {
                name: "5. High-Retention Outro & End-Card Bridge",
                timestamp: "6:31 - 7:30",
                dialogue: `Now that you understand the blueprint for ${topic}, the next challenge is scaling your output. Click the video on screen right now to see the exact automation workflow you need next!`,
                visual: "Visual: Point finger to right side of screen where YouTube End-Card video element pops up."
            }
        ];

        const allWords = sections.map(s => s.dialogue).join(' ').split(/\s+/).length;
        scriptWordCount.textContent = `${allWords} words`;
        scriptDuration.textContent = length === 'long' ? '~8:00 min' : '~4:00 min';

        sectionsContainer.innerHTML = sections.map(sec => `
            <div class="ysgSectionCard">
                <div class="ysgSectionHead">
                    <span class="ysgSecName"><i class="fas fa-clapperboard" style="color: #ff0000;"></i> ${sec.name}</span>
                    <span class="ysgTimeBadge">${sec.timestamp}</span>
                </div>
                <div class="ysgDialogue">"${sec.dialogue}"</div>
                <div class="ysgVisualNote"><i class="fas fa-camera"></i> ${sec.visual}</div>
            </div>
        `).join('');
    }

    copyBtn.addEventListener('click', function() {
        const topic = topicInput.value.trim() || 'Video Script';
        const fullScript = Array.from(sectionsContainer.querySelectorAll('.ysgSectionCard')).map(card => {
            const name = card.querySelector('.ysgSecName').textContent.trim();
            const time = card.querySelector('.ysgTimeBadge').textContent.trim();
            const dialogue = card.querySelector('.ysgDialogue').textContent.trim();
            const visual = card.querySelector('.ysgVisualNote').textContent.trim();
            return `=== ${name} (${time}) ===\nSPOKEN:\n${dialogue}\n\nCAMERA / B-ROLL:\n${visual}\n`;
        }).join('\n');

        const fullText = `=== YOUTUBE VIDEO SCREENPLAY: ${topic} ===\n\n${fullScript}`;

        navigator.clipboard.writeText(fullText).then(() => {
            const orig = copyBtn.innerHTML;
            copyBtn.innerHTML = '<i class="fas fa-check"></i> Copied Screenplay!';
            setTimeout(() => copyBtn.innerHTML = orig, 2000);
        });
    });

    generateBtn.addEventListener('click', generateScript);
    lengthSelect.addEventListener('change', generateScript);
    styleSelect.addEventListener('change', generateScript);
    topicInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') generateScript();
    });

    generateScript();
});
</script>
@endpush
@endsection
