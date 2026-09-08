@extends('layouts.app', ['title' => 'Twitter (X) Fancy Text Generator - Decorative Symbols & Kaomoji', 'platforms' => $platforms])

@section('content')
<style>
    .tftWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .tftHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .tftBadge {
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
    .tftTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .tftSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .tftCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .tftGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-bottom: 20px;
    }
    .tftLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .tftTextarea {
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
    .tftTextarea:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    /* Style Grid */
    .tftStylesGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
        margin-top: 20px;
    }
    @media(max-width: 768px) {
        .tftStylesGrid { grid-template-columns: 1fr; }
    }
    .tftStyleCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: all 0.15s;
    }
    .tftStyleCard:hover {
        border-color: #0284c7;
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.06);
    }
    .tftStyleMeta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }
    .tftStyleName {
        font-size: 12px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
    }
    .tftConvertedText {
        font-size: 16px;
        color: #0f172a;
        margin-bottom: 12px;
        word-break: break-word;
        line-height: 1.4;
    }
    .tftCopyBtn {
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
    .tftCopyBtn:hover {
        background: #0284c7;
        border-color: #0284c7;
        color: #fff;
    }

    .tftGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .tftGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .tftGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="tftWrap">
    <div class="tftHeader">
        <div class="tftBadge"><i class="fab fa-x-twitter"></i> Decorative Text & Kaomoji Styler</div>
        <h1 class="tftTitle">Twitter Fancy Text Generator</h1>
        <p class="tftSub">Generate decorative, aesthetic borders, sparkle symbols, wings, brackets, and stylish Kaomoji text for Twitter bios, usernames, and tweets.</p>
    </div>

    <div class="tftCard">
        <div class="tftGroup">
            <label class="tftLabel">Enter Your Text (Instant Decoration)</label>
            <textarea id="tftInput" class="tftTextarea" placeholder="Enter text to decorate...">Aesthetic Vibes</textarea>
        </div>

        <div class="tftStylesGrid" id="tftGrid">
            <!-- Populated via JS -->
        </div>

        <div class="tftGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> Creative Ways to Use Fancy Decorative Text</h4>
            <ul class="tftGuideList">
                <li><strong>Aesthetic Twitter Bios:</strong> Frame your bio headings with sparkle stars <em>(✧･ﾟ:* Text *:･ﾟ✧)</em> or angel wings <em>(꧁ Text ꧂)</em> for distinctive personal branding.</li>
                <li><strong>Announcement Callouts:</strong> Use arrow-bracketed borders <em>(【 Text 】)</em> to highlight critical tweet announcements or links.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('tftInput');
    const grid = document.getElementById('tftGrid');

    const fancyStyles = [
        {
            name: "Sparkles & Stars",
            apply: (t) => `✧･ﾟ: *✧ ${t} ✧*:･ﾟ✧`
        },
        {
            name: "Angel Wings",
            apply: (t) => `꧁༺ ${t} ༻꧂`
        },
        {
            name: "Japanese Brackets",
            apply: (t) => `【 ${t} 】`
        },
        {
            name: "Heart Frames",
            apply: (t) => `♥*♡∞:｡.｡ ${t} ｡.｡:∞♡*♥`
        },
        {
            name: "Crown Royal",
            apply: (t) => `👑 ${t} 👑`
        },
        {
            name: "Lightning Shock",
            apply: (t) => `⚡ ${t} ⚡`
        },
        {
            name: "Cyber Aesthetic",
            apply: (t) => `░▒▓█ ${t} █▓▒░`
        },
        {
            name: "Geometric Diamonds",
            apply: (t) => `◈ ━━━━ ${t} ━━━━ ◈`
        },
        {
            name: "Happy Kaomoji Frame",
            apply: (t) => `(✿◠‿◠) ✨ ${t} ✨`
        },
        {
            name: "Flower Blossom",
            apply: (t) => `🌸 ｡ﾟ•┈ ${t} ┈•ﾟ｡ 🌸`
        }
    ];

    function renderFancy() {
        const raw = input.value.trim() || 'Aesthetic Vibes';

        grid.innerHTML = fancyStyles.map(item => {
            const formatted = item.apply(raw);

            return `
                <div class="tftStyleCard">
                    <div>
                        <div class="tftStyleMeta">
                            <span class="tftStyleName">${item.name}</span>
                        </div>
                        <div class="tftConvertedText">${formatted}</div>
                    </div>
                    <button type="button" class="tftCopyBtn" onclick="copyFancyText(this, \`${encodeURIComponent(formatted)}\`)">
                        <i class="far fa-copy"></i> Copy Decorated Text
                    </button>
                </div>
            `;
        }).join('');
    }

    window.copyFancyText = function(btn, encodedStr) {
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

    input.addEventListener('input', renderFancy);
    renderFancy();
});
</script>
@endpush
@endsection
