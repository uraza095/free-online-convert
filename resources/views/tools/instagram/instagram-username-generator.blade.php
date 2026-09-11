@extends('layouts.app', ['title' => 'Instagram Username Generator - Aesthetic, Rare & Brand Handles', 'platforms' => $platforms])

@section('content')
<style>
    .iugWrap {
        max-width: 920px;
        margin: 0 auto;
        font-family: inherit;
    }
    .iugHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .iugBadge {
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
    .iugTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .iugSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .iugCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .iugGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .iugGrid { grid-template-columns: 1fr; }
    }
    .iugGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .iugGroupFull {
        grid-column: 1 / -1;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .iugLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .iugInput, .iugSelect {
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
    .iugInput:focus, .iugSelect:focus {
        border-color: #e1306c;
        box-shadow: 0 0 0 3px rgba(225,48,108,0.15);
    }
    .iugBtn {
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
    .iugBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(225,48,108,0.25);
    }

    /* Category Filter Tabs */
    .iugTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin: 24px 0 16px;
    }
    .iugTab {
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
    .iugTab:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    .iugTab.active {
        background: #e1306c;
        color: #ffffff;
        border-color: #e1306c;
    }

    /* Handles Output Grid */
    .iugHandlesGrid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
        gap: 12px;
    }
    .iugHandleCard {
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
    .iugHandleCard:hover {
        background: #ffffff;
        border-color: #e1306c;
        box-shadow: 0 4px 12px rgba(225,48,108,0.12);
        transform: translateY(-2px);
    }
    .iugHandleName {
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .iugHandleStyle {
        font-size: 11px;
        color: #64748b;
        margin-top: 2px;
    }
    .iugCopyBtn {
        padding: 6px 10px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        color: #475569;
        transition: all 0.15s;
        flex-shrink: 0;
    }
    .iugHandleCard:hover .iugCopyBtn {
        background: #e1306c;
        color: #ffffff;
        border-color: #e1306c;
    }

    .iugGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .iugGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .iugGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="iugWrap">
    <div class="iugHeader">
        <div class="iugBadge"><i class="fa-brands fa-instagram"></i> Brand & Aesthetic Handle Generator</div>
        <h1 class="iugTitle">Instagram Username Generator</h1>
        <p class="iugSub">Generate clean, memorable, stylish, aesthetic, creator, and business Instagram usernames tailored to your name or niche with one click.</p>
    </div>

    <div class="iugCard">
        <div class="iugGrid">
            <div class="iugGroup">
                <label class="iugLabel">Name or Seed Word</label>
                <input type="text" id="iugSeed" class="iugInput" placeholder="e.g. sophia, aesthetic, studio, fitness" value="sophia">
            </div>

            <div class="iugGroup">
                <label class="iugLabel">Niche / Industry</label>
                <select id="iugNiche" class="iugSelect">
                    <option value="Aesthetic & Lifestyle" selected>Aesthetic & Lifestyle</option>
                    <option value="Photography & Art">Photography & Art</option>
                    <option value="Fashion & Beauty">Fashion & Beauty</option>
                    <option value="Fitness & Health">Fitness & Health</option>
                    <option value="Business & Studio">Business & Studio</option>
                    <option value="Travel & Adventure">Travel & Adventure</option>
                </select>
            </div>
        </div>

        <button id="iugGenBtn" class="iugBtn">
            <i class="fas fa-wand-magic-sparkles"></i> Generate Instagram Usernames
        </button>

        <div class="iugTabs">
            <button class="iugTab active" data-filter="all">All Handles</button>
            <button class="iugTab" data-filter="stylish">Stylish & Fancy</button>
            <button class="iugTab" data-filter="aesthetic">Aesthetic & Soft</button>
            <button class="iugTab" data-filter="creator">Creator & Personal</button>
            <button class="iugTab" data-filter="studio">Brand & Studio</button>
            <button class="iugTab" data-filter="minimal">Minimal & Rare</button>
        </div>

        <div id="iugHandlesGrid" class="iugHandlesGrid">
            <!-- Populated via JS -->
        </div>

        <div class="iugGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #e1306c;"></i> Instagram Username Rules & Best Practices</h4>
            <ul class="iugGuideList">
                <li><strong>Instagram Character Limit:</strong> Usernames can be up to 30 characters long and can only contain letters, numbers, periods (.), and underscores (_).</li>
                <li><strong>Keep it Easy to Spell:</strong> Avoid excessive repeating numbers or confusing underscores (e.g. <code>___sophia_12984___</code>) so followers can search for you effortlessly.</li>
                <li><strong>Prefix & Suffix Hacks:</strong> If your exact name is taken, add professional or aesthetic affixes like <code>the</code>, <code>by</code>, <code>iam</code>, <code>.studio</code>, or <code>.official</code>.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const seedInput = document.getElementById('iugSeed');
    const nicheSelect = document.getElementById('iugNiche');
    const genBtn = document.getElementById('iugGenBtn');
    const grid = document.getElementById('iugHandlesGrid');
    const tabs = document.querySelectorAll('.iugTab');

    let currentFilter = 'all';
    let handlesData = [];

    function generateHandles() {
        const raw = seedInput.value.trim().toLowerCase();
        const base = raw.replace(/[^a-z0-9]/g, '') || 'insta';

        handlesData = [
            // Stylish & Fancy
            { name: `꧁༒${base}༒꧂`, style: "Stylish Ornament", category: "stylish" },
            { name: `★${base}★`, style: "Stylish Star", category: "stylish" },
            { name: `⚡${base}⚡`, style: "Stylish Bolt", category: "stylish" },
            { name: `亗${base}亗`, style: "Stylish Crown", category: "stylish" },
            { name: `༺${base}༻`, style: "Stylish Flourish", category: "stylish" },
            { name: `×͜×_${base}`, style: "Stylish Gamer", category: "stylish" },

            // Aesthetic & Soft
            { name: `${base}.aesthetic`, style: "Aesthetic", category: "aesthetic" },
            { name: `vibe.with.${base}`, style: "Aesthetic", category: "aesthetic" },
            { name: `soft.${base}`, style: "Aesthetic", category: "aesthetic" },
            { name: `${base}.glow`, style: "Aesthetic", category: "aesthetic" },
            { name: `cloudy.${base}`, style: "Aesthetic", category: "aesthetic" },
            { name: `${base}.diary`, style: "Aesthetic", category: "aesthetic" },

            // Creator & Personal
            { name: `iam${base}`, style: "Creator", category: "creator" },
            { name: `the.${base}`, style: "Creator", category: "creator" },
            { name: `by${base}`, style: "Creator", category: "creator" },
            { name: `${base}.creates`, style: "Creator", category: "creator" },
            { name: `meet${base}`, style: "Creator", category: "creator" },
            { name: `${base}.daily`, style: "Creator", category: "creator" },

            // Brand & Studio
            { name: `${base}.studio`, style: "Brand", category: "studio" },
            { name: `${base}.co`, style: "Brand", category: "studio" },
            { name: `${base}.collective`, style: "Brand", category: "studio" },
            { name: `${base}.official`, style: "Brand", category: "studio" },
            { name: `${base}.media`, style: "Brand", category: "studio" },
            { name: `houseof${base}`, style: "Brand", category: "studio" },

            // Minimal & Rare
            { name: `_${base}_`, style: "Minimal", category: "minimal" },
            { name: `${base}x`, style: "Minimal", category: "minimal" },
            { name: `its.${base}`, style: "Minimal", category: "minimal" },
            { name: `${base}.hq`, style: "Minimal", category: "minimal" },
            { name: `real${base}`, style: "Minimal", category: "minimal" },
            { name: `${base}.lab`, style: "Minimal", category: "minimal" }
        ];

        renderHandles();
    }

    function renderHandles() {
        const filtered = handlesData.filter(item => {
            return currentFilter === 'all' || item.category === currentFilter;
        });

        grid.innerHTML = filtered.map(item => `
            <div class="iugHandleCard" onclick="copyHandle(this, '@${item.name}')">
                <div>
                    <div class="iugHandleName">@${item.name}</div>
                    <div class="iugHandleStyle">${item.style}</div>
                </div>
                <button class="iugCopyBtn"><i class="fas fa-copy"></i></button>
            </div>
        `).join('');
    }

    window.copyHandle = function(card, handle) {
        navigator.clipboard.writeText(handle).then(() => {
            const btn = card.querySelector('.iugCopyBtn');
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
            renderHandles();
        });
    });

    genBtn.addEventListener('click', generateHandles);
    seedInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') generateHandles();
    });

    generateHandles();
});
</script>
@endpush
@endsection
