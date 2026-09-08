@extends('layouts.app', ['title' => 'Twitter (X) Tweet Ideas Generator - Viral Angles & Infinite Prompts', 'platforms' => $platforms])

@section('content')
<style>
    .ttigWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ttigHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ttigBadge {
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
    .ttigTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ttigSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ttigCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .ttigGridInputs {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .ttigGridInputs { grid-template-columns: 1fr; }
    }
    .ttigGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ttigLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .ttigInput, .ttigSelect {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        background: #fff;
        color: #0f172a;
        outline: none;
        transition: all 0.2s;
    }
    .ttigInput:focus, .ttigSelect:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    .ttigBtnGenerate {
        background: #0284c7;
        color: #fff;
        border: none;
        padding: 14px 20px;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        width: 100%;
        transition: all 0.15s;
        margin-bottom: 24px;
    }
    .ttigBtnGenerate:hover { background: #0369a1; }

    /* Idea Cards Grid */
    .ttigIdeasList {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .ttigIdeaCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        transition: all 0.15s;
    }
    .ttigIdeaCard:hover {
        border-color: #0284c7;
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.06);
    }
    .ttigIdeaMeta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    .ttigIdeaPillar {
        font-size: 11px;
        font-weight: 800;
        padding: 3px 10px;
        border-radius: 99px;
        text-transform: uppercase;
        background: rgba(2, 132, 199, 0.1);
        color: #0284c7;
    }
    .ttigIdeaAngle {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
    }
    .ttigIdeaBody {
        font-size: 15px;
        line-height: 1.6;
        color: #0f172a;
        margin-bottom: 14px;
        white-space: pre-line;
    }
    .ttigCopyBtn {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 12.5px;
        font-weight: 700;
        color: #475569;
        cursor: pointer;
        transition: all 0.15s;
    }
    .ttigCopyBtn:hover {
        background: #0284c7;
        border-color: #0284c7;
        color: #fff;
    }

    .ttigGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .ttigGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ttigGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ttigWrap">
    <div class="ttigHeader">
        <div class="ttigBadge"><i class="fab fa-x-twitter"></i> Infinite Tweet Ideation Engine</div>
        <h1 class="ttigTitle">Twitter Tweet Ideas Generator</h1>
        <p class="ttigSub">Never run out of tweet ideas. Generate viral angles, contrarian hot takes, build-in-public templates, and high-engagement discussion prompts for any niche.</p>
    </div>

    <div class="ttigCard">
        <div class="ttigGridInputs">
            <div class="ttigGroup">
                <label class="ttigLabel">What is your topic or niche?</label>
                <input type="text" id="ttigTopic" class="ttigInput" value="AI productivity tools for founders" placeholder="e.g., SEO for SaaS, remote work habits, personal finance...">
            </div>

            <div class="ttigGroup">
                <label class="ttigLabel">Audience Target</label>
                <select id="ttigAudience" class="ttigSelect">
                    <option value="founders" selected>Founders & Builders</option>
                    <option value="creators">Content Creators</option>
                    <option value="professionals">Working Professionals</option>
                    <option value="beginners">Beginners & Students</option>
                </select>
            </div>
        </div>

        <button type="button" class="ttigBtnGenerate" id="ttigGenerateBtn">
            <i class="fas fa-sparkles"></i> Generate Fresh Tweet Ideas
        </button>

        <div class="ttigIdeasList" id="ttigIdeasList">
            <!-- Populated via JS -->
        </div>

        <div class="ttigGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> The 4 Core Content Pillars for Rapid Twitter Growth</h4>
            <ul class="ttigGuideList">
                <li><strong>Authority & Proof:</strong> Share your concrete playbooks, frameworks, and specific metrics that prove your expertise.</li>
                <li><strong>Contrarian Perspectives:</strong> Challenge standard conventional wisdom with a well-reasoned opposing viewpoint to provoke thoughtful debate in the replies.</li>
                <li><strong>Curation:</strong> Save your audience hours of research by condensing the top 1% of tools, books, or resources into an easily scannable format.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const topicInput = document.getElementById('ttigTopic');
    const audienceSelect = document.getElementById('ttigAudience');
    const generateBtn = document.getElementById('ttigGenerateBtn');
    const ideasList = document.getElementById('ttigIdeasList');

    function generateIdeas() {
        const topic = topicInput.value.trim() || 'building products online';
        const aud = audienceSelect.options[audienceSelect.selectedIndex].text;

        const templates = [
            {
                pillar: "Contrarian Take",
                angle: "Challenging Conventional Wisdom",
                body: `Unpopular opinion on ${topic}:\n\nMost people think you need 10 hours a day to see results.\n\nIn reality, 90 minutes of ruthless deep work beats 8 hours of unfocused busywork every single time.\n\nStop overcomplicating it.`
            },
            {
                pillar: "Actionable Framework",
                angle: "Step-by-Step Playbook",
                body: `How to master ${topic} in 4 simple steps:\n\n1. Pick ONE core focus and ignore everything else\n2. Ship a minimum viable version in < 48 hours\n3. Gather feedback from 10 real users\n4. Iterate weekly based on data, not assumptions\n\nBookmark this for your next build.`
            },
            {
                pillar: "Build In Public",
                angle: "Transparency & Numbers",
                body: `What 12 months of focusing on ${topic} taught me:\n\n• Month 1: 0 traction, lots of doubt\n• Month 6: First signs of momentum\n• Month 12: Predictable growth\n\nConsistency is the only real unfair advantage.`
            },
            {
                pillar: "Resource Curation",
                angle: "High-Value Listicle",
                body: `I've spent 200+ hours researching ${topic}.\n\nHere are 5 resources that will save you 100 hours:\n\n1. The ultimate starter framework\n2. The #1 automation workflow\n3. The data tracker everyone overlooks\n4. The community where top experts hang out\n5. My favorite free cheat-sheet\n\nDrop a 'Send' below and I'll DM you the direct links.`
            },
            {
                pillar: "Discussion Trigger",
                angle: "Audience Poll / Question",
                body: `If you could only use ONE tool or framework for ${topic} for the rest of this year...\n\nWhich one are you picking and why?\n\nReplying to everyone below 👇`
            }
        ];

        ideasList.innerHTML = templates.map((item, idx) => `
            <div class="ttigIdeaCard">
                <div class="ttigIdeaMeta">
                    <span class="ttigIdeaPillar">${item.pillar}</span>
                    <span class="ttigIdeaAngle">${item.angle}</span>
                </div>
                <div class="ttigIdeaBody" id="ttigBody_${idx}">${item.body}</div>
                <button type="button" class="ttigCopyBtn" onclick="copyTweetIdea(this, 'ttigBody_${idx}')">
                    <i class="far fa-copy"></i> Copy Tweet Prompt
                </button>
            </div>
        `).join('');
    }

    window.copyTweetIdea = function(btn, targetId) {
        const text = document.getElementById(targetId).textContent;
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

    generateBtn.addEventListener('click', generateIdeas);
    topicInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') generateIdeas();
    });

    generateIdeas();
});
</script>
@endpush
@endsection
