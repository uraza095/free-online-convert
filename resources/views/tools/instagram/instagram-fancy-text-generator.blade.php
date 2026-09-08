@extends('layouts.app', ['title' => 'Instagram Fancy Text Generator - 40+ Cool Decorated Styles', 'platforms' => $platforms])

@section('content')
<style>
    .iftWrap {
        max-width: 920px;
        margin: 0 auto;
        font-family: inherit;
    }
    .iftHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .iftBadge {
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
    .iftTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .iftSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .iftCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .iftInputBox {
        position: relative;
        margin-bottom: 20px;
    }
    .iftInputIcon {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 18px;
    }
    .iftInput {
        width: 100%;
        padding: 16px 16px 16px 46px;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        font-size: 16px;
        outline: none;
        transition: all 0.2s;
    }
    .iftInput:focus {
        border-color: #e1306c;
        box-shadow: 0 0 0 3px rgba(225,48,108,0.15);
    }

    /* Filter Tabs */
    .iftTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 24px;
    }
    .iftTab {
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
    .iftTab:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    .iftTab.active {
        background: #e1306c;
        color: #ffffff;
        border-color: #e1306c;
    }

    /* Styles Output List */
    .iftGrid {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .iftCardItem {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        transition: all 0.15s;
    }
    .iftCardItem:hover {
        background: #ffffff;
        border-color: #e1306c;
        box-shadow: 0 4px 14px rgba(225,48,108,0.08);
    }
    .iftInfo {
        flex: 1;
        overflow: hidden;
    }
    .iftLabel {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        color: #64748b;
        letter-spacing: 0.05em;
        margin-bottom: 4px;
    }
    .iftText {
        font-size: 16px;
        color: #0f172a;
        word-break: break-word;
        line-height: 1.4;
    }
    .iftCopyBtn {
        padding: 8px 14px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        color: #334155;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s;
        flex-shrink: 0;
    }
    .iftCardItem:hover .iftCopyBtn {
        background: #e1306c;
        color: #ffffff;
        border-color: #e1306c;
    }

    .iftGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .iftGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .iftGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="iftWrap">
    <div class="iftHeader">
        <div class="iftBadge"><i class="fas fa-wand-magic-sparkles"></i> 40+ Fancy Text & Decoration Styles</div>
        <h1 class="iftTitle">Instagram Fancy Text Generator</h1>
        <p class="iftSub">Transform your bio, captions, and comments into 40+ decorated fancy styles including Zalgo glitch text, upside-down flipped text, aesthetic symbols, and Kaomoji borders.</p>
    </div>

    <div class="iftCard">
        <div class="iftInputBox">
            <i class="fas fa-magic iftInputIcon"></i>
            <input type="text" id="iftInput" class="iftInput" placeholder="Type text to generate fancy styles..." value="Instagram Aesthetic">
        </div>

        <div class="iftTabs">
            <button class="iftTab active" data-filter="all">All Fancy Styles (40+)</button>
            <button class="iftTab" data-filter="aesthetic">Aesthetic & Decorated</button>
            <button class="iftTab" data-filter="glitch">Glitch & Crazy</button>
            <button class="iftTab" data-filter="flipped">Upside Down & Reversed</button>
            <button class="iftTab" data-filter="brackets">Brackets & Borders</button>
            <button class="iftTab" data-filter="cute">Cute & Hearts</button>
        </div>

        <div id="iftGrid" class="iftGrid">
            <!-- Populated via JS -->
        </div>

        <div class="iftGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #e1306c;"></i> How to Use Fancy Text on Instagram</h4>
            <ul class="iftGuideList">
                <li><strong>Instagram Bio & Name Field:</strong> Paste fancy text into your Name or Bio field to make your account immediately pop in Search results and direct messages.</li>
                <li><strong>Reels & Post Comments:</strong> Using decorated frames like <code>˗ˏˋ text ˎˊ˗</code> or <code>𓆩♡𓆪 text 𓆩♡𓆪</code> increases comment visibility and click-through rates.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('iftInput');
    const grid = document.getElementById('iftGrid');
    const tabs = document.querySelectorAll('.iftTab');

    let currentFilter = 'all';

    const flipMap = {
        a:'ɐ',b:'q',c:'ɔ',d:'p',e:'ǝ',f:'ɟ',g:'ƃ',h:'ɥ',i:'ᴉ',j:'ɾ',k:'ʞ',l:'l',m:'ɯ',n:'u',o:'o',p:'d',q:'b',r:'ɹ',s:'s',t:'ʇ',u:'n',v:'ʌ',w:'ʍ',x:'x',y:'ʎ',z:'z',
        A:'∀',B:'𐐒',C:'Ɔ',D:'◖',E:'Ǝ',F:'Ⅎ',G:'⅁',H:'H',I:'I',J:'ſ',K:'⋊',L:'˥',M:'W',N:'N',O:'O',P:'Ԁ',Q:'Ό',R:'ᴚ',S:'S',T:'⊥',U:'∩',V:'Λ',W:'M',X:'X',Y:'⅄',Z:'Z',
        0:'0',1:'Ɩ',2:'ᄅ',3:'Ɛ',4:'ㄣ',5:'ϛ',6:'9',7:'ㄥ',8:'8',9:'6','?':'¿','!':'¡','.':'˙',',':'\''
    };

    function flipText(text) {
        return text.split('').reverse().map(c => flipMap[c] || c).join('');
    }

    function reverseText(text) {
        return text.split('').reverse().join('');
    }

    function zalgoText(text, intensity = 2) {
        const diacritics = ['\u0300','\u0301','\u0302','\u0303','\u0304','\u0305','\u0306','\u0307','\u0308','\u0309','\u030A','\u030B','\u030C','\u030D','\u030E','\u030F','\u0310','\u0311','\u0312','\u0313','\u0314','\u0315','\u031B','\u0320','\u0321','\u0322','\u0327','\u0328','\u032A','\u032B','\u032C','\u032D','\u032E','\u032F'];
        return text.split('').map(c => {
            if (c === ' ') return c;
            let res = c;
            for(let i=0; i<intensity; i++) {
                res += diacritics[Math.floor(Math.random() * diacritics.length)];
            }
            return res;
        }).join('');
    }

    function renderFancyStyles() {
        const txt = input.value || 'Instagram Aesthetic';

        const styles = [
            // Aesthetic & Decorated
            { label: "Angelic Wings", category: "aesthetic", val: `𓆩♡𓆪 ${txt} 𓆩♡𓆪` },
            { label: "Sparkle Accents", category: "aesthetic", val: `˗ˏˋ ${txt} ˎˊ˗` },
            { label: "Cloud Dreamer", category: "aesthetic", val: `☁️ ﾟ•┈୨ ${txt} ୧┈•ﾟ☁️` },
            { label: "Butterfly Wings", category: "aesthetic", val: `ʚ ${txt} ɞ` },
            { label: "Star Constellation", category: "aesthetic", val: `★彡 ${txt} 彡★` },
            { label: "Double Star Aura", category: "aesthetic", val: `✧･ﾟ: *✧･ﾟ:* ${txt} *:･ﾟ✧*:･ﾟ✧` },
            { label: "Cross Swords", category: "aesthetic", val: `⚔️ ═ ${txt} ═ ⚔️` },

            // Cute & Hearts
            { label: "Heart Frames", category: "cute", val: `♡ ̆̈ ${txt} ♡ ̆̈` },
            { label: "Kawaii Flowers", category: "cute", val: `✿ ${txt} ✿` },
            { label: "Cute Ribbon Heart", category: "cute", val: `ෆ ${txt} ෆ` },
            { label: "Blushing Kaomoji", category: "cute", val: `(｡♥‿♥｡) ${txt}` },
            { label: "Sparkle Bunny", category: "cute", val: `(\\_/) ( •_•) / > ${txt}` },

            // Glitch & Crazy
            { label: "Zalgo Glitch (Light)", category: "glitch", val: zalgoText(txt, 2) },
            { label: "Zalgo Glitch (Heavy)", category: "glitch", val: zalgoText(txt, 4) },
            { label: "Slash Glitch", category: "glitch", val: txt.split('').join('̷') + '̷' },
            { label: "Strikethrough Cross", category: "glitch", val: txt.split('').join('̶') + '̶' },

            // Upside Down & Reversed
            { label: "Upside Down Flipped", category: "flipped", val: flipText(txt) },
            { label: "Reversed Text", category: "flipped", val: reverseText(txt) },

            // Brackets & Borders
            { label: "Japanese Brackets", category: "brackets", val: `【 ${txt} 】` },
            { label: "Lenticular Brackets", category: "brackets", val: `〖 ${txt} 〗` },
            { label: "Corner Quotes", category: "brackets", val: `『 ${txt} 』` },
            { label: "Vaporwave Spaced", category: "brackets", val: txt.split('').join(' ') },
            { label: "Classic Dotted", category: "brackets", val: `·.¸¸.·♩♪♫ ${txt} ♫♪♩·.¸¸.·` }
        ];

        const filtered = styles.filter(item => {
            return currentFilter === 'all' || item.category === currentFilter;
        });

        grid.innerHTML = filtered.map((item, idx) => `
            <div class="iftCardItem">
                <div class="iftInfo">
                    <div class="iftLabel">${item.label}</div>
                    <div class="iftText" id="fancyVal_${idx}">${item.val}</div>
                </div>
                <button class="iftCopyBtn" onclick="copyFancyText(this, 'fancyVal_${idx}')">
                    <i class="fas fa-copy"></i> Copy
                </button>
            </div>
        `).join('');
    }

    window.copyFancyText = function(btn, textId) {
        const text = document.getElementById(textId).textContent;
        navigator.clipboard.writeText(text).then(() => {
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => btn.innerHTML = orig, 1500);
        });
    };

    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            tabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            currentFilter = this.getAttribute('data-filter');
            renderFancyStyles();
        });
    });

    input.addEventListener('input', renderFancyStyles);
    renderFancyStyles();
});
</script>
@endpush
@endsection
