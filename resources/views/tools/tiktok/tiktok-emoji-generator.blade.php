@extends('layouts.app', ['title' => 'TikTok Emoji Generator - Secret TikTok Emojis & Aesthetic Combos', 'platforms' => $platforms])

@section('content')
<style>
    .tegWrap {
        max-width: 920px;
        margin: 0 auto;
        font-family: inherit;
    }
    .tegHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .tegBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(234,179,8,0.15) 0%, rgba(255,0,80,0.12) 100%);
        color: #ca8a04;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .tegTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .tegSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .tegCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .tegSearchBox {
        position: relative;
        margin-bottom: 20px;
    }
    .tegInputIcon {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 16px;
    }
    .tegSearchInput {
        width: 100%;
        padding: 14px 16px 14px 44px;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        font-size: 15px;
        outline: none;
        transition: all 0.2s;
    }
    .tegSearchInput:focus {
        border-color: #eab308;
        box-shadow: 0 0 0 3px rgba(234,179,8,0.18);
    }

    /* Filter Tabs */
    .tegTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 24px;
    }
    .tegTab {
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
    .tegTab:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    .tegTab.active {
        background: #eab308;
        color: #ffffff;
        border-color: #eab308;
    }

    /* Emojis Grid */
    .tegGrid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 12px;
    }
    .tegItem {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        cursor: pointer;
        transition: all 0.15s;
    }
    .tegItem:hover {
        background: #ffffff;
        border-color: #eab308;
        box-shadow: 0 4px 12px rgba(234,179,8,0.12);
        transform: translateY(-2px);
    }
    .tegEmojiIcon {
        font-size: 24px;
        flex-shrink: 0;
        line-height: 1;
    }
    .tegInfo {
        flex: 1;
        overflow: hidden;
    }
    .tegName {
        font-size: 13px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .tegCode {
        font-size: 11px;
        color: #64748b;
        font-family: monospace;
    }
    .tegCopyBtn {
        padding: 6px 10px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        color: #475569;
        transition: all 0.15s;
    }
    .tegItem:hover .tegCopyBtn {
        background: #eab308;
        color: #ffffff;
        border-color: #eab308;
    }

    .tegGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .tegGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .tegGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="tegWrap">
    <div class="tegHeader">
        <div class="tegBadge"><i class="fas fa-face-smile"></i> Secret Codes & Aesthetic Combos</div>
        <h1 class="tegTitle">TikTok Emoji Generator</h1>
        <p class="tegSub">Discover and copy secret TikTok native emoji shortcodes (like [smile], [cry], [loveface]), aesthetic emoji combinations, and cute Kaomojis with one click.</p>
    </div>

    <div class="tegCard">
        <div class="tegSearchBox">
            <i class="fas fa-magnifying-glass tegInputIcon"></i>
            <input type="text" id="tegSearchInput" class="tegSearchInput" placeholder="Search emojis, secret codes, moods, or aesthetics...">
        </div>

        <div class="tegTabs">
            <button class="tegTab active" data-filter="all">All Emojis</button>
            <button class="tegTab" data-filter="secret">Secret TikTok Codes [brackets]</button>
            <button class="tegTab" data-filter="combos">Aesthetic Combos</button>
            <button class="tegTab" data-filter="kaomoji">Cute Kaomojis (ASCII)</button>
            <button class="tegTab" data-filter="vibes">Vibes & Moods</button>
        </div>

        <div id="tegGrid" class="tegGrid">
            <!-- Populated via JS -->
        </div>

        <div class="tegGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #ca8a04;"></i> How Secret TikTok Emojis Work</h4>
            <ul class="tegGuideList">
                <li><strong>Using Shortcodes in Comments:</strong> When you type bracket shortcodes like <code>[cry]</code>, <code>[loveface]</code>, <code>[yummy]</code>, or <code>[wronged]</code> into a TikTok comment or caption, TikTok automatically converts them into exclusive animated custom emojis.</li>
                <li><strong>Aesthetic Pairs for Bios:</strong> Aesthetic emoji combos (e.g. <code>🧸🧺🥞</code> or <code>🕊️✨🕯️</code>) give your profile bio a unified color scheme and mood.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('tegSearchInput');
    const grid = document.getElementById('tegGrid');
    const tabs = document.querySelectorAll('.tegTab');

    let currentFilter = 'all';

    const emojiData = [
        // Secret TikTok Shortcodes
        { icon: "😊", name: "Smile", code: "[smile]", category: "secret", desc: "Classic blushing happy face" },
        { icon: "😭", name: "Cry", code: "[cry]", category: "secret", desc: "Tears streaming down face" },
        { icon: "🥰", name: "Love Face", code: "[loveface]", category: "secret", desc: "Eyes with heart pupils" },
        { icon: "🤤", name: "Yummy", code: "[yummy]", category: "secret", desc: "Delicious food craving" },
        { icon: "😴", name: "Nap", code: "[nap]", category: "secret", desc: "Sleeping peacefully" },
        { icon: "😱", name: "Scream", code: "[scream]", category: "secret", desc: "Blue scared face" },
        { icon: "🥺", name: "Wronged / Shy", code: "[wronged]", category: "secret", desc: "Two fingers pointing together" },
        { icon: "😏", name: "Heh / Smug", code: "[heh]", category: "secret", desc: "Confident smirk" },
        { icon: "😎", name: "Cool", code: "[cool]", category: "secret", desc: "Sunglasses avatar" },
        { icon: "🤬", name: "Angry", code: "[angry]", category: "secret", desc: "Red cursing expression" },
        { icon: "🤩", name: "Proud", code: "[proud]", category: "secret", desc: "Starry glowing face" },
        { icon: "🤡", name: "Clown", code: "[clown]", category: "secret", desc: "Foolish playful clown" },
        { icon: "😳", name: "Astonish", code: "[astonish]", category: "secret", desc: "Wide-eyed jaw dropped" },
        { icon: "😈", name: "Wicked", code: "[wicked]", category: "secret", desc: "Purple mischievous devil" },
        { icon: "🤐", name: "Speechless", code: "[speechless]", category: "secret", desc: "Sweating no words" },

        // Aesthetic Combos
        { icon: "🕊️✨🕯️", name: "White Minimalist", code: "🕊️✨🕯️", category: "combos", desc: "Ethereal clean aesthetic" },
        { icon: "🧸🧺🥞", name: "Warm Cottagecore", code: "🧸🧺🥞", category: "combos", desc: "Cozy brown aesthetic" },
        { icon: "🍓🍰🧃", name: "Sweet Bakery", code: "🍓🍰🧃", category: "combos", desc: "Cute foodie vibes" },
        { icon: "🖤🕷️🦇", name: "Dark Gothic", code: "🖤🕷️🦇", category: "combos", desc: "Alternative e-girl vibe" },
        { icon: "🌊🏄‍♂️🌴", name: "Summer Beach", code: "🌊🏄‍♂️🌴", category: "combos", desc: "Tropical vacation vibes" },
        { icon: "🚀📈💼", name: "Business Hustle", code: "🚀📈💼", category: "combos", desc: "Growth & finance" },
        { icon: "🌸🎀🩰", name: "Soft Balletcore", code: "🌸🎀🩰", category: "combos", desc: "Pink pastel feminine" },
        { icon: "⚡🎬🍿", name: "Cinema & Hype", code: "⚡🎬🍿", category: "combos", desc: "High energy entertainment" },

        // Cute Kaomojis
        { icon: "(｡♥‿♥｡)", name: "Heart Eyes", code: "(｡♥‿♥｡)", category: "kaomoji", desc: "In love expression" },
        { icon: "(づ｡◕‿‿◕｡)づ", name: "Big Hug", code: "(づ｡◕‿‿◕｡)づ", category: "kaomoji", desc: "Warm hugging arms" },
        { icon: "¯\\_(ツ)_/¯", name: "Shrug", code: "¯\\_(ツ)_/¯", category: "kaomoji", desc: "I don't know shrug" },
        { icon: "(ง'̀-'́)ง", name: "Fight Me", code: "(ง'̀-'́)ง", category: "kaomoji", desc: "Playful boxer fists" },
        { icon: "(◕‿◕✿)", name: "Flower Girl", code: "(◕‿◕✿)", category: "kaomoji", desc: "Sweet smiling face" },
        { icon: "ʕ•ᴥ•ʔ", name: "Cute Bear", code: "ʕ•ᴥ•ʔ", category: "kaomoji", desc: "Teddy bear face" },
        { icon: "(ಥ﹏ಥ)", name: "Sobbing Cry", code: "(ಥ﹏ಥ)", category: "kaomoji", desc: "Emotional tearing face" },
        { icon: "(╯°□°）╯︵ ┻━┻", name: "Table Flip", code: "(╯°□°）╯︵ ┻━┻", category: "kaomoji", desc: "Dramatic angry flip" },

        // Vibes & Moods
        { icon: "✨ ‧͙⁺˚*･༓☾", name: "Moon Witch", code: "✨ ‧͙⁺˚*･༓☾", category: "vibes", desc: "Mystical night sky" },
        { icon: "ʚ♡⃛ɞ", name: "Heart Ribbon", code: "ʚ♡⃛ɞ", category: "vibes", desc: "Aesthetic wing heart" },
        { icon: "˗ˏˋ ★ ˎˊ˗", name: "Star Sparkle", code: "˗ˏˋ ★ ˎˊ˗", category: "vibes", desc: "Bright accent star" },
        { icon: "𓆩♡𓆪", name: "Angelic Frame", code: "𓆩♡𓆪", category: "vibes", desc: "Wings with love" }
    ];

    function renderEmojis() {
        const query = searchInput.value.trim().toLowerCase();

        const filtered = emojiData.filter(item => {
            const matchesFilter = currentFilter === 'all' || item.category === currentFilter;
            const matchesSearch = !query ||
                item.name.toLowerCase().includes(query) ||
                item.code.toLowerCase().includes(query) ||
                item.desc.toLowerCase().includes(query);
            return matchesFilter && matchesSearch;
        });

        if (filtered.length === 0) {
            grid.innerHTML = '<div style="grid-column: 1/-1; text-align: center; color: #94a3b8; padding: 30px;">No emojis found matching your query.</div>';
            return;
        }

        grid.innerHTML = filtered.map(item => `
            <div class="tegItem" onclick="copyEmojiCode(this, '${escapeAttr(item.code)}')">
                <div class="tegEmojiIcon">${item.icon}</div>
                <div class="tegInfo">
                    <div class="tegName">${item.name}</div>
                    <div class="tegCode">${item.code}</div>
                </div>
                <button class="tegCopyBtn"><i class="fas fa-copy"></i></button>
            </div>
        `).join('');
    }

    function escapeAttr(str) {
        return str.replace(/'/g, "\\'").replace(/"/g, "&quot;");
    }

    window.copyEmojiCode = function(card, code) {
        navigator.clipboard.writeText(code).then(() => {
            const btn = card.querySelector('.tegCopyBtn');
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i>';
            card.style.borderColor = '#22c55e';
            setTimeout(() => {
                btn.innerHTML = orig;
                card.style.borderColor = '';
            }, 1500);
        });
    };

    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            tabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            currentFilter = this.getAttribute('data-filter');
            renderEmojis();
        });
    });

    searchInput.addEventListener('input', renderEmojis);

    renderEmojis();
});
</script>
@endpush
@endsection
