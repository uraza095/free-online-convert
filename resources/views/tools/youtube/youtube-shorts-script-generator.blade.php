@extends('layouts.app', ['title' => 'YouTube Shorts Script Generator - Viral 9:16 Infinite Loop Screenplays', 'platforms' => $platforms])

@section('content')
<style>
    .yssgWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .yssgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .yssgBadge {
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
    .yssgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .yssgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .yssgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .yssgControls {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr auto;
        gap: 12px;
        align-items: flex-end;
        margin-bottom: 24px;
    }
    @media(max-width: 860px) {
        .yssgControls { grid-template-columns: 1fr 1fr; }
    }
    @media(max-width: 540px) {
        .yssgControls { grid-template-columns: 1fr; }
    }
    .yssgGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .yssgLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .yssgInput, .yssgSelect {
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
    .yssgInput:focus, .yssgSelect:focus {
        border-color: #ff0000;
        box-shadow: 0 0 0 3px rgba(255,0,0,0.12);
    }
    .yssgGenerateBtn {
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
    .yssgGenerateBtn:hover {
        opacity: 0.95;
        transform: translateY(-1px);
    }

    /* Screenplay Output Box */
    .yssgScriptBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 24px;
        margin-bottom: 20px;
    }
    .yssgScriptHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
        padding-bottom: 14px;
        border-bottom: 1px solid #e2e8f0;
    }
    .yssgMetaPills {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 12.5px;
        color: #64748b;
    }
    .yssgMetaPills strong {
        color: #0f172a;
    }

    /* Loop Alert Box */
    .yssgLoopBanner {
        background: linear-gradient(135deg, rgba(255,0,0,0.06) 0%, rgba(200,0,0,0.03) 100%);
        border: 1px dashed rgba(255,0,0,0.3);
        border-radius: 10px;
        padding: 12px 16px;
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13px;
        color: #991b1b;
    }
    .yssgLoopBanner strong {
        color: #ff0000;
    }

    /* 3 Short-Form Blocks */
    .yssgSectionsGrid {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .yssgPartCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 14px 18px;
    }
    .yssgPartHead {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }
    .yssgPartTitle {
        font-size: 12.5px;
        font-weight: 800;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .yssgTimeBadge {
        font-size: 11px;
        font-weight: 800;
        background: #e2e8f0;
        color: #475569;
        padding: 3px 8px;
        border-radius: 4px;
    }
    .yssgSpokenText {
        font-size: 14px;
        color: #1e293b;
        line-height: 1.55;
        margin-bottom: 8px;
    }
    .yssgCameraCue {
        font-size: 12px;
        color: #64748b;
        background: #ffffff;
        border: 1px dashed #cbd5e1;
        border-radius: 6px;
        padding: 6px 10px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .yssgToolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 18px;
        padding-top: 14px;
        border-top: 1px solid #e2e8f0;
    }
    .yssgCopyBtn {
        background: linear-gradient(135deg, #ff0000 0%, #cc0000 100%);
        color: #ffffff;
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s;
    }
    .yssgCopyBtn:hover {
        opacity: 0.95;
        transform: translateY(-1px);
    }

    .yssgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .yssgGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .yssgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="yssgWrap">
    <div class="yssgHeader">
        <div class="yssgBadge"><i class="fab fa-youtube"></i> 9:16 Infinite Loop Screenplay Generator</div>
        <h1 class="yssgTitle">YouTube Shorts Script Generator</h1>
        <p class="yssgSub">Generate viral 15 to 60-second YouTube Shorts scripts engineered with infinite loop transitions, 2-second visual pattern interrupts, and teleprompter timing.</p>
    </div>

    <div class="yssgCard">
        <div class="yssgControls">
            <div class="ysgGroup">
                <label class="yssgLabel">Shorts Subject / Hack</label>
                <input type="text" id="yssgTopic" class="yssgInput" placeholder="e.g. Free AI tools that feel illegal to know..." value="3 AI tools that will save you 10 hours this week">
            </div>

            <div class="ysgGroup">
                <label class="yssgLabel">Target Video Length</label>
                <select id="yssgLength" class="yssgSelect">
                    <option value="30" selected>30 Seconds (Optimal Completion %)</option>
                    <option value="15">15 Seconds (Max Loop Rate)</option>
                    <option value="60">60 Seconds (Detailed Tutorial)</option>
                </select>
            </div>

            <div class="ysgGroup">
                <label class="yssgLabel">Shorts Angle</label>
                <select id="yssgAngle" class="yssgSelect">
                    <option value="loop" selected>Infinite Loop (Seamless Repeat)</option>
                    <option value="controversy">Urgent Warning / Mistake</option>
                    <option value="hack">Hidden Productivity Secret</option>
                </select>
            </div>

            <button type="button" id="yssgGenerateBtn" class="yssgGenerateBtn">
                <i class="fas fa-wand-magic-sparkles"></i> Generate Shorts
            </button>
        </div>

        <!-- Script Output Box -->
        <div class="yssgScriptBox">
            <div class="yssgScriptHeader">
                <div>
                    <h3 id="yssgScriptTitle" style="margin: 0 0 4px; font-size: 17px; color: #0f172a;">Shorts Script: 3 AI Tools That Save Time</h3>
                    <div style="font-size: 12px; color: #64748b;">Vertical 9:16 video screenplay with visual cues</div>
                </div>

                <div class="yssgMetaPills">
                    <span>Target Length: <strong id="yssgDuration">~28s</strong></span>
                    <span>Words: <strong id="yssgWordCount">68 words</strong></span>
                </div>
            </div>

            <div class="yssgLoopBanner">
                <i class="fas fa-repeat" style="font-size: 16px;"></i>
                <div>
                    <strong>Seamless Loop Mechanic:</strong> The final sentence connects directly back into the opening hook without a visible pause, encouraging 150%+ retention rates.
                </div>
            </div>

            <div class="yssgSectionsGrid" id="yssgPartsContainer">
                <!-- 3 Script Blocks -->
            </div>

            <div class="yssgToolbar">
                <span style="font-size: 12px; color: #64748b;"><i class="fas fa-check-circle" style="color: #16a34a;"></i> Formatted for CapCut / Teleprompter recording</span>
                <button type="button" id="yssgCopyBtn" class="yssgCopyBtn">
                    <i class="fas fa-copy"></i> Copy Shorts Script
                </button>
            </div>
        </div>

        <div class="yssgGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #ff0000;"></i> How the YouTube Shorts Algorithm Rewards Infinite Loops</h4>
            <ul class="yssgGuideList">
                <li><strong>Viewed vs Swiped Away Metric:</strong> Over 75% of your initial viewers must watch past the 3-second mark for the Shorts algorithm to push your video to the main browse feed.</li>
                <li><strong>The 120%+ Completion Target:</strong> When the final sentence connects seamlessly back into your opening hook, viewers watch 1.5 times before realizing the video restarted, triggering massive viral distribution.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const topicInput = document.getElementById('yssgTopic');
    const lengthSelect = document.getElementById('yssgLength');
    const angleSelect = document.getElementById('yssgAngle');
    const generateBtn = document.getElementById('yssgGenerateBtn');

    const scriptTitle = document.getElementById('yssgScriptTitle');
    const scriptDuration = document.getElementById('yssgDuration');
    const scriptWordCount = document.getElementById('yssgWordCount');
    const partsContainer = document.getElementById('yssgPartsContainer');
    const copyBtn = document.getElementById('yssgCopyBtn');

    function generateShorts() {
        const topic = topicInput.value.trim() || 'AI Tools';
        const length = parseInt(lengthSelect.value) || 30;
        const angle = angleSelect.value;

        scriptTitle.textContent = `Shorts Screenplay: ${topic}`;

        let hook = `If you're still wasting hours on ${topic}, you need to stop right now.`;
        let body = `Here is the secret workflow: First, automate your data collection with tool number one. Second, generate the entire framework in 10 seconds. And third, export everything with one click.`;
        let loopClose = `And that's the exact reason why...`;

        if (angle === 'controversy') {
            hook = `Nobody in your industry wants you to know this about ${topic}.`;
            body = `They want you to keep paying expensive monthly retainers, but you can do the exact same thing for free using this simple trick.`;
            loopClose = `So whatever you do, remember that...`;
        } else if (angle === 'hack') {
            hook = `This hidden trick for ${topic} feels completely illegal to know.`;
            body = `Go to this tool, paste your project link, and it automatically organizes your entire workflow in under 30 seconds.`;
            loopClose = `Which is why you should always know...`;
        }

        const parts = [
            {
                name: "1. The 2-Second Pattern Interrupt",
                time: "0:00 - 0:03",
                spoken: `"${hook}"`,
                camera: "Camera: Fast zoom cut directly on face holding mic. Large yellow bold text overlay in upper safe zone."
            },
            {
                name: "2. The Fast Value Demonstration",
                time: length > 30 ? "0:04 - 0:48" : "0:04 - 0:24",
                spoken: `"${body}"`,
                camera: "Camera: Rapid split-screen screen recording showing real-time click through + sound pop effects."
            },
            {
                name: "3. The Seamless Loop Bridge",
                time: length > 30 ? "0:49 - 0:55" : "0:25 - 0:28",
                spoken: `"${loopClose}"`,
                camera: "Camera: Smooth direct eye contact cut back to camera, speaking sentence that flows right into Hook line."
            }
        ];

        const totalWords = (hook + body + loopClose).split(/\s+/).length;
        const estSec = Math.round((totalWords / 160) * 60);

        scriptWordCount.textContent = `${totalWords} words`;
        scriptDuration.textContent = `~${estSec}s`;

        partsContainer.innerHTML = parts.map(p => `
            <div class="yssgPartCard">
                <div class="yssgPartHead">
                    <span class="yssgPartTitle"><i class="fas fa-play" style="color: #ff0000; font-size: 11px;"></i> ${p.name}</span>
                    <span class="yssgTimeBadge">${p.time}</span>
                </div>
                <div class="yssgSpokenText">${p.spoken}</div>
                <div class="yssgCameraCue"><i class="fas fa-video"></i> ${p.camera}</div>
            </div>
        `).join('');
    }

    copyBtn.addEventListener('click', function() {
        const topic = topicInput.value.trim() || 'Shorts Topic';
        const spokenList = Array.from(partsContainer.querySelectorAll('.yssgSpokenText')).map(el => el.textContent).join('\n\n');
        const cameraList = Array.from(partsContainer.querySelectorAll('.yssgCameraCue')).map(el => el.textContent).join('\n');
        
        const fullText = `=== YOUTUBE SHORTS SCREENPLAY (9:16): ${topic} ===\n\n${spokenList}\n\n=== CAMERA & VISUAL DIRECTIONS ===\n${cameraList}`;

        navigator.clipboard.writeText(fullText).then(() => {
            const orig = copyBtn.innerHTML;
            copyBtn.innerHTML = '<i class="fas fa-check"></i> Copied Shorts Script!';
            setTimeout(() => copyBtn.innerHTML = orig, 2000);
        });
    });

    generateBtn.addEventListener('click', generateShorts);
    lengthSelect.addEventListener('change', generateShorts);
    angleSelect.addEventListener('change', generateShorts);
    topicInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') generateShorts();
    });

    generateShorts();
});
</script>
@endpush
@endsection
