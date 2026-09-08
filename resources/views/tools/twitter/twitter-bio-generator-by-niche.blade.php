@extends('layouts.app', ['title' => 'Twitter (X) Bio Generator by Niche - Tailored Profile Bios', 'platforms' => $platforms])

@section('content')
<style>
    .tbgnWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .tbgnHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .tbgnBadge {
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
    .tbgnTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .tbgnSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .tbgnCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .tbgnGridInputs {
        display: grid;
        grid-template-columns: 1fr 1.5fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .tbgnGridInputs { grid-template-columns: 1fr; }
    }
    .tbgnGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .tbgnLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .tbgnInput, .tbgnSelect {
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
    .tbgnInput:focus, .tbgnSelect:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }
    .tbgnBtn {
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
    .tbgnBtn:hover {
        background: #0284c7;
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(2, 132, 199, 0.25);
    }

    /* Results */
    .tbgnResults {
        display: flex;
        flex-direction: column;
        gap: 18px;
        margin-top: 24px;
    }
    .tbgnBioCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        transition: all 0.15s;
    }
    .tbgnBioCard:hover {
        border-color: #0284c7;
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.06);
    }
    .tbgnBioHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }
    .tbgnBioType {
        font-size: 12.5px;
        font-weight: 800;
        color: #0284c7;
        text-transform: uppercase;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .tbgnBioContent {
        font-size: 14.5px;
        color: #0f172a;
        line-height: 1.5;
        white-space: pre-line;
        margin-bottom: 12px;
        font-weight: 500;
    }
    .tbgnBioFooter {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #e2e8f0;
        padding-top: 10px;
    }
    .tbgnBioChars {
        font-size: 12px;
        font-weight: 700;
        color: #16a34a;
    }
    .tbgnCopyBtn {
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
    .tbgnCopyBtn:hover {
        background: #0284c7;
        border-color: #0284c7;
        color: #fff;
    }

    .tbgnGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .tbgnGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .tbgnGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="tbgnWrap">
    <div class="tbgnHeader">
        <div class="tbgnBadge"><i class="fab fa-x-twitter"></i> Niche-Targeted Twitter Bio Engine</div>
        <h1 class="tbgnTitle">Twitter Bio Generator by Niche</h1>
        <p class="tbgnSub">Generate industry-specific, authoritative Twitter (X) profile bios tailored for AI Tech, SaaS Founders, Crypto/Web3, Growth Marketing, Finance, and Creators.</p>
    </div>

    <div class="tbgnCard">
        <div class="tbgnGridInputs">
            <div class="tbgnGroup">
                <label class="tbgnLabel">Select Your Specific Niche</label>
                <select id="tbgnNicheSelect" class="tbgnSelect">
                    <option value="ai" selected>🤖 AI, ML & Deep Tech</option>
                    <option value="saas">🚀 SaaS & Startup Founder</option>
                    <option value="crypto">🌐 Crypto, DeFi & Web3</option>
                    <option value="marketing">📈 Growth Marketing & SEO</option>
                    <option value="finance">💰 Finance, Wealth & Stocks</option>
                    <option value="creator">🎬 Content Creator & Media</option>
                    <option value="ecom">📦 E-Commerce & DTC</option>
                </select>
            </div>

            <div class="tbgnGroup">
                <label class="tbgnLabel">Your Project / Title / Topic</label>
                <input type="text" id="tbgnTopic" class="tbgnInput" placeholder="e.g. Founder at @TaskAI • Automating enterprise workflows">
            </div>

            <div class="tbgnGroup">
                <label class="tbgnLabel">Social Proof / Credibility</label>
                <input type="text" id="tbgnProof" class="tbgnInput" placeholder="e.g. $100k ARR • 10M+ views • Ex-Meta">
            </div>
        </div>

        <button type="button" class="tbgnBtn" id="tbgnSubmitBtn">
            <i class="fas fa-sparkles"></i> Generate Niche-Specific Bios
        </button>

        <div class="tbgnResults" id="tbgnResultsContainer">
            <!-- Populated via JS -->
        </div>

        <div class="tbgnGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> Niche Positioning Strategy on Twitter (X)</h4>
            <ul class="tbgnGuideList">
                <li><strong>Niche Keywords in Bios Boost Search Visibility:</strong> The X search engine indexes bios for search queries. Including high-intent terms like <em>"AI Tools", "SaaS Founder", or "Growth Marketing"</em> ensures your profile ranks when users search for experts in your field.</li>
                <li><strong>Tagging Your Primary Project (@handle):</strong> Always @mention your company, newsletter, or startup in your bio to drive qualified referral traffic directly from your profile header.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const nicheSelect = document.getElementById('tbgnNicheSelect');
    const topicInput = document.getElementById('tbgnTopic');
    const proofInput = document.getElementById('tbgnProof');
    const btn = document.getElementById('tbgnSubmitBtn');
    const container = document.getElementById('tbgnResultsContainer');

    const nicheTemplates = {
        ai: [
            { title: "AI Practitioner & Builder", getBio: (t, p) => `🧠 Exploring LLMs & applied AI.\n🛠️ ${t}\n📊 ${p}\nSharing daily AI workflows & code breakdowns 👇` },
            { title: "AI Thought Leader / Alpha", getBio: (t, p) => `AI is moving fast. I break down what matters.\n${t} | ${p}\nActionable threads 3x/week 🤖` },
            { title: "Bullet-Point AI Architect", getBio: (t, p) => `• ${t}\n• ${p}\n• Daily LLM prompts & architecture\n🔗 Free AI tool library below:` }
        ],
        saas: [
            { title: "Build In Public SaaS Founder", getBio: (t, p) => `🚀 Building ${t}\n📈 ${p}\nDocumenting product-market fit, mistakes & scale.\nFollow the journey 👇` },
            { title: "Indie Hacker / Bootstrapper", getBio: (t, p) => `Solo dev building profitable software.\n${t} | ${p}\nZero fluff. Just revenue & code transparently.` },
            { title: "B2B SaaS Operator", getBio: (t, p) => `Scaling ${t}.\n${p}.\nWriting on B2B sales, churn reduction & retention metrics.` }
        ],
        crypto: [
            { title: "Web3 & DeFi Analyst", getBio: (t, p) => `🌐 On-chain data & protocol breakdowns.\n${t}\n${p}\nUnbiased alpha & ecosystem research 👇` },
            { title: "Crypto Founder / Core Dev", getBio: (t, p) => `Building the decentralized future at ${t}.\n${p}\nSolidity • Zero-Knowledge • Tokenomics.` },
            { title: "Daily Market Alpha", getBio: (t, p) => `Macro cycle analysis & yield strategies.\n${t} | ${p}\nTweets are research, not financial advice 📈` }
        ],
        marketing: [
            { title: "Growth & Demand Gen Expert", getBio: (t, p) => `Acquiring customers profitably.\n${t}\n📊 ${p}\nDeconstructing viral funnels & CAC payback periods 👇` },
            { title: "SEO & Content Strategist", getBio: (t, p) => `Helping brands rank #1 on Google & AI search.\n${t} | ${p}\nCase studies & free playbooks below:` },
            { title: "Direct-Response Copywriter", getBio: (t, p) => `Words that convert visitors into revenue.\n${t}\n${p}\nSteal my high-converting templates 👇` }
        ],
        finance: [
            { title: "Value Investor & Market Analyst", getBio: (t, p) => `Long-term investing & wealth compounding.\n${t}\n${p}\nClear financial models & company teardowns 👇` },
            { title: "Personal Finance & FIRE Guide", getBio: (t, p) => `Mastering money so work becomes optional.\n${t} | ${p}\nActionable frameworks for financial independence.` },
            { title: "Macro & Dividend Strategist", getBio: (t, p) => `• Cash flow investing\n• ${t}\n• ${p}\nWeekly market breakdown below 📉` }
        ],
        creator: [
            { title: "Digital Media Entrepreneur", getBio: (t, p) => `🎬 Creating content that scales businesses.\n${t}\n📈 ${p}\nDocumenting creator economy insights 👇` },
            { title: "Audience Monetization Strategist", getBio: (t, p) => `Turn attention into a recurring business.\n${t} | ${p}\nWeekly breakdown on newsletter growth & sponsorships.` },
            { title: "Visual Storyteller", getBio: (t, p) => `Filmmaking & video retention breakdowns.\n${t}\n${p}\nWatch my latest project below 🎥` }
        ],
        ecom: [
            { title: "DTC Brand Builder", getBio: (t, p) => `📦 Scaling physical products online.\n${t}\n${p}\nWriting about supply chain, ads & customer LTV 👇` },
            { title: "E-Commerce Media Buyer", getBio: (t, p) => `Managing profitable ad spend for 8-figure brands.\n${t} | ${p}\nCreative testing frameworks & scale tactics.` },
            { title: "Shopify Operator", getBio: (t, p) => `• ${t}\n• ${p}\n• CRO & retention teardowns\nFree audit checklist below 🛒` }
        ]
    };

    function generateNicheBios() {
        const niche = nicheSelect.value || 'ai';
        const topic = topicInput.value.trim() || 'Building software products';
        const proof = proofInput.value.trim() || '$50k ARR • Ex-Tech';

        const list = nicheTemplates[niche] || nicheTemplates.ai;

        container.innerHTML = list.map(item => {
            let bioText = item.getBio(topic, proof);
            if (bioText.length > 160) {
                bioText = bioText.substring(0, 157) + '...';
            }

            return `
                <div class="tbgnBioCard">
                    <div class="tbgnBioHeader">
                        <div class="tbgnBioType"><i class="fas fa-tag"></i> ${item.title}</div>
                        <button type="button" class="tbgnCopyBtn" onclick="copyNicheBio(this, \`${encodeURIComponent(bioText)}\`)">
                            <i class="far fa-copy"></i> Copy Bio
                        </button>
                    </div>
                    <div class="tbgnBioContent">${bioText}</div>
                    <div class="tbgnBioFooter">
                        <span class="tbgnBioChars"><i class="fas fa-check-circle"></i> ${bioText.length}/160 Chars (Compliant)</span>
                        <span style="font-size: 11.5px; color: #64748b;">Optimized for x.com search</span>
                    </div>
                </div>
            `;
        }).join('');
    }

    window.copyNicheBio = function(btn, encodedStr) {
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

    nicheSelect.addEventListener('change', generateNicheBios);
    btn.addEventListener('click', generateNicheBios);

    generateNicheBios();
});
</script>
@endpush
@endsection
