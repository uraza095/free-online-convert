@extends('layouts.app', ['title' => 'Instagram Hashtag Combiner - Multi-Cluster Permutation Tool', 'platforms' => $platforms])

@section('content')
<style>
    .ihcWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ihcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ihcBadge {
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
    .ihcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ihcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ihcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* 3-Bucket Inputs Grid */
    .ihcBucketsGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .ihcBucketsGrid { grid-template-columns: 1fr; }
    }
    .ihcBucket {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ihcBucketLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .ihcBucketTextarea {
        width: 100%;
        height: 120px;
        padding: 12px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 13px;
        background: #fff;
        color: #0f172a;
        outline: none;
        transition: all 0.2s;
        resize: vertical;
        line-height: 1.45;
    }
    .ihcBucketTextarea:focus {
        border-color: #e1306c;
        box-shadow: 0 0 0 3px rgba(225,48,108,0.15);
    }

    /* Action Toolbar */
    .ihcToolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 20px;
        padding: 14px 18px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
    }
    .ihcOptions {
        display: flex;
        align-items: center;
        gap: 16px;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
    }
    .ihcOptions label {
        display: flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
    }
    .ihcOptions input[type="checkbox"] {
        accent-color: #e1306c;
        width: 16px;
        height: 16px;
    }
    .ihcBtnGroup {
        display: flex;
        gap: 10px;
    }
    .ihcBtn {
        padding: 10px 18px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: none;
    }
    .ihcBtnPrimary {
        background: linear-gradient(135deg, #e1306c 0%, #833ab4 100%);
        color: #fff;
    }
    .ihcBtnPrimary:hover {
        opacity: 0.95;
        transform: translateY(-1px);
    }
    .ihcBtnSecondary {
        background: #fff;
        border: 1px solid #cbd5e1;
        color: #334155;
    }
    .ihcBtnSecondary:hover {
        background: #f1f5f9;
    }

    /* Result Output Box */
    .ihcResultBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
    }
    .ihcResultHead {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }
    .ihcResultTitle {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .ihcTagPills {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 16px;
        min-height: 40px;
    }
    .ihcTagPill {
        background: rgba(225,48,108,0.08);
        color: #e1306c;
        border: 1px solid rgba(225,48,108,0.2);
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
    }
    .ihcResultTextarea {
        width: 100%;
        height: 90px;
        padding: 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 13px;
        color: #334155;
        background: #f8fafc;
        outline: none;
        resize: vertical;
        line-height: 1.5;
    }

    .ihcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .ihcGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ihcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ihcWrap">
    <div class="ihcHeader">
        <div class="ihcBadge"><i class="fas fa-shuffle"></i> Multi-Cluster Permutation & Merge Engine</div>
        <h1 class="ihcTitle">Instagram Hashtag Combiner</h1>
        <p class="ihcSub">Merge, deduplicate, and generate random high-ranking hashtag combinations across your primary core topics, sub-niches, and community tags.</p>
    </div>

    <div class="ihcCard">
        <!-- 3 Bucket Inputs -->
        <div class="ihcBucketsGrid">
            <div class="ihcBucket">
                <label class="ihcBucketLabel"><i class="fas fa-star" style="color: #e1306c;"></i> Core Primary Niche Tags</label>
                <textarea id="bucketCore" class="ihcBucketTextarea" placeholder="#fitness #workout #gym #bodybuilding #training">#fitness #workout #gym #bodybuilding #training</textarea>
            </div>

            <div class="ihcBucket">
                <label class="ihcBucketLabel"><i class="fas fa-layer-group" style="color: #833ab4;"></i> Sub-Niche / Style Tags</label>
                <textarea id="bucketSub" class="ihcBucketTextarea" placeholder="#fitnesstips #homeworkout #strengthtraining #mobility">#fitnesstips #homeworkout #strengthtraining #mobility #fatloss</textarea>
            </div>

            <div class="ihcBucket">
                <label class="ihcBucketLabel"><i class="fas fa-location-dot" style="color: #fd1d1d;"></i> Community & Viral Tags</label>
                <textarea id="bucketCommunity" class="ihcBucketTextarea" placeholder="#fitnessmotivation #gymrat #fitfam #healthylifestyle">#fitnessmotivation #gymrat #fitfam #healthylifestyle #dailygrind</textarea>
            </div>
        </div>

        <!-- Controls Toolbar -->
        <div class="ihcToolbar">
            <div class="ihcOptions">
                <label>
                    <input type="checkbox" id="ihcShuffle" checked>
                    <span>Random Shuffle</span>
                </label>
                <label>
                    <input type="checkbox" id="ihcLimit30" checked>
                    <span>Cap at 30 Tags (IG Max)</span>
                </label>
                <label>
                    <input type="checkbox" id="ihcAddHash" checked>
                    <span>Ensure '#' prefix</span>
                </label>
            </div>

            <div class="ihcBtnGroup">
                <button type="button" class="ihcBtn ihcBtnSecondary" id="ihcPermuteBtn"><i class="fas fa-arrows-rotate"></i> Re-Combine</button>
                <button type="button" class="ihcBtn ihcBtnPrimary" id="ihcCopyBtn"><i class="fas fa-copy"></i> Copy Tags</button>
            </div>
        </div>

        <!-- Combined Output Display -->
        <div class="ihcResultBox">
            <div class="ihcResultHead">
                <div class="ihcResultTitle">
                    <i class="fas fa-hashtag" style="color: #e1306c;"></i>
                    <span>Combined Hashtag Cluster</span>
                </div>
                <div id="ihcCountBadge" style="font-weight: 800; font-size: 13px; color: #e1306c;">15 Tags</div>
            </div>

            <div id="ihcPillsContainer" class="ihcTagPills">
                <!-- Tag pills rendered via JS -->
            </div>

            <textarea id="ihcFinalText" class="ihcResultTextarea" readonly></textarea>
        </div>

        <div class="ihcGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #e1306c;"></i> The 3-Tier Cluster Strategy for Instagram Reach</h4>
            <ul class="ihcGuideList">
                <li><strong>Tier 1: Core Topic Tags (100k - 1M posts):</strong> Broad identifier tags describing your general industry.</li>
                <li><strong>Tier 2: Sub-Niche Tags (10k - 100k posts):</strong> Highly targeted tags where your post can rank on the Top 9 feed for days.</li>
                <li><strong>Tier 3: Community & Trend Tags (< 50k posts):</strong> Active communities with high comment and share rates. Combining 3–5 from each pool delivers the best algorithm discoverability.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const bucketCore = document.getElementById('bucketCore');
    const bucketSub = document.getElementById('bucketSub');
    const bucketCommunity = document.getElementById('bucketCommunity');

    const shuffleCheck = document.getElementById('ihcShuffle');
    const limit30Check = document.getElementById('ihcLimit30');
    const addHashCheck = document.getElementById('ihcAddHash');

    const permuteBtn = document.getElementById('ihcPermuteBtn');
    const copyBtn = document.getElementById('ihcCopyBtn');

    const countBadge = document.getElementById('ihcCountBadge');
    const pillsContainer = document.getElementById('ihcPillsContainer');
    const finalText = document.getElementById('ihcFinalText');

    function parseTags(text) {
        if (!text) return [];
        return text
            .split(/[\s,\n]+/)
            .map(t => t.trim())
            .filter(t => t.length > 0)
            .map(t => {
                let clean = t.replace(/^#+/, '').trim();
                return clean;
            })
            .filter(t => t.length > 0);
    }

    function combineHashtags() {
        const coreTags = parseTags(bucketCore.value);
        const subTags = parseTags(bucketSub.value);
        const commTags = parseTags(bucketCommunity.value);

        // Deduplicate
        const uniqueSet = new Set([...coreTags, ...subTags, ...commTags]);
        let combined = Array.from(uniqueSet);

        if (shuffleCheck.checked) {
            combined = combined.sort(() => Math.random() - 0.5);
        }

        if (limit30Check.checked && combined.length > 30) {
            combined = combined.slice(0, 30);
        }

        const formatted = combined.map(tag => addHashCheck.checked ? `#${tag}` : tag);
        const resultString = formatted.join(' ');

        countBadge.textContent = `${formatted.length} Tags (${formatted.length <= 30 ? 'Within IG Limit' : 'Exceeds 30 Limit'})`;
        finalText.value = resultString;

        pillsContainer.innerHTML = formatted.map(tag => `
            <span class="ihcTagPill">${tag}</span>
        `).join('');
    }

    permuteBtn.addEventListener('click', combineHashtags);
    bucketCore.addEventListener('input', combineHashtags);
    bucketSub.addEventListener('input', combineHashtags);
    bucketCommunity.addEventListener('input', combineHashtags);

    shuffleCheck.addEventListener('change', combineHashtags);
    limit30Check.addEventListener('change', combineHashtags);
    addHashCheck.addEventListener('change', combineHashtags);

    copyBtn.addEventListener('click', function() {
        if (!finalText.value) return;
        navigator.clipboard.writeText(finalText.value).then(() => {
            const orig = copyBtn.innerHTML;
            copyBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => copyBtn.innerHTML = orig, 2000);
        });
    });

    combineHashtags();
});
</script>
@endpush
@endsection
