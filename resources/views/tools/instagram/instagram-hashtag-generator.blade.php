@extends('layouts.app', ['title' => 'Instagram Hashtag Generator - Best Trending & Niche Hashtags for Reach', 'platforms' => $platforms])

@section('content')
<style>
    .ihgWrap {
        max-width: 920px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ihgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ihgBadge {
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
    .ihgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ihgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ihgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .ihgSearchBox {
        display: flex;
        gap: 12px;
        margin-bottom: 16px;
    }
    @media(max-width: 600px) {
        .ihgSearchBox { flex-direction: column; }
    }
    .ihgInputWrap {
        position: relative;
        flex: 1;
    }
    .ihgInputIcon {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 16px;
    }
    .ihgInput {
        width: 100%;
        padding: 14px 16px 14px 44px;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        font-size: 15px;
        outline: none;
        transition: all 0.2s;
    }
    .ihgInput:focus {
        border-color: #e1306c;
        box-shadow: 0 0 0 3px rgba(225,48,108,0.15);
    }
    .ihgBtn {
        padding: 14px 24px;
        background: linear-gradient(135deg, #e1306c 0%, #833ab4 50%, #405de6 100%);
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
    .ihgBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(225,48,108,0.25);
    }

    /* Popular Niche Pills */
    .ihgPillWrap {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        align-items: center;
        margin-bottom: 24px;
    }
    .ihgPillLabel {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
    }
    .ihgPill {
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
    .ihgPill:hover {
        background: #e2e8f0;
        color: #0f172a;
    }

    /* 3-Tier Strategy Tabs */
    .ihgTabs {
        display: flex;
        gap: 8px;
        background: #f8fafc;
        padding: 4px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        margin-bottom: 20px;
    }
    .ihgTab {
        flex: 1;
        text-align: center;
        padding: 9px 12px;
        font-size: 13px;
        font-weight: 700;
        color: #64748b;
        background: transparent;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .ihgTab.active {
        background: #ffffff;
        color: #e1306c;
        box-shadow: 0 2px 6px rgba(0,0,0,0.06);
    }

    /* Action bar */
    .ihgActionRow {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 1px solid #e2e8f0;
    }
    .ihgCountBadge {
        font-size: 13px;
        font-weight: 700;
        color: #0f172a;
    }
    .ihgSmallBtn {
        padding: 6px 14px;
        background: #fff1f2;
        color: #e1306c;
        border: 1px solid #fecdd3;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s;
    }
    .ihgSmallBtn:hover {
        background: #e1306c;
        color: #fff;
    }

    /* Tags Grid */
    .ihgTagsGrid {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 24px;
    }
    .ihgTagCard {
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
    .ihgTagCard:hover {
        border-color: #e1306c;
        background: #fff1f2;
    }
    .ihgTagCard.selected {
        background: linear-gradient(135deg, #e1306c 0%, #833ab4 100%);
        color: #ffffff;
        border-color: #e1306c;
    }
    .ihgTagCard .copyIcon {
        font-size: 11px;
        opacity: 0.6;
    }

    .ihgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
    }
    .ihgGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ihgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ihgWrap">
    <div class="ihgHeader">
        <div class="ihgBadge"><i class="fa-brands fa-instagram"></i> Reach & Explore Page Optimization</div>
        <h1 class="ihgTitle">Instagram Hashtag Generator</h1>
        <p class="ihgSub">Generate targeted, trending, and high-reach Instagram hashtags categorized into 3 tiers (Top/High-Reach, Medium/Niche, and Low-Competition Micro-tags) to maximize Reels & Post impressions.</p>
    </div>

    <div class="ihgCard">
        <div class="ihgSearchBox">
            <div class="ihgInputWrap">
                <i class="fas fa-magnifying-glass ihgInputIcon"></i>
                <input type="text" id="ihgInput" class="ihgInput" placeholder="Enter keyword or niche (e.g. photography, fitness, travel, fashion, marketing)" value="photography">
            </div>
            <button id="ihgGenBtn" class="ihgBtn">
                <i class="fas fa-wand-magic-sparkles"></i> Generate Hashtags
            </button>
        </div>

        <div class="ihgPillWrap">
            <span class="ihgPillLabel">Popular Niches:</span>
            <span class="ihgPill" onclick="searchTag('photography')">Photography</span>
            <span class="ihgPill" onclick="searchTag('fitness workout')">Fitness & Workout</span>
            <span class="ihgPill" onclick="searchTag('fashion style')">Fashion & Style</span>
            <span class="ihgPill" onclick="searchTag('travel wanderlust')">Travel & Explore</span>
            <span class="ihgPill" onclick="searchTag('foodie recipes')">Food & Cooking</span>
            <span class="ihgPill" onclick="searchTag('digital marketing')">Marketing & Business</span>
            <span class="ihgPill" onclick="searchTag('nature landscape')">Nature & Landscape</span>
        </div>

        <div class="ihgTabs">
            <button class="ihgTab active" data-tier="all">All Balanced Mix (30 Tags)</button>
            <button class="ihgTab" data-tier="high">Top High-Reach (&gt;1M)</button>
            <button class="ihgTab" data-tier="medium">Targeted Niche (100k-1M)</button>
            <button class="ihgTab" data-tier="low">Low Competition Micro (&lt;100k)</button>
        </div>

        <div class="ihgActionRow">
            <div class="ihgCountBadge" id="ihgTagCount">30 Hashtags Generated</div>
            <div style="display: flex; gap: 8px;">
                <button id="ihgCopySelectedBtn" class="ihgSmallBtn"><i class="fas fa-copy"></i> Copy Selected (<span id="ihgSelCount">0</span>)</button>
                <button id="ihgCopyAllBtn" class="ihgSmallBtn" style="background: linear-gradient(135deg, #e1306c 0%, #833ab4 100%); color: #fff;"><i class="fas fa-clipboard-list"></i> Copy All 30</button>
            </div>
        </div>

        <div id="ihgTagsContainer" class="ihgTagsGrid">
            <!-- Badges rendered by JS -->
        </div>

        <div class="ihgGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #e1306c;"></i> The 3-Tier Instagram Hashtag Formula</h4>
            <ul class="ihgGuideList">
                <li><strong>Instagram 30-Tag Limit:</strong> Instagram allows up to 30 hashtags per post or Reel. While 5–15 targeted tags work best, mixing volume tiers ensures maximum algorithmic indexing.</li>
                <li><strong>Tier Strategy:</strong> Use <strong>5-7 High-Volume tags</strong> for initial reach bursts, <strong>10-12 Medium-Volume tags</strong> for category ranking, and <strong>8-10 Low-Competition tags</strong> to dominate Top Post feeds.</li>
                <li><strong>Hashtags in Caption vs Comments:</strong> Instagram officially recommends placing hashtags directly in your post caption for optimal SEO indexing.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('ihgInput');
    const genBtn = document.getElementById('ihgGenBtn');
    const copyAllBtn = document.getElementById('ihgCopyAllBtn');
    const copySelectedBtn = document.getElementById('ihgCopySelectedBtn');
    const tagsContainer = document.getElementById('ihgTagsContainer');
    const tagCountEl = document.getElementById('ihgTagCount');
    const selCountEl = document.getElementById('ihgSelCount');
    const tabs = document.querySelectorAll('.ihgTab');

    let currentTier = 'all';
    let currentPool = { high: [], medium: [], low: [] };
    let selectedHashtags = new Set();

    const instaDatabase = {
        'photography': {
            high: ['#photography', '#photooftheday', '#photographer', '#instagood', '#picoftheday', '#art', '#portrait', '#naturephotography', '#travelphotography', '#streetphotography'],
            medium: ['#lensculture', '#visualsoflife', '#portraitmood', '#streetleaks', '#moodygrams', '#ourplanetdaily', '#artofvisuals', '#stayandwander', '#canonphotography', '#sonyalpha'],
            low: ['#photographylife', '#visualcreator', '#creativephotography', '#goldenhourphotography', '#portraitperfection', '#shootandshare', '#lensbible', '#raw_community', '#capturethemoment', '#framebyframe']
        },
        'fitness workout': {
            high: ['#fitness', '#gym', '#workout', '#fit', '#fitnessmotivation', '#bodybuilding', '#training', '#fitfam', '#health', '#gymlife'],
            medium: ['#gymmotivation', '#musclebuilding', '#legday', '#hypertrophy', '#calisthenics', '#fitnessjourney', '#workoutroutine', '#corestrength', '#homeworkout', '#fitlifestyle'],
            low: ['#gymreels', '#strengthandconditioning', '#liftingcommunity', '#fitnesstipsdaily', '#personaltrainertips', '#fitspirationdaily', '#gymgoals', '#trainsmart', '#upperbodyworkout', '#fitnesscreator']
        },
        'fashion style': {
            high: ['#fashion', '#style', '#ootd', '#fashionblogger', '#instafashion', '#streetstyle', '#fashionista', '#outfitoftheday', '#model', '#beauty'],
            medium: ['#outfitinspiration', '#lookbook', '#styleinspo', '#minimalstyle', '#vintagefashion', '#streetwearfashion', '#outfitideas', '#dailylook', '#chicstyle', '#aestheticfashion'],
            low: ['#fashionreels', '#outfitcheck', '#capsulewardrobe', '#styletipsforwomen', '#thriftedoutfit', '#wardrobestaples', '#sustainablefashionista', '#effortlessstyle', '#fitinspo', '#dailyoutfits']
        },
        'travel wanderlust': {
            high: ['#travel', '#travelphotography', '#nature', '#travelgram', '#wanderlust', '#explore', '#adventure', '#vacation', '#instatravel', '#travelblogger'],
            medium: ['#beautifuldestinations', '#passionpassport', '#roamtheplanet', '#discoverearth', '#wildernessculture', '#travelcommunity', '#earthpix', '#stayandwander', '#hiddenplaces', '#solotraveler'],
            low: ['#travelreels', '#bucketlistadventures', '#traveltipsdaily', '#exploremoreoften', '#budgettraveler', '#offthebeatenpath', '#wanderingphotographer', '#scenicroutes', '#travelcontentcreator', '#hiddengems']
        },
        'foodie recipes': {
            high: ['#food', '#foodporn', '#foodie', '#instafood', '#foodphotography', '#delicious', '#yummy', '#cooking', '#homemade', '#chef'],
            medium: ['#foodstagram', '#recipeoftheday', '#easyrecipes', '#dinnerideas', '#homecooking', '#healthyrecipes', '#comfortfood', '#bakinglove', '#mealprepideas', '#foodgasm'],
            low: ['#quickandhealthy', '#foodreels', '#familydinnerideas', '#weeknightmeals', '#airfryerrecipes', '#budgetmeals', '#homechefmeals', '#deliciousrecipes', '#foodcontentcreator', '#tastydishes']
        },
        'digital marketing': {
            high: ['#marketing', '#digitalmarketing', '#business', '#entrepreneur', '#socialmediamarketing', '#branding', '#businessowner', '#smallbusiness', '#socialmedia', '#marketingdigital'],
            medium: ['#marketingtips', '#contentmarketing', '#onlinebusiness', '#growthmindset', '#instagramgrowth', '#marketingstrategy', '#contentcreator', '#brandstrategy', '#ecommercebusiness', '#leadgeneration'],
            low: ['#socialmediatipsdaily', '#marketingreels', '#growyourbusinessonline', '#contentcreatortips', '#digitalmarketingtips', '#bizcoach', '#instagramstrategy', '#smallbusinessmarketing', '#scaleup', '#marketingsuccess']
        },
        'nature landscape': {
            high: ['#nature', '#naturephotography', '#landscape', '#photography', '#mountains', '#sunset', '#naturelovers', '#outdoors', '#sky', '#earth'],
            medium: ['#landscapephotography', '#earthoutdoors', '#wildlifephotography', '#discoverearth', '#optoutside', '#scenicviews', '#earthfocus', '#naturegram', '#mountainview', '#sunsetlovers'],
            low: ['#landscapelovers', '#naturescapes', '#wildernessvibes', '#outdooradventurephotos', '#quietinthewild', '#raw_nature', '#breathtakingviews', '#sceniclocations', '#naturecontent', '#mountainscapes']
        }
    };

    window.searchTag = function(topic) {
        input.value = topic;
        generateTags();
    };

    function generateTags() {
        const raw = input.value.trim().toLowerCase();
        let key = raw || 'photography';

        let pool = instaDatabase[key];

        if (!pool) {
            for (const [k, v] of Object.entries(instaDatabase)) {
                if (key.includes(k) || k.includes(key)) {
                    pool = v;
                    break;
                }
            }
        }

        if (!pool) {
            const clean = key.replace(/[^a-z0-9]/gi, '');
            pool = {
                high: [`#${clean}`, `#${clean}photography`, `#${clean}gram`, `#${clean}life`, `#${clean}oftheday`, `#instadaily`, `#instagood`, `#explore`, `#viral`, `#trending`],
                medium: [`#${clean}tips`, `#${clean}community`, `#${clean}inspo`, `#${clean}world`, `#${clean}style`, `#${clean}lovers`, `#${clean}ideas`, `#${clean}creator`, `#${clean}strategy`, `#${clean}daily`],
                low: [`#${clean}reels`, `#best${clean}`, `#learn${clean}`, `#${clean}hacks`, `#daily${clean}`, `#${clean}secrets`, `#${clean}vibes`, `#${clean}hub`, `#${clean}club`, `#${clean}2026`]
            };
        }

        currentPool = pool;
        selectedHashtags.clear();
        selCountEl.textContent = '0';
        renderTags();
    }

    function renderTags() {
        let displayTags = [];
        if (currentTier === 'all') {
            displayTags = [...currentPool.high, ...currentPool.medium, ...currentPool.low];
        } else if (currentTier === 'high') {
            displayTags = currentPool.high;
        } else if (currentTier === 'medium') {
            displayTags = currentPool.medium;
        } else if (currentTier === 'low') {
            displayTags = currentPool.low;
        }

        tagCountEl.textContent = displayTags.length + ' Hashtags Available';

        tagsContainer.innerHTML = displayTags.map(tag => {
            const isSel = selectedHashtags.has(tag);
            return `
                <div class="ihgTagCard ${isSel ? 'selected' : ''}" onclick="toggleTag('${tag}')">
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
        selCountEl.textContent = selectedHashtags.size;
        renderTags();
    };

    copyAllBtn.addEventListener('click', function() {
        const allTags = [...currentPool.high, ...currentPool.medium, ...currentPool.low];
        if (allTags.length === 0) return;
        const text = allTags.join(' ');
        navigator.clipboard.writeText(text).then(() => {
            const orig = copyAllBtn.innerHTML;
            copyAllBtn.innerHTML = '<i class="fas fa-check"></i> Copied All 30 Tags!';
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
            copySelectedBtn.innerHTML = '<i class="fas fa-check"></i> Copied (' + arr.length + ')!';
            setTimeout(() => copySelectedBtn.innerHTML = orig, 2000);
        });
    });

    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            tabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            currentTier = this.getAttribute('data-tier');
            renderTags();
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
