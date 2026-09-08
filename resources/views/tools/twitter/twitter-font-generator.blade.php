@extends('layouts.app', ['title' => 'Twitter (X) Font Generator - Fancy Fonts & Aesthetic Text Copy Paste', 'platforms' => $platforms])

@section('content')
<style>
    .tfgWrap {
        max-width: 960px;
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
        background: linear-gradient(135deg, rgba(29, 161, 242, 0.12) 0%, rgba(15, 23, 42, 0.08) 100%);
        color: #0284c7;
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

    .tfgGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-bottom: 20px;
    }
    .tfgLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .tfgTextarea {
        width: 100%;
        padding: 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-family: inherit;
        background: #fff;
        color: #0f172a;
        outline: none;
        transition: all 0.2s;
        min-height: 100px;
        resize: vertical;
    }
    .tfgTextarea:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    /* Style Grid */
    .tfgStylesGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
        margin-top: 20px;
    }
    @media(max-width: 768px) {
        .tfgStylesGrid { grid-template-columns: 1fr; }
    }
    .tfgStyleCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: all 0.15s;
    }
    .tfgStyleCard:hover {
        border-color: #0284c7;
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.06);
    }
    .tfgStyleMeta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }
    .tfgStyleName {
        font-size: 12px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
    }
    .tfgConvertedText {
        font-size: 16px;
        color: #0f172a;
        margin-bottom: 12px;
        word-break: break-word;
        line-height: 1.4;
    }
    .tfgCopyBtn {
        align-self: flex-start;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        padding: 5px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        color: #475569;
        cursor: pointer;
        transition: all 0.15s;
    }
    .tfgCopyBtn:hover {
        background: #0284c7;
        border-color: #0284c7;
        color: #fff;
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
        <div class="tfgBadge"><i class="fab fa-x-twitter"></i> Fancy Fonts & Aesthetic Text Engine</div>
        <h1 class="tfgTitle">Twitter Font Generator</h1>
        <p class="tfgSub">Generate 14+ aesthetic, stylish fonts and symbols for your Twitter display name, bio, and tweets. Copy and paste with 1 click.</p>
    </div>

    <div class="tfgCard">
        <div class="tfgGroup">
            <label class="tfgLabel">Type or Paste Any Text (Live Generator)</label>
            <textarea id="tfgInput" class="tfgTextarea" placeholder="Enter text to style...">Elevate your Twitter presence with custom fonts</textarea>
        </div>

        <div class="tfgStylesGrid" id="tfgGrid">
            <!-- Populated via JS -->
        </div>

        <div class="tfgGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> Using Custom Fonts on Twitter/X</h4>
            <ul class="tfgGuideList">
                <li><strong>Profile Name Branding:</strong> Using Small Caps or Double-Struck in your display name (*e.g., ᴀʟᴇx • 𝕏*) helps your account stand out in notification tabs and reply sections.</li>
                <li><strong>Universal Compatibility:</strong> These characters are universal Unicode glyphs supported by iOS, Android, macOS, and Windows.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('tfgInput');
    const grid = document.getElementById('tfgGrid');

    const fontStyles = {
        smallCaps: {
            name: "Sᴍᴀʟʟ Cᴀᴘs",
            map: (c) => {
                const map = {
                    a:'ᴀ', b:'ʙ', c:'ᴄ', d:'ᴅ', e:'ᴇ', f:'ғ', g:'ɢ', h:'ʜ', i:'ɪ', j:'ᴊ', k:'ᴋ', l:'ʟ', m:'ᴍ',
                    n:'ɴ', o:'ᴏ', p:'ᴘ', q:'ǫ', r:'ʀ', s:'s', t:'ᴛ', u:'ᴜ', v:'ᴠ', w:'ᴡ', x:'x', y:'ʏ', z:'ᴢ'
                };
                return map[c.toLowerCase()] || c;
            }
        },
        boldSerif: {
            name: "𝐁𝐨𝐥𝐝 (𝐒𝐞𝐫𝐢𝐟)",
            map: (c) => {
                const code = c.charCodeAt(0);
                if (code >= 65 && code <= 90) return String.fromCodePoint(0x1D400 + (code - 65));
                if (code >= 97 && code <= 122) return String.fromCodePoint(0x1D41A + (code - 97));
                if (code >= 48 && code <= 57) return String.fromCodePoint(0x1D7CE + (code - 48));
                return c;
            }
        },
        italicSerif: {
            name: "𝐼𝑡𝑎𝑙𝑖𝑐 (𝑆𝑒𝑟𝑖𝑓)",
            map: (c) => {
                const code = c.charCodeAt(0);
                if (code >= 65 && code <= 90) return String.fromCodePoint(0x1D434 + (code - 65));
                if (code >= 97 && code <= 122) return String.fromCodePoint(0x1D44E + (code - 97));
                return c;
            }
        },
        boldItalicSerif: {
            name: "𝑩𝒐𝒍𝒅 𝑰𝒕𝒂𝒍𝒊𝒄 (𝑺𝒆𝒓𝒊𝒇)",
            map: (c) => {
                const code = c.charCodeAt(0);
                if (code >= 65 && code <= 90) return String.fromCodePoint(0x1D468 + (code - 65));
                if (code >= 97 && code <= 122) return String.fromCodePoint(0x1D482 + (code - 97));
                return c;
            }
        },
        fullwidth: {
            name: "Ｗｉｄｅ ／ Ｖａｐｏｒｗａｖｅ",
            map: (c) => {
                const code = c.charCodeAt(0);
                if (code >= 33 && code <= 126) return String.fromCodePoint(0xFF01 + (code - 33));
                if (code === 32) return '\u3000';
                return c;
            }
        },
        squared: {
            name: "🅂🅀🅄🄰🅁🄴 🄱🄾🅇🄴🄳",
            map: (c) => {
                const code = c.charCodeAt(0);
                if (code >= 65 && code <= 90) return String.fromCodePoint(0x1F130 + (code - 65));
                if (code >= 97 && code <= 122) return String.fromCodePoint(0x1F130 + (code - 97));
                return c;
            }
        },
        squaredNegative: {
            name: "🆂🆀🆄🅰🆁🅴 🅱🅻🅰🅲🅺",
            map: (c) => {
                const code = c.charCodeAt(0);
                if (code >= 65 && code <= 90) return String.fromCodePoint(0x1F170 + (code - 65));
                if (code >= 97 && code <= 122) return String.fromCodePoint(0x1F170 + (code - 97));
                return c;
            }
        },
        upsideDown: {
            name: "uʍop ǝpısd∩",
            map: (c) => {
                const flip = {
                    a:'ɐ', b:'q', c:'ɔ', d:'p', e:'ǝ', f:'ɟ', g:'ƃ', h:'ɥ', i:'ı', j:'ɾ', k:'ʞ', l:'l', m:'ɯ',
                    n:'u', o:'o', p:'d', q:'b', r:'ɹ', s:'s', t:'ʇ', u:'n', v:'ʌ', w:'ʍ', x:'x', y:'ʎ', z:'z',
                    A:'∀', B:'𐐒', C:'Ɔ', D:'ᗡ', E:'Ǝ', F:'Ⅎ', G:'⅁', H:'H', I:'I', J:'ſ', K:'ʞ', L:'˥', M:'W',
                    N:'N', O:'O', P:'Ԁ', Q:'Ό', R:'ᴚ', S:'S', T:'⊥', U:'∩', V:'Λ', W:'M', X:'X', Y:'⅄', Z:'Z',
                    '?':'¿', '!':'¡', '.':'˙', ',':'\''
                };
                return flip[c] || c;
            }
        }
    };

    function transformText(str, mapFn) {
        return str.split('').map(mapFn).join('');
    }

    function renderFonts() {
        const raw = input.value.trim() || 'Elevate your Twitter presence with custom fonts';

        grid.innerHTML = Object.keys(fontStyles).map(key => {
            const font = fontStyles[key];
            const formatted = key === 'upsideDown' 
                ? transformText(raw, font.map).split('').reverse().join('')
                : transformText(raw, font.map);

            return `
                <div class="tfgStyleCard">
                    <div>
                        <div class="tfgStyleMeta">
                            <span class="tfgStyleName">${font.name}</span>
                        </div>
                        <div class="tfgConvertedText">${formatted}</div>
                    </div>
                    <button type="button" class="tfgCopyBtn" onclick="copyFontText(this, \`${encodeURIComponent(formatted)}\`)">
                        <i class="far fa-copy"></i> Copy Font
                    </button>
                </div>
            `;
        }).join('');
    }

    window.copyFontText = function(btn, encodedStr) {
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

    input.addEventListener('input', renderFonts);
    renderFonts();
});
</script>
@endpush
@endsection
