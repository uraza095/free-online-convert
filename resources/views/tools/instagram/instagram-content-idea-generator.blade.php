@extends('layouts.app', ['title' => 'Instagram Content Idea Generator - Viral Pillars & Hooks Generator', 'platforms' => $platforms])

@section('content')
<style>
    .icigWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .icigHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .icigBadge {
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
    .icigTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .icigSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .icigCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .icigControls {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr auto;
        gap: 12px;
        align-items: flex-end;
        margin-bottom: 24px;
    }
    @media(max-width: 860px) {
        .icigControls { grid-template-columns: 1fr 1fr; }
    }
    @media(max-width: 540px) {
        .icigControls { grid-template-columns: 1fr; }
    }
    .icigGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .icigLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .icigInput, .icigSelect {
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
    .icigInput:focus, .icigSelect:focus {
        border-color: #e1306c;
        box-shadow: 0 0 0 3px rgba(225,48,108,0.15);
    }
    .icigGenerateBtn {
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
    .icigGenerateBtn:hover {
        opacity: 0.95;
        transform: translateY(-1px);
    }

    /* Ideas Output Cards Grid */
    .icigIdeasList {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .icigIdeaCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        transition: all 0.15s;
        position: relative;
    }
    .icigIdeaCard:hover {
        background: #ffffff;
        border-color: #e1306c;
        box-shadow: 0 6px 18px rgba(225,48,108,0.08);
        transform: translateY(-2px);
    }
    .icigIdeaTop {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    .icigPillarBadge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 11.5px;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 6px;
        text-transform: uppercase;
    }
    .pillarEdu { background: rgba(37,99,235,0.1); color: #2563eb; }
    .pillarContro { background: rgba(220,38,38,0.1); color: #dc2626; }
    .pillarGuide { background: rgba(16,185,129,0.1); color: #059669; }
    .pillarBts { background: rgba(147,51,234,0.1); color: #9333ea; }
    .pillarSales { background: rgba(234,88,12,0.1); color: #ea580c; }

    .icigFormatBadge {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .icigIdeaTitle {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 8px;
        line-height: 1.35;
    }
    .icigIdeaHook {
        font-size: 13.5px;
        color: #475569;
        line-height: 1.5;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 10px 14px;
        margin-bottom: 12px;
    }
    .icigIdeaAction {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .icigWhyWorks {
        font-size: 12px;
        color: #64748b;
        font-style: italic;
    }
    .icigCopyBtn {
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
    .icigCopyBtn:hover {
        background: #f1f5f9;
        border-color: #94a3b8;
    }

    .icigGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .icigGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .icigGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="icigWrap">
    <div class="icigHeader">
        <div class="icigBadge"><i class="fas fa-lightbulb"></i> Viral Content Pillars & Angles Generator</div>
        <h1 class="icigTitle">Instagram Content Idea Generator</h1>
        <p class="icigSub">Generate high-converting, viral content ideas categorized across core creator pillars with tailored formats (Reels, Carousels, Stories) and opening hook blueprints.</p>
    </div>

    <div class="icigCard">
        <div class="icigControls">
            <div class="icigGroup">
                <label class="icigLabel">Your Topic / Industry</label>
                <input type="text" id="icigTopic" class="icigInput" placeholder="e.g. AI Automation, Fitness, Real Estate, Beauty..." value="Personal Finance & Investing">
            </div>

            <div class="icigGroup">
                <label class="icigLabel">Target Content Pillar</label>
                <select id="icigPillar" class="icigSelect">
                    <option value="all" selected>All 5 Viral Pillars</option>
                    <option value="guide">High-Saves Step-by-Step</option>
                    <option value="contro">Controversial & Myth Busting</option>
                    <option value="edu">Educational Breakdown</option>
                    <option value="bts">Relatable & Behind-the-Scenes</option>
                    <option value="sales">Product Conversion Pitch</option>
                </select>
            </div>

            <div class="icigGroup">
                <label class="icigLabel">Preferred Format</label>
                <select id="icigFormat" class="icigSelect">
                    <option value="all" selected>Any Format</option>
                    <option value="Reel">Reels (9:16 Video)</option>
                    <option value="Carousel">Carousel (10 Slides)</option>
                    <option value="Story">Interactive Story Series</option>
                </select>
            </div>

            <button type="button" id="icigGenerateBtn" class="icigGenerateBtn">
                <i class="fas fa-wand-magic-sparkles"></i> Generate Ideas
            </button>
        </div>

        <!-- Generated Ideas Feed -->
        <div id="icigContainer" class="icigIdeasList">
            <!-- Ideas rendered by JS -->
        </div>

        <div class="icigGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #e1306c;"></i> The 5-Pillar Instagram Content Architecture</h4>
            <ul class="icigGuideList">
                <li><strong>High-Saves Step-by-Step Guides (40%):</strong> Carousels packed with practical step-by-step frameworks that force users to tap Save for later reference.</li>
                <li><strong>Controversial / Myth-Busting (20%):</strong> Challenging common industry advice drives passionate debate in the comment section, exploding post reach.</li>
                <li><strong>Sales & Lead Magnets (20%):</strong> Direct conversion posts pitching a free resource, newsletter, or product using DM automation triggers.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const topicInput = document.getElementById('icigTopic');
    const pillarSelect = document.getElementById('icigPillar');
    const formatSelect = document.getElementById('icigFormat');
    const generateBtn = document.getElementById('icigGenerateBtn');
    const container = document.getElementById('icigContainer');

    const ideaTemplates = [
        {
            pillar: 'guide',
            pillarLabel: 'High-Saves Blueprint',
            pillarClass: 'pillarGuide',
            format: 'Carousel',
            formatIcon: 'fa-images',
            titleTemplate: "The 5-Step {T} Cheat Sheet That Saves You 10+ Hours Every Week",
            hookTemplate: "Slide 1 Hook: 'Stop overcomplicating {T}. Here is the exact 5-step framework top 1% experts use in 2026:'",
            why: "Step-by-step actionable slides trigger high bookmark/save velocity."
        },
        {
            pillar: 'contro',
            pillarLabel: 'Myth Buster / Hot Take',
            pillarClass: 'pillarContro',
            format: 'Reel',
            formatIcon: 'fa-video',
            titleTemplate: "Why 95% of Advice About {T} is Dead Wrong",
            hookTemplate: "Opening 3s Hook: 'If someone tells you to do [Common Mistake] for {T}, run away. Here is what actually moves the needle:'",
            why: "Challenging mainstream dogmas sparks comment debates and high watch completion."
        },
        {
            pillar: 'edu',
            pillarLabel: 'Educational Breakdown',
            pillarClass: 'pillarEdu',
            format: 'Carousel',
            formatIcon: 'fa-images',
            titleTemplate: "4 High-ROI {T} Secrets Nobody Talks About",
            hookTemplate: "Slide 1 Hook: 'You don't need years of experience to master {T}. You just need these 4 foundational principles:'",
            why: "Curated lists provide clear informational gain for search indexing."
        },
        {
            pillar: 'bts',
            pillarLabel: 'Relatable Storytelling',
            pillarClass: 'pillarBts',
            format: 'Reel',
            formatIcon: 'fa-video',
            titleTemplate: "What Happened When I Tried {T} for 30 Days (Real Numbers)",
            hookTemplate: "Opening 3s Hook: 'I spent 30 days testing everything in {T} so you don't have to. Here are the brutal results:'",
            why: "Case studies with transparent numbers build authentic authority and trust."
        },
        {
            pillar: 'sales',
            pillarLabel: 'Conversion Lead Magnet',
            pillarClass: 'pillarSales',
            format: 'Story',
            formatIcon: 'fa-clock',
            titleTemplate: "Comment '{T_WORD}' to Get My Free 2026 Checklist",
            hookTemplate: "Story 1 Hook: 'I just finished updating my master checklist for {T}. Drop a comment with the word '{T_WORD}' and I'll DM you the free download link directly!'",
            why: "DM automation funnels drastically raise engagement and lead capture."
        },
        {
            pillar: 'guide',
            pillarLabel: 'Framework Template',
            pillarClass: 'pillarGuide',
            format: 'Reel',
            formatIcon: 'fa-video',
            titleTemplate: "The 3 Tools in {T} I Wish I Knew 2 Years Ago",
            hookTemplate: "Opening 3s Hook: 'If I had to restart my journey in {T} from scratch today, these are the only 3 tools I would install:'",
            why: "Curiosity around tool stacks guarantees high replay and share rates."
        }
    ];

    function generateIdeas() {
        const topic = topicInput.value.trim() || 'Content Creation';
        const pillar = pillarSelect.value;
        const format = formatSelect.value;
        const firstWord = topic.split(' ')[0].toUpperCase();

        const filtered = ideaTemplates.filter(t => {
            const matchPillar = (pillar === 'all' || t.pillar === pillar);
            const matchFormat = (format === 'all' || t.format === format);
            return matchPillar && matchFormat;
        });

        const selected = filtered.length > 0 ? filtered : ideaTemplates;

        container.innerHTML = selected.map((item, idx) => {
            const title = item.titleTemplate.replace(/{T}/g, topic);
            const hook = item.hookTemplate.replace(/{T}/g, topic).replace(/{T_WORD}/g, firstWord);

            return `
                <div class="icigIdeaCard">
                    <div class="icigIdeaTop">
                        <span class="icigPillarBadge ${item.pillarClass}">
                            <i class="fas fa-tag"></i> ${item.pillarLabel}
                        </span>
                        <span class="icigFormatBadge">
                            <i class="fas ${item.formatIcon}"></i> ${item.format}
                        </span>
                    </div>

                    <div class="icigIdeaTitle">${title}</div>
                    <div class="icigIdeaHook"><strong>Hook Script:</strong> ${hook}</div>

                    <div class="icigIdeaAction">
                        <span class="icigWhyWorks"><i class="fas fa-bullseye" style="color: #e1306c;"></i> ${item.why}</span>
                        <button type="button" class="icigCopyBtn" onclick="copyIdea(this, '${title.replace(/'/g, "\\'")}', '${hook.replace(/'/g, "\\'")}')">
                            <i class="fas fa-copy"></i> Copy Hook
                        </button>
                    </div>
                </div>
            `;
        }).join('');
    }

    window.copyIdea = function(btn, title, hook) {
        const text = `${title}\n\n${hook}`;
        navigator.clipboard.writeText(text).then(() => {
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => btn.innerHTML = orig, 2000);
        });
    };

    generateBtn.addEventListener('click', generateIdeas);
    pillarSelect.addEventListener('change', generateIdeas);
    formatSelect.addEventListener('change', generateIdeas);
    topicInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') generateIdeas();
    });

    generateIdeas();
});
</script>
@endpush
@endsection
