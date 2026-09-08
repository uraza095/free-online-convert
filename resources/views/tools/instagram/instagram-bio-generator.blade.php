@extends('layouts.app', ['title' => 'Instagram Bio Generator - Aesthetic, Business & Cool Profile Bios', 'platforms' => $platforms])

@section('content')
<style>
    .ibgWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ibgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ibgBadge {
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
    .ibgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ibgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ibgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .ibgLayout {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 24px;
    }
    @media(max-width: 860px) {
        .ibgLayout { grid-template-columns: 1fr; }
    }

    .ibgGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .ibgGrid { grid-template-columns: 1fr; }
    }
    .ibgGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ibgGroupFull {
        grid-column: 1 / -1;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ibgLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .ibgInput, .ibgSelect {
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
    .ibgInput:focus, .ibgSelect:focus {
        border-color: #e1306c;
        box-shadow: 0 0 0 3px rgba(225,48,108,0.15);
    }
    .ibgBtn {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #e1306c 0%, #833ab4 50%, #405de6 100%);
        color: #ffffff;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    .ibgBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(225,48,108,0.25);
    }

    /* Live Profile Mockup */
    .ibgProfileMock {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
    }
    .ibgMockTop {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
    }
    .ibgMockAvatar {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: linear-gradient(135deg, #f59e0b 0%, #e1306c 50%, #833ab4 100%);
        padding: 2.5px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .ibgMockAvatarInner {
        width: 100%;
        height: 100%;
        background: #f1f5f9;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: #94a3b8;
    }
    .ibgMockStats {
        display: flex;
        gap: 16px;
        text-align: center;
    }
    .ibgMockStatNum {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
    }
    .ibgMockStatLabel {
        font-size: 11px;
        color: #64748b;
    }
    .ibgMockName {
        font-size: 13.5px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 2px;
    }
    .ibgMockCategory {
        font-size: 11.5px;
        color: #94a3b8;
        margin-bottom: 6px;
    }
    .ibgMockBioText {
        font-size: 13px;
        line-height: 1.45;
        color: #0f172a;
        white-space: pre-line;
        margin-bottom: 12px;
    }
    .ibgMockLink {
        font-size: 12px;
        color: #00376b;
        font-weight: 700;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    /* Output Bios List */
    .ibgResultsList {
        display: flex;
        flex-direction: column;
        gap: 16px;
        margin-top: 24px;
    }
    .ibgBioCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 18px;
        transition: all 0.2s;
    }
    .ibgBioCard:hover {
        background: #fff;
        border-color: #e1306c;
        box-shadow: 0 4px 14px rgba(225,48,108,0.08);
    }
    .ibgBioHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    .ibgBioStyleBadge {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        color: #e1306c;
        background: #fff1f2;
        padding: 3px 8px;
        border-radius: 6px;
    }
    .ibgCharCount {
        font-size: 11px;
        color: #64748b;
        font-weight: 600;
    }
    .ibgBioText {
        font-size: 14px;
        line-height: 1.5;
        color: #0f172a;
        white-space: pre-line;
        margin-bottom: 12px;
    }
    .ibgActionRow {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
    }
    .ibgSmallBtn {
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        border: 1px solid #cbd5e1;
        background: #fff;
        color: #334155;
        transition: all 0.15s;
    }
    .ibgSmallBtnPrimary {
        background: #e1306c;
        color: #fff;
        border-color: #e1306c;
    }
    .ibgSmallBtnPrimary:hover {
        background: #be185d;
    }

    .ibgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .ibgGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ibgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ibgWrap">
    <div class="ibgHeader">
        <div class="ibgBadge"><i class="fa-brands fa-instagram"></i> 150-Character Profile Bio Optimizer</div>
        <h1 class="ibgTitle">Instagram Bio Generator</h1>
        <p class="ibgSub">Create clean, aesthetic, stylish, or high-converting business Instagram bios perfectly structured within the 150-character limit.</p>
    </div>

    <div class="ibgCard">
        <div class="ibgLayout">
            <!-- Left Input Controls -->
            <div>
                <div class="ibgGrid">
                    <div class="ibgGroup">
                        <label class="ibgLabel">Your Name or Brand</label>
                        <input type="text" id="ibgName" class="ibgInput" placeholder="e.g. Maya Lin" value="Maya Lin">
                    </div>

                    <div class="ibgGroup">
                        <label class="ibgLabel">Niche / Profession</label>
                        <input type="text" id="ibgNiche" class="ibgInput" placeholder="e.g. Travel & Lifestyle Creator" value="Travel & Lifestyle Creator">
                    </div>

                    <div class="ibgGroupFull">
                        <label class="ibgLabel">Keywords / What You Do</label>
                        <input type="text" id="ibgKeywords" class="ibgInput" placeholder="e.g. Solo travel hacks, budget adventures, coffee lover" value="Chasing sunsets across 30+ countries &bull; Budget solo travel tips">
                    </div>

                    <div class="ibgGroup">
                        <label class="ibgLabel">Call-To-Action (CTA)</label>
                        <input type="text" id="ibgCta" class="ibgInput" placeholder="e.g. Free Travel Guide below 👇" value="Free Travel Guides & Itineraries 👇">
                    </div>

                    <div class="ibgGroup">
                        <label class="ibgLabel">Profile Category Tag</label>
                        <select id="ibgCategory" class="ibgSelect">
                            <option value="Digital Creator" selected>Digital Creator</option>
                            <option value="Personal Blog">Personal Blog</option>
                            <option value="Entrepreneur">Entrepreneur</option>
                            <option value="Photographer">Photographer</option>
                            <option value="Fitness Trainer">Fitness Trainer</option>
                        </select>
                    </div>
                </div>

                <button id="ibgGenBtn" class="ibgBtn">
                    <i class="fas fa-wand-magic-sparkles"></i> Generate Instagram Bios
                </button>
            </div>

            <!-- Right Live Instagram Profile Simulator -->
            <div>
                <div class="ibgProfileMock">
                    <div class="ibgMockTop">
                        <div class="ibgMockAvatar">
                            <div class="ibgMockAvatarInner"><i class="fas fa-user"></i></div>
                        </div>
                        <div class="ibgMockStats">
                            <div>
                                <div class="ibgMockStatNum">248</div>
                                <div class="ibgMockStatLabel">posts</div>
                            </div>
                            <div>
                                <div class="ibgMockStatNum">48.2K</div>
                                <div class="ibgMockStatLabel">followers</div>
                            </div>
                            <div>
                                <div class="ibgMockStatNum">412</div>
                                <div class="ibgMockStatLabel">following</div>
                            </div>
                        </div>
                    </div>

                    <div id="ibgMockName" class="ibgMockName">Maya Lin</div>
                    <div id="ibgMockCat" class="ibgMockCategory">Digital Creator</div>
                    <div id="ibgMockBio" class="ibgMockBioText">📍 30+ countries & counting ✈️
🌿 Mindful travel & aesthetic spaces
✨ Sharing hidden gems daily
👇 Free Itineraries & Presets</div>
                    <a href="javascript:void(0)" class="ibgMockLink"><i class="fas fa-link"></i> linktr.ee/mayalin</a>
                </div>
            </div>
        </div>

        <!-- Output Variations List -->
        <div class="ibgResultsList" id="ibgResultsList">
            <!-- Populated via JS -->
        </div>

        <div class="ibgGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #e1306c;"></i> 4 Elements of a High-Converting Instagram Bio</h4>
            <ul class="ibgGuideList">
                <li><strong>Clear Value Proposition (Line 1):</strong> Instantly tell new profile visitors what they will learn or gain by following you.</li>
                <li><strong>Social Proof or Authority (Line 2):</strong> Add credible stats (e.g. <em>Featured on Forbes</em>, <em>30+ countries</em>, or <em>Helping 10k+ creators</em>).</li>
                <li><strong>Personality Emoji Markers:</strong> Use clean 1-emoji bullet points to structure each line for effortless readability.</li>
                <li><strong>Direct Link CTA (Line 4):</strong> Always direct attention toward the clickable link at the bottom of your bio.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.getElementById('ibgName');
    const nicheInput = document.getElementById('ibgNiche');
    const keywordsInput = document.getElementById('ibgKeywords');
    const ctaInput = document.getElementById('ibgCta');
    const categorySelect = document.getElementById('ibgCategory');
    const genBtn = document.getElementById('ibgGenBtn');
    const resultsContainer = document.getElementById('ibgResultsList');

    const mockName = document.getElementById('ibgMockName');
    const mockCat = document.getElementById('ibgMockCat');
    const mockBio = document.getElementById('ibgMockBio');

    function generateBios() {
        const name = nameInput.value.trim() || 'Your Name';
        const niche = nicheInput.value.trim() || 'Content Creator';
        const keywords = keywordsInput.value.trim() || 'Sharing daily inspiration & tips';
        const cta = ctaInput.value.trim() || 'Tap link below 👇';
        const category = categorySelect.value;

        mockName.textContent = name;
        mockCat.textContent = category;

        const variations = [
            {
                style: "Aesthetic & Clean (Structured)",
                text: `🕊️ ${niche}\n✨ ${keywords}\n📍 Creating with purpose\n👇 ${cta}`
            },
            {
                style: "Authority & Business Creator",
                text: `🚀 ${niche}\n📈 ${keywords}\n💌 Collabs: ${name.toLowerCase().replace(/ /g, '')}@gmail.com\n👇 ${cta}`
            },
            {
                style: "Minimalist & Modern 1-Liner",
                text: `${niche} ✦ ${keywords} ✦ ${cta}`
            },
            {
                style: "Fun & Relatable Vibe",
                text: `Just a ${niche.toLowerCase()} living life in color 🎨\n☕ Powered by iced coffee & ${keywords.toLowerCase()}\n👇 Check out my latest work`
            }
        ];

        mockBio.textContent = variations[0].text;

        resultsContainer.innerHTML = variations.map((item, idx) => {
            const charLen = item.text.length;
            const isOverLimit = charLen > 150;
            return `
                <div class="ibgBioCard">
                    <div class="ibgBioHeader">
                        <span class="ibgBioStyleBadge">${item.style}</span>
                        <span class="ibgCharCount" style="color: ${isOverLimit ? '#ef4444' : '#64748b'};">${charLen}/150 Characters ${isOverLimit ? '(Over Limit)' : '✅'}</span>
                    </div>
                    <div class="ibgBioText" id="bioText_${idx}">${item.text}</div>
                    <div class="ibgActionRow">
                        <button class="ibgSmallBtn" onclick="previewBio(${idx})"><i class="fas fa-eye"></i> Preview</button>
                        <button class="ibgSmallBtn ibgSmallBtnPrimary" onclick="copyBioText(this, 'bioText_${idx}')"><i class="fas fa-copy"></i> Copy Bio</button>
                    </div>
                </div>
            `;
        }).join('');

        window.currentBios = variations;
    }

    window.previewBio = function(idx) {
        if (window.currentBios && window.currentBios[idx]) {
            mockBio.textContent = window.currentBios[idx].text;
        }
    };

    window.copyBioText = function(btn, textId) {
        const text = document.getElementById(textId).textContent;
        navigator.clipboard.writeText(text).then(() => {
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => btn.innerHTML = orig, 2000);
        });
    };

    genBtn.addEventListener('click', generateBios);
    nameInput.addEventListener('input', () => { mockName.textContent = nameInput.value || 'Your Name'; });
    categorySelect.addEventListener('change', () => { mockCat.textContent = categorySelect.value; });

    generateBios();
});
</script>
@endpush
@endsection
