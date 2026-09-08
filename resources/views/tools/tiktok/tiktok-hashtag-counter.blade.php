@extends('layouts.app', ['title' => 'TikTok Hashtag Counter - Count Hashtags & Check Caption Character Limit', 'platforms' => $platforms])

@section('content')
<style>
    .htcWrap {
        max-width: 920px;
        margin: 0 auto;
        font-family: inherit;
    }
    .htcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .htcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(20,184,166,0.12) 0%, rgba(255,0,80,0.12) 100%);
        color: #0d9488;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .htcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .htcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .htcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .htcTextarea {
        width: 100%;
        min-height: 170px;
        padding: 16px;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        font-size: 15px;
        line-height: 1.6;
        color: #0f172a;
        outline: none;
        resize: vertical;
        margin-bottom: 16px;
        transition: all 0.2s;
    }
    .htcTextarea:focus {
        border-color: #0d9488;
        box-shadow: 0 0 0 3px rgba(13,148,136,0.15);
    }

    .htcActionRow {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .htcActionRow { flex-direction: column; }
    }
    .htcBtnGroup {
        display: flex;
        gap: 8px;
        width: 100%;
    }
    .htcBtn {
        flex: 1;
        padding: 12px 18px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s ease;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }
    .htcBtnPrimary {
        background: #0d9488;
        color: #fff;
    }
    .htcBtnPrimary:hover {
        background: #0f766e;
    }
    .htcBtnSecondary {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
    }
    .htcBtnSecondary:hover {
        background: #e2e8f0;
    }

    /* Output Section */
    .htcResultSection {
        margin-top: 24px;
        display: block;
    }
    .htcSummaryBanner {
        background: linear-gradient(135deg, #134e4a 0%, #0f172a 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 24px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .htcSummaryBanner { grid-template-columns: 1fr; text-align: center; }
    }
    .htcSummaryItem {
        padding: 12px;
        background: rgba(255,255,255,0.06);
        border-radius: 12px;
        border: 1px solid rgba(255,255,255,0.1);
    }
    .htcSummaryLabel {
        font-size: 12px;
        font-weight: 700;
        color: #99f6e4;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .htcSummaryValue {
        font-size: 32px;
        font-weight: 900;
        color: #ffffff;
        line-height: 1.1;
    }
    .htcSummarySub {
        font-size: 12px;
        color: #cbd5e1;
        margin-top: 4px;
    }

    .htcStatsGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .htcStatsGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .htcStatCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        text-align: center;
    }
    .htcStatTitle {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .htcStatVal {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
    }
    .htcStatDesc {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 2px;
    }

    /* Extracted Tags List */
    .htcTagsBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 20px;
    }
    .htcTagsHeader {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .htcTagsList {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    .htcTagBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #f0fdfa;
        color: #0d9488;
        border: 1px solid #ccfbf1;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
    }
    .htcTagBadge.duplicate {
        background: #fef2f2;
        color: #dc2626;
        border-color: #fee2e2;
    }

    .htcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
    }
    .htcGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .htcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="htcWrap">
    <div class="htcHeader">
        <div class="htcBadge"><i class="fas fa-hashtag"></i> Caption SEO & Tag Analysis</div>
        <h1 class="htcTitle">TikTok Hashtag Counter</h1>
        <p class="htcSub">Analyze your TikTok video caption, count total hashtags, identify duplicate tags, and check character limits against TikTok's 4,000-character caption limit.</p>
    </div>

    <div class="htcCard">
        <textarea id="htcInput" class="htcTextarea" placeholder="Paste your TikTok caption, hashtags, or text here...">Scaling your TikTok views in 2026 comes down to search intent and high completion rates! 📈 Check out these 3 creator growth hacks.

#tiktokgrowth #creator #foryou #fyp #tiktoktips #contentcreator #socialmediatips #tiktokgrowth</textarea>

        <div class="htcActionRow">
            <div class="htcBtnGroup">
                <button id="htcCopyCleanBtn" class="htcBtn htcBtnPrimary"><i class="fas fa-copy"></i> Copy Unique Hashtags</button>
                <button id="htcClearBtn" class="htcBtn htcBtnSecondary"><i class="fas fa-trash-can"></i> Clear</button>
            </div>
        </div>

        <div id="htcResultSection" class="htcResultSection">
            <div class="htcSummaryBanner">
                <div class="htcSummaryItem">
                    <div class="htcSummaryLabel">Total Hashtags Found</div>
                    <div id="htcTotalTags" class="htcSummaryValue">8 Hashtags</div>
                    <div id="htcUniqueSub" class="htcSummarySub">7 Unique &bull; 1 Duplicate tag found</div>
                </div>

                <div class="htcSummaryItem">
                    <div class="htcSummaryLabel">Caption Character Limit</div>
                    <div id="htcCharsCount" class="htcSummaryValue">217 / 4,000</div>
                    <div id="htcCharsLeft" class="htcSummarySub">3,783 characters remaining (5.4% used)</div>
                </div>
            </div>

            <div class="htcStatsGrid">
                <div class="htcStatCard">
                    <div class="htcStatTitle">Unique Tags</div>
                    <div id="htcStatUnique" class="htcStatVal">7</div>
                    <div class="htcStatDesc">Non-duplicate count</div>
                </div>

                <div class="htcStatCard">
                    <div class="htcStatTitle">Duplicate Tags</div>
                    <div id="htcStatDupes" class="htcStatVal">1</div>
                    <div class="htcStatDesc">Wasted caption space</div>
                </div>

                <div class="htcStatCard">
                    <div class="htcStatTitle">Word Count</div>
                    <div id="htcStatWords" class="htcStatVal">28 Words</div>
                    <div class="htcStatDesc">Total words</div>
                </div>

                <div class="htcStatCard">
                    <div class="htcStatTitle">SEO Rating</div>
                    <div id="htcStatRating" class="htcStatVal" style="color: #0d9488;">Optimal</div>
                    <div class="htcStatDesc">4 - 8 hashtags target</div>
                </div>
            </div>

            <div class="htcTagsBox">
                <div class="htcTagsHeader">
                    <span><i class="fas fa-tags" style="color: #0d9488;"></i> Extracted Hashtags Breakdown</span>
                    <span id="htcTagsCountBadge" style="font-size: 12px; color: #64748b; font-weight: 700;">8 Tags</span>
                </div>
                <div id="htcTagsList" class="htcTagsList">
                    <!-- Badges populated by JS -->
                </div>
            </div>

            <div class="htcGuideBox">
                <h4><i class="fas fa-lightbulb" style="color: #0d9488;"></i> TikTok Hashtag & SEO Best Practices</h4>
                <ul class="htcGuideList">
                    <li><strong>The Sweet Spot (4–7 Hashtags):</strong> Overloading 20+ hashtags dilutes algorithmic category classification. Use 2 broad niche tags, 2 specific topic tags, and 1 community tag.</li>
                    <li><strong>Write Keyword-Rich Captions:</strong> TikTok search now indexes full sentences and keywords from your 4,000-character description, not just hashtags.</li>
                    <li><strong>Remove Duplicate Tags:</strong> Repeating the exact same hashtag does not give extra boost and wastes valuable visual space in the viewer feed.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const inputArea = document.getElementById('htcInput');
    const copyBtn = document.getElementById('htcCopyCleanBtn');
    const clearBtn = document.getElementById('htcClearBtn');

    let uniqueTagsArray = [];

    function parseHashtags() {
        const text = inputArea.value;
        const chars = text.length;
        const words = text.trim().split(/\s+/).filter(w => w.length > 0).length;

        // Match hashtags (#word)
        const hashtagRegex = /#([\p{L}\p{N}_]+)/gu;
        const matches = text.match(hashtagRegex) || [];

        const tagCounts = {};
        const allTags = [];

        matches.forEach(tag => {
            const normalized = tag.toLowerCase();
            allTags.push(normalized);
            tagCounts[normalized] = (tagCounts[normalized] || 0) + 1;
        });

        uniqueTagsArray = Object.keys(tagCounts);
        const dupesCount = allTags.length - uniqueTagsArray.length;

        const maxChars = 4000;
        const charsRemaining = Math.max(0, maxChars - chars);
        const pctUsed = ((chars / maxChars) * 100).toFixed(1);

        document.getElementById('htcTotalTags').textContent = allTags.length + ' Hashtags';
        document.getElementById('htcUniqueSub').textContent = uniqueTagsArray.length + ' Unique • ' + dupesCount + ' Duplicate tag' + (dupesCount === 1 ? '' : 's');
        document.getElementById('htcCharsCount').textContent = chars.toLocaleString() + ' / ' + maxChars.toLocaleString();
        document.getElementById('htcCharsLeft').textContent = charsRemaining.toLocaleString() + ' characters remaining (' + pctUsed + '% used)';

        document.getElementById('htcStatUnique').textContent = uniqueTagsArray.length;
        document.getElementById('htcStatDupes').textContent = dupesCount;
        document.getElementById('htcStatWords').textContent = words + ' Words';

        // SEO Rating check
        let rating = 'Optimal';
        let ratingColor = '#0d9488';
        if (allTags.length === 0) {
            rating = 'None';
            ratingColor = '#64748b';
        } else if (allTags.length < 3) {
            rating = 'Too Few (Add 2-3)';
            ratingColor = '#eab308';
        } else if (allTags.length > 10) {
            rating = 'Overloaded';
            ratingColor = '#ef4444';
        }

        const ratingEl = document.getElementById('htcStatRating');
        ratingEl.textContent = rating;
        ratingEl.style.color = ratingColor;

        document.getElementById('htcTagsCountBadge').textContent = allTags.length + ' Tags';

        // Render badges
        const tagsContainer = document.getElementById('htcTagsList');
        if (allTags.length === 0) {
            tagsContainer.innerHTML = '<span style="font-size: 13px; color: #94a3b8;">No hashtags found in text. Type or paste tags starting with #</span>';
        } else {
            const seen = new Set();
            tagsContainer.innerHTML = allTags.map(tag => {
                const isDupe = seen.has(tag);
                seen.add(tag);
                return `
                    <span class="htcTagBadge ${isDupe ? 'duplicate' : ''}">
                        ${tag} ${isDupe ? '<small style="font-size: 10px; font-weight: 800;">(Duplicate)</small>' : ''}
                    </span>
                `;
            }).join('');
        }
    }

    inputArea.addEventListener('input', parseHashtags);

    copyBtn.addEventListener('click', function() {
        if (uniqueTagsArray.length === 0) return;
        const textToCopy = uniqueTagsArray.join(' ');
        navigator.clipboard.writeText(textToCopy).then(() => {
            const originalText = copyBtn.innerHTML;
            copyBtn.innerHTML = '<i class="fas fa-check"></i> Copied Unique Tags!';
            setTimeout(() => {
                copyBtn.innerHTML = originalText;
            }, 2000);
        });
    });

    clearBtn.addEventListener('click', function() {
        inputArea.value = '';
        parseHashtags();
        inputArea.focus();
    });

    parseHashtags();
});
</script>
@endpush
@endsection
