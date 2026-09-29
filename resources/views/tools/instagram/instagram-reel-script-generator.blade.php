@extends('layouts.app', ['title' => 'Instagram Reel Script Generator - 4-Part Screenplay Builder', 'platforms' => $platforms])

@section('content')
<style>
    .irsgWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .irsgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .irsgBadge {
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
    .irsgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .irsgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .irsgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .irsgControls {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr auto;
        gap: 12px;
        align-items: flex-end;
        margin-bottom: 24px;
    }
    @media(max-width: 860px) {
        .irsgControls { grid-template-columns: 1fr 1fr; }
    }
    @media(max-width: 540px) {
        .irsgControls { grid-template-columns: 1fr; }
    }
    .irsgGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .irsgLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .irsgInput, .irsgSelect {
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
    .irsgInput:focus, .irsgSelect:focus {
        border-color: #e1306c;
        box-shadow: 0 0 0 3px rgba(225,48,108,0.15);
    }
    .irsgGenerateBtn {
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
    .irsgGenerateBtn:hover {
        opacity: 0.95;
        transform: translateY(-1px);
    }

    /* Screenplay Output Box */
    .irsgScriptBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 24px;
        margin-bottom: 20px;
    }
    .irsgScriptHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
        padding-bottom: 14px;
        border-bottom: 1px solid #e2e8f0;
    }
    .irsgMetaPills {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 12.5px;
        color: #64748b;
    }
    .irsgMetaPills strong {
        color: #0f172a;
    }

    /* 4 Script Sections */
    .irsgSectionsGrid {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .irsgPartCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 14px 18px;
    }
    .irsgPartHead {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }
    .irsgPartTitle {
        font-size: 12.5px;
        font-weight: 800;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .irsgTimeBadge {
        font-size: 11px;
        font-weight: 800;
        background: #e2e8f0;
        color: #475569;
        padding: 3px 8px;
        border-radius: 4px;
    }
    .irsgSpokenText {
        font-size: 14px;
        color: #1e293b;
        line-height: 1.55;
        margin-bottom: 8px;
    }
    .irsgCameraCue {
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

    .irsgToolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 18px;
        padding-top: 14px;
        border-top: 1px solid #e2e8f0;
    }
    .irsgCopyBtn {
        background: linear-gradient(135deg, #e1306c 0%, #833ab4 100%);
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
    .irsgCopyBtn:hover {
        opacity: 0.95;
        transform: translateY(-1px);
    }

    .irsgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .irsgGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .irsgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="irsgWrap">
    <div class="irsgHeader">
        <div class="irsgBadge"><i class="fas fa-file-lines"></i> 4-Part Screenplay & Teleprompter Builder</div>
        <h1 class="irsgTitle">Instagram Reel Script Generator</h1>
        <p class="irsgSub">Build high-retention short video scripts formatted into Hook, Bridge, Core Value, and CTA sections complete with exact camera shot directions and speaking timestamps.</p>
    </div>

    <div class="irsgCard">
        <div class="irsgControls">
            <div class="irsgGroup">
                <label class="irsgLabel">Topic / Problem to Solve</label>
                <input type="text" id="irsgTopic" class="irsgInput" placeholder="e.g. Scaling an Instagram page with AI..." value="How to grow your Instagram audience from 0 to 10k using Reels">
            </div>

            <div class="irsgGroup">
                <label class="irsgLabel">Script Tone</label>
                <select id="irsgTone" class="irsgSelect">
                    <option value="direct" selected>Direct & Authoritative</option>
                    <option value="energy">High Energy & Urgent</option>
                    <option value="story">Personal Storytelling</option>
                    <option value="humor">Relatable & Humorous</option>
                </select>
            </div>

            <div class="irsgGroup">
                <label class="irsgLabel">Pacing / Target Length</label>
                <select id="irsgLength" class="irsgSelect">
                    <option value="30" selected>30 Seconds (Punchy)</option>
                    <option value="45">45 Seconds (Tutorial)</option>
                    <option value="60">60 Seconds (Deep Playbook)</option>
                </select>
            </div>

            <button type="button" id="irsgGenerateBtn" class="irsgGenerateBtn">
                <i class="fas fa-wand-magic-sparkles"></i> Generate Script
            </button>
        </div>

        <!-- Screenplay Output Box -->
        <div class="irsgScriptBox">
            <div class="irsgScriptHeader">
                <div>
                    <h3 id="irsgScriptTitle" style="margin: 0 0 4px; font-size: 17px; color: #0f172a;">Reel Screenplay: 0 to 10k Followers Strategy</h3>
                    <div id="irsgScriptSubtitle" style="font-size: 12px; color: #64748b;">Formatted for Instagram Reels & TikTok 9:16 video</div>
                </div>

                <div class="irsgMetaPills">
                    <span>Speech Duration: <strong id="irsgDuration">~28s</strong></span>
                    <span>Total Words: <strong id="irsgWordCount">74 words</strong></span>
                </div>
            </div>

            <div class="irsgSectionsGrid" id="irsgPartsContainer">
                <!-- 4 Parts Rendered by JS -->
            </div>

            <div class="irsgToolbar">
                <span style="font-size: 12px; color: #64748b;"><i class="fas fa-info-circle"></i> Ready for teleprompter apps or direct recording</span>
                <button type="button" id="irsgCopyBtn" class="irsgCopyBtn">
                    <i class="fas fa-copy"></i> Copy Full Script
                </button>
            </div>
        </div>

        <div class="irsgGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #e1306c;"></i> The 4-Part Viral Reel Screenplay Blueprint</h4>
            <ul class="irsgGuideList">
                <li><strong>Part 1: The 3-Second Hook (0–3s):</strong> A high-stakes promise or provocative mistake that breaks the scroll pattern instantly.</li>
                <li><strong>Part 2: The Agitation Bridge (4–10s):</strong> Validate their current frustration and explain why conventional methods fail.</li>
                <li><strong>Part 3: The Core Framework (11–24s):</strong> Deliver 2–3 actionable, concise steps with on-screen visual cut cues.</li>
                <li><strong>Part 4: The High-Intent CTA (25–30s):</strong> Direct them to Save for later reference or comment a trigger word for the full guide.</li>
            </ul>
        </div>

        <!-- Related Instagram Tools -->
        <div style="margin-top: 28px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 22px;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; flex-wrap: wrap; gap: 8px;">
                <h3 style="margin: 0; font-size: 16px; font-weight: 700; color: #0f172a;">
                    <i class="fas fa-layer-group" style="color: #e1306c; margin-right: 6px;"></i> Related Instagram Creator Tools
                </h3>
                <a href="/instagram" style="font-size: 13px; font-weight: 600; color: #e1306c; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                    View All Tools <i class="fas fa-arrow-right" style="font-size: 11px;"></i>
                </a>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 12px;">
                <a href="/instagram-caption-analyzer" style="display: block; padding: 12px 14px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; text-decoration: none; color: #0f172a; transition: all 0.2s ease;">
                    <div style="font-weight: 600; font-size: 13.5px; margin-bottom: 3px; color: #0f172a;"><i class="fas fa-magnifying-glass-chart" style="color: #e1306c; margin-right: 6px;"></i> Caption Analyzer</div>
                    <div style="font-size: 12px; color: #64748b; line-height: 1.4;">Audit hook strength, 125-char feed cutoff, and keyword SEO.</div>
                </a>
                <a href="/instagram-hashtag-extractor" style="display: block; padding: 12px 14px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; text-decoration: none; color: #0f172a; transition: all 0.2s ease;">
                    <div style="font-weight: 600; font-size: 13.5px; margin-bottom: 3px; color: #0f172a;"><i class="fas fa-hashtag" style="color: #e1306c; margin-right: 6px;"></i> Hashtag Extractor</div>
                    <div style="font-size: 12px; color: #64748b; line-height: 1.4;">Extract, clean, and deduplicate hashtag sets from captions and comments.</div>
                </a>
                <a href="/instagram-caption-generator" style="display: block; padding: 12px 14px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; text-decoration: none; color: #0f172a; transition: all 0.2s ease;">
                    <div style="font-weight: 600; font-size: 13.5px; margin-bottom: 3px; color: #0f172a;"><i class="fas fa-pen-nib" style="color: #fd1d1d; margin-right: 6px;"></i> Caption Generator</div>
                    <div style="font-size: 12px; color: #64748b; line-height: 1.4;">Generate engaging caption copy with tone and emoji styling.</div>
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const topicInput = document.getElementById('irsgTopic');
    const toneSelect = document.getElementById('irsgTone');
    const lengthSelect = document.getElementById('irsgLength');
    const generateBtn = document.getElementById('irsgGenerateBtn');

    const scriptTitle = document.getElementById('irsgScriptTitle');
    const scriptDuration = document.getElementById('irsgDuration');
    const scriptWordCount = document.getElementById('irsgWordCount');
    const partsContainer = document.getElementById('irsgPartsContainer');
    const copyBtn = document.getElementById('irsgCopyBtn');

    function generateScript() {
        const topic = topicInput.value.trim() || 'Growing on Instagram';
        const tone = toneSelect.value;
        const length = parseInt(lengthSelect.value) || 30;

        scriptTitle.textContent = `Reel Screenplay: ${topic}`;

        let hookSpoken = `Stop scrolling if you are trying to figure out ${topic} in 2026.`;
        let bridgeSpoken = `Most people waste months following outdated advice that ruins their reach.`;
        let coreSpoken = `Here are the only 3 steps you need: First, optimize your 3-second hook text. Second, post consistently when your audience is active. Third, reply to every comment in the first 30 minutes.`;
        let ctaSpoken = `Save this Reel right now so you have the blueprint ready for your next recording!`;

        if (tone === 'energy') {
            hookSpoken = `This single change in ${topic} changed everything for my account!`;
            bridgeSpoken = `I spent hundreds of hours testing every strategy so you don't have to.`;
            coreSpoken = `Here is the exact formula: 1) Identify what's trending in your niche. 2) Film high-retention 7-second loops. 3) Deliver high value in the caption text!`;
            ctaSpoken = `Drop a comment with 'BLUEPRINT' and I'll DM you my free checklist!`;
        } else if (tone === 'story') {
            hookSpoken = `When I first started ${topic}, I was doing everything completely wrong.`;
            bridgeSpoken = `I almost quit until I realized the algorithm only cares about 2 specific metrics.`;
            coreSpoken = `Once I shifted my focus to saves and shares, my reach multiplied by 5x in less than 30 days.`;
            ctaSpoken = `Hit the follow button for more transparent, real-world case studies!`;
        }

        const parts = [
            {
                title: "1. The 3-Second Hook",
                time: "0:00 - 0:03",
                spoken: `"${hookSpoken}"`,
                camera: "Camera: Fast zoom-in cut directly on face holding microphone. Large bold text overlay in center safe area."
            },
            {
                title: "2. The Agitation Bridge",
                time: "0:04 - 0:10",
                spoken: `"${bridgeSpoken}"`,
                camera: "Camera: Angle change / B-roll cut showing problem on laptop screen."
            },
            {
                title: "3. The Core Value Delivery",
                time: length > 30 ? "0:11 - 0:38" : "0:11 - 0:24",
                spoken: `"${coreSpoken}"`,
                camera: "Camera: Step 1 / Step 2 / Step 3 popups with accompanying sound effects (pop/whoosh)."
            },
            {
                title: "4. The Call-To-Action (CTA)",
                time: length > 30 ? "0:39 - 0:45" : "0:25 - 0:30",
                spoken: `"${ctaSpoken}"`,
                camera: "Camera: Direct point down to save button / animated bookmark icon popup."
            }
        ];

        const totalWords = (hookSpoken + bridgeSpoken + coreSpoken + ctaSpoken).split(/\s+/).length;
        const estSec = Math.round((totalWords / 150) * 60);

        scriptDuration.textContent = `~${estSec}s`;
        scriptWordCount.textContent = `${totalWords} words`;

        partsContainer.innerHTML = parts.map(p => `
            <div class="irsgPartCard">
                <div class="irsgPartHead">
                    <span class="irsgPartTitle"><i class="fas fa-play" style="color: #e1306c; font-size: 11px;"></i> ${p.title}</span>
                    <span class="irsgTimeBadge">${p.time}</span>
                </div>
                <div class="irsgSpokenText">${p.spoken}</div>
                <div class="irsgCameraCue"><i class="fas fa-video"></i> ${p.camera}</div>
            </div>
        `).join('');
    }

    copyBtn.addEventListener('click', function() {
        const topic = topicInput.value.trim() || 'Reel Topic';
        const spokenList = Array.from(partsContainer.querySelectorAll('.irsgSpokenText')).map(el => el.textContent).join('\n\n');
        const cameraList = Array.from(partsContainer.querySelectorAll('.irsgCameraCue')).map(el => el.textContent).join('\n');
        
        const fullText = `=== INSTAGRAM REEL SCRIPT: ${topic} ===\n\n${spokenList}\n\n=== CAMERA & VISUAL CUES ===\n${cameraList}`;

        navigator.clipboard.writeText(fullText).then(() => {
            const orig = copyBtn.innerHTML;
            copyBtn.innerHTML = '<i class="fas fa-check"></i> Copied Screenplay!';
            setTimeout(() => copyBtn.innerHTML = orig, 2000);
        });
    });

    generateBtn.addEventListener('click', generateScript);
    toneSelect.addEventListener('change', generateScript);
    lengthSelect.addEventListener('change', generateScript);
    topicInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') generateScript();
    });

    generateScript();
});
</script>
@endpush
@endsection
