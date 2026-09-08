@extends('layouts.app', ['title' => 'YouTube Video Idea Generator - Viral Video Concepts & Thumbnail Angles', 'platforms' => $platforms])

@section('content')
<style>
    .yvigWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .yvigHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .yvigBadge {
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
    .yvigTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .yvigSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .yvigCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .yvigControls {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr auto;
        gap: 12px;
        align-items: flex-end;
        margin-bottom: 24px;
    }
    @media(max-width: 860px) {
        .yvigControls { grid-template-columns: 1fr 1fr; }
    }
    @media(max-width: 540px) {
        .yvigControls { grid-template-columns: 1fr; }
    }
    .yvigGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .yvigLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .yvigInput, .yvigSelect {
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
    .yvigInput:focus, .yvigSelect:focus {
        border-color: #ff0000;
        box-shadow: 0 0 0 3px rgba(255,0,0,0.12);
    }
    .yvigGenerateBtn {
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
    .yvigGenerateBtn:hover {
        opacity: 0.95;
        transform: translateY(-1px);
    }

    /* Ideas Cards Feed */
    .yvigIdeasList {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .yvigIdeaCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        transition: all 0.15s;
    }
    .yvigIdeaCard:hover {
        background: #ffffff;
        border-color: #ff0000;
        box-shadow: 0 6px 18px rgba(255,0,0,0.06);
        transform: translateY(-2px);
    }
    .yvigIdeaTop {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }
    .yvigPillarBadge {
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
    .yvigPotentialBadge {
        font-size: 12px;
        font-weight: 700;
        color: #16a34a;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .yvigIdeaTitle {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 10px;
    }
    .yvigDetailBox {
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
    .yvigThumbLine {
        color: #b91c1c;
        font-weight: 700;
    }
    .yvigHookLine {
        color: #334155;
    }
    .yvigActionRow {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .yvigGoalTag {
        font-size: 12px;
        color: #64748b;
        font-weight: 600;
    }
    .yvigCopyBtn {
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
    .yvigCopyBtn:hover {
        background: #f1f5f9;
        border-color: #94a3b8;
    }

    .yvigGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .yvigGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .yvigGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="yvigWrap">
    <div class="yvigHeader">
        <div class="yvigBadge"><i class="fab fa-youtube"></i> High-CTR Video Concept Engine</div>
        <h1 class="yvigTitle">YouTube Video Idea Generator</h1>
        <p class="yvigSub">Generate click-tested YouTube video concepts complete with thumbnail visual angles, opening 3-second hooks, and search demand classifications.</p>
    </div>

    <div class="yvigCard">
        <div class="yvigControls">
            <div class="yvigGroup">
                <label class="yvigLabel">Your Channel Niche / Subject</label>
                <input type="text" id="yvigTopic" class="yvigInput" placeholder="e.g. AI Coding, Productivity, Finance, Fitness..." value="AI Coding Tools & Workflow">
            </div>

            <div class="yvigGroup">
                <label class="yvigLabel">Content Strategy Pillar</label>
                <select id="yvigPillar" class="yvigSelect">
                    <option value="all" selected>All 5 Viral Pillars</option>
                    <option value="tutorial">Evergreen Search Tutorial</option>
                    <option value="challenge">30-Day Extreme Challenge</option>
                    <option value="comparison">Tier List & Tool Comparison</option>
                    <option value="controversial">Contrarian / Myth Buster</option>
                    <option value="story">0-to-1 Transformation</option>
                </select>
            </div>

            <div class="yvigGroup">
                <label class="yvigLabel">Target Traffic Source</label>
                <select id="yvigTraffic" class="yvigSelect">
                    <option value="all" selected>Browse & Search</option>
                    <option value="browse">Browse & Suggested (High CTR)</option>
                    <option value="search">YouTube Search (Evergreen SEO)</option>
                </select>
            </div>

            <button type="button" id="yvigGenerateBtn" class="yvigGenerateBtn">
                <i class="fas fa-wand-magic-sparkles"></i> Generate Ideas
            </button>
        </div>

        <!-- Generated Ideas Feed -->
        <div id="yvigContainer" class="yvigIdeasList">
            <!-- Populated via JS -->
        </div>

        <div class="yvigGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #ff0000;"></i> How to Validate Video Ideas Before Recording</h4>
            <ul class="yvigGuideList">
                <li><strong>Design the Thumbnail and Title FIRST:</strong> If you can't come up with an irresistible thumbnail visual and high-CTR title before filming, the video will struggle regardless of production quality.</li>
                <li><strong>The 50/50 Strategy (Search vs. Browse):</strong> Maintain 50% evergreen search tutorials (steady long-term views) and 50% high-concept browse experiments (explosive subscriber spikes).</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const topicInput = document.getElementById('yvigTopic');
    const pillarSelect = document.getElementById('yvigPillar');
    const trafficSelect = document.getElementById('yvigTraffic');
    const generateBtn = document.getElementById('yvigGenerateBtn');
    const container = document.getElementById('yvigContainer');

    const videoTemplates = [
        {
            pillar: 'challenge',
            pillarLabel: '30-Day Extreme Challenge',
            traffic: 'browse',
            potential: 'High Viral Potential (Browse)',
            titleTemplate: "I Replaced My Entire Workflow with {T} for 30 Days",
            thumbConcept: "Thumbnail: Split screen showing 'Before: 10 Hours 😩' vs 'After: 30 Mins 🚀' with bold yellow text overlay.",
            hookConcept: "Opening Hook: 'I completely stopped using traditional tools and forced myself to rely 100% on {T}. Here is what actually happened.'",
            goal: "High CTR on YouTube Home Homepage & Suggested Feed"
        },
        {
            pillar: 'tutorial',
            pillarLabel: 'Evergreen Search Tutorial',
            traffic: 'search',
            potential: 'Steady Search Volume (SEO)',
            titleTemplate: "{T} Full Course for Beginners (2026 Edition)",
            thumbConcept: "Thumbnail: High-contrast screenshot of the finished project with a large '0 to Hero' badge.",
            hookConcept: "Opening Hook: 'If you want to master {T} from absolute scratch without wasting weeks on outdated tutorials, this is the only guide you need.'",
            goal: "Consistent Long-Term Search Rankings & Ad Revenue"
        },
        {
            pillar: 'comparison',
            pillarLabel: 'Tier List & Head-to-Head',
            traffic: 'browse',
            potential: 'High Comment Debate Rate',
            titleTemplate: "Top 5 {T} Ranked from Worst to Best (2026)",
            thumbConcept: "Thumbnail: S-Tier to F-Tier grading chart with mystery blur boxes over the #1 spot.",
            hookConcept: "Opening Hook: 'Most people are wasting their money on the wrong options. Here is the unfiltered ranking of every major {T}.'",
            goal: "High Engagement & Comment Velocity"
        },
        {
            pillar: 'controversial',
            pillarLabel: 'Contrarian / Myth Buster',
            traffic: 'browse',
            potential: 'High Click-Through Spike',
            titleTemplate: "Why Everyone is Wrong About {T} (The Brutal Truth)",
            thumbConcept: "Thumbnail: Red cross over the most common industry advice with a shocked reaction face.",
            hookConcept: "Opening Hook: 'The entire industry is lying to you about {T}. Let me show you what the data actually proves.'",
            goal: "Shock Value & Discussion Generation"
        },
        {
            pillar: 'story',
            pillarLabel: '0-to-1 Transformation',
            traffic: 'search',
            potential: 'High Audience Loyalty & Subs',
            titleTemplate: "How I Built a Real-World Project with {T} in 48 Hours",
            thumbConcept: "Thumbnail: Stopwatch timer showing '47:59:00' with live screen recording dashboard.",
            hookConcept: "Opening Hook: 'I set a challenge to launch a complete, working project using {T} in just 48 hours. Here is the step-by-step breakdown.'",
            goal: "Subscriber Conversion & Case Study Authority"
        }
    ];

    function generateIdeas() {
        const topic = topicInput.value.trim() || 'AI Tools';
        const pillar = pillarSelect.value;
        const traffic = trafficSelect.value;

        const filtered = videoTemplates.filter(item => {
            const matchPillar = (pillar === 'all' || item.pillar === pillar);
            const matchTraffic = (traffic === 'all' || item.traffic === traffic);
            return matchPillar && matchTraffic;
        });

        const list = filtered.length > 0 ? filtered : videoTemplates;

        container.innerHTML = list.map(item => {
            const title = item.titleTemplate.replace(/{T}/g, topic);
            const thumb = item.thumbConcept.replace(/{T}/g, topic);
            const hook = item.hookConcept.replace(/{T}/g, topic);

            return `
                <div class="yvigIdeaCard">
                    <div class="yvigIdeaTop">
                        <span class="yvigPillarBadge">
                            <i class="fab fa-youtube"></i> ${item.pillarLabel}
                        </span>
                        <span class="yvigPotentialBadge">
                            <i class="fas fa-chart-line"></i> ${item.potential}
                        </span>
                    </div>

                    <div class="yvigIdeaTitle">${title}</div>

                    <div class="yvigDetailBox">
                        <div class="yvigThumbLine"><i class="fas fa-image"></i> <strong>Thumbnail Angle:</strong> ${thumb}</div>
                        <div class="yvigHookLine"><i class="fas fa-quote-left" style="color: #ff0000;"></i> <strong>3-Sec Hook:</strong> ${hook}</div>
                    </div>

                    <div class="yvigActionRow">
                        <span class="yvigGoalTag"><i class="fas fa-bullseye" style="color: #ff0000;"></i> ${item.goal}</span>
                        <button type="button" class="yvigCopyBtn" onclick="copyIdea(this, '${title.replace(/'/g, "\\'")}', '${thumb.replace(/'/g, "\\'")}')">
                            <i class="fas fa-copy"></i> Copy Concept
                        </button>
                    </div>
                </div>
            `;
        }).join('');
    }

    window.copyIdea = function(btn, title, thumb) {
        const text = `TITLE: ${title}\n${thumb}`;
        navigator.clipboard.writeText(text).then(() => {
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => btn.innerHTML = orig, 2000);
        });
    };

    generateBtn.addEventListener('click', generateIdeas);
    pillarSelect.addEventListener('change', generateIdeas);
    trafficSelect.addEventListener('change', generateIdeas);
    topicInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') generateIdeas();
    });

    generateIdeas();
});
</script>
@endpush
@endsection
