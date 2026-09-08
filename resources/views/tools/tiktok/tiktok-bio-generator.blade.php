@extends('layouts.app', ['title' => 'TikTok Bio Generator - Catchy, Aesthetic & High-Converting Bios', 'platforms' => $platforms])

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
        background: linear-gradient(135deg, rgba(236,72,153,0.12) 0%, rgba(255,0,80,0.12) 100%);
        color: #db2777;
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

    .tbgLayout {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 24px;
    }
    @media(max-width: 860px) {
        .tbgLayout { grid-template-columns: 1fr; }
    }

    .tbgGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .tbgGrid { grid-template-columns: 1fr; }
    }
    .tbgGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .tbgGroupFull {
        grid-column: 1 / -1;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .tbgLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        display: flex;
        justify-content: space-between;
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
        border-color: #db2777;
        box-shadow: 0 0 0 3px rgba(219,39,119,0.15);
    }
    .tbgBtn {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #db2777 0%, #be185d 50%, #0f172a 100%);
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
    .tbgBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(219,39,119,0.25);
    }

    /* TikTok Profile Mockup Card */
    .tbgMockupCard {
        background: #0f172a;
        color: #fff;
        border-radius: 20px;
        padding: 24px;
        box-shadow: 0 12px 30px rgba(0,0,0,0.25);
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }
    .tbgAvatar {
        width: 76px;
        height: 76px;
        border-radius: 50%;
        background: linear-gradient(135deg, #f43f5e 0%, #ec4899 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        margin-bottom: 12px;
        border: 3px solid rgba(255,255,255,0.2);
    }
    .tbgMockUsername {
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 4px;
    }
    .tbgMockHandle {
        font-size: 13px;
        color: #94a3b8;
        margin-bottom: 16px;
    }
    .tbgMockStats {
        display: flex;
        justify-content: center;
        gap: 20px;
        width: 100%;
        padding-bottom: 16px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        margin-bottom: 16px;
    }
    .tbgMockStatVal {
        font-size: 15px;
        font-weight: 800;
    }
    .tbgMockStatLbl {
        font-size: 11px;
        color: #94a3b8;
    }
    .tbgMockBioText {
        font-size: 13.5px;
        line-height: 1.5;
        color: #f1f5f9;
        white-space: pre-line;
        margin-bottom: 16px;
        word-break: break-word;
    }
    .tbgMockLink {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #38bdf8;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }

    /* Generated Bios List */
    .tbgResultsList {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-top: 24px;
    }
    .tbgBioItem {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        transition: all 0.2s;
    }
    .tbgBioItem:hover {
        border-color: #db2777;
        background: #fff;
        box-shadow: 0 4px 12px rgba(219,39,119,0.06);
    }
    .tbgBioText {
        font-size: 14px;
        line-height: 1.5;
        color: #0f172a;
        white-space: pre-line;
    }
    .tbgBioMeta {
        font-size: 11px;
        color: #64748b;
        margin-top: 6px;
        font-weight: 600;
    }
    .tbgBioActions {
        display: flex;
        gap: 6px;
        flex-shrink: 0;
    }
    .tbgCopyBtn {
        padding: 8px 12px;
        background: #ffffff;
        color: #db2777;
        border: 1px solid #fbcfe8;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s;
    }
    .tbgCopyBtn:hover {
        background: #db2777;
        color: #fff;
    }
    .tbgPreviewBtn {
        padding: 8px 10px;
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 12px;
        cursor: pointer;
    }
    .tbgPreviewBtn:hover {
        background: #e2e8f0;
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
        <div class="tbgBadge"><i class="fas fa-signature"></i> Profile Optimization & Aesthetics</div>
        <h1 class="tbgTitle">TikTok Bio Generator</h1>
        <p class="tbgSub">Generate catchy, aesthetic, funny, or high-converting TikTok bios tailored to your niche within TikTok's 80-character profile limit.</p>
    </div>

    <div class="tbgCard">
        <div class="tbgLayout">
            <!-- Left Config Panel -->
            <div>
                <div class="tbgGrid">
                    <div class="tbgGroup">
                        <label class="tbgLabel">
                            <span><i class="fas fa-shapes"></i> Content Niche</span>
                        </label>
                        <select id="tbgNiche" class="tbgSelect">
                            <option value="Creator / Influencer" selected>Creator / Influencer</option>
                            <option value="Business & eCommerce">Business & eCommerce</option>
                            <option value="Fitness & Gym">Fitness & Gym</option>
                            <option value="Fashion & Aesthetics">Fashion & Aesthetics</option>
                            <option value="Food & Cooking">Food & Cooking</option>
                            <option value="Gaming & Tech">Gaming & Tech</option>
                            <option value="Humor & Memes">Humor & Memes</option>
                            <option value="Travel & Lifestyle">Travel & Lifestyle</option>
                        </select>
                    </div>

                    <div class="tbgGroup">
                        <label class="tbgLabel">
                            <span><i class="fas fa-wand-magic-sparkles"></i> Bio Tone / Style</span>
                        </label>
                        <select id="tbgTone" class="tbgSelect">
                            <option value="Aesthetic & Minimal" selected>Aesthetic & Minimal</option>
                            <option value="High-Converting / Business">High-Converting / Business</option>
                            <option value="Funny & Relatable">Funny & Relatable</option>
                            <option value="Short & Punchy">Short & Punchy</option>
                            <option value="Motivational / Bold">Motivational / Bold</option>
                        </select>
                    </div>

                    <div class="tbgGroupFull">
                        <label class="tbgLabel">
                            <span><i class="fas fa-pen"></i> What You Do / Key Hook (Keywords)</span>
                        </label>
                        <input type="text" id="tbgKeywords" class="tbgInput" placeholder="e.g. Daily recipes, video editing tips, gym motivation" value="TikTok growth tips & video editing hacks">
                    </div>

                    <div class="tbgGroupFull">
                        <label class="tbgLabel">
                            <span><i class="fas fa-bullhorn"></i> Call To Action (Optional)</span>
                        </label>
                        <input type="text" id="tbgCta" class="tbgInput" placeholder="e.g. Grab my free presets 👇" value="Free Creator Guide 👇">
                    </div>
                </div>

                <button id="tbgGenBtn" class="tbgBtn">
                    <i class="fas fa-sparkles"></i> Generate Aesthetic TikTok Bios
                </button>
            </div>

            <!-- Right Live Preview Mockup -->
            <div>
                <div class="tbgMockupCard">
                    <div class="tbgAvatar">✨</div>
                    <div class="tbgMockUsername">Creator Studio</div>
                    <div class="tbgMockHandle">@yourhandle</div>

                    <div class="tbgMockStats">
                        <div>
                            <div class="tbgMockStatVal">128</div>
                            <div class="tbgMockStatLbl">Following</div>
                        </div>
                        <div>
                            <div class="tbgMockStatVal">45.2K</div>
                            <div class="tbgMockStatLbl">Followers</div>
                        </div>
                        <div>
                            <div class="tbgMockStatVal">890K</div>
                            <div class="tbgMockStatLbl">Likes</div>
                        </div>
                    </div>

                    <div id="tbgLiveBio" class="tbgMockBioText">Daily TikTok growth hacks 🚀
Helping you hit 100k fast
Free Creator Guide 👇</div>

                    <a href="javascript:void(0)" class="tbgMockLink">
                        <i class="fas fa-link"></i> linktr.ee/yourlink
                    </a>
                </div>
            </div>
        </div>

        <!-- Generated Bios -->
        <div class="tbgResultsList" id="tbgResultsList">
            <!-- Populated via JS -->
        </div>

        <div class="tbgGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #db2777;"></i> 3 Rules for a Viral TikTok Bio</h4>
            <ul class="tbgGuideList">
                <li><strong>Respect the 80-Character Limit:</strong> TikTok strictly cuts off bios at 80 characters. Keep it clean with 2–3 line breaks.</li>
                <li><strong>Clear Value Hook:</strong> Answer why someone should tap "Follow" in less than 3 seconds (e.g. *Daily budget recipes* instead of *Food lover*).</li>
                <li><strong>Arrow to Your Link:</strong> Point down (👇) directly above your link in bio for higher conversion rates.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const nicheSelect = document.getElementById('tbgNiche');
    const toneSelect = document.getElementById('tbgTone');
    const keywordsInput = document.getElementById('tbgKeywords');
    const ctaInput = document.getElementById('tbgCta');
    const genBtn = document.getElementById('tbgGenBtn');
    const resultsContainer = document.getElementById('tbgResultsList');
    const liveBio = document.getElementById('tbgLiveBio');

    function generateBios() {
        const niche = nicheSelect.value;
        const tone = toneSelect.value;
        const kw = keywordsInput.value.trim() || 'Daily content & tutorials';
        const cta = ctaInput.value.trim() || 'Join the fam 👇';

        let templates = [];

        if (tone === 'Aesthetic & Minimal') {
            templates = [
                `✦ ${kw.toLowerCase()}\n✦ new videos daily\n${cta}`,
                `creating magic in ${niche.split('/')[0].trim().toLowerCase()} ☁️\n${cta}`,
                `${kw} ✨\nwelcome to my diary 🕊️\n${cta}`,
                `minimalist vibes ☕\n${kw.toLowerCase()}\n${cta}`,
                `serving aesthetics & daily ${kw.toLowerCase()} 🧺\n${cta}`
            ];
        } else if (tone === 'High-Converting / Business') {
            templates = [
                `🚀 ${kw}\n📈 Helping you level up\n${cta}`,
                `Transforming your ${niche.split('/')[0].trim().toLowerCase()} 💼\nDaily actionable tips\n${cta}`,
                `Top 1% ${niche.split('/')[0].trim()} insights 📊\n${kw}\n${cta}`,
                `100k+ community 🎯\n${kw}\n${cta}`,
                `Ready to scale? ⚡\n${kw}\n${cta}`
            ];
        } else if (tone === 'Funny & Relatable') {
            templates = [
                `Professional overthinker 🤷‍♂️\n${kw}\n${cta}`,
                `Here for a good time & ${kw.toLowerCase()} 😂\n${cta}`,
                `Probably making a TikTok right now 🎬\n${kw}\n${cta}`,
                `Don't follow me, I'm lost too 🙃\n${kw}\n${cta}`,
                `99% caffeine & 1% ${kw.toLowerCase()} ☕\n${cta}`
            ];
        } else if (tone === 'Short & Punchy') {
            templates = [
                `${kw} ⚡\n${cta}`,
                `daily ${niche.split('/')[0].trim().toLowerCase()} 🎬\n${cta}`,
                `${kw} | let's build 🛠️\n${cta}`,
                `your daily dose of ${kw.toLowerCase()} 📌\n${cta}`,
                `${kw} 🔥\nnew drop below 👇`
            ];
        } else { // Motivational / Bold
            templates = [
                `Dream big. Execute daily 🏆\n${kw}\n${cta}`,
                `Your sign to start today 💥\n${kw}\n${cta}`,
                `Unstoppable energy ⚡\n${kw}\n${cta}`,
                `Building an empire in ${niche.split('/')[0].trim()} 👑\n${cta}`,
                `Consistency is the secret 🔑\n${kw}\n${cta}`
            ];
        }

        // Filter and render
        resultsContainer.innerHTML = templates.map((bio, index) => {
            const charCount = bio.length;
            const isWithinLimit = charCount <= 80;
            return `
                <div class="tbgBioItem">
                    <div>
                        <div class="tbgBioText">${bio}</div>
                        <div class="tbgBioMeta">
                            <span style="color: ${isWithinLimit ? '#059669' : '#dc2626'}">
                                ${charCount} / 80 Characters ${isWithinLimit ? '✓ Perfect length' : '⚠️ Over 80 limit'}
                            </span>
                            &bull; ${tone}
                        </div>
                    </div>
                    <div class="tbgBioActions">
                        <button class="tbgPreviewBtn" onclick="previewBio(${index})"><i class="fas fa-eye"></i> Preview</button>
                        <button class="tbgCopyBtn" onclick="copyBioText(this, ${index})"><i class="fas fa-copy"></i> Copy</button>
                    </div>
                </div>
            `;
        }).join('');

        window.generatedBioList = templates;
        liveBio.textContent = templates[0];
    }

    window.previewBio = function(index) {
        if (window.generatedBioList && window.generatedBioList[index]) {
            liveBio.textContent = window.generatedBioList[index];
        }
    };

    window.copyBioText = function(btn, index) {
        if (window.generatedBioList && window.generatedBioList[index]) {
            navigator.clipboard.writeText(window.generatedBioList[index]).then(() => {
                const orig = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
                setTimeout(() => btn.innerHTML = orig, 2000);
            });
        }
    };

    genBtn.addEventListener('click', generateBios);
    nicheSelect.addEventListener('change', generateBios);
    toneSelect.addEventListener('change', generateBios);

    generateBios();
});
</script>
@endpush
@endsection
