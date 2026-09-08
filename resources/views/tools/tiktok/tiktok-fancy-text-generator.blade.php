@extends('layouts.app', ['title' => 'TikTok Fancy Text Generator - Cool, Glitch & Aesthetic Decorated Fonts', 'platforms' => $platforms])

@section('content')
<style>
    .ftgWrap {
        max-width: 920px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ftgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ftgBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(244,63,94,0.12) 0%, rgba(255,0,80,0.12) 100%);
        color: #e11d48;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .ftgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ftgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ftgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .ftgInputWrap {
        margin-bottom: 20px;
    }
    .ftgTextarea {
        width: 100%;
        min-height: 100px;
        padding: 16px;
        border: 2px solid #cbd5e1;
        border-radius: 14px;
        font-size: 16px;
        color: #0f172a;
        outline: none;
        resize: vertical;
        transition: all 0.2s;
        box-sizing: border-box;
    }
    .ftgTextarea:focus {
        border-color: #e11d48;
        box-shadow: 0 0 0 4px rgba(244,63,94,0.15);
    }

    /* Filter Tabs */
    .ftgTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 24px;
    }
    .ftgTab {
        padding: 8px 14px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
        color: #475569;
        cursor: pointer;
        transition: all 0.15s;
    }
    .ftgTab:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    .ftgTab.active {
        background: #e11d48;
        color: #ffffff;
        border-color: #e11d48;
    }

    /* Results List */
    .ftgFontList {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .ftgFontItem {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        transition: all 0.15s;
    }
    .ftgFontItem:hover {
        background: #ffffff;
        border-color: #e11d48;
        box-shadow: 0 4px 14px rgba(244,63,94,0.08);
    }
    .ftgFontContent {
        flex: 1;
        overflow: hidden;
    }
    .ftgFontName {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #94a3b8;
        margin-bottom: 4px;
    }
    .ftgFontPreview {
        font-size: 17px;
        color: #0f172a;
        word-break: break-word;
        line-height: 1.4;
    }
    .ftgCopyBtn {
        padding: 10px 18px;
        background: #ffffff;
        color: #e11d48;
        border: 1px solid #fecdd3;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s;
        display: flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .ftgCopyBtn:hover {
        background: #e11d48;
        color: #ffffff;
        border-color: #e11d48;
    }

    .ftgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .ftgGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ftgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ftgWrap">
    <div class="ftgHeader">
        <div class="ftgBadge"><i class="fas fa-wand-magic-sparkles"></i> Decorated Unicode & Cool Symbols</div>
        <h1 class="ftgTitle">TikTok Fancy Text Generator</h1>
        <p class="ftgSub">Generate cool, crazy, glitch, aesthetic, upside-down, and decorated fancy text symbols for your TikTok username, nickname, bio, and comments.</p>
    </div>

    <div class="ftgCard">
        <div class="ftgInputWrap">
            <textarea id="ftgInput" class="ftgTextarea" placeholder="Type text to convert into fancy symbols and cool styles...">Follow for Daily Videos ⚡</textarea>
        </div>

        <div class="ftgTabs">
            <button class="ftgTab active" data-filter="all">All Fancy Styles (40+)</button>
            <button class="ftgTab" data-filter="decorated">Aesthetic & Decorated</button>
            <button class="ftgTab" data-filter="crazy">Glitch & Crazy</button>
            <button class="ftgTab" data-filter="flipped">Upside Down & Reversed</button>
            <button class="ftgTab" data-filter="brackets">Brackets & Borders</button>
            <button class="ftgTab" data-filter="cute">Cute & Hearts</button>
        </div>

        <div id="ftgFontList" class="ftgFontList">
            <!-- Populated dynamically via JS -->
        </div>

        <div class="ftgGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #e11d48;"></i> Where to Use Fancy Text on TikTok</h4>
            <ul class="ftgGuideList">
                <li><strong>TikTok Nicknames & Usernames:</strong> Make your display name unique with aesthetic borders, wings, and hearts (e.g. <code>˗ˏˋ Your Name ˎˊ˗</code>).</li>
                <li><strong>Catchy Bio Bullet Points:</strong> Use boxed or bubble numbers to create a structured list in your 80-character bio.</li>
                <li><strong>Top Comment Engagement:</strong> Styled text draws more eyes in crowded comment sections, boosting upvotes and profile visits.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('ftgInput');
    const fontListContainer = document.getElementById('ftgFontList');
    const tabs = document.querySelectorAll('.ftgTab');

    let currentFilter = 'all';

    const fancyStyles = [
        {
            name: "Angelic Wings", category: "decorated",
            map: (t) => `𓆩♡𓆪 ${t} 𓆩♡𓆪`
        },
        {
            name: "Cloud Dreamer", category: "decorated",
            map: (t) => `☁️ ﾟ•┈୨ ${t} ୧┈•ﾟ☁️`
        },
        {
            name: "Sparkle Accent", category: "decorated",
            map: (t) => `˗ˏˋ ${t} ˎˊ˗`
        },
        {
            name: "Heart Frame", category: "cute",
            map: (t) => `♡ ̆̈ ${t} ♡ ̆̈`
        },
        {
            name: "Kawaii Flowers", category: "cute",
            map: (t) => `✿ ${t} ✿`
        },
        {
            name: "Butterfly Wings", category: "decorated",
            map: (t) => `ʚ ${t} ɞ`
        },
        {
            name: "Crown Royalty", category: "decorated",
            map: (t) => `👑 𝕶𝖎𝖓𝖌 / 𝕼𝖚𝖊𝖊𝖓 👑 — ${t}`
        },
        {
            name: "Cross Swords", category: "decorated",
            map: (t) => `⚔️ ${t} ⚔️`
        },
        {
            name: "Goth Daggers", category: "decorated",
            map: (t) => `† ${t} †`
        },
        {
            name: "Japanese Brackets", category: "brackets",
            map: (t) => `【 ${t} 】`
        },
        {
            name: "Lenticular Brackets", category: "brackets",
            map: (t) => `〖 ${t} 〗`
        },
        {
            name: "Corner Quotes", category: "brackets",
            map: (t) => `『 ${t} 』`
        },
        {
            name: "Music Notes", category: "decorated",
            map: (t) => `♬ ${t} ♬`
        },
        {
            name: "Glitch / Zalgo Light", category: "crazy",
            map: (t) => zalgoText(t, 2)
        },
        {
            name: "Glitch / Zalgo Heavy", category: "crazy",
            map: (t) => zalgoText(t, 6)
        },
        {
            name: "Upside Down / Flipped", category: "flipped",
            map: (t) => flipText(t)
        },
        {
            name: "Backwards / Reversed", category: "flipped",
            map: (t) => t.split('').reverse().join('')
        },
        {
            name: "Slash Glitch", category: "crazy",
            map: (t) => t.split('').join('̷') + '̷'
        },
        {
            name: "Strikethrough Cross", category: "crazy",
            map: (t) => t.split('').join('̶') + '̶'
        },
        {
            name: "Underline Waves", category: "decorated",
            map: (t) => t.split('').join('﹏')
        },
        {
            name: "Hearts Ribbon", category: "cute",
            map: (t) => `ෆ ${t} ෆ`
        },
        {
            name: "Vaporwave Spaced", category: "brackets",
            map: (t) => t.split('').join(' ')
        },
        {
            name: "Star Constellation", category: "decorated",
            map: (t) => `✩₊˚.⋆☾⋆⁺₊✧ ${t} ✧₊⁺⋆☾⋆.˚₊✩`
        },
        {
            name: "Bubble Heart", category: "cute",
            map: (t) => `( ˘ ³˘)♥ ${t}`
        }
    ];

    function zalgoText(text, intensity) {
        const zalgoUp = ['̍','̎','̄','̅','̿','̑','̆','̐','͒','͗','͑','̇','̈','̊','͂','̓','̈́','͊','͋','͌','̃','̂','̌','͐','̀','́','̋','̏','̒','̓','̔','̽','̉','ͣ','ͤ','ͥ','ͦ','ͧ','ͨ','ͩ','ͪ','ͫ','ͬ','ͭ','ͮ','ͯ','̾','͛','͆','̚'];
        const zalgoDown = ['̖','̗','̘','̙','̜','̝','̞','̟','̠','̤','̥','̦','̩','̪','̫','̬','̭','̮','̯','̰','̱','̲','̳','̹','̺','̻','̼','ͅ','͇','͈','͉','͍','͎','͓','͔','͕','͖','͙','͚','̣'];
        let res = "";
        for (let char of text) {
            res += char;
            for (let i = 0; i < intensity; i++) {
                res += zalgoUp[Math.floor(Math.random() * zalgoUp.length)];
                res += zalgoDown[Math.floor(Math.random() * zalgoDown.length)];
            }
        }
        return res;
    }

    function flipText(text) {
        const normal = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!?.,;()[]{}";
        const flipped = "ɐqɔpǝɟƃɥᴉɾʞlɯuodbɹsʇnʌʍxʎz∀qƆpƎℲפHIſʞ˥WNOԀQɹS┴∩ΛMX⅄Z0ƖᄅƐㄣϛ9ㄥ86¡¿˙'؛)(][}{";
        let res = "";
        for (let i = text.length - 1; i >= 0; i--) {
            const char = text[i];
            const idx = normal.indexOf(char);
            res += idx !== -1 ? flipped[idx] : char;
        }
        return res;
    }

    function renderFancyFonts() {
        const rawText = input.value || "Follow for Daily Videos ⚡";
        const filtered = fancyStyles.filter(f => currentFilter === 'all' || f.category === currentFilter);

        fontListContainer.innerHTML = filtered.map((font, idx) => {
            const converted = font.map(rawText);
            return `
                <div class="ftgFontItem">
                    <div class="ftgFontContent">
                        <div class="ftgFontName">${font.name}</div>
                        <div class="ftgFontPreview" id="fancyPreview_${idx}">${escapeHtml(converted)}</div>
                    </div>
                    <button class="ftgCopyBtn" onclick="copyFancyText(this, 'fancyPreview_${idx}')">
                        <i class="fas fa-copy"></i> Copy
                    </button>
                </div>
            `;
        }).join('');
    }

    function escapeHtml(str) {
        return str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    window.copyFancyText = function(btn, previewId) {
        const text = document.getElementById(previewId).textContent;
        navigator.clipboard.writeText(text).then(() => {
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => btn.innerHTML = orig, 2000);
        });
    };

    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            tabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            currentFilter = this.getAttribute('data-filter');
            renderFancyFonts();
        });
    });

    input.addEventListener('input', renderFancyFonts);

    renderFancyFonts();
});
</script>
@endpush
@endsection
