@extends('layouts.app', ['title' => 'YouTube Intro Maker - High-Retention Opening Script & Visual Director', 'platforms' => $platforms])

@section('content')
<style>
    .yimWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .yimHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .yimBadge {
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
    .yimTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .yimSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .yimCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .yimGridInputs {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .yimGridInputs { grid-template-columns: 1fr; }
    }
    .yimGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .yimLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .yimInput, .yimSelect {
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
    .yimInput:focus, .yimSelect:focus {
        border-color: #ff0000;
        box-shadow: 0 0 0 3px rgba(255,0,0,0.12);
    }
    .yimBtn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 14px 20px;
        background: linear-gradient(135deg, #ff0000 0%, #cc0000 100%);
        color: #fff;
        font-size: 15px;
        font-weight: 700;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.2s;
    }
    .yimBtn:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(255,0,0,0.25);
    }

    /* Result Blocks */
    .yimResults {
        display: flex;
        flex-direction: column;
        gap: 18px;
        margin-top: 24px;
    }
    .yimResultCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        position: relative;
        transition: all 0.2s;
    }
    .yimResultCard:hover {
        border-color: #cbd5e1;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
    }
    .yimResultHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }
    .yimResultPillar {
        font-size: 12.5px;
        font-weight: 800;
        color: #ff0000;
        text-transform: uppercase;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .yimCopyBtn {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        color: #475569;
        cursor: pointer;
        transition: all 0.15s;
    }
    .yimCopyBtn:hover {
        background: #ff0000;
        border-color: #ff0000;
        color: #fff;
    }

    .yimSectionBlock {
        margin-bottom: 10px;
        padding-left: 12px;
        border-left: 3px solid #ff0000;
    }
    .yimSectionBlock.visual {
        border-left-color: #2563eb;
    }
    .yimSectionBlock.audio {
        border-left-color: #16a34a;
    }
    .yimSectionHead {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 3px;
    }
    .yimSectionContent {
        font-size: 14px;
        color: #1e293b;
        line-height: 1.5;
        font-weight: 600;
    }

    .yimGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .yimGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .yimGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="yimWrap">
    <div class="yimHeader">
        <div class="yimBadge"><i class="fab fa-youtube"></i> 10-Second High-Retention Intro Architect</div>
        <h1 class="yimTitle">YouTube Intro Maker</h1>
        <p class="yimSub">Create high-retention 0-to-15 second YouTube video openings complete with word-for-word voiceover scripts, visual B-roll cues, and sound design markers.</p>
    </div>

    <div class="yimCard">
        <div class="yimGridInputs">
            <div class="yimGroup">
                <label class="yimLabel">Video Topic / Core Promise</label>
                <input type="text" id="yimTopic" class="yimInput" placeholder="e.g. How to get your first 1,000 YouTube subscribers in 30 days">
            </div>

            <div class="yimGroup">
                <label class="yimLabel">Opening Tone</label>
                <select id="yimTone" class="yimSelect">
                    <option value="high-energy" selected>High Energy & Urgent</option>
                    <option value="storyteller">Cinematic Storyteller</option>
                    <option value="contrarian">Bold & Contrarian</option>
                    <option value="direct">Direct & No-Fluff</option>
                </select>
            </div>

            <div class="yimGroup">
                <label class="yimLabel">Target Video Format</label>
                <select id="yimFormat" class="yimSelect">
                    <option value="long" selected>Long-Form (0-15s Hook)</option>
                    <option value="shorts">YouTube Shorts (0-3s Hook)</option>
                </select>
            </div>
        </div>

        <button type="button" class="yimBtn" id="yimSubmitBtn">
            <i class="fas fa-magic"></i> Generate Retention-Optimized Intros
        </button>

        <div class="yimResults" id="yimResultsContainer">
            <!-- Populated via JS -->
        </div>

        <div class="yimGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #ff0000;"></i> The Golden Rule of Modern YouTube Intros</h4>
            <ul class="yimGuideList">
                <li><strong>Never Use Animated Logo Intros:</strong> Animated 5-second 3D channel logos cause an immediate <strong>25% to 35% viewer drop-off</strong>. Always deliver on the thumbnail promise within the first 3 seconds.</li>
                <li><strong>The Visual Tease Principle:</strong> Show the final outcome or the most intense moment of the video before introducing yourself.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const topicInput = document.getElementById('yimTopic');
    const toneSelect = document.getElementById('yimTone');
    const formatSelect = document.getElementById('yimFormat');
    const btn = document.getElementById('yimSubmitBtn');
    const container = document.getElementById('yimResultsContainer');

    const introPillars = [
        {
            name: "1. The Pattern Interrupt & Tease (0-10s)",
            icon: "fa-bolt",
            getVoice: (topic) => `Do NOT make the common mistake 99% of people make with "${topic}". In the next 8 minutes, I'm revealing the exact step-by-step framework that changes everything.`,
            getVisual: (topic) => `Rapid 0.5s cut zoom-in on host making intense eye contact, followed by 3 fast-paced B-roll flashes of the end result with high-contrast text overlay.`,
            getAudio: () => `Sub-bass impact hit on word 1, followed by rising high-tempo cinematic drone.`
        },
        {
            name: "2. The High-Stakes Proof First (0-12s)",
            icon: "fa-trophy",
            getVoice: (topic) => `This single strategy for "${topic}" generated over $15,000 in under 30 days. And today, I'm opening up the dashboard to show you every single detail.`,
            getVisual: (topic) => `Screen recording showing verified live metrics/proof with highlighter pen circle animation before cutting to A-roll studio camera.`,
            getAudio: () => `Vinyl record scratch sound effect transitioning into energetic lo-fi beat drop.`
        },
        {
            name: "3. The Problem Agitate & Secret Weapon (0-15s)",
            icon: "fa-triangle-exclamation",
            getVoice: (topic) => `If you are struggling with "${topic}", it's not your fault. The algorithm completely shifted, but these 3 simple adjustments will fix it immediately.`,
            getVisual: (topic) => `Split-screen comparison showing "Old Way vs New Way" with a red 'X' and green checkmark graphic.`,
            getAudio: () => `Low suspense drone with subtle digital typewriter clicks under key phrases.`
        },
        {
            name: "4. The Reverse Payoff & Challenge (0-10s)",
            icon: "fa-hourglass-start",
            getVoice: (topic) => `I spent the last 6 months testing every known method for "${topic}" so you don't have to waste time. Here is the only blueprint that actually worked.`,
            getVisual: (topic) => `Fast montage of failed tests and notes thrown on desk, slamming down the finished guide directly in front of camera lens.`,
            getAudio: () => `Heavy cinematic thud sound effect with paper swoosh.`
        }
    ];

    function renderIntros() {
        const topic = topicInput.value.trim() || 'How to master YouTube growth';

        container.innerHTML = introPillars.map((p, idx) => {
            const voice = p.getVoice(topic);
            const visual = p.getVisual(topic);
            const audio = p.getAudio();

            const fullCopy = `[INTRO CONCEPT: ${p.name}]\n\n🎤 VOICEOVER SCRIPT:\n"${voice}"\n\n🎬 VISUAL & B-ROLL DIRECTION:\n${visual}\n\n🎵 SOUND DESIGN:\n${audio}`;

            return `
                <div class="yimResultCard">
                    <div class="yimResultHeader">
                        <div class="yimResultPillar"><i class="fas ${p.icon}"></i> ${p.name}</div>
                        <button type="button" class="yimCopyBtn" onclick="copyYimText(this, \`${encodeURIComponent(fullCopy)}\`)">
                            <i class="far fa-copy"></i> Copy Script & Direction
                        </button>
                    </div>

                    <div class="yimSectionBlock">
                        <div class="yimSectionHead">🎤 Word-for-Word Voiceover Script</div>
                        <div class="yimSectionContent">"${voice}"</div>
                    </div>

                    <div class="yimSectionBlock visual">
                        <div class="yimSectionHead" style="color: #2563eb;">🎬 Visual & B-Roll Director Cue</div>
                        <div class="yimSectionContent">${visual}</div>
                    </div>

                    <div class="yimSectionBlock audio">
                        <div class="yimSectionHead" style="color: #16a34a;">🎵 Audio & Sound Design</div>
                        <div class="yimSectionContent">${audio}</div>
                    </div>
                </div>
            `;
        }).join('');
    }

    window.copyYimText = function(btn, encodedStr) {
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

    btn.addEventListener('click', renderIntros);
    renderIntros();
});
</script>
@endpush
@endsection
