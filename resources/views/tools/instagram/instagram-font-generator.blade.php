@extends('layouts.app', ['title' => 'Instagram Font Generator - 35+ Aesthetic Fonts for Bio & Captions', 'platforms' => $platforms])

@section('content')
<style>
    .ifgWrap {
        max-width: 920px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ifgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ifgBadge {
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
    .ifgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ifgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ifgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .ifgInputBox {
        position: relative;
        margin-bottom: 20px;
    }
    .ifgInputIcon {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 18px;
    }
    .ifgInput {
        width: 100%;
        padding: 16px 16px 16px 46px;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        font-size: 16px;
        outline: none;
        transition: all 0.2s;
    }
    .ifgInput:focus {
        border-color: #e1306c;
        box-shadow: 0 0 0 3px rgba(225,48,108,0.15);
    }

    /* Filter Tabs */
    .ifgTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 24px;
    }
    .ifgTab {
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
    .ifgTab:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    .ifgTab.active {
        background: #e1306c;
        color: #ffffff;
        border-color: #e1306c;
    }

    /* Font Cards List */
    .ifgGrid {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .ifgFontCard {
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
    .ifgFontCard:hover {
        background: #ffffff;
        border-color: #e1306c;
        box-shadow: 0 4px 14px rgba(225,48,108,0.08);
    }
    .ifgFontInfo {
        flex: 1;
        overflow: hidden;
    }
    .ifgFontLabel {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        color: #64748b;
        letter-spacing: 0.05em;
        margin-bottom: 4px;
    }
    .ifgFontText {
        font-size: 16px;
        color: #0f172a;
        word-break: break-word;
        line-height: 1.4;
    }
    .ifgCopyBtn {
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
    .ifgFontCard:hover .ifgCopyBtn {
        background: #e1306c;
        color: #ffffff;
        border-color: #e1306c;
    }

    .ifgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .ifgGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ifgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ifgWrap">
    <div class="ifgHeader">
        <div class="ifgBadge"><i class="fa-solid fa-font"></i> Aesthetic Bio & Caption Typography</div>
        <h1 class="ifgTitle">Instagram Font Generator</h1>
        <p class="ifgSub">Convert your plain text into 35+ stylish aesthetic Unicode fonts, cursive scripts, gothic letters, small caps, and decorated frames for your Instagram bio, captions, and stories.</p>
    </div>

    <div class="ifgCard">
        <div class="ifgInputBox">
            <i class="fa-solid fa-pen ifgInputIcon"></i>
            <input type="text" id="ifgInput" class="ifgInput" placeholder="Type your bio, caption, or username text here..." value="Aesthetic Daily Vibes">
        </div>

        <div class="ifgTabs">
            <button class="ifgTab active" data-filter="all">All Fonts (35+)</button>
            <button class="ifgTab" data-filter="aesthetic">Aesthetic & Cursive</button>
            <button class="ifgTab" data-filter="bold">Bold & Clean</button>
            <button class="ifgTab" data-filter="gothic">Gothic & Medieval</button>
            <button class="ifgTab" data-filter="symbols">Symbols & Decorated</button>
        </div>

        <div id="ifgGrid" class="ifgGrid">
            <!-- Rendered by JS -->
        </div>

        <div class="ifgGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #e1306c;"></i> How Instagram Fonts Work</h4>
            <ul class="ifgGuideList">
                <li><strong>Universal Unicode Compatibility:</strong> These fonts use universal Unicode symbol characters (Mathematical Alphanumeric Symbols), allowing them to display seamlessly across the Instagram app, iOS, Android, and Web without needing third-party font installs.</li>
                <li><strong>Perfect for Highlights & Bios:</strong> Use Small Caps or Bold Sans for your Instagram Story Highlight covers and bio headers to make them instantly stand out.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('ifgInput');
    const grid = document.getElementById('ifgGrid');
    const tabs = document.querySelectorAll('.ifgTab');

    let currentFilter = 'all';

    const charMaps = {
        boldSerif: {
            a:'𝐚',b:'𝐛',c:'𝐜',d:'𝐝',e:'𝐞',f:'𝐟',g:'𝐠',h:'𝐡',i:'𝐢',j:'𝐣',k:'𝐤',l:'𝐥',m:'𝐦',n:'𝐧',o:'𝐨',p:'𝐩',q:'𝐪',r:'𝐫',s:'𝐬',t:'𝐭',u:'𝐮',v:'𝐯',w:'𝐰',x:'𝐱',y:'𝐲',z:'𝐳',
            A:'𝐀',B:'𝐁',C:'𝐂',D:'𝐃',E:'𝐄',F:'𝐅',G:'𝐆',H:'𝐇',I:'𝐈',J:'𝐉',K:'𝐊',L:'𝐋',M:'𝐌',N:'𝐍',O:'𝐎',P:'𝐏',Q:'𝐐',R:'𝐑',S:'𝐒',T:'𝐓',U:'𝐔',V:'𝐕',W:'𝐖',X:'𝐗',Y:'𝐘',Z:'𝐙',
            0:'𝟎',1:'𝟏',2:'𝟐',3:'𝟑',4:'𝟒',5:'𝟓',6:'𝟔',7:'𝟕',8:'𝟖',9:'𝟗'
        },
        boldSans: {
            a:'𝗮',b:'𝗯',c:'𝗰',d:'𝗱',e:'𝗲',f:'𝗳',g:'𝗴',h:'𝗵',i:'𝗶',j:'𝗷',k:'𝗸',l:'𝗹',m:'𝗺',n:'𝗻',o:'𝗼',p:'𝗽',q:'𝗾',r:'𝗿',s:'𝘀',t:'𝘁',u:'𝘂',v:'𝘃',w:'𝘄',x:'𝘅',y:'𝘆',z:'𝘇',
            A:'𝗔',B:'𝗕',C:'𝗖',D:'𝗗',E:'𝗘',F:'𝗙',G:'𝗚',H:'𝗛',I:'𝗜',J:'𝗝',K:'𝗞',L:'𝗟',M:'𝗠',N:'𝗡',O:'𝗢',P:'𝗣',Q:'𝗤',R:'𝗥',S:'𝗦',T:'𝗧',U:'𝗨',V:'𝗩',W:'𝗪',X:'𝗫',Y:'𝗬',Z:'𝗭',
            0:'𝟬',1:'𝟭',2:'𝟮',3:'𝟯',4:'𝟰',5:'𝟱',6:'𝟲',7:'𝟳',8:'𝟴',9:'𝟵'
        },
        italicSerif: {
            a:'𝑎',b:'𝑏',c:'𝑐',d:'𝑑',e:'𝑒',f:'𝑓',g:'𝑔',h:'ℎ',i:'𝑖',j:'𝑗',k:'𝑘',l:'𝑙',m:'𝑚',n:'𝑛',o:'𝑜',p:'𝑝',q:'𝑞',r:'𝑟',s:'𝑠',t:'𝑡',u:'𝑢',v:'𝑣',w:'𝑤',x:'𝑥',y:'𝑦',z:'𝑧',
            A:'𝐴',B:'𝐵',C:'𝐶',D:'𝐷',E:'𝐸',F:'𝐹',G:'𝐺',H:'𝐻',I:'𝐼',J:'𝐽',K:'𝐾',L:'𝐿',M:'𝑀',N:'𝑁',O:'𝑂',P:'𝑃',Q:'𝑄',R:'𝑅',S:'𝑆',T:'𝑇',U:'𝑈',V:'𝑉',W:'𝑊',X:'𝑋',Y:'𝑌',Z:'𝑍'
        },
        scriptCursive: {
            a:'𝒶',b:'𝒷',c:'𝒸',d:'𝒹',e:'ℯ',f:'𝒻',g:'ℊ',h:'𝒽',i:'𝒾',j:'𝒿',k:'𝓀',l:'𝓁',m:'𝓂',n:'𝓃',o:'ℴ',p:'𝓅',q:'𝓆',r:'𝓇',s:'𝓈',t:'𝓉',u:'𝓊',v:'𝓋',w:'𝓌',x:'𝓍',y:'𝓎',z:'𝓏',
            A:'𝒜',B:'ℬ',C:'𝒞',D:'𝒟',E:'ℰ',F:'ℱ',G:'𝒢',H:'ℋ',I:'ℐ',J:'𝒥',K:'𝒦',L:'ℒ',M:'ℳ',N:'𝒩',O:'𝒪',P:'𝒫',Q:'𝒬',R:'ℛ',S:'𝒮',T:'𝒯',U:'𝒰',V:'𝒱',W:'𝒲',X:'𝒳',Y:'𝒴',Z:'𝒵'
        },
        boldScript: {
            a:'𝓪',b:'𝓫',c:'𝓬',d:'𝓭',e:'𝓮',f:'𝓯',g:'𝓰',h:'𝓱',i:'𝓲',j:'𝓳',k:'𝓴',l:'𝓵',m:'𝓶',n:'𝓷',o:'𝓸',p:'𝓹',q:'𝓺',r:'𝓻',s:'𝓼',t:'𝓽',u:'𝓾',v:'𝓿',w:'𝔀',x:'𝔁',y:'𝔂',z:'𝔃',
            A:'𝓐',B:'𝓑',C:'𝓒',D:'𝓓',E:'𝓔',F:'𝓕',G:'𝓖',H:'𝓗',I:'𝓘',J:'𝓙',K:'𝓚',L:'𝓛',M:'𝓜',N:'𝓝',O:'𝓞',P:'𝓟',Q:'𝓠',R:'𝓡',S:'𝓢',T:'𝓣',U:'𝓤',V:'𝓥',W:'𝓦',X:'𝓧',Y:'𝓨',Z:'𝓩'
        },
        gothicFraktur: {
            a:'𝔞',b:'𝔟',c:'𝔠',d:'𝔡',e:'𝔢',f:'𝔣',g:'𝔤',h:'𝔥',i:'𝔦',j:'𝔧',k:'𝔨',l:'𝔩',m:'𝔪',n:'𝔫',o:'𝔬',p:'𝔭',q:'𝔮',r:'𝔯',s:'𝔰',t:'𝔱',u:'𝔲',v:'𝔳',w:'𝔴',x:'𝔵',y:'𝔶',z:'𝔷',
            A:'𝔄',B:'𝔅',C:'ℭ',D:'𝔇',E:'𝔈',F:'𝔉',G:'𝔊',H:'ℌ',I:'ℑ',J:'𝔍',K:'𝔎',L:'𝔏',M:'𝔐',N:'𝔑',O:'𝔒',P:'𝔓',Q:'𝔔',R:'ℜ',S:'𝔖',T:'𝔗',U:'𝔘',V:'𝔙',W:'𝔚',X:'𝔛',Y:'𝔜',Z:'ℨ'
        },
        doubleStruck: {
            a:'𝕒',b:'𝕓',c:'𝕔',d:'𝕕',e:'𝕖',f:'𝕗',g:'𝕘',h:'𝕙',i:'𝕚',j:'𝕛',k:'𝕜',l:'𝕝',m:'𝕞',n:'𝕟',o:'𝕠',p:'𝕡',q:'𝕢',r:'𝕣',s:'𝕤',t:'𝕥',u:'𝕦',v:'𝕧',w:'𝕨',x:'𝕩',y:'𝕪',z:'𝕫',
            A:'𝔸',B:'𝔹',C:'ℂ',D:'𝔻',E:'𝔼',F:'𝔽',G:'𝔾',H:'ℍ',I:'𝕀',J:'𝕁',K:'𝕂',L:'𝕃',M:'𝕄',N:'ℕ',O:'𝕆',P:'ℙ',Q:'ℚ',R:'ℝ',S:'𝕊',T:'𝕋',U:'𝕌',V:'𝕍',W:'𝕎',X:'𝕏',Y:'𝕐',Z:'ℤ',
            0:'𝟘',1:'𝟙',2:'𝟚',3:'𝟛',4:'𝟜',5:'𝟝',6:'𝟞',7:'𝟟',8:'𝟠',9:'𝟡'
        },
        smallCaps: {
            a:'ᴀ',b:'ʙ',c:'ᴄ',d:'ᴅ',e:'ᴇ',f:'ꜰ',g:'ɢ',h:'ʜ',i:'ɪ',j:'ᴊ',k:'ᴋ',l:'ʟ',m:'ᴍ',n:'ɴ',o:'ᴏ',p:'ᴘ',q:'ǫ',r:'ʀ',s:'ꜱ',t:'ᴛ',u:'ᴜ',v:'ᴠ',w:'ᴡ',x:'x',y:'ʏ',z:'ᴢ',
            A:'ᴀ',B:'ʙ',C:'ᴄ',D:'ᴅ',E:'ᴇ',F:'ꜰ',G:'ɢ',H:'ʜ',I:'ɪ',J:'ᴊ',K:'ᴋ',L:'ʟ',M:'ᴍ',N:'ɴ',O:'ᴏ',P:'ᴘ',Q:'ǫ',R:'ʀ',S:'ꜱ',T:'ᴛ',U:'ᴜ',V:'ᴠ',W:'ᴡ',X:'x',Y:'ʏ',Z:'ᴢ'
        },
        bubbles: {
            a:'ⓐ',b:'ⓑ',c:'ⓒ',d:'ⓓ',e:'ⓔ',f:'ⓕ',g:'ⓖ',h:'ⓗ',i:'ⓘ',j:'ⓙ',k:'ⓚ',l:'ⓛ',m:'ⓜ',n:'ⓝ',o:'ⓞ',p:'ⓟ',q:'ⓠ',r:'ⓡ',s:'ⓢ',t:'ⓣ',u:'ⓤ',v:'ⓥ',w:'ⓦ',x:'ⓧ',y:'ⓨ',z:'ⓩ',
            A:'Ⓐ',B:'Ⓑ',C:'Ⓒ',D:'Ⓓ',E:'Ⓔ',F:'Ⓕ',G:'Ⓖ',H:'Ⓗ',I:'Ⓘ',J:'Ⓙ',K:'Ⓚ',L:'Ⓛ',M:'Ⓜ',N:'Ⓝ',O:'Ⓞ',P:'Ⓟ',Q:'Ⓠ',R:'Ⓡ',S:'Ⓢ',T:'Ⓣ',U:'Ⓤ',V:'Ⓥ',W:'Ⓦ',X:'Ⓧ',Y:'Ⓨ',Z:'Ⓩ',
            0:'⓪',1:'①',2:'②',3:'③',4:'④',5:'⑤',6:'⑥',7:'⑦',8:'⑧',9:'⑨'
        }
    };

    function mapText(text, map) {
        return text.split('').map(char => map[char] || char).join('');
    }

    function renderFonts() {
        const txt = input.value || 'Aesthetic Daily Vibes';

        const fontDefinitions = [
            { label: "Bold Sans", category: "bold", val: mapText(txt, charMaps.boldSans) },
            { label: "Bold Serif", category: "bold", val: mapText(txt, charMaps.boldSerif) },
            { label: "Cursive Script", category: "aesthetic", val: mapText(txt, charMaps.scriptCursive) },
            { label: "Bold Cursive", category: "aesthetic", val: mapText(txt, charMaps.boldScript) },
            { label: "Italic Serif", category: "aesthetic", val: mapText(txt, charMaps.italicSerif) },
            { label: "Small Caps", category: "bold", val: mapText(txt, charMaps.smallCaps) },
            { label: "Double Struck (Hollow)", category: "aesthetic", val: mapText(txt, charMaps.doubleStruck) },
            { label: "Medieval Fraktur", category: "gothic", val: mapText(txt, charMaps.gothicFraktur) },
            { label: "Bubble Circles", category: "symbols", val: mapText(txt, charMaps.bubbles) },
            { label: "Angelic Wings", category: "symbols", val: `𓆩♡𓆪 ${txt} 𓆩♡𓆪` },
            { label: "Sparkle Accents", category: "symbols", val: `˗ˏˋ ${txt} ˎˊ˗` },
            { label: "Ethereal Clouds", category: "symbols", val: `☁️ ﾟ•┈୨ ${txt} ୧┈•ﾟ☁️` },
            { label: "Heart Frames", category: "symbols", val: `♡ ̆̈ ${txt} ♡ ̆̈` },
            { label: "Vaporwave Spaced", category: "aesthetic", val: txt.split('').join(' ') },
            { label: "Japanese Brackets", category: "symbols", val: `【 ${txt} 】` }
        ];

        const filtered = fontDefinitions.filter(item => {
            return currentFilter === 'all' || item.category === currentFilter;
        });

        grid.innerHTML = filtered.map((item, idx) => `
            <div class="ifgFontCard">
                <div class="ifgFontInfo">
                    <div class="ifgFontLabel">${item.label}</div>
                    <div class="ifgFontText" id="fontVal_${idx}">${item.val}</div>
                </div>
                <button class="ifgCopyBtn" onclick="copyFont(this, 'fontVal_${idx}')">
                    <i class="fas fa-copy"></i> Copy
                </button>
            </div>
        `).join('');
    }

    window.copyFont = function(btn, textId) {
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
            renderFonts();
        });
    });

    input.addEventListener('input', renderFonts);
    renderFonts();
});
</script>
@endpush
@endsection
