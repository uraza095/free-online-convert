@extends('layouts.app', ['title' => 'Twitter (X) Bio Generator - 160-Character Profile Bio Architect', 'platforms' => $platforms])

@section('content')
<style>
    .tbgWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .tbgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .tbgBadge {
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
    .tbgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .tbgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .tbgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .tbgGridInputs {
        display: grid;
        grid-template-columns: 1.5fr 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .tbgGridInputs { grid-template-columns: 1fr; }
    }
    .tbgGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .tbgLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .tbgInput, .tbgSelect {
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
    .tbgInput:focus, .tbgSelect:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }
    .tbgBtn {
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
    .tbgBtn:hover {
        background: #0284c7;
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(2, 132, 199, 0.25);
    }

    /* Results */
    .tbgResults {
        display: flex;
        flex-direction: column;
        gap: 18px;
        margin-top: 24px;
    }
    .tbgBioCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        transition: all 0.15s;
    }
    .tbgBioCard:hover {
        border-color: #0284c7;
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.06);
    }
    .tbgBioHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }
    .tbgBioType {
        font-size: 12.5px;
        font-weight: 800;
        color: #0284c7;
        text-transform: uppercase;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .tbgBioContent {
        font-size: 14.5px;
        color: #0f172a;
        line-height: 1.5;
        white-space: pre-line;
        margin-bottom: 12px;
        font-weight: 500;
    }
    .tbgBioFooter {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #e2e8f0;
        padding-top: 10px;
    }
    .tbgBioChars {
        font-size: 12px;
        font-weight: 700;
        color: #16a34a;
    }
    .tbgCopyBtn {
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
    .tbgCopyBtn:hover {
        background: #0284c7;
        border-color: #0284c7;
        color: #fff;
    }

    .tbgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .tbgGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .tbgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="tbgWrap">
    <div class="tbgHeader">
        <div class="tbgBadge"><i class="fab fa-x-twitter"></i> 160-Character Bio Converter</div>
        <h1 class="tbgTitle">Twitter Bio Generator</h1>
        <p class="tbgSub">Create high-converting Twitter (X) bios that turn profile visitors into followers, formatted strictly within X's 160-character limit.</p>
    </div>

    <div class="tbgCard">
        <div class="tbgGridInputs">
            <div class="tbgGroup">
                <label class="tbgLabel">What You Do / Core Value</label>
                <input type="text" id="tbgRole" class="tbgInput" placeholder="e.g. Building AI tools for creators • Sharing SaaS growth lessons">
            </div>

            <div class="tbgGroup">
                <label class="tbgLabel">Key Proof / Credibility</label>
                <input type="text" id="tbgProof" class="tbgInput" placeholder="e.g. $50k MRR • Ex-Google • 100k audience">
            </div>

            <div class="tbgGroup">
                <label class="tbgLabel">Call To Action (CTA)</label>
                <input type="text" id="tbgCta" class="tbgInput" placeholder="e.g. Free newsletter below 👇">
            </div>
        </div>

        <button type="button" class="tbgBtn" id="tbgSubmitBtn">
            <i class="fas fa-sparkles"></i> Generate High-Converting Bios
        </button>

        <div class="tbgResults" id="tbgResultsContainer">
            <!-- Populated via JS -->
        </div>

        <div class="tbgGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> Anatomy of a High-Converting X Profile Bio</h4>
            <ul class="tbgGuideList">
                <li><strong>Strict 160-Character Limit:</strong> Bios longer than 160 characters will be rejected by Twitter Studio.</li>
                <li><strong>The 3-Second Rule:</strong> A visitor decides whether to follow in 3 seconds. Clearly answer: <em>1) Who you are, 2) What you tweet about, 3) Why they should trust you.</em></li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const roleInput = document.getElementById('tbgRole');
    const proofInput = document.getElementById('tbgProof');
    const ctaInput = document.getElementById('tbgCta');
    const btn = document.getElementById('tbgSubmitBtn');
    const container = document.getElementById('tbgResultsContainer');

    const bioStyles = [
        {
            type: "🚀 Founder / Build In Public",
            icon: "fa-hammer",
            getBio: (r, p, c) => `Building the future of ${r}.\n📈 ${p}\nSharing daily lessons & growth metrics.\n👇 ${c}`
        },
        {
            type: "🏛️ Industry & Niche Authority",
            icon: "fa-certificate",
            getBio: (r, p, c) => `${r} | ${p}.\nI distill complex strategies into actionable threads.\n👉 ${c}`
        },
        {
            type: "🎯 Bullet-Point Minimalist",
            icon: "fa-list-check",
            getBio: (r, p, c) => `• ${r}\n• ${p}\n• Daily insights on tech & scale\n🔗 ${c}`
        },
        {
            type: "🔥 Bold & Direct Visionary",
            icon: "fa-bolt",
            getBio: (r, p, c) => `Obsessed with ${r}. ${p}.\nFollow along as I break down how the top 1% win.\n${c}`
        }
    ];

    function renderBios() {
        const r = roleInput.value.trim() || 'AI software for creators';
        const p = proofInput.value.trim() || 'Bootstrapped to $25k MRR';
        const c = ctaInput.value.trim() || 'Read weekly alpha 👇';

        container.innerHTML = bioStyles.map(s => {
            let bioText = s.getBio(r, p, c);
            // Truncate if exceeds 160
            if (bioText.length > 160) {
                bioText = bioText.substring(0, 157) + '...';
            }

            return `
                <div class="tbgBioCard">
                    <div class="tbgBioHeader">
                        <div class="tbgBioType"><i class="fas ${s.icon}"></i> ${s.type}</div>
                        <button type="button" class="tbgCopyBtn" onclick="copyBioText(this, \`${encodeURIComponent(bioText)}\`)">
                            <i class="far fa-copy"></i> Copy Bio
                        </button>
                    </div>
                    <div class="tbgBioContent">${bioText}</div>
                    <div class="tbgBioFooter">
                        <span class="tbgBioChars"><i class="fas fa-check-circle"></i> ${bioText.length}/160 Chars (Compliant)</span>
                        <span style="font-size: 11.5px; color: #64748b;">Optimized for x.com profile</span>
                    </div>
                </div>
            `;
        }).join('');
    }

    window.copyBioText = function(btn, encodedStr) {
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

    btn.addEventListener('click', renderBios);
    renderBios();
});
</script>
@endpush
@endsection
