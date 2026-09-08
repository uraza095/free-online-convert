@extends('layouts.app', ['title' => 'Twitter (X) Text Formatter - Bold, Italic & Unicode Fonts', 'platforms' => $platforms])

@section('content')
<style>
    .ttfWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ttfHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ttfBadge {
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
    .ttfTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ttfSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ttfCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .ttfGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-bottom: 20px;
    }
    .ttfLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .ttfTextarea {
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
    .ttfTextarea:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    /* Style Grid */
    .ttfStylesGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
        margin-top: 20px;
    }
    @media(max-width: 768px) {
        .ttfStylesGrid { grid-template-columns: 1fr; }
    }
    .ttfStyleCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: all 0.15s;
    }
    .ttfStyleCard:hover {
        border-color: #0284c7;
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.06);
    }
    .ttfStyleMeta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }
    .ttfStyleName {
        font-size: 12px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
    }
    .ttfConvertedText {
        font-size: 16px;
        color: #0f172a;
        margin-bottom: 12px;
        word-break: break-word;
        line-height: 1.4;
    }
    .ttfCopyBtn {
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
    .ttfCopyBtn:hover {
        background: #0284c7;
        border-color: #0284c7;
        color: #fff;
    }

    .ttfGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .ttfGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ttfGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ttfWrap">
    <div class="ttfHeader">
        <div class="ttfBadge"><i class="fab fa-x-twitter"></i> Unicode Typography & Font Styler</div>
        <h1 class="ttfTitle">Twitter Text Formatter</h1>
        <p class="ttfSub">Convert regular text into 10+ stylish Unicode fonts: Bold, Italic, Monospace, Cursive, Gothic, and Strikethrough for tweets, bios, and usernames.</p>
    </div>

    <div class="ttfCard">
        <div class="ttfGroup">
            <label class="ttfLabel">Type or Paste Your Text Below (Updates Live)</label>
            <textarea id="ttfInput" class="ttfTextarea" placeholder="Type words to format...">Make your tweets stand out in the feed</textarea>
        </div>

        <div class="ttfStylesGrid" id="ttfGrid">
            <!-- Populated via JS -->
        </div>

        <div class="ttfGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> How Unicode Fonts Work on X (Twitter)</h4>
            <ul class="ttfGuideList">
                <li><strong>No Formatting Tools Needed:</strong> Twitter doesn't have a native rich-text markdown editor for standard tweets. This tool converts standard Latin letters into native mathematical Unicode symbols that render across all mobile apps, web browsers, and devices.</li>
                <li><strong>Highlight Crucial Hooks:</strong> Use <strong>Bold Sans</strong> for opening hooks or keywords to grab immediate visual focus in busy feeds.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('ttfInput');
    const grid = document.getElementById('ttfGrid');

    const unicodeMaps = {
        boldSans: {
            name: "Bold (Sans-Serif)",
            map: (c) => {
                const code = c.charCodeAt(0);
                if (code >= 65 && code <= 90) return String.fromCodePoint(0x1D5D4 + (code - 65));
                if (code >= 97 && code <= 122) return String.fromCodePoint(0x1D5EE + (code - 97));
                if (code >= 48 && code <= 57) return String.fromCodePoint(0x1D7EC + (code - 48));
                return c;
            }
        },
        italicSans: {
            name: "Italic (Sans-Serif)",
            map: (c) => {
                const code = c.charCodeAt(0);
                if (code >= 65 && code <= 90) return String.fromCodePoint(0x1D608 + (code - 65));
                if (code >= 97 && code <= 122) return String.fromCodePoint(0x1D622 + (code - 97));
                return c;
            }
        },
        boldItalicSans: {
            name: "Bold Italic",
            map: (c) => {
                const code = c.charCodeAt(0);
                if (code >= 65 && code <= 90) return String.fromCodePoint(0x1D63C + (code - 65));
                if (code >= 97 && code <= 122) return String.fromCodePoint(0x1D656 + (code - 97));
                return c;
            }
        },
        monospace: {
            name: "Monospace / Code",
            map: (c) => {
                const code = c.charCodeAt(0);
                if (code >= 65 && code <= 90) return String.fromCodePoint(0x1D670 + (code - 65));
                if (code >= 97 && code <= 122) return String.fromCodePoint(0x1D68A + (code - 97));
                if (code >= 48 && code <= 57) return String.fromCodePoint(0x1D7F6 + (code - 48));
                return c;
            }
        },
        doubleStruck: {
            name: "Double-Struck / Blackboard",
            map: (c) => {
                const code = c.charCodeAt(0);
                if (code >= 65 && code <= 90) return String.fromCodePoint(0x1D538 + (code - 65));
                if (code >= 97 && code <= 122) return String.fromCodePoint(0x1D552 + (code - 97));
                if (code >= 48 && code <= 57) return String.fromCodePoint(0x1D7D8 + (code - 48));
                return c;
            }
        },
        gothic: {
            name: "Gothic / Fraktur",
            map: (c) => {
                const code = c.charCodeAt(0);
                if (code >= 65 && code <= 90) return String.fromCodePoint(0x1D56C + (code - 65));
                if (code >= 97 && code <= 122) return String.fromCodePoint(0x1D586 + (code - 97));
                return c;
            }
        },
        script: {
            name: "Cursive / Script",
            map: (c) => {
                const code = c.charCodeAt(0);
                if (code >= 65 && code <= 90) return String.fromCodePoint(0x1D49C + (code - 65));
                if (code >= 97 && code <= 122) return String.fromCodePoint(0x1D4B6 + (code - 97));
                return c;
            }
        },
        strikethrough: {
            name: "Strikethrough",
            map: (c) => c + '\u0336'
        },
        underline: {
            name: "Underline",
            map: (c) => c + '\u0332'
        },
        circled: {
            name: "Circled / Bubble",
            map: (c) => {
                const code = c.charCodeAt(0);
                if (code >= 65 && code <= 90) return String.fromCodePoint(0x24B6 + (code - 65));
                if (code >= 97 && code <= 122) return String.fromCodePoint(0x24D0 + (code - 97));
                if (code >= 49 && code <= 57) return String.fromCodePoint(0x2460 + (code - 49));
                if (code === 48) return '\u24EA';
                return c;
            }
        }
    };

    function transformText(str, mapFn) {
        return str.split('').map(mapFn).join('');
    }

    function renderFormats() {
        const raw = input.value.trim() || 'Make your tweets stand out in the feed';

        grid.innerHTML = Object.keys(unicodeMaps).map(key => {
            const font = unicodeMaps[key];
            const formatted = transformText(raw, font.map);

            return `
                <div class="ttfStyleCard">
                    <div>
                        <div class="ttfStyleMeta">
                            <span class="ttfStyleName">${font.name}</span>
                        </div>
                        <div class="ttfConvertedText">${formatted}</div>
                    </div>
                    <button type="button" class="ttfCopyBtn" onclick="copyFormattedText(this, \`${encodeURIComponent(formatted)}\`)">
                        <i class="far fa-copy"></i> Copy Font
                    </button>
                </div>
            `;
        }).join('');
    }

    window.copyFormattedText = function(btn, encodedStr) {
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

    input.addEventListener('input', renderFormats);
    renderFormats();
});
</script>
@endpush
@endsection
