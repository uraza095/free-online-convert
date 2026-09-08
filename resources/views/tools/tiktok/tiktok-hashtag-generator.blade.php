@extends('layouts.app', ['title' => 'TikTok Hashtag Generator - Viral & Trending TikTok Hashtags', 'platforms' => $platforms])

@section('content')
<style>
    .htgWrap {
        max-width: 920px;
        margin: 0 auto;
        font-family: inherit;
    }
    .htgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .htgBadge {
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
    .htgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .htgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .htgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .htgSearchBox {
        display: flex;
        gap: 12px;
        margin-bottom: 16px;
    }
    @media(max-width: 600px) {
        .htgSearchBox { flex-direction: column; }
    }
    .htgInputWrap {
        position: relative;
        flex: 1;
    }
    .htgInputIcon {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 16px;
    }
    .htgInput {
        width: 100%;
        padding: 14px 16px 14px 44px;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        font-size: 15px;
        outline: none;
        transition: all 0.2s;
    }
    .htgInput:focus {
        border-color: #db2777;
        box-shadow: 0 0 0 3px rgba(219,39,119,0.15);
    }
    .htgBtn {
        padding: 14px 24px;
        background: linear-gradient(135deg, #db2777 0%, #be185d 50%, #0f172a 100%);
        color: #ffffff;
        border: none;
        border-radius: 12px;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        white-space: nowrap;
    }
    .htgBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(219,39,119,0.25);
    }

    /* Popular Niche Pills */
    .htgPillWrap {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        align-items: center;
        margin-bottom: 24px;
    }
    .htgPillLabel {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
    }
    .htgPill {
        background: #f1f5f9;
        color: #475569;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        border: 1px solid #e2e8f0;
        transition: all 0.15s;
    }
    .htgPill:hover {
        background: #e2e8f0;
        color: #0f172a;
    }

    /* Action bar */
    .htgActionRow {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 1px solid #e2e8f0;
    }
    .htgCountBadge {
        font-size: 13px;
        font-weight: 700;
        color: #0f172a;
    }
    .htgSmallBtn {
        padding: 6px 14px;
        background: #fdf2f8;
        color: #db2777;
        border: 1px solid #fbcfe8;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s;
    }
    .htgSmallBtn:hover {
        background: #db2777;
        color: #fff;
    }

    /* Tags Grid */
    .htgTagsGrid {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 24px;
    }
    .htgTagCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 8px 12px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 13.5px;
        font-weight: 600;
        color: #0f172a;
        transition: all 0.15s;
        cursor: pointer;
    }
    .htgTagCard:hover {
        border-color: #db2777;
        background: #fff1f2;
    }
    .htgTagCard.selected {
        background: #db2777;
        color: #ffffff;
        border-color: #db2777;
    }
    .htgTagCard .copyIcon {
        font-size: 11px;
        opacity: 0.6;
    }

    .htgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
    }
    .htgGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .htgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="htgWrap">
    <div class="htgHeader">
        <div class="htgBadge"><i class="fas fa-hashtag"></i> Viral Reach & Discovery</div>
        <h1 class="htgTitle">TikTok Hashtag Generator</h1>
        <p class="htgSub">Generate high-converting, trending, and niche-specific TikTok hashtags to boost FYP distribution and video SEO reach.</p>
    </div>

    <div class="htgCard">
        <div class="htgSearchBox">
            <div class="htgInputWrap">
                <i class="fas fa-magnifying-glass htgInputIcon"></i>
                <input type="text" id="htgInput" class="htgInput" placeholder="Enter keyword or topic (e.g. fitness, recipes, comedy, travel)" value="tiktok growth">
            </div>
            <button id="htgGenBtn" class="htgBtn">
                <i class="fas fa-wand-magic-sparkles"></i> Generate Hashtags
            </button>
        </div>

        <div class="htgPillWrap">
            <span class="htgPillLabel">Trending Niches:</span>
            <span class="htgPill" onclick="searchTag('fitness')">Fitness</span>
            <span class="htgPill" onclick="searchTag('food recipes')">Food Recipes</span>
            <span class="htgPill" onclick="searchTag('dropshipping')">Dropshipping</span>
            <span class="htgPill" onclick="searchTag('beauty skincare')">Beauty & Skincare</span>
            <span class="htgPill" onclick="searchTag('gaming')">Gaming</span>
            <span class="htgPill" onclick="searchTag('travel vlog')">Travel Vlog</span>
            <span class="htgPill" onclick="searchTag('comedy memes')">Comedy & Memes</span>
        </div>

        <div class="htgActionRow">
            <div class="htgCountBadge" id="htgTagCount">25 Hashtags Generated</div>
            <div style="display: flex; gap: 8px;">
                <button id="htgCopySelectedBtn" class="htgSmallBtn"><i class="fas fa-copy"></i> Copy Selected</button>
                <button id="htgCopyAllBtn" class="htgSmallBtn" style="background: #db2777; color: #fff;"><i class="fas fa-clipboard-list"></i> Copy All</button>
            </div>
        </div>

        <div id="htgTagsContainer" class="htgTagsGrid">
            <!-- Badges rendered by JS -->
        </div>

        <div class="htgGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #db2777;"></i> How to Maximize TikTok Hashtags in 2026</h4>
            <ul class="htgGuideList">
                <li><strong>Click Tags to Select:</strong> Tap any hashtag cards above to select only the ones you want, then click <em>Copy Selected</em>.</li>
                <li><strong>The 5-Tag Formula:</strong> Combine 2 broad niche tags, 2 specific video topic tags, and 1 community engagement tag.</li>
                <li><strong>Avoid Tag Stuffing:</strong> Stick to 4–7 relevant hashtags per video to keep your categorization signals crisp and avoid algorithmic penalties.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('htgInput');
    const genBtn = document.getElementById('htgGenBtn');
    const copyAllBtn = document.getElementById('htgCopyAllBtn');
    const copySelectedBtn = document.getElementById('htgCopySelectedBtn');
    const tagsContainer = document.getElementById('htgTagsContainer');
    const tagCountEl = document.getElementById('htgTagCount');

    let currentHashtags = [];
    let selectedHashtags = new Set();

    const tagDatabase = {
        'fitness': ['#gymtok', '#fitness', '#workout', '#fitnesstips', '#bodybuilding', '#gymmotivation', '#legday', '#hypertrophy', '#calisthenics', '#fitnessjourney', '#gains', '#homeworkout', '#personaltrainer', '#gymhumor', '#cardio', '#strengthtraining', '#diet', '#gymlife', '#fitcheck', '#deadlift'],
        'food recipes': ['#foodtok', '#easyrecipe', '#cooking', '#quickrecipes', '#dinnerideas', '#foodie', '#baking', '#mealprep', '#comfortfood', '#healthyrecipes', '#airfryer', '#delicious', '#chef', '#foodlover', '#pastalover', '#dessert', '#snackideas', '#homemade', '#streetfood', '#recipeoftheday'],
        'dropshipping': ['#ecommerce', '#shopify', '#dropshipping', '#sidehustle', '#businessowner', '#entrepreneur', '#onlinebusiness', '#passiveincome', '#marketingtips', '#tiktokshop', '#financialfreedom', '#digitalmarketing', '#startabusiness', '#moneytok', '#wealth', '#success', '#investing', '#brandbuilding', '#sales', '#workfromhome'],
        'beauty skincare': ['#skintok', '#beauty', '#skincareroutine', '#makeup', '#grwm', '#makeuptutorial', '#beautytips', '#glowingskin', '#acneprone', '#lipgloss', '#hairtok', '#cleanbeauty', '#sephora', '#skincarehacks', '#aesthetic', '#cosmetics', '#skincareproducts', '#nailinspo', '#makeuphacks', '#selfcare'],
        'gaming': ['#gaming', '#gamer', '#gametok', '#twitch', '#streamer', '#fortnite', '#minecraft', '#callofduty', '#valorant', '#pcgaming', '#playstation', '#xbox', '#gamingclips', '#gamingmemes', '#esports', '#gta', '#gameplay', '#nintendo', '#gamersoftiktok', '#funnygaming'],
        'travel vlog': ['#travel', '#traveltok', '#wanderlust', '#travelvlog', '#vacation', '#explore', '#bucketlist', '#traveltips', '#adventure', '#hiddenplaces', '#traveltiktok', '#nature', '#beautifuldestinations', '#solotravel', '#hotelreview', '#roadtrip', '#traveling', '#paradise', '#travelguide', '#voyage'],
        'comedy memes': ['#comedy', '#memes', '#funny', '#relatable', '#humor', '#joke', '#laugh', '#hilarious', '#comedyvideo', '#funnymoments', '#standup', '#reaction', '#pov', '#skit', '#trendingmemes', '#dankmemes', '#sarcasm', '#lol', '#viralhumor', '#comedyclub']
    };

    window.searchTag = function(topic) {
        input.value = topic;
        generateTags();
    };

    function generateTags() {
        const raw = input.value.trim().toLowerCase();
        let key = raw || 'tiktok growth';

        let tags = tagDatabase[key];

        if (!tags) {
            // Check substring matching in database
            for (const [k, v] of Object.entries(tagDatabase)) {
                if (key.includes(k) || k.includes(key)) {
                    tags = v;
                    break;
                }
            }
        }

        if (!tags) {
            // Algorithmic generator for any custom query
            const clean = key.replace(/[^a-z0-9]/gi, '');
            tags = [
                `#${clean}`, `#${clean}tok`, `#${clean}tips`, `#${clean}viral`, `#${clean}hacks`,
                `#${clean}trends`, `#best${clean}`, `#learn${clean}`, `#daily${clean}`, `#${clean}community`,
                `#${clean}life`, `#${clean}creator`, `#${clean}2026`, `#${clean}secrets`, `#${clean}strategy`,
                `#foryou`, `#fyp`, `#foryoupage`, `#trending`, `#viralvideo`
            ];
        }

        currentHashtags = tags;
        selectedHashtags.clear();
        renderTagsGrid();
    }

    function renderTagsGrid() {
        tagCountEl.textContent = currentHashtags.length + ' Hashtags Generated';
        tagsContainer.innerHTML = currentHashtags.map((tag, idx) => {
            const isSel = selectedHashtags.has(tag);
            return `
                <div class="htgTagCard ${isSel ? 'selected' : ''}" onclick="toggleTag('${tag}')">
                    <span>${tag}</span>
                    <i class="fas fa-${isSel ? 'check' : 'plus'} copyIcon"></i>
                </div>
            `;
        }).join('');
    }

    window.toggleTag = function(tag) {
        if (selectedHashtags.has(tag)) {
            selectedHashtags.delete(tag);
        } else {
            selectedHashtags.add(tag);
        }
        renderTagsGrid();
    };

    copyAllBtn.addEventListener('click', function() {
        if (currentHashtags.length === 0) return;
        const text = currentHashtags.join(' ');
        navigator.clipboard.writeText(text).then(() => {
            const orig = copyAllBtn.innerHTML;
            copyAllBtn.innerHTML = '<i class="fas fa-check"></i> Copied All!';
            setTimeout(() => copyAllBtn.innerHTML = orig, 2000);
        });
    });

    copySelectedBtn.addEventListener('click', function() {
        const arr = Array.from(selectedHashtags);
        if (arr.length === 0) {
            alert('Please tap one or more hashtags to select them first.');
            return;
        }
        const text = arr.join(' ');
        navigator.clipboard.writeText(text).then(() => {
            const orig = copySelectedBtn.innerHTML;
            copySelectedBtn.innerHTML = '<i class="fas fa-check"></i> Copied Selected (' + arr.length + ')!';
            setTimeout(() => copySelectedBtn.innerHTML = orig, 2000);
        });
    });

    genBtn.addEventListener('click', generateTags);
    input.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') generateTags();
    });

    generateTags();
});
</script>
@endpush
@endsection
