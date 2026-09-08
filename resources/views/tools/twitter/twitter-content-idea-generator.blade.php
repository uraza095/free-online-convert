@extends('layouts.app', ['title' => 'Twitter (X) Content Idea Generator - Viral Tweet & Thread Ideas', 'platforms' => $platforms])

@section('content')
<style>
    .tciWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .tciHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .tciBadge {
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
    .tciTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .tciSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .tciCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .tciGridInputs {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .tciGridInputs { grid-template-columns: 1fr; }
    }
    .tciGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .tciLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .tciInput, .tciSelect {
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
    .tciInput:focus, .tciSelect:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }
    .tciBtn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 14px 20px;
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        color: #fff;
        font-size: 15px;
        font-weight: 700;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.2s;
    }
    .tciBtn:hover {
        background: #0284c7;
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(2, 132, 199, 0.25);
    }

    /* Idea Cards Grid */
    .tciResults {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-top: 24px;
    }
    @media(max-width: 768px) {
        .tciResults { grid-template-columns: 1fr; }
    }
    .tciIdeaCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: all 0.15s;
    }
    .tciIdeaCard:hover {
        border-color: #0284c7;
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.06);
    }
    .tciIdeaHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }
    .tciIdeaPillar {
        font-size: 11px;
        font-weight: 800;
        color: #0284c7;
        background: rgba(2, 132, 199, 0.1);
        padding: 3px 8px;
        border-radius: 99px;
        text-transform: uppercase;
    }
    .tciIdeaTitle {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 6px;
        line-height: 1.35;
    }
    .tciIdeaDesc {
        font-size: 13px;
        color: #475569;
        line-height: 1.5;
        margin-bottom: 14px;
    }
    .tciIdeaFooter {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #e2e8f0;
        padding-top: 10px;
    }
    .tciIdeaFormat {
        font-size: 12px;
        font-weight: 700;
        color: #16a34a;
    }
    .tciCopyBtn {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        padding: 5px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        color: #475569;
        cursor: pointer;
        transition: all 0.15s;
    }
    .tciCopyBtn:hover {
        background: #0284c7;
        border-color: #0284c7;
        color: #fff;
    }

    .tciGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .tciGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .tciGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="tciWrap">
    <div class="tciHeader">
        <div class="tciBadge"><i class="fab fa-x-twitter"></i> 30-Day Viral Content Engine</div>
        <h1 class="tciTitle">Twitter Content Idea Generator</h1>
        <p class="tciSub">Never run out of tweet ideas. Generate viral concepts across 4 key pillars: Authority Masterclasses, Build-in-Public Metrics, Contrarian Debates, and High-Value Frameworks.</p>
    </div>

    <div class="tciCard">
        <div class="tciGridInputs">
            <div class="tciGroup">
                <label class="tciLabel">Niche / Topic / Focus Area</label>
                <input type="text" id="tciNiche" class="tciInput" placeholder="e.g. AI Prompt Engineering & Automations">
            </div>

            <div class="tciGroup">
                <label class="tciLabel">Target Audience</label>
                <input type="text" id="tciAudience" class="tciInput" placeholder="e.g. Founders, Devs, Marketers">
            </div>

            <div class="tciGroup">
                <label class="tciLabel">Content Pillar Filter</label>
                <select id="tciPillar" class="tciSelect">
                    <option value="all" selected>All 4 Content Pillars</option>
                    <option value="authority">🏛️ Authority & Playbooks</option>
                    <option value="bip">📈 Build in Public / Proof</option>
                    <option value="debate">🔥 Contrarian & Debate</option>
                    <option value="curation">🎁 Tool & Resource Curation</option>
                </select>
            </div>
        </div>

        <button type="button" class="tciBtn" id="tciSubmitBtn">
            <i class="fas fa-lightbulb"></i> Generate Endless Tweet Ideas
        </button>

        <div class="tciResults" id="tciResultsContainer">
            <!-- Populated via JS -->
        </div>

        <div class="tciGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> The 4-Pillar Content Formula for Fast Twitter Growth</h4>
            <ul class="tciGuideList">
                <li><strong>1. Authority (40%):</strong> Educational masterclasses and step-by-step guides that get bookmarked.</li>
                <li><strong>2. Build in Public (25%):</strong> Transparent wins, metrics, mistakes, and behind-the-scenes lessons that build human trust.</li>
                <li><strong>3. Contrarian / Opinion (20%):</strong> Hot takes that spark replies, quotes, and healthy debates.</li>
                <li><strong>4. Curated Value (15%):</strong> Curated tool stacks, cheat sheets, and templates that drive retweets.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const nicheInput = document.getElementById('tciNiche');
    const audienceInput = document.getElementById('tciAudience');
    const pillarSelect = document.getElementById('tciPillar');
    const btn = document.getElementById('tciSubmitBtn');
    const container = document.getElementById('tciResultsContainer');

    const ideaLibrary = [
        {
            pillar: "authority",
            badge: "Authority Masterclass",
            format: "🧵 7-Tweet Thread",
            getTitle: (n, a) => `The 0-to-1 Step-by-Step Blueprint for ${n}`,
            getDesc: (n, a) => `Break down the exact process for mastering ${n} without wasting 6 months on rookie mistakes. Outline top tools and workflows.`
        },
        {
            pillar: "bip",
            badge: "Build In Public / Proof",
            format: "📊 Single Tweet + Image",
            getTitle: (n, a) => `3 Costly Mistakes I Made When Starting ${n}`,
            getDesc: (n, a) => `Share vulnerable metrics, lost time, or wasted money with the exact lessons learned to help ${a} avoid identical traps.`
        },
        {
            pillar: "debate",
            badge: "Contrarian / Debate",
            format: "⚡ Short Punchy Tweet",
            getTitle: (n, a) => `Why 90% of Advice on ${n} is Dangerously Wrong`,
            getDesc: (n, a) => `Call out an outdated industry best practice that everyone blindly repeats, and present the counter-intuitive truth.`
        },
        {
            pillar: "curation",
            badge: "Curated Resource",
            format: "🧵 5-Tweet Listicle",
            getTitle: (n, a) => `Top 7 Free Tools for ${n} That Save 10+ Hours/Week`,
            getDesc: (n, a) => `Curate lesser-known, high-utility websites and extensions that high-performing ${a} use daily.`
        },
        {
            pillar: "authority",
            badge: "Authority Teardown",
            format: "🧵 Case Study Thread",
            getTitle: (n, a) => `How Top 1% Leaders Dominate ${n}`,
            getDesc: (n, a) => `Reverse-engineer a famous industry leader or company's execution strategy with clear actionable frameworks.`
        },
        {
            pillar: "debate",
            badge: "Harsh Reality",
            format: "⚡ One-Liner / Quote",
            getTitle: (n, a) => `The Uncomfortable Truth About Winning at ${n}`,
            getDesc: (n, a) => `Focus on consistency vs hacks. Challenge ${a} to stop looking for shortcuts and master the core loop.`
        }
    ];

    function renderIdeas() {
        const n = nicheInput.value.trim() || 'AI workflow automation';
        const a = audienceInput.value.trim() || 'founders';
        const p = pillarSelect.value;

        const filtered = ideaLibrary.filter(item => p === 'all' || item.pillar === p);

        container.innerHTML = filtered.map(item => {
            const title = item.getTitle(n, a);
            const desc = item.getDesc(n, a);
            const copyContent = `${title}\n\nConcept: ${desc}\nFormat: ${item.format}`;

            return `
                <div class="tciIdeaCard">
                    <div>
                        <div class="tciIdeaHeader">
                            <span class="tciIdeaPillar">${item.badge}</span>
                        </div>
                        <div class="tciIdeaTitle">${title}</div>
                        <div class="tciIdeaDesc">${desc}</div>
                    </div>
                    <div class="tciIdeaFooter">
                        <span class="tciIdeaFormat"><i class="fas fa-layer-group"></i> ${item.format}</span>
                        <button type="button" class="tciCopyBtn" onclick="copyIdeaText(this, \`${encodeURIComponent(copyContent)}\`)">
                            <i class="far fa-copy"></i> Copy Prompt
                        </button>
                    </div>
                </div>
            `;
        }).join('');
    }

    window.copyIdeaText = function(btn, encodedStr) {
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

    pillarSelect.addEventListener('change', renderIdeas);
    btn.addEventListener('click', renderIdeas);
    renderIdeas();
});
</script>
@endpush
@endsection
