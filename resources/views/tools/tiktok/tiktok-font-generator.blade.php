@extends('layouts.app', ['title' => 'TikTok Font Generator - Aesthetic, Cute & Fancy Fonts for Bio & Captions', 'platforms' => $platforms])

@section('content')
<style>
    .tfgWrap {
        max-width: 920px;
        margin: 0 auto;
        font-family: inherit;
    }
    .tfgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .tfgBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(168,85,247,0.12) 0%, rgba(255,0,80,0.12) 100%);
        color: #9333ea;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .tfgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .tfgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .tfgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .tfgInputWrap {
        position: relative;
        margin-bottom: 20px;
    }
    .tfgTextarea {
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
    .tfgTextarea:focus {
        border-color: #9333ea;
        box-shadow: 0 0 0 4px rgba(147,51,234,0.15);
    }

    /* Filter Tabs */
    .tfgTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 24px;
    }
    .tfgTab {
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
    .tfgTab:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    .tfgTab.active {
        background: #9333ea;
        color: #ffffff;
        border-color: #9333ea;
    }

    /* Results List */
    .tfgFontList {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .tfgFontItem {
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
    .tfgFontItem:hover {
        background: #ffffff;
        border-color: #9333ea;
        box-shadow: 0 4px 14px rgba(147,51,234,0.08);
    }
    .tfgFontContent {
        flex: 1;
        overflow: hidden;
    }
    .tfgFontName {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #94a3b8;
        margin-bottom: 4px;
    }
    .tfgFontPreview {
        font-size: 17px;
        color: #0f172a;
        word-break: break-word;
        line-height: 1.4;
    }
    .tfgCopyBtn {
        padding: 10px 18px;
        background: #ffffff;
        color: #9333ea;
        border: 1px solid #e9d5ff;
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
    .tfgCopyBtn:hover {
        background: #9333ea;
        color: #ffffff;
        border-color: #9333ea;
    }

    .tfgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .tfgGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .tfgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="tfgWrap">
    <div class="tfgHeader">
        <div class="tfgBadge"><i class="fas fa-font"></i> Aesthetic Unicode Text Styles</div>
        <h1 class="tfgTitle">TikTok Font Generator</h1>
        <p class="tfgSub">Transform ordinary text into 30+ aesthetic, cute, bold, script, and gothic fonts. 100% compatible with TikTok bios, captions, nicknames, and comments.</p>
    </div>

    <div class="tfgCard">
        <div class="tfgInputWrap">
            <textarea id="tfgInput" class="tfgTextarea" placeholder="Type or paste your bio, caption, or nickname here...">Aesthetic Creator & Daily Vlogs ✨</textarea>
        </div>

        <div class="tfgTabs">
            <button class="tfgTab active" data-filter="all">All Styles (30+)</button>
            <button class="tfgTab" data-filter="bold">Bold & Thick</button>
            <button class="tfgTab" data-filter="script">Cursive & Script</button>
            <button class="tfgTab" data-filter="aesthetic">Aesthetic & Cute</button>
            <button class="tfgTab" data-filter="gothic">Gothic & Medieval</button>
            <button class="tfgTab" data-filter="symbols">Symbols & Decorated</button>
        </div>

        <div id="tfgFontList" class="tfgFontList">
            <!-- Populated dynamically via JS -->
        </div>

        <div class="tfgGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #9333ea;"></i> How to Use Fancy Fonts on TikTok</h4>
            <ul class="tfgGuideList">
                <li><strong>Copy & Paste Anywhere:</strong> These fonts use standard Unicode symbols, meaning they display natively on iOS, Android, and Web TikTok without installing any apps.</li>
                <li><strong>Bio Visibility Tip:</strong> Use Bold Sans or Small Caps for your profile headline to stand out in search results and FYP comments.</li>
                <li><strong>Accessibility:</strong> Keep video captions readable so screen readers and automated search indexers can parse your keywords.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('tfgInput');
    const fontListContainer = document.getElementById('tfgFontList');
    const tabs = document.querySelectorAll('.tfgTab');

    let currentFilter = 'all';

    // Unicode mapping fonts
    const fontStyles = [
        {
            name: "Bold Serif", category: "bold",
            map: (t) => mapChars(t, "𝐀𝐁𝐂𝐃𝐄𝐅𝐆𝐇𝐈𝐉𝐊𝐋𝐌𝐍𝐎𝐏𝐐𝐑𝐒𝐓𝐔𝐕𝐖𝐗𝐘𝐙", "𝐚𝐛𝐜𝐝𝐞𝐟𝐠𝐡𝐢𝐣𝐤𝐥𝐦𝐧𝐨𝐩𝐪𝐫𝐬𝐭𝐮𝐯𝐰𝐱𝐲𝐳", "𝟎𝟏𝟐𝟑𝟒𝟓𝟔𝟕𝟖𝟗")
        },
        {
            name: "Bold Sans", category: "bold",
            map: (t) => mapChars(t, "𝗔𝗕𝗖𝗗𝗘𝗙𝗚𝗛𝗜𝗝𝗞𝗟𝗠𝗡𝗢𝗣𝗤𝗥𝗦𝗧𝗨𝗩𝗪𝗫𝗬𝗭", "𝗮𝗯𝗰𝗱𝗲𝗳𝗴𝗵𝗶𝗷𝗸𝗹𝗺𝗻𝗼𝗽𝗾𝗿𝘀𝘁𝘂𝘃𝘄𝘅𝘆𝘇", "𝟬𝟭𝟮𝟯𝟰𝟱𝟲𝟳𝟴𝟵")
        },
        {
            name: "Italic Serif", category: "aesthetic",
            map: (t) => mapChars(t, "𝐴𝐵𝐶𝐷𝐸𝐹𝐺𝐻𝐼𝐽𝐾𝐿𝑀𝑁𝑂𝑃𝑄𝑅𝑆𝑇𝑈𝑉𝑊𝑋𝑌𝑍", "𝑎𝑏𝑐𝑑𝑒𝑓𝑔ℎ𝑖𝑗𝑘𝑙𝑚𝑛𝑜𝑝𝑞𝑟𝑠𝑡𝑢𝑣𝑤𝑥𝑦𝑧", "0123456789")
        },
        {
            name: "Bold Italic", category: "bold",
            map: (t) => mapChars(t, "𝑨𝑩𝑪𝑫𝑬𝑭𝑮𝑯𝑰𝑱𝑲𝑳𝑴𝑵𝑶𝑷𝑸𝑹𝑺𝑻𝑼𝑽𝑾𝑿𝒀𝒁", "𝒂𝒃𝒄𝒅𝒆𝒇𝒈𝒉𝒊𝒋𝒌𝒍𝒎𝒏𝒐𝒑𝒒𝒓𝒔𝒕𝒖𝒗𝒘𝒙𝒚𝒛", "𝟎𝟏𝟐𝟑𝟒𝟓𝟔𝟕𝟖𝟗")
        },
        {
            name: "Cursive Script", category: "script",
            map: (t) => mapChars(t, "𝒜𝐵𝒞𝒟𝐸𝐹𝒢𝐻𝐼𝒥𝒦𝐿𝑀𝒩𝒪𝒫𝒬𝑅𝒮𝒯𝒰𝒱𝒲𝒳𝒴𝒵", "𝒶𝒷𝒸𝒹𝑒𝒻𝑔𝒽𝒾𝒿𝓀𝓁𝓂𝓃𝑜𝓅𝓆𝓇𝓈𝓉𝓊𝓋𝓌𝓍𝓎𝓏", "0123456789")
        },
        {
            name: "Bold Cursive", category: "script",
            map: (t) => mapChars(t, "𝓐𝓑𝓒𝓓𝓔𝓕𝓖𝓗𝓘𝓙𝓚𝓛𝓜𝓝𝓞𝓟𝓠𝓡𝓢𝓣𝓤𝓥𝓦𝓧𝓨𝓩", "𝓪𝓫𝓬𝓭𝓮𝓯𝓰𝓱𝓲𝓳𝓴𝓵𝓶𝓷𝓸𝓹𝓺𝓻𝓼𝓽𝓾𝓿𝔀𝔁𝔂𝔃", "𝟎𝟏𝟐𝟑𝟒𝟓𝟔𝟕𝟖𝟗")
        },
        {
            name: "Fraktur Gothic", category: "gothic",
            map: (t) => mapChars(t, "𝔄𝔅ℭ𝔇𝔈𝔉𝔊ℌℑ𝔍𝔎𝔏𝔐𝔑𝔒𝔓𝔔ℜ𝔖𝔗𝔘𝔙𝔚𝔛𝔜ℨ", "𝔞𝔟𝔠𝔡𝔢𝔣𝔤𝔥𝔦𝔧𝔨𝔩𝔪𝔫𝔬𝔭𝔮𝔯𝔰𝔱𝔲𝔳𝔴𝔵𝔶𝔷", "0123456789")
        },
        {
            name: "Bold Fraktur", category: "gothic",
            map: (t) => mapChars(t, "𝕬𝕭𝕮𝕯𝕰𝕱𝕲𝕳𝕴𝕵𝕶𝕷𝕸𝕹𝕺𝕻𝕼𝕽𝕾𝕿𝖀𝖁𝖂𝖃𝖄𝖅", "𝖆𝖇𝖈𝖉𝖊𝖋𝖌𝖍𝖎𝖏𝖐𝖑𝖒𝖓𝖔𝖕𝖖𝖗𝖘𝖙𝖚𝖛𝖜𝖝𝖞𝖟", "0123456789")
        },
        {
            name: "Double-Struck (Outline)", category: "aesthetic",
            map: (t) => mapChars(t, "𝔸𝔹ℂ𝔻𝔼𝔽𝔾ℍ𝕀𝕁𝕂𝕃𝕄ℕ𝕆ℙℚℝ𝕊𝕋𝕌𝕍𝕎𝕏𝕐ℤ", "𝕒𝕓𝕔𝕕𝕖𝕗𝕘𝕙𝕚𝕛𝕜𝕝𝕞𝕟𝕠𝕡𝕢𝕣𝕤𝕥𝕦𝕧𝕨𝕩𝕪𝕫", "𝟘𝟙𝟚𝟛𝟜𝟝𝟞𝟟𝟠𝟡")
        },
        {
            name: "Small Caps", category: "aesthetic",
            map: (t) => mapSmallCaps(t)
        },
        {
            name: "Monospace", category: "aesthetic",
            map: (t) => mapChars(t, "𝙰𝙱𝙲𝙳𝙴𝙵𝙶𝙷𝙸𝙹𝙺𝙻𝙼𝙽𝙾𝙿𝚀𝚁𝚂𝚃𝚄𝚅𝚆𝚇𝚈𝚉", "𝚊𝚋𝚌𝚍𝚎𝚏𝚐𝚑𝚒𝚓𝚔𝚕𝚖𝚗𝚘𝚙𝚚𝚛𝚜𝚝𝚞𝚟𝚠𝚡𝚢𝚣", "𝟶𝟷𝟸𝟹𝟺𝟻𝟼𝟽𝟾𝟿")
        },
        {
            name: "Circled / Bubble", category: "symbols",
            map: (t) => mapChars(t, "ⒶⒷⒸⒹⒺⒻⒼⒽⒾⒿⓀⓁⓂⓃⓄⓅⓆⓇⓈⓉⓊⓋⓌⓍⓎⓏ", "ⓐⓑⓒⓓⓔⓕⓖⓗⓘⓙⓚⓛⓜⓝⓞⓟⓠⓡⓢⓣⓤⓥⓦⓧⓨⓩ", "⓪①②③④⑤⑥⑦⑧⑨")
        },
        {
            name: "Inverted / Black Bubbles", category: "symbols",
            map: (t) => mapChars(t, "🅐🅑🅒🅓🅔🅕🅖🅗🅘🅙🅚🅛🅜🅝🅞🅟🅠🅡🅢🅣🅤🅥🅦🅧🅨🅩", "🅐🅑🅒🅓🅔🅕🅖🅗🅘🅙🅚🅛🅜🅝🅞🅟🅠🅡🅢🅣🅤🅥🅦🅧🅨🅩", "⓿❶❷❸❹❺❻❼❽❾")
        },
        {
            name: "Square Boxed", category: "symbols",
            map: (t) => mapChars(t, "🄰🄱🄲🄳🄴🄵🄶🄷🄸🄹🄺🄻🄼🄽🄾🄿🅀🅁🅂🅃🅄🅅🅆🅇🅈🅉", "🄰🄱🄲🄳🄴🄵🄶🄷🄸🄹🄺🄻🄼🄽🄾🄿🅀🅁🅂🅃🅄🅅🅆🅇🅈🅉", "0123456789")
        },
        {
            name: "Aesthetic Sparkles", category: "symbols",
            map: (t) => `✨ ‧͙⁺˚*･༓☾ ${t} ☽༓･*˚⁺‧͙ ✨`
        },
        {
            name: "Aesthetic Heart Wings", category: "symbols",
            map: (t) => `ʚ♡⃛ɞ ${t} ʚ♡⃛ɞ`
        },
        {
            name: "Aesthetic Stars", category: "symbols",
            map: (t) => `★彡 ${t} 彡★`
        },
        {
            name: "Strikethrough", category: "aesthetic",
            map: (t) => t.split('').join('\u0336') + '\u0336'
        },
        {
            name: "Underline Wave", category: "aesthetic",
            map: (t) => t.split('').join('\u0330') + '\u0330'
        },
        {
            name: "Wide / Fullwidth", category: "aesthetic",
            map: (t) => mapChars(t, "ＡＢＣＤＥＦＧＨＩＪＫＬＭＮＯＰＱＲＳＴＵＶＷＸＹＺ", "ａｂｃｄｅｆｇｈｉｊｋｌｍｎｏｐｑｒｓｔｕｖｗｘｙｚ", "０１２３４５６７８９")
        }
    ];

    function mapChars(text, upperMap, lowerMap, numMap) {
        const u = Array.from(upperMap);
        const l = Array.from(lowerMap);
        const n = Array.from(numMap);
        let res = "";
        for (let char of text) {
            const code = char.charCodeAt(0);
            if (code >= 65 && code <= 90) res += u[code - 65] || char;
            else if (code >= 97 && code <= 122) res += l[code - 97] || char;
            else if (code >= 48 && code <= 57) res += n[code - 48] || char;
            else res += char;
        }
        return res;
    }

    function mapSmallCaps(text) {
        const caps = "ᴀʙᴄᴅᴇғɢʜɪᴊᴋʟᴍɴᴏᴘǫʀsᴛᴜᴠᴡxʏᴢ";
        let res = "";
        for (let char of text) {
            const lower = char.toLowerCase();
            const code = lower.charCodeAt(0);
            if (code >= 97 && code <= 122) {
                res += caps[code - 97] || char;
            } else {
                res += char;
            }
        }
        return res;
    }

    function renderFonts() {
        const rawText = input.value || "Aesthetic Creator & Daily Vlogs ✨";
        const filtered = fontStyles.filter(f => currentFilter === 'all' || f.category === currentFilter);

        fontListContainer.innerHTML = filtered.map((font, idx) => {
            const converted = font.map(rawText);
            return `
                <div class="tfgFontItem">
                    <div class="tfgFontContent">
                        <div class="tfgFontName">${font.name}</div>
                        <div class="tfgFontPreview" id="fontPreview_${idx}">${escapeHtml(converted)}</div>
                    </div>
                    <button class="tfgCopyBtn" onclick="copyFontText(this, 'fontPreview_${idx}')">
                        <i class="fas fa-copy"></i> Copy
                    </button>
                </div>
            `;
        }).join('');
    }

    function escapeHtml(str) {
        return str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    window.copyFontText = function(btn, previewId) {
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
            renderFonts();
        });
    });

    input.addEventListener('input', renderFonts);

    renderFonts();
});
</script>
@endpush
@endsection
